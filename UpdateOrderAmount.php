<?php
//Open DB
include 'Connection.php';

// start Session
session_start();
$UserName=$_SESSION["UserName"];
// Get Data
$Voucher_Number = $_GET['Voucher_Number'];
$New_Amoute_Cement= $_GET['New_Amoute_Cement'];
$Cement_Type = $_GET['Cement_Type'];
$Sale_Price= $_GET['Sale_Price'];
$Address = $_GET['Address'];
$Note= $_GET['Note'];
$Pump_Price = $_GET['Pump_Price'];
$Driver_Name= $_GET['Driver_Name'];
$Pump_Name = $_GET['Pump_Name'];
$Extra_Price = $_GET['Extra_Price'];
$Extra_Amount = $_GET['Extra_Amount'];
$Final_Total = $_GET['Final_Total'];
$Delever_Time = $_GET['Delever_Time'];
$Return_Cment = $_GET['Return_Cment'];
$Allow_Mkaab = $_GET['Allow_Mkaab'];
$SmentFor = $_GET['SmentFor'];
$NewCentralNote = $_GET['NewCentralNote'];







$Phone_Number = $_GET['Phone_Number'];
$Full_name = $_GET['Full_name'];


$Phone_Number_Reciver = $_GET['Phone_Number_Reciver'];
$Full_name_Reciver = $_GET['Full_name_Reciver'];

$Customer_Status = $_GET['Customer_Status'];
$Allow_Pump = $_GET['Allow_Pump'];
$real_Date = $_GET['real_Date'];
$Delivary_Price = $_GET['Delivary_Price'];
$New_Sale_Price = $_GET['New_Sale_Price'];


$Date = date("Y/m/d");
$Old_Entry_Time = date("h:i:sa");
// insert old data

$Old_Voucher_Number=$Voucher_Number;

$sqlGetCode = "SELECT * FROM Voucher WHERE VID='$Old_Voucher_Number'  ";
$sqlGetEX =  sqlsrv_query ( $connection, $sqlGetCode );
$rowGetSubscriptioPrice  = sqlsrv_fetch_array( $sqlGetEX);

$Old_VID = $rowGetSubscriptioPrice['VID'];
$Old_Customer_Statuse = $rowGetSubscriptioPrice['Customer_Statuse'];
$Old_phone_Number = $rowGetSubscriptioPrice['Customer_Phone_Number'];
$Old_Address = $rowGetSubscriptioPrice['Address'];
$Old_Note = $rowGetSubscriptioPrice['Note'];
$Old_Delever_Date = $rowGetSubscriptioPrice['Delever_Date']  ->format('d/m/Y');
$Old_Delever_Time =$rowGetSubscriptioPrice['Delever_Time'] ->format('H:i:s');
$Old_Allow_Pump =$rowGetSubscriptioPrice['Allow_Pump'];
$Old_Pump_Name =$rowGetSubscriptioPrice['Pump_Name'];
$Old_Pump_Driver_Name =$rowGetSubscriptioPrice['Pump_Driver_Name'];
$Old_Pump_Price =$rowGetSubscriptioPrice['Pump_Price'];
$Old_Darman_Amount =$rowGetSubscriptioPrice['Darman_Amount'];
$Old_Darman_Price =$rowGetSubscriptioPrice['Darman_Price'];

$Old_Recivar_Name =$rowGetSubscriptioPrice['Recivar_Name'];
$Old_Recivar_Number =$rowGetSubscriptioPrice['Recivar_Number'];
$Old_Delivary_Price =$rowGetSubscriptioPrice['Delivary_Price'];
$Old_Return_Cment =$rowGetSubscriptioPrice['Return_Cment'];


$sqlGetCodew = "SELECT * FROM Voucher_Item WHERE Voucher_ID = '$Old_VID'  ";
$sqlGetEXw =  sqlsrv_query ( $connection, $sqlGetCodew );
$rowGetSubscriptioPricew  = sqlsrv_fetch_array( $sqlGetEXw);
$Old_Amount = $rowGetSubscriptioPricew['Amount'];
$Old_Sment_Type = $rowGetSubscriptioPricew['Sment_Type'];
$Old_Sale_Price = $rowGetSubscriptioPricew['Sale_Price'];


$sqlV = "INSERT INTO   Voucher_Edit (
old_Voucher_Number,
old_Customer_Statuse,
old_Customer_Phone_Number,
old_Address,
old_Note,
old_Delever_Date,
old_Delever_Time,
old_Allow_Pump,
old_Pump_Name,
old_Pump_Driver_Name,
old_Pump_Price,
old_Darman_Amount,
old_Darman_Price,
old_Recivar_Name,
old_Recivar_Number,
old_Delivary_Price,
old_Amount,
old_Sment_Type,
old_Sale_Price,
old_Edite_date,
old_Edit_Time,
old_User,
Return_Cment)

VALUES (N'$Old_VID',N'$Old_Customer_Statuse',N'$Old_phone_Number',N'$Old_Address',N'$Old_Note','$Old_Delever_Date'
,'$Old_Delever_Time',N'$Old_Allow_Pump',N'$Old_Pump_Name',N'$Old_Pump_Driver_Name','$Old_Pump_Price'
,'$Old_Darman_Amount','$Old_Darman_Price',N'$Old_Recivar_Name',N'$Old_Recivar_Number','$Old_Delivary_Price','$Old_Amount'
,N'$Old_Sment_Type','$Old_Sale_Price','$Date','$Old_Entry_Time',N'$UserName',N'$Old_Return_Cment')";
$sqlVEX = sqlsrv_query( $connection, $sqlV );

// update voucher ------------



$sql= "UPDATE  Voucher SET Customer_Phone_Number=N'$Phone_Number',Customer_Statuse=N'$Customer_Status',Edit_Date='$Date',Address=N'$Address',Note=N'$Note',Pump_Name=N'$Pump_Name'
                           ,Pump_Driver_Name=N'$Driver_Name',Pump_Price='$Pump_Price',Darman_Amount='$Extra_Amount'
                            ,Darman_Price='$Extra_Price',Final_Total='$Final_Total',Delever_Time='$Delever_Time',Allow_Pump=N'$Allow_Pump',Delever_Date='$real_Date',Recivar_Name=N'$Full_name_Reciver',Recivar_Number=N'$Phone_Number_Reciver',Delivary_Price='$Delivary_Price',Return_Cment=N'$Return_Cment',Allow_Mkaab=N'$Allow_Mkaab',SmentFor=N'$SmentFor',CentralNote=N'$NewCentralNote'     where VID = '$Voucher_Number'  ";
$sqlEX = sqlsrv_query( $connection, $sql );

$sql= "UPDATE  Voucher_Item SET Amount='$New_Amoute_Cement',Sment_Type='$Cement_Type',Sale_Price='$New_Sale_Price',Delever_Date='$real_Date' where Voucher_ID = '$Voucher_Number'  ";
$sqlEX = sqlsrv_query( $connection, $sql );



             $sqlGetCode = "SELECT * FROM Voucher_Item WHERE Voucher_ID='$Voucher_Number'  ";
             $sqlGetEX = sqlsrv_query($connection, $sqlGetCode);
             $rowGetSubscriptioPrice = sqlsrv_fetch_array($sqlGetEX);

                 $Amount = $rowGetSubscriptioPrice['Amount'];


             $sqlGetCode = "SELECT sum(Cement_Amount) as Cement_Amount2 FROM Send_Cement_Devode WHERE Voucher_ID='$Voucher_Number'  ";
                 $sqlGetEX = sqlsrv_query($connection, $sqlGetCode);
                 $rowGetSubscriptioPrice = sqlsrv_fetch_array($sqlGetEX);
                 $Cement_Amount2 = $rowGetSubscriptioPrice['Cement_Amount2'];
                 if($Cement_Amount2== null)
                 {
                     $Cement_Amount2=0;
                 }

              $result_cement = $Amount - $Cement_Amount2;

                   if($result_cement == 0){
                       
                       
                       $sql= "UPDATE  Voucher SET Voucher_complet_order=1 where VID = '$Voucher_Number'  ";
                       $sqlEX = sqlsrv_query( $connection, $sql );


        
                       
                   }


$Status='ok';

echo json_encode(
    array("Status" => $Status
    )
);

             ?>



