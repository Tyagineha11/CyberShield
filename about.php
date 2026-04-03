
<style>
/* HERO */
.hero{
  background:#2563eb;
  color:white;
  padding:50px 80px;
  text-align:center;
  margin-top: 71px;
}

.hero h1{
  font-size:2.8rem;
  margin-bottom:15px;
}

.hero p{
  font-size:1.1rem;
  max-width:700px;
  margin:auto;
  opacity:0.95;
}

/* SECTION */
.section{
  padding:46px 80px;
}

.section h2{
  font-size:2.2rem;
  margin-bottom:30px;
  text-align:center;
}

.section p{
  max-width:900px;
  margin:0 auto 20px auto;
  line-height:1.7;
  color:#475569;
  text-align:center;
}

/* CARDS GRID */
.grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
  gap:30px;
  margin-top:50px;
}

.card{
  background:white;
  padding:30px;
  border-radius:15px;
  box-shadow:0 5px 20px rgba(0,0,0,0.05);
  transition:0.3s;
}

.card:hover{
  transform:translateY(-8px);
}

.card h3{
  color:#2563eb;
  margin-bottom:12px;
}

/* WORK STEPS */
.steps{
  display:flex;
  flex-wrap:wrap;
  gap:20px;
  justify-content:center;
  margin-top:40px;
}

.step{
  background:white;
  padding:25px;
  border-radius:12px;
  width:220px;
  text-align:center;
  box-shadow:0 5px 20px rgba(0,0,0,0.05);
}

.step span{
  display:block;
  font-size:1.8rem;
  font-weight:bold;
  color:#2563eb;
  margin-bottom:10px;
}

/* CTA */
.cta{
  background:#e0f2fe;
  padding:80px;
  text-align:center;
}

.btn{
  padding:14px 30px;
  border:none;
  border-radius:8px;
  background:#2563eb;
  color:white;
  font-size:1rem;
  cursor:pointer;
  margin-top:15px;
}

.btn:hover{
  background:#1e40af;
}

/* FOOTER */
footer{
  background:#0f172a;
  color:white;
  text-align:center;
  padding:25px;
}

/* ANIMATION */
.fade{
  opacity:0;
  transform:translateY(40px);
  transition:1s;
}

.show{
  opacity:1;
  transform:translateY(0);
}

/* ========================= */
/* 📱 RESPONSIVE DESIGN */
/* ========================= */

/* TABLET */
@media(max-width:1024px){

  .hero{
    padding:70px 40px;
  }

  .section{
    padding:80px 40px;
  }

  .cta{
    padding:60px 40px;
  }
}

/* MOBILE */
@media(max-width:768px){

  .hero{
    padding:99px 20px;
  }

  .hero h1{
    font-size:2rem;
  }

  .hero p{
    font-size:1rem;
  }

  .section{
    padding:60px 20px;
  }

  .section h2{
    font-size:1.8rem;
  }

  .section p{
    font-size:0.95rem;
  }

  .grid{
    gap:20px;
  }

  .card{
    padding:25px;
  }

  .steps{
    flex-direction:column;
    align-items:center;
  }

  .step{
    width:100%;
    max-width:300px;
  }

  .cta{
    padding:50px 20px;
  }

  .btn{
    width:100%;
  }
}

/* SMALL MOBILE */
@media(max-width:480px){

  .hero h1{
    font-size:1.6rem;
  }

  .hero p{
    font-size:0.9rem;
  }

  .btn{
    font-size:0.9rem;
    padding:12px;
  }

}
</style>

<?php include("header.php")?>
<!-- HERO -->
<section class="hero">
  <h1>About Our Platform</h1>
  <h3>Empowering a Safer Digital World with AI Security</h3>
    <p>
        CyberShield is an advanced AI-powered cybersecurity platform designed to detect, prevent, and protect users from online fraud, phishing attacks, and digital threats in real time.
    </p>
</section>

<!-- PURPOSE -->
<section class="section fade">
  <h2>Our Purpose</h2>
  <p>
   CyberShield is built with a mission to make the internet safer and more secure for everyone, regardless of their technical knowledge or experience. In today’s digital era, cyber threats are constantly evolving and becoming more advanced, targeting users through phishing attacks, fake websites, malicious links, and online scams. To combat these challenges, our platform leverages intelligent AI-powered systems that continuously analyze and detect suspicious activities in real time. By identifying potential risks before they can harm users, CyberShield ensures proactive protection rather than reactive solutions. Our goal is not only to secure user data but also to create awareness about cyber safety, helping individuals make smarter and safer decisions while using the internet. With a strong focus on accuracy, speed, and reliability, CyberShield delivers a complete digital protection ecosystem that safeguards personal information, builds trust, and promotes a safer online experience for everyone.
  </p>
</section>

<!-- CYBER THREATS -->
<section class="section fade">
  <h2>Cyber Threats Awareness</h2>

  <div class="grid">
    <div class="card">
      <h3>Phishing Attacks</h3>
      <p>Fake websites and emails designed to steal your passwords, OTPs, and sensitive data. CyberShield detects and blocks them instantly.</p>
    </div>

    <div class="card">
      <h3>Online Scams</h3>
      <p>Fraudulent messages and offers that trick users into sending money or personal details.</p>
    </div>

    <div class="card">
      <h3>Password Breaches</h3>
      <p>Weak or reused passwords can easily be cracked by attackers leading to account compromise.</p>
    </div>

    <div class="card">
      <h3>Malicious Links</h3>
      <p>Dangerous URLs that install malware or redirect users to fake login pages.</p>
    </div>
  </div>
</section>

<!-- HOW IT WORKS -->
<section class="section fade">
  <h2>How It Works</h2>
  <div class="steps">
    <div class="step">
      <span>1</span>
      <p>Register Your Secure Account</p>
    </div>
    <div class="step">
      <span>2</span>
      <p>Enter Suspicious Content (Message, Link, Password)</p>
    </div>
    <div class="step">
      <span>3</span>
      <p>AI System Analyzes Risk in Real-Time</p>
    </div>
    <div class="step">
      <span>4</span>
      <p>Get Instant Security Report & Protection Advice</p>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta fade">
  <h2>Stay One Step Ahead of Cyber Threats</h2>
  <button class="btn" onclick="location.href='signup.php'">Create Free Account</button>
</section>



<script>
const faders = document.querySelectorAll(".fade");
const appear = new IntersectionObserver(entries=>{
  entries.forEach(entry=>{
    if(entry.isIntersecting){
      entry.target.classList.add("show");
    }
  });
});
faders.forEach(el=>{
  appear.observe(el);
});
</script>

<?php include("footer.php")?>
