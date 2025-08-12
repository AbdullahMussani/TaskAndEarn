@extends('layouts.user')
@section('title','Card Purchase')
@section('content')
<div class="main-section">
    <div class="tf-container">
      <div class="section-title d-flex justify-content-between align-items-center mt-4">
      <a href="javascript:void(0);" class="icon back-btn"><i class="icon-back"></i></a>  
      <h3>Card Purchase</h3>
      </div>
    
        @if (count($errors) > 0)
        <div class="alert alert-danger ">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
         @endif
    
         <div class="row">
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">From Balance</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id="total-users">${{number_format($balancePurchase,2)}} </h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">From Deposit</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id="total-users">${{number_format($depositPurchase,2)}}</h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">From Wallet</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id="total-users">${{number_format($walletPurchase,2)}}</h6>
                    </div>
                </div>
            </div>
        </div>
    <div class="card mt-16">
    <div class="card-body">
        <div class="table-responsive">
        <table class="table text-white datatable">
        <thead>
            <tr>
                <th>#</th>
                <th>Username</th>
                <th>Currency</th>
                <th>Payment Method</th>
                <th>Plan</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cardPurchase as $data)
            <tr>
                <td>{{$data->trx}}</td>
                <td>{{$data->User->username}}</td>
                <td>{{$data->currency}}</td>
                <td>{{ucfirst($data->payment_method)}}</td>
                <td>{{ucfirst($data->plan->title ?? '')}}</td>
                <td>${{number_format($data->amount,2 ?? '')}}</td>
                @if($data->status == 'pending')
                <td><span class="badge bg-primary">Pending</span></td>
                @elseif($data->status == 'expire')
                <td><span class="badge bg-danger">Expire</span></td>
                @elseif($data->status == 'approved')
                <td><span class="badge bg-success">Approved</span></td>
                @else
                  <td><span class="badge bg-warning">{{$data->status}}</span></td>
                @endif
                <td>{{$data->created_at }}</td>
                @php
                    $cashbackStart = \Carbon\Carbon::create(2025, 8, 5); // 4 August 2025
                @endphp

                @if ($data->created_at->gte($cashbackStart) && $data->plan_id > 5 && $data->detail != 'cashback' && $data->payment_method == 'deposit')

                <td>
                    <button class="btn btn-success btn-sm modalWithdraw" data-id="{{$data->id}}">Cashback</button>
                </td>
                @else
                <td>N/A</td>
                @endif
            </tr>
            @endforeach
           
            </tbody>
        </table>
        </div>
    </div>
</div>

    </div>
</div>




<div class="modal modal--auto fade" id="addWithdraw" tabindex="-1" aria-labelledby="modal-wallet" aria-hidden="true">
      <div class="modal-dialog" role="document">
          <div class="modal-content p-16">
            <div class="modal-header justify-content-center">
                <h4 class="modal-title fw-6">Cashback</h4>
            </div>
        <div class="modal-body">
          <form action="{{route('user.card.cashback')}}" method="post" >
              @csrf
              <input type="hidden" value="" id="investId" name="cardid">
              <fieldset class="mt-20 input-fill">
              <label class="form-label " for="">Payment Method</label>
              <select name="account_type"  class="form-select text-danger" id="method" required>
              <option selected="" disabled="" value="">Choose...</option>
              @foreach($paymentMethods as $data)
                <option value="{{$data->id}}">{{ucfirst($data->account_type)}}</option>
              @endforeach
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
                  <button type="button" class="tf-btn danger" data-bs-dismiss="modal">Close</button>
                  <button type="submit" class="tf-btn primary">Save</button>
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
        var html = '';
        html += '<tr>';
        if(data.account_type == 'bank'){
          html += '<td>' + data.bank_name + '</td>';
        }
        else{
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
@endsection