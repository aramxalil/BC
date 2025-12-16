<?php

// Create connection
date_default_timezone_set('Asia/Baghdad');
$serverName = "WIN-CIAVRRBI0MB"; //serverName\instanceName

// Since UID and PWD are not specified in the $connectionInfo array,
// The connection will be attempted using Windows Authentication.
$connec = array( "Database"=>"Silo", "UID"=>"sa", "PWD"=>"Bahadin@2023","CharacterSet" => "UTF-8");
$connection = sqlsrv_connect( $serverName, $connec);


?>

