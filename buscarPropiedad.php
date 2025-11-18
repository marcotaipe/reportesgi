<?php

	if(isset($_POST['identificate'])){
		$cedula = $_POST['identificate'];		
		//filtros
		$caracteres_malos = array("<", ">", "\"", "'", "/", "<", ">", "'", "/");
		$caracteres_buenos = array("& lt;", "& gt;", "& quot;", "& #x27;", "& #x2F;", "& #060;", "& #062;", "& #039;", "& #047;");
		$cedula = str_replace($caracteres_malos, $caracteres_buenos, $cedula);

			//lo busco en el dinardap
			require ('fprocesaCedula2.php');

			$dr = cedulaPropiedad($cedula);

			//webservice no esta activo
			if ($dr == 0){
				$mensaje .= "<div class='form-group'>
								<label>Webservice inactivo</label>
							</div>";
			}
			//adulto mayor no encontrado
			if ($dr == 2){
				$mensaje .= "<div class='form-group'>
								<label>Webservice inactivo</label>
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
				
					for($x=0;$x<count($dr);$x++){

						if(($x % 2) ==0){
							$mensaje .= "<div class='form-group'>
								<label>Tipo Contrato: </label>
									<br/>
								<input readonly value='{$dr[$x]}' type='text'  class='form-control' />
							</div>";
						}else{
							$mensaje .= "<div class='form-group'>
								<label>Ubicacion:</label>
									<br/>
								<input readonly value='{$dr[$x]}' type='text'  class='form-control' />
							</div>";
						}
					}
			
			}

			
		echo $mensaje;

	}

?>