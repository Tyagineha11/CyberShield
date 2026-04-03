<?php
include "config.php";

$alertQuery = mysqli_query($conn,"
SELECT COUNT(*) as total FROM alerts WHERE status='unread'
");

$alertData = mysqli_fetch_assoc($alertQuery);
$alertCount = $alertData['total'];
?>

<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!-- ===== SIDEBAR ===== -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>



<div class="sidebar">

  <!-- ❌ CLOSE BUTTON (mobile only) -->
  <button class="close-btn" onclick="closeSidebar()">✖</button>

  <h2>Admin Panel</h2>

  <a href="admin-dashboard.php"
     class="<?php if($currentPage=='admin-dashboard.php') echo 'active'; ?>">
     Dashboard
  </a>

  <a href="admin-users.php"
     class="<?php if($currentPage=='admin-users.php') echo 'active'; ?>">
     Manage Users
  </a>

  <a href="admin-alerts.php"
     class="<?php if($currentPage=='admin-alerts.php') echo 'active'; ?>"
     style="position:relative;">

    Alerts

    <?php if($alertCount > 0){ ?>
    <span class="alert-badge"><?php echo $alertCount; ?></span>
    <?php } ?>

  </a>

  <a href="admin-reports.php"
     class="<?php if($currentPage=='admin-reports.php') echo 'active'; ?>">
     System Reports
  </a>

  <a href="#" onclick="confirmLogout()">Logout</a>

</div>

<style>
 /* SIDEBAR */
.sidebar{
  width:240px;
  background:#111827;
  color:#fff;
  min-height:100vh;
  padding:25px 18px;
  transition:0.3s;
}

/* TITLE */
.sidebar h2{
  margin-bottom:30px;
}

/* LINKS */
.sidebar a{
  display:block;
  color:#cbd5e1;
  text-decoration:none;
  padding:12px;
  border-radius:8px;
  margin-bottom:8px;
  transition:.2s;
}

.sidebar a:hover,
.sidebar a.active{
  background:#4f7cff;
  color:#fff;
}

/* ALERT BADGE */
.alert-badge{
  background:red;
  color:white;
  border-radius:50%;
  padding:3px 8px;
  font-size:11px;
  position:absolute;
  right:10px;
  top:10px;
}

/* CLOSE BUTTON */
.close-btn{
  display:none;
  background:none;
  border:none;
  color:white;
  font-size:22px;
  margin-bottom:10px;
  cursor:pointer;
}

/* 📱 MOBILE */
@media(max-width:768px){

  .sidebar{
    position:fixed;
    left:-260px; /* hidden */
    top:0;
    width:240px;
    height:100%;
    z-index:1000;
  }

  .sidebar.active{
    left:0; /* show */
  }

  .close-btn{
    display:block;
  }

}
</style>

<script>
function confirmLogout(){

Swal.fire({
title:'Logout?',
text:'Are you sure you want to logout?',
icon:'warning',
showCancelButton:true,
confirmButtonColor:'#ef4444',
cancelButtonColor:'#6b7280',
confirmButtonText:'Yes Logout'
}).then((result)=>{
if(result.isConfirmed){
window.location='admin-logout.php';
}
});

}
</script>