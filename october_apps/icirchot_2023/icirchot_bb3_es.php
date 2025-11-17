<p><span style="color: #ffa101; font-size: 18px;">BB3 · PRINCIPALES <i>STAKEHOLDERS</i></span><br/> Mide el progreso circular a través de la capacidad que atesora tu compañía para implicar  a sus principales grupos de interés y asegurar, así, el impacto de su estrategia circular.</p>
<!-- VECTOR 3.1-->
<span class="vector_titular">VECTOR 3.1 · TRABAJADORES</span>
<div style="border-bottom: 1px solid #ffa101; width: 100%; padding-top: 0px; margin-top: -10px;"></div>
<p>Roles y funciones que desempeñan los trabajadores desde los servicios centrales y cada uno de los establecimientos de tu compañía en el cumplimiento de objetivos circulares.</p>
<div id="pastilla_bb3_p1" class="pastilla_incompleta" onClick="visibilitat('bb3_p1');"><div id="rectangle_bb3_p1" class="rectangle_negre"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 1</span> ·  Comunicación con la plantilla <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb3_p1" style="margin-bottom: 10px; padding: 15px;">
	 <p>¿Cuántas actividades de comunicación realiza anualmente tu compañía para compartir los objetivos, prioridades y protocolos circulares con sus trabajadores?
	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Recurre a las actividades que han afectado a la plantilla de los establecimientos y servicios centrales de Balears en 2022<span style="color:#ffa101;">]</span></span></p>
	 <div class="div_cont_preg">
		<span class="width-20" style="margin-left: 0px;"><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;&nbsp;Ponencias</span>
		<input type="text" class="width-10" id="bb3_p1_1" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p1_1; ?>"/>
	</div>
	 <div class="div_cont_preg">
		<span class="width-20" style="margin-left: 0px;"><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;&nbsp;Encuestas</span>
		<input type="text" class="width-10" id="bb3_p1_2" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p1_2; ?>"/>
	</div>
	 <div class="div_cont_preg">
		<span class="width-20" style="margin-left: 0px;"><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;&nbsp;Juegos y herramientas</span>
		<input type="text" class="width-10" id="bb3_p1_3" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p1_3; ?>"/>
	</div>
	 <div class="div_cont_preg">
		<span class="width-20" style="margin-left: 0px;"><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;&nbsp;Newsletters internas</span>
		<input type="text" class="width-10" id="bb3_p1_4" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p1_4; ?>"/>
	</div>
	<span id="error_bb3_p1" style="color:red;"></span><input type="button" id="save_bb3_p1" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb3_p1');"/><br/>
 </div>


<div id="pastilla_bb3_p2" class="pastilla" onClick="visibilitat('bb3_p2');"><div id="rectangle_bb3_p2" class="rectangle_taronja"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 2</span> ·  Formación continua <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb3_p2" style="margin-bottom: 15px; padding: 15px; display: none;">
	 <p>¿Qué porcentaje de trabajadores reciben anualmente algún tipo de formación específica en circularidad?
	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Recurre a las actividades que han afectado a la plantilla de Balears durante el ejercicio 2022<span style="color:#ffa101;">]</span></span></p>
	 <div class="div_cont_preg">
		<span class="width-30" style="float: left; width: 33%;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Servicios centrales</span>
		<input type="text" class="width-10" id="bb3_p2_1" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p2_1; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%</span>
	</div>
	 <div class="div_cont_preg">
		<span class="width-30" style="float: left; width: 33%;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Establecimientos - Dirección</span>
		<input type="text" class="width-10" id="bb3_p2_2" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p2_2; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%</span>
	</div>
	 <div class="div_cont_preg">
		<span class="width-30" style="float: left; width: 33%;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Establecimientos - Jefaturas de departamento</span>
		<input type="text" class="width-10" id="bb3_p2_3" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p2_3; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%<ss/span>
	</div>
	 <div class="div_cont_preg">
		<span class="width-30" style="float: left; width: 33%;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Establecimientos - Personal operativo</span>
		<input type="text" class="width-10" id="bb3_p2_4" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p2_4; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%<ss/span>
	</div>
			<br/>
	 <span style="color: #ffa101; cursor: pointer;" onClick="show_est('est_bb3_p2')"><img src="img/add_icon.png" style="vertical-align:middle" /> Mi portfolio de establecimientos</span>
	 <div id ="est_bb3_p2" style="display: none; margin-bottom: -120px; margin-top: -10px; ">
		 <table style="width: 70%;" class="table taula_dt" id="table_bb3_p2">
			<thead>
				<td style="display: none;"></td>
				<td></td>
				<td style="width: 10%; text-align: center;">Dirección</td>
				<td></td>
				<td style="width: 10%; text-align: center;">Jefaturas de departamento</td>
				<td></td>
				<td style="width: 10%; text-align: center;">Personal operativo</td>
				<td></td>
			</thead>
			 <tbody>
			 <?php for ($i=0; $i<count($array_est_preguntes); $i++) { ?>
			 <tr>
				<td style="display: none;"><input type="hidden" id="bb3_p2_estId_<?php echo $array_est_preguntes[$i]["id_est"]; ?>" value="<?php echo $array_est_preguntes[$i]["id_est"]; ?>"/></td>
				<td style="width: 200px;"><?php echo $array_est_preguntes[$i]["establiment"]; ?></td>
				<td style="width: 130px; text-align: center;"><input type="text" style="width: 112px;" id="est_bb3_p2_2_<?php echo $array_est_preguntes[$i]["id_est"]; ?>" value="<?php echo ($array_est_preguntes[$i]["bb3_p2_2"]=="" ? "" : number_format($array_est_preguntes[$i]["bb3_p2_2"],1,",",".")); ?>"/></td>
				<td style="width: 50px; text-align: left;">%</td>
				<td style="width:  130px; text-align: center;"><input type="text" style="width: 112px;" id="est_bb3_p2_3_<?php echo $array_est_preguntes[$i]["id_est"]; ?>" value="<?php echo ($array_est_preguntes[$i]["bb3_p2_3"]=="" ? "" : number_format($array_est_preguntes[$i]["bb3_p2_3"],1,",",".")); ?>"/></td> 
				<td style="width: 50px; text-align: left;">%</td>
				<td style="width:  130px; text-align: center;"><input type="text" style="width: 112px;" id="est_bb3_p2_4_<?php echo $array_est_preguntes[$i]["id_est"]; ?>" value="<?php echo ($array_est_preguntes[$i]["bb3_p2_4"]=="" ? "" : number_format($array_est_preguntes[$i]["bb3_p2_4"],1,",",".")); ?>"/></td>
				<td style="width: 50px; text-align: left;">%</td>
			 </tr>
			 <?php } ?>
				 </tbody>
		 </table>
	</div>
	<br/><br/>
	<p><span style="font-size: 13px;"><span style="color:#ffa101;">[</span>La información desagregada por establecimiento no es obligatoria, pero su no disponibilidad compromete la calidad de los resultados del índice de progreso circular que obtendrás por establecimiento.<span style="color:#ffa101;">]</span></span></p>
	
	<span id="error_bb3_p2" style="color:red;"></span><input type="button" id="save_bb3_p2" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb3_p2');"/><br/>
 </div>
		 
<div id="pastilla_bb3_p3" class="pastilla" onClick="visibilitat('bb3_p3');"><div id="rectangle_bb3_p3" class="rectangle_taronja"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 3</span> · Participación real y efectiva de la plantilla <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb3_p3" style="margin-bottom: 15px; padding: 15px; display: none;">
	 <p>¿Qué mecanismos dispone tu compañía para fomentar una participación real y efectiva de la plantilla en el cumplimiento de los objetivos circulares?
	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Marca tantos mecanismos como sea necesario<span style="color:#ffa101;">]</span></span></p>
	 <div style="padding-top: 0px;">
		<span class="width-50" style="float: left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Definición de objetivos concretos por unidad o establecimiento </span>
		<input name="bb3_p3_1" id="bb3_p3_1" style="float: left;" type="checkbox" value="1" <?php if ($bb3_p3_1) echo "checked"; ?> />
	</div>
	 <div style="padding-top: 0px;">
		<span class="width-50" style="float: left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Mecanismos de seguimiento de objetivos	</span>
		<input name="bb3_p3_2" id="bb3_p3_2" style="float: left;" type="checkbox" value="1" <?php if ($bb3_p3_2) echo "checked"; ?> >
	</div>
	 <div  style="padding-top: 0px;">
		<span class="width-50" style="float: left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Sistemas de incentivos vinculados al cumplimiento de los objetivos</span>
		<input name="bb3_p3_3" id="bb3_p3_3" style="float: left;" type="checkbox" value="1" <?php if ($bb3_p3_3) echo "checked"; ?> >
	</div>
	 <span><br/>O, por el contrario, </span>
	 <div style="padding-top: 0px;">
		<span class="width-50" style="float: left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;La compañía no dispone de este tipo de mecanismos</span>
		<input name="bb3_p3_4" id="bb3_p3_4" style="float: left;" type="checkbox" value="1" <?php if ($bb3_p3_4) echo "checked"; ?> >
	</div><br/>
	<span id="error_bb3_p3" style="color:red;"></span><input type="button" id="save_bb3_p3" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb3_p3');"/><br/>
 </div>


<div id="pastilla_bb3_p4" class="pastilla_incompleta" onClick="visibilitat('bb3_p4');"><div id="rectangle_bb3_p4" class="rectangle_negre"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 4</span> · Valoración de objetivos y resultados con la plantilla <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb3_p4" style="margin-bottom: 10px; padding: 15px; display: none;">
	 <p>¿Cuántas reuniones o sesiones de <i>team-building</i> realiza anualmente tu compañía para valorar objetivos y resultados de circularidad con sus trabajadores?
	 <br/>
		 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Recurre a las actividades que han afectado a la plantilla de Balears en 2022<span style="color:#ffa101;">]</span></span></p>
	 <div class="div_cont_preg">
		<span class="width-40" style="float: left; width: 36%;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;En las áreas implicadas de servicios centrales</span>
		<input type="text" class="width-10" id="bb3_p4_1" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p4_1; ?>"/>
	</div>
	 <div class="div_cont_preg">
		<span class="width-40" style="float: left; width: 36%;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;En los distintos establecimientos</span>
		<input type="text" class="width-10" id="bb3_p4_2" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p4_2; ?>"/>
	</div>
	<span id="error_bb3_p4" style="color:red;"></span><input type="button" id="save_bb3_p4" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb3_p4');"/><br/>
 </div>

<!-- VECTOR 3.2-->
 <br/><br/>
 <span class="vector_titular">VECTOR 3.2 · PROVEEDORES</span>
 <div style="border-bottom: 1px solid #ffa101; width: 100%; padding-top: 0px; margin-top: -10px;"></div>
 <p>Roles y funciones que desempeñan los productores, distribuidores, mayoristas e intermediarios que forman parte de la cadena de valor de tu compañía en el cumplimiento de objetivos circulares</p>
		 
<div id="pastilla_bb3_p5" class="pastilla_incompleta" onClick="visibilitat('bb3_p5');"><div id="rectangle_bb3_p5" class="rectangle_negre"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 5</span> · Selección de proveedores <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>

 <div id ="bb3_p5" style="margin-bottom: 15px; padding: 15px; display: none;">
	 <p>¿Qué porcentaje de la cartera de proveedores de tu compañía operan bajo un código de conducta que incluye aspectos relevantes de circularidad?
		 <br/>
		 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Recurre a los proveedores que sirven bienes y servicios a los establecimientos e instalaciones de tu compañía en Balears<span style="color:#ffa101;">]</span></span></p>
	 <div class="div_cont_preg">
		<span class="width-10" style="float: left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Proveedores</span>
		<input type="text" class="width-10" id="bb3_p5_1" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p5_1; ?>" />
		<span class="width-10">&nbsp;%</span>
	</div>
	<span id="error_bb3_p5" style="color:red;"></span><input type="button" id="save_bb3_p5" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb3_p5');"/><br/>
 </div>
		 
 <div id="pastilla_bb3_p6" class="pastilla_incompleta" onClick="visibilitat('bb3_p6');"><div id="rectangle_bb3_p6" class="rectangle_negre"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 6</span> ·  Iniciativas de aprendizaje conjunto <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb3_p6" style="margin-bottom: 10px; padding: 15px; display: none;">
	 <p>¿Cuántas sesiones se organizan anualmente con proveedores para explorar nuevas soluciones afines a los objetivos circulares de tu compañía?
	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Recurre a los proveedores que sirven bienes y servicios a los establecimientos e instalaciones de tu compañía en Balears<span style="color:#ffa101;">]</span></span></p>
	 <div style="padding-top: 0px;">
		<span class="width-30" style="margin-left: 0px; float: left;"><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;&nbsp;Más de 10 al año</span>
		<input name="bb3_p6_1[]" style="float: left;" type="checkbox" value="4" <?php if ($bb3_p6_1==4) echo "checked"; ?> >
	</div>
	 <div style="padding-top: 0px;">
		<span class="width-30" style="margin-left: 0px; float: left;"><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;&nbsp;Entre 5 y 10 al año</span>
		<input name="bb3_p6_1[]" style="float: left;" type="checkbox" value="3" <?php if ($bb3_p6_1==3) echo "checked"; ?> >
	</div>
	 <div style="padding-top: 0px;">
		<span class="width-30" style="margin-left: 0px; float: left;"><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;&nbsp;Menos de 5 al año</span>
		<input name="bb3_p6_1[]" style="float: left;" type="checkbox" value="2" <?php if ($bb3_p6_1==2) echo "checked"; ?> >
	</div>
	 <div style="padding-top: 0px;">
		<span class="width-30" style="margin-left: 0px; float: left;"><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;&nbsp;No se organizan este tipo de sesiones</span>
		<input name="bb3_p6_1[]" style="float: left;" type="checkbox" value="1" <?php if ($bb3_p6_1==1) echo "checked"; ?> >
	</div><br/>
	<span id="error_bb3_p6" style="color:red;"></span><input type="button" id="save_bb3_p6" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb3_p6');"/><br/>
 </div>
		 
<div id="pastilla_bb3_p7" class="pastilla_incompleta" onClick="visibilitat('bb3_p7');"><div id="rectangle_bb3_p7" class="rectangle_negre"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 7</span> ·  Influencia sobre la cartera de proveedores <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb3_p7" style="margin-bottom: 10px; padding: 15px; display: none;">
	 <p>¿Cuántas propuestas ha cursado tu compañía a sus proveedores para introducir modificaciones y mejoras en favor de la implementación de buenas prácticas circulares?
	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Recurre a los proveedores que sirven bienes y servicios a los establecimientos e instalaciones de tu compañía en Balears<span style="color:#ffa101;">]</span></span></p>
	 <div class="div_cont_preg">
		<span class="width-25" style="float: left; "><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Sobre los productos y servicios</span>
		<input type="text" class="width-10" id="bb3_p7_1" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p7_1; ?>"/>
	</div>
	 <div class="div_cont_preg">
		<span class="width-25" style="float: left; "><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Sobre la distribución y entrega</span>
		<input type="text" class="width-10" id="bb3_p7_2" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p7_2; ?>"/>
	</div>
	 <div class="div_cont_preg">
		<span class="width-25" style="float: left; "><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Sobre el servicio postventa</span>
		<input type="text" class="width-10" id="bb3_p7_3" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p7_3; ?>"/>
	</div>
	<span id="error_bb3_p7" style="color:red;"></span><input type="button" id="save_bb3_p7" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb3_p7');"/><br/>
 </div>


<!-- VECTOR 3.3-->
 <br/><br/>
 <span class="vector_titular">VECTOR 3.3 · CLIENTES</span>
 <div style="border-bottom: 1px solid #ffa101; width: 100%; padding-top: 0px; margin-top: -10px;"></div>
 <p>Roles y funciones que desempeñan los huéspedes y clientes B2B de tu compañía en el cumplimiento de objetivos circulares.</p>
<div id="pastilla_bb3_p8" class="pastilla_incompleta" onClick="visibilitat('bb3_p8');"><div id="rectangle_bb3_p8" class="rectangle_negre"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 8</span> ·  Comunicación con los clientes <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb3_p8" style="margin-bottom: 10px; padding: 15px; display: none;">
	 <p>¿Cuántos soportes distintos tiene activos tu compañía a disposición de los clientes para informarles sobre los objetivos y prioridades de circularidad?
	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Recurre al número de soportes de cada tipo que están activos en los establecimientos e instalaciones de tu compañía en Balears<span style="color:#ffa101;">]</span></span></p>
	 <div class="div_cont_preg">
		<span class="width-25" style="float: left; width: 28%; "><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Folletos y carteles</span>
		<input type="text" class="width-10" id="bb3_p8_1" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p8_1; ?>"/>
	</div>
	 <div class="div_cont_preg">
		<span class="width-25" style="float: left; width: 28%; "><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Revistas internas</span>
		<input type="text" class="width-10" id="bb3_p8_2" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p8_2; ?>"/>
	</div>
	 <div class="div_cont_preg">
		<span class="width-25" style="float: left; width: 28%; "><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Recursos audiovisuales</span>
		<input type="text" class="width-10" id="bb3_p8_3" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p8_3; ?>"/>
	</div>
	 <div class="div_cont_preg">
		<span class="width-25" style="float: left; width: 28%;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Plataformas de información y reservas</span>
		<input type="text" class="width-10" id="bb3_p8_4" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p8_4; ?>"/>
	</div>
	 <div class="div_cont_preg">
		<span class="width-25" style="float: left; width: 28%; "><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Redes sociales</span>
		<input type="text" class="width-10" id="bb3_p8_5" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p8_5; ?>"/>
	</div>
	<span id="error_bb3_p8" style="color:red;"></span><input type="button" id="save_bb3_p8" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb3_p8');"/><br/>
 </div>	 
		 
<div id="pastilla_bb3_p9" class="pastilla_incompleta" onClick="visibilitat('bb3_p9');"><div id="rectangle_bb3_p9" class="rectangle_negre"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 9</span> ·  Instrucciones de uso y consumo de materiales y recursos para clientes <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb3_p9" style="margin-bottom: 10px; padding: 15px; display: none;">
	 <p>¿Cuántas guías y recomendaciones de uso tiene activas tu compañía a disposición de los clientes para implicarlos en la consecución de sus objetivos circulares?
	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Recurre al número las guías y recomendaciones de cada tipo que están disponibles en los establecimientos e instalaciones de tu compañía en Balears<span style="color:#ffa101;">]</span></span></p>
	 <div class="div_cont_preg">
		<span class="width-40" style="float: left; width: 35%"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Ahorro de energía en sistemas de iluminación</span>
		<input type="text" class="width-10" id="bb3_p9_1" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p9_1; ?>"/>
	</div>
	 <div class="div_cont_preg">
		<span class="width-40" style="float: left; width: 35% "><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Ahorro de energía en sistemas de climatización</span>
		<input type="text" class="width-10" id="bb3_p9_2" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p9_2; ?>"/>
	</div>
	 <div class="div_cont_preg">
		<span class="width-40" style="float: left; width: 35% "><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Ahorro de agua en aseos y baños</span>
		<input type="text" class="width-10" id="bb3_p9_3" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p9_3; ?>"/>
	</div>
	 <div class="div_cont_preg">
		<span class="width-40" style="float: left; width: 35%"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Recambio de toallas y ropa de cama</span>
		<input type="text" class="width-10" id="bb3_p9_4" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p9_4; ?>"/>
	</div>
	 <div class="div_cont_preg">
		<span class="width-40" style="float: left; width: 35% "><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Consumo de menaje y cubertería</span>
		<input type="text" class="width-10" id="bb3_p9_5" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p9_5; ?>"/>
	</div>
	 <div class="div_cont_preg">
		<span class="width-40" style="float: left; width: 35% "><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Servicio de bufés</span>
		<input type="text" class="width-10" id="bb3_p9_6" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p9_6; ?>"/>
	</div>
	 <div class="div_cont_preg">
		<span class="width-40" style="float: left; width: 35%"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Separación de residuos y reciclaje</span>
		<input type="text" class="width-10" id="bb3_p9_7" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p9_7; ?>"/>
	</div>
	<br/>
	 <span style="color: #ffa101; cursor: pointer;" onClick="show_est('est_bb3_p9')"><img src="img/add_icon.png" style="vertical-align:middle" /> Mi <i>portfolio</i> de establecimientos</span>
	 <div id ="est_bb3_p9" style="display: none;margin-bottom: -120px; margin-top: -10px; ">
		 <table style="width: 100%;" class="table taula_dt" id="table_bb3_p9">
			<thead>
				<td style="display: none;"></td>
				<td></td>
				<td style="width: 10%; text-align: center;">Ahorro de energía en sistemas de iluminación</td>
				<td style="width: 10%; text-align: center;">Ahorro de energía en sistemas de climatización</td>
				<td style="width: 10%; text-align: center;">Ahorro de agua en aseos y baños</td>
				<td style="width: 10%; text-align: center;">Recambio de toallas y ropa de cama</td>
				<td style="width: 10%; text-align: center;">Consumo de menaje y cubertería</td>
				<td style="width: 10%; text-align: center;">Servicio de bufés</td>
				<td style="width: 10%; text-align: center;">Separación de residuos y reciclaje</td>
			</thead>
			 <tbody>
			 <?php for ($i=0; $i<count($array_est_preguntes); $i++) { ?>
			 <tr>
				<td style="display: none;"><input type="hidden" id="bb3_p9_estId_<?php echo $array_est_preguntes[$i]["id_est"]; ?>" value="<?php echo $array_est_preguntes[$i]["id_est"]; ?>"/></td>
				<td style="width: 150px;"><?php echo $array_est_preguntes[$i]["establiment"]; ?></td>
				<td style="width: 125px; text-align: center;"><input type="text" style="width: 115px;" id="est_bb3_p9_1_<?php echo $array_est_preguntes[$i]["id_est"]; ?>" value="<?php echo (!is_null($array_est_preguntes[$i]["bb3_p9_1"]) && $array_est_preguntes[$i]["bb3_p9_1"]>=0 ? number_format($array_est_preguntes[$i]["bb3_p9_1"],0,",",".") : ""); ?>"/></td>
				<td style="width: 125px; text-align: center;"><input type="text" style="width: 115px;" id="est_bb3_p9_2_<?php echo $array_est_preguntes[$i]["id_est"]; ?>" value="<?php echo (!is_null($array_est_preguntes[$i]["bb3_p9_2"]) && $array_est_preguntes[$i]["bb3_p9_2"]>=0 ? number_format($array_est_preguntes[$i]["bb3_p9_2"],0,",",".") : ""); ?>"/></td>
				<td style="width: 125px; text-align: center;"><input type="text" style="width: 115px;" id="est_bb3_p9_3_<?php echo $array_est_preguntes[$i]["id_est"]; ?>" value="<?php echo (!is_null($array_est_preguntes[$i]["bb3_p9_3"]) && $array_est_preguntes[$i]["bb3_p9_3"]>=0 ? number_format($array_est_preguntes[$i]["bb3_p9_3"],0,",",".") : ""); ?>"/></td>
				<td style="width: 125px; text-align: center;"><input type="text" style="width: 115px;" id="est_bb3_p9_4_<?php echo $array_est_preguntes[$i]["id_est"]; ?>" value="<?php echo (!is_null($array_est_preguntes[$i]["bb3_p9_4"]) && $array_est_preguntes[$i]["bb3_p9_4"]>=0 ? number_format($array_est_preguntes[$i]["bb3_p9_4"],0,",",".") : ""); ?>"/></td>
				<td style="width: 125px; text-align: center;"><input type="text" style="width: 115px;" id="est_bb3_p9_5_<?php echo $array_est_preguntes[$i]["id_est"]; ?>" value="<?php echo (!is_null($array_est_preguntes[$i]["bb3_p9_5"]) && $array_est_preguntes[$i]["bb3_p9_5"]>=0 ? number_format($array_est_preguntes[$i]["bb3_p9_5"],0,",",".") : ""); ?>"/></td>
				<td style="width: 125px; text-align: center;"><input type="text" style="width: 115px;" id="est_bb3_p9_6_<?php echo $array_est_preguntes[$i]["id_est"]; ?>" value="<?php echo (!is_null($array_est_preguntes[$i]["bb3_p9_6"]) && $array_est_preguntes[$i]["bb3_p9_6"]>=0 ? number_format($array_est_preguntes[$i]["bb3_p9_6"],0,",",".") : ""); ?>"/></td>
				<td style="width: 125px; text-align: center;"><input type="text" style="width: 115px;" id="est_bb3_p9_7_<?php echo $array_est_preguntes[$i]["id_est"]; ?>" value="<?php echo (!is_null($array_est_preguntes[$i]["bb3_p9_7"]) && $array_est_preguntes[$i]["bb3_p9_7"]>=0 ? number_format($array_est_preguntes[$i]["bb3_p9_7"],0,",",".") : ""); ?>"/></td>
			 </tr>
			 <?php } ?>
				 </tbody>
		 </table>
	</div>
	<br/><br/>
	<p><span style="font-size: 13px;"><span style="color:#ffa101;">[</span>La información desagregada por establecimiento no es obligatoria, pero su no disponibilidad compromete la calidad de los resultados del índice de progreso circular que obtendrás por establecimiento.<span style="color:#ffa101;">]</span></span></p>
	<span id="error_bb3_p9" style="color:red;"></span><input type="button" id="save_bb3_p9" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb3_p9');"/><br/>
 </div>	 
		 
		 
 <div id="pastilla_bb3_p10" class="pastilla_incompleta" onClick="visibilitat('bb3_p10');"><div id="rectangle_bb3_p10" class="rectangle_negre"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 10</span> ·  Esquema de recompensas e incentivos <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb3_p10" style="margin-bottom: 10px; padding: 15px; display: none;">
	 <p>¿Qué mecanismos dispone tu compañía para fomentar una participación real y efectiva de los clientes en el cumplimiento de sus objetivos circulares?
	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Marca tantas cuestiones como sea necesario atendiendo a los mecanismos activos en los establecimientos de Balears<span style="color:#ffa101;">]</span></span></p>
	 <div style="padding-top: 0px;">
		<span class="width-45" style="margin-left: 0px; float: left;"><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;&nbsp;Obsequios</span>
		<input name="bb3_p10_1" id="bb3_p10_1" style="float: left;" type="checkbox" value="1" <?php if ($bb3_p10_1) echo "checked"; ?> >
	</div>
	 <div style="padding-top: 0px;">
		<span class="width-45" style="margin-left: 0px; float: left;"><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;&nbsp;Acceso a servicios e instalaciones no contratadas previamente</span>
		<input name="bb3_p10_2" id="bb3_p10_2" style="float: left;" type="checkbox" value="1" <?php if ($bb3_p10_2) echo "checked"; ?> >
	</div>
	 <div style="padding-top: 0px;">
		<span class="width-45" style="margin-left: 0px; float: left;"><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;&nbsp;Bonificaciones en próximas estancias	</span>
		<input name="bb3_p10_3" id="bb3_p10_3" style="float: left;" type="checkbox" value="1" <?php if ($bb3_p10_3) echo "checked"; ?> >
	</div>
	 <span><br/>O, por el contrario, </span>
	 <div style="padding-top: 0px;">
		<span class="width-45" style="margin-left: 0px; float: left;"><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;&nbsp;La compañía no dispone de este tipo de mecanismos</span>
		<input name="bb3_p10_4" id="bb3_p10_4" style="float: left;" type="checkbox" value="1" <?php if ($bb3_p10_4) echo "checked"; ?> >
	</div><br/>
	<span id="error_bb3_p10" style="color:red;"></span><input type="button" id="save_bb3_p10" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb3_p10');"/><br/>
 </div>
		 
		 	 
<div id="pastilla_bb3_p11" class="pastilla_incompleta" onClick="visibilitat('bb3_p11');"><div id="rectangle_bb3_p11" class="rectangle_negre"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 11</span> · Incorporación del <i>feedback</i> de clientes <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>

 <div id ="bb3_p11" style="margin-bottom: 15px; padding: 15px; display: none;">
	 <p>¿Cuál es, aproximadamente, el número de sugerencias o propuestas de mejora de clientes que tu compañía recoge anualmente en sus establecimientos relacionadas con la implementación de buenas prácticas circulares?
		 <br/>
		 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Atiende al número de sugerencias recogidas en el conjunto de establecimientos de Balears a lo largo del ejercicio 2022<span style="color:#ffa101;">]</span></span></p>
	 <div class="div_cont_preg">
		<span class="width-25" style="float: left; margin-left: 0px;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Sugerencias y propuestas</span>
		<input type="text" class="width-10" id="bb3_p11_1" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p11_1; ?>" />
	</div>
	<span id="error_bb3_p11" style="color:red;"></span><input type="button" id="save_bb3_p11" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb3_p11');"/><br/>
 </div>
