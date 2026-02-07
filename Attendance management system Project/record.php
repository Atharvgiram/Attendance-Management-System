<?php
include 'con.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $class = $_POST['attendance_class'];
    $date = $_POST['attendance_date'];

    if (empty($class) || empty($date)) {
        die("Please fill in all required fields.");
    }

    $stmt = $conn->prepare("SELECT student_id, class, date, status FROM attendance WHERE class = ? AND date = ?");
    if (!$stmt) {
        die("SQL prepare error: " . $conn->error);
    }

    $stmt->bind_param("ss", $class, $date);

    if (!$stmt->execute()) {
        die("SQL execution error: " . $stmt->error);
    }

    $stmt->bind_result($result_id, $result_class, $result_date, $result_status);

     echo "  <style>
    table {
        border-collapse: collapse;
        width: 100%;
        margin: 20px 0;
        font-size: 16px;
        font-family: Arial, sans-serif;
        text-align: left;
    }
    th, td {
        padding: 12px;
        border: 1px solid #ddd;
    }
    th {
        background-color: #4CAF50;  /* Dark green for table headers */
        color: white;
    }
    tr:nth-child(even) {
        background-color: #f2f2f2;  /* Light grey for even rows */
    }
    tr:nth-child(odd) {
        background-color: #e6f7ff;  /* Light blue for odd rows */
    }
    tr:hover {
        background-color: #d4edda;  /* Light green for hovered rows */
    }
    td {
        color: #333;  /* Dark grey for table text */
    }
</style>";


    echo "<table><tr><th>Student ID</th><th>Class</th><th>Date</th><th>Status</th></tr>";
    $found = false;
    while ($stmt->fetch()) {
        $found = true;
        echo "<tr>";
        echo "<td>" . htmlspecialchars($result_id) . "</td>";
        echo "<td>" . htmlspecialchars($result_class) . "</td>";
        echo "<td>" . htmlspecialchars($result_date) . "</td>";
        echo "<td>" . htmlspecialchars($result_status) . "</td>";
        echo "</tr>";
    }
    echo "</table>";

    if (!$found) {
        echo "No records found for the provided class and date.";
    }

    $stmt->close();
}

$conn->close();
?>