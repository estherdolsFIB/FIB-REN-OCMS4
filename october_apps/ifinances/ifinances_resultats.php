<?php 
include('dades_resultats.php');
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
	<title>i|finances-RESULTADOS</title>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<link rel="stylesheet" href="css/kube.css<?php echo '?'.mt_rand(); ?>" />
	<link rel="stylesheet" href="css/style.css<?php echo '?'.mt_rand(); ?>" />
	<link rel="stylesheet" href="css/print.css" media="print" />
	<link rel="stylesheet" href="css/custom.css<?php echo '?'.mt_rand(); ?>" />
	<link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" />

	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
	<script src="//code.jquery.com/ui/1.11.0/jquery-ui.js"></script>
	<script src="js/basics.js<?php echo '?'.mt_rand(); ?>"></script>

	<script type="text/javascript" src="js/rgbcolor.js"></script>
	<script type="text/javascript" src="js/StackBlur.js"></script>
	<script type="text/javascript" src="js/canvg.js"></script>


	<!--<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.5.0-beta4/html2canvas.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.5.0-beta4/html2canvas.svg.js"></script>-->
	<script src="js/html2canvas.js"></script>
	<script src="js/html2canvas.svg.js"></script>
	<!--<script src="//sibeeshpassion.com/content/scripts/drilldown.js"></script>-->
	
	<script type="text/javascript">
		$(document).ready(function(){
			$("#save_img").click(function(){
				$("#load").show();					

				/*if( $('#taula_resultats').css('display') == 'none') {
					$('#taula_resultats').show(); $('#taula_resultats').fadeIn(1); $('#taula_resultats').fadeOut(1);
				 }*/		
				html2canvas($('#taula_subseccio1'), {
					onrendered: function (canvas) {
						var imagedata = canvas.toDataURL('image/png');
						var imgdata = imagedata.replace(/^data:image\/(png|jpg);base64,/, "");
						//ajax call to save image inside folder
						$.ajax({
							url: 'save.php',
							data: {
								   imgdata:imgdata,
									div: 'taula_subseccio1',
									tipo:'1',
									id_form:'<?php echo $id_form; ?>'
								   },
							type: 'post',
							success: function (response) {   
							  ajax_1();
							}
						});
					}				
				});			
				
			});
			
			function ajax_7() {			
				html2canvas($('#taula_subseccio1_1'), {
						onrendered: function (canvas) {
							var imagedata = canvas.toDataURL('image/png', 1.0);
							var imgdata = imagedata.replace(/^data:image\/(png|jpg);base64,/, "");
							//ajax call to save image inside folder
							$.ajax({
								url: 'save.php',
								data: {
									   imgdata:imgdata,
										div: 'taula_subseccio1_1',
										tipo:'1',
										id_form:'<?php echo $id_form; ?>'
									   },
								type: 'post',
								success: function (response) {   
								   descarrega_pdf();
								}
							});
						}				
					});		
				}
				function ajax_6() {	
					html2canvas($('#taula_subseccio2'), {
						onrendered: function (canvas) {
							var imagedata = canvas.toDataURL('image/png', 1.0);
							var imgdata = imagedata.replace(/^data:image\/(png|jpg);base64,/, "");
							//ajax call to save image inside folder
							$.ajax({
								url: 'save.php',
								data: {
									   imgdata:imgdata,
										div: 'taula_subseccio2',
										tipo:'1',
										id_form:'<?php echo $id_form; ?>'
									   },
								type: 'post',
								success: function (response) {   
								   ajax_7();
								}
							});
						}				
					});	
				}
				function ajax_5() {	
					html2canvas($('#taula_subseccio2_2'), {
						onrendered: function (canvas) {
							var imagedata = canvas.toDataURL('image/png', 1.0);
							var imgdata = imagedata.replace(/^data:image\/(png|jpg);base64,/, "");
							//ajax call to save image inside folder
							$.ajax({
								url: 'save.php',
								data: {
									   imgdata:imgdata,
										div: 'taula_subseccio2_2',
										tipo:'1',
										id_form:'<?php echo $id_form; ?>'
									   },
								type: 'post',
								success: function (response) {   
								   ajax_6();
								}
							});
						}				
					});	
				}
				function ajax_4() {	
					html2canvas($('#taula_subseccio3'), {
						onrendered: function (canvas) {
							var imagedata = canvas.toDataURL('image/png', 1.0);
							var imgdata = imagedata.replace(/^data:image\/(png|jpg);base64,/, "");
							//ajax call to save image inside folder
							$.ajax({
								url: 'save.php',
								data: {
									   imgdata:imgdata,
										div: 'taula_subseccio3',
										tipo:'1',
										id_form:'<?php echo $id_form; ?>'
									   },
								type: 'post',
								success: function (response) {   
								   ajax_5();
								}
							});
						}				
					});	
				}
				function ajax_3() {	
					html2canvas($('#taula_subseccio3_2'), {
						onrendered: function (canvas) {
							var imagedata = canvas.toDataURL('image/png', 1.0);
							var imgdata = imagedata.replace(/^data:image\/(png|jpg);base64,/, "");
							//ajax call to save image inside folder
							$.ajax({
								url: 'save.php',
								data: {
									   imgdata:imgdata,
										div: 'taula_subseccio3_2',
										tipo:'1',
										id_form:'<?php echo $id_form; ?>'
									   },
								type: 'post',
								success: function (response) {   
								   ajax_4();
								}
							});
						}				
					});		
				}
				function ajax_2() {
					html2canvas($('#taula_subseccio4'), {
						onrendered: function (canvas) {
							var imagedata = canvas.toDataURL('image/png', 1.0);
							var imgdata = imagedata.replace(/^data:image\/(png|jpg);base64,/, "");
							//ajax call to save image inside folder
							$.ajax({
								url: 'save.php',
								data: {
									   imgdata:imgdata,
										div: 'taula_subseccio4',
										tipo:'1',
										id_form:'<?php echo $id_form; ?>'
									   },
								type: 'post',
								success: function (response) {   
								   ajax_3();
								}
							});
						}				
					});	
				}
				function ajax_1() {	
					html2canvas($('#taula_subseccio4_2'), {
						onrendered: function (canvas) {
							var imagedata = canvas.toDataURL('image/png', 1.0);
							var imgdata = imagedata.replace(/^data:image\/(png|jpg);base64,/, "");
							//ajax call to save image inside folder
							$.ajax({
								url: 'save.php',
								data: {
									   imgdata:imgdata,
										div: 'taula_subseccio4_2',
										tipo:'1',
										id_form:'<?php echo $id_form; ?>'
									   },
								type: 'post',
								success: function (response) {   
								   ajax_2();
								}
							});
						}				
					});
				}
			
			function descarrega_pdf() {
				$("#load").hide();
				document.location.href="toPDF_es.php?id_form=<?php echo $id_form; ?>";
			}
		});
	</script>
</head>

<body>

<h1 style="font-weight:500;">Mi riesgo financiero</h1>
<p>A través de la siguiente visualización se ofrece un mapa del riesgo financiero de la empresa vinculado a la situación de partida y a los distintos escenarios proyectados. En este sentido, los resultados del autodiagnóstico se distribuyen en cuatro cuadrantes que permiten conformar una visión conjunta sobre la sensibilidad de la empresa respecto de las distintas opciones de financiación que dispone para sostener el desarrollo de su actividad y planificar, en cualquier caso, nuevos proyectos de inversión.</p>
<p>Así mismo, se ofrece un contenido específico para cada uno de los cuadrantes que facilita la interpretación de los propios resultados y, por tanto, su integración en la toma de decisiones financieras de la empresa. En el transcurso de dicha interpretación es posible recuperar, en todo momento, la visión conjunta y volver a ‘Mis datos’ para modificar o ampliar la información que sirve de base para realizar el autodiagnóstico.</p>
		<center><div id="load" style="display:none; padding-top:800px;"><img src="//i.imgur.com/QnRSWrr.gif"><br><div style="margin-top:-70px">Generando informe...</div></div></center>
	
	<!-- llegenda -->
	<table style="width:50%; padding:10px; padding-left: 35px; margin: 10px 0 30px 0;">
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

	<table style="background-color: #fff;width: 1140px; margin-bottom: 0px !important;">
		<thead>
			<th colspan="3" width="50%;" >Mis beneficios<a class="mes_detall" href="#" onClick="document.location.href='ifinances_subseccions.php?id_form=<?php echo $id_form; ?>&subseccio=1';">[+ Detalle]</a></th>
			<th colspan="3" style="">Mi estructura<a class="mes_detall" href="#" onClick="document.location.href='ifinances_subseccions.php?id_form=<?php echo $id_form; ?>&subseccio=2';">[+ Detalle]</a></th>
		</thead>
		<tr>
			<td class="text-dreta" style="width: 150px;" onMouseOver="javascript:show('def_palan_operatiu');" onMouseOut="javascript:hide('def_palan_operatiu');">Apalancamiento operativo</td>
			<td style="width: 15px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 0% 40%; cursor: help; " onMouseOver="javascript:show('def_palan_operatiu');" onMouseOut="javascript:hide('def_palan_operatiu');"></td>
			<td style="width: 400px; height: 130px; background: url('img/fons_taula.png') top no-repeat;  border-color: #fff; border-right: 0.5px solid #999;">
				<div style="position: relative;" id="rati1">
					<div id="div_esc0_rati1" class="bolla_taronja capa_flotant1" style="z-index:1; cursor:pointer;"><div class="tooltip_positiu" onMouseOver="<?php if (count($array_palan_operatiu)>0) { ?>javascript:show('tooltip_palan_operatiu');<?php } ?>" onMouseOut="<?php if (count($array_palan_operatiu)>0) { ?>javascript:hide('tooltip_palan_operatiu');<?php } ?>" ><?php if ($palan_operatiu_esc0_excepcio) echo '-'; else echo $palan_operatiu_esc0; ?></div></div>
					<?php 
					if(!empty($palan_operatiu_esc1)){ 
					?>
						<div id="div_esc1_rati1" class="bolla_negre capa_flotant2 bolles_dreta" style="z-index:1; cursor:<?php echo (!$palan_operatiu_esc1_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_palan_operatiu_esc1; ?>px;" onMouseOver="<?php if (!$palan_operatiu_esc1_excepcio) { ?> javascript:show('tooltip_palan_operatiu_esc1'); <?php } ?>" onMouseOut="<?php if (!$palan_operatiu_esc1_excepcio) {  ?> javascript:hide('tooltip_palan_operatiu_esc1'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($palan_operatiu_esc1_excepcio) echo '-'; else echo $palan_operatiu_esc1; ?></div></div>
					<?php } ?>
					<?php if(!empty($palan_operatiu_esc2)){ ?>
					<div id="div_esc2_rati1" class="bolla_grisa capa_flotant3 bolles_dreta" style="z-index:1; cursor:<?php echo (!$palan_operatiu_esc2_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_palan_operatiu_esc2; ?>px;" onMouseOver="<?php if (!$palan_operatiu_esc2_excepcio) { ?> javascript:show('tooltip_palan_operatiu_esc2'); <?php } ?>" onMouseOut="<?php if (!$palan_operatiu_esc2_excepcio) {  ?> javascript:hide('tooltip_palan_operatiu_esc2'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($palan_operatiu_esc2_excepcio) echo '-'; else echo $palan_operatiu_esc2; ?></div></div>
					<?php } ?>
					<?php if(!empty($palan_operatiu_esc3)){ ?>
					<div id="div_esc3_rati1" class="bolla_taronja2 capa_flotant4 bolles_dreta" style="z-index:1; cursor:<?php echo (!$palan_operatiu_esc3_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_palan_operatiu_esc3; ?>px;"  onMouseOver="<?php if (!$palan_operatiu_esc3_excepcio) { ?> javascript:show('tooltip_palan_operatiu_esc3'); <?php } ?>" onMouseOut="<?php if (!$palan_operatiu_esc3_excepcio) {  ?> javascript:hide('tooltip_palan_operatiu_esc3'); <?php } ?>" ><div class="tooltip_negatiu"><?php if ($palan_operatiu_esc3_excepcio) echo '-'; else echo $palan_operatiu_esc3; ?></div></div>
					<?php } ?>
				</div>
				<span id="def_palan_operatiu" class="definicions" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-right: 15px;margin-top:45px; width:390px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal;">
					<i>Relación entre la variación de los resultados ordinarios de explotación y la variación de la cifra de negocios</i>
				</span>
				<div class="capa_flotant0" id="tooltip_palan_operatiu" style="color:#444; position: absolute;z-index:0;margin-top:40px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #ffa101; border-radius: 0px;<?php echo (count($array_palan_operatiu)==3 ? "width:275px; margin-left: 50px;" : (count($array_palan_operatiu)==2 ? "width:215px; margin-left: 90px; " : (count($array_palan_operatiu)==1 ? "width:155px;margin-left:110px; " : "width:70px;") )); ?> padding: 0px;">
					<table style="margin: 0px; font-size: 10px; width: 100%; margin-left: 8px;">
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
			</td>
			<td style="width: 400px; height: 130px; background: url('img/fons_taula.png') top no-repeat; background-position-x:6px;">
				<div style="position: relative;" id="rati5">
					<div id="div_esc0_rati5" class="bolla_taronja capa_flotant1" style="z-index:1; cursor:pointer;"><div class="tooltip_positiu" onMouseOver="<?php if (count($array_auto_finan)>0) { ?>javascript:show('tooltip_auto_finan');<?php } ?>" onMouseOut="<?php if (count($array_auto_finan)>0) { ?>javascript:hide('tooltip_auto_finan');<?php } ?>" ><?php if ($auto_finan_esc0_excepcio) echo '-'; else echo $auto_finan_esc0; ?></div></div>
					<?php 
					if(!empty($auto_finan_esc1)){ 
					?>
						<div id="div_esc1_rati5" class="bolla_negre capa_flotant2 bolles_dreta" style="z-index:1; cursor:<?php echo (!$auto_finan_esc1_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_auto_finan_esc1; ?>px;" onMouseOver="<?php if (!$auto_finan_esc1_excepcio) { ?> javascript:show('tooltip_auto_finan_esc1'); <?php } ?>" onMouseOut="<?php if (!$auto_finan_esc1_excepcio) {  ?> javascript:hide('tooltip_auto_finan_esc1'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($auto_finan_esc1_excepcio) echo '-'; else echo $auto_finan_esc1; ?></div></div>
					<?php } ?>
					<?php if(!empty($auto_finan_esc2)){ ?>
					<div id="div_esc2_rati5" class="bolla_grisa capa_flotant3 bolles_dreta" style="z-index:1; cursor:<?php echo (!$auto_finan_esc2_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_auto_finan_esc2; ?>px;" onMouseOver="<?php if (!$auto_finan_esc2_excepcio) { ?> javascript:show('tooltip_auto_finan_esc2'); <?php } ?>" onMouseOut="<?php if (!$auto_finan_esc2_excepcio) {  ?> javascript:hide('tooltip_auto_finan_esc2'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($auto_finan_esc2_excepcio) echo '-'; else echo $auto_finan_esc2; ?></div></div>
					<?php } ?>
					<?php if(!empty($auto_finan_esc3)){ ?>
					<div id="div_esc3_rati5" class="bolla_taronja2 capa_flotant4 bolles_dreta" style="z-index:1; cursor:<?php echo (!$auto_finan_esc3_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_auto_finan_esc3; ?>px;"  onMouseOver="<?php if (!$auto_finan_esc3_excepcio) { ?> javascript:show('tooltip_auto_finan_esc3'); <?php } ?>" onMouseOut="<?php if (!$auto_finan_esc3_excepcio) {  ?> javascript:hide('tooltip_auto_finan_esc3'); <?php } ?>" ><div class="tooltip_negatiu"><?php if ($auto_finan_esc3_excepcio) echo '-'; else echo $auto_finan_esc3; ?></div></div>
					<?php } ?>
				</div>
				<span id="def_auton_finan" class="definicions" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-left: 10px;margin-top:45px; width:390px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal;">
					<i>Porcentaje que representa el patrimonio neto sobre la estructura del pasivo</i>
				</span>
				<div class="capa_flotant0"  id="tooltip_auto_finan" style="color:#444; position: absolute;z-index:0;margin-top:40px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #ffa101; border-radius: 0px;<?php echo (count($array_auto_finan)==3 ? "width:300px; margin-left: 40px;" : (count($array_auto_finan)==2 ? "width:215px; margin-left:80px; " : (count($array_auto_finan)==1 ? "width:155px;margin-left:100px; " : "width:95px;") )); ?> padding: 0px;">
					<table style="margin: 0px; font-size: 10px; width: 100%; margin-left: 8px;">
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
			</td>
			<td style="width: 15px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 100% 45%; cursor: help; " onMouseOver="javascript:show('def_auton_finan');" onMouseOut="javascript:hide('def_auton_finan');"></td>
			<td style="width: 150px;" onMouseOver="javascript:show('def_auton_finan');" onMouseOut="javascript:hide('def_auton_finan');">Autonomía financiera</td>
		</tr>
		<tr>
			<td class="text-dreta" style="width: 150px; " onMouseOver="javascript:show('def_palan_finan');" onMouseOut="javascript:hide('def_palan_finan');">Apalancamiento financiero</td>
			<td style="width: 15px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 0% 40%; cursor: help; " onMouseOver="javascript:show('def_palan_finan');" onMouseOut="javascript:hide('def_palan_finan');"></td>
			<td style="width: 400px; height: 130px; background: url('img/fons_taula.png') top no-repeat;  border-color: #fff; border-right: 0.5px solid #999;">
				<div style="position: relative;" id="rati2">
					<div id="div_esc0_rati2" class="bolla_taronja capa_flotant1" style="z-index:1; cursor:pointer;"><div class="tooltip_positiu" onMouseOver="<?php if (count($array_palan_finan)>0) { ?>javascript:show('tooltip_palan_finan');<?php } ?>" onMouseOut="<?php if (count($array_palan_finan)>0) { ?>javascript:hide('tooltip_palan_finan');<?php } ?>" ><?php if ($palan_finan_esc0_excepcio) echo '-'; else echo $palan_finan_esc0; ?></div></div>
					<?php 
					if(!empty($palan_finan_esc1)){ 
					?>
						<div id="div_esc1_rati2" class="bolla_negre capa_flotant2 bolles_dreta" style="z-index:1; cursor:<?php echo (!$palan_finan_esc1_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_palan_finan_esc1; ?>px;" onMouseOver="<?php if (!$palan_finan_esc1_excepcio) { ?> javascript:show('tooltip_palan_finan_esc1'); <?php } ?>" onMouseOut="<?php if (!$palan_finan_esc1_excepcio) {  ?> javascript:hide('tooltip_palan_finan_esc1'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($palan_finan_esc1_excepcio) echo '-'; else echo $palan_finan_esc1; ?></div></div>
					<?php } ?>
					<?php if(!empty($palan_finan_esc2)){ ?>
					<div id="div_esc2_rati2" class="bolla_grisa capa_flotant3 bolles_dreta" style="z-index:1; cursor:<?php echo (!$palan_finan_esc2_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_palan_finan_esc2; ?>px;" onMouseOver="<?php if (!$palan_finan_esc2_excepcio) { ?> javascript:show('tooltip_palan_finan_esc2'); <?php } ?>" onMouseOut="<?php if (!$palan_finan_esc2_excepcio) {  ?> javascript:hide('tooltip_palan_finan_esc2'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($palan_finan_esc2_excepcio) echo '-'; else echo $palan_finan_esc2; ?></div></div>
					<?php } ?>
					<?php if(!empty($palan_finan_esc3)){ ?>
					<div id="div_esc3_rati2" class="bolla_taronja2 capa_flotant4 bolles_dreta" style="z-index:1; cursor:<?php echo (!$palan_finan_esc3_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_palan_finan_esc3; ?>px;"  onMouseOver="<?php if (!$palan_finan_esc3_excepcio) { ?> javascript:show('tooltip_palan_finan_esc3'); <?php } ?>" onMouseOut="<?php if (!$palan_finan_esc3_excepcio) {  ?> javascript:hide('tooltip_palan_finan_esc3'); <?php } ?>" ><div class="tooltip_negatiu"><?php if ($palan_finan_esc3_excepcio) echo '-'; else echo $palan_finan_esc3; ?></div></div>
					<?php } ?>
				</div>
				<span id="def_palan_finan" class="definicions" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-left: 0px;margin-top:45px; width:390px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal;">
					<i>Efecto de la carga financiera sobre la rentabilidad</i>
				</span>
				<div class="capa_flotant0"  id="tooltip_palan_finan" style="color:#444; position: absolute;z-index:0;margin-top:40px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #ffa101; border-radius: 0px;<?php echo (count($array_palan_finan)==3 ? "width:275px; margin-left: 50px;" : (count($array_palan_finan)==2 ? "width:215px; margin-left: 90px; " : (count($array_palan_finan)==1 ? "width:155px;margin-left:110px; " : "width:70px;") )); ?> padding: 0px;">
					<table style="margin: 0px; font-size: 10px; width: 100%; margin-left: 8px;">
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
			</td>
			<td style="width: 400px; height: 130px; background: url('img/fons_taula.png') top no-repeat; background-position-x:6px;">
				<div style="position: relative;" id="rati6">
					<div id="div_esc0_rati6" class="bolla_taronja capa_flotant1" style="z-index:1; cursor:pointer;"><div class="tooltip_positiu" onMouseOver="<?php if (count($array_endeutament)>0) { ?>javascript:show('tooltip_endeutament');<?php } ?>" onMouseOut="<?php if (count($array_endeutament)>0) { ?>javascript:hide('tooltip_endeutament');<?php } ?>" ><?php if ($endeutament_esc0_excepcio) echo '-'; else echo $endeutament_esc0; ?></div></div>
					<?php 
					if(!empty($endeutament_esc1)){ 
					?>
						<div id="div_esc1_rati6" class="bolla_negre capa_flotant2 bolles_dreta" style="z-index:1; cursor:<?php echo (!$endeutament_esc1_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_endeutament_esc1; ?>px;" onMouseOver="<?php if (!$endeutament_esc1_excepcio) { ?> javascript:show('tooltip_endeutament_esc1'); <?php } ?>" onMouseOut="<?php if (!$endeutament_esc1_excepcio) {  ?> javascript:hide('tooltip_endeutament_esc1'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($endeutament_esc1_excepcio) echo '-'; else echo $endeutament_esc1; ?></div></div>
					<?php } ?>
					<?php if(!empty($endeutament_esc2)){ ?>
					<div id="div_esc2_rati6" class="bolla_grisa capa_flotant3 bolles_dreta" style="z-index:1; cursor:<?php echo (!$endeutament_esc2_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_endeutament_esc2; ?>px;" onMouseOver="<?php if (!$endeutament_esc2_excepcio) { ?> javascript:show('tooltip_endeutament_esc2'); <?php } ?>" onMouseOut="<?php if (!$endeutament_esc2_excepcio) {  ?> javascript:hide('tooltip_endeutament_esc2'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($endeutament_esc2_excepcio) echo '-'; else echo $endeutament_esc2; ?></div></div>
					<?php } ?>
					<?php if(!empty($endeutament_esc3)){ ?>
					<div id="div_esc3_rati6" class="bolla_taronja2 capa_flotant4 bolles_dreta" style="z-index:1; cursor:<?php echo (!$endeutament_esc3_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_endeutament_esc3; ?>px;"  onMouseOver="<?php if (!$endeutament_esc3_excepcio) { ?> javascript:show('tooltip_endeutament_esc3'); <?php } ?>" onMouseOut="<?php if (!$endeutament_esc3_excepcio) {  ?> javascript:hide('tooltip_endeutament_esc3'); <?php } ?>" ><div class="tooltip_negatiu"><?php if ($endeutament_esc3_excepcio) echo '-'; else echo $endeutament_esc3; ?></div></div>
					<?php } ?>
				</div>
				<span id="def_endeutament" class="definicions" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-left: 10px;margin-top:45px; width:390px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal;">
					<i>Relación entre el pasivo total y el patrimonio neto</i>
				</span>
				<div class="capa_flotant0"  id="tooltip_endeutament" style="color:#444; position: absolute;z-index:0;margin-top:40px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #ffa101; border-radius: 0px;<?php echo (count($array_endeutament)==3 ? "width:275px; margin-left: 50px;" : (count($array_endeutament)==2 ? "width:215px; margin-left: 90px; " : (count($array_endeutament)==1 ? "width:155px;margin-left:110px; " : "width:70px;") )); ?> padding: 0px;">
					<table style="margin: 0px; font-size: 10px; width: 100%; margin-left: 8px;">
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
			</td>
			<td style="width: 15px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 100% 45%; cursor: help; " onMouseOver="javascript:show('def_endeutament');" onMouseOut="javascript:hide('def_endeutament');"></td>
			<td style="width: 150px;" onMouseOver="javascript:show('def_endeutament');" onMouseOut="javascript:hide('def_endeutament');">Endeudamiento</td>
		</tr>
		<tr>
			<td class="text-dreta" style="width: 150px; " onMouseOver="javascript:show('def_dif_rent');" onMouseOut="javascript:hide('def_dif_rent');">Diferencial rentabilidad-coste financiero</td>
			<td style="width: 15px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 0% 30%; cursor: help; " onMouseOver="javascript:show('def_dif_rent');" onMouseOut="javascript:hide('def_dif_rent');"></td>
			<td style="width: 400px; height: 130px; background: url('img/fons_taula.png') top no-repeat;  border-color: #fff; border-right: 0.5px solid #999;">
				<div style="position: relative;" id="rati3">
					<div id="div_esc0_rati3" class="bolla_taronja capa_flotant1" style="z-index:1; cursor:pointer;"><div class="tooltip_positiu" onMouseOver="<?php if (count($array_dif_rent)>0) { ?>javascript:show('tooltip_dif_rent');<?php } ?>" onMouseOut="<?php if (count($array_dif_rent)>0) { ?>javascript:hide('tooltip_dif_rent');<?php } ?>" ><?php if ($dif_rent_esc0_excepcio) echo '-'; else echo $dif_rent_esc0; ?></div></div>
					<?php 
					if(!empty($dif_rent_esc1)){ 
					?>
						<div id="div_esc1_rati3" class="bolla_negre capa_flotant2 bolles_dreta" style="z-index:1; cursor:<?php echo (!$dif_rent_esc1_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_dif_rent_esc1; ?>px;" onMouseOver="<?php if (!$dif_rent_esc1_excepcio) { ?> javascript:show('tooltip_dif_rent_esc1'); <?php } ?>" onMouseOut="<?php if (!$dif_rent_esc1_excepcio) {  ?> javascript:hide('tooltip_dif_rent_esc1'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($dif_rent_esc1_excepcio) echo '-'; else echo $dif_rent_esc1; ?></div></div>
					<?php } ?>
					<?php if(!empty($dif_rent_esc2)){ ?>
					<div id="div_esc2_rati3" class="bolla_grisa capa_flotant3 bolles_dreta" style="z-index:1; cursor:<?php echo (!$dif_rent_esc2_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_dif_rent_esc2; ?>px;" onMouseOver="<?php if (!$dif_rent_esc2_excepcio) { ?> javascript:show('tooltip_dif_rent_esc2'); <?php } ?>" onMouseOut="<?php if (!$dif_rent_esc2_excepcio) {  ?> javascript:hide('tooltip_dif_rent_esc2'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($dif_rent_esc2_excepcio) echo '-'; else echo $dif_rent_esc2; ?></div></div>
					<?php } ?>
					<?php if(!empty($dif_rent_esc3)){ ?>
					<div id="div_esc3_rati3" class="bolla_taronja2 capa_flotant4 bolles_dreta" style="z-index:1; cursor:<?php echo (!$dif_rent_esc3_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_dif_rent_esc3; ?>px;"  onMouseOver="<?php if (!$dif_rent_esc3_excepcio) { ?> javascript:show('tooltip_dif_rent_esc3'); <?php } ?>" onMouseOut="<?php if (!$dif_rent_esc3_excepcio) {  ?> javascript:hide('tooltip_dif_rent_esc3'); <?php } ?>" ><div class="tooltip_negatiu"><?php if ($dif_rent_esc3_excepcio) echo '-'; else echo $dif_rent_esc3; ?></div></div>
					<?php } ?>
				</div>
				<span id="def_dif_rent" class="definicions" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-left: 0px;margin-top:45px; width:390px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal;">
					<i>Puntos porcentuales en los que la rentabilidad económica (ROA) excede el coste financiero medio</i>
				</span>
				<div class="capa_flotant0"  id="tooltip_dif_rent" style="color:#444; position: absolute;z-index:0;margin-top:40px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #ffa101; border-radius: 0px;<?php echo (count($array_dif_rent)==3 ? "width:300px; margin-left: 40px;" : (count($array_dif_rent)==2 ? "width:215px; margin-left:80px; " : (count($array_dif_rent)==1 ? "width:155px;margin-left:100px; " : "width:95px;") )); ?> padding: 0px;">
					<table style="margin: 0px; font-size: 10px; width: 100%; margin-left: 8px;">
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
			</td>
			<td style="width: 400px; height: 130px; background: url('img/fons_taula.png') top no-repeat; background-position-x:6px;">
				<div style="position: relative;" id="rati7">
					<div id="div_esc0_rati7" class="bolla_taronja capa_flotant1" style="z-index:1; cursor:pointer;"><div class="tooltip_positiu" onMouseOver="<?php if (count($array_obligacions_lp)>0) { ?>javascript:show('tooltip_obligacions_lp');<?php } ?>" onMouseOut="<?php if (count($array_obligacions_lp)>0) { ?>javascript:hide('tooltip_obligacions_lp');<?php } ?>" ><?php if ($obligacions_lp_esc0_excepcio) echo '-'; else echo $obligacions_lp_esc0; ?></div></div>
					<?php 
					if(!empty($obligacions_lp_esc1)){ 
					?>
						<div id="div_esc1_rati7" class="bolla_negre capa_flotant2 bolles_dreta" style="z-index:1; cursor:<?php echo (!$obligacions_lp_esc1_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_obligacions_lp_esc1; ?>px;" onMouseOver="<?php if (!$obligacions_lp_esc1_excepcio) { ?> javascript:show('tooltip_obligacions_lp_esc1'); <?php } ?>" onMouseOut="<?php if (!$obligacions_lp_esc1_excepcio) {  ?> javascript:hide('tooltip_obligacions_lp_esc1'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($obligacions_lp_esc1_excepcio) echo '-'; else echo $obligacions_lp_esc1; ?></div></div>
					<?php } ?>
					<?php if(!empty($obligacions_lp_esc2)){ ?>
					<div id="div_esc2_rati7" class="bolla_grisa capa_flotant3 bolles_dreta" style="z-index:1; cursor:<?php echo (!$obligacions_lp_esc2_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_obligacions_lp_esc2; ?>px;" onMouseOver="<?php if (!$obligacions_lp_esc2_excepcio) { ?> javascript:show('tooltip_obligacions_lp_esc2'); <?php } ?>" onMouseOut="<?php if (!$obligacions_lp_esc2_excepcio) {  ?> javascript:hide('tooltip_obligacions_lp_esc2'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($obligacions_lp_esc2_excepcio) echo '-'; else echo $obligacions_lp_esc2; ?></div></div>
					<?php } ?>
					<?php if(!empty($obligacions_lp_esc3)){ ?>
					<div id="div_esc3_rati7" class="bolla_taronja2 capa_flotant4 bolles_dreta" style="z-index:1; cursor:<?php echo (!$obligacions_lp_esc3_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_obligacions_lp_esc3; ?>px;"  onMouseOver="<?php if (!$obligacions_lp_esc3_excepcio) { ?> javascript:show('tooltip_obligacions_lp_esc3'); <?php } ?>" onMouseOut="<?php if (!$obligacions_lp_esc3_excepcio) {  ?> javascript:hide('tooltip_obligacions_lp_esc3'); <?php } ?>" ><div class="tooltip_negatiu"><?php if ($obligacions_lp_esc3_excepcio) echo '-'; else echo $obligacions_lp_esc3; ?></div></div>
					<?php } ?>
				</div>
				<span id="def_oblig_lp" class="definicions" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-left: 10px;margin-top:45px; width:390px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal;">
					<i>Peso relativo del pasivo no corriente sobre el pasivo total</i>
				</span>
				<div class="capa_flotant0"  id="tooltip_obligacions_lp" style="color:#444; position: absolute;z-index:0;margin-top:40px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #ffa101; border-radius: 0px;<?php echo (count($array_obligacions_lp)==3 ? "width:300px; margin-left: 40px;" : (count($array_obligacions_lp)==2 ? "width:215px; margin-left:80px; " : (count($array_obligacions_lp)==1 ? "width:155px;margin-left:100px; " : "width:95px;") )); ?> padding: 0px;">
					<table style="margin: 0px; font-size: 10px; width: 100%; margin-left: 8px;">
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
			</td>
			<td style="width: 15px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 100% 40%; cursor: help; " onMouseOver="javascript:show('def_oblig_lp');" onMouseOut="javascript:hide('def_oblig_lp');"></td>
			<td style="width: 150px;" onMouseOver="javascript:show('def_oblig_lp');" onMouseOut="javascript:hide('def_oblig_lp');">Obligaciones a largo plazo</td>
		</tr>
		<tr>
			<td class="text-dreta" style="width: 150px;" onMouseOver="javascript:show('def_carg_finan');" onMouseOut="javascript:hide('def_carg_finan');">Coeficiente de carga financiera</td>
			<td style="width: 15px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 0% 40%; cursor: help; " onMouseOver="javascript:show('def_carg_finan');" onMouseOut="javascript:hide('def_carg_finan');"></td>
			<td style="width: 400px;height: 130px; background: url('img/fons_taula.png') top no-repeat; border-right: 0.5px solid #999;">
				<div style="position: relative;" id="rati4">
					<div id="div_esc0_rati4" class="bolla_taronja capa_flotant1" style="z-index:1; cursor:pointer;"><div class="tooltip_positiu" onMouseOver="<?php if (count($array_carga_finan)>0) { ?>javascript:show('tooltip_carga_finan');<?php } ?>" onMouseOut="<?php if (count($array_carga_finan)>0) { ?>javascript:hide('tooltip_carga_finan');<?php } ?>" ><?php if ($carga_finan_esc0_excepcio) echo '-'; else echo $carga_finan_esc0; ?></div></div>
					<?php 
					if(!empty($carga_finan_esc1)){ 
					?>
						<div id="div_esc1_rati4" class="bolla_negre capa_flotant2 bolles_dreta" style="z-index:1; cursor:<?php echo (!$carga_finan_esc1_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_carga_finan_esc1; ?>px;" onMouseOver="<?php if (!$carga_finan_esc1_excepcio) { ?> javascript:show('tooltip_carga_finan_esc1'); <?php } ?>" onMouseOut="<?php if (!$carga_finan_esc1_excepcio) {  ?> javascript:hide('tooltip_carga_finan_esc1'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($carga_finan_esc1_excepcio) echo '-'; else echo $carga_finan_esc1; ?></div></div>
					<?php } ?>
					<?php if(!empty($carga_finan_esc2)){ ?>
					<div id="div_esc2_rati4" class="bolla_grisa capa_flotant3 bolles_dreta" style="z-index:1; cursor:<?php echo (!$carga_finan_esc2_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_carga_finan_esc2; ?>px;" onMouseOver="<?php if (!$carga_finan_esc2_excepcio) { ?> javascript:show('tooltip_carga_finan_esc2'); <?php } ?>" onMouseOut="<?php if (!$carga_finan_esc2_excepcio) {  ?> javascript:hide('tooltip_carga_finan_esc2'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($carga_finan_esc2_excepcio) echo '-'; else echo $carga_finan_esc2; ?></div></div>
					<?php } ?>
					<?php if(!empty($carga_finan_esc3)){ ?>
					<div id="div_esc3_rati4" class="bolla_taronja2 capa_flotant4 bolles_dreta" style="z-index:1; cursor:<?php echo (!$carga_finan_esc3_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_carga_finan_esc3; ?>px;"  onMouseOver="<?php if (!$carga_finan_esc3_excepcio) { ?> javascript:show('tooltip_carga_finan_esc3'); <?php } ?>" onMouseOut="<?php if (!$carga_finan_esc3_excepcio) {  ?> javascript:hide('tooltip_carga_finan_esc3'); <?php } ?>" ><div class="tooltip_negatiu"><?php if ($carga_finan_esc3_excepcio) echo '-'; else echo $carga_finan_esc3; ?></div></div>
					<?php } ?>
				</div>
				<span id="def_carg_finan" class="definicions" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-left: 0px;margin-top:45px; width:390px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal;">
					<i>Porcentaje de beneficios disponibles una vez satisfechas las obligaciones financieras</i>
				</span>
				<div class="capa_flotant0"  id="tooltip_carga_finan" style="color:#444; position: absolute;z-index:0;margin-top:40px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #ffa101; border-radius: 0px;<?php echo (count($array_carga_finan)==3 ? "width:300px; margin-left: 40px;" : (count($array_carga_finan)==2 ? "width:215px; margin-left:80px; " : (count($array_carga_finan)==1 ? "width:155px;margin-left:100px; " : "width:95px;") )); ?> padding: 0px;">
					<table style="margin: 0px; font-size: 10px; width: 100%; margin-left: 8px;">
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
			</td>
			<td style="width: 400px; height: 130px; background: url('img/fons_taula.png') top no-repeat; background-position-x:6px;">
				<div style="position: relative;" id="rati8">
					<div id="div_esc0_rati8" class="bolla_taronja capa_flotant1" style="z-index:1; cursor:pointer;"><div class="tooltip_positiu" onMouseOver="<?php if (count($array_fons_maniobra)>0) { ?>javascript:show('tooltip_fons_maniobra');<?php } ?>" onMouseOut="<?php if (count($array_fons_maniobra)>0) { ?>javascript:hide('tooltip_fons_maniobra');<?php } ?>" ><?php if ($fons_maniobra_esc0_excepcio) echo '-'; else echo $fons_maniobra_esc0; ?></div></div>
					<?php 
					if(!empty($fons_maniobra_esc1)){ 
					?>
						<div id="div_esc1_rati8" class="bolla_negre capa_flotant2 bolles_dreta" style="z-index:1; cursor:<?php echo (!$fons_maniobra_esc1_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_fons_maniobra_esc1; ?>px;" onMouseOver="<?php if (!$fons_maniobra_esc1_excepcio) { ?> javascript:show('tooltip_fons_maniobra_esc1'); <?php } ?>" onMouseOut="<?php if (!$fons_maniobra_esc1_excepcio) {  ?> javascript:hide('tooltip_fons_maniobra_esc1'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($fons_maniobra_esc1_excepcio) echo '-'; else echo $fons_maniobra_esc1; ?></div></div>
					<?php } ?>
					<?php if(!empty($fons_maniobra_esc2)){ ?>
					<div id="div_esc2_rati8" class="bolla_grisa capa_flotant3 bolles_dreta" style="z-index:1; cursor:<?php echo (!$fons_maniobra_esc2_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_fons_maniobra_esc2; ?>px;" onMouseOver="<?php if (!$fons_maniobra_esc2_excepcio) { ?> javascript:show('tooltip_fons_maniobra_esc2'); <?php } ?>" onMouseOut="<?php if (!$fons_maniobra_esc2_excepcio) {  ?> javascript:hide('tooltip_fons_maniobra_esc2'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($fons_maniobra_esc2_excepcio) echo '-'; else echo $fons_maniobra_esc2; ?></div></div>
					<?php } ?>
					<?php if(!empty($fons_maniobra_esc3)){ ?>
					<div id="div_esc3_rati8" class="bolla_taronja2 capa_flotant4 bolles_dreta" style="z-index:1; cursor:<?php echo (!$fons_maniobra_esc3_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_fons_maniobra_esc3; ?>px;"  onMouseOver="<?php if (!$fons_maniobra_esc3_excepcio) { ?> javascript:show('tooltip_fons_maniobra_esc3'); <?php } ?>" onMouseOut="<?php if (!$fons_maniobra_esc3_excepcio) {  ?> javascript:hide('tooltip_fons_maniobra_esc3'); <?php } ?>" ><div class="tooltip_negatiu"><?php if ($fons_maniobra_esc3_excepcio) echo '-'; else echo $fons_maniobra_esc3; ?></div></div>
					<?php } ?>
				</div>
				<span id="def_fons_man" class="definicions" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-left: 10px;margin-top:45px; width:390px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal;">
					<i>Relación entre la deuda a largo plazo y el activo no corriente</i>
				</span>
				<div class="capa_flotant0"  id="tooltip_fons_maniobra" style="color:#444; position: absolute;z-index:0;margin-top:40px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #ffa101; border-radius: 0px;<?php echo (count($array_fons_maniobra)==3 ? "width:275px; margin-left: 50px;" : (count($array_fons_maniobra)==2 ? "width:215px; margin-left: 90px; " : (count($array_fons_maniobra)==1 ? "width:155px;margin-left:110px; " : "width:70px;") )); ?> padding: 0px;">
					<table style="margin: 0px; font-size: 10px; width: 100%; margin-left: 8px;">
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
			</td>
			<td style="width: 15px;background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 100% 45%; cursor: help; " onMouseOver="javascript:show('def_fons_man');" onMouseOut="javascript:hide('def_fons_man');"></td>
			<td style="width: 150px" onMouseOver="javascript:show('def_fons_man');" onMouseOut="javascript:hide('def_fons_man');">Fondo de maniobra</td>
		</tr>
		<tr style="height: 30px;">
			<td style="border-bottom: 0.5px solid #999; "></td>
			<td style="border-bottom: 0.5px solid #999; "></td>
			<td style="border-bottom: 0.5px solid #999; border-right: 0.5px solid #999;"></td>
			<td style="border-bottom: 0.5px solid #999; "></td>
			<td style="border-bottom: 0.5px solid #999; "></td>
			<td style="border-bottom: 0.5px solid #999; "></td>
		</tr>
		</table>
		<table style="background-color: #fff;width: 1140px; margin-top: 0px !important" id="taula_resultats2">
		<tr>
			<td class="text-dreta" style="width: 150px; " onMouseOver="javascript:show('def_caixa');" onMouseOut="javascript:hide('def_caixa');">Ratio de caja</td>
			<td style="width: 15px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 0% 45%; cursor: help; " onMouseOver="javascript:show('def_caixa');" onMouseOut="javascript:hide('def_caixa');"></td>
			<td style="width: 400px; height: 130px; background: url('img/fons_taula.png') top no-repeat;  border-color: #fff; border-right: 0.5px solid #999;">
				<div style="position: relative;" id="rati9">
					<div id="div_esc0_rati9" class="bolla_taronja capa_flotant1" style="z-index:1; cursor:pointer;"><div class="tooltip_positiu" onMouseOver="<?php if (count($array_ratio_caixa)>0) { ?>javascript:show('tooltip_ratio_caixa');<?php } ?>" onMouseOut="<?php if (count($array_ratio_caixa)>0) { ?>javascript:hide('tooltip_ratio_caixa');<?php } ?>" ><?php if ($ratio_caixa_esc0_excepcio) echo '-'; else echo $ratio_caixa_esc0; ?></div></div>
					<?php 
					if(!empty($ratio_caixa_esc1)){ 
					?>
						<div id="div_esc1_rati9" class="bolla_negre capa_flotant2 bolles_dreta" style="z-index:1; cursor:<?php echo (!$ratio_caixa_esc1_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_ratio_caixa_esc1; ?>px;" onMouseOver="<?php if (!$ratio_caixa_esc1_excepcio) { ?> javascript:show('tooltip_ratio_caixa_esc1'); <?php } ?>" onMouseOut="<?php if (!$ratio_caixa_esc1_excepcio) {  ?> javascript:hide('tooltip_ratio_caixa_esc1'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($ratio_caixa_esc1_excepcio) echo '-'; else echo $ratio_caixa_esc1; ?></div></div>
					<?php } ?>
					<?php if(!empty($ratio_caixa_esc2)){ ?>
					<div id="div_esc2_rati9" class="bolla_grisa capa_flotant3 bolles_dreta" style="z-index:1; cursor:<?php echo (!$ratio_caixa_esc2_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_ratio_caixa_esc2; ?>px;" onMouseOver="<?php if (!$ratio_caixa_esc2_excepcio) { ?> javascript:show('tooltip_ratio_caixa_esc2'); <?php } ?>" onMouseOut="<?php if (!$ratio_caixa_esc2_excepcio) {  ?> javascript:hide('tooltip_ratio_caixa_esc2'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($ratio_caixa_esc2_excepcio) echo '-'; else echo $ratio_caixa_esc2; ?></div></div>
					<?php } ?>
					<?php if(!empty($ratio_caixa_esc3)){ ?>
					<div id="div_esc3_rati9" class="bolla_taronja2 capa_flotant4 bolles_dreta" style="z-index:1; cursor:<?php echo (!$ratio_caixa_esc3_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_ratio_caixa_esc3; ?>px;"  onMouseOver="<?php if (!$ratio_caixa_esc3_excepcio) { ?> javascript:show('tooltip_ratio_caixa_esc3'); <?php } ?>" onMouseOut="<?php if (!$ratio_caixa_esc3_excepcio) {  ?> javascript:hide('tooltip_ratio_caixa_esc3'); <?php } ?>" ><div class="tooltip_negatiu"><?php if ($ratio_caixa_esc3_excepcio) echo '-'; else echo $ratio_caixa_esc3; ?></div></div>
					<?php } ?>
				</div>
				<span id="def_caixa" class="definicions" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-left: 0px;margin-top:45px; width:390px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal;">
					<i>Relación entre el efectivo y otros activos líquidos equivalentes y el pasivo corriente</i>
				</span>
				<div class="capa_flotant0"  id="tooltip_ratio_caixa" style="color:#444; position: absolute;z-index:0;margin-top:40px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #ffa101; border-radius: 0px;<?php echo (count($array_ratio_caixa)==3 ? "width:275px; margin-left: 50px;" : (count($array_ratio_caixa)==2 ? "width:215px; margin-left: 90px; " : (count($array_ratio_caixa)==1 ? "width:155px;margin-left:110px; " : "width:70px;") )); ?> padding: 0px;">
					<table style="margin: 0px; font-size: 10px; width: 100%; margin-left: 8px;">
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
			</td>
			<td style="width: 400px; height: 130px; background: url('img/fons_taula.png') top no-repeat; background-position-x:6px;">
				<div style="position: relative;" id="rati13">
					<div id="div_esc0_rati13" class="bolla_taronja capa_flotant1" style="z-index:1; cursor:pointer;"><div class="tooltip_positiu" onMouseOver="<?php if (count($array_rati_deute)>0) { ?>javascript:show('tooltip_rati_deute');<?php } ?>" onMouseOut="<?php if (count($array_rati_deute)>0) { ?>javascript:hide('tooltip_rati_deute');<?php } ?>" ><?php if ($rati_deute_esc0_excepcio) echo '-'; else echo $rati_deute_esc0; ?></div></div>
					<?php 
					if(!empty($rati_deute_esc1)){ 
					?>
						<div id="div_esc1_rati13" class="bolla_negre capa_flotant2 bolles_dreta" style="z-index:1; cursor:<?php echo (!$rati_deute_esc1_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_rati_deute_esc1; ?>px;" onMouseOver="<?php if (!$rati_deute_esc1_excepcio) { ?> javascript:show('tooltip_rati_deute_esc1'); <?php } ?>" onMouseOut="<?php if (!$rati_deute_esc1_excepcio) {  ?> javascript:hide('tooltip_rati_deute_esc1'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($rati_deute_esc1_excepcio) echo '-'; else echo $rati_deute_esc1; ?></div></div>
					<?php } ?>
					<?php if(!empty($rati_deute_esc2)){ ?>
					<div id="div_esc2_rati13" class="bolla_grisa capa_flotant3 bolles_dreta" style="z-index:1; cursor:<?php echo (!$rati_deute_esc2_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_rati_deute_esc2; ?>px;" onMouseOver="<?php if (!$rati_deute_esc2_excepcio) { ?> javascript:show('tooltip_rati_deute_esc2'); <?php } ?>" onMouseOut="<?php if (!$rati_deute_esc2_excepcio) {  ?> javascript:hide('tooltip_rati_deute_esc2'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($rati_deute_esc2_excepcio) echo '-'; else echo $rati_deute_esc2; ?></div></div>
					<?php } ?>
					<?php if(!empty($rati_deute_esc3)){ ?>
					<div id="div_esc3_rati13" class="bolla_taronja2 capa_flotant4 bolles_dreta" style="z-index:1; cursor:<?php echo (!$rati_deute_esc3_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_rati_deute_esc3; ?>px;"  onMouseOver="<?php if (!$rati_deute_esc3_excepcio) { ?> javascript:show('tooltip_rati_deute_esc3'); <?php } ?>" onMouseOut="<?php if (!$rati_deute_esc3_excepcio) {  ?> javascript:hide('tooltip_rati_deute_esc3'); <?php } ?>" ><div class="tooltip_negatiu"><?php if ($rati_deute_esc3_excepcio) echo '-'; else echo $rati_deute_esc3; ?></div></div>
					<?php } ?>
				</div>
				<span id="def_rati_deuta" class="definicions" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-left: 10px;margin-top:45px; width:390px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal;">
					<i>Peso relativo del pasivo corriente y no corriente sobre la estructura del pasivo total</i>
				</span>
				<div class="capa_flotant0"  id="tooltip_rati_deute" style="color:#444; position: absolute;z-index:0;margin-top:40px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #ffa101; border-radius: 0px;<?php echo (count($array_rati_deute)==3 ? "width:300px; margin-left: 40px;" : (count($array_rati_deute)==2 ? "width:240px; margin-left:65px; " : (count($array_rati_deute)==1 ? "width:180px;margin-left:75px; " : "width:95px;") )); ?>  padding: 0px;">
					<table style="margin: 0px; font-size: 10px; width: 100%; margin-left: 8px;">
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
			</td>
			<td style="width: 15px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 100% 45%; cursor: help; " onMouseOver="javascript:show('def_rati_deuta');" onMouseOut="javascript:hide('def_rati_deuta');"></td>
			<td style="width: 150px;" onMouseOver="javascript:show('def_rati_deuta');" onMouseOut="javascript:hide('def_rati_deuta');">Ratio deuda/capital</td>
		</tr>
		<tr>
			<td class="text-dreta" style="width: 150px; " onMouseOver="javascript:show('def_test_acid');" onMouseOut="javascript:hide('def_test_acid');">Test ácido</td>
			<td style="width: 15px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 0% 45%; cursor: help; " onMouseOver="javascript:show('def_test_acid');" onMouseOut="javascript:hide('def_test_acid');">
			</td>
			<td style="width: 400px; height: 130px; background: url('img/fons_taula.png') top no-repeat;  border-color: #fff; border-right: 0.5px solid #999;">
				<div style="position: relative;" id="rati10">
					<div id="div_esc0_rati10" class="bolla_taronja capa_flotant1" style="z-index:1; cursor:pointer;"><div class="tooltip_positiu" onMouseOver="<?php if (count($array_test_acid)>0) { ?>javascript:show('tooltip_test_acid');<?php } ?>" onMouseOut="<?php if (count($array_test_acid)>0) { ?>javascript:hide('tooltip_test_acid');<?php } ?>" ><?php if ($test_acid_esc0_excepcio) echo '-'; else echo $test_acid_esc0; ?></div></div>
					<?php 
					if(!empty($test_acid_esc1)){ 
					?>
						<div id="div_esc1_rati10" class="bolla_negre capa_flotant2 bolles_dreta" style="z-index:1; cursor:<?php echo (!$test_acid_esc1_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_test_acid_esc1; ?>px;" onMouseOver="<?php if (!$test_acid_esc1_excepcio) { ?> javascript:show('tooltip_test_acid_esc1'); <?php } ?>" onMouseOut="<?php if (!$test_acid_esc1_excepcio) {  ?> javascript:hide('tooltip_test_acid_esc1'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($test_acid_esc1_excepcio) echo '-'; else echo $test_acid_esc1; ?></div></div>
					<?php } ?>
					<?php if(!empty($test_acid_esc2)){ ?>
					<div id="div_esc2_rati10" class="bolla_grisa capa_flotant3 bolles_dreta" style="z-index:1; cursor:<?php echo (!$test_acid_esc2_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_test_acid_esc2; ?>px;" onMouseOver="<?php if (!$test_acid_esc2_excepcio) { ?> javascript:show('tooltip_test_acid_esc2'); <?php } ?>" onMouseOut="<?php if (!$test_acid_esc2_excepcio) {  ?> javascript:hide('tooltip_test_acid_esc2'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($test_acid_esc2_excepcio) echo '-'; else echo $test_acid_esc2; ?></div></div>
					<?php } ?>
					<?php if(!empty($test_acid_esc3)){ ?>
					<div id="div_esc3_rati10" class="bolla_taronja2 capa_flotant4 bolles_dreta" style="z-index:1; cursor:<?php echo (!$test_acid_esc3_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_test_acid_esc3; ?>px;"  onMouseOver="<?php if (!$test_acid_esc3_excepcio) { ?> javascript:show('tooltip_test_acid_esc3'); <?php } ?>" onMouseOut="<?php if (!$test_acid_esc3_excepcio) {  ?> javascript:hide('tooltip_test_acid_esc3'); <?php } ?>" ><div class="tooltip_negatiu"><?php if ($test_acid_esc3_excepcio) echo '-'; else echo $test_acid_esc3; ?></div></div>
					<?php } ?>
				</div>
				<span id="def_test_acid" class="definicions" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-left: 0px;margin-top:45px; width:390px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal;">
					<i>Relación entre el activo corriente, excepto existencias, y el pasivo corriente</i>
				</span>
				<div class="capa_flotant0"  id="tooltip_test_acid" style="color:#444; position: absolute;z-index:0;margin-top:40px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #ffa101; border-radius: 0px;<?php echo (count($array_test_acid)==3 ? "width:275px; margin-left: 50px;" : (count($array_test_acid)==2 ? "width:215px; margin-left: 90px; " : (count($array_test_acid)==1 ? "width:155px;margin-left:110px; " : "width:70px;") )); ?> padding: 0px;">
					<table style="margin: 0px; font-size: 10px; width: 100%; margin-left: 8px;">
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
			</td>
			<td style="width: 400px; height: 130px; background: url('img/fons_taula.png') top no-repeat; background-position-x:6px;">
				<div style="position: relative;" id="rati14">
					<div id="div_esc0_rati14" class="bolla_taronja capa_flotant1" style="z-index:1; cursor:pointer;"><div class="tooltip_positiu" onMouseOver="<?php if (count($array_cobertura_inter)>0) { ?>javascript:show('tooltip_cobertura_inter');<?php } ?>" onMouseOut="<?php if (count($array_cobertura_inter)>0) { ?>javascript:hide('tooltip_cobertura_inter');<?php } ?>" ><?php if ($cobertura_inter_esc0_excepcio) echo '-'; else echo $cobertura_inter_esc0; ?></div></div>
					<?php 
					if(!empty($cobertura_inter_esc1)){ 
					?>
						<div id="div_esc1_rati14" class="bolla_negre capa_flotant2 bolles_dreta" style="z-index:1; cursor:<?php echo (!$cobertura_inter_esc1_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_cobertura_inter_esc1; ?>px;" onMouseOver="<?php if (!$cobertura_inter_esc1_excepcio) { ?> javascript:show('tooltip_cobertura_inter_esc1'); <?php } ?>" onMouseOut="<?php if (!$cobertura_inter_esc1_excepcio) {  ?> javascript:hide('tooltip_cobertura_inter_esc1'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($cobertura_inter_esc1_excepcio) echo '-'; else echo $cobertura_inter_esc1; ?></div></div>
					<?php } ?>
					<?php if(!empty($cobertura_inter_esc2)){ ?>
					<div id="div_esc2_rati14" class="bolla_grisa capa_flotant3 bolles_dreta" style="z-index:1; cursor:<?php echo (!$cobertura_inter_esc2_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_cobertura_inter_esc2; ?>px;" onMouseOver="<?php if (!$cobertura_inter_esc2_excepcio) { ?> javascript:show('tooltip_cobertura_inter_esc2'); <?php } ?>" onMouseOut="<?php if (!$cobertura_inter_esc2_excepcio) {  ?> javascript:hide('tooltip_cobertura_inter_esc2'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($cobertura_inter_esc2_excepcio) echo '-'; else echo $cobertura_inter_esc2; ?></div></div>
					<?php } ?>
					<?php if(!empty($cobertura_inter_esc3)){ ?>
					<div id="div_esc3_rati14" class="bolla_taronja2 capa_flotant4 bolles_dreta" style="z-index:1; cursor:<?php echo (!$cobertura_inter_esc3_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_cobertura_inter_esc3; ?>px;"  onMouseOver="<?php if (!$cobertura_inter_esc3_excepcio) { ?> javascript:show('tooltip_cobertura_inter_esc3'); <?php } ?>" onMouseOut="<?php if (!$cobertura_inter_esc3_excepcio) {  ?> javascript:hide('tooltip_cobertura_inter_esc3'); <?php } ?>" ><div class="tooltip_negatiu"><?php if ($cobertura_inter_esc3_excepcio) echo '-'; else echo $cobertura_inter_esc3; ?></div></div>
					<?php } ?>
				</div>
				<span id="def_cobertura" class="definicions" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-left: 10px;margin-top:45px; width:390px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal;">
					<i>Relación entre los resultados ordinarios antes de impuestos e intereses y los gastos financieros</i>
				</span>
				<div class="capa_flotant0"  id="tooltip_cobertura_inter" style="color:#444; position: absolute;z-index:0;margin-top:40px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #ffa101; border-radius: 0px;<?php echo (count($array_cobertura_inter)==3 ? "width:275px; margin-left: 50px;" : (count($array_cobertura_inter)==2 ? "width:215px; margin-left: 90px; " : (count($array_cobertura_inter)==1 ? "width:155px;margin-left:110px; " : "width:70px;") )); ?> padding: 0px;">
					<table style="margin: 0px; font-size: 10px; width: 100%; margin-left: 8px;">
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
			</td>
			<td style="width: 15px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 100% 40%; cursor: help; " onMouseOver="javascript:show('def_cobertura');" onMouseOut="javascript:hide('def_cobertura');"></td>
			<td style="width: 150px;" onMouseOver="javascript:show('def_cobertura');" onMouseOut="javascript:hide('def_cobertura');">Cobertura de intereses</td>
		</tr>
		<tr>
			<td class="text-dreta" style="width: 150px;" onMouseOver="javascript:show('def_mitja_cobro');" onMouseOut="javascript:hide('def_mitja_cobro');">Periodo medio de cobro</td>
			<td style="width: 15px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 0% 40%; cursor: help; " onMouseOver="javascript:show('def_mitja_cobro');" onMouseOut="javascript:hide('def_mitja_cobro');"></td>
			<td style="width: 400px; height: 130px; background: url('img/fons_taula.png') top no-repeat;  border-color: #fff; border-right: 0.5px solid #999;">
				<div style="position: relative;" id="rati11">
					<div id="div_esc0_rati11" class="bolla_taronja capa_flotant1" style="z-index:1; cursor:pointer;"><div class="tooltip_positiu" onMouseOver="<?php if (count($array_mitja_cobra)>0) { ?>javascript:show('tooltip_mitja_cobra');<?php } ?>" onMouseOut="<?php if (count($array_mitja_cobra)>0) { ?>javascript:hide('tooltip_mitja_cobra');<?php } ?>" ><?php if ($mitja_cobra_esc0_excepcio) echo '-'; else echo $mitja_cobra_esc0; ?></div></div>
					<?php 
					if(!empty($mitja_cobra_esc1)){ 
					?>
						<div id="div_esc1_rati11" class="bolla_negre capa_flotant2 bolles_dreta" style="z-index:1; cursor:<?php echo (!$mitja_cobra_esc1_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_mitja_cobra_esc1; ?>px;" onMouseOver="<?php if (!$mitja_cobra_esc1_excepcio) { ?> javascript:show('tooltip_mitja_cobra_esc1'); <?php } ?>" onMouseOut="<?php if (!$mitja_cobra_esc1_excepcio) {  ?> javascript:hide('tooltip_mitja_cobra_esc1'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($mitja_cobra_esc1_excepcio) echo '-'; else echo $mitja_cobra_esc1; ?></div></div>
					<?php } ?>
					<?php if(!empty($mitja_cobra_esc2)){ ?>
					<div id="div_esc2_rati11" class="bolla_grisa capa_flotant3 bolles_dreta" style="z-index:1; cursor:<?php echo (!$mitja_cobra_esc2_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_mitja_cobra_esc2; ?>px;" onMouseOver="<?php if (!$mitja_cobra_esc2_excepcio) { ?> javascript:show('tooltip_mitja_cobra_esc2'); <?php } ?>" onMouseOut="<?php if (!$mitja_cobra_esc2_excepcio) {  ?> javascript:hide('tooltip_mitja_cobra_esc2'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($mitja_cobra_esc2_excepcio) echo '-'; else echo $mitja_cobra_esc2; ?></div></div>
					<?php } ?>
					<?php if(!empty($mitja_cobra_esc3)){ ?>
					<div id="div_esc3_rati11" class="bolla_taronja2 capa_flotant4 bolles_dreta" style="z-index:1; cursor:<?php echo (!$mitja_cobra_esc3_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_mitja_cobra_esc3; ?>px;"  onMouseOver="<?php if (!$mitja_cobra_esc3_excepcio) { ?> javascript:show('tooltip_mitja_cobra_esc3'); <?php } ?>" onMouseOut="<?php if (!$mitja_cobra_esc3_excepcio) {  ?> javascript:hide('tooltip_mitja_cobra_esc3'); <?php } ?>" ><div class="tooltip_negatiu"><?php if ($mitja_cobra_esc3_excepcio) echo '-'; else echo $mitja_cobra_esc3; ?></div></div>
					<?php } ?>
				</div>
				<span id="def_mitja_cobro" class="definicions" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-left: 0px;margin-top:45px; width:390px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal;">
					<i>Días de facturación necesarios para financiar la deuda comercial y otras cuentas a cobrar</i>
				</span>
				<div class="capa_flotant0"  id="tooltip_mitja_cobra" style="color:#444; position: absolute;z-index:0;margin-top:40px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #ffa101; border-radius: 0px;<?php echo (count($array_mitja_cobra)==3 ? "width:275px; margin-left: 50px;" : (count($array_mitja_cobra)==2 ? "width:215px; margin-left: 90px; " : (count($array_mitja_cobra)==1 ? "width:155px;margin-left:110px; " : "width:70px;") )); ?> padding: 0px;">
					<table style="margin: 0px; font-size: 10px; width: 100%; margin-left: 8px;">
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
			</td>
			<td style="width: 400px; height: 130px; background: url('img/fons_taula.png') top no-repeat; background-position-x:6px;">
				<div style="position: relative;" id="rati15">
					<div id="div_esc0_rati15" class="bolla_taronja capa_flotant1" style="z-index:1; cursor:pointer;"><div class="tooltip_positiu" onMouseOver="<?php if (count($array_cobertura_deuta)>0) { ?>javascript:show('tooltip_cobertura_deuta');<?php } ?>" onMouseOut="<?php if (count($array_cobertura_deuta)>0) { ?>javascript:hide('tooltip_cobertura_deuta');<?php } ?>" ><?php if ($cobertura_deuta_esc0_excepcio) echo '-'; else echo $cobertura_deuta_esc0; ?></div></div>
					<?php 
					if(!empty($cobertura_deuta_esc1)){ 
					?>
						<div id="div_esc1_rati15" class="bolla_negre capa_flotant2 bolles_dreta" style="z-index:1; cursor:<?php echo (!$cobertura_deuta_esc1_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_cobertura_deuta_esc1; ?>px;" onMouseOver="<?php if (!$cobertura_deuta_esc1_excepcio) { ?> javascript:show('tooltip_cobertura_deuta_esc1'); <?php } ?>" onMouseOut="<?php if (!$cobertura_deuta_esc1_excepcio) {  ?> javascript:hide('tooltip_cobertura_deuta_esc1'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($cobertura_deuta_esc1_excepcio) echo '-'; else echo $cobertura_deuta_esc1; ?></div></div>
					<?php } ?>
					<?php if(!empty($cobertura_deuta_esc2)){ ?>
					<div id="div_esc2_rati15" class="bolla_grisa capa_flotant3 bolles_dreta" style="z-index:1; cursor:<?php echo (!$cobertura_deuta_esc2_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_cobertura_deuta_esc2; ?>px;" onMouseOver="<?php if (!$cobertura_deuta_esc2_excepcio) { ?> javascript:show('tooltip_cobertura_deuta_esc2'); <?php } ?>" onMouseOut="<?php if (!$cobertura_deuta_esc2_excepcio) {  ?> javascript:hide('tooltip_cobertura_deuta_esc2'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($cobertura_deuta_esc2_excepcio) echo '-'; else echo $cobertura_deuta_esc2; ?></div></div>
					<?php } ?>
					<?php if(!empty($cobertura_deuta_esc3)){ ?>
					<div id="div_esc3_rati15" class="bolla_taronja2 capa_flotant4 bolles_dreta" style="z-index:1; cursor:<?php echo (!$cobertura_deuta_esc3_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_cobertura_deuta_esc3; ?>px;"  onMouseOver="<?php if (!$cobertura_deuta_esc3_excepcio) { ?> javascript:show('tooltip_cobertura_deuta_esc3'); <?php } ?>" onMouseOut="<?php if (!$cobertura_deuta_esc3_excepcio) {  ?> javascript:hide('tooltip_cobertura_deuta_esc3'); <?php } ?>" ><div class="tooltip_negatiu"><?php if ($cobertura_deuta_esc3_excepcio) echo '-'; else echo $cobertura_deuta_esc3; ?></div></div>
					<?php } ?>
				</div>
				<span id="def_cobertura_cobro" class="definicions" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-left: 10px;margin-top:45px; width:390px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal;">
					<i>Relación entre la deuda ordinaria total y los recursos líquidos generados</i>
				</span>
				<div class="capa_flotant0"  id="tooltip_cobertura_deuta" style="color:#444; position: absolute;z-index:0;margin-top:40px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #ffa101; border-radius: 0px;<?php echo (count($array_cobertura_deuta)==3 ? "width:275px; margin-left: 50px;" : (count($array_cobertura_deuta)==2 ? "width:215px; margin-left: 90px; " : (count($array_cobertura_deuta)==1 ? "width:155px;margin-left:110px; " : "width:70px;") )); ?> padding: 0px;">
					<table style="margin: 0px; font-size: 10px; width: 100%; margin-left: 8px;">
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
			</td>
			<td style="width: 15px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 100% 40%; cursor: help; " onMouseOver="javascript:show('def_cobertura_cobro');" onMouseOut="javascript:hide('def_cobertura_cobro');"></td>
			<td style="width: 150px;" onMouseOver="javascript:show('def_cobertura_cobro');" onMouseOut="javascript:hide('def_cobertura_cobro');">Cobertura de la deuda</td>
		</tr>
		<tr>
			<td class="text-dreta" style="width: 150px; " onMouseOver="javascript:show('def_liquiditat');" onMouseOut="javascript:hide('def_liquiditat');">Liquidez</td>
			<td style="width: 15px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 0% 45%; cursor: help; " onMouseOver="javascript:show('def_liquiditat');" onMouseOut="javascript:hide('def_liquiditat');"></td>
			<td style="width: 400px;height: 130px; background: url('img/fons_taula.png') top no-repeat; border-color: #fff; border-right: 0.5px solid #999;">
				<div style="position: relative;" id="rati12">
					<div id="div_esc0_rati12" class="bolla_taronja capa_flotant1" style="z-index:1; cursor:pointer;"><div class="tooltip_positiu" onMouseOver="<?php if (count($array_liquiditat)>0) { ?>javascript:show('tooltip_liquiditat');<?php } ?>" onMouseOut="<?php if (count($array_liquiditat)>0) { ?>javascript:hide('tooltip_liquiditat');<?php } ?>" ><?php if ($liquiditat_esc0_excepcio) echo '-'; else echo $liquiditat_esc0; ?></div></div>
					<?php 
					if(!empty($liquiditat_esc1)){ 
					?>
						<div id="div_esc1_rati12" class="bolla_negre capa_flotant2 bolles_dreta" style="z-index:1; cursor:<?php echo (!$liquiditat_esc1_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_liquiditat_esc1; ?>px;" onMouseOver="<?php if (!$liquiditat_esc1_excepcio) { ?> javascript:show('tooltip_liquiditat_esc1'); <?php } ?>" onMouseOut="<?php if (!$liquiditat_esc1_excepcio) {  ?> javascript:hide('tooltip_liquiditat_esc1'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($liquiditat_esc1_excepcio) echo '-'; else echo $liquiditat_esc1; ?></div></div>
					<?php } ?>
					<?php if(!empty($liquiditat_esc2)){ ?>
					<div id="div_esc2_rati12" class="bolla_grisa capa_flotant3 bolles_dreta" style="z-index:1; cursor:<?php echo (!$liquiditat_esc2_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_liquiditat_esc2; ?>px;" onMouseOver="<?php if (!$liquiditat_esc2_excepcio) { ?> javascript:show('tooltip_liquiditat_esc2'); <?php } ?>" onMouseOut="<?php if (!$liquiditat_esc2_excepcio) {  ?> javascript:hide('tooltip_liquiditat_esc2'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($liquiditat_esc2_excepcio) echo '-'; else echo $liquiditat_esc2; ?></div></div>
					<?php } ?>
					<?php if(!empty($liquiditat_esc3)){ ?>
					<div id="div_esc3_rati12" class="bolla_taronja2 capa_flotant4 bolles_dreta" style="z-index:1; cursor:<?php echo (!$liquiditat_esc3_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_liquiditat_esc3; ?>px;"  onMouseOver="<?php if (!$liquiditat_esc3_excepcio) { ?> javascript:show('tooltip_liquiditat_esc3'); <?php } ?>" onMouseOut="<?php if (!$liquiditat_esc3_excepcio) {  ?> javascript:hide('tooltip_liquiditat_esc3'); <?php } ?>" ><div class="tooltip_negatiu"><?php if ($liquiditat_esc3_excepcio) echo '-'; else echo $liquiditat_esc3; ?></div></div>
					<?php } ?>
				</div>
				<span id="def_liquiditat" class="definicions" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-left: 0px;margin-top:45px; width:390px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal;">
					<i>Relación entre el activo corriente y el pasivo corriente</i>
				</span>
				<div class="capa_flotant0"  id="tooltip_liquiditat" style="color:#444; position: absolute;z-index:0;margin-top:40px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #ffa101; border-radius: 0px;<?php echo (count($array_liquiditat)==3 ? "width:275px; margin-left: 50px;" : (count($array_liquiditat)==2 ? "width:215px; margin-left: 90px; " : (count($array_liquiditat)==1 ? "width:155px;margin-left:110px; " : "width:70px;") )); ?> padding: 0px;">
					<table style="margin: 0px; font-size: 10px; width: 100%; margin-left: 8px;">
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
			</td>
			<td style="width: 400px; height: 130px; background: url('img/fons_taula.png') top no-repeat; background-position-x:6px;">
				<div style="position: relative;" id="rati16">
					<div id="div_esc0_rati16" class="bolla_taronja capa_flotant1" style="z-index:1; cursor:pointer;"><div class="tooltip_positiu" onMouseOver="<?php if (count($array_solvencia)>0) { ?>javascript:show('tooltip_solvencia');<?php } ?>" onMouseOut="<?php if (count($array_solvencia)>0) { ?>javascript:hide('tooltip_solvencia');<?php } ?>" ><?php if ($solvencia_esc0_excepcio) echo '-'; else echo $solvencia_esc0; ?></div></div>
					<?php 
					if(!empty($solvencia_esc1)){ 
					?>
						<div id="div_esc1_rati16" class="bolla_negre capa_flotant2 bolles_dreta" style="z-index:1; cursor:<?php echo (!$solvencia_esc1_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_solvencia_esc1; ?>px;" onMouseOver="<?php if (!$solvencia_esc1_excepcio) { ?> javascript:show('tooltip_solvencia_esc1'); <?php } ?>" onMouseOut="<?php if (!$solvencia_esc1_excepcio) {  ?> javascript:hide('tooltip_solvencia_esc1'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($solvencia_esc1_excepcio) echo '-'; else echo $solvencia_esc1; ?></div></div>
					<?php } ?>
					<?php if(!empty($solvencia_esc2)){ ?>
					<div id="div_esc2_rati16" class="bolla_grisa capa_flotant3 bolles_dreta" style="z-index:1; cursor:<?php echo (!$solvencia_esc2_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_solvencia_esc2; ?>px;" onMouseOver="<?php if (!$solvencia_esc2_excepcio) { ?> javascript:show('tooltip_solvencia_esc2'); <?php } ?>" onMouseOut="<?php if (!$solvencia_esc2_excepcio) {  ?> javascript:hide('tooltip_solvencia_esc2'); <?php } ?>"  ><div class="tooltip_negatiu"><?php if ($solvencia_esc2_excepcio) echo '-'; else echo $solvencia_esc2; ?></div></div>
					<?php } ?>
					<?php if(!empty($solvencia_esc3)){ ?>
					<div id="div_esc3_rati16" class="bolla_taronja2 capa_flotant4 bolles_dreta" style="z-index:1; cursor:<?php echo (!$solvencia_esc3_excepcio ? "pointer" : "default"); ?>; margin-left: <?php echo $marge_solvencia_esc3; ?>px;"  onMouseOver="<?php if (!$solvencia_esc3_excepcio) { ?> javascript:show('tooltip_solvencia_esc3'); <?php } ?>" onMouseOut="<?php if (!$solvencia_esc3_excepcio) {  ?> javascript:hide('tooltip_solvencia_esc3'); <?php } ?>" ><div class="tooltip_negatiu"><?php if ($solvencia_esc3_excepcio) echo '-'; else echo $solvencia_esc3; ?></div></div>
					<?php } ?>
				</div>
				<span id="def_solvencia" class="definicions" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-left: 10px;margin-top:45px; width:390px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal;">
					<i>Relación entre el activo total y el pasivo total</i>
				</span>
				<div class="capa_flotant0"  id="tooltip_solvencia" style="color:#444; position: absolute;z-index:0;margin-top:40px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #ffa101; border-radius: 0px;<?php echo (count($array_solvencia)==3 ? "width:275px; margin-left: 50px;" : (count($array_solvencia)==2 ? "width:215px; margin-left: 90px; " : (count($array_solvencia)==1 ? "width:155px;margin-left:110px; " : "width:70px;") )); ?> padding: 0px;">
					<table style="margin: 0px; font-size: 10px; width: 100%; margin-left: 8px;">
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
			</td>
			<td style="width: 15px; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 10px; background-position: 100% 45%; cursor: help; " onMouseOver="javascript:show('def_solvencia');" onMouseOut="javascript:hide('def_solvencia');"></td>
			<td style="width: 150px;" onMouseOver="javascript:show('def_solvencia');" onMouseOut="javascript:hide('def_solvencia');">Solvencia</td>
		</tr>
		<tr style="height: 20px;">
			<td colspan="3" style="border-right: 0.5px solid #999;"></td>
			<td colspan="3"></td>
		</tr>
		<tfoot>
			<td colspan="3" width="50%;">Mi capacidad de respuesta a corto plazo <a class="mes_detall" style="margin-left: 50px; cursor: pointer" shref="#" onClick="document.location.href='ifinances_subseccions.php?id_form=<?php echo $id_form; ?>&subseccio=3';">[+ Detalle]</a></td>
			<td colspan="3">Mi capacidad de respuesta a largo plazo <a class="mes_detall" style="margin-left: 50px; cursor: pointer" shref="#" onClick="document.location.href='ifinances_subseccions.php?id_form=<?php echo $id_form; ?>&subseccio=4';">[+ Detalle]</a></td>
		</tfoot>
	</table>
	<div style="width: 1140px;">
		<!--<input type="button" class="btn width-20" id="save_img" style="float:right; margin-left: 10px;" value=">> Descargar PDF"/>-->
		<input type="button" class="btn2 width-20" style="float:right; margin-left: 10px; width: 170px;" onclick = "document.location.href='ifinances_form.php?id_form=<?php echo $id_form; ?>';" value="Volver a Mis datos"/>
	</div>
	
	
	<!-- TOOLTIPS BOLLES -->
	  <div class="caselles2 capa_flotant0"  id="tooltip_palan_operatiu_esc1" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #444; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $palan_operatiu_esc1; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_palan_operatiu_esc2" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #999; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $palan_operatiu_esc2; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_palan_operatiu_esc3" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #ffc664; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $palan_operatiu_esc3; ?></td>
			</tr>
		</table>
	  </div>



	  <div class="caselles2 capa_flotant0"  id="tooltip_palan_finan_esc1" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #444; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $palan_finan_esc1; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_palan_finan_esc2" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #999; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $palan_finan_esc2; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_palan_finan_esc3" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #ffc664; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $palan_finan_esc3; ?></td>
			</tr>
		</table>
	  </div>



	  <div class="caselles2 capa_flotant0"  id="tooltip_dif_rent_esc1" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #444; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $dif_rent_esc1; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_dif_rent_esc2" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #999; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $dif_rent_esc2; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_dif_rent_esc3" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #ffc664; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $dif_rent_esc3; ?></td>
			</tr>
		</table>
	  </div>



	  <div class="caselles2 capa_flotant0"  id="tooltip_carga_finan_esc1" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #444; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $carga_finan_esc1; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_carga_finan_esc2" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #999; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $carga_finan_esc2; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_carga_finan_esc3" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #ffc664; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $carga_finan_esc3; ?></td>
			</tr>
		</table>
	  </div>



	  <div class="caselles2 capa_flotant0"  id="tooltip_auto_finan_esc1" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #444; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $auto_finan_esc1; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_auto_finan_esc2" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #999; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $auto_finan_esc2; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_auto_finan_esc3" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #ffc664; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $auto_finan_esc3; ?></td>
			</tr>
		</table>
	  </div>



	  <div class="caselles2 capa_flotant0"  id="tooltip_endeutament_esc1" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #444; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $endeutament_esc1; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_endeutament_esc2" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #999; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $endeutament_esc2; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_endeutament_esc3" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #ffc664; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $endeutament_esc3; ?></td>
			</tr>
		</table>
	  </div>



	  <div class="caselles2 capa_flotant0"  id="tooltip_obligacions_lp_esc1" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #444; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $obligacions_lp_esc1; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_obligacions_lp_esc2" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #999; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $obligacions_lp_esc2; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_obligacions_lp_esc3" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #ffc664; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $obligacions_lp_esc3; ?></td>
			</tr>
		</table>
	  </div>



	  <div class="caselles2 capa_flotant0"  id="tooltip_fons_maniobra_esc1" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #444; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $fons_maniobra_esc1; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_fons_maniobra_esc2" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #999; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $fons_maniobra_esc2; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_fons_maniobra_esc3" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #ffc664; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $fons_maniobra_esc3; ?></td>
			</tr>
		</table>
	  </div>



	  <div class="caselles2 capa_flotant0"  id="tooltip_ratio_caixa_esc1" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #444; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $ratio_caixa_esc1; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_ratio_caixa_esc2" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #999; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $ratio_caixa_esc2; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_ratio_caixa_esc3" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #ffc664; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $ratio_caixa_esc3; ?></td>
			</tr>
		</table>
	  </div>



	  <div class="caselles2 capa_flotant0"  id="tooltip_test_acid_esc1" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #444; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $test_acid_esc1; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_test_acid_esc2" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #999; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $test_acid_esc2; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_test_acid_esc3" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #ffc664; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $test_acid_esc3; ?></td>
			</tr>
		</table>
	  </div>



	  <div class="caselles2 capa_flotant0"  id="tooltip_mitja_cobra_esc1" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #444; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $mitja_cobra_esc1; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_mitja_cobra_esc2" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #999; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $mitja_cobra_esc2; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_mitja_cobra_esc3" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #ffc664; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $mitja_cobra_esc3; ?></td>
			</tr>
		</table>
	  </div>



	  <div class="caselles2 capa_flotant0"  id="tooltip_liquiditat_esc1" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #444; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $liquiditat_esc1; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_liquiditat_esc2" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #999; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $liquiditat_esc2; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_liquiditat_esc3" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #ffc664; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $liquiditat_esc3; ?></td>
			</tr>
		</table>
	  </div>



	  <div class="caselles2 capa_flotant0"  id="tooltip_rati_deute_esc1" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #444; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $rati_deute_esc1; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_rati_deute_esc2" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #999; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $rati_deute_esc2; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_rati_deute_esc3" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #ffc664; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $rati_deute_esc3; ?></td>
			</tr>
		</table>
	  </div>



	  <div class="caselles2 capa_flotant0"  id="tooltip_cobertura_inter_esc1" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #444; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $cobertura_inter_esc1; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_cobertura_inter_esc2" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #999; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $cobertura_inter_esc2; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_cobertura_inter_esc3" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #ffc664; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $cobertura_inter_esc3; ?></td>
			</tr>
		</table>
	  </div>



	  <div class="caselles2 capa_flotant0"  id="tooltip_cobertura_deuta_esc1" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #444; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $cobertura_deuta_esc1; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_cobertura_deuta_esc2" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #999; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $cobertura_deuta_esc2; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_cobertura_deuta_esc3" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #ffc664; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $cobertura_deuta_esc3; ?></td>
			</tr>
		</table>
	  </div>



	  <div class="caselles2 capa_flotant0"  id="tooltip_solvencia_esc1" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #444; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $solvencia_esc1; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_solvencia_esc2" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #999; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $solvencia_esc2; ?></td>
			</tr>
		</table>
	  </div>
	  <div class="caselles2 capa_flotant0"  id="tooltip_solvencia_esc3" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-top:30px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal; border: 0.5px solid #ffc664; border-radius: 0px; width: 50px; padding: 0px; margin-left: -20px; text-align: center;">
			<table  style="margin: 0px; font-size: 13px; width: 100%;">
			<tr>
				<td style="font-size: 12px; text-align: center;"><?php echo $solvencia_esc3; ?></td>
			</tr>
		</table>
	  </div>
	<br/><br/><br/><br/><br/>
	<br/><br/><br/><br/><br/>
	<?php 
	$subseccio1 = "block";
	$subseccio2 = "block";
	$subseccio3 = "block";
	$subseccio4 = "block";
	include("ifinances_subseccions_pdf.php") 
	?>
</body>
</html>