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
    $date = $_POST["day"];

    try {
        $updateQuery1 = "
    UPDATE Car
    SET car_status = 'active'
    WHERE car_status = 'rented'
      AND plate_id NOT IN (SELECT plate_id FROM Reservation WHERE ? BETWEEN pickup_date AND return_date)
";

// Prepare and execute the UPDATE query
$updateStmt = $conn->prepare($updateQuery1);
$updateStmt->bind_param("s", $date);
$updateStmt->execute();
$updateStmt->close();


    $updateQuery2 = "
UPDATE Car
SET car_status = 'rented'
WHERE car_status = 'active'
  AND plate_id IN (SELECT plate_id FROM Reservation WHERE ? BETWEEN pickup_date AND return_date)
";

// Prepare and execute the UPDATE query
$updateStmt2 = $conn->prepare($updateQuery2);
$updateStmt2->bind_param("s", $date);
$updateStmt2->execute();
$updateStmt2->close();


       $query = "
        SELECT
            Car.model AS car_model,
            Car.plate_id AS car_plate_id,
            Car.year AS car_year,
            Car.car_status AS car_status,
            Car.color AS car_color,
            Car.office_id AS car_office_id,
            Car.rate_per_day AS car_rate_per_day
        FROM
            Car
        ";

        $statement = $conn->prepare($query);
        $statement->execute();
        $result = $statement->get_result();
        $reservations = $result->fetch_all(MYSQLI_ASSOC); 

        $today = date("Y-m-d");
        $undoQuery = "
        UPDATE Car
        SET car_status = 'rented'
        WHERE car_status = 'active'
          AND plate_id IN (
              SELECT plate_id
              FROM Reservation
              WHERE ? BETWEEN pickup_date AND return_date
          )
    ";
// Prepare and execute the UPDATE query
$undostmt = $conn->prepare($undoQuery);
$undostmt->bind_param("s", $today);
$undostmt->execute();
$undostmt->close();

$undoQuery2 = "
        UPDATE Car
        SET car_status = 'active'
        WHERE car_status = 'rented'
          AND plate_id NOT IN (
              SELECT plate_id
              FROM Reservation
              WHERE ? BETWEEN pickup_date AND return_date
          )
    ";
// Prepare and execute the UPDATE query
$undostmt2 = $conn->prepare($undoQuery2);
$undostmt2->bind_param("s", $today);
$undostmt2->execute();
$undostmt2->close();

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
    <title>Car Status Report</title>
</head>
<body>
    <h1>Car Status Report</h1>
    <style>
        
        h1 {
            color: white;
        }
    </style>
    <?php if (isset($reservations) && !empty($reservations)): ?>
        <table border="1">
            <tr>
                <th>Plate ID</th>
                <th>Model</th>
                <th>Year</th>
                <th>Car Status</th>
                <th>Color</th>
                <th>Office ID</th>
                <th>Rate Per Day</th>

            </tr>
            <?php foreach ($reservations as $reservation): ?>
                <tr>
                <td><?= $reservation['car_plate_id'] ?></td>
                    <td><?= $reservation['car_model'] ?></td>
                    <td><?= $reservation['car_year'] ?></td>
                    <td><?= $reservation['car_status'] ?></td>
                    <td><?= $reservation['car_color'] ?></td>
                    <td><?= $reservation['car_office_id'] ?></td>
                    <td><?= $reservation['car_rate_per_day'] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>No cars found for the specified period.</p>
        <style>
        
        p {
            color: white;
        }
    </style>
    <?php endif; ?>
</body>
</html>
