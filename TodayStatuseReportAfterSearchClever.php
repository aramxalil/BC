<?php
//Open DB
include 'Connection.php';

// start Session
session_start();
$UserName=$_SESSION["UserName"];
$FullName=$_SESSION["FullName"];

$Date=$_GET['Calender_Date'];
$Request_number=$_GET['Request_number'];

if($Request_number == 1)
{
    $Start_time='00:00:00.0000000';
    $End_Time='01:59:00.0000000';
}
else if($Request_number == 2)
{
    $Start_time='02:00:00.0000000';
    $End_Time='03:59:00.0000000';
}
else if($Request_number == 3 )
{
    $Start_time='04:00:00.0000000';
    $End_Time='05:59:00.0000000';
}
else if($Request_number == 4)
{
    $Start_time='06:00:00.0000000';
    $End_Time='07:59:00.0000000';
}
else if($Request_number == 5)
{
   $Start_time='08:00:00.0000000';
    $End_Time='09:59:00.0000000'; 
}
else if($Request_number == 6)
{
    $Start_time='10:00:00.0000000';
    $End_Time='11:59:00.0000000';
}
else if($Request_number == 7)
{
    $Start_time='12:00:00.0000000';
    $End_Time='13:59:00.0000000';
}
else if($Request_number == 8)
{
    $Start_time='14:00:00.0000000';
    $End_Time='15:59:00.0000000';
}
else if($Request_number == 9)
{
    $Start_time='16:00:00.0000000';
    $End_Time='17:59:00.0000000';
}
else if($Request_number == 10)
{
    $Start_time='18:00:00.0000000';
    $End_Time='19:59:00.0000000';
}
else if($Request_number == 11)
{
    $Start_time='20:00:00.0000000';
    $End_Time='21:59:00.0000000';
}
else if($Request_number == 12)
{
    $Start_time='22:00:00.0000000';
    $End_Time='23:59:00.0000000';
}
?>

<html>
	<head>
        <title>کۆنکرێتی بەهادین </title>

        <link rel="icon" href="Icon/titlicon.png" type="image/png">
        <link   href="Css/General.CSS" rel="stylesheet" type="text/css">
    <link   href="Css/Main.CSS" rel="stylesheet" type="text/css">

        <link   href="Css/sweetalert.css" rel="stylesheet" type="text/css">
        <script src="JS/sweetalert.min.js"></script>

        <script src="Js/jquery-1.10.2.js"></script>
        <script src="Js/jquery-ui-1.10.4.custom.min.js" type="text/livescript"></script>




        <style>
            .orderlist{
                background-color: white;
                border: none;
                color: black;
                width: auto;
                height: auto;
                text-align: center;
                text-decoration: none;
                display: inline-block;
                text-transform: uppercase;

                font-size: 13px;
                -webkit-box-shadow: 0 10px 30px 0 rgba(95,186,233,0.4);
                box-shadow: 0 10px 30px 0 rgba(95,186,233,0.4);
                -webkit-border-radius: 5px 5px 5px 5px;
                border-radius: 5px 5px 5px 5px;
                margin-right: 1%;
                margin-bottom: 1%;


            }


            .button  {
                background-color: #0d3849;
                border: none;
                color: white;
                padding: 3% 5%;
                text-align: center;
                text-decoration: none;
                display: inline-block;
                text-transform: uppercase;

                font-size: 13px;
                -webkit-box-shadow: 0 10px 30px 0 rgba(95,186,233,0.4);
                box-shadow: 0 10px 30px 0 rgba(95,186,233,0.4);
                -webkit-border-radius: 5px 5px 5px 5px;
                border-radius: 5px 5px 5px 5px;
                margin-left: 40%;
                margin-top: 2%;

            }

            .button:hover  {
                background-color: rgba(13, 56, 73, 0.88);
            }

            input[type=text], input[type=number], textarea, input[type=date],select {
                background-color: rgba(147,147,147,0.47);
                border: none;
                color: #0d0d0d;
                padding: 15px 32px;
                text-align: center;
                text-decoration: none;
                display: inline-block;
                font-size: 16px;
                margin: 1%;
                margin-left:15% ;

                width: 70%;
                border: 2px solid #f6f6f6;

                -webkit-border-radius: 5px 5px 5px 5px;
                border-radius: 5px 5px 5px 5px;
            }

            input[type=text]:focus, input[type=number]:focus {
                background-color: #fff;
                border-bottom: 2px solid #5fbae9;
            }

            input[type=text]:placeholder {
                color: #cccccc;
            }
        </style>


    </head>
	
	
	 
	 <body >
     <!--Header Page for All page-->
   <div class="header" >
       <a href="Logout.php"  ><img src="Icon/logout.png" class="Logout" title="Logout"> </a>
       <a href="TodayStatuseReport.php" > &nbsp;&nbsp;&nbsp;<img src="Icon/home.png" class="Logout" title="Home"></a>
       <h3 class="CompanyName">کۆنکرێتی بەهادین</h3>
       <h3 class="UserName"><?php  echo  $FullName; ?></h3>
   </div>


     <div class="Menu" style="margin-top: 4%; margin-left: 3%; overflow-y: auto;">

         <?php



         $sqlGetCode = "SELECT * FROM Voucher  where Delete_Statuse = N'No' and Delever_Date = '$Date' and Delever_Time BETWEEN '$Start_time' and '$End_Time'   ";
         $sqlGetEX =  sqlsrv_query ( $connection, $sqlGetCode );
         while ($rowGetSubscriptioPrice  = sqlsrv_fetch_array( $sqlGetEX))
         {
             $phone_Number =$rowGetSubscriptioPrice['Customer_Phone_Number'];
              $customer_Name_For_Order = $rowGetSubscriptioPrice['customer_Name_For_Order'];
             $Customer_Statuse =$rowGetSubscriptioPrice['Customer_Statuse'];
             $Delever_Time =$rowGetSubscriptioPrice['Delever_Time'] ->format('g:iA');
             $Address =$rowGetSubscriptioPrice['Address'];
             $Final_Total =$rowGetSubscriptioPrice['Final_Total'];
             $VID =$rowGetSubscriptioPrice['VID'];
             $Voucher_Statuse =$rowGetSubscriptioPrice['Voucher_Statuse'];
             $Allow_Pump =$rowGetSubscriptioPrice['Allow_Pump'];
             $Pump_Name =$rowGetSubscriptioPrice['Pump_Name'];
             $Pump_Driver_Name =$rowGetSubscriptioPrice['Pump_Driver_Name'];
             $Recivar_Name =$rowGetSubscriptioPrice['Recivar_Name'];
             $Recivar_Number =$rowGetSubscriptioPrice['Recivar_Number'];
             $Note =$rowGetSubscriptioPrice['Note'];
//
             $sqlGet = "SELECT * FROM Voucher_Item WHERE Voucher_ID = '$VID' ";
             $sqlEX =  sqlsrv_query ( $connection, $sqlGet );
             $rowGet  = sqlsrv_fetch_array( $sqlEX);
             $Sment_Type =$rowGet['Sment_Type'];
             $Amount =$rowGet['Amount'];

             $sqlGet = "SELECT * FROM Item WHERE ID = '$Sment_Type' ";
             $sqlEX =  sqlsrv_query ( $connection, $sqlGet );
             $rowGet  = sqlsrv_fetch_array( $sqlEX);
             $ItemName =$rowGet['ItemName'];
//
//             $sqlGet = "SELECT * FROM Amin_Customer_Info WHERE Phone_Number like '$phone_Number' order by Lon DESC ";
//             $sqlEX =  sqlsrv_query ( $connection, $sqlGet );
//             $rowGet  = sqlsrv_fetch_array( $sqlEX);
//             $Customer_Name =$rowGet['Customer_Name'];
//             if($Customer_Name==null)
//             {
//                 $sqlGet = "SELECT * FROM Customer_Info WHERE Phone_Number like '$phone_Number' ";
//                 $sqlEX =  sqlsrv_query ( $connection, $sqlGet );
//                 $rowGet  = sqlsrv_fetch_array( $sqlEX);
//                 $Customer_Name =$rowGet['Ful_Name'];
//             }



             if($Voucher_Statuse=='Request                                           ') {
    ?>
                 <div class="orderlist" >
                     <table dir="rtl" style="margin-left: 0%;">
         <tr>
                <td>کڕیار:</td>
                <td><?php echo $customer_Name_For_Order; ?></td>
            </tr>
            <tr>
                <td>ژ.م:</td>
                <td><?php echo $phone_Number; ?></td>
            </tr>
                         <tr>
                <td>وەرگر:</td>
                <td><?php echo $Recivar_Name; ?></td>
            </tr>
             <tr>
                <td>ژ.وەرگر:</td>
                <td><?php echo $Recivar_Number; ?></td>
            </tr>
            <tr>
                <td>جۆر:</td>
                <td ><?php echo $ItemName; ?></td>
            </tr>
            <tr>
                <td>کات:</td>
                <td><?php echo $Delever_Time; ?></td>
            </tr>
            <tr>
                <td>ناونیشان:</td>
                <td><?php echo $Address; ?></td>
            </tr>
            <tr>
                <td>بڕی مەتر:</td>
                <td><?php echo " م" . $Amount; ?></td>
            </tr>
            <tr>
                <td>پەمپ:</td>
                <td><?php echo $Allow_Pump; ?></td>
            </tr>
            <tr>
                <td>تێبینى:</td>
                <td><?php echo $Note; ?></td>
            </tr>            
            <?php
            if($Allow_Pump =='هەیە'){
                ?>
                <tr>
                    <td>ژ.پەمپ:</td>
                    <td><?php echo $Pump_Name; ?></td>
                </tr>
                <tr>
                    <td>شۆفێری پەمپ:</td>
                    <td><?php echo  $Pump_Driver_Name; ?></td>
                </tr>


                             <?php
                         }
                         ?>

                     </table>

                     <hr>
                     <table dir="rtl" style="width: 100%;">
                         <tr>
                             <td><input type="button" value="  ناردن  " class="button"
                                        onclick="window.location.href='SendToCentral.php?Voucher_Number='+<?php echo $VID; ?>"
                                        style="width: 100%; height: 50px; background-color: green;  "></td>
                             <td><input type="button" value="سڕینەوە" class="button"
                                        onclick="window.location.href='DeleteOrder.php?Voucher_Number='+<?php echo $VID; ?>"
                                        style="width: 100%; height: 50px; background-color: red;  "></td>
                             <td><input type="button" value="گۆڕانکاری" class="button" onclick="window.location.href='ChangeCementAmount.php?Voucher_Number='+<?php echo $VID; ?>" style="width: 100%; height: 50px; "></td>
                         </tr>
                     </table>
                 </div>

    <?php

}
elseif ($Voucher_Statuse=='Loading                                           ')
{
    ?>

    <div class="orderlist" style="background-color: yellow;" >
        <table dir="rtl" style="margin-left: 0%;">
        <tr>
                <td>کڕیار:</td>
                <td><?php echo $customer_Name_For_Order; ?></td>
            </tr>
            <tr>
                <td>ژ.م:</td>
                <td><?php echo $phone_Number; ?></td>
            </tr>
            <tr>
                <td>وەرگر:</td>
                <td><?php echo $Recivar_Name; ?></td>
            </tr>
             <tr>
                <td>ژ.وەرگر:</td>
                <td><?php echo $Recivar_Number; ?></td>
            </tr>
            <tr>
                <td>جۆر:</td>
                <td ><?php echo $ItemName; ?></td>
            </tr>
            <tr>
                <td>کات:</td>
                <td><?php echo $Delever_Time; ?></td>
            </tr>
            <tr>
                <td>ناونیشان:</td>
                <td><?php echo $Address; ?></td>
            </tr>
            <tr>
                <td>بڕی مەتر:</td>
                <td><?php echo " م" . $Amount; ?></td>
            </tr>
            <tr>
                <td>پەمپ:</td>
                <td><?php echo $Allow_Pump; ?></td>
            </tr>
            <tr>
                <td>تێبینى:</td>
                <td><?php echo $Note; ?></td>
            </tr>  
            <?php
            if($Allow_Pump =='هەیە'){
                ?>
                <tr>
                    <td>ژ.پەمپ:</td>
                    <td><?php echo $Pump_Name; ?></td>
                </tr>
                <tr>
                    <td>شۆفێری پەمپ:</td>
                    <td><?php echo  $Pump_Driver_Name; ?></td>
                </tr>

                <?php
            }
            ?>
        </table>

        <hr>
        <table dir="rtl" style="width: 100%;">
     <table dir="rtl" style="width: 100%;">
            <tr>

                <td><input type="button" value="گۆڕانکاری" class="button" onclick="window.location.href='ChangeCementAmount.php?Voucher_Number='+<?php echo $VID; ?>" style="width: 100%; height: 50px; "></td>
                <?php 
    
                 $sqlGettt = "SELECT sum(Cement_Amount) as Cment_Amount_For_Check FROM Send_Cement_Devode WHERE Voucher_ID = '$VID' ";
                 $sqltEX =  sqlsrv_query ( $connection, $sqlGettt );
                 $rowGettt  = sqlsrv_fetch_array( $sqltEX);
                 $Cment_Amount_For_Check =$rowGettt['Cment_Amount_For_Check'];
    
    
    
    
    if( $Cment_Amount_For_Check == 0) { ?>
                <td><input type="button" value="سڕینەوە" class="button"
                           onclick="window.location.href='DeleteOrder.php?Voucher_Number='+<?php echo $VID; ?>"
                           style="width: 100%; height: 50px; background-color: red;  "></td>
                
                <?php } ?>
            </tr>
        </table>
    </div>

    <?php
}
else{
    ?>

    <div class="orderlist" style="background-color: green; " >
        <table dir="rtl" style="margin-left: 0%;">
            <tr>
                <td style="color: white;">کڕیار:</td>
                <td style="color: white;"> <?php echo $customer_Name_For_Order; ?></td>
            </tr>
            <tr>
                <td style="color: white;">ژ.م:</td>
                <td style="color: white;"><?php echo $phone_Number; ?></td>
            </tr>
            <tr>
                <td style="color: white;">وەرگر:</td>
                <td style="color: white;"><?php echo $Recivar_Name; ?></td>
            </tr>
             <tr>
                <td style="color: white;">ژ.وەرگر:</td>
                <td style="color: white;"><?php echo $Recivar_Number; ?></td>
            </tr>
            <tr>
                <td style="color: white;">جۆر:</td>
                <td style="color: white;"><?php echo $ItemName; ?></td>
            </tr>
            <tr>
                <td style="color: white;">کات:</td>
                <td style="color: white;"><?php echo $Delever_Time; ?></td>
            </tr>
            <tr>
                <td style="color: white;">ناونیشان:</td>
                <td style="color: white;"><?php echo $Address; ?></td>
            </tr>
            <tr>
                <td style="color: white;">بڕی مەتر:</td>
                <td style="color: white;"><?php echo " م" . $Amount; ?></td>
            </tr>
            <tr>
                <td style="color: white;">پەمپ:</td>
                <td style="color: white;"><?php echo $Allow_Pump; ?></td>
            </tr>
            <tr>
                <td style="color: white;">تێبینى:</td>
                <td style="color: white;"><?php echo $Note; ?></td>
            </tr>  
            <?php
            if($Allow_Pump =='هەیە                                              '){
                ?>
                <tr>
                    <td style="color: white;">ژ.پەمپ:</td>
                    <td style="color: white;"><?php echo $Pump_Name; ?></td>
                </tr>
                <tr>
                    <td style="color: white;">شۆفێری پەمپ:</td>
                    <td style="color: white;"><?php echo  $Pump_Driver_Name; ?></td>
                </tr>

                <?php
            }
            ?>
        </table>

        <hr>
        <table dir="rtl" style="width: 100%;">
            <tr>

                <td><input type="button" value="گۆڕانکاری" class="button" onclick="window.location.href='ChangeCementAmount.php?Voucher_Number='+<?php echo $VID; ?>" style="width: 100%; height: 50px; "></td>
            </tr>
        </table>

    </div>
    <?php

}



         }


         ?>




     </div>

 </body>
	
</html>

