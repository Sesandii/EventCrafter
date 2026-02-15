function enableEditing() {
    document.getElementById("admin_fname").removeAttribute("readonly");
    document.getElementById("admin_lname").removeAttribute("readonly");
    document.getElementById("admin_mobile").removeAttribute("readonly");
    document.getElementById("admin_email").removeAttribute("readonly");
    
    document.getElementById("editProfileBtn").style.display = 'none';
    document.getElementById("saveProfileBtn").style.display = 'inline-block';
    document.getElementById("back").style.display = 'none';
}

function redirectDashboard() {
    window.location.href = "../dashboard/index.php";
}
