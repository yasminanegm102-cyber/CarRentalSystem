<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" type="text/css" href="style.css">
    <title>Search Results - Car Rental System</title>
</head>
<body>


<?php
// Retrieve the search parameters from the URL


$servername = "localhost";
$username = "root";
$password = "";
$dbname = "car_rental_system";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ((isset($_GET["search"]))) {
    $carInfo = $_GET['car_info'] ?? null;
    $customerInfo = $_GET['customer_info'] ?? null;
    $reservationDay = $_GET['reservation_day'] ?? null;
    if ($carInfo != NULL) {
    // Construct the SQL query based on the search parameters
    $query = "SELECT Car.plate_id,Car.model,Car.year,Car.car_status,Car.color,Car.office_id,Car.rate_per_day,
                    Customer.customer_id,Customer.name,Customer.email,Customer.address,Customer.phone_num, Customer.password,
                    Reservation.res_id , Reservation.res_date, Reservation.pickup_date, Reservation.return_date,Reservation.payment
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
    echo "<h2 style='color: white;'>Search Results</h2>";
    echo " <table>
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
                <th>Password</th>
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
        echo "<td>".$row['password']."</td>";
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
        echo "<p style='color: white;'>No results Found</p>";
    }
    }
    
    
    if ($customerInfo != NULL) {
        // Construct the SQL query based on the search parameters
        $query = "SELECT Customer.customer_id, Customer.name, Customer.email,Customer.address, Customer.phone_num,Customer.password,
                        Car.plate_id,Car.model,Car.year,Car.car_status,Car.color,Car.office_id,Car.rate_per_day,
                        Reservation.res_id,Reservation.res_date,Reservation.pickup_date,Reservation.return_date,Reservation.payment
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
        echo "<h2 style='color: white;'>Search Results</h2>";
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
                    <th>Password</th>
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
            echo "<td>".$row['password']."</td>";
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
        echo "<p style='color: white;'>No results Found</p>";    }
        }
    
    
    
        if ($reservationDay != NULL) {
            // Construct the SQL query based on the search parameters
            $query = "SELECT Reservation.res_id,Reservation.res_date,Reservation.pickup_date,Reservation.return_date,Reservation.payment,
                            Car.plate_id,Car.model,Car.year,Car.car_status,Car.color,Car.office_id,Car.rate_per_day,
                            Customer.customer_id, Customer.name, Customer.email,Customer.address, Customer.phone_num,Customer.password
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
            echo "<h2 style='color: white;'>Search Results</h2>";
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
                        <th>Password</th>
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
                echo "<td>".$row['password']."</td>";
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
            echo "<p style='color: white;'>No results Found</p>";    
        }
            }
        
        
    
    }
?>

