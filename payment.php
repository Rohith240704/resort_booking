<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $_SESSION['booking'] = $_POST;
    $data = $_POST;
} else {
    echo "<script>alert('Invalid access.'); window.location.href='booking.html';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Confirm Payment</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="booking.php" method="POST">
        <h2>Confirm Your Booking & Payment</h2>
        <p><strong>Name:</strong> <?= htmlspecialchars($data['name']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($data['email']) ?></p>
        <p><strong>Room Type:</strong> <?= htmlspecialchars($data['room_type']) ?></p>
        <p><strong>Check-in:</strong> <?= htmlspecialchars($data['checkin']) ?></p>
        <p><strong>Check-out:</strong> <?= htmlspecialchars($data['checkout']) ?></p>
        <p><strong>Amount:</strong> ₹<?= htmlspecialchars($data['amount']) ?></p>

        <!-- Hidden fields to pass to booking.php -->
        <?php foreach ($data as $key => $value): ?>
            <input type="hidden" name="<?= htmlspecialchars($key) ?>" value="<?= htmlspecialchars($value) ?>">
        <?php endforeach; ?>

        <button type="submit">Pay Now</button>
    </form>
</body>
</html>
