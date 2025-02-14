
@extends('front.front-layout')
@section('title','Invest Now')
@section('content')
<section class="section section--first">
		<!-- section head -->
		<div class="section__head">
			<div class="container">
				<div class="row">
					<!-- breadcrumb -->
					<div class="col-12">
						<ul class="breadcrumbs">
							<li class="breadcrumbs__item"><a href="{{route('user.dashboard')}}">Dashboard</a></li>
							<li class="breadcrumbs__item breadcrumbs__item--active">Invest Now</li>
						</ul>
					</div>
					<!-- end breadcrumb -->

					<!-- section title -->
					<div class="col-12">
						<div class="section__title section__title--left section__title--page">
							<h1>Invest Now</h1>
						</div>
					</div>
					<!-- end section title -->
				</div>
			</div>

			<!-- bg animation -->
			<div id="canvas2" class="section__canvas"></div>
			<!-- end bg animation -->
		</div>
		<!-- end section head -->

	<section class="section">
		<div class="container">
			<div class="row">
				<div class="col-12 col-lg-4">
					<div class="features features--first">
						<h3 class="features__title">Total Investment</h3>
						<p class="features__text">{{number_format($investments->sum('amount'),2)}}</p>
					</div>
				</div>

				<div class="col-12 col-lg-4">
					<div class="features features--yellow">
						<h3 class="features__title">Approved Investment</h3>
						<p class="features__text">{{number_format($approvedInvest,2)}}</p>
					</div>
				</div>

				<div class="col-12 col-lg-4">
					<div class="features features--nephrite">
						<h3 class="features__title">Invest Plan</h3>
						<p class="features__text">{{Auth::user()->investPlan->name ?? 'n/a'}}</p>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- end features -->

    <div class="container">
    @if (count($errors) > 0)
        <div class="alert alert-danger ">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <button   type="button" data-bs-toggle="modal" class="btn btn-success" data-bs-target="#modal-wallet"><i class="fa-solid fa-plus"></i> Add Investment</button>
    <div class="card mt-2">
    <div class="card-body">
        <div class="table-responsive">
        <table class="table text-white datatable">
        <thead>
            <tr>
                <th>#</th>
                <th>Plan</th>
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
            @foreach($investments as $data)
            <tr>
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
                <td><a target="_blank" href="https://taskandearn.s3.us-east-1.amazonaws.com/{{$data->attachment ?? ''}}"><img width="80" height="80" src="https://taskandearn.s3.us-east-1.amazonaws.com/{{$data->attachment ?? ''}}" alt=""></a></td>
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
        </section>
	<!-- end leaderboard -->


    <!-- model -->
     <!-- wallet modal -->
	<div class="modal modal--auto fade" id="modal-wallet" tabindex="-1" aria-labelledby="modal-wallet" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content">
				<div class="modal__content">
					<button class="modal__close" type="button" data-bs-dismiss="modal" aria-label="Close"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M13.41,12l6.3-6.29a1,1,0,1,0-1.42-1.42L12,10.59,5.71,4.29A1,1,0,0,0,4.29,5.71L10.59,12l-6.3,6.29a1,1,0,0,0,0,1.42,1,1,0,0,0,1.42,0L12,13.41l6.29,6.3a1,1,0,0,0,1.42,0,1,1,0,0,0,0-1.42Z"/></svg></button>

					<h4 class="modal__title">Add Investment</h4>
          <form action="{{route('user.add.investment')}}" method="post" enctype="multipart/form-data">
            @csrf

            <div class="form-group mb-2">
            <label class="form-label text-white" for="">Investment Plan <span class="text-danger">*</span></label>
            <select name="plan_id"  class="form__select text-success" id="plan" required>
                <option selected="" disabled="" value="">Choose Plan...</option>
                @foreach($investPlans as $data)
                <option value="{{$data->id}}">{{$data->name}}</option>
                @endforeach
            </select>
            </div>

            <div class="form-group mb-2">
            <label class="form-label text-white" for="">Currency <span class="text-danger">*</span></label>
            <select name="currency"  class="form__select text-success" id="currency" required>
                <option value="PKR">PKR</option>
                <option value="USD">USD</option>
            </select>
            </div>

            <div class="form-group mb-2">
              <label class="form-label text-white" for="">Amount <span class="text-danger currAmt"></span></label>
              <input type="text" readonly class="form__input" id="display-amount"value="" name="amount" required>
            </div>
            <p class="text-danger" id="result"></p>
          

		<div class="form-group mb-2">
            <label class="form-label text-white" for="">Payment Method <span class="text-danger">*</span></label>
            <select name="payment_method"  class="form__select text-success" id="payment-method" required>
                <option selected="" disabled="" value="">Choose...</option>
                <option value="bank-transfer">Bank Transfer</option>
                <option value="usdt-wallet">USDT Wallet</option>
            </select>
            </div>
     
            <div class="text-success" id="bank-details" style="display:none;">
            <p>Bank Name: Faisal Bank</p>
            <p>Account Title: Task Media Management </p>
            <p>Account Number: 3316301000003830</p>
            <p>IBAN: PK73FAYS3316301000003830</p>
            </div>
            
            <div   class="text-success"  id="usdt-wallet-details" style="display:none;">
            <p>USDT Wallet Address: TE7Am7swdEnBUr9H1TFLfAfskbYZwkwKuM</p>
            </div>

            <div class="form-group mb-2">
              <label class="form-label text-white" for="">Transaction ID <span class="text-danger">*</span></label>
              <input type="text" class="form__input" placeholder="Enter Transaction ID" value="" name="trans_id" required>
            </div>

            <div class="form-group mb-2">
              <label class="form-label text-white" for="">Proof <span class="text-danger">*</span></label>
              <input type="file" class="form__input"  name="attachment" required>
            </div>
           
              <div class="form-group mt-3" >
                <button type="submit" class="btn btn-primary ">Submit </button>

              </div>
              </form>
				</div>
			</div>
		</div>
	</div>
	<!-- end wallet modal -->



	<!-- detail Model -->
<div class="modal fade " id="detailModal" tabindex="-1" aria-hidden="true">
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


$(document).ready(function() {
    var exchangeRate = 270; // 1 USD = 270 PKR
    
    // Get plan amount when plan is changed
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
          } else if (selectedMethod === 'usdt-wallet') {
            $('#bank-details').hide();
            $('#usdt-wallet-details').show();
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