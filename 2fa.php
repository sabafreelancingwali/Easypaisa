<?php
include 'db.php';
session_start();

if (!isset($_SESSION['temp_user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $code = mysqli_real_escape_string($conn, $_POST['code']);
    $user_id = $_SESSION['temp_user_id'];

    $sql = "SELECT * FROM twofa_codes WHERE user_id = $user_id AND code = '$code' AND expiry > NOW()";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $_SESSION['user_id'] = $user_id;
        unset($_SESSION['temp_user_id']);
        $conn->query("DELETE FROM twofa_codes WHERE user_id = $user_id");  // Clear code
        echo "<script>window.location.href = 'dashboard.php';</script>";
    } else {
        echo "<script>alert('Invalid or expired code.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2FA Verification - EasyPay</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-container { background-color: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 400px; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        button { background-color: #00a884; color: white; padding: 10px; border: none; border-radius: 5px; cursor: pointer; width: 100%; }
        button:hover { background-color: #008f6e; }
        @media (max-width: 768px) { .form-container { width: 90%; } }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Enter 2FA Code</h2>
        <form method="POST">
            <input type="text" name="code" placeholder="6-Digit Code" required maxlength="6">
            <button type="submit">Verify</button>
        </form>
    </div>
</body>
</html>