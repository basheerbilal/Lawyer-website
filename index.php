<?php
session_start();
include 'db_connect.php';

// Check Login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_name = $_SESSION['user_name'];
$user_role = $_SESSION['user_role'];

// Agar Admin ghalti se yahan aa jaye
if ($user_role == 'admin') {
    header("Location: dashboard.php");
    exit();
}

// User ka case dhoondo
$sql = "SELECT * FROM cases WHERE client_name = '$user_name'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Dashboard - Lawyer System</title>
    <link rel="stylesheet" href="style.css">
    
    <style>
        /* Sirf Client Dashboard ke liye kuch khaas styles */
        .navbar {
            background-color: #111;
            padding: 20px;
            border-bottom: 2px solid #c5a059;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .welcome-box {
            background-color: #111;
            border: 1px solid #c5a059;
            padding: 30px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 0 15px rgba(197, 160, 89, 0.1);
        }

        .status-badge {
            padding: 5px 10px;
            border-radius: 5px;
            color: black;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <h2 style="margin:0; border:none; color:#c5a059;">LAWYER SERVICES</h2>
        <div>
            <span style="color: white; margin-right: 15px;">Hello, <b><?php echo $user_name; ?></b></span>
            <a href="logout.php" class="btn btn-delete" style="border:1px solid red;">LOGOUT</a>
        </div>
    </div>

    <div style="max-width: 1000px; margin: 40px auto; padding: 20px;">
        
        <div class="welcome-box">
            <h1 style="margin-top:0;">Welcome Back!</h1>
            <p style="color: #ddd;">Yahan aap apne cases ki tafseelat aur sunwai ki tareekhein dekh sakte hain.</p>
        </div>

        <h3 style="color: #c5a059;">YOUR ACTIVE CASES</h3>

        <table>
            <thead>
                <tr>
                    <th>Case Title</th>
                    <th>Hearing Date</th>
                    <th>Status</th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        
                        // Status Colors
                        $bg_color = 'white';
                        if($row['case_status'] == 'Pending') { $bg_color = 'orange'; }
                        if($row['case_status'] == 'In Progress') { $bg_color = '#00CED1'; } // Blue
                        if($row['case_status'] == 'Closed') { $bg_color = '#32CD32'; } // Green

                        echo "<tr>";
                        echo "<td>" . $row['case_title'] . "</td>";
                        echo "<td>" . $row['hearing_date'] . "</td>";
                        echo "<td><span class='status-badge' style='background:$bg_color;'>" . $row['case_status'] . "</span></td>";
                        echo "<td>" . $row['details'] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4' style='text-align:center; padding:30px; color:#c5a059;'>
                            <h3>KOI CASE NAHI MILA</h3>
                            <p style='color:white;'>Abhi aapke naam par koi case active nahi hai.</p>
                          </td></tr>";
                }
                ?>
            </tbody>
        </table>

    </div>

</body>
</html>