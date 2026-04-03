<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include "config.php";

if(!isset($_SESSION['admin'])){
header("Location: admin-login.php");
exit;
}

/* TOTAL USERS */
$users = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM users"))['total'];

/* TOTAL ALERTS */
$alerts = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM alerts"))['total'];

/* RISK COUNTS */
$high = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM alerts WHERE severity='high'"))['total'];
$medium = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM alerts WHERE severity='medium'"))['total'];
$low = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM alerts WHERE severity='low'"))['total'];

/* MONTHLY TREND */
$trendQuery = mysqli_query($conn,"
SELECT MONTH(created_at) as month, COUNT(*) as total
FROM alerts
GROUP BY MONTH(created_at)
");

$months = [];
$totals = [];

while($t=mysqli_fetch_assoc($trendQuery)){
$months[] = $t['month'];
$totals[] = $t['total'];
}
?>

<?php include("header2.php"); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>


.main{flex:1;}

.topbar{
background:white;
padding:20px 30px;
box-shadow:0 2px 10px rgba(0,0,0,.05);
font-size:20px;
font-weight:600;
}

.content{padding:35px;}

.cards{
display:grid;
grid-template-columns:repeat(4,1fr);
gap:25px;
margin-bottom:30px;
}

.card{
background:white;
padding:25px;
border-radius:16px;
box-shadow:0 10px 25px rgba(0,0,0,.08);
text-align:center;
}

.card h2{
margin:0;
font-size:30px;
color:#2563eb;
}

/* CHART BOX */
.chart-row{
display:flex;
gap:20px;
width:100%;
}

.chart-container{
background:white;
padding:20px;
border-radius:16px;
box-shadow:0 10px 25px rgba(0,0,0,.08);
flex:1;
height:300px;
}





@media(max-width:900px){
.cards{grid-template-columns:1fr 1fr;}
}
/* MENU BUTTON */
.menu-btn{
  display:none;
  font-size:22px;
  background:none;
  border:none;
  cursor:pointer;
}

/* CHART ROW */
.chart-row{
  display:flex;
  gap:20px;
  width:100%;
}

/* CHART BOX */
.chart-container{
  background:white;
  padding:20px;
  border-radius:16px;
  box-shadow:0 10px 25px rgba(0,0,0,.08);
  flex:1;
}

/* CANVAS FULL WIDTH */
.chart-container canvas{
  /*width:100% !important;*/
  /*height:auto !important;*/
}

/* ===================== */
/* 📱 TABLET */
/* ===================== */
@media(max-width:1024px){

  .cards{
    grid-template-columns:repeat(2,1fr);
  }

}

/* ===================== */
/* 📱 MOBILE */
/* ===================== */
@media(max-width:768px){

  body{
    flex-direction:column;
  }

  /* SIDEBAR */
  .sidebar{
    position:fixed;
    left:-260px;
    top:0;
    width:240px;
    height:100%;
    z-index:1000;
    transition:0.3s;
  }

  .sidebar.active{
    left:0;
  }

  /* MENU BTN */
  .menu-btn{
    display:inline-block;
  }

  .topbar{
    display:flex;
    align-items:center;
    gap:10px;
    font-size:16px;
    padding:15px;
  }

  .content{
    padding:20px;
  }

  /* CARDS */
  .cards{
    grid-template-columns:1fr;
  }

  /* CHART STACK */
  .chart-row{
    flex-direction:column;
  }

}

/* SMALL MOBILE */
@media(max-width:480px){

  .topbar{
    font-size:14px;
  }

  .card h2{
    font-size:22px;
  }

}
</style>

</head>

<body>

<?php include("admin-sidebar.php") ?>

<div class="main">

<div class="topbar">
  <button class="menu-btn" onclick="openSidebar()">☰</button>
  Reports & Analytics
</div>


<script>
function openSidebar(){
  document.querySelector(".sidebar").classList.add("active");
}

function closeSidebar(){
  document.querySelector(".sidebar").classList.remove("active");
}
</script>
<div class="content">

<div class="cards">
<div class="card">
<h2><?php echo $users ?></h2>
<p>Total Users</p>
</div>

<div class="card">
<h2><?php echo $alerts ?></h2>
<p>Total Alerts</p>
</div>

<div class="card">
<h2><?php echo $high ?></h2>
<p>High Risk</p>
</div>

<div class="card">
<h2><?php echo $medium ?></h2>
<p>Medium Risk</p>
</div>
</div>

<div class="box">
<h2>Security Analytics</h2>

<div class="chart-row">

<div class="chart-container">
<canvas id="riskChart"></canvas>
</div>

<div class="chart-container">
<canvas id="trendChart"></canvas>
</div>

</div>

</div>


</div>
</div>

<script>

/* PIE CHART */
new Chart(document.getElementById("riskChart"),{
type:'pie',
data:{
labels:['High','Medium','Low'],
datasets:[{
data:[<?php echo $high ?>,<?php echo $medium ?>,<?php echo $low ?>],
backgroundColor:['#ef4444','#f59e0b','#22c55e']
}]
}
});

/* BAR CHART */
new Chart(document.getElementById("trendChart"),{
type:'bar',
data:{
labels:<?php echo json_encode($months) ?>,
datasets:[{
label:'Alerts',
data:<?php echo json_encode($totals) ?>,
backgroundColor:'#2563eb'
}]
}
});

</script>

</body>
</html>