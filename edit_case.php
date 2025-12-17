<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM cases WHERE id = $id";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
}

if (isset($_POST['update_case'])) {
    $u_client_name = $_POST['client_name'];
    $u_case_title = $_POST['case_title'];
    $u_hearing_date = $_POST['hearing_date'];
    $u_case_status = $_POST['case_status'];
    $u_details = $_POST['details'];
    $id = $_POST['id'];

    $sql = "UPDATE cases SET 
            client_name='$u_client_name', 
            case_title='$u_case_title', 
            hearing_date='$u_hearing_date', 
            case_status='$u_case_status', 
            details='$u_details' 
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Case Updated!'); window.location.href='dashboard.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Case</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div style="padding: 20px;">
        <a href="dashboard.php" class="btn">← Back to Dashboard</a>
    </div>

    <div class="login-container" style="margin-top: 20px;">
        <h2>EDIT CASE DETAILS</h2>

        <form method="POST">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

            <label style="color:#c5a059; float:left;">Client Name:</label>
            <input type="text" name="client_name" value="<?php echo $row['client_name']; ?>" required>

            <label style="color:#c5a059; float:left;">Case Title:</label>
            <input type="text" name="case_title" value="<?php echo $row['case_title']; ?>" required>

            <label style="color:#c5a059; float:left;">Hearing Date:</label>
            <input type="date" name="hearing_date" value="<?php echo $row['hearing_date']; ?>" required style="color:white;">

            <label style="color:#c5a059; float:left;">Status:</label>
            <select name="case_status" style="width: 95%; padding: 12px; margin: 10px 0; background: #000; color: white; border: 1px solid #333;">
                <option value="Pending" <?php if($row['case_status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                <option value="In Progress" <?php if($row['case_status'] == 'In Progress') echo 'selected'; ?>>In Progress</option>
                <option value="Closed" <?php if($row['case_status'] == 'Closed') echo 'selected'; ?>>Closed</option>
            </select>

            <label style="color:#c5a059; float:left;">Details:</label>
            <textarea name="details" rows="4" style="width: 90%; padding: 12px; margin: 10px 0; background: #000; color: white; border: 1px solid #333;"><?php echo $row['details']; ?></textarea>

            <button type="submit" name="update_case" class="btn btn-add" style="width:100%;">UPDATE CASE</button>
        </form>
    </div>

</body>
</html>