<!DOCTYPE html>
<html lang="en">
  <link rel="stylesheet" href="css/style.css">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>The Lawyer</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- Bootstrap -->
   
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">

  <!-- Custom CSS -->
   <head>
    <title>Lawyer System</title>
    <link rel="stylesheet" href="style.css">
</head>
  <link rel="stylesheet" href="home.css">
   <link rel="stylesheet" href="homme.css">
   <link rel="stylesheet" href="seelawyer.css">
    <link rel="stylesheet" href="maintext.css">
    <link rel="stylesheet" href="footer.css">
</head>
<body>
  <style>
    /* 2. Navbar Font Fix */
    .navbar-brand, .nav-link, .top-bar, .btn {
        font-family: 'Playfair Display', serif !important;
        letter-spacing: 0.5px; 
    }
</style>
<style>
    /* --- NAVBAR BUTTONS SIZE FIX --- */
    .navbar .btn {
        padding: 10px 25px !important;
        font-size: 16px !important;    
        font-weight: bold !important;  
        border-radius: 5px !important; 
        min-width: 100px;              
    }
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

  <!-- 🔹 Top Black Bar -->
  <div class="top-bar d-flex justify-content-between align-items-center px-4 py-2">
    <div class="contact-info">
      <i class="bi bi-telephone"></i> +92 300 1234567 |
      <i class="bi bi-envelope"></i> info@thelawyer.com
    </div>
    <div class="social-icons">
      <a href="#"><i class="bi bi-linkedin"></i></a>
      <a href="#"><i class="bi bi-twitter"></i></a>
      <a href="#"><i class="bi bi-instagram"></i></a>
    </div>
  </div>

  <!-- ⚖️ Main Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold text-uppercase" href="home.php">
        <i class="bi bi-balance-scale"></i> The Lawyer
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link active" href="home.php">HOME</a></li>

          <!-- <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">About</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="#">Our Firm</a></li>
              <li><a class="dropdown-item" href="#">Our Lawyers</a></li>
              <li><a class="dropdown-item" href="#">Testimonials</a></li>
            </ul>
          </li> -->

          <li class="nav-item ">
            <a class="nav-link" href="select lawyer.php" >SERVICES</a>
            <!-- <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="#">Criminal</a></li>
              <li><a class="dropdown-item" href="#">Divorce</a></li>
              <li><a class="dropdown-item" href="#">Affidavit</a></li>
              <li><a class="dropdown-item" href="#">Civil Rights</a></li>
              <li><a class="dropdown-item" href="#">Family law</a></li>
            </ul> -->
          </li>

          <li class="nav-item"><a class="nav-link" href="about.php">ABOUT</a></li>
          <li class="nav-item"><a class="nav-link" href="review.php">REVIEWS</a></li>
        </ul>
      </div>

 <div class="text-end">
    
    <?php if(isset($_SESSION['user_id'])) { ?>
        
        <span style="color: white; margin-right: 10px; font-weight: bold;">
            Hi, <?php echo $_SESSION['user_name']; ?>
        </span>

        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>

    <?php } else { ?>

      <div class="text-end">
    
    <?php if(isset($_SESSION['user_id'])) { ?>
        
        <span style="color: white; margin-right: 10px; font-weight: bold;">
            Hi, <?php echo $_SESSION['user_name']; ?>
        </span>

        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>

    <?php } else { ?>

        <a href="login.php" class="btn btn-outline-light btn-sm">Login</a>
        <a href="register.php" class="btn btn-warning btn-sm">Register</a>

    <?php } ?>

</div>

    <?php } ?>

</div>
  </nav>

  <!-- Bootstrap JS -->



  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php

include 'db_connect.php'; 

$message = "";

if (isset($_POST['register_btn'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $city = $_POST['city'];
    $age = $_POST['age'];
    $password = $_POST['password'];

    // Check if email already exists
    $check = $conn->query("SELECT * FROM users WHERE email='$email'");
    if ($check->num_rows > 0) {
        $message = "You Are Email Already registered!";
    } else {
        // Password hash aur Insert
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (name, email, phone, city, age, password, role) 
                VALUES ('$name', '$email', '$phone', '$city', '$age', '$hashed_password', 'user')";
        
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Account created! Log in now.'); window.location.href='login.php';</script>";
        } else {
            $message = "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - Lawyer System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div style="padding: 20px; text-align: right;">
        <a href="login.php" class="btn">Login Here</a>
    </div>

    <div class="login-container" style="margin-top: 20px;">
        
        <h2>CREATE NEW ACCOUNT</h2>
        
        <?php if($message != "") { echo "<p style='color:red;'>$message</p>"; } ?>

        <form method="POST">
            
            <input type="text" name="name" placeholder="Full Name" required>

            <input type="email" name="email" placeholder="Email Address" required>

            <div style="display: flex; gap: 10px;">
                <input type="text" name="phone" placeholder="Phone Number" required>
                <input type="text" name="city" placeholder="City" required>
            </div>

            <input type="number" name="age" placeholder="Age" required>

            <input type="password" name="password" placeholder="Set Password" required>

            <br><br>

            <button type="submit" name="register_btn" class="btn btn-add" style="width: 100%;">
                REGISTER NOW
            </button>

        </form>

    </div>

</body>
</html>