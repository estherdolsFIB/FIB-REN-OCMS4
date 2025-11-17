<?php

//require_once('config.php');
/*$conexion = mysql_connect(DB_HOST, DB_USER, DB_PASSWORD);
mysql_select_db(DB_DATABASE);*/

function eliminar_accents($string) { 
	return str_replace( array('á','à','é','è','í','ï','ó','ò','ú','ü'), array('a','a','e','e','i','i','o','o','u','u'), $string); 
}

$array_id=array('0','1','2','3','4','5','6','7','8','9','10','11','12','13','14','15','16','17','18','19','20','21');
$array_id_sectors=array('4','6','23','24','25','26','5','7','8','9','10','11','12','13','14','15','16','17','18','19','20','21');
$array_nom_sectors=array('AGRICULTURA, RAMADERIA, SILVICULTURA I PESCA','INDÚSTRIA','Indústria extractiva','Indústria manufacturera','Subministrament energètic','Subministrament d\'aigua, sanejament i reciclatge','CONSTRUCCIÓ','SERVEIS','Comerç i reparacions','Transport i emmagatzematge','Allotjament i restauració','Informació i comunicacions','Act. financeres i d\'assegurances','Act. immobiliàries','Act. professionals, científiques i tècniques','Act. administratives i auxiliars','Adm. pública, defensa i seguretat social','Educació','Sanitat i serveis socials','Act. artístiques, recreatives i d\'entreteniment','Altres serveis','Act. de les llars (serveis domèstics i autoproducció)');
$array_id_bolla = array(1,22,2,3,4,5,6,23,7,8,9,10,11,12,13,14,15,16,17,18,19,20);

?>

<!DOCTYPE html>
<html lang="en" class="no-js">
	<head>
    <meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
    <meta http-equiv="content-type" content="text/html; charset=UTF-8"/>
	<link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" />
    <link rel="stylesheet" href="../css/cartodb.css" />
    <link rel="stylesheet" href="../css/datatables.css" />
    <link rel="stylesheet" type="text/css" href="../css/component.css" />
    <link rel="stylesheet" href="../css/cartodb.css" />
    <link rel="stylesheet" href="//ajax.googleapis.com/ajax/libs/jqueryui/1.11.0/themes/smoothness/jquery-ui.css" />
    
<script type="text/javascript">
   function valueselect(sel) {
      var value = sel.options[sel.selectedIndex].value;
      window.location.href = "sectors_balears_2023_ca.php?sector="+value;
   }
</script>
	<script src="//libs.cartocdn.com/cartodb.js/v3/cartodb.js"></script>
    <script src="//code.jquery.com/jquery-2.1.1.min.js"></script>
    <script src="//cdn.datatables.net/1.10.1/js/jquery.dataTables.js"></script>
    <script src="//ajax.googleapis.com/ajax/libs/jqueryui/1.11.0/jquery-ui.min.js"></script>
<script type="text/javascript">
	$(document).ready(function(){ 
	

		var table = $('#geotaula').DataTable();
		table.columns.adjust().draw();



		$.fn.dataTableExt.sErrMode = 'throw';

		//$('#serveis').delay(1000).fadeIn(500);
		
		$('#contingut_sectors').delay(5000).fadeIn(1000);
		
		//$('#industria').delay(1000).fadeIn(500);
		$('.pbox').hide(0);
		
		$('ul').on('click', 'span', function () {
        var $li = $(this).closest('li');
        if($li.is('.current')){
            return;
        }
        
        //$('.current').not( $(this).closest('li').addClass('current') ).removeClass('current');
        // fade out all open subcontents
        $('.pbox:visible').hide(0);
        // fade in new selected subcontent
        $('.pbox[id=' + $(this).attr('data-id') + ']').show(0);
    }).find('a:first').click();
	
	$('div').on('click', 'span', function () {
        var $li2 = $(this).closest('div');
      
        $('.pbox:visible').hide(0);
        // fade in new selected subcontent
        $('.pbox[id=' + $(this).attr('data-id') + ']').show(0);
    }).find('a:first').click();

	

	/*var table2 = $('#taula_dades1').DataTable();
	table2.columns.adjust().draw();*/
	/*var table1 = $('#geotaula').DataTable();
	table1.columns.adjust().draw();
	var table2 = $('#geotaula2').DataTable();
	table2.columns.adjust().draw();*/
	$("#geotaula").on('init.dt', function () {
  		$("#geotaula_wrapper").addClass("d-flex");
  		$('#geotaula').DataTable().columns.adjust();
});
	
	});
	
	</script>
    
    

	<style type="text/css">

body,td, table {
		font-family: Inter,Arial,sans-serif;
		color:#444;
		font-size:14px;
	}
	.cartodb-popup.v2:before {
		display:none;
	}
	.cartodb-legend-stack, .cartodb-legend{
	
	box-shadow: none;
		-webkit-box-shadow: none;
		-moz-box-shadow: none;
	}
	
	.cartodb-searchbox:before {
		box-shadow: none;
		-webkit-box-shadow: none;
		-moz-box-shadow: none;
	}
	.contingut{
	position:absolute;
	left:1px;
	top:1px;
	width:100%;
	height:1000px;
	border:0px solid #ccc;
	}
	
	.contingut_sectors{

	background:#fff; 
	border:0px solid #ccc; 
	width:24%; 
	display: block;
	position:absolute; 
	top:2px; 
	float:right;
	right:2px;
	
	height:1px;
	z-index:1;
}

.ui-widget {
   /*font-size: 13px;*/
	font-family: Inter,Arial,sans-serif;
	box-shadow: 0px 0px 4px 4px #ccc;
}

.cartodb-legend bubble {
	display:none;

}

cella_fosca{

	background:#444;
	color:#fff;
	padding:10px;
	width:100%;

}

cella_clara{

	background:#fff;
	color:#444;
	padding:10px;
	width:100%;

}

.enllas {
	color:#fff;
	text-decoration:none;
}

.enllas:hover {
	color:#FFFFFF;
	text-decoration: underline;
}

.dataTables_paginate, .paging_full_numbers{
	display:none;
}


.ui-dialog-titlebar{
	margin:10px;
	background:#fff;
	color:#444;
	border:none;
	border-radius:0px;
	font-family: Inter,Arial,sans-serif;
	margin-bottom:0px;
	font-weight:bold;
	text-transform:uppercase;
}

.ui-dialog-title{

	padding:5px;
	
}

.dataTables_filter{

	display:none;

}

.sorting_1 {
	text-align:right;
}
	
.territori_tr{
	width: 130px;
	text-align: left;
}
.territori_tr_taronja{
	width: 130px;
	color: #ffa101;
}

.ui-widget-content{

border:1px solid #ccc;

}

.ui-corner-all, .ui-corner-top, .ui-corner-left, .ui-corner-tl{
border-radius:0px;
}

#geotaula6 tr:last-child td{
	border-bottom:none;
}

#geotaula4 tr:last-child td{
	border-bottom:none;
}

#geotaula tr:last-child td{
	border-bottom:none;
}

#geotaula2 tr:last-child td{
	border-bottom:none;
}

.ui-widget .ui-widget {
	box-shadow:none;
}
table.dataTable tbody td {
	border-bottom:1px solid #444;
}

table.dataTable thead th{
	border-bottom:1px solid #444;
}
</style>
	
		
            
		

	</head>
	<body>
    <?php 
	if(!isset($_GET["sector"])){
	$id=0;
	
}else{
	$id = array_search($_GET["sector"], $array_id_sectors);
}
//echo '---->'.$id; ?>
<div id="contingut_sectors" class="contingut_sectors">    
    <div id="selector">
    <form id="form1" name="form1" style="margin:10px;"><label>Sector/subsector: </label> 
    <select id="enterprisebox" onChange="javascript:valueselect(this)" style="width:100%; font-family: Inter,Arial,sans-serif;" >
    <option id="0">Seleccionau-n'hi un</option>
    <?php
	for($i=0;$i<count($array_id_sectors); $i++){
	
	if($array_id[$i]==1 || $array_id[$i]==6 || $array_id[$i]==7){
			 
		echo "
		      <option value='' disabled=\"disabled\">&nbsp;</option>
		      
			  ";
	}
		
		if($id==$array_id[$i]){
			echo "<option value='".$array_id_sectors[$i]."' selected>".$array_nom_sectors[$i]."</option>";
		}else{
			if($array_id[$i]==0 || $array_id[$i]==1 || $array_id[$i]==6 || $array_id[$i]==7){
				echo "<option value='".$array_id_sectors[$i]."'>".$array_nom_sectors[$i]."</option>";
			}else{
				echo "<option value='".$array_id_sectors[$i]."'>".$array_nom_sectors[$i]."</option>";
			}
		}
}
        
	?>
    </select>
</form>
	</div>

</div>
    
<div id="contingut" class="contingut">


    <div id="map"></div>

</div>

<div id="dialog">
        <div style="width:100%">
        <table border="0" style="border-spacing:0" id="taula_dades1">
        <tr><td style=" width:250px; padding-bottom:10px; padding-left:10px; padding-right:10px; border-bottom:1px solid #444"><div id="infoArxiu"></div></td><td id="infoArxiu2" style="width:100px; padding-bottom:10px; padding-left:10px; padding-right:10px; text-align:right; border-bottom:1px solid #444;">
        </td></tr>
        
        <tr><td style=" width:250px; padding:10px; border-bottom:1px solid #444"><div id="infoArxiu3"></div></td><td id="infoArxiu4" style="width:100px; padding:10px; text-align:right; border-bottom:1px solid #444">
        </td></tr>
        </table>
        
       
        </div>
        <div style="color:#444; padding:10px; font-weight:bold; margin-top:20px;">Municipis amb especialitzaci&oacute; similar</div>
        
        
        <!-- crea la taula i defineix els noms de les columnes. El mateix ordre que després, ull -->
        <div style="width:325px">
        
        <table id="geotaula" cellspacing="0" cellpadding="0">
            <thead>
                <tr>
                    <th style ="color:#FFF"></th>
                    <th style="text-align:right;">2021</th>
              		<th style="text-align:right;">2020</th>
                </tr>
            </thead>
        </table>
        </div>
      
         <div  style="color:#444; padding:10px;font-weight:bold; margin-top:20px;">Municipis amb contribuci&oacute; regional similar</div>
        
        
        <!-- crea la taula i defineix els noms de les columnes. El mateix ordre que després, ull -->
        <div style="width:325px">
        <table id="geotaula2" cellspacing="0" cellpadding="0">
            <thead>
                <tr>
                    <th style ="color:#FFF"></th>
                    <th style="text-align:right;">2021</th>
              		<th style="text-align:right;">2020</th>
                </tr>
            </thead>
        </table>
        </div>
        
        <div style="background:#ffa101; color:#fff; padding:10px; margin-bottom:2px">
        <!--&iquest;Quiere profundizar en la especializaci&oacute;n productiva de este municipio?-->
      
    
        <div id="infoArxiu5"></div>
        </div>
       
        
		<!--<div style="background:#ffa101; color:#fff; padding:10px; margin-bottom:2px">
        <div id="infoArxiu6"></div>
        </div>
        
        <?php if($array_id_sectors[$id] != 23 && $array_id_sectors[$id] != 25 && $array_id_sectors[$id] != 26){ 
		  echo '<div style="background:#ffa101; color:#fff; padding:10px; margin-bottom:10px">
					<div id="infoArxiu7"></div>
				</div>';
		
		 } ?>-->
</div>

    
    



    <script type="text/javascript">
	
	<?php
		/**/
	$sector_query = "_" . $array_id_sectors[$id] . "_";
	echo '
		var query = "SELECT codi, id, territorio, '.$sector_query.'ind_esp as ind_esp, '.$sector_query.'ind_esp_2020 as ind_esp_2020, '.$sector_query.'pes as pes, '.$sector_query.'pes_2020 as pes_2020, replace(cast(ROUND('.$sector_query.'ind_esp::numeric,3)AS varchar(5)),\'.\',\',\') AS ind_esp_1, replace(cast(ROUND('.$sector_query.'ind_esp_2020::numeric,3)AS varchar(5)),\'.\',\',\') as ind_esp2020, CONCAT(CONCAT(\'<span style=\"color:#444\">\', case when '.$sector_query.'pes_2020 < 0.05 and '.$sector_query.'pes_2020 >0 then \'<0,1\' else REPLACE(CAST(ROUND('.$sector_query.'pes_2020::numeric,1) AS varchar(5)),\'.\',\',\') end),\'%\') AS pes2020, 1 as ordre FROM i_especialitzacio_municipis2023 where '.$sector_query.'ind_esp >= ";
		
		var query3 = "SELECT codi, id, territorio, '.$sector_query.'ind_esp as ind_esp, '.$sector_query.'ind_esp_2020 as ind_esp_2020, '.$sector_query.'pes as pes, '.$sector_query.'pes_2020 as pes_2020, CONCAT(CONCAT(\'<span style=\"color:#ffa101\">\',case when '.$sector_query.'pes < 0.05 and '.$sector_query.'pes >0 then \'<0,1\' else REPLACE(CAST(ROUND('.$sector_query.'pes::numeric,1) AS varchar(5)),\'.\',\',\') end),\'%\') AS peso_1, CONCAT(CONCAT(\'<span style=\"color:#444\">\',case when '.$sector_query.'pes < 0.05 and '.$sector_query.'pes >0 then \'<0,1\' else REPLACE(CAST(ROUND('.$sector_query.'pes::numeric,1) AS varchar(5)),\'.\',\',\') end),\'%\') AS peso_2, CONCAT(\'<span style=\"color:#ffa101\">\',replace(cast(ROUND('.$sector_query.'ind_esp::numeric,3)AS varchar(5)),\'.\',\',\')) AS ind_esp_1, CONCAT(\'<span style=\"color:#444\">\',replace(cast(ROUND('.$sector_query.'ind_esp::numeric,3)AS varchar(5)),\'.\',\',\')) AS ind_esp_2, CONCAT(\'<span style=\"color:#ffa101\">\',territorio) as territorio_1,CONCAT(\'<span style=\"color:#ffa101\">\', REPLACE(CAST(ROUND('.$sector_query.'ind_esp_2020::numeric,3) AS varchar(10)),\'.\',\',\')) as ind_esp2020,  CONCAT(CONCAT(\'<span style=\"color:#444\">\', case when '.$sector_query.'pes_2020 < 0.05 and '.$sector_query.'pes_2020 >0 then \'<0,1\' else REPLACE(CAST(ROUND('.$sector_query.'pes_2020::numeric,1) AS varchar(5)),\'.\',\',\') end),\'%\') AS pes2020, 2 as ordre FROM i_especialitzacio_municipis2023 WHERE '.$sector_query.'ind_esp = ";
		
		var query3_union = "SELECT codi, id, CONCAT(\'<span style=\"color:#ffa101\">\',territorio) as territorio, '.$sector_query.'ind_esp as ind_esp, '.$sector_query.'ind_esp_2020 as ind_esp_2020, '.$sector_query.'pes as pes, '.$sector_query.'pes_2020 as pes_2020, CONCAT(\'<span style=\"color:#ffa101\">\',replace(cast(ROUND('.$sector_query.'ind_esp::numeric,3)AS varchar(5)),\'.\',\',\')) AS ind_esp_1, CONCAT(\'<span style=\"color:#ffa101\">\', REPLACE(CAST(ROUND('.$sector_query.'ind_esp_2020::numeric,3) AS varchar(10)),\'.\',\',\')) as ind_esp2020,  CONCAT(CONCAT(\'<span style=\"color:#444\">\', case when '.$sector_query.'pes_2020 < 0.05 and '.$sector_query.'pes_2020 >0 then \'<0,1\' else REPLACE(CAST(ROUND('.$sector_query.'pes_2020::numeric,1) AS varchar(5)),\'.\',\',\') end),\'%\') AS pes2020, 2 as ordre FROM i_especialitzacio_municipis2023 WHERE '.$sector_query.'ind_esp = ";

		var query4 = "SELECT codi, id, territorio, '.$sector_query.'ind_esp as ind_esp, '.$sector_query.'ind_esp_2020 as ind_esp_2020, '.$sector_query.'pes as pes, '.$sector_query.'pes_2020 as pes_2020, replace(cast(ROUND('.$sector_query.'ind_esp::numeric,3)AS varchar(5)),\'.\',\',\') AS ind_esp_1,	CONCAT(\'<span style=\"color:#444\">\',replace(cast(ROUND('.$sector_query.'ind_esp_2020::numeric,3)AS varchar(5)),\'.\',\',\')) as ind_esp2020, CONCAT(CONCAT(\'<span style=\"color:#444\">\',case when '.$sector_query.'pes_2020 < 0.05 and '.$sector_query.'pes_2020 >0 then \'<0,1\' else REPLACE(CAST(ROUND('.$sector_query.'pes_2020::numeric,1) AS varchar(5)),\'.\',\',\') end),\'%\') AS pes2020, 3 as ordre FROM i_especialitzacio_municipis2023 WHERE '.$sector_query.'ind_esp ";

		var query2 = "SELECT codi, id, territorio, '.$sector_query.'ind_esp as ind_esp, '.$sector_query.'ind_esp_2020 as ind_esp_2020, '.$sector_query.'pes as pes, '.$sector_query.'pes_2020 as pes_2020, CONCAT(case when '.$sector_query.'pes < 0.05 and '.$sector_query.'pes >0 then \'<0,1\' else REPLACE(CAST(ROUND('.$sector_query.'pes::numeric,1) AS varchar(5)),\'.\',\',\') end, \'%\') as peso_1, ROUND('.$sector_query.'ind_esp_2020::numeric,3) as ind_esp2020, CONCAT(CONCAT(\'<span style=\"color:#444\">\',case when '.$sector_query.'pes_2020 < 0.05 and '.$sector_query.'pes_2020 >0 then \'<0,1\' else REPLACE(CAST(ROUND('.$sector_query.'pes_2020::numeric,1) AS varchar(5)),\'.\',\',\') end),\'%\') AS pes2020, 1 as ordre FROM i_especialitzacio_municipis2023 WHERE '.$sector_query.'pes >= ";

		var query5 = "SELECT codi, id, CONCAT(\'<span style=\"color:#ffa101\">\',territorio) as territorio_, '.$sector_query.'ind_esp as ind_esp, '.$sector_query.'ind_esp_2020 as ind_esp_2020, '.$sector_query.'pes as pes, '.$sector_query.'pes_2020 as pes_2020, CONCAT(CONCAT(\'<span style=\"color:#ffa101\">\',case when '.$sector_query.'pes < 0.05 and '.$sector_query.'pes >0 then \'<0,1\' else REPLACE(CAST(ROUND('.$sector_query.'pes::numeric,1) AS varchar(5)),\'.\',\',\') end),\'%\') AS peso_1, ROUND('.$sector_query.'ind_esp_2020::numeric,3) as ind_esp2020, CONCAT(CONCAT(\'<span style=\"color:#ffa101\">\',case when '.$sector_query.'pes_2020 < 0.05 and '.$sector_query.'pes_2020 >0 then \'<0,1\' else REPLACE(CAST(ROUND('.$sector_query.'pes_2020::numeric,1) AS varchar(5)),\'.\',\',\') end),\'%\') AS pes2020, 2 as ordre FROM i_especialitzacio_municipis2023 WHERE '.$sector_query.'pes = ";

		var query6 = "SELECT codi, id, territorio, '.$sector_query.'ind_esp as ind_esp, '.$sector_query.'ind_esp_2020 as ind_esp_2020, '.$sector_query.'pes as pes, '.$sector_query.'pes_2020 as pes_2020, CONCAT(case when '.$sector_query.'pes < 0.05 and '.$sector_query.'pes >0 then \'<0,1\' else REPLACE(CAST(ROUND('.$sector_query.'pes::numeric,1) AS varchar(5)),\'.\',\',\') end, \'%\') as peso_1, ROUND('.$sector_query.'ind_esp_2020::numeric,3) as ind_esp2020, CONCAT(CONCAT(\'<span style=\"color:#444\">\',case when '.$sector_query.'pes_2020 < 0.05 and '.$sector_query.'pes_2020 >0 then \'<0,1\' else REPLACE(CAST(ROUND('.$sector_query.'pes_2020::numeric,1) AS varchar(5)),\'.\',\',\') end),\'%\') AS pes2020, 3 as ordre FROM i_especialitzacio_municipis2023 WHERE '.$sector_query.'pes ";';
		
		/*var query5 = "SELECT codi, id, territorio, '.$sector_query.'ind_esp as ind_esp, '.$sector_query.'ind_esp_2020 as ind_esp_2020, '.$sector_query.'pes as pes, '.$sector_query.'pes_2020 as pes_2020, CONCAT(CONCAT(\'<span style=\"color:#ffa101\">\',case when '.$sector_query.'pes < 0.05 and '.$sector_query.'pes >0 then \'<0,1\' else REPLACE(CAST(ROUND('.$sector_query.'pes::numeric,1) AS varchar(5)),\'.\',\',\') end),\'%\') AS peso_1, CONCAT(\'<span style=\"color:#ffa101\">\',territorio) as territorio_1, ROUND('.$sector_query.'ind_esp_2020::numeric,3) as ind_esp2020, CONCAT(CONCAT(\'<span style=\"color:#ffa101\">\',case when '.$sector_query.'pes_2020 < 0.05 and '.$sector_query.'pes_2020 >0 then \'<0,1\' else REPLACE(CAST(ROUND('.$sector_query.'pes_2020::numeric,1) AS varchar(5)),\'.\',\',\') end),\'%\') AS pes2020 FROM i_especialitzacio_municipis2023 WHERE '.$sector_query.'pes = ";*/
	?>
	

       var sql = new cartodb.SQL({ user: 'impulsa' }); 
		var sql2 = new cartodb.SQL({ user: 'impulsa' });
		var sql3 = new cartodb.SQL({ user: 'impulsa' }); 
		var sql4 = new cartodb.SQL({ user: 'impulsa' });
		var sql5 = new cartodb.SQL({ user: 'impulsa' });
		var sql6 = new cartodb.SQL({ user: 'impulsa' }); 
        var oTable = null;
		var oTable2 = null;
		var oTable3 = null;
		var oTable4 = null;
		var oTable5 = null;
		var oTable6 = null;
		
        var selectedLayer;
		
		oTable = $('#geotaula')
        .dataTable(
        {
            "aaData" : [],
            //"sScrollY" : "400",
			"sScrollY" : false,
            "scrollX": false,
            "bScrollCollapse" : false,
            "dom" : 'T<"clear">lfrtip',
            "sPaginationType" : "full_numbers",
			//"sPaginationType" : "full_numbers",
            "bSortClasses" : true,
            "aaSorting" : [ /*[ 2, "desc" ]*/ ],
            "iDisplayLength" : 25,
            "oLanguage" : {
                "oPaginate" : {
                    "sFirst" : "",
                    "sLast" : "",
                    "sNext" : "",
                    "sPrevious" : ""
                },
				//"sInfo" : " <b> _TOTAL_ </b> (_START_ a _END_)",
                "sInfo" : "",
                "sInfoEmpty" : "",
                "sInfoFiltered" : "Filtrant _MAX_ registres",
                //"sLengthMenu" : "Veure _MENU_ resultats",
				"sLengthMenu" : "",
                "sProcessing" : "Cercant...",
                "sSearch" : "",
				//"sSearch" : "Filtrar registres:",
                "sZeroRecords" : " "
            },
            /* ordre de les columnes de dades, relacionat amb els títols de més amunt. */
            /* S'han de canviar els dos alhora! */
            "aoColumns" : [
			<?php
			
			
				echo '{"data": "territorio",
						"bSortable": false,
						"sClass":"territori_tr"},
					  {"data": "ind_esp_1",
					  "bSortable": false,
					  "sClass": "sorting_1"},
					  {"data": "ind_esp2020",
					  "bSortable": false,
					  "sClass": "sorting_1"},';
			
			
			?>
           
        
            ],
        });



		oTable2 = $('#geotaula2')
				.dataTable(
				{
				
					"aaData" : [],
					//"sScrollY" : "400",
					"sScrollY" : false,
					"scrollX": false,
					"bScrollCollapse" : false,
					"dom" : 'T<"clear">lfrtip',
					"sPaginationType" : "full_numbers",
					//"sPaginationType" : "full_numbers",
					"bSortClasses" : false,
					"aaSorting" : [ /*[ 2, "desc" ]*/ ],
					"iDisplayLength" : 25,
					"oLanguage" : {
						"oPaginate" : {
							"sFirst" : "",
							"sLast" : "",
							"sNext" : "",
							"sPrevious" : ""
						},
						//"sInfo" : " <b> _TOTAL_ </b> (_START_ a _END_)",
						"sInfo" : "",
						"sInfoEmpty" : "",
						"sInfoFiltered" : "Filtrant _MAX_ registres",
						//"sLengthMenu" : "Veure _MENU_ resultats",
						"sLengthMenu" : "",
						"sProcessing" : "Cercant...",
						"sSearch" : "",
						//"sSearch" : "Filtrar registres:",
						"sZeroRecords" : " "
					},
					/* ordre de les columnes de dades, relacionat amb els títols de més amunt. */
					/* S'han de canviar els dos alhora! */
					"aoColumns" : [
					<?php
			
			
				echo '{"data": "territorio",
						"bSortable": false,
						"sClass":"territori_tr"},
					  {"data": "peso_1",
					  "bSortable": false,
					  "sClass": "sorting_1"},
					  {"data": "pes2020",
					  "bSortable": false,
					  "sClass": "sorting_1"},';
			
			?>
				   
				
					],
				});
				
			
       


        $( "#dialog" ).dialog({
            title: "",
            height: "auto",
            width: 380,
			position: '20px',
            autoOpen: false,
			position: {
					my: "left+20 top+90",
					at: "left top",
					of: window
				}
        });

		
      function main() {
	

        


	  
	  	
	  <?php
	  
	 
        echo "cartodb.createVis('map', '";
		if($id==0){
			//Agricultura
			echo "https://impulsa.carto.com/api/v2/viz/5a59b84e-72d4-4384-8b4e-12ccb228a60a/viz.json";
			
			}else if($id==1){
			//Industria
			echo "https://impulsa.carto.com/api/v2/viz/01ce3d5c-6748-4c85-ad3d-6d0eaf6f6eb2/viz.json";
			
			}else if($id==6){
			//Construcció
			echo "https://impulsa.carto.com/api/v2/viz/b57b6ddf-35e4-4225-bac5-6e0195714321/viz.json";
			
			}else if($id==7){
			//Serveis
			echo "https://impulsa.carto.com/api/v2/viz/2c7948ba-aef6-4711-95aa-efd0e2447ed9/viz.json";
			
			}else if($id==2){
			//Industria Extractiva
			echo "https://impulsa.carto.com/api/v2/viz/3eb26db2-d699-49dd-98e1-dd0ad1bfc43c/viz.json";
			
			}else if($id==3){
			//Industria manufacturera
			echo "https://impulsa.carto.com/api/v2/viz/75953ee7-ccf1-4e95-a06d-000593be10a8/viz.json";
			
			}else if($id==4){
			//Suministro energetico
			echo "https://impulsa.carto.com/api/v2/viz/867772db-0e75-4fd6-bb12-99c1fa9e59db/viz.json";
			
			}else if($id==5){
			//Suministro agua
			echo "https://impulsa.carto.com/api/v2/viz/42e4335e-182b-4d2e-a6b2-be00d942d259/viz.json";
			
			}else if($id==8){
			//Comercio y reparaciones
			echo "https://impulsa.carto.com/api/v2/viz/1a59d472-fd67-4f1c-9c2a-9c1d58714292/viz.json";
			
			}else if($id==9){
			//Transporte y almacenaje
			echo "https://impulsa.carto.com/api/v2/viz/d487f68b-4490-4c26-8754-c00ece1e1b87/viz.json";
			
			}else if($id==10){
			//Hosteleria
			echo "https://impulsa.carto.com/api/v2/viz/a8961cf2-ad7f-4dba-aa68-424d235e5313/viz.json";
			
			}else if($id==11){
			//Informacion y comunicaciones
			echo "https://impulsa.carto.com/api/v2/viz/59755212-4874-4b1b-9700-f3fde50ad412/viz.json";
			
			}else if($id==12){
			//Act financieras
			echo "https://impulsa.carto.com/api/v2/viz/91af8ca7-abc9-4858-b183-0cb06e2bdf97/viz.json";
			
			}else if($id==13){
			//Act inmobiliarias
			echo "https://impulsa.carto.com/api/v2/viz/cd78a96e-af11-47fa-9736-4557b443b438/viz.json";
			
			}else if($id==14){
			//Act profesionales
			echo "https://impulsa.carto.com/api/v2/viz/225fe830-088b-4851-969b-f0736289e9ce/viz.json";
			
			}else if($id==15){
			//Act administrativas
			echo "https://impulsa.carto.com/api/v2/viz/e945653c-5894-468b-ae4a-65817e833209/viz.json";
			
			}else if($id==16){
			//Adm publicas
			echo "https://impulsa.carto.com/api/v2/viz/17eb0d79-aff9-4da8-be25-a56f85eb9194/viz.json";
			
			}else if($id==17){
			//Educacion
			echo "https://impulsa.carto.com/api/v2/viz/83725f0e-2b89-46e5-82d6-63b4315a3f07/viz.json";
			
			}else if($id==18){
			//Sanidad
			echo "https://impulsa.carto.com/api/v2/viz/7eece06d-abf1-49fe-8c12-dd7c4d4e8af7/viz.json";
			
			}else if($id==19){
			//Act artisticas
			echo "https://impulsa.carto.com/api/v2/viz/8aead006-ee87-4d40-b163-0b001c823f56/viz.json";
			
			}else if($id==20){
			//Otros servicios
			echo "https://impulsa.carto.com/api/v2/viz/7a3b9ed8-818a-47f8-8a8c-d7aaf1db4804/viz.json";
			
			}else if($id==21){
			//Hogares
			echo "https://impulsa.carto.com/api/v2/viz/10cbd962-0810-473f-9ca0-c02a7af98b57/viz.json";
			
			}else{
			//Agricultura
			echo "https://impulsa.carto.com/api/v2/viz/5a59b84e-72d4-4384-8b4e-12ccb228a60a/viz.json";
			}
		
		echo "', {
            zoomControl: false,
            center: [39.35,2.76],
			cartodb_logo:false,
			legends:false,
            zoom: 9
        }).done(function(vis, layers) {
		
            //crea el selector amb la capa 1 que és la que té les subcapes vectorials.
            createSelector(layers[1]);

            layers[1].on('featureClick', function(e, pos, latlng, data, layerNumber){
                //oculta ambdues taules
                $( \"#geotaula_wrapper\" ).hide();
					
               
                    //mostra la taula que correspon
                    $( \"#geotaula_wrapper\" ).show();
					";
					
					
                    echo "var qclick_t = \"SELECT * FROM (\" + query + data.ind_esp + \" AND territorio<>'\"+data.territorio+\"' ORDER BY ".$sector_query."ind_esp ASC LIMIT 2) a ORDER BY a.ind_esp DESC\";";
		  			echo "var qclick3 = query3_union+ data.ind_esp+\" AND territorio='\"+data.territorio+\"' ORDER BY ".$sector_query."ind_esp ASC LIMIT 1\";";
		  			echo "if (data.ind_esp==0) var qclick4 = query4 + \"<=\" + data.ind_esp+\" AND territorio<>'\"+data.territorio+\"' ORDER BY ".$sector_query."ind_esp DESC LIMIT 2\";";
		  			echo "else var qclick4 = query4 + \"<\" + data.ind_esp+\" AND territorio<>'\"+data.territorio+\"' ORDER BY ".$sector_query."ind_esp DESC LIMIT 2\";";
		  			echo "var qclick = \"(\" + qclick_t + \") UNION (\" + qclick3 + \") UNION (\" + qclick4 + \") ORDER BY ind_esp DESC, ordre ASC\";";
		  			
                    echo "sql.execute(qclick)
                    .done(function(data) {
                        $( \"#dialog\" ).dialog(\"open\");

						$( \"#geotaula\" ).width('100%');
						$( \"#geotaula2\" ).width('100%');

                        //console.log('Aquest' + data.rows);

                        /* afegfeix les dades de l'arxiu al capdamunt de la taula sota el títol del modal de la taula */
                        var arxiu = data.rows[0];
						
                        
						

                        oTable.fnClearTable();
                        oTable.fnAddData(data.rows);

                       

                    })
                    .error(function(errors) {
                                // errors contains a list of errors
                                //console.log(\"errors:\" + errors);
                            });
							
							
							

               

            });
			
			layers[1].on('featureClick', function(e, pos, latlng, data3, layerNumber){
                //oculta ambdues taules
                $( \"#geotaula3_wrapper\" ).hide();

               		
                    //mostra la taula que correspon
                    $( \"#geotaula3_wrapper\" ).show();";
					
					
						echo "var qclick3 = query3 + data3.ind_esp+\" AND territorio='\"+data3.territorio+\"' ORDER BY ".$sector_query."ind_esp ASC LIMIT 1\";";
					
					
                    echo "sql3.execute(qclick3)
                    .done(function(data3) {
                        $( \"#dialog\" ).dialog(\"open\");
						

                        //console.log(data3.rows);

                        /* afegfeix les dades de l'arxiu al capdamunt de la taula sota el títol del modal de la taula */
                        var arxiu3 = data3.rows[0];
						
						
						$( \"#infoArxiu\").html(\"<td>&Iacute;ndex d'especialitzaci&oacute; </td>\");
						$( \"#infoArxiu2\").html(arxiu3.ind_esp_2.toString().replace('.',','));";
						
						
							echo "$( \"#infoArxiu3\").html(\"<td>% VAB regional</td>\");
							$( \"#infoArxiu4\").html(arxiu3.peso_2);";
		  				//(is_null($array_taxes[0]['var_ocup_2011_'.$columna]) ? 'null' :$array_taxes[0]['var_ocup_2011_'.$columna])
						
						//CASE WHEN pes < 0.05 AND pes > 0
      // 					THEN '< 0,1'
//       					ELSE REPLACE(case when pes < 0.05 and pes >0 then \'<0,1\' else pes2 end,'a','')
//						END AS pes_4,
						
							echo"$( \"#infoArxiu5\").html(\"<a class='enllas' href='illes_sectors_2023_ca.php?sector=".$array_id_sectors[$id]."' style='color:#fff'>Vols localitzar la presència d\'aquest sector per illes?</a>\");";
						//echo "$( \"#infoArxiu7\").html(\"<a class='enllas' href='//www.impulsabalears.org/index.php/ca/recursos/i-eines/i-especialitzaci%C3%B3/mapes-interregionals?sector=".$array_id_sectors[$id]."' target='_parent' style='color:#fff'>Vols situar a l\'entramat regional europeu el grau d\'especialització de les Balears en aquest sector?</a>\");";
						

                       /*echo " oTable3.fnClearTable();
                        	  oTable3.fnAddData(data3.rows);";
						*/
						
							echo "$( \"#dialog\" ).dialog( \"option\", \"title\", arxiu3.territorio+\" - ".$array_nom_sectors[$id]."\" );";
						
						
					    echo "
					
                    })
                    .error(function(errors) {
                                // errors contains a list of errors
                                //console.log(\"errors:\" + errors);
                            });
							
							
							

               

            });
			
			
			layers[1].on('featureClick', function(e, pos, latlng, data2, layerNumber){
                //oculta ambdues taules
                $( \"#geotaula2_wrapper\" ).hide();

               
                    //mostra la taula que correspon
                    $( \"#geotaula2_wrapper\" ).show();";
					
					
						echo "var qclick_t = \"SELECT * FROM (\" + query2 + data2.pes +\" AND territorio<>'\"+data2.territorio+\"' ORDER BY ".$sector_query."pes ASC LIMIT 2) a ORDER BY a.pes DESC\";";
						echo "var qclick5 = query5 + data2.pes+\" AND territorio='\"+data2.territorio+\"' ORDER BY ".$sector_query."pes ASC LIMIT 1\";";
		  				echo "if (data2.pes==0) var qclick6 = query6 + \"<=\" + data2.pes+\"  AND territorio<>'\"+data2.territorio+\"' ORDER BY ".$sector_query."pes DESC LIMIT 2\";";
						echo "else var qclick6 = query6 + \"<\" + data2.pes+\"  AND territorio<>'\"+data2.territorio+\"' ORDER BY ".$sector_query."pes DESC LIMIT 2\";";
		  				echo "var qclick2 = \"(\" + qclick_t + \") UNION (\" + qclick5 + \") UNION (\" + qclick6 + \") ORDER BY pes DESC, ordre ASC\";";
		  			
					echo "sql2.execute(qclick2)
                    .done(function(data2) {
                        $( \"#dialog\" ).dialog(\"open\");

                        //console.log(data2.rows);

                        /* afegfeix les dades de l'arxiu al capdamunt de la taula sota el títol del modal de la taula */
                        var arxiu2 = data2.rows[0];
						
                       
						

                        oTable2.fnClearTable();
                        oTable2.fnAddData( data2.rows );

                      

                    })
                    .error(function(errors) {
                                // errors contains a list of errors
                                //console.log(\"errors:\" + errors);
                            });
							
							
							

               

            });
			
        });

    }

    function createSelector(layers) {
				
				layers.getSubLayer(1).show();
				layers.getSubLayer(0).show(); // arxius
              
			  
              
      }";
		
		
		
		
		?>
		
      
      window.onload = main;
    </script>
            
		<script src="../js/classie.js"></script>
		<script src="../js/gnmenu.js"></script>
		<script type="text/javascript">
		
			

			

			new gnMenu( document.getElementById( 'gn-menu' ) );
			
		</script>
        
        <div class="cartodb-legend-stack" style="display: block;"><div class="cartodb-legend wrapper" style="display: block;"><div class="cartodb-legend bubble">	
<div class="legend-title">Pes sobre el VAB regional</div>
<ul>
	<li style="font-size:30px; position:relative; top:0px">
	-
	</li>
	<li class="graph" style="background: rgb(255, 255, 255);">
		<div class="bubbles"></div>
	</li>
	<li style="font-size:30px; position:relative; top:0px">
	+
	</li>
</ul>
</div></div>
			<div class="cartodb-legend wrapper" style="display: block;"><div class="cartodb-legend choropleth">	
<div class="legend-title">Índex d'especialització</div>
<ul>
	<!--<li class="min" style="font-size:30px; position:relative; top:0px">
		-
	</li>
	<li class="max" style="font-size:30px; position:relative; top:0px">
		+
	</li>-->
	<center><table style="width: 195px; border: none; border-spacing: 0px;">
		<tr>
			<td style="text-align: center;">
				<li class="min" style="font-size:30px; position:relative; top:0px; text-align: center">
					&nbsp;-
				</li>
			</td>
			<td style="text-align: -webkit-center; margin-left: 10px;">
				<li class="graph count_315" style="width: 130px;">
				<div class="colors">
				<div class="quartile" style="background-color:#444"></div>
				<div class="quartile" style="background-color:#c7c7c7"></div>
				<div class="quartile" style="background-color:#ffdea1"></div>
				<div class="quartile" style="background-color:#ffa101"></div>
				<div class="quartile" style="background-color:#ff6c00"></div>
				</div>
				</li>
			</td>
			<td style="text-align: center;">
				<li class="min" style="font-size:30px; position:relative; top:0px">
					+&nbsp;
				</li>
			</td>
		</tr>
	</table></center>
</ul>
</div></div></div>
	</body>
</html>