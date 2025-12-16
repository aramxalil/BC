<?php
//Open DB
include 'Connection.php';

// start Session
session_start();
$UserName=$_SESSION["UserName"];
$FullName=$_SESSION["FullName"];
$Date = date("Y/m/d");


$sqlGetCode = "SELECT * FROM Voucher WHERE Entry_Date ='$Date' and Delete_Statuse='No                                                ' ORDER BY Voucher_Statuse DESC ";
$sqlGetEX =  sqlsrv_query ( $connection, $sqlGetCode );
$counter_Request=0;
$counter_Loding=0;
$counter_Complete=0;
while ($rowGetSubscriptioPrice  = sqlsrv_fetch_array( $sqlGetEX)){
    $Voucher_Statuse = $rowGetSubscriptioPrice['Voucher_Statuse'];

    if ($Voucher_Statuse == 'Request                                           ')
    {
        $counter_Request++;
    }
    elseif ($Voucher_Statuse == 'Loading                                           ')
    {
        $counter_Loding++;
    }
    else
    {
        $counter_Complete++;
    }

}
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

     <form   action="RequestStatusAfterSearch.php"  method="get" >
         <table dir="rtl" align="center" >

             <tr>
                 <td><input type="date" class="Calender_Date" name="Calender_Date" id="Calender_Date" style="width: 100%; background-color: #ffffff; color: black;" required></td>

                 <td><input type="submit" value="گەڕان" class="button"   style="margin-top: -1px; margin-right: 5%; width: 150px; height: 50px; background-color: #125e17; " ></td>
             </tr>
         </table>
     </form>

     <div class="Profiletable" style="margin-top: 1%; width: 96%; height: auto; margin-left: 2%; overflow-y: auto;">

         <br>
         <legend class="titleform" >ڕاپۆرتی ڕەوشی داواکارییەکان </legend>

         <table class="InfoTable"  dir="rtl" align="center">
             <tr>
                 <th> داواکارییەکان</th>
                 <th > داواکارییەکانی چاوەڕوانی بارکردن</th>
                 <th>داواکارییە کۆتایی پێهاتووەکان</th>
             </tr>
             <tr>
                 <td><?php echo $counter_Request;?></td>
                 <td style='background-color: yellow;'><?php echo $counter_Loding;?></td>
                 <td style='background-color: green; color: white;'><?php echo $counter_Complete;?></td>
             </tr>
         </table>


         <table class="InfoTable"  dir="rtl" align="center">
             <tr>
             <th>ژمارە</th>
             <th >ناوی کڕیار</th>
                 <th>ژمارەی مۆبایل</th>
             <th>بەرواری گەیشتن</th>
             <th>ناوی وەرگر </th>
             <th>ژمارەی مۆبایلی وەرگر</th>
                 <th>کۆی فرۆش</th>
                 <th>ڕەوشی مشتەری</th>
                 <th>ڕەوشی داواکاری</th>


             </tr>

             <?php



             $sqlGetCode = "SELECT * FROM Voucher WHERE Entry_Date ='$Date' and Delete_Statuse='No                                                ' ORDER BY Voucher_Statuse DESC ";
             $sqlGetEX =  sqlsrv_query ( $connection, $sqlGetCode );
             $counter=0;
             while ($rowGetSubscriptioPrice  = sqlsrv_fetch_array( $sqlGetEX)){

                 $Customer_Phone_Number = $rowGetSubscriptioPrice['Customer_Phone_Number'];
                    $customer_Name_For_Order = $rowGetSubscriptioPrice['customer_Name_For_Order'];
                 $Delever_Date = $rowGetSubscriptioPrice['Delever_Date']  ->format('Y/m/d');
                 $Recivar_Name = $rowGetSubscriptioPrice['Recivar_Name'];
                 $Recivar_Number = $rowGetSubscriptioPrice['Recivar_Number'];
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



                     $counter++;
                     if ($Voucher_Statuse == 'Request                                           ') {

                         echo "<tr ><td > " . $counter . " </td><td>" . $customer_Name_For_Order . "</td><td>" . $Customer_Phone_Number . "</td><td>" . $Delever_Date . "</td><td>" . $Recivar_Name . "</td><td>" . $Recivar_Number . "</td><td>" . $Final_Total . "$</td><td>" . $Customer_Statuse . "</td><td>" . $Voucher_Statuse . "</td></tr>";

                       }
                             elseif($Voucher_Statuse == 'Loading                                           ') {

                              echo "<tr  ><td style='background-color: yellow;'> " . $counter . " </td><td style='background-color: yellow;'>" . $customer_Name_For_Order . "</td><td style='background-color: yellow;'>" . $Customer_Phone_Number . "</td><td style='background-color: yellow;'>" . $Delever_Date . "</td><td style='background-color: yellow;'>" . $Recivar_Name . "</td><td style='background-color: yellow;'>" . $Recivar_Number . "</td><td style='background-color: yellow;'>" . $Final_Total . "$</td><td style='background-color: yellow;'>" . $Customer_Statuse . "</td><td style='background-color: yellow;'>" . $Voucher_Statuse . "</td></tr>";

                             }
                             else{
                                 echo "<tr  ><td style='background-color: green; color: white;' > " . $counter . " </td><td style='background-color: green; color: white;'>" . $customer_Name_For_Order . "</td><td style='background-color: green; color: white;'>" . $Customer_Phone_Number . "</td><td style='background-color: green; color: white;'>" . $Delever_Date . "</td><td style='background-color: green; color: white;'>" . $Recivar_Name . "</td><td style='background-color: green; color: white;'>" . $Recivar_Number . "</td><td style='background-color: green; color: white;'>" . $Final_Total . "$</td><td style='background-color: green; color: white;'>" . $Customer_Statuse . "</td><td style='background-color: green; color: white;'>" . $Voucher_Statuse . "</td></tr>";


                             }
             }

             ?>

         </table>

<br><br><br><br><br><br>
     </div>

 </body>
	
</html>   


