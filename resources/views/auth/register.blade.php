@extends('auth.auth-layout')
@section('title','Signup')
@section('header','Signup')
@section('content')
<div class="app-content style-3 pb-32 signUp-area">
        <div class="tf-container">
		<form class="mt-24" id="formRegister" method="POST" action="{{ route('register') }}">
		@csrf
                <p class="body-6 text-black-5">Give creadential to create your account</p>
                <fieldset class="input-icon mt-20">
                    <span class="icon icon-user"></span>
					<input type="text" class="form-control" name="referral_id" @if(isset($request->ref)) readonly value="{{ $request->ref }}" @endif  placeholder="Enter Referral ID">
                    <x-input-error :messages="$errors->get('referral_id')" class="mt-2" />
                </fieldset>
				<!-- <fieldset class="input-icon mt-16">
                    <span class="icon icon-user"></span>
					<input type="text" class="form-control" id="name" name="name" :value="old('name')"   placeholder="Name">
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
					
                </fieldset>
                <fieldset class="input-icon mt-16">
                    <span class="icon icon-mail"></span>
					<input type="email" class="form-control" id="email" name="email" :value="old('email')"   placeholder="Email">
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                 
                </fieldset>
                <fieldset class="mt-16 input-icon">
                    <div class="box-view-hide">
                        <span class="icon icon-lock"></span>
						<input type="password" class="form-control password-field" id="password"  name="password"  placeholder="Password">
						<x-input-error :messages="$errors->get('password')" class="mt-2" />
                        <div class="show-pass">
                            <span class="icon-pass icon-view"></span>
                            <span class="icon-pass icon-hide"></span>
                        </div>
                    </div>
                </fieldset>
				<fieldset class="mt-16 input-icon">
                    <div class="box-view-hide">
                        <span class="icon icon-lock"></span>
						<input type="password" class="form-control password-field" id="confirm-password"  name="password_confirmation"  placeholder="Confirm Password">
						<x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />

                        <div class="show-pass">
                            <span class="icon-pass icon-view"></span>
                            <span class="icon-pass icon-hide"></span>
                        </div>
                    </div>
                </fieldset> -->
                <fieldset class="cb-signup mt-20">
                    <input type="checkbox" name="remember" class="tf-checkbox" id="cb-ip"> 
                    <label for="cb-ip">I agree to the company <span class="text-primary">Term of Service</span> and <span class="text-primary">Privacy Policy</span> </label>
                </fieldset>
				<fieldset class="cb-signup mt-20">
				@if(config('services.recaptcha.key'))
                <div class="g-recaptcha"
                data-sitekey="{{config('services.recaptcha.key')}}">
                </div>
                @endif
                @if ($errors->has('g-recaptcha-response'))
                    <span class="mt-2 text-danger">
                    <strong>{{ $errors->first('g-recaptcha-response') }}</strong>
                </span>
                @endif
				</fieldset>
		
				<div class="auth-line body-6">or continue with</div>
                <div class="d-flex gap-16 justify-content-center">
                <button type="submit"  name="submit_button" class="tf-btn outline-btn-primary btn-social-icon" value="google">
                    <img class="img-icon" src="{{asset('user/images/logo/google.png')}}" alt="img">
                </button>
				</div>
            </form>
           
            
            <p class="mt-24 text-center body-2 fw-5 text-black-5">Don’t have account?<a href="{{route('login')}}" class="text-primary fw-7 body-2">sign In</a></p>
        </div>
    </div>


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

