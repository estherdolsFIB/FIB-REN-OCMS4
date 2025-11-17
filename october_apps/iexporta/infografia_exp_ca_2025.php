<!DOCTYPE html>
<?php

require_once('../../config_impulsa/config_recursos.php');

function eliminar_accents($string) { 
	return str_replace( array('á','à','é','è','í','ï','ó','ò','ú','ü'), array('a','a','e','e','i','i','o','o','u','u'), $string); 
}

function cambiar_accents($string) { 
	return str_replace( array('&aacute;','&eacute;','&iacute;','&oacute;','&uacute;','&agrave;','&egrave;','&igrave;','&ograve;','&ugrave;','&iuml;','&uuml;','&Aacute;','&Eacute;','&Iacute;','&Oacute;','&Uacute;','&Aacute;','&Egrave;','&Igrave;','&Ograve;','&Ugrave;','&Iuml;','&Uuml;','&Ccedil;','&ccedil;','&Ntilde;','&ntilde;','&middot;'), array('á','é','í','ó','ú','à','è','ì','ò','ù','ï','ü','Á','É','Í','Ó','Ú','À','È','Ì','Ò','Ù','Ï','Ü','Ç','ç','Ñ','ñ','·'), $string); 
}

$any;
if(empty($_GET['any'])){
	$any='2024';
}else{
	$any=$_GET['any'];
}

if(!isset($_GET["detall"])){
	$detall=1;

}else{
	$detall = $_GET["detall"];
}

$seleccio = $mysqli->query("SELECT * FROM taula_productes1_ca ORDER BY Id_cat");



$array_cat = array();

while($row_cat = mysqli_fetch_assoc($seleccio)){
  $array_cat[] = $row_cat;
  
}

/*if($any=='2013') $seleccio2 = $mysqli->query("SELECT * FROM taula_productes2 ORDER BY Id_cat");
elseif ($any=='2015') $seleccio2 = $mysqli->query("SELECT * FROM taula_productes2_es_2015_def ORDER BY Id_cat");
else $seleccio2 = $mysqli->query("SELECT * FROM taula_productes2_es_".$any." ORDER BY Id_cat");


$array_prod = array();

while($row_prod = mysqli_fetch_assoc($seleccio2)){
  $array_prod[] = $row_prod;
  
}*/

//print_r($array_prod);
?>

	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
		<title>Mapa conceptual exportaciones</title>
        <script type="text/javascript">
function valueselect(sel) {
      var value = sel.options[sel.selectedIndex].value;
      window.location.href = "infografia_exp_ca_2025.php?detall="+value+"&any=<?php echo $any;?>";
   }
</script>

		<script src="//ajax.googleapis.com/ajax/libs/jquery/2.1.4/jquery.min.js"></script>
    <script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
		<style type="text/css">
${demo.css}

body{
font-family: Inter,Arial,sans-serif;
}

#container {
	width:100%;
	height:600px;
	min-width: 300px;
	max-width: 100%;
	margin: 0 auto;
}

tspan {
  text-shadow: none;
  font-family: Inter,Arial,sans-serif;
  font-size:14px;
  text-align:center;
}

.selector {
	position:absolute;
	right:10px; 
	float:right; 
	margin-top:0px; 
	border:1px solid #999;
	border-radius:10px; 
	margin-right:10px; 
	width:310px; 
	top:0px;
	height:auto;
	z-index:1000;
	padding-bottom:2px;
}

.selector_any {
	position:absolute;
	right:340px; 
	float:right; 
	margin-top:0px; 
	border:1px solid #999; 
	border-radius:10px;
	margin-right:10px; 
	width:280px; 
	top:0px;
	height:30px;
	z-index:1000;
	padding:10px;
	padding-bottom:4px;
}

a {
	color:#fff;
	text-decoration:none;
}

a:hover {
	text-decoration:underline;
}

/*.highcharts-tooltip span {
    width:400px;
	white-space: normal !important;
}*/

.info { 
	
	padding: 10px;font-size: 14px;
	font-weight: normal;
	font-family: Inter,Arial,sans-serif;
	font-style: normal;
	text-decoration: inherit;
	line-height: 1.6em;
	visibility:hidden;  
	position: absolute; 
	background-color:#fff; 
	z-index:999;
	width:800px;
	
	

}

.info:after, .arrow_box:before {
	top: 100%;
	left: 50%;
	border: solid transparent;
	content: " ";
	height: 0;
	width: 0;
	position: absolute;
	pointer-events: none;
}

.info:after {
	border-color: rgba(255, 255, 255, 0);
	border-top-color: #ffffff;
	border-width: 15px;
	margin-left: -15px;
}
.info:before {
	border-color: rgba(204, 204, 204, 0);
	border-top-color: #cccccc;
	border-width: 18px;
	margin-left: -18px;
}

.modalDialog {
    position: fixed;
    font-family: Inter,Arial,sans-serif;
    top: 58px;
    right: 0;
    bottom: 0;
    left: 0;
	height:540px;
    background: rgba(255, 255, 255, 0.8);
    z-index: 99999;
    opacity:0;
    -webkit-transition: opacity 400ms ease-in;
    -moz-transition: opacity 400ms ease-in;
    transition: opacity 400ms ease-in;
    pointer-events: none;
	font-size: 14px;
}
.modalDialog:target {
    opacity:1;
    pointer-events: auto;
}
.modalDialog > div {
    width: 400px;
    position: relative;
    margin: 10% auto;
    padding: 5px 20px 13px 20px;
    border-radius: 0px;
    background: #fff;
    background: -moz-linear-gradient(#fff, #fff);
    background: -webkit-linear-gradient(#fff, #fff);
    background: -o-linear-gradient(#fff, #fff);
}
.close {
    background: #fff;
    color: #444;
    line-height: 25px;
    position: absolute;
    right: -12px;
    text-align: center;
    top: -10px;
    width: 24px;
    text-decoration: none;
    font-weight: bold;
    -webkit-border-radius: 12px;
    -moz-border-radius: 12px;
    border-radius: 12px;
	font-size:12px;
   
}
.close:hover {
    background: #ffa101;
	text-decoration:none;
}
			
.highcharts-tooltip span {
    width:300px!important;
    overflow:hidden;
    white-space:normal !important;
}
			

			

/***ESTILS SELECTOR D'ANYS ***/

input[type=range] {
  width: 100%;
  margin: 3.3px 0;
  background-color: transparent;
  -webkit-appearance: none;
}
input[type=range]:focus {
  outline: none;
}
input[type=range]::-webkit-slider-runnable-track {
  background: #ccc;
  border: 0.2px solid #ccc;
  border-radius: 25px;
  width: 100%;
  height: 8.4px;
  cursor: pointer;
}
input[type=range]::-webkit-slider-thumb {
  margin-top: -3.5px;
  width: 16px;
  height: 15px;
  background: #ffa101;
  border: 1px solid #ffa101;
  border-radius: 25px;
  cursor: pointer;
  -webkit-appearance: none;
}
input[type=range]:focus::-webkit-slider-runnable-track {
  background: #ff750f;
}
input[type=range]::-moz-range-track {
  background: #ccc;
  border: 0.2px solid #ccc;
  border-radius: 25px;
  width: 100%;
  height: 8.4px;
  cursor: pointer;
}
input[type=range]::-moz-range-thumb {
  width: 16px;
  height: 15px;
  background: #ffa101;
  border: 1px solid #ffa101;
  border-radius: 25px;
  cursor: pointer;
}
input[type=range]::-ms-track {
  background: transparent;
  border-color: transparent;
  border-width: 3.3px 0;
  color: transparent;
  width: 100%;
  height: 8.4px;
  cursor: pointer;
}
input[type=range]::-ms-fill-lower {
  background: #f06600;
  border: 0.2px solid #ccc;
  border-radius: 2.6px;
}
input[type=range]::-ms-fill-upper {
  background: #ccc;
  border: 0.2px solid #ccc;
  border-radius: 2.6px;
}
input[type=range]::-ms-thumb {
  width: 16px;
  height: 15px;
  background: #ffa101;
  border: 1px solid #ffa101;
  border-radius: 25px;
  cursor: pointer;
  margin-top: 0px;
  /*Needed to keep the Edge thumb centred*/
}
input[type=range]:focus::-ms-fill-lower {
  background: #ccc;
}
input[type=range]:focus::-ms-fill-upper {
  background: #ccc;
}

table{
	border-spacing:0px;
}
/*TODO: Use one of the selectors from https://stackoverflow.com/a/20541859/7077589 and figure out
how to remove the virtical space around the range input in IE*/
@supports (-ms-ime-align:auto) {
  /* Pre-Chromium Edge only styles, selector taken from hhttps://stackoverflow.com/a/32202953/7077589 */
  input[type=range] {
    margin: 0;
    /*Edge starts the margin from the thumb, not the track as other browsers do*/
  }
}
			
			
/*** FI ESTILS SELECTOR D'ANYS ***/
		</style>
        	<link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" />
		<script type="text/javascript">
		
		function numberWithCommas(x) {
    		return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
		}
		
	$(function () {
	

	<?php
	
		echo 'var data = {';
		$total_cat=count($array_cat);
		for ($i=0;$i<$total_cat;$i++){
			$array_productes = array();
			unset($array_productes);
			$array_productes = array();

			if($any == '2013') $query_productes = $mysqli->query("SELECT * FROM taula_productes2_ca WHERE Id_cat=".($i+1)." ORDER BY Id_prod");
			elseif($any == '2015' || $any == '2017' || $any == '2018' || $any == '2019' || $any == '2020' || $any == '2021'|| $any == '2022' || $any == '2023') $query_productes = $mysqli->query("SELECT * FROM taula_productes2_ca_".$any."_def WHERE Id_cat = ".($i+1)." ORDER BY Id_prod");
			else $query_productes = $mysqli->query("SELECT * FROM taula_productes2_ca_".$any." WHERE Id_cat=".($i+1)." ORDER BY Id_prod");
			
			while($row_productes = mysqli_fetch_assoc($query_productes)){
			  $array_productes[] = $row_productes;

			}
 
			echo '"'.cambiar_accents($array_cat[$i]['Nom_cat']).'": {';	
				for($b=0;$b<count($array_productes);$b++){
					if($b<(count($array_productes)-1)){
						echo '"'.cambiar_accents($array_productes[$b]['Nom_prod']).'": {
							"Valor": "'.str_replace(',','.',$array_productes[$b]['Valor_prod']).'"
						},';
					}else{
						echo '"'.cambiar_accents($array_productes[$b]['Nom_prod']).'": {
							"Valor": "'.str_replace(',','.',$array_productes[$b]['Valor_prod']).'"
						}';
					}
				}
			if($i<$total_cat-1) echo '},'; 
			else echo '}';
		}
	echo '};';
	
	
		/*echo 'var data = {';
		
		for ($i=0;$i<count($array_cat);$i++){
			
			if($i<(count($array_cat)-1)){
			
			echo '"'.cambiar_accents($array_cat[$i]['Nom_cat']).'<br>'.$array_cat[$i]['_cat_total'].'": {';
			
			
				$array_productes = array();
				
				
				
					unset($array_productes);
					$array_productes = array();
					$query_productes = $mysqli->query("SELECT * FROM taula_productes2 WHERE Id_cat=".($i+1)." ORDER BY Id_prod");
					
					
					while($row_productes = mysqli_fetch_assoc($query_productes)){
					  $array_productes[] = $row_productes;
					  
					}
					
					for($b=0;$b<count($array_productes);$b++){
						
						if($b<(count($array_productes)-1)){
							echo '"'.cambiar_accents($array_productes[$b]['Nom_prod']).'": {
								"Valor": "'.(int)str_replace('.','',str_replace(',',',',$array_productes[$b]['Valor_prod'])).'"
							},';
						}else{
							echo '"'.cambiar_accents($array_productes[$b]['Nom_prod']).'": {
								"Valor": "'.(int)str_replace('.','',str_replace(',',',',$array_productes[$b]['Valor_prod'])).'"
							}';
						}
						
					}	
			
			echo '},';
			}else{
			
			echo '"'.cambiar_accents($array_cat[$i]['Nom_cat']).'<br>'.$array_cat[$i]['_cat_total'].'": {';
			
			
			for($b=0;$b<count($array_productes);$b++){
						
						if($b<(count($array_productes)-1)){
							echo '"'.cambiar_accents($array_productes[$b]['Nom_prod']).'": {
								"Valor": "'.(int)str_replace('.','',str_replace(',',',',$array_productes[$b]['Valor_prod'])).'"
							},';
						}else{
							echo '"'.cambiar_accents($array_productes[$b]['Nom_prod']).'": {
								"Valor": "'.(int)str_replace('.','',str_replace(',',',',$array_productes[$b]['Valor_prod'])).'"
							}';
						}
						
					}
			
			echo '}';
			
			}
		}
		
	echo '};';*/
	?>
	var clic;
	var llegenda;
	var total;
	var punts;
	var valor_pare = <?php if($any=='2013'){ echo '605106.361';}else if($any=='2014'){echo '698643.414';}else if($any=='2015'){echo '918091.990';}else if($any=='2016'){ echo '952953.284';}else if($any=='2017'){ echo '1612950.925';}else if ($any=='2018'){echo '1591712.030';}else if ($any=='2019'){echo '1597202.984';}else if ($any=='2020'){echo '1433795.255';}else if ($any=='2021'){echo '1747759.068';}else if ($any=='2022'){echo '2230634.855';}else if ($any=='2023'){echo '2269772.649';}else if ($any=='2024'){echo '2518516.139';} ?>;
	var categories = new Array();
	var categories_nom = new Array();
	var detall=<?php echo $detall; ?>;
	var points = [],
		region_p,
		region_val,
		region_i,
		country_p,
		country_i,
		cause_p,
		cause_i,
		cause_name = [];
	cause_name['Valor'] = '';
	cause_name['Noncommunicable diseases'] = 'Non-communicable diseases';
	cause_name['Injuries'] = 'Injuries';
	region_i = 0;
	colors_finals=['#ff5200','#ff8a45','#e66000','#eb6300','#d45500','#ffa61a','#ffa101','#f2c279','#222222','#ff690a','#e37b00','#cccccc','#666666','#444444','#ffcf66','#fc7c00','#ffba3d','#a63a00','#ff8500','#ffd6a1'];
	for (var region in data) {
		region_val = 0;
		
		region_p = {
			id: "id_" + region_i,
			name: region,
			color: colors_finals[region_i]
			
		};
		
		
		
	
		country_i = 0;
		for (var country in data[region]) {
			country_p = {
				id: region_p.id + "_" + country_i,
				name: country,
				parent: region_p.id
			};
			points.push(country_p);
			cause_i = 0;
			
			for (var cause in data[region][country]) {
				cause_p = {
					id: country_p.id + "_" + cause_i,
					name: country_p.name,
					parent: country_p.id,
					//value: Math.round(+data[region][country][cause])
					value: +data[region][country][cause]
				};
				region_val += cause_p.value;
				categories_nom[country_p.id]=points[country_p.id];
				points.push(cause_p);
				cause_i++;
			}
			country_i++;
		}
		//region_p.value = Math.round(region_val / country_i);
		categories[region_i]=region_val;
		//console.log(parseFloat(region_val));
		//region_p.value = Math.round(region_val);
		region_p.value = parseFloat(region_val);
		//console.log(region_p);
		points.push(region_p);
		region_i++;
	}
		
		
	var chart = new Highcharts.Chart({
		chart: {
			renderTo: 'container',
			marginTop: 50,
			events: {
				
                redraw: function () {

                    var rootNode = this.series[0].rootNode;
					
                    if (rootNode === '') {
                        llegenda='si';
						clic=1;
						
                    } else {
                        if (rootNode.split('_').length == 2) {
                           	//alert(categories[0]);
							llegenda='ok';
							//alert(llegenda);
							clic=0;
                        } else if (rootNode.split('_').length >= 2) {
                            // alert(rootNode);
							llegenda='no';
							clic=0;
                        }
                    }

                }
            },
			
			style: {
            	fontFamily: 'Inter,Arial,sans-serif;'
				
        	}
		},
		series: [{
			type: "treemap",
			borderWidth: <?php if($detall==1){echo 0;}else{echo 2;};?>,
			layoutAlgorithm: 'squarified',
			allowDrillToNode: true,
			dataLabels: {
				enabled: false
			},
			levelIsConstant: false,
			levels: [{
				level: <?php echo $detall; ?>,
				dataLabels: {
					enabled: true
				},
				borderWidth: 2,
				borderColor: "#ffffff"
			}],
			
			data: points
		}],
		tooltip: {
			shared: true,
            useHTML: true,
            backgroundColor: '#ffffff',
			positioner: function (labelWidth, labelHeight, point) {
				var tooltipX, tooltipY;
				if (point.plotX + labelWidth > chart.plotWidth) {
					tooltipX = point.plotX + chart.plotLeft - labelWidth - 20;
				} else {
					tooltipX = point.plotX + chart.plotLeft + 20;
				}
				if (point.plotY + labelHeight > chart.plotHeight) {
					tooltipY = point.plotY + chart.plotTop - labelHeight;
				}else{
					tooltipY = point.plotY + chart.plotTop+20;
				}
				return {
					x: tooltipX,
					y: tooltipY
				};
			},
            formatter: function () {
			
				var text_tooltip;
				var cat_id_t = this.point.id;
				var id_cat_t = this.point.id.replace("id_","");
				var id_cat_2_t =id_cat_t.substr(0, 2).replace("_", "");
				var subtotal_t = parseInt(categories[id_cat_t]);
				var subtotal_2_t = parseInt(categories[id_cat_2_t]);
				
				if(llegenda=='no'){
						text_tooltip = '<table style="font-size:14px;"><tr><td><center><img src=\'icones/'+id_cat_2_t+'.png\' style=\'width:30px; padding-right:8px\'></center></td><td style="color:#444; font-weight:bold; padding:5px; width:270px !important;"><center>Total exportacions producte</center></td></tr> <tr><td colspan="2" style=" padding:5px; border-bottom:1px solid #444"><div style="color:#ffa101;float:left;">Valor</div> <div style=" float:right;">' +numberWithCommas(Math.round(this.point.value)).replace(',','.') + ' milers d\'€' + '</div></td></tr><tr><td colspan="2" style=" padding:5px; border-bottom:1px solid #444"><div style="color:#ffa101; font-weight:bold;">% Total categoria </div> <div style=" float:right">' + (((this.point.value/categories[id_cat_2_t])*100).toFixed(2) == 0.00 ? "<0,01" : ((this.point.value/categories[id_cat_2_t])*100).toFixed(2).replace('.',',')) + '%</div></td></tr><tr><td colspan="2" style=" padding:5px;"><div style="color:#ffa101; font-weight:bold; float:left;">% Total exportacions </div> <div style=" float:right;">' + (((this.point.value/valor_pare)*100).toFixed(2)==0.00 ? "<0,01" : ((this.point.value/valor_pare)*100).toFixed(2).replace('.',',')) + '%</div></td></tr></table>';
						
				}else if(llegenda=='ok'){
					var text = '';		
					valor_pare = <?php if($any=='2013'){ echo '605106.361';}else if($any=='2014'){echo '698643.414';}else if($any=='2015'){echo '918091.990';}else if($any=='2016'){ echo '952953.284';}else if($any=='2017'){ echo '1612950.925';}else if ($any=='2018'){echo '1591712.030';}else if ($any=='2019'){echo '1597202.984';}else if ($any=='2020'){echo '1433795.255';}else if ($any=='2021'){echo '1747759.068';}else if ($any=='2022'){echo '2230634.855';}else if ($any=='2023'){echo '2269772.649';}else if ($any=='2024'){echo '2518516.139';} ?>;
					text_tooltip = '<table style="font-size:14px;"><tr><td><center><img src=\'icones/'+id_cat_2_t+'.png\' style=\'width:30px; padding-right:8px\'></center></td><td style=" color:#444; font-weight:bold; padding:5px; width:270px !important; text-align:left;">'+this.point.name + '</td></tr> <tr><td colspan="2" style=" padding:5px; border-bottom:1px solid #444"><div style="color:#ffa101; font-weight:bold; float:left;">Valor</div> <div style=" float:right;">' + numberWithCommas(Math.round(this.point.value)).replace(',','.') + ' milers d\'€' + '</div></td></tr><tr><td colspan="2" style=" padding:5px; border-bottom:1px solid #444"><div style="color:#ffa101; font-weight:bold; float:left;">% Total categoria </div> <div style=" float:right; ">' + (((this.point.value/categories[id_cat_2_t])*100).toFixed(2)==0.00 ? "<0,01" : ((this.point.value/categories[id_cat_2_t])*100).toFixed(2).replace('.',',')) + '%</div></td></tr><tr><td colspan="2" style=" padding:5px;"><div style="color:#ffa101; font-weight:bold; float:left;">% Total exportacions </div> <div style=" float:right; ">' + (((this.point.value/valor_pare)*100).toFixed(2)==0.00 ? "<0,01" : ((this.point.value/valor_pare)*100).toFixed(2).replace('.',',')) + '%</div></td></tr></table>';
					
				}else{
					text_tooltip = '<table style="font-size:14px;"><tr><td><center><img src=\'icones/'+id_cat_2_t+'.png\' style=\'width:30px; padding-right:8px\'></center></td><td style=" color:#444; font-weight:bold; padding:5px; width:270px !important; text-align:left;">'+this.point.name + '</td></tr> <tr><td colspan="2" style=" padding:5px; border-bottom:1px solid #444"><div style="color:#ffa101; font-weight:bold; float:left;">Valor</div> <div style=" float:right;">' + numberWithCommas(Math.round(this.point.value)).replace(',','.') + ' milers d\'€' + '</div></td></tr><tr><td colspan="2" style=" padding:5px;"><div style="color:#ffa101; font-weight:bold; float:left;">% Total exportacions </div> <div style=" float:right;">' + (((this.point.value/valor_pare)*100).toFixed(2)==0.00 ? "<0,01" : ((this.point.value/valor_pare)*100).toFixed(2).replace('.',',')) + '%</div></td></tr></table>';
					
				}
                return text_tooltip;
				
            }
        },
		plotOptions: {
                                treemap: {
                                    //  area: { cropThreshold: 500 },
                                    dataLabels: {
                                        // overflow: 'right',
                                        //  crop: true,
                                        formatter: function () {
											var text = '';
											var cat_id = this.point.id;
											var id_cat = this.point.id.replace("id_","");
											var id_cat_2 =id_cat.substr(0, 2).replace("_", "");
											var subtotal = parseFloat(categories[id_cat]);
											var subtotal_2 = parseFloat(categories[id_cat_2]);
											console.log (id_cat + ' , ' + subtotal_2);
											
											if (id_cat.split('_').length >= 2 ) {
												valor_pare=subtotal_2;
												
											}else{
												valor_pare = <?php if($any=='2013'){ echo '605106.361';}else if($any==2014){echo '698643.414';}else if($any==2015){echo '918091.99';}else if($any=='2016'){ echo '952953.284';}else if($any=='2017'){ echo '1612950.925';}else if ($any=='2018'){echo '1591712.030';}else if ($any=='2019'){echo '1597202.984';}else if ($any=='2020'){echo '1433795.255';}else if ($any=='2021'){echo '1747759.068';}else if ($any=='2022'){echo '2230634.855';}else if ($any=='2023'){echo '2269772.649';}else if ($any=='2024'){echo '2518516.139';} ?>;
											}
											if(id_cat.split('_').length >= 3 ){
												
												total='<span style="font-size:30px;"></span> ';
												punts='';
												
												
											}else{
												total='';
												punts='...';
											}
											
											//var div = document.getElementById('info_'+id_cat+'');
											//div.innerHTML = div.innerHTML + this.point.name;
											
											if(detall==1){
												
                                            text = '<b>' + total + this.point.name.substring(0, 15) + punts + '</b> ' +
                                                '<br/>' +
                                                
                                                '<b><span style="font-size:15px;">' + ((this.point.value/valor_pare)*100).toFixed(2).replace('.',',') + '%</span></b> ' +
                                                '<br/>';
												
											}else if(detall==2){
												if(this.series[0]==null){
													valor_pare = <?php if($any=='2013'){ echo '605106.361';}else if($any==2014){echo '698643.414';}else if($any==2015){echo '918091.99';}else if($any=='2016'){ echo '952953.284';}else if($any=='2017'){ echo '1612950.925';}else if ($any=='2018'){echo '1591712.030';}else if ($any=='2019'){echo '1597202.984';}else if ($any=='2020'){echo '1433795.255';}else if ($any=='2021'){echo '1747759.068';}else if ($any=='2022'){echo '2230634.855';}else if ($any=='2023'){echo '2269772.649';}else if ($any=='2024'){echo '2518516.139';} ?>;
												}
												if(this.point.name==''){
													valor_pare = subtotal_2;
													
												}
												
                                            text = '<b>' + total + this.point.name.substring(0,15) + '...' + '</b> ' +
                                                '<br/>' +
                                                
                                                '<b><span style="font-size:15px;">' + (((this.point.value/valor_pare)*100).toFixed(2)<=0.01 ? "<0,01" : ((this.point.value/valor_pare)*100).toFixed(2).replace('.',',')) + '%</span></b> ' +
                                                '<br/>';
												
												
											}else{
												text = '<b>' + total + this.point.name.substring(0,15) + '...' + '</b> ' +
                                                '<br/>' +
                                                
                                                '<b><span style="font-size:15px;">' + (((this.point.value/valor_pare)*100).toFixed(2)<=0.01 ? "<0,01" : ((this.point.value/valor_pare)*100).toFixed(2).replace('.',',')) + '%</span></b> ' +
                                                '<br/>';
												
											}
											return text;
                                            //  return '$' + this.point.name
                                        },
                                        color: 'white'
                                    }
                                }
                            },
		title: {
			text: ' '
		}
	});
});

			function show(id) {
				document.getElementById(id).style.visibility = "visible";
			  }
			function hide(id) {
				document.getElementById(id).style.visibility = "hidden";
			  }
			  
			$(document).ready(function(){
			  $(document).mousemove(function(e){
					var y = e.pageY;
					var x = e.pageX-100;
					$('.info').css('top', y).css('left', x);



			  });
			});
		</script>
        
        
	</head>
	<body>
<div style=" height::50px; background-color:#fff; float:right; right:0px; position:absolute; top:0px; z-index:20; width:20px">&nbsp;</div>
<script src="../js/highcharts.js"></script>
<script src="../js/modules/heatmap.js"></script>
<script src="../js/modules/treemap_ca.js"></script>

<div id="container"></div>
<center><table style="width:70%; margin-left:10px">
<tr>
<?php

//echo '<tr><td style=" padding:5px; background-color:#ffa101"><span style="color:#ffffff">¿Deseas saber quiénes son los principales mercados <br>de destino de este tipo de bienes? </span><br><a href="#" style=" float:right">Ver infografía</a></td></tr><tr><td style=" padding:5px; background-color:#ffffff; height:0px"></td></tr><tr><td style=" padding:5px; background-color:#ffa101"><span style="color:#ffffff">¿Deseas conocer qué productos de esta categoría revelan <br>la existencia de una ventaja competitiva <br>a favor de las islas? </span><br><a href="#" style=" float:right">Ver infografía</a></td></tr></table>';
$x=-1;
for($i=0;$i<count($array_cat);$i++){
	echo '<div id="openModal'.$i.'" class="modalDialog">
		<div style="width:400px">
			<a href="#close" title="Close" class="close">X</a>
			<div style="display:inline; height:100%; vertical-align:middle;">
				<div style="float:left; vertical-align:middle;"><img src="icones/'.$i.'.png"  style=" width:30px; vertical-align:middle; padding-top:17px;  "></div>
				<p style="color:#ffffff; background:#ffa101; padding:10px; margin-bottom:5px; width:340px; float:right; text-align:left; ">'.$array_cat[$i]['Nom_cat'].'</p>
			</div>
			<p style="color:#ffffff; background:#444; padding:10px; text-align:left; margin-bottom:2px; clear:both; margin-top:-3px;">
				<a href=//impulsabalears.org/index.php/ca/recursos/i-eines/i-exporta-2022/mercats?sector='.($i+1).'&any='.$any.'" target="_parent">Vols con&egrave;ixer els principals mercats de destinaci&oacute; d\'aquesta categoria de b&eacute;ns?</a>
			</p>
			<p style="color:#ffffff; background:#444; padding:10px; margin-top:0px; text-align:left">
				<a href="//impulsabalears.org/index.php/ca/recursos/i-eines/i-exporta-2022/avantatges-comparatius-revelats?sector='.$i.'&any='.$any.'" target="_parent">Vols con&egrave;ixer els productes d\'aquesta categoria que revelen l\'exit&egrave;ncia d\'un avantatge comparatiu a favor de les illes?</a>
			</p></div></div><a href="#close" title="Close" class="close">X</a>';
	/*echo '
	<div id="openModal'.$i.'" class="modalDialog">
		<div style="width:400px">
			<a href="#close" title="Close" class="close">X</a>
			<div class="modal-body">
				<table style="font-size:14px;">
					<tbdoy><tr>
						<td>
							<img src="http:icones/'.$i.'.png" style="width:30px; padding-right:8px"/>
						</td>
						<td style=" background-color:#ffa101; color:#fff; padding:10px;width:270px !important; text-align:left;">'+$array_cat[$i]['Nom_cat'] + '</td>
					</tr> 
					<tr>
						<td colspan="2" style=" padding:5px; border-bottom:1px dashed #ffa101">
							<p style="color:#ffffff; background:#444; padding:10px; text-align:left; margin-bottom:5px;">
								<a href="http://impulsabalears.org/index.php/recursos/i-herramientas/i-exporta-2018/mercados?sector='.($i+1).'&any='.$any.'" target="_parent">¿Deseas conocer los principales mercados de destino de esta categoría de bienes?</a>
							</p>
						</td>
					</tr>
					<tr>
						<td colspan="2" style=" padding:5px;">	
							<p style="color:#ffffff; background:#444; padding:10px; margin-top:0px; text-align:left">
								<a href="http://impulsabalears.org/index.php/recursos/i-herramientas/i-exporta-2018/ventajas-comparativas-reveladas?sector='.$i.'&any='.$any.'" target="_parent">¿Deseas conocer los productos de esta categoría que revelan la existencia de una ventaja comparativa a favor de las islas?</a>
							</p>
						</td>
					</tr></tbody>
				</table>
			</div>
		</div>
	</div>';*/
	echo '<td style="width:5%"><center><!--<a href="#openModal'.$i.'">--><img src="icones/'.$i.'.png"  style=" width:30px" onMouseOver="javascript:show(\'info_cat_'.$i.'\');" onMouseOut="javascript:hide(\'info_cat_'.$i.'\');"></center></td>';
	echo '<div id="info" class="info" style="max-width:250px;"><div id="info_cat_'.$i.'" style="visibility:hidden; position:absolute; background-color:#fff; border:1px solid #ccc; z-index:999; padding:10px;">'.$array_cat[($i)]['Nom_cat'].'</div></div>';
	
	$x++;
}
?>
</tr>

</table> </center>
<div class="selector_any"> 
<span style="position:relative; top:4px; font-size: 14px;">Any:</span>
<span style="position:relative; float:right; top:4px; padding-right:20px"><center><input type=range min=2013 max=2024 value=<?php echo $any; ?> id=fader step=1 oninput="outputUpdate(value)" style="width: 180px; margin-right: 10px;">
<div style="margin-bottom:15px; float:right; font-size:14px;"><output for=fader id=volume><?php echo $any; ?></output></div></center></span>
<script>
function outputUpdate(vol) {
document.querySelector('#volume').value = vol;
window.location.href = "infografia_exp_ca_2025.php?detall=<?php echo $detall; ?>&any="+vol;;
}
</script>
</div>
<div class="selector">  
    <form id="form1" name="form1" style="margin:10px;font-size: 14px;">Nivell de detall:&nbsp;&nbsp;&nbsp;&nbsp; 
        <select id="enterprisebox" onChange="javascript:valueselect(this)" style="font-family: 'Raleway', Arial, Helvetica, sans-serif; font-size: 14px;"  >
            <option id="0" disabled>Seleccioni el nivell </option>
            <option value='1' <?php if($detall==1 || empty($detall)){echo 'selected';} ?>>M&iacute;nim</option>
            <option value='2' <?php if($detall==2){echo 'selected';} ?>>M&agrave;xim</option>		
        </select>
	</form>
</div>


	</body>
</html>
