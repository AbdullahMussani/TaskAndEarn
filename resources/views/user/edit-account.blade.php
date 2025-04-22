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
                                <option value="National_Bank_of_Pakistan">National Bank of Pakistan</option>
                                <option value="Bank_of_Punjab">Bank of Punjab</option>
                                <option value="Bank_of_Khyber">Bank of Khyber</option>
                                <option value="Sindh_Bank">Sindh Bank</option>
                                <option value="First_Women_Bank">First Women Bank</option>
                                <option value="Zarai_Taraqiati_Bank_Limited">Zarai Taraqiati Bank Limited</option>
                                <option value="Industrial_Development_Bank_of_Pakistan">Industrial Development Bank of Pakistan</option>

                                <!-- Private Commercial Banks -->
                                <option value="Allied_Bank_Limited">Allied Bank Limited</option>
                                <option value="Askari_Bank">Askari Bank</option>
                                <option value="Bank_Alfalah_Limited">Bank Alfalah Limited</option>
                                <option value="Bank_Al_Habib_Limited">Bank Al-Habib Limited</option>
                                <option value="Habib_Bank_Limited">Habib Bank Limited</option>
                                <option value="Habib_Metropolitan_Bank_Limited">Habib Metropolitan Bank Limited</option>
                                <option value="JS_Bank_Limited">JS Bank Limited</option>
                                <option value="MCB_Bank_Limited">MCB Bank Limited</option>
                                <option value="Soneri_Bank">Soneri Bank</option>
                                <option value="Standard_Chartered_Pakistan">Standard Chartered Pakistan</option>
                                <option value="United_Bank_Limited">United Bank Limited</option>
                                <option value="Sada_Pay">SadaPay</option>
                                <option value="Naya_Pay">NayaPay</option>  
                                <!-- Islamic Banks -->
                                <option value="Meezan_Bank_Limited">Meezan Bank Limited</option>
                                <option value="Bank_Islami_Pakistan_Limited">Bank Islami Pakistan Limited</option>
                                <option value="Al_Baraka_Bank_Pakistan_Limited">Al Baraka Bank (Pakistan) Limited</option>
                                <option value="Faysal_Bank_Islamic">Faysal Bank (Islamic)</option>
                                <option value="Faysal_Bank_Islamic">Faysal Bank</option>
                                <option value="Bank_Alfalah_Islamic_Banking">Bank Alfalah Islamic Banking</option>
                                <option value="Bank_Al_Habib_Islamic_Banking">Bank Al Habib Islamic Banking</option>
                                <option value="Bank_of_Punjab_Islamic_Banking">Bank of Punjab Islamic Banking</option>
                                <option value="Habib_Metropolitan_Bank_Sirat_Islamic_Banking">Habib Metropolitan Bank (Sirat Islamic Banking)</option>
                                <option value="Silk_Bank_Emaan_Islamic_Banking">Silk Bank (Emaan Islamic Banking)</option>
                                <option value="Bank_of_Khyber_Islamic_Window">Bank of Khyber (Islamic Window)</option>

                                <!-- Foreign Banks -->
                                <option value="Deutsche_Bank_AG">Deutsche Bank AG</option>
                                <option value="Citi_Bank_NA">Citi Bank N.A.</option>
                                <option value="Industrial_and_Commercial_Bank_of_China_Limited">Industrial and Commercial Bank of China Limited</option>
                                <option value="Bank_of_China">Bank of China</option>
                                <option value="HSBC_Bank_Pakistan">HSBC Bank Pakistan</option>
                                <option value="MUFG_Bank_Pakistan">MUFG Bank Pakistan</option>
                                <option value="Saudi_National_Bank_Samba_Bank">Saudi National Bank (Samba Bank)</option>

                                <!-- Microfinance Banks -->
                                <option value="Advans_Micro_Finance_Bank_Limited">Advans Micro Finance Bank Limited</option>
                                <option value="APNA_Micro_Finance_Bank_Limited">APNA Micro Finance Bank Limited</option>
                                <option value="FINCA_Micro_Finance_Bank_Limited">FINCA Micro Finance Bank Limited</option>
                                <option value="Khushhali_Bank_Limited">Khushhali Bank Limited</option>
                                <option value="Mobilink_Microfinance_Bank_Limited">Mobilink Microfinance Bank Limited</option>
                                <option value="NRSP_Micro_Finance_Bank_Limited">NRSP Micro Finance Bank Limited</option>
                                <option value="Pak_Oman_Micro_Finance_Bank_Limited">Pak Oman Micro Finance Bank Limited</option>
                                <option value="Sindh_Microfinance_Bank_Limited">Sindh Microfinance Bank Limited</option>
                                <option value="Tameer_Micro_Finance_Bank_Limited">Tameer Micro Finance Bank Limited</option>
                                <option value="The_First_Micro_Finance_Bank_Limited">The First Micro Finance Bank Limited</option>
                                <option value="U_Micro_Finance_Bank_Limited">U Micro Finance Bank Limited</option>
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