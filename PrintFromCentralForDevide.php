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
//$SCID = $_GET['SCID'];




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
$Delever_Date = $rowGetSubscriptioPrice['Delever_Date']->format('d/m/Y');
$Delever_Time = $rowGetSubscriptioPrice['Delever_Time']->format('h:iA');
$Customer_Phone_Number = $rowGetSubscriptioPrice['Customer_Phone_Number'];
 $customer_Name_For_Order = $rowGetSubscriptioPrice['customer_Name_For_Order'];
$Order_Note = $rowGetSubscriptioPrice['Note'];
$Address = $rowGetSubscriptioPrice['Address'];



//$sqlGetCodew = "SELECT * FROM Amin_Customer_Info WHERE Phone_Number like '$Customer_Phone_Number'  ";
//$sqlGetEXw = sqlsrv_query($connection, $sqlGetCodew);
//$rowGetSubscriptioPricew = sqlsrv_fetch_array($sqlGetEXw);
//$Customer_Name = $rowGetSubscriptioPricew['Customer_Name'];
//$Accountant = $rowGetSubscriptioPricew['Accountant'];
//
//if ($Customer_Name = null) {
//    $sqlGetCodew = "SELECT * FROM Customer_Info WHERE Phone_Number like '$Customer_Phone_Number'  ";
//    $sqlGetEXw = sqlsrv_query($connection, $sqlGetCodew);
//    $rowGetSubscriptioPricew = sqlsrv_fetch_array($sqlGetEXw);
//    $Customer_Name = $rowGetSubscriptioPricew['Customer_Name'];
//    $Accountant = ' ';
//
//}


$sqlGetCodewm = "SELECT * FROM CentraL_Status WHERE Voucher_ID = '$Voucher_ID'  ";
$sqlGetEXwm = sqlsrv_query($connection, $sqlGetCodewm);
$rowGetSubscriptioPricewm = sqlsrv_fetch_array($sqlGetEXwm);
$Loding_Time = $rowGetSubscriptioPricewm['Loding_Time']->format('H:m:s');


 if($Central == 'Central1                                          ')
                   {
                       $Central_ID =" - 1";
                   }
                 else if($Central == 'Central2                                          ')
                 {
                     $Central_ID =" - 2"; 
                 }
                   else if($Central == 'Central3                                          ')
                 {
                     $Central_ID =" - 3"; 
                 }
                    else if($Central == 'Central4                                          ')
                 {
                     $Central_ID =" - 5"; 
                 }
                     else if($Central == 'Central5                                          ')
                 {
                     $Central_ID =" - 4"; 
                 }
                     else if($Central == 'Central6                                          ')
                 {
                     $Central_ID =" - 6"; 
                 }






?>

<html>
<head>
    <title>کۆنکرێتی بەهادین </title>

    <link rel="icon" href="Icon/titlicon.png" type="image/png">



</head>


<body style="font-family: Calibri; font-size: 13px; "  onafterprint="myFunction()">

<div style=" width: 60%;  margin-top: 1px; " align="left">
<img src="Image/Hemn1-01.png" width="900" height="100">

    <hr size="6" style="background-color: darkslateblue; width:900px;  margin-left: 0px; ">

    <br>


    <table border="0"  dir="rtl" style="margin-right: 1%; width:900px;  background-color: #d5d3d4;">
        <tr>

            <td width="250" align="left">
                <strong style="font-size: 14px;  direction: rtl;" >ژمارەی پسوڵە :  </strong>
            </td>
            <td width="100" align="right" style=" width: 100px;">
                <strong style="font-size: 14px;  background-color: goldenrod; " ><?php echo $Voucher_ID." ".$Central_ID;?></strong>
            </td>

        </tr>

        <tr>
          

            <td width="150" align="left">
                <strong style="font-size: 14px; direction: rtl;  " >ژمارەی تەلەفۆن :  </strong>
            </td>
            <td width="100" align="right" style="">
                <strong style="font-size: 14px;   background-color: goldenrod;" ><?php echo $Customer_Phone_Number." ";?></strong>
            </td>



        </tr>

        <tr>
            <td width="150" align="left">
                <strong style="font-size: 14px;  direction: rtl;" >بەرواری گەیشتن : </strong>
            </td>
            <td width="100" align="right" style="">
                <strong style="font-size: 14px;  background-color: goldenrod; " ><?php echo $Delever_Date." ";?></strong>
            </td>

            <td width="150" align="left">
                <strong style="font-size: 14px; direction: rtl;  " >کاتی گەیشتن :  </strong>
            </td>
            <td width="100" align="right" style="">
                <strong style="font-size: 14px;   background-color: goldenrod;" ><?php echo $Delever_Time." ";?></strong>
            </td>

            <td width="150" align="left">
                <strong style="font-size: 14px; direction: rtl;  " >کاتی بارکردن : </strong>
            </td>
            <td width="100" align="right" style="">
                <strong style="font-size: 14px;   background-color: goldenrod;" ><?php echo $Loding_Time." ";?></strong>
            </td>

            
          

        </tr>

<tr>    
          
          <td width="150" align="right">
                <strong style="font-size: 21px; direction: rtl;font-family:nrt;  " >ناونیشان : </strong>
            </td>
            <td width="500" align="right" style="" colspan="4">
                <strong style="font-size: 21px;font-family:nrt;   " ><?php echo $Address." ";?></strong>
            </td>
            
        
        </tr>

    </table>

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


        }


        ?>

    <pre dir="rtl" style="font-size: 14px; margin-left: 75%;">  زانیاریی چیمەنتۆی نێردراو:</pre>

    <table class="CementInfoTable" align="left"  dir="rtl" style=" width: 900px; ">
        <tr>
            <th style="background-color: #ff8406;">ژمارە</th>
            <th style="background-color: #ff8406;">ژمارەی میکسەر</th>
            <th style="background-color: #ff8406;">ناوی شۆفێر</th>
            <th style="background-color: #ff8406;">بڕ چیمەنتۆی بارکراو</th>
            <th style="background-color: #ff8406;">ڕێژەی چیمەنتۆ</th>
            <th style="background-color: #ff8406;">کاتی بارکردن</th>
        </tr>

        <?php
        $sqlGetCode = "SELECT * FROM Send_Cement_Devode WHERE Voucher_ID='$Voucher_ID' and SCID='$SCID' ORDER by SCID DESC ";
        $sqlGetEX = sqlsrv_query($connection, $sqlGetCode);
        $counter = 0;
        $rowGetSubscriptioPrice = sqlsrv_fetch_array($sqlGetEX);
            $counter++;
            $Mixser_Numer = $rowGetSubscriptioPrice['Mixser_Numer'];
            $Mixser_Name = $rowGetSubscriptioPrice['Mixser_Name'];
            $Cement_Amount = $rowGetSubscriptioPrice['Cement_Amount'];
            $Send_Date = $rowGetSubscriptioPrice['Send_Date']->format('Y/m/d');
            $Send_Time = $rowGetSubscriptioPrice['Send_Time']->format('g:iA');

            if ($counter % 2 == 0) {
                echo "<tr ><td style='background-color: #bfbdbe; '  > " . $counter . " </td><td style='background-color: #bfbdbe;'> " . $Mixser_Numer . "</td><td style='background-color: #bfbdbe;'> " . $Mixser_Name . "</td><td style='background-color: #bfbdbe; font-size: 19px;font-family:nrt;'>" . $Cement_Amount . "</td><td style='background-color: #bfbdbe;'>" . $ItemName . "</td><td style='background-color: #bfbdbe;'>" . $Send_Time . "</td></tr>";
            } else {

                echo "<tr ><td style='background-color: #dddbdc;' > " . $counter . " </td><td style='background-color: #dddbdc;' > " . $Mixser_Numer . "</td><td style='background-color: #dddbdc;' > " . $Mixser_Name . "</td><td style='background-color: #dddbdc; font-size: 19px;font-family:nrt;' >" . $Cement_Amount . "</td><td style='background-color: #dddbdc;' >" . $ItemName . "</td><td style='background-color: #dddbdc;' >" . $Send_Time . "</td></tr>";

            }


        ?>
          <tr>
        <td colspan="6" style="color: white;">.</td>
        </tr>
           <tr>
        <td colspan="6" style="color: white;">.</td>
        </tr>
        
        <tr>
        <td colspan="6"style=' border-bottom: solid; border-width: 0.5px;  border-bottom-color:  grey;font-family:nrt;'>تێبینی:<?php echo $Order_Note; ?></td>
        </tr>
<tr>
        <td colspan="6"  style='font-family:nrt;font-size:13px' >پێویستە هەردوو کۆپیەکەی ئەم پسوڵەیە لەلایەن داواکاری کۆنکریتەوە واژۆبکرێت </td>
        </tr>
    </table>
    
   
<script>


   window.print();

   function myFunction() {

    window.location.href = 'DivideintheCentral.php?Voucher_ID='+ <?php echo $Voucher_ID; ?>;
 }



</script>
</body>
</html>
