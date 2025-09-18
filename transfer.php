<?php
include 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $to_phone = mysqli_real_escape_string($conn, $_POST['to_phone']);
    $amount = floatval($_POST['amount']);
    $pin = $_POST['pin'];

    $sql_sender = "SELECT pin, balance FROM users WHERE id = $user_id";
    $sender = $conn->query($sql_sender)->fetch_assoc();

    $sql_receiver = "SELECT id FROM users WHERE phone = '$to_phone'";
    $result = $conn->query($sql_receiver);
    if ($result->num_rows > 0 && password_verify($pin, $sender['pin']) && $amount <= $sender['balance']) {
        $to_user_id = $result->fetch_assoc()['id'];

        // Update balances
        $conn->query("UPDATE users SET balance = balance - $amount WHERE id = $user_id");
        $conn->query("UPDATE users SET balance = balance + $amount WHERE id = $to_user_id");

        // Log for sender
        $ip = $_SERVER['REMOTE_ADDR'];
        $device = $_SERVER['HTTP_USER_AGENT'];
        $insert_send = "INSERT INTO transactions (user_id, type, amount, to_user_id, description, ip_address, device_info) 
                        VALUES ($user_id, 'transfer_send', $amount, $to_user_id, 'Transfer to $to_phone', '$ip', '$device')";
        $conn->query($insert_send);

        // Log for receiver
        $insert_receive = "INSERT INTO transactions (user_id, type, amount, from_user_id, description, ip_address, device_info) 
                           VALUES ($to_user_id, 'transfer_receive', $amount, $user_id, 'Received from sender', '$ip', '$device')";
        $conn->query($insert_receive);

        echo "<script>alert('Transfer successful!'); window.location.href = 'dashboard.php';</script>";
    } else {
        echo "<script>alert('Invalid PIN, insufficient balance, or receiver not found.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transfer - EasyPay</title>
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
        <h2>Transfer Funds</h2>
        <form method="POST">
            <input type="text" name="to_phone" placeholder="Receiver Phone" required>
            <input type="number" name="amount" placeholder="Amount" required min="1">
            <input type="password" name="pin" placeholder="PIN" required maxlength="4">
            <button type="submit">Transfer</button>
        </form>
        <a href="dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>