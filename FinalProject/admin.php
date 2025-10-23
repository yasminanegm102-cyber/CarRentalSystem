<?php
// Retrieve the search parameters from the form
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "car_rental_system";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
if ($_SERVER["REQUEST_METHOD"] == "POST" && (isset($_POST["search"]))) {
$carInfo = $_POST['car_info'];
$customerInfo = $_POST['customer_info'];
$reservationDay = $_POST['reservation_day'];
if ($carInfo != NULL) {
// Construct the SQL query based on the search parameters
$query = "SELECT Car.*, Customer.*, Reservation.*
FROM Car
LEFT JOIN Reservation ON Car.plate_id = Reservation.plate_id
LEFT JOIN Customer ON Reservation.customer_id = Customer.customer_id
WHERE (Car.model LIKE ? OR Car.plate_id = ? OR Car.year = ? OR Car.car_status LIKE ? OR Car.color LIKE ? OR Car.rate_per_day = ?)";

$stmt = $conn->prepare($query);
$stmt->bind_param("ssissd", $carInfo, $carInfo, $carInfo, $carInfo, $carInfo, $carInfo);
    $stmt->execute();

    $result = $stmt->get_result();

if ($result->num_rows > 0) {

// Display the search results
echo "<h2 style='color: white;'>Search Results:</h2>";
echo "<table>
        <tr>
            <th>Car Plate ID</th>
            <th>Model</th>
            <th>Year</th>
            <th>Car Status</th>
            <th>Color</th>
            <th>Office ID</th>
            <th>Rate per Day</th>
            <th>Customer ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Address</th>
            <th>Phone Number</th>
            <th>Reservation ID</th>
            <th>Reservation Date</th>
            <th>Pickup Date</th>
            <th>Return Date</th>
            <th>Payment</th>
            <th>Office ID</th>
        </tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>".$row['plate_id']."</td>";
    echo "<td>".$row['model']."</td>";
    echo "<td>".$row['year']."</td>";
    echo "<td>".$row['car_status']."</td>";
    echo "<td>".$row['color']."</td>";
    echo "<td>".$row['office_id']."</td>";
    echo "<td>".$row['rate_per_day']."</td>";
    echo "<td>".$row['customer_id']."</td>";
    echo "<td>".$row['name']."</td>";
    echo "<td>".$row['email']."</td>";
    echo "<td>".$row['address']."</td>";
    echo "<td>".$row['phone_num']."</td>";
    echo "<td>".$row['res_id']."</td>";
    echo "<td>".$row['res_date']."</td>";
    echo "<td>".$row['pickup_date']."</td>";
    echo "<td>".$row['return_date']."</td>";
    echo "<td>".$row['payment']."</td>";
    echo "<td>".$row['office_id']."</td>";
    echo "</tr>";
}

echo "</table>";
} else {
    echo "<p>No results found.</p>";
}
}


if ($customerInfo != NULL) {
    // Construct the SQL query based on the search parameters
    $query = "SELECT Car.*, Customer.*, Reservation.*
    FROM Customer
    LEFT JOIN Reservation ON Customer.customer_id = Reservation.customer_id
    LEFT JOIN Car ON Reservation.plate_id = Car.plate_id
    WHERE (Customer.customer_id = ? OR Customer.name LIKE ? OR Customer.email LIKE ? OR Customer.address LIKE ? OR Customer.phone_num LIKE ?)";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("isssi", $customerInfo, $customerInfo, $customerInfo, $customerInfo, $customerInfo);
    $stmt->execute();
    
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
    
    // Display the search results
    echo "<h2 style='color: white;'>Search Results:</h2>";
    echo "<table>
            <tr>
                <th>Car Plate ID</th>
                <th>Model</th>
                <th>Year</th>
                <th>Car Status</th>
                <th>Color</th>
                <th>Office ID</th>
                <th>Rate per Day</th>
                <th>Customer ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Address</th>
                <th>Phone Number</th>
                <th>Reservation ID</th>
                <th>Reservation Date</th>
                <th>Pickup Date</th>
                <th>Return Date</th>
                <th>Payment</th>
                <th>Office ID</th>
            </tr>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".$row['plate_id']."</td>";
        echo "<td>".$row['model']."</td>";
        echo "<td>".$row['year']."</td>";
        echo "<td>".$row['car_status']."</td>";
        echo "<td>".$row['color']."</td>";
        echo "<td>".$row['office_id']."</td>";
        echo "<td>".$row['rate_per_day']."</td>";
        echo "<td>".$row['customer_id']."</td>";
        echo "<td>".$row['name']."</td>";
        echo "<td>".$row['email']."</td>";
        echo "<td>".$row['address']."</td>";
        echo "<td>".$row['phone_num']."</td>";
        echo "<td>".$row['res_id']."</td>";
        echo "<td>".$row['res_date']."</td>";
        echo "<td>".$row['pickup_date']."</td>";
        echo "<td>".$row['return_date']."</td>";
        echo "<td>".$row['payment']."</td>";
        echo "<td>".$row['office_id']."</td>";
        echo "</tr>";
    }
    
    echo "</table>";
} else {
    echo "<p>No results found.</p>";
}
    }



    if ($reservationDay != NULL) {
        // Construct the SQL query based on the search parameters
        $query = "SELECT Car.*, Customer.*, Reservation.*
        FROM Reservation
        LEFT JOIN Car ON Reservation.plate_id = Car.plate_id
        LEFT JOIN Customer ON Reservation.customer_id = Customer.customer_id
        WHERE (Reservation.res_date = ? OR Reservation.pickup_date = ? OR Reservation.return_date = ?)";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sss", $reservationDay, $reservationDay, $reservationDay);
        $stmt->execute();
        
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
        // Display the search results
        echo "<h2 style='color: white;'>Search Results:</h2>";
        echo "<table>
                <tr>
                    <th>Car Plate ID</th>
                    <th>Model</th>
                    <th>Year</th>
                    <th>Car Status</th>
                    <th>Color</th>
                    <th>Office ID</th>
                    <th>Rate per Day</th>
                    <th>Customer ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Address</th>
                    <th>Phone Number</th>
                    <th>Reservation ID</th>
                    <th>Reservation Date</th>
                    <th>Pickup Date</th>
                    <th>Return Date</th>
                    <th>Payment</th>
                    <th>Office ID</th>
                </tr>";
        
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".$row['plate_id']."</td>";
            echo "<td>".$row['model']."</td>";
            echo "<td>".$row['year']."</td>";
            echo "<td>".$row['car_status']."</td>";
            echo "<td>".$row['color']."</td>";
            echo "<td>".$row['office_id']."</td>";
            echo "<td>".$row['rate_per_day']."</td>";
            echo "<td>".$row['customer_id']."</td>";
            echo "<td>".$row['name']."</td>";
            echo "<td>".$row['email']."</td>";
            echo "<td>".$row['address']."</td>";
            echo "<td>".$row['phone_num']."</td>";
            echo "<td>".$row['res_id']."</td>";
            echo "<td>".$row['res_date']."</td>";
            echo "<td>".$row['pickup_date']."</td>";
            echo "<td>".$row['return_date']."</td>";
            echo "<td>".$row['payment']."</td>";
            echo "<td>".$row['office_id']."</td>";
            echo "</tr>";
        }
        
        echo "</table>";
    } else {
        echo "<p>No results found.</p>";
    }
        }
    
    

}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" type="text/css" href="style.css">
<script type="text/javascript">
            function validateForm(){
                var car=document.getElementById("car").value;
                var customer=document.getElementById("customer").value;
                var reservation=document.getElementById("reservation").value;
                if((car==null||car=="") && (customer==null||customer=="") && (reservation==null||reservation=="") ){
                    alert("please enter search term!");
                    return false;
                }
                return true;
            }
        </script>

    <title>Car Rental System - Advanced Search</title>
</head>
<body>
    <h1>Advanced Search</h1>
    <style>
        
        h1 {
            color: white;
        }
    </style>
    <form action="admin.php" method="POST" onsubmit="return validateForm()">
        <label>Search by Car Information:</label>
        <style>
        
        label {
            color: white;
        }
    </style>
        <input type="text" name="car_info" id="car">
        <label>Search by Customer Information:</label>
        <input type="text" name="customer_info" id="customer">
        <label>Search by Reservation Day:</label>
        <input type="date" name="reservation_day" id="reservation">
        <input type="submit" name="search" value="Search">
    </form>
</body>
</html>