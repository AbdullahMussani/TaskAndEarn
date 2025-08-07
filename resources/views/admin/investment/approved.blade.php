@extends('layouts.admin')
@section('title','Approved Investments')
@section('content')
<div class="content">
<nav class="mb-3" aria-label="breadcrumb">
    <ol class="breadcrumb mb-0">
    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
    <li class="breadcrumb-item active">Approved Investments</li>
    </ol>
</nav>
<div class="mb-9">
<div class="row g-3 mb-4">
<div class="col-auto">
    <h2 class="mb-0">Approved Investments</h2>
</div>
</div>
<div class="btn-group">
    <a href="{{route('admin.pending.investments')}}" class="btn btn-primary">Pending</a>
    <a href="{{route('admin.approved.investments')}}" class="btn btn-success">Approved</a>
    <a href="{{route('admin.rejected.investments')}}" class="btn btn-danger">Rejected</a>
</div>

<div class="card mt-2">
    <div class="card-body">
        <div class="table-responsive">
            
        <table class="table datatable">
        <thead>
            <tr>
                <th>#</th>
                <th>Trx</th>
                <th>Username</th>
                <th>Plan</th>
                <th>Amount</th>
                <th>Currency</th>
                <th>Rate</th>
                <th>Payment Method</th>
                <th>Transaction Id</th>
                <th>Status</th>
                <th>Attachment</th>
                <th>Type</th>
                <th>Date</th>
                <th>Action</th>
              
            </tr>
        </thead>
        <tbody>
            @foreach($deposits as $data)
            <tr>
                 <td>{{$data->id}}</td>
                <td>{{$data->trx}}</td>
                <td>{{$data->user->username ?? 'N/A'}}</td>
                <td>{{$data->investPlan->name ?? ''}}</td>
                <td>{{number_format($data->amount ?? '',3)}}</td>
                <td>{{$data->currency ?? ''}}</td>
                <td>{{$data->rate ?? ''}}</td>
                <td>{{$data->payment_method ?? ''}}</td>
                <td>{{$data->trans_id ?? ''}}</td>
               
                @if($data->status == 'pending')
                <td><span class="badge bg-primary">Pending</span></td>
                @elseif($data->status == 'cancel')
                <td><span class="badge bg-danger">Cancel</span></td>
                @elseif($data->status == 'approved')
                <td><span class="badge bg-success">Approved</span></td>
                @else
                  <td><span class="badge bg-warning">{{$data->status}}</span></td>
                @endif
              
                @if(isset($data->attachment))
                <td>
                   <button class="btn btn-sm btn-primary view-image" data-bs-toggle="modal" data-bs-target="#imageModal" data-image="https://taskandearn.sfo3.digitaloceanspaces.com/{{$data->attachment ?? ''}}" style="cursor: pointer; font-size: 20px;"><i class="fa fa-eye " ></i></button>
                </td>
                @else 
                <td>N/A</td>
                @endif
                <td><span class="badge bg-primary">{{$data->invest_type ?? ''}}</span></td>
                <td>{{$data->created_at}}</td>
                <td>
                <div class="btn-group me-1">
                    <button class="btn dropdown-toggle mb-1 btn-primary" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action</button>
                    <div class="dropdown-menu">
                        @if($data->invest_type == 'real' )
                        <a class="dropdown-item" onclick="confirmation(event)" href="{{route('admin.invest.gift',$data->id)}}">Make Gift Investment</a>
                        @else
                        <a class="dropdown-item" onclick="confirmation(event)" href="{{route('admin.invest.real',$data->id)}}">Make Real Investment</a>
                        @endif
                        @can('admin_revert_investment')
                        <a class="dropdown-item" onclick="confirmation(event)" href="{{route('admin.invest.revert',$data->id)}}">Revert Investment</a>
                        @endcan
                    </div>
                    <a class="btn btn-danger btn-sm addProfit" data-id="{{$data->id}}" data-username="{{$data->user->username}}"  data-amount="{{number_format($data->amount,2)}}"   data-action="{{route('admin.add.profit')}}" > Add Profit</a>

                    </div>
                </td>
            </tr>
             @endforeach
           
            </tbody>
        </table>
        </div>
    </div>
</div>
</div>



<!-- Rejected Model -->
<div class="modal fade" id="rejectedModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add Profit</h5><button class="btn btn-close p-1" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <form action="" method="post">
       @csrf
        <input type="hidden" name="id" id="depositId">
        <div class="form-group">
            <label class="font-weight-bold mt-2">@lang('Percentage')</label>
            <input type="text" name="percentage" id="" class="form-control" placeholder=""  required>
        </div>
        <div class="row mt-2">
           <div class="col-md-6">
                <div class="form-group">
                    <label for="">From</label>
                    <input type="date" name="from" class="form-control" required>
                </div>
           </div>
           <div class="col-md-6">
                <div class="form-group">
                    <label for="">To</label>
                    <input type="date" name="to" class="form-control" required>
                </div>
           </div>
        </div>
      
      </div>
      <div class="modal-footer">
      <button class="btn btn-outline-primary" type="submit" >Submit</button>  
      <button class="btn btn-outline-warning" type="button" data-bs-dismiss="modal">Cancel</button></div>
      </form>
    </div>
  </div>
</div>

<!-- CSV Download Model -->
<div class="modal fade" id="downloadCsv" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Download CSV</h5><button class="btn btn-close p-1" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <form action="{{route('admin.withdrawal.download')}}" method="POST">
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
                <option value="paid">Paid</option>
            </select>
        </div>
      </div>
      <div class="modal-footer">
      <button class="btn btn-outline-primary" type="submit" >Submit</button>  
      <button class="btn btn-outline-warning" type="button" data-bs-dismiss="modal">Cancel</button></div>
      </form>
    </div>
  </div>
</div>



<!-- image Model -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">Attachmant Preview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" class="img-fluid" alt="Preview">
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
<script>
$(document).ready(function(){
    $(document).on("click", ".view-image", function(e){
        e.preventDefault();
        var imageUrl = $(this).data("image");
        $("#modalImage").attr("src", imageUrl);
        $("#imageModal").modal("show");
    });
});

</script>
<script>
    "use strict";
    $('.addProfit').on('click', function () {
            var modal = $('#rejectedModal');
            modal.find('form').attr('action', $(this).data('action'));
            $('#depositId').val($(this).data('id'));
            modal.find('.withdraw-amount').text($(this).data('amount'));
            modal.find('.deposit-user').text($(this).data('username'));
            modal.modal('show');
        });
</script>


@endsection