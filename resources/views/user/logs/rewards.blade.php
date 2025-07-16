@extends('layouts.user')
@section('title','Rewards')
@section('content')
<div class="main-section">
    <div class="tf-container">
      <div class="section-title d-flex justify-content-between align-items-center mt-4">
      <a href="javascript:void(0);" class="icon back-btn"><i class="icon-back"></i></a>  
      <h3>Rewards</h3>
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
    
    <div class="card mt-16">
    <div class="card-body">
        <div class="table-responsive">
        <table class="table text-white datatable">
        <thead>
            <tr>
                <th>#</th>
                <th>Username</th>
                <th>Reward Amount</th>
                <th>Reward Type</th>
                <th>Date</th>
                <th>Action</th>
               
            </tr>
        </thead>
        <tbody>
            @foreach($reffRewards as $data)
            <tr>
                <td>{{$loop->iteration ?? ''}}</td>
                <td>{{$data->User->username ?? 'N/A'}}</td>
                <td>${{$data->amount}}</td>
                <td>{{$data->detail ?? ''}}</td>
                <td>{{$data->created_at ?? ''}}</td>
                @if($data->status == 'auto' && 
                !in_array($data->remarks, ['5 TASK SKIP', '3 TASK SKIP', 'BASIC CARD']))
                <td><span class="badge bg-primary">Auto Redeem</span></td>
                @elseif($data->status == 'redeem')
                <td><span class="badge bg-danger">Redeem</span></td>
                @elseif($data->status == 'auto' && 
                in_array($data->remarks, ['5 TASK SKIP', '3 TASK SKIP', 'BASIC CARD']))
                <td>
                <button class="btn btn-success redeem-btn"
                data-id="{{ $data->id }}"
                data-remarks="{{ $data->remarks }}">
                    Redeem Now
                </button>
                </td>
                @else
                  <td><span class="badge bg-warning">{{$data->status}}</span></td>
                @endif
            </tr>
            @endforeach
           
            </tbody>
        </table>
        </div>
    </div>
</div>

    </div>
</div>


    <!-- Modal -->
    <div class="modal fade" id="redeemModal">
        <div class="modal-dialog" role="document">
            <div class="modal-content p-3">
                <div class="modal-header justify-content-center">
                    <h4 class="modal-title fw-6">Redeem TP</h4>
                </div>
                <div class="modal-body" id="redeemModalBody">
                </div>
                <div class="d-flex justify-content-end gap-2 mt-3">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" id="confirmRedeemBtn" class="btn btn-primary">Confirm Redeem</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
<script>
$(document).ready(function() {
    let selectedId = null;
    $(document).on('click', '.redeem-btn', function() {
        selectedId = $(this).data('id');
        const remarks = $(this).data('remarks');
        let tpAmount = 0;
        let message = '';

        if (remarks === '3 TASK SKIP') {
            tpAmount = 30;
            message = 'You will receive <strong>30 TP</strong> for 3 TASK SKIP.';
        } 
        else if (remarks === '5 TASK SKIP') {
            tpAmount = 50;
            message = 'You will receive <strong>50 TP</strong> for 5 TASK SKIP.';
        }
        else if (remarks === 'BASIC CARD') {
            tpAmount = 13500;
            message = 'You will receive <strong>13500 TP</strong> for BASIC CARD.';
        } else {
            message = 'No redeemable TP for this item.';
        }

        $('#redeemModalBody').html(`<p>${message}</p>`);
        $('#confirmRedeemBtn').toggle(tpAmount > 0);
        $('#redeemModal').modal('show');
    });

    $('#confirmRedeemBtn').click(function() {
        $.ajax({
            url: "{{ route('user.redeem.tp') }}",
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                id: selectedId
            },
            success: function(response) {
                alert('TP Redeemed Successfully!');
                location.reload();
            },
            error: function() {
                alert('Something went wrong.');
            }
        });
    });
});
</script>

@endsection