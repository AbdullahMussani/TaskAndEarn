<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<!-- CSS -->
	<link rel="stylesheet" href="{{asset('front/css/bootstrap.min.css')}}">
	<link rel="stylesheet" href="{{asset('front/css/blueimp-gallery.min.css')}}">
	<link rel="stylesheet" href="{{asset('front/css/splide.min.css')}}">
	<link rel="stylesheet" href="{{asset('front/css/slimselect.css')}}">
	<link rel="stylesheet" href="{{asset('front/css/main.css')}}">
	<link rel="stylesheet" type="text/css" href="{{ asset('admin/assets/css/toastr.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/assets/css/ext-component-toastr.css')}}">
	<link rel="icon" type="image/png" href="https://taskandearn.s3.us-east-1.amazonaws.com/{{setting()['favicon'] ?? '' }}" sizes="32x32">
	<link rel="apple-touch-icon" href="https://taskandearn.s3.us-east-1.amazonaws.com/{{setting()['favicon'] ?? '' }}">
	<meta name="description" content="Your Gateway to Earning Money Online!">
	<meta name="keywords" content="">
	<meta name="author" content="Task & Earn">
    <title>@yield('title') - {{ setting()['title_name'] ?? ''  }}</title>
</head>

<body>

@yield('content')
	<!-- JS -->
	<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
	<script src="{{asset('front/js/bootstrap.bundle.min.js')}}"></script>
	<script src="{{asset('front/js/smooth-scrollbar.js')}}"></script>
	<script src="{{asset('front/js/blueimp-gallery.min.js')}}"></script>
	<script src="{{asset('front/js/splide.min.js')}}"></script>
	<script src="{{asset('front/js/slimselect.min.js')}}"></script>
	<script src="{{asset('front/js/chart.js')}}"></script>
	<script src="{{asset('front/js/three.min.js')}}"></script>
	<script src="{{asset('front/js/vanta.cells.min.js')}}"></script>
	<script src="{{asset('front/js/main.js')}}"></script>
	<script src="{{asset('admin/assets/js/toastr.min.js')}}"></script>
    <script src="{{asset('admin/assets/js/ext-component-toastr.js')}}"></script>
	<script src='https://www.google.com/recaptcha/api.js'></script>
	<script>
        @if(session('message'))
            toastr.success("{{ session('message') }}");
        @elseif(session('error'))
            toastr.error("{{ session('error') }}");
        @endif
		
    </script>
	@yield('js')
</body>
</html>