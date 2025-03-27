@extends('front.front-layout')
@section('title','register')
@section('content')

<section class="section-gap mt-4">
    <div class="container">
    <form class="mt-4" id="" method="POST" action="{{ route('register.user.store') }}">
		@csrf
                <p class="body-6 text-black-5">Give creadential to create your account</p>
              
                <fieldset class="input-icon mt-4">
                   
                    <span class="icon icon-user"></span>
					<input type="text" class="form-control" required name="referral_id" @if(isset($request->ref)) readonly value="{{ $request->ref }}" @endif  placeholder="Enter Referral ID">
                    <x-input-error :messages="$errors->get('referral_id')" class="mt-2" />
                </fieldset>
				<fieldset class="input-icon mt-4">
                    <span class="icon icon-user"></span>
					<input type="text" class="form-control" id="name" name="name" :value="old('name')"   placeholder="Name">
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
					
                </fieldset>
                <fieldset class="input-icon mt-4">
                    <span class="icon icon-mail"></span>
					<input type="email" class="form-control" id="email" name="email" :value="old('email')"   placeholder="Email">
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                 
                </fieldset>
                <fieldset class="mt-4 input-icon">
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
				<fieldset class="mt-4 input-icon">
                    <div class="box-view-hide">
                        <span class="icon icon-lock"></span>
						<input type="password" class="form-control password-field" id="confirm-password"  name="password_confirmation"  placeholder="Confirm Password">
						<x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />

                        <div class="show-pass">
                            <span class="icon-pass icon-view"></span>
                            <span class="icon-pass icon-hide"></span>
                        </div>
                    </div>
                </fieldset>

                <div class="form-group mt-4">
                        <button class="btn btn-primary" type="submit">Submit</button>
                </div>
            </form>
    </div>
</section>

@endsection