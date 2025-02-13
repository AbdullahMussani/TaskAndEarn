@extends('front.front-layout')
@section('title','Upgrade Card')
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
							<li class="breadcrumbs__item breadcrumbs__item--active">Upgrade Card</li>
						</ul>
					</div>
					<!-- end breadcrumb -->
					<!-- section title -->
					<div class="col-12">
						<div class="section__title section__title--left section__title--page">
							<h4 class="fw-bold text-white">Upgrade to {{$plan->title}} Card</h4>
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

     <div class="container">
    @if(Session::has('message'))
		<div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
			<strong>Message!</strong> {{ Session::get('message') }}
			</div>
	@endif
  @if (count($errors) > 0)
        <div class="alert alert-danger mt-4 ">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
        <div class="row mt-4">
            <div class="col-md-6 mt-2">
                <div class="card">
                <div class="thumbnail">
                    <img class="img1" width="100%" src="{{asset($plan->img1)}}" alt="{{$plan->title}}">
                    <img class="img2" width="100%" src="{{asset($plan->img2)}}" alt="{{$plan->title}}">
                </div>
                </div>
            </div>

            <div class="col-md-6 mt-2">
                <div class="card">
                    <div class="card-body">
                        <h6 class="fw-bold">Title  <i class="fa fa-play px-2"></i> <small> {{ucfirst($plan->title ?? '')}}</small></h6>
                        <h6 class="fw-bold">Buying Amount  <i class="fa fa-play px-2"></i> <small> ${{$plan->amount ?? ''}}</small></h6>
                        <h6 class="fw-bold">Videos Watch  <i class="fa fa-play px-2"></i> <small> {{$plan->watch_videos ?? ''}}</small></h6>
                        <h6 class="fw-bold">Income  <i class="fa fa-play px-2"></i> <small> {{$plan->income ?? ''}} PKR ≈ ${{number_format($plan->income/277,4)}}</small></h6>
                        
                        <form action="{{route('user.purchase.plan',$plan->id)}}" method="post" id="formRegister" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group mb-3">
                                <label class="form-label text-white" for="">Payment Method</label>
                                 <select name="payment_method" class="form__select text-danger" id="payment-method" required>
                                 <option selected="" disabled="" value="">Choose...</option>
                                 <option value="deposit">Deposit Balance</option>
                                 <option value="balance">Earning Balance</option>
                                 <option value="bank-transfer">Bank Transfer</option>
                                 <option value="usdt-wallet">USDT Wallet</option>
                                 </select>
                            </div>
                            <div class="text-success" id="bank-details" style="display:none;">
                                <p>Bank Name: Habib Metro Politen</p>
                                <p>Account Title: Task Media Management </p>
                                <p>Account Number: 6983129319714149394</p>
                                <p>IBAN: PK88MPBL9831737140149394</p>
                                </div>
                            <div id="depositBalance" style="display:none;">
                            <p class="text-danger"> <strong >Available Balance:</strong>  ${{Auth::user()->total_deposits ?? '0'}}</p>
                            </div>
                            <div   class="text-success"  id="usdt-wallet-details" style="display:none;">
                                <p>USDT Wallet Address: TE7Am7swdEnBUr9H1TFLfAfskbYZwkwKuM</p>
                                </div>
                            <div id="reffBalance" style="display:none;">
                                <p class="text-danger"> <strong >Available Balance:</strong> ${{Auth::user()->balance ?? '0'}}</p>
                            </div>
                          
                            <div class="form-group mb-3">
                                <label class="form-label text-white" for="">Payout amount:</label>
                                <input type="text" id="amount" name="amount" class="form__input" readonly value="">
                            </div>
                            <div id="attachment" style="display:none;">
                            <div class="form-group mb-2">
                            <label class="form-label text-white" for="">Currency <span class="text-danger">*</span></label>
                            <select name="currency"  class="form__select text-success" id="currency" >
                                <option value="USD">USD</option>
                                <option value="PKR">PKR</option>
                              
                            </select>
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label text-white" for="">Transaction Id <span class="text-danger">*</span></label>
                                <input type="text" name="trans_id" id="" class="form__input"  value="">
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label text-white" for="">Attachment <span class="text-danger">*</span></label>
                                <input type="file" name="attachment" id="" class="form__input" >
                            </div>
                            </div>
                            @if($plan->title == 'gold' || $plan->title == 'platinum' || $plan->title == 'diamond')
                            <div class="form-group mb-3">
                                <label class="form-label text-white" for="">Promo Code <span class="text-danger">( If Available )</span></label>
                                <input type="text" id="" class="form__input"  name="promo_code" placeholder="Enter Promo Code">
                            </div>
                            @endif

                            <div class="form-group mb-2 mt-4">
                                <button id="btn-submit" class="btn btn-success">Upgrade Now</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
     </div>

</section>
@endsection
@section('js')
<script>
      $(document).ready(function() {
        $('#amount').val({{$plan->amount}});
        $('#payment-method,#currency').on('change', function() {
          var amount = {{$plan->amount}};
          var currency = $('#currency').val();
          var selectedMethod = $('#payment-method').val();
          var pkrAmount = amount * 270;
       
          if (selectedMethod === 'deposit') {
            $('#depositBalance').show();
            $('#reffBalance').hide();
            $('#bank-details').hide();
            $('#usdt-wallet-details').hide();
            $('#amount').val(amount);
            $('#attachment').hide();
          } 
          else if (selectedMethod === 'bank-transfer' && currency == 'USD') {
            $('#depositBalance').hide();
            $('#reffBalance').hide();
            $('#bank-details').show();
            $('#usdt-wallet-details').hide();
            $('#amount').val(amount);
            $('#attachment').show();
          }
          else if (selectedMethod === 'bank-transfer' && currency == 'PKR') {
            $('#depositBalance').hide();
            $('#reffBalance').hide();
            $('#bank-details').show();
            $('#usdt-wallet-details').hide();
            $('#amount').val(pkrAmount);
            $('#attachment').show();
          }
          else if (selectedMethod === 'usdt-wallet') {
            $('#depositBalance').hide();
            $('#reffBalance').hide();
            $('#bank-details').hide();
            $('#usdt-wallet-details').show();
            $('#amount').val(amount);
            $('#attachment').show();
          }

          
          else if (selectedMethod === 'balance') {
            $('#depositBalance').hide();
            $('#reffBalance').show();
            $('#bank-details').hide();
            $('#usdt-wallet-details').hide();
            $('#amount').val(amount);
            $('#attachment').hide();
          }
        });
      });
    </script>

@endsection