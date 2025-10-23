<?php
session_start();

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "car_rental_system";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);
    unset($_SESSION['payment']);
    
    if (isset($_POST['reserve'])) {
      $_SESSION['plate_id'] = $_POST['plate_id']; // Store the plate_id in the session variable
      header("Location: reserve.php"); // Redirect to reserve.php
      exit();
  }

    }
   
    if (isset($_POST['save'])) {
    $carId = $_SESSION['plate_id'];
    $pickupDate=$_POST["pickup"];
    $returnDate = $_POST["return"];
    $customerId=$_SESSION["customer_id"];    
    $officeId= $_SESSION["office_id"];

     // Check if the car is already rented during the selected period
    $checkQuery = "SELECT * FROM Reservation WHERE plate_id = ? AND ((pickup_date <= ? AND return_date >= ?) OR (pickup_date <= ? AND return_date >= ?))";
    $checkStmt = $conn->prepare($checkQuery);
    $checkStmt->bind_param("sssss", $carId, $pickupDate, $pickupDate, $returnDate, $returnDate);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();

    if ($checkResult->num_rows > 0) {
        // Car is already rented during the selected period
        $errorMessage = '<p style="color: white;">Error: The car is already rented during the selected period.</p>';

      } else {
    $quer = "SELECT rate_per_day FROM car WHERE plate_id = ?";
    $rate = $conn->prepare($quer);
    $rate->bind_param("s", $carId);
    $rate->execute(); 
    $rate->bind_result($ratePerDay);
    $rate->fetch(); 
    $rate->close();
    // Reset payment session variable for the new reservation
    if ($ratePerDay != 0) {
      // Calculate payment
      $daysBetween = ceil((strtotime($returnDate) - strtotime($pickupDate)) / (60 * 60 * 24));

      // Ensure a minimum charge for one day
      $daysBetween = max($daysBetween, 1);
      $payment = $ratePerDay * $daysBetween;
      $_SESSION['payment'] = $payment;

      // Insert reservation details into the database
      $query = "INSERT INTO Reservation(plate_id, customer_id, pickup_date, return_date, office_id, payment) VALUES ('$carId', '$customerId', '$pickupDate', '$returnDate', '$officeId', '$payment')";
      $result = $conn->query($query);
      $today = date("Y-m-d");
if ($today >= $pickupDate && $today <= $returnDate) {
    $sql = "UPDATE Car SET car_status = 'rented' WHERE plate_id = ?";
    $updateStmt = $conn->prepare($sql);
    $updateStmt->bind_param("s", $carId);
    $updateStmt->execute();
    $updateStmt->close();
}
      /*$sql =  "UPDATE Car SET car_status = 'rented' WHERE plate_id = '$carId'";
      $res = $conn->query($sql);*/
      
  } else {
    echo "<p style='color: white;>Error: Rate per day is zero.</p>";        
  }
}
  }
?>

<html>

<head>
  <link rel="stylesheet" type="text/css" href="style.css">
  <script type="text/javascript">
    function validateForm() {
      var pickupdate = document.getElementById("pickup").value;
      var returndate = document.getElementById("return").value;
      if (pickupdate == null || pickupdate === "") {
        alert("Please enter the pickup date!");
        return false;
      }
      if (returndate == null || returndate === "") {
        alert("Please enter the return date!");
        return false;
      }
      var today = new Date().toISOString().split('T')[0];

      if (pickupdate < today) {
          alert("Pickup date cannot be before today!");
          return false;
      }

      // Check if return date is not before the pickup date
      if (returndate < pickupdate) {
          alert("Return date cannot be before the pickup date!");
          return false;
      }
      return true;
    }
    
  </script>
</head>
<body>
<div class="login-box">
  <form  action="reserve.php" method="post" onsubmit="return validateForm()">
    <div class="user-box">
    <label>Pickup Date: </label><br><input type="date" name="pickup" id="pickup">
    </div>     
    <div class="user-box">
    <label>Return Date: </label><br><input type="date" name="return" id="return">
    </div>
    <input type="submit" name="save" value="Reserve">
  </form>
  <?php
  if (isset($errorMessage)) {
            echo '<div class="error-box">';
            echo '<p>' . $errorMessage . '</p>';
            echo '</div>';
        }
    // Check if the payment session variable is set
    if (isset($_SESSION['payment'])) {
      echo '<div class="payment-box">';
      echo '<h2>Payment Details</h2>';
      echo '<p style="color: white;">Total Payment: $' . $_SESSION['payment'] . '</p>';
      echo '</div>';
    }

    ?>
</div>

</body>

</html>