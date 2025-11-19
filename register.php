<?php 
	session_start();
	include_once 'funciones.php';


	if(isset($_SESSION['user'])){
		header("Location: panel.php");
	}

	$msg=" ";
	if (isset($_POST['btn_register'])){
		if(!empty($_POST['email']) && !empty($_POST['pass']) && !empty($_POST['confirmar_pass'])){
			$resultado = register($_POST['email'],$_POST['pass'],$_POST['confirmar_pass']);
			if($resultado == 409){
				$msg = "El email ya se encuentra en uso";
			}elseif ($resultado == 400) {
				$msg = "Las contraseñas no coinciden";
			}elseif($resultado == 201){
				$msg = "Usuario registrado con exito";
				header("Location: login.php");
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
	<h1>Registrarte es simple</h1>
	<form method="post">
		<input type="email" name="email" placeholder="Email">
		<input type="password" name="pass" placeholder="Contraseña">
		<input type="password" name="confirmar_pass" placeholder="Contraseña">
		<input type="submit" name="btn_register" value="Registrarse">
		<span>¿Ya tenes cuenta?</span><a href="login.php">Logueate</a>
	</form>
	<?php echo "<legend>".$msg."</legend>"; ?>
</body>
</html>