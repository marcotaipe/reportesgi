<?php
	include_once ('assets/coneccion/conect.php');	
	if(isset($_POST['unidad'])){
		$consultar_sd = "SELECT m.mod_id,m.mod_txt_nombre FROM rcf_modalidad AS m WHERE m.mod_sts_estado=1";
		$repuesta_sd = mysqli_query($coneccion,$consultar_sd);
		while($row=mysqli_fetch_row($repuesta_sd)){
			$mod_id=$row[0];      
			$mod_txt_nombre=$row[1];
			$array_preg_res_encab[] = array($mod_id,$mod_txt_nombre);
		} 
		$byGroup=$array_preg_res_encab;
		$codigo = $_POST['unidad'];
		//filtros
		$caracteres_malos = array("<", ">", "\"", "'", "/", "<", ">", "'", "/");
		$caracteres_buenos = array("& lt;", "& gt;", "& quot;", "& #x27;", "& #x2F;", "& #060;", "& #062;", "& #039;", "& #047;");
		$codigo = str_replace($caracteres_malos, $caracteres_buenos, $codigo);
		$consulta = "SELECT * FROM `unidades_geronto_uni`WHERE `unidades_geronto_uni`.`uni_cod_siimies` = {$codigo} GROUP BY uni_cod_siimies";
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
				echo '<div class="wrapper" align="left">
					<section class="columns">
						<div class="column">
						<h5 class="text-uppercase text-left"><img src="images/aviso.png" alt="Image" class="img-fluid rounded-circle w-0 mb-0">DATOS UNIDAD</h5>
						<strong>Unidad SIIMIES: </strong>'.$uni_cod_siimies.'<br>
						<strong>Zona: </strong>'.$uni_zona.'<br>
						<strong>Distrito: </strong>'.$uni_distrito.'<br>
						<strong>Nombre: </strong>'.$uni_nombre.'<br>
						<strong>Modalidad: </strong>'.$uni_modalidad.'<br>
						<strong>Administración: </strong>'.$uni_administracion.'<br>
						<strong>Provincia: </strong>'.$uni_provincia.'<br>
						<strong>Canton: </strong>'.$uni_canton.'<br>
						</div>
					</section>';							
			}
			echo '<form action="lista_acta_unidad.php" method="post">';
			echo '<input type="hidden" name="codigo" value="'.$codigo.'"> 
				<center><input type="submit" class="boton" value="BUSCAR FICHA PARA GENERAR ACTAS"></center>
				</form>
			</div>';				
		}else{ echo "<p>Unidad no encontrada</p>"; }	
	}
?>