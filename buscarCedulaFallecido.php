<?php
	include_once ('assets/coneccion/conect.php');	

	if(isset($_POST['identificate'])){
		
		$cedula = $_POST['identificate'];
		
		
		//filtros
		$caracteres_malos = array("<", ">", "\"", "'", "/", "<", ">", "'", "/");
		$caracteres_buenos = array("& lt;", "& gt;", "& quot;", "& #x27;", "& #x2F;", "& #060;", "& #062;", "& #039;", "& #047;");
		$cedula = str_replace($caracteres_malos, $caracteres_buenos, $cedula);
		
		//busco cedula del adulto en bd, si no lo busco a dinardap
		$mensaje = "";

			//lo busco en el dinardap
			require ('fprocesaCedula.php');
			$dr = procesa_adultodefuncion($cedula);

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
				$estado_civil_dr = $dr[1];
				$fechanacimientoformato2 = $dr[2];
				$nombre_completo_dr = $dr[3];
				$actaDefuncion = $dr[4];
				$fechaDefuncion = $dr[5];

				$fechana = str_replace("/","-",$fechanacimientoformato2); 
				
				$datosfecha = explode('/', $fechanacimientoformato2);
				$añoNacimiento = $datosfecha[2];
				$fechaActual = date("Y");
				$mayoredad= $fechaActual-$añoNacimiento;
				
				//print "<script>alert('$mayoredad'); </script>";

				if($mayoredad>64){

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
								</div>
								";

					if($actaDefuncion!=0){
						$exist = "Acta registrada en el registro civil";
						$mensaje .= "<div class='form-group'>
										<label>Acta de defunción en el registro civil:</label>
											<br/>
										<input readonly value='{$exist}' type='text'  class='form-control' />
									</div>
									";
					}else{
						$exist = "No existe acta registrada en el registro civil";
						$mensaje .= "<div class='form-group'>
										<label>Acta de defunción en el registro civil:</label>
											<br/>
										<input readonly value='{$exist}' type='text'  class='form-control' />
									</div>
									";
					}

					if(empty($fechaDefuncion)){
						$exist = "No posee fecha de defunción registrada";
						$mensaje .= "<div class='form-group'>
										<label>Fecha de defunción en el registro civil:</label>
											<br/>
										<input readonly value='{$exist}' type='text'  class='form-control' />
									</div>
									";
					}else{
						$mensaje .= "<div class='form-group'>
										<label>Fecha de defunción en el registro civil:</label>
											<br/>
										<input readonly value='{$fechaDefuncion}' type='text'  class='form-control' />
									</div>
									";
					}

				}else{
					$mensaje .= "<div class='form-group'>
									<label>Usuario menor de 65 años</label>
									<br/>
								</div>";
				}

				
			}
		


		echo $mensaje;

	}

?>