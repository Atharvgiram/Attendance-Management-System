<?php
// Include the database connection file to establish a connection to the database
include 'con.php';

// Query to get the total number of classes held by counting unique dates in the attendance table
$query_total_classes = "SELECT COUNT(DISTINCT date) AS total_classes FROM attendance";

// Execute the query to fetch the total number of classes held
$result_total_classes = mysqli_query($conn, $query_total_classes);

// Fetch the result as an associative array and retrieve the total number of classes
$row_total_classes = mysqli_fetch_assoc($result_total_classes);
$total_classes = $row_total_classes['total_classes'];

// If no classes are found, terminate the script with an error message
if ($total_classes == 0) {
    die("No Records Found On This Dates.");
}

// SQL query to calculate attendance percentage for students and identify defaulters
$query_defaulters = "
    SELECT 
        s.student_id,                              -- Student ID from the student table
        s.name,                                    -- Name of the student
        s.course,                                  -- Course/Class of the student
        COUNT(CASE WHEN a.status = 'Present' THEN 1 END) AS days_present, -- Total days marked as 'Present'
        ($total_classes - COUNT(CASE WHEN a.status = 'Present' THEN 1 END)) AS days_absent, -- Total days absent
        (COUNT(CASE WHEN a.status = 'Present' THEN 1 END) / $total_classes) * 100 AS attendance_percentage -- Attendance percentage
    FROM 
        student s                                  -- Alias for student table
    LEFT JOIN 
        attendance a ON s.student_id = a.student_id -- Left join with attendance table on student_id
    GROUP BY 
        s.student_id, s.name, s.course             -- Group results by student details
    HAVING 
        (COUNT(CASE WHEN a.status = 'Present' THEN 1 END) / $total_classes) * 100 < 75 -- Filter students with attendance < 75%
    ORDER BY 
        attendance_percentage ASC;                 -- Sort defaulters by attendance percentage in ascending order
";

// Execute the query to get the defaulters' data
$result_defaulters = mysqli_query($conn, $query_defaulters);

// If the query fails, terminate the script and output the error
if (!$result_defaulters) {
    die("Query Failed: " . mysqli_error($conn));
}

?>

<html lang="en">
<head>
    <!-- Meta tags for character encoding and responsive layout -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Title of the webpage -->
    <title>Defaulter List</title>
    <!-- Link to external stylesheet -->
    <link rel="stylesheet" href="def.css">
</head>
<body>
    <div class="container">
        <!-- Page title -->
        <h1>Defaulter List (Attendance < 75%)</h1>
        <!-- Start of the table to display defaulter data -->
        <table border="1">
            <thead>
                <!-- Define table column headers -->
                <tr>
                    <th>Sr. No.</th>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>Course/Class</th>
                    <th>Days Present</th>
                    <th>Days Absent</th>
                    <th>Attendance Percentage</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Check if there are any defaulters in the result
                if (mysqli_num_rows($result_defaulters) > 0) {
                    $sr_no = 1; // Initialize serial number for rows
                    // Loop through each defaulter record and display in the table
                    while ($row = mysqli_fetch_assoc($result_defaulters)) {
                        echo "<tr>"; // Start a new table row
                        echo "<td>" . $sr_no++ . "</td>"; // Display the serial number
                        echo "<td>" . htmlspecialchars($row['student_id']) . "</td>"; // Display student ID
                        echo "<td>" . htmlspecialchars($row['name']) . "</td>"; // Display student name
                        echo "<td>" . htmlspecialchars($row['course']) . "</td>"; // Display course/class
                        echo "<td>" . $row['days_present'] . "</td>"; // Display days present
                        echo "<td>" . $row['days_absent'] . "</td>"; // Display days absent
                        echo "<td>" . number_format($row['attendance_percentage'], 2) . "%</td>"; // Display formatted attendance percentage
                        echo "</tr>"; // End of table row
                    }
                } else {
                    // If no defaulters are found, display a message across the table
                    echo "<tr><td colspan='7'>No defaulters found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
  