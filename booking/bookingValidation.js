function validateForm(event) {
    // Prevent form submission
    event.preventDefault();

    // Clear previous alert messages
    const alertMessages = document.querySelectorAll(".alert");
    alertMessages.forEach(msg => msg.textContent = '');

    let valid = true;
    let messages = [];

    // Get form values
    const name = document.querySelector('input[name="name"]').value.trim();
    const email = document.querySelector('input[name="email"]').value.trim();
    const mobile = document.querySelector('input[name="mobile"]').value.trim();
    const eventDate = new Date(document.querySelector('input[name="eventdate"]').value);
    const startTime = document.querySelector('input[name="eventstartingtime"]').value;
    const endTime = document.querySelector('input[name="eventendingtime"]').value;
    const additionalInfo = document.querySelector('textarea[name="additional_info"]').value.trim();

    // Name validation
    if (!/^[A-Za-z\s]+$/.test(name)) {
        messages.push("Full Name can only contain letters and spaces.");
        valid = false;
    }

    // Email validation
    if (!/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.(com|org|net|info|co|io|biz)$/.test(email)) {
        messages.push("Invalid email format.");
        valid = false;
    }

    // Mobile validation
    if (!/^\d{10}$/.test(mobile)) {
        messages.push("Contact number must be exactly 10 digits.");
        valid = false;
    }

    // Additional info validation
    if (additionalInfo.length >= 100) {
        messages.push("Additional Information must be less than 100 characters.");
        valid = false;
    }

    // Event date validation
    const today = new Date();
    today.setHours(0, 0, 0, 0); // Set time to midnight for comparison
    if (eventDate <= today) {
        messages.push("Event date must be a future date.");
        valid = false;
    }

    // Event times validation
    
    // Convert start and end times to Date objects for comparison
    const startTimeParts = startTime.split(':');
    const endTimeParts = endTime.split(':');

    // Create Date objects for comparison
    const startDateTime = new Date(eventDate);
    startDateTime.setHours(startTimeParts[0], startTimeParts[1]);

    const endDateTime = new Date(eventDate);
    endDateTime.setHours(endTimeParts[0], endTimeParts[1]);

    // Check if the end time is greater than the start time
    if (endDateTime <= startDateTime) {
        messages.push("Event Ending Time must be greater than Event Starting Time.");
        valid = false;
    }

    // Show alert messages
    if (!valid) {
        alert(messages.join("\n"));
    } else {
        // If valid, submit the form
        event.currentTarget.submit();
    }
}

document.addEventListener("DOMContentLoaded", function() {
    const form = document.querySelector('form');
    form.addEventListener('submit', validateForm);
});
