<?php

	if(isset($_POST["cedulaAutomatica"])){
		$ceduacta =  $_POST["cedulaAutomatica"];
		$files = glob('actas/*');
		$enlace="";

		foreach ($files as $x) {
			if(strpos($x, $ceduacta) !== false){
				$enlace=$x;
			}
		}
		if(!empty($enlace)){
			//borro el documento
			unlink($enlace);
			$mensaje = "Documento eliminado, Presione ok";
			print "<script>alert('$mensaje'); window.location= 'index.php';</script>";
		}else{
			$mensaje = "Documento NO encontrado, Presione ok";
			print "<script>alert('$mensaje'); window.location= 'index.php';</script>";
		}
	}else{
		$mensaje = "Documento NO encontrado, Presione ok";
		print "<script>alert('$mensaje'); window.location= 'index.php';</script>";
	}

?> 