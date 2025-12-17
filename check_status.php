<?php
include 'db_connect.php';
$status_msg = "";
$color = "";

if (isset($_POST['check_btn'])) {
    $email = $_POST['email'];
    $sql = "SELECT * FROM lawyer_applications WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $status = $row['status'];
        
        if ($status == 'Pending') {
            $status_msg = "Aapki application abhi <b>Pending</b> hai. Intezar karein.";
            $color = "orange";
        } elseif ($status == 'Approved') {
            $status_msg = "Mubarak ho! Aap <b>Approved</b> ho gaye hain. Admin jald rabta karega.";
            $color = "green";
        } else {
            $status_msg = "Maazrat! Aapki application <b>Reject</b> kar di gayi hai.";
            $color = "red";
        }
    } else {
        $status_msg = "Is email par koi application nahi mili.";
        $color = "white";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Check Status</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400&display=swap" rel="stylesheet">
    <style>
        body { background-color: #000; color: #c5a059; font-family: 'Poppins', sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .box { background: #111; padding: 40px; border: 2px solid #c5a059; border-radius: 10px; text-align: center; width: 400px; }
        input { width: 90%; padding: 10px; margin: 15px 0; background: #000; border: 1px solid #333; color: white; border-radius: 5px; }
        button { width: 100%; padding: 12px; background: #c5a059; color: black; font-weight: bold; border: none; cursor: pointer; border-radius: 5px; }
    </style>
</head>
<body>

    <div class="box">
        <h2>Check Application</h2>
        <p>Enter your email to check status</p>
        
        <form method="POST">
            <input type="email" name="email" placeholder="Enter Email" required>
            <button type="submit" name="check_btn">CHECK STATUS</button>
        </form>

        <?php if($status_msg != "") { ?>
            <div style="margin-top: 20px; padding: 10px; border: 1px solid <?php echo $color; ?>; color: <?php echo $color; ?>;">
                <?php echo $status_msg; ?>
            </div>
        <?php } ?>
        
        <br>
        <a href="join_lawyer.php" style="color:#888; text-decoration:none;">Back to Apply</a>
    </div>

</body>
</html>