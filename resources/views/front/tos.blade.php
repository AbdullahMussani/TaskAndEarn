@extends('front.front-layout')
@section('title','Terms & Condition')
@section('content')
<!--banner start-->
<div class="hero-banner creative-banner blog-banner text-center" id="home">
    <div class="hero-text ">
        <div class="container">
            <div class="row ">
                <div class="col-md-12">
                    <h4 class="hero-title text-light mb-0" >Terms & Condition</h4>
                </div>

            </div>
        </div>
    </div>
</div>
<!--banner end-->

<section class="section-gap">
    <div class="container">
	{!! setting()['tos'] ?? '' !!}
	</div>
</section>
@endsection