<?php
session_start();
include 'db_connect.php'; // Path check kar lena

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$msg = "";

if (isset($_POST['submit_case'])) {
    $client_name = $_POST['client_name'];
    $case_title = $_POST['case_title'];
    $hearing_date = $_POST['hearing_date'];
    $case_status = $_POST['case_status'];
    $details = $_POST['details'];

    $sql = "INSERT INTO cases (client_name, case_title, hearing_date, case_status, details) 
            VALUES ('$client_name', '$case_title', '$hearing_date', '$case_status', '$details')";

    if ($conn->query($sql) === TRUE) {
        // Success message ke sath wapas dashboard bhejo
        echo "<script>alert('Case Added Successfully!'); window.location.href='dashboard.php';</script>";
    } else {
        $msg = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Case</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div style="padding: 20px;">
        <a href="dashboard.php" class="btn">← Back to Dashboard</a>
    </div>

    <div class="login-container" style="margin-top: 20px;">
        
        <h2>ADD NEW CASE</h2>
        
        <?php if($msg != "") { echo "<p style='color:red;'>$msg</p>"; } ?>

        <form method="POST">
            
            <input type="text" name="client_name" placeholder="Client Name (Exact)" required>
            <input type="text" name="case_title" placeholder="Case Title (e.g. Divorce)" required>
            
            <label style="color:#c5a059; display:block; text-align:left; margin-top:10px;">Hearing Date:</label>
            <input type="date" name="hearing_date" required style="color:white;">

            <label style="color:#c5a059; display:block; text-align:left; margin-top:10px;">Case Status:</label>
            <select name="case_status" style="width: 95%; padding: 12px; margin: 10px 0; background: #000; color: white; border: 1px solid #333;">
                <option value="Pending">Pending</option>
                <option value="In Progress">In Progress</option>
                <option value="Closed">Closed</option>
            </select>

            <textarea name="details" rows="4" placeholder="Case Details..." 
                      style="width: 90%; padding: 12px; margin: 10px 0; background: #000; color: white; border: 1px solid #333;"></textarea>

            <button type="submit" name="submit_case" class="btn btn-add" style="width:100%;">SAVE CASE</button>

        </form>

    </div>

</body>
</html>