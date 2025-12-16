<?php
//Open DB
include 'Connection.php';

// start Session
session_start();
$UserName=$_SESSION["UserName"];
$FullName=$_SESSION["FullName"];
$Date = date("Y/m/d");
// Get Data from Balance form





?>

<html>
	<head>
        <title>کۆنکرێتی بەهادین </title>

        <link rel="icon" href="Icon/titlicon.png" type="image/png">
        <link   href="Css/General.CSS" rel="stylesheet" type="text/css">
        <link   href="Css/City.CSS" rel="stylesheet" type="text/css">
        <link   href="Css/sweetalert.css" rel="stylesheet" type="text/css">
        <script src="JS/sweetalert.min.js"></script>
        <script src="Js/jquery-1.10.2.js"></script>
        <script src="Js/jquery-ui-1.10.4.custom.min.js" type="text/livescript"></script>

        <style>
            input[type=text], input[type=number], textarea, input[type=date], input[type=time] {
                padding: 9px 32px;
                background-color: white;
            }
        </style>
    </head>
	
	
	 
	 <body >
     <!--Header Page for All page-->
   <div class="header" >
       <a href="Logout.php"  ><img src="Icon/logout.png" class="Logout" title="Logout"> </a>
       <a href="Main.php" > &nbsp;&nbsp;&nbsp;<img src="Icon/home.png" class="Logout" title="Home"></a>
       <h3 class="CompanyName">کۆنکرێتی بەهادین</h3>
       <h3 class="UserName"><?php  echo  $FullName; ?></h3>
   </div>



     <div class="Menu" style="width: 98%;">

         <pre dir="rtl" style="font-size: 20px; text-align:center; color: white;font-family:NRT">  ڕاپۆرتی پسوڵە پوچەڵکراوەکان</pre>

         <form   action="Delete_Vocher_Report_After_Search.php"  method="get" >
             <table dir="ltr" align="center"  >


                 <tr>
                     <th style="color: #ffffff;   ">بەروار  </th>
                     <th style="color: #ffffff; ">ناوی شۆفێر</th>
                     <th style="color: #ffffff; ">ژمارەى میکسەر </th>
                     <th style="color: #ffffff; ">ژمارەرى پسوڵە </th>
                 </tr>
                 <tr>
                     <td><input type="date" class="Entry_Date" name="Entry_Date" id="Entry_Date" style="width: 100%; background-color: #ffffff; color: black;" required></td>
                     <td><input type="text" class="Driver_Name" name="Driver_Name" id="Driver_Name" style="width: 100%; background-color: #ffffff; color: black;" required></td>
                     <td><input type="text" class="Mixer_Number" name="Mixer_Number" id="Mixer_Number" style="width: 100%; background-color: #ffffff; color: black;" required></td>
                     <td><input type="text" class="Vouche_Number" name="Vouche_Number" id="Vouche_Number" style="width: 100%; background-color: #ffffff; color: black;" required></td>
                 </tr>

                 <tr>

                   <td></td>  <td colspan="2"><input type="submit" value="گەڕان" class="button"   style="margin-top: -1px; margin-right: 5%; width: 150px; height: 50px; background-color: #125e17; " ></td> <td></td>
                 </tr>
             </table>
         </form>



         <table class="CementInfoTable" align="center"  dir="rtl" style=" width: 70%; ">
             <tr>
                 <th style="background-color: #ff8406; height: 40px; color: white;font-family:NRT ">ژمارە</th>
                 <th style="background-color: #ff8406; color: white;font-family:NRT ">ژمارەی پسوڵەی فرۆش</th>
                 <th style="background-color: #ff8406; color: white;font-family:NRT ">ژمارەی پسوڵەی ناردن</th>
                  <th style="background-color: #ff8406; color: white;font-family:NRT ">ژمارەی میکسەر</th>
                 <th style="background-color: #ff8406; color: white;font-family:NRT ">ناوی شۆفێر</th>
                 <th style="background-color: #ff8406; color: white;font-family:NRT ">بڕ کۆنکرێتى بارکراو</th>
                 <th style="background-color: #ff8406; color: white;font-family:NRT ">بەرواری بارکردن</th>
                 <th style="background-color: #ff8406; color: white;font-family:NRT ">کاتی بارکردن</th>
                 <th style="background-color: #ff8406; color: white;font-family:NRT ">هۆکاری پوچەڵکردنەوە</th>
                 <th style="background-color: #ff8406; color: white;font-family:NRT ">ناوی سێنتڕاڵ</th>

             </tr>

             <?php
             $sqlGetCode = "SELECT * FROM Delete_Send_Cement where Entry_Date ='$Date'   ";
             $sqlGetEX = sqlsrv_query($connection, $sqlGetCode);
             $counter = 0;
             while ($rowGetSubscriptioPrice = sqlsrv_fetch_array($sqlGetEX)) {
                 $counter++;
                 $Mixser_Numer = $rowGetSubscriptioPrice['Mixser_Numer'];
                 $Mixser_Name = $rowGetSubscriptioPrice['Mixser_Name'];
                 $Cement_Amount = $rowGetSubscriptioPrice['Cement_Amount'];
                 $Send_Date = $rowGetSubscriptioPrice['Send_Date']->format('Y/m/d');
                 $Send_Time = $rowGetSubscriptioPrice['Send_Time']->format('g:iA');
                  $Delete_Facte = $rowGetSubscriptioPrice['Delete_Facte'];
                  $SCID = $rowGetSubscriptioPrice['SCID'];
                  $Voucher_ID = $rowGetSubscriptioPrice['Voucher_ID'];
                  $Central_Name = $rowGetSubscriptioPrice['Central_Name'];
                 
                 

                 if ($counter % 2 == 0) {
                     echo "<tr><td align='center' style='background-color: #bfbdbe;font-family:NRT '  > " . $counter . " </td><td align='center' style='background-color: #bfbdbe;font-family:NRT'> " . $Voucher_ID . "</td><td align='center' style='background-color: #bfbdbe;font-family:NRT'> " . $SCID . "</td><td align='center' style='background-color: #bfbdbe;font-family:NRT'> " . $Mixser_Numer . "</td><td align='center' style='background-color: #bfbdbe;font-family:NRT'> " . $Mixser_Name . "</td><td align='center' style='background-color: #bfbdbe;font-family:NRT'>" . $Cement_Amount . "</td><td align='center' style='background-color: #bfbdbe;font-family:NRT'>" . $Send_Date . "</td><td align='center' style='background-color: #bfbdbe;font-family:NRT'>" . $Send_Time . "</td><td align='center' style='background-color: #bfbdbe;font-family:NRT'>" . $Delete_Facte . "</td><td align='center' style='background-color: #bfbdbe;font-family:NRT'>" . $Central_Name . "</td></tr>";
                 } else {

                     echo "<tr ><td align='center' style='background-color: #dddbdc;font-family:NRT' > " . $counter . " </td><td align='center' style='background-color: #dddbdc;font-family:NRT'> " . $Voucher_ID . "</td><td align='center' style='background-color: #dddbdc;font-family:NRT'> " . $SCID . "</td><td align='center' style='background-color: #dddbdc;font-family:NRT' > " . $Mixser_Numer . "</td><td align='center' style='background-color: #dddbdc;font-family:NRT' > " . $Mixser_Name . "</td><td align='center' style='background-color: #dddbdc;font-family:NRT' >" . $Cement_Amount . "</td><td align='center' style='background-color: #dddbdc;font-family:NRT' >" . $Send_Date . "</td><td align='center' style='background-color: #dddbdc;font-family:NRT' >" . $Send_Time . "</td><td align='center' style='background-color: #dddbdc;font-family:NRT' >" . $Delete_Facte . "</td><td align='center' style='background-color: #dddbdc;font-family:NRT' >" . $Central_Name . "</td></tr>";

                 }

             }
             ?>

         </table>

     </div>

 </body>
	
</html>

