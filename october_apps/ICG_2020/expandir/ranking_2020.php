<?php
/*$sql_host =     "localhost";      
$sql_username = "root";    
$sql_password = "";       
$sql_database = "impulsa_recursos";*/ 
/*$sql_host =     "localhost";  
$sql_username = "dbo751361933";    
$sql_password = "studiolum";       
$sql_database = "db751361933"; */
include_once('../../../config_impulsa/config_recursos_test.php');

$mysqli = new mysqli($sql_host , $sql_username , $sql_password , $sql_database );
$mysqli->set_charset("utf8");

/* check connection */
if ($mysqli->connect_errno) {
    printf("Connect failed: %s\n", $mysqli->connect_error);
    exit();
}


$query_ranking = mysqli_query($mysqli,"SELECT nuts2_2016, pais_es, nom_es, icg, s1, s2, s3, P1, P2, P3, P4, P5, P6, P7, P8, P9, P10, P11 
									FROM icg_ranking_2020
							  		ORDER BY icg ASC");

$ranking = array();

while ($row = mysqli_fetch_assoc($query_ranking)) {
	$ranking[] = $row;
}

$query_regions = mysqli_query($mysqli,"SELECT nuts2_2016, nom_es, pais_es FROM icg_ranking_2020 ORDER BY ordre");
$regions = array();

/*** raking UK ***/

$query_ranking_uk = mysqli_query($mysqli,"SELECT nuts2_2016, pais_es, nom_es, icg, s1, s2, s3, P1, P2, P3, P4, P5, P6, P7, P8, P9, P10, P11 
									FROM icg_ranking_uk_2020
							  		ORDER BY icg ASC");

$ranking_uk = array();

while ($row = mysqli_fetch_assoc($query_ranking_uk)) {
	$ranking_uk[] = $row;
}

$query_regions_uk = mysqli_query($mysqli,"SELECT nuts2_2016, nom_es, pais_es FROM icg_ranking_2020 ORDER BY ordre");
$regions_uk = array();

?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
	<title>i|ICG-Ranking</title>	
	<link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" />
	<link href="//netdna.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="../dist/css/bootstrap-chosen.css" type="text/css"/>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.22.2/moment.min.js"></script> 
	<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
	<script src="//netdna.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
	<!--<script type="text/javascript" src="https://cdn.jsdelivr.net/qtip2/3.0.3/jquery.qtip.min.js"></script>-->
	<script type="text/javascript" src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
	<!--<script type="text/javascript" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>-->
	<script type="text/javascript" src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap4.min.js"></script>
	<script type="text/javascript" src="../dist/js/chosen.proto.js"></script>
	<script type="text/javascript" src="../dist/js/chosen.jquery.min.js"></script>
	
	<script type="text/javascript">
		$( function () {
			/*DATATABLES*/
			$.extend($.fn.dataTable.defaults, {
				"paging": false,
				//ordering: false,
				"bLengthChange": false,
				"searching": true,
				"showNEntries" : false,
				"bInfo" : false
			});
			$(document).ready( function (){
					
				  $(document).mousemove(function(e){
						var y = e.pageY-170;
						var x = e.pageX-340;
						/*if (x>800){
							x=e.pageX-300;
						}
						if (y>900){
							y = e.pagey-300;
						}*/
						$('.info').css('top', y).css('left', x);

				  }); 
				
				$('a[data-toggle="tab"]').on( 'shown.bs.tab', function (e) {
					$.fn.dataTable.tables( {visible: true, api: true} ).columns.adjust();
				} );
				
				
				var t = $('#ranking').DataTable({
					"order": [
						[3, "asc"]
					],
					"scrollY": "750px",
					"scrollCollapse" : true,
					"pageLength": 20,
					"oLanguage": {
						"sSearch": "",//Buscar:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						"sSearchPlaceholder": "Buscar...",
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
				
				t.columns.adjust().draw();
				
				
				var t = $('#ranking_uk').DataTable( {
					"order": [
						[3, "asc"]
					],
					"scrollY": "750px",
					"scrollCollapse" : true,
					"pageLength": 20,
					"oLanguage": {
						"sSearch": "",//Buscar:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						"sSearchPlaceholder": "Buscar...",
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

				t.on( 'order.dt', function () {
					t.column(0, {order:'applied'}).nodes().each( function (cell, i) {
						cell.innerHTML = i+1;
					} );
				} ).draw();
				t.columns.adjust().draw();
				$( '.dataTables_filter' ).addClass( 'pull-right' );
				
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

		.table{
     		width:100%!important
        };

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
			width: 350px; 
			border: 1px solid rgba(0,0,0,0.2);
			border-radius: 5px;
			padding: 10px;
			font-size: 17px !important;
			font-family: Inter,Arial,sans-serif;
			font-style: normal;
			text-decoration: inherit;
			line-height: 1.5em !important;
			visibility:hidden;  
			position: absolute; 
			background-color:#fff; 
			z-index:999;
			opacity: 1;
			/*box-shadow: 0 4px 10px rgba(0,0,0,0.1);*/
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
		
		.nav-tabs {
			border-top: 1px solid #eeeeee;
			border-bottom: none;
		}
		.nav {
			margin-bottom: 0;
			padding-left: 0;
			list-style: none;
		}
		.nav-tabs > li {
			float: left;
			margin-bottom: -1px;
		}
		.nav > li {
			position: relative;
			display: block;
		}
		
		
		.nav-tabs > li > a {
			margin-right: 2px;
			line-height: 1.42857143;
			border: 1px solid transparent;
			border-radius: 1px 1px 0 0;
		}
		.nav-tabs > li > a {
			padding: 10px;
			line-height: normal;
			border: 0;
		}
		.nav-tabs > li.active > a, .nav-tabs > li.active > a:hover, .nav-tabs > li.active > a:focus {
			color: #666666;
			background-color: #ffffff;
			border: 1px solid #dddddd;
			border-bottom-color: transparent;
			cursor: default;
		}
		.nav-tabs > li.active > a {
			background: #444444;
			border: 0;
			color: #fff;
			margin-bottom: 0;
		}
		.nav-tabs > li.active > a, .nav-tabs > li.active > a:hover, .nav-tabs > li.active > a:focus {
			background: #444444;
			border: 0;
			color: #fff;
		}
		a{
			color:#ffa101;
		}
		
		.form-control{
			box-shadow: none !important;
			-webkit-box-shadow: inset 0 0px 0px rgb(0 0 0 / 8%);
		}
	</style>
</head>

<body style="padding-left: 20px;">
	<br/>
	<div class="row">
	<p style="font-size: 12px;">
		<span style="color: #ffa12d;">SI</span>: Subíndice I · Requerimientos básicos; <span style="color: #ffa12d;">SII</span>: Subíndice II · Impulsores de la eficiencia; <span style="color: #ffa12d;">SIII</span>: Subíndice III · Impulsores de la innovación; <br /><span style="color: #ffa12d;">P1</span>: Pilar 1 · Instituciones; <span style="color: #ffa12d;">P2</span>: Pilar 2 · Estabilidad macroeconómica; <span style="color: #ffa12d;">P3</span>: Pilar 3 · Infraestructuras; <span style="color: #ffa12d;">P4</span>: Pilar 4 · Salud; <span style="color: #ffa12d;">P5</span>: Pilar 5 · Educación básica; <span style="color: #ffa12d;">P6</span>: Pilar 6 · Educación superior; <br /><span style="color: #ffa12d;">P7</span>: Pilar 7 · Eficiencia del mercado de trabajo; <span style="color: #ffa12d;">P8</span>: Pilar 8 · Tamaño del mercado; <span style="color: #ffa12d;">P9</span>: Pilar 9 · Preparación tecnológica; <span style="color: #ffa12d;">P10</span>: Pilar 10 · Sofisticación empresarial; <span style="color: #ffa12d;">P11</span>: Pilar 11 · Capacidad innovadora
	</p><br/>
	<div style="float: left;"><span style="color: #ffa101; font-size: 25px;">*</span></div>
	<div style="float: left; margin-top: 3px;"><span style="font-size: 11px;"> &nbsp;Haz clic sobre los distintos pilares y reordena el <i>ranking</i> de la UE-27 (233 regiones) o de la UE-27 + Reino Unido (268 regiones).</span></div>
	</div><br/>
	<ul class="nav nav-tabs">
		<li class="active"><a href="#ranking_ue" data-toggle="tab">UE-27<br/><br/></a></li>
		<li><a href="#ranking_ue_uk" data-toggle="tab">UE-27<br/><span style="font-size:13px;">[+ Reino Unido]</span></a></li>
	</ul>
	<div class="tab-content"><br/>
		<div id="ranking_ue" class="tab-pane active">
			<table class="table" id="ranking" style="width: 1100px;">
				<thead>
					<th class="no-sort">Orden</th>
					<th style="padding-left:15px; min-width: 140px;">País</th>
					<th style="padding-left:15px;">Región</th>
					<th style="padding-left:15px;text-align: center;">i|ICG</th> <!--onMouseOver="document.getElementById('div_ict').style.visibility = 'visible';" onMouseOut="document.getElementById('div_ict').style.visibility = 'hidden';"--> 
					<th style="padding-left:15px;text-align: center;" onMouseOver="document.getElementById('div_s1').style.visibility = 'visible';" onMouseOut="document.getElementById('div_s1').style.visibility = 'hidden';" >SI</th>
					<th style="padding-left:15px;text-align: center;" onMouseOver="document.getElementById('div_s2').style.visibility = 'visible';" onMouseOut="document.getElementById('div_s2').style.visibility = 'hidden';" >SII</th>
					<th style="padding-left:15px;text-align: center;" onMouseOver="document.getElementById('div_s3').style.visibility = 'visible';" onMouseOut="document.getElementById('div_s3').style.visibility = 'hidden';" >SIII</th>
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
				</thead>
				<?php for($i=0; $i<count($ranking); $i++){ ?>
				<tr>
					<td style="text-align: center; <?php echo ($ranking[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"></td>
					<td style="padding-left:15px; <?php echo ($ranking[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["pais_es"]; ?></td>
					<td style="padding-left:15px; <?php echo ($ranking[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["nom_es"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["icg"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["s1"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["s2"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["s3"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["P1"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["P2"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["P3"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["P4"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["P5"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["P6"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["P7"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["P8"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["P9"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["P10"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["P11"]; ?></td>
				</TR>
				<?php } ?>
			</table>
		</div>
		<div id="ranking_ue_uk" class="tab-pane">
			<table class="table" id="ranking_uk" style="width: 1100px;">
				<thead>
					<th class="no-sort">Orden</th>
					<th style="padding-left:15px; min-width: 140px;">País</th>
					<th style="padding-left:15px;">Región</th>
					<th style="padding-left:15px;text-align: center;">i|ICG</th> <!--onMouseOver="document.getElementById('div_ict').style.visibility = 'visible';" onMouseOut="document.getElementById('div_ict').style.visibility = 'hidden';"--> 
					<th style="padding-left:15px;text-align: center;" onMouseOver="document.getElementById('div_s1').style.visibility = 'visible';" onMouseOut="document.getElementById('div_s1').style.visibility = 'hidden';" >SI</th>
					<th style="padding-left:15px;text-align: center;" onMouseOver="document.getElementById('div_s2').style.visibility = 'visible';" onMouseOut="document.getElementById('div_s2').style.visibility = 'hidden';" >SII</th>
					<th style="padding-left:15px;text-align: center;" onMouseOver="document.getElementById('div_s3').style.visibility = 'visible';" onMouseOut="document.getElementById('div_s3').style.visibility = 'hidden';" >SIII</th>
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
				</thead>
				<?php for($i=0; $i<count($ranking_uk); $i++){ ?>
				<tr>
					<td style="text-align: center; <?php echo ($ranking_uk[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"></td>
					<td style="padding-left:15px; <?php echo ($ranking_uk[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking_uk[$i]["pais_es"]; ?></td>
					<td style="padding-left:15px; <?php echo ($ranking_uk[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking_uk[$i]["nom_es"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking_uk[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking_uk[$i]["icg"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking_uk[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking_uk[$i]["s1"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking_uk[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking_uk[$i]["s2"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking_uk[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking_uk[$i]["s3"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking_uk[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking_uk[$i]["P1"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking_uk[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking_uk[$i]["P2"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking_uk[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking_uk[$i]["P3"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking_uk[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking_uk[$i]["P4"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking_uk[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking_uk[$i]["P5"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking_uk[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking_uk[$i]["P6"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking_uk[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking_uk[$i]["P7"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking_uk[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking_uk[$i]["P8"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking_uk[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking_uk[$i]["P9"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking_uk[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking_uk[$i]["P10"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking_uk[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking_uk[$i]["P11"]; ?></td>
				</TR>
				<?php } ?>
			</table>	
		</div>
	</div>
		<div class="info" style="visibility: hidden;" id="div_p1">
		<p>
			<b>Pilar 1 · Instituciones</b>
			<hr style="margin-top: 0px; margin-bottom: 10px;">
			Eficiencia y transparencia de las administraciones públicas, independencia del sistema judicial, seguridad ciudadana, protección de la propiedad intelectual y ética empresarial.
		</p>
	</div>
	<div class="info" style="visibility: hidden;" id="div_p2">
		<p>
			<b>Pilar 2 · Estabilidad macroeconómica</b>
			<hr style="margin-top: 0px; margin-bottom: 10px;">
			Comportamiento de los agregados que condicionan los equilibrios básicos de la economía.
		</p>
	</div>
	<div class="info" style="visibility: hidden;" id="div_p3">
		<p>
			<b>Pilar 3 · Infraestructuras</b>
			<hr style="margin-top: 0px; margin-bottom: 10px;">
			Acceso y calidad de las infraestructuras de transporte, energía y telecomunicaciones.
		</p>
	</div>
	<div class="info" style="visibility: hidden;" id="div_p4">
		<p>
			<b>Pilar 4 · Salud</b>
			<hr style="margin-top: 0px; margin-bottom: 10px;">
			Atención hospitalaria, esperanza de vida e incidencia de enfermedades y accidentes.
		</p>
	</div>
	<div class="info" style="visibility: hidden;" id="div_p5">
		<p>
			<b>Pilar 5 · Educación básica</b>
			<hr style="margin-top: 0px; margin-bottom: 10px;">
			Competencias fundamentales adquiridas en niveles de educación obligatoria.
		</p>
	</div>
	<div class="info" style="visibility: hidden;" id="div_p6">
		<p>
			<b>Pilar 6 · Educación superior</b>
			<hr style="margin-top: 0px; margin-bottom: 10px;">
			Seguimiento de programas de educación universitaria y formación permanente a lo largo de la vida.
		</p>
	</div>
	<div class="info" style="visibility: hidden;" id="div_p7">
		<p>
			<b>Pilar 7 · Eficiencia del mercado de trabajo</b>
			<hr style="margin-top: 0px; margin-bottom: 10px;">
			Funcionamiento del mercado laboral en términos de eficiencia, flexibilidad e igualdad por razón de género.
		</p>
	</div>
	<div class="info" style="visibility: hidden;" id="div_p8">
		<p>
			<b>Pilar 8 · Tamaño del mercado</b>
			<hr style="margin-top: 0px; margin-bottom: 10px;">
			Mercado potencial y capacidad de gasto de la población residente.
		</p>
	</div>
	<div class="info" style="visibility: hidden;" id="div_p9">
		<p>
			<b>Pilar 9 · Preparación tecnológica</b>
			<hr style="margin-top: 0px; margin-bottom: 10px;">
			Acceso y adopción de nuevas tecnologías por parte de hogares y empresas.
		</p>
	</div>
	<div class="info" style="visibility: hidden;" id="div_p10">
		<p>
			<b>Pilar 10 · Sofisticación empresarial</b>
			<hr style="margin-top: 0px; margin-bottom: 10px;">
			Calidad del entorno empresarial, clusterización y aspectos relacionados con la cadena de valor.
		</p>
	</div>
	<div class="info" style="visibility: hidden;" id="div_p11">
		<p>
			<b>Pilar 11 · Capacidad innovadora</b>
			<hr style="margin-top: 0px; margin-bottom: 10px;">
			Generación de nuevo conocimiento y desarrollo de un sistema de innovación vinculado a la economía real.
		</p>
	</div>
	<div class="info" style="visibility: hidden;" id="div_s1">
		<p>
			<b>Subíndice I</b>
			<hr style="margin-top: 0px; margin-bottom: 10px;">
			Requerimientos básicos
		</p>
	</div>
	<div class="info" style="visibility: hidden;" id="div_s2">
		<p>
			<b>Subíndice II</b>
			<hr style="margin-top: 0px; margin-bottom: 10px;">
			Impulsores de la eficiencia
		</p>
	</div>
	<div class="info" style="visibility: hidden;" id="div_s3">
		<p>
			<b>Subíndice III</b>
			<hr style="margin-top: 0px; margin-bottom: 10px;">
			Impulsores de la innovación
		</p>
	</div>
</script>
</body>
</html>