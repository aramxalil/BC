<?php
//Open DB
include 'Connection.php';

// start Session
session_start();

// Get Data
$Voucher_ID = $_GET['Voucher_ID'];


$Date = date("Y/m/d");

$Read_Status='Read';


$sql= "UPDATE  Voucher SET Accountant_Statuse=N'$Read_Status' where VID = '$Voucher_ID'  ";
$sqlEX = sqlsrv_query( $connection, $sql );


             ?>
<script>
    window.location.href="DashbodrStatus.php";
</script>


