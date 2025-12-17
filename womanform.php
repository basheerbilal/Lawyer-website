<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Women in Law Leadership Forum Registration</title>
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

  /* Floating golden particles */
  .particle {
    position: absolute;
    width: 4px;
    height: 4px;
    background: rgba(212,175,55,0.8);
    border-radius: 50%;
    animation: float 8s linear infinite;
  }

  @keyframes float {
    0% { transform: translateY(100vh) translateX(0); opacity: 0; }
    10% { opacity: 1; }
    100% { transform: translateY(-10vh) translateX(50px); opacity: 0; }
  }

  .box {
    width: 100%;
    max-width: 450px;
    background: rgba(255,255,255,0.05);
    border: 1px solid #d4af37;
    border-radius: 20px;
    padding: 30px;
    backdrop-filter: blur(15px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.7);
    animation: fadeIn 0.8s ease;
    position: relative;
    overflow: hidden;
    z-index: 10;
  }

  .box::before {
    content: '';
    position: absolute;
    top: -50%; left: -50%;
    width: 200%; height: 200%;
    background: radial-gradient(circle, rgba(212,175,55,0.2), transparent 70%);
    animation: rotateBG 20s linear infinite;
  }

  h2 { 
    text-align: center; 
    font-size: 22px;
    color: #d4af37;
    margin-bottom: 20px;
    position: relative;
    z-index: 1;
  }

  label {
    display: block;
    margin: 12px 0 6px;
    font-weight: 500;
    position: relative;
    z-index: 1;
  }

  input, textarea {
    width: 100%;
    padding: 12px;
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,0.2);
    background: rgba(0,0,0,0.5);
    color: #fff;
    outline: none;
    font-size: 14px;
    transition: 0.3s;
    position: relative;
    z-index: 1;
    resize: vertical;
  }

  input:focus, textarea:focus {
    background: rgba(20,20,20,0.7);
    box-shadow: 0 0 15px #d4af37;
    transform: scale(1.02);
  }

  button {
    width: 100%;
    padding: 14px;
    margin-top: 20px;
    border: none;
    border-radius: 14px;
    background: linear-gradient(90deg, #d4af37, #b68a24);
    font-weight: bold;
    font-size: 16px;
    cursor: pointer;
    color: #111;
    transition: 0.3s;
    position: relative;
    z-index: 1;
  }

  button:hover {
    transform: scale(1.05);
    box-shadow: 0 0 20px #d4af37aa;
    animation: pulseBtn 0.6s ease;
  }

  #msg {
    display: none;
    margin-top: 15px;
    padding: 14px;
    background: rgba(212,175,55,0.2);
    color: #fff;
    border-radius: 10px;
    text-align: center;
    font-weight: 500;
    animation: popMsg 0.4s ease;
    position: relative;
    z-index: 1;
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px) scale(0.95); }
    to { opacity: 1; transform: translateY(0) scale(1); }
  }

  @keyframes rotateBG {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
  }

  @keyframes pulseBtn {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
  }

  @keyframes popMsg {
    0% { transform: scale(0.8); opacity: 0; }
    100% { transform: scale(1); opacity: 1; }
  }
</style>
</head>
<body>

<!-- Generate multiple particles -->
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

<form class="box" id="registrationForm">
  <h2>Women in Law Leadership Forum</h2>

  <label>Your Name *</label>
  <input type="text" id="name" required placeholder="Full Name" />

  <label>Email *</label>
  <input type="email" id="email" required placeholder="you@example.com" />

  <label>Phone</label>
  <input type="tel" id="phone" placeholder="03xx-xxxxxxx" />

  <label>Why do you want to participate? *</label>
  <textarea id="reason" required placeholder="Your motivation..." rows="4"></textarea>

  <button type="submit">Submit</button>
  <div id="msg">Registration successful!</div>
</form>

<script>
  const f = document.getElementById('registrationForm');
  const msg = document.getElementById('msg');
  f.addEventListener('submit', (e) => {
    e.preventDefault();
    msg.style.display = 'block';
  });
</script>

</body>
</html>
