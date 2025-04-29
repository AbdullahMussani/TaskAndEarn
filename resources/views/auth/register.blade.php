@extends('auth.auth-layout')
@section('title', 'Signup')
@section('header', 'Signup')
@section('css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.min.css" />
@endsection
@section('content')
<div class="app-content style-3 pb-32 signUp-area">
    <div class="tf-container">
        <form class="mt-24" id="change-account-form" method="POST" action="{{ route('register') }}">
            @csrf
            <p class="body-6 text-black-5">Give credentials to create your account</p>

         
            <input type="hidden" id="submit_method" name="submit_method" value="form">

            <label for="" class="mt-20">Referral ID <span class="text-danger">*</span></label>
            <fieldset class="input-icon">
                <span class="icon icon-users"></span>
                <input type="text" class="form-control" required name="referral_id" @if(isset($request->ref)) readonly value="{{ $request->ref }}" @endif placeholder="Enter Referral ID">
                <x-input-error :messages="$errors->get('referral_id')" class="mt-2" />
            </fieldset>
           
            <div class="alert alert-info alert-dismissible fade show mb-10 mt-16" role="alert">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path d="M12 2.25C10.0716 2.25 8.18657 2.82183 6.58319 3.89317C4.97982 4.96451 3.73013 6.48726 2.99218 8.26884C2.25422 10.0504 2.06114 12.0108 2.43735 13.9021C2.81355 15.7934 3.74215 17.5307 5.10571 18.8943C6.46928 20.2579 8.20656 21.1865 10.0979 21.5627C11.9892 21.9389 13.9496 21.7458 15.7312 21.0078C17.5127 20.2699 19.0355 19.0202 20.1068 17.4168C21.1782 15.8134 21.75 13.9284 21.75 12C21.7473 9.41498 20.7192 6.93661 18.8913 5.10872C17.0634 3.28084 14.585 2.25273 12 2.25ZM12 20.25C10.3683 20.25 8.77326 19.7661 7.41655 18.8596C6.05984 17.9531 5.00242 16.6646 4.378 15.1571C3.75358 13.6496 3.5902 11.9908 3.90853 10.3905C4.22685 8.79016 5.01259 7.32015 6.16637 6.16637C7.32016 5.01259 8.79017 4.22685 10.3905 3.90852C11.9909 3.59019 13.6497 3.75357 15.1571 4.37799C16.6646 5.00242 17.9531 6.05984 18.8596 7.41655C19.7661 8.77325 20.25 10.3683 20.25 12C20.2475 14.1873 19.3775 16.2843 17.8309 17.8309C16.2843 19.3775 14.1873 20.2475 12 20.25ZM13.5 16.5C13.5 16.6989 13.421 16.8897 13.2803 17.0303C13.1397 17.171 12.9489 17.25 12.75 17.25C12.3522 17.25 11.9706 17.092 11.6893 16.8107C11.408 16.5294 11.25 16.1478 11.25 15.75V12C11.0511 12 10.8603 11.921 10.7197 11.7803C10.579 11.6397 10.5 11.4489 10.5 11.25C10.5 11.0511 10.579 10.8603 10.7197 10.7197C10.8603 10.579 11.0511 10.5 11.25 10.5C11.6478 10.5 12.0294 10.658 12.3107 10.9393C12.592 11.2206 12.75 11.6022 12.75 12V15.75C12.9489 15.75 13.1397 15.829 13.2803 15.9697C13.421 16.1103 13.5 16.3011 13.5 16.5ZM10.5 7.875C10.5 7.6525 10.566 7.43499 10.6896 7.24998C10.8132 7.06498 10.9889 6.92078 11.1945 6.83564C11.4001 6.75049 11.6263 6.72821 11.8445 6.77162C12.0627 6.81502 12.2632 6.92217 12.4205 7.0795C12.5778 7.23684 12.685 7.43729 12.7284 7.65552C12.7718 7.87375 12.7495 8.09995 12.6644 8.30552C12.5792 8.51109 12.435 8.68679 12.25 8.8104C12.065 8.93402 11.8475 9 11.625 9C11.3266 9 11.0405 8.88147 10.8295 8.6705C10.6185 8.45952 10.5 8.17337 10.5 7.875Z" fill="white"/>
            </svg>
            <span> <strong>Note:</strong> A valid <strong>Referral ID</strong> is required to complete registration and is also mandatory for Google login.</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                <i class="icon-close"></i>
            </button>
           </div>

            <hr>
            <label for="" class="mt-20">Name <span class="text-danger">*</span></label>
            <fieldset class="input-icon">
                <span class="icon icon-user"></span>
                <input type="text" class="form-control" id="name" name="name" :value="old('name')" placeholder="Name">
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </fieldset>
            <div class="row">
                <div class="col-md-6">
                    <label for="" class="mt-20">Email <span class="text-danger">*</span></label>
                    <fieldset class="input-icon">
                        <span class="icon icon-mail"></span>
                        <input type="email" class="form-control" id="email" name="email" :value="old('email')" placeholder="Email">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </fieldset>
                </div>
                <div class="col-md-6">
                <label for="phone" class="mt-20">Phone Number <span class="text-danger">*</span></label>
                <fieldset class="input-icon w-100">
                    <span class="icon icon-phone"></span>
                    <input type="tel" class="form-control  w-100" id="phone" name="phone" value="{{ old('phone') }}" >
                    <input type="hidden" name="dial_code" id="dial_code">
                    <input type="hidden" name="country_name" id="country_name">
                    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                </fieldset>
                </div>
            </div>
            

            

            <div class="row">
                <div class="col-md-6">
                    <label for="" class="mt-20">Password <span class="text-danger">*</span></label>
                    <fieldset class="input-icon">
                        <div class="box-view-hide">
                            <span class="icon icon-lock"></span>
                            <input type="password" class="form-control password-field" id="password" name="password" placeholder="Password">
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            <div class="show-pass">
                                <span class="icon-pass icon-view"></span>
                                <span class="icon-pass icon-hide"></span>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="col-md-6">
                    <label for="" class="mt-20">Confirm Password <span class="text-danger">*</span></label>
                    <fieldset class="input-icon">
                        <div class="box-view-hide">
                            <span class="icon icon-lock"></span>
                            <input type="password" class="form-control password-field" id="confirm-password" name="password_confirmation" placeholder="Confirm Password">
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                            <div class="show-pass">
                                <span class="icon-pass icon-view"></span>
                                <span class="icon-pass icon-hide"></span>
                            </div>
                        </div>
                    </fieldset>
                </div>
            </div>

            <div class="form-group mt-16">
                <button type="button" id="send-otp-btn" class="btn btn-success">
                    <span class="spinner-border spinner-border-sm d-none" id="otp-spinner" role="status" aria-hidden="true"></span>
                    Send OTP Code
                </button>
            </div>

         
            <div class="form-group mt-16" id="otp-input-group" style="display: none;">
                <label for="otp_code">Enter OTP</label>
                <input type="text" id="otp_code" name="otp_code" class="form-control" placeholder="Enter the OTP" >
            </div>

            <fieldset class="cb-signup mt-20">
                @if(config('services.recaptcha.key'))
                    <div class="g-recaptcha" data-sitekey="{{config('services.recaptcha.key')}}"></div>
                @endif
                @if ($errors->has('g-recaptcha-response'))
                    <span class="mt-2 text-danger"><strong>{{ $errors->first('g-recaptcha-response') }}</strong></span>
                @endif
            </fieldset>

           
            <div class="mt-16">
                <button type="submit" name="submit_button" class="btn btn-primary" value="form">Sign Up</button>
            </div>

            <div class="auth-line body-6">or continue with</div>
            
           
            <div class="d-flex gap-16 justify-content-center">
                <button type="submit" name="submit_button" class="tf-btn outline-btn-primary btn-social-icon" value="google">
                    <img class="img-icon" src="{{asset('user/images/logo/google.png')}}" alt="Google">
                </button>
            </div>
        </form>

        <p class="mt-24 text-center body-2 fw-5 text-black-5">Don’t have an account? <a href="{{route('login')}}" class="text-primary fw-7 body-2">Sign In</a></p>
    </div>
</div>

@endsection

@section('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
<script>
    const phoneInput = document.querySelector("#phone");
    const iti = window.intlTelInput(phoneInput, {
        initialCountry: "pk",
        geoIpLookup: function(callback) {
            fetch("https://ipinfo.io?token=demo", { headers: { 'Accept': 'application/json' } })
                .then(resp => resp.json())
                .then(data => callback(data.country))
                .catch(() => callback("us"));
        },
        utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
    });

    function updateCountryData() {
        const countryData = iti.getSelectedCountryData();
        const countryName = countryData.name.split(' (')[0]; // Strips local language
        document.getElementById("dial_code").value = countryData.dialCode;
        document.getElementById("country_name").value = countryName;
    }

    phoneInput.addEventListener("countrychange", updateCountryData);
    window.addEventListener("load", updateCountryData);
</script>

<script>
$(document).ready(function() {

    $('button[name="submit_button"]').on('click', function() {
        $('#submit_method').val($(this).val());
    });

    
    $('#send-otp-btn').click(function() {
        if ($('#submit_method').val() === 'google') return; 

        const email = $('#email').val();
        const name = $('#name').val();

        if (!email) {
            alert('Please enter your email address.');
            return;
        }
        if (!name) {
            alert('Please enter your name.');
            return;
        }

        $('#send-otp-btn').attr('disabled', true);
        $('#otp-spinner').removeClass('d-none');

        $.ajax({
            url: '{{ route("sendOtp") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                type: 'register',
                email: email,
                name: name
            },
            success: function() {
                $('#otp-input-group').slideDown();
                showToast('OTP sent successfully. Please check your email.', 'success');
                startOtpCooldown();
            },
            error: function() {
                showToast('Failed to send OTP. Try again.', 'error');
                $('#send-otp-btn').attr('disabled', false);
            },
            complete: function() {
                $('#otp-spinner').addClass('d-none');
            }
        });
    });

    // Form Submission Logic
    $('#change-account-form').submit(function(e) {
        const method = $('#submit_method').val();

        if (method === 'google') {
            return; 
        }

        e.preventDefault(); 

        const email = $('#email').val();
        const name = $('#name').val();
        const otp = $('#otp_code').val();

        if (!name || !email) {
            showToast('Name and email are required.', 'error');
            return;
        }

        if (!otp) {
            showToast('Please enter the OTP before submitting.', 'error');
            return;
        }

        const form = this;

        $.ajax({
            url: '{{ route("verifyOtp") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                otp: otp,
                type: 'register',
                email: email,
                name: name
            },
            success: function() {
                showToast('OTP verified successfully!', 'success');
                form.submit(); 
            },
            error: function() {
                showToast('OTP verification failed. Please check your code.', 'error');
            }
        });
    });

    function startOtpCooldown() {
        let timer = 60;
        const btn = $('#send-otp-btn');
        const originalText = 'Send OTP Code';

        btn.prop('disabled', true);

        const interval = setInterval(() => {
            btn.text(`Wait (${timer}s)`);
            timer--;

            if (timer < 0) {
                clearInterval(interval);
                btn.text(originalText);
                btn.prop('disabled', false);
            }
        }, 1000);
    }

    function showToast(message, type = 'success') {
        const color = type === 'success' ? '#4caf50' : '#f44336';
        const toast = $('<div></div>')
            .text(message)
            .css({
                position: 'fixed',
                bottom: '30px',
                right: '30px',
                background: color,
                color: 'white',
                padding: '12px 20px',
                borderRadius: '5px',
                boxShadow: '0 2px 10px rgba(0,0,0,0.2)',
                zIndex: 9999,
                opacity: 0,
            }).appendTo('body').animate({ opacity: 1 }, 300);

        setTimeout(() => toast.fadeOut(300, () => toast.remove()), 3000);
    }
});
</script>
@endsection
