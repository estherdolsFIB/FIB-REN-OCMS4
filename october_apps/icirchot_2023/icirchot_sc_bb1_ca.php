
<p style="margin-bottom: 1em;">Mesura el progrés circular des de la capacitat de les companyies per reinvertir, reinventar-se i reorganitzar-se. 
</p>
<p><span style="color:#ffa101;">OBJETIU</span>: assegurar el <span style="color:#ffa101;">POTENCIAL</span> de l'estratègia circular de <b><?php echo $nom_companyia ?></b>.
<br/>
Es recomana la incorporació a la presa habitual de decisions de <span style="color:#ffa101;">PAUTES DE PLANIFICACIÓ CIRCULAR</span>.
</p>
<p>Pots mesurar el progrés dels teus indicadors clau respecte de resultats anteriors:
	<select id="template" style="width:42%; float:right; margin-top:-2px;" onchange="update_template(this.value)">
		<option value="-1"><?php if (count($array_plantilles)==0){ echo "No tens cap exercici anterior guardat"; }else{ echo "Selecciona"; } ?></option>
		<?php for($i=0; $i<count($array_plantilles); $i++) { ?>
			<option <?php if ($template==$array_plantilles[$i]["id_form"]) echo "selected"; ?> value ="<?php echo $array_plantilles[$i]["id_form"]; ?>"><?php echo $array_plantilles[$i]["template_title"]; ?></option>
		<?php } ?>
	</select>
</p>
<table style="border-bottom: 1px solid #444; width: 1100px !important;">
	<thead>
		<th></th>
		<th></th>
		<th></th>
		<th>INDICADORS CLAU</th>
		<th colspan="4">RESULTATS</th>
		<th style="background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 15px; background-position: 100% 15%; cursor: help; " onMouseOver="javascript:show('tooltip_progres');" onMouseOut="javascript:hide('tooltip_progres');"><span class="width-100">PROGRÉS   </span></th>
		<th>PAUTES</th>
	</thead>
	<tbody>
		<tr>
			<td rowspan="4" width="75" style="padding-top: 20px; text-align: right; padding-right: 20px;">
				<img width="30" src="img/icones/v11_1.svg">
			</td>
			<td rowspan="4" width="150" style="color: #ffa101; padding-top: 20px;">
				Vector 1.1<br>
				Inversió
			</td>
			<td width="28" style="color: #ffa101; padding-top: 20px;">I1</td>
			<td width="520" style="padding-top: 20px;">
				Inversió en l'ampliació o millora de la dotació de recursos<br/>
				<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Capital físic<br/>
				<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Capital humà<br/>
				<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Capital tecnològic<br/>
			</td>
			<td width="130" style="text-align: right; padding-top: 20px;">
				<br/>
				<?php echo $bb1_p1_1; ?>&nbsp;€/hab.<br>
				<?php echo $bb1_p1_2; ?>&nbsp;€/hab.<br/>
				<?php echo $bb1_p1_3; ?>&nbsp;€/hab.
			</td>
			<td width="15" style="text-align: left; padding-top: 20px;">&nbsp;
			</td>
			<td width="30" style="text-align: left; padding-top: 20px;">
				<br/>
				<svg height="14" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $i1_1_color; ?>" stroke-width="1" fill="<?php echo $i1_1_color; ?>" style=" margin-top:10px;"/></svg><br>
				<svg height="14" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $i1_2_color; ?>" stroke-width="1" fill="<?php echo $i1_2_color; ?>" style=" margin-top:10px;"/></svg><br/>
				<svg height="14" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $i1_3_color; ?>" stroke-width="1" fill="<?php echo $i1_3_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td width="70" style="padding-top: 20px;"></td>
			<td width="120" style="padding-top: 20px;text-align:center;"><br/>
				<?php if ($template>0) { ?>
					<img width="15" src="img/<?php echo $temp_i1_1_flexa; ?>" onMouseOver="javascript:show('tooltip_i1_1');" onMouseOut="javascript:hide('tooltip_i1_1');"/><br/>
					<img width="15" src="img/<?php echo $temp_i1_2_flexa; ?>" onMouseOver="javascript:show('tooltip_i1_2');" onMouseOut="javascript:hide('tooltip_i1_2');"/><br/>
					<img width="15" src="img/<?php echo $temp_i1_3_flexa; ?>" onMouseOver="javascript:show('tooltip_i1_3');" onMouseOut="javascript:hide('tooltip_i1_3');"/>
	
					<div class="caselles2"  id="tooltip_i1_1" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px;">
						<?php echo $temp_bb1_p1_1 . " €/hab."; ?>
					</div>
					<div class="caselles2"  id="tooltip_i1_2" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px;">
						<?php echo $temp_bb1_p1_2 . " €/hab."; ?>
					</div>
					<div class="caselles2"  id="tooltip_i1_3" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px;">
						<?php echo $temp_bb1_p1_3 . " €/hab."; ?>
					</div>
				<?php } ?>
			</td>
			<td width="100" style="padding-top: 20px;" class="pautes"><br/><img width="30" style="margin-top:-10px;" src="img/icones/dotar.svg" onMouseOver="javascript:show('tooltip_dotar');" onMouseOut="javascript:hide('tooltip_dotar');"/></td>
		</tr>
		<tr>
			<td style="color: #ffa101;">I2</td>
			<td>
				Fracció de la inversió vinculada a bones pràctiques circulars<br/>
				<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Infraesctructures i equipaments<br/>
				<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Formació de treballadors<br/>
				<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Integració tecnològica<br/>
			</td>
			<td style="text-align: right;">
				<br/>
				<?php echo $bb1_p2_1; ?>%<br>
				<?php echo $bb1_p2_2; ?>%<br/>
				<?php echo $bb1_p2_3; ?>%
			</td>
			<td style="text-align: left;">
			</td>
			<td style="text-align: left;">
				<br/>
				<svg height="14" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $i2_1_color; ?>" stroke-width="1" fill="<?php echo $i2_1_color; ?>" style=" margin-top:10px;"/></svg><br>
				<svg height="14" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $i2_2_color; ?>" stroke-width="1" fill="<?php echo $i2_2_color; ?>" style=" margin-top:10px;"/></svg><br/>
				<svg height="14" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $i2_3_color; ?>" stroke-width="1" fill="<?php echo $i2_3_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td style="color: #ffa101;"><br/>
				<span style="cursor:pointer; padding-left: 5px;" onClick="<?php if ($cont_bb1_i2 == count($array_est_preguntes))  echo "$('#modal_bb1_i2_1')[0].click();"; else echo "$('#modal_bb1_i2_1_sense')[0].click();"; ?>">[<img width="8" style="margin-top: 4px;" src="img/play.svg"/>]</span><br/>
				<span style="cursor:pointer; padding-left: 5px;" onClick="<?php if ($cont_bb1_i2 == count($array_est_preguntes))  echo "$('#modal_bb1_i2_2')[0].click();"; else echo "$('#modal_bb1_i2_2_sense')[0].click();"; ?>">[<img width="8" style="margin-top: 4px;" src="img/play.svg"/>]</span><br/>
				<span style="cursor:pointer; padding-left: 5px;" onClick="<?php if ($cont_bb1_i2 == count($array_est_preguntes))  echo "$('#modal_bb1_i2_3')[0].click();"; else echo "$('#modal_bb1_i2_3_sense')[0].click();"; ?>">[<img width="8" style="margin-top: 4px;" src="img/play.svg"/>]</span><br/>
			</td>
			<td style="text-align:center;font-weight:bold;"><br/>
				<?php if ($template>0) { ?>
					<img width="15" src="img/<?php echo $temp_i2_1_flexa; ?>" onMouseOver="javascript:show('tooltip_i2_1');" onMouseOut="javascript:hide('tooltip_i2_1');"/><br/>
					<img width="15" src="img/<?php echo $temp_i2_2_flexa; ?>" onMouseOver="javascript:show('tooltip_i2_2');" onMouseOut="javascript:hide('tooltip_i2_2');"/><br/>
					<img width="15" src="img/<?php echo $temp_i2_3_flexa; ?>" onMouseOver="javascript:show('tooltip_i2_3');" onMouseOut="javascript:hide('tooltip_i2_3');"/>
					<div class="caselles2"  id="tooltip_i2_1" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb1_p2_1 . "%"; ?>
					</div>
					<div class="caselles2"  id="tooltip_i2_2" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb1_p2_2 . "%"; ?>
					</div>
					<div class="caselles2"  id="tooltip_i2_3" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb1_p2_3 . "%"; ?>
					</div>
				<?php } ?>
			<br/>
		</td>
			<td class="pautes"><br/><img width="30" style="margin-top:-10px;" src="img/icones/alinear.svg" onMouseOver="javascript:show('tooltip_alinear');" onMouseOut="javascript:hide('tooltip_alinear');"/></td>
		</tr>
		<tr>
			<td style="color: #ffa101;">I3</td>
			<td>
				Qualitat de l'inventari de mobiliari i equipament disponible
			</td>
			<td style="text-align: right;">
				<?php echo $bb1_p3; ?>
			</td>
			<td style="text-align: left;">
			</td>
			<td style="text-align: left;">
				<svg height="14" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $i3_color; ?>" stroke-width="1" fill="<?php echo $i3_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td style="color: #ffa101;">
			</td>
			<td style="text-align:center;">
				<?php if ($template>0) { ?>
					<img width="15" src="img/<?php echo $temp_i3_flexa; ?>" onMouseOver="javascript:show('tooltip_i3_1');" onMouseOut="javascript:hide('tooltip_i3_1');"/>
					<div class="caselles2"  id="tooltip_i3_1" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb1_p3 . ""; ?>
					</div>
				<?php } ?>
			</td>
			<td class="pautes"><img width="30" style="margin-top:-10px;" src="img/icones/canalizar.svg" onMouseOver="javascript:show('tooltip_canalizar');" onMouseOut="javascript:hide('tooltip_canalizar');"/></td>
		</tr>
		<tr>
			<td style="color: #ffa101;">I4</td>
			<td>
				Importància de la circularitat en les decisions d'inversió
			</td>
			<td style="text-align: right;">
				<?php echo $bb1_p4; ?>
			</td>
			<td style="text-align: left;">
			</td>
			<td style="text-align: left;">
				<svg height="14" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $i4_color; ?>" stroke-width="1" fill="<?php echo $i4_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td style="color: #ffa101;">
			</td>
			<td style="text-align:center;">
				<?php if ($template>0) { ?>
					<img width="15" src="img/<?php echo $temp_i4_flexa; ?>" onMouseOver="javascript:show('tooltip_i4_1');" onMouseOut="javascript:hide('tooltip_i4_1');"/>
					<div class="caselles2"  id="tooltip_i4_1" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb1_p4 . ""; ?>
					</div>
				<?php } ?>
			</td>
			<td class="pautes"><img width="30" style="margin-top:-10px;" src="img/icones/evaluar.svg" onMouseOver="javascript:show('tooltip_evaluar');" onMouseOut="javascript:hide('tooltip_evaluar');"/></td>
		</tr>
		<!--- V2 --->
		<tr style="border-top: 1px solid #444;">
			<td rowspan="2" style="padding-top: 20px; text-align: right; padding-right: 20px;">
				<img width="30" src="img/icones/v12_1.svg">
			</td>
			<td rowspan="2" style="color: #ffa101; padding-top: 20px;">
				Vector 1.2<br>
				Innovació
			</td>
			<td style="color: #ffa101; padding-top: 20px;">I5</td>
			<td style="padding-top: 20px;">
				Plantilla de serveis centrals vinculada a la innovació de productes i serveis
			</td>
			<td style="text-align: right; padding-top: 20px;">
				<?php echo $bb1_p5; ?>%
			</td>
			<td style="text-align: left; padding-top: 20px;">
				
			</td>
			<td style="text-align: left; padding-top: 20px;">
				<svg height="14" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $i5_color; ?>" stroke-width="1" fill="<?php echo $i5_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td style="padding-top: 20px;"></td>
			<td style="padding-top: 20px;text-align:center;">
				<?php if ($template>0) { ?>
					<img width="15" src="img/<?php echo $temp_i5_flexa; ?>" onMouseOver="javascript:show('tooltip_i5_1');" onMouseOut="javascript:hide('tooltip_i5_1');"/>
					<div class="caselles2"  id="tooltip_i5_1" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb1_p5 . "%"; ?>
					</div>
				<?php } ?>
			</td>
			<td style="padding-top: 20px;" class="pautes"><img width="30" style="margin-top:-10px;" src="img/icones/dotar.svg" onMouseOver="javascript:show('tooltip_dotar');" onMouseOut="javascript:hide('tooltip_dotar');"/></td>
		</tr>
		<tr>
			<td style="color: #ffa101;">I6</td>
			<td>
				Integració digital dels processos de gestió<br/>
				<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Relació amb clients<br/>
				<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Relació amb proveïdors<br/>
				<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Processos de gestió interna<br/>
			</td>
			<td style="text-align: right;">
				<br/>
				<?php echo $bb1_p6_1; ?><br>
				<?php echo $bb1_p6_2; ?><br/>
				<?php echo $bb1_p6_3; ?>
			</td>
			<td style="text-align: left;">
			</td>
			<td style="text-align: left;">
				<br/>
				<svg height="14" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $i6_1_color; ?>" stroke-width="1" fill="<?php echo $i6_1_color; ?>" style=" margin-top:10px;"/></svg><br>
				<svg height="14" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $i6_2_color; ?>" stroke-width="1" fill="<?php echo $i6_2_color; ?>" style=" margin-top:10px;"/></svg><br/>
				<svg height="14" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $i6_3_color; ?>" stroke-width="1" fill="<?php echo $i6_3_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td style="color: #ffa101;"><br/>
				<span style="cursor:pointer; padding-left: 5px;" onClick="<?php if ($cont_bb1_p6 == count($array_est_preguntes))  echo "$('#modal_bb1_p6_1')[0].click();"; else echo "$('#modal_bb1_p6_1_sense')[0].click();"; ?>">[<img width="8" style="margin-top: 4px;" src="img/play.svg"/>]</span><br/>
				<span style="cursor:pointer; padding-left: 5px;" onClick="<?php if ($cont_bb1_p6 == count($array_est_preguntes))  echo "$('#modal_bb1_p6_2')[0].click();"; else echo "$('#modal_bb1_p6_2_sense')[0].click();"; ?>">[<img width="8" style="margin-top: 4px;" src="img/play.svg"/>]</span><br/>
				<span style="cursor:pointer; padding-left: 5px;" onClick="<?php if ($cont_bb1_p6 == count($array_est_preguntes))  echo "$('#modal_bb1_p6_3')[0].click();"; else echo "$('#modal_bb1_p6_3_sense')[0].click();"; ?>">[<img width="8" style="margin-top: 4px;" src="img/play.svg"/>]</span><br/>
			</td>
			<td style="text-align:center;"><br/>
				<?php if ($template>0) { ?>
					<img width="15" src="img/<?php echo $temp_i6_1_flexa; ?>" onMouseOver="javascript:show('tooltip_i6_1');" onMouseOut="javascript:hide('tooltip_i6_1');"/><br/>
					<img width="15" src="img/<?php echo $temp_i6_2_flexa; ?>" onMouseOver="javascript:show('tooltip_i6_2');" onMouseOut="javascript:hide('tooltip_i6_2');"/><br/>
					<img width="15" src="img/<?php echo $temp_i6_3_flexa; ?>" onMouseOver="javascript:show('tooltip_i6_3');" onMouseOut="javascript:hide('tooltip_i6_3');"/>
					<div class="caselles2"  id="tooltip_i6_1" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb1_p6_1 . ""; ?>
					</div>
					<div class="caselles2"  id="tooltip_i6_2" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb1_p6_2 . ""; ?>
					</div>
					<div class="caselles2"  id="tooltip_i6_3" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb1_p6_3 . ""; ?>
					</div>
				<?php } ?>
			</td>
			<td class="pautes"><br/><img width="30" style="margin-top:-10px;" src="img/icones/alinear.svg" onMouseOver="javascript:show('tooltip_alinear');" onMouseOut="javascript:hide('tooltip_alinear');"/></td>
		</tr>
		<!--- V3 --->
		<tr style="border-top: 1px solid #444;">
			<td rowspan="4" style="padding-top: 20px; text-align: right; padding-right: 20px;">
				<img width="30" src="img/icones/v13_1.svg">
			</td>
			<td rowspan="4" style="color: #ffa101; padding-top: 20px;">
				Vector 1.3<br>
				Governança
			</td>
			<td style="color: #ffa101; padding-top: 20px;">I7</td>
			<td style="padding-top: 20px;">
				Objectius corporatius vinculats a bones pràctiques circulars

			</td>
			<td style="text-align: right; padding-top: 20px;">
				<?php echo $bb1_p7; ?>%
			</td>
			<td style="text-align: left; padding-top: 20px;">
				
			</td>
			<td style="text-align: left; padding-top: 20px;">
				<svg height="14" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $i7_color; ?>" stroke-width="1" fill="<?php echo $i7_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td style="padding-top: 20px;"></td>
			<td style="padding-top: 20px;text-align:center;">
				<?php if ($template>0) { ?>
					<img width="15" src="img/<?php echo $temp_i7_flexa; ?>" onMouseOver="javascript:show('tooltip_i7_1');" onMouseOut="javascript:hide('tooltip_i7_1');"/>
					<div class="caselles2"  id="tooltip_i7_1" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb1_p7 . "%"; ?>
					</div>
				<?php } ?>
			</td>
			<td style="padding-top: 20px;" class="pautes"><img width="30" style="margin-top:-10px;" src="img/icones/alinear.svg" onMouseOver="javascript:show('tooltip_alinear');" onMouseOut="javascript:hide('tooltip_alinear');"/></td>
		</tr>
		<tr>
			<td style="color: #ffa101;">I8</td>
			<td>
				Optimització de la implementació de bones pràctiques circulars
			</td>
			<td style="text-align: right;">
				<?php echo $bb1_p8; ?>
			</td>
			<td style="text-align: left;">
			</td>
			<td style="text-align: left;">
				<svg height="14" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $i8_color; ?>" stroke-width="1" fill="<?php echo $i8_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td style="color: #ffa101;">
			</td>
			<td style="text-align:center;">
				<?php if ($template>0) { ?>
					<img width="15" src="img/<?php echo $temp_i8_flexa; ?>" onMouseOver="javascript:show('tooltip_i8_1');" onMouseOut="javascript:hide('tooltip_i8_1');"/>
					<div class="caselles2"  id="tooltip_i8_1" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb1_p8 . ""; ?>
					</div>
				<?php } ?>
			</td>
			<td class="pautes"><img width="30" style="margin-top:-10px;" src="img/icones/canalizar.svg" onMouseOver="javascript:show('tooltip_canalizar');" onMouseOut="javascript:hide('tooltip_canalizar');"/></td>
		</tr>
		<tr>
			<td style="color: #ffa101;">I9</td>
			<td>
				Tasques estandarditzables subjectes a protocols formals

			</td>
			<td style="text-align: right;">
				<?php echo $bb1_p9; ?>%
			</td>
			<td style="text-align: left;">
			</td>
			<td style="text-align: left;">
				<svg height="14" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $i9_color; ?>" stroke-width="1" fill="<?php echo $i9_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td style="color: #ffa101;">
			</td>
			<td style="text-align:center;">
				<?php if ($template>0) { ?>
					<img width="15" src="img/<?php echo $temp_i9_flexa; ?>" onMouseOver="javascript:show('tooltip_i9_1');" onMouseOut="javascript:hide('tooltip_i9_1');"/>
					<div class="caselles2"  id="tooltip_i9_1" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb1_p9 . "%"; ?>
					</div>
				<?php } ?>
			</td>
			<td class="pautes"><img width="30" style="margin-top:-10px;" src="img/icones/dotar.svg" onMouseOver="javascript:show('tooltip_dotar');" onMouseOut="javascript:hide('tooltip_dotar');"/></td>
		</tr>
		<tr>
			<td style="color: #ffa101;">I10</td>
			<td>
				Periodicitat de seguiment del progrés circular
			</td>
			<td style="text-align: right;">
				<?php echo $bb1_p10; ?>&nbsp;<?php if($bb1_p10==1) echo "mes"; elseif($bb1_p10!="-") echo "meses"; ?>
			</td>
			<td style="text-align: left;">
			</td>
			<td style="text-align: left;">
				<svg height="14" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $i10_color; ?>" stroke-width="1" fill="<?php echo $i10_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td style="color: #ffa101;">
			</td>
			<td style="text-align:center;">
				<?php if ($template>0) { ?>
					<img width="15" src="img/<?php echo $temp_i10_flexa; ?>" onMouseOver="javascript:show('tooltip_i10_1');" onMouseOut="javascript:hide('tooltip_i10_1');"/>
					<div class="caselles2"  id="tooltip_i10_1" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb1_p10 . ($temp_bb1_p10 ==1 ? " mes" : ($temp_bb1_p10!="-" ? " meses" : "")); ?>
					</div>
				<?php } ?>
			</td>
			<td class="pautes"><img width="30" style="margin-top:-10px;" src="img/icones/evaluar.svg" onMouseOver="javascript:show('tooltip_evaluar');" onMouseOut="javascript:hide('tooltip_evaluar');"/></td>
		</tr>
	</tbody>
</table>
<a href="#openModal_bb1_i2_1_sense" id="modal_bb1_i2_1_sense" style="display:none;">sense</a> 
<div id="openModal_bb1_i2_1_sense" class="modalDialog">
	<div style="width:405px">
		<a href="#close" title="Close" class="close">X</a>
			<p style="color:#444; padding:5px; margin-bottom:10px; text-align: left;">
				 <span style="color:#ffa101;">I2</span> · Fracció de la inversió vinculada a bones pràctiques circulars en infrastructures i equipaments
			<br/><br/>No s'ha completat la desagregació per establiment per aquest indicador.
			</p>
		</div>
	</div>
</div>
<a href="#openModal_bb1_i2_2_sense" id="modal_bb1_i2_2_sense" style="display:none;">sense</a> 
<div id="openModal_bb1_i2_2_sense" class="modalDialog">
	<div style="width:405px">
		<a href="#close" title="Close" class="close">X</a>
			<p style="color:#444; padding:5px; margin-bottom:10px; text-align: left;">
				 <span style="color:#ffa101;">I2</span> · Fracció de la inversió vinculada a bones pràctiques circulars en formació a treballadors
			<br/><br/>No s'ha completat la desagregació per establiment per aquest indicador.
			</p>
		</div>
	</div>
</div>
<a href="#openModal_bb1_i2_3_sense" id="modal_bb1_i2_3_sense" style="display:none;">sense</a> 
<div id="openModal_bb1_i2_3_sense" class="modalDialog">
	<div style="width:405px">
		<a href="#close" title="Close" class="close">X</a>
			<p style="color:#444; padding:5px; margin-bottom:10px; text-align: left;">
				 <span style="color:#ffa101;">I2</span> · Fracció de la inversió vinculada a bones pràctiques circulars en integració tecnològica
			<br/><br/>No s'ha completat la desagregació per establiment per aquest indicador.
			</p>
		</div>
	</div>
</div>
<a href="#openModal_bb1_i2_1" id="modal_bb1_i2_1" style="display:none;">sense</a> 
<div id="openModal_bb1_i2_1" class="modalDialog">
	<div style="width:480px">
		<a href="#close" title="Close" class="close">X</a>
		<center>
			<p style="color:#444; padding:5px; margin-bottom:10px; text-align: left;">
				 <span style="color:#ffa101;">I2</span> · Fracció de la inversió vinculada a bones pràctiques circulars en infrastructures i equipaments
			</p>
		</center>
		<table id="taula_bb1_i2_1">
			<thead>
				<td style="color: #ffa101; width: 210px !important"></td>
				<td style="color: #ffa101; width: 80px !important; text-align: center;">Valor</td>
				<td style="color: #ffa101; width: 33.3% !important; text-align: center;">Respecte companyia</td>
			</thead>
			<tbody>
			<?php for($i=0; $i<count($array_est_preguntes); $i++){ ?>
			<tr>
				<td style="text-align: left;"><span style="color:#ffa101; margin-left: 5px;">•</span>&nbsp;<?php echo $array_est_preguntes[$i]["establiment"]; ?></td>
				<td style="text-align: center;"><?php echo ${"bb1_p2_1_".$array_est_preguntes[$i]["id_est"]} ?>%</td>
				<td style="font-size: 20px; text-align: center; " ><?php echo (floatval(str_replace(",",".",str_replace(".","",${"bb1_p2_1_".$array_est_preguntes[$i]["id_est"]}))) < floatval(str_replace(",",".",str_replace(".","",$bb1_p2_1))) ? "-" : (floatval(str_replace(",",".",str_replace(".","",${"bb1_p2_1_".$array_est_preguntes[$i]["id_est"]}))) > floatval(str_replace(",",".",str_replace(".","",$bb1_p2_1))) ? "<span style='color:#ffa101; font-size:20px;'>+</span>" : "=")); ?></td>
			</tr>
			<?php } ?>
			</tbody>
		</table>
	</div>
</div>  
<a href="#openModal_bb1_i2_2" id="modal_bb1_i2_2" style="display:none;">sense</a> 
<div id="openModal_bb1_i2_2" class="modalDialog">
	<div style="width:480px">
		<a href="#close" title="Close" class="close">X</a>
		<center>
			<p style="color:#444; padding:5px; margin-bottom:10px; text-align: left;">
				 <span style="color:#ffa101;">I2</span> · Fracció de la inversió vinculada a bones pràctiques circulars en formació de treballadors
			</p>
		</center>
		<table id="taula_bb1_i2_2">
			<thead>
				<td style="color: #ffa101; width: 210px !important"></td>
				<td style="color: #ffa101; width: 80px !important; text-align: center;">Valor</td>
				<td style="color: #ffa101; width: 33.3%; text-align: center;">Respecte companyia</td>
			</thead>
			<tbody>
			<?php for($i=0; $i<count($array_est_preguntes); $i++){ ?>
			<tr>
				<td style="text-align: left;"><span style="color:#ffa101; margin-left: 5px;">•</span>&nbsp;<?php echo $array_est_preguntes[$i]["establiment"]; ?></td>
				<td style="text-align: center;"><?php echo ${"bb1_p2_2_".$array_est_preguntes[$i]["id_est"]} ?>%</td>
				<td style="font-size: 20px; text-align: center; " ><?php echo (floatval(str_replace(",",".",str_replace(".","",${"bb1_p2_2_".$array_est_preguntes[$i]["id_est"]}))) < floatval(str_replace(",",".",str_replace(".","",$bb1_p2_2))) ? "-" : (floatval(str_replace(",",".",str_replace(".","",${"bb1_p2_2_".$array_est_preguntes[$i]["id_est"]}))) > floatval(str_replace(",",".",str_replace(".","",$bb1_p2_2))) ? "<span style='color:#ffa101; font-size:20px;'>+</span>" : "=")); ?></td>
			</tr>
			<?php } ?>
			</tbody>
		</table>
	</div>
</div>  
<a href="#openModal_bb1_i2_3" id="modal_bb1_i2_3" style="display:none;">sense</a> 
<div id="openModal_bb1_i2_3" class="modalDialog">
	<div style="width:480px">
		<a href="#close" title="Close" class="close">X</a>
		<center>
			<p style="color:#444; padding:5px; margin-bottom:10px; text-align: left;">
				 <span style="color:#ffa101;">I2</span> · Fracció de la inversió vinculada a bones pràctiques circulars en integració tecnològica
			</p>
		</center>
		<table id="taula_bb1_i2_3">
			<thead>
				<td style="color: #ffa101; width: 210px !important"></td>
				<td style="color: #ffa101; width: 80px !important; text-align: center;">Valor</td>
				<td style="color: #ffa101; width: 33.3%; text-align: center;">Respecte companyia</td>
			</thead>
			<tbody>
			<?php for($i=0; $i<count($array_est_preguntes); $i++){ ?>
			<tr>
				<td style="text-align: left;"><span style="color:#ffa101; margin-left: 5px;">•</span>&nbsp;<?php echo $array_est_preguntes[$i]["establiment"]; ?></td>
				<td style="text-align: center;"><?php echo ${"bb1_p2_3_".$array_est_preguntes[$i]["id_est"]} ?>%</td>
				<td style="font-size: 20px; text-align: center; " ><?php echo (floatval(str_replace(",",".",str_replace(".","",${"bb1_p2_3_".$array_est_preguntes[$i]["id_est"]}))) < floatval(str_replace(",",".",str_replace(".","",$bb1_p2_3))) ? "-" : (floatval(str_replace(",",".",str_replace(".","",${"bb1_p2_3_".$array_est_preguntes[$i]["id_est"]}))) > floatval(str_replace(",",".",str_replace(".","",$bb1_p2_3))) ? "<span style='color:#ffa101; font-size:20px;'>+</span>" : "=")); ?></td>
			</tr>
			<?php } ?>
			</tbody>
		</table>
	</div>
</div>
<a href="#openModal_bb1_p6_1_sense" id="modal_bb1_p6_1_sense" style="display:none;">sense</a> 
<div id="openModal_bb1_p6_1_sense" class="modalDialog">
	<div style="width:405px">
		<a href="#close" title="Close" class="close">X</a>
			<p style="color:#444; padding:5px; margin-bottom:10px; text-align: left;">
				 <span style="color:#ffa101;">I6</span> · Integración digital de los procesos de gestión en la relació amb els clients
			<br/><br/>No s'ha completat la desagregació per establiment per aquest indicador.
			</p>
		</div>
	</div>
</div>  
<a href="#openModal_bb1_p6_2_sense" id="modal_bb1_p6_2_sense" style="display:none;">sense</a> 
<div id="openModal_bb1_p6_2_sense" class="modalDialog">
	<div style="width:405px">
		<a href="#close" title="Close" class="close">X</a>
			<p style="color:#444; padding:5px; margin-bottom:10px; text-align: left;">
				 <span style="color:#ffa101;">I6</span> · Integración digital de los procesos de gestión en la relació amb els proveïdors
			<br/><br/>No s'ha completat la desagregació per establiment per aquest indicador.
			</p>
		</div>
	</div>
</div>  
<a href="#openModal_bb1_p6_3_sense" id="modal_bb1_p6_3_sense" style="display:none;">sense</a> 
<div id="openModal_bb1_p6_3_sense" class="modalDialog">
	<div style="width:405px">
		<a href="#close" title="Close" class="close">X</a>
			<p style="color:#444; padding:5px; margin-bottom:10px; text-align: left;">
				 <span style="color:#ffa101;">I6</span> · Integración digital de los procesos de gestión en la relació amb els processos de gestió interna
			<br/><br/>No s'ha completat la desagregació per establiment per aquest indicador.
			</p>
		</div>
	</div>
</div>  
<a href="#openModal_bb1_p6_1" id="modal_bb1_p6_1" style="display:none;">sense</a> 
<div id="openModal_bb1_p6_1" class="modalDialog">
	<div style="width:480px">
		<a href="#close" title="Close" class="close">X</a>
		<center>
			<p style="color:#444; padding:5px; margin-bottom:10px; text-align: left;">
				 <span style="color:#ffa101;">I6</span> · Integración digital de los procesos de gestió en la relació amb els clients
			</p>
		</center>
		<table id="taula_bb1_p6_1">
			<thead>
				<td style="color: #ffa101; width: 210px !important"></td>
				<td style="color: #ffa101; width: 80px !important; text-align: center;">Valor</td>
				<td style="color: #ffa101; width: 33.3%; text-align: center;">Respecte companyia</td>
			</thead>
			<tbody>
			<?php for($i=0; $i<count($array_est_preguntes); $i++){ ?>
			<tr>
				<td style="text-align: left;"><span style="color:#ffa101; margin-left: 5px;">•</span>&nbsp;<?php echo $array_est_preguntes[$i]["establiment"]; ?></td>
				<td style="text-align: center;"><span style="display: none;"><?php echo ${"bb1_p6_1_aux2_".$array_est_preguntes[$i]["id_est"]}; ?></span><?php echo ${"bb1_p6_1_".$array_est_preguntes[$i]["id_est"]}?></td>
				<td style="font-size: 20px; text-align: center; " ><?php echo (${"bb1_p6_1_aux2_".$array_est_preguntes[$i]["id_est"]} < $bb1_p6_1_aux2 ? "-" : (${"bb1_p6_1_aux2_".$array_est_preguntes[$i]["id_est"]} > $bb1_p6_1_aux2 ? "<span style='color:#ffa101; font-size:20px;'>+</span>" : "=")); ?></td>
			</tr>
			<?php } ?>
			</tbody>
		</table>
	</div>
</div>
<a href="#openModal_bb1_p6_2" id="modal_bb1_p6_2" style="display:none;">sense</a> 
<div id="openModal_bb1_p6_2" class="modalDialog">
	<div style="width:480px">
		<a href="#close" title="Close" class="close">X</a>
		<center>
			<p style="color:#444; padding:5px; margin-bottom:10px; text-align: left;">
				 <span style="color:#ffa101;">I6</span> · Integració digital dels processos de gestió en la relació amb proveïdors
			</p>
		</center>
		<table id="taula_bb1_p6_2">
			<thead>
				<td style="color: #ffa101; width: 210px !important"></td>
				<td style="color: #ffa101; width: 80px !important; text-align: center;">Valor</td>
				<td style="color: #ffa101; width: 33.3%; text-align: center;">Respecte companyia</td>
			</thead>
			<tbody>
			<?php for($i=0; $i<count($array_est_preguntes); $i++){ ?>
			<tr>
				<td style="text-align: left;"><span style="color:#ffa101; margin-left: 5px;">•</span>&nbsp;<?php echo $array_est_preguntes[$i]["establiment"]; ?></td>
				<td style="text-align: center;"><span style="display: none;"><?php echo ${"bb1_p6_2_aux2_".$array_est_preguntes[$i]["id_est"]}; ?></span><?php echo ${"bb1_p6_2_".$array_est_preguntes[$i]["id_est"]} ?></td>
				<td style="font-size: 20px; text-align: center; " ><?php echo (${"bb1_p6_2_aux2_".$array_est_preguntes[$i]["id_est"]} < $bb1_p6_2_aux2 ? "-" : (${"bb1_p6_2_aux2_".$array_est_preguntes[$i]["id_est"]} > $bb1_p6_2_aux2 ? "<span style='color:#ffa101; font-size:20px;'>+</span>" : "=")); ?></td>
			</tr>
			<?php } ?>
			</tbody>
		</table>
	</div>
</div>    
<a href="#openModal_bb1_p6_3" id="modal_bb1_p6_3" style="display:none;">sense</a> 
<div id="openModal_bb1_p6_3" class="modalDialog">
	<div style="width:480px">
		<a href="#close" title="Close" class="close">X</a>
		<center>
			<p style="color:#444; padding:5px; margin-bottom:10px; text-align: left;">
				 <span style="color:#ffa101;">I6</span> · Integració digital dels processos de gestió en la gestió interna
			</p>
		</center>
		<table id="taula_bb1_p6_3">
			<thead>
				<td style="color: #ffa101; width: 210px !important"></td>
				<td style="color: #ffa101; width: 80px !important; text-align: center;">Valor</td>
				<td style="color: #ffa101; width: 33.3%; text-align: center;">Respecte companyia</td>
			</thead>
			<tbody>
			<?php for($i=0; $i<count($array_est_preguntes); $i++){ ?>
			<tr>
				<td style="text-align: left;"><span style="color:#ffa101; margin-left: 5px;">•</span>&nbsp;<?php echo $array_est_preguntes[$i]["establiment"]; ?></td>
				<td style="text-align: center;"><span style="display: none;"><?php echo ${"bb1_p6_3_aux2_".$array_est_preguntes[$i]["id_est"]}; ?></span><?php echo ${"bb1_p6_3_".$array_est_preguntes[$i]["id_est"]};  ?></td>
				<td style="font-size: 20px; text-align: center; " ><?php echo (${"bb1_p6_3_aux2_".$array_est_preguntes[$i]["id_est"]} < $bb1_p6_3_aux2 ? "-" : (${"bb1_p6_3_aux2_".$array_est_preguntes[$i]["id_est"]} > $bb1_p6_3_aux2 ? "<span style='color:#ffa101; font-size:20px;'>+</span>" : "=")); ?></td>
			</tr>
			<?php } ?>
			</tbody>
		</table>
	</div>
</div>

<!-- tooltips -->
 <div class="caselles"  id="tooltip_dotar" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 	Assegurar els recursos necessaris per a afrontar la implementació de bones pràctiques circulars.
</div>
 <div class="caselles" id="tooltip_alinear" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 	Orientar els recursos disponibles als objectius i prioritats anuals de circularitat.
</div>
 <div class="caselles" id="tooltip_canalizar" style="font-size: 13px; font-style: normal; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 	Determinar específicament els recursos destinats a implementar les bones pràctiques circulars #dins del termini i en la forma escaient a través del <i>portfolio</i> d'establiments.
</div>
 <div class="caselles" id="tooltip_evaluar" style="font-size: 13px; font-style: normal; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 	Estimar els resultats derivats de l'aplicació concreta de recursos als objectius de circularitat establerts a curt i mitjà termini. 
</div> 
<div class="caselles" id="tooltip_progres" style="font-size: 13px; font-style: normal; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 	Selecciona un exercici d'autodiagnòstic anterior per mesurar el teu progrés.
</div>