<?php
	include_once ('assets/coneccion/conect.php');	
	if(isset($_POST['identificate'])){
		$cedula = $_POST['identificate'];
		//filtros
		$caracteres_malos = array("<", ">", "\"", "'", "/", "<", ">", "'", "/");
		$caracteres_buenos = array("& lt;", "& gt;", "& quot;", "& #x27;", "& #x2F;", "& #060;", "& #062;", "& #039;", "& #047;");
		$cedula = str_replace($caracteres_malos, $caracteres_buenos, $cedula);
		

		$fecha= date("Y-m-d");
		$consulta = "SELECT `diu_nombre`, `diu_fecha` FROM `seguimiento_diario_diu`
				WHERE `diu_cedula`= '{$cedula}' 
				AND `diu_fecha` = '{$fecha}' 
				AND `diu_estado`=1;";

		$resultadoCedula = mysqli_query($coneccion,$consulta);
		$mensaje = "";

		if(mysqli_num_rows($resultadoCedula)>0){
			while($filas=mysqli_fetch_row($resultadoCedula)){
				$nombre = $filas[0];
				$fecha = $filas[1];
				$mensaje .= "<div class='form-group'>
								<label>Responable del registro:</label>
								<br/>
								<input readonly value='{$nombre}' type='text'  class='form-control' />
							</div>

							  <div class='form-group'>
							 	<label>Fecha del registro:</label>
								<br/>
								<input readonly value='{$fecha}' type='text'  class='form-control' />
                             </div>
							 ";
			}
		}else{
			$mensaje = "Registro no encontrado";

		}
		echo $mensaje;
	}
?>