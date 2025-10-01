<?php
session_start();
include('db_con.php');
if(isset($_POST['loginOutho'])){
   $email = mysqli_real_escape_string($con,$_POST['email']);
   $password = mysqli_real_escape_string($con,$_POST['password']);
   $msg='';
   $rank='';
   //check if email xists
   
   $emailquery= mysqli_query($con,"SELECT * FROM `users` WHERE `email`= '$email'");
   if(mysqli_num_rows($emailquery)>0){
    //email found
    $userData = mysqli_fetch_assoc($emailquery);
    $_SESSION['ID']= $userData['id'];
    $_SESSION['RANK']=$userData['rank'];
    //check if password is corect
    $rank = $userData['rank'];
    $userpassword = $userData['password'];
   //if(password_verify($password,$userpassword)){
      if($password==$userpassword){
    
    $msg = "password correct";
   }else{
    $msg ="wrong password";
   }
    
    

   }else{
    $msg="email not found";
   }
   $pasjson=array(
    "message"=>$msg,
    "rank"=>$rank
   );
   echo json_encode($pasjson);
}
?>