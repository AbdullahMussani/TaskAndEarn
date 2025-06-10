@extends('auth.auth-layout')
@section('title','Reset Password')
@section('header','Reset Password')
@section('content')
<div class="header fixed-top line-bt">
        <div class="left">
            <a href="javascript:void(0);" class="icon back-btn"><i class="icon-back"></i></a>
        </div>
        <h5>Reset Password</h5>  
 </div> 

 <div class="app-content style-3 pb-32 signUp-area">

        <div class="tf-container">
       
                <form class="mt-24" method="POST" action="{{ route('password.store') }}">
                @csrf

                <input type="hidden" name="token" value="{{ $request->route('token') }}">
                <fieldset class="mt-28">
                <x-input-label for="email" :value="__('Email')" />
                    <input class="form-control" type="email" name="email" value="{{$request->email}}" required autofocus autocomplete="">
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </fieldset>

                <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <input id="password" class="form-control" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <input id="password_confirmation" class="form-control"
                                type="password"
                                name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>
                
                <div class="button">
                    <button type="submit" class="mt-24 tf-btn primary">RESET PASSWORD</button>
                </div>
            </form>
            
            
        </div>
    </div>


@endsection
