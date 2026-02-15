<?php
session_start(); // Start the session

require_once '../config.php';

// Check if user ID is set in session
if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];

    // Check if the form is submitted
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Get the updated profile data from POST request
        $adminFname = $_POST['admin_fname'];
        $adminLname = $_POST['admin_lname'];
        $adminMobile = $_POST['admin_mobile'];
        $adminEmail = $_POST['admin_email'];

        // Prepare the query to update the admin details
        $stmt = $conn->prepare("UPDATE admin SET admin_fname = ?, admin_lname = ?, admin_mobile = ?, admin_email = ? WHERE admin_id = ?");

        if ($stmt === false) {
            die("Error preparing statement: " . htmlspecialchars($conn->error));
        }

        $stmt->bind_param("ssssi", $adminFname, $adminLname, $adminMobile, $adminEmail, $userId);
        if ($stmt->execute()) {
            echo "<script>alert('Profile Updated Successfully');
            window.location.href='View_Admin_Profile.php'</script>";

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
