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

/* LIMIT */
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 5;

/* PAGE */
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

/* TOTAL RECORD */
$total_query = mysqli_query($conn,"
SELECT COUNT(*) as total FROM alerts WHERE user_id='$user_id'
");
$total_row = mysqli_fetch_assoc($total_query);
$total_records = $total_row['total'];
$total_pages = ceil($total_records / $limit);

/* FETCH ALERTS */
$query = mysqli_query($conn,"
SELECT * FROM alerts 
WHERE user_id='$user_id'
ORDER BY id DESC
LIMIT $start,$limit
");
?>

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
}

/* BOX */
.alert-box{
  background:white;
  padding:25px;
  border-radius:18px;
  box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

/* TABLE WRAPPER (IMPORTANT) */
.table-wrapper{
  overflow-x:auto;
}

/* TABLE */
table{
  width:100%;
  border-collapse:collapse;
  min-width:600px;
}

th,td{
  padding:14px;
  text-align:left;
  border-bottom:1px solid #e2e8f0;
}

th{
  background:#f8fafc;
}

/* BADGE */
.badge{
  padding:6px 12px;
  border-radius:20px;
  font-size:13px;
  font-weight:600;
  color:white;
}

.high{background:#ef4444;}
.medium{background:#f59e0b;}
.low{background:#22c55e;}

/* PAGINATION */
.pagination{
  margin-top:20px;
  display:flex;
  flex-wrap:wrap;
  gap:5px;
}

.pagination a{
  padding:6px 12px;
  text-decoration:none;
  border-radius:6px;
  background:#e2e8f0;
  color:black;
}

.pagination a.active{
  background:#2563eb;
  color:white;
}

/* LIMIT */
.limit-form{
  display:inline-flex;
  align-items:center;
  gap:10px;
  background:white;
  padding:10px 16px;
  border-radius:12px;
  box-shadow:0 5px 15px rgba(0,0,0,0.08);
  margin-bottom:20px;
  flex-wrap:wrap;
}

.limit-form select{
  padding:8px 12px;
  border-radius:8px;
  border:1px solid #cbd5e1;
}

/* EMPTY */
.empty{
  text-align:center;
  padding:40px;
  color:#64748b;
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

  .content{
    padding:20px;
  }

  .topbar h3{
    font-size:16px;
  }

}
.table-wrapper{
  width:100%;
  overflow-x:auto;
}

/* Smooth scroll feel */
.table-wrapper::-webkit-scrollbar{
  height:6px;
}

.table-wrapper::-webkit-scrollbar-thumb{
  background:#cbd5e1;
  border-radius:10px;
}

/* Table minimum width */
table{
  min-width:600px;
}
</style>
</head>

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

<h3>Security Alerts</h3>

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

<div class="alert-box">

<h2>All Warnings</h2>

<!-- LIMIT DROPDOWN -->
<form method="GET" class="limit-form">
<label>Show</label>

<select name="limit" onchange="this.form.submit()">
<option value="5" <?php if($limit==5) echo 'selected'; ?>>5</option>
<option value="10" <?php if($limit==10) echo 'selected'; ?>>10</option>
<option value="15" <?php if($limit==15) echo 'selected'; ?>>15</option>
</select>

<span>Entries</span>
</form>

<?php if(mysqli_num_rows($query)>0){ ?>

<div class="table-wrapper">
  <table>
    <tr>
      <th>#</th>
      <th>Alert Message</th>
      <th>Date</th>
      <th>Severity</th>
    </tr>

    <?php 
    $count = $start + 1;
    while($row=mysqli_fetch_assoc($query)){
    ?>

    <tr>
      <td><?php echo $count++; ?></td>
      <td><?php echo htmlspecialchars($row['alert_text']); ?></td>
      <td><?php echo date("d M Y h:i A",strtotime($row['created_at'])); ?></td>
      <td>
        <span class="badge <?php echo $row['severity']; ?>">
          <?php echo ucfirst($row['severity']); ?>
        </span>
      </td>
    </tr>

    <?php } ?>
  </table>
</div>

<!-- PAGINATION -->
<div class="pagination">

<?php if($page>1){ ?>
<a href="?page=<?php echo $page-1; ?>&limit=<?php echo $limit; ?>">⬅ Prev</a>
<?php } ?>

<?php for($i=1;$i<=$total_pages;$i++){ ?>
<a class="<?php if($i==$page) echo 'active'; ?>"
href="?page=<?php echo $i; ?>&limit=<?php echo $limit; ?>">
<?php echo $i; ?>
</a>
<?php } ?>

<?php if($page<$total_pages){ ?>
<a href="?page=<?php echo $page+1; ?>&limit=<?php echo $limit; ?>">Next ➡</a>
<?php } ?>

</div>

<?php } else { ?>

<div class="empty">
No alerts found 🚀
</div>

<?php } ?>

</div>

</div>
</div>


</body>
</html>
<?php include("footer1.php");?>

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