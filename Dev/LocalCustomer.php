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
         <legend class="titleform" >ڕاپۆرتی ڕەوشی کڕیارە ناوخۆییەکان </legend>



         <table class="InfoTable"  dir="rtl" align="center">
             <tr>
             <th>ژمارە</th>
             <th >ناوی کڕیار</th>
                 <th >کۆدی کڕیار</th>
             <th>ژمارەی تەلەفۆن</th>
                 <th>ناونیشان</th>
                 <th>تێبینی</th>
                 <th>گۆڕانکاری</th>

             </tr>

             <?php



             $sqlGetCode = "SELECT * FROM Customer_Info ";
             $sqlGetEX =  sqlsrv_query ( $connection, $sqlGetCode );
             $counter=0;
             while ($rowGetSubscriptioPrice  = sqlsrv_fetch_array( $sqlGetEX)){

                 $Customer_Name = $rowGetSubscriptioPrice['Ful_Name'];
                 $Phone_Number = $rowGetSubscriptioPrice['Phone_Number'];
                 $Address = $rowGetSubscriptioPrice['Address'];
                 $CUID = $rowGetSubscriptioPrice['CUID'];
                 $Note = $rowGetSubscriptioPrice['Note'];


                     $counter++;
                     if ($counter % 2 == 0) {
                         echo "<tr><td > " . $counter . " </td><td>" . $Customer_Name . "</td><td>" . $CUID . "</td><td>" . $Phone_Number . "</td><td>" . $Address . "</td><td>" . $Note . "</td><td><a href='EditCustomer.php?CID=".$CUID."'>گۆڕانکاری</a></td> </tr>";
                     } else {

                         echo "<tr ><td style='background-color: #dddbdc;' > " . $counter . " </td><td style='background-color: #dddbdc;' > " . $Customer_Name . "</td><td style='background-color: #dddbdc;' > " . $CUID . "</td><td style='background-color: #dddbdc;' >" . $Phone_Number . "</td><td style='background-color: #dddbdc;' >" . $Address . "</td><td style='background-color: #dddbdc;' >" . $Note . "</td><td  style='background-color: #dddbdc;'><a href='EditCustomer.php?CID=".$CUID."'>گۆڕانکاری</a></td></tr>";

                     }

             }

             ?>

         </table>


     </div>

 </body>
	
</html>   


