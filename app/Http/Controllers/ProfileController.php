<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\User;
use App\Services\OtpService;
use App\Services\PhoneService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    protected OtpService $otpService;
    protected PhoneService $phoneService;

    public function __construct(OtpService $otpService, PhoneService $phoneService)
    {
        $this->otpService = $otpService;
        $this->phoneService = $phoneService;
    }

    public function index()
    {
        $user = Auth::user();
        return view('account.profile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'age' => ['nullable', 'integer', 'min:16', 'max:110'],
            'date_of_birth' => ['nullable', 'date'],
            'phone' => ['nullable', 'string', 'max:25'],
        ]);

        $submittedEmail = strtolower(trim($request->email));
        $submittedPhone = trim($request->phone ?? '');
        $normalizedPhone = $submittedPhone ? $this->phoneService->normalize($submittedPhone) : null;

        // Security check: NEVER allow assigning role, verification timestamps, etc.
        $user->name = trim($request->name);
        $user->age = $request->age;
        $user->date_of_birth = $request->date_of_birth;

        $emailChanged = ($submittedEmail !== strtolower($user->email));
        $phoneChanged = ($normalizedPhone && $normalizedPhone !== $user->phone_normalized);

        // If email changed, require verification before applying
        if ($emailChanged) {
            $request->session()->put('pending_new_email', $submittedEmail);
            $this->otpService->createAndSendEmailOtp($submittedEmail, 'contact_change_email', null, $user);
        }

        // If phone changed, require verification before applying
        if ($phoneChanged) {
            $request->session()->put('pending_new_phone', $normalizedPhone);
            $request->session()->put('pending_raw_phone', $submittedPhone);
            $this->otpService->createAndSendSmsOtp($normalizedPhone, 'contact_change_phone', null, $user);
        }

        $user->save();

        if ($emailChanged || $phoneChanged) {
            $msg = 'Basic details saved. ';
            if ($emailChanged) {
                $msg .= 'A verification code was sent to your new email (' . $this->phoneService->maskEmail($submittedEmail) . '). ';
            }
            if ($phoneChanged) {
                $msg .= 'A verification SMS was sent to your new mobile (' . $this->phoneService->mask($normalizedPhone) . '). ';
            }
            return back()->with('info', $msg . 'Please confirm the code below to finalize.');
        }

        return back()->with('success', 'Profile details updated successfully.');
    }

    public function verifyContactChange(Request $request)
    {
        $request->validate([
            'type' => ['required', 'in:email,phone'],
            'code' => ['required', 'string', 'regex:/^\d{6}$/'],
        ]);

        $user = Auth::user();
        $type = $request->type;

        if ($type === 'email') {
            $newEmail = $request->session()->get('pending_new_email');
            if (! $newEmail) {
                return back()->with('error', 'No pending email change request found.');
            }

            $result = $this->otpService->verifyOtp($newEmail, 'contact_change_email', $request->code);
            if (! $result['success']) {
                return back()->withErrors(['code' => $result['message']]);
            }

            $user->email = $newEmail;
            $user->email_verified_at = now();
            $user->save();
            $request->session()->forget('pending_new_email');

            return back()->with('success', 'Email address successfully updated and verified.');
        } else {
            $newPhone = $request->session()->get('pending_new_phone');
            $rawPhone = $request->session()->get('pending_raw_phone');
            if (! $newPhone) {
                return back()->with('error', 'No pending mobile change request found.');
            }

            $result = $this->otpService->verifyOtp($newPhone, 'contact_change_phone', $request->code);
            if (! $result['success']) {
                return back()->withErrors(['code' => $result['message']]);
            }

            $user->phone = $rawPhone ?? $newPhone;
            $user->phone_normalized = $newPhone;
            $user->phone_verified_at = now();
            $user->save();
            $request->session()->forget(['pending_new_phone', 'pending_raw_phone']);

            return back()->with('success', 'Mobile number successfully updated and verified.');
        }
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = Auth::user();
        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('success', 'Password updated successfully.');
    }

    public function addresses()
    {
        $user = Auth::user();
        $addresses = $user->addresses()->latest()->get();
        return view('account.addresses', compact('addresses'));
    }

    public function storeAddress(Request $request)
    {
        $request->validate([
            'recipient_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'address_line_1' => ['required', 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:20'],
            'country' => ['nullable', 'string', 'max:100'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        $user = Auth::user();

        if ($request->boolean('is_default')) {
            $user->addresses()->update(['is_default' => false]);
        }

        $user->addresses()->create([
            'recipient_name' => $request->recipient_name,
            'phone' => $request->phone,
            'address_line_1' => $request->address_line_1,
            'address_line_2' => $request->address_line_2,
            'city' => $request->city,
            'state' => $request->state,
            'postal_code' => $request->postal_code,
            'country' => $request->country ?? 'India',
            'is_default' => $request->boolean('is_default') || $user->addresses()->count() === 0,
        ]);

        return back()->with('success', 'New address added.');
    }

    public function deleteAddress($id)
    {
        $address = Address::where('user_id', Auth::id())->findOrFail($id);
        $address->delete();

        return back()->with('success', 'Address removed.');
    }

    public function setDefaultAddress($id)
    {
        $user = Auth::user();
        $user->addresses()->update(['is_default' => false]);
        $address = $user->addresses()->findOrFail($id);
        $address->is_default = true;
        $address->save();

        return back()->with('success', 'Default delivery address updated.');
    }
}
