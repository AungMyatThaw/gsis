<!DOCTYPE html>
<html lang="en" data-theme="mytheme">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | GSIS</title>

    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/admin/login.css') }}" rel="stylesheet">
    <link href="{{ asset('css/loader.css') }}" rel="stylesheet">
</head>

<body class="neu-login-page">

    <x-loader />

    <main class="neu-login-wrapper">
        <form id="adminLoginForm" class="neu-login-form" action="{{ route('admin.login.store') }}" method="POST" novalidate>
            @csrf

            {{-- Rounded Rectangle Logo --}}
            <div class="neu-logo-box">
                <img src="{{ asset('images/home/gsisLogo.jpeg') }}" alt="Global Stars International School Logo">
            </div>

            {{-- Phone Number Input --}}
            <div class="neu-field">
                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    class="neu-input"
                    placeholder="Phone Number"
                    value="{{ old('phone') }}"
                    autocomplete="tel"
                    required
                >
            </div>

            {{-- Password Input with Show/Hide Toggle --}}
            <div class="neu-field neu-password-field">
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="neu-input neu-input-password"
                    placeholder="Password"
                    autocomplete="current-password"
                    required
                >
                <button
                    type="button"
                    id="togglePasswordBtn"
                    class="neu-eye-btn"
                    aria-label="Show password"
                >
                    <i class="ti ti-eye" aria-hidden="true"></i>
                </button>
            </div>

            {{-- Validation Feedback --}}
            <p id="loginErrorMsg" class="neu-error-msg" role="alert" aria-live="polite">{{ $errors->first() }}</p>

            {{-- Log In Button --}}
            <button type="submit" class="neu-login-btn">
                <i class="ti ti-lock" aria-hidden="true"></i>
                <span>Log in</span>
            </button>

            {{-- Forgot Password Link --}}
            <div class="neu-forgot-wrap">
                <a href="{{ route('admin.forgot-password') }}" class="neu-forgot-link">Forgot password?</a>
            </div>
        </form>
    </main>

    <script src="{{ asset('js/loader.js') }}" defer></script>
    <script src="{{ asset('js/admin/login.js') }}" defer></script>
</body>

</html>
