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
                @if(isset($userkyc))
                <span class="badge bg-success mt-16">Kyc Status: {{$userkyc->status ?? ''}}</span>
                @endif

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
                                <div class="title-task h8 fw-bold text-black-2 type-1">{{ucfirst($data->account_type ?? '')}} <small class="text-success">({{ str_replace('_', ' ', $data->bank_name  ?? 'n/a') }})</small></div>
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
            <h3>Edit Profile</h3>
            <div class="card-body">
                <ul class="nav nav-underline fs-9" id="myTab" role="tablist">
                    <li class="nav-item"><a class="nav-link active custom-btn" id="tabsetting" data-bs-toggle="tab" href="#tab-setting" role="tab" aria-controls="tab-home" aria-selected="true">General Setting</a></li>
                    <li class="nav-item"><a class="nav-link custom-btn" id="tabwallet" data-bs-toggle="tab" href="#tab-wallet" role="tab" aria-controls="tab-profile" aria-selected="false">Account</a></li>
                    <li class="nav-item"><a class="nav-link  custom-btn" id="contact-tab" data-bs-toggle="tab" href="#tab-password" role="tab" aria-controls="tab-contact" aria-selected="false">Change Password</a></li>
                    @can('user_browse_kyc')
                    <li class="nav-item"><a class="nav-link  custom-btn" id="contact-tab" data-bs-toggle="tab" href="#tab-kyc" role="tab" aria-controls="tab-contact" aria-selected="false">KYC</a></li>
                    @endcan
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
                         @include('user.model.kyc')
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
<script>
$(document).ready(function () {
    $("#myForm").submit(function (e) {
        let isValid = true;
        let allowedExtensions = ["jpg", "jpeg", "png"];
        let maxSize = 4 * 1024 * 1024; // 3MB in bytes

        $(".error-message").remove(); // Clear previous errors

        function validateFile(input) {
            let file = input[0].files[0];
            let errorMessage = "";
            
            if (!file) {
                errorMessage = "This field is required.";
            } else {
                let fileName = file.name.toLowerCase();
                let fileSize = file.size;
                let fileExtension = fileName.split('.').pop();

                if (!allowedExtensions.includes(fileExtension)) {
                    errorMessage = "Invalid file type! Only JPG, JPEG, and PNG are allowed.";
                } else if (fileSize > maxSize) {
                    errorMessage = "File size exceeds 2MB limit.";
                }
            }

            if (errorMessage) {
                input.after(`<small class="text-danger error-message">${errorMessage}</small>`);
                return false;
            }

            return true;
        }

        if (!validateFile($("input[name='identity_front_side']"))) {
            isValid = false;
        }

        if (!validateFile($("input[name='identity_back_side']"))) {
            isValid = false;
        }

        if (!isValid) {
            e.preventDefault(); // Prevent form submission
        }
    });
});
</script>
@endsection