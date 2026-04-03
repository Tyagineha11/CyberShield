<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include "config.php";

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
exit;
}

$user_id = $_SESSION['user_id'];
$result=false;

if(isset($_POST['scan_link'])){

$url_original = trim($_POST['url']);
$url = strtolower($url_original);

$risk="Low Risk";
$score=20;
$severity="low";
$explanation="No obvious phishing indicators.";
$advice="Still verify the website before entering personal data.";

if(strpos($url,"bit.ly")!==false || strpos($url,"tinyurl")!==false || strpos($url,"@")!==false){
$risk="High Risk";
$score=90;
$severity="high";
$explanation="Shortened or suspicious URL pattern detected.";
$advice="Avoid clicking this link. It may redirect to malicious site.";
}
elseif(strpos($url,"login")!==false || strpos($url,"verify")!==false || strpos($url,"update")!==false){
$risk="Medium Risk";
$score=60;
$severity="medium";
$explanation="URL requests login or verification action.";
$advice="Ensure the domain belongs to official website.";
}

/* SAVE SCAN */
mysqli_query($conn,"
INSERT INTO link_scans(user_id,url,risk_level,score)
VALUES('$user_id','$url_original','$risk','$score')
");

/* INSERT ALERT */
$alert_text="Link scanned - Risk: $risk";

mysqli_query($conn,"
INSERT INTO alerts(user_id,alert_text,severity,status,created_at)
VALUES('$user_id','$alert_text','$severity','unread',NOW())
");

$result=true;
}
?>
<?php include("header1.php"); ?>

<style>
/* MAIN */
.main{
  margin-left:230px;
  width:100%;
  transition:0.3s;
}

/* TOPBAR */
.topbar{
  background:white;
  padding:8px 20px;
  box-shadow:0 2px 8px rgba(0,0,0,0.05);
  display:flex;
  justify-content:space-between;
  align-items:center;
  gap:10px;
}

.topbar h3{
  color:#000;
}

/* MENU BUTTON */
.menu-btn{
  display:none;
  font-size:22px;
  background:none;
  border:none;
  cursor:pointer;
  width:auto;
  padding:5px 10px;
}

/* CONTENT */
.content{
  padding:30px;
  display:flex;
  justify-content:center;
}

/* SCANNER BOX */
.scanner{
  background:white;
  padding:30px;
  border-radius:18px;
  box-shadow:0 10px 30px rgba(0,0,0,0.08);
  width:100%;
  max-width:600px;
  text-align:center;
}

/* INPUT */
input{
  width:100%;
  padding:14px;
  border-radius:12px;
  border:1px solid #cbd5e1;
  margin-top:10px;
}

/* BUTTON */
button{
  width:100%;
  margin-top:15px;
  padding:14px;
  border:none;
  border-radius:12px;
  background:#2563eb;
  color:white;
  font-size:16px;
  cursor:pointer;
}



/* RESULT */
.result{
  margin-top:25px;
  padding:20px;
  border-radius:14px;
  background:#f8fafc;
}

.risk{
  font-size:24px;
  font-weight:bold;
  margin-bottom:8px;
}

.high{color:#ef4444;}
.medium{color:#ca8a04;}
.low{color:#22c55e;}

/* ===================== */
/* 📱 MOBILE */
/* ===================== */
@media(max-width:768px){

  .menu-btn{
    display:block;
  }

  .main{
    margin-left:0;
  }

  .content{
    padding:20px;
  }

  .scanner{
    padding:20px;
  }

  .topbar h3{
    font-size:16px;
  }

}

/* TABLET */
@media(max-width:1024px){

  .scanner{
    max-width:100%;
  }

}
</style>
</head>
<?php 
$user_id = $_SESSION['user_id'];

/* USER DATA */
$user_query = mysqli_query($conn,"SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($user_query);

/* ALERTS FETCH */
$alerts = mysqli_query($conn,"
SELECT alert_text,severity,created_at,status 
FROM alerts 
WHERE user_id='$user_id'
ORDER BY id DESC 
LIMIT 3
");

/* UNREAD COUNT */
$unread = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) as total 
FROM alerts 
WHERE user_id='$user_id' AND status='unread'
"));
?>

<body>

<div class="sidebar">
  <?php include("sidebar.php") ?>
</div>

<div class="main">
  <style>
        /* USER DESKTOP */
.user-desktop{
  display:flex;
  align-items:center;
  gap:10px;
}

/* USER MOBILE */
.user-mobile{
  display:none;
  position:relative;
}

/* ICON */
.user-icon{
  font-size:22px;
  cursor:pointer;
}

/* DROPDOWN */
.user-dropdown{
  position:absolute;
  top:40px;
  right:0;
  background:white;
  padding:15px;
  border-radius:10px;
  box-shadow:0 5px 15px rgba(0,0,0,0.1);
  display:none;
  min-width:150px;
  text-align:center;
  z-index:1000;
}

.user-dropdown p{
  margin-bottom:10px;
  font-weight:500;
}

.user-dropdown button{
  margin-top:10px;
  width:100%;
  padding:8px;
  border:none;
  background:#ef4444;
  color:white;
  border-radius:6px;
  cursor:pointer;
}

/* SHOW DROPDOWN */
.user-dropdown.active{
  display:block;
}

/* ================= */
/* MOBILE */
/* ================= */
@media(max-width:768px){

  .user-desktop{
    display:none;
  }

  .user-mobile{
    display:block;
  }

}

/* MENU BUTTON */
.menu-btn{
  font-size:22px;
  background:none;
  border:none;
  cursor:pointer;
  display:none;

  /* 🔥 FIX */
  width:auto !important;
  padding:0px 5px;
}

@media(max-width:768px){

  .menu-btn{
    display:block;
    margin-top: -4px;
  }

  .topbar h3{
    font-size:16px;
  }

}
    </style>
    <!-- TOPBAR -->
<div class="topbar">

<button class="menu-btn" onclick="toggleSidebar()">☰</button>

<h3>Phishing Link Scanne</h3>

<!-- DESKTOP USER -->
<div class="user-desktop">
  Welcome, <?php echo $user['name']; ?> 👋
  <span class="badge"><?php echo $unread['total']; ?></span>
  <button class="logout-btn1" onclick="logout()">Logout</button>
</div>

<!-- MOBILE USER ICON -->
<div class="user-mobile">
  <span class="user-icon" onclick="toggleUserMenu()">👤</span>

  <div class="user-dropdown" id="userDropdown">
    <p>  Welcome, <?php echo $user['name']; ?> 👋 </p>
    
    <button onclick="logout()">Logout</button>
  </div>
</div>

</div>
<!--TOPBAR END-->

<script>
function toggleSidebar(){
  document.querySelector(".sidebar").classList.toggle("active");
}

function toggleUserMenu(){
  document.getElementById("userDropdown").classList.toggle("active");
}
</script>


<div class="content">

<div class="scanner">

<h2>Scan Suspicious Link</h2>

<form method="POST">
<input type="text" name="url" placeholder="Paste URL here..." required>
<button name="scan_link">Scan Link</button>
</form>

<?php if($result){ ?>

<div class="result">

<div class="risk <?php echo $severity; ?>">
<?php echo $risk; ?> (<?php echo $score; ?>%)
</div>

<p><b>Explanation:</b> <?php echo $explanation; ?></p>
<p><b>Advice:</b> <?php echo $advice; ?></p>

</div>

<script>
Swal.fire({
icon:'success',
title:'Link Scanned',
text:'Analysis completed successfully'
});
</script>

<?php } ?>

</div>

</div>
</div>

<script>
    function logout(){
Swal.fire({
title:'Logout?',
icon:'warning',
showCancelButton:true,
confirmButtonText:'Yes Logout'
}).then((res)=>{
if(res.isConfirmed){
window.location='logout.php';
}
});
}
</script>
</body>
</html>

<?php include("footer1.php");?>