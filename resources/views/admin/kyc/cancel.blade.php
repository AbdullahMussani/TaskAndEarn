@extends('layouts.admin')
@section('title', 'Cancel Kyc')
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
        /* ================================
                       TABLE + DATATABLES STYLING
                    ================================= */

        /* Dark DataTables controls */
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

        /* ================================
                       CLEAN TABLE LAYOUT
                    ================================= */
        #kycTable td,
        #kycTable th {
            white-space: nowrap !important;
            vertical-align: middle !important;
        }

        /* Full name ko wrap allow */
        #kycTable td.cell-wrap {
            white-space: normal !important;
        }

        /* ================================
                       EYE BUTTON STYLE
                    ================================= */
        .eye-btn {
            height: 36px !important;
            width: 36px !important;
            padding: 0 !important;
            border-radius: 6px !important;
            display: flex !important;
            align-items: center;
            justify-content: center;
        }

        /* ================================
                       DATE FORMAT – 2 LINES
                    ================================= */
        .admin-date {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .admin-date .date {
            font-weight: 600;
            color: #fff;
        }

        .admin-date .time {
            font-size: 12px;
            opacity: 0.7;
        }

        /* ================================
                       BADGES
                    ================================= */
        .badge-status-danger {
            background: #dc3545 !important;
        }

        .badge-status-warning {
            background: #ffc107 !important;
            color: #111 !important;
        }

        .badge-status-success {
            background: #198754 !important;
        }
    </style>

    <div class="content">

        <div class="mb-9">
            <div class="row g-3 mb-4 mt-2">
                <div class="col-auto">
                    <h2 class="mb-0">Cancel Kyc</h2>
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
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($usersKyc as $data)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td>{{ $data->User->username ?? '' }}</td>

                                        <td class="cell-wrap">{{ $data->full_name ?? 'n/a' }}</td>

                                        <td>{{ $data->identity_type }}</td>

                                        <td>{{ $data->identity_number ?? '' }}</td>

                                        {{-- Front Side --}}
                                        <td>
                                            @if (isset($data->front_side))
                                                <button class="btn btn-primary eye-btn view-image1" data-bs-toggle="modal"
                                                    data-bs-target="#imageModal1"
                                                    data-image="{{asset($data->front_side ?? '')}}">
                                                    <i class="fa fa-eye"></i>
                                                </button>
                                            @else
                                                N/A
                                            @endif
                                        </td>

                                        {{-- Back Side --}}
                                        <td>
                                            @if (isset($data->back_side))
                                                <button class="btn btn-primary eye-btn view-image2" data-bs-toggle="modal"
                                                    data-bs-target="#imageModal2"
                                                    data-image="{{asset($data->back_side ?? '')}}">
                                                    <i class="fa fa-eye"></i>
                                                </button>
                                            @else
                                                N/A
                                            @endif
                                        </td>

                                        <td>{{ $data->country ?? '' }}</td>
                                        <td>{{ $data->city ?? '' }}</td>

                                        <td>
                                            <span class="badge badge-status-danger">Rejected</span>
                                        </td>

                                        <td>
                                            <div class="admin-date">
                                                <span class="date">{{ $data->created_at->format('Y-m-d') }}</span>
                                                <span class="time">{{ $data->created_at->format('h:i:s A') }}</span>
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



        <!-- Rejected Model (same as your original, kept intact) -->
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
    @endsection

    @section('js')
        <script>
            $(document).ready(function() {

                $('#kycTable').DataTable({
                    "pageLength": 10,
                    "lengthMenu": [10, 25, 50, 100],
                "ordering": true,
                // Latest rejected KYC first (Created At column)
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

    @endsection
