<?php
include 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}
$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM transactions WHERE user_id = $user_id ORDER BY timestamp DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction History - EasyPay</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px; }
        table { width: 100%; border-collapse: collapse; background-color: white; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #00a884; color: white; }
        tr:hover { background-color: #f1f1f1; }
        a { display: block; text-align: center; margin-top: 20px; color: #00a884; text-decoration: none; }
        @media (max-width: 768px) { table { font-size: 0.8em; } }
    </style>
</head>
<body>
    <h2>Transaction History</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Type</th>
            <th>Amount</th>
            <th>Description</th>
            <th>Date</th>
        </tr>
        <?php if ($result->num_rows > 0) { while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo ucfirst(str_replace('_', ' ', $row['type'])); ?></td>
            <td>$<?php echo number_format($row['amount'], 2); ?></td>
            <td><?php echo $row['description']; ?></td>
            <td><?php echo $row['timestamp']; ?></td>
        </tr>
        <?php } } else { echo "<tr><td colspan='5'>No transactions found.</td></tr>"; } ?>
    </table>
    <a href="dashboard.php">Back to Dashboard</a>
</body>
</html>