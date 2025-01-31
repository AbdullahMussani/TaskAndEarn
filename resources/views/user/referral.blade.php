@extends('front.front-layout')
@section('title','Referrals')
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
							<li class="breadcrumbs__item breadcrumbs__item--active">Referrals</li>
						</ul>
					</div>
					<!-- end breadcrumb -->

					<!-- section title -->
					<div class="col-12">
						<div class="section__title section__title--left section__title--page">
							<h1>Referrals <small class="text-danger">({{Auth::user()->username}})</small></h1>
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

        <div class="container mt-4">
            <div class="row">
                <div class="col-12 col-lg-4">
					<div class="features features--first">
						<h3 class="features__title">Level 1 referrals</h3>
						<p class="features__text">{{$lvl1 ?? '0'}}</p>
					</div>
				</div>
                <div class="col-12 col-lg-4">
					<div class="features features--yellow">
						<h3 class="features__title">Level 2 referrals</h3>
						<p class="features__text">{{$lvl2 ?? '0'}}</p>
					</div>
				</div>
                <div class="col-12 col-lg-4">
					<div class="features features--nephrite">
						<h3 class="features__title">Level 3 referrals</h3>
						<p class="features__text">{{$lvl3 ?? '0'}}</p>
					</div>
				</div>
            </div>

            <div class="card mt-4 accordion__card">
                <div class="card-body">
                <div class="mb-4 text-white">
                    <h5 class="card-label font-weight-bolder">Referral link</h5>
                    <div class="text-white  mb-8">
                    <h6 class="fw-bold">Refer 5 friends to Task & Earn and get rewarded with $1!</h6>
						<h6 class="fw-bold">Share the opportunity with your network and start earning today!</h6>
						<ul class="">
							<li class="d-flex align-items-center "><p class="fw-bold"><i class="fa fa-dot-circle-o" aria-hidden="true"></i> Referral reward of $1 for every 5 successful referrals.</p></li>
							<li class="d-flex align-items-center "><p class="fw-bold"><i class="fa fa-dot-circle-o" aria-hidden="true"></i> Referrals must sign up and complete tasks to qualify</p></li>
							<li class="d-flex align-items-center "><p class="fw-bold"><i class="fa fa-dot-circle-o" aria-hidden="true"></i> Reward will be credited to your account within 24 hours</p></li>
						</ul>
                    </div>
                        <div class="input-group mb-3 mt-3">
                            <span class="input-group-text">   <i class="icon-lg fa fa-user"></i></span>
                        <input type="text" class="form-control" readonly id="copy-to-clipboard-input" value="{{ route('register', ['ref' => auth()->user()->username]) }}" placeholder="" aria-describedby="basic-addon2">
                        <div class="input-group-append">
                            <button class="btn btn-sm btn-success copy-btn" type="button">Copy</button>
                        </div>
                    </div>
                  </div>
                </div>
            </div>


            <div class="card mt-4 "  >
                <div class="card-body">
                    <h4>My Referrals</h4>
                    <div class="table-responsive">
                    <table class="table datatable text-white ">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Username</th>
                                <th>Level</th>
                                <th>Today Earning</th>
                                <th>Total Earning</th>
                                <th>Date</th>    
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($referrals as $data)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$data->child->username ?? ''}}</td>
                                <td>{{$data->level ?? ''}}</td>
                                <td>{{ $data->child->clicks->where('vdt',Date('Y-m-d'))->sum('amount') ?? '0.00' }}</td>
                                <td>{{ $data->child->clicks->sum('amount') ?? '0.00' }}</td>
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
@endsection
@section('js')
<script>
   $( '.copy-btn' ).click( function()
 {
     var clipboardText = "";
     clipboardText = $( '#copy-to-clipboard-input' ).val(); 
     copyToClipboard( clipboardText );
     toastr.success('Copied to Clipboard!');
     
 });

 function copyToClipboard(text) {

var textArea = document.createElement( "textarea" );
textArea.value = text;
document.body.appendChild( textArea );

textArea.select();

try {
   var successful = document.execCommand( 'copy' );
   var msg = successful ? 'successful' : 'unsuccessful';
   console.log('Copying text command was ' + msg);
} catch (err) {
   console.log('Oops, unable to copy');
}

document.body.removeChild( textArea );
}
</script>
@endsection