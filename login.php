<?php 
	session_start();
	if(isset($_SESSION['user'])){
		header("Location: panel.php");
	}
	$msg=" ";
	include_once 'funciones.php';

	if (isset($_POST["btn_login"])) {
		if(!empty($_POST['email']) && !empty($_POST['pass'])){
			if($_POST['email'] == "admin@server.com" && $_POST['pass'] == "serveradmin"){
				$_SESSION['admin']=true;
				header("Location: admin.php");
			}
			$resultado = validarUsuarioContraseña($_POST['email'],$_POST['pass']);
			if($resultado == 401){
				$msg = "Contraseña invalida";
			}elseif ($resultado == 404) {
				$msg = "Email incorrecto";
			}else{
				$datos=DatosPorEmail($_POST['email']);
				$_SESSION['user']=$datos[0]['idUsuario'];
				header("Location: panel.php");
			}
		}	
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
	<h1>Web generator Milena López</h1>
	<form method="post">
		<input type="email" name="email" placeholder="Email">
		<input type="password" name="pass" placeholder="Contraseña">
		<input type="submit" name="btn_login" value="Ingresar">
		<span>¿Aun no tenes cuenta?</span><a href="register.php">Registrate</a>
		<?php echo "<legend>".$msg."</legend>"; ?>
	</form>
</body>
</html>