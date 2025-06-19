@extends('layouts.user')
@section('title','Card Purchase')
@section('content')

<div class="main-section">
    <div class="tf-container">
      <div class="section-title d-flex justify-content-between align-items-center mt-16">
      <a href="javascript:void(0);" class="icon back-btn"><i class="icon-back"></i></a>  
      <h3>Card Deposits</h3>
      </div>
      <div class="row">
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Total Deposits</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id="total-users">${{number_format($deposits->sum('amount'),2)}} </h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Pending Deposits</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id="total-users">${{number_format($pendingDeposits,2)}}</h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Approved Deposits</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id="total-users">{{number_format($approveddeposits,2)}}</h6>
                    </div>
                </div>
            </div>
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
    <button   type="button" data-bs-toggle="modal" class="btn btn-success mt-16" data-bs-target="#modal-wallet"><i class="fa-solid fa-plus"></i> Add Card Deposit</button>
    <div class="card mt-16">
    <div class="card-body">
        <div class="table-responsive">
        <table class="table text-white datatable">
        <thead>
            <tr>
                <th>#</th>
                <th>Trx</th>
                <th>Type</th>
                <th>Amount</th>
                <th>Currency</th>
                <th>Payment Method</th>
                <th>Transaction Id</th>
                <th>Status</th>
                <th>Remarks</th>
                <th>Attachment</th>
                <th>Date</th>
               
            </tr>
        </thead>
        <tbody>
            @foreach($deposits as $data)
            <tr>
            <td>{{$data->id}}</td>
                <td>{{$data->trx}}</td>
                <td>{{$data->detail ?? 'n/a'}}</td>
                <td>${{number_format($data->amount,2)}}</td>
                <td>USD</td>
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
                <td><button class="btn-info btn badge detailBtn"
                        data-admin_feedback="{{$data->admin_feedback}}"><i
                class="fas fa-info"></i></button></td>
                @if(isset($data->attachment))
                <td>
                   <button class="btn btn-sm btn-primary view-image" data-bs-toggle="modal" data-bs-target="#imageModal" data-image="https://taskandearn.sfo3.digitaloceanspaces.com/{{$data->attachment ?? ''}}" style="cursor: pointer; font-size: 20px;"><i class="fa fa-eye " ></i></button>
                </td>
                @else 
                <td>N/A</td>
                @endif
                <td>{{$data->created_at}}</td>
            </tr>
            @endforeach
           
            </tbody>
        </table>
        </div>
    </div>
</div>



    </div>
</div>





    <!-- model -->
	<div class="modal fade" id="modal-wallet" >
        <div class="modal-dialog" role="document">
            <div class="modal-content p-16">
                <div class="modal-header justify-content-center">
                    <h4 class="modal-title fw-6">Add Card Deposits</h4>
                </div>
          <div class="modal-body">
          <form action="{{route('user.add.deposit')}}" method="post" enctype="multipart/form-data">
            @csrf
            <fieldset class="mt-20 input-icon">
            <label class="" for="">Deposit Type <span class="text-danger">*</span></label>
            <select name="deposit_type"  class="form-select " id="" required>
                <option value="card">Card Deposit</option>
              
            </select>
             </fieldset>

            <fieldset class="mt-20 input-icon">
            <label class="" for="">Currency <span class="text-danger">*</span></label>
            <select name="currency"  class="form-select text-success" id="currency" required>
                <option value="PKR">PKR</option>
                <option value="USD">USD</option>
            </select>
             </fieldset>

             <fieldset class="mt-20 input-icon">
              <label class="" for="">Amount <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="amount" placeholder="Enter Amount" value="" name="amount" required>
              </fieldset>
            <p class="text-danger" id="result"></p>
            <p class="text-danger">Mini Deposit Limit is 5$.</p>

            <fieldset class="mt-20 input-icon">
            <label class="form-label" for="">Payment Method <span class="text-danger">*</span></label>
            <select name="payment_method"  class="form-select text-success" id="payment-method" required>
                <option selected="" disabled="" value="">Choose...</option>
                <option value="bank-transfer">Bank Transfer</option>
                <option value="usdt-wallet">USDT TRC20</option>
                <option value="usdt-bep">USDT BEP20</option>
            </select>
            </fieldset>
     
            <div class="text-success mt-16" id="bank-details" style="display:none;">
            <p>Bank Name: Habib Metro Politen</p>
            <p>Account Title: Task Media Management </p>
            <p>Account Number: 6983129319714149394</p>
            <p>IBAN: PK88MPBL9831737140149394</p>
            </div>
            <center>
            <div   class="text-success mt-16"  id="usdt-wallet-details" style="display:none;">
            <img style="width:150px !important; height:150px !important" src="{{asset('uploads/usdtqr.png')}}" alt="">
            <p>USDT (TRC20) Wallet Address: TE7Am7swdEnBUr9H1TFLfAfskbYZwkwKuM</p>
            </div>
            </center>
            <center>
            <div   class="text-success mt-16"  id="usdt-bep" style="display:none;">
            <img style="width:150px !important; height:150px !important" src="{{asset('uploads/usdtbep.png')}}" alt="">
            <p>USDT (BEP20) Wallet Address: 0x12104c8C9742dAd65841d9A349823599148506BC</p>
            </div>
            </center>
            <fieldset class="mt-20 input-icon">
              <label class="form-label" for="">Transaction ID <span class="text-danger">*</span></label>
              <input type="text" class="form-control" placeholder="Enter Transaction ID" value="" name="trans_id" required>
              </fieldset>

              <fieldset class="mt-20 input-upload up-lg">
              <label class="form-label" for="">Proof <span class="text-danger">*</span></label>
                    <input type="file" class="form-control" name="attachment" required>
                </fieldset>
              
           
            
              <div class="d-flex gap-16 mt-20">
                    <button type="button" class="tf-btn secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="tf-btn primary">Save</button>
                </div>
                </form>
            </div>
        </div>
    </div>
    </div>
	<!-- end wallet modal -->



  	<!-- detail Model -->
<div class="modal fade " id="detailModal">
    <div class="modal-dialog" role="document">
        <div class="modal-content p-16">
            <div class="modal-header justify-content-center">
              <h4 class="modal-title fw-6">Remarks</h4>
             </div>
        <div class="modal-body">
        <p class="text-body-tertiary lh-lg mb-0"><div class="feedback"></div> </p>
      </div>
      <div class="d-flex gap-16 mt-20">
        <button type="button" class="tf-btn secondary" data-bs-dismiss="modal">Close</button>
    </div>
</div>
</div>
</div>
	





<!-- image Model -->
<div class="modal fade " id="imageModal">
    <div class="modal-dialog" role="document">
        <div class="modal-content p-16">
            <div class="modal-header justify-content-center">
              <h4 class="modal-title fw-6">Attachmant Preview</h4>
            </div>
                <div class="modal-body text-center">
                   <img id="modalImage" src="" class="img-fluid" alt="Preview">
                </div>
      <div class="d-flex gap-16 mt-20">
        <button type="button" class="tf-btn secondary" data-bs-dismiss="modal">Close</button>
    </div>
</div>
</div>
</div>
@endsection

@section('js')
<script>
    $(document).ready(function(){
        $(".view-image").click(function(){
            var imageUrl = $(this).data("image");
            $("#modalImage").attr("src", imageUrl);
        });
    });
</script>
<script>
  $('#currency').on('change', function() {
  var selectedCurrency = $(this).val();
  var amount = $('#amount').val();

  if (selectedCurrency === 'PKR') {
    var usdAmount = amount / 270;
    $('#result').text(usdAmount.toFixed(2) + ' USD');
  } else if (selectedCurrency === 'USD') {
    $('#result').text(amount + ' USD');
  }
});

$('#amount').on('input', function() {
  var selectedCurrency = $('#currency').val();
  var amount = $(this).val();

  if (selectedCurrency === 'PKR') {
    var usdAmount = amount / 270;
    $('#result').text(usdAmount.toFixed(2) + ' USD');
  } else if (selectedCurrency === 'USD') {
    $('#result').text(amount + ' USD');
  }
});
</script>
<script>
      $(document).ready(function() {
        $('#payment-method').on('change', function() {
          var selectedMethod = $(this).val();
          if (selectedMethod === 'bank-transfer') {
            $('#bank-details').show();
            $('#usdt-wallet-details').hide();
            $('#usdt-bep').hide();
          } else if (selectedMethod === 'usdt-wallet') {
            $('#bank-details').hide();
            $('#usdt-wallet-details').show();
            $('#usdt-bep').hide();
          }
          else if (selectedMethod === 'usdt-bep') {
            $('#bank-details').hide();
            $('#usdt-wallet-details').hide();
            $('#usdt-bep').show();
          }
        });
      });
    </script>

<script>
    "use strict";
    $('.detailBtn').on('click', function () {
            var modal = $('#detailModal');
            var feedback = $(this).data('admin_feedback');
            modal.find('.feedback').html(`<p> ${feedback} </p>`);
            modal.modal('show');
        });
    </script>
@endsection