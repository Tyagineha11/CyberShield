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

/* DELETE SCAN */
if(isset($_GET['delete'])){
$id = $_GET['delete'];

mysqli_query($conn,"DELETE FROM link_scans WHERE id='$id' AND user_id='$user_id'");

echo "<script>
Swal.fire({
icon:'success',
title:'Deleted',
text:'Scan record removed'
}).then(()=>{window.location='scan-history.php';});
</script>";
}

/* PAGINATION */
$limit = 5;

$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page-1)*$limit;

$totalQuery = mysqli_query($conn,"SELECT COUNT(*) as total FROM link_scans WHERE user_id='$user_id'");
$totalRow = mysqli_fetch_assoc($totalQuery)['total'];

$pages = ceil($totalRow/$limit);

$query = mysqli_query($conn,"
SELECT * FROM link_scans 
WHERE user_id='$user_id'
ORDER BY id ASC
LIMIT $start,$limit
");
?>

<?php include("header1.php"); ?>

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
  box-shadow:0 2px 8px rgba(0,0,0,0.05);
  display:flex;
  justify-content:space-between;
  align-items:center;
  flex-wrap:wrap;
}

.topbar h3{
  color:#000;
  font-size:18px;
}

/* CONTENT */
.content{
  padding:25px;
}

/* TABLE BOX */
.table-box{
  background:white;
  padding:20px;
  border-radius:15px;
  box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

/* 🔥 TABLE SCROLL FIX */
.table-wrapper{
  width:100%;
  overflow-x:auto;
}

/* TABLE */
table{
  width:100%;
  min-width:700px; /* 👈 important for scroll */
  border-collapse:collapse;
}

th,td{
  padding:12px;
  border-bottom:1px solid #e5e7eb;
  text-align:left;
  font-size:14px;
}

th{
  background:#f8fafc;
  font-weight:600;
}

/* BADGES */
.badge{
  padding:6px 10px;
  border-radius:8px;
  color:white;
  font-size:12px;
}

.high{background:#ef4444;}
.medium{background:#f59e0b;}
.low{background:#22c55e;}

/* DELETE BUTTON */
.delete{
  color:#ef4444;
  text-decoration:none;
  font-weight:bold;
}

/* PAGINATION */
.pagination{
  margin-top:20px;
  display:flex;
  flex-wrap:wrap;
  gap:8px;
}

.pagination a{
  padding:8px 12px;
  background:#2563eb;
  color:white;
  border-radius:6px;
  text-decoration:none;
  font-size:14px;
}

/* ================= */
/* 📱 MOBILE */
/* ================= */

@media(max-width:768px){

  /* sidebar hide */
  .sidebar{
    position:fixed;
    left:-230px;
    top:0;
    transition:0.3s;
    z-index:1000;
  }

  .sidebar.active{
    left:0;
  }

  .main{
    margin-left:0;
  }

  .topbar{
    padding:15px;
  }

  .topbar h3{
    font-size:16px;
  }

  .content{
    padding:15px;
  }

  th,td{
    font-size:13px;
    padding:10px;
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
<?php include("sidebar.php"); ?>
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

<h3>Scan History</h3>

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

<div class="table-box">

<h2 style="margin-bottom:15px;">Your Scanned Links</h2>

<div class="table-wrapper">
<table>
<tr>
<th>ID</th>
<th>URL</th>
<th>Risk</th>
<th>Score</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($query)){ ?>

<tr>
<td><?php echo $row['id']; ?></td>

<td style="max-width:250px;word-break:break-all;">
<?php echo $row['url']; ?>
</td>

<td>
<span class="badge <?php echo strtolower($row['risk_level']); ?>">
<?php echo $row['risk_level']; ?>
</span>
</td>

<td><?php echo $row['score']; ?>%</td>

<td><?php echo date("d M Y",strtotime($row['created_at'])); ?></td>

<td>
<a class="delete"
onclick="return confirm('Delete this record?')"
href="scan-history.php?delete=<?php echo $row['id']; ?>">
Delete
</a>
</td>

</tr>

<?php } ?>

</table>
</div>

<div class="pagination">
<?php for($i=1;$i<=$pages;$i++){ ?>
<a href="scan-history.php?page=<?php echo $i; ?>"><?php echo $i; ?></a>
<?php } ?>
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
window.location='logout.php';
}
});
}
</script>
</body>
</html>

<?php include("footer1.php");?>