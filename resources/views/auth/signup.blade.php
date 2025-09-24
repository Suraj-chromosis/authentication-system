@extends('layouts.app')

@section('title', 'Signup')


@push('styles')
<style>
   * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Space Grotesk", "Noto Sans", sans-serif;
            background-color: white;
            min-height: 100vh;
        }

        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.9);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            display: none;
        }

        .loading-spinner {
            width: 40px;
            height: 40px;
            border: 4px solid #dce7f3;
            border-top: 4px solid #3b82f6;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .signup-container {
            --checkbox-tick-svg: url('data:image/svg+xml,%3csvg viewBox=%270 0 16 16%27 fill=%27rgb(18,20,22)%27 xmlns=%27http://www.w3.org/2000/svg%27%3e%3cpath d=%27M12.207 4.793a1 1 0 010 1.414l-5 5a1 1 0 01-1.414 0l-2-2a1 1 0 011.414-1.414L6.5 9.086l4.293-4.293a1 1 0 011.414 0z%27/%3e%3c/svg%3e');
            position: relative;
            display: flex;
            width: 100%;
            min-height: 100vh;
            flex-direction: column;
            background-color: white;
            overflow-x: hidden;
        }

        .layout-container {
            display: flex;
            height: 100%;
            flex-grow: 1;
            flex-direction: column;
        }

        .main-content {
            padding: 0.5rem 1rem;
            display: flex;
            flex: 1;
            justify-content: center;
        }

        @media (min-width: 768px) {
            .main-content {
                padding: 0.5rem 5rem;
            }
        }

        .layout-content-container {
            display: flex;
            flex-direction: column;
            width: 100%;
            max-width: 420px;
            padding: 1.5rem 0;
            flex: 1;
        }

        .compact-header {
            color: #121416;
            letter-spacing: -0.025em;
            font-size: 1.75rem;
            font-weight: 700;
            line-height: 1.2;
            text-align: center;
            margin-top: 1rem;
            margin-bottom: 2rem;
        }

        /* .success-message, .error-message {
            margin: 2rem 0.5rem 1.5rem;
            padding: 1.5rem;
            text-align: center;
            border-radius: 0.5rem;
        } */

        .success-message {
            background-color: #f0f9f0;
            border: 1px solid #d4edda;
            color: #155724;
        }

        .error-message {
            /* background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626; */
        }

        .form-container {
            margin-top: 1rem;
        }

        .compact-field {
            margin-bottom: 1rem;
            padding: 0 0.5rem;
        }

        .compact-label {
            color: #121416;
            font-size: 0.875rem;
            font-weight: 500;
            line-height: 1.25;
            margin-bottom: 0.5rem;
        }

        .form-input {
            display: flex;
            width: 100%;
            resize: none;
            overflow: hidden;
            border-radius: 0.5rem;
            color: #121416;
            border: 1px solid #dde0e3;
            background-color: white;
            font-size: 0.875rem;
            font-weight: 400;
            line-height: 1.25;
            padding: 0.75rem 1rem;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }

        .form-input::placeholder {
            color: #6a7581;
        }

        .form-input:focus {
            outline: 0;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .compact-input {
            height: 3rem;
        }

        .password-strength {
            margin-top: 0.5rem;
            font-size: 0.75rem;
            height: 0;
        }

        .checkbox-container {
            display: flex;
            gap: 0.75rem;
            align-items: flex-start;
            margin-top: 1rem;
        }

        .checkbox {
            height: 1.25rem;
            width: 1.25rem;
            margin-top: 0.125rem;
            border-radius: 0.25rem;
            border: 2px solid #dde0e3;
            background-color: transparent;
            color: #dce7f3;
            transition: all 0.15s ease-in-out;
        }

        .checkbox:checked {
            background-color: #dce7f3;
            border-color: #dce7f3;
            background-image: var(--checkbox-tick-svg);
            background-repeat: no-repeat;
            background-position: center;
            background-size: 0.75rem;
        }

        .checkbox:focus {
            outline: none;
            border-color: #dde0e3;
        }

        .checkbox-label {
            color: #121416;
            font-size: 0.875rem;
            font-weight: 400;
            line-height: 1.25;
        }

        .terms-link {
            color: #3b82f6;
            font-weight: 500;
        }

        .terms-link:hover {
            text-decoration: underline;
        }

        .submit-button {
            display: flex;
            width: 100%;
            cursor: pointer;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-radius: 0.5rem;
            height: 3rem;
            padding: 0 1rem;
            background-color: #dce7f3;
            color: #121416;
            font-size: 1rem;
            font-weight: 700;
            line-height: 1.25;
            letter-spacing: 0.015em;
            transition: background-color 0.15s ease-in-out;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            border: none;
        }

        .submit-button:hover:not(:disabled) {
            background-color: #c8ddf0;
        }

        .submit-button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .login-link {
            color: #6a7581;
            font-size: 0.875rem;
            font-weight: 400;
            line-height: 1.25;
            text-align: center;
            margin-top: 1.5rem;
            padding-bottom: 2rem;
        }

        .login-link a {
            color: #3b82f6;
            font-weight: 500;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .button-container {
            padding: 0 0.5rem;
            margin-top: 1rem;
        }

        /* OTP Section Styles */
        .otp-section {
            display: none;
            margin-top: 2rem;
            padding: 2rem 0.5rem;
            border-top: 2px solid #dce7f3;
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .otp-header {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .otp-title {
            color: #121416;
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .otp-description {
            color: #6a7581;
            font-size: 0.875rem;
            line-height: 1.4;
        }

        .email-display {
            color: #3b82f6;
            font-weight: 600;
        }

        .otp-inputs {
            display: flex;
            gap: 0.75rem;
            justify-content: center;
            margin: 1.5rem 0;
        }

        .otp-digit {
            width: 3rem;
            height: 3rem;
            text-align: center;
            font-size: 1.25rem;
            font-weight: 600;
            border: 2px solid #dde0e3;
            border-radius: 0.5rem;
            background-color: white;
            color: #121416;
            transition: border-color 0.15s ease-in-out;
        }

        .otp-digit:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .otp-digit.filled {
            border-color: #3b82f6;
            background-color: #f0f7ff;
        }

        .resend-section {
            text-align: center;
            margin: 1.5rem 0;
            color: #6a7581;
            font-size: 0.875rem;
        }

        .resend-button {
            color: #3b82f6;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            border: none;
            background: none;
            padding: 0;
        }

        .resend-button:hover:not(:disabled) {
            text-decoration: underline;
        }

        .resend-button:disabled {
            color: #9ca3af;
            cursor: not-allowed;
        }

        .timer {
            color: #f59e0b;
            font-weight: 600;
        }

        .verify-button {
            background-color: #3b82f6;
            color: white;
        }

        .verify-button:hover:not(:disabled) {
            background-color: #2563eb;
        }

        .back-button {
            background-color: #f3f4f6;
            color: #374151;
            margin-right: 0.75rem;
        }

        .back-button:hover {
            background-color: #e5e7eb;
        }

        .button-group {
            display: flex;
            gap: 0.75rem;
        }

        .button-group button {
            flex: 1;
        }

        .show {
            display: block !important;
        }

        .error-text {
        color: #dc2626;
        font-size: 0.875rem;
        margin-top: 0.5rem;
        display: none;
    }



</style>
@endpush

@section('content')



    <div class="signup-container">
        <div class="layout-container">
            <!-- Main Content -->
            <div class="main-content">
                <div class="layout-content-container">
                    <h2 class="compact-header">Create your account</h2>

                    <!-- Success Message (if redirected back) -->
                    <div class="success-message" id="success-message" style="display: none;">
                        <div style="font-size: 1rem; margin-bottom: 1.5rem;">✅</div>
                        <p class="text-lg mb-6">Account created successfully!</p>
                        <a href="login.php" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors font-semibold shadow-md">
                            Go to Login
                        </a>
                    </div>

                    <!-- Error Messages -->
                    @if ($errors->any())
                    <div class="error-message" id="error-message" style="display: none;">
                        <div style="font-size: 1rem; margin-bottom: 1rem;">❌</div>
                        <p id="error-text">@foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach</p>
                    </div>
                @endif
                    <!-- Signup Form -->
                    <div id="signup-form-container">
                        <form method="POST" action="" class="form-container" novalidate id="signup-form">
                            @csrf

                            <!-- Email Field -->
                            <div class="compact-field">
                                <label class="flex flex-col">
                                    <p class="compact-label">Email Address </p>
                                    <input
                                        name="email"
                                        type="email"
                                        placeholder="Enter your email address"
                                        class="form-input compact-input"
                                        required
                                        autocomplete="email"
                                        id="email"
                                    />
                                </label>


                                <div class="error-text" id="email-error" style="display: none;">
                                    <span id="email-error-text" class="text-md text-red-500 mt-0.5"></span>
                                </div>


                                    <p class="" id="email_error-text" >
                                            @error('email'){{ $message }}@enderror
                                    </p>

                            </div>

                            <!-- Password Field -->
                            <div class="compact-field" style="position: relative;">
                                <label class="flex flex-col">
                                    <p class="compact-label">Password </p>
                                    <input
                                        name="password"
                                        type="password"
                                        placeholder="Enter a strong password"
                                        class="form-input compact-input"
                                        minlength="8"
                                        maxlength="128"
                                        required
                                        autocomplete="new-password"
                                        id="password"
                                    />
                                    <i class="fa-solid fa-eye toggle-password"
                                    data-target="password"
                                    style="position: absolute; right: 15px; top:55%; cursor: pointer; color: #6a7581;"></i>

                                </label>


                                    <p id="password-error" class="error-text">@error('password') {{ $message }}@enderror</p>


                            </div>

                            <!-- Confirm Password Field -->
                            <div class="compact-field" style="position: relative;" id="confirm-password-field">
                                <label class="flex flex-col">
                                    <p class="compact-label">Confirm Password </p>
                                    <input
                                        name="password_confirmation"
                                        type="password"
                                        placeholder="Confirm your password"
                                        class="form-input compact-input"
                                        required
                                        autocomplete="new-password"
                                        id="confirm-password"
                                    />
                                    <i class="fa-solid fa-eye toggle-password"
                                    data-target="confirm-password"
                                    style="position: absolute; right: 15px; top: 58%; cursor: pointer; color: #6a7581;"></i>
                                </label>


                                    <p class="error-text"  id="confirm-password-error">
                                       @error('password_confirmation')  {{ $message }}@enderror
                                    </p>

                            </div>

                            <!-- Terms Checkbox -->
                            <div class="compact-field">
                                <div class="checkbox-container">
                                    <input
                                        name="terms_agreed"
                                        type="checkbox"
                                        class="checkbox"
                                        required
                                        id="terms"
                                    />
                                    <p class="checkbox-label">I agree to the <a href="terms.php" target="_blank" rel="noopener noreferrer" class="terms-link">Terms & Conditions</a></p>
                                </div>

                                 @error('terms_agreed')
                                    <p class="text-md text-red-500 mt-3" id="terms-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Submit Button -->
                            <div class="button-container">
                                <button
                                    type="submit"
                                    class="submit-button"
                                    id="submit-btn"
                                >
                                    <span class="truncate">Sign Up</span>
                                </button>
                            </div>
                        </form>

                        <p class="login-link">
                            Already have an account? <a href="{{ route('login') }}">Login</a>
                        </p>
                    </div>

                    <!-- OTP Verification Section -->
                    <div id="otp-section" class="otp-section">
                        <div class="otp-header">
                            <h3 class="otp-title">Verify Your Email</h3>
                            <p class="otp-description">
                                We've sent a 6-digit verification code to<br>
                                <span class="email-display" id="display-email">your email</span>
                            </p>
                        </div>

                        <form id="otp-form">
                            <div class="otp-inputs">
                                <input type="text" class="otp-digit" maxlength="1" pattern="[0-9]" inputmode="numeric" id="otp1">
                                <input type="text" class="otp-digit" maxlength="1" pattern="[0-9]" inputmode="numeric" id="otp2">
                                <input type="text" class="otp-digit" maxlength="1" pattern="[0-9]" inputmode="numeric" id="otp3">
                                <input type="text" class="otp-digit" maxlength="1" pattern="[0-9]" inputmode="numeric" id="otp4">
                                <input type="text" class="otp-digit" maxlength="1" pattern="[0-9]" inputmode="numeric" id="otp5">
                                <input type="text" class="otp-digit" maxlength="1" pattern="[0-9]" inputmode="numeric" id="otp6">
                            </div>

                            <div class="resend-section">
                                <span>Didn't receive the code? </span>
                                <button type="button" class="resend-button" id="resend-btn">Resend</button>
                                <div id="timer" class="timer" style="display: none;">
                                    Resend in <span id="countdown">60</span>s
                                </div>
                            </div>

                            <div class="button-container">
                                <div class="button-group">
                                    <button type="button" class="submit-button back-button" id="back-btn">
                                        Back
                                    </button>
                                    <button type="submit" class="submit-button verify-button" id="verify-btn">
                                        Verify Email
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Regex rules
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{6,}$/;

    // Fields
    const form = document.getElementById("signup-form");
    const emailField = document.getElementById("email");
    const passwordField = document.getElementById("password");
    const confirmPasswordField = document.getElementById("confirm-password");

    // Error divs
    const emailError = document.getElementById("email-error-text");
    const passwordError = document.getElementById("password-error");
    const confirmPasswordError = document.getElementById("confirm-password-error");

    // ===============================
    // EMAIL VALIDATION
    // ===============================
    function validateEmail() {
    if (emailField.value.trim() === "") {
        emailError.textContent = "Email is required.";
        document.getElementById("email-error").style.display = "block";
        return false;
    } else if (!emailRegex.test(emailField.value)) {
        emailError.textContent = "Please enter a valid email address.";
        document.getElementById("email-error").style.display = "block";
        return false;
    } else {
        document.getElementById("email-error").style.display = "none";
        return true;
    }
}

    emailField.addEventListener("blur", validateEmail);
    emailField.addEventListener("input", validateEmail);

    // ===============================
    // PASSWORD VALIDATION
    // ===============================
    function validatePassword() {
    if (passwordField.value.trim() === "") {
        passwordError.textContent = "Password is required.";
        passwordError.style.display = "block";
        return false;
    } else if (!passwordRegex.test(passwordField.value)) {
        passwordError.textContent =
            "Password must have 1 uppercase, 1 lowercase, 1 number, 1 symbol, and be at least 6 characters.";
        passwordError.style.display = "block";
        return false;
    } else {
        passwordError.style.display = "none";
        return true;
    }
}

    passwordField.addEventListener("blur", validatePassword);
    passwordField.addEventListener("input", validatePassword);

    // ===============================
    // CONFIRM PASSWORD VALIDATION
    // ===============================
    function validateConfirmPassword() {
    if (confirmPasswordField.value.trim() === "") {
        confirmPasswordError.textContent = "Confirm password is required.";
        confirmPasswordError.style.display = "block";
        return false;
    } else if (confirmPasswordField.value !== passwordField.value) {
        confirmPasswordError.textContent = "Passwords do not match.";
        confirmPasswordError.style.display = "block";
        return false;
    } else {
        confirmPasswordError.style.display = "none";
        return true;
    }
}

    confirmPasswordField.addEventListener("blur", validateConfirmPassword);
    confirmPasswordField.addEventListener("input", validateConfirmPassword);

    // ===============================
    // FINAL FORM VALIDATION
    // ===============================
    form.addEventListener("submit", (e) => {
        let valid = true;

        if (!validateEmail()) valid = false;
        if (!validatePassword()) valid = false;
        if (!validateConfirmPassword()) valid = false;

        if (!valid) {
            e.preventDefault();
        }
    });

    // ===============================
    // CHECK EMAIL (AJAX)
    // ===============================
    const errorMessage = document.getElementById("email-error");
    const errorText = document.getElementById("email-error-text");

    emailField.addEventListener("blur", function () {
        let email = this.value;
        if (email.length > 0 && emailRegex.test(email)) {
            fetch("{{ route('check.email') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                },
                body: JSON.stringify({ email: email }),
            })
                .then((res) => res.json())
                .then((data) => {
                    if (data.exists) {
                        errorMessage.style.display = "block";
                        errorText.textContent = "This email is already registered.";
                    } else {
                        errorMessage.style.display = "none";
                    }
                })
                .catch((err) => console.error(err));
        }
    });

    // ===============================
    // LOADING OVERLAY ON SUBMIT
    // ===============================
    const loadingOverlay = document.getElementById("loading-overlay");
    form.addEventListener("submit", function () {
        loadingOverlay.style.display = "flex";
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
    });

    // ===============================
    // CLEAR PASSWORDS ON UNLOAD
    // ===============================
    window.addEventListener("beforeunload", function () {
        const passwordInputs = document.querySelectorAll('input[type="password"]');
        passwordInputs.forEach((input) => {
            input.value = "";
        });
    });

    // ===============================
    // HIDE ERRORS ON INPUT CHANGE
    // ===============================
    document.addEventListener("DOMContentLoaded", () => {
        const fields = [
            { id: "email", errorId: "email-error" },
            { id: "password", errorId: "password-error" },
            { id: "confirm-password", errorId: "confirm-password-error" },
            { id: "terms", errorId: "terms-error" },
        ];

        fields.forEach(({ id, errorId }) => {
            const input = document.getElementById(id);
            const errorDiv = document.getElementById(errorId);

            if (input && errorDiv) {
                if (input.type !== "checkbox") {
                    input.addEventListener("input", () => {
                        errorDiv.style.display = "none";
                    });
                } else {
                    input.addEventListener("change", () => {
                        errorDiv.style.display = "none";
                    });
                }
            }
        });
    });

    // ===============================
    // PASSWORD TOGGLE 👁️
    // ===============================
    document.querySelectorAll(".toggle-password").forEach((icon) => {
        icon.addEventListener("click", function () {
            const targetId = this.getAttribute("data-target");
            const input = document.getElementById(targetId);
            const isPassword = input.getAttribute("type") === "password";

            input.setAttribute("type", isPassword ? "text" : "password");

            this.classList.toggle("fa-eye");
            this.classList.toggle("fa-eye-slash");
        });
    });
</script>
@endpush


