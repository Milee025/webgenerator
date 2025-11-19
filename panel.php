<?php 
	session_start();
	include_once 'funciones.php';

	if(!isset($_SESSION['user'])){
		header("Location: login.php");
	}

		$msg = " ";
	if(isset($_POST['btn_web'])){
		$dominio = $_SESSION['user'].$_POST['nombreWeb'];
		$validado = validarDominio($dominio);
		$msgIndex ="Bienvenido a panel de $dominio";
		$escapedMsgIndex = escapeshellarg($msgIndex);
		if($validado == 409){
		$msg = "dominio ya registrado";
		}else{
			$creado=agregarDominio($_SESSION['user'],$dominio);
			shell_exec("../wix.sh $dominio $escapedMsgIndex");
			if($creado == 201){
				$msg = "dominio creado con exito";
			}
		}
	}

 ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=	, initial-scale=1.0">
	<title>Document</title>
</head>
<body>
	<h1>Bienvenido a tu panel</h1>
	<a href="logout.php">Cerrar sesión de <?php echo $_SESSION['user'] ?></a>
	<form method="post">
		<h3>Generar Web de: </h3>
		<input type="text" name="nombreWeb" placeholder="Nombre de la web">
		<input type="submit" name="btn_web" value="Crear web">
	</form>
	<?php echo "<legend>".$msg."</legend>"; ?>
	<div class="webs">
		<?php 

			$webs=buscarWebs($_SESSION['user']);
			foreach ($webs as $web) {
				echo "<a href='".$web['dominio']."'>".$web['dominio']."</a>--<a href='comprimir.php?web=".$web['dominio']."'>Descargar web</a>--<a href='eliminar.php?web=".$web['dominio']."'>Eliminar</a><br>";
			}

		 ?>
	</div>
</body>
</html>