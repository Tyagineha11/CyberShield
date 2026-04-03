<link rel="stylesheet" href="darkmode.css">
<script>
let timeout = 600000; // 10 minutes

setTimeout(() => {
    Swal.fire({
        icon: 'warning',
        title: 'Session Expired ⏳',
        text: 'Redirecting to login...',
        timer: 2000,
        showConfirmButton: false
    });

    setTimeout(() => {
        window.location.href = "login.php";
    }, 2000);

}, timeout);
</script>

<script>
window.onload = function(){

    // localStorage check
    if(localStorage.getItem("theme") === "dark"){
        document.body.classList.add("dark-mode");
    }

}
</script>

