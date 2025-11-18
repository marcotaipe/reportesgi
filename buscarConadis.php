<?php
	if(isset($_POST['identificate'])){
		
		$cedula = $_POST['identificate'];
		
		//filtros
		$caracteres_malos = array("<", ">", "\"", "'", "/", "<", ">", "'", "/");
		$caracteres_buenos = array("& lt;", "& gt;", "& quot;", "& #x27;", "& #x2F;", "& #060;", "& #062;", "& #039;", "& #047;");
		$cedula = str_replace($caracteres_malos, $caracteres_buenos, $cedula);

			//lo busco en el dinardap
			require ('fprocesaCedula2.php');
			
			$dr_conadis =  cedulaConadis($cedula);
		
			if ($dr_conadis == 2){
				$mensaje .= "<div class='form-group'>
								<label>Cédula no encotrada, volver a buscar.</label>
							</div>";
			}
			//adulto mayor ingresado en la base de datos, consulta de nuevo
				//webservice no esta activo
			if ($dr_conadis == 0){
				$mensaje .= "<div class='form-group'>
								<label>Webservice inactivo, ingresar campos manualmente.</label>
							</div>";
			}
			//adulto mayor no encontrado
			if ($dr_conadis == 2){
				$mensaje .= "<div class='form-group'>
								<label>Cédula no encotrada, volver a buscar.</label>
							</div>";
			}
			//cedula encontrada pero no se ingreso
			if ($dr_conadis == 3){
				$mensaje .= "<div class='form-group'>
								<label>Cédula no corresponde a un adulto mayor.</label>
							</div>";
			}
			
			//adulto mayor ingresado en la base de datos, consulta de nuevo
			if (is_array($dr_conadis)){


				$codigoConadis_dr= $dr_conadis[0];
				$tipoDiscapacidadPredomina_dr= $dr_conadis[1];
				$gradoDiscapacidad_dr= $dr_conadis[2];
				$porcentajeDiscapacidad_dr= $dr_conadis[3];

				$mensaje .= "<div class='form-group'>
									<label>Código Conadis:</label>
										<br/>
									<input readonly value='{$codigoConadis_dr}' type='text'  class='form-control' />
								</div>

								<div class='form-group'>
									<label>Tipo Discapacidad:</label>
										<br/>
									<input readonly value='{$tipoDiscapacidadPredomina_dr}' type='text'  class='form-control' />
								</div>

								<div class='form-group'>
									<label>Grado Discapacidad:</label>
										<br/>
									<input readonly value='{$gradoDiscapacidad_dr}' type='text'  class='form-control' />
								</div>

								<div class='form-group'>
									<label>Porcentaje Discapacidad:</label>
										<br/>
									<input readonly value='{$porcentajeDiscapacidad_dr}' type='text'  class='form-control' />
								</div>";
			}
	

		echo $mensaje;

	}

?>