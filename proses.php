<?php
include 'connection.php';

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $request_id = $_POST["request_id"];
    $action = $_POST["action"]; // 'approve' or 'reject'

    // Update the status based on the action
    $sql = "UPDATE leave_requests SET status = '$action' WHERE id = $request_id";

    if ($conn->query($sql) === TRUE) {
        echo "Leave request $action successfully.";
    } else {
        echo "Error updating record: " . $conn->error;
    }
}

$conn->close();
?>
