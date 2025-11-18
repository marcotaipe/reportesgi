<?php

	include_once ('assets/sesiones/session.php');

	if (isset($_GET['logout']) && $_GET['logout'] == 1) {
		$message = "You are now logged out.";
		$_SESSION = array();
		session_destroy();
		header("Location:index.php");
		exit;
	}else if(isset($_SESSION['id_usuario'])){
			$id_usuario = $_SESSION['id_usuario'];
			$cedula = $_SESSION['cedula'];
			$id_zona = $_SESSION['id_zona'];
			$nombre = $_SESSION['nombre'];
	}else{
		header("Location:ingreso.php");
		exit;
	}

	include_once ('assets/coneccion/conect.php');

	$creacion="SELECT count(`vac_id`) FROM `pam_vacunas` WHERE `vac_resp`>0";
	$resultad = mysqli_query($coneccion,$creacion);
	if(mysqli_num_rows($resultad)>=0){
		while($filas=mysqli_fetch_row($resultad)){
			print_R($filas);
		}
	}
	sleep (1);	
 ?>
