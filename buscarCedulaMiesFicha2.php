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
           
            $adulto_nombre = $row['APELLIDOS NOMBRES Persona Adulta Mayor'];
			$sexo = $row['SEXO Persona Adulta Mayor'];
			
			//situacion laboral
			$trabajaActualmente = $row['¿Trabaja actualmente?']; 
            $principalOcupacion = $row['Si usted trabaja actualmente, ¿cuál es su principal ocupación?']; 
            $otraOcupacion = $row['OTRA OCUPACION'];
			
			//trabajo actual ocupacion
			$adulto_cedula = $row['NÚMERO DE DOCUMENTO Persona Adulta Mayor'];
            $adulto_cedula = preg_replace('/\s/', '', $adulto_cedula);
			$estadoCivil = $row['ESTADO CIVIL Persona Adulta Mayor'];

			 //trabajo actual ocupacion
			$ningunNivel = $row['NINGUN NIVEL'];
			 
			$primaria = $row['PRIMARIA'];
            $secundaria = $row['SECUNDARIA']; 
            $superior = $row['SUPERIOR UNIVERSITARIA']; 
            $superiorNoUniversitario = $row['SUPERIOR NO UNIVERSITARIO'];
			
			//situacion Economica
			$pensiones = $row['RECIBE PENSIÓN'];
            $tipoPensiones = $row['TIPO DE PENSIÓN'];
			$otrosIngresos = $row['¿En el mes pasado recibió dinero por concepto de otros ingresos?'];
			$dondeOtrosIngre = $row['Especificar'];
            $montoOtrosIngre = $row['Monto otros ingresos'];
            $quienCobraPension = $row['QUIEN COBRA PENSIÓN'];
            $serviciosbásicos = $row['Servicios básicos'];
            $alimentación = $row['Alimentación'];
            $transporte = $row['Transporte'];
            $arriendo = $row['Arriendo'];
            $equipamientoHogar = $row['Equipamiento del hogar'];
            $gastosSalud = $row['Gastos de salud'];
            $gastosEducación = $row['Gastos de educación'];
            $pagoDeudas = $row['Pago de deudas'];

		   //enfermedad
		    $enferAguda = $row['ENFERMEDAD AGUDA'];
		    $tipoIncapacidad = $row['TIPO DISCAPACIDAD'];
		   
		  
			
		   //requiere ayuda técncia
		   $ayudaTecnica = $row['REQUIERE AYUDA TÉCNICA?'];
		   $andador = $row['ANDADOR'];
		   $baston = $row['ANDADOR'];
		   $muletas = $row['ANDADOR'];
		   $sillaRuedas= $row['SILLA DE RUEDAS'];
		   $audifonos= $row['AUDÍFONOS'];
		   $protesis= $row['PROTESIS'];
		   $otrosAyuda= $row['OTROS'];
		   $otraAyudaTecnica= $row['OTRA AYUDA TÉCNICA'];
           
            //vivienda
            $viviendaEs = $row['SU VIVIENDA ES:'];
            $otraPropiedad= $row['OTRO PROPIEDAD ¿CUÁL?'];
            $accesoVivienda = $row['ACCESO A LA VIVIENDA'];
            $tipoVivienda = $_POST['TIPO VIVIENDA'];

            //enfermedadCatastrofica
             
            //discapacidad
		    $discapacidad = $row['TIENE DISCAPACIDAD?'];
            $tipodiscapacidad = $row['TIPO DISCAPACIDAD'];
            

            //requiere ayuda técncia
		   $ayudaTecnica = $row['REQUIERE AYUDA TÉCNICA?'];
		   $andador = $row['ANDADOR'];
		   $baston = $row['ANDADOR'];
		   $muletas = $row['ANDADOR'];
		   $sillaRuedas = $row['SILLA DE RUEDAS'];
		   $audifonos = $row['AUDÍFONOS'];
		   $protesis = $row['PROTESIS'];
		   $otrosAyuda = $row['OTROS'];
		   $otraAyudaTecnica = $row['OTRA AYUDA TÉCNICA'];
           
           $modalidad  = $row['Modalidad de atención a la que asiste la persona adulta mayor'];
     

            $mensaje .= "<div class='form-group'>
							<label class='col-sm-4 col-form-label' style='color: #3f1feb;'>1.- Datos personales del usuario</label>
                            <br/>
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
							
                            <label class='col-sm-4 col-form-label' style='color: #3f1feb;'>Trabaja Actualmente</label>
                            <br/>
                            <div class='form-group'>
                                <input type='hidden' readonly required name='trabajaActualmente' id='idtrabajaActualmente'  value='{$trabajaActualmente}'/>
                                <label>Sexo:</label>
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
                            
                            <label class='col-sm-4 col-form-label' style='color: #3f1feb;'>Nivel de instrucción</label>
                            <br/>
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
                                <label>Superior:</label>
                                <br/>
                                <input readonly value='{$superior}' type='text'  class='form-control'  style='text-align: center;' />
                            </div>
                            <div class='form-group'>
                                <input type='hidden' readonly required name='superiorNoUniversitario' id='idsuperiorNoUniversitario'  value='{$superiorNoUniversitario}'/>
                                <label>Superior:</label>
                                <br/>
                                <input readonly value='{$superiorNoUniversitario}' type='text'  class='form-control'  style='text-align: center;' />
                            </div>

                            <div class='form-group'>
                                <input type='hidden' readonly required name='ningunNivel' id='idningunNivel'  value='{$ningunNivel}'/>
                                <label>Superior:</label>
                                <br/>
                                <input readonly value='{$ningunNivel}' type='text'  class='form-control'  style='text-align: center;' />
                            </div>

                            <label class='col-sm-4 col-form-label' style='color: #3f1feb;'>Situación Económica</label>
                            </br>
                            <div class='form-group'>
                                <input type='hidden' readonly required name='pensiones' id='idpensiones'  value='{$pensiones}'/>
                                <label>Pensiones:</label>
                                <br/>
                                <input readonly value='{$pensiones}' type='text'  class='form-control'  style='text-align: center;' />
                            </div>
                                                      
                            <div class='form-group'>
                                <input type='hidden' readonly required name='tipoPensiones' id='idtipoPensiones'  value='{$tipoPensiones}'/>
                                <label>Tipo Pensiones:</label>
                                <br/>
                                <input readonly value='{$tipoPensiones}' type='text'  class='form-control'  style='text-align: center;' />
                            </div>
                            
                            <div class='form-group'>
                                <input type='hidden' readonly required name='otrosIngresos' id='idotrosIngresos'  value='{$otrosIngresos}'/>
                                <label>Otros Ingresos :</label>
                                <br/>
                                <input readonly value='{$otrosIngresos}' type='text'  class='form-control'  style='text-align: center;' />
                            </div>

                            <div class='form-group'>
                                <input type='hidden' readonly required name='dondeOtrosIngre' id='iddondeOtrosIngre'  value='{$dondeOtrosIngre}'/>
                                <label>Especificación Otros Ingresos:</label>
                                <br/>
                                <input readonly value='{$dondeOtrosIngre}' type='text'  class='form-control'  style='text-align: center;' />
                            </div>

                            <div class='form-group'>
                                <input type='hidden' readonly required name='montoOtrosIngre' id='idmontoOtrosIngre'  value='{$montoOtrosIngre}'/>
                                <label>Monto Otros Ingresos:</label>
                                <br/>
                                <input readonly value='{$montoOtrosIngre}' type='text'  class='form-control'  style='text-align: center;' />
                            </div>

                            <div class='form-group'>
                                <input type='hidden' readonly required name='quienCobraPension' id='idquienCobraPension'  value='{$quienCobraPension}'/>
                                <label>¿Quién cobra estos ingresos?</label>
                                <br/>
                                <input readonly value='{$quienCobraPension}' type='text'  class='form-control'  style='text-align: center;' />
                            </div>

                            <label class='col-sm-4 col-form-label' style='color: #3f1feb;'>Destino de estos recursos en orden de importancia</label>
                            </br>
                            <div class='form-group'>
                                <input type='hidden' readonly required name='serviciosbásicos' id='idserviciosbásicos'  value='{$serviciosbásicos}'/>
                                <label>Servicios básicos:</label>
                                <br/>
                                <input readonly value='{$serviciosbásicos}' type='text'  class='form-control'  style='text-align: center;' />
                            </div>

                            <div class='form-group'>
                                <input type='hidden' readonly required name='alimentación' id='idalimentación'  value='{$alimentación}'/>
                                <label>Alimentación:</label>
                                <br/>
                                <input readonly value='{$alimentación}' type='text'  class='form-control'  style='text-align: center;' />
                            </div>

                            <div class='form-group'>
                                <input type='hidden' readonly required name='transporte' id='idtransporte'  value='{$transporte}'/>
                                <label>Transporte:</label>
                                <br/>
                                <input readonly value='{$transporte}' type='text'  class='form-control'  style='text-align: center;' />
                            </div>

                            <div class='form-group'>
                                <input type='hidden' readonly required name='arriendo' id='idarriendo'  value='{$arriendo}'/>
                                <label>Arriendo:</label>
                                <br/>
                                <input readonly value='{$arriendo}' type='text'  class='form-control'  style='text-align: center;' />
                            </div>

                            <div class='form-group'>
                                <input type='hidden' readonly required name='equipamientoHogar' id='idequipamientoHogar'  value='{$equipamientoHogar}'/>
                                <label>Equipamiento Hogar:</label>
                                <br/>
                                <input readonly value='{$equipamientoHogar}' type='text'  class='form-control'  style='text-align: center;' />
                            </div>

                            <div class='form-group'>
                                <input type='hidden' readonly required name='equipamientoHogar' id='idequipamientoHogar'  value='{$equipamientoHogar}'/>
                                <label>Equipamiento Hogar:</label>
                                <br/>
                                <input readonly value='{$equipamientoHogar}' type='text'  class='form-control'  style='text-align: center;' />
                            </div>

                            <label class='col-sm-4 col-form-label' style='color: #3f1feb;'>6. – VIVIENDA</label>
                            </br>
                            <div class='form-group'>
                                <input type='hidden' readonly required name='viviendaEs' id='idviviendaEs'  value='{$viviendaEs}'/>
                                <label>Vivienda es:</label>
                                <br/>
                                <input readonly value='{$viviendaEs}' type='text'  class='form-control'  style='text-align: center;' />
                            </div>

                            <div class='form-group'>
                                <input type='hidden' readonly required name='otraPropiedad' id='idotraPropiedad'  value='{$otraPropiedad}'/>
                                <label>Otra propiedad:</label>
                                <br/>
                                <input readonly value='{$otraPropiedad}' type='text'  class='form-control'  style='text-align: center;' />
                            </div>
                            <div class='form-group'>
                                <input type='hidden' readonly required name='accesoVivienda' id='idaccesoVivienda'  value='{$accesoVivienda}'/>
                                <label>Acceso a vivienda:</label>
                                <br/>
                                <input readonly value='{$accesoVivienda}' type='text'  class='form-control'  style='text-align: center;' />
                            </div>
                            <div class='form-group'>
                                <input type='hidden' readonly required name='tipoVivienda' id='idtipoVivienda'  value='{$tipoVivienda}'/>
                                <label>Tipo vivienda:</label>
                                <br/>
                                <input readonly value='{$tipoVivienda}' type='text'  class='form-control'  style='text-align: center;' />
                            </div>


                            <label class='col-sm-4 col-form-label' style='color: #3f1feb;'>10. – Presenta algun tipo de discapacidad</label>
                            <div class='form-group'>
                                <input type='hidden' readonly required name='discapacidad' id='iddiscapacidad'  value='{$discapacidad}'/>
                                <label>Discapacidad:</label>
                                <br/>
                                <input readonly value='{$discapacidad}' type='text'  class='form-control'  style='text-align: center;' />
                            </div>
                            <div class='form-group'>
                                <input type='hidden' readonly required name='tipodiscapacidad' id='idtipodiscapacidad'  value='{$tipodiscapacidad}'/>
                                <label>Especificación discapacidad:</label>
                                <br/>
                                <input readonly value='{$tipodiscapacidad}' type='text'  class='form-control'  style='text-align: center;' />
                            </div>
                            
                            <label class='col-sm-4 col-form-label' style='color: #3f1feb;'>11. – Modalidad de atención:</label>
                            </br>
                            <div class='form-group'>
                                <input type='hidden' readonly required name='modalidad' id='idmodalidad'  value='{$modalidad}'/>
                                <label>Modalidad de atención :</label>
                                <br/>
                                <input readonly value='{$modalidad}' type='text'  class='form-control'  style='text-align: center;' />
                            </div>
                           

                            ";
          
                            

        }
    }

    $vistaConsulta2="SELECT DISTINCT * 
                    FROM [MiesVulnerabilidad].[mies].[tabla_reporte_Vulnerabilidad_AMR]
                    WHERE [NÚMERO DE DOCUMENTO Persona Adulta Mayor]='{$cedula}'";

    $resultado = sqlsrv_query($conMies, $vistaConsulta2);
    if($resultado){
        while($row = sqlsrv_fetch_array($resultado,SQLSRV_FETCH_ASSOC)){
            //ewnfermedad-salud  
            $enfemAguda = $row['ENFERMEDAD AGUDA'];
            $problemasNeur = $row['PROBLEMAS NEUROPSICOLOGICO'];
            $infarto = $row['Infarto al miocardio'];
            $insuCardiaca = $row['Insuficiencia cadiaca congestiva'];
            $enferVascular = $row['Enfermedad vascular periférica'];
            $enfCerebro = $row['Enfermedad cerebrovascular'];
            $Demencia =  $row['Demencia'];
            $enfrPulmonar = $row['Enfermedad Pulmonar Crónica'];
            $patTejido =  $row['Patología del Tejido Conectivo'];
            $enfUlcerosa = $row['Enfermedad ulcerosa'];
            $patHepatica =  $row['Patología hepática ligera'];
            $patGrave =  $row['Patología hepática moderada o grave'];
            $Diabetes =  $row['Diabetes'];
            $Diabeteslesion =  $row['Diabetes con lesión orgánica'];
            $Hemiplejia =  $row['Hemiplejía'];
            $Patologia = $row['Patología renal (moderada o grave)'];
            $Neoplasias =  $row['Neoplasias'];
            $Leucemias =  $row['Leucemias'];
            $Linfomas =  $row['Linfomas malignos'];
            $Metastasis =  $row['Metástasis sólida'];
            $Sida =  $row['Sida'];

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
            
            $mensaje .= "<label class='col-sm-4 col-form-label' style='color: #3f1feb;'>Enfermedades</label>
                        <div class='form-group'>
                            <input type='hidden' readonly required name='enfemAguda' id='idenfemAguda'  value='{$enfemAguda}'/>
                            <label>Presenta alguna enfermedad catastrofica o persistente: (SI NO)</label>
                            <br/>
                            <input readonly value='{$enfemAguda}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>
                       
                        <div class='form-group'>
                            <input type='hidden' readonly required name='problemasNeur' id='idproblemasNeur'  value='{$problemasNeur}'/>
                            <label>Problemas neuropsicologico:</label>
                            <br/>
                            <input readonly value='{$problemasNeur}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>
                      
                        <div class='form-group'>
                            <input type='hidden' readonly required name='infarto' id='idinfarto'  value='{$infarto}'/>
                            <label>Infarto al miocardio:</label>
                            <br/>
                            <input readonly value='{$infarto}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>
                       
                        <div class='form-group'>
                            <input type='hidden' readonly required name='insuCardiaca' id='idinsuCardiaca'  value='{$insuCardiaca}'/>
                            <label>Insuficiencia cadiaca congestiva:</label>
                            <br/>
                            <input readonly value='{$insuCardiaca}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>
                        
                        <div class='form-group'>
                            <input type='hidden' readonly required name='enferVascular' id='idenferVascular'  value='{$enferVascular}'/>
                            <label>Enfermedad vascular periférica:</label>
                            <br/>
                            <input readonly value='{$enferVascular}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>

                        <div class='form-group'>
                            <input type='hidden' readonly required name='enfCerebro' id='idenfCerebro'  value='{$enfCerebro}'/>
                            <label>Enfermedad cerebrovascular:</label>
                            <br/>
                            <input readonly value='{$enfCerebro}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>

                        <div class='form-group'>
                            <input type='hidden' readonly required name='Demencia' id='idDemencia'  value='{$Demencia}'/>
                            <label>Demencia:</label>
                            <br/>
                            <input readonly value='{$Demencia}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>

                        <div class='form-group'>
                            <input type='hidden' readonly required name='enfrPulmonar' id='idenfrPulmonar'  value='{$enfrPulmonar}'/>
                            <label>Enfermedad Pulmonar Crónica:</label>
                            <br/>
                            <input readonly value='{$enfrPulmonar}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>

                        <div class='form-group'>
                            <input type='hidden' readonly required name='patTejido' id='idpatTejido'  value='{$patTejido}'/>
                            <label>Patología del Tejido Conectivo:</label>
                            <br/>
                            <input readonly value='{$patTejido}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>

                        <div class='form-group'>
                            <input type='hidden' readonly required name='enfUlcerosa' id='idenfUlcerosa'  value='{$enfUlcerosa}'/>
                            <label>Enfermedad ulcerosa:</label>
                            <br/>
                            <input readonly value='{$enfUlcerosa}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>

                        <div class='form-group'>
                            <input type='hidden' readonly required name='patHepatica' id='idpatHepatica'  value='{$patHepatica}'/>
                            <label>Patología hepática ligera:</label>
                            <br/>
                            <input readonly value='{$patHepatica}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>
                        
                        <div class='form-group'>
                            <input type='hidden' readonly required name='patGrave' id='idpatGrave'  value='{$patGrave}'/>
                            <label>Patología hepática moderada o grave:</label>
                            <br/>
                            <input readonly value='{$patGrave}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>
                        
                        <div class='form-group'>
                            <input type='hidden' readonly required name='Diabetes' id='idDiabetes'  value='{$Diabetes}'/>
                            <label>Diabetes:</label>
                            <br/>
                            <input readonly value='{$Diabetes}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>

                        <div class='form-group'>
                            <input type='hidden' readonly required name='Diabeteslesion' id='idDiabeteslesion'  value='{$Diabeteslesion}'/>
                            <label>Diabetes con lesión orgánica:</label>
                            <br/>
                            <input readonly value='{$Diabeteslesion}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>

                        <div class='form-group'>
                            <input type='hidden' readonly required name='Hemiplejia' id='idHemiplejia'  value='{$Hemiplejia}'/>
                            <label>Hemiplejía:</label>
                            <br/>
                            <input readonly value='{$Hemiplejia}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>

                        <div class='form-group'>
                            <input type='hidden' readonly required name='Patologia' id='idPatologia'  value='{$Patologia}'/>
                            <label>Patología renal:</label>
                            <br/>
                            <input readonly value='{$Patologia}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>

                        <div class='form-group'>
                            <input type='hidden' readonly required name='Neoplasias' id='idNeoplasias'  value='{$Neoplasias}'/>
                            <label>Neoplasias:</label>
                            <br/>
                            <input readonly value='{$Neoplasias}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>

                        <div class='form-group'>
                            <input type='hidden' readonly required name='Leucemias' id='idLeucemias'  value='{$Leucemias}'/>
                            <label>Leucemias:</label>
                            <br/>
                            <input readonly value='{$Leucemias}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>

                        <div class='form-group'>
                            <input type='hidden' readonly required name='Linfomas' id='idLinfomas'  value='{$Linfomas}'/>
                            <label>Linfomas malignos:</label>
                            <br/>
                            <input readonly value='{$Linfomas}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>

                        <div class='form-group'>
                            <input type='hidden' readonly required name='Metastasis' id='idMetastasis'  value='{$Metastasis}'/>
                            <label>Metastasis:</label>
                            <br/>
                            <input readonly value='{$Metastasis}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>

                        <div class='form-group'>
                            <input type='hidden' readonly required name='Sida' id='idSida'  value='{$Sida}'/>
                            <label>Sida:</label>
                            <br/>
                            <input readonly value='{$Sida}' type='text'  class='form-control'  style='text-align: center;' />
                        </div>

                        <label class='col-sm-4 col-form-label' style='color: #3f1feb;'>AYUDA TÉCNICA</label>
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