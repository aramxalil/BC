<?php
//Open DB
include 'Connection.php';

// start Session
session_start();
$UserName=$_SESSION["UserName"];
$FullName=$_SESSION["FullName"];
$Date = date("Y/m/d");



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
         <legend class="titleform" >ڕاپۆرتی فرۆش</legend>

         <form   action="SalesDailyReportAfterSearch.php"  method="get" >
             <table dir="rtl" align="center" >
                 <tr>
                     <td style="color: black;">لە بەرواری </td><td style="color: black;">تا بەرواری</td>
                 </tr>
                 <tr>
                     <td><input type="date" class="From_Date" name="From_Date" id="From_Date" style="width: 100%; height: 40px;  background-color: #125e17; color: white;" required></td>
                    <td><input type="date" class="To_Date" name="To_Date" id="To_Date" style="width: 100%; height: 40px;  background-color: #125e17; color: white;" required></td>
                 </tr>

                 <tr>
                 <td style="color: black;">جۆری کۆنکرێت</td><td style="color: black;">سەنتراڵ</td>
                 </tr>
                 <tr>
                  
                     <td>
                         <select name="Concret_Type" class="Concret_Type" style="width: 100%; height: auto;  background-color: yellow; color: black;">
                             <option value='0'>-----هەڵبژاردن-----</option>
                             <?php
                             // Get Information form DB
                             $sql = "SELECT * FROM Item";

                             $stmt = sqlsrv_query( $connection, $sql );

                             while( $row = sqlsrv_fetch_array( $stmt) ) {
                                 $val=$row['ItemName'];
                                 $ID=$row['ID'];

                                 echo "<option value='$ID'>$val</option>";
                             }
                             ?>
                         </select>
                     </td>
                      <td>
                         <select name="Central_Name" class="Central_Name" style="width: 100%; height: auto;  background-color: yellow; color: black;">
                            <option value='0'>-----هەڵبژاردن-----</option>
                            <option value="Central1">1 هەواری  شار</option>
                             <option value="Central2">سیتەک</option>
                             <option value="Central3">هەوارى شار 2</option>
                             <option value="Central4">هەوارى شار  1  و 2</option>
                             <option value="Central5">قولە رەیسی</option>
                             <option value="Central6"> هەوارى شار  1  و 2 و قولە رەسی</option>
                         </select>
                     </td>

                 </tr>

                 <tr>
                    <td><input type="submit" value="گەڕان" class="button" style="padding: 0; margin: 0;"  ></td>
                     <td><input type="button" value="پرینتکردن" class="button"  onclick="window.location.href='PrintFromSalesReportFinalAll.php'" style="padding: 0; margin: 0;"  ></td>
                 </tr>
             </table>
         </form>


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

//

             $sqlGetCode = "SELECT * FROM Voucher   WHERE Delever_Date ='$Date' and Delete_Statuse ='No                                                '";
             $sqlGetEX =  sqlsrv_query ( $connection, $sqlGetCode );
             $counter=0;
             while ($rowGetSubscriptioPrice  = sqlsrv_fetch_array( $sqlGetEX)){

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

                 // مەرجی نەبونی پەمپ سفر دەرنەچێت

if($Allow_Pump == "نییە                                              ")
{
    $Pump_Driver_Name="نیە";
}
                 
                 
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
                 


//                 $sqlGetCodew = "SELECT * FROM Amin_Customer_Info WHERE Phone_Number like '%$Customer_Phone_Number%'  ";
//                 $sqlGetEXw =  sqlsrv_query ( $connection, $sqlGetCodew );
//                 $rowGetSubscriptioPricew  = sqlsrv_fetch_array( $sqlGetEXw);
//                 $Customer_Name = $rowGetSubscriptioPricew['Customer_Name'];
//                
//                 $Accountant = $rowGetSubscriptioPricew['Accountant'];
//                 if($Customer_Name == null){
//                     $sqlGetCodew = "SELECT * FROM Customer_Info WHERE Phone_Number like '%$Customer_Phone_Number%'  ";
//                     $sqlGetEXw =  sqlsrv_query ( $connection, $sqlGetCodew );
//                     $rowGetSubscriptioPricew  = sqlsrv_fetch_array( $sqlGetEXw);
//                     $Customer_Name = $rowGetSubscriptioPricew['Ful_Name'];
//                     $Accountant=' ';
//
//                 }

                     $counter++;
                     if ($counter % 2 == 0) {
                         echo "<tr><td > " . $counter . " </td><td  >" . $customer_Name_For_Order . "</td><td>" . $Address . "</td><td>" . $Customer_Phone_Number . "</td><td>" . $Central . "</td><td>" . $ItemName . "</td><td><a href='PrintFromSalesReport.php?Voucher_ID=".$VID."'> " . $Amount . "</a></td><td>" . $Delever_Date . "</td><td>".$Pump_Driver_Name."</td><td>" . $Sale_Price . "</td><td>".$Allow_Pump."</td><td>" . $Note . "</td><td>". $LocalNote."</td><td>". $CentralNote."</td><td>". $Allow_Mkaab."</td><td>". $Voucher_Statuse."</td></tr>";
                     } else {

                         echo "<tr ><td style='background-color: #dddbdc;' > " . $counter . " </td><td style='background-color: #dddbdc;' > " . $customer_Name_For_Order . "</td></td><td style='background-color: #dddbdc;' > " . $Address . "</td><td style='background-color: #dddbdc;' >" . $Customer_Phone_Number . "</td><td style='background-color: #dddbdc;' > " . $Central . "</td><td style='background-color: #dddbdc;' >" . $ItemName . "</td><td style='background-color: #dddbdc;' ><a href='PrintFromSalesReport.php?Voucher_ID=".$VID."'>" . $Amount . "</a></td><td style='background-color: #dddbdc;' >" . $Delever_Date . "</td><td style='background-color: #dddbdc;'>".$Pump_Driver_Name."</td><td style='background-color: #dddbdc;' >" . $Sale_Price . "</td><td style='background-color: #dddbdc;'>".$Allow_Pump."</td><td style='background-color: #dddbdc;' >" . $Note . "</td><td style='background-color: #dddbdc;'>".$LocalNote."</td><td style='background-color: #dddbdc;'>".$CentralNote."</td><td style='background-color: #dddbdc;'>".$Allow_Mkaab."</td><td style='background-color: #dddbdc;'>".$Voucher_Statuse."</td></tr>";

                     }

             }

             ?>

         </table>


     </div>

 </body>
	
</html>   


