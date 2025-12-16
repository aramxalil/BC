<?php
//Open DB
include 'Connection.php';

// start Session
session_start();

// Get Information form Login Page
 $UserName = $_POST['UserName'];
 $password = $_POST['Password'];


// Get Information form DB

$sql = "SELECT * FROM Account WHERE Name='$UserName'";
$stmt = sqlsrv_query( $connection, $sql );
$row = sqlsrv_fetch_array( $stmt );

 if($row['Password']==$password)
 {
     // Hold User Info

	 $_SESSION["UserName"] =$row['Name'];
     $_SESSION["Position"] =$row['Position'];
     $_SESSION["FullName"] =$row['FullName'];
	 $_SESSION["Wrong"] ='';


	 if($row['Position']=='admin'  ){

         // Call Main Page
         header("Location: Main.php");
     }
     elseif ($row['Position']=='Accountant' || $row['Position']=='Sale' ){

         // Call Main Page
         header("Location: Main.php");
     }
     elseif($row['Position']=='Central'){
         header("Location: Central.php");
     }
     else{
         header("Location: index.php");
     }

 }

 
 else{
	 
 // Hold User Name
	 
   $_SESSION["Wrong"] ='وشەی تێپەڕبوون یان وشەی نهێنی هەڵەیە دووبارە هەوڵ بدەرەوە';
	 
  header("Location: index.php");    
  
 }


?>