@extends('auth.auth-layout')
@section('title','Signin')
@section('header','Signin')
@section('content')
<div class="app-content style-3 pb-32 signIn-area">
        <div class="tf-container">
				<form class="mt-24" method="POST" action="{{ route('login') }}">
				@csrf
                <p class="body-6 text-black-5">Give creadential to sign in your account</p>
                <fieldset class="input-icon mt-20">
                    <span class="icon icon-mail"></span>
					<input  type="email" name="email" :value="old('email')" class="form-control" required placeholder="Type your email">
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-danger" />
                  
                </fieldset>
                <fieldset class="mt-16 input-icon">
                    <div class="box-view-hide">
                        <span class="icon icon-lock"></span>
						<input type="password"   name="password" class="form-control password-field" required placeholder="Type your password">
						<x-input-error :messages="$errors->get('password')" class="mt-2 text-danger" />
                        <div class="show-pass">
                            <span class="icon-pass icon-view"></span>
                            <span class="icon-pass icon-hide"></span>
                        </div>
                    </div>
                </fieldset>
				<fieldset class="mt-16 input-icon">
				@if(config('services.recaptcha.key'))
                <div class="g-recaptcha"
                data-sitekey="{{config('services.recaptcha.key')}}">
                </div>
                @endif
                @if ($errors->has('g-recaptcha-response'))
                    <span class="help-block text-danger">
                    <strong>{{ $errors->first('g-recaptcha-response') }}</strong>
                </span>
                @endif

				</fieldset>
                <div class="mt-4 d-flex justify-content-end">
				@if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="h8 text-primary fw-5">Forgot Password?</a>
					@endif
                </div>
                <button class="mt-4 tf-btn primary">Sign In</button>
            </form>
            <div class="auth-login-line body-6">or continue with</div>
            <div class="d-flex gap-16 justify-content-center">
               
                <a href="{{route('google.login')}}" class="btn-social-icon">
                    <img class="img-icon" src="{{asset('user/images/logo/google.png')}}" alt="img">
                </a>
                
            </div>
            
            <p class="mt-16 text-center body-2 fw-5 text-black-5">Don’t have account?<a href="{{route('register')}}" class="text-primary fw-7 body-2">sign Up</a></p>
        </div>
    </div>
@endsection
