<?php
/*$sql_host =     "localhost";      
$sql_username = "root";    
$sql_password = "";       
$sql_database = "impulsa_recursos";
$sql_host =     "localhost";  
$sql_username = "dbo751361933";    
$sql_password = "studiolum";       
$sql_database = "db751361933"; 

$mysqli = new mysqli($sql_host , $sql_username , $sql_password , $sql_database );*/
require_once('../../config_impulsa/config_recursos.php');
$mysqli->set_charset("utf8");

/* check connection */
/*if ($mysqli->connect_errno) {
    printf("Connect failed: %s\n", $mysqli->connect_error);
    exit();
} */

$filtre1 = "";
$filtre_regions="";
$filtre_selected = "";
$regions_post = array();
if ( $_SERVER[ "REQUEST_METHOD" ] == "POST" ) {
	$filtre_selected = $_POST["filtre"];
	$num_filtre = $_POST["num_filtre"];
	if (!empty($_POST["regions"]) && count($_POST["regions"])>0){
		$regions_post = $_POST["regions"];
	}
	if ($num_filtre==1) {
		$regions_post = array();
		if ($_POST["filtre"] == 1) $filtre1 = " AND F_UE27 = 1";
		elseif ($_POST["filtre"] == 2) $filtre1 = " AND F_ESP = 1";
		elseif ($_POST["filtre"] == 3) $filtre1 = " AND F_INT_TUR = 1";
		elseif ($_POST["filtre"] == 4) $filtre1 = " AND F_PLACES = 1";
		elseif ($_POST["filtre"] == 5) $filtre1 = " AND F_CONECT = 1";
	}else {
		$filtre_selected = "-1";
		if (!empty($_POST["regions"]) && count($_POST["regions"])>0){
			$regions_post = $_POST["regions"];
			$filtre_regions= " AND NUTS2 IN (";
			for ($j = 0; $j<count($regions_post); $j++) {
				$filtre_regions.="'".$regions_post[$j]."',";
			}
			$filtre_regions.="'ES53')";
		}
	}
}


$query_ranking = mysqli_query($mysqli,"SELECT NUTS2, pais_cat, nom_cat, ICT, P1, P2, P3, P4, P5, P6, P7, P8, P9, P10, P11, P12  
									FROM ict_ranking_2021
									WHERE 1 = 1" . $filtre1 . $filtre_regions . 
							  		" ORDER BY ICT ASC");

$ranking = array();

while ($row = mysqli_fetch_assoc($query_ranking)) {
	$ranking[] = $row;
}

$query_regions = mysqli_query($mysqli,"SELECT NUTS2, nom_cat, pais_cat FROM ict_ranking_2021 ORDER BY ordre");
$regions = array();

while ($row = mysqli_fetch_assoc($query_regions)) {
	$regions[] = $row;
}

?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
	<title>ICT-Ranking</title>	
	<link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" />
	<link href="//netdna.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="dist/css/bootstrap-multiselect.css" type="text/css"/>
	<link rel="stylesheet" href="dist/css/bootstrap-chosen.css" type="text/css"/>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.22.2/moment.min.js"></script> 
	<script src="https://code.jquery.com/jquery-3.3.1.js"></script>
	<script src="//netdna.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
	<!--<script type="text/javascript" src="https://cdn.jsdelivr.net/qtip2/3.0.3/jquery.qtip.min.js"></script>-->
	<script type="text/javascript" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
	<script type="text/javascript" src="https://cdn.datatables.net/1.10.19/js/dataTables.bootstrap.min.js"></script>
	<script type="text/javascript" src="dist/js/bootstrap-multiselect.js"></script>
	<script type="text/javascript" src="dist/js/chosen.proto.js"></script>
	<script type="text/javascript" src="dist/js/chosen.jquery.min.js"></script>
	
	<script type="text/javascript">
		$( function () {
			/*DATATABLES*/
			$.extend($.fn.dataTable.defaults, {
				"paging": false,
				//ordering: false,
				"bLengthChange": false,
				"searching": false,
				"showNEntries" : false,
				"bInfo" : false
			});
			$(document).ready( function (){
				
			  $(document).mousemove(function(e){
					var y = e.pageY-180;
					var x = e.pageX-290;
					/*if (x>800){
						x=e.pageX-300;
					}
					if (y>900){
						y = e.pagey-300;
					}*/
					$('.info').css('top', y).css('left', x);

			  });
				
				var t = $('#ranking').DataTable({
					"order": [
						[3, "asc"]
					],
					"scrollY": "750px",
					"scrollCollapse" : true,
					"pageLength": 20,
					"oLanguage": {
						"sSearch": "",//Buscar:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						"oPaginate": {
							"sFirst": "<<",
							"sPrevious": "<",
							"sNext": ">",
							"sLast": ">>"
						},
						"sInfo": "", //	Mostrando _START_ de _END_ de un total de _TOTAL_ establecimiento,
						"sEmptyTable": "No hay cuestionarios a consultar",
					},
					"columnDefs": [ {
							  "targets": 'no-sort',
							  "orderable": false,
						} ],
				});
				t.on('order.dt', function(){
					t.column(0, {order:'applied'}).nodes().each(function(cell,i){
						cell.innerHTML = i+1;
					});
				}).draw();
				$( '.dataTables_filter' ).addClass( 'pull-right' );
				
				var regions_js = <?php echo json_encode($regions); ?>;
				$('#regions').multiselect({
					//enableFiltering: true,
            		//filterBehavior: 'text',
					buttonWidth : '100%',
					nonSelectedText: '',
					buttonText: function(options) {
						if (options.length == 0) {
						  return 'Marca les regions que desitgis';
						}
						else if (options.length > 3) {
						  return options.length + ' regions seleccionades';
						}
						else {
						  var selected = '';
						  options.each(function() {
							selected += $(this).text() + ', ';
						  });
						  return selected.substr(0, selected.length -2);
						}
					  },
					
				});
				$('#regions').css('width', '100px');
				//console.log(regions_js);
				//$('#regions').val(regions_js);
				
				 $("#filtre").chosen({
					  disable_search:true,
					  width: '100%',
				 });
				 t.columns.adjust().draw();
				 $("#filtre").css("display", "none");
			});
		});
		
		
		function show(id) {
			document.getElementById(id).style.visibility = "visible";
		}
		function hide(id) {
			document.getElementById(id).style.visibility = "hidden";
		}
	</script>
	<style type="text/css">
		body{
			font-family: Inter,Arial,sans-serif;
			width: 1140px;
		}
		.table{
			margin-bottom: 0px;
		}
		.table>thead>tr>th {
			color:#ffa101;
			font-size: 1.4rem;
		}
		
		.table>tbody>tr>td {
			border-top: 1px solid #ffa101;
		}
		
		.table>tbody>tr:first-child >td {
			border-top: 1px solid #fff;
		}
		
		.table>tbody>tr:last-child >td {
			border-bottom: 1px solid #ffa101;
		}
		
		.pull-right{
			float: right;
		}
		
		.multiselect-selected-text{
			float: left;
			padding-right: 10px;
		}
		
		.caret{
			float:right;
			margin-top: 8px;
		}
		
		.dropdown-menu > .active > a,
		.dropdown-menu > .active > a:hover,
		.dropdown-menu > .active > a:focus {
			background-color: #fff; /*you color here*/
			background-image: none;
			color: #000;
		}
		
		
		.btn-default.active, .btn-default:active, .open>.dropdown-toggle.btn-default {
			background-color: #fff;
		}
		
		
		
		#filtrar {
			border-radius: 4px;
			background-color: #ffa101;
			border-color: #ffa101;
		}
		#netetja_filtres{
			border-radius: 4px;
			border: 1px solid #ccc;
			color: #444;
		}
		
		optgroup {
			color: #ffa101;
		}
		
		table.dataTable thead .sorting::after,
		table.dataTable thead .sorting_asc::after {
			display:none;
		}

		table.dataTable thead .sorting_desc::after {
			display:none;
		}

		/*table.dataTable thead .sorting {
		   background-image: url(../img/sort_both.png);
		   background-repeat: no-repeat;
		   background-position: center left;
		}*/

		table.dataTable thead .sorting_asc {
		   background-image: url(img/sort_asc.png);
		   background-repeat: no-repeat;
		   background-position: center left;
		}

		table.dataTable thead .sorting_desc {
		   background-image: url(img/sort_desc.png);
		   background-repeat: no-repeat;
		   background-position: center left;
		}
		
		
		/*selector de filtres predeterminats*/

		/*fi selector filtres predeterminats*/
		/* Common styling for all scrollbars */

		::-webkit-scrollbar {
		  width: 12px;
		  border-radius: 12px;
		}

		::-webkit-scrollbar-thumb {
		  border-radius: 12px;
		  box-shadow: inset 0 0 6px rgba(0,0,0,.2); 
		}

		::-webkit-scrollbar-track {
		  box-shadow: inset 0 0 6px rgba(0,0,0,.2); 
		  border-radius: 12px;
		}
		
		.info{
			width: 300px; 
			border: 1px solid rgba(0,0,0,0.2);
			border-radius: 5px;
			padding: 10px;
			font-size: 14px !important;
			font-family: Inter,Arial,sans-serif;
			font-style: normal;
			text-decoration: inherit;
			line-height: 1.5em !important;
			visibility:hidden;  
			position: absolute; 
			background-color:#fff; 
			z-index:999;
			opacity: 1;
			box-shadow: 0 4px 10px rgba(0,0,0,0.1);
			/*filter: alpha(opacity=90);
			opacity: 0.8;*/
		}
		.info:after, .info:before {
			top: 100%;
			left: 94%;
			border: 1px solid transparent;
			content: " ";
			height: 0;
			width: 0;
			position: absolute;
			pointer-events: none;
		}

		.info:after {
			border-color: rgba(255, 255, 255, 0);
			border-top-color: #fff;
			border-width: 10px;
			margin-left: -10px;
		}
		.info:before {
			border-color: rgba(140, 140, 140, 0);
			border-top-color: #666;
			border-width: 10px;
			margin-left: -10px;
		}
	</style>
</head>

<body style="padding-left: 20px;">
	<br/><br/><br/>
	<form class="form-horizontal" id="form" action="" method="post">
		<input type="hidden" name="num_filtre" id="num_filtre" value=""/>
		<!--<div class="form-group">
			<label for="categoria" class="col-md-6" style="">Elige un set competitivo para Balears</label>
			<label for="categoria" class="col-md-6" style="">Crea tu propio set competitivo para Balears</label>
		</div>	-->
		<div class="form-group text-center">
			<div class="col-md-6" style="text-align: left; padding-left: 0px;"> 
				<label for="categoria" class="col-md-7" style="padding-left: 0px;">Elegeix un set competitiu per a les Balears</label>
				<a href="#" class="btn btn-default" id="netetja_filtres" onclick="document.location.href='ranking_ca.php'" style="float: right;">Cancel·lar</a>
				<a href="#" class="btn btn-primary" id="filtrar" onclick="document.getElementById('num_filtre').value=1;document.getElementById('form').submit();" style="float: right; margin-right: 10px;">Acceptar</a>
			</div>
			<div class="col-md-6" style="text-align: left;"> 
				<label for="categoria" class="col-md-7" style="padding-left: 0px; margin-right: -5px;">Crea el teu propi set competitiu per a les Balears</label>
				<a href="#" class="btn btn-default" id="netetja_filtres" onclick="document.location.href='ranking_ca.php'" style="float: right;">Cancel·lar</a>
				<a href="#" class="btn btn-primary" id="filtrar" onclick="document.getElementById('num_filtre').value=2;document.getElementById('form').submit();" style="float: right; margin-right: 10px;">Acceptar</a>
			</div>
			<!--<div class="col-md-4"> <a href="#" class="enlla">Cerrar cuestionario</a> </div>-->
		</div>
		<div class="form-group">
			<div class="col-md-6" style="padding-left: 0px;">
				<select class="form-control" id="filtre" name="filtre">
					<option value="-1">Selecciona un set competitiu</option>
					<option value style="color:#ffa101; font-weight: 700;" disabled>De tipus territorial:</option>
					<option value="1" style="padding-bottom:5px;" <?php echo ($filtre_selected==1 ? "selected" : ""); ?>>UE-27 [207 regions]</option>
					<!--<option value style="font-size: 12px; padding-top: 0px;" disabled>[235 regions]</option>-->
					<option value="2" style="padding-bottom:5px;" <?php echo ($filtre_selected==2 ? "selected" : ""); ?>>Espanya [17 regions]</option>
					<!--<option value style="font-size: 12px; padding-top: 0px;" disabled>[17 regions]</option>					-->
					<option value style="color:#ffa101; font-weight: 700;" disabled>De tipus turístic:</option>
					<option value="3" style="padding-bottom:0px;" <?php echo ($filtre_selected==3 ? "selected" : ""); ?>>Intensitat turística [25 regions]</option>
					<option value style="font-size: 12px; padding-top: 0px;" disabled>[Top-25 regions · Places allotjament/100.000 hab]</option>
					<option value="4" style="padding-bottom:0px;" <?php echo ($filtre_selected==4 ? "selected" : ""); ?>>Oferta d'allotjament [25 regions]</option>
					<option value style="font-size: 12px; padding-top: 0px;" disabled>[Top-25 regions · Places disponibles]</option>
					<option value="5" style="padding-bottom:0px;" <?php echo ($filtre_selected==5 ? "selected" : ""); ?>>Connectivitat amb mercats emissors [25 regions]</option>
					<option value style="font-size: 12px; padding-top: 0px;" disabled>[Top-25 regions · Recepció de vols procedents d'Alemanya, Regne Unit, Espanya, Itàlia, Holanda, França y Suïssa]</option>
				</select>
			</div>
			<div class="col-md-6">
				<select id="regions" name="regions[]" class="form-control" multiple="multiple" style="width: 100% !important">
					<?php 
					$pais_ant = "";
					for ($i=0; $i<count($regions); $i++) { 
						if ($pais_ant==$regions[$i]["pais_cat"]) {
					?>
					<option value = "<?php echo $regions[$i]["NUTS2"]; ?>" <?php if(in_array($regions[$i]["NUTS2"],$regions_post)) echo "selected";?>><?php echo $regions[$i]["nom_cat"]; ?></option>
					<?php }else {?>
					</optgroup>
				
					<optgroup style="color:#ffa101;" label="<?php echo $regions[$i]["pais_cat"]; ?>">
						
					<option value = "<?php echo $regions[$i]["NUTS2"]; ?>" <?php if(in_array($regions[$i]["NUTS2"],$regions_post)) echo "selected";?>><?php echo $regions[$i]["nom_cat"]; ?></option>
					<?php 
						}
						$pais_ant=$regions[$i]["pais_cat"];
					?>
						<?php } ?>
				</select>
			</div>
		</div>	
	</form>
	<br/>
	<div class="row">
	<p style="font-size: 12px;">
		<span style="color:#ffa101;">Entorn regional · </span>
		<span style="color:#ffa101;">P1: </span>Pilar 1 · Entorn de negoci
		<span style="color:#ffa101;">P2: </span>Pilar 2 · Seguretat, salut i higiene
		<span style="color:#ffa101;">P3: </span>Pilar 3 · Capital humà i mercat laboral
		<span style="color:#ffa101;">P4: </span>Pilar 4 · Integració tecnològica<br/>
		<span style="color:#ffa101;">Política i condicionants turístics · </span>
		<span style="color:#ffa101;">P5: </span>Pilar 5 · Priorització del turisme
		<span style="color:#ffa101;">P6: </span>Pilar 6 · Preus
		<span style="color:#ffa101;">P7: </span>Pilar 7 · Ordenació de l'espai turístic<br/>
		<span style="color:#ffa101;">Infraestructures i instal·lacions · </span>
		<span style="color:#ffa101;">P8: </span>Pilar 8 · Transport aeri
		<span style="color:#ffa101;">P9: </span>Pilar 9 · Transport marítim i terrestre
		<span style="color:#ffa101;">P10: </span>Pilar 10 · Equipaments turístics<br/>
		<span style="color:#ffa101;">Recursos de base: </span>
		<span style="color:#ffa101;">P11: </span>Pilar 11 · Recursos naturals
		<span style="color:#ffa101;">P12: </span>Pilar 12 · Recursos culturals i recreatius
	</p><br/>
	<div style="float: left;"><span style="color: #ffa101; font-size: 25px;">*</span></div>
	<div style="float: left; margin-top: 3px;"><span style="font-size: 11px;"> &nbsp;Fes clic sobre els diferents pilars i reordena el rànquing.</span></div>
	</div><br/>
	<table class="table" id="ranking" style="width: 1100px;">
		<thead>
			<th class="no-sort">Ordre</th>
			<th style="padding-left:15px; min-width: 140px;">País</th>
			<th style="padding-left:15px;">Regió</th>
			<th style="padding-left:15px;text-align: center;">i|ICT</th> <!--onMouseOver="document.getElementById('div_ict').style.visibility = 'visible';" onMouseOut="document.getElementById('div_ict').style.visibility = 'hidden';"--> 
			<th style="padding-left:15px;text-align: center;" onMouseOver="document.getElementById('div_p1').style.visibility = 'visible';" onMouseOut="document.getElementById('div_p1').style.visibility = 'hidden';" >P1</th>
			<th style="padding-left:15px;text-align: center;" onMouseOver="document.getElementById('div_p2').style.visibility = 'visible';" onMouseOut="document.getElementById('div_p2').style.visibility = 'hidden';" >P2</th>
			<th style="padding-left:15px;text-align: center;" onMouseOver="document.getElementById('div_p3').style.visibility = 'visible';" onMouseOut="document.getElementById('div_p3').style.visibility = 'hidden';" >P3</th>
			<th style="padding-left:15px;text-align: center;" onMouseOver="document.getElementById('div_p4').style.visibility = 'visible';" onMouseOut="document.getElementById('div_p4').style.visibility = 'hidden';" >P4</th>
			<th style="padding-left:15px;text-align: center;" onMouseOver="document.getElementById('div_p5').style.visibility = 'visible';" onMouseOut="document.getElementById('div_p5').style.visibility = 'hidden';" >P5</th>
			<th style="padding-left:15px;text-align: center;" onMouseOver="document.getElementById('div_p6').style.visibility = 'visible';" onMouseOut="document.getElementById('div_p6').style.visibility = 'hidden';" >P6</th>
			<th style="padding-left:15px;text-align: center;" onMouseOver="document.getElementById('div_p7').style.visibility = 'visible';" onMouseOut="document.getElementById('div_p7').style.visibility = 'hidden';" >P7</th>
			<th style="padding-left:15px;text-align: center;" onMouseOver="document.getElementById('div_p8').style.visibility = 'visible';" onMouseOut="document.getElementById('div_p8').style.visibility = 'hidden';" >P8</th>
			<th style="padding-left:15px;text-align: center;" onMouseOver="document.getElementById('div_p9').style.visibility = 'visible';" onMouseOut="document.getElementById('div_p9').style.visibility = 'hidden';" >P9</th>
			<th style="padding-left:15px;text-align: center;" onMouseOver="document.getElementById('div_p10').style.visibility = 'visible';" onMouseOut="document.getElementById('div_p10').style.visibility = 'hidden';" >P10</th>
			<th style="padding-left:15px;text-align: center;" onMouseOver="document.getElementById('div_p11').style.visibility = 'visible';" onMouseOut="document.getElementById('div_p11').style.visibility = 'hidden';" >P11</th>
			<th style="padding-left:15px;text-align: center;" onMouseOver="document.getElementById('div_p12').style.visibility = 'visible';" onMouseOut="document.getElementById('div_p12').style.visibility = 'hidden';" >P12</th>
		</thead>
		<?php for($i=0; $i<count($ranking); $i++){ ?>
		<tr>
			<td style="text-align: center; <?php echo ($ranking[$i]["NUTS2"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"></td>
			<td style="padding-left:15px; <?php echo ($ranking[$i]["NUTS2"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["pais_cat"]; ?></td>
			<td style="padding-left:15px; <?php echo ($ranking[$i]["NUTS2"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["nom_cat"]; ?></td>
			<td style="padding-left:15px;text-align: right; <?php echo ($ranking[$i]["NUTS2"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["ICT"]; ?></td>
			<td style="padding-left:15px;text-align: right; <?php echo ($ranking[$i]["NUTS2"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["P1"]; ?></td>
			<td style="padding-left:15px;text-align: right; <?php echo ($ranking[$i]["NUTS2"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["P2"]; ?></td>
			<td style="padding-left:15px;text-align: right; <?php echo ($ranking[$i]["NUTS2"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["P3"]; ?></td>
			<td style="padding-left:15px;text-align: right; <?php echo ($ranking[$i]["NUTS2"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["P4"]; ?></td>
			<td style="padding-left:15px;text-align: right; <?php echo ($ranking[$i]["NUTS2"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["P5"]; ?></td>
			<td style="padding-left:15px;text-align: right; <?php echo ($ranking[$i]["NUTS2"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["P6"]; ?></td>
			<td style="padding-left:15px;text-align: right; <?php echo ($ranking[$i]["NUTS2"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["P7"]; ?></td>
			<td style="padding-left:15px;text-align: right; <?php echo ($ranking[$i]["NUTS2"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["P8"]; ?></td>
			<td style="padding-left:15px;text-align: right; <?php echo ($ranking[$i]["NUTS2"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["P9"]; ?></td>
			<td style="padding-left:15px;text-align: right; <?php echo ($ranking[$i]["NUTS2"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["P10"]; ?></td>
			<td style="padding-left:15px;text-align: right; <?php echo ($ranking[$i]["NUTS2"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["P11"]; ?></td>
			<td style="padding-left:15px;text-align: right; <?php echo ($ranking[$i]["NUTS2"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["P12"]; ?></td>
		</TR>
		<?php } ?>
	</table>

	<div class="info" style="visibility: hidden;" id="div_p1">
		<p>
			<b>Pilar 1 · Entorn de negoci</b>
			<hr style="margin-top: 0px; margin-bottom: 10px;">
			Marc legal, fiscalitat y costos associats a l’entrada en funcionament de noves iniciatives empresarials.
		</p>
	</div>
	<div class="info" style="visibility: hidden;" id="div_p2">
		<p>
			<b>Pilar 2 · Seguretat, salut i higiene</b>
			<hr style="margin-top: 0px; margin-bottom: 10px;">
			Incidència de la criminalitat i el terrorisme, existència de condicions higièniques òptimes i accés a serveis sanitaris suficients.
		</p>
	</div>
	<div class="info" style="visibility: hidden;" id="div_p3">
		<p>
			<b>Pilar 3 · Capital humà i mercat laboral</b>
			<hr style="margin-top: 0px; margin-bottom: 10px;">
			Nivell formatiu de la població, accés a recursos qualificats i orientats al tracte amb el client, incidència de la formació al llarg de la vida i eficiència del mercat de treball. 
		</p>
	</div>
	<div class="info" style="visibility: hidden;" id="div_p4">
		<p>
			<b>Pilar 4 · Integració tecnològica</b>
			<hr style="margin-top: 0px; margin-bottom: 10px;">
			Disponibilitat de xarxes de telecomunicacions i ús de tecnologies digitals entre negocis i consumidors. 
		</p>
	</div>
	<div class="info" style="visibility: hidden;" id="div_p5">
		<p>
			<b>Pilar 5 · Priorització del turisme</b>
			<hr style="margin-top: 0px; margin-bottom: 10px;">
			Importància econòmica i política de l’activitat turística en el teixit regional, generació d’informació turística, estratègia de marca i grau d’apertura internacional. 
		</p>
	</div>
	<div class="info" style="visibility: hidden;" id="div_p6">
		<p>
			<b>Pilar 6 · Preus</b>
			<hr style="margin-top: 0px; margin-bottom: 10px;">
			Taxes aeroportuàries, estructura tarifària hotelera i capacitat adquisitiva d’acord amb el nivell regional de preus.
		</p>
	</div>
	<div class="info" style="visibility: hidden;" id="div_p7">
		<p>
			<b>Pilar 7 · Ordenació de l'espai turístic</b>
			<hr style="margin-top: 0px; margin-bottom: 10px;">
			Regulació associada al desenvolupament sostenible del turisme y capacitat per mantenir l’equilibri sobre els recursos naturals i ambientals regionals (aigua, aire, territori i principals espècies).
		</p>
	</div>
	<div class="info" style="visibility: hidden;" id="div_p8">
		<p>
			<b>Pilar 8 · Transport aeri</b>
			<hr style="margin-top: 0px; margin-bottom: 10px;">
			Disponibilitat, capacitat i qualitat de les infraestructures aeroportuàries.
		</p>
	</div>
	<div class="info" style="visibility: hidden;" id="div_p9">
		<p>
			<b>Pilar 9 · Transporte i terrestre</b>
			<hr style="margin-top: 0px; margin-bottom: 10px;">
			Disponibilitat, capacitat i qualitat de les infraestructures portuàries, ferroviàries i viàries.
		</p>
	</div>
	<div class="info" style="visibility: hidden;" id="div_p10">
		<p>
			<b>Pilar 10 · Equipaments turístics</b>
			<hr style="margin-top: 0px; margin-bottom: 10px;">
			Capacitat i qualitat de l’oferta d’allotjament, vehicles de lloguer i altres serveis turístics complementaris.
		</p>
	</div>
	<div class="info" style="visibility: hidden;" id="div_p11">
		<p>
			<b>Pilar 11 · Recursos naturals</b>
			<hr style="margin-top: 0px; margin-bottom: 10px;">
			Disponibilitat turística i disponibilitat d’actius naturals. 
		</p>
	</div>
	<div class="info" style="visibility: hidden;" id="div_p12">
		<p>
			<b>Pilar 12 · Recursos culturals i recreatius</b>
			<hr style="margin-top: 0px; margin-bottom: 10px;">
			Disponibilitat d’actius culturals i instal·lacions recreatives susceptibles de motivar la demanda turística amb finalitats d’oci o negocis.
		</p>
	</div>
</body>
</html>