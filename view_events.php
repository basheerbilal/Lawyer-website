<?php
session_start();
include 'db_connect.php';

// Security Check
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// 1. DELETE LOGIC
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM event_registrations WHERE id=$id");
    header("Location: view_events.php");
}

// 2. APPROVE LOGIC
if (isset($_GET['approve'])) {
    $id = $_GET['approve'];
    $conn->query("UPDATE event_registrations SET status='Confirmed' WHERE id=$id");
    header("Location: view_events.php");
}

// 3. REJECT LOGIC
if (isset($_GET['reject'])) {
    $id = $_GET['reject'];
    $conn->query("UPDATE event_registrations SET status='Rejected' WHERE id=$id");
    header("Location: view_events.php");
}

// Fetch Data
$sql = "SELECT * FROM event_registrations ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Event Registrations</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .event-card {
            background: #111; border: 1px solid #c5a059; padding: 15px; margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center; border-radius: 8px;
        }
        .e-info { color: #ddd; }
        .e-title { color: #c5a059; font-size: 18px; font-weight: bold; margin-bottom: 5px; }
        
        /* Status Badges */
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; text-transform: uppercase; margin-left: 10px; }
        .badge-pending { background: orange; color: black; }
        .badge-confirmed { background: green; color: white; }
        .badge-rejected { background: red; color: white; }

        /* Buttons */
        .btn-sm { padding: 5px 10px; margin-left: 5px; border-radius: 4px; text-decoration: none; font-size: 13px; font-weight: bold; border: none; cursor: pointer; }
        .btn-approve { background: green; color: white; }
        .btn-reject { background: red; color: white; }
        .btn-delete { background: #333; color: #ccc; border: 1px solid #555; }
        .btn-delete:hover { background: darkred; color: white; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2 style="text-align:center;">Admin Panel</h2>
        <p style="text-align:center; color:#888;">Logged in as: <br><b style="color:#c5a059;"><?php echo $_SESSION['user_name']; ?></b></p>
        <hr style="border-color:#333;">
        
        <a href="dashboard.php">Manage Cases</a>
        <a href="view_messages.php">View Messages</a>
        <a href="view_bookings.php">Appointments</a>
        <a href="manage_applications.php">New Lawyer Requests</a>
        <a href="view_events.php" style="background-color: #c5a059; color: black; font-weight: bold;">Event Registrations</a>
        <a href="logout.php" style="border: 1px solid red; color: red; text-align:center; margin-top:20px;">Logout</a>
    </div>

    <div class="content">
        <h1>Event Registrations</h1>
        <br>
        
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                
                // Status Color Logic
                $st = $row['status']; // Default 'Pending'
                $badge_class = 'badge-pending';
                if($st == 'Confirmed') $badge_class = 'badge-confirmed';
                if($st == 'Rejected') $badge_class = 'badge-rejected';

                echo "<div class='event-card'>";
                
                // Info Section
                echo "<div class='e-info'>
                        <div class='e-title'>" . $row['event_name'] . " <span class='badge $badge_class'>$st</span></div>
                        <p style='margin:0;'>Name: <b>" . $row['client_name'] . "</b></p>
                        <p style='margin:0; font-size:13px; color:#888;'>Email: " . $row['client_email'] . " | Phone: " . $row['client_phone'] . "</p>
                        <small style='color:#666;'>Registered At: " . $row['registered_at'] . "</small>
                      </div>";

                // Action Buttons Section
                echo "<div>";
                
                // Show buttons tab when status is pending
                if($st == 'Pending') {
                    echo "<a href='view_events.php?approve=".$row['id']."' class='btn-sm btn-approve'>Confirm</a>";
                    echo "<a href='view_events.php?reject=".$row['id']."' class='btn-sm btn-reject'>Reject</a>";
                }

                echo "<a href='view_events.php?delete=".$row['id']."' onclick=\"return confirm('Delete registration?');\" class='btn-sm btn-delete'>Delete</a>";
                
                echo "</div>";
                echo "</div>";
            }
        } else {
            echo "<h3 style='text-align:center; color:#666;'>No Registrations Found.</h3>";
        }
        ?>
    </div>

</body>
</html>