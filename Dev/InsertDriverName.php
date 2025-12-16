<?php
//Open DB
include 'Connection.php';

// start Session
session_start();

// Get Data
$Full_Name = $_GET['Full_Name'];

$Address = $_GET['Address'];



$Date = date("Y/m/d");



// Add car Info
$sql = "INSERT INTO  DriverName(Driver_Name,Driver_phone)
                      VALUES (N'$Full_Name',N'$Address')";
$sqlEX = sqlsrv_query( $connection, $sql );



$Status='ok';

echo json_encode(
    array("Status" => $Status
    )
);

             ?>



