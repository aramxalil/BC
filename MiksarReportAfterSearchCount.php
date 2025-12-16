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
         <legend class="titleform" >ڕاپۆرتی  کاروان حسابی</legend>
<form   action="PrintFromMixercountaftersearch.php"  method="get" >
          <table dir="rtl" align="center" >
            <tr>
                     <td><input type="text" class="From_Date" name="From_Date" id="From_Date" value="<?php echo $From_Date; ?>" style="padding: 0px; margin: 0px; width: 0px; height: 0px; " ></td>
                    
          <td><input type="text" class="To_Date" name="To_Date" id="To_Date" value="<?php echo $To_Date; ?>" style="padding: 0px; margin: 0px; width: 0px; height: 0px; " ></td>
                
                     <td><input type="submit" value="پرینتکردن" class="button"  style="padding: 0; margin: 0;"  ></td>
       
                 </tr>
             </table>
         </form>
 <table class="InfoTable"  dir="rtl" align="center">
             <tr>
             <th>ناوی شۆفێر </th>
                
                 <th> کۆی کاروان </th>
                 <th> ژمارەی کاروانی ڕۆژ </th>
                 <th> نرخی ڕۆژ </th>
                 <th> ژمارەی کاروانی شەو </th>
                 <th> نرخی شەو </th>
                 <th> کۆ </th>
                 <th> واژۆ </th>

             </tr>

             <?php

//
$generall_total=0;
             
//             $sqlGetCode = "SELECT * FROM DriverName where Driver_Status like N'%A%' order by Driver_Name DESC";
//             $sqlGetEX = sqlsrv_query($connection, $sqlGetCode);
//             
//             while ($rowGetSubscriptioPrice = sqlsrv_fetch_array($sqlGetEX)) {
//             
//                 $Driver_Name = 'فەرمان سامان';
                 
            
                 // مەرجی نەبونی پەمپ سفر دەرنەچێت
$Driver_Name='دانا عوسمان';
     
     
                  $general_Count1=   0;
                  $Total_Day_Count1=   0 ;
                  $Day_Price1=    0 ;
                  $Total_Night_Count1=    0;
                   $Night_Price1=   0 ;
                   $general_total1=  0 ;
     
                  $general_Count2=   0;
                  $Total_Day_Count2=  0 ;
                  $Day_Price2=    0 ;
                  $Total_Night_Count2=    0;
                   $Night_Price2=   0 ;
                   $general_total2=  0 ;
     
     
     
     
                  $total=0;
                 $general_total=0;
                 $general_Count=0;
                 $Total_Count=0;
                 $Total_Day_Count=0;
                 $Total_Night_Count=0;
                 $counter=0;
                  $Night_Price=5000;
                 $Day_Price=3000; 
                 $test_Name=0;
                
                 $sqlGetCodee = "SELECT COUNT(SCID) as CountId,Mixser_Name,Day_Statuse FROM Send_Cement_Devode  where Send_Date BETWEEN '$From_Date'and '$To_Date' and Mixser_Name Like N'%دانا عوسمان%' group by Mixser_Name,Day_Statuse";
                 $sqlGetEXe = sqlsrv_query($connection, $sqlGetCodee);
                $counter=0;
                while($rowGetSubscriptioPricee = sqlsrv_fetch_array($sqlGetEXe)) {
                 
                  $CountId = $rowGetSubscriptioPricee['CountId'];
                 
                 $Mixser_Name = $rowGetSubscriptioPricee['Mixser_Name'];
                 $Day_Statuse = $rowGetSubscriptioPricee['Day_Statuse'];
                
                    $test_Name++;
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
                    
                  if($test_Name == 1){
                  
                  $general_Count1=   $general_Count;
                  $Total_Day_Count1=   $Total_Day_Count ;
                  $Day_Price1=    $Day_Price ;
                  $Total_Night_Count1=    $Total_Night_Count;
                   $Night_Price1=   $Night_Price ;
                   $general_total1=   $general_total ;
                  }
                    else {
                  
                  $general_Count2=   $general_Count - $general_Count1;
                  $Total_Day_Count2=   $Total_Day_Count - $Total_Day_Count1 ;
                  $Day_Price2=    $Day_Price ;
                  $Total_Night_Count2=    $Total_Night_Count;
                   $Night_Price2=   $Night_Price ;
                   $general_total2=   $general_total ;
                    }
                    
                      
                  $general_Count3=   $general_Count1+$general_Count2;
                  $Total_Day_Count3=   $Total_Day_Count1+$Total_Day_Count2 ;
                  
                  $Total_Night_Count3=    $Total_Night_Count1+$Total_Night_Count2;
                   
                   $general_total3=   $general_total1+$general_total2 ;
                    
                    
                   if($test_Name == 2){ 
                    
                    echo "<tr><td >" . $Driver_Name . "</td>
                    <td>" . $general_Count3 . "</td>
                    <td>" . $Total_Day_Count3 . "</td>
                     <td>" . $Day_Price . "</td>
                     <td>" . $Total_Night_Count3 . "</td>
                     <td>" . $Night_Price . "</td>
                     <td>" . $general_total3 . "</td>
                      <td>" . $test_Name . "</td>
                     <td></td>
                         </tr>";   
                   }
                    $counter++;
                    
            
//             }
              
               
                 
                 $generall_total=$generall_total+$general_total;
              $general_total=0;    
         }
               echo "<tr><td colspan='6' >کۆی گشتی  </td><td > " . $generall_total . " </td></tr>";      

             ?>

         </table>
<br><br>

     </div>

 </body>
	
</html>   


