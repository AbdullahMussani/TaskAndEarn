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
<button data-bs-toggle="modal" data-bs-target="#downloadCsv" class="btn btn-sm btn-warning"><i class="fa-solid fa-file-csv"></i> Download CSV</button>

<div class="card mt-2">
    <div class="card-body">
        <div class="table-responsive">
        <table class="table table-bordered" id="withdrawals-table">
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
            <th>Account Title</th>
            <th>Account Number</th>
            <th>Status</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
    </thead>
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
                    <input type="date" class="form-control" name="from" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="">To</label>
                    <input type="date" class="form-control" name="to" required>
                </div>
            </div>
        </div>
        <div class="form-group">
            <label for="">Status</label>
            <select name="status" id="" required class="form-select">
                <option value="pending">Pending</option>
                <option value="approved">Approved</option>
                <option value="cancel">Rejected</option>
                <option value="proccess">Verified</option>
                <option value="paid">Paid</option>
            </select>
        </div>
      </div>
      <div class="modal-footer">
      <button class="btn btn-outline-primary" type="submit" >Submit</button>  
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

<script>
$(document).ready(function () {
    $('#withdrawals-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("admin.approved.withdrawals.ajax") }}',
        order: [[12, 'desc']], 
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },

            { data: 'trx', name: 'trx' },
            { data: 'username', name: 'user.username' },
            { data: 'withdraw_method', name: 'withdraw_method' },
            { data: 'amount', name: 'amount' },
            { data: 'charges', name: 'charges' },
            { data: 'currency', name: 'currency' },
            { data: 'account_type', name: 'account_type' },
            { data: 'bank_name', name: 'accounts.bank_name' },
            { data: 'account_title', name: 'accounts.account_title' },
            { data: 'account_number', name: 'account_number' },
            { data: 'status', name: 'status' },
            {data: "created_at", "title": "Created At", "orderable": true, "searchable": true,
            'render': function (data, type, row) {
                var created_date = new Date(row.created_at);
                            return created_date.toISOString().slice(0, 10);
                    }
            },
            
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ]
    });
});
</script>

@endsection