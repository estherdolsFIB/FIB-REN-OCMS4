
<p><span style="color: #ffa101; font-size: 18px;">BB1 · RECURSOS DISPONIBLES</span><br/> Mesura el progrés circular des de la capacitat de les companyies per reinvertir, reinventar-se i reorganitzar-se.</p>
 <!-- VECTOR 1.1-->
 <span class="vector_titular">VECTOR 1.1 · INVERSIÓ</span>
 <div style="border-bottom: 1px solid #ffa101; width: 100%; padding-top: 0px; margin-top: -10px;"></div>
 <p>Projectes orientats a ampliar o millorar el capital físic, el capital humà o el capital tecnològic de la teva companyia.</p>
 <div id="pastilla_bb1_p1" class="pastilla_incompleta" onClick="visibilitat('bb1_p1');"><div id="rectangle_bb1_p1" class="rectangle_negre"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 1</span> ·  Capacitat d'inversió <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb1_p1" style="margin-bottom: 10px; padding: 15px;">
	 <p>Quin és el volum de capital destinat durant els tres darrers exercicis a ampliar o millorar la dotació de recursos de la teva companyia?
	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Recorre al concepte de despeses de capitat de la teva companyia (o <i>capital expenditure</i>, CAPEX) per al període 2022-2022, corresponents als establiments i serveis centrals situats a les Balears<span style="color:#ffa101;">]</span></span></p>
	 <div class="div_cont_preg">
	 <span class="width-20" style="margin-left: 0px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 15px; background-position: 55% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb1_p1_1');" onMouseOut="javascript:hide('tooltip_bb1_p1_1');"><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;&nbsp;Capital físic</span>
		<input type="text" class="width-10" id="bb1_p1_1" onkeypress="return permite(event, 'num')" value="<?php echo $bb1_p1_1; ?>"/>
		<span class="width-10">&nbsp;&nbsp;Euros</span>
	</div>
	 <div class="div_cont_preg">
	 <span class="width-20" style="margin-left: 0px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 15px; background-position: 63% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb1_p1_2');" onMouseOut="javascript:hide('tooltip_bb1_p1_2');"><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;&nbsp;Capital humà</span>
		<input type="text" class="width-10" id="bb1_p1_2" onkeypress="return permite(event, 'num')" value="<?php echo $bb1_p1_2; ?>"/>
		<span class="width-10">&nbsp;&nbsp;Euros</span>
	</div>
	 <div class="div_cont_preg">
	 <span class="width-20" style="margin-left: 0px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 15px; background-position: 80% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb1_p1_3');" onMouseOut="javascript:hide('tooltip_bb1_p1_3');"><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;&nbsp;Capital tecnològic</span>
		<input type="text" class="width-10" id="bb1_p1_3" onkeypress="return permite(event, 'num')" value="<?php echo $bb1_p1_3; ?>"/>
		<span class="width-10">&nbsp;&nbsp;Euros</span>
	</div>
	<span id="error_bb1_p1" style="color:red;"></span><input type="button" id="save_bb1_p1" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb1_p1');"/><br/>
 </div>


 <div id="pastilla_bb1_p2" class="pastilla" onClick="visibilitat('bb1_p2');"><div id="rectangle_bb1_p2" class="rectangle_taronja"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 2</span> ·  Orientació circular de la inversió <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb1_p2" style="margin-bottom: 15px; padding: 15px; display: none;">
	 <p>Quin percentatge de la inversió realitzada durant els tres darrers exercicis en els capítols que es proposen a continuació es pot vincular a la implementació de bones pràctiques circulars?
	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Recorre al concepte de despeses de capital de la teva companyia (o <i>capital expenditure</i>, CAPEX) per al període 2020-2022, corresponents als establiments i serveis centrals situats a les Balears<span style="color:#ffa101;">]</span></span></p>
	 <div class="div_cont_preg">
		<span class="width-30" style="float: left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Infraestructures i equipaments</span>
		<input type="text" class="width-10" id="bb1_p2_1" onkeypress="return permite(event, 'num')" value="<?php echo $bb1_p2_1; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%</span>
	</div>
	 <div class="div_cont_preg">
		<span class="width-30" style="float: left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Plans de formació de treballadors</span>
		<input type="text" class="width-10" id="bb1_p2_2" onkeypress="return permite(event, 'num')" value="<?php echo $bb1_p2_2; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%</span>
	</div>
	 <div class="div_cont_preg">
		<span class="width-30" style="float: left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Equips i integració tecnològica</span>
		<input type="text" class="width-10" id="bb1_p2_3" onkeypress="return permite(event, 'num')" value="<?php echo $bb1_p2_3; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%<ss/span>
	</div>
			<br/>
	 <span style="color: #ffa101; cursor: pointer;" onClick="show_est('est_bb1_p2')"><img src="img/add_icon.png" style="vertical-align:middle" /> El meu portfolio d'establiments</span>
	 <div id ="est_bb1_p2" style="display: none; margin-bottom: -100px;  padding-top:10px;">
		 <table style="width: 80%;" class="table taula_dt" id="table_bb1_p2">
			<thead>
				<td style="display: none;"></td>
				<td style="width:20%;"></td>
				<td style="width: 10%; text-align: center;">Infraestructures <br/>i equipaments</td>
				<td></td>
				<td style="width: 10%; text-align: center;">Plans de formació de treballadors</td>
				<td></td>
				<td style="width: 10%; text-align: center;">Equips i integració <br/>tecnològica</td>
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
	<p><span style="font-size: 13px;"><span style="color:#ffa101;">[</span>La informació desagregada per establiment no és obligatòria, però la seva no disponibilitat compromet la qualitat dels resultats de l'índex de progrés circular que obtindràs per establiment.<span style="color:#ffa101;">]</span></span></p>
	
	<span id="error_bb1_p2" style="color:red;"></span><input type="button" id="save_bb1_p2" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb1_p2');"/><br/>
 </div>


 <div id="pastilla_bb1_p3" class="pastilla" onClick="visibilitat('bb1_p3');"><div id="rectangle_bb1_p3" class="rectangle_taronja"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 3</span> · Gestió d’instal·lacions i equipaments <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb1_p3" style="margin-bottom: 15px; padding: 15px; display: none;">
	 <p>Si la teva companyia disposa d'un inventari sobre el mobiliari i equipament de cadascun dels establiments i serveis centrals, quin tipus d'informació inclou?
	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Marca tantes qüestions com sigui necessari, atenent al <i>portfolio</i> balear<span style="color:#ffa101;">]</span></span></p>
	 <div style="padding-top: 0px;">
		<span class="width-40"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Certificació energètica</span>
		<input name="bb1_p3_1" id="bb1_p3_1" style="float: left;" type="checkbox" value="1" <?php if ($bb1_p3_1) echo "checked"; ?> />
	</div>
	 <div style="padding-top: 0px;">
		<span class="width-40"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Data d'adquisició</span>
		<input name="bb1_p3_2" id="bb1_p3_2" style="float: left;" type="checkbox" value="1" <?php if ($bb1_p3_2) echo "checked"; ?> >
	</div>
	 <div  style="padding-top: 0px;">
		<span class="width-40"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Estat d'amortització</span>
		<input name="bb1_p3_3" id="bb1_p3_3" style="float: left;" type="checkbox" value="1" <?php if ($bb1_p3_3) echo "checked"; ?> >
	</div>
	 <div style="padding-top: 0px;">
		<span class="width-40"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Reparacions efectuades</span>
		<input name="bb1_p3_4" id="bb1_p3_4" style="float: left;" type="checkbox" value="1" <?php if ($bb1_p3_4) echo "checked"; ?> >
	</div>
	 <span><br/>O, ans el contrari, </span>
	 <div style="padding-top: 0px;">
		<span class="width-40"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;la teva companyia no disposa d'aquest tipus d'inventari</span>
		<input name="bb1_p3_5" id="bb1_p3_5" style="float: left;" type="checkbox" value="1" <?php if ($bb1_p3_5) echo "checked"; ?> >
	</div>
	<span id="error_bb1_p3" style="color:red;"></span><input type="button" id="save_bb1_p3" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb1_p3');"/><br/>
 </div>

 <div id="pastilla_bb1_p4" class="pastilla" onClick="visibilitat('bb1_p4');"><div id="rectangle_bb1_p4" class="rectangle_taronja"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 4</span> · Estalvi de materials i recursos <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb1_p4" style="margin-bottom: 15px; padding: 15px; display: none;">
	 <p>En quin grau es valora a la teva companyia l'impacte de les noves inversions sobre els aspectes que s'assenyalen a continuació? 
	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Si algun dels aspectes no es té en compte en les decisions d'inversió, marca l'opció 'Baix'<span style="color:#ffa101;">]</span></span></p>
	 <table style="width: 50%;">
	 	<tr>
			<td></td>
			<td style="width: 15%;">
				<span style="background-image: url('img/pregunta3.png'); background-repeat: no-repeat; background-size: 10px; background-position: 100% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb1_p4_alto');" onMouseOut="javascript:hide('tooltip_bb1_p4_alto');">Alt&nbsp;&nbsp;&nbsp;</span>
			</td>
			<td style="width: 15%;">
				<span style="background-image: url('img/pregunta3.png'); background-repeat: no-repeat; background-size: 10px; background-position: 100% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb1_p4_medio');" onMouseOut="javascript:hide('tooltip_bb1_p4_medio');">Mitjà&nbsp;&nbsp;&nbsp;</span>
			</td>
			<td style="width: 15%;">
				<span style="background-image: url('img/pregunta3.png'); background-repeat: no-repeat; background-size: 10px; background-position: 100% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb1_p4_bajo');" onMouseOut="javascript:hide('tooltip_bb1_p4_bajo');">Baix&nbsp;&nbsp;&nbsp;</span>
			</td>
		</tr>
		 <tr>
			 <td>
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Estructura de costos</span>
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
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Volum d'ingressos</span>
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
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Recuperació de la inversió</span>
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
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Consum de materials i recursos</span>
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
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Qualitat percebuda</span>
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
 <span class="vector_titular">VECTOR 1.2 · INNOVACIÓ</span>
 <div style="border-bottom: 1px solid #ffa101; width: 100%; padding-top: 0px; margin-top: -10px;"></div>
 <p>Creació o modernització de la proposta de productes i serveis, els processos de gestió i els canals de promoció i comercialització de la teva companyia.</p>
 <div id="pastilla_bb1_p5" class="pastilla_incompleta" onClick="visibilitat('bb1_p5');"><div id="rectangle_bb1_p5" class="rectangle_negre"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 5</span> ·  Innovació en productes i serveis <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>

 <div id ="bb1_p5" style="margin-bottom: 15px; padding: 15px; display: none;">
	 <p>Quin percentatge de la plantilla de treballadors dels serveis centrals de la teva companyia està vinculat al desenvolupament de nous productes i serveis?
		 <br/></p>
	 <div class="div_cont_preg">
		<span class="width-25" style="float: left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Treballadors dels serveis centrals</span>
		<input type="text" class="width-10" id="bb1_p5_1" onkeypress="return permite(event, 'num')" value="<?php echo $bb1_p5_1; ?>" />
		<span class="width-10">&nbsp;&nbsp;%</span>
	</div>
	<span id="error_bb1_p5" style="color:red;"></span><input type="button" id="save_bb1_p5" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb1_p5');"/><br/>
 </div>


 <div id="pastilla_bb1_p6" class="pastilla" onClick="visibilitat('bb1_p6');"><div id="rectangle_bb1_p6" class="rectangle_taronja"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 6</span> ·  Innovació en la gestió i comercialització <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb1_p6" style="margin-bottom: 15px; padding: 15px; display: none;">
	 <p>On es situa, aproximadament, el grau d'integració digital de la teva companyia en els seus processos de gestió que s'assenyalen a continuació?

	 <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Recorre a l'operativa implementada als establiments i serveis centrals situats a les Balears<span style="color:#ffa101;">]</span></span></p>
	 <table style="width: 50%;">
	 	<tr>
			<td></td>
			<td style="width: 15%;">
				<span style="background-image: url('img/pregunta3.png'); background-repeat: no-repeat; background-size: 10px; background-position: 100% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb1_p6_alto');" onMouseOut="javascript:hide('tooltip_bb1_p6_alto');">Alt&nbsp;&nbsp;&nbsp;</span>
			</td>
			<td style="width: 15%;">
				<span style="background-image: url('img/pregunta3.png'); background-repeat: no-repeat; background-size: 10px; background-position: 100% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb1_p6_medio');" onMouseOut="javascript:hide('tooltip_bb1_p6_medio');">Mitjà&nbsp;&nbsp;&nbsp;</span>
			</td>
			<td style="width: 15%;">
				<span style="background-image: url('img/pregunta3.png'); background-repeat: no-repeat; background-size: 10px; background-position: 100% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_bb1_p6_bajo');" onMouseOut="javascript:hide('tooltip_bb1_p6_bajo');">Baix&nbsp;&nbsp;&nbsp;</span>
			</td>
		</tr>
		 <tr>
			 <td>
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Reserves</span>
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
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Facturació a clients</span>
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
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Inventaris</span>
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
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Comandes a proveïdors</span>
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
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Comunicats d'incidències</span>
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
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Relacions laborals</span>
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
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Auditories internes</span>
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
	 <span style="color: #ffa101; cursor: pointer;" onClick="show_est('est_bb1_p6')"><img src="img/add_icon.png" style="vertical-align:middle" /> El meu portfolio d'establiments</span>
	 <br/>
	 <div id ="est_bb1_p6" style="display: none; padding: 10px;  margin-bottom: -100px;  padding-top:10px;">
		 <table style="width: 100%; " class="table taula_dt" id="table_bb1_p6_est">
			<thead>
				<td style="display: none;"></td>
				<td></td>
				<td style="width: 115px; max-width: 115px; text-align: center;">Reserves</td>
				<td style="width: 115px; max-width: 115px; text-align: center;">Facturació clients</td>
				<td style="width: 115px; max-width: 115px; text-align: center;">Inventaris</td>
				<td style="width: 115px; max-width: 115px; text-align: center;">Comandes a proveïdors</td>
				<td style="width: 115px; max-width: 115px; text-align: center;">Comunicats d'incidències</td>
				<td style="width: 115px; max-width: 115px; text-align: center; ">Relacions laborals</td>
				<td style="width: 115px; max-width: 115px; text-align: center; ">Auditories internes</td>
			</thead>
			 <tbody>
			 <?php for ($i=0; $i<count($array_est_preguntes); $i++) { ?>
			 <tr>
				<td style="display: none;"><input type="hidden" id="bb1_p6_estId_<?php echo $array_est_preguntes[$i]["id_est"]; ?>" value="<?php echo $array_est_preguntes[$i]["id_est"]; ?>"/></td>
				<td style="vertical-align: top; width: 120px;"><?php echo $array_est_preguntes[$i]["establiment"]; ?></td>
				<td style="text-align: center;">
					<select id="bb1_p6_1_h<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="width: 105px;">
						<option value="-1"></option>
						<option value="3" <?php if ($array_est_preguntes[$i]["bb1_p6_1"]==3) echo "selected" ?>>Alt</option>
						<option value="2" <?php if ($array_est_preguntes[$i]["bb1_p6_1"]==2) echo "selected" ?>>Mitjà</option>
						<option value="1" <?php if ($array_est_preguntes[$i]["bb1_p6_1"]==1) echo "selected" ?>>Baix</option>
					</select>
				</td>
				<td style="text-align: center;">
					<select id="bb1_p6_2_h<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="width: 103px;">
						<option value="-1"></option>
						<option value="3" <?php if ($array_est_preguntes[$i]["bb1_p6_2"]==3) echo "selected" ?>>Alt</option>
						<option value="2" <?php if ($array_est_preguntes[$i]["bb1_p6_2"]==2) echo "selected" ?>>Mitjà</option>
						<option value="1" <?php if ($array_est_preguntes[$i]["bb1_p6_2"]==1) echo "selected" ?>>Baix</option>
					</select>
				</td>
				<td style="text-align: center;">
					<select id="bb1_p6_3_h<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="width: 103px;">
						<option value="-1"></option>
						<option value="3" <?php if ($array_est_preguntes[$i]["bb1_p6_3"]==3) echo "selected" ?>>Alt</option>
						<option value="2" <?php if ($array_est_preguntes[$i]["bb1_p6_3"]==2) echo "selected" ?>>Mitjà</option>
						<option value="1" <?php if ($array_est_preguntes[$i]["bb1_p6_3"]==1) echo "selected" ?>>Baix</option>
					</select>
				</td>
				<td style="text-align: center;">
					<select id="bb1_p6_4_h<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="width: 105px;">
						<option value="-1"></option>
						<option value="3" <?php if ($array_est_preguntes[$i]["bb1_p6_4"]==3) echo "selected" ?>>Alt</option>
						<option value="2" <?php if ($array_est_preguntes[$i]["bb1_p6_4"]==2) echo "selected" ?>>Mitjà</option>
						<option value="1" <?php if ($array_est_preguntes[$i]["bb1_p6_4"]==1) echo "selected" ?>>Baix</option>
					</select>
				</td>
				<td style="text-align: center;">
					<select id="bb1_p6_5_h<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="width: 108px;">
						<option value="-1"></option>
						<option value="3" <?php if ($array_est_preguntes[$i]["bb1_p6_5"]==3) echo "selected" ?>>Alt</option>
						<option value="2" <?php if ($array_est_preguntes[$i]["bb1_p6_5"]==2) echo "selected" ?>>Mitjà</option>
						<option value="1" <?php if ($array_est_preguntes[$i]["bb1_p6_5"]==1) echo "selected" ?>>Baix</option>
					</select>
				</td>
				<td style="text-align: center;">
					<select id="bb1_p6_6_h<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="width: 108px;">
						<option value="-1"></option>
						<option value="3" <?php if ($array_est_preguntes[$i]["bb1_p6_6"]==3) echo "selected" ?>>Alt</option>
						<option value="2" <?php if ($array_est_preguntes[$i]["bb1_p6_6"]==2) echo "selected" ?>>Mitjà</option>
						<option value="1" <?php if ($array_est_preguntes[$i]["bb1_p6_6"]==1) echo "selected" ?>>Baix</option>
					</select>
				</td>
				<td style="text-align: center;">
					<select id="bb1_p6_7_h<?php echo $array_est_preguntes[$i]["id_est"]; ?>" style="width: 108px;">
						<option value="-1"></option>
						<option value="3" <?php if ($array_est_preguntes[$i]["bb1_p6_7"]==3) echo "selected" ?>>Alt</option>
						<option value="2" <?php if ($array_est_preguntes[$i]["bb1_p6_7"]==2) echo "selected" ?>>Mitjà</option>
						<option value="1" <?php if ($array_est_preguntes[$i]["bb1_p6_7"]==1) echo "selected" ?>>Baix</option>
					</select>
				</td>
			 </tr>
			 <?php } ?>
			</tbody>
		 </table>
	</div>
	<br/><br/>
	<p><span style="font-size: 13px;"><span style="color:#ffa101;">[</span>La informació desagregada per establiment no és obligatòria, però la seva no disponibilitat compromet la qualitat dels resultats de l'índex de progrés circular que obtindràs per establiment.<span style="color:#ffa101;">]</span></span></p>
	<span id="error_bb1_p6" style="color:red;"></span><input type="button" id="save_bb1_p6" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb1_p6');"/><br/>
 </div>


 <!-- VECTOR 1.3 -->
 <br/><br/>
 <span class="vector_titular">VECTOR 1.3 · GOVERNANÇA</span>
 <div style="border-bottom: 1px solid #ffa101; width: 100%; padding-top: 0px; margin-top: -10px;"></div>
 <p>Fixació d’objectius corporatius, estructura jeràrquica i definició de funcions, elaboració de protocols i guies d’actuació a la teva companyia.</p>
 <div id="pastilla_bb1_p7" class="pastilla_incompleta" onClick="visibilitat('bb1_p7');"><div id="rectangle_bb1_p7" class="rectangle_negre"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 7</span> ·  Estratègia corporativa <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb1_p7" style="margin-bottom: 15px; padding: 15px; display: none;">
	 <p>Quin percentatge d'objectius corporatius anuals estan vinculats, actualment, a la implementació de bones pràctiques circulars?
<br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Tal com està recollit al darrer pla estratègic de la teva companyia, independentment que aquests objectius s'hagin aconseguit o no en aquest moment<span style="color:#ffa101;">]</span></span></p>
	 <div class="div_cont_preg">
		<span class="width-15" style="width: 17%; margin-left:0px;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Objectius corporatius</span>
		<input type="text" class="width-10" id="bb1_p7_1" value="<?php echo $bb1_p7_1; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%</span>
	</div>
	<span id="error_bb1_p7" style="color:red;"></span><input type="button" id="save_bb1_p7" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb1_p7');"/><br/>
 </div>

 <div id="pastilla_bb1_p8" class="pastilla" onClick="visibilitat('bb1_p8');"><div id="rectangle_bb1_p8" class="rectangle_taronja"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 8</span> ·  Fixació d’objectius circulars <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb1_p8" style="margin-bottom: 15px; padding: 15px; display: none;">
	 <p>Quines característiques dels establiments guien o condicionen, en aquests moments, la implementació de bones pràctiques circulars de la teva companyia en el <i>portfolio</i> balear de la teva companyia? 
	<br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Es valoren en una escala d'1 a 5, de menor a major importància<span style="color:#ffa101;">]</span></span></p>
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
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Mida</span>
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
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Categoria</span>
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
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Ubicació</span>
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
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Règim de tinença</span>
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
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Facturació</span>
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
				 <span><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Consum actual de materials i recursos</span>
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


 <div id="pastilla_bb1_p9" class="pastilla" onClick="visibilitat('bb1_p9');"><div id="rectangle_bb1_p9" class="rectangle_taronja"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 9</span> ·  Implementació de processos operatius <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb1_p9" style="margin-bottom: 15px; padding: 15px; display: none;">
	 <p>Quin percentatge de tasques estandarditzables, aproximadament, estan subjectes a protocols formalitzats coneguts i compartits pel personal de la teva companyia?
	  <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>Recorre, si és necessari, a la situació d'un establiment ‘tipus’ de la teva companyia a les Balears<span style="color:#ffa101;">]</span></span></p>
	 <div class="div_cont_preg">
		<span class="width-15" style="width: 8%; margin-left:0px;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Tasques</span>
		<input type="text" id="bb1_p9_1" class="width-10" value="<?php echo $bb1_p9_1; ?>"/>
		<span class="width-10">&nbsp;&nbsp;%</span>
	</div>
	<span id="error_bb1_p9" style="color:red;"></span><input type="button" id="save_bb1_p9" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb1_p9');"/><br/>
 </div>


 <div id="pastilla_bb1_p10" class="pastilla" onClick="visibilitat('bb1_p10');"><div id="rectangle_bb1_p10" class="rectangle_taronja"></div><span style="color:#ffa101; font-size: 18px;">Pregunta 10</span> · Pràctiques de monitorització i <i>reporting</i> <div class="triangle" style="float:right; vertical-align: middle; margin-top: 3px;"></div></div>
 <div id ="bb1_p10" style="margin-bottom: 15px; padding: 15px; display: none;">
	 <p>Amb quina periodicitat la teva companyia genera informació útil per seguir el seu progrés circular?
	  <br/>
	 <span style="font-size: 13px;"><span style="color:#ffa101;">[</span>En termes generals, independentment que aquest procés es dugui a terme de manera centralitzada o en diferents unitats<span style="color:#ffa101;">]</span></span></p>
	 <div style="margin-left: 0px; padding-top: 0px;">
		<span class="width-15" style="width: 10%; margin-left: 0px;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;Periodicitat</span>
		<input type="text" id="bb1_p10_1" class="width-10" <?php if ($bb1_p10_2) echo "disabled"; ?> value="<?php echo $bb1_p10_1; ?>"/>
		<span class="width-10">&nbsp;&nbsp;Mesos</span>
	</div>
	 <span>O, en el seu cas, </span>
	 <div class="div_cont_preg" style="margin-bottom: -8px;">
		<span class="width-30" style="float: left;"><span style="color:#ffa101;">&#8226;</span>&nbsp;&nbsp;la teva companyia no manté aquest hàbit</span>
		<input id="bb1_p10_2" name="bb1_p10_2" style="float: left; margin-top: 7px;" type="checkbox" value="1" <?php if ($bb1_p10_2) echo "checked"; ?> />
	</div><br/><br/><br/>
	<span id="error_bb1_p10" style="color:red;"></span><input type="button" id="save_bb1_p10" class="btn width-10" value="GUARDAR" <?php if ($status) echo "disabled"; ?> onclick="guarda_pregunta('bb1_p10');"/><br/>
 </div>


<!-- tooltips -->


 <div class="caselles"  id="tooltip_bb1_p4_alto" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 	Condiciona totalment la decisió d'inversió.
</div>
 <div class="caselles"  id="tooltip_bb1_p4_medio" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 290px;">
 	Condiciona en part la decisió d'inversió.
</div>
 <div class="caselles"  id="tooltip_bb1_p4_bajo" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 280px;">
 	És indiferent per a la decisió d'inversió.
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
Dotació, ampliació o modernització d’instal·lacions, adquisició de maquinària i equipaments. 
</div>
<div class="caselles"  id="tooltip_bb1_p1_2" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden;">
Creació de nous equips, millora de les funcions d’atracció, retenció i formació de talent. 
</div>
<div class="caselles"  id="tooltip_bb1_p1_3" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden;">
dquisició o renovació d’equipament informàtic i de comunicacions, integració de <i>software</i> i eines digitals. 
</div>