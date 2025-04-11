@extends('layouts.admin')
@section('title','Setting')
@section('heading','Setting')
@section('content')
<div class="content">
<nav class="mb-3" aria-label="breadcrumb">
<ol class="breadcrumb mb-0">
<li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
<li class="breadcrumb-item active">Settting</li>
</ol>
</nav>

<div class="row gx-6 gy-3 mb-4 align-items-center">
    <div class="col-auto">
    <h3 class="mb-0"> @yield('heading') </h3>
    </div>
</div>

<div class="row">
        <div class="col-sm-12">
            <form method="post" action="{{ route('admin.setting.update') }}" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header card-header-primary">
                                <h4 class="card-title">Banner Section</h4>
                            </div>
                            <div class="card-body">
                                <div class="mb-1">
                                    <label class="bmd-label-floating">Title Name</label>
                                    <input type="text" value="{{$setting['title_name'] ?? ''}}" name="title_name" class="form-control">
                                </div>
                              
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-1">
                                            <label>Favicon</label>
                                            <input type="file" class=" dropify dropify-event" id="fileChooser" name="favicon" data-default-file="https://taskandearn.sfo3.digitaloceanspaces.com/{{setting()['favicon'] ?? ''}}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-1">
                                            <label>Logo</label>
                                            <input type="file" class=" dropify dropify-event" id="fileChooser" name="logo" data-default-file="https://taskandearn.sfo3.digitaloceanspaces.com/{{setting()['logo'] ?? ''}}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 mt-4">
                        <div class="card">
                            <div class="card-header card-header-primary">
                                <h4 class="card-title">Footer Section</h4>
                            </div>
                            <div class="card-body">
                              
                                <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-1">
                                        <label>Footer Logo</label>
                                        <input type="file" class=" dropify dropify-event" id="fileChooser" name="footer_logo" data-default-file="https://taskandearn.sfo3.digitaloceanspaces.com/{{$setting['footer_logo'] ?? ''}}">
                                    </div>
                                </div>
                             
                                    <div class="col-md-6">
                                        <div class="mb-1">
                                            <label class="bmd-label-floating">Footer Description</label>
                                            <input type="text" value="{{$setting['footer_description'] ?? ''}}" name="footer_description" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-1">
                                            <label class="bmd-label-floating">Phone</label>
                                            <input type="text" value="{{$setting['phone'] ?? ''}}" name="phone" class="form-control">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-1">
                                            <label class="bmd-label-floating">Email</label>
                                            <input type="text" value="{{$setting['email'] ?? ''}}" name="email" class="form-control">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-1">
                                            <label class="bmd-label-floating">Address</label>
                                            <input type="text" value="{{$setting['address'] ?? ''}}" name="address" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-1">
                                            <label class="bmd-label-floating">Copyright</label>
                                            <input type="text" value="{{$setting['copyright'] ?? ''}}" name="copyright" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 mt-4">
                        <div class="card">
                            <div class="card-header card-header-primary">
                                <h4 class="card-title">Terms And Condition</h4>
                            </div>
                            <div class="card-body">
                                <div class="row">

                                    <div class="col-md-12">
                                        <div class="mb-1">
                                            <label class="bmd-label-floating">TOS</label>
                                            <textarea class="tos" name="tos" id="" cols="30" rows="10">{!! $setting['tos'] ?? ''!!}</textarea>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 mt-4">
                        <div class="card">
                            <div class="card-header card-header-primary">
                                <h4 class="card-title">Privacy Policy</h4>
                            </div>
                            <div class="card-body">
                                <div class="row">

                                    <div class="col-md-12">
                                        <div class="mb-1">
                                            <label class="bmd-label-floating">Privacy Policy</label>
                                            <textarea class="description" name="privacy" id="" cols="30" rows="10">{!! $setting['privacy'] ?? ''!!}</textarea>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 mt-4">
                        <div class="card">
                            <div class="card-header card-header-primary">
                                <h4 class="card-title">Merchant Terms & Conditions</h4>
                            </div>
                            <div class="card-body">
                                <div class="row">

                                    <div class="col-md-12">
                                        <div class="mb-1">
                                            <label class="bmd-label-floating">Privacy Policy</label>
                                            <textarea class="merchanttos" name="merchant_tos" id="" cols="30" rows="10">{!! $setting['merchant_tos'] ?? ''!!}</textarea>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-md-12 mt-4">
                        <div class="card">
                            <div class="card-header card-header-primary">
                                <h4 class="card-title">Social Links</h4>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-1">
                                            <label class="bmd-label-floating">Facebook</label>
                                            <input type="text" value="{{$setting['facebook'] ?? ''}}" name="facebook" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-1">
                                            <label class="bmd-label-floating">Instagram</label>
                                            <input type="text" value="{{$setting['instagram'] ?? ''}}" name="instagram" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-1">
                                            <label class="bmd-label-floating">Youtube</label>
                                            <input type="text" value="{{$setting['youtube'] ?? ''}}" name="youtube" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-1">
                                            <label class="bmd-label-floating">Tiktok</label>
                                            <input type="text" value="{{$setting['tiktok'] ?? ''}}" name="tiktok" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-1">
                                            <label class="bmd-label-floating">Linkedin</label>
                                            <input type="text" value="{{$setting['linkedin'] ?? ''}}" name="linkedin" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="btn-group pull-right mt-3">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a href="{{route('admin.dashboard')}}" class="btn btn-danger">Close</a>
                </div>
            </form>
        </div>
    </div>
    </div>
@endsection
@section('js')
<script>
  $(document).ready(function () {
      ClassicEditor
          .create(document.querySelector('.merchanttos'))
          .then(editor => {
              descriptionEditor = editor;
          })
          .catch(error => {
              console.error(error);
          });
  });

</script>
<script>
  $(document).ready(function () {
      ClassicEditor
          .create(document.querySelector('.tos'))
          .then(editor => {
              descriptionEditor = editor;
          })
          .catch(error => {
              console.error(error);
          });
  });

</script>
@endsection