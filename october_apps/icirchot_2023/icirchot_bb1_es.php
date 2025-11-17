
<p><span style="color: #ffa101; font-size: 18px;">BB1 · RECURSOS DISPONIBLES</span><br/> Mide el progreso circular a partir de la capacidad que tu compañía dispone para reinvertir, reinventarse y reorganizarse.</p>
 <!-- VECTOR 1.1-->
 <span class="vector_titular">VECTOR 1.1 · INVERSIÓN</span>
 <div style="border-bottom: 1px solid #ffa101; width: 100%; padding-top: 0px; margin-top: -10px;"></div>
 <p>Proyectos orientados a ampliar o mejorar el capital físico, el capital humano o el capital tecnológico de tu compañía.</p>
 <div id="pastilla_bb1_p1" class="pastilla_incompleta" onClick="visibilitat('bb1_p1');"><div id="rectangle_bb1_p1" class="rectangle_negre"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 1</span> ·  Capacidad de inversión <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb1_p1" style="margin-bottom: 10px; padding: 15px;">
	 <p>¿Cuál es el volumen de capital destinado durante los tres últimos ejercicios a ampliar o mejorar la dotación de recursos de tu compañía?
	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Recurre al concepto de gastos de capital (o <i>capital expenditure</i>, CAPEX) para el periodo 2020-2022, correspondientes a los establecimientos y servicios centrales situados en Balears<span style="color:#ffa101;">]</span></span></p>
	 <div class="div_cont_preg">
		<span class="width-20" style="margin-left: 0px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 15px; background-position: 60% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb1_p1_1');" onMouseOut="javascript:hide('tooltip_bb1_p1_1');"><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;&nbsp;Capital físico</span>
		<input type="text" class="width-10" id="bb1_p1_1" onkeypress="return permite(event, 'num')" value="<?php echo $bb1_p1_1; ?>"/>
		<span class="width-10">&nbsp;&nbsp;Euros</span>
	</div>
	 <div class="div_cont_preg">
		<span class="width-20" style="margin-left: 0px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 15px; background-position: 70% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb1_p1_2');" onMouseOut="javascript:hide('tooltip_bb1_p1_2');"><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;&nbsp;Capital humano</span>
		<input type="text" class="width-10" id="bb1_p1_2" onkeypress="return permite(event, 'num')" value="<?php echo $bb1_p1_2; ?>"/>
		<span class="width-10">&nbsp;&nbsp;Euros</span>
	</div>
	 <div class="div_cont_preg">
		<span class="width-20" style="margin-left: 0px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 15px; background-position: 85% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb1_p1_3');" onMouseOut="javascript:hide('tooltip_bb1_p1_3');"><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;&nbsp;Capital tecnológico</span>
		<input type="text" class="width-10" id="bb1_p1_3" onkeypress="return permite(event, 'num')" value="<?php echo $bb1_p1_3; ?>"/>
		<span class="width-10">&nbsp;&nbsp;Euros</span>
	</div>
	<span id="error_bb1_p1" style="color:red;"></span><input type="button" id="save_bb1_p1" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb1_p1');"/><br/>
 </div>


 <div id="pastilla_bb1_p2" class="pastilla" onClick="visibilitat('bb1_p2');"><div id="rectangle_bb1_p2" class="rectangle_taronja"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 2</span> ·  Orientación circular de la inversión <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb1_p2" style="margin-bottom: 15px; padding: 15px; display: none;">
	 <p>¿Qué porcentaje de la inversión realizada durante los tres últimos ejercicios en los capítulos que se proponen a continuación se puede vincular a la implementación de buenas prácticas circulares?
	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Recurre al concepto de gastos de capital (o <i>capital expenditure</i>, CAPEX) para el periodo 2020-2022, correspondientes a los establecimientos y servicios centrales situados en Balears<span style="color:#ffa101;">]</span></span></p>
	 <div class="div_cont_preg">
		<span class="width-30" style="float: left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Infraestructuras y equipos</span>
		<input type="text" class="width-10" id="bb1_p2_1" onkeypress="return permite(event, 'num')" value="<?php echo $bb1_p2_1; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%</span>
	</div>
	 <div class="div_cont_preg">
		<span class="width-30" style="float: left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Planes de formación de trabajadores</span>
		<input type="text" class="width-10" id="bb1_p2_2" onkeypress="return permite(event, 'num')" value="<?php echo $bb1_p2_2; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%</span>
	</div>
	 <div class="div_cont_preg">
		<span class="width-30" style="float: left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Equipos e integración tecnológica</span>
		<input type="text" class="width-10" id="bb1_p2_3" onkeypress="return permite(event, 'num')" value="<?php echo $bb1_p2_3; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%<ss/span>
	</div>
			<br/>
	 <span style="color: #ffa101; cursor: pointer;" onClick="show_est('est_bb1_p2')"><img src="img/add_icon.png" style="vertical-align:middle" /> Mi <i>portfolio</i> de establecimientos</span>
	 <div id ="est_bb1_p2" style="display: none; margin-bottom: -100px;  padding-top:10px;">
		 <table style="width: 70%;" class="table taula_dt" id="table_bb1_p2">
			<thead>
				<td style="display: none;"></td>
				<td style="width:20%;"></td>
				<td style="width: 10%; text-align: center;">Infraestructuras y equipos</td>
				<td></td>
				<td style="width: 10%; text-align: center;">Planes de formación de trabajadores</td>
				<td></td>
				<td style="width: 10%; text-align: center;">Equipos e integración tecnológica</td>
				<td></td>
			</thead>
			 <tbody>
			 <?php for ($i=0; $i<count($array_est_preguntes); $i++) { ?>
			 <tr>
				<td style="display: none;"><input type="hidden" id="bb1_p2_estId_<?php echo $array_est_preguntes[$i]["id_est"]; ?>" value="<?php echo $array_est_preguntes[$i]["id_est"]; ?>"/></td>
				<td style="width: 200px;"><?php echo $array_est_preguntes[$i]["establiment"]; ?></td>
				<td style="width: 150px; text-align: center;"><input type="text" style="width: 130px;" id="est_bb1_p2_1_<?php echo $array_est_preguntes[$i]["id_est"]; ?>" value="<?php echo ($array_est_preguntes[$i]["bb1_p2_1"]=="" ? "" : number_format($array_est_preguntes[$i]["bb1_p2_1"],1,",",".")); ?>"/></td>
				<td style="width: 50px; text-align: left;">%</td>
				<td style="width:  150px; text-align: center;"><input type="text" style="width: 130px;" id="est_bb1_p2_2_<?php echo $array_est_preguntes[$i]["id_est"]; ?>" value="<?php echo ($array_est_preguntes[$i]["bb1_p2_2"]=="" ? "" : number_format($array_est_preguntes[$i]["bb1_p2_2"],1,",",".")); ?>"/></td>
				<td style="width: 50px; text-align: left;">%</td>
				<td style="width:  150px; text-align: center;"><input type="text" style="width: 130px;" id="est_bb1_p2_3_<?php echo $array_est_preguntes[$i]["id_est"]; ?>" value="<?php echo ($array_est_preguntes[$i]["bb1_p2_3"]=="" ? "" : number_format($array_est_preguntes[$i]["bb1_p2_3"],1,",",".")); ?>"/></td>
				<td style="width: 50px; text-align: left;">%</td>
			 </tr>
			 <?php } ?>
				 </tbody>
		 </table>
	</div>
	<br/><br/>
	<p><span style="font-size: 13px;"><span style="color:#ffa101;">[</span>La información desagregada por establecimiento no es obligatoria, pero su no disponibilidad compromete la calidad de los resultados del índice de progreso circular que obtendrás por establecimiento.<span style="color:#ffa101;">]</span></span></p>
	
	<span id="error_bb1_p2" style="color:red;"></span><input type="button" id="save_bb1_p2" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb1_p2');"/><br/>
 </div>


 <div id="pastilla_bb1_p3" class="pastilla" onClick="visibilitat('bb1_p3');"><div id="rectangle_bb1_p3" class="rectangle_taronja"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 3</span> · Gestión de instalaciones y equipos <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb1_p3" style="margin-bottom: 15px; padding: 15px; display: none;">
	 <p>Si tu compañía dispone de un inventario sobre el mobiliario y equipamiento de cada uno de los establecimientos y servicios centrales, ¿qué tipo de información incluye?
	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Marca tantas cuestiones como sea necesario, atendiendo al <i>portfolio</i> balear<span style="color:#ffa101;">]</span></span></p>
	 <div style="padding-top: 0px;">
		<span class="width-40"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Certificación energética</span>
		<input name="bb1_p3_1" id="bb1_p3_1" style="float: left;" type="checkbox" value="1" <?php if ($bb1_p3_1) echo "checked"; ?> />
	</div>
	 <div style="padding-top: 0px;">
		<span class="width-40"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Fecha de adquisición</span>
		<input name="bb1_p3_2" id="bb1_p3_2" style="float: left;" type="checkbox" value="1" <?php if ($bb1_p3_2) echo "checked"; ?> >
	</div>
	 <div  style="padding-top: 0px;">
		<span class="width-40"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Estado de amortización</span>
		<input name="bb1_p3_3" id="bb1_p3_3" style="float: left;" type="checkbox" value="1" <?php if ($bb1_p3_3) echo "checked"; ?> >
	</div>
	 <div style="padding-top: 0px;">
		<span class="width-40"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Reparaciones efectuadas</span>
		<input name="bb1_p3_4" id="bb1_p3_4" style="float: left;" type="checkbox" value="1" <?php if ($bb1_p3_4) echo "checked"; ?> >
	</div>
	 <span><br/>O, por el contrario, </span>
	 <div style="padding-top: 0px;">
		<span class="width-40"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;La compañía no dispone de este tipo de inventario</span>
		<input name="bb1_p3_5" id="bb1_p3_5" style="float: left;" type="checkbox" value="1" <?php if ($bb1_p3_5) echo "checked"; ?> >
	</div>
	<span id="error_bb1_p3" style="color:red;"></span><input type="button" id="save_bb1_p3" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb1_p3');"/><br/>
 </div>

 <div id="pastilla_bb1_p4" class="pastilla" onClick="visibilitat('bb1_p4');"><div id="rectangle_bb1_p4" class="rectangle_taronja"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 4</span> · Ahorro de materiales y recursos <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb1_p4" style="margin-bottom: 15px; padding: 15px; display: none;">
	 <p>¿En qué grado se valora en tu compañía el impacto de las nuevas inversiones sobre los aspectos que se señalan a continuación? 
	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Si alguno de los aspectos no se tiene en cuenta en las decisiones de inversión, marca la opción ‘Bajo’<span style="color:#ffa101;">]</span></span></p>
	 <table style="width: 50%;">
	 	<tr>
			<td></td>
			<td style="width: 15%;">
				<span style="background-image: url('img/pregunta3.png'); background-repeat: no-repeat; background-size: 10px; background-position: 100% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb1_p4_alto');" onMouseOut="javascript:hide('tooltip_bb1_p4_alto');">Alto&nbsp;&nbsp;&nbsp;</span>
			</td>
			<td style="width: 15%;">
				<span style="background-image: url('img/pregunta3.png'); background-repeat: no-repeat; background-size: 10px; background-position: 100% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb1_p4_medio');" onMouseOut="javascript:hide('tooltip_bb1_p4_medio');">Medio&nbsp;&nbsp;&nbsp;</span>
			</td>
			<td style="width: 15%;">
				<span style="background-image: url('img/pregunta3.png'); background-repeat: no-repeat; background-size: 10px; background-position: 100% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb1_p4_bajo');" onMouseOut="javascript:hide('tooltip_bb1_p4_bajo');">Bajo&nbsp;&nbsp;&nbsp;</span>
			</td>
		</tr>
		 <tr>
			 <td>
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Estructura de costes</span>
			 </td>
			 <td>
				 <input name="bb1_p4_1[]" style="float: left; margin-left: 10px;" type="checkbox" value="3" <?php if ($bb1_p4_1 == 3) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p4_1[]" style="float: left; margin-left: 13px;" type="checkbox" value="2" <?php if ($bb1_p4_1 == 2) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p4_1[]" style="float: left; margin-left: 10px;" type="checkbox" value="1" <?php if ($bb1_p4_1 == 1) echo "checked"; ?> />
			 </td>
		 </tr>
		 <tr>
			 <td>
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Volumen de ingresos</span>
			 </td>
			 <td>
				 <input name="bb1_p4_2[]" style="float: left; margin-left: 10px;" type="checkbox" value="3" <?php if ($bb1_p4_2 == 3) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p4_2[]" style="float: left; margin-left: 13px;" type="checkbox" value="2" <?php if ($bb1_p4_2 == 2) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p4_2[]" style="float: left; margin-left: 10px;" type="checkbox" value="1" <?php if ($bb1_p4_2 == 1) echo "checked"; ?> />
			 </td>
		 </tr>
		 <tr>
			 <td>
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Recuperación de la inversión</span>
			 </td>
			 <td>
				 <input name="bb1_p4_3[]" style="float: left; margin-left: 10px;" type="checkbox" value="3" <?php if ($bb1_p4_3 == 3) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p4_3[]" style="float: left; margin-left: 13px;" type="checkbox" value="2" <?php if ($bb1_p4_3 == 2) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p4_3[]" style="float: left; margin-left: 10px;" type="checkbox" value="1" <?php if ($bb1_p4_3 == 1) echo "checked"; ?> />
			 </td>
		 </tr>
		 <tr>
			 <td>
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Consumo de materiales y recursos</span>
			 </td>
			 <td>
				 <input name="bb1_p4_4[]" style="float: left; margin-left: 10px;" type="checkbox" value="3" <?php if ($bb1_p4_4 == 3) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p4_4[]" style="float: left; margin-left: 13px;" type="checkbox" value="2" <?php if ($bb1_p4_4 == 2) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p4_4[]" style="float: left; margin-left: 10px;" type="checkbox" value="1" <?php if ($bb1_p4_4 == 1) echo "checked"; ?> />
			 </td>
		 </tr>
		 <tr>
			 <td>
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Calidad percibida</span>
			 </td>
			 <td>
				 <input name="bb1_p4_5[]" style="float: left; margin-left: 10px;" type="checkbox" value="3" <?php if ($bb1_p4_5 == 3) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p4_5[]" style="float: left; margin-left: 13px;" type="checkbox" value="2" <?php if ($bb1_p4_5 == 2) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p4_5[]" style="float: left; margin-left: 10px;" type="checkbox" value="1" <?php if ($bb1_p4_5 == 1) echo "checked"; ?> />
			 </td>
		 </tr>
	 </table>
	<span id="error_bb1_p4" style="color:red;"></span><input type="button" id="save_bb1_p4" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb1_p4');"/><br/>
 </div>


 <!-- VECTOR 1.2 -->
 <br/><br/>
 <span class="vector_titular">VECTOR 1.2 · INNOVACIÓN</span>
 <div style="border-bottom: 1px solid #ffa101; width: 100%; padding-top: 0px; margin-top: -10px;"></div>
 <p>Creación o modernización de la propuesta de productos y servicios, los procesos de gestión y los canales de promoción y comercialización de tu compañía.</p>
 <div id="pastilla_bb1_p5" class="pastilla_incompleta" onClick="visibilitat('bb1_p5');"><div id="rectangle_bb1_p5" class="rectangle_negre"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 5</span> ·  Innovación en productos y servicios <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>

 <div id ="bb1_p5" style="margin-bottom: 15px; padding: 15px; display: none;">
	 <p>¿Qué porcentaje de la plantilla de trabajadores de los servicios centrales de tu compañía está vinculado al desarrollo de nuevos productos y servicios?
		 <br/></p>
	 <div class="div_cont_preg">
		<span class="width-25" style="float: left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Trabajadores de servicios centrales</span>
		<input type="text" class="width-10" id="bb1_p5_1" onkeypress="return permite(event, 'num')" value="<?php echo $bb1_p5_1; ?>" />
		<span class="width-10">&nbsp;&nbsp;%</span>
	</div>
	<span id="error_bb1_p5" style="color:red;"></span><input type="button" id="save_bb1_p5" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb1_p5');"/><br/>
 </div>


 <div id="pastilla_bb1_p6" class="pastilla" onClick="visibilitat('bb1_p6');"><div id="rectangle_bb1_p6" class="rectangle_taronja"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 6</span> ·  Innovación en la gestión y comercialización <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb1_p6" style="margin-bottom: 15px; padding: 15px; display: none;">
	 <p>¿Dónde se sitúa, aproximadamente, el grado de integración digital de tu compañía en los procesos de gestión que se señalan a continuación? 

	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Recurre a la operativa implementada en los establecimientos y servicios centrales situados en Balears<span style="color:#ffa101;">]</span></span></p>
	 <table style="width: 50%;">
	 	<tr>
			<td></td>
			<td style="width: 15%;">
				<span style="background-image: url('img/pregunta3.png'); background-repeat: no-repeat; background-size: 10px; background-position: 100% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb1_p6_alto');" onMouseOut="javascript:hide('tooltip_bb1_p6_alto');">Alto&nbsp;&nbsp;&nbsp;</span>
			</td>
			<td style="width: 15%;">
				<span style="background-image: url('img/pregunta3.png'); background-repeat: no-repeat; background-size: 10px; background-position: 100% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb1_p6_medio');" onMouseOut="javascript:hide('tooltip_bb1_p6_medio');">Medio&nbsp;&nbsp;&nbsp;</span>
			</td>
			<td style="width: 15%;">
				<span style="background-image: url('img/pregunta3.png'); background-repeat: no-repeat; background-size: 10px; background-position: 100% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb1_p6_bajo');" onMouseOut="javascript:hide('tooltip_bb1_p6_bajo');">Bajo&nbsp;&nbsp;&nbsp;</span>
			</td>
		</tr>
		 <tr>
			 <td>
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Reservas</span>
			 </td>
			 <td>
				 <input name="bb1_p6_1[]" style="float: left; margin-left: 10px;" type="checkbox" value="3" <?php if ($bb1_p6_1 == 3) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p6_1[]" style="float: left; margin-left: 14px;" type="checkbox" value="2" <?php if ($bb1_p6_1 == 2) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p6_1[]" style="float: left; margin-left: 10px;" type="checkbox" value="1" <?php if ($bb1_p6_1 == 1) echo "checked"; ?> />
			 </td>
		 </tr>
		 <tr>
			 <td>
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Facturación a clientes</span>
			 </td>
			 <td>
				 <input name="bb1_p6_2[]" style="float: left; margin-left: 10px;" type="checkbox" value="3" <?php if ($bb1_p6_2 == 3) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p6_2[]" style="float: left; margin-left: 14px;" type="checkbox" value="2" <?php if ($bb1_p6_2 == 2) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p6_2[]" style="float: left; margin-left: 10px;" type="checkbox" value="1" <?php if ($bb1_p6_2 == 1) echo "checked"; ?> />
			 </td>
		 </tr>
		 <tr>
			 <td>
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Inventarios</span>
			 </td>
			 <td>
				 <input name="bb1_p6_3[]" style="float: left; margin-left: 10px;" type="checkbox" value="3" <?php if ($bb1_p6_3 == 3) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p6_3[]" style="float: left; margin-left: 14px;" type="checkbox" value="2" <?php if ($bb1_p6_3 == 2) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p6_3[]" style="float: left; margin-left: 10px;" type="checkbox" value="1" <?php if ($bb1_p6_3 == 1) echo "checked"; ?> />
			 </td>
		 </tr>
		 <tr>
			 <td>
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Pedidos a proveedores</span>
			 </td>
			 <td>
				 <input name="bb1_p6_4[]" style="float: left; margin-left: 10px;" type="checkbox" value="3" <?php if ($bb1_p6_4 == 3) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p6_4[]" style="float: left; margin-left: 14px;" type="checkbox" value="2" <?php if ($bb1_p6_4 == 2) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p6_4[]" style="float: left; margin-left: 10px;" type="checkbox" value="1" <?php if ($bb1_p6_4 == 1) echo "checked"; ?> />
			 </td>
		 </tr>
		 <tr>
			 <td>
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Partes de incidencias</span>
			 </td>
			 <td>
				 <input name="bb1_p6_5[]" style="float: left; margin-left: 10px;" type="checkbox" value="3" <?php if ($bb1_p6_5 == 3) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p6_5[]" style="float: left; margin-left: 14px;" type="checkbox" value="2" <?php if ($bb1_p6_5 == 2) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p6_5[]" style="float: left; margin-left: 10px;" type="checkbox" value="1" <?php if ($bb1_p6_5 == 1) echo "checked"; ?> />
			 </td>
		 </tr>
		 <tr>
			 <td>
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Relaciones laborales</span>
			 </td>
			 <td>
				 <input name="bb1_p6_6[]" style="float: left; margin-left: 10px;" type="checkbox" value="3" <?php if ($bb1_p6_6 == 3) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p6_6[]" style="float: left; margin-left: 14px;" type="checkbox" value="2" <?php if ($bb1_p6_6 == 2) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p6_6[]" style="float: left; margin-left: 10px;" type="checkbox" value="1" <?php if ($bb1_p6_6 == 1) echo "checked"; ?> />
			 </td>
		 </tr>
		 <tr>
			 <td>
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Auditorías internas</span>
			 </td>
			 <td>
				 <input name="bb1_p6_7[]" style="float: left; margin-left: 10px;" type="checkbox" value="3" <?php if ($bb1_p6_7 == 3) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p6_7[]" style="float: left; margin-left: 14px;" type="checkbox" value="2" <?php if ($bb1_p6_7 == 2) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p6_7[]" style="float: left; margin-left: 10px;" type="checkbox" value="1" <?php if ($bb1_p6_7 == 1) echo "checked"; ?> />
			 </td>
		 </tr>
	 </table>
	 <br/>
	 <span style="color: #ffa101; cursor: pointer;" onClick="show_est('est_bb1_p6')"><img src="img/add_icon.png" style="vertical-align:middle" /> Mi <i>portfolio</i> de establecimientos</span>
	 <br/>
	 <div id ="est_bb1_p6" style="display: none; padding: 10px; margin-bottom: -100px;  padding-top:10px;">
		 <table style="width: 100%; " class="table taula_dt" id="table_bb1_p6_est">
			<thead>
				<td style="display: none;"></td>
				<td></td>
				<td style="width: 115px; max-width: 115px; text-align: center;">Reservas</td>
				<td style="width: 115px; max-width: 115px; text-align: center;">Facturación clientes</td>
				<td style="width: 115px; max-width: 115px; text-align: center;">Inventarios</td>
				<td style="width: 115px; max-width: 115px; text-align: center;">Pedidos a proveedores</td>
				<td style="width: 115px; max-width: 115px; text-align: center;">Partes de incidencias</td>
				<td style="width: 115px; max-width: 115px; text-align: center; ">Relaciones laborales</td>
				<td style="width: 115px; max-width: 115px; text-align: center; ">Auditorías internas</td>
			</thead>
			 <tbody>
			 <?php for ($i=0; $i<count($array_est_preguntes); $i++) { ?>
			 <tr>
				<td style="display: none;"><input type="hidden" id="bb1_p6_estId_<?php echo $array_est_preguntes[$i]["id_est"]; ?>" value="<?php echo $array_est_preguntes[$i]["id_est"]; ?>"/></td>
				<td style="vertical-align: top; width: 120px;"><?php echo $array_est_preguntes[$i]["establiment"]; ?></td>
				<td style="text-align: center;">
					<select id="bb1_p6_1_h<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="width: 105px;">
						<option value="-1"></option>
						<option value="3" <?php if ($array_est_preguntes[$i]["bb1_p6_1"]==3) echo "selected" ?>>Alto</option>
						<option value="2" <?php if ($array_est_preguntes[$i]["bb1_p6_1"]==2) echo "selected" ?>>Medio</option>
						<option value="1" <?php if ($array_est_preguntes[$i]["bb1_p6_1"]==1) echo "selected" ?>>Bajo</option>
					</select>
				</td>
				<td style="text-align: center;">
					<select id="bb1_p6_2_h<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="width: 103px;">
						<option value="-1"></option>
						<option value="3" <?php if ($array_est_preguntes[$i]["bb1_p6_2"]==3) echo "selected" ?>>Alto</option>
						<option value="2" <?php if ($array_est_preguntes[$i]["bb1_p6_2"]==2) echo "selected" ?>>Medio</option>
						<option value="1" <?php if ($array_est_preguntes[$i]["bb1_p6_2"]==1) echo "selected" ?>>Bajo</option>
					</select>
				</td>
				<td style="text-align: center;">
					<select id="bb1_p6_3_h<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="width: 103px;">
						<option value="-1"></option>
						<option value="3" <?php if ($array_est_preguntes[$i]["bb1_p6_3"]==3) echo "selected" ?>>Alto</option>
						<option value="2" <?php if ($array_est_preguntes[$i]["bb1_p6_3"]==2) echo "selected" ?>>Medio</option>
						<option value="1" <?php if ($array_est_preguntes[$i]["bb1_p6_3"]==1) echo "selected" ?>>Bajo</option>
					</select>
				</td>
				<td style="text-align: center;">
					<select id="bb1_p6_4_h<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="width: 105px;">
						<option value="-1"></option>
						<option value="3" <?php if ($array_est_preguntes[$i]["bb1_p6_4"]==3) echo "selected" ?>>Alto</option>
						<option value="2" <?php if ($array_est_preguntes[$i]["bb1_p6_4"]==2) echo "selected" ?>>Medio</option>
						<option value="1" <?php if ($array_est_preguntes[$i]["bb1_p6_4"]==1) echo "selected" ?>>Bajo</option>
					</select>
				</td>
				<td style="text-align: center;">
					<select id="bb1_p6_5_h<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="width: 108px;">
						<option value="-1"></option>
						<option value="3" <?php if ($array_est_preguntes[$i]["bb1_p6_5"]==3) echo "selected" ?>>Alto</option>
						<option value="2" <?php if ($array_est_preguntes[$i]["bb1_p6_5"]==2) echo "selected" ?>>Medio</option>
						<option value="1" <?php if ($array_est_preguntes[$i]["bb1_p6_5"]==1) echo "selected" ?>>Bajo</option>
					</select>
				</td>
				<td style="text-align: center;">
					<select id="bb1_p6_6_h<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="width: 108px;">
						<option value="-1"></option>
						<option value="3" <?php if ($array_est_preguntes[$i]["bb1_p6_6"]==3) echo "selected" ?>>Alto</option>
						<option value="2" <?php if ($array_est_preguntes[$i]["bb1_p6_6"]==2) echo "selected" ?>>Medio</option>
						<option value="1" <?php if ($array_est_preguntes[$i]["bb1_p6_6"]==1) echo "selected" ?>>Bajo</option>
					</select>
				</td>
				<td style="text-align: center;">
					<select id="bb1_p6_7_h<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="width: 108px;">
						<option value="-1"></option>
						<option value="3" <?php if ($array_est_preguntes[$i]["bb1_p6_7"]==3) echo "selected" ?>>Alto</option>
						<option value="2" <?php if ($array_est_preguntes[$i]["bb1_p6_7"]==2) echo "selected" ?>>Medio</option>
						<option value="1" <?php if ($array_est_preguntes[$i]["bb1_p6_7"]==1) echo "selected" ?>>Bajo</option>
					</select>
				</td>
			 </tr>
			 <?php } ?>
			</tbody>
		 </table>
	</div>
	<br/><br/>
	<p><span style="font-size: 13px;"><span style="color:#ffa101;">[</span>La información desagregada por establecimiento no es obligatoria, pero su no disponibilidad compromete la calidad de los resultados del índice de progreso circular que obtendrás por establecimiento.<span style="color:#ffa101;">]</span></span></p>
	<span id="error_bb1_p6" style="color:red;"></span><input type="button" id="save_bb1_p6" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb1_p6');"/><br/>
 </div>


 <!-- VECTOR 1.3 -->
 <br/><br/>
 <span class="vector_titular">VECTOR 1.3 · GOBERNANZA</span>
 <div style="border-bottom: 1px solid #ffa101; width: 100%; padding-top: 0px; margin-top: -10px;"></div>
 <p>Fijación de objetivos corporativos, estructura jerárquica y definición de funciones, elaboración de protocolos y guías de actuación en tu compañía.</p>
 <div id="pastilla_bb1_p7" class="pastilla_incompleta" onClick="visibilitat('bb1_p7');"><div id="rectangle_bb1_p7" class="rectangle_negre"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 7</span> ·  Estrategia corporativa <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb1_p7" style="margin-bottom: 15px; padding: 15px; display: none;">
	 <p>¿Qué porcentaje de objetivos anuales corporativos están vinculados, actualmente, a la implementación de buenas prácticas circulares?
<br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Tal y como esté contemplado en el último plan estratégico de tu compañía, independientemente que dichos objetivos se hayan o no alcanzado en este momento<span style="color:#ffa101;">]</span></span></p>
	 <div class="div_cont_preg">
		<span class="width-15" style="width: 17%; margin-left:0px;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Objetivos corporativos</span>
		<input type="text" class="width-10" id="bb1_p7_1" value="<?php echo $bb1_p7_1; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%</span>
	</div>
	<span id="error_bb1_p7" style="color:red;"></span><input type="button" id="save_bb1_p7" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb1_p7');"/><br/>
 </div>

 <div id="pastilla_bb1_p8" class="pastilla" onClick="visibilitat('bb1_p8');"><div id="rectangle_bb1_p8" class="rectangle_taronja"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 8</span> ·  Fijación de objetivos circulares <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb1_p8" style="margin-bottom: 15px; padding: 15px; display: none;">
	 <p>¿Qué características de los establecimientos guían o condicionan, en estos momentos, la implementación de buenas prácticas circulares en el <i>portfolio</i> balear de tu compañía? 
	<br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Valoralás en una escala de 1 a 5, de menor a mayor importancia<span style="color:#ffa101;">]</span></span></p>
	 <table style="width: 60%;">
	 	<tr>
			<td></td>
			<td style="width: 10%;">
				<span>&nbsp;&nbsp;&nbsp;&nbsp;1</span>
			</td>
			<td style="width: 10%;">
				<span>&nbsp;&nbsp;&nbsp;&nbsp;2</span>
			</td>
			<td style="width: 10%;">
				<span>&nbsp;&nbsp;&nbsp;&nbsp;3</span>
			</td>
			<td style="width: 10%;">
				<span>&nbsp;&nbsp;&nbsp;&nbsp;4</span>
			</td>
			<td style="width: 10%;">
				<span>&nbsp;&nbsp;&nbsp;&nbsp;5</span>
			</td>
		</tr>
		 <tr>
			 <td>
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Tamaño</span>
			 </td>
			 <td>
				 <input name="bb1_p8_1[]" style="float: left; margin-left: 10px;" type="checkbox" value="1" <?php if ($bb1_p8_1 == 1) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p8_1[]" style="float: left; margin-left: 10px;" type="checkbox" value="2" <?php if ($bb1_p8_1 == 2) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p8_1[]" style="float: left; margin-left: 10px;" type="checkbox" value="3" <?php if ($bb1_p8_1 == 3) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p8_1[]" style="float: left; margin-left: 10px;" type="checkbox" value="4" <?php if ($bb1_p8_1 == 4) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p8_1[]" style="float: left; margin-left: 10px;" type="checkbox" value="5" <?php if ($bb1_p8_1 == 5) echo "checked"; ?> />
			 </td>
		 </tr>
		 <tr>
			 <td>
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Categoría</span>s
			 </td>
			 <td>
				 <input name="bb1_p8_2[]" style="float: left; margin-left: 10px;" type="checkbox" value="1" <?php if ($bb1_p8_2 == 1) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p8_2[]" style="float: left; margin-left: 10px;" type="checkbox" value="2" <?php if ($bb1_p8_2 == 2) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p8_2[]" style="float: left; margin-left: 10px;" type="checkbox" value="3" <?php if ($bb1_p8_2 == 3) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p8_2[]" style="float: left; margin-left: 10px;" type="checkbox" value="4" <?php if ($bb1_p8_2 == 4) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p8_2[]" style="float: left; margin-left: 10px;" type="checkbox" value="5" <?php if ($bb1_p8_2 == 5) echo "checked"; ?> />
			 </td>
		 </tr>
		 <tr>
			 <td>
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Ubicación</span>
			 </td>
			 <td>
				 <input name="bb1_p8_3[]" style="float: left; margin-left: 10px;" type="checkbox" value="1" <?php if ($bb1_p8_3 == 1) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p8_3[]" style="float: left; margin-left: 10px;" type="checkbox" value="2" <?php if ($bb1_p8_3 == 2) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p8_3[]" style="float: left; margin-left: 10px;" type="checkbox" value="3" <?php if ($bb1_p8_3 == 3) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p8_3[]" style="float: left; margin-left: 10px;" type="checkbox" value="4" <?php if ($bb1_p8_3 == 4) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p8_3[]" style="float: left; margin-left: 10px;" type="checkbox" value="5" <?php if ($bb1_p8_3 == 5) echo "checked"; ?> />
			 </td>
		 </tr>
		 <tr>
			 <td>
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Régimen de tenencia</span>
			 </td>
			 <td>
				 <input name="bb1_p8_4[]" style="float: left; margin-left: 10px;" type="checkbox" value="1" <?php if ($bb1_p8_4 == 1) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p8_4[]" style="float: left; margin-left: 10px;" type="checkbox" value="2" <?php if ($bb1_p8_4 == 2) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p8_4[]" style="float: left; margin-left: 10px;" type="checkbox" value="3" <?php if ($bb1_p8_4 == 3) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p8_4[]" style="float: left; margin-left: 10px;" type="checkbox" value="4" <?php if ($bb1_p8_4 == 4) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p8_4[]" style="float: left; margin-left: 10px;" type="checkbox" value="5" <?php if ($bb1_p8_4 == 5) echo "checked"; ?> />
			 </td>
		 </tr>
		 <tr>
			 <td>
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Facturación</span>
			 </td>
			 <td>
				 <input name="bb1_p8_5[]" style="float: left; margin-left: 10px;" type="checkbox" value="1" <?php if ($bb1_p8_5 == 1) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p8_5[]" style="float: left; margin-left: 10px;" type="checkbox" value="2" <?php if ($bb1_p8_5 == 2) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p8_5[]" style="float: left; margin-left: 10px;" type="checkbox" value="3" <?php if ($bb1_p8_5 == 3) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p8_5[]" style="float: left; margin-left: 10px;" type="checkbox" value="4" <?php if ($bb1_p8_5 == 4) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p8_5[]" style="float: left; margin-left: 10px;" type="checkbox" value="5" <?php if ($bb1_p8_5 == 5) echo "checked"; ?> />
			 </td>
		 </tr>
		 <tr>
			 <td>
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Consumo actual de materiales y recursos</span>
			 </td>
			 <td>
				 <input name="bb1_p8_6[]" style="float: left; margin-left: 10px;" type="checkbox" value="1" <?php if ($bb1_p8_6 == 1) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p8_6[]" style="float: left; margin-left: 10px;" type="checkbox" value="2" <?php if ($bb1_p8_6 == 2) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p8_6[]" style="float: left; margin-left: 10px;" type="checkbox" value="3" <?php if ($bb1_p8_6 == 3) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p8_6[]" style="float: left; margin-left: 10px;" type="checkbox" value="4" <?php if ($bb1_p8_6 == 4) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb1_p8_6[]" style="float: left; margin-left: 10px;" type="checkbox" value="5" <?php if ($bb1_p8_6 == 5) echo "checked"; ?> />
			 </td>
		 </tr>
	 </table>
	<span id="error_bb1_p8" style="color:red;"></span><input type="button" id="save_bb1_p8" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb1_p8');"/><br/>
 </div>


 <div id="pastilla_bb1_p9" class="pastilla" onClick="visibilitat('bb1_p9');"><div id="rectangle_bb1_p9" class="rectangle_taronja"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 9</span> ·  Implementación de procesos operativos <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb1_p9" style="margin-bottom: 15px; padding: 15px; display: none;">
	 <p>¿Qué porcentaje de tareas estandarizables, aproximadamente, están sujetas a protocolos formalizados conocidos y compartidos por el personal de tu compañía? 
	  <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Recurre, si es necesario, a la situación de un establecimiento ‘tipo’ de tu compañía en Balears<span style="color:#ffa101;">]</span></span></p>
	 <div class="div_cont_preg">
		<span class="width-15" style="width: 8%; margin-left:0px;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Tareas</span>
		<input type="text" id="bb1_p9_1" class="width-10" value="<?php echo $bb1_p9_1; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%</span>
	</div>
	<span id="error_bb1_p9" style="color:red;"></span><input type="button" id="save_bb1_p9" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb1_p9');"/><br/>
 </div>


 <div id="pastilla_bb1_p10" class="pastilla" onClick="visibilitat('bb1_p10');"><div id="rectangle_bb1_p10" class="rectangle_taronja"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 10</span> · Prácticas de monitorización y <i>reporting</i> <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb1_p10" style="margin-bottom: 15px; padding: 15px; display: none;">
	 <p>¿Con qué periodicidad tu compañía genera información útil para seguir su progreso circular? 
	  <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>En términos generales, independientemente de que este proceso se lleve a cabo de manera centralizada o en distintas unidades<span style="color:#ffa101;">]</span></span></p>
	 <div style="margin-left: 0px; padding-top: 0px;">
		<span class="width-15" style="width: 10%; margin-left: 0px;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Periodicidad</span>
		<input type="text" id="bb1_p10_1" class="width-10" <?php if ($bb1_p10_2) echo "disabled"; ?> value="<?php echo $bb1_p10_1; ?>"/>
		<span class="width-10">&nbsp;&nbsp;Meses</span>
	</div>
	 <span>O, en su caso, </span>
	 <div class="div_cont_preg" style="margin-bottom: -8px;">
		<span class="width-30" style="float: left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;La compañía no mantiene este hábito</span>
		<input id="bb1_p10_2" name="bb1_p10_2" style="float: left; margin-top: 7px;" type="checkbox" value="1" <?php if ($bb1_p10_2) echo "checked"; ?> />
	</div><br/><br/><br/>
	<span id="error_bb1_p10" style="color:red;"></span><input type="button" id="save_bb1_p10" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb1_p10');"/><br/>
 </div>


<!-- tooltips -->


 <div class="caselles"  id="tooltip_bb1_p4_alto" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 	Condiciona totalmente la decisión de inversión.
</div>
 <div class="caselles"  id="tooltip_bb1_p4_medio" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 290px;">
 	Condiciona en parte la decisión de inversión.
</div>
 <div class="caselles"  id="tooltip_bb1_p4_bajo" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 280px;">
 	Es indiferente para la decisión de inversión.
</div>


 <div class="caselles"  id="tooltip_bb1_p6_alto" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 75px;">
 	71%-100%
</div>
 <div class="caselles"  id="tooltip_bb1_p6_medio" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 75px;">
 	41%-70%
</div>
 <div class="caselles"  id="tooltip_bb1_p6_bajo" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 75px;">
 	0%-40%
</div>


<div class="caselles"  id="tooltip_bb1_p1_1" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden;">
	Dotación, ampliación o modernización de instalaciones, adquisición de maquinaria y equipos.
</div>
<div class="caselles"  id="tooltip_bb1_p1_2" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden;">
	Creación de nuevos equipos, mejora de las funciones de atracción, retención y formación de talento.
</div>
<div class="caselles"  id="tooltip_bb1_p1_3" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden;">
	Adquisición o renovación de equipos informáticos y de comunicaciones, integración de <i>software</i> y herramientas digitales.
</div>