@extends('layouts.admin')
@section('title', 'Approved Deposits')
@section('content')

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

        /* =========================================
                               UNIVERSAL FIX — NO LINE BREAK IN COLUMNS
                            ========================================= */
        /* Prevent Title Column from breaking into multiple lines */
        table td:nth-child(13),
        table th:nth-child(13) {
            white-space: nowrap !important;
            max-width: 300px;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }
    </style>

    <div class="content">

        <div class="mb-9">
            <div class="row g-3 mb-4">
                <div class="col-auto">
                    <h2 class="mb-0">Approved Deposits</h2>
                </div>
            </div>
            <div class="btn-group me-2">
                <a href="{{ route('admin.pending.deposits') }}" class="btn btn-custom">Pending</a>
                <a href="{{ route('admin.approved.deposits') }}" class="btn btn-custom">Approved</a>
                <a href="{{ route('admin.rejected.deposits') }}" class="btn btn-custom">Rejected</a>
            </div>

            <div class="te-panel">
                <div class="">
                    <div class="table-responsive">
                        <table class="table te-table align-middle mb-0" id="deposit-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>trx</th>
                                    <th>Username</th>
                                    <th>Type</th>
                                    <th>Currency</th>
                                    <th>Rate</th>
                                    <th>Amount</th>
                                    <th>Payment Method</th>
                                    <th>Transaction Id</th>
                                    <th>Status</th>
                                    <th>Attachment</th>
                                    <th>Type</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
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
                        <h5 class="modal-title" id="exampleModalLabel">Reject Deposit Confirmation</h5><button
                            class="btn btn-close p-1" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="" method="post">
                            @csrf
                            <input type="hidden" name="id" id="depositId">
                            <p>@lang('Are you sure to') <span class="font-weight-bold">@lang('reject')</span> $<span
                                    class="font-weight-bold withdraw-amount text-success"></span> @lang('Deposit of') <span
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
            $('.rejectBtn').on('click', function() {
                var modal = $('#rejectedModal');
                modal.find('form').attr('action', $(this).data('action'));
                $('#depositId').val($(this).data('id'));
                modal.find('.withdraw-amount').text($(this).data('amount'));
                modal.find('.deposit-user').text($(this).data('username'));
                modal.modal('show');
            });
        </script>
        <script>
            $(document).ready(function() {
                $('#deposit-table').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: '{{ route('admin.deposits.approved.ajax') }}',
                    order: [
                        [12, 'desc']
                    ], // Sort by date column
                    columns: [{
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'trx',
                            name: 'trx'
                        },
                        {
                            data: 'username',
                            name: 'user.username'
                        },
                        {
                            data: 'detail',
                            name: 'detail'
                        },
                        {
                            data: 'currency',
                            name: 'currency'
                        },
                        {
                            data: 'rate',
                            name: 'rate'
                        },
                        {
                            data: 'amount',
                            name: 'amount'
                        },
                        {
                            data: 'payment_method',
                            name: 'payment_method'
                        },
                        {
                            data: 'trans_id',
                            name: 'trans_id'
                        },
                        {
                            data: 'status_badge',
                            name: 'status',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'attachment_btn',
                            name: 'attachment',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'deposit_type',
                            name: 'deposit_type'
                        },
                        {
                            data: 'created_at',
                            name: 'created_at'
                        }
                    ],
                    // order: [
                    //     [10, 'desc']
                    // ]   
                });
            });
        </script>
    @endsection
