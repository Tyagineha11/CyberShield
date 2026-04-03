<h2>CyberShield</h2>

<span class="close-btn" onclick="closeSidebar()">✖</span>

<ul>
<li><a href="dashboard.php">Dashboard</a></li>
<li><a href="analyzer.php">Analyzer</a></li>
<li><a href="password-check.php">Password Check</a></li>
<li><a href="link-check.php">Link Scanner</a></li>
<li><a href="alerts.php">Alerts</a></li>
<li><a href="reports.php">Reports</a></li>
<li><a href="scan-history.php">Scan History</a></li>
<li><a href="profile.php">Profile</a></li>
</ul>

<script>
function toggleSidebar(){
  document.querySelector(".sidebar").classList.add("active");
}

function closeSidebar(){
  document.querySelector(".sidebar").classList.remove("active");
}
</script>


<style>


/* ===================== */
/* SIDEBAR */
/* ===================== */

.sidebar{
  width:230px;
  height:100vh;
  background:#2563eb;
  padding:25px 20px;
  color:white;
  position:fixed;
  top:0;
  left:0;
  transition:0.3s;
  z-index:1000;
}

.sidebar h2{
  text-align:center;
  margin-bottom:40px;
}

/* CLOSE BUTTON */
.close-btn{
  display:none;
  font-size:22px;
  position:absolute;
  top:15px;
  right:15px;
  cursor:pointer;
}

/* MENU */
.sidebar ul{
  list-style:none;
}

.sidebar ul li{
  padding:12px 10px;
  margin-bottom:10px;
  border-radius:8px;
  transition:0.3s;
}

.sidebar ul li:hover{
  background:rgba(255,255,255,0.2);
}

.sidebar ul li a{
  text-decoration:none;
  color:white;
  display:block;
}


/* ===================== */
/* 📱 MOBILE */
/* ===================== */

@media(max-width:768px){


  .close-btn{
    display:block;
  }

  .sidebar{
    left:-250px;
  }

  .sidebar.active{
    left:0;
  }
</style>




