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

$creacion="INSERT INTO `pam_en` (`en_zona`, `en_distrito`, `en_cod_siimies`, `en_nombre_unidad`, `en_servicio`, `en_modalidad`, `en_modalidad2`, `en_cooperante`, `en_organizacion`, `en_cedula`, `en_apellido`, `en_nombre`) VALUES
('Zona Planificación 7', 'UNIDAD DESCONCENTRADA ZONAL 7', 50511, 'CENTRO DIURNO PALTAS', 'PERSONAS ADULTOS MAYORES -MMA','CENTRO GERONTOLÓGICOS DE ATENCIÓN DIURNA', 'CENTRO GERONTOLÓGICOS DE ATENCIÓN DIURNA', 'GAD - MUNICIPAL-CANTONAL', 'CONVENIOS', '1100830296','GUAMAN DIAZ', 'LUZ ANGELICA');";	

$resultad = mysqli_query($coneccion,$creacion);
	if(mysqli_num_rows($resultad)>=0){
		while($filas=mysqli_fetch_row($resultad)){
			echo "listo";
		}
	}
	sleep (1);	
 ?>