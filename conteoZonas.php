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
    include_once ('assets/coneccion/conect.php');
	date_default_timezone_set("America/Guayaquil");
	$fecha = date("Y-m");
    $notificaciones=0;
    
    $busqueda1 = "SELECT count(`diu_id`) FROM `seguimiento_diario_diu` as segui INNER JOIN unidades_geronto_uni AS UNI ON UNI.uni_id = segui.`diu_datos_unidad` WHERE `diu_estado`=1 and diu_fecha like '%{$fecha}%' and UNI.uni_zona=1";
    $busqueda2 = "SELECT count(`diu_id`) FROM `seguimiento_diario_diu` as segui INNER JOIN unidades_geronto_uni AS UNI ON UNI.uni_id = segui.`diu_datos_unidad` WHERE `diu_estado`=1 and diu_fecha like '%{$fecha}%' and UNI.uni_zona=2";
    $busqueda3="SELECT count(`diu_id`) FROM `seguimiento_diario_diu` as segui INNER JOIN unidades_geronto_uni AS UNI ON UNI.uni_id = segui.`diu_datos_unidad` WHERE `diu_estado`=1 and diu_fecha like '%{$fecha}%' and UNI.uni_zona=3";
    $busqueda4="SELECT count(`diu_id`) FROM `seguimiento_diario_diu` as segui INNER JOIN unidades_geronto_uni AS UNI ON UNI.uni_id = segui.`diu_datos_unidad` WHERE `diu_estado`=1 and diu_fecha like '%{$fecha}%' and UNI.uni_zona=4";
    $busqueda5="SELECT count(`diu_id`) FROM `seguimiento_diario_diu` as segui INNER JOIN unidades_geronto_uni AS UNI ON UNI.uni_id = segui.`diu_datos_unidad` WHERE `diu_estado`=1 and diu_fecha like '%{$fecha}%' and UNI.uni_zona=5";
    $busqueda6="SELECT count(`diu_id`) FROM `seguimiento_diario_diu` as segui INNER JOIN unidades_geronto_uni AS UNI ON UNI.uni_id = segui.`diu_datos_unidad` WHERE `diu_estado`=1 and diu_fecha like '%{$fecha}%' and UNI.uni_zona=6";
    $busqueda7="SELECT count(`diu_id`) FROM `seguimiento_diario_diu` as segui INNER JOIN unidades_geronto_uni AS UNI ON UNI.uni_id = segui.`diu_datos_unidad` WHERE `diu_estado`=1 and diu_fecha like '%{$fecha}%' and UNI.uni_zona=7";
    $busqueda8="SELECT count(`diu_id`) FROM `seguimiento_diario_diu` as segui INNER JOIN unidades_geronto_uni AS UNI ON UNI.uni_id = segui.`diu_datos_unidad` WHERE `diu_estado`=1 and diu_fecha like '%{$fecha}%' and UNI.uni_zona=8";
    $busqueda9="SELECT count(`diu_id`) FROM `seguimiento_diario_diu` as segui INNER JOIN unidades_geronto_uni AS UNI ON UNI.uni_id = segui.`diu_datos_unidad` WHERE `diu_estado`=1 and diu_fecha like '%{$fecha}%' and UNI.uni_zona=9";
    
    $resultado1 = mysqli_query($coneccion,$busqueda1);
    $resultado2 = mysqli_query($coneccion,$busqueda2);
    $resultado3 = mysqli_query($coneccion,$busqueda3);
    $resultado4 = mysqli_query($coneccion,$busqueda4);
    $resultado5 = mysqli_query($coneccion,$busqueda5);
    $resultado6 = mysqli_query($coneccion,$busqueda6);
    $resultado7 = mysqli_query($coneccion,$busqueda7);
    $resultado8 = mysqli_query($coneccion,$busqueda8);
    $resultado9 = mysqli_query($coneccion,$busqueda9);

	if($resultado1){if(mysqli_num_rows($resultado1)>0){while($filas=mysqli_fetch_row($resultado1)){
        $conteo1 = $filas[0];
    }}}
    if($resultado2){if(mysqli_num_rows($resultado2)>0){while($filas=mysqli_fetch_row($resultado2)){
        $conteo2 = $filas[0];
    }}}
    if($resultado3){if(mysqli_num_rows($resultado3)>0){while($filas=mysqli_fetch_row($resultado3)){
        $conteo3 = $filas[0];
    }}}
    if($resultado4){if(mysqli_num_rows($resultado4)>0){while($filas=mysqli_fetch_row($resultado4)){
        $conteo4 = $filas[0];
    }}}
    if($resultado5){if(mysqli_num_rows($resultado5)>0){while($filas=mysqli_fetch_row($resultado5)){
        $conteo5 = $filas[0];
    }}}
    if($resultado6){if(mysqli_num_rows($resultado6)>0){while($filas=mysqli_fetch_row($resultado6)){
        $conteo6 = $filas[0];
    }}}
    if($resultado7){if(mysqli_num_rows($resultado7)>0){while($filas=mysqli_fetch_row($resultado7)){
        $conteo7 = $filas[0];
    }}}
    if($resultado8){if(mysqli_num_rows($resultado8)>0){while($filas=mysqli_fetch_row($resultado8)){
        $conteo8 = $filas[0];
    }}}
    if($resultado9){if(mysqli_num_rows($resultado9)>0){while($filas=mysqli_fetch_row($resultado9)){
        $conteo9 = $filas[0];
    }}}

?>
<?php include 'header.php';?>
        <div class="wrapper">
            <div class="container-fluid">
				<div class="row">
					<div class="page-title-box" style="background-image: url(assets/images/banerfondo.jpg);background-size: 100% 100%;width: 100%;padding: 0px 10px;margin: 10px;">
						<h4 class="mt-0 header-title" style=" border-bottom: 1px solid coral;  border-bottom: 1px solid coral; margin-bottom: 1px;  padding:10px; text-align: center;color: white">Media Actual</h4>  
					</div>
				</div>
                <div class="col-12">
                        <div class="card">
                            <div class="card-body">

                                <h4 class="mt-0 header-title">Conteo de registros a la fecha actual</h4>
                                <p class="text-muted m-b-30 font-14">Total de registros recolectados a la fecha actual.<?php echo $date; ?></p>

                                <div class="table-rep-plugin">
                                    <div class="table-responsive mb-0 b-0" data-pattern="priority-columns">
                                        <table id="tech-companies-1" class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Zonas</th>
                                                    <th data-priority="1">Zona 1</th>
                                                    <th data-priority="3">Zona 2</th>
                                                    <th data-priority="1">Zona 3</th>
                                                    <th data-priority="3">Zona 4</th>
                                                    <th data-priority="3">Zona 5</th>
                                                    <th data-priority="3">Zona 6</th>
                                                    <th data-priority="3">Zona 7</th>
                                                    <th data-priority="3">Zona 8</th>
                                                    <th data-priority="3">Zona 9</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            <tr>
                                                <th><span class="co-name">Total</span></th>
                                                <td><?php echo $conteo1; ?></td>
                                                <td><?php echo $conteo2; ?></td>
                                                <td><?php echo $conteo3; ?></td>
                                                <td><?php echo $conteo4; ?></td>
                                                <td><?php echo $conteo5; ?></td>
                                                <td><?php echo $conteo6; ?></td>
												<td><?php echo $conteo7; ?></td>
												<td><?php echo $conteo8; ?></td>
                                                <td><?php echo $conteo9; ?></td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                </div>

                            </div>
                        </div>
                    </div> <!-- end col -->
               

            </div>
        </div>

        <footer class="footer">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                       2020 © <span class="d-none d-md-inline-block"> Ministerio de Inclusión Económica y Social<i class="mdi mdi-heart text-danger"></i></span>
                    </div>
                </div>
            </div>
        </footer>
        <!-- End Footer -->

        <!-- jQuery  -->
        <script src="assets/js/jquery.min.js"></script>
        <script src="assets/js/bootstrap.bundle.min.js"></script>
        <script src="assets/js/modernizr.min.js"></script>
        <script src="assets/js/waves.js"></script>
        <script src="assets/js/jquery.slimscroll.js"></script>

        <!-- App js -->
        <script src="assets/js/app.js"></script>
 		<!-- Chart JS -->
        <script src="../plugins/chart.js/chart.min.js"></script>


    </body>
</html>