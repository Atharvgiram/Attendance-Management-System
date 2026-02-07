<?php
// Include the database connection file
include 'con.php'; // Make sure $conn is your mysqli connection object

if (isset($_POST['submit'])) {
    $id       = htmlspecialchars($_POST['id']);
    $name     = htmlspecialchars($_POST['name']);
    $email    = htmlspecialchars($_POST['email']);
    $class    = htmlspecialchars($_POST['class']);
    $contactno = htmlspecialchars($_POST['no']);

    // Validate contact number (10 digits)
    $contactno = preg_replace('/[^0-9]/', '', $contactno);
    if (strlen($contactno) != 10) {
        echo "<script>
                alert('Invalid mobile number. Please enter a 10-digit number.');
                window.location.href='mainpage.html';
              </script>";
        exit;
    }

    // Check duplicate Student ID
    $dup_stmt = $conn->prepare("SELECT student_id FROM student WHERE student_id = ?");
    if (!$dup_stmt) {
        die("Prepare failed: " . $conn->error);
    }
    $dup_stmt->bind_param("i", $id);
    $dup_stmt->execute();
    $dup_stmt->bind_result($existing_id);
    $dup_stmt->fetch();
    $dup_stmt->close();

    if ($existing_id) {
        echo "<script>
                alert('This Student_ID is already allotted to a student.');
                window.location.href='mainpage.html';
              </script>";
    } else {
        // ✅ Fixed: 5 placeholders for 5 columns
        $stmt = $conn->prepare("INSERT INTO student (student_id, name, email, course, Mobile_No) VALUES (?, ?, ?, ?, ?)");
        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        }

        // ✅ Fixed: bind 5 params (id=integer, others=str)
        if (!$stmt->bind_param("issss", $id, $name, $email, $class, $contactno)) {
            die("Bind failed: " . $stmt->error);
        }

        if ($stmt->execute()) {
            echo "<script>
                    alert('✅ Student added successfully.');
                    window.location.href='mainpage.html';
                  </script>";
        } else {
            echo "<script>
                    alert('❌ Error adding student: " . $stmt->error . "');
                    window.location.href='mainpage.html';
                  </script>";
        }
        $stmt->close();
    }
    $conn->close();
}
?>
