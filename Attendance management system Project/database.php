
<?php
include 'con.php';
if (isset($_POST['submit'])) {
    $username = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $password = htmlspecialchars($_POST['pass']);
    
    $dup_email = mysqli_query($conn, "SELECT * FROM `register` WHERE Email = '$email'");
    if (mysqli_num_rows($dup_email)) {
        echo "
        <script>
            alert('THIS EMAIL IS ALREADY REGISTERED. YOU CAN DIRECTLY LOGIN.');
            window.location.href='login.php';
        </script>";
    } else {
        if (mysqli_query($conn, "INSERT INTO Register (name, email, password) VALUES ('$username', '$email', '$password')")) {
            echo "
            <script>
                alert('Registration successful');
                window.location.href='login.php';
            </script>";
        } else {
            echo "
            <script>
                alert('THIS EMAIL IS ALREADY REGISTERED. YOU CAN DIRECTLY LOGIN.');
                window.location.href='login.php';
            </script>";
        }
    }
}
?>

