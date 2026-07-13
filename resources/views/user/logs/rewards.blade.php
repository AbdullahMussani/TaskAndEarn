@extends('layouts.user')
@section('title', 'Rewards')

@section('content')
    <div class="col-lg-10 col-md-9 px-4 py-4">

        <!-- Page Header -->
        <div class="d-flex align-items-center justify-content-between mb-4">
            <a href="javascript:history.back();" class="icon back-btn mb-2 mb-md-0">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h2 class="te-page-title mb-0">Rewards</h2>
        </div>



        <!-- Error Messages -->
        @if (count($errors) > 0)
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Table -->
        <div class="te-table-wrap">
            <div class="table-responsive">
                <table class="table te-table align-middle mb-0">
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
                        @foreach ($reffRewards ->sortByDesc('created_at') as $data)
                            <tr>
                                <td>{{ $loop->iteration ?? '' }}</td>
                                <td>{{ $data->User->username ?? 'N/A' }}</td>
                                <td>${{ $data->amount }}</td>
                                <td>{{ $data->detail ?? '' }}</td>
                                <td>{{ $data->created_at ?? '' }}</td>
                                <td>
                                    @if ($data->status == 'auto' && !in_array($data->remarks, ['5 TASK SKIP', '3 TASK SKIP', 'BASIC CARD']))
                                        <span class="badge bg-primary">Auto Redeem</span>
                                    @elseif($data->status == 'redeem')
                                        <span class="badge bg-danger">Redeem</span>
                                    @elseif($data->status == 'auto' && in_array($data->remarks, ['5 TASK SKIP', '3 TASK SKIP', 'BASIC CARD']))
                                        <button class="btn btn-success redeem-btn" data-id="{{ $data->id }}"
                                            data-remarks="{{ $data->remarks }}">
                                            Redeem Now
                                        </button>
                                    @else
                                        <span class="badge bg-warning">{{ $data->status }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Modal -->
    <div class="modal fade" id="redeemModal" tabindex="-1">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-dark text-white p-3">
                <div class="modal-header justify-content-center border-0">
                    <h4 class="modal-title fw-bold text-warning">Redeem TP</h4>
                </div>
                <div class="modal-body" id="redeemModalBody"></div>
                <div class="d-flex justify-content-end gap-2 mt-3">
                    <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Close</button>
                    <button type="button" id="confirmRedeemBtn" class="btn btn-warning text-dark fw-bold">Confirm
                        Redeem</button>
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
                } else if (remarks === '5 TASK SKIP') {
                    tpAmount = 50;
                    message = 'You will receive <strong>50 TP</strong> for 5 TASK SKIP.';
                } else if (remarks === 'BASIC CARD') {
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
