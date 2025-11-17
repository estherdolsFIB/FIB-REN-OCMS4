<?php 
include_once('../../config_impulsa/config_recursos_test.php');
$idioma = 'ca';
session_start();
if (isset($_GET["usu_joomla"])) {
	$usu_joomla = $_GET["usu_joomla"];
	$_SESSION["usu_joomla"] = $usu_joomla;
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
				
				window.parent.document.getElementById('app_frame').style.minHeight ='1900px';
				window.parent.document.getElementById('app_frame').height = '1900px';

				$( '.taula_dt' ).DataTable({
					"pageLength": 10,
					"oLanguage": {
						"sSearch": "Cercar:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;",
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
				});
				
				$( '#table_bb2_p1' ).DataTable({
					"pageLength": 90,
					"oLanguage": {
						"sSearch": "Cercar:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;",
						"info" : "Veure més establiments",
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
				});
				
				
			});
		});

		
		//});
	</script>
		<?php include('js/control_camps_usu_ca.php'); ?>

</head>
<body style="padding:0 !important; width: 1100px;">
		<h1 style="font-weight:bold;">La meva estratègia de circularitat</h1>
		<p>A través d’aquesta secció les companyies hoteleres poden introduir la informació relativa al comportament del seu negoci en cadascun dels pilars estratègics (o <i>building blocks</i>, BBs) i vectors que determinen el seu progrés circular.</p>
		<p>Per accedir a aquest contingut és necessari emplenar i tancar el mòdul inicial ‘La meva companyia’, el qual recull informació general referent a la capacitat i operativa que l’empresa duu a terme a les Balears. A partir d’aquest moment, es permet accedir indistintament als diferents apartats del formulari, el qual pot ser completat en tantes sessions com es consideri necessari.</p>
	<center>	
		<div class="g-buttons" style="width: 1100px; border-top: 1px solid #444; border-bottom: 1px solid #444; padding-bottom: 20px;">
			<br/>
			<img src="img/icona_60.png" style="margin-right: 10px; float: left; width: 60px;"/>
			<button class="mi_compania" id="btn_compania" style="" onClick="canvia_seccio(this.id);">
				<div style="margin-top: 0px;float:left;margin-left: 35px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px; color: #fff;">LA MEVA COMPANYIA</div>
			</button>
			<button class="boto_no_iniciat" id="btn_bb1" style="" onClick="canvia_seccio(this.id);">
				<div style="width: 50px;height: 58px;  text-align:center;color:#444; background-color: #fff; display: table-cell;vertical-align: middle;margin-left: -5px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px; padding: 0px;">BB1</div>
				<div style="margin-top: -50px;float:left;margin-left: 55px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px; color: #fff;">RECURSOS DISPONIBLES<br><span style="font-size: 12px; padding-top: 5px; float: right">[Preguntes: <?php echo $respostes_bb1; ?>/10]</span></div>
			</button>
			<button class="boto_no_iniciat" id="btn_bb2" onClick="canvia_seccio(this.id);">
				<div style="width: 50px;height: 58px;  text-align:center;color:#444; background-color: #fff; display: table-cell;vertical-align: middle;margin-left: -8px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px; padding: 0px;">BB2</div>
				<div style="margin-top: -50px;float:left;margin-left: 70px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px; color: #fff;">PROCESSOS INTERNS<br><span style="font-size: 12px; padding-top: 5px; float: right">[Preguntes: <?php echo $respostes_bb2; ?>/12]</span></div>
			</button>
			<button class="boto_no_iniciat" id="btn_bb3" onClick="canvia_seccio(this.id);">
				<div style="width: 50px;height: 58px; text-align:center;color:#444; background-color: #fff; display: table-cell;vertical-align: middle;margin-left: -5px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px; padding: 0px;">BB3</div>
				<div style="margin-top: -50px;float:left;margin-left: 50px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px; color: #fff;">PRINCIPALS <i>STAKEHOLDERS</i><br><span style="font-size: 12px; padding-top: 5px; float: right">[Preguntes: <?php echo $respostes_bb3; ?>/11]</span></div>
			</button>
		</div>
	</center>
	 <form method="post" name="form_impulsa" id="form_impulsa" class="forms forms-inline-list" style="margin-top:0px; width: 1100px;" >
          <!-- action="resultats.php" onSubmit="return validacio_formulari();"-->
         <fieldset ID="mi_compania">
			 <div style="width: 100%; text-align: center; border: 1px solid #ffa101; color: #ffa101; <?php if ($status==0 || $id_usuari==19) echo "display:none"; ?>">FORMULARI TANCAT</div>
			 <p style="font-size: 13px; text-align: justify; margin-top: 10px;"><span style="color:#ffa101;">[</span>És imprescindible completar i guardar la informació d'aquest mòdul per desbloquejar el contingut dels <i>building blocks</i>. Aquesta informació només s'utilitzarà per relativitzar la <i>performance</i>, tant de la companyia com dels seus establiments, d'acord amb la seva mida, per tal d'assegurar, així, que la interpretació dels resultats agregats serà correcta. Al llarg del procés de resposta, l'usuari pot tornar a aquest mòdul i modificar la informació.<span style="color:#ffa101;">]</span><br/></p>
			<div>
				<span class="width-20" style="float: left;">Denominació companyia</span>
				<input type="text" class="width-55" id="nom_compania" style="vertical-align: middle;" maxlength="25" value="<?php echo $empresa; ?>"/>
			</div><BR/>
				<div style="display:<?php if (count($form)==0) echo "none;"; else echo "block;"; ?>">
					<span class="width-100" style="background-image: url('img/pregunta3.png'); background-repeat: no-repeat; background-size: 10px; background-position: 100% 0%; cursor: help; " onMouseOver="javascript:show('tooltip_portfolio');" onMouseOut="javascript:hide('tooltip_portfolio');">Portfolio d'establiments a les Balears&nbsp;&nbsp;&nbsp;&nbsp;</span> 
					<table style="width: 84%; margin-top: -30px;" id="taula_establiments" class="table taula_dt">
						<thead>
							<td style="display: none;"></td>
							<td style="width: 50%;">Denominació</td>
							<td style="width: 20%;">Habitacions</td>
							<td style="width: 20%;">Pernoctacions</td>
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
						<tfoot id="add_est" style="border-top: 1px solid #444;">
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
			 <div style="width: 100%; text-align: center; border: 1px solid #ffa101; color: #ffa101;  <?php if ($status==0) echo "display:none"; ?>">FORMULARI TANCAT</div>
			 <p style="font-size: 13px; text-align: justify; margin-top: 10px;"><span style="color:#ffa101;">[</span>És necessari fer ús del botó ‘Guardar’ a cadascuna de les preguntes sempre que es completi o es modifiqui part del seu contingut. Quan el formulari s’hagi completat s’activarà el botó ‘Finalitzar i|CIRCHOT’, a través del qual l’usuari pot donar per tancat el seu procés de resposta, no podent introduir ja cap tipus de modificació<span style="color:#ffa101;">]</span><br/></p>
			 <br/>
			 <?php include("icirchot_bb1_ca.php"); ?>
		 </fieldset>
		 <fieldset ID="bb2">
			 <div style="width: 100%; text-align: center; border: 1px solid #ffa101; color: #ffa101;  <?php if ($status==0) echo "display:none"; ?>">FORMULARI TANCAT</div>
			 <p style="font-size: 13px; text-align: justify; margin-top: 10px;"><span style="color:#ffa101;">[</span>És necessari fer ús del botó ‘Guardar’ a cadascuna de les preguntes sempre que es completi o es modifiqui part del seu contingut. Quan el formulari s’hagi completat s’activarà el botó ‘Finalitzar i|CIRCHOT’, a través del qual l’usuari pot donar per tancat el seu procés de resposta, no podent introduir ja cap tipus de modificació<span style="color:#ffa101;">]</span><br/></p>
			 <br/>
			 <?php include("icirchot_bb2_ca.php"); ?>
		 </fieldset>
		 <fieldset ID="bb3">
			 <div style="width: 100%; text-align: center; border: 1px solid #ffa101; color: #ffa101;  <?php if ($status==0) echo "display:none"; ?>">FORMULARI TANCAT</div>
			 <p style="font-size: 13px; text-align: justify; margin-top: 10px;"><span style="color:#ffa101;">[</span>És necessari fer ús del botó ‘Guardar’ a cadascuna de les preguntes sempre que es completi o es modifiqui part del seu contingut. Quan el formulari s’hagi completat s’activarà el botó ‘Finalitzar i|CIRCHOT’, a través del qual l’usuari pot donar per tancat el seu procés de resposta, no podent introduir ja cap tipus de modificació<span style="color:#ffa101;">]</span><br/></p>
			 <br/>
			 <?php include("icirchot_bb3_ca.php"); ?>
		 </fieldset>
		 <hr/>
		 <input type="button" id="save_bb1_p10" class="btn width-10" <?php if (($respostes_bb1+$respostes_bb2+$respostes_bb3!=33) || $status==1) echo "disabled"; ?> style="width: 200px;" value="FINALITZAR I|CIRCHOT" onclick="tanca_questionari();"/>
	</form>
	  <div class="caselles"  id="tooltip_portfolio" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden;">
		 Dades del <i>&nbsp;portfolio&nbsp;</i> balear per l'exercici 2019.
	  </div>
	
		
	<a href="#openModal_sense" id="modal_sense" style="display:none;">sense</a> 
	<div id="openModal_sense" class="modalDialog2">
		<div style="width:405px; padding:20px;">
			<center>
				<p style="color:#444; padding:5px; margin-bottom:10px; text-align: center; font-weight:bold; font-size:16px;">
					 Recuperar formulari
				</p>
			</center>
			<div style="padding:10px; ">No té cap formulari iniciat. Què voleu fer?
			
			</div>
			<p style="text-align: center;margin-bottom: 0.5em;"><input type="button" id="save_bb1_p10" class="btn" style="width: 300px; float: none;" value="Recuperar el darrer formulari realitzat" onclick="recupera_formulari(0,<?php echo $usu_joomla; ?>,<?php echo $terms; ?>);"/></p>
			<p style="text-align: center;margin-bottom: 0.5em;"><input type="button" id="save_bb1_p10" class="btn2" style="width: 300px; float: none; padding: 9px 10px;" value="Recuperar formulari informació de base" onclick="recupera_formulari(1,<?php echo $usu_joomla; ?>,<?php echo $terms; ?>);"/></p>
		</div>
	</div>
	
	<!--Modal popup condicions d'ús i|CIRCHOT-->	
	<a href="#openModal_us" id="modal_us" style="display:none;">us</a> 
	<div id="openModal_us" class="modalDialog2">
		<div style="width:405px">
				<p style="color:#444; background:#fff; font-weight:bold; font-size:17px; padding:5px; margin-bottom:10px; text-align: center; padding-top:15px;">
				Termes i acords de llicència d’ús no comercial
				</p>
			
			<div style="padding:10px; overflow-y:scroll; max-height:250px;">
			<p style="margin-top:10px; margin-bottom:10px;"><b>Gràcies per elegir <span style="color:#ffa101">i|CIRCHOT</span> per mesurar el progrés circular de la teva companyia!</b>
			<br/><br/>
			Fundació IMPULSA BALEARS és la titular d’aquesta aplicació. Abans de començar, és necessari que llegeixis i acceptis els termes de l’acord de llicència d’ús següent: 
					<br/><p style="padding-left:15px;"><span style="color:#ffa101;">•	</span>Únicament els usuaris que estan registrats en aquesta plataforma web (<span style="color:#ffa101;">www.impulsabalears.org</span>) i subscriuen els punts d’aquest acord poden començar a utilitzar <span style="color:#ffa101;">i|CIRCHOT</span>.</p>
						<p style="padding-left:15px;"><span style="color:#ffa101;">•	</span>Amb independència del mitjà, qualsevol tipus de reproducció, distribució, comunicació pública o transformació d’aquesta aplicació, ja sigui total o parcial, el codi font o compilat inclòs, només pot ser realitzada amb l’autorització del titular, llevat de qualsevol excepció prevista a la Llei. </p>
						<p style="padding-left:15px;"><span style="color:#ffa101;">•	</span>Sens perjudici del punt anterior, qualsevol ús d’aquesta aplicació per a una activitat de caràcter no comercial i de tipus divulgatiu, informatiu, docent o acadèmic, únicament requerirà que l’usuari identifiqui i atribueixi el titular. </p>
						<p style="padding-left:15px;"><span style="color:#ffa101;">•	</span>En tots els casos, l’ús de l’aplicació amb caràcter gratuït es limita a 15 autodiagnòstics en un any natural, a comptar des del primer ús. Si s’excedeix aquest límit en un any natural o el seu ús s’associa a l’execució i desenvolupament d’activitats de caràcter comercial, es requerirà contactar amb IMPULSA BALEARS per contractar la llicència corresponent. </p>
						<p style="padding-left:15px;"><span style="color:#ffa101;">•	</span>IMPULSA BALEARS es reserva el dret de modificar  <span style="color:#ffa101">i|CIRCHOT</span> o de llançar-ne noves versions en qualsevol moment. </p>
						<p style="padding-left:15px;"><span style="color:#ffa101;">•	</span>IMPULSA BALEARS, <span style="color:#ffa101">i|CIRCHOT</span> i els logotips corresponents son marques registrades de Fundació IMPULSA BALEARS. </p>
						</p>
			</div>
			<p></p>
			<p style="text-align: center;margin-bottom: 0.5em;"><input type="button" id="accept_terms" class="btn" style="width: 300px; float: none;" value="Acceptar" onclick="accept_terms(true);"/></p>
			<p style="text-align: center;margin-bottom: 0.5em;"><input type="button" id="no_accept_terms" class="btn2" style="width: 300px; float: none; padding: 9px 10px;" value="Cancel·lar" onclick="accept_terms(false);"/></p>
		</div>
	</div> 
	
	<!--Modal límit d'autodiagnòstics gratuïts-->	
	<a href="#openModal_limit" id="modal_limit" style="display:none;">us</a> 
	<div id="openModal_limit" class="modalDialog2">
		<div style="width:405px">
				<p style="color:#444; background:#fff; font-weight:bold; font-size:17px; padding:5px; margin-bottom:10px; text-align: center; padding-top:15px;">
				Termes i acords de llcència d’ús no comercial
				</p>
			
			<div style="padding:20px; max-height:250px;">
			<p style="margin-top:10px; margin-bottom:10px; color:#444;"><b>Has assolit el límit anual de 15 autodiagnòstics </b>
			<br/><br/>Si desitges continuar utilitzant i|CIRCHOT posa't en contacte amb <a href="mailto:info@impulsabalears.org">info@impulsabalears.org</a> per sol·licitar més informació sobre com contractar una llicència d'ús comercial.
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