<?php
	include_once ('assets/sesiones/session.php');

	if(isset($_POST["cedulaAutomatica"])){
		$cedula = $_POST["cedulaAutomatica"];
		$idficha3a = $_POST["idficha3a"];
		$nombreArchivo = "ficha3a/".$idficha3a."_".$cedula.".pdf";

		if(file_exists($nombreArchivo)){
			//borro el documento
			unlink($nombreArchivo);
			$mensaje = "Documento eliminado, Presione ok";
			print "<script>alert('$mensaje'); window.location= 'fichasMenu.php';</script>";
		}else{
			$mensaje = "Documento NO encontrado, Presione ok";
			print "<script>alert('$mensaje'); window.location= 'fichasMenu.php';</script>";
		}
	}else{
		echo $mensaje = "Documento NO encontrado, Presione ok";
		print "<script>alert('$mensaje'); window.location= 'fichasMenu.php';</script>";
	}

?> 