@extends('layouts.admin')
@section('title','Rejected Investments')
@section('content')
<div class="content">
<nav class="mb-3" aria-label="breadcrumb">
    <ol class="breadcrumb mb-0">
    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
    <li class="breadcrumb-item active">Rejected Investments</li>
    </ol>
</nav>
<div class="mb-9">
<div class="row g-3 mb-4">
<div class="col-auto">
    <h2 class="mb-0">Rejected Investments</h2>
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
                <th>Remarks</th>
                <th>Date</th>
               
            </tr>
        </thead>
        <tbody>
            @foreach($deposits as $data)
            <tr>
                <td>{{$data->id}}</td>
                <td>{{$data->trx}}</td>
                <td>{{$data->user->username ?? ''}}</td>
                <td>{{$data->investPlan->name}}</td>
                <td>{{number_format($data->amount,3)}}</td>
                <td>{{$data->currency ?? ''}}</td>
                <td>{{$data->rate ?? ''}}</td>
                <td>{{$data->payment_method ?? ''}}</td>
                <td>{{$data->trans_id ?? ''}}</td>
                @if($data->status == 'pending')
                <td><span class="badge bg-primary">Pending</span></td>
                @elseif($data->status == 'cancel')
                <td><span class="badge bg-danger">Rejected</span></td>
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
                <td><span class="badge bg-primary">{{$data->invest_type}}</span></td>
                <td><button class="btn-info btn badge detailBtn"
                        data-admin_feedback="{{$data->admin_feedback}}"><i
                class="fas fa-info"></i></button></td>
                <td>{{$data->created_at}}</td>
                
            </tr>
             @endforeach
           
            </tbody>
        </table>
        </div>
    </div>
</div>
</div>


	<!-- detail Model -->
  <div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Remarks</h5><button class="btn btn-close p-1" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p class="text-body-tertiary lh-lg mb-0"><div class="feedback"></div> </p>
      </div>
      <div class="modal-footer"><button class="btn btn-outline-warning" type="button" data-bs-dismiss="modal">Cancel</button></div>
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
    $('.detailBtn').on('click', function () {
            var modal = $('#detailModal');
            var feedback = $(this).data('admin_feedback');
            modal.find('.feedback').html(`<p> ${feedback} </p>`);
            modal.modal('show');
        });
    </script>
@endsection