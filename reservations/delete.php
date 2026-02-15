<?php
if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $conn = new mysqli('localhost', 'root', '', 'eventcrafter');

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Prepare and execute delete statement
    $sql = "DELETE FROM booking WHERE booking_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    // Provide feedback based on the result of the delete query
    if ($stmt->affected_rows > 0) {
        echo "Reservation with ID $id has been deleted.";
    } else {
        // If no rows were affected, it means the ID was not found
        echo "Reservation not found. However, action is marked as completed.";
    }

    // Close the statement and the connection
    $stmt->close();
    $conn->close();
} else {
    echo "ID not provided.";
}
?>
