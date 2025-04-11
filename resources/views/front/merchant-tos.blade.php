@extends('front.front-layout')
@section('title','Merchant Terms & Conditions')
@section('content')

<!--banner start-->
<div class="hero-banner creative-banner blog-banner text-center" id="home">
    <div class="hero-text ">
        <div class="container">
            <div class="row ">
                <div class="col-md-12">
                    <h4 class="hero-title text-light mb-0" >Merchant Terms & Conditions</h4>
                </div>

            </div>
        </div>
    </div>
</div>
<!--banner end-->

<section class="section-gap">
    <div class="container">
	{!! setting()['merchant_tos'] ?? '' !!}

    </div>

</section>
@endsection