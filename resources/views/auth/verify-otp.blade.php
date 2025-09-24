@extends('layouts.app')

@section('title', 'Verify Email')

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

    .verify-container {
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

    .form-container {
        margin-top: 1rem;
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

    .compact-field {
        margin-bottom: 1rem;
        padding: 0 0.5rem;
    }

    .button-container {
        padding: 0 0.5rem;
        margin-top: 1rem;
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
        background-color: #3b82f6;
        color: white;
        font-size: 1rem;
        font-weight: 700;
        line-height: 1.25;
        letter-spacing: 0.015em;
        transition: background-color 0.15s ease-in-out;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        border: none;
    }

    .submit-button:hover:not(:disabled) {
        background-color: #2563eb;
    }

    .submit-button:disabled {
        opacity: 0.5;
        cursor: not-allowed;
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

    .back-link {
        color: #6a7581;
        font-size: 0.875rem;
        font-weight: 400;
        line-height: 1.25;
        text-align: center;
        margin-top: 1.5rem;
        padding-bottom: 2rem;
    }

    .back-link a {
        color: #3b82f6;
        font-weight: 500;
        text-decoration: none;
    }

    .back-link a:hover {
        text-decoration: underline;
    }

</style>
@endpush

@section('content')
<div class="verify-container">
    <div class="layout-container">
        <div class="main-content">
            <div class="layout-content-container">
                <h2 class="compact-header">Verify Your Email</h2>

                <!-- Success Message -->
                @if(session('success'))
                <div class="success-message">
                    <div style="font-size: 2rem; margin-bottom: 1rem;">✅</div>
                    <p>{{ session('success') }}</p>
                </div>
                @endif

                <!-- Error Messages -->
                @if(session('error'))
                <div class="error-message">
                    <div style="font-size: 1.5rem; margin-bottom: 1rem;">❌</div>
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

                <div class="otp-header">
                    <h3 class="otp-title">Email Verification</h3>
                    <p class="otp-description">
                        We've sent a 6-digit verification code to<br>
                        <span class="email-display">{{ $decodedEmail }}</span>
                    </p>
                </div>

                <form method="POST" action="{{ route('otp.verify') }}" class="form-container">
                    @csrf
                    <input type="hidden" name="email" value="{{ $decodedEmail }}">

                    <div class="compact-field">
                        <div class="otp-inputs">
                            <input type="text" name="otp" class="otp-digit" maxlength="6" pattern="[0-9]{6}"
                                   placeholder="000000" style="letter-spacing: 0.2em; width: 12rem; text-align: center;" required>
                        </div>
                    </div>

                    <div class="button-container">
                        <button type="submit" class="submit-button">
                            <span class="truncate">Verify Email</span>
                        </button>
                    </div>
                </form>

                <div class="resend-section">
                    <span>Didn't receive the code? </span>
                    <form method="POST" action="{{ route('otp.resend') }}" style="display: inline;">
                        @csrf
                        <input type="hidden" name="email" value="{{ $decodedEmail }}">
                        <button type="submit" class="resend-button">Resend Code</button>
                    </form>
                </div>

                <p class="back-link">
                    <a href="{{ route('signup') }}">← Back to Signup</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
