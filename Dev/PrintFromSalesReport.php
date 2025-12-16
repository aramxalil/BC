<?php
//Open DB
include 'Connection.php';

// start Session
session_start();
$UserName=$_SESSION["UserName"];
$FullName=$_SESSION["FullName"];
$Date = date("Y/m/d");





//// get car id
//$sqlGetCode = "SELECT * FROM car_info where Transfer_Cost_Print = '$new_Transfer_Cost_Print' ";
//$sqlGetCodeEX =  mysqli_query( $connection, $sqlGetCode );
//$rowGet  = mysqli_fetch_array( $sqlGetCodeEX);
//$Car_Name =$rowGet['Car_Name'];
//$Car_Name =$rowGet['Car_Name'];
//$Car_Name =$rowGet['Car_Name'];
//$Car_Name =$rowGet['Car_Name'];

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
$Accountant = ' ';
$rowGetSubscriptioPrice = sqlsrv_fetch_array($sqlGetEX);

$Central = $rowGetSubscriptioPrice['Central'];
$Delever_Date = $rowGetSubscriptioPrice['Delever_Date']->format('d/m/Y');
$Delever_Time = $rowGetSubscriptioPrice['Delever_Time']->format('h:iA');
$Customer_Phone_Number = $rowGetSubscriptioPrice['Customer_Phone_Number'];
 $customer_Name_For_Order = $rowGetSubscriptioPrice['customer_Name_For_Order'];
$Order_Note = $rowGetSubscriptioPrice['Note'];
$Address = $rowGetSubscriptioPrice['Address'];
$Allow_Pump = $rowGetSubscriptioPrice['Allow_Pump'];
 $Darman_Amount = $rowGetSubscriptioPrice['Darman_Amount'];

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
//    
//
//}


$sqlGetCodewm = "SELECT * FROM CentraL_Status WHERE Voucher_ID = '$Voucher_ID'  ";
$sqlGetEXwm = sqlsrv_query($connection, $sqlGetCodewm);
$rowGetSubscriptioPricewm = sqlsrv_fetch_array($sqlGetEXwm);
$Loding_Time = $rowGetSubscriptioPricewm['Loding_Time']->format('H:m:s');

?>

<html>
<head>
    <title>کۆنکرێتی بەهادین </title>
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
    
<body style="font-family: Calibri; font-size: 14px; background-color: white; color: black; "  >

<div style=" width: 60%;   " align="left">
<img src="Image/Hemn1-01.png" width="900" height="90">

    <hr size="6" style="background-color: darkslateblue; width:900px;  margin-left: 0px; ">




    <table border="0" align="center"  dir="rtl" style="margin-right: 1%; width:900px; ">
    
        

        

        <tr>
           
            <td width="auto" align="right">
                <strong style="font-size: 18px; direction: rtl;  " >ناوی سیانی :  </strong>
            </td>
            <td width="auto" align="right" style="">
                <strong style="font-size: 19px;   " ><?php echo $customer_Name_For_Order." ";?></strong>
            </td>
            <td width="150" align="left">
                <strong style="font-size: 18px; direction: rtl;  " >کۆدی کڕیار :  </strong>
            </td>
            <td width="100" align="right" style="">
                <strong style="font-size: 19px;   " ><?php echo $Accountant." ";?></strong>
            </td>

          

        </tr>
        
          <tr>
           
            <td width="auto" align="right">
                <strong style="font-size: 18px; direction: rtl;  " >ژمارەی تەلەفۆن :  </strong>
            </td>
            <td width="auto" align="right" style="">
                <strong style="font-size: 19px;   " ><?php echo $Customer_Phone_Number." ";?></strong>
            </td>
            <td width="150" align="left">
                <strong style="font-size: 18px; direction: rtl;  " >ناونیشان :  </strong>
            </td>
            <td width="100" align="right" style="">
                <strong style="font-size: 19px;   " ><?php echo $Address." ";?></strong>
            </td>

          

        </tr>

         <tr>
           
            <td width="auto" align="right">
                <strong style="font-size: 18px; direction: rtl;  " >بەروار :  </strong>
            </td>
            <td width="auto" align="right" style="">
                <strong style="font-size: 19px;   " ><?php echo $Delever_Date." ";?></strong>
            </td>
            <td width="150" align="left">
                <strong style="font-size: 18px; direction: rtl;  " >کاتی گەیشتن :  </strong>
            </td>
            <td width="100" align="right" style="">
                <strong style="font-size: 19px;   " ><?php echo $Delever_Time." ";?></strong>
            </td>

          

        </tr>
          <tr>
           
            <td width="auto" align="right">
                <strong style="font-size: 18px; direction: rtl;  " >ژمارەی پسوڵە :  </strong>
            </td>
            <td width="auto" align="right" style="">
                <strong style="font-size: 19px;   " ><?php echo $Voucher_ID." ";?></strong>
            </td>

              <td width="auto" align="left">
                  <strong style="font-size: 18px; direction: rtl;  " >ڕەوشی پەمپ :  </strong>
              </td>
              <td width="auto" align="right" style="">
                  <strong style="font-size: 19px;   " ><?php echo $Allow_Pump." ";?></strong>
              </td>
          

        </tr>
          <tr>
           
            <td width="auto" align="right">
                <strong style="font-size: 18px; direction: rtl;  " ></strong>
            </td>
            <td width="auto" align="right" style="">
                <strong style="font-size: 19px;   " ></strong>
            </td>

              <td width="auto" align="left">
                  <strong style="font-size: 18px; direction: rtl;  " >بڕی دەرمان :  </strong>
              </td>
              <td width="auto" align="right" style="">
                  <strong style="font-size: 19px;   " ><?php echo $Darman_Amount." ";?></strong>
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

    


    <table class="CementInfoTable" border="0"  align="center"  dir="rtl" style=" width: 900px;  ">
        <tr>
            <th style=" border: solid ; border-color: grey; border-width: 0.5px;">ژ</th>
            <th style=" border: solid ; border-color: grey; border-width: 0.5px;">ژ.پسوڵە</th>
            <th style=" border: solid ; border-color: grey; border-width: 0.5px;">ژ.میکسەر</th>
              <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;">سەنتراڵ</th>
            <th style="border: solid; border-color: grey; border-width: 0.5px;">ناوی شۆفێر</th>
            <th style="border: solid; border-color: grey; border-width: 0.5px;">بڕى چیمەنتۆی م٢</th>
            <th style="border: solid; border-color: grey; border-width: 0.5px;">ڕێژەی چیمەنتۆ کگم</th>
            <th style="border: solid; border-color: grey; border-width: 0.5px;">کاتژمێر</th>
        </tr>

        <?php
        $sqlGetCode = "SELECT * FROM Send_Cement_Devode WHERE Voucher_ID='$Voucher_ID' and Voucher_ID='$Voucher_ID' ORDER by SCID DESC ";
        $sqlGetEX = sqlsrv_query($connection, $sqlGetCode);
        $counter = 0;
        while ( $rowGetSubscriptioPrice = sqlsrv_fetch_array($sqlGetEX)){
            $counter++;
            $SCID = $rowGetSubscriptioPrice['SCID'];
            $Mixser_Numer = $rowGetSubscriptioPrice['Mixser_Numer'];
            $Mixser_Name = $rowGetSubscriptioPrice['Mixser_Name'];
            $Cement_Amount = $rowGetSubscriptioPrice['Cement_Amount'];
            $Send_Date = $rowGetSubscriptioPrice['Send_Date']->format('Y/m/d');
            $Send_Time = $rowGetSubscriptioPrice['Send_Time']->format('h:iA');
            $Central_Name = $rowGetSubscriptioPrice['Central_Name'];
            
             if($Central_Name == 'Hawari Shar')
                   {
                       $Central_Name ="1 هەواری  شار";
                   }
                 else if($Central_Name == 'Sitak Central')
                 {
                     $Central_Name ="سیتەک"; 
                 }
                   else if($Central_Name == 'Kani Goma Central')
                 {
                     $Central_Name ="هەوارى شار 2"; 
                 }
                   else if($Central_Name == 'Qularaysi Central')
                 {
                     $Central_Name ="قولە رەیسی"; 
                 }
                echo "<tr  ><td align='center' > " . $counter . "</td><td align='center' > " . $SCID . "</td><td align='center' > " . $Mixser_Numer . "</td><td align='center' > " . $Central_Name . "</td><td align='center' > " . $Mixser_Name . "</td><td  align='center'>" . $Cement_Amount . "</td><td align='center' >" . $ItemName . "</td><td align='center' >" . $Send_Time . "</td></tr>";
           
        }

        ?>


           
        
        <tr>
        <td colspan="6" style=' border-bottom: solid; border-width: 0.5px;  border-bottom-color:  grey;' >تێبینی:<?php echo $Order_Note; ?></td>
        </tr>

        <tr>
            <td colspan="6" style="color: white;">.</td>
        </tr>

        <tr>
            <td colspan="2" style="color: black;">کۆمپانیا</td>
            <td></td>
            <td colspan="2" style="color: black;">وەرگر</td>
        </tr>
    </table>
    
    </div>


<form   action="SalesDailyReport.php"  method="get" >
    <table dir="rtl" align="center" >

        <tr>
            <td></td>        <td><input type="submit" value="گەڕانەوە" class="button" style="padding: 0; margin: 0;"  ></td><td></td>
        </tr>
    </table>
</form>
<form   action="PrintFromSalesReportFinal.php"  method="get" style="margin-left: -50%; margin-top: -5%;" >
    <table dir="rtl" align="center" >

        <tr>
            <td></td>        <td><input type="submit" value="پرنتکردن" class="button" style="padding: 0; margin: 0;"  ></td><td></td>
        </tr>
    </table>

    <input type="text" name="Voucher_ID" value="<?php echo $Voucher_ID; ?>" style="padding: 0px; margin: 0px; border: hidden; color: white; background-color: transparent;" hidden>
</form>

</body>
</html>
