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
$SCID = $_GET['SCID'];

// Update printe
$sql= "UPDATE  Send_Cement_Devode SET Printed_Value=N'1' where Voucher_ID = '$Voucher_ID' and  SCID='$SCID' ";
$sqlEX = sqlsrv_query( $connection, $sql );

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
 $Darman_Amount = $rowGetSubscriptioPrice['Darman_Amount'];
$Allow_Pump = $rowGetSubscriptioPrice['Allow_Pump'];
$Pump_Driver_Name = $rowGetSubscriptioPrice['Pump_Driver_Name'];
$Pump_Price = $rowGetSubscriptioPrice['Pump_Price'];

$Recivar_Name = $rowGetSubscriptioPrice['Recivar_Name'];
$Recivar_Number = $rowGetSubscriptioPrice['Recivar_Number'];

// مەرجی نەبونی پەمپ سفر دەرنەچێت

if($Allow_Pump == "نییە                                              ")
{
    $Pump_Driver_Name="نیە";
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
    <title>Your Company Name </title>
    <link rel="icon" href="Icon/titlicon.png" type="image/png">
</head>
    
<body style="font-family: Calibri; font-size: 20px; "  onafterprint="myFunction()">

<div style=" width: 60%;   " align="left">
<img src="Image/Hemn1-01.png" width="900" height="120">

    <hr size="1" style="background-color: grey; width:900px;  margin-left: 0px;">
<br>
    <table border="0" align="center"  dir="rtl" style="margin-right: 1%; width:900px; ">
        <tr>
            <td></td>
            <td></td>
            <td width="250" align="left">
                <strong style="font-size: 19px;  direction: rtl;font-family:nrt;font-size:13pt;" >ژمارەی پسوڵە :  </strong>
            </td>
            <td width="100" align="right" style=" width: 100px;">
                <strong style="font-size: 19px;font-family:nrt;  " ><?php echo $SCID." ".$Central_ID;?></strong>
            </td>
            <td width="150" align="left">
                <strong style="font-size: 19px;  direction: rtl;font-family:nrt;" >بەروار: </strong>
            </td>
            <td width="100" align="right" style="">
                <strong style="font-size: 19px;font-family:nrt   " ><?php echo $Delever_Date." ";?></strong>
            </td>
        </tr>

        
        

        

        <tr>
             
           
            <td width="auto" align="right">
                <strong style="font-size: 19px; direction: rtl;font-family:nrt;  " >بەڕێز :  </strong>
            </td>
            <td width="390" align="right" style="">
                <strong style="font-size: 13px;font-family:nrt;   " ><?php 
                                            
                                        
                                            
                                            echo $customer_Name_For_Order." - ".$Customer_Phone_Number;
                                              
                                       ?>
                
                </strong>
          
            </td>
          
            
            <td width="190" align="left">
                <strong style="font-size: 19px; direction: rtl;font-family:nrt;  " >زانیاری وەرگر :  </strong>
            </td>
            <td width="300" align="right" style="">
                <strong style="font-size: 13px;font-family:nrt;   " ><?php echo $Recivar_Name." - ".$Recivar_Number;?></strong>
            </td>
            
             

          

        </tr>

        <tr>
              
            
          
          <td width="150" align="right">
                <strong style="font-size: 19px; direction: rtl;font-family:nrt;  " >ناونیشان : </strong>
            </td>
            <td width="500" align="right" style="" colspan="4">
                <strong style="font-size: 19px;font-family:nrt;   " ><?php echo $Address." ";?></strong>
            </td>
            

        </tr>
      

    </table>

    <br>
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

            <th style="border: solid; border-color: grey; border-width: 0.5px;font-size: 19px; height:40px;font-family:nrt;">ژ.میکسەر</th>
            <th style="border: solid; border-color: grey; border-width: 0.5px;font-size: 19px;font-family:nrt;">ناوی شۆفێر</th>
            <th style="border: solid; border-color: grey; border-width: 0.5px;font-size: 19px;font-family:nrt;">بڕى کۆنکرێت م٣</th>
            <th style="border: solid; border-color: grey; border-width: 0.5px;font-size: 19px;font-family:nrt;">ڕێژەی چیمەنتۆ کگم</th>
<!--            <th style="border: solid; border-color: grey; border-width: 0.5px;font-size: 19px;font-family:nrt;">بڕى دەرمان لیتر / م٣</th>-->
            <th style="border: solid; border-color: grey; border-width: 0.5px;font-size: 19px;font-family:nrt;">شۆفێری پەمپ</th>
<!--            <th style="border: solid; border-color: grey; border-width: 0.5px;font-size: 19px;font-family:nrt;">نرخی پەمپ</th>-->
            <th style="border: solid; border-color: grey; border-width: 0.5px;font-size: 19px;font-family:nrt;">کاتژمێر</th>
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
            $Send_Time = $rowGetSubscriptioPrice['Send_Time']->format('h:iA');
        
//           <td align='center'  style='font-size: 19px;font-family:nrt;' >" . $Pump_Price . "</td>
//        <td align='center'  style='font-size: 19px;font-family:nrt;' >" . $Darman_Amount . "</td>
// <td align='center'  style='font-size: 19px;font-family:nrt;' >" . $Pump_Price . "</td>
//        <td align='center' style='font-size: 19px;font-family:nrt;'  >" . $Darman_Amount . "</td>
        
        
            if ($counter % 2 == 0) {
                echo "<tr  ><td align='center' style='font-size: 21px;font-family:nrt;' > " . $Mixser_Numer . "</td><td align='center' style='font-size: 21px;font-family:nrt;' > " . $Mixser_Name . "</td><td align='center' style='font-size: 21px;font-family:nrt;' >" . $Cement_Amount . "</td><td align='center'  style='font-size: 21px;font-family:nrt;' >" . $ItemName . "</td><td align='center'  style='font-size: 21px;font-family:nrt;' >" . $Pump_Driver_Name . "</td>
               
                <td align='center'  style='font-size: 19px;font-family:nrt;' >" . $Send_Time . "</td></tr>";
            } else {

                echo "<tr  ><td  align='center' style='font-size: 21px;font-family:nrt;'  > " . $Mixser_Numer . "</td><td align='center' style='font-size: 21px;font-family:nrt;' > " . $Mixser_Name . "</td><td align='center' style='font-size: 21px;font-family:nrt;' >" . $Cement_Amount . "</td><td align='center' style='font-size: 21px;font-family:nrt;' >" . $ItemName . "</td><td align='center'  style='font-size: 21px;font-family:nrt;' >" . $Pump_Driver_Name . "</td>
               
                <td align='center' style='font-size: 21px;font-family:nrt;' >" . $Send_Time . "</td></tr>";

            }


        ?>


           <tr>
            <td colspan="6" style="color: white;">.</td>
        </tr>
        
        <tr>
        <td colspan="6" style=' border-bottom: solid; border-width: 0.2px;  border-bottom-color:  grey;font-family:nrt;' >تێبینی:<?php echo $Order_Note; ?></td>
        </tr>
        <tr>
        <td colspan="6"style='font-family:nrt;' >پێویستە هەردوو کۆپیەکەی ئەم پسوڵەیە لەلایەن داواکاری کۆنکریتەوە واژۆبکرێت</td>
        </tr>
        <tr>
            <td colspan="6" style="color: white;">.</td>
        </tr>
<tr>
            <td colspan="6" style="color: white;">.</td>
        </tr>
        <tr>
            <td colspan="2" style="color: black;font-family:nrt;">کۆمپانیا :</td>
            <td></td>
            <td colspan="2" style="color: black;font-family:nrt;">وەرگر :</td>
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
