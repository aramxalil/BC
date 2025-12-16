<?php
//Open DB
include 'Connection.php';


// Get Information form DB

$sql = "SELECT * FROM Account ";
$stmt = sqlsrv_query( $connection, $sql );
$row = sqlsrv_fetch_array( $stmt );


     // Hold User Info

	 $_SESSION["UserName"] =$row['Name'];
     $_SESSION["Position"] =$row['Position'];
     $_SESSION["FullName"] =$row['FullName'];
	