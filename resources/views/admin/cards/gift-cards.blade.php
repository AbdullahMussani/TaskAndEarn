@extends('layouts.admin')
@section('title', 'Manage Gift Cards')
@section('content')

    <style>
        /* Update the button group for alignment */
        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            margin-bottom: 20px;
            flex-wrap: wrap;
            /* Allows buttons to wrap on smaller screens */
        }

        .btn-group .btn {
            flex: 1 1 auto;
            display: inline-block;
            white-space: nowrap;
        }

        /* Custom button color class */
        .btn-custom {
            background-color: #111 !important;
            color: #fff !important;
            border: 1px solid #333 !important;
            padding: 6px 15px !important;
            font-weight: 600;
            border-radius: 5px;
            transition: background-color 0.25s ease;
        }

        .btn-custom:hover {
            background-color: #555 !important;
            border-color: #555 !important;
        }

        /* .btn-custom:active {
                background-color: #444 !important;
                border-color: #444 !important;
            } */
    </style>

    <div class="content">

        <div class="mb-9">
            <div class="row g-3 mb-4 mt-2">
                <div class="col-auto">
                    <h2 class="mb-0">Gift Cards</h2>
                </div>
            </div>
            <button data-bs-toggle="modal" data-bs-target="#addBalance" type="button" class="btn btn-custom"><i
                    class="fa fa-plus"></i> Add Gift Card</button>

            <div class="te-panel mt-2">
                <div class="">
                    <div class="table-responsive">
                        <table id="pendingWithdrawTable" class="table te-table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>trx</th>
                                    <th>Username</th>
                                    <th>Card</th>
                                    <th>Amount</th>
                                    <th>Payment Method</th>
                                    <th>Status</th>
                                    <th>Date</th>

                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cards->sortByDesc('created_at') as $data)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $data->trx }}</td>
                                        <td>{{ $data->user->username ?? '' }}</td>
                                        <td>{{ ucfirst($data->plan->title ?? '') }} Card</td>
                                        <td>{{ number_format($data->amount, 3) }}</td>
                                        <td>{{ $data->payment_method ?? '' }}</td>


                                        @if ($data->status == 'pending')
                                            <td><span class="badge bg-primary">Pending</span></td>
                                        @elseif($data->status == 'cancel')
                                            <td><span class="badge bg-danger">Cancel</span></td>
                                        @elseif($data->status == 'approved')
                                            <td><span class="badge bg-success">Approved</span></td>
                                        @else
                                            <td><span class="badge bg-warning">{{ $data->status }}</span></td>
                                        @endif



                                        <td>{{ $data->created_at }}</td>

                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>



        <!-- add Balance Model -->
        <div class="modal fade" id="addBalance" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">add Gift Card</h5><button class="btn btn-close p-1"
                            type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('admin.gift.card.store') }}" method="post">
                            @csrf

                            <div class="form-group">
                                <label class="font-weight-bold mt-2">@lang('Username')</label>
                                <input type="text" name="username" id="username" class="form-control" placeholder=""
                                    required>
                            </div>

                            <div class="form-group mt-2">
                                <label for="">Select Card</label>
                                <select name="card" id="" class="form-select">
                                    <option hidden>Select...</option>
                                    @foreach ($plans as $data)
                                        <option value="{{ $data->id ?? '' }}">{{ $data->title ?? '' }} -
                                            {{ $data->amount ?? '' }}</option>
                                    @endforeach
                                </select>
                            </div>

                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-outline-primary" type="submit">Submit</button>
                        <button class="btn btn-outline-warning" type="button" data-bs-dismiss="modal">Cancel</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>



@endsection
@section('js')
    <script>
        $(document).ready(function() {

            $('#pendingWithdrawTable').DataTable({
                "pageLength": 10,
                "lengthMenu": [10, 25, 50, 100],
                "ordering": true,
                // Latest gift cards first (Date column)
                "order": [
                    [7, "desc"]
                ],
                "dom": "<'row mb-3'<'col-sm-6'l><'col-sm-6 d-flex justify-content-end'f>>" +
                    "t" +
                    "<'row mt-3'<'col-sm-6'i><'col-sm-6 d-flex justify-content-end'p>>",

                "initComplete": function() {
                    $('.dataTables_wrapper').addClass('datatable-dark');
                }
            });

        });
    </script>

@endsection
