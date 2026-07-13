@extends('layouts.user')
@section('title', 'Upgrade Card')

@section('content')
    <div class="col-lg-10 col-md-9 px-4 py-4">

        <!-- Page Title -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="javascript:history.back();" class="btn btn-outline-light btn-sm">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h4 class="fw-bold mb-0 text-white">Upgrade to {{ $plan->title }} Card</h4>
        </div>

        <!-- Success Message -->
        @if (Session::has('message'))
            <div class="alert alert-success alert-dismissible fade show" role="alert"
                style="background: var(--surface-dark); color: var(--primary); border:1px solid var(--primary);">
                <strong>Message!</strong> {{ Session::get('message') }}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row g-4">

            <!-- Left Side: Card Image -->
            <div class="col-md-6 d-flex">
                <div class="card w-100 h-100 border-0 shadow-sm d-flex align-items-center justify-content-center"
                    style="background:var(--surface-dark); border-radius:12px;">
                    <div class="position-relative text-center" style="max-width: 300px;">
                        <img src="{{ asset($plan->img1) }}" class="img-fluid rounded transition-img"
                            style="max-height:280px; object-fit:contain;" alt="{{ $plan->title }}">
                        <img src="{{ asset($plan->img2) }}"
                            class="img-fluid rounded position-absolute top-0 start-0 transition-img hover-img"
                            style="max-height:280px; object-fit:contain;" alt="{{ $plan->title }}">
                    </div>
                </div>
            </div>

            <!-- Right Side: Form -->
            <div class="col-md-6 d-flex">
                <div class="card w-100 h-100 border-0 shadow-sm"
                    style="background:var(--surface-dark); color:var(--text); border-radius:12px;">
                    <div class="card-body d-flex flex-column justify-content-center">

                        <!-- Card Details -->
                        <ul class="list-unstyled mb-4">
                            <li class="fw-bold mb-2">
                                Title <i class="fa fa-play px-2" style="color:var(--primary)"></i>
                                <small>{{ ucfirst($plan->title ?? '') }}</small>
                            </li>
                            <li class="fw-bold mb-2">
                                Buying Amount <i class="fa fa-play px-2" style="color:var(--primary)"></i>
                                <small>${{ $plan->amount ?? '' }}</small>
                            </li>
                            <li class="fw-bold">
                                Videos Watch <i class="fa fa-play px-2" style="color:var(--primary)"></i>
                                <small>{{ $plan->watch_videos ?? '' }}</small>
                            </li>
                        </ul>

                        <!-- Upgrade Form -->
                        <form action="{{ route('user.purchase.plan', $plan->id) }}" method="post" id="formRegister">
                            @csrf

                            <!-- Payment Method -->
                            <div class="mb-3">
                                <label class="form-label text-white">Payment Method</label>
                                <select name="payment_method" class="form-select"
                                    style="background:var(--bg-dark); color:var(--text); border:1px solid var(--primary);"
                                    id="payment-method" required>
                                    <option selected disabled value="">Choose...</option>
                                    <option value="deposit">Deposit Balance</option>
                                    <option value="tpbalance">TP Balance</option>
                                </select>
                            </div>

                            <!-- Balances -->
                            <div id="depositBalance" class="p-2 mb-3 rounded"
                                style="display:none; background:rgba(63,182,244,0.1); border:1px solid var(--primary); color:var(--primary);">
                                <strong>Available Balance:</strong> {{ Auth::user()->total_deposits ?? '0' }}
                            </div>
                            <div id="reffBalance" class="p-2 mb-3 rounded"
                                style="display:none; background:rgba(63,182,244,0.1); border:1px solid var(--primary); color:var(--primary);">
                                <strong>TP Balance:</strong> {{ Auth::user()->tp_balance ?? '0' }}
                            </div>

                            <!-- Amount -->
                            <div class="mb-3">
                                <label class="form-label text-white">Payout Amount</label>
                                <input type="text" id="amount" class="form-control"
                                    style="background:var(--bg-dark); color:var(--text); border:1px solid var(--primary);"
                                    readonly value="{{ number_format($plan->amount, 2) }}">
                            </div>

                            <!-- Submit -->
                            <div class="d-grid">
                                <button id="btn-submit" class="btn"
                                    style="background:var(--primary); color:var(--bg-dark); font-weight:600;">
                                    Upgrade Now
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>

        </div>

    </div>
@endsection

@section('js')
    <script>
        $(document).ready(function() {
            $('#payment-method').on('change', function() {
                var selectedMethod = $(this).val();
                if (selectedMethod === 'deposit') {
                    $('#depositBalance').slideDown();
                    $('#reffBalance').slideUp();
                } else if (selectedMethod === 'tpbalance') {
                    $('#depositBalance').slideUp();
                    $('#reffBalance').slideDown();
                }
            });
        });
    </script>
@endsection

@section('css')
    <style>
        .transition-img {
            transition: opacity 0.4s ease-in-out;
        }

        .hover-img {
            opacity: 0;
        }

        .card:hover .hover-img {
            opacity: 1;
        }

        .card:hover .transition-img:first-child {
            opacity: 0;
        }
    </style>
@endsection
