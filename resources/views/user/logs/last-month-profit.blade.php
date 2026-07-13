@extends('layouts.user')
@section('title', 'Last Month Profit')
@section('content')
    <div class="col-lg-10 col-md-9 px-4 py-4">
        <div class="tf-container">
            {{-- Page Header --}}
            <div class="section-title d-flex justify-content-between align-items-center mt-16">
                <a href="javascript:void(0);" class="icon back-btn"><i class="icon-back"></i></a>
                <h3>Profit</h3>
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

            <div class="te-panel">
                <div class="te-table-wrap">
                    <div class="table-responsive">
                        <table class="table te-table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Username</th>
                                    <th>Currency</th>
                                    <th>Invest Amount</th>
                                    <th>Profit</th>
                                    <th>Percentage</th>
                                    <th>Date</th>

                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($lastProfit ->sortByDesc('created_at') as  $data  )
                                    <tr>
                                        <td>{{ $loop->iteration }} </td>
                                        <td>{{ $data->User->username }}</td>
                                        <td>USD</td>
                                        <td>${{ number_format($data->amount, 2 ?? '') }}</td>
                                        <td>${{ number_format($data->profit, 3 ?? '') }}</td>
                                        <td>{{ $data->percentage }}%</td>
                                        <td>{{ $data->created_at }}</td>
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

@endsection
