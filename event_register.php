<?php
session_start();
include 'db_connect.php';

// Retrieving event name from URL (GET Method)
$event_name = "Event Registration";
if (isset($_GET['event_name'])) {
    $event_name = $_GET['event_name'];
}

$msg = "";

// When the form is submitted
if (isset($_POST['register_btn'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $event = $_POST['event_name_hidden']; // Names will be taken from hidden input.

    $sql = "INSERT INTO event_registrations (client_name, client_email, client_phone, event_name) 
            VALUES ('$name', '$email', '$phone', '$event')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Successfully Registered for $event!'); window.location.href='home.php';</script>";
    } else {
        $msg = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register for Event</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400&display=swap" rel="stylesheet">
    <style>
        body { background-color: #000; color: #c5a059; font-family: 'Poppins', sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .reg-box {
            width: 100%; max-width: 450px; padding: 40px;
            background: #111; border: 2px solid #c5a059; border-radius: 10px;
            text-align: center; box-shadow: 0 0 20px rgba(197, 160, 89, 0.2);
        }
        h2 { font-family: 'Playfair Display', serif; margin-bottom: 10px; color: #fff; }
        h3 { color: #c5a059; margin-bottom: 30px; font-size: 18px; border-bottom: 1px solid #333; padding-bottom: 10px; }
        
        input {
            width: 100%; padding: 12px; margin: 10px 0;
            background: #000; border: 1px solid #333; color: white; border-radius: 5px;
            box-sizing: border-box;
        }
        input:focus { border-color: #c5a059; outline: none; }

        button {
            width: 100%; padding: 12px; background: #c5a059; color: black;
            font-weight: bold; border: none; cursor: pointer; margin-top: 15px;
            border-radius: 5px; transition: 0.3s;
        }
        button:hover { background: #fff; }
        .back-link { display: block; margin-top: 15px; color: #888; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>

    <div class="reg-box">
        <h2>Event Registration</h2>
        <h3>Applying for: <br> <span style="color:#fff;"><?php echo $event_name; ?></span></h3>
        
        <?php if($msg) { echo "<p style='color:red;'>$msg</p>"; } ?>

        <form method="POST">
            <input type="hidden" name="event_name_hidden" value="<?php echo $event_name; ?>">
            
            <label style="display:block; text-align:left; color:#888; font-size:12px;">Full Name</label>
            <input type="text" name="name" required placeholder="Enter your name">

            <label style="display:block; text-align:left; color:#888; font-size:12px;">Email Address</label>
            <input type="email" name="email" required placeholder="Enter your email">

            <label style="display:block; text-align:left; color:#888; font-size:12px;">Phone Number</label>
            <input type="text" name="phone" required placeholder="0300-1234567">

            <button type="submit" name="register_btn">CONFIRM REGISTRATION</button>
        </form>
        
        <a href="home.php" class="back-link">Cancel</a>
    </div>

</body>
</html>