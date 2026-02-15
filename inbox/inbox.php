<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Inquiries</title>
<link rel="stylesheet" href="inbox.css">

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
            <h1>Inquiries List</h1>
            
</section>
<section class="table-body">
<table>
    <thead>
        <tr>
            <th>Message_id</th>
            <th>User Name</th>
            <th>User Email</th>
            <th>User Mobile</th>
            <th>Message</th>
        </tr>
    </thead>
    <tbody id="eventsTableBody">
        <?php
        require_once '../config.php';

        // Fetch data from database
        $sql = "SELECT id,name, email, mobile, message FROM contact";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            // Output data of each row
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>" . $row["id"] . "</td>
                        <td>" . $row["name"] . "</td>
                        <td>" . $row["email"] . "</td>
                        <td>" . $row["mobile"] . "</td>
                        <td>" . $row["message"] . "</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No records found</td></tr>";
        }
        $conn->close();
        ?>
    </tbody>
</table>
</section>

</main>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>