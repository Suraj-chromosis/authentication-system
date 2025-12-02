<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\EmailVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;


class AuthController extends Controller
{
    /**
     * Show the signup form
     */
    public function showSignupForm()
    {
        return view('auth.signup');
    }

    /**
     * Handle user signup
     */
    public function signup(Request $request)
    {
        // Validate the request
       $validator = Validator::make($request->all(), [
            'email' => [
            'required',
            'email',
            'max:255',
            // MODIFIED: Use the Rule class to ignore users where email_verified_at is NULL
            Rule::unique('users', 'email')->where(function ($query) {
                return $query->whereNotNull('email_verified_at');
            }),
        ],
            'password' => 'required|min:8|max:128|confirmed', // 'confirmed' checks password_confirmation
            'password_confirmation' => 'required', // explicitly require confirm password
            'terms_agreed' => 'required|accepted',
        ], [
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email address is already registered.',

            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters long.',
            'password.confirmed' => 'Passwords do not match.',

            'password_confirmation.required' => 'Please confirm your password.', // confirm password message

            'terms_agreed.required' => 'You must agree to the Terms & Conditions.',
            'terms_agreed.accepted' => 'You must agree to the Terms & Conditions.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput($request->except(['password', 'password_confirmation']));
        }

        try {
    // 1. Check if an unverified user already exists with this email
    $user = \App\Models\User::where('email', $request->email)
                             ->whereNull('email_verified_at')
                             ->first();

    if ($user) {
        // SCENARIO 1: Existing UNVERIFIED user found (from the modified validation)

        // Update their password and timestamp fields (e.g., updated_at)
        $user->update([
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            // Do not update email_verified_at, keep it null
        ]);

        $message = 'Welcome back! We updated your password. Please check your email for a new verification code.';

        } else {
            // SCENARIO 2: No existing UNVERIFIED user found (create a new one)

            $user = \App\Models\User::create([
                'email' => $request->email,
                'password' => \Illuminate\Support\Facades\Hash::make($request->password),
                'email_verified_at' => null,
            ]);

            $message = 'Account created! Please check your email for the verification code.';
        }

        // Generate and send OTP (applies to both updated and newly created user)
        $this->generateAndSendOtp($user);

        // Store user email in session for OTP verification
        session(['verification_email' => $user->email]);

        return redirect()->route('otp.form', ['email' => base64_encode($user->email)])
            ->with('success', $message);

        } catch (\Exception $e) {
            // Make sure to include \Log::error or similar for real apps!
            return back()
                ->withInput($request->except(['password', 'password_confirmation']))
                ->with('error', 'Something went wrong during signup. Please try again.');
        }
    }

    // Check email exist
    public function checkEmail(Request $request)
        {
            $exists = \App\Models\User::where('email', $request->email)
                                    ->whereNotNull('email_verified_at')
                                    ->exists();

            return response()->json([
                'exists' => $exists
            ]);
        }

    /**
     * Show OTP verification form
     */
    public function showOtpForm($email)
    {
        $decodedEmail = base64_decode($email);

        // Check if user exists and is not verified
        $user = User::where('email', $decodedEmail)->first();

        if (!$user || $user->email_verified_at) {
            return redirect()->route('signup')->with('error', 'Invalid verification link.');
        }

        return view('auth.verify-otp', compact('decodedEmail'));
    }

    /**
     * Verify OTP
     */
    public function verifyOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'otp' => 'required|string|size:6',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator);
        }

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->with('error', 'User not found.');
        }

        // Check OTP
        $verification = EmailVerification::where('email', $request->email)
            ->where('otp', $request->otp)
            ->where('expires_at', '>', Carbon::now())
            ->first();

        if (!$verification) {
            return back()->with('error', 'Invalid or expired verification code.');
        }

        try {
            // Mark email as verified
            $user->update([
                'email_verified_at' => Carbon::now()
            ]);

            // Delete the verification record
            $verification->delete();

            // Clear session
            session()->forget('verification_email');

            return redirect()->route('login')
                ->with('success', 'Email verified successfully! You can now login to your account.');

        } catch (\Exception $e) {
            return back()->with('error', 'Verification failed. Please try again.');
        }
    }

    /**
     * Resend OTP
     */
    public function resendOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator);
        }

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->with('error', 'User not found.');
        }

        if ($user->email_verified_at) {
            return back()->with('error', 'Email is already verified.');
        }

        try {
            // Generate and send new OTP
            $this->generateAndSendOtp($user);

            return back()->with('success', 'Verification code sent successfully!');

        } catch (\Exception $e) {
            return back()->with('error', 'Failed to send verification code. Please try again.');
        }
    }

    /**
     * Show login form
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle login
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
            'g-recaptcha-response' => 'required',
        ]);


        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Verify reCAPTCHA
        $recaptchaResponse = $request->input('g-recaptcha-response');
        if (!$this->verifyRecaptcha($recaptchaResponse, 'login')) {
            return back()->with('error', 'reCAPTCHA verification failed. Please try again.')->withInput();
        }


        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->with('error', 'Invalid email or password.');
        }

        if (!$user->email_verified_at) {
            // Regenerate and send OTP for unverified users
            return back()->with('error', 'Please Use SSO to Login.');
        }

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password], $request->filled('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->with('error', 'Invalid email or password.');
    }

    /**
     * Verify reCAPTCHA response with Google
     */
    private function verifyRecaptcha($recaptchaResponse, $action = 'login')
    {
        if (empty($recaptchaResponse)) {
            return false;
        }

        $secretKey = config('services.recaptcha.secret_key');

        $response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$secretKey}&response={$recaptchaResponse}");
        $responseData = json_decode($response, true);

        if (isset($responseData['success']) && $responseData['success'] === true) {
            // Check action + score threshold
            if ($responseData['action'] === $action && $responseData['score'] >= 0.5) {
                return true;
            }
        }

        return false;
    }



    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }

    /**
     * Show dashboard
     */
    public function dashboard()
    {
        return view('dashboard');
    }

    /**
     * Generate and send OTP
     */
    private function generateAndSendOtp(User $user)
    {
        // Delete any existing verification records for this email
        EmailVerification::where('email', $user->email)->delete();

        // Generate 6-digit OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Create verification record
        EmailVerification::create([
            'email' => $user->email,
            'otp' => $otp,
            'expires_at' => Carbon::now()->addMinutes(10), // OTP expires in 10 minutes
        ]);

        // Send simple text email for debugging
        try {
            Mail::raw('Your OTP is: ' . $otp, function ($message) use ($user) {
                $message->from(config('mail.from.address'), config('mail.from.name'));
                $message->to($user->email)
                        ->subject('Email Verification Code');
            });
        } catch (\Exception $e) {
            // Log the error but don't throw it
            Log::error('Failed to send OTP email: ' . $e->getMessage());
        }
    }
}
