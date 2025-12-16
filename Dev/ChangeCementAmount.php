<?php
//Open DB
include 'Connection.php';

// start Session
session_start();
$UserName=$_SESSION["UserName"];
$FullName=$_SESSION["FullName"];
$Date = date("Y/m/d");
$Voucher_Number=$_GET['Voucher_Number'];

$sqlGetCode = "SELECT * FROM Voucher WHERE VID='$Voucher_Number'  ";
$sqlGetEX =  sqlsrv_query ( $connection, $sqlGetCode );
$rowGetSubscriptioPrice  = sqlsrv_fetch_array( $sqlGetEX);

$VID = $rowGetSubscriptioPrice['VID'];
$Customer_Statuse = $rowGetSubscriptioPrice['Customer_Statuse'];
$phone_Number = $rowGetSubscriptioPrice['Customer_Phone_Number'];
$Address = $rowGetSubscriptioPrice['Address'];
$Note = $rowGetSubscriptioPrice['Note'];
$Delever_Date = $rowGetSubscriptioPrice['Delever_Date']  ->format('d/m/Y');
$Delever_Time =$rowGetSubscriptioPrice['Delever_Time'] ->format('H:i:s');
$Allow_Pump =$rowGetSubscriptioPrice['Allow_Pump'];
$Pump_Name =$rowGetSubscriptioPrice['Pump_Name'];
$Pump_Driver_Name =$rowGetSubscriptioPrice['Pump_Driver_Name'];
$Pump_Price =$rowGetSubscriptioPrice['Pump_Price'];
$Darman_Amount =$rowGetSubscriptioPrice['Darman_Amount'];
$Darman_Price =$rowGetSubscriptioPrice['Darman_Price'];

 $Recivar_Name =$rowGetSubscriptioPrice['Recivar_Name'];
$Recivar_Number =$rowGetSubscriptioPrice['Recivar_Number'];
$Delivary_Price =$rowGetSubscriptioPrice['Delivary_Price'];
$Return_Cment =$rowGetSubscriptioPrice['Return_Cment'];
$Allow_Mkaab =$rowGetSubscriptioPrice['Allow_Mkaab'];
$SmentFor =$rowGetSubscriptioPrice['SmentFor'];
$CentralNote = $rowGetSubscriptioPrice['CentralNote'];



$sqlGetCodew = "SELECT * FROM Voucher_Item WHERE Voucher_ID = '$VID'  ";
$sqlGetEXw =  sqlsrv_query ( $connection, $sqlGetCodew );
$rowGetSubscriptioPricew  = sqlsrv_fetch_array( $sqlGetEXw);
$Amount = $rowGetSubscriptioPricew['Amount'];
$Sment_Type = $rowGetSubscriptioPricew['Sment_Type'];
$Sale_Price = $rowGetSubscriptioPricew['Sale_Price'];

$Final_Total = ($Sale_Price * $Amount) + $Pump_Price;

// Get Information form DB
$sql = "SELECT * FROM Item where ID='$Sment_Type'";
$stmt = sqlsrv_query( $connection, $sql );
$row = sqlsrv_fetch_array( $stmt);
$ItemName = $row['ItemName'];
$Item_ID = $row['ID'];


$sqlGet = "SELECT * FROM Amin_Customer_Info WHERE Phone_Number like '$phone_Number' ";
$sqlEX =  sqlsrv_query ( $connection, $sqlGet );
$rowGet  = sqlsrv_fetch_array( $sqlEX);
$Customer_Name =$rowGet['Customer_Name'];
$Accountant =$rowGet['Accountant'];
if($Customer_Name==null)
{
    $sqlGet = "SELECT * FROM Customer_Info WHERE Phone_Number like '$phone_Number' ";
    $sqlEX =  sqlsrv_query ( $connection, $sqlGet );
    $rowGet  = sqlsrv_fetch_array( $sqlEX);
    $Customer_Name =$rowGet['Ful_Name'];
}


$sqlGetCode1 = "SELECT * FROM Send_Cement_Devode WHERE Voucher_ID='$VID' ";
$sqlGet1EX =  sqlsrv_query ( $connection, $sqlGetCode1 );
$Send_TotaL_Cment=0;
while ($rowGet1  = sqlsrv_fetch_array( $sqlGet1EX)) {

    $Cement_Amount = $rowGet1['Cement_Amount'];
    $Send_TotaL_Cment=$Send_TotaL_Cment+$Cement_Amount;
}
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
        <script>
        $(function(){
    var dtToday = new Date();

    var month = dtToday.getMonth() + 1;
    var day = dtToday.getDate();
    var year = dtToday.getFullYear();
    if(month < 10)
        month = '0' + month.toString();
    if(day < 10)
        day = '0' + day.toString();

    var minDate= year + '-' + month + '-' + day;

    $('#txtDate').attr('min', minDate);
});
        </script>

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
         <legend class="titleform">فۆڕمی گۆڕانکاری کۆنکرێت </legend>
         <form   >
             <table dir="rtl" align="center" >



                 <tr>
                     <td>ژمارەی پسوڵە</td><td>ڕەوشی کڕیار</td><td>کۆدی کڕیار</td>
                 </tr>
                 <tr>
                     <td><input type="number" class="Voucher_Number" name="Voucher_Number" value="<?php echo $VID; ?>" style="width: 100%;" readonly></td>

                     <td><input type="text" class="Customer_Status" name="Customer_Status" value="<?php echo $Customer_Statuse; ?>"  id="Customer_Status" style="width: 100%;" readonly></td>

                     <td><input type="text" class="Customer_Amin_Code" name="Customer_Amin_Code" value="<?php echo $Accountant; ?>"  id="Customer_Amin_Code" style="width: 100%;" readonly></td>

                 </tr>

                 <tr>
                     <td>ژمارەی مۆبایل</td><td>ناوی کڕیار</td><td>ژمارەی وەرگر</td><td>ناوی وەرگر</td>
                 </tr>
                 <tr>
                     <td ><input type="text" class="Phone_Number" name="Phone_Number" value="<?php echo $phone_Number; ?>"  id="Phone_Number" style="width: 100%;  " required></td>
                     <td ><input type="text" class="Full_name" name="Full_name" value="<?php echo $Customer_Name; ?>"  style="width: 100%;" readonly></td>
                     <td ><input type="text" class="Phone_Number_Reciver" name="Phone_Number_Reciver" value="<?php echo $Recivar_Number; ?>"  id="Phone_Number_Reciver" style="width: 100%;  " ></td>
                     <td ><input type="text" class="Full_name_Reciver" name="Full_name_Reciver" value="<?php echo $Recivar_Name; ?>"  style="width: 100%;" ></td>


                 </tr>
                 
                
                 
                 
                 
               
                 
                 
                 
                 

                 <tr>
                     <td colspan="2">ناونیشان</td>    <td  >تێبینی سەر پسوڵە</td>
                 </tr>
                 <tr>
                     <td colspan="2"><input type="text" class="Address" name="Address" value="<?php echo $Address; ?>" style="width: 100%; " ></td>
                     <td colspan="2"><input type="text" class="Note" name="Note" value="<?php echo $Note; ?>" style="width: 100%;"></td>
                 </tr>

                 <tr>
                     <td>بەرواری گەیشتن </td> <td>بەرواری نوێی گەیشتن </td><td>کاتژمێری گەیشتن </td>
                 </tr>
                 <tr>
                     <td ><input type="text" class="Delever_Date" name="Delever_Date"  value="<?php  echo $Delever_Date; ?>" style="width: 100%; " readonly></td>
                     <td ><input type="date" id="txtDate" class="Delever_Date_New" name="Delever_Date_New"  style="width: 100%; " ></td>

                     <td ><input type="time" class="Delever_Time" name="Delever_Time" value="<?php echo $Delever_Time; ?>" style="width: 100%; height: 45px;"></td>
                 </tr>

                 <tr>
                     <td>ڕەوشی پەمپ</td> <td>ژمارەی پەمپ</td><td> ناوی شۆفێر </td><td> نرخی پەمپ</td>
                 </tr>

                 <tr>
                     <td ><SELECT class="Allow_Pump" name="Allow_Pump" value="<?php echo $Allow_Pump; ?>"  style="width: 100%; height: 40px;  padding: 0px;"  >
                          <option value='<?php echo $Allow_Pump; ?>'><?php echo $Allow_Pump; ?></option>
                             <option value="نییە">نییە</option>
                             <option value="هەیە">هەیە</option>
                         </SELECT></td>
                     <td ><input type="text" class="Pump_Name" name="Pump_Name" id="Pump_Name" value="<?php echo $Pump_Name; ?>" style="width: 100%; " readonly></td>
                     <td ><input type="text" class="Driver_Name" name="Driver_Name" id="Driver_Name"  value="<?php echo $Pump_Driver_Name; ?>" style="width: 100%; " readonly></td>
                     <td ><input type="number" class="Pump_Price" name="Pump_Price" id="Pump_Price"  value="<?php echo $Pump_Price; ?>"  style="width: 100%;" readonly></td>

                 </tr>

                 <tr>
                     <td>بڕی دەرمان</td><td> نرخی دەرمان</td> <td> نرخی گەیاندن</td><td>کۆنکرێتی گەڕاوە</td>
                 </tr>
                 <tr>

                     <td ><input type="number" class="Extra_Amount" name="Extra_Amount" value="<?php echo $Darman_Amount; ?>"   style="width: 100%; " required></td>
                     <td ><input type="number" class="Extra_Price" name="Extra_Price" value="<?php echo $Darman_Price; ?>" style="width: 100%;" required></td>
                     <td ><input type="number" class="Delivary_Price" name="Delivary_Price" value="<?php echo $Delivary_Price; ?>" style="width: 100%;" required></td>
                     <td ><SELECT class="Return_Cment" name="Return_Cment" value="<?php echo $Return_Cment; ?>"   style="width: 100%; height: 40px;  padding: 0px;"  >
                          
                             <option value="<?php echo $Return_Cment; ?>"><?php echo $Return_Cment; ?></option>
                             <option value="وەردەگیرێتەوە">وەردەگیرێتەوە</option>
                             <option value="وەرناگیرێتەوە">وەرناگیرێتەوە</option>


                         </SELECT></td>
          
                 </tr>
                 <tr>
                     <td>ڕەوشی موکەعەب</td>
                     <td> جۆری کۆنکرێت (بەکاردێت بۆ)</td>  
                 </tr>
                 <tr>


                 <td ><SELECT class="Allow_Mkaab" name="Allow_Mkaab" value="<?php echo $Allow_Mkaab; ?>"   style="width: 100%; height: 40px;  padding: 0px;"  >
     
                 <option value="<?php echo $Allow_Mkaab; ?>"><?php echo $Allow_Mkaab; ?></option>
                 <option value="هەیە">هەیە</option>
                 <option value="نییە">نییە</option>


                  </SELECT></td>

                  <td ><SELECT class="SmentFor" name="SmentFor"   style="width: 100%; height: 40px;  padding: 0px;"  >
                             <option value="<?php echo $SmentFor; ?>"><?php echo $SmentFor; ?></option>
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

                 </tr>
   <tr>
            <td>تێبینی سەنتراڵ</td> 
                 </tr>
                 <tr>
            <td colspan="2"><textarea  class="NewCentralNote" name="NewCentralNote"  style="width: 100%;">
                <?php echo $CentralNote; ?>
                
                </textarea></td>
        </tr> 
                 

                 <tr>
                     <td>کۆی گشتی پسوڵە</td>
                 </tr>
                 <tr>
                     <td ><input type="number" class="Final_Total" name="Final_Total"  value="<?php echo $Final_Total; ?>" style="width: 100%; background-color: goldenrod; color: #125e17;" readonly></td>

                 </tr>


                 <tr>
                     <td>جۆری کۆنکرێت</td> <td>نرخی ستانداردی فرۆشتنی کۆنکرێت $</td> <td>بڕی کۆنکرێتى ئێستا بەمەتر</td><td> بڕی نێردراوی ئێستا بە مەتر</td><td></td>
                 </tr>
                 <tr>
                     <td>
                         <select name="Cement_Type" class="Cement_Type" style="width: 100%; height: 40px; margin: 0; padding: 0; " readonly>
                             <option value='<?php echo $Item_ID; ?>'><?php echo $ItemName; ?></option>

                             <?php
                             //Open DB

                    $sqlk = "SELECT * FROM Send_Cement_Devode where Voucher_ID= $VID ";

                             $stmtk = sqlsrv_query( $connection, $sqlk );

                              $rowk = sqlsrv_fetch_array( $stmtk) ;

                               // $ID=$rowk['ID'];
                                   if(!$rowk)
                                   {
                                       // Get Information form DB
                             $sql = "SELECT * FROM Item where Status !='D         '";

                             $stmt = sqlsrv_query( $connection, $sql );

                             while( $row = sqlsrv_fetch_array( $stmt) ) {

                                 $val=$row['ItemName'];
                                 $ID=$row['ID'];
                                 echo "<option value='$ID'>$val</option>";
                             } 
                                   }
                             
                             ?>


                         </select>


                     </td>
                     <td><input type="text" class="Sale_Price" name="Sale_Price" value="<?php echo $Sale_Price; ?>" style="width: 100%;" readonly></td>
                     <td><input type="text" class="Full_Name" name="Full_Name" value="<?php echo $Amount; ?>" style="width: 100%;" readonly></td>
                     <td><input type="text" class="Code" name="Code" value="<?php echo $Send_TotaL_Cment; ?>" style="width: 100%;" readonly></td>
                     <td></td>
                 </tr>

                 <tr>
                     <td>بڕی کۆنکرێتى نوێ</td><td>$نرخی فرۆش</td><td></td>
                 </tr>
                 <tr>
                     <td><input type="number" class="New_Amoute_Cement" name="New_Amoute_Cement" value="<?php echo $Amount; ?>"  style="width: 100%;" required></td>
                     <td><input type="number" class="New_Sale_Price" name="New_Sale_Price" value="<?php echo $Sale_Price; ?>"  style="width: 100%;" required></td>

                 </tr>

             </table>

             <input type="button" value="تۆمارکردن" class="button"  onclick="InsertInfo();"  >



         </form>

         <br>
     </div>


     </body>
	
</html>


<script type="text/javascript">
    $(function () {
        $('body').delegate('.Cement_Type', 'change', function () {
            var Cement_Type = $('.Cement_Type').val();

            $.ajax({
                url: 'Getprice.php',
                method: 'get',
                data: {
                    ItemName: Cement_Type
                },
                dataType: 'json',
                success: function (data) {
                    $('.Sale_Price').val(data.val);

                    var New_Amoute_Cement = $('.New_Amoute_Cement').val();
                    var Pump_Price = $('.Pump_Price').val();
                    var Extra_Price = $('.Extra_Price').val();
                    var Sale_Price = $('.Sale_Price').val();

                    var amount_Price=parseInt(New_Amoute_Cement) * parseInt(Sale_Price);

                    var New_Final_Result=parseInt(amount_Price) + parseInt(Pump_Price) +parseInt(Extra_Price);
                    $('.Final_Total').val( New_Final_Result);
                }
            });



                });

        // Get Customer Name
        $('body').delegate('.Allow_Pump', 'change', function () {
            var Allow_Pump = $('.Allow_Pump').val();

            if (Allow_Pump == 'هەیە') {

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
                            title: "ئەم کڕیارە نوێیە",
                            text: "ئەم کڕیارە بەم زانیاریانەوە  تۆمار دەکرێت",
                            type: "success"
                        });
                    }

                    if (data.Status == 'NO') {
                        sweetAlert({
                            title: "هەڵەیەك ڕویدا",
                            text: "ئەم کڕیارە قەرزارە تکایە سەردانی بەشی ژمێریاری بکەن ",
                            type: "warning"
                        });



                        $('.Customer_Status').val(data.Lon_Status);
                        $('.Full_name').val(data.Customer_Name);
                        $('.Allow_Status').val(data.Allow_Status);
                        $('.Customer_Amin_Code').val(data.Accountant);



                    }
                    else{


                        $('.Customer_Status').val(data.Lon_Status);
                        $('.Full_name').val(data.Customer_Name);
                        $('.Allow_Status').val(data.Allow_Status);
                        $('.Customer_Amin_Code').val(data.Accountant);
                    }
                }
            });
        });


        $('body').delegate('.Pump_Price,.Extra_Price,.New_Amoute_Cement,.Delivary_Price', 'keyup', function () {

            var New_Amoute_Cement = $('.New_Amoute_Cement').val();
            var Pump_Price = $('.Pump_Price').val();
            var Extra_Price = $('.Extra_Price').val();
            var Sale_Price = $('.Sale_Price').val();
            var Delivary_Price = $('.Delivary_Price').val();

            var amount_Price=parseInt(New_Amoute_Cement) * parseInt(Sale_Price);

            var New_Final_Result=parseInt(amount_Price) + parseInt(Pump_Price) +parseInt(Extra_Price)+parseInt(Delivary_Price);
            $('.Final_Total').val( New_Final_Result);
        });
    });

    function InsertInfo() {

        var New_Amoute_Cement = $('.New_Amoute_Cement').val();
        var Voucher_Number = $('.Voucher_Number').val();

        var Phone_Number = $('.Phone_Number').val();
        var Full_name = $('.Full_name').val();
        
         var Phone_Number_Reciver = $('.Phone_Number_Reciver').val();
         var Full_name_Reciver = $('.Full_name_Reciver').val();
         var Allow_Mkaab = $('.Allow_Mkaab').val();
         var SmentFor = $('.SmentFor').val();
         
        
         
        
         
                 
        
        var Customer_Status = $('.Customer_Status').val();

        var Cement_Type = $('.Cement_Type').val();
        var Sale_Price = $('.Sale_Price').val();

        var Address = $('.Address').val();
        var Note = $('.Note').val();
        var Pump_Price = $('.Pump_Price').val();
        var Driver_Name = $('.Driver_Name').val();
        var Pump_Name = $('.Pump_Name').val();
        var Extra_Price = $('.Extra_Price').val();
        var Extra_Amount = $('.Extra_Amount').val();
        var Final_Total = $('.Final_Total').val();
        var Delever_Time = $('.Delever_Time').val();
        var Allow_Pump = $('.Allow_Pump').val();

        var Delever_Date = $('.Delever_Date').val();
        var Delever_Date_New = $('.Delever_Date_New').val();
        var Delivary_Price = $('.Delivary_Price').val();
        var Return_Cment = $('.Return_Cment').val();
        var New_Sale_Price = $('.New_Sale_Price').val();
        var NewCentralNote = $('.NewCentralNote').val();
        
        

        
        if(Delever_Date_New == ''  )
        {
           
            sweetAlert({
                            title: "هەڵەیەك ڕویدا",
                            text: "هیچ بەروارێک هەڵنەبژێردراوە لەکاتی گۆڕانکاریدا ",
                            type: "warning"
                        });
        }
        
        else
            {
             
                 var real_Date=Delever_Date_New;
                
                
                
        $.ajax({
            url: 'UpdateOrderAmount.php',
            method: 'get',
            data: {
                New_Amoute_Cement: New_Amoute_Cement,
                Voucher_Number:Voucher_Number,
                Phone_Number:Phone_Number,
                Phone_Number_Reciver:Phone_Number_Reciver,
                Full_name_Reciver:Full_name_Reciver,
                Full_name:Full_name,
                Customer_Status:Customer_Status,
                Cement_Type:Cement_Type,
                Sale_Price:Sale_Price,
                Address:Address,
                Note:Note,
                Pump_Price:Pump_Price,
                Driver_Name:Driver_Name,
                Pump_Name:Pump_Name,
                Extra_Price:Extra_Price,
                Extra_Amount:Extra_Amount,
                Final_Total:Final_Total,
                Delever_Time:Delever_Time,
                Allow_Pump:Allow_Pump,
                real_Date:real_Date,
                Delivary_Price:Delivary_Price,
                Return_Cment:Return_Cment,
                New_Sale_Price:New_Sale_Price,
                Allow_Mkaab:Allow_Mkaab,
                SmentFor:SmentFor,
                NewCentralNote:NewCentralNote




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




    }




</script>
