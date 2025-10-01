<?php
include("../php/db_con.php");
include("functions.php");


if(isset($_POST['loginOutho'])){
   $email = mysqli_real_escape_string($con,$_POST['email']);
   $password = mysqli_real_escape_string($con,$_POST['password']);
   $msg='';
   $rank='';
   //check if email xists
   
   $emailquery= mysqli_query($con,"SELECT * FROM `tenantsusers` WHERE `email`= '$email'");
   if(mysqli_num_rows($emailquery)>0){
    //email found
    $userData = mysqli_fetch_assoc($emailquery);
    $_SESSION['ID']= $userData['id'];
    //check if password is corects
    $userpassword = $userData['password'];
   if(password_verify($password,$userpassword)){
     // if($password==$userpassword){
    
    $msg = "password correct";
   }else{
    $msg ="wrong password";
   }
    
    

   }else{
    $msg="email not found";
   }
   $pasjson=array(
    "message"=>$msg
   );
   echo json_encode($pasjson);
}
//logout 
if(isset($_POST['logoutstate'])){
  //unset all sesions
  session_unset();

  //destroy all sesions
  session_destroy();
  if(session_status() === PHP_SESSION_NONE){
    echo json_encode([
      "message"=>"success"
    ]);
  }else{
    echo json_encode([
      "message"=>"error logging out"
    ]);
  }
 }
 if(isset($_POST['Complainstate'])){
  $textComent = mysqli_real_escape_string($con,$_POST['text']);
  //get house number
  $userId = $_SESSION['ID'];
  $trackingNumber = random_num(5);
  $hsequery = mysqli_query($con,"SELECT `housenumber`,`locationunid` FROM `tenants` WHERE `tenantunid`='$userId'");
  $hseData = mysqli_fetch_assoc($hsequery);
  if($hseData){
    $locationid=$hseData['locationunid'];
    $hseno=$hseData['housenumber'];
    $query = mysqli_query($con,"INSERT `tenantscomplaints` (`trackingNumber`,`tenantunid`, `locationUnid`, `hseNo`, `complaint`, `status`) 
    VALUES ('$trackingNumber','$userId','$locationid','$hseno','$textComent','Pending')");
    if($query){
      echo "success";
    }else{
      echo "failed";
    }
  }
 }
 if(isset($_POST['maintainancestate'])){
  $textComent = mysqli_real_escape_string($con,$_POST['text']);
  //get house number
  $userId = $_SESSION['ID'];
  $trackingNumber = random_num(5);
  $hsequery = mysqli_query($con,"SELECT `housenumber`,`locationunid` FROM `tenants` WHERE `tenantunid`='$userId'");
  $hseData = mysqli_fetch_assoc($hsequery);
  if($hseData){
    $locationid=$hseData['locationunid'];
    $hseno=$hseData['housenumber'];
    $query = mysqli_query($con,"INSERT `tenantsmaintenance` (`trackingNumber`,`tenantunid`, `locationUnid`, `hseNo`, `maintainanceRequest`, `status`) 
    VALUES ('$trackingNumber','$userId','$locationid','$hseno','$textComent','Pending')");
    if($query){
      echo "success";
    }else{
      echo "failed";
    }
  }
 }
?>
  