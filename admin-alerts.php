<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include "config.php";

if(!isset($_SESSION['admin'])){
    header("Location: admin-login.php");
    exit;
}

/* MARK ALL AS READ */
mysqli_query($conn,"UPDATE alerts SET status='read' WHERE status='unread'");

/* DELETE ALERT */
if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    mysqli_query($conn,"DELETE FROM alerts WHERE id='$id'");
    header("Location: admin-alerts.php");
    exit;
}

/* PAGINATION */
$limit = 7;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if($page < 1){ $page = 1; }
$start = ($page - 1) * $limit;

/* FILTER */
$where = "";
$urlRisk = "";

if(isset($_GET['risk']) && $_GET['risk']!=""){
    $risk = mysqli_real_escape_string($conn,$_GET['risk']);
    $where = "WHERE severity='$risk'";
    $urlRisk = "&risk=$risk";
}

/* TOTAL */
$totalResult = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) as total FROM alerts $where
"));
$totalAlerts = $totalResult['total'];
$totalPages = ceil($totalAlerts / $limit);

/* FETCH */
$query = mysqli_query($conn,"
SELECT alerts.*, users.name 
FROM alerts 
LEFT JOIN users ON users.id=alerts.user_id
$where
ORDER BY alerts.id DESC
LIMIT $start, $limit
");
?>

<?php include("header2.php"); ?>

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

.filter-box{margin-bottom:20px;}

.filter-box a{
padding:8px 14px;
background:#2563eb;
color:white;
border-radius:8px;
text-decoration:none;
margin-right:8px;
font-size:13px;
}

/* TABLE */
table{
width:100%;
background:white;
border-radius:14px;
border-collapse:collapse;
overflow:hidden;
box-shadow:0 10px 25px rgba(0,0,0,.08);
}

th{
background:#2563eb;
color:white;
padding:14px;
text-align:left;
}

td{
padding:14px;
border-bottom:1px solid #e2e8f0;
}

/* 🔥 BADGE SYSTEM */
.badge{
padding:6px 12px;
border-radius:20px;
color:white;
font-size:12px;
font-weight:bold;
}

.badge.high{background:#ef4444;}
.badge.medium{background:#f59e0b;}
.badge.low{background:#22c55e;}

.delete{
background:#ef4444;
color:white;
padding:6px 12px;
border:none;
border-radius:6px;
cursor:pointer;
}

.pagination a{
padding:8px 12px;
text-decoration:none;
border-radius:6px;
margin-right:5px;
}

.active{
background:#2563eb;
color:white;
}

.normal{
background:#e2e8f0;
color:black;
}
/* MENU BUTTON */
.menu-btn{
  display:none;
  font-size:22px;
  background:none;
  border:none;
  cursor:pointer;
}

/* TABLE WRAPPER */
.table-wrapper{
  overflow-x:auto;
}

/* ===================== */
/* 📱 TABLET */
/* ===================== */
@media(max-width:1024px){

  .topbar{
    font-size:16px;
    padding:15px;
  }

}

/* ===================== */
/* 📱 MOBILE */
/* ===================== */
@media(max-width:768px){

  body{
    flex-direction:column;
  }

  /* SIDEBAR HIDE DEFAULT */
  .sidebar{
    position:fixed;
    left:-260px;
    top:0;
    width:240px;
    height:100%;
    z-index:1000;
    transition:0.3s;
  }

  /* SHOW SIDEBAR */
  .sidebar.active{
    left:0;
  }

  /* MENU BTN SHOW */
  .menu-btn{
    display:inline-block;
  }

  .topbar{
    display:flex;
    align-items:center;
    gap:10px;
    font-size:16px;
  }

  .content{
    padding:20px;
  }

  /* FILTER BOX */
  .filter-box{
    display:flex;
    flex-wrap:wrap;
    gap:8px;
  }

  .filter-box a{
    font-size:12px;
    padding:6px 10px;
  }

  /* BUTTON */
  .delete{
    font-size:12px;
    padding:5px 8px;
  }

}

/* SMALL MOBILE */
@media(max-width:480px){

  .topbar{
    font-size:14px;
  }

}

.pagination-container{
  margin-top:20px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  gap:10px;
  flex-wrap:wrap; /* 🔥 important */
}

/* MOBILE FIX */
@media(max-width:768px){

  .pagination-container{
    flex-direction:column;
    align-items:flex-start;
  }

  .pagination{
    width:100%;
    display:flex;
    flex-wrap:wrap;
    gap:6px;
  }

  .pagination a{
    font-size:12px;
    padding:6px 10px;
  }

}
</style>

</head>

<body>

<?php include("admin-sidebar.php") ?>

<div class="main">

<div class="topbar">
  <button class="menu-btn" onclick="openSidebar()">☰</button>
  🚨 Manage Alerts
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

<div class="filter-box">
<a href="admin-alerts.php">All</a>
<a href="?risk=high">High</a>
<a href="?risk=medium">Medium</a>
<a href="?risk=low">Low</a>

<a href="admin-export-pdf.php" style="background:#16a34a;">PDF</a>
<a href="admin-export-excel.php" style="background:#0ea5e9;">Excel</a>
</div>

<div class="table-wrapper">
<table>
<tr>
<th>User</th>
<th>Alert</th>
<th>Risk</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php while($a=mysqli_fetch_assoc($query)){ ?>
<tr>

<td>
<?php echo $a['name'] ? $a['name'] : 'Unknown'; ?>
</td>

<td><?php echo $a['alert_text']; ?></td>

<td>
<span class="badge <?php echo $a['severity']; ?>">
<?php echo strtoupper($a['severity']); ?>
</span>
</td>

<td><?php echo date("d M Y",strtotime($a['created_at'])); ?></td>

<td>
<button class="delete" onclick="deleteAlert(<?php echo $a['id']; ?>)">
Delete
</button>
</td>

</tr>
<?php } ?>

</table>
</div>

<!-- PAGINATION -->
<div class="pagination-container">

<div>
<b>Total Alerts : <?php echo $totalAlerts; ?></b>
</div>

<div class="pagination">

<?php
$range = 2; // kitne pages left-right dikhane hain

/* PREV BUTTON */
if($page > 1){
    echo '<a class="normal" href="?page='.($page-1).$urlRisk.'">⬅ Prev</a>';
}

/* PAGE NUMBERS */
for($i = max(1, $page - $range); $i <= min($totalPages, $page + $range); $i++){

    if($i == $page){
        echo '<a class="active">'.$i.'</a>';
    } else {
        echo '<a class="normal" href="?page='.$i.$urlRisk.'">'.$i.'</a>';
    }

}

/* NEXT BUTTON */
if($page < $totalPages){
    echo '<a class="normal" href="?page='.($page+1).$urlRisk.'">Next ➡</a>';
}
?>

</div>

</div>

</div>
</div>

<script>
function deleteAlert(id){
Swal.fire({
title:'Delete Alert?',
text:'This action cannot be undone!',
icon:'warning',
showCancelButton:true,
confirmButtonColor:'#ef4444',
confirmButtonText:'Yes Delete'
}).then((result)=>{
if(result.isConfirmed){
window.location='admin-alerts.php?delete='+id;
}
});
}
</script>

</body>
</html>