<?php
include 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE phone = '$phone'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            // Generate 2FA code (for demo, 6-digit random)
            $code = sprintf("%06d", rand(0, 999999));
            $expiry = date('Y-m-d H:i:s', strtotime('+5 minutes'));
            $user_id = $user['id'];

            // Store in DB
            $delete_old = "DELETE FROM twofa_codes WHERE user_id = $user_id";
            $conn->query($delete_old);
            $insert_code = "INSERT INTO twofa_codes (user_id, code, expiry) VALUES ($user_id, '$code', '$expiry')";
            $conn->query($insert_code);

            // For demo, echo the code (in real, send email/SMS)
            echo "<script>alert('2FA Code (demo): $code');</script>";

            $_SESSION['temp_user_id'] = $user_id;  // Temp for 2FA
            echo "<script>window.location.href = '2fa.php';</script>";
        } else {
            echo "<script>alert('Invalid password.');</script>";
        }
    } else {
        echo "<script>alert('No user found.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - EasyPay</title>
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
        <h2>Login</h2>
        <form method="POST">
            <input type="text" name="phone" placeholder="Phone Number" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <a href="signup.php">Don't have an account? Sign Up</a>
        <a href="index.php">Back to Home</a>
    </div>
</body>
</html>