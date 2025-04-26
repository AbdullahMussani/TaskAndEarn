@extends('layouts.user')
@section('title','Referrals')
@section('content')
<div class="main-section">
    <div class="tf-container">
        <div class="row">
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Level1 Referrals</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id="total-users">{{$lvl1 ?? '0'}} </h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Level2 Referrals</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id="total-users">{{$lvl2 ?? '0'}} </h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Level3 Referrals</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id="total-users">{{$lvl3 ?? '0'}}</h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Level1 Investment</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id="total-users">{{number_format($lvl1Invest,2)}}</h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Level2 Investment</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id="total-users">{{number_format($lvl2Invest,2)}}</h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Level3 Investment</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id="total-users">{{number_format($lvl3Invest,2)}}</h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Referral Earning</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id="total-users">{{number_format($reffEarning ?? '0',2)}}</h6>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Reward on 5 Reff</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id="">Users: {{$fiveReffReward ?? '0'}} <span class="text-success">Earning</span> ${{floor($fiveReffReward  / 5)}}</h6>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Reward on 10 Reff</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id="">Users: {{$tenReffReward ?? '0'}} <span class="text-success"> Earning</span> ${{  floor($tenReffReward  / 10)}}</h6>
                    </div>
                </div>
            </div>
        </div>
        <!-- End row -->
        <div class="card mt-20 bg-success">
            <div class="card-header pb-12 line-bt2"> 
                <h5 class="fw-7 card-title text-white">Referral link</h5>
            </div>
            <div class="card-body">
                <p class="fw-5 mt-12 text-white">Refer 10 friends to Task & Earn and get rewarded with $1!
                Share the opportunity with your network and start earning today!</p>
                <ul class=" text-white">
                    <li class="d-flex align-items-center "><p class="fw-bold"><i class="fa fa-dot-circle-o" aria-hidden="true"></i> Referral reward of $1 for every 10 successful referrals.</p></li>
                    <li class="d-flex align-items-center "><p class="fw-bold"><i class="fa fa-dot-circle-o" aria-hidden="true"></i> Referrals must sign up and complete tasks to qualify</p></li>
                    <li class="d-flex align-items-center "><p class="fw-bold"><i class="fa fa-dot-circle-o" aria-hidden="true"></i> Reward will be credited to your account within 24 hours</p></li>
                </ul>
                <div class="input-group mb-3 mt-3">
                        <span class="input-group-text">   <i class="icon-lg fa fa-user"></i></span>
                        <input type="text" class="form-control" readonly id="copy-to-clipboard-input" value="{{ route('register', ['ref' => auth()->user()->username]) }}" placeholder="" >
                        <div class="input-group-append">
                            <button class="btn btn-lg btn-success copy-btn" type="button">Copy</button>
                        </div>
                    </div>
            </div>
        </div>
        <!-- end card -->
         <div class="card mt-16">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover referrals" id="">
                        <thead>
                            <th>#</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Phone Number</th>
                            <th>Level</th>
                            <th>Current Card</th>
                            <th>Today task Earning</th>
                            <th>KYC Status</th>
                            <th>Total Investment</th>
                            <th>Total Cards</th>
                            <th>Total Cards Amount</th>
                            <th>Date</th> 
                        </thead>
                    </table>   
                </div>
            </div>
         </div>
    </div>
</div>

@endsection
@section('js')

<script>
$(document).ready(function () {
    getAjaxDataTable();

    function getAjaxDataTable() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('.referrals').DataTable({
            processing: true,
            serverSide: true,
            autoWidth: false,
            pageLength: 10,
            scrollX: false,
            order: [[ 0, "desc" ]],
            destroy: true, // In case of re-initializing

            ajax: "{{ route('user.referrals.ajax') }}",

            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'username', name: 'u.username', orderable: true, searchable: true },
                { data: 'email', name: 'u.email', orderable: true, searchable: true },
                { data: 'phoneno', name: 'phoneno', orderable: false, searchable: false },
                { data: 'level', name: 'referrals.level', defaultContent: 'n/a', searchable: true },
                { data: 'userplan', name: 'userplan' },
                { data: 'todayEarning', name: 'todayEarning', searchable: false },
                { data: 'userkyc', name: 'userkyc', defaultContent: 'n/a' },
                { data: 'totalInvestment', name: 'totalInvestment', defaultContent: 'n/a' },
                { data: 'totalCardsBought', name: 'totalCardsBought', defaultContent: 'n/a' },
                { data: 'totalCardAmount', name: 'totalCardAmount', defaultContent: 'n/a' },
                {
                    data: 'created_at',
                    name: 'referrals.created_at',
                    title: "Created At",
                    orderable: true,
                    searchable: true,
                    render: function (data, type, row) {
                        var created_date = new Date(row.created_at);
                        return created_date.toISOString().slice(0, 10);
                    }
                }
            ]
        });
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