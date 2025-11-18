<?php
	include_once ('assets/coneccion/conect.php');	
	if(isset($_POST['unidad'])){
		$codigo = $_POST['unidad'];
		//filtros
		$caracteres_malos = array("<", ">", "\"", "'", "/", "<", ">", "'", "/");
		$caracteres_buenos = array("& lt;", "& gt;", "& quot;", "& #x27;", "& #x2F;", "& #060;", "& #062;", "& #039;", "& #047;");
		$codigo = str_replace($caracteres_malos, $caracteres_buenos, $codigo);
		$consulta = "SELECT * FROM `unidades_geronto_uni`WHERE `unidades_geronto_uni`.`uni_cod_siimies` = {$codigo}";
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
				$uni_provincia = $filas[11];
				$uni_canton = $filas[12];
				
				$mensaje .= "<div class='form-group'>
				
								<input type='hidden' readonly required name='identifiacionUnidad' id='idunidad'  value=' {$uni_id}'/>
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
								<label>Provincia:</label>
								<br/>
								<input readonly value='{$uni_provincia}' type='text'  class='form-control' />
                             </div>
							 
							 <div class='form-group'>
								<label>Canton:</label>
								<br/>
								<input readonly value='{$uni_canton}' type='text'  class='form-control' />
                             </div>
							 ";
			}
			
		}else{
			$mensaje = "<p>Unidad no encontrada</p>";
		}	
		echo $mensaje;
	}

?>