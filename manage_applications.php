<?php
session_start();
include 'db_connect.php';

// Security Check
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Approve Logic
if (isset($_GET['approve'])) {
    $id = $_GET['approve'];
    $conn->query("UPDATE lawyer_applications SET status='Approved' WHERE id=$id");
    header("Location: manage_applications.php");
}

// Reject Logic
if (isset($_GET['reject'])) {
    $id = $_GET['reject'];
    $conn->query("UPDATE lawyer_applications SET status='Rejected' WHERE id=$id");
    header("Location: manage_applications.php");
}

$result = $conn->query("SELECT * FROM lawyer_applications ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Applications</title>
    <link rel="stylesheet" href="style.css">
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #333; padding: 12px; text-align: left; color: #ddd; }
        th { background: #c5a059; color: black; }
        .badge { padding: 5px 10px; border-radius: 5px; font-size: 12px; font-weight: bold; }
        .pending { background: orange; color: black; }
        .approved { background: green; color: white; }
        .rejected { background: red; color: white; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2 style="text-align:center;">Admin Panel</h2>
        <hr style="border-color:#333;">
        <a href="dashboard.php">Manage Cases</a>
        <a href="view_messages.php">Inbox</a>
        <a href="view_bookings.php">Appointments</a>
        <a href="manage_applications.php" style="background-color: #c5a059; color: black; font-weight: bold;">New Lawyers</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="content">
        <h1>Lawyer Applications</h1>
        <table>
            <tr>
                <th>Name</th>
                <th>Expertise</th>
                <th>Experience</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php while($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['name']; ?><br><small><?php echo $row['email']; ?></small></td>
                <td><?php echo $row['specialization']; ?></td>
                <td><?php echo $row['experience']; ?></td>
                <td>
                    <?php 
                        $st = $row['status'];
                        $class = ($st == 'Approved') ? 'approved' : (($st == 'Rejected') ? 'rejected' : 'pending');
                        echo "<span class='badge $class'>$st</span>";
                    ?>
                </td>
                <td>
                    <?php if($row['status'] == 'Pending') { ?>
                        <a href="manage_applications.php?approve=<?php echo $row['id']; ?>" class="btn" style="background:green; border:none; color:white;">Approve</a>
                        <a href="manage_applications.php?reject=<?php echo $row['id']; ?>" class="btn" style="background:red; border:none; color:white;">Reject</a>
                    <?php } else { echo "Done"; } ?>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>

</body>
</html>