<?php
    session_start();
    if (isset($_POST['submit']))
    {

        $host = "localhost";
        $username = "root";
        $password = "";
        $dbname = "car_rental_system";
        $con = new mysqli($host, $username, $password, $dbname);
        if ($con->connect_error)
        {
            die("Connection failed!" . $con->connect_error);
        }
        
        $email=$_POST['email'];
        $pwd=$_POST['password'];
        $pwdhash = md5($pwd);
        $query= "select * from Customer where email='$email' and password='$pwdhash'";
        $res=mysqli_query($con,$query);          
        if($res) {
            if(mysqli_num_rows($res)>0) {
                $row = mysqli_fetch_assoc($res);
                $name=$row['name'];
                $customerId = $row['customer_id'];
                $_SESSION['customer_id']= $customerId;
                $_SESSION['name'] = $name;
                header('Location:home.php');
            exit;
            } 
            else {
                echo "email or password are incorrect! <br>";
                $linkText = 'go back';
                $linkUrl = 'login.html';
                echo '<a href="' . $linkUrl . '">' . $linkText . '</a>';
            }
        }
    } 
    else if (isset($_POST['register'])) {
        header('location:register.html');
    }

?>
