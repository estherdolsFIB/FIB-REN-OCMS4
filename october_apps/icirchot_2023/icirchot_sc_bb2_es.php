
<p style="margin-bottom: 1em;">Mide el progreso circular desde la capacidad de las compañías para configurar una cadena de valor que asegure operativamente la integración de su estrategia circular en sus principales procesos internos.
</p>
<p><span style="color:#ffa101;">OBJETIVO</span>: asegurar la <span style="color:#ffa101;">INTEGRACIÓN</span> de la estrategia circular de <b><?php echo $nom_companyia ?></b>.
<br/>
Se recomienda la incorporación en la habitual toma de decisiones de <span style="color:#ffa101;">PAUTAS DE PRODUCCIÓN Y CONSUMO CIRCULAR</span>.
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
		<th style="background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 15px; background-position: 100% 15%; cursor: help; " onMouseOver="javascript:show('tooltip_progres2');" onMouseOut="javascript:hide('tooltip_progres2');"><span class="width-100">PROGRESO   </span></th>
		<th>PAUTAS</th>
	</thead>
	<tbody>
		<tr>
			<td rowspan="3" width="75" style="padding-top: 20px; text-align: right; padding-right: 20px;">
				<img width="30" src="img/icones/v21_1.svg">
			</td>
			<td rowspan="3" width="150" style="color: #ffa101; padding-top: 20px;">
				Vector 2.1<br>
				Dotación <br/>de activos
			</td>
			<td width="28" style="color: #ffa101; padding-top: 20px;">I1</td>
			<td width="520" style="padding-top: 20px;">
				Implantación de medidas a favor de la durabilidad de edificios e instalaciones
			</td>
			<td width="130" style="text-align: right; padding-top: 20px;">
				<?php echo $bb2_p1; ?>
			</td>
			<td width="15" style="text-align: left; padding-top: 20px;">&nbsp;
			</td>
			<td width="30" style="text-align: left; padding-top: 20px;" class="cercles">
				<svg height="20" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $bb2_p1_color; ?>" stroke-width="1" fill="<?php echo $bb2_p1_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td width="70" style="color: #ffa101; padding-top: 20px;">
				<span style="cursor:pointer; padding-left: 5px;" onClick="$('#modal_bb2_p1')[0].click();"><img width="14" style="margin-top: 1px;" src="img/hotel_detail.svg"></span>
			</td>
			<td width="120" style="padding-top: 20px;text-align:center;">
				<?php if ($template>0) { ?>
					<img width="15" src="img/<?php echo $temp_bb2_p1_fletxa; ?>" onMouseOver="javascript:show('tooltip_bb2_p1');" onMouseOut="javascript:hide('tooltip_bb2_p1');"/>
					<div class="caselles2"  id="tooltip_bb2_p1" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb2_p1 . ""; ?>
					</div>
				<?php } ?>
			</td>
			<td width="100" style="padding-top: 20px;" class="pautes" ><img width="30" style="margin-top:-10px;" src="img/icones/reducir.svg" onMouseOver="javascript:show('tooltip_reducir');" onMouseOut="javascript:hide('tooltip_reducir');"/></td>
		</tr>
		<tr>
			<td style="color: #ffa101;">I2</td>
			<td>
				Reciclaje de residuos de obras y demoliciones
			</td>
			<td style="text-align: right;">
				<?php echo $bb2_p2; ?>%
			</td>
			<td style="text-align: left;">
			</td>
			<td style="text-align: left;" class="cercles">
				<svg height="20" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $bb2_p2_color; ?>" stroke-width="1" fill="<?php echo $bb2_p2_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td style="text-align: left;">
			</td>
			<td style="text-align:center;">
				<?php if ($template>0) { ?>
					<img width="15" src="img/<?php echo $temp_bb2_p2_fletxa; ?>" onMouseOver="javascript:show('tooltip_bb2_p2');" onMouseOut="javascript:hide('tooltip_bb2_p2');"/>
					<div class="caselles2"  id="tooltip_bb2_p2" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb2_p2 . "%"; ?>
					</div>
				<?php } ?>
			</td>
			<td class="pautes" ><img width="30" style="margin-top:-10px;" src="img/icones/reciclar.svg" onMouseOver="javascript:show('tooltip_reciclar');" onMouseOut="javascript:hide('tooltip_reciclar');"/></td>
		</tr>
		<tr>
			<td style="color: #ffa101;">I3</td>
			<td>
				Certificación energética media de los edificios
			</td>
			<td style="text-align: right;">
				<?php echo $bb2_p3; ?>
			</td>
			<td style="text-align: left;">
			</td>
			<td style="text-align: left;" class="cercles">
				<svg height="20" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $bb2_p3_color; ?>" stroke-width="1" fill="<?php echo $bb2_p3_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td style="color: #ffa101;">
				<span style="cursor:pointer; padding-left: 5px;" onClick="$('#modal_bb2_p3')[0].click();"><img width="14" style="margin-top: 1px;" src="img/hotel_detail.svg"></span>
			</td>
			<td style="text-align:center;">
				<?php if ($template>0) { ?>
					<img width="15" src="img/<?php echo $temp_bb2_p3_fletxa; ?>" onMouseOver="javascript:show('tooltip_bb2_p3');" onMouseOut="javascript:hide('tooltip_bb2_p3');"/>
					<div class="caselles2"  id="tooltip_bb2_p3" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb2_p3 . ""; ?>
					</div>
				<?php } ?>
			</td>
			<td class="pautes"><img width="30" style="margin-top:-10px;" src="img/icones/reducir.svg" onMouseOver="javascript:show('tooltip_reducir');" onMouseOut="javascript:hide('tooltip_reducir');"/></td>
		</tr>
		<!--- V2 --->
		<tr style="border-top: 1px solid #444;">
			<td rowspan="5" style="padding-top: 20px; text-align: right; padding-right: 20px;">
				<img width="30" src="img/icones/v22_1.svg">
			</td>
			<td rowspan="5" style="color: #ffa101; padding-top: 20px;">
				Vector 2.2<br>
				Aprovisionamientos
			</td>
			<td style="color: #ffa101; padding-top: 20px;">I4</td>
			<td style=" padding-top: 20px;">
				Productos de kilómetro cero
			</td>
			<td style="text-align: right; padding-top: 20px;">
				<?php echo $bb2_p4; ?>%
			</td>
			<td style="text-align: left; padding-top: 20px;">
			</td>
			<td style="text-align: left; padding-top: 20px;" class="cercles">
				<svg height="20" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $bb2_p4_color; ?>" stroke-width="1" fill="<?php echo $bb2_p4_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td style="color: #ffa101; padding-top: 20px;">
			</td>
			<td style="padding-top: 20px; text-align:center;">
				<?php if ($template>0) { ?>
					<img width="15" src="img/<?php echo $temp_bb2_p4_fletxa; ?>" onMouseOver="javascript:show('tooltip_bb2_p4');" onMouseOut="javascript:hide('tooltip_bb2_p4');"/>
					<div class="caselles2"  id="tooltip_bb2_p4" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb2_p4 . "%"; ?>
					</div>
				<?php } ?>
			</td>
			<td style=" padding-top: 20px;" class="pautes"><img width="30" style="margin-top:-10px;" src="img/icones/reducir.svg" onMouseOver="javascript:show('tooltip_reducir');" onMouseOut="javascript:hide('tooltip_reducir');"/></td>
		</tr>
		<tr >
			<td style="color: #ffa101;">I5</td>
			<td style="">
				Cesta de la compra que minimiza el uso de envases
			</td>
			<td style="text-align: right;">
				<?php echo $bb2_p5; ?>%
			</td>
			<td style="text-align: left;">
				
			</td>
			<td style="text-align: left;" class="cercles">
				<svg height="20" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $bb2_p5_color; ?>" stroke-width="1" fill="<?php echo $bb2_p5_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td style=""></td>
			<td style="text-align:center;">
				<?php if ($template>0) { ?>
					<img width="15" src="img/<?php echo $temp_bb2_p5_fletxa; ?>" onMouseOver="javascript:show('tooltip_bb2_p5');" onMouseOut="javascript:hide('tooltip_bb2_p5');"/>
					<div class="caselles2"  id="tooltip_bb2_p5" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb2_p5 . "%"; ?>
					</div>
				<?php } ?>
			</td>
			<td style="" class="pautes"><img width="30" style="margin-top:-10px;" src="img/icones/reducir.svg" onMouseOver="javascript:show('tooltip_reducir');" onMouseOut="javascript:hide('tooltip_reducir');"/></td>
		</tr>
		<tr>
			<td style="color: #ffa101;">I6</td>
			<td style="">
				Capacidad de autoabastecimiento de agua
			</td>
			<td style="text-align: right;">
				<?php echo $bb2_p6; ?>%
			</td>
			<td style="text-align: left;">
				
			</td>
			<td style="text-align: left;" class="cercles">
				<svg height="20" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $bb2_p6_color; ?>" stroke-width="1" fill="<?php echo $bb2_p6_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td style="color: #ffa101;">
				<span style="cursor:pointer; padding-left: 5px;" onClick="$('#modal_bb2_p6')[0].click();"><img width="14" style="margin-top: 1px;" src="img/hotel_detail.svg"></span></td>
			<td style=" text-align:center;">
				<?php if ($template>0) { ?>
					<img width="15" src="img/<?php echo $temp_bb2_p6_fletxa; ?>" onMouseOver="javascript:show('tooltip_bb2_p6');" onMouseOut="javascript:hide('tooltip_bb2_p6');"/>
					<div class="caselles2"  id="tooltip_bb2_p6" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb2_p6 . "%"; ?>
					</div>
				<?php } ?>
			</td>
			<td style="" class="pautes">
				<img width="30" style="margin-top:-10px;" src="img/icones/reducir.svg" onMouseOver="javascript:show('tooltip_reducir');" onMouseOut="javascript:hide('tooltip_reducir');"/>
				<img width="30" style="margin-top:-10px;" src="img/icones/reutilizar.svg" onMouseOver="javascript:show('tooltip_reutilizar');" onMouseOut="javascript:hide('tooltip_reutilizar');"/>
			</td>
		</tr>
		<tr>
			<td style="color: #ffa101;">I7</td>
			<td style="">
			Capacidad de autoabastecimiento de energía
			</td>
			<td style="text-align: right;">
				<?php echo $bb2_p12; ?>%
			</td>
			<td style="text-align: left;">
				
			</td>
			<td style="text-align: left;" class="cercles">
				<svg height="20" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $bb2_p12_color; ?>" stroke-width="1" fill="<?php echo $bb2_p12_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td style="color: #ffa101;">
				<span style="cursor:pointer; padding-left: 5px;" onClick="$('#modal_bb2_p12')[0].click();"><img width="14" style="margin-top: 1px;" src="img/hotel_detail.svg"></span></td>
			<td style= "text-align:center;">
				<?php if ($template>0) { ?>
					<img width="15" src="img/<?php echo $temp_bb2_p12_fletxa; ?>" onMouseOver="javascript:show('tooltip_bb2_p12');" onMouseOut="javascript:hide('tooltip_bb2_p12');"/>
					<div class="caselles2"  id="tooltip_bb2_p12" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb2_p12 . "%"; ?>
					</div>
				<?php } ?>
			</td>
			<td style="" class="pautes">
				<img width="30" style="margin-top:-10px;" src="img/icones/reducir.svg" onMouseOver="javascript:show('tooltip_reducir');" onMouseOut="javascript:hide('tooltip_reducir');"/>
				
			</td>
		</tr>
		<tr>
			<td style="color: #ffa101;">I8</td>
			<td style="">
				Prioridad de compra de mobiliario y equipo universal y/o con posibilidades de desensamblaje
			</td>
			<td style="text-align: right;">
				<?php echo $bb2_p7; ?>
			</td>
			<td style="text-align: left;">
				
			</td>
			<td style="text-align: left;" class="cercles">
				<svg height="20" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $bb2_p7_color; ?>" stroke-width="1" fill="<?php echo $bb2_p7_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td style=""></td>
			<td style="text-align:center;">
				<?php if ($template>0) { ?>
					<img width="15" src="img/<?php echo $temp_bb2_p7_fletxa; ?>" onMouseOver="javascript:show('tooltip_bb2_p7');" onMouseOut="javascript:hide('tooltip_bb2_p7');"/>
					<div class="caselles2"  id="tooltip_bb2_p7" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb2_p7 . ""; ?>
					</div>
				<?php } ?>
			</td>
			<td style="" class="pautes">
				<img width="30" style="margin-top:-10px;" src="img/icones/restaurar.svg" onMouseOver="javascript:show('tooltip_restaurar');" onMouseOut="javascript:hide('tooltip_restaurar');"/>
				<img width="30" style="margin-top:-10px;" src="img/icones/remanufacturar.svg" onMouseOver="javascript:show('tooltip_remanufacturar');" onMouseOut="javascript:hide('tooltip_remanufacturar');"/>
			</td>
		</tr>
		<!--- V3 --->
		<tr style="border-top: 1px solid #444;">
			<td rowspan="4" style="padding-top: 20px; text-align: right; padding-right: 20px;">
				<img width="30" src="img/icones/v23_1.svg">
			</td>
			<td rowspan="4" style="color: #ffa101; padding-top: 20px;">
				Vector 2.3<br>
				Prestación de servicios
			</td>
			<td style="color: #ffa101; padding-top: 20px;">I9</td>
			<td style=" padding-top: 20px;">
				<i>Portfolio</i> con dispositivos automáticos a favor del consumo eficiente de agua y energía
			</td>
			<td style="text-align: right; padding-top: 20px;">
				<?php echo $bb2_p8; ?>%
			</td>
			<td style="text-align: left; padding-top: 20px;">
			</td>
			<td style="text-align: left; padding-top: 20px;" class="cercles">
				<svg height="20" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $bb2_p8_color; ?>" stroke-width="1" fill="<?php echo $bb2_p8_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td style="color: #ffa101; padding-top: 20px;">
			</td>
			<td style="text-align:center;padding-top: 20px;">
				<?php if ($template>0) { ?>
					<img width="15" src="img/<?php echo $temp_bb2_p8_fletxa; ?>" onMouseOver="javascript:show('tooltip_bb2_p8');" onMouseOut="javascript:hide('tooltip_bb2_p8');"/>
					<div class="caselles2"  id="tooltip_bb2_p8" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb2_p8 . "%"; ?>
					</div>
				<?php } ?>
			</td>
			<td style=" padding-top: 20px;" class="pautes"><img width="30" style="margin-top:-10px;" src="img/icones/reducir.svg" onMouseOver="javascript:show('tooltip_reducir');" onMouseOut="javascript:hide('tooltip_reducir');"/></td>
		</tr>
		<tr >
			<td style="color: #ffa101;">I10</td>
			<td style="">
				Grado de aprovechamiento de los excedentes alimentarios
			</td>
			<td style="text-align: right;">
				<?php echo $bb2_p9; ?>
			</td>
			<td style="text-align: left;">
				
			</td>
			<td style="text-align: left;" class="cercles">
				<svg height="20" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $bb2_p9_color; ?>" stroke-width="1" fill="<?php echo $bb2_p9_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td style=""></td>
			<td style="text-align:center;">
				<?php if ($template>0) { ?>
					<img width="15" src="img/<?php echo $temp_bb2_p9_fletxa; ?>" onMouseOver="javascript:show('tooltip_bb2_p9');" onMouseOut="javascript:hide('tooltip_bb2_p9');"/>
					<div class="caselles2"  id="tooltip_bb2_p9" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb2_p9 . ""; ?>
					</div>
				<?php } ?>
			</td>
			<td style="" class="pautes"><img width="30" style="margin-top:-10px;" src="img/icones/reciclar.svg" onMouseOver="javascript:show('tooltip_reciclar');" onMouseOut="javascript:hide('tooltip_reciclar');"/></td>
		</tr>
		<tr >
			<td style="color: #ffa101;">I11</td>
			<td style="">
				Recogida selectiva de residuos
			</td>
			<td style="text-align: right;">
				<?php echo $bb2_p10; ?>%
			</td>
			<td style="text-align: left;">
				
			</td>
			<td style="text-align: left;" class="cercles">
				<svg height="20" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $bb2_p10_color; ?>" stroke-width="1" fill="<?php echo $bb2_p10_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td style="color: #ffa101;">
				<span style="cursor:pointer; padding-left: 5px;" onClick="$('#modal_bb2_p10')[0].click();"><img width="14" style="margin-top: 1px;" src="img/hotel_detail.svg"></span></td>
			<td style="text-align:center;">
				<?php if ($template>0) { 
					if ($form_template["is_base"]==2019) {
						echo "n.d.";
					}else{
				?>
					<img width="15" src="img/<?php echo $temp_bb2_p10_fletxa; ?>" onMouseOver="javascript:show('tooltip_bb2_p10');" onMouseOut="javascript:hide('tooltip_bb2_p10');"/>
					<div class="caselles2"  id="tooltip_bb2_p10" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb2_p10 . "%"; ?>
					</div>
				<?php }} ?>
			</td>
			<td style="" class="pautes"><img width="30" style="margin-top:-10px;" src="img/icones/reciclar.svg" onMouseOver="javascript:show('tooltip_reciclar');" onMouseOut="javascript:hide('tooltip_reciclar');"/></td>
		</tr>
		<tr >
			<td style="color: #ffa101;">I12</td>
			<td style="">
				Volumen medio de ropa de cama y toallas
			</td>
			<td style="text-align: right;">
				<?php echo $bb2_p11; ?> kg/pern.
			</td>
			<td style="text-align: left;">
				
			</td>
			<td style="text-align: left;" class="cercles">
				<svg height="20" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $bb2_p11_color; ?>" stroke-width="1" fill="<?php echo $bb2_p11_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td style="color: #ffa101;">
				<span style="cursor:pointer; padding-left: 5px;" onClick="$('#modal_bb2_p11')[0].click();"><img width="14" style="margin-top: 1px;" src="img/hotel_detail.svg"></span></td>
			<td style="text-align:center;">
				<?php if ($template>0) { ?>
					<img width="15" src="img/<?php echo $temp_bb2_p11_fletxa; ?>" onMouseOver="javascript:show('tooltip_bb2_p11');" onMouseOut="javascript:hide('tooltip_bb2_p11');"/>
					<div class="caselles2"  id="tooltip_bb2_p11" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb2_p11 . " kg/pern."; ?>
					</div>
				<?php } ?>
			</td>
			<td style="" class="pautes"><img width="30" style="margin-top:-10px;" src="img/icones/reutilizar.svg" onMouseOver="javascript:show('tooltip_reutilizar');" onMouseOut="javascript:hide('tooltip_reutilizar');"/></td>
		</tr>
	</tbody>
</table>


<a href="#openModal_bb2_p1" id="modal_bb2_p1" style="display:none;">sense</a> 
<div id="openModal_bb2_p1" class="modalDialog">
	<div style="width:480px">
		<a href="#close" title="Close" class="close">X</a>
		<center>
			<p style="padding:5px; margin-bottom:10px; text-align: left;">
				 <span style="color:#ffa101;">I1</span> · 	Implantación de medidas a favor de la durabilidad de edificios e instalaciones
			</p>
		</center>
		<table id="taula_bb2_p1">
			<thead>
				<td style="color: #ffa101; width: 210px !important"></td>
				<td style="color: #ffa101; width: 80px !important; text-align: center;">Valor</td>
				<td style="color: #ffa101; width: 33.3%; text-align: center;">Respecto compañía</td>
			</thead>
			<tbody>
			<?php for($i=0; $i<count($array_est_preguntes); $i++){ ?>
			<tr>
				<td style="text-align: left;"><span style="color:#ffa101; margin-left: 5px;">•</span>&nbsp;<?php echo $array_est_preguntes[$i]["establiment"]; ?></td>
				<td style="text-align: center;"><span style="display: none;"><?php echo ${"bb2_p1_aux2_".$array_est_preguntes[$i]["id_est"]}; ?></span><?php echo ${"bb2_p1_" . $array_est_preguntes[$i]["id_est"]} ?></td>
				<td style="font-size: 20px; text-align: center; " ><?php echo (${"bb2_p1_aux2_".$array_est_preguntes[$i]["id_est"]} < $bb2_p1_aux2 ? "-" : (${"bb2_p1_aux2_".$array_est_preguntes[$i]["id_est"]} > $bb2_p1_aux2 ? "<span style='color:#ffa101; font-size:20px;'>+</span>" : "=")); ?></td>
			</tr>
			<?php } ?>
			</tbody>
		</table>
	</div>
</div>
<a href="#openModal_bb2_p3" id="modal_bb2_p3" style="display:none;">sense</a> 
<div id="openModal_bb2_p3" class="modalDialog">
	<div style="width:480px">
		<a href="#close" title="Close" class="close">X</a>
		<center>
			<p style="padding:5px; margin-bottom:10px; text-align: left;">
				 <span style="color:#ffa101;">I3</span> · Certificación energética media de los edificios
			</p>
		</center>
		<table id="taula_bb2_p3">
			<thead>
				<td style="color: #ffa101; width: 210px !important"></td>
				<td style="color: #ffa101; width: 80px !important; text-align: center;">Valor</td>
				<td style="color: #ffa101; width: 33.3%; text-align: center;">Respecto compañía</td>
			</thead>
			<tbody>
			<?php for($i=0; $i<count($array_est_preguntes); $i++){ ?>
			<tr>
				<td style="text-align: left;"><span style="color:#ffa101; margin-left: 5px;">•</span>&nbsp;<?php echo $array_est_preguntes[$i]["establiment"]; ?></td>
				<td style="text-align: center;"><span style="display: none;"><?php echo intval(${"bb2_p3_aux3_" . $array_est_preguntes[$i]["id_est"]}); ?></span><?php echo ${"bb2_p3_" . $array_est_preguntes[$i]["id_est"]} ?></td>
				<td style="font-size: 20px; text-align: center; " ><?php echo (${"bb2_p3_aux2_".$array_est_preguntes[$i]["id_est"]} < $bb2_p3_aux2 ? "-" : (${"bb2_p3_aux2_".$array_est_preguntes[$i]["id_est"]} > $bb2_p3_aux2 ? "<span style='color:#ffa101; font-size:20px;'>+</span>" : "=")); ?></td>
			</tr>
			<?php } ?>
			</tbody>
		</table>
	</div>
</div>
<a href="#openModal_bb2_p6" id="modal_bb2_p6" style="display:none;">sense</a> 
<div id="openModal_bb2_p6" class="modalDialog">
	<div style="width:480px">
		<a href="#close" title="Close" class="close">X</a>
		<center>
			<p style="padding:5px; margin-bottom:10px; text-align: left; padding-right:20px;">
				 <span style="color:#ffa101;">I6</span> · Capacidad de autoabastecimiento de agua (captación y depuración)
			</p>
		</center>
		<table id="taula_bb2_p6">
			<thead>
				<td style="color: #ffa101; width: 210px !important"></td>
				<td style="color: #ffa101; width: 80px !important; text-align: center;">Valor</td>
				<td style="color: #ffa101; width: 33.3%; text-align: center;">Respecto compañía</td>
			</thead>
			<tbody>
			<?php for($i=0; $i<count($array_est_preguntes); $i++){ ?>
			<tr>
				<td style="text-align: left;"><span style="color:#ffa101; margin-left: 5px;">•</span>&nbsp;<?php echo $array_est_preguntes[$i]["establiment"]; ?></td>
				<td style="text-align: center;"><?php echo ${"bb2_p6_" . $array_est_preguntes[$i]["id_est"]} ?>%</td>
				<td style="font-size: 20px; text-align: center; " ><?php echo (floatval(str_replace(",",".",str_replace(".","",${"bb2_p6_".$array_est_preguntes[$i]["id_est"]}))) < floatval(str_replace(",",".",str_replace(".","",$bb2_p6))) ? "-" : (floatval(str_replace(",",".",str_replace(".","",${"bb2_p6_".$array_est_preguntes[$i]["id_est"]}))) > floatval(str_replace(",",".",str_replace(".","",$bb2_p6))) ? "<span style='color:#ffa101; font-size:20px;'>+</span>" : "=")); ?></td>
			</tr>
			<?php } ?>
			</tbody>
		</table>
	</div>
</div> 
<a href="#openModal_bb2_p10" id="modal_bb2_p10" style="display:none;">sense</a> 
<div id="openModal_bb2_p10" class="modalDialog">
	<div style="width:480px">
		<a href="#close" title="Close" class="close">X</a>
		<center>
			<p style="padding:5px; margin-bottom:10px; text-align: left;">
				 <span style="color:#ffa101;">I11</span> · Recogida selectiva de residuos
			</p>
		</center>
		<table id="taula_bb2_p10">
			<thead>
				<td style="color: #ffa101; width: 210px !important"></td>
				<td style="color: #ffa101; width: 95px !important; text-align: center;">Valor</td>
				<td style="color: #ffa101; width: 33.3%; text-align: center;">Respecto compañía</td>
			</thead>
			<tbody>
			<?php for($i=0; $i<count($array_est_preguntes); $i++){ ?>
			<tr>
				<td style="text-align: left;"><span style="color:#ffa101; margin-left: 5px;">•</span>&nbsp;<?php echo $array_est_preguntes[$i]["establiment"]; ?></td>
				<td style="text-align: center;"><?php echo number_format(${"bb2_p10_" . $array_est_preguntes[$i]["id_est"]}*100 ,1,",",".")?>%</td>
				<td style="font-size: 20px; text-align: center; " ><?php echo (floatval(${"bb2_p10_".$array_est_preguntes[$i]["id_est"]}*100) < floatval(str_replace(",",".",str_replace(".","",$bb2_p10))) ? "-" : (floatval(str_replace(",",".",str_replace(".","",${"bb2_p10_".$array_est_preguntes[$i]["id_est"]}))) > floatval(str_replace(",",".",str_replace(".","",$bb2_p10))) ? "<span style='color:#ffa101; font-size:20px;'>+</span>" : "=")); ?></td>
			</tr>
			<?php } ?>
			</tbody>
		</table>
	</div>
</div> 
<a href="#openModal_bb2_p11" id="modal_bb2_p11" style="display:none;">sense</a> 
<div id="openModal_bb2_p11" class="modalDialog">
	<div style="width:480px">
		<a href="#close" title="Close" class="close">X</a>
		<center>
			<p style="padding:5px; margin-bottom:10px; text-align: left;">
				 <span style="color:#ffa101;">I12</span> · Volumen medio de ropa de cama y toallas
			</p>
		</center>
		<table id="taula_bb2_p11">
			<thead>
				<td style="color: #ffa101; width: 210px !important"></td>
				<td style="color: #ffa101; width: 95px !important; text-align: center;">Valor</td>
				<td style="color: #ffa101; width: 33.3%; text-align: center;">Respecto compañía</td>
			</thead>
			</thead>
			<tbody>
			<?php for($i=0; $i<count($array_est_preguntes); $i++){ ?>
			<tr>
				<td style="text-align: left;"><span style="color:#ffa101; margin-left: 5px;">•</span>&nbsp;<?php echo $array_est_preguntes[$i]["establiment"]; ?></td>
				<td style="text-align: center;"><?php echo ${"bb2_p11_" . $array_est_preguntes[$i]["id_est"]} ?> kg/pern.</td>
				<td style="font-size: 20px; text-align: center; " ><?php echo (floatval(str_replace(",",".",str_replace(".","",${"bb2_p11_".$array_est_preguntes[$i]["id_est"]}))) < floatval(str_replace(",",".",str_replace(".","",$bb2_p11))) ? "<span style='color:#ffa101; font-size:20px;'>-</span>" : (floatval(str_replace(",",".",str_replace(".","",${"bb2_p11_".$array_est_preguntes[$i]["id_est"]}))) > floatval(str_replace(",",".",str_replace(".","",$bb2_p11))) ? "<span style='color:#444; font-size:20px;'>+</span>" : "=")); ?></td>
			</tr>
			<?php } ?>
			</tbody>
		</table>
	</div>
</div> 
<a href="#openModal_bb2_p12" id="modal_bb2_p12" style="display:none;">sense</a> 
<div id="openModal_bb2_p12" class="modalDialog">
	<div style="width:480px">
		<a href="#close" title="Close" class="close">X</a>
		<center>
			<p style="padding:5px; margin-bottom:10px; text-align: left;">
				 <span style="color:#ffa101;">I7</span> · Capacidad de autoabastecimiento de energía
			</p>
		</center>
		<table id="taula_bb2_p12">
			<thead>
				<td style="color: #ffa101; width: 210px !important"></td>
				<td style="color: #ffa101; width: 80px !important; text-align: center;">Valor</td>
				<td style="color: #ffa101; width: 33.3%; text-align: center;">Respecto compañía</td>
			</thead>
			<tbody>
			<?php for($i=0; $i<count($array_est_preguntes); $i++){ ?>
			<tr>
				<td style="text-align: left;"><span style="color:#ffa101; margin-left: 5px;">•</span>&nbsp;<?php echo $array_est_preguntes[$i]["establiment"]; ?></td>
				<td style="text-align: center;"><?php echo ${"bb2_p12_" . $array_est_preguntes[$i]["id_est"]} ?>%</td>
				<td style="font-size: 20px; text-align: center; " ><?php echo (floatval(str_replace(",",".",str_replace(".","",${"bb2_p12_".$array_est_preguntes[$i]["id_est"]}))) < floatval(str_replace(",",".",str_replace(".","",$bb2_p12))) ? "-" : (floatval(str_replace(",",".",str_replace(".","",${"bb2_p12_".$array_est_preguntes[$i]["id_est"]}))) > floatval(str_replace(",",".",str_replace(".","",$bb2_p12))) ? "<span style='color:#ffa101; font-size:20px;'>+</span>" : "=")); ?></td>
			</tr>
			<?php } ?>
			</tbody>
		</table>
	</div>
</div>

<!-- tooltips -->
 <div class="caselles"  id="tooltip_reducir" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 	REDUCIR: disminuir la intensidad de uso de los materiales y recursos preservando los estándares de calidad de los servicios prestados. 
</div>
 <div class="caselles"  id="tooltip_reciclar" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 	RECICLAR: recuperar los materiales y recursos para reintroducirlos con un mismo o diferente propósito en los procesos de producción de la compañía o del resto del sistema regional.
</div>
 <div class="caselles"  id="tooltip_reutilizar" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 	REUTILIZAR: asegurar que los materiales y recursos, ya sea en su totalidad o por componentes, se puedan reintroducir con el mismo propósito y forma original en los procesos de producción de la compañía o del resto del sistema regional después de un mínimo mantenimiento o limpieza. 
</div>
 <div class="caselles"  id="tooltip_restaurar" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 	RESTAURAR: devolver un material o recurso a su estado funcional óptimo para poder reintroducirlo en los procesos de producción de la compañía o del resto del sistema regional después de reemplazar o reparar sus componentes o apariencia.
</div>
 <div class="caselles"  id="tooltip_remanufacturar" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 	REMANUFACTURAR: desmontar y recuperar los componentes de un material o recurso para crear uno nuevo que va a ser nuevamente introducido en los procesos de producción de la compañía o del resto del sistema regional. 
</div>
 <div class="caselles" id="tooltip_progres2" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 	Selecciona un ejercicio de autodiagnóstico anterior para medir tu progreso
</div>