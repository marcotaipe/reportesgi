<?php
	include_once ('assets/coneccion/conect.php');	


	//if(isset($_POST['identificate'])){
		
		//$cedula = $_POST['identificate'];
		$cedula = "1722739693";
		
		//filtros
		$caracteres_malos = array("<", ">", "\"", "'", "/", "<", ">", "'", "/");
		$caracteres_buenos = array("& lt;", "& gt;", "& quot;", "& #x27;", "& #x2F;", "& #060;", "& #062;", "& #039;", "& #047;");
		$cedula = str_replace($caracteres_malos, $caracteres_buenos, $cedula);
		
		//lo busco en el dinardap
		require ('fprocesaCedula2.php');
		procesa_cedula($cedula);
		

	//}

?>