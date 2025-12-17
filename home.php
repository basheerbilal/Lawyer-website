<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>The Lawyer</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">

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
</style>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="home.css">
  <link rel="stylesheet" href="homme.css">
  <link rel="stylesheet" href="seelawyer.css">
  <link rel="stylesheet" href="maintext.css">
  <!-- <link rel="stylesheet" href="footer.css"> -->

  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400&display=swap" rel="stylesheet">
  

  <style>
    /* --- SLIDER CSS --- */
    .carousel-item {
        height: 85vh;
        background-color: #000;
        position: relative;
    }
    
    .carousel-item img {
        height: 100%;
        width: 100%;
        object-fit: cover;
        opacity: 0.5;
    }

    .carousel-caption {
        top: 50%;
        transform: translateY(-50%);
        bottom: auto;
    }

    .slider-title {
        font-family: 'Playfair Display', serif;
        font-size: 60px;
        color: #e49f21ff;
        font-weight: bold;
        text-shadow: 2px 2px 10px rgba(0,0,0,0.8);
        animation: fadeInDown 1s;
    }

    .slider-text {
        font-family: 'Poppins', sans-serif;
        font-size: 20px;
        color: #fff;
        margin-bottom: 30px;
        animation: fadeInUp 1s;
    }

    .slider-btn {
        display: inline-block;
        background-color: transparent;
        color: #e49f21ff;
        padding: 15px 40px;
        font-size: 18px;
        font-weight: bold;
        text-transform: uppercase;
        text-decoration: none;
        border: 2px solid #c5a059;
        border-radius: 5px;
        transition: all 0.4s ease;
    }

    /* Button Hover Effect */
    .slider-btn:hover {
        background-color: #e49f21ff;
        color: #000;
        box-shadow: 0 0 20px rgba(197, 160, 89, 0.5);
    }
    /* ===================================== */

    @media (max-width: 768px) {
        .slider-title { font-size: 35px; }
        .slider-text { font-size: 14px; }
        .carousel-item { height: 60vh; }
    }
    /* Top Bar Design */
.top-bar {
    background-color: #000;      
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
</style>
</head>
<body>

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
          <li class="nav-item ">
            <a class="nav-link" href="select lawyer.php" >SERVICES</a>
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

        <a href="login.php" class="btn btn-outline-light btn-sm">Login</a>
        <a href="register.php" class="btn btn-warning btn-sm">Register</a>

    <?php } ?>

</div>
  </nav>

  <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
    
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
      <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
      <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
    </div>

    <div class="carousel-inner">

      <div class="carousel-item active">
        <img src="https://images.unsplash.com/photo-1589216532372-1c2a367900d9?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80" alt="Justice">
        <div class="carousel-caption d-none d-md-block">
          <h1 class="slider-title">Justice with Integrity</h1>
          <p class="slider-text">We fight for your rights with honor and dedication.</p>
          <a href="contact.php" class="slider-btn">CONTACT US</a>
        </div>
      </div>

 <div class="carousel-item">
        <img src="https://images.unsplash.com/photo-1589578527966-fdac0f44566c?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80" alt="Dark Legal">
        <div class="carousel-caption d-none d-md-block">
          <h1 class="slider-title">Experienced Attorneys</h1>
          <p class="slider-text">Providing top-tier legal solutions for complex cases.</p>
          
          <a href="about.php" class="slider-btn">ABOUT FIRM</a>
        </div>
      </div>

      <div class="carousel-item">
        <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80" alt="Building">
        <div class="carousel-caption d-none d-md-block">
          <h1 class="slider-title">Corporate Law Experts</h1>
          <p class="slider-text">Your trusted partners in business and civil law.</p>
          
          <a href="select lawyer.php" class="slider-btn">OUR SERVICES</a>
        </div>
      </div>

    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>
  <section class="lawyer-section">
    <h2>Meet the Minds Behind Justice</h2>

    <div class="lawyer-container">
      <div class="lawyer-card">
        <img src="jpg1.jpg" alt="Lawyer 1">
        <h3>Adv. Ahmed Khan</h3>
        <p>Corporate Law Specialist</p>
      </div>

      <div class="lawyer-card">
        <img src="jpg2.jpg" alt="Lawyer 2">
        <h3>Adv. Hamza Ali</h3>
        <p>Criminal Defense Expert</p>
      </div>

      <div class="lawyer-card">
        <img src="jpg5.jpg" alt="Lawyer 3">
        <h3>Adv. Maria Siddiqui</h3>
        <p>Family Rights & Civil Disputes</p>
      </div>
    </div>

    <a href="select lawyer.php" class="see-more-btn">See More</a>
  </section>

  <section class="lawyers-events-section">
    <h2 class="section-title">Lawyers Events</h2>
    <p class="section-subtitle">
      Connect, learn, and lead at Pakistan's most prestigious legal conferences.
    </p>

    <div class="events-grid">
      <div class="event-card">
        <h3>Annual Corporate Law Summit 2026</h3>
        <p class="event-date">📅 November 25, 2026</p>
        <p class="event-location">📍 Serena Hotel, Islamabad</p>
        <p class="event-desc">Explore emerging trends in corporate governance.</p>
        <a href="event_register.php?event_name=Annual Corporate Law Summit" class="event-btn">Register Now</a>
      </div>
       <div class="event-card">
        <h3>Human Rights Advocacy Workshop</h3>
        <p class="event-date">📅 December 10, 2026</p>
        <p class="event-location">📍 Avari Hotel, Lahore</p>
        <p class="event-desc">Hands-on training on international human rights law, PIL, and case strategies.</p>
       <a href="event_register.php?event_name=Human Rights Workshop" class="event-btn">Secure Seat</a>
      </div>

      <div class="event-card">
        <h3>Tax Law Reforms Conference</h3>
        <p class="event-date">📅 January 18, 2026</p>
        <p class="event-location">📍 PC Hotel, Karachi</p>
        <p class="event-desc">Deep dive into FBR reforms, digital taxation, and cross-border tax planning.</p>
       <a href="event_register.php?event_name=Tax Law Reforms Conference" class="event-btn">Learn More</a>
      </div>

      <div class="event-card">
        <h3>Women in Law Leadership Forum</h3>
        <p class="event-date">📅 February 5, 2026</p>
        <p class="event-location">📍 Marriott Hotel, Islamabad</p>
        <p class="event-desc">Empowering female lawyers through mentorship, policy advocacy, and career growth.</p>
        <a href="event_register.php?event_name=Women in Law Leadership Forum" class="event-btn">Join Forum</a>
      </div>

      <div class="event-card">
        <h3>Cyber Law & Data Privacy Summit</h3>
        <p class="event-date">📅 March 12, 2026</p>
        <p class="event-location">📍 Online + Movenpick, Karachi</p>
        <p class="event-desc">Master PECA, GDPR compliance, and cybersecurity laws in the digital age.</p>
        <a href="event_register.php?event_name=Cyber Law Summit" class="event-btn">Register</a>
      </div>

      <div class="event-card">
        <h3>Young Lawyers Bootcamp</h3>
        <p class="event-date">📅 April 20–22, 2026</p>
        <p class="event-location">📍 Bhurban, Murree</p>
        <p class="event-desc">3-day intensive training: courtroom skills, drafting, and client management.</p>
        <a href="event_register.php?event_name=Young Lawyers Bootcamp" class="event-btn">Apply Now</a>
      </div>

    </div>
  </section>

  <section class="lawyers-overview-section">
    <div class="overview-container">
      <div class="overview-text">
        <h2 class="overview-title">Elevate Your Legal Career</h2>
        <p class="overview-subtitle">
          Pakistan’s premier platform for continuing legal education.
        </p>
        <p class="overview-desc">
          Join over <strong>5,000+</strong> lawyers, judges, and legal scholars.
        </p>
        <a href="upcomingevent.php" class="overview-cta">Explore Upcoming Events →</a>
      </div>
      <div class="overview-image">
        <div class="image-placeholder">
          <span role="img" aria-label="scales of justice">⚖️</span>
        </div>
      </div>
    </div>
  </section>

  <style>
    .see-more-btn {
    text-decoration: none; 
    display: inline-block; 
   
}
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

    .social-icons a:hover {
        background: #e49f21ff !important;
        color: #000 !important;
        transform: translateY(-5px);
    }

    .footer-bottom {
        background-color: #000 !important;
        padding: 20px 0;
        margin-top: 50px;
        border-top: 1px solid #222;
        text-align: center;
        color: #666 !important;
    }
    /* ========================================= */
    /* MOBILE RESPONSIVE (HOME PAGE ONLY)        */
    /* ========================================= */
    @media screen and (max-width: 768px) {
        
        /* 1. SLIDER CHOTA KAREIN */
        .carousel-item {
            height: 50vh !important; /* Mobile par height kam */
        }
        .slider-title {
            font-size: 28px !important; /* Heading choti */
        }
        .slider-text {
            font-size: 14px !important; /* Text chota */
            margin-bottom: 15px !important;
        }
        .slider-btn {
            padding: 8px 20px !important; /* Button chota */
            font-size: 14px !important;
        }

        /* 2. LAWYER & EVENT CARDS (Ek ke neeche Ek) */
        .lawyer-container, .events-grid {
            display: grid !important;
            grid-template-columns: 1fr !important; /* Ek line mein ek card */
            gap: 20px !important;
            padding: 20px !important;
        }

        /* 3. HERO SECTION TEXT */
        .hero-title {
            font-size: 35px !important;
        }
        .hero-text {
            font-size: 16px !important;
        }

        /* 4. FOOTER ALIGNMENT */
        .footer .col-lg-4 {
            text-align: center !important; /* Sab center mein */
            margin-bottom: 30px;
        }
        
        /* 5. TOP BAR & NAVBAR ADJUSTMENT */
        .top-bar {
            flex-direction: column;
            height: auto;
            padding: 10px;
            text-align: center;
        }
        .social-icons { margin-top: 5px; }
        
        /* Navbar Mobile View */
        .navbar-collapse {
            background-color: #111;
            padding: 15px;
            border-radius: 5px;
            margin-top: 10px;
            text-align: center;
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

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>