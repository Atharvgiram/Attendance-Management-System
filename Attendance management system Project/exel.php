<?php
include 'con.php'; // Include the database connection file

// Check if the database connection is successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error); // Display an error message and terminate if the connection fails
}

// Set headers to prepare the output as an Excel file
header("Content-Type: application/vnd.ms-excel"); // Specify that the content is an Excel file
header("Content-Disposition: attachment; filename=students_data.xls"); // Set the filename for the downloaded Excel file
header("Pragma: no-cache"); // Prevent caching of the content
header("Expires: 0"); // Ensure the content is treated as fresh and not stored

// Define the SQL query to fetch all records from the "student" table
$sql = "SELECT * FROM student"; // Replace 'student' with the actual name of your table
$result = $conn->query($sql); // Execute the query and store the result

// Check if the query was successful and contains data
if ($result && $result->num_rows > 0) {
    // Output the column headers (field names) of the table
    $fields = $result->fetch_fields(); // Retrieve the field information
    foreach ($fields as $field) {
        echo $field->name . "\t"; // Output each field name followed by a tab space
    }
    echo "\n"; // End the header row with a newline

    // Output the data for each row in the table
    while ($row = $result->fetch_assoc()) { // Fetch each row as an associative array
        foreach ($row as $key => $value) {
            // Escape any special characters to ensure Excel compatibility
            echo '"' . str_replace('"', '""', $value) . '"' . "\t"; // Output the cell value wrapped in quotes and separated by tabs
        }
        echo "\n"; // End each row with a newline
    }
} else {
    // Display a message if the table is empty or the query failed
    echo "No data found or query failed: " . $conn->error;
}

// Close the database connection after completing the operation
$conn->close();
?>
