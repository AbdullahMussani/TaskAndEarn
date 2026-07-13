@extends('layouts.admin')
@section('title', 'Pending Spins')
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
    </style>

    <div class="content">

        <div class="mb-9">
            <div class="row g-3 mb-4 mt-2">
                <div class="col-auto">
                    <h2 class="mb-0">Pending Spins</h2>
                </div>
            </div>
            <div class="btn-group me-2">
                <a href="{{ route('admin.pending.spins') }}" class="btn btn-custom">Pending</a>
                <a href="{{ route('admin.approved.spins') }}" class="btn btn-custom">Approved</a>
                <a href="{{ route('admin.rejected.spins') }}" class="btn btn-custom">Rejected</a>
            </div>

            <div class="te-panel">
                <div class="">
                    <div class="table-responsive">
                        <table class="table te-table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Username</th>
                                    <th>Spins</th>
                                    <th>Amount</th>
                                    <th>Currency</th>
                                    <th>Transaction Id</th>
                                    <th>Status</th>
                                    <th>Remarks</th>
                                    <th>Attachment</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($spins as $data)
                                    <tr>
                                        <td>{{ $data->id }}</td>
                                        <td>{{ $data->user->username ?? 'n/a' }}</td>
                                        <td>{{ $data->spin_count ?? '0' }}</td>
                                        <td>{{ number_format($data->amount, 2) }}</td>
                                        <td>PKR</td>
                                        <td>{{ $data->transaction_id ?? '' }}</td>
                                        @if ($data->status == 'pending')
                                            <td><span class="badge bg-primary">Pending</span></td>
                                        @elseif($data->status == 'cancel')
                                            <td><span class="badge bg-danger">Cancel</span></td>
                                        @elseif($data->status == 'approved')
                                            <td><span class="badge bg-success">Approved</span></td>
                                        @else
                                            <td><span class="badge bg-warning">{{ $data->status }}</span></td>
                                        @endif
                                        <td><button class="btn-info btn badge detailBtn"
                                                data-admin_feedback="{{ $data->remarks }}"><i
                                                    class="fas fa-info"></i></button></td>
                                        @if (isset($data->payment_proof))
                                            <td>
                                                <button class="btn btn-sm btn-primary view-image" data-bs-toggle="modal"
                                                    data-bs-target="#imageModal"
                                                    data-image="https://taskandearn.sfo3.digitaloceanspaces.com/{{ $data->payment_proof ?? '' }}"
                                                    style="cursor: pointer; font-size: 20px;"><i
                                                        class="fa fa-eye "></i></button>
                                            </td>
                                        @else
                                            <td>N/A</td>
                                        @endif
                                        <td>{{ $data->created_at }}</td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="{{ route('admin.spin.approve', $data->id) }}"
                                                    onclick="confirmation(event)" class="btn btn-success"><i
                                                        class="fa-solid fa-check-circle"></i> Approved</a>
                                                <a class="btn btn-outline-danger btn-sm rejectBtn"
                                                    data-spindepositid="{{ $data->id }}"
                                                    data-username="{{ $data->user->username }}"
                                                    data-amount="{{ number_format($data->amount, 2) }}"
                                                    data-action="{{ route('admin.spin.reject') }}"> <i
                                                        class="fas fa-ban"></i> Reject</a>
                                                <a class="btn btn-outline-primary btn-sm editBtn"
                                                    data-id="{{ $data->id }}"
                                                    data-transid="{{ $data->transaction_id }}"
                                                    data-user="{{ $data->user->username }}"
                                                    data-amt="{{ number_format($data->amount, 2) }}"
                                                    data-route="{{ route('admin.spin.update', $data->id) }}"
                                                    data-spincount="{{ $data->spin_count ?? '0' }}"> <i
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
        <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Edit Spin Deposit</h5><button
                            class="btn btn-close p-1" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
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
                                <label class="font-weight-bold mt-2">@lang('Spins') <span
                                        class="text-danger">*</span></label>
                                <input type="number" class="form-control spin-count" name="spin_count" value=""
                                    required>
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

                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-outline-primary" type="submit">Submit</button>
                        <button class="btn btn-outline-warning" type="button" data-bs-dismiss="modal">Cancel</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>


        <!-- Rejected Model -->
        <div class="modal fade" id="rejectedModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Reject Spin Deposit Confirmation</h5><button
                            class="btn btn-close p-1" type="button" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="" method="post">
                            @csrf
                            <input type="hidden" name="id" id="spindepositId">
                            <p>@lang('Are you sure to') <span class="font-weight-bold">@lang('reject')</span> Rs<span
                                    class="font-weight-bold withdraw-amount text-success"></span> @lang('Deposit of') <span
                                    class="font-weight-bold deposit-user"></span>?</p>

                            <div class="form-group">
                                <label class="font-weight-bold mt-2">@lang('Reason for Rejection')</label>
                                <textarea name="remarks" required id="message" placeholder="Reason for Rejection" class="form-control"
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
                $('#spindepositId').val($(this).data('spindepositid'));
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
                modal.find('.spin-count').val($(this).data('spincount'));
                modal.find('.deposit-transid').val($(this).data('transid'));
                modal.modal('show');
            });
        </script>


    @endsection
