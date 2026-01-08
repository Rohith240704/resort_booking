<?php
session_start();
include 'db.php';
if ($_SESSION['role'] !== 'admin') {
    header("Location: login.html");
    exit;
}
$result = $conn->query("SELECT * FROM bookings");
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Admin Panel</title>
</head>
<body>
    <h2>Welcome Admin</h2>
    <h3>All Bookings</h3>
    <table>
        <tr><th>Name</th><th>Email</th><th>Room</th><th>Check-in</th><th>Check-out</th><th>Amount</th></tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['name'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['room_type'] ?></td>
            <td><?= $row['checkin'] ?></td>
            <td><?= $row['checkout'] ?></td>
             <td><?= $row['amount'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
