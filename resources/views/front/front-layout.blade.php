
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
    <script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '1007464864781903');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=1007464864781903&ev=PageView&noscript=1"
/></noscript>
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
                        <li><a href="{{route('merchant.tos')}}">Merchant TOS</a></li>
                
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
            <li data-target="#carouselExampleIndicators" data-slide-to="6"></li>
            <li data-target="#carouselExampleIndicators" data-slide-to="7"></li>
            <li data-target="#carouselExampleIndicators" data-slide-to="8"></li>
        </ol>
            <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="{{asset('front/images/offers/offer111.png')}}" class="d-block w-100 h-100" alt="reward">
                    </div>
                    <div class="carousel-item ">
                        <img src="{{asset('front/images/offers/offer22.png')}}" class="d-block w-100 h-100" alt="reward">
                    </div>
                    <div class="carousel-item ">
                        <img src="{{asset('front/images/offers/offer11.jpg')}}" class="d-block w-100 h-100" alt="reward">
                    </div>
                    <div class="carousel-item ">
                        <img src="{{asset('front/images/offers/offer22.jpg')}}" class="d-block w-100 h-100" alt="reward">
                    </div>
                    <div class="carousel-item ">
                        <img src="{{asset('front/images/offers/offer33.png')}}" class="d-block w-100 h-100" alt="reward">
                    </div>
                    <div class="carousel-item ">
                        <img src="{{asset('front/images/offers/offer1.png')}}" class="d-block w-100 h-100" alt="reward">
                    </div>
                    <div class="carousel-item ">
                        <img src="{{asset('front/images/offers/offer2.png')}}" class="d-block w-100 h-100" alt="reward">
                    </div>
                    <div class="carousel-item ">
                        <img src="{{asset('front/images/offers/offer3.png')}}" class="d-block w-100 h-100" alt="reward">
                    </div>
                    <div class="carousel-item ">
                        <img src="{{asset('front/images/offers/offer4.png')}}" class="d-block w-100 h-100" alt="reward">
                    </div>
                    <div class="carousel-item ">
                        <img src="{{asset('front/images/offers/offer5.png')}}" class="d-block w-100 h-100" alt="reward">
                    </div>
                    <div class="carousel-item ">
                        <img src="{{asset('front/images/offers/offer6.png')}}" class="d-block w-100 h-100" alt="reward">
                    </div>
                   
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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="{{asset('front/assets/vendor/wow.min.js')}}"></script>
<script src="{{asset('front/assets/vendor/jquery.easing.min.js')}}"></script>
<script src="{{asset('front/assets/vendor/owl/owl.carousel.min.js')}}"></script>
<script src="{{asset('front/assets/vendor/jquery.countdown.min.js')}}"></script>
<script src="{{asset('front/assets/vendor/magnific-popup/jquery.magnific-popup.min.js')}}"></script>
<script type="text/javascript" src="{{asset('front/assets/vendor/contact-form/form-validator.min.js')}}"></script>
<script type="text/javascript" src="{{asset('front/assets/vendor/contact-form/contact-form-script.js')}}"></script>
<script src="{{asset('front/assets/js/scripts.js')}}"></script>
<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4974153424799304"
     crossorigin="anonymous"></script>
@yield("js")
<script type="text/javascript">window.$crisp=[];window.CRISP_WEBSITE_ID="2d2c2209-5d57-4994-920e-c4fe25a7dcdd";(function(){d=document;s=d.createElement("script");s.src="https://client.crisp.chat/l.js";s.async=1;d.getElementsByTagName("head")[0].appendChild(s);})();</script>
<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4974153424799304"
     crossorigin="anonymous"></script>
<ins class="adsbygoogle"
     style="display:block"
     data-ad-format="autorelaxed"
     data-ad-client="ca-pub-4974153424799304"
     data-ad-slot="9082528888"></ins>
<script>
     (adsbygoogle = window.adsbygoogle || []).push({});
</script>
<script async custom-element="amp-ad" src="https://cdn.ampproject.org/v0/amp-ad-0.1.js"></script>
<amp-ad width="100vw" height="320"
     type="adsense"
     data-ad-client="ca-pub-4974153424799304"
     data-ad-slot="9082528888"
     data-auto-format="mcrspv"
     data-full-width="">
  <div overflow=""></div>
</amp-ad>
</body>
</html>