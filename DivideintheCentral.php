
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
</html>
<?php
//Open DB
include 'Connection.php';

// start Session
session_start();
$UserName=$_SESSION["UserName"];
$FullName=$_SESSION["FullName"];
$Date = date("Y/m/d");
// Get Data from Balance form
$Voucher_ID = $_GET['Voucher_ID'];




//// get car id
//$sqlGetCode = "SELECT * FROM car_info where Transfer_Cost_Print = '$new_Transfer_Cost_Print' ";
//$sqlGetCodeEX =  mysqli_query( $connection, $sqlGetCode );
//$rowGet  = mysqli_fetch_array( $sqlGetCodeEX);
//$Car_Name =$rowGet['Car_Name'];
//$Car_Name =$rowGet['Car_Name'];
//$Car_Name =$rowGet['Car_Name'];
//$Car_Name =$rowGet['Car_Name'];


$sqlGetCode = "SELECT * FROM Voucher WHERE VID='$Voucher_ID'  ";
$sqlGetEX = sqlsrv_query($connection, $sqlGetCode);
$counter = 0;
$rowGetSubscriptioPrice = sqlsrv_fetch_array($sqlGetEX);

$Central = $rowGetSubscriptioPrice['Central'];
$Delever_Date = $rowGetSubscriptioPrice['Delever_Date']->format('Y/m/d');
$Delever_Time = $rowGetSubscriptioPrice['Delever_Time']->format('H:i:s');
$Customer_Phone_Number = $rowGetSubscriptioPrice['Customer_Phone_Number'];
   $customer_Name_For_Order = $rowGetSubscriptioPrice['customer_Name_For_Order'];
$Darman_Amount = $rowGetSubscriptioPrice['Darman_Amount'];
$Address = $rowGetSubscriptioPrice['Address'];
$CentralNote = $rowGetSubscriptioPrice['CentralNote'];




// $sqlGetCodew = "SELECT * FROM Amin_Customer_Info WHERE Phone_Number like '%$Customer_Phone_Number%'  ";
//        $sqlGetEXw = sqlsrv_query($connection, $sqlGetCodew);
//        $rowGetSubscriptioPricew = sqlsrv_fetch_array($sqlGetEXw);
//        $Customer_Name = $rowGetSubscriptioPricew['Customer_Name'];
//       
//
//        if ($Customer_Name == null) {
//            $sqlGetCodew = "SELECT * FROM Customer_Info WHERE Phone_Number like '%$Customer_Phone_Number%'  ";
//            $sqlGetEXw = sqlsrv_query($connection, $sqlGetCodew);
//            $rowGetSubscriptioPricew = sqlsrv_fetch_array($sqlGetEXw);
//            $Customer_Name = $rowGetSubscriptioPricew['Ful_Name'];
//            
//
//        }


$sqlGetCodewm = "SELECT * FROM CentraL_Status WHERE Voucher_ID = '$Voucher_ID'  ";
$sqlGetEXwm = sqlsrv_query($connection, $sqlGetCodewm);
$rowGetSubscriptioPricewm = sqlsrv_fetch_array($sqlGetEXwm);
$Loding_Time = $rowGetSubscriptioPricewm['Loding_Time']->format('H:i:s');




?>

<html>
	<head>
        <title>کۆمپانیای ‌بەهادین</title>

        <link rel="icon" href="Icon/titlicon.png" type="image/png">
        <link   href="Css/General.CSS" rel="stylesheet" type="text/css">


        <link   href="Css/City.CSS" rel="stylesheet" type="text/css">

        <link   href="Css/sweetalert.css" rel="stylesheet" type="text/css">
        <script src="JS/sweetalert.min.js"></script>

        <script src="Js/jquery-1.10.2.js"></script>
        <script src="Js/jquery-ui-1.10.4.custom.min.js" type="text/livescript"></script>

        <style>
            input[type=text], input[type=number], textarea, input[type=date], input[type=time] {
                padding: 9px 32px;
                background-color: white;
            }
        </style>
    </head>
	 
	 <body >
     <!--Header Page for All page-->
   <div class="header" >
       <a href="Logout.php"  ><img src="Icon/logout.png" class="Logout" title="Logout"> </a>
       <a href="Central.php" > &nbsp;&nbsp;&nbsp;<img src="Icon/home.png" class="Logout" title="Home"></a>
       <h3 class="CompanyName">کۆنکرێتی بەهادین</h3>
       <h3 class="UserName"><?php  echo  $FullName; ?></h3>
   </div>



     <div class="Menu" style="width: 98%;">

         <pre dir="rtl" style="font-size: 20px; text-align:center; color: white;font-family:'NRT'">زانیاریی کۆنکرێتی داواکراو</pre>

         <table class="InfoTable" align="center"  dir="rtl" style=" width: 80%;">
             <tr>
                 <th style="background-color: #ff8406;">ژمارە</th>
                 <th style="background-color: #ff8406;">کڕیار</th>
                 <th style="background-color: #ff8406;">ناونیشان</th>
                 <th style="background-color: #ff8406;">جۆرى کۆنکرێت</th>
                 <th style="background-color: #ff8406;">بڕ بە مەتر</th>
                 <th style="background-color: #ff8406;">بڕی دەرمان م٣</th>
                 <th style="background-color: #ff8406;">تێبینی سەنتراڵ</th>
                 

             </tr>

             <?php

             $sqlGetCode = "SELECT * FROM Voucher_Item WHERE Voucher_ID='$Voucher_ID'  ";
             $sqlGetEX = sqlsrv_query($connection, $sqlGetCode);
             $counter = 0;
             while ($rowGetSubscriptioPrice = sqlsrv_fetch_array($sqlGetEX)) {
                 $counter++;

                 $Sment_Type = $rowGetSubscriptioPrice['Sment_Type'];
                 $Amount = $rowGetSubscriptioPrice['Amount'];

                 $sqlGetCodew = "SELECT * FROM Item WHERE ID='$Sment_Type'  ";
                 $sqlGetEXw = sqlsrv_query($connection, $sqlGetCodew);
                 $rowGetSubscriptioPricew = sqlsrv_fetch_array($sqlGetEXw);

                 $ItemName = $rowGetSubscriptioPricew['ItemName'];


                 if ($counter % 2 == 0) {
                     echo "<tr><td  > " . $counter . " </td><td  > " .  $customer_Name_For_Order . " </td><td  > " . $Address . " </td><td> " . $ItemName . "</td><td>" . $Amount . " مەتر</td></tr>";
                     
                     
                 } else {

                     echo "<tr ><td style='background-color: #dddbdc;font-family:NRT' > " . $counter . " </td><td style='background-color: #dddbdc;font-family:NRT' > " .  $customer_Name_For_Order . " </td><td style='background-color: #dddbdc;font-family:NRT' > " . $Address . " </td><td style='background-color: #dddbdc;font-family:NRT' > " . $ItemName . "</td><td style='background-color: #dddbdc;font-family:NRT' >" . $Amount . "مەتر</td><td style='background-color: #dddbdc;font-family:NRT' > " . $Darman_Amount . "</td><td style='background-color: #dddbdc;font-family:NRT' > " . $CentralNote . "</td></tr>";

                 }


             }


             ?>

         </table>
         
         
         <input type="text" class="Amount" name="Amount" value="<?php echo $Amount;?>" style="width: 0%; margin: 0px; padding: 0px; background-color: #0d3849; color: #0d3849; border: none;font-family:NRT " readonly>
<br>
         <table align="center" dir="rtl" style=" width: 80%; color: white; ">
             <tr>
                 <td style='font-family:NRT;text-align:center'>ژمارەی میکسەر</td>
                 <td style='font-family:NRT;text-align:center'>ناوی شۆفێر</td>
                 <td style='font-family:NRT;text-align:center'>بڕی کۆنکرێتى بارکراو</td>
                 <td style='font-family:NRT;text-align:center'>بەروار بارکردن</td>
                 <td style='font-family:NRT;text-align:center'>کاتی بارکردن</td>
                 <br>
             </tr>
             <tr>
                 <td ><input type="text" class="Mixer_Number" name="Mixer_Number"  style="width: 100%; " required></td>
                 
                 <td >  <select class="Driver_Name" name="Driver_Name" style="width: 100%; height: 40px; margin: 0; padding: 0; background-color: white;">
                             <option value='0'>--هەڵبژاردن--</option>
                             <?php
                             //Open DB



                             // Get Information form DB
                             $sql = "SELECT * FROM DriverName where Driver_Status like N'%A%' ";

                             $stmt = sqlsrv_query( $connection, $sql );

                             while( $row = sqlsrv_fetch_array( $stmt) ) {

                                 $Driver_Name=$row['Driver_Name'];
                                



                                 echo "<option value='$Driver_Name'>$Driver_Name</option>";
                             }
                             ?>

                         </select></td>
                 
                 
                 
                 
                 
                 <td ><input type="number" class="Cement_Amount" name="Cement_Amount"  style="width: 100%; " required></td>
                 <td ><input type="date" class="Send_Date" name="Send_Date" value="<?php echo date('Y-m-d'); ?>" style="width: 100%; height: 40px;" readonly></td>
                 <td ><input type="time" class="Send_Time" name="Send_Time"  value="<?php echo date("H:i:s"); ?>" style="width: 100%; height: 40px;" readonly></td>

            </tr>
             <tr>
                 <td></td>
                 <td></td>
                 <td></td>
                 <td style='font-family:NRT'>بڕی کۆنکرێتى نێردراو م٣</td>
                 <td style='font-family:NRT'>بڕی کۆنکرێتى ماوە م٣</td>
                 
             </tr>
             
             <tr>
                 <td ><input type="text" class="Voucher_ID" name="Voucher_ID"  value="<?php echo $Voucher_ID;?>"  style="width: 100%; background-color: #0d3849; color: #0d3849; border-color: #0d3849; " readonly></td>
                 <td colspan="2"><input type="button" value="تۆمارکردن" class="button"  onclick="InsertInfo();"  id="BT1" style="background-color: red; width: 100%; height: 50px; font-size: 20px;padding-bottom:10%; margin-top:-5px;" ></td>

                 <?php
                 $sqlGetCode = "SELECT sum(Cement_Amount) as Cement_Amount2 FROM Send_Cement_Devode WHERE Voucher_ID='$Voucher_ID'  ";
                 $sqlGetEX = sqlsrv_query($connection, $sqlGetCode);
                 $rowGetSubscriptioPrice = sqlsrv_fetch_array($sqlGetEX);
                 $Cement_Amount2 = $rowGetSubscriptioPrice['Cement_Amount2'];
                 if($Cement_Amount2== null)
                 {
                     $Cement_Amount2=0;
                 }

                     ?>

                 <td ><input type="text" class="Remaing_Cement" name="Remaing_Cement"  value="<?php echo $Cement_Amount2;?>"  style="width: 100%;height: 50px; background-color: green; color: white; font-size:30px " readonly></td>
                 <td ><input type="text" class="Send_Cement_only" name="Send_Cement_only"  value="<?php echo $Amount - $Cement_Amount2;?>"  style="width: 100%;height: 50px; background-color: green; color: white;font-size: 30px; " readonly></td>


             </tr>
         </table>

<br>
         <table class="CementInfoTable" align="center"  dir="rtl" style=" width: 80%; ">
             <tr>
                 <th style="background-color:  #ff8406;font-family:NRT">ژمارە</th>
                 <th style="background-color: #ff8406;font-family:NRT">نێردراوە لەلایەن</th>
                 <th style="background-color: #ff8406;font-family:NRT">ژمارەی میکسەر</th>
                 <th style="background-color: #ff8406;font-family:NRT">ناوی شۆفێر</th>
                 <th style="background-color: #ff8406;font-family:NRT">بڕی چیمەنتۆی بارکراو</th>
                 <th style="background-color: #ff8406;font-family:NRT">بەرواری بارکردن</th>
                 <th style="background-color: #ff8406;font-family:NRT">کاتی بارکردن</th>
                 <th style="background-color: #ff8406;font-family:NRT">پرنتکردن</th>
                 <th style="background-color: #ff8406;font-family:NRT">پوچەڵکردنەوە</th>
             </tr>

             <?php
             $sqlGetCode = "SELECT * FROM Send_Cement_Devode WHERE Voucher_ID='$Voucher_ID'  order by Printed_Value,Send_Time ";
             $sqlGetEX = sqlsrv_query($connection, $sqlGetCode);
             $counter = 0;
             while ($rowGetSubscriptioPrice = sqlsrv_fetch_array($sqlGetEX)) {
                 $counter++;
                 $Mixser_Numer = $rowGetSubscriptioPrice['Mixser_Numer'];
                 $Mixser_Name = $rowGetSubscriptioPrice['Mixser_Name'];
                 $Cement_Amount = $rowGetSubscriptioPrice['Cement_Amount'];
                 $Send_Date = $rowGetSubscriptioPrice['Send_Date']->format('Y/m/d');
                 $Send_Time = $rowGetSubscriptioPrice['Send_Time']->format('H:i:s');
                  $SCID = $rowGetSubscriptioPrice['SCID'];
                 $Central_Name = $rowGetSubscriptioPrice['Central_Name'];
                 $Printed_Value = $rowGetSubscriptioPrice['Printed_Value'];

                 if ($Printed_Value  == 1) {
                     echo "<tr><td style='background-color: #66ff33;text-align:center!important;font-family: nrt;
    font-size: 14px;'> " . $counter . " </td><td style='background-color: #66ff33;text-align:center!important;font-family: nrt;
    font-size: 14px;'> " . $Central_Name . "</td><td style='background-color: #66ff33;text-align:center!important;font-family: nrt;
    font-size: 14px;'> " . $Mixser_Numer . "</td><td style='background-color: #66ff33;text-align:center!important;font-family: nrt;
    font-size: 14px;'> " . $Mixser_Name . "</td><td style='background-color: #66ff33;text-align:center!important;font-family: nrt;
    font-size: 14px;'>" . $Cement_Amount . "</td><td style='background-color: #66ff33;text-align:center!important;font-family: nrt;
    font-size: 14px;'>" . $Send_Date . "</td><td style='background-color: #66ff33;text-align:center!important;font-family: nrt;
    font-size: 14px;'>" . $Send_Time . "</td><td style='background-color: #66ff33;text-align:center!important;font-family: nrt;
    font-size: 14px;'><a href='PrintFromCentralForDevideagain.php?Voucher_ID=".$Voucher_ID."&SCID=".$SCID."'>پرنتکردنەوە</a></td><td style='background-color: #bfbdbe;text-align:center!important;font-family: nrt;
    font-size: 14px;text-decoration: none;'><a href='WriteDeleteFact.php?Voucher_ID=".$Voucher_ID."&SCID=".$SCID."'>پوچەڵکردنەوە</a></td></tr>";
                 } else {

                     echo "<tr ><td style='background-color: #dddbdc;text-align:center!important;font-family: nrt;
    font-size: 14px;' > " . $counter . " </td><td style='background-color: #dddbdc;text-align:center!important;font-family: nrt;
    font-size: 14px;' > " . $Central_Name . "</td><td style='background-color: #dddbdc;text-align:center!important;font-family: nrt;
    font-size: 14px;' > " . $Mixser_Numer . "</td><td style='background-color: #dddbdc;text-align:center!important;font-family: nrt;
    font-size: 14px;' > " . $Mixser_Name . "</td><td style='background-color: #dddbdc;text-align:center!important;font-family: nrt;
    font-size: 14px;' >" . $Cement_Amount . "</td><td style='background-color: #dddbdc;text-align:center!important;font-family: nrt;
    font-size: 14px;' >" . $Send_Date . "</td><td style='background-color: #dddbdc;text-align:center!important;font-family: nrt;
    font-size: 14px;' >" . $Send_Time . "</td><td style='background-color: #dddbdc;text-align:center!important;font-family: nrt;
    font-size: 14px;' ><a href='PrintFromCentralForDevideagain.php?Voucher_ID=".$Voucher_ID."&SCID=".$SCID."'>پرنتکردن</a></td><td style='background-color: #bfbdbe;text-align:center!important;font-family: nrt;
    font-size: 14px;text-decoration: none;'><a href='WriteDeleteFact.php?Voucher_ID=".$Voucher_ID."&SCID=".$SCID."'>پوچەڵکردنەوە</a></td></tr>";

                 }

             }
             ?>

         </table>

     </div>

 </body>

</html>


<script type="text/javascript">

 
    


    function InsertInfo() {

     
        
       // document.getElementById("BT1").disabled = true;
        
         // document.getElementById("BT1").style.backgroundColor = "Black";
        
        var Cement_Amount = $('.Cement_Amount').val();
        var Mixer_Number = $('.Mixer_Number').val();

        if( Cement_Amount >=21){
            sweetAlert({
                title: "سەرکەوتو نەبوو",
                text: "بڕی کۆنکرێتی ئاماددەکراو زیاترە لە ١٢ مەتر !",
                type: "warning"
            });
        }
        else if(Cement_Amount <=0){
            sweetAlert({
                title: "سەرکەوتو نەبوو",
                text: "بڕی کۆنکرێتی ئاماددەکراو کەمترە لە سفر !",
                type: "warning"
            });
        }
        else if(Mixer_Number <=0){
            sweetAlert({
                title: "سەرکەوتو نەبوو",
                text: "ژمارەی میکسەر نابێت سفر بێت !",
                type: "warning"
            });
        }
        else {
            var Mixer_Number = $('.Mixer_Number').val();
            var Driver_Name = $('.Driver_Name').val();
            var Cement_Amount = $('.Cement_Amount').val();
            var Send_Date = $('.Send_Date').val();
            var Send_Time = $('.Send_Time').val();
            var Voucher_ID = $('.Voucher_ID').val();

            var Remaing_Cement = $('.Remaing_Cement').val();
            var Amount = $('.Amount').val();
            var Result_Send = parseInt(Cement_Amount) + parseInt(Remaing_Cement);
            var Result = parseInt(Amount) - parseInt(Result_Send);
            if (Result < 0) {
                sweetAlert({
                    title: "سەرکەوتو نەبوو",
                    text: "بڕی نێردراو زۆر تر دەر دەچێت لە بڕی داواکراو تکایە وردبینی تێدا بکە!",
                    type: "warning"
                });

            }
            else {

                $.ajax({
                    url: 'InsertSendCementDevide.php',
                    method: 'get',
                    data: {
                        Mixer_Number: Mixer_Number,
                        Driver_Name: Driver_Name,
                        Cement_Amount: Cement_Amount,
                        Send_Date: Send_Date,
                        Send_Time: Send_Time,
                        Voucher_ID: Voucher_ID

                    },
                    dataType: 'json',
                    success: function (data) {

                     window.location.href = 'DivideintheCentral.php?Voucher_ID='+Voucher_ID;
                    }
                });
               
               
            }
        }
        
    }
    
   
</script>
