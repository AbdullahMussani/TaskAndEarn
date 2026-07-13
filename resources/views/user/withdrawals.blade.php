@extends('layouts.user')
@section('title', 'Withdrawals')
@section('content')
    <div class="col-lg-10 col-md-9 px-4 py-4">
        <h5 class="te-page-title mb-3">Withdrawals</h5>

        <!-- KPI Cards -->
        <div class="row g-3 mb-3">

            @php
                // Total Earning - matching original calculation (Task + Reff Earning + Referral Reward)
                $reffEarning = \App\Models\ReffEarning::where('user_id', Auth::id())->sum('amount');
                $totalTaskEarning = \App\Models\TaskView::where('user_id', Auth::id())
                    ->where('status', 'approved')
                    ->sum('amount');
                $reffBonus = \App\Models\Reward::where('user_id', Auth::id())
                    ->where('remarks', 'referral_reward')
                    ->sum('amount');

                // Calculate Total Withdrawn Task Earning
                $withdrawnTaskEarning = \App\Models\Withdraw::where('user_id', Auth::id())
                    ->where('withdraw_method', 'task-earning')
                    ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
                    ->sum(\DB::raw('amount + charges'));

                // Total Earning = (Task Earning + Reff Earning + Reff Bonus) - Withdrawn
                $totalEarningRaw = ($totalTaskEarning + $reffEarning + $reffBonus) - $withdrawnTaskEarning;
                $totalEarning = floor($totalEarningRaw * 100) / 100;

                // Profit Balance Calculation
                $totalProfit = \App\Models\Profit::where('user_id', Auth::id())->sum('profit');
                $withdrawnProfit = \App\Models\Withdraw::where('user_id', Auth::id())
                    ->where('withdraw_method', 'profit-balance')
                    ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
                    ->sum(\DB::raw('amount + charges'));
                $profitBalanceRaw = $totalProfit - $withdrawnProfit;
                $profitBalance = floor($profitBalanceRaw * 100) / 100;

                // Level Income: LevelBonus table sum minus withdrawn (pending/approved/paid)
                $totalLevelIncomeFromTable = \App\Models\LevelBonus::where('user_id', Auth::id())->sum('amount');
                $withdrawnLevelIncome = \App\Models\Withdraw::where('user_id', Auth::id())
                    ->where('withdraw_method', 'level-income')
                    ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
                    ->sum(\DB::raw('amount + charges'));
                $levelIncome = floor(($totalLevelIncomeFromTable - $withdrawnLevelIncome) * 100) / 100;

                // Spread Income Calculation
                $totalSpread = \App\Models\SpreadIncome::where('user_id', Auth::id())->sum('amount');
                $withdrawnSpread = \App\Models\Withdraw::where('user_id', Auth::id())
                    ->where('withdraw_method', 'spread-income')
                    ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
                    ->sum(\DB::raw('amount + charges'));
                $spreadIncomeRaw = $totalSpread - $withdrawnSpread;
                $spreadIncome = floor($spreadIncomeRaw * 100) / 100;

                // Rank Rewards Balance (RankAchievement -> instant_reward_amount - withdrawn rank-reward)
                $totalRankRewards = \App\Models\RankAchievement::where('user_id', Auth::id())->sum('instant_reward_amount');
                $withdrawnRankRewards = \App\Models\Withdraw::where('user_id', Auth::id())
                    ->where('withdraw_method', 'rank-reward')
                    ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
                    ->sum(\DB::raw('amount + charges'));
                $rankRewardBalanceRaw = $totalRankRewards - $withdrawnRankRewards;
                $rankRewardBalance = floor($rankRewardBalanceRaw * 100) / 100;
            @endphp

            <div class="col-12 col-md-3">
                <div class="stat-card">
                    <h6 class="card-title text-white">Task Earning</h6>
                    <h6 class="card-subtitle mb-2 text-white">
                        ${{ number_format($totalEarning, 2) }}
                    </h6>
                </div>
            </div>

            <div class="col-12 col-md-3">
                <div class="stat-card">
                    <h6 class="card-title text-white">Profit Balance</h6>
                    <h6 class="card-subtitle mb-2 text-white">
                        ${{ number_format($profitBalance, 2) }}
                    </h6>
                </div>
            </div>

            <div class="col-12 col-md-3">
                <div class="stat-card">
                    <h6 class="card-title text-white">Level Income</h6>
                    <h6 class="card-subtitle mb-2 text-white">
                        ${{ number_format($levelIncome, 2) }}
                    </h6>
                </div>
            </div>

            <!-- Spread Income Card -->
            <div class="col-12 col-md-3">
                <div class="stat-card">
                    <h6 class="card-title text-white">Spread Income</h6>
                    <h6 class="card-subtitle mb-2 text-white">
                        ${{ number_format($spreadIncome, 2) }}
                    </h6>
                </div>
            </div>

            <!-- Rank Reward Card -->
            <div class="col-12 col-md-3">
                <div class="stat-card">
                    <h6 class="card-title text-white">Rank Rewards</h6>
                    <h6 class="card-subtitle mb-2 text-white">
                        ${{ number_format($rankRewardBalance ?? 0, 2) }}
                    </h6>
                </div>
            </div>
        </div>


        <!-- Buttons -->
        <div class="d-flex flex-wrap justify-content-end gap-2 mb-3">
            <!-- {{-- <button id="btnWallet" class="btn te-btn-add">
                <i class="bi bi-wallet2 me-1"></i> P2P Wallet
            </button> --}} -->
            <button id="btnWithdraw" class="btn te-btn-add">
                <i class="bi bi-cash-coin me-1"></i> Withdraw Balance
            </button>
        </div>
        <!-- Withdraw Filters -->
        <div class="row mb-3">
            <div class="col-md-3">
                <label class="text-white mb-1">From Date</label>
                <input type="date" id="fromDate" class="form-control">
            </div>

            <div class="col-md-3">
                <label class="text-white mb-1">To Date</label>
                <input type="date" id="toDate" class="form-control">
            </div>

            <div class="col-md-3">
                <label class="text-white mb-1">Withdraw Type</label>
                <select id="withdrawType" class="form-control">
                    <option value="">All</option>
                    <option value="task-earning">Task Earning</option>
                    <option value="profit-balance">Profit Balance</option>
                    <option value="level-income">Level Income</option>
                    <option value="spread-income">Spread Income</option>
                    <option value="rank-reward">Rank Reward</option>
                    <option value="other">Other (Cashback, Bike Gift, etc.)</option>
                </select>
            </div>

            <div class="col-md-3 d-flex align-items-end gap-2 mt-3">
                <button type="button" onclick="applyFilter()" class="btn btn-primary w-100">
                    <i class="fas fa-filter"></i> Filter
                </button>

                <button type="button" onclick="resetFilter()" class="btn btn-outline-secondary w-100">
                    Reset
                </button>
            </div>
        </div>



        <!-- Withdrawals Table -->
        <div class="te-panel">
            <div class="te-table-wrap">
                <div class="table-responsive">
                    <form method="GET" action="{{ route('user.withdrawals') }}">


                        <table class="table te-table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Trx ID</th>
                                    <th>Amount</th>
                                    <th>Fee</th> <!-- 5% FEE COLUMN -->
                                    <th>Currency</th>
                                    <th>Payment Method</th>
                                    <th>Method</th> <!-- NEW COLUMN -->
                                    <th>Status</th>
                                    <th>Remarks</th>
                                    <th>Attachment</th>
                                    <th>Date</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($withdrawals as $data)
                                    @php
                                        $isPromoWinningWithdraw = $data->withdraw_method === 'eid-reward';
                                        $displayAmount = $isPromoWinningWithdraw ? ((float) $data->amount / 270) : (float) $data->amount;
                                        $displayCharges = $isPromoWinningWithdraw ? ((float) ($data->charges ?? 0) / 270) : (float) ($data->charges ?? 0);
                                        $displayCurrency = $isPromoWinningWithdraw ? 'USD' : ($data->currency ?? 'USD');
                                        $displaySymbol = $displayCurrency === 'PKR' ? 'Rs ' : '$';
                                        $detailJson = null;
                                        $isAdminReinvest = false;
                                        if (!empty($data->detail)) {
                                            $detailJson = json_decode($data->detail, true);
                                            $isAdminReinvest =
                                                is_array($detailJson) && !empty($detailJson['admin_reinvest']);
                                        }
                                    @endphp
                                    <tr data-date="{{ optional($data->created_at)->format('Y-m-d') }}"
                                        data-method="{{ $data->withdraw_method }}">
                                        <td>{{ $data->trx }}</td>

                                        <td>{{ $displaySymbol }}{{ number_format($displayAmount, 2) }}</td>

                                        <!-- FEE COLUMN -->
                                        <td>{{ $displaySymbol }}{{ number_format($displayCharges, 2) }}</td>

                                        <td>{{ $displayCurrency }}</td>

                                        <td>
                                            @php
                                                $method = $data->account_type ?? 'N/A';
                                                $accountNo = $data->account_number ?? null;
                                            @endphp

                                            {{ $method }}
                                            @if ($accountNo)
                                                ({{ $accountNo }})
                                            @endif
                                        </td>

                                        <!-- Shows withdraw type -->
                                        <td>
                                            @php
                                                $promoTitles = [
                                                    'full_cow' => 'Full Cow Promo',
                                                    'goat' => 'Bakra (Goat) Promo',
                                                    'premium_camel' => 'Premium Camel Promo',
                                                    'camel_share' => 'Camel Share Promo',
                                                    'cow_share' => 'Cow Share Promo',
                                                ];
                                                $promoCode = null;
                                                if (
                                                    $data->withdraw_method === 'eid-reward' &&
                                                    !empty($data->detail) &&
                                                    str_starts_with($data->detail, 'eid_qurban_promo_withdraw:')
                                                ) {
                                                    $promoCode = str_replace('eid_qurban_promo_withdraw:', '', $data->detail);
                                                }
                                            @endphp
                                            @if ($data->withdraw_method == 'task-earning')
                                                Task Earning
                                            @elseif($data->withdraw_method == 'profit-balance')
                                                Profit Balance
                                            @elseif($data->withdraw_method == 'level-income')
                                                Level Income
                                            @elseif($data->withdraw_method == 'spread-income')
                                                Spread Income
                                            @elseif($data->withdraw_method == 'eid-reward' && $promoCode)
                                                {{ $promoTitles[$promoCode] ?? ucwords(str_replace('_', ' ', $promoCode)) }}
                                            @else
                                                {{ ucfirst($data->withdraw_method) }}
                                            @endif
                                            @if ($isAdminReinvest)
                                                <span class="badge bg-success ms-1">Reinvest</span>
                                            @endif
                                        </td>

                                        <td>
                                            @if ($data->status == 'pending')
                                                <span class="badge bg-primary">Pending</span>
                                            @elseif($data->status == 'cancel')
                                                <span class="badge bg-danger">Cancel</span>
                                            @elseif($data->status == 'proccess')
                                                <span class="badge bg-info">In Process</span>
                                            @else
                                                <span class="badge bg-success">{{ ucfirst($data->status) }}</span>
                                            @endif
                                        </td>

                                        <td>
                                            <button class="btn btn-sm btn-outline-info detailBtn"
                                                data-admin_feedback="{{ $data->admin_feedback }}">
                                                <i class="fas fa-info"></i>
                                            </button>
                                        </td>

                                        <td>
                                            @if ($data->attachment_data)
                                                <a href="{{ route('attachment.withdraw', $data->id) }}" target="_blank">
                                                    <img src="{{ route('attachment.withdraw', $data->id) }}" width="60"
                                                        height="60" class="rounded">
                                                </a>
                                            @else
                                                N/A
                                            @endif
                                        </td>

                                        <td>{{ $data->created_at->format('d M Y H:i') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>


                        </table>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Backdrop -->
    <div id="modalBackdrop" class="te-backdrop"></div>

    <!-- Withdraw Drawer -->
    <div id="modalWithdraw" class="te-modal">
        <div class="te-modal-header">
            <h5>Withdraw Balance</h5>
            <button class="te-modal-close" data-close>&times;</button>
        </div>
        <!-- Date-based Withdrawal Info -->
        @php
            $todayDate = \Carbon\Carbon::now()->day;
        @endphp

        @if ($todayDate >= 1 && $todayDate <= 6)
            <div class="alert alert-warning mt-2 text-dark fw-bold" style="border-radius:8px;">
                🔔 <strong>Notice:</strong> From <strong>1st to 6th</strong> of each month,
                the maximum withdrawal limit is <strong>$150</strong>.
            </div>
        @endif
        <div class="te-modal-body">
            <form action="{{ route('user.withdraw.request') }}" method="post">
                @csrf
                <label>Balance Type</label>
                <select name="withdraw_method" class="form-select @error('withdraw_method') is-invalid @enderror" id="withdraw-method" required>
                    <option disabled selected value="">Choose...</option>
                    <option value="task-earning">Task Earning</option>
                    <option value="profit-balance">Profit Balance</option>
                    <option value="level-income">Level Income</option>
                    <option value="spread-income">Spread Income</option>
                    <option value="rank-reward">Rank Reward</option>
                </select>
                @error('withdraw_method')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror

                <label class="mt-3">Available Balance</label>
                <input type="text" id="balance" class="form-control" readonly>

                <label class="mt-3">Amount</label>
                <input type="text" class="form-control @error('amount') is-invalid @enderror" id="amountInput" name="amount" placeholder="Enter amount"
                    required>
                @error('amount')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
                <div id="limit-warning" class="text-danger fw-bold mt-1" style="display:none;"></div>
                <small class="text-danger">5% fee deducted per transaction.</small>

                <label class="mt-3">Payment Method</label>
                <select name="account_type" class="form-select @error('account_type') is-invalid @enderror" id="payment-method" required>
                    <option disabled selected value="">Choose...</option>
                    @foreach ($paymentMethods as $data)
                        <option value="{{ $data->id }}">{{ ucfirst($data->account_type) }}</option>
                    @endforeach
                </select>
                @error('account_type')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror

                <div class="table-responsive mt-3">
                    <table class="table table-dark" id="payment-method-details">
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Account Title</th>
                                <th>Account Number</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>

                <div class="te-modal-footer">
                    <button type="button" class="btn btn-danger" data-close>Close</button>
                    <button type="submit" class="btn btn-theme">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Wallet Drawer -->
    <div id="modalWallet" class="te-modal">
        <div class="te-modal-header">
            <h5>Wallet Transfer</h5>
            <button class="te-modal-close" data-close>&times;</button>
        </div>
        <div class="te-modal-body">
            <form action="{{ route('user.wallet.transfer') }}" method="post">
                @csrf
                <label>Balance Type</label>
                <select name="withdraw_method" class="form-select" id="wallet-method" required>
                    <option disabled selected value="">Choose...</option>
                    <option value="task-earning">Task Earning</option>
                    <option value="profit-balance">Profit Balance</option>
                    <option value="level-income">Level Income</option>
                    <option value="spread-income">Spread Income</option>
                </select>

                <label class="mt-3">Available Balance</label>
                <input type="text" class="form-control balance" readonly>

                <label class="mt-3">Amount</label>
                <input type="text" class="form-control" name="amount" placeholder="Enter amount" required>
                <small class="text-danger">3% fee deducted per transaction.</small>

                <div class="te-modal-footer">
                    <button type="button" class="btn btn-danger" data-close>Close</button>
                    <button type="submit" class="btn btn-theme">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Remarks Modal -->
    <div class="modal fade" id="detailModal">
        <div class="modal-dialog" role="document">
            <div class="modal-content p-16">
                <div class="modal-header justify-content-center">
                    <h4 class="modal-title fw-6">Remarks</h4>
                </div>
                <div class="modal-body">
                    <p class="text-body-tertiary lh-lg mb-0">
                    <div class="feedback"></div>
                    </p>
                </div>
                <div class="d-flex gap-16 mt-20">
                    <button type="button" class="tf-btn secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('css')
    <style>
        .alert-warning {
            background: #000000;
            color: #fffdfd !important;
            font-size: 14px;
            border: #000000;
        }

        .te-modal {
            position: fixed;
            top: 0;
            right: -100%;
            width: 400px;
            max-width: 90%;
            height: 100%;
            background: #1a1a1a;
            box-shadow: -4px 0 12px rgba(0, 0, 0, 0.4);
            z-index: 1055;
            transition: right 0.35s ease-in-out;
            display: flex;
            flex-direction: column;
        }

        .te-modal.show {
            right: 0;
        }

        .te-modal-header {
            padding: 16px;
            border-bottom: 1px solid rgba(255, 255, 255, .1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #fff;
        }

        .te-modal-body {
            flex: 1;
            overflow-y: auto;
            padding: 16px;
            color: #ddd;
        }

        .te-modal-footer {
            padding: 16px;
            border-top: 1px solid rgba(255, 255, 255, .1);
            display: flex;
            justify-content: flex-end;
            gap: 8px;
        }

        .te-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1050;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease;
        }

        .te-backdrop.show {
            opacity: 1;
            visibility: visible;
        }
    </style>
@endsection

@section('js')
    <script>
        const overlay = document.getElementById('modalBackdrop');

        function bindDrawer(triggerId, modalId) {
            const btn = document.getElementById(triggerId);
            const modal = document.getElementById(modalId);
            if (!btn || !modal) return;

            const open = () => {
                modal.classList.add('show');
                overlay.classList.add('show');
                document.body.style.overflow = 'hidden';
            };
            const close = () => {
                modal.classList.remove('show');
                overlay.classList.remove('show');
                document.body.style.overflow = '';
            };

            btn.addEventListener('click', open);
            overlay.addEventListener('click', close);
            modal.querySelectorAll('[data-close]').forEach(el => el.addEventListener('click', close));
        }

        bindDrawer('btnWithdraw', 'modalWithdraw');
        bindDrawer('btnWallet', 'modalWallet');

        // Available Balance handling
        $('#wallet-method').on('change', function() {
            var totalEarning = {{ $totalEarning }};
            var profitBalance = {{ $profitBalance }};
            var levelIncome = {{ $levelIncome }};
            var spreadIncome = {{ $spreadIncome }};
            var rankRewardBalance = {{ $rankRewardBalance }};
            var selected = $(this).val();
            if (selected === 'task-earning') $('.balance').val(totalEarning);
            else if (selected === 'profit-balance') $('.balance').val(profitBalance);
            else if (selected === 'level-income') $('.balance').val(levelIncome);
            else if (selected === 'spread-income') $('.balance').val(spreadIncome);
            else if (selected === 'rank-reward') $('.balance').val(rankRewardBalance);
        });

        $('#withdraw-method').on('change', function() {
            var totalEarning = {{ $totalEarning }};
            var profitBalance = {{ $profitBalance }};
            var levelIncome = {{ $levelIncome }};
            var spreadIncome = {{ $spreadIncome }};
            var rankRewardBalance = {{ $rankRewardBalance }};
            var selected = $(this).val();
            if (selected === 'task-earning') $('#balance').val(totalEarning);
            else if (selected === 'profit-balance') $('#balance').val(profitBalance);
            else if (selected === 'level-income') $('#balance').val(levelIncome);
            else if (selected === 'spread-income') $('#balance').val(spreadIncome);
            else if (selected === 'rank-reward') $('#balance').val(rankRewardBalance);
        });

        // Payment method details Ajax
        $('#payment-method').on('change', function() {
            var paymentMethodId = $(this).val();
            $.ajax({
                type: 'GET',
                url: '/get-payment-method-details/' + paymentMethodId,
                success: function(data) {
                    var html = '<tr>';
                    if (data.account_type == 'bank') {
                        html += '<td>' + data.bank_name + '</td>';
                    } else {
                        html += '<td>' + data.account_type + '</td>';
                    }
                    html += '<td>' + data.account_title + '</td>';
                    html += '<td>' + data.account_number + '</td></tr>';
                    $('#payment-method-details tbody').html(html);
                }
            });
        });

        // Remarks Modal
        $('.detailBtn').on('click', function() {
            var modal = $('#detailModal');
            var feedback = $(this).data('admin_feedback');
            modal.find('.feedback').html(`<p>${feedback}</p>`);
            modal.modal('show');
        });


        // =======================
        // 1–6 Date Limit Validation ($150 max)
        // =======================
        $(document).ready(function() {

            const today = {{ \Carbon\Carbon::now()->day }};
            const maxLimit = 150;

            $("#amountInput").on("input", function() {
                let value = parseFloat($(this).val());
                let warning = $("#limit-warning");
                let btn = $("button[type='submit']");

                // Only check limit between 1–6 date
                if (today >= 1 && today <= 6) {
                    if (value > maxLimit) {
                        warning.text(
                            "⚠ You can withdraw a maximum of $150 between 1st and 6th of the month.");
                        warning.show();
                        btn.prop("disabled", true);
                        $(this).addClass("is-invalid");
                    } else {
                        warning.hide();
                        btn.prop("disabled", false);
                        $(this).removeClass("is-invalid");
                    }
                } else {
                    // After 6th no limit
                    warning.hide();
                    btn.prop("disabled", false);
                    $(this).removeClass("is-invalid");
                }
            });

        });
    </script>
    <script>
        function applyFilter() {
            const fromDate = document.getElementById('fromDate').value;
            const toDate = document.getElementById('toDate').value;
            const type = document.getElementById('withdrawType').value;

            // Main withdraw methods
            const mainTypes = ['task-earning', 'profit-balance', 'level-income', 'spread-income', 'rank-reward'];

            document.querySelectorAll('tbody tr').forEach(row => {
                const rowDate = row.getAttribute('data-date');
                const rowType = row.getAttribute('data-method');

                let show = true;

                // Date filtering
                if (fromDate && rowDate < fromDate) show = false;
                if (toDate && rowDate > toDate) show = false;

                // Type filtering
                if (type) {
                    if (type === 'other') {
                        // "Other" option: show only rows NOT in main 3 types
                        if (mainTypes.includes(rowType)) {
                            show = false;
                        }
                    } else {
                        // Specific type selected
                        if (rowType !== type) {
                            show = false;
                        }
                    }
                }

                row.style.display = show ? '' : 'none';
            });
        }

        function resetFilter() {
            document.getElementById('fromDate').value = '';
            document.getElementById('toDate').value = '';
            document.getElementById('withdrawType').value = '';

            document.querySelectorAll('tbody tr').forEach(row => {
                row.style.display = '';
            });
        }
    </script>


@endsection
