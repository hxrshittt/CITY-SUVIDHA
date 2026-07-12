<?php
error_reporting(0);
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "login_form";

    $conn = new mysqli($servername, $username, $password, $dbname);
    
    if($conn)
    {
        //echo "Connection ok";
    }
    else
    {
        echo "Connection Failed".mysqli_connect_error();
    }

?>