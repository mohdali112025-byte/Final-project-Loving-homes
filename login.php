<?php
session_start();

// Redirect to admin page if already logged in
if (isset($_SESSION['loggedin'])) {
    header("Location: admin-bookings.php");
    exit;
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['password'] === 'paw123') {
        $_SESSION['loggedin'] = true;
        header("Location: admin-bookings.php");
        exit;
    } else {
        $error = "Invalid password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login - Loving Homes</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: #3a4a5a; /* same as header/nav */
            font-family: Arial, sans-serif;
            color: #eee;
        }
        .login-container {
            max-width: 400px;
            margin: 120px auto;
            padding: 30px;
            background: #4a5568; /* main content background */
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }
        .login-container h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #fff;
        }
        .login-container .form-group {
            margin-bottom: 15px;
        }
        .login-container label {
            display: block;
            margin-bottom: 5px;
            color: #ccc;
        }
        .login-container input[type="password"] {
            width: 100%;
            padding: 10px;
            border-radius: 4px;
            border: 1px solid #666;
            background: #5a6678;
            color: #fff;
        }
        .login-container button {
            width: 100%;
            padding: 10px;
            background: #18bc9c; /* accent button color */
            border: none;
            border-radius: 4px;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
        }
        .login-container button:hover {
            background: #15a589;
        }
        .login-container .error {
            color: #ff6b6b;
            text-align: center;
            margin-bottom: 10px;
        }
        .logo {
            display: flex;
            justify-content: center;
            align-items: center;   /* vertical alignment */
            gap: 10px;             /* space between image and text */
        }

            .logo img {
            height: 40px;          /* adjust as needed */
            width: auto;
        }

        .hint {
            text-align: center;
            color: #ccc;
            font-size: 0.9em;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="login-container">
    <h2><div class="logo"><img src="logo 3.png" alt="" srcset="">Loving Homes</div></h2>

    <?php if (isset($error)) : ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Password:</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit">Login</button>
    </form>

    <div class="hint">Hint: paw123</div>
</div>

</body>
</html>

