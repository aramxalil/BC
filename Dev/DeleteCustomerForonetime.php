<?php
//Open DB
include 'Connection.php';


$sqlGetCodeee = "SELECT * FROM Customer_Info  ";
$sqlGetEXee = sqlsrv_query($connection, $sqlGetCodeee);
$counter = 1;
$value=123;
$value2=1;
while ($rowGetSubscriptioPriceee = sqlsrv_fetch_array($sqlGetEXee)) {

$Phone_Number = $rowGetSubscriptioPriceee['Phone_Number'];




// ----------------------------
$sqlGetCodee = "SELECT * FROM Voucher where Customer_Phone_Number like N'%$Phone_Number%'  ";
$sqlGetEXe = sqlsrv_query($connection, $sqlGetCodee);
$rowGetSubscriptioPricee = sqlsrv_fetch_array($sqlGetEXe);

$VID = $rowGetSubscriptioPricee['VID'];

if($VID != null)
{
    echo 'Count => '.$counter.' , ';
    
    echo 'Php  => '.$Phone_Number.' , Customer not  deletet  <br>';
  
    $sql= "UPDATE  Customer_Info SET Lon='$value2'  where Phone_Number like N'%$Phone_Number%'   ";
    $sqlEX = sqlsrv_query( $connection, $sql );



}
else
{

    
  
    $sql= "UPDATE  Customer_Info SET Lon='$value'  where Phone_Number like N'%$Phone_Number%' and Lone !='123'  ";
$sqlEX = sqlsrv_query( $connection, $sql );

if($sqlEX)
{
    echo 'Count => '.$counter.' , ';
    
    echo 'Php  => '.$Phone_Number.' , Customer  deletet  <br>';
}

}

$counter++;
}

?>

