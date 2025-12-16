		<?php
        include 'Connection.php';
        $Phone_Number= $_GET['Phone_Number'];
	                  //Open DB



        // Get $SubscriptionPrice

        $sqlGetCode = "SELECT * FROM Amin_Customer_Info where Phone_Number like '$Phone_Number' ";
        $sqlGetEX =  sqlsrv_query ( $connection, $sqlGetCode );
        $rowGetSubscriptioPrice  = sqlsrv_fetch_array( $sqlGetEX);

        if($rowGetSubscriptioPrice) {

            $Status_Amin='NO';
            echo json_encode(
                array("Status_Amin" => $Status_Amin

                )
            );
        }
        else{
            $Status='OK';
            echo json_encode(
                array("Status" => $Status

                )
            );
        }
        ?>
		
		            

