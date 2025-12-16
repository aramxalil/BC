<?php
//Open DB
include 'Connection.php';

// start Session
session_start();
$UserName=$_SESSION["UserName"];


$Date = date("Y/m/d");
$time=date("g:iA");


$Voucher_Number =$_GET['Voucher_Number'];
$Customer_Status =$_GET['Customer_Status'];
$Phone_Number =$_GET['Phone_Number'];
$Second_name =$_GET['Second_name'];
$Therd_name =$_GET['Therd_name'];
$first_Name = $_GET['Full_name'];
$Full_name =  $first_Name ." ".  $Second_name ." ". $Therd_name;

$Address =$_GET['Address'];
$Note =$_GET['Note'];
$Delever_Date =$_GET['Delever_Date'];
$Delever_Time =$_GET['Delever_Time'];
$Pump_Name =$_GET['Pump_Name'];
$Driver_Name =$_GET['Driver_Name'];
$Pump_Price =$_GET['Pump_Price'];
$Extra_Amount =$_GET['Extra_Amount'];
$Extra_Price =$_GET['Extra_Price'];
$Final_Total =$_GET['Final_Total'];
$Item_Value =$_GET['Item'];
$Qty_Value =$_GET['Qty'];
$price_Value =$_GET['price'];
$SalePrice_Value =$_GET['SalePrice'];
$amt_Value =$_GET['amt'];

$Allow_Pump =$_GET['Allow_Pump'];
$SmentFor =$_GET['SmentFor'];


$Reciver_Name =$_GET['Reciver_Name'];
$Reciver_Number =$_GET['Reciver_Number'];
$Delivary_Pricer =$_GET['Delivary_Price'];
$Return_Cment =$_GET['Return_Cment'];
$Allow_Mkaab =$_GET['Allow_Mkaab'];
$LocalNote =$_GET['LocalNote'];
$CentralNote =$_GET['CentralNote'];




$Total =0;
$Descount =0;
$Voucher_Stats_Cheack ='Request';
$Accountant_Status ='NoRead';
$Central ='NoChoose';
$Delete_Status ='No';
$Delete_Date ='9999/12/30';
$Delete_Note ='No Note';
$Edit_Date ='9999/12/30';
$Entry_Time = date("h:i:sa");



for($i=0 ; $i < 1; $i++) {

    $sqlI = "
    INSERT INTO    Voucher_Item (Voucher_ID,Sment_Type,Amount,Standard_Price,Sale_Price,Row_Total,Entry_Date,Delever_Date)
                              VALUES ('$Voucher_Number',N'$Item_Value[$i]','$Qty_Value[$i]','$price_Value[$i]','$SalePrice_Value[$i]','$amt_Value[$i]','$Date','$Delever_Date')";
    $sqlIEX = sqlsrv_query($connection, $sqlI);

}

$sql= "UPDATE  Customer_Info SET Ful_Name=N'$Full_name' where Phone_Number like '$Phone_Number'  ";
$sqlEX = sqlsrv_query( $connection, $sql );


    $sqlV = "INSERT INTO   Voucher (Customer_Phone_Number,Customer_Statuse,Address,Note,Delever_Date,Delever_Time
                                    ,Pump_Name,Pump_Driver_Name,Pump_Price,Darman_Amount,Darman_Price
                                    ,Total,Descount,Final_Total,Voucher_Statuse,Accountant_Statuse,Central
                                    ,Delete_Statuse,Delete_date,Delete_Note,Edit_Date,Entry_Date,Allow_Pump,Recivar_Name,Recivar_Number,customer_Name_For_Order,Delivary_Price,Entry_Time,Return_Cment,Allow_Mkaab,SmentFor,Local_Note,CentralNote)
                                    
                             VALUES (N'$Phone_Number',N'$Customer_Status',N'$Address',N'$Note','$Delever_Date','$Delever_Time'
                                    ,N'$Pump_Name',N'$Driver_Name','$Pump_Price','$Extra_Amount','$Extra_Price'
                                    ,'$Total','$Descount','$Final_Total',N'$Voucher_Stats_Cheack',N'$Accountant_Status',N'$Central'
                                    ,N'$Delete_Status','$Delete_Date',N'$Delete_Note','$Edit_Date','$Date',N'$Allow_Pump',N'$Reciver_Name',N'$Reciver_Number',N'$Full_name',N'$Delivary_Pricer','$Entry_Time',N'$Return_Cment',N'$Allow_Mkaab',N'$SmentFor',N'$LocalNote',N'$CentralNote')";
    $sqlVEX = sqlsrv_query( $connection, $sqlV );

    if($Customer_Status == null){

        $sqlV = "INSERT INTO   Customer_Info (Ful_Name,Phone_Number,Address,Lon,Entry_Date,Note,Second_Name,Therd_Name,first_Name)
                                VALUES (N'$Full_name',N'$Phone_Number',N'$Address','$Total','$Date',N'$Note',N'$Second_name',N'$Therd_name',N'$first_Name')";
        $sqlVEX = sqlsrv_query( $connection, $sqlV );

                }





?>

<script>

window.location.href = 'TodayStatuseReport.php';

</script>