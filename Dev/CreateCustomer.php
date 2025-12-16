<?php
//Open DB
include 'Connection.php';

// start Session
session_start();
$UserName=$_SESSION["UserName"];
$FullName=$_SESSION["FullName"];
$Date = date("Y/m/d");

// get car id
$sqlGetCode = "SELECT * FROM Customer_Info ORDER BY CUID DESC";
$sqlGetCodeEX =  sqlsrv_query( $connection, $sqlGetCode );
$rowGet  = sqlsrv_fetch_array( $sqlGetCodeEX);
$CUID=$rowGet['CUID'];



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



     <div class="formdiv" style="height: auto; width: 70%; margin-left: 15%; margin-top: 1%;">
         <br>
         <!--  Form -->
         <legend class="titleform">فۆڕمى تۆمارکردنى کڕیار</legend>
         <form   >
             <table dir="rtl" align="center" >
                 <tr>
                     <td>ناوی سیانی</td><td>كۆد</td><td></td>
                 </tr>
                 <tr>
                     <td><input type="text" class="Full_Name" name="Full_Name" style="width: 100%;" required></td>
                     <td><input type="text" class="Code" name="Code" value="<?php echo $CUID+1; ?>" style="width: 100%;" readonly></td>
                     <td></td>
                 </tr>

                 <tr>
                     <td>ژمارەی مۆبایل</td><td></td><td></td>
                 </tr>
                 <tr>
                     <td><input type="text" class="Phone_Number" name="Phone_Number"  id="Phone_Number"  style="width: 100%; background-color: #125e17; color: white;" required></td>


                 </tr>
                 <tr>
                     <td >ناونیشان</td>
                 </tr>
                 <tr>
                     <td colspan="2"><input type="text" class="Address" name="Address"  style="width: 100%; "></td>
                 </tr>

                 <tr>
                     <td >تێبینی</td>
                 </tr>
                 <tr>
                     <td colspan="3"><input type="text" class="Note" name="Note" style="width: 100%;"></td>
                 </tr>


             </table>

             <input type="button" value="تۆمارکردن" class="button"  onclick="InsertInfo();"  >



         </form>

         <br>
     </div>


     </body>
	
</html>


<script type="text/javascript">



    // Main function
    $(function (){


        // Get Customer Name
        $('body').delegate('.Phone_Number', 'change', function() {
            var Phone_Number = $('.Phone_Number').val();

           // هێنانی زانیاری لە سیستەمی خۆمەوە
            $.ajax({
                url: 'GetDublicateMobilNumber.php',
                method: 'get',
                data: {
                    Phone_Number: Phone_Number

                },
                dataType: 'json',
                success: function (data) {

                    if (data.Status == 'NO') {
                        sweetAlert({
                            title: "هەڵەیەك ڕویدا",
                            text: "ژمارەی مۆبایل دووبارەیە دووبارە هەوڵبەرەوە ",
                            type: "warning"
                        });

                        $('.Phone_Number').val('');
                        document.getElementById("Phone_Number").style.backgroundColor = "red";

                    }
                    else{
                        document.getElementById("Phone_Number").style.backgroundColor = "#125E17";
                    }
                }
            });


            // هێنانی زانیاریی لە ئەمینەوە
            $.ajax({
                url: 'GetDublicateMobilNumberFromAminSystem.php',
                method: 'get',
                data: {
                    Phone_Number: Phone_Number

                },
                dataType: 'json',
                success: function (data) {

                    if (data.Status_Amin == 'NO') {
                        sweetAlert({
                            title: "هەڵەیەك ڕویدا",
                            text: "ژمارەی مۆبایل دووبارەیە لە سیستەمی ئەمیندا تۆمار کراوە  دووبارە هەوڵبەرەوە ",
                            type: "warning"
                        });

                        $('.Phone_Number').val('');
                        document.getElementById("Phone_Number").style.backgroundColor = "red";

                    }
                    else{
                        document.getElementById("Phone_Number").style.backgroundColor = "#125E17";
                    }
                }
            });

        });
    });




    function InsertInfo() {

        var Full_Name = $('.Full_Name').val();
        var Phone_Number = $('.Phone_Number').val();
        var Address = $('.Address').val();
        var Note = $('.Note').val();





        $.ajax({
            url: 'InsertCustomerInfo.php',
            method: 'get',
            data: {
                Full_Name: Full_Name,
                Phone_Number: Phone_Number,
                Address: Address,
                Note: Note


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
