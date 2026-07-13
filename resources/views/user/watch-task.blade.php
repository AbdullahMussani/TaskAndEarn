@extends('layouts.user')
@section('title', 'Watch Task')

@section('content')
    <div class="col-lg-10 col-md-9 px-4 py-4">

        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="javascript:history.back();" class="btn btn-outline-light btn-sm">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h3 class="text-white mb-0">Watch Task</h3>
        </div>

        <!-- Errors -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Task Card -->
        <div class="card-glow p-3 rounded-3" style="background-color:#121212; color:#fff;">
            <h5>
                <span class="badge bg-success">#{{ $task->id }}</span>
                {{ $task->title }}
            </h5>

            <!-- Timer Section -->
            <div id="watchBox" class="text-center my-4">
                <div class="timer-container d-flex flex-column align-items-center">
                    <div class="timer-circle mb-3" style="width:150px; height:150px;">
                        <svg width="100%" height="100%" viewBox="0 0 100 100">
                            <circle cx="50" cy="50" r="40" stroke-width="6" stroke="#333" fill="none" />
                            <circle cx="50" cy="50" r="40" stroke-width="6" stroke="#3fb6f4" fill="none"
                                style="stroke-dasharray: 251.327; stroke-dashoffset: 251.327;" />
                        </svg>
                        <div class="position-absolute fw-bold fs-4 text-white"
                            style="top:50%; left:50%; transform:translate(-50%,-50%);">
                            <span id="timer">{{ $time }}</span>
                        </div>
                    </div>
                </div>

                <!-- Video / Link -->
                <div class="mt-3">
                    @if ($task->task_type == 'video' || ($task->task_type == 'reel' && $task->social_media == 'youtube'))
                        <div id="player" class="ratio ratio-16x9"></div>
                    @else
                        <a class="btn btn-theme text-uppercase watchbtn" href="{{ $task->link }}" target="_blank">
                            Click Here & Complete Your Task
                        </a>
                    @endif
                </div>
            </div>

            <!-- Captcha Section -->
            <div id="inputcaptchahidden" class="mt-4 d-none">
                <form class="confirm-form"
                    action="{{ route('user.task.confirm', Crypt::encryptString($task->id . '|' . auth()->user()->id)) }}"
                    method="POST">
                    @csrf

                    @if ($task->code == 'yes')
                        <div class="form-group mb-3">
                            <label class="form-label">Watch {{ $task->task_type }} & Enter Code</label>
                            <input type="text" class="form-control bg-dark text-white border-secondary"
                                name="code_number" required>
                        </div>
                    @endif

                    <input type="hidden" name="taskId" value="{{ $task->id }}">
                    <input type="hidden" name="num1" id="cap_number_1" value="{{ $n1 }}">
                    <input type="hidden" name="num2" id="cap_number_2" value="{{ $n2 }}">
                    <input type="hidden" name="res" value="{{ encrypt($res) }}">

                    <div class="form-group">
                        <label class="text-info fw-bold">{{ $n1 }} + {{ $n2 }} =</label>
                        <input name="result" type="number" placeholder="Enter Answer" id="cap_result"
                            class="form-control bg-dark text-white border-secondary" required>
                    </div>

                    <div class="watch-complted mt-3"></div>

                    <div class="confirmbtn mt-3 text-center">
                        <button type="button" id="confirm" class="btn btn-outline-light w-100">Confirm</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        "use strict";
        document.addEventListener('contextmenu', function(e) {
            e.preventDefault();
            return;
        });

        (function($) {
            $('#cap_result').on('input', function() {
                var val1 = document.getElementById("cap_number_1").value;
                var val2 = document.getElementById("cap_number_2").value;
                var val3 = document.getElementById("cap_result").value;
                var confirmButton = document.getElementById("confirm");

                var sum = parseInt(+val1 + +val2);

                if (sum == val3) {
                    confirmButton.setAttribute('type', 'submit');
                    confirmButton.className = "btn btn-success";
                } else {
                    confirmButton.setAttribute('type', 'button');
                    confirmButton.className = "btn btn-danger";
                }
            });
        })(jQuery);
    </script>

    <script>
        // ✅ Global variables to track timer state
        let timerInterval = null;
        let isTimerStarted = false;
        let totalTime = 0;

        function startTimer() {
            // ✅ Agar timer pehle se chal raha hai to return karo
            if (isTimerStarted) {
                console.log('Timer already running');
                return;
            }

            isTimerStarted = true; // ✅ Flag set karo

            var time = $('#timer').text();
            var minutes = parseInt(time.split(':')[0]);
            var seconds = parseInt(time.split(':')[1]);

            // ✅ Total time calculate karo for circle animation
            totalTime = (minutes * 60) + seconds;

            // ✅ Clear any existing interval
            if (timerInterval) {
                clearInterval(timerInterval);
            }

            timerInterval = setInterval(function() {
                seconds--;
                if (seconds < 0) {
                    minutes--;
                    seconds = 59;
                }
                if (minutes < 0) {
                    minutes = 0;
                    seconds = 0;

                    clearInterval(timerInterval);
                    timerInterval = null;
                    isTimerStarted = false; // ✅ Reset flag

                    var watchBox = document.getElementById("watchBox");
                    watchBox.classList.add("d-none");

                    var captchaInputHidden = document.getElementById("inputcaptchahidden");
                    captchaInputHidden.classList.remove("d-none");

                    $('.watch-complted').html(`
                        <div class="mt-16 alert alert-success alert-dismissible fade show mb-10" role="alert">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M16.2806 9.21937C16.3504 9.28903 16.4057 9.37175 16.4434 9.46279C16.4812 9.55384 16.5006 9.65144 16.5006 9.75C16.5006 9.84856 16.4812 9.94616 16.4434 10.0372C16.4057 10.1283 16.3504 10.211 16.2806 10.2806L11.0306 15.5306C10.961 15.6004 10.8783 15.6557 10.7872 15.6934C10.6962 15.7312 10.5986 15.7506 10.5 15.7506C10.4014 15.7506 10.3038 15.7312 10.2128 15.6934C10.1218 15.6557 10.039 15.6004 9.96938 15.5306L7.71938 13.2806C7.57865 13.1399 7.49959 12.949 7.49959 12.75C7.49959 12.551 7.57865 12.3601 7.71938 12.2194C7.86011 12.0786 8.05098 11.9996 8.25 11.9996C8.44903 11.9996 8.6399 12.0786 8.78063 12.2194L10.5 13.9397L15.2194 9.21937C15.289 9.14964 15.3718 9.09432 15.4628 9.05658C15.5538 9.01884 15.6514 8.99941 15.75 8.99941C15.8486 8.99941 15.9462 9.01884 16.0372 9.05658C16.1283 9.09432 16.211 9.14964 16.2806 9.21937ZM21.75 12C21.75 13.9284 21.1782 15.8134 20.1068 17.4168C19.0355 19.0202 17.5127 20.2699 15.7312 21.0078C13.9496 21.7458 11.9892 21.9389 10.0979 21.5627C8.20656 21.1865 6.46928 20.2579 5.10571 18.8943C3.74215 17.5307 2.81355 15.7934 2.43735 13.9021C2.06114 12.0108 2.25422 10.0504 2.99218 8.26884C3.73013 6.48726 4.97982 4.96451 6.58319 3.89317C8.18657 2.82183 10.0716 2.25 12 2.25C14.585 2.25273 17.0634 3.28084 18.8913 5.10872C20.7192 6.93661 21.7473 9.41498 21.75 12ZM20.25 12C20.25 10.3683 19.7661 8.77325 18.8596 7.41655C17.9531 6.05984 16.6646 5.00242 15.1571 4.37799C13.6497 3.75357 11.9909 3.59019 10.3905 3.90852C8.79017 4.22685 7.32016 5.01259 6.16637 6.16637C5.01259 7.32015 4.22685 8.79016 3.90853 10.3905C3.5902 11.9908 3.75358 13.6496 4.378 15.1571C5.00242 16.6646 6.05984 17.9531 7.41655 18.8596C8.77326 19.7661 10.3683 20.25 12 20.25C14.1873 20.2475 16.2843 19.3775 17.8309 17.8309C19.3775 16.2843 20.2475 14.1873 20.25 12Z" fill="white"/>
                            </svg>
                            <span>Success!  Your watch time is complete!</span>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                                <i class="icon-close"></i>
                            </button>
                        </div>
                        <button type="submit" id="confirm" class="mt-16 btn btn-primary confirm-btn">
                            Confirm and add earnings
                        </button>
                    `);
                }

                $('#timer').text(minutes.toString().padStart(2, '0') + ':' + seconds.toString().padStart(2, '0'));
                updateCircle(minutes, seconds);
            }, 1000);
        }

        // Update the circle's stroke-dashoffset property
        function updateCircle(minutes, seconds) {
            var circle = $('.timer-circle svg circle:nth-child(2)');
            var dasharray = 251.327;
            var remainingSeconds = (minutes * 60) + seconds;
            // ✅ Fixed calculation using totalTime
            var dashoffset = dasharray - (remainingSeconds / totalTime) * dasharray;
            circle.css('stroke-dashoffset', dashoffset);
        }

        // ✅ Cleanup on page unload
        window.addEventListener('beforeunload', function() {
            if (timerInterval) {
                clearInterval(timerInterval);
            }
        });
    </script>

    <script>
        "use strict";

        document.addEventListener('contextmenu', function(e) {
            e.preventDefault();
            return;
        });

        // ✅ For non-YouTube tasks (link tasks)
        $('.watchbtn').click(function() {
            startTimer();
        });
    </script>

    <script>
        let player;
        let allowPause = false;

        function onYouTubeIframeAPIReady() {
            player = new YT.Player('player', {
                height: '360',
                width: '100%',
                videoId: '{{ $url }}',
                events: {
                    'onStateChange': onPlayerStateChange
                }
            });
        }

        function onPlayerStateChange(event) {
            // ✅ Sirf pehli baar PLAYING state mein timer start karo
            if (event.data == YT.PlayerState.PLAYING && !isTimerStarted) {
                startTimer();

                // ✅ Pause prevention timer
                setTimeout(function() {
                    allowPause = true;
                }, {{ $milisecond ?? 0 }});
            }

            // ✅ Prevent pause before allowed time
            if (event.data == YT.PlayerState.PAUSED && !allowPause) {
                player.playVideo();
            }
        }

        function replayVideo() {
            player.playVideo();
        }

        $(document).ready(function() {
            onYouTubeIframeAPIReady();
        });
    </script>
@endsection
