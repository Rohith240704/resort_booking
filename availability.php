<?php
include 'db.php';

// Define total rooms and prices per room type
$total_rooms = [
    'Standard' => ['count' => 15, 'price' => 2000],
    'Deluxe'   => ['count' => 10, 'price' => 3500],
    'Suite'    => ['count' => 5,  'price' => 5000]
];

// Get total booked per room type from database
$result = $conn->query("SELECT room_type, COUNT(*) as total_booked FROM bookings GROUP BY room_type");

// Prepare booked data
$booked_data = [];
while ($row = $result->fetch_assoc()) {
    $booked_data[$row['room_type']] = $row['total_booked'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Room Availability</title>
    <style>
        table {
            border-collapse: collapse;
            width: 70%;
            margin: auto;
        }
        th, td {
            border: 1px solid #444;
            padding: 10px;
            text-align: center;
        }
        h2 {
            text-align: center;
        }
    </style>
</head>
<body>
    <h2>Room Availability</h2>
    <table>
        <tr>
            <th>Room Type</th>
            <th>Total Rooms</th>
            <th>Total Booked</th>
            <th>Available</th>
            <th>Room Price (INR)</th>
        </tr>
        <?php foreach ($total_rooms as $type => $data): 
            $total = $data['count'];
            $price = $data['price'];
            $booked = isset($booked_data[$type]) ? $booked_data[$type] : 0;
            $available = $total - $booked;
        ?>
        <tr>
            <td><?= $type ?></td>
            <td><?= $total ?></td>
            <td><?= $booked ?></td>
            <td><?= $available ?></td>
            <td>₹<?= number_format($price) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
