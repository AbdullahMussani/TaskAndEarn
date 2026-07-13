<!DOCTYPE html>
<html lang="ur">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance Mode</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667EEA 0%, #764BA2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
        }
        .container {
            text-align: center;
            padding: 40px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            max-width: 600px;
            width: 90%;
        }
        .icon {
            font-size: 80px;
            margin-bottom: 20px;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        h1 {
            font-size: 2.5em;
            margin-bottom: 15px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }
        p {
            font-size: 1.2em;
            margin-bottom: 30px;
            opacity: 0.9;
        }
        .timer {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 30px 0;
        }
        .time-box {
            background: rgba(255, 255, 255, 0.2);
            padding: 20px;
            border-radius: 10px;
            min-width: 100px;
        }
        .time-value {
            font-size: 3em;
            font-weight: bold;
            display: block;
        }
        .time-label {
            font-size: 0.9em;
            opacity: 0.8;
            margin-top: 5px;
        }
        .footer {
            margin-top: 30px;
            font-size: 0.9em;
            opacity: 0.7;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="icon">Task and Earn</div>
        <h1>Maintenance Mode</h1>
        <p>We’re improving our website. We’ll be back soon!</p>
        <div class="timer">
            <div class="time-box">
                <span class="time-value" id="hours">00</span>
                <div class="time-label">Ghante</div>
            </div>
            <div class="time-box">
                <span class="time-value" id="minutes">00</span>
                <div class="time-label">Minute</div>
            </div>
            <div class="time-box">
                <span class="time-value" id="seconds">00</span>
                <div class="time-label">Seconds</div>
            </div>
        </div>
        <div class="footer">
            Thank you for your patience!
        </div>
    </div>
    <script>
        // Timer ki ending time ko store karne ke liye
        const STORAGE_KEY = 'maintenanceEndTime';
        const MAINTENANCE_DURATION = 3 * 60 * 60 * 1000; // 3 hours in milliseconds
        // End time get ya set karein
        function getEndTime() {
            let endTime = localStorage.getItem(STORAGE_KEY);
            if (!endTime) {
                // Agar pehli dafa hai, to naya end time set karein
                endTime = Date.now() + MAINTENANCE_DURATION;
                localStorage.setItem(STORAGE_KEY, endTime);
            }
            return parseInt(endTime);
        }
        function updateTimer() {
            const endTime = getEndTime();
            const now = Date.now();
            const timeLeft = endTime - now;
            if (timeLeft <= 0) {
                // Timer khatam ho gaya
                document.getElementById('hours').textContent = '00';
                document.getElementById('minutes').textContent = '00';
                document.getElementById('seconds').textContent = '00';
                // Optional: Timer khatam hone par redirect kar sakte hain
                // window.location.href = '/';
                return;
            }
            const hours = Math.floor(timeLeft / (1000 * 60 * 60));
            const minutes = Math.floor((timeLeft % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((timeLeft % (1000 * 60)) / 1000);
            document.getElementById('hours').textContent = String(hours).padStart(2, '0');
            document.getElementById('minutes').textContent = String(minutes).padStart(2, '0');
            document.getElementById('seconds').textContent = String(seconds).padStart(2, '0');
        }
        // Timer ko har second update karein
        updateTimer();
        setInterval(updateTimer, 1000);
    </script>
</body>
</html>