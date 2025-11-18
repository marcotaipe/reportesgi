<?php
	include_once ('assets/coneccion/conectMies.php');	
    $mensaje  = "";
    $cedula = $_POST['identificate'];
	//filtros
	$caracteres_malos = array("<", ">", "\"", "'", "/", "<", ">", "'", "/");
	$caracteres_buenos = array("& lt;", "& gt;", "& quot;", "& #x27;", "& #x2F;", "& #060;", "& #062;", "& #039;", "& #047;");
	$cedula = str_replace($caracteres_malos, $caracteres_buenos, $cedula);

    
    $vistaConsulta="SELECT DISTINCT * FROM [MiesVulnerabilidad].[mies].[tabla_reporte_Vulnerabilidad_AM] WHERE [NÚMERO DE DOCUMENTO Persona Adulta Mayor]='{$cedula}'";
    $resultado_consulta = sqlsrv_query($conMies, $vistaConsulta);

    if($resultado_consulta){
        while($row = sqlsrv_fetch_array($resultado_consulta,SQLSRV_FETCH_ASSOC)){
           
            $adulto_nombre = $row['APELLIDOS NOMBRES Persona Adulta Mayor'];
            $adulto_cedula = $row['NÚMERO DE DOCUMENTO Persona Adulta Mayor'];
            $adulto_cedula = preg_replace('/\s/', '', $adulto_cedula);

            $zona = $row['ZONA']; 
            $zona = trim($zona);

            $provincia = $row['PROVINCIA'];
            $provincia = trim($provincia);

            $canton = $row['CANTÓN'];
            $canton = trim($canton);

            $parroquia = $row['PARROQUIA']; 
            $parroquia = trim($parroquia);

            $barrio = $row['REFERENCIA UBICACION DE LA VIVIENDA'];
            $barrio = trim($barrio);

            $callePrincipal = $row['CALLE PRINCIPAL'];
            $callePrincipal = trim($callePrincipal);

            $calleSecundaria = $row['CALLE SECUNDARIA'];
            $calleSecundaria = trim($calleSecundaria);

            $telefonoPam = $row['TELÉFONO CONTACTO Persona Adulta Mayor'];
            $telefonoPam = trim($telefonoPam);

            $celularPAM = $row['CELULAR CONTACTO Persona Adulta Mayor']; 
            $celularPAM = trim($celularPAM);

            $referenciaRecinto = $row['REFERENCIA RECINTO']; 
            $referenciaRecinto = trim($referenciaRecinto);

            $ubicacionVivienda = $row['REFERENCIA UBICACION DE LA VIVIENDA'];

            $latitud = $row['LATITUD'];
            $longitud = $row['LONGITUD'];

            $mensaje .= "<div class='form-group'>
							<label class='col-sm-4 col-form-label' style='color: #3f1feb;'>1.- Datos  del usuario</label>
                            <br/>
                            <div class='form-group'>
                                <input type='hidden' readonly required name='nombreAutomatica' id='idnombreadulto'  value='{$adulto_nombre}'/>
                                <label>Nombre:</label>
                                <br/>
                                <input readonly value='{$adulto_nombre}' type='text'  class='form-control'  style='text-align: center;' />
                            </div>
                            <div class='form-group'>
                                <input type='hidden' readonly required name='cedulaAutomatica' id='idcedulaAutomatica'  value='{$adulto_cedula}'/>
                                <label>Nombre:</label>
                                <br/>
                                <input readonly value='{$adulto_cedula}' type='text'  class='form-control'  style='text-align: center;' />
                            </div>

                            
							<div class='form-group'>
								<input type='hidden' readonly required name='zona' id='idzona'  value='{$zona}'/>
								<label>Zona:</label>
								<br/>
								<input readonly value='{$zona}' type='text'  class='form-control'  style='text-align: center;' />
							</div> 
							<div class='form-group'>
								<input type='hidden' readonly required name='provincia' id='idprovincia'  value='{$provincia}'/>
								<label>Provincia:</label>
								<br/>
								<input readonly value='{$provincia}' type='text'  class='form-control'  style='text-align: center;' />
                            </div> 
                             
							<div class='form-group'>
								<input type='hidden' readonly required name='canton' id='idcanton'  value='{$canton}'/>
								<label>Cantón:</label>
								<br/>
								<input readonly value='{$canton}' type='text'  class='form-control'  style='text-align: center;' />
                            </div> 
                            
                            <div class='form-group'>
                                <input type='hidden' readonly required name='parroquia' id='idparroquia'  value='{$parroquia}'/>
                                <label>Parroquia:</label>
                                <br/>
                                <input readonly value='{$parroquia}' type='text'  class='form-control'  style='text-align: center;' />
                            </div> 

                            <div class='form-group'>
                                <input type='hidden' readonly required name='parroquia' id='idparroquia'  value='{$parroquia}'/>
                                <label>Barrio:</label>
                                <br/>
                                <input readonly value='{$barrio}' type='text'  class='form-control'  style='text-align: center;' />
                            </div>
                             
							<div class='form-group'>
								<input type='hidden' readonly required name='callePrincipal' id='idcallePrincipal'  value='{$callePrincipal}'/>
								<label>Calle Principal:</label>
								<br/>
								<input readonly value='{$callePrincipal}' type='text'  class='form-control'  style='text-align: center;' />
                            </div> 
                            
                            <div class='form-group'>
                                <input type='hidden' readonly required name='calleSecundaria' id='idcalleSecundaria'  value='{$calleSecundaria}'/>
                                <label>Calle Secundaria:</label>
                                <br/>
                                <input readonly value='{$calleSecundaria}' type='text'  class='form-control'  style='text-align: center;' />
                            </div> 

                            <div class='form-group'>
                                <input type='hidden' readonly required name='telefonoPam' id='idtelefonoPam'  value='{$telefonoPam}'/>
                                <label>Teléfono:</label>
                                <br/>
                                <input readonly value='{$telefonoPam}' type='text'  class='form-control'  style='text-align: center;' />
                            </div>
                
                            <div class='form-group'>
                                <input type='hidden' readonly required name='celularPAM' id='idcelularPAM'  value='{$celularPAM}'/>
                                <label>Celular:</label>
                                <br/>
                                <input readonly value='{$celularPAM}' type='text'  class='form-control'  style='text-align: center;' />
                            </div>

                            <div class='form-group'>
                                <input type='hidden' readonly required name='referenciaRecinto' id='idreferenciaRecinto'  value='{$referenciaRecinto}'/>
                                <label>Referencia Recinto:</label>
                                <br/>
                                <input readonly value='{$referenciaRecinto}' type='text'  class='form-control'  style='text-align: center;' />
                            </div>

                            <div class='form-group'>
                                <input type='hidden' readonly required name='ubicacionVivienda' id='idubicacionVivienda' value='{$ubicacionVivienda}'/>
                                <label>Ubicación Vivienda:</label>
                                <br/>
                                <input readonly value='{$ubicacionVivienda}' type='text'  class='form-control'  style='text-align: center;' />
                            </div>

                            <div class='form-group'>
                                <input type='hidden' readonly required name='longitud' id='idlongitud'  value='{$longitud}'/>
                                <label>longitud:</label>
                                <br/>
                                <input readonly value='{$longitud}' type='text'  class='form-control'  style='text-align: center;' />
                            </div>

                            <div class='form-group'>
                                <input type='hidden' readonly required name='latitud' id='idlatitud'  value='{$latitud}'/>
                                <label>Latitud:</label>
                                <br/>
                                <input readonly value='{$latitud}' type='text'  class='form-control'  style='text-align: center;' />
                            </div>
                            ";
                
        }
    }

	echo $mensaje;
    sqlsrv_close($conMies);  
?>