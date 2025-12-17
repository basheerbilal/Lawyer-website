<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Delete Booking Logic
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM bookings WHERE id=$id");
    header("Location: view_bookings.php");
}

$sql = "SELECT * FROM bookings ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Bookings</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .booking-card {
            background: #111; border: 1px solid #c5a059; padding: 15px; margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center;
        }
        .b-info { color: #ddd; }
        .b-lawyer { color: #c5a059; font-size: 18px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2 style="text-align:center;">Admin Panel</h2>
        <hr style="border-color:#333;">
        <a href="dashboard.php">Manage Cases</a>
        <a href="view_messages.php">View Messages</a>
        <a href="view_bookings.php" style="background-color: #c5a059; color: black; font-weight: bold;">Appointments</a>
        <a href="logout.php" style="border: 1px solid #c5a059; color: #c5a059; text-align:center; margin-top:20px;">Logout</a>
    </div>

    <div class="content">
        <h1>Client Appointments</h1>
        <br>
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<div class='booking-card'>";
                echo "<div class='b-info'>
                        <div class='b-lawyer'>" . $row['lawyer_name'] . "</div>
                        Client: <b>" . $row['client_name'] . "</b> (" . $row['client_phone'] . ")<br>
                        Date: <span style='color:white;'>" . $row['booking_date'] . "</span>
                      </div>";
                echo "<div>
                        <a href='view_bookings.php?delete=".$row['id']."' onclick=\"return confirm('Delete?');\" class='btn btn-delete'>Delete</a>
                      </div>";
                echo "</div>";
            }
        } else {
            echo "<h3 style='text-align:center; color:#666;'>No Bookings Yet.</h3>";
        }
        ?>
    </div>
</body>
</html>