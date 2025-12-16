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
         <legend class="titleform" >ڕاپۆرتی ڕەوشی گۆڕدراوەکان </legend>



         <table class="InfoTable"  dir="rtl" align="center">
             <tr>
             <th>ژمارە</th>
             <th >ناوی کڕیار</th>
                 <th>ژمارەی مۆبایل</th>
             <th>بەرواری گەیشتن</th>
                
                 <th>ڕەوشی مشتەری</th>
                

             </tr>

             <?php



             $sqlGetCode = "SELECT * FROM Voucher_Edit WHERE old_Edite_date ='$Date' ";
             $sqlGetEX =  sqlsrv_query ( $connection, $sqlGetCode );
             $counter=0;
             while ($rowGetSubscriptioPrice  = sqlsrv_fetch_array( $sqlGetEX)){

                 $Customer_Phone_Number = $rowGetSubscriptioPrice['old_Customer_Statuse'];
                 $Delever_Date = $rowGetSubscriptioPrice['old_Delever_Date']  ->format('Y/m/d');
              //   $Final_Total = $rowGetSubscriptioPrice['Final_Total'];
                 $Customer_Statuse = $rowGetSubscriptioPrice['old_Customer_Statuse'];
               //  $Voucher_Statuse = $rowGetSubscriptioPrice['Voucher_Statuse'];


                 $sqlGetCodew = "SELECT * FROM Amin_Customer_Info WHERE Phone_Number like '$Customer_Phone_Number'  ";
                 $sqlGetEXw =  sqlsrv_query ( $connection, $sqlGetCodew );
                 $rowGetSubscriptioPricew  = sqlsrv_fetch_array( $sqlGetEXw);
                 $Customer_Name = $rowGetSubscriptioPricew['Customer_Name'];
                 if($Customer_Name == null){
                     $sqlGetCodew = "SELECT * FROM Customer_Info WHERE Phone_Number like '$Customer_Phone_Number'  ";
                     $sqlGetEXw =  sqlsrv_query ( $connection, $sqlGetCodew );
                     $rowGetSubscriptioPricew  = sqlsrv_fetch_array( $sqlGetEXw);
                     $Customer_Name = $rowGetSubscriptioPricew['Customer_Name'];

                 }

                     $counter++;
                     if ($counter % 2 == 0) {
                         echo "<tr><td > " . $counter . " </td><td>" . $Customer_Name . "</td><td>" . $Customer_Phone_Number . "</td><td>" . $Delever_Date . "</td><td>" . $Customer_Statuse . "</td></tr>";
                     } else {

                         echo "<tr ><td style='background-color: #dddbdc;' > " . $counter . " </td><td style='background-color: #dddbdc;' > " . $Customer_Name . "</td><td style='background-color: #dddbdc;' >" . $Customer_Phone_Number . "</td><td style='background-color: #dddbdc;' >" . $Delever_Date . "</td><td style='background-color: #dddbdc;' >" . $Customer_Statuse . "</td></tr>";

                     }

             }

             ?>

         </table>


     </div>

 </body>
	
</html>   


