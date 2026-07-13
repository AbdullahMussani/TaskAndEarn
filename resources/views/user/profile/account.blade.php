@extends('layouts.user')
@section('title', 'Account Wallet')
@section('content')

    <div class="col-lg-10 col-md-9 px-4 py-4">

        <div class="set-panel" id="paneWallet">

                    <div class="set-title mb-2">Wallet</div>
                    <p class="text-white-50 mb-1">
                        To facilitate secure and efficient withdrawals, please ensure that you
                        have added a valid payment method to your profile.
                    </p>
                    <p class="text-white-50 mb-4">
                        <strong>Note:</strong> You can add multiple payment methods (JazzCash, Easypaisa, Bank, etc.).
                    </p>

                    {{-- Duplicate Account Alert --}}

                    @if (session('error'))
                        <div class="alert alert-danger mt-3">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if (session('message'))
                        <div class="alert alert-success mt-3">
                            {{ session('message') }}
                        </div>
                    @endif

                    {{-- ✅ Active Accounts --}}
                    <div class="card bg-dark p-3 mb-4">
                        <h6 class="text-success">Active Accounts</h6>
                        <div class="row">
                            @forelse($accounts as $data)
                                <div class="col-md-6 mt-2">
                                    <div class="p-3 rounded border border-success">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong class="text-success">
                                                    {{ ucfirst($data->account_type ?? '') }}
                                                </strong>
                                                @if ($data->account_type == 'bank')
                                                    <small class="text-success">
                                                        ({{ $data->bank_name ?? 'n/a' }})
                                                    </small>
                                                @endif
                                                <p class="mb-0 small text-white">
                                                    Title: {{ ucfirst($data->account_title ?? 'N/A') }}
                                                </p>
                                                <p class="mb-0 small text-white">
                                                    Number: {{ $data->account_number ?? '' }}
                                                </p>
                                            </div>
                                            <a href="{{ route('user.account.edit', Crypt::encryptString($data->id . '|' . auth()->id())) }}"
                                                class="">
                                                <i class="btn-warning bi bi-pencil-square"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-white">No active accounts yet.</p>
                            @endforelse
                        </div>
                    </div>

                    {{-- ✅ SINGLE FORM - NO NESTED FORM --}}
                    <form action="{{ route('user.account.store') }}" method="POST">
                        @csrf

                        <input type="hidden" name="account_type" id="account_type">

                        {{-- Wallet Grid --}}
                        <div class="row g-3 wallet-grid">

                            <div class="col-12 col-md-4">
                                <div class="wcard text-center p-3" onclick="selectWallet('easypaisa')">
                                    <img src="{{ asset('front/images/easypaisa.png') }}" class="wlogo mb-2">
                                    <h6 class="text-white">Easypaisa</h6>
                                    <button type="button" class="btn wallet-btn">Connect Wallet</button>
                                </div>
                            </div>

                            <div class="col-12 col-md-4">
                                <div class="wcard text-center p-3" onclick="selectWallet('jazzcash')">
                                    <img src="{{ asset('front/images/jazzcash.png') }}" class="wlogo mb-2">
                                    <h6 class="text-white">JazzCash</h6>
                                    <button type="button" class="btn wallet-btn">Connect Wallet</button>
                                </div>
                            </div>

                            <div class="col-12 col-md-4">
                                <div class="wcard text-center p-3" onclick="selectWallet('paypal')">
                                    <img src="{{ asset('front/images/paypal.png') }}" class="wlogo mb-2">
                                    <h6 class="text-white">Paypal</h6>
                                    <button type="button" class="btn wallet-btn">Connect Wallet</button>
                                </div>
                            </div>

                            <div class="col-12 col-md-4">
                                <div class="wcard text-center p-3" onclick="selectWallet('bank')">
                                    <img src="{{ asset('front/images/bank.png') }}" class="wlogo mb-2">
                                    <h6 class="text-white">Bank Transfer</h6>
                                    <button type="button" class="btn wallet-btn">Connect Wallet</button>
                                </div>
                            </div>

                            <div class="col-12 col-md-4">
                                <div class="wcard text-center p-3" onclick="selectWallet('usdt')">
                                    <img src="{{ asset('front/images/usdt.png') }}" class="wlogo mb-2">
                                    <h6 class="text-white">USDT</h6>
                                    <button type="button" class="btn wallet-btn">Connect Wallet</button>
                                </div>
                            </div>

                        </div>

                        {{-- ✅ FORM FIELDS - NO NESTED FORM TAG HERE --}}
                        <div class="card bg-dark p-3 mt-4" id="walletForm" style="display:none;">

                            {{-- BANK FIELDS --}}
                            <div class="bankField mb-2" style="display:none;">
                                <label class="set-label text-white">Select Bank</label>
                                <select name="bank_name" class="form-select">
                                    <option disabled selected>Select ...</option>
                                    @foreach ($banks as $b)
                                        <option value="{{ $b->bank }}">{{ $b->bank_name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="bankField mb-2" style="display:none;">
                                <label class="set-label text-white">Account Title</label>
                                <input type="text" name="bank_title" class="form-control">
                            </div>

                            <div class="bankField mb-2" style="display:none;">
                                <label class="set-label text-white">Account Number</label>
                                <input type="text" name="bank_number" class="form-control">
                            </div>

                            {{-- EASYPAISA / JAZZCASH --}}
                            <div class="jazzField mb-2" style="display:none;">
                                <label class="set-label text-white">Account Title</label>
                                <input type="text" name="jazz_title" class="form-control">
                            </div>

                            <div class="jazzField mb-2" style="display:none;">
                                <label class="set-label text-white">Account Number</label>
                                <input type="text" name="jazz_number" class="form-control">
                            </div>

                            {{-- PAYPAL --}}
                            <div class="paypalField mb-2" style="display:none;">
                                <label class="set-label text-white">Paypal Email / Username</label>
                                <input type="text" name="paypal_account" class="form-control">
                            </div>

                            {{-- USDT --}}
                            <div class="usdtField mb-2" style="display:none;">
                                <label class="set-label text-white">USDT (TRC20) Wallet Address</label>
                                <input type="text" name="usdt_account" class="form-control">
                            </div>

                            <button type="submit" class="btn btn-success mt-3">Save Account</button>
                        </div>


                    </form>
                    {{-- ✅ FORM ENDS HERE --}}

                </div>
            </div>
        </div>
    </div>

@endsection

@section('js')
    <script>
        function selectWallet(type) {
            const formCard = document.getElementById('walletForm');
            const accountTypeInput = document.getElementById('account_type');

            // Show form
            formCard.style.display = 'block';

            // Set selected account type
            accountTypeInput.value = type;

            // Hide all field groups
            document.querySelectorAll('.bankField, .jazzField, .paypalField, .usdtField')
                .forEach(el => el.style.display = 'none');

            // Show only relevant fields
            if (type === 'bank') {
                document.querySelectorAll('.bankField').forEach(el => el.style.display = 'block');
            }

            if (type === 'jazzcash' || type === 'easypaisa') {
                document.querySelectorAll('.jazzField').forEach(el => el.style.display = 'block');
            }

            if (type === 'paypal') {
                document.querySelectorAll('.paypalField').forEach(el => el.style.display = 'block');
            }

            if (type === 'usdt') {
                document.querySelectorAll('.usdtField').forEach(el => el.style.display = 'block');
            }
        }
    </script>
@endsection
