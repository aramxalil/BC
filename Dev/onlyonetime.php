<?php
//Open DB
include 'Connection.php';

// start Session
session_start();
$Date = date("Y/m/d");

$sqlGetCode = "SELECT * FROM Amin_Customer_Info  ";
$sqlGetEX =  sqlsrv_query ( $connection, $sqlGetCode );
$con=1;
while ($rowGetSubscriptioPrice  = sqlsrv_fetch_array( $sqlGetEX))
{
    $Full_Name = $rowGetSubscriptioPrice['Customer_Name'];
    $Phone_Number = $rowGetSubscriptioPrice['Phone_Number'];
    $Address = '  ';
    $Total= '0';
    
    $Note = 'لە ئەمینەوە هێنراوە';


    $sqlV = "INSERT INTO   Customer_Info (Ful_Name,Phone_Number,Address,Lon,Entry_Date,Note)
    VALUES (N'$Full_Name',N'$Phone_Number',N'$Address','$Total','$Date',N'$Note')";
    $sqlVEX = sqlsrv_query( $connection, $sqlV );

    echo $Full_Name .' =====>  '. $con. '<br>';

    $con++;
}




             ?>

