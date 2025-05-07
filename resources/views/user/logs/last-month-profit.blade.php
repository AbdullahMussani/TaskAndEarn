@extends('layouts.user')
@section('title','Last Month Profit')
@section('content')
<div class="main-section">
    <div class="tf-container">
      <div class="section-title d-flex justify-content-between align-items-center mt-4">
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
    
    <div class="card mt-16">
    <div class="card-body">
        <div class="table-responsive">
        <table class="table text-white datatable">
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
            @foreach($lastProfit as $data)
            <tr>
                <td>{{$loop->iteration}}</td>
                <td>{{$data->User->username}}</td>
                <td>USD</td>
                <td>${{number_format($data->amount,2 ?? '')}}</td>
                <td>${{number_format($data->profit,3 ?? '')}}</td>
                <td>{{$data->percentage}}%</td>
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

@endsection