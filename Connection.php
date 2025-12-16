<?php

// Create connection
date_default_timezone_set('Asia/Baghdad');
$serverName = "ARAM"; //serverName\instanceName

// Since UID and PWD are not specified in the $connectionInfo array,
// The connection will be attempted using Windows Authentication.
$connec = array( "Database"=>"Silo_Bahadin", "UID"=>"sa", "PWD"=>"Aa@123456","CharacterSet" => "UTF-8");
$connection = sqlsrv_connect( $serverName, $connec);


?>

