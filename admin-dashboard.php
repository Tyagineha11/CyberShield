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

/* HIGH RISK */
$high = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM alerts WHERE severity='high'"))['total'];

/* TOTAL SCANS */
$scans = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM link_scans"))['total'];

/* RECENT ALERTS */
$recent = mysqli_query($conn,"
SELECT alerts.*, users.name 
FROM alerts 
JOIN users ON users.id=alerts.user_id
ORDER BY alerts.id DESC
LIMIT 6
");
?>

<?php include("header2.php"); ?>

<style>


/* SIDEBAR */
.sidebar{
width:230px;
transition:0.3s;
}

/* MAIN */
.main{
flex:1;
width:100%;
}

/* TOPBAR */
.topbar{
background:white;
padding:18px 20px;
box-shadow:0 2px 10px rgba(0,0,0,.05);
font-size:20px;
font-weight:600;
display:flex;
align-items:center;
gap:10px;
}

/* MENU BUTTON */
.menu-btn{
display:none;
font-size:22px;
background:none;
border:none;
cursor:pointer;
}

/* CONTENT */
.content{
padding:30px;
}

/* CARDS */
.cards{
display:grid;
grid-template-columns:repeat(4,1fr);
gap:20px;
margin-bottom:30px;
}

.card{
background:white;
padding:20px;
border-radius:16px;
box-shadow:0 10px 25px rgba(0,0,0,.08);
text-align:center;
}

.card h3{
margin:0;
font-size:26px;
color:#2563eb;
}

.card p{
color:#64748b;
margin-top:5px;
}

/* TABLE */
.table-wrapper{
overflow-x:auto;
}

table{
width:100%;
background:white;
border-radius:14px;
border-collapse:collapse;
min-width:600px;
}

th{
background:#2563eb;
color:white;
padding:12px;
text-align:left;
}

td{
padding:12px;
border-bottom:1px solid #e2e8f0;
}

/* COLORS */
.high{color:#ef4444;font-weight:bold;}
.medium{color:#f59e0b;font-weight:bold;}
.low{color:#22c55e;font-weight:bold;}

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

/* 🔥 SIDEBAR MOBILE */
.sidebar{
position:fixed;
left:-250px;
top:0;
width:230px;
height:100%;
background:#111;
z-index:1000;
}

.sidebar.active{
left:0;
}

/* MENU BUTTON SHOW */
.menu-btn{
display:block;
}

/* TOPBAR */
.topbar{
font-size:16px;
padding:15px;
}

/* CONTENT */
.content{
padding:20px;
}

/* CARDS */
.cards{
grid-template-columns:1fr;
}

.card h3{
font-size:22px;
}

}

/* SMALL MOBILE */
@media(max-width:480px){

.topbar{
font-size:14px;
}

.card{
padding:15px;
}

.card h3{
font-size:20px;
}
}
</style>

</head>

<body>


<?php include("admin-sidebar.php") ?>

<div class="main">
<div class="topbar">

<button class="menu-btn" onclick="openSidebar()">☰</button>

Cyber Security Admin Panel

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
<h3><?php echo $users ?></h3>
<p>Total Users</p>
</div>

<div class="card">
<h3><?php echo $alerts ?></h3>
<p>Total Alerts</p>
</div>

<div class="card">
<h3><?php echo $high ?></h3>
<p>High Risk</p>
</div>

<div class="card">
<h3><?php echo $scans ?></h3>
<p>Total Scans</p>
</div>

</div>

<h2>Recent Alerts</h2>

<div class="table-wrapper">
<table>
<tr>
<th>User</th>
<th>Alert</th>
<th>Risk</th>
<th>Date</th>
</tr>

<?php while($r=mysqli_fetch_assoc($recent)){ ?>

<tr>
<td><?php echo $r['name']; ?></td>
<td><?php echo $r['alert_text']; ?></td>
<td class="<?php echo $r['severity']; ?>">
<?php echo ucfirst($r['severity']); ?>
</td>
<td><?php echo date("d M Y",strtotime($r['created_at'])); ?></td>
</tr>

<?php } ?>

</table>
</div>

</div>
</div>

</body>
</html>