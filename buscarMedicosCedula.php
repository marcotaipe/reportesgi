<?php

	if(isset($_POST['identificate'])){
		$cedula = $_POST['identificate'];
		$tipo = $_POST['tipo'];
		$numero = $_POST['numero'];
		
		//filtros
		$caracteres_malos = array("<", ">", "\"", "'", "/", "<", ">", "'", "/");
		$caracteres_buenos = array("& lt;", "& gt;", "& quot;", "& #x27;", "& #x2F;", "& #060;", "& #062;", "& #039;", "& #047;");
		$cedula = str_replace($caracteres_malos, $caracteres_buenos, $cedula);
		
		$mensaje = "";

			require ('fprocesaCedula.php');

			$dr = procesa_adulto($cedula);
			print_r($dr);
			$dr2 = cedulaSenecyt($cedula)
			print_r($dr2);
/*
			if ($dr == 0){
				$mensaje .= "<div class='form-group'>
								<label>Webservice inactivo, ingresar campos manualmente.</label>
							</div>";
			}
			if ($dr == 2){
				$mensaje .= "<div class='form-group'>
								<label>Cédula no encotrada, volver a buscar.</label>
							</div>";
			}
			if ($dr == 3){
				$mensaje .= "<div class='form-group'>
								<label>Cédula no corresponde a un adulto mayor.</label>
							</div>";
			}
			if (is_array($dr)){
				$cedula_dr = $dr[0];
				$estado_civil_dr = $dr[1];
				$fechanacimientoformato2 = $dr[2];
				$nombre_completo_dr = $dr[3];
				$mensaje .= "<div class='form-group'>
								<input type='hidden' readonly required name='cedulaAutomatica' id='idcedulaadulto'  value='{$cedula_dr}'/>
									<label>Cedula:</label>
									<br/>
								<input readonly value='{$cedula_dr}' type='text'  class='form-control' />
							</div>
							<div class='form-group'>
								<input type='hidden' readonly required name='nombreAutomatica' id='idnombreadulto'  value='{$nombre_completo_dr}'/>
									<label>Nombre:</label>
									<br/>
								<input readonly value='{$nombre_completo_dr}' type='text'  class='form-control' />
							</div>";
			}*/


		echo $mensaje;
	}

?>