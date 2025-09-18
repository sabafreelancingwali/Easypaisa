<?php
include 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id = $user_id";
$user = $conn->query($sql)->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - EasyPay</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; }
        nav { background-color: #00a884; color: white; padding: 10px; }
        nav ul { list-style: none; display: flex; justify-content: space-around; margin: 0; padding: 0; }
        nav a { color: white; text-decoration: none; padding: 10px; }
        nav a:hover { background-color: #008f6e; }
        .container { max-width: 1200px; margin: 20px auto; padding: 20px; }
        .balance { background-color: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); text-align: center; font-size: 1.5em; }
        @media (max-width: 768px) { nav ul { flex-direction: column; } }
    </style>
</head>
<body>
    <nav>
        <ul>
            <li><a href="deposit.php">Deposit</a></li>
            <li><a href="withdraw.php">Withdraw</a></li>
            <li><a href="transfer.php">Transfer</a></li>
            <li><a href="billpay.php">Bill Pay</a></li>
            <li><a href="history.php">History</a></li>
            <li><a href="settings.php">Settings</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>
    <div class="container">
        <div class="balance">
            <h2>Welcome, <?php echo $user['username']; ?></h2>
            <p>Your Balance: $<?php echo number_format($user['balance'], 2); ?></p>
        </div>
    </div>
</body>
</html>