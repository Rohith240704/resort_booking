<!DOCTYPE html>
<html>
<head>
  <title>Gates of Heaven - Resort Booking</title>
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background: url('images/resort-bg.webp') no-repeat center center fixed;
      background-size: cover;
      margin: 0;
      padding: 0;
      color: #333;

      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
    }

    .container {
      background-color: rgba(255, 255, 255, 0.95);
      padding: 30px;
      border-radius: 10px;
      max-width: 800px;
      width: 90%;
      box-shadow: 0 0 15px rgba(0,0,0,0.2);
      text-align: center;
    }

    h1 {
      color: #006600;
    }

    .links {
      margin: 20px 0;
    }

    .links a {
      margin: 0 15px;
      text-decoration: none;
      font-weight: bold;
      color: #007700;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      background-color: white;
    }

    th, td {
      padding: 15px;
      text-align: center;
      border-bottom: 1px solid #ccc;
    }

    th {
      background-color: #28a745;
      color: white;
    }

    p {
      font-weight: bold;
      color: red;
    }
  </style>
</head>
<body>

<div class="container">
  <h1>🏨 Welcome to Gates of Heaven Resort</h1>

  <div class="links">
    <a href="rooms.html">Book a Room</a> |
    <a href="login.html">Login</a>
  </div>

  <?php
    include("db.php");
    $result = $conn->query("SELECT room_type, available, total FROM rooms");

    if ($result && $result->num_rows > 0) {
      echo "<h2>Live Room Availability</h2>";
      echo "<table>";
      echo "<tr><th>Room Type</th><th>Available</th><th>Total</th></tr>";

      while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['room_type']) . "</td>";
        echo "<td>" . htmlspecialchars($row['available']) . "</td>";
        echo "<td>" . htmlspecialchars($row['total']) . "</td>";
        echo "</tr>";
      }

      echo "</table>";
    } else {
      echo "<p>No room data found.</p>";
    }
  ?>
</div>

</body>
</html>
