<?php

if (isset($_POST['Admin'])) {
        header('location:choose.html');
    } else
    if (isset($_POST['User'])) {
        header('location:login.html');
    }
    ?>