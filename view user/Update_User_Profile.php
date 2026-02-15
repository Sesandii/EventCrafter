<?php
session_start(); // Start the session

require_once '../config.php';

// Check if user ID is set in session
if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];

    // Check if the form is submitted
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Get the updated profile data from POST request
        $userFname = $_POST['user_fname'];
        $userLname = $_POST['user_lname'];
        $userMobile = $_POST['user_mobile'];
        $userEmail = $_POST['user_email'];

        // Prepare the query to update the user details
        $stmt = $conn->prepare("UPDATE user SET user_fname = ?, user_lname = ?, user_mobile = ?, user_email = ? WHERE user_id = ?");

        if ($stmt === false) {
            die("Error preparing statement: " . htmlspecialchars($conn->error));
        }

        $stmt->bind_param("ssssi", $userFname, $userLname, $userMobile, $userEmail, $userId);
        if ($stmt->execute()) {
            echo "<script>alert('Profile Updated Successfully');
            window.location.href='View_User_Profile.php'</script>";

        } else {
            echo "Error updating profile: " . htmlspecialchars($stmt->error);
        }

        // Close the statement
        $stmt->close();
    } else {
        echo "Invalid request method.";
    }
} else {
    echo "No user is logged in.";
}

// Close the connection
$conn->close();
?>
