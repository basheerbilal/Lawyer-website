<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>The Lawyer</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">

<style>
    /* 2. Navbar Font Fix  */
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
</style>
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400&display=swap" rel="stylesheet">
  <style>
 
    .navbar {
        background-color: #111 !important; /* Dark Grey/Black background */
        border-bottom: 2px solid #d4af37; /* Golden Line */
        padding: 15px 0;
    }

    .navbar-brand {
        color: #d4af37 !important; /* Logo Golden */
        font-weight: bold;
        font-size: 24px;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .nav-link {
        color: #fff !important; /* Normal Links White */
        margin: 0 10px;
        font-weight: 500;
        text-transform: uppercase;
    }

    
    .nav-link:hover, .nav-link.active {
        color: #d4af37 !important; /* Golden Hover */
    }
    
    /* Buttons Styling */
    .btn-outline-light { border-color: #fff; color: #fff; }
    .btn-outline-light:hover { background: #ffc400ff; border-color: #ffc400ff; color: #000; }
    .btn-warning { background-color: #ffc400ff; border: none; color: #000; font-weight: bold; }
    .btn-warning:hover { background-color: #fff; }
</style>
  <style>
    body {
      background: #0d0d0d;
      color: #ddd;
      font-family: "Lato", sans-serif;
      overflow-x: hidden;
    }

    /* TOP BAR */


    /* SECTIONS */
    section {
      padding: 70px 10%;
      border-bottom: 1px solid #222;
      opacity: 0;
      transform: translateY(40px);
      transition: all 0.8s ease;
    }

    section.visible {
      opacity: 1;
      transform: translateY(0);
    }

    section h2 {
      font-family: "Playfair Display", serif;
      font-size: 38px;
      color: #d4af37;
      margin-bottom: 15px;
    }

    section p {
      font-size: 17px;
      color: #ccc;
      line-height: 1.7;
    }

    /* PRACTICE AREA CARDS */
    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 25px;
      margin-top: 40px;
    }

    .card {
      background: #111;
      padding: 25px;
      text-align: center;
      border: 1px solid #222;
      border-radius: 10px;
      color: #eee;
      font-size: 18px;
      font-weight: 600;
      opacity: 0;
      transform: translateY(30px);
      transition: all 0.8s ease;
    }

    .card.visible {
      opacity: 1;
      transform: translateY(0);
    }

    .card:hover {
      background: #1c1c1c;
      border-color: #d4af37;
      color: #d4af37;
      box-shadow: 0 0 15px rgba(212, 175, 55, 0.4);
      cursor: pointer;
      transform: scale(1.05);
    }

    body {
      background: #111;
      color: #fff;
      font-family: 'Poppins', sans-serif;
    }

    
  </style>
</head>

<body>

 <!-- 🔹 Top Black Bar -->
<div class="top-bar">
    
    <div class="contact-info">
      <i class="bi bi-telephone"></i> +92 300 1234567 | 
      <i class="bi bi-envelope"></i> info@thelawyer.com
    </div>
    
    <div class="social-icons">
      <a href="https://www.linkedin.com/feed/"><i class="fab fa-linkedin-in"></i></a>
      <a href="https://x.com/"><i class="fab fa-twitter"></i></a>
      <a href="https://www.instagram.com/"><i class="fab fa-instagram"></i></a>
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

  <!-- CONTENT SECTIONS -->
  <section>
    <h2>Who We Are</h2>
    <p>
      The Lawyer is a distinguished law firm dedicated to delivering justice
      with integrity, precision, and professionalism. We provide high-quality legal
      solutions built on years of experience and a strong ethical foundation.
    </p>
  </section>

  <section>
    <h2>About Our Firm</h2>
    <p>
      Our firm specializes in Corporate Law, Civil Litigation, Arbitration,
      Regulatory Compliance, and Legal Documentation. With a commitment
      to advocacy and fairness, we strive to guide clients with clarity and excellence.
    </p>
  </section>

  <section>
    <h2>Our Vision & Commitment</h2>
    <p>
      We aim to uphold fairness, transparency, and ethical practices.
      We believe in long-term trust and strategic legal excellence for every client.
    </p>
  </section>

<section>
    <h2>Why Clients Trust Us</h2>
    <p>
        For years, The Lawyer has been a symbol of justice, strategy, and reliability. 
        Our dedication to legal excellence, ethical practice, and client-focused service 
        sets us apart as one of the most trusted law firms in the region.
    </p>

    <div class="cards">
        <div class="card">
            <i class="bi bi-shield-check" style="font-size:40px;color:#d4af37;"></i><br><br>
            Proven Track Record
        </div>

        <div class="card">
            <i class="bi bi-people-fill" style="font-size:40px;color:#d4af37;"></i><br><br>
            Strong Client Relationships
        </div>

        <div class="card">
            <i class="bi bi-lightbulb" style="font-size:40px;color:#d4af37;"></i><br><br>
            Smart Legal Strategies
        </div>

        <div class="card">
            <i class="bi bi-award" style="font-size:40px;color:#d4af37;"></i><br><br>
            Award-Winning Expertise
        </div>

        <div class="card">
            <i class="bi bi-lock-fill" style="font-size:40px;color:#d4af37;"></i><br><br>
            Confidential & Secure Process
        </div>

        <div class="card">
            <i class="bi bi-speedometer2" style="font-size:40px;color:#d4af37;"></i><br><br>
            Fast & Efficient Case Handling
        </div>

        <div class="card">
            <i class="bi bi-book-half" style="font-size:40px;color:#d4af37;"></i><br><br>
            Deep Legal Research
        </div>

        <div class="card">
            <i class="bi bi-emoji-smile" style="font-size:40px;color:#d4af37;"></i><br><br>
            High Client Satisfaction Rate
        </div>


            <div class="card">
            <i class="bi bi-lightbulb" style="font-size:40px;color:#d4af37;"></i><br><br>
           Smart Legal Strategies
        </div>

            
    </div>
</section>


  <!-- Scroll Animations -->
  <script>
    const sections = document.querySelectorAll("section");
    const cards = document.querySelectorAll(".card");

    function onScrollAnimations() {
      const trigger = window.innerHeight * 0.85;

      sections.forEach(sec => {
        const top = sec.getBoundingClientRect().top;
        if (top < trigger) sec.classList.add("visible");
      });

      cards.forEach(card => {
        const top = card.getBoundingClientRect().top;
        if (top < trigger) card.classList.add("visible");
      });
    }

    window.addEventListener("scroll", onScrollAnimations);
    window.addEventListener("load", onScrollAnimations);
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<style>
    /* Footer CSS */
    .footer {
        background-color: #000000 !important; /* Force Black */
        color: #bfbfbf !important;
        padding-top: 70px;
        border-top: 4px solid #e49f21ff; /* Gold Border */
        font-family: 'Poppins', sans-serif;
        margin-top: auto;
    }

    .footer h5 {
        color: #fff !important;
        font-family: 'Playfair Display', serif;
        margin-bottom: 25px;
        font-size: 22px;
        letter-spacing: 1px;
    }

    .footer a {
        color: #999 !important;
        text-decoration: none !important;
        transition: all 0.3s ease;
        display: block;
        margin-bottom: 8px;
    }

    .footer a:hover {
        color: #e49f21ff !important; /* Gold Hover */
        padding-left: 10px;
    }

/* Top Bar Design */
.top-bar {
    background-color: #000;      /* Black Background */
    color: #fff;                 /* White Text */
    font-size: 14px;
    padding: 12px 20px;         
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #333;
    
}

/* Icons & Links Color (Gold) */
.top-bar a, .top-bar i {
    color: #d4af37;
    margin-left: 10px;
    text-decoration: none;
    transition: 0.3s;
}

.top-bar a:hover { color: #fff; }

    .footer-bottom {
        background-color: #000 !important;
        padding: 20px 0;
        margin-top: 50px;
        border-top: 1px solid #222;
        text-align: center;
        color: #666 !important;
    }
    /* ========================================= */
    /* MOBILE RESPONSIVE (CARDS ONLY)            */
    /* ========================================= */
    @media screen and (max-width: 768px) {
        
        /* 1. Cards ko Stack karo (Ek line mein Ek) */
        .cards, .review-grid, .row {
            display: grid !important;
            grid-template-columns: 1fr !important;
            gap: 20px !important;
        }

        /* 2. Text Sizes adjust karo */
        h1, h2 { font-size: 28px !important; text-align: center; }
        p { font-size: 14px !important; text-align: justify; padding: 0 10px; }

        /* 3. Top Bar Fix */
        .top-bar {
            flex-direction: column;
            height: auto;
            padding: 10px;
            text-align: center;
        }
        
        /* 4. Footer Center */
        .footer .col-lg-4 {
            text-align: center !important;
            margin-bottom: 30px;
        }
    }
    
</style>

<footer class="footer">
    <div class="container">
      <div class="row gy-4">
        
        <div class="col-lg-4 col-md-6">
          <h5><i class="fa-solid fa-scale-balanced me-2"></i>THE LAWYER</h5>
          <p>Empowering justice through experience, precision, and relentless advocacy.</p>
          <p style="font-style:italic; color:#c5a059;">“Justice delayed is justice denied.”</p>
          <div class="social-icons mt-4">
            <a href="https://web.facebook.com/" target="_blank"><i class="fab fa-facebook-f"></i></a>
            <a href="https://www.linkedin.com/feed/" target="_blank"><i class="fab fa-linkedin-in"></i></a>
            <a href="https://x.com/" target="_blank"><i class="fab fa-twitter"></i></a>
            <a href="https://www.instagram.com/" target="_blank"><i class="fab fa-instagram"></i></a>
          </div>
        </div>

        <div class="col-lg-4 col-md-6">
          <h5>Explore</h5>
          <ul class="list-unstyled mt-3">
            <li><a href="home.php"><i class="fa fa-chevron-right me-2"></i>Home</a></li>
            <li><a href="about.php"><i class="fa fa-chevron-right me-2"></i>About Our Firm</a></li>
            <li><a href="select lawyer.php"><i class="fa fa-chevron-right me-2"></i>Our Services</a></li>
            <li><a href="review.php"><i class="fa fa-chevron-right me-2"></i>Reviews</a></li>
            <li><a href="join_lawyer.php" style="color:#c5a059; font-weight:bold;"><i class="fa fa-briefcase me-2"></i>Join as Lawyer</a></li>
          </ul>
        </div>

        <div class="col-lg-4 col-md-12">
          <h5>Get In Touch</h5>
          <p><i class="fa-solid fa-location-dot me-2"></i> 17 Clifton Rd, Karachi, Pakistan</p>
          <p><i class="fa-solid fa-phone me-2"></i> +92 (21) 3512-7789</p>
          <p><i class="fa-solid fa-envelope me-2"></i> info@thelawyer.com</p>
          
          <br>
      <a href="contact.php" 
   style="display: inline-block; border: 2px solid #c5a059; padding: 10px 25px; border-radius: 5px; color: #c5a059; text-decoration: none; font-weight: bold; transition: 0.3s; background-color: transparent;"
   onmouseover="this.style.backgroundColor='#c5a059'; this.style.color='#000000';"
   onmouseout="this.style.backgroundColor='transparent'; this.style.color='#c5a059';">
   CONTACT US
</a>

        </div>
      </div>
      <div class="footer-bottom mt-5">
        <p>&copy; 2025 <strong>THE LAWYER</strong> | All Rights Reserved</p>
      </div>
    </div>
</footer>

 

</body>



</html>
