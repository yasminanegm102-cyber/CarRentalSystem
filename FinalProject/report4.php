<?php
// Assuming you have a database connection established
// Replace 'your_database_connection' with your actual connection logic
$host = "localhost";
$username = "root";
$password = "";
$dbname = "car_rental_system";
$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error)
{
    die("Connection failed!" . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" ) {
$customer_id = $_POST['Customer_id'];


// Fetch reservations data
$query = "SELECT Reservation.res_id, Reservation.pickup_date, Reservation.return_date, Reservation.payment,
                 Car.model, Car.plate_id, Customer.customer_id,
                 Customer.name, Customer.email, Customer.address, Customer.phone_num
          FROM Reservation
          INNER JOIN Car ON Reservation.plate_id = Car.plate_id
          INNER JOIN Customer ON Reservation.customer_id = Customer.customer_id
          WHERE Reservation.customer_id = $customer_id";

$result = $conn->query($query);

if ($result->num_rows > 0) {
    echo "<h2 style='color: white;'>Reservation Report for Customer ID: $customer_id</h2>";
    echo "<table border='1'>
            <tr>
                <th>Reservation ID</th>
                <th>Pickup Date</th>
                <th>Return Date</th>
                <th>Payment</th>
                <th>Car Model</th>
                <th>Plate ID</th>
                <th>Customer ID</th>
                <th>Customer Name</th>
                <th>Email</th>
                <th>Address</th>
                <th>Phone Number</th>
            </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['res_id']}</td>
                <td>{$row['pickup_date']}</td>
                <td>{$row['return_date']}</td>
                <td>{$row['payment']}</td>
                <td>{$row['model']}</td>
                <td>{$row['plate_id']}</td>
                <td>{$row['customer_id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['email']}</td>
                <td>{$row['address']}</td>
                <td>{$row['phone_num']}</td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "<p style='color: white;'>No reservations found for Customer ID: $customer_id</p>";
}


$conn->close();

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" type="text/css" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    </html>