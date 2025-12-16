<?php
//Open DB
include 'Connection.php';

// start Session
session_start();
$UserName=$_SESSION["UserName"];
$FullName=$_SESSION["FullName"];
$Date = date("Y/m/d");
// Get Data from Balance form
$Voucher_ID = $_GET['Voucher_ID'];
$SCID=$_GET['SCID'];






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
       <a href="DivideintheCentral.php?Voucher_ID=<?php echo $Voucher_ID;?>" > &nbsp;&nbsp;&nbsp;<img src="Icon/home.png" class="Logout" title="Home"></a>
       <h3 class="CompanyName">کۆنکرێتی بەهادین</h3>
       <h3 class="UserName"><?php  echo  $FullName; ?></h3>
   </div>



     <div class="Menu" style="width: 98%;">

         <pre dir="rtl" style="font-size: 30px; margin-right: 39%; color: white; font-family: nrt; margin-top: 15vh;"> هۆکاری پوچەڵکردنەوەی پسوڵە</pre>
<form action="DeleteSendCement.php" method="get">

    <input type="text" class="Amount" name="Delete_Fact"  style="width: 50%; height: 60px; margin-left: 25%; background-color: white; color: #0d3849; border: none; " required>
    <input type="text" class="Amount" name="Voucher_ID" value="<?php echo $Voucher_ID;?>" style="width: 0%; margin: 0px; padding: 0px; background-color: #0d3849; color: #0d3849; border: none; " readonly>
    <input type="text" class="Amount" name="SCID" value="<?php echo $SCID;?>" style="width: 0%; margin: 0px; padding: 0px; background-color: #0d3849; color: #0d3849; border: none; " readonly>
    <input type="submit" value="پوچەڵکردنەوەی پسوڵە" class="button"   style="background-color: grey; width: 20%; height: 50px; font-size: 20px;" >
</form>




      </div>

 </body>
	
</html>

