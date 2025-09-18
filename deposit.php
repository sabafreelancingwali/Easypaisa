<?php
include 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $amount = floatval($_POST['amount']);
    $pin = $_POST['pin'];

    // Verify PIN
    $sql = "SELECT pin FROM users WHERE id = $user_id";
    $hashed_pin = $conn->query($sql)->fetch_assoc()['pin'];
    if (password_verify($pin, $hashed_pin)) {
        // Update balance
        $update = "UPDATE users SET balance = balance + $amount WHERE id = $user_id";
        $conn->query($update);

        // Log transaction
        $ip = $_SERVER['REMOTE_ADDR'];
        $device = $_SERVER['HTTP_USER_AGENT'];
        $insert = "INSERT INTO transactions (user_id, type, amount, description, ip_address, device_info) 
                   VALUES ($user_id, 'deposit', $amount, 'Deposit via bank', '$ip', '$device')";
        $conn->query($insert);

        // Basic fraud check (example: if amount > 10000, flag but for now, skip advanced)
        echo "<script>alert('Deposit successful!'); window.location.href = 'dashboard.php';</script>";
    } else {
        echo "<script>alert('Invalid PIN.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deposit - EasyPay</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-container { background-color: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 400px; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        button { background-color: #00a884; color: white; padding: 10px; border: none; border-radius: 5px; cursor: pointer; width: 100%; }
        button:hover { background-color: #008f6e; }
        a { text-align: center; display: block; margin-top: 10px; color: #00a884; text-decoration: none; }
        @media (max-width: 768px) { .form-container { width: 90%; } }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Deposit Funds</h2>
        <form method="POST">
            <input type="number" name="amount" placeholder="Amount" required min="1">
            <input type="password" name="pin" placeholder="PIN" required maxlength="4">
            <button type="submit">Deposit</button>
        </form>
        <a href="dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>