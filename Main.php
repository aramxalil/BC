<?php
//Open DB
include 'Connection.php';

// start Session
session_start();
$UserName=$_SESSION["UserName"];
$Position=$_SESSION['Position'];
$FullName=$_SESSION["FullName"];
$Date = date("Y/m/d");

?>

<html>
	<head>
        <title>کۆنکرێتی بەهادین </title>

        <link rel="icon" href="Icon/titlicon.png" type="image/png">
        <link   href="Css/General.CSS" rel="stylesheet" type="text/css">
    <link   href="Css/Main.CSS" rel="stylesheet" type="text/css">



    </head>
	
	
	 
	 <body >
     <!--Header Page for All page-->
   <div class="header" >
       <a href="Logout.php"  ><img src="Icon/logout.png" class="Logout" title="Logout"> </a>
       <a href="Main.php" > &nbsp;&nbsp;&nbsp;<img src="Icon/home.png" class="Logout" title="Home"></a>

       <?php

       $sqlGet = "SELECT * FROM   Send_Cement_Devode WHERE 	View_Status like 'NO                                                                                                                                                                                                                                                             '";
       $sqlEX =  sqlsrv_query ( $connection, $sqlGet );
       $rowGet  = sqlsrv_fetch_array( $sqlEX);
       $View_Status = $rowGet['View_Status'];

       if($View_Status == 'NO                                                                                                                                                                                                                                                             '){
           ?>
           <a href="SendStatusNotification.php" > &nbsp;&nbsp;&nbsp;<img src="Icon/Notify.png" class="Logout" ></a>
           <?php
       }
       ?>


       <h3 class="CompanyName">کۆنکرێتی بەهادین</h3>
       <h3 class="UserName"><?php  echo  $FullName; ?></h3>
   </div>



     <div class="Menu">

         <?php if($Position == 'admin'){ ?>
         <button type="button" class="button" onclick="window.location.href='CreateCustomer.php'" style="background-color: #00A8EC;"> <img src="Icon/Add_Customer.png" ><br>ناساندنی کڕیار </button>
         <button type="button" class="button" onclick="window.location.href='Sale.php'" style="background-color: #6b6964;"> <img src="Icon/order.png" ><br>فرۆشتن</button>
         <button type="button" class="button" onclick="window.location.href='CreateDriver.php'" style="background-color: #00A8EC;"> <img src="Icon/Add_Customer.png" ><br>ناساندنی شۆفێر </button>
     
         <button type="button" class="button" onclick="window.location.href='DashbodrStatus.php'" style="background-color: #ff8406;"> <img src="Icon/dashbord.png" ><br>داشبۆرد</button>
         <button type="button" class="button" onclick="window.location.href='CleverCalender.php'" style="background-color: #6d0562;"> <img src="Icon/rozh zhmnery zirak.png" ><br>ڕۆژ ژمێری زیرەک</button>
         <button type="button" class="button" onclick="window.location.href='TodayStatuseReport.php'" style="background-color: #ff020e;"> <img src="Icon/dawakaryakany-amro2.png" ><br>داشبۆردی داواکارییەکان</button>
         <button type="button" class="button" onclick="window.location.href='CreateItem.php'" style="background-color: #165b5b;"> <img src="Icon/zyad-krdny-kala.png" ><br> زیادکردنی کاڵا </button>
         <button type="button" class="button" onclick="window.location.href='RequestStatus.php'" style="background-color: #ff8406;"> <img src="Icon/rawshy-dawakaryakan.png" ><br>ڕەوشی داواکارییەکان</button>
         <button type="button" class="button" onclick="window.location.href='CangeDailyReport.php'" style="background-color: #06b837;"> <img src="Icon/dawakarya-gorawakan.png" ><br>داواکارییە گۆڕاوەکان</button>
         <button type="button" class="button" onclick="window.location.href='LocalCustomer.php'" style="background-color: #6b6964;"> <img src="Icon/report.png" ><br>کڕیارە ناوخۆییەکان</button>
         <button type="button" class="button" onclick="window.location.href='Delete_Vocher_Report.php'" style="background-color: red;"> <img src="Icon/report.png" ><br>ڕاپۆرتی پسوڵە پوچەڵکراوەکان</button>
         <button type="button" class="button" onclick="window.location.href='SalesDailyReport.php'" style="background-color: #4c2a24;"> <img src="Icon/raporty-froshtny-amro.png" ><br>ڕاپۆرتی فرۆش </button>
         <button type="button" class="button" onclick="window.location.href='CentarlStatuseReportForOneCentraL.php'" style="background-color: #165b5b;"> <img src="Icon/raporty rawshy santralakan.png" ><br>ڕاپۆرتی سەنتراڵ</button>
         <button type="button" class="button" onclick="window.location.href='SalesDailyReportDependonitem'" style="background-color: #165b5b;"> <img src="Icon/raporty-froshtny-amro.png" ><br>ڕاپۆرتی  فرۆش بەپێی جۆر</button>
         <button type="button" class="button" onclick="window.location.href='SaleDailyReportDailyview.php'" style="background-color: #165b5b;"> <img src="Icon/raporty-froshtny-amro.png" ><br>ڕاپۆرتی ڕۆژانەی فرۆش</button>
         <button type="button" class="button" onclick="window.location.href='MiksarReport.php'" style="background-color: #165b5b;"> <img src="Icon/raporty-froshtny-amro.png" ><br>ڕاپۆرتی میکسەرەکان</button>
         <button type="button" class="button" onclick="window.location.href='MiksarReportCount.php'" style="background-color: #165b5b;"> <img src="Icon/raporty-froshtny-amro.png" ><br>ڕاپۆرتی کاروانی میکسەرەکان</button>
         
          <button type="button" class="button" onclick="window.location.href='LonValueReportList.php'" style="background-color: #06b837;"> <img src="Icon/listy-qarzar.png" ><br>لیستی قەرزار</button>
         
         <button type="button" class="button" onclick="window.location.href='DriverReport.php'" style="background-color: #6b6964;"> <img src="Icon/report.png" ><br>لیستی شۆفێرەکان</button>
        <?php } 
         else if ($Position == 'Sale')  {
         ?>
       
        <button type="button" class="button" onclick="window.location.href='CreateCustomer.php'" style="background-color: #00A8EC;"> <img src="Icon/Add_Customer.png" ><br>ناساندنی کڕیار </button>
         
        <button type="button" class="button" onclick="window.location.href='Sale.php'" style="background-color: #6b6964;"> <img src="Icon/order.png" ><br>فرۆشتن</button>
         
        <button type="button" class="button" onclick="window.location.href='CreateItem.php'" style="background-color: #165b5b;"> <img src="Icon/zyad-krdny-kala.png" ><br> زیادکردنی کاڵا </button>
          <button type="button" class="button" onclick="window.location.href='CreateDriver.php'" style="background-color: #00A8EC;"> <img src="Icon/Add_Customer.png" ><br>ناساندنی شۆفێر </button>
         
        <button type="button" class="button" onclick="window.location.href='DashbodrStatus.php'" style="background-color: #ff8406;"> <img src="Icon/dashbord.png" ><br>داشبۆرد</button>
         
        <button type="button" class="button" onclick="window.location.href='CleverCalender.php'" style="background-color: #6d0562;"> <img src="Icon/rozh zhmnery zirak.png" ><br>ڕۆژ ژمێری زیرەک</button>
         
        <button type="button" class="button" onclick="window.location.href='TodayStatuseReport.php'" style="background-color: #ff020e;"> <img src="Icon/dawakaryakany-amro2.png" ><br>داشبۆردی داواکارییەکان</button>
         
        <button type="button" class="button" onclick="window.location.href='Delete_Vocher_Report.php'" style="background-color: red;"> <img src="Icon/report.png" ><br>ڕاپۆرتی پسوڵە سڕدراوەکان</button>
         
        <button type="button" class="button" onclick="window.location.href='CentarlStatuseReportForOneCentraL.php'" style="background-color: #165b5b;"> <img src="Icon/raporty rawshy santralakan.png" ><br>ڕاپۆرتی سەنتراڵ</button>
         
        <button type="button" class="button" onclick="window.location.href='RequestStatus.php'" style="background-color: #ff8406;"> <img src="Icon/rawshy-dawakaryakan.png" ><br>ڕەوشی داواکارییەکان</button>
         
        <button type="button" class="button" onclick="window.location.href='LocalCustomer.php'" style="background-color: #6b6964;"> <img src="Icon/report.png" ><br>کڕیارە ناوخۆییەکان</button>
         
        <button type="button" class="button" onclick="window.location.href='SalesDailyReport.php'" style="background-color: #4c2a24;"> <img src="Icon/raporty-froshtny-amro.png" ><br>ڕاپۆرتی فرۆش</button>
         
        <button type="button" class="button" onclick="window.location.href='SaleDailyReportDailyview.php'" style="background-color: #165b5b;"> <img src="Icon/raporty-froshtny-amro.png" ><br>ڕاپۆرتی ڕۆژانەی فرۆش</button>
          <button type="button" class="button" onclick="window.location.href='DriverReport.php'" style="background-color: #6b6964;"> <img src="Icon/report.png" ><br>لیستی شۆفێرەکان</button>
         
         <?php }
           
         else  {
         ?>
       
        <button type="button" class="button" onclick="window.location.href='Delete_Vocher_Report.php'" style="background-color: red;"> <img src="Icon/report.png" ><br>ڕاپۆرتی پسوڵە سڕدراوەکان</button>
        <button type="button" class="button" onclick="window.location.href='SalesDailyReport.php'" style="background-color: #4c2a24;"> <img src="Icon/raporty-froshtny-amro.png" ><br>ڕاپۆرتی فرۆش </button>
        <button type="button" class="button" onclick="window.location.href='CentarlStatuseReportForOneCentraL.php'" style="background-color: #165b5b;"> <img src="Icon/raporty-froshtny-amro.png" ><br>ڕاپۆرتی سەنتراڵ</button>
        <button type="button" class="button" onclick="window.location.href='SaleDailyReportDailyview.php'" style="background-color: #165b5b;"> <img src="Icon/raporty-froshtny-amro.png" ><br>ڕاپۆرتی ڕۆژانەی فرۆش</button>
        <button type="button" class="button" onclick="window.location.href='MiksarReportCount.php'" style="background-color: #165b5b;"> <img src="Icon/raporty-froshtny-amro.png" ><br>ڕاپۆرتی کاروانی میکسەرەکان</button>
        <button type="button" class="button" onclick="window.location.href='MiksarReport.php'" style="background-color: #165b5b;"> <img src="Icon/raporty-froshtny-amro.png" ><br>ڕاپۆرتی میکسەرەکان</button>
         

         <?php } ?>?>

     </div>

 </body>
	
</html>   


