
<p><span style="color: #ffa101; font-size: 18px;">BB2 · PROCESSOS INTERNS</span><br/> Mesura el progrés circular segons la capacitat de la teva companyia per configurar una cadena de valor que asseguri operativament la integració de l’estratègia circular en els principals processos interns..</p>
 <!-- VECTOR 1.1-->
 <span class="vector_titular">VECTOR 2.1 · DOTACIÓ D'ACTIUS</span>
 <div style="border-bottom: 1px solid #ffa101; width: 100%; padding-top: 0px; margin-top: -10px;"></div>
<p>Sobre els materials i recursos que s’utilitzen en les construccions, instal·lacions tècniques i la xarxa d’aigües de la teva companyia.</p>
 <div id="pastilla_bb2_p1" class="pastilla_incompleta" onClick="visibilitat('bb2_p1');"><div id="rectangle_bb2_p1" class="rectangle_negre"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 1</span> ·  Durabilitat d’edificis i instal·lacions <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb2_p1" style="margin-bottom: 10px; padding: 10px;">
	 <p>Quines mesures a favor de la protecció d'edificis i equipaments estan disponibles als establiments i instal·lacions que la teva companyia disposa a les Balears?
	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Marca per a cada establiment o instal·lació tantes mesures com sigui necessari<span style="color:#ffa101;">]</span></span></p>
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
					<td  style="vertical-align: top; width: 75px; "><span style="color:#ffa101;">&#8226;</span> <?php echo $array_est_preguntes[$i]["establiment"]; ?></td>
					<td><span  style="cursor: pointer; color: #ffa101;" onclick="visibilitat_bb2_p1(<?php echo $array_est_preguntes[$i]["id_est"]; ?>);"><img src="img/play_icon.png"/> Veure opcions</span></td>
				</tr>
				<tr class="bb2_p1_gen class_bb2_p1_1<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="display: none;">
					<td style="display: none;"><input type="hidden" value="<?php echo $j++; ?>"/></td>
					<td style="display: none;"></td>
					<td></td>
					<td style="border: 1px solid #ffa101; border-bottom: none; padding: 10px; padding-bottom: 7px;">
						<span style="color:#ffa101;">Contra danys en les parts vulnerables</span><br/>
						<span style="float: left; width: 95%;"><span style="color:#ffa101;">&#8226;</span> Pilons, barreres o vorades en zones transitades per vehicles</span>
						<input name="bb2_p1_1" id="bb2_p1_1_h<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="float: left;" type="checkbox" value="1" <?php if ($array_est_preguntes[$i]["bb2_p1_1"]==1) echo "checked"; ?> />
					</td>
				</tr>
				<tr class="bb2_p1_gen class_bb2_p1_1<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="display: none;">
					<td style="display: none;"><input type="hidden" value="<?php echo $j++; ?>"/></td>
					<td style="display: none;"></td>
					<td></td>
					<td style="border: 1px solid #ffa101; border-bottom: none; border-top: none; padding: 10px; padding-bottom: 8px; padding-top: 0;">
						<span style="float: left; width: 95%;"><span style="color:#ffa101;">&#8226;</span> Protecció enfront d'impactes de maletes i carretons a les portes</span>
							<input name="bb2_p1_2" id="bb2_p1_2_h<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="float: left;" type="checkbox" value="1" <?php if ($array_est_preguntes[$i]["bb2_p1_2"]==1) echo "checked"; ?> />
					</td>
				</tr>
				<tr class="bb2_p1_gen class_bb2_p1_1<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="display: none;">
					<td style="display: none;"><input type="hidden" value="<?php echo $j++; ?>"/></td>
					<td style="display: none;"></td>
					<td></td>
					<td style="border: 1px solid #ffa101; border-bottom: none; border-top: none; padding: 10px; padding-bottom: 8px; padding-top: 0;">
						<br/><span style="color:#ffa101;">Contra la degradació dels materials per factors ambientals</span><br/>
						<span style="float: left; width: 95%;"><span style="color:#ffa101;">&#8226;</span> Radiació solar</span>
						<input name="bb2_p1_3" id="bb2_p1_3_h<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="float: left;" type="checkbox" value="1"  <?php if ($array_est_preguntes[$i]["bb2_p1_3"]==1) echo "checked"; ?> />
					</td>
				</tr>
				<tr class="bb2_p1_gen class_bb2_p1_1<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="display: none;">
					<td style="display: none;"><input type="hidden" value="<?php echo $j++; ?>"/></td>
					<td style="display: none;"></td>
					<td></td>
					<td style="border: 1px solid #ffa101; border-bottom: none; border-top: none; padding: 10px; padding-bottom: 8px; padding-top: 0;">
						<span style="float: left; width: 95%;"><span style="color:#ffa101;">&#8226;</span> Canvi de temperatura</span>
						<input name="bb2_p1_4" id="bb2_p1_4_h<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="float: left;" type="checkbox" value="1" <?php if ($array_est_preguntes[$i]["bb2_p1_4"]==1) echo "checked"; ?> />
					</td>
				</tr>
				<tr class="bb2_p1_gen class_bb2_p1_1<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="display: none;">
					<td style="display: none;"><input type="hidden" value="<?php echo $j++; ?>"/></td>
					<td style="display: none;"></td>
					<td></td>
					<td style="border: 1px solid #ffa101; border-bottom: none; border-top: none; padding: 10px; padding-bottom: 8px; padding-top: 0;">
						<span style="float: left; width: 95%;"><span style="color:#ffa101;">&#8226;</span> Vent</span>
						<input name="bb2_p1_5" id="bb2_p1_5_h<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="float: left;" type="checkbox" value="1" <?php if ($array_est_preguntes[$i]["bb2_p1_5"]==1) echo "checked"; ?> />
					</td>
				</tr>
				<tr class="bb2_p1_gen class_bb2_p1_1<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="display: none;">
					<td style="display: none;"><input type="hidden" value="<?php echo $j++; ?>"/></td>
					<td style="display: none;"></td>
					<td></td>
					<td style="border: 1px solid #ffa101; border-bottom: none; border-top: none; padding: 10px; padding-bottom: 8px; padding-top: 0;">
						<span style="float: left; width: 95%;"><span style="color:#ffa101;">&#8226;</span> Humitat</span>
							<input name="bb2_p1_6" id="bb2_p1_6_h<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="float: left;" type="checkbox" value="1" <?php if ($array_est_preguntes[$i]["bb2_p1_6"]==1) echo "checked"; ?> />
					</td>
				</tr>
				<tr class="bb2_p1_gen class_bb2_p1_1<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="display: none;">
					<td style="display: none;"><input type="hidden" value="<?php echo $j++; ?>"/></td>
					<td style="display: none;"></td>
					<td></td>
					<td style="border: 1px solid #ffa101; border-bottom: none; border-top: none; padding: 10px; padding-bottom: 7px; padding-top: 0;">
						<span style="float: left; width: 95%;"><span style="color:#ffa101;">&#8226;</span> Corrosió o cristalització de sal</span>
						<input name="bb2_p1_7" id="bb2_p1_7_h<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="float: left;" type="checkbox" value="1" <?php if ($array_est_preguntes[$i]["bb2_p1_7"]==1) echo "checked"; ?> />
					</td>
				</tr>
				<tr class="bb2_p1_gen class_bb2_p1_1<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="display: none;">
					<td style="display: none;"><input type="hidden" value="<?php echo $j++; ?>"/></td>
					<td style="display: none;"></td>
					<td></td>
					<td style="border: 1px solid #ffa101; border-top: none; padding: 10px;  padding-top: 0;">
						<span ><br/>O, ans el contrari,</span>
						<span style="float: left; width: 95%;"><span style="color:#ffa101;">&#8226;</span> No disposa de cap de les mesures esmentades</span>
						<input name="bb2_p1_8" id="bb2_p1_8_h<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="float: left;" type="checkbox" value="1" onChange="checkbox_hotels(<?php echo $array_est_preguntes[$i]["id_est"]; ?>)" <?php if ($array_est_preguntes[$i]["bb2_p1_8"]==1) echo "checked"; ?> />
					</td>
				</tr>
				<?php } ?>
			</tbody>
		</table>
	</div>
	<span id="error_bb2_p1" style="color:red;"></span><input type="button" id="save_bb2_p1" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb2_p1');"/><br/>
 </div>


 <div id="pastilla_bb2_p2" class="pastilla" onClick="visibilitat('bb2_p2');"><div id="rectangle_bb2_p2" class="rectangle_taronja"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 2</span> ·  Tractament dels residus d’obres i demolicions <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb2_p2" style="margin-bottom: 15px; padding: 15px; display: none;">
	<p>Quin percentatge de residus de construccions i demolicions s'han dirigit a plantes de reciclatge durant l'últim exercici?
	  <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Recorre al percentatge sobre el total de residus generats d'aquest tipus durant 2022 en els establiments i instal·lacions de les Balears. Si durant aquest període no s'han realitzat obres, recupera l’últim projecte realitzat a la teva companyia<span style="color:#ffa101;">]</span></span></p>
	 <div class="div_cont_preg">
		<span class="width-30" style="float:left; width: 35%;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Reciclatge de residus d'obra i demolicions</span>
		<input type="text" id="bb2_p2_1" class="width-10" value="<?php echo $bb2_p2_1; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%</span>
	</div>
	<span id="error_bb2_p2" style="color:red;"></span><input type="button" id="save_bb2_p2" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb2_p2');"/><br/>
 </div>

 <div id="pastilla_bb2_p3" class="pastilla" onClick="visibilitat('bb2_p3');"><div id="rectangle_bb2_p3" class="rectangle_taronja"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 3</span> · Eficiència energètica dels edificis <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb2_p3" style="margin-bottom: 15px; padding: 15px; display: none;">
	 <p>Quina és la certificació d’eficiència energètica dels establiments i instal·lacions de la teva companyia?
	  <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Marca el nivell d’eficiència [A-G] que consideris oportú en cada establiment o instal·lació<span style="color:#ffa101;">]</span></span></p>
	 <div style=" margin-bottom: -100px; margin-top: 0px; ">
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
						 <option value="10" <?php if ($array_est_preguntes[$i]["bb2_p3_2022"]==10) echo "selected"; ?>>A+++</option>
						 <option value="9" <?php if ($array_est_preguntes[$i]["bb2_p3_2022"]==9) echo "selected"; ?>>A++</option>
						 <option value="8" <?php if ($array_est_preguntes[$i]["bb2_p3_2022"]==8) echo "selected"; ?>>A+</option>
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
 <span class="vector_titular">VECTOR 2.2 · APROVISIONAMENTS</span>
 <div style="border-bottom: 1px solid #ffa101; width: 100%; padding-top: 0px; margin-top: -10px;"></div>
 <p>Sobre els materials i recursos dels productes que formen part de la carta de compres en els capítols de subministraments, alimentació, confecció, cosmètica i higiene, productes químics, papereria i comunicació, mobiliari i equips i vehicles.</p>
 <div id="pastilla_bb2_p4" class="pastilla" onClick="visibilitat('bb2_p4');"><div id="rectangle_bb2_p4" class="rectangle_taronja"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 4</span> · Productes de proximitat <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb2_p4" style="margin-bottom: 15px; padding: 15px; display: none;">
	<p>Quin percentatge de productes alimentaris adquirits per la teva companyia són de 'quilòmetre zero'?
	  <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Es consideren productes de ‘quilòmetre zero’, únicament, els que han estat produïts a l’arxipèlag. Recorre al percentatge que aquests productes representen sobre el total de partides de despeses en aliments i begudes, per a l'exercici 2022, dels establiments de la teva companyia a les Balears<span style="color:#ffa101;">]</span></span></p>
	 <div class="div_cont_preg">
		<span class="width-20" style="float:left; margin-left: 0px;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Productes quilòmetre zero</span>
		<input type="text" id="bb2_p4_1" class="width-10" value="<?php echo $bb2_p4_1; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%</span>
	</div>
	<span id="error_bb2_p4" style="color:red;"></span><input type="button" id="save_bb2_p3" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb2_p4');"/><br/>
 </div>
	 
	 
 <div id="pastilla_bb2_p5" class="pastilla_incompleta" onClick="visibilitat('bb2_p5');"><div id="rectangle_bb2_p5" class="rectangle_negre"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 5</span> · Envasos i embalatges <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb2_p5" style="margin-bottom: 15px; padding: 15px; display: none;">
	<p>Com es distribuieixen els productes de la cistella de compres de la teva companyia segons el format d'adquisició i envasament?
	  <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Recorre al percentatge de cada tipus sobre la partida de despesa total en aprovisionaments referent als establiments i instal·lacions de les Balears per a l'exercici 2022<span style="color:#ffa101;">]</span></span></p>
	 <div class="div_cont_preg">
	 <span class="width-20" style="float:left; margin-left: 0px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 15px; background-position: 35% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb2_p5_1');" onMouseOut="javascript:hide('tooltip_bb2_p5_1');"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Granel</span>
		<input type="text" id="bb2_p5_1" class="width-10" value="<?php echo $bb2_p5_1; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%</span>
	</div>
	 <div class="div_cont_preg">
	 <span class="width-20" style="float:left; margin-left: 0px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 15px; background-position: 53% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb2_p5_2');" onMouseOut="javascript:hide('tooltip_bb2_p5_2');"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Monodosis</span>
		<input type="text" id="bb2_p5_2" class="width-10" value="<?php echo $bb2_p5_2; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%</span>
	</div>
	 <div class="div_cont_preg">
	 <span class="width-20" style="float:left; margin-left: 0px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 15px; background-position: 93% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb2_p5_3');" onMouseOut="javascript:hide('tooltip_bb2_p5_3');"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Envasos reutilitzables</span>
		<input type="text" id="bb2_p5_3" class="width-10" value="<?php echo $bb2_p5_3; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%</span>
	</div>
	 <div class="div_cont_preg">
	 <span class="width-20" style="float:left; margin-left: 0px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 15px; background-position: 85% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb2_p5_4');" onMouseOut="javascript:hide('tooltip_bb2_p5_4');"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Envasos d'un sol ús</span>
		<input type="text" id="bb2_p5_4" class="width-10" value="<?php echo $bb2_p5_4; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%</span>
	</div>
	<span id="error_bb2_p5" style="color:red;"></span><input type="button" id="save_bb2_p5" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb2_p5');"/><br/>
 </div>
 <div id="pastilla_bb2_p6" class="pastilla" onClick="visibilitat('bb2_p6');"><div id="rectangle_bb2_p6" class="rectangle_taronja"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 6</span> ·  Aigua <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb2_p6" style="margin-bottom: 15px; padding: 15px; display: none;">
	  <p>Com es distribueix, aproximadament, el volum d'aigua consumida per tipus de font en els establiments i instal·lacions de la teva companyia?

	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Aproxima el percentatge sobre el consum total d'aigua als establiments i instal·lacions de la teva companyia a les Balears. El total ha de sumar 100%<span style="color:#ffa101;">]</span></span></p>
	 <div style="margin-bottom: -100px; margin-top: 10px; ">
	 <table style="width: 75%" class="table taula_dt" id="table_bb2_p6">
		 
	 	<thead>
			<td style="display: none;"></td>
			<td style="width: 180px;"></td>
			<td style="min-width: 160px; width: 160px; text-align: center;">
				<span>Autocaptació</span>
			</td>
			<td style="min-width: 35px; width: 35px;"></td>
			<td style="min-width: 160px; width: 160px; text-align: center;">
				<span >Depuració</span>
			</td>
			<td style="min-width: 35px; width: 35px;"></td>
			<td style="min-width: 160px; width: 160px; text-align: center;">
				<span>Subministrament de tercers</span>
			</td>
			<td style="min-width: 35px; width: 35px;"></td>
		</thead>
		 <tbody>
			 <?php for ($i=0; $i<count($array_est_preguntes); $i++) { ?>
				 <tr>
					<td style="display: none;"><input id="bb1_p6_1_id<?php echo $array_est_preguntes[$i]["id_est"]; ?>" type="hidden" value="<?php echo $array_est_preguntes[$i]["id_est"]; ?>"/></td>
					 <td style="width: 180px;">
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
 <div id="pastilla_bb2_p12" class="pastilla" onClick="visibilitat('bb2_p12');"><div id="rectangle_bb2_p12" class="rectangle_taronja"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 7</span> ·  Energia <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb2_p12" style="margin-bottom: 15px; padding: 15px; display: none;">
	  <p>Com es distribueix, aproximadament, el volum total d’energia consumida per tipus de font en els establiments i instal·lacions de la teva companyia?

	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Aproximar el percentatge sobre el consum total d'energia als establiments i instal·lacions de la teva companyia a les Balears. El total ha de sumar 100%<span style="color:#ffa101;">]</span></span></p>
	 <div style="margin-bottom: -100px; margin-top: -10px; ">
	 <table style="width: 65%" class="table taula_dt" id="table_bb2_p12">
		 
	 	<thead>
			<td style="display: none;"></td>
			<td style="width: 180px;"></td>
			<td style="min-width: 160px; width: 160px; text-align: center;">
				<span>Autogeneració <br/>fonts renovables</span>
			</td>
			<td style="min-width: 35px; width: 35px;"></td>
			<td style="min-width: 160px; width: 160px; text-align: center;">
				<span>Subministrament <br/>de tercers</span>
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
 <div id="pastilla_bb2_p7" class="pastilla_incompleta" onClick="visibilitat('bb2_p7');"><div id="rectangle_bb2_p7" class="rectangle_negre"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 8</span> ·  Mobiliari, components electrònics i altres equips <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb2_p7" style="margin-bottom: 15px; padding: 15px; display: none;">
	<p>En el moment d'adquirir i/o renovar mobiliari i equips, quina importància atorga la teva companyia als factors que es detallen a continuació?<br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Si algun dels aspectes no es té en compte en les decisions de compra, marca l'opció 'Baixa'<span style="color:#ffa101;">]</span></span></p>
	 <table style="width: 60%;">
	 	<tr>
			<td></td>
			<td style="width: 15%;">
				<span style="background-image: url('img/pregunta3.png'); background-repeat: no-repeat; background-size: 10px; background-position: 100% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb2_p7_alto');" onMouseOut="javascript:hide('tooltip_bb2_p7_alto');">Alta&nbsp;&nbsp;&nbsp;</span>
			</td>
			<td style="width: 15%;">
				<span style="background-image: url('img/pregunta3.png'); background-repeat: no-repeat; background-size: 10px; background-position: 100% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb2_p7_medio');" onMouseOut="javascript:hide('tooltip_bb2_p7_medio');">Mitjana&nbsp;&nbsp;&nbsp;</span>
			</td>
			<td style="width: 15%;">
				<span style="background-image: url('img/pregunta3.png'); background-repeat: no-repeat; background-size: 10px; background-position: 100% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb2_p7_bajo');" onMouseOut="javascript:hide('tooltip_bb2_p7_bajo');">Baixa&nbsp;&nbsp;&nbsp;</span>
			</td>
		</tr>
		 <tr>
			 <td>
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Cost de la reposició</span>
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
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Vigència de la garantia</span>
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
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Cost de manteniment</span>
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
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Condicions del servei postvenda</span>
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
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Universalitat dels seus components</span>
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
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Possibilitat de (des)muntatge</span>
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
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Reparacions efectuades a l'equip anterior</span>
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
 <span class="vector_titular">VECTOR 2.3 · PRESTACIÓ DE SERVEIS</span>
 <div style="border-bottom: 1px solid #ffa101; width: 100%; padding-top: 0px; margin-top: -10px;"></div>
 <p>Sobre els materials i recursos dels productes que sustenten la prestació de serveis d’allotjament, restauració, oci i comerç en els establiments de la teva companyia.</p>

 <div id="pastilla_bb2_p8" class="pastilla" onClick="visibilitat('bb2_p8');"><div id="rectangle_bb2_p8" class="rectangle_taronja"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 9</span> · Ús eficient de l'aigua i l'energia <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb2_p8" style="margin-bottom: 15px; padding: 15px; display: none;">
	<p>Quin percentatge d'establiments de la teva companyia disposen a les habitacions de dispositius que ajusten automàticament les qüestions que es detallen a continuació?
	  <br/></p>
	 <div class="div_cont_preg">
		<span class="width-30" style="float:left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Temperatura</span>
		<input type="text" id="bb2_p8_1" class="width-10" value="<?php echo $bb2_p8_1; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%</span>
	</div>
	 <div  class="div_cont_preg">
		<span class="width-30" style="float:left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Intensitat d'il·luminació</span>
		<input type="text" id="bb2_p8_2" class="width-10" value="<?php echo $bb2_p8_2; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%</span>
	</div>
	 <div class="div_cont_preg">
		<span class="width-30" style="float:left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Cabal d'aigua de dutxes i lavabos</span>
		<input type="text" id="bb2_p8_3" class="width-10" value="<?php echo $bb2_p8_3; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%</span>
	</div>
	 <div class="div_cont_preg">
		<span class="width-30" style="float:left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Altres qüestions relacionades amb <br/>l'estalvi d'aigua i energia</span>
		<input type="text" id="bb2_p8_4" class="width-10" value="<?php echo $bb2_p8_4; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%</span>
	</div>
	 <br/>
	<span id="error_bb2_p8" style="color:red;"></span><input type="button" id="save_bb4_p2" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb2_p8');"/><br/>
 </div>
	 
 <div id="pastilla_bb2_p9" class="pastilla" onClick="visibilitat('bb2_p9');"><div id="rectangle_bb2_p9" class="rectangle_taronja"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 10</span> ·  Destí dels excedents alimentaris <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>	 
 <div id ="bb2_p9" style="margin-bottom: 15px; padding: 15px; display: none;">
	<p>Amb quina freqüència la teva companyia aposta per les següents vies d'aprofitament dels excedents alimentaris generats en els seus establiments i instal·lacions?
	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Recorre a les pràctiques dutes a terme normalment en els establiments i instal·lacions de les Balears<span style="color:#ffa101;">]</span></span></p>
	 <table style="width: 50%;">
	 	<tr>
			<td></td>
			<td style="width: 15%;">
				<span style="background-image: url('img/pregunta3.png'); background-repeat: no-repeat; background-size: 10px; background-position: 100% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb2_p9_alto');" onMouseOut="javascript:hide('tooltip_bb2_p9_alto');">Alta&nbsp;&nbsp;&nbsp;</span>
			</td>
			<td style="width: 15%;">
				<span style="background-image: url('img/pregunta3.png'); background-repeat: no-repeat; background-size: 10px; background-position: 100% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb2_p9_medio');" onMouseOut="javascript:hide('tooltip_bb2_p9_medio');">Mitjana&nbsp;&nbsp;&nbsp;</span>
			</td>
			<td style="width: 15%;">
				<span style="background-image: url('img/pregunta3.png'); background-repeat: no-repeat; background-size: 10px; background-position: 100% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb2_p9_bajo');" onMouseOut="javascript:hide('tooltip_bb2_p9_bajo');">Baixa&nbsp;&nbsp;&nbsp;</span>
			</td>
		</tr>
		 <tr>
			 <td>
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Elaboració de compost</span>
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
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Preparació posterior de menjars</span>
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
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Donació a tercers</span>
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
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Generació de residus</span>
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
	 
	 
 <div id="pastilla_bb2_p10" class="pastilla" onClick="visibilitat('bb2_p10');"><div id="rectangle_bb2_p10" class="rectangle_taronja"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 11</span> · Tractament dels residus <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb2_p10" style="margin-bottom: 15px; padding: 15px; display: none;">
	 <p>Quin és el volum de residus que es recullen anualment de manera selectiva en els establiments i instal·lacions de la companyia?
	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Recorre als kg recollits a l'exercici 2022 o, si no, en el darrer còmput anual disponible. En el cas de serveis externalitzats, dels quals, segurament, desconeixeràs el tractament dels residus generats, computa un valor igual a zero<span style="color:#ffa101;">]</span></span></p>
	 <div style="margin-bottom: -80px; margin-top: -10px; ">
	 <table style="width: 100%;" class="table taula_dt" id="table_bb2_p10">
	 	<thead>
			<td style="display: none;"></td>
			<td></td>
			<td style="width: 130px; text-align: center;">
				<span>Paper-cartó</span>
			</td>
			<td></td>
			<td style="width: 130px; text-align: center;">
				<span >Vidre</span>
			</td>
			<td></td>
			<td style="width: 130px; text-align: center;">
				<span>Plàstic-Envasos</span>
			</td>
			<td></td>
			<td style="width: 130px; text-align: center;">
				<span>Orgànic</span>
			</td>
			<td></td>
			<td style="width: 130px; text-align: center;">
				<span>Poda-Jardí</span>
			</td>
			<td></td>
			<td style="width: 130px; text-align: center;">
				<span>Rebuig</span>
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
						 <input id="est_bb2_p10_1_<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="width:118px;" type="text" value="<?php echo ($array_est_preguntes[$i]["bb2_p10_1"]=="" ? "" : number_format($array_est_preguntes[$i]["bb2_p10_1"],2,',','.')); ?>"/>
					 </td>
					<td>&nbsp;&nbsp;kg</td>
					 <td style="text-align: center;">
						 <input id="est_bb2_p10_2_<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="width:118px;" type="text" value="<?php echo ($array_est_preguntes[$i]["bb2_p10_2"]=="" ? "" : number_format($array_est_preguntes[$i]["bb2_p10_2"],2,',','.')); ?>"/>
					 </td>
					<td>&nbsp;&nbsp;kg</td>
					 <td style="text-align: center;">
						 <input id="est_bb2_p10_3_<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="width:118px;" type="text" value="<?php echo ($array_est_preguntes[$i]["bb2_p10_3"]=="" ? "" : number_format($array_est_preguntes[$i]["bb2_p10_3"],2,',','.')); ?>"/>
					 </td>
					<td>&nbsp;&nbsp;kg</td>
					 <td style="text-align: center;">
						 <input id="est_bb2_p10_4_<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="width:118px;" type="text" value="<?php echo ($array_est_preguntes[$i]["bb2_p10_4"]=="" ? "" : number_format($array_est_preguntes[$i]["bb2_p10_4"],2,',','.')); ?>"/>
					 </td>
					<td>&nbsp;&nbsp;kg</td>
					 <td style="text-align: center;">
						 <input id="est_bb2_p10_5_<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="width:118px;" type="text" value="<?php echo ($array_est_preguntes[$i]["bb2_p10_5"]=="" ? "" : number_format($array_est_preguntes[$i]["bb2_p10_5"],2,',','.')); ?>"/>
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
	 
	 
 <div id="pastilla_bb2_p11" class="pastilla" onClick="visibilitat('bb2_p11');"><div id="rectangle_bb2_p11" class="rectangle_taronja"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 12</span> · Reposició de productes fungibles (tèxtil, cosmètica i higiene) <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb2_p11" style="margin-bottom: 15px; padding: 15px; display: none;">
	<p>Quin és el volum mitjà de roba de llit i tovalloles a la bugaderia per pernoctació?
	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Recorre a les dades de l'exercici 2022 o, si no, a les del darrer còmput anual disponible<span style="color:#ffa101;">]</span></span></p>
	 <div style="margin-bottom: -100px; margin-top: -10px; ">
	 <table style="width: 55%;" class="table taula_dt" id="table_bb2_p11">
		 
	 	<thead>
			<td style="display: none;"></td>
			<td></td>
			<td style="width: 200px; text-align: center;">
				<span>Bugaderia</span>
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
		 			<td>kg/pernoctació</td>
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
		<p style="color:#ffa101;">Contra danys en les parts vulnerables</p>
		 <div style="padding-top: 0px;">
			<span class="width-90" style="float: left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Pilons, barreres o  vorades...</span>
			<input name="bb1_p3_1" style="float: left;" type="checkbox" value="1">
		</div><br/>
		 <div style="padding-top: 0px;">
			<span class="width-90" style="float: left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Sistemes de protecció contra impactes...</span>
			<input name="bb1_p3_1" style="float: left;" type="checkbox" value="1">
		</div><br/>
		<p style="color:#ffa101;">Contra la degradació deguda a factors ambientals</p>
		 <div style="padding-top: 0px;">
			<span class="width-90" style="float: left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Radiació solar...</span>
			<input name="bb1_p3_1" style="float: left;" type="checkbox" value="1">
		</div><br/>
		 <div style="padding-top: 0px;">
			<span class="width-90" style="float: left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Canvi de temperatura...</span>
			<input name="bb1_p3_1" style="float: left;" type="checkbox" value="1">
		</div><br/>
		 <div style="padding-top: 0px;">
			<span class="width-90" style="float: left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Vent...</span>
			<input name="bb1_p3_1" style="float: left;" type="checkbox" value="1">
		</div>
	</div>
</div> 
<!--FI OPEN MODALS-->
	 
<!--TOOLTIPS -->
 <div class="caselles"  id="tooltip_bb2_p7_alto" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 220px;">
 	Condiciona totalment la decisió de compra.
</div>
 <div class="caselles"  id="tooltip_bb2_p7_medio" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 220px;">
 	Condiciona en part la decisió de compra.
</div>
 <div class="caselles"  id="tooltip_bb2_p7_bajo" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 220px;">
 	És indiferent per a la decisió de compra.
</div>
	 
 <div class="caselles"  id="tooltip_bb2_p9_alto" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 250px;">
 	Forma part del procedir habitual, perquè així s'ha establert.
</div>
 <div class="caselles"  id="tooltip_bb2_p9_medio" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 220px;">
 	No forma part del procedir habitual, ni s'ha establert formalment, però es recorre amb una certa regularitat a aquesta via.
</div>
 <div class="caselles"  id="tooltip_bb2_p9_bajo" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 220px;">
 	Mai es recorre a aquesta via o tan sols de manera molt puntual.
</div>

<div class="caselles"  id="tooltip_bb2_p5_1" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 220px;">
Productes les comandes dels quals s’efectuen a pes o són adquirits en gran format (per ex., sacs d’arròs, garrafes de sucs, etc.)
</div>
<div class="caselles"  id="tooltip_bb2_p5_2" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 220px;">
Productes presentats pel proveïdor amb un format per ser consumit d’una sola vegada (per ex., dosis d’oli, pastilles de mantega, etc.).
</div>
<div class="caselles"  id="tooltip_bb2_p5_3" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 220px;">
Productes dels quals el proveïdor, una vegada s’han consumit, en recull els envasos per tal de reutilitzar-los en comandes futures (per ex., ampolles de refrescs, caixes de verdures o peix, etc.). 
</div>
<div class="caselles"  id="tooltip_bb2_p5_4" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 220px;">
Productes amb un envàs pel qual ni el proveïdor ni l’establiment preveu una nova utilització després de ser consumits (per ex., llaunes de refresc, tetrabriks, etc.). 
</div>