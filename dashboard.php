<?php
session_start();
include 'db_connect.php'; 

// Security Check
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$search = "";

// SEARCH LOGIC
if (isset($_POST['search_btn'])) {
    $search = $_POST['search_txt'];
    $sql = "SELECT * FROM cases WHERE client_name LIKE '%$search%' OR case_title LIKE '%$search%'";
} else {
    $sql = "SELECT * FROM cases";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="sidebar">
        <h2 style="text-align:center;">Admin Panel</h2>
        <p style="text-align:center; color:#888;">Logged in as: <br><b style="color:#c5a059;"><?php echo $_SESSION['user_name']; ?></b></p>
        <hr style="border-color:#333;">
        
        <a href="dashboard.php" style="background-color: #c5a059; color: black; font-weight: bold; border:none;">
            Manage Cases
        </a>

        <a href="view_messages.php" style="background-color: transparent; border: 1px solid #333; color: #ccc; text-align:center; margin-top:10px;">
            View Messages
        </a>
        <a href="view_events.php" style="border: 1px solid #333; color: #ccc; text-align:center; margin-top:5px;">
    Event Registrations 📅
</a>

        <a href="view_bookings.php" style="background-color: transparent; border: 1px solid #333; color: #ccc; text-align:center; margin-top:10px;">
            Appointments
        </a>

        <a href="manage_applications.php" style="background-color: transparent; border: 1px solid #c5a059; color: #c5a059; text-align:center; margin-top:10px; font-weight:bold;">
            New Lawyer Requests 🔔
        </a>

        <a href="logout.php" style="background-color: transparent; border: 1px solid red; color: red; text-align:center; margin-top:30px;">
            Logout System
        </a>
    </div>
    <div class="content">
        <h1>All Legal Cases</h1>
        
        <div class="search-box">
            <form method="POST" action="">
                <input type="text" name="search_txt" value="<?php echo $search; ?>" placeholder="Search Client Name...">
                <button type="submit" name="search_btn">SEARCH</button>
                <a href="dashboard.php" style="margin-left:10px; font-size:14px;">Reset List</a>
            </form>
        </div>

        <a href="add_case.php" class="btn btn-add">+ ADD NEW CASE</a>
        <br><br><br>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Client Name</th>
                    <th>Case Title</th>
                    <th>Status</th>
                    <th>Hearing Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result && $result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td><b style='color:#c5a059;'>" . $row['client_name'] . "</b></td>";
                        echo "<td>" . $row['case_title'] . "</td>";
                        
                        // Status Colors
                        $status_color = 'white';
                        if($row['case_status'] == 'Pending') { $status_color = 'orange'; }
                        if($row['case_status'] == 'In Progress') { $status_color = '#00CED1'; }
                        if($row['case_status'] == 'Closed') { $status_color = '#32CD32'; }

                        echo "<td style='color:$status_color; font-weight:bold;'>" . $row['case_status'] . "</td>";
                        echo "<td>" . $row['hearing_date'] . "</td>";
                        
                        echo "<td>
                                <a href='edit_case.php?id=".$row['id']."' class='btn btn-edit'>Edit</a>
                                <a href='delete_case.php?id=".$row['id']."' class='btn btn-delete' onclick=\"return confirm('Delete this case?');\">Delete</a>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' style='text-align:center; padding:30px;'>No Cases Found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>