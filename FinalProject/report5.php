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
    $start_date = $_POST["start5"];
    $end_date = $_POST["end5"];

    $sql = "SELECT
            res_date AS payment_date,
            SUM(payment) AS daily_payments
        FROM
            Reservation
        WHERE
            res_date BETWEEN '$start_date' AND '$end_date'
        GROUP BY
            res_date
        ORDER BY
            res_date";

    $result = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" type="text/css" href="style.css">
    <title>Daily Payments Report</title>
</head>
<body>
    <h2>Daily Payments Report</h2>
    <style>
        
        h2 {
            color: white;
        }
    </style>
    <?php
    if ($result->num_rows > 0) {
        echo '<table border="1">';
        echo '<tr><th>Payment Date</th><th>Daily Payments</th></tr>';

        while ($row = $result->fetch_assoc()) {
            echo '<tr>';
            echo '<td>' . $row['payment_date'] . '</td>';
            echo '<td>' . $row['daily_payments'] . '</td>';
            echo '</tr>';
        }

        echo '</table>';
    } else {
        echo "<p style='color: white;'>No Results Found</p>";
    }

    $conn->close();
    ?>
</body>
</html>