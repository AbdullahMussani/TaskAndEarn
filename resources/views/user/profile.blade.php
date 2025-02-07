@extends('front.front-layout')
@section('title','Profile')
@section('content')
<section class="section section--first">
		<!-- section head -->
		<div class="section__head">
			<div class="container">
				<div class="row">
					<!-- breadcrumb -->
					<div class="col-12">
						<ul class="breadcrumbs">
							<li class="breadcrumbs__item"><a href="{{route('user.dashboard')}}">Dashboard</a></li>
							<li class="breadcrumbs__item breadcrumbs__item--active">Profile</li>
						</ul>
					</div>
					<!-- end breadcrumb -->
					<!-- section title -->
					<div class="col-12">
						<div class="section__title section__title--left section__title--page">
							<h1>Profile <small class="text-danger">({{Auth::user()->username}})</small></h1>
						</div>
					</div>
					<!-- end section title -->
				</div>
			</div>
			<!-- bg animation -->
			<div id="canvas2" class="section__canvas"></div>
			<!-- end bg animation -->
		</div>
		<!-- end section head -->
        <div class="container">
            <div class="row mt-4">
                <!--  col-1  -->
                <div class="col-md-4 mt-4">
                    <div class="card">
                        <div class="card-body pt-15">
                            <div class="text-center mb-12">
                                <div class="symbol symbol-60 symbol-circle symbol-xl-90">
                                    <div class="symbol-label uploadedAvatar" style="background-image:url(https://taskandearn.s3.us-east-1.amazonaws.com/{{Auth::user()->avatar}})"></div>
                                   
                                </div>
                                <form id="upload-avatar" action="{{route('user.avatar.update')}}" method="post" enctype="multipart/form-data" >
                                        @csrf
                                    <div class="mt-2 ">
                                        <div>
                                            <label for="account-upload" class="btn btn-sm btn-primary mb-75 ">Upload</label>
                                            <input  type="file" name="avatar" id="account-upload" hidden accept="image/*" />
                                            <p class="mb-0">Allowed file types: png, jpg, jpeg.</p>
                                        </div>
                                    </div>
                                    </form>
                                <h4 class="font-weight-bold my-2">{{Auth::user()->name}}</h4>
                                <div class=" mb-2">Username: {{Auth::user()->username}}</div>

                                <div class="row mt-4">
                                    @foreach($accounts as $data)
                                    @if($data->account_type == 'jazzcash')
                                    <div class="col-12 mt-2">
                                        <div class="form-group">
                                        <label class="form-label text-white"  for=""><img src="{{asset('uploads/cms/jazzcash.png')}}" width="30" height="30" alt=""> Jazzcash</label>
                                        <input type="text" class="form__input" readonly value="{{$data->account_title ?? ''}}">
                                        </div> 
                                    </div>

                                    <div class="col-12 mt-2">
                                        <div class="form-group">
                                        <label class="form-label text-white"  for="">Account Number</label>
                                        <input type="text" class="form__input" readonly value="{{$data->account_number ?? ''}}">
                                        </div> 
                                    </div>
                                    @endif
                                    <hr class="mt-3">
                                    @if($data->account_type == 'easypaisa')
                                    <div class="col-12 mt-2">
                                        <div class="form-group">
                                        <label class="form-label text-white"  for=""><img src="{{asset('uploads/cms/easypaisa.png')}}" width="30" height="30" alt=""> Easypaisa</label>
                                        <input type="text" class="form__input" readonly value="{{$data->account_title ?? ''}}">
                                        </div> 
                                    </div>

                                    <div class="col-12 mt-2">
                                        <div class="form-group">
                                        <label class="form-label text-white"  for="">Account Number</label>
                                        <input type="text" class="form__input" readonly value="{{$data->account_number ?? ''}}">
                                        </div> 
                                    </div>
                                    @endif

                                    @if($data->account_type == 'paypal')
                                    <div class="col-12 mt-2">
                                        <div class="form-group">
                                        <label class="form-label text-white"  for=""><img src="{{asset('uploads/cms/paypal.png')}}" width="30" height="30" alt=""> Paypal</label>
                                        <input type="text" class="form__input" readonly value="{{$data->account_number ?? ''}}">
                                        </div> 
                                    </div>
                                    @endif
                                    @if($data->account_type == 'usdt')
                                    <div class="col-12 mt-2">
                                        <div class="form-group">
                                        <label class="form-label text-white"  for=""><img src="{{asset('uploads/cms/usdt.png')}}" width="30" height="30" alt=""> USDT</label>
                                        <input type="text" class="form__input" readonly value="{{$data->account_number ?? ''}}">
                                        </div> 
                                    </div>
                                    
                                    @endif
                                    @if($data->account_type == 'bank')
                                    <div class="col-12 mt-2">
                                        <div class="form-group">
                                        <label class="form-label text-white"  for=""><img src="{{asset('uploads/cms/banks.png')}}" width="30" height="30" alt=""> {{ str_replace('_', ' ', $data->bank_name) }}</label>
                                        <input type="text" class="form__input" readonly value="{{$data->account_title ?? ''}}">
                                        </div> 
                                    </div>

                                    <div class="col-12 mt-2">
                                        <div class="form-group">
                                        <label class="form-label text-white"  for="">Account Number</label>
                                        <input type="text" class="form__input" readonly value="{{$data->account_number ?? ''}}">
                                        </div> 
                                    </div>
                                    @endif
                                    @endforeach
                                </div>

                            </div>
                          

                        </div>
                    </div>

                </div>
                  <!--  col-2  -->
                <div class="col-md-8 mt-4">
                    <div class="card">
                        <div class="card-body">
                            <ul class="nav nav-underline fs-9" id="myTab" role="tablist">
                                <li class="nav-item"><a class="nav-link active custom-btn" id="tabsetting" data-bs-toggle="tab" href="#tab-setting" role="tab" aria-controls="tab-home" aria-selected="true">General Setting</a></li>
                                <li class="nav-item"><a class="nav-link custom-btn" id="tabwallet" data-bs-toggle="tab" href="#tab-wallet" role="tab" aria-controls="tab-profile" aria-selected="false">Account</a></li>
                                <li class="nav-item"><a class="nav-link  custom-btn" id="contact-tab" data-bs-toggle="tab" href="#tab-password" role="tab" aria-controls="tab-contact" aria-selected="false">Change Password</a></li>
                                </ul>
                                <div class="tab-content mt-3" id="myTabContent">
                                <!-- general setting tab  -->
                                <div class="tab-pane fade show active" id="tab-setting" role="tabpanel" aria-labelledby="home-tab">
                                    <form action="" class="mt-4">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                <label class="form-label text-white"  for="">Name</label>
                                                <input type="text" class="form__input" name="name" value="{{Auth::user()->name ?? ''}}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                <label class="form-label text-white"  for="">Username</label>
                                                <input type="text" class="form__input" readonly name="username" value="{{Auth::user()->username ?? ''}}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                <label class="form-label text-white" for="">Email</label>
                                                <input type="email" class="form__input" readonly name="email" value="{{Auth::user()->email ?? ''}}">
                                                </div>
                                            </div>
                                        </div>
                                         <div class="mb-2 mt-3">
                                            <button class="btn btn-primary" type="submit">Update</button>
                                         </div>
                                    </form>
                                </div>
                                <!-- end -->
                                 <!-- Wallet Tab -->
                                <div class="tab-pane fade" id="tab-wallet" role="tabpanel" aria-labelledby="profile-tab">
                                <p>To facilitate secure and efficient withdrawals, please ensure that you have added a valid payment method to your profile. We currently support the following payment methods:</p>
                                <ul>
                                    <li>JazzCash</li>
                                    <li>Easypaisa</li>
                                    <li>Paypal</li>
                                    <li>USDT Wallet</li>
                                    <li>Bank Transfer</li>
                                </ul>
                                <p class="fw-bold text-danger">Please note that only one payment method can be added to your profile. This will enable us to process your withdrawals accurately and promptly.</p>
                                <form action="{{route('user.account.update')}}" method="post">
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
                                            <label class="form-label text-white"  for="">Select Bank</label>
                                            <select  id="bank" name="bank_name" class="form__select text-white bg-dark" >
                                            <option value="" selected disabled="">Select ...</option>
                                            <option value="Habib_Bank_Limited">Habib Bank Limited</option>
                                            <option value="National_Bank_of_Pakistan">National Bank of Pakistan</option>
                                            <option value="United_Bank_Limited">United Bank Limited</option>
                                            <option value="Bank_AL_Habib">Bank AL Habib</option>
                                            <option value="Muslim_Commercial_Bank">Muslim Commercial Bank</option>
                                            <option value="Allied_Bank_Limited">Allied Bank Limited</option>
                                            <option value="Meezan_Bank_Limited">Meezan Bank Limited</option>
                                            <option value="Dubai_Islamic_Bank Pakistan Limited">Dubai Islamic Bank Pakistan Limited</option>
                                            <option value="Bank_Alfalah_Limited">Bank Alfalah Limited</option>
                                            <option value="The_Bank_of_Punjab">The Bank of Punjab</option>
                                            <option value="Sindh_Bank_Limited">Sindh Bank Limited</option>
                                            <option value="Bank_of_Khyber">Bank of Khyber</option>
                                            <option value="Zarai_Taraqiati_Bank_Limited">Zarai Taraqiati Bank Limited</option>

                                            </select>
                                            <x-input-error :messages="$errors->get('bank_name')" class="mt-2 text-danger" />
                                        </div>  
                                        <div class="form-group">
                                            <label class="form-label text-white"  for="">Account Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form__input accTitle" name="account_title" value=""  placeholder="Enter Account Name">
                                            <x-input-error :messages="$errors->get('account_title')" class="mt-2 text-danger" />
                                            <small class="text-danger">Note! To ensure a seamless transaction process, please enter your account name (e.g. Ali Raza) instead of the payment method (e.g. Easypaisa, JazzCash). This will enable us to accurately process your payment and update your account accordingly.
                                            </small>
                                        </div>  
                                        <div class="form-group">
                                            <label class="form-label text-white"  for="">Account Number</label>
                                            <input type="text" id="account1" class="form__input" name="account_number" value=""  placeholder="Enter Valid Account Number">
                                            <x-input-error :messages="$errors->get('account_number')" class="mt-2 text-danger" />
                                        </div>  
                                        </div>

                                        

                                        <div class="paypal" style="display:none;">
                                        <div class="form-group">
                                            <label class="form-label text-white"  for="">Paypal Email Address OR Username</label>
                                            <input type="text" id="account2" class="form__input" name="account_number" value=""  placeholder="Enter paypal account email or username">
                                            <x-input-error :messages="$errors->get('account_number')" class="mt-2 text-danger" />
                                        </div>  
                                        </div>

                                        <div class="usdt" style="display:none;">
                                        <div class="form-group">
                                            <label class="form-label text-white"  for="">USDT (TRC20) Wallet Address</label>
                                            <input type="text" id="account3" class="form__input" name="account_number" value=""  placeholder="Enter USDT Wallet Address">
                                            <x-input-error :messages="$errors->get('account_number')" class="mt-2 text-danger" />
                                        </div>  
                                        </div>

                                        <div class="form-group mt-3">

                                            <button type="submit" class="btn btn-success">Submit</button>
                                        </div>
                                    </form>                 
                                </div>
                                <!-- end -->
                                 <!-- Password tab -->
                                <div class="tab-pane fade" id="tab-password" role="tabpanel" aria-labelledby="contact-tab">
                                <form action="{{route('user.change.password')}}" method="post" class="mt-4">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6 mt-2">
                                            <div class="form-group">
                                            <label class="form-label text-white"  for="">Old Password</label>
                                            <input type="password" class="form__input" name="old_password" value="" placeholder="Enter old password">
                                            <x-input-error :messages="$errors->get('old_password')" class="mt-2 text-danger" />

                                            </div>
                                        </div>
                                        <div class="col-md-6 mt-2">
                                            <div class="form-group">
                                            <label class="form-label text-white"  for="">New Password</label>
                                            <input type="password" class="form__input"  name="password" placeholder="Enter New Password">
                                            <x-input-error :messages="$errors->get('password')" class="mt-2 text-danger" />

                                            </div>
                                        </div>
                                            <div class="col-md-6 mt-2">
                                                <div class="form-group">
                                                <label class="form-label text-white" for="">Password Confirm</label>
                                                <input type="password" class="form__input"  name="password_confirmation" placeholder="Enter Confirm Password" >
                                                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-danger" />

                                                </div>
                                                </div>
                                            </div>
                                            <div class="form-group mt-2">
                                                    <button type="submit" class="btn btn-primary">Update</button>
                                                </div>
                                        </form>
                                </div>
                                <!-- end -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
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
<script>
   $('#account-upload').on('change', function() { $('#upload-avatar').submit(); });
</script>
@endsection