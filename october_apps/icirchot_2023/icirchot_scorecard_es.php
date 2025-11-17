<?php 
include_once('../../config_impulsa/config_recursos.php');
$id_form = $_GET["id_form"];
$usu_joomla = $_GET["usu_joomla"];
$bb = $_GET["bb"];
$template = (!empty($_GET["template"]) ? $_GET["template"] : 0);
$idioma = 'es';
//error_reporting(0);
include('dades_sc.php')
?>

<!DOCTYPE html>
<html>
   <head>
    <title>i|circhot</title>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<link rel="stylesheet" href="css/kube.css<?php echo '?'.mt_rand(); ?>" />
	<link rel="stylesheet" href="css/style.css<?php echo '?'.mt_rand(); ?>" />
	
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css">
	<link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" />
	   
    <link rel='stylesheet prefetch' href='//cdnjs.cloudflare.com/ajax/libs/font-awesome/4.6.3/css/font-awesome.min.css'>
    <script src="//ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="//code.jquery.com/ui/1.11.0/jquery-ui.js"></script>
	<script type="text/javascript" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
	<script type="text/javascript" src="https://cdn.datatables.net/1.10.19/js/dataTables.bootstrap.min.js"></script>
    <link rel="stylesheet" href="//ajax.googleapis.com/ajax/libs/jqueryui/1.8.16/themes/base/jquery-ui.css">
	<link rel="stylesheet" href="css/custom.css?<?php echo '?'.mt_rand(); ?>" />
	<link rel="stylesheet" href="css/buttons.css?<?php echo '?'.mt_rand(); ?>" />
	<link rel="stylesheet" href="css/scorecard.css?<?php echo '?'.mt_rand(); ?>" />
	<link href="css/multiselect-styles.css" rel="stylesheet" />
	<script src="js/basics.js?<?php echo '?'.mt_rand(); ?>"></script>
	<script src="js/pagination.js?<?php echo '?'.mt_rand(); ?>"></script>
	   
    <script type="text/javascript" src="js/jquery.multi-select.js"></script>
	<script type="text/javascript">
		$.extend( $.fn.dataTable.defaults, {
			ordering: true,
			"bLengthChange": false,
			"searching": false,
			"showNEntries" : false,
			"bInfo" : false,
			"paging": false
		} );
		$(document).ready(function(){
			
			
			

			$( '#taula_bb1_i2_1' ).DataTable({
				"order": [[ 1, "desc" ]],
				"columnDefs": [ {
				   "targets": [ 0, 1, 2 ],
				   "orderable": false
				} ],
			});
			
			$( '#taula_bb1_i2_2' ).DataTable({
				"order": [[ 1, "desc" ]],
				"columnDefs": [ {
				   "targets": [ 0, 1, 2 ],
				   "orderable": false
				} ],
			});
			
			$( '#taula_bb1_i2_3' ).DataTable({
				"order": [[ 1, "desc" ]],
				"columnDefs": [ {
				   "targets": [ 0, 1, 2 ],
				   "orderable": false
				} ],
			});
			
			$( '#taula_bb1_p6_1' ).DataTable({
				"order": [[ 1, "desc" ]],
				"columnDefs": [ {
				   "targets": [ 0, 1, 2 ],
				   "orderable": false
				} ],
			});
			
			$( '#taula_bb1_p6_2' ).DataTable({
				"order": [[ 1, "desc" ]],
				"columnDefs": [ {
				   "targets": [ 0, 1, 2 ],
				   "orderable": false
				} ],
			});
			
			$( '#taula_bb1_p6_3' ).DataTable({
				"order": [[ 1, "desc" ]],
				"columnDefs": [ {
				   "targets": [ 0, 1, 2 ],
				   "orderable": false
				} ],
			});
			
			$( '#taula_bb2_p1' ).DataTable({
				"order": [[ 1, "desc" ]],
				"columnDefs": [ {
				   "targets": [ 0, 1, 2 ],
				   "orderable": false
				} ],
			});
			
			$( '#taula_bb2_p3' ).DataTable({
				"order": [[ 1, "desc" ]],
				"columnDefs": [ {
				   "targets": [ 0, 1, 2 ],
				   "orderable": false
				} ],
			});
			
			$( '#taula_bb2_p6' ).DataTable({
				"order": [[ 1, "desc" ]],
				"columnDefs": [ {
				   "targets": [ 0, 1, 2 ],
				   "orderable": false
				} ],
			});
			
			$( '#taula_bb2_p10' ).DataTable({
				"order": [[ 1, "desc" ]],
				"columnDefs": [ {
				   "targets": [ 0, 1, 2 ],
				   "orderable": false
				} ],
			});
			
			$( '#taula_bb2_p11' ).DataTable({
				"order": [[ 1, "asc" ]],
				"columnDefs": [ {
				   "targets": [ 0, 1, 2 ],
				   "orderable": false
				} ],
			});
			
			$( '#taula_bb2_p12' ).DataTable({
				"order": [[ 1, "desc" ]],
				"columnDefs": [ {
				   "targets": [ 0, 1, 2 ],
				   "orderable": false
				} ],
			});
			
			$( '#taula_bb3_p2' ).DataTable({
				"order": [[ 1, "desc" ]],
				"columnDefs": [ {
				   "targets": [ 0, 1, 2 ],
				   "orderable": false
				} ],
			});
			
			$( '#taula_bb3_p9' ).DataTable({
				"order": [[ 1, "desc" ]]
			});
			
			$("#taula_bb1_i2_1").paginationTdA({
				elemPerPage: 6
			});
			$("#taula_bb1_i2_2").paginationTdA({
				elemPerPage: 6
			});
			$("#taula_bb1_i2_3").paginationTdA({
				elemPerPage: 6
			});
			$("#taula_bb1_p6_1").paginationTdA({
				elemPerPage: 6
			});
			$("#taula_bb1_p6_2").paginationTdA({
				elemPerPage: 6
			});
			$("#taula_bb1_p6_3").paginationTdA({
				elemPerPage: 6
			});
			$("#taula_bb2_p1").paginationTdA({
				elemPerPage: 6
			});
			$("#taula_bb2_p3").paginationTdA({
				elemPerPage: 6
			});
			$("#taula_bb2_p6").paginationTdA({
				elemPerPage: 6
			});
			$("#taula_bb2_p10").paginationTdA({
				elemPerPage: 6
			});
			$("#taula_bb2_p11").paginationTdA({
				elemPerPage: 6
			});
			$("#taula_bb2_p12").paginationTdA({
				elemPerPage: 6
			});
			$("#taula_bb3_p2").paginationTdA({
				elemPerPage: 6
			});
			$("#taula_bb3_p9").paginationTdA({
				elemPerPage: 6
			});
			/*$( '#taula_bb1_i2_1' ).DataTable({
				"order": [[ 1, "desc" ]],
				"pageLength": 6,
				"oLanguage": {
					"sSearch": "Buscar:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;",
					"info" : "Veure més establiments",
					"sEmptyTable": "   ",
					"oPaginate": {
						//"sFirst": "<<",
						"sPrevious": "<",
						"sNext": ">",
						//"sLast": ">>"
					},
					"sInfo": "<br/>[Mostrant _END_ de _TOTAL_ establiments]",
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
			});*/

			
			
			<?php if ($bb == 1) { ?>
				$("#bb1").show();
				$("#bb2").hide();
				$("#bb3").hide();
				$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
			<?php }elseif ($bb == 2) { ?>
				$("#bb1").hide();
				$("#bb2").show();
				$("#bb3").hide();
				$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
			<?php }elseif ($bb == 3) { ?>
				$("#bb1").hide();
				$("#bb2").hide();
				$("#bb3").show();
				$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
			<?php } ?>
			
			
			  $(document).mousemove(function(e){
					var y = e.pageY+20;
					var x = e.pageX+20;
				  	if (x>800){
						x=e.pageX-300;
					}
				  	/*if (y>900){
						y = e.pagey-300;
					}*/
					$('.caselles').css('top', y).css('left', x);
				  $('.caselles2').css('top', y).css('left', e.pageX);

			  });
		});  
		
		function canvia_seccio(identificador){
			if (identificador=="btn_bb1"){
				document.location.href="icirchot_scorecard_es.php?bb=1&id_form=<?php echo $id_form; ?>&usu_joomla=<?php echo $usu_joomla; ?>&template=<?php echo $template; ?>";
			}else if (identificador=="btn_bb2"){
				document.location.href="icirchot_scorecard_es.php?bb=2&id_form=<?php echo $id_form; ?>&usu_joomla=<?php echo $usu_joomla; ?>&template=<?php echo $template; ?>";
			}else if (identificador=="btn_bb3"){
				document.location.href="icirchot_scorecard_es.php?bb=3&id_form=<?php echo $id_form; ?>&usu_joomla=<?php echo $usu_joomla; ?>&template=<?php echo $template; ?>";
			}
		}

		function update_template(identificador){
				document.location.href="icirchot_scorecard_es.php?bb=<?php echo $bb; ?>&id_form=<?php echo $id_form; ?>&usu_joomla=<?php echo $usu_joomla; ?>&template="+identificador;
		}
	</script>
</head>
<body style="padding:0 !important; width: 1100px;">
<h1 style="font-weight:bold;">Mi progreso circular</h1>
		<p>A través de esta sección, la compañía obtiene los resultados de su <i>performance</i> de acuerdo con los pilares (o <i>building blocks</i>, BBs) y vectores que determinan su progreso circular. Concretamente, el autodiagnóstico permite acceder a:</p>
		<p><span style="color:#ffa101">•</span> 	Las puntuaciones del índice de progreso circular de la compañía, así como de cada uno de los establecimientos de su <i>portfolio</i> en las islas, y situarlas respecto del <i>benchmark</i> de circularidad que aportan las ‘compañías referente’ del tejido balear.</p>
		<p><span style="color:#ffa101">•</span> 	El estado de los indicadores clave (o <i>key performance indicators</i>, KPIs) de la compañía, a través de una <i>balanced scorecard</i> que incluye recomendaciones sobre las pautas circulares a aplicar en la habitual toma de decisiones. </p>
		<p><b>Nuevo en esta versión:</b> la compañía puede evaluar el progreso de cada uno de los indicadores clave respecto de sus anteriores ejercicios de autodiagnóstico. </p>
		<p>Así mismo, es posible volver, en todo momento a la sección ‘Mi estrategia circular’ para modificar la información introducida y renovar los resultados del autodiagnóstico.</p>

	<center>	
		<div class="g-buttons" style="width: 1100px; border-top: 1px solid #444; padding-bottom: 20px;">
			<br/>
			<img src="img/icona_60.png" style="margin-right: 10px; float: left; width: 60px;"/>
			<button class="mi_compania_sc" id="btn_compania" style="line-height: 1.6;">
				<span style=" text-transform: uppercase"><?php echo $nom_companyia ?></span><br/>Scorecard
			</button>
			<button class="<?php if ($bb==1) echo "sc_actiu"; else echo "sc_inactiu"; ?>" id="btn_bb1" style="" onClick="canvia_seccio(this.id);">
				BB1 · Recursos disponibles
			</button>
			<button class="<?php if ($bb==2) echo "sc_actiu"; else echo "sc_inactiu"; ?>" id="btn_bb2" onClick="canvia_seccio(this.id);">
				BB2 · Procesos internos
			</button>
			<button class="<?php if ($bb==3) echo "sc_actiu"; else echo "sc_inactiu"; ?>" id="btn_bb3" onClick="canvia_seccio(this.id);">
				BB3 · Principales <i>stakeholders</i>
			</button>
		</div>
	</center>
	 <form method="post" name="form_impulsa" id="form_impulsa" class="forms forms-inline-list" style="margin-top:0px; width: 1100px;" >
    
		 <!--BB1 RECURSOS DISPONIBLES-->
		 <fieldset ID="bb1">
			 <?php include("icirchot_sc_bb1_es.php"); ?>
		 </fieldset>
		 <fieldset ID="bb2">
			 <?php include("icirchot_sc_bb2_es.php"); ?>
		 </fieldset>
		 <fieldset ID="bb3">
			 <?php include("icirchot_sc_bb3_es.php"); ?>
		 </fieldset>
	</form>
<div class="llegenda" style="display: block; margin-left: 20px; ">
<table style="width:50%;padding:10px; margin-left: 48px; float: left; margin-top: 0px;">
<tbody><tr>
	<td style="color: #ffa101;">Contribución <?php echo ($bb==1 ? "al potencial" : ($bb==2 ? "a la integración" : "al impacto")) ?> circular de la compañía: </td>
	<td style="padding-right: 5px;"><div style=" border-radius: 50%; -webkit-1ox-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box; background:#ffa101; height:15px; width:15px"></div></td><td style="padding-right: 10px;">Alta</td>
	<td style="padding-right: 5px;"><div style=" border-radius: 50%; -webkit-1ox-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box; background:#ccc; height:15px; width:15px"></div></td><td style="padding-right: 10px;">Media</td>
	<td style="padding-right: 5px;"><div style=" border-radius: 50%; -webkit-1ox-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box; background:#444; height:15px; width:15px"></div></td><td style="padding-right: 10px;">Baja</td>
</tr>
</tbody></table>
		
	<input type="button" id="volver" class="btn width-10" style="width: 230px; margin-left: 10px; float: right" onClick="window.open('https://impulsabalears.org/storage/app/uploads/public/64f/998/f6c/64f998f6cf923520124034.pdf')" value=" Consultar definición de KPIs"/>
	<input type="button" id="metodologia" class="btn width-10" style="width: 230px; margin-left: 10px; float: right" onClick="document.location.href='icirchot_resultats_es.php?bb=<?php echo $bb; ?>&id_form=<?php echo $id_form; ?>&usu_joomla=<?php echo $usu_joomla; ?>'" value="Revisar mis puntuaciones"/>
</div><br/>
	
<div id="botons_footer" style="border-top: 1px solid #444; display: block;	position: relative; top: 100px; width: 1140px; text-align: right; padding-top: 15px; padding-right: 39px;">
	<input type="button" id="pdf" class="btn2 width-10" style="width: 230px;" onclick="document.location.href='toPDF_es.php?id_form=<?php echo $id_form; ?>'" value="Descargar PDF"/>
	<input type="button" id="form" class="btn2 width-10" style="width: 230px; margin-right: 10px; padding-left: 7px;" onclick="document.location.href='icirchot_form_usu_es.php?resultats=1&usu_joomla=<?php echo $usu_joomla; ?>&es_patrono=<?php echo $_SESSION["es_patrono"]; ?>'" value="Volver a mi estrategia circular"/>
</div>
</body>
</html>
<script type="text/javascript">
$(document).ready(function(){
	
	setTimeout(() => {
		$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
	}, 1000);
});
</script>