<?php
session_start();

// Destroy all session variables
$_SESSION = [];

// Destroy the session
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout</title>
    <style>
        /* Responsive CSS untuk semua saiz skrin */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .logout-container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            text-align: center;
            max-width: 500px;
            width: 100%;
        }
        
        .logout-icon {
            font-size: 60px;
            color: #764ba2;
            margin-bottom: 20px;
        }
        
        h1 {
            color: #333;
            margin-bottom: 15px;
            font-size: 28px;
        }
        
        p {
            color: #666;
            margin-bottom: 25px;
            line-height: 1.6;
            font-size: 16px;
        }
        
        .loading-spinner {
            width: 40px;
            height: 40px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid #764ba2;
            border-radius: 50%;
            margin: 20px auto;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .redirect-message {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
            border-left: 4px solid #764ba2;
        }
        
        /* Media Queries untuk responsive design */
        
        /* Tablet (768px ke bawah) */
        @media (max-width: 768px) {
            .logout-container {
                padding: 30px;
                margin: 20px;
            }
            
            h1 {
                font-size: 24px;
            }
            
            .logout-icon {
                font-size: 50px;
            }
        }
        
        /* Phone (480px ke bawah) */
        @media (max-width: 480px) {
            body {
                padding: 15px;
            }
            
            .logout-container {
                padding: 25px 20px;
                margin: 10px;
            }
            
            h1 {
                font-size: 22px;
            }
            
            p {
                font-size: 14px;
            }
            
            .logout-icon {
                font-size: 45px;
            }
            
            .redirect-message {
                font-size: 14px;
                padding: 12px;
            }
        }
        
        /* Sangat kecil (360px ke bawah) */
        @media (max-width: 360px) {
            .logout-container {
                padding: 20px 15px;
            }
            
            h1 {
                font-size: 20px;
            }
            
            .logout-icon {
                font-size: 40px;
            }
        }
    </style>
</head>
<body>
    <div class="logout-container">
        <div class="logout-icon">👋</div>
        <h1>Logging Out</h1>
        <p>You have been successfully logged out. You will be redirected to the homepage shortly.</p>
        
        <div class="loading-spinner"></div>
        
        <div class="redirect-message">
            If you are not redirected automatically, 
            <a href="index.php" style="color: #764ba2; font-weight: bold;">click here</a> 
            to go to the homepage.
        </div>
    </div>
    
    <script>
        // Auto redirect selepas 3 saat
        setTimeout(function() {
            window.location.href = 'index.php';
        }, 3000);
        
        // Optional: Countdown display
        let countdown = 3;
        const countdownElement = document.createElement('p');
        countdownElement.style.marginTop = '10px';
        countdownElement.style.color = '#764ba2';
        countdownElement.style.fontWeight = 'bold';
        countdownElement.innerHTML = `Redirecting in <span id="countdown">${countdown}</span> seconds...`;
        
        document.querySelector('.redirect-message').appendChild(countdownElement);
        
        const countdownInterval = setInterval(function() {
            countdown--;
            document.getElementById('countdown').textContent = countdown;
            
            if (countdown <= 0) {
                clearInterval(countdownInterval);
            }
        }, 1000);
    </script>
</body>
</html>