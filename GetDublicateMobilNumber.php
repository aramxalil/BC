		<?php
        include 'Connection.php';
        $Phone_Number= $_GET['Phone_Number'];
	                  //Open DB



        // Get $SubscriptionPrice

        $sqlGetCode = "SELECT * FROM Customer_Info where Phone_Number like '$Phone_Number' ";
        $sqlGetEX =  sqlsrv_query ( $connection, $sqlGetCode );
        $rowGetSubscriptioPrice  = sqlsrv_fetch_array( $sqlGetEX);

        if($rowGetSubscriptioPrice) {

            $Status='NO';
            echo json_encode(
                array("Status" => $Status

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
		
		            

