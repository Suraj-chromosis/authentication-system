@extends('layouts.app')

@section('title', 'Login')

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

    .login-container {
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

    .success-message, .error-message {
        margin: 2rem 0.5rem 1.5rem;
        padding: 1.5rem;
        text-align: center;
        border-radius: 0.5rem;
    }

    .success-message {
        background-color: #f0f9f0;
        border: 1px solid #d4edda;
        color: #155724;
    }

    .error-message {
        background-color: #fef2f2;
        border: 1px solid #fecaca;
        color: #dc2626;
    }

    .form-container {
        margin-top: 1rem;
        padding: 0 0.5rem;
    }

    .form-field {
        margin-bottom: 1.5rem;
        width: 100%;
    }

    .form-label {
        display: block;
        color: #121416;
        font-size: 0.875rem;
        font-weight: 500;
        line-height: 1.25;
        margin-bottom: 0.5rem;
    }

    .form-input {
        display: block;
        width: 100%;
        height: 3rem;
        border-radius: 0.5rem;
        border: 1px solid #dde0e3;
        padding: 0.75rem 1rem;
        font-size: 0.875rem;
        line-height: 1.25;
        color: #121416;
        background-color: white;
        box-sizing: border-box;
    }

    .form-input::placeholder {
        color: #6a7581;
    }

    .form-input:focus {
        outline: 0;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .password-wrapper {
        position: relative;
        width: 100%;
    }

    .password-wrapper .form-input {
        padding-right: 2.5rem;
    }

    .password-wrapper .toggle-password {
        position: absolute;
        top: 50%;
        right: 1rem;
        transform: translateY(-50%);
        cursor: pointer;
        color: #6a7581;
    }

    .checkbox-field {
        margin-bottom: 1.5rem;
        width: 100%;
    }

    .checkbox-container {
        display: flex;
        gap: 0.75rem;
        align-items: flex-start;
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
        flex-shrink: 0;
    }

    .checkbox:checked {
        background-color: #dce7f3;
        border-color: #dce7f3;
    }

    .checkbox-label {
        color: #121416;
        font-size: 0.875rem;
        font-weight: 400;
        line-height: 1.25;
    }

    .error-text {
        color: #dc2626;
        font-size: 0.875rem;
        margin-top: 0.5rem;
        display: none;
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
        margin-top: 2rem;
    }

    .submit-button:hover:not(:disabled) {
        background-color: #c8ddf0;
    }

    .submit-button:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .signup-link {
        color: #6a7581;
        font-size: 0.875rem;
        font-weight: 400;
        line-height: 1.25;
        text-align: center;
        margin-top: 1.5rem;
        padding-bottom: 2rem;
    }

    .signup-link a {
        color: #3b82f6;
        font-weight: 500;
        text-decoration: none;
    }

    .signup-link a:hover {
        text-decoration: underline;
    }

    .google-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        width: 100%;
        height: 3rem;
        margin: 0 0.5rem 1.5rem 0.5rem;
        border: 1px solid #dde0e3;
        border-radius: 0.5rem;
        background-color: white;
        color: #121416;
        font-weight: 700;
        text-decoration: none;
        transition: background-color 0.15s ease-in-out;
    }

    .google-btn:hover {
        background-color: #f5f5f5;
    }

    .google-btn img {
        width: 30px;
        height: 30px;
        object-fit: contain;
    }

    /* reCAPTCHA styling */
    .recaptcha-container {
        margin: 1.5rem 0 1rem;
        display: flex;
        justify-content: center;
    }

    .recaptcha-error {
        margin-top: 0.5rem;
        color: #dc2626;
        font-size: 0.875rem;
        text-align: center;
    }
</style>
@endpush

@section('content')
<div class="login-container">
    <div class="layout-container">
        <div class="main-content">
            <div class="layout-content-container">
                <h2 class="compact-header">Welcome back</h2>

                <!-- Success Message -->
                @if(session('success'))
                    <div class="success-message" id="successMessage">
                        <div style="font-size: 1rem; margin-bottom: 1rem;">✅</div>
                        <p>{{ session('success') }}</p>
                    </div>
                @endif

                <!-- Error Messages -->
                @if(session('error'))
                <div class="error-message">
                    <div style="font-size: 1rem; margin-bottom: 1rem;">❌</div>
                    <p>{{ session('error') }}</p>
                </div>
                @endif

                @if($errors->any())
                <div class="error-message">
                    <div style="font-size: 1.5rem; margin-bottom: 1rem;">❌</div>
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
                @endif

                <a href="{{ url('auth/google') }}" class="google-btn">
                    <img src="{{ asset('images/download.png') }}" alt="Google"> Sign in with Google
                </a>

                <form method="POST" action="{{ route('login.submit') }}" class="form-container">
                    @csrf

                    <!-- Email Field -->
                    <div class="form-field">
                        <label for="email" class="form-label">Email Address <span class="text-red-500">*</span></label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            placeholder="Enter your email address"
                            class="form-input"
                            value="{{ old('email') }}"
                            {{-- required --}}
                            autocomplete="email"
                        />

                        <p id="email-error" class="error-text"> @error('email'){{ $message }}@enderror</p>

                    </div>

                    <!-- Password Field -->
                    <div class="form-field">
                        <label for="password" class="form-label">Password <span class="text-red-500">*</span></label>
                        <div class="password-wrapper">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                placeholder="Enter your password"
                                class="form-input"
                                {{-- required --}}
                                autocomplete="current-password"
                            />
                            <i class="fa-solid fa-eye toggle-password" data-target="password"></i>
                        </div>

                        <p id="password-error" class="error-text">@error('password'){{ $message }}@enderror</p>
                    </div>

                    <!-- Remember Me Checkbox -->
                    {{-- <div class="checkbox-field">
                        <div class="checkbox-container">
                            <input
                                name="remember"
                                type="checkbox"
                                class="checkbox"
                                id="remember"
                            />
                            <label for="remember" class="checkbox-label">Remember me</label>
                        </div>
                    </div> --}}

                    <!-- Submit Button -->
                    <button type="submit" class="submit-button">
                        <span class="truncate">Sign In</span>
                    </button>
                </form>

                <p class="signup-link">
                    Don't have an account? <a href="{{ route('signup') }}">Sign up</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const successMessage = document.getElementById('successMessage');
    if (successMessage) {
        setTimeout(() => {
            successMessage.style.transition = 'opacity 0.5s ease';
            successMessage.style.opacity = '0';
            setTimeout(() => successMessage.remove(), 500);
        }, 10000); // 10 seconds
    }
});

document.addEventListener("DOMContentLoaded", function() {
    // Select elements
    const form = document.querySelector('form');
    const emailInput = document.querySelector('input[name="email"]');
    const passwordInput = document.querySelector('input[name="password"]');
    const emailError = document.getElementById('email-error');
    const passwordError = document.getElementById('password-error');


    // -------------------------------
    // Function: Validate Form Fields
    // -------------------------------
    function validateForm() {
        let valid = true;

        // Validate Email
        const email = emailInput.value.trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (email === '') {
            emailError.textContent = 'Email is required.';
            emailError.style.display = 'block';
            valid = false;
        } else if (!emailRegex.test(email)) {
            emailError.textContent = 'Please enter a valid email address.';
            emailError.style.display = 'block';
            valid = false;
        } else {
            emailError.style.display = 'none';
        }

        // Validate Password
        const password = passwordInput.value.trim();
        if (password === '') {
            passwordError.textContent = 'Password is required.';
            passwordError.style.display = 'block';
            valid = false;
        } else {
            passwordError.style.display = 'none';
        }

        return valid;
    }

    // -------------------------------
    // Blur Event Validation
    // -------------------------------
    emailInput.addEventListener('blur', function() {
        const email = this.value.trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (email === '') {
            emailError.textContent = 'Email is required.';
            emailError.style.display = 'block';
        } else if (!emailRegex.test(email)) {
            emailError.textContent = 'Please enter a valid email address.';
            emailError.style.display = 'block';
        } else {
            emailError.style.display = 'none';
        }
    });

    passwordInput.addEventListener('blur', function() {
        if (this.value.trim() === '') {
            passwordError.textContent = 'Password is required.';
            passwordError.style.display = 'block';
        } else {
            passwordError.style.display = 'none';
        }
    });

    // -------------------------------
    // Hide Error When Typing
    // -------------------------------
    [emailInput, passwordInput].forEach(input => {
        input.addEventListener('input', () => {
            const errorElement = input.name === 'email' ? emailError : passwordError;
            errorElement.style.display = 'none';
        });
    });

    // -------------------------------
    // Toggle Password Visibility
    // -------------------------------
    document.querySelectorAll('.toggle-password').forEach(icon => {
        icon.addEventListener('click', function () {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            const isPassword = input.getAttribute('type') === 'password';

            input.setAttribute('type', isPassword ? 'text' : 'password');
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    });

    // -------------------------------
    // Form Submit Handling + reCAPTCHA
    // -------------------------------
    form.addEventListener('submit', function(event) {
        event.preventDefault();

        // 1️⃣ Validate fields before proceeding
        if (!validateForm()) {
            return; // stop submission if invalid
        }

        // 2️⃣ Execute Google reCAPTCHA v3
        grecaptcha.ready(function() {
            grecaptcha.execute("{{ config('services.recaptcha.site_key') }}", {action: 'login'}).then(function(token) {
                let input = document.createElement("input");
                input.type = "hidden";
                input.name = "g-recaptcha-response";
                input.value = token;
                form.appendChild(input);

                // 3️⃣ Submit the form once everything is valid
                form.submit();
            });
        });
    });
});
</script>

@endpush
