<?php
include 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_pin = password_hash($_POST['new_pin'], PASSWORD_DEFAULT);
    $old_pin = $_POST['old_pin'];

    $sql = "SELECT pin FROM users WHERE id = $user_id";
    $old_hashed = $conn->query($sql)->fetch_assoc()['pin'];
    if (password_verify($old_pin, $old_hashed)) {
        $update = "UPDATE users SET pin = '$new_pin' WHERE id = $user_id";
        $conn->query($update);
        echo "<script>alert('PIN updated successfully!');</script>";
    } else {
        echo "<script>alert('Invalid old PIN.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - EasyPay</title>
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
        <h2>Account Settings</h2>
        <form method="POST">
            <h3>Reset PIN</h3>
            <input type="password" name="old_pin" placeholder="Old PIN" required maxlength="4">
            <input type="password" name="new_pin" placeholder="New PIN" required maxlength="4">
            <button type="submit">Update PIN</button>
        </form>
        <a href="dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>