<?php
//Open DB
include 'Connection.php';

// start Session
session_start();

$Central_Name= $_SESSION["FullName"];

// Get Data
$Mixer_Number = $_GET['Mixer_Number'];
$Driver_Name = $_GET['Driver_Name'];
$Cement_Amount = $_GET['Cement_Amount'];
$Send_Date = $_GET['Send_Date'];
$Send_Time = $_GET['Send_Time'];
$Voucher_ID = $_GET['Voucher_ID'];
$View_Status='NO';
$Printed_Value='0';

if($Send_Time < '16:00:00' && $Send_Time > '05:00:00')
{
    $Day_Statuse='D';
}
else
{
    $Day_Statuse='N'; 
}

$Date = date("Y/m/d");


// Add car Info
$sql = "INSERT INTO  Send_Cement_Devode(Mixser_Numer,Cement_Amount,Send_Date,Send_Time,Voucher_ID,Mixser_Name,View_Status,Central_Name,Printed_Value,Day_Statuse)
                                VALUES (N'$Mixer_Number','$Cement_Amount','$Send_Date','$Send_Time','$Voucher_ID',N'$Driver_Name',N'$View_Status',N'$Central_Name',N'$Printed_Value',N'$Day_Statuse')";
$sqlEX = sqlsrv_query( $connection, $sql );


             $sqlGetCode = "SELECT * FROM Voucher_Item WHERE Voucher_ID='$Voucher_ID'  ";
             $sqlGetEX = sqlsrv_query($connection, $sqlGetCode);
             $rowGetSubscriptioPrice = sqlsrv_fetch_array($sqlGetEX);

                 $Amount = $rowGetSubscriptioPrice['Amount'];


             $sqlGetCode = "SELECT sum(Cement_Amount) as Cement_Amount2 FROM Send_Cement_Devode WHERE Voucher_ID='$Voucher_ID'  ";
                 $sqlGetEX = sqlsrv_query($connection, $sqlGetCode);
                 $rowGetSubscriptioPrice = sqlsrv_fetch_array($sqlGetEX);
                 $Cement_Amount2 = $rowGetSubscriptioPrice['Cement_Amount2'];
                 if($Cement_Amount2== null)
                 {
                     $Cement_Amount2=0;
                 }

              $result_cement=$Amount - $Cement_Amount2;

                   if($result_cement == 0){
                       
                       
                       $sql= "UPDATE  Voucher SET Voucher_complet_order=1 where VID = '$Voucher_ID'  ";
                       $sqlEX = sqlsrv_query( $connection, $sql );


        
                       
                   }







$Status='ok';

echo json_encode(
    array("Status" => $Status
    )
);


             ?>



