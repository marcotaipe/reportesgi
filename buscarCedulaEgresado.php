<?php
	include_once ('assets/coneccion/conect.php');	
	if(isset($_POST['identificate'])){
		$cedula = $_POST['identificate'];
		//filtros
		$caracteres_malos = array("<", ">", "\"", "'", "/", "<", ">", "'", "/");
		$caracteres_buenos = array("& lt;", "& gt;", "& quot;", "& #x27;", "& #x2F;", "& #060;", "& #062;", "& #039;", "& #047;");
		$cedula = str_replace($caracteres_malos, $caracteres_buenos, $cedula);
		
		//busco cedula del adulto en bd, si no lo busco a dinardap
		$consulta = "SELECT `cv_cedula`, `cv_nombre`,`cv_fecha`  FROM `datos_registro_civil`WHERE `cv_cedula` = {$cedula}";
		$resultadoCedula = mysqli_query($coneccion,$consulta);
		$mensaje = "";

		if(mysqli_num_rows($resultadoCedula)>0){
			while($filas=mysqli_fetch_row($resultadoCedula)){
				$adulto_cedula = $filas[0];
				$adulto_nombre = $filas[1];
				$adulto_fecha = $filas[2];

				$datosfecha = explode('-', $adulto_fecha);
				$anioNacimiento = $datosfecha[2];
				$fechaActual = date("Y");
				$mayoredad= $fechaActual-$anioNacimiento;

				$mensaje .= "<div class='form-group'>
								<input type='hidden' readonly required name='cedulaAutomatica' id='idcedulaadulto'  value='{$adulto_cedula}'/>
								<label>Cedula:</label>
								<br/>
								<input readonly value='{$adulto_cedula}' type='text'  class='form-control' style='text-align: center;' />
							</div>

							  <div class='form-group'>
							 	 <input type='hidden' readonly required name='nombreAutomatica' id='idnombreadulto'  value='{$adulto_nombre}'/>
								<label>Nombre:</label>
								<br/>
								<input readonly value='{$adulto_nombre}' type='text'  class='form-control'  style='text-align: center;' />
							 </div>

							 <div class='form-group'>
								 <input type='hidden' readonly required name='edadAutomatica' id='idmayoredad'  value='{$mayoredad}'/>
									 <label>Edad:</label>
									 <br/>
								 <input readonly value='{$mayoredad}' type='text'  class='form-control'  style='text-align: center;' />
							 </div> 
							 
							 <div class='form-group mb-0'>
								<div style='text-align: center;'>
									<button id='btnenviar' type='submit' class=' btn btn-info waves-effect waves-light'  style='background-color: #61a795; border: 1px solid #004fa2;'>
										Buscar Ficha Egresado
									</button>
								</div>
							</div> ";
			}
		}else{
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
				
				$fechana = str_replace("/","-",$fechanacimientoformato2); 
				$datosfecha = explode('/', $fechanacimientoformato2);
				$anioNacimiento = $datosfecha[2];
				$fechaActual = date("Y");
				$mayoredad= $fechaActual-$anioNacimiento;
				
				if($mayoredad>64){
					$consulta = "INSERT INTO `datos_registro_civil` 
					(`cv_cedula`, `cv_estado_civil`, `cv_fecha`, `cv_nombre`) VALUES
					('{$cedula_dr}','{$estado_civil_dr}','{$fechana}','{$nombre_completo_dr}');";
					$resultadodiario = mysqli_query($coneccion,$consulta);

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
								<div class='form-group'>
									<input type='hidden' readonly required name='edadAutomatica' id='idmayoredad'  value='{$mayoredad}'/>
										<label>Edad:</label>
										<br/>
									<input readonly value='{$mayoredad}' type='text'  class='form-control' />
								</div> 
								<div class='form-group mb-0'>
									<div style='text-align: center;'>
										<button id='btnenviar' type='submit' class=' btn btn-info waves-effect waves-light'  style='background-color: #61a795; border: 1px solid #004fa2;'>
											Buscar pertenencias del adulto mayor
										</button>
									</div>
								</div> ";
				}else{
					$mensaje .= "<div class='form-group'>
									<label>Usuario menor de 65 años</label>
									<br/>
								</div>";
				}
			}
		}
		echo $mensaje;
	}
?>