<?php
include 'con.php';
if (isset($_POST['submit'])) {
    $em = $_POST['em'];
    $pas = $_POST['pas'];
    $result = mysqli_query($conn, "SELECT * FROM `register` WHERE Email = '$em' AND Password = '$pas'");
    if (mysqli_num_rows($result)) {
        echo "
        <script>
            alert('LOGIN SUCCESSFULLY. CLICK OK');
            window.location.href = 'mainpage.html';
        </script>";
    } else {
        echo "
        <script>
            alert('INVALID EMAIL OR PASSWORD');
            window.location.href = 'login.php';
        </script>";
    }
}
?>
