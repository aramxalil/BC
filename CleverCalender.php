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
        <title>کۆنکرێتی بەهادین </title>

        <link rel="icon" href="Icon/titlicon.png" type="image/png">
        <link   href="Css/General.CSS" rel="stylesheet" type="text/css">
    <link   href="Css/Main.CSS" rel="stylesheet" type="text/css">


   <style>

       input[type=text], input[type=number], textarea, input[type=date],select {
           background-color: rgba(147,147,147,0.47);
           border: none;
           color: #0d0d0d;
           padding: 15px 32px;
           text-align: center;
           text-decoration: none;
           display: inline-block;
           font-size: 16px;
           margin: 1%;
           margin-left:15% ;

           width: 70%;
           border: 2px solid #f6f6f6;

           -webkit-border-radius: 5px 5px 5px 5px;
           border-radius: 5px 5px 5px 5px;
       }

       input[type=text]:focus, input[type=number]:focus {
           background-color: #fff;
           border-bottom: 2px solid #5fbae9;
       }

       input[type=text]:placeholder {
           color: #cccccc;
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

     <form   action="CleverCalenderAfterSearch.php"  method="get" >
         <table dir="rtl" align="center" >

             <tr>
                 <td><input type="date" class="Calender_Date" name="Calender_Date" id="Calender_Date" style="width: 100%; background-color: #ffffff; color: black;" required></td>

                 <td><input type="submit" value="گەڕان" class="button"   style="margin-top: -1px; margin-right: 5%; width: 200%; height: 50px; background-color: #125e17; " ></td>
             </tr>
         </table>
     </form>


     <div class="Menu" style="margin-top: 1%; margin-left: 3%;">
         <?php


$sqlGetCode = "SELECT COUNT(Customer_Phone_Number) AS Number_Sned  FROM Voucher  where Delete_Statuse = N'No' and Delever_Time BETWEEN '00:00:00.0000000' and '01:59:00.0000000' and Delever_Date='$Date'";
$sqlGetEX =  sqlsrv_query ( $connection, $sqlGetCode );
while ($rowGetSubscriptioPrice  = sqlsrv_fetch_array( $sqlGetEX)) {
    $Number_Sned = $rowGetSubscriptioPrice['Number_Sned'];
    if($Number_Sned >0){
        $B_Color='green';
    }
    else{
        $B_Color='#00A8EC';
    }
}
?>
         
        
         <button type="button" class="button" onclick="myFunction('<?php echo $Date;?>',1)" style="background-color: <?php echo $B_Color; ?>;  width: 15%; height: 17%; font-size: 20px; "> کۆی داواکاری: <?php echo $Number_Sned; ?><br>کاتژمێر00:00 بۆ 02:00</button>

         <?php


         $sqlGetCode = "SELECT COUNT(Customer_Phone_Number) AS Number_Sned  FROM Voucher  where Delete_Statuse = N'No' and Delever_Time BETWEEN '02:00:00.0000000' and '03:59:00.0000000' and Delever_Date='$Date'";
         $sqlGetEX =  sqlsrv_query ( $connection, $sqlGetCode );
         while ($rowGetSubscriptioPrice  = sqlsrv_fetch_array( $sqlGetEX)) {
             $Number_Sned = $rowGetSubscriptioPrice['Number_Sned'];
             if($Number_Sned >0){
                 $B_Color='green';
             }
             else{
                 $B_Color='#00A8EC';
             }
         }
         ?>
         <button type="button" class="button" onclick="myFunction('<?php echo $Date;?>',2)" style="background-color: <?php echo $B_Color; ?>;  width: 15%; height: 17%; font-size: 20px;">   کۆی داواکاری: <?php echo $Number_Sned; ?><br>کاتژمێر 02:00 بۆ 04:00</button>

         <?php


         $sqlGetCode = "SELECT COUNT(Customer_Phone_Number) AS Number_Sned  FROM Voucher  where Delete_Statuse = N'No' and Delever_Time BETWEEN '04:00:00.0000000' and '05:59:00.0000000' and Delever_Date='$Date'";
         $sqlGetEX =  sqlsrv_query ( $connection, $sqlGetCode );
         while ($rowGetSubscriptioPrice  = sqlsrv_fetch_array( $sqlGetEX)) {
             $Number_Sned = $rowGetSubscriptioPrice['Number_Sned'];
             if($Number_Sned >0){
                 $B_Color='green';
             }
             else{
                 $B_Color='#00A8EC';
             }
         }
         ?>
         <button type="button" class="button" onclick="myFunction('<?php echo $Date;?>',3)" style="background-color: <?php echo $B_Color; ?>;  width: 15%; height: 17%; font-size: 20px;">   کۆی داواکاری: <?php echo $Number_Sned; ?><br>کاتژمێر 04:00 بۆ 06:00 </button>

         <?php


         $sqlGetCode = "SELECT COUNT(Customer_Phone_Number) AS Number_Sned  FROM Voucher  where Delete_Statuse = N'No' and Delever_Time BETWEEN '06:00:00.0000000' and '07:59:00.0000000' and Delever_Date='$Date'";
         $sqlGetEX =  sqlsrv_query ( $connection, $sqlGetCode );
         while ($rowGetSubscriptioPrice  = sqlsrv_fetch_array( $sqlGetEX)) {
             $Number_Sned = $rowGetSubscriptioPrice['Number_Sned'];
             if($Number_Sned >0){
                 $B_Color='green';
             }
             else{
                 $B_Color='#00A8EC';
             }
         }
         ?>

         <button type="button" class="button" onclick="myFunction('<?php echo $Date;?>',4)" style="background-color: <?php echo $B_Color; ?>;  width: 15%; height: 17%; font-size: 20px;">   کۆی داواکاری: <?php echo $Number_Sned; ?> <br>کاتژمێر 06:00 بۆ 08:00</button>

         <?php


         $sqlGetCode = "SELECT COUNT(Customer_Phone_Number) AS Number_Sned  FROM Voucher  where Delete_Statuse = N'No' and Delever_Time BETWEEN '08:00:00.0000000' and '09:59:00.0000000'and Delever_Date='$Date'";
         $sqlGetEX =  sqlsrv_query ( $connection, $sqlGetCode );
         while ($rowGetSubscriptioPrice  = sqlsrv_fetch_array( $sqlGetEX)) {
             $Number_Sned = $rowGetSubscriptioPrice['Number_Sned'];
             if($Number_Sned >0){
                 $B_Color='green';
             }
             else{
                 $B_Color='#00A8EC';
             }
         }
         ?>

         <button type="button" class="button" onclick="myFunction('<?php echo $Date;?>',5)" style="background-color: <?php echo $B_Color; ?>;  width: 15%; height: 17%; font-size: 20px;">   کۆی داواکاری: <?php echo $Number_Sned; ?> <br>کاتژمێر 08:00 بۆ 10:00</button>

         <?php


         $sqlGetCode = "SELECT COUNT(Customer_Phone_Number) AS Number_Sned  FROM Voucher  where Delete_Statuse = N'No' and Delever_Time BETWEEN '10:00:00.0000000' and '11:59:00.0000000'and Delever_Date='$Date'";
         $sqlGetEX =  sqlsrv_query ( $connection, $sqlGetCode );
         while ($rowGetSubscriptioPrice  = sqlsrv_fetch_array( $sqlGetEX)) {
             $Number_Sned = $rowGetSubscriptioPrice['Number_Sned'];
             if($Number_Sned >0){
                 $B_Color='green';
             }
             else{
                 $B_Color='#00A8EC';
             }
         }
         ?>
         <button type="button" class="button" onclick="myFunction('<?php echo $Date;?>',6)" style="background-color: <?php echo $B_Color; ?>;  width: 15%; height: 17%; font-size: 20px;">   کۆی داواکاری: <?php echo $Number_Sned; ?><br>کاتژمێر 10:00 بۆ 12:00</button>


         <?php


         $sqlGetCode = "SELECT COUNT(Customer_Phone_Number) AS Number_Sned  FROM Voucher  where Delete_Statuse = N'No' and Delever_Time BETWEEN '12:00:00.0000000' and '13:59:00.0000000'and Delever_Date='$Date'";
         $sqlGetEX =  sqlsrv_query ( $connection, $sqlGetCode );
         while ($rowGetSubscriptioPrice  = sqlsrv_fetch_array( $sqlGetEX)) {
             $Number_Sned = $rowGetSubscriptioPrice['Number_Sned'];
             if($Number_Sned >0){
                 $B_Color='green';
             }
             else{
                 $B_Color='#00A8EC';
             }
         }
         ?>
         <button type="button" class="button" onclick="myFunction('<?php echo $Date;?>',7)" style="background-color: <?php echo $B_Color; ?>;  width: 15%; height: 17%;font-size: 20px;">   کۆی داواکاری: <?php echo $Number_Sned; ?><br>کاتژمێر 12:00 بۆ 14:00</button>

         <?php


         $sqlGetCode = "SELECT COUNT(Customer_Phone_Number) AS Number_Sned  FROM Voucher  where Delete_Statuse = N'No' and Delever_Time BETWEEN '14:00:00.0000000' and '15:59:00.0000000' and Delever_Date='$Date'";
         $sqlGetEX =  sqlsrv_query ( $connection, $sqlGetCode );
         while ($rowGetSubscriptioPrice  = sqlsrv_fetch_array( $sqlGetEX)) {
             $Number_Sned = $rowGetSubscriptioPrice['Number_Sned'];
             if($Number_Sned >0){
                 $B_Color='green';
             }
             else{
                 $B_Color='#00A8EC';
             }
         }
         ?>
         <button type="button" class="button" onclick="myFunction('<?php echo $Date;?>',8)" style="background-color: <?php echo $B_Color; ?>;  width: 15%; height: 17%; font-size: 20px;">   کۆی داواکاری: <?php echo $Number_Sned; ?><br>کاتژمێر 14:00 بۆ 16:00</button>

         <?php


         $sqlGetCode = "SELECT COUNT(Customer_Phone_Number) AS Number_Sned  FROM Voucher  where Delete_Statuse = N'No' and Delever_Time BETWEEN '16:00:00.0000000' and '17:59:00.0000000' and Delever_Date='$Date'";
         $sqlGetEX =  sqlsrv_query ( $connection, $sqlGetCode );
         while ($rowGetSubscriptioPrice  = sqlsrv_fetch_array( $sqlGetEX)) {
             $Number_Sned = $rowGetSubscriptioPrice['Number_Sned'];
             if($Number_Sned >0){
                 $B_Color='green';
             }
             else{
                 $B_Color='#00A8EC';
             }
         }
         ?>
         <button type="button" class="button" onclick="myFunction('<?php echo $Date;?>',9)" style="background-color: <?php echo $B_Color; ?>;  width: 15%; height: 17%; font-size: 20px;">   کۆی داواکاری: <?php echo $Number_Sned; ?><br>کاتژمێر 16:00 بۆ 18:00</button>

         <?php


         $sqlGetCode = "SELECT COUNT(Customer_Phone_Number) AS Number_Sned  FROM Voucher  where Delete_Statuse = N'No' and Delever_Time BETWEEN '18:00:00.0000000' and '19:59:00.0000000' and Delever_Date='$Date'";
         $sqlGetEX =  sqlsrv_query ( $connection, $sqlGetCode );
         while ($rowGetSubscriptioPrice  = sqlsrv_fetch_array( $sqlGetEX)) {
             $Number_Sned = $rowGetSubscriptioPrice['Number_Sned'];
             if($Number_Sned >0){
                 $B_Color='green';
             }
             else{
                 $B_Color='#00A8EC';
             }
         }
         ?>
         <button type="button" class="button" onclick="myFunction('<?php echo $Date;?>',10)" style="background-color: <?php echo $B_Color; ?>;  width: 15%; height: 17%; font-size: 20px;">   کۆی داواکاری: <?php echo $Number_Sned; ?><br>کاتژمێر 18:00 بۆ 20:00</button>

         <?php


         $sqlGetCode = "SELECT COUNT(Customer_Phone_Number) AS Number_Sned  FROM Voucher  where Delete_Statuse = N'No' and Delever_Time BETWEEN '20:00:00.0000000' and '21:59:00.0000000' and Delever_Date='$Date'";
         $sqlGetEX =  sqlsrv_query ( $connection, $sqlGetCode );
         while ($rowGetSubscriptioPrice  = sqlsrv_fetch_array( $sqlGetEX)) {
             $Number_Sned = $rowGetSubscriptioPrice['Number_Sned'];
             if($Number_Sned >0){
                 $B_Color='green';
             }
             else{
                 $B_Color='#00A8EC';
             }
         }
         ?>
         <button type="button" class="button" onclick="myFunction('<?php echo $Date;?>',11)" style="background-color: <?php echo $B_Color; ?>;  width: 15%; height: 17%; font-size: 20px;">   کۆی داواکاری: <?php echo $Number_Sned; ?><br>کاتژمێر 20:00 بۆ 22:00</button>

         <?php


         $sqlGetCode = "SELECT COUNT(Customer_Phone_Number) AS Number_Sned  FROM Voucher  where Delete_Statuse = N'No' and Delever_Time BETWEEN '22:00:00.0000000' and '23:59:00.0000000' and Delever_Date = '$Date'";
         $sqlGetEX =  sqlsrv_query ( $connection, $sqlGetCode );
         while ($rowGetSubscriptioPrice  = sqlsrv_fetch_array( $sqlGetEX)) {
             $Number_Sned = $rowGetSubscriptioPrice['Number_Sned'];
             if($Number_Sned >0){
                 $B_Color='green';
             }
             else{
                 $B_Color='#00A8EC';
             }
         }
         ?>
         <button type="button" class="button" onclick="myFunction('<?php echo $Date;?>',12)" style="background-color: <?php echo $B_Color; ?>;  width: 15%; height: 17%; font-size: 20px;">   کۆی داواکاری: <?php echo $Number_Sned; ?> <br>کاتژمێر 22:00 بۆ 00:00</button>

        


     </div>

         
         <script>
function myFunction(Date,number) {
    
   
    //var Date = '2024-01-23';

 window.open('TodayStatuseReportAfterSearchClever.php?Calender_Date='+Date+'&Request_number='+number, "_blank", "toolbar=yes,scrollbars=yes,resizable=yes,top=500,left=100,width=1200,height=1000");
}
</script>
 </body>
	
</html>   


