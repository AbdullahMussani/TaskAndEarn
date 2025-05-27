@extends('layouts.user')
@section('title','Account')
@section('content')
<div class="main-section">
    <div class="tf-container">
      <div class="section-title d-flex justify-content-between align-items-center mt-16">
      <a href="javascript:void(0);" class="icon back-btn"><i class="icon-back"></i></a>  
      <h3>Account</h3>
      </div>

      <div class="card mt-16">
        <div class="card-body">
        <div class="section-title d-flex justify-content-between align-items-center">
                    <h3 class="text-success">Active Accounts</h3>
                </div>
                <div class="row">
                @foreach($accounts as $data)
                    <div class="col-md-6">
                    <div class="mt-16 box-task style-3">
                        <div class="top">
                            <div class="d-flex justify-content-between">
                                <div class="title-task h8 fw-bold text-black-2 type-1">{{ucfirst($data->account_type ?? '')}} @if($data->account_type == 'bank') <small class="text-success">({{ str_replace('_', ' ', $data->bank_name  ?? 'n/a') }})</small>@endif</div>
                               <a href="{{route('user.account.edit',Crypt::encryptString($data->id.'|'.auth()->user()->id)) }})}}" class="btn btn-sm btn-primary"><i class="fa-solid fa-pen-to-square"></i> </a>
                            </div>
                            <p class="text-caption-2 mt-4 text-black-4">Account Title: {{ucfirst($data->account_title ?? 'N/A')}}</p>
                        </div>
                        <div class="mt-16 d-flex justify-content-between">
                            <p class="text-caption-2 text-black-4">Account Number: {{$data->account_number ?? ''}}</p>
                            
                        </div>
                    </div>
                    </div>
                    @endforeach
                    <!-- col -->
                </div>
        </div>
      </div>
        @if (count($errors) > 0)
        <div class="alert alert-danger ">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
         @endif  
        <div class="card mt-16">
            <div class="card-body">
            <p>To facilitate secure and efficient withdrawals, please ensure that you have added a valid payment method to your profile. We currently support the following payment methods:</p>
                    <ul>
                        <li>JazzCash</li>
                        <li>Easypaisa</li>
                        <li>Paypal</li>
                        <li>USDT Wallet</li>
                        <li>Bank Transfer</li>
                    </ul>
                    <p class="fw-bold text-danger">Please note that only one payment method can be added to your profile. This will enable us to process your withdrawals accurately and promptly.</p>
                    <form action="{{route('user.account.store')}}" method="post">
                    @csrf
                        <div class="payouts-list">
                        <div class="item">
                        <input type="radio" name="account_type"
                                    id="system_payouts_1"
                                    value="jazzcash"
                                    checked>
                            <label for="system_payouts_1" >
                            <div class="imitation-radio-btn"></div>
                            <img src="{{asset('uploads/cms/jazzcash.png')}}">
                            <div class="payouts-name">
                            Jazzcash   </div>
                            <div class="payouts-text">
                                Min withdrawal amount: 5$                                                                 
                            </div>
                            </label>
                            </div>

                            <div class="item">
                            <input type="radio" name="account_type"
                                    id="system_payouts_3"
                                    value="easypaisa">
                            <label for="system_payouts_3" >
                            <div class="imitation-radio-btn"></div>
                            <img src="{{asset('uploads/cms/easypaisa.png')}}">
                            <div class="payouts-name">
                            Easy Paisa   </div>
                            <div class="payouts-text">
                                Min withdrawal amount: 5$                                                                 
                            </div>
                            </label>
                            </div>  
                            <div class="item">
                                <input type="radio" name="account_type"
                                    id="system_payouts_2"
                                    value="paypal">
                            <label for="system_payouts_2" >
                            <div class="imitation-radio-btn"></div>
                            <img src="{{asset('uploads/cms/paypal.png')}}">
                            <div class="payouts-name">
                            Paypal   </div>
                            <div class="payouts-text">
                                Min withdrawal amount: 5$                                                                 
                            </div>
                            </label>
                            </div>
                            <div class="item">
                                <input type="radio" name="account_type"
                                    id="system_payouts_4"
                                    value="usdt">
                            <label for="system_payouts_4" >
                            <div class="imitation-radio-btn"></div>
                            <img src="{{asset('uploads/cms/usdt.png')}}">
                            <div class="payouts-name">
                            USDT   </div>
                            <div class="payouts-text">
                                Min withdrawal amount: 5$                                                                 
                            </div>
                            </label>
                            </div>    
                            <div class="item">
                                <input type="radio" name="account_type"
                                    id="system_payouts_5"
                                    value="bank">
                            <label for="system_payouts_5" >
                            <div class="imitation-radio-btn"></div>
                            <img src="{{asset('uploads/cms/banks.png')}}">
                            <div class="payouts-name">
                            Bank Transfer   </div>
                            <div class="payouts-text">
                                Min withdrawal amount: 5$                                                                 
                            </div>
                            </label>
                            </div>                                                            
                            </div>

                            
                            <div class="account">
                            <div class="form-group bankTransfer" style="display:none;">
                                <label class="form-label"  for="">Select Bank</label>
                                <select  id="bank" name="bank_name" class="form-select " >
                                <option value="" selected disabled="">Select ...</option>
                                @foreach($banks as $data)
                                <option value="{{$data->bank}}">{{$data->bank_name ?? ''}}</option>
                                @endforeach
                              
                                </select>
                                <x-input-error :messages="$errors->get('bank_name')" class="mt-2 text-danger" />
                            </div>  
                            <div class="form-group">
                                <label class="form-label"  for="">Account Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control accTitle" name="account_title" value=""  placeholder="Enter Account Name">
                                <x-input-error :messages="$errors->get('account_title')" class="mt-2 text-danger" />
                                <small class="text-danger">Note! To ensure a seamless transaction process, please enter your account name (e.g. Ali Raza) instead of the payment method (e.g. Easypaisa, JazzCash). This will enable us to accurately process your payment and update your account accordingly.
                                </small>
                            </div>  
                            <div class="form-group">
                                <label class="form-label "  for="">Account Number</label>
                                <input type="text" id="account1" class="form-control" name="account_number" value=""  placeholder="Enter Valid Account Number">
                                <x-input-error :messages="$errors->get('account_number')" class="mt-2 text-danger" />
                            </div>  
                            </div>

                            

                            <div class="paypal" style="display:none;">
                            <div class="form-group">
                                <label class="form-label"  for="">Paypal Email Address OR Username</label>
                                <input type="text" id="account2" class="form-control" name="account_number" value=""  placeholder="Enter paypal account email or username">
                                <x-input-error :messages="$errors->get('account_number')" class="mt-2 text-danger" />
                            </div>  
                            </div>

                            <div class="usdt" style="display:none;">
                            <div class="form-group">
                                <label class="form-label"  for="">USDT (TRC20) Wallet Address</label>
                                <input type="text" id="account3" class="form-control" name="account_number" value=""  placeholder="Enter USDT Wallet Address">
                                <x-input-error :messages="$errors->get('account_number')" class="mt-2 text-danger" />
                            </div>  
                            </div>

                            <div class="form-group mt-16">

                                <button type="submit" class="btn btn-success">Submit</button>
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
        $('#account2').prop('disabled', 'disabled');
        $('#account3').prop('disabled', 'disabled');
  $('input[type="radio"]').change(function() {
    if ($(this).val() === 'easypaisa' || $(this).val() === 'jazzcash' || $(this).val() === 'bank') {
      $('.account').show();
      $('.paypal').hide();
      $('.usdt').hide();
      $('.bankTransfer').hide();
      $('.accTitle').prop('disabled', false);
      $('#account1').prop('disabled', false);
      $('#account2').prop('disabled', 'disabled');
      $('#account3').prop('disabled', 'disabled');
      $('#bank').prop('disabled', 'disabled');
      if ($(this).val() === 'bank' ){
        $('.bankTransfer').show();
        $('#bank').prop('disabled', false);
        $('.accTitle').prop('disabled', false);
      }
    } 
    
    else if ($(this).val() === 'paypal') {
        $('.account').hide();
        $('.paypal').show();
        $('.usdt').hide();
        $('#bank').prop('disabled', 'disabled');
        $('.accTitle').prop('disabled', 'disabled');
        $('#account1').prop('disabled', 'disabled');
        $('#account3').prop('disabled', 'disabled');
        $('#account2').prop('disabled', false);
    }
    else if ($(this).val() === 'usdt') {
        $('.account').hide();
        $('.paypal').hide();
        $('.usdt').show();
        $('.accTitle').prop('disabled', 'disabled');
        $('#bank').prop('disabled', 'disabled');
        $('#account1').prop('disabled', 'disabled');
        $('#account2').prop('disabled', 'disabled');
        $('#account3').prop('disabled', false);
    }
  });
});
</script>
@endsection