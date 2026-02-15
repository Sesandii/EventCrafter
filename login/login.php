<?php
session_start();

require_once '../config.php';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Escape user inputs for security
    $usernameInput = mysqli_real_escape_string($conn, $_POST['username']);
    $passwordInput = mysqli_real_escape_string($conn, $_POST['password']);

    // Validate inputs
    if (empty($usernameInput) || empty($passwordInput)) {
        echo "Please enter both username and password!";
        exit();
    }

    // Case-sensitive username check
    $sql = "SELECT user_id, username, user_password FROM user WHERE username = '$usernameInput'";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows === 1) {
        $row = $result->fetch_assoc();

        // Verify password
        if (password_verify($passwordInput, $row['user_password'])) {
            // Store user ID and username in session
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['username'] = $row['username']; // Store the username in the session
            // Redirect to home page
            header("Location: ../home-signed/home-signed.php");
            exit();
        } else {
            echo "Invalid password!";
        }
    } else {
        echo "No user found with that username!";
    }
}

$conn->close();
?>
