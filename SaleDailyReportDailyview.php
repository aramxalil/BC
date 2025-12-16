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

 <form   action="SaleDailyReportDailyviewAfterSearch.php"  method="get" >
             <table dir="rtl" align="center" >
                 <tr>
                     <td style="color: black;">لە بەرواری </td><td style="color: black;">تا بەرواری</td>
                 </tr>
                 <tr>
                     <td><input type="date" class="From_Date" name="From_Date" id="From_Date" style="width: 100%; height: 40px;  background-color: #125e17; color: white;" required></td>
                    <td><input type="date" class="To_Date" name="To_Date" id="To_Date" style="width: 100%; height: 40px;  background-color: #125e17; color: white;" required></td>
                 </tr>

                 <tr>
                  <td style="color: black;">ژمارەی مۆبایل</td><td style="color: black;">جۆری کۆنکرێت</td>
                 </tr>
                 <tr>
                     <td ><input type="text" class="Mobile_Number" name="Mobile_Number" id="Mobile_Number" style="width: 100%; height: 40px;  background-color: yellow; color: black;" ></td>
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

                 </tr>

                 <tr>
                    <td><input type="submit" value="گەڕان" class="button" style="padding: 0; margin: 0;"  ></td>
                     <td><input type="button" value="پرینتکردن" class="button"  onclick="window.location.href='DailySalereportDailyveiw.php'" style="padding: 0; margin: 0; margin-left: 45%;"  ></td>
                 </tr>
             </table>
         </form>
                

         
 


         <table class="InfoTable"  dir="rtl" align="center">
             <tr>
             <th>ژمارە</th>
             <th >ناوی کڕیار</th>
                 <th>ژمارەی مۆبایل</th>
                 <th>جۆری کۆنکرێت</th>
                 <th>بڕ</th>
                 <th>نرخی یەک مەتر</th>
                 <th>کۆی فرۆش</th>
                 <th> شۆفێری پەمپ</th>
                 <th> نرخی پەمپ</th>
                 <th>نرخی گەیاندن </th>
                 <th>بەرواری گەیشتن</th>
                 <th>ناوی وەرگر </th>
                 
                 <th>ژمارەی مۆبایلی وەرگر</th>
                 <th>  چیمەنتۆی گەڕاوە</th>
                 <th>تێبینی</th>
                   <th >بەکاردێت بۆ</th>
                 

             </tr>

             <?php

//

             $sqlGetCode = "SELECT * FROM Voucher   WHERE Delever_Date ='$Date' and Delete_date='9999-12-30'";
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
                 $Delever_Date = $rowGetSubscriptioPrice['Delever_Date']  ->format('Y/m/d');
                 $Recivar_Name = $rowGetSubscriptioPrice['Recivar_Name'];
                 $Recivar_Number = $rowGetSubscriptioPrice['Recivar_Number'];
                 $Note = $rowGetSubscriptioPrice['Note'];
                 $Delivary_Price =$rowGetSubscriptioPrice['Delivary_Price'];
                 $Return_Cment =$rowGetSubscriptioPrice['Return_Cment'];
                    $SmentFor = $rowGetSubscriptioPrice['SmentFor'];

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
                     if ($counter % 2 == 0) {
                         echo "<tr><td > " . $counter . " </td><td>" . $Customer_Name . "</td><td>" . $Customer_Phone_Number . "</td><td>" . $ItemName . "</td><td>" . $Amount . "</td><td>" . $Sale_Price . "</td><td>" . $Final_Total . "$</td><td>".$Pump_Driver_Name."</td><td>" . $Pump_Price . "</td><td>" . $Delivary_Price . "</td><td>" . $Delever_Date . "</td><td>" . $Recivar_Name . "</td><td>" . $Recivar_Number . "</td><td>" . $Return_Cment . "</td><td>" . $Note . "</td><td>" . $SmentFor . "</td></tr>";
                    
                     } else {

                         echo "<tr ><td style='background-color: #dddbdc;' > " . $counter . " </td><td style='background-color: #dddbdc;' > " . $Customer_Name . "</td><td style='background-color: #dddbdc;' >" . $Customer_Phone_Number . "</td><td style='background-color: #dddbdc;' >" . $ItemName . "</td><td style='background-color: #dddbdc;' >" . $Amount . "</td><td style='background-color: #dddbdc;' >" . $Sale_Price . "</td><td style='background-color: #dddbdc;' >" . $Final_Total . "$</td><td style='background-color: #dddbdc;'>".$Pump_Driver_Name."</td><td style='background-color: #dddbdc;' >" . $Pump_Price . "</td><td style='background-color: #dddbdc;' >" . $Delivary_Price . "</td><td style='background-color: #dddbdc;'>" . $Delever_Date . "</td><td style='background-color: #dddbdc;'>" . $Recivar_Name . "</td><td style='background-color: #dddbdc;'>" . $Recivar_Number . "</td><td style='background-color: #dddbdc;'>" . $Return_Cment . "</td><td style='background-color: #dddbdc;' >" . $Note . "</td><td style='background-color: #dddbdc;' >" . $SmentFor . "</td></tr>";

                     }

             }

             ?>

         </table>
         <br><br>

         <table class="InfoTable"  dir="rtl" align="center">
             <tr>
             <th>ژمارە</th>
       
             
                
                 
                 <th>جۆری کۆنکرێت</th>
                 
                 <th>بڕی مەتر</th>
                 
                <th>بەرواری </th>
                 
                 
                 
                

             </tr>

             <?php

//
             


             

                 $sqlGet = "SELECT Item.ItemName,sum(Voucher_Item.Amount) as newAmount,Voucher_Item.Sment_Type, Voucher_Item.Delever_Date FROM Item LEFT JOIN Voucher_Item ON Voucher_Item.Sment_Type=Item.ID  and Voucher_Item.Delever_Date = '$Date' and Voucher_Item.Voucher_Status=N'Complete' GROUP BY Item.ItemName,Voucher_Item.Sment_Type,Voucher_Item.Delever_Date ";
                 $sqlEX =  sqlsrv_query ( $connection, $sqlGet );
                 $counter=0;
                 $total_Amount=0;
                 while($rowGet  = sqlsrv_fetch_array( $sqlEX)) {
                 
                 $Amount =$rowGet['newAmount'];
                 $Sment_Type =$rowGet['Sment_Type'];
               

//                 $sqlGet1 = "SELECT * FROM Item WHERE ID = '$Sment_Type' ";
//                 $sqlEX1 =  sqlsrv_query ( $connection, $sqlGet1 );
//                 $rowGet1  = sqlsrv_fetch_array( $sqlEX1);
                 $ItemName =$rowGet['ItemName'];
                 
               if($Amount != null){
               
                   $Delever_Date =$rowGet['Delever_Date']->format('Y/m/d');

                     $counter++;
                     
                     if ($counter % 2 == 0) {
                         echo "<tr><td > " . $counter . " </td><td>" . $ItemName . "</td><td>" . $Amount . "</td><td>" . $Delever_Date . "</td></tr>";
                     } else {

                         echo "<tr ><td style='background-color: #dddbdc;' > " . $counter . " </td><td style='background-color: #dddbdc;' >" . $ItemName . "</td><td style='background-color: #dddbdc;' >" . $Amount . "</td><td style='background-color: #dddbdc;' >" . $Delever_Date . "</td></tr>";

                     }
               }
                
               $total_Amount = $total_Amount + $Amount;
            }
             
            echo "<tr ><td style='background-color: #dddbdc;' > کۆی گشتی </td><td style='background-color: #dddbdc;'  colspan='3'>" . $total_Amount . "</td></tr>";

             ?>

         </table>


         <br><br>

     </div>

 </body>
	
</html>   


