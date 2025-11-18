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
            $adulto_cedula = $row['NÚMERO DE DOCUMENTO Persona Adulta Mayor'];
            $modalidad  = $row['Modalidad de atención a la que asiste la persona adulta mayor'];

            //1 situacion familiar
            $viveSolo = $row['VIVE SOLO']; //=> NO 
            $ninios = $row['NINOS Y NIÑAS 0 A 12 AÑOS']; //=> 0 
            $adolecentes = $row['ADOLECENTES (13-17 AÑOS)']; //=> 0 
            $adultos = $row['ADULTOS (18-64 AÑOS)']; //=> 0 
            $personasPam = $row['PERSONAS ADULTAS 0000']; //=> 2 

            //2 entorno social
            //2.1 vivienda
            $viviendaEs = $row['SU VIVIENDA ES:'];
            $accesoVivienda = $row['ACCESO A LA VIVIENDA'];//=> Sendero/camino/chaquiñán
            $luz = $row['DISPONE LUZ ELÉCTRICA']; //=> SI 
            $servicioAgua = $row['DISPONE DE SERV. AGUA'];// => SI 
            $alcantarillado = $row['DISPONE ALCANTARILLADO'];// => SI 
            $basura = $row['DISPONE RECOLECCIÓN DE BASURA'];// => SI 
            $telefono = $row['DISPONE TELÉFONO']; //=> SI 
            $internet = $row['DISPONE INTERNET'];// => NO 
            $agua = $row['DE DONDE PROVIENE AGUA']; //=> Red Pública 


            //2.2 social
            $contactoHijos  = $row['TIENE CONTACTO CON HIJOS'];// => NO 
            $contactoHermanos  = $row['TIENE CONCTACTO CON HERMANOS']; //=> NO 
            $contactoNietos  = $row['TIENE CONTACTOS CON NIETOS'];// => NO 
            $contactoFamiliar  = $row['TIENE CONTACTOS CON OTROS FAMILIARES']; //=> NO 
            $contactoNoFamiliar  = $row['TIENE CONTACTOS CON OTROS NO FAMILIARES']; //=> NO 
            $freHablaHijos  = $row['FRECUENCIA QUE HABLA CON HIJOS'];// => Diario 

            //2.3 red de apoyo
            $requiereCuidado  = $row['REQUIERE CUIDADO ALGUIEN?'];// => SI 
            $personaCuide  = $row['CUENTA PERSONA QUE LO CUIDE?'];// => SI 

            $covertura1 = $row['IESS, Seguro General'];
            $covertura2 = $row['IESS, Seguro Voluntario'];
            $covertura3 = $row['IESS, Seguro Campesino'];
            $covertura4 = $row['Seguro ISSFA o ISSPOL']; 
            $covertura5 = $row['Seguro de Salud Privado'];
            $covertura6 = $row['Seguro Comunitario'];
            $coverturaNinguno = $row['Ninguno'];

            //3 situacionEconomica
            $recibePension = $row['RECIBE PENSIÓN'];// => SI
            $tipoPension = $row['TIPO DE PENSIÓN'];// => Pensión Mis Mejores Años ($100) 

            $gastosSalud = $row['Gastos de salud'];// => 
            $gastosEduca = $row['Gastos de educación'];// => 
            $gastosBasico = $row['Servicios básicos'];// => 27.90 
            $gastoDeuda = $row['Pago de deudas'];// => 
            $gastoAlimen = $row['Alimentación'];// => 50.00 
            $gastoTranspo = $row['Transporte'];// => 
            $gastoArriendo = $row['Arriendo'];// => 
            $gastoEquipHogar = $row['Equipamiento del hogar'];// => 
            
            //3.1 situacion laboral
			$trabajaActualmente = $row['¿Trabaja actualmente?']; //=> NO 
            $principalOcupacion = $row['Si usted trabaja actualmente, ¿cuál es su principal ocupación?']; 
            $otraOcupacion = $row['OTRA OCUPACION'];
            

            //4  Situacion Salud
            //enfermedad
            $enferAguda = $row['ENFERMEDAD AGUDA'];
            $tipoIncapacidad = $row['TIPO DISCAPACIDAD'];

            //4.1 requiere ayuda técncia
            $ayudaTecnica = $row['REQUIERE AYUDA TÉCNICA?'];
            $andador = $row['ANDADOR'];
            $baston = $row['BASTÓN'];
            $muletas = $row['MULETAS'];
            $sillaRuedas= $row['SILLA DE RUEDAS'];
            $audifonos= $row['AUDÍFONOS'];
            $protesis= $row['PROTESIS'];
            $otrosAyuda= $row['OTROS'];
            $otraAyudaTecnica= $row['OTRA AYUDA TÉCNICA'];
            
            //4.2 discapacidad
            $discapacidad = $row['TIENE DISCAPACIDAD?'];
            $tipodiscapacidad = $row['TIPO DISCAPACIDAD'];
            
           


		  
            $adulto_nombre = $row['APELLIDOS NOMBRES Persona Adulta Mayor'];
			$sexo = $row['SEXO Persona Adulta Mayor'];
            $adulto_cedula = $row['NÚMERO DE DOCUMENTO Persona Adulta Mayor'];
            $modalidad  = $row['Modalidad de atención a la que asiste la persona adulta mayor'];


            $mensaje .= "<div class='form-group'>
							<label class='col-sm-4 col-form-label' style='color: #3f1feb;'>1.- Datos personales del adulto mayor</label>
                            <br/>
                            <input type='hidden' readonly required name='adulto_cedula' id='idadulto_cedula'  value='{$adulto_cedula}'/>
								<label>Cedula:</label>
								<br/>
								<input readonly value='{$adulto_cedula}' type='text'  class='form-control' style='text-align: center;' />
							</div>
							<div class='form-group'>
								<input type='hidden' readonly required name='adulto_nombre' id='idadulto_nombre'  value='{$adulto_nombre}'/>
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
                                <input type='hidden' readonly required name='modalidad' id='idmodalidad'  value='{$modalidad}'/>
                                <label>Modalidad:</label>
                                <br/>
                                <input readonly value='{$modalidad}' type='text'  class='form-control'  style='text-align: center;' />
                            </div> 

                            <label class='col-sm-4 col-form-label' style='color: #3f1feb;'>2.-  Situacion familiar</label>
                            <br/>
                            <input type='hidden' readonly required name='viveSolo' id='idviveSolo'  value='{$viveSolo}'/>
								<label>Con quien vive:</label>
								<br/>
								<input readonly value='{$viveSolo}' type='text'  class='form-control' style='text-align: center;' />
                            </div>
                            <input type='hidden' readonly required name='ninios' id='idninios'  value='{$ninios}'/>
								<label>Cuantos niños viven con el adulto mayor:</label>
								<br/>
								<input readonly value='{$ninios}' type='text'  class='form-control' style='text-align: center;' />
                            </div>
                            <input type='hidden' readonly required name='adolecentes' id='idadolecentes'  value='{$adolecentes}'/>
								<label>Cuantos adolecentes viven con el adulto mayor:</label>
								<br/>
								<input readonly value='{$adolecentes}' type='text'  class='form-control' style='text-align: center;' />
							</div>
                            <input type='hidden' readonly required name='adultos' id='idadultos'  value='{$adultos}'/>
								<label>Cuantos adultos viven con el adulto mayor:</label>
								<br/>
								<input readonly value='{$adultos}' type='text'  class='form-control' style='text-align: center;' />
							</div>
                            <input type='hidden' readonly required name='personasPam' id='personasPam'  value='{$personasPam}'/>
								<label>Cuantos adultos mayores viven con el adulto mayor:</label>
								<br/>
								<input readonly value='{$personasPam}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <label class='col-sm-4 col-form-label' style='color: #3f1feb;'>3.-  Entorno Social</label>
                            <br/>
                            <input type='hidden' readonly required name='viviendaEs' id='idviviendaEs'  value='{$viviendaEs}'/>
								<label>Su vivienda es:</label>
								<br/>
								<input readonly value='{$viviendaEs}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <input type='hidden' readonly required name='accesoVivienda' id='idaccesoVivienda'  value='{$accesoVivienda}'/>
								<label>Acceso a vivienda:</label>
								<br/>
								<input readonly value='{$accesoVivienda}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <input type='hidden' readonly required name='luz' id='idluz'  value='{$luz}'/>
                                <label>Dipone de luz:</label>
                                <br/>
                                <input readonly value='{$luz}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <input type='hidden' readonly required name='servicioAgua' id='idservicioAgua'  value='{$servicioAgua}'/>
                                <label>Dipone de servicio de agua:</label>
                                <br/>
                                <input readonly value='{$servicioAgua}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <input type='hidden' readonly required name='alcantarillado' id='idalcantarillado'  value='{$alcantarillado}'/>
                                <label>Dipone de Alcantarillado:</label>
                                <br/>
                                <input readonly value='{$alcantarillado}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <input type='hidden' readonly required name='basura' id='idbasura'  value='{$basura}'/>
                                <label>Dipone de recolector de basura:</label>
                                <br/>
                                <input readonly value='{$basura}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <input type='hidden' readonly required name='telefono' id='idtelefono'  value='{$telefono}'/>
                                <label>Dipone de telefono:</label>
                                <br/>
                                <input readonly value='{$telefono}' type='text'  class='form-control' style='text-align: center;' />
                            </div>
                              
                            <input type='hidden' readonly required name='internet' id='idinternet'  value='{$internet}'/>
                                <label>Dipone de internet:</label>
                                <br/>
                                <input readonly value='{$internet}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <input type='hidden' readonly required name='agua' id='idagua'  value='{$agua}'/>
                                <label>De donde proviene de agua:</label>
                                <br/>
                                <input readonly value='{$agua}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <label class='col-sm-4 col-form-label' style='color: #3f1feb;'>2.2-  Contacto</label>
                            <br/>
                            <input type='hidden' readonly required name='contactoHijos' id='idcontactoHijos'  value='{$contactoHijos}'/>
								<label>Tiene contacto con hijos:</label>
								<br/>
								<input readonly value='{$contactoHijos}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <input type='hidden' readonly required name='contactoHermanos' id='idcontactoHermanos'  value='{$contactoHermanos}'/>
								<label>Tiene contacto con hermanos:</label>
								<br/>
								<input readonly value='{$contactoHermanos}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <input type='hidden' readonly required name='contactoNietos' id='idcontactoNietos'  value='{$contactoNietos}'/>
								<label>Tiene contacto con nietos:</label>
								<br/>
								<input readonly value='{$contactoNietos}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <input type='hidden' readonly required name='contactoFamiliar' id='idcontactoFamiliar'  value='{$contactoFamiliar}'/>
								<label>Tiene contacto familiar:</label>
								<br/>
								<input readonly value='{$contactoFamiliar}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <input type='hidden' readonly required name='contactoNoFamiliar' id='idcontactoNoFamiliar'  value='{$contactoNoFamiliar}'/>
                                <label>Tiene contacto no familiares:</label>
                                <br/>
                                <input readonly value='{$contactoNoFamiliar}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <input type='hidden' readonly required name='freHablaHijos' id='idfreHablaHijos'  value='{$freHablaHijos}'/>
                                <label>Frecuencia con la que habla con hijos:</label>
                                <br/>
                                <input readonly value='{$freHablaHijos}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <label class='col-sm-4 col-form-label' style='color: #3f1feb;'>2.3.-  Red de apoyo</label>
                            <br/>
                            <input type='hidden' readonly required name='requiereCuidado' id='idrequiereCuidado'  value='{$requiereCuidado}'/>
                                <label>Requiere cuidado de alguien:</label>
                                <br/>
                                <input readonly value='{$requiereCuidado}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <input type='hidden' readonly required name='personaCuide' id='idpersonaCuide'  value='{$personaCuide}'/>
                                <label>Cuenta con persona quien lo cuide?</label>
                                <br/>
                                <input readonly value='{$personaCuide}' type='text'  class='form-control' style='text-align: center;' />
                            </div>
                            <input type='hidden' readonly required name='covertura1' id='idcovertura1'  value='{$covertura1}'/>
                                <label>IESS, Seguro General</label>
                                <br/>
                                <input readonly value='{$covertura1}' type='text'  class='form-control' style='text-align: center;' />
                            </div>
                                     
                            <input type='hidden' readonly required name='covertura2' id='idcovertura2'  value='{$covertura2}'/>
                                <label>IESS, Seguro Voluntario</label>
                                <br/>
                                <input readonly value='{$covertura2}' type='text'  class='form-control' style='text-align: center;' />
                            </div>
                                   
                            <input type='hidden' readonly required name='covertura3' id='idcovertura3'  value='{$covertura3}'/>
                                <label>IESS, Seguro Campesino</label>
                                <br/>
                                <input readonly value='{$covertura3}' type='text'  class='form-control' style='text-align: center;' />
                            </div>
                        
                            <input type='hidden' readonly required name='covertura4' id='idcovertura4'  value='{$covertura4}'/>
                                <label>Seguro ISSFA o ISSPOL</label>
                                <br/>
                                <input readonly value='{$covertura4}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <input type='hidden' readonly required name='covertura5' id='idcovertura5'  value='{$covertura5}'/>
                                <label>Seguro de Salud Privado</label>
                                <br/>
                                <input readonly value='{$covertura5}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <input type='hidden' readonly required name='covertura6' id='idcovertura6'  value='{$covertura6}'/>
                                <label>Seguro Comunitario</label>
                                <br/>
                                <input readonly value='{$covertura6}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <input type='hidden' readonly required name='coverturaNinguno' id='idcoverturaNinguno'  value='{$coverturaNinguno}'/>
                                <label>Ninguno</label>
                                <br/>
                                <input readonly value='{$coverturaNinguno}' type='text'  class='form-control' style='text-align: center;' />
                            </div>
                        
                            <label class='col-sm-4 col-form-label' style='color: #3f1feb;'>3.- Situación Económica</label>
                            <br/>

                            <input type='hidden' readonly required name='recibePension' id='idrecibePension'  value='{$recibePension}'/>
                                <label>Recibe Pensión</label>
                                <br/>
                                <input readonly value='{$recibePension}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <input type='hidden' readonly required name='tipoPension' id='idtipoPension'  value='{$tipoPension}'/>
                                <label>Tipo pensión</label>
                                <br/>
                                <input readonly value='{$tipoPension}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <input type='hidden' readonly required name='gastosSalud' id='idgastosSalud'  value='{$gastosSalud}'/>
                                <label>Gastos de Salud</label>
                                <br/>
                                <input readonly value='{$gastosSalud}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <input type='hidden' readonly required name='gastosEduca' id='idgastosEduca'  value='{$gastosEduca}'/>
                                <label>Gastos de Educación</label>
                                <br/>
                                <input readonly value='{$gastosEduca}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <input type='hidden' readonly required name='gastosBasico' id='idgastosBasico'  value='{$gastosBasico}'/>
                                <label>Gastos Básicos</label>
                                <br/>
                                <input readonly value='{$gastosBasico}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <input type='hidden' readonly required name='gastoDeuda' id='idgastoDeuda'  value='{$gastoDeuda}'/>
                                <label>Pago Deudas</label>
                                <br/>
                                <input readonly value='{$gastoDeuda}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <input type='hidden' readonly required name='gastoAlimen' id='idgastoAlimen'  value='{$gastoAlimen}'/>
                                <label>Gastos Alimencación</label>
                                <br/>
                                <input readonly value='{$gastoAlimen}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <input type='hidden' readonly required name='gastoTranspo' id='idgastoTranspo'  value='{$gastoTranspo}'/>
                                <label>Gastos Transporte</label>
                                <br/>
                                <input readonly value='{$gastoTranspo}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <input type='hidden' readonly required name='gastoArriendo' id='idgastoArriendo'  value='{$gastoArriendo}'/>
                                <label>Gastos Arriendo</label>
                                <br/>
                                <input readonly value='{$gastoArriendo}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <input type='hidden' readonly required name='gastoEquipHogar' id='idgastoEquipHogar'  value='{$gastoEquipHogar}'/>
                                <label>Gastos Equpo Hogar</label>
                                <br/>
                                <input readonly value='{$gastoEquipHogar}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <label class='col-sm-4 col-form-label' style='color: #3f1feb;'>3.1.- Situación Laboral</label>
                            <br/>
                            <input type='hidden' readonly required name='trabajaActualmente' id='idtrabajaActualmente'  value='{$trabajaActualmente}'/>
                                <label>Trabaja Actualmente</label>
                                <br/>
                                <input readonly value='{$trabajaActualmente}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <input type='hidden' readonly required name='principalOcupacion' id='idprincipalOcupacion'  value='{$principalOcupacion}'/>
                                <label>Principal Ocupación</label>
                                <br/>
                                <input readonly value='{$principalOcupacion}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <input type='hidden' readonly required name='otraOcupacion' id='idotraOcupacion'  value='{$otraOcupacion}'/>
                                <label>Otra Ocupación</label>
                                <br/>
                                <input readonly value='{$otraOcupacion}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <label class='col-sm-4 col-form-label' style='color: #3f1feb;'>4.- Situación Salud</label>
                            <br/>
                            <input type='hidden' readonly required name='enferAguda' id='idenferAguda'  value='{$enferAguda}'/>
                                <label>Enfermedad Aguda:</label>
                                <br/>
                                <input readonly value='{$enferAguda}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <input type='hidden' readonly required name='tipoIncapacidad' id='idtipoIncapacidad'  value='{$tipoIncapacidad}'/>
                                <label>Tipo descapacidad:</label>
                                <br/>
                                <input readonly value='{$tipoIncapacidad}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <label class='col-sm-4 col-form-label' style='color: #3f1feb;'>4.1- Requiere Ayuda Técnica</label>
                            <br/>
                            <input type='hidden' readonly required name='ayudaTecnica' id='idayudaTecnica'  value='{$ayudaTecnica}'/>
                                <label>Requiere ayuda Técnica:</label>
                                <br/>
                                <input readonly value='{$ayudaTecnica}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <input type='hidden' readonly required name='andador' id='idandador'  value='{$andador}'/>
                                <label>Andador:</label>
                                <br/>
                                <input readonly value='{$andador}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <input type='hidden' readonly required name='baston' id='idbaston'  value='{$baston}'/>
                                <label>Baston:</label>
                                <br/>
                                <input readonly value='{$baston}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <input type='hidden' readonly required name='muletas' id='idmuletas'  value='{$muletas}'/>
                                <label>Muletas:</label>
                                <br/>
                                <input readonly value='{$muletas}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <input type='hidden' readonly required name='sillaRuedas' id='idsillaRuedas'  value='{$sillaRuedas}'/>
                                <label>Silla Ruedas:</label>
                                <br/>
                                <input readonly value='{$sillaRuedas}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <input type='hidden' readonly required name='audifonos' id='idaudifonos'  value='{$audifonos}'/>
                                <label>Audifonos:</label>
                                <br/>
                                <input readonly value='{$audifonos}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <input type='hidden' readonly required name='protesis' id='idprotesis'  value='{$protesis}'/>
                                <label>Protesis:</label>
                                <br/>
                                <input readonly value='{$protesis}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <input type='hidden' readonly required name='otrosAyuda' id='idotrosAyuda'  value='{$otrosAyuda}'/>
                                <label>Otra Ayuda:</label>
                                <br/>
                                <input readonly value='{$otrosAyuda}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <input type='hidden' readonly required name='otraAyudaTecnica' id='idotraAyudaTecnica'  value='{$otraAyudaTecnica}'/>
                                <label>Otra Ayuda Técnica:</label>
                                <br/>
                                <input readonly value='{$otraAyudaTecnica}' type='text'  class='form-control' style='text-align: center;' />
                            </div>

                            <label class='col-sm-4 col-form-label' style='color: #3f1feb;'>4.1- Requiere Ayuda Técnica</label>
                            <br/>
                            <input type='hidden' readonly required name='discapacidad' id='iddiscapacidad'  value='{$discapacidad}'/>
                                <label>Discapacidad:</label>
                                <br/>
                                <input readonly value='{$discapacidad}' type='text'  class='form-control' style='text-align: center;' />
                            </div>
                            <input type='hidden' readonly required name='tipodiscapacidad' id='idtipodiscapacidad'  value='{$tipodiscapacidad}'/>
                                <label>Tipo Discapacidad:</label>
                                <br/>
                                <input readonly value='{$tipodiscapacidad}' type='text'  class='form-control' style='text-align: center;' />
                            </div>
                            ";

        }
    }

	echo $mensaje;
    sqlsrv_close($conMies);  
?>