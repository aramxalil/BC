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
        <title>کۆنکرێتی بەهادین </title>

        <link rel="icon" href="Icon/titlicon.png" type="image/png">
        <link   href="Css/General.CSS" rel="stylesheet" type="text/css">
    <link   href="Css/Main.CSS" rel="stylesheet" type="text/css">

    </head>

    <meta http-equiv="refresh" content="30">
	 
	 <body >
     <!--Header Page for All page-->
   <div class="header" >
       <a href="Logout.php"  ><img src="Icon/logout.png" class="Logout" title="Logout"> </a>
       <a href="Central.php" > &nbsp;&nbsp;&nbsp;<img src="Icon/home.png" class="Logout" title="Home"></a>
       <h3 class="CompanyName">کۆنکرێتی بەهادین</h3>
       <h3 class="UserName"><?php  echo  $FullName; ?></h3>
   </div>



     <div class="Menu" style="width: 98%;">


         <table class="InfoTable"  dir="rtl" align="center" style="width: 100%;">
             <tr>
                 <th>ژ.</th>
                 <th>کڕیار</th>
                 <th>ناونیشان</th>
                 <th>ژ. مۆبایل</th>
                 <th>بەرواری گەیشتن</th>
                 <th>کاتی گەیشتن</th>
                 <th>جۆری کۆنکرێت</th>
                 <th>بڕی مەتر</th>
                 <th>ڕۆشتوو</th>
                 <th>ماوە</th>
                 <th>ناوی شۆفێری پەمپ</th>
                 <th>پەمپ</th>
                 <th>موکەعەب</th>
                 <th>جۆری کۆنکرێت (بەکاردێ بۆ)</th>
                 <th>تێبینی سەنتراڵ</th>
                
                 <th>ناردن</th>
                 <th>پرنتکردن</th>
                 <th>كۆتای پێهێنان</th>
             </tr>

             <?php

              ////// Start Of Hawary shar
if($UserName == 'Central-HQ')
{
    $sqlGetCode = "SELECT * FROM Voucher WHERE Delete_Statuse='No                                                ' and Voucher_Statuse='Loading                                           ' and Central IN('Central1                                          ','Central4                                          ','Central6                                          ')  order by Voucher_complet_order ASC  ";
    $sqlGetEX = sqlsrv_query($connection, $sqlGetCode);
    $counter = 0;
    while ($rowGetSubscriptioPrice = sqlsrv_fetch_array($sqlGetEX)) {

        $Customer_Phone_Number = $rowGetSubscriptioPrice['Customer_Phone_Number'];
         $customer_Name_For_Order = $rowGetSubscriptioPrice['customer_Name_For_Order'];
        $Delever_Date = $rowGetSubscriptioPrice['Delever_Date']->format('Y/m/d');
        $Delever_Time = $rowGetSubscriptioPrice['Delever_Time']->format('g:iA');
        $Final_Total = $rowGetSubscriptioPrice['Final_Total'];
        $Customer_Statuse = $rowGetSubscriptioPrice['Customer_Statuse'];
        $Voucher_Statuse = $rowGetSubscriptioPrice['Voucher_Statuse'];
        $VID = $rowGetSubscriptioPrice['VID'];
        $Allow_Pump = $rowGetSubscriptioPrice['Allow_Pump'];
        $Darman_Amount = $rowGetSubscriptioPrice['Darman_Amount'];
        $Pump_Driver_Name = $rowGetSubscriptioPrice['Pump_Driver_Name'];
        $Allow_Mkaab = $rowGetSubscriptioPrice['Allow_Mkaab'];
        $SmentFor = $rowGetSubscriptioPrice['SmentFor'];
        $CentralNote = $rowGetSubscriptioPrice['CentralNote'];
         
        
      
          if($Pump_Driver_Name == '0                                                                                                   ' )
        {
            $Pump_Driver_Name = '-';
        }
        
        
        
        $Address = $rowGetSubscriptioPrice['Address'];
        $Recivar_Name = $rowGetSubscriptioPrice['Recivar_Name'];
        $Recivar_Number = $rowGetSubscriptioPrice['Recivar_Number'];
        $Edit_Date = $rowGetSubscriptioPrice['Edit_Date']->format('Y/m/d');
//
        $sqlGet = "SELECT * FROM Voucher_Item WHERE Voucher_ID = '$VID' ";
        $sqlEX =  sqlsrv_query ( $connection, $sqlGet );
        $rowGet  = sqlsrv_fetch_array( $sqlEX);
        $Amount =$rowGet['Amount'];
        $Sment_Type =$rowGet['Sment_Type'];
        //
        $sqlGet = "SELECT * FROM Item WHERE ID = '$Sment_Type' ";
        $sqlEX =  sqlsrv_query ( $connection, $sqlGet );
        $rowGet  = sqlsrv_fetch_array( $sqlEX);
        $ItemName =$rowGet['ItemName'];

//
        $sqlGetCode1 = "SELECT sum(Cement_Amount) as Cement_Amount2 FROM Send_Cement_Devode WHERE Voucher_ID='$VID'  ";
        $sqlGetEX1 = sqlsrv_query($connection, $sqlGetCode1);
        $rowGett  = sqlsrv_fetch_array( $sqlGetEX1);
        $Amount2 =$rowGett['Cement_Amount2'];

//
//        $sqlGetCodew = "SELECT * FROM Amin_Customer_Info WHERE Phone_Number like '%$Customer_Phone_Number%'  ";
//        $sqlGetEXw = sqlsrv_query($connection, $sqlGetCodew);
//        $rowGetSubscriptioPricew = sqlsrv_fetch_array($sqlGetEXw);
//        $Customer_Name = $rowGetSubscriptioPricew['Customer_Name'];
//        $Accountant = $rowGetSubscriptioPricew['Accountant'];
//
//        if ($Customer_Name == null) {
//            $sqlGetCodew = "SELECT * FROM Customer_Info WHERE Phone_Number like '%$Customer_Phone_Number%'  ";
//            $sqlGetEXw = sqlsrv_query($connection, $sqlGetCodew);
//            $rowGetSubscriptioPricew = sqlsrv_fetch_array($sqlGetEXw);
//            $Customer_Name = $rowGetSubscriptioPricew['Ful_Name'];
//            $Accountant = ' ';
//
//        }

        $sqlGetCodewm = "SELECT * FROM CentraL_Status WHERE Voucher_ID = '$VID'  ";
        $sqlGetEXwm = sqlsrv_query($connection, $sqlGetCodewm);
        $rowGetSubscriptioPricewm = sqlsrv_fetch_array($sqlGetEXwm);
        $Loding_Time = $rowGetSubscriptioPricewm['Loding_Time']->format('g:iA');
        
      
        
          $sqlGetCodeAmount = "SELECT sum(Cement_Amount) as Cement_Amount2 FROM Send_Cement_Devode WHERE Voucher_ID='$VID'  ";
                 $sqlGetAmountEX = sqlsrv_query($connection, $sqlGetCodeAmount);
                 $rowGetAmount = sqlsrv_fetch_array($sqlGetAmountEX);
                 $Cement_Amount2 = $rowGetAmount['Cement_Amount2'];
                 if($Cement_Amount2== null)
                 {
                     $Cement_Amount2=0;
                 }

        $Remain_Cement_Amount=$Amount-$Cement_Amount2;


        $counter++;

if ($Edit_Date == $Date){
    ?>
    <tr  ><td style='background-color:#FFE9AC;'> <?php echo $counter; ?></td><td style='background-color:#FFE9AC;'><?php echo $customer_Name_For_Order."(".$Recivar_Name." - ".$Recivar_Number.")"; ?></td><td style='background-color:#FFE9AC;'><?php echo $Address; ?></td><td style='background-color:#FFE9AC; width:100px;'><?php echo "  ".$Customer_Phone_Number." "; ?></td>
        <td style='background-color:#FFE9AC;'><?php echo $Delever_Date; ?></td>
         
        
        <td style='background-color:#FFE9AC;'><?php echo $Delever_Time; ?></td>
        <td style='background-color: #FFE9AC;'><?php echo $ItemName; ?></td> 
        <td style='background-color: #A9FFD3;'><?php echo $Amount; ?></td>
        <td style='background-color: #E89BAC;'><?php echo $Amount2; ?></td>
        <td style='background-color: #A9FFD3;'><?php echo $Remain_Cement_Amount; ?></td>
        <td style='background-color: #FFE9AC;'><?php echo $Pump_Driver_Name; ?></td>
        <td style='background-color:#FFE9AC;'><?php echo $Allow_Pump; ?></td>
        <td style='background-color:#FFE9AC;'><?php echo $Allow_Mkaab; ?></td>
        <td style='background-color:#FFE9AC;'><?php echo $SmentFor; ?></td>
        <td style='background-color:#FFE9AC;'><?php echo $CentralNote; ?></td>
        
        
 <td style='background-color:#FFE9AC; font-size: 20px; '><a style='color: green; text-decoration: none;' href='DivideintheCentral.php?Voucher_ID=<?php echo $VID; ?>'>ناردن</a></td>

 <td style='background-color:#FFE9AC; font-size: 20px; '><a style='text-decoration: none;' href='PrintFromCentral.php?Voucher_ID=<?php echo $VID; ?>'>پرینتکردنی کۆتایی</a></td>


        <?php
        if($Amount <= $Amount2) {
            ?>
            <td style='background-color:white; font-size: 20px; '><a style='color: #262626; text-decoration: none;'
                                                                    href='ChangeCentralStatuse.php?Voucher_ID=<?php echo $VID; ?>'>کۆتایی
                    پێهێنان</a></td>
            <?php
        }
        ?>


    </tr>
<?php
}
else{
    ?>

<tr  ><td style='background-color: #FFFCF9;'> <?php echo $counter; ?></td><td style='background-color: #FFFCF9;'><?php echo $customer_Name_For_Order."(".$Recivar_Name." - ".$Recivar_Number.")"; ?></td><td style='background-color: #FFFCF9;'><?php echo $Address; ?></td><td style='background-color: #FFFCF9; width:100px;'><?php echo "  ".$Customer_Phone_Number." "; ?></td><td style='background-color: #FFFCF9;'><?php echo $Delever_Date; ?></td>
   
    <td style='background-color: #FFFCF9;'><?php echo $Delever_Time; ?></td>

    <td style='background-color: #FFFCF9;'><?php echo " ".$ItemName." "; ?></td>
    <td style='background-color: #A9FFD3;'><?php echo $Amount; ?></td>
     <td style='background-color:#E89BAC;'><?php echo $Amount2; ?></td>
    <td style='background-color: #A9FFD3;'><?php echo $Remain_Cement_Amount; ?></td>
    <td style='background-color: #FFFCF9;'><?php echo $Pump_Driver_Name; ?></td>
    <td style='background-color: #FFFCF9;'><?php echo $Allow_Pump; ?></td>
    <td style='background-color:#FFFCF9;'><?php echo $Allow_Mkaab; ?></td>
    <td style='background-color:#FFFCF9;'><?php echo $SmentFor; ?></td>
    <td style='background-color:#FFFCF9;'><?php echo $CentralNote; ?></td>
    
    
    
             <td style='background-color: #FFFCF9; font-size: 20px; '><a style='color: green; text-decoration: none;' href='DivideintheCentral.php?Voucher_ID=<?php echo $VID; ?>'>&nbsp;&nbsp;ناردن&nbsp;&nbsp;</a></td>

             <td style='background-color: #FFFCF9; font-size: 20px; '><a style='text-decoration: none;' href='PrintFromCentral.php?Voucher_ID=<?php echo $VID; ?>'>پرینتکردنی کۆتایی</a></td>
    <?php
    if($Amount <= $Amount2) {
        ?>
        <td style='background-color: white; font-size: 20px; '><a style='color:#262626; text-decoration: none;'  href='ChangeCentralStatuse.php?Voucher_ID=<?php echo $VID; ?>'>کۆتایی پێهێنان</a></td>
        <?php
    }
    ?>

</tr>
<?php
}


    }
}
             ////// End Of Hawary shar
             
             
             ////// Start Of ChwarChra
else if( $UserName == 'Hawari-Shar2')
{
    $sqlGetCode = "SELECT * FROM Voucher WHERE   Delete_Statuse='No                                                ' and Voucher_Statuse='Loading                                           ' and Central IN('Central3                                          ','Central4                                          ','Central6                                          ')  order by Voucher_complet_order ASC  ";
    $sqlGetEX = sqlsrv_query($connection, $sqlGetCode);
    $counter = 0;
    while ($rowGetSubscriptioPrice = sqlsrv_fetch_array($sqlGetEX)) {

        $Customer_Phone_Number = $rowGetSubscriptioPrice['Customer_Phone_Number'];
          $customer_Name_For_Order = $rowGetSubscriptioPrice['customer_Name_For_Order'];
        $Delever_Date = $rowGetSubscriptioPrice['Delever_Date']->format('Y/m/d');
        $Delever_Time = $rowGetSubscriptioPrice['Delever_Time']->format('g:iA');
        $Final_Total = $rowGetSubscriptioPrice['Final_Total'];
        $Customer_Statuse = $rowGetSubscriptioPrice['Customer_Statuse'];
        $Voucher_Statuse = $rowGetSubscriptioPrice['Voucher_Statuse'];
        $VID = $rowGetSubscriptioPrice['VID'];
        $Allow_Pump = $rowGetSubscriptioPrice['Allow_Pump'];
        $Darman_Amount = $rowGetSubscriptioPrice['Darman_Amount'];
        $Pump_Driver_Name = $rowGetSubscriptioPrice['Pump_Driver_Name'];
        $Allow_Mkaab = $rowGetSubscriptioPrice['Allow_Mkaab'];
        $SmentFor = $rowGetSubscriptioPrice['SmentFor'];
        $CentralNote = $rowGetSubscriptioPrice['CentralNote'];
         
        
      
          if($Pump_Driver_Name == '0                                                                                                   ' )
        {
            $Pump_Driver_Name = '-';
        }
        
        
        
        $Address = $rowGetSubscriptioPrice['Address'];
        $Recivar_Name = $rowGetSubscriptioPrice['Recivar_Name'];
        $Recivar_Number = $rowGetSubscriptioPrice['Recivar_Number'];
        $Edit_Date = $rowGetSubscriptioPrice['Edit_Date']->format('Y/m/d');
//
        $sqlGet = "SELECT * FROM Voucher_Item WHERE Voucher_ID = '$VID' ";
        $sqlEX =  sqlsrv_query ( $connection, $sqlGet );
        $rowGet  = sqlsrv_fetch_array( $sqlEX);
        $Amount =$rowGet['Amount'];
        $Sment_Type =$rowGet['Sment_Type'];
        //
        $sqlGet = "SELECT * FROM Item WHERE ID = '$Sment_Type' ";
        $sqlEX =  sqlsrv_query ( $connection, $sqlGet );
        $rowGet  = sqlsrv_fetch_array( $sqlEX);
        $ItemName =$rowGet['ItemName'];

//
        $sqlGetCode1 = "SELECT sum(Cement_Amount) as Cement_Amount2 FROM Send_Cement_Devode WHERE Voucher_ID='$VID'  ";
        $sqlGetEX1 = sqlsrv_query($connection, $sqlGetCode1);
        $rowGett  = sqlsrv_fetch_array( $sqlGetEX1);
        $Amount2 =$rowGett['Cement_Amount2'];

//
//        $sqlGetCodew = "SELECT * FROM Amin_Customer_Info WHERE Phone_Number like '%$Customer_Phone_Number%'  ";
//        $sqlGetEXw = sqlsrv_query($connection, $sqlGetCodew);
//        $rowGetSubscriptioPricew = sqlsrv_fetch_array($sqlGetEXw);
//        $Customer_Name = $rowGetSubscriptioPricew['Customer_Name'];
//        $Accountant = $rowGetSubscriptioPricew['Accountant'];
//
//        if ($Customer_Name == null) {
//            $sqlGetCodew = "SELECT * FROM Customer_Info WHERE Phone_Number like '%$Customer_Phone_Number%'  ";
//            $sqlGetEXw = sqlsrv_query($connection, $sqlGetCodew);
//            $rowGetSubscriptioPricew = sqlsrv_fetch_array($sqlGetEXw);
//            $Customer_Name = $rowGetSubscriptioPricew['Ful_Name'];
//            $Accountant = ' ';
//
//        }

        $sqlGetCodewm = "SELECT * FROM CentraL_Status WHERE Voucher_ID = '$VID'  ";
        $sqlGetEXwm = sqlsrv_query($connection, $sqlGetCodewm);
        $rowGetSubscriptioPricewm = sqlsrv_fetch_array($sqlGetEXwm);
        $Loding_Time = $rowGetSubscriptioPricewm['Loding_Time']->format('g:iA');
        
      
        
          $sqlGetCodeAmount = "SELECT sum(Cement_Amount) as Cement_Amount2 FROM Send_Cement_Devode WHERE Voucher_ID='$VID'  ";
                 $sqlGetAmountEX = sqlsrv_query($connection, $sqlGetCodeAmount);
                 $rowGetAmount = sqlsrv_fetch_array($sqlGetAmountEX);
                 $Cement_Amount2 = $rowGetAmount['Cement_Amount2'];
                 if($Cement_Amount2== null)
                 {
                     $Cement_Amount2=0;
                 }

        $Remain_Cement_Amount=$Amount-$Cement_Amount2;


        $counter++;

if ($Edit_Date== $Date){
    ?>
    <tr  ><td style='background-color:#FFE9AC;'> <?php echo $counter; ?></td><td style='background-color:#FFE9AC;'><?php echo $customer_Name_For_Order."(".$Recivar_Name." - ".$Recivar_Number.")"; ?></td><td style='background-color:#FFE9AC;'><?php echo $Address; ?></td><td style='background-color:#FFE9AC; width:100px;'><?php echo "  ".$Customer_Phone_Number." "; ?></td>
        <td style='background-color:#FFE9AC;'><?php echo $Delever_Date; ?></td>
         
        
        <td style='background-color:#FFE9AC;'><?php echo $Delever_Time; ?></td>
        <td style='background-color: #FFE9AC;'><?php echo $ItemName; ?></td> 
        <td style='background-color: #A9FFD3;'><?php echo $Amount; ?></td>
        <td style='background-color: #E89BAC;'><?php echo $Amount2; ?></td>
        <td style='background-color: #A9FFD3;'><?php echo $Remain_Cement_Amount; ?></td>
        <td style='background-color: #FFE9AC;'><?php echo $Pump_Driver_Name; ?></td>
        <td style='background-color:#FFE9AC;'><?php echo $Allow_Pump; ?></td>
        <td style='background-color:#FFE9AC;'><?php echo $Allow_Mkaab; ?></td>
        <td style='background-color:#FFE9AC;'><?php echo $SmentFor; ?></td>
        <td style='background-color:#FFE9AC;'><?php echo $CentralNote; ?></td>
        
        
 <td style='background-color:#FFE9AC; font-size: 20px; '><a style='color: green; text-decoration: none;' href='DivideintheCentral.php?Voucher_ID=<?php echo $VID; ?>'>ناردن</a></td>

 <td style='background-color:#FFE9AC; font-size: 20px; '><a style='text-decoration: none;' href='PrintFromCentral.php?Voucher_ID=<?php echo $VID; ?>'>پرینتکردنی کۆتایی</a></td>


        <?php
        if($Amount <= $Amount2) {
            ?>
            <td style='background-color:white; font-size: 20px; '><a style='color: #262626; text-decoration: none;'
                                                                    href='ChangeCentralStatuse.php?Voucher_ID=<?php echo $VID; ?>'>کۆتایی
                    پێهێنان</a></td>
            <?php
        }
        ?>


    </tr>
<?php
}
else{
    ?>

<tr  ><td style='background-color: #FFFCF9;'> <?php echo $counter; ?></td><td style='background-color: #FFFCF9;'><?php echo $customer_Name_For_Order."(".$Recivar_Name." - ".$Recivar_Number.")"; ?></td><td style='background-color: #FFFCF9;'><?php echo $Address; ?></td><td style='background-color: #FFFCF9; width:100px;'><?php echo "  ".$Customer_Phone_Number." "; ?></td><td style='background-color: #FFFCF9;'><?php echo $Delever_Date; ?></td>
   
    <td style='background-color: #FFFCF9;'><?php echo $Delever_Time; ?></td>

    <td style='background-color: #FFFCF9;'><?php echo " ".$ItemName." "; ?></td>
    <td style='background-color: #A9FFD3;'><?php echo $Amount; ?></td>
     <td style='background-color:#E89BAC;'><?php echo $Amount2; ?></td>
    <td style='background-color: #A9FFD3;'><?php echo $Remain_Cement_Amount; ?></td>
    <td style='background-color: #FFFCF9;'><?php echo $Pump_Driver_Name; ?></td>
    <td style='background-color: #FFFCF9;'><?php echo $Allow_Pump; ?></td>
    <td style='background-color:#FFFCF9;'><?php echo $Allow_Mkaab; ?></td>
    <td style='background-color:#FFFCF9;'><?php echo $SmentFor; ?></td>
    <td style='background-color:#FFFCF9;'><?php echo $CentralNote; ?></td>
    
    
    
             <td style='background-color: #FFFCF9; font-size: 20px; '><a style='color: green; text-decoration: none;' href='DivideintheCentral.php?Voucher_ID=<?php echo $VID; ?>'>&nbsp;&nbsp;ناردن&nbsp;&nbsp;</a></td>

             <td style='background-color: #FFFCF9; font-size: 20px; '><a style='text-decoration: none;' href='PrintFromCentral.php?Voucher_ID=<?php echo $VID; ?>'>پرینتکردنی کۆتایی</a></td>
    <?php
    if($Amount <= $Amount2) {
        ?>
        <td style='background-color: white; font-size: 20px; '><a style='color:#262626; text-decoration: none;'  href='ChangeCentralStatuse.php?Voucher_ID=<?php echo $VID; ?>'>کۆتایی پێهێنان</a></td>
        <?php
    }
    ?>

</tr>
<?php
}


    }
}
           
             ////// End Of ChwarChra
             
                          ////// Start Of sitak
else if( $UserName == 'Central-Sitak')
{
    $sqlGetCode = "SELECT * FROM Voucher WHERE Central = 'Central2                                          '  and  Delete_Statuse='No                                                ' and Voucher_Statuse='Loading                                           ' order by Voucher_complet_order ASC  ";
    $sqlGetEX = sqlsrv_query($connection, $sqlGetCode);
    $counter = 0;
    while ($rowGetSubscriptioPrice = sqlsrv_fetch_array($sqlGetEX)) {

        $Customer_Phone_Number = $rowGetSubscriptioPrice['Customer_Phone_Number'];
          $customer_Name_For_Order = $rowGetSubscriptioPrice['customer_Name_For_Order'];
        $Delever_Date = $rowGetSubscriptioPrice['Delever_Date']->format('Y/m/d');
        $Delever_Time = $rowGetSubscriptioPrice['Delever_Time']->format('g:iA');
        $Final_Total = $rowGetSubscriptioPrice['Final_Total'];
        $Customer_Statuse = $rowGetSubscriptioPrice['Customer_Statuse'];
        $Voucher_Statuse = $rowGetSubscriptioPrice['Voucher_Statuse'];
        $VID = $rowGetSubscriptioPrice['VID'];
        $Allow_Pump = $rowGetSubscriptioPrice['Allow_Pump'];
        $Darman_Amount = $rowGetSubscriptioPrice['Darman_Amount'];
        $Pump_Driver_Name = $rowGetSubscriptioPrice['Pump_Driver_Name'];
        $Allow_Mkaab = $rowGetSubscriptioPrice['Allow_Mkaab'];
        $SmentFor = $rowGetSubscriptioPrice['SmentFor'];
        $CentralNote = $rowGetSubscriptioPrice['CentralNote'];
         
        
      
          if($Pump_Driver_Name == '0                                                                                                   ' )
        {
            $Pump_Driver_Name = '-';
        }
        
        
        
        $Address = $rowGetSubscriptioPrice['Address'];
        $Recivar_Name = $rowGetSubscriptioPrice['Recivar_Name'];
        $Recivar_Number = $rowGetSubscriptioPrice['Recivar_Number'];
        $Edit_Date = $rowGetSubscriptioPrice['Edit_Date']->format('Y/m/d');
//
        $sqlGet = "SELECT * FROM Voucher_Item WHERE Voucher_ID = '$VID' ";
        $sqlEX =  sqlsrv_query ( $connection, $sqlGet );
        $rowGet  = sqlsrv_fetch_array( $sqlEX);
        $Amount =$rowGet['Amount'];
        $Sment_Type =$rowGet['Sment_Type'];
        //
        $sqlGet = "SELECT * FROM Item WHERE ID = '$Sment_Type' ";
        $sqlEX =  sqlsrv_query ( $connection, $sqlGet );
        $rowGet  = sqlsrv_fetch_array( $sqlEX);
        $ItemName =$rowGet['ItemName'];

//
        $sqlGetCode1 = "SELECT sum(Cement_Amount) as Cement_Amount2 FROM Send_Cement_Devode WHERE Voucher_ID='$VID'  ";
        $sqlGetEX1 = sqlsrv_query($connection, $sqlGetCode1);
        $rowGett  = sqlsrv_fetch_array( $sqlGetEX1);
        $Amount2 =$rowGett['Cement_Amount2'];

//
//        $sqlGetCodew = "SELECT * FROM Amin_Customer_Info WHERE Phone_Number like '%$Customer_Phone_Number%'  ";
//        $sqlGetEXw = sqlsrv_query($connection, $sqlGetCodew);
//        $rowGetSubscriptioPricew = sqlsrv_fetch_array($sqlGetEXw);
//        $Customer_Name = $rowGetSubscriptioPricew['Customer_Name'];
//        $Accountant = $rowGetSubscriptioPricew['Accountant'];
//
//        if ($Customer_Name == null) {
//            $sqlGetCodew = "SELECT * FROM Customer_Info WHERE Phone_Number like '%$Customer_Phone_Number%'  ";
//            $sqlGetEXw = sqlsrv_query($connection, $sqlGetCodew);
//            $rowGetSubscriptioPricew = sqlsrv_fetch_array($sqlGetEXw);
//            $Customer_Name = $rowGetSubscriptioPricew['Ful_Name'];
//            $Accountant = ' ';
//
//        }

        $sqlGetCodewm = "SELECT * FROM CentraL_Status WHERE Voucher_ID = '$VID'  ";
        $sqlGetEXwm = sqlsrv_query($connection, $sqlGetCodewm);
        $rowGetSubscriptioPricewm = sqlsrv_fetch_array($sqlGetEXwm);
        $Loding_Time = $rowGetSubscriptioPricewm['Loding_Time']->format('g:iA');
        
      
        
          $sqlGetCodeAmount = "SELECT sum(Cement_Amount) as Cement_Amount2 FROM Send_Cement_Devode WHERE Voucher_ID='$VID'  ";
                 $sqlGetAmountEX = sqlsrv_query($connection, $sqlGetCodeAmount);
                 $rowGetAmount = sqlsrv_fetch_array($sqlGetAmountEX);
                 $Cement_Amount2 = $rowGetAmount['Cement_Amount2'];
                 if($Cement_Amount2== null)
                 {
                     $Cement_Amount2=0;
                 }

        $Remain_Cement_Amount=$Amount-$Cement_Amount2;


        $counter++;

if ($Edit_Date== $Date){
    ?>
    <tr  ><td style='background-color:#FFE9AC;'> <?php echo $counter; ?></td><td style='background-color:#FFE9AC;'><?php echo $customer_Name_For_Order."(".$Recivar_Name." - ".$Recivar_Number.")"; ?></td><td style='background-color:#FFE9AC;'><?php echo $Address; ?></td><td style='background-color:#FFE9AC; width:100px;'><?php echo "  ".$Customer_Phone_Number." "; ?></td>
        <td style='background-color:#FFE9AC;'><?php echo $Delever_Date; ?></td>
         
        
        <td style='background-color:#FFE9AC;'><?php echo $Delever_Time; ?></td>
        <td style='background-color: #FFE9AC;'><?php echo $ItemName; ?></td> 
        <td style='background-color: #A9FFD3;'><?php echo $Amount; ?></td>
        <td style='background-color: #E89BAC;'><?php echo $Amount2; ?></td>
        <td style='background-color: #A9FFD3;'><?php echo $Remain_Cement_Amount; ?></td>
        <td style='background-color: #FFE9AC;'><?php echo $Pump_Driver_Name; ?></td>
        <td style='background-color:#FFE9AC;'><?php echo $Allow_Pump; ?></td>
        <td style='background-color:#FFE9AC;'><?php echo $Allow_Mkaab; ?></td>
        <td style='background-color:#FFE9AC;'><?php echo $SmentFor; ?></td>
        <td style='background-color:#FFE9AC;'><?php echo $CentralNote; ?></td>
        
        
 <td style='background-color:#FFE9AC; font-size: 20px; '><a style='color: green; text-decoration: none;' href='DivideintheCentral.php?Voucher_ID=<?php echo $VID; ?>'>ناردن</a></td>

 <td style='background-color:#FFE9AC; font-size: 20px; '><a style='text-decoration: none;' href='PrintFromCentral.php?Voucher_ID=<?php echo $VID; ?>'>پرینتکردنی کۆتایی</a></td>


        <?php
        if($Amount <= $Amount2) {
            ?>
            <td style='background-color:white; font-size: 20px; '><a style='color: #262626; text-decoration: none;'
                                                                    href='ChangeCentralStatuse.php?Voucher_ID=<?php echo $VID; ?>'>کۆتایی
                    پێهێنان</a></td>
            <?php
        }
        ?>


    </tr>
<?php
}
else{
    ?>

<tr  ><td style='background-color: #FFFCF9;'> <?php echo $counter; ?></td><td style='background-color: #FFFCF9;'><?php echo $customer_Name_For_Order."(".$Recivar_Name." - ".$Recivar_Number.")"; ?></td><td style='background-color: #FFFCF9;'><?php echo $Address; ?></td><td style='background-color: #FFFCF9; width:100px;'><?php echo "  ".$Customer_Phone_Number." "; ?></td><td style='background-color: #FFFCF9;'><?php echo $Delever_Date; ?></td>
   
    <td style='background-color: #FFFCF9;'><?php echo $Delever_Time; ?></td>

    <td style='background-color: #FFFCF9;'><?php echo " ".$ItemName." "; ?></td>
    <td style='background-color: #A9FFD3;'><?php echo $Amount; ?></td>
     <td style='background-color:#E89BAC;'><?php echo $Amount2; ?></td>
    <td style='background-color: #A9FFD3;'><?php echo $Remain_Cement_Amount; ?></td>
    <td style='background-color: #FFFCF9;'><?php echo $Pump_Driver_Name; ?></td>
    <td style='background-color: #FFFCF9;'><?php echo $Allow_Pump; ?></td>
    <td style='background-color:#FFFCF9;'><?php echo $Allow_Mkaab; ?></td>
    <td style='background-color:#FFFCF9;'><?php echo $SmentFor; ?></td>
    <td style='background-color:#FFFCF9;'><?php echo $CentralNote; ?></td>
    
    
    
             <td style='background-color: #FFFCF9; font-size: 20px; '><a style='color: green; text-decoration: none;' href='DivideintheCentral.php?Voucher_ID=<?php echo $VID; ?>'>&nbsp;&nbsp;ناردن&nbsp;&nbsp;</a></td>

             <td style='background-color: #FFFCF9; font-size: 20px; '><a style='text-decoration: none;' href='PrintFromCentral.php?Voucher_ID=<?php echo $VID; ?>'>پرینتکردنی کۆتایی</a></td>
    <?php
    if($Amount <= $Amount2) {
        ?>
        <td style='background-color: white; font-size: 20px; '><a style='color:#262626; text-decoration: none;'  href='ChangeCentralStatuse.php?Voucher_ID=<?php echo $VID; ?>'>کۆتایی پێهێنان</a></td>
        <?php
    }
    ?>

</tr>
<?php
}


    }
}
             ////// End of sitak
             
                                       ////// Start Of Qwlaraysy
else if( $UserName == 'Central-Qularaysi')
{
    $sqlGetCode = "SELECT * FROM Voucher WHERE   Delete_Statuse='No                                                ' and Voucher_Statuse='Loading                                           ' and Central IN('Central5                                          ','Central6                                          ') order by Voucher_complet_order ASC  ";
    $sqlGetEX = sqlsrv_query($connection, $sqlGetCode);
    $counter = 0;
    while ($rowGetSubscriptioPrice = sqlsrv_fetch_array($sqlGetEX)) {

        $Customer_Phone_Number = $rowGetSubscriptioPrice['Customer_Phone_Number'];
          $customer_Name_For_Order = $rowGetSubscriptioPrice['customer_Name_For_Order'];
        $Delever_Date = $rowGetSubscriptioPrice['Delever_Date']->format('Y/m/d');
        $Delever_Time = $rowGetSubscriptioPrice['Delever_Time']->format('g:iA');
        $Final_Total = $rowGetSubscriptioPrice['Final_Total'];
        $Customer_Statuse = $rowGetSubscriptioPrice['Customer_Statuse'];
        $Voucher_Statuse = $rowGetSubscriptioPrice['Voucher_Statuse'];
        $VID = $rowGetSubscriptioPrice['VID'];
        $Allow_Pump = $rowGetSubscriptioPrice['Allow_Pump'];
        $Darman_Amount = $rowGetSubscriptioPrice['Darman_Amount'];
        $Pump_Driver_Name = $rowGetSubscriptioPrice['Pump_Driver_Name'];
        $Allow_Mkaab = $rowGetSubscriptioPrice['Allow_Mkaab'];
        $SmentFor = $rowGetSubscriptioPrice['SmentFor'];
        $CentralNote = $rowGetSubscriptioPrice['CentralNote'];
         
        
      
          if($Pump_Driver_Name == '0                                                                                                   ' )
        {
            $Pump_Driver_Name = '-';
        }
        
        
        
        $Address = $rowGetSubscriptioPrice['Address'];
        $Recivar_Name = $rowGetSubscriptioPrice['Recivar_Name'];
        $Recivar_Number = $rowGetSubscriptioPrice['Recivar_Number'];
        $Edit_Date = $rowGetSubscriptioPrice['Edit_Date']->format('Y/m/d');
//
        $sqlGet = "SELECT * FROM Voucher_Item WHERE Voucher_ID = '$VID' ";
        $sqlEX =  sqlsrv_query ( $connection, $sqlGet );
        $rowGet  = sqlsrv_fetch_array( $sqlEX);
        $Amount =$rowGet['Amount'];
        $Sment_Type =$rowGet['Sment_Type'];
        //
        $sqlGet = "SELECT * FROM Item WHERE ID = '$Sment_Type' ";
        $sqlEX =  sqlsrv_query ( $connection, $sqlGet );
        $rowGet  = sqlsrv_fetch_array( $sqlEX);
        $ItemName =$rowGet['ItemName'];

//
        $sqlGetCode1 = "SELECT sum(Cement_Amount) as Cement_Amount2 FROM Send_Cement_Devode WHERE Voucher_ID='$VID'  ";
        $sqlGetEX1 = sqlsrv_query($connection, $sqlGetCode1);
        $rowGett  = sqlsrv_fetch_array( $sqlGetEX1);
        $Amount2 =$rowGett['Cement_Amount2'];

//
//        $sqlGetCodew = "SELECT * FROM Amin_Customer_Info WHERE Phone_Number like '%$Customer_Phone_Number%'  ";
//        $sqlGetEXw = sqlsrv_query($connection, $sqlGetCodew);
//        $rowGetSubscriptioPricew = sqlsrv_fetch_array($sqlGetEXw);
//        $Customer_Name = $rowGetSubscriptioPricew['Customer_Name'];
//        $Accountant = $rowGetSubscriptioPricew['Accountant'];
//
//        if ($Customer_Name == null) {
//            $sqlGetCodew = "SELECT * FROM Customer_Info WHERE Phone_Number like '%$Customer_Phone_Number%'  ";
//            $sqlGetEXw = sqlsrv_query($connection, $sqlGetCodew);
//            $rowGetSubscriptioPricew = sqlsrv_fetch_array($sqlGetEXw);
//            $Customer_Name = $rowGetSubscriptioPricew['Ful_Name'];
//            $Accountant = ' ';
//
//        }

        $sqlGetCodewm = "SELECT * FROM CentraL_Status WHERE Voucher_ID = '$VID'  ";
        $sqlGetEXwm = sqlsrv_query($connection, $sqlGetCodewm);
        $rowGetSubscriptioPricewm = sqlsrv_fetch_array($sqlGetEXwm);
        $Loding_Time = $rowGetSubscriptioPricewm['Loding_Time']->format('g:iA');
        
      
        
          $sqlGetCodeAmount = "SELECT sum(Cement_Amount) as Cement_Amount2 FROM Send_Cement_Devode WHERE Voucher_ID='$VID'  ";
                 $sqlGetAmountEX = sqlsrv_query($connection, $sqlGetCodeAmount);
                 $rowGetAmount = sqlsrv_fetch_array($sqlGetAmountEX);
                 $Cement_Amount2 = $rowGetAmount['Cement_Amount2'];
                 if($Cement_Amount2== null)
                 {
                     $Cement_Amount2=0;
                 }

        $Remain_Cement_Amount=$Amount-$Cement_Amount2;


        $counter++;

if ($Edit_Date== $Date){
    ?>
    <tr  ><td style='background-color:#FFE9AC;'> <?php echo $counter; ?></td><td style='background-color:#FFE9AC;'><?php echo $customer_Name_For_Order."(".$Recivar_Name." - ".$Recivar_Number.")"; ?></td><td style='background-color:#FFE9AC;'><?php echo $Address; ?></td><td style='background-color:#FFE9AC; width:100px;'><?php echo "  ".$Customer_Phone_Number." "; ?></td>
        <td style='background-color:#FFE9AC;'><?php echo $Delever_Date; ?></td>
         
        
        <td style='background-color:#FFE9AC;'><?php echo $Delever_Time; ?></td>
        <td style='background-color: #FFE9AC;'><?php echo $ItemName; ?></td> 
        <td style='background-color: #A9FFD3;'><?php echo $Amount; ?></td>
        <td style='background-color: #E89BAC;'><?php echo $Amount2; ?></td>
        <td style='background-color: #A9FFD3;'><?php echo $Remain_Cement_Amount; ?></td>
        <td style='background-color: #FFE9AC;'><?php echo $Pump_Driver_Name; ?></td>
        <td style='background-color:#FFE9AC;'><?php echo $Allow_Pump; ?></td>
        <td style='background-color:#FFE9AC;'><?php echo $Allow_Mkaab; ?></td>
        <td style='background-color:#FFE9AC;'><?php echo $SmentFor; ?></td>
        <td style='background-color:#FFE9AC;'><?php echo $CentralNote; ?></td>
        
        
 <td style='background-color:#FFE9AC; font-size: 20px; '><a style='color: green; text-decoration: none;' href='DivideintheCentral.php?Voucher_ID=<?php echo $VID; ?>'>ناردن</a></td>

 <td style='background-color:#FFE9AC; font-size: 20px; '><a style='text-decoration: none;' href='PrintFromCentral.php?Voucher_ID=<?php echo $VID; ?>'>پرینتکردنی کۆتایی</a></td>


        <?php
        if($Amount <= $Amount2) {
            ?>
            <td style='background-color:white; font-size: 20px; '><a style='color: #262626; text-decoration: none;'
                                                                    href='ChangeCentralStatuse.php?Voucher_ID=<?php echo $VID; ?>'>کۆتایی
                    پێهێنان</a></td>
            <?php
        }
        ?>


    </tr>
<?php
}
else{
    ?>

<tr  ><td style='background-color: #FFFCF9;'> <?php echo $counter; ?></td><td style='background-color: #FFFCF9;'><?php echo $customer_Name_For_Order."(".$Recivar_Name." - ".$Recivar_Number.")"; ?></td><td style='background-color: #FFFCF9;'><?php echo $Address; ?></td><td style='background-color: #FFFCF9; width:100px;'><?php echo "  ".$Customer_Phone_Number." "; ?></td><td style='background-color: #FFFCF9;'><?php echo $Delever_Date; ?></td>
   
    <td style='background-color: #FFFCF9;'><?php echo $Delever_Time; ?></td>

    <td style='background-color: #FFFCF9;'><?php echo " ".$ItemName." "; ?></td>
    <td style='background-color: #A9FFD3;'><?php echo $Amount; ?></td>
     <td style='background-color:#E89BAC;'><?php echo $Amount2; ?></td>
    <td style='background-color: #A9FFD3;'><?php echo $Remain_Cement_Amount; ?></td>
    <td style='background-color: #FFFCF9;'><?php echo $Pump_Driver_Name; ?></td>
    <td style='background-color: #FFFCF9;'><?php echo $Allow_Pump; ?></td>
    <td style='background-color:#FFFCF9;'><?php echo $Allow_Mkaab; ?></td>
    <td style='background-color:#FFFCF9;'><?php echo $SmentFor; ?></td>
    <td style='background-color:#FFFCF9;'><?php echo $CentralNote; ?></td>
    
    
    
             <td style='background-color: #FFFCF9; font-size: 20px; '><a style='color: green; text-decoration: none;' href='DivideintheCentral.php?Voucher_ID=<?php echo $VID; ?>'>&nbsp;&nbsp;ناردن&nbsp;&nbsp;</a></td>

             <td style='background-color: #FFFCF9; font-size: 20px; '><a style='text-decoration: none;' href='PrintFromCentral.php?Voucher_ID=<?php echo $VID; ?>'>پرینتکردنی کۆتایی</a></td>
    <?php
    if($Amount <= $Amount2) {
        ?>
        <td style='background-color: white; font-size: 20px; '><a style='color:#262626; text-decoration: none;'  href='ChangeCentralStatuse.php?Voucher_ID=<?php echo $VID; ?>'>کۆتایی پێهێنان</a></td>
        <?php
    }
    ?>

</tr>
<?php
}


    }
}
             ////// End of َQwlaraysy
             
             
             
             
             // start all
             else
                 {
    $sqlGetCode = "SELECT * FROM Voucher WHERE  Delete_Statuse='No                                                ' and Voucher_Statuse='Loading                                           ' order by Voucher_complet_order ASC  ";
    $sqlGetEX = sqlsrv_query($connection, $sqlGetCode);
    $counter = 0;
    while ($rowGetSubscriptioPrice = sqlsrv_fetch_array($sqlGetEX)) {

        $Customer_Phone_Number = $rowGetSubscriptioPrice['Customer_Phone_Number'];
          $customer_Name_For_Order = $rowGetSubscriptioPrice['customer_Name_For_Order'];
        $Delever_Date = $rowGetSubscriptioPrice['Delever_Date']->format('Y/m/d');
        $Delever_Time = $rowGetSubscriptioPrice['Delever_Time']->format('g:iA');
        $Final_Total = $rowGetSubscriptioPrice['Final_Total'];
        $Customer_Statuse = $rowGetSubscriptioPrice['Customer_Statuse'];
        $Voucher_Statuse = $rowGetSubscriptioPrice['Voucher_Statuse'];
        $VID = $rowGetSubscriptioPrice['VID'];
        $Allow_Pump = $rowGetSubscriptioPrice['Allow_Pump'];
        $Darman_Amount = $rowGetSubscriptioPrice['Darman_Amount'];
        $Pump_Driver_Name = $rowGetSubscriptioPrice['Pump_Driver_Name'];
        $Allow_Mkaab = $rowGetSubscriptioPrice['Allow_Mkaab'];
        $SmentFor = $rowGetSubscriptioPrice['SmentFor'];
        $CentralNote = $rowGetSubscriptioPrice['CentralNote'];
         
        
      
          if($Pump_Driver_Name == '0                                                                                                   ' )
        {
            $Pump_Driver_Name = '-';
        }
        
        
        
        $Address = $rowGetSubscriptioPrice['Address'];
        $Recivar_Name = $rowGetSubscriptioPrice['Recivar_Name'];
        $Recivar_Number = $rowGetSubscriptioPrice['Recivar_Number'];
        $Edit_Date = $rowGetSubscriptioPrice['Edit_Date']->format('Y/m/d');
//
        $sqlGet = "SELECT * FROM Voucher_Item WHERE Voucher_ID = '$VID' ";
        $sqlEX =  sqlsrv_query ( $connection, $sqlGet );
        $rowGet  = sqlsrv_fetch_array( $sqlEX);
        $Amount =$rowGet['Amount'];
        $Sment_Type =$rowGet['Sment_Type'];
        //
        $sqlGet = "SELECT * FROM Item WHERE ID = '$Sment_Type' ";
        $sqlEX =  sqlsrv_query ( $connection, $sqlGet );
        $rowGet  = sqlsrv_fetch_array( $sqlEX);
        $ItemName =$rowGet['ItemName'];

//
        $sqlGetCode1 = "SELECT sum(Cement_Amount) as Cement_Amount2 FROM Send_Cement_Devode WHERE Voucher_ID='$VID'  ";
        $sqlGetEX1 = sqlsrv_query($connection, $sqlGetCode1);
        $rowGett  = sqlsrv_fetch_array( $sqlGetEX1);
        $Amount2 =$rowGett['Cement_Amount2'];

//
//        $sqlGetCodew = "SELECT * FROM Amin_Customer_Info WHERE Phone_Number like '%$Customer_Phone_Number%'  ";
//        $sqlGetEXw = sqlsrv_query($connection, $sqlGetCodew);
//        $rowGetSubscriptioPricew = sqlsrv_fetch_array($sqlGetEXw);
//        $Customer_Name = $rowGetSubscriptioPricew['Customer_Name'];
//        $Accountant = $rowGetSubscriptioPricew['Accountant'];
//
//        if ($Customer_Name == null) {
//            $sqlGetCodew = "SELECT * FROM Customer_Info WHERE Phone_Number like '%$Customer_Phone_Number%'  ";
//            $sqlGetEXw = sqlsrv_query($connection, $sqlGetCodew);
//            $rowGetSubscriptioPricew = sqlsrv_fetch_array($sqlGetEXw);
//            $Customer_Name = $rowGetSubscriptioPricew['Ful_Name'];
//            $Accountant = ' ';
//
//        }

        $sqlGetCodewm = "SELECT * FROM CentraL_Status WHERE Voucher_ID = '$VID'  ";
        $sqlGetEXwm = sqlsrv_query($connection, $sqlGetCodewm);
        $rowGetSubscriptioPricewm = sqlsrv_fetch_array($sqlGetEXwm);
        $Loding_Time = $rowGetSubscriptioPricewm['Loding_Time']->format('g:iA');
        
      
        
          $sqlGetCodeAmount = "SELECT sum(Cement_Amount) as Cement_Amount2 FROM Send_Cement_Devode WHERE Voucher_ID='$VID'  ";
                 $sqlGetAmountEX = sqlsrv_query($connection, $sqlGetCodeAmount);
                 $rowGetAmount = sqlsrv_fetch_array($sqlGetAmountEX);
                 $Cement_Amount2 = $rowGetAmount['Cement_Amount2'];
                 if($Cement_Amount2== null)
                 {
                     $Cement_Amount2=0;
                 }

        $Remain_Cement_Amount=$Amount-$Cement_Amount2;


        $counter++;

if ($Edit_Date== $Date){
    ?>
    <tr  ><td style='background-color:#FFE9AC;'> <?php echo $counter; ?></td><td style='background-color:#FFE9AC;'><?php echo $customer_Name_For_Order."(".$Recivar_Name." - ".$Recivar_Number.")"; ?></td><td style='background-color:#FFE9AC;'><?php echo $Address; ?></td><td style='background-color:#FFE9AC; width:100px;'><?php echo "  ".$Customer_Phone_Number." "; ?></td>
        <td style='background-color:#FFE9AC;'><?php echo $Delever_Date; ?></td>
         
        
        <td style='background-color:#FFE9AC;'><?php echo $Delever_Time; ?></td>
        <td style='background-color: #FFE9AC;'><?php echo $ItemName; ?></td> 
        <td style='background-color: #A9FFD3;'><?php echo $Amount; ?></td>
        <td style='background-color: #E89BAC;'><?php echo $Amount2; ?></td>
        <td style='background-color: #A9FFD3;'><?php echo $Remain_Cement_Amount; ?></td>
        <td style='background-color: #FFE9AC;'><?php echo $Pump_Driver_Name; ?></td>
        <td style='background-color:#FFE9AC;'><?php echo $Allow_Pump; ?></td>
        <td style='background-color:#FFE9AC;'><?php echo $Allow_Mkaab; ?></td>
        <td style='background-color:#FFE9AC;'><?php echo $SmentFor; ?></td>
        <td style='background-color:#FFE9AC;'><?php echo $CentralNote; ?></td>
        
        
 <td style='background-color:#FFE9AC; font-size: 20px; '><a style='color: green; text-decoration: none;' href='DivideintheCentral.php?Voucher_ID=<?php echo $VID; ?>'>ناردن</a></td>

 <td style='background-color:#FFE9AC; font-size: 20px; '><a style='text-decoration: none;' href='PrintFromCentral.php?Voucher_ID=<?php echo $VID; ?>'>پرینتکردنی کۆتایی</a></td>


        <?php
        if($Amount <= $Amount2) {
            ?>
            <td style='background-color:white; font-size: 20px; '><a style='color: #262626; text-decoration: none;'
                                                                    href='ChangeCentralStatuse.php?Voucher_ID=<?php echo $VID; ?>'>کۆتایی
                    پێهێنان</a></td>
            <?php
        }
        ?>


    </tr>
<?php
}
else{
    ?>

<tr  ><td style='background-color: #FFFCF9;'> <?php echo $counter; ?></td><td style='background-color: #FFFCF9;'><?php echo $customer_Name_For_Order."(".$Recivar_Name." - ".$Recivar_Number.")"; ?></td><td style='background-color: #FFFCF9;'><?php echo $Address; ?></td><td style='background-color: #FFFCF9; width:100px;'><?php echo "  ".$Customer_Phone_Number." "; ?></td><td style='background-color: #FFFCF9;'><?php echo $Delever_Date; ?></td>
   
    <td style='background-color: #FFFCF9;'><?php echo $Delever_Time; ?></td>

    <td style='background-color: #FFFCF9;'><?php echo " ".$ItemName." "; ?></td>
    <td style='background-color: #A9FFD3;'><?php echo $Amount; ?></td>
     <td style='background-color:#E89BAC;'><?php echo $Amount2; ?></td>
    <td style='background-color: #A9FFD3;'><?php echo $Remain_Cement_Amount; ?></td>
    <td style='background-color: #FFFCF9;'><?php echo $Pump_Driver_Name; ?></td>
    <td style='background-color: #FFFCF9;'><?php echo $Allow_Pump; ?></td>
    <td style='background-color:#FFFCF9;'><?php echo $Allow_Mkaab; ?></td>
    <td style='background-color:#FFFCF9;'><?php echo $SmentFor; ?></td>
    <td style='background-color:#FFFCF9;'><?php echo $CentralNote; ?></td>
    
    
    
             <td style='background-color: #FFFCF9; font-size: 20px; '><a style='color: green; text-decoration: none;' href='DivideintheCentral.php?Voucher_ID=<?php echo $VID; ?>'>&nbsp;&nbsp;ناردن&nbsp;&nbsp;</a></td>

             <td style='background-color: #FFFCF9; font-size: 20px; '><a style='text-decoration: none;' href='PrintFromCentral.php?Voucher_ID=<?php echo $VID; ?>'>پرینتکردنی کۆتایی</a></td>
    <?php
    if($Amount <= $Amount2) {
        ?>
        <td style='background-color: white; font-size: 20px; '><a style='color:#262626; text-decoration: none;'  href='ChangeCentralStatuse.php?Voucher_ID=<?php echo $VID; ?>'>کۆتایی پێهێنان</a></td>
        <?php
    }
    ?>

</tr>
<?php
}


    }
}   /// end all
                      ?>

         </table>


     </div>

 </body>
	
</html>



<script language="javascript">
    setTimeout(function(){
        window.location.reload(1);
    }, 50000);
</script>