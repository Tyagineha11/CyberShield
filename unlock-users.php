<?php
include "config.php";


$id = $_GET['id'];

mysqli_query($conn,"UPDATE users SET account_locked=0 WHERE id='$id'");

mysqli_query($conn,"
INSERT INTO security_logs(log_message,log_type)
VALUES('Admin Unlocked User ID $id','medium')
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Unlocking User</title>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>

body{
margin:0;
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(135deg,#dbeafe,#eff6ff);
font-family:Segoe UI;
}

.card{
background:white;
padding:40px 60px;
border-radius:18px;
box-shadow:0 20px 40px rgba(0,0,0,.1);
text-align:center;
animation:fade 0.6s ease;
}

.spinner{
width:60px;
height:60px;
border:6px solid #e5e7eb;
border-top:6px solid #2563eb;
border-radius:50%;
margin:auto;
animation:spin 1s linear infinite;
margin-bottom:20px;
}

@keyframes spin{
0%{transform:rotate(0)}
100%{transform:rotate(360deg)}
}

@keyframes fade{
from{opacity:0; transform:translateY(20px);}
to{opacity:1; transform:translateY(0);}
}

h2{
margin:0;
color:#2563eb;
}

p{
color:#64748b;
margin-top:10px;
}

</style>

</head>

<body>

<div class="card">
<div class="spinner"></div>
<h2>Unlocking User...</h2>
<p>Please wait while system updates security status</p>
</div>

<script>

setTimeout(function(){

Swal.fire({
icon:'success',
title:'User Unlocked Successfully',
confirmButtonColor:'#2563eb'
}).then(()=>{
window.location='admin-users.php';
});

},1500);

</script>

</body>
</html>