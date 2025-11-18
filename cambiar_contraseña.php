<?php 
include_once ('assets/sesiones/session.php');
include_once ('assets/coneccion/conect.php');

if(!isset($_SESSION['id_usuario'])){
    header("Location: ingreso.php"); 
    exit;
}

$message = '';
$errors = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nueva_contrasena = $_POST['nueva_contrasena'] ?? '';
    $confirmar_contrasena = $_POST['confirmar_contrasena'] ?? '';

    if (empty($nueva_contrasena) || empty($confirmar_contrasena)) {
        $errors .= " Los campos de contraseña no pueden estar vacíos. ";
    } elseif ($nueva_contrasena !== $confirmar_contrasena) {
        $errors .= " Las contraseñas no coinciden. ";
    } elseif (strlen($nueva_contrasena) < 8) {
        $errors .= " La contraseña debe tener al menos 8 caracteres. ";
    }

    if (empty($errors)) {
        include_once ('assets/coneccion/conect.php');
        $id_usuario = $_SESSION['id_usuario'];
        $nueva_contrasena = mysqli_real_escape_string($coneccion, $nueva_contrasena); 

        $actualizar_contrasena = "UPDATE `sai_seguimiento`.`usuario_reporte` 
                                  SET `re_clave` = '{$nueva_contrasena}', re_primer_inicio = '0'
                                  WHERE `re_id_usuario` = '{$id_usuario}'";

        if (mysqli_query($coneccion, $actualizar_contrasena)) {
            // Actualizar la contraseña fue exitoso, cerrar sesión
            session_start();  // Asegúrate de que la sesión esté iniciada
            session_unset();  // Limpiar todas las variables de sesión
            session_destroy(); // Destruir la sesión
            
            header("Location: ingreso.php");
            exit; // Detener el script para asegurar la redirección
        } else {
            $errors .= " Error al actualizar la contraseña. Por favor, intente nuevamente.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Cambiar Contraseña</title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <style>
        body, html {
            height: 100%;
            margin: 0;
            display: flex;
            flex-direction: column;
        }
        .footer {
            text-align: center;
            position: relative;
            bottom: 0;
            width: 100%;
            background-color: #f8f9fa; /* Fondo del footer */
            padding: 10px 0;
        }
    </style>
</head>
<body>

    <!-- Loader -->
    <div id="preloader"><div id="status"><div class="spinner"></div></div></div>

    <!-- inicio  -->
    <div class="accountbg " style="background: white;"  ></div>

    <div style=" margin: 2% auto;max-width: 460px;position: relative;">
        <div class="card">
            <div class="mini-stats mini-stats-content" style="background: linear-gradient(to right, #ffffff, #ffffff);">
                <div class="container mt-5">
                    <div class="m-t-10 text-center">
                        <img src="assets/images/logoMies1.png"  height="120" alt="logo sai"/> 
                            <h4 class="font-18 " style="font-style: italic;color: #266db9;border-bottom: 1px solid #fbf3e8;">
                            SUBSECRETARÍA DE GESTIÓN INTERGENERACIONAL
                        </h4>	
                    </div>
                    <h2 class="text-center">Cambio de contraseña inicial</h2>
                    <?php if ($message): ?>
                        <div class="alert alert-success"><?php echo $message; ?></div>
                    <?php endif; ?>
                    <?php if ($errors): ?>
                        <div class="alert alert-danger"><?php echo $errors; ?></div>
                    <?php endif; ?>
                    <form action="cambiar_contraseña.php" method="POST">
                        <div class="form-group" style="background: beige;text-align: center;">
                            <label>Debe contener: Al menos 1 dígito, una letra en mayúscula, un signo especial y mínimo 8 caracteres</label>
                            <label for="nueva_contrasena">Nueva Contraseña:</label>
                            <input type="password" class="form-control" id="nueva_contrasena" name="nueva_contrasena" 
                                placeholder="Ingrese su nueva contraseña" 
                                pattern="^(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&.])[A-Za-z\d@$!%*?&.]{8,}$" 
                                title="La contraseña debe contener al menos 1 dígito, una letra mayúscula, un signo especial y mínimo 8 caracteres" 
                                required>
                        </div>
                        <div class="form-group">
                            <label for="confirmar_contrasena">Confirmar Nueva Contraseña:</label>
                            <input type="password" class="form-control" id="confirmar_contrasena" name="confirmar_contrasena" 
                                placeholder="Confirme su nueva contraseña" 
                                pattern="^(?=.*[A-Z])(?=.*\d)(?=.*[@$.!%*?&.])[A-Za-z\d@$!%*?&.]{8,}$" 
                                title="La contraseña debe contener al menos 1 dígito, una letra mayúscula, un signo especial y mínimo 8 caracteres" 
                                required>
                        </div>
                        <button type="submit" class="btn btn-primary">Cambiar Contraseña</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
    
    <footer class="footer">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    &copy; <script>document.write(new Date().getFullYear());</script> Ministerio de Inclusión Económica y Social, SGI.<span class="d-none d-md-inline-block"></span>
                </div>
            </div>
        </div>
    </footer>
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
