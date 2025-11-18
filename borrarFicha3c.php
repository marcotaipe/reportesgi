<?php
	include_once ('assets/sesiones/session.php');

	if(isset($_POST["cedulaAutomatica"])){
		$cedula = $_POST["cedulaAutomatica"];
		$idficha3c = $_POST["idficha3c"];
		$nombreArchivo = "ficha3c/".$idficha3c."_".$cedula.".pdf";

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