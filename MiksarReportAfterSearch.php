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
        <title>کۆنکرێتی بەهادین</title>

        <link rel="icon" href="Icon/titlicon.png" type="image/png">
        <link   href="Css/General.CSS" rel="stylesheet" type="text/css">
        <link   href="Css/City.CSS" rel="stylesheet" type="text/css">
        <link   href="Css/Forms.CSS" rel="stylesheet" type="text/css">
        <link   href="Css/Detial.CSS" rel="stylesheet" type="text/css">
        <link   href="Css/sweetalert.css" rel="stylesheet" type="text/css">
        <script src="JS/sweetalert.min.js"></script>
        <script src="Js/jquery-1.10.2.js"></script>
        <script src="Js/jquery-ui-1.10.4.custom.min.js" type="text/livescript"></script>

    </head>
	
	

	 <body >
     <!--Header Page for All page-->
     <div class="header" >
         <a href="Logout.php"  ><img src="Icon/logout.png" class="Logout" title="Logout"> </a>
         <a href="MiksarReport.php" > &nbsp;&nbsp;&nbsp;<img src="Icon/home.png" class="Logout" title="Home"></a>
         <h3 class="CompanyName">کۆنکرێتی بەهادین</h3>
         <h3 class="UserName"><?php  echo  $FullName; ?></h3>
     </div>



     <div class="Profiletable" style="margin-top: 3%; width: 96%; margin-left: 2%; overflow-y: auto;">
         <br>
         <legend class="titleform" >ڕاپۆرتی فرۆش</legend>

         <table align="center">
         
         <tr>
                   
       

                     <td ><input type="button" value="پرینتکردن" class="button"  onclick="window.location.href='PrintMiksarReportAfterSearch.php?From_Date= <?php echo $From_Date;?>&To_Date=<?php echo $To_Date;?>&Mixer_Number=<?php echo $Mixer_Number;?>&Mixer_Driver_Name=<?php echo$Mixer_Driver_Name;?>'" style="padding: 0; margin: 0;"  ></td>
                
             <tr>
        
        </table>
 


         <table class="InfoTable"  dir="rtl" align="center">
        
             <th>ژمارە</th>
             <th width='100px'   >ژمارەی پسوڵە</th>
             
                <th >بەروار</th>
                 <th>ناوی شۆفێر </th>
                 <th>ژمارەی میکسەر</th>
                 <th>بڕی چیمەنتۆ</th>
              
                 <th>ڕێژەی چیمەنتۆ</th>
                 <th>کات</th>
                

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

 </body>
	
</html>   


