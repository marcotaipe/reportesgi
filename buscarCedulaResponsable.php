<?php
	if(isset($_POST['identificate'])){
		$cedula = $_POST['identificate'];
		date_default_timezone_set("America/Guayaquil");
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
							<label>Cédula no encotrada, intente nuevamente.</label>
						</div>";
		}
		//cedula encontrada pero no se ingreso
		if ($dr == 3){
			$mensaje .= "<div class='form-group'>
							<label>Cédula no encotrada,  intente nuevamente.</label>
						</div>";
		}
		//adulto mayor ingresado en la base de datos, consulta de nuevo
		if (is_array($dr)){
			$cedula_dr = $dr[0];
			$cedula_dr = preg_replace('/\s/', '', $cedula_dr);
			
			$estado_civil_dr = $dr[1];
			$fechanacimientoformato2 = $dr[2];
			$nombre_completo_dr = $dr[3];
			
			$fechana = str_replace("/","-",$fechanacimientoformato2); 
			$datosfecha = explode('/', $fechanacimientoformato2);
			$anioNacimiento = $datosfecha[2];
			$fechaActual = date("Y");
			$mayoredad= $fechaActual-$anioNacimiento;
		
			$mensaje .= "<div class='form-group'>
							<input type='hidden' readonly required name='cedulaAutoRespo' id='idcedulaRespo'  value='{$cedula_dr}'/>
								<label>Cedula:</label>
								<br/>
							<input readonly value='{$cedula_dr}' type='text'  class='form-control' />
						</div>
						<div class='form-group'>
							<input type='hidden' readonly required name='nombreAutoRespo' id='idnombreRespo'  value='{$nombre_completo_dr}'/>
								<label>Nombre:</label>
								<br/>
							<input readonly value='{$nombre_completo_dr}' type='text'  class='form-control' />
						</div>
						<div class='form-group'>
							<input type='hidden' readonly required name='edadAutoRespo' id='idedadAutoRespo'  value='{$mayoredad}'/>
								<label>Edad:</label>
								<br/>
							<input readonly value='{$mayoredad}' type='text'  class='form-control' />
						</div>";
		}
		echo  $mensaje;

	}
?>