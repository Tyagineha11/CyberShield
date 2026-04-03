<?php
session_start();
include "config.php";

$msg="";
$msg_type="";

if(isset($_POST['login'])){

$email = mysqli_real_escape_string($conn,$_POST['email']);
$password = $_POST['password'];
$ip = $_SERVER['REMOTE_ADDR'];

/* CHECK ACCOUNT LOCK */
$lockQuery = mysqli_query($conn,"SELECT account_locked,id FROM users WHERE email='$email'");
$lockData = mysqli_fetch_assoc($lockQuery);

if($lockData && $lockData['account_locked']==1){
$msg="Account Locked! Contact Admin";
$msg_type="error";
}else{

/* CHECK FAILED ATTEMPTS */
$attemptQuery = mysqli_query($conn,"
SELECT COUNT(*) as total FROM login_attempts
WHERE email='$email'
AND attempt_time > (NOW() - INTERVAL 5 MINUTE)
");

$attemptData = mysqli_fetch_assoc($attemptQuery);

/* ================= AI RISK ANALYSIS ================= */
$data = json_encode([
    "attempts" => $attemptData['total'],
    "ip" => $ip
]);

$options = [
    "http" => [
        "header"  => "Content-Type: application/json",
        "method"  => "POST",
        "content" => $data
    ]
];

$context = stream_context_create($options);
$result = @file_get_contents("http://127.0.0.1:5000/analyze", false, $context);

$risk = "low"; // default
if($result){
    $response = json_decode($result, true);
    if(isset($response['risk'])){
        $risk = $response['risk'];
    }
}
/* =================================================== */

if($attemptData['total'] >= 5){

/* LOCK ACCOUNT */
mysqli_query($conn,"UPDATE users SET account_locked=1 WHERE email='$email'");

/* ALERT */
mysqli_query($conn,"
INSERT INTO alerts (user_id, ip_address, alert_text, severity)
VALUES (NULL, '$ip', 'AI: Account locked due to multiple failed attempts', 'high')
");

/* ACTIVITY LOG */
mysqli_query($conn,"
INSERT INTO activity_logs(user_id, activity, ip_address)
VALUES (NULL, 'Account locked for $email', '$ip')
");

$msg="Too many attempts! Account Locked";
$msg_type="error";

}else{

$query = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

if(mysqli_num_rows($query) > 0){

$row = mysqli_fetch_assoc($query);

if(password_verify($password,$row['password'])){

/* SESSION SECURITY */
session_regenerate_id(true);

$_SESSION['user_id'] = $row['id'];
$_SESSION['user_name'] = $row['name'];
$_SESSION['last_activity'] = time();

/* LOGIN LOG */
mysqli_query($conn,"
INSERT INTO login_logs(user_id,email,ip_address)
VALUES('".$row['id']."','".$email."','".$ip."')
");

/* ALERT */
mysqli_query($conn,"
INSERT INTO alerts (user_id, ip_address, alert_text, severity)
VALUES ('".$row['id']."', '$ip', 'User logged in successfully', 'low')
");

/* ACTIVITY */
mysqli_query($conn,"
INSERT INTO activity_logs(user_id, activity, ip_address)
VALUES ('".$row['id']."', 'User Logged In', '$ip')
");

/* CLEAR FAILED ATTEMPTS */
mysqli_query($conn,"DELETE FROM login_attempts WHERE email='$email'");

if(isset($_POST['remember'])){
setcookie("user_email",$email,time()+86400);
}

$msg="Login Successful";
$msg_type="success";

}else{

/* FAILED LOGIN */
mysqli_query($conn,"
INSERT INTO login_attempts(email,ip_address)
VALUES('$email','$ip')
");

/* AI ALERT */
mysqli_query($conn,"
INSERT INTO alerts (user_id, ip_address, alert_text, severity)
VALUES (NULL, '$ip', 'AI Risk: $risk login attempt for $email', '$risk')
");

/* ACTIVITY */
mysqli_query($conn,"
INSERT INTO activity_logs(user_id, activity, ip_address)
VALUES (NULL, 'Failed login attempt for $email (Risk: $risk)', '$ip')
");

$msg="Wrong Password!";
$msg_type="error";
}

}else{
$msg="Email not registered!";
$msg_type="error";
}

}

}

}
?>
<?php include("header.php")?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>

nav{
    margin-top: -2px;
}


body{
  background:linear-gradient(135deg,#e0f2fe,#f4f7fc);
  height:100vh;
  display:flex;
  justify-content:center;
  align-items:center;
  flex-direction:column;   /* ⭐ VERY IMPORTANT */
  gap:20px;                /* ⭐ Space between demo box & form 
}

/* DEMO BOX */
.demo-box{
background:#fff;
padding:15px 25px;
border-radius:12px;
box-shadow:0 5px 15px rgba(0,0,0,0.08);
font-size:14px;
color:#334155;
text-align:center;
margin-top: 35px;
}


/* LOGIN CARD */
.login-container{
  background:white;
  padding:50px 40px;
  width:380px;
  border-radius:18px;
  box-shadow:0 10px 30px rgba(0,0,0,0.08);
  text-align:center;
}

.login-container h2{
  color:#2563eb;
  margin-bottom:10px;
}

.login-container p{
  color:#64748b;
  margin-bottom:30px;
  font-size:0.9rem;
}

/* INPUT GROUP */
.input-group{
  margin-bottom:20px;
  text-align:left;
}

.input-group label{
  display:block;
  margin-bottom:6px;
  font-weight:500;
  color:#334155;
}

.input-group input{
  width:100%;
  padding:12px;
  border:1px solid #cbd5e1;
  border-radius:8px;
  outline:none;
  transition:0.3s;
}

.input-group input:focus{
  border-color:#2563eb;
  box-shadow:0 0 5px rgba(37,99,235,0.3);
}

/* REMEMBER + FORGOT */
.options{
  display:flex;
  justify-content:space-between;
  align-items:center;
  font-size:0.9rem;
  margin-bottom:25px;
}

.options label{
  color:#475569;
}

.options a{
  text-decoration:none;
  color:#2563eb;
}

.options a:hover{
  text-decoration:underline;
}

/* BUTTON */
.btn{
  width:100%;
  padding:13px;
  background:#2563eb;
  color:white;
  border:none;
  border-radius:8px;
  font-size:1rem;
  cursor:pointer;
  transition:0.3s;
}

.btn:hover{
  background:#1e40af;
}

/* SIGNUP LINK */
.signup{
  margin-top:20px;
  font-size:0.9rem;
}

.signup a{
  color:#2563eb;
  text-decoration:none;
  font-weight:500;
}

.signup a:hover{
  text-decoration:underline;
}

/* ANIMATION */
.login-container{
  animation:fadeIn 1s ease;
}

@keyframes fadeIn{
  from{
    opacity:0;
    transform:translateY(20px);
  }
  to{
    opacity:1;
    transform:translateY(0);
  }
}

/* MOBILE */
@media(max-width:768px){



/* MOBILE */
@media(max-width:768px){

  body{
    padding-top:90px;
  }

  .login-container{
    width:90%;
    padding:35px 25px;
  }

  .login-container h2{
    font-size:1.6rem;
  }

  .demo-box{
    font-size:13px;
    padding:12px 15px;
  }

  .options{
    flex-direction:column;
    align-items:flex-start;
  }

}

/* SMALL MOBILE */
@media(max-width:480px){

  body{
    padding-top:80px;
  }

  .login-container{
    padding:30px 20px;
  }

  .btn{
    font-size:0.9rem;
    padding:12px;
  }

}
</style>
</head>

<body>

<!-- DEMO LOGIN BOX -->
<div class="demo-box">
<b>Demo Login Details</b><br>
Email ID : tyagi.neha1130@gmail.com <br>
Password : 12
</div>

<div class="login-container">
<h2>Welcome Back</h2>
<p>Login to access your CyberShield dashboard</p>

<form method="POST">

<div class="input-group">
<label>Email Address</label>
<input type="email" name="email" required
value="<?php if(isset($_COOKIE['user_email'])) echo $_COOKIE['user_email']; ?>">
</div>

<div class="input-group">
<label>Password</label>
<input type="password" name="password" required>
</div>

<div class="options">
<label>
<input type="checkbox" name="remember"> Remember me
</label>
<a href="forgot-password.php">Forgot Password?</a>
</div>

<button type="submit" name="login" class="btn">Login</button>

</form>

<div class="signup">
Don’t have an account?
<a href="signup.php">Create Account</a>
</div>
</div>

<?php if($msg!=""){ ?>

<script>

Swal.fire({
icon:'<?php echo $msg_type; ?>',
title:'<?php echo $msg; ?>',
confirmButtonColor:'#2563eb'
}).then((result)=>{

<?php if($msg_type=="success"){ ?>
window.location='dashboard.php';
<?php } ?>

});

</script>

<?php } ?>

