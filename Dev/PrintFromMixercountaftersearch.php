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




//// get car id
//$sqlGetCode = "SELECT * FROM car_info where Transfer_Cost_Print = '$new_Transfer_Cost_Print' ";
//$sqlGetCodeEX =  mysqli_query( $connection, $sqlGetCode );
//$rowGet  = mysqli_fetch_array( $sqlGetCodeEX);
//$Car_Name =$rowGet['Car_Name'];
//$Car_Name =$rowGet['Car_Name'];
//$Car_Name =$rowGet['Car_Name'];
//$Car_Name =$rowGet['Car_Name'];

// Get Data from Balance form
//$Voucher_ID = $_GET['Voucher_ID'];
//$SCID = $_GET['SCID'];

//// get car id
//$sqlGetCode = "SELECT * FROM car_info where Transfer_Cost_Print = '$new_Transfer_Cost_Print' ";
//$sqlGetCodeEX =  mysqli_query( $connection, $sqlGetCode );
//$rowGet  = mysqli_fetch_array( $sqlGetCodeEX);
//$Car_Name =$rowGet['Car_Name'];
//$Car_Name =$rowGet['Car_Name'];
//$Car_Name =$rowGet['Car_Name'];
//$Car_Name =$rowGet['Car_Name'];

?>

<html>
<head>
    <title>کۆنکرێتی بەهادین </title>
    <link rel="icon" href="Icon/titlicon.png" type="image/png">



</head>
    
<body style="font-family: Calibri; font-size: 14px; background-color: white; color: black; " onafterprint="myFunction()" >

<div style=" width: 100%;   " align="center">
<img src="Image/Hemn1-01.png" width="900" height="150">

<!--    <hr size="6" style="background-color: darkslateblue; width:900px;  margin-left: 0px; ">-->


    
    <table dir="rtl"  style='border-bottom: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;font-size: 11pt;'>
    <tr>
        <td><trong  >لە ڕێکەوتی :</trong></td>
         <td><trong ><?php echo $From_Date;  ?></trong></td>
           <td><trong style=" color: #ffff;" >----------</trong></td>
          <td><trong>بۆ ڕیکەوتی :</trong></td>
          <td><trong><?php echo $To_Date;  ?></trong></td>
        </tr>
    </table>
    <br>
<table class="InfoTable"  dir="rtl"  style='font-family:nrt;font-size: 11pt;'>
             <tr>
             <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt; text-align: center;"> ناوی شۆفێر </th>
                
                 <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt; text-align: center;"> کۆی کاروان </th>
                 <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;"> ژمارەی کاروانی ڕۆژ </th>
                 <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;"> نرخی ڕۆژ </th>
                 <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;"> ژمارەی کاروانی شەو </th>
                 <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;"> نرخی شەو </th>
                 <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;"> کۆ </th>
                 <th style=" border: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;"> واژۆ </th>

             </tr>

             <?php

//
$generall_total=0;
             
             $sqlGetCode = "SELECT * FROM DriverName where Driver_Status like N'%A%' order by Driver_Name DESC";
             $sqlGetEX = sqlsrv_query($connection, $sqlGetCode);
             
             while ($rowGetSubscriptioPrice = sqlsrv_fetch_array($sqlGetEX)) {
             
                 $Driver_Name = $rowGetSubscriptioPrice['Driver_Name'];
                 
            
                 // مەرجی نەبونی پەمپ سفر دەرنەچێت

                  $total=0;
                 $general_total=0;
                 $general_Count=0;
                 $Total_Count=0;
                 $Total_Day_Count=0;
                 $Total_Night_Count=0;
                 $counter=0;
                  $Night_Price=5000;
                 $Day_Price=3000; 
                
                 $sqlGetCodee = "SELECT COUNT(SCID) as CountId,Mixser_Name,Day_Statuse FROM Send_Cement_Devode  where Send_Date BETWEEN '$From_Date'and '$To_Date' and Mixser_Name Like N'%$Driver_Name%' group by Mixser_Name,Day_Statuse";
                 $sqlGetEXe = sqlsrv_query($connection, $sqlGetCodee);
                $counter=0;
                while($rowGetSubscriptioPricee = sqlsrv_fetch_array($sqlGetEXe)) {
                 
                  $CountId = $rowGetSubscriptioPricee['CountId'];
                 
                 $Mixser_Name = $rowGetSubscriptioPricee['Mixser_Name'];
                 $Day_Statuse = $rowGetSubscriptioPricee['Day_Statuse'];
                
               
                  if($Day_Statuse == 'N')
                  {
                     
                     
                      $total=  $CountId * $Night_Price;
                      $Day_Statuse='شەو';
                      $Total_Night_Count = $Total_Night_Count + $CountId;
                      
                  }
                    else
                    {
                       
                        $total=  $CountId * $Day_Price;
                        $Day_Statuse='ڕۆژ';
                        $Total_Day_Count=$Total_Day_Count+$CountId;
                    }
                     
                     $general_total=$general_total+$total;
                     $general_Count=$general_Count+$CountId;
                    
                   if ($counter % 2 == 0)
                   {
                    echo "<tr style='border-bottom: solid ; border-color: grey; border-width: 0.5px;font-family:nrt;font-size: 11pt;'>
                    <td style=' border-bottom: solid ; border-color: grey; border-width: 0.5px; text-align: center;' >" . $Driver_Name . "</td>
                    <td style=' border-bottom: solid ; border-color: grey; border-width: 0.5px; text-align: center;' >" . $general_Count . "</td>
                    <td style=' border-bottom: solid ; border-color: grey; border-width: 0.5px; text-align: center;' >" . $Total_Day_Count . "</td>
                     <td style=' border-bottom: solid ; border-color: grey; border-width: 0.5px; text-align: center;' >" . $Day_Price . "</td>
                     <td style=' border-bottom: solid ; border-color: grey; border-width: 0.5px; text-align: center;' >" . $Total_Night_Count . "</td>
                     <td style=' border-bottom: solid ; border-color: grey; border-width: 0.5px; text-align: center;' >" . $Night_Price . "</td>
                     <td style=' border-bottom: solid ; border-color: grey; border-width: 0.5px; text-align: center;' >" . $general_total . "</td>
                     <td style=' border-bottom: solid ; border-color: grey; border-width: 0.5px; text-align: center;' ></td>
                         </tr>";         
                   }
                    $counter++;
                    
            
             }
              
               
                 
                 $generall_total=$generall_total+$general_total;
              $general_total=0;    
         }
               echo "<tr><td colspan='6' >کۆی گشتی  </td><td > " . $generall_total . " </td></tr>";      

             ?>

         </table>
<br><br>

    
    </div>


<script>


 window.print();

    function myFunction() {

window.location.href = 'MiksarReportCount.php';
    }



</script>

</body>
</html>
