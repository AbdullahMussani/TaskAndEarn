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
							<h2 class="fw-bold">Upgrade to {{$plan->title}} Card</h2>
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
                        
                        <form action="{{route('user.purchase.plan',$plan->id)}}" method="post" id="formRegister">
                            @csrf
                            <div class="form-group mb-2">
                                <label class="form-label text-white" for="">Payment Method</label>
                                 <select name="payment_method" class="form__select text-danger" id="payment-method" required>
                                 <option selected="" disabled="" value="">Choose...</option>
                                 <option value="deposit">Deposit Balance</option>
                                 <option value="balance">Earning Balance</option>
                                 </select>
                            </div>
                            <div id="depositBalance" style="display:none;">
                            <p class="text-danger"> <strong >Available Balance:</strong>  {{Auth::user()->total_deposits ?? '0'}}</p>
                            </div>
                                
                            <div id="reffBalance" style="display:none;">
                                <p class="text-danger"> <strong >Available Balance:</strong> {{Auth::user()->balance ?? '0'}}</p>
                            </div>

                            <div class="form-group mb-2">
                                <label class="form-label text-white" for="">Payout amount:</label>
                                <input type="text" id="amount" class="form__input" readonly value="{{number_format($plan->amount,4)}}">
                            </div>
                            @if($plan->title == 'gold' || $plan->title == 'platinum' || $plan->title == 'diamond')
                            <div class="form-group mb-2">
                                <label class="form-label text-white" for="">Promo Code <span class="text-danger">( If Available )</span></label>
                                <input type="text" id="" class="form__input"  name="promo_code" placeholder="Enter Promo Code">
                            </div>
                            @endif

                            <div class="form-group mb-2">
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
        $('#payment-method').on('change', function() {
          var selectedMethod = $(this).val();
          if (selectedMethod === 'deposit') {
            $('#depositBalance').show();
            $('#reffBalance').hide();
          } else if (selectedMethod === 'balance') {
            $('#depositBalance').hide();
            $('#reffBalance').show();
          }
        });
      });
    </script>

@endsection