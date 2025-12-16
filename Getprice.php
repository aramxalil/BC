		<?php


        include 'Connection.php';
        $ItemName= $_GET['ItemName'];


        // Get Information form DB



        $sqlGetCode = "SELECT * FROM Item where  ID = '$ItemName' ";
        $sqlGetEX =  sqlsrv_query ( $connection, $sqlGetCode );
        $rowGetSubscriptioPrice  = sqlsrv_fetch_array( $sqlGetEX);
        $val=$rowGetSubscriptioPrice['SalePrice'];

        echo json_encode(array("val" => $val  ));
       ?>
		
		            

