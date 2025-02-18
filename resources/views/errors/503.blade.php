<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <title>Task & Earn</title>
    <!-- Font Awesome -->
    <link rel="apple-touch-icon" href="https://taskandearn.s3.us-east-1.amazonaws.com/{{setting()['favicon'] ?? '' }}">

    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.0.0/css/all.css" />
    <!-- Google Fonts Roboto -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" />
    <!-- MDB -->
    <link rel="stylesheet" href="{{asset('front/mdb.min.css')}}" />
</head>
<body>
  
  <!--Main Navigation-->
  <header>
    <!-- Intro settings -->
    <style>
      /* Default height for small devices */
      #intro {
        height: 600px;
        /* Margin to fix overlapping fixed navbar */
        margin-top: 0px;
      }
      @media (max-width: 991px) {
              #intro {
              /* Margin to fix overlapping fixed navbar */
              margin-top: 0px;
      	}
      }
    </style>


    <!-- Background image -->
    <div id="intro" class="p-0 text-center bg-image shadow-1-strong"
      style="background-image: url('https://mdbootstrap.com/img/new/slides/205.jpg');">
      <div class="mask" style="background-color: rgba(0, 0, 0, 0.7);">
        <div class="d-flex justify-content-center align-items-center h-100">
          <div class="text-white px-4" data-mdb-theme="dark">
          <div class="countdown" id="countdown" data-countdown-end="2024/09/13 12:00:00"></div>
            <h3 id="" class="border border-light my-4 p-4">Under Maintenance</h3>

            <p>We're currently performing maintenance. Please come back later.</p>
          </div>
        </div>
      </div>
    </div>
    <!-- Background image -->
  </header>
  <!--Main Navigation-->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  
	<script>
		// Set the countdown date
		var countdownDate = new Date("2025-02-18T15:20:59").getTime();
		
		// Update the countdown every second
		var x = setInterval(function() {
			var now = new Date().getTime();
			var distance = countdownDate - now;
			
			// Calculate the days, hours, minutes, and seconds
			var days = Math.floor(distance / (1000 * 60 * 60 * 24));
			var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
			var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
			var seconds = Math.floor((distance % (1000 * 60)) / 1000);
			
			// Display the countdown
			document.getElementById("countdown").innerHTML = days + "d " + hours + "h " + minutes + "m " + seconds + "s ";
			
			// If the countdown is over, redirect to the homepage
			if (distance < 0) {
				clearInterval(x);
				window.location.href = "/";
			}
		}, 1000);
	</script>
</body>
</html>