@extends('layouts.user')

@section('head')
    <!-- Mark this as card page for JS initialization -->
    <div data-card-page></div>
@endsection

@section('content')
    <style>
        /* Modal Backdrop */
        .te-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.85);
            z-index: 9998;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }

        .te-backdrop.show {
            opacity: 1;
            visibility: visible;
        }

        /* Right Sidebar Modal */
        .te-modal {
            position: fixed;
            top: 0;
            right: -450px;
            width: 100%;
            max-width: 400px;
            height: 100%;
            background: #1e1e1e;
            z-index: 9999;
            overflow-y: auto;
            transition: right 0.3s ease;
            box-shadow: -5px 0 20px rgba(0, 0, 0, 0.8);
        }

        .te-modal.show {
            right: 0;
        }

        /* Modal Header */
        .te-modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 25px;
            border-bottom: 1px solid #2a2a2a;
            background: #1e1e1e;
        }

        .te-modal-header h5 {
            margin: 0;
            font-size: 1.4rem;
            font-weight: 600;
            color: #ffffff;
        }

        /* Close Button */
        .te-modal-close {
            background: none;
            border: none;
            font-size: 2rem;
            font-weight: 300;
            color: #888;
            cursor: pointer;
            line-height: 1;
            padding: 0;
            transition: color 0.2s;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .te-modal-close:hover {
            color: #fff;
        }

        /* Modal Body */
        .te-modal-body {
            padding: 25px;
            color: #fff;
        }

        .te-modal-body label {
            color: #b0b0b0;
            font-weight: 400;
            font-size: 0.9rem;
            margin-bottom: 8px;
            display: block;
        }

        .te-modal-body label span.text-danger {
            color: #ff4444;
        }

        .te-modal-body .form-control,
        .te-modal-body .form-select {
            background: #2a2a2a;
            border: 1px solid #3a3a3a;
            color: #ffffff;
            padding: 12px 15px;
            border-radius: 6px;
            font-size: 0.95rem;
            transition: all 0.2s;
        }

        .te-modal-body .form-control:focus,
        .te-modal-body .form-select:focus {
            background: #333333;
            border-color: #4a9eff;
            color: #fff;
            outline: none;
            box-shadow: 0 0 0 3px rgba(74, 158, 255, 0.1);
        }

        .te-modal-body .form-control[readonly] {
            background: #252525;
            cursor: not-allowed;
            color: #888;
        }

        .te-modal-body .form-select option {
            background: #2a2a2a;
            color: #fff;
        }

        /* Payment Details */
        .te-modal-body .text-success {
            background: #1a2a1a;
            padding: 15px;
            border-radius: 6px;
            border-left: 3px solid #28a745;
        }

        .te-modal-body .text-success p {
            margin: 5px 0;
            color: #b8e6c0;
            font-size: 0.9rem;
        }

        .te-modal-body .text-success strong {
            color: #fff;
        }

        /* Modal Footer */
        .te-modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            padding: 20px 25px;
            border-top: 1px solid #2a2a2a;
            background: #1a1a1a;
        }

        .te-modal-footer .btn {
            padding: 12px 30px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.95rem;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
        }

        .te-modal-footer .btn-danger {
            background: #dc3545;
            color: #fff;
        }

        .te-modal-footer .btn-danger:hover {
            background: #c82333;
        }

        .te-modal-footer .btn-primary {
            background: #007bff;
            color: #fff;
        }

        .te-modal-footer .btn-primary:hover {
            background: #0056b3;
        }

        /* Scrollbar Styling */
        .te-modal::-webkit-scrollbar {
            width: 8px;
        }

        .te-modal::-webkit-scrollbar-track {
            background: #1e1e1e;
        }

        .te-modal::-webkit-scrollbar-thumb {
            background: #444;
            border-radius: 4px;
        }

        .te-modal::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

        /* Responsive */
        @media (max-width: 576px) {
            .te-modal {
                max-width: 100%;
                right: -100%;
            }
        }
    </style>

    <div class="col-lg-10 col-md-9 px-4 py-4">
        <h5 class="text-white mb-3">Upgrade Card</h5>

        @php
            use Carbon\Carbon;
            use App\Models\PurchaseCard;
            use App\Models\Plan;
            /*
            |--------------------------------------------------------------------------
            | :one: Get Latest Approved Card
            |--------------------------------------------------------------------------
            */
            $cardProgressCard = PurchaseCard::where('user_id', auth()->id())
                ->where('status', 'approved')
                ->orderByDesc('action_date')
                ->first();
            /*
            |--------------------------------------------------------------------------
            | :two: Defaults
            |--------------------------------------------------------------------------
            */
            $cardPlan = null;
            $cardProgressPercent = 0;
            $cardRemainingDays = 0;
            $cardPassedDays = 0;
            $cardTotalDays = 0;
            $cardExpiryDate = null;
            /*
            |--------------------------------------------------------------------------
            | :three: Card Calculations
            |--------------------------------------------------------------------------
            */
            if ($cardProgressCard) {
                // Get plan (to read expire days)
                $cardPlan = Plan::find($cardProgressCard->plan_id);
                // :white_check_mark: Start date
                $start = Carbon::parse(
                    $cardProgressCard->action_date
                    ?? $cardProgressCard->created_at
                )->startOfDay();
                // :white_check_mark: Get expire days from plan (default 30 if not set)
                $expireDays = (int) ($cardPlan->expire ?? 30);
                // :white_check_mark: Calculate expiry date using working days (Sat/Sun skip)
                $cardExpiryDate = (clone $start)->addWeekdays($expireDays);
                // :white_check_mark: Total working days
                $cardTotalDays = $expireDays; // because we already added weekdays
                // :white_check_mark: Passed working days
                $cardPassedDays = min(
                    $cardTotalDays,
                    $start->diffInWeekdays(now())
                );
                // :white_check_mark: Remaining working days
                $cardRemainingDays = max(
                    0,
                    $cardTotalDays - $cardPassedDays
                );
                // :white_check_mark: Progress %
                $cardProgressPercent = (int) round(
                    ($cardPassedDays / $cardTotalDays) * 100
                );
                $cardProgressPercent = max(0, min(100, $cardProgressPercent));
            }
        @endphp
        @if ($cardProgressCard)
            <div class="card-glow p-3 rounded-3 mb-3" style="background-color:#121212; color:#fff;">
                {{-- Header --}}
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3">
                    <h6 class="mb-1 fw-semibold text-center text-md-start">
                        Card Progress:
                        <span class="text-info">
                            {{ $cardPlan->title ?? ('Plan #' . $cardProgressCard->plan_id) }}
                        </span>
                    </h6>
                    <h6 class="mb-0 fw-semibold text-center text-md-end mt-2 mt-md-0">
                        Expiry Date:
                        <span class="text-success">
                            {{ $cardExpiryDate ? $cardExpiryDate->format('d M Y') : 'N/A' }}
                        </span>
                    </h6>
                </div>
                {{-- Progress Bar --}}
                <div class="position-relative" style="height: 42px;">
                    <div class="progress position-relative"
                        style="height: 42px; border-radius: 25px; overflow: visible; background-color: #1F1F1F;">
                        <div class="progress-bar" role="progressbar" style="width: {{ $cardProgressPercent }}%;
                                border-radius: 25px;
                                background: linear-gradient(90deg, #3FB6F4, #62BC40);
                                box-shadow: 0 0 10px rgba(63,182,244,0.6);
                                transition: width 0.8s ease;">
                        </div>
                        <span class="earned-text fw-semibold text-white"
                            style="position:absolute; left:15px; top:50%; transform:translateY(-50%); z-index:5;">
                            Used: {{ $cardPassedDays }} / {{ $cardTotalDays }} days
                            ({{ $cardProgressPercent }}%)
                        </span>
                    </div>
                    <div class="position-absolute top-0 start-0 w-100 h-100 d-flex justify-content-end align-items-center pe-3">
                        <span class="fw-semibold small text-white-50">
                            Remaining: {{ $cardRemainingDays }} days
                        </span>
                    </div>
                </div>
                @if(now()->greaterThanOrEqualTo($cardExpiryDate))
                    <div class="mt-3 alert alert-danger mb-0">
                        ❌ Your card is expired. Please purchase/renew your plan.
                    </div>
                @endif
            </div>
        @endif

        <div class="row g-3" id="upgradeCards">

            {{-- 🔹 All Plans (ID 25-29, excluding Demo & Networker) --}}
            @foreach ($plans as $plan)
                <div class="col-6 col-md-4 col-xl-3">
                    <div class="swap-card" data-name="{{ $plan->title }}">
                        <div class="img-wrap">
                            <div class="flip-inner">
                                <img class="flip-front" src="{{ asset($plan->img1) }}" alt="{{ $plan->title }} Front">
                                <img class="flip-back" src="{{ asset($plan->img2) }}" alt="{{ $plan->title }} Back">
                            </div>
                        </div>
                        <div class="card-body">
                            @php
                                $currentPlanId = Auth::user()->plan ?? 0;
                                $activePlanId = $activeCard->plan_id ?? null;
                            @endphp

                            @if ($activeCard && $activePlanId == $plan->id)
                                {{-- THIS IS THE USER'S ACTIVE CARD (PENDING/APPROVED) --}}
                                <a class="btn btn-sm btn-success w-100 fw-bold">
                                    <span>CURRENT PLAN</span>
                                </a>
                            @elseif ($activeCard)
                                {{-- USER HAS DIFFERENT ACTIVE CARD --}}
                                <button type="button" class="btn btn-sm btn-warning w-100 fw-bold" disabled>
                                    <span>YOU ALREADY HAVE A PLAN</span>
                                </button>
                            @elseif ($currentPlanId == $plan->id)
                                {{-- MATCHES USER'S APPROVED PLAN (FROM users.plan) --}}
                                <a class="btn btn-sm btn-success w-100 fw-bold">
                                    <span>CURRENT PLAN</span>
                                </a>
                            @else
                                {{-- CAN PURCHASE --}}
                                <button type="button"
                                    onclick="openPurchaseModal({{ $plan->id }}, '{{ $plan->title }}', {{ $plan->amount }})"
                                    class="btn btn-sm btn-primary-custom w-100 fw-bold">
                                    <span>PURCHASE NOW</span>
                                </button>
                            @endif

                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </div>

    <!-- Right Sidebar Drawer Modal -->
    <div id="modalBackdrop" class="te-backdrop"></div>
    <div id="purchaseModal" class="te-modal">
        <div class="te-modal-header">
            <h5>Purchase Card</h5>
            <button type="button" id="closeModal" class="te-modal-close">&times;</button>
        </div>
        <div class="te-modal-body">
            <form id="purchaseForm" method="post" enctype="multipart/form-data">
                @csrf

                <input type="hidden" name="plan_id" id="modal_plan_id">
                <input type="hidden" name="trans_id" id="card_trans_id">
                <input type="hidden" name="tx_hash" id="card_tx_hash">
                <input type="hidden" name="wallet_address_used" id="card_wallet_address_used">

                <fieldset class="mb-3">
                    <label>Card Name</label>
                    <input type="text" class="form-control" id="modal_plan_name" readonly>
                </fieldset>

                <fieldset class="mb-3">
                    <label>Amount (USD)</label>
                    <input type="number" step="0.01" class="form-control" id="modal_plan_amount" name="amount" readonly>
                </fieldset>

                <fieldset class="mb-3">
                    <label>Payment Method <span class="text-danger">*</span></label>
                    <input type="text" class="form-control text-success" value="USDT Wallet" readonly>
                    <input type="hidden" name="payment_method" value="usdt-wallet" required>
                </fieldset>

                {{-- Wallet Connection Status --}}
                <div class="mt-3 mb-3">
                    @if(Auth::user()->wallet_address)
                        {{-- Wallet Connected - Show Status --}}
                        <div class="wallet-connected-status" style="
                                    background: linear-gradient(135deg, rgba(98, 188, 64, 0.15), rgba(63, 182, 244, 0.15));
                                    border: 2px solid #62bc40;
                                    border-radius: 12px;
                                    padding: 16px 20px;
                                ">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-check-circle-fill text-success me-2" style="font-size: 1.2rem;"></i>
                                        <span class="fw-bold text-white" style="font-size: 1rem;">Wallet Connected</span>
                                    </div>
                                    <div class="text-white-50" style="font-size: 0.85rem;">
                                        <i class="bi bi-wallet2 me-1"></i>
                                        <span
                                            class="wallet-address-display">{{ substr(Auth::user()->wallet_address, 0, 6) }}...{{ substr(Auth::user()->wallet_address, -4) }}</span>
                                    </div>
                                </div>
                                <div>
                                    <a href="{{ route('user.connect.wallet') }}" class="btn btn-sm btn-outline-light" style="
                                                border-radius: 8px;
                                                padding: 6px 16px;
                                                font-size: 0.85rem;
                                            ">
                                        <i class="bi bi-arrow-repeat me-1"></i>Change
                                    </a>
                                </div>
                            </div>
                        </div>
                    @else
                        {{-- No Wallet Connected - Show Connect Button --}}
                        <a href="{{ route('user.connect.wallet') }}" class="btn btn-primary w-100" style="
                                    background: linear-gradient(135deg, #3fb6f4, #62bc40);
                                    border: none;
                                    border-radius: 12px;
                                    padding: 12px 24px;
                                    font-weight: 700;
                                    font-size: 1rem;
                                    text-transform: uppercase;
                                    letter-spacing: 0.5px;
                                    box-shadow: 0 6px 20px rgba(63, 182, 244, 0.4);
                                    transition: all 0.3s ease;
                                ">
                            <i class="bi bi-wallet2 me-2"></i>Connect Wallet
                        </a>
                    @endif
                </div>

            </form>
        </div>
        <div class="te-modal-footer">
            <button type="button" id="closeModal2" class="btn btn-danger">Close</button>
            <button type="button" id="payCardBtn" class="btn btn-primary" onclick="handleCardPayment()">Pay</button>
        </div>
    </div>

    <script>
        // Card Selection
        (function () {
            const cards = Array.from(document.querySelectorAll('.swap-card'));
            cards.forEach(card => {
                card.addEventListener('click', () => {
                    cards.forEach(c => c.classList.remove('selected'));
                    card.classList.add('selected');
                });
            });
        })();

        // Open Purchase Modal (Right Drawer)
        function openPurchaseModal(planId, planName, planAmount) {
            document.getElementById('modal_plan_id').value = planId;
            document.getElementById('modal_plan_name').value = planName;
            document.getElementById('modal_plan_amount').value = planAmount; // Numeric value for Web3

            // Set form action dynamically
            document.getElementById('purchaseForm').action = '/dashboard/purchase-card/' + planId;

            // Show modal with animation
            const backdrop = document.getElementById('modalBackdrop');
            const modal = document.getElementById('purchaseModal');

            backdrop.classList.add('show');
            modal.classList.add('show');
        }

        // Handle Card Purchase Payment with Web3
        async function handleCardPayment() {
            const payBtn = document.getElementById('payCardBtn');

            if (!window.cardWalletPayment) {
                alert('Wallet payment system not initialized.');
                return;
            }

            const walletAddress = '{{ Auth::user()->wallet_address ?? '' }}';
            if (!walletAddress) {
                alert('Please connect your wallet first.');
                window.location.href = '{{ route("user.connect.wallet") }}';
                return;
            }

            const planId = document.getElementById('modal_plan_id').value;
            const planAmount = parseFloat(document.getElementById('modal_plan_amount').value);

            if (!planAmount || !planId) {
                alert('Invalid plan data.');
                return;
            }

            const originalHTML = payBtn.innerHTML;
            payBtn.disabled = true;
            payBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';

            try {
                const result = await window.cardWalletPayment.handleCardPayment({
                    planId: planId,
                    planAmount: planAmount,
                    description: `Card Purchase $${planAmount}`
                });

                if (result && result.tx_hash) {
                    document.getElementById('card_trans_id').value = result.tx_hash;
                    document.getElementById('card_tx_hash').value = result.tx_hash;
                    document.getElementById('card_wallet_address_used').value = result.wallet_address || walletAddress;

                    document.getElementById('purchaseForm').submit();
                } else {
                    alert('Payment failed. Please try again.');
                    payBtn.disabled = false;
                    payBtn.innerHTML = originalHTML;
                }
            } catch (error) {
                payBtn.innerHTML = originalHTML;
                alert('Payment failed: ' + (error.message || 'Unknown error'));
            }
        }

        // Listen for wallet disconnection from other pages
        window.addEventListener('walletDisconnected', function () {
            console.log('📡 Received walletDisconnected event - updating cards page UI');

            // Hide wallet connected status, show connect button
            const connectedStatus = document.querySelector('.wallet-connected-status');
            if (connectedStatus && connectedStatus.closest('.mt-3')) {
                const container = connectedStatus.closest('.mt-3');
                container.innerHTML = `
                        <a href="{{ route('user.connect.wallet') }}" class="btn btn-primary w-100" style="
                            background: linear-gradient(135deg, #3fb6f4, #62bc40);
                            border: none;
                            border-radius: 12px;
                            padding: 12px 24px;
                            font-weight: 700;
                            font-size: 1rem;
                            text-transform: uppercase;
                            letter-spacing: 0.5px;
                            box-shadow: 0 6px 20px rgba(63, 182, 244, 0.4);
                            transition: all 0.3s ease;
                        ">
                            <i class="bi bi-wallet2 me-2"></i>Connect Wallet to Pay
                        </a>
                    `;
            }

            // Show toast notification
            if (typeof Toastify !== 'undefined') {
                Toastify({
                    text: "Wallet disconnected. Please connect your wallet again to proceed.",
                    duration: 5000,
                    gravity: "top",
                    position: "right",
                    backgroundColor: "linear-gradient(to right, #f59e0b, #d97706)",
                    stopOnFocus: true,
                }).showToast();
            }
        });

        // Close Modal Function
        function closeModalFunc() {
            const backdrop = document.getElementById('modalBackdrop');
            const modal = document.getElementById('purchaseModal');

            backdrop.classList.remove('show');
            modal.classList.remove('show');
        }

        // Attach close events when DOM is ready
        document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('closeModal').addEventListener('click', closeModalFunc);
            document.getElementById('closeModal2').addEventListener('click', closeModalFunc);
            document.getElementById('modalBackdrop').addEventListener('click', closeModalFunc);

            // Payment Method Details Toggle
            document.getElementById('payment-method').addEventListener('change', function () {
                const method = this.value;

                // Hide all
                document.getElementById('bank-details').style.display = 'none';
                document.getElementById('usdt-wallet-details').style.display = 'none';
                document.getElementById('usdt-bep').style.display = 'none';

                // Show selected
                if (method === 'bank-transfer') {
                    document.getElementById('bank-details').style.display = 'block';
                } else if (method === 'usdt-wallet') {
                    document.getElementById('usdt-wallet-details').style.display = 'block';
                } else if (method === 'usdt-bep') {
                    document.getElementById('usdt-bep').style.display = 'block';
                }
            });
        });
    </script>
@endsection