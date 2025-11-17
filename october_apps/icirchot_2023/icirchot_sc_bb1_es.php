
<p style="margin-bottom: 1em;">Mide el progreso circular desde la capacidad que las compañías hoteleras disponen para reinvertir, reinventarse y reorganizarse.
</p>
<p><span style="color:#ffa101;">OBJETIVO</span>: asegurar el <span style="color:#ffa101;">POTENCIAL</span> de la estrategia circular de <b><?php echo $nom_companyia ?></b>.
<br/>
Se recomienda la incorporación en la habitual toma de decisiones de <span style="color:#ffa101;">PAUTAS DE PLANIFICACIÓN CIRCULAR</span>.
</p>
<p>Puedes medir el progreso de tus indicadores clave respecto de resultados anteriores: 
	<select id="template" style="width:42%; float:right; margin-top:-2px;" onchange="update_template(this.value)">
		<option value="-1"><?php if (count($array_plantilles)==0){ echo "No tienes ningún ejercicio anterior guardado"; }else{ echo "Selecciona"; } ?></option>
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
		<th>INDICADORES CLAVE</th>
		<th colspan="4">RESULTADOS</th>
		<th style="background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 15px; background-position: 100% 15%; cursor: help; " onMouseOver="javascript:show('tooltip_progres');" onMouseOut="javascript:hide('tooltip_progres');"><span class="width-100">PROGRESO   </span></th>
		<th>PAUTAS</th>
	</thead>
	<tbody>
		<tr>
			<td rowspan="4" width="75" style="padding-top: 20px; text-align: right; padding-right: 20px;">
				<img width="30" src="img/icones/v11_1.svg">
			</td>
			<td rowspan="4" width="150" style="color: #ffa101; padding-top: 20px;">
				Vector 1.1<br>
				Inversión
			</td>
			<td width="28" style="color: #ffa101; padding-top: 20px;">I1</td>
			<td width="520" style="padding-top: 20px;">
				Inversión en ampliación o mejora de la dotación de recursos<br/>
				<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Capital físico<br/>
				<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Capital humano<br/>
				<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Capital tecnológico<br/>
			</td>
			<td width="130" style="text-align: right; padding-top: 20px;">
				<br/>
				<?php echo $bb1_p1_1; ?>&nbsp;€/hab.<br/>
				<?php echo $bb1_p1_2; ?>&nbsp;€/hab.<br/>
				<?php echo $bb1_p1_3; ?>&nbsp;€/hab.
			</td>
			<td width="15" style="text-align: left; padding-top: 20px;">&nbsp;
			</td>
			<td width="30" style="text-align: left; padding-top: 20px;">
				<br/>
				<svg height="20" width="25" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $i1_1_color; ?>" stroke-width="1" fill="<?php echo $i1_1_color; ?>" style=" margin-top:10px;"/></svg><br>
				<svg height="20" width="25" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $i1_2_color; ?>" stroke-width="1" fill="<?php echo $i1_2_color; ?>" style=" margin-top:10px;"/></svg><br/>
				<svg height="20" width="25" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $i1_3_color; ?>" stroke-width="1" fill="<?php echo $i1_3_color; ?>" style=" margin-top:10px;"/></svg>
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
				Fracción de la inversión vinculada a buenas prácticas circulares<br/>
				<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Infraestructuras y equipos<br/>
				<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Formación de trabajadores<br/>
				<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Integración tecnológica<br/>
			</td>
			<td style="text-align: right;">
				<br/>
				<?php echo $bb1_p2_1; ?>%<br>
				<?php echo $bb1_p2_2; ?>%<br/>
				<?php echo $bb1_p2_3; ?>%
			</td>
			<td style="text-align: left;">
			</td>
			<td style="text-align: left;" class="cercles">
				<br/>
				<svg height="20" width="20" style="vertical-align: middle; "><circle cx="11" cy="7" r="6" stroke="<?php echo $i2_1_color; ?>" stroke-width="1" fill="<?php echo $i2_1_color; ?>" style=" margin-top:10px;"/></svg><br>
				<svg height="20" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $i2_2_color; ?>" stroke-width="1" fill="<?php echo $i2_2_color; ?>" style=" margin-top:10px;"/></svg><br/>
				<svg height="20" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $i2_3_color; ?>" stroke-width="1" fill="<?php echo $i2_3_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td style="color: #ffa101;"><br/>
				<span style="cursor:pointer; padding-left: 5px;" onClick="<?php if ($cont_bb1_i2 == count($array_est_preguntes))  echo "$('#modal_bb1_i2_1')[0].click();"; else echo "$('#modal_bb1_i2_1_sense')[0].click();"; ?>"><img width="14" style="margin-top: 1px;" src="img/hotel_detail.svg"></span><br/>
				<span style="cursor:pointer; padding-left: 5px;" onClick="<?php if ($cont_bb1_i2 == count($array_est_preguntes))  echo "$('#modal_bb1_i2_2')[0].click();"; else echo "$('#modal_bb1_i2_2_sense')[0].click();"; ?>"><img width="14" style="margin-top: 1px;" src="img/hotel_detail.svg"></span><br/>
				<span style="cursor:pointer; padding-left: 5px;" onClick="<?php if ($cont_bb1_i2 == count($array_est_preguntes))  echo "$('#modal_bb1_i2_3')[0].click();"; else echo "$('#modal_bb1_i2_3_sense')[0].click();"; ?>"><img width="14" style="margin-top: 1px;" src="img/hotel_detail.svg"></span><br/>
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
				Calidad del inventario de mobiliario y equipamiento disponible
			</td>
			<td style="text-align: right;">
				<?php echo $bb1_p3; ?>
			</td>
			<td style="text-align: left;">
			</td>
			<td style="text-align: left;" class="cercles">
				<svg height="20" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $i3_color; ?>" stroke-width="1" fill="<?php echo $i3_color; ?>" style=" margin-top:10px;"/></svg>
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
				Importancia de la circularidad en las decisiones de inversión
			</td>
			<td style="text-align: right;">
				<?php echo $bb1_p4; ?>
			</td>
			<td style="text-align: left;">
			</td>
			<td style="text-align: left;" class="cercles">
				<svg height="20" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $i4_color; ?>" stroke-width="1" fill="<?php echo $i4_color; ?>" style=" margin-top:10px;"/></svg>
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
				Innovación
			</td>
			<td style="color: #ffa101; padding-top: 20px;">I5</td>
			<td style="padding-top: 20px;">
				Plantilla de servicios centrales vinculada a la innovación de productos y servicios
			</td>
			<td style="text-align: right; padding-top: 20px;">
				<?php echo $bb1_p5; ?>%
			</td>
			<td style="text-align: left; padding-top: 20px;">
				
			</td>
			<td style="text-align: left; padding-top: 22px;" class="cercles">
				<svg height="20" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $i5_color; ?>" stroke-width="1" fill="<?php echo $i5_color; ?>" style=" margin-top:10px;"/></svg>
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
				Integración digital de los procesos de gestión<br/>
				<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Relación con clientes<br/>
				<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Relación con proveedores<br/>
				<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Procesos de gestión interna<br/>
			</td>
			<td style="text-align: right;">
				<br/>
				<?php echo $bb1_p6_1; ?><br>
				<?php echo $bb1_p6_2; ?><br/>
				<?php echo $bb1_p6_3; ?>
			</td>
			<td style="text-align: left;">
			</td>
			<td style="text-align: left;" class="cercles">
				<br/>
				<svg height="20" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $i6_1_color; ?>" stroke-width="1" fill="<?php echo $i6_1_color; ?>" style=" margin-top:10px;"/></svg><br>
				<svg height="20" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $i6_2_color; ?>" stroke-width="1" fill="<?php echo $i6_2_color; ?>" style=" margin-top:10px;"/></svg><br/>
				<svg height="20" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $i6_3_color; ?>" stroke-width="1" fill="<?php echo $i6_3_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td style="color: #ffa101;"><br/>
				<span style="cursor:pointer; padding-left: 5px;" onClick="<?php if ($cont_bb1_p6 == count($array_est_preguntes))  echo "$('#modal_bb1_p6_1')[0].click();"; else echo "$('#modal_bb1_p6_1_sense')[0].click();"; ?>"><img width="14" style="margin-top: 1px;" src="img/hotel_detail.svg"></span><br/>
				<span style="cursor:pointer; padding-left: 5px;" onClick="<?php if ($cont_bb1_p6 == count($array_est_preguntes))  echo "$('#modal_bb1_p6_2')[0].click();"; else echo "$('#modal_bb1_p6_2_sense')[0].click();"; ?>"><img width="14" style="margin-top: 1px;" src="img/hotel_detail.svg"></span><br/>
				<span style="cursor:pointer; padding-left: 5px;" onClick="<?php if ($cont_bb1_p6 == count($array_est_preguntes))  echo "$('#modal_bb1_p6_3')[0].click();"; else echo "$('#modal_bb1_p6_3_sense')[0].click();"; ?>"><img width="14" style="margin-top: 1px;" src="img/hotel_detail.svg"></span><br/>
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
				Gobernanza
			</td>
			<td style="color: #ffa101; padding-top: 20px;">I7</td>
			<td style="padding-top: 20px;">
				Objetivos corporativos vinculados a buenas prácticas circulares

			</td>
			<td style="text-align: right; padding-top: 20px;">
				<?php echo $bb1_p7; ?>%
			</td>
			<td style="text-align: left; padding-top: 20px;">
				
			</td>
			<td style="text-align: left; padding-top: 20px;" class="cercles">
				<svg height="20" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $i7_color; ?>" stroke-width="1" fill="<?php echo $i7_color; ?>" style=" margin-top:10px;"/></svg>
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
				Optimización de la implementación de buenas prácticas circulares
			</td>
			<td style="text-align: right;">
				<?php echo $bb1_p8; ?>
			</td>
			<td style="text-align: left;">
			</td>
			<td style="text-align: left;" class="cercles">
				<svg height="20" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $i8_color; ?>" stroke-width="1" fill="<?php echo $i8_color; ?>" style=" margin-top:10px;"/></svg>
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
				Tareas estandarizables sujetas a protocolos formales

			</td>
			<td style="text-align: right;">
				<?php echo $bb1_p9; ?>%
			</td>
			<td style="text-align: left;">
			</td>
			<td style="text-align: left;" class="cercles">
				<svg height="20" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $i9_color; ?>" stroke-width="1" fill="<?php echo $i9_color; ?>" style=" margin-top:10px;"/></svg>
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
				Periodicidad de seguimiento del progreso circular
			</td>
			<td style="text-align: right;">
				<?php echo $bb1_p10; ?>&nbsp;<?php if($bb1_p10==1) echo "mes"; elseif($bb1_p10!="-") echo "meses"; ?>
			</td>
			<td style="text-align: left;">
			</td>
			<td style="text-align: left;" class="cercles">
				<svg height="20" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $i10_color; ?>" stroke-width="1" fill="<?php echo $i10_color; ?>" style=" margin-top:10px;"/></svg>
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
			<p style="padding:5px; margin-bottom:10px; text-align: left;">
				 <span style="color:#ffa101;">I2</span> · Fracción de la inversión vinculada a buenas prácticas circulares en infraestructuras y equipos
			<br/><br/>No se ha completado la desagregación por establecimiento para este indicador.
			</p>
		</div>
	</div>
</div>
<a href="#openModal_bb1_i2_2_sense" id="modal_bb1_i2_2_sense" style="display:none;">sense</a> 
<div id="openModal_bb1_i2_2_sense" class="modalDialog">
	<div style="width:405px">
		<a href="#close" title="Close" class="close">X</a>
			<p style="padding:5px; margin-bottom:10px; text-align: left;">
				 <span style="color:#ffa101;">I2</span> · Fracción de la inversión vinculada a buenas prácticas circulares en formación de trabajadores
			<br/><br/>No se ha completado la desagregación por establecimiento para este indicador.
			</p>
		</div>
	</div>
</div>
<a href="#openModal_bb1_i2_3_sense" id="modal_bb1_i2_3_sense" style="display:none;">sense</a> 
<div id="openModal_bb1_i2_3_sense" class="modalDialog">
	<div style="width:405px">
		<a href="#close" title="Close" class="close">X</a>
			<p style="padding:5px; margin-bottom:10px; text-align: left;">
				 <span style="color:#ffa101;">I2</span> · Fracción de la inversión vinculada a buenas prácticas circulares en integración tecnológica
			<br/><br/>No se ha completado la desagregación por establecimiento para este indicador.
			</p>
		</div>
	</div>
</div>
<a href="#openModal_bb1_i2_1" id="modal_bb1_i2_1" style="display:none;">sense</a> 
<div id="openModal_bb1_i2_1" class="modalDialog">
	<div style="width:480px">
		<a href="#close" title="Close" class="close">X</a>
		<center>
			<p style="padding:5px; margin-bottom:10px; text-align: left;">
				 <span style="color:#ffa101;">I2</span> · Fracción de la inversión vinculada a buenas prácticas circulares en infraestructuras y equipos
			</p>
		</center>
		<table id="taula_bb1_i2_1">
			<thead>
				<td style="color: #ffa101; width: 210px !important"></td>
				<td style="color: #ffa101; width: 80px !important; text-align: center;">Valor</td>
				<td style="color: #ffa101; width: 33.3% !important; text-align: center;">Respecto compañía</td>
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
			<p style="padding:5px; margin-bottom:10px; text-align: left;">
				 <span style="color:#ffa101;">I2</span> · Fracción de la inversión vinculada a buenas prácticas circulares en formación de trabajadores
			</p>
		</center>
		<table id="taula_bb1_i2_2">
			<thead>
				<td style="color: #ffa101; width: 210px !important"></td>
				<td style="color: #ffa101; width: 80px !important; text-align: center;">Valor</td>
				<td style="color: #ffa101; width: 33.3%; text-align: center;">Respecto compañía</td>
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
			<p style="padding:5px; margin-bottom:10px; text-align: left;">
				 <span style="color:#ffa101;">I2</span> · Fracción de la inversión vinculada a buenas prácticas circulares en integración tecnológica
			</p>
		</center>
		<table id="taula_bb1_i2_3">
			<thead>
				<td style="color: #ffa101; width: 210px !important"></td>
				<td style="color: #ffa101; width: 80px !important; text-align: center;">Valor</td>
				<td style="color: #ffa101; width: 33.3%; text-align: center;">Respecto compañía</td>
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
			<p style="padding:5px; margin-bottom:10px; text-align: left; padding-right:20px;">
				 <span style="color:#ffa101;">I6</span> · Integración digital de los procesos de gestión en la relación con los clientes
			<br/><br/>No se ha completado la desagregación por establecimiento para este indicador.
			</p>
		</div>
	</div>
</div>  
<a href="#openModal_bb1_p6_2_sense" id="modal_bb1_p6_2_sense" style="display:none;">sense</a> 
<div id="openModal_bb1_p6_2_sense" class="modalDialog">
	<div style="width:405px">
		<a href="#close" title="Close" class="close">X</a>
			<p style="padding:5px; margin-bottom:10px; text-align: left;">
				 <span style="color:#ffa101;">I6</span> · Integración digital de los procesos de gestión en la relación con proveedores
			<br/><br/>No se ha completado la desagregación por establecimiento para este indicador.
			</p>
		</div>
	</div>
</div>  
<a href="#openModal_bb1_p6_3_sense" id="modal_bb1_p6_3_sense" style="display:none;">sense</a> 
<div id="openModal_bb1_p6_3_sense" class="modalDialog">
	<div style="width:405px">
		<a href="#close" title="Close" class="close">X</a>
			<p style="padding:5px; margin-bottom:10px; text-align: left;">
				 <span style="color:#ffa101;">I6</span> · Integración digital de los procesos de gestión en la relación con los porcesos de gestión interna
			<br/><br/>No se ha completado la desagregación por establecimiento para este indicador.
			</p>
		</div>
	</div>
</div>  
<a href="#openModal_bb1_p6_1" id="modal_bb1_p6_1" style="display:none;">sense</a> 
<div id="openModal_bb1_p6_1" class="modalDialog">
	<div style="width:480px">
		<a href="#close" title="Close" class="close">X</a>
		<center>
			<p style="padding:5px; margin-bottom:10px; text-align: left;">
				 <span style="color:#ffa101;">I6</span> · Integración digital de los procesos de gestión en la relación con los clientes
			</p>
		</center>
		<table id="taula_bb1_p6_1">
			<thead>
				<td style="color: #ffa101; width: 210px !important"></td>
				<td style="color: #ffa101; width: 80px !important; text-align: center;">Valor</td>
				<td style="color: #ffa101; width: 33.3%; text-align: center;">Respecto compañía</td>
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
			<p style="padding:5px; margin-bottom:10px; text-align: left;">
				 <span style="color:#ffa101;">I6</span> · Integración digital de los procesos de gestión en la relación con proveedores
			</p>
		</center>
		<table id="taula_bb1_p6_2">
			<thead>
				<td style="color: #ffa101; width: 210px !important"></td>
				<td style="color: #ffa101; width: 80px !important; text-align: center;">Valor</td>
				<td style="color: #ffa101; width: 33.3%; text-align: center;">Respecto compañía</td>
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
			<p style="padding:5px; margin-bottom:10px; text-align: left;">
				 <span style="color:#ffa101;">I6</span> · Integración digital de los procesos de gestión en la gestión interna
			</p>
		</center>
		<table id="taula_bb1_p6_3">
			<thead>
				<td style="color: #ffa101; width: 210px !important"></td>
				<td style="color: #ffa101; width: 80px !important; text-align: center;">Valor</td>
				<td style="color: #ffa101; width: 33.3%; text-align: center;">Respecto compañía</td>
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
 	DOTAR: asegurar los recursos necesarios para afrontar la implementación de buenas prácticas circulares.
</div>
 <div class="caselles" id="tooltip_alinear" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 	ALINEAR: orientar los recursos disponibles a los objetivos y prioridades anuales de circularidad. 
</div>
 <div class="caselles" id="tooltip_canalizar" style="font-size: 13px; font-style: normal; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 	CANALIZAR: determinar específicamente los recursos destinados a implementar las buenas prácticas circulares en tiempo y forma a través del <i>portfolio</i> de establecimientos.
</div>
 <div class="caselles" id="tooltip_evaluar" style="font-size: 13px; font-style: normal; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 	EVALUAR: estimar los resultados derivados de la aplicación concreta de recursos a los objetivos de circularidad establecidos a corto y medio plazo. 
</div>
 <div class="caselles" id="tooltip_progres" style="font-size: 13px; font-style: normal; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 	Selecciona un ejercicio de autodiagnóstico anterior para medir tu progreso
</div>