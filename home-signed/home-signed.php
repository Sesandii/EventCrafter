<?php
session_start(); // Start the session

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    // If not logged in, redirect to the login page
    header("Location: ../login/log.html");
    exit();
}
?>
<html>
<head>
    <title>EventCrafter</title>
    <link rel="stylesheet" href="home-signed.css">
    <script>
        function logout() {
            // Redirect to a proper logout script to handle session destruction
            window.location.href = '../logout.php';
        }
    </script>
</head>
<body>
    <header class="header">
        <a href="#" class="logo">EventCrafter</a>

        <nav class="navbar">
            <a href="#">Home</a>
            <a href="../Gallery/Gallery.html">Gallery</a>
            <a href="../Services/Services.html">Services</a>
            <a href="../About/aboutus.html">About</a>
            <a href="../contactus/contactus.html">Contact</a>
            <a href="../Reviews/Reviews.html">Review</a>
            <a href="../Help/help.html">Help</a>
        </nav>

        <nav class="navbutton">
            <button class="btn" id="register" onclick="logout()">Log Out</button>
        </nav>
        <div class="user">
            <a href="../view user/View_User_Profile.php"><img src="icon-5359553_640.webp" alt=""></a>
        </div>
    </header>
    <div class="overlay">
        <h1>Welcome to EventCrafter</h1>
        <p>Your Premier Destination for Unforgettable Events</p>
        <a href="../booking/booking.html" class="book-now-btn">Book Now</a>
    </div>
</body>
</html>
