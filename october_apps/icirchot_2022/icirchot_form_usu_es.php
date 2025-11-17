<?php 
include_once('../../config_impulsa/config_recursos_test.php');
$idioma = 'es';
if(!isset($_SESSION)) session_start();
if (isset($_GET["usu_joomla"])) {
	$usu_joomla = $_GET["usu_joomla"];
	$_SESSION["usu_joomla"] = $usu_joomla;
	$_SESSION["accept_terms"] = false;
}

$resultats ="";
$terms = 0;
if ($_GET["resultats"]==1) $resultats=1;
if (isset($_GET["terms"])) $terms = 1;

/**** PRIMER DE TOT COMPROVAM SI L'USUARI TE ALGUN FORM AMB ELS TERMES I CONDICIONS ACCEPTATS ****/
$query_terms = mysqli_num_rows(mysqli_query($mysqli, "SELECT accept_terms FROM icirchot_form_usu WHERE tipus = 1 AND accept_terms = 1 AND id_usuari = " . $usu_joomla . " LIMIT 1"));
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
					document.location = document.location.href.replace('#openModal_us','') + "&terms=ok";
				}else{
					parent.location = 'https://www.impulsabalears.org/index.php/recursos/i-aplicaciones/i-circhot';
				}
			}

			$(document).ready(function () {
				window.parent.document.getElementById('app_frame').style.minHeight ='2300px';
				window.parent.document.getElementById('app_frame').height = '2300px';
			})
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
		<p>A través de esta sección las compañías hoteleras pueden introducir la información relativa al comportamiento de su negocio para cada uno de los pilares estratégicos (o <i>building blocks</i>, BBs) y vectores que determinan su progreso circular.</p>
		<p>Para acceder a este contenido es necesario completar y cerrar el módulo inicial ‘Mi compañía’, el cual recoge información general sobre la capacidad y la operativa que la empresa lleva a cabo en Balears. A partir de este momento, se permite acceder indistintamente a los diferentes apartados del formulario, el cual puede ser completado en tantas sesiones como se considere necesario.</p>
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
			 <p style="font-size: 13px; text-align: justify; margin-top: 10px;"><span style="color:#ffa101;">[</span>Es imprescindible completar y guardar la información de este módulo para desbloquear el contenido de los <i>building blocks</i>. Esta información tan solo será utilizada para relativizar la <i>performance</i>, tanto de la compañía como de sus establecimientos, de acuerdo con su tamaño para asegurar, así, una correcta interpretación de los resultados agregados. A lo largo del proceso de respuesta, el usuario puede volver a este módulo y modificar la información.<span style="color:#ffa101;">]</span><br/></p>
			<div>
				<span class="width-20" style="float: left;">Denominación compañía</span>
				<input type="text" class="width-55" id="nom_compania" style="vertical-align: middle;" maxlength="25" value="<?php echo $empresa; ?>"/>
			</div><BR/>
				<div style="display:<?php if (count($form)==0) echo "none;"; else echo "block;"; ?>">
					<span class="width-100" style="background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 15px; background-position: 100% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_portfolio');" onMouseOut="javascript:hide('tooltip_portfolio');">Portfolio de establecimiento en Balears&nbsp;&nbsp;&nbsp;&nbsp;</span> 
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
								<?php if (!$status) { ?><td style="padding: 0px; padding-left: 2px;"><img style="cursor: pointer" src="img/delete_icon.png" style="width: 26px;" onclick="delete_taula('<?php echo $array_hotels[$i]["id"]; ?>')"/></td> <?php } ?>
							</tr>
						<?php } ?>
						<tfoot id="add_est" style="border-top: 1px dashed #dddddd;">
							<td><input type="text" class="width-100" id="add_estnom"/></td>
							<td><input type="text" class="width-100" id="add_esthab"/></td>
							<td><input type="text" class="width-100" id="add_estper"/></td>
							<?php if (!$status) { ?><td style="padding: 0px;"><img style="cursor: pointer" src="img/add_icon.png" onclick="add_taula();"/></td><?php } ?>
							<!--<td style="padding: 0px; padding-left: 2px;"></td>-->
						</tfoot>
					</table>
				</div>
				<input type="button" id="denominacio_btn" class="btn width-10" style="width: 120px;" value="GUARDAR" <?php if ($status==1) echo "disabled"; ?> onclick="save_micompania();"/>
		 </fieldset>
		 <!--BB1 RECURSOS DISPONIBLES-->
		 <fieldset ID="bb1">
			 <div style="width: 100%; text-align: center; border: 1px solid #ffa101; color: #ffa101;  <?php if ($status==0) echo "display:none"; ?>">FORMULARIO CERRADO</div>
			 <p style="font-size: 13px; text-align: justify; margin-top: 10px;"><span style="color:#ffa101;">[</span>Es necesario hacer uso del botón ‘Guardar’ en cada una de las preguntas siempre que se complete o se modifique parte de su contenido. Al haber completado el formulario se activará el botón ‘Finalizar i|CIRCHOT’, a través del que el usuario puede dar por cerrado su proceso de respuesta, no pudiéndose introducir ya ningún tipo de modificación.<span style="color:#ffa101;">]</span><br/></p>
			 <br/>
			 <?php include("icirchot_bb1_es.php"); ?>
		 </fieldset>
		 <fieldset ID="bb2">
			 <div style="width: 100%; text-align: center; border: 1px solid #ffa101; color: #ffa101;  <?php if ($status==0) echo "display:none"; ?>">FORMULARIO CERRADO</div>
			 <p style="font-size: 13px; text-align: justify; margin-top: 10px;"><span style="color:#ffa101;">[</span>Es necesario hacer uso del botón ‘Guardar’ en cada una de las preguntas siempre que se complete o se modifique parte de su contenido. Al haber completado el formulario se activará el botón ‘Finalizar i|CIRCHOT’, a través del que el usuario puede dar por cerrado su proceso de respuesta, no pudiéndose introducir ya ningún tipo de modificación.<span style="color:#ffa101;">]</span><br/></p>
			 <br/>
			 <?php include("icirchot_bb2_es.php"); ?>
		 </fieldset>
		 <fieldset ID="bb3">
			 <div style="width: 100%; text-align: center; border: 1px solid #ffa101; color: #ffa101;  <?php if ($status==0) echo "display:none"; ?>">FORMULARIO CERRADO</div>
			 <p style="font-size: 13px; text-align: justify; margin-top: 10px;"><span style="color:#ffa101;">[</span>Es necesario hacer uso del botón ‘Guardar’ en cada una de las preguntas siempre que se complete o se modifique parte de su contenido. Al haber completado el formulario se activará el botón ‘Finalizar i|CIRCHOT’, a través del que el usuario puede dar por cerrado su proceso de respuesta, no pudiéndose introducir ya ningún tipo de modificación.<span style="color:#ffa101;">]</span><br/></p>
			 <br/>
			 <?php include("icirchot_bb3_es.php"); ?>
		 </fieldset>
		 <hr/>
		 <input type="button" id="save_bb1_p10" class="btn width-10" <?php if (($respostes_bb1+$respostes_bb2+$respostes_bb3!=33) || $status==1) echo "disabled"; ?> style="width: 200px;" value="FINALIZAR I|CIRCHOT" onclick="tanca_questionari();"/>
	</form>
	  <div class="caselles"  id="tooltip_portfolio" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden;">
		 Datos del <i>&nbsp;portfolio&nbsp;</i> balear para el ejercicio 2019.
	  </div>
	
		
	<a href="#openModal_sense" id="modal_sense" style="display:none;">sense</a> 
	<div id="openModal_sense" class="modalDialog2">
		<div style="width:405px; padding:20px;">
		<center>
				<p style="color:#444; padding:5px; margin-bottom:10px; text-align: center; font-weight:bold; font-size:16px;">
					 Recuperar formulario
				</p>
						</center>
			<div style="padding:10px; ">No tiene ningún formulario iniciado. ¿Qué desea hacer?
			
			</div>
			<p style="text-align: center;margin-bottom: 0.5em;"><input type="button" id="save_bb1_p10" class="btn" style="width: 300px; float: none;" value="Recuperar último formulario realizado" onclick="recupera_formulari(0,<?php echo $usu_joomla; ?>,<?php echo $terms; ?>);"/></p>
			<p style="text-align: center;margin-bottom: 0.5em;"><input type="button" id="save_bb1_p10" class="btn2" style="width: 300px; float: none; padding: 9px 10px;" value="Recuperar formulario información de base" onclick="recupera_formulari(1,<?php echo $usu_joomla; ?>,<?php echo $terms; ?>);"/></p>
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
			<p style="margin-top:10px; margin-bottom:10px; color:#444;"><b>¡Gracias por elegir <span style="color:#ffa101">i|CIRCHOT</span> para medir el progreso circular de tu compañia! </b>
			<br/><br/>
			Fundació IMPULSA BALEARS es titular de esta aplicación. Antes de empezar, es necesario que leas y aceptes los términos del siguiente acuerdo de licencia de uso:
					<br/><p style="padding-left:15px;"><span style="color:#ffa101;">•	</span>Únicamente los usuarios que están registrados en esta plataforma web (<span style="color:#ffa101;">www.impulsabalears.org</span>) y suscriben los puntos de este acuerdo pueden empezar a utilizar <span style="color:#ffa101;">i|CIRCHOT</span>.</p>
						<p style="padding-left:15px;"><span style="color:#ffa101;">•	</span>Con independencia del medio, cualquier forma de reproducción, distribución, comunicación pública o transformación de esta aplicación, ya sea total o parcial e incluyendo su código fuente o compilado, solo puede ser realizada con la autorización del titular, salvo excepción prevista en la Ley. </p>
						<p style="padding-left:15px;"><span style="color:#ffa101;">•	</span>Sin perjuicio de lo anterior, cualquier uso de esta aplicación para una actividad de carácter no comercial y de tipo divulgativo, informativo, docente o académico, únicamente requerirá que el usuario identifique y realice la correspondiente atribución a su titular. </p>
						<p style="padding-left:15px;"><span style="color:#ffa101;">•	</span>En todos los casos, el uso de la aplicación con carácter gratuito se limita a 15 autodiagnósticos en un año natural, a contar desde el primer uso. Si se excede este límite en un año natural o su uso se asocia a la ejecución y desarrollo de actividades de carácter comercial, se requerirá contactar con IMPULSA BALEARS para contratar la correspondiente licencia.</p>
						<p style="padding-left:15px;"><span style="color:#ffa101;">•	</span>IMPULSA BALEARS se reserva el derecho de modificar <span style="color:#ffa101">i|CIRCHOT</span> o lanzar nuevas versiones en cualquier momento.</p>
						<p style="padding-left:15px;"><span style="color:#ffa101;">•	</span>IMPULSA BALEARS, <span style="color:#ffa101">i|CIRCHOT</span> y sus correspondientes logotipos son marcas registradas de Fundació Impulsa Balears. </p>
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
			<p style="margin-top:10px; margin-bottom:10px; color:#444;"><b>Has llegado al límite anual de 15 autodiagnósticos </b>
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
		
	
</script>
</html>