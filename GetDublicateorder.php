		<?php


        include 'Connection.php';
        $ItemName= $_GET['ItemName'];
           $Phone_Number= $_GET['Phone_Number'];
          $Date = date("Y/m/d");


        // Get Information form DB



        

        $sqlGetCode = "SELECT * FROM Voucher where  Customer_Phone_Number like '%$Phone_Number%' and Delever_Date='$Date' ";
        $sqlGetEX =  sqlsrv_query ( $connection, $sqlGetCode );
        $rowGetSubscriptioPrice  = sqlsrv_fetch_array( $sqlGetEX);
        $VID=$rowGetSubscriptioPrice['VID'];



        $sqlGetCode = "SELECT * FROM Voucher_Item where  Voucher_ID='$VID' ";
        $sqlGetEX =  sqlsrv_query ( $connection, $sqlGetCode );
        $rowGetSubscriptioPrice  = sqlsrv_fetch_array( $sqlGetEX);
        $Sment_Type=$rowGetSubscriptioPrice['Sment_Type'];
         

            if($Sment_Type == $ItemName){
                $dublicatealerm='ok';
            }
else{
     $dublicatealerm='no';
}

        echo json_encode(array("dublicatealerm" => $dublicatealerm  ));
       ?>
		
		            

