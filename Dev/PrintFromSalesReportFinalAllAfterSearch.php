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

<div style=" width: 60%;   " align="left">
<img src="Image/Hemn1-01.png" width="900" height="150">

    <hr size="6" style="background-color: darkslateblue; width:900px;  margin-left: 0px; ">




   
    
        
<?php 
        
        if($Central_Name =='0') 
        {
$sqlGetCode = "SELECT * FROM Voucher WHERE Voucher_Statuse ='Complete                                          ' and  Delever_Date Between '$From_Date' and '$To_Date'  and Delete_Statuse ='No                                                ' order by customer_Name_For_Order ASC";
$sqlGetEX = sqlsrv_query($connection, $sqlGetCode);
$counter = 0;
 while ($rowGetSubscriptioPrice = sqlsrv_fetch_array($sqlGetEX)){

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
   
     $Centrall =$rowGetSubscriptioPrice['Central'];
        if($Central == 'Central1                                          ')
                   {
                       $Centrall ="1 هەواری  شار";
                   }
                 else if($Centrall == 'Central2                                          ')
                 {
                     $Centrall ="سیتەک"; 
                 }
                   else if($Centrall == 'Central3                                          ')
                 {
                     $Centrall ="هەوارى شار 2"; 
                 }
                    else if($Centrall == 'Central4                                          ')
                 {
                     $Centrall ="هەوارى شار  1  و 2"; 
                 }
                    else if($Central == 'Central5                                          ')
                 {
                     $Central ="قولە رەیسی"; 
                 }
                    else if($Central == 'Central6                                          ')
                 {
                     $Central ="هەوارى شار  1  و 2 و قولە رەسی"; 
                 }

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
    
?>
 
        
        
        
        
        
         <table border="0" align="center"  dir="rtl" style="margin-right: 1%; width:900px; ">
        
        <tr>
           
            <td width="auto" align="right">
                <strong style="font-size: 18px; direction: rtl;font-family:nrt;  " >ناوی سیانی :  </strong>
            </td>
            <td width="auto" align="right" style="">
                <strong style="font-size: 19px;font-family:nrt;   " ><?php echo $customer_Name_For_Order." ";?></strong>
            </td>
            <td width="150" align="left">
                  <strong style="font-size: 18px; direction: rtl;font-family:nrt;  " > سەنتراڵ :  </strong>
              </td>
              <td width="100" align="right" style="">
                  <strong style="font-size: 19px;font-family:nrt;   " ><?php echo $Centrall." ";?></strong>
              </td>
          

        </tr>
        
          <tr>
           
            <td width="auto" align="right">
                <strong style="font-size: 18px; direction: rtl;font-family:nrt;  " >ژمارەی تەلەفۆن :  </strong>
            </td>
            <td width="auto" align="right" style="">
                <strong style="font-size: 19px;font-family:nrt;   " ><?php echo $Customer_Phone_Number." ";?></strong>
            </td>
            <td width="150" align="left">
                <strong style="font-size: 18px; direction: rtl;font-family:nrt;  " >ناونیشان :  </strong>
            </td>
            <td width="100" align="right" style="">
                <strong style="font-size: 19px;font-family:nrt;   " ><?php echo $Address." ";?></strong>
            </td>

          

        </tr>

         <tr>
           
            <td width="auto" align="right">
                <strong style="font-size: 18px; direction: rtl;font-family:nrt;  " >بەروار :  </strong>
            </td>
            <td width="auto" align="right" style="">
                <strong style="font-size: 19px;font-family:nrt;   " ><?php echo $Delever_Date." ";?></strong>
            </td>
            <td width="150" align="left">
                <strong style="font-size: 18px; direction: rtl;font-family:nrt;  " >کاتی گەیشتن :  </strong>
            </td>
            <td width="100" align="right" style="">
                <strong style="font-size: 19px;font-family:nrt;   " ><?php echo $Delever_Time." ";?></strong>
            </td>

          

        </tr>
          <tr>
           
            <td width="auto" align="right">
                <strong style="font-size: 18px; direction: rtl;font-family:nrt;  " >ژمارە :  </strong>
            </td>
            <td width="auto" align="right" style="">
                <strong style="font-size: 19px;font-family:nrt;   " ><?php echo $Voucher_ID." ";?></strong>
            </td>

              <td width="150" align="left">
                  <strong style="font-size: 18px; direction: rtl;font-family:nrt;  " >ڕەوشی پەمپ :  </strong>
              </td>
              <td width="100" align="right" style="">
                  <strong style="font-size: 19px;font-family:nrt;   " ><?php echo $Allow_Pump." ";?></strong>
              </td>
          

        </tr>
          <tr>

              <td width="auto" align="right">
                  <strong style="font-size: 18px; direction: rtl;  " >ناوى وەرگر :</strong>
              </td>
              <td width="auto" align="right" style="">
                  <strong style="font-size: 19px;   " ><?php echo $Recivar_Name." ";?></strong>
              </td>

              <td width="150" align="left">
                  <strong style="font-size: 18px; direction: rtl;font-family:nrt; " >بڕی دەرمان :  </strong>
              </td>
              <td width="100" align="right" style="">
                  <strong style="font-size: 19px;   " ><?php echo $Darman_Amount." ";?></strong>
              </td>
          
              <td width="150" align="left">
                  <strong style="font-size: 18px; direction: rtl;font-family:nrt; " >نرخی گەیاندن :  </strong>
              </td>
              <td width="100" align="right" style="">
                  <strong style="font-size: 19px;   " ><?php echo $Delivary_Price." ";?></strong>
              </td>
        </tr>
        <tr>

<td width="auto" align="right">
    <strong style="font-size: 18px; direction: rtl;  " > چیمەنتۆی گەڕاوە :</strong>
</td>
<td width="auto" align="right" style="">
    <strong style="font-size: 19px;   " ><?php echo $Return_Cment." ";?></strong>
</td>



</tr>

    </table>

        <?php

        $sqlGetCodee = "SELECT * FROM Voucher_Item WHERE Voucher_ID='$Voucher_ID'  ";
        $sqlGetEXe = sqlsrv_query($connection, $sqlGetCodee);
        $counter = 0;
        while ($rowGetSubscriptioPricee = sqlsrv_fetch_array($sqlGetEXe)) {
            $counter++;

            $Sment_Type = $rowGetSubscriptioPricee['Sment_Type'];
             $Amount = $rowGetSubscriptioPricee['Amount'];

            $sqlGetCodewe = "SELECT * FROM Item WHERE ID='$Sment_Type'  ";
            $sqlGetEXwe = sqlsrv_query($connection, $sqlGetCodewe);
            $rowGetSubscriptioPricewe = sqlsrv_fetch_array($sqlGetEXwe);

            $ItemName = $rowGetSubscriptioPricewe['ItemName'];


        }


        ?>

    


    <table class="CementInfoTable" border="0"  align="center"  dir="rtl" style=" width: 900px;  ">
        <tr>
            <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;">ژ</th>
            <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;">ژ.پسوڵە</th>
            <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;">ژ.میکسەر</th>
            <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;">سەنتراڵ</th>
            <th style="border: solid; border-color: grey; border-width: 0.5px;font-family:nrt;">ناوی شۆفێر</th>
            <th style="border: solid; border-color: grey; border-width: 0.5px;font-family:nrt;">بڕى چیمەنتۆی م٢</th>
            <th style="border: solid; border-color: grey; border-width: 0.5px;font-family:nrt;">ڕێژەی چیمەنتۆ کگم</th>
            <th style="border: solid; border-color: grey; border-width: 0.5px;font-family:nrt;">کاتژمێر</th>
        </tr>

        <?php
        $sqlGetCodeq = "SELECT * FROM Send_Cement_Devode WHERE Voucher_ID='$Voucher_ID' and Voucher_ID='$Voucher_ID' ORDER by SCID DESC ";
        $sqlGetEXq = sqlsrv_query($connection, $sqlGetCodeq);
        $counter = 0;
        while ( $rowGetSubscriptioPriceq = sqlsrv_fetch_array($sqlGetEXq)){
            $counter++;
            $SCID = $rowGetSubscriptioPriceq['SCID'];
            $Mixser_Numer = $rowGetSubscriptioPriceq['Mixser_Numer'];
            $Mixser_Name = $rowGetSubscriptioPriceq['Mixser_Name'];
            $Cement_Amount = $rowGetSubscriptioPriceq['Cement_Amount'];
            $Send_Date = $rowGetSubscriptioPriceq['Send_Date']->format('Y/m/d');
            $Send_Time = $rowGetSubscriptioPriceq['Send_Time']->format('h:iA');

             $Central_Name = $rowGetSubscriptioPriceq['Central_Name'];
            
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
            
                echo "<tr  ><td  align='center' style='font-size: 12pt;font-family:nrt;' > " . $counter . "</td><td align='center' style='font-size: 12pt;font-family:nrt;' > " . $SCID . "</td><td align='center' style='font-size: 12pt;font-family:nrt;' > " . $Mixser_Numer . "</td><td align='center' style='font-size: 12pt;font-family:nrt;' > " . $Central_Name . "</td><td align='center' style='font-size: 12pt;font-family:nrt;' > " . $Mixser_Name . "</td><td  align='center' style='font-size: 12pt;font-family:nrt;' >" . $Cement_Amount . "</td><td align='center' style='font-size: 12pt;font-family:nrt;' >" . $ItemName . "</td><td align='center' style='font-size: 12pt;font-family:nrt;' >" . $Send_Time . "</td></tr>";
           
        }

        ?>


           
        
        <tr>
        <td colspan="6" style=' border-bottom: solid; border-width: 0.5px;  border-bottom-color:  grey;font-family:nrt;' >تێبینی:<?php echo $Order_Note; ?></td>
        </tr>

        <tr>
            <td colspan="6" style="color: white;">.</td>
        </tr>

      
    </table>
        
        
    <br> <br>
        
        
        
        
        
        
        
        
        
        
        
        
  <?php
 }}
   
    else if($Central_Name !='0') 
    { 
        
$sqlGetCode = "SELECT * FROM Voucher WHERE Voucher_Statuse ='Complete                                          ' and  Delever_Date Between '$From_Date' and '$To_Date'  and Delete_Statuse ='No                                                ' and  Central like N'%$Central_Name%' order by customer_Name_For_Order ASC";
$sqlGetEX = sqlsrv_query($connection, $sqlGetCode);
$counter = 0;
 while ($rowGetSubscriptioPrice = sqlsrv_fetch_array($sqlGetEX)){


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
   
     $Centrall =$rowGetSubscriptioPrice['Central'];
        if($Centrall == 'Central1                                          ')
                   {
                       $Centrall ="1 هەواری  شار";
                   }
                 else if($Centrall == 'Central2                                          ')
                 {
                     $Centrall ="سیتەک"; 
                 }
                   else if($Centrall == 'Central3                                          ')
                 {
                     $Centrall ="هەوارى شار 2"; 
                 }
                    else if($Centrall == 'Central4                                          ')
                 {
                     $Centrall ="هەوارى شار  1  و 2"; 
                 }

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
    
?>
 
        
        
        
        
        
         <table border="0" align="center"  dir="rtl" style="margin-right: 1%; width:900px; ">
        
        <tr>
           
            <td width="auto" align="right">
                <strong style="font-size: 18px; direction: rtl;font-family:nrt;  " >ناوی سیانی :  </strong>
            </td>
            <td width="auto" align="right" style="">
                <strong style="font-size: 19px;font-family:nrt;   " ><?php echo $customer_Name_For_Order." ";?></strong>
            </td>
            <td width="150" align="left">
                  <strong style="font-size: 18px; direction: rtl;font-family:nrt;  " > سەنتراڵ :  </strong>
              </td>
              <td width="100" align="right" style="">
                  <strong style="font-size: 19px;font-family:nrt;   " ><?php echo $Centrall." ";?></strong>
              </td>
          

        </tr>
        
          <tr>
           
            <td width="auto" align="right">
                <strong style="font-size: 18px; direction: rtl;font-family:nrt;  " >ژمارەی تەلەفۆن :  </strong>
            </td>
            <td width="auto" align="right" style="">
                <strong style="font-size: 19px;font-family:nrt;   " ><?php echo $Customer_Phone_Number." ";?></strong>
            </td>
            <td width="150" align="left">
                <strong style="font-size: 18px; direction: rtl;font-family:nrt;  " >ناونیشان :  </strong>
            </td>
            <td width="100" align="right" style="">
                <strong style="font-size: 19px;font-family:nrt;   " ><?php echo $Address." ";?></strong>
            </td>

          

        </tr>

         <tr>
           
            <td width="auto" align="right">
                <strong style="font-size: 18px; direction: rtl;font-family:nrt;  " >بەروار :  </strong>
            </td>
            <td width="auto" align="right" style="">
                <strong style="font-size: 19px;font-family:nrt;   " ><?php echo $Delever_Date." ";?></strong>
            </td>
            <td width="150" align="left">
                <strong style="font-size: 18px; direction: rtl;font-family:nrt;  " >کاتی گەیشتن :  </strong>
            </td>
            <td width="100" align="right" style="">
                <strong style="font-size: 19px;font-family:nrt;   " ><?php echo $Delever_Time." ";?></strong>
            </td>

          

        </tr>
          <tr>
           
            <td width="auto" align="right">
                <strong style="font-size: 18px; direction: rtl;font-family:nrt;  " >ژمارە :  </strong>
            </td>
            <td width="auto" align="right" style="">
                <strong style="font-size: 19px;font-family:nrt;   " ><?php echo $Voucher_ID." ";?></strong>
            </td>

              <td width="150" align="left">
                  <strong style="font-size: 18px; direction: rtl;font-family:nrt;  " >ڕەوشی پەمپ :  </strong>
              </td>
              <td width="100" align="right" style="">
                  <strong style="font-size: 19px;font-family:nrt;   " ><?php echo $Allow_Pump." ";?></strong>
              </td>
          

        </tr>
          <tr>

              <td width="auto" align="right">
                  <strong style="font-size: 18px; direction: rtl;  " >ناوى وەرگر :</strong>
              </td>
              <td width="auto" align="right" style="">
                  <strong style="font-size: 19px;   " ><?php echo $Recivar_Name." ";?></strong>
              </td>

              <td width="150" align="left">
                  <strong style="font-size: 18px; direction: rtl;font-family:nrt; " >بڕی دەرمان :  </strong>
              </td>
              <td width="100" align="right" style="">
                  <strong style="font-size: 19px;   " ><?php echo $Darman_Amount." ";?></strong>
              </td>
          
              <td width="150" align="left">
                  <strong style="font-size: 18px; direction: rtl;font-family:nrt; " >نرخی گەیاندن :  </strong>
              </td>
              <td width="100" align="right" style="">
                  <strong style="font-size: 19px;   " ><?php echo $Delivary_Price." ";?></strong>
              </td>
        </tr>
        <tr>

<td width="auto" align="right">
    <strong style="font-size: 18px; direction: rtl;  " > چیمەنتۆی گەڕاوە :</strong>
</td>
<td width="auto" align="right" style="">
    <strong style="font-size: 19px;   " ><?php echo $Return_Cment." ";?></strong>
</td>



</tr>

    </table>

        <?php

        $sqlGetCodee = "SELECT * FROM Voucher_Item WHERE Voucher_ID='$Voucher_ID'  ";
        $sqlGetEXe = sqlsrv_query($connection, $sqlGetCodee);
        $counter = 0;
        while ($rowGetSubscriptioPricee = sqlsrv_fetch_array($sqlGetEXe)) {
            $counter++;

            $Sment_Type = $rowGetSubscriptioPricee['Sment_Type'];
             $Amount = $rowGetSubscriptioPricee['Amount'];

            $sqlGetCodewe = "SELECT * FROM Item WHERE ID='$Sment_Type'  ";
            $sqlGetEXwe = sqlsrv_query($connection, $sqlGetCodewe);
            $rowGetSubscriptioPricewe = sqlsrv_fetch_array($sqlGetEXwe);

            $ItemName = $rowGetSubscriptioPricewe['ItemName'];


        }


        ?>

    


    <table class="CementInfoTable" border="0"  align="center"  dir="rtl" style=" width: 900px;  ">
        <tr>
            <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;">ژ</th>
            <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;">ژ.پسوڵە</th>
            <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;">ژ.میکسەر</th>
            <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;">سەنتراڵ</th>
            <th style="border: solid; border-color: grey; border-width: 0.5px;font-family:nrt;">ناوی شۆفێر</th>
            <th style="border: solid; border-color: grey; border-width: 0.5px;font-family:nrt;">بڕى چیمەنتۆی م٢</th>
            <th style="border: solid; border-color: grey; border-width: 0.5px;font-family:nrt;">ڕێژەی چیمەنتۆ کگم</th>
            <th style="border: solid; border-color: grey; border-width: 0.5px;font-family:nrt;">کاتژمێر</th>
        </tr>

        <?php
        $sqlGetCodeq = "SELECT * FROM Send_Cement_Devode WHERE Voucher_ID='$Voucher_ID' and Voucher_ID='$Voucher_ID' ORDER by SCID DESC ";
        $sqlGetEXq = sqlsrv_query($connection, $sqlGetCodeq);
        $counter = 0;
        while ( $rowGetSubscriptioPriceq = sqlsrv_fetch_array($sqlGetEXq)){
            $counter++;
            $SCID = $rowGetSubscriptioPriceq['SCID'];
            $Mixser_Numer = $rowGetSubscriptioPriceq['Mixser_Numer'];
            $Mixser_Name = $rowGetSubscriptioPriceq['Mixser_Name'];
            $Cement_Amount = $rowGetSubscriptioPriceq['Cement_Amount'];
            $Send_Date = $rowGetSubscriptioPriceq['Send_Date']->format('Y/m/d');
            $Send_Time = $rowGetSubscriptioPriceq['Send_Time']->format('h:iA');

             $Central_Name = $rowGetSubscriptioPriceq['Central_Name'];
            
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
            
                echo "<tr  ><td  align='center' style='font-size: 12pt;font-family:nrt;' > " . $counter . "</td><td align='center' style='font-size: 12pt;font-family:nrt;' > " . $SCID . "</td><td align='center' style='font-size: 12pt;font-family:nrt;' > " . $Mixser_Numer . "</td><td align='center' style='font-size: 12pt;font-family:nrt;' > " . $Central_Name . "</td><td align='center' style='font-size: 12pt;font-family:nrt;' > " . $Mixser_Name . "</td><td  align='center' style='font-size: 12pt;font-family:nrt;' >" . $Cement_Amount . "</td><td align='center' style='font-size: 12pt;font-family:nrt;' >" . $ItemName . "</td><td align='center' style='font-size: 12pt;font-family:nrt;' >" . $Send_Time . "</td></tr>";
           
        }

        ?>


           
        
        <tr>
        <td colspan="6" style=' border-bottom: solid; border-width: 0.5px;  border-bottom-color:  grey;font-family:nrt;' >تێبینی:<?php echo $Order_Note; ?></td>
        </tr>

        <tr>
            <td colspan="6" style="color: white;">.</td>
        </tr>

      
    </table>
        
        
    <br> <br>
        
    
        
        
        
  <?php
 }
    }
        ?>
        

    
    </div>


<script>


    window.print();

    function myFunction() {

        window.location.href = 'SalesDailyReport.php';
    }



</script>

</body>
</html>
