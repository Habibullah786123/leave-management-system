<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="leve.css">
    <title>Leave Application</title>
</head>
<body>
    <div class="sidebar">
    <a href="home.php">Leave Appliction</a>
        <hr>
        <a href="leave.php">Requests</a>
        <hr>
        <a href="result.php">Result</a>
        <hr>
        <a href="sign_in.html">Log out</a>
        <hr>
    </div>
    <div class="container">
        <?php
        include 'connection.php';
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        if (isset($_POST['submit'])) {
            $employee_name = $_POST["employee_name"];
            $start_date = $_POST["start_date"];
            $end_date = $_POST["end_date"];
            $reason = $_POST["reason"];

            $sql = "INSERT INTO leave_requests (employee_name, start_date, end_date, reason, status)
                    VALUES ('$employee_name', '$start_date', '$end_date', '$reason', 'Pending')";

            if ($conn->query($sql) === TRUE) {
                echo "Leave request submitted successfully.";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        }

        if (isset($_POST['action'])) {
            $request_id = $_POST['request_id'];
            $action = $_POST['action'];

            $sql_update = "UPDATE leave_requests SET status = '$action' WHERE id = $request_id";
            $conn->query($sql_update);
        }

        $sql_pending = "SELECT * FROM leave_requests WHERE status = 'Pending'";
        $result_pending = $conn->query($sql_pending);
if ($result_pending->num_rows > 0) {
            echo "<h2>Leave Requests</h2>";
            echo "<table>";
            echo "<tr><th>ID</th>
                <th>Employee Name</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Days</th>
                <th>Reason</th>
                <th>Status</th>
                <th>Action</th></tr>";

            while ($row = $result_pending->fetch_assoc()) {
                $date = strtotime($row['end_date']) - strtotime($row['start_date']);
                $days = $date / (60 * 60 * 24) + 1;
                echo "<tr>
                    <td>" . $row["id"] . "</td>
                    <td>" . $row["employee_name"] . "</td>
                    <td>" . $row["start_date"] . "</td>
                    <td>" . $row["end_date"] . "</td>
                    <td>" . $days . " days </td>
                    <td>" . $row["reason"] . "</td>
                    <td>" . $row["status"] . "</td>
                    <td>
                        <form action='' method='post'>
                            <input type='hidden' name='request_id' value='" . $row['id'] . "'>
                            <button type='submit' name='action' value='Approved'>Approve</button>
                            <button type='submit' name='action' value='Rejected'>Reject</button>
                        </form>
                    </td>
                </tr>";
            }

            echo "</table>";
        } else {
            echo "No leave requests found.";
        }

        $sql_accepted = "SELECT * FROM leave_requests WHERE status = 'Approved'";
        $result_accepted = $conn->query($sql_accepted);

        if ($result_accepted->num_rows > 0) {
            echo "<h2>Accepted Requests</h2>";
            echo "<table>";
            
            while ($row = $result_accepted->fetch_assoc()) {
                echo "<tr>
            <td>" . $row["id"] . "</td>
            <td>" . $row["employee_name"] . "</td>
            <td>" . $row["start_date"] . "</td>
            <td>" . $row["end_date"] . "</td>
            <td>" . $days ." days </td>
            <td>" . $row["reason"] . "</td>
            <td>" . $row["status"] . "</td></tr>";
            }
            echo "</table>";
            
        }

        $sql_rejected = "SELECT * FROM leave_requests WHERE status = 'Rejected'";
        $result_rejected = $conn->query($sql_rejected);

        if ($result_rejected->num_rows > 0) {
            echo "<h2>Rejected Requests</h2>";
            echo "<table>";
            while ($row = $result_rejected->fetch_assoc()) {
                echo "<tr>
            <td>" . $row["id"] . "</td>
            <td>" . $row["employee_name"] . "</td>
            <td>" . $row["start_date"] . "</td>
            <td>" . $row["end_date"] . "</td>
            <td>" . $days ." days </td>
            <td>" . $row["reason"] . "</td>
            <td>" . $row["status"] . "</td></tr>";
            }
            echo "</table>";
        }

        $conn->close();
        ?>
    </div>
</body>
</html>
