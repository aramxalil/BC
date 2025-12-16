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
$Mobile_Number = $_GET['Mobile_Number'];
$Concret_Type = $_GET['Concret_Type'];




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

<div style=" width: 100%;   " align="left">
<img src="Image/Hemn1-01.png" width="900" height="150">

    <hr size="6" style="background-color: darkslateblue; width:900px;  margin-left: 0px; ">


    <br>
<strong style="font-size: 18px; direction: rtl;font-family:nrt;  margin-left: 65%; " >ڕاپۆرتی فرۆشی ڕۆژانە</strong>
    <strong style="font-size: 18px; direction: rtl;font-family:nrt; " >بەروار: <?php echo $From_Date ."  ". $To_Date; ?>  </strong>
    <br>
 <table class="InfoTable"  dir="rtl" align="center">
     <br>
             <tr>
             <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;">ژ</th>
             <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;" >ناوی کڕیار</th>
                 <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;">ژمارەی مۆبایل</th>
                 <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;">جۆری کۆنکرێت</th>
                 <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;">بڕ</th>
                 <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;">نرخی یەک مەتر</th>
                 <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;">نرخی گەیاندن</th>
                 <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;">کۆی فرۆش</th>
                 <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;"> شۆفێری پەمپ</th>
                 <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;"> نرخی پەمپ</th>
                 <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;">  چیمەنتۆی گەڕاوە</th>
                 <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;">   ناوی وەرگر</th>
                 <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;">تێبینی</th>
                   <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;">بەکاردێت بۆ</th>
                 

             </tr>

             <?php

//
     if($Mobile_Number == null && $Concret_Type == '0' )
{

             $sqlGetCode = "SELECT * FROM Voucher   WHERE    Delever_Date between '$From_Date' and '$To_Date' and Delete_date='9999-12-30' ";
             $sqlGetEX =  sqlsrv_query ( $connection, $sqlGetCode );
             $counter=0;
             while ($rowGetSubscriptioPrice  = sqlsrv_fetch_array( $sqlGetEX)){

                 $Customer_Phone_Number = $rowGetSubscriptioPrice['Customer_Phone_Number'];
                 $Delever_Date = $rowGetSubscriptioPrice['Delever_Date']  ->format('Y/m/d');
                 
                 $Customer_Statuse = $rowGetSubscriptioPrice['Customer_Statuse'];
                 $Voucher_Statuse = $rowGetSubscriptioPrice['Voucher_Statuse'];
                 $Darman_Amount = $rowGetSubscriptioPrice['Darman_Amount'];
                 $Allow_Pump = $rowGetSubscriptioPrice['Allow_Pump'];
                 $VID =$rowGetSubscriptioPrice['VID'];
                 $Pump_Driver_Name = $rowGetSubscriptioPrice['Pump_Driver_Name'];
                 $Pump_Price = $rowGetSubscriptioPrice['Pump_Price'];
                 $Note = $rowGetSubscriptioPrice['Note'];
                 $SmentFor = $rowGetSubscriptioPrice['SmentFor'];
                 $Delivary_Price =$rowGetSubscriptioPrice['Delivary_Price'];
                 $Return_Cment =$rowGetSubscriptioPrice['Return_Cment'];
                 $Recivar_Name = $rowGetSubscriptioPrice['Recivar_Name'];

                 $sqlGet = "SELECT * FROM Voucher_Item WHERE Voucher_ID = '$VID' ";
                 $sqlEX =  sqlsrv_query ( $connection, $sqlGet );
                 $rowGet  = sqlsrv_fetch_array( $sqlEX);
                 $Sale_Price =$rowGet['Sale_Price'];
                 $Amount =$rowGet['Amount'];
                 $Sment_Type =$rowGet['Sment_Type'];

                 $sqlGet1 = "SELECT * FROM Item WHERE ID = '$Sment_Type' ";
                 $sqlEX1 =  sqlsrv_query ( $connection, $sqlGet1 );
                 $rowGet1  = sqlsrv_fetch_array( $sqlEX1);
                 $ItemName =$rowGet1['ItemName'];
                 
               
                    $Final_Total = ($Sale_Price * $Amount) + $Pump_Price;
                 


                 $sqlGetCodew = "SELECT * FROM Amin_Customer_Info WHERE Phone_Number like '%$Customer_Phone_Number%'  ";
                 $sqlGetEXw =  sqlsrv_query ( $connection, $sqlGetCodew );
                 $rowGetSubscriptioPricew  = sqlsrv_fetch_array( $sqlGetEXw);
                 $Customer_Name = $rowGetSubscriptioPricew['Customer_Name'];
                
                 $Accountant = $rowGetSubscriptioPricew['Accountant'];
                 if($Customer_Name == null){
                     $sqlGetCodew = "SELECT * FROM Customer_Info WHERE Phone_Number like '%$Customer_Phone_Number%'  ";
                     $sqlGetEXw =  sqlsrv_query ( $connection, $sqlGetCodew );
                     $rowGetSubscriptioPricew  = sqlsrv_fetch_array( $sqlGetEXw);
                     $Customer_Name = $rowGetSubscriptioPricew['Ful_Name'];
                     $Accountant=' ';

                 }

                     $counter++;
                    
                         echo "<tr><td align='center' style='font-size: 12pt;font-family:nrt;'> " . $counter . " </td><td align='right' style='font-size: 12pt;font-family:nrt;'  >" . $Customer_Name . "</td><td align='center' style='font-size: 12pt;font-family:nrt;'>" . $Customer_Phone_Number . "</td><td align='center' style='font-size: 12pt;font-family:nrt;'>" . $ItemName . "</td><td align='center' style='font-size: 12pt;font-family:nrt;'>" . $Amount . "</td><td align='center' style='font-size: 12pt;font-family:nrt;'>" . $Sale_Price . "</td><td align='center' style='font-size: 12pt;font-family:nrt;'>" . $Delivary_Price . "$</td><td align='center' style='font-size: 12pt;font-family:nrt;'>" . $Final_Total . "$</td><td align='center' style='font-size: 12pt;font-family:nrt;'>".$Pump_Driver_Name."</td><td align='center' style='font-size: 12pt;font-family:nrt;'>" . $Pump_Price . "</td><td align='center' style='font-size: 12pt;font-family:nrt;'>" . $Return_Cment . "</td><td align='center' style='font-size: 12pt;font-family:nrt;'>" . $Recivar_Name . "</td><td align='center' style='font-size: 12pt;font-family:nrt;'>" . $Note . "</td><td align='center' style='font-size: 12pt;font-family:nrt;'>" . $SmentFor . "</td></tr>";
                    
                     

             }
     }
     else if ($Concret_Type != '0' )
             {
         
            $sqlGetCode = "SELECT * FROM Voucher   WHERE    Delever_Date between '$From_Date' and '$To_Date' and Delete_date='9999-12-30' ";
             $sqlGetEX =  sqlsrv_query ( $connection, $sqlGetCode );
             $counter=0;
             while ($rowGetSubscriptioPrice  = sqlsrv_fetch_array( $sqlGetEX)){

                 $Customer_Phone_Number = $rowGetSubscriptioPrice['Customer_Phone_Number'];
                 $Delever_Date = $rowGetSubscriptioPrice['Delever_Date']  ->format('Y/m/d');
                 
                 $Customer_Statuse = $rowGetSubscriptioPrice['Customer_Statuse'];
                 $Voucher_Statuse = $rowGetSubscriptioPrice['Voucher_Statuse'];
                 $Darman_Amount = $rowGetSubscriptioPrice['Darman_Amount'];
                 $Allow_Pump = $rowGetSubscriptioPrice['Allow_Pump'];
                 $VID =$rowGetSubscriptioPrice['VID'];
                 $Pump_Driver_Name = $rowGetSubscriptioPrice['Pump_Driver_Name'];
                 $Pump_Price = $rowGetSubscriptioPrice['Pump_Price'];
                 $Note = $rowGetSubscriptioPrice['Note'];
                 $SmentFor = $rowGetSubscriptioPrice['SmentFor'];
                 $Delivary_Price =$rowGetSubscriptioPrice['Delivary_Price'];
                 $Return_Cment =$rowGetSubscriptioPrice['Return_Cment'];
                 $Recivar_Name = $rowGetSubscriptioPrice['Recivar_Name'];

                 $sqlGet = "SELECT * FROM Voucher_Item WHERE Voucher_ID = '$VID' and Sment_Type= '$Concret_Type' ";
                 $sqlEX =  sqlsrv_query ( $connection, $sqlGet );
                 $rowGet  = sqlsrv_fetch_array( $sqlEX);
                 $Sale_Price =$rowGet['Sale_Price'];
                 $Amount =$rowGet['Amount'];
                 $Sment_Type =$rowGet['Sment_Type'];

                 $sqlGet1 = "SELECT * FROM Item WHERE ID = '$Sment_Type' ";
                 $sqlEX1 =  sqlsrv_query ( $connection, $sqlGet1 );
                 $rowGet1  = sqlsrv_fetch_array( $sqlEX1);
                 $ItemName =$rowGet1['ItemName'];
                 
               
                    $Final_Total = ($Sale_Price * $Amount) + $Pump_Price;
                 


                 $sqlGetCodew = "SELECT * FROM Amin_Customer_Info WHERE Phone_Number like '%$Customer_Phone_Number%'  ";
                 $sqlGetEXw =  sqlsrv_query ( $connection, $sqlGetCodew );
                 $rowGetSubscriptioPricew  = sqlsrv_fetch_array( $sqlGetEXw);
                 $Customer_Name = $rowGetSubscriptioPricew['Customer_Name'];
                
                 $Accountant = $rowGetSubscriptioPricew['Accountant'];
                 if($Customer_Name == null){
                     $sqlGetCodew = "SELECT * FROM Customer_Info WHERE Phone_Number like '%$Customer_Phone_Number%'  ";
                     $sqlGetEXw =  sqlsrv_query ( $connection, $sqlGetCodew );
                     $rowGetSubscriptioPricew  = sqlsrv_fetch_array( $sqlGetEXw);
                     $Customer_Name = $rowGetSubscriptioPricew['Ful_Name'];
                     $Accountant=' ';

                 }

                     $counter++;
                    
                     echo "<tr><td align='center' style='font-size: 12pt;font-family:nrt;'> " . $counter . " </td><td align='right' style='font-size: 12pt;font-family:nrt;'  >" . $Customer_Name . "</td><td align='center' style='font-size: 12pt;font-family:nrt;'>" . $Customer_Phone_Number . "</td><td align='center' style='font-size: 12pt;font-family:nrt;'>" . $ItemName . "</td><td align='center' style='font-size: 12pt;font-family:nrt;'>" . $Amount . "</td><td align='center' style='font-size: 12pt;font-family:nrt;'>" . $Sale_Price . "</td><td align='center' style='font-size: 12pt;font-family:nrt;'>" . $Delivary_Price . "$</td><td align='center' style='font-size: 12pt;font-family:nrt;'>" . $Final_Total . "$</td><td align='center' style='font-size: 12pt;font-family:nrt;'>".$Pump_Driver_Name."</td><td align='center' style='font-size: 12pt;font-family:nrt;'>" . $Pump_Price . "</td><td align='center' style='font-size: 12pt;font-family:nrt;'>" . $Return_Cment . "</td><td align='center' style='font-size: 12pt;font-family:nrt;'>" . $Recivar_Name . "</td><td align='center' style='font-size: 12pt;font-family:nrt;'>" . $Note . "</td><td align='center' style='font-size: 12pt;font-family:nrt;'>" . $SmentFor . "</td></tr>";
                    
                     

             }
         
     }
      else
             {
           $sqlGetCode = "SELECT * FROM Voucher   WHERE  Customer_Phone_Number = '$Mobile_Number' and   Delever_Date between '$From_Date' and '$To_Date' and Delete_date='9999-12-30' ";
             $sqlGetEX =  sqlsrv_query ( $connection, $sqlGetCode );
             $counter=0;
             while ($rowGetSubscriptioPrice  = sqlsrv_fetch_array( $sqlGetEX)){

                 $Customer_Phone_Number = $rowGetSubscriptioPrice['Customer_Phone_Number'];
                 $Delever_Date = $rowGetSubscriptioPrice['Delever_Date']  ->format('Y/m/d');
                 
                 $Customer_Statuse = $rowGetSubscriptioPrice['Customer_Statuse'];
                 $Voucher_Statuse = $rowGetSubscriptioPrice['Voucher_Statuse'];
                 $Darman_Amount = $rowGetSubscriptioPrice['Darman_Amount'];
                 $Allow_Pump = $rowGetSubscriptioPrice['Allow_Pump'];
                 $VID =$rowGetSubscriptioPrice['VID'];
                 $Pump_Driver_Name = $rowGetSubscriptioPrice['Pump_Driver_Name'];
                 $Pump_Price = $rowGetSubscriptioPrice['Pump_Price'];
                 $Note = $rowGetSubscriptioPrice['Note'];
                 $SmentFor = $rowGetSubscriptioPrice['SmentFor'];
                 $Delivary_Price =$rowGetSubscriptioPrice['Delivary_Price'];
                 $Return_Cment =$rowGetSubscriptioPrice['Return_Cment'];
                 $Recivar_Name = $rowGetSubscriptioPrice['Recivar_Name'];

                 $sqlGet = "SELECT * FROM Voucher_Item WHERE Voucher_ID = '$VID' and Sment_Type= '$Concret_Type' ";
                 $sqlEX =  sqlsrv_query ( $connection, $sqlGet );
                 $rowGet  = sqlsrv_fetch_array( $sqlEX);
                 $Sale_Price =$rowGet['Sale_Price'];
                 $Amount =$rowGet['Amount'];
                 $Sment_Type =$rowGet['Sment_Type'];

                 $sqlGet1 = "SELECT * FROM Item WHERE ID = '$Sment_Type' ";
                 $sqlEX1 =  sqlsrv_query ( $connection, $sqlGet1 );
                 $rowGet1  = sqlsrv_fetch_array( $sqlEX1);
                 $ItemName =$rowGet1['ItemName'];
                 
               
                    $Final_Total = ($Sale_Price * $Amount) + $Pump_Price;
                 


                 $sqlGetCodew = "SELECT * FROM Amin_Customer_Info WHERE Phone_Number like '%$Customer_Phone_Number%'  ";
                 $sqlGetEXw =  sqlsrv_query ( $connection, $sqlGetCodew );
                 $rowGetSubscriptioPricew  = sqlsrv_fetch_array( $sqlGetEXw);
                 $Customer_Name = $rowGetSubscriptioPricew['Customer_Name'];
                
                 $Accountant = $rowGetSubscriptioPricew['Accountant'];
                 if($Customer_Name == null){
                     $sqlGetCodew = "SELECT * FROM Customer_Info WHERE Phone_Number like '%$Customer_Phone_Number%'  ";
                     $sqlGetEXw =  sqlsrv_query ( $connection, $sqlGetCodew );
                     $rowGetSubscriptioPricew  = sqlsrv_fetch_array( $sqlGetEXw);
                     $Customer_Name = $rowGetSubscriptioPricew['Ful_Name'];
                     $Accountant=' ';

                 }

                     $counter++;
                    
                     echo "<tr><td align='center' style='font-size: 12pt;font-family:nrt;'> " . $counter . " </td><td align='right' style='font-size: 12pt;font-family:nrt;'  >" . $Customer_Name . "</td><td align='center' style='font-size: 12pt;font-family:nrt;'>" . $Customer_Phone_Number . "</td><td align='center' style='font-size: 12pt;font-family:nrt;'>" . $ItemName . "</td><td align='center' style='font-size: 12pt;font-family:nrt;'>" . $Amount . "</td><td align='center' style='font-size: 12pt;font-family:nrt;'>" . $Sale_Price . "</td><td align='center' style='font-size: 12pt;font-family:nrt;'>" . $Delivary_Price . "$</td><td align='center' style='font-size: 12pt;font-family:nrt;'>" . $Final_Total . "$</td><td align='center' style='font-size: 12pt;font-family:nrt;'>".$Pump_Driver_Name."</td><td align='center' style='font-size: 12pt;font-family:nrt;'>" . $Pump_Price . "</td><td align='center' style='font-size: 12pt;font-family:nrt;'>" . $Return_Cment . "</td><td align='center' style='font-size: 12pt;font-family:nrt;'>" . $Recivar_Name . "</td><td align='center' style='font-size: 12pt;font-family:nrt;'>" . $Note . "</td><td align='center' style='font-size: 12pt;font-family:nrt;'>" . $SmentFor . "</td></tr>";
                    
                     

             }
      }
             ?>

         </table>


     </div>
<script>


    window.print();

    function myFunction() {

        window.location.href = 'main.php';
    }



</script>


</body>
</html>
