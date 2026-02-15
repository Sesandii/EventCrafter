<?php
// Start session to retrieve the username
session_start();

require_once '../config.php';

// Check if the form is submitted
if (isset($_POST['name'])) {
    // Check if the user is logged in
    if (!isset($_SESSION['username'])) {
        // JavaScript for alert and redirect to login page
        echo "<script>
                alert('You have to log in first!');
                window.location.href = '../login/log.html';
              </script>";
        exit; // Stop further execution
    }

    // Retrieve the username from the session
    $username = $_SESSION['username'];

    // Collect the form data
    $name = $_POST['name'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $eventdate = $_POST['eventdate'];
    $eventstartingtime = $_POST['eventstartingtime'];
    $eventendingtime = $_POST['eventendingtime'];
    $eventvenue = $_POST['eventvenue'];
    $additional_info = $_POST['additional_info'];
    $status = "pending"; 
    $eventtype = $_POST['eventtype'];

    // SQL query to insert booking data, including username
    $sql = "INSERT INTO booking (name, mobile, email, eventdate, eventstartingtime, eventendingtime, eventvenue, additional_info, booking_date, status, eventtype, username)
            VALUES ('$name', '$mobile', '$email', '$eventdate', '$eventstartingtime', '$eventendingtime', '$eventvenue', '$additional_info', CURRENT_TIMESTAMP, '$status', '$eventtype', '$username')";

    // Execute the query and check if successful
    if (mysqli_query($conn, $sql)) {
        // JavaScript for alert and redirect
        echo "<script>
                alert('Booking successful!');
                window.location.href = '../home-signed/home-signed.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// Close the database connection
$conn->close();
?>
