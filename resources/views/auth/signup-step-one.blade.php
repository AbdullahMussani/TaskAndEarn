@extends('auth.auth-layout')
@section('title','Signin')
@section('header','Signup - Step 1')
@section('content')
<div class="app-content style-3 pb-32 signIn-area">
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
			<form class="mt-24" method="POST" action="{{ route('signup.checkAccount') }}">
				@csrf
                <fieldset class="input-icon mt-20">
                    <span class="icon icon-user"></span>
					<input type="text" class="form-control" name="referral_id" @if(isset($request->ref)) readonly value="{{ $request->ref }}" @endif  placeholder="Enter Referral ID" required>
                    <x-input-error :messages="$errors->get('referral_id')" class="mt-2" />
                </fieldset>

                <fieldset class=" mt-20 mb-20">
                    <label for="">Withdraw Account Number <span class="text-danger">(Ex.3031122333)</span></label>
					<input  type="number" name="account"  :value="old('account')" class="form-control" required placeholder="Enter Your Withdraw Account Number">
                    <small class="text-danger">NOTE! Those who have taken a withdrawal should enter the account in which they received the withdrawal (such as JazzCash, Easypaisa, bank account, or USDT address) when logging into their ID.</small>
                    <x-input-error :messages="$errors->get('account')" class="mt-2 text-danger" />
                </fieldset>

                <button type="submit" class="mt-4 tf-btn primary"> NEXT</button>

                </form>
            <p class="mt-16 text-center body-2 fw-5 text-black-5">Already have account?<a href="{{route('login')}}" class="text-primary fw-7 body-2">signin</a></p>
        </div>
    </div>
@endsection
