<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Event Table</title>
<link rel="stylesheet" href="events.css">
</head>
<body>
<div class="container">
    <div class="navigation">
        <ul>
            <li><a href="#"><span class="icon"><ion-icon name="logo-amplify"></ion-icon></span><span class="title">Event Crafter</span></a></li>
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
            <h1>Events List</h1>
        </section>
        <section class="table-body">
            <table>
                <thead>
                    <tr>
                        <th>event_id</th>
                        <th>event_type</th>
                    </tr>
                </thead>
                <tbody id="eventsTableBody">
                    <?php
                    require_once '../config.php';

                    // Fetch data from database
                    $sql = "SELECT event_id, event_type FROM event";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        // Output data of each row
                        while($row = $result->fetch_assoc()) {
                            echo "<tr><td>" . $row["event_id"]. "</td><td>" . $row["event_type"]. "</td></tr>";
                        }
                    } else {
                        echo "<tr><td colspan='2'>No events found</td></tr>";
                    }
                    $conn->close();
                    ?>
                </tbody>
            </table>
        </section>

        <div class="input-box">
            <div class="input-field">
                <input type="text" id="searchId" placeholder="Enter event ID">
                <button class="updateBtn" onclick="searchById()">Search</button>
                <button class="resetBtn" onclick="resetTable()">Reset</button>
            </div>
            <div class="input-field">
                <input type="text" id="deleteId" placeholder="Enter event ID">
                <!-- Added confirm dialog before deleting -->
                <button class="removeBtn" onclick="if(confirm('Are you sure you want to delete the event?')) deleteById();">Delete</button>
            </div>
            <div id="result"></div>
        </div>
    </main>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script src="event.js"></script>
</body>
</html>
