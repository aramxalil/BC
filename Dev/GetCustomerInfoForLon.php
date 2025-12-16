		<?php
        include 'Connection.php';
        $Phone_Number= $_GET['Phone_Number'];
	                  //Open DB



        // هێنانی داتە لە ئەمینەوە

        $sqlGetCode = "SELECT * FROM Amin_Customer_Info where Phone_Number like '%$Phone_Number%' order by Lon DESC ";
        $sqlGetEX =  sqlsrv_query ( $connection, $sqlGetCode );
        $rowGetSubscriptioPrice  = sqlsrv_fetch_array( $sqlGetEX);
        if($rowGetSubscriptioPrice) {
            $Customer_Name = $rowGetSubscriptioPrice['Customer_Name'];
            $Phone_Number = $rowGetSubscriptioPrice['Phone_Number'];
            $Lon = $rowGetSubscriptioPrice['Lon'];
            $Accountant = $rowGetSubscriptioPrice['Accountant'];


            if ($Lon != 0) {
                $Lon_Status = 'قەرزارە بە بڕی ' . $Lon . '$';

                $Status = 'NO';

                $Allow_Status='Not_Allow';
            } else {
                $Status = 'OK';
                $Lon_Status = 'قەرزارنییە ';
                $Allow_Status='Allow';
            }

            echo json_encode(array("Status" => $Status, "Customer_Name" => $Customer_Name, "Phone_Number" => $Phone_Number, "Lon" => $Lon, "Lon_Status" => $Lon_Status
            ,"Allow_Status" => $Allow_Status, "Accountant" => $Accountant

                ));
        }

        // هێنانی داتە لە سیستەمەکە خۆیەوە
        else{
            $sqlGetCode = "SELECT * FROM Customer_Info where Phone_Number like '%$Phone_Number%' ";
            $sqlGetEX =  sqlsrv_query ( $connection, $sqlGetCode );
            $rowGetSubscriptio  = sqlsrv_fetch_array( $sqlGetEX);

            if($rowGetSubscriptio)
            {


            $Customer_Name = $rowGetSubscriptio['Ful_Name'];
            $Phone_Number = $rowGetSubscriptio['Phone_Number'];
            $Lon = $rowGetSubscriptio['Lon'];
                $Accountant='';

            if ($Lon != 0) {
                $Lon_Status = 'قەرزارە بە بڕی ' . $Lon . '$';

                $Status = 'NO';
                $Allow_Status='Not_Allow';
            } else {
                $Status = 'OK';
                $Lon_Status = 'قەرزارنییە ';
                $Allow_Status='Allow';
            }

            echo json_encode(array("Status" => $Status, "Customer_Name" => $Customer_Name, "Phone_Number" => $Phone_Number, "Lon" => $Lon, "Lon_Status" => $Lon_Status
                ,"Allow_Status" => $Allow_Status, "Accountant" => $Accountant

            ));
            }
            else{

                echo json_encode(array("Status_Not" => 'NO'  ));


            }
        }
        ?>
		
		            

