<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="leve.css">
    <title>Document</title>
    
</head>
<body>
    <div class="sidebar">
        <a href="home.php">Leave Appliction</a>
        <hr>
        <a href="leave.php">Requests</a>
        <hr>
        <a href="result.php">Result</a>
        <hr>
        <a href="sign_in.html">Log Out</a>
        <hr>
    </div>
    <div class="container2">
        <h2>Leave Request Form</h2>
        <form action="result.php" method="post">
            <label for="employee_name">Employee Name:</label>
            <input type="text" name="employee_name" required>
            <label for="start_date">Start Date:</label>
            <input type="date" name="start_date" required>
            <label for="end_date">End Date:</label>
            <input type="date" name="end_date" required>
            <label for="reason">Reason:</label>
            <textarea name="reason" rows="4" required></textarea><br>
            <button type="submit" name="submit">Submit Request</button>
        </form>
    </div>
</body>
</html>

