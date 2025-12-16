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
         <legend class="titleform" >ڕاپۆرتی داواکارییەکان  </legend>

         <form   action="CentarlStatuseReportForOneCentraLAfterSearch.php"  method="get" >
             <table dir="rtl" align="center" >
                 <tr>
                     <td style="color: black;">لە بەرواری </td><td style="color: black;">تا بەرواری</td>
                 </tr>
                 <tr>
                     <td><input type="date" class="From_Date" name="From_Date" id="From_Date" style="width: 100%; height: 40px;  background-color: #125e17; color: white;" required></td>
                     <td><input type="date" class="To_Date" name="To_Date" id="To_Date" style="width: 100%; height: 40px;  background-color: #125e17; color: white;" required></td>

                     <td></td>        <td><input type="submit" value="گەڕان" class="button" style="padding: 0; margin: 0;"  ></td><td></td>
                 </tr>
             </table>
         </form>



         <table class="InfoTable"  dir="rtl" align="center">
             <tr>
                 <th>ژمارە</th>
                 <th>ناوی کڕیار</th>
                 <th>ژمارەی مۆبایل</th>
                 <th>سەنتراڵ</th>
                 <th>بەرواری گەیشتن</th>
                 <th>بڕی کۆنکرێت بە مەتر</th>
                 <th>بڕی کۆنکرێتی نێردراو</th>
                 <th>ڕەوشی داواکاری</th>
                  <th>کۆتایی پێهێنان</th>


             </tr>

             <?php

//and Entry_Date ='$Date'

             $sqlGetCode = "SELECT * FROM Voucher WHERE  Accountant_Statuse ='NoRead                                            ' and Delete_Statuse='No                                                ' and Delever_Date = '$Date' ";
             $sqlGetEX =  sqlsrv_query ( $connection, $sqlGetCode );
             $counter=0;
             while ($rowGetSubscriptioPrice  = sqlsrv_fetch_array( $sqlGetEX)){

                 $Customer_Phone_Number = $rowGetSubscriptioPrice['Customer_Phone_Number'];
                 $customer_Name_For_Order = $rowGetSubscriptioPrice['customer_Name_For_Order'];
                 $Delever_Date = $rowGetSubscriptioPrice['Delever_Date']  ->format('Y/m/d');
                 $Final_Total = $rowGetSubscriptioPrice['Final_Total'];
                 $Customer_Statuse = $rowGetSubscriptioPrice['Customer_Statuse'];
                 $Voucher_Statuse = $rowGetSubscriptioPrice['Voucher_Statuse'];
                 $VID = $rowGetSubscriptioPrice['VID'];
                 $Central =$rowGetSubscriptioPrice['Central'];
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




//                 $sqlGetCodew = "SELECT * FROM Amin_Customer_Info WHERE Phone_Number like '$Customer_Phone_Number'  ";
//                 $sqlGetEXw =  sqlsrv_query ( $connection, $sqlGetCodew );
//                 $rowGetSubscriptioPricew  = sqlsrv_fetch_array( $sqlGetEXw);
//                 $Customer_Name = $rowGetSubscriptioPricew['Customer_Name'];
//
//                 if($Customer_Name == null){
//                     $sqlGetCodew = "SELECT * FROM Customer_Info WHERE Phone_Number like '$Customer_Phone_Number'  ";
//                     $sqlGetEXw =  sqlsrv_query ( $connection, $sqlGetCodew );
//                     $rowGetSubscriptioPricew  = sqlsrv_fetch_array( $sqlGetEXw);
//                     $Customer_Name = $rowGetSubscriptioPricew['Ful_Name'];
//
//                 }

                 $sqlGetCodew = "SELECT * FROM Voucher_Item WHERE Voucher_ID = '$VID'  ";
                 $sqlGetEXw =  sqlsrv_query ( $connection, $sqlGetCodew );
                 $rowGetSubscriptioPricew  = sqlsrv_fetch_array( $sqlGetEXw);
                 $Amount = $rowGetSubscriptioPricew['Amount'];


             $sqlGetCode1111 = "SELECT sum(Cement_Amount) as Cement_Amount_Total FROM Send_Cement_Devode WHERE Voucher_ID='$VID' ";
             $sqlGet1111EX =  sqlsrv_query ( $connection, $sqlGetCode1111 );
                 $rowGet1111  = sqlsrv_fetch_array( $sqlGet1111EX);
                 $Cement_Amount_Total = $rowGet1111['Cement_Amount_Total'];


                     $counter++;
                    if ($Voucher_Statuse == 'Request                                           ') {

                         echo "<tr ><td > " . $counter . " </td><td>" . $customer_Name_For_Order . "</td><td>" . $Customer_Phone_Number . "</td><td>" . $Central . "</td><td>" . $Delever_Date . "</td><td>" . $Amount . "</td><td><a href='CentarlStatuseReportForOneCentraLDetail.php?VID=".$VID."'>" . $Cement_Amount_Total . "<a></td><td/>" . $Voucher_Statuse . "</td>
                       
                       " ?>
                                     
                                     
                                     <?php
        if($Amount <= $Cement_Amount_Total ) {
            ?>
            <td style='background-color:white; font-size: 20px; '><a style='color: #262626; text-decoration: none;'
                                                                    href='ChangeCentralStatuse2.php?Voucher_ID=<?php echo $VID; ?>'>کۆتایی
                    پێهێنان</a></td>
            <?php
        }
        
                                     
                                     
                                     
                                     
                                     
                                 "   
                       
                       
                         </tr>";
  
     
                       }
                             elseif($Voucher_Statuse == 'Loading                                           ') {

                              echo "<tr  ><td style='background-color: yellow;'> " . $counter . " </td><td style='background-color: yellow;'>" . $customer_Name_For_Order . "</td><td style='background-color: yellow;'>" . $Customer_Phone_Number . "</td><td style='background-color: yellow;'>" . $Central . "</td><td style='background-color: yellow;'>" . $Delever_Date . "</td><td style='background-color: yellow;'>" . $Amount . "</td><td style='background-color: yellow;'><a href='CentarlStatuseReportForOneCentraLDetail.php?VID=".$VID."'>" . $Cement_Amount_Total . "</a></td><td style='background-color: yellow;'>" . $Voucher_Statuse . "</td>
                              
                              
                              " ?>
                                     
                                     
                                     <?php
        if($Amount <= $Cement_Amount_Total ) {
            ?>
            <td style='background-color:white; font-size: 20px; '><a style='color: #262626; text-decoration: none;'
                                                                    href='ChangeCentralStatuse2.php?Voucher_ID=<?php echo $VID; ?>'>کۆتایی
                    پێهێنان</a></td>
            <?php
        }
        
                                     
                                     
                                     
                                     
                                     
                                 "   
                              
                              </tr>";

                             }
                             else{
                                 echo "<tr  ><td style='background-color: green; color: white;' > " . $counter . " </td><td style='background-color: green; color: white;'>" . $customer_Name_For_Order . "</td><td style='background-color: green; color: white;'>" . $Customer_Phone_Number . "</td><td style='background-color: green; color: white;'>" . $Central . "</td><td style='background-color: green; color: white;'>" . $Delever_Date . "</td><td style='background-color: green; color: white;'>" . $Amount . "</td><td style='background-color: green; color: white;'><a href='CentarlStatuseReportForOneCentraLDetail.php?VID=".$VID."'>" . $Cement_Amount_Total . "</a></td><td style='background-color: green; color: white;'>" . $Voucher_Statuse . "</td> </tr>";


                             }
             }


             ?>

         </table>


     </div>

 </body>
	
</html>   


