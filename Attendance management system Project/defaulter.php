<?php
include 'con.php';

// Get the total number of classes held
$query_total_classes = "SELECT COUNT(DISTINCT date) AS total_classes FROM attendance";
$result_total_classes = mysqli_query($conn, $query_total_classes);
$row_total_classes = mysqli_fetch_assoc($result_total_classes);
$total_classes = $row_total_classes['total_classes'];

if ($total_classes == 0) {
    die("No Records Found On This Dates.");
}

// Query to fetch defaulter data
$query_defaulters = "
    SELECT 
        s.student_id, 
        s.name, 
        s.course, 
        COUNT(CASE WHEN a.status = 'Present' THEN 1 END) AS days_present,
        ($total_classes - COUNT(CASE WHEN a.status = 'Present' THEN 1 END)) AS days_absent,
        (COUNT(CASE WHEN a.status = 'Present' THEN 1 END) / $total_classes) * 100 AS attendance_percentage
    FROM 
        student s
    LEFT JOIN 
        attendance a 
    ON 
        s.student_id = a.student_id
    GROUP BY 
        s.student_id, s.name, s.course
    HAVING 
        (COUNT(CASE WHEN a.status = 'Present' THEN 1 END) / $total_classes) * 100 < 75
    ORDER BY 
        attendance_percentage ASC;
";

$result_defaulters = mysqli_query($conn, $query_defaulters);

if (!$result_defaulters) {
    die("Query Failed: " . mysqli_error($conn));
}

// Set headers for Excel file
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Defaulter_List.xls");
header("Pragma: no-cache");
header("Expires: 0");

echo "Sr. No.\tStudent ID\tName\tCourse/Class\tDays Present\tDays Absent\tAttendance Percentage\n";

if (mysqli_num_rows($result_defaulters) > 0) {
    $sr_no = 1;
    while ($row = mysqli_fetch_assoc($result_defaulters)) {
        echo $sr_no++ . "\t" 
            . htmlspecialchars($row['student_id']) . "\t" 
            . htmlspecialchars($row['name']) . "\t" 
            . htmlspecialchars($row['course']) . "\t" 
            . $row['days_present'] . "\t" 
            . $row['days_absent'] . "\t" 
            . number_format($row['attendance_percentage'], 2) . "%\n";
    }
} else {
    echo "No defaulters found.\n";
}

mysqli_close($conn);

?>
