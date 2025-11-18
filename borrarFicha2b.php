<?php
	include_once ('assets/sesiones/session.php');

	if(isset($_POST["cedulaAutomatica"])){
		$cedula = $_POST["cedulaAutomatica"];
		$idficha2b = $_POST["idficha2b"];
		$nombreArchivo = "ficha2b/".$idficha2b."_".$cedula.".pdf";

		if(file_exists($nombreArchivo)){
			//borro el documento
			unlink($nombreArchivo);
			$mensaje = "Documento eliminado, Presione ok";
			print "<script>alert('$mensaje'); window.location= 'fichas2Menu.php';</script>";
		}else{
			$mensaje = "Documento NO encontrado, Presione ok";
			print "<script>alert('$mensaje'); window.location= 'fichas2Menu.php';</script>";
		}
	}else{
		echo $mensaje = "Documento NO encontrado, Presione ok";
		print "<script>alert('$mensaje'); window.location= 'fichas2Menu.php';</script>";
	}

?> 