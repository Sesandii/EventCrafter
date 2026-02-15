function enableEditing() {
    document.getElementById("firstName").removeAttribute("readonly");
    document.getElementById("lastName").removeAttribute("readonly");
    document.getElementById("contactNumber").removeAttribute("readonly");
    document.getElementById("email").removeAttribute("readonly");
    
    document.getElementById("editProfileBtn").style.display = 'none';
    document.getElementById("saveProfileBtn").style.display = 'inline-block';
    document.getElementById("back").style.display = 'none';
}

function redirectDashboard() {
    window.location.href = "../home-signed/home-signed.php"; // Adjust as necessary
}