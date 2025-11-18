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
			$rol = $_SESSION['rol'];
	}else{
		header("Location:ingreso.php");
		exit;
	}	
	include_once ('assets/coneccion/conect.php');
    date_default_timezone_set("America/Guayaquil"); 

    $fecha = date("Y-m-d");

?>

<?php include 'header.php';?>

    <div class="wrapper">
		<?php echo include("menuItems.php"); ?>
			
      
    <div class="container">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-body">

						<h4 class="mt-0 header-title">Documentos almancenados en el sitema .</h4>
						
						<?php
							
							if($rol==0){
								echo "<div class='form-group row'>
									<div class='col-md-6 col-xl-6'>
										<div class='card text-center'>
											<div class='card-header bg-transparent border-bottom'></div>
											<div class='card-body'>
												<h5 class='card-title'>Agregar Documento</h5>
												<p class='card-text text-muted'>Documento para comunicaciones.</p>
												<a href='formularioSubirDocumento.php' class='btn btn-dark'>Agregar</a>
											</div>
										</div>                                                                 
									</div>                         
								</div>";
							}
								
						?>

						<table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
							<thead>
							<tr>
								<th>Fecha</th>
								<th>Enlace</th>
								<th>Estado</th>
								<th>Distribuición</th>
								<?php 
									if($rol==0){
										echo "<th>Inhabilitado</th>";
									}
								?>
							</tr>
							</thead>
							<tbody>
							<?php
								$busquedaRegistros = "SELECT * FROM `documentacion_usuario` WHERE `usu_doc_estado`=1";
								
								$resultado = mysqli_query($coneccion,$busquedaRegistros);
								if($resultado){
									if(mysqli_num_rows($resultado)>0){
										echo "<tr>";
										while ($row=mysqli_fetch_row($resultado)) {
											echo "<td>{$row[5]}</td>";//fecha
											echo "<td>{$row[3]}</td>";//nombre
											echo "<td>{$row[6]}</td>";//estado
											echo "<td>{$row[4]}</td>";//distribuido
											if($rol==0){
												echo "<td>
														<button type='button' class='btn btn-outline-dark waves-effect waves-light'>Eliminar</button>
													</td>";
											}
										}
										echo "</tr>";
									}
								}else{
									echo "<tr>";
										echo "<td></td>";
										echo "<td></td>";
										echo "<td></td>";
										echo "<td></td>";
										echo "<td></td>";
									echo "</tr>";
								}
								?>
							</tbody>
						</table>

					</div>
				</div>
			</div> <!-- end col -->
		</div> <!-- end row -->        
    </div><!--container-->    

           
    <footer class="footer">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                       © 2020 Ministerio de Inclusión Social. <span class="d-none d-md-inline-block"></span>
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
        <!-- Parsley js -->
        <script src="../plugins/parsleyjs/parsley.min.js"></script>
        <!-- App js -->
        <script src="assets/js/app.js"></script>
        <script>
            $(document).ready(function() {
                $('form').parsley();
            });
        </script>
    </body>
</html>
