<?php
session_start();
include 'db_connect.php';

$lawyer_name = "";
if (isset($_GET['lawyer'])) {
    $lawyer_name = $_GET['lawyer']; // URL se Lawyer ka naam uthayega
}

$msg = "";

if (isset($_POST['book_btn'])) {
    $client_name = $_POST['client_name'];
    $client_email = $_POST['client_email'];
    $client_phone = $_POST['client_phone'];
    $selected_lawyer = $_POST['lawyer_name'];
    $date = $_POST['booking_date'];

    $sql = "INSERT INTO bookings (client_name, client_email, client_phone, lawyer_name, booking_date) 
            VALUES ('$client_name', '$client_email', '$client_phone', '$selected_lawyer', '$date')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Booking Request Sent Successfully!'); window.location.href='select lawyer.php';</script>";
    } else {
        $msg = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Appointment</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { background-color: #000; color: #c5a059; font-family: 'Poppins', sans-serif; }
        .booking-box {
            width: 400px; margin: 50px auto; padding: 30px;
            background: #111; border: 2px solid #c5a059; border-radius: 10px;
            text-align: center;
        }
        input, select {
            width: 90%; padding: 10px; margin: 10px 0;
            background: #000; border: 1px solid #333; color: white;
        }
        button {
            width: 100%; padding: 10px; background: #c5a059; color: black;
            font-weight: bold; border: none; cursor: pointer; margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="booking-box">
        <h2>BOOK APPOINTMENT</h2>
        <p style="color:white;">Booking for: <b><?php echo $lawyer_name; ?></b></p>
        
        <form method="POST">
            <input type="hidden" name="lawyer_name" value="<?php echo $lawyer_name; ?>">
            
            <input type="text" name="client_name" placeholder="Your Name" required>
            <input type="email" name="client_email" placeholder="Your Email" required>
            <input type="text" name="client_phone" placeholder="Phone Number" required>
            
            <label style="display:block; text-align:left; margin-left:15px; color:#888;">Select Date:</label>
            <input type="date" name="booking_date" required style="color:white;">

            <button type="submit" name="book_btn">CONFIRM BOOKING</button>
        </form>
        <br>
        <a href="select lawyer.php" style="color:#888; text-decoration:none;">Cancel</a>
    </div>
</body>
</html>