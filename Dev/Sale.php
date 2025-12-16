<?php
//Open DB
include 'Connection.php';

// start Session
session_start();
$UserName=$_SESSION["UserName"];
$FullName=$_SESSION["FullName"];
$Date = date("Y/m/d");

// get car id
$sqlGetCode = "SELECT * FROM Voucher ORDER BY VID DESC";
$sqlGetCodeEX =  sqlsrv_query( $connection, $sqlGetCode );
$rowGet  = sqlsrv_fetch_array( $sqlGetCodeEX);
$VID=$rowGet['VID'];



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



     <div class="formdiv" style="height: auto; width: 90%; margin-left: 5%; margin-top: 1%;">
         <br>
         <!--  Form -->
         <legend class="titleform">فۆڕمی فرۆشتن</legend>
         <form  action="InsertSalesItem.php" method="get"  >
             <table dir="rtl" align="center" >
                 <tr>
                     <td>ژمارەی پسوڵە</td><td>ڕەوشی مشتەری</td><td>کۆدی مشتەری</td>
                 </tr>
                 <tr>
                     <td><input type="number" class="Voucher_Number" name="Voucher_Number" value="<?php echo $VID+1; ?>" style="width: 100%;" readonly></td>

                     <td><input type="text" class="Customer_Status" name="Customer_Status" id="Customer_Status" style="width: 100%;background-color: #125e17; color: white;" readonly></td>

                     <td><input type="text" class="Customer_Amin_Code" name="Customer_Amin_Code" id="Customer_Amin_Code" style="width: 100%;background-color: #125e17; color: white;" readonly></td>

                 </tr>
                 <tr>
                     <td>جۆری کڕیار</td><td>ژمارەی مۆبایل</td>
                 </tr>
                 <tr>
                     <td ><SELECT class="Customer_Type" name="Customer_Type"   style="width: 100%; height: 40px;  padding: 0px;"  >
                             <option value="کۆمپانیا">کۆمپانیا</option>
                             <option value="ماڵ">ماڵ</option>


                         </SELECT></td>
                         <td ><input type="text" class="Phone_Number" name="Phone_Number" id="Phone_Number" style="width: 100%;  background-color: #125e17; color: white;" required></td>
                    
                 <tr>
                     <td>ناو</td><td>ناوی دووەم</td><td>ناوی سێیەم</td><td>ڕێگەپێدان بە قەرزار</td>
                 </tr>
                 <tr>
                    <td ><input type="text" class="Full_name" name="Full_name" style="width: 100%;" required></td>
                    <td ><input type="text" class="Second_name" name="Second_name" style="width: 100%;" ></td>
                    <td ><input type="text" class="Therd_name" name="Therd_name" id="Therd_name" style="width: 100%;"  ></td>

                     <td ><SELECT class="Allow_Status" name="Allow_Status"   style="width: 100%; height: 40px;  padding: 0px;"  >
                             <option value="Allow">ڕێگە پێدراو</option>
                             <option value="Not_Allow">ڕێگە پێنەدراو</option>


                         </SELECT></td>


                 </tr>
                 <tr>
                     <td colspan="2">ناونیشان</td>    <td  >تێبینی سەر پسوڵە</td>
                 </tr>
                 <tr>
                     <td colspan="2"><input type="text" class="Address" name="Address"  style="width: 100%; "></td>
                     <td colspan="2"><input type="text" class="Note" name="Note" style="width: 100%;"></td>
                 </tr>

                 <tr>
                     <td>بەرواری گەیشتن </td><td>کاتژمێری گەیشتن </td><td>ناوی وەرگر </td><td>ژمارەی مۆبایلی وەرگر </td>
                 </tr>
                 <tr>
                     <td ><input type="date" class="Delever_Date" name="Delever_Date" value="<?php echo date('Y-m-d'); ?>"  style="width: 100%; "></td>
                     <td ><input type="time" class="Delever_Time" name="Delever_Time" style="width: 100%; height: 45px;"></td>
                     
                      <td ><input type="text" class="Reciver_Name" name="Reciver_Name"  style="width: 100%; "></td>
                     <td colspan="2"><input type="text" class="Reciver_Number" name="Reciver_Number" style="width: 100%;"></td>
                 </tr>

                 <tr>
                     <td>ڕەوشی پەمپ</td> <td>ژمارەی پەمپ</td><td> ناوی شۆفێری پەمپ</td><td> نرخی پەمپ</td>
                 </tr>

                 <tr>
                     <td ><SELECT class="Allow_Pump" name="Allow_Pump"   style="width: 100%; height: 40px;  padding: 0px;"  >
                             <option value="نییە">نییە</option>
                             <option value="هەیە">هەیە</option>


                         </SELECT></td>
                     <td ><input type="text" class="Pump_Name" name="Pump_Name" id="Pump_Name" value="0" style="width: 100%; " readonly></td>
                     <td ><input type="text" class="Driver_Name" name="Driver_Name" id="Driver_Name"  value="0" style="width: 100%; " readonly></td>
                     <td ><input type="number" class="Pump_Price" name="Pump_Price" id="Pump_Price"  value="0"  style="width: 100%;" readonly></td>

                 </tr>

                 <tr>
                    <td>بڕی دەرمان</td><td> نرخی دەرمان</td><td>$ نرخی گەیاندن</td><td>کۆنکرێتی گەڕاوە</td>
                 </tr>
                 <tr>

                     <td ><input type="number" class="Extra_Amount" name="Extra_Amount" value="0"   style="width: 100%; " required></td>
                     <td ><input type="number" class="Extra_Price" name="Extra_Price" value="0"  style="width: 100%;" required></td>
                     <td ><input type="number" class="Delivary_Price" name="Delivary_Price" value="0"  style="width: 100%;" required></td>
                     <td ><SELECT class="Return_Cment" name="Return_Cment"   style="width: 100%; height: 40px;  padding: 0px;"  >
                            <option value="وەرناگیرێتەوە">وەرناگیرێتەوە</option>
                            <option value="وەردەگیرێتەوە">وەردەگیرێتەوە</option>
                             

                         </SELECT></td>

                 </tr>
                 <tr>
                     <td>ڕەوشی موکەعەب</td><td> جۆری کۆنکرێت (بەکاردێت بۆ)</td><td>تێبینی ژمێریاری</td>    
                 </tr>
                 <tr>
                     <td ><SELECT class="Allow_Mkaab" name="Allow_Mkaab"   style="width: 100%; height: 40px;  padding: 0px;"  >
                             <option value="نییە">نییە</option>
                             <option value="هەیە">هەیە</option>
        </td>
        <td ><SELECT class="SmentFor" name="SmentFor"   style="width: 100%; height: 40px;  padding: 0px;"  >
                             <option value="هیچ"> </option>
                             <option value="اساس">اساس</option>
                             <option value="پایە">پایە</option>
                             <option value="سەقف">سەقف</option>
                             <option value="قادرمە">قادرمە</option>
                             <option value="دیوار">دیوار</option>
                             <option value="مەرەد">مەرەد</option>
                             <option value="دیوار + پایە">دیوار + پایە</option>
                             <option value="سەقف + قادرمە">سەقف + قادرمە</option>
                             <option value="لین کۆنکرێت">لین کۆنکرێت</option>
                             <option value="ڕەبات">ڕەبات</option>
                             <option value="ژێرکاشی">ژێرکاشی</option>
                             <option value="سەردەرگاو پەنجەرە">سەردەرگاو پەنجەرە</option>
                             <option value="ناوژوور">ناوژوور</option>
                             <option value="ستامپ">ستامپ</option>
                             <option value="ڕەمپا">ڕەمپا</option>
                             <option value="پایل">پایل</option>
                             <option value="شەربەتاو">شەربەتاو</option>
        </td>
        <td colspan="2"><input type="text" class="LocalNote" name="LocalNote" style="width: 100%;"></td>
        </tr>
        <tr>
            <td>تێبینی سەنتراڵ</td> 
                 </tr>
                 <tr>
            <td colspan="2"><textarea  class="CentralNote" name="CentralNote" style="width: 100%;"></textarea></td>
        </tr>         

                 <tr>
                    <td>کۆی گشتی پسوڵە</td>
                 </tr>
                 <tr>
                    <td ><input type="number" class="Final_Total" name="Final_Total"   style="width: 100%; background-color: goldenrod; color: #125e17;" readonly></td>

                 </tr>

             </table>

             <table border="1" style="border-collapse: collapse" class="InfoTable" dir="rtl">
                 <thead>
                 <tr>
                     <th >ژ</th>
                     <th width="300">جۆر</th>
                     <th>بڕ بە مەتر</th>
                     <th>نرخی ستاندارد</th>
                     <th>نرخی فرۆش</th>
                     <th>کۆ</th>
                 </tr>
                 </thead>

                 <tbody id="Detail" class="Detail">
                 <tr>
                     <th><b class="no">1</b></th>
                     <td>

                         <select name="Item[]" class="Item" style="width: 100%; height: 40px; margin: 0; padding: 0;">
                             <option value='0'>-----هەڵبژاردن-----</option>
                             <?php
                             //Open DB



                             // Get Information form DB
                             $sql = "SELECT * FROM Item where Status !='D         ' ORDER BY Sortitem ASC ";

                             $stmt = sqlsrv_query( $connection, $sql );

                             while( $row = sqlsrv_fetch_array( $stmt) ) {

                                 $val=$row['ItemName'];
                                 $ID=$row['ID'];



                                 echo "<option value='$ID'>$val</option>";
                             }
                             ?>

                         </select>

                     </td>
                     <td>


                         <input type="text" name="Qty[]" class="Qty" style="width: 98%; " ></td>
                     <td><input type="text" name="price[]" class="price"  style="width: 98%;" readonly></td>
                     <td><input type="text" name="SalePrice[]" class="SalePrice"  style="width: 98%;"></td>
                     <td><input type="text" name="amt[]" class="amt" readonly style="width: 98%;" ></td>
                 </tr>

                 </tbody>

             </table>

             <input type="submit" value="تۆمارکردن" class="button"    >



         </form>

         <br>
     </div>


     </body>
	
</html>


<script type="text/javascript">



    // Main function
    $(function (){


        // Get Customer Name
        $('body').delegate('.Customer_Type', 'change', function() {
            var Customer_Type = $('.Customer_Type').val();

          if(Customer_Type =='ماڵ'){
              
              document.getElementById("Therd_name").readOnly = false;
           
           }
           else {
              
              document.getElementById("Therd_name").readOnly = true;
        
          }

        });

         // Get Customer Name
         $('body').delegate('.Allow_Pump', 'change', function() {
            var Allow_Pump = $('.Allow_Pump').val();

          if(Allow_Pump =='هەیە'){
              
              document.getElementById("Pump_Name").readOnly = false;
              document.getElementById("Driver_Name").readOnly = false;
              document.getElementById("Pump_Price").readOnly = false;
           }
           else {
              
              document.getElementById("Pump_Name").readOnly = true;
              document.getElementById("Driver_Name").readOnly = true;
              document.getElementById("Pump_Price").readOnly = true;
          }

        });

        // Get Customer Name
        $('body').delegate('.Phone_Number', 'change', function() {
            var Phone_Number = $('.Phone_Number').val();

         // Get Customer Info
            $.ajax({
                url: 'GetCustomerInfoForLon.php',
                method: 'get',
                data: {
                    Phone_Number: Phone_Number

                },
                dataType: 'json',
                success: function (data) {

                    if (data.Status_Not == 'NO') {
                        sweetAlert({
                            title: "ئەم مشتەرییە نوێیە",
                            text: "ئەم مشتەرییە بەم زانیاریانەی ئێستایەوە تۆمار دەکرێت",
                            type: "success"
                        });
                    }

                    if (data.Status == 'NO') {
                        sweetAlert({
                            title: "هەڵەیەك ڕویدا",
                            text: "ئەم مشتەرییە قەرزارە تکایە سەردانی بەشی ژمێریاری بکەن ",
                            type: "warning"
                        });


                        document.getElementById("Phone_Number").style.backgroundColor = "red";
                        document.getElementById("Customer_Status").style.backgroundColor = "red";

                        $('.Customer_Status').val(data.Lon_Status);
                        $('.Full_name').val(data.Customer_Name);
                        $('.Allow_Status').val(data.Allow_Status);
                        $('.Customer_Amin_Code').val(data.Accountant);



                    }
                    else{
                        document.getElementById("Phone_Number").style.backgroundColor = "#125E17";
                        document.getElementById("Customer_Status").style.backgroundColor = "#125E17";

                        $('.Customer_Status').val(data.Lon_Status);
                        $('.Full_name').val(data.Customer_Name);
                        $('.Allow_Status').val(data.Allow_Status);
                        $('.Customer_Amin_Code').val(data.Accountant);
                    }
                }
            });
        });


        // Add Row

        // Add new Row and Get price  delegate
        $('#Detail').delegate('.Item,.price', 'change', function() {
            var Item = $('.Item:last').val();

            //  Get Last Row
            var tr=$(this).parent().parent();
            // Get last Item Value
            var Item2= tr.find('.Item').val();

            // Call Php Page for get price using ajax
            $.ajax({
                url:'Getprice.php',
                method:'get',
                data:{
                    ItemName:Item2
                },
                dataType: 'json',
                success:function(data)
                {

                    tr.find('.price').val(data.val);
                    tr.find('.SalePrice').val(data.val);
                }
            });

            // End Ajax
            
            var Phone_Number = $('.Phone_Number').val();
            
             // Call Php Page for get order Dublicate in same day using ajax
//            $.ajax({
//                url:'GetDublicateorder',
//                method:'get',
//                data:{
//                    ItemName:Item2,
//                    Phone_Number:Phone_Number
//                    
//                },
//                dataType: 'json',
//                success:function(data)
//                {
//                    if(data.dublicatealerm == 'ok')
//                               {
//                              sweetAlert({
//                            title: "هەڵەیەك ڕویدا",
//                            text: "هاوشێوەی ئەم داواکارییە هەیە بۆ ئەمڕۆ دڵنیایت لە تۆمارکردنی؟! ",
//                            type: "warning"
//                        });
//                                }
//                }
//            });
//            
//            
            // End Ajax

            // Condetion For create new Row
            if(Item !=0)
            {
              //  Addnewrow();
            }


            // Condition For Delete Not need Feld
            if($(this).val() ==0 && $('.Item').length > 1 && Item ==0)
            {
                $('.Item:last').parent().parent().remove();

                // Call Totall function
                Totall();

            }


        });


        // Get Amount for Each Row
        $('#Detail').delegate('.Qty,.price,.SalePrice', 'keyup', function() {
            var tr=$(this).parent().parent();
            var Qty= tr.find('.Qty').val()-0;
            var price= tr.find('.SalePrice').val()-0;
            var amt= Qty * price;
            tr.find('.amt').val(amt);

            // Call Totall function
            Totall();


        });




 $('body').delegate('.Pump_Price,.Extra_Price,.Delivary_Price', 'keyup', function() {
          

            // Call Totall function
            Totall();


        });




    });


    // Totall Function

    function Totall()
    {

        var totall=0;
        $('.amt').each(function(i,e1)

        {
            var amt=$(this).val()-0;
            totall +=amt;

        });

        var Pump_Price= $('.Pump_Price').val();
        var Extra_Price= $('.Extra_Price').val();
        var Delivary_Price= $('.Delivary_Price').val();

        var result= parseInt(totall,10) + parseInt(Pump_Price,10) + parseInt(Extra_Price,10)+ parseInt(Delivary_Price,10);
        $('.Final_Total').val( result);
    }


    // Add new Row
    function Addnewrow()
    {

        // Add new Row
        var n  = ($('#Detail tr').length-0)+1;
        var row =	 '<tr>'+
            '<th><b class="no">'+n+'</b></th>'+

            // Dynamic List box
            '<td><select name="Item[]" class="Item" style="width: 100%; height: 40px; margin: 0; padding: 0;">'+
            '<option value="0">-----هەڵبژاردن-----</option>'+

            <?php

            // Get Information form DB
            $sql = "SELECT * FROM Item";

            $stmt = sqlsrv_query( $connection, $sql );

            while( $row = sqlsrv_fetch_array( $stmt) ) {

            $val=$row['ItemName'];
            $ID=$row['ID'];





            ?>

            '<option value="<?php echo $ID; ?>"><?php echo $val; ?></option>'+
            <?php
            }
            ?>
            '</select></td>'+

            // End Daynamic lixt box

            '<td><input type="text" name="Qty[]" class="Qty" style="width: 98%; "></td>'+
            '<td><input type="text" name="price[]" class="price" style="width: 98%; " readonly ></td>'+
            '<td><input type="text" name="SalePrice[]" class="SalePrice" style="width: 98%; " ></td>'+
            '<td ><input type="text" name="amt[]" class="amt" style="width: 98%; " readonly ></td>'+
            '</tr>';

        $('#Detail').append(row);


        // End Add New Row
    }




</script>
