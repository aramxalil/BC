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
         <legend class="titleform" >ڕاپۆرتی ئۆتۆمۆبێلی دەرچوو </legend>



         <table class="CementInfoTable" align="center"  dir="rtl" style=" width: 70%; ">
             <tr>
                 <th style="background-color: #ff8406;">ژمارە</th>
                 <th style="background-color: #ff8406;">ژمارەی میکسەر</th>
                 <th style="background-color: #ff8406;">ناوی سایەق</th>
                 <th style="background-color: #ff8406;">بڕ چیمەنتۆی بارکراو</th>
                 <th style="background-color: #ff8406;">بەرواری بارکردن</th>
                 <th style="background-color: #ff8406;">کاتی بارکردن</th>
             </tr>

             <?php
             $sqlGetCode = "SELECT * FROM Send_Cement_Devode WHERE 	View_Status like 'NO                                                                                                                                                                                                                                                             '  ";
             $sqlGetEX = sqlsrv_query($connection, $sqlGetCode);
             $counter = 0;
             while ($rowGetSubscriptioPrice = sqlsrv_fetch_array($sqlGetEX)) {
                 $counter++;
                 $Mixser_Numer = $rowGetSubscriptioPrice['Mixser_Numer'];
                 $Mixser_Name = $rowGetSubscriptioPrice['Mixser_Name'];
                 $Cement_Amount = $rowGetSubscriptioPrice['Cement_Amount'];
                 $Send_Date = $rowGetSubscriptioPrice['Send_Date']->format('Y/m/d');
                 $Send_Time = $rowGetSubscriptioPrice['Send_Time']->format('g:iA');


                     echo "<tr><td style='background-color: #09650a;' > " . $counter . " </td><td style='background-color: #09650a;'> " . $Mixser_Numer . "</td><td style='background-color: #09650a;'> " . $Mixser_Name . "</td><td style='background-color: #09650a;'>" . $Cement_Amount . "</td><td style='background-color: #09650a;'>" . $Send_Date . "</td><td style='background-color: #09650a;'>" . $Send_Time . "</td></tr>";


             }

             $sql= "UPDATE  Send_Cement_Devode SET View_Status='YES' where  	View_Status like 'NO                                                                                                                                                                                                                                                             '  ";
             $sqlEX = sqlsrv_query( $connection, $sql );
             ?>

         </table>


     </div>

 </body>
	
</html>   


