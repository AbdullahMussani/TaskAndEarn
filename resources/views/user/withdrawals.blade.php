@extends('layouts.user')
@section('title','Withdrawals')
@section('css')
<style>
     .popupcontent {
      font-family: 'Noto Nastaliq Urdu', 'Arial', sans-serif;
      text-align: right;
    }
</style>
@endsection
@section('content')

<div class="main-section">
    <div class="tf-container">
      <div class="section-title d-flex justify-content-between align-items-center mt-16">
      <a href="javascript:void(0);" class="icon back-btn"><i class="icon-back"></i></a>  
      <h3>Withdrawals</h3>
      </div>
     
      <div class="row">
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Tasks Balance</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id="total-users">${{number_format(Auth::user()->balance,2)}} </h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Profit Balance</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id="total-users">${{number_format(Auth::user()->profit,2)}}</h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Level Income</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id="total-users">${{number_format(Auth::user()->level_income,2)}}</h6>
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
         @can('user_browse_wallet')
        <button type="button" data-bs-toggle="modal" class="btn btn-warning mt-16" data-bs-target="#modal-wallet"><i class="fa-solid fa-sack-dollar"></i> P2P Wallet</button>
        @endcan
        @if ($today == Carbon\Carbon::SUNDAY || $today == Carbon\Carbon::SATURDAY) 
        <h4 class="text-danger mt-16">پیارے صارفین،  
        تکلیف کے لیے معذرت خواہ ہیں۔ ہفتہ اور اتوار کو کمپنی بند ہوتی ہے، اس لیے ان دنوں میں *ویڈراولز  کی سہولت موجود نہیں ہوتی۔ آپ پیر سے جمعہ کے درمیان **ویڈراول* اپلائی کر سکتے ہیں۔  
        ویڈراول کی منظوری کا وقت *48 ورکنگ گھنٹے* ہے</h4>
        <h6 class="text-danger mt-4">
        We apologize for the inconvenience. The company remains closed on *Saturday and Sunday, so **withdrawals* are not available on these days. You can apply for *withdrawals* from *Monday to Friday*.  
        The approval time for withdrawals is *48 working hours*. 
       </h6>
        @else
        @if($paymentMethods->isNotEmpty())
        @if(isset($kyc) && $kyc->status == 'approved')
        @if ($today == Carbon\Carbon::FRIDAY || $today == Carbon\Carbon::SATURDAY || $today == Carbon\Carbon::SUNDAY || $today == Carbon\Carbon::MONDAY || $today == Carbon\Carbon::TUESDAY) 
        Dear Task & Earn Family,

        Wishing you and your loved ones a joyous and blessed Eid-ul-Adha!

        Please note that due to Eid holidays, all withdrawals will be temporarily paused from Friday, June 6 to Tuesday, June 10. Normal operations will resume after the holidays.

        Thank you for your understanding and continued support.

        Warm regards,
        Team Task & Earn
        @else
        <button type="button" data-bs-toggle="modal" class="btn btn-success mt-16" data-bs-target="#modalWithdraw"><i class="fa-solid fa-sack-dollar"></i> Withdraw Balance</button>
        @endif
        @else
        <a class="btn btn-sm btn-primary mt-16" href="{{route('user.kyc')}}">Click Here! Please First Complete Your KYC Detail.</a>

        @endif
        @else
        <a class="btn btn-sm btn-primary mt-16" href="{{route('user.account')}}">Click Here! Please First Add Your Payment Method.</a>
        @endif
        @endif
    <div class="card mt-16">
    <div class="card-body">
        <div class="table-responsive">
        <table class="table text-white datatable">
        <thead>
            <tr>
                <th>#</th>
                <th>Method</th>
                <th>Amount</th>
                <th>Charges</th>
                <th>Currency</th>
                <th>Account Type</th>
				        <th>Account Number</th>
                <th>Status</th>
                <th>Remarks</th>
                <th>Attachment</th>
                <th>Type</th>
                <th>Date</th>
               
            </tr>
        </thead>
        <tbody>
            @foreach($withdrawals as $data)
            <tr>
                <td>{{$data->trx}}</td>
                <td>{{$data->withdraw_method ?? 'N/A'}}</td>
                <td>{{number_format($data->amount,4)}}</td>
                <td>{{number_format($data->charges,4)}}</td>
                <td>{{$data->currency}}</td>
                <td>{{$data->account_type ?? 'N/A'}}</td>
                <td>{{$data->account_number ?? 'N/A'}}</td>
                @if($data->status == 'pending')
                <td><span class="badge bg-primary">Pending</span></td>
                @elseif($data->status == 'cancel')
                <td><span class="badge bg-danger">Cancel</span></td>
                @elseif($data->status == 'proccess')
                <td><span class="badge bg-info">In Process</span></td>
                @else
                  <td><span class="badge bg-success">{{$data->status}}</span></td>
                @endif
                <td><button class="btn-info btn badge detailBtn"
                        data-admin_feedback="{{$data->admin_feedback}}"><i
                class="fas fa-info"></i></button></td>
                @if(isset($data->attachment))
                <td><a target="_blank" href="https://taskandearn.s3.us-east-1.amazonaws.com/{{$data->attachment ?? ''}}"><img width="80" height="80" src="https://taskandearn.s3.us-east-1.amazonaws.com/{{$data->attachment ?? ''}}" alt=""></a></td>
                @else 
                <td>N/A</td>
                @endif
                @if($data->detail == 'wallet')
                <td>Wallet Transfer</td>
                @else
                <td>Withdrawal</td>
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

     <!-- Withdraw modal -->
	<div class="modal modal--auto fade" id="modalWithdraw" tabindex="-1" aria-labelledby="modal-wallet" aria-hidden="true">
      <div class="modal-dialog" role="document">
          <div class="modal-content p-16">
            <div class="modal-header justify-content-center">
                <h4 class="modal-title fw-6">Withdraw Balance</h4>
            </div>
        <div class="modal-body">
          <form action="{{route('user.withdraw.request')}}" method="post" >
              @csrf
              <fieldset class="mt-20 input-fill">
              <label class="form-label" for="">Balance Type</label>
              <select name="withdraw_method"  class="form-select " id="withdraw-method" required>
              <option selected="" disabled="" value="">Choose...</option>
              <option value="task-earning">Task Earning Balance</option>
              <option value="profit-balance">Profit Balance</option>
              <option value="level-income">Level Income</option>
              </select>
              </div>
              </fieldset>

              <fieldset class="mt-20 input-fill">
                <label class="form-label" for="">Available Balance</label>
                <input type="text" id="balance" class="form-control " readonly value="">
              </fieldset>

              <fieldset class="mt-20 input-fill">
              <label class="form-label" for="">Amount</label>
              <input type="text" class="form-control" id="amount" placeholder="Enter Amount" value="" name="amount" required>
              <small class="text-danger">NOTE! 5% fee deducted on every transaction.</small>
              </fieldset>

              <fieldset class="mt-20 input-fill">
              <label class="form-label " for="">Payment Method</label>
              <select name="account_type"  class="form-select text-danger" id="payment-method" required>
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


    <!-- Wallet modal -->
    <div class="modal modal--auto fade" id="modal-wallet" tabindex="-1" aria-labelledby="modal-wallet" aria-hidden="true">
      <div class="modal-dialog" role="document">
          <div class="modal-content p-16">
            <div class="modal-header justify-content-center">
                <h4 class="modal-title fw-6">Wallet Transfer</h4>
            </div>
        <div class="modal-body">
          <form action="{{route('user.wallet.transfer')}}" method="post" >
              @csrf
              <fieldset class="mt-20 input-fill">
              <label class="form-label" for="">Balance Type</label>
              <select name="withdraw_method"  class="form-select " id="wallet-method" required>
              <option selected="" disabled="" value="">Choose...</option>
              <option value="task-earning">Task Earning Balance</option>
              <option value="profit-balance">Profit Balance</option>
              <option value="level-income">Level Income</option>
              </select>
              </div>
              </fieldset>

              <fieldset class="mt-20 input-fill">
                <label class="form-label" for="">Available Balance</label>
                <input type="text" id="" class="form-control balance" readonly value="">
              </fieldset>

              <fieldset class="mt-20 input-fill">
              <label class="form-label" for="">Amount</label>
              <input type="text" class="form-control"  placeholder="Enter Amount" value="" name="amount" required>
              <small class="text-danger">NOTE! 3% fee deducted on every transaction.</small>
              </fieldset>

              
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




	<!-- remarks Model -->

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



<div class="modal fade" id="modalLong">
        <div class="modal-dialog" role="document">
            <div class="modal-content p-16">
                <div class="modal-header justify-content-center">
                
                   
                </div>
                <div class="modal-body popupcontent">
                <h4>محترم ٹاسک اینڈ ارن فیملی</h4>
                <h5>اہم اطلاع!</h5>
                    سیکیورٹی کے حوالے سے ایک نہایت ضروری اعلان کیا جا رہا ہے۔ ہمیں مسلسل شکایات موصول ہو رہی ہیں کہ کچھ لوگ کسی دوسرے ممبر کا شناختی کارڈ (سی این آئی سی) استعمال کر کے کسی اور کے بینک اکاؤنٹ کی تفصیلات دے کر پیسے وصول کر رہے ہیں۔ اس کی وجہ سے اصل صارف کو شدید پریشانی کا سامنا کرنا پڑ رہا ہے کیونکہ اسے رقم کی واپسی نہیں ملتی، جبکہ ہماری جانب سے ادائیگی ہو چکی ہوتی ہے۔ بعد میں جب اصل صارف ہم سے رابطہ کرتا ہے تو ہمیں معلوم ہوتا ہے کہ ادائیگی اُس شخص کو ہو چکی ہے جس کا بینک اکاؤنٹ استعمال کیا گیا تھا۔

                اس مسئلے سے بچنے کے لیے اب سے صرف اُن صارفین کی ادائیگیاں کی جائیں گی جن کا (سی این آئی سی) اور بینک اکاؤنٹ کا نام آپس میں میچ کرے گا۔ اگر معلومات میں فرق پایا گیا تو ادائیگی روک دی جائے گی۔

                تمام ممبران سے گزارش ہے کہ اپنا اصل شناختی کارڈ اور اصل بینک اکاؤنٹ نمبر درج کریں، ورنہ آپ کی ادائیگی ممکن نہیں ہوگی۔
                    <p>
                    شکریہ<br>
                    ٹاسک اینڈ ارن ٹیم
                    </p>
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
      $(document).ready(function() {
        $('#wallet-method').on('change', function() {
          var taskBalance = {{Auth::user()->balance }};
          var profitBalance = {{Auth::user()->profit }};
          var levelIncome = {{ Auth::user()->level_income }};
          var selectedMethod = $('#wallet-method').val();
          if (selectedMethod === 'task-earning') {
            $('.balance').val(taskBalance);
          } 
          else if (selectedMethod === 'profit-balance') {
            $('.balance').val(profitBalance);
          }
         
          else if (selectedMethod === 'level-income') {
            $('.balance').val(levelIncome);
          }
         
        });
      });
    </script>
    <script>
      $(document).ready(function() {
      
        $('#withdraw-method').on('change', function() {
          var taskBalance = {{Auth::user()->balance }};
          var profitBalance = {{Auth::user()->profit }};
          var levelIncome = {{ Auth::user()->level_income }};
          var selectedMethod = $('#withdraw-method').val();
         
          if (selectedMethod === 'task-earning') {
            $('#balance').val(taskBalance);
          } 
        
          else if (selectedMethod === 'profit-balance') {
            $('#balance').val(profitBalance);
          }
          else if (selectedMethod === 'level-income') {
            $('#balance').val(levelIncome);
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
    $(document).ready(function(){
        $("#modalLong").modal('show');
    });
    
	</script>
@endsection