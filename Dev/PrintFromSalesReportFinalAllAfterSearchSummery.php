<?php
//Open DB
include 'Connection.php';

// start Session
session_start();
$UserName=$_SESSION["UserName"];
$FullName=$_SESSION["FullName"];
$Date = date("Y/m/d");



$From_Date = $_SESSION["From_Date"];
$To_Date = $_SESSION["To_Date"];
$Central_Name = $_SESSION['Central_Name'];



//// get car id
//$sqlGetCode = "SELECT * FROM car_info where Transfer_Cost_Print = '$new_Transfer_Cost_Print' ";
//$sqlGetCodeEX =  mysqli_query( $connection, $sqlGetCode );
//$rowGet  = mysqli_fetch_array( $sqlGetCodeEX);
//$Car_Name =$rowGet['Car_Name'];
//$Car_Name =$rowGet['Car_Name'];
//$Car_Name =$rowGet['Car_Name'];
//$Car_Name =$rowGet['Car_Name'];

// Get Data from Balance form
//$Voucher_ID = $_GET['Voucher_ID'];
//$SCID = $_GET['SCID'];

//// get car id
//$sqlGetCode = "SELECT * FROM car_info where Transfer_Cost_Print = '$new_Transfer_Cost_Print' ";
//$sqlGetCodeEX =  mysqli_query( $connection, $sqlGetCode );
//$rowGet  = mysqli_fetch_array( $sqlGetCodeEX);
//$Car_Name =$rowGet['Car_Name'];
//$Car_Name =$rowGet['Car_Name'];
//$Car_Name =$rowGet['Car_Name'];
//$Car_Name =$rowGet['Car_Name'];

?>

<html>
<head>
    <title>کۆنکرێتی بەهادین </title>
    <link rel="icon" href="Icon/titlicon.png" type="image/png">



</head>
    
<body style="font-family: Calibri; font-size: 14px; background-color: white; color: black; " onafterprint="myFunction()" >

<div style=" width: 60%;    " align="left">
<img src="Image/Hemn1-01.png" width="900" height="150">

    <hr size="6" style="background-color: darkslateblue; width:900px;  margin-left: 0px; ">




    <table class="CementInfoTable" border="0"  align="left"  dir="rtl" style=" width: 900px;  ">
             <tr>
            <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;">ژ.</th>
            <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;">کڕیار</th>
                 <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;">ناوى وەرگر</th>
            <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;">ژ.مۆبایل</th>
              <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;">سەنترڵ</th>
                 
                 <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;">ناونیشان</th>
            <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;">جۆر</th>
            <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;">بڕی مەتر</th>
            <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;">بڕی دەرمان</th>
            <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;">نرخی گەیاندن</th>
            <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;">پەمپ</th>
            <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;">چیمەنتۆی گەڕاوە</th>   
<th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;">ڕەوشی چیمەنتۆ </th>  
                 <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;">تێبینی سەنتراڵ</th> 
             </tr>
        
    
    
        
<?php 
        
         if($Central_Name =='0') 
        {
    
$sqlGetCode = "SELECT * FROM Voucher WHERE Voucher_Statuse ='Complete                                          ' and  Delever_Date Between '$From_Date' and '$To_Date'  order by customer_Name_For_Order ASC";
$sqlGetEX = sqlsrv_query($connection, $sqlGetCode);
$counter = 0;
 while ($rowGetSubscriptioPrice = sqlsrv_fetch_array($sqlGetEX)){
     
     $counter++;

$Central = $rowGetSubscriptioPrice['Central'];
$Delever_Date = $rowGetSubscriptioPrice['Delever_Date']->format('d/m/Y');
$Delever_Time = $rowGetSubscriptioPrice['Delever_Time']->format('h:iA');
$Customer_Phone_Number = $rowGetSubscriptioPrice['Customer_Phone_Number'];
     $customer_Name_For_Order = $rowGetSubscriptioPrice['customer_Name_For_Order'];
$Order_Note = $rowGetSubscriptioPrice['Note'];
$Address = $rowGetSubscriptioPrice['Address'];
$Allow_Pump = $rowGetSubscriptioPrice['Allow_Pump'];
$Darman_Amount = $rowGetSubscriptioPrice['Darman_Amount'];
$Voucher_ID=$rowGetSubscriptioPrice['VID'];
     $Recivar_Name=$rowGetSubscriptioPrice['Recivar_Name'];
     $Delivary_Price =$rowGetSubscriptioPrice['Delivary_Price'];
     $Return_Cment =$rowGetSubscriptioPrice['Return_Cment'];
      $CentralNote =$rowGetSubscriptioPrice['CentralNote'];

//$sqlGetCodew = "SELECT * FROM Amin_Customer_Info WHERE Phone_Number like '%$Customer_Phone_Number%'  ";
//$sqlGetEXw = sqlsrv_query($connection, $sqlGetCodew);
//$rowGetSubscriptioPricew = sqlsrv_fetch_array($sqlGetEXw);
//$Customer_Name = $rowGetSubscriptioPricew['Customer_Name'];
//$Accountant = $rowGetSubscriptioPricew['Accountant'];
//
//if ($Customer_Name == null) {
//    $sqlGetCodew = "SELECT * FROM Customer_Info WHERE Phone_Number like '%$Customer_Phone_Number%'  ";
//    $sqlGetEXw = sqlsrv_query($connection, $sqlGetCodew);
//    $rowGetSubscriptioPricew = sqlsrv_fetch_array($sqlGetEXw);
//    $Customer_Name = $rowGetSubscriptioPricew['Ful_Name'];
//    $Accountant = ' ';
//
//}
     
    


$sqlGetCodewm = "SELECT * FROM CentraL_Status WHERE Voucher_ID = '$Voucher_ID'  ";
$sqlGetEXwm = sqlsrv_query($connection, $sqlGetCodewm);
$rowGetSubscriptioPricewm = sqlsrv_fetch_array($sqlGetEXwm);
$Loding_Time = $rowGetSubscriptioPricewm['Loding_Time']->format('H:m:s');
     
     
     
     
     
     $sqlGetCodee = "SELECT * FROM Voucher_Item WHERE Voucher_ID='$Voucher_ID'  ";
        $sqlGetEXe = sqlsrv_query($connection, $sqlGetCodee);
        
        $rowGetSubscriptioPricee = sqlsrv_fetch_array($sqlGetEXe);
           

            $Sment_Type = $rowGetSubscriptioPricee['Sment_Type'];
             $Amount = $rowGetSubscriptioPricee['Amount'];
     

            $sqlGetCodewe = "SELECT * FROM Item WHERE ID='$Sment_Type'  ";
            $sqlGetEXwe = sqlsrv_query($connection, $sqlGetCodewe);
            $rowGetSubscriptioPricewe = sqlsrv_fetch_array($sqlGetEXwe);

            $ItemName = $rowGetSubscriptioPricewe['ItemName'];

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

     
     
     
     
     
      echo "<tr style='border-bottom: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;font-size: 11pt;'>
      <td style=' border-bottom: solid ; border-color: grey; border-width: 0.5px;' > " . $counter . "-</td><td style=' border-bottom: solid ; border-color: grey; border-width: 0.5px;'>" . $customer_Name_For_Order . "</td><td style=' border-bottom: solid ; border-color: grey; border-width: 0.5px;'>" . $Recivar_Name . "</td><td style=' border-bottom: solid ; border-color: grey; border-width: 0.5px;'>" . $Customer_Phone_Number . "</td><td style=' border-bottom: solid ; border-color: grey; border-width: 0.5px;text-align: center;'>" . $Central . "</td><td style=' border-bottom: solid ; border-color: grey; border-width: 0.5px;text-align: center;'>" . $Delever_Date . "</td><td style=' border-bottom: solid ; border-color: grey; border-width: 0.5px;text-align: center;'>" . $Address . "</td><td style=' border-bottom: solid ; border-color: grey; border-width: 0.5px;text-align: center;'>" . $ItemName . "</td><td style=' border-bottom: solid ; border-color: grey; border-width: 0.5px;text-align: center;'>".$Amount." م</td><td style=' border-bottom: solid ; border-color: grey; border-width: 0.5px;text-align: center;'>" . $Darman_Amount . "</td><td style=' border-bottom: solid ; border-color: grey; border-width: 0.5px;text-align: center;'>" . $Delivary_Price . "</td><td style=' border-bottom: solid ; border-color: grey; border-width: 0.5px;text-align: center;'>" . $Allow_Pump . "</td><td style=' border-bottom: solid ; border-color: grey; border-width: 0.5px;text-align: center;'>" . $Return_Cment . "</td><td style=' border-bottom: solid ; border-color: grey; border-width: 0.5px;text-align: center;'>" . $CentralNote . "</td></tr>";
     
      
 }}  
        // -------------------------------------------
      else if($Central_Name !='0') 
    { 
          
        $sqlGetCode = "SELECT * FROM Voucher WHERE Voucher_Statuse ='Complete                                          ' and  Delever_Date Between '$From_Date' and '$To_Date' and  Central like N'%$Central_Name%'  order by customer_Name_For_Order ASC";
$sqlGetEX = sqlsrv_query($connection, $sqlGetCode);
$counter = 0;
 while ($rowGetSubscriptioPrice = sqlsrv_fetch_array($sqlGetEX)){
     
     $counter++;

$Central = $rowGetSubscriptioPrice['Central'];
$Delever_Date = $rowGetSubscriptioPrice['Delever_Date']->format('d/m/Y');
$Delever_Time = $rowGetSubscriptioPrice['Delever_Time']->format('h:iA');
$Customer_Phone_Number = $rowGetSubscriptioPrice['Customer_Phone_Number'];
     $customer_Name_For_Order = $rowGetSubscriptioPrice['customer_Name_For_Order'];
$Order_Note = $rowGetSubscriptioPrice['Note'];
$Address = $rowGetSubscriptioPrice['Address'];
$Allow_Pump = $rowGetSubscriptioPrice['Allow_Pump'];
$Darman_Amount = $rowGetSubscriptioPrice['Darman_Amount'];
$Voucher_ID=$rowGetSubscriptioPrice['VID'];
     $Recivar_Name=$rowGetSubscriptioPrice['Recivar_Name'];
     $Delivary_Price =$rowGetSubscriptioPrice['Delivary_Price'];
     $Return_Cment =$rowGetSubscriptioPrice['Return_Cment'];
      $CentralNote =$rowGetSubscriptioPrice['CentralNote'];

//$sqlGetCodew = "SELECT * FROM Amin_Customer_Info WHERE Phone_Number like '%$Customer_Phone_Number%'  ";
//$sqlGetEXw = sqlsrv_query($connection, $sqlGetCodew);
//$rowGetSubscriptioPricew = sqlsrv_fetch_array($sqlGetEXw);
//$Customer_Name = $rowGetSubscriptioPricew['Customer_Name'];
//$Accountant = $rowGetSubscriptioPricew['Accountant'];
//
//if ($Customer_Name == null) {
//    $sqlGetCodew = "SELECT * FROM Customer_Info WHERE Phone_Number like '%$Customer_Phone_Number%'  ";
//    $sqlGetEXw = sqlsrv_query($connection, $sqlGetCodew);
//    $rowGetSubscriptioPricew = sqlsrv_fetch_array($sqlGetEXw);
//    $Customer_Name = $rowGetSubscriptioPricew['Ful_Name'];
//    $Accountant = ' ';
//
//}
     
    


$sqlGetCodewm = "SELECT * FROM CentraL_Status WHERE Voucher_ID = '$Voucher_ID'  ";
$sqlGetEXwm = sqlsrv_query($connection, $sqlGetCodewm);
$rowGetSubscriptioPricewm = sqlsrv_fetch_array($sqlGetEXwm);
$Loding_Time = $rowGetSubscriptioPricewm['Loding_Time']->format('H:m:s');
     
     
     
     
     
     $sqlGetCodee = "SELECT * FROM Voucher_Item WHERE Voucher_ID='$Voucher_ID'  ";
        $sqlGetEXe = sqlsrv_query($connection, $sqlGetCodee);
        
        $rowGetSubscriptioPricee = sqlsrv_fetch_array($sqlGetEXe);
           

            $Sment_Type = $rowGetSubscriptioPricee['Sment_Type'];
             $Amount = $rowGetSubscriptioPricee['Amount'];
     

            $sqlGetCodewe = "SELECT * FROM Item WHERE ID='$Sment_Type'  ";
            $sqlGetEXwe = sqlsrv_query($connection, $sqlGetCodewe);
            $rowGetSubscriptioPricewe = sqlsrv_fetch_array($sqlGetEXwe);

            $ItemName = $rowGetSubscriptioPricewe['ItemName'];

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

     
     
     
     
      echo "<tr style='border-bottom: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;font-size: 11pt;'>
      <td style=' border-bottom: solid ; border-color: grey; border-width: 0.5px;' > " . $counter . "-</td><td style=' border-bottom: solid ; border-color: grey; border-width: 0.5px;'>" . $customer_Name_For_Order . "</td><td style=' border-bottom: solid ; border-color: grey; border-width: 0.5px;'>" . $Recivar_Name . "</td><td style=' border-bottom: solid ; border-color: grey; border-width: 0.5px;'>" . $Customer_Phone_Number . "</td><td style=' border-bottom: solid ; border-color: grey; border-width: 0.5px;text-align: center;'>" . $Central . "</td><td style=' border-bottom: solid ; border-color: grey; border-width: 0.5px;text-align: center;'>" . $Delever_Date . "</td><td style=' border-bottom: solid ; border-color: grey; border-width: 0.5px;text-align: center;'>" . $Address . "</td><td style=' border-bottom: solid ; border-color: grey; border-width: 0.5px;text-align: center;'>" . $ItemName . "</td><td style=' border-bottom: solid ; border-color: grey; border-width: 0.5px;text-align: center;'>".$Amount." م</td><td style=' border-bottom: solid ; border-color: grey; border-width: 0.5px;text-align: center;'>" . $Darman_Amount . "</td><td style=' border-bottom: solid ; border-color: grey; border-width: 0.5px;text-align: center;'>" . $Delivary_Price . "</td><td style=' border-bottom: solid ; border-color: grey; border-width: 0.5px;text-align: center;'>" . $Allow_Pump . "</td><td style=' border-bottom: solid ; border-color: grey; border-width: 0.5px;text-align: center;'>" . $Return_Cment . "</td><td style=' border-bottom: solid ; border-color: grey; border-width: 0.5px;text-align: center;'>" . $CentralNote . "</td></tr>";

        
        }}        ?>
 
        
        
        
        
    
        </table><br><br>
        
    </div>


<script>


    window.print();

    function myFunction() {

        window.location.href = 'SalesDailyReport.php';
    }



</script>

</body>
</html>
