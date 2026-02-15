function validateForm() {
    var fname = document.getElementById("admin_fname").value;
    var lname = document.getElementById("admin_lname").value;
    var email = document.getElementById("admin_email").value;
    var mobile = document.getElementById("admin_mobile").value;

    // Regular expressions for validation
    var nameRegex = /^[A-Za-z\s]+$/;
    var emailRegex = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
    var mobileRegex = /^\d{10}$/;

    // First name and last name validation
    if (!nameRegex.test(fname)) {
        alert("First name can only contain letters and spaces.");
        return false;
    }

    if (!nameRegex.test(lname)) {
        alert("Last name can only contain letters and spaces.");
        return false;
    }

    // Email validation
    if (!emailRegex.test(email)) {
        alert("Please enter a valid email address.");
        return false;
    }

    // Mobile number validation
    if (!mobileRegex.test(mobile)) {
        alert("Mobile number must contain exactly 10 digits.");
        return false;
    }

    return true;
}
