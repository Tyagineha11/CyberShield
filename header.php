<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>CyberShield</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<!-- FAVICON -->
<link rel="icon" type="image/png" sizes="512x512" href="Image/favicon-48x48.png">
<link rel="shortcut icon" href="Image/favicon.png">

<style>
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:'Segoe UI', sans-serif;
}

body{
  background:#f4f7fc;
  color:#1e293b;
}

/* NAVBAR */
nav{
  position: fixed;
  top:0;
  left:0;
  width:100%;
  display:flex;
  justify-content:space-between;
  align-items:center;
  padding: 8px 29px;
  background:white;
  box-shadow:0 2px 10px rgba(0,0,0,0.05);
  z-index:9999;
}

/* BRAND (logo + text) */
.brand{
  display:flex;
  align-items:center;
  gap:1px;
  text-decoration:none;
}

/* LOGO IMAGE */
.logo{
  height:56px;
  width:67px;   /* IMPORTANT FIX */
  /*object-fit:contain;*/
}

/* TEXT */
.brand span{
  font-size:34px;
  font-weight:700;
  color:#2563eb;
  margin-top: -6px;
}

/* NAV LINKS */
.nav-links{
  display:flex;
  gap:0px;
}

.nav-links a{
  text-decoration:none;
  color:#333;
  font-weight:500;
}

/* MENU TOGGLE */
.menu-toggle{
  display:none;
  font-size:26px;
  cursor:pointer;
}

.nav-links a:hover{
  color:#2563eb;
}

/* TOGGLE BUTTON */
.menu-toggle{
  display:none;
  font-size:28px;
  cursor:pointer;
}


nav h2{
  color:#2563eb;
}

nav a{
  text-decoration:none;
  color:#334155;
  margin-left:30px;
  font-weight:500;
  transition:0.3s;
}


*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:'Segoe UI', sans-serif;
}

body{
  background:#f4f7fc;
}

/* NAVBAR */
nav{
  position:fixed;
  top:0;
  left:0;
  width:100%;
  display:flex;
  justify-content:space-between;
  align-items:center;
  padding:10px 40px;
  background:white;
  box-shadow:0 2px 10px rgba(0,0,0,0.05);
  z-index:9999;
}

/* BRAND */
.brand{
  display:flex;
  align-items:center;
  /*gap:10px;*/
  text-decoration:none;
}

.logo{
  height:50px;
  width:auto;
}

.brand span{
  font-size:26px;
  font-weight:700;
  color:#2563eb;
  margin-left: -19px;
}

/* NAV LINKS (DESKTOP) */
.nav-links{
  display:flex;
  gap:25px;
  align-items:center;
}

.nav-links a{
  text-decoration:none;
  color:#334155;
  font-weight:500;
  transition:0.3s;
}

.nav-links a:hover{
  color:#2563eb;
}

/* HAMBURGER */
.menu-toggle{
  display:none;
  font-size:30px;
  cursor:pointer;
}

/* ================= MOBILE ================= */
@media(max-width:768px){

  nav{
    padding:10px 20px;
  }

  .menu-toggle{
    display:block;
  }

  .nav-links{
    position:absolute;
    top:65px;
    left:0;
    width:100%;
    background:white;
    flex-direction:column;
    align-items:center;
    display:none;
    padding:15px 0;
    box-shadow:0 5px 10px rgba(0,0,0,0.1);
  }

  .nav-links a{
    padding:12px 0;
    width:100%;
    text-align:center;
  }

  .nav-links.active{
    display:flex;
  }
  .brand span{
        margin-left: 5px;
    }
}


</style>

</head>

<body>

<nav>
  <a href="index.php" class="brand">
    <img src="Image/logo.png" class="logo">
    <span>CyberShield</span>
  </a>

  <div class="menu-toggle" onclick="toggleMenu()">
    ☰
  </div>

  <div class="nav-links" id="navLinks">
    <a href="index.php">Home</a>
    <a href="about.php">About Us</a>
    <a href="login.php">Login</a>
    <a href="signup.php">Signup</a>
  </div>
</nav>

<script>
function toggleMenu(){
  document.getElementById("navLinks").classList.toggle("active");
}
</script>

