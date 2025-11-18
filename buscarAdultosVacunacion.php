<?php
	include_once ('assets/coneccion/conect.php');	

	if(isset($_POST['unidad'])){
		
		$codigo = $_POST['unidad'];
		
		//filtros
		$caracteres_malos = array("<", ">", "\"", "'", "/", "<", ">", "'", "/");
		$caracteres_buenos = array("& lt;", "& gt;", "& quot;", "& #x27;", "& #x2F;", "& #060;", "& #062;", "& #039;", "& #047;");
		$codigo = str_replace($caracteres_malos, $caracteres_buenos, $codigo);
		
		$consulta = "SELECT vac_id, vac_pam_apell, vac_pam_nomb, vac_pam_cedu FROM `pam_vacunas` 
		WHERE `vac_codigo`= {$codigo}
		AND `vac_resp` = 0;";
		
		$resultado = mysqli_query($coneccion,$consulta);
		$mensaje = "";
		
		if(mysqli_num_rows($resultado)>=0){
			
			$total=mysqli_num_rows($resultado);
			$mensaje .= "<input type='hidden' readonly required name='idtotal' id='idtotal'  value='{$total}'/>";
			$i=0;
			while($filas=mysqli_fetch_row($resultado)){
				
				$vac_id = $filas[0];
				$vac_nombre = $filas[1].' '.$filas[2];
				$vac_cedula = $filas[3];
				
				$mensaje .= "<div style='background-color: #f6f6f6;padding: 10px;border: 1px solid;'>
								<div class='form-group'>
									<input type='hidden' readonly required name='idregistro_{$i}' id='idregistro'  value='{$vac_id}'/>
									<label>Persona Adulta Mayor: </label>
									<br/>
									<input readonly value='{$vac_nombre}' type='text'  class='form-control' />
								 </div>
								 
								 <div class='form-group'>
									<label>Cédula:</label>
									<br/>
									<input readonly value='{$vac_cedula}' type='text'  class='form-control' />
								 </div>
								 
								<div class='form-group'>
									<label class='col-sm-12 col-form-label'>¿La persona desea ser vacunada?</label>
									<div class='col-sm-12'>
										<select class='form-control' name = 'necesidades_prevencion_{$vac_id}'  id='seleccion_{$i}' onchange='miseleccion({$i})'>
											<option value='' selected='selected'>--- SELECCIONE ---</option>  
											<option value='1'>SI</option>
											<option value='2'>NO</option>
											<option value='3'>Ya fue vacunado 1ra dosis</option>
											<option value='4'>Ya fue vacunado 2da dosis</option>
											<option value='5'>Recibio esquema completo (1RA Y 2DA DOSIS)</option>
										</select>
									</div>
								</div>
								
								
								<div class='form-group'>
									<label class='col-sm-12 col-form-label'>¿Quiere que el mies le registre en la plataforma PLAN vacunación?</label>
									<div class='col-sm-12'>
										<select class='form-control' id='mies_{$i}' name = 'necesidades_vacunacion_{$vac_id}'>
											<option value='' selected='selected'>--- SELECCIONE ---</option>  
											<option value='1'>SI</option>
											<option value='0'>NO</option>
										</select>
									</div>
								</div>

								<label class='col-sm-12 col-form-label'> *Campo Obligatorio requerido por el MIES y MSP, no poner ceros, autoridades revisaran la información</label>
								<label class='col-sm-12 col-form-label'> *Autoridades filtraran campo por campo, no llenar zeros</label>
								<div class='form-group'>
									<label class='col-sm-12 col-form-label'>Ingrese número de contacto </label>
									<div class='col-sm-12'>
										<input type='text' id='telefono1_{$i}' name = 'necesidades_telefono1_{$vac_id}' value='' type='text'  class='form-control' />
									</div>
								</div>
								<div class='form-group'>
									<label class='col-sm-12 col-form-label'>Ingrese número de contacto representante</label>
									<div class='col-sm-12'>
										<input  type='text' id='telefono2_{$i}' name = 'necesidades_telefono2_{$vac_id}' value='' type='text'  class='form-control' />
									</div>
								</div>
								
							</div>
							 ";
				$i++;
			}
			
		}else{
			$mensaje = "<p>Unidad no encontrada</p>";
		}	
		echo $mensaje;
	}

?>