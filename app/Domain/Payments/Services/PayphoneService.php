<?php

namespace App\Domain\Payments\Services;

use App\Domain\Appointments\Enums\AppointmentStatus;
use App\Domain\Appointments\Services\AppointmentNotificationDispatcher;
use App\Domain\Payments\Enums\PaymentMethod;
use App\Domain\Payments\Enums\PaymentStatus;
use App\Models\Appointment;
use App\Models\AppointmentStatusHistory;
use App\Models\AuditLog;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PayphoneService
{
    public function __construct(
        protected AppointmentNotificationDispatcher $notificationDispatcher
    ) {}

    public function isEnabled(): bool
    {
        return (bool) config('services.payphone.enabled', true);
    }

    public function isConfigured(): bool
    {
        return $this->isEnabled() && ! empty(config('services.payphone.token'));
    }

    /**
     * Build the Payphone Cajita de Pagos v2.0 JS configuration and persist the clientTransactionId.
     */
    public function buildPaymentBoxConfig(Appointment $appointment, Payment $payment): array
    {
        $appointment->loadMissing(['patient.user', 'specialty', 'procedure']);

        $totalCents = max(100, (int) round(((float) $appointment->price) * 100));
        $taxRate = (float) config('services.payphone.tax_rate', 0);

        if ($taxRate > 0) {
            $divisor = 1 + ($taxRate / 100);
            $amountWithTax = (int) round($totalCents / $divisor);
            $tax = $totalCents - $amountWithTax;
            $amountWithoutTax = 0;
        } else {
            $amountWithoutTax = $totalCents;
            $amountWithTax = 0;
            $tax = 0;
        }

        // Max 50 chars unique transaction ID per attempt
        $clientTransactionId = substr($appointment->code . '-' . strtoupper(Str::random(8)), 0, 50);

        $existingPayload = is_array($payment->payload_response) ? $payment->payload_response : [];
        $payment->update([
            'payment_method' => PaymentMethod::PAYPHONE,
            'gateway_name' => 'payphone',
            'gateway_transaction_id' => $clientTransactionId,
            'payload_response' => array_merge($existingPayload, [
                'client_transaction_id' => $clientTransactionId,
                'prepared_amount_cents' => $totalCents,
                'prepared_at' => now()->toIso8601String(),
            ]),
        ]);

        $patient = $appointment->patient;
        $specialtyName = $appointment->specialty?->name ?? 'Consulta Médica';
        $reference = Str::limit("Cita {$appointment->code} - {$specialtyName}", 95, '');

        $config = [
            'token' => (string) config('services.payphone.token'),
            'clientTransactionId' => $clientTransactionId,
            'amount' => $totalCents,
            'amountWithoutTax' => $amountWithoutTax,
            'amountWithTax' => $amountWithTax,
            'tax' => $tax,
            'service' => 0,
            'tip' => 0,
            'currency' => (string) config('services.payphone.currency', 'USD'),
            'reference' => $reference,
            'lang' => 'es',
            'timeZone' => -5,
        ];

        $storeId = trim((string) config('services.payphone.store_id'));
        if ($storeId !== '') {
            $config['storeId'] = $storeId;
        }

        $email = trim((string) ($patient?->email ?: $patient?->user?->email ?: ''));
        if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $config['email'] = $email;
        }

        $formattedPhone = $this->formatEcuadorPhone((string) ($patient?->phone ?? ''));
        if ($formattedPhone !== null) {
            $config['phoneNumber'] = $formattedPhone;
        }

        $doc = trim((string) ($patient?->identification_number ?? ''));
        if ($doc !== '') {
            $config['documentId'] = $doc;
            $idTypeRaw = strtoupper((string) ($patient?->identification_type?->value ?? 'CEDULA'));
            $config['identificationType'] = match ($idTypeRaw) {
                'RUC' => 2,
                'PASAPORTE' => 3,
                default => 1,
            };
        }

        return $config;
    }

    /**
     * Confirm transaction status with Payphone Confirm API within 5 minutes of payment.
     */
    public function confirmTransaction(int $payphoneId, string $clientTransactionId): array
    {
        $token = (string) config('services.payphone.token');
        $confirmUrl = (string) config('services.payphone.confirm_url', 'https://paymentbox.payphonetodoesposible.com/api/confirm');

        if ($token === '' || $payphoneId <= 0 || trim($clientTransactionId) === '') {
            return [
                'success' => false,
                'approved' => false,
                'status_code' => null,
                'transaction_status' => 'InvalidRequest',
                'message' => 'Parámetros incompletos o credenciales de Payphone no configuradas.',
                'payload' => [],
            ];
        }

        try {
            $response = Http::withToken($token)
                ->acceptJson()
                ->asJson()
                ->timeout(20)
                ->post($confirmUrl, [
                    'id' => $payphoneId,
                    'clientTxId' => $clientTransactionId,
                ]);

            $payload = $response->json();
            if (! is_array($payload)) {
                $payload = ['raw_body' => $response->body()];
            }

            if (! $response->successful()) {
                return [
                    'success' => false,
                    'approved' => false,
                    'status_code' => $payload['statusCode'] ?? null,
                    'transaction_status' => $payload['transactionStatus'] ?? 'Error',
                    'message' => $payload['message'] ?? ('Error HTTP ' . $response->status() . ' al confirmar transacción en Payphone.'),
                    'payload' => $payload,
                ];
            }

            $statusCode = isset($payload['statusCode']) ? (int) $payload['statusCode'] : null;
            $txStatus = (string) ($payload['transactionStatus'] ?? '');
            $approved = ($statusCode === 3 && strcasecmp($txStatus, 'Approved') === 0);

            $message = match (true) {
                $approved => 'Pago aprobado y confirmado exitosamente por Payphone.',
                $statusCode === 2 => $payload['message'] ?? 'La transacción fue cancelada por el usuario o rechazada.',
                default => $payload['message'] ?? 'La transacción no pudo ser aprobada.',
            };

            return [
                'success' => true,
                'approved' => $approved,
                'status_code' => $statusCode,
                'transaction_status' => $txStatus,
                'message' => $message,
                'payload' => $payload,
            ];
        } catch (\Throwable $e) {
            Log::error('Error comunicándose con API Confirm de Payphone: ' . $e->getMessage(), [
                'payphone_id' => $payphoneId,
                'client_tx_id' => $clientTransactionId,
            ]);

            return [
                'success' => false,
                'approved' => false,
                'status_code' => null,
                'transaction_status' => 'ConnectionError',
                'message' => 'No se pudo conectar con el servidor de confirmación de Payphone: ' . $e->getMessage(),
                'payload' => ['exception' => $e->getMessage()],
            ];
        }
    }

    /**
     * Find the local Payment matching Payphone's clientTransactionId.
     */
    public function findPaymentByClientTransactionId(string $clientTransactionId): ?Payment
    {
        $clientTransactionId = trim($clientTransactionId);
        if ($clientTransactionId === '') {
            return null;
        }

        $payment = Payment::with(['appointment.patient.user', 'appointment.doctor.user', 'appointment.specialty'])
            ->where('gateway_name', 'payphone')
            ->where('gateway_transaction_id', $clientTransactionId)
            ->latest('id')
            ->first();

        if ($payment) {
            return $payment;
        }

        // Fallback if gateway_transaction_id was already replaced by Payphone's numeric transactionId
        return Payment::with(['appointment.patient.user', 'appointment.doctor.user', 'appointment.specialty'])
            ->where('gateway_name', 'payphone')
            ->where('payload_response->client_transaction_id', $clientTransactionId)
            ->latest('id')
            ->first();
    }

    /**
     * Apply Payphone confirmation result atomically and dispatch notifications on approval.
     */
    public function processConfirmedPayment(Payment $payment, array $confirmation): Appointment
    {
        $shouldNotify = false;

        $appointment = DB::transaction(function () use ($payment, $confirmation, &$shouldNotify) {
            $lockedPayment = Payment::where('id', $payment->id)->lockForUpdate()->firstOrFail();
            $appointment = Appointment::where('id', $lockedPayment->appointment_id)->lockForUpdate()->firstOrFail();

            $existingPayload = is_array($lockedPayment->payload_response) ? $lockedPayment->payload_response : [];
            $mergedPayload = array_merge($existingPayload, [
                'confirm_response' => $confirmation['payload'] ?? [],
                'confirmed_at' => now()->toIso8601String(),
            ]);

            if (! empty($confirmation['approved'])) {
                $wasAlreadyPaid = ($lockedPayment->status === PaymentStatus::PAID);
                $payphoneTxId = (string) ($confirmation['payload']['transactionId'] ?? $lockedPayment->gateway_transaction_id);

                $lockedPayment->update([
                    'payment_method' => PaymentMethod::PAYPHONE,
                    'gateway_name' => 'payphone',
                    'gateway_transaction_id' => $payphoneTxId,
                    'status' => PaymentStatus::PAID,
                    'paid_at' => $lockedPayment->paid_at ?? now(),
                    'payload_response' => $mergedPayload,
                ]);

                if (in_array($appointment->status, [AppointmentStatus::PENDING, AppointmentStatus::PENDING_PAYMENT], true)) {
                    $previousStatus = $appointment->status->value;
                    $appointment->update([
                        'status' => AppointmentStatus::CONFIRMED,
                    ]);

                    $authCode = $confirmation['payload']['authorizationCode'] ?? 'N/A';
                    $cardBrand = $confirmation['payload']['cardBrand'] ?? 'Payphone';
                    AppointmentStatusHistory::create([
                        'appointment_id' => $appointment->id,
                        'previous_status' => $previousStatus,
                        'new_status' => AppointmentStatus::CONFIRMED->value,
                        'changed_by_user_id' => Auth::id(),
                        'reason' => "Pago aprobado vía Cajita de Pagos Payphone ({$cardBrand}, Aut: {$authCode}, Tx: {$payphoneTxId})",
                        'metadata' => [
                            'gateway' => 'payphone',
                            'transaction_id' => $payphoneTxId,
                            'authorization_code' => $authCode,
                        ],
                        'created_at' => now(),
                    ]);
                }

                if (! $wasAlreadyPaid) {
                    $shouldNotify = true;

                    AuditLog::create([
                        'user_id' => Auth::id(),
                        'action' => 'APPOINTMENT_PAID_PAYPHONE',
                        'auditable_type' => Appointment::class,
                        'auditable_id' => (string) $appointment->id,
                        'before_state' => ['status' => PaymentStatus::PENDING->value],
                        'after_state' => [
                            'status' => PaymentStatus::PAID->value,
                            'payphone_transaction_id' => $payphoneTxId,
                            'authorization_code' => $confirmation['payload']['authorizationCode'] ?? null,
                        ],
                        'ip_address' => request()->ip(),
                        'user_agent' => request()->userAgent(),
                        'created_at' => now(),
                    ]);
                }
            } elseif ($lockedPayment->status !== PaymentStatus::PAID) {
                $lockedPayment->update([
                    'payload_response' => $mergedPayload,
                ]);

                AuditLog::create([
                    'user_id' => Auth::id(),
                    'action' => 'PAYPHONE_PAYMENT_NOT_APPROVED',
                    'auditable_type' => Appointment::class,
                    'auditable_id' => (string) $appointment->id,
                    'after_state' => [
                        'status_code' => $confirmation['status_code'] ?? null,
                        'transaction_status' => $confirmation['transaction_status'] ?? null,
                        'message' => $confirmation['message'] ?? null,
                    ],
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                    'created_at' => now(),
                ]);
            }

            return $appointment->fresh(['patient.user', 'doctor.user', 'specialty', 'procedure', 'payments']);
        });

        if ($shouldNotify) {
            $freshPayment = $appointment->payments()->first();
            if ($freshPayment) {
                $this->notificationDispatcher->dispatchPaymentReceived(
                    $appointment,
                    $freshPayment,
                    'Pago confirmado en línea mediante Cajita de Pagos Payphone'
                );
            }
        }

        return $appointment;
    }

    protected function formatEcuadorPhone(string $rawPhone): ?string
    {
        $digits = preg_replace('/\D/', '', $rawPhone);
        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '0') && strlen($digits) === 10) {
            return '+593' . substr($digits, 1);
        }

        if (str_starts_with($digits, '593') && strlen($digits) >= 11) {
            return '+' . $digits;
        }

        if (strlen($digits) === 9 && str_starts_with($digits, '9')) {
            return '+593' . $digits;
        }

        if (str_starts_with(trim($rawPhone), '+') && strlen($digits) >= 10) {
            return '+' . $digits;
        }

        return null;
    }
}
