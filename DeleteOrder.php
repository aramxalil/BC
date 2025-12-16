<?php
//Open DB
include 'Connection.php';

// start Session
session_start();
$UserName=$_SESSION["UserName"];
$FullName=$_SESSION["FullName"];
$Date = date("Y/m/d");

$Voucher_ID=$_GET['Voucher_Number'];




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
         <legend class="titleform">ئەمداواکارییە دەسڕدرێتەوە دڵنیایت؟</legend>
         <form   >
             <table dir="rtl" align="center" style="width: 70%;" >

                 <tr>
                    <td>ژمارەی پسوڵە</td>
                 </tr>
                 <tr>
                     <td><input type="text" class="Voucher_Number" name="Voucher_Number" value="<?php echo $Voucher_ID;?>"  style="width: 30%;" readonly></td>

                 </tr>
                 <tr>
                     <td>هۆکاری سڕینەوە</td>
                 </tr>
                 <tr>
                     <td><input type="text" class="Delete_Cause" name="Delete_Cause"  style="width: 100%;" required></td>

                 </tr>




             </table>

             <input type="button" value="سڕینەوە" class="button"  onclick="InsertInfo();"  style="background-color: red;" >



         </form>

         <br>
     </div>


     </body>
	
</html>


<script type="text/javascript">

    function InsertInfo() {

        var Voucher_Number = $('.Voucher_Number').val();
        var Delete_Cause = $('.Delete_Cause').val();

        $.ajax({
            url: 'UpdateDeleteOrder.php',
            method: 'get',
            data: {
                Voucher_Number: Voucher_Number,
                Delete_Cause: Delete_Cause


            },
            dataType: 'json',
            success: function (data) {

                window.location.href='TodayStatuseReport.php';

            }
        });

    }




</script>
