<?php 
include_once('../../config_impulsa/config_recursos.php');
$idioma = 'es';
$es_patrono = 0;
$esblanc = 0;
if (isset($_GET["form"])) $esblanc = 1;
if (isset($_GET["es_patrono"])) $es_patrono = $_GET["es_patrono"];
if(!isset($_SESSION)) session_start();
if (isset($_GET["usu_joomla"])) {
	$usu_joomla = $_GET["usu_joomla"];
	$_SESSION["usu_joomla"] = $usu_joomla;
	$_SESSION["accept_terms"] = false;
	$_SESSION["es_patrono"] = $es_patrono;
	$_SESSION["esblanc"] = $esblanc;
}

$resultats ="";
$terms = 0;
if ($_GET["resultats"]==1) $resultats=1;
if (isset($_GET["terms"])) $terms = 1;
if (isset($_GET["es_patrono"])) $es_patrono = $_GET["es_patrono"];


/**** PRIMER DE TOT COMPROVAM SI L'USUARI HA ACCEPTAT ELS TERMES I CONDICIONS ****/
$query_terms = mysqli_num_rows(mysqli_query($mysqli, "SELECT * FROM icirchot_date_license WHERE id_usuari = " . $usu_joomla . " AND date_end>=DATE(NOW()) LIMIT 1"));

$terms = ($terms == 1 ? $terms : $query_terms);

//if ($id_usuari=="") 
	//echo "<script type='text/javascript'>parent.location = 'https://www.impulsabalears.org/index.php/recursos/i-aplicaciones/i-circhot/login';</script>";
	//echo "<script type='text/javascript'>parent.location = 'icirchot_form_es.php';</script>";
?>

<!DOCTYPE html>
<html>
   <head>
    <title>i|circhot</title>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<link rel="stylesheet" href="css/kube.css<?php echo '?'.mt_rand(); ?>" />
	<link rel="stylesheet" href="css/style.css<?php echo '?'.mt_rand(); ?>" />
    
	
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css">
	   
    <link rel='stylesheet prefetch' href='//cdnjs.cloudflare.com/ajax/libs/font-awesome/4.6.3/css/font-awesome.min.css'>
    <script src="//ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="//code.jquery.com/ui/1.11.0/jquery-ui.js"></script>
	<script type="text/javascript" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
	<script type="text/javascript" src="https://cdn.datatables.net/1.10.19/js/dataTables.bootstrap.min.js"></script>
    <link rel="stylesheet" href="//ajax.googleapis.com/ajax/libs/jqueryui/1.8.16/themes/base/jquery-ui.css">
	<link rel="stylesheet" href="css/custom.css?<?php echo '?'.mt_rand(); ?>" />
	<link rel="stylesheet" href="css/buttons.css?<?php echo '?'.mt_rand(); ?>" />
	<link href="css/multiselect-styles.css" rel="stylesheet" />
	<script type ="text/javascript">
		
			function inici_pagina(modal){
				$( document ).ready( function () {
					if (modal=="limit"){
						$('#modal_limit')[0].click();
					}else if (<?php echo $terms ?>==0) {
						if (modal =="form") {
							$('#modal_sense')[0].click();
						}else if (modal=="terms"){
							$('#modal_us')[0].click();
						}
					}

				});
			}
		
			function accept_terms(accept){
				if (accept) {
					$.ajax({
						type: "POST",
						url: "ajax_taules_usu.php",
						data: "tipus=llicencia&id_usuari=<?php echo $usu_joomla; ?>",
						success: function(result) {
							if (result.indexOf("ko")==-1) {
								 document.location = document.location.href.replace('#openModal_us','') + "&terms=ok";
							}else {
									alert(result);
							}
						}	
					});
					
				}else{
					parent.location = 'https://impulsabalears.org/es/area-privada/aplicaciones/circhot';
				}
			}

	</script>
	<?php 
	include('dades_form_usu.php'); ?>
	<script src="js/basics.js?<?php echo '?'.mt_rand(); ?>"></script>
	   
    <script type="text/javascript" src="js/jquery.multi-select.js"></script>
	<script type="text/javascript">
		/*** ON PAGE LOAD --> ACCEPT TERMS AND CONDITIONS ***/

		$( function () {
			/*DATATABLES*/
			$.extend( $.fn.dataTable.defaults, {
				ordering: false,
				"bLengthChange": false,
				"searching": false,
				"showNEntries" : false,
				"bInfo" : false
			} );

			$( document ).ready( function () {
				$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
				$( '.taula_dt' ).DataTable({
					"pageLength": 10,
					"oLanguage": {
						"sSearch": "Buscar:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;",
						"info" : "Ver más establecimientos",
						"sEmptyTable": "   ",
						"oPaginate": {
							//"sFirst": "<<",
							"sPrevious": "<",
							"sNext": ">",
							//"sLast": ">>"
						},
						"sInfo": "<br/>[Mostrando _END_ de _TOTAL_ establecimientos]",
						//"sEmptyTable": "No hay información disponible",
						//"sZeroRecords": "Sin resultados",
						"sInfoEmpty" : "",
						"sInfoFiltered" : ""
					},
					"columnDefs": [ {
							  "targets": 'no-sort',
							  "orderable": false,
						} ],
					"fnDrawCallback": function(oSettings) {
						if (oSettings._iDisplayLength+1 > oSettings.fnRecordsDisplay()) {
							$(oSettings.nTableWrapper).find('.dataTables_paginate').hide();
						}
					}
				});
				
				$( '#table_bb2_p1' ).DataTable({
					"pageLength": 90,
					"oLanguage": {
						"sSearch": "Buscar:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;",
						"info" : "Ver más establecimientos",
						"oPaginate": {
							//"sFirst": "<<",
							"sPrevious": "<",
							"sNext": ">",
							//"sLast": ">>"
						},
						"sInfo": "<br/>[Mostrando _END_ de _TOTAL_ establecimientos]",
						//"sEmptyTable": "No hay información disponible",
						//"sZeroRecords": "Sin resultados",
						"sInfoEmpty" : "",
						"sInfoFiltered" : ""
					},
					"columnDefs": [ {
							  "targets": 'no-sort',
							  "orderable": false,
						} ],
					"fnDrawCallback": function(oSettings) {
						if (oSettings._iDisplayLength+1 > oSettings.fnRecordsDisplay()) {
							$(oSettings.nTableWrapper).find('.dataTables_paginate').hide();
						}
					}
				});
				
				
			});
		});

		
		//});
	</script>
		<?php include('js/control_camps_usu.php'); ?>

</head>
<body style="padding:0 !important; width: 1100px;">
		<h1 style="font-weight:bold;">Mi estrategia de circularidad</h1>
		<p>En esta sección, las compañías hoteleras introducen la información sobre el comportamiento de su negocio para cada uno de los pilares estratégicos (o <i>building blocks</i>, BBs) y vectores que determinan su progreso circular.</p>
		<p>Para acceder a este contenido es necesario completar y cerrar el módulo inicial ‘Mi compañía’, el cual recoge información general sobre la capacidad y la operativa de la empresa en Balears. A partir de este momento, se permite acceder indistintamente a los diferentes apartados del formulario, que puede ser completado en tantas sesiones como se considere necesario.</p>
		<p><b>Nuevo en esta versión:</b> la aplicación permite guardar hasta tres formularios completos por usuario, de manera que, posteriormente, pueden ser recuperados como plantillas en futuros ejercicios de autodiagnóstico. </p>
	<center>	
		<div class="g-buttons" style="width: 1100px; border-bottom: 1px solid #444; border-top: 1px solid #444; padding-bottom: 20px;">
			<br/>
			<img src="img/icona_60.png" style="margin-right: 10px; float: left; width: 60px;"/>
			<button class="mi_compania" id="btn_compania" style="" onClick="canvia_seccio(this.id);">
				<div style="margin-top: 0px;float:left;margin-left: 60px;font-family: Inter,Arial,sans-serif;font-size: 14px; color: #fff;">MI COMPAÑÍA</div>
			</button>
			<button class="boto_no_iniciat" id="btn_bb1" style="" onClick="canvia_seccio(this.id);">
				<div style="width: 50px;height: 58px;  text-align:center;color:#444; background-color: #fff; display: table-cell;vertical-align: middle;margin-left: -5px;font-family: Inter,Arial,sans-serif;font-size: 14px; padding: 0px;">BB1</div>
				<div style="margin-top: -50px;float:left;margin-left: 55px;font-family: Inter,Arial,sans-serif;font-size: 14px; color: #fff;">RECURSOS DISPONIBLES<br><span style="font-size: 12px; padding-top: 3px; float: right">[Preguntas: <?php echo $respostes_bb1; ?>/10]</span></div>
			</button>
			<button class="boto_no_iniciat" id="btn_bb2" onClick="canvia_seccio(this.id);">
				<div style="width: 50px;height: 58px;  text-align:center;color:#444; background-color: #fff; display: table-cell;vertical-align: middle;margin-left: -5px;font-family: Inter,Arial,sans-serif;font-size: 14px; padding: 0px;">BB2</div>
				<div style="margin-top: -50px;float:left;margin-left: 70px;font-family: Inter,Arial,sans-serif;font-size: 14px; color: #fff;">PROCESOS INTERNOS<br><span style="font-size: 12px; padding-top: 3px; float: right">[Preguntas: <?php echo $respostes_bb2; ?>/12]</span></div>
			</button>
			<button class="boto_no_iniciat" id="btn_bb3" onClick="canvia_seccio(this.id);">
				<div style="width: 50px;height: 58px; text-align:center;color:#444; background-color: #fff; display: table-cell;vertical-align: middle;margin-left: -5px;font-family: Inter,Arial,sans-serif;font-size: 14px; padding: 0px;">BB3</div>
				<div style="margin-top: -50px;float:left;margin-left: 50px;font-family: Inter,Arial,sans-serif;font-size: 14px; color: #fff;">PRINCIPALES <i>STAKEHOLDERS</i><br><span style="font-size: 12px; padding-top: 3px; float: right">[Preguntas: <?php echo $respostes_bb3; ?>/11]</span></div>
			</button>
		</div>
	</center>
	 <form method="post" name="form_impulsa" id="form_impulsa" class="forms forms-inline-list" style="margin-top:0px; width: 1100px;" >
          <!-- action="resultats.php" onSubmit="return validacio_formulari();"-->
         <fieldset ID="mi_compania">
			 <div style="width: 100%; text-align: center; border: 1px solid #ffa101; color: #ffa101; <?php if ($status==0 || $id_usuari==19) echo "display:none"; ?>">FORMULARIO CERRADO</div>
			 <p style="font-size: 13px; text-align: justify; margin-top: 10px;"><span style="color:#ffa101;">[</span>Es imprescindible completar y guardar la información de este módulo para desbloquear el contenido de los <i>building blocks</i>. Esta información tan solo será utilizada para relativizar la <i>performance</i>, tanto de la compañía como de sus establecimientos, de acuerdo con su tamaño para asegurar, así, una correcta interpretación de los resultados agregados. A lo largo del proceso de respuesta, podrás volver a este módulo y modificar la información.<span style="color:#ffa101;">]</span><br/></p>
			<div>
				<span class="width-20" style="float: left;">Denominación compañía</span>
				<input type="text" class="width-55" id="nom_compania" style="vertical-align: middle;" maxlength="25" value="<?php echo $empresa; ?>"/>
			</div><BR/>
				<div style="display:<?php if (count($form)==0) echo "none;"; else echo "block;"; ?>">
					<span class="width-100" style="background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 15px; background-position: 100% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_portfolio');" onMouseOut="javascript:hide('tooltip_portfolio');"><i>Portfolio</i> de establecimiento en Balears&nbsp;&nbsp;&nbsp;&nbsp;</span> 
					<table style="width: 84%; margin-top: -30px;" id="taula_establiments" class="table taula_dt">
						<thead>
							<td style="display: none;"></td>
							<td style="width: 50%;">Denominación</td>
							<td style="width: 20%;">Habitaciones</td>
							<td style="width: 20%;">Pernoctaciones</td>
							<?php if (!$status) { ?><td></td> <?php } ?>
							<!--<td></td>-->
						</thead> 
						<?php for ($i=0; $i<count($array_hotels); $i++) { ?>
							<tr>
								<td style="display: none;"><input type="hidden" id="est_<?php echo $array_hotels[$i]["id"]; ?>" value="<?php echo $array_hotels[$i]["id"]; ?>"/></td>
								<td><input type="text" class="width-100" id="estnom_<?php echo $array_hotels[$i]["id"]; ?>" value="<?php echo $array_hotels[$i]["establiment"]; ?>"/></td>
								<td><input type="text" class="width-100" id="esthab_<?php echo $array_hotels[$i]["id"]; ?>" value="<?php echo (strlen($array_hotels[$i]["habitacions"])==0 ? "" : number_format($array_hotels[$i]["habitacions"],0,",",".")); ?>"></td>
								<td><input type="text" class="width-100" id="estper_<?php echo $array_hotels[$i]["id"]; ?>" value="<?php echo (strlen($array_hotels[$i]["pernoctacions"])==0 ? "" : number_format($array_hotels[$i]["pernoctacions"],0,",",".")); ?>"/></td>
								<!--<td style="padding: 0px;"><img style="cursor: pointer" src="img/edit_icon.png" onclick="edit_taula('<?php echo $array_hotels[$i]["id"]; ?>')"/></td>-->
								<?php if (!$status) { ?><td style="padding: 0px; margin-left: 20px;"><input type="button" class="btn2 width-10" value="Eliminar" onclick="delete_taula('<?php echo $array_hotels[$i]["id"]; ?>')"/></td> <?php } ?>
							</tr>
						<?php } ?>
						<tfoot id="add_est" style="border-top: 1px dashed #dddddd;">
							<td><input type="text" class="width-100" id="add_estnom"/></td>
							<td><input type="text" class="width-100" id="add_esthab"/></td>
							<td><input type="text" class="width-100" id="add_estper"/></td>
							<?php if (!$status) { ?><td style="padding: 0px;"><input type="button" class="btn width-10" value="Introducir"  onclick="add_taula();"/></td><?php } ?>
							<!--<td style="padding: 0px; padding-left: 2px;"></td>-->
						</tfoot>
					</table>
			<span id="error_mi_compania" style="color:red;"></span>
				</div>
				<input type="button" id="denominacio_btn" class="btn width-10" style="width: 120px;" value="GUARDAR" <?php if ($status==1) echo "disabled"; ?> onclick="save_micompania();"/>
		 </fieldset>
		 <!--BB1 RECURSOS DISPONIBLES-->
		 <fieldset ID="bb1">
			 <div style="width: 100%; text-align: center; border: 1px solid #ffa101; color: #ffa101;  <?php if ($status==0) echo "display:none"; ?>">FORMULARIO CERRADO</div>
			 <p style="font-size: 13px; text-align: justify; margin-top: 10px;"><span style="color:#ffa101;">[</span>Es necesario hacer uso del botón ‘Guardar’ en cada una de las preguntas siempre que se complete o se modifique parte de su contenido. Al haber completado el formulario se activará el botón ‘Finalizar i|CIRCHOT’, a través del que podrás dar por cerrado tu proceso de respuesta, no pudiéndose introducir ya ningún tipo de modificación.<span style="color:#ffa101;">]</span><br/></p>
			 <br/>
			 <?php include("icirchot_bb1_es.php"); ?>
		 </fieldset>
		 <fieldset ID="bb2">
			 <div style="width: 100%; text-align: center; border: 1px solid #ffa101; color: #ffa101;  <?php if ($status==0) echo "display:none"; ?>">FORMULARIO CERRADO</div>
			 <p style="font-size: 13px; text-align: justify; margin-top: 10px;"><span style="color:#ffa101;">[</span>Es necesario hacer uso del botón ‘Guardar’ en cada una de las preguntas siempre que se complete o se modifique parte de su contenido. Al haber completado el formulario se activará el botón ‘Finalizar i|CIRCHOT’, a través del que podrás dar por cerrado tu proceso de respuesta, no pudiéndose introducir ya ningún tipo de modificación.<span style="color:#ffa101;">]</span><br/></p>
			 <br/>
			 <?php include("icirchot_bb2_es.php"); ?>
		 </fieldset>
		 <fieldset ID="bb3">
			 <div style="width: 100%; text-align: center; border: 1px solid #ffa101; color: #ffa101;  <?php if ($status==0) echo "display:none"; ?>">FORMULARIO CERRADO</div>
			 <p style="font-size: 13px; text-align: justify; margin-top: 10px;"><span style="color:#ffa101;">[</span>Es necesario hacer uso del botón ‘Guardar’ en cada una de las preguntas siempre que se complete o se modifique parte de su contenido. Al haber completado el formulario se activará el botón ‘Finalizar i|CIRCHOT’, a través del que podrás dar por cerrado tu proceso de respuesta, no pudiéndose introducir ya ningún tipo de modificación.<span style="color:#ffa101;">]</span><br/></p>
			 <br/>
			 <?php include("icirchot_bb3_es.php"); ?>
		 </fieldset>
		 <hr/>
		 <span class="width-50" style="float: left; color:#ffa101; font-size:20px;">Guardar este formulario [opcional]</span><br/>
		 <p style="font-size: 13px; text-align: justify; margin-top: 10px;"><span style="color:#ffa101;">[</span>Si completas el formulario puedes ponerle un título y recuperarlo, posteriormente, como plantilla para futuros ejercicios de autodiagnóstico. Tu gestor de formularios admite guardar tres plantillas.<span style="color:#ffa101;">]</span><br/></p>
		 <span class="width-20" style="float: left;">Título de la plantilla</span>
		 <input type="text" class="width-55" id="titol_plantilla" style="vertical-align: middle;<?php if ($respostes_bb1+$respostes_bb2+$respostes_bb3!=33 || count($array_plantilles)>=3) echo "background-color:#ededed;" ?>" maxlength="50" value="" <?php if ($respostes_bb1+$respostes_bb2+$respostes_bb3!=33 || count($array_plantilles)>=3) echo "disabled" ?>/>
		 <?php if (count($array_plantilles)>=3 && ($respostes_bb1+$respostes_bb2+$respostes_bb3==33)) { ?>
			<br/>
			<p style="color:#f00; margin-top: 20px; "><span class="width-100" style="font-size:13px;">* Has alcanzado el límite de plantillas. Para guardar este formulario, haz clic en <a href="javascript:$('#modal_gestionar')[0].click();" onclick="$('#modal_gestionar')[0].click();" style="color:#f00; text-decoration:underline; font-size:13px;">Gestionar plantillas</a> y elimina una de las existentes. </span></p>
		 <?php } ?>
		 <!--<input type="button" id="save_bb1_p10" class="btn width-10" <?php if (($respostes_bb1+$respostes_bb2+$respostes_bb3!=33) || $status==1) echo "disabled"; ?> style="width: 200px;" value="GESTIONAR PLANTILLAS" onclick="tanca_questionari();"/>-->
		 <hr style="margin-top:30px; margin-bottom:30px;"/>
		 <input type="button" id="save_bb1_p10" class="btn width-10" <?php if (($respostes_bb1+$respostes_bb2+$respostes_bb3!=33) || $status==1) echo "disabled"; ?> style="width: 200px;" value="FINALIZAR I|CIRCHOT" onclick="tanca_questionari();"/>
	</form>
	  <div class="caselles"  id="tooltip_portfolio" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden;">
		 Datos del <i>&nbsp;portfolio&nbsp;</i> balear para el ejercicio 2022.
	  </div>
	
		
	<a href="#openModal_sense" id="modal_sense" style="display:none;">sense</a> 
	<div id="openModal_sense" class="modalDialog2">
		<div style="width:505px; padding:20px;">
		<center>
				<p style="color:#444; padding:5px; margin-bottom:10px; text-align: center; font-weight:bold; font-size:16px;">
					 Recuperar formulario
				</p>
						</center>
			<div style="padding:10px; text-align:justify; font-size:14px; font-style=italic; ">No tienes ningún formulario iniciado. A continuación, te mostramos los formularios que tienes guardados como plantillas. Los puedes recuperar (o eliminar, si ya no los necesitas) o acceder a un formulario en blanco. </div>
			<?php for ($i = 0; $i<count($array_plantilles); $i++) { ?>
				<p style="padding-left: 30px;" class="event_desc">			
					<span style="padding-right: 10px;"><span style="color: #ffa101;">•      </span><?php echo $array_plantilles[$i]["template_title"]; ?></span>
					<img class="btn2" src="img/delete_icon.png" style="padding: 3.4px; width:30px; margin-right: 15px;" onclick="ajax_elimina_plantilla(<?php echo $array_plantilles[$i]["id_form"]; ?>)" /></span>
					<span style="float: right; margin-right: 15px;"><input type="button" class="btn" value="Recuperar" style="text-transform: capitalize" onclick="recupera_formulari(<?php echo $array_plantilles[$i]["id_form"]; ?>,<?php echo $usu_joomla; ?>,<?php echo $terms; ?>);"/>
					
				</p>
			<?php } ?>
			<!--<p style="text-align: center;margin-bottom: 0.5em;"><input type="button" id="save_bb1_p10" class="btn" style="width: 300px; float: none;" value="Recuperar último formulario realizado" onclick="recupera_formulari(0,<?php echo $usu_joomla; ?>,<?php echo $terms; ?>);"/></p>
			<p style="text-align: center;margin-bottom: 0.5em;"><input type="button" id="save_bb1_p10" class="btn2" style="width: 300px; float: none; padding: 9px 10px;" value="Recuperar formulario información de base" onclick="recupera_formulari(1,<?php echo $usu_joomla; ?>,<?php echo $terms; ?>);"/></p>-->
			<?php if ($es_usuBase) { ?>
			<hr/>	
			<p style="padding-left: 30px;" class="event_desc">			
				<span style="padding-right: 10px;"><span style="color: #ffa101;">•      </span>Formulario <i>benchmark</i> 2022</span>
				<span style="float: right; margin-right: 60px;"><input type="button" class="btn" value="Recuperar" style="text-transform: capitalize" <?php if ($esIberostar==1) echo "Disabled" ?> onclick="recupera_formulari(<?php echo $plantilla2022["id_form"]; ?>,<?php echo $usu_joomla; ?>,<?php echo $terms; ?>);"/>
			</p>
			<p style="padding-left: 30px;" class="event_desc">				
				<span style="padding-right: 10px;"><span style="color: #ffa101;">•      </span>Formulario <i>benchmark</i> 2019</span>
				<span style="float: right; margin-right: 60px;"><input type="button" class="btn" value="Recuperar" style="text-transform: capitalize" onclick="recupera_formulari(<?php echo $plantilla2019["id_form"]; ?>,<?php echo $usu_joomla; ?>,<?php echo $terms; ?>);"/>
			</p>
			<?php } ?>
			<hr/>
			<p style="padding-left: 30px;" class="event_desc">				
				<span style="padding-right: 10px;"><span style="color: #ffa101;">•      </span>Formulario en blanco</span>
				<span style="float: right; margin-right: 60px;"><input type="button" class="btn" value="Abrir" style="text-transform: capitalize" onclick="recupera_formulari(0,<?php echo $usu_joomla; ?>,<?php echo $terms; ?>);"/>
			</p>
		</div>
	</div> 

	<a href="#openModal_gestionar" id="modal_gestionar" style="display:none;">sense</a> 
	<div id="openModal_gestionar" class="modalDialog2">
		<div style="width:505px; padding:20px;">
		<a href="#close" title="Close" class="close">X</a>
		<center>
				<p style="color:#444; padding:5px; margin-bottom:10px; text-align: center; font-weight:bold; font-size:16px;">
					 Gestionar plantillas
				</p>
						</center>
			<div style="padding:10px; text-align:justify; font-size:14px; font-style=italic; ">Elimina una de las plantillas existentes para guardar una nueva.</div>
			<?php for ($i = 0; $i<count($array_plantilles); $i++) { ?>
				<p style="padding-left: 30px;" class="event_desc">			
					<span style="padding-right: 10px;"><span style="color: #ffa101;">•      </span><?php echo $array_plantilles[$i]["template_title"]; ?></span>
					<img class="btn2" src="img/delete_icon.png" style="padding: 3.4px; width:30px; margin-right: 15px;" onclick="ajax_elimina_plantilla(<?php echo $array_plantilles[$i]["id_form"]; ?>)" /></span>
				</p>
			<?php } ?>
		</div>
	</div> 
	
	<!--Modal popup condicions d'ús i|CIRCHOT-->	
	<a href="#openModal_us" id="modal_us" style="display:none;">us</a> 
	<div id="openModal_us" class="modalDialog2">
		<div style="width:405px">
				<p style="color:#444; background:#fff; font-weight:bold; font-size:17px; padding:5px; margin-bottom:10px; text-align: center; padding-top:15px;">
				Términos y acuerdos de licencia <br/>de uso no comercial
				</p>
			
			<div style="padding:10px; overflow-y:scroll; max-height:250px;">
			<p style="margin-top:10px; margin-bottom:10px; color:#444; text-align:left;"><b>¡Gracias por elegir <span style="color:#ffa101">i|CIRCHOT</span> para medir el progreso circular de tu compañia! </b>
			<br/><br/>
			Fundació IMPULSA BALEARS es titular de esta aplicación. Antes de empezar, es necesario que leas y aceptes los términos del siguiente acuerdo de licencia de uso:
					<br/><p style="padding-left:15px; text-align:left;"><span style="color:#ffa101;">•	</span>Únicamente los usuarios que están registrados en esta plataforma web (<span style="color:#ffa101;">www.impulsabalears.org</span>) y suscriben los puntos de este acuerdo pueden empezar a utilizar <span style="color:#ffa101;">i|CIRCHOT</span>.</p>
						<p style="padding-left:15px; text-align:left;"><span style="color:#ffa101;">•	</span>Con independencia del medio, cualquier forma de reproducción, distribución, comunicación pública o transformación de esta aplicación, ya sea total o parcial e incluyendo su código fuente o compilado, solo puede ser realizada con la autorización del titular, salvo excepción prevista en la Ley. </p>
						<p style="padding-left:15px; text-align:left;"><span style="color:#ffa101;">•	</span>Sin perjuicio de lo anterior, cualquier uso de esta aplicación para una actividad de carácter no comercial y de tipo divulgativo, informativo, docente o académico, únicamente requerirá que el usuario identifique y realice la correspondiente atribución a su titular. </p>
						<p style="padding-left:15px; text-align:left;"><span style="color:#ffa101;">•	</span>Los patronos de IMPULSA BALEARS pueden hacer un uso ilimitado de i|CIRCHOT. Para el resto de los usuarios, el uso de la aplicación con carácter gratuito se limita a 15 autodiagnósticos en un año natural, a contar desde el primer uso. Si se excede este límite en un año natural o su uso se asocia a la ejecución y desarrollo de actividades de carácter comercial, se requerirá contactar con IMPULSA BALEARS para contratar la correspondiente licencia.</p>
						<p style="padding-left:15px; text-align:left;"><span style="color:#ffa101;">•	</span>IMPULSA BALEARS se reserva el derecho de modificar <span style="color:#ffa101">i|CIRCHOT</span> o lanzar nuevas versiones en cualquier momento.</p>
						<p style="padding-left:15px; text-align:left;"><span style="color:#ffa101;">•	</span>IMPULSA BALEARS, <span style="color:#ffa101">i|CIRCHOT</span> y sus correspondientes logotipos son marcas registradas de Fundació Impulsa Balears. </p>
						</p>
			</div>
			<p></p>
			<p style="text-align: center;margin-bottom: 0.5em;"><input type="button" id="accept_terms" class="btn" style="width: 300px; float: none;" value="Aceptar" onclick="accept_terms(true);"/></p>
			<p style="text-align: center;margin-bottom: 0.5em;"><input type="button" id="no_accept_terms" class="btn2" style="width: 300px; float: none; padding: 9px 10px;" value="Cancelar" onclick="accept_terms(false);"/></p>
		</div>
	</div> 


	<!--Modal límit d'autodiagnòstics gratuïts-->	
	<a href="#openModal_limit" id="modal_limit" style="display:none;">us</a> 
	<div id="openModal_limit" class="modalDialog2">
		<div style="width:405px">
				<p style="color:#444; background:#fff; font-weight:bold; font-size:17px; padding:5px; margin-bottom:10px; text-align: center; padding-top:15px;">
				Términos y acuerdos de licencia <br/>de uso no comercial
				</p>
			
			<div style="padding:20px; max-height:200px;">
			<p style="margin-top:10px; margin-bottom:10px; color:#444;"><b>Has llegado al límite anual de 15 autodiagnósticos hasta el próximo <?php echo date('d/m/Y',strtotime($date_limit)); ?></b>
			<br/><br/>Si deseas seguir utilizando i|CIRCHOT ponte en contacto con <a href="mailto:info@impulsabalears.org">info@impulsabalears.org</a> para solicitar más información sobre cómo contratar una licencia de uso comercial.
			</div>
			<p></p>
		</div>
	</div> 
</body>
<?php include("js/controls_inputs_usu.php"); ?>
	<!--<script src="https://code.jquery.com/jquery-1.12.4.min.js" integrity="sha384-nvAa0+6Qg9clwYCGGPpDQLVpLNn0fRaROjHqs13t4Ggj3Ez50XnGQqc/r8MhnRDZ" crossorigin="anonymous"></script>-->
	<script>
    $(function () {
		$('.selector_checkbox').multiSelect();
    });
	$( document ).ready( function () {
		setTimeout(() => {
		$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
	}, 1000);
	});	
	
</script>
</html>