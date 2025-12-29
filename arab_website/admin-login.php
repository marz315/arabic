<?php
session_start();

// Secret combination - Ctrl+Shift+A lalu tekan Enter
$secret_combination = "admin123";

// Database connection dengan error handling
$conn = null;
try {
    $conn = mysqli_connect('localhost', 'root', '', 'arabic_sentence');
    if (!$conn) {
        die("Database connection failed: " . mysqli_connect_error());
    }
} catch (Exception $e) {
    die("Database error: " . $e->getMessage());
}

// Check if coming from secret combination
$from_secret = isset($_GET['secret']) && $_GET['secret'] === 'true';

// Initialize variables
$error = '';
$show_username_form = false;

if ($from_secret) {
    $_SESSION['combination_active'] = true;
    $show_username_form = true;
}

// Check if combination is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['combination']) && !isset($_SESSION['combination_active'])) {
        if ($_POST['combination'] === $secret_combination) {
            $_SESSION['combination_active'] = true;
            $show_username_form = true;
        } else {
            $error = "Kod rahsia salah!";
        }
    }
    
    // Check username login
    if (isset($_POST['username']) && isset($_SESSION['combination_active'])) {
        if ($conn) {
            $username = mysqli_real_escape_string($conn, $_POST['username']);
            
            // Check if username exists - FIXED QUERY
            $sql = "SELECT * FROM admin_users WHERE username = '$username'";
            $result = mysqli_query($conn, $sql);
            
            if ($result === false) {
                // Query failed
                $error = "Database query error: " . mysqli_error($conn);
                $show_username_form = true;
            } elseif (mysqli_num_rows($result) > 0) {
                // Username found
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username'] = $username;
                mysqli_close($conn);
                header('Location: admin-set-answers.php');
                exit();
            } else {
                // Username not found
                $error = "Username '{$username}' tidak ditemui!";
                $show_username_form = true;
            }
        } else {
            $error = "Database connection failed!";
        }
    }
}

// Don't close connection yet, might need it for form display
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Access</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Amiri&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Amiri', 'Tajawal', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            margin: 0;
            direction: rtl;
        }

        .admin-container {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            text-align: center;
            width: 100%;
            max-width: 500px;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .admin-title {
            font-size: 28px;
            margin-bottom: 30px;
            color: #2c3e50;
            font-family: 'Amiri', serif;
        }

        .form-group {
            margin-bottom: 25px;
        }

        input[type="text"] {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #ddd;
            border-radius: 50px;
            font-size: 16px;
            font-family: 'Amiri', serif;
            text-align: center;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .submit-btn {
            background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
            color: white;
            padding: 15px 40px;
            border: none;
            border-radius: 50px;
            font-size: 18px;
            font-family: 'Amiri', serif;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(46, 204, 113, 0.4);
            width: 100%;
            margin-top: 10px;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(46, 204, 113, 0.6);
        }

        .error-message {
            background: #fee;
            color: #c33;
            padding: 15px;
            border-radius: 10px;
            margin: 20px 0;
            border-right: 4px solid #c33;
            animation: shake 0.5s ease;
            display: <?php echo $error ? 'block' : 'none'; ?>;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }

        .back-btn {
            display: inline-block;
            margin-top: 25px;
            color: #667eea;
            text-decoration: none;
            font-size: 16px;
            transition: all 0.3s ease;
            padding: 10px 20px;
            border-radius: 25px;
            border: 2px solid #667eea;
        }

        .back-btn:hover {
            background: #667eea;
            color: white;
            transform: translateY(-3px);
        }

        .secret-hint {
            margin-top: 20px;
            color: #7f8c8d;
            font-size: 14px;
            font-style: italic;
            background: #f8f9fa;
            padding: 10px;
            border-radius: 10px;
            border-right: 3px solid #667eea;
        }

        .instruction {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 18px;
            line-height: 1.6;
        }
        
        .debug-info {
            background: #e8f4fd;
            padding: 10px;
            border-radius: 8px;
            margin-top: 15px;
            font-size: 12px;
            color: #2c3e50;
            text-align: left;
            direction: ltr;
            display: none; /* Hide by default */
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-title">🔐 Akses Admin</div>
        
        <?php if ($error): ?>
        <div class="error-message">
            <?php echo $error; ?>
            <?php if (strpos($error, 'Database') !== false): ?>
            <div class="debug-info">
                <strong>Debug Info:</strong><br>
                Database: <?php echo 'arabic_sentence'; ?><br>
                Table: admin_users<br>
                Username entered: <?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : 'none'; ?>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        
        <?php if (!$show_username_form): ?>
        <!-- Combination Form -->
        <div class="instruction">
            Masukkan kod rahsia untuk akses admin:
        </div>
        <form method="POST">
            <div class="form-group">
                <input type="text" name="combination" placeholder="Masukkan kod rahsia..." required autofocus>
            </div>
            <button type="submit" class="submit-btn">Teruskan</button>
        </form>
        <div class="secret-hint">
            Hint: Tekan <strong>Ctrl+Shift+A</strong> di halaman utama<br>
            Kod rahsia: <strong>admin123</strong>
        </div>
        <?php else: ?>
        <!-- Username Form -->
        <div class="instruction">
            Masukkan username admin:<br>
            <small style="color: #666;">Username default: <strong>admin</strong></small>
        </div>
        <form method="POST">
            <div class="form-group">
                <input type="text" name="username" placeholder="Masukkan username..." required autofocus value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : 'admin'; ?>">
            </div>
            <button type="submit" class="submit-btn">Log Masuk</button>
        </form>
        <?php endif; ?>
        
        <a href="index.php" class="back-btn">← Kembali ke Halaman Utama</a>
        
        <!-- Debug section for testing -->
        <?php if (isset($_GET['debug'])): ?>
        <div class="debug-info" style="display: block; margin-top: 20px;">
            <strong>Debug Mode:</strong><br>
            Database Connected: <?php echo $conn ? 'Yes' : 'No'; ?><br>
            Session Active: <?php echo isset($_SESSION['combination_active']) ? 'Yes' : 'No'; ?><br>
            Show Username Form: <?php echo $show_username_form ? 'Yes' : 'No'; ?><br>
            From Secret: <?php echo $from_secret ? 'Yes' : 'No'; ?>
        </div>
        <?php endif; ?>
    </div>
    
    <script>
        // Auto focus on input
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.querySelector('input[type="text"]');
            if (input) {
                input.focus();
                input.select();
            }
        });
        
        // Handle Enter key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                const form = document.querySelector('form');
                if (form) {
                    form.submit();
                }
            }
        });
    </script>
    
    <?php
    // Close connection
    if ($conn) {
        mysqli_close($conn);
    }
    ?>
</body>
</html>