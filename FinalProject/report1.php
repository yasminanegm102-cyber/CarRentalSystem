<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "car_rental_system";
$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error)
{
    die("Connection failed!" . $conn->connect_error);
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $start_date = $_POST["start1"];
    $end_date = $_POST["end1"];

    try {
        $query = "
            SELECT Car.* , Reservation.* , Customer.name, Customer.email,Customer.address,Customer.phone_num
            FROM Reservation
            INNER JOIN Car ON Reservation.plate_id = Car.plate_id
            INNER JOIN Customer ON Reservation.customer_id = Customer.customer_id
            WHERE Reservation.pickup_date BETWEEN ? AND ?";

        $statement = $conn->prepare($query);
        $statement->bind_param('ss', $start_date, $end_date);
        $statement->execute();
        $result = $statement->get_result();
        $reservations = $result->fetch_all(MYSQLI_ASSOC);
    } catch (Exception $e) {
        echo 'Error: ' . $e->getMessage();
        die();
    }
}

?>

<!-- Display the results in HTML -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="style.css">
    <title>Reservation Report</title>
    <style>
        
        h1 {
            color: white; 
        }
    </style>
</head>
<body>
    <h1>Reservation Report</h1>

    <?php if (isset($reservations) && !empty($reservations)): ?>
        <table border="1">
            <tr>
                <th>Reservation ID</th>
                <th>Plate ID</th>
                <th>Model</th>
                <th>Year</th>
                <th>Car Status</th>
                <th>Color</th>
                <th>Office ID</th>
                <th>Rate Per Day</th>
                <th>Customer ID</th>
                <th>Name </th>
                <th>Email </th>
                <th>Address </th>
                <th>Phone </th>
                <th>Reservation Date</th>
                <th>Pickup Date</th>
                <th>Return Date</th>
                <th>Payment</th>
                <!-- Add more columns for car information as needed -->
            </tr>
            <?php foreach ($reservations as $reservation): ?>
                <tr>
                    <td><?= $reservation['res_id'] ?></td>
                    <td><?= $reservation['plate_id'] ?></td>
                    <td><?= $reservation['model'] ?></td>
                    <td><?= $reservation['year'] ?></td>
                    <td><?= $reservation['car_status'] ?></td>
                    <td><?= $reservation['color'] ?></td>
                    <td><?= $reservation['office_id'] ?></td>
                    <td><?= $reservation['rate_per_day'] ?></td>
                    <td><?= $reservation['customer_id'] ?></td>
                    <td><?= $reservation['name'] ?></td>
                    <td><?= $reservation['email'] ?></td>
                    <td><?= $reservation['address'] ?></td>
                    <td><?= $reservation['phone_num'] ?></td>
                    <td><?= $reservation['res_date'] ?></td>
                    <td><?= $reservation['pickup_date'] ?></td>
                    <td><?= $reservation['return_date'] ?></td>
                    <td><?= $reservation['payment'] ?></td>
                    <!-- Add more columns for car information as needed -->
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>No reservations found for the specified period.</p>
        <style>
        
        p {
            color: white; 
        }
    </style>
    <?php endif; ?>
</body>
</html>
