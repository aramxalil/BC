<?php
//Open DB
include 'Connection.php';

// start Session
session_start();
$UserName=$_SESSION["UserName"];
$FullName=$_SESSION["FullName"];
$Date = date("Y/m/d");

$Voucher_ID=$_GET['Voucher_ID'];
$SCID=$_GET['SCID'];
$Delete_Fact=$_GET['Delete_Fact'];

$sqlGetCode = "SELECT * FROM Send_Cement_Devode WHERE Voucher_ID='$Voucher_ID' and SCID='$SCID' ";
$sqlGetEX = sqlsrv_query($connection, $sqlGetCode);
$rowGetSubscriptioPrice = sqlsrv_fetch_array($sqlGetEX);

$Mixser_Numer = $rowGetSubscriptioPrice['Mixser_Numer'];
$Mixser_Name = $rowGetSubscriptioPrice['Mixser_Name'];
$Cement_Amount = $rowGetSubscriptioPrice['Cement_Amount'];
$Send_Date = $rowGetSubscriptioPrice['Send_Date']->format('Y/m/d');
$Send_Time = $rowGetSubscriptioPrice['Send_Time']->format('g:iA');



// Add car Info
$sql = "INSERT INTO  Delete_Send_Cement(Voucher_ID,SCID,Entry_Date,Mixser_Numer,Cement_Amount,Send_Date,Send_Time,Mixser_Name,Delete_Facte,Central_Name)
                      VALUES ('$Voucher_ID','$SCID','$Date',N'$Mixser_Numer','$Cement_Amount','$Send_Date','$Send_Time',N'$Mixser_Name',N'$Delete_Fact',N'$FullName')";
$sqlEX = sqlsrv_query( $connection, $sql );



$sql= "DELETE FROM Send_Cement_Devode where SCID = '$SCID' and Voucher_ID='$Voucher_ID'  ";
$sqlEX = sqlsrv_query( $connection, $sql );



header('Location: DivideintheCentral.php?Voucher_ID='.$Voucher_ID);

?>


