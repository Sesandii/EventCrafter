<?php
session_start(); // Start the session

require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inputUsername = trim($_POST['username']);
    $inputPassword = trim($_POST['password']);

    // Prepare the query to fetch the user by admin_username
    $stmt = $conn->prepare("SELECT admin_id, admin_username, admin_password FROM admin WHERE admin_username = ?");
    
    // Check if the statement was prepared correctly
    if ($stmt === false) {
        die("Error preparing statement: " . $conn->error);
    }

    $stmt->bind_param("s", $inputUsername);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    // Check if user exists and verify the admin_password
    if ($user && password_verify($inputPassword, $user['admin_password'])) {
        // Store user details in session
        $_SESSION['user_id'] = $user['admin_id'];
        $_SESSION['username'] = $user['admin_username'];

        // Redirect to dashboard
        header("Location: ../dashboard/index.php");
        exit();
    } else {
        // If credentials are wrong, show an alert
        echo "<script>alert('Invalid username or password');
        window.location.href='admin.html';</script>";
    }

    $stmt->close();
}

$conn->close();
?>
