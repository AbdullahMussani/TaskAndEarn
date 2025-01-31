@extends('front.front-layout')
@section('title','Dashboard')
@section('css')
<style>

/* CSS */
.button-82-pushable {
  position: relative;
  border: none;
  background: transparent;
  padding: 0;
  cursor: pointer;
  outline-offset: 4px;
  transition: filter 250ms;
  user-select: none;
  -webkit-user-select: none;
  touch-action: manipulation;
}

.button-82-shadow {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  border-radius: 12px;
  background: hsl(0deg 0% 0% / 0.25);
  will-change: transform;
  transform: translateY(2px);
  transition:
    transform
    600ms
    cubic-bezier(.3, .7, .4, 1);
}

.button-82-edge {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  border-radius: 12px;
  background: linear-gradient(
    to left,
    hsl(340deg 100% 16%) 0%,
    hsl(340deg 100% 32%) 8%,
    hsl(340deg 100% 32%) 92%,
    hsl(340deg 100% 16%) 100%
  );
}

.button-82-front {
  display: block;
  position: relative;
  padding: 12px 27px;
  border-radius: 12px;
  font-size: 1.1rem;
  color: white;
  background: hsl(345deg 100% 47%);
  will-change: transform;
  transform: translateY(-4px);
  transition:
    transform
    600ms
    cubic-bezier(.3, .7, .4, 1);
}

@media (min-width: 768px) {
  .button-82-front {
    font-size: 1.25rem;
    padding: 12px 42px;
  }
}

.button-82-pushable:hover {
  filter: brightness(110%);
  -webkit-filter: brightness(110%);
}

.button-82-pushable:hover .button-82-front {
  transform: translateY(-6px);
  transition:
    transform
    250ms
    cubic-bezier(.3, .7, .4, 1.5);
}

.button-82-pushable:active .button-82-front {
  transform: translateY(-2px);
  transition: transform 34ms;
}

.button-82-pushable:hover .button-82-shadow {
  transform: translateY(4px);
  transition:
    transform
    250ms
    cubic-bezier(.3, .7, .4, 1.5);
}

.button-82-pushable:active .button-82-shadow {
  transform: translateY(1px);
  transition: transform 34ms;
}

.button-82-pushable:focus:not(:focus-visible) {
  outline: none;
}
</style>
@endsection
@section('content')
<section class="section section--first">
		<!-- section head -->
		<div class="section__head">
			<div class="container">
				<div class="row">
					<!-- breadcrumb -->
					<div class="col-12">
						<ul class="breadcrumbs">
							<li class="breadcrumbs__item"><a href="{{route('user.dashboard')}}">Dashboard</a></li>
							<li class="breadcrumbs__item breadcrumbs__item--active">Watch</li>
						</ul>
					</div>
					<!-- end breadcrumb -->

					<!-- section title -->
					<div class="col-12">
						<div class="section__title section__title--left section__title--page">
							<h1>{{$task->title}}</h1>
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
@if (count($errors) > 0)
    <div class="alert alert-danger mt-2">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<div class="card mt-4">
    <div class="card-body">
    <div id="" class="progress bg-success"  style="height:30px">
        <div class="progress-bar rounded-3 bg-danger" role="progressbar" id="myBar">0%</div>
    </div>
    <div class="active row">
       
        
        <div class="form-group mt-3">
        <a type="button" id="loading" class="btn btn-danger text-white btn-md disabled" > Task Duration {{$duration ?? ''}}S </a>

        </div>
    </div>
<center>
    <div class="mt-4">
  @if($task->task_type == 'video' || $task->task_type == 'reel' && $task->social_media == 'youtube')
  <center>
<div id="player">
</div>
</center>

  @else
  <a class="button-82-pushable watchbtn text-uppercase card_run" href="{{$task->link}}"  target="_blank">
  <span class="button-82-shadow"></span>
  <span class="button-82-edge"></span>
  <span class="button-82-front text">
  Click Here & Complete Your Task
  </span>
  </a>
@endif


    </div>
    </center>
    <div id="inputcaptchahidden" class="mt-4 d-none">
        <form  class="form-inline" action="{{route('user.task.confirm',$task->id)}}" method="POST">
            @csrf
            @if($task->code == 'yes')
            <div class="form-group">
                <label for="" class="form-label">Watch {{$task->task_type}} & Enter Code</label>
                <input type="text" class="form-control" name="code_number"  required id="">
            </div>
            @endif
            @if(config('services.recaptcha.key'))
                <div class="g-recaptcha"
                data-sitekey="{{config('services.recaptcha.key')}}">
                </div>
                @endif
                @if ($errors->has('g-recaptcha-response'))
                    <span class="help-block text-danger">
                    <strong>{{ $errors->first('g-recaptcha-response') }}</strong>
                </span>
            @endif
            <button type="submit" id="confirm" class="btn btn-success mt-3">@lang('Confirm Earn')</button>
        </form>
       
        </div>

    </div>
</div>

</div>

</section>

@endsection

@section('js')

<script>

let player;
let allowPause = false;

// This function will be called when the YouTube IFrame API is ready.
function onYouTubeIframeAPIReady() {
    player = new YT.Player('player', {
        height: '360',
        width: '100%',
        videoId: '{{$url}}', // Replace with the actual video ID
        events: {
            'onStateChange': onPlayerStateChange
        }
    });
}

// This function is called when the player's state changes.
function onPlayerStateChange(event) {
    if (event.data == YT.PlayerState.PLAYING) {
        // Allow pausing only after 20 seconds of playtime
        checkTimer();
        setTimeout(function() {
            allowPause = true;
        }, $milisecond);
    }

    if (event.data == YT.PlayerState.PAUSED && !allowPause) {
        // If user tries to pause before 20 seconds, resume playback
        player.playVideo();
    }

    // if (event.data === YT.PlayerState.ENDED) {

    //   replayVideo();
    // }
}

function replayVideo() {
    // Your replay logic goes here
   
    // Example: reload the video
    player.playVideo();
  }
// Using jQuery to load the player on document ready
$(document).ready(function () {
    // Initialize YouTube IFrame API
    onYouTubeIframeAPIReady();
});

$('.watchbtn').click(function(){
    checkTimer();
});
function checkTimer(){
  var elem = document.getElementById("myBar");
      var width = 0;

      var id = setInterval(frame, {{$duration * 10}});

      function frame() {
          if (width >= 100) {
              var confirmButton = document.getElementById("loading");
              confirmButton.remove();
              var captchaInputHidden =  document.getElementById("inputcaptchahidden");
              captchaInputHidden.classList.remove("d-none");
              clearInterval(id);

          }else {
              width++;
              elem.style.width = width + '%';
              elem.innerHTML = width + '%';
          }
      }
}
</script>
<script>
    $('.reload').click(function(){
        $.ajax({
            url: "{{ route('user.reload.captcha') }}",
            type: 'get',
          
            success:function(data){
              
                $('.captcha span').html(data.captcha);
            }
        });
    });
</script>
<script>
            "use strict";

            document.addEventListener('contextmenu', function(e) {
                e.preventDefault();
                return ;
            });

            (function ($) {
                $('#cap_result').on('input',function(){
                    var val1 = document.getElementById("cap_number_1").value;
                    var val2 = document.getElementById("cap_number_2").value;
                    var val3 = document.getElementById("cap_result").value;
                    var confirmButton = document.getElementById("confirm");

                    var sum = parseInt(+val1 + +val2);

                    if(sum==val3){
                        confirmButton.setAttribute('type', 'submit');
                        confirmButton.className = "btn btn-success";
                    }else{
                        confirmButton.setAttribute('type', 'button');
                        confirmButton.className = "btn btn-danger";
                    }
                });
               

              



            })(jQuery);

        




        </script>

@endsection