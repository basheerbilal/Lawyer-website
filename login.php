<?php
session_start();
include 'db_connect.php';

$message = "";

// Agar pehle se login hai to redirect karo
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_role'] == 'admin') {
        echo "<script>window.location.href='dashboard.php';</script>";
    } else {
        echo "<script>window.location.href='index.php';</script>";
    }
    exit();
}

if (isset($_POST['login_btn'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];
            $_SESSION['user_role'] = $row['role'];

            if ($row['role'] == 'admin') {
                echo "<script>window.location.href='dashboard.php';</script>";
            } else {
                echo "<script>window.location.href='index.php';</script>";
            }
            exit();
        } else {
            $message = "Wrong Password!";
        }
    } else {
        $message = "Invalid Email !";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Lawyer System</title>
    <link rel="stylesheet" href="style.css">
</head>
<style>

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
<body>

    <div style="padding: 20px; text-align: right;">
        <a href="register.php" class="btn">Register New Account</a>
    </div>

    <div class="login-container">
        
        <h2>LOGIN PANEL</h2>
        
        <?php if($message != "") { echo "<p style='color: red;'>$message</p>"; } ?>

        <form method="POST">
            
            <input type="email" name="email" placeholder="Enter Email Address" required>
            <br>
            
            <input type="password" name="password" placeholder="Enter Password" required>
            <br><br>

            <button type="submit" name="login_btn" class="btn btn-add" style="width:100%;">
                LOGIN NOW
            </button>

        </form>

    </div>
    </body>
</html>