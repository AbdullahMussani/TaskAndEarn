
<!DOCTYPE html>
<html lang="en-US" dir="ltr" data-navigation-type="default" data-navbar-horizontal-shape="default">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - {{ setting()['title_name'] ?? ''  }}</title>
    <link rel="apple-touch-icon" sizes="180x180" href="https://taskandearn.sfo3.digitaloceanspaces.com/{{setting()['favicon'] ?? '' }}">
    <link rel="icon" type="image/png" sizes="32x32" href="https://taskandearn.sfo3.digitaloceanspaces.com/{{setting()['favicon'] ?? '' }}">
    <link rel="manifest" href="{{asset('admin/assets/img/favicons/manifest.json')}}">
    <meta name="msapplication-TileImage" content="../assets/img/favicons/mstile-150x150.png">
    <meta name="theme-color" content="#ffffff">
    <script src="{{asset('admin/vendors/simplebar/simplebar.min.js')}}"></script>
    <script src="{{asset('admin/assets/js/config.js')}}"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin="">
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;600;700;800;900&amp;display=swap" rel="stylesheet">
    <link href="{{asset('admin/vendors/simplebar/simplebar.min.css')}}" rel="stylesheet">
    <link href="{{asset('admin/vendors/choices/choices.min.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="../../../../unicons.iconscout.com/release/v4.0.8/css/line.css">
    <link href="{{asset('admin/assets/css/theme-rtl.min.css')}}" type="text/css" rel="stylesheet" id="style-rtl">
    <link href="{{asset('admin/assets/css/theme.min.css')}}" type="text/css" rel="stylesheet" id="style-default">
    <link href="{{asset('admin/assets/css/user-rtl.min.css')}}" type="text/css" rel="stylesheet" id="user-style-rtl">
    <link href="{{asset('admin/assets/css/user.min.css')}}" type="text/css" rel="stylesheet" id="user-style-default">
    <link href="//cdn.datatables.net/2.1.0/css/dataTables.dataTables.min.css" type="text/css" rel="stylesheet" id="datatable">
    <link rel="stylesheet" type="text/css" href="{{ asset('admin/assets/css/toastr.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/assets/css/ext-component-toastr.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/dropify/css/dropify.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/assets/css/sweetalert2.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/assets/css/ext-component-sweet-alerts.css')}}">
    <script>
      var phoenixIsRTL = window.config.config.phoenixIsRTL;
      if (phoenixIsRTL) {
        var linkDefault = document.getElementById('style-default');
        var userLinkDefault = document.getElementById('user-style-default');
        linkDefault.setAttribute('disabled', true);
        userLinkDefault.setAttribute('disabled', true);
        document.querySelector('html').setAttribute('dir', 'rtl');
      } else {
        var linkRTL = document.getElementById('style-rtl');
        var userLinkRTL = document.getElementById('user-style-rtl');
        linkRTL.setAttribute('disabled', true);
        userLinkRTL.setAttribute('disabled', true);
      }
    </script>
     @yield('css')
  </head>

  <body>
  <main class="main" id="top">
   @if(isset(Auth::user()->id))
   @include('components.sidebar')
   @include('components.navbar')
   @endif
   
    @yield('content')
  
  </main>
  
    <!-- ===============================================-->
    <!--    JavaScripts-->
    <!-- ===============================================-->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="{{asset('admin/vendors/popper/popper.min.js')}}"></script>
    <script src="{{asset('admin/vendors/bootstrap/bootstrap.min.js')}}"></script>
    <script src="{{asset('admin/vendors/anchorjs/anchor.min.js')}}"></script>
    <script src="{{asset('admin/vendors/is/is.min.js')}}"></script>
    <script src="{{asset('admin/vendors/fontawesome/all.min.js')}}"></script>
    <script src="{{asset('admin/vendors/lodash/lodash.min.js')}}"></script>
    <script src="{{asset('admin/vendors/list.js/list.min.js')}}"></script>
    <script src="{{asset('admin/vendors/feather-icons/feather.min.js')}}"></script>
    <script src="{{asset('admin/vendors/dayjs/dayjs.min.js')}}"></script>
    <script src="{{asset('admin/vendors/echarts/echarts.min.js')}}"></script>
    <script src="{{asset('admin/vendors/choices/choices.min.js')}}"></script>
    <script src="{{asset('admin/assets/js/phoenix.js')}}"></script>
    <script src="{{asset('admin/assets/js/crm-dashboard.js')}}"></script>
    
    <script src="//cdn.datatables.net/2.1.0/js/dataTables.min.js"></script>
    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script src="{{asset('admin/vendors/tinymce/tinymce.min.js')}}"></script>
    <script src="{{asset('admin/dropify/js/dropify.min.js')}}"></script>
    <script src="{{asset('admin/assets/js/toastr.min.js')}}"></script>
    <script src="{{asset('admin/assets/js/ext-component-toastr.js')}}"></script>
    <script src="{{ asset('admin/assets/js/sweetalert2.all.min.js')}}"></script>
    <script src="{{ asset('admin/assets/js/ext-component-sweet-alerts.js')}}"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/28.0.0/classic/ckeditor.js"></script>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4974153424799304"
     crossorigin="anonymous"></script>
    <script>
    function confirmation(e) {
    e.preventDefault();

    var url = e.currentTarget.getAttribute('href')
    
    Swal.fire({
        icon: 'warning',
        title: 'Are you sure?',
        text: 'This action cannot be undone!',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes!'
    }).then((result) => {
        if (result.value) {
            window.location.href=url;
        }
    })
}
</script>
    <script>
       	@if(session('message'))
            toastr.success("{{ session('message') }}");
        @elseif(session('error'))
            toastr.error("{{ session('error') }}");
        @endif
       	     $('.dropify').dropify();  
        $('.datatable').dataTable({
			"order": [[ 0, "desc" ]],
			"pageLength": 25
		});

    $('.datatable2').dataTable({
			"order": [[ 0, "asc" ]],
			"pageLength": 25
		});
    </script>
<script>
  $(document).ready(function () {
      ClassicEditor
          .create(document.querySelector('.description'))
          .then(editor => {
              descriptionEditor = editor;
          })
          .catch(error => {
              console.error(error);
          });
  });

</script>
    @yield('js')

  </body>
</html>