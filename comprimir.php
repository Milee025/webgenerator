<?php 

	session_start();
	
	if(!isset($_SESSION['user'])){
		header("Location: login.php");
		exit();
	}

	if(isset($_GET['web'])){
		$web = $_GET['web'];
		$archivo_zip = $web.'.zip';
		$carpeta_web = '../webgenerator/' . $web;
		shell_exec("zip -r $archivo_zip $carpeta_web");

		header('Content-Type: application/zip');
        header('Content-Disposition: attachment; filename="' . basename($archivo_zip) . '"');
        header('Content-Length: ' . filesize($archivo_zip));

        ob_clean();
        flush();

        readfile($archivo_zip);
        unlink($archivo_zip);

        header("location: panel.php");
        exit();
	}
 ?>