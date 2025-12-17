<?php
session_start();
include 'db_connect.php';

// Security Check
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Message Delete Karna
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM messages WHERE id=$id");
    header("Location: view_messages.php");
}

// Messages Fetch Karna
$sql = "SELECT * FROM messages ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inbox - Admin Panel</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .msg-box {
            background: #111;
            border: 1px solid #c5a059;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
        }
        .msg-header {
            display: flex;
            justify-content: space-between;
            border-bottom: 1px solid #333;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        .msg-body {
            color: #ddd;
            font-size: 15px;
            line-height: 1.6;
        }
        .badge-lawyer {
            background: #c5a059;
            color: black;
            padding: 2px 8px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 12px;
        }
        .date-time {
            color: #666;
            font-size: 12px;
        }
        .contact-info {
            font-size: 13px;
            color: #888;
            margin-top: 5px;
        }
        .phone-num {
            color: #fff;
            margin-left: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2 style="text-align:center;">Admin Panel</h2>
        <p style="text-align:center; color:#888;">Logged in as: <br><b style="color:#c5a059;"><?php echo $_SESSION['user_name']; ?></b></p>
        <hr style="border-color:#333;">
        
        <a href="dashboard.php">Manage Cases</a>
        
        <a href="view_messages.php" style="background-color: #c5a059; color: black; font-weight: bold;">
            View Messages (Inbox)
        </a>

        <a href="view_bookings.php">Appointments</a>

        <a href="logout.php" style="border: 1px solid #c5a059; color: #c5a059; text-align:center; margin-top:20px;">
            Logout System
        </a>
    </div>

    <div class="content">
        <h1>Client Messages (Inbox)</h1>
        <br>

        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
        ?>
            
            <div class="msg-box">
                <div class="msg-header">
                    <div>
                        <b style="color:#c5a059; font-size:18px;"><?php echo $row['name']; ?></b>
                        
                        <div class="contact-info">
                            📧 <?php echo $row['email']; ?> 
                            <span class="phone-num">📞 <?php echo $row['phone']; ?></span>
                        </div>
                    </div>

                    <div style="text-align:right;">
                        <span class="date-time"><?php echo $row['sent_at']; ?></span>
                        <br>
                        <a href="view_messages.php?delete=<?php echo $row['id']; ?>" 
                           onclick="return confirm('Delete this message?');" 
                           style="color:red; font-size:12px;">[ Delete ]</a>
                    </div>
                </div>

                <div style="margin-bottom: 10px;">
                    <span style="color:#888;">Requested Lawyer:</span> 
                    <span class="badge-lawyer"><?php echo $row['lawyer']; ?></span>
                </div>

                <div class="msg-body">
                    "<?php echo $row['message']; ?>"
                </div>
            </div>

        <?php 
            }
        } else {
            echo "<h3 style='text-align:center; color:#666;'>No New Messages.</h3>";
        }
        ?>

    </div>

</body>
</html>