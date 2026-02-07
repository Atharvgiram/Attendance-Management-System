<?php
include 'con.php';
$date = $_POST['attendance_date'];
$class = $_POST['attendance_class'];

if (empty($class) || empty($date)) {
    die("Class or Date is missing.");
}
$query_check = "SELECT * FROM attendance WHERE date='$date' AND class='$class'";
$result_check = mysqli_query($conn, $query_check);
if (mysqli_num_rows($result_check) > 0) {
    die("Attendance for the selected date and class has already been recorded.");
}
$query = "SELECT * FROM student WHERE course='$class'";
$result = mysqli_query($conn, $query);
if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mark Attendance</title>
    <link rel="stylesheet" href="takeattendance.css">
</head>
<body>
    <div class="container">
        <h1 class="text-2xl font-bold">Mark Attendance for <?php echo htmlspecialchars($date); ?></h1>

        <form action="submit_attendance.php" method="POST">
            <input type="hidden" name="attendance_date" value="<?php echo htmlspecialchars($date); ?>">
            <input type="hidden" name="attendance_class" value="<?php echo htmlspecialchars($class); ?>">

            <table>
                <thead>
                    <tr>
                        <th>Sr. No.</th>
                        <th>Student Name</th>
                        <th>Roll No.</th>
                        <th>Subject&Class</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['Sr_No']); ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['student_id']); ?></td>
                            <td><?php echo htmlspecialchars($row['course']); ?></td>
                            <td>
                                <input type="radio" name="status_<?php echo $row['student_id']; ?>" value="Present" required>Present
                                <input type="radio" name="status_<?php echo $row['student_id']; ?>" value="Absent">Absent
                            </td>
                        </tr>
                    <?php
                        }
                    } else {
                        echo "<tr><td colspan='5'>No records found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
            <button type="submit" class="submit-btn">Submit Attendance</button>
        </form>
    </div>
</body>
</html>
