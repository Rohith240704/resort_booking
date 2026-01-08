<?php
include("db.php");
header('Content-Type: application/json'); // Tell JMeter it's JSON

$response = ["status" => "error", "message" => "Invalid request"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $room_type = $_POST['room_type'] ?? '';
    $checkin = $_POST['checkin'] ?? '';
    $checkout = $_POST['checkout'] ?? '';
    $amount = $_POST['amount'] ?? 0;

    if (empty($name) || empty($email) || empty($room_type) || empty($checkin) || empty($checkout) || empty($amount)) {
        $response["message"] = "Please fill all fields.";
        echo json_encode($response);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO bookings (name, email, room_type, checkin, checkout, amount)
                            VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssi", $name, $email, $room_type, $checkin, $checkout, $amount);

    if ($stmt->execute()) {
        $response = ["status" => "success", "message" => "Booking successful!"];
    } else {
        $response["message"] = "Booking failed: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    $response["message"] = "Invalid access.";
}

echo json_encode($response);
?>
