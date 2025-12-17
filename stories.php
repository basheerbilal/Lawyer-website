<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Success Stories | Golden Justice Law Firm</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<!-- BOOTSTRAP CSS FIX -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>

body {
  font-family: 'Poppins', sans-serif;
  background: #0a0a0a;
  color: #fff;
  overflow-x: hidden;
  margin:0;
  padding:0;
}

/* HERO */
.hero{
  position:relative;
  height:90vh;
  background: url('https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
  display:flex;
  justify-content:center;
  align-items:center;
  text-align:center;
}
.hero::after {
  content: '';
  position: absolute;
  inset: 0;
  background: rgba(0, 0, 0, 0.35);
}
.hero-content {
  position:relative;
  z-index:2;
  max-width:800px;
  padding:20px;
}
.hero-content h1 {
  color:#f1c40f;
  font-size:3rem;
  text-transform:uppercase;
  letter-spacing:2px;
  margin-bottom:10px;
}
.hero-content p{
  color:#ddd;
  font-size:1.2rem;
}

/* INTRO */
.intro{
  text-align:center;
  padding:60px 20px;
  max-width:850px;
  margin:auto;
}
.intro h2{
  color:#f1c40f;
  font-size:2rem;
  text-transform:uppercase;
  margin-bottom:15px;
}
.intro p{
  color:#ccc;
  font-size:1.05rem;
  line-height:1.7;
}
.divider{
  width:80px;
  height:4px;
  background:#f1c40f;
  margin:25px auto;
  border-radius:2px;
}

/* STORIES */
.stories-new {
  padding: 80px 20px;
  text-align: center;
}
.stories-title {
  font-size: 2.2rem;
  color: #f1c40f;
  text-transform: uppercase;
}
.stories-line {
  width: 100px;
  height: 4px;
  background: #f1c40f;
  margin: 15px auto 50px;
  border-radius: 2px;
}
.stories-container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 35px;
  max-width: 1200px;
  margin: auto;
}
.story-card {
  background: #111;
  border-radius: 12px;
  overflow: hidden;
  border: 1px solid #f1c40f33;
  transition: 0.4s;
  cursor: pointer;
}
.story-card:hover {
  transform: translateY(-8px);
  border-color: #f1c40f;
}
.story-card img {
  width: 100%;
  height: 200px;
  object-fit: cover;
}
.story-info {
  padding: 20px;
  text-align: left;
}
.story-info h3 {
  color: #f1c40f;
  margin-bottom: 8px;
}
.story-info p {
  color: #ccc;
}

/* FOOTER */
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
  text-align: center;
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
.story-card a {
  text-decoration: none;
  color: inherit;
}

.story-card a:hover {
  text-decoration: none;
}
.footer-cta {
  background: transparent;
  color: #f8d23a;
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
  color: #000;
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

/* Top divider glow */
.footer-top-glow {
  height: 3px;
  background: linear-gradient(90deg, transparent, #f8d23a, transparent);
  box-shadow: 0 0 15px #f8d23a;
  margin-bottom: 30px;
}

/* MOBILE */
@media (max-width: 768px) {
  .hero-content h1{font-size:2.2rem}
  .intro h2{font-size:1.6rem}
  .footer { text-align: center; }
  .footer .social-icons a { margin: 5px; }
}

</style>
</head>

<body>

<!-- HERO -->
<section class="hero">
  <div class="hero-content">
    <h1>Our Success Stories</h1>
    <p>Real cases. Real victories. Unwavering pursuit of justice.</p>
  </div>
</section>

<!-- INTRO -->
<section class="intro">
  <div class="divider"></div>
  <h2>Excellence Proven in Every Case</h2>
  <p>Our success stories are not just wins — they’re life-changing moments. Every client, every challenge, every outcome adds to our legacy of trust and justice.</p>
</section>

<!-- STORIES -->
<section class="stories-new">
  <h2 class="stories-title">Our Success Stories</h2>
  <div class="stories-line"></div>

  <div class="stories-container">

    <div class="story-card">
      <a href="copr.php">
      <img src="https://images.unsplash.com/photo-1555374018-13a8994ab246?auto=format&fit=crop&w=800&q=80">
      <div class="story-info">
        <h3>Corporate Defense Victory</h3>
        <p>Multi-million-dollar lawsuit dismissed through strategic legal defense.</p>
      </div></a>
    </div>

    <div class="story-card">
      <a href="civil.php">
      <img src="https://images.unsplash.com/photo-1577412647305-991150c7d163?auto=format&fit=crop&w=800&q=80">
      <div class="story-info">
        <h3>Civil Rights Triumph</h3>
        <p>Protected citizens against discrimination with lasting legal impact.</p>
      </div></a>
    </div>

    <div class="story-card">
      <a href="family.php">
      <img src="https://images.unsplash.com/photo-1505664063603-28e48ca204eb?auto=format&fit=crop&w=800&q=80">
      <div class="story-info">
        <h3>Family Law Resolution</h3>
        <p>Balanced mediation that preserved respect and stability for all parties.</p>
      </div></a>
    </div>

    <div class="story-card">
      <a href="stories.php">
      <img src="https://images.unsplash.com/photo-1522205408450-add114ad53fe?auto=format&fit=crop&w=800&q=80">
      <div class="story-info">
        <h3>Record-Setting Settlement</h3>
        <p>An unprecedented compensation award establishing new accountability.</p>
      </div></a>
    </div>

    <div class="story-card">
      <a href="eni.php">
      <img src="https://images.unsplash.com/photo-1593642532973-d31b6557fa68?auto=format&fit=crop&w=800&q=80">
      <div class="story-info">
        <h3>Environmental Case Victory</h3>
        <p>Landmark ruling protecting local communities from industrial hazards.</p>
      </div></a>
    </div>

    <div class="story-card">
      <a href="cost.html">
      <img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=800&q=80">
      <div class="story-info">
        <h3>Consumer Rights Success</h3>
        <p>Ensured nationwide transparency and fair consumer practices.</p>
      </div></a>
    </div>

  </div>
</section>

<!-- FOOTER -->
<footer class="footer">
  <div class="footer-top-glow"></div>

  <div class="container">
    <div class="row gy-4">

      <!-- Column 1 -->
      <div class="col-lg-4 col-md-6">
        <h5><i class="fa-solid fa-scale-balanced me-2"></i>THE LAWYER</h5>
        <p>Empowering justice through experience, precision, and relentless advocacy.</p>
        <p class="footer-quote">“Justice delayed is justice denied.”</p>
        <div class="social-icons mt-4">
          <a href="#"><i class="fab fa-facebook-f"></i></a>
          <a href="#"><i class="fab fa-linkedin-in"></i></a>
          <a href="#"><i class="fab fa-twitter"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
        </div>
      </div>

      <!-- Column 2 -->
      <div class="col-lg-4 col-md-6">
        <h5>Explore</h5>
        <ul class="list-unstyled mt-3">
          <li><a href="about.php"><i class="fa fa-chevron-right me-2"></i>About Our Firm</a></li>
          <li><a href="#"><i class="fa fa-chevron-right me-2"></i>Areas of Practice</a></li>
          <li><a href="atronys.php"><i class="fa fa-chevron-right me-2"></i>Our Attorneys</a></li>
          <li><a href="stories.php"><i class="fa fa-chevron-right me-2"></i>Success Stories</a></li>
          <li><a href="#"><i class="fa fa-chevron-right me-2"></i>Contact Us</a></li>
        </ul>
      </div>

      <!-- Column 3 -->
      <div class="col-lg-4 col-md-12">
        <h5>Get In Touch</h5>
        <p><i class="fa-solid fa-location-dot me-2"></i>17 Clifton Rd, Karachi, Pakistan</p>
        <p><i class="fa-solid fa-phone me-2"></i> +92 (21) 3512-7789</p>
        <p><i class="fa-solid fa-envelope me-2"></i> info@thelawyer.com</p>
        <a href="#" class="footer-cta">
          <i class="fa-solid fa-calendar-check me-2"></i>Book a Consultation
        </a>
      </div>

    </div>

    <div class="footer-bottom">
      <p>&copy; 2025 <strong>THE LAWYER</strong> | All Rights Reserved</p>
    </div>
  </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
