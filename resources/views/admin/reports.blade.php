@extends('layouts.admin')
@section('title','Reports')
@section('heading','Reports')
@section('content')
<div class="content">
<nav class="mb-3" aria-label="breadcrumb">
<ol class="breadcrumb mb-0">
<li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
<li class="breadcrumb-item active">Reports</li>
</ol>
</nav>

<div class="row gx-6 gy-3 mb-4 align-items-center">
    <div class="col-auto">
    <h3 class="mb-0"> @yield('heading') </h3>
    </div>
</div>
<div class="row">
    <div class="col-6">
        <div class="card">
            <div class="card-body">
                User Report 
                <form action="{{route('admin.user.report.download')}}" method="POST">
                    @csrf
                        <div class="form-group">
                            <label for="">Username <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="username" required>
                        </div>
                        
                    <div class="form-group mt-4">
                    <button class="btn btn-sm btn-danger mb-2" type="submit" ><i class="fa-solid fa-file-csv"></i> Download CSV</button> 
                    </div> 
                    </form>
            </div>
        </div>
    </div>
    <div class="col-6">
        <div class="card">
            <div class="card-body">
                Website Report 
                <form action="{{route('admin.website.report.download')}}" method="POST">
                    @csrf
                    <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">From</label>
                                    <input type="date" class="form-control" name="from" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">To</label>
                                    <input type="date" class="form-control" name="to" required>
                                </div>
                            </div>
                        </div>
                 
                    <div class="form-group mt-4">
                    <button class="btn btn-sm btn-danger mb-2" type="submit" ><i class="fa-solid fa-file-csv"></i> Download CSV</button> 
                    </div> 
                    </form>
            </div>
        </div>
    </div>
    <!-- col -->
    <div class="col-6 mt-4">
        <div class="card">
            <div class="card-body">
                Investment Report 
                <form action="{{route('admin.investment.download')}}" method="POST">
                    @csrf
                        <div class="form-group">
                            <label for="">Username <span class="text-danger">(optional)</span></label>
                            <input type="text" class="form-control" name="username">
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">From</label>
                                    <input type="date" class="form-control" name="from" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">To</label>
                                    <input type="date" class="form-control" name="to" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="">Status</label>
                            <select name="status" id="" required class="form-select">
                                <option value="pending">Pending</option>
                                <option value="approved">Approved</option>
                                <option value="cancel">Rejected</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="">Type</label>
                            <select name="invest_type" id="" required class="form-select">
                                <option value="real">Real</option>
                                <option value="gift">Gift</option>
                            </select>
                        </div>
                 
                    <div class="form-group mt-4">
                    <button class="btn btn-sm btn-danger mb-2" type="submit" ><i class="fa-solid fa-file-csv"></i> Download CSV</button> 
                    </div> 
                    </form>
            </div>
        </div>
    </div>
    <!-- col-2 -->
    <div class="col-6 mt-4">
        <div class="card">
            <div class="card-body">
                Withdrawal Report 
                <form action="{{route('admin.withdrawal.download')}}" method="POST">
                    @csrf
                        <div class="form-group">
                            <label for="">Username <span class="text-danger">(optional)</span></label>
                            <input type="text" class="form-control" name="username">
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">From <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" name="from" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">To <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" name="to" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="">Status <span class="text-danger">*</span></label>
                            <select name="status" id="" required class="form-select">
                                <option value="pending">Pending</option>
                                <option value="approved">Approved</option>
                                <option value="cancel">Rejected</option>
                                <option value="proccess">Verified</option>
                                <option value="paid">Paid</option>
                            </select>
                        </div>
                 
                    <div class="form-group mt-4">
                    <button class="btn btn-sm btn-danger mb-2" type="submit" ><i class="fa-solid fa-file-csv"></i> Download CSV</button> 
                    </div> 
                    </form>
            </div>
        </div>
    </div>
    <!-- col-3 -->
    <div class="col-6 mt-4">
        <div class="card">
            <div class="card-body">
                Card Deposits Report 
                <form action="{{route('admin.deposits.download')}}" method="POST">
                    @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">From</label>
                                    <input type="date" class="form-control" name="from" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">To</label>
                                    <input type="date" class="form-control" name="to" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="">Status</label>
                            <select name="status" id="" required class="form-select">
                                <option value="pending">Pending</option>
                                <option value="approved">Approved</option>
                                <option value="cancel">Rejected</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="">Type</label>
                            <select name="deposit_type" id="" required class="form-select">
                                <option value="real">Real</option>
                                <option value="gift">Gift</option>
                            </select>
                        </div>
                 
                    <div class="form-group mt-4">
                    <button class="btn btn-sm btn-danger mb-2" type="submit" ><i class="fa-solid fa-file-csv"></i> Download CSV</button> 
                    </div> 
                    </form>
            </div>
        </div>
    </div>
    <!-- col-4 -->
</div>


</div>
@endsection

