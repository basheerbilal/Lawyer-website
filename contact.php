<?php
session_start();
include 'db_connect.php'; // Database connection

$msg = "";
$msg_style = "display:none;";

// when Form Submit 
if (isset($_POST['send_msg'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone']; // <--- Phone number 
    $lawyer = $_POST['lawyer'];
    $message_text = $_POST['message'];

    // Database Insert Query (Phone number)
    $sql = "INSERT INTO messages (name, email, phone, lawyer, message) 
            VALUES ('$name', '$email', '$phone', '$lawyer', '$message_text')";

    if ($conn->query($sql) === TRUE) {
        $msg = "Message sent successfully! Hum jald rabta karenge.";
        $msg_style = "display:block; background: rgba(212,175,55,0.2); color: #fff;";
    } else {
        $msg = "Error: " . $conn->error;
        $msg_style = "display:block; background: rgba(255,0,0,0.3); color: #fff;";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us - The Lawyer</title>
<style>
  body {
    font-family: 'Poppins', sans-serif;
    background: #0d0d0d;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    padding: 20px;
    color: #fff;
    overflow: hidden;
    position: relative;
  }

  /* Particles Effect */
  .particle {
    position: absolute;
    width: 4px; height: 4px;
    background: rgba(212,175,55,0.8);
    border-radius: 50%;
    animation: float 8s linear infinite;
  }
  @keyframes float {
    0% { transform: translateY(100vh) translateX(0); opacity: 0; }
    10% { opacity: 1; }
    100% { transform: translateY(-10vh) translateX(50px); opacity: 0; }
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
  .container {
    width: 100%;
    max-width: 550px;
    background: rgba(255,255,255,0.05);
    border: 1px solid #d4af37;
    border-radius: 20px;
    padding: 35px;
    backdrop-filter: blur(12px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.6);
    z-index: 10;
    position: relative;
  }

  h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #d4af37;
    font-weight: 600;
    letter-spacing: 1px;
  }

  .form-group { margin-bottom: 15px; }

  label { display: block; margin-bottom: 6px; font-size: 14px; }

  input, textarea, select {
    width: 100%;
    padding: 12px 14px;
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,0.2);
    background: rgba(0,0,0,0.5);
    color: #fff;
    font-size: 14px;
    outline: none;
    transition: 0.3s ease;
    box-sizing: border-box; 
  }

  input:focus, textarea:focus, select:focus {
    border-color: #d4af37;
    box-shadow: 0 0 12px rgba(212,175,55,0.7);
    background: rgba(20,20,20,0.8);
  }

  /* Dropdown Options Black */
  option { background-color: #000; color: #d4af37; }

  button {
    width: 100%;
    padding: 14px;
    border-radius: 14px;
    border: none;
    background: linear-gradient(90deg,#d4af37,#a67c00);
    font-weight: 600;
    font-size: 16px;
    cursor: pointer;
    color: #111;
    transition: 0.3s;
  }
  button:hover { transform: translateY(-2px); box-shadow: 0 0 20px rgba(212,175,55,0.6); }

  .success-msg {
    margin-top: 15px; padding: 12px; border-radius: 10px; text-align: center; font-size: 14px;
  }
</style>
</head>
<body>

<script>
  for(let i=0;i<50;i++){
    let particle = document.createElement('div');
    particle.classList.add('particle');
    particle.style.left = Math.random()*100 + 'vw';
    particle.style.animationDuration = (5 + Math.random()*5) + 's';
    particle.style.width = particle.style.height = (2 + Math.random()*4) + 'px';
    document.body.appendChild(particle);
  }
</script>

<div class="container">
  
  <div style="text-align: right; margin-bottom: 10px;">
      <a href="home.php" style="color: #d4af37; text-decoration: none; font-size: 14px;">✕ Close</a>
  </div>

  <h2>Contact Us</h2>
  
  <form method="POST">

    <div class="form-group">
      <label>Full Name *</label>
      <input type="text" name="name" required placeholder="Your Full Name" />
    </div>

    <div class="form-group">
      <label>Phone Number *</label>
      <input type="text" name="phone" required placeholder="0300-1234567" />
    </div>

    <div class="form-group">
      <label>Email Address *</label>
      <input type="email" name="email" required placeholder="you@example.com" />
    </div>

    <div class="form-group">
      <label>Select Lawyer</label>
      <select name="lawyer">
        <option value="">-- Choose Lawyer --</option>
        <option>Adv. Ahmed Khan</option>
        <option>Adv. Sara Malik</option>
        <option>Adv. Omar Yousuf</option>
        <option>Adv. Bilal Sheikh</option>
        <option>Adv. Hina Shah</option>
        <option>Adv. Faisal Khan</option>
        <option>Adv. Maria Khalid</option>
        <option>Adv. Samiya Rashid</option>
        <option>Adv. Hamza Ali</option>
        <option>Adv. Nadia Saeed</option>
        <option>Adv. Ayesha Naeem</option>
        <option>Adv. Zain Iqbal</option>
        <option>Adv. Imran Khalil</option>
        <option>Adv. Hamza Khalil</option>
        <option>Adv. Farah Nawaz</option>
        <option>Adv. Nida Sultan</option>
        <option>Adv. Ali Raza</option>
        <option>Adv. Fahad Iqbal</option>
        <option>Adv. Sadia Ahmed</option>
      </select>
    </div>

    <div class="form-group">
      <label>Your Message *</label>
      <textarea name="message" rows="4" required placeholder="Type your message here..."></textarea>
    </div>

    <button type="submit" name="send_msg">Send Message</button>
    
    <div class="success-msg" style="<?php echo $msg_style; ?>">
        <?php echo $msg; ?>
    </div>

  </form>
</div>

</body>
</html>