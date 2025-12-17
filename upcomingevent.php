<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Law Firm VIP Legal Events</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    * { margin:0; padding:0; box-sizing:border-box; font-family: 'Poppins', sans-serif; }
    body { background: #0d0d0d; color: #fff; line-height: 1.6; }

    /* Page Header */
    .page-header {
      text-align: center;
      padding: 80px 20px 50px;
      background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1581091215361-c7d5f2e2c722?auto=format&fit=crop&w=1500&q=80') center/cover no-repeat;
      backdrop-filter: blur(2px);
    }
    .page-header h1 { color: #FFD700; font-size: 50px; letter-spacing: 1px; margin-bottom: 10px; }
    .page-header p { color: #fff; font-size: 18px; max-width: 750px; margin: 0 auto; }

    /* Events Grid */
    .events-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
      gap: 30px;
      padding: 50px 20px;
      max-width: 1200px;
      margin: 0 auto;
    }

    /* VIP Event Card Style */
    .event-card {
      background: rgba(255,255,255,0.05);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      padding: 30px;
      border-left: 5px solid #FFD700;
      transition: transform 0.4s, box-shadow 0.4s, border-color 0.4s;
      box-shadow: 0 5px 25px rgba(255,215,0,0.1);
    }
    .event-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 0 35px rgba(255,215,0,0.6);
      border-color: #e6c200;
    }
    .event-card h3 {
      color: #FFD700;
      margin-bottom: 12px;
      font-size: 28px;
      letter-spacing: 0.5px;
    }
    .event-card p { color: #fff; font-size: 16px; margin-bottom: 10px; }

    /* Modal */
    .modal {
      position: fixed; top:0; left:0; right:0; bottom:0;
      background: rgba(0,0,0,0.95);
      display: flex;
      align-items: center;
      justify-content: center;
      visibility: hidden;
      opacity: 0;
      transition: visibility 0s, opacity 0.3s;
      padding: 20px;
      z-index: 1000;
    }
    .modal.active { visibility: visible; opacity: 1; }

    .modal-content {
      background: rgba(255,255,255,0.05);
      backdrop-filter: blur(15px);
      border-radius: 25px;
      padding: 40px;
      max-width: 800px;
      width: 100%;
      position: relative;
      color: #fff;
      box-shadow: 0 10px 50px rgba(255,215,0,0.3);
    }
    .modal-content h2 { color: #FFD700; margin-bottom: 20px; font-size: 30px; }
    .modal-content p { margin-bottom: 15px; font-size: 17px; }

    .modal-close {
      position: absolute; top: 20px; right: 25px;
      font-size: 28px; cursor: pointer; color: #FFD700;
    }

    @media (max-width: 768px){
      .page-header h1 { font-size: 38px; }
      .page-header p { font-size: 16px; }
    }
  </style>
</head>
<body>

  <!-- VIP Header -->
  <section class="page-header">
    <h1>Law Firm VIP Legal Events</h1>
    <p>Step into the world of elite legal insights, high-profile workshops, and networking opportunities curated for top lawyers.</p>
  </section>

  <!-- VIP Events Grid -->
  <section class="events-container">
    <div class="event-card">
      <h3>Corporate Law Masterclass</h3>
      <p>📅 March 15, 2026 | ⏰ 10:30 AM</p>
      <p>📍 Pearl Continental, Karachi</p>
      <p>Advanced VIP session on corporate governance, mergers, acquisitions, and high-profile contract negotiations.</p>
      <button class="btn" onclick="openModal('corporate')">Details</button>
    </div>

    <div class="event-card">
      <h3>International Arbitration Forum</h3>
      <p>📅 April 10–12, 2026 | ⏰ 09:00 AM</p>
      <p>📍 Serena Hotel, Islamabad</p>
      <p>Exclusive VIP insights into cross-border dispute resolution, arbitration strategies, and legal risk management.</p>
      <button class="btn" onclick="openModal('arbitration')">Details</button>
    </div>

    <div class="event-card">
      <h3>Women in Law Leadership Forum</h3>
      <p>📅 February 18, 2026 | ⏰ 11:00 AM</p>
      <p>📍 Islamabad Marriott</p>
      <p>Empowering female lawyers with VIP mentorship, career advancement, and legal networking opportunities.</p>
      <button class="btn" onclick="openModal('womenglobal')">Details</button>
    </div>

    <div class="event-card">
      <h3>Tax & Financial Compliance Conference</h3>
      <p>📅 January 20, 2026 | ⏰ 10:00 AM</p>
      <p>📍 Avari Towers, Lahore</p>
      <p>VIP-level analysis of taxation laws, corporate compliance, and legal strategies for financial planning.</p>
      <button class="btn" onclick="openModal('taxcompliance')">Details</button>
    </div>

    <div class="event-card">
      <h3>Human Rights Legal Workshop</h3>
      <p>📅 December 15, 2025 | ⏰ 09:30 AM</p>
      <p>📍 Pearl Continental, Islamabad</p>
      <p>Interactive VIP workshop on PIL, international human rights, and litigation strategies for lawyers.</p>
      <button class="btn" onclick="openModal('humanrights')">Details</button>
    </div>
  </section>

  <!-- VIP Modal -->
  <div class="modal" id="modal">
    <div class="modal-content">
      <span class="modal-close" onclick="closeModal()">&times;</span>
      <h2 id="modal-title">Event Title</h2>
      <p id="modal-date">Date & Time</p>
      <p id="modal-venue">Venue</p>
      <p id="modal-description">Detailed description goes here...</p>
    </div>
  </div>

  <script>
    const modal = document.getElementById('modal');
    const modalTitle = document.getElementById('modal-title');
    const modalDate = document.getElementById('modal-date');
    const modalVenue = document.getElementById('modal-venue');
    const modalDescription = document.getElementById('modal-description');

    const events = {
      corporate: {
        title: "Corporate Law Masterclass",
        date: "March 15, 2026 | 10:30 AM",
        venue: "Pearl Continental, Karachi",
        description: "VIP session covering advanced corporate governance, mergers, acquisitions, and high-profile contract negotiations."
      },
      arbitration: {
        title: "International Arbitration Forum",
        date: "April 10–12, 2026 | 09:00 AM",
        venue: "Serena Hotel, Islamabad",
        description: "Elite VIP insights into cross-border arbitration, dispute resolution, and legal risk management strategies."
      },
      womenglobal: {
        title: "Women in Law Leadership Forum",
        date: "February 18, 2026 | 11:00 AM",
        venue: "Islamabad Marriott",
        description: "Empowering female lawyers through VIP mentorship, networking, and strategic career development."
      },
      taxcompliance: {
        title: "Tax & Financial Compliance Conference",
        date: "January 20, 2026 | 10:00 AM",
        venue: "Avari Towers, Lahore",
        description: "VIP analysis of taxation laws, corporate compliance, and financial legal planning strategies."
      },
      humanrights: {
        title: "Human Rights Legal Workshop",
        date: "December 15, 2025 | 09:30 AM",
        venue: "Pearl Continental, Islamabad",
        description: "Hands-on VIP training on PIL, international human rights, and litigation strategies for lawyers."
      }
    }

    function openModal(eventKey){
      modal.classList.add('active');
      modalTitle.innerText = events[eventKey].title;
      modalDate.innerText = events[eventKey].date;
      modalVenue.innerText = events[eventKey].venue;
      modalDescription.innerText = events[eventKey].description;
    }

    function closeModal(){
      modal.classList.remove('active');
    }
  </script>

</body>
</html>
