<?php
	include_once ('assets/coneccion/conect.php');	
	if(isset($_POST['identificate'])){
		$cedula = $_POST['identificate'];
		
		$caracteres_malos = array("<", ">", "\"", "'", "/", "<", ">", "'", "/");
		$caracteres_buenos = array("& lt;", "& gt;", "& quot;", "& #x27;", "& #x2F;", "& #060;", "& #062;", "& #039;", "& #047;");
		$cedula = str_replace($caracteres_malos, $caracteres_buenos, $cedula);
		
		//busco cedula del adulto en bd, si no lo busco a dinardap
		$consulta = "SELECT `cv_cedula`, `cv_nombre` FROM `datos_registro_civil`WHERE `cv_cedula` = {$cedula}";
		$resultadoCedula = mysqli_query($coneccion,$consulta);
		$mensaje = "";

		if(mysqli_num_rows($resultadoCedula)>0){
			while($filas=mysqli_fetch_row($resultadoCedula)){
				$adulto_cedula = $filas[0];
				$adulto_nombre = $filas[1];
				$mensaje .= "<div class='form-group'>
								<input type='hidden' readonly required name='cedulaAutomatica' id='idcedulaadulto'  value='{$adulto_cedula}'/>
								<label>Cedula:</label>
								<br/>
								<input readonly value='{$adulto_cedula}' type='text'  class='form-control' />
							</div>

							<div class='form-group'>
								<input type='hidden' readonly required name='nombreAutomatica' id='idnombreadulto'  value='{$adulto_nombre}'/>
								<label>Nombre:</label>
								<br/>
								<input readonly value='{$adulto_nombre}' type='text'  class='form-control' />
							</div>

							<div class='form-group'>
								<label>Seleccione Año:</label>
								<br/>
								<div class='col-sm-12'>
									<select name = 'anio' class='form-control'  required>
										<option value='' selected='selected'>--- SELECCIONE ---</option>  
										<option value='2021'>2021</option>
										<option value='2020'>2020</option>
									</select>
								</div>
							</div>



							<div class='form-group mb-0'>
								<div style='text-align: center;'>
									<button id='btnenviar' type='submit' class=' btn btn-info waves-effect waves-light'  style='background-color: #61a795; border: 1px solid #004fa2;'>
										Consultar
									</button>
								</div>
							</div>
							";
			}
		}

		echo $mensaje;
	}

?>