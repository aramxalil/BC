<?php
//Open DB
include 'Connection.php';

// start Session
session_start();
$UserName=$_SESSION["UserName"];
$FullName=$_SESSION["FullName"];
$Date = date("Y/m/d");



$From_Date =$_GET['From_Date'];
$To_Date =$_GET['To_Date'];
$Mixer_Number =$_GET['Mixer_Number'];
$Mixer_Driver_Name =$_GET['Mixer_Driver_Name'];

?>

<html>
<head>
    <title>کۆنکرێتی بەهادین </title>
    <link rel="icon" href="Icon/titlicon.png" type="image/png">



</head>
    
<body style="font-family: Calibri; font-size: 14px; background-color: white; color: black; " onafterprint="myFunction()" >

<div style=" width: 60%;   " align="left">
<img src="Image/Hemn1-01.png" width="900" height="150">

    <hr size="6" style="background-color: darkslateblue; width:900px;  margin-left: 0px; ">





    <table class="InfoTable"  border="0"   align="center" dir="rtl" style="margin-right: 1%; width:900px; ">
        
        <th style="background-color: #ff8406;">  ژمارە</th>
        <th style="background-color: #ff8406;"   >ژمارەی پسوڵە</th>
        
           <th style="background-color: #ff8406;" >بەروار</th>
            <th style="background-color: #ff8406;">ناوی شۆفێر </th>
            <th style="background-color: #ff8406;">ژمارەی میکسەر</th>
            <th style="background-color: #ff8406;">بڕی چیمەنتۆ</th>
         
            <th style="background-color: #ff8406;">ڕێژەی چیمەنتۆ</th>
            <th style="background-color: #ff8406;">کات</th>
           

        </tr>

        <?php

//



$sqlGetCodeee = "SELECT * FROM Voucher WHERE Delever_Date  Between '$From_Date' and '$To_Date'  ";
$sqlGetEXee = sqlsrv_query($connection, $sqlGetCodeee);
$counter = 0;
$totalCment=0;
while ($rowGetSubscriptioPriceee = sqlsrv_fetch_array($sqlGetEXee)) {

$VID = $rowGetSubscriptioPriceee['VID'];

    

$sqlGetCodeeee = "SELECT * FROM Voucher_Item WHERE Voucher_ID='$VID'  ";
$sqlGetEXeee = sqlsrv_query($connection, $sqlGetCodeeee);

$rowGetSubscriptioPriceeee = sqlsrv_fetch_array($sqlGetEXeee);


$Sment_Type = $rowGetSubscriptioPriceeee['Sment_Type'];

$sqlGetCodew = "SELECT * FROM Item WHERE ID='$Sment_Type'  ";
$sqlGetEXw = sqlsrv_query($connection, $sqlGetCodew);
$rowGetSubscriptioPricew = sqlsrv_fetch_array($sqlGetEXw);

$ItemName = $rowGetSubscriptioPricew['ItemName'];


              
         
            // مەرجی نەبونی پەمپ سفر دەرنەچێت

            
           if($Mixer_Number == null && $Mixer_Driver_Name == null){

           
            $sqlGetCodee = "SELECT * FROM Send_Cement_Devode where Voucher_ID= '$VID'    ";
            $sqlGetEXe = sqlsrv_query($connection, $sqlGetCodee);
           
           while($rowGetSubscriptioPricee = sqlsrv_fetch_array($sqlGetEXe)) {
            
            $SCID = $rowGetSubscriptioPricee['SCID'];
            $Mixser_Numer = $rowGetSubscriptioPricee['Mixser_Numer'];
            $Mixser_Name = $rowGetSubscriptioPricee['Mixser_Name'];
            $Cement_Amount = $rowGetSubscriptioPricee['Cement_Amount'];
            $Send_Date = $rowGetSubscriptioPricee['Send_Date']->format('Y/m/d');
            $Send_Time = $rowGetSubscriptioPricee['Send_Time']->format('h:iA');

                $counter++;
                $totalCment= $totalCment + $Cement_Amount;
                if ($counter % 2 == 0) {
                    echo "<tr><td > " . $counter . " </td><td  >" . $SCID  . "  </td><td>" . $Send_Date . "</td><td>" . $Mixser_Name . "</td><td>" . $Mixser_Numer . "</td><td>" . $Cement_Amount . "</td><td>" . $ItemName . "</td><td>" . $Send_Time . "</td></tr>";
                } else {

                    echo "<tr ><td style='background-color: #dddbdc;' > " . $counter . " </td><td style='background-color: #dddbdc;' > " . $SCID . "</td></td><td style='background-color: #dddbdc;' > " . $Send_Date . "</td><td style='background-color: #dddbdc;' >" . $Mixser_Name . "</td><td style='background-color: #dddbdc;' >" . $Mixser_Numer . "</td><td style='background-color: #dddbdc;' >" . $Cement_Amount . "</td><td style='background-color: #dddbdc;' >" . $ItemName . "</td><td style='background-color: #dddbdc;' >" . $Send_Time . "</td></tr>";

                }

        }
       }
       else if($Mixer_Number != null && $Mixer_Driver_Name == null)
       {
          
           $sqlGetCodee = "SELECT * FROM Send_Cement_Devode where Voucher_ID= '$VID' and Mixser_Numer = '$Mixer_Number'   ";
           $sqlGetEXe = sqlsrv_query($connection, $sqlGetCodee);
          
          while($rowGetSubscriptioPricee = sqlsrv_fetch_array($sqlGetEXe)) {
           
           $SCID = $rowGetSubscriptioPricee['SCID'];
           $Mixser_Numer = $rowGetSubscriptioPricee['Mixser_Numer'];
           $Mixser_Name = $rowGetSubscriptioPricee['Mixser_Name'];
           $Cement_Amount = $rowGetSubscriptioPricee['Cement_Amount'];
           $Send_Date = $rowGetSubscriptioPricee['Send_Date']->format('Y/m/d');
           $Send_Time = $rowGetSubscriptioPricee['Send_Time']->format('h:iA');

               $counter++;
               $totalCment= $totalCment + $Cement_Amount;
               if ($counter % 2 == 0) {
                   echo "<tr><td > " . $counter . " </td><td  >" . $SCID  . "  </td><td>" . $Send_Date . "</td><td>" . $Mixser_Name . "</td><td>" . $Mixser_Numer . "</td><td>" . $Cement_Amount . "</td><td>" . $ItemName . "</td><td>" . $Send_Time . "</td></tr>";
               } else {

                   echo "<tr ><td style='background-color: #dddbdc;' > " . $counter . " </td><td style='background-color: #dddbdc;' > " . $SCID . "</td></td><td style='background-color: #dddbdc;' > " . $Send_Date . "</td><td style='background-color: #dddbdc;' >" . $Mixser_Name . "</td><td style='background-color: #dddbdc;' >" . $Mixser_Numer . "</td><td style='background-color: #dddbdc;' >" . $Cement_Amount . "</td><td style='background-color: #dddbdc;' >" . $ItemName . "</td><td style='background-color: #dddbdc;' >" . $Send_Time . "</td></tr>";

               }

       }
       }
       else if ($Mixer_Number == null && $Mixer_Driver_Name != null)
       {
           $sqlGetCodee = "SELECT * FROM Send_Cement_Devode where Voucher_ID= '$VID' and Mixser_Name = '$Mixer_Driver_Name'   ";
           $sqlGetEXe = sqlsrv_query($connection, $sqlGetCodee);
          
          while($rowGetSubscriptioPricee = sqlsrv_fetch_array($sqlGetEXe)) {
           
           $SCID = $rowGetSubscriptioPricee['SCID'];
           $Mixser_Numer = $rowGetSubscriptioPricee['Mixser_Numer'];
           $Mixser_Name = $rowGetSubscriptioPricee['Mixser_Name'];
           $Cement_Amount = $rowGetSubscriptioPricee['Cement_Amount'];
           $Send_Date = $rowGetSubscriptioPricee['Send_Date']->format('Y/m/d');
           $Send_Time = $rowGetSubscriptioPricee['Send_Time']->format('h:iA');

               $counter++;
               $totalCment= $totalCment + $Cement_Amount;
               if ($counter % 2 == 0) {
                   echo "<tr><td > " . $counter . " </td><td  >" . $SCID  . "  </td><td>" . $Send_Date . "</td><td>" . $Mixser_Name . "</td><td>" . $Mixser_Numer . "</td><td>" . $Cement_Amount . "</td><td>" . $ItemName . "</td><td>" . $Send_Time . "</td></tr>";
               } else {

                   echo "<tr ><td style='background-color: #dddbdc;' > " . $counter . " </td><td style='background-color: #dddbdc;' > " . $SCID . "</td></td><td style='background-color: #dddbdc;' > " . $Send_Date . "</td><td style='background-color: #dddbdc;' >" . $Mixser_Name . "</td><td style='background-color: #dddbdc;' >" . $Mixser_Numer . "</td><td style='background-color: #dddbdc;' >" . $Cement_Amount . "</td><td style='background-color: #dddbdc;' >" . $ItemName . "</td><td style='background-color: #dddbdc;' >" . $Send_Time . "</td></tr>";

               }

       }
       }
       else{
           $sqlGetCodee = "SELECT * FROM Send_Cement_Devode where Voucher_ID= '$VID' and Mixser_Name like '$Mixer_Driver_Name'  and Mixser_Numer like '$Mixer_Number'    ";
           $sqlGetEXe = sqlsrv_query($connection, $sqlGetCodee);
          
          while($rowGetSubscriptioPricee = sqlsrv_fetch_array($sqlGetEXe)) {
           
           $SCID = $rowGetSubscriptioPricee['SCID'];
           $Mixser_Numer = $rowGetSubscriptioPricee['Mixser_Numer'];
           $Mixser_Name = $rowGetSubscriptioPricee['Mixser_Name'];
           $Cement_Amount = $rowGetSubscriptioPricee['Cement_Amount'];
           $Send_Date = $rowGetSubscriptioPricee['Send_Date']->format('Y/m/d');
           $Send_Time = $rowGetSubscriptioPricee['Send_Time']->format('h:iA');

               $counter++;
               $totalCment= $totalCment + $Cement_Amount;
               if ($counter % 2 == 0) {
                   echo "<tr><td > " . $counter . " </td><td  >" . $SCID  . "  </td><td>" . $Send_Date . "</td><td>" . $Mixser_Name . "</td><td>" . $Mixser_Numer . "</td><td>" . $Cement_Amount . "</td><td>" . $ItemName . "</td><td>" . $Send_Time . "</td></tr>";
               } else {

                   echo "<tr ><td style='background-color: #dddbdc;' > " . $counter . " </td><td style='background-color: #dddbdc;' > " . $SCID . "</td></td><td style='background-color: #dddbdc;' > " . $Send_Date . "</td><td style='background-color: #dddbdc;' >" . $Mixser_Name . "</td><td style='background-color: #dddbdc;' >" . $Mixser_Numer . "</td><td style='background-color: #dddbdc;' >" . $Cement_Amount . "</td><td style='background-color: #dddbdc;' >" . $ItemName . "</td><td style='background-color: #dddbdc;' >" . $Send_Time . "</td></tr>";

               }

       }
       }
         }
         echo "<tr><td >  Total Mixer  </td><td  >" . $counter  . "  </td><td>Total Cement Amount </td><td>" . $totalCment . "</td></tr>";
                

        ?>

    </table>
    



    </div>


<script>


    window.print();

    function myFunction() {

        window.location.href = 'MiksarReport.php';
    }



</script>

</body>
</html>
