<?php
	include_once ('assets/coneccion/conect.php');	

	if(isset($_POST['unidad'])){
		
		$codigo = $_POST['unidad'];
		
		//filtros
		$caracteres_malos = array("<", ">", "\"", "'", "/", "<", ">", "'", "/");
		$caracteres_buenos = array("& lt;", "& gt;", "& quot;", "& #x27;", "& #x2F;", "& #060;", "& #062;", "& #039;", "& #047;");
		$codigo = str_replace($caracteres_malos, $caracteres_buenos, $codigo);
		
		$consulta = "SELECT * FROM `unidades_geronto_uni`WHERE `unidades_geronto_uni`.`uni_cod_siimies` = {$codigo} AND `unidades_geronto_uni`.`uni_modalidad` = 'CENTRO GERONTOLÓGICOS RESIDENCIALES'";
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
				$uni_capacidad = $filas[9];
				
				$consulta2 = "SELECT unidet_telefono, unidet_nombre, unidet_modalidad FROM `unidades_geronto_uni_detalle` 
				WHERE `unidet_id` = {$uni_id}
				AND `unidet_estado` = 1";
				
				$unidet_telefono = "";
				$unidet_nombre = "";
				$unidet_modalidad = "";
				
				$resultado2 = mysqli_query($coneccion,$consulta2);
				if($resultado2){
					if(mysqli_num_rows($resultado2)>=0){
						while($filas2=mysqli_fetch_row($resultado2)){
							$unidet_telefono = $filas2[0];
							$unidet_nombre = $filas2[1];
							$unidet_modalidad = $filas2[2];
						}
					}
				}
				
				$mensaje .= "<div class='form-group'>
				
								<input type='hidden' readonly required name='identifiacionUnidad' id='idunidad'  value='{$uni_id}'/>
								<label>Zona:</label>
								<br/>
								<input readonly value='Zona {$uni_zona}' type='text'  class='form-control' />
							</div>
							
							 <div class='form-group'>
								<label>Distrito: </label>
								<br/>
                            	<input readonly value='{$uni_distrito}' type='text'  class='form-control' />
							</div>
							 
							 <div class='form-group'>
								<label>Nombre: </label>
								<br/>
								<input readonly value='{$uni_nombre}' type='text'  class='form-control' />
                             </div>
							 
							 <div class='form-group'>
								<label>Modalidad:</label>
								<br/>
								<input readonly value='{$uni_modalidad}' type='text'  class='form-control'  />
                             </div>
							 
							  <div class='form-group'>
								<label>Administración:</label>
								<br/>
								<input readonly value='{$uni_administracion}' type='text'  class='form-control' />
                             </div>
							 
							 <div class='form-group'>
								<label>Responsable:</label>
								<br/>
								<input readonly value='{$unidet_nombre}' type='text'  class='form-control' />
                             </div>
							 
							  <div class='form-group'>
								<label>Teléfono:</label>
								<br/>
								<input readonly value='{$unidet_telefono}' type='text'  class='form-control' />
                             </div>
							 
							 <div class='form-group'>
								<label>Detalle de modalidad:</label>
								<br/>
								<input readonly value='{$unidet_modalidad}' type='text'  class='form-control' />
							 </div>
							 
							 <div class='form-group'>
								<label>SIIMIES-Población Adulta Mayor:</label>
								<br/>
								<input readonly value='{$uni_capacidad}' type='text'  class='form-control' />
                             </div>
							 ";

			}
			
		}else{
			$mensaje = "<p>Unidad no encontrada</p>";
		}	
		echo $mensaje;
	}

?>