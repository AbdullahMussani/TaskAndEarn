@extends('auth.auth-layout')
@section('title','Forgot Password')
@section('header','Forgot Password')
@section('content')
<div class="header fixed-top line-bt">
        <div class="left">
            <a href="javascript:void(0);" class="icon back-btn"><i class="icon-back"></i></a>
        </div>
        <h5>Reset Password</h5>  
 </div> 

 <div class="app-content style-3 pb-32 signUp-area">

        <div class="tf-container">
        <div class="mt-24 text-sm text-gray-600 dark:text-gray-400">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </div>
                <form class="mt-24" method="POST" action="{{ route('password.email') }}">
                @csrf

              
                <fieldset class="input-icon mt-28">
                    <span class="icon icon-mail"></span>
                    <input type="email" name="email" placeholder="Enter your email" class="form-control" :value="old('email')" required autofocus>
                  
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-danger" />
                </fieldset>
                
                <div class="footer-fixed button">
                    <button type="submit" class="mt-24 tf-btn primary">Send Link</button>
                </div>
            </form>
            
            
        </div>
    </div>


@endsection

