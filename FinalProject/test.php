<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" type="text/css" href="style.css">
    <title>Car Rental System - Advanced Search</title>
    <style>
        /* Center the button within its container using text-align */
        .button-container {
            text-align: center;
        }
    </style>       

</head>
<body>
    <h1>Advanced Search</h1>
    <style>
        
        h1 {
            color: white;
        }
    </style>
    <form action="search_results.php" method="GET" onsubmit="return validateForm()">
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
        <input type="date" name="reservation_day" id="reservation"><br><br>
        <div class="button-container">
        <input type="submit" name="search" value="Search">
        </div>
    </form>
</body>
</html>
