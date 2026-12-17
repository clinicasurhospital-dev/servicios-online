<?php

namespace App\Http\Controllers\Public;

use App\Domain\Payments\Enums\PaymentMethod;
use App\Domain\Payments\Enums\PaymentStatus;
use App\Domain\Payments\Services\PayphoneService;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;

class PayphoneController extends Controller
{
    public function __construct(
        protected PayphoneService $payphoneService
    ) {}

    /**
     * Render Payphone Cajita de Pagos v2.0 checkout page for an appointment.
     */
    public function checkout(Request $request, Appointment $appointment): Response
    {
        $user = Auth::user();
        $isAuthorizedUser = $user && (
            $appointment->patient?->user_id === $user->id
            || $user->isAdmin()
            || $user->isReception()
        );

        if (! $request->hasValidSignature() && ! $isAuthorizedUser) {
            abort(403, 'Enlace de pago inválido o expirado.');
        }

        $appointment->loadMissing(['patient.user', 'doctor.user', 'specialty', 'procedure', 'payments']);

        $payment = $appointment->payments()->latest('id')->first();
        if (! $payment) {
            $payment = Payment::create([
                'appointment_id' => $appointment->id,
                'payment_method' => PaymentMethod::PAYPHONE,
                'gateway_name' => 'payphone',
                'amount' => $appointment->price,
                'currency' => 'USD',
                'status' => PaymentStatus::PENDING,
            ]);
        }

        if ($payment->status === PaymentStatus::PAID || $appointment->status->value === 'CONFIRMED') {
            return response()
                ->view('public.payphone-result', [
                    'approved' => true,
                    'alreadyPaid' => true,
                    'appointment' => $appointment,
                    'payment' => $payment,
                    'confirmation' => [
                        'message' => 'Esta cita ya registra un pago confirmado.',
                        'payload' => is_array($payment->payload_response) ? ($payment->payload_response['confirm_response'] ?? []) : [],
                    ],
                    'retryUrl' => null,
                ])
                ->header('Referrer-Policy', 'origin-when-cross-origin');
        }

        if (in_array($appointment->status->value, ['CANCELLED', 'COMPLETED', 'NO_SHOW'], true)) {
            return response()
                ->view('public.payphone-result', [
                    'approved' => false,
                    'alreadyPaid' => false,
                    'appointment' => $appointment,
                    'payment' => $payment,
                    'confirmation' => [
                        'message' => 'La cita se encuentra en estado ' . $appointment->status->label() . ' y no admite pagos en línea.',
                        'payload' => [],
                    ],
                    'retryUrl' => null,
                ])
                ->header('Referrer-Policy', 'origin-when-cross-origin');
        }

        $isConfigured = $this->payphoneService->isConfigured();
        $boxConfig = $isConfigured ? $this->payphoneService->buildPaymentBoxConfig($appointment, $payment) : null;

        return response()
            ->view('public.payphone-checkout', [
                'appointment' => $appointment,
                'payment' => $payment,
                'isConfigured' => $isConfigured,
                'boxConfig' => $boxConfig,
                'callbackUrl' => route('payphone.callback'),
                'retryUrl' => URL::signedRoute('payphone.checkout', ['appointment' => $appointment->id]),
            ])
            ->header('Referrer-Policy', 'origin-when-cross-origin');
    }

    /**
     * Handle Payphone Cajita de Pagos redirect callback and invoke Confirm API within 5 minutes.
     */
    public function callback(Request $request): Response
    {
        $payphoneId = (int) $request->query('id', 0);
        $clientTransactionId = trim((string) $request->query('clientTransactionId', ''));

        if ($payphoneId <= 0 || $clientTransactionId === '') {
            return response()->view('public.payphone-result', [
                'approved' => false,
                'alreadyPaid' => false,
                'appointment' => null,
                'payment' => null,
                'confirmation' => [
                    'message' => 'Payphone no devolvió los parámetros requeridos (id y clientTransactionId) para confirmar el pago.',
                    'payload' => $request->query(),
                ],
                'retryUrl' => null,
            ]);
        }

        $payment = $this->payphoneService->findPaymentByClientTransactionId($clientTransactionId);

        if (! $payment) {
            return response()->view('public.payphone-result', [
                'approved' => false,
                'alreadyPaid' => false,
                'appointment' => null,
                'payment' => null,
                'confirmation' => [
                    'message' => "No se encontró el registro de pago local para la transacción {$clientTransactionId}.",
                    'payload' => ['id' => $payphoneId, 'clientTransactionId' => $clientTransactionId],
                ],
                'retryUrl' => null,
            ]);
        }

        $confirmation = $this->payphoneService->confirmTransaction($payphoneId, $clientTransactionId);
        $appointment = $this->payphoneService->processConfirmedPayment($payment, $confirmation);
        $freshPayment = $appointment->payments()->latest('id')->first() ?? $payment;

        $approved = ! empty($confirmation['approved']) || $freshPayment->status === PaymentStatus::PAID;

        return response()->view('public.payphone-result', [
            'approved' => $approved,
            'alreadyPaid' => false,
            'appointment' => $appointment,
            'payment' => $freshPayment,
            'confirmation' => $confirmation,
            'retryUrl' => $approved ? null : URL::signedRoute('payphone.checkout', ['appointment' => $appointment->id]),
        ]);
    }
}
