<?php
//Open DB
include 'Connection.php';

// start Session
session_start();
$UserName=$_SESSION["UserName"];
$FullName=$_SESSION["FullName"];
$Date = date("Y/m/d");
// Get Data from Balance form

// Get Data
$Entry_Date = $_GET['Entry_Date'];
$Driver_Name = $_GET['Driver_Name'];
$Mixer_Number = $_GET['Mixer_Number'];
$Vouche_Number = $_GET['Vouche_Number'];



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

         <pre dir="rtl" style="font-size: 20px; text-align:center; color: white;font-family:NRT">  ڕاپۆرتی پسوڵە سڕاوەکان</pre>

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
                 <th style="background-color: #ff8406; color: white;font-family:NRT ">هۆکاری سڕینەوە</th>
                 <th style="background-color: #ff8406; color: white;font-family:NRT ">ناوی سێنتڕاڵ</th>

             </tr>

             <?php
             if($Entry_Date != null) {
                 $sqlGetCode = "SELECT * FROM Delete_Send_Cement where Entry_Date ='$Entry_Date'   ";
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
             }  // end if for entry date

            else if($Driver_Name != null) {
                 $sqlGetCode = "SELECT * FROM Delete_Send_Cement where Mixser_Name ='$Driver_Name'   ";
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
             }  // end if for Driver Name


            else if($Mixer_Number != null) {
                $sqlGetCode = "SELECT * FROM Delete_Send_Cement where Mixser_Numer ='$Mixer_Number'   ";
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
            }  // end if for Mixer_Number

            else if($Vouche_Number != null) {
                $sqlGetCode = "SELECT * FROM Delete_Send_Cement where Voucher_ID ='$Vouche_Number'   ";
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
            }  // end if for Mixer_Number

             else{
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
             }
             ?>

         </table>

     </div>

 </body>
	
</html>

