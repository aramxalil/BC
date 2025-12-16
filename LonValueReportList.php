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
         <legend class="titleform" >ڕاپۆرتی ڕەوشی قەرزارەکان </legend>

         <form   action="LonValueReportListAfterSearch.php"  method="get" >
         <table dir="rtl" align="center" >
             <tr>
                 <td style="color: black;">ژمارەی مۆبایل</td>
             </tr>
             <tr>
                 <td><input type="text" class="Phone_Number" name="Phone_Number" id="Phone_Number" style="width: 100%; background-color: #125e17; color: white;" required></td>

                <td><input type="submit" value="گەڕان" class="button"   style="margin-top: -1px; margin-right: 5%;" ></td>
             </tr>
         </table>
             </form>

         <table class="InfoTable"  dir="rtl" align="center">
             <tr>
             <th>ژمارە</th>
             <th >ناوی قەرزار</th>
            <th >کۆدی  قەرزار</th>
             <th>ژمارەی تەلەفۆن</th>
                 <th>بڕی قەرز</th>
                 <th>بەرواری کۆتا گۆڕان</th>

             </tr>

             <?php



             $sqlGetCode = "SELECT * FROM Amin_Customer_Info WHERE Lon > 1 and Accountant like '1614%' ORDER  BY Last_Update_Date DESC ";
             $sqlGetEX =  sqlsrv_query ( $connection, $sqlGetCode );
             $counter=0;
             while ($rowGetSubscriptioPrice  = sqlsrv_fetch_array( $sqlGetEX)){

                 $Customer_Name = $rowGetSubscriptioPrice['Customer_Name'];
                 $Phone_Number = $rowGetSubscriptioPrice['Phone_Number'];
                 $Lon = $rowGetSubscriptioPrice['Lon'];
                     $Accountant = $rowGetSubscriptioPrice['Accountant'];
                 $Last_Update_Date = $rowGetSubscriptioPrice['Last_Update_Date']  ->format('Y/m/d');

                     $counter++;
                     if ($counter % 2 == 0) {
                         echo "<tr><td > " . $counter . " </td><td>" . $Customer_Name . "</td><td>" . $Accountant . "</td><td>" . $Phone_Number . "</td><td>" . $Lon . "</td><td>" . $Last_Update_Date . "</td></tr>";
                     } else {

                         echo "<tr ><td style='background-color: #dddbdc;' > " . $counter . " </td><td style='background-color: #dddbdc;' > " . $Customer_Name . "</td><td style='background-color: #dddbdc;' > " . $Accountant . "</td><td style='background-color: #dddbdc;' >" . $Phone_Number . "</td><td style='background-color: #dddbdc;' >" . $Lon . "</td><td style='background-color: #dddbdc;' >" . $Last_Update_Date . "</td></tr>";

                     }

             }

             ?>

         </table>


     </div>

 </body>
	
</html>   


