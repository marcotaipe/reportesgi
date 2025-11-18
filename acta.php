<?php 
	include_once ('assets/sesiones/session.php');
	if (isset($_GET['logout']) && $_GET['logout'] == 1) {
		$message = "You are now logged out.";
		$_SESSION = array();
		session_destroy();		
		header("Location:ingreso.php");
		exit;
	}else if(isset($_SESSION['id_usuario'])){
			$id_usuario = $_SESSION['id_usuario'];
			$cedula = $_SESSION['cedula'];
			$id_zona = $_SESSION['id_zona'];
			$nombre = $_SESSION['nombre'];            
	}else{
		header("Location:ingreso.php");
		exit;
	}
    $dias = array("Domingo", "Lunes", "Martes", "Miercoles", "Jueves", "Viernes", "Sábado");
    $meses = array("Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre");    
    include_once ('assets/coneccion/conect.php');
	$consultar_sd= "SELECT uni_nombre from `sai_seguimiento`.`unidades_geronto_uni` as `u` where `u`.`uni_id`='8'";
	$repuesta_sd= mysqli_query($coneccion,$consultar_sd);
	while($row=mysqli_fetch_row($repuesta_sd)){ $mostrar=$row[0]; } 
	//$mostrar = substr($mostrar, 0, -11);
    $uni_cod_siimies=$_SESSION['$uni_cod_siimies'];
    $uni_cod_siimies;
	date_default_timezone_set('America/Guayaquil');
    $fecha_act = date("Y-n-j H:i");
    $fecha = preg_split("/[\s-]/", $fecha_act);
    $anio = $fecha[0];
    $mes = $fecha[1];
    $dia = $fecha[2];
    $hora = $fecha[3];
    if($mes==1){
        $mes = 'Enero';
        }elseif($mes==2){
            $mes = 'Febrero';
        }elseif($mes==3){
            $mes = 'Marzo';
        }elseif($mes==4){
            $mes = 'Abril';
        }elseif($mes==5){
            $mes = 'Mayo';
        }elseif($mes==6){
            $mes = 'Junio';
        }elseif($mes==7){
            $mes = 'Julio';
        }elseif($mes==8){
            $mes = 'Agosto';
        }elseif($mes==9){
            $mes = 'Septiembre';
        }elseif($mes==10){
            $mes = 'Octubre';
        }elseif($mes==11){
            $mes = 'Noviembre';
        }elseif($mes==12){
            $mes = 'Diciembre';
    }
    $fechats = strtotime($fecha); 
    switch (date('w', $fechats)){ 
        case 0: $dia_nombre = "Domingo"; break; 
        case 1: $dia_nombre = "Lunes"; break; 
        case 2: $dia_nombre = "Martes"; break; 
        case 3: $dia_nombre = "Miércoles"; break; 
        case 4: $dia_nombre = "Jueves"; break; 
        case 5: $dia_nombre = "Viernes"; break; 
        case 6: $dia_nombre = "Sabado"; break; 
    } 

	$consulta = "SELECT * FROM `unidades_geronto_uni`WHERE `unidades_geronto_uni`.`uni_cod_siimies` = {$_POST['codigo']}";
	$resultado = mysqli_query($coneccion,$consulta);								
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
	}

	$consulta1 = "SELECT * FROM `unidades_geronto_uni`WHERE `unidades_geronto_uni`.`uni_cod_siimies` = {$_POST['codigo']}";
	$resultado = mysqli_query($coneccion,$consulta1);								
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
	}
	//consultas para llamar las observaciones de cada bloque de preguntas
	$consulta1 = "SELECT `o`.`ficd_txt_respuesta`
              FROM `sai_seguimiento`.`rcf_ficha_rconsejeriaf_detalle` AS `o` 
              INNER JOIN `sai_seguimiento`.`rcf_ficha_rconsejeriaf` AS `u` ON `o`.`blp_id` = `u`.`blp_id` 
              INNER JOIN `sai_seguimiento`.`unidades_geronto_uni` AS `m` ON `u`.`uni_id` = `m`.`uni_cod_siimies` 
              WHERE `m`.`uni_cod_siimies` = '{$_POST['codigo']}' AND `o`.`pre_id` = '4' 
              ORDER BY `o`.`ficd_id` DESC LIMIT 1";
	$resultado1 = mysqli_query($coneccion, $consulta1);
	while ($fila = mysqli_fetch_assoc($resultado1)) {
	$ficd_txt_respuesta1 = $fila['ficd_txt_respuesta'];    
}
	$consulta2 = "SELECT `o`.`ficd_txt_respuesta`
              FROM `sai_seguimiento`.`rcf_ficha_rconsejeriaf_detalle` AS `o` 
              INNER JOIN `sai_seguimiento`.`rcf_ficha_rconsejeriaf` AS `u` ON `o`.`blp_id` = `u`.`blp_id` 
              INNER JOIN `sai_seguimiento`.`unidades_geronto_uni` AS `m` ON `u`.`uni_id` = `m`.`uni_cod_siimies` 
              WHERE `m`.`uni_cod_siimies` = '{$_POST['codigo']}' AND `o`.`pre_id` = '75' 
              ORDER BY `o`.`ficd_id` DESC LIMIT 1";
	$resultado2 = mysqli_query($coneccion, $consulta2);
	while ($fila = mysqli_fetch_assoc($resultado2)) {
    $ficd_txt_respuesta2 = $fila['ficd_txt_respuesta'];   
}
	$consulta3 = "SELECT `o`.`ficd_txt_respuesta`
              FROM `sai_seguimiento`.`rcf_ficha_rconsejeriaf_detalle` AS `o` 
              INNER JOIN `sai_seguimiento`.`rcf_ficha_rconsejeriaf` AS `u` ON `o`.`blp_id` = `u`.`blp_id` 
              INNER JOIN `sai_seguimiento`.`unidades_geronto_uni` AS `m` ON `u`.`uni_id` = `m`.`uni_cod_siimies` 
              WHERE `m`.`uni_cod_siimies` = '{$_POST['codigo']}' AND `o`.`pre_id` = '86' 
              ORDER BY `o`.`ficd_id` DESC LIMIT 1";
	$resultado3 = mysqli_query($coneccion, $consulta3);
	while ($fila = mysqli_fetch_assoc($resultado3)) {
    $ficd_txt_respuesta3 = $fila['ficd_txt_respuesta'];   
}
$consulta4 = "SELECT `o`.`ficd_txt_respuesta`
              FROM `sai_seguimiento`.`rcf_ficha_rconsejeriaf_detalle` AS `o` 
              INNER JOIN `sai_seguimiento`.`rcf_ficha_rconsejeriaf` AS `u` ON `o`.`blp_id` = `u`.`blp_id` 
              INNER JOIN `sai_seguimiento`.`unidades_geronto_uni` AS `m` ON `u`.`uni_id` = `m`.`uni_cod_siimies` 
              WHERE `m`.`uni_cod_siimies` = '{$_POST['codigo']}' AND `o`.`pre_id` = '127' 
              ORDER BY `o`.`ficd_id` DESC LIMIT 1";
	$resultado4 = mysqli_query($coneccion, $consulta4);
	while ($fila = mysqli_fetch_assoc($resultado4)) {
    $ficd_txt_respuesta4 = $fila['ficd_txt_respuesta'];   
}
$consulta5 = "SELECT `o`.`ficd_txt_respuesta`
              FROM `sai_seguimiento`.`rcf_ficha_rconsejeriaf_detalle` AS `o` 
              INNER JOIN `sai_seguimiento`.`rcf_ficha_rconsejeriaf` AS `u` ON `o`.`blp_id` = `u`.`blp_id` 
              INNER JOIN `sai_seguimiento`.`unidades_geronto_uni` AS `m` ON `u`.`uni_id` = `m`.`uni_cod_siimies` 
              WHERE `m`.`uni_cod_siimies` = '{$_POST['codigo']}' AND `o`.`pre_id` = '135' 
              ORDER BY `o`.`ficd_id` DESC LIMIT 1";
	$resultado5 = mysqli_query($coneccion, $consulta5);
	while ($fila = mysqli_fetch_assoc($resultado5)) {
    $ficd_txt_respuesta5 = $fila['ficd_txt_respuesta'];   
}
?>
	<?php include 'header.php';?>
	<!-- Estilo para ocultar el botón imprimir-->
	<style>
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
	</form>
	    <div class="wrapper">
            <div class="container-fluid">
                <div style="background: white;padding: 10px;">
					<div class="col-md-12" >	
						<!--<form  action="p_datos_visitasNUEVO.php" method="post" >-->
						<form>
							<!-- Agregar imagen -->
							
							<img src="assets/images/encabezadoA4.jpg" alt="Logo" style="position: absolute; top: 2px; left: 2px; width: 1250px; height: 150px; opacity: 0.5;">

							<div class="card-body">											
								<h2 style="text-align: center;"><strong><br><br>ACTA DE COMPROMISO </strong></h2><br />
								<h4 style="text-align: center;"><strong>ENTRE LOS TÉCNICOS DEL MIES, DIRECTOR DISTRITAL <br>
								Y COORDINADOR DE LA UNIDAD DE ATENCIÓN <br>Y CUIDADO PARA PERSONAS ADULTAS MAYORES</strong></h4><br />
								

								<p><br />En la ciudad de <input type="text" pattern="[A-Za-z0-9-Ññ ]{1,500}" placeholder="Ingrese la cuidad" required>, 
								Provincia <input type="text" pattern="[A-Za-z0-9-Ññ ]{1,500}" placeholder="Ingrese la provincia" required>,
								en la Unidad de Atención <?php echo $uni_cod_siimies; ?> <?php echo $uni_nombre; ?>
								Modalidad <?php echo $uni_modalidad; ?>
								ubicada en <input type="text" pattern="[A-Za-z0-9-Ññ ]{1,500}" placeholder="Ingrese la dirección" required>, 
								siendo el día <input type="text" pattern="[A-Za-z0-9-Ññ ]{1,500}" placeholder="Ingrese la fecha" required>, las partes comparecen a la firma de la presente Acta de compromisos al tenor de las siguientes cláusulas:</p>
								<p><br /><strong>PRIMERA</strong>:</p>
								<p style="text-align: justify;"><em><strong>COMPARECIENTES</strong></em>: Comparecen a la celebración de la presente Acta de compromiso, por un lado, el Analista Nacional, como responsable de la evaluación y seguimiento del servicios de Adulto mayor, de la Zona <?php echo $uni_zona; ?>; por el otro, el Analista Distrital, encargado del seguimiento de los servicios de la Unidad de Atención "<em><?php echo $uni_cod_siimies; ?> <?php echo $uni_nombre; ?></em>"; el Coordinador/a de la Unidad de Atención <em><?php echo $uni_cod_siimies; ?> <?php echo $uni_nombre; ?></em>, y el Director Distrital de la <?php echo $uni_distrito; ?>.</p>
								<p><br /><strong>SEGUNDA</strong>:</p>
								<p style="text-align: justify;"><strong><em>ANTECEDENTES</em></strong>: Con la finalidad de dar cumplimiento a lo estipulado en la Constitución, Ley Orgánica del Adulto Mayor y su Reglamento, las Normas Técnicas para la Implementación y Prestación de Servicios de atención y cuidado para personas adultas mayores; la Subsecretaria de Gestión Intergeneracional y su Dirección de Población Adulta Mayor; a través de su personal Técnico, dando seguimiento a la implementación de la calidad y servicios de la Atención a las Personas Adultas mayores, procedió a la aplicación de la ficha de avaluación y seguimiento en la Unidad de Atención <?php echo $uni_cod_siimies; ?> <?php echo $uni_nombre; ?> modalidad <?php echo $uni_modalidad; ?>; en donde se evalúo, los indicadores de : Gestión Administrativa; Gestión de la Documentación; Espacio físico, equipamiento y limpieza; Ambientes seguros y protectores- características físicas; Gestión de riesgos, emergencias y seguridad; Talento humano; Protocolos y programas; Atención centrada al usuario; Alimentación y Nutrición; Formación y Capacitación; Plan de Mejoras; Satisfacción del Usurario Interno y Externo; establecidas en las Normas Técnicas para la Implementación y Prestación de Servicios de atención y cuidado para personas adultas mayores.</p>
								<p><br /><strong>TERCERA</strong>:</p>
								<p style="text-align: justify;"><strong><em>COMPROMISOS DE LAS PARTES</em></strong>: Con estos antecedentes, las partes se comprometen a lo siguiente:</p>
								
								<p><br /><strong><em>PLAN DE MEJORAS</em></strong> </br><?php echo $ficd_txt_respuesta1; ?> <br>Plazo <input type="text" pattern="[A-Za-z0-9-Ññ ]{1,5}" placeholder="plazo" required> días</p>
								<p><br /><strong><em>INFRAESTRUCTURA, AMBIENTES SEGUROS Y ACCESIBLES</em></strong> </br><?php echo $ficd_txt_respuesta2; ?> <br>Plazo <input type="text" pattern="[A-Za-z0-9-Ññ ]{1,5}" placeholder="plazo" required> días</p>
								<p><br /><strong><em>SALUD PREVENTIVA, ALIMENTACION, NUTRICION Y SERVICIO</em></strong> </br><?php echo $ficd_txt_respuesta3; ?> <br>Plazo <input type="text" pattern="[A-Za-z0-9-Ññ ]{1,5}" placeholder="plazo" required> días</p>
								<p><br /><strong><em>GESTION ADMINISTRATIVA, PARTICIPACION FAMILIAR Y COMUNITARIA, PROCESO SOCIO-EDUCATIVO Y TALENTO HUMANO</em></strong> </br><?php echo $ficd_txt_respuesta4; ?> <br>Plazo <input type="text" pattern="[A-Za-z0-9-Ññ ]{1,5}" placeholder="plazo" required> días</p>
								<p><br /><strong><em>COORDINACION INTRA E INTER INSTITUCIONAL Y OTRAS ALERTAS</em></strong> </br><?php echo $ficd_txt_respuesta5; ?> <br>Plazo <input type="text" pattern="[A-Za-z0-9-Ññ ]{1,5}"  placeholder="plazo" required> días</p>

								<p><br /><strong>CUARTA</strong>:</p>
								<p style="text-align: justify;"><strong><em>OBLIGATORIEDAD Y PLAZO DE CUMPLIMIENTO</em></strong>: Los acuerdos anteriormente descritos son de cumplimiento obligatorio para las partes, por lo que se comprometen a cumplirlos en un Plazo de <input type="text" pattern="[A-Za-z0-9-Ññ ]{1,5}" placeholder="Ingrese el plazo" required> días, contados a partir de la suscripción de la presente Acta.</p>
								<p><br /><strong>QUINTA</strong>:</p>
								<p style="text-align: justify;"><strong><em>INCLUMPLIMIENTO</em></strong>: En caso de incumplimiento de cualquiera de las partes, por tratarse de la atención de un grupo considerado Prioritario por la Constitución, se someterán a las normas establecidas para el efecto, en la LOSEP, Código de Trabajo, Código Civil, COIP y demás normas complementarias que puedan aplicarse al caso. Las partes manifiestan que están de acuerdo con las cláusulas anteriormente descritas, por lo que firman por triplicado al pie del presente documento.</p>
								<!-- ********************************************************* -->
								<p><br /><strong>SEXTA</strong>:</p>
								<p>OBSERVACIONES:<textarea name="observaciones" pattern="[A-Za-z0-9-Ññ ]{1,500}" placeholder="Ingrese las observaciones de existir"  
										style="width: 100%; height: 100px; resize: vertical;"></textarea></p>
								<!-- ********************************************************* -->
								<h5 style="text-align: center;"><strong>FIRMAS DE RESPONSABILIDAD</strong></h5><br />
								
								<center>
								<TABLE BORDER WIDTH="80%" HEIGHT="75%">
									<TR colspan="4" ALIGN="center" height="48">
										<TH WIDTH="50%"><strong>Funcionario</TH>
										<TH WIDTH="50%"><strong>Firma</TH>
									</TR>
									<TR colspan="4" height="80">
										<TD><strong>DIRECTOR DISTRITAL: </strong> <i onclick="enable(director)" ></i><input type="text" pattern="[A-Za-z0-9-Ññ ]{1,500}" name="director" id="director" class="col-sm-8" placeholder="Ingrese el nombre" ></TD>
										<TD></TD>
									</TR>
									<TR colspan="4" height="80">
										<TD><strong>COORDINADOR DE LA UNIDAD: </strong><i onclick="enable(coordinador)"></i><input type="text" pattern="[A-Za-z0-9-Ññ ]{1,500}" name="coordinador" id="coordinador" class="col-sm-8" placeholder="Ingrese el nombre" ></TD>
										<TD></TD>
									</TR>
									<TR colspan="4" height="80">
										<TD><strong>ANALISTA NACIONAL: </strong><?php echo $nombre; ?></TD>
										<TD></TD>
									</TR>
									<TR colspan="4" height="80">
										<TD><strong>ANALISTA DISTRITAL: <i onclick="enable(analista)"></i><input type="text" pattern="[A-Za-z0-9-Ññ ]{1,500}" name="analista" id="analista" class="col-sm-8" placeholder="Ingrese el nombre" required></strong></TD>
										<TD></TD>
									</TR>
								</TABLE>
								</center>
							</div>
							<div class="d-grid gap-2 d-md-flex justify-content-md-end">
								<button class="btn btn-primary me-md-2 no-print" type="button" id="button_print"><i class="fas fa-print"></i> Imprimir</button>
							</div>
							<input type="hidden" name="uni_canton" value=<?php echo $uni_canton ?>>								
							<input type="hidden" name="uni_provincia" value=<?php echo $uni_provincia ?>>
							<input type="hidden" name="uni_cod_siimies" value=<?php echo $uni_cod_siimies ?>>
							<input type="hidden" name="uni_nombre" value=<?php echo $uni_nombre ?>>
							<input type="hidden" name="uni_modalidad" value=<?php echo $uni_modalidad ?>>
							<input type="hidden" name="uni_zona" value=<?php echo $uni_zona ?>>
							<input type="hidden" name="uni_distrito" value=<?php echo $uni_distrito ?>>
						</form>
					</div>
                </div>  
            </div>
        </div>

        <footer class="footer">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
					&copy; <script>document.write(new Date().getFullYear());</script> Ministerio de Inclusión Económica y Social, SGI. <span class="d-none d-md-inline-block"> -<img src="assets/images/logo.png" class="ml-2" height="32" alt=""/></span>
                    </div>
                </div>
            </div>
        </footer>
		
        <script src="assets/js/jquery.min.js"></script>
        <script src="assets/js/bootstrap.bundle.min.js"></script>
        <script src="assets/js/modernizr.min.js"></script>
        <script src="assets/js/waves.js"></script>
        <script src="assets/js/jquery.slimscroll.js"></script>
        <script src="../plugins/parsleyjs/parsley.min.js"></script>
        <script src="assets/js/app.js"></script>
		<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous">            		
		<script> // permite imprimir
			document.getElementById('button_print').addEventListener('click', function () {
				window.print();
			});
		</script>
		<script>
			function enable(elemento){
				elemento.disabled = false;          	
			}
		</script>

        <script>
            $(document).ready(function() {
                $('form').parsley();
            });
        </script>
		
		<script>	
			$(document).ready(function() {
				$("#resultadoCodigo").html('<p>Resultado Búsqueda</p>');
			});
			function buscarCedula() {
				var cedula = $("input#busquedaCedula").val();
				var timer;
				if(timer != null) {
					clearTimeout(timer);
				};
				var longitudchar = cedula.length;
				if(longitudchar>=10){
					timer = setTimeout(function() {
						if (cedula != "") {
							//donde, variables, resultado
							$.post("buscarCedulaUsuarioFTC.php", {identificate: cedula}, function(resultado){
								//console.log(resultado);
								if(resultado!=null && resultado.length>0){
									$("#resultadoCedula").html(resultado);
									if(resultado.length<106){
										document.getElementById("busquedaCedula").value = '';
									}
								}
							});
						} else {
							$("#resultadoCedula").html('<p>Resultado Búsqueda</p>');
						};
					}, 2000);
				};
			}

			[]
			
			function validartutor() {
				var element = document.getElementById('idrol');
				var rol = $("input#idrol").val();
				var longitudchar = rol.length;
				if(longitudchar>=1){
					element.value = element.value.replace(/[^1-4]+/, '');
				}
			}

			function validarzona() {
				var element = document.getElementById('idzona');
				var zona = $("input#idzona").val();
				var longitudchar = zona.length;
				if(longitudchar>=1){
					element.value = element.value.replace(/[^1-9]+/, '');
				}
			}

		</script>
    </body>
</html>