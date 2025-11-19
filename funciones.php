<?php 
	include_once 'conexion.php';

	function consulta ($sql){
		$con = mysqli_connect(DB_HOST,DB_USER,DB_PASS,DB_NAME);
		$res= mysqli_query($con,$sql);

		if(strtok($sql, " ") == "INSERT"){
				return 201;
		}
		if (strtok($sql, " ") == "UPDATE") {
				return 200;
		}
		if(strtok($sql, " ") == "DELETE"){
				return 200;
		}

		 if(mysqli_num_rows($res) > 0){
        	$result = [];
        	while($row = mysqli_fetch_assoc($res)){
            $result[] = $row;
        }
        return $result;
    } else {
        return [];
    }
	}

	function DatosPorEmail($email){
		$sql="SELECT * FROM `usuarios` WHERE email = '$email'";
		$resultado=consulta($sql);
		return $resultado;
	}

	function validarUsuarioContraseña($email ,$contraseña){
		$resultado=DatosPorEmail($email);
		if(count($resultado) > 0){
			if(password_verify($contraseña,$resultado[0]["password"])){
				return 200;	//logueado
			}else{
				return 401; //contraseña incorrecta
			}
		}else{
			return 404; //email no existe/incorrecto
		}
	}

	function register($email,$pass1,$pass2){
		$res=DatosPorEmail($email);
		if(count($res)>0){
			return 409; // en uso
		}else{
			if($pass1 == $pass2){
				$pass_hash=password_hash($pass1, PASSWORD_DEFAULT); 
				$sql="INSERT INTO `usuarios`(`email`, `password`) VALUES ('$email','$pass_hash')";
				$res=consulta($sql);
				return $res;
			}else{
				return 400; //contraseñas distintas
			}
		}
	}

	function validarDominio($dominio){
		$sql ="SELECT * FROM `webs` WHERE dominio = '$dominio'";
		$res = consulta($sql);
		if(count($res) > 0){
			return 409;
		}else{
			return 200;
		}
	}
	function agregarDominio($idUsuario,$dominio){
		$sql="INSERT INTO `webs`(`idUsuario`, `dominio`) VALUES ('$idUsuario','$dominio')";
		$res=consulta($sql);
		return $res;
	}
	function buscarWebs($idUsuario){
		$sql="SELECT * FROM `webs` WHERE idUsuario = '$idUsuario'";
		$res=consulta ($sql);
		return $res;
	}
	function allWebs(){
		$sql="SELECT * FROM `webs`";
		$res=consulta ($sql);
		return $res;
	}
 ?>