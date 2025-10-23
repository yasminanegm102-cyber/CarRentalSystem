
<?php
    header("Access-Control-Allow-Origin: http://127.0.0.1:3000");
    header("Access-Control-Allow-Methods: GET, POST,OPTIONS");
    session_start();
    
    function isPlateNumUnique($mysqli, $plateid) {
        // Check if the email address is unique in the database
        $sql = 'SELECT COUNT(*) FROM Car WHERE plate_id = ?';
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('s', $plateid);
        $stmt->execute();
        $result = $stmt->get_result();
        $count = $result->fetch_row()[0];
        // Return true if the Plate Number is unique, false otherwise
        return $count === 0;
    }

    if (isset($_GET['action']) && $_GET['action'] === 'check_plate_unique') {
        $host = "localhost";
        $username = "root";
        $password = "";
        $dbname = "car_rental_system";
        $mysqli = new mysqli($host, $username, $password, $dbname);
        if ($mysqli->connect_error)
        {
            die("Connection failed!" . $con->connect_error);
        }
        // Check if the email address is unique
        if (isPlateNumUnique($mysqli,$_GET['plate_id'])) {
            header('Content-Type: text/plain');
            echo 'true';
        } else {
            header('Content-Type: text/plain');
            echo 'false';
        }
    
        exit();
    }

    if (isset($_POST['save']))
    {
        $host = "localhost";
        $username = "root";
        $password = "";
        $dbname = "car_rental_system";
        $mysqli = new mysqli($host, $username, $password, $dbname);
        if ($mysqli->connect_error)
        {
            die("Connection failed!" . $con->connect_error);
        }
          
        $plateid=$_POST['plateid'];
        

        if (!isPlateNumUnique($mysqli, $plateid)) {
            $temp=0;
            echo "Plate number already exists! <br>";
            $linkText = 'go back';
            $linkUrl = 'car.html';
            echo '<a href="' . $linkUrl . '">' . $linkText . '</a>';
        }

        $model=$_POST['model'];
        $year=$_POST['year'];
        $color=$_POST['color'];
        $officeid=$_POST['officeid'];
        $status=$_POST['status'];
        $ratePerDay=$_POST['rate'];
        $temp=1;
        
        if ($model!=null && $year!=null && $plateid!=null && $color!=null && $officeid!=null && $status!=null && $temp==1){
            
                    $query= "INSERT INTO `car`(`plate_id`, `model`, `year`, `car_status`, `color`, `office_id`,`rate_per_day`) VALUES ('$plateid','$model','$year','$status','$color', '$officeid','$ratePerDay')";
                    if ($mysqli->query($query) === TRUE) {
                        header('Location:choose.html');
                    exit();    
                    }
                else {
                        echo "An error occured! <br>";
                        $linkText = 'go back';
                        $linkUrl = 'car.html';
                        echo '<a href="' . $linkUrl . '">' . $linkText . '</a>';
                }      

        $mysqli->close();
                }  
    }

    else if (isset($_POST['back'])) {
        header('location:index.html');
    }
    else if (isset($_POST['exist'])) {
        header('location:status.html');
    }
    

?>
