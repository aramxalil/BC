<?php
//Open DB
include 'Connection.php';

// start Session
session_start();

// Get Data
$CID = $_GET['CID'];
$Driver_Status = $_GET['Driver_Status'];

if($Driver_Status == 'A')
{
    $Driver_Status ='D';
}
else
{
  $Driver_Status ='A';  
}

$sql= "UPDATE  DriverName  SET Driver_Status=N'$Driver_Status' where DID = '$CID'  ";
$sqlEX = sqlsrv_query( $connection, $sql );


  header("Location: DriverReport.php");  

             ?>



