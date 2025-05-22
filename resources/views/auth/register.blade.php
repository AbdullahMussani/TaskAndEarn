@extends('auth.auth-layout')
@section('title', 'Signup')
@section('header', 'Signup')
@section('css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.min.css" />
@endsection
@section('content')
<div class="app-content style-3 pb-32 signUp-area">
    
    <div class="tf-container">
    @if (count($errors) > 0)
        <div class="alert alert-danger ">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
         @endif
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
