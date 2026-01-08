<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: login.html");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Welcome </h2>

     <form action="payment.php" method="POST">
        <h2>Room Booking</h2>
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>

        <select name="room_type" required>
            <option value="">Select Room Type</option>
            <option value="Standard">Standard - RS 3000</option>
            <option value="Deluxe">Deluxe - Rs 5000</option>
            <option value="Suite">Suite - Rs 8000</option>
        </select>

        <label>Select Check-in Date</label>
        <input type="date" name="checkin" required>
        <label>Select Check-out Date</label>
        <input type="date" name="checkout" required>

        <label>Room Cost</label>
        <select name="amount" required>
            <option value="">Select Amount</option>
            <option value="3000">Rs 3000 (Standard)</option>
            <option value="5000">Rs 5000 (Deluxe)</option>
            <option value="8000">Rs 8000 (Suite)</option>
        </select>

        <button type="submit">Proceed to Payment</button>
    </form>
</body>
</html>
