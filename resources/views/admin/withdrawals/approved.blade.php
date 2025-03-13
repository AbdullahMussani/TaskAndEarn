@extends('layouts.admin')
@section('title','Approved Withdrawals')
@section('content')
<div class="content">
<nav class="mb-3" aria-label="breadcrumb">
    <ol class="breadcrumb mb-0">
    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
    <li class="breadcrumb-item active">Approved Withdrawals</li>
    </ol>
</nav>
<div class="mb-9">
<div class="row g-3 mb-4">
<div class="col-auto">
    <h2 class="mb-0">Approved Withdrawals</h2>
</div>
</div>
<div class="btn-group">
    <a href="{{route('admin.withdraw')}}" class="btn btn-primary">Pending</a>
    <a href="{{route('admin.withdraw.verified')}}" class="btn btn-info">Verified</a>
    <a href="{{route('admin.withdraw.approved')}}" class="btn btn-success">Approved</a>
    <a href="{{route('admin.withdraw.paid')}}" class="btn btn-warning">Paid</a>
    <a href="{{route('admin.withdraw.rejected')}}" class="btn btn-danger">Rejected</a>    
</div>
<div class="card mt-2">
    <div class="card-body">
        <div class="table-responsive">
        <table class="table datatable">
        <thead>
            <tr>
                <th>#</th>
                <th>trx</th>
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
            @foreach($withdrawals as $data)
            <tr>
                <td>{{$data->id}}</td>
                <td>{{$data->trx}}</td>
                <td>{{$data->User->username ?? ''}}</td>
                <td>{{$data->withdraw_method ?? 'N/A'}}</td>
                <td>{{number_format($data->amount,4)}}</td>
                <td>{{number_format($data->charges,4)}}</td>
                <td>{{$data->currency}}</td>
                <td>{{$data->account_type}}</td>
                <td>{{ str_replace('_', ' ', $data->accounts->bank_name ?? 'n/a') }}</td>
                <td>{{$data->accounts->account_title ?? 'n/a'}}</td>
                <td>{{$data->account_number}}</td>
                <td><span class="badge bg-success">{{$data->status}}</span></td>
                <td>{{$data->created_at}}</td>
                <td><a class="btn btn-outline-success btn-sm paidBtn" data-id="{{$data->id}}" data-username="{{$data->User->username}}"  data-amount="{{number_format($data->amount + $data->charges,2)}}"   data-action="{{route('admin.paid.withdraw')}}" > <i class="fas fa-ban"></i> Add Paid</a>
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
<div class="modal fade" id="paidModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Paid Withdraw Confirmation (<small class="username text-danger"></small>)</h5><button class="btn btn-close p-1" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <form action="" method="post"  enctype="multipart/form-data">
       @csrf
        <input type="hidden" name="id" id="withdrawId">
        <div class="form-group mb-2 mt-2">
            <label for="">Amount</label>
            <input type="text"  readonly value="" class="form-control withdrawAmount">
        </div>

        <div class="form-group mb-2 mt-2">
            <label for="">Attachment</label>
            <input type="file" name="attachment" class="form-control" required>
        </div>

        <div class="form-group mb-2 mt-2">
            <label for="">Status</label>
            <input type="text" name="status" value="paid" readonly class="form-control" required>
        </div>
        
       
      </div>
      <div class="modal-footer">
      <button class="btn btn-outline-success" type="submit" >Paid</button>  
      <button class="btn btn-outline-warning" type="button" data-bs-dismiss="modal">Cancel</button></div>
      </form>
    </div>
  </div>
</div>

@endsection
@section('js')
<script>
    "use strict";
    $(document).on("click",".paidBtn",function(e){
            var modal = $('#paidModal');
            modal.find('form').attr('action', $(this).data('action'));
            $('#withdrawId').val($(this).data('id'));
            modal.find('.username').text($(this).data('username'));
            modal.find('.withdrawAmount').val($(this).data('amount'));
            modal.modal('show');
        });
    </script>

@endsection