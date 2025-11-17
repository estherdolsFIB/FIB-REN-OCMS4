
<p><span style="color: #ffa101; font-size: 18px;">BB2 · PROCESOS INTERNOS</span><br/> Mide el progreso circular según la capacidad de tu compañía para configurar una cadena de valor que asegure operativamente la integración de su estrategia circular en los principales procesos internos.</p>
 <!-- VECTOR 1.1-->
 <span class="vector_titular">VECTOR 2.1 · DOTACIÓN DE ACTIVOS</span>
 <div style="border-bottom: 1px solid #ffa101; width: 100%; padding-top: 0px; margin-top: -10px;"></div>
<p>Sobre los materiales y recursos que se utilizan en las construcciones, instalaciones técnicas y red de aguas de tu compañía.</p>
 <div id="pastilla_bb2_p1" class="pastilla_incompleta" onClick="visibilitat('bb2_p1');"><div id="rectangle_bb2_p1" class="rectangle_negre"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 1</span> ·  Durabilidad de edificios e instalaciones <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb2_p1" style="margin-bottom: 10px; padding: 10px;">
	 <p>¿Qué medidas a favor de la protección de edificios y equipamientos están disponibles en los establecimientos e instalaciones de tu compañía en Balears?
	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Marca para cada establecimiento o instalación tantas medidas como sea necesario<span style="color:#ffa101;">]</span></span></p>
		<!--<span class="width-25" style="color:#ffa101; cursor: pointer;" onClick="obri_modal('1openModal_p1_h1')"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Hotel 1</span>
		<input name="bb1_p3_1" style="float: left;" type="checkbox" value="1">-->
	 <div style="margin-bottom: -50px;">
	 	<table style="width: 80%; margin-top: -50px;" class="table" id="table_bb2_p1">
			<thead>
				<td style="display: none; width: 0px;"></td>
				<td style="display: none; width: 0px;"></td>
				<td style="width:150px;"></td>
				<td style="width: 550px;"></td>
			</thead>
			<tbody>
				<?php
				$j=0;
				for ($i=0; $i<count($array_est_preguntes); $i++) { ?>
				<tr>
					<td style="display: none;"><input type="hidden" value="<?php echo $j++; ?>"/></td>
					<td style="display: none;"><input type="hidden" id=bb2_p1_id<?php echo $array_est_preguntes[$i]["id_est"]; ?> value="<?php echo $array_est_preguntes[$i]["id_est"]; ?>"/></td>
					<td  style="vertical-align: top;width:150px;"><span style="color:#ffa101;">&#8226;</span> <?php echo $array_est_preguntes[$i]["establiment"]; ?></td>
					<td><span  style="  width: 550px; cursor: pointer; color: #ffa101;" onclick="visibilitat_bb2_p1(<?php echo $array_est_preguntes[$i]["id_est"]; ?>);"><img src="img/play_icon.png"/> Ver opciones</span></td>
				</tr>
				<tr class="bb2_p1_gen class_bb2_p1_1<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="display: none;">
					<td style="display: none;"><input type="hidden" value="<?php echo $j++; ?>"/></td>
					<td style="display: none;"></td>
					<td></td>
					<td style="border: 1px solid #ffa101; border-bottom: none; padding: 10px; padding-bottom: 7px;">
						<span style="color:#ffa101;">Contra daños en las partes vulnerables</span><br/>
						<span style="float: left; width: 95%;"><span style="color:#ffa101;">&#8226;</span> Bolardos, barreras o bordillos en zonas transitadas por vehículos</span>
						<input name="bb2_p1_1" id="bb2_p1_1_h<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="float: left;" type="checkbox" value="1" <?php if ($array_est_preguntes[$i]["bb2_p1_1"]==1) echo "checked"; ?> />
					</td>
				</tr>
				<tr class="bb2_p1_gen class_bb2_p1_1<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="display: none;">
					<td style="display: none;"><input type="hidden" value="<?php echo $j++; ?>"/></td>
					<td style="display: none;"></td>
					<td></td>
					<td style="border: 1px solid #ffa101; border-bottom: none; border-top: none; padding: 10px; padding-bottom: 8px; padding-top: 0;">
						<span style="float: left; width: 95%;"><span style="color:#ffa101;">&#8226;</span> Protección frente a impactos de maletas y carros en las puertas</span>
							<input name="bb2_p1_2" id="bb2_p1_2_h<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="float: left;" type="checkbox" value="1" <?php if ($array_est_preguntes[$i]["bb2_p1_2"]==1) echo "checked"; ?> />
					</td>
				</tr>
				<tr class="bb2_p1_gen class_bb2_p1_1<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="display: none;">
					<td style="display: none;"><input type="hidden" value="<?php echo $j++; ?>"/></td>
					<td style="display: none;"></td>
					<td></td>
					<td style="border: 1px solid #ffa101; border-bottom: none; border-top: none; padding: 10px; padding-bottom: 8px; padding-top: 0;">
						<br/><span style="color:#ffa101;">Contra la degradación de materiales por factores ambientales</span><br/>
						<span style="float: left; width: 95%;"><span style="color:#ffa101;">&#8226;</span> Radiación solar</span>
						<input name="bb2_p1_3" id="bb2_p1_3_h<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="float: left;" type="checkbox" value="1"  <?php if ($array_est_preguntes[$i]["bb2_p1_3"]==1) echo "checked"; ?> />
					</td>
				</tr>
				<tr class="bb2_p1_gen class_bb2_p1_1<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="display: none;">
					<td style="display: none;"><input type="hidden" value="<?php echo $j++; ?>"/></td>
					<td style="display: none;"></td>
					<td></td>
					<td style="border: 1px solid #ffa101; border-bottom: none; border-top: none; padding: 10px; padding-bottom: 8px; padding-top: 0;">
						<span style="float: left; width: 95%;"><span style="color:#ffa101;">&#8226;</span> Cambio de temperatura</span>
						<input name="bb2_p1_4" id="bb2_p1_4_h<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="float: left;" type="checkbox" value="1" <?php if ($array_est_preguntes[$i]["bb2_p1_4"]==1) echo "checked"; ?> />
					</td>
				</tr>
				<tr class="bb2_p1_gen class_bb2_p1_1<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="display: none;">
					<td style="display: none;"><input type="hidden" value="<?php echo $j++; ?>"/></td>
					<td style="display: none;"></td>
					<td></td>
					<td style="border: 1px solid #ffa101; border-bottom: none; border-top: none; padding: 10px; padding-bottom: 8px; padding-top: 0;">
						<span style="float: left; width: 95%;"><span style="color:#ffa101;">&#8226;</span> Viento</span>
						<input name="bb2_p1_5" id="bb2_p1_5_h<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="float: left;" type="checkbox" value="1" <?php if ($array_est_preguntes[$i]["bb2_p1_5"]==1) echo "checked"; ?> />
					</td>
				</tr>
				<tr class="bb2_p1_gen class_bb2_p1_1<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="display: none;">
					<td style="display: none;"><input type="hidden" value="<?php echo $j++; ?>"/></td>
					<td style="display: none;"></td>
					<td></td>
					<td style="border: 1px solid #ffa101; border-bottom: none; border-top: none; padding: 10px; padding-bottom: 8px; padding-top: 0;">
						<span style="float: left; width: 95%;"><span style="color:#ffa101;">&#8226;</span> Humedad</span>
							<input name="bb2_p1_6" id="bb2_p1_6_h<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="float: left;" type="checkbox" value="1" <?php if ($array_est_preguntes[$i]["bb2_p1_6"]==1) echo "checked"; ?> />
					</td>
				</tr>
				<tr class="bb2_p1_gen class_bb2_p1_1<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="display: none;">
					<td style="display: none;"><input type="hidden" value="<?php echo $j++; ?>"/></td>
					<td style="display: none;"></td>
					<td></td>
					<td style="border: 1px solid #ffa101; border-bottom: none; border-top: none; padding: 10px; padding-bottom: 7px; padding-top: 0;">
						<span style="float: left; width: 95%;"><span style="color:#ffa101;">&#8226;</span> Corrosión o cristalización de sal</span>
						<input name="bb2_p1_7" id="bb2_p1_7_h<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="float: left;" type="checkbox" value="1" <?php if ($array_est_preguntes[$i]["bb2_p1_7"]==1) echo "checked"; ?> />
					</td>
				</tr>
				<tr class="bb2_p1_gen class_bb2_p1_1<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="display: none;">
					<td style="display: none;"><input type="hidden" value="<?php echo $j++; ?>"/></td>
					<td style="display: none;"></td>
					<td></td>
					<td style="border: 1px solid #ffa101; border-top: none; padding: 10px;  padding-top: 0;">
						<span ><br/>O, por el contrario,</span>
						<span style="float: left; width: 95%;"><span style="color:#ffa101;">&#8226;</span> No dispone de ninguna de las medidas citadas</span>
						<input name="bb2_p1_8" id="bb2_p1_8_h<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="float: left;" type="checkbox" value="1" onChange="checkbox_hotels(<?php echo $array_est_preguntes[$i]["id_est"]; ?>)" <?php if ($array_est_preguntes[$i]["bb2_p1_8"]==1) echo "checked"; ?> />
					</td>
				</tr>
				<?php } ?>
			</tbody>
		</table>
	</div>
	<span id="error_bb2_p1" style="color:red;"></span><input type="button" id="save_bb2_p1" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb2_p1');"/><br/>
 </div>


 <div id="pastilla_bb2_p2" class="pastilla" onClick="visibilitat('bb2_p2');"><div id="rectangle_bb2_p2" class="rectangle_taronja"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 2</span> ·  Tratamiento de residuos de obras y demoliciones <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb2_p2" style="margin-bottom: 15px; padding: 15px; display: none;">
	<p>¿Qué porcentaje de residuos de construcciones y demoliciones se han dirigido a plantas de reciclaje durante el último ejercicio?
	  <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Recurre al porcentaje sobre el total de residuos generados de este tipo durante 2022 en establecimientos e instalaciones de Balears. Si durante este periodo no se han realizado obras, recupera el último proyecto realizado en tu compañía<span style="color:#ffa101;">]</span></span></p>
	 <div class="div_cont_preg">
		<span class="width-30" style="float:left; width: 35%;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Reciclaje de residuos de obras y demoliciones</span>
		<input type="text" id="bb2_p2_1" class="width-10" value="<?php echo $bb2_p2_1; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%</span>
	</div>
	<span id="error_bb2_p2" style="color:red;"></span><input type="button" id="save_bb2_p2" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb2_p2');"/><br/>
 </div>

 <div id="pastilla_bb2_p3" class="pastilla" onClick="visibilitat('bb2_p3');"><div id="rectangle_bb2_p3" class="rectangle_taronja"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 3</span> · Eficiencia energética de los edificios <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb2_p3" style="margin-bottom: 15px; padding: 15px; display: none;">
	 <p>¿Cuál es la certificación de eficiencia energética de los establecimientos e instalaciones de tu compañía?
	  <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Marca el nivel de eficiencia [A-G] que consideres oportuno en cada establecimiento o instalación<span style="color:#ffa101;">]</span></span></p>
	 <div style="  margin-bottom: -70px; margin-top: 40px; ">
	 <table style="width: 40%;" class="table taula_dt" id ="table_bb2_p3">
			<thead style="height: 0px; display: none;">
				<td style="display: none;"></td>
				<td></td>
				<td></td>
			</thead>
			 <tbody>
			 <?php for ($i=0; $i<count($array_est_preguntes); $i++) { ?>
			 <tr>
				<td style="display: none;"><input type="hidden" value="<?php echo $array_est_preguntes[$i]["id_est"]; ?>"/></td>
				<td  style="vertical-align: top;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;<?php echo $array_est_preguntes[$i]["establiment"]; ?></td>
				 <td>
					 <select id="bb2_p3_1_h<?php echo $array_est_preguntes[$i]["id_est"]; ?>">
						 <option value="-1"></option>
						 <!--<option value="10" <?php if ($array_est_preguntes[$i]["bb2_p3_2022"]==10) echo "selected"; ?>>A+++</option>
						 <option value="9" <?php if ($array_est_preguntes[$i]["bb2_p3_2022"]==9) echo "selected"; ?>>A++</option>
						 <option value="8" <?php if ($array_est_preguntes[$i]["bb2_p3_2022"]==8) echo "selected"; ?>>A+</option>-->
						 <option value="7" <?php if ($array_est_preguntes[$i]["bb2_p3_2022"]==7) echo "selected"; ?>>A</option>
						 <option value="6" <?php if ($array_est_preguntes[$i]["bb2_p3_2022"]==6) echo "selected"; ?>>B</option>
						 <option value="5" <?php if ($array_est_preguntes[$i]["bb2_p3_2022"]==5) echo "selected"; ?>>C</option>
						 <option value="4" <?php if ($array_est_preguntes[$i]["bb2_p3_2022"]==4) echo "selected"; ?>>D</option>
						 <option value="3" <?php if ($array_est_preguntes[$i]["bb2_p3_2022"]==3) echo "selected"; ?>>E</option>
						 <option value="2" <?php if ($array_est_preguntes[$i]["bb2_p3_2022"]==2) echo "selected"; ?>>F</option>
						 <option value="1" <?php if ($array_est_preguntes[$i]["bb2_p3_2022"]==1) echo "selected"; ?>>G</option>
						 <option value="0" <?php if ($array_est_preguntes[$i]["bb2_p3_2022"]==0 && strlen($array_est_preguntes[$i]["bb2_p3_2022"])>0) echo "selected"; ?>>NS/NC</option>
					 </select>
			     </td>
			 </tr>
		     <?php } ?>
		 </tbody>
	 </table>
		 </div>
	<span id="error_bb2_p3" style="color:red;"></span><span id="error_bb2_p3" style="color:red;"><input type="button" id="save_bb2_p3" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb2_p3');"/><br/>
 </div>

	
 <!-- VECTOR 1.2 -->
 <br/><br/>
 <span class="vector_titular">VECTOR 2.2 · APROVISIONAMIENTOS</span>
 <div style="border-bottom: 1px solid #ffa101; width: 100%; padding-top: 0px; margin-top: -10px;"></div>
 <p>Sobre los materiales y recursos que forman parte de la carta de compras de tu compañía en los capítulos de suministros, alimentación, confección, cosmética e higiene, productos químicos, papelería y comunicación, mobiliario y equipos y vehículos. </p>
 <div id="pastilla_bb2_p4" class="pastilla" onClick="visibilitat('bb2_p4');"><div id="rectangle_bb2_p4" class="rectangle_taronja"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 4</span> · Productos de proximidad <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb2_p4" style="margin-bottom: 15px; padding: 15px; display: none;">
	<p>¿Qué porcentaje de productos alimentarios adquiridos por tu compañía son de ‘kilómetro cero’?
	  <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Se consideran productos de ‘kilómetro cero’, únicamente, los que han sido producidos en el archipiélago. Recurre al porcentaje que estos productos representan sobre el total de partidas de gastos en alimentos y bebidas, para el ejercicio 2022, de los establecimientos de tu compañía en Balears<span style="color:#ffa101;">]</span></span></p>
	 <div class="div_cont_preg">
		<span class="width-20" style="float:left; margin-left: 0px;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Productos kilómetro cero</span>
		<input type="text" id="bb2_p4_1" class="width-10" value="<?php echo $bb2_p4_1; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%</span>
	</div>
	<span id="error_bb2_p4" style="color:red;"></span><input type="button" id="save_bb2_p3" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb2_p4');"/><br/>
 </div>
	 
	 
 <div id="pastilla_bb2_p5" class="pastilla_incompleta" onClick="visibilitat('bb2_p5');"><div id="rectangle_bb2_p5" class="rectangle_negre"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 5</span> · Envases y embalajes <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb2_p5" style="margin-bottom: 15px; padding: 15px; display: none;">
	<p>¿Cómo se distribuyen los productos de la cesta de compras de tu compañía según el formato de adquisición y envasado?
	  <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Recurre al porcentaje de cada tipo sobre la partida de gasto total en aprovisionamientos relativa a los establecimientos e instalaciones de Balears para el ejercicio 2022<span style="color:#ffa101;">]</span></span></p>
	 <div class="div_cont_preg">
		<span class="width-20" style="float:left; margin-left: 0px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 15px; background-position: 35% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb2_p5_1');" onMouseOut="javascript:hide('tooltip_bb2_p5_1');"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Granel</span>
		<input type="text" id="bb2_p5_1" class="width-10" value="<?php echo $bb2_p5_1; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%</span>
	</div>
	 <div class="div_cont_preg">
		<span class="width-20" style="float:left; margin-left: 0px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 15px; background-position: 55% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb2_p5_2');" onMouseOut="javascript:hide('tooltip_bb2_p5_2');"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Monodosis</span>
		<input type="text" id="bb2_p5_2" class="width-10" value="<?php echo $bb2_p5_2; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%</span>
	</div>
	 <div class="div_cont_preg">
		<span class="width-20" style="float:left; margin-left: 0px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 15px; background-position: 90% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb2_p5_3');" onMouseOut="javascript:hide('tooltip_bb2_p5_3');"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Envases reutilizables</span>
		<input type="text" id="bb2_p5_3" class="width-10" value="<?php echo $bb2_p5_3; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%</span>
	</div>
	 <div class="div_cont_preg">
		<span class="width-20" style="float:left; margin-left: 0px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 15px; background-position: 100% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb2_p5_4');" onMouseOut="javascript:hide('tooltip_bb2_p5_4');"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Envases de un solo uso</span>
		<input type="text" id="bb2_p5_4" class="width-10" value="<?php echo $bb2_p5_4; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%</span>
	</div>
	<span id="error_bb2_p5" style="color:red;"></span><input type="button" id="save_bb2_p5" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb2_p5');"/><br/>
 </div>
 <div id="pastilla_bb2_p6" class="pastilla" onClick="visibilitat('bb2_p6');"><div id="rectangle_bb2_p6" class="rectangle_taronja"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 6</span> ·  Agua <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb2_p6" style="margin-bottom: 15px; padding: 15px; display: none;">
	  <p>¿Cómo se distribuye, aproximadamente, el volumen de agua consumida por tipo de fuente en los establecimientos e instalaciones de tu compañía?

	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Aproxima el porcentaje sobre el consumo total de agua en los establecimientos e instalaciones de tu compañía en Balears. El total debe sumar 100%<span style="color:#ffa101;">]</span></span></p>
	 <div style="margin-bottom: -100px; margin-top: -10px; ">
	 <table style="width: 75%" class="table taula_dt" id="table_bb2_p6">
		 
	 	<thead>
			<td style="display: none;"></td>
			<td style="width: 180px;"></td>
			<td style="min-width: 160px; width: 160px; text-align: center;">
				<span>Autocaptación</span>
			</td>
			<td style="min-width: 35px; width: 35px;"></td>
			<td style="min-width: 160px; width: 160px; text-align: center;">
				<span >Depuración</span>
			</td>
			<td style="min-width: 35px; width: 35px;"></td>
			<td style="min-width: 160px; width: 160px; text-align: center;">
				<span>Suministro de terceros</span>
			</td>
			<td style="min-width: 35px; width: 35px;"></td>
		</thead>
		 <tbody>
			 <?php for ($i=0; $i<count($array_est_preguntes); $i++) { ?>
				 <tr>
					<td style="display: none;"><input id="bb1_p6_1_id<?php echo $array_est_preguntes[$i]["id_est"]; ?>" type="hidden" value="<?php echo $array_est_preguntes[$i]["id_est"]; ?>"/></td>
					 <td style="width: 400px;">
						 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;<?php echo $array_est_preguntes[$i]["establiment"]; ?></span>
					 </td>
					 <td style="text-align: center;">
						 <input id="est_bb2_p6_1_<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="width: 145px;" type="text" value="<?php echo ($array_est_preguntes[$i]["bb2_p6_1"]=="" ? "" : number_format($array_est_preguntes[$i]["bb2_p6_1"],1,',','.')); ?>"/></sup>
					 </td>
					 <td style="width: 50px; text-align: left;">%</td>
					 <td style="text-align: center;">
						 <input id="est_bb2_p6_2_<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="width: 145px;" type="text" value="<?php echo ($array_est_preguntes[$i]["bb2_p6_2"]=="" ? "" : number_format($array_est_preguntes[$i]["bb2_p6_2"],1,',','.')); ?>"/></sup>
					 </td>
					 <td style="width: 50px; text-align: left;">%</td>
					 <td style="text-align: center;">
						 <input id="est_bb2_p6_3_<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="width: 145px;" type="text" value="<?php echo ($array_est_preguntes[$i]["bb2_p6_3"]=="" ? "" : number_format($array_est_preguntes[$i]["bb2_p6_3"],1,',','.')); ?>"/></sup>
					 </td>
					 <td style="width: 50px; text-align: left;">%</td>
				 </tr>
			<?php } ?>	 
		</tbody>
	 </table>
		 </div>
	<span id="error_bb2_p6" style="color:red;"></span><input type="button" id="save_bb2_p6" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb2_p6');"/><br/>
 </div>
 <div id="pastilla_bb2_p12" class="pastilla" onClick="visibilitat('bb2_p12');"><div id="rectangle_bb2_p12" class="rectangle_taronja"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 7</span> ·  Energía <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb2_p12" style="margin-bottom: 15px; padding: 15px; display: none;">
	  <p>¿Cómo se distribuye, aproximadamente, el volumen total de energía consumida por tipo de fuente en los establecimientos e instalaciones de tu compañía?

	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Aproxima el porcentaje sobre el consumo total de energía en los establecimientos e instalaciones de tu compañía en Balears. El total debe sumar 100%<span style="color:#ffa101;">]</span></span></p>
	 <div style="margin-bottom: -100px; margin-top: -10px; ">
	 <table style="width: 65%" class="table taula_dt" id="table_bb2_p12">
		 
	 	<thead>
			<td style="display: none;"></td>
			<td style="width: 180px;"></td>
			<td style="min-width: 160px; width: 160px; text-align: center;">
				<span>Autogeneración <br/>fuentes renovables</span>
			</td>
			<td style="min-width: 35px; width: 35px;"></td>
			<td style="min-width: 160px; width: 160px; text-align: center;">
				<span>Suministro <br/>de terceros</span>
			</td>
			<td style="min-width: 35px; width: 35px;"></td>
		</thead>
		 <tbody>
			 <?php for ($i=0; $i<count($array_est_preguntes); $i++) { ?>
				 <tr>
					<td style="display: none;"><input id="bb1_p6_1_id<?php echo $array_est_preguntes[$i]["id_est"]; ?>" type="hidden" value="<?php echo $array_est_preguntes[$i]["id_est"]; ?>"/></td>
					 <td style="width: 200px;">
						 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;<?php echo $array_est_preguntes[$i]["establiment"]; ?></span>
					 </td>
					 <td style="text-align: center;">
						 <input id="est_bb2_p12_1_<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="width: 145px;" type="text" value="<?php echo ($array_est_preguntes[$i]["bb2_p12_1_2022"]=="" ? "" : number_format($array_est_preguntes[$i]["bb2_p12_1_2022"],1,',','.')); ?>"/></sup>
					 </td>
					 <td style="width: 50px; text-align: left;">%</td>
					 <td style="text-align: center;">
						 <input id="est_bb2_p12_2_<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="width: 145px;" type="text" value="<?php echo ($array_est_preguntes[$i]["bb2_p12_2_2022"]=="" ? "" : number_format($array_est_preguntes[$i]["bb2_p12_2_2022"],1,',','.')); ?>"/></sup>
					 </td>
					 <td style="width: 50px; text-align: left;">%</td>
				 </tr>
			<?php } ?>	 
		</tbody>
	 </table>
		 </div>
	<span id="error_bb2_p12" style="color:red;"></span><input type="button" id="save_bb2_p12" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb2_p12');"/><br/>
 </div>
 <div id="pastilla_bb2_p7" class="pastilla_incompleta" onClick="visibilitat('bb2_p7');"><div id="rectangle_bb2_p7" class="rectangle_negre"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 8</span> ·  Mobiliario, componentes electrónicos y otros equipos <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb2_p7" style="margin-bottom: 15px; padding: 15px; display: none;">
	<p>En el momento de adquirir y/o renovar mobiliario y equipos, ¿qué importancia se otorga en tu compañía a los factores que se detallan a continuación?
	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Si alguno de los aspectos no se tiene en cuenta en las decisiones de compra, marca la opción ‘Baja’<span style="color:#ffa101;">]</span></span></p>
	 <table style="width: 60%;">
	 	<tr>
			<td></td>
			<td style="width: 15%;">
				<span style="background-image: url('img/pregunta3.png'); background-repeat: no-repeat; background-size: 10px; background-position: 100% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb2_p7_alto');" onMouseOut="javascript:hide('tooltip_bb2_p7_alto');">Alta&nbsp;&nbsp;&nbsp;</span>
			</td>
			<td style="width: 15%;">
				<span style="background-image: url('img/pregunta3.png'); background-repeat: no-repeat; background-size: 10px; background-position: 100% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb2_p7_medio');" onMouseOut="javascript:hide('tooltip_bb2_p7_medio');">Media&nbsp;&nbsp;&nbsp;</span>
			</td>
			<td style="width: 15%;">
				<span style="background-image: url('img/pregunta3.png'); background-repeat: no-repeat; background-size: 10px; background-position: 100% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb2_p7_bajo');" onMouseOut="javascript:hide('tooltip_bb2_p7_bajo');">Baja&nbsp;&nbsp;&nbsp;</span>
			</td>
		</tr>
		 <tr>
			 <td>
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Coste de la reposición</span>
			 </td>
			 <td>
				 <input name="bb2_p7_1[]" style="float: left; margin-left: 10px;" type="checkbox" value="3" <?php if ($bb2_p7_1 == 3) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb2_p7_1[]" style="float: left; margin-left: 14px;" type="checkbox" value="2" <?php if ($bb2_p7_1 == 2) echo "checked"; ?>  />
			 </td>
			 <td>
				 <input name="bb2_p7_1[]" style="float: left; margin-left: 10px;" type="checkbox" value="1" <?php if ($bb2_p7_1 == 1) echo "checked"; ?> />
			 </td>
		 </tr>
		 <tr>
			 <td>
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Vigencia de la garantía</span>
			 </td>
			 <td>
				 <input name="bb2_p7_2[]" style="float: left; margin-left: 10px;" type="checkbox" value="3" <?php if ($bb2_p7_2 == 3) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb2_p7_2[]" style="float: left; margin-left: 14px;" type="checkbox" value="2" <?php if ($bb2_p7_2 == 2) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb2_p7_2[]" style="float: left; margin-left: 10px;" type="checkbox" value="1" <?php if ($bb2_p7_2 == 1) echo "checked"; ?> />
			 </td>
		 </tr>
		 <tr>
			 <td>
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Coste de mantenimiento</span>
			 </td>
			 <td>
				 <input name="bb2_p7_3[]" style="float: left; margin-left: 10px;" type="checkbox" value="3" <?php if ($bb2_p7_3 == 3) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb2_p7_3[]" style="float: left; margin-left: 14px;" type="checkbox" value="2" <?php if ($bb2_p7_3 == 2) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb2_p7_3[]" style="float: left; margin-left: 10px;" type="checkbox" value="1" <?php if ($bb2_p7_3 == 1) echo "checked"; ?> />
			 </td>
		 </tr>
		 <tr>
			 <td>
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Condiciones del servicio postventa</span>
			 </td>
			 <td>
				 <input name="bb2_p7_4[]" style="float: left; margin-left: 10px;" type="checkbox" value="3" <?php if ($bb2_p7_4 == 3) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb2_p7_4[]" style="float: left; margin-left: 14px;" type="checkbox" value="2" <?php if ($bb2_p7_4 == 2) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb2_p7_4[]" style="float: left; margin-left: 10px;" type="checkbox" value="1" <?php if ($bb2_p7_4 == 1) echo "checked"; ?> />
			 </td>
		 </tr>
		 <tr>
			 <td>
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Universalidad de sus componentes</span>
			 </td>
			 <td>
				 <input name="bb2_p7_5[]" style="float: left; margin-left: 10px;" type="checkbox" value="3" <?php if ($bb2_p7_5 == 3) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb2_p7_5[]" style="float: left; margin-left: 14px;" type="checkbox" value="2" <?php if ($bb2_p7_5 == 2) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb2_p7_5[]" style="float: left; margin-left: 10px;" type="checkbox" value="1" <?php if ($bb2_p7_5 == 1) echo "checked"; ?> />
			 </td>
		 </tr>
		 <tr>
			 <td>
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Posibilidad de (des)ensamblaje</span>
			 </td>
			 <td>
				 <input name="bb2_p7_6[]" style="float: left; margin-left: 10px;" type="checkbox" value="3" <?php if ($bb2_p7_6 == 3) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb2_p7_6[]" style="float: left; margin-left: 14px;" type="checkbox" value="2" <?php if ($bb2_p7_6 == 2) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb2_p7_6[]" style="float: left; margin-left: 10px;" type="checkbox" value="1" <?php if ($bb2_p7_6 == 1) echo "checked"; ?> />
			 </td>
		 </tr>
		 <tr>
			 <td>
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Reparaciones efectuadas al equipo anterior</span>
			 </td>
			 <td>
				 <input name="bb2_p7_7[]" style="float: left; margin-left: 10px;" type="checkbox" value="3" <?php if ($bb2_p7_7 == 3) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb2_p7_7[]" style="float: left; margin-left: 14px;" type="checkbox" value="2" <?php if ($bb2_p7_7 == 2) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb2_p7_7[]" style="float: left; margin-left: 10px;" type="checkbox" value="1" <?php if ($bb2_p7_7 == 1) echo "checked"; ?> />
			 </td>
		 </tr>
	 </table>
	<span id="error_bb2_p7" style="color:red;"></span><input type="button" id="save_bb2_p7" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb2_p7');"/><br/>
 </div>


 <!-- VECTOR 1.3 -->
 <br/><br/>
 <span class="vector_titular">VECTOR 2.3 · PRESTACIÓN DE SERVICIOS</span>
 <div style="border-bottom: 1px solid #ffa101; width: 100%; padding-top: 0px; margin-top: -10px;"></div>
 <p>Sobre los materiales y recursos que sustentan la prestación de servicios de alojamiento, restauración, ocio y comercio en los establecimientos de tu compañía. </p>

 <div id="pastilla_bb2_p8" class="pastilla" onClick="visibilitat('bb2_p8');"><div id="rectangle_bb2_p8" class="rectangle_taronja"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 9</span> · Uso eficiente de agua y energía <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb2_p8" style="margin-bottom: 15px; padding: 15px; display: none;">
	<p>¿Qué porcentaje de establecimientos de tu compañía disponen en las habitaciones de dispositivos que ajustan automáticamente las cuestiones que se detallan a continuación?
	  <br/></p>
	 <div class="div_cont_preg">
		<span class="width-30" style="float:left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Temperatura</span>
		<input type="text" id="bb2_p8_1" class="width-10" value="<?php echo $bb2_p8_1; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%</span>
	</div>
	 <div  class="div_cont_preg">
		<span class="width-30" style="float:left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Intensidad de iluminación</span>
		<input type="text" id="bb2_p8_2" class="width-10" value="<?php echo $bb2_p8_2; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%</span>
	</div>
	 <div class="div_cont_preg">
		<span class="width-30" style="float:left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Caudal de agua duchas y lavabos</span>
		<input type="text" id="bb2_p8_3" class="width-10" value="<?php echo $bb2_p8_3; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%</span>
	</div>
	 <div class="div_cont_preg">
		<span class="width-30" style="float:left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Otras cuestiones relacionadas con el <br/>ahorro de agua y energía</span>
		<input type="text" id="bb2_p8_4" class="width-10" value="<?php echo $bb2_p8_4; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%</span>
	</div>
	 <br/>
	<span id="error_bb2_p8" style="color:red;"></span><input type="button" id="save_bb4_p2" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb2_p8');"/><br/>
 </div>
	 
 <div id="pastilla_bb2_p9" class="pastilla" onClick="visibilitat('bb2_p9');"><div id="rectangle_bb2_p9" class="rectangle_taronja"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 10</span> ·  Destino de los excedentes alimentarios <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>	 
 <div id ="bb2_p9" style="margin-bottom: 15px; padding: 15px; display: none;">
	<p>¿Con qué frecuencia se apuesta en tu compañía por las siguientes vías de aprovechamiento de los excedentes alimentarios generados en sus establecimientos e instalaciones?
	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Recurre a las prácticas llevadas a cabo normalmente en los establecimientos e instalaciones de Balears<span style="color:#ffa101;">]</span></span></p>
	 <table style="width: 50%;">
	 	<tr>
			<td></td>
			<td style="width: 15%;">
				<span style="background-image: url('img/pregunta3.png'); background-repeat: no-repeat; background-size: 10px; background-position: 100% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb2_p9_alto');" onMouseOut="javascript:hide('tooltip_bb2_p9_alto');">Alta&nbsp;&nbsp;&nbsp;</span>
			</td>
			<td style="width: 15%;">
				<span style="background-image: url('img/pregunta3.png'); background-repeat: no-repeat; background-size: 10px; background-position: 100% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb2_p9_medio');" onMouseOut="javascript:hide('tooltip_bb2_p9_medio');">Media&nbsp;&nbsp;&nbsp;</span>
			</td>
			<td style="width: 15%;">
				<span style="background-image: url('img/pregunta3.png'); background-repeat: no-repeat; background-size: 10px; background-position: 100% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb2_p9_bajo');" onMouseOut="javascript:hide('tooltip_bb2_p9_bajo');">Baja&nbsp;&nbsp;&nbsp;</span>
			</td>
		</tr>
		 <tr>
			 <td>
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Elaboración de compost</span>
			 </td>
			 <td>
				 <input name="bb2_p9_1[]" style="float: left; margin-left: 10px;" type="checkbox" value="3" <?php if ($bb2_p9_1 == 3) echo "checked"; ?>/>
			 </td>
			 <td>
				 <input name="bb2_p9_1[]" style="float: left; margin-left: 14px;" type="checkbox" value="2" <?php if ($bb2_p9_1 == 2) echo "checked"; ?> />
			 </td>
			 <td>
				 <input name="bb2_p9_1[]" style="float: left; margin-left: 10px;" type="checkbox" value="1" <?php if ($bb2_p9_1 == 1) echo "checked"; ?>/>
			 </td>
		 </tr>
		 <tr>
			 <td>
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Preparación posterior de comidas</span>
			 </td>
			 <td>
				 <input name="bb2_p9_2[]" style="float: left; margin-left: 10px;" type="checkbox" value="3" <?php if ($bb2_p9_2 == 3) echo "checked"; ?>/>
			 </td>
			 <td>
				 <input name="bb2_p9_2[]" style="float: left; margin-left: 14px;" type="checkbox" value="2" <?php if ($bb2_p9_2 == 2) echo "checked"; ?>/>
			 </td>
			 <td>
				 <input name="bb2_p9_2[]" style="float: left; margin-left: 10px;" type="checkbox" value="1" <?php if ($bb2_p9_2 == 1) echo "checked"; ?>/>
			 </td>
		 </tr>
		 <tr>
			 <td>
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Donación a terceros</span>
			 </td>
			 <td>
				 <input name="bb2_p9_3[]" style="float: left; margin-left: 10px;" type="checkbox" value="3" <?php if ($bb2_p9_3 == 3) echo "checked"; ?>/>
			 </td>
			 <td>
				 <input name="bb2_p9_3[]" style="float: left; margin-left: 14px;" type="checkbox" value="2" <?php if ($bb2_p9_3 == 2) echo "checked"; ?>/>
			 </td>
			 <td>
				 <input name="bb2_p9_3[]" style="float: left; margin-left: 10px;" type="checkbox" value="1" <?php if ($bb2_p9_3 == 1) echo "checked"; ?>/>
			 </td>
		 </tr>
		 <tr>
			 <td>
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Generación de residuos</span>
			 </td>
			 <td>
				 <input name="bb2_p9_4[]" style="float: left; margin-left: 10px;" type="checkbox" value="3" <?php if ($bb2_p9_4 == 3) echo "checked"; ?>/>
			 </td>
			 <td>
				 <input name="bb2_p9_4[]" style="float: left; margin-left: 14px;" type="checkbox" value="2" <?php if ($bb2_p9_4 == 2) echo "checked"; ?>/>
			 </td>
			 <td>
				 <input name="bb2_p9_4[]" style="float: left; margin-left: 10px;" type="checkbox" value="1" <?php if ($bb2_p9_4 == 1) echo "checked"; ?>/>
			 </td>
		 </tr>
	 </table>
	<span id="error_bb2_p9" style="color:red;"></span><input type="button" id="save_bb2_p9" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb2_p9');"/><br/>
 </div>
	 
	 
 <div id="pastilla_bb2_p10" class="pastilla" onClick="visibilitat('bb2_p10');"><div id="rectangle_bb2_p10" class="rectangle_taronja"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 11</span> · Tratamiento de residuos <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb2_p10" style="margin-bottom: 15px; padding: 15px; display: none;">
	 <p>¿Cuál es el volumen de residuos que se recogen anualmente de manera selectiva en los establecimientos e instalaciones de tu compañía?
	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Recurre a los kg recogidos en el ejercicio 2022 o, en su defecto, en el último cómputo anual disponible. En el caso de servicios externalizados, de los que, seguramente, desconocerás el tratamiento de los residuos generados, computa un valor igual a cero<span style="color:#ffa101;">]</span></span></p>
	 <div style="margin-bottom: -80px; margin-top: -10px; ">
	 <table style="width: 100%;" class="table taula_dt" id="table_bb2_p10">
	 	<thead>
			<td style="display: none;"></td>
			<td></td>
			<td style="width: 130px; text-align: center;">
				<span>Papel-cartón</span>
			</td>
			<td></td>
			<td style="width: 130px; text-align: center;">
				<span >Vidrio</span>
			</td>
			<td></td>
			<td style="width: 130px; text-align: center;">
				<span>Plástico-Envases</span>
			</td>
			<td></td>
			<td style="width: 130px; text-align: center;">
				<span>Orgánico</span>
			</td>
			<td></td>
			<td style="width: 130px; text-align: center;">
				<span>Poda-Jardín</span>
			</td>
			<td></td>
			<td style="width: 130px; text-align: center;">
				<span>Residuos mezclados</span>
			</td>
			<td></td>
		</thead>
		 <tbody>
			 <?php for ($i=0; $i<count($array_est_preguntes); $i++) { ?>
				 <tr>
					<td style="display: none;"><input type="hidden" value="<?php echo $array_est_preguntes[$i]["id_est"]; ?>"></td>
					 <td>
						 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;<?php echo $array_est_preguntes[$i]["establiment"]; ?></span>
					 </td>
					 <td style="text-align: center;">
						 <input id="est_bb2_p10_1_<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="width:108px;" type="text" value="<?php echo ($array_est_preguntes[$i]["bb2_p10_1"]=="" ? "" : number_format($array_est_preguntes[$i]["bb2_p10_1"],2,',','.')); ?>"/>
					 </td>
					<td>&nbsp;&nbsp;kg</td>
					 <td style="text-align: center;">
						 <input id="est_bb2_p10_2_<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="width:108px;" type="text" value="<?php echo ($array_est_preguntes[$i]["bb2_p10_2"]=="" ? "" : number_format($array_est_preguntes[$i]["bb2_p10_2"],2,',','.')); ?>"/>
					 </td>
					<td>&nbsp;&nbsp;kg</td>
					 <td style="text-align: center;">
						 <input id="est_bb2_p10_3_<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="width:108px;" type="text" value="<?php echo ($array_est_preguntes[$i]["bb2_p10_3"]=="" ? "" : number_format($array_est_preguntes[$i]["bb2_p10_3"],2,',','.')); ?>"/>
					 </td>
					<td>&nbsp;&nbsp;kg</td>
					 <td style="text-align: center;">
						 <input id="est_bb2_p10_4_<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="width:108px;" type="text" value="<?php echo ($array_est_preguntes[$i]["bb2_p10_4"]=="" ? "" : number_format($array_est_preguntes[$i]["bb2_p10_4"],2,',','.')); ?>"/>
					 </td>
					<td>&nbsp;&nbsp;kg</td>
					 <td style="text-align: center;">
						 <input id="est_bb2_p10_5_<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="width:108px;" type="text" value="<?php echo ($array_est_preguntes[$i]["bb2_p10_5"]=="" ? "" : number_format($array_est_preguntes[$i]["bb2_p10_5"],2,',','.')); ?>"/>
					 </td>
					<td>&nbsp;&nbsp;kg</td>
					 <td style="text-align: center;">
						 <input id="est_bb2_p10_6_<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="width:108px;" type="text" value="<?php echo ($array_est_preguntes[$i]["bb2_p10_6"]=="" ? "" : number_format($array_est_preguntes[$i]["bb2_p10_6"],2,',','.')); ?>"/>
					 </td>
					<td>&nbsp;&nbsp;kg</td>
				 </tr>
			<?php } ?>	 
		</tbody>
	 </table>
	</div>
	<span id="error_bb2_p10" style="color:red;"></span><input type="button" id="save_bb2_p10" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb2_p10');"/><br/>
 </div>
	 
	 
 <div id="pastilla_bb2_p11" class="pastilla" onClick="visibilitat('bb2_p11');"><div id="rectangle_bb2_p11" class="rectangle_taronja"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 12</span> · Reposición de productos fungibles (textil, cosmética y aseo) <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb2_p11" style="margin-bottom: 15px; padding: 15px; display: none;">
	<p>¿Cuál es el volumen medio de ropa de cama y toallas en lavandería por pernoctación?
	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Recurre a los datos del ejercicio 2022 o, en su defecto, del último cómputo anual disponible<span style="color:#ffa101;">]</span></span></p>
	 <div style="margin-bottom: -100px; margin-top: -10px; ">
	 <table style="width: 55%;" class="table taula_dt" id="table_bb2_p11">
		 
	 	<thead>
			<td style="display: none;"></td>
			<td></td>
			<td style="width: 200px; text-align: center;">
				<span>Lavandería</span>
			</td>
			<td></td>
		</thead>
		 <tbody>
			 <?php for ($i=0; $i<count($array_est_preguntes); $i++) { ?>
				 <tr>
					<td style="display: none;"><input type="text" value="<?php echo $array_est_preguntes[$i]["id_est"]; ?>" /></td>
					 <td>
						 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;<?php echo $array_est_preguntes[$i]["establiment"]; ?></span>
					 </td>
					 <td style="text-align: center;">
						 <input id="est_bb2_p11_1_<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="width: 113px;" type="text" value="<?php echo ($array_est_preguntes[$i]["bb2_p11_1"]=="" ? "" : number_format($array_est_preguntes[$i]["bb2_p11_1"],2,',','.')); ?>"/></sup>
					 </td>
		 			<td>kg/pernoctación</td>
				 </tr>
			<?php } ?>	 
		</tbody>
	 </table>
</div>
	<span id="error_bb2_p11" style="color:red;"></span><input type="button" id="save_bb2_p11" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb2_p11');"/><br/>
 </div>



<!--OPEN MODALS PREGUNTA 1 -->
<a href="#openModal_p1_h1" id="1openModal_p1_h1" style="display:none;">sense</a> 
<div id="openModal_p1_h1" class="modalDialog2">
	<div style="width:450px; padding: 15px; margin-left: 200px;"><a href="#close" title="Close" class="close2">X</a>
		<p style="color:#ffa101;">Contra daños en las partes vulnerables</p>
		 <div style="padding-top: 0px;">
			<span class="width-90" style="float: left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Bolardos, barreras o  bordillos...</span>
			<input name="bb1_p3_1" style="float: left;" type="checkbox" value="1">
		</div><br/>
		 <div style="padding-top: 0px;">
			<span class="width-90" style="float: left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Sistemas de protección contra impactos...</span>
			<input name="bb1_p3_1" style="float: left;" type="checkbox" value="1">
		</div><br/>
		<p style="color:#ffa101;">Contra la degradación debida a factores ambientales</p>
		 <div style="padding-top: 0px;">
			<span class="width-90" style="float: left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Radiación solar...</span>
			<input name="bb1_p3_1" style="float: left;" type="checkbox" value="1">
		</div><br/>
		 <div style="padding-top: 0px;">
			<span class="width-90" style="float: left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Cambio de temperatura...</span>
			<input name="bb1_p3_1" style="float: left;" type="checkbox" value="1">
		</div><br/>
		 <div style="padding-top: 0px;">
			<span class="width-90" style="float: left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Viento...</span>
			<input name="bb1_p3_1" style="float: left;" type="checkbox" value="1">
		</div>
	</div>
</div> 
<!--FI OPEN MODALS-->
	 
<!--TOOLTIPS -->
 <div class="caselles"  id="tooltip_bb2_p7_alto" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 220px;">
 	Condiciona totalmente la decisión de compra.
</div>
 <div class="caselles"  id="tooltip_bb2_p7_medio" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 220px;">
 	Condiciona en parte la decisión de compra.
</div>
 <div class="caselles"  id="tooltip_bb2_p7_bajo" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 220px;">
 	Es indiferente para la decisión de compra.
</div>
	 
 <div class="caselles"  id="tooltip_bb2_p9_alto" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 250px;">
 	Forma parte de su proceder habitual, pues así se ha establecido.
</div>
 <div class="caselles"  id="tooltip_bb2_p9_medio" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 220px;">
 	No forma parte de su proceder habitual, ni se ha establecido formalmente, pero se recurre con cierta regularidad a esta vía.
</div>
 <div class="caselles"  id="tooltip_bb2_p9_bajo" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 220px;">
 	Nunca se recurre a esta vía o tan solo de manera muy puntual.
</div>


<div class="caselles"  id="tooltip_bb2_p5_1" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 220px;">
	Productos cuyos pedidos se efectúan por peso o son adquiridos en gran formato (por ej., sacos de arroz, garrafas de zumo, etc.).
</div>
<div class="caselles"  id="tooltip_bb2_p5_2" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 220px;">
	Productos presentados por el proveedor con un formato para ser consumido en una sola vez (por ej., dosis de aceite, pastillas de mantequilla, etc.).  
</div>
<div class="caselles"  id="tooltip_bb2_p5_3" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 220px;">
	Productos que el proveedor, una vez consumidos, recoge los envases con el objetivo de reutilizarlos en futuros pedidos (por ej., botellas de refrescos, cajas de verduras o pescado, etc.).
</div>
<div class="caselles"  id="tooltip_bb2_p5_4" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 220px;">
	Productos con un envase para el que ni el proveedor ni el establecimiento prevé una nueva utilización después de haber sido consumidos (por ej., latas de refresco, tetrabriks, etc.). 
</div>