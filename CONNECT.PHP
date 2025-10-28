<?php
    $servername = "localhost:3307";
    $username = "root";
    $password = "";
    $database = "db_reg";

    $con = new mysqli($servername, $username, $password, $database);

    if ($con->connect_error) {
    	die("Connection Failed: " . $con->connect_error);
    }
    $con->set_charset("utf8");

?>