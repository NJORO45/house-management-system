<?php
include("db_con.php");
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

?>