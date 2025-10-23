<?php
    session_start();
    if (isset($_POST['change']))
    {

        $host = "localhost";
        $username = "root";
        $password = "";
        $dbname = "car_rental_system";
        $con = new mysqli($host, $username, $password, $dbname);
        if ($con->connect_error)
        {
            die("Connection failed!" . $con->connect_error);
        }
        
        $plateid=$_POST['plateid'];
        $newstatus=$_POST['status'];
        // Check if the new status is "active" and the previous status was "rented"
    if ($newstatus === "active") {
        $deleteQuery = "DELETE FROM reservation WHERE plate_id = '$plateid'";
        $deleteResult = mysqli_query($con, $deleteQuery);
        if ($deleteResult) {
            echo "<p style='color: white;'>Reservations for plate ID '$plateid' have been deleted successfully.<br></p>";
        } else {
            echo "<p style='color: white;'>Failed to delete reservations.<br></p>";
        }
    }

    $query = "UPDATE Car SET car_status = '$newstatus' WHERE plate_id = '$plateid'";
    $res = mysqli_query($con, $query);
    if ($res) {
        header('Location: choose.html');
        exit;
    } else {
        echo "<p style='color: white;'>Plate ID is incorrect!<br></p>";
        $linkText = 'Go back';
        $linkUrl = 'status.html';
        echo '<a href="' . $linkUrl . '">' . $linkText . '</a>';
    }
} else if (isset($_POST['register'])) {
    header('location: car.html');
}
?>