@extends('front.front-layout')
@section('title','earning')
@section('content')

<!-- leaderboard -->
<section class="section section--first">
		<!-- section head -->
		<div class="section__head">
			<div class="container">
				<div class="row">
					<!-- breadcrumb -->
					<div class="col-12">
						<ul class="breadcrumbs">
							<li class="breadcrumbs__item"><a href="index.html">Home</a></li>
							<li class="breadcrumbs__item breadcrumbs__item--active">Leaderboard</li>
						</ul>
					</div>
					<!-- end breadcrumb -->

					<!-- section title -->
					<div class="col-12">
						<div class="section__title section__title--left section__title--page">
							<h1>Earn More Diamond <small class="text-danger">({{Auth::user()->username}})</small></h1>
						</div>
					</div>
					<!-- end section title -->
				</div>
			</div>

			<!-- bg animation -->
			<div id="canvas2" class="section__canvas"></div>
			<!-- end bg animation -->
		</div>
		<!-- end section head -->

		<div class="container">
			<!-- leaderboard -->
			<div class="row">
				<div class="col-12">
					<div class="ranking ranking--leaderboard">
                       <h3 class="text-white">Task List</h3>
						<table class="ranking__table">
							<tbody>
								<tr>
									<td>
										<div class="ranking__head">
											<a href="#" class="ranking__cover">
												<img src="{{asset('front/img/games/1.png')}}" alt="">
											</a>
											<a class="ranking__name" href="#">Tank Metaverse <br>    <img width="20" height="20" src="{{asset('front/diamond.png')}}" alt="diamond"> + 1</a> 
										</div>
									</td>
                                    
								</tr>
                                <tr>
									<td>
										<div class="ranking__head">
											<a href="#" class="ranking__cover">
												<img src="{{asset('front/img/games/1.png')}}" alt="">
											</a>
											<a class="ranking__name" href="#">Tank Metaverse <br>    <img width="20" height="20" src="{{asset('front/diamond.png')}}" alt="diamond"> + 1</a> 
										</div>
									</td>
                                    
								</tr>

                                <tr>
									<td>
										<div class="ranking__head">
											<a href="#" class="ranking__cover">
												<img src="{{asset('front/img/games/1.png')}}" alt="">
											</a>
											<a class="ranking__name" href="#">Tank Metaverse <br>    <img width="20" height="20" src="{{asset('front/diamond.png')}}" alt="diamond"> + 1</a> 
										</div>
									</td>
                                    
								</tr>
                                <tr>
									<td>
										<div class="ranking__head">
											<a href="#" class="ranking__cover">
												<img src="{{asset('front/img/games/1.png')}}" alt="">
											</a>
											<a class="ranking__name" href="#">Tank Metaverse <br>    <img width="20" height="20" src="{{asset('front/diamond.png')}}" alt="diamond"> + 1</a> 
										</div>
									</td>
                                    
								</tr>
							</tbody>
						</table>
					</div>
				</div>
			</div>
			<!-- end leaderboard -->

			
		</div>
	</section>
	<!-- end leaderboard -->
@endsection