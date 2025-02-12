<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <title>Task & Earn</title>
    <link rel="icon" type="image/png" href="https://taskandearn.s3.us-east-1.amazonaws.com/{{setting()['favicon'] ?? '' }}" sizes="32x32">
    <link rel="apple-touch-icon" href="https://taskandearn.s3.us-east-1.amazonaws.com/{{setting()['favicon'] ?? '' }}">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.0.0/css/all.css" />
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
            <h1 class="mb-3">Coming Soon!</h1>

            <!-- Time Counter -->
            <h3 id="" class="border border-light my-4 p-4">Website Under Construction</h3>

            <p>We're working hard to finish the development of this site.</p>

          </div>
        </div>
      </div>
    </div>
  </header>
</body>
</html>