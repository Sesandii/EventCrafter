<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Event Table</title>
<link rel="stylesheet" href="reservations.css">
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
<main class="table">
<section class="table-header">
            <h1>Reservations List</h1>
            
</section>
<section class="table-body">
<table>
<thead>
    <tr>
        <th>Booking ID</th>
        <th>Customer Name</th>
        <th>Phone Number</th> <!-- Added a column for Phone Number -->
        <th>Event Type</th>
        <th>Event Date</th>
        <th>Event Starting Time</th>
        <th>Event Ending Time</th>
        <th>Event Venue</th>
        <th>Additional Info</th>
    </tr>
</thead>
<tbody id="eventsTableBody">
    <?php
    require_once '../config.php';

    // Fetch data from database
    $sql = "SELECT booking_id, name, mobile, eventtype, eventdate, eventstartingtime, eventendingtime, eventvenue, additional_info FROM booking";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Output data of each row
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>" . $row["booking_id"]. "</td>
                    <td>" . $row["name"]. "</td>
                    <td>" . $row["mobile"]. "</td> <!-- Displaying the phone number -->
                    <td>" . $row["eventtype"]. "</td>
                    <td>" . $row["eventdate"]. "</td>
                    <td>" . $row["eventstartingtime"]. "</td>
                    <td>" . $row["eventendingtime"]. "</td>
                    <td>" . $row["eventvenue"]. "</td>
                    <td>" . $row["additional_info"]. "</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='9'>No Reservations found</td></tr>";
    }
    $conn->close();
    ?>
</tbody>

</table>
</section>





<div class="input-box">
    <div class="input-field">
        <input type="text" id="searchId" placeholder="Enter Reservation ID">
        <button class="updateBtn" onclick="searchById()">Search</button>
        <button class="resetBtn" onclick="resetTable()">Reset</button>
    </div>
    <div class="input-field">
        <input type="text" id="deleteId" placeholder="Enter Reservation ID">
        <button class="removeBtn" onclick="deleteById()">Delete</button>
    </div>
    <div id="result"></div>
</div>
</main>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script src="reservations.js"></script>
</body>
</html>