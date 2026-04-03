<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include "config.php";

if(!isset($_SESSION['admin'])){
header("Location: admin-login.php");
exit;
}

/* DELETE USER */
if(isset($_GET['delete'])){
$id=$_GET['delete'];
mysqli_query($conn,"DELETE FROM users WHERE id='$id'");
header("Location: admin-users.php");
exit;
}

/* SEARCH */
$search="";
if(isset($_GET['search'])){
$search=$_GET['search'];
$query=mysqli_query($conn,"
SELECT * FROM users 
WHERE name LIKE '%$search%' 
OR email LIKE '%$search%'
ORDER BY id DESC
");
}else{
$query=mysqli_query($conn,"SELECT * FROM users ORDER BY id ASC");
}
?>
<?php include("header2.php"); ?>

<style>
/* SIDEBAR */
.sidebar{
width:240px;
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
padding:15px 20px;
box-shadow:0 2px 10px rgba(0,0,0,.05);
font-size:18px;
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

/* SEARCH */
.search-box{
margin-bottom:20px;
display:flex;
gap:10px;
flex-wrap:wrap;
}

.search-box input{
padding:10px;
border-radius:8px;
border:1px solid #ddd;
flex:1;
min-width:180px;
}

.search-box button{
padding:10px 15px;
background:#2563eb;
border:none;
color:white;
border-radius:8px;
cursor:pointer;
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
box-shadow:0 10px 25px rgba(0,0,0,.08);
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

/* BUTTON */
.action-btn{
padding:6px 10px;
border-radius:6px;
color:white;
font-size:12px;
margin-bottom:5px;
display:inline-block;
}

.delete{ background:#ef4444; }
.unlock{ background:#22c55e; }

/* STATUS */
.locked{ color:#ef4444; font-weight:bold; }
.active{ color:#16a34a; font-weight:bold; }

/* ===================== */
/* 📱 TABLET */
/* ===================== */
@media(max-width:1024px){
.topbar{
font-size:16px;
}
}

/* ===================== */
/* 📱 MOBILE */
/* ===================== */
@media(max-width:768px){

body{
flex-direction:column;
}

/* 🔥 SIDEBAR MOBILE FIX */
.sidebar{
position:fixed;
left:-260px;
top:0;
width:240px;
height:100%;
background:#111827;
z-index:1000;
}

.sidebar.active{
left:0;
}

/* SHOW MENU BUTTON */
.menu-btn{
display:block;
}

/* TOPBAR */
.topbar{
font-size:16px;
padding:12px 15px;
}

/* CONTENT */
.content{
padding:20px;
}

}

/* SMALL MOBILE */
@media(max-width:480px){

.topbar{
font-size:14px;
}

.search-box input{
font-size:13px;
}

.search-box button{
font-size:13px;
padding:8px;
}

}
</style>

</head>

<body>

<?php include("admin-sidebar.php") ?>

<div class="main">
<div class="topbar">
  <button class="menu-btn" onclick="openSidebar()">☰</button>
  Manage Users
</div>

<div class="content">

<form class="search-box" method="get">
<input type="text" name="search" placeholder="Search user..." value="<?php echo $search ?>">
<button>Search</button>
</form>

<script>
    function openSidebar(){
  document.querySelector(".sidebar").classList.add("active");
}

function closeSidebar(){
  document.querySelector(".sidebar").classList.remove("active");
}
</script>
<div class="table-wrapper">
<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($u=mysqli_fetch_assoc($query)){ ?>

<tr>
<td><?php echo $u['id']; ?></td>
<td><?php echo $u['name']; ?></td>
<td><?php echo $u['email']; ?></td>

<td>
<?php 
if($u['account_locked']==1){
echo "<span class='locked'>Locked</span>";
}else{
echo "<span class='active'>Active</span>";
}
?>
</td>

<td>

<?php if($u['account_locked']==1){ ?>

<button class="action-btn unlock"
onclick="unlockUser(<?php echo $u['id']; ?>)">
Unlock
</button>

<?php } ?>

<button class="action-btn delete" onclick="deleteUser(<?php echo $u['id']; ?>)">
Delete
</button>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>
</div>

<script>
function unlockUser(id){

Swal.fire({
title:'Unlock User?',
text:'User account will be activated',
icon:'warning',
showCancelButton:true,
confirmButtonColor:'#22c55e',
cancelButtonColor:'#ef4444',
confirmButtonText:'Yes Unlock'
}).then((result)=>{
if(result.isConfirmed){
window.location='unlock-users.php?id='+id;
}
});

}

</script>


<script>
    function deleteUser(id){
Swal.fire({
title:'Delete User?',
icon:'warning',
showCancelButton:true,
confirmButtonColor:'#ef4444',
confirmButtonText:'Yes Delete'
}).then((res)=>{
if(res.isConfirmed){
window.location='?delete='+id;
}
});
}
</script>
</body>
</html>