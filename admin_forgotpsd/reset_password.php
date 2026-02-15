<?php
// Start session
session_start();

require_once '../config.php';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve inputs
    $input_username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Validate form data
    if (empty($input_username) || empty($email) || empty($new_password) || empty($confirm_password)) {
        echo "<script>alert('All fields are required.'); history.go(-1);</script>";
        exit();
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format.'); history.go(-1);</script>";
        exit();
    }

    // Validate password match
    if ($new_password !== $confirm_password) {
        echo "<script>alert('Passwords do not match.'); history.go(-1);</script>";
        exit();
    }

    // Check if username and email match in the database
    $stmt = $conn->prepare("SELECT admin_id FROM admin WHERE admin_username = ? AND admin_email = ?");
    $stmt->bind_param("ss", $input_username, $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Hash the new password
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        // Update the password in the database
        $update_stmt = $conn->prepare("UPDATE admin SET admin_password = ? WHERE admin_username = ?");
        $update_stmt->bind_param("ss", $hashed_password, $input_username);

        if ($update_stmt->execute()) {
            echo "<script>alert('Password updated successfully.'); window.location.href = '../login-admin/admin.html';</script>";
            exit();
        } else {
            echo "<script>alert('Error updating password.'); history.go(-1);</script>";
        }
    } else {
        echo "<script>alert('Invalid username or email.'); history.go(-1);</script>";
    }

    // Close statements and connection
    $stmt->close();
    $update_stmt->close();
    $conn->close();
}
?>
