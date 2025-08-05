@extends('layouts.user')
@section('title','Edit Account')
@section('content')
<div class="main-section">
    <div class="tf-container">
      <div class="section-title d-flex justify-content-between align-items-center mt-16">
      <a href="javascript:void(0);" class="icon back-btn"><i class="icon-back"></i></a>  
      <h3>Edit Account</h3>
      </div>
         <div class="card">
            <div class="card-body">
                <h4>Change {{$account->account_type }} Detail:</h4>
                <form action="{{route('user.account.update')}}" method="post" id="change-account-form">
                    @csrf 
                    <input type="hidden" name="old_account" value="{{$account->id}}" >
                    <div class="form-group mt-16">
                        <label for="">Account Type</label>
                        <input type="text" readonly required name="account_type" value="{{$account->account_type ?? ''}}">
                    </div>
                    @if($account->account_type == 'jazzcash' || $account->account_type == 'easypaisa' || $account->account_type == 'bank')
                   @if($account->account_type == 'bank')
                   <div class="form-group mt-16" >
                                <label class="form-label"  for="">Select Bank</label>
                                <select  id="bank" name="bank_name" class="form-select " >
                                <option value="" selected disabled="">Select ...</option>
                                @foreach($banks as $data)
                                <option value="{{$data->bank}}">{{$data->bank_name ?? ''}}</option>
                                @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('bank_name')" class="mt-2 text-danger" />
                            </div>  
                   @endif
                   
                    <div class="form-group mt-16">
                        <label for="">Account Name</label>
                        <input type="text" placeholder="Enter New Account Name" value="{{$account->account_title ?? ''}}" name="account_title" required>
                        <x-input-error :messages="$errors->get('account_title')" class="mt-2 text-danger" />
                        <p class="text-danger">Note! To ensure a seamless transaction process, please enter your account name (e.g. Ali Raza) instead of the payment method (e.g. Easypaisa, JazzCash). This will enable us to accurately process your payment and update your account accordingly.</p>
                    </div>
                    <div class="form-group mt-16">
                        <label for="">Account Number</label>
                        <input type="number" placeholder="Enter New Account Number" value="{{$account->account_number ?? ''}}" id="account_number" name="account_number"  required>
                        <x-input-error :messages="$errors->get('account_number')"  class="mt-2 text-danger" />
                        
                    </div>
                    @elseif($account->account_type == 'paypal')
                    <div class="form-group mt-16">
                    <label class="form-label"  for="">Paypal Email Address OR Username</label>
                        <input type="text" placeholder="Enter Paypal Email OR Username" value="{{$account->account_number ?? ''}}" id="account_number" name="account_number"  required>
                        <x-input-error :messages="$errors->get('account_number')"  class="mt-2 text-danger" />
                        
                    </div>
                    @endif
                    <div class="form-group mt-3">
                        <button type="button" id="send-otp-btn" class="btn btn-success">
                            <span class="spinner-border spinner-border-sm d-none" id="otp-spinner" role="status" aria-hidden="true"></span>
                            Send OTP Code
                        </button>
                    </div>

                    <!-- OTP Input Field (hidden initially) -->
                    <div class="form-group mt-3" id="otp-input-group" style="display: none;">
                        <label for="otp_code">Enter OTP</label>
                        <input type="text" id="otp_code" name="otp_code" class="form-control" placeholder="Enter the OTP" required>
                    </div>
                    <div class="form-group mt-16">
                        <button class="btn btn-sm btn-primary" type="submit">Submit</button>
                    </div>
                </form>
            </div>
         </div>

    </div>
</div>

@endsection
@section('js')

<script>
$(document).ready(function() {
    $('#send-otp-btn').click(function() {
        const accountNumber = $('#account_number').val();

        if (!accountNumber) {
            alert('Please enter your new account number first.');
            return;
        }

        $('#send-otp-btn').attr('disabled', true);
        $('#otp-spinner').removeClass('d-none');

        $.ajax({
            url: '{{ route("user.sendOtp") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                type: 'change_account'
            },
            success: function(response) {
                $('#otp-input-group').slideDown();
                showToast('OTP sent successfully. Please check your email.', 'success');
                startOtpCooldown(); // 🔁 Start cooldown here
            },
            error: function(xhr) {
                showToast('Failed to send OTP. Try again.', 'error');
                $('#send-otp-btn').attr('disabled', false); // Re-enable on failure
            },
            complete: function() {
                $('#otp-spinner').addClass('d-none');
            }
        });
    });

    // Form submission with OTP validation
    $('#change-account-form').submit(function(e) {
        e.preventDefault();

        const otp = $('#otp_code').val();
        const form = this;

        if (!otp) {
            showToast('Please enter the OTP before submitting.', 'error');
            return;
        }

        $.ajax({
            url: '{{ route("user.verifyOtp") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                otp: otp,
                type: 'change_account'
            },
            success: function(response) {
                showToast('OTP verified successfully!', 'success');
                form.submit(); // Native submit after success
            },
            error: function(xhr) {
                showToast('OTP verification failed. Please check your code.', 'error');
            }
        });
    });

    // 🔁 Cooldown logic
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

    // ✅ Toast alert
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
            }).appendTo('body').animate({opacity: 1}, 300);

        setTimeout(() => toast.fadeOut(300, () => toast.remove()), 3000);
    }
});
</script>




@endsection