<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <meta name="description" content="Task & Earn - Your Gateway to Infinite Earnings Online!">
    <meta name="author" content="task and earn">
    <title>Signin - {{ setting()['title_name'] ?? ''  }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        :root {
            --bg-dark: #262626;
            --bg-darker: #323232;
            --border-dark: #3c3c3c;
            --text-light: #fff;
            --text-muted: #999;
            --primary-blue: #0591D7;
            --divider-color: #676767;
            --gray-text: #9d9d9d;
        }

        body {
            background: black;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 15px;
        }

        .auth-container {
            background: var(--bg-dark);
            border-radius: 12px;
            padding: 2rem;
            max-width: 420px;
            width: 100%;
            color: var(--text-light);
            box-shadow: 0 4px 12px rgba(0, 0, 0, .35);
        }

        h1 {
            color: var(--gray-text);
            font-size: 1.5rem;
            font-weight: 600;
            text-align: center;
            margin-bottom: 1rem;
        }

        .form-control {
            background: #212121;
            border: 1px solid var(--border-dark);
            color: var(--text-light);
            padding: .75rem 1rem;
            border-radius: .4rem;
        }

        .form-control:focus {
            background: var(--bg-darker);
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 .25rem rgba(5, 145, 215, .25);
        }

        .form-control::placeholder {
            color: var(--text-muted);
        }

        .btn-primary {
            background: var(--primary-blue);
            border: none;
            padding: .75rem;
            font-weight: 600;
        }

        .btn-primary:hover {
            opacity: .92;
            transform: translateY(-1px);
        }

        .divider {
            border-top: 1px solid var(--border-dark);
            margin: 1.75rem 0;
            position: relative;
        }

        .divider-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: var(--bg-dark);
            padding: 0 1rem;
            color: var(--text-muted);
            font-size: .875rem;
        }

        .social-btn {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: var(--bg-darker);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #dcdcdc;
            transition: .2s;
        }

        .social-btn:hover {
            background: #474747;
            transform: translateY(-2px);
        }

        .forgot-password {
            color: var(--primary-blue);
            font-size: .875rem;
            text-decoration: none;
        }

        .forgot-password:hover {
            text-decoration: underline;
        }

        .password-input-group {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #a3a3a3;
            cursor: pointer;
        }

        .password-toggle:hover {
            color: #fff;
        }

        .back-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            background: var(--bg-darker);
            border-radius: 8px;
            color: var(--gray-text);
            transition: .2s;
            text-decoration: none;
        }

        .back-btn:hover {
            background: #3c3c3c;
            color: #fff;
        }

        /* ✅ Fully responsive reCAPTCHA */
        .captcha-wrapper {
            display: flex;
            justify-content: center;
            width: 100%;
            overflow: hidden;
        }

        .g-recaptcha {
            transform: scale(1);
            transform-origin: center;
            max-width: 100%;
        }

        @media (max-width: 400px) {
            .g-recaptcha {
                transform: scale(0.85);
                transform-origin: center;
            }
        }

        /* Mobile Fixes */
        @media (max-width: 576px) {
            .auth-container {
                padding: 1.5rem;
            }

        }
    </style>
</head>

<body>

    <div class="auth-container">
        <div class="d-flex align-items-center mb-3">
            <a href="{{ url()->previous() }}" class="back-btn me-3" aria-label="Go back">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="mb-0 flex-grow-1 text-center">Signin</h1>
            <div style="width: 24px;"></div>
        </div>

        @if (session('status'))
            <div class="alert alert-info py-2 px-3 mb-3">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <input type="email" name="email" value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror" placeholder="Enter email address" required
                    autofocus>
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-danger" />
            </div>

            <div class="mb-3 password-input-group">
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                    placeholder="Enter password" required>
                <button type="button" class="password-toggle" onclick="togglePassword(this)">
                    <i class="far fa-eye"></i>
                </button>
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-danger" />
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="form-check">
                    <input type="checkbox" name="remember" id="remember" class="form-check-input"
                        {{ old('remember') ? 'checked' : '' }}>
                    <label for="remember" class="form-check-label">Remember password</label>
                </div>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot-password">Forgot password?</a>
                @endif
            </div>

            @if (config('services.recaptcha.key'))
                <div class="mb-field captcha-wrapper">
                    <div class="g-recaptcha" data-theme="dark" data-sitekey="{{ config('services.recaptcha.key') }}">
                    </div>
                </div>
            @endif

            <button type="submit" class="btn btn-primary w-100 mt-3">Sign In</button>

            <div class="divider"><span class="divider-text">or continue with</span></div>

            <div class="d-flex justify-content-center gap-3 mb-4">
                <a href="{{ route('google.login') }}" class="social-btn"><i class="fab fa-google"></i></a>
            </div>

            <p class="text-center mb-0">
                Don't have an account?
                <a href="{{ route('register') }}" class="text-decoration-none" style="color: var(--primary-blue);">Sign
                    Up</a>
            </p>
        </form>
    </div>

    @if (config('services.recaptcha.key'))
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    @endif
    <script>
        function togglePassword(btn) {
            const input = btn.previousElementSibling;
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>
</body>

</html>

