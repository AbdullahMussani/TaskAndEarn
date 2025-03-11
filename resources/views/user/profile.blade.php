@extends('layouts.user')
@section('title','Profile')
@section('content')
<div class="main-section">
    <div class="tf-container">
      <div class="section-title d-flex justify-content-between align-items-center mt-16">
      <a href="javascript:void(0);" class="icon back-btn"><i class="icon-back"></i></a>  
      <h3>Profile</h3>
      </div>
      <div class="box-profile">
            <div class="avatar avt-100">
                <img src="https://taskandearn.sfo3.digitaloceanspaces.com/{{Auth::user()->avatar}}" alt="img">

             
                <form id="profile-picture-form" action="{{route('user.avatar.update')}}" method="post" enctype="multipart/form-data" >
                @csrf
                <span class="icon" id="upload-pic">
                    <svg id="update-profile-picture-icon" xmlns="http://www.w3.org/2000/svg" width="13" height="10" viewBox="0 0 13 10" fill="none">
                        <path d="M11.0525 1.66371H9.27168V1.48075C9.27168 0.663377 8.6083 0 7.79093 0H4.95875C4.14104 0 3.47799 0.663377 3.47799 1.48075V1.66371H1.69682C0.879112 1.66371 0.216064 2.32675 0.216064 3.14446V8.51926C0.216064 9.33663 0.879112 10 1.69682 10H11.0532C11.8709 10 12.5339 9.33663 12.5339 8.51926V3.14446C12.5333 2.32642 11.8702 1.66371 11.0525 1.66371ZM6.37434 8.46397C4.83173 8.46397 3.57737 7.20961 3.57737 5.667C3.57737 4.12471 4.83173 2.87002 6.37434 2.87002C7.91696 2.87002 9.17132 4.12439 9.17132 5.667C9.17132 7.20961 7.91663 8.46397 6.37434 8.46397ZM7.8551 5.667C7.8551 6.48273 7.1904 7.14775 6.37434 7.14775C5.55829 7.14775 4.89359 6.48273 4.89359 5.667C4.89359 4.85094 5.55829 4.18625 6.37434 4.18625C7.1904 4.18625 7.8551 4.85094 7.8551 5.667Z" fill="white"/>
                    </svg>
                    <input  type="file" name="avatar" style="display: none;" id="profile-picture-input" hidden accept="image/*" />
                </span>
                </form>
            </div>          
               
            <div class="content text-center">
                <h5>{{Auth::user()->name}}</h5>
                <p class="mt-4 body-4 text-black-4">{{Auth::user()->username}}</p>
                <p class="mt-4 body-4 text-black-4">{{Auth::user()->email}}</p>
            </div>
        </div>
        <ul class="mt-32">
        <li class="list-view-item style-1 line-bt" data-bs-toggle="offcanvas" data-bs-target="#privacyPolicy" aria-controls="offcanvasRight">
                    <a href="{{route('privacy')}}" target="_blank" class="gap-20">
                            <div class="box-icon w-36 bg-grey-2 radius-12">
                                <i class="icon-view fs-20"></i>    
                            </div>
                            <div class="font-title-btn text-black-2 title">
                                Privacy Policy
                            </div>
                            <div class="box-icon w-20">
                                <i class="icon-arr-r fs-12"></i>
                            </div> 
                    </a>
                </li>
        <li class="list-view-item style-1" data-bs-toggle="modal" data-bs-target="#logout">
        <form method="POST" action="{{ route('logout') }}">
        @csrf               
               <a onclick="event.preventDefault(); this.closest('form').submit();" href="{{ route('logout') }}" class="gap-20">
                            <div class="box-icon w-36 bg-grey-2 radius-12">
                                <i class="icon-log-out text-danger fs-20"></i>   
                            </div>
                            <div class="font-title-btn text-black-2 title text-danger">
                                Log out
                            </div>
                            <div class="box-icon w-20">
                                <i class="icon-arr-r fs-12"></i>
                            </div> 
                    </a>
                    </form>
                </li>
            </ul>

        <div class="mt-32">
                <div class="section-title d-flex justify-content-between align-items-center">
                    <h3>Active Accounts</h3>
                </div>
                <div class="row">
                @foreach($accounts as $data)
                    <div class="col-md-6">
                    <div class="mt-16 box-task style-3">
                        <div class="top">
                            <div class="d-flex justify-content-between">
                                <div class="title-task h8 fw-bold text-black-2 type-1">{{ucfirst($data->account_type ?? '')}}</div>
                               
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



            <div class="card mt-16">
            <h3>Edit Profile</h3>
            <div class="card-body">
                <ul class="nav nav-underline fs-9" id="myTab" role="tablist">
                    <li class="nav-item"><a class="nav-link active custom-btn" id="tabsetting" data-bs-toggle="tab" href="#tab-setting" role="tab" aria-controls="tab-home" aria-selected="true">General Setting</a></li>
                    <li class="nav-item"><a class="nav-link custom-btn" id="tabwallet" data-bs-toggle="tab" href="#tab-wallet" role="tab" aria-controls="tab-profile" aria-selected="false">Account</a></li>
                    <li class="nav-item"><a class="nav-link  custom-btn" id="contact-tab" data-bs-toggle="tab" href="#tab-password" role="tab" aria-controls="tab-contact" aria-selected="false">Change Password</a></li>
                    <!-- <li class="nav-item"><a class="nav-link  custom-btn" id="contact-tab" data-bs-toggle="tab" href="#tab-kyc" role="tab" aria-controls="tab-contact" aria-selected="false">KYC</a></li> -->

                    </ul>
                    <div class="tab-content mt-3" id="myTabContent">
                    <!-- general setting tab  -->
                    <div class="tab-pane fade show active" id="tab-setting" role="tabpanel" aria-labelledby="home-tab">
                        <form action="" class="mt-4">
                            <div class="row">
                                <div class="col-md-6 mt-16">
                                    <div class="form-group">
                                    <label class="form-label"  for="">Name</label>
                                    <input type="text" class="form-control" name="name" value="{{Auth::user()->name ?? ''}}">
                                    </div>
                                </div>
                                <div class="col-md-6 mt-16">
                                    <div class="form-group">
                                    <label class="form-label"  for="">Username</label>
                                    <input type="text" class="form-control" readonly name="username" value="{{Auth::user()->username ?? ''}}">
                                    </div>
                                </div>
                                <div class="col-md-6 mt-16">
                                    <div class="form-group">
                                    <label class="form-label " for="">Email</label>
                                    <input type="email" class="form-control" readonly name="email" value="{{Auth::user()->email ?? ''}}">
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
                                <label class="form-label"  for="">Select Bank</label>
                                <select  id="bank" name="bank_name" class="form-select " >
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
                    <!-- end -->
                        <!-- Password tab -->
                    <div class="tab-pane fade" id="tab-password" role="tabpanel" aria-labelledby="contact-tab">
                    <form action="{{route('user.change.password')}}" method="post" class="mt-4">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mt-2">
                                <div class="form-group">
                                <label class="form-label "  for="">Old Password</label>
                                <input type="password" class="form-control" name="old_password" value="" placeholder="Enter old password">
                                <x-input-error :messages="$errors->get('old_password')" class="mt-2 text-danger" />

                                </div>
                            </div>
                            <div class="col-md-6 mt-2">
                                <div class="form-group">
                                <label class="form-label"  for="">New Password</label>
                                <input type="password" class="form-control"  name="password" placeholder="Enter New Password">
                                <x-input-error :messages="$errors->get('password')" class="mt-2 text-danger" />

                                </div>
                            </div>
                                <div class="col-md-6 mt-2">
                                    <div class="form-group">
                                    <label class="form-label " for="">Password Confirm</label>
                                    <input type="password" class="form-control"  name="password_confirmation" placeholder="Enter Confirm Password" >
                                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-danger" />

                                    </div>
                                    </div>
                                </div>
                                <div class="form-group mt-16">
                                        <button type="submit" class="btn btn-primary">Update</button>
                                    </div>
                            </form>
                    </div>
                    <div class="tab-pane fade show " id="tab-kyc" role="tabpanel" aria-labelledby="home-tab">
                     <h4>KYC Detail</h4>  
                     <form action="" class="mt-4">
                            <div class="row">
                               
                                <div class="col-md-6 mt-16">
                                    <div class="form-group">
                                    <label class="form-label " for="">Phone Number</label>
                                    <input type="number" class="form-control" name="phone_number" value="{{Auth::user()->phone_number ?? ''}}" required>
                                    </div>
                                </div>

                                <div class="col-md-6 mt-16">
                                    <div class="form-group">
                                    <label class="form-label" for="">Identity Type</label>
                                    <select name="identity_type" class="form-select" required id="">
                                        <option value="identity_card">Identity Card</option>
                                        <option value="passport">Passport</option>
                                        <option value="driving_license">Driving License</option>
                                    </select>
                                    </div>
                                </div>
                                <div class="col-md-6 mt-16">
                                    <div class="form-group">
                                    <label class="form-label " for="">Identity Number</label>
                                    <input type="number" class="form-control"  name="identity_type" value="{{Auth::user()->identity_type ?? ''}}" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mt-16">
                                    <div class="form-group">
                                    <label class="form-label " for="">Identity Picture (Front Side)</label>
                                    <input type="file" class="form-control"  name="identity_front_side" value="" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mt-16">
                                    <div class="form-group">
                                    <label class="form-label " for="">Identity Picture (Back Side)</label>
                                    <input type="file" class="form-control"  name="identity_back_side" value="" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mt-16">
                                    <div class="form-group">
                                    <label class="form-label" for="">Country</label>
                                    <select name="identity_type" class="form-select" id="" required>
                                        @foreach($countries as $data)
                                        <option value="{{$data->name}}">{{$data->name}}</option>
                                        @endforeach
                                    </select>
                                    </div>
                                </div>
                                <div class="col-md-6 mt-16">
                                    <div class="form-group">
                                    <label class="form-label " for="">City</label>
                                    <input type="text" class="form-control"  name="city" value="" required>
                                    </div>
                                </div>
                            </div>
                                <div class="mb-2 mt-3">
                                <button class="btn btn-primary" type="submit">Update</button>
                                </div>
                        </form>
                    </div>
                    <!-- end -->
                </div>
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
<script>
$('#update-profile-picture-icon').on('click', function() {
  $('#profile-picture-input').click();
});

$('#profile-picture-input').on('change', function() {
  $('#profile-picture-form').submit();
});
</script>

@endsection