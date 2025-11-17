
<p style="margin-bottom: 1em;">Mesura el progrés circular des de la capacitat que atresoren les companyies per implicar els principals grups d’interès i assegurar, així, l’impacte de l’estratègia circular.
</p>
<p><span style="color:#ffa101;">OBJECTIU</span>: assegurar l'<span style="color:#ffa101;">IMPACTE</span> de l'estratègia circular de <b><?php echo $nom_companyia ?></b>.
<br/>
. Es recomana la incorporació a la presa habitual de decisions de <span style="color:#ffa101;">PAUTES DE COMPROMÍS CIRCULAR</span>.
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
		<th style="background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 15px; background-position: 100% 15%; cursor: help; " onMouseOver="javascript:show('tooltip_progres3');" onMouseOut="javascript:hide('tooltip_progres3');"><span class="width-100">PROGRÉS   </span></th>
		<th>PAUTES</th>
	</thead>
	<tbody>
		<tr>
			<td rowspan="4" width="75" style="padding-top: 20px; text-align: right; padding-right: 20px;">
				<img width="30" src="img/icones/v31_1.svg">
			</td>
			<td rowspan="4" width="150" style="color: #ffa101; padding-top: 20px;">
				Vector 3.1<br>
				Treballadors
			</td>
			<td width="28" style="color: #ffa101; padding-top: 20px;">I1</td>
			<td width="480" style="padding-top: 20px;">
				Activitats de comunicació d'objectius i prioritats circulars
			</td>
			<td width="130" style="text-align: right; padding-top: 20px;">
				<?php echo $bb3_p1; ?>/any
			</td>
			<td width="15" style="text-align: left; padding-top: 20px;">&nbsp;
			</td>
			<td width="30" style="text-align: left; padding-top: 20px;">
				<svg height="14" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $bb3_p1_color; ?>" stroke-width="1" fill="<?php echo $bb3_p1_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td width="70" style="padding-top: 20px;"></td>
			<td width="120" style="padding-top: 20px;text-align:center">
				<?php if ($template>0) { ?>
					<img width="15" src="img/<?php echo $temp_bb3_p1_fletxa; ?>" onMouseOver="javascript:show('tooltip_bb3_p1');" onMouseOut="javascript:hide('tooltip_bb3_p1');"/>
					<div class="caselles2"  id="tooltip_bb3_p1" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb3_p1 . "/any"; ?>
					</div>
				<?php } ?>
			</td>
			<td width="100" style="padding-top: 20px;" class="pautes"><img width="30" style="margin-top:-10px;" src="img/icones/sensibilizar.svg" onMouseOver="javascript:show('tooltip_sensibilizar1');" onMouseOut="javascript:hide('tooltip_sensibilizar1');"/></td>
		</tr>
		<tr>
			<td style="color: #ffa101;">I2</td>
			<td>
				Plantilla que ha rebut formació en circularitat
			</td>
			<td style="text-align: right;">
				<?php echo $bb3_p2; ?>%
			</td>
			<td style="text-align: left;">
			</td>
			<td style="text-align: left;">
				<svg height="14" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $bb3_p2_color; ?>" stroke-width="1" fill="<?php echo $bb3_p2_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td style="color: #ffa101;">
				<span style="cursor:pointer; padding-left: 5px;" onClick="<?php if ($cont_bb3_p2 == count($array_est_preguntes))  echo "$('#modal_bb3_p2')[0].click();"; else echo "$('#modal_bb3_p2_sense')[0].click();"; ?>">[<img width="8" style="margin-top: 4px;" src="img/play.svg"/>]</span>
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
				Foment de la participació real i efectiva de la plantilla
			</td>
			<td style="text-align: right;">
				<?php echo $bb3_p3; ?>
			</td>
			<td style="text-align: left;">
			</td>
			<td style="text-align: left;">
				<svg height="14" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $bb3_p3_color; ?>" stroke-width="1" fill="<?php echo $bb3_p3_color; ?>" style=" margin-top:10px;"/></svg>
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
				Reunions o sessions de <i>team building</i> per valorar resultats circulars
			</td>
			<td style="text-align: right;">
				<?php echo $bb3_p4; ?>/any
			</td>
			<td style="text-align: left;">
			</td>
			<td style="text-align: left;">
				<svg height="14" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $bb3_p4_color; ?>" stroke-width="1" fill="<?php echo $bb3_p4_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td style="color: #ffa101;">
			</td>
			<td style="text-align:center;">
				<?php if ($template>0) { ?>
					<img width="15" src="img/<?php echo $temp_bb3_p4_fletxa; ?>" onMouseOver="javascript:show('tooltip_bb3_p4');" onMouseOut="javascript:hide('tooltip_bb3_p4');"/>
					<div class="caselles2"  id="tooltip_bb3_p4" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb3_p4 . "/any"; ?>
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
				Proveïdors
			</td>
			<td style="color: #ffa101; padding-top: 20px;">I5</td>
			<td style="padding-top: 20px;">
				Proveïdors que operen sota un codi de conducta circular
			</td>
			<td style="text-align: right; padding-top: 20px;">
				<?php echo $bb3_p5; ?>%
			</td>
			<td style="text-align: left; padding-top: 20px;">
				
			</td>
			<td style="text-align: left; padding-top: 20px;">
				<svg height="14" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $bb3_p5_color; ?>" stroke-width="1" fill="<?php echo $bb3_p5_color; ?>" style=" margin-top:10px;"/></svg>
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
				Freqüència de sessions conjuntes per explorar millores circulars
			</td>
			<td style="text-align: right;">
				<?php echo $bb3_p6; ?>
			</td>
			<td style="text-align: left;">
			</td>
			<td style="text-align: left;">
				<svg height="14" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $bb3_p6_color; ?>" stroke-width="1" fill="<?php echo $bb3_p6_color; ?>" style=" margin-top:10px;"/></svg>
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
				Propostes plantejades a proveïdors al voltant de la implementació de bones pràctiques circulars
			</td>
			<td style="text-align: right;">
				<?php echo $bb3_p7; ?>/any
			</td>
			<td style="text-align: left;">
			</td>
			<td style="text-align: left;">
				<svg height="14" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $bb3_p7_color; ?>" stroke-width="1" fill="<?php echo $bb3_p7_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td style="color: #ffa101;">
			</td>
			<td style="text-align:center;">
				<?php if ($template>0) { ?>
					<img width="15" src="img/<?php echo $temp_bb3_p7_fletxa; ?>" onMouseOver="javascript:show('tooltip_bb3_p7');" onMouseOut="javascript:hide('tooltip_bb3_p7');"/>
					<div class="caselles2"  id="tooltip_bb3_p7" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 100px; font-weight:normal;">
						<?php echo $temp_bb3_p7 . "/any"; ?>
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
				Clients
			</td>
			<td style="color: #ffa101; padding-top: 20px;">I8</td>
			<td style="padding-top: 20px;">
				Suports de comunicació al voltant d'objectius i prioritats circulars

			</td>
			<td style="text-align: right; padding-top: 20px;">
				<?php echo $bb3_p8; ?>
			</td>
			<td style="text-align: left; padding-top: 20px;">
				
			</td>
			<td style="text-align: left; padding-top: 20px;">
				<svg height="14" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $bb3_p8_color; ?>" stroke-width="1" fill="<?php echo $bb3_p8_color; ?>" style=" margin-top:10px;"/></svg>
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
				Guies i recomanacions d'ús i consum circular
			</td>
			<td style="text-align: right;">
				<?php echo $bb3_p9; ?>
			</td>
			<td style="text-align: left;">
			</td>
			<td style="text-align: left;">
				<svg height="14" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $bb3_p9_color; ?>" stroke-width="1" fill="<?php echo $bb3_p9_color; ?>" style=" margin-top:10px;"/></svg>
			</td>
			<td style="color: #ffa101;">
				<span style="cursor:pointer; padding-left: 5px;" onClick="<?php if ($cont_bb3_p9 == count($array_est_preguntes))  echo "$('#modal_bb3_p9')[0].click();"; else echo "$('#modal_bb3_p9_sense')[0].click();"; ?>">[<img width="8" style="margin-top: 4px;" src="img/play.svg"/>]</span>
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
				Foment de la participació real i efectiva dels clients

			</td>
			<td style="text-align: right;">
				<?php echo $bb3_p10; ?>
			</td>
			<td style="text-align: left;">
			</td>
			<td style="text-align: left;">
				<svg height="14" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $bb3_p10_color; ?>" stroke-width="1" fill="<?php echo $bb3_p10_color; ?>" style=" margin-top:10px;"/></svg>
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
				Suggeriments i propostes de millora recollides en matèria de circularitat
			</td>
			<td style="text-align: right;">
				<?php echo $bb3_p11; ?>/10.000 pern.
			</td>
			<td style="text-align: left;">
			</td>
			<td style="text-align: left;">
				<svg height="14" width="20" style="vertical-align: middle;"><circle cx="11" cy="7" r="6" stroke="<?php echo $bb3_p11_color; ?>" stroke-width="1" fill="<?php echo $bb3_p11_color; ?>" style=" margin-top:10px;"/></svg>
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
			<p style="color:#444; padding:5px; margin-bottom:10px; text-align: left;">
				 <span style="color:#ffa101;">I2</span> · Plantilla que ha rebut formació en circularitat
				 <br/><br/>No s'ha completat la desagregació per establiment per a aquest indicador.
			</p>
		
	</div>
</div> 
<a href="#openModal_bb3_p2" id="modal_bb3_p2" style="display:none;">sense</a> 
<div id="openModal_bb3_p2" class="modalDialog">
	<div style="width:480px">
		<a href="#close" title="Close" class="close">X</a>
		<center>
			<p style="color:#444; padding:5px; margin-bottom:10px; text-align: left;">
				 <span style="color:#ffa101;">I2</span> · Plantilla que ha rebut formació en circularitat
			</p>
		</center>
		<table id="taula_bb3_p2">
			<thead>
				<td style="color: #ffa101; width: 210px !important"></td>
				<td style="color: #ffa101; width: 80px !important; text-align: center;">Valor</td>
				<td style="color: #ffa101; width: 33.3%; text-align: center;">Respecte companyia</td>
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
			<p style="color:#444; padding:5px; margin-bottom:10px; text-align: left;">
				 <span style="color:#ffa101;">I9</span> · Guies i recomanacions d'ús i consum circular
			<br/><br/>No s'ha completat la desagregació per establiment per a aquest indicador.
			</p>
		
	</div>
</div> 

<a href="#openModal_bb3_p9" id="modal_bb3_p9" style="display:none;">sense</a> 
<div id="openModal_bb3_p9" class="modalDialog">
	<div style="width:480px">
		<a href="#close" title="Close" class="close">X</a>
		<center>
			<p style="color:#444; padding:5px; margin-bottom:10px; text-align: left;">
				 <span style="color:#ffa101;">I9</span> · Guies i recomanacions d'ús i consum circular
			</p>
		</center>
		<table id="taula_bb3_p9">
			<thead>
				<td style="color: #ffa101; width: 210px !important"></td>
				<td style="color: #ffa101; width: 80px !important; text-align: center;">Valor</td>
				<td style="color: #ffa101; width: 33.3%; text-align: center;">Respecte companyia</td>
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
 	Estimular la conscienciació dels treballadors des de la difusió d'informació sobre els objectius i bones pràctiques circulars de la companyia.
</div>
 <div class="caselles"  id="tooltip_sensibilizar2" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 	Estimular la conscienciació dels proveïdors des de la difusió d'informació sobre els objectius i bones pràctiques circulars de la companyia.
</div>
 <div class="caselles"  id="tooltip_sensibilizar3" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 	Estimular la conscienciació dels clients des de la difusió d'informació sobre els objectius i bones pràctiques circulars de la companyia.
</div>
 <div class="caselles"  id="tooltip_empoderar1" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 	Procurar als treballadors la capacitat i els mitjans perquè puguin actuar d'acord amb les bones pràctiques circulars de la companyia.
</div>
 <div class="caselles"  id="tooltip_empoderar2" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 	Procurar als proveïdors la capacitat i els mitjans perquè puguin actuar d'acord amb les bones pràctiques circulars de la companyia.
</div>
 <div class="caselles"  id="tooltip_empoderar3" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 	Procurar als clients la capacitat i els mitjans perquè puguin actuar d'acord amb les bones pràctiques circulars de la companyia. 
</div>
 <div class="caselles"  id="tooltip_movilizar1" style="font-size: 13px; font-style: normal; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 	Promoure l'acció real i efectiva dels treballadors en la implementació de les bones pràctiques de la companyia des de la motivació i l'aplicació d'incentius.
</div>
 <div class="caselles"  id="tooltip_movilizar2" style="font-size: 13px; font-style: normal; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 	Promoure l'acció real i efectiva dels proveïdors en la implementació de les bones pràctiques de la companyia des de la motivació i l'aplicació d'incentius.
</div>
 <div class="caselles"  id="tooltip_movilizar3" style="font-size: 13px; font-style: normal; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 	Promoure l'acció real i efectiva dels clients en la implementació de les bones pràctiques de la companyia des de la motivació i l'aplicació d'incentius.
</div>
 <div class="caselles"  id="tooltip_reconocer1" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 	Fer partícips als treballadors de l'avanç en la implementació de les bones pràctiques circulars de la companyia a través d'una dinàmica de retroalimentació contínua. 
</div>
 <div class="caselles"  id="tooltip_reconocer2" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 	Fer partícips als proveïdors de l'avanç en la implementació de les bones pràctiques circulars de la companyia a través d'una dinàmica de retroalimentació contínua. 
</div>
 <div class="caselles"  id="tooltip_reconocer3" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 	Fer partícips als clients de l'avanç en la implementació de les bones pràctiques circulars de la companyia a través d'una dinàmica de retroalimentació contínua.  
</div>
<div class="caselles" id="tooltip_progres3" style="font-size: 13px; font-style: normal; color:#444; position: absolute;z-index:30;visibility: hidden; width: 300px;">
 	Selecciona un exercici d'autodiagnòstic anterior per mesurar el teu progrés.
</div>