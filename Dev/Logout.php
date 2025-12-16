<?php

//Open DB
include 'Connection.php';

// start Session
session_start();


$_SESSION["FullName"] ='';
$_SESSION["Position"] ='';
$_SESSION["UserName"] ='';
$_SESSION["Wrong"] ='';




	  header("Location: index.php");   
?>