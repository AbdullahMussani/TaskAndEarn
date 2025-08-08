@extends('layouts.admin')
@section('title','Verified Withdrawals')
@section('content')
<div class="content">
<nav class="mb-3" aria-label="breadcrumb">
    <ol class="breadcrumb mb-0">
    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
    <li class="breadcrumb-item active">Verified Withdrawals</li>
    </ol>
</nav>
<div class="mb-9">
<div class="row g-3 mb-4">
<div class="col-auto">
    <h2 class="mb-0">Verified Withdrawals</h2>
</div>
</div>

@if (count($errors) > 0)
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<div class="btn-group">
    <a href="{{route('admin.withdraw')}}" class="btn btn-primary">Pending</a>
    <a href="{{route('admin.withdraw.verified')}}" class="btn btn-info">Verified</a>
    <a href="{{route('admin.withdraw.approved')}}" class="btn btn-success">Approved</a>
    <a href="{{route('admin.withdraw.paid')}}" class="btn btn-warning">Paid</a>
    <a href="{{route('admin.withdraw.rejected')}}" class="btn btn-danger">Rejected</a> 
</div>
<div class="btn-group">
<button data-bs-toggle="modal" data-bs-target="#downloadCsv" class="btn btn-sm btn-warning"><i class="fa-solid fa-file-csv"></i> Download CSV</button>
<button data-bs-toggle="modal" data-bs-target="#uploadCsv" class="btn btn-sm btn-danger"><i class="fa-solid fa-file-csv"></i> Upload CSV</button>

</div>
<div class="card mt-2">
    <div class="card-body">
        <div class="table-responsive">
        <table class="table datatable2">
        <thead>
            <tr>
                <th>#</th>
                <th>Trx</th>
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
                @if($data->status == 'proccess')
                <td><span class="badge bg-info">Verified</span></td>
                @else 
                <td><span class="badge bg-success">{{$data->status}}</span></td>
                @endif
                <td>{{$data->created_at}}</td>
                <td>
                    <div class="btn-group">
                        <a href="{{route('admin.approve.withdraw',$data->id)}}" onclick="confirmation(event)"  class="btn btn-success">Approved</a>
                        <a class="btn btn-outline-danger btn-sm rejectBtn" data-id="{{$data->id}}"  data-amount="{{number_format($data->amount + $data->charges,2)}}"   data-action="{{route('admin.reject.withdraw')}}" > <i class="fas fa-ban"></i> Reject</a>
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
        <h5 class="modal-title" id="exampleModalLabel">Reject Withdraw Confirmation</h5><button class="btn btn-close p-1" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <form action="" method="post">
       @csrf
        <input type="hidden" name="id" id="depositId">
      <p>@lang('Are you sure to') <span class="font-weight-bold">@lang('reject')</span> $<span class="font-weight-bold withdraw-amount text-success"></span> @lang('Withdraw') <span class="font-weight-bold withdraw-user"></span>?</p>

      <div class="form-group">
            <label class="font-weight-bold mt-2">@lang('Reason for Rejection')</label>
            <textarea name="message" id="message" placeholder="Reason for Rejection" class="form-control" rows="5"></textarea>
        </div>
      </div>
      <div class="modal-footer">
      <button class="btn btn-outline-primary" type="submit" >Submit</button>  
      <button class="btn btn-outline-warning" type="button" data-bs-dismiss="modal">Cancel</button></div>
      </form>
    </div>
  </div>
</div>

<!-- CSV Download Model -->
<div class="modal fade" id="downloadCsv" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Download CSV</h5><button class="btn btn-close p-1" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <form action="{{route('admin.withdrawal.download')}}" method="POST">
       @csrf
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="">From</label>
                    <input type="date" class="form-control" name="from" >
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="">To</label>
                    <input type="date" class="form-control" name="to" >
                </div>
            </div>
        </div>
        <div class="form-group">
            <label for="">Status</label>
            <select name="status" id=""  class="form-select">
                <option value="pending">Pending</option>
                <option value="approved">Approved</option>
                <option value="cancel">Rejected</option>
                <option value="proccess">Verified</option>
                <option value="paid">Paid</option>
            </select>
        </div>
      </div>
      <div class="modal-footer">
        <div class="btn-group">
        <input type="submit" value="Faysal To Faysal" name="faysal" class="btn btn-success btn-sm">
        <input type="submit" value="Other Banks" name="other" class="btn btn-danger btn-sm">
        <input type="submit" value="All Data" name="all" class="btn btn-primary btn-sm">  
      <button class="btn btn-outline-warning" type="button" data-bs-dismiss="modal">Cancel</button>
      </div>
    </div>
      </form>
    </div>
  </div>
</div>



<!-- Upload Download Model -->
<div class="modal fade" id="uploadCsv" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Upload Withdrawal CSV</h5><button class="btn btn-close p-1" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
            <div class="modal-body">
            <form action="{{ route('admin.withdrawal.upload.process') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="csv_file" class="form-label">Select CSV File</label>
                <input type="file" name="csv_file" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Select Status to Apply</label>
                <select name="status" class="form-control" required>
                    <option value="">-- Select Status --</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                    <option value="proccess">Verified</option>
                    <option value="pending">Pending</option>
                </select>
            </div>

            <button class="btn btn-primary">Upload & Update Status</button>
        </form>
            </div>
        </div>
    </div>
</div>


@endsection
@section('js')
<script>
    "use strict";
    $(document).on("click",".rejectBtn",function(e){
            var modal = $('#rejectedModal');
            modal.find('form').attr('action', $(this).data('action'));
            $('#depositId').val($(this).data('id'));
            modal.find('.withdraw-amount').text($(this).data('amount'));
            modal.find('.withdraw-user').text($(this).data('username'));
            modal.modal('show');
        });
    </script>

@endsection