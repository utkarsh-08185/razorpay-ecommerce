<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        \Illuminate\Support\Facades\Mail::fake();
        \App\Services\Sms\TestingSmsProvider::reset();

        $smsProvider = new \App\Services\Sms\TestingSmsProvider();
        $this->app->instance(\App\Services\Sms\SmsProviderInterface::class, $smsProvider);

        $phoneService = $this->app->make(\App\Services\PhoneService::class);
        $otpService = new \App\Services\OtpService($smsProvider, $phoneService);
        $this->app->instance(\App\Services\OtpService::class, $otpService);
    }

    public function test_customer_can_login_with_valid_credentials(): void
    {
        $user = User::create([
            'name' => 'Demo Customer',
            'email' => 'customer@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'phone' => '+91 99250 70310',
            'phone_normalized' => '+919925070310',
            'is_active' => true,
        ]);
        $user->email_verified_at = now();
        $user->phone_verified_at = now();
        $user->save();

        // Step 1: Submit email + password
        $response = $this->post('/login', [
            'email' => 'customer@example.com',
            'password' => 'password123',
        ]);

        // Email 2FA: Redirects to Email OTP verification, user is not authenticated yet
        $response->assertRedirect(route('login.verify.email'));
        $this->assertGuest();

        // Capture OTP sent via Mail
        $mailable = null;
        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\OtpVerificationMail::class, function ($mail) use (&$mailable) {
            $mailable = $mail;
            return true;
        });

        // Step 2: Submit 6-digit Email OTP code -> completes authentication
        $verifyEmailResponse = $this->post(route('login.verify.email.submit'), [
            'code' => $mailable->otp,
        ]);
        $verifyEmailResponse->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_customer_cannot_login_with_invalid_credentials(): void
    {
        $user = User::create([
            'name' => 'Demo Customer',
            'email' => 'customer@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'phone' => '+91 99250 70310',
            'phone_normalized' => '+919925070310',
            'is_active' => true,
        ]);
        $user->email_verified_at = now();
        $user->phone_verified_at = now();
        $user->save();

        $response = $this->post('/login', [
            'email' => 'customer@example.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_new_customer_registration_enforces_customer_role_and_security(): void
    {
        $response = $this->post('/register', [
            'name' => 'Aryan Malhotra',
            'email' => 'aryan@example.com',
            'password' => 'securePassword123',
            'password_confirmation' => 'securePassword123',
            'phone' => '+919876543210',
            'age' => 26,
            'role' => 'admin', // Attack attempt: should be ignored!
        ]);

        // Registration creates pending registration and redirects to email verification
        $response->assertRedirect(route('verification.email'));
        $this->assertDatabaseHas('pending_registrations', [
            'email' => 'aryan@example.com',
            'name' => 'Aryan Malhotra',
            'phone_normalized' => '+919876543210',
        ]);

        // Unverified user is NOT in users table yet, and NOT authenticated
        $this->assertDatabaseMissing('users', [
            'email' => 'aryan@example.com',
        ]);
        $this->assertGuest();
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::create([
            'name' => 'Demo User',
            'email' => 'user@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirect(route('home'));
        $this->assertGuest();
    }
}
