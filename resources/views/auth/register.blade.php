@extends('auth.auth-layout')
@section('title','Register')
@section('content')

<!-- page wrap -->
<div class="section section--content">
		<div class="section__content">
            <form class="form form--content" id="formRegister" method="POST" action="{{ route('register') }}">
            @csrf
		
				<div class="form__logo-wrap">
					<a href="/" class="form__logo">
						<img src="https://taskandearn.s3.us-east-1.amazonaws.com/{{setting()['logo'] ?? '' }}" alt="logo">
					</a>
					<span class="form__tagline"></span>
				</div>

				<div class="form__group">
					<input type="text" class="form__input" name="referral_id" @if(isset($request->ref)) readonly value="{{ $request->ref }}" @endif  placeholder="Enter Referral ID">
                    <x-input-error :messages="$errors->get('referral_id')" class="mt-2" />
				</div>

				<!-- <div class="form__group">
					<input type="text" class="form__input" id="name" name="name" :value="old('name')"   placeholder="Name">
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
				</div>

				<div class="form__group">
					<input type="email" class="form__input" id="email" name="email" :value="old('email')"   placeholder="Email">
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
				</div>

				<div class="form__group">
					<input type="password" class="form__input" id="password"  name="password"  placeholder="Password">
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
				</div>
                <div class="form__group">
					<input type="password" class="form__input" id="confirm-password"  name="password_confirmation"  placeholder="Confirm Password">
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
				</div>

				<div class="form__group form__group--checkbox">
					<input id="remember" name="remember" type="checkbox">
					<label for="remember">I agree to the <a href="privacy.html">Privacy Policy</a></label>
				</div> -->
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
				<!-- <button class="form__btn" name="submit_button" id="btn-submit" value="" type="submit">Sign up</button> -->

                <button  name="submit_button" value="google" type="submit" class="modal__wallet">
						<img src="{{asset('front/img/google.svg')}}" alt="google">
						<span>Register With Google</span>
                </button>
				<span class="form__text form__text--center">Already have an account? <a href="{{route('login')}}">Sign in!</a></span>
			</form>
			<!-- end form -->
		</div>

		<!-- bg animation -->
		<div id="canvas2" class="section__canvas"></div>
		<!-- end bg animation -->
	</div>
	<!-- end page wrap -->


@endsection
@section('js')
<script>
    $(document).on('click','#btn-submit', function(){
	$name = $('#name').val();
	$email = $('#email').val();
	$password = $('#password').val();
	$confirmpassword = $('#confirm-password').val();
	if($name == "" || $email == "" || $password == "")
	{
		toastr.warning('Please fill out the required fields.');
		return false;
	}
	else if($password != $confirmpassword ){
		toastr.warning('Password cannot match!');
		return false;
	}
	else if( !validateEmail($email)) { 
		toastr.warning('Email Format is invalid!');
		return false;
	}
	else if(g-recaptcha.getResponse() == ""){
		toastr.warning('Recaptcha is invalid!');
		return false;
	}

	function validateEmail($email) {
	var emailReg = /^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/;
	return emailReg.test( $email );
} 

	$('#formRegister').submit();
})   
</script>
@endsection

