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
$result = false;

if(isset($_POST['analyze'])){

$message_original = trim($_POST['message']);
$message = strtolower($message_original);

$risk = "Low";
$score = 20;
$severity = "low";
$explanation = "No major scam indicators found.";
$advice = "Stay cautious and verify unknown senders.";

if(strpos($message,"otp")!==false || strpos($message,"password")!==false || strpos($message,"bank")!==false){
$risk = "High";
$score = 90;
$severity = "high";
$explanation = "Message requests sensitive information.";
$advice = "Never share OTP, password or banking details.";
}
elseif(strpos($message,"urgent")!==false || strpos($message,"click")!==false || strpos($message,"link")!==false){
$risk = "Medium";
$score = 60;
$severity = "medium";
$explanation = "Contains urgency or suspicious link.";
$advice = "Avoid clicking unknown links.";
}

/* INSERT ALERT */
$alert_text = "Scam message detected - Risk: $risk";

mysqli_query($conn,"
INSERT INTO alerts(user_id,alert_text,severity,status,created_at)
VALUES('$user_id','$alert_text','$severity','unread',NOW())
");

/* UPDATE USER STATS */
mysqli_query($conn,"
UPDATE users 
SET total_scans = total_scans + 1,
high_risk = high_risk + ".($severity=="high"?1:0).",
safety_score = CASE 
WHEN safety_score > 5 THEN safety_score - 5 
ELSE 10 
END
WHERE id='$user_id'
");

$result = true;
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
  padding:18px 20px;
  box-shadow:0 2px 8px rgba(0,0,0,0.05);
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:10px;
}

/* CONTENT */
.content{
  padding:30px;
  display:flex;
  justify-content:center;
}

/* ANALYZER BOX */
.analyzer{
  background:white;
  padding:30px;
  border-radius:18px;
  box-shadow:0 10px 30px rgba(0,0,0,0.08);
  width:100%;
  max-width:800px;
}

/* TEXTAREA */
textarea{
  width:100%;
  height:150px;
  padding:15px;
  border-radius:12px;
  border:1px solid #cbd5e1;
  resize:none;
  outline:none;
}

textarea:focus{
  border-color:#2563eb;
  box-shadow:0 0 5px rgba(37,99,235,0.3);
}

/* BUTTON */
button{
  width:100%;
  /*margin-top:15px;*/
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

.score{
  font-size:28px;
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

  .main{
    margin-left:0;
  }

  .content{
    padding:20px;
  }

  .analyzer{
    padding:20px;
  }

  .topbar{
    padding:15px;
  }

}

/* TABLET */
@media(max-width:1024px){

  .analyzer{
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
  }

  .topbar h3{
    font-size:16px;
  }

}
    </style>
    <!-- TOPBAR -->
<div class="topbar">

<button class="menu-btn" onclick="toggleSidebar()">☰</button>

<h3>Scam Message Analyzer</h3>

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

<div class="analyzer">

<h2>Analyze Suspicious Message</h2>

<form method="POST" onsubmit="showLoader()">
<textarea name="message" placeholder="Paste SMS, email or message..." required></textarea>
<button name="analyze">Analyze Message</button>
</form>

<?php if($result){ ?>

<div class="result">

<p><b>Analyzed Text:</b> <?php echo htmlspecialchars($message_original); ?></p>

<div class="score <?php echo strtolower($risk); ?>">
<?php echo $score; ?>% Risk Score
</div>

<p><b>Risk Level:</b> <?php echo $risk; ?></p>
<p><b>Explanation:</b> <?php echo $explanation; ?></p>
<p><b>Advice:</b> <?php echo $advice; ?></p>

</div>

<script>
Swal.fire({
icon:'success',
title:'Message Submitted',
text:'Text analyzed successfully!',
confirmButtonColor:'#2563eb'
});
</script>

<?php } ?>

</div>

</div>
</div>

<script>
function showLoader(){
Swal.fire({
title:'Analyzing Message...',
text:'Please wait...',
allowOutsideClick:false,
didOpen:()=>{
Swal.showLoading();
}
});
}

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