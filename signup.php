<?php
include "config.php";

$msg = "";
$msg_type = "";

if(isset($_POST['signup'])){

$name = mysqli_real_escape_string($conn,$_POST['name']);
$email = mysqli_real_escape_string($conn,$_POST['email']);
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

/* PASSWORD MATCH CHECK */

if($password != $confirm_password){
$msg = "Passwords do not match!";
$msg_type = "error";
}else{

/* EMAIL CHECK */

$check = mysqli_query($conn,"SELECT id FROM users WHERE email='$email'");

if(mysqli_num_rows($check) > 0){
$msg = "Email already registered!";
$msg_type = "error";
}else{

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$insert = mysqli_query($conn,
"INSERT INTO users (name,email,password) VALUES ('$name','$email','$hashed_password')"
);

if($insert){
$msg = "Signup Successful";
$msg_type = "success";
}else{
$msg = "Something went wrong!";
$msg_type = "error";
}

}

}

}
?>
<?php include("header.php")?>

<!-- SWEET ALERT CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
nav{
    margin-top: -2px;
}


  .main{
    background:linear-gradient(135deg,#e0f2fe,#f4f7fc);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
  }

  /* CARD */
  .signup-container{
    background:white;
    padding:45px 40px;
    width:400px;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    text-align:center;
    animation:fadeIn 1s ease;
    margin-top: 55px;
  }

  .signup-container h2{
    color:#2563eb;
    margin-bottom:10px;
  }

  .signup-container p{
    color:#64748b;
    margin-bottom:25px;
    font-size:0.9rem;
  }

  /* INPUT GROUP */
  .input-group{
    margin-bottom:18px;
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
    margin-top:5px;
  }

  .btn:hover{
    background:#1e40af;
  }

  /* LOGIN LINK */
  .login-link{
    margin-top:20px;
    font-size:0.9rem;
  }

  .login-link a{
    color:#2563eb;
    text-decoration:none;
    font-weight:500;
  }

  .login-link a:hover{
    text-decoration:underline;
  }

  /* ERROR TEXT */
  .error{
    color:red;
    font-size:0.85rem;
    margin-top:5px;
  }

  /* ANIMATION */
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
</style>


<div class="main">
<div class="signup-container">
<h2>Create Account</h2>
<p>Join CyberShield to stay safe online</p>

<form id="signupForm" method="POST">

<div class="input-group">
<label>Full Name</label>
<input type="text" name="name" placeholder="Enter your Full Name" required>
</div>

<div class="input-group">
<label>Email Address</label>
<input type="email" name="email" placeholder="Enter your Email Address" required>
</div>

<div class="input-group">
<label>Password</label>
<input type="password" id="password" placeholder="Create your new password" name="password" required>
</div>

<div class="input-group">
<label>Confirm Password</label>
<input type="password" id="confirmPassword" placeholder="Enter Confirm Password" name="confirm_password" required>
</div>

<button type="submit" name="signup" class="btn">Sign Up</button>

</form>

<div class="login-link">
Already have an account?
<a href="login.php">Login</a>
</div>

</div>
</div>

<script>

/* CLIENT SIDE SWEET ALERT PASSWORD CHECK */

document.getElementById("signupForm").addEventListener("submit", function(e){

let pass = document.getElementById("password").value;
let confirmPass = document.getElementById("confirmPassword").value;

if(pass !== confirmPass){
e.preventDefault();
Swal.fire({
icon:'error',
title:'Oops...',
text:'Passwords do not match!'
});
}

});

</script>

<?php if($msg!=""){ ?>

<script>

Swal.fire({
icon:'<?php echo $msg_type; ?>',
title:'<?php echo $msg; ?>',
confirmButtonColor:'#2563eb'
}).then((result)=>{

<?php if($msg_type=="success"){ ?>
window.location='login.php';
<?php } ?>

});

</script>

<?php } ?>

<?php include("footer.php")?>