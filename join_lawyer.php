<?php
include 'db_connect.php';
$msg = "";

if (isset($_POST['apply_btn'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $spec = $_POST['specialization'];
    $exp = $_POST['experience'];

    // Check agar pehle se apply kiya hai
    $check = $conn->query("SELECT * FROM lawyer_applications WHERE email='$email'");
    if ($check->num_rows > 0) {
        $msg = "Aap pehle hi apply kar chuke hain. Status check karein.";
    } else {
        $sql = "INSERT INTO lawyer_applications (name, email, phone, specialization, experience) 
                VALUES ('$name', '$email', '$phone', '$spec', '$exp')";
        if ($conn->query($sql)) {
            $msg = "Application Sent! Admin approval ka intezar karein.";
        } else {
            $msg = "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Join Us - The Lawyer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400&display=swap" rel="stylesheet">
    <style>
        body { background-color: #000; color: #c5a059; font-family: 'Poppins', sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .form-box { background: #111; padding: 40px; border: 2px solid #c5a059; border-radius: 10px; width: 100%; max-width: 500px; text-align: center; }
        input, select { width: 100%; padding: 10px; margin: 10px 0; background: #000; border: 1px solid #333; color: white; border-radius: 5px; }
        button { width: 100%; padding: 12px; background: #c5a059; color: black; font-weight: bold; border: none; border-radius: 5px; cursor: pointer; margin-top: 10px; }
        button:hover { background: white; }
        .status-link { display: block; margin-top: 15px; color: #fff; text-decoration: none; font-size: 14px; }
        .status-link:hover { color: #c5a059; }
        /* ========================================= */
    /* MOBILE RESPONSIVE (FORMS ONLY)            */
    /* ========================================= */
    @media screen and (max-width: 768px) {
        
        /* 1. Form Boxes ko Chota karo */
        .login-container, .contact-box, .reg-box, .booking-box, .form-box {
            width: 95% !important; /* Screen ke andar fit */
            max-width: 100% !important;
            margin: 20px auto !important;
            padding: 20px !important;
        }

        /* 2. Inputs Full Width */
        input, select, textarea {
            width: 100% !important;
        }

        /* 3. Top Bar Fix */
        .top-bar {
            flex-direction: column;
            height: auto;
            padding: 10px;
            text-align: center;
        }
        .social-icons { margin-top: 10px; }

        /* 4. Navbar Fix */
        .navbar-collapse {
            background-color: #111;
            padding: 15px;
            text-align: center;
        }
        
        /* 5. Footer Center */
        .footer .col-lg-4 {
            text-align: center !important;
            margin-bottom: 30px;
        }
    }
    </style>
</head>
<body>

    <div class="form-box">
        <h2 style="font-family: 'Playfair Display';">Join Our Team</h2>
        <p style="color:#888;">Apply to become a Lawyer with us.</p>
        
        <?php if($msg){ echo "<p style='color:white; background:green; padding:5px;'>$msg</p>"; } ?>

        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="text" name="phone" placeholder="Phone Number" required>
            <input type="text" name="specialization" placeholder="Specialization (e.g. Criminal, Family)" required>
            <input type="text" name="experience" placeholder="Experience (e.g. 5 Years)" required>
            <button type="submit" name="apply_btn">SUBMIT APPLICATION</button>
        </form>

        <a href="check_status.php" class="status-link">Check Application Status →</a>
        <br>
        <a href="home.php" class="status-link">← Back to Home</a>
    </div>

</body>
</html>