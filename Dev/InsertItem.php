<?php
//Open DB
include 'Connection.php';

// start Session
session_start();

// Get Data
$Item_Name = $_GET['Item_Name'];
$Item_Price= $_GET['Item_Price'];

$Date = date("Y/m/d");



// Add car Info
$sql = "INSERT INTO  Item(ItemName,SalePrice,Status)
                      VALUES (N'$Item_Name','$Item_Price',N'A')";
$sqlEX = sqlsrv_query( $connection, $sql );



$Status='ok';

echo json_encode(
    array("Status" => $Status
    )
);

             ?>



