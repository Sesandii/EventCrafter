<?php
if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $conn = new mysqli('localhost', 'root', '', 'eventcrafter');

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "SELECT booking_id,name,eventtype,eventdate,eventstartingtime,eventendingtime,eventvenue,additional_info FROM booking WHERE booking_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>" . $row["booking_id"]. "</td>
                    <td>" . $row["name"]. "</td>
                    <td>" . $row["eventtype"]. "</td>
                    <td>" . $row["eventdate"]. "</td>
                    <td>" . $row["eventstartingtime"]. "</td>
                    <td>" . $row["eventendingtime"]. "</td>
                    <td>" . $row["eventvenue"]. "</td>
                    <td>" . $row["additional_info"]. "</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='8'>No events found</td></tr>";
    }

    $stmt->close();
    $conn->close();
}
?>