<?php
//Open DB
include 'Connection.php';

// start Session
session_start();
$UserName=$_SESSION["UserName"];
$FullName=$_SESSION["FullName"];
$Date = date("Y/m/d");
$VID=$_GET['VID'];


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
         <a href="CentarlStatuseReportForOneCentraL.php" > &nbsp;&nbsp;&nbsp;<img src="Icon/home.png" class="Logout" title="Home"></a>
         <h3 class="CompanyName">کۆنکرێتی بەهادین</h3>
         <h3 class="UserName"><?php  echo  $FullName; ?></h3>
     </div>



     <div class="Profiletable" style="margin-top: 3%; width: 96%; margin-left: 2%; overflow-y: auto;">
         <br>
         <legend class="titleform" >ڕاپۆرتی ڕەوشی نێردراوەکان  </legend>



         <table class="InfoTable"  dir="rtl" align="center">
             <tr>
                 <th>ژمارە</th>
                  <th >ژمارەی میکسەر</th>
                 <th >ناوی شۆفێر</th>
                 <th>بڕی نێردراو</th>
                 <th>بەرواری </th>
                 <th>کاتژمێر</th>
                 <th>ناوی سەنتڕاڵ</th>



             </tr>

             <?php



             $sqlGetCode = "SELECT * FROM Voucher WHERE VID='$VID' ";
             $sqlGetEX =  sqlsrv_query ( $connection, $sqlGetCode );
             $counter=0;
             $rowGetSubscriptioPrice  = sqlsrv_fetch_array( $sqlGetEX);

                 $Customer_Phone_Number = $rowGetSubscriptioPrice['Customer_Phone_Number'];
              $customer_Name_For_Order = $rowGetSubscriptioPrice['customer_Name_For_Order'];
                 $Delever_Date = $rowGetSubscriptioPrice['Delever_Date']  ->format('Y/m/d');
                 $Final_Total = $rowGetSubscriptioPrice['Final_Total'];
                 $Customer_Statuse = $rowGetSubscriptioPrice['Customer_Statuse'];
                 $Voucher_Statuse = $rowGetSubscriptioPrice['Voucher_Statuse'];
                 $VID = $rowGetSubscriptioPrice['VID'];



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




             $sqlGetCode1 = "SELECT * FROM Send_Cement_Devode WHERE Voucher_ID='$VID' order by Send_Time ASC ";
             $sqlGet1EX =  sqlsrv_query ( $connection, $sqlGetCode1 );
             while ($rowGet1  = sqlsrv_fetch_array( $sqlGet1EX))
             {
                 $counter++;

                 $Mixser_Name = $rowGet1['Mixser_Name'];
                 $Mixser_Numer = $rowGet1['Mixser_Numer'];
                 $Cement_Amount = $rowGet1['Cement_Amount'];
                 $Send_Date = $rowGet1['Send_Date'] ->format('Y/m/d');
                 $Send_Time = $rowGet1['Send_Time'] ->format('g:iA');
                 $Central_Name = $rowGet1['Central_Name'];

                 echo "<tr ><td > " . $counter . " </td><td>" . $Mixser_Numer . "</td><td>" . $Mixser_Name . "</td><td>" . $Cement_Amount . "</td><td>" . $Send_Date . "</td><td>" . $Send_Time . "</td><td>" . $Central_Name . "</td></tr>";

             }






             ?>

         </table>


         <form   action="PrintFromSalesReportFinalCentralStatus.php"  method="get"  >
             <table dir="rtl" align="center" >

                 <tr>
                     <td></td>        <td><input type="submit" value="پرنتکردن" class="button" style="padding: 0; margin: 0;"  ></td><td></td>
                 </tr>
             </table>

             <input type="text" name="Voucher_ID" value="<?php echo $VID; ?>" style="padding: 0px; margin: 0px; border: hidden; color: white; background-color: transparent;" hidden>
         </form>
     </div>


 </body>
	
</html>   


