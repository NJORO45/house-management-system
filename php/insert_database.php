<?php

include("db_con.php");
include("functions.php");

if(isset($_POST['location'])){
   $locationValue = mysqli_real_escape_string($con,$_POST['locationValue']);
   $locationquery = mysqli_query($con,"SELECT * FROM `locations` WHERE `location`='$locationValue'");
  if(mysqli_num_rows($locationquery)>0){
        echo "location exists";  
   }
   
else{
  $locationUnid = random_num(7);
  $query = mysqli_query($con,"INSERT INTO `locations`(`location`,`unid`)VALUES('$locationValue','$locationUnid')");
       if($query){
           echo "SUCCESS";
        }else{
          echo "errorInserting";
          die();
        }
}
}
if(isset($_POST['locationsSearch'])){
    $fetcharray=array();
    //get all locations data 
    $query=mysqli_query($con,"SELECT * FROM `locations` ");
    while($data=mysqli_fetch_array($query)){
        $fetcharray[]=$data;
    }
    echo json_encode($fetcharray);
}
if(isset($_POST['unidmodal'])){
    $unidmodal = mysqli_real_escape_string($con,$_POST['unidmodal']);
    $newLocation = mysqli_real_escape_string($con,$_POST['newLocation']);
    //update location database & also the house  with the same location
    $query = mysqli_query($con,"UPDATE `locations` SET `location`=' $newLocation' WHERE `unid`='$unidmodal'");
    if($query){
        echo "Changes saved";
    }else{
        echo "error occured";
        die();
    }
}
if(isset($_POST['listItems'])){
  //get all locations
  $arrayData=array();
  $query = mysqli_query($con,"SELECT * FROM `locations` ");
  while($data = mysqli_fetch_array($query)){
    $arrayData[]=$data;
  }
  echo json_encode($arrayData);
}
//add house to house table 
if(isset($_POST['addhouse'])){
    $datavalue = mysqli_real_escape_string($con,$_POST['datavalue']);//location
    $hsenumber = mysqli_real_escape_string($con,$_POST['hsenumber']);
    $idvalue = mysqli_real_escape_string($con,$_POST['idvalue']);
    //query if house exists in that location
    $hsequery = mysqli_query($con,"SELECT * FROM`houses` WHERE `location`='$datavalue' AND `house`='$hsenumber'");
    if(mysqli_num_rows($hsequery)>0){
        //hse found 
        echo "house found";
    }else{
        //house not found 
        $query = mysqli_query($con,"INSERT `houses`(`location`, `location_unid`, `house`, `status`)VALUES('$datavalue','$idvalue','$hsenumber','vacant')");
        if($query){
              echo "house added";
            }else{
              echo "error occures";
              die();
            }
    }
    
} 
if(isset($_POST['houseData'])){
    //get all locations
    $arrayData=array();
    $query = mysqli_query($con,"SELECT * FROM `houses` ");
    while($data = mysqli_fetch_array($query)){
      $arrayData[]=$data;
    }
    echo json_encode($arrayData);
  }
  //declare house vacant 
  if(isset($_POST['vacanthseNumber'])){
    $hseN = mysqli_real_escape_string($con,$_POST['hseN']);//location
    $hseUnid = mysqli_real_escape_string($con,$_POST['hseUnid']); 
    $tenantunid = mysqli_real_escape_string($con,$_POST['tenantunid']); 
    if($tenantunid=="null" || $tenantunid=="NULL" || $tenantunid==NULL ){
      $query = mysqli_query($con,"UPDATE `houses` SET `status`='vacant' WHERE `house`='$hseN' AND `location_unid`='$hseUnid'");
      if($query){
           echo "house is vacant";
      }else{
          echo "error occured updating status";
      }
    }else{
      //update tenants status
      $date =  date("Y-m-d H:i:s");
      $tenantStatusQuery = mysqli_query($con,"UPDATE `tenants` SET `ocupancyStatus`='OUT', `exitDate`='$date' WHERE `tenantunid`='$tenantunid'");
      if($tenantStatusQuery){
        $query = mysqli_query($con,"UPDATE `houses` SET `status`='vacant', `tenantUnid`= NULL WHERE `house`='$hseN' AND `location_unid`='$hseUnid'");
        if($query){
             echo "house is vacant";
             $getEmail = mysqli_query($con,"SELECT `email` FROM `tenantsusers` WHERE `id`='$tenantunid'");
             $emaildata = mysqli_fetch_assoc($getEmail);
             $email = $emaildata['email'];
             $deletecredentials = mysqli_query($con,"DELETE FROM `tenantsusers` WHERE `id`='$tenantunid'");
             if($deletecredentials){
              //send email for tenant vacating
              delete_credentials($email);
             }
        }else{
            echo "error occured updating status";
        }
      }
    }
   
  }
    //declare house undermaintainance 
    if(isset($_POST['houseUndermaintainance'])){
        $hseN = mysqli_real_escape_string($con,$_POST['hseN']);//location
        $hseUnid = mysqli_real_escape_string($con,$_POST['hseUnid']); 
        $query = mysqli_query($con,"UPDATE `houses` SET `status`='maintainance' WHERE `house`='$hseN' AND `location_unid`='$hseUnid'");
        if($query){
             echo "house is under maintainance";
        }else{
            echo "error occured updating status";
        }
      }
        //declare house unusable 
  if(isset($_POST['removeHouse'])){
    $hseN = mysqli_real_escape_string($con,$_POST['hseN']);//location
    $hseUnid = mysqli_real_escape_string($con,$_POST['hseUnid']); 
    $query = mysqli_query($con,"UPDATE `houses` SET `status`='removed' WHERE `house`='$hseN' AND `location_unid`='$hseUnid'");
    if($query){
         echo "house is removed";
    }else{
        echo "error occured updating status";
    }
  }
  //query fro hse totals 
  if(isset($_POST['houseTotalQuery'])){
    

 // Query for vacant houses
$vacantQuery = mysqli_query($con, "SELECT * FROM `houses` WHERE `status`='vacant'");
if ($vacantQuery) {
    $vacantNumber = mysqli_num_rows($vacantQuery);
} else {
    $vacantNumber = 0; // Or handle the error
}

// Query for houses under maintenance
$maintainanceQuery = mysqli_query($con, "SELECT * FROM `houses` WHERE `status`='maintainance'");
if ($maintainanceQuery) {
    $maintainanceNumber = mysqli_num_rows($maintainanceQuery);
} else {
    $maintainanceNumber = 0;
}

// Query for occupied houses
$occupiedQuery = mysqli_query($con, "SELECT * FROM `houses` WHERE `status`='occupied' AND (`tenantUnid` IS NOT NULL AND `tenantUnid` != '')");
if ($occupiedQuery) {
    $occupiedNumber = mysqli_num_rows($occupiedQuery);
} else {
    $occupiedNumber = 0;
}

// Query for total houses (excluding removed houses)
$totalQuery = mysqli_query($con, "SELECT * FROM `houses` WHERE `status`!='removed'");
if ($totalQuery) {
    $totalNumber = mysqli_num_rows($totalQuery);
} else {
    $totalNumber = 0;
}




    $dataarray=array(
      "vacanthse"=> $vacantNumber,
      "hseundemaintainance"=>$maintainanceNumber,
      "occupiedhse"=>$occupiedNumber,
      "totalhse"=>$totalNumber
    );
    echo json_encode($dataarray);
  }

  if(isset($_POST['locationData'])){
    //get all locations
    $arrayData=array();
    $query = mysqli_query($con,"SELECT * FROM `locations` ");
    while($data = mysqli_fetch_array($query)){
      $arrayData[] =array(
        "location"=>$data['location'],
        "locationunid"=>$data['unid']
      );
    }
    echo json_encode($arrayData);
  }

  if(isset($_POST['housedatalocation'])){
    $hseUnid = mysqli_real_escape_string($con,$_POST['idvalue']); 
    //get all locations
    $arrayData=array();
    $query = mysqli_query($con,"SELECT * FROM `houses` WHERE `location_unid`='$hseUnid' AND `status`='vacant' AND `tenantUnid`IS NULL ");
    while($data = mysqli_fetch_array($query)){
      $arrayData[] = $data;
    }
    echo json_encode($arrayData);
  }

  if(isset($_POST['housedatalocationall'])){
    $hseUnid = mysqli_real_escape_string($con,$_POST['idvalue']); 
    //get all locations
    $arrayData=array();
    $query = mysqli_query($con,"SELECT * FROM `houses` WHERE `location_unid`='$hseUnid' AND `status`='occupied' ");
    while($data = mysqli_fetch_array($query)){
      $arrayData[] = $data;
    }
    echo json_encode($arrayData);
  }

  //upload files plus add tenants
  if(isset($_FILES['contractfile'])){
    $contractname = mysqli_real_escape_string($con,$_POST['contractname']);
    $idname = mysqli_real_escape_string($con,$_POST['idname']);
    $houselocation = mysqli_real_escape_string($con,$_POST['houselocation']);
    $houselocationid = mysqli_real_escape_string($con,$_POST['houselocationid']);
    $housenuber = mysqli_real_escape_string($con,$_POST['housenuber']);
    $tel = mysqli_real_escape_string($con,$_POST['tel']);
    $email = mysqli_real_escape_string($con,$_POST['email']);
    $fname = mysqli_real_escape_string($con,$_POST['fname']);
    $lname = mysqli_real_escape_string($con,$_POST['lname']);
  if($tel[0]!=='0'){
     $tel = '0' . $tel;
  }
	$tenamtUnid = random_num(10);

  $filenameid = $_FILES['idfile']['name'];
$file_tmpid = $_FILES['idfile']['tmp_name'];

$filenamecontract = $_FILES['contractfile']['name'];
$file_tmpcontract = $_FILES['contractfile']['tmp_name'];
   //set paths
$idpath = "../upload/id/".$idname;
$contractpath = "../upload/contract/".$contractname;
//move filess
$uploadid = move_uploaded_file($file_tmpid, "../upload/id/" . $idname);
$uploadcontract = move_uploaded_file($file_tmpcontract, "../upload/contract/" . $contractname);
if($uploadid && $uploadcontract){
  //insert to database new tenant
  $query = mysqli_query($con,"INSERT INTO `tenants`(`firstname`, `lastname`, `tel`, `email`, `location`, `locationunid`, `housenumber`, `idpath`, `contractpath`, `tenantunid`) 
  VALUES ('$fname','$lname','$tel','$email','$houselocation','$houselocationid','$housenuber','$idpath','$contractpath','$tenamtUnid')");
  if($query){
   // echo "success";
    //UPDATE HOUSE STATE  occupied
    $statusquery = mysqli_query($con,"UPDATE `houses` SET `status`='occupied', `tenantUnid`='$tenamtUnid' WHERE `location_unid`='$houselocationid' AND `house`='$housenuber'");
    if($statusquery){
      //echo "success updating";
      //ad to renttable for payments tracking
      $renttablequery = mysqli_query($con,"INSERT INTO `renttable` (`tenantunid`) VALUES ('$tenamtUnid')");
      if($renttablequery){
       // echo "success updating";
        $password="@?123";
        $hashedpassword = password_hash($password,PASSWORD_BCRYPT);
        //add tenant  login cridentials and send email with login credentials
        $redentialsquery = mysqli_query($con,"INSERT `tenantsusers` (`id`, `first_name`, `last_name`, `email`, `tel`, `password`) VALUES
         ('$tenamtUnid','$fname','$lname','$email','$tel','$hashedpassword')");
         if($redentialsquery){
          //send email
          tenant_credentials($email ,$password);
          echo "success updating";
         }else{
          echo "error procesing credentials";
         }
      }else{
        echo "error adding payment tracking";
      }
    }else{
      echo "error updating status";
    }
  }else{
    echo "error processing data";
  }
}else{
  echo "upload failed";
}
  }
if(isset($_POST['tenantsdata'])){
    //get all locations
    $arrayData=array();
    $query = mysqli_query($con,"SELECT * FROM `tenants` WHERE `ocupancyStatus`='in'");
    while($data = mysqli_fetch_array($query)){
      $arrayData[] = $data;
    }
    echo json_encode($arrayData);
}


if(isset($_POST['savechanges'])){
  $tenantuinid = mysqli_real_escape_string($con,$_POST['tenantuinid']);
  $saveChangesFname = mysqli_real_escape_string($con,$_POST['saveChangesFname']);
  $saveChangesLname = mysqli_real_escape_string($con,$_POST['saveChangesLname']);
  $saveChangestel = mysqli_real_escape_string($con,$_POST['saveChangestel']);
  $saveChangesemail = mysqli_real_escape_string($con,$_POST['saveChangesemail']);
  if($saveChangestel[0]!=='0'){
    $saveChangestel = '0' . $saveChangestel;
 }
 //update tenant info 
 $query = mysqli_query($con,"UPDATE `tenants` SET `firstname`='$saveChangesFname',`lastname`='$saveChangesLname',`tel`='$saveChangestel',`email`='$saveChangesemail' WHERE `tenantunid`='$tenantuinid'");
 if($query){
  echo "success";
 }else{
  echo "error updating info";
 }
}
if(isset($_POST['tariffdata'])){
  //get all locations
  $arrayData=array();
  $query = mysqli_query($con,"SELECT * FROM `tariffs`");
  while($data = mysqli_fetch_array($query)){
    $arrayData[] = $data;
  }
  echo json_encode($arrayData);
}
//new tariffs
if(isset($_POST['newtariffs'])){
  $newrenttariff = mysqli_real_escape_string($con,$_POST['newrenttariff']);
  $newdeposittariff = mysqli_real_escape_string($con,$_POST['newdeposittariff']);
  $element = mysqli_real_escape_string($con,$_POST['element']);
  $query = mysqli_query($con,"UPDATE `tariffs` SET `locationdeposit`='$newdeposittariff',`rent`='$newrenttariff' WHERE `locationnid`='$element'");
  if($query){
    echo "success";
  }else{
    echo "error updating tariffs ";
  }
}
//checking payments for houses
//check payments ssince the time the house was occupies(sam all the payments done to that house minus expected payments )
//query to get data for table
if(isset($_POST['fetchpaymentstatus'])){
  $infoarray=array();

  //get tenant info 
  $infoquery= mysqli_query($con,"SELECT tenants.dateadded, tenants.location, tenants.housenumber,tenants.locationunid, tenants.tenantunid, tenants.firstname, 
           renttable.expectedpayment, renttable.actualpayment, renttable.deposit, renttable.firstmonth, tariffs.locationdeposit
           FROM tenants
           LEFT JOIN renttable ON renttable.tenantunid = tenants.tenantunid
           LEFT JOIN tariffs ON tariffs.locationnid = tenants.locationunid
            WHERE tenants.ocupancyStatus='in' 
           ");
  //$infoquery = mysqli_query($con,"SELECT * FROM renttable ");
  while($data=mysqli_fetch_array($infoquery)){
    $infoarray[]=$data;
  }
  
  //get payment status info
  echo json_encode( $infoarray);
}
if(isset($_POST['refreshstate'])){
  // Current date and time
 $currentDate = new DateTime();
  //first calculate how much their dept
  //get the date they accupied
  //for tenants who entered on date one or even if they entered ot any time of the month they will pay that month whole amount
  //we willchange the entry day to the first month of that day

  $dataarray=array();
  $datequery = mysqli_query($con,"SELECT tenants.dateadded, tenants.tenantunid ,tariffs.rent FROM tenants JOIN tariffs ON tenants.locationunid = tariffs.locationnid   GROUP BY tenants.tenantunid ");
  while($datedata = mysqli_fetch_array($datequery)){
    //$dataarray[] = $datedata;
      //convert date string into datetime 
      $dataAdded = new DateTime($datedata['dateadded'],new DateTimeZone('GMT+3'));
     // $dataAdded->setDate($dataAdded->format('Y'), $dataAdded->format('m'), 1);
     $firstCalculableDate = $dataAdded->modify('first day of next month');
    $firstCalculableDate->format('Y-m-d H:i:s');
    if($currentDate <  $firstCalculableDate){
      //bont calculate  skip till next month
      continue;
    }
      // $dataarray[]=$dataAdded;
      //calculate the difference 
      $dataarray[] = $dataAdded;
      $difference = $currentDate->diff($dataAdded);
      $months_diff = ($difference->y * 12) + $difference->m;
     /*[{"date":10,"tenantunid":"2470124455"},{"date":5,"tenantunid":"2724881732"},{"date":6,"tenantunid":"3741152630"},{"date":10,"tenantunid":"9412097870"}] */
      //check if the date today if after date 5th of the month
      //define the 5th day of the month
    // $fithofmonth = (new DateTime("now",new DateTimeZone('GMT+3')))->modify('first day of the month')->modify('+4days');
     $fithofmonth = new DateTime("now",new DateTimeZone('GMT+3'));
     // $dataAdded->setDate($dataAdded->format('Y'), $dataAdded->format('m'), 1);
     $fithofmonth->modify('first day of this month');
     $fithofmonth->modify('+4days');
      if($currentDate > $fithofmonth){
        //its past day 5th add one month
        $months_diff+=1;
        echo "its after 5";
      }
      //compute the expected payment amount 
      //get monthly rates from tariff table 
      $monthlyrent = $datedata['rent'];
      $expectedpayment = $months_diff * $monthlyrent;
      $tenantUnid=$datedata['tenantunid'];
      $tenanttime['date']=$months_diff;
      $tenanttime['expectedpayment']=$expectedpayment;
      //$dataarray[] = $tenanttime;
      //send the expected payment to renttable table 
      $expectedquery = mysqli_query($con,"INSERT INTO `renttable`(tenantunid,expectedpayment) VALUES ($tenantUnid,$expectedpayment) ON DUPLICATE KEY UPDATE tenantunid = $tenantUnid, expectedpayment = $expectedpayment ") ;
      
        if($expectedquery){
          //add the sum of payment done per tenant
          $paymentquery = mysqli_query($con,"SELECT tenantspayments.tenantunid, COALESCE(SUM(tenantspayments.amountpaid),0)AS TOTALPAID FROM tenantspayments WHERE tenantspayments.paymentStatus='approved' GROUP BY tenantspayments.tenantunid");
          if(mysqli_num_rows($paymentquery)>0){

          echo "results";
          while($paymentdata=mysqli_fetch_array($paymentquery)){
              $dataarray[]=$paymentdata;
               $tenamtUnid = $paymentdata['tenantunid'];
               $totalpaid = $paymentdata['TOTALPAID'];
              //insert/update
              $insertdata = "INSERT INTO renttable (tenantunid, actualpayment) VALUES ($tenamtUnid,$totalpaid) ON DUPLICATE KEY UPDATE tenantunid = $tenamtUnid, actualpayment = $totalpaid";

             mysqli_query($con,$insertdata) or die(mysqli_error($con));
            }
          }else{
            echo " no results";
            $updatequery = mysqli_query($con,"UPDATE `renttable` SET `actualpayment`='0'");
            

          }
        }else{
          die(mysqli_error($con));
          echo "error";
        }

  }
  //echo json_encode($dataarray);
}
if(isset($_POST['cashdepositstatus'])){
  $depositamount = mysqli_real_escape_string($con,$_POST['depositamount']);
  $tenantunid = mysqli_real_escape_string($con,$_POST['tenantunid']);
  $query = mysqli_query($con,"UPDATE `renttable` SET `deposit`='$depositamount' WHERE `tenantunid`='$tenantunid'");
  if($query){
    echo "success";
  }else{
    echo "error updating";
  }
}
if(isset($_POST['cashfirstmonthcashtatus'])){
  $firstmonthcashamount = mysqli_real_escape_string($con,$_POST['firstmonthcashamount']);
  $tenantunid = mysqli_real_escape_string($con,$_POST['tenantunid']);
  $query = mysqli_query($con,"UPDATE `renttable` SET `firstmonth`='$firstmonthcashamount' WHERE `tenantunid`='$tenantunid'");
  if($query){
    echo "success";
  }else{
    echo "error updating";
  }
}
if(isset($_POST['rentcashcolectionstatus'])){
  $rentcashamount = mysqli_real_escape_string($con,$_POST['rentcashamount']);
  $locationUnid = mysqli_real_escape_string($con,$_POST['locationUnid']);
  $tenantunid = mysqli_real_escape_string($con,$_POST['tenantunid']);
  $housenumber = mysqli_real_escape_string($con,$_POST['housenumber']);
  $userUnid= $_SESSION['ID'];
  $query = mysqli_query($con,"INSERT `tenantspayments`
  (`tenantunid`,`locationUnid`,`hse`,`amountpaid`,`methodofpayment`, `paymentStatus`, `uploadedBy`, `uploaderUnid`, `authorisedby`)
  VALUES
  ('$tenantunid','$locationUnid','$housenumber','$rentcashamount','cash','approved','admin','$userUnid','admin') ");
  if($query){
    echo "success";
  }else{
    echo "error updating";
  }
}
if(isset($_POST['statement'])){
  $arraydata = array();
  $tenantunid = mysqli_real_escape_string($con,$_POST['tenantunid']);
  $query = mysqli_query($con,"SELECT * FROM `tenantspayments` WHERE `tenantunid`='$tenantunid'");
  while($data = mysqli_fetch_array($query)){
    $arraydata[] = $data;
  }
  echo json_encode($arraydata);
}
//acount settings 
//check if current password is correct 
if(isset($_POST['currentpasswordvalue'])){
  $sessionId = intval($_SESSION['ID']);

  $currentpasswordvalue = mysqli_real_escape_string($con,$_POST['currentpasswordvalue']);
  //get session unid and chech from database is the enered password is correct

  //get data from database 
  $query = mysqli_query($con,"SELECT `password` FROM `users` WHERE `id` = '$sessionId' LIMIT 1");
  if(mysqli_num_rows($query)==1){
    $data = mysqli_fetch_assoc($query);
    $password=$data['password'];
    /*if($currentpasswordvalue==$password){
      echo "success";
    }*/
   if(password_verify($currentpasswordvalue, $password)){
      echo "success";
    }else{
      echo "error";
    }
  }

}
//update password
if(isset($_POST['resetpasswordstate'])){
  
 $confirmpassword = mysqli_real_escape_string($con,$_POST['confirmpassword']);
 $hashedpassword = password_hash($confirmpassword,PASSWORD_BCRYPT);
 //updte database
 $sessionid = $_SESSION['ID'];
 //$query = mysqli_query($con,"UPDATE `users` SET `password`='$hashedpassword' WHERE `id`='$sessionid'");
 $query = mysqli_query($con,"UPDATE `users` SET `password`='$hashedpassword' WHERE `id`='$sessionid'");
 if($query){
  echo "success";
 }else{
  echo "error reseting password";
 }

 //echo "$confirmpassword ;

}
//logout 
if(isset($_POST['logoutstate'])){
 session_unset();
 if(empty($_SESSION)){
  echo "success";
 }else{
  echo "error loging out";
 }
}
if(isset($_POST['reportssearch'])){
  $arraydata = array();
  $startDatevalue = mysqli_real_escape_string($con,$_POST['startDatevalue']);
  $endDatevalue = mysqli_real_escape_string($con,$_POST['endDatevalue']);
  $filterTypeLocationvalue = mysqli_real_escape_string($con,$_POST['filterTypeLocationvalue']);
  $filterTypevalue = mysqli_real_escape_string($con,$_POST['filterTypevalue']);//table
  if($filterTypeLocationvalue=="All"){
    $query = mysqli_query($con,"SELECT * FROM $filterTypevalue WHERE $filterTypevalue.eventdate BETWEEN '$startDatevalue' AND '$endDatevalue'");
    while($data = mysqli_fetch_assoc(($query))){
      $arraydata[] =$data;
    }
    echo json_encode($arraydata);
  }else{
    $query = mysqli_query($con,"SELECT * FROM $filterTypevalue WHERE $filterTypevalue.eventdate BETWEEN '$startDatevalue' AND '$endDatevalue' AND  $filterTypevalue.locationUnid = '$filterTypeLocationvalue'");
    while($data = mysqli_fetch_assoc(($query))){
      $arraydata[] =$data;
    }
    echo json_encode($arraydata);
  }
}
if(isset($_POST['addstaffstatus'])){
  $fname = mysqli_real_escape_string($con,$_POST['Fname']);
  $Lname = mysqli_real_escape_string($con,$_POST['Lname']);
  $tel = mysqli_real_escape_string($con,$_POST['tel']);
  $Email = mysqli_real_escape_string($con,$_POST['Email']);
  $newpassword = mysqli_real_escape_string($con,$_POST['password']);
  $checkedValue = mysqli_real_escape_string($con,$_POST['checkedValue']);
  if($tel[0]!=='0'){
    $tel = '0' . $tel;
  }
  //send email with login credentials
  
  $password = password_hash($newpassword , PASSWORD_BCRYPT);
  $staffUnid = random_num(10);
  //check if email exists
  $emailQuery = mysqli_query($con,"SELECT * FROM `users` WHERE `email`='$Email'");
  if(mysqli_num_rows($emailQuery)>0){
    //email exists
    echo "email exists";
  }else{

  
  $query = mysqli_query($con,"INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `tel`, `password`, `rank`) VALUES ('$staffUnid','$fname','$Lname','$Email','$tel','$password','$checkedValue')");
  if($query){
    echo "success";
    //function to send loging cridentials to user email and sms
    staff_credentials($Email,$newpassword);
  }else{
    echo "error".mysqli_error($con);
  }
}
}
if(isset($_POST['removeStaff'])){
  $unid = mysqli_real_escape_string($con,$_POST['unid']);
  $query = mysqli_query($con,"DELETE  FROM `users` WHERE `id`='$unid'");
  if($query){
    echo "success";
  }else{
    echo "error removing staff";
  }
}
if(isset($_POST['resetpasswordform'])){
  $email = mysqli_real_escape_string($con,$_POST['emailvalue']);
  //ceck if email exists
  $emailquery = mysqli_query($con,"SELECT * FROM `users` WHERE `email`='$email'");
  if(mysqli_num_rows($emailquery)==1){
    //email exists send reset link
   echo  send_reset_password_link($email,$con);
  }else{
    echo "email not";
  }
}
if(isset($_POST['token'])){
  $token  = mysqli_real_escape_string($con,$_POST['token']);
  $passwordvalue  = mysqli_real_escape_string($con,$_POST['confirmpasswordvalue']);
  $password= password_hash($passwordvalue , PASSWORD_BCRYPT);
  $userquery = mysqli_query($con,"SELECT `email` FROM `users`   WHERE `passwordresettoken`='$token'");
  $query = mysqli_query($con,"UPDATE `users` SET `password`='$password' WHERE `passwordresettoken`='$token'");
  $data = mysqli_fetch_assoc($userquery);
  $useremail = $data['email'];
  if($query){
    //update token and expiry date
    $updatequery = mysqli_query($con,"UPDATE `users` SET `passwordresettoken`='',`passwordresettokenexpiry`='' WHERE `email`='$useremail'");
    if($updatequery){
      echo "success";
    }else{
      echo "error updating ";
    }
  }else{
    echo "fil";
  }
}
if(isset($_POST['addTarriffStatus'])){
  $location  = mysqli_real_escape_string($con,$_POST['locationvalue']);
  $locationUnid  = mysqli_real_escape_string($con,$_POST['idvalue']);
  $depositeValue  = mysqli_real_escape_string($con,$_POST['depositeValue']);
  $rentValue  = mysqli_real_escape_string($con,$_POST['rentValue']);
  //quey
  if( empty($locationUnid)){
    echo "select location";
  }else{
    $query = mysqli_query($con,"SELECT * FROM `tariffs` WHERE `locationnid`='$locationUnid' LIMIT 1");
    if(mysqli_num_rows($query)>0){
      //item exists
      echo json_encode([
        "message"=>" tariff exists"
      ]);
    }else{
      //add
      $addquery = mysqli_query($con,"INSERT `tariffs` (`locationnid`, `location`, `locationdeposit`, `rent`) VALUES ('$locationUnid','$location','$depositeValue','$rentValue')");
      if($addquery){
        echo json_encode([
          "message"=>"Tariff added"
        ]);
      }else{
        echo json_encode([
          "message"=>"error adding tariff"
        ]);
      }
    }
  }

}
if(isset($_POST['userData'])){
  $unid = $_SESSION['ID'];
  $dataArray = array();
  $query = mysqli_query($con,"SELECT * FROM `users` WHERE `id` != '$unid'");
  while($data = mysqli_fetch_assoc($query)){
    $dataArray[] = $data;
  }
  echo json_encode($dataArray);
}
if(isset($_POST['editUserInfo'])){
  $unid = mysqli_real_escape_string($con,$_POST['unid']);
  $fname = mysqli_real_escape_string($con,$_POST['fname']);
  $lname = mysqli_real_escape_string($con,$_POST['lname']);
  $tel = mysqli_real_escape_string($con,$_POST['tel']);
  $email = mysqli_real_escape_string($con,$_POST['email']);
  $query = mysqli_query($con,"UPDATE `users` SET `first_name`='$fname',`last_name`='$lname',`email`='$email',`tel`='$tel' WHERE `id`='$unid'");
  if($query){
    echo "success";
  }else{
    echo "error updating info";
  }
}
if(isset($_POST['fetchComplaints'])){
  $query = mysqli_query($con,"SELECT  * FROM `tenantscomplaints`");
  $arraydata = array();
  while($data = mysqli_fetch_assoc($query)){
    $arraydata[] = $data;
  }
  echo json_encode($arraydata);
}
if(isset($_POST['fetchMaintainance'])){
  $query = mysqli_query($con,"SELECT  * FROM `tenantsmaintenance`");
  $arraydata = array();
  while($data = mysqli_fetch_assoc($query)){
    $arraydata[] = $data;
  }
  echo json_encode($arraydata);
}
if(isset($_POST['trackingUpdate'])){
  $trackingNumber = mysqli_real_escape_string($con,$_POST['trackingNumber']);
  $status = mysqli_real_escape_string($con,$_POST['status']);
  //update status
  $query = mysqli_query($con, "UPDATE `tenantscomplaints` SET `status`='$status' WHERE `trackingNumber`='$trackingNumber'");
  if($query){
    echo "success";
  }else{
    echo "error";
  }
}
if(isset($_POST['maintainancetrackingUpdate'])){
  $trackingNumber = mysqli_real_escape_string($con,$_POST['trackingNumber']);
  $status = mysqli_real_escape_string($con,$_POST['status']);
  //update status
  $query = mysqli_query($con, "UPDATE `tenantsmaintenance` SET `status`='$status' WHERE `trackingNumber`='$trackingNumber'");
  if($query){
    echo "success";
  }else{
    echo "error";
  }
}
if(isset($_POST['fetchPaymentData'])){
  $arrayData = array();
  $query = mysqli_query($con,"SELECT * FROM `tenantspayments` WHERE `paymentStatus`='pending'");
  while($data = mysqli_fetch_assoc($query)){
    $arrayData[] = $data;
  }
  echo json_encode($arrayData);
}
if(isset($_POST['declineReceipt'])){
  $declineReceipt = mysqli_real_escape_string($con,$_POST['declineReceipt']);
  //get approval id
  $userId = $_SESSION['ID'];
  $idQuery = mysqli_query($con,"SELECT * FROM `users` WHERE `id`='$userId'");
  $data = mysqli_fetch_assoc($idQuery); 
  $email = $data['email'];
  //update payment status
  $query = mysqli_query($con,"UPDATE `tenantspayments` SET `paymentStatus`='declined', `authorisedby`='$email' WHERE `paymentTracking`='$declineReceipt'");
  if($query){
    echo "Declined";
  }else{
    echo "failed";
  }
}
if(isset($_POST['approveReceipt'])){
  $declineReceipt = mysqli_real_escape_string($con,$_POST['approveReceipt']);
  //get approval id
  $userId = $_SESSION['ID'];
  $idQuery = mysqli_query($con,"SELECT * FROM `users` WHERE `id`='$userId'");
  $data = mysqli_fetch_assoc($idQuery); 
  $email = $data['email'];
  //update payment status
  $query = mysqli_query($con,"UPDATE `tenantspayments` SET `paymentStatus`='approved', `authorisedby`='$email' WHERE `paymentTracking`='$declineReceipt'");
  if($query){
    echo "Approved";
  }else{
    echo "failed";
  }
}
?>