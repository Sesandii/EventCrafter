function validateForm() {
    // Get form values
    let fname = document.getElementById("firstName").value.trim();
    let lname = document.getElementById("lastName").value.trim();
    let email = document.getElementById("email").value.trim();
    let mobile = document.getElementById("contactNumber").value.trim();

    // Regex patterns for validation
    let namePattern = /^[A-Za-z\s]+$/;
    let emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
    let mobilePattern = /^[0-9]{10}$/;

    // Validate first name (letters and spaces only)
    if (!namePattern.test(fname)) {
        alert("First name can only contain letters and spaces.");
        return false;
    }

    // Validate last name (letters and spaces only)
    if (!namePattern.test(lname)) {
        alert("Last name can only contain letters and spaces.");
        return false;
    }

    // Validate email (proper email format)
    if (!emailPattern.test(email)) {
        alert("Please enter a valid email address.");
        return false;
    }

    // Validate mobile number (exactly 10 digits)
    if (!mobilePattern.test(mobile)) {
        alert("Mobile number must be exactly 10 digits.");
        return false;
    }

    // If all validations pass
    return true;
}
