
<?php
    header("Access-Control-Allow-Origin: http://127.0.0.1:3000");
    header("Access-Control-Allow-Methods: GET, POST,OPTIONS");
    session_start();
    
    function isEmailUnique($mysqli, $email) {
        // Check if the email address is unique in the database
        $sql = 'SELECT COUNT(*) FROM Customer WHERE email = ?';
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $count = $result->fetch_row()[0];
    
        // Return true if the email address is unique, false otherwise
        return $count === 0;
    }

    if (isset($_GET['action']) && $_GET['action'] === 'check_email_unique') {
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
        if (isEmailUnique($mysqli,$_GET['email'])) {
            header('Content-Type: text/plain');
            echo 'true';
        } else {
            header('Content-Type: text/plain');
            echo 'false';
        }
    
        exit();
    }

    if (isset($_POST['register']))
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
        $name=$_POST["name"];
        $email=$_POST['email'];
        $temp=1;
        if (!isEmailUnique($mysqli, $email)) {
            $temp=0;
            echo "email already exists! <br>";
            $linkText = 'go back';
            $linkUrl = 'register.html';
            echo '<a href="' . $linkUrl . '">' . $linkText . '</a>';
        }
        $pwd=$_POST['password'];
        $hashedpw=md5($pwd);
        $address = $_POST['address'];
        $phone = $_POST['phone'];


        if ($name!=null && $email!=null && $pwd!=null && $temp==1){
            
                    $query= "INSERT INTO `Customer`(`email`, `name`, `password`,`address`,`phone_num`) VALUES ('$email','$name','$hashedpw','$address','$phone')";
                    if ($mysqli->query($query) === TRUE) {
                        $quer= "select * from Customer where email='$email' and password='$hashedpw'";
                        $res=mysqli_query($mysqli,$quer); 
                        $row = mysqli_fetch_assoc($res);
                        $customerId = $row['customer_id'];
                        $_SESSION['customer_id']= $customerId;
                        $_SESSION['name'] = $name;
                        header('Location:home.php');
                    exit();    
                    }
                else {
                        echo "An error occured! <br>";
                        $linkText = 'go back';
                        $linkUrl = 'register.html';
                        echo '<a href="' . $linkUrl . '">' . $linkText . '</a>';
                }      

        $mysqli->close();
                }  
    }

    else if (isset($_POST['login'])) {
        header('location:login.html');
    }
    

?>
