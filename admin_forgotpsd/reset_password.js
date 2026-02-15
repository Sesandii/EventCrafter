document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('form');
    const username = document.querySelector('input[name="username"]');
    const email = document.querySelector('input[name="email"]');
    const newPassword = document.querySelector('input[name="new_password"]');
    const confirmPassword = document.querySelector('input[name="confirm_password"]');

    form.addEventListener('submit', function (event) {
        // Validate empty fields
        if (username.value.trim() === '' || email.value.trim() === '' || 
            newPassword.value.trim() === '' || confirmPassword.value.trim() === '') {
            alert("Please fill in all fields.");
            event.preventDefault(); // Prevent form submission
            return; // Stop execution
        }

        // Validate email format
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(email.value)) {
            alert("Please enter a valid email address.");
            event.preventDefault(); // Prevent form submission
            return; // Stop execution
        }

        // Validate password match
        if (newPassword.value !== confirmPassword.value) {
            alert("Passwords do not match!");
            event.preventDefault(); // Prevent form submission
        }
    });
});
