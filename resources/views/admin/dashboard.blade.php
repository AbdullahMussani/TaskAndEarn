@extends('layouts.admin')
@section('title','Dashboard')
@section('content')

<div class="content">
<div class="mb-8">
    <h2 class="mb-2">Dashboard </h2>
</div>
 <a class="btn btn-primary btn-sm" href="{{route('admin.download.backup')}}">Download Backup</a>
    <div class="row">
        <div class="col-md-3 mt-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Users</h5>
                    <h6 class="card-subtitle mb-2 text-muted" id="total-users"></h6>
                </div>
            </div>
        </div>
        <div class="col-md-3 mt-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Deposits</h5>
                    <h6 class="card-subtitle mb-2 text-muted" id="total-deposit"></h6>
                </div>
            </div>
        </div>

        <div class="col-md-3 mt-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Investments</h5>
                    <h6 class="card-subtitle mb-2 text-muted" id="totalInvest"></h6>
                </div>
            </div>
        </div>

        <div class="col-md-3 mt-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Withdraw</h5>
                    <h6 class="card-subtitle mb-2 text-muted" id="total-withdraw"></h6>
                </div>
            </div>
        </div>
        <div class="col-md-3 mt-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Active Tasks</h5>
                    <h6 class="card-subtitle mb-2 text-muted" id="total-tasks"></h6>
                </div>
            </div>
        </div>
        <div class="col-md-3 mt-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Active Task Worth</h5>
                    <h6 class="card-subtitle mb-2 text-muted" id="task-amount"></h6>
                </div>
            </div>
        </div>
        <div class="col-md-3 mt-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Task Earning</h5>
                    <h6 class="card-subtitle mb-2 text-muted" id="task-earning"></h6>
                </div>
            </div>
        </div>
        <div class="col-md-3 mt-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Referral Earning</h5>
                    <h6 class="card-subtitle mb-2 text-muted" id="reff-earning"></h6>
                </div>
            </div>
        </div>
        <div class="col-md-3 mt-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Card Purchase</h5>
                    <h6 class="card-subtitle mb-2 text-muted" id="card-purchase"></h6>
                </div>
            </div>
        </div>

       
      </div>

  </div>

@endsection

@section('js')

<script>
    $(document).ready(function() {
        $.ajax({
            type: 'GET',
            url: "{{ route('admin.dashboard.data') }}",
            success: function(data) {
                $('#total-deposit').text(parseFloat(data.totalDeposit).toFixed(2));
                $('#total-withdraw').text(parseFloat(data.totalWithdraw).toFixed(3));
                $('#total-tasks').text(parseFloat(data.totalTasks).toFixed(2));
                $('#total-users').text(data.totalUsers);
                $('#totalInvest').text(parseFloat(data.totalInvest).toFixed(2));
                $('#task-earning').text(parseFloat(data.totalTaskEarning).toFixed(4));
                $('#task-amount').text(parseFloat(data.totalAmt).toFixed(4));
                $('#card-purchase').text(parseFloat(data.cardPurchase).toFixed(2));
                $('#reff-earning').text(parseFloat(data.totalReffEarning).toFixed(3));
            }
        });
    });
</script>
@endsection