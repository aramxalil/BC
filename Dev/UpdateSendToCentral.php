<?php
//Open DB
include 'Connection.php';

// start Session
session_start();

// Get Data
$Voucher_Number = $_GET['Voucher_Number'];
$Central = $_GET['Central'];
$Lode_Time = $_GET['Lode_Time'];
$Voucher_Statuse='Loading';

$Date = date("Y/m/d");


$sql= "UPDATE  Voucher SET Voucher_Statuse=N'$Voucher_Statuse',Central=N'$Central' where VID = '$Voucher_Number'  ";
$sqlEX = sqlsrv_query( $connection, $sql );



$sqlGetCode = "SELECT * FROM Voucher  where VID = '$Voucher_Number'  ";
$sqlGetEX =  sqlsrv_query ( $connection, $sqlGetCode );
$rowGetSubscriptioPrice  = sqlsrv_fetch_array( $sqlGetEX);
$Delever_Date =$rowGetSubscriptioPrice['Delever_Date'] ->format('Y/m/d');;
$Delever_Time =$rowGetSubscriptioPrice['Delever_Time'] ->format('g:iA');


// Add car Info
$sql = "INSERT INTO  CentraL_Status(Voucher_ID,Loding_Time,Central,Delever_Time,Delever_Date)
                            VALUES ('$Voucher_Number','$Lode_Time',N'$Central','$Delever_Time','$Delever_Date')";
$sqlEX = sqlsrv_query( $connection, $sql );



$Status='ok';
echo json_encode(
    array("Status" => $Status
    )
);

             ?>



