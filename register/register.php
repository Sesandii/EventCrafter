<?php
require_once '../config.php';

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if all required form data is present
    $first_name = isset($_POST['first_name']) ? $conn->real_escape_string($_POST['first_name']) : '';
    $last_name = isset($_POST['last_name']) ? $conn->real_escape_string($_POST['last_name']) : '';
    $username = isset($_POST['username']) ? $conn->real_escape_string($_POST['username']) : '';
    $email = isset($_POST['email']) ? $conn->real_escape_string($_POST['email']) : '';
    $mobile = isset($_POST['phone']) ? $conn->real_escape_string($_POST['phone']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

    // Validate that all fields are filled
    if ($first_name && $last_name && $username && $email && $mobile && $password && $confirm_password) {
        // Validate password match
        if ($password !== $confirm_password) {
            echo "<script>alert('Passwords do not match!'); window.history.back();</script>";
            exit;
        } else {
            // Check if username already exists
            $checkUsernameQuery = "SELECT * FROM user WHERE username = '$username'";
            $usernameResult = $conn->query($checkUsernameQuery);
            
            if ($usernameResult->num_rows > 0) {
                echo "<script>alert('Error: Username already exists. Please choose a different username.'); window.history.back();</script>";
                exit;
            } else {
                // Hash the password before storing it
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // SQL query to insert data into the 'user' table
                $sql = "INSERT INTO user (user_fname, user_lname, username, user_email, user_mobile, user_password) 
                        VALUES ('$first_name', '$last_name', '$username', '$email', '$mobile', '$hashed_password')";

                if ($conn->query($sql) === TRUE) {
                    echo "<script>alert('Registration successful!'); window.location.href='../login/log.html';</script>";
                    exit; // Always call exit after redirecting
                } else {
                    echo "<script>alert('Error: " . $conn->error . "'); window.history.back();</script>";
                    exit;
                }
            }
        }
    } else {
        echo "<script>alert('Required fields are missing.'); window.history.back();</script>";
        exit;
    }

    
}
$conn->close();
?>
