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
	<link rel="stylesheet" href="{{asset('front/css/style.css')}}">
	<link rel="stylesheet" href="{{asset('front/css/flag-icon.css')}}">
	<link rel="stylesheet" type="text/css" href="{{ asset('admin/assets/css/toastr.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/assets/css/ext-component-toastr.css')}}">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/brands.min.css" integrity="sha512-58P9Hy7II0YeXLv+iFiLCv1rtLW47xmiRpC1oFafeKNShp8V5bKV/ciVtYqbk2YfxXQMt58DjNfkXFOn62xE+g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<!-- Favicons -->
	<link rel="icon" type="image/png" href=" {{asset( setting()['favicon'] ?? '')  }}" sizes="32x32">
	<link rel="apple-touch-icon" href="{{asset( setting()['favicon'] ?? '')  }}">
	<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css">
	<meta name="description" content="Your Gateway to Earning Money Online!">
	<meta name="keywords" content="">
	<meta name="author" content="Task And Earn">
    <title>@yield('title') - {{ setting()['title_name'] ?? ''  }}</title>
    @yield("css")
	<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4974153424799304"
     crossorigin="anonymous"></script>
</head>

<body>
	<!-- header -->
	<header class="header">
		<div class="container">
			<div class="row">
				<div class="col-12">
					<div class="header__content">
						<!-- btn -->
						<button class="header__btn" type="button" aria-label="header__nav">
							<span></span>
							<span></span>
							<span></span>
						</button>
						<!-- end btn -->

						<!-- logo -->
						<a href="/" class="header__logo">
							<img src="{{asset( setting()['logo'] ?? '' ) }}"  alt="logo">
						</a>
						<!-- end logo -->

						<!-- tagline -->
						<span class="header__tagline"></span>
						<!-- end tagline -->

						<!-- navigation -->
						<ul class="header__nav" id="header__nav">
                        @if(isset(Auth::user()->id) && Auth::user()->hasRole('User'))
                        <li>
								<a href="/">Home</a>
							</li>
                        <li>
								<a href="{{route('user.dashboard')}}">Dashboard</a>
							</li>
							<li>
								<a href="{{route('user.cards')}}">Cards</a>
							</li>
                            <li>
								<a href="{{route('user.balance')}}">Balance</a>
							</li>
							<li>
								<a href="{{route('user.referrals')}}">Referrals</a>
							</li>
                            <li>
								<a href="{{route('user.profile')}}">Profile</a>
							</li>
							@if(app('request')->session()->get('back_to_admin'))
							<li>
							<a href="{{route('user.login.admin')}}" class="btn btn-sm btn-danger">Back To Admin</a>
							</li>
							@endif
                             @else
						     <li>
								<a href="/">Home</a>
							</li>
							
							<li>
								<a href="#about">About Us</a>
							</li>
							<li>
								<a href="#faq">Faq</a>
							</li>
                            @endif
						</ul>
						<!-- end navigation -->

						<!-- wallet -->
            @if(isset(Auth::user()->id))
        <ul class="navbar-nav navbar-nav-icons bg-dark flex-row">
            <li class="nav-item dropdown"><a class="nav-link lh-1 pe-0" id="navbarDropdownUser" href="#!" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false">
                <div class="avatar avatar-l ">
                  <img class="rounded-circle " width="40" height="40" src="{{asset(Auth::user()->avatar)}}" alt="logo" />
                </div>
              </a>
              <div class="dropdown-menu dropdown-menu-end navbar-dropdown-caret py-0 dropdown-profile shadow border" aria-labelledby="navbarDropdownUser">
                <div class="card position-relative border-0">
                  <div class="card-body p-0">
                    <div class="text-center pt-4 pb-3">
                      <div class="avatar avatar-xl text-white ">
                        <img class="rounded-circle " width="30" src="{{asset(Auth::user()->avatar)}}" alt="avatar" />
                      </div>
                      <h6 class="mt-2  text-white">{{Auth::user()->name}}</h6>
                      <h6 class="mt-2  text-white">{{Auth::user()->username}}</h6>
                    </div>
                  
                  </div>
                 
                  <div class="card-footer p-0 text-white border-top border-translucent">
                  
                  <form method="POST" action="{{ route('logout') }}">
                  @csrf   
                    <div class="px-3"> <a class="btn btn-phoenix-secondary text-white d-flex flex-center w-100" onclick="event.preventDefault(); this.closest('form').submit();" href="{{ route('logout') }}"> <span class="me-2" data-feather="log-out"> </span>Sign out</a></div>
                </form>
                   
                  </div>
                </div>
              </div>
            </li>
          </ul>
                         @else
						 <a href="{{route('register')}}" class="header__cta mx-2">
						 <i class="fa-regular fa-user"></i>
							<span class="mx-2">Sign Up</span>
                        </a>
						<a href="{{route('login')}}" class="header__cta">
						<i class="fa fa-sign-in" aria-hidden="true"></i>
							 
							<span class="mx-2"> Sign In</span>
                        </a>
                        @endif
						<!-- end wallet -->
					</div>
				</div>
			</div>
		</div>
	</header>
	<!-- end header -->
     @yield('content')
	 
	 <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
<a href="https://whatsapp.com/channel/0029Vb3sZFu9sBIDAkaS1t3c" class="float" target="_blank">
<i class="fa fa-whatsapp my-float"></i>
</a>
    <!-- footer -->
	<footer class="footer">
		<div class="container">
			<div class="row">
				<div class="col-12 col-sm-8 col-md-6 col-lg-6 col-xl-4 order-4 order-md-1 order-lg-4 order-xl-1">
					<div class="footer__logo">
						<img src="img/logo.svg" alt="">
					</div> 
					<p class="footer__tagline">Task & Earn - Your Gateway to Earning Money Online!</p>

				</div>

				
				<div class="col-12 col-md-8 col-lg-6 col-xl-4 order-3 order-md-3 order-lg-1 order-xl-2">
					<div class="row">
						<div class="col-12">
							<h6 class="footer__title">Features & Benefits</h6>
						</div>

						<div class="col-6">
							<div class="footer__nav">
								<a href="#">Task Variety</a>
								<a href="#">User-Friendly Interface</a>
								<a href="#">Earning Potential</a>

							</div>
						</div>

						<div class="col-6">
							<div class="footer__nav">
								<a href="/">Referral Program</a>
								<a href="/">Instant Withdrawals</a>
								<a href="/">Progress Tracking</a>
							
							</div>
						</div>
					</div>
				</div>

				<div class="col-6 col-md-4 col-lg-3 col-xl-2 order-2 order-md-4 order-lg-3 order-xl-4">
					<h6 class="footer__title">Support</h6>
					<div class="footer__nav">
						<a href="/">Help center</a>
						
						<a href="{{route('privacy')}}">Privacy policy</a>
						<a href="{{route('tos')}}">Terms & conditions</a>
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-12">
					<div class="footer__content">
						<div class="footer__social">
							<a href="{{ setting()['facebook'] ?? ''  }}" target="_blank"><i class="fa-brands fa-facebook-square"></i></a>
							<a href="{{ setting()['instagram'] ?? ''  }}" target="_blank"><i class="fa-brands fa-instagram"></i></a>
							<a href="{{ setting()['youtube'] ?? ''  }}" target="_blank"><i class="fa-brands fa-youtube"></i></a>
							<a href="{{ setting()['tiktok'] ?? ''  }}" target="_blank"><i class="fa-brands fa-tiktok"></i></a>
						</div>

						<small class="footer__copyright"> {{ setting()['copyright'] ?? ''  }}</small>
					</div>
				</div>
			</div>
		</div>
	</footer>
    
	<!-- end footer -->
<!-- model -->
<div id="myModal" style="z-index:10000" class="modal fade">
   <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-body">
            <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                    <img src="{{asset('uploads/cms/offer1.jpeg')}}" class="d-block w-100 h-100" alt="offer">
                    </div>
                    <div class="carousel-item">
                    <img src="{{asset('uploads/cms/offer.jpg')}}" class="d-block w-100" alt="offer">
                    </div>
                    
                </div>
                <button class="carousel-control-prev " type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden ">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
                </div>
            
              
        </div>
    </div>
</div>

<!-- end model -->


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
	<script src="https://www.youtube.com/iframe_api"></script>
	<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
	<script src='https://www.google.com/recaptcha/api.js'></script>
	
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


    @yield("js")

</body>

</html>