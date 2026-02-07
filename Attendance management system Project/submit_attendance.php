<?php
include 'con.php';
$date = $_POST['attendance_date']; 
$class = $_POST['attendance_class'];
$student_status = $_POST; 
foreach ($student_status as $key => $value) {
    if (strpos($key, 'status_') === 0) {
        $student_id = str_replace('status_', '', $key);
        $status = $value;
        $query = "INSERT INTO attendance (student_id, class, date, status) 
                  VALUES ('$student_id', '$class', '$date', '$status')";
        mysqli_query($conn, $query);
    }
}
echo "
<script>
    alert('Attendance Marked Sucessfuly');
    window.location.href='mainpage.html';
</script>";
?>
