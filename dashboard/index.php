

<?php

require_once '../config.php';

// Fetch the total number of users
$userCountQuery = "SELECT COUNT(*) AS total_users FROM user";
$userCountResult = $conn->query($userCountQuery);
$userCount = $userCountResult->fetch_assoc()['total_users'];

// Fetch the total number of bookings
$bookingCountQuery = "SELECT COUNT(*) AS total_bookings FROM booking";
$bookingCountResult = $conn->query($bookingCountQuery);
$bookingCount = $bookingCountResult->fetch_assoc()['total_bookings'];

// Fetch data for recent bookings
$sql = "SELECT name, eventtype, eventdate, eventstartingtime FROM booking ORDER BY booking_id DESC LIMIT 5";

$result = $conn->query($sql);

// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <div class="container">
        <div class="navigation">
            <ul>
            <li>
                    <a href="#">
                        <span class="icon"><ion-icon name="logo-amplify"></ion-icon></span>
                        <span class="title">Event Crafter</span>

                    </a>
                </li>
                <li>
                    <a href="../dashboard/index.php">
                        <span class="icon"><ion-icon name="home-outline"></ion-icon></span>
                        <span class="title">Dashboard</span>

                    </a>
                </li>
                <li>
                    <a href="../events/event.php">
                        <span class="icon"><ion-icon name="bookmark-outline"></ion-icon></span>
                        <span class="title">Events</span>

                    </a>
                </li>
                <li>
                    <a href="../reservations/reservations.php">
                        <span class="icon"><ion-icon name="book-outline"></ion-icon></span>
                        <span class="title">Reservations</span>

                    </a>
                </li>
                <li>
                        <a href="../view-users-adminpanel/view-user.php">
                        <span class="icon"><ion-icon name="people-outline"></ion-icon></span>
                        <span class="title">Users</span>

                    </a>
                </li>
                <li>
                    <a href="../inbox/inbox.php">
                        <span class="icon"><ion-icon name="chatbubbles-outline"></ion-icon></span>
                        <span class="title">Inquiries</span>

                    </a>
                </li>
                <li>
                <a href="../logout.php">
                        <span class="icon"><ion-icon name="log-out-outline"></ion-icon></span>
                        <span class="title">Sign Out</span>

                    </a>
                </li>
            </ul>
        </div>
        <!--main-->
        <div class="main">
            <div class="topbar">
                <!--userimage-->
                <div class="user">
                    
                    <a href="../view admin/View_Admin_Profile.php"><img src="icon-5359553_640.webp" alt=""></a>
                </div>
            </div>

            <!--Cards-->
            <div class="cardBox">
                <div class="card">
                    <div>
                        <div class="numbers"><?php echo $userCount; ?></div>
                        <div class="cardName">User Count</div>
                    </div>
                    <div class="iconBx">
                        <ion-icon name="person-outline"></ion-icon>
                    </div>
                </div>
                <div class="card">
                    <div>
                        <div class="numbers"><?php echo $bookingCount; ?></div>
                        <div class="cardName">Reservation Count</div>
                    </div>
                    <div class="iconBx">
                        <ion-icon name="cube-outline"></ion-icon>
                    </div>
                </div>
            </div>

            <!--recent bookings-->
            <div class="bookings">
                <div class="recentBookings">
                    <div class="cardHeader">
                        <h2>Recent Bookings</h2>
                        <a href="../reservations/reservations.php" class="btn">View All</a>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <td>Name</td>
                                <td>Type</td>
                                <td>Date</td>
                                <td>Time</td>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($result->num_rows > 0) {
                                // Output data of each row
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>
                                            <td>" . $row["name"] . "</td>
                                            <td>" . $row["eventtype"] . "</td>
                                            <td>" . $row["eventdate"] . "</td>
                                            <td>" . $row["eventstartingtime"] . "</td>
                                          </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='4'>No Reservations found</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div> 
        </div>
    </div>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script>
        //add hovered class in selected list item
        let list = document.querySelectorAll('.navigation li');
        function activeLink(){
            list.forEach((item) =>
            item.classList.remove('hovered'));
            this.classList.add('hovered')
        }
        list.forEach((item) =>
        item.addEventListener('mouseover', activeLink));
    </script>
</body>
</html>
