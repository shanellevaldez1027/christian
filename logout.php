<?php
session_start();
session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Logged Out</title>
    <meta http-equiv="refresh" content="3;url=login.php">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .box {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            text-align: center;
            width: 400px;
        }
        h2 {
            color: #333;
            margin-bottom: 20px;
        }
        p {
            font-size: 14px;
            color: gray;
        }
        a {
            display: inline-block;
            text-decoration: none;
            background: #667eea;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            transition: 0.3s;
        }
        a:hover {
            background: #5563c1;
        }
    </style>
</head>
<body>
    <div class="box">
        <h2>You’ve been logged out ✅</h2>
        <p>Redirecting you to login in <strong>3 seconds</strong>...</p>
        <a href="login.php">Go to Login Now</a>
    </div>
</body>
</html>
