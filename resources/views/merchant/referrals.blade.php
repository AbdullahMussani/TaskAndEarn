@extends('layouts.merchant')
@section('title','Referrals')
@section('content')
<div class="main-section">
    <div class="tf-container">

        <!-- End row -->
        <div class="card mt-20 bg-success">
            <div class="card-header pb-12 line-bt2"> 
                <h5 class="fw-7 card-title text-white">Referral link</h5>
            </div>
            <div class="card-body">
              
                <div class="input-group mb-3 mt-3">
                        <span class="input-group-text">   <i class="fa fa-user"></i></span>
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
        <table class="table text-white datatable">
        <thead>
            <tr>
            <th>#</th>
            <th>Username</th>
            <th>Email</th>
            <th>Phone Number</th>
            <th>Level</th>
            <th>Today task Earning</th>
            <th>Total Task Earning</th>
            <th>KYC Status</th>
            <th>Date</th> 
            </tr>
        </thead>
        <tbody>
            @foreach($referrals as $data)
            <tr>
                <td>{{$loop->iteration}}</td>
                <td>{{$data->username ?? 'n/a'}}</td>
                <td>{{$data->email ?? 'n/a'}}</td>
                <td>{{$data->kyc->phone_number ?? 'n/a'}}</td>
                <td>Level1</td>
                <td>{{number_format($data->clicks->where('vdt',Date('Y-m-d'))->sum('amount') ?? '0.00',4)}}</td>
                <td>{{ number_format($data->clicks->sum('amount') ?? '0.00',4);}}</td>
                @if(isset($data->kyc))
                <td>{{$data->kyc->status ?? ''}}</td>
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
</div>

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