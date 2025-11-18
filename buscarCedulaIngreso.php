<?php
	if(isset($_POST['identificate'])){
		$cedula = $_POST['identificate'];
		$caracteres_malos = array("<", ">", "\"", "'", "/", "<", ">", "'", "/");
		$caracteres_buenos = array("& lt;", "& gt;", "& quot;", "& #x27;", "& #x2F;", "& #060;", "& #062;", "& #039;", "& #047;");
		$cedula = str_replace($caracteres_malos, $caracteres_buenos, $cedula);
		
		require ('fprocesaCedula2.php');
		$dr = procesa_cedula($cedula);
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
			$actaDefuncion_dr= $dr[0];
			$cedula_dr= $dr[1];
			$condicionCiudadano_dr= $dr[2];
			$estado_civil_dr= $dr[3];
			$fechaDefuncion= $dr[4];
			$fechaInscripcionDefuncion= $dr[5];	
			$fecha_nacimiento_dr= $dr[6];	
			$instruccion_dr= $dr[7];
			$lugarNacimiento_dr= $dr[8];
			$nombre_completo_dr= $dr[9];
			$profesion_dr= $dr[10];

			$mensaje .= "
							<div class='form-group'>
								<label>ActaDefuncion:  (si no tiene = 0)</label>
									<br/>
								<input readonly value='{$actaDefuncion_dr}' type='text'  class='form-control' />
							</div>

							<div class='form-group'>
								<label>Cedula:</label>
									<br/>
								<input readonly value='{$cedula_dr}' type='text'  class='form-control' />
							</div>

							<div class='form-group'>
								<label>Condición Ciudadano:</label>
									<br/>
								<input readonly value='{$condicionCiudadano_dr}' type='text'  class='form-control' />
							</div>

							<div class='form-group'>
								<label>Estado Civil:</label>
									<br/>
								<input readonly value='{$estado_civil_dr}' type='text'  class='form-control' />
							</div>

							<div class='form-group'>
								<label>Fecha de defunción:</label>
									<br/>
								<input readonly value='{$fechaDefuncion}' type='text'  class='form-control' />
							</div>

							<div class='form-group'>
								<label>Fecha de inscripción del acta de defunción:</label>
									<br/>
								<input readonly value='{$fechaInscripcionDefuncion}' type='text'  class='form-control' />
							</div>
							
							<div class='form-group'>
								<label>Fecha nacimiento:</label>
									<br/>
								<input readonly value='{$fecha_nacimiento_dr}' type='text'  class='form-control' />
							</div>
							
							<div class='form-group'>
								<label>Instruccion:</label>
									<br/>
								<input readonly value='{$instruccion_dr}' type='text'  class='form-control' />
							</div>

							<div class='form-group'>
								<label>Lugar Nacimiento:</label>
									<br/>
								<input readonly value='{$lugarNacimiento_dr}' type='text'  class='form-control' />
							</div>

							<div class='form-group'>
								<label>Nombre:</label>
									<br/>
								<input readonly value='{$nombre_completo_dr}' type='text'  class='form-control' />
							</div>

							<div class='form-group'>
								<label>Profesion:</label>
									<br/>
								<input readonly value='{$profesion_dr}' type='text'  class='form-control' />
							</div>";
		}
		echo $mensaje;
	}

?>