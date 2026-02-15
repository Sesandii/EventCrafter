<?php
if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $conn = new mysqli('localhost', 'root', '', 'eventcrafter');

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "SELECT user_id, user_fname, user_lname, user_mobile, user_email FROM user WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>" . $row["user_id"] . "</td>
                    <td>" . $row["user_fname"] . "</td>
                    <td>" . $row["user_lname"] . "</td>
                    <td>" . $row["user_mobile"] . "</td>
                    <td>" . $row["user_email"] . "</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='5'>No users found</td></tr>";
    }

    $stmt->close();
    $conn->close();
}
?>