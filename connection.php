<?php

    $host = 'localhost';
    $user = 'root';
    $pass = ""; 
    $database = 'residentsrecords';

        $conn = mysqli_connect($host,$user,$pass,$database);

        if (!$conn) {
            echo die("Connection failed: " . mysqli_connect_error());
        }
        else{
            echo "";
        }
?>