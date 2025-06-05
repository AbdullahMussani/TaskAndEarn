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
         
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-12 col-md-8 col-lg-8 col-xl-8">
        <div class="card shadow-2-strong" style="border-radius: 1rem;">
        <div class="card-body p-5 ">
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

            <fieldset class="cb-signup mt-20">
                @if(config('services.recaptcha.key'))
                    <div class="g-recaptcha" data-sitekey="{{config('services.recaptcha.key')}}"></div>
                @endif
                @if ($errors->has('g-recaptcha-response'))
                    <span class="mt-2 text-danger"><strong>{{ $errors->first('g-recaptcha-response') }}</strong></span>
                @endif
            </fieldset>

           
            <div class="mt-16">
                <button type="submit" name="submit_button" class="btn btn-primary btn-md btn-block" value="form">Sign Up</button>
            </div>

            <div class="auth-line body-6">or continue with</div>
            
           
            <div class="d-flex gap-16 justify-content-center">
                

                <button type="submit" name="submit_button" class="btn btn-md btn-block btn-danger" style="background-color: #dd4b39;" value="google">
                <i class="fab fa-google me-2"></i>
                    Sign up with google
                </button>
            </div>
        </form>
        </div>
        </div>
        </div>
        </div>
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

@endsection
