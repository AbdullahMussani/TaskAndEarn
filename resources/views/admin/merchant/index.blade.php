@extends('layouts.admin')
@section('title', 'Merchant Accounts')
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


    <div class="content">

        <div class="row g-3 mb-4 mt-2">
            <div class="col-auto">
                <h2 class="mb-0">Pending Merchants</h2>
            </div>
        </div>


        <div class="btn-group">
            <a href="{{ route('admin.merchant') }}" class="btn btn-custom">Pending</a>
            <a href="{{ route('admin.approved.merchant') }}" class="btn btn-custom">Approved</a>
            <a href="{{ route('admin.rejected.merchant') }}" class="btn btn-custom">Rejected</a>
        </div>

        <div class="te=panel">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="pendingWithdrawTable" class="table te-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Username</th>
                                <th>UID</th>
                                <th>Merchant Package</th>
                                <th>Security Deposit</th>
                                <th>Payment Method</th>
                                <th>Transaction ID</th>
                                <th>Attachment</th>
                                <th>Status</th>
                                <th>Created At</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($merchants as $data)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $data->User->username ?? '' }}</td>
                                    <td>{{ $data->uid ?? 'n/a' }}</td>
                                    <td>{{ $data->merchantPlan->title }}</td>
                                    <td>{{ $data->security_deposit ?? '' }}</td>
                                    <td>{{ $data->payment_method ?? '' }}</td>
                                    <td>{{ $data->trans_id ?? '' }}</td>
                                    @if ($data->attachment_data)
                                        <td>
                                            <button class="btn btn-sm btn-primary view-image" data-bs-toggle="modal"
                                                data-bs-target="#imageModal1"
                                                data-image="{{ route('attachment.merchant', $data->id) }}"
                                                style="cursor: pointer; font-size: 20px;"><i
                                                    class="fa fa-eye "></i></button>
                                        </td>
                                    @else
                                        <td>N/A</td>
                                    @endif


                                    @if ($data->status == 'pending')
                                        <td><span class="badge bg-primary">Pending</span></td>
                                    @elseif($data->status == 'cancel')
                                        <td><span class="badge bg-danger">Cancel</span></td>
                                    @elseif($data->status == 'approved')
                                        <td><span class="badge bg-success">Approved</span></td>
                                    @else
                                        <td><span class="badge bg-warning">{{ $data->status }}</span></td>
                                    @endif
                                    <td>{{ $data->created_at }}</td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('admin.merchant.approve', $data->id) }}"
                                                onclick="confirmation(event)" class="btn btn-success"><i
                                                    class="fa-solid fa-check-circle"></i> Approved</a>
                                            <a class="btn btn-outline-danger btn-sm rejectBtn"
                                                data-id="{{ $data->id }}" data-username="{{ $data->user->username }}"
                                                data-amount="{{ number_format($data->security_deposit, 2) }}"
                                                data-action="{{ route('admin.merchant.reject') }}"> <i
                                                    class="fas fa-ban"></i> Reject</a>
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


    <!-- Rejected Model -->
    <div class="modal fade" id="rejectedModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Reject Merchant Account Request</h5><button
                        class="btn btn-close p-1" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="" method="post">
                        @csrf
                        <input type="hidden" name="id" id="depositId">
                        <p>@lang('Are you sure to') <span class="font-weight-bold">@lang('reject merchant request')</span> $<span
                                class="font-weight-bold withdraw-amount text-success"></span> @lang('Security Deposit of') <span
                                class="font-weight-bold deposit-user"></span>?</p>

                        <div class="form-group">
                            <label class="font-weight-bold mt-2">@lang('Reason for Rejection')</label>
                            <textarea name="remarks" required id="message" placeholder="Reason for Rejection" class="form-control" rows="5"></textarea>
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
$(document).ready(function() {
    $('#pendingWithdrawTable').DataTable({
        "pageLength": 10,
        "lengthMenu": [10, 25, 50, 100],
        "ordering": true,
        // Latest merchant requests first (Created At column)
        "order": [
            [9, "desc"]
        ],
        "dom":
            "<'row mb-3'<'col-sm-6'l><'col-sm-6 d-flex justify-content-end'f>>" + 
            "t" +
            "<'row mt-3'<'col-sm-6'i><'col-sm-6 d-flex justify-content-end'p>>",
        "initComplete": function() {
            $('.dataTables_wrapper').addClass('datatable-dark');
        }
    });
});
</script>
@endsection
