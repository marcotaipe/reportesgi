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


	
	$creacion="CREATE TABLE `seguimiento_vacunas_personal` (
  `vacu_id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'id',
  `vacu_datos_unidad` int(11) unsigned DEFAULT NULL COMMENT 'id datos_unidad',
  `vacu_datos_responsable` int(11) unsigned DEFAULT NULL COMMENT 'iddatos_responsable',
  `vacu_nombre` varchar(320) COLLATE utf8_spanish_ci DEFAULT NULL COMMENT 'nombre Adulto mayor',
  `vacu_cedula` varchar(12) COLLATE utf8_spanish_ci DEFAULT NULL COMMENT 'cedula Adulto mayor',
  `vacu_enfermedades` varchar(320) COLLATE utf8_spanish_ci DEFAULT NULL COMMENT 'cedula enfermedades croncias',
  `vacu_firma_consen` varchar(2) COLLATE utf8_spanish_ci DEFAULT NULL COMMENT 'consentimiento si_no',
  `vacu_fecha_dosis1` date DEFAULT NULL COMMENT 'fecha dosis1',
  `vacu_dia_seguimi_dosis1` int(11) unsigned DEFAULT NULL COMMENT 'dias antes dosis1',
  `vacu_hospitaliza1`  varchar(2) COLLATE utf8_spanish_ci DEFAULT NULL COMMENT 'hospita',
  `vacu_tratamient1`  varchar(2) COLLATE utf8_spanish_ci DEFAULT NULL COMMENT 'tratami',
  `vacu_fecha_dosis2` date DEFAULT NULL COMMENT 'fecha dosis1',
  `vacu_dia_seguimi_dosis2` int(11) unsigned DEFAULT NULL COMMENT 'dias antes dosis1',
  `vacu_hospitaliza2`  varchar(2) COLLATE utf8_spanish_ci DEFAULT NULL COMMENT 'hospita',
  `vacu_tratamient2`  varchar(2) COLLATE utf8_spanish_ci DEFAULT NULL COMMENT 'tratami',
  `vacu_fallecimientoPosteri` varchar(2) COLLATE utf8_spanish_ci DEFAULT NULL COMMENT 'fallece',
  `vacu_fallecimientoCronica` varchar(2) COLLATE utf8_spanish_ci DEFAULT NULL COMMENT 'covid',
  `vacu_fallecimientoCovid` varchar(2) COLLATE utf8_spanish_ci DEFAULT NULL COMMENT 'covid',
  `vacu_observacion` varchar(255) COLLATE utf8_spanish_ci DEFAULT NULL COMMENT 'observacion',
  `vacu_fecha` date DEFAULT NULL COMMENT 'fecha registro',
  `vacu_estado` int(1) unsigned DEFAULT 1 COMMENT 'estado registro 1 activo 0 inactivo',
  PRIMARY KEY (`vacu_id`),
  KEY `vacu_datos_unidad` (`vacu_datos_unidad`),
  KEY `vacu_datos_responsable` (`vacu_datos_responsable`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci ROW_FORMAT=COMPACT COMMENT='REPORTE Vacunados personal';";
	$resultad = mysqli_query($coneccion,$creacion);
	if(mysqli_num_rows($resultad)>=0){
		while($filas=mysqli_fetch_row($resultad)){
			print_R($filas);
		}
	}
	sleep (1);	
		
		


	
	
	
	
	
	
	
	
	
 ?>
