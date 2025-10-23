<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "car_rental_system";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["reserve"])) {
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "car_rental_system";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    header('location:reserve.php');
    exit();
   
} elseif ($_SERVER["REQUEST_METHOD"] == "POST" && isset($POST["Search"])) {
  header('location:search.php');
  exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Car Rental System</title>
  <link rel="stylesheet" type="text/css" href="style.css">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  <script type="text/javascript">
            function validateForm(){
                var search=document.getElementById("search").value;
                if(search==null||search==""){
                    alert("please enter a search term!");
                    return false;
                }
                return true;
            }
        </script>
</head>

<body>

<div class="container">
  <h2>Cars Available</h2>
  <style>
        
        h2 {
            color: white;
        }
    </style>
  <div class="row">
    <?php
    // Fetch available cars
    $sql = "SELECT c.* , o.city FROM car AS c
    INNER JOIN Office AS o ON c.office_id = o.office_id 
    WHERE c.car_status = 'rented' OR c.car_status = 'active'";
    $result = $conn->query($sql);
    while ($row = $result->fetch_assoc()) {
    ?>
    <div class="col-md-4">
      <div class="thumbnail">
        <form method="post" action="reserve.php">
          <img src="carr2.png" alt="Cars" style="width:100%">
          <div class="caption">
            <p>
              <?php
              echo "Model: ";
              echo $row['model'];
              echo " Year: ";
              echo $row['year'];
              echo " Plate Num: ";
              echo $row['plate_id'];
              echo " Color: ";
              echo $row['color'];
              echo " Rent per day: ";
              echo $row['rate_per_day'];
              echo " City: ";
              echo $row['city'];
              $_SESSION['plate_id'] = $row['plate_id'];
              $_SESSION['office_id'] = $row['office_id'];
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
    ?>
  </div>
</div>
<div class="container">
      <h3>Search here!</h3>
      <style>
        
        h3 {
            color: white;
        }
    </style>
      <form action="search.php" method="POST" onsubmit="return validateForm()">
         <div class="col-md-4">
            <div class="thumbnail">
               <img src="carr2.png" alt="Car Image" style="width:100%">
               <div class="caption">
                  <div class="user-box">
                     <label>Search Here:</label><br>
                     <input type="text" id="search" name="search_term">
                  </div><br>
                  <div class="user-box">
                     <input type="submit" name="search" value="Search">
                  </div>
               </div>
            </div>
         </div>
      </form>
   </div>
</body>
</html>