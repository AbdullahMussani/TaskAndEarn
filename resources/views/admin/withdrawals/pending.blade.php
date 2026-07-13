@extends('layouts.admin')
@section('title', 'Pending Withdrawals')
@section('content')
    <style>
        /* Update the button group for alignment */
        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            margin-bottom: 20px;
            flex-wrap: wrap;
            /* Allows buttons to wrap on smaller screens */
        }

        .btn-group .btn {
            flex: 1 1 auto;
            display: inline-block;
            white-space: nowrap;
        }

        /* Custom button color class */
        .btn-custom {
            background-color: #111 !important;
            color: #fff !important;
            border: 1px solid #333 !important;
            padding: 6px 15px !important;
            font-weight: 600;
            border-radius: 5px;
            transition: background-color 0.25s ease;
        }

        .btn-custom:hover {
            background-color: #555 !important;
            border-color: #555 !important;
        }

        /* .btn-custom:active {
                background-color: #444 !important;
                border-color: #444 !important;
            } */
    </style>

    <style>
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_paginate {
            color: #fff !important;
        }

        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            background: #111;
            color: #fff;
            border: 1px solid #333;
            border-radius: 5px;
            padding: 6px 10px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            background: #111 !important;
            color: #fff !important;
            border: 1px solid #333 !important;
            border-radius: 5px !important;
            padding: 4px 8px !important;
            margin: 0 2px !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #007bff !important;
            border-color: #007bff !important;
            color: #fff !important;
        }

        /* Search box RIGHT SIDE */
        .dataTables_wrapper .dataTables_filter {
            text-align: right !important;
        }

        .dataTables_wrapper .dataTables_filter label {
            width: 100%;
        }

        .dataTables_wrapper .dataTables_filter input {
            float: right;
            display: inline-block;
        }

        /* ===========================================
                               ACTION BUTTON ALIGNMENT (GLOBAL FIX)
                            =========================================== */

        .action-cell {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .action-cell .btn {
            height: 34px !important;
            padding: 0 14px !important;
            font-size: 13px !important;
            display: flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap !important;
            border-radius: 6px !important;
        }

        /* Fix outline button height */
        .action-cell .btn-outline-danger {
            border-width: 2px !important;
        }

        /* Prevent row breaking ALWAYS */
        #pendingWithdrawTable td {
            white-space: nowrap !important;
            vertical-align: middle !important;
        }

        /* Allow ONLY account title to wrap (optional) */
        #pendingWithdrawTable td:nth-child(10) {
            white-space: normal !important;
        }
    </style>


    <div class="content">

        <div class="mb-9">
            <div class="row g-3 mb-4">
                <div class="col-auto">
                    <h2 class="mb-0">Pending Withdrawals</h2>
                </div>
            </div>
            <div class="btn-group mt-2">
                <a href="{{ route('admin.withdraw') }}" class="btn btn-custom">Pending</a>
                <a href="{{ route('admin.withdraw.verified') }}" class="btn btn-custom">Verified</a>
                <a href="{{ route('admin.withdraw.approved') }}" class="btn btn-custom">Approved</a>
                <a href="{{ route('admin.withdraw.paid') }}" class="btn btn-custom">Paid</a>
                <a href="{{ route('admin.withdraw.rejected') }}" class="btn btn-custom">Rejected</a>
                <a href="{{ route('admin.promos') }}" class="btn btn-custom">Promos</a>
            </div>
            <div class="btn-group mt-2">
                <button data-bs-toggle="modal" data-bs-target="#downloadCsv" class="btn btn-custom"><i
                        class="fa-solid fa-file-csv"></i> Download CSV</button>
                <button data-bs-toggle="modal" data-bs-target="#addWithdraw" class="btn btn-custom"><i
                        class="fa-solid fa-dollar"></i> Add Withdraw</button>
                <button data-bs-toggle="modal" data-bs-target="#p2ptransfer" class="btn btn-custom"><i
                        class="fa-solid fa-dollar"></i> P2P Transfer</button>
                <button data-bs-toggle="modal" data-bs-target="#balanceReinvest" class="btn btn-custom"><i
                        class="fa-solid fa-rotate"></i> Balance Reinvest</button>
            </div>
            <div class="te-panel">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="pendingWithdrawTable" class="table te-table align-middle mb-0">

                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Trx</th>
                                    <th>Username</th>
                                    <th>Method</th>
                                    <th>Amount</th>
                                    <th>Charges</th>
                                    <th>Currency</th>
                                    <th>Account Type</th>
                                    <th>Bank Name</th>
                                    <th>Account title</th>
                                    <th>Account Number</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Action</th>

                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pendingWithdraw->sortByDesc('created_at') as $data)
                                    @php
                                        $isPromoWinningWithdraw = $data->withdraw_method === 'eid-reward';
                                        $displayAmount = $isPromoWinningWithdraw ? ((float) $data->amount / 270) : (float) $data->amount;
                                        $displayCharges = $isPromoWinningWithdraw ? ((float) $data->charges / 270) : (float) $data->charges;
                                        $displayCurrency = $isPromoWinningWithdraw ? 'USD' : ($data->currency ?? 'USD');
                                    @endphp
                                    <tr>
                                        <td>{{ $data->id }}</td>
                                        <td>{{ $data->trx }}</td>
                                        <td>{{ $data->User->username ?? '' }}</td>
                                        <td>{{ $data->withdraw_method ?? 'N/A' }}</td>
                                        <td>{{ number_format($displayAmount, 4) }}</td>
                                        <td>{{ number_format($displayCharges, 4) }}</td>
                                        <td>{{ $displayCurrency }}</td>
                                        <td>{{ $data->account_type ?? optional($data->accounts)->account_type ?? 'N/A' }}</td>
                                        <td>{{ str_replace('_', ' ', optional($data->accounts)->bank_name ?? 'n/a') }}</td>
                                        <td>{{ optional($data->accounts)->account_title ?? 'n/a' }}</td>
                                        <td>{{ $data->account_number ?? optional($data->accounts)->account_number ?? 'N/A' }}</td>
                                        <td><span class="badge bg-success">{{ $data->status }}</span></td>
                                        <td>{{ $data->created_at }}</td>
                                        <td>
                                            <div class="action-cell">
                                                @php
                                                    $grossAmount = (float) $data->amount + (float) $data->charges;
                                                    $rejectModalAmountUsd = (($data->currency ?? 'USD') === 'PKR')
                                                        ? ($grossAmount / 270)
                                                        : $grossAmount;
                                                @endphp
                                                <a href="{{ route('admin.verify.withdraw', $data->id) }}"
                                                    onclick="confirmation(event)" class="btn btn-info">
                                                    Verify
                                                </a>

                                                <a class="btn btn-outline-danger rejectBtn" data-id="{{ $data->id }}"
                                                    data-amount="{{ number_format($rejectModalAmountUsd, 2) }}"
                                                    data-action="{{ route('admin.reject.withdraw') }}">
                                                    <i class="fas fa-ban"></i> Reject
                                                </a>
                                            </div>
                                        </td>

                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>



        <!-- Rejected Model -->
        <div class="modal fade" id="rejectedModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Reject Withdraw Confirmation</h5><button
                            class="btn btn-close p-1" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="" method="post">
                            @csrf
                            <input type="hidden" name="id" id="depositId">
                            <p>@lang('Are you sure to') <span class="font-weight-bold">@lang('reject')</span> $<span
                                    class="font-weight-bold withdraw-amount text-success"></span> @lang('Withdraw') <span
                                    class="font-weight-bold withdraw-user"></span>?</p>

                            <div class="form-group">
                                <label class="font-weight-bold mt-2">@lang('Reason for Rejection')</label>
                                <textarea name="message" id="message" placeholder="Reason for Rejection" class="form-control" rows="5"></textarea>
                            </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-outline-primary" type="submit">Submit</button>
                        <button class="btn btn-outline-warning" type="button" data-bs-dismiss="modal">Cancel</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- CSV Download Model -->
        <div class="modal fade" id="downloadCsv" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Download CSV</h5><button class="btn btn-close p-1"
                            type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('admin.withdrawal.download') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">From</label>
                                        <input type="date" class="form-control" name="from" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">To</label>
                                        <input type="date" class="form-control" name="to" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="">Status</label>
                                <select name="status" id="" required class="form-select">
                                    <option value="pending">Pending</option>
                                    <option value="approved">Approved</option>
                                    <option value="cancel">Rejected</option>
                                    <option value="proccess">Verified</option>
                                    <option value="paid">Paid</option>
                                </select>
                            </div>
                    </div>
                    <div class="modal-footer">
                        <input type="submit" value="Download" name="all" class="btn btn-primary btn-sm">
                        <button class="btn btn-outline-warning" type="button" data-bs-dismiss="modal">Cancel</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>


        <!-- add withdraw Model -->
        <div class="modal fade" id="addWithdraw" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Add Withdraw</h5><button class="btn btn-close p-1"
                            type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('admin.add.withdraw') }}" method="post">
                            @csrf
                            <fieldset class="mt-3 input-fill">
                                <label class="form-label" for="">Username</label>
                                <input type="text" id="username" class="form-control " name="username"
                                    value="">
                                <div id="username-error" style="color: red; display: none;">
                                    <p>No user found with that username. Please try again.</p>
                                </div>
                            </fieldset>
                            <fieldset class="mt-3 input-fill">
                                <label class="form-label" for="">Balance Type</label>
                                <select name="withdraw_method" class="form-select " id="withdraw-method-admin" required>
                                    <option selected="" disabled="" value="">Choose...</option>
                                    <option value="task-earning">Task Earning Balance</option>
                                    <option value="profit-balance">Profit Balance</option>
                                    <option value="level-income">Level Income</option>
                                    <option value="spread-income">Spread Income</option>
                                    <option value="rank-reward">Rank Reward</option>
                                </select>

                            </fieldset>

                            <fieldset class="mt-3">
                                <label class="form-label" for="current-balance">Current Amount</label>
                                <input type="text" class="form-control" id="current-balance"
                                    placeholder="Select balance type to view current amount" value="" readonly>
                            </fieldset>


                            <fieldset class="mt-3">
                                <label class="form-label" for="">Amount</label>
                                <input type="text" class="form-control" id="amount" placeholder="Enter Amount"
                                    value="" name="amount" required>
                                <small class="text-danger">NOTE! 5% fee deducted on every transaction.</small>
                            </fieldset>

                            <fieldset class="mt-3">
                                <label class="form-label " for="">Payment Method</label>
                                <select name="account_type" class="form-select text-danger" id="payment-method" required>


                                </select>
                            </fieldset>
                            <div class="table-responsive">
                                <table class="table table-dark mt-3" id="payment-method-details">
                                    <thead class="thead-dark">
                                        <tr>
                                            <th>Type</th>
                                            <th>Account Title</th>
                                            <th>Account Number</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                            <div class="d-flex gap-16 mt-20">
                                <div class="btn-group">
                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Save</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>




        @php
            $reinvestPlans = \App\Models\InvestPlan::orderBy('id')->get();
        @endphp

        <div class="modal fade" id="balanceReinvest" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Withdraw balance → Reinvest</h5>
                        <button class="btn btn-close p-1" type="button" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-muted small mb-3">Deducts the chosen balance, records a
                            <strong>paid</strong> withdrawal, and creates an <strong>approved</strong> investment.
                            Amount is USD. <strong class="text-warning">5% fee is deducted from the remaining balance after reinvest.</strong>
                            <strong>Plan minimum amounts do not apply</strong> here — any positive amount up to available balance.</p>
                        <form action="{{ route('admin.reinvest.from.balance') }}" method="post"
                            id="reinvest-balance-form">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" id="reinvest-username" class="form-control" required
                                    placeholder="Exact username — loads available balances">
                                <small id="reinvest-user-hint" class="text-muted"></small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Balance type</label>
                                <select name="balance_source" id="reinvest-balance-source" class="form-select" required>
                                    <option value="" disabled selected>Choose...</option>
                                    <option value="task-earning">Task earning balance</option>
                                    <option value="profit-balance">Profit balance</option>
                                    <option value="level-income">Level income</option>
                                    <option value="spread-income">Spread income</option>
                                    <option value="rank-reward">Rank reward</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-info" for="reinvest-available-balance">Available balance
                                    (USD)</label>
                                <input type="text" id="reinvest-available-balance" class="form-control bg-dark text-info"
                                    readonly placeholder="Enter username — then picks balance type">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Amount (USD)</label>
                                <input type="number" step="0.01" min="0.01" name="amount" id="reinvest-amount"
                                    class="form-control" required placeholder="≤ available">
                                <small class="text-muted">Must not exceed available balance for this type.</small>
                            </div>

                            <div id="reinvest-fee-breakdown" class="mb-3 d-none">
                                <div class="card bg-dark border-secondary">
                                    <div class="card-body py-2 px-3">
                                        <div class="d-flex justify-content-between text-muted small">
                                            <span>Reinvest Amount</span>
                                            <span id="rb-reinvest-amount">$0.00</span>
                                        </div>
                                        <div class="d-flex justify-content-between text-muted small mt-1">
                                            <span>Remaining Balance</span>
                                            <span id="rb-remaining">$0.00</span>
                                        </div>
                                        <div class="d-flex justify-content-between text-warning small mt-1">
                                            <span>Fee (5% of remaining)</span>
                                            <span id="rb-fee">$0.00</span>
                                        </div>
                                        <hr class="border-secondary my-1">
                                        <div class="d-flex justify-content-between text-danger fw-bold small">
                                            <span>Total Deducted</span>
                                            <span id="rb-total">$0.00</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Invest plan</label>
                                <select name="plan_id" class="form-select" required>
                                    <option value="" disabled selected>Select plan…</option>
                                    @foreach ($reinvestPlans as $p)
                                        <option value="{{ $p->id }}">{{ $p->name }} (ID {{ $p->id }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Promo code (optional)</label>
                                <input type="text" name="promo_code" class="form-control" maxlength="64"
                                    placeholder="Leave blank if none">
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">Deduct &amp; reinvest</button>
                                <button type="button" class="btn btn-outline-secondary"
                                    data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- add withdraw Model -->
        <div class="modal fade" id="p2ptransfer" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">P2P Wallet Transfer</h5><button
                            class="btn btn-close p-1" type="button" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('admin.wallet.transfer') }}" method="post">
                            @csrf

                            <fieldset class="mt-3 input-fill">
                                <label class="form-label" for="">Username</label>
                                <input type="text" id="user" class="form-control " name="username"
                                    value="">
                                <div id="user-error" style="color: red; display: none;">
                                    <p>No user found with that username. Please try again.</p>
                                </div>
                            </fieldset>

                            <fieldset class="mt-3 input-fill">
                                <label class="form-label" for="">Balance Type</label>
                                <select name="withdraw_method" class="form-select " id="withdraw-method" required>
                                    <option selected="" disabled="" value="">Choose...</option>
                                    <option value="task-earning">Task Earning Balance</option>
                                    <option value="profit-balance">Profit Balance</option>
                                    <option value="level-income">Level Income</option>
                                </select>
                            </fieldset>

                            <fieldset class="mt-3">
                                <label class="form-label" for="">Amount</label>
                                <input type="text" class="form-control" id="amount" placeholder="Enter Amount"
                                    value="" name="amount" required>
                            </fieldset>

                            <div class="d-flex gap-16 mt-20">
                                <div class="btn-group mt-3">
                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Save</button>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>

    @endsection
    @section('js')
        <script>
            "use strict";
            $(document).on("click", ".rejectBtn", function(e) {
                var modal = $('#rejectedModal');
                modal.find('form').attr('action', $(this).data('action'));
                $('#depositId').val($(this).data('id'));
                modal.find('.withdraw-amount').text($(this).data('amount'));
                modal.find('.withdraw-user').text($(this).data('username'));
                modal.modal('show');
            });
        </script>
        <script>
            let userBalances = {};

            function updateCurrentBalance() {
                const selectedBalanceType = $('#withdraw-method-admin').val();
                const currentAmount = userBalances[selectedBalanceType] ?? '';

                if (currentAmount === '') {
                    $('#current-balance').val('');
                    return;
                }

                $('#current-balance').val(Number(currentAmount).toFixed(4));
            }

            $('#username').on('input', function() {
                var username = $(this).val().trim();

                userBalances = {};
                $('#current-balance').val('');
                $('#payment-method-details tbody').html('');
                $('#payment-method').empty().append(
                    '<option selected="" disabled="" value="">Choose...</option>');

                if (username.length < 3) {
                    return;
                }

                $.ajax({
                    url: "{{ route('admin.withdraw.search.account') }}",
                    method: 'GET',
                    data: {
                        username: username
                    },
                    success: function(response) {
                        userBalances = response.balances || {};
                        updateCurrentBalance();

                        if (response.accounts && response.accounts.length > 0) {
                            $.each(response.accounts, function(index, account) {
                                $('#payment-method').append(
                                    $('<option>', {
                                        value: account.id
                                    }).text(account.account_type)
                                );
                            });
                        } else {
                            $('#payment-method').append('<option value="">No Account found</option>');
                        }
                    }
                });
            });

            $('#withdraw-method-admin').on('change', function() {
                updateCurrentBalance();
            });

            // Balance Reinvest modal — same availability as Add Withdraw (search API)
            let reinvestBalances = {};

            function refreshReinvestAvailable() {
                const type = $('#reinvest-balance-source').val();
                const raw = type ? (reinvestBalances[type] ?? null) : null;
                const avail = raw !== null && raw !== undefined && raw !== '' ? Number(raw) : null;

                $('#reinvest-available-balance').val(
                    avail !== null && !Number.isNaN(avail) ? '$' + avail.toFixed(4) + ' USD' : ''
                );
                const $amt = $('#reinvest-amount');
                if (avail !== null && !Number.isNaN(avail) && avail > 0) {
                    $amt.attr('max', avail.toFixed(2));
                } else {
                    $amt.removeAttr('max');
                }
                updateReinvestFeeBreakdown();
            }

            function updateReinvestFeeBreakdown() {
                const type = $('#reinvest-balance-source').val();
                const raw = type ? (reinvestBalances[type] ?? null) : null;
                const avail = raw !== null && raw !== undefined && raw !== '' ? Number(raw) : NaN;
                const amt = parseFloat(String($('#reinvest-amount').val()).replace(',', '.'));

                if (!Number.isNaN(avail) && !Number.isNaN(amt) && amt > 0 && amt <= avail) {
                    const remaining = avail - amt;
                    const fee = Math.round(amt * 0.05 * 100) / 100;
                    const total = amt + fee;
                    $('#rb-reinvest-amount').text('$' + amt.toFixed(2));
                    $('#rb-remaining').text('$' + remaining.toFixed(2));
                    $('#rb-fee').text('$' + fee.toFixed(2));
                    $('#rb-total').text('$' + total.toFixed(2));
                    $('#reinvest-fee-breakdown').removeClass('d-none');
                } else {
                    $('#reinvest-fee-breakdown').addClass('d-none');
                }
            }

            $('#reinvest-username').on('input', function() {
                const username = $(this).val().trim();
                reinvestBalances = {};
                $('#reinvest-available-balance').val('');
                $('#reinvest-user-hint').text('');
                $('#reinvest-amount').removeAttr('max');
                refreshReinvestAvailable();

                if (username.length < 3) {
                    return;
                }

                $.ajax({
                    url: "{{ route('admin.withdraw.search.account') }}",
                    method: 'GET',
                    data: {
                        username: username
                    },
                    success: function(response) {
                        if (response.error !== undefined && response.balances === undefined) {
                            $('#reinvest-user-hint').text('User not found.').css('color', '#f88');
                            reinvestBalances = {};
                            refreshReinvestAvailable();
                            return;
                        }
                        reinvestBalances = response.balances || {};
                        $('#reinvest-user-hint').text('Balances loaded.').css('color', '#8f8');
                        refreshReinvestAvailable();
                    },
                    error: function() {
                        $('#reinvest-user-hint').text('Could not load balances.').css('color', '#f88');
                    }
                });
            });

            $('#reinvest-balance-source').on('change', function() {
                refreshReinvestAvailable();
            });

            $('#reinvest-amount').on('input', function() {
                updateReinvestFeeBreakdown();
            });

            $('#balanceReinvest').on('shown.bs.modal', function() {
                reinvestBalances = {};
                $('#reinvest-balance-form')[0].reset();
                $('#reinvest-available-balance').val('');
                $('#reinvest-user-hint').text('');
                $('#reinvest-amount').removeAttr('max');
                $('#reinvest-fee-breakdown').addClass('d-none');
            });

            $('#reinvest-balance-form').on('submit', function(e) {
                const type = $('#reinvest-balance-source').val();
                if (!type) {
                    return;
                }
                const avail = reinvestBalances[type] !== undefined ? Number(reinvestBalances[type]) : NaN;
                const amt = parseFloat(String($('#reinvest-amount').val()).replace(',', '.'));
                if (!Number.isNaN(avail) && !Number.isNaN(amt) && amt > avail + 1e-6) {
                    e.preventDefault();
                    alert('Amount cannot exceed available balance: $' + avail.toFixed(4));
                }
            });
        </script>

        <script>
            $(document).ready(function() {
                $('#payment-method').on('change', function() {
                    var paymentMethodId = $(this).val();
                    $.ajax({
                        type: 'GET',
                        url: '/get-payment-method-details/' + paymentMethodId,
                        success: function(data) {
                            var html = '';
                            html += '<tr>';
                            if (data.account_type == 'bank') {
                                html += '<td>' + data.bank_name + '</td>';
                            } else {
                                html += '<td>' + data.account_type + '</td>';
                            }
                            html += '<td>' + data.account_title + '</td>';
                            html += '<td>' + data.account_number + '</td>';
                            html += '</tr>';
                            $('#payment-method-details tbody').html(html);
                        }
                    });
                });
            });
        </script>
        <script>
            $(document).ready(function() {

                $('#pendingWithdrawTable').DataTable({
                    "pageLength": 10,
                    "lengthMenu": [10, 25, 50, 100],
                    "ordering": true,
                    // Default: show latest (highest ID) first
                    "order": [
                        [0, 'desc']
                    ],
                    "dom": "<'row mb-3'<'col-sm-6'l><'col-sm-6 d-flex justify-content-end'f>>" +
                        "t" +
                        "<'row mt-3'<'col-sm-6'i><'col-sm-6 d-flex justify-content-end'p>>",

                    "initComplete": function() {
                        $('.dataTables_wrapper').addClass('datatable-dark');
                    }
                });

            });
        </script>

    @endsection
