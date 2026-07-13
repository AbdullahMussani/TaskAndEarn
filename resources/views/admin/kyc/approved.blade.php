@extends('layouts.admin')
@section('title', 'Approved Kyc')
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
custom
    <style>
        /* ============================================
           GLOBAL TABLE FIX FOR APPROVED KYC
        ============================================ */

        #kyc-table td,
        #kyc-table th {
            white-space: nowrap !important;
            vertical-align: middle !important;
        }

        /* Allow full name to wrap normally */
        #kyc-table td:nth-child(3) {
            white-space: normal !important;
        }

        /* Eye button styling */
        .eye-btn {
            height: 36px !important;
            width: 36px !important;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 !important;
            border-radius: 6px !important;
        }

        /* Action cell formatting */
        .action-cell {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .action-cell .btn {
            height: 34px !important;
            padding: 0 12px !important;
            display: flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap !important;
            border-radius: 6px !important;
        }

        .action-cell .btn-outline-danger,
        .action-cell .btn-outline-primary {
            border-width: 2px !important;
        }

        /* Date formatting — date on top, time below */
        .kyc-date {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .kyc-date .date {
            font-weight: 600;
        }

        .kyc-date .time {
            font-size: 12px;
            opacity: 0.7;
        }
    </style>

    <div class="content">

        <div class="mb-9">
            <div class="row g-3 mb-4 mt-2">
                <div class="col-auto">
                    <h2 class="mb-0">Approved Kyc</h2>
                </div>
            </div>
            <div class="btn-group">
                <a href="{{ route('admin.kyc') }}" class="btn btn-custom">Pending</a>
                <a href="{{ route('admin.kyc.approved') }}" class="btn btn-custom">Approved</a>
                <a href="{{ route('admin.kyc.cancel') }}" class="btn btn-custom">Rejected</a>
            </div>

            <div class="te-panel">
                <div class="">
                    <div class="table-responsive">
                        <table class="table te-table align-middle mb-0" id="kyc-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Username</th>
                                    <th>Full Name</th>
                                    <th>Identity Type</th>
                                    <th>Identity Number</th>
                                    <th>From Side</th>
                                    <th>Back Side</th>
                                    <th>Country</th>
                                    <th>City</th>
                                    <th>Status</th>
                                    <th>Created At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                        </table>

                    </div>
                </div>
            </div>
        </div>



        <!-- model  -->
        <!-- Rejected Model -->
        <div class="modal fade" id="rejectedModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Reject Kyc Confirmation</h5><button
                            class="btn btn-close p-1" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="" method="post">
                            @csrf
                            <input type="hidden" name="id" id="kycid">
                            <p>@lang('Are you sure to') <span class="font-weight-bold">@lang('reject')</span><span
                                    class="font-weight-bold withdraw-amount text-success"></span> @lang('Kyc of') <span
                                    class="font-weight-bold kyc-user"></span>?</p>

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
        <!-- front image Model -->
        <div class="modal fade" id="imageModal1" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="imageModalLabel">Front Side Preview</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                        <img id="modalImage1" src="" class="img-fluid" alt="Preview">
                    </div>
                </div>
            </div>
        </div>
        <!-- back image Model -->
        <div class="modal fade" id="imageModal2" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="imageModalLabel">Back Side Preview</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                        <img id="modalImage2" src="" class="img-fluid" alt="Preview">
                    </div>
                </div>
            </div>
        </div>

        <!-- edit kyc -->
        <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Edit KYC</h5><button class="btn btn-close p-1"
                            type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="" method="post">
                            @csrf
                            <input type="hidden" name="id" id="depositId">

                            <div class="form-group">
                                <label class="font-weight-bold mt-2">@lang('Username')</label>
                                <input type="text" readonly class="form-control deposit-user" readonly name="username"
                                    value="" required>
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold mt-2">@lang('Full Name')</label>
                                <input type="text" class="form-control fullname" name="full_name" value=""
                                    required>
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold mt-2">@lang('Identity Number') <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control idnumber" readonly name="identity_number"
                                    value="" required>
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
    @endsection
    @section('js')
        <script>
            "use strict";
            $(document).on("click", ".rejectBtn", function(e) {
                var modal = $('#rejectedModal');
                modal.find('form').attr('action', $(this).data('action'));
                $('#kycid').val($(this).data('id'));
                modal.find('.kyc-user').text($(this).data('username'));
                modal.modal('show');
            });
        </script>
        <script>
            $(document).ready(function() {
                $(document).on("click", ".view-image1", function(e) {
                    e.preventDefault();
                    var imageUrl = $(this).data("image");
                    $("#modalImage1").attr("src", imageUrl);
                    $("#imageModal1").modal("show");
                });
            });
        </script>
        <script>
            $(document).ready(function() {
                $(document).on("click", ".view-image2", function(e) {
                    e.preventDefault();
                    var imageUrl = $(this).data("image");
                    $("#modalImage2").attr("src", imageUrl);
                    $("#imageModal2").modal("show");
                });
            });
        </script>
        <script>
            "use strict";
            $(document).on("click", ".editBtn", function(e) {

                var modal = $('#editModal');
                modal.find('form').attr('action', $(this).data('route'));
                $('#depositId').val($(this).data('id'));
                modal.find('.idnumber').val($(this).data('idnumber'));
                modal.find('.deposit-user').val($(this).data('user'));
                modal.find('.fullname').val($(this).data('fullname'));
                modal.modal('show');
            });
        </script>

        <script>
            $(function() {
                $('#kyc-table').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: '{{ route('admin.approved.kyc.ajax') }}',
                    order: [
                        [10, 'desc']
                    ],
                    columns: [{
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'username',
                            name: 'user.username'
                        },
                        {
                            data: 'full_name',
                            name: 'full_name'
                        },
                        {
                            data: 'identity_type',
                            name: 'identity_type'
                        },
                        {
                            data: 'identity_number',
                            name: 'identity_number'
                        },
                        {
                            data: 'front_side',
                            name: 'front_side',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'back_side',
                            name: 'back_side',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'country',
                            name: 'country'
                        },
                        {
                            data: 'city',
                            name: 'city'
                        },
                        {
                            data: 'status',
                            name: 'status',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'created_at',
                            name: 'created_at'
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false
                        }
                    ]
                });
            });
        </script>
    @endsection
