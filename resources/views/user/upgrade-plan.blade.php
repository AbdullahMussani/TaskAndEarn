@extends('layouts.user')
@section('title','Upgrade Card')
@section('content')

<div class="main-section">
    <div class="tf-container">
 
      <div class="section-title d-flex justify-content-between align-items-center mt-16">
      <a href="javascript:void(0);" class="icon back-btn"><i class="icon-back"></i></a>  
      <h3>Upgrade to {{$plan->title}} Card</h3>
      </div>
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
                            <fieldset class="mt-20 input-fill">
                                <label class="form-label" for="">Payment Method</label>
                                 <select name="payment_method" class="form-select " id="payment-method" required>
                                 <option selected="" disabled="" value="">Choose...</option>
                                 <option value="deposit">Deposit Balance</option>
                                 <option value="balance">Earning Balance</option>
                                 </select>
                            </fieldset>
                            <div id="depositBalance" class="mt-4" style="display:none;">
                            <p class="text-danger"> <strong >Available Balance:</strong>  {{Auth::user()->total_deposits ?? '0'}}</p>
                            </div>
                                
                            <div id="reffBalance" class="mt-4" style="display:none;">
                                <p class="text-danger"> <strong >Available Balance:</strong> {{Auth::user()->balance ?? '0'}}</p>
                            </div>

                            <fieldset class="mt-20 input-fill">
                                <label class="form-label " for="">Payout amount:</label>
                                <input type="text" id="amount" class="form-control" readonly value="{{number_format($plan->amount,2)}}">
                            </fieldset>
                            @if($plan->title == 'gold' || $plan->title == 'platinum' || $plan->title == 'diamond')
                            <fieldset class="mt-20 input-fill">
                                <label class="form-label" for="">Promo Code <span class="text-danger">( If Available )</span></label>
                                <input type="text" id="" class="form__input"  name="promo_code" placeholder="Enter Promo Code">
                            </fieldset>
                            @endif

                            <div class="form-group mb-2 mt-16">
                                <button id="btn-submit" class="btn btn-success">Upgrade Now</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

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