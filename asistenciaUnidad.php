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
    $notificaciones=0;
	include_once ('assets/coneccion/conect.php');
    date_default_timezone_set("America/Guayaquil");
    $fecha=date('Y-m-d');

    $identifiacionUnidad = $_POST['identifiacionUnidad'];
    $busqueda = "SELECT 
                `14_id`,
                `14_unidad_id`,
                `14_fecharegistro`, 
                `14_hora_registro`, 
                `14_cedula`,
                `14_nombre`,
                `14_lunes`,
                `14_martes`,
                `14_miercoles`,
                `14_jueves`,
                `14_viernes`
                FROM `ficha14`
                WHERE `14_unidad_id`={$identifiacionUnidad}
                AND  WEEK(NOW(),1) = WEEK('{$fecha}',1) 
                AND `14_estado`=1";
    $resultado = mysqli_query($coneccion,$busqueda);
?>
<?php include 'header.php';?>
        <div class="wrapper">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body" style="text-align: center;">
                                <h4 class="mt-0 header-title" style="text-align: center;">Registros encontrados a la unidad</h4>
                                <div class="table-responsive mt-4">
                                    <table class="table table-hover mb-0" style="font-size: 9px;">
                                        <thead>
                                            <tr>
                                                <th>Deshabilitar</th>
												<th>Fecha</th>
												<th>Hora</th>
                                                <th>Cédula Adulto mayor</th>
                                                <th>Nombre Adulto mayor</th>
                                                <th>Lunes</th>
                                                <th>Martes</th>
                                                <th>Miercoles</th>
                                                <th>Jueves</th>
                                                <th>Viernes</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                if($resultado){
                                                    if(mysqli_num_rows($resultado)>0){
                                                        while ($row=mysqli_fetch_row($resultado)) {
                                                            echo"<tr>";
                                                                echo"<td>
                                                                    <form  action='formularioDeshabilitarAsistencia.php' method='post' >
                                                                        <input type='hidden' name='id' value='{$row[0]}' />
                                                                        <button type='submit' class='btn btn-info waves-effect waves-light' style='font-size: 10px;'>
                                                                            Haz click aquí. 
                                                                        </button>
                                                                    </form>
                                                                </td>";
                                                                echo"<td>{$row[2]}</td>";	
                                                                echo"<td>{$row[3]}</td>";
                                                                echo"<td>{$row[4]}</td>";
                                                                echo"<td>{$row[5]}</td>";

                                                                echo"<td>";
                                                                    if($row[6]==1){
                                                                        echo "Asistio";
                                                                    }
                                                                echo"</td>";

                                                                echo"<td>";
                                                                    if($row[7]==1){
                                                                        echo "Asistio";
                                                                    }
                                                                echo"</td>";

                                                                echo"<td>";
                                                                    if($row[8]==1){
                                                                        echo "Asistio";
                                                                    }
                                                                echo"</td>";

                                                                echo"<td>";
                                                                    if($row[9]==1){
                                                                        echo "Asistio";
                                                                    }
                                                                echo"</td>";

                                                                echo"<td>";
                                                                    if($row[10]==1){
                                                                        echo "Asistio";
                                                                    }
                                                                echo"</td>";																
                                                            echo"</tr>";
                                                        }
                                                    }
                                                }

                                            ?>
                                        </tbody>
                                    </table>

                                    <button class="btn btn-warning waves-effect waves-light">
                                        <a href='fichasMenu.php'>Volver</a>
                                    </button>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> 
        </div>
        <!-- end wrapper -->


        <footer class="footer">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                       © 2020 Ministerio de Inclusión Social.
                    </div>
                </div>
            </div>
        </footer>

        <!-- jQuery  -->
        <script src="assets/js/jquery.min.js"></script>
        <script src="assets/js/bootstrap.bundle.min.js"></script>
        <script src="assets/js/modernizr.min.js"></script>
        <script src="assets/js/waves.js"></script>
        <script src="assets/js/jquery.slimscroll.js"></script>

        <script src="../plugins/peity-chart/jquery.peity.min.js"></script>

        <!--Morris Chart-->
        <script src="../plugins/morris/morris.min.js"></script>
        <script src="../plugins/raphael/raphael-min.js"></script>
		
		
        <!-- App js -->
        <script src="assets/js/app.js"></script>

    </body>
</html>
