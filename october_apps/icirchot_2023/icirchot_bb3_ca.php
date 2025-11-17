<p><span style="color: #ffa101; font-size: 18px;">BB3 · PRINCIPALS <i>STAKEHOLDERS</i></span><br/>Mesura el progrés circular a través de la capacitat que atresora la teva companyia per implicar els principals grups d’interès i assegurar, així, l’impacte de l’estratègia circular.</p>
<!-- VECTOR 3.1-->
<span class="vector_titular">VECTOR 3.1 · TREBALLADORS</span>
<div style="border-bottom: 1px solid #ffa101; width: 100%; padding-top: 0px; margin-top: -10px;"></div>
<p>Rols i funcions que duen a terme des dels serveis centrals i cadascun dels establiments de la teva companyia en el compliment dels objectius circulars.</p>
<div id="pastilla_bb3_p1" class="pastilla_incompleta" onClick="visibilitat('bb3_p1');"><div id="rectangle_bb3_p1" class="rectangle_negre"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 1</span> ·  Comunicació amb la plantilla <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb3_p1" style="margin-bottom: 10px; padding: 15px;">
	 <p>Quantes activitats de comunicació realitza anualment la teva companyia per compartir els objectius, prioritats i protocols circulars amb els seus treballadors?
	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Recorre a les activitats que han afectat a la plantilla dels establiments i serveis centrals de les Balears l'exercici 2022<span style="color:#ffa101;">]</span></span></p>
	 <div class="div_cont_preg">
		<span class="width-20" style="margin-left: 0px;"><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;&nbsp;Ponències</span>
		<input type="text" class="width-10" id="bb3_p1_1" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p1_1; ?>"/>
	</div>
	 <div class="div_cont_preg">
		<span class="width-20" style="margin-left: 0px;"><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;&nbsp;Enquestes</span>
		<input type="text" class="width-10" id="bb3_p1_2" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p1_2; ?>"/>
	</div>
	 <div class="div_cont_preg">
		<span class="width-20" style="margin-left: 0px;"><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;&nbsp;Jocs i eines</span>
		<input type="text" class="width-10" id="bb3_p1_3" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p1_3; ?>"/>
	</div>
	 <div class="div_cont_preg">
		<span class="width-20" style="margin-left: 0px;"><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;&nbsp;Newsletters internes</span>
		<input type="text" class="width-10" id="bb3_p1_4" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p1_4; ?>"/>
	</div>
	<span id="error_bb3_p1" style="color:red;"></span><input type="button" id="save_bb3_p1" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb3_p1');"/><br/>
 </div>


<div id="pastilla_bb3_p2" class="pastilla" onClick="visibilitat('bb3_p2');"><div id="rectangle_bb3_p2" class="rectangle_taronja"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 2</span> ·  Formació continua <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb3_p2" style="margin-bottom: 15px; padding: 15px; display: none;">
	 <p>Quin percentatge de treballadors reben anualment algun tipus de formació específica en circularitat?
	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Recorre a les activitats que han afectat a la plantilla de Balears durant l'exercici 2022<span style="color:#ffa101;">]</span></span></p>
	 <div class="div_cont_preg">
		<span class="width-30" style="float: left; width: 33%;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Serveis centrals</span>
		<input type="text" class="width-10" id="bb3_p2_1" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p2_1; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%</span>
	</div>
	 <div class="div_cont_preg">
		<span class="width-30" style="float: left; width: 33%;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Establiments - Direcció</span>
		<input type="text" class="width-10" id="bb3_p2_2" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p2_2; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%</span>
	</div>
	 <div class="div_cont_preg">
		<span class="width-30" style="float: left; width: 33%;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Establiments - Caps de departament</span>
		<input type="text" class="width-10" id="bb3_p2_3" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p2_3; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%<ss/span>
	</div>
	 <div class="div_cont_preg">
		<span class="width-30" style="float: left; width: 33%;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Establiments - Personal operatiu</span>
		<input type="text" class="width-10" id="bb3_p2_4" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p2_4; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%<ss/span>
	</div>
			<br/>
	 <span style="color: #ffa101; cursor: pointer;" onClick="show_est('est_bb3_p2')"><img src="img/add_icon.png" style="vertical-align:middle" /> El meu portfolio d'establiments</span>
	 <div id ="est_bb3_p2" style="display: none; margin-bottom: -120px; margin-top: -10px; ">
		 <table style="width: 70%;" class="table taula_dt" id="table_bb3_p2">
			<thead>
				<td style="display: none;"></td>
				<td></td>
				<td style="width: 10%; text-align: center;">Direcció</td>
				<td></td>
				<td style="width: 10%; text-align: center;">Caps de departament</td>
				<td></td>
				<td style="width: 10%; text-align: center;">Personal operatiu</td>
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
	<p><span style="font-size: 13px;"><span style="color:#ffa101;">[</span>La informació desagregada per establiment no és obligatòria, però la seva no disponibilitat compromet la qualitat dels resultats de l'índex de progrés circular que obtindràs per establiment.<span style="color:#ffa101;">]</span></span></p>
	
	<span id="error_bb3_p2" style="color:red;"></span><input type="button" id="save_bb3_p2" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb3_p2');"/><br/>
 </div>
		 
<div id="pastilla_bb3_p3" class="pastilla" onClick="visibilitat('bb3_p3');"><div id="rectangle_bb3_p3" class="rectangle_taronja"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 3</span> · Participació real i efectiva de la plantilla <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb3_p3" style="margin-bottom: 15px; padding: 15px; display: none;">
	 <p>Quins mecanismes disposa la teva companyia per fomentar una participació real i efectiva de la plantilla en el compliment dels objectius circulars?
	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Marca tants mecanismes com sigui necessari<span style="color:#ffa101;">]</span></span></p>
	 <div style="padding-top: 0px;">
		<span class="width-50" style="float: left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Definició d'objectius concrets per unitat o establiment </span>
		<input name="bb3_p3_1" id="bb3_p3_1" style="float: left;" type="checkbox" value="1" <?php if ($bb3_p3_1) echo "checked"; ?> />
	</div>
	 <div style="padding-top: 0px;">
		<span class="width-50" style="float: left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Mecanismes de seguiment d'objectius	</span>
		<input name="bb3_p3_2" id="bb3_p3_2" style="float: left;" type="checkbox" value="1" <?php if ($bb3_p3_2) echo "checked"; ?> >
	</div>
	 <div  style="padding-top: 0px;">
		<span class="width-50" style="float: left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Sistemes d'incentius vinculats al compliment dels objectius</span>
		<input name="bb3_p3_3" id="bb3_p3_3" style="float: left;" type="checkbox" value="1" <?php if ($bb3_p3_3) echo "checked"; ?> >
	</div>
	 <span><br/>O, ans el contrari, </span>
	 <div style="padding-top: 0px;">
		<span class="width-50" style="float: left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;la teva companyia no disposa d'aquest tipus de mecanismes</span>
		<input name="bb3_p3_4" id="bb3_p3_4" style="float: left;" type="checkbox" value="1" <?php if ($bb3_p3_4) echo "checked"; ?> >
	</div><br/>
	<span id="error_bb3_p3" style="color:red;"></span><input type="button" id="save_bb3_p3" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb3_p3');"/><br/>
 </div>


<div id="pastilla_bb3_p4" class="pastilla_incompleta" onClick="visibilitat('bb3_p4');"><div id="rectangle_bb3_p4" class="rectangle_negre"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 4</span> · Valoració d’objectius i resultats amb la plantilla <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb3_p4" style="margin-bottom: 10px; padding: 15px; display: none;">
	 <p>Quantes reunions o sessions de <i>team-building</i> realitza anualment la teva companyia per valorar objectius i resultats de circularitat amb els seus treballadors?
	 <br/>
		 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Recorre a les activitats que han afectat a la plantilla de les Balears l'any 2022<span style="color:#ffa101;">]</span></span></p>
	 <div class="div_cont_preg">
		<span class="width-35" style="float: left; width: 36%;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;En les àrees de serveis centrals implicades</span>
		<input type="text" class="width-10" id="bb3_p4_1" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p4_1; ?>"/>
	</div>
	 <div class="div_cont_preg">
		<span class="width-35" style="float: left; width: 36%;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;En els diferents establiments</span>
		<input type="text" class="width-10" id="bb3_p4_2" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p4_2; ?>"/>
	</div>
	<span id="error_bb3_p4" style="color:red;"></span><input type="button" id="save_bb3_p4" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb3_p4');"/><br/>
 </div>

<!-- VECTOR 3.2-->
 <br/><br/>
 <span class="vector_titular">VECTOR 3.2 · PROVEÏDORS</span>
 <div style="border-bottom: 1px solid #ffa101; width: 100%; padding-top: 0px; margin-top: -10px;"></div>
 <p>Rols i funcions que duen a terme els productors, distribuïdors, majoristes i intermediaris que formen part de la cadena de valor de la teva companyia en el compliment dels objectius circulars. </p>
		 
<div id="pastilla_bb3_p5" class="pastilla_incompleta" onClick="visibilitat('bb3_p5');"><div id="rectangle_bb3_p5" class="rectangle_negre"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 5</span> · Selecció de proveïdors <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>

 <div id ="bb3_p5" style="margin-bottom: 15px; padding: 15px; display: none;">
	 <p>Quin percentatge de la cartera de proveïdors de la teva companyia operen sota un codi de conducta que inclou aspectes rellevants de circularitat?
		 <br/>
		 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Recorre als proveïdors que serveixen béns i serveis als establiments i instal·lacions de la teva companyia a les Balears<span style="color:#ffa101;">]</span></span></p>
	 <div class="div_cont_preg">
		<span class="width-10" style="float: left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Proveïdors</span>
		<input type="text" class="width-10" id="bb3_p5_1" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p5_1; ?>" />
		<span class="width-10">&nbsp;%</span>
	</div>
	<span id="error_bb3_p5" style="color:red;"></span><input type="button" id="save_bb3_p5" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb3_p5');"/><br/>
 </div>
		 
 <div id="pastilla_bb3_p6" class="pastilla_incompleta" onClick="visibilitat('bb3_p6');"><div id="rectangle_bb3_p6" class="rectangle_negre"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 6</span> ·  Iniciatives d’aprenentatge conjunt <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb3_p6" style="margin-bottom: 10px; padding: 15px; display: none;">
	 <p>Quantes sessions s'organitzen anualment amb proveïdors per explorar noves solucions afins als objectius de la teva companyia?
	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Recorre als proveïdors que serveixen béns i serveis als establiments i instal·lacions de la teva companyia a les Balears<span style="color:#ffa101;">]</span></span></p>
	 <div style="padding-top: 0px;">
		<span class="width-30" style="margin-left: 0px; float: left;"><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;&nbsp;Més de 10 a l'any</span>
		<input name="bb3_p6_1[]" style="float: left;" type="checkbox" value="4" <?php if ($bb3_p6_1==4) echo "checked"; ?> >
	</div>
	 <div style="padding-top: 0px;">
		<span class="width-30" style="margin-left: 0px; float: left;"><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;&nbsp;Entre 5 i 10 a l'any</span>
		<input name="bb3_p6_1[]" style="float: left;" type="checkbox" value="3" <?php if ($bb3_p6_1==3) echo "checked"; ?> >
	</div>
	 <div style="padding-top: 0px;">
		<span class="width-30" style="margin-left: 0px; float: left;"><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;&nbsp;Menys de 5 a l'any</span>
		<input name="bb3_p6_1[]" style="float: left;" type="checkbox" value="2" <?php if ($bb3_p6_1==2) echo "checked"; ?> >
	</div>
	 <div style="padding-top: 0px;">
		<span class="width-30" style="margin-left: 0px; float: left;"><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;&nbsp;No s'organitzen aquest tipus de sessions</span>
		<input name="bb3_p6_1[]" style="float: left;" type="checkbox" value="1" <?php if ($bb3_p6_1==1) echo "checked"; ?> >
	</div><br/>
	<span id="error_bb3_p6" style="color:red;"></span><input type="button" id="save_bb3_p6" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb3_p6');"/><br/>
 </div>
		 
<div id="pastilla_bb3_p7" class="pastilla_incompleta" onClick="visibilitat('bb3_p7');"><div id="rectangle_bb3_p7" class="rectangle_negre"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 7</span> · Influència sobre la cartera de proveïdors <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb3_p7" style="margin-bottom: 10px; padding: 15px; display: none;">
	 <p>Quantes propostes ha cursat la teva companyia als seus proveïdors per introduir modificacions i millores a favor de la implementació de bones pràctiques circulars?
	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Recorre als proveïdors que serveixen béns i serveis als establiments i instal·lacions de la teva companyia a les Balears<span style="color:#ffa101;">]</span></span></p>
	 <div class="div_cont_preg">
		<span class="width-25" style="float: left; "><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Sobre els productes i serveis</span>
		<input type="text" class="width-10" id="bb3_p7_1" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p7_1; ?>"/>
	</div>
	 <div class="div_cont_preg">
		<span class="width-25" style="float: left; "><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Sobre la distribució i lliurament</span>
		<input type="text" class="width-10" id="bb3_p7_2" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p7_2; ?>"/>
	</div>
	 <div class="div_cont_preg">
		<span class="width-25" style="float: left; "><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Sobre el servei postvenda</span>
		<input type="text" class="width-10" id="bb3_p7_3" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p7_3; ?>"/>
	</div>
	<span id="error_bb3_p7" style="color:red;"></span><input type="button" id="save_bb3_p7" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb3_p7');"/><br/>
 </div>


<!-- VECTOR 3.3-->
 <br/><br/>
 <span class="vector_titular">VECTOR 3.3 · CLIENTS</span>
 <div style="border-bottom: 1px solid #ffa101; width: 100%; padding-top: 0px; margin-top: -10px;"></div>
 <p>Rols i funcions que duen a terme els hostes i clients B2B de la teva companyia en el compliment dels objectius circulars.</p>
<div id="pastilla_bb3_p8" class="pastilla_incompleta" onClick="visibilitat('bb3_p8');"><div id="rectangle_bb3_p8" class="rectangle_negre"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 8</span> ·  Comunicació amb els clients <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb3_p8" style="margin-bottom: 10px; padding: 15px; display: none;">
	 <p>Quants de suports diferents té actius la teva companyia a disposició dels clients per informar-los sobre els objectius i prioritats de circularitat?
	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Recorre al nombre de suports de cada tipus que estan actius en els establiments i instal·lacions de la teva companyia a les Balears<span style="color:#ffa101;">]</span></span></p>
	 <div class="div_cont_preg">
		<span class="width-25" style="float: left; width: 28%; "><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Fulletons i cartells</span>
		<input type="text" class="width-10" id="bb3_p8_1" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p8_1; ?>"/>
	</div>
	 <div class="div_cont_preg">
		<span class="width-25" style="float: left; width: 28%; "><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Revistes internes</span>
		<input type="text" class="width-10" id="bb3_p8_2" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p8_2; ?>"/>
	</div>
	 <div class="div_cont_preg">
		<span class="width-25" style="float: left; width: 28%; "><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Recursos audiovisuals</span>
		<input type="text" class="width-10" id="bb3_p8_3" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p8_3; ?>"/>
	</div>
	 <div class="div_cont_preg">
		<span class="width-25" style="float: left; width: 28%;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Plataformes d'informació i reserves</span>
		<input type="text" class="width-10" id="bb3_p8_4" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p8_4; ?>"/>
	</div>
	 <div class="div_cont_preg">
		<span class="width-25" style="float: left; width: 28%; "><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Xarxes socials</span>
		<input type="text" class="width-10" id="bb3_p8_5" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p8_5; ?>"/>
	</div>
	<span id="error_bb3_p8" style="color:red;"></span><input type="button" id="save_bb3_p8" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb3_p8');"/><br/>
 </div>	 
		 
<div id="pastilla_bb3_p9" class="pastilla_incompleta" onClick="visibilitat('bb3_p9');"><div id="rectangle_bb3_p9" class="rectangle_negre"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 9</span> ·  Instruccions d’ús i consum de materials i recursos per a clients <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb3_p9" style="margin-bottom: 10px; padding: 15px; display: none;">
	 <p>Quantes guies i recomanacions d'ús té actives la teva companyia a disposició dels clients per implicar-los en la consecució dels objectius circulars?
	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Recorre al nombre de guies i recomanacions de cada tipus que estan disponibles en els establiments i instal·lacions de la teva companyia a les Balears<span style="color:#ffa101;">]</span></span></p>
	 <div class="div_cont_preg">
		<span class="width-40" style="float: left; width: 35%"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Estalvi d'energia en sistemes d'il·luminació</span>
		<input type="text" class="width-10" id="bb3_p9_1" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p9_1; ?>"/>
	</div>
	 <div class="div_cont_preg">
		<span class="width-40" style="float: left; width: 35% "><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Estalvi d'energia en sistemes de climatització</span>
		<input type="text" class="width-10" id="bb3_p9_2" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p9_2; ?>"/>
	</div>
	 <div class="div_cont_preg">
		<span class="width-40" style="float: left; width: 35% "><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Estalvi d'aigua en lavabos i banys</span>
		<input type="text" class="width-10" id="bb3_p9_3" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p9_3; ?>"/>
	</div>
	 <div class="div_cont_preg">
		<span class="width-40" style="float: left; width: 35%"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Recanvi de tovalloles i roba de llit</span>
		<input type="text" class="width-10" id="bb3_p9_4" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p9_4; ?>"/>
	</div>
	 <div class="div_cont_preg">
		<span class="width-40" style="float: left; width: 35% "><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Consum de parament de casa i coberteria</span>
		<input type="text" class="width-10" id="bb3_p9_5" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p9_5; ?>"/>
	</div>
	 <div class="div_cont_preg">
		<span class="width-40" style="float: left; width: 35% "><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Servei de bufets</span>
		<input type="text" class="width-10" id="bb3_p9_6" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p9_6; ?>"/>
	</div>
	 <div class="div_cont_preg">
		<span class="width-40" style="float: left; width: 35%"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Separació de residus i reciclatge</span>
		<input type="text" class="width-10" id="bb3_p9_7" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p9_7; ?>"/>
	</div>
	<br/>
	 <span style="color: #ffa101; cursor: pointer;" onClick="show_est('est_bb3_p9')"><img src="img/add_icon.png" style="vertical-align:middle" /> El meu portfolio d'establiments</span>
	 <div id ="est_bb3_p9" style="display: none; margin-bottom: -120px; margin-top: -10px; ">
		 <table style="width: 100%;" class="table taula_dt" id="table_bb3_p9">
			<thead>
				<td style="display: none;"></td>
				<td></td>
				<td style="width: 10%; text-align: center;">Estalvi d'energia en sistemes d'il·luminació</td>
				<td style="width: 10%; text-align: center;">Estalvi d'energia en sistemes de climatització</td>
				<td style="width: 10%; text-align: center;">Estalvi d'aigua en lavabos i banys</td>
				<td style="width: 10%; text-align: center;">Recanvi de tovalloles i roba de llit</td>
				<td style="width: 10%; text-align: center;">Consum de parament de casa i coberteria</td>
				<td style="width: 10%; text-align: center;">Servei de bufets</td>
				<td style="width: 10%; text-align: center;">Separació de residus i reciclatge</td>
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
	<p><span style="font-size: 13px;"><span style="color:#ffa101;">[</span>La informació desagregada per establiment no és obligatoria, però la seva no disponibilitat compromet la qualitat dels resultats de l'índex de progrés circular per establiment.<span style="color:#ffa101;">]</span></span></p>
	<span id="error_bb3_p9" style="color:red;"></span><input type="button" id="save_bb3_p9" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb3_p9');"/><br/>
 </div>	 
		 
		 
 <div id="pastilla_bb3_p10" class="pastilla_incompleta" onClick="visibilitat('bb3_p10');"><div id="rectangle_bb3_p10" class="rectangle_negre"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 10</span> · Esquema de recompenses i incentius <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb3_p10" style="margin-bottom: 10px; padding: 15px; display: none;">
	 <p>Quins mecanismes disposa la teva companyia per a fomentar una participació real i efectiva dels clients en el compliment dels seus objectius circulars?
	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Marcar tantes qüestions com sigui necessari atenent als mecanismes actius en els establiments de les Balears<span style="color:#ffa101;">]</span></span></p>
	 <div style="padding-top: 0px;">
		<span class="width-45" style="margin-left: 0px; float: left;"><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;&nbsp;Obsequis</span>
		<input name="bb3_p10_1" id="bb3_p10_1" style="float: left;" type="checkbox" value="1" <?php if ($bb3_p10_1) echo "checked"; ?> >
	</div>
	 <div style="padding-top: 0px;">
		<span class="width-45" style="margin-left: 0px; float: left;"><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;&nbsp;Accés a serveis i instal·lacions no contractades prèviament</span>
		<input name="bb3_p10_2" id="bb3_p10_2" style="float: left;" type="checkbox" value="1" <?php if ($bb3_p10_2) echo "checked"; ?> >
	</div>
	 <div style="padding-top: 0px;">
		<span class="width-45" style="margin-left: 0px; float: left;"><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;&nbsp;Bonificacions en pròximes estades</span>
		<input name="bb3_p10_3" id="bb3_p10_3" style="float: left;" type="checkbox" value="1" <?php if ($bb3_p10_3) echo "checked"; ?> >
	</div>
	 <span><br/>O, ans el contrari, </span>
	 <div style="padding-top: 0px;">
		<span class="width-45" style="margin-left: 0px; float: left;"><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;&nbsp;la teva companyia no disposa d'aquest tipus de mecanismes</span>
		<input name="bb3_p10_4" id="bb3_p10_4" style="float: left;" type="checkbox" value="1" <?php if ($bb3_p10_4) echo "checked"; ?> >
	</div><br/>
	<span id="error_bb3_p10" style="color:red;"></span><input type="button" id="save_bb3_p10" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb3_p10');"/><br/>
 </div>
		 
		 	 
<div id="pastilla_bb3_p11" class="pastilla_incompleta" onClick="visibilitat('bb3_p11');"><div id="rectangle_bb3_p11" class="rectangle_negre"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 11</span> · Incorporació del <i>feedback</i> de clients <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>

 <div id ="bb3_p11" style="margin-bottom: 15px; padding: 15px; display: none;">
	 <p>Quin és, aproximadament, el nombre de suggeriments o propostes de millora de clients que la teva companyia recull anualment en els seus establiments relacionats amb la implementació de bones pràctiques circulars?
		 <br/>
		 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Atendre al nombre de suggeriments recollits en el conjunt dels establiments de les Balears al llarg de l'exercici 2022<span style="color:#ffa101;">]</span></span></p>
	 <div class="div_cont_preg">
		<span class="width-20" style="float: left; margin-left: 0px;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Suggeriments i propostes</span>
		<input type="text" class="width-10" id="bb3_p11_1" onkeypress="return permite(event, 'num')" value="<?php echo $bb3_p11_1; ?>" />
	</div>
	<span id="error_bb3_p11" style="color:red;"></span><input type="button" id="save_bb3_p11" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb3_p11');"/><br/>
 </div>
