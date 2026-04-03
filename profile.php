<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
exit;
}

$user_id = $_SESSION['user_id'];

/* FETCH USER */
$userQuery = mysqli_query($conn,"SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($userQuery);

/* UPDATE PROFILE */
if(isset($_POST['update_profile'])){
$name = mysqli_real_escape_string($conn,$_POST['name']);
$email = mysqli_real_escape_string($conn,$_POST['email']);

mysqli_query($conn,"UPDATE users SET name='$name',email='$email' WHERE id='$user_id'");

header("Location: profile.php?updated=1");
exit;
}

/* CHANGE PASSWORD */
if(isset($_POST['update_password'])){
$current = $_POST['current'];
$new = $_POST['new'];
$confirm = $_POST['confirm'];

if(password_verify($current,$user['password'])){
if($new == $confirm){

$hash = password_hash($new,PASSWORD_DEFAULT);
mysqli_query($conn,"UPDATE users SET password='$hash' WHERE id='$user_id'");

header("Location: profile.php?pass=1");
exit;

}else{
$msg="New Password Not Match";
}
}else{
$msg="Wrong Current Password";
}
}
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
  gap:10px;
}

.topbar h3{
  font-size:18px;
  color:#000;
}

/* CONTENT */
.content{
  padding:30px;
}

/* BOX */
.box{
  background:white;
  padding:25px;
  border-radius:16px;
  margin-bottom:25px;
}

/* PROFILE HEADER */
.profile-header{
  display:flex;
  align-items:center;
  gap:20px;
  flex-wrap:wrap;
}

/* AVATAR */
.avatar{
  width:70px;
  height:70px;
  border-radius:50%;
  background:#dbeafe;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:26px;
  font-weight:bold;
  color:#2563eb;
}

/* INPUT */
input{
  width:100%;
  padding:12px;
  border-radius:10px;
  border:1px solid #cbd5e1;
  font-size:14px;
}

/* BUTTON */
.btn{
  background:#2563eb;
  color:white;
  border:none;
  padding:12px 18px;
  border-radius:10px;
  cursor:pointer;
  width:fit-content;
}

label{
  /*display:flex;*/
  /*align-items:center;*/
  /*justify-content:space-between;*/
  /*gap:10px;*/
  /*width:100%;*/
}

input[type="checkbox"]{
  /*width:auto;*/
  height:18px;
  cursor:pointer;
}

/* MESSAGE */
.msg{
  background:#dcfce7;
  color:#166534;
  padding:10px;
  border-radius:8px;
  margin-bottom:15px;
}

/* ERROR */
.error{
  background:#fee2e2;
  color:#991b1b;
  padding:10px;
  border-radius:8px;
  margin-bottom:15px;
}

/* DARK MODE */
body.dark-mode{
  background:#0f172a;
  color:white;
}

body.dark-mode .box{
  background:#1e293b;
}

body.dark-mode .topbar{
  background:#1e293b;
}

body.dark-mode input{
  background:#0f172a;
  color:white;
  border:1px solid #334155;
}

/* ================= */
/* 📱 MOBILE */
/* ================= */

@media(max-width:768px){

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

  /* PROFILE STACK */
  .profile-header{
    flex-direction:column;
    align-items:flex-start;
  }

  .avatar{
    width:60px;
    height:60px;
    font-size:22px;
  }

  input{
    font-size:13px;
    padding:10px;
  }

  .btn{
    width:100%;
    text-align:center;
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
<!-- ⭐ IMPORTANT: PHP DARK MODE APPLY -->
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

<h3>User Profile</h3>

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

<?php if(isset($_GET['updated'])){ ?>
<div class="msg">Profile Updated Successfully ✅</div>
<?php } ?>

<?php if(isset($_GET['pass'])){ ?>
<div class="msg">Password Updated Successfully 🔐</div>
<?php } ?>

<?php if(isset($msg)){ ?>
<div style="background:#fee2e2;color:#991b1b;padding:10px;border-radius:8px;margin-bottom:15px;">
<?php echo $msg; ?>
</div>
<?php } ?>

<!-- PROFILE -->
<div class="box">
<h2>Profile Information</h2>

<div class="profile-header" style="margin:20px 0;">
<div class="avatar">
<?php echo strtoupper(substr($user['name'],0,1)); ?>
</div>
<div>
<h3><?php echo $user['name']; ?></h3>
<p><?php echo $user['email']; ?></p>
</div>
</div>

<form method="POST">
<input type="text" name="name" value="<?php echo $user['name']; ?>" required><br><br>
<input type="email" name="email" value="<?php echo $user['email']; ?>" required><br><br>
<button class="btn" name="update_profile">Update Profile</button>
</form>
</div>

<!-- PASSWORD -->
<div class="box">
<h2>Change Password</h2>

<form method="POST">
<input type="password" name="current" placeholder="Current Password" required><br><br>
<input type="password" name="new" placeholder="New Password" required><br><br>
<input type="password" name="confirm" placeholder="Confirm Password" required><br><br>

<button class="btn" name="update_password">Update Password</button>
</form>
</div>

<!-- SETTINGS -->
<div class="box">
<h2>Settings</h2>


<label>
  Dark Mode
  <input type="checkbox" id="darkToggle" onchange="toggleDarkMode()">
</label>

</div>

</div>
</div>

<script>
function toggleDarkMode(){

  let checkbox = document.getElementById("darkToggle");

  if(checkbox.checked){
    document.body.classList.add("dark-mode");
    localStorage.setItem("theme","dark");
  }else{
    document.body.classList.remove("dark-mode");
    localStorage.setItem("theme","light");
  }
}

// page load pe check karo saved theme
window.onload = function(){

  if(localStorage.getItem("theme") === "dark"){
    document.body.classList.add("dark-mode");
    document.getElementById("darkToggle").checked = true;
  }

}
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
