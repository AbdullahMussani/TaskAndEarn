@extends('layouts.admin')
@section('title','Pending Kyc')
@section('content')
<div class="content">
<nav class="mb-3" aria-label="breadcrumb">
    <ol class="breadcrumb mb-0">
    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
    <li class="breadcrumb-item active">Pending Kyc</li>
    </ol>
</nav>
<div class="mb-9">
<div class="row g-3 mb-4">
<div class="col-auto">
    <h2 class="mb-0">Pending Kyc</h2>
</div>
</div>
<div class="btn-group">
    <a href="{{route('admin.kyc')}}" class="btn btn-primary">Pending</a>
    <a href="{{route('admin.kyc.approved')}}" class="btn btn-success">Approved</a>
    <a href="{{route('admin.kyc.cancel')}}" class="btn btn-danger">Rejected</a>
</div>

<div class="card mt-2">
    <div class="card-body">
        <div class="table-responsive">
        <table class="table datatable">
        <thead>
            <tr>
                <th>#</th>
                <th>Username</th>
                <th>Full Name</th>
                <th>Identity Type</th>
                <th>Identity Number</th>
                <th>From Side</th>
                <th>Back Side</th>
                <th>Country</th>
                <th>City</th>
                <th>Status</th>
                <th>Created At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($usersKyc as $data)
            <tr>
                <td>{{$loop->iteration}}</td>
                <td>{{$data->User->username ?? ''}}</td>
                <td>{{$data->full_name ?? 'n/a'}}</td>
                <td>{{$data->identity_type}}</td>
                <td>{{$data->identity_number ?? ''}}</td>
                @if(isset($data->front_side))
                <td>
                   <button class="btn btn-sm btn-primary view-image1" data-bs-toggle="modal" data-bs-target="#imageModal1" data-image="https://taskandearn.sfo3.digitaloceanspaces.com/{{$data->front_side ?? ''}}" style="cursor: pointer; font-size: 20px;"><i class="fa fa-eye " ></i></button>
                </td>
                @else 
                <td>N/A</td>
                @endif
                @if(isset($data->back_side))
                <td>
                   <button class="btn btn-sm btn-primary view-image2" data-bs-toggle="modal" data-bs-target="#imageModal2" data-image="https://taskandearn.sfo3.digitaloceanspaces.com/{{$data->back_side ?? ''}}" style="cursor: pointer; font-size: 20px;"><i class="fa fa-eye " ></i></button>
                </td>
                @else 
                <td>N/A</td>
                @endif
                <td>{{$data->country ?? ''}}</td>
                <td>{{$data->city ?? ''}}</td>
                @if($data->status == 'pending')
                <td><span class="badge bg-primary">Pending</span></td>
                @elseif($data->status == 'cancel')
                <td><span class="badge bg-danger">Cancel</span></td>
                @elseif($data->status == 'approved')
                <td><span class="badge bg-success">Approved</span></td>
                @else
                  <td><span class="badge bg-warning">{{$data->status}}</span></td>
                @endif
                <td>{{$data->created_at}}</td>
                <td>
                    <div class="btn-group">
                        <a href="{{route('admin.approve.kyc',$data->id)}}" onclick="confirmation(event)"  class="btn btn-success"><i class="fa-solid fa-check-circle"></i> Approved</a>
                        <a class="btn btn-outline-danger btn-sm rejectBtn" data-id="{{$data->id}}" data-username="{{$data->User->username ?? ''}}"     data-action="{{route('admin.cancel.kyc')}}" > <i class="fas fa-ban"></i> Reject</a>
                        <a class="btn btn-outline-primary btn-sm editBtn" data-id="{{$data->id}}" data-fullname="{{$data->full_name}}" data-idnumber="{{$data->identity_number}}" data-user="{{$data->user->username}}"    data-route="{{route('admin.edit.kyc',$data->id)}}" > <i class="fas fa-pencil"></i> Edit</a>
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



<!-- model  -->
 <!-- Rejected Model -->
<div class="modal fade" id="rejectedModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Reject Kyc Confirmation</h5><button class="btn btn-close p-1" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <form action="" method="post">
       @csrf
        <input type="hidden" name="id" id="kycid">
      <p>@lang('Are you sure to') <span class="font-weight-bold">@lang('reject')</span><span class="font-weight-bold withdraw-amount text-success"></span> @lang('Kyc of') <span class="font-weight-bold kyc-user"></span>?</p>

      <div class="form-group">
            <label class="font-weight-bold mt-2">@lang('Reason for Rejection')</label>
            <textarea name="admin_feedback" required id="message" placeholder="Reason for Rejection" class="form-control" rows="5"></textarea>
        </div>
      </div>
      <div class="modal-footer">
      <button class="btn btn-outline-primary" type="submit" >Submit</button>  
      <button class="btn btn-outline-warning" type="button" data-bs-dismiss="modal">Cancel</button></div>
      </form>
    </div>
  </div>
</div>
<!-- front image Model -->
<div class="modal fade" id="imageModal1" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">Front Side Preview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage1" src="" class="img-fluid" alt="Preview">
            </div>
        </div>
    </div>
</div>
<!-- back image Model -->
<div class="modal fade" id="imageModal2" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">Back Side Preview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage2" src="" class="img-fluid" alt="Preview">
            </div>
        </div>
    </div>
</div>


 <!-- Rejected Model -->
 <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Edit KYC</h5><button class="btn btn-close p-1" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <form action="" method="post">
       @csrf
        <input type="hidden" name="id" id="depositId">

      <div class="form-group">
            <label class="font-weight-bold mt-2">@lang('Username')</label>
            <input type="text" readonly class="form-control deposit-user" readonly name="username" value="" required>
        </div>

        <div class="form-group">
            <label class="font-weight-bold mt-2">@lang('Full Name')</label>
            <input type="text"  class="form-control fullname"  name="full_name" value="" required>
        </div>

        <div class="form-group">
            <label class="font-weight-bold mt-2">@lang('Identity Number') <span class="text-danger">*</span></label>
            <input type="text" class="form-control idnumber" name="identity_number" value="" required>
        </div>
       

      </div>
      <div class="modal-footer">
      <button class="btn btn-outline-primary" type="submit" >Submit</button>  
      <button class="btn btn-outline-warning" type="button" data-bs-dismiss="modal">Cancel</button></div>
      </form>
    </div>
  </div>
</div>
@endsection
@section('js')
<script>
    "use strict";
    $(document).on("click",".rejectBtn",function(e){
            var modal = $('#rejectedModal');
            modal.find('form').attr('action', $(this).data('action'));
            $('#kycid').val($(this).data('id'));
            modal.find('.kyc-user').text($(this).data('username'));
            modal.modal('show');
        });
    </script>
<script>
$(document).ready(function(){
    $(document).on("click", ".view-image1", function(e){
        e.preventDefault();
        var imageUrl = $(this).data("image");
        $("#modalImage1").attr("src", imageUrl);
        $("#imageModal1").modal("show");
    });
});
</script>
<script>
$(document).ready(function(){
    $(document).on("click", ".view-image2", function(e){
        e.preventDefault();
        var imageUrl = $(this).data("image");
        $("#modalImage2").attr("src", imageUrl);
        $("#imageModal2").modal("show");
    });
});
</script>
<script>
    "use strict";
    $(document).on("click",".editBtn",function(e){

            var modal = $('#editModal');
            modal.find('form').attr('action', $(this).data('route'));
            $('#depositId').val($(this).data('id'));
            modal.find('.idnumber').val($(this).data('idnumber'));
            modal.find('.deposit-user').val($(this).data('user'));
            modal.find('.fullname').val($(this).data('fullname'));
            modal.modal('show');
        });
    </script>
  
@endsection