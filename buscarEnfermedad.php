<?php
	include_once ('assets/coneccion/conect.php');	
	
	if(isset($_POST['identificate'])){
		$cedula = $_POST['identificate'];
		//filtros
		$caracteres_malos = array("<", ">", "\"", "'", "/", "<", ">", "'", "/");
		$caracteres_buenos = array("& lt;", "& gt;", "& quot;", "& #x27;", "& #x2F;", "& #060;", "& #062;", "& #039;", "& #047;");
		$cedula = str_replace($caracteres_malos, $caracteres_buenos, $cedula);
		
		//busco cedula del adulto en bd, si no lo busco a dinardap
		$consulta = "SELECT `en_id`, `en_cedula`, `en_apellido` , `en_nombre`, `en_estado` FROM `pam_en` WHERE `en_cedula` = {$cedula}";
		$resultadoCedula = mysqli_query($coneccion,$consulta);
		$mensaje = "";


		if(mysqli_num_rows($resultadoCedula)>0){
			while($filas=mysqli_fetch_row($resultadoCedula)){
				$en_id = $filas[0];
				$en_cedula = $filas[1];
				$en_apellido = $filas[2];
				$en_nombre = $filas[3];
				$en_estado = $filas[4];
				if($en_estado==1){
					$mensaje .= "<div class='form-group'>
									<label>Cedula:</label><br/>
									<input readonly value='{$en_cedula}' type='text'  class='form-control' style='text-align: center;' />
								</div>
								<div class='form-group'>
									<input type='hidden' readonly required name='Automatica' id='id'  value='{$en_id}'/>
									<label>Nombre:</label><br/>
									<input readonly value='{$en_nombre}' type='text'  class='form-control'  style='text-align: center;' />
								</div>
								<div class='form-group'>
									<label>Apellido:</label><br/>
									<input readonly value='{$en_apellido}' type='text'  class='form-control'  style='text-align: center;' />
								</div>

								";
				}else{
					$mensaje .= "<div class='form-group'>
									<label>Usuario ya ha sido registrado</label><br/>
								</div>";
				}
								

			}
		}
		echo $mensaje;
	}
?>