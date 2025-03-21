@extends('front.front-layout')
@section('title','Privacy')
@section('content')

<!--banner start-->
<div class="hero-banner creative-banner blog-banner text-center" id="home">
    <div class="hero-text ">
        <div class="container">
            <div class="row ">
                <div class="col-md-12">
                    <h4 class="hero-title text-light mb-0" >Privacy Policy</h4>
                </div>

            </div>
        </div>
    </div>
</div>
<!--banner end-->

<section class="section-gap">
    <div class="container">
	{!! setting()['privacy'] ?? '' !!}

    </div>

</section>
@endsection