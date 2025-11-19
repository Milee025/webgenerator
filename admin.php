<?php 
	
	session_start();
	include_once 'funciones.php';

	if(!isset($_SESSION['admin'])){
		header("Location: login.php");
	}

 ?>
 <!DOCTYPE html>
 <html lang="en">
 <head>
 	<meta charset="UTF-8">
 	<meta name="viewport" content="width=device-width, initial-scale=1.0">
 	<title></title>
 </head>
 <body>
 	<a href="logout.php">Salir</a>
 	<h1>Todas las webs: </h1>
 	<?php 
 		$webs=allWebs();
		foreach ($webs as $web) {
			echo $web['dominio']."<br>";
			}
 	 ?>
 </body>
 </html>