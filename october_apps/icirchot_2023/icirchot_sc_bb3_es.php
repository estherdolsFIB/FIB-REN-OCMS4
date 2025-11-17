
<p style="margin-bottom: 1em;">Mide el progreso circular desde la capacidad que atesoran las compañías para implicar a sus principales grupos de interés y asegurar, así, el impacto de su estrategia circular.
</p>
<p><span style="color:#ffa101;">OBJETIVO</span>: asegurar el <span style="color:#ffa101;">IMPACTO</span> de la estrategia circular de <b><?php echo $nom_companyia ?></b>.
<br/>
Se recomienda la incorporación en la habitual toma de decisiones de <span style="color:#ffa101;">PAUTAS DE COMPROMISO CIRCULAR</span>.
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
		<th style="background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 15px; background-position: 100% 15%; cursor: help; " onMouseOver="javascript:show('tooltip_progres3');" onMouseOut="javascript:hide('tooltip_progres3');"><span class="width-100">PROGRESO   </span></th>
		<th>PAUTAS</th>
	</thead>
	<tbody>
		<tr>
			<td rowspan="4" width="75" style="padding-top: 20px; text-align: right; padding-right: 20px;">
				<img width="30" src="img/icones/v31_1.svg">
			</td>
			<td rowspan="4" width="150" style="color: #ffa101; padding-top: 20px;">
				Vector 3.1<br>
				Trabajadores
			</td>
			<td width="28" style="color: #ffa101; padding-top: 20px;">I1</td>
			<td width="520" style="padding-top: 20px;">
				Actividades de comunicación en torno a objetivos y prioridades circulares
			</td>
			<td width="130" style="text-align: right; padding-top: 20px;">
				<?php echo $bb3_p1; ?>/año
			</td>
			<td width="15" style="text-align: left; padding-top: 20px;">&nbsp;
			</td>
			<td width="30" style="text-align: left; padding-top: 20px;" class="cercles">
				<svg height="20" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $bb3_p1_color; ?>" stroke-width="1" fill="<?php echo $bb3_p1_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td width="70" style="padding-top: 20px;"></td>
			<td width="120" style="padding-top: 20px;text-align:center">
				<?php if ($template>0) { ?>
					<img width="15" src="img/<?php echo $temp_bb3_p1_fletxa; ?>" onMouseOver="javascript:show('tooltip_bb3_p1');" onMouseOut="javascript:hide('tooltip_bb3_p1');"/>
					<div class="caselles2"  id="tooltip_bb3_p1" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb3_p1 . "/año"; ?>
					</div>
				<?php } ?>
			</td>
			<td width="100" style="padding-top: 20px;" class="pautes"><img width="30" style="margin-top:-10px;" src="img/icones/sensibilizar.svg" onMouseOver="javascript:show('tooltip_sensibilizar1');" onMouseOut="javascript:hide('tooltip_sensibilizar1');"/></td>
		</tr>
		<tr>
			<td style="color: #ffa101;">I2</td>
			<td>
				Plantilla que ha recibido formación en circularidad
			</td>
			<td style="text-align: right;">
				<?php echo $bb3_p2; ?>%
			</td>
			<td style="text-align: left;">
			</td>
			<td style="text-align: left;" class="cercles">
				<svg height="20" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $bb3_p2_color; ?>" stroke-width="1" fill="<?php echo $bb3_p2_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td style="color: #ffa101;">
				<span style="cursor:pointer; padding-left: 5px;" onClick="<?php if ($cont_bb3_p2 == count($array_est_preguntes))  echo "$('#modal_bb3_p2')[0].click();"; else echo "$('#modal_bb3_p2_sense')[0].click();"; ?>"><img width="14" style="margin-top: 1px;" src="img/hotel_detail.svg"></span>
			</td>
			<td style="text-align:center">
				<?php if ($template>0) { ?>
					<img width="15" src="img/<?php echo $temp_bb3_p2_fletxa; ?>" onMouseOver="javascript:show('tooltip_bb3_p2');" onMouseOut="javascript:hide('tooltip_bb3_p2');"/>
					<div class="caselles2"  id="tooltip_bb3_p2" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb3_p2 . "%"; ?>
					</div>
				<?php } ?>
			</td>
			<td class="pautes"><img width="30" style="margin-top:-10px;" src="img/icones/empoderar.svg" onMouseOver="javascript:show('tooltip_empoderar1');" onMouseOut="javascript:hide('tooltip_empoderar1');"/></td>
		</tr>
		<tr>
			<td style="color: #ffa101;">I3</td>
			<td>
				Fomento de la participación real y efectiva de la plantilla
			</td>
			<td style="text-align: right;">
				<?php echo $bb3_p3; ?>
			</td>
			<td style="text-align: left;">
			</td>
			<td style="text-align: left;" class="cercles">
				<svg height="20" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $bb3_p3_color; ?>" stroke-width="1" fill="<?php echo $bb3_p3_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td style="color: #ffa101;">
			</td>
			<td style="text-align:center;">
				<?php if ($template>0) { ?>
					<img width="15" src="img/<?php echo $temp_bb3_p3_fletxa; ?>" onMouseOver="javascript:show('tooltip_bb3_p3');" onMouseOut="javascript:hide('tooltip_bb3_p3');"/>
					<div class="caselles2"  id="tooltip_bb3_p3" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb3_p3 . ""; ?>
					</div>
				<?php } ?>
			</td>
			<td class="pautes"><img width="30" style="margin-top:-10px;" src="img/icones/movilizar.svg" onMouseOver="javascript:show('tooltip_movilizar1');" onMouseOut="javascript:hide('tooltip_movilizar1');"/></td>
		</tr>
		<tr>
			<td style="color: #ffa101;">I4</td>
			<td>
				Reuniones o sesiones de <i>team building</i> para valorar resultados circulares 
			</td>
			<td style="text-align: right;">
				<?php echo $bb3_p4; ?>/año
			</td>
			<td style="text-align: left;">
			</td>
			<td style="text-align: left;" class="cercles">
				<svg height="20" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $bb3_p4_color; ?>" stroke-width="1" fill="<?php echo $bb3_p4_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td style="color: #ffa101;">
			</td>
			<td style="text-align:center;">
				<?php if ($template>0) { ?>
					<img width="15" src="img/<?php echo $temp_bb3_p4_fletxa; ?>" onMouseOver="javascript:show('tooltip_bb3_p4');" onMouseOut="javascript:hide('tooltip_bb3_p4');"/>
					<div class="caselles2"  id="tooltip_bb3_p4" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb3_p4 . "/año"; ?>
					</div>
				<?php } ?>
			</td>
			<td class="pautes"><img width="30" style="margin-top:-10px;" src="img/icones/reconocer.svg" onMouseOver="javascript:show('tooltip_reconocer1');" onMouseOut="javascript:hide('tooltip_reconocer1');"/></td>
		</tr>
		<!--- V2 --->
		<tr style="border-top: 1px solid #444;">
			<td rowspan="3" style="padding-top: 20px; text-align: right; padding-right: 20px;">
				<img width="30" src="img/icones/v32_1.svg">
			</td>
			<td rowspan="3" style="color: #ffa101; padding-top: 20px;">
				Vector 3.2<br>
				Proveedores
			</td>
			<td style="color: #ffa101; padding-top: 20px;">I5</td>
			<td style="padding-top: 20px;">
				Proveedores que operan bajo un código de conducta circular
			</td>
			<td style="text-align: right; padding-top: 20px;">
				<?php echo $bb3_p5; ?>%
			</td>
			<td style="text-align: left; padding-top: 20px;">
				
			</td>
			<td style="text-align: left; padding-top: 20px;" class="cercles">
				<svg height="20" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $bb3_p5_color; ?>" stroke-width="1" fill="<?php echo $bb3_p5_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td style="padding-top: 20px;"></td>
			<td style="padding-top: 20px;text-align:center;">
				<?php if ($template>0) { ?>
					<img width="15" src="img/<?php echo $temp_bb3_p5_fletxa; ?>" onMouseOver="javascript:show('tooltip_bb3_p5');" onMouseOut="javascript:hide('tooltip_bb3_p5');"/>
					<div class="caselles2"  id="tooltip_bb3_p5" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb3_p5 . "%"; ?>
					</div>
				<?php } ?>
			</td>
			<td style="padding-top: 20px;" class="pautes"><img width="30" style="margin-top:-10px;" src="img/icones/sensibilizar.svg" onMouseOver="javascript:show('tooltip_sensibilizar2');" onMouseOut="javascript:hide('tooltip_sensibilizar2');"/></td>
		</tr>
		<tr>
			<td style="color: #ffa101;">I6</td>
			<td>
				Frecuencia de sesiones conjuntas para explorar mejoras circulares
			</td>
			<td style="text-align: right;">
				<?php echo $bb3_p6; ?>
			</td>
			<td style="text-align: left;">
			</td>
			<td style="text-align: left;" class="cercles">
				<svg height="20" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $bb3_p6_color; ?>" stroke-width="1" fill="<?php echo $bb3_p6_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td style="color: #ffa101;">
			</td>
			<td style="text-align:center;">
				<?php if ($template>0) { ?>
					<img width="15" src="img/<?php echo $temp_bb3_p6_fletxa; ?>" onMouseOver="javascript:show('tooltip_bb3_p6');" onMouseOut="javascript:hide('tooltip_bb3_p6');"/>
					<div class="caselles2"  id="tooltip_bb3_p6" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb3_p6 . ""; ?>
					</div>
				<?php } ?>
			</td>
			<td class="pautes"><img width="30" style="margin-top:-10px;" src="img/icones/empoderar.svg" onMouseOver="javascript:show('tooltip_empoderar2');" onMouseOut="javascript:hide('tooltip_empoderar2');"/></td>
		</tr>
		<tr>
			<td style="color: #ffa101;">I7</td>
			<td>
				Propuestas planteadas a proveedores a favor de la implementación de buenas prácticas circulares
			</td>
			<td style="text-align: right;">
				<?php echo $bb3_p7; ?>/año
			</td>
			<td style="text-align: left;">
			</td>
			<td style="text-align: left;" class="cercles">
				<svg height="20" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $bb3_p7_color; ?>" stroke-width="1" fill="<?php echo $bb3_p7_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td style="color: #ffa101;">
			</td>
			<td style="text-align:center;">
				<?php if ($template>0) { ?>
					<img width="15" src="img/<?php echo $temp_bb3_p7_fletxa; ?>" onMouseOver="javascript:show('tooltip_bb3_p7');" onMouseOut="javascript:hide('tooltip_bb3_p7');"/>
					<div class="caselles2"  id="tooltip_bb3_p7" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb3_p7 . "/año"; ?>
					</div>
				<?php } ?>
			</td>
			<td class="pautes"><img width="30" style="margin-top:-10px;" src="img/icones/movilizar.svg" onMouseOver="javascript:show('tooltip_movilizar2');" onMouseOut="javascript:hide('tooltip_movilizar2');"/></td>
		</tr>
		<!--- V3 --->
		<tr style="border-top: 1px solid #444;">
			<td rowspan="4" style="padding-top: 20px; text-align: right; padding-right: 20px;">
				<img width="30" src="img/icones/v33_1.svg">
			</td>
			<td rowspan="4" style="color: #ffa101; padding-top: 20px;">
				Vector 3.3<br>
				Clientes
			</td>
			<td style="color: #ffa101; padding-top: 20px;">I8</td>
			<td style="padding-top: 20px;">
				Soportes de comunicación en torno a objetivos y prioridades circulares

			</td>
			<td style="text-align: right; padding-top: 20px;">
				<?php echo $bb3_p8; ?>
			</td>
			<td style="text-align: left; padding-top: 20px;">
				
			</td>
			<td style="text-align: left; padding-top: 20px;" class="cercles">
				<svg height="20" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $bb3_p8_color; ?>" stroke-width="1" fill="<?php echo $bb3_p8_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td style="padding-top: 20px;"></td>
			<td style="padding-top: 20px;text-align:center;">
				<?php if ($template>0) { ?>
					<img width="15" src="img/<?php echo $temp_bb3_p8_fletxa; ?>" onMouseOver="javascript:show('tooltip_bb3_p8');" onMouseOut="javascript:hide('tooltip_bb3_p8');"/>
					<div class="caselles2"  id="tooltip_bb3_p8" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb3_p8 . ""; ?>
					</div>
				<?php } ?>
			</td>
			<td style="padding-top: 20px;" class="pautes"><img width="30" style="margin-top:-10px;" src="img/icones/sensibilizar.svg" onMouseOver="javascript:show('tooltip_sensibilizar3');" onMouseOut="javascript:hide('tooltip_sensibilizar3');"/></td>
		</tr>	
		<tr>
			<td style="color: #ffa101;">I9</td>
			<td>
				Guías y recomendaciones de uso y consumo circular
			</td>
			<td style="text-align: right;">
				<?php echo $bb3_p9; ?>
			</td>
			<td style="text-align: left;">
			</td>
			<td style="text-align: left;" class="cercles">
				<svg height="20" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $bb3_p9_color; ?>" stroke-width="1" fill="<?php echo $bb3_p9_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td style="color: #ffa101;">
				<span style="cursor:pointer; padding-left: 5px;" onClick="<?php if ($cont_bb3_p9 == count($array_est_preguntes))  echo "$('#modal_bb3_p9')[0].click();"; else echo "$('#modal_bb3_p9_sense')[0].click();"; ?>"><img width="14" style="margin-top: 1px;" src="img/hotel_detail.svg"></span>
			</td>
			<td style="text-align:center;">
				<?php if ($template>0) { ?>
					<img width="15" src="img/<?php echo $temp_bb3_p9_fletxa; ?>" onMouseOver="javascript:show('tooltip_bb3_p9');" onMouseOut="javascript:hide('tooltip_bb3_p9');"/>
					<div class="caselles2"  id="tooltip_bb3_p9" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb3_p9 . ""; ?>
					</div>
				<?php } ?>
			</td>
			<td class="pautes"><img width="30" style="margin-top:-10px;" src="img/icones/empoderar.svg" onMouseOver="javascript:show('tooltip_empoderar3');" onMouseOut="javascript:hide('tooltip_empoderar3');"/></td>
		</tr>
		<tr>
			<td style="color: #ffa101;">I10</td>
			<td>
				Fomento de la participación real y efectiva de los clientes

			</td>
			<td style="text-align: right;">
				<?php echo $bb3_p10; ?>
			</td>
			<td style="text-align: left;">
			</td>
			<td style="text-align: left;" class="cercles">
				<svg height="20" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $bb3_p10_color; ?>" stroke-width="1" fill="<?php echo $bb3_p10_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td style="color: #ffa101;">
			</td>
			<td style="text-align:center;">
				<?php if ($template>0) { ?>
					<img width="15" src="img/<?php echo $temp_bb3_p10_fletxa; ?>" onMouseOver="javascript:show('tooltip_bb3_p10');" onMouseOut="javascript:hide('tooltip_bb3_p10');"/>
					<div class="caselles2"  id="tooltip_bb3_p10" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb3_p10 . ""; ?>
					</div>
				<?php } ?>
			</td>
			<td class="pautes"><img width="30" style="margin-top:-10px;" src="img/icones/movilizar.svg" onMouseOver="javascript:show('tooltip_movilizar3');" onMouseOut="javascript:hide('tooltip_movilizar3');"/></td>
		</tr>
		<tr>
			<td style="color: #ffa101;">I11</td>
			<td>
				Sugerencias y propuestas de mejora recogidas en materia de circularidad
			</td>
			<td style="text-align: right;">
				<?php echo $bb3_p11; ?>/10.000 pern.
			</td>
			<td style="text-align: left;">
			</td>
			<td style="text-align: left;" class="cercles">
				<svg height="20" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $bb3_p11_color; ?>" stroke-width="1" fill="<?php echo $bb3_p11_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td style="color: #ffa101;">
			</td>
			<td style="text-align:center;">
				<?php if ($template>0) { ?>
					<img width="15" src="img/<?php echo $temp_bb3_p11_fletxa; ?>" onMouseOver="javascript:show('tooltip_bb3_p11');" onMouseOut="javascript:hide('tooltip_bb3_p11');"/>
					<div class="caselles2"  id="tooltip_bb3_p11" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb3_p11 . "/10.000 pern."; ?>
					</div>
				<?php } ?>
			</td>
			<td class="pautes"><img width="30" style="margin-top:-10px;" src="img/icones/reconocer.svg" onMouseOver="javascript:show('tooltip_reconocer3');" onMouseOut="javascript:hide('tooltip_reconocer3');"/></td>
		</tr>
	</tbody>
</table>


<a href="#openModal_bb3_p2_sense" id="modal_bb3_p2_sense" style="display:none;">sense</a> 
<div id="openModal_bb3_p2_sense" class="modalDialog">
	<div style="width:405px">
		<a href="#close" title="Close" class="close">X</a>
			<p style="padding:5px; margin-bottom:10px; text-align: left;">
				 <span style="color:#ffa101;">I2</span> · Plantilla que ha recibido formación en circularidad
			<br/><br/>No se ha completado la desagregación por establecimiento para este indicador.
			</p>
		
	</div>
</div> 
<a href="#openModal_bb3_p2" id="modal_bb3_p2" style="display:none;">sense</a> 
<div id="openModal_bb3_p2" class="modalDialog">
	<div style="width:480px">
		<a href="#close" title="Close" class="close">X</a>
		<center>
			<p style="padding:5px; margin-bottom:10px; text-align: left;">
				 <span style="color:#ffa101;">I2</span> · Plantilla que ha recibido formación en circularidad
			</p>
		</center>
		<table id="taula_bb3_p2">
			<thead>
				<td style="color: #ffa101; width: 210px !important"></td>
				<td style="color: #ffa101; width: 80px !important; text-align: center;">Valor</td>
				<td style="color: #ffa101; width: 33.3%; text-align: center;">Respecto compañía</td>
			</thead>
			<tbody>
			<?php for($i=0; $i<count($array_est_preguntes); $i++){ ?>
			<tr>
				<td style="text-align: left;"><span style="color:#ffa101; margin-left: 5px;">•</span>&nbsp;<?php echo $array_est_preguntes[$i]["establiment"]; ?></td>
				<td style="text-align: center;"><?php echo ${"bb3_p2_".$array_est_preguntes[$i]["id_est"]} ?>%</td>
				<td style="font-size: 20px; text-align: center; " ><?php echo (floatval(str_replace(",",".",str_replace(".","",${"bb3_p2_".$array_est_preguntes[$i]["id_est"]}))) < floatval(str_replace(",",".",str_replace(".","",$bb3_p2))) ? "-" : (floatval(str_replace(",",".",str_replace(".","",${"bb3_p2_".$array_est_preguntes[$i]["id_est"]}))) > floatval(str_replace(",",".",str_replace(".","",$bb3_p2))) ? "<span style='color:#ffa101; font-size:20px;'>+</span>" : "=")); ?></td>
			</tr>
			<?php } ?>
			</tbody>
		</table>
	</div>
</div>  
<a href="#openModal_bb3_p9_sense" id="modal_bb3_p9_sense" style="display:none;">sense</a> 
<div id="openModal_bb3_p9_sense" class="modalDialog">
	<div style="width:405px">
		<a href="#close" title="Close" class="close">X</a>
			<p style="padding:5px; margin-bottom:10px; text-align: left; padding-right:20px;">
				 <span style="color:#ffa101;">I9</span> · Guías y recomendaciones de uso y consumo circular
			<br/><br/>No se ha completado la desagregación por establecimiento para este indicador.
			</p>
		
	</div>
</div> 

<a href="#openModal_bb3_p9" id="modal_bb3_p9" style="display:none;">sense</a> 
<div id="openModal_bb3_p9" class="modalDialog">
	<div style="width:480px">
		<a href="#close" title="Close" class="close">X</a>
		<center>
			<p style="padding:5px; margin-bottom:10px; text-align: left; padding-right:20px;">
				 <span style="color:#ffa101;">I9</span> · Guías y recomendaciones de uso y consumo circular
			</p>
		</center>
		<table id="taula_bb3_p9">
			<thead>
				<td style="color: #ffa101; width: 210px !important"></td>
				<td style="color: #ffa101; width: 80px !important; text-align: center;">Valor</td>
				<td style="color: #ffa101; width: 33.3%; text-align: center;">Respecto compañía</td>
			</thead>
			<tbody>
			<?php for($i=0; $i<count($array_est_preguntes); $i++){ ?>
			<tr>
				<td style="text-align: left;"><span style="color:#ffa101; margin-left: 5px;">•</span>&nbsp;<?php echo $array_est_preguntes[$i]["establiment"]; ?></td>
				<td style="text-align: center;"><?php echo ${"bb3_p9_".$array_est_preguntes[$i]["id_est"]} ?></td>
				<td style="font-size: 20px; text-align: center; " ><?php echo (floatval(str_replace(",",".",str_replace(".","",${"bb3_p9_".$array_est_preguntes[$i]["id_est"]}))) < floatval(str_replace(",",".",str_replace(".","",$bb3_p9))) ? "-" : (floatval(str_replace(",",".",str_replace(".","",${"bb3_p9_".$array_est_preguntes[$i]["id_est"]}))) > floatval(str_replace(",",".",str_replace(".","",$bb3_p9))) ? "<span style='color:#ffa101; font-size:20px;'>+</span>" : "=")); ?></td>
			</tr>
			<?php } ?>
			</tbody>
		</table>
	</div>
</div>  

<!-- tooltips -->
 <div class="caselles"  id="tooltip_sensibilizar1" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 	SENSIBILIZAR: estimular la concienciación de los trabajadores desde la difusión de información sobre los objetivos y buenas prácticas circulares de la compañía. 
</div>
 <div class="caselles"  id="tooltip_sensibilizar2" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 	SENSIBILIZAR: estimular la concienciación de los proveedores desde la difusión de información sobre los objetivos y buenas prácticas circulares de la compañía. 
</div>
 <div class="caselles"  id="tooltip_sensibilizar3" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 	SENSIBILIZAR: estimular la concienciación de los clientes desde la difusión de información sobre los objetivos y buenas prácticas circulares de la compañía. 
</div>
 <div class="caselles"  id="tooltip_empoderar1" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 	EMPODERAR: procurar a los trabajadores la  capacidad y los medios para que puedan actuar de acuerdo con las buenas prácticas circulares de la compañía. 
</div>
 <div class="caselles"  id="tooltip_empoderar2" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 EMPODERAR: procurar a los proveedores la  capacidad y los medios para que puedan actuar de acuerdo con las buenas prácticas circulares de la compañía. 
</div>
 <div class="caselles"  id="tooltip_empoderar3" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 EMPODERAR: procurar a los clientes la  capacidad y los medios para que puedan actuar de acuerdo con las buenas prácticas circulares de la compañía. 
</div>
 <div class="caselles"  id="tooltip_movilizar1" style="font-size: 13px; font-style: normal; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 	MOVILIZAR: promover la acción real y efectiva de los trabajadores en la implementación de las buenas prácticas de la compañía desde la motivación y la aplicación de incentivos.
</div>
 <div class="caselles"  id="tooltip_movilizar2" style="font-size: 13px; font-style: normal; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 MOVILIZAR: promover la acción real y efectiva de los proveedores en la implementación de las buenas prácticas de la compañía desde la motivación y la aplicación de incentivos.
</div>
 <div class="caselles"  id="tooltip_movilizar3" style="font-size: 13px; font-style: normal; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 MOVILIZAR: promover la acción real y efectiva de los clientes en la implementación de las buenas prácticas de la compañía desde la motivación y la aplicación de incentivos.
</div>
 <div class="caselles"  id="tooltip_reconocer1" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 	RECONOCER: hacer partícipes a los trabajadores del avance en la implementación de las buenas prácticas circulares de la compañía a través de una dinámica de retroalimentación continua. 
</div>
 <div class="caselles"  id="tooltip_reconocer2" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 RECONOCER: hacer partícipes a los proveedores del avance en la implementación de las buenas prácticas circulares de la compañía a través de una dinámica de retroalimentación continua.  
</div>
 <div class="caselles"  id="tooltip_reconocer3" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 RECONOCER: hacer partícipes a los clientes del avance en la implementación de las buenas prácticas circulares de la compañía a través de una dinámica de retroalimentación continua.  
</div>
 <div class="caselles" id="tooltip_progres3" style="font-size: 13px; font-style: normal; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 	Selecciona un ejercicio de autodiagnóstico anterior para medir tu progreso
</div>