@extends('layouts.admin')
@section('title','Rejected Withdrawals')
@section('content')
<div class="content">
<nav class="mb-3" aria-label="breadcrumb">
    <ol class="breadcrumb mb-0">
    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
    <li class="breadcrumb-item active">Rejected Withdrawals</li>
    </ol>
</nav>
<div class="mb-9">
<div class="row g-3 mb-4">
<div class="col-auto">
    <h2 class="mb-0">Rejected Withdrawals</h2>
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
                <th>Remarks</th>
                <th>Date</th>
 
               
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
                <td><span class="badge bg-danger">{{$data->status}}</span></td>
                <td><button class="btn-info btn badge detailBtn"
                        data-admin_feedback="{{$data->admin_feedback}}"><i
                class="fas fa-info"></i></button></td>
                <td>{{$data->created_at}}</td>
                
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





	<!-- detail Model -->
    <div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Remarks</h5><button class="btn btn-close p-1" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p class="text-body-tertiary lh-lg mb-0"><div class="feedback"></div> </p>
      </div>
      <div class="modal-footer"><button class="btn btn-outline-warning" type="button" data-bs-dismiss="modal">Cancel</button></div>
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

<script>
    "use strict";
    $(document).on("click",".detailBtn",function(e){
   
            var modal = $('#detailModal');
            var feedback = $(this).data('admin_feedback');
            modal.find('.feedback').html(`<p> ${feedback} </p>`);
            modal.modal('show');
        });
    </script>
@endsection