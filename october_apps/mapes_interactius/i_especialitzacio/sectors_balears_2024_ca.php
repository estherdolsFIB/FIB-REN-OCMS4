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
      window.location.href = "sectors_balears_2024_ca.php?sector="+value;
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
                    <th style="text-align:right;">2022</th>
              		<th style="text-align:right;">2021</th>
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
                    <th style="text-align:right;">2022</th>
              		<th style="text-align:right;">2021</th>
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
		var query = "SELECT codi, id, territorio, '.$sector_query.'ind_esp as ind_esp, '.$sector_query.'ind_esp_2021 as ind_esp_2021, '.$sector_query.'pes as pes, '.$sector_query.'pes_2021 as pes_2021, replace(cast(ROUND('.$sector_query.'ind_esp::numeric,3)AS varchar(5)),\'.\',\',\') AS ind_esp_1, replace(cast(ROUND('.$sector_query.'ind_esp_2021::numeric,3)AS varchar(5)),\'.\',\',\') as ind_esp2021, CONCAT(CONCAT(\'<span style=\"color:#444\">\', case when '.$sector_query.'pes_2021 < 0.05 and '.$sector_query.'pes_2021 >0 then \'<0,1\' else REPLACE(CAST(ROUND('.$sector_query.'pes_2021::numeric,1) AS varchar(5)),\'.\',\',\') end),\'%\') AS pes2021, 1 as ordre FROM i_especialitzacio_municipis2024 where '.$sector_query.'ind_esp >= ";
		
		var query3 = "SELECT codi, id, territorio, '.$sector_query.'ind_esp as ind_esp, '.$sector_query.'ind_esp_2021 as ind_esp_2021, '.$sector_query.'pes as pes, '.$sector_query.'pes_2021 as pes_2021, CONCAT(CONCAT(\'<span style=\"color:#ffa101\">\',case when '.$sector_query.'pes < 0.05 and '.$sector_query.'pes >0 then \'<0,1\' else REPLACE(CAST(ROUND('.$sector_query.'pes::numeric,1) AS varchar(5)),\'.\',\',\') end),\'%\') AS peso_1, CONCAT(CONCAT(\'<span style=\"color:#444\">\',case when '.$sector_query.'pes < 0.05 and '.$sector_query.'pes >0 then \'<0,1\' else REPLACE(CAST(ROUND('.$sector_query.'pes::numeric,1) AS varchar(5)),\'.\',\',\') end),\'%\') AS peso_2, CONCAT(\'<span style=\"color:#ffa101\">\',replace(cast(ROUND('.$sector_query.'ind_esp::numeric,3)AS varchar(5)),\'.\',\',\')) AS ind_esp_1, CONCAT(\'<span style=\"color:#444\">\',replace(cast(ROUND('.$sector_query.'ind_esp::numeric,3)AS varchar(5)),\'.\',\',\')) AS ind_esp_2, CONCAT(\'<span style=\"color:#ffa101\">\',territorio) as territorio_1,CONCAT(\'<span style=\"color:#ffa101\">\', REPLACE(CAST(ROUND('.$sector_query.'ind_esp_2021::numeric,3) AS varchar(10)),\'.\',\',\')) as ind_esp2021,  CONCAT(CONCAT(\'<span style=\"color:#444\">\', case when '.$sector_query.'pes_2021 < 0.05 and '.$sector_query.'pes_2021 >0 then \'<0,1\' else REPLACE(CAST(ROUND('.$sector_query.'pes_2021::numeric,1) AS varchar(5)),\'.\',\',\') end),\'%\') AS pes2021, 2 as ordre FROM i_especialitzacio_municipis2024 WHERE '.$sector_query.'ind_esp = ";
		
		var query3_union = "SELECT codi, id, CONCAT(\'<span style=\"color:#ffa101\">\',territorio) as territorio, '.$sector_query.'ind_esp as ind_esp, '.$sector_query.'ind_esp_2021 as ind_esp_2021, '.$sector_query.'pes as pes, '.$sector_query.'pes_2021 as pes_2021, CONCAT(\'<span style=\"color:#ffa101\">\',replace(cast(ROUND('.$sector_query.'ind_esp::numeric,3)AS varchar(5)),\'.\',\',\')) AS ind_esp_1, CONCAT(\'<span style=\"color:#ffa101\">\', REPLACE(CAST(ROUND('.$sector_query.'ind_esp_2021::numeric,3) AS varchar(10)),\'.\',\',\')) as ind_esp2021,  CONCAT(CONCAT(\'<span style=\"color:#444\">\', case when '.$sector_query.'pes_2021 < 0.05 and '.$sector_query.'pes_2021 >0 then \'<0,1\' else REPLACE(CAST(ROUND('.$sector_query.'pes_2021::numeric,1) AS varchar(5)),\'.\',\',\') end),\'%\') AS pes2021, 2 as ordre FROM i_especialitzacio_municipis2024 WHERE '.$sector_query.'ind_esp = ";

		var query4 = "SELECT codi, id, territorio, '.$sector_query.'ind_esp as ind_esp, '.$sector_query.'ind_esp_2021 as ind_esp_2021, '.$sector_query.'pes as pes, '.$sector_query.'pes_2021 as pes_2021, replace(cast(ROUND('.$sector_query.'ind_esp::numeric,3)AS varchar(5)),\'.\',\',\') AS ind_esp_1,	CONCAT(\'<span style=\"color:#444\">\',replace(cast(ROUND('.$sector_query.'ind_esp_2021::numeric,3)AS varchar(5)),\'.\',\',\')) as ind_esp2021, CONCAT(CONCAT(\'<span style=\"color:#444\">\',case when '.$sector_query.'pes_2021 < 0.05 and '.$sector_query.'pes_2021 >0 then \'<0,1\' else REPLACE(CAST(ROUND('.$sector_query.'pes_2021::numeric,1) AS varchar(5)),\'.\',\',\') end),\'%\') AS pes2021, 3 as ordre FROM i_especialitzacio_municipis2024 WHERE '.$sector_query.'ind_esp ";

		var query2 = "SELECT codi, id, territorio, '.$sector_query.'ind_esp as ind_esp, '.$sector_query.'ind_esp_2021 as ind_esp_2021, '.$sector_query.'pes as pes, '.$sector_query.'pes_2021 as pes_2021, CONCAT(case when '.$sector_query.'pes < 0.05 and '.$sector_query.'pes >0 then \'<0,1\' else REPLACE(CAST(ROUND('.$sector_query.'pes::numeric,1) AS varchar(5)),\'.\',\',\') end, \'%\') as peso_1, ROUND('.$sector_query.'ind_esp_2021::numeric,3) as ind_esp2021, CONCAT(CONCAT(\'<span style=\"color:#444\">\',case when '.$sector_query.'pes_2021 < 0.05 and '.$sector_query.'pes_2021 >0 then \'<0,1\' else REPLACE(CAST(ROUND('.$sector_query.'pes_2021::numeric,1) AS varchar(5)),\'.\',\',\') end),\'%\') AS pes2021, 1 as ordre FROM i_especialitzacio_municipis2024 WHERE '.$sector_query.'pes >= ";

		var query5 = "SELECT codi, id, CONCAT(\'<span style=\"color:#ffa101\">\',territorio) as territorio_, '.$sector_query.'ind_esp as ind_esp, '.$sector_query.'ind_esp_2021 as ind_esp_2021, '.$sector_query.'pes as pes, '.$sector_query.'pes_2021 as pes_2021, CONCAT(CONCAT(\'<span style=\"color:#ffa101\">\',case when '.$sector_query.'pes < 0.05 and '.$sector_query.'pes >0 then \'<0,1\' else REPLACE(CAST(ROUND('.$sector_query.'pes::numeric,1) AS varchar(5)),\'.\',\',\') end),\'%\') AS peso_1, ROUND('.$sector_query.'ind_esp_2021::numeric,3) as ind_esp2021, CONCAT(CONCAT(\'<span style=\"color:#ffa101\">\',case when '.$sector_query.'pes_2021 < 0.05 and '.$sector_query.'pes_2021 >0 then \'<0,1\' else REPLACE(CAST(ROUND('.$sector_query.'pes_2021::numeric,1) AS varchar(5)),\'.\',\',\') end),\'%\') AS pes2021, 2 as ordre FROM i_especialitzacio_municipis2024 WHERE '.$sector_query.'pes = ";

		var query6 = "SELECT codi, id, territorio, '.$sector_query.'ind_esp as ind_esp, '.$sector_query.'ind_esp_2021 as ind_esp_2021, '.$sector_query.'pes as pes, '.$sector_query.'pes_2021 as pes_2021, CONCAT(case when '.$sector_query.'pes < 0.05 and '.$sector_query.'pes >0 then \'<0,1\' else REPLACE(CAST(ROUND('.$sector_query.'pes::numeric,1) AS varchar(5)),\'.\',\',\') end, \'%\') as peso_1, ROUND('.$sector_query.'ind_esp_2021::numeric,3) as ind_esp2021, CONCAT(CONCAT(\'<span style=\"color:#444\">\',case when '.$sector_query.'pes_2021 < 0.05 and '.$sector_query.'pes_2021 >0 then \'<0,1\' else REPLACE(CAST(ROUND('.$sector_query.'pes_2021::numeric,1) AS varchar(5)),\'.\',\',\') end),\'%\') AS pes2021, 3 as ordre FROM i_especialitzacio_municipis2024 WHERE '.$sector_query.'pes ";';
		
		/*var query5 = "SELECT codi, id, territorio, '.$sector_query.'ind_esp as ind_esp, '.$sector_query.'ind_esp_2021 as ind_esp_2021, '.$sector_query.'pes as pes, '.$sector_query.'pes_2021 as pes_2021, CONCAT(CONCAT(\'<span style=\"color:#ffa101\">\',case when '.$sector_query.'pes < 0.05 and '.$sector_query.'pes >0 then \'<0,1\' else REPLACE(CAST(ROUND('.$sector_query.'pes::numeric,1) AS varchar(5)),\'.\',\',\') end),\'%\') AS peso_1, CONCAT(\'<span style=\"color:#ffa101\">\',territorio) as territorio_1, ROUND('.$sector_query.'ind_esp_2021::numeric,3) as ind_esp2021, CONCAT(CONCAT(\'<span style=\"color:#ffa101\">\',case when '.$sector_query.'pes_2021 < 0.05 and '.$sector_query.'pes_2021 >0 then \'<0,1\' else REPLACE(CAST(ROUND('.$sector_query.'pes_2021::numeric,1) AS varchar(5)),\'.\',\',\') end),\'%\') AS pes2021 FROM i_especialitzacio_municipis2024 WHERE '.$sector_query.'pes = ";*/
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
					  {"data": "ind_esp2021",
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
					  {"data": "pes2021",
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
			echo "https://impulsa.carto.com/api/v2/viz/0db1e865-f6f1-4dd7-8a10-0842caebf560/viz.json";
			
			}else if($id==1){
			//Industria
			echo "https://impulsa.carto.com/api/v2/viz/be6c84ca-dd0a-41d3-8303-1abf2ba92d56/viz.json";
			
			}else if($id==6){
			//Construcció
			echo "https://impulsa.carto.com/api/v2/viz/c78566e3-23c1-4572-95d7-e2d7798edc38/viz.json";
			
			}else if($id==7){
			//Serveis
			echo "https://impulsa.carto.com/api/v2/viz/e78fa3d1-579e-4931-9a86-174d0da89bd1/viz.json";
			
			}else if($id==2){
			//Industria Extractiva
			echo "https://impulsa.carto.com/api/v2/viz/2628e16e-ead0-44f4-8c27-67bfcf79a983/viz.json";
			
			}else if($id==3){
			//Industria manufacturera
			echo "https://impulsa.carto.com/api/v2/viz/661404c3-d4a9-434c-a978-30de0d6183ea/viz.json";
			
			}else if($id==4){
			//Suministro energetico
			echo "https://impulsa.carto.com/api/v2/viz/6a443a88-7098-4a9b-b1cd-59ccf2815b71/viz.json";
			
			}else if($id==5){
			//Suministro agua
			echo "https://impulsa.carto.com/api/v2/viz/cede8769-9389-48ba-be8c-c9fe8f55461f/viz.json";
			
			}else if($id==8){
			//Comercio y reparaciones
			echo "https://impulsa.carto.com/api/v2/viz/fe20e526-7b7a-4895-b4bf-f0d1dbc4724d/viz.json";
			
			}else if($id==9){
			//Transporte y almacenaje
			echo "https://impulsa.carto.com/api/v2/viz/e33e7500-eb26-4a20-a7c9-2e98603c0b3b/viz.json";
			
			}else if($id==10){
			//Hosteleria
			echo "https://impulsa.carto.com/api/v2/viz/45288d95-c29b-42b4-850d-fe83d4688da1/viz.json";
			
			}else if($id==11){
			//Informacion y comunicaciones
			echo "https://impulsa.carto.com/api/v2/viz/811b1790-719b-40d4-b391-746531b160ca/viz.json";
			
			}else if($id==12){
			//Act financieras
			echo "https://impulsa.carto.com/api/v2/viz/4a03eff3-2925-4a54-b63f-1933916259be/viz.json";
			
			}else if($id==13){
			//Act inmobiliarias
			echo "https://impulsa.carto.com/api/v2/viz/3a838ed0-d021-444d-9c6d-2088cd1c4ff4/viz.json";
			
			}else if($id==14){
			//Act profesionales
			echo "https://impulsa.carto.com/api/v2/viz/5db4ed9f-2b0a-417b-9815-621cc60662b7/viz.json";
			
			}else if($id==15){
			//Act administrativas
			echo "https://impulsa.carto.com/api/v2/viz/84aa65e4-8e7d-4e9a-80db-7e65a36e62e9/viz.json";
			
			}else if($id==16){
			//Adm publicas
			echo "https://impulsa.carto.com/api/v2/viz/7a3bb33d-18b4-4b53-a526-05ba1d0fe51e/viz.json";
			
			}else if($id==17){
			//Educacion
			echo "https://impulsa.carto.com/api/v2/viz/2c7b9fe8-662a-406e-9599-9a2c6f254251/viz.json";
			
			}else if($id==18){
			//Sanidad
			echo "https://impulsa.carto.com/api/v2/viz/cbc9c26d-1742-4e3d-bd58-884a386817bd/viz.json";
			
			}else if($id==19){
			//Act artisticas
			echo "https://impulsa.carto.com/api/v2/viz/445ef2b1-3c66-447f-81a6-88bc47b92b34/viz.json";
			
			}else if($id==20){
			//Otros servicios
			echo "https://impulsa.carto.com/api/v2/viz/9daf368b-d986-486c-a1d8-78758fc6c308/viz.json";
			
			}else if($id==21){
			//Hogares
			echo "https://impulsa.carto.com/api/v2/viz/df3740d6-ff0c-446e-91c4-9168231e93a6/viz.json";
			
			}else{
			//Agricultura
			echo "https://impulsa.carto.com/api/v2/viz/0db1e865-f6f1-4dd7-8a10-0842caebf560/viz.json";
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
						
							echo"$( \"#infoArxiu5\").html(\"<a class='enllas' href='illes_sectors_2024_ca.php?sector=".$array_id_sectors[$id]."' style='color:#fff'>Vols localitzar la presència d\'aquest sector per illes?</a>\");";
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