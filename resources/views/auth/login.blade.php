@extends('auth.auth-layout')
@section('title','Login')
@section('content')

	<!-- page wrap -->
	<div class="section section--content">
		<div class="section__content">
			<!-- form -->
		
            <form class="form form--content" method="POST" action="{{ route('login') }}">
            @csrf
				<div class="form__logo-wrap">
					<a href="/" class="form__logo">
						<img src="https://taskandearn.s3.us-east-1.amazonaws.com/{{setting()['logo'] ?? '' }}" alt="logo">
					</a>
					<span class="form__tagline"></span>
				</div>

				<div class="form__group">
					<input  type="email" name="email" :value="old('email')" class="form__input" required placeholder="Email">
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-danger" />
				</div>

				<div class="form__group">
					<input type="password"   name="password" class="form__input" required placeholder="Password">
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-danger" />
				</div>

				<div class="form__group form__group--checkbox">
					<input id="remember" name="remember" type="checkbox">
					<label for="remember">Remember Me</label>
				</div>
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
				
				<button class="form__btn" type="submit">Sign in</button>
                <a href="{{route('google.login')}}" class="modal__wallet">
						<img src="{{asset('front/img/google.svg')}}" alt="google">
						<span>Login With Google</span>
					</a>
				<span class="form__text form__text--center">Don't have an account? <a href="{{route('register')}}">Sign up!</a><br> 
                @if (Route::has('password.request'))<a href="{{ route('password.request') }}">Forgot password?</a>  @endif
            </span>
			</form>
            
				
			<!-- end form -->
		</div>

		<!-- bg animation -->
		<div id="canvas2" class="section__canvas"></div>
		<!-- end bg animation -->
	</div>
	<!-- end page wrap -->

@endsection
