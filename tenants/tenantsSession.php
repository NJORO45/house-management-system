<?php
include("../php/db_con.php");

session_start();
if(isset($_SESSION['ID'])){
    echo json_encode([
        "success"=>true,
        "message"=>"user loged inn"
    ]);
}else{

    echo json_encode([
        "success"=>false,
        "message"=>"user not loged in"
    ]);

}
?>