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
      window.location.href = "illes_sectors_2022_ca.php?sector="+value+"&illa=si";
   }
</script>
<script src="//libs.cartocdn.com/cartodb.js/v3/cartodb.js"></script>
    <script src="//code.jquery.com/jquery-2.1.1.min.js"></script>
    <script src="//cdn.datatables.net/1.10.1/js/jquery.dataTables.js"></script>
    <script src="//ajax.googleapis.com/ajax/libs/jqueryui/1.11.0/jquery-ui.min.js"></script>
<script type="text/javascript">
	$(document).ready(function(){ 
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
    <select id="enterprisebox" onChange="javascript:valueselect(this)" style="width:100%; font-family:'Raleway',Arial, Helvetica, sans-serif" >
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
		<table border="0">
        <tr><td style=" width:250px; padding-bottom:10px; padding-left:10px; padding-right:10px; border-bottom:1px solid #444"><div id="infoArxiu"></div></td><td id="infoArxiu2" style="width:100px; padding-bottom:10px; padding-left:10px; padding-right:10px; text-align:right; border-bottom:1px solid #444;">
        </td></tr>
        
        <tr><td style=" width:250px; padding:10px; border-bottom:1px solid #fff"><div id="infoArxiu3"></div></td><td id="infoArxiu4" style="width:100px; padding:10px; text-align:right; border-bottom:1px solid #fff">
        </td></tr>
        </table>
        
        
       
        </div>
        <div style="padding:10px; margin-top:20px; font-weight:bold;">Diferencials d'especialització per illes</div>
        <br>
        
        <!-- crea la taula i defineix els noms de les columnes. El mateix ordre que després, ull -->
        <div style="width:325px">
        
        
        <div id="container_3" style="min-width: 280px; height: 150px; max-width: 280px; width: 280px; margin: 0 auto; margin-bottom:10px"></div>
        <table id="geotaula3" cellspacing="0" cellpadding="0" border="0" style="border-bottom:0px; display:none">
            <thead>
                <tr style="display:none">
                	<th>Id</th>
                    <th>Pes</th>
                	<th>Ind esp</th>
                    <th>Territori</th>
                    <th>Índex</th>
              
             
                </tr>
            </thead>
            
        </table>
        
        </div>
      
         <div style="padding:10px; margin-top:20px; font-weight:bold;">Diferencials de contribució a l'agregat regional</div>
        <br>
        
        <!-- crea la taula i defineix els noms de les columnes. El mateix ordre que després, ull -->
        <div style="width:325px">
		<div id="container_5" style="min-width: 280px; height: 230px; max-width: 280px; width: 280px; margin: 0 auto;"></div>
        <table id="geotaula5" cellspacing="0" cellpadding="0" border="0" style="border-bottom:0px; display:none">
            <thead>
                <tr style="display:none">
                	<th>Id</th>
                    <th>Ind esp</th>
                    <th>Territori</th>
                    <th>Pes</th>
                    <th>Índex</th>
              
             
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
        </div>-->
        
        <?php if($array_id_sectors[$id] != 23 && $array_id_sectors[$id] != 25 && $array_id_sectors[$id] != 26){ 
		  /*echo '<div style="background:#ffa101; color:#fff; padding:10px; margin-bottom:10px">
					<div id="infoArxiu7"></div>
				</div>';*/
		
		 } ?>
</div>

    
    



    <script type="text/javascript">
	
	<?php
	
	$columna = "_" . $array_id_sectors[$id] . "_";
	
		echo '
	var query3 = "SELECT '.$columna.'ind_esp as ind_esp, '.$columna.'pes as pes, id,territorio, CONCAT(\'<span style=\"color:#ffa101\">\',case when '.$columna.'pes < 0.05 and '.$columna.'pes > 0 then \'<0,1\' else REPLACE(CAST(ROUND('.$columna.'pes::numeric,1) as VARCHAR(6)),\'.\',\',\') end,\'%\') AS peso_1, CONCAT(\'<span style=\"color:#444\">\',case when '.$columna.'pes < 0.05 and '.$columna.'pes > 0 then \'<0,1\' else REPLACE(CAST(ROUND('.$columna.'pes::numeric,1) as VARCHAR(6)),\'.\',\',\') end,\'%\') AS peso_2,CONCAT(\'<span style=\"color:#ffa101\">\',replace(cast('.$columna.'ind_esp AS char(5)),\'.\',\',\')) AS ind_esp_1,CONCAT(\'<span style=\"color:#444\">\',replace(cast(ROUND('.$columna.'ind_esp::numeric,3) AS char(5)),\'.\',\',\')) AS ind_esp_2, CONCAT(\'<span style=\"color:#ffa101\">\',territorio) as territorio_1 FROM i_especialitzacio_illes2022 WHERE '.$columna.'ind_esp >= ";
	
	var query5 = "SELECT '.$columna.'ind_esp as ind_esp, '.$columna.'pes as pes, id, CONCAT(\'<span style=\"color:#ffa101\">\',case when '.$columna.'pes < 0.05 and '.$columna.'pes > 0 then \'<0,1\' else REPLACE(CAST(ROUND('.$columna.'pes::numeric,1) as VARCHAR(6)),\'.\',\',\') end,\'%\') AS peso_1, CONCAT(\'<span style=\"color:#ffa101\">\',territorio) as territorio_1 FROM i_especialitzacio_illes2022";
	';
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
		
		
				
				oTable3 = $('#geotaula3')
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
					"aaSorting" : [ [ 1, "desc" ] ],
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
			
			
				echo '{"data": "id"},
					  {"data": "ind_esp"},
					  {"data": "territorio_1"},
					  {"data": "pes"},
					  {"data": "ind_esp_1"},';
			
			
			?>
				   
				
					],
				});
				
				
				
				oTable5 = $('#geotaula5')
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
					"aaSorting" : [ [ 2, "desc" ] ],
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
			
			
				echo '{"data": "id"},
					  {"data": "ind_esp"},
				      {"data": "territorio_1"},
					  {"data": "pes"},
					  {"data": "peso_1"},';
			
			
			?>
				   
				
					],
				});
				
				
       


        $( "#dialog" ).dialog({
            title: "",
            height: "auto",
            width: 360,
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
			
			echo "https://impulsa.carto.com/api/v2/viz/4fc24c28-6420-4f1a-8d8e-97beb404a0bf/viz.json";
			
			}else if($id==1){
			//Industria
			
			echo "https://impulsa.carto.com/api/v2/viz/9d8df17c-77eb-4a8f-aea5-6758a8f1f76c/viz.json";
			
			}else if($id==6){
			//Construcció
			
			echo "https://impulsa.carto.com/api/v2/viz/469c0620-694d-4100-87ba-8cff6733d243/viz.json";
			
			}else if($id==7){
			//Serveis
			
			echo "https://impulsa.carto.com/api/v2/viz/cf55e3f2-7281-41cf-a66a-0f7f79f38b51/viz.json";
			
			}else if($id==2){
			//Industria Extractiva
			
			echo "https://impulsa.carto.com/api/v2/viz/7d928395-4e49-4cec-a2e7-ec80dab98e7b/viz.json";
			
			}else if($id==3){
			//Industria manufacturera
			
			echo "https://impulsa.carto.com/api/v2/viz/a55d8f26-03bf-4f27-ad2d-da0189b6b520/viz.json";
			
			}else if($id==4){
			//Suministro energetico
			
			echo "https://impulsa.carto.com/api/v2/viz/64b5e886-e3e0-4447-b647-052833d94d3b/viz.json";
			
			}else if($id==5){
			//Suministro agua
		
			echo "https://impulsa.carto.com/api/v2/viz/6565f2bf-f1f1-4bf3-bc87-5c2c9373fbcc/viz.json";
			
			}else if($id==8){
			//Comercio y reparaciones
	
			echo "https://impulsa.carto.com/api/v2/viz/b2c26d5c-f474-47a8-94c2-76719bf00edc/viz.json";
			
			}else if($id==9){
			//Transporte y almacenaje
		
			echo "https://impulsa.carto.com/api/v2/viz/7eac0005-e074-4a30-9632-2395f31ab895/viz.json";
			
			}else if($id==10){
			//Hosteleria
	
			echo "https://impulsa.carto.com/api/v2/viz/cdcae639-6abb-40c5-8b4e-64ca1d92220a/viz.json";
			
			}else if($id==11){
			//Informacion y comunicaciones
	
			echo "https://impulsa.carto.com/api/v2/viz/b5504839-07c3-46f4-8688-af70bc5989d6/viz.json";
			
			}else if($id==12){
			//Act financieras
		
			echo "https://impulsa.carto.com/api/v2/viz/06011e26-0dde-437f-9e3a-06d1f6887451/viz.json";
			
			}else if($id==13){
			//Act inmobiliarias
		
			echo "https://impulsa.carto.com/api/v2/viz/d1d4dfff-3b6e-46d3-8112-2d2931cca110/viz.json";
			
			}else if($id==14){
			//Act profesionales
			
			echo "https://impulsa.carto.com/api/v2/viz/b3893a43-3fc8-4c94-a544-77c31af45637/viz.json";
			
			}else if($id==15){
			//Act administrativas
			
			echo "https://impulsa.carto.com/api/v2/viz/0a645745-fa25-4581-a34d-df7a8b8f0931/viz.json";
			
			}else if($id==16){
			//Adm publicas
	
			echo "https://impulsa.carto.com/api/v2/viz/16934aeb-805a-4432-a070-875e6861190c/viz.json";
			
			}else if($id==17){
			//Educacion
			echo "https://impulsa.carto.com/api/v2/viz/77cbcc2a-63e7-49a0-ae03-7cf5be02726e/viz.json";
			
			}else if($id==18){
			//Sanidad
			echo "https://impulsa.carto.com/api/v2/viz/fb9402b0-5ad2-4faf-8899-296c85f9b454/viz.json";
			
			}else if($id==19){
			//Act artisticas
		
			echo "https://impulsa.carto.com/api/v2/viz/492a54ad-c8f2-4859-b933-961c2e9185dd/viz.json";
			
			}else if($id==20){
			//Otros servicios
		
			echo "https://impulsa.carto.com/api/v2/viz/5244eaff-71a1-44bd-9547-1c20dd1a5943/viz.json";
			
			}else if($id==21){
			//Hogares
		
			echo "https://impulsa.carto.com/api/v2/viz/46c042e1-fb2a-4c3f-8681-1a14a737de9a/viz.json";
			
			}else{
			//Agricultura
		
			echo "https://impulsa.carto.com/api/v2/viz/4fc24c28-6420-4f1a-8d8e-97beb404a0bf/viz.json";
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
		

			layers[1].on('featureClick', function(e, pos, latlng, data5, layerNumber){
                //oculta ambdues taules
                $( \"#geotaula5_wrapper\" ).hide();

               
                    //mostra la taula que correspon
                    $( \"#geotaula5_wrapper\" ).show();";
					
					
						echo "var qclick5 = query5 +\"\";";
					
					echo "
                    sql5.execute(qclick5)
                    .done(function(data5) {
                        $( \"#dialog\" ).dialog(\"open\");

                        //console.log(data5.rows);

                        /* afegfeix les dades de l'arxiu al capdamunt de la taula sota el títol del modal de la taula */
						
                        var arxiu5 = data5.rows[0];
						

                        oTable5.fnClearTable();
                        oTable5.fnAddData(data5.rows);

                      

                    })
                    .error(function(errors) {
                                // errors contains a list of errors
                                console.log(\"errors:\" + errors);
                            });               

            });
           
		   
		   
		   layers[1].on('featureClick', function(e, pos, latlng, data3, layerNumber){
                //oculta ambdues taules
                $( \"#geotaula3_wrapper\" ).hide();

               
                    //mostra la taula que correspon
                    $( \"#geotaula3_wrapper\" ).show();";
					
					
						echo "var qclick3 = query3 + data3.".$columna."ind_esp+\" ORDER BY ".$columna."ind_esp ASC LIMIT 4\";";
					
					
                    echo "sql3.execute(qclick3)
                    .done(function(data3) {
                        $( \"#dialog\" ).dialog(\"open\");
						

                        //console.log(data3.rows);

                        /* afegfeix les dades de l'arxiu al capdamunt de la taula sota el títol del modal de la taula */
                        var arxiu3 = data3.rows[0];
						
						
						$( \"#infoArxiu\").html(\"<td style='color:#ffa101'>&Iacute;ndex d'especialitzaci&oacute;</td>\");
						$( \"#infoArxiu2\").html(arxiu3.ind_esp_2);";
						
						
							echo "$( \"#infoArxiu3\").html(\"<td style='color:#ffa101'>% VAB </td>\");
							$( \"#infoArxiu4\").html(arxiu3.peso_2);";
						
						
						
							echo"$( \"#infoArxiu5\").html(\"<a class='enllas' href='sectors_balears_2022_ca.php?sector=".$array_id_sectors[$id]."' style='color:#fff'>Vols aprofundir en l'especialitzaci&oacute; productiva de \"+arxiu3.territorio+\"?</a>\");";
						
						/*echo "$( \"#infoArxiu7\").html(\"<a class='enllas' href='//www.impulsabalears.org/index.php/ca/recursos/i-eines/i-especialitzaci%C3%B3/mapes-interregionals?sector=".$array_id_sectors[$id]."' target='_parent' style='color:#fff'>Vols situar a l'entramat regional europeu el grau d'especialitzaci&oacute; de les Balears en aquest sector?</a>\");
						";*/
						

                       /*echo " oTable3.fnClearTable();
                        	  oTable3.fnAddData(data3.rows);";*/
						
						
							echo "$( \"#dialog\" ).dialog( \"option\", \"title\", arxiu3.territorio+\" - ".$array_nom_sectors[$id]."\" );";
						
						
					   
			
			
						
						echo "
							//Valores del índice de especializacion
 							var valor_1_3=$('#geotaula5 tr:nth-child(1) td:nth-child(3)').text();
							var valor_1_2=$('#geotaula5 tr:nth-child(1) td:nth-child(2)').text();
							var valor_1_2_float=parseFloat(valor_1_2);
							var valor_2_3=$('#geotaula5 tr:nth-child(2) td:nth-child(3)').text();
							var valor_2_2=$('#geotaula5 tr:nth-child(2) td:nth-child(2)').text();
							var valor_2_2_float=parseFloat(valor_2_2);
							var valor_3_3=$('#geotaula5 tr:nth-child(3) td:nth-child(3)').text();
							var valor_3_2=$('#geotaula5 tr:nth-child(3) td:nth-child(2)').text();
							var valor_3_2_float=parseFloat(valor_3_2);
							var valor_4_3=$('#geotaula5 tr:nth-child(4) td:nth-child(3)').text();
							var valor_4_2=$('#geotaula5 tr:nth-child(4) td:nth-child(2)').text();
							var valor_4_2_float=parseFloat(valor_4_2);
							
							var valor_1_3_illa=$('#geotaula5 tr:nth-child(1) td:nth-child(3)').text();
							var valor_1_4=$('#geotaula5 tr:nth-child(1) td:nth-child(4)').text();
							var valor_1_4_float=parseFloat(valor_1_4);
							var valor_2_3_illa=$('#geotaula5 tr:nth-child(2) td:nth-child(3)').text();
							var valor_2_4=$('#geotaula5 tr:nth-child(2) td:nth-child(4)').text();
							var valor_2_4_float=parseFloat(valor_2_4);
							var valor_3_3_illa=$('#geotaula5 tr:nth-child(3) td:nth-child(3)').text();
							var valor_3_4=$('#geotaula5 tr:nth-child(3) td:nth-child(4)').text();
							var valor_3_4_float=parseFloat(valor_3_4);
							var valor_4_3_illa=$('#geotaula5 tr:nth-child(4) td:nth-child(3)').text();
							var valor_4_4=$('#geotaula5 tr:nth-child(4) td:nth-child(4)').text();
							var valor_4_4_float=parseFloat(valor_4_4);
							var id_clic=arxiu3.id;
							//alert(id_clic);
							var color;
							var mallorca;
							var menorca;
							var eivissa;
							var formentera;
							var color_1 = ['#ffffff','#ffa101','#ffffff','#ffffff'];
							var color_2 = ['#ffa101','#ffffff','#ffffff','#ffffff'];
							var color_3 = ['#ffffff','#ffffff','#ffffff','#ffa101'];
							var color_4 = ['#ffffff','#ffffff','#ffa101','#ffffff'];
							var color_pie1 = '#ffffff';
							var color_pie2 = '#ffffff';
							var color_pie3 = '#ffffff';
							var color_pie4 = '#ffffff';
								if(id_clic==69){
									color=color_1;
									mallorca=false;
									menorca=true;
									eivissa=false;
									formentera=false;
									color_pie1= '#ffa101';
								}else if(id_clic==68){
									color=color_2;
									mallorca=true;
									menorca=false;
									eivissa=false;
									formentera=false;
									color_pie2= '#ffa101';
								}else if(id_clic==71){
									color=color_3;
									mallorca=false;
									menorca=false;
									eivissa=false;
									color_pie3= '#ffa101';
									formentera=true;
								}else{
									color=color_4;
									mallorca=false;
									menorca=false;
									eivissa=true;
									formentera=false;
									color_pie4= '#ffa101';
								}

							";
						
						echo "$(function () {
							Highcharts.setOptions({
									lang: {
										decimalPoint: ','
								}
							});
    $('#container_3').highcharts({
        chart: {
            type: 'column'
			
        },
        title: {
            text: '',
			style: {
                    fontSize: '13px',
					color:'#444'
                }
        },
        subtitle: {
            <!--text: 'Font: <a href=\"http://impulsabalears.org\">Impulsa</a>'-->
        },
        xAxis: {
			
            type: 'category',
            labels: {
				enabled: true,
                rotation: -90,
                style: {
                    fontSize: '1px',
					color:'#ffffff',
					marginBottom:20
                }
            },
			categories: ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14', '15']
        },
        yAxis: {
            min: 0,
            title: {
                text: ''
            }
        },
        legend: {
            enabled: false
        },
		";
		
		
			echo "
					colors: color,
				  ";
		
		
		
        echo "tooltip: {
            pointFormat: '<b>{point.y:,.3f}</b>'
        },
		
		plotOptions: {  
                      column: {
                          animation:false,  
						  shadow:false,
						  borderWidth:1,
                          borderColor: '#ffa101', 
						  dashStyle: 'dash'
                      },
					  series: {
                		  colorByPoint: true
            		  }
                  },
				  
        series: [{
            name: '',
            data: [
                
				[valor_2_3, valor_2_2_float],
				[valor_1_3, valor_1_2_float],
				[valor_4_3, valor_4_2_float],
				[valor_3_3, valor_3_2_float]
               
              
            ],
			
			
            dataLabels: {
                enabled: false,
                rotation: -90,
                color: '#FFFFFF',
                align: 'right',
                format: '{point.y:.1f}', // one decimal
                y: 10, // 10 pixels down from the top
                style: {
                    fontSize: '13px'
                }
            }
        }]
    });
});
   

/////////////////////////////

";

 echo "$('#container_5').highcharts({
            chart: {
                plotBackgroundColor: null,
                plotBorderWidth: null,
                plotShadow: false
            },
            title: {";
			
			
				echo "text: '',
					style: {
						fontSize: '13px',
						color:'#444'
                }";
			
			
			echo "
            },
            tooltip: {
                pointFormat: '<b>{point.y:,.1f}%</b>'
            },
            plotOptions: {
                pie: {
                    allowPointSelect: true,
					borderColor: \"#ffdea1\",
					borderWidth:1,
                    cursor: 'default',
                    dataLabels: {
                        enabled: false
                    },
                    showInLegend: false
                }
            },
            series: [{
                type: 'pie',
                name: ' ',
                data: [";
				
					
					echo "{
                        name: valor_1_3,
                        y: valor_1_4_float,
                       sliced: menorca,
						color: color_pie1,
						dataLabels: {
                        enabled: false
                    },
                        selected: true
                    },
					{
                        name: valor_2_3,
						 sliced: mallorca,
                        y: valor_2_4_float,
						color: color_pie2
						},
					{
                        name: valor_3_3,
						 sliced: formentera,
                        y: valor_3_4_float,
						color: color_pie3
						},
					{
                        name: valor_4_3,
						 sliced: eivissa,
                        y: valor_4_4_float,
						color: color_pie4
						}
						
						";
				
				echo "
                    
                    
					
					
                    
                ],
				colors: ['#FFA101', '#FFC664', '#CCCCCC', '#666666',]
            }]
        });


";


						
					    echo "
					
                    })
                    .error(function(errors) {
                                // errors contains a list of errors
                                console.log(\"errors:\" + errors);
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
    
		<!--<div style="position:absolute; left:0px; top:0px; z-index:100">
			<ul id="gn-menu" class="gn-menu-main">
				<li class="gn-trigger">
					<a class="gn-icon gn-icon-menu"><span>Menu</span></a>
					<nav class="gn-menu-wrapper">
						<div class="gn-scroller">
							<ul class="gn-menu">
                            
								<li style="border-top:1px solid #c6d0da;"><a href="#guayana5" class="gn-icon gn-icon-earth">Ceuta</a></li>
                                <li><a href="#guayana" class="gn-icon gn-icon-earth">Guayana</a></li>
                                <li><a href="#guayana4" class="gn-icon gn-icon-earth">Islas Canarias</a></li>
								<li><a href="#guayana2" class="gn-icon gn-icon-earth">Martinica y Guadalupe</a></li>
                                <li><a href="#guayana6" class="gn-icon gn-icon-earth">Melilla</a></li>
                                <li><a href="#guayana8" class="gn-icon gn-icon-earth">Regi&oacute;n Aut&oacute;noma de las Azores</a></li>
                                <li><a href="#guayana7" class="gn-icon gn-icon-earth">Regi&oacute;n Aut&oacute;noma de Madeira</a></li>
                                <li><a href="#guayana3" class="gn-icon gn-icon-earth">Reuni&oacute;n</a></li>
										
									
							</ul>
						</div>
					</nav>
				</li>
				
				<li><a class="codrops-icon codrops-icon-prev" href="//tympanus.net/Development/HeaderEffects/"><span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></a></li>
				
			</ul>
			 
		</div>-->
        
		<script src="js/classie.js"></script>
		<script src="js/gnmenu.js"></script>
		<script type="text/javascript">
		
		
	
			new gnMenu( document.getElementById( 'gn-menu' ) );
			
			
		</script>
        <script src="//www.impulsabalears.org/infografies/js/highcharts.js"></script>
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
</div></div><div class="cartodb-legend wrapper" style="display: block;"><div class="cartodb-legend choropleth">	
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