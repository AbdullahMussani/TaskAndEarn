<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.min.css" />
    <style>
        body {
            background: black;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
        }

        .auth-container {
            background: #262626;
            border-radius: 12px;
            padding: 2rem;
            max-width: 500px;
            width: 100%;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .35);
            color: white;
        }

        .header-container {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }

        h1 {
            color: #9d9d9d;
            font-size: 1.25rem;
            font-weight: 600;
            flex-grow: 1;
            text-align: center;
            margin: 0;
        }

        label {
            font-weight: 500;
            font-size: .9rem;
            margin-bottom: .4rem;
        }

        .form-control {
            background: #212121;
            border: 1px solid #3c3c3c;
            color: white;
            padding: .65rem 1rem;
            border-radius: .4rem;
        }

        .form-control:focus {
            background: #323232;
            border-color: #0591D7;
            box-shadow: 0 0 0 .25rem rgba(5, 145, 215, .2);
            color: white;
        }

        .form-control::placeholder {
            color: #999;
        }

        .mb-field {
            margin-bottom: 1rem;
        }

        .btn-primary {
            background: #0591D7;
            border: none;
            padding: .75rem;
            font-weight: 500;
        }

        .btn-primary:hover {
            opacity: .9;
            transform: translateY(-1px);
        }

        .divider {
            border-top: 1px solid #3c3c3c;
            margin: 1.5rem 0;
            position: relative;
        }

        .divider-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: #262626;
            padding: 0 .8rem;
            color: #999;
            font-size: .85rem;
        }

        .social-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #323232;
            color: white;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: .2s;
        }

        .social-btn:hover {
            background: #464646;
            transform: translateY(-2px);
        }

        .back-btn {
            width: 32px;
            height: 32px;
            background: #313131;
            border-radius: 7px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #9d9d9d;
            transition: .2s;
        }

        .back-btn:hover {
            background: #3c3c3c;
            color: white;
        }

        .password-input-group {
            position: relative;
        }

        .password-input-group input {
            padding-right: 2.75rem;
        }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 0.85rem;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #999;
            cursor: pointer;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .password-toggle i {
            font-size: 1.1rem;
            margin-top: 24px
        }

        .password-toggle:hover {
            color: white;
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
    </style>
</head>

<body>

    <div class="auth-container">
        <div class="header-container">
            <a href="{{ url()->previous() }}" class="back-btn"><i class="fas fa-arrow-left"></i></a>
            <h1>Register Now</h1>
            <div style="width: 32px;"></div>
        </div>

        @if (count($errors) > 0)
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" id="register-form">
            @csrf
            <input type="hidden" name="submit_button" id="submit_button" value="">

            <div class="mb-field">
                <label>Referral ID <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="referral_id" id="referral_id"
                    @if (isset($request->ref)) readonly value="{{ $request->ref }}" @endif
                    placeholder="Enter Referral ID" required>
            </div>

            <div class="mb-field">
                <label>Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="name" value="{{ old('name') }}"
                    placeholder="Enter name" required>
            </div>

            <div class="mb-field">
                <label>Email <span class="text-danger">*</span></label>
                <input type="email" class="form-control" name="email" value="{{ old('email') }}"
                    placeholder="Enter email" required>
            </div>

            <div class="mb-field">
                <label>Phone Number <span class="text-danger">*</span></label>
                <input type="tel" class="form-control" id="phone" name="phone" value="{{ old('phone') }}"
                    required>
                <input type="hidden" name="dial_code" id="dial_code">
                <input type="hidden" name="country_name" id="country_name">
            </div>

            <div class="mb-field password-input-group">
                <label>Password <span class="text-danger">*</span></label>
                <input type="password" class="form-control" name="password" placeholder="Password" required>
                <button type="button" class="password-toggle" onclick="togglePassword(this)"><i
                        class="far fa-eye"></i></button>
            </div>

            <div class="mb-field password-input-group">
                <label>Confirm Password <span class="text-danger">*</span></label>
                <input type="password" class="form-control" name="password_confirmation" placeholder="Confirm password"
                    required>
                <button type="button" class="password-toggle" onclick="togglePassword(this)"><i
                        class="far fa-eye"></i></button>
            </div>

            @if (config('services.recaptcha.key'))
                <div class="mb-field captcha-wrapper">
                    <div class="g-recaptcha" data-theme="dark" data-sitekey="{{ config('services.recaptcha.key') }}">
                    </div>
                </div>
            @endif

            <button type="submit" class="btn btn-primary w-100">Sign Up</button>

            <div class="divider"><span class="divider-text">or continue with</span></div>

            <div class="d-flex justify-content-center gap-3 mb-3">
                <button type="button" class="social-btn border-0" id="google-register-btn" title="Register with Google"><i class="fab fa-google"></i></button>
            </div>

            <p class="text-center mb-0">Already have an account?
                <a href="{{ route('login') }}" class="text-decoration-none" style="color:#0591D7;">Login</a>
            </p>
        </form>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script>
        const phoneInput = document.querySelector("#phone");
        const iti = window.intlTelInput(phoneInput, {
            initialCountry: "pk",
            utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
        });

        function updateCountryData() {
            const countryData = iti.getSelectedCountryData();
            document.getElementById("dial_code").value = countryData.dialCode;
            document.getElementById("country_name").value = countryData.name.split(' (')[0];
        }
        phoneInput.addEventListener("countrychange", updateCountryData);
        window.addEventListener("load", updateCountryData);

        function togglePassword(btn) {
            const input = btn.previousElementSibling;
            const icon = btn.querySelector('i');
            if (input.type === "password") {
                input.type = "text";
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = "password";
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }

        // Google register: referral ID required, submit via same form so server can set session before redirecting to Google
        document.getElementById('google-register-btn').addEventListener('click', function() {
            var form = document.getElementById('register-form');
            var referralInput = document.getElementById('referral_id');
            if (!referralInput.value.trim()) {
                alert('Please enter Referral ID first.');
                referralInput.focus();
                return;
            }
            document.getElementById('submit_button').value = 'google';
            var inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
            inputs.forEach(function(inp) {
                if (inp.name !== 'referral_id') {
                    inp.removeAttribute('required');
                }
            });
            form.submit();
        });
    </script>
</body>

</html>
