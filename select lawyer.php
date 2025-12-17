<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Meet the Minds Behind Justice</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
   <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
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
      font-family: 'Poppins', sans-serif;
      background-color: #000;
      color: #fff;
      margin: 0;
      padding: 0px;
    }

    h2 {
      text-align: center;
      color: #d4af37;
      margin-bottom: 30px;
      text-transform: uppercase;
      letter-spacing: 2px;
    }

    select {
      display: block;
      margin: 0 auto 40px auto;
      padding: 14px 20px;
      font-size: 18px;
      font-weight: 600;
      border-radius: 8px;
      border: 2px solid #d4af37;
      background-color: transparent;
      color: #d4af37;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    select:hover {
      box-shadow: 0 0 10px #d4af37;
    }

    select option {
      background-color: #000;
      color: #d4af37;
    }

    #lawyersContainer {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 25px;
    }

    .lawyer {
      background: rgba(0, 0, 0, 0.7);
      border: 2px solid #d4af37;
      border-radius: 12px;
      width: 260px;
      text-align: center;
      padding: 20px;
      display: none;
      transition: transform 0.3s, box-shadow 0.3s;
      cursor: pointer;
    }

    .lawyer:hover {
      transform: translateY(-5px);
      box-shadow: 0 0 20px #d4af37;
    }

    .lawyer img {
      width: 100%;
      height: 200px;
      object-fit: contain;
      border-radius: 10px;
      margin-bottom: 15px;
      border-bottom: 1px solid #d4af37;
    }

    .lawyer h3 {
      margin: 10px 0 5px 0;
      color: #d4af37;
    }

    .lawyer p {
      font-size: 14px;
      color: #ccc;
    }

    @media screen and (max-width: 600px) {
      .lawyer {
        width: 90%;
      }
    }

    /* Popup styles */
/* Popup Ko Shuru Mein Chupana Zaroori Hai */
    .popup-overlay {
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0,0,0,0.8);
        display: none !important; /* <--- YE LINE ZAROORI HAI */
        z-index: 2000;
    }

    .popup-card {
        position: fixed;
        top: 50%; left: 50%;
        transform: translate(-50%, -50%);
        width: 90%; max-width: 500px;
        background: #111;
        border: 2px solid #d4af37;
        border-radius: 12px;
        display: none !important; /* <--- YE BHI ZAROORI HAI */
        z-index: 2001;
        color: #fff;
        padding: 20px;
        flex-direction: column;
        max-height: 90vh;
        overflow-y: auto;
    }

    .popup-left {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-bottom: 10px;
    }

    .popup-left img {
        width: 120px;
        height: 120px;
        object-fit: contain;
        border-radius: 50%;
        border: 2px solid #d4af37;
    }

    .popup-right {
        flex: 1;
        display: flex;
        flex-direction: column;
        padding-bottom: 10px; /* padding to avoid button sticking */
    }

    .popup-right h2 {
        margin: 0 0 4px;
        font-size: 18px;
        color: #d4af37;
    }

    .p-role {
        font-size: 13px;
        opacity: 0.85;
        margin-bottom: 8px;
    }

    .p-info-box {
        background: rgba(212,175,55,0.15);
        padding: 6px 10px;
        border-left: 4px solid #d4af37;
        border-radius: 6px;
        margin-bottom: 6px;
        font-size: 12px;
    }

    .book-now-big {
        display: inline-block;       /* Button fits content */
        width: auto;                 /* Auto width */
        padding: 8px 16px;           /* Smaller padding */
        text-align: center;
        background: #d4af37;
        color: #000;
        font-weight: 600;
        border-radius: 6px;
        text-decoration: none;
        margin-top: 15px;
        font-size: 14px;
    }

    .close-popup {
        position: absolute;
        right: 12px;
        top: 8px;
        font-size: 26px;
        cursor: pointer;
        color: #d4af37;
    }

    @media (max-width: 768px) {
        .popup-card {
            width: 80%;
            padding: 12px;
        }

        .popup-left img {
            width: 100px;
            height: 100px;
        }

        .popup-right h2 {
            font-size: 16px;
        }

        .p-role, .p-info-box, .book-now-big {
            font-size: 12px;
        }
    }
        body {
      background: #111;
      color: #fff;
      font-family: 'Poppins', sans-serif;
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
    /* MOBILE RESPONSIVE (SERVICES PAGE ONLY)    */
    /* ========================================= */
    @media screen and (max-width: 768px) {

        /* 1. TOP BAR & NAVBAR (Upar Neeche Stack) */
        .top-bar {
            flex-direction: column;
            height: auto;
            padding: 10px;
            text-align: center;
        }
        .social-icons { margin-top: 10px; }
        
        .navbar-collapse {
            background-color: #111;
            padding: 15px;
            text-align: center;
            border-top: 1px solid #333;
        }

        /* 2. SEARCH DROPDOWN (Full Width) */
        select {
            width: 90% !important;
        }

        /* 3. LAWYER CARDS (Bade aur Center) */
        #lawyersContainer {
            padding: 0 !important;
        }
        .lawyer {
            width: 90% !important; /* Mobile par card choura ho */
            margin-bottom: 20px;
        }

        /* 4. POPUP CARD FIX (Sabse Zaroori) */
        /* Mobile par Popup screen se bahar na jaye */
        .popup-card {
            width: 95% !important;
            max-height: 80vh; /* Ziada lamba na ho */
            overflow-y: auto; /* Agar lamba ho to scroll aajaye */
            padding: 15px !important;
            display: block !important; /* Flex hata kar block */
        }

        .popup-left, .popup-right {
            width: 100%;
            display: block;
            text-align: center;
        }

        .popup-left img {
            margin: 0 auto 15px auto; /* Tasveer center mein */
        }

        /* 5. FOOTER */
        .footer .col-lg-4 {
            text-align: center !important;
            margin-bottom: 30px;
        }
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

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<h2 style="margin-top: 10px;">Meet the Minds Behind Justice</h2>

<select id="caseType">
    <option value="">Select Case Type</option>
    <option value="all">All Lawyers</option>
    <option value="divorce">Divorce</option>
    <option value="property">Property</option>
    <option value="family">Family</option>
    <option value="criminal">Criminal</option>
    <option value="corporate">Corporate</option>
    <option value="civil">Civil</option>
    <option value="banking">Banking & Finance</option>
    <option value="cyber">Cyber Crime</option>
</select>

<div id="lawyersContainer">
    <!-- DIVORCE -->
    <div class="lawyer" data-category="divorce">
      <img src="jpg1.jpg" alt="Adv. Ahmed Khan">
      <h3>Adv. Ahmed Khan</h3>
      <p>Divorce Law Expert</p>
    </div>
    <div class="lawyer" data-category="divorce">
      <img src="sara malik.jpg" alt="Adv. Sara Malik">
      <h3>Adv. Sara Malik</h3>
      <p>Family & Divorce Specialist</p>
    </div>
    <div class="lawyer" data-category="divorce">
      <img src="15.jpg" alt="Adv. Omar Yousuf">
      <h3>Adv. Omar Yousuf</h3>
      <p>Divorce Mediation Expert</p>
    </div>
  
    <!-- PROPERTY -->
    <div class="lawyer" data-category="property">
      <img src="9.jpg" alt="Adv. Bilal Sheikh">
      <h3>Adv. Bilal Sheikh</h3>
      <p>Property Case Expert</p>
    </div>
    <div class="lawyer" data-category="property">
      <img src="11.jpg" alt="Adv. Hina Shah">
      <h3>Adv. Hina Shah</h3>
      <p>Property & Land Disputes</p>
    </div>
    <div class="lawyer" data-category="property">
      <img src="17.jpg" alt="Adv. Faisal Khan">
      <h3>Adv. Faisal Khan</h3>
      <p>Real Estate Specialist</p>
    </div>
  
    <!-- FAMILY -->
    <div class="lawyer" data-category="family">
      <img src="10.jpg" alt="Adv. Maria Khalid">
      <h3>Adv. Maria Khalid</h3>
      <p>Family Law Consultant</p>
    </div>
    <div class="lawyer" data-category="family">
      <img src="18.jpg" alt="Adv. Maria Khalid">
      <h3>Adv. Maria Khalid</h3>
      <p>Family Law Consultant</p>
    </div>
    <div class="lawyer" data-category="family">
      <img src="19.jpg" alt="Adv. Samiya Rashid">
      <h3>Adv. Samiya Rashid</h3>
      <p>Child Custody & Family Rights</p>
    </div>
  
    <!-- CRIMINAL -->
    <div class="lawyer" data-category="criminal">
      <img src="12.jpg" alt="Adv. Hamza Ali">
      <h3>Adv. Hamza Ali</h3>
      <p>Criminal Defense Specialist</p>
    </div>
    <div class="lawyer" data-category="criminal">
      <img src="21.jpg" alt="Adv. Nadia Saeed">
      <h3>Adv. Nadia Saeed</h3>
      <p>Criminal Law Expert</p>
    </div>
  
    <!-- CORPORATE -->
    <div class="lawyer" data-category="corporate">
      <img src="29.jpg" alt="Adv. Ayesha Naeem">
      <h3>Adv. Ayesha Naeem</h3>
      <p>Corporate Law Advisor</p>
    </div>
    <div class="lawyer" data-category="corporate">
      <img src="23.jpg" alt="Adv. Zain Iqbal">
      <h3>Adv. Zain Iqbal</h3>
      <p>Business & Corporate Disputes</p>
    </div>
  
    <!-- CIVIL -->
    <div class="lawyer" data-category="civil">
      <img src="13.jpg" alt="Adv. Imran Khalil">
      <h3>Adv. Imran Khalil</h3>
      <p>Civil Case Expert</p>
    </div>
    <div class="lawyer" data-category="civil">
      <img src="24.jpg" alt="Adv. Hamza Khalil">
      <h3>Adv. Hamza Khalil</h3>
      <p>Civil Case Expert</p>
    </div>
    <div class="lawyer" data-category="civil">
      <img src="25.jpg" alt="Adv. Farah Nawaz">
      <h3>Adv. Farah Nawaz</h3>
      <p>Civil Litigation Specialist</p>
    </div>
  
    <!-- BANKING -->
    <div class="lawyer" data-category="banking">
      <img src="26.jpg" alt="Adv. Nida Sultan">
      <h3>Adv. Nida Sultan</h3>
      <p>Banking & Finance Law</p>
    </div>
    <div class="lawyer" data-category="banking">
      <img src="27.jpg" alt="Adv. Ali Raza">
      <h3>Adv. Ali Raza</h3>
      <p>Banking Disputes & Compliance</p>
    </div>
  
    <!-- CYBER -->
    <div class="lawyer" data-category="cyber">
      <img src="14.jpg" alt="Adv. Fahad Iqbal">
      <h3>Adv. Fahad Iqbal</h3>
      <p>Cyber Crime Specialist</p>
    </div>
    <div class="lawyer" data-category="cyber">
      <img src="28.jpg" alt="Adv. Sadia Ahmed">
      <h3>Adv. Sadia Ahmed</h3>
      <p>Cyber Security & Data Law</p>
    </div>
  </div>

<!-- POPUP -->
<div id="popupOverlay" class="popup-overlay" onclick="closeProfile()"></div>
<div id="popupCard" class="popup-card">
  <span class="close-popup" onclick="closeProfile()">×</span>
  <div class="popup-left">
    <img id="pImg" src="" alt="">
  </div>
  <div class="popup-right">
    <h2 id="pName"></h2>
    <p id="pSpec" class="p-role"></p>

    <div class="p-info-box">
      <h4>Experience</h4>
      <p id="pExp"></p>
    </div>
    <div class="p-info-box">
      <h4>Fees</h4>
      <p id="pFee"></p>
    </div>
    <div class="p-info-box">
      <h4>Contact Email</h4>
      <p id="pContact"></p>
    </div>
    <div class="p-info-box">
      <h4>Office Address</h4>
      <p id="pAddress"></p>
    </div>
    <div class="p-info-box">
      <h4>About Lawyer</h4>
      <p id="pBio"></p>
    </div>

    <div style="text-align:center;">
      <a href="signup.html" class="book-now-big">Book Now</a>
    </div>
  </div>
</div>

<script>
const select = document.getElementById('caseType');
const lawyers = document.querySelectorAll('.lawyer');

// Show all lawyers by default
lawyers.forEach(lawyer => lawyer.style.display = 'block');

// Filter by category
select.addEventListener('change', () => {
  const category = select.value;
  lawyers.forEach(lawyer => {
    if(category === "" || category === "all" || lawyer.dataset.category === category){
      lawyer.style.display = 'block';
    } else {
      lawyer.style.display = 'none';
    }
  });
});

const lawyerData = {
  "Adv. Ahmed Khan": { img:"jpg1.jpg", spec:"Divorce Law Expert", exp:"10 Years", fee:"$120 per Session", contact:"ahmed.khan@lawfirm.com", address:"123 Justice Avenue, Karachi", bio:"Highly experienced divorce lawyer handling complex cases."},
  "Adv. Sara Malik": { img:"sara malik.jpg", spec:"Family & Divorce Specialist", exp:"8 Years", fee:"$100 per Session", contact:"sara.malik@lawfirm.com", address:"45 Family Lane, Karachi", bio:"Expert in family law and child custody matters."},
  "Adv. Omar Yousuf": { img:"15.jpg", spec:"Divorce Mediation Expert", exp:"6 Years", fee:"$90 per Session", contact:"omar.yousuf@lawfirm.com", address:"99 Divorce Lane, Karachi", bio:"Specializes in amicable divorce mediation and settlements."},
  "Adv. Bilal Sheikh": { img:"9.jpg", spec:"Property Case Expert", exp:"12 Years", fee:"$110 per Session", contact:"bilal.sheikh@lawfirm.com", address:"78 Land Street, Karachi", bio:"Specialist in property and real estate legal matters."},
  "Adv. Hina Shah": { img:"11.jpg", spec:"Property & Land Disputes", exp:"9 Years", fee:"$105 per Session", contact:"hina.shah@lawfirm.com", address:"22 Land Road, Karachi", bio:"Experienced in resolving property disputes and real estate cases."},
  "Adv. Faisal Khan": { img:"17.jpg", spec:"Real Estate Specialist", exp:"8 Years", fee:"$110 per Session", contact:"faisal.khan@lawfirm.com", address:"101 Property Street, Karachi", bio:"Handles real estate and property disputes efficiently."},
  "Adv. Maria Khalid": { img:"10.jpg", spec:"Family Law Consultant", exp:"7 Years", fee:"$95 per Session", contact:"maria.khalid@lawfirm.com", address:"56 Family Street, Karachi", bio:"Specialist in family law and custody cases."},
  "Adv. Samiya Rashid": { img:"19.jpg", spec:"Child Custody & Family Rights", exp:"7 Years", fee:"$95 per Session", contact:"samiya.rashid@lawfirm.com", address:"88 Family Lane, Karachi", bio:"Specialist in child custody, guardianship, and family law."},
  "Adv. Hamza Ali": { img:"12.jpg", spec:"Criminal Defense Specialist", exp:"11 Years", fee:"$130 per Session", contact:"hamza.ali@lawfirm.com", address:"11 Justice Avenue, Karachi", bio:"Expert criminal defense lawyer handling serious criminal cases."},
  "Adv. Nadia Saeed": { img:"21.jpg", spec:"Criminal Law Expert", exp:"9 Years", fee:"$125 per Session", contact:"nadia.saeed@lawfirm.com", address:"55 Justice Road, Karachi", bio:"Experienced in criminal litigation and defense cases."},
  "Adv. Ayesha Naeem": { img:"29.jpg", spec:"Corporate Law Advisor", exp:"10 Years", fee:"$150 per Session", contact:"ayesha.naeem@lawfirm.com", address:"33 Corporate Lane, Karachi", bio:"Specialist in corporate law and business disputes."},
  "Adv. Zain Iqbal": { img:"23.jpg", spec:"Business & Corporate Disputes", exp:"10 Years", fee:"$140 per Session", contact:"zain.iqbal@lawfirm.com", address:"66 Corporate Lane, Karachi", bio:"Handles corporate disputes and commercial legal matters."},
  "Adv. Imran Khalil": { img:"13.jpg", spec:"Civil Case Expert", exp:"9 Years", fee:"$100 per Session", contact:"imran.khalil@lawfirm.com", address:"44 Civil Street, Karachi", bio:"Experienced civil lawyer handling litigation and disputes."},
  "Adv. Hamza Khalil": { img:"24.jpg", spec:"Civil Case Expert", exp:"8 Years", fee:"$100 per Session", contact:"hamza.khalil@lawfirm.com", address:"77 Civil Street, Karachi", bio:"Expert in civil litigation and legal proceedings."},
  "Adv. Farah Nawaz": { img:"25.jpg", spec:"Civil Litigation Specialist", exp:"7 Years", fee:"$105 per Session", contact:"farah.nawaz@lawfirm.com", address:"22 Civil Avenue, Karachi", bio:"Specialist in civil law disputes and litigation."},
  "Adv. Nida Sultan": { img:"26.jpg", spec:"Banking & Finance Law", exp:"10 Years", fee:"$130 per Session", contact:"nida.sultan@lawfirm.com", address:"33 Finance Road, Karachi", bio:"Expert in banking, finance law, and compliance."},
  "Adv. Ali Raza": { img:"27.jpg", spec:"Banking Disputes & Compliance", exp:"9 Years", fee:"$125 per Session", contact:"ali.raza@lawfirm.com", address:"44 Finance Street, Karachi", bio:"Specialist in banking disputes, finance law, and regulatory compliance."},
  "Adv. Fahad Iqbal": { img:"14.jpg", spec:"Cyber Crime Specialist", exp:"8 Years", fee:"$115 per Session", contact:"fahad.iqbal@lawfirm.com", address:"77 Cyber Avenue, Karachi", bio:"Expert in cybercrime, online fraud, and digital law."},
  "Adv. Sadia Ahmed": { img:"28.jpg", spec:"Cyber Security & Data Law", exp:"8 Years", fee:"$115 per Session", contact:"sadia.ahmed@lawfirm.com", address:"88 Cyber Lane, Karachi", bio:"Expert in cyber security, data privacy, and cybercrime law."}
};
// Show popup
// Popup Kholne Ka Code
function showProfile(name){
  const lawyer = lawyerData[name];
  if(!lawyer) return;

  // Data Bharna
  document.getElementById("pImg").src = lawyer.img;
  document.getElementById("pName").innerText = name;
  document.getElementById("pSpec").innerText = lawyer.spec;
  document.getElementById("pExp").innerText = lawyer.exp;
  document.getElementById("pFee").innerText = lawyer.fee;
  document.getElementById("pContact").innerText = lawyer.contact;
  document.getElementById("pAddress").innerText = lawyer.address;
  document.getElementById("pBio").innerText = lawyer.bio;
  
  // Booking Link Banana
  const bookLink = "book_lawyer.php?lawyer=" + encodeURIComponent(name) + 
                   "&exp=" + encodeURIComponent(lawyer.exp) + 
                   "&fee=" + encodeURIComponent(lawyer.fee) + 
                   "&contact=" + encodeURIComponent(lawyer.contact) + 
                   "&address=" + encodeURIComponent(lawyer.address) + 
                   "&bio=" + encodeURIComponent(lawyer.bio);
  
  document.querySelector('.book-now-big').href = bookLink;

  // Popup Dikhana (Important)
  document.getElementById("popupOverlay").style.setProperty("display", "block", "important");
  document.getElementById("popupCard").style.setProperty("display", "flex", "important");
}

// Popup Band Karne Ka Code
function closeProfile(){
  document.getElementById("popupOverlay").style.setProperty("display", "none", "important");
  document.getElementById("popupCard").style.setProperty("display", "none", "important");
}

// Attach click event
lawyers.forEach(div=>{
  div.addEventListener('click',()=>{
    const name = div.querySelector('h3').innerText;
    showProfile(name);
  });
});
</script>
 

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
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
