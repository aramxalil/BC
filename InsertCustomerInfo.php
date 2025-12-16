<?php
//Open DB
include 'Connection.php';

// start Session
session_start();

// Get Data
$Full_Name = $_GET['Full_Name'];
$Phone_Number= $_GET['Phone_Number'];
$Address = $_GET['Address'];
$Note = $_GET['Note'];
$Lon = 0;


$Date = date("Y/m/d");



// Add car Info
$sql = "INSERT INTO  customer_info(Ful_Name,Phone_Number,Address,Lon,Entry_Date,Note)
                      VALUES (N'$Full_Name',N'$Phone_Number',N'$Address','$Lon','$Date',N'$Note')";
$sqlEX = sqlsrv_query( $connection, $sql );



$Status='ok';

echo json_encode(
    array("Status" => $Status
    )
);

             ?>



