function validateForm() {
    const username = document.getElementById('username').value;
    const password = document.getElementById('password').value;
    
    if (username === "" || password === "") {
        alert("Username and Password must be filled out.");
        return false;  // Prevent form submission if validation fails
    }

    return true;  // Allow form submission if validation passes
}
