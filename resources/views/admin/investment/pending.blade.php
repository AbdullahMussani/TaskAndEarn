@extends('layouts.admin')
@section('title', 'Pending Investments')
@section('content')
    <style>
        /* Date input ke calendar icon ko visible banao */
input[type="date"]::-webkit-calendar-picker-indicator {
    filter: invert(1);
}
/* Ya specific styling */
input[type="date"]::-webkit-calendar-picker-indicator {
    filter: invert(1); /* Icon ko white kar dega */
    cursor: pointer;
}

/* Firefox ke liye */
input[type="date"]::-moz-calendar-picker-indicator {
    filter: invert(1);
    cursor: pointer;
}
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
    </style>

    <style>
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

        .btn-group {
            display: flex;
            gap: 10px;
            /* Adds a gap between the buttons */
            margin-top: 20px;
            margin-bottom: 20px;
        }
    </style>


    <div class="content">

        <div class="mb-9">
            <div class="row g-3 mb-4">
                <div class="col-auto">
                    <h2 class="mb-0">Pending investments</h2>
                </div>
            </div>
            <div class="btn-group me-2">
                <a href="{{ route('admin.pending.investments') }}" class="btn btn-custom">Pending</a>
                <a href="{{ route('admin.approved.investments') }}" class="btn btn-custom">Approved</a>
                <a href="{{ route('admin.rejected.investments') }}" class="btn btn-custom">Rejected</a>
            </div>
            <div class="d-flex flex-wrap gap-2 mb-3">
                <button style="display: flex;" data-bs-toggle="modal" data-bs-target="#investModel" type="button"
                    class="btn btn-custom"><i class="fa fa-plus me-2" style="margin-top:3px;"></i> Add Investment</button>
                <button style="display: flex;" data-bs-toggle="modal" data-bs-target="#deleteInvestByDateModal" type="button"
                    class="btn btn-danger"><i class="fa fa-trash me-2" style="margin-top:3px;"></i> Delete Investment (Date Range)</button>
            </div>

            <div class="te-panel">
                <div class="">
                    <div class="table-responsive">
                        <table id="pendingWithdrawTable" class="table te-table align-middle mb-0">

                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Trx</th>
                                    <th>Username</th>
                                    <th>Plan</th>
                                    <th>Amount</th>
                                    <th>Currency</th>
                                    <th>Rate</th>
                                    <th>Payment Method</th>
                                    <th>Transaction Id</th>
                                    <th>Status</th>
                                    <th>Attachment</th>
                                    <th>Type</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($investments as $data)
                                    <tr>
                                        <td>{{ $data->id }}</td>
                                        <td>{{ $data->trx }}</td>
                                        <td>{{ $data->user->username ?? '' }}</td>
                                        <td>{{ $data->investPlan->name ?? 'N/A' }}</td>
                                        <td>{{ number_format($data->amount, 3) }}</td>
                                        <td>{{ $data->currency ?? '' }}</td>
                                        <td>{{ $data->rate ?? '' }}</td>
                                        <td>{{ $data->payment_method ?? '' }}</td>
                                        <td>{{ $data->trans_id ?? '' }}</td>
                                        @if ($data->status == 'pending')
                                            <td><span class="badge bg-primary">Pending</span></td>
                                        @elseif($data->status == 'cancel')
                                            <td><span class="badge bg-danger">Cancel</span></td>
                                        @elseif($data->status == 'approved')
                                            <td><span class="badge bg-success">Approved</span></td>
                                        @else
                                            <td><span class="badge bg-warning">{{ $data->status }}</span></td>
                                        @endif

                                        @if ($data->attachment_data)
                                            <td>
                                                <button class="btn btn-sm btn-primary view-image" data-bs-toggle="modal"
                                                    data-bs-target="#imageModal"
                                                    data-image="{{ route('attachment.investment', $data->id) }}"
                                                    style="cursor: pointer; font-size: 20px;"><i
                                                        class="fa fa-eye "></i></button>
                                            </td>
                                        @else
                                            <td>N/A</td>
                                        @endif
                                        <td><span class="badge bg-primary">{{ $data->invest_type }}</span></td>

                                        <td>{{ $data->created_at }}</td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="{{ route('admin.invest.approve', $data->id) }}"
                                                    onclick="confirmation(event)" class="btn btn-success"><i
                                                        class="fa-solid fa-check-circle"></i> Approved</a>
                                                <a class="btn btn-outline-danger btn-sm rejectBtn"
                                                    data-id="{{ $data->id }}"
                                                    data-username="{{ $data->user->username }}"
                                                    data-amount="{{ number_format($data->amount, 2) }}"
                                                    data-action="{{ route('admin.invest.reject') }}"> <i
                                                        class="fas fa-ban"></i> Reject</a>
                                                <a class="btn btn-outline-primary btn-sm editBtn"
                                                    data-id="{{ $data->id }}" data-transid="{{ $data->trans_id }}"
                                                    data-user="{{ $data->user->username }}"
                                                    data-amt="{{ number_format($data->amount, 2) }}"
                                                    data-createdat="{{ $data->created_at ?? '' }}"
                                                    data-route="{{ route('admin.invest.update', $data->id) }}"> <i
                                                        class="fas fa-pencil"></i> Edit</a>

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
                        <h5 class="modal-title" id="exampleModalLabel">Reject Investment Confirmation</h5><button
                            class="btn btn-close p-1" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="" method="post">
                            @csrf
                            <input type="hidden" name="id" id="depositId">
                            <p>@lang('Are you sure to') <span class="font-weight-bold">@lang('reject')</span> $<span
                                    class="font-weight-bold withdraw-amount text-success"></span> @lang('Investment of') <span
                                    class="font-weight-bold deposit-user"></span>?</p>

                            <div class="form-group">
                                <label class="font-weight-bold mt-2">@lang('Reason for Rejection')</label>
                                <textarea name="admin_feedback" required id="message" placeholder="Reason for Rejection" class="form-control"
                                    rows="5"></textarea>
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

        <!-- edit deposit -->
        <!-- Rejected Model -->
        <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Edit Investment</h5><button class="btn btn-close p-1"
                            type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="" method="post">
                            @csrf
                            <input type="hidden" name="id" id="depositId">

                            <div class="form-group">
                                <label class="font-weight-bold mt-2">@lang('Username')</label>
                                <input type="text" readonly class="form-control deposit-user" name="username"
                                    value="" required>

                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold mt-2">@lang('Amount') <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control deposit-amt" name="amount" value=""
                                    required>
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold mt-2">@lang('Transaction Id') <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control deposit-transid" name="trans_id"
                                    value="" required>
                            </div>

                            <fieldset class="mt-2 input-fill">
                                <label class="" for="">Payment Method <span
                                        class="text-danger">*</span></label>
                                <select name="payment_method" class="form-select text-success" id="payment-method"
                                    required>
                                    <option selected="" disabled="" value="">Choose...</option>
                                    <option value="bank-transfer">Bank Transfer</option>
                                    <option value="usdt-wallet">USDT Wallet</option>
                                    <option value="cash">Cash</option>
                                    <option value="reward">Reward</option>
                                </select>
                            </fieldset>

                            <div class="form-group">
                                <label class="font-weight-bold mt-2">Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control " id="date" name="created_at"
                                    value="" required>
                                <small class="text-muted d-block mt-1">10% cashback eligibility uses this date — offer window 3–12 April 2026 (inclusive).</small>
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
                                    <option value="paid">Paid</option>
                                </select>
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



        <!-- Delete investments by date range -->
        <div class="modal fade" id="deleteInvestByDateModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Delete Investment (Date Range)</h5>
                        <button class="btn btn-close p-1" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('admin.investment.delete.by.date') }}" method="post"
                            onsubmit="return confirm('Delete ALL investments for this user between the selected dates? Related profit, level bonus and spread rows will also be removed. This cannot be undone.');">
                            @csrf
                            <fieldset class="mt-2 input-fill">
                                <label>Username <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="username" required>
                            </fieldset>
                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <fieldset class="input-fill">
                                        <label>From <span class="text-danger">*</span></label>
                                        <input type="date" name="from" class="form-control" required>
                                    </fieldset>
                                </div>
                                <div class="col-md-6">
                                    <fieldset class="input-fill">
                                        <label>To <span class="text-danger">*</span></label>
                                        <input type="date" name="to" class="form-control" required>
                                    </fieldset>
                                </div>
                            </div>
                            <small class="text-danger d-block mt-2">
                                Deletes every investment for this user whose <strong>created date</strong> is between From and To (inclusive), plus linked profit / level bonus / spread records.
                            </small>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-danger" type="submit">Delete</button>
                        <button class="btn btn-outline-warning" type="button" data-bs-dismiss="modal">Cancel</button>
                    </div>
                        </form>
                </div>
            </div>
        </div>

        <!-- add Investment -->
        <!-- Rejected Model -->
        <div class="modal fade" id="investModel" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Add Investment</h5><button
                            class="btn btn-close p-1" type="button" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('admin.add.investment') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <fieldset class="mt-2  input-fill">
                                <label class="" for="">Username <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" value=""
                                    name="username" id="admin-invest-username" required>
                            </fieldset>

                            <fieldset class="mt-2 input-fill">
                                <label>Investment Plan <span class="text-danger">*</span></label>
                                <select name="plan_id" class="form-select text-success" id="plan" required>
                                    <option selected="" disabled="" value="">Choose Plan...</option>
                                    @foreach ($investPlans as $data)
                                        @continue((int) $data->id === 6)
                                        <option value="{{ $data->id }}">{{ $data->name }}</option>
                                    @endforeach
                                </select>
                            </fieldset>

                            <fieldset class="mt-2 input-fill">
                                <label>Promo <span class="text-muted">(optional)</span></label>
                                <select name="promo_code" id="promo-code-select" class="form-select text-success">
                                    <option value="">No Promo</option>
                                    @foreach ($adminSelectablePromos ?? [] as $opt)
                                        <option value="{{ $opt['code'] }}">{{ $opt['title'] }}</option>
                                    @endforeach
                                </select>
                                <small id="promo-lock-note" class="text-muted d-block mt-1"></small>
                            </fieldset>


                            <fieldset class="mt-2 input-fill">
                                <label>Currency <span class="text-danger">*</span></label>
                                <select name="currency" class="form-select text-success" id="currency" required>
                                    <option value="PKR">PKR</option>
                                    <option value="USD">USD</option>
                                </select>
                            </fieldset>

                            <fieldset class="mt-2  input-fill">
                                <label class="" for="">Amount <span
                                        class="text-danger currAmt"></span></label>
                                <input type="text" class="form-control" id="display-amount" value=""
                                    name="amount" required>
                                <small class="text-muted d-block mt-1">Amount (PKR or USD) picks the <strong>highest</strong> plan you qualify for (e.g. 24,000 PKR → Bronze, 26,000 PKR → Silver). Each plan enforces its own minimum from the database; amounts below that are raised automatically.</small>
                            </fieldset>
                            <p class="text-danger" id="result"></p>


                            <fieldset class="mt-2 input-fill">
                                <label class="" for="">Payment Method <span
                                        class="text-danger">*</span></label>
                                <select name="payment_method" class="form-select text-success" id="payment-method"
                                    required>
                                    <option selected="" disabled="" value="">Choose...</option>
                                    <option value="bank-transfer">Bank Transfer</option>
                                    <option value="usdt-wallet">USDT Wallet</option>
                                    <option value="cash">Cash</option>
                                    <option value="reward">reward</option>
                                </select>
                            </fieldset>

                            <div class="text-success mt-2" id="bank-details" style="display:none;">
                                <p>Bank Name: Faisal Bank</p>
                                <p>Account Title: Task Media Management </p>
                                <p>Account Number: 3316301000003830</p>
                                <p>IBAN: PK73FAYS3316301000003830</p>
                            </div>

                            <div class="text-success mt-2" id="usdt-wallet-details" style="display:none;">
                                <p>USDT Wallet Address: TE7Am7swdEnBUr9H1TFLfAfskbYZwkwKuM</p>
                            </div>

                            <fieldset class="mt-2 input-fill">
                                <label for="">Transaction ID <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" placeholder="Enter Transaction ID"
                                    value="" name="trans_id" required>
                            </fieldset>


                            <fieldset class="mt-4 input-upload up-lg">
                                <label for="">Proof <span class="text-danger">*</span></label>
                                <span class="icon icon-upload2"></span>
                                <input type="file" name="attachment" class="upload-file">
                            </fieldset>

                            <!-- <fieldset class="mt-3 input-fill">
                                <label for="">Offer <span class="text-danger">*</span></label>
                                <small class="text-muted d-block mb-2">2L–5L par <strong>CashBack</strong> ya <strong>iPhone Promo</strong>
                                    dono; chhoti amount par sirf <strong>iPhone Promo</strong>.</small>
                                <div class="mt-2">
                                    <div class="form-check" id="cashback_offer_option">
                                        <input class="form-check-input" type="radio" name="offer_type" id="offer_cashback"
                                            value="cashback">
                                        <label class="form-check-label" for="offer_cashback">CashBack</label>
                                    </div>
                                    <div class="form-check" id="iphone_promo_option">
                                        <input class="form-check-input" type="radio" name="offer_type" id="offer_iphone_promo"
                                            value="iphone_promo">
                                        <label class="form-check-label" for="offer_iphone_promo">iPhone Promo</label>
                                    </div>
                                </div>
                            </fieldset> -->
                            

                            <fieldset class="mt-3 input-fill">
                                <label for="">Investment Type <span class="text-danger">*</span></label>
                                <select name="type" id="" class="form-select" required>
                                    <option value="real">Real</option>
                                    <option value="gift">Gift</option>
                                </select>
                            </fieldset>


                            <fieldset class="mt-2 input-fill">
                                <label for="">Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control " placeholder="" value=""
                                    name="created_at" required>
                                <small class="text-muted d-block mt-1">10% cashback eligibility uses this date — offer window 3–12 April 2026 (inclusive).</small>
                            </fieldset>

                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-outline-primary" type="submit">Submit</button>
                        <button class="btn btn-outline-warning" type="button" data-bs-dismiss="modal">Cancel</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>


        <!-- image Model -->
        <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="imageModalLabel">Attachmant Preview</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                        <img id="modalImage" src="" class="img-fluid" alt="Preview">
                    </div>
                </div>
            </div>
        </div>
    @endsection
    @section('js')

        <script>
            $(document).ready(function() {
                $(document).on("click", ".view-image", function(e) {
                    e.preventDefault();
                    var imageUrl = $(this).data("image");
                    $("#modalImage").attr("src", imageUrl);
                    $("#imageModal").modal("show");
                });
            });
        </script>
        <script>
            "use strict";
            $(document).on("click", ".rejectBtn", function(e) {

                var modal = $('#rejectedModal');
                modal.find('form').attr('action', $(this).data('action'));
                $('#depositId').val($(this).data('id'));
                modal.find('.withdraw-amount').text($(this).data('amount'));
                modal.find('.deposit-user').text($(this).data('username'));
                modal.modal('show');
            });
        </script>
        <script>
            "use strict";
            $(document).on("click", ".editBtn", function(e) {

                var modal = $('#editModal');
                modal.find('form').attr('action', $(this).data('route'));
                $('#depositId').val($(this).data('id'));
                modal.find('.deposit-amt').val($(this).data('amt'));
                modal.find('.deposit-user').val($(this).data('user'));
                modal.find('.deposit-transid').val($(this).data('transid'));
                modal.find('#date').val($(this).data('createdat'));
                modal.modal('show');
            });
        </script>

        <script>
            $(document).ready(function() {
                let promoLockRequest = null;
                const $investModal = $('#investModel');
                const $username = $investModal.find('input[name="username"]');
                const $promoSelect = $investModal.find('select[name="promo_code"]');
                const $promoNote = $investModal.find('#promo-lock-note');
                const defaultPromoHtml = $promoSelect.html();

                function resetPromoSelect() {
                    $promoSelect.prop('disabled', false);
                    $promoSelect.html(defaultPromoHtml);
                    $promoNote.text('');
                }

                function setPromoLoading() {
                    $promoSelect.prop('disabled', true);
                    $promoSelect.html('<option value="">Checking user promo...</option>');
                    $promoNote.text('Checking promo lock for this user...');
                }

                function lockPromoSelect(code, title) {
                    console.log('[PromoLock] lockPromoSelect', { code: code, title: title });
                    $promoSelect.prop('disabled', true);
                    $promoSelect.html(
                        '<option value="' + code + '" selected>' + title + '</option>'
                    );
                    $promoNote.html('<span class="text-warning"><i class="fa fa-lock me-1"></i>Promo locked: <strong>' + title + '</strong> — user has not yet won this promo.</span>');
                }

                function showPromoWonUnlocked(wonTitle) {
                    console.log('[PromoLock] promoWonUnlocked', { wonTitle: wonTitle });
                    $promoSelect.prop('disabled', false);
                    $promoSelect.html(defaultPromoHtml);
                    $promoNote.html('<span class="text-success"><i class="fa fa-trophy me-1"></i>User has <strong>WON</strong> the previous promo' + (wonTitle ? ' (<em>' + wonTitle + '</em>)' : '') + '. You can now select a new promo.</span>');
                }

                function checkUserPromoLock() {
                    const username = ($username.val() || '').trim();
                    console.log('[PromoLock] checkUserPromoLock start', { username: username });
                    if (!username) {
                        console.log('[PromoLock] empty username, reset');
                        resetPromoSelect();
                        return;
                    }

                    if (promoLockRequest && promoLockRequest.readyState !== 4) {
                        promoLockRequest.abort();
                    }

                    setPromoLoading();
                    promoLockRequest = $.ajax({
                        type: 'GET',
                        url: "{{ route('admin.investment.user.promo.lock') }}",
                        data: { username: username },
                        success: function(res) {
                            console.log('[PromoLock] AJAX success', res);
                            if (res && res.found) {
                                if (res.locked && res.promo_code && res.new_round) {
                                    // New cycle of same promo after a win
                                    $promoSelect.prop('disabled', true);
                                    $promoSelect.html('<option value="' + res.promo_code + '" selected>' + (res.promo_title || res.promo_code) + ' (New Round)</option>');
                                    $promoNote.html('<span class="text-info"><i class="fa fa-rotate-right me-1"></i>User won this promo and has <strong>re-selected</strong> it. New round active: <strong>' + (res.promo_title || res.promo_code) + '</strong></span>');
                                } else if (res.locked && res.promo_code) {
                                    lockPromoSelect(res.promo_code, res.promo_title || res.promo_code);
                                } else if (res.won && !res.locked) {
                                    showPromoWonUnlocked(res.promo_title || null);
                                } else {
                                    resetPromoSelect();
                                }
                            } else {
                                console.log('[PromoLock] user not found or unlocked, reset');
                                resetPromoSelect();
                            }
                        },
                        error: function(xhr, status, err) {
                            console.error('[PromoLock] AJAX error', { status: status, err: err, response: xhr ? xhr.responseText : null });
                            $promoSelect.prop('disabled', true);
                            $promoSelect.html('<option value="">Unable to verify promo lock</option>');
                            $promoNote.text('Could not verify promo lock right now. Please reopen modal and try again.');
                        }
                    });
                }

                $username.on('input change blur', function() {
                    checkUserPromoLock();
                });

                $investModal.on('shown.bs.modal', function() {
                    checkUserPromoLock();
                    setTimeout(checkUserPromoLock, 250);
                });

                $investModal.on('hidden.bs.modal', function() {
                    resetPromoSelect();
                });

                @php
                    $diamondPlusPlanId = app(\App\Services\DiamondPlusQualificationService::class)->diamondPlusPlanId();
                @endphp

                const diamondPlusPlanId = {{ (int) $diamondPlusPlanId }};
                const minDiamondPlusPkr = 100000;
                const minDiamondPlusUsd = 370.37; // 100,000 PKR / 270
                const planThresholds = @json($planThresholds ?? []);

                var exchangeRate = 270;
                var cashbackAllowedAmounts = [200000, 300000, 400000, 500000]; // 2L/3L/4L/5L in PKR
                var offerTierCashback = null; // null = first sync; true/false = preserve radios while same class
                var lastCurrency = null;

                function syncOfferOptionsFromPKR(pkrAmount) {
                    $('#iphone_promo_option').show();
                    $('#cashback_offer_option').show();

                    var p = parseFloat(pkrAmount);
                    if (isNaN(p)) {
                        $('#offer_cashback').prop('disabled', false).prop('checked', true);
                        $('#offer_iphone_promo').prop('disabled', true).prop('checked', false);
                        offerTierCashback = null;
                        return;
                    }
                    var normalisedAmount = Math.round(p / 100000) * 100000;
                    var isCashbackTier = cashbackAllowedAmounts.includes(normalisedAmount);

                    if (isCashbackTier) {
                        $('#offer_cashback').prop('disabled', false);
                        $('#offer_iphone_promo').prop('disabled', false);
                        if (offerTierCashback !== true) {
                            $('#offer_cashback').prop('checked', true);
                            $('#offer_iphone_promo').prop('checked', false);
                        }
                        offerTierCashback = true;
                    } else {
                        $('#offer_iphone_promo').prop('disabled', false).prop('checked', true);
                        $('#offer_cashback').prop('disabled', true).prop('checked', false);
                        offerTierCashback = false;
                    }
                }

                function resyncOfferFromAmountField() {
                    var raw = $('#display-amount').val();
                    var cur = $('#currency').val();
                    var p = NaN;
                    if (raw !== '' && raw !== undefined && raw !== null) {
                        var amt = parseFloat(raw);
                        if (!isNaN(amt)) {
                            p = cur === 'USD' ? amt * exchangeRate : amt;
                        }
                    }
                    syncOfferOptionsFromPKR(p);
                }

                $('#investModel').on('shown.bs.modal', function() {
                    offerTierCashback = null;
                    lastCurrency = $('#currency').val();
                    var pid = $('#plan').val();
                    if (pid) {
                        $('#plan').trigger('change');
                    } else {
                        resyncOfferFromAmountField();
                    }
                    setTimeout(resyncOfferFromAmountField, 500);
                });

                function amountFieldToPkr() {
                    var raw = parseFloat($('#display-amount').val());
                    if (isNaN(raw)) {
                        return NaN;
                    }
                    return $('#currency').val() === 'USD' ? raw * exchangeRate : raw;
                }

                function resolvePlanIdFromPkr(pkr) {
                    if (!planThresholds.length || isNaN(pkr)) {
                        return null;
                    }
                    var bestMin = -1;
                    var chosenId = planThresholds[0].id;
                    for (var i = 0; i < planThresholds.length; i++) {
                        var row = planThresholds[i];
                        if (pkr + 1e-6 < row.min_pkr) {
                            continue;
                        }
                        if (row.min_pkr > bestMin) {
                            bestMin = row.min_pkr;
                            chosenId = row.id;
                        } else if (row.min_pkr === bestMin && row.id > chosenId) {
                            chosenId = row.id;
                        }
                    }
                    if (bestMin < 0) {
                        return planThresholds[0].id;
                    }
                    return chosenId;
                }

                function applyPlanMinimumFromAjaxResponse(selectedCurrency, data, pid) {
                    var minPkr = parseFloat(data.min_pkr);
                    if (isNaN(minPkr) || minPkr <= 0) {
                        return;
                    }
                    if (pid === diamondPlusPlanId) {
                        minPkr = Math.max(minPkr, minDiamondPlusPkr);
                    }
                    var cur = parseFloat($('#display-amount').val());
                    if (isNaN(cur)) {
                        return;
                    }
                    var pkr = selectedCurrency === 'PKR' ? cur : cur * exchangeRate;
                    if (pkr + 1e-6 >= minPkr) {
                        return;
                    }
                    if (selectedCurrency === 'PKR') {
                        $('#display-amount').val(Math.round(minPkr));
                    } else {
                        $('#display-amount').val((minPkr / exchangeRate).toFixed(2));
                    }
                    $('#result').text('Amount was below this plan’s minimum; adjusted to the minimum for the selected plan.');
                    setTimeout(function() {
                        $('#result').text('');
                    }, 5000);
                }

                let adminPlanPickFromAmount = false;
                let amountToPlanTimer = null;

                $('#plan,#currency').change(function() {
                    var planId = $('#plan').val();
                    if (!planId) {
                        return;
                    }
                    const pid = parseInt(planId, 10);
                    var selectedCurrency = $('#currency').val();
                    var drivenByAmount = adminPlanPickFromAmount;
                    adminPlanPickFromAmount = false;

                    // Currency toggle: convert typed amount for every plan (PKR <-> USD @ 270).
                    if (lastCurrency && selectedCurrency && lastCurrency !== selectedCurrency) {
                        var rawNow = parseFloat($('#display-amount').val());
                        if (!isNaN(rawNow) && rawNow > 0) {
                            if (lastCurrency === 'PKR' && selectedCurrency === 'USD') {
                                $('#display-amount').val((rawNow / exchangeRate).toFixed(2));
                            } else if (lastCurrency === 'USD' && selectedCurrency === 'PKR') {
                                $('#display-amount').val(Math.round(rawNow * exchangeRate));
                            }
                        }
                    }
                    lastCurrency = selectedCurrency;

                    $('#display-amount').removeAttr('readonly');
                    $.ajax({
                        type: 'GET',
                        url: "{{ route('admin.plan.amount') }}",
                        data: {
                            plan_id: planId
                        },
                        success: function(data) {
                            if (!planId) {
                                return;
                            }
                            var defPkr = parseFloat(data.amount);
                            if (isNaN(defPkr)) {
                                defPkr = parseFloat(data.min_pkr) || 0;
                            }
                            var defUsd = parseFloat(data.min_usd);
                            if (isNaN(defUsd) || defUsd <= 0) {
                                defUsd = defPkr > 0 ? defPkr / exchangeRate : 0;
                            }

                            if (selectedCurrency == 'USD') {
                                var currentUsd = parseFloat($('#display-amount').val());
                                if (!drivenByAmount) {
                                    if (pid === diamondPlusPlanId) {
                                        if (isNaN(currentUsd) || currentUsd < minDiamondPlusUsd) {
                                            $('#display-amount').val(minDiamondPlusUsd.toFixed(2));
                                        }
                                    } else if (isNaN(currentUsd) || currentUsd <= 0) {
                                        $('#display-amount').val(defUsd.toFixed(2));
                                    }
                                } else if (pid === diamondPlusPlanId) {
                                    if (isNaN(currentUsd) || currentUsd < minDiamondPlusUsd) {
                                        $('#display-amount').val(minDiamondPlusUsd.toFixed(2));
                                    }
                                }
                                $('.currAmt').text('( USD )');
                                var pkrForOffer = amountFieldToPkr();
                                if (!isNaN(pkrForOffer)) {
                                    syncOfferOptionsFromPKR(pkrForOffer);
                                } else {
                                    syncOfferOptionsFromPKR(defPkr);
                                }
                            } else {
                                var currentPkr = parseFloat($('#display-amount').val());
                                if (!drivenByAmount) {
                                    if (pid === diamondPlusPlanId) {
                                        if (isNaN(currentPkr) || currentPkr < minDiamondPlusPkr) {
                                            $('#display-amount').val(minDiamondPlusPkr);
                                        }
                                    } else if (isNaN(currentPkr) || currentPkr <= 0) {
                                        $('#display-amount').val(defPkr);
                                    }
                                } else if (pid === diamondPlusPlanId) {
                                    if (isNaN(currentPkr) || currentPkr < minDiamondPlusPkr) {
                                        $('#display-amount').val(minDiamondPlusPkr);
                                    }
                                }
                                $('.currAmt').text('( PKR )');
                                var pkrForOffer2 = amountFieldToPkr();
                                if (!isNaN(pkrForOffer2)) {
                                    syncOfferOptionsFromPKR(pkrForOffer2);
                                } else {
                                    syncOfferOptionsFromPKR(defPkr);
                                }
                            }
                            applyPlanMinimumFromAjaxResponse(selectedCurrency, data, pid);
                        },
                        complete: function() {
                            resyncOfferFromAmountField();
                        }
                    });
                });

                $('#display-amount').on('input', function() {
                    clearTimeout(amountToPlanTimer);
                    amountToPlanTimer = setTimeout(function() {
                        var pkr = amountFieldToPkr();
                        if (isNaN(pkr) || pkr <= 0) {
                            return;
                        }
                        var newPid = resolvePlanIdFromPkr(pkr);
                        if (newPid === null) {
                            return;
                        }
                        var curPid = $('#plan').val();
                        if (String(newPid) !== String(curPid)) {
                            adminPlanPickFromAmount = true;
                            $('#plan').val(String(newPid)).trigger('change');
                        }
                    }, 220);
                });

                $('#display-amount').on('blur', function() {
                    clearTimeout(amountToPlanTimer);
                    var pkr = amountFieldToPkr();
                    if (!isNaN(pkr) && pkr > 0) {
                        var newPid = resolvePlanIdFromPkr(pkr);
                        if (newPid !== null && String(newPid) !== String($('#plan').val())) {
                            adminPlanPickFromAmount = true;
                            $('#plan').val(String(newPid)).trigger('change');
                            return;
                        }
                    }
                    var pid = parseInt($('#plan').val(), 10);
                    if (!pid) {
                        return;
                    }
                    var minPkr = 0;
                    for (var j = 0; j < planThresholds.length; j++) {
                        if (planThresholds[j].id === pid) {
                            minPkr = planThresholds[j].min_pkr;
                            break;
                        }
                    }
                    if (pid === diamondPlusPlanId) {
                        minPkr = Math.max(minPkr, minDiamondPlusPkr);
                    }
                    if (minPkr <= 0) {
                        resyncOfferFromAmountField();
                        return;
                    }
                    var cur = $('#currency').val();
                    var amt = parseFloat($('#display-amount').val());
                    if (isNaN(amt)) {
                        resyncOfferFromAmountField();
                        return;
                    }
                    var apkr = cur === 'PKR' ? amt : amt * exchangeRate;
                    if (apkr + 1e-6 < minPkr) {
                        if (cur === 'PKR') {
                            $('#display-amount').val(Math.round(minPkr));
                        } else {
                            $('#display-amount').val((minPkr / exchangeRate).toFixed(2));
                        }
                        $('#result').text('Adjusted to the minimum for the selected plan.');
                        setTimeout(function() {
                            $('#result').text('');
                        }, 4000);
                    }
                    resyncOfferFromAmountField();
                });

                // When admin manually types amount (e.g. for Diamond Plus plan), resync offer options.
                $('#display-amount').on('input change', function() {
                    var currentVal = parseFloat($(this).val());
                    if (isNaN(currentVal)) {
                        return;
                    }

                    var selectedCurrency = $('#currency').val();
                    if (selectedCurrency === 'USD') {
                        syncOfferOptionsFromPKR(currentVal * exchangeRate);
                    } else {
                        syncOfferOptionsFromPKR(currentVal);
                    }
                });

                // Initial sync when modal opens (if values are already selected)
                try {
                    var initPlanId = $('#plan').val();
                    var initCurrency = $('#currency').val();
                    if (initPlanId && initCurrency) {
                        $.ajax({
                            type: 'GET',
                            url: "{{ route('admin.plan.amount') }}",
                            data: { plan_id: initPlanId },
                            success: function(data) {
                                if (initCurrency == 'USD') {
                                    var usdAmount = data.amount / exchangeRate;
                                    syncOfferOptionsFromPKR(usdAmount * exchangeRate);
                                } else {
                                    syncOfferOptionsFromPKR(data.amount);
                                }
                            }
                        });
                    }
                } catch (e) {
                    // silent fail; offer options will sync on next user change
                }
            });
        </script>
        <script>
            $(document).ready(function() {
                $('#payment-method').on('change', function() {
                    var selectedMethod = $(this).val();
                    if (selectedMethod === 'bank-transfer') {
                        $('#bank-details').show();
                        $('#usdt-wallet-details').hide();
                    } else if (selectedMethod === 'usdt-wallet') {
                        $('#bank-details').hide();
                        $('#usdt-wallet-details').show();
                    }
                });
            });
        </script>
        <script>
            $(document).ready(function() {

                $('#pendingWithdrawTable').DataTable({
                    "pageLength": 10,
                    "lengthMenu": [10, 25, 50, 100],
                    "ordering": true,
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
