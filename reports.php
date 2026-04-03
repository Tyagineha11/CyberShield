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

/* TABLE DATA */
$tableQuery = mysqli_query($conn,"
SELECT * FROM alerts
WHERE user_id='$user_id'
ORDER BY created_at DESC
LIMIT 10
");

/* PIE DATA */
$riskQuery = mysqli_query($conn,"
SELECT severity, COUNT(*) as total
FROM alerts
WHERE user_id='$user_id'
GROUP BY severity
");

$high=0; $medium=0; $low=0;

while($r=mysqli_fetch_assoc($riskQuery)){
if($r['severity']=="high") $high=$r['total'];
if($r['severity']=="medium") $medium=$r['total'];
if($r['severity']=="low") $low=$r['total'];
}

/* GRAPH DATA */
$trendQuery = mysqli_query($conn,"
SELECT DATE(created_at) as d, COUNT(*) as total
FROM alerts
WHERE user_id='$user_id'
AND created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
GROUP BY DATE(created_at)
");

$trendData=[];

while($t=mysqli_fetch_assoc($trendQuery)){
$trendData[$t['d']]=$t['total'];
}

$labels=[]; 
$data=[];

for($i=6;$i>=0;$i--){
$date=date("Y-m-d",strtotime("-$i days"));
$labels[]=date("D",strtotime($date));
$data[]=isset($trendData[$date]) ? $trendData[$date] : 0;
}
?>

<?php include("header1.php"); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>


/* MAIN */
.main{
  margin-left:230px;
  width:100%;
}

/* TOPBAR */
.topbar{
  background:white;
  padding:18px 20px;
  display:flex;
  justify-content:space-between;
  align-items:center;
}

/* CONTENT */
.content{
  padding:20px;
  display:flex;
  flex-direction:column;
  gap:20px;
}

/* BOX */
.box{
  background:white;
  padding:20px;
  border-radius:12px;
  box-shadow:0 5px 15px rgba(0,0,0,0.08);
}

/* ======================= */
/* 🔥 TABLE SCROLL */
/* ======================= */

.table-wrapper{
  width:100%;
  overflow-x:auto;   /* 👈 SCROLL */
}

table{
  min-width:700px;   /* 👈 IMPORTANT */
  width:100%;
  border-collapse:collapse;
}

th, td{
  padding:12px;
  border-bottom:1px solid #ddd;
  text-align:left;
}

th{
  background:#2563eb;
  color:white;
}

/* ======================= */
/* 🔥 CHART SCROLL */
/* ======================= */

.chart-scroll{
  width:100%;
  overflow-x:auto;   /* 👈 SCROLL */
}

.chart-row{
  display:flex;
  gap:20px;
  flex-wrap:nowrap;   /* 👈 IMPORTANT */
  min-width:700px;    /* 👈 IMPORTANT */
}

.chart-container{
  min-width:320px;    /* 👈 IMPORTANT */
  height:300px;
  background:white;
  border-radius:12px;
  padding:10px;
  box-shadow:0 5px 15px rgba(0,0,0,0.08);
}

/* chart fit */
.chart-container canvas{
  width:100% !important;
  height:100% !important;
}

/* ======================= */
/* MOBILE FIX */
/* ======================= */

@media(max-width:768px){

  .main{
    margin-left:0;
  }

  .content{
    padding:15px;
  }

  .topbar h3{
    font-size:16px;
  }

}

/* ======================= */
/* SIDEBAR FIX */
/* ======================= */

@media(max-width:768px){

  .sidebar{
    position:fixed;
    left:-230px;
    top:0;
    height:100%;
    transition:0.3s;
    z-index:1000;
  }

  .sidebar.active{
    left:0;
  }

}
</style>
</head>

<body>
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

<h3>Security Reports</h3>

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

<div class="box">
<h2>Safety History</h2>
<div class="table-wrapper">
<table>
<tr>
<th>Date</th>
<th>Activity</th>
<th>Risk</th>
</tr>

<?php while($row=mysqli_fetch_assoc($tableQuery)){ ?>
<tr>
<td><?php echo date("d M Y",strtotime($row['created_at'])); ?></td>
<td><?php echo htmlspecialchars($row['alert_text']); ?></td>
<td>
<span class="badge <?php echo $row['severity']; ?>">
<?php
if($row['severity']=="high") echo "🚨 High";
elseif($row['severity']=="medium") echo "⚠ Medium";
else echo "✅ Low";
?>
</span>
</td>
</tr>
<?php } ?>

</table>
</div>
</div>

<div class="box">
<h2>Security Analytics</h2>

<div class="chart-scroll">
  <div class="chart-row">

    <div class="chart-container">
      <canvas id="riskChart"></canvas>
    </div>

    <div class="chart-container">
      <canvas id="activityChart"></canvas>
    </div>

  </div>
</div>

</div>

<!-- <div class="box">

</div> -->

</div>
</div>

<script>
new Chart(document.getElementById("riskChart"),{
type:"doughnut",
data:{
labels:["High","Medium","Low"],
datasets:[{
data:[<?php echo $high ?>,<?php echo $medium ?>,<?php echo $low ?>],
backgroundColor:["#ef4444","#f59e0b","#22c55e"]
}]
},
options:{
responsive:true,
maintainAspectRatio:false
}
});

new Chart(document.getElementById("activityChart"),{
type:"line",
data:{
labels:<?php echo json_encode($labels); ?>,
datasets:[{
label:"Analyses",
data:<?php echo json_encode($data); ?>,
borderColor:"#2563eb",
fill:false
}]
},
options:{
responsive:true,
maintainAspectRatio:false
}
});
</script>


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

