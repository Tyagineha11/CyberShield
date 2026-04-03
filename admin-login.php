<?php
session_start();
include "config.php";

if(isset($_POST['login'])){

$email=$_POST['email'];
$pass=md5($_POST['password']);

$q=mysqli_query($conn,"
SELECT * FROM admin 
WHERE email='$email' 
AND password='$pass'
");

if(mysqli_num_rows($q)>0){

$_SESSION['admin']=true;

header("Location: admin-dashboard.php");
exit;

}else{
$msg="Invalid Login";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Registration</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- FAVICON -->
<link rel="icon" type="image/png" sizes="256x256" href="Image/favicon.png">
<link rel="shortcut icon" href="Image/favicon.png">

<style>
body{
  background:linear-gradient(120deg,#2563eb,#7c3aed);
  display:flex;
  justify-content:center;
  align-items:center;
  min-height:100vh;
  padding:20px; /* 🔥 important for mobile */
  font-family:Segoe UI;
}

/* WRAPPER */
.login-wrapper{
  display:flex;
  flex-direction:column;
  gap:15px;
  align-items:center;
  width:100%;
  max-width:380px; /* 🔥 control width */
}

/* FORM */
form{
  background:white;
  padding:30px;
  border-radius:20px;
  width:100%;
  box-shadow:0 20px 40px rgba(0,0,0,.2);
}

/* INPUT */
input{
  width:100%;
  padding:12px;
  margin-bottom:15px;
  border-radius:10px;
  border:1px solid #ddd;
  font-size:14px;
}

/* BUTTON */
button{
  width:100%;
  padding:12px;
  background:#2563eb;
  border:none;
  color:white;
  border-radius:10px;
  font-size:16px;
  cursor:pointer;
}

/* HEADING */
h2{
  text-align:center;
  margin-bottom:20px;
}

/* ERROR */
.error{
  color:red;
  text-align:center;
}

/* DEMO BOX */
.demo-box{
  background:#fff;
  padding:15px 20px;
  border-radius:12px;
  box-shadow:0 5px 15px rgba(0,0,0,0.08);
  font-size:13px;
  color:#334155;
  text-align:center;
  width:100%;
}

/* 📱 MOBILE FIX */
@media(max-width:480px){

  form{
    padding:20px;
    border-radius:15px;
  }

  h2{
    font-size:20px;
  }

  input{
    font-size:13px;
    padding:10px;
  }

  button{
    padding:10px;
    font-size:14px;
  }

  .demo-box{
    font-size:12px;
    padding:12px;
  }

}
</style>

</head>

<body>
<!-- DEMO LOGIN BOX -->
<div class="login-wrapper">
<div class="demo-box">
<b>Demo Login Details</b><br>
Email ID : admin@gmail.com <br>
Password : 123456
</div>

<form method="post">
<h2>Admin Login</h2>

<?php if(isset($msg)) echo "<p class='error'>$msg</p>"; ?>

<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>

<button name="login">Login</button>

</form>
</div>

</body>
</html>