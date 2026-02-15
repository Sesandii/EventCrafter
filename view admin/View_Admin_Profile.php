<?php
session_start(); // Start the session

require_once '../config.php';
// Check if user ID is set in session
if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];

    // Prepare the query to fetch the admin details
    $stmt = $conn->prepare("SELECT admin_id, admin_fname, admin_lname, admin_mobile, admin_email FROM admin WHERE admin_id = ?");
    
    if ($stmt === false) {
        die("Error preparing statement: " . htmlspecialchars($conn->error));
    }

    $stmt->bind_param("i", $userId); // assuming admin_id is an integer
    $stmt->execute();
    $result = $stmt->get_result();
    
    // Fetch the user details
    $user = $result->fetch_assoc();

    // Check if user is found
    if (!$user) {
        echo "User not found with ID: " . htmlspecialchars($userId);
        exit();
    }
} else {
    echo "No user is logged in.";
    exit();
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View User Profile</title>
    <link rel="stylesheet" href="View_Admin_Profile.css">
</head>
<body>
<div class="wrapper">
    <form id="profileForm" action="Update_Admin_Profile.php" method="POST" onsubmit="return validateForm();">
        <h1>Admin Profile</h1>
        <div class="input-box">
            <label for="userId">Admin ID:</label>
            <input type="text" id="userId" name="admin_id" value="<?php echo htmlspecialchars($user['admin_id']); ?>" readonly>
        </div>
        <div class="input-box">
            <label for="firstName">First Name:</label>
            <input type="text" id="admin_fname" name="admin_fname" value="<?php echo htmlspecialchars($user['admin_fname']); ?>" readonly>
        </div>
        <div class="input-box">
            <label for="lastName">Last Name:</label>
            <input type="text" id="admin_lname" name="admin_lname" value="<?php echo htmlspecialchars($user['admin_lname']); ?>" readonly>
        </div>
        <div class="input-box">
            <label for="contactNumber">Contact Number:</label>
            <input type="text" id="admin_mobile" name="admin_mobile" value="<?php echo htmlspecialchars($user['admin_mobile']); ?>" readonly>
        </div>
        <div class="input-box">
            <label for="email">Email Address:</label>
            <input type="email" id="admin_email" name="admin_email" value="<?php echo htmlspecialchars($user['admin_email']); ?>" readonly>
        </div>
        <button type="button" id="editProfileBtn" onclick="enableEditing()">Edit Profile</button>
        <button type="submit" id="saveProfileBtn" style="display: none;">Save Changes</button>
        <button type="button" id="back" onclick="redirectDashboard()">Back</button>
    </form>
</div>

<script src="interaction.js"></script>
<script src="validation.js"></script>
</body>
</html>
