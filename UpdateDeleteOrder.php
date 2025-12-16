<?php
//Open DB
include 'Connection.php';

// start Session
session_start();

// Get Data
$Voucher_Number = $_GET['Voucher_Number'];
$Delete_Cause= $_GET['Delete_Cause'];
$Delete_Statuse='Yes';

$Date = date("Y/m/d");


$sql= "UPDATE  Voucher SET Delete_Statuse=N'$Delete_Statuse',Delete_date='$Date',Delete_Note=N'$Delete_Cause' where VID = '$Voucher_Number'  ";
$sqlEX = sqlsrv_query( $connection, $sql );



$Status='ok';

echo json_encode(
    array("Status" => $Status
    )
);

             ?>



