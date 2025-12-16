<?php
//Open DB
include 'Connection.php';

// start Session
session_start();
$UserName=$_SESSION["UserName"];
$FullName=$_SESSION["FullName"];
$Date = date("Y/m/d");

$Voucher_ID=$_GET['Voucher_Number'];

$sqlGetCode = "SELECT * FROM Voucher  where VID = '$Voucher_ID' ";
$sqlGetEX =  sqlsrv_query ( $connection, $sqlGetCode );
$rowGetSubscriptioPrice  = sqlsrv_fetch_array( $sqlGetEX);
$Delever_Time =$rowGetSubscriptioPrice['Delever_Time'] ->format('H:i:s');
$Allow_Pump =$rowGetSubscriptioPrice['Allow_Pump'];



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
            input[type=text], input[type=number], textarea, input[type=date] {
                padding: 9px 32px;
            }
        </style>

	</head>
	
	
	 
	 <body >
     <!--Header Page for All page-->
   <div class="header" >
       <a href="Logout.php"  ><img src="Icon/logout.png" class="Logout" title="Logout"> </a>
       <a href="TodayStatuseReport.php" > &nbsp;&nbsp;&nbsp;<img src="Icon/home.png" class="Logout" title="Home"></a>
       <h3 class="CompanyName">کۆنکرێتی بەهادین</h3>
       <h3 class="UserName"><?php  echo  $FullName; ?></h3>
   </div>



     <div class="formdiv" style="height: auto; width: 70%; margin-left: 15%; margin-top: 4%;">
         <br>
         <!--  Form -->
         <legend class="titleform">ناردن بۆ سێنتڕاڵ</legend>
         <form   >
             <table dir="rtl" align="center" style="width: 70%;" >

                 <tr>
                    <td>ژمارەی پسوڵە</td> <td>کاتژمێری ناردن</td>
                 </tr>
                 <tr>
                     <td><input type="text" class="Voucher_Number" name="Voucher_Number" value="<?php echo $Voucher_ID;?>"  style="width: 50%;" readonly></td>
                     <td><input type="text" class="Delever_Time" name="Delever_Time" value="<?php echo $Delever_Time;?>"  style="width: 100%;" readonly></td>

                 </tr>
                 <tr>
                     <td>سەنتراڵەکان </td><td>کاتژمێری بارکردن </td><td>ڕەوشی پەمپ</td>
                 </tr>
                 <tr>

                     <td><select class="Central" name="Central" style="width: 100%;" >

                             <option value="Central1">هەوارى شار 1</option>
                             <option value="Central3">هەوارى شار 2</option>
                             <option value="Central4">هەوارى شار 1 و 2</option>
                             <option value="Central2">سیتەک</option>
                             <option value="Central5">قولە رەیسی</option>
                             <option value="Central6"> هەوارى شار1 و 2 و قولە رەسی</option>

                         </select></td>
                     <td ><input type="time" class="Lode_Time" name="Lode_Time" value="<?php echo date("H:i:s"); ?>" style="width: 100%; height: 45px;"></td>
                     <td><input type="text"  value="<?php echo $Allow_Pump;?>"  style="width: 100%;" readonly></td>

                 </tr>




             </table>

             <input type="button" value="ناردن" class="button"  onclick="InsertInfo();"  style="background-color: green;" >



         </form>

         <br>
     </div>


     </body>
	
</html>


<script type="text/javascript">

    function InsertInfo() {

        var Voucher_Number = $('.Voucher_Number').val();
        var Central = $('.Central').val();
        var Lode_Time = $('.Lode_Time').val();

        $.ajax({
            url: 'UpdateSendToCentral.php',
            method: 'get',
            data: {
                Voucher_Number: Voucher_Number,
                Central: Central,
                Lode_Time: Lode_Time


            },
            dataType: 'json',
            success: function (data) {

                window.location.href='TodayStatuseReport.php';

            }
        });

    }




</script>
