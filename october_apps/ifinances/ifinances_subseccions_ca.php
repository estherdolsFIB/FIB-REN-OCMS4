<!--
	Subsecció 1 >> Mis beneficios
	Subsecció 2 >> Mi estructura
	Subsecció 3 >> Mi capacidad de respusta a largo plazo
	Subsecció 4 >> Mi capacidad de respuesta a corto plazo
-->
<?php 
	include('dades_resultats.php');
	include('dades_subseccions.php');
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
	<title>i|finances-RESULTATS</title>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<link rel="stylesheet" href="css/kube.css<?php echo '?'.mt_rand(); ?>" />
	<link rel="stylesheet" href="css/style.css<?php echo '?'.mt_rand(); ?>" />
	<link rel="stylesheet" href="css/print.css" media="print" />
	<link rel="stylesheet" href="css/custom.css<?php echo '?'.mt_rand(); ?>" />
	<link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" />
	<link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=News+Cycle&display=swap" rel="stylesheet">

	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
	<script src="//code.jquery.com/ui/1.11.0/jquery-ui.js"></script>
	<script src="js/basics.js<?php echo '?'.mt_rand(); ?>"></script>


	<!--<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.5.0-beta4/html2canvas.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.5.0-beta4/html2canvas.svg.js"></script>-->
	<script src="js/html2canvas.js"></script>
	<script src="js/html2canvas.svg.js"></script>
	<!--<script src="//sibeeshpassion.com/content/scripts/drilldown.js"></script>-->
</head>

<body>
<?php switch($_GET["subseccio"]){
	case 1:
?>
	<h1 style="font-weight:500;">Els meus beneficis</h1>
	<div class="c-tabs-docs__body-quote u-mrt-xl u-color-grey ">Com es relacionen el meu endeutament i la meva rendibilitat</div><br/>
	<p>Una evolució favorable del nivell d’activitat de l’empresa, expressada principalment a través de la facturació, permet afrontar noves decisions que suposin incrementar el nivell d’endeutament actual. Això és així, sobretot, si la capitalització d’aquest nivell d’activitat (o rendibilitat econòmica) supera el cost financer que s’ha assumit per sostenir-la. En aquest cas, no tan sols es conté el risc financer, sinó que es produeix un efecte palanquejament positiu que afegeix un plus al retorn final de la inversió (o rendibilitat financera).</p>
<?php
break;
	case 2:
?>
	<h1 style="font-weight:500;">La meva estructura</h1>
	<div class="c-tabs-docs__body-quote u-mrt-xl u-color-grey ">Com capitalitzo el meu negoci i adquireixo noves obligacions financeres</div><br/>
	<p>Les decisions d’endeutament i d’inversió alteren el risc financer de l’empresa en funció de la seva estructura patrimonial. Des d’aquesta perspectiva, cal tenir en compte la importància de mantenir, en tot moment, un grau de capitalització adequat per fer front als objectius corporatius, analitzar fins a quin punt la necessitat d’accedir a fonts externes de finançament és recurrent i, en qualsevol cas, efectuar una distribució equilibrada de les obligacions financeres al llarg del temps.</p>
<?php
break;
	case 3:
?>
	<h1 style="font-weight:500;">La meva capacitat de resposta a curt termini</h1>
	<div class="c-tabs-docs__body-quote u-mrt-xl u-color-grey ">Com afecta l’estat de caixa i la gestió d’inventaris a la meva liquiditat</div><br/>
	<p>Mantenir en una bona forma la tresoreria de l’empresa és essencial per assegurar que es poden afrontar les obligacions financeres a curt termini sense generar costos addicionals. Una qüestió que manté una estreta relació, especialment en alguns àmbits d’activitat, amb la gestió dels estocs i la capacitat de convertir en líquids els actius disponibles. Es tracta, en definitiva, de preservar la liquiditat i de mantenir qualsevol possible situació d’impagament lluny del negoci.</p>
<?php
break;
	case 4:
?>
<h1 style="font-weight:500;">La meva capacitat de resposta a llarg termini</h1>
	<div class="c-tabs-docs__body-quote u-mrt-xl u-color-grey ">Com l’equilibri entre drets i obligacions impacta sobre la meva solvència</div><br/>
	<p>El principi de permanència, que assumeix l’empresa a l’inici de l’activitat, teixeix una trajectòria particular basada en decisions d’inversió i finançament que culminen en una carta variada de drets i obligacions. Disposar de fons propis que recolzin la satisfacció dels compromisos adquirits amb tercers i generar anualment resultats suficients per mantenir l’estructura és fonamental per executar noves accions i, sobretot, per convertir en marginal la probabilitat de fallida.</p>
<?php
}
?>
<hr>
	<!-- llegenda -->
	<table style=" padding:10px; padding-left: 35px; margin: 10px 0 30px 0;">
		<tbody>
			<tr>
			<td style="width: 22px;">
				<div class="bolla_taronja_llegenda" style="width: 20px; height: 20px; margin-right: 0px;"></div>
			</td>
			<td><?php echo $desc_esc0; ?></td>
			<td style="width: 22px; visibility: <?php echo $llegenda_esc1; ?>">
				<div class="bolla_negre_llegenda" style="width: 20px; height: 20px;"></div>
			</td>
			<td style=" visibility: <?php echo $llegenda_esc1; ?>"><?php echo $desc_esc1; ?></td>
			<td style="width: 22px; visibility: <?php echo $llegenda_esc2; ?>">
				<div class="bolla_grisa_llegenda" style="width: 20px; height: 20px;"></div>
			</td>
			<td style=" visibility: <?php echo $llegenda_esc2; ?>"><?php echo $desc_esc2; ?></td>
			<td style="width: 22px; visibility: <?php echo $llegenda_esc3; ?>">
				<div class="bolla_taronja2_llegenda" style="width: 20px; height: 20px;"></div>
			</td>
			<td style=" visibility: <?php echo $llegenda_esc3; ?>"><?php echo $desc_esc3; ?></td>
		</tr>
		</tbody>
	</table>
	
	<table class="taula_detall" id="taula_subseccio1" style="display:<?php echo $subseccio1; ?>; background_color:#fff;">
		<tr>
			<td class="text-dreta" style="width: 150px; vertical-align: top;" onMouseOver="javascript:show('def_palan_operatiu');" onMouseOut="javascript:hide('def_palan_operatiu');">Palanquejament operatiu</td>
			<td style="width: 15px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 0% 1%; cursor: help; " onMouseOver="javascript:show('def_palan_operatiu');" onMouseOut="javascript:hide('def_palan_operatiu');"></td>
			<td style="width: 400px; height: 190px; background: url('img/fons_taula_detall.png') top no-repeat;">
				<div style="position: relative; margin-top: 10px;" id="rati1">
					<div id="div_esc0_rati1" class="bolla_taronja capa_flotant1" style="z-index:1; cursor:pointer;"><div class="tooltip_positiu" onMouseOver="<?php if (count($array_palan_operatiu)>0) { ?>javascript:show('tooltip_palan_operatiu');<?php } ?>" onMouseOut="<?php if (count($array_palan_operatiu)>0) { ?>javascript:hide('tooltip_palan_operatiu');<?php } ?>" ><?php if ($palan_operatiu_esc0_excepcio) echo '-'; else echo $palan_operatiu_esc0; ?></div></div>
					<?php 
					if(!empty($palan_operatiu_esc1)){ 
					?>
						<div id="div_esc1_rati1" class="bolla_negre capa_flotant2" style="z-index:1; cursor:<?php echo (!$palan_operatiu_esc1_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_palan_operatiu_esc1; ?>px;" onMouseOver="<?php if (!$palan_operatiu_esc1_excepcio) { ?> javascript:show('tooltip_palan_operatiu_esc1'); <?php } ?>" onMouseOut="<?php if (!$palan_operatiu_esc1_excepcio) {  ?> javascript:hide('tooltip_palan_operatiu_esc1'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($palan_operatiu_esc1_excepcio) echo '-'; else echo $palan_operatiu_esc1; ?></div></div>
					<?php } ?>
					<?php if(!empty($palan_operatiu_esc2)){ ?>
						<div id="div_esc2_rati1" class="bolla_grisa capa_flotant3 bolles_dreta" style="z-index:1; cursor:<?php echo (!$palan_operatiu_esc2_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_palan_operatiu_esc2; ?>px;" onMouseOver="<?php if (!$palan_operatiu_esc2_excepcio) { ?> javascript:show('tooltip_palan_operatiu_esc2'); <?php } ?>" onMouseOut="<?php if (!$palan_operatiu_esc2_excepcio) {  ?> javascript:hide('tooltip_palan_operatiu_esc2'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($palan_operatiu_esc2_excepcio) echo '-'; else echo $palan_operatiu_esc2; ?></div></div>
					<?php } ?>
					<?php if(!empty($palan_operatiu_esc3)){ ?>
						<div id="div_esc3_rati1" class="bolla_taronja2 capa_flotant4 bolles_dreta" style="z-index:1; cursor:<?php echo (!$palan_operatiu_esc3_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_palan_operatiu_esc3; ?>px;"  onMouseOver="<?php if (!$palan_operatiu_esc3_excepcio) { ?> javascript:show('tooltip_palan_operatiu_esc3'); <?php } ?>" onMouseOut="<?php if (!$palan_operatiu_esc3_excepcio) {  ?> javascript:hide('tooltip_palan_operatiu_esc3'); <?php } ?>" ><div class="tooltip_negatiu"><?php if ($palan_operatiu_esc3_excepcio) echo '-'; else echo $palan_operatiu_esc3; ?></div></div>
					<?php } ?>
				</div>
				<span id="def_palan_operatiu" class="definicions" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-right: 15px;margin-top:45px; width:390px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal;">
					<i>Relació entre la variació dels resultats ordinaris d’explotació i la variació de la xifra de negocis</i>
				</span>
				<div class="capa_flotant0" id="tooltip_palan_operatiu" style="color:#444; position: absolute;z-index:0;margin-top:40px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #ffa101; border-radius: 0px;<?php echo (count($array_palan_operatiu)==3 ? "width:275px; margin-left: 50px;" : (count($array_palan_operatiu)==2 ? "width:215px; margin-left: 90px; " : (count($array_palan_operatiu)==1 ? "width:155px;margin-left:110px; " : "width:70px;") )); ?> padding: 0px;">
					<table class="taula_dades" style="margin: 0px; font-size: 10px; width: 100%; margin-left: 8px;">
						<tr>
							<td width="10px;" style="padding: 2px;">
							<div class="bolla_taronja_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($palan_operatiu_esc0_excepcio) echo '-'; else echo $palan_operatiu_esc0; ?></td>
						<?php if (!empty($palan_operatiu_esc1)) { ?>
							<td width="10px;" >
							<div class="bolla_negre_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($palan_operatiu_esc1_excepcio) echo '-'; else echo $palan_operatiu_esc1; ?></td>
						<?php } ?>
						<?php if (!empty($palan_operatiu_esc2)) { ?>
							<td width="10px;" >
							<div class="bolla_grisa_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($palan_operatiu_esc2_excepcio) echo '-'; else echo $palan_operatiu_esc2; ?></td> 
						<?php } ?>
						<?php if (!empty($palan_operatiu_esc3)) { ?>
							<td width="10px;" >
							<div class="bolla_taronja2_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($palan_operatiu_esc3_excepcio) echo '-'; else echo $palan_operatiu_esc3; ?></td>

						<?php } ?>
						</tr>
					</table>
	  			</div>
				<div class="definicions" style="position: absolute; margin-top: 75px;">
					<table style="margin: 0">
						<tr>
							<td><img src="<?php echo $rati1_img; ?>"/></td>
							<td colspan="2" style="vertical-align: middle;"><?php echo $rati1_estat_ca; ?></td>
						</tr>
					</table>
					<table style="margin: 0">
						<tr>
							<td>
								<div class="<?php echo $rati1_esc; ?>" style="margin-left: 5px;"></div>
							</td>
							<?php if (count($rati1_array_esc)==1) { ?> 
							<td width="10">
								<div class="<?php echo $rati1_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<?php if (count($rati1_array_esc)==2) { ?>  
							<td>
								<div class="<?php echo $rati1_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati1_array_esc[1] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<?php if (count($rati1_array_esc)==3) { ?>  
							<td>
								<div class="<?php echo $rati1_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati1_array_esc[1] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati1_array_esc[2] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<td style="vertical-align: middle;"><?php echo $rati1_escenari_ca; ?></td>
						</tr>
					</table>
				</div>
			</td>
		</tr>
		<tr>
			<td colspan="3" style="height: 80px;"></td>
		</tr>
		<tr>
			<td class="text-dreta" style="width: 150px; vertical-align: top;" onMouseOver="javascript:show('def_palan_finan');" onMouseOut="javascript:hide('def_palan_finan');">Palanquejament financer</td>
			<td style="width: 15px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 0% 1%; cursor: help; " onMouseOver="javascript:show('def_palan_finan');" onMouseOut="javascript:hide('def_palan_finan');"></td>
			<td style="width: 400px; height: 190px; background: url('img/fons_taula_detall.png') top no-repeat;">
				<div style="position: relative; margin-top: 10px;" id="rati2">
					<div id="div_esc0_rati2" class="bolla_taronja capa_flotant1" style="z-index:1; cursor:pointer;"><div class="tooltip_positiu" onMouseOver="<?php if (count($array_palan_finan)>0) { ?>javascript:show('tooltip_palan_finan');<?php } ?>" onMouseOut="<?php if (count($array_palan_finan)>0) { ?>javascript:hide('tooltip_palan_finan');<?php } ?>" ><?php if ($palan_finan_esc0_excepcio) echo '-'; else echo $palan_finan_esc0; ?></div></div>
					<?php 
					if(!empty($palan_finan_esc1)){ 
					?>
						<div id="div_esc1_rati2" class="bolla_negre capa_flotant2" style="z-index:1; cursor:<?php echo (!$palan_finan_esc1_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_palan_finan_esc1; ?>px;" onMouseOver="<?php if (!$palan_finan_esc1_excepcio) { ?> javascript:show('tooltip_palan_finan_esc1'); <?php } ?>" onMouseOut="<?php if (!$palan_finan_esc1_excepcio) {  ?> javascript:hide('tooltip_palan_finan_esc1'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($palan_finan_esc1_excepcio) echo '-'; else echo $palan_finan_esc1; ?></div></div>
					<?php } ?>
					<?php if(!empty($palan_finan_esc2)){ ?>
						<div id="div_esc2_rati2" class="bolla_grisa capa_flotant3 bolles_dreta" style="z-index:1; cursor:<?php echo (!$palan_finan_esc2_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_palan_finan_esc2; ?>px;" onMouseOver="<?php if (!$palan_finan_esc2_excepcio) { ?> javascript:show('tooltip_palan_finan_esc2'); <?php } ?>" onMouseOut="<?php if (!$palan_finan_esc2_excepcio) {  ?> javascript:hide('tooltip_palan_finan_esc2'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($palan_finan_esc2_excepcio) echo '-'; else echo $palan_finan_esc2; ?></div></div>
					<?php } ?>
					<?php if(!empty($palan_finan_esc3)){ ?>
						<div id="div_esc3_rati2" class="bolla_taronja2 capa_flotant4 bolles_dreta" style="z-index:1; cursor:<?php echo (!$palan_finan_esc3_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_palan_finan_esc3; ?>px;"  onMouseOver="<?php if (!$palan_finan_esc3_excepcio) { ?> javascript:show('tooltip_palan_finan_esc3'); <?php } ?>" onMouseOut="<?php if (!$palan_finan_esc3_excepcio) {  ?> javascript:hide('tooltip_palan_finan_esc3'); <?php } ?>" ><div class="tooltip_negatiu"><?php if ($palan_finan_esc3_excepcio) echo '-'; else echo $palan_finan_esc3; ?></div></div>
					<?php } ?>
				</div>
				<span id="def_palan_finan" class="definicions" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-right: 15px;margin-top:45px; width:390px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal;">
					<i>Efecte de la càrrega financera sobre la rendibilitat</i>
				</span>
				<div class="capa_flotant0"  id="tooltip_palan_finan" style="color:#444; position: absolute;z-index:0;margin-top:40px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #ffa101; border-radius: 0px;<?php echo (count($array_palan_finan)==3 ? "width:275px; margin-left: 50px;" : (count($array_palan_finan)==2 ? "width:215px; margin-left: 90px; " : (count($array_palan_finan)==1 ? "width:155px;margin-left:110px; " : "width:70px;") )); ?> padding: 0px;">
					<table class="taula_dades" style="margin: 0px; font-size: 10px; width: 100%; margin-left: 8px;">
						<tr>
							<td width="10px;" style="padding: 2px;">
							<div class="bolla_taronja_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($palan_finan_esc0_excepcio) echo '-'; else echo $palan_finan_esc0; ?></td>
						<?php if (!empty($palan_finan_esc1)) { ?>
							<td width="10px;" >
							<div class="bolla_negre_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($palan_finan_esc1_excepcio) echo '-'; else echo $palan_finan_esc1; ?></td>
						<?php } ?>
						<?php if (!empty($palan_finan_esc2)) { ?>
							<td width="10px;" >
							<div class="bolla_grisa_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($palan_finan_esc2_excepcio) echo '-'; else echo $palan_finan_esc2; ?></td> 
						<?php } ?>
						<?php if (!empty($palan_finan_esc3)) { ?>
							<td width="10px;" >
							<div class="bolla_taronja2_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($palan_finan_esc3_excepcio) echo '-'; else echo $palan_finan_esc3; ?></td>

						<?php } ?>
						</tr>
					</table>
	  			</div>
				<div class="definicions" style="position: absolute; margin-top: 85px;">
					<table style="margin: 0">
						<tr>
							<td><img src="<?php echo $rati2_img; ?>"/></td>
							<td colspan="2" style="vertical-align: middle;"><?php echo $rati2_estat_ca; ?></td>
						</tr>
					</table>
					<table style="margin: 0">
						<tr>
							<td>
								<div class="<?php echo $rati2_esc; ?>" style="margin-left: 5px;"></div>
							</td>
							<?php if (count($rati2_array_esc)==1) { ?> 
							<td width="10">
								<div class="<?php echo $rati2_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<?php if (count($rati2_array_esc)==2) { ?>  
							<td>
								<div class="<?php echo $rati2_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati2_array_esc[1] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<?php if (count($rati2_array_esc)==3) { ?>  
							<td>
								<div class="<?php echo $rati2_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati2_array_esc[1] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati2_array_esc[2] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<td style="vertical-align: middle;"><?php echo $rati2_escenari_ca; ?></td>
						</tr>
					</table>
				</div>
			</td>
		</tr>
		<tr>
			<td colspan="3" style="height: 80px;"></td>
		</tr>
		<tr>
			<td class="text-dreta" style="width: 150px; vertical-align: top;" onMouseOver="javascript:show('def_dif_rent');" onMouseOut="javascript:hide('def_dif_rent');">Diferencial rendibilitat-cost financer</td>
			<td style="width: 15px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 0% 1%; cursor: help; " onMouseOver="javascript:show('def_dif_rent');" onMouseOut="javascript:hide('def_dif_rent');"></td>
			<td style="width: 400px; height: 190px; background: url('img/fons_taula_detall.png') top no-repeat;">
				<div style="position: relative; margin-top: 10px;" id="rati3">
					<div id="div_esc0_rati3" class="bolla_taronja capa_flotant1" style="z-index:1; cursor:pointer;"><div class="tooltip_positiu" onMouseOver="<?php if (count($array_dif_rent)>0) { ?>javascript:show('tooltip_dif_rent');<?php } ?>" onMouseOut="<?php if (count($array_dif_rent)>0) { ?>javascript:hide('tooltip_dif_rent');<?php } ?>" ><?php if ($dif_rent_esc0_excepcio) echo '-'; else echo $dif_rent_esc0; ?></div></div>
					<?php 
					if(!empty($dif_rent_esc1)){ 
					?>
						<div id="div_esc1_rati3" class="bolla_negre capa_flotant2" style="z-index:1; cursor:<?php echo (!$dif_rent_esc1_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_dif_rent_esc1; ?>px;" onMouseOver="<?php if (!$dif_rent_esc1_excepcio) { ?> javascript:show('tooltip_dif_rent_esc1'); <?php } ?>" onMouseOut="<?php if (!$dif_rent_esc1_excepcio) {  ?> javascript:hide('tooltip_dif_rent_esc1'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($dif_rent_esc1_excepcio) echo '-'; else echo $dif_rent_esc1; ?></div></div>
					<?php } ?>
					<?php if(!empty($dif_rent_esc2)){ ?>
						<div id="div_esc2_rati3" class="bolla_grisa capa_flotant3 bolles_dreta" style="z-index:1; cursor:<?php echo (!$dif_rent_esc2_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_dif_rent_esc2; ?>px;" onMouseOver="<?php if (!$dif_rent_esc2_excepcio) { ?> javascript:show('tooltip_dif_rent_esc2'); <?php } ?>" onMouseOut="<?php if (!$dif_rent_esc2_excepcio) {  ?> javascript:hide('tooltip_dif_rent_esc2'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($dif_rent_esc2_excepcio) echo '-'; else echo $dif_rent_esc2; ?></div></div>
					<?php } ?>
					<?php if(!empty($dif_rent_esc3)){ ?>
						<div id="div_esc3_rati3" class="bolla_taronja2 capa_flotant4 bolles_dreta" style="z-index:1; cursor:<?php echo (!$dif_rent_esc3_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_dif_rent_esc3; ?>px;"  onMouseOver="<?php if (!$dif_rent_esc3_excepcio) { ?> javascript:show('tooltip_dif_rent_esc3'); <?php } ?>" onMouseOut="<?php if (!$dif_rent_esc3_excepcio) {  ?> javascript:hide('tooltip_dif_rent_esc3'); <?php } ?>" ><div class="tooltip_negatiu"><?php if ($dif_rent_esc3_excepcio) echo '-'; else echo $dif_rent_esc3; ?></div></div>
					<?php } ?>
				</div>
				<span id="def_dif_rent" class="definicions" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-right: 15px;margin-top:45px; width:390px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal;">
					<i>Punts percentuals en què la rendibilitat econòmica (ROA) excedeix el cost financer mitjà</i>
				</span>
				<div class="capa_flotant0"  id="tooltip_dif_rent" style="color:#444; position: absolute;z-index:0;margin-top:40px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #ffa101; border-radius: 0px;<?php echo (count($array_dif_rent)==3 ? "width:300px; margin-left: 40px;" : (count($array_dif_rent)==2 ? "width:215px; margin-left:80px; " : (count($array_dif_rent)==1 ? "width:155px;margin-left:100px; " : "width:95px;") )); ?> padding: 0px;">
					<table class="taula_dades" style="margin: 0px; font-size: 10px; width: 100%; margin-left: 8px;">
						<tr>
							<td width="10px;" style="padding: 2px;">
							<div class="bolla_taronja_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($dif_rent_esc0_excepcio) echo '-'; else echo $dif_rent_esc0; ?></td>
						<?php if (!empty($dif_rent_esc1)) { ?>
							<td width="10px;" >
							<div class="bolla_negre_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($dif_rent_esc1_excepcio) echo '-'; else echo $dif_rent_esc1; ?></td>
						<?php } ?>
						<?php if (!empty($dif_rent_esc2)) { ?>
							<td width="10px;" >
							<div class="bolla_grisa_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($dif_rent_esc2_excepcio) echo '-'; else echo $dif_rent_esc2; ?></td> 
						<?php } ?>
						<?php if (!empty($dif_rent_esc3)) { ?>
							<td width="10px;" >
							<div class="bolla_taronja2_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($dif_rent_esc3_excepcio) echo '-'; else echo $dif_rent_esc3; ?></td>

						<?php } ?>
						</tr>
					</table>
	  			</div>
				<div class="definicions" style="position: absolute; margin-top: 85px;">
					<table style="margin: 0">
						<tr>
							<td><img src="<?php echo $rati3_img; ?>"/></td>
							<td colspan="2" style="vertical-align: middle;"><?php echo $rati3_estat_ca; ?></td>
						</tr>
					</table>
					<table style="margin: 0">
						<tr>
							<td>
								<div class="<?php echo $rati3_esc; ?>" style="margin-left: 5px;"></div>
							</td>
							<?php if (count($rati3_array_esc)==1) { ?> 
							<td width="10">
								<div class="<?php echo $rati3_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<?php if (count($rati3_array_esc)==2) { ?>  
							<td>
								<div class="<?php echo $rati3_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati3_array_esc[1] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<?php if (count($rati3_array_esc)==3) { ?>  
							<td>
								<div class="<?php echo $rati3_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati3_array_esc[1] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati3_array_esc[2] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<td style="vertical-align: middle;"><?php echo $rati3_escenari_ca; ?></td>
						</tr>
					</table>
				</div>
			</td>
		</tr>
		<tr>
			<td colspan="3" style="height: 80px;"></td>
		</tr>
		<tr>
			<td class="text-dreta" style="width: 150px; vertical-align: top;" onMouseOver="javascript:show('def_carga_finan');" onMouseOut="javascript:hide('def_carga_finan');">Quocient de càrrega financera</td>
			<td style="width: 15px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 0% 1%; cursor: help; " onMouseOver="javascript:show('def_carga_finan');" onMouseOut="javascript:hide('def_carga_finan');"></td>
			<td style="width: 400px; height: 190px; background: url('img/fons_taula_detall.png') top no-repeat;">
				<div style="position: relative; margin-top: 10px;" id="rati4">
					<div id="div_esc0_rati4" class="bolla_taronja capa_flotant1" style="z-index:1; cursor:pointer;"><div class="tooltip_positiu" onMouseOver="<?php if (count($array_carga_finan)>0) { ?>javascript:show('tooltip_carga_finan');<?php } ?>" onMouseOut="<?php if (count($array_carga_finan)>0) { ?>javascript:hide('tooltip_carga_finan');<?php } ?>" ><?php if ($carga_finan_esc0_excepcio) echo '-'; else echo $carga_finan_esc0; ?></div></div>
					<?php 
					if(!empty($carga_finan_esc1)){ 
					?>
						<div id="div_esc1_rati4" class="bolla_negre capa_flotant2" style="z-index:1; cursor:<?php echo (!$carga_finan_esc1_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_carga_finan_esc1; ?>px;" onMouseOver="<?php if (!$carga_finan_esc1_excepcio) { ?> javascript:show('tooltip_carga_finan_esc1'); <?php } ?>" onMouseOut="<?php if (!$carga_finan_esc1_excepcio) {  ?> javascript:hide('tooltip_carga_finan_esc1'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($carga_finan_esc1_excepcio) echo '-'; else echo $carga_finan_esc1; ?></div></div>
					<?php } ?>
					<?php if(!empty($carga_finan_esc2)){ ?>
						<div id="div_esc2_rati4" class="bolla_grisa capa_flotant3 bolles_dreta" style="z-index:1; cursor:<?php echo (!$carga_finan_esc2_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_carga_finan_esc2; ?>px;" onMouseOver="<?php if (!$carga_finan_esc2_excepcio) { ?> javascript:show('tooltip_carga_finan_esc2'); <?php } ?>" onMouseOut="<?php if (!$carga_finan_esc2_excepcio) {  ?> javascript:hide('tooltip_carga_finan_esc2'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($carga_finan_esc2_excepcio) echo '-'; else echo $carga_finan_esc2; ?></div></div>
					<?php } ?>
					<?php if(!empty($carga_finan_esc3)){ ?>
						<div id="div_esc3_rati4" class="bolla_taronja2 capa_flotant4 bolles_dreta" style="z-index:1; cursor:<?php echo (!$carga_finan_esc3_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_carga_finan_esc3; ?>px;"  onMouseOver="<?php if (!$carga_finan_esc3_excepcio) { ?> javascript:show('tooltip_carga_finan_esc3'); <?php } ?>" onMouseOut="<?php if (!$carga_finan_esc3_excepcio) {  ?> javascript:hide('tooltip_carga_finan_esc3'); <?php } ?>" ><div class="tooltip_negatiu"><?php if ($carga_finan_esc3_excepcio) echo '-'; else echo $carga_finan_esc3; ?></div></div>
					<?php } ?>
				</div>
				<span id="def_carga_finan" class="definicions" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-right: 15px;margin-top:45px; width:390px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal;">
					<i>Percentatge de beneficis disponibles una vegada satisfetes les obligacions financeres</i>
				</span>
				<div class="capa_flotant0"  id="tooltip_carga_finan" style="color:#444; position: absolute;z-index:0;margin-top:40px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #ffa101; border-radius: 0px;<?php echo (count($array_carga_finan)==3 ? "width:300px; margin-left: 40px;" : (count($array_carga_finan)==2 ? "width:215px; margin-left:80px; " : (count($array_carga_finan)==1 ? "width:155px;margin-left:100px; " : "width:95px;") )); ?> padding: 0px;">
					<table class="taula_dades" style="margin: 0px; font-size: 10px; width: 100%; margin-left: 8px;">
						<tr>
							<td width="10px;" style="padding: 2px;">
							<div class="bolla_taronja_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($carga_finan_esc0_excepcio) echo '-'; else echo $carga_finan_esc0; ?></td>
						<?php if (!empty($carga_finan_esc1)) { ?>
							<td width="10px;" >
							<div class="bolla_negre_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($carga_finan_esc1_excepcio) echo '-'; else echo $carga_finan_esc1; ?></td>
						<?php } ?>
						<?php if (!empty($carga_finan_esc2)) { ?>
							<td width="10px;" >
							<div class="bolla_grisa_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($carga_finan_esc2_excepcio) echo '-'; else echo $carga_finan_esc2; ?></td> 
						<?php } ?>
						<?php if (!empty($carga_finan_esc3)) { ?>
							<td width="10px;" >
							<div class="bolla_taronja2_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($carga_finan_esc3_excepcio) echo '-'; else echo $carga_finan_esc3; ?></td>

						<?php } ?>
						</tr>
					</table>
	  			</div>
				<div class="definicions" style="position: absolute; margin-top: 85px;">
					<table style="margin: 0">
						<tr>
							<td><img src="<?php echo $rati4_img; ?>"/></td>
							<td colspan="2" style="vertical-align: middle;"><?php echo $rati4_estat_ca; ?></td>
						</tr>
					</table>
					<table style="margin: 0">
						<tr>
							<td>
								<div class="<?php echo $rati4_esc; ?>" style="margin-left: 5px;"></div>
							</td>
							<?php if (count($rati4_array_esc)==1) { ?> 
							<td width="10">
								<div class="<?php echo $rati4_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<?php if (count($rati4_array_esc)==2) { ?>  
							<td>
								<div class="<?php echo $rati4_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati4_array_esc[1] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<?php if (count($rati4_array_esc)==3) { ?>  
							<td>
								<div class="<?php echo $rati4_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati4_array_esc[1] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati4_array_esc[2] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<td style="vertical-align: middle;"><?php echo $rati4_escenari_ca; ?></td>
						</tr>
					</table>
				</div>
			</td>
		</tr>
	</table>
	
	
	<table class="taula_detall" id="taula_subseccio2" style="display:<?php echo $subseccio2; ?>">
		<tr>
			<td class="text-dreta" style="width: 150px; vertical-align: top;" onMouseOver="javascript:show('def_auto_finan');" onMouseOut="javascript:hide('def_auto_finan');">Autonomia financera</td>
			<td style="width: 15px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 0% 1%; cursor: help; " onMouseOver="javascript:show('def_auto_finan');" onMouseOut="javascript:hide('def_auto_finan');"></td>
			<td style="width: 400px; height: 190px; background: url('img/fons_taula_detall.png') top no-repeat;">
				<div style="position: relative; margin-top: 10px;" id="rati5">
					<div id="div_esc0_rati5" class="bolla_taronja capa_flotant1" style="z-index:1; cursor:pointer;"><div class="tooltip_positiu" onMouseOver="<?php if (count($array_auto_finan)>0) { ?>javascript:show('tooltip_auto_finan');<?php } ?>" onMouseOut="<?php if (count($array_auto_finan)>0) { ?>javascript:hide('tooltip_auto_finan');<?php } ?>" ><?php if ($auto_finan_esc0_excepcio) echo '-'; else echo $auto_finan_esc0; ?></div></div>
					<?php 
					if(!empty($auto_finan_esc1)){ 
					?>
						<div id="div_esc1_rati5" class="bolla_negre capa_flotant2" style="z-index:1; cursor:<?php echo (!$auto_finan_esc1_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_auto_finan_esc1; ?>px;" onMouseOver="<?php if (!$auto_finan_esc1_excepcio) { ?> javascript:show('tooltip_auto_finan_esc1'); <?php } ?>" onMouseOut="<?php if (!$auto_finan_esc1_excepcio) {  ?> javascript:hide('tooltip_auto_finan_esc1'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($auto_finan_esc1_excepcio) echo '-'; else echo $auto_finan_esc1; ?></div></div>
					<?php } ?>
					<?php if(!empty($auto_finan_esc2)){ ?>
						<div id="div_esc2_rati5" class="bolla_grisa capa_flotant3 bolles_dreta" style="z-index:1; cursor:<?php echo (!$auto_finan_esc2_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_auto_finan_esc2; ?>px;" onMouseOver="<?php if (!$auto_finan_esc2_excepcio) { ?> javascript:show('tooltip_auto_finan_esc2'); <?php } ?>" onMouseOut="<?php if (!$auto_finan_esc2_excepcio) {  ?> javascript:hide('tooltip_auto_finan_esc2'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($auto_finan_esc2_excepcio) echo '-'; else echo $auto_finan_esc2; ?></div></div>
					<?php } ?>
					<?php if(!empty($auto_finan_esc3)){ ?>
						<div id="div_esc3_rati5" class="bolla_taronja2 capa_flotant4 bolles_dreta" style="z-index:1; cursor:<?php echo (!$auto_finan_esc3_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_auto_finan_esc3; ?>px;"  onMouseOver="<?php if (!$auto_finan_esc3_excepcio) { ?> javascript:show('tooltip_auto_finan_esc3'); <?php } ?>" onMouseOut="<?php if (!$auto_finan_esc3_excepcio) {  ?> javascript:hide('tooltip_auto_finan_esc3'); <?php } ?>" ><div class="tooltip_negatiu"><?php if ($auto_finan_esc3_excepcio) echo '-'; else echo $auto_finan_esc3; ?></div></div>
					<?php } ?>
				</div>
				<span id="def_auto_finan" class="definicions" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-right: 15px;margin-top:45px; width:390px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal;">
					<i>Percentatge que representa el patrimoni net sobre l’estructura del passiu</i>
				</span>
				<div class="capa_flotant0" id="tooltip_auto_finan" style="color:#444; position: absolute;z-index:0;margin-top:40px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #ffa101; border-radius: 0px;<?php echo (count($array_auto_finan)==3 ? "width:300px; margin-left: 40px;" : (count($array_auto_finan)==2 ? "width:215px; margin-left:80px; " : (count($array_auto_finan)==1 ? "width:155px;margin-left:100px; " : "width:95px;") )); ?> padding: 0px;">
					<table class="taula_dades" style="margin: 0px; font-size: 10px; width: 100%; margin-left: 8px;">
						<tr>
							<td width="10px;" style="padding: 2px;">
							<div class="bolla_taronja_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($auto_finan_esc0_excepcio) echo '-'; else echo $auto_finan_esc0; ?></td>
						<?php if (!empty($auto_finan_esc1)) { ?>
							<td width="10px;" >
							<div class="bolla_negre_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($auto_finan_esc1_excepcio) echo '-'; else echo $auto_finan_esc1; ?></td>
						<?php } ?>
						<?php if (!empty($auto_finan_esc2)) { ?>
							<td width="10px;" >
							<div class="bolla_grisa_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($auto_finan_esc2_excepcio) echo '-'; else echo $auto_finan_esc2; ?></td> 
						<?php } ?>
						<?php if (!empty($auto_finan_esc3)) { ?>
							<td width="10px;" >
							<div class="bolla_taronja2_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($auto_finan_esc3_excepcio) echo '-'; else echo $auto_finan_esc3; ?></td>

						<?php } ?>
						</tr>
					</table>
	  			</div>
				<div class="definicions" style="position: absolute; margin-top: 75px;">
					<table style="margin: 0">
						<tr>
							<td><img src="<?php echo $rati5_img; ?>"/></td>
							<td colspan="2" style="vertical-align: middle;"><?php echo $rati5_estat_ca; ?></td>
						</tr>
					</table>
					<table style="margin: 0">
						<tr>
							<td>
								<div class="<?php echo $rati5_esc; ?>" style="margin-left: 5px;"></div>
							</td>
							<?php if (count($rati5_array_esc)==1) { ?> 
							<td width="10">
								<div class="<?php echo $rati5_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<?php if (count($rati5_array_esc)==2) { ?>  
							<td>
								<div class="<?php echo $rati5_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati5_array_esc[1] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<?php if (count($rati5_array_esc)==3) { ?>  
							<td>
								<div class="<?php echo $rati5_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati5_array_esc[1] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati5_array_esc[2] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<td style="vertical-align: middle;"><?php echo $rati5_escenari_ca; ?></td>
						</tr>
					</table>
				</div>
			</td>
		</tr>
		<tr>
			<td colspan="3" style="height: 80px;"></td>
		</tr>
		<tr>
			<td class="text-dreta" style="width: 150px; vertical-align: top;" onMouseOver="javascript:show('def_endeutament');" onMouseOut="javascript:hide('def_endeutament');">Endeutament</td>
			<td style="width: 15px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 0% 1%; cursor: help; " onMouseOver="javascript:show('def_endeutament');" onMouseOut="javascript:hide('def_endeutament');"></td>
			<td style="width: 400px; height: 190px; background: url('img/fons_taula_detall.png') top no-repeat;">
				<div style="position: relative; margin-top: 10px;" id="rati6">
					<div id="div_esc0_rati6" class="bolla_taronja capa_flotant1" style="z-index:1; cursor:pointer;"><div class="tooltip_positiu" onMouseOver="<?php if (count($array_endeutament)>0) { ?>javascript:show('tooltip_endeutament');<?php } ?>" onMouseOut="<?php if (count($array_endeutament)>0) { ?>javascript:hide('tooltip_endeutament');<?php } ?>" ><?php if ($endeutament_esc0_excepcio) echo '-'; else echo $endeutament_esc0; ?></div></div>
					<?php 
					if(!empty($endeutament_esc1)){ 
					?>
						<div id="div_esc1_rati6" class="bolla_negre capa_flotant2" style="z-index:1; cursor:<?php echo (!$endeutament_esc1_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_endeutament_esc1; ?>px;" onMouseOver="<?php if (!$endeutament_esc1_excepcio) { ?> javascript:show('tooltip_endeutament_esc1'); <?php } ?>" onMouseOut="<?php if (!$endeutament_esc1_excepcio) {  ?> javascript:hide('tooltip_endeutament_esc1'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($endeutament_esc1_excepcio) echo '-'; else echo $endeutament_esc1; ?></div></div>
					<?php } ?>
					<?php if(!empty($endeutament_esc2)){ ?>
						<div id="div_esc2_rati6" class="bolla_grisa capa_flotant3 bolles_dreta" style="z-index:1; cursor:<?php echo (!$endeutament_esc2_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_endeutament_esc2; ?>px;" onMouseOver="<?php if (!$endeutament_esc2_excepcio) { ?> javascript:show('tooltip_endeutament_esc2'); <?php } ?>" onMouseOut="<?php if (!$endeutament_esc2_excepcio) {  ?> javascript:hide('tooltip_endeutament_esc2'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($endeutament_esc2_excepcio) echo '-'; else echo $endeutament_esc2; ?></div></div>
					<?php } ?>
					<?php if(!empty($endeutament_esc3)){ ?>
						<div id="div_esc3_rati6" class="bolla_taronja2 capa_flotant4 bolles_dreta" style="z-index:1; cursor:<?php echo (!$endeutament_esc3_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_endeutament_esc3; ?>px;"  onMouseOver="<?php if (!$endeutament_esc3_excepcio) { ?> javascript:show('tooltip_endeutament_esc3'); <?php } ?>" onMouseOut="<?php if (!$endeutament_esc3_excepcio) {  ?> javascript:hide('tooltip_endeutament_esc3'); <?php } ?>" ><div class="tooltip_negatiu"><?php if ($endeutament_esc3_excepcio) echo '-'; else echo $endeutament_esc3; ?></div></div>
					<?php } ?>
				</div>
				<span id="def_endeutament" class="definicions" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-right: 15px;margin-top:45px; width:390px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal;">
					<i>Relació entre el passiu total i el patrimoni net</i>
				</span>
				<div class="capa_flotant0"  id="tooltip_endeutament" style="color:#444; position: absolute;z-index:0;margin-top:40px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #ffa101; border-radius: 0px;<?php echo (count($array_endeutament)==3 ? "width:275px; margin-left: 50px;" : (count($array_endeutament)==2 ? "width:215px; margin-left: 90px; " : (count($array_endeutament)==1 ? "width:155px;margin-left:110px; " : "width:70px;") )); ?> padding: 0px;">
					<table class="taula_dades" style="margin: 0px; font-size: 10px; width: 100%; margin-left: 8px;">
						<tr>
							<td width="10px;" style="padding: 2px;">
							<div class="bolla_taronja_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($endeutament_esc0_excepcio) echo '-'; else echo $endeutament_esc0; ?></td>
						<?php if (!empty($endeutament_esc1)) { ?>
							<td width="10px;" >
							<div class="bolla_negre_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($endeutament_esc1_excepcio) echo '-'; else echo $endeutament_esc1; ?></td>
						<?php } ?>
						<?php if (!empty($endeutament_esc2)) { ?>
							<td width="10px;" >
							<div class="bolla_grisa_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($endeutament_esc2_excepcio) echo '-'; else echo $endeutament_esc2; ?></td> 
						<?php } ?>
						<?php if (!empty($endeutament_esc3)) { ?>
							<td width="10px;" >
							<div class="bolla_taronja2_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($endeutament_esc3_excepcio) echo '-'; else echo $endeutament_esc3; ?></td>

						<?php } ?>
						</tr>
					</table>
	  			</div>
				<div class="definicions" style="position: absolute; margin-top: 85px;">
					<table style="margin: 0">
						<tr>
							<td><img src="<?php echo $rati6_img; ?>"/></td>
							<td colspan="2" style="vertical-align: middle;"><?php echo $rati6_estat_ca; ?></td>
						</tr>
					</table>
					<table style="margin: 0">
						<tr>
							<td>
								<div class="<?php echo $rati6_esc; ?>" style="margin-left: 5px;"></div>
							</td>
							<?php if (count($rati6_array_esc)==1) { ?> 
							<td width="10">
								<div class="<?php echo $rati6_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<?php if (count($rati6_array_esc)==2) { ?>  
							<td>
								<div class="<?php echo $rati6_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati6_array_esc[1] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<?php if (count($rati6_array_esc)==3) { ?>  
							<td>
								<div class="<?php echo $rati6_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati6_array_esc[1] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati6_array_esc[2] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<td style="vertical-align: middle;"><?php echo $rati6_escenari_ca; ?></td>
						</tr>
					</table>
				</div>
			</td>
		</tr>
		<tr>
			<td colspan="3" style="height: 80px;"></td>
		</tr>
		<tr>
			<td class="text-dreta" style="width: 150px; vertical-align: top;" onMouseOver="javascript:show('def_obligacions_lp');" onMouseOut="javascript:hide('def_obligacions_lp');">Obligacions a llarg termini</td>
			<td style="width: 15px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 0% 1%; cursor: help; " onMouseOver="javascript:show('def_obligacions_lp');" onMouseOut="javascript:hide('def_obligacions_lp');"></td>
			<td style="width: 400px; height: 190px; background: url('img/fons_taula_detall.png') top no-repeat;">
				<div style="position: relative; margin-top: 10px;" id="rati7">
					<div id="div_esc0_rati7" class="bolla_taronja capa_flotant1" style="z-index:1; cursor:pointer;"><div class="tooltip_positiu" onMouseOver="<?php if (count($array_obligacions_lp)>0) { ?>javascript:show('tooltip_obligacions_lp');<?php } ?>" onMouseOut="<?php if (count($array_obligacions_lp)>0) { ?>javascript:hide('tooltip_obligacions_lp');<?php } ?>" ><?php if ($obligacions_lp_esc0_excepcio) echo '-'; else echo $obligacions_lp_esc0; ?></div></div>
					<?php 
					if(!empty($obligacions_lp_esc1)){ 
					?>
						<div id="div_esc1_rati7" class="bolla_negre capa_flotant2" style="z-index:1; cursor:<?php echo (!$obligacions_lp_esc1_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_obligacions_lp_esc1; ?>px;" onMouseOver="<?php if (!$obligacions_lp_esc1_excepcio) { ?> javascript:show('tooltip_obligacions_lp_esc1'); <?php } ?>" onMouseOut="<?php if (!$obligacions_lp_esc1_excepcio) {  ?> javascript:hide('tooltip_obligacions_lp_esc1'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($obligacions_lp_esc1_excepcio) echo '-'; else echo $obligacions_lp_esc1; ?></div></div>
					<?php } ?>
					<?php if(!empty($obligacions_lp_esc2)){ ?>
						<div id="div_esc2_rati7" class="bolla_grisa capa_flotant3 bolles_dreta" style="z-index:1; cursor:<?php echo (!$obligacions_lp_esc2_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_obligacions_lp_esc2; ?>px;" onMouseOver="<?php if (!$obligacions_lp_esc2_excepcio) { ?> javascript:show('tooltip_obligacions_lp_esc2'); <?php } ?>" onMouseOut="<?php if (!$obligacions_lp_esc2_excepcio) {  ?> javascript:hide('tooltip_obligacions_lp_esc2'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($obligacions_lp_esc2_excepcio) echo '-'; else echo $obligacions_lp_esc2; ?></div></div>
					<?php } ?>
					<?php if(!empty($obligacions_lp_esc3)){ ?>
						<div id="div_esc3_rati7" class="bolla_taronja2 capa_flotant4 bolles_dreta" style="z-index:1; cursor:<?php echo (!$obligacions_lp_esc3_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_obligacions_lp_esc3; ?>px;"  onMouseOver="<?php if (!$obligacions_lp_esc3_excepcio) { ?> javascript:show('tooltip_obligacions_lp_esc3'); <?php } ?>" onMouseOut="<?php if (!$obligacions_lp_esc3_excepcio) {  ?> javascript:hide('tooltip_obligacions_lp_esc3'); <?php } ?>" ><div class="tooltip_negatiu"><?php if ($obligacions_lp_esc3_excepcio) echo '-'; else echo $obligacions_lp_esc3; ?></div></div>
					<?php } ?>
				</div>
				<span id="def_obligacions_lp" class="definicions" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-right: 15px;margin-top:45px; width:390px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal;">
					<i>Pes relatiu del passiu no corrent sobre el passiu total</i>
				</span>
				<div class="capa_flotant0"  id="tooltip_obligacions_lp" style="color:#444; position: absolute;z-index:0;margin-top:40px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #ffa101; border-radius: 0px;<?php echo (count($array_obligacions_lp)==3 ? "width:300px; margin-left: 40px;" : (count($array_obligacions_lp)==2 ? "width:215px; margin-left:80px; " : (count($array_obligacions_lp)==1 ? "width:155px;margin-left:100px; " : "width:95px;") )); ?> padding: 0px;">
					<table class="taula_dades" style="margin: 0px; font-size: 10px; width: 100%; margin-left: 8px;">
						<tr>
							<td width="10px;" style="padding: 2px;">
							<div class="bolla_taronja_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($obligacions_lp_esc0_excepcio) echo '-'; else echo $obligacions_lp_esc0; ?></td>
						<?php if (!empty($obligacions_lp_esc1)) { ?>
							<td width="10px;" >
							<div class="bolla_negre_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($obligacions_lp_esc1_excepcio) echo '-'; else echo $obligacions_lp_esc1; ?></td>
						<?php } ?>
						<?php if (!empty($obligacions_lp_esc2)) { ?>
							<td width="10px;" >
							<div class="bolla_grisa_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($obligacions_lp_esc2_excepcio) echo '-'; else echo $obligacions_lp_esc2; ?></td> 
						<?php } ?>
						<?php if (!empty($obligacions_lp_esc3)) { ?>
							<td width="10px;" >
							<div class="bolla_taronja2_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($obligacions_lp_esc3_excepcio) echo '-'; else echo $obligacions_lp_esc3; ?></td>

						<?php } ?>
						</tr>
					</table>
	  			</div>
				<div class="definicions" style="position: absolute; margin-top: 85px;">
					<table style="margin: 0">
						<tr>
							<td><img src="<?php echo $rati7_img; ?>"/></td>
							<td colspan="2" style="vertical-align: middle;"><?php echo $rati7_estat_ca; ?></td>
						</tr>
					</table>
					<table style="margin: 0">
						<tr>
							<td>
								<div class="<?php echo $rati7_esc; ?>" style="margin-left: 5px;"></div>
							</td>
							<?php if (count($rati7_array_esc)==1) { ?> 
							<td width="10">
								<div class="<?php echo $rati7_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<?php if (count($rati7_array_esc)==2) { ?>  
							<td>
								<div class="<?php echo $rati7_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati7_array_esc[1] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<?php if (count($rati7_array_esc)==3) { ?>  
							<td>
								<div class="<?php echo $rati7_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati7_array_esc[1] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati7_array_esc[2] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<td style="vertical-align: middle;"><?php echo $rati7_escenari_ca; ?></td>
						</tr>
					</table>
				</div>
			</td>
		</tr>
		<tr>
			<td colspan="3" style="height: 80px;"></td>
		</tr>
		<tr>
			<td class="text-dreta" style="width: 150px; vertical-align: top;" onMouseOver="javascript:show('def_fons_maniobra');" onMouseOut="javascript:hide('def_fons_maniobra');">Fons de maniobra</td>
			<td style="width: 15px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 0% 1%; cursor: help; " onMouseOver="javascript:show('def_fons_maniobra');" onMouseOut="javascript:hide('def_fons_maniobra');"></td>
			<td style="width: 400px; height: 190px; background: url('img/fons_taula_detall.png') top no-repeat;">
				<div style="position: relative; margin-top: 10px;" id="rati8">
					<div id="div_esc0_rati8" class="bolla_taronja capa_flotant1" style="z-index:1; cursor:pointer;"><div class="tooltip_positiu" onMouseOver="<?php if (count($array_fons_maniobra)>0) { ?>javascript:show('tooltip_fons_maniobra');<?php } ?>" onMouseOut="<?php if (count($array_fons_maniobra)>0) { ?>javascript:hide('tooltip_fons_maniobra');<?php } ?>" ><?php if ($fons_maniobra_esc0_excepcio) echo '-'; else echo $fons_maniobra_esc0; ?></div></div>
					<?php 
					if(!empty($fons_maniobra_esc1)){ 
					?>
						<div id="div_esc1_rati8" class="bolla_negre capa_flotant2" style="z-index:1; cursor:<?php echo (!$fons_maniobra_esc1_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_fons_maniobra_esc1; ?>px;" onMouseOver="<?php if (!$fons_maniobra_esc1_excepcio) { ?> javascript:show('tooltip_fons_maniobra_esc1'); <?php } ?>" onMouseOut="<?php if (!$fons_maniobra_esc1_excepcio) {  ?> javascript:hide('tooltip_fons_maniobra_esc1'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($fons_maniobra_esc1_excepcio) echo '-'; else echo $fons_maniobra_esc1; ?></div></div>
					<?php } ?>
					<?php if(!empty($fons_maniobra_esc2)){ ?>
						<div id="div_esc2_rati8" class="bolla_grisa capa_flotant3 bolles_dreta" style="z-index:1; cursor:<?php echo (!$fons_maniobra_esc2_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_fons_maniobra_esc2; ?>px;" onMouseOver="<?php if (!$fons_maniobra_esc2_excepcio) { ?> javascript:show('tooltip_fons_maniobra_esc2'); <?php } ?>" onMouseOut="<?php if (!$fons_maniobra_esc2_excepcio) {  ?> javascript:hide('tooltip_fons_maniobra_esc2'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($fons_maniobra_esc2_excepcio) echo '-'; else echo $fons_maniobra_esc2; ?></div></div>
					<?php } ?>
					<?php if(!empty($fons_maniobra_esc3)){ ?>
						<div id="div_esc3_rati8" class="bolla_taronja2 capa_flotant4 bolles_dreta" style="z-index:1; cursor:<?php echo (!$fons_maniobra_esc3_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_fons_maniobra_esc3; ?>px;"  onMouseOver="<?php if (!$fons_maniobra_esc3_excepcio) { ?> javascript:show('tooltip_fons_maniobra_esc3'); <?php } ?>" onMouseOut="<?php if (!$fons_maniobra_esc3_excepcio) {  ?> javascript:hide('tooltip_fons_maniobra_esc3'); <?php } ?>" ><div class="tooltip_negatiu"><?php if ($fons_maniobra_esc3_excepcio) echo '-'; else echo $fons_maniobra_esc3; ?></div></div>
					<?php } ?>
				</div>
				<span id="def_fons_maniobra" class="definicions" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-right: 15px;margin-top:45px; width:390px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal;">
					<i>Relació entre el deute a llarg termini i l’actiu no corrent</i>
				</span>
				<div class="capa_flotant0"  id="tooltip_fons_maniobra" style="color:#444; position: absolute;z-index:0;margin-top:40px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #ffa101; border-radius: 0px;<?php echo (count($array_fons_maniobra)==3 ? "width:300px; margin-left: 40px;" : (count($array_fons_maniobra)==2 ? "width:215px; margin-left:80px; " : (count($array_fons_maniobra)==1 ? "width:155px;margin-left:100px; " : "width:95px;") )); ?> padding: 0px;">
					<table class="taula_dades" style="margin: 0px; font-size: 10px; width: 100%; margin-left: 8px;">
						<tr>
							<td width="10px;" style="padding: 2px;">
							<div class="bolla_taronja_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($fons_maniobra_esc0_excepcio) echo '-'; else echo $fons_maniobra_esc0; ?></td>
						<?php if (!empty($fons_maniobra_esc1)) { ?>
							<td width="10px;" >
							<div class="bolla_negre_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($fons_maniobra_esc1_excepcio) echo '-'; else echo $fons_maniobra_esc1; ?></td>
						<?php } ?>
						<?php if (!empty($fons_maniobra_esc2)) { ?>
							<td width="10px;" >
							<div class="bolla_grisa_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($fons_maniobra_esc2_excepcio) echo '-'; else echo $fons_maniobra_esc2; ?></td> 
						<?php } ?>
						<?php if (!empty($fons_maniobra_esc3)) { ?>
							<td width="10px;" >
							<div class="bolla_taronja2_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($fons_maniobra_esc3_excepcio) echo '-'; else echo $fons_maniobra_esc3; ?></td>

						<?php } ?>
						</tr>
					</table>
	  			</div>
				<div class="definicions" style="position: absolute; margin-top: 85px;">
					<table style="margin: 0">
						<tr>
							<td><img src="<?php echo $rati8_img; ?>"/></td>
							<td colspan="2" style="vertical-align: middle;"><?php echo $rati8_estat_ca; ?></td>
						</tr>
					</table>
					<table style="margin: 0">
						<tr>
							<td>
								<div class="<?php echo $rati8_esc; ?>" style="margin-left: 5px;"></div>
							</td>
							<?php if (count($rati8_array_esc)==1) { ?> 
							<td width="10">
								<div class="<?php echo $rati8_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<?php if (count($rati8_array_esc)==2) { ?>  
							<td>
								<div class="<?php echo $rati8_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati8_array_esc[1] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<?php if (count($rati8_array_esc)==3) { ?>  
							<td>
								<div class="<?php echo $rati8_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati8_array_esc[1] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati8_array_esc[2] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<td style="vertical-align: middle;"><?php echo $rati8_escenari_ca; ?></td>
						</tr>
					</table>
				</div>
			</td>
		</tr>
	</table>
	
	
	<table class="taula_detall" id="taula_subseccio3" style="display:<?php echo $subseccio3; ?>">
		<tr>
			<td class="text-dreta" style="width: 150px; vertical-align: top;" onMouseOver="javascript:show('def_ratio_caixa');" onMouseOut="javascript:hide('def_ratio_caixa');">Ràtio de caixa</td>
			<td style="width: 15px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 0% 1%; cursor: help; " onMouseOver="javascript:show('def_ratio_caixa');" onMouseOut="javascript:hide('def_ratio_caixa');"></td>
			<td style="width: 400px; height: 190px; background: url('img/fons_taula_detall.png') top no-repeat;">
				<div style="position: relative; margin-top: 10px;" id="rati9">
					<div id="div_esc0_rati9" class="bolla_taronja capa_flotant1" style="z-index:1; cursor:pointer;"><div class="tooltip_positiu" onMouseOver="<?php if (count($array_ratio_caixa)>0) { ?>javascript:show('tooltip_ratio_caixa');<?php } ?>" onMouseOut="<?php if (count($array_ratio_caixa)>0) { ?>javascript:hide('tooltip_ratio_caixa');<?php } ?>" ><?php if ($ratio_caixa_esc0_excepcio) echo '-'; else echo $ratio_caixa_esc0; ?></div></div>
					<?php 
					if(!empty($ratio_caixa_esc1)){ 
					?>
						<div id="div_esc1_rati9" class="bolla_negre capa_flotant2" style="z-index:1; cursor:<?php echo (!$ratio_caixa_esc1_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_ratio_caixa_esc1; ?>px;" onMouseOver="<?php if (!$ratio_caixa_esc1_excepcio) { ?> javascript:show('tooltip_ratio_caixa_esc1'); <?php } ?>" onMouseOut="<?php if (!$ratio_caixa_esc1_excepcio) {  ?> javascript:hide('tooltip_ratio_caixa_esc1'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($ratio_caixa_esc1_excepcio) echo '-'; else echo $ratio_caixa_esc1; ?></div></div>
					<?php } ?>
					<?php if(!empty($ratio_caixa_esc2)){ ?>
						<div id="div_esc2_rati9" class="bolla_grisa capa_flotant3 bolles_dreta" style="z-index:1; cursor:<?php echo (!$ratio_caixa_esc2_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_ratio_caixa_esc2; ?>px;" onMouseOver="<?php if (!$ratio_caixa_esc2_excepcio) { ?> javascript:show('tooltip_ratio_caixa_esc2'); <?php } ?>" onMouseOut="<?php if (!$ratio_caixa_esc2_excepcio) {  ?> javascript:hide('tooltip_ratio_caixa_esc2'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($ratio_caixa_esc2_excepcio) echo '-'; else echo $ratio_caixa_esc2; ?></div></div>
					<?php } ?>
					<?php if(!empty($ratio_caixa_esc3)){ ?>
						<div id="div_esc3_rati9" class="bolla_taronja2 capa_flotant4 bolles_dreta" style="z-index:1; cursor:<?php echo (!$ratio_caixa_esc3_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_ratio_caixa_esc3; ?>px;"  onMouseOver="<?php if (!$ratio_caixa_esc3_excepcio) { ?> javascript:show('tooltip_ratio_caixa_esc3'); <?php } ?>" onMouseOut="<?php if (!$ratio_caixa_esc3_excepcio) {  ?> javascript:hide('tooltip_ratio_caixa_esc3'); <?php } ?>" ><div class="tooltip_negatiu"><?php if ($ratio_caixa_esc3_excepcio) echo '-'; else echo $ratio_caixa_esc3; ?></div></div>
					<?php } ?>
				</div>
				<span id="def_ratio_caixa" class="definicions" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-right: 15px;margin-top:45px; width:390px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal;">
					<i>Relació entre l’efectiu i altres actius líquids equivalents i el passiu corrent</i>
				</span>
				<div class="capa_flotant0" id="tooltip_ratio_caixa" style="color:#444; position: absolute;z-index:0;margin-top:40px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #ffa101; border-radius: 0px;<?php echo (count($array_ratio_caixa)==3 ? "width:300px; margin-left: 40px;" : (count($array_ratio_caixa)==2 ? "width:215px; margin-left:80px; " : (count($array_ratio_caixa)==1 ? "width:155px;margin-left:100px; " : "width:95px;") )); ?> padding: 0px;">
					<table class="taula_dades" style="margin: 0px; font-size: 10px; width: 100%; margin-left: 8px;">
						<tr>
							<td width="10px;" style="padding: 2px;">
							<div class="bolla_taronja_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($ratio_caixa_esc0_excepcio) echo '-'; else echo $ratio_caixa_esc0; ?></td>
						<?php if (!empty($ratio_caixa_esc1)) { ?>
							<td width="10px;" >
							<div class="bolla_negre_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($ratio_caixa_esc1_excepcio) echo '-'; else echo $ratio_caixa_esc1; ?></td>
						<?php } ?>
						<?php if (!empty($ratio_caixa_esc2)) { ?>
							<td width="10px;" >
							<div class="bolla_grisa_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($ratio_caixa_esc2_excepcio) echo '-'; else echo $ratio_caixa_esc2; ?></td> 
						<?php } ?>
						<?php if (!empty($ratio_caixa_esc3)) { ?>
							<td width="10px;" >
							<div class="bolla_taronja2_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($ratio_caixa_esc3_excepcio) echo '-'; else echo $ratio_caixa_esc3; ?></td>

						<?php } ?>
						</tr>
					</table>
	  			</div>
				<div class="definicions" style="position: absolute; margin-top: 75px;">
					<table style="margin: 0">
						<tr>
							<td><img src="<?php echo $rati9_img; ?>"/></td>
							<td colspan="2" style="vertical-align: middle;"><?php echo $rati9_estat_ca; ?></td>
						</tr>
					</table>
					<table style="margin: 0">
						<tr>
							<td>
								<div class="<?php echo $rati9_esc; ?>" style="margin-left: 5px;"></div>
							</td>
							<?php if (count($rati9_array_esc)==1) { ?> 
							<td width="10">
								<div class="<?php echo $rati9_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<?php if (count($rati9_array_esc)==2) { ?>  
							<td>
								<div class="<?php echo $rati9_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati9_array_esc[1] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<?php if (count($rati9_array_esc)==3) { ?>  
							<td>
								<div class="<?php echo $rati9_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati9_array_esc[1] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati9_array_esc[2] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<td style="vertical-align: middle;"><?php echo $rati9_escenari_ca; ?></td>
						</tr>
					</table>
				</div>
			</td>
		</tr>
		<tr>
			<td colspan="3" style="height: 80px;"></td>
		</tr>
		<tr>
			<td class="text-dreta" style="width: 150px; vertical-align: top;" onMouseOver="javascript:show('def_test_acid');" onMouseOut="javascript:hide('def_test_acid');">Test àcid</td>
			<td style="width: 15px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 0% 1%; cursor: help; " onMouseOver="javascript:show('def_test_acid');" onMouseOut="javascript:hide('def_test_acid');"></td>
			<td style="width: 400px; height: 190px; background: url('img/fons_taula_detall.png') top no-repeat;">
				<div style="position: relative; margin-top: 10px;" id="rati10">
					<div id="div_esc0_rati10" class="bolla_taronja capa_flotant1" style="z-index:1; cursor:pointer;"><div class="tooltip_positiu" onMouseOver="<?php if (count($array_test_acid)>0) { ?>javascript:show('tooltip_test_acid');<?php } ?>" onMouseOut="<?php if (count($array_test_acid)>0) { ?>javascript:hide('tooltip_test_acid');<?php } ?>" ><?php if ($test_acid_esc0_excepcio) echo '-'; else echo $test_acid_esc0; ?></div></div>
					<?php 
					if(!empty($test_acid_esc1)){ 
					?>
						<div id="div_esc1_rati10" class="bolla_negre capa_flotant2" style="z-index:1; cursor:<?php echo (!$test_acid_esc1_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_test_acid_esc1; ?>px;" onMouseOver="<?php if (!$test_acid_esc1_excepcio) { ?> javascript:show('tooltip_test_acid_esc1'); <?php } ?>" onMouseOut="<?php if (!$test_acid_esc1_excepcio) {  ?> javascript:hide('tooltip_test_acid_esc1'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($test_acid_esc1_excepcio) echo '-'; else echo $test_acid_esc1; ?></div></div>
					<?php } ?>
					<?php if(!empty($test_acid_esc2)){ ?>
						<div id="div_esc2_rati10" class="bolla_grisa capa_flotant3 bolles_dreta" style="z-index:1; cursor:<?php echo (!$test_acid_esc2_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_test_acid_esc2; ?>px;" onMouseOver="<?php if (!$test_acid_esc2_excepcio) { ?> javascript:show('tooltip_test_acid_esc2'); <?php } ?>" onMouseOut="<?php if (!$test_acid_esc2_excepcio) {  ?> javascript:hide('tooltip_test_acid_esc2'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($test_acid_esc2_excepcio) echo '-'; else echo $test_acid_esc2; ?></div></div>
					<?php } ?>
					<?php if(!empty($test_acid_esc3)){ ?>
						<div id="div_esc3_rati10" class="bolla_taronja2 capa_flotant4 bolles_dreta" style="z-index:1; cursor:<?php echo (!$test_acid_esc3_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_test_acid_esc3; ?>px;"  onMouseOver="<?php if (!$test_acid_esc3_excepcio) { ?> javascript:show('tooltip_test_acid_esc3'); <?php } ?>" onMouseOut="<?php if (!$test_acid_esc3_excepcio) {  ?> javascript:hide('tooltip_test_acid_esc3'); <?php } ?>" ><div class="tooltip_negatiu"><?php if ($test_acid_esc3_excepcio) echo '-'; else echo $test_acid_esc3; ?></div></div>
					<?php } ?>
				</div>
				<span id="def_test_acid" class="definicions" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-right: 15px;margin-top:45px; width:390px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal;">
					<i>Relació entre l’actiu corrent, excepte existències, i el passiu corrent</i>
				</span>
				<div class="capa_flotant0"  id="tooltip_test_acid" style="color:#444; position: absolute;z-index:0;margin-top:40px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #ffa101; border-radius: 0px;<?php echo (count($array_test_acid)==3 ? "width:275px; margin-left: 50px;" : (count($array_test_acid)==2 ? "width:215px; margin-left: 90px; " : (count($array_test_acid)==1 ? "width:155px;margin-left:110px; " : "width:70px;") )); ?> padding: 0px;">
					<table class="taula_dades" style="margin: 0px; font-size: 10px; width: 100%; margin-left: 8px;">
						<tr>
							<td width="10px;" style="padding: 2px;">
							<div class="bolla_taronja_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($test_acid_esc0_excepcio) echo '-'; else echo $test_acid_esc0; ?></td>
						<?php if (!empty($test_acid_esc1)) { ?>
							<td width="10px;" >
							<div class="bolla_negre_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($test_acid_esc1_excepcio) echo '-'; else echo $test_acid_esc1; ?></td>
						<?php } ?>
						<?php if (!empty($test_acid_esc2)) { ?>
							<td width="10px;" >
							<div class="bolla_grisa_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($test_acid_esc2_excepcio) echo '-'; else echo $test_acid_esc2; ?></td> 
						<?php } ?>
						<?php if (!empty($test_acid_esc3)) { ?>
							<td width="10px;" >
							<div class="bolla_taronja2_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($test_acid_esc3_excepcio) echo '-'; else echo $test_acid_esc3; ?></td>

						<?php } ?>
						</tr>
					</table>
	  			</div>
				<div class="definicions" style="position: absolute; margin-top: 85px;">
					<table style="margin: 0">
						<tr>
							<td><img src="<?php echo $rati10_img; ?>"/></td>
							<td colspan="2" style="vertical-align: middle;"><?php echo $rati10_estat_ca; ?></td>
						</tr>
					</table>
					<table style="margin: 0">
						<tr>
							<td>
								<div class="<?php echo $rati10_esc; ?>" style="margin-left: 5px;"></div>
							</td>
							<?php if (count($rati10_array_esc)==1) { ?> 
							<td width="10">
								<div class="<?php echo $rati10_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<?php if (count($rati10_array_esc)==2) { ?>  
							<td>
								<div class="<?php echo $rati10_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati10_array_esc[1] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<?php if (count($rati10_array_esc)==3) { ?>  
							<td>
								<div class="<?php echo $rati10_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati10_array_esc[1] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati10_array_esc[2] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<td style="vertical-align: middle;"><?php echo $rati10_escenari_ca; ?></td>
						</tr>
					</table>
				</div>
			</td>
		</tr>
		<tr>
			<td colspan="3" style="height: 80px;"></td>
		</tr>
		<tr>
			<td class="text-dreta" style="width: 150px; vertical-align: top;" onMouseOver="javascript:show('def_mitja_cobra');" onMouseOut="javascript:hide('def_mitja_cobra');">Període mitjà de cobrament</td>
			<td style="width: 15px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 0% 1%; cursor: help; " onMouseOver="javascript:show('def_mitja_cobra');" onMouseOut="javascript:hide('def_mitja_cobra');"></td>
			<td style="width: 400px; height: 190px; background: url('img/fons_taula_detall.png') top no-repeat;">
				<div style="position: relative; margin-top: 10px;" id="rati11">
					<div id="div_esc0_rati11" class="bolla_taronja capa_flotant1" style="z-index:1; cursor:pointer;"><div class="tooltip_positiu" onMouseOver="<?php if (count($array_mitja_cobra)>0) { ?>javascript:show('tooltip_mitja_cobra');<?php } ?>" onMouseOut="<?php if (count($array_mitja_cobra)>0) { ?>javascript:hide('tooltip_mitja_cobra');<?php } ?>" ><?php if ($mitja_cobra_esc0_excepcio) echo '-'; else echo $mitja_cobra_esc0; ?></div></div>
					<?php 
					if(!empty($mitja_cobra_esc1)){ 
					?>
						<div id="div_esc1_rati11" class="bolla_negre capa_flotant2" style="z-index:1; cursor:<?php echo (!$mitja_cobra_esc1_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_mitja_cobra_esc1; ?>px;" onMouseOver="<?php if (!$mitja_cobra_esc1_excepcio) { ?> javascript:show('tooltip_mitja_cobra_esc1'); <?php } ?>" onMouseOut="<?php if (!$mitja_cobra_esc1_excepcio) {  ?> javascript:hide('tooltip_mitja_cobra_esc1'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($mitja_cobra_esc1_excepcio) echo '-'; else echo $mitja_cobra_esc1; ?></div></div>
					<?php } ?>
					<?php if(!empty($mitja_cobra_esc2)){ ?>
						<div id="div_esc2_rati11" class="bolla_grisa capa_flotant3 bolles_dreta" style="z-index:1; cursor:<?php echo (!$mitja_cobra_esc2_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_mitja_cobra_esc2; ?>px;" onMouseOver="<?php if (!$mitja_cobra_esc2_excepcio) { ?> javascript:show('tooltip_mitja_cobra_esc2'); <?php } ?>" onMouseOut="<?php if (!$mitja_cobra_esc2_excepcio) {  ?> javascript:hide('tooltip_mitja_cobra_esc2'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($mitja_cobra_esc2_excepcio) echo '-'; else echo $mitja_cobra_esc2; ?></div></div>
					<?php } ?>
					<?php if(!empty($mitja_cobra_esc3)){ ?>
						<div id="div_esc3_rati11" class="bolla_taronja2 capa_flotant4 bolles_dreta" style="z-index:1; cursor:<?php echo (!$mitja_cobra_esc3_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_mitja_cobra_esc3; ?>px;"  onMouseOver="<?php if (!$mitja_cobra_esc3_excepcio) { ?> javascript:show('tooltip_mitja_cobra_esc3'); <?php } ?>" onMouseOut="<?php if (!$mitja_cobra_esc3_excepcio) {  ?> javascript:hide('tooltip_mitja_cobra_esc3'); <?php } ?>" ><div class="tooltip_negatiu"><?php if ($mitja_cobra_esc3_excepcio) echo '-'; else echo $mitja_cobra_esc3; ?></div></div>
					<?php } ?>
				</div>
				<span id="def_mitja_cobra" class="definicions" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-right: 15px;margin-top:45px; width:390px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal;">
					<i>Dies de facturació necessaris per finançar el deute comercial i altres comptes a cobrar</i>
				</span>
				<div class="capa_flotant0"  id="tooltip_mitja_cobra" style="color:#444; position: absolute;z-index:0;margin-top:40px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #ffa101; border-radius: 0px;<?php echo (count($array_mitja_cobra)==3 ? "width:300px; margin-left: 40px;" : (count($array_mitja_cobra)==2 ? "width:215px; margin-left:80px; " : (count($array_mitja_cobra)==1 ? "width:155px;margin-left:100px; " : "width:95px;") )); ?> padding: 0px;">
					<table class="taula_dades" style="margin: 0px; font-size: 10px; width: 100%; margin-left: 8px;">
						<tr>
							<td width="10px;" style="padding: 2px;">
							<div class="bolla_taronja_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($mitja_cobra_esc0_excepcio) echo '-'; else echo $mitja_cobra_esc0; ?></td>
						<?php if (!empty($mitja_cobra_esc1)) { ?>
							<td width="10px;" >
							<div class="bolla_negre_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($mitja_cobra_esc1_excepcio) echo '-'; else echo $mitja_cobra_esc1; ?></td>
						<?php } ?>
						<?php if (!empty($mitja_cobra_esc2)) { ?>
							<td width="10px;" >
							<div class="bolla_grisa_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($mitja_cobra_esc2_excepcio) echo '-'; else echo $mitja_cobra_esc2; ?></td> 
						<?php } ?>
						<?php if (!empty($mitja_cobra_esc3)) { ?>
							<td width="10px;" >
							<div class="bolla_taronja2_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($mitja_cobra_esc3_excepcio) echo '-'; else echo $mitja_cobra_esc3; ?></td>

						<?php } ?>
						</tr>
					</table>
	  			</div>
				<div class="definicions" style="position: absolute; margin-top: 85px;">
					<table style="margin: 0">
						<tr>
							<td><img src="<?php echo $rati11_img; ?>"/></td>
							<td colspan="2" style="vertical-align: middle;"><?php echo $rati11_estat_ca; ?></td>
						</tr>
					</table>
					<table style="margin: 0">
						<tr>
							<td>
								<div class="<?php echo $rati11_esc; ?>" style="margin-left: 5px;"></div>
							</td>
							<?php if (count($rati11_array_esc)==1) { ?> 
							<td width="10">
								<div class="<?php echo $rati11_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<?php if (count($rati11_array_esc)==2) { ?>  
							<td>
								<div class="<?php echo $rati11_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati11_array_esc[1] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<?php if (count($rati11_array_esc)==3) { ?>  
							<td>
								<div class="<?php echo $rati11_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati11_array_esc[1] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati11_array_esc[2] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<td style="vertical-align: middle;"><?php echo $rati11_escenari_ca; ?></td>
						</tr>
					</table>
				</div>
			</td>
		</tr>
		<tr>
			<td colspan="3" style="height: 80px;"></td>
		</tr>
		<tr>
			<td class="text-dreta" style="width: 150px; vertical-align: top;" onMouseOver="javascript:show('def_liquiditat');" onMouseOut="javascript:hide('def_liquiditat');">Liquiditat</td>
			<td style="width: 15px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 0% 1%; cursor: help; " onMouseOver="javascript:show('def_liquiditat');" onMouseOut="javascript:hide('def_liquiditat');"></td>
			<td style="width: 400px; height: 190px; background: url('img/fons_taula_detall.png') top no-repeat;">
				<div style="position: relative; margin-top: 10px;" id="rati12">
					<div id="div_esc0_rati12" class="bolla_taronja capa_flotant1" style="z-index:1; cursor:pointer;"><div class="tooltip_positiu" onMouseOver="<?php if (count($array_liquiditat)>0) { ?>javascript:show('tooltip_liquiditat');<?php } ?>" onMouseOut="<?php if (count($array_liquiditat)>0) { ?>javascript:hide('tooltip_liquiditat');<?php } ?>" ><?php if ($liquiditat_esc0_excepcio) echo '-'; else echo $liquiditat_esc0; ?></div></div>
					<?php 
					if(!empty($liquiditat_esc1)){ 
					?>
						<div id="div_esc1_rati12" class="bolla_negre capa_flotant2" style="z-index:1; cursor:<?php echo (!$liquiditat_esc1_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_liquiditat_esc1; ?>px;" onMouseOver="<?php if (!$liquiditat_esc1_excepcio) { ?> javascript:show('tooltip_liquiditat_esc1'); <?php } ?>" onMouseOut="<?php if (!$liquiditat_esc1_excepcio) {  ?> javascript:hide('tooltip_liquiditat_esc1'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($liquiditat_esc1_excepcio) echo '-'; else echo $liquiditat_esc1; ?></div></div>
					<?php } ?>
					<?php if(!empty($liquiditat_esc2)){ ?>
						<div id="div_esc2_rati12" class="bolla_grisa capa_flotant3 bolles_dreta" style="z-index:1; cursor:<?php echo (!$liquiditat_esc2_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_liquiditat_esc2; ?>px;" onMouseOver="<?php if (!$liquiditat_esc2_excepcio) { ?> javascript:show('tooltip_liquiditat_esc2'); <?php } ?>" onMouseOut="<?php if (!$liquiditat_esc2_excepcio) {  ?> javascript:hide('tooltip_liquiditat_esc2'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($liquiditat_esc2_excepcio) echo '-'; else echo $liquiditat_esc2; ?></div></div>
					<?php } ?>
					<?php if(!empty($liquiditat_esc3)){ ?>
						<div id="div_esc3_rati12" class="bolla_taronja2 capa_flotant4 bolles_dreta" style="z-index:1; cursor:<?php echo (!$liquiditat_esc3_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_liquiditat_esc3; ?>px;"  onMouseOver="<?php if (!$liquiditat_esc3_excepcio) { ?> javascript:show('tooltip_liquiditat_esc3'); <?php } ?>" onMouseOut="<?php if (!$liquiditat_esc3_excepcio) {  ?> javascript:hide('tooltip_liquiditat_esc3'); <?php } ?>" ><div class="tooltip_negatiu"><?php if ($liquiditat_esc3_excepcio) echo '-'; else echo $liquiditat_esc3; ?></div></div>
					<?php } ?>
				</div>
				<span id="def_liquiditat" class="definicions" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-right: 15px;margin-top:45px; width:390px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal;">
					<i>Relació entre l’actiu corrent i el passiu corrent</i>
				</span>
				<div class="capa_flotant0"  id="tooltip_liquiditat" style="color:#444; position: absolute;z-index:0;margin-top:40px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #ffa101; border-radius: 0px;<?php echo (count($array_liquiditat)==3 ? "width:300px; margin-left: 40px;" : (count($array_liquiditat)==2 ? "width:215px; margin-left:80px; " : (count($array_liquiditat)==1 ? "width:155px;margin-left:100px; " : "width:95px;") )); ?> padding: 0px;">
					<table class="taula_dades" style="margin: 0px; font-size: 10px; width: 100%; margin-left: 8px;">
						<tr>
							<td width="10px;" style="padding: 2px;">
							<div class="bolla_taronja_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($liquiditat_esc0_excepcio) echo '-'; else echo $liquiditat_esc0; ?></td>
						<?php if (!empty($liquiditat_esc1)) { ?>
							<td width="10px;" >
							<div class="bolla_negre_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($liquiditat_esc1_excepcio) echo '-'; else echo $liquiditat_esc1; ?></td>
						<?php } ?>
						<?php if (!empty($liquiditat_esc2)) { ?>
							<td width="10px;" >
							<div class="bolla_grisa_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($liquiditat_esc2_excepcio) echo '-'; else echo $liquiditat_esc2; ?></td> 
						<?php } ?>
						<?php if (!empty($liquiditat_esc3)) { ?>
							<td width="10px;" >
							<div class="bolla_taronja2_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($liquiditat_esc3_excepcio) echo '-'; else echo $liquiditat_esc3; ?></td>

						<?php } ?>
						</tr>
					</table>
	  			</div>
				<div class="definicions" style="position: absolute; margin-top: 85px;">
					<table style="margin: 0">
						<tr>
							<td><img src="<?php echo $rati12_img; ?>"/></td>
							<td colspan="2" style="vertical-align: middle;"><?php echo $rati12_estat_ca; ?></td>
						</tr>
					</table>
					<table style="margin: 0">
						<tr>
							<td>
								<div class="<?php echo $rati12_esc; ?>" style="margin-left: 5px;"></div>
							</td>
							<?php if (count($rati12_array_esc)==1) { ?> 
							<td width="10">
								<div class="<?php echo $rati12_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<?php if (count($rati12_array_esc)==2) { ?>  
							<td>
								<div class="<?php echo $rati12_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati12_array_esc[1] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<?php if (count($rati12_array_esc)==3) { ?>  
							<td>
								<div class="<?php echo $rati12_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati12_array_esc[1] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati12_array_esc[2] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<td style="vertical-align: middle;"><?php echo $rati12_escenari_ca; ?></td>
						</tr>
					</table>
				</div>
			</td>
		</tr>
	</table>
	
	
	<table class="taula_detall" id="taula_subseccio4" style="display:<?php echo $subseccio4; ?>">
		<tr>
			<td class="text-dreta" style="width: 150px; vertical-align: top;" onMouseOver="javascript:show('def_rati_deute');" onMouseOut="javascript:hide('def_rati_deute');">Ràtio deute/capital</td>
			<td style="width: 15px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 0% 1%; cursor: help; " onMouseOver="javascript:show('def_rati_deute');" onMouseOut="javascript:hide('def_rati_deute');"></td>
			<td style="width: 400px; height: 190px; background: url('img/fons_taula_detall.png') top no-repeat;">
				<div style="position: relative; margin-top: 10px;" id="rati13">
					<div id="div_esc0_rati13" class="bolla_taronja capa_flotant1" style="z-index:1; cursor:pointer;"><div class="tooltip_positiu" onMouseOver="<?php if (count($array_rati_deute)>0) { ?>javascript:show('tooltip_rati_deute');<?php } ?>" onMouseOut="<?php if (count($array_rati_deute)>0) { ?>javascript:hide('tooltip_rati_deute');<?php } ?>" ><?php if ($rati_deute_esc0_excepcio) echo '-'; else echo $rati_deute_esc0; ?></div></div>
					<?php 
					if(!empty($rati_deute_esc1)){ 
					?>
						<div id="div_esc1_rati13" class="bolla_negre capa_flotant2" style="z-index:1; cursor:<?php echo (!$rati_deute_esc1_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_rati_deute_esc1; ?>px;" onMouseOver="<?php if (!$rati_deute_esc1_excepcio) { ?> javascript:show('tooltip_rati_deute_esc1'); <?php } ?>" onMouseOut="<?php if (!$rati_deute_esc1_excepcio) {  ?> javascript:hide('tooltip_rati_deute_esc1'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($rati_deute_esc1_excepcio) echo '-'; else echo $rati_deute_esc1; ?></div></div>
					<?php } ?>
					<?php if(!empty($rati_deute_esc2)){ ?>
						<div id="div_esc2_rati13" class="bolla_grisa capa_flotant3 bolles_dreta" style="z-index:1; cursor:<?php echo (!$rati_deute_esc2_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_rati_deute_esc2; ?>px;" onMouseOver="<?php if (!$rati_deute_esc2_excepcio) { ?> javascript:show('tooltip_rati_deute_esc2'); <?php } ?>" onMouseOut="<?php if (!$rati_deute_esc2_excepcio) {  ?> javascript:hide('tooltip_rati_deute_esc2'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($rati_deute_esc2_excepcio) echo '-'; else echo $rati_deute_esc2; ?></div></div>
					<?php } ?>
					<?php if(!empty($rati_deute_esc3)){ ?>
						<div id="div_esc3_rati13" class="bolla_taronja2 capa_flotant4 bolles_dreta" style="z-index:1; cursor:<?php echo (!$rati_deute_esc3_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_rati_deute_esc3; ?>px;"  onMouseOver="<?php if (!$rati_deute_esc3_excepcio) { ?> javascript:show('tooltip_rati_deute_esc3'); <?php } ?>" onMouseOut="<?php if (!$rati_deute_esc3_excepcio) {  ?> javascript:hide('tooltip_rati_deute_esc3'); <?php } ?>" ><div class="tooltip_negatiu"><?php if ($rati_deute_esc3_excepcio) echo '-'; else echo $rati_deute_esc3; ?></div></div>
					<?php } ?>
				</div>
				<span id="def_rati_deute" class="definicions" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-right: 15px;margin-top:45px; width:390px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal;">
					<i>Pes relatiu del passiu corrent i no corrent sobre l’estructura del passiu total</i>
				</span>
				<div class="capa_flotant0" id="tooltip_rati_deute" style="color:#444; position: absolute;z-index:0;margin-top:40px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #ffa101; border-radius: 0px;<?php echo (count($array_rati_deute)==3 ? "width:300px; margin-left: 40px;" : (count($array_rati_deute)==2 ? "width:215px; margin-left:80px; " : (count($array_rati_deute)==1 ? "width:155px;margin-left:100px; " : "width:95px;") )); ?> padding: 0px;">
					<table class="taula_dades" style="margin: 0px; font-size: 10px; width: 100%; margin-left: 8px;">
						<tr>
							<td width="10px;" style="padding: 2px;">
							<div class="bolla_taronja_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($rati_deute_esc0_excepcio) echo '-'; else echo $rati_deute_esc0; ?></td>
						<?php if (!empty($rati_deute_esc1)) { ?>
							<td width="10px;" >
							<div class="bolla_negre_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($rati_deute_esc1_excepcio) echo '-'; else echo $rati_deute_esc1; ?></td>
						<?php } ?>
						<?php if (!empty($rati_deute_esc2)) { ?>
							<td width="10px;" >
							<div class="bolla_grisa_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($rati_deute_esc2_excepcio) echo '-'; else echo $rati_deute_esc2; ?></td> 
						<?php } ?>
						<?php if (!empty($rati_deute_esc3)) { ?>
							<td width="10px;" >
							<div class="bolla_taronja2_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($rati_deute_esc3_excepcio) echo '-'; else echo $rati_deute_esc3; ?></td>

						<?php } ?>
						</tr>
					</table>
	  			</div>
				<div class="definicions" style="position: absolute; margin-top: 75px;">
					<table style="margin: 0">
						<tr>
							<td><img src="<?php echo $rati13_img; ?>"/></td>
							<td colspan="2" style="vertical-align: middle;"><?php echo $rati13_estat_ca; ?></td>
						</tr>
					</table>
					<table style="margin: 0">
						<tr>
							<td>
								<div class="<?php echo $rati13_esc; ?>" style="margin-left: 5px;"></div>
							</td>
							<?php if (count($rati13_array_esc)==1) { ?> 
							<td width="10">
								<div class="<?php echo $rati13_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<?php if (count($rati13_array_esc)==2) { ?>  
							<td>
								<div class="<?php echo $rati13_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati13_array_esc[1] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<?php if (count($rati13_array_esc)==3) { ?>  
							<td>
								<div class="<?php echo $rati13_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati13_array_esc[1] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati13_array_esc[2] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<td style="vertical-align: middle;"><?php echo $rati13_escenari_ca; ?></td>
						</tr>
					</table>
				</div>
			</td>
		</tr>
		<tr>
			<td colspan="3" style="height: 80px;"></td>
		</tr>
		<tr>
			<td class="text-dreta" style="width: 150px; vertical-align: top;" onMouseOver="javascript:show('def_cobertura_inter');" onMouseOut="javascript:hide('def_cobertura_inter');">Cobertura d’interessos</td>
			<td style="width: 15px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 0% 1%; cursor: help; " onMouseOver="javascript:show('def_cobertura_inter');" onMouseOut="javascript:hide('def_cobertura_inter');"></td>
			<td style="width: 400px; height: 190px; background: url('img/fons_taula_detall.png') top no-repeat;">
				<div style="position: relative; margin-top: 10px;" id="rati14">
					<div id="div_esc0_rati14" class="bolla_taronja capa_flotant1" style="z-index:1; cursor:pointer;"><div class="tooltip_positiu" onMouseOver="<?php if (count($array_cobertura_inter)>0) { ?>javascript:show('tooltip_cobertura_inter');<?php } ?>" onMouseOut="<?php if (count($array_cobertura_inter)>0) { ?>javascript:hide('tooltip_cobertura_inter');<?php } ?>" ><?php if ($cobertura_inter_esc0_excepcio) echo '-'; else echo $cobertura_inter_esc0; ?></div></div>
					<?php 
					if(!empty($cobertura_inter_esc1)){ 
					?>
						<div id="div_esc1_rati14" class="bolla_negre capa_flotant2" style="z-index:1; cursor:<?php echo (!$cobertura_inter_esc1_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_cobertura_inter_esc1; ?>px;" onMouseOver="<?php if (!$cobertura_inter_esc1_excepcio) { ?> javascript:show('tooltip_cobertura_inter_esc1'); <?php } ?>" onMouseOut="<?php if (!$cobertura_inter_esc1_excepcio) {  ?> javascript:hide('tooltip_cobertura_inter_esc1'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($cobertura_inter_esc1_excepcio) echo '-'; else echo $cobertura_inter_esc1; ?></div></div>
					<?php } ?>
					<?php if(!empty($cobertura_inter_esc2)){ ?>
						<div id="div_esc2_rati14" class="bolla_grisa capa_flotant3 bolles_dreta" style="z-index:1; cursor:<?php echo (!$cobertura_inter_esc2_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_cobertura_inter_esc2; ?>px;" onMouseOver="<?php if (!$cobertura_inter_esc2_excepcio) { ?> javascript:show('tooltip_cobertura_inter_esc2'); <?php } ?>" onMouseOut="<?php if (!$cobertura_inter_esc2_excepcio) {  ?> javascript:hide('tooltip_cobertura_inter_esc2'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($cobertura_inter_esc2_excepcio) echo '-'; else echo $cobertura_inter_esc2; ?></div></div>
					<?php } ?>
					<?php if(!empty($cobertura_inter_esc3)){ ?>
						<div id="div_esc3_rati14" class="bolla_taronja2 capa_flotant4 bolles_dreta" style="z-index:1; cursor:<?php echo (!$cobertura_inter_esc3_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_cobertura_inter_esc3; ?>px;"  onMouseOver="<?php if (!$cobertura_inter_esc3_excepcio) { ?> javascript:show('tooltip_cobertura_inter_esc3'); <?php } ?>" onMouseOut="<?php if (!$cobertura_inter_esc3_excepcio) {  ?> javascript:hide('tooltip_cobertura_inter_esc3'); <?php } ?>" ><div class="tooltip_negatiu"><?php if ($cobertura_inter_esc3_excepcio) echo '-'; else echo $cobertura_inter_esc3; ?></div></div>
					<?php } ?>
				</div>
				<span id="def_cobertura_inter" class="definicions" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-right: 15px;margin-top:45px; width:390px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal;">
					<i>Relació entre els resultats ordinaris abans d’impostos i interessos i les despeses financeres</i>
				</span>
				<div class="capa_flotant0"  id="tooltip_cobertura_inter" style="color:#444; position: absolute;z-index:0;margin-top:40px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #ffa101; border-radius: 0px;<?php echo (count($array_cobertura_inter)==3 ? "width:275px; margin-left: 50px;" : (count($array_cobertura_inter)==2 ? "width:215px; margin-left: 90px; " : (count($array_cobertura_inter)==1 ? "width:155px;margin-left:110px; " : "width:70px;") )); ?> padding: 0px;">
					<table class="taula_dades" style="margin: 0px; font-size: 10px; width: 100%; margin-left: 8px;">
						<tr>
							<td width="10px;" style="padding: 2px;">
							<div class="bolla_taronja_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($cobertura_inter_esc0_excepcio) echo '-'; else echo $cobertura_inter_esc0; ?></td>
						<?php if (!empty($cobertura_inter_esc1)) { ?>
							<td width="10px;" >
							<div class="bolla_negre_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($cobertura_inter_esc1_excepcio) echo '-'; else echo $cobertura_inter_esc1; ?></td>
						<?php } ?>
						<?php if (!empty($cobertura_inter_esc2)) { ?>
							<td width="10px;" >
							<div class="bolla_grisa_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($cobertura_inter_esc2_excepcio) echo '-'; else echo $cobertura_inter_esc2; ?></td> 
						<?php } ?>
						<?php if (!empty($cobertura_inter_esc3)) { ?>
							<td width="10px;" >
							<div class="bolla_taronja2_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($cobertura_inter_esc3_excepcio) echo '-'; else echo $cobertura_inter_esc3; ?></td>

						<?php } ?>
						</tr>
					</table>
	  			</div>
				<div class="definicions" style="position: absolute; margin-top: 85px;">
					<table style="margin: 0">
						<tr>
							<td><img src="<?php echo $rati14_img; ?>"/></td>
							<td colspan="2" style="vertical-align: middle;"><?php echo $rati14_estat_ca; ?></td>
						</tr>
					</table>
					<table style="margin: 0">
						<tr>
							<td>
								<div class="<?php echo $rati14_esc; ?>" style="margin-left: 5px;"></div>
							</td>
							<?php if (count($rati14_array_esc)==1) { ?> 
							<td width="10">
								<div class="<?php echo $rati14_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<?php if (count($rati14_array_esc)==2) { ?>  
							<td>
								<div class="<?php echo $rati14_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati14_array_esc[1] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<?php if (count($rati14_array_esc)==3) { ?>  
							<td>
								<div class="<?php echo $rati14_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati14_array_esc[1] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati14_array_esc[2] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<td style="vertical-align: middle;"><?php echo $rati14_escenari_ca; ?></td>
						</tr>
					</table>
				</div>
			</td>
		</tr>
		<tr>
			<td colspan="3" style="height: 80px;"></td>
		</tr>
		<tr>
			<td class="text-dreta" style="width: 150px; vertical-align: top;" onMouseOver="javascript:show('def_cobertura_deuta');" onMouseOut="javascript:hide('def_cobertura_deuta');">Cobertura del deute</td>
			<td style="width: 15px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 0% 1%; cursor: help; " onMouseOver="javascript:show('def_cobertura_deuta');" onMouseOut="javascript:hide('def_cobertura_deuta');"></td>
			<td style="width: 400px; height: 190px; background: url('img/fons_taula_detall.png') top no-repeat;">
				<div style="position: relative; margin-top: 10px;" id="rati15">
					<div id="div_esc0_rati15" class="bolla_taronja capa_flotant1" style="z-index:1; cursor:pointer;"><div class="tooltip_positiu" onMouseOver="<?php if (count($array_cobertura_deuta)>0) { ?>javascript:show('tooltip_cobertura_deuta');<?php } ?>" onMouseOut="<?php if (count($array_cobertura_deuta)>0) { ?>javascript:hide('tooltip_cobertura_deuta');<?php } ?>" ><?php if ($cobertura_deuta_esc0_excepcio) echo '-'; else echo $cobertura_deuta_esc0; ?></div></div>
					<?php 
					if(!empty($cobertura_deuta_esc1)){ 
					?>
						<div id="div_esc1_rati15" class="bolla_negre capa_flotant2" style="z-index:1; cursor:<?php echo (!$cobertura_deuta_esc1_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_cobertura_deuta_esc1; ?>px;" onMouseOver="<?php if (!$cobertura_deuta_esc1_excepcio) { ?> javascript:show('tooltip_cobertura_deuta_esc1'); <?php } ?>" onMouseOut="<?php if (!$cobertura_deuta_esc1_excepcio) {  ?> javascript:hide('tooltip_cobertura_deuta_esc1'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($cobertura_deuta_esc1_excepcio) echo '-'; else echo $cobertura_deuta_esc1; ?></div></div>
					<?php } ?>
					<?php if(!empty($cobertura_deuta_esc2)){ ?>
						<div id="div_esc2_rati15" class="bolla_grisa capa_flotant3 bolles_dreta" style="z-index:1; cursor:<?php echo (!$cobertura_deuta_esc2_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_cobertura_deuta_esc2; ?>px;" onMouseOver="<?php if (!$cobertura_deuta_esc2_excepcio) { ?> javascript:show('tooltip_cobertura_deuta_esc2'); <?php } ?>" onMouseOut="<?php if (!$cobertura_deuta_esc2_excepcio) {  ?> javascript:hide('tooltip_cobertura_deuta_esc2'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($cobertura_deuta_esc2_excepcio) echo '-'; else echo $cobertura_deuta_esc2; ?></div></div>
					<?php } ?>
					<?php if(!empty($cobertura_deuta_esc3)){ ?>
						<div id="div_esc3_rati15" class="bolla_taronja2 capa_flotant4 bolles_dreta" style="z-index:1; cursor:<?php echo (!$cobertura_deuta_esc3_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_cobertura_deuta_esc3; ?>px;"  onMouseOver="<?php if (!$cobertura_deuta_esc3_excepcio) { ?> javascript:show('tooltip_cobertura_deuta_esc3'); <?php } ?>" onMouseOut="<?php if (!$cobertura_deuta_esc3_excepcio) {  ?> javascript:hide('tooltip_cobertura_deuta_esc3'); <?php } ?>" ><div class="tooltip_negatiu"><?php if ($cobertura_deuta_esc3_excepcio) echo '-'; else echo $cobertura_deuta_esc3; ?></div></div>
					<?php } ?>
				</div>
				<span id="def_cobertura_deuta" class="definicions" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-right: 15px;margin-top:45px; width:390px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal;">
					<i>Relació entre el deute ordinari total i els recursos líquids generats</i>
				</span>
				<div class="capa_flotant0"  id="tooltip_cobertura_deuta" style="color:#444; position: absolute;z-index:0;margin-top:40px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #ffa101; border-radius: 0px;<?php echo (count($array_cobertura_deuta)==3 ? "width:300px; margin-left: 40px;" : (count($array_cobertura_deuta)==2 ? "width:215px; margin-left:80px; " : (count($array_cobertura_deuta)==1 ? "width:155px;margin-left:100px; " : "width:95px;") )); ?> padding: 0px;">
					<table class="taula_dades" style="margin: 0px; font-size: 10px; width: 100%; margin-left: 8px;">
						<tr>
							<td width="10px;" style="padding: 2px;">
							<div class="bolla_taronja_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($cobertura_deuta_esc0_excepcio) echo '-'; else echo $cobertura_deuta_esc0; ?></td>
						<?php if (!empty($cobertura_deuta_esc1)) { ?>
							<td width="10px;" >
							<div class="bolla_negre_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($cobertura_deuta_esc1_excepcio) echo '-'; else echo $cobertura_deuta_esc1; ?></td>
						<?php } ?>
						<?php if (!empty($cobertura_deuta_esc2)) { ?>
							<td width="10px;" >
							<div class="bolla_grisa_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($cobertura_deuta_esc2_excepcio) echo '-'; else echo $cobertura_deuta_esc2; ?></td> 
						<?php } ?>
						<?php if (!empty($cobertura_deuta_esc3)) { ?>
							<td width="10px;" >
							<div class="bolla_taronja2_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($cobertura_deuta_esc3_excepcio) echo '-'; else echo $cobertura_deuta_esc3; ?></td>

						<?php } ?>
						</tr>
					</table>
	  			</div>
				<div class="definicions" style="position: absolute; margin-top: 85px;">
					<table style="margin: 0">
						<tr>
							<td><img src="<?php echo $rati15_img; ?>"/></td>
							<td colspan="2" style="vertical-align: middle;"><?php echo $rati15_estat_ca; ?></td>
						</tr>
					</table>
					<table style="margin: 0">
						<tr>
							<td>
								<div class="<?php echo $rati15_esc; ?>" style="margin-left: 5px;"></div>
							</td>
							<?php if (count($rati15_array_esc)==1) { ?> 
							<td width="10">
								<div class="<?php echo $rati15_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<?php if (count($rati15_array_esc)==2) { ?>  
							<td>
								<div class="<?php echo $rati15_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati15_array_esc[1] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<?php if (count($rati15_array_esc)==3) { ?>  
							<td>
								<div class="<?php echo $rati15_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati15_array_esc[1] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati15_array_esc[2] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<td style="vertical-align: middle;"><?php echo $rati15_escenari_ca; ?></td>
						</tr>
					</table>
				</div>
			</td>
		</tr>
		<tr>
			<td colspan="3" style="height: 80px;"></td>
		</tr>
		<tr>
			<td class="text-dreta" style="width: 150px; vertical-align: top;" onMouseOver="javascript:show('def_solvencia');" onMouseOut="javascript:hide('def_solvencia');">Solvència</td>
			<td style="width: 15px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 0% 1%; cursor: help; " onMouseOver="javascript:show('def_solvencia');" onMouseOut="javascript:hide('def_solvencia');"></td>
			<td style="width: 400px; height: 190px; background: url('img/fons_taula_detall.png') top no-repeat;">
				<div style="position: relative; margin-top: 10px;" id="rati16">
					<div id="div_esc0_rati16" class="bolla_taronja capa_flotant1" style="z-index:1; cursor:pointer;"><div class="tooltip_positiu" onMouseOver="<?php if (count($array_solvencia)>0) { ?>javascript:show('tooltip_solvencia');<?php } ?>" onMouseOut="<?php if (count($array_solvencia)>0) { ?>javascript:hide('tooltip_solvencia');<?php } ?>" ><?php if ($solvencia_esc0_excepcio) echo '-'; else echo $solvencia_esc0; ?></div></div>
					<?php 
					if(!empty($solvencia_esc1)){ 
					?>
						<div id="div_esc1_rati16" class="bolla_negre capa_flotant2" style="z-index:1; cursor:<?php echo (!$solvencia_esc1_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_solvencia_esc1; ?>px;" onMouseOver="<?php if (!$solvencia_esc1_excepcio) { ?> javascript:show('tooltip_solvencia_esc1'); <?php } ?>" onMouseOut="<?php if (!$solvencia_esc1_excepcio) {  ?> javascript:hide('tooltip_solvencia_esc1'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($solvencia_esc1_excepcio) echo '-'; else echo $solvencia_esc1; ?></div></div>
					<?php } ?>
					<?php if(!empty($solvencia_esc2)){ ?>
						<div id="div_esc2_rati16" class="bolla_grisa capa_flotant3 bolles_dreta" style="z-index:1; cursor:<?php echo (!$solvencia_esc2_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_solvencia_esc2; ?>px;" onMouseOver="<?php if (!$solvencia_esc2_excepcio) { ?> javascript:show('tooltip_solvencia_esc2'); <?php } ?>" onMouseOut="<?php if (!$solvencia_esc2_excepcio) {  ?> javascript:hide('tooltip_solvencia_esc2'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($solvencia_esc2_excepcio) echo '-'; else echo $solvencia_esc2; ?></div></div>
					<?php } ?>
					<?php if(!empty($solvencia_esc3)){ ?>
						<div id="div_esc3_rati16" class="bolla_taronja2 capa_flotant4 bolles_dreta" style="z-index:1; cursor:<?php echo (!$solvencia_esc3_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_solvencia_esc3; ?>px;"  onMouseOver="<?php if (!$solvencia_esc3_excepcio) { ?> javascript:show('tooltip_solvencia_esc3'); <?php } ?>" onMouseOut="<?php if (!$solvencia_esc3_excepcio) {  ?> javascript:hide('tooltip_solvencia_esc3'); <?php } ?>" ><div class="tooltip_negatiu"><?php if ($solvencia_esc3_excepcio) echo '-'; else echo $solvencia_esc3; ?></div></div>
					<?php } ?>
				</div>
				<span id="def_solvencia" class="definicions" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-right: 15px;margin-top:45px; width:390px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal;">
					<i>Relació entre l’actiu total i el passiu total</i>
				</span>
				<div class="capa_flotant0"  id="tooltip_solvencia" style="color:#444; position: absolute;z-index:0;margin-top:40px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #ffa101; border-radius: 0px;<?php echo (count($array_solvencia)==3 ? "width:300px; margin-left: 40px;" : (count($array_solvencia)==2 ? "width:215px; margin-left:80px; " : (count($array_solvencia)==1 ? "width:155px;margin-left:100px; " : "width:95px;") )); ?> padding: 0px;">
					<table class="taula_dades" style="margin: 0px; font-size: 10px; width: 100%; margin-left: 8px;">
						<tr>
							<td width="10px;" style="padding: 2px;">
							<div class="bolla_taronja_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($solvencia_esc0_excepcio) echo '-'; else echo $solvencia_esc0; ?></td>
						<?php if (!empty($solvencia_esc1)) { ?>
							<td width="10px;" >
							<div class="bolla_negre_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($solvencia_esc1_excepcio) echo '-'; else echo $solvencia_esc1; ?></td>
						<?php } ?>
						<?php if (!empty($solvencia_esc2)) { ?>
							<td width="10px;" >
							<div class="bolla_grisa_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($solvencia_esc2_excepcio) echo '-'; else echo $solvencia_esc2; ?></td> 
						<?php } ?>
						<?php if (!empty($solvencia_esc3)) { ?>
							<td width="10px;" >
							<div class="bolla_taronja2_llegenda" style="width: 10px; height: 10px; margin-right: 0px;"></div>
							</td>
							<td style="font-size: 12px;"><?php if ($solvencia_esc3_excepcio) echo '-'; else echo $solvencia_esc3; ?></td>

						<?php } ?>
						</tr>
					</table>
	  			</div>
				<div class="definicions" style="position: absolute; margin-top: 85px;">
					<table style="margin: 0">
						<tr>
							<td><img src="<?php echo $rati16_img; ?>"/></td>
							<td colspan="2" style="vertical-align: middle;"><?php echo $rati16_estat_ca; ?></td>
						</tr>
					</table>
					<table style="margin: 0">
						<tr>
							<td>
								<div class="<?php echo $rati16_esc; ?>" style="margin-left: 5px;"></div>
							</td>
							<?php if (count($rati16_array_esc)==1) { ?> 
							<td width="10">
								<div class="<?php echo $rati16_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<?php if (count($rati16_array_esc)==2) { ?>  
							<td>
								<div class="<?php echo $rati16_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati16_array_esc[1] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<?php if (count($rati16_array_esc)==3) { ?>  
							<td>
								<div class="<?php echo $rati16_array_esc[0] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati16_array_esc[1] ?>" style="margin-left: 5px;"></div> 
							</td>
							<td>
								<div class="<?php echo $rati16_array_esc[2] ?>" style="margin-left: 5px;"></div> 
							</td>
							<?php } ?>
							<td style="vertical-align: middle;"><?php echo $rati16_escenari_ca; ?></td>
						</tr>
					</table>
				</div>
			</td>
		</tr>
	</table>
	
	
	<div style="width: 1140px;">
		<input type="button" class="btn2 width-20" style="float:right; margin-left: 10px; width: 250px;" onclick = "document.location.href='ifinances_resultats_ca.php?id_form=<?php echo $id_form; ?>';" value="<< Tornar a El meu risc financer"/>
	</div>
	
	
	<!-- TOOLTIPS BOLLES -->
	  <div class="caselles2 capa_flotant0"  id="tooltip_palan_operatiu_esc1" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #444; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $palan_operatiu_esc1; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_palan_operatiu_esc2" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #999; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $palan_operatiu_esc2; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_palan_operatiu_esc3" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #ffc664; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $palan_operatiu_esc3; ?></td>
			</tr>
		</table>
	  </div>



	  <div class="caselles2 capa_flotant0"  id="tooltip_palan_finan_esc1" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #444; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $palan_finan_esc1; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_palan_finan_esc2" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #999; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $palan_finan_esc2; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_palan_finan_esc3" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #ffc664; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $palan_finan_esc3; ?></td>
			</tr>
		</table>
	  </div>



	  <div class="caselles2 capa_flotant0"  id="tooltip_dif_rent_esc1" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #444; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $dif_rent_esc1; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_dif_rent_esc2" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #999; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $dif_rent_esc2; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_dif_rent_esc3" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #ffc664; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $dif_rent_esc3; ?></td>
			</tr>
		</table>
	  </div>



	  <div class="caselles2 capa_flotant0"  id="tooltip_carga_finan_esc1" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #444; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $carga_finan_esc1; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_carga_finan_esc2" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #999; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $carga_finan_esc2; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_carga_finan_esc3" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #ffc664; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $carga_finan_esc3; ?></td>
			</tr>
		</table>
	  </div>



	  <div class="caselles2 capa_flotant0"  id="tooltip_auto_finan_esc1" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #444; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $auto_finan_esc1; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_auto_finan_esc2" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #999; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $auto_finan_esc2; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_auto_finan_esc3" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #ffc664; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $auto_finan_esc3; ?></td>
			</tr>
		</table>
	  </div>



	  <div class="caselles2 capa_flotant0"  id="tooltip_endeutament_esc1" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #444; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $endeutament_esc1; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_endeutament_esc2" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #999; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $endeutament_esc2; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_endeutament_esc3" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #ffc664; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $endeutament_esc3; ?></td>
			</tr>
		</table>
	  </div>



	  <div class="caselles2 capa_flotant0"  id="tooltip_obligacions_lp_esc1" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #444; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $obligacions_lp_esc1; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_obligacions_lp_esc2" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #999; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $obligacions_lp_esc2; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_obligacions_lp_esc3" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #ffc664; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $obligacions_lp_esc3; ?></td>
			</tr>
		</table>
	  </div>



	  <div class="caselles2 capa_flotant0"  id="tooltip_fons_maniobra_esc1" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #444; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $fons_maniobra_esc1; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_fons_maniobra_esc2" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #999; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $fons_maniobra_esc2; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_fons_maniobra_esc3" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #ffc664; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $fons_maniobra_esc3; ?></td>
			</tr>
		</table>
	  </div>



	  <div class="caselles2 capa_flotant0"  id="tooltip_ratio_caixa_esc1" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #444; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $ratio_caixa_esc1; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_ratio_caixa_esc2" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #999; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $ratio_caixa_esc2; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_ratio_caixa_esc3" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #ffc664; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $ratio_caixa_esc3; ?></td>
			</tr>
		</table>
	  </div>



	  <div class="caselles2 capa_flotant0"  id="tooltip_test_acid_esc1" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #444; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $test_acid_esc1; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_test_acid_esc2" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #999; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $test_acid_esc2; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_test_acid_esc3" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #ffc664; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $test_acid_esc3; ?></td>
			</tr>
		</table>
	  </div>



	  <div class="caselles2 capa_flotant0"  id="tooltip_mitja_cobra_esc1" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #444; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $mitja_cobra_esc1; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_mitja_cobra_esc2" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #999; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $mitja_cobra_esc2; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_mitja_cobra_esc3" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #ffc664; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $mitja_cobra_esc3; ?></td>
			</tr>
		</table>
	  </div>



	  <div class="caselles2 capa_flotant0"  id="tooltip_liquiditat_esc1" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #444; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $liquiditat_esc1; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_liquiditat_esc2" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #999; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $liquiditat_esc2; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_liquiditat_esc3" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #ffc664; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $liquiditat_esc3; ?></td>
			</tr>
		</table>
	  </div>



	  <div class="caselles2 capa_flotant0"  id="tooltip_rati_deute_esc1" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #444; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $rati_deute_esc1; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_rati_deute_esc2" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #999; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $rati_deute_esc2; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_rati_deute_esc3" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #ffc664; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $rati_deute_esc3; ?></td>
			</tr>
		</table>
	  </div>



	  <div class="caselles2 capa_flotant0"  id="tooltip_cobertura_inter_esc1" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #444; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $cobertura_inter_esc1; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_cobertura_inter_esc2" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #999; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $cobertura_inter_esc2; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_cobertura_inter_esc3" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #ffc664; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $cobertura_inter_esc3; ?></td>
			</tr>
		</table>
	  </div>



	  <div class="caselles2 capa_flotant0"  id="tooltip_cobertura_deuta_esc1" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #444; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $cobertura_deuta_esc1; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_cobertura_deuta_esc2" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #999; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $cobertura_deuta_esc2; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_cobertura_deuta_esc3" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #ffc664; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $cobertura_deuta_esc3; ?></td>
			</tr>
		</table>
	  </div>



	  <div class="caselles2 capa_flotant0"  id="tooltip_solvencia_esc1" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #444; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $solvencia_esc1; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_solvencia_esc2" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #999; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $solvencia_esc2; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_solvencia_esc3" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 1px solid #ffc664; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $solvencia_esc3; ?></td>
			</tr>
		</table>
	  </div>
</body>
</html>