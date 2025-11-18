<?php
	include_once ('assets/coneccion/conect.php');	
	if(isset($_POST['identificate'])){
		$cedula = $_POST['identificate'];
		//filtros
		$caracteres_malos = array("<", ">", "\"", "'", "/", "<", ">", "'", "/");
		$caracteres_buenos = array("& lt;", "& gt;", "& quot;", "& #x27;", "& #x2F;", "& #060;", "& #062;", "& #039;", "& #047;");
		$cedula = str_replace($caracteres_malos, $caracteres_buenos, $cedula);
		
		//lo busco en el dinardap
		require ('fprocesaCedula.php');
		$dr = procesa_adulto($cedula);

		//webservice no esta activo
		if ($dr == 0){
			$mensaje .= "<div class='form-group'>
							<label>Webservice inactivo, ingresar campos manualmente.</label>
						</div>";
		}
		//adulto mayor no encontrado
		if ($dr == 2){
			$mensaje .= "<div class='form-group'>
							<label>Cédula no encotrada, volver a buscar.</label>
						</div>";
		}
		//cedula encontrada pero no se ingreso
		if ($dr == 3){
			$mensaje .= "<div class='form-group'>
							<label>Cédula no corresponde a un adulto mayor.</label>
						</div>";
		}
		//adulto mayor ingresado en la base de datos, consulta de nuevo
		if (is_array($dr)){
			$cedula_dr = $dr[0];
			$cedula_dr = preg_replace('/\s/', '', $cedula_dr);
			
			$estado_civil_dr = $dr[1];
			$fechanacimientoformato2 = $dr[2];
			$nombre_completo_dr = $dr[3];
			
	
			
			$mensaje .= "<div class='form-group'>
							<input type='hidden' style='background-color: #fff2ec;' readonly required name='cedulaAutomatica' id='idcedulaadulto'  value='{$cedula_dr}'/>
								<label>Cedula:</label>
								<br/>
							<input readonly value='{$cedula_dr}' type='text'  class='form-control' />
						</div>
						<div class='form-group'>
							<input type='hidden' style='background-color: #fff2ec;' readonly required name='nombreAutomatica' id='idnombreadulto'  value='{$nombre_completo_dr}'/>
								<label>Nombre:</label>
								<br/>
							<input readonly value='{$nombre_completo_dr}' type='text'  class='form-control' />
						</div>";
			
		}

		
		echo $mensaje;
	}
?>