@extends('layouts.admin')
@section('title','Pending Investments')
@section('content')
<div class="content">
<nav class="mb-3" aria-label="breadcrumb">
    <ol class="breadcrumb mb-0">
    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Investments</a></li>
    <li class="breadcrumb-item active">Pending Investments</li>
    </ol>
</nav>
<div class="mb-9">
<div class="row g-3 mb-4">
<div class="col-auto">
    <h2 class="mb-0">Pending investments</h2>
</div>
</div>
<div class="btn-group">
    <a href="{{route('admin.pending.investments')}}" class="btn btn-primary">Pending</a>
    <a href="{{route('admin.approved.investments')}}" class="btn btn-success">Approved</a>
    <a href="{{route('admin.rejected.investments')}}" class="btn btn-danger">Rejected</a>
</div>
<button data-bs-toggle="modal" data-bs-target="#investModel" type="button" class="btn btn-warning"><i class="fa fa-plus"></i> Add Investment</button>

<div class="card mt-2">
    <div class="card-body">
        <div class="table-responsive">
        <table class="table datatable2">
        <thead>
            <tr>
                <th>#</th>
                <th>Trx</th>
                <th>Username</th>
                <th>Plan</th>
                <th>Amount</th>
                <th>Currency</th>
                <th>Rate</th>
                <th>Payment Method</th>
                <th>Transaction Id</th>
                <th>Status</th>
                <th>Attachment</th>
                <th>Type</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($investments as $data)
            <tr>
            <td>{{$data->id}}</td>
                <td>{{$data->trx}}</td>
                <td>{{$data->user->username ?? ''}}</td>
                <td>{{$data->investPlan->name}}</td>
                <td>{{number_format($data->amount,3)}}</td>
                <td>{{$data->currency ?? ''}}</td>
                <td>{{$data->rate ?? ''}}</td>
                <td>{{$data->payment_method ?? ''}}</td>
                <td>{{$data->trans_id ?? ''}}</td>
                @if($data->status == 'pending')
                <td><span class="badge bg-primary">Pending</span></td>
                @elseif($data->status == 'cancel')
                <td><span class="badge bg-danger">Cancel</span></td>
                @elseif($data->status == 'approved')
                <td><span class="badge bg-success">Approved</span></td>
                @else
                  <td><span class="badge bg-warning">{{$data->status}}</span></td>
                @endif
              
                @if(isset($data->attachment))
                <td>
                   <button class="btn btn-sm btn-primary view-image" data-bs-toggle="modal" data-bs-target="#imageModal" data-image="https://taskandearn.sfo3.digitaloceanspaces.com/{{$data->attachment ?? ''}}" style="cursor: pointer; font-size: 20px;"><i class="fa fa-eye " ></i></button>
                </td>
                @else 
                <td>N/A</td>
                @endif
                <td><span class="badge bg-primary">{{$data->invest_type}}</span></td>

                <td>{{$data->created_at}}</td>
                <td>
                    <div class="btn-group">
                        <a href="{{route('admin.invest.approve',$data->id)}}" onclick="confirmation(event)"  class="btn btn-success"><i class="fa-solid fa-check-circle"></i> Approved</a>
                        <a class="btn btn-outline-danger btn-sm rejectBtn" data-id="{{$data->id}}" data-username="{{$data->user->username}}"  data-amount="{{number_format($data->amount,2)}}"   data-action="{{route('admin.invest.reject')}}" > <i class="fas fa-ban"></i> Reject</a>
                        <a class="btn btn-outline-primary btn-sm editBtn" data-id="{{$data->id}}" data-transid="{{$data->trans_id}}" data-user="{{$data->user->username}}"  data-amt="{{number_format($data->amount,2)}}" data-createdat="{{$data->created_at ?? ''}}"   data-route="{{route('admin.invest.update',$data->id)}}" > <i class="fas fa-pencil"></i> Edit</a>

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
        <h5 class="modal-title" id="exampleModalLabel">Reject Investment Confirmation</h5><button class="btn btn-close p-1" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <form action="" method="post">
       @csrf
        <input type="hidden" name="id" id="depositId">
      <p>@lang('Are you sure to') <span class="font-weight-bold">@lang('reject')</span> $<span class="font-weight-bold withdraw-amount text-success"></span> @lang('Investment of') <span class="font-weight-bold deposit-user"></span>?</p>

      <div class="form-group">
            <label class="font-weight-bold mt-2">@lang('Reason for Rejection')</label>
            <textarea name="admin_feedback" required id="message" placeholder="Reason for Rejection" class="form-control" rows="5"></textarea>
        </div>
      </div>
      <div class="modal-footer">
      <button class="btn btn-outline-primary" type="submit" >Submit</button>  
      <button class="btn btn-outline-warning" type="button" data-bs-dismiss="modal">Cancel</button></div>
      </form>
    </div>
  </div>
</div>

<!-- edit deposit -->
 <!-- Rejected Model -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Edit Investment</h5><button class="btn btn-close p-1" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <form action="" method="post">
       @csrf
        <input type="hidden" name="id" id="depositId">

      <div class="form-group">
            <label class="font-weight-bold mt-2">@lang('Username')</label>
            <input type="text" readonly class="form-control deposit-user" name="username" value="" required>
           
        </div>

        <div class="form-group">
            <label class="font-weight-bold mt-2">@lang('Amount') <span class="text-danger">*</span></label>
            <input type="text" class="form-control deposit-amt" name="amount" value="" required>
        </div>
        <div class="form-group">
            <label class="font-weight-bold mt-2">@lang('Transaction Id') <span class="text-danger">*</span></label>
            <input type="text" class="form-control deposit-transid" name="trans_id" value="" required>
        </div>

        <fieldset class="mt-2 input-fill">
            <label class="" for="">Payment Method <span class="text-danger">*</span></label>
            <select name="payment_method"  class="form-select text-success" id="payment-method" required>
                <option selected="" disabled="" value="">Choose...</option>
                <option value="bank-transfer">Bank Transfer</option>
                <option value="usdt-wallet">USDT Wallet</option>
                <option value="cash">Cash</option>
                <option value="reward">Reward</option>
            </select>
        </fieldset>

        <div class="form-group">
            <label class="font-weight-bold mt-2">Date <span class="text-danger">*</span></label>
            <input type="date" class="form-control " id="date" name="created_at" value="" required>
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



<!-- add Investment -->
 <!-- Rejected Model -->
<div class="modal fade" id="investModel" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add Investment</h5><button class="btn btn-close p-1" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <form action="{{route('admin.add.investment')}}" method="post" enctype="multipart/form-data">
            @csrf
            <fieldset class="mt-2  input-fill">
              <label class="" for="">Username <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="" value="" name="username" required>
              </fieldset>

            <fieldset class="mt-2 input-fill">
                <label>Investment Plan <span class="text-danger">*</span></label>
                <select name="plan_id"  class="form-select text-success" id="plan" required>
                <option selected="" disabled="" value="">Choose Plan...</option>
                @foreach($investPlans as $data)
                <option value="{{$data->id}}">{{$data->name}}</option>
                @endforeach
            </select>
            </fieldset>


            <fieldset class="mt-2 input-fill">
            <label>Currency <span class="text-danger">*</span></label>
            <select name="currency"  class="form-select text-success" id="currency" required>
                <option value="PKR">PKR</option>
                <option value="USD">USD</option>
            </select>
            </fieldset>

            <fieldset class="mt-2  input-fill">
              <label class="" for="">Amount <span class="text-danger currAmt"></span></label>
              <input type="text" readonly class="form-control" id="display-amount"value="" name="amount" required>
              </fieldset>
            <p class="text-danger" id="result"></p>
          

		        <fieldset class="mt-2 input-fill">
            <label class="" for="">Payment Method <span class="text-danger">*</span></label>
            <select name="payment_method"  class="form-select text-success" id="payment-method" required>
                <option selected="" disabled="" value="">Choose...</option>
                <option value="bank-transfer">Bank Transfer</option>
                <option value="usdt-wallet">USDT Wallet</option>
                <option value="cash">Cash</option>
                <option value="reward">reward</option>
            </select>
            </fieldset>
     
            <div class="text-success mt-2" id="bank-details" style="display:none;">
            <p>Bank Name: Faisal Bank</p>
            <p>Account Title: Task Media Management </p>
            <p>Account Number: 3316301000003830</p>
            <p>IBAN: PK73FAYS3316301000003830</p>
            </div>
            
            <div   class="text-success mt-2"  id="usdt-wallet-details" style="display:none;">
            <p>USDT Wallet Address: TE7Am7swdEnBUr9H1TFLfAfskbYZwkwKuM</p>
            </div>

            <fieldset class="mt-2 input-fill">
              <label  for="">Transaction ID <span class="text-danger">*</span></label>
              <input type="text" class="form-control" placeholder="Enter Transaction ID" value="" name="trans_id" required>
            </fieldset>

             
              <fieldset class="mt-4 input-upload up-lg">
              <label  for="">Proof <span class="text-danger">*</span></label>
                <span class="icon icon-upload2"></span>
                <input type="file" name="attachment" class="upload-file">
            </fieldset>

            <fieldset class="mt-3 input-fill">
              <label  for="">Investment Type <span class="text-danger">*</span></label>
             <select name="type" id="" class="form-select"  required>
              <option value="real">Real</option>
              <option value="gift">Gift</option>
             </select>
            </fieldset>

            
            <fieldset class="mt-2 input-fill">
              <label  for="">Date <span class="text-danger">*</span></label>
              <input type="date" class="form-control " placeholder="" value="" name="created_at" required>
            </fieldset>

      </div>
      <div class="modal-footer">
      <button class="btn btn-outline-primary" type="submit" >Submit</button>  
      <button class="btn btn-outline-warning" type="button" data-bs-dismiss="modal">Cancel</button></div>
      </form>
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
@endsection
@section('js')

<script>
$(document).ready(function(){
    $(document).on("click", ".view-image", function(e){
        e.preventDefault();
        var imageUrl = $(this).data("image");
        $("#modalImage").attr("src", imageUrl);
        $("#imageModal").modal("show");
    });
});

</script>
<script>
    "use strict";
    $(document).on("click",".rejectBtn",function(e){
    
            var modal = $('#rejectedModal');
            modal.find('form').attr('action', $(this).data('action'));
            $('#depositId').val($(this).data('id'));
            modal.find('.withdraw-amount').text($(this).data('amount'));
            modal.find('.deposit-user').text($(this).data('username'));
            modal.modal('show');
        });
    </script>
    <script>
    "use strict";
    $(document).on("click",".editBtn",function(e){

            var modal = $('#editModal');
            modal.find('form').attr('action', $(this).data('route'));
            $('#depositId').val($(this).data('id'));
            modal.find('.deposit-amt').val($(this).data('amt'));
            modal.find('.deposit-user').val($(this).data('user'));
            modal.find('.deposit-transid').val($(this).data('transid'));
            modal.find('#date').val($(this).data('createdat'));
            modal.modal('show');
        });
    </script>

<script>
$(document).ready(function() {
    var exchangeRate = 270;
    $('#plan,#currency').change(function() {
        var planId = $('#plan').val();
        if ($('#plan').val() == '5') {
        $('#display-amount').removeAttr('readonly');
        }
        else{
          $('#display-amount').attr('readonly', 'readonly');
        }
        $.ajax({
            type: 'GET',
            url: "{{route('admin.plan.amount')}}",
            data: { plan_id: planId },
            success: function(data) {
                var selectedCurrency = $('#currency').val();
                if (selectedCurrency == 'USD') {
                    var usdAmount = data.amount / exchangeRate;
                    $('#display-amount').val(usdAmount.toFixed(2));
                    $('.currAmt').text('( USD )');
                } else {
                    $('#display-amount').val(data.amount);
                    $('.currAmt').text('( PKR )');
                }
            }
        });
    });
});
</script>
<script>
      $(document).ready(function() {
        $('#payment-method').on('change', function() {
          var selectedMethod = $(this).val();
          if (selectedMethod === 'bank-transfer') {
            $('#bank-details').show();
            $('#usdt-wallet-details').hide();
          } else if (selectedMethod === 'usdt-wallet') {
            $('#bank-details').hide();
            $('#usdt-wallet-details').show();
          }
        });
      });
    </script>

@endsection