<html>
	<head>
			<title>کۆنکرێتی بەهادین</title>

                <link rel="icon" href="Icon/titlicon.png" type="image/png">
				<link   href="CSS/index.CSS" rel="stylesheet" type="text/css">
	</head>
	
	
	 
	 <body >

     <div class="wrapper fadeInDown">
         <div id="formContent">


             <!-- Icon -->
             <div class="fadeIn first">
                <h1 style="color: #0d3849">کۆنکرێتی بەهادین </h1>
             </div>

             <!-- Login Form -->
             <form action="CheckLogin.php" method="post">
                 <input type="text" id="login" class="fadeIn second" name="UserName" placeholder="ناو" required>
                 <input type="password" id="password" class="fadeIn third" name="Password" placeholder="پاسوۆرد" required>
                 <input type="submit" class="fadeIn fifth" value="چونەژورەوە">
             </form>

             <!-- Wrong-->
             <div id="formFooter">

                 <?php
                 session_start();
                 if(isset($_SESSION['Wrong']))
                 {
                     $Wrong=$_SESSION["Wrong"];
                     echo  $Wrong;
                 }
                 ?>

             </div>

         </div>
     </div>
     </body>
	
</html>   


