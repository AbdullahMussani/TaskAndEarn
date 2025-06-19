@extends('layouts.user')
@section('title','Investments')
@section('content')

<div class="main-section">
    <div class="tf-container">
    <div class="section-title d-flex justify-content-between align-items-center mt-16">
    <a href="javascript:void(0);" class="icon back-btn"><i class="icon-back"></i></a>  
    <h3>Investments</h3>
    </div>    
         <div class="row">
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Total Investments</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id="total-users">${{number_format($investments->sum('amount'),2)}} </h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Approved Investments</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id="total-users">{{number_format($approvedInvest,2)}} </h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Current Plan</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id="total-users">{{Auth::user()->investPlan->name ?? 'n/a'}}</h6>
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
    <button type="button" data-bs-toggle="modal" class="btn btn-success mt-16" data-bs-target="#modal-wallet"><i class="fa-solid fa-plus"></i> Add Investment</button>
    <div class="card mt-16">
    <div class="card-body">
        <div class="table-responsive">
        <table class="table datatable order-column hover cell-border">
        <thead>
            <tr>
                <th>#</th>
                <th>Trx</th>
                <th>Plan</th>
                <th>Amount</th>
                <th>Currency</th>
                <th>Payment Method</th>
                <th>Transaction Id</th>
                <th>Status</th>
                <th>Remarks</th>
                <th>Attachment</th>
                <th>Date</th>
                 <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($investments as $data)
            <tr>
                <td>{{$data->id}}</td>
                <td>{{$data->trx}}</td>
                <td>{{$data->investPlan->name ?? 'N/A'}}</td>
                <td>{{number_format($data->amount,2)}}</td>
                <td>{{$data->currency}}</td>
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
                @php
                $start = \Carbon\Carbon::create($data->created_at->year, 6, 6)->startOfDay();
                $end = \Carbon\Carbon::create($data->created_at->year, 6, 30)->endOfDay();
                @endphp
                <td>
                @if($data->created_at->between($start, $end) && $data->status == 'approved' && $data->invest_type == 'real' && $data->trans_id != 'reinvest')
                @if(!isset($data->cashbackwithdraw))
                @if($data->invest_plan == 2 || $data->invest_plan == 3 || $data->invest_plan == 4 || $data->invest_plan == 5)
                <a id="" data-id="{{$data->id}}" class="btn btn-sm btn-success modalWithdraw">Cashback</a>
                @else
                <span class="text-muted">N/A</span>
                @endif
                @else
                <span class="text-muted">N/A</span>
                @endif
                @else
                    <span class="text-muted">N/A</span>
                @endif
                </td>
            </tr>
            @endforeach
           
            </tbody>
        </table>
        </div>
    </div>
</div>


    </div>
</div>


     <!-- wallet modal -->
     <div class="modal  fade" id="modal-wallet" >
    <div class="modal-dialog" role="document">
        <div class="modal-content p-16">
				<div class="modal-header justify-content-center">
              <h4 class="modal-title fw-6">Add Investment</h4>    
          </div>
          <div class="modal-body">
          <form action="{{route('user.add.investment')}}" method="post" enctype="multipart/form-data">
            @csrf
            <fieldset class="mt-20 input-fill">
                <label>Investment Plan <span class="text-danger">*</span></label>
                <select name="plan_id"  class="form-select text-success" id="plan" required>
                <option selected="" disabled="" value="">Choose Plan...</option>
                @foreach($investPlans as $data)
                <option value="{{$data->id}}">{{$data->name}}</option>
                @endforeach
            </select>
            </fieldset>


            <fieldset class="mt-20 input-fill">
            <label>Currency <span class="text-danger">*</span></label>
            <select name="currency"  class="form-select text-success" id="currency" required>
                <option value="PKR">PKR</option>
                <option value="USD">USD</option>
            </select>
            </fieldset>

            <fieldset class="mt-20 input-fill">
              <label class="" for="">Amount <span class="text-danger currAmt"></span></label>
              <input type="text"  class="form-control" id="display-amount"value="" name="amount" required>
              </fieldset>
            <p class="text-danger" id="result"></p>
          

		        <fieldset class="mt-20 input-fill">
            <label class="" for="">Payment Method <span class="text-danger">*</span></label>
            <select name="payment_method"  class="form-select text-success" id="payment-method" required>
                <option selected="" disabled="" value="">Choose...</option>
                <option value="bank-transfer">Bank Transfer</option>
                <option value="usdt-wallet">USDT Wallet</option>
                <option value="usdt-bep">USDT BEP20</option>
            </select>
            </fieldset>
     
            <div class="text-success" id="bank-details" style="display:none;">
            <p>Bank Name: Faysal Bank</p>
            <p>Account Title: Task Media Management </p>
            <p>Account Number: 3316301000003830</p>
            <p>IBAN: PK73FAYS3316301000003830</p>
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

            <fieldset class="mt-20 input-fill">
              <label  for="">Transaction ID <span class="text-danger">*</span></label>
              <input type="text" class="form-control" placeholder="Enter Transaction ID" value="" name="trans_id" required>
              </fieldset>

             
              <fieldset class="mt-20 input-upload up-lg">
              <label  for="">Proof <span class="text-danger">*</span></label>
                <input type="file" name="attachment" class="form-control" required>
            </fieldset>
			    	</div>
          <div class="d-flex gap-16 mt-20">
                <button type="button" class="tf-btn danger" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="tf-btn primary">Save</button>
            </div>
            </form>
        </div>
			</div>
		</div>
    </div>
	
	<!-- end wallet modal -->

<div class="modal modal--auto fade" id="addWithdraw" tabindex="-1" aria-labelledby="modal-wallet" aria-hidden="true">
      <div class="modal-dialog" role="document">
          <div class="modal-content p-16">
            <div class="modal-header justify-content-center">
                <h4 class="modal-title fw-6">Cashback</h4>
            </div>
        <div class="modal-body">
          <form action="{{route('user.investment.cashback')}}" method="post" >
              @csrf
              <input type="hidden" value="" id="investId" name="investid">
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
    $(document).on("click", ".view-image", function(e){
        e.preventDefault();
        var imageUrl = $(this).data("image");
        $("#modalImage").attr("src", imageUrl);
        $("#imageModal").modal("show");
    });
});

</script>
<script>
$(document).ready(function() {
    var exchangeRate = 270;
    $('#plan,#currency').change(function() {
        var planId = $('#plan').val();
        if ($('#plan').val() == '5') {
       
        }
        else{
       
        }
        $.ajax({
            type: 'GET',
            url: "{{route('user.plan.amount')}}",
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