<?php
// Database connection
require_once '../config.php';

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if all required form data is present
    $staff_id = isset($_POST['staff_id']) ? $conn->real_escape_string($_POST['staff_id']) : '';
    $first_name = isset($_POST['first_name']) ? $conn->real_escape_string($_POST['first_name']) : '';
    $last_name = isset($_POST['last_name']) ? $conn->real_escape_string($_POST['last_name']) : '';
    $username = isset($_POST['username']) ? $conn->real_escape_string($_POST['username']) : '';
    $email = isset($_POST['email']) ? $conn->real_escape_string($_POST['email']) : '';
    $mobile = isset($_POST['phone']) ? $conn->real_escape_string($_POST['phone']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

    // Validate that all fields are filled
    if ($staff_id && $first_name && $last_name && $username && $email && $mobile && $password && $confirm_password) {
        // Validate password match
        if ($password !== $confirm_password) {
            echo "<script>alert('Passwords do not match!');</script>";
            exit;
        }

        // Check if Staff ID already exists
        $checkStaffIdQuery = "SELECT * FROM admin WHERE staff_id = '$staff_id'";
        $staffIdResult = $conn->query($checkStaffIdQuery);
        
        if ($staffIdResult->num_rows > 0) {
            echo "<script>alert('Error: Staff ID already exists. Please choose a different Staff ID.');</script>";
            exit;
        }

        // Check if Username already exists
        $checkUsernameQuery = "SELECT * FROM admin WHERE admin_username = '$username'";
        $usernameResult = $conn->query($checkUsernameQuery);
        
        if ($usernameResult->num_rows > 0) {
            echo "<script>alert('Error: Username already exists. Please choose a different username.');</script>";
            exit;
        }

        // Hash the password before storing it
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // SQL query to insert data into the 'admin' table with hashed password
        $sql = "INSERT INTO admin (staff_id, admin_fname, admin_lname, admin_username, admin_email, admin_mobile, admin_password) 
                VALUES ('$staff_id', '$first_name', '$last_name', '$username', '$email', '$mobile', '$hashed_password')";

        if ($conn->query($sql) === TRUE) {
            header("Location: ../login-admin/admin.html");
            exit; // Always call exit after redirecting
        } else {
            echo "<script>alert('Error: " . $conn->error . "');</script>";
        }
    } else {
        echo "<script>alert('Required fields are missing.');</script>";
    }

    $conn->close();
}
?>
