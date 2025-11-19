<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <meta name="description" content="Task & Earn - Your Gateway to Infinite Earnings Online!">
    <meta name="author" content="task and earn">
    <title>Forgot Password - {{ setting()['title_name'] ?? ''  }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        @import url('https://fonts.cdnfonts.com/css/satoshi');

        body {
            background-color: black;
            min-height: 100vh;
            font-family: 'Satoshi', -apple-system, BlinkMacSystemFont, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }

        .forgot-password-container {
            background-color: rgb(38, 38, 38);
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            padding: 40px;
            width: 100%;
            max-width: 420px;
        }

        .header-container {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        h1 {
            font-size: 24px;
            font-weight: 700;
            margin: 0;
            color: rgb(157, 157, 157);
            flex-grow: 1;
            text-align: center;
        }

        .description {
            color: #fefefe;
            margin-bottom: 28px;
            text-align: left;
            font-size: 14px;
            font-weight: 400;
            line-height: 1.5;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #fefefe;
            font-size: 14px;
        }

        .mb-3 {
            margin-bottom: 16px; /* Gap between input and button */
        }

        input[type="email"] {
            width: 100%;
            height: 48px; /* Match button height */
            padding: 10px 14px;
            border: 1px solid rgb(60, 60, 60);
            border-radius: 8px;
            font-size: 15px;
            background-color: rgb(33, 33, 33);
            color: white;
            box-sizing: border-box;
        }

        input[type="email"]:focus {
            outline: none;
            border-color: rgb(5, 145, 215);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .submit-btn {
            background-color: rgb(5, 145, 215);
            color: white;
            border: none;
            border-radius: 8px;
            height: 48px; /* Same height as input */
            font-size: 15px;
            font-weight: 500;
            width: 100%;
            cursor: pointer;
            transition: all 0.2s;
        }

        .submit-btn:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        hr {
            height: 2px;
            border-width: 0;
            background-color: rgb(103, 103, 103);
            margin: 20px 0;
        }

        .back-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            background-color: rgb(49, 49, 49);
            border-radius: 8px;
            color: rgb(157, 157, 157);
            transition: all 0.2s;
            text-decoration: none;
        }

        .back-btn:hover {
            background-color: rgb(60, 60, 60);
            color: white;
        }
    </style>
</head>

<body>

    <div class="forgot-password-container">
        <div class="header-container">
            <a href="{{ url()->previous() }}" class="back-btn">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1>Forgot password?</h1>
            <div style="width: 32px;"></div>
        </div>

        <hr>

        <p class="description">
            No problem. Just let us know your email address and we'll email you a password reset
            link that will allow you to choose a new one.
        </p>

        
        <form method="POST" action="{{ route('password.email') }}">
                @csrf
            <div class="mb-3">
                <label for="email">Email</label>
                <input type="email" name="email" placeholder="Enter your email" class="form-control" :value="old('email')" required autofocus>
                  <x-input-error :messages="$errors->get('email')" class="mt-2 text-danger" />
            </div>

            <button type="submit" class="submit-btn">Send Link</button>
        </form>
    </div>

</body>

</html>
