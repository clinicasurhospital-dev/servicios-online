<?php

namespace Tests\Feature;

use App\Domain\Appointments\Enums\AppointmentStatus;
use App\Domain\Payments\Enums\PaymentMethod;
use App\Domain\Payments\Enums\PaymentStatus;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\Specialty;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class PayphonePaymentTest extends TestCase
{
    protected function createPendingAppointment(float $price = 45.00): Appointment
    {
        $patientUser = User::factory()->create([
            'email' => 'paciente.payphone@surhospital.net',
        ]);
        $patientUser->assignRole('PATIENT');

        $patient = Patient::create([
            'user_id' => $patientUser->id,
            'identification_type' => 'CEDULA',
            'identification_number' => '0999888777',
            'first_name' => 'María',
            'last_name' => 'Gómez',
            'email' => 'paciente.payphone@surhospital.net',
            'phone' => '0991234567',
            'gender' => 'FEMALE',
            'birth_date' => '1992-05-10',
        ]);

        $doctorUser = User::factory()->create(['name' => 'Dr. Roberto López']);
        $doctorUser->assignRole('DOCTOR');

        $doctor = Doctor::create([
            'user_id' => $doctorUser->id,
            'license_number' => 'CMP-PP-001',
            'default_consultation_price' => $price,
            'is_active' => true,
        ]);

        $specialty = Specialty::create([
            'name' => 'Dermatología Payphone Test',
            'slug' => 'dermatologia-payphone-test',
            'base_price' => $price,
            'default_duration_minutes' => 30,
            'is_active' => true,
        ]);

        $appointment = Appointment::create([
            'code' => 'SUR-2026-99101',
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'specialty_id' => $specialty->id,
            'start_at' => now()->addDays(2)->setTime(10, 0),
            'end_at' => now()->addDays(2)->setTime(10, 30),
            'status' => AppointmentStatus::PENDING_PAYMENT,
            'price' => $price,
        ]);

        Payment::create([
            'appointment_id' => $appointment->id,
            'payment_method' => PaymentMethod::PAYPHONE,
            'gateway_name' => 'payphone',
            'amount' => $price,
            'currency' => 'USD',
            'status' => PaymentStatus::PENDING,
        ]);

        return $appointment;
    }

    public function test_signed_checkout_renders_payphone_box_with_referrer_header(): void
    {
        config([
            'services.payphone.enabled' => true,
            'services.payphone.token' => 'test-payphone-token',
            'services.payphone.store_id' => 'test-store-id',
            'services.payphone.tax_rate' => 0,
        ]);

        $appointment = $this->createPendingAppointment(45.00);
        $signedUrl = URL::signedRoute('payphone.checkout', ['appointment' => $appointment->id]);

        $response = $this->get($signedUrl);

        $response->assertStatus(200);
        $response->assertHeader('Referrer-Policy', 'origin-when-cross-origin');
        $response->assertSee('PPaymentButtonBox');
        $response->assertSee('https://cdn.payphonetodoesposible.com/box/v2.0/payphone-payment-box.js', false);
        $response->assertSee('test-store-id');

        $payment = $appointment->payments()->first();
        $this->assertNotNull($payment->gateway_transaction_id);
        $this->assertStringStartsWith('SUR-2026-99101-', $payment->gateway_transaction_id);
    }

    public function test_unsigned_checkout_rejects_unauthenticated_visitor(): void
    {
        $appointment = $this->createPendingAppointment();

        $this->get(route('payphone.checkout', ['appointment' => $appointment->id]))
            ->assertStatus(403);
    }

    public function test_payphone_callback_confirms_approved_payment_and_appointment(): void
    {
        Mail::fake();

        config([
            'services.payphone.enabled' => true,
            'services.payphone.token' => 'test-payphone-token',
            'services.payphone.confirm_url' => 'https://paymentbox.payphonetodoesposible.com/api/confirm',
        ]);

        $appointment = $this->createPendingAppointment(45.00);
        $payment = $appointment->payments()->first();
        $clientTxId = 'SUR-2026-99101-ABC123';
        $payment->update(['gateway_transaction_id' => $clientTxId]);

        Http::fake([
            'https://paymentbox.payphonetodoesposible.com/api/confirm' => Http::response([
                'statusCode' => 3,
                'transactionStatus' => 'Approved',
                'authorizationCode' => 'PP-AUTH-777',
                'transactionId' => 23178284,
                'clientTransactionId' => $clientTxId,
                'cardBrand' => 'Visa Banco Pichincha',
                'lastDigits' => 'XX12',
                'amount' => 4500,
                'currency' => 'USD',
            ], 200),
        ]);

        $response = $this->get(route('payphone.callback', [
            'id' => 23178284,
            'clientTransactionId' => $clientTxId,
        ]));

        $response->assertStatus(200);
        $response->assertSee('Pago Confirmado');
        $response->assertSee('PP-AUTH-777');

        $appointment->refresh();
        $payment->refresh();

        $this->assertEquals(AppointmentStatus::CONFIRMED, $appointment->status);
        $this->assertEquals(PaymentStatus::PAID, $payment->status);
        $this->assertEquals('23178284', $payment->gateway_transaction_id);
        $this->assertNotNull($payment->paid_at);
    }

    public function test_payphone_callback_keeps_pending_when_transaction_is_cancelled(): void
    {
        config([
            'services.payphone.enabled' => true,
            'services.payphone.token' => 'test-payphone-token',
            'services.payphone.confirm_url' => 'https://paymentbox.payphonetodoesposible.com/api/confirm',
        ]);

        $appointment = $this->createPendingAppointment(45.00);
        $payment = $appointment->payments()->first();
        $clientTxId = 'SUR-2026-99101-CAN999';
        $payment->update(['gateway_transaction_id' => $clientTxId]);

        Http::fake([
            'https://paymentbox.payphonetodoesposible.com/api/confirm' => Http::response([
                'statusCode' => 2,
                'transactionStatus' => 'Canceled',
                'message' => 'Transacción cancelada por el usuario',
                'transactionId' => 999111,
                'clientTransactionId' => $clientTxId,
            ], 200),
        ]);

        $response = $this->get(route('payphone.callback', [
            'id' => 999111,
            'clientTransactionId' => $clientTxId,
        ]));

        $response->assertStatus(200);
        $response->assertSee('No se confirmó el pago');
        $response->assertSee('Reintentar Pago con Payphone');

        $appointment->refresh();
        $payment->refresh();

        $this->assertEquals(AppointmentStatus::PENDING_PAYMENT, $appointment->status);
        $this->assertEquals(PaymentStatus::PENDING, $payment->status);
    }
}
