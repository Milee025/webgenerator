<?php 
	
	session_start();
	include_once 'funciones.php';
	
	if(!isset($_SESSION['user'])){
		header("Location: login.php");
		exit();
	}

	if(isset($_GET['web'])){
		$web = $_GET['web'];
		shell_exec("rm -r $web");
		$sql="DELETE FROM `webs` WHERE dominio = '$web'";
		consulta($sql);
		header("Location:panel.php");
	}

 ?>