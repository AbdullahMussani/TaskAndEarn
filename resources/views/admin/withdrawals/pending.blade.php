@extends('layouts.admin')
@section('title','Pending Withdrawals')
@section('content')
<div class="content">
<nav class="mb-3" aria-label="breadcrumb">
    <ol class="breadcrumb mb-0">
    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
    <li class="breadcrumb-item active">Pending Withdrawals</li>
    </ol>
</nav>
<div class="mb-9">
<div class="row g-3 mb-4">
<div class="col-auto">
    <h2 class="mb-0">Pending Withdrawals</h2>
</div>
</div>
<div class="btn-group mt-2">
    <a href="{{route('admin.withdraw')}}" class="btn btn-primary">Pending</a>
    <a href="{{route('admin.withdraw.verified')}}" class="btn btn-info">Verified</a>
    <a href="{{route('admin.withdraw.approved')}}" class="btn btn-success">Approved</a>
    <a href="{{route('admin.withdraw.paid')}}" class="btn btn-warning">Paid</a>
    <a href="{{route('admin.withdraw.rejected')}}" class="btn btn-danger">Rejected</a> 
</div>
<div class="btn-group mt-2">
<button data-bs-toggle="modal" data-bs-target="#downloadCsv" class="btn btn-sm btn-warning"><i class="fa-solid fa-file-csv"></i> Download CSV</button>
<button data-bs-toggle="modal" data-bs-target="#addWithdraw" class="btn btn-sm btn-danger"><i class="fa-solid fa-dollar"></i> Add Withdraw</button>
<button data-bs-toggle="modal" data-bs-target="#p2ptransfer" class="btn btn-sm btn-primary"><i class="fa-solid fa-dollar"></i> P2P Transfer</button>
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
            @foreach($pendingWithdraw as $data)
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
                <td>
                    <div class="btn-group">
                        <a href="{{route('admin.verify.withdraw',$data->id)}}" onclick="confirmation(event)"  class="btn btn-info">Verify</a>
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
      <input type="submit" value="Download" name="all" class="btn btn-primary btn-sm">  
      <button class="btn btn-outline-warning" type="button" data-bs-dismiss="modal">Cancel</button></div>
      </form>
    </div>
  </div>
</div>


<!-- add withdraw Model -->
<div class="modal fade" id="addWithdraw" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add Withdraw</h5><button class="btn btn-close p-1" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <form action="{{route('admin.add.withdraw')}}" method="post" >
              @csrf
              <fieldset class="mt-3 input-fill">
                <label class="form-label" for="">Username</label>
                <input type="text" id="username" class="form-control " name="username" value="">
                <div id="username-error" style="color: red; display: none;">
                    <p>No user found with that username. Please try again.</p>
                </div>
              </fieldset>
              <fieldset class="mt-3 input-fill">
              <label class="form-label" for="">Balance Type</label>
              <select name="withdraw_method"  class="form-select " id="withdraw-method" required>
              <option selected="" disabled="" value="">Choose...</option>
              <option value="task-earning">Task Earning Balance</option>
              <option value="profit-balance">Profit Balance</option>
              <option value="level-income">Level Income</option>
              </select>
           
              </fieldset>

            
              <fieldset class="mt-3">
              <label class="form-label" for="">Amount</label>
              <input type="text" class="form-control" id="amount" placeholder="Enter Amount" value="" name="amount" required>
              <small class="text-danger">NOTE! 5% fee deducted on every transaction.</small>
              </fieldset>

              <fieldset class="mt-3">
              <label class="form-label " for="">Payment Method</label>
              <select name="account_type"  class="form-select text-danger" id="payment-method"  required>
             
            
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
                  <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                  <button type="submit" class="btn btn-primary">Save</button>
                </div>
              </div>
          </form>
    </div>
  </div>
</div>
</div>




<!-- add withdraw Model -->
<div class="modal fade" id="p2ptransfer" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">P2P Wallet Transfer</h5><button class="btn btn-close p-1" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <form action="{{route('admin.wallet.transfer')}}" method="post" >
              @csrf

              <fieldset class="mt-3 input-fill">
                <label class="form-label" for="">Username</label>
                <input type="text" id="user" class="form-control " name="username" value="">
                <div id="user-error" style="color: red; display: none;">
                    <p>No user found with that username. Please try again.</p>
                </div>
              </fieldset>

              <fieldset class="mt-3 input-fill">
              <label class="form-label" for="">Balance Type</label>
              <select name="withdraw_method"  class="form-select " id="withdraw-method" required>
              <option selected="" disabled="" value="">Choose...</option>
              <option value="task-earning">Task Earning Balance</option>
              <option value="profit-balance">Profit Balance</option>
              <option value="level-income">Level Income</option>
              </select>
              </fieldset>

              <fieldset class="mt-3">
              <label class="form-label" for="">Amount</label>
              <input type="text" class="form-control" id="amount" placeholder="Enter Amount" value="" name="amount" required>
              </fieldset>

              <div class="d-flex gap-16 mt-20">
                <div class="btn-group mt-3">
                  <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                  <button type="submit" class="btn btn-primary">Save</button>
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
    // AJAX request on username input
    $('#username').on('input', function() {
        var username = $(this).val();
            $.ajax({
                url: "{{ route('admin.withdraw.search.account') }}", // Route to search for users
                method: 'GET',
                data: { username: username },
                success: function(response) {
                    // Clear the previous options
                    $('#payment-method').empty().append(' <option selected="" disabled="" value="">Choose...</option>');
                    if (response.accounts.length > 0) {
                        $.each(response.accounts, function(index, account) {
                            $('#payment-method').append(
                                $('<option>', { value: account.id }).text(account.account_type) // Assuming 'id' and 'username'
                            );
                        });
                    } else {
                        $('#payment-method').append('<option value="">No Account found</option>');
                    }
                }
            });
        
    });
</script>

<script>
  $(document).ready(function() {
  $('#payment-method').on('change', function() {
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