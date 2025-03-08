
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, minimum-scale=1, viewport-fit=cover">
    <link rel="stylesheet" href="{{asset('user/fonts/fonts.css')}}">
    <link rel="stylesheet" href="{{asset('user/fonts/font-icons.css')}}">
    <link rel="stylesheet" href="{{asset('user/css/bootstrap.min.css')}}">
    <link rel="stylesheet"type="text/css" href="{{asset('user/css/nouislider.min.css')}}"/>
    <link rel="stylesheet" href="{{asset('user/css/swiper-bundle.min.css')}}">
    <link rel="stylesheet"type="text/css" href="{{asset('user/css/styles.css')}}"/>
	  <link rel="stylesheet" type="text/css" href="{{ asset('admin/assets/css/toastr.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/assets/css/ext-component-toastr.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/brands.min.css" integrity="sha512-58P9Hy7II0YeXLv+iFiLCv1rtLW47xmiRpC1oFafeKNShp8V5bKV/ciVtYqbk2YfxXQMt58DjNfkXFOn62xE+g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="shortcut icon" href="https://taskandearn.sfo3.digitaloceanspaces.com/{{setting()['favicon'] ?? '' }}" />
    <link rel="apple-touch-icon-precomposed" href="https://taskandearn.sfo3.digitaloceanspaces.com/{{setting()['favicon'] ?? '' }}" />
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css">
	<meta name="description" content="Your Gateway to Earning Money Online!">
	<title>Verification Form - {{ setting()['title_name'] ?? ''  }}</title>
	<meta name="author" content="Task & Earn">
</head>

<body>
    <!-- preloade -->
    <div class="preload preload-container">
        <div class="logo-img">
            <img src="https://taskandearn.sfo3.digitaloceanspaces.com/{{setting()['logo'] ?? '' }}" alt="logo">
        </div>
        <div class="spinner-circle lg success">
            <span class="spinner-circle1 spinner-child"></span>
            <span class="spinner-circle2 spinner-child"></span>
            <span class="spinner-circle3 spinner-child"></span>
            <span class="spinner-circle4 spinner-child"></span>
            <span class="spinner-circle5 spinner-child"></span>
            <span class="spinner-circle6 spinner-child"></span>
            <span class="spinner-circle7 spinner-child"></span>
            <span class="spinner-circle8 spinner-child"></span>
            <span class="spinner-circle9 spinner-child"></span>
        </div>
    </div>
<div class="main-section">
    <div class="tf-container mt-32">

        <div class="card mt-32">
            <div class="card-body">
                <h2>Please First Fill Up This Form</h2>
                <form action="{{route('user.verify.account')}}" method="post">
                    @csrf
                    <fieldset class=" mt-20 mb-20">
                        <label for="">Withdraw Account Number <span class="text-danger">(Ex.3031122333)</span></label>
                        <input  type="number" name="account"  :value="old('account')" class="form-control" required placeholder="Enter Your Withdraw Account Number">
                        <small class="text-danger">NOTE! Those who have taken a withdrawal should enter the account in which they received the withdrawal (such as JazzCash, Easypaisa, bank account, or USDT address) when logging into their ID.</small>
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-danger" />
                    </fieldset>
                    <fieldset class=" mt-20 mb-20">
                        <button class="btn btn-primary">Submit</button>
                    </fieldset>
                </form>
            </div>
        </div>

    </div>
</div>

<script type="text/javascript" src="{{asset('user/js/bootstrap.min.js')}}"></script>
    <script type="text/javascript" src="{{asset('user/js/jquery.min.js')}}"></script>
    <script type="text/javascript" src="{{asset('user/js/main.js')}}"></script>
    <script type="text/javascript" src="{{asset('user/js/multiple-modal.js')}}"></script>
	  <script src="{{asset('admin/assets/js/toastr.min.js')}}"></script>
    <script src="{{asset('admin/assets/js/ext-component-toastr.js')}}"></script> 
    <script src="{{asset('user/js/iframe_api.js')}}"></script>
	  <script src='https://www.google.com/recaptcha/api.js'></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
    <script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '481519961682276');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=481519961682276&ev=PageView&noscript=1"
/></noscript>
     <script>
        @if(session('message'))
            toastr.success("{{ session('message') }}");
        @elseif(session('error'))
            toastr.error("{{ session('error') }}");
        @endif
        $('.datatable').dataTable({
			"order": [[ 0, "desc" ]],
			"pageLength": 25
		});
    </script>
    @yield('js')
</body>
</html>
