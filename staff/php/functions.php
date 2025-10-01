<?php
session_start();
include('db_con.php');

function check_login($con){
    if(isset($_SESSION['ID'])){
        $sessionid = $_SESSION['ID'];
        //query data base
        $query = mysqli_query($con,"SELECT * FROM `users` WHERE `id`='$sessionid' LIMIT 1");
        if(mysqli_num_rows($query)>0){
            //data found
            //fetch data 
            $user_data = mysqli_fetch_assoc($query);
            return $user_data;
        }
    }
    //ridirect to login
    header("location:../../");
}

function random_num($length) {
    // Ensure the minimum length is 5
    $length = max(5, $length);
    $text = '';

    // Generate a random number string with the exact specified length
    for ($i = 0; $i < $length; $i++) { 
        $text .= rand(0, 9);
    }
    
    return $text;
}
?>