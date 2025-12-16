<?php
//Open DB
include 'Connection.php';

// start Session
session_start();

// Get Data
$Code = $_GET['Code'];
$Full_Name = $_GET['Full_Name'];
$Phone_Number = $_GET['Phone_Number'];
$Address = $_GET['Address'];
$Note = $_GET['Note'];


$Date = date("Y/m/d");


$sql= "UPDATE  Customer_Info SET Ful_Name=N'$Full_Name',Phone_Number=N'$Phone_Number',Address=N'$Address',Note=N'$Note' where CUID = '$Code'  ";
$sqlEX = sqlsrv_query( $connection, $sql );



$Status='ok';

echo json_encode(
    array("Status" => $Status
    )
);

             ?>



