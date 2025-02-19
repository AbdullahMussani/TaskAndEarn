
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, minimum-scale=1, viewport-fit=cover">
    <link rel="stylesheet" href="https://taskandearn.s3.us-east-1.amazonaws.com/assets/fonts/fonts.css">
    <link rel="stylesheet" href="https://taskandearn.s3.us-east-1.amazonaws.com/assets/fonts/font-icons.css">
    <link rel="stylesheet" href="https://taskandearn.s3.us-east-1.amazonaws.com/assets/css/bootstrap.min.css">
    <link rel="stylesheet"type="text/css" href="https://taskandearn.s3.us-east-1.amazonaws.com/assets/css/styles.css"/>
	<link rel="stylesheet" type="text/css" href="{{ asset('admin/assets/css/toastr.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/assets/css/ext-component-toastr.css')}}">
    <link rel="shortcut icon" href="https://taskandearn.s3.us-east-1.amazonaws.com/{{setting()['favicon'] ?? '' }}" />
	<meta name="description" content="Your Gateway to Earning Money Online!">
	<title>@yield('title') - {{ setting()['title_name'] ?? ''  }}</title>
	<meta name="author" content="Task & Earn">
</head>

<body>
    <div class="header fixed-top line-bt">
        <div class="left">
            <a href="javascript:void(0);" class="icon back-btn"><i class="icon-back"></i></a>
        </div>
        <h5>@yield('header')</h5>  
    </div> 
	@yield('content')
    <script type="text/javascript" src="https://taskandearn.s3.us-east-1.amazonaws.com/assets/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="https://taskandearn.s3.us-east-1.amazonaws.com/assets/js/jquery.min.js"></script>
    <script type="text/javascript" src="https://taskandearn.s3.us-east-1.amazonaws.com/assets/js/main.js"></script>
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
</body>
</html>
