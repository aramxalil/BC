<?php
//Open DB
include 'Connection.php';

// start Session
session_start();
$UserName=$_SESSION["UserName"];
$FullName=$_SESSION["FullName"];

$From_Date = $_GET['From_Date'];
$To_Date = $_GET['To_Date'];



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
         <legend class="titleform" > ڕاپۆرتی فرۆش بەپێی جۆر </legend>

       

         <table class="InfoTable"  dir="rtl" align="center">
             <tr>
             <th>ژمارە</th>
       
             
                
                 
                 <th>جۆری کۆنکرێت</th>
                 
                 <th>بڕی مەتر</th>
                 
                <th>بەرواری </th>
                 
                 
                 
                

             </tr>

             <?php

//
             


             

                 $sqlGet = "SELECT Item.ItemName,sum(Voucher_Item.Amount) as newAmount,Voucher_Item.Sment_Type, Voucher_Item.Entry_Date FROM Item LEFT JOIN Voucher_Item ON Voucher_Item.Sment_Type=Item.ID and Voucher_Item.Entry_Date between '$From_Date' and '$To_Date' GROUP BY Item.ItemName,Voucher_Item.Sment_Type,Voucher_Item.Entry_Date  ";
                 $sqlEX =  sqlsrv_query ( $connection, $sqlGet );
                 $counter=0;
                 $total_amount=0;
                 while($rowGet  = sqlsrv_fetch_array( $sqlEX)) {
                 
                 $Amount =$rowGet['newAmount'];
                 $Sment_Type =$rowGet['Sment_Type'];
               

//                 $sqlGet1 = "SELECT * FROM Item WHERE ID = '$Sment_Type' ";
//                 $sqlEX1 =  sqlsrv_query ( $connection, $sqlGet1 );
//                 $rowGet1  = sqlsrv_fetch_array( $sqlEX1);
                 $ItemName =$rowGet['ItemName'];
                 
               if($Amount != null && $ItemName !='حجزى کات                                                                                            ' ){
                $total_amount = $total_amount + $Amount;
                   $Delever_Date =$rowGet['Entry_Date']->format('Y/m/d');

                     $counter++;
                     
                     if ($counter % 2 == 0) {
                         echo "<tr><td > " . $counter . " </td><td>" . $ItemName . "</td><td>" . $Amount . "</td><td>" . $Delever_Date . "</td></tr>";
                     } else {

                         echo "<tr ><td style='background-color: #dddbdc;' > " . $counter . " </td><td style='background-color: #dddbdc;' >" . $ItemName . "</td><td style='background-color: #dddbdc;' >" . $Amount . "</td><td style='background-color: #dddbdc;' >" . $Delever_Date . "</td></tr>";

                     }
               }
                 }
                 echo "<tr><td colspan='2' > total Amount</td><td>" . $total_amount . "</td></tr>";
                   

             ?>

         </table>


     </div>

 </body>
	
</html>   


