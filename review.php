<!DOCTYPE html>
<html lang="en">
 

<head>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>The Lawyer</title>
  <style>


/* ====== Navbar ====== */
.navbar {
  background-color: #111 !important;
  border-bottom: 1px solid #d4af37;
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

/* General */
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: #000;
    color: #fff;
    overflow-x: hidden;
}

header {
    text-align: center;
    padding: 2rem;
}

header h1 {
    font-family: 'Playfair Display', serif;
    font-size: 2.5rem;
    color: #D4AF37;
}

header p {
    font-size: 1.1rem;
    color: #fff;
}
#justice-scale {
    position: fixed;
    top:50%;
    left:50%;
    font-size:10rem;
    color: rgba(212,175,55,0.05);
    transform: translate(-50%, -50%) rotate(0deg);
    animation: rotateScale 60s linear infinite;
    z-index:-1;
}

@keyframes rotateScale {
    from {transform: translate(-50%, -50%) rotate(0deg);}
    to {transform: translate(-50%, -50%) rotate(360deg);}
}

/* Carousel */
.carousel-section {
    display: flex;
    align-items: center;
    position: relative;
    margin: 2rem;
}

.carousel-container {
    display: flex;
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    scroll-behavior: smooth;
    gap: 1rem;
    padding: 1rem;
}

.carousel-container::-webkit-scrollbar {
    display: none;
}

.carousel-btn {
    background: linear-gradient(45deg,#D4AF37,#FFD700);
    border:none;
    color:#000;
    font-size:2rem;
    cursor:pointer;
    padding:0.5rem 1rem;
    border-radius:50%;
    box-shadow: 0 0 15px rgba(212,175,55,0.5);
    z-index:1;
}

.carousel-btn:hover {
    box-shadow: 0 0 25px rgba(212,175,55,0.8);
}

.left {margin-right:1rem;}
.right {margin-left:1rem;}

.reviewer-img {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
}


/* Lawyer Card */
.lawyer-card {
    flex: 0 0 250px;
    background: #111;
    border: 2px solid #D4AF37;
    border-radius: 15px;
    padding: 1rem;
    text-align: center;
    scroll-snap-align: start;
    transition: transform 0.3s, box-shadow 0.3s;
    position: relative;
}

.lawyer-card:hover {
    transform: scale(1.05);
    box-shadow: 0 0 25px rgba(212,175,55,0.7);
}

.lawyer-card img {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    border: 2px solid #D4AF37;
    object-fit: cover;
}

.lawyer-card h3 {
    margin: 0.5rem 0 0;
    color:#D4AF37;
}

.lawyer-card p {margin:0.3rem 0;}
.tagline {font-style: italic; font-size:0.9rem;}
.rating {font-weight:bold; font-size:1.2rem; margin-top:0.5rem;}

/* Reviews */
.reviews .review {
    background: #222;
    border: 1px solid #D4AF37;
    border-radius: 10px;
    padding: 0.5rem;
    margin-top:0.5rem;
    display:flex;
    gap:0.5rem;
    align-items:center;
}

.reviews .review img {
    width:40px;
    height:40px;
    border-radius:50%;
    object-fit:cover;
}

.reviews .review .text {flex:1;}
.reviews .review .delete-btn {
    background:red;
    border:none;
    color:#fff;
    border-radius:50%;
    cursor:pointer;
    width:25px; height:25px;
}

/* Form */
.review-form-section {
    background:#111;
    margin:2rem;
    padding:2rem;
    border:2px solid #D4AF37;
    border-radius:15px;
}

.review-form-section h2 {
    color:#D4AF37;
    text-align:center;
}

.review-form-section form {
    display:flex;
    flex-direction:column;
    gap:1rem;
}

.review-form-section input, 
.review-form-section select, 
.review-form-section textarea, 
.review-form-section button {
    padding:0.7rem;
    border-radius:10px;
    border:1px solid #D4AF37;
    background:#222;
    color:#fff;
    font-size:1rem;
}

.review-form-section button {
    background: linear-gradient(45deg,#D4AF37,#FFD700);
    border:none;
    cursor:pointer;
    font-weight:bold;
    transition:0.3s;
}

.review-form-section button:hover {
    box-shadow: 0 0 25px rgba(212,175,55,0.8);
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


</style>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Custom CSS -->
  <link rel="stylesheet" href="style.css">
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
          <!-- <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">SERVICES</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="#">Criminal</a></li>
              <li><a class="dropdown-item" href="#">Divorce</a></li>
              <li><a class="dropdown-item" href="#">Affidavit</a></li>
              <li><a class="dropdown-item" href="#">Civil Rights</a></li>
              <li><a class="dropdown-item" href="#">Family law</a></li>
            </ul>
          </li> -->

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

 
  
 

  <div id="background"></div>
<div id="justice-scale">⚖️</div>

<header>
    <h1>Client Reviews & Ratings</h1>
    <p>Trusted by clients. Reviewed by experience.</p>
</header>

<!-- Carousel Section -->
<section class="carousel-section">
    <div class="carousel-container" id="carousel">
        <!-- Lawyer Cards -->
        <div class="lawyer-card" data-name="Adv.Ayesha Naeem" data-rating="4.8">
            <img src="23.jpg" alt="Adv.Ayesha Naeem">
            <h3>Adv.Ayesha Naeem</h3>
            <p>Carporate Law | New York</p>
            <p class="tagline">Expert in Carporate Law Advisor</p>
            <p class="rating">0</p>
            <div class="reviews"></div>
        </div>

        <div class="lawyer-card" data-name="Adv.Sadia Ahmed" data-rating="4.9">
            <img src="28.jpg" alt="Adv.Sadia Ahmed">
            <h3>Adv.Sadia Ahmed</h3>
            <p>Cyber Security | Los Angeles</p>
            <p class="tagline">Expert in Cyber Security & Data Law</p>
            <p class="rating">0</p>
            <div class="reviews"></div>
        </div>

        <div class="lawyer-card" data-name="Adv.Ahmed Khan" data-rating="4.7">
            <img src="jpg1.jpg" alt="Adv.Ahmed Khan">
            <h3>Adv.Ahmed Khan</h3>
            <p>Divorce Law | Chicago</p>
            <p class="tagline">Expert in Divorce Law</p>
            <p class="rating">0</p>
            <div class="reviews"></div>
        </div>

        <div class="lawyer-card" data-name="Adv.Hamza Ali (Houston)" data-rating="4.6">
            <img src="12.jpg" alt="Adv.Hamza Ali">
            <h3>Adv.Hamza Ali</h3>
            <p>Criminal Specialist| Houston</p>
            <p class="tagline">Expert in Criminal Specialist Defence</p>
            <p class="rating">0</p>
            <div class="reviews"></div>
        </div>

        <div class="lawyer-card" data-name="Adv.Hamza Ali (Denver)" data-rating="4.8">
            <img src="12.jpg" alt="Adv.Hamza Ali">
            <h3>Adv.Hamza Ali</h3>
            <p>Criminal Defence Specialist | Denver</p>
            <p class="tagline">Expert in Criminal Defence Specialist </p>
            <p class="rating">0</p>
            <div class="reviews"></div>
        </div>

        <div class="lawyer-card" data-name="Adv.Samiya Rashid" data-rating="4.8">
            <img src="19.jpg" alt="Adv.Samiya Rashid">
            <h3>Adv.Samiya Rashid</h3>
            <p>Child Custody| Miami</p>
            <p class="tagline">Expert in Child custody & Family Rights </p>
            <p class="rating">0</p>
            <div class="reviews"></div>
        </div>

        <div class="lawyer-card" data-name="Adv.Nadia Saeed" data-rating="4.9">
            <img src="21.jpg" alt="Adv.Nadia Saeed">
            <h3>Adv.Nadia Saeed</h3>
            <p>Criminal Law | Boston</p>
            <p class="tagline">Expert in Criminal Law</p>
            <p class="rating">0</p>
            <div class="reviews"></div>
        </div>

        <div class="lawyer-card" data-name="Adv.Maria Khalid" data-rating="4.7">
            <img src="10.jpg" alt="Adv.Maria Khalid">
            <h3>Adv.Maria Khalid</h3>
            <p>Family Law Consultant | San Francisco</p>
            <p class="tagline">Expert in Family Law</p>
            <p class="rating">0</p>
            <div class="reviews"></div>
        </div>

        <div class="lawyer-card" data-name="Adv.Hina Shah" data-rating="4.7">
            <img src="11.jpg" alt="Adv.Hina Shah">
            <h3>Adv.Hina Shah</h3>
            <p>Property & Land Disputes| San Francisco</p>
            <p class="tagline">Expert in Property & Land Disputes</p>
            <p class="rating">0</p>
            <div class="reviews"></div>
        </div>

        <div class="lawyer-card" data-name="Adv.Sara Malik" data-rating="4.7">
            <img src="sara malik.jpg" alt="Adv.Sara Malik">
            <h3>Adv.Sara Malik</h3>
            <p>Family & Divorce Specialist | San Francisco</p>
            <p class="tagline">Expert in Family & Divorce Law</p>
            <p class="rating">0</p>
            <div class="reviews"></div>
        </div>

        <div class="lawyer-card" data-name="Adv.Bilal Sheikh" data-rating="4.6">
            <img src="9.jpg" alt="Adv.Bilal Sheikh">
            <h3>Adv.Bilal Sheikh</h3>
            <p>Property Law | Seattle</p>
            <p class="tagline">Expert in Property Law </p>
            <p class="rating">0</p>
            <div class="reviews"></div>
        </div>

        <div class="lawyer-card" data-name="Adv.Omar Yousuf" data-rating="4.9">
            <img src="15.jpg" alt="Adv.Omar Yousuf">
            <h3>Adv.Omar Yousuf</h3>
            <p>Divorce Mediation Expert | Austin</p>
            <p class="tagline">Expert in Divorce Mediation</p>
            <p class="rating">0</p>
            <div class="reviews"></div>
        </div>
    </div>
</section>

<!-- Review Form -->
<section class="review-form-section">
    <h2>Submit a Review</h2>
    <form id="reviewForm">
        <input type="text" id="reviewerName" placeholder="Full Name" required>
        <select id="selectLawyer" required>
            <option value="" disabled selected>Select Lawyer</option>
            <option>Adv.Ayesha Naeem</option>
            <option>Adv.Sadia Ahmed</option>
            <option>Adv.Ahmed Khan</option>
            <option>Adv.Hamza Ali (Houston)</option>
            <option>Adv.Hamza Ali (Denver)</option>
            <option>Adv.Samiya Rashid</option>
            <option>Adv.Nadia Saeed</option>
            <option>Adv.Maria Khalid</option>
            <option>Adv.Hina Shah</option>
            <option>Adv.Sara Malik</option>
            <option>Adv.Bilal Sheikh</option>
            <option>Adv.Omar Yousuf</option>
        </select>
        <select id="caseType" required>
            <option value="" disabled selected>Case Type</option>
            <option>Criminal</option>
            <option>Cyber Security</option>
            <option>Divorce</option>
            <option>Civil</option>
            <option>Family</option>
            <option>Corporate</option>
            <option>Property</option>
        </select>
        <input type="number" id="ratingInput" placeholder="Rating (1-5)" min="1" max="5" step="0.1" required>
        <textarea id="feedback" placeholder="Your Feedback" required></textarea>
        <!-- <input type="file" id="reviewImage" accept="image/*"> -->
        <button type="submit">Submit Review 🔆</button>
    </form>
</section>

<script>
// Animated rating count-up
document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll('.rating').forEach(ratingEl => {
        const target = parseFloat(ratingEl.parentElement.dataset.rating);
        let current = 0;
        const interval = setInterval(() => {
            if(current >= target){
                ratingEl.textContent = target.toFixed(1);
                clearInterval(interval);
            } else {
                current += 0.1;
                ratingEl.textContent = current.toFixed(1);
            }
        }, 50);
    }); 
 //Review form submit
    const form = document.getElementById("reviewForm");
    form.addEventListener("submit", function(e){
        e.preventDefault();

        const lawyerName = document.getElementById("selectLawyer").value;
        const rating = parseFloat(document.getElementById("ratingInput").value).toFixed(1);
        const feedback = document.getElementById("feedback").value;

        const card = document.querySelector(`.lawyer-card[data-name="${lawyerName}"]`);
        if(card){
            card.querySelector(".reviews").innerHTML += `<p>${feedback} - ${rating}⭐</p>`;
            card.dataset.rating = rating; // update card rating
            card.querySelector(".rating").textContent = rating; // update displayed rating
        } else {
            alert("Card not found! Check lawyer name.");
        }

        form.reset();
    });
 });
 const reviewerName = document.getElementById("reviewerName").value;
const lawyerName = document.getElementById("selectLawyer").value;
const caseType = document.getElementById("caseType").value;
const rating = parseFloat(document.getElementById("ratingInput").value).toFixed(1);
const feedback = document.getElementById("feedback").value;
const imageFile = document.getElementById("reviewImage").files[0];

const card = document.querySelector(`.lawyer-card[data-name="${lawyerName}"]`);

if(card){
    const addReview = (imgSrc)=>{
        const reviewDiv = document.createElement('div');
        reviewDiv.classList.add('review');
        reviewDiv.innerHTML = `
            ${imgSrc ? `<img src="${imgSrc}" class="reviewer-img" alt="${reviewerName}">` : ''}
            <div class="text"><strong>${reviewerName}</strong> (${caseType})<br>${feedback}<br>Rating: ${rating}</div>
            <button class="delete-btn">X</button>
        `;
        card.querySelector('.reviews').appendChild(reviewDiv);

        // Delete button
        reviewDiv.querySelector('.delete-btn').addEventListener('click', ()=>{
            reviewDiv.remove();
            updateAverageRating(card);
        });

        updateAverageRating(card);
    }
}

 </script>


  <!-- Bootstrap JS -->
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
