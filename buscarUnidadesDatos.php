<?php
	include_once ('assets/coneccion/conect.php');	

	if(isset($_POST['unidad'])){
		
		$codigo = $_POST['unidad'];
		
		//filtros
		$caracteres_malos = array("<", ">", "\"", "'", "/", "<", ">", "'", "/");
		$caracteres_buenos = array("& lt;", "& gt;", "& quot;", "& #x27;", "& #x2F;", "& #060;", "& #062;", "& #039;", "& #047;");
		$codigo = str_replace($caracteres_malos, $caracteres_buenos, $codigo);
		
		$consulta = "SELECT * FROM `unidades_geronto_uni`WHERE `unidades_geronto_uni`.`uni_cod_siimies` = {$codigo} AND uni_estado=1 LIMIT 1";
		$resultado = mysqli_query($coneccion,$consulta);

		$mensaje = "";
		
		if(mysqli_num_rows($resultado)>=0){
			while($filas=mysqli_fetch_row($resultado)){
				
				$uni_id = $filas[0];
				$uni_zona = $filas[1];
				$uni_distrito = $filas[2];
				$uni_cod_siimies = $filas[3];
				$uni_nombre = $filas[4];
				$uni_modalidad = $filas[5];
				$uni_administracion = $filas[6];
				$uni_capaci = $filas[7];
				$uni_num_hombre = $filas[8];
				$uni_num_mujeres = $filas[9];
				$mensaje .= "<h5 style='background: linear-gradient(to right, #6d5498, #004fa2);color: wheat;text-align: center;border: 2px solid;'>Unidad ya se encuentra en el sistema</h5>

							<div class='form-group' row>
								<label>Zona:</label>
								<br/>

								<input name='id' value='{$uni_id}' type='hidden'  class='form-control' />
								<input readonly value='Zona {$uni_zona}' type='text'  class='form-control' />
								<input name='id_zona' value='{$uni_zona}' type='text'  class='form-control' />
							</div>
							
							 <div class='form-group'>
								<label>Distrito: </label>
								<br/>
                            	<input readonly value='{$uni_distrito}' type='text'  class='form-control' />
								<input name='id_distrito' value='{$uni_distrito}' type='text'  class='form-control'  />
							</div>
							 
							 <div class='form-group'row>
								<label>Nombre: </label>
								<br/>
								<input readonly value='{$uni_nombre}' type='text'  class='form-control' />
								<input name='id_nombre' value='{$uni_nombre}' type='text'  class='form-control' />
							</div>
							 
							 <div class='form-group' row>
								<label>Modalidad:</label>
								<br/>
								<input readonly value='{$uni_modalidad}' type='text'  class='form-control'  />
								<input name='id_modalidad' value='{$uni_modalidad}' type='text'  class='form-control'  />
							</div>
							 
							<div class='form-group' row>
								<label>Administración:</label>
								<br/>
								<input readonly value='{$uni_administracion}' type='text'  class='form-control' />
								<div class='col-sm-12'>
									<select name = 'necesidades_administración' class='form-control'  required>
										<option value='' selected='selected'>--- SELECCIONE ---</option>  
										<option value='ADMINISTRACION DIRECTA'>ADMINISTRACION DIRECTA</option>
										<option value='CONVENIO DE COOPERACION'>CONVENIO DE COOPERACION</option>
										<option value='INDEPENDIENTE'>INDEPENDIENTE</option>
										<option value='SIN TIPO ADMINISTRACION'>SIN TIPO ADMINISTRACION</option>
									</select>
								</div>
							</div>

							<div class='form-group row col-sm-12'>
								<label class='col-sm-7 col-form-label' >Capacidad</label>
								<div class='col-sm-4' style='display: inline-block;'>
									<input readonly value='{$uni_capaci}' type='text'  class='form-control'  />
									<input name='necesidades_capacidad' value='0'  style='margin-top: 6px;' type='number' id='idcapacidad'  min='0'>
								</div>
							</div>

							<div class='form-group row col-sm-12'>
								<label class='col-sm-7 col-form-label' for='datemin'>Mujeres</label>
								<div class='col-sm-4' style='display: inline-block;'>	
									<input readonly value='{$uni_num_hombre}' type='text'  class='form-control'  />
									<input name='necesidades_capacidad_mujeres'  value='0'  style='margin-top: 6px;' type='number' id='idMujeres'  min='0'>
								</div>
							</div>
							
							<div class='form-group row col-sm-12'>
								<label class='col-sm-7 col-form-label' for='datemin'>Hombres</label>
								<div class='col-sm-4' style='display: inline-block;'>	
									<input readonly value='{$uni_num_mujeres}' type='text'  class='form-control'  />
									<input name='necesidades_capacidad_hombres'   value='0'  style='margin-top: 6px;' type='number' id='idHombres' min='0'>
								</div>
							</div>
							<div class='form-group' row>
								<label>Estado:</label>
								<br/>
								<div class='col-sm-12'>
									<select name = 'estado' class='form-control'  required>
										<option value='0'>Inactivo</option>
										<option value='1' selected='selected'>Activo</option>
									</select>
								</div>
							</div>";


					$consultaDetalle = "SELECT * FROM `unidades_geronto_uni_detalle`WHERE `unidades_geronto_uni_detalle`.`unidet_id` = {$uni_id}";
					$resultadoDetalle = mysqli_query($coneccion,$consultaDetalle);							

					if(mysqli_num_rows($resultadoDetalle)>=0){
						while($filas2=mysqli_fetch_row($resultadoDetalle)){
							$unidet_telefono = $filas2[1];
							$unidet_nombre = $filas2[2];
							$unidet_modalidad = $filas2[3];

						$mensaje .= "
								<div class='form-group row' style='background-color: #ffffff;  border: 2px dashed rgb(228, 228, 228); padding: 12px;'>
									<label class='col-sm-4 col-form-label' style='width: 380px;'>Nombre del representante</label>
									<div class='col-sm-8'>
										<input readonly value='{$unidet_nombre}' type='text'  class='form-control'  />
										<input name='necesidades_representante' value='{$unidet_nombre}'  class='form-control' id='id_nombre_repre'  type='text' placeholder='Número del Representante'   onkeypress='validarnumero(event)' style='text-align: center;' />
									</div>
								</div>


								<div class='form-group row' style='background-color: #ffffff;  border: 2px dashed rgb(228, 228, 228); padding: 12px;'>
									<label class='col-sm-4 col-form-label' style='width: 380px;'>Número del representante</label>
									<div class='col-sm-8'>
										<input readonly value='{$unidet_telefono}' type='text'  class='form-control'  />
										<input name='necesidades_representante_numero' value='{$unidet_telefono}'  class='form-control' id='idnumeroRepresentante'  type='number' placeholder='Número del Representante'   onkeypress='validarnumero(event)' style='text-align: center;' />
									</div>
								</div>

								<div class='form-group' row>
									<label>Modalidad alterna:</label>
									<br/>
									<input readonly value='{$uni_modalidad}' type='text'  class='form-control'  />
								</div>
							 
								<div class='form-group row' style='background-color: #ffffff;  border: 2px dashed rgb(228, 228, 228); padding: 12px;'>
									<label class='col-sm-4 col-form-label'>MODALIDAD ALTERNA</label>
									<div class='col-sm-8'>
										<select class='form-control' name = 'necesidades_modalidad_alterna' required>
											<option value='' selected='selected'>--- SELECCIONE ---</option>  
											<option value='ATENCIÓN DOMICILIARIA'>ATENCIÓN DOMICILIARIA</option>
											<option value='ATENCIÓN DOMICILIARIA-PERSONAS CON DISCAPACIDAD'>ATENCIÓN DOMICILIARIA-PERSONAS CON DISCAPACIDAD</option>
											<option value='CENTRO GERONTOLÓGICOS DE ATENCIÓN DIURNA'>CENTRO GERONTOLÓGICOS DE ATENCIÓN DIURNA</option>
											<option value='CENTRO GERONTOLÓGICOS RESIDENCIALES'>CENTRO GERONTOLÓGICOS RESIDENCIALES</option>
											<option value='ESPACIOS DE SOCIALIZACIÓN Y ENCUENTRO CON ALIMENTACION'>ESPACIOS DE SOCIALIZACIÓN Y ENCUENTRO CON ALIMENTACION</option>
											<option value='ESPACIOS DE SOCIALIZACIÓN Y ENCUENTRO SIN ALIMENTACION'>ESPACIOS DE SOCIALIZACIÓN Y ENCUENTRO SIN ALIMENTACION</option>
										</select>
									</div>
								</div>";
						}
					}
			}
		}

		echo $mensaje;
	}

?>