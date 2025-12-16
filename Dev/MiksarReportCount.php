<?php
//Open DB
include 'Connection.php';

// start Session
session_start();
$UserName=$_SESSION["UserName"];
$FullName=$_SESSION["FullName"];
$Date = date("Y/m/d");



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
         <a href="Main.php" > &nbsp;&nbsp;&nbsp;<img src="Icon/home.png" class="Logout" title="Home"></a>
         <h3 class="CompanyName">کۆنکرێتی بەهادین</h3>
         <h3 class="UserName"><?php  echo  $FullName; ?></h3>
     </div>



     <div class="Profiletable" style="margin-top: 3%; width: 96%; margin-left: 2%; overflow-y: auto;">
         <br>
         <legend class="titleform" >ڕاپۆرتی کاروان حسابی</legend>

         <form   action="MiksarReportAfterSearchCount.php"  method="get" >
             <table dir="rtl" align="center" >
                 <tr>
                     <td style="color: black;">لە بەرواری </td><td style="color: black;">تا بەرواری</td>
                 </tr>
                 <tr>
                     <td><input type="date" class="From_Date" name="From_Date" id="From_Date" style="width: 100%; height: 40px;  background-color: #125e17; color: white;" required></td>
                    <td><input type="date" class="To_Date" name="To_Date" id="To_Date" style="width: 100%; height: 40px;  background-color: #125e17; color: white;" required></td>
                 </tr>

                 <tr>
           

                 <tr>
                    <td><input type="submit" value="گەڕان" class="button" style="padding: 0; margin: 0;"  ></td>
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
                 
                 $sqlGetCodee = "SELECT COUNT(SCID) as CountId,Mixser_Name,Day_Statuse FROM Send_Cement_Devode  where Send_Date='2025-02-05'  group by Mixser_Name,Day_Statuse ";
                 
                 $sqlGetEXe = sqlsrv_query($connection, $sqlGetCodee);
               
                while($rowGetSubscriptioPricee = sqlsrv_fetch_array($sqlGetEXe)) {
                 
                 $CountId = $rowGetSubscriptioPricee['CountId'];
                 
                 $Mixser_Name = $rowGetSubscriptioPricee['Mixser_Name'];
                 $Day_Statuse = $rowGetSubscriptioPricee['Day_Statuse'];
                
                $Driver_Name = $Mixser_Name ;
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
                    
                    if($Day_Statuse == 'N')
                    {
                        $general_Count =$general_Count -$Total_Day_Count;
                    }
                   
                    echo "<tr><td>" . $Driver_Name . "</td>
                    <td>" . $general_Count . "</td>
                    <td>" . $Total_Day_Count . "</td>
                     <td>" . $Day_Price . "</td>
                     <td>" . $Total_Night_Count . "</td>
                     <td>" . $Night_Price . "</td>
                     <td>" . $general_total . "</td>
                     <td></td>
                         </tr>";         
                   
                   
                      $counter++;
                      $Total_Day_Count=0;
                      $Total_Night_Count=0;
                      $general_Count=0;
            
            // }
              
               
                 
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


