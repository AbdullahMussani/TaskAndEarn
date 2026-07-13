@extends('layouts.user')
@section('title','Card Purchase')
@section('content')
<div class="col-lg-10 col-md-9 px-4 py-4">
    <div class="container-fluid px-3 px-md-4 py-4">

        <!-- Section Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <a href="javascript:history.back();" class="icon back-btn mb-2 mb-md-0">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h5 class="te-page-title mb-0">Card Purchase</h5>
        </div>

        <!-- Error Messages -->
        @if ($errors->any())
            <div class="alert alert-danger mb-4">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li class="small">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Stat Cards Row -->
        <div class="row g-3 mb-4">
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="stat-card h-100 p-3">
                    <small>From Balance</small>
                    <div class="stat-row">
                        <h6 class="card-subtitle mb-0 text-white">
                            ${{ number_format($balancePurchase,2) }}
                        </h6>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="stat-card h-100 p-3">
                    <small>From Deposit</small>
                    <div class="stat-row">
                        <h6 class="card-subtitle mb-0 text-white">
                            ${{ number_format($depositPurchase,2) }}
                        </h6>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="stat-card h-100 p-3">
                    <small>From Wallet</small>
                    <div class="stat-row">
                        <h6 class="card-subtitle mb-0 text-white">
                            ${{ number_format($walletPurchase,2) }}
                        </h6>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table Section -->
        <div class="te-table-wrap">
            <div class="table-responsive">
               <table id="pendingWithdrawTable" class="table te-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Username</th>
                            <th>Currency</th>
                            <th>Payment Method</th>
                            <th>Plan</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th class="text-end">Date</th>
                            <!--<th class="text-end">Action</th>-->
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cardPurchase ->sortByDesc('created_at') as $data)
                        <tr>
                            <td>{{ $data->trx }}</td>
                            <td>{{ $data->User->username }}</td>
                            <td>{{ $data->currency }}</td>
                            <td>{{ ucfirst($data->payment_method) }}</td>
                            <td>{{ ucfirst($data->plan->title ?? '') }}</td>
                            <td>${{ number_format($data->amount,2) }}</td>
                            <td>
                                @if($data->status == 'pending')
                                    <span class="badge bg-primary">Pending</span>
                                @elseif($data->status == 'expire')
                                    <span class="badge bg-danger">Expire</span>
                                @elseif($data->status == 'approved')
                                    <span class="badge bg-success">Approved</span>
                                @else
                                    <span class="badge bg-warning">{{ $data->status }}</span>
                                @endif
                            </td>
                            <td class="text-end">{{ $data->created_at->format('d M Y H:i') }}</td>
                            @php
                                $cashbackStart = \Carbon\Carbon::create(2025, 8, 5);
                            @endphp
                            <!--<td class="text-end">-->
                            <!--    @if ($data->created_at->gte($cashbackStart) && $data->detail != 'cashback' && $data->payment_method == 'deposit')-->
                            <!--        <button class="btn btn-success btn-sm modalWithdraw" data-id="{{ $data->id }}">-->
                            <!--            Cashback-->
                            <!--        </button>-->
                            <!--    @else-->
                            <!--        N/A-->
                            <!--    @endif-->
                            <!--</td>-->
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<!-- Modal -->
<div class="modal modal--auto fade" id="addWithdraw" tabindex="-1" aria-labelledby="modal-wallet" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content p-16">
            <div class="modal-header justify-content-center">
                <h4 class="modal-title fw-6">Cashback</h4>
            </div>
            <div class="modal-body">
                <form action="{{ route('user.card.cashback') }}" method="post">
                    @csrf
                    <input type="hidden" value="" id="investId" name="cardid">
                    <fieldset class="mt-20 input-fill">
                        <label class="form-label">Payment Method</label>
                        <select name="account_type" class="form-select text-danger" id="method" required>
                            <option selected disabled value="">Choose...</option>
                            @foreach($paymentMethods as $data)
                                <option value="{{ $data->id }}">{{ ucfirst($data->account_type) }}</option>
                            @endforeach
                        </select>
                    </fieldset>

                    <div class="te-table-wrap mt-3">
                        <div class="table-responsive">
                            <table class="table te-table align-middle mb-0" id="payment-method-details">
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
                    </div>

                    <div class="d-flex gap-16 mt-20 justify-content-end">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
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
$('.modalWithdraw').on('click', function () {
    var modal = $('#addWithdraw');
    $('#investId').val($(this).data('id'));
    modal.modal('show');
});
</script>

<script>
$(document).ready(function() {
    $('#method').on('change', function() {
        var paymentMethodId = $(this).val();
        $.ajax({
            type: 'GET',
            url: '/get-payment-method-details/' + paymentMethodId,
            success: function(data) {
                var html = '<tr>';
                if(data.account_type == 'bank'){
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
