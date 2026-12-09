<?php

namespace Tests\Feature;

use App\Mail\OtpVerificationMail;
use App\Models\Address;
use App\Models\Order;
use App\Models\OtpChallenge;
use App\Models\PendingRegistration;
use App\Models\User;
use App\Services\OtpService;
use App\Services\PhoneService;
use App\Services\Sms\SmsProviderInterface;
use App\Services\Sms\TestingSmsProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class OtpAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected TestingSmsProvider $smsProvider;
    protected PhoneService $phoneService;
    protected OtpService $otpService;

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
        TestingSmsProvider::reset();

        $this->smsProvider = new TestingSmsProvider();
        $this->app->instance(SmsProviderInterface::class, $this->smsProvider);

        $this->phoneService = $this->app->make(PhoneService::class);
        $this->otpService = new OtpService($this->smsProvider, $this->phoneService);
        $this->app->instance(OtpService::class, $this->otpService);
    }

    /*
    |--------------------------------------------------------------------------
    | Registration Flow Tests
    |--------------------------------------------------------------------------
    */

    public function test_valid_registration_creates_pending_record_and_dispatches_email_otp(): void
    {
        $response = $this->post('/register', [
            'name' => 'Vikram Singhania',
            'email' => 'vikram@nexawear.com',
            'phone' => '+91 98765 43210',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'age' => 28,
        ]);

        $response->assertRedirect(route('verification.email'));
        $this->assertDatabaseHas('pending_registrations', [
            'email' => 'vikram@nexawear.com',
            'name' => 'Vikram Singhania',
            'phone_normalized' => '+919876543210',
        ]);

        // Assert unverified user is not in users table yet
        $this->assertDatabaseMissing('users', ['email' => 'vikram@nexawear.com']);
        $this->assertGuest();

        // Assert email OTP was queued/sent
        Mail::assertSent(OtpVerificationMail::class, function ($mail) {
            return $mail->hasTo('vikram@nexawear.com') && strlen($mail->otp) === 6;
        });
    }

    public function test_registration_rejects_duplicate_email(): void
    {
        User::create([
            'name' => 'Existing User',
            'email' => 'duplicate@nexawear.com',
            'phone' => '+919876500001',
            'phone_normalized' => '+919876500001',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);

        $response = $this->post('/register', [
            'name' => 'Second User',
            'email' => 'duplicate@nexawear.com',
            'phone' => '+91 98765 00002',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_registration_rejects_invalid_phone_format(): void
    {
        $response = $this->post('/register', [
            'name' => 'Invalid Phone User',
            'email' => 'user@nexawear.com',
            'phone' => '1234', // invalid short digits
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertSessionHasErrors('phone');
        $this->assertGuest();
    }

    public function test_registration_rejects_duplicate_normalized_phone(): void
    {
        User::create([
            'name' => 'Existing Phone User',
            'email' => 'first@nexawear.com',
            'phone' => '+91 99250 70310',
            'phone_normalized' => '+919925070310',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);

        // Attempt registering with different formatting of same normalized number
        $response = $this->post('/register', [
            'name' => 'Second Phone User',
            'email' => 'second@nexawear.com',
            'phone' => '09925070310',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertSessionHasErrors('phone');
        $this->assertGuest();
    }

    public function test_email_verification_activates_account_and_logs_in(): void
    {
        // 1. Submit Registration
        $this->post('/register', [
            'name' => 'Aarav Mehta',
            'email' => 'aarav@nexawear.com',
            'phone' => '+91 98111 22233',
            'password' => 'Secret123!',
            'password_confirmation' => 'Secret123!',
            'age' => 30,
        ]);

        $pending = PendingRegistration::where('email', 'aarav@nexawear.com')->firstOrFail();
        $this->assertNotNull($pending);

        // Capture plain email OTP from mail fake
        $mailable = null;
        Mail::assertSent(OtpVerificationMail::class, function ($mail) use (&$mailable) {
            $mailable = $mail;
            return true;
        });
        $plainEmailOtp = $mailable->otp;

        // 2. Submit Email OTP Verification
        $verifyEmailResponse = $this->withSession(['pending_registration_token' => $pending->token])
            ->post('/verify-email', [
                'code' => $plainEmailOtp,
            ]);

        // Account is immediately activated and redirected to home (no phone OTP required)
        $verifyEmailResponse->assertRedirect(route('home'));

        // Assert user is now created in users table with email verified
        $createdUser = User::where('email', 'aarav@nexawear.com')->first();
        $this->assertNotNull($createdUser);
        $this->assertNotNull($createdUser->email_verified_at);
        $this->assertEquals('+919811122233', $createdUser->phone_normalized);
        $this->assertEquals('customer', $createdUser->role);

        // Assert user is now fully authenticated
        $this->assertAuthenticatedAs($createdUser);
    }

    /*
    |--------------------------------------------------------------------------
    | OTP Behavior, Expiry, Consumption, & Limits Tests
    |--------------------------------------------------------------------------
    */

    public function test_correct_otp_is_accepted_and_incorrect_is_rejected(): void
    {
        $email = 'client@example.com';
        $result = $this->otpService->createAndSendEmailOtp($email, 'test_purpose');
        $this->assertTrue($result['success']);

        $mailable = null;
        Mail::assertSent(OtpVerificationMail::class, function ($mail) use (&$mailable) {
            $mailable = $mail;
            return true;
        });
        $correctOtp = $mailable->otp;

        // Incorrect OTP rejected
        $wrongResult = $this->otpService->verifyOtp($email, 'test_purpose', '000000');
        $this->assertFalse($wrongResult['success']);
        $this->assertEquals('incorrect', $wrongResult['error']);

        // Correct OTP accepted
        $correctResult = $this->otpService->verifyOtp($email, 'test_purpose', $correctOtp);
        $this->assertTrue($correctResult['success']);
    }

    public function test_otp_expires_after_five_minutes(): void
    {
        $email = 'expiry@example.com';
        $this->otpService->createAndSendEmailOtp($email, 'test_purpose');

        $mailable = null;
        Mail::assertSent(OtpVerificationMail::class, function ($mail) use (&$mailable) {
            $mailable = $mail;
            return true;
        });
        $otp = $mailable->otp;

        // Fast forward 5 minutes and 1 second
        Carbon::setTestNow(now()->addMinutes(5)->addSecond());

        $result = $this->otpService->verifyOtp($email, 'test_purpose', $otp);
        $this->assertFalse($result['success']);
        $this->assertEquals('expired', $result['error']);

        Carbon::setTestNow(); // Reset clock
    }

    public function test_consumed_otp_cannot_be_reused(): void
    {
        $email = 'reuse@example.com';
        $this->otpService->createAndSendEmailOtp($email, 'test_purpose');

        $mailable = null;
        Mail::assertSent(OtpVerificationMail::class, function ($mail) use (&$mailable) {
            $mailable = $mail;
            return true;
        });
        $otp = $mailable->otp;

        // First verification succeeds
        $firstVerify = $this->otpService->verifyOtp($email, 'test_purpose', $otp);
        $this->assertTrue($firstVerify['success']);

        // Second verification with same OTP is rejected as consumed
        $secondVerify = $this->otpService->verifyOtp($email, 'test_purpose', $otp);
        $this->assertFalse($secondVerify['success']);
        $this->assertEquals('consumed', $secondVerify['error']);
    }

    public function test_email_otp_cannot_verify_mobile_or_other_purpose(): void
    {
        $email = 'cross@example.com';
        $this->otpService->createAndSendEmailOtp($email, 'registration_email');

        $mailable = null;
        Mail::assertSent(OtpVerificationMail::class, function ($mail) use (&$mailable) {
            $mailable = $mail;
            return true;
        });
        $otp = $mailable->otp;

        // Try using email OTP for mobile purpose
        $mismatchResult = $this->otpService->verifyOtp($email, 'registration_phone', $otp);
        $this->assertFalse($mismatchResult['success']);
        $this->assertEquals('not_found', $mismatchResult['error']);
    }

    public function test_resend_invalidates_previous_otp_and_enforces_cooldown(): void
    {
        $email = 'resend@example.com';
        $firstSend = $this->otpService->createAndSendEmailOtp($email, 'test_purpose');
        $this->assertTrue($firstSend['success']);

        // Immediate resend within 60s cooldown is blocked
        $cooldownSend = $this->otpService->createAndSendEmailOtp($email, 'test_purpose');
        $this->assertFalse($cooldownSend['success']);
        $this->assertEquals('cooldown', $cooldownSend['error']);

        // Fast forward 61 seconds
        Carbon::setTestNow(now()->addSeconds(61));

        $secondSend = $this->otpService->createAndSendEmailOtp($email, 'test_purpose');
        $this->assertTrue($secondSend['success']);

        // Assert previous challenge was marked invalidated
        $previousChallenge = OtpChallenge::find($firstSend['challenge_id']);
        $this->assertNotNull($previousChallenge->invalidated_at);

        Carbon::setTestNow();
    }

    public function test_attempt_limits_are_enforced_after_five_failed_tries(): void
    {
        $email = 'attempts@example.com';
        $this->otpService->createAndSendEmailOtp($email, 'test_purpose');

        for ($i = 0; $i < 5; $i++) {
            $result = $this->otpService->verifyOtp($email, 'test_purpose', '111111');
            $this->assertFalse($result['success']);
        }

        // 6th attempt should report too_many_attempts
        $sixthResult = $this->otpService->verifyOtp($email, 'test_purpose', '111111');
        $this->assertFalse($sixthResult['success']);
        $this->assertEquals('too_many_attempts', $sixthResult['error']);
    }

    /*
    |--------------------------------------------------------------------------
    | Returning User OTP Login Tests
    |--------------------------------------------------------------------------
    /*
    |--------------------------------------------------------------------------
    /*
    |--------------------------------------------------------------------------
    | Login Tests (Admin Bypass & Customer Email-Only OTP)
    |--------------------------------------------------------------------------
    */

    public function test_login_screen_does_not_expose_demo_credentials_or_separate_otp_banner(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertDontSee('QUICK DEMO CREDENTIALS');
        $response->assertDontSee('admin@gmail.com');
        $response->assertDontSee('1234567890');
        $response->assertDontSee('Prefer passwordless sign in?');
        $response->assertDontSee('OTP SIGN IN &rarr;');
        $response->assertSee('CONTINUE SECURELY');
        $response->assertSee('Security Verification');
    }

    public function test_admin_login_bypasses_all_otp_completely(): void
    {
        $admin = User::create([
            'name' => 'Alexander Vance',
            'email' => 'admin@nexawear.com',
            'phone' => '+91 98765 00000',
            'phone_normalized' => '+919876500000',
            'password' => Hash::make('AdminSecret123!'),
            'role' => 'admin',
            'is_active' => true,
        ]);
        $admin->email_verified_at = now();
        $admin->save();

        $loginResponse = $this->post('/login', [
            'email' => 'admin@nexawear.com',
            'password' => 'AdminSecret123!',
        ]);

        // Admin is logged in immediately without any OTP verification
        $loginResponse->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        // Neither email nor SMS OTP was dispatched
        Mail::assertNothingSent();
        $this->assertCount(0, TestingSmsProvider::$sentMessages);
    }

    public function test_customer_login_requires_email_otp_and_authenticates_without_mobile_otp(): void
    {
        $user = User::create([
            'name' => 'Secured Gentleman',
            'email' => 'secured@nexawear.com',
            'phone' => '+91 99887 76655',
            'phone_normalized' => '+919988776655',
            'password' => Hash::make('SecretPass123!'),
            'role' => 'customer',
            'is_active' => true,
        ]);
        $user->email_verified_at = now();
        $user->save();

        // 1. Submit email and password
        $loginResponse = $this->post('/login', [
            'email' => 'secured@nexawear.com',
            'password' => 'SecretPass123!',
        ]);

        $loginResponse->assertRedirect(route('login.verify.email'));
        $this->assertGuest();

        // Capture Email OTP
        $mailable = null;
        Mail::assertSent(OtpVerificationMail::class, function ($mail) use (&$mailable) {
            $mailable = $mail;
            return true;
        });
        $this->assertNotNull($mailable);
        $plainEmailOtp = $mailable->otp;

        // 2. Submit wrong email OTP -> rejected
        $wrongEmailResponse = $this->post(route('login.verify.email.submit'), [
            'code' => '000000',
        ]);
        $wrongEmailResponse->assertSessionHasErrors('code');
        $this->assertGuest();

        // 3. Submit valid email OTP -> authenticated immediately! (No mobile OTP required)
        $validEmailResponse = $this->post(route('login.verify.email.submit'), [
            'code' => $plainEmailOtp,
        ]);
        $validEmailResponse->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);

        // Assert 0 mobile SMS OTPs were sent
        $this->assertCount(0, TestingSmsProvider::$sentMessages);
    }

    public function test_customer_login_via_mobile_identifier_with_password_triggers_email_otp(): void
    {
        $user = User::create([
            'name' => 'Mobile Login User',
            'email' => 'mobileclient@nexawear.com',
            'phone' => '+91 98222 33344',
            'phone_normalized' => '+919822233344',
            'password' => Hash::make('Password789!'),
            'role' => 'customer',
            'is_active' => true,
        ]);
        $user->email_verified_at = now();
        $user->save();

        // Submit mobile number as identifier
        $loginResponse = $this->post('/login', [
            'email' => '+91 98222 33344',
            'password' => 'Password789!',
        ]);

        $loginResponse->assertRedirect(route('login.verify.email'));
        $this->assertGuest();

        // Get email OTP
        $mailable = null;
        Mail::assertSent(OtpVerificationMail::class, function ($mail) use (&$mailable) {
            $mailable = $mail;
            return true;
        });
        $this->assertNotNull($mailable);

        // Verify Email OTP -> immediately authenticated!
        $this->post(route('login.verify.email.submit'), ['code' => $mailable->otp])
            ->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($user);
        $this->assertCount(0, TestingSmsProvider::$sentMessages);
    }

    public function test_inactive_accounts_cannot_login(): void
    {
        User::create([
            'name' => 'Deactivated User',
            'email' => 'deactivated@nexawear.com',
            'phone' => '+91 98000 00000',
            'phone_normalized' => '+919800000000',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'is_active' => false,
        ]);

        $response = $this->post('/login', [
            'email' => 'deactivated@nexawear.com',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
        Mail::assertNothingSent();
    }

    public function test_login_resend_cooldown_is_enforced(): void
    {
        $user = User::create([
            'name' => 'Cooldown Tester',
            'email' => 'cooldown@nexawear.com',
            'phone' => '+91 98777 66554',
            'phone_normalized' => '+919877766554',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'is_active' => true,
        ]);

        $this->post('/login', [
            'email' => 'cooldown@nexawear.com',
            'password' => 'password123',
        ]);

        // Immediate resend email OTP within 60s is blocked by cooldown
        $resendResponse = $this->post(route('login.verify.email.resend'));
        $resendResponse->assertSessionHas('error');

        // Fast forward 61 seconds
        Carbon::setTestNow(now()->addSeconds(61));

        $resendAllowedResponse = $this->post(route('login.verify.email.resend'));
        $resendAllowedResponse->assertSessionHas('success');

        Carbon::setTestNow();
    }

    /*
    |--------------------------------------------------------------------------
    | Middleware Protection Tests
    |--------------------------------------------------------------------------
    */

    public function test_unverified_customer_cannot_access_checkout(): void
    {
        $unverifiedUser = User::create([
            'name' => 'Unverified User',
            'email' => 'unverified@example.com',
            'phone' => '+91 98111 00000',
            'phone_normalized' => '+919811100000',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'is_active' => true,
        ]);

        $response = $this->actingAs($unverifiedUser)->get(route('checkout.index'));
        $response->assertRedirect(route('user.verify.email.notice'));
    }

    public function test_unverified_customer_cannot_initiate_payment(): void
    {
        $unverifiedUser = User::create([
            'name' => 'Unverified Payer',
            'email' => 'unverified_payer@example.com',
            'phone' => '+91 98222 00000',
            'phone_normalized' => '+919822200000',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'is_active' => true,
        ]);

        $response = $this->actingAs($unverifiedUser)->post(route('checkout.pay'), [
            'recipient_name' => 'Test Recipient',
            'phone' => '+91 98222 00000',
            'address_line_1' => '123 Atelier Street',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
            'postal_code' => '400001',
        ]);

        $response->assertRedirect(route('user.verify.email.notice'));
    }

    public function test_verified_customer_can_access_checkout_and_profile(): void
    {
        $verifiedUser = User::create([
            'name' => 'Verified Customer',
            'email' => 'verified@example.com',
            'phone' => '+91 98333 44455',
            'phone_normalized' => '+919833344455',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'is_active' => true,
        ]);
        $verifiedUser->email_verified_at = now();
        $verifiedUser->phone_verified_at = now();
        $verifiedUser->save();

        $profileResponse = $this->actingAs($verifiedUser)->get(route('account.profile'));
        $profileResponse->assertStatus(200);
        $profileResponse->assertSee('CLIENT PROFILE');
    }
}

