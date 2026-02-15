<?php
if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $conn = new mysqli('localhost', 'root', '', 'eventcrafter');

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "SELECT event_id, event_type FROM event WHERE event_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr><td>" . $row["event_id"]. "</td><td>" . $row["event_type"]. "</td></tr>";
        }
    } else {
        echo "<tr><td colspan='2'>No events found</td></tr>";
    }

    $stmt->close();
    $conn->close();
}
?>