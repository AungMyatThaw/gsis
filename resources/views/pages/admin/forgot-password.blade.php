<!DOCTYPE html>
<html lang="en" data-theme="mytheme">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Forgot Password | GSIS</title>

    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/admin/login.css') }}" rel="stylesheet">
    <link href="{{ asset('css/admin/forgot-password.css') }}" rel="stylesheet">
    <link href="{{ asset('css/loader.css') }}" rel="stylesheet">
</head>

<body class="neu-login-page">

    <x-loader />

    <main class="neu-login-wrapper">
        <div
            class="neu-login-form"
            data-send-otp-url="{{ route('admin.forgot-password.send-otp') }}"
            data-verify-otp-url="{{ route('admin.forgot-password.verify-otp') }}"
            data-reset-url="{{ route('admin.forgot-password.reset') }}"
        >

            {{-- Rounded Rectangle Logo --}}
            <div class="neu-logo-box">
                <img src="{{ asset('images/home/gsisLogo.jpeg') }}" alt="Global Stars International School Logo">
            </div>

            {{-- 4-Step Progress Indicator --}}
            <div class="neu-steps" aria-label="Reset password steps">
                <div class="neu-step-dot is-active" data-step-indicator="1">1</div>
                <span class="neu-step-line" aria-hidden="true"></span>
                <div class="neu-step-dot" data-step-indicator="2">2</div>
                <span class="neu-step-line" aria-hidden="true"></span>
                <div class="neu-step-dot" data-step-indicator="3">3</div>
                <span class="neu-step-line" aria-hidden="true"></span>
                <div class="neu-step-dot" data-step-indicator="4">4</div>
            </div>

            {{-- Step 1: Email Address --}}
            <form id="forgotStep1Form" class="neu-step-panel is-active" data-step="1" novalidate>
                <div class="neu-step-header">
                    <h1 class="neu-step-title">Forgot Password</h1>
                    <p class="neu-step-subtitle">Enter your email address to receive an OTP code.</p>
                </div>

                <div class="neu-field">
                    <input
                        type="email"
                        id="resetEmail"
                        name="email"
                        class="neu-input"
                        placeholder="Email Address"
                        autocomplete="email"
                        required
                    >
                </div>

                <p id="step1Error" class="neu-error-msg" role="alert" aria-live="polite"></p>

                <button type="submit" class="neu-login-btn">
                    <i class="ti ti-mail" aria-hidden="true"></i>
                    <span>Send OTP</span>
                </button>

                <div class="neu-forgot-wrap">
                    <a href="{{ route('admin.login') }}" class="neu-forgot-link">Back to Login</a>
                </div>
            </form>

            {{-- Step 2: OTP Verification --}}
            <form id="forgotStep2Form" class="neu-step-panel" data-step="2" novalidate>
                <div class="neu-step-header">
                    <h1 class="neu-step-title">Verify OTP</h1>
                    <p class="neu-step-subtitle">
                        Enter the 6-digit code sent to <strong id="displayEmail"></strong>.
                    </p>
                </div>

                <div class="neu-otp-group" role="group" aria-label="6-digit OTP code">
                    @for ($i = 0; $i < 6; $i++)
                        <input
                            type="text"
                            inputmode="numeric"
                            maxlength="1"
                            class="neu-otp-input"
                            aria-label="OTP digit {{ $i + 1 }}"
                        >
                    @endfor
                </div>

                <p id="step2Info" class="neu-info-msg" aria-live="polite"></p>
                <p id="step2Error" class="neu-error-msg" role="alert" aria-live="polite"></p>

                <button type="submit" class="neu-login-btn">
                    <i class="ti ti-shield-check" aria-hidden="true"></i>
                    <span>Verify OTP</span>
                </button>

                <div class="neu-step-actions">
                    <button type="button" id="resendOtpBtn" class="neu-text-btn">Resend OTP</button>
                    <button type="button" id="changeEmailBtn" class="neu-text-btn">Change Email</button>
                </div>
            </form>

            {{-- Step 3: Reset Password --}}
            <form id="forgotStep3Form" class="neu-step-panel" data-step="3" novalidate>
                <div class="neu-step-header">
                    <h1 class="neu-step-title">Reset Password</h1>
                    <p class="neu-step-subtitle">Enter your new password below.</p>
                </div>

                <div class="neu-field neu-password-field">
                    <input
                        type="password"
                        id="newPassword"
                        name="password"
                        class="neu-input neu-input-password"
                        placeholder="New Password"
                        autocomplete="new-password"
                        required
                    >
                    <button
                        type="button"
                        class="neu-eye-btn"
                        data-toggle-target="newPassword"
                        aria-label="Show new password"
                    >
                        <i class="ti ti-eye" aria-hidden="true"></i>
                    </button>
                </div>

                <div class="neu-field neu-password-field">
                    <input
                        type="password"
                        id="confirmPassword"
                        name="password_confirmation"
                        class="neu-input neu-input-password"
                        placeholder="Confirm Password"
                        autocomplete="new-password"
                        required
                    >
                    <button
                        type="button"
                        class="neu-eye-btn"
                        data-toggle-target="confirmPassword"
                        aria-label="Show confirm password"
                    >
                        <i class="ti ti-eye" aria-hidden="true"></i>
                    </button>
                </div>

                <p id="step3Error" class="neu-error-msg" role="alert" aria-live="polite"></p>

                <button type="submit" class="neu-login-btn">
                    <i class="ti ti-key" aria-hidden="true"></i>
                    <span>Reset Password</span>
                </button>
            </form>

            {{-- Step 4: Success --}}
            <div id="forgotStep4Panel" class="neu-step-panel" data-step="4">
                <div class="neu-success-icon" aria-hidden="true">
                    <i class="ti ti-circle-check"></i>
                </div>

                <div class="neu-step-header">
                    <h1 class="neu-step-title">Password Updated</h1>
                    <p class="neu-step-subtitle">
                        Your password has been reset successfully. You can now log in.
                    </p>
                </div>

                <a href="{{ route('admin.login') }}" class="neu-login-btn neu-link-btn">
                    <i class="ti ti-lock" aria-hidden="true"></i>
                    <span>Go to Login</span>
                </a>
            </div>

        </div>
    </main>

    <x-loading-modal
        id="globalLoadingModal"
        title="Please wait"
        text="Please wait while your request is being processed."
    />

    <script src="{{ asset('js/loader.js') }}" defer></script>
    <script src="{{ asset('js/admin/forgot-password.js') }}" defer></script>
</body>

</html>
