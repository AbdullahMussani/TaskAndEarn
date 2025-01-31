@extends('layouts.admin')
@section('title','Edit')
@section('content')
<div class="content">
<nav class="mb-3" aria-label="breadcrumb">
    <ol class="breadcrumb mb-0">
    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{route('admin.tasks')}}">Tasks</a></li>
    <li class="breadcrumb-item active">Edit</li>
    </ol>
</nav>
<div class="mb-9">
<div class="row g-3 mb-4">
<div class="col-auto">
    <h2 class="mb-0">edit</h2>
</div>
</div>
    <div class="card">
        <div class="card-body">
            <form class="row g-3 needs-validation was-validated" method="post" action="{{route('admin.task.update',$task->id)}}"  novalidate="">
                @csrf
                <div class="col-md-6">
                    <label class="form-label" for="validationCustom01">Title</label>
                    <input class="form-control" name="title" id="validationCustom01" placeholder="ENTER TITLE" type="text" value="{{$task->title}}" required="">
                    <div class="valid-feedback">Looks good!</div>
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="validationCustom04">Social Media Type</label>
                    <select class="form-select" name="social_media" id="validationCustom04" required="">
                    @if(isset($task->social_media))
                    <option selected="" hidden value="{{$task->social_media ?? ''}}">{{$task->social_media ?? ''}}</option>
                    @endif
                    <option  disabled="" value="">Choose...</option>
                    <option value="facebook">Facebook</option>
                    <option value="instagram">Instagram</option>
                    <option value="youtube">Youtube</option>
                    <option value="tiktok">Tiktok</option>
                    <option value="twitter">Twitter</option>
                    <option value="whatsapp">Whatsapp</option>
                    <option value="taskandearn">Task & Earn</option>
                    <option value="website">Website</option>
                    </select>
                    <div class="invalid-feedback">Please select a valid Social Media Platform.</div>
                </div>


                <div class="col-md-6">
                    <label class="form-label" for="validationCustom04">Task Type</label>
                    <select class="form-select" name="task_type" id="validationCustom04" required="">
                    @if(isset($task->task_type))
                    <option selected="" hidden value="{{$task->task_type ?? ''}}">{{$task->task_type ?? ''}}</option>
                    @endif
                    <option  disabled="" value="">Choose...</option>
                    <option value="video">Video</option>
                    <option value="post">Post</option>
                    <option value="reel">Reel</option>
                    <option value="channel">Channel</option>
                    <option value="invite">Invite</option>
                    <option value="review">Review</option>
                    </select>
                    <div class="invalid-feedback">Please select a valid task type.</div>
                </div>
                <div class="col-md-6">
                <label class="form-label" for="validationCustom04">CODE Exist IN Video OR Post?</label>
                <div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" id="code" type="radio" checked="" name="code" value="not" />
                        <label class="form-check-label" for="inlineRadio1">NOT</label>
                        </div>
                        <div class="form-check form-check-inline">
                        <input class="form-check-input" id="code" type="radio" name="code" value="yes" />
                        <label class="form-check-label" for="inlineRadio2">YES</label>
                        </div>
                     
                    </div>
                </div>
                <div class="col-md-6 code d-none">
                    <label class="form-label" for="validationCustom02">Code</label>
                    <input class="form-control" name="code_number" id="validationCustom02" placeholder="ENTER CODE HERE..." type="text" value="{{$task->code_number ?? ''}}">
                    <div class="valid-feedback">Looks good!</div>
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="validationCustom02">Amount</label>
                    <input class="form-control" name="amount" id="validationCustom02" placeholder="ENTER AMOUNT" type="text" value="{{$task->amount ?? ''}}" required="">
                    <div class="valid-feedback">Looks good!</div>
                </div>


                
                <div class="col-md-6">
                    <label class="form-label" for="validationCustom02">Duration</label>
                    <input class="form-control" name="duration" id="validationCustom02" placeholder="Enter duration is seconds" type="number" value="{{$task->duration ?? ''}}" required="">
                    <div class="valid-feedback">Looks good!</div>
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="validationCustom02">ADD LINK</label>
                    <input class="form-control" name="link" id="validationCustom02" placeholder="ADD LINK HERE" type="text" value="{{$task->link ?? ''}}" required="">
                    <div class="valid-feedback">Looks good!</div>
                </div>
              
                <div class="col-12">
                    <button class="btn btn-primary" type="submit">Update</button>
                </div>
                </form>
                    
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
$('input[type=radio]').change(function() { 
    if(this.value == 'yes'){
        $(".code").removeClass('d-none');
    } 
    else{
        $(".code").addClass('d-none');
    }     

});
</script>

@endsection