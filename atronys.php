<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Attorneys | The Lawyer</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Playfair+Display:wght@400;600&display=swap" rel="stylesheet">

  
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
    /* 2. Navbar Font Fix (Ye magic karega) */
    .navbar-brand, .nav-link, .top-bar, .btn {
        font-family: 'Playfair Display', serif !important;
        letter-spacing: 0.5px; /* Thoda sa gap taake saaf dikhe */
    }
</style>
<style>
    /* --- NAVBAR BUTTONS SIZE FIX --- */
    .navbar .btn {
        padding: 10px 25px !important; /* Button ko chaudai aur lambai di */
        font-size: 16px !important;    /* Text ka size bada kiya */
        font-weight: bold !important;  /* Text ko mota kiya */
        border-radius: 5px !important; /* Konay thode gol kiye */
        min-width: 100px;              /* Kam se kam itna chauda rahega */
    }
</style>
    <style>

        .top-bar {
  background-color: #000;
  color: #fff;
  font-size: 14px;
}

.top-bar a {
  color: #d4af37; /* gold accent */
  margin-left: 10px;
  text-decoration: none;
}

.top-bar a:hover {
  color: #fff;
}

/* ====== Navbar ====== */
.navbar {
  background-color: #111 !important;
  border-bottom: 2px solid #d4af37;
}

.navbar-brand {
  color: #d4af37 !important;
  font-size: 24px;
  letter-spacing: 1px;
}

.nav-link {
  color: #fff !important;
  font-weight: 500;
  text-transform: uppercase;
  margin: 0 8px;
  transition: color 0.3s;
}

.nav-link:hover,
.nav-link.active {
  color: #d4af37 !important;
}

.dropdown-menu {
  background-color: #222;
  border: 1px solid #d4af37;
}

.dropdown-item {
  color: #fff;
}

.dropdown-item:hover {
  background-color: #d4af37;
  color: #000;
}

.btn-danger {
  background-color: #d4145a;
  border: none;
}

.btn-danger:hover {
  background-color: #b3124a;
}
        body {
            background: #0d0d0d;
            color: #ddd;
            font-family: 'Lato', sans-serif;
        }

        /* Hero Section */
        .hero {
            text-align: center;
            padding: 80px 20px 50px 20px;
            background: url('https://images.unsplash.com/photo-1593642632823-8f785ba67e45?auto=format&fit=crop&w=1950&q=80') center/cover no-repeat;
            color: #fff;
            position: relative;
        }

        .hero::after {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.6);
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 48px;
            margin-bottom: 15px;
            color: #d4af37;
        }

        .hero p {
            font-size: 20px;
            color: #eee;
        }

        /* Attorney Cards */
        .attorney-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            padding: 50px 10%;
        }

        .attorney-card {
            background: #111;
            border: 1px solid #222;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.4s ease;
            text-align: center;
        }

        .attorney-card:hover {
            border-color: #d4af37;
            box-shadow: 0 0 15px rgba(212, 175, 55, 0.4);
            transform: translateY(-5px);
        }

        .attorney-card img {
            width: 100%;
            height: 300px;
            object-fit: contain;
        }

        .attorney-card h4 {
            color: #d4af37;
            margin: 15px 0 5px 0;
        }

        .attorney-card h5 {
            color: #ccc;
            font-weight: 400;
            margin-bottom: 10px;
        }

        .attorney-card p {
            color: #bbb;
            font-size: 14px;
            padding: 0 15px 15px 15px;
        }

        .attorney-card .social-icons a {
            color: #d4af37;
            margin: 0 5px;
            font-size: 18px;
            transition: 0.3s;
        }

        .attorney-card .social-icons a:hover {
            color: #fff;
        }

        /* Expertise / Achievements */
        .expertise {
            text-align: center;
            padding: 60px 10%;
        }

        .expertise h2 {
            font-family: 'Playfair Display', serif;
            font-size: 38px;
            color: #d4af37;
            margin-bottom: 20px;
        }

        .expertise-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .expertise-card {
            background: #111;
            padding: 25px;
            border-radius: 12px;
            border: 1px solid #222;
            transition: all 0.4s ease;
        }

        .expertise-card:hover {
            border-color: #d4af37;
            box-shadow: 0 0 15px rgba(212, 175, 55, 0.4);
        }

        .expertise-card i {
            font-size: 40px;
            color: #d4af37;
            margin-bottom: 15px;
        }

        .expertise-card h4 {
            color: #fff;
            margin-bottom: 10px;
        }

        .expertise-card p {
            color: #ccc;
            font-size: 15px;
        }

        /* CTA Section */
        .cta {
            text-align: center;
            padding: 60px 20px;
            background: #111;
        }

        .cta h2 {
            font-family: 'Playfair Display', serif;
            font-size: 38px;
            color: #d4af37;
            margin-bottom: 20px;
        }

        .cta a {
            font-size: 18px;
            padding: 12px 30px;
        }

           body {
      background: #111;
      color: #fff;
      font-family: 'Poppins', sans-serif;
    }

    .footer {
      position: relative;
      overflow: hidden;
      background: linear-gradient(135deg, #000 0%, #111 50%, #0a0a0a 100%);
      color: #f8d23a;
      padding: 80px 0 40px;
    }

    /* Moving golden light sweep */
    .footer::before {
      content: "";
      position: absolute;
      top: 0;
      left: -100%;
      width: 200%;
      height: 100%;
      background: linear-gradient(120deg, transparent, rgba(255, 215, 0, 0.1), transparent);
      animation: shine 6s infinite linear;
    }

    @keyframes shine {
      0% { transform: translateX(-100%); }
      100% { transform: translateX(100%); }
    }

    .footer h5 {
      color: #f8d23a;
      font-weight: 600;
      margin-bottom: 25px;
      letter-spacing: 1px;
    }

    .footer p {
      color: #bbb;
      line-height: 1.8;
    }

    .footer a {
      color: #f8d23a;
      text-decoration: none;
      transition: all 0.3s ease;
    }

    .footer a:hover {
      color: #fff;
      text-shadow: 0 0 10px #f8d23a;
    }

    .footer .social-icons a {
      display: inline-block;
      width: 45px;
      height: 45px;
      line-height: 45px;
      border: 2px solid #f8d23a;
      border-radius: 50%;
      margin-right: 10px;
      color: #f8d23a;
      transition: 0.4s;
      font-size: 18px;
    }

    .footer .social-icons a:hover {
      background: #f8d23a;
      color: #000;
      box-shadow: 0 0 15px #f8d23a;
      transform: translateY(-4px);
    }

    .footer-quote {
      font-style: italic;
      font-size: 16px;
      border-left: 3px solid #f8d23a;
      padding-left: 15px;
      margin-top: 20px;
      color: #e0e0e0;
    }

    .footer-cta {
  background: transparent;
  color: #f8d23a; /* your signature gold text */
  border: 2px solid #f8d23a;
  border-radius: 8px;
  display: inline-block;
  padding: 12px 25px;
  margin-top: 20px;
  text-transform: uppercase;
  font-weight: 600;
  letter-spacing: 1px;
  transition: 0.3s ease;
  box-shadow: 0 0 10px rgba(248, 210, 58, 0.2);
}

.footer-cta:hover {
  background: #f8d23a;
  color: #000; /* black text on gold hover */
  transform: translateY(-3px);
  box-shadow: 0 0 20px #f8d23a;
}





    .footer-bottom {
      border-top: 1px solid #222;
      margin-top: 50px;
      text-align: center;
      padding-top: 20px;
      color: #888;
      font-size: 14px;
    }

    /* subtle top divider line glow */
    .footer-top-glow {
      height: 3px;
      background: linear-gradient(90deg, transparent, #f8d23a, transparent);
      box-shadow: 0 0 15px #f8d23a;
      margin-bottom: 30px;
    }

    @media (max-width: 768px) {
      .footer { text-align: center; }
      .footer .social-icons a { margin: 5px; }
    }
    </style>
</head>

<body>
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
    <!-- Hero Section -->
    <div class="hero">
        <div class="hero-content">
            <h1>Meet Our Attorneys</h1>
            <p>Dedicated Experts Committed to Delivering Justice and Excellence</p>
        </div>
    </div>

    <!-- Attorney Cards -->
    <section class="attorney-grid">
        <div class="attorney-card">
            <img src="j1.jpg" alt="Attorney 1">
            <h4>Kashmala Navead</h4>
            <h5>Senior Partner | Corporate Law</h5>
            <p>Kashmala has 15+ years of experience in corporate litigation and arbitration, guiding clients with expertise and integrity.</p>
            <div class="social-icons">
               
            </div>
        </div>

        <div class="attorney-card">
            <img src="j3.jpg" alt="Attorney 2">
            <h4>Basheer Bilal</h4>
            <h5>Partner | Criminal Law</h5>
            <p>Basheer specializes in criminal defense and bail matters, with a proven track record in high-profile cases.</p>
            <div class="social-icons">
                
            </div>
        </div>

        <div class="attorney-card">
            <img src="j4.jpg" alt="Attorney 3">
            <h4>Inzamam</h4>
            <h5>Associate | Civil Litigation</h5>
            <p>Inzamam has extensive experience in civil litigation, focusing on dispute resolution and client advocacy.</p>
            <div class="social-icons">
                
            </div>
        </div>

        <div class="attorney-card">
            <img src="j2.jpg" alt="Attorney 4">
            <h4>Mishal Malik</h4>
            <h5>Associate | Family Law</h5>
            <p>Mishal provides expert counsel on family law matters including divorce, custody, and mediation services.</p>
            <div class="social-icons">
               
            </div>
        </div>


        <div class="attorney-card">
    <img src="j5.jpg" alt="Attorney 4">
    <h4>Manahil Arif</h4>
    <h5>Senior Associate | Corporate & Commercial Law</h5>
    <p>Manahil handles high-value corporate transactions, contract structuring, and business compliance matters.</p>
    <div class="social-icons"></div>
    </div>


    <div class="attorney-card">
    <img src="j6.jpg" alt="Attorney 4">
    <h4>Laiba Irfan</h4>
    <h5>Senior Associate | Corporate Litigation</h5>
    <p>Laiba represents corporations in shareholder disputes, commercial conflicts, and high-stakes litigation.</p>
    <div class="social-icons"></div></div>

    </section>

    <!-- Expertise / Achievements -->
    <section class="expertise">
        <h2>Our Expertise & Achievements</h2>
        <div class="expertise-grid">
            <div class="expertise-card">
                <i class="bi bi-award"></i>
                <h4>15+ Years Experience</h4>
                <p>Trusted legal experts with decades of combined experience.</p>
            </div>
            <div class="expertise-card">
                <i class="bi bi-briefcase"></i>
                <h4>500+ Cases Won</h4>
                <p>Successful litigation and resolution across multiple legal domains.</p>
            </div>
            <div class="expertise-card">
                <i class="bi bi-trophy"></i>
                <h4>20+ Awards</h4>
                <p>Recognized nationally for outstanding legal performance.</p>
            </div>
            <div class="expertise-card">
                <i class="bi bi-people-fill"></i>
                <h4>95% Client Satisfaction</h4>
                <p>Long-term relationships and high trust from our clients.</p>
            </div>
        </div>
    </section>

    <!-- Call To Action -->
    <section class="cta">
        <h2>Need Legal Assistance?</h2>
        <p>Contact our expert attorneys today for a consultation tailored to your case.</p>
        <a href="#" class="btn btn-warning btn-lg">Schedule Consultation</a>
    </section>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- ====== NEXT-LEVEL FOOTER ====== -->
 <footer class="footer">
    <div class="footer-top-glow"></div>
    <div class="container">
      <div class="row gy-4">
        
        <div class="col-lg-4 col-md-6">
          <h5><i class="fa-solid fa-scale-balanced me-2"></i>THE LAWYER</h5>
          <p>Empowering justice through experience, precision, and relentless advocacy.</p>
          <p style="font-style:italic; color:#c5a059;">“Justice delayed is justice denied.”</p>
          <div class="social-icons mt-4">
            <a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a>
            <a href="#" target="_blank"><i class="fab fa-linkedin-in"></i></a>
            <a href="#" target="_blank"><i class="fab fa-twitter"></i></a>
            <a href="#" target="_blank"><i class="fab fa-instagram"></i></a>
          </div>
        </div>

        <div class="col-lg-4 col-md-6">
          <h5>Explore</h5>
          <ul class="list-unstyled mt-3">
            <li><a href="about.php"><i class="fa fa-chevron-right me-2"></i>About Our Firm</a></li>
            <li><a href="select_lawyer.php"><i class="fa fa-chevron-right me-2"></i>Areas of Practice</a></li>
            <li><a href="atronys.php"><i class="fa fa-chevron-right me-2"></i>Our Attorneys</a></li>
            <li><a href="contact.php"><i class="fa fa-chevron-right me-2"></i>Contact Us</a></li>
            
            <li><a href="join_lawyer.php" style="color:#c5a059; font-weight:bold;"><i class="fa fa-briefcase me-2"></i>Join as Lawyer</a></li>
          </ul>
        </div>

        <div class="col-lg-4 col-md-12">
          <h5>Get In Touch</h5>
          <p><i class="fa-solid fa-location-dot me-2"></i> 17 Clifton Rd, Karachi, Pakistan</p>
          <p><i class="fa-solid fa-phone me-2"></i> +92 (21) 3512-7789</p>
          <p><i class="fa-solid fa-envelope me-2"></i> info@thelawyer.com</p>
          <a href="contact.php" class="footer-cta"><i class="fa-solid fa-calendar-check me-2"></i>CONTACT US</a>
        </div>

      </div>
      <div class="footer-bottom mt-5">
        <p>&copy; 2025 <strong>THE LAWYER</strong> | All Rights Reserved | </p>
      </div>
    </div>
</footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</body>

</html>
