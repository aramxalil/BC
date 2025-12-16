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
         <legend class="titleform" >ڕاپۆرتی ڕەوشی فرۆشی ئەمڕۆ </legend>



         <table class="InfoTable"  dir="rtl" align="center">
             <tr>
             <th>ژمارە</th>
             <th >ناوی کڕیار</th>
                 <th>ژمارەی مۆبایل</th>
             <th>بەرواری گەیشتن</th>
                 <th>کۆی فرۆش</th>
                 <th>ڕەوشی مشتەری</th>
                 <th>ڕەوشی داواکاری</th>
                 <th>ڕەوشی بینین</th>

             </tr>

             <?php



             $sqlGetCode = "SELECT * FROM Voucher WHERE Entry_Date ='$Date' and Accountant_Statuse ='NoRead                                            ' and Delete_Statuse='No                                                ' ";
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


//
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



                     $counter++;
                     if ($Voucher_Statuse == 'Request                                           ') {

                         echo "<tr ><td > " . $counter . " </td><td>" . $customer_Name_For_Order . "</td><td>" . $Customer_Phone_Number . "</td><td>" . $Delever_Date . "</td><td>" . $Final_Total . "$</td><td>" . $Customer_Statuse . "</td><td>" . $Voucher_Statuse . "</td></tr>";

                       }
                             elseif($Voucher_Statuse == 'Loading                                           ') {

                              echo "<tr  ><td style='background-color: yellow;'> " . $counter . " </td><td style='background-color: yellow;'>" . $customer_Name_For_Order . "</td><td style='background-color: yellow;'>" . $Customer_Phone_Number . "</td><td style='background-color: yellow;'>" . $Delever_Date . "</td><td style='background-color: yellow;'>" . $Final_Total . "$</td><td style='background-color: yellow;'>" . $Customer_Statuse . "</td><td style='background-color: yellow;'>" . $Voucher_Statuse . "</td></tr>";

                             }
                             else{
                                 echo "<tr  ><td style='background-color: green; color: white;' > " . $counter . " </td><td style='background-color: green; color: white;'>" . $customer_Name_For_Order . "</td><td style='background-color: green; color: white;'>" . $Customer_Phone_Number . "</td><td style='background-color: green; color: white;'>" . $Delever_Date . "</td><td style='background-color: green; color: white;'>" . $Final_Total . "$</td><td style='background-color: green; color: white;'>" . $Customer_Statuse . "</td><td style='background-color: green; color: white;'>" . $Voucher_Statuse . "</td><td style='background-color: yellow; '><a  href='ChangeAccountantReadStatuse.php?Voucher_ID=".$VID."'>بینرا</a></td></tr>";


                             }
             }

             ?>

         </table>


     </div>

 </body>
	
</html>   


