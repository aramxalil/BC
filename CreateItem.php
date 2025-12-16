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
        <title>کۆنکرێتی بەهادین </title>

        <link rel="icon" href="Icon/titlicon.png" type="image/png">
        <link   href="Css/General.CSS" rel="stylesheet" type="text/css">
        <link   href="Css/City.CSS" rel="stylesheet" type="text/css">

        <link   href="Css/sweetalert.css" rel="stylesheet" type="text/css">
        <script src="JS/sweetalert.min.js"></script>

        <script src="Js/jquery-1.10.2.js"></script>
        <script src="Js/jquery-ui-1.10.4.custom.min.js" type="text/livescript"></script>

        <style>
            input[type=text], input[type=number], textarea, input[type=date] {
                padding: 9px 32px;
            }
        </style>

	</head>
	
	
	 
	 <body >
     <!--Header Page for All page-->
   <div class="header" >
       <a href="Logout.php"  ><img src="Icon/logout.png" class="Logout" title="Logout"> </a>
       <a href="Main.php" > &nbsp;&nbsp;&nbsp;<img src="Icon/home.png" class="Logout" title="Home"></a>
       <h3 class="CompanyName">کۆنکرێتی بەهادین</h3>
       <h3 class="UserName"><?php  echo  $FullName; ?></h3>
   </div>



     <div class="formdiv" style="height: auto; width: 70%; margin-left: 15%; margin-top: 4%;">
         <br>
         <!--  Form -->
         <legend class="titleform">فۆڕمی تۆمارکردنی کاڵای  نوێ</legend>
         <form   >
             <table dir="rtl" align="center" >
                 <tr>
                     <td>ناوی کاڵا</td><td>نرخی کاڵا</td><td></td>
                 </tr>
                 <tr>
                     <td><input type="text" class="Item_Name" name="Item_Name" style="width: 100%;" required></td>
                     <td><input type="text" class="Item_Price" name="Item_Price"  style="width: 100%;" required></td>
                     <td></td>
                 </tr>




             </table>

             <input type="button" value="تۆمارکردن" class="button"  onclick="InsertInfo();"  >



         </form>

         <br><br>

         <table class="InfoTable"  dir="rtl" align="center">
             <tr>
             <th>ژمارە</th>
             <th >ناوی کاڵا </th>
             <th> نرخ</th>
             <th> ڕەوش</th>
             
             </tr>

             <?php


$sqlGetCodeee = "SELECT * FROM Item ";
$sqlGetEXee = sqlsrv_query($connection, $sqlGetCodeee);
$counter = 0;

while ($rowGetSubscriptioPriceee = sqlsrv_fetch_array($sqlGetEXee)) {

                $ItemName = $rowGetSubscriptioPriceee['ItemName'];
                $SalePrice = $rowGetSubscriptioPriceee['SalePrice'];
                $Status = $rowGetSubscriptioPriceee['Status'];

                $counter++;
       
                
           
      
       if ($counter % 2 == 0) {

        echo "<tr><td > " . $counter . " </td><td  >" . $ItemName  . "  </td><td>" . $SalePrice . "</td><td>" . $Status . "</td></tr>";
 
     } else {
 
         echo "<tr ><td style='background-color: #dddbdc;' > " . $counter . " </td><td style='background-color: #dddbdc;' > " . $ItemName . " </td><td style='background-color: #dddbdc;' > " . $SalePrice . " </td><td style='background-color: #dddbdc;' > " . $Status . " </td></tr>";
 
     }     
}
                ?>

</table>
<br><br>
     </div>


     </body>
	
</html>


<script type="text/javascript">

    function InsertInfo() {

        var Item_Name = $('.Item_Name').val();
        var Item_Price = $('.Item_Price').val();

        $.ajax({
            url: 'InsertItem.php',
            method: 'get',
            data: {
                Item_Name: Item_Name,
                Item_Price: Item_Price


            },
            dataType: 'json',
            success: function (data) {


                if (data.Status == 'ok') {
                    sweetAlert({
                        title: "سەرکەوتو بوو",
                        text: "تۆمارکردنەکە سەرکەوتو بوو ",
                        type: "success"
                    });

                    location.reload();



                }
            }
        });

    }




</script>
