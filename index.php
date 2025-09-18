<?php
session_start();
if (isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'dashboard.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Easypaisa Clone - Homepage</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; color: #333; }
        header { background-color: #00a884; color: white; padding: 20px; text-align: center; }
        header h1 { margin: 0; font-size: 2.5em; }
        .container { max-width: 1200px; margin: 20px auto; padding: 20px; }
        .services { display: flex; flex-wrap: wrap; justify-content: space-around; }
        .service { background-color: white; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); padding: 20px; margin: 10px; width: 300px; text-align: center; transition: transform 0.3s; }
        .service:hover { transform: scale(1.05); }
        .service img { width: 100px; height: 100px; margin-bottom: 10px; } /* Assume icons, but use placeholders */
        .btn { background-color: #00a884; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; font-size: 1.2em; }
        .btn:hover { background-color: #008f6e; }
        footer { background-color: #00a884; color: white; text-align: center; padding: 10px; position: fixed; width: 100%; bottom: 0; }
        @media (max-width: 768px) { .service { width: 100%; } }
    </style>
</head>
<body>
    <header>
        <h1>Welcome to EasyPay - Your Digital Payment Solution</h1>
    </header>
    <div class="container">
        <section class="services">
            <div class="service">
                <img src="https://via.placeholder.com/100?text=Payments" alt="Payments">
                <h2>Digital Payments</h2>
                <p>Send and receive money securely.</p>
            </div>
            <div class="service">
                <img src="https://via.placeholder.com/100?text=Bills" alt="Bills">
                <h2>Bill Payments</h2>
                <p>Pay utilities, recharges, and more.</p>
            </div>
            <div class="service">
                <img src="https://via.placeholder.com/100?text=Transfers" alt="Transfers">
                <h2>Money Transfers</h2>
                <p>Transfer funds instantly.</p>
            </div>
        </section>
        <div style="text-align: center; margin-top: 20px;">
            <a href="signup.php" class="btn">Sign Up</a>
            <a href="login.php" class="btn" style="margin-left: 10px;">Login</a>
        </div>
    </div>
    <footer>&copy; 2025 EasyPay. All rights reserved.</footer>
</body>
</html>