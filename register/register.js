document.getElementById('registerForm').addEventListener('submit', function(event) {
    let firstName = document.querySelector('input[name="first_name"]').value;
    let lastName = document.querySelector('input[name="last_name"]').value;
    let password = document.querySelector('input[name="password"]').value;
    let confirmPassword = document.querySelector('input[name="confirm_password"]').value;
    let phone = document.querySelector('input[name="phone"]').value;
    let email = document.querySelector('input[name="email"]').value;

    // Validate email format
    let emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
    if (!email.match(emailPattern)) {
        alert('Please enter a valid email address.');
        event.preventDefault();
        return;
    }

    // Validate phone number (only digits and exactly 10 digits)
    let phonePattern = /^\d{10}$/;
    if (!phone.match(phonePattern)) {
        alert('Phone number must be exactly 10 digits and contain only numbers.');
        event.preventDefault();
        return;
    }

    // Validate password and confirm password match
    if (password !== confirmPassword) {
        alert('Passwords do not match.');
        event.preventDefault();
        return;
    }

    // Validate first name and last name (no numbers or special characters allowed)
    let namePattern = /^[a-zA-Z]+$/;
    if (!namePattern.test(firstName)) {
        alert('First name should only contain letters.');
        event.preventDefault();
        return;
    }

    if (!namePattern.test(lastName)) {
        alert('Last name should only contain letters.');
        event.preventDefault();
        return;
    }

    // Log successful validation before form submission
    console.log("Validation successful! Submitting the form...");
});
