@extends('front.front-layout')
@section('title','Withdrawals')
@section('content')

<!-- leaderboard -->
<section class="section section--first">
		<!-- section head -->
		<div class="section__head">
			<div class="container">
				<div class="row">
					<!-- breadcrumb -->
					<div class="col-12">
						<ul class="breadcrumbs">
							<li class="breadcrumbs__item"><a href="{{route('user.dashboard')}}">Dashboard</a></li>
							<li class="breadcrumbs__item breadcrumbs__item--active">Withdrawals</li>
						</ul>
					</div>
					<!-- end breadcrumb -->

					<!-- section title -->
					<div class="col-12">
						<div class="section__title section__title--left section__title--page">
							<h1>Withdrawals</h1>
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


        <!-- features -->
	<section class="section">
		<div class="container">
      <p class="text-warning">السّلام علیکم 🌟

پیارے ممبران،

پہلے جو پیغام دیا گیا تھا وہ صرف ایک مشورہ تھا، جس کی بنیاد پر مینجمنٹ نے فیصلہ لیا تھا کہ کمپنی ہفتہ اور اتوار کو ٹاسک اور وڈراولز بند کرے گی۔ لیکن اب مینجمنٹ نے حتمی فیصلہ کر لیا ہے کہ آپ باقی تمام کام جیسے جوائننگز، ٹاسک وغیرہ اپنی روٹین کے مطابق کر سکتے ہیں، صرف وڈراولز ہفتہ اور اتوار کو نہیں ہوں گے۔

آپ کے تعاون کا شکریہ!</p>
<p class="text-warning">
Dear Community,
The previous message was based on a suggestion, which led management to decide that tasks and withdrawals would be off on Saturday and Sunday. However, the final decision is now made: you can continue all activities like joinings and tasks as usual, but withdrawals will not be processed on Saturday and Sunday.

Thank you for your cooperation!
</p>
			<div class="row">
				<div class="col-12 col-lg-4">
					<div class="features features--first">
						<h3 class="features__title">Total Earning</h3>
						<p class="features__text">{{number_format(Auth::user()->total_earning,6)}}</p>
					</div>
				</div>

				<div class="col-12 col-lg-4">
					<div class="features features--yellow">
						<h3 class="features__title">Available Balance</h3>
						<p class="features__text">{{number_format(Auth::user()->balance,6)}}</p>
					</div>
				</div>

				<div class="col-12 col-lg-4">
					<div class="features features--nephrite">
						<h3 class="features__title">Total Withdraw</h3>
						<p class="features__text">{{number_format($totalApp,2)}}</p>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- end features -->

    <div class="container">
    <button   type="button" data-bs-toggle="modal" class="btn btn-success" data-bs-target="#modal-wallet"><i class="fa-solid fa-sack-dollar"></i> Withdraw Balance</button>
    <div class="card mt-2">
    <div class="card-body">
        <div class="table-responsive">
        <table class="table text-white datatable">
        <thead>
            <tr>
                <th>#</th>
                <th>Amount</th>
                <th>Charges</th>
                <th>Currency</th>
                <th>Account Type</th>
				        <th>Account Number</th>
                <th>Status</th>
                <th>Remarks</th>
                <th>Attachment</th>
                <th>Date</th>
               
            </tr>
        </thead>
        <tbody>
            @foreach($withdrawals as $data)
            <tr>
                <td>{{$data->trx}}</td>
                <td>{{number_format($data->amount,4)}}</td>
                <td>{{number_format($data->charges,4)}}</td>
                <td>{{$data->currency}}</td>
                <td>{{$data->account_type ?? ''}}</td>
                <td>{{$data->account_number ?? ''}}</td>
                @if($data->status == 'pending')
                <td><span class="badge bg-primary">Pending</span></td>
                @elseif($data->status == 'cancel')
                <td><span class="badge bg-danger">Cancel</span></td>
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

					<h4 class="modal__title">Withdraw Balance</h4>
          <form action="{{route('user.withdraw.request')}}" method="post" >
            @csrf
				    <div class="form-group">
                <label class="form-label text-white" for="">Available Balance</label>
                <input type="text" class="form__input" readonly value="{{number_format(Auth::user()->balance,2)}}">
            </div>

            <div class="form-group">
              <label class="form-label text-white" for="">Amount</label>
              <input type="text" class="form__input" placeholder="Enter Amount" value="" name="amount" required>
              <small class="text-danger">NOTE! 0.5% fee deducted on every transaction.</small>
            </div>

					 <div class="form-group">
            <label class="form-label text-white" for="">Payment Method</label>
						<select name="account_type"  class="form__select text-danger" id="payment-method" required>
						<option selected="" disabled="" value="">Choose...</option>
            @foreach($paymentMethods as $data)
							<option value="{{$data->id}}">{{ucfirst($data->account_type)}}</option>
            @endforeach
						</select>
            </div>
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
              <div class="form-group mt-3" >
                <button type="submit" class="btn btn-primary ">Submit </button>
                <a class="btn btn-danger" href="{{route('user.profile')}}">Add New Payment Method </a>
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
@endsection