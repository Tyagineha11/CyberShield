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
<?php include("header1.php"); ?>

<style>
/* ===================== */
/* MAIN */
/* ===================== */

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
}

/* MENU BUTTON */
.menu-btn{
  font-size:22px;
  background:none;
  border:none;
  cursor:pointer;
  display:none;
}

/* CONTENT */
.content{
  padding:35px;
}

/* GRID */
.grid{
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:25px;
}

/* CARD */
.card{
  background:white;
  padding:22px;
  border-radius:16px;
  box-shadow:0 8px 20px rgba(0,0,0,.06);
  transition:.3s;
}

.card:hover{
  transform:translateY(-5px);
}

/* TEXT */
.score{
  font-size:36px;
  font-weight:bold;
  color:#22c55e;
}

.risk{
  font-size:24px;
  font-weight:bold;
  color:#ca8a04;
}

/* ALERT */
.alert-box{
  padding:10px;
  border-radius:8px;
  margin-bottom:8px;
  font-size:14px;
}

/* BUTTONS */
.logout-btn{
  background:#ef4444;
  border:none;
  padding:8px 14px;
  color:white;
  border-radius:8px;
  cursor:pointer;
}

.badge{
  background:red;
  color:white;
  padding:4px 9px;
  border-radius:50%;
  font-size:12px;
  margin-left:10px;
}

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

  .grid{
    grid-template-columns:1fr;
  }

  .content{
    padding:20px;
  }

}

/* TABLET */
@media(max-width:1024px){

  .grid{
    grid-template-columns:repeat(2,1fr);
  }

}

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
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
  <?php include("sidebar.php") ?>
</div>

<div class="main">

<!-- TOPBAR -->
<div class="topbar">

<button class="menu-btn" onclick="toggleSidebar()">☰</button>

<h3>Dashboard</h3>

<!-- DESKTOP USER -->
<div class="user-desktop">
  Welcome, <?php echo $user['name']; ?> 👋
  <span class="badge"><?php echo $unread['total']; ?></span>
  <button class="logout-btn" onclick="logout()">Logout</button>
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

<!-- CONTENT -->
<div class="content">
<div class="grid">

<div class="card">
<h4>Safety Score</h4>
<div class="score"><?php echo $user['safety_score']; ?>%</div>
<p>Your account security level</p>
</div>

<div class="card">
<h4>Risk Level</h4>
<div class="risk">
<?php
if($user['safety_score']>=80) echo "Low";
elseif($user['safety_score']>=50) echo "Medium";
else echo "High";
?>
</div>
</div>

<div class="card">
<h4>Total Scans</h4>
<div class="score" style="color:#2563eb;"><?php echo $user['total_scans']; ?></div>
</div>

<div class="card">
<h4>High Risk Detections</h4>
<div class="score" style="color:#ef4444;"><?php echo $user['high_risk']; ?></div>
</div>

<div class="card">
<h4>Last Login</h4>
<p>
<?php
if($user['last_login'])
echo date("d M Y h:i A",strtotime($user['last_login']));
else
echo "First Login";
?>
</p>
</div>

<div class="card">
<h4>Recent Alerts</h4>

<?php
if(mysqli_num_rows($alerts)>0){

while($a=mysqli_fetch_assoc($alerts)){

$bg="#fee2e2";
if($a['severity']=="low") $bg="#dcfce7";
elseif($a['severity']=="medium") $bg="#fef9c3";
elseif($a['severity']=="high") $bg="#fee2e2";

echo "<div class='alert-box' style='background:$bg'>";

echo $a['alert_text'];

if($a['status']=="unread"){
echo " 🔴";
}

echo "<br><small>".date("d M Y h:i A",strtotime($a['created_at']))."</small>";

echo "</div>";

}

}else{
echo "No Alerts";
}
?>

</div>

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
window.location='index.php';
}
});
}
</script>

</body>
</html>

<?php include("footer1.php");?>