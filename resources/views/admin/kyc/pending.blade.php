@extends('layouts.admin')
@section('title', 'Pending Kyc')
@section('content')

    <style>
        /* ============================================
                       UNIVERSAL CLEAN TABLE FIX (KYC TABLE)
                    ============================================ */

        /* Prevent ugly wrapping everywhere */
        #kycTable td,
        #kycTable th {
            white-space: nowrap !important;
            vertical-align: middle !important;
        }

        /* Allow Full Name to wrap normally */
        #kycTable td:nth-child(3) {
            white-space: normal !important;
        }

        /* ============================================
                       ACTION BUTTON FIX — SAME HEIGHT + ALIGNMENT
                    ============================================ */
        .action-cell {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .action-cell .btn {
            height: 34px !important;
            padding: 0 12px !important;
            font-size: 13px !important;
            display: flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap !important;
            border-radius: 6px !important;
        }

        /* Outline buttons border thickness fix */
        .action-cell .btn-outline-danger,
        .action-cell .btn-outline-primary {
            border-width: 2px !important;
        }

        /* ============================================
                       DATE COLUMN — DATE UP, TIME DOWN
                    ============================================ */
        .kyc-date {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .kyc-date .date {
            font-weight: 600;
            color: #fff;
        }

        .kyc-date .time {
            font-size: 12px;
            opacity: 0.7;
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

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #222 !important;
        }


        /* Search box ko right side pe le jane ke liye */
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


    <div class="content">

        <div class="mb-9">
            <div class="row g-3 mb-4 mt-2">
                <div class="col-auto">
                    <h2 class="mb-0">Pending Kyc</h2>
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
                        <table id="kycTable" class="table te-table align-middle mb-0">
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
                            <tbody>
                                @foreach ($usersKyc as $data)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $data->User->username ?? '' }}</td>
                                        <td>{{ $data->full_name ?? 'n/a' }}</td>
                                        <td>{{ $data->identity_type }}</td>
                                        <td>{{ $data->identity_number ?? '' }}</td>
                                        @if (isset($data->front_side))
                                            <td>
                                                <button class="btn btn-sm btn-primary view-image1" data-bs-toggle="modal"
                                                    data-bs-target="#imageModal1"
                                                    data-image="{{asset($data->front_side ?? '')}}"
                                                    style="cursor: pointer; font-size: 20px;"><i
                                                        class="fa fa-eye "></i></button>
                                            </td>
                                        @else
                                            <td>N/A</td>
                                        @endif
                                        @if (isset($data->back_side))
                                            <td>
                                                <button class="btn btn-sm btn-primary view-image2" data-bs-toggle="modal"
                                                    data-bs-target="#imageModal2"
                                                    data-image="{{asset($data->back_side ?? '')}}"
                                                    style="cursor: pointer; font-size: 20px;"><i
                                                        class="fa fa-eye "></i></button>
                                            </td>
                                        @else
                                            <td>N/A</td>
                                        @endif
                                        <td>{{ $data->country ?? '' }}</td>
                                        <td>{{ $data->city ?? '' }}</td>
                                        @if ($data->status == 'pending')
                                            <td><span class="badge bg-primary">Pending</span></td>
                                        @elseif($data->status == 'cancel')
                                            <td><span class="badge bg-danger">Cancel</span></td>
                                        @elseif($data->status == 'approved')
                                            <td><span class="badge bg-success">Approved</span></td>
                                        @else
                                            <td><span class="badge bg-warning">{{ $data->status }}</span></td>
                                        @endif
                                        <td>
                                            <div class="kyc-date">
                                                <span class="date">{{ $data->created_at->format('Y-m-d') }}</span>
                                                <span class="time">{{ $data->created_at->format('H:i:s') }}</span>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="action-cell">
                                                <a href="{{ route('admin.approve.kyc', $data->id) }}"
                                                    onclick="confirmation(event)" class="btn btn-success">
                                                    <i class="fa-solid fa-check-circle me-1"></i> Approved
                                                </a>

                                                <a class="btn btn-outline-danger rejectBtn" data-id="{{ $data->id }}"
                                                    data-username="{{ $data->User->username ?? '' }}"
                                                    data-action="{{ route('admin.cancel.kyc') }}">
                                                    <i class="fas fa-ban me-1"></i> Reject
                                                </a>

                                                <a class="btn btn-outline-primary editBtn" data-id="{{ $data->id }}"
                                                    data-fullname="{{ $data->full_name }}"
                                                    data-idnumber="{{ $data->identity_number }}"
                                                    data-user="{{ $data->user->username }}"
                                                    data-route="{{ route('admin.edit.kyc', $data->id) }}">
                                                    <i class="fas fa-pencil me-1"></i> Edit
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


        <!-- Rejected Model -->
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
                                <input type="text" class="form-control idnumber" name="identity_number"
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
            $(document).ready(function() {

                $('#kycTable').DataTable({
                    "pageLength": 10,
                    "lengthMenu": [10, 25, 50, 100],
                    "ordering": true,
                    // Latest pending KYC first (Created At column)
                    "order": [
                        [10, 'desc']
                    ],
                    "dom": "<'row mb-3'<'col-sm-6'l><'col-sm-6 d-flex justify-content-end'f>>" +
                        "t" +
                        "<'row mt-3'<'col-sm-6'i><'col-sm-6 d-flex justify-content-end'p>>",

                    // DARK MODE Styling fix
                    "initComplete": function() {
                        $('.dataTables_wrapper').addClass('datatable-dark');
                    }
                });

            });
        </script>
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

    @endsection
