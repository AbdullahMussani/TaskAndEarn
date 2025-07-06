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
         @php
            use Carbon\Carbon;
            $today = Carbon::now()->dayOfWeek;
        @endphp

        @can('user_browse_wallet')
            @if(isset($kyc) && $kyc->status === 'approved')
                <div class="d-flex flex-wrap gap-2 mt-16">
                  
                    <button type="button"
                            class="btn btn-warning flex-fill"
                            data-bs-toggle="modal"
                            data-bs-target="#modal-wallet"
                            data-bs-toggle="tooltip"
                            title="Send or receive funds via secure P2P Wallet">
                        <i class="fa-solid fa-wallet me-1"></i> P2P Wallet
                    </button>

                    @if(!in_array($today, [Carbon::SATURDAY, Carbon::SUNDAY]))
                        @if($paymentMethods->isNotEmpty())
                            <button type="button"
                                    class="btn btn-success flex-fill"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalWithdraw"
                                    data-bs-toggle="tooltip"
                                    title="Withdraw your balance securely">
                                <i class="fa-solid fa-money-bill-wave me-1"></i> Withdraw Balance
                            </button>
                        @else
                            <a href="{{ route('user.account') }}"
                              class="btn btn-outline-primary flex-fill"
                              data-bs-toggle="tooltip"
                              title="Add a payment method to enable withdrawals">
                                <i class="fa-solid fa-plus me-1"></i> Add Payment Method
                            </a>
                        @endif
                    @endif
                </div>
            @else
              
                <a href="{{ route('user.kyc') }}" class="btn btn-outline-primary mt-4">
                    <i class="fa-solid fa-id-card me-1"></i> Complete Your KYC to Access Wallet Features
                </a>
            @endif
        @endcan

        @if(in_array($today, [Carbon::SATURDAY, Carbon::SUNDAY]))
        <div class="alert alert-danger d-flex align-items-start gap-3 mt-4 flex-wrap" role="alert">
            <i class="fa-solid fa-circle-exclamation fs-4 text-warning"></i>
            <div>
                <strong class="d-block mb-1">Notice:</strong>
                <span>Withdrawals are <strong>unavailable on Saturday and Sunday</strong> due to company closure.</span><br>
                <span>You can request withdrawals from <strong>Monday to Friday</strong>.</span><br>
                <span>Approval time: <strong>within 48 working hours</strong>.</span>
            </div>
        </div>
        @endif


    <div class="card mt-16">
    <div class="card-body">
        <div class="table-responsive">
        <table class="table text-white datatable">
        <thead>
            <tr>
                <th>#</th>
                <th>Trx</th>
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
                <td>{{$data->id}}</td>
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
          <form action="{{route('user.withdraw.request')}}" method="post" id="change-account-form">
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

              <div class="form-group mt-3">
                    <button type="button" id="send-otp-btn" class="btn btn-success">
                        <span class="spinner-border spinner-border-sm d-none" id="otp-spinner" role="status" aria-hidden="true"></span>
                        Send OTP Code
                    </button>
                </div>

                <!-- OTP Input Field (hidden initially) -->
                <div class="form-group mt-3" id="otp-input-group" style="display: none;">
                    <label for="otp_code">Enter OTP</label>
                    <input type="text" id="otp_code" name="otp_code" class="form-control" placeholder="Enter the OTP" required>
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
          <form action="{{route('user.wallet.transfer')}}" method="post" id="wallet-transfer-form" >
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

              <div class="form-group mt-3">
                <button type="button" id="send-otp-wallet-btn" class="btn btn-success">
                    <span class="spinner-border spinner-border-sm d-none" id="otp-wallet-spinner" role="status" aria-hidden="true"></span>
                    Send OTP Code
                </button>
            </div>

            <div class="form-group mt-3" id="otp-wallet-input-group" style="display: none;">
                <label for="otp_wallet_code">Enter OTP</label>
                <input type="text" id="otp_wallet_code" name="otp_code" class="form-control" placeholder="Enter the OTP" required>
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

<script>
$(document).ready(function() {
    $('#send-otp-btn').click(function() {
       

        $('#send-otp-btn').attr('disabled', true);
        $('#otp-spinner').removeClass('d-none');

        $.ajax({
            url: '{{ route("user.sendOtp") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                type: 'withdrawal'
            },
            success: function(response) {
                $('#otp-input-group').slideDown();
                showToast('OTP sent successfully. Please check your email.', 'success');
                startOtpCooldown(); // 🔁 Start cooldown here
            },
            error: function(xhr) {
                showToast('Failed to send OTP. Try again.', 'error');
                $('#send-otp-btn').attr('disabled', false); // Re-enable on failure
            },
            complete: function() {
                $('#otp-spinner').addClass('d-none');
            }
        });
    });

    // Form submission with OTP validation
    $('#change-account-form').submit(function(e) {
        e.preventDefault();

        const otp = $('#otp_code').val();
        const form = this;

        if (!otp) {
            showToast('Please enter the OTP before submitting.', 'error');
            return;
        }

        $.ajax({
            url: '{{ route("user.verifyOtp") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                otp: otp,
                type: 'withdrawal'
            },
            success: function(response) {
                showToast('OTP verified successfully!', 'success');
                form.submit(); // Native submit after success
            },
            error: function(xhr) {
                showToast('OTP verification failed. Please check your code.', 'error');
            }
        });
    });

    // 🔁 Cooldown logic
    function startOtpCooldown() {
        let timer = 60;
        const btn = $('#send-otp-btn');
        const originalText = 'Send OTP Code';

        btn.prop('disabled', true);

        const interval = setInterval(() => {
            btn.text(`Wait (${timer}s)`);
            timer--;

            if (timer < 0) {
                clearInterval(interval);
                btn.text(originalText);
                btn.prop('disabled', false);
            }
        }, 1000);
    }

    // ✅ Toast alert
    function showToast(message, type = 'success') {
        const color = type === 'success' ? '#4caf50' : '#f44336';
        const toast = $('<div></div>')
            .text(message)
            .css({
                position: 'fixed',
                bottom: '30px',
                right: '30px',
                background: color,
                color: 'white',
                padding: '12px 20px',
                borderRadius: '5px',
                boxShadow: '0 2px 10px rgba(0,0,0,0.2)',
                zIndex: 9999,
                opacity: 0,
            }).appendTo('body').animate({opacity: 1}, 300);

        setTimeout(() => toast.fadeOut(300, () => toast.remove()), 3000);
    }
});
</script>

<script>
  $(document).ready(function() {
    // P2P WALLET OTP
    $('#send-otp-wallet-btn').click(function() {
        $('#send-otp-wallet-btn').attr('disabled', true);
        $('#otp-wallet-spinner').removeClass('d-none');

        $.ajax({
            url: '{{ route("user.sendOtp") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                type: 'wallet_transfer'
            },
            success: function(response) {
                $('#otp-wallet-input-group').slideDown();
                showToast('OTP sent successfully for wallet transfer.', 'success');
                startOtpWalletCooldown();
            },
            error: function(xhr) {
                showToast('Failed to send OTP. Try again.', 'error');
                $('#send-otp-wallet-btn').attr('disabled', false);
            },
            complete: function() {
                $('#otp-wallet-spinner').addClass('d-none');
            }
        });
    });

    $('#wallet-transfer-form').submit(function(e) {
        e.preventDefault();

        const otp = $('#otp_wallet_code').val();
        const form = this;

        if (!otp) {
            showToast('Please enter the OTP before submitting.', 'error');
            return;
        }

        $.ajax({
            url: '{{ route("user.verifyOtp") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                otp: otp,
                type: 'wallet_transfer'
            },
            success: function(response) {
                showToast('OTP verified successfully!', 'success');
                form.submit();
            },
            error: function(xhr) {
                showToast('OTP verification failed. Please check your code.', 'error');
            }
        });
    });

    function startOtpWalletCooldown() {
        let timer = 60;
        const btn = $('#send-otp-wallet-btn');
        const originalText = 'Send OTP Code';

        btn.prop('disabled', true);

        const interval = setInterval(() => {
            btn.text(`Wait (${timer}s)`);
            timer--;

            if (timer < 0) {
                clearInterval(interval);
                btn.text(originalText);
                btn.prop('disabled', false);
            }
        }, 1000);
    }

    function showToast(message, type = 'success') {
        const color = type === 'success' ? '#4caf50' : '#f44336';
        const toast = $('<div></div>')
            .text(message)
            .css({
                position: 'fixed',
                bottom: '30px',
                right: '30px',
                background: color,
                color: 'white',
                padding: '12px 20px',
                borderRadius: '5px',
                boxShadow: '0 2px 10px rgba(0,0,0,0.2)',
                zIndex: 9999,
                opacity: 0,
            }).appendTo('body').animate({opacity: 1}, 300);

        setTimeout(() => toast.fadeOut(300, () => toast.remove()), 3000);
    }
});

</script>
<script>
  var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
tooltipTriggerList.map(function (tooltipTriggerEl) {
  return new bootstrap.Tooltip(tooltipTriggerEl);
});
</script>
@endsection