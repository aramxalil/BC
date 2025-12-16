<?php
//Open DB
include 'Connection.php';

// start Session
session_start();
$UserName=$_SESSION["UserName"];
$FullName=$_SESSION["FullName"];
$Date = date("Y/m/d");

$From_Date = $_GET['From_Date'];
$To_Date = $_GET['To_Date'];

//$Mobile_Number = $_GET['Mobile_Number'];
$Concret_Type = $_GET['Concret_Type'];
$Central_Name = $_GET['Central_Name'];
//$Customer_Name_Order = $_GET['Customer_Name_Order'];

$_SESSION["From_Date"] = $From_Date;
$_SESSION["To_Date"] = $To_Date;
$_SESSION["Central_Name"] = $Central_Name;

?>

<html>
	<head>
        <title>کۆنکرێتی بەهادین</title>

        <link rel="icon" href="Icon/titlicon.png" type="image/png">
        <link   href="Css/General.CSS" rel="stylesheet" type="text/css">

        <link   href="Css/City.CSS" rel="stylesheet" type="text/css">
        <link   href="Css/Forms.CSS" rel="stylesheet" type="text/css">
        <link   href="Css/Detial.CSS" rel="stylesheet" type="text/css">

        <link   href="Css/sweetalert.css" rel="stylesheet" type="text/css">
        <script src="JS/sweetalert.min.js"></script>

        <script src="Js/jquery-1.10.2.js"></script>
        <script src="Js/jquery-ui-1.10.4.custom.min.js" type="text/livescript"></script>

    </head>
	
	

	 <body >
     <!--Header Page for All page-->
     <div class="header" >
         <a href="Logout.php"  ><img src="Icon/logout.png" class="Logout" title="Logout"> </a>
         <a href="Main.php" > &nbsp;&nbsp;&nbsp;<img src="Icon/home.png" class="Logout" title="Home"></a>
         <h3 class="CompanyName">کۆنکرێتی بەهادین</h3>
         <h3 class="UserName"><?php  echo  $FullName; ?></h3>
     </div>



     <div class="Profiletable" style="margin-top: 3%; width: 96%; margin-left: 2%; overflow-y: auto;">
         <br>
         <legend class="titleform" >ڕاپۆرتی ڕەوش بەپێی گەڕان </legend>
         
         <table dir="rtl" align="center" >
            <tr>
                   
                     <td><input type="button" value="پرینتکردن" class="button"  onclick="window.location.href='PrintFromSalesReportFinalAllAfterSearch.php'" style="padding: 0; margin: 0;"  ></td>
                
                  <td><input type="button" value="پرینتکردنی کڵێشە" class="button"  onclick="window.location.href='PrintFromSalesReportFinalAllAfterSearchSummery.php'" style="padding: 0; margin: 0;"  ></td>
                 </tr>
             </table>


         <table class="InfoTable"  dir="rtl" align="center">
             <tr>
         <th>ژمارە</th>
             <th width='100px'   >ناوی کڕیار</th>
             <th >ناونیشان</th>
                 
                
                 <th> ژمارەی مۆبایلی خاوەن کار</th>
                 <th >سەنتراڵ</th>
                 <th>جۆری کۆنکرێت</th>
                 <th>بڕی مەتر</th>
                 <th>بەرواری گەیشتن</th>
                 <th> شۆفێری  پەمپ</th>
                 <th>نرخی یەک مەتر</th>
                 <th> ڕەوشی پەمپ</th>
                 <th>تێبینی</th>
                 <th>تێبینی ناوخۆیی</th>
                   <th>تێبینی سەنتراڵ</th>
                  <th> ڕەوشی مکەعەب</th>
                        <th> ڕەوشی کار</th>

             </tr>

             <?php

if( $Concret_Type == '0' && $Central_Name =='0' ) {

    $sqlGetCode = "SELECT * FROM Voucher   WHERE  Delever_Date BETWEEN '$From_Date' and '$To_Date' and Delete_Statuse ='No                                                '";
    $sqlGetEX = sqlsrv_query($connection, $sqlGetCode);
    $counter = 0;
    while ($rowGetSubscriptioPrice = sqlsrv_fetch_array($sqlGetEX)) {

        $Customer_Phone_Number = $rowGetSubscriptioPrice['Customer_Phone_Number'];
                 $Delever_Date = $rowGetSubscriptioPrice['Delever_Date']  ->format('Y/m/d');
              
                 $Customer_Statuse = $rowGetSubscriptioPrice['Customer_Statuse'];
                 $customer_Name_For_Order = $rowGetSubscriptioPrice['customer_Name_For_Order'];
                 $Voucher_Statuse = $rowGetSubscriptioPrice['Voucher_Statuse'];
                 $Darman_Amount = $rowGetSubscriptioPrice['Darman_Amount'];
                 $Allow_Pump = $rowGetSubscriptioPrice['Allow_Pump'];
                 $Pump_Price = $rowGetSubscriptioPrice['Pump_Price'];
                 $Pump_Driver_Name = $rowGetSubscriptioPrice['Pump_Driver_Name'];
                 $VID =$rowGetSubscriptioPrice['VID'];
                   $Note =$rowGetSubscriptioPrice['Note'];
                   $Recivar_Name =$rowGetSubscriptioPrice['Recivar_Name'];
                   $Recivar_Number =$rowGetSubscriptioPrice['Recivar_Number'];
                   $Return_Cment =$rowGetSubscriptioPrice['Return_Cment'];
                   $Delivary_Price =$rowGetSubscriptioPrice['Delivary_Price'];
                   $LocalNote =$rowGetSubscriptioPrice['Local_Note'];
                 $Central =$rowGetSubscriptioPrice['Central'];
                 $Address =$rowGetSubscriptioPrice['Address'];
         $CentralNote =$rowGetSubscriptioPrice['CentralNote'];
                  $Allow_Mkaab =$rowGetSubscriptioPrice['Allow_Mkaab']; 
                 
                   if($Central == 'Central1                                          ')
                   {
                       $Central ="1 هەواری  شار";
                   }
                 else if($Central == 'Central2                                          ')
                 {
                     $Central ="سیتەک"; 
                 }
                   else if($Central == 'Central3                                          ')
                 {
                     $Central ="هەوارى شار 2"; 
                 }
                    else if($Central == 'Central4                                          ')
                 {
                     $Central ="هەوارى شار  1  و 2"; 
                 }
                     else if($Central == 'Central5                                          ')
                 {
                     $Central ="قولە رەیسی"; 
                 }
                 else if($Central == 'Central6                                          ')
                 {
                     $Central ="هەوارى شار  1  و 2 و قولە رەسی"; 
                 }

        
        
        

        $sqlGet = "SELECT * FROM Voucher_Item WHERE Voucher_ID = '$VID' ";
        $sqlEX = sqlsrv_query($connection, $sqlGet);
        $rowGet = sqlsrv_fetch_array($sqlEX);
        $Sale_Price = $rowGet['Sale_Price'];
        $Amount = $rowGet['Amount'];
        $Sment_Type = $rowGet['Sment_Type'];
        
            $Final_Total = ($Sale_Price * $Amount) + $Pump_Price;

        $sqlGet1 = "SELECT * FROM Item WHERE ID = '$Sment_Type' ";
        $sqlEX1 = sqlsrv_query($connection, $sqlGet1);
        $rowGet1 = sqlsrv_fetch_array($sqlEX1);
        $ItemName = $rowGet1['ItemName'];


//        $sqlGetCodew = "SELECT * FROM Amin_Customer_Info WHERE Phone_Number like '%$Customer_Phone_Number%'  ";
//        $sqlGetEXw = sqlsrv_query($connection, $sqlGetCodew);
//        $rowGetSubscriptioPricew = sqlsrv_fetch_array($sqlGetEXw);
//        $Customer_Name = $rowGetSubscriptioPricew['Customer_Name'];
//        $Accountant = $rowGetSubscriptioPricew['Accountant'];
//        if ($Customer_Name == null) {
//            $sqlGetCodew = "SELECT * FROM Customer_Info WHERE Phone_Number like '%$Customer_Phone_Number%'  ";
//            $sqlGetEXw = sqlsrv_query($connection, $sqlGetCodew);
//            $rowGetSubscriptioPricew = sqlsrv_fetch_array($sqlGetEXw);
//            $Customer_Name = $rowGetSubscriptioPricew['Ful_Name'];
//            $Accountant = ' ';

   //     }

        $counter++;
         
                    if ($counter % 2 == 0) {
                         echo "<tr><td > " . $counter . " </td><td  >" . $customer_Name_For_Order . "</td><td>" . $Address . "</td><td>" . $Customer_Phone_Number . "</td><td>" . $Central . "</td><td>" . $ItemName . "</td><td><a href='PrintFromSalesReport.php?Voucher_ID=".$VID."'> " . $Amount . "</a></td><td>" . $Delever_Date . "</td><td>".$Pump_Driver_Name."</td><td>" . $Sale_Price . "</td><td>".$Allow_Pump."</td><td>" . $Note . "</td><td>". $LocalNote."</td><td>". $CentralNote."</td><td>". $Allow_Mkaab."</td><td>". $Voucher_Statuse."</td></tr>";
                     } else {

                         echo "<tr ><td style='background-color: #dddbdc;' > " . $counter . " </td><td style='background-color: #dddbdc;' > " . $customer_Name_For_Order . "</td></td><td style='background-color: #dddbdc;' > " . $Address . "</td><td style='background-color: #dddbdc;' >" . $Customer_Phone_Number . "</td><td style='background-color: #dddbdc;' > " . $Central . "</td><td style='background-color: #dddbdc;' >" . $ItemName . "</td><td style='background-color: #dddbdc;' ><a href='PrintFromSalesReport.php?Voucher_ID=".$VID."'>" . $Amount . "</a></td><td style='background-color: #dddbdc;' >" . $Delever_Date . "</td><td style='background-color: #dddbdc;'>".$Pump_Driver_Name."</td><td style='background-color: #dddbdc;' >" . $Sale_Price . "</td><td style='background-color: #dddbdc;'>".$Allow_Pump."</td><td style='background-color: #dddbdc;' >" . $Note . "</td><td style='background-color: #dddbdc;'>".$LocalNote."</td><td style='background-color: #dddbdc;'>".$CentralNote."</td><td style='background-color: #dddbdc;'>".$Allow_Mkaab."</td><td style='background-color: #dddbdc;'>".$Voucher_Statuse."</td></tr>";

                     }
             
                 
             }

}// End IF
       else if( $Concret_Type == '0' && $Central_Name !='0') {

    $sqlGetCode = "SELECT * FROM Voucher   WHERE  Delever_Date BETWEEN '$From_Date' and '$To_Date' and Delete_Statuse ='No                                                ' and Central like '%$Central_Name%'";
    $sqlGetEX = sqlsrv_query($connection, $sqlGetCode);
    $counter = 0;
    while ($rowGetSubscriptioPrice = sqlsrv_fetch_array($sqlGetEX)) {

      $Customer_Phone_Number = $rowGetSubscriptioPrice['Customer_Phone_Number'];
        $customer_Name_For_Order = $rowGetSubscriptioPrice['customer_Name_For_Order'];
                 $Delever_Date = $rowGetSubscriptioPrice['Delever_Date']  ->format('Y/m/d');
              
                 $Customer_Statuse = $rowGetSubscriptioPrice['Customer_Statuse'];
                 $Voucher_Statuse = $rowGetSubscriptioPrice['Voucher_Statuse'];
                 $Darman_Amount = $rowGetSubscriptioPrice['Darman_Amount'];
                 $Allow_Pump = $rowGetSubscriptioPrice['Allow_Pump'];
                 $Pump_Price = $rowGetSubscriptioPrice['Pump_Price'];
                 $Pump_Driver_Name = $rowGetSubscriptioPrice['Pump_Driver_Name'];
                 $VID =$rowGetSubscriptioPrice['VID'];
                   $Note =$rowGetSubscriptioPrice['Note'];
                   $Recivar_Name =$rowGetSubscriptioPrice['Recivar_Name'];
                   $Recivar_Number =$rowGetSubscriptioPrice['Recivar_Number'];
                   $Return_Cment =$rowGetSubscriptioPrice['Return_Cment'];
                   $Delivary_Price =$rowGetSubscriptioPrice['Delivary_Price'];
                   $LocalNote =$rowGetSubscriptioPrice['Local_Note'];
                 $Central =$rowGetSubscriptioPrice['Central'];
                 $Address =$rowGetSubscriptioPrice['Address'];
         $CentralNote =$rowGetSubscriptioPrice['CentralNote'];
                  $Allow_Mkaab =$rowGetSubscriptioPrice['Allow_Mkaab']; 
                 
                   if($Central == 'Central1                                          ')
                   {
                       $Central ="1 هەواری  شار";
                   }
                 else if($Central == 'Central2                                          ')
                 {
                     $Central ="سیتەک"; 
                 }
                   else if($Central == 'Central3                                          ')
                 {
                     $Central ="هەوارى شار 2"; 
                 }
                    else if($Central == 'Central4                                          ')
                 {
                     $Central ="هەوارى شار  1  و 2"; 
                 }
                    else if($Central == 'Central5                                          ')
                 {
                     $Central ="قولە رەیسی"; 
                 }
                 else if($Central == 'Central6                                          ')
                 {
                     $Central ="هەوارى شار  1  و 2 و قولە رەسی"; 
                 }
        
        

        $sqlGet = "SELECT * FROM Voucher_Item WHERE Voucher_ID = '$VID' ";
        $sqlEX = sqlsrv_query($connection, $sqlGet);
        $rowGet = sqlsrv_fetch_array($sqlEX);
        $Sale_Price = $rowGet['Sale_Price'];
        $Amount = $rowGet['Amount'];
        $Sment_Type = $rowGet['Sment_Type'];
        
            $Final_Total = ($Sale_Price * $Amount) + $Pump_Price;

        $sqlGet1 = "SELECT * FROM Item WHERE ID = '$Sment_Type' ";
        $sqlEX1 = sqlsrv_query($connection, $sqlGet1);
        $rowGet1 = sqlsrv_fetch_array($sqlEX1);
        $ItemName = $rowGet1['ItemName'];


//        $sqlGetCodew = "SELECT * FROM Amin_Customer_Info WHERE Phone_Number like '%$Customer_Phone_Number%'  ";
//        $sqlGetEXw = sqlsrv_query($connection, $sqlGetCodew);
//        $rowGetSubscriptioPricew = sqlsrv_fetch_array($sqlGetEXw);
//        $Customer_Name = $rowGetSubscriptioPricew['Customer_Name'];
//        $Accountant = $rowGetSubscriptioPricew['Accountant'];
//        if ($Customer_Name == null) {
//            $sqlGetCodew = "SELECT * FROM Customer_Info WHERE Phone_Number like '%$Customer_Phone_Number%'  ";
//            $sqlGetEXw = sqlsrv_query($connection, $sqlGetCodew);
//            $rowGetSubscriptioPricew = sqlsrv_fetch_array($sqlGetEXw);
//            $Customer_Name = $rowGetSubscriptioPricew['Ful_Name'];
//            $Accountant = ' ';

     //   }

        $counter++;
        if ($counter % 2 == 0) {
                         echo "<tr><td > " . $counter . " </td><td  >" . $customer_Name_For_Order . "</td><td>" . $Address . "</td><td>" . $Customer_Phone_Number . "</td><td>" . $Central . "</td><td>" . $ItemName . "</td><td><a href='PrintFromSalesReport.php?Voucher_ID=".$VID."'> " . $Amount . "</a></td><td>" . $Delever_Date . "</td><td>".$Pump_Driver_Name."</td><td>" . $Sale_Price . "</td><td>".$Allow_Pump."</td><td>" . $Note . "</td><td>". $LocalNote."</td><td>". $CentralNote."</td><td>". $Allow_Mkaab."</td><td>". $Voucher_Statuse."</td></tr>";
                     } else {

                         echo "<tr ><td style='background-color: #dddbdc;' > " . $counter . " </td><td style='background-color: #dddbdc;' > " . $customer_Name_For_Order . "</td></td><td style='background-color: #dddbdc;' > " . $Address . "</td><td style='background-color: #dddbdc;' >" . $Customer_Phone_Number . "</td><td style='background-color: #dddbdc;' > " . $Central . "</td><td style='background-color: #dddbdc;' >" . $ItemName . "</td><td style='background-color: #dddbdc;' ><a href='PrintFromSalesReport.php?Voucher_ID=".$VID."'>" . $Amount . "</a></td><td style='background-color: #dddbdc;' >" . $Delever_Date . "</td><td style='background-color: #dddbdc;'>".$Pump_Driver_Name."</td><td style='background-color: #dddbdc;' >" . $Sale_Price . "</td><td style='background-color: #dddbdc;'>".$Allow_Pump."</td><td style='background-color: #dddbdc;' >" . $Note . "</td><td style='background-color: #dddbdc;'>".$LocalNote."</td><td style='background-color: #dddbdc;'>".$CentralNote."</td><td style='background-color: #dddbdc;'>".$Allow_Mkaab."</td><td style='background-color: #dddbdc;'>".$Voucher_Statuse."</td></tr>";

                     }

    }
}// End IF

else if(  $Central_Name =='0' && $Concret_Type != '0' ){

    $sqlGetCode = "SELECT * FROM Voucher   WHERE  Delever_Date BETWEEN '$From_Date' and '$To_Date'";
    $sqlGetEX = sqlsrv_query($connection, $sqlGetCode);
    $counter = 0;
    while ($rowGetSubscriptioPrice = sqlsrv_fetch_array($sqlGetEX)) {


      $Customer_Phone_Number = $rowGetSubscriptioPrice['Customer_Phone_Number'];
        $customer_Name_For_Order = $rowGetSubscriptioPrice['customer_Name_For_Order'];
                 $Delever_Date = $rowGetSubscriptioPrice['Delever_Date']  ->format('Y/m/d');
              
                 $Customer_Statuse = $rowGetSubscriptioPrice['Customer_Statuse'];
                 $Voucher_Statuse = $rowGetSubscriptioPrice['Voucher_Statuse'];
                 $Darman_Amount = $rowGetSubscriptioPrice['Darman_Amount'];
                 $Allow_Pump = $rowGetSubscriptioPrice['Allow_Pump'];
                 $Pump_Price = $rowGetSubscriptioPrice['Pump_Price'];
                 $Pump_Driver_Name = $rowGetSubscriptioPrice['Pump_Driver_Name'];
                 $VID =$rowGetSubscriptioPrice['VID'];
                   $Note =$rowGetSubscriptioPrice['Note'];
                   $Recivar_Name =$rowGetSubscriptioPrice['Recivar_Name'];
                   $Recivar_Number =$rowGetSubscriptioPrice['Recivar_Number'];
                   $Return_Cment =$rowGetSubscriptioPrice['Return_Cment'];
                   $Delivary_Price =$rowGetSubscriptioPrice['Delivary_Price'];
                   $LocalNote =$rowGetSubscriptioPrice['Local_Note'];
                 $Central =$rowGetSubscriptioPrice['Central'];
                 $Address =$rowGetSubscriptioPrice['Address'];
         $CentralNote =$rowGetSubscriptioPrice['CentralNote'];
                  $Allow_Mkaab =$rowGetSubscriptioPrice['Allow_Mkaab']; 
        if($Central == 'Central1                                          ')
                   {
                       $Central ="1 هەواری  شار";
                   }
                 else if($Central == 'Central2                                          ')
                 {
                     $Central ="سیتەک"; 
                 }
                   else if($Central == 'Central3                                          ')
                 {
                     $Central ="هەوارى شار 2"; 
                 }
                    else if($Central == 'Central4                                          ')
                 {
                     $Central ="هەوارى شار  1  و 2"; 
                 }
                    else if($Central == 'Central5                                          ')
                 {
                     $Central ="قولە رەیسی"; 
                 }
                 else if($Central == 'Central6                                          ')
                 {
                     $Central ="هەوارى شار  1  و 2 و قولە رەسی"; 
                 }
        

        $sqlGet = "SELECT * FROM Voucher_Item WHERE Sment_Type='$Concret_Type' and Voucher_ID = '$VID' ";
        $sqlEX = sqlsrv_query($connection, $sqlGet);
        $rowGet = sqlsrv_fetch_array($sqlEX);
        $Sale_Price = $rowGet['Sale_Price'];
        $Amount = $rowGet['Amount'];
        $Sment_Type = $rowGet['Sment_Type'];

        $sqlGet1 = "SELECT * FROM Item WHERE ID = '$Sment_Type' ";
        $sqlEX1 = sqlsrv_query($connection, $sqlGet1);
        $rowGet1 = sqlsrv_fetch_array($sqlEX1);
        $ItemName = $rowGet1['ItemName'];
 
        

        $sqlGetCodew = "SELECT * FROM Amin_Customer_Info WHERE Phone_Number like '%$Customer_Phone_Number%'  ";
        $sqlGetEXw = sqlsrv_query($connection, $sqlGetCodew);
        $rowGetSubscriptioPricew = sqlsrv_fetch_array($sqlGetEXw);
        $Customer_Name = $rowGetSubscriptioPricew['Customer_Name'];
        $Accountant = $rowGetSubscriptioPricew['Accountant'];
        if ($Customer_Name == null) {
            $sqlGetCodew = "SELECT * FROM Customer_Info WHERE Phone_Number like '%$Customer_Phone_Number%'  ";
            $sqlGetEXw = sqlsrv_query($connection, $sqlGetCodew);
            $rowGetSubscriptioPricew = sqlsrv_fetch_array($sqlGetEXw);
            $Customer_Name = $rowGetSubscriptioPricew['Ful_Name'];
            $Accountant = ' ';

        }

        $counter++;
        if($Amount !=0){
              if ($counter % 2 == 0) {
                         echo "<tr><td > " . $counter . " </td><td  >" . $customer_Name_For_Order . "</td><td>" . $Address . "</td><td>" . $Customer_Phone_Number . "</td><td>" . $Central . "</td><td>" . $ItemName . "</td><td><a href='PrintFromSalesReport.php?Voucher_ID=".$VID."'> " . $Amount . "</a></td><td>" . $Delever_Date . "</td><td>".$Pump_Driver_Name."</td><td>" . $Sale_Price . "</td><td>".$Allow_Pump."</td><td>" . $Note . "</td><td>". $LocalNote."</td><td>". $CentralNote."</td><td>". $Allow_Mkaab."</td><td>". $Voucher_Statuse."</td></tr>";
                     } else {

                         echo "<tr ><td style='background-color: #dddbdc;' > " . $counter . " </td><td style='background-color: #dddbdc;' > " . $customer_Name_For_Order . "</td></td><td style='background-color: #dddbdc;' > " . $Address . "</td><td style='background-color: #dddbdc;' >" . $Customer_Phone_Number . "</td><td style='background-color: #dddbdc;' > " . $Central . "</td><td style='background-color: #dddbdc;' >" . $ItemName . "</td><td style='background-color: #dddbdc;' ><a href='PrintFromSalesReport.php?Voucher_ID=".$VID."'>" . $Amount . "</a></td><td style='background-color: #dddbdc;' >" . $Delever_Date . "</td><td style='background-color: #dddbdc;'>".$Pump_Driver_Name."</td><td style='background-color: #dddbdc;' >" . $Sale_Price . "</td><td style='background-color: #dddbdc;'>".$Allow_Pump."</td><td style='background-color: #dddbdc;' >" . $Note . "</td><td style='background-color: #dddbdc;'>".$LocalNote."</td><td style='background-color: #dddbdc;'>".$CentralNote."</td><td style='background-color: #dddbdc;'>".$Allow_Mkaab."</td><td style='background-color: #dddbdc;'>".$Voucher_Statuse."</td></tr>";

                     }

    }
    

    }

}  // End Else IF

else if(  $Central_Name !='0' && $Concret_Type != '0' ){

    $sqlGetCode = "SELECT * FROM Voucher   WHERE  Delever_Date BETWEEN '$From_Date' and '$To_Date' and Delete_Statuse ='No                                                ' and Central like '%$Central_Name%'";
    $sqlGetEX = sqlsrv_query($connection, $sqlGetCode);
    $counter = 0;
    while ($rowGetSubscriptioPrice = sqlsrv_fetch_array($sqlGetEX)) {


      $Customer_Phone_Number = $rowGetSubscriptioPrice['Customer_Phone_Number'];
        $customer_Name_For_Order = $rowGetSubscriptioPrice['customer_Name_For_Order'];
                 $Delever_Date = $rowGetSubscriptioPrice['Delever_Date']  ->format('Y/m/d');
              
                 $Customer_Statuse = $rowGetSubscriptioPrice['Customer_Statuse'];
                 $Voucher_Statuse = $rowGetSubscriptioPrice['Voucher_Statuse'];
                 $Darman_Amount = $rowGetSubscriptioPrice['Darman_Amount'];
                 $Allow_Pump = $rowGetSubscriptioPrice['Allow_Pump'];
                 $Pump_Price = $rowGetSubscriptioPrice['Pump_Price'];
                 $Pump_Driver_Name = $rowGetSubscriptioPrice['Pump_Driver_Name'];
                 $VID =$rowGetSubscriptioPrice['VID'];
                   $Note =$rowGetSubscriptioPrice['Note'];
                   $Recivar_Name =$rowGetSubscriptioPrice['Recivar_Name'];
                   $Recivar_Number =$rowGetSubscriptioPrice['Recivar_Number'];
                   $Return_Cment =$rowGetSubscriptioPrice['Return_Cment'];
                   $Delivary_Price =$rowGetSubscriptioPrice['Delivary_Price'];
                   $LocalNote =$rowGetSubscriptioPrice['Local_Note'];
                 $Central =$rowGetSubscriptioPrice['Central'];
                 $Address =$rowGetSubscriptioPrice['Address'];
         $CentralNote =$rowGetSubscriptioPrice['CentralNote'];
                  $Allow_Mkaab =$rowGetSubscriptioPrice['Allow_Mkaab']; 
        if($Central == 'Central1                                          ')
                   {
                       $Central ="1 هەواری  شار";
                   }
                 else if($Central == 'Central2                                          ')
                 {
                     $Central ="سیتەک"; 
                 }
                   else if($Central == 'Central3                                          ')
                 {
                     $Central ="هەوارى شار 2"; 
                 }
                    else if($Central == 'Central4                                          ')
                 {
                     $Central ="هەوارى شار  1  و 2"; 
                 }
                    else if($Central == 'Central5                                          ')
                 {
                     $Central ="قولە رەیسی"; 
                 }
                 else if($Central == 'Central6                                          ')
                 {
                     $Central ="هەوارى شار  1  و 2 و قولە رەسی"; 
                 }
        

        $sqlGet = "SELECT * FROM Voucher_Item WHERE Sment_Type='$Concret_Type' and Voucher_ID = '$VID' ";
        $sqlEX = sqlsrv_query($connection, $sqlGet);
        $rowGet = sqlsrv_fetch_array($sqlEX);
        $Sale_Price = $rowGet['Sale_Price'];
        $Amount = $rowGet['Amount'];
        $Sment_Type = $rowGet['Sment_Type'];

        $sqlGet1 = "SELECT * FROM Item WHERE ID = '$Sment_Type' ";
        $sqlEX1 = sqlsrv_query($connection, $sqlGet1);
        $rowGet1 = sqlsrv_fetch_array($sqlEX1);
        $ItemName = $rowGet1['ItemName'];
 
        

        $sqlGetCodew = "SELECT * FROM Amin_Customer_Info WHERE Phone_Number like '%$Customer_Phone_Number%'  ";
        $sqlGetEXw = sqlsrv_query($connection, $sqlGetCodew);
        $rowGetSubscriptioPricew = sqlsrv_fetch_array($sqlGetEXw);
        $Customer_Name = $rowGetSubscriptioPricew['Customer_Name'];
        $Accountant = $rowGetSubscriptioPricew['Accountant'];
        if ($Customer_Name == null) {
            $sqlGetCodew = "SELECT * FROM Customer_Info WHERE Phone_Number like '%$Customer_Phone_Number%'  ";
            $sqlGetEXw = sqlsrv_query($connection, $sqlGetCodew);
            $rowGetSubscriptioPricew = sqlsrv_fetch_array($sqlGetEXw);
            $Customer_Name = $rowGetSubscriptioPricew['Ful_Name'];
            $Accountant = ' ';

        }

        $counter++;
        if($Amount !=0){
              if ($counter % 2 == 0) {
                         echo "<tr><td > " . $counter . " </td><td  >" . $customer_Name_For_Order . "</td><td>" . $Address . "</td><td>" . $Customer_Phone_Number . "</td><td>" . $Central . "</td><td>" . $ItemName . "</td><td><a href='PrintFromSalesReport.php?Voucher_ID=".$VID."'> " . $Amount . "</a></td><td>" . $Delever_Date . "</td><td>".$Pump_Driver_Name."</td><td>" . $Sale_Price . "</td><td>".$Allow_Pump."</td><td>" . $Note . "</td><td>". $LocalNote."</td><td>". $CentralNote."</td><td>". $Allow_Mkaab."</td><td>". $Voucher_Statuse."</td></tr>";
                     } else {

                         echo "<tr ><td style='background-color: #dddbdc;' > " . $counter . " </td><td style='background-color: #dddbdc;' > " . $customer_Name_For_Order . "</td></td><td style='background-color: #dddbdc;' > " . $Address . "</td><td style='background-color: #dddbdc;' >" . $Customer_Phone_Number . "</td><td style='background-color: #dddbdc;' > " . $Central . "</td><td style='background-color: #dddbdc;' >" . $ItemName . "</td><td style='background-color: #dddbdc;' ><a href='PrintFromSalesReport.php?Voucher_ID=".$VID."'>" . $Amount . "</a></td><td style='background-color: #dddbdc;' >" . $Delever_Date . "</td><td style='background-color: #dddbdc;'>".$Pump_Driver_Name."</td><td style='background-color: #dddbdc;' >" . $Sale_Price . "</td><td style='background-color: #dddbdc;'>".$Allow_Pump."</td><td style='background-color: #dddbdc;' >" . $Note . "</td><td style='background-color: #dddbdc;'>".$LocalNote."</td><td style='background-color: #dddbdc;'>".$CentralNote."</td><td style='background-color: #dddbdc;'>".$Allow_Mkaab."</td><td style='background-color: #dddbdc;'>".$Voucher_Statuse."</td></tr>";

                     }

    }
    

    }

}  // End Else IF

          


             ?>

         </table>


     </div>

 </body>
	
</html>   


