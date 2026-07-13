@extends('layouts.user')
@section('title', 'Edit Account')
@section('content')
    <div class="col-lg-10 col-md-9 px-4 py-4">
        <div class="tf-container">

            <!-- Header -->
            <div class="section-title d-flex justify-content-between align-items-center mt-16 mb-4">
                <a href="javascript:void(0);" class="icon back-btn text-gold">
                    <i class="bi bi-arrow-left-circle fs-4"></i>
                </a>
                <h3 class="fw-bold text-white">Edit Account</h3>
            </div>

            <!-- Panel -->
            <div class="te-panel bg-[#0f0f0f] rounded-xl shadow-[0_0_25px_rgba(253,187,45,0.08)] p-4">
                <div class="card-body">
                    <h4 class="text-gold mb-4">Change {{ $account->account_type }} Detail</h4>

                    <form action="{{ route('user.account.update') }}" method="post" id="change-account-form">
                        @csrf
                        <input type="hidden" name="old_account" value="{{ $account->id }}">

                        <!-- Account Type -->
                        <div class="form-group mt-3">
                            <label class="form-label text-light">Account Type</label>
                            <input type="text" readonly required name="account_type"
                                value="{{ $account->account_type ?? '' }}"
                                class="form-control bg-dark text-white border-0 rounded">
                        </div>

                        @if ($account->account_type == 'jazzcash' || $account->account_type == 'easypaisa' || $account->account_type == 'bank')
                            @if ($account->account_type == 'bank')
                                <div class="form-group mt-3">
                                    <label class="form-label text-light">Select Bank</label>
                                    <select id="bank" name="bank_name"
                                        class="form-select bg-dark text-white border-0 rounded">
                                        <option value="" selected disabled class="text-muted">Select ...</option>
                                        @foreach ($banks as $data)
                                            <option value="{{ $data->bank }}">{{ $data->bank_name ?? '' }}</option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('bank_name')" class="mt-2 text-danger" />
                                </div>
                            @endif

                            <!-- Account Name -->
                            <div class="form-group mt-3">
                                <label class="form-label text-light">Account Name</label>
                                <input type="text" placeholder="Enter New Account Name"
                                    value="{{ $account->account_title ?? '' }}" name="account_title" required
                                    class="form-control bg-dark text-white border-0 rounded">
                                <x-input-error :messages="$errors->get('account_title')" class="mt-2 text-danger" />
                                <p class="text-warning small mt-2">
                                    ⚠️ Please enter your <b>account name</b> (e.g. Ali Raza) instead of the payment method.
                                </p>
                            </div>

                            <!-- Account Number -->
                            <div class="form-group mt-3">
                                <label class="form-label text-light">Account Number</label>
                                <input type="number" placeholder="Enter New Account Number"
                                    value="{{ $account->account_number ?? '' }}" id="account_number" name="account_number"
                                    required class="form-control bg-dark text-white border-0 rounded">
                                <x-input-error :messages="$errors->get('account_number')" class="mt-2 text-danger" />
                            </div>
                        @elseif($account->account_type == 'paypal')
                            <div class="form-group mt-3">
                                <label class="form-label text-light">Paypal Email Address OR Username</label>
                                <input type="text" placeholder="Enter Paypal Email OR Username"
                                    value="{{ $account->account_number ?? '' }}" id="account_number" name="account_number"
                                    required class="form-control bg-dark text-white border-0 rounded">
                                <x-input-error :messages="$errors->get('account_number')" class="mt-2 text-danger" />
                            </div>
                        @endif

                        <!-- OTP Button -->
                        <div class="form-group mt-4">
                            <button type="button" id="send-otp-btn" class="btn btn-gold w-100">
                                <span class="spinner-border spinner-border-sm d-none" id="otp-spinner" role="status"
                                    aria-hidden="true"></span>
                                Send OTP Code
                            </button>
                        </div>

                        <!-- OTP Input Field -->
                        <div class="form-group mt-3" id="otp-input-group" style="display: none;">
                            <div
                                class="p-3 rounded-lg border border-[#FDBB2D]/40 bg-[#1a1a1a] shadow-[0_0_15px_rgba(253,187,45,0.25)]">
                                <label for="otp_code" class="form-label text-gold fw-bold">Enter OTP</label>
                                <input type="text" id="otp_code" name="otp_code"
                                    class="form-control bg-dark text-white border-0 rounded mt-2"
                                    placeholder="Enter the OTP" required>
                                <small class="text-muted">Check your email for the verification code</small>
                            </div>
                        </div>

                        <!-- Submit -->
                        <div class="form-group mt-4">
                            <button class="btn btn-gold w-100" type="submit">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('css')
    <style>
        .btn-gold {
            background: linear-gradient(90deg, #017dc7, #1896df);
            color: black !important;
            font-weight: bold;
            border: none;
            border-radius: 6px;
            transition: 0.3s;
        }

        .btn-gold:hover {
            box-shadow: 0 0 12px rgba(45, 204, 253, 0.6);
            transform: translateY(-2px);
        }

        .form-control,
        .form-select {
            background-color: #1a1a1a !important;
            color: #fff !important;
            border: 1px solid rgba(45, 204, 253, 0.6) !important;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #017dc7 !important;
            box-shadow: 0 0 6px rgba(45, 204, 253, 0.6) !important;
        }

        .text-gold {
            color: #017dc7 !important;
        }
    </style>
@endsection
