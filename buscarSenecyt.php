<?php

	if(isset($_POST['identificate'])){
		
		$cedula = $_POST['identificate'];
		
		//filtros
		$caracteres_malos = array("<", ">", "\"", "'", "/", "<", ">", "'", "/");
		$caracteres_buenos = array("& lt;", "& gt;", "& quot;", "& #x27;", "& #x2F;", "& #060;", "& #062;", "& #039;", "& #047;");
		$cedula = str_replace($caracteres_malos, $caracteres_buenos, $cedula);

			//lo busco en el dinardap
			require ('fprocesaCedula2.php');
			
			$dr_senecyt =  cedulaSenecyt($cedula);
		
			if ($dr_senecyt == 2){
				$mensaje .= "<div class='form-group'>
								<label>Cédula no encotrada, volver a buscar.</label>
							</div>";
			}
			//adulto mayor ingresado en la base de datos, consulta de nuevo
			if (is_string($dr_senecyt)){
				$mensaje .= "
						<div class='form-group'>
							<label>Titulo de senecyt:</label>
								<br/>
							<input readonly value='{$dr_senecyt}' type='text'  class='form-control' />
						</div>";
			}


		echo $mensaje;

	}

?>