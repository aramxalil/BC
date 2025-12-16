<?php
//Open DB
include 'Connection.php';

// start Session
session_start();

// Get Data
$Voucher_ID = $_GET['Voucher_ID'];


$Date = date("Y/m/d");

$Voucher_Status='Complete';


$sql= "UPDATE  Voucher SET Voucher_Statuse=N'$Voucher_Status' where VID = '$Voucher_ID'  ";
$sqlEX = sqlsrv_query( $connection, $sql );


$sql= "UPDATE  Voucher_Item SET Voucher_Status=N'$Voucher_Status' where Voucher_ID = '$Voucher_ID'  ";
$sqlEX = sqlsrv_query( $connection, $sql );

             ?>
<script>
    window.location.href="CentarlStatuseReportForOneCentraL.php";
</script>


