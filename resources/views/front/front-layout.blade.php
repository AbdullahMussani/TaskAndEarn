
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <meta name="description" content="Task & Earn - Your Gateway to Infinite Earnings Online!">
    <meta name="author" content="task and earn">
    <link rel="icon" type="image/png" href="https://taskandearn.sfo3.digitaloceanspaces.com/{{setting()['favicon'] ?? '' }}">
    <link href="http://fonts.googleapis.com/css?family=Montserrat:300,400,500,600,700,800" rel="stylesheet">
    <link href="http://fonts.googleapis.com/css?family=Roboto+Slab:300,400,700" rel="stylesheet">
    <link href="{{asset('front/assets/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
    <link href="{{asset('front/assets/vendor/font-awesome/css/font-awesome.min.css')}}" rel="stylesheet">
    <link href="{{asset('front/assets/vendor/bicon/css/bicon.min.css')}}" rel="stylesheet">
    <link href="{{asset('front/assets/vendor/animate.css')}}" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/brands.min.css" integrity="sha512-58P9Hy7II0YeXLv+iFiLCv1rtLW47xmiRpC1oFafeKNShp8V5bKV/ciVtYqbk2YfxXQMt58DjNfkXFOn62xE+g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="{{asset('front/assets/vendor/owl/assets/owl.carousel.min.css')}}" rel="stylesheet">
    <link href="{{asset('front/assets/vendor/magnific-popup/magnific-popup.css')}}" rel="stylesheet">
    <link href="{{asset('front/assets/css/main.css')}}" rel="stylesheet">
	<title>@yield('title') - {{ setting()['title_name'] ?? ''  }}</title>
    @yield("css")
</head>
<body class="">

<!--header start-->
<header class="app-header navbar-purple">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="navbar navbar-expand-md" id="mainNav">
                    <!--logo-->
                    <a class="navbar-brand mr-5" href="/">
                        <img class="" width="80px" height="80px" src="https://taskandearn.sfo3.digitaloceanspaces.com/{{setting()['logo'] ?? '' }}" alt=""/>
                    </a>
                    <!--logo-->

                    <!--responsive toggle icon-->
                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsExampleDefault" aria-controls="navbarsExampleDefault" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon">
                            <i class="fa fa-bars"> </i>
                        </span>
                    </button>
                    <!--responsive toggle icon-->

                    <!--nav link-->
                    <div class="collapse navbar-collapse" id="navbarsExampleDefault">
                        <ul class="navbar-nav ml-auto">
                            <li class="nav-item">
                                <a class="nav-link js-scroll-trigger" href="/">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link js-scroll-trigger" href="#about">About</a>
                            </li>
                           
                            <li class="nav-item">
                                <a class="nav-link js-scroll-trigger" href="#roadmap">Roadmap</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link js-scroll-trigger" href="#faq">Faq</a>
                            </li>
							<li class="nav-item pr-2">
                                <a class="nav-link btn btn-pill buy-token js-scroll-trigger " href="{{route('register')}}">Sign Up</a>
                            </li>
                            
                            <li class="nav-item">
                                <a class="nav-link btn btn-pill buy-token js-scroll-trigger" href="{{route('login')}}">Sign in</a>
                            </li>
                        </ul>
                    </div>
                    <!--nav link-->
                </nav>
            </div>
        </div>
    </div>
</header>
<!--header end-->
@yield('content')

<!--footer start-->
<footer class="app-footer">
    <div class="primary-footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 " >
                    <h4 class="text-uppercase">Task & Earn</h4>
                    <p>Your Gateway to Infinite Earnings Online!</p>
                    <p class="copyright"> {{ setting()['copyright'] ?? ''  }}</p>
                </div>
                <div class="col-md-4 mb-md-0 mb-3 " >
                    <h6 class="text-uppercase">Resources</h6>
                    <ul class="list-unstyled">
					
                        <li><a href="{{route('privacy')}}">Privacy policy</a></li>
                        <li><a href="{{route('tos')}}">Terms & conditions</a></li>
                
                    </ul>
                </div>
                <div class="col-md-4 " >
                    <h6 class="text-uppercase">About & Contacts</h6>
                    <ul class="list-unstyled">
                        <li><a href="#roadmap">Road Map</a></li>
                        <li><a href="#faq">Faq</a></li>
                        <li><a href="#about">About Us</a></li>
                   
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="secondary-footer text-md-left text-center">
        <div class="container">
            <div class="row">
                
                <div class="col-md-12 text-md-right " >
                    <div class="float-md-right  mb-md-0 mb-3">
                        <span class="sm-txt pr-2">Language:</span>
                        <div class="btn-group ">
                            <button type="button" class="btn-language dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                English
                            </button>
                            <div class="dropdown-menu dropdown-menu-right">
                                <button class="dropdown-item" type="button">English</button>
                               
                            </div>
                        </div>
                    </div>

                    <div class="social-links float-md-right">
                        <a href="{{ setting()['facebook'] ?? ''  }}"><i class="fa-brands fa-facebook"></i></a>
                        <a href="{{ setting()['instagram'] ?? ''  }}"><i class="fa-brands fa-instagram"></i></a>
                        <a href="{{ setting()['youtube'] ?? ''  }}"><i class="fa-brands fa-youtube"></i></a>
                        <a href="{{ setting()['tiktok'] ?? ''  }}"><i class="fa-brands fa-tiktok"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<!--footer end-->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-body">
		<div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
  <ol class="carousel-indicators">
    <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
    <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
    <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
	<li data-target="#carouselExampleIndicators" data-slide-to="3"></li>
	<li data-target="#carouselExampleIndicators" data-slide-to="4"></li>
	<li data-target="#carouselExampleIndicators" data-slide-to="5"></li>
  </ol>
  <div class="carousel-inner">
  	<div class="carousel-item active">
                    <img src="{{asset('front/images/offers/reward.jpeg')}}" class="d-block w-100 h-100" alt="reward">
                </div>
				<div class="carousel-item">
                    <img src="{{asset('front/images/offers/reward1.gif')}}" class="d-block w-100 h-100" alt="reward">
                </div>
				<div class="carousel-item">
                    <img src="{{asset('front/images/offers/reward2.gif')}}" class="d-block w-100 h-100" alt="reward">
                </div>
				<div class="carousel-item">
                    <img src="{{asset('front/images/offers/reward3.gif')}}" class="d-block w-100 h-100" alt="reward">
                </div>
				<div class="carousel-item">
                    <img src="{{asset('front/images/offers/reward4.gif')}}" class="d-block w-100 h-100" alt="reward">
                </div>
				<div class="carousel-item">
                    <img src="{{asset('front/images/offers/reward5.gif')}}" class="d-block w-100 h-100" alt="reward">
                </div>
				</div>
				
				</div>
        </div>
      </div>
    </div>
  </div>

<div class="modal fade" id="">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
	  <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
					<button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" class="active" aria-current="true" aria-label="Slide 2"></button>
					<button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" class="active" aria-current="true" aria-label="Slide 3"></button>
					<button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="3" class="active" aria-current="true" aria-label="Slide 4"></button>
					<button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="4" class="active" aria-current="true" aria-label="Slide 5"></button>
					<button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="5" class="active" aria-current="true" aria-label="Slide 6"></button>
                </div>
                <div class="carousel-inner">
				<div class="carousel-item active">
                    <img src="{{asset('front/images/offers/reward.jpeg')}}" class="d-block w-100 h-100" alt="reward">
                </div>
				<div class="carousel-item">
                    <img src="{{asset('front/images/offers/reward1.gif')}}" class="d-block w-100 h-100" alt="reward">
                </div>
				<div class="carousel-item">
                    <img src="{{asset('front/images/offers/reward2.gif')}}" class="d-block w-100 h-100" alt="reward">
                </div>
				<div class="carousel-item">
                    <img src="{{asset('front/images/offers/reward3.gif')}}" class="d-block w-100 h-100" alt="reward">
                </div>
				<div class="carousel-item">
                    <img src="{{asset('front/images/offers/reward4.gif')}}" class="d-block w-100 h-100" alt="reward">
                </div>
				<div class="carousel-item">
                    <img src="{{asset('front/images/offers/reward5.gif')}}" class="d-block w-100 h-100" alt="reward">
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
  </div>
</div>

<!--js initialized-->
<script src="{{asset('front/assets/vendor/jquery/jquery.min.js')}}"></script>
<script src="{{asset('front/assets/vendor/popper.min.js')}}"></script>
<script src="{{asset('front/assets/vendor/bootstrap/js/bootstrap.min.js')}}"></script>
<script src="{{asset('front/assets/vendor/wow.min.js')}}"></script>
<script src="{{asset('front/assets/vendor/jquery.easing.min.js')}}"></script>
<script src="{{asset('front/assets/vendor/owl/owl.carousel.min.js')}}"></script>
<script src="{{asset('front/assets/vendor/jquery.countdown.min.js')}}"></script>
<script src="{{asset('front/assets/vendor/magnific-popup/jquery.magnific-popup.min.js')}}"></script>
<script type="text/javascript" src="{{asset('front/assets/vendor/contact-form/form-validator.min.js')}}"></script>
<script type="text/javascript" src="{{asset('front/assets/vendor/contact-form/contact-form-script.js')}}"></script>
<script src="{{asset('front/assets/js/scripts.js')}}"></script>
@yield("js")
<script type="text/javascript">window.$crisp=[];window.CRISP_WEBSITE_ID="2d2c2209-5d57-4994-920e-c4fe25a7dcdd";(function(){d=document;s=d.createElement("script");s.src="https://client.crisp.chat/l.js";s.async=1;d.getElementsByTagName("head")[0].appendChild(s);})();</script>

</body>
</html>