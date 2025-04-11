@extends('layouts.merchant')
@section('title','Dashboard')
@section('css')

@endsection
@section('content')
<div class="main-section">
    <div class="tf-container">
       <div class="row">
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Current Package</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id=""><span id="">{{Auth::user()->merchant->merchantPlan->title ?? 'N/A'}}</span></h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Monthly Target</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id=""><span id="">{{Auth::user()->merchant->merchantPlan->reff_target ?? 'N/A'}} Referrals</span></h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Card Target</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id=""><span id="">{{Auth::user()->merchant->merchantPlan->card_target ?? '0'}}</span></h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Basic Salary</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id=""><span id="">{{number_format(Auth::user()->merchant->merchantPlan->basic_salary ?? '0',2)}}</span></h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Incentive</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id=""><span id="">{{number_format(Auth::user()->merchant->merchantPlan->incentive ?? '0',2)}}</span></h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Total Salary</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id=""><span id="">{{number_format(Auth::user()->merchant->merchantPlan->total_salary ?? '0',2)}}</span></h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Remaining Reff</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id=""><span id="">{{$remReffTarget ?? '0'}} Referrals</span></h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Verified Referrals</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id=""><span id="">{{$verifiedUsers ?? '0'}}</span></h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Remaining Cards</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id=""><span id="">{{$remainingCards ?? '0'}}</span></h6>
                    </div>
                </div>
            </div>

        </div>
        <div class="input-group mb-3 mt-3">
    <span class="input-group-text" id="basic-addon1">
        <i class="fa fa-user"></i>
    </span>
    <input type="text" class="form-control" readonly id="copy-to-clipboard-input" value="{{ route('register', ['ref' => auth()->user()->merchant->uid]) }}" placeholder="Referral Link">
    <div class="input-group-append">
        <button class="btn btn-lg btn-success copy-btn" type="button" id="copy-btn">Copy</button>
    </div>
</div>

<div class="row">
    <!-- col-1 -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
            <h5>Referrals Progress</h5>
            <div style="display: flex; gap: 30px; flex-wrap: wrap; justify-content: center;">
                <div>
                    <canvas id="referralProgress" width="150" height="150"></canvas>
                    <p style="text-align: center;">Referrals: {{ $progress['referrals']['current'] }} / {{ $progress['referrals']['target'] }}</p>
                </div>
            </div>
            </div>
        </div>

    </div>
    <!-- col2 -->
     <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5>Card Progress</h5>
            <div style="display: flex; gap: 30px; flex-wrap: wrap; justify-content: center;">
                <div>
                    <canvas id="cardProgress" width="150" height="150"></canvas>
                    <p style="text-align: center;">{{ $progress['cards']['type'] }}: {{ $progress['cards']['current'] }} / {{ $progress['cards']['target'] }}</p>
                </div>
                </div>

            </div>
        </div>

     </div>
</div>

    </div>
</div>

@endsection
@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const referralProgress = new Chart(document.getElementById('referralProgress'), {
        type: 'doughnut',
        data: {
            datasets: [{
                data: [{{ $progress['referrals']['percent'] }}, {{ 100 - $progress['referrals']['percent'] }}],
                backgroundColor: ['#4caf50', '#e0e0e0'],
                borderWidth: 0
            }]
        },
        options: {
            cutout: '70%',
            plugins: {
                tooltip: { enabled: false },
                legend: { display: false },
                beforeDraw: function(chart) {
                    // Optional: custom center text
                }
            }
        }
    });

    const cardProgress = new Chart(document.getElementById('cardProgress'), {
        type: 'doughnut',
        data: {
            datasets: [{
                data: [{{ $progress['cards']['percent'] }}, {{ 100 - $progress['cards']['percent'] }}],
                backgroundColor: ['#2196f3', '#e0e0e0'],
                borderWidth: 0
            }]
        },
        options: {
            cutout: '70%',
            plugins: {
                tooltip: { enabled: false },
                legend: { display: false }
            }
        }
    });
</script>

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