<?php
 
	include_once ('assets/coneccion/conectMies.php');	
    $mensaje  = "";
    $cedula = $_POST['identificate'];
    
	//filtros
	$caracteres_malos = array("<", ">", "\"", "'", "/", "<", ">", "'", "/");
	$caracteres_buenos = array("& lt;", "& gt;", "& quot;", "& #x27;", "& #x2F;", "& #060;", "& #062;", "& #039;", "& #047;");
	$cedula = str_replace($caracteres_malos, $caracteres_buenos, $cedula);

   $vistaConsulta="SELECT DISTINCT *
                    FROM [MiesVulnerabilidad].[mies].[tabla_reporte_Vulnerabilidad_AM]
                    WHERE [NÚMERO DE DOCUMENTO Persona Adulta Mayor]='{$cedula}'";
 
    $resultado_consulta = sqlsrv_query($conMies, $vistaConsulta);

    if($resultado_consulta){

        while($row = sqlsrv_fetch_array($resultado_consulta,SQLSRV_FETCH_ASSOC)){
            $adulto_cedula = $row['NÚMERO DE DOCUMENTO Persona Adulta Mayor'];
            $adulto_cedula = preg_replace('/\s/', '', $adulto_cedula);

            $adulto_nombre = $row['APELLIDOS NOMBRES Persona Adulta Mayor'];
            $fecha = $row['FECHA NACIMIENTO Persona Adulta Mayor'];
            $anioNacimiento = $fecha->format('Y-m-d');
            $sexo = $row['SEXO Persona Adulta Mayor'];
            $estadoCivil = $row['ESTADO CIVIL Persona Adulta Mayor'];
            $primaria = $row['PRIMARIA'];
            $secundaria = $row['SECUNDARIA']; 
            $ningunNivel = $row['NINGUN NIVEL'];

            $superior = $row['SUPERIOR UNIVERSITARIA']; 
            $superiorNoUniversitario = $row['SUPERIOR NO UNIVERSITARIO'];  
         
            //trabajo actual ocupacion
            $trabajaActualmente = $row['¿Trabaja actualmente?']; 
            $principalOcupacion = $row['Si usted trabaja actualmente, ¿cuál es su principal ocupación?']; 
            $otraOcupacion = $row['OTRA OCUPACION']; 

            $tieneDiscapacidad = $row['TIENE DISCAPACIDAD?' ];
            $tipoDiscapacidad = $row['TIPO DISCAPACIDAD'];  
            $porcentajeDiscapacidad = $row['PORCENTAJE DISCAPACIDAD'];
            

            $mensaje .= "<div class='form-group'>
                            <input type='hidden' readonly required name='cedulaAutomatica' id='idcedulaadulto'  value='{$adulto_cedula}'/>
                            <label>Cedula:</label>
                            <br/>
                            <input readonly value='{$adulto_cedula}' type='text'  class='form-control' style='text-align: center;' />
                        </div>
                        <div class='form-group'>
                            <input type='hidden' readonly required name='nombreAutomatica' id='idnombreadulto'  value='{$adulto_nombre}'/>
                            <label>Nombre:</label>
                            <br/>
                            <input readonly value='{$adulto_nombre}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>
                        <div class='form-group'>
                            <input type='hidden' readonly required name='anioNacimiento' id='idanioNacimiento'  value='{$anioNacimiento}'/>
                            <label>Año de nacimiento:</label>
                            <br/>
                            <input readonly value='{$anioNacimiento}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>
                        <div class='form-group'>
                            <input type='hidden' readonly required name='sexo' id='idsexo'  value='{$sexo}'/>
                            <label>Sexo:</label>
                            <br/>
                            <input readonly value='{$sexo}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>
                        <div class='form-group'>
                            <input type='hidden' readonly required name='estadoCivil' id='idestadoCivil'  value='{$estadoCivil}'/>
                            <label>Estado Civil:</label>
                            <br/>
                            <input readonly value='{$estadoCivil}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>
                        <label class='col-sm-4 col-form-label' style='color: #3f1feb;' >Estudios</label>
                        <div class='form-group'>
                            <input type='hidden' readonly required name='primaria' id='idprimaria'  value='{$primaria}'/>
                            <label>Primaria:</label>
                            <br/>
                            <input readonly value='{$primaria}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>
                        <div class='form-group'>
                            <input type='hidden' readonly required name='secundaria' id='idsecundaria'  value='{$secundaria}'/>
                            <label>Secundaria:</label>
                            <br/>
                            <input readonly value='{$secundaria}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>
                        <div class='form-group'>
                            <input type='hidden' readonly required name='superior' id='idsuperior'  value='{$superior}'/>
                            <label>Superior universitaria:</label>
                            <br/>
                            <input readonly value='{$superior}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>
                        <div class='form-group'>
                            <input type='hidden' readonly required name='nosuperior' id='idnosuperior'  value='{$superiorNoUniversitario}'/>
                            <label>Superior no universitaria:</label>
                            <br/>
                            <input readonly value='{$superiorNoUniversitario}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>
						
                        <div class='form-group'>
                            <input type='hidden' readonly required name='ningunNivel' id='idningunNivel'  value='{$ningunNivel}'/>
                            <label>Ningun Nivel de educación:</label>
                            <br/>
                            <input readonly value='{$ningunNivel}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>
                        <label class='col-sm-4 col-form-label' style='color: #3f1feb;' >Ocupación</label>
                        <div class='form-group'>
                            <input type='hidden' readonly required name='trabajaActualmente' id='idtrabajaActualmente'  value='{$trabajaActualmente}'/>
                            <label>Trabaja Actualmente:</label>
                            <br/>
                            <input readonly value='{$trabajaActualmente}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>
                        <div class='form-group'>
                            <input type='hidden' readonly required name='principalOcupacion' id='idprincipalOcupacion'  value='{$principalOcupacion}'/>
                            <label>Principal Ocupación:</label>
                            <br/>
                            <input readonly value='{$principalOcupacion}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>
                        <div class='form-group'>
                            <input type='hidden' readonly required name='otraOcupacion' id='idotraOcupacion'  value='{$otraOcupacion}'/>
                            <label>Otra Ocupación:</label>
                            <br/>
                            <input readonly value='{$otraOcupacion}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>

                        <label class='col-sm-4 col-form-label'  style='color: #3f1feb;'>CondicionesFisicas</label>

						<div class='form-group'>
                            <input type='hidden' readonly required name='tieneDiscapacidad' id='idtieneDiscapacidad'  value='{$tieneDiscapacidad}'/>
                            <label>Tiene Discapacidad:</label>
                            <br/>
                            <input readonly value='{$tieneDiscapacidad}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>
						
						<div class='form-group'>
                            <input type='hidden' readonly required name='tipoDiscapacidad' id='idtipoDiscapacidad'  value='{$tipoDiscapacidad}'/>
                            <label>Tipo Discapacidad:</label>
                            <br/>
                            <input readonly value='{$tipoDiscapacidad}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>
						
						<div class='form-group'>
                            <input type='hidden' readonly required name='porcentajeDiscapacidad' id='idporcentajeDiscapacidad'  value='{$porcentajeDiscapacidad}'/>
                            <label>Porcentaje Discapacidad:</label>
                            <br/>
                            <input readonly value='{$porcentajeDiscapacidad}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>";
        }
    }


    $vistaConsulta2="SELECT DISTINCT * 
                    FROM [MiesVulnerabilidad].[mies].[tabla_reporte_Vulnerabilidad_AMR]
                    WHERE [NÚMERO DE DOCUMENTO Persona Adulta Mayor]='{$cedula}'";
    $resultado = sqlsrv_query($conMies, $vistaConsulta2);

    if($resultado){

        while($row = sqlsrv_fetch_array($resultado,SQLSRV_FETCH_ASSOC)){
            //CONDICIÓN PSICOLÓGICA
            $demencia = $row['Demencia']; 
            //estado de salud
            $enfePulmon = $row['Enfermedad Pulmonar Crónica']; //NO 
            $tejConecti = $row['Patología del Tejido Conectivo']; //NO  
            $enfeUlcero =  $row['Enfermedad ulcerosa']; //NO 
            $patoHepati = $row['Patología hepática ligera']; //NO 
            $patoModera =  $row['Patología hepática moderada o grave']; //NO 
            $diabetes =  $row['Diabetes']; //NO 
            $diabetesLesion = $row['Diabetes con lesión orgánica']; //NO 
            $Hemiplejia = $row['Hemiplejía']; //NO 
            $renalMode =  $row['Patología renal (moderada o grave)']; //NO 
            $neoplas = $row['Neoplasias']; //NO 
            $leucemias = $row['Leucemias']; //NO 
            $linfoma = $row['Linfomas malignos']; //NO 
            $metasta = $row['Metástasis sólida']; //NO  
            $sida = $row['Sida']; //NO 

            //estado fisico  
            $ayudatecnica = $row['REQUIERE AYUDA TÉCNICA?'];
            $andador = $row['ANDADOR']; 
            $baston = $row['BASTÓN']; 
            $muletas = $row['MULETAS'];
            $sillaRuedas = $row['SILLA DE RUEDAS']; 
            $audifono = $row['AUDÍFONOS']; 
            $protesis = $row['PROTESIS'];
            $otros = $row['OTROS'];
            $otraAyuda = $row['OTRA AYUDA TÉCNICA'];

            $mensaje .= "<label class='col-sm-4 col-form-label' style='color: #3f1feb;'>Estado Psicologico - Datos Residenciales</label>
                            <div class='form-group'>
                            <input type='hidden' readonly required name='demencia' id='iddemencia'  value='{$demencia}'/>
                            <label>Demencia (SI-NO):</label>
                            <br/>
                            <input readonly value='{$demencia}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>

                        <label class='col-sm-4 col-form-label'  style='color: #3f1feb;'>Estado Salud - Datos Residenciales</label>

                         <div class='form-group'>
                            <input type='hidden' readonly required name='enfePulmon' id='idenfePulmon'  value='{$enfePulmon}'/>
                            <label>Enfermedades Pulmonares (SI-NO):</label>
                            <br/>
                            <input readonly value='{$enfePulmon}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>

                        <div class='form-group'>
                            <input type='hidden' readonly required name='tejConecti' id='idtejConecti'  value='{$tejConecti}'/>
                            <label>Patología del Tejido Conectivo (SI-NO):</label>
                            <br/>
                            <input readonly value='{$tejConecti}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>

                        <div class='form-group'>
                            <input type='hidden' readonly required name='enfeUlcero' id='idenfeUlcero'  value='{$enfeUlcero}'/>
                            <label>Enfermedad ulcerosa (SI-NO):</label>
                            <br/>
                            <input readonly value='{$enfeUlcero}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>

                        <div class='form-group'>
                            <input type='hidden' readonly required name='patoHepati' id='idpatoHepati'  value='{$patoHepati}'/>
                            <label>Patología hepática ligera (SI-NO):</label>
                            <br/>
                            <input readonly value='{$patoHepati}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>

                        <div class='form-group'>
                            <input type='hidden' readonly required name='patoModera' id='idpatoModera'  value='{$patoModera}'/>
                            <label>Patología hepática moderada o grave (SI-NO):</label>
                            <br/>
                            <input readonly value='{$patoModera}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>

                        <div class='form-group'>
                            <input type='hidden' readonly required name='diabetes' id='iddiabetes'  value='{$diabetes}'/>
                            <label>Diabetes (SI-NO):</label>
                            <br/>
                            <input readonly value='{$diabetes}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>

                        <div class='form-group'>
                            <input type='hidden' readonly required name='diabetesLesion' id='iddiabetesLesion'  value='{$diabetesLesion}'/>
                            <label>Diabetes con lesión orgánica (SI-NO):</label>
                            <br/>
                            <input readonly value='{$diabetesLesion}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>

                        <div class='form-group'>
                            <input type='hidden' readonly required name='Hemiplejia' id='idHemiplejia'  value='{$Hemiplejia}'/>
                            <label>Hemiplejia(SI-NO):</label>
                            <br/>
                            <input readonly value='{$Hemiplejia}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>

                        <div class='form-group'>
                            <input type='hidden' readonly required name='renalMode' id='idrenalMode'  value='{$renalMode}'/>
                            <label>Patología renal (moderada o grave)(SI-NO):</label>
                            <br/>
                            <input readonly value='{$renalMode}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>

                        <div class='form-group'>
                            <input type='hidden' readonly required name='neoplas' id='idneoplas'  value='{$neoplas}'/>
                            <label>Neoplasias:</label>
                            <br/>
                            <input readonly value='{$neoplas}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>

                        <div class='form-group'>
                            <input type='hidden' readonly required name='leucemias' id='idleucemias'  value='{$leucemias}'/>
                            <label>Leucemias:</label>
                            <br/>
                            <input readonly value='{$leucemias}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>

                        <div class='form-group'>
                            <input type='hidden' readonly required name='linfoma' id='idlinfoma'  value='{$linfoma}'/>
                            <label>Linfomas malignos:</label>
                            <br/>
                            <input readonly value='{$linfoma}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>

                        <div class='form-group'>
                            <input type='hidden' readonly required name='metasta' id='idmetasta'  value='{$metasta}'/>
                            <label>Metasta:</label>
                            <br/>
                            <input readonly value='{$metasta}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>

                        <div class='form-group'>
                            <input type='hidden' readonly required name='sida' id='idsida'  value='{$sida}'/>
                            <label>Sida:</label>
                            <br/>
                            <input readonly value='{$sida}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>
                        <div class='form-group'>
                            <input type='hidden' readonly required name='ayudatecnica' id='idayudatecnica'  value='{$ayudatecnica}'/>
                            <label>Ayuda Técnica:</label>
                            <br/>
                            <input readonly value='{$ayudatecnica}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>
                        
                        <div class='form-group'>
                            <input type='hidden' readonly required name='andador' id='idandador'  value='{$andador}'/>
                            <label>Andador:</label>
                            <br/>
                            <input readonly value='{$andador}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>
                        <div class='form-group'>
                            <input type='hidden' readonly required name='baston' id='idbaston'  value='{$baston}'/>
                            <label>Baston:</label>
                            <br/>
                            <input readonly value='{$baston}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>

                        <div class='form-group'>
                            <input type='hidden' readonly required name='muletas' id='idmuletas'  value='{$muletas}'/>
                            <label>Muletas:</label>
                            <br/>
                            <input readonly value='{$muletas}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>

                        <div class='form-group'>
                            <input type='hidden' readonly required name='sillaRuedas' id='idsillaRuedas'  value='{$sillaRuedas}'/>
                            <label>Silla Ruedas:</label>
                            <br/>
                            <input readonly value='{$sillaRuedas}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>
                
                        <div class='form-group'>
                            <input type='hidden' readonly required name='audifono' id='idaudifono'  value='{$audifono}'/>
                            <label>Audifono:</label>
                            <br/>
                            <input readonly value='{$audifono}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>
                
                        <div class='form-group'>
                            <input type='hidden' readonly required name='protesis' id='idprotesis'  value='{$protesis}'/>
                            <label>Protesis:</label>
                            <br/>
                            <input readonly value='{$protesis}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>
                
                        <div class='form-group'>
                            <input type='hidden' readonly required name='otros' id='idotros'  value='{$otros}'/>
                            <label>Otros:</label>
                            <br/>
                            <input readonly value='{$otros}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>
                
                        <div class='form-group'>
                            <input type='hidden' readonly required name='otraAyuda' id='idotraAyuda'  value='{$otraAyuda}'/>
                            <label>Otra Ayuda:</label>
                            <br/>
                            <input readonly value='{$otraAyuda}' type='text'  class='form-control'  style='text-align: center;' />
                        </div> ";
        
        }
    }

	echo $mensaje;

    sqlsrv_close($conMies);  
?>

