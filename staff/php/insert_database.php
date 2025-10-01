<?php

include("db_con.php");
include("functions.php");

if(isset($_POST['location'])){
   $locationValue = mysqli_real_escape_string($con,$_POST['locationValue']);
   //insert to database
   $query = mysqli_query($con,"INSERT INTO `locations`(`location`)VALUES('$locationValue')");
   if($query){
       echo "SUCCESS";
   }else{
    echo "errorInserting";
    die();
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
    $query = mysqli_query($con,"UPDATE `houses` SET `status`='vacant' WHERE `house`='$hseN' AND `location_unid`='$hseUnid'");
    if($query){
         echo "house is vacant";
    }else{
        echo "error occured updating status";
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
  //insert to database
  $query = mysqli_query($con,"INSERT INTO `tenants`(`firstname`, `lastname`, `tel`, `email`, `location`, `locationunid`, `housenumber`, `idpath`, `contractpath`, `tenantunid`) VALUES ('$fname','$lname','$tel','$email','$houselocation','$houselocationid','$housenuber','$idpath','$contractpath','$tenamtUnid')");
  if($query){
   // echo "success";
    //UPDATE HOUSE STATE  occupied
    $statusquery = mysqli_query($con,"UPDATE `houses` SET `status`='occupied', `tenantUnid`='$tenamtUnid' WHERE `location_unid`='$houselocationid' AND `house`='$housenuber'");
    if($statusquery){
      echo "success updating";
      //ad to renttable for payments tracking
      $renttablequery = mysqli_query($con,"INSERT INTO `renttable` (`tenantunid`) VALUES ('$tenamtUnid')");
      if($renttablequery){
        echo "success updating";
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
    $query = mysqli_query($con,"SELECT * FROM `tenants`");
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
  $query = mysqli_query($con,"UPDATE `tariffs` SET `deposit`='$newdeposittariff',`rent`='$newrenttariff' WHERE `locationnid`='$element'");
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
           WHERE `ocupancyStatus`='in'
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
if(isset($_POST['cashPaymentsStatus'])){
  $rentcashamount = mysqli_real_escape_string($con,$_POST['rentCash']);
  $tenantunid = mysqli_real_escape_string($con,$_POST['tenantunid']);
  $receiptnewName = mysqli_real_escape_string($con,$_POST['receiptnewName']);
  $locationUnid = mysqli_real_escape_string($con,$_POST['locationUnid']);
  $housenumber = mysqli_real_escape_string($con,$_POST['housenumber']);

 $paymentTracking = random_num(10);

//$filenamereceipt = $_FILES['receiptFile']['name'];
$file_tmpreceipt = $_FILES['receiptFile']['tmp_name'];
 //set paths
$receiptpath = "../receipts/".$receiptnewName;
//move filess
$uploadreceipt = move_uploaded_file($file_tmpreceipt, "../../receipts/" . $receiptnewName);
$userUnid = $_SESSION['ID'];
$userQuery = mysqli_query($con,"SELECT * FROM `users` WHERE `id`='$userUnid'");  
$userdata = mysqli_fetch_assoc($userQuery);
$userEmail = $userdata['email'];
if($uploadreceipt){
   $query = mysqli_query($con,"INSERT
  `tenantspayments`(`tenantunid`, `locationUnid`, `hse`, `amountpaid`, `methodofpayment`, `paymentTracking`, `receiptPath`, `uploadedBy`,`uploaderUnid`)
   VALUES
   ('$tenantunid','$locationUnid','$housenumber','$rentcashamount','cash','$paymentTracking','$receiptpath','$userEmail','$userUnid') ");
  if($query){
    echo "success";
  }else{
    echo "error updating";
  }

}else{
  echo "not moved";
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
  $query = mysqli_query($con,"SELECT * FROM tenantspayments WHERE tenantspayments.paymentdate BETWEEN '$startDatevalue' AND '$endDatevalue'");
  while($data = mysqli_fetch_assoc(($query))){
    $arraydata[] =$data;
  }
  echo json_encode($arraydata);
}
?>