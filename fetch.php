        <?php
        include 'connection.php';
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $name =$_POST["name"];
            $input = mysqli_real_escape_string($conn, $input);
            $sql = "SELECT * FROM leave_requests WHERE employee_name = '$input'";
            $result = $conn->query($sql);
        
            if ($result->num_rows > 0) {
            echo "<table>";
            echo "<tr><th>ID</th>
                <th>Employee Name</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Days</th>
                <th>Reason</th>
                <th>Status</th>";

                while ($row = $result->fetch_assoc()) {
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
                </tr>";
            }echo "</table>";
    }  else {
            echo "his data is not present.";   }
    }
        ?>
