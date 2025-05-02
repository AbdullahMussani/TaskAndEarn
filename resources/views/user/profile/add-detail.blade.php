@extends('layouts.user')

@section('title', 'Profile')

@section('css')
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.min.css" />
<style>
/* Container & Form Layout */
.container {
    max-width: 800px;
    padding: 2rem;
}

/* Input Styles */
.form-input {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 1rem;
    transition: border-color 0.2s;
}

.form-input:focus {
    border-color: #4CAF50;
    outline: none;
}

.form-group {
    margin-bottom: 1.5rem;
}

button {
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    font-size: 1rem;
    cursor: pointer;
}

button:hover {
    opacity: 0.9;
}

.btn-next {
    background-color: #4CAF50;
    color: white;
}

.btn-prev {
    background-color: #f44336;
    color: white;
}

.btn-submit {
    background-color: #2196F3;
    color: white;
}

/* Custom Progress Bar */
.custom-progressbar {
    position: relative;
    display: flex;
    justify-content: space-between;
    align-items: center;
    counter-reset: step;
    margin-bottom: 2rem;
}

.custom-progressbar::before {
    content: '';
    position: absolute;
    top: 25px;
    left: 12%;
    width: 76%;
    height: 4px;
    background-color: #ccc;
    z-index: 0;
}

.step-item {
    position: relative;
    text-align: center;
    width: 25%;
    z-index: 1;
}

.step-item .icon-circle {
    background-color: #ccc;
    width: 50px;
    height: 50px;
    margin: 0 auto 10px;
    border-radius: 50%;
    line-height: 50px;
    color: white;
    font-size: 1.2rem;
    z-index: 2;
}

.step-item.active .icon-circle {
    background-color: #f2c400;
}

.step-item.completed .icon-circle {
    background-color: #4CAF50;
}

.step-labels {
    font-weight: bold;
    color: #122012;
}

.ur-label {
    font-family: 'Noto Nastaliq Urdu', serif;
    font-size: 0.9rem;
    margin-top: 4px;
}

/* Steps */
.step-content {
    display: none;
}

.step-content.active {
    display: block;
}

/* Responsive Design */
@media (max-width: 768px) {
    .custom-progressbar {
        flex-direction: column;
        gap: 1rem;
    }

    .custom-progressbar::before {
        display: none;
    }

    .step-item {
        width: 100%;
    }
}
</style>
@endsection

@section('content')
<div class="main-section">
    <div class="tf-container">
        <div class="section-title d-flex justify-content-between align-items-center mt-16">
            <a href="javascript:void(0);" class="icon back-btn"><i class="icon-back"></i></a>
            <h3>Profile</h3>
        </div>
        @php
        $step = session('step', 1);
        $data = $data ?? [];
        @endphp
        @if (count($errors) > 0)
        <div class="alert alert-danger ">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
         @endif
        <div class="container mx-auto mt-10">
            <div class="max-w-4xl mx-auto p-5 border rounded shadow-lg">
             

                <!-- Progress Bar -->
                <div class="progressbar-wrapper">
                    <ul class="custom-progressbar">
                        <li class="step-item active">
                            <div class="icon-circle"><i class="fas fa-user"></i></div>
                            <div class="step-labels">
                                <span>Personal Details</span>
                            </div>
                        </li>
                        <li class="step-item">
                            <div class="icon-circle"><i class="fas fa-briefcase"></i></div>
                            <div class="step-labels">
                                <span>KYC Detail</span>
                            
                            </div>
                        </li>
    
                       
                    </ul>
                </div>

                <!-- Form -->
            
                <form id="back-form" action="{{ route('user.profile.store.step', $step) }}" method="POST"  enctype="multipart/form-data">
                @csrf
                <div id="multi-step-form">
                    <!-- Step 1 -->
                   
                    @if($step == 1)
                    <div class="step-content step-1 active">
                        <div class="grid grid-cols-2 gap-6">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                    <label>Name</label>
                                    <input type="text" placeholder="Enter Name" value="{{old('name',Auth::user()->name ?? '')}}"  class="form-control" name="name" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" name="email" readonly value="{{Auth::user()->email ?? ''}}" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                    <label>Username</label>
                                    <input type="text" name="username" readonly value="{{Auth::user()->username ?? ''}}" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone" class="">Phone Number <span class="text-danger">*</span></label>
                                    <fieldset class="input-icon w-100">
                                        <span class="icon icon-phone"></span>
                                        <input type="tel" class="form-control  w-100" id="phone" name="phone_number" value="{{ old('phone_number', $data['phone_number'] ?? '') }}" required >
                                        <input type="hidden" name="dial_code" id="dial_code">
                                        <input type="hidden" name="country_name" id="country_name">
                                        <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                                    </fieldset>
                                </div>
                            </div>
                           
                        </div>
                        
                        
                    </div>
                    @elseif($step === 2)
                    <!-- Step 2 -->
          
                    <div class="row">
                        <div class="col-md-6 mt-16">
                                <div class="form-group">
                                <label class="form-label " for="">Full Name <span class="text-danger">(As per Identity)</span></label>
                                <input type="text" class="form-control" name="full_name" value="{{ old('full_name', $data['full_name'] ?? '') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6 mt-16">
                                <div class="form-group">
                                <label class="form-label " for="">Whatsapp Number <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="whatsapp" value="{{ old('whatsapp', $data['whatsapp'] ?? '') }}" required>
                                </div>
                            </div>

                            <div class="col-md-6 mt-16">
                                <div class="form-group">
                                <label class="form-label" for="">Identity Type <span class="text-danger">*</span></label>
                                <select name="identity_type" class="form-select" required id="">
                                    <option value="identity_card">Identity Card</option>
                                    <option value="passport">Passport</option>
                                    <option value="driving_license">Driving License</option>
                                </select>
                                </div>
                            </div>
                            <div class="col-md-6 mt-16">
                                <div class="form-group">
                                <label class="form-label " for="">Identity Number <span class="text-danger">*</span></label>
                                <input type="number" class="form-control"  name="identity_number" value="{{ old('identity_number', $data['identity_number'] ?? '') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6 mt-16">
                                <div class="form-group">
                                <label class="form-label " for="">Identity Picture (Front Side) <span class="text-danger">*</span></label>
                                <input type="file" class="form-control"  name="identity_front_side" value="" required accept="image/jpeg,image/png,image/jpg">
                                </div>
                            </div>
                            <div class="col-md-6 mt-16">
                                <div class="form-group">
                                <label class="form-label " for="">Identity Picture (Back Side) <span class="text-danger">*</span></label>
                                <input type="file" class="form-control"  name="identity_back_side" value="" required accept="image/jpeg,image/png,image/jpg">
                                </div>
                            </div>
                            <div class="col-md-6 mt-16">
                                <div class="form-group">
                                <label class="form-label" for="">Country <span class="text-danger">*</span></label>
                                <select name="country" class="form-select" id="" required>
                                    <option hidden value="Pakistan">Pakistan</option>
                                    @foreach($countries as $data)
                                    <option value="{{$data->name}}">{{$data->name}}</option>
                                    @endforeach
                                </select>
                                </div>
                            </div>
                            <div class="col-md-6 mt-16">
                                <div class="form-group">
                                <label class="form-label " for="">City <span class="text-danger">*</span></label>
                                <input type="text" class="form-control"  name="city" value="{{ old('city', $data->city ?? '') }}" required>
                                </div>
                            </div>
                        </div>
                    
                    @endif

                    <div class="mt-3">
                    @if($step > 1)
                        <a type="button" class="btn btn-danger" href="{{ route('user.profile.detail') }}" onclick="event.preventDefault(); document.getElementById('back-form').submit();">Back</a>
                    @endif

                    <button class="btn btn-success" type="submit">
                        {{ $step < 2 ? 'Next' : 'Submit' }}
                    </button>
                </div>
                </form>
                @if($step > 1)
                    <form id="back-form" action="{{ route('user.profile.store.step', $step - 2) }}" method="POST" style="display:none;">
                        @csrf
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')

<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
<script>
    const phoneInput = document.querySelector("#phone");
    const iti = window.intlTelInput(phoneInput, {
        initialCountry: "pk",
        geoIpLookup: function(callback) {
            fetch("https://ipinfo.io?token=demo", { headers: { 'Accept': 'application/json' } })
                .then(resp => resp.json())
                .then(data => callback(data.country))
                .catch(() => callback("us"));
        },
        utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
    });

    function updateCountryData() {
        const countryData = iti.getSelectedCountryData();
        const countryName = countryData.name.split(' (')[0]; // Strips local language
        document.getElementById("dial_code").value = countryData.dialCode;
        document.getElementById("country_name").value = countryName;
    }

    phoneInput.addEventListener("countrychange", updateCountryData);
    window.addEventListener("load", updateCountryData);
</script>



@endsection
