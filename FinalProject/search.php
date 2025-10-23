<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search'])) {

    $host = "localhost";
    $username = "root";
    $password = "";
    $dbname = "car_rental_system";
    $con = new mysqli($host, $username, $password, $dbname);
    if ($con->connect_error) {
        die("Connection failed!" . $con->connect_error);
    }
    $searchTerm = $_POST['search_term'];
  } else if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['reserve'])) {
    $host = "localhost";
    $username = "root";
    $password = "";
    $dbname = "car_rental_system";
    $con = new mysqli($host, $username, $password, $dbname);
    if ($con->connect_error) {
        die("Connection failed!" . $con->connect_error);
    }
     // Get the plate_id from the submitted form
     $plate_id = $_POST['plate_id'];

     // Store the plate_id in session for further processing in reserve.php
     $_SESSION['plate_id'] = $plate_id;
    header('location:reserve.php');
    exit();
  }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Search Results</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>

<body>
<div class="container">
    <h2> Cars with your desired Specs</h2>
    <style>
        
        h2 {
            color: white;
        }
    </style>
    <div class="row">
        <?php
        if (!empty($searchTerm)) {
            $query1 = "SELECT c.*, o.city
            FROM car AS c
            INNER JOIN Office AS o ON c.office_id = o.office_id
            WHERE (c.model LIKE '%$searchTerm%' OR c.year LIKE '%$searchTerm%' OR c.color LIKE '%$searchTerm%' OR c.plate_id LIKE '%$searchTerm%' OR c.rate_per_day LIKE '%$searchTerm%' OR o.city LIKE '%$searchTerm%')
            AND( c.car_status = 'rented' OR c.car_status = 'active' )";

            // Execute the query
            $result1 = $con->query($query1);

            if ($result1->num_rows > 0) {
                while ($row = $result1->fetch_assoc()) {
                    ?>
                    <div class="col-md-4">
                        <div class="thumbnail">
                        <form method="post" action="reserve.php">
                            <img src="carr2.png" alt="Cars" style="width:100%">
                            <div class="caption">
                                <p>
                                    <?php
                                    echo "Model: " . $row['model'] . " Year: " . $row['year'] . " Plate Num: " . $row['plate_id'] . " Color: " . $row['color'] . " Rent per day: " . $row['rate_per_day']. "  City: " . $row['city'];
                                    ?>
                                </p>
                                <div class="user-box">
                                <input type="hidden" name="plate_id" value="<?php echo $row['plate_id']; ?>">
                                        <input type="submit" name="reserve" value="Reserve">
                                </div>
                            </div>
                        </form>
                        </div>
                    </div>
                    <?php
                }
            } else {
                ?>
                <div class="col-md-12">
                    <div class="alert alert-info">
                        No results found.
                    </div>
                </div>
                <?php
            }
        } 
        ?>
    </div>
</div>