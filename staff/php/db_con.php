<?php

// $host="localhost";
// $username="atechsol_369";
// $password="@Njoro35855793";
// $database="atechsol_house_managment_system";

// $host="localhost";
// $username="root";
// $password="";
// $database="house management system";
// $con = mysqli_connect($host,$username,$password,$database);
$host="localhost";
$username="atechsol_369";
$password="@Njoro35855793";
$database="atechsol_house_managment_system";
$con = mysqli_connect($host,$username,$password,$database);

if(!$con){
    die("connection failed".mysqli_connect_error());
}

?>