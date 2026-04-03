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

if(isset($_POST['check_password'])){

$password = $_POST['password'];
$score = 0;
$strength = "Weak";
$severity="low";

if(strlen($password)>=8) $score++;
if(preg_match('/[A-Z]/',$password)) $score++;
if(preg_match('/[0-9]/',$password)) $score++;
if(preg_match('/[!@#$%^&*]/',$password)) $score++;

if($score<=1){
$strength="Weak";
$severity="high";
}
elseif($score==2 || $score==3){
$strength="Medium";
$severity="medium";
}
else{
$strength="Strong";
$severity="low";
}

/* SAVE SCAN */
mysqli_query($conn,"
INSERT INTO password_scans(user_id,password_length,strength_level,score)
VALUES('$user_id','".strlen($password)."','$strength','$score')
");

/* INSERT ALERT */
$alert_text="Password checked - Strength: $strength";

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
  padding:7px 20px;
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

/* CHECKER BOX */
.checker{
  background:white;
  padding:30px;
  border-radius:18px;
  box-shadow:0 10px 30px rgba(0,0,0,0.08);
  width:100%;
  max-width:500px;
  text-align:center;
}

/* INPUT */
input[type="password"]{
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
  margin-top:20px;
  padding:20px;
  border-radius:12px;
  background:#f8fafc;
  font-weight:600;
}

.weak{color:#ef4444;}
.medium{color:#f59e0b;}
.strong{color:#22c55e;}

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

  .checker{
    padding:20px;
  }

  .topbar h3{
    font-size:16px;
  }

}

/* TABLET */
@media(max-width:1024px){

  .checker{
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

<h3>Password Strength Checker</h3>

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

<div class="checker">

<h2>Check Your Password</h2>

<form method="POST">
<input type="password" name="password" placeholder="Enter password" required>
<button name="check_password">Check Strength</button>
</form>

<?php if($result){ ?>

<div class="result <?php echo strtolower($strength); ?>">
Password Strength: <?php echo $strength; ?>
</div>

<script>
Swal.fire({
icon:'success',
title:'Password Checked',
text:'Strength analyzed successfully'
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