<?php
/*$sql_host =     "localhost";      
$sql_username = "root";    
$sql_password = "";       
$sql_database = "impulsa_recursos"; 
$sql_host =     "localhost";  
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


$query_ranking = mysqli_query($mysqli,"SELECT nuts2_2016, pais_ca, nom_ca, icgs, icgsa, icgss, dif
									FROM icgs_ranking_2020
							  		ORDER BY icgs ASC");

$ranking = array();

while ($row = mysqli_fetch_assoc($query_ranking)) {
	$ranking[] = $row;
}

$query_regions = mysqli_query($mysqli,"SELECT nuts2_2016, nom_ca, pais_ca FROM icgs_ranking_2020 ORDER BY ordre");
$regions = array();

/*** ranking_uk****/
$query_ranking_uk = mysqli_query($mysqli,"SELECT nuts2_2016, pais_ca, nom_ca, icgs, icgsa, icgss, dif
									FROM icgs_ranking_uk_2020
							  		ORDER BY icgs ASC");

$ranking_uk = array();

while ($row = mysqli_fetch_assoc($query_ranking_uk)) {
	$ranking_uk[] = $row;
}

$query_regions_uk = mysqli_query($mysqli,"SELECT nuts2_2016, nom_ca, pais_ca FROM icgs_ranking_uk_2020 ORDER BY ordre");
$regions_uk = array();

?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
	<title>i|ICG+S-Ranking</title>	
	<link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" />
	<link href="//netdna.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="dist/css/bootstrap-chosen.css" type="text/css"/>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.22.2/moment.min.js"></script> 
	<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
	<script src="//netdna.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
	<!--<script type="text/javascript" src="https://cdn.jsdelivr.net/qtip2/3.0.3/jquery.qtip.min.js"></script>-->
	<script type="text/javascript" src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
	<!--<script type="text/javascript" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>-->
	<script type="text/javascript" src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap4.min.js"></script>
	<script type="text/javascript" src="dist/js/chosen.proto.js"></script>
	<script type="text/javascript" src="dist/js/chosen.jquery.min.js"></script>
	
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
					var y = e.pageY-130;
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
						"sSearchPlaceholder": "Cercar...",
						"oPaginate": {
							"sFirst": "<<",
							"sPrevious": "<",
							"sNext": ">",
							"sLast": ">>"
						},
						"sInfo": "", //	Mostrando _START_ de _END_ de un total de _TOTAL_ establecimiento,
						"sEmptyTable": "Sense informació disponible",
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
						"sSearchPlaceholder": "Cercar...",
						"oPaginate": {
							"sFirst": "<<",
							"sPrevious": "<",
							"sNext": ">",
							"sLast": ">>"
						},
						"sInfo": "", //	Mostrando _START_ de _END_ de un total de _TOTAL_ establecimiento,
						"sEmptyTable": "Sense informació disponible",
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
				$( '.dataTables_filter' ).addClass( 'pull-right' );
				
				t.columns.adjust().draw();
				/** reajustar header table oculta ***/
				$('a[data-toggle="tab"]').on('shown.bs.tab', function(e){
				   $($.fn.dataTable.tables(true)).DataTable()
					  .columns.adjust();
				});
				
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
	<h3 style="margin-left:-20px">Sitúa les Balears entre les regions europees</h3>
	<br/>
	<div class="row">
	<p style="font-size: 12px;">
		<span style="color: #ffa12d;">i|ICG+S</span>: i|ICG ajustat per sostenibilitat; <span style="color: #ffa12d;">i|ICG+S<sub>A</sub></span>: i|ICG ajustat per sostenibilitat ambiental; <span style="color: #ffa12d;">i|ICG+S<sub>S</sub></span>: i|ICG ajustat per sostenibilitat social; <br /><span style="color: #ffa12d;">+/-</span>: guany/pèrdua de posicions respecte d'i|ICG
	</p><br/>
	<div style="float: left;"><span style="color: #ffa101; font-size: 25px;">*</span></div>
	<div style="float: left; margin-top: 3px;"><span style="font-size: 11px;"> &nbsp;Fes clic sobre els diferents pilars y reordena el rànquing de la UE-27 (233 regions) o de la UE-27 + Regne Unit (268 regions).</span></div>
	</div><br/>
	<ul class="nav nav-tabs">
		<li class="active"><a href="#ranking_ue" data-toggle="tab">UE-27<br/><br/></a></li>
		<li><a href="#ranking_ue_uk" data-toggle="tab">UE-27<br/><span style="font-size:13px;">[+ Regne Unit]</span></a></li>
	</ul>
	<div class="tab-content"><br/>
		<div id="ranking_ue" class="tab-pane active">
			<table class="table" id="ranking" style="width: 650px !important">
				<thead>
					<th class="no-sort">Ordre</th>
					<th style="padding-left:15px; min-width: 140px;">País</th>
					<th style="padding-left:15px;">Regió</th>
					<th style="padding-left:15px;text-align: center;">i|ICG+S</th> <!--onMouseOver="document.getElementById('div_ict').style.visibility = 'visible';" onMouseOut="document.getElementById('div_ict').style.visibility = 'hidden';"--> 
					<th style="padding-left:15px;text-align: center;" onMouseOver="document.getElementById('div_sa').style.visibility = 'visible';" onMouseOut="document.getElementById('div_sa').style.visibility = 'hidden';" >i|ICG+S<sub>A</sub></th>
					<th style="padding-left:15px;text-align: center;" onMouseOver="document.getElementById('div_ss').style.visibility = 'visible';" onMouseOut="document.getElementById('div_ss').style.visibility = 'hidden';" >i|ICG+S<sub>S</sub></th>
					<th style="padding-left:15px;text-align: center;">+/-</th>
				</thead>
				<?php for($i=0; $i<count($ranking); $i++){ ?>
				<tr>
					<td style="text-align: center; <?php echo ($ranking[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"></td>
					<td style="padding-left:15px; <?php echo ($ranking[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["pais_ca"]; ?></td>
					<td style="padding-left:15px; <?php echo ($ranking[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["nom_ca"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["icgs"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["icgsa"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["icgss"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking[$i]["dif"]; ?></td>
				</tr>
				<?php } ?>
			</table>
		</div>
		<div id="ranking_ue_uk" class="tab-pane">
			<table class="table" id="ranking_uk" style="width: 650px !important">
				<thead>
					<th class="no-sort">Ordre</th>
					<th style="padding-left:15px; min-width: 140px;">País</th>
					<th style="padding-left:15px;">Regió</th>
					<th style="padding-left:15px;text-align: center;">i|ICG+S</th> <!--onMouseOver="document.getElementById('div_ict').style.visibility = 'visible';" onMouseOut="document.getElementById('div_ict').style.visibility = 'hidden';"--> 
					<th style="padding-left:15px;text-align: center;" onMouseOver="document.getElementById('div_sa').style.visibility = 'visible';" onMouseOut="document.getElementById('div_sa').style.visibility = 'hidden';" >i|ICG+S<sub>A</sub></th>
					<th style="padding-left:15px;text-align: center;" onMouseOver="document.getElementById('div_ss').style.visibility = 'visible';" onMouseOut="document.getElementById('div_ss').style.visibility = 'hidden';" >i|ICG+S<sub>S</sub></th>
					<th style="padding-left:15px;text-align: center;">+/-</th>
				</thead>
				<?php for($i=0; $i<count($ranking_uk); $i++){ ?>
				<tr>
					<td style="text-align: center; <?php echo ($ranking_uk[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"></td>
					<td style="padding-left:15px; <?php echo ($ranking_uk[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking_uk[$i]["pais_ca"]; ?></td>
					<td style="padding-left:15px; <?php echo ($ranking_uk[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking_uk[$i]["nom_ca"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking_uk[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking_uk[$i]["icgs"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking_uk[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking_uk[$i]["icgsa"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking_uk[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking_uk[$i]["icgss"]; ?></td>
					<td style="padding-left:15px;text-align: right; <?php echo ($ranking_uk[$i]["nuts2_2016"]=="ES53" ? "background-color:#ffeccb;" : ""); ?>"><?php echo $ranking_uk[$i]["dif"]; ?></td>
				</tr>
				<?php } ?>
			</table>
		</div>
	</div>

		<div class="info" style="visibility: hidden;" id="div_sa">
		<p>
			<b>i|ICG+S<sub>A</sub></b>
			<hr style="margin-top: 0px; margin-bottom: 10px;">
			i|ICG ajustat per sostenibilitat ambiental
		</p>
	</div>
	<div class="info" style="visibility: hidden;" id="div_ss">
		<p>
			<b>i|ICG+S<sub>S</sub></b>
			<hr style="margin-top: 0px; margin-bottom: 10px;">
			i|ICG ajustat per sostenibilitat social
		</p>
	</div>
</body>
</html>