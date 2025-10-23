<?php

if (isset($_POST['add'])) {
        header('location:car.html');
    } else
    if (isset($_POST['change'])) {
        header('location:status.html');
    }else
    if (isset($_POST['search'])) {
        header('location:test.php');
    }else
    if (isset($_POST['reports'])) {
        header('location:choosereports.html');
}
?>