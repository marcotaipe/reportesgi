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
			$cedula_dr= $dr[1];
			$fechaDefuncion= $dr[4];
			$nombre_completo_dr= $dr[9];
			$profesion_dr= $dr[10];
			$mensaje .= "<div class='form-group'>
							<label>Cedula:</label>
							<input type='hidden' readonly required name='cedula_dr' id='idcedulaadulto'  value='{$cedula_dr}'/>
								<br/>
							<input readonly value='{$cedula_dr}' type='text'  class='form-control' />
						</div>
						<div class='form-group'>
							<label>Fecha de defunción:</label>
								<br/>
							<input readonly value='{$fechaDefuncion}' type='text'  class='form-control' />
						</div>
						<div class='form-group'>
							<label>Nombre:</label>
							<input type='hidden' readonly required name='nombre_completo_dr' id='idnombreadulto'  value='{$nombre_completo_dr}'/>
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