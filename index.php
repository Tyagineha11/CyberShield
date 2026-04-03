<?php include ("header.php") ?>
<style>
/* HERO */
.hero{
  padding:120px 80px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-bottom: -45px;
}
.hero-img img{
    height:403px ;
    width:536px ;
    border-radius: 26px;
    margin-top: 14px;
    margin-left: -93px;
}
.hero-text{
  max-width:550px;
}

.hero-text h1{
  font-size:3rem;
  margin-bottom:20px;
  color:#0f172a;
}

.hero-text p{
  font-size:1.1rem;
  margin-bottom:30px;
  color:#475569;
  line-height:1.6;
}

.btn{
  padding:14px 28px;
  border:none;
  border-radius:8px;
  cursor:pointer;
  font-size:1rem;
  margin-right:10px;
  transition:0.3s;
}

.btn-primary{
  background:#2563eb;
  color:white;
}

.btn-primary:hover{
  background:#1e40af;
}

.btn-secondary{
  background:white;
  border:2px solid #2563eb;
  color:#2563eb;
}

.btn-secondary:hover{
  background:#2563eb;
  color:white;
}

/* FEATURES */
.section{
  padding:1px 80px;
  text-align:center;
  margin-bottom: 108px;
}

.section h2{
  font-size:2.2rem;
  margin-bottom:50px;
}

.feature-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
  gap:30px;
}

.card{
  background:white;
  padding:35px;
  border-radius:15px;
  box-shadow:0 5px 20px rgba(0,0,0,0.05);
  transition:0.3s;
}

.card:hover{
  transform:translateY(-8px);
}

.card h3{
  margin-bottom:15px;
  color:#2563eb;
}

/* HOW IT WORKS */
.steps{
  display:flex;
  justify-content:space-between;
  flex-wrap:wrap;
  gap:20px;
}

.step{
  background:white;
  padding:25px;
  border-radius:12px;
  width:23%;
  min-width:220px;
  box-shadow:0 5px 20px rgba(0,0,0,0.05);
}

.step span{
  font-size:1.8rem;
  font-weight:bold;
  color:#2563eb;
}

/* STATS */
.stats{
  background:#2563eb;
  color:white;
  padding:80px 60px;
  display:flex;
  justify-content:space-around;
  text-align:center;
}

.stat h3{
  font-size:2.5rem;
}

/* CTA */
.cta{
  background:#e0f2fe;
  padding:100px 60px;
  text-align:center;
}

.cta h2{
  margin-bottom:20px;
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
/* TABLET */
@media(max-width:1024px){

  .hero{
    padding:100px 40px;
  }

  .section{
    padding:80px 40px;
  }

  .stats{
    padding:60px 40px;
  }
  .hero-img img{
    height:289px ;
    width:394px ;
    border-radius: 26px;
    margin-left: -3px;
    }
}

/* MOBILE */
@media(max-width:768px){

  .hero{
    flex-direction:column;
    text-align:center;
    padding:80px 20px;
  }

  .hero-text h1{
    font-size:2.2rem;
  }

  .hero-text p{
    font-size:1rem;
  }

  .hero-img{
    width:100%;
    height:220px;
  }

  .btn{
    width:100%;
    margin-bottom:10px;
  }

  .section{
    padding:60px 20px;
  }

  .section h2{
    font-size:1.8rem;
  }

  .step{
    width:100%;
  }

  .stats{
    flex-direction:column;
  }

  .stat h3{
    font-size:2rem;
  }

  .cta{
    padding:60px 20px;
  }
  .hero-img img{
    height:289px ;
    width:394px ;
    border-radius: 26px;
    margin-left: -3px;
    }
}

/* SMALL MOBILE */
@media(max-width:480px){

  .hero-text h1{
    font-size:1.8rem;
  }

  .btn{
    font-size:0.9rem;
    padding:12px;
  }
  .hero-img img{
    height:289px ;
    width:370px ;
    border-radius: 26px;
    margin-left: -3px;
    }
    

}

</style>


<section class="hero">
  <div class="hero-text">
    <h1>Next-Generation AI Cyber Protection System</h1>
        <p>
            CyberShield protects you from phishing attacks, fake websites, scam messages, and online fraud using real-time AI detection.
            Our smart system analyzes threats instantly and keeps your digital identity safe 24/7.
        </p>
    <button class="btn btn-primary" onclick="location.href='signup.php'">Get Started</button>
    <button class="btn btn-secondary" onclick="location.href='login.php'">Login</button>
  </div>
  <div class="hero-img">
      <img src="Image/hero-img.png">
  </div>
</section>

<section class="section fade">
  <h2>Our Security Features</h2>
  <div class="feature-grid">
    <div class="card">
      <h3>AI Scam Detection</h3>
        <p>Automatically detects fake SMS, emails, and phishing attempts using smart AI analysis.</p>
    </div>
    <div class="card">
      <h3>Password Security Analyzer</h3>
        <p>Check your password strength and get instant suggestions to make it unbreakable.</p>
    </div>
    <div class="card">
      <h3>Smart URL Scanner</h3>
        <p>Verify suspicious links before clicking and avoid malicious websites instantly.</p>
    </div>
    <div class="card">
      <h3>Real-Time Security Dashboard</h3>
        <p>Monitor your digital safety score and track all security alerts in one place.</p>
    </div>
  </div>
</section>

<section class="section fade">
  <h2>How It Works</h2>
  <div class="steps">
    <div class="step">
      <span>1</span>
      <p>Register Your Secure Account</p>
    </div>
    <div class="step">
      <span>2</span>
      <p>Submit Message, Link or Password</p>
    </div>
    <div class="step">
      <span>3</span>
      <p>AI Detects Risk Level Instantly</p>
    </div>
    <div class="step">
      <span>4</span>
      <p>Get Detailed Security Report</p>
    </div>
  </div>
</section>

<section class="stats">
  <div class="stat">
    <h3>10,000+</h3>
        <p>Threats Detected</p>
  </div>
  <div class="stat">
    <h3>25,000+</h3>
        <p>Security Scans Completed</p>
  </div>
  <div class="stat">
    <h3>99.2%</h3>
        <p>AI Detection Accuracy</p>
  </div>
</section>

<section class="cta fade">
  <h2>Take Control of Your Digital Security Today</h2>
    <p>
    Join thousands of users who trust CyberShield to protect them from cyber threats and online fraud.
    </p><br>
  <button class="btn btn-primary" onclick="location.href='signup.php'">Create Free Account</button>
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

<?php include ("footer.php") ?>
