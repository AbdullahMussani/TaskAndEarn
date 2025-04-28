@extends('layouts.user')
@section('title','Team Bonus')
@section('content')
<div class="main-section">
    <div class="tf-container">
      <div class="section-title d-flex justify-content-between align-items-center mt-4">
      <a href="javascript:void(0);" class="icon back-btn"><i class="icon-back"></i></a>  
      <h3>Team Bonus</h3>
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
                <th>From</th>
                <th>Currency</th>
                <th>Profit</th>
                <th>Percentage</th>
                <th>Date</th>
               
            </tr>
        </thead>
        <tbody>
            @foreach($teamBonus as $data)
            <tr>
                <td>{{$loop->iteration}}</td>
                <td>{{$data->User->username ?? ''}}</td>
                <td>{{$data->From->username ?? ''}}</td>
                <td>USD</td>
                <td>${{number_format($data->amount,3 ?? '')}}</td>
                <td>{{$data->percentage ?? ''}}%</td>
                <td>{{$data->created_at ?? ''}}</td>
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