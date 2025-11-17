<?php

header('Content-Type: text/html; charset=UTF-8');


if(!isset($_GET["sector"])){
			$sector=1;
			
		}else{
			$sector = $_GET["sector"];
		}
		
if(!isset($_GET["criteri"])){
			$criteri=0;
			
		}else{
			$criteri = $_GET["criteri"];
		}
		

		
function contiene($haystack, $needle){
		$pos = strpos($haystack, $needle);
		if($pos === false) {
			return false;
		}else{
			return true;
		}
	}
	
	

//$atribut=$_GET["atribut"];

require_once('../../config_impulsa/config_recursos.php');
/*$conexion = mysql_connect(DB_HOST, DB_USER, DB_PASSWORD);
mysql_select_db(DB_DATABASE);*/

function eliminar_accents($string) { 
	return str_replace( array('á','à','é','è','í','ï','ó','ò','ú','ü'), array('a','a','e','e','i','i','o','o','u','u'), $string); 
}

function cambiar_accents($string) { 
	return str_replace( array('&aacute;','&eacute;','&iacute;','&oacute;','&uacute;','&agrave;','&egrave;','&igrave;','&ograve;','&ugrave;','&iuml;','&uuml;','&Aacute;','&Eacute;','&Iacute;','&Oacute;','&Uacute;','&Aacute;','&Egrave;','&Igrave;','&Ograve;','&Ugrave;','&Iuml;','&Uuml;','&Ccedil;','&ccedil;','&Ntilde;','&ntilde;'), array('á','é','í','ó','ú','à','è','ì','ò','ù','ï','ü','Á','É','Í','Ó','Ú','À','È','Ì','Ò','Ù','Ï','Ü','Ç','ç','Ñ','ñ'), $string); 
}

if($sector==1){
	$seleccio = $mysqli->query("SELECT * FROM taula_gestio_2023 WHERE ID < 6 ORDER BY ID");
}elseif ($sector==2){
	$seleccio = $mysqli->query("SELECT * FROM taula_gestio_2023 WHERE (ID = 1 OR ID between 6 and 22) ORDER BY ID");
}else{
	$seleccio = $mysqli->query("SELECT * FROM taula_gestio_2023 WHERE (ID = 1 OR ID >22) ORDER BY ID");
}


$array_cat = array();

while($row_cat = mysqli_fetch_assoc($seleccio)){
  $array_cat[] = $row_cat;
  
}
//print_r($array_cat);
if($sector==1){
$columnes=80; //16 ratis per 5 files
}else{
$columnes=288; //16 ratis per 18 files
}



?>
<!DOCTYPE html>
<head>
<title>Gesti&oacute;n</title>
<link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" />
<meta http-equiv="content-type" content="text/html" charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php
if(empty($_GET['sector'])){
	$sector = 1;
}else{
	$sector = $_GET['sector'];
}
?>
<script type="text/javascript" src="js/common.js"></script>
<script type="text/javascript" src="js/DropDown.js"></script>
<script type="text/javascript" src="js/fileit.js"></script>
<script type="text/javascript" src="js/tooltip.js"></script>
<script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>
<script type="text/javascript">

	function autoClick(){
		document.getElementById('vista_tram').click();
	}
	function valueselect(sel) {
		  var value = sel.options[sel.selectedIndex].value;
		  window.location.href = "dinamica.php?sector="+value;
	}
	
	function addCommas(n){
			var rx=  /(\d+)(\d{3})/;
			return String(n).replace(/^\d+/, function(w){
				while(rx.test(w)){
					w= w.replace(rx, '$1,$2');
				}
				return w;
			});
		}
		
	
	function ReplaceContentInContainer(id,content) {
		var container = document.getElementById(id);
		container.innerHTML = content;
	}
	

	//Descomentar per poder moure les bolles
	
	/*var click=false; // flag to indicate when shape has been clicked
    var clickX, clickY; // stores cursor location upon first click
    var moveX=0, moveY=0; // keeps track of overall transformation
    var lastMoveX=0, lastMoveY=0; // stores previous transformation (move)

    function mouseDown(evt){
	evt.preventDefault(); // Needed for Firefox to allow dragging correctly
	click=true;
	clickX = evt.clientX; 
	clickY = evt.clientY;
	//evt.target.setAttribute("fill","green");
    }

    function move(evt){
	evt.preventDefault();
	if(click){
	    moveX = lastMoveX + ( evt.clientX - clickX );
	    moveY = lastMoveY + ( evt.clientY - clickY );

	    evt.target.setAttribute("transform", "translate(" + moveX + "," + moveY + ")");
		//evt.target.setAttribute("cy",moveY);
		//evt.target.setAttribute("cx",moveX);
	}
    }

    function endMove(evt){
	click=false;
	lastMoveX = 0;
	lastMoveY = 0;
	//evt.target.setAttribute("fill","gray");
    }*/
	      
	<?php 
if($sector==1){
	$cont=0;
	for($i=0;$i<$columnes;$i++){	  
				
	echo "$(function () {
		$('#container_".$i."').highcharts({
		   credits: {
				enabled: false
			  },
			title: {
				text: ' '
			},
			
			legend: {
				itemStyle: {
					fontWeight: 'lighter'
				}
			},

			xAxis: {
				type: 'category',
				dateTimeLabelFormats: { // don't display the dummy year
					
					year: '%b'
				},
				title: {
					text: ' '
				}
			},
			yAxis: {
				labels: {
					formatter: function () {";
					if($i<15 || ($i>49 && $i<55) || ($i>64 && $i<70)){
						echo "    return Highcharts.numberFormat(this.value,1, ',', '.')+ '%';";
					}else if($i>54 && $i<60){
						echo "    return addCommas(this.value).replace(',','.');";
					}else{
						echo "    return Highcharts.numberFormat(this.value,2, ',', '.');";
					}
					
					
					echo "}
				},
				title:{
					text:false
				}
			},
			tooltip: {
				headerFormat: '<b>{series.name}</b><br>',
				formatter: function() {";
					if($i<15 || ($i>49 && $i<55) || ($i>64 && $i<70)){
						echo "return Highcharts.numberFormat(this.y, 1, ',', '.') + '%';";
					}else if($i>54 && $i<60){
						echo "return Highcharts.numberFormat(this.y, 0, ',', '.') + ' euros';";
					}else{
						if(($i>44 && $i<50)){
							echo "return Highcharts.numberFormat(this.y, 2, ',', '.') + ' euros';";
						}else{
							echo "return Highcharts.numberFormat(this.y, 2, ',', '.') + '';";
						}
					}
					
					echo "}
			},
	
			plotOptions: {
				spline: {
					marker: {
						enabled: true
					},
					states: {
						hover: {
							lineWidth: 3
						}
					},
				}
			},
			
	
			series: [{
				\"data\": [";
						if($i<5){
						echo "[\"2016\",".$array_cat[$cont]['ROE_2016']."],
						[\"2017\",".$array_cat[$cont]['ROE_2017']."],
						[\"2018\",".$array_cat[$cont]['ROE_2018']."],
						[\"2019\",".$array_cat[$cont]['ROE_2019']."],
						[\"2020\",".$array_cat[$cont]['ROE_2020']."],
						[\"2021\",".$array_cat[$cont]['ROE_2021']."]";
						}else if ($i>4 && $i<10){
						echo "[\"2016\",".$array_cat[$cont]['ROA_2016']."],
						[\"2017\",".$array_cat[$cont]['ROA_2017']."],
						[\"2018\",".$array_cat[$cont]['ROA_2018']."],
						[\"2019\",".$array_cat[$cont]['ROA_2019']."],
						[\"2020\",".$array_cat[$cont]['ROA_2020']."],
						[\"2021\",".$array_cat[$cont]['ROA_2021']."]";
						}else if ($i>9 && $i<15){
						echo "[\"2016\",".$array_cat[$cont]['MARGE_2016']."],
						[\"2017\",".$array_cat[$cont]['MARGE_2017']."],
						[\"2018\",".$array_cat[$cont]['MARGE_2018']."],
						[\"2019\",".$array_cat[$cont]['MARGE_2019']."],
						[\"2020\",".$array_cat[$cont]['MARGE_2020']."],
						[\"2021\",".$array_cat[$cont]['MARGE_2021']."]";
						}else if ($i>14 && $i<20){
						echo "[\"2016\",".$array_cat[$cont]['ROTACIO_2016']."],
						[\"2017\",".$array_cat[$cont]['ROTACIO_2017']."],
						[\"2018\",".$array_cat[$cont]['ROTACIO_2018']."],
						[\"2019\",".$array_cat[$cont]['ROTACIO_2019']."],
						[\"2020\",".$array_cat[$cont]['ROTACIO_2020']."],
						[\"2021\",".$array_cat[$cont]['ROTACIO_2021']."]";
						}else if ($i>19 && $i<25){
						echo "[\"2016\",".$array_cat[$cont]['ENDEUTAMENT_2016']."],
						[\"2017\",".$array_cat[$cont]['ENDEUTAMENT_2017']."],
						[\"2018\",".$array_cat[$cont]['ENDEUTAMENT_2018']."],
						[\"2019\",".$array_cat[$cont]['ENDEUTAMENT_2019']."],
						[\"2020\",".$array_cat[$cont]['ENDEUTAMENT_2020']."],
						[\"2021\",".$array_cat[$cont]['ENDEUTAMENT_2021']."]";
						}else if ($i>24 && $i<30){
						echo "[\"2016\",".$array_cat[$cont]['LIQUIDITAT_2016']."],
						[\"2017\",".$array_cat[$cont]['LIQUIDITAT_2017']."],
						[\"2018\",".$array_cat[$cont]['LIQUIDITAT_2018']."],
						[\"2019\",".$array_cat[$cont]['LIQUIDITAT_2019']."],
						[\"2020\",".$array_cat[$cont]['LIQUIDITAT_2020']."],
						[\"2021\",".$array_cat[$cont]['LIQUIDITAT_2021']."]";
						}else if ($i>29 && $i<35){
						echo "[\"2016\",".$array_cat[$cont]['SOLVENCIA_2016']."],
						[\"2017\",".$array_cat[$cont]['SOLVENCIA_2017']."],
						[\"2018\",".$array_cat[$cont]['SOLVENCIA_2018']."],
						[\"2019\",".$array_cat[$cont]['SOLVENCIA_2019']."],
						[\"2020\",".$array_cat[$cont]['SOLVENCIA_2020']."],
						[\"2021\",".$array_cat[$cont]['SOLVENCIA_2021']."]";
						}else if ($i>34 && $i<40){
						echo "[\"2016\",".$array_cat[$cont]['MANIOBRA_2016']."],
						[\"2017\",".$array_cat[$cont]['MANIOBRA_2017']."],
						[\"2018\",".$array_cat[$cont]['MANIOBRA_2018']."],
						[\"2019\",".$array_cat[$cont]['MANIOBRA_2019']."],
						[\"2020\",".$array_cat[$cont]['MANIOBRA_2020']."],
						[\"2021\",".$array_cat[$cont]['MANIOBRA_2021']."]";
						}else if ($i>39 && $i<45){
						echo "[\"2016\",".$array_cat[$cont]['APALANCAMIENTO_2016']."],
						[\"2017\",".$array_cat[$cont]['APALANCAMIENTO_2017']."],
						[\"2018\",".$array_cat[$cont]['APALANCAMIENTO_2018']."],
						[\"2019\",".$array_cat[$cont]['APALANCAMIENTO_2019']."],
						[\"2020\",".$array_cat[$cont]['APALANCAMIENTO_2020']."],
						[\"2021\",".$array_cat[$cont]['APALANCAMIENTO_2021']."]";
						}else if ($i>44 && $i<50){
						echo "[\"2016\",".$array_cat[$cont]['PROD_CAP_2016']."],
						[\"2017\",".$array_cat[$cont]['PROD_CAP_2017']."],
						[\"2018\",".$array_cat[$cont]['PROD_CAP_2018']."],
						[\"2019\",".$array_cat[$cont]['PROD_CAP_2019']."],
						[\"2020\",".$array_cat[$cont]['PROD_CAP_2020']."],
						[\"2021\",".$array_cat[$cont]['PROD_CAP_2021']."]";
						}else if ($i>49 && $i<55){
						echo "[\"2016\",".$array_cat[$cont]['COST_2016']."],
						[\"2017\",".$array_cat[$cont]['COST_2017']."],
						[\"2018\",".$array_cat[$cont]['COST_2018']."],
						[\"2019\",".$array_cat[$cont]['COST_2019']."],
						[\"2020\",".$array_cat[$cont]['COST_2020']."],
						[\"2021\",".$array_cat[$cont]['COST_2021']."]";
						}else if ($i>54 && $i<60){
						echo "[\"2016\",".$array_cat[$cont]['PROD_TRAB_2016']."],
						[\"2017\",".$array_cat[$cont]['PROD_TRAB_2017']."],
						[\"2018\",".$array_cat[$cont]['PROD_TRAB_2018']."],
						[\"2019\",".$array_cat[$cont]['PROD_TRAB_2019']."],
						[\"2020\",".$array_cat[$cont]['PROD_TRAB_2020']."],
						[\"2021\",".$array_cat[$cont]['PROD_TRAB_2021']."]";
						}else if ($i>59 && $i<65){
						echo "[\"2016\",".$array_cat[$cont]['CLU_2016']."],
						[\"2017\",".$array_cat[$cont]['CLU_2017']."],
						[\"2018\",".$array_cat[$cont]['CLU_2018']."],
						[\"2019\",".$array_cat[$cont]['CLU_2019']."],
						[\"2020\",".$array_cat[$cont]['CLU_2020']."],
						[\"2021\",".$array_cat[$cont]['CLU_2021']."]";
						}else if ($i>64 && $i<70){
						echo "
						[\"2017\",".$array_cat[$cont]['INVERSIO_2017']."],
						[\"2018\",".$array_cat[$cont]['INVERSIO_2018']."],
						[\"2019\",".$array_cat[$cont]['INVERSIO_2019']."],
						[\"2020\",".$array_cat[$cont]['INVERSIO_2020']."],
						[\"2021\",".$array_cat[$cont]['INVERSIO_2021']."]";
						}else if ($i>69 && $i<75){
						echo "
						[\"2016\",".$array_cat[$cont]['CAIXA_2016']."],
						[\"2017\",".$array_cat[$cont]['CAIXA_2017']."],
						[\"2018\",".$array_cat[$cont]['CAIXA_2018']."],
						[\"2019\",".$array_cat[$cont]['CAIXA_2019']."],
						[\"2020\",".$array_cat[$cont]['CAIXA_2020']."],
						[\"2021\",".$array_cat[$cont]['CAIXA_2021']."]";
						}else if ($i>74 && $i<80){
						echo "
						[\"2016\",".$array_cat[$cont]['COB_INTER_2016']."],
						[\"2017\",".$array_cat[$cont]['COB_INTER_2017']."],
						[\"2018\",".$array_cat[$cont]['COB_INTER_2018']."],
						[\"2019\",".$array_cat[$cont]['COB_INTER_2019']."],
						[\"2020\",".$array_cat[$cont]['COB_INTER_2020']."],
						[\"2021\",".$array_cat[$cont]['COB_INTER_2021']."]";
						}
					
				echo "   ],";
				
					if(($i%5)==0){
						echo "color: '#000000',";
					}else if(($i%5)==1){
						echo "color: '#ffa101',";
					}else if(($i%5)==2){
						echo "color: '#ff690a',";
					}else if(($i%5)==3){
						echo "color: '#cccccc',";
					}else if(($i%5)==4){
						echo "color: '#444444',";
					}
			
				
				
				echo "dashStyle: 'dash',
				marker: {";
					if(($i%5)==0){
						echo "symbol: 'url(../../images/bolla_totes.png)',";
					}else if(($i%5)==1){
						echo "symbol: 'url(../../images/bolla_sobreq.png)',";
					}else if(($i%5)==2){
						echo "symbol: 'url(../../images/bolla_petita.png)',";
					}else if(($i%5)==3){
						echo "symbol: 'url(../../images/bolla_total.png)',";
					}else if(($i%5)==4){
						echo "symbol: 'url(../../images/bolla_infraq.png)',";
					}
				
				
				echo"    width: 16,
					height: 16
				},";
				if($i<5){
					echo "\"name\": \"Rendibilitat financera\"";
				}else if ($i>4 && $i<10){
					echo "\"name\": \"Rendibilitat econòmica\"";
				}else if ($i>9 && $i<15){
					echo "\"name\": \"Marge\"";
				}else if ($i>14 && $i<20){
					echo "\"name\": \"Rotació\"";
				}else if ($i>19 && $i<25){
					echo "\"name\": \"Endeutament\"";
				}else if ($i>24 && $i<30){
					echo "\"name\": \"Liquiditat\"";
				}else if ($i>29 && $i<35){
					echo "\"name\": \"Solvència\"";
				}else if ($i>34 && $i<40){
					echo "\"name\": \"Fons de maniobra\"";
				}else if ($i>39 && $i<45){
					echo "\"name\": \"Palanquejament financer\"";
				}else if ($i>44 && $i<50){
					echo "\"name\": \"Productivitat del capital\"";
				}else if ($i>49 && $i<55){
					echo "\"name\": \"Cost financer\"";
				}else if ($i>54 && $i<60){
					echo "\"name\": \"Productivitat del treball\"";
				}else if ($i>59 && $i<65){
					echo "\"name\": \"Costs laborals unitaris\"";
				}else if ($i>64 && $i<70){
					echo "\"name\": \"Taxa de renovació de l'immobilitzat\"";
				}else if ($i>69 && $i<75){
					echo "\"name\": \"Ràtio de caixa\"";
				}else if ($i>74 && $i<80){
					echo "\"name\": \"Cobertura d'interessos\"";
				}
				echo "
			}]
		});
	});";
		
		
		$cont++;
		
		if(($cont%5)==0){
			$cont = 0;
			
		}
	}

}elseif ($sector==2){

 $cont=0;
	for($i=0;$i<$columnes;$i++){	  
				
	echo "$(function () {
		$('#container_".$i."').highcharts({
			credits: {
				enabled: false
			  },
		   
			title: {
				text: ' '
			},
		  
			legend: {
				itemStyle: {
					fontWeight: 'lighter'
				}
			},
			xAxis: {
				type: 'category',
				dateTimeLabelFormats: { // don't display the dummy year
					
					year: '%b'
				},
				title: {
					text: ' '
				}
			},
			yAxis: {
				labels: {
					formatter: function () {";
					if($i<54 || ($i>179 && $i<198) || ($i>233 && $i<252)){
						echo "    return Highcharts.numberFormat(this.value,1, ',', '.')+ '%';";
					}else if($i>197 && $i<216){
						echo "    return addCommas(this.value).replace(',','.');";
					}else{
						echo "    return Highcharts.numberFormat(this.value,2, ',', '.');";
					}
					
					
					echo "}
				},
				title:{
					text:false
				}
			},
			tooltip: {
				headerFormat: '<b>{series.name}</b><br>',
				formatter: function() {";
					if($i<54 || ($i>179 && $i<198) || ($i>233 && $i<252)){
						echo "return Highcharts.numberFormat(this.y, 1, ',', '.') + '%';";
					}else if($i>197 && $i<216){
						echo "return Highcharts.numberFormat(this.y, 0, ',', '.') + ' euros';";
					}else{
						if ($i>161 && $i<180){
							echo "return Highcharts.numberFormat(this.y, 2, ',', '.') + ' euros';";
						}else{
							echo "return Highcharts.numberFormat(this.y, 2, ',', '.') + '';";
						}
					}
					
					echo "}
			},
	
			plotOptions: {
				spline: {
					marker: {
						enabled: true
					},
					states: {
						hover: {
							lineWidth: 3
						}
					},
				}
			},
			
	
			series: [{
				\"data\": [";
						if($i<18){
						echo "[\"2016\",".$array_cat[$cont]['ROE_2016']."],
						[\"2017\",".$array_cat[$cont]['ROE_2017']."],
						[\"2018\",".$array_cat[$cont]['ROE_2018']."],
						[\"2019\",".$array_cat[$cont]['ROE_2019']."],
						[\"2020\",".$array_cat[$cont]['ROE_2020']."],
						[\"2021\",".$array_cat[$cont]['ROE_2021']."]";
						}else if ($i>17 && $i<36){
						echo "[\"2016\",".$array_cat[$cont]['ROA_2016']."],
						[\"2017\",".$array_cat[$cont]['ROA_2017']."],
						[\"2018\",".$array_cat[$cont]['ROA_2018']."],
						[\"2019\",".$array_cat[$cont]['ROA_2019']."],
						[\"2020\",".$array_cat[$cont]['ROA_2020']."],
						[\"2021\",".$array_cat[$cont]['ROA_2021']."]";
						}else if ($i>35 && $i<54){
						echo "[\"2016\",".$array_cat[$cont]['MARGE_2016']."],
						[\"2017\",".$array_cat[$cont]['MARGE_2017']."],
						[\"2018\",".$array_cat[$cont]['MARGE_2018']."],
						[\"2019\",".$array_cat[$cont]['MARGE_2019']."],
						[\"2020\",".$array_cat[$cont]['MARGE_2020']."],
						[\"2021\",".$array_cat[$cont]['MARGE_2021']."]";
						}else if ($i>53 && $i<72){
						echo "[\"2016\",".$array_cat[$cont]['ROTACIO_2016']."],
						[\"2017\",".$array_cat[$cont]['ROTACIO_2017']."],
						[\"2018\",".$array_cat[$cont]['ROTACIO_2018']."],
						[\"2019\",".$array_cat[$cont]['ROTACIO_2019']."],
						[\"2020\",".$array_cat[$cont]['ROTACIO_2020']."],
						[\"2021\",".$array_cat[$cont]['ROTACIO_2021']."]";
						}else if ($i>71 && $i<90){
						echo "[\"2016\",".$array_cat[$cont]['ENDEUTAMENT_2016']."],
						[\"2017\",".$array_cat[$cont]['ENDEUTAMENT_2017']."],
						[\"2018\",".$array_cat[$cont]['ENDEUTAMENT_2018']."],
						[\"2019\",".$array_cat[$cont]['ENDEUTAMENT_2019']."],
						[\"2020\",".$array_cat[$cont]['ENDEUTAMENT_2020']."],
						[\"2021\",".$array_cat[$cont]['ENDEUTAMENT_2021']."]";
						}else if ($i>89 && $i<108){
						echo "[\"2016\",".$array_cat[$cont]['LIQUIDITAT_2016']."],
						[\"2017\",".$array_cat[$cont]['LIQUIDITAT_2017']."],
						[\"2018\",".$array_cat[$cont]['LIQUIDITAT_2018']."],
						[\"2019\",".$array_cat[$cont]['LIQUIDITAT_2019']."],
						[\"2020\",".$array_cat[$cont]['LIQUIDITAT_2020']."],
						[\"2021\",".$array_cat[$cont]['LIQUIDITAT_2021']."]";
						}else if ($i>107 && $i<126){
						echo "[\"2016\",".$array_cat[$cont]['SOLVENCIA_2016']."],
						[\"2017\",".$array_cat[$cont]['SOLVENCIA_2017']."],
						[\"2018\",".$array_cat[$cont]['SOLVENCIA_2018']."],
						[\"2019\",".$array_cat[$cont]['SOLVENCIA_2019']."],
						[\"2020\",".$array_cat[$cont]['SOLVENCIA_2020']."],
						[\"2021\",".$array_cat[$cont]['SOLVENCIA_2021']."]";
						}else if ($i>125 && $i<144){
						echo "[\"2016\",".$array_cat[$cont]['MANIOBRA_2016']."],
						[\"2017\",".$array_cat[$cont]['MANIOBRA_2017']."],
						[\"2018\",".$array_cat[$cont]['MANIOBRA_2018']."],
						[\"2019\",".$array_cat[$cont]['MANIOBRA_2019']."],
						[\"2020\",".$array_cat[$cont]['MANIOBRA_2020']."],
						[\"2021\",".$array_cat[$cont]['MANIOBRA_2021']."]";
						}else if ($i>143 && $i<162){
						echo "[\"2016\",".$array_cat[$cont]['APALANCAMIENTO_2016']."],
						[\"2017\",".$array_cat[$cont]['APALANCAMIENTO_2017']."],
						[\"2018\",".$array_cat[$cont]['APALANCAMIENTO_2018']."],
						[\"2019\",".$array_cat[$cont]['APALANCAMIENTO_2019']."],
						[\"2020\",".$array_cat[$cont]['APALANCAMIENTO_2020']."],
						[\"2021\",".$array_cat[$cont]['APALANCAMIENTO_2021']."]";
						}else if ($i>161 && $i<180){
						echo "[\"2016\",".$array_cat[$cont]['PROD_CAP_2016']."],
						[\"2017\",".$array_cat[$cont]['PROD_CAP_2017']."],
						[\"2018\",".$array_cat[$cont]['PROD_CAP_2018']."],
						[\"2019\",".$array_cat[$cont]['PROD_CAP_2019']."],
						[\"2020\",".$array_cat[$cont]['PROD_CAP_2020']."],
						[\"2021\",".$array_cat[$cont]['PROD_CAP_2021']."]";
						}else if ($i>179 && $i<198){
						echo "[\"2016\",".$array_cat[$cont]['COST_2016']."],
						[\"2017\",".$array_cat[$cont]['COST_2017']."],
						[\"2018\",".$array_cat[$cont]['COST_2018']."],
						[\"2019\",".$array_cat[$cont]['COST_2019']."],
						[\"2020\",".$array_cat[$cont]['COST_2020']."],
						[\"2021\",".$array_cat[$cont]['COST_2021']."]";
						}else if ($i>197 && $i<216){
						echo "[\"2016\",".$array_cat[$cont]['PROD_TRAB_2016']."],
						[\"2017\",".$array_cat[$cont]['PROD_TRAB_2017']."],
						[\"2018\",".$array_cat[$cont]['PROD_TRAB_2018']."],
						[\"2019\",".$array_cat[$cont]['PROD_TRAB_2019']."],
						[\"2020\",".$array_cat[$cont]['PROD_TRAB_2020']."],
						[\"2021\",".$array_cat[$cont]['PROD_TRAB_2021']."]";
						}else if ($i>215 && $i<234){
						echo "[\"2016\",".$array_cat[$cont]['CLU_2016']."],
						[\"2017\",".$array_cat[$cont]['CLU_2017']."],
						[\"2018\",".$array_cat[$cont]['CLU_2018']."],
						[\"2019\",".$array_cat[$cont]['CLU_2019']."],
						[\"2020\",".$array_cat[$cont]['CLU_2020']."],
						[\"2021\",".$array_cat[$cont]['CLU_2021']."]";
						}else if ($i>233 && $i<252){
						echo "
						[\"2017\",".$array_cat[$cont]['INVERSIO_2017']."],
						[\"2018\",".$array_cat[$cont]['INVERSIO_2018']."],
						[\"2019\",".$array_cat[$cont]['INVERSIO_2019']."],
						[\"2020\",".$array_cat[$cont]['INVERSIO_2020']."],
						[\"2021\",".$array_cat[$cont]['INVERSIO_2021']."]";
						}else if ($i>251 && $i<270){
						echo "
						[\"2016\",".$array_cat[$cont]['CAIXA_2016']."],
						[\"2017\",".$array_cat[$cont]['CAIXA_2017']."],
						[\"2018\",".$array_cat[$cont]['CAIXA_2018']."],
						[\"2019\",".$array_cat[$cont]['CAIXA_2019']."],
						[\"2020\",".$array_cat[$cont]['CAIXA_2020']."],
						[\"2021\",".$array_cat[$cont]['CAIXA_2021']."]";
						}else if ($i>269 && $i<288){
						echo "
						[\"2016\",".$array_cat[$cont]['COB_INTER_2016']."],
						[\"2017\",".$array_cat[$cont]['COB_INTER_2017']."],
						[\"2018\",".$array_cat[$cont]['COB_INTER_2018']."],
						[\"2019\",".$array_cat[$cont]['COB_INTER_2019']."],
						[\"2020\",".$array_cat[$cont]['COB_INTER_2020']."],
						[\"2021\",".$array_cat[$cont]['COB_INTER_2021']."]";
						}
					
				echo "   ],";
				
					if(($i%18)==0){
						echo "color: '#000000',";
					}else if(($i%18)>0 && ($i%18)<5){
						echo "color: '#444444',";
					}else if(($i%18)==5){
						echo "color: '#ff690a',";
					}else{
						echo "color: '#ffa101',";
					}
				
				
				echo "dashStyle: 'dash',
				marker: {";
					if(($i%18)==0){
						echo "symbol: 'url(../../images/bolla_totes.png)',";
					}else if(($i%18)>0 && ($i%18)<5){
						echo "symbol: 'url(../../images/bolla_infraq.png)',";
					}else if(($i%18)==5){
						echo "symbol: 'url(../../images/bolla_petita.png)',";
					}else{
						echo "symbol: 'url(../../images/bolla_sobreq.png)',";
					}
				
				
				echo"    width: 16,
					height: 16
				},";
				if($i<18){
					echo "\"name\": \"Rendibilitat financera\"";
				}else if ($i>17 && $i<36){
					echo "\"name\": \"Rendibilitat econòmica\"";
				}else if ($i>35 && $i<54){
					echo "\"name\": \"Marge\"";
				}else if ($i>53 && $i<72){
					echo "\"name\": \"Rotació\"";
				}else if ($i>71 && $i<90){
					echo "\"name\": \"Endeutament\"";
				}else if ($i>89 && $i<108){
					echo "\"name\": \"Liquiditat\"";
				}else if ($i>107 && $i<126){
					echo "\"name\": \"Solvència\"";
				}else if ($i>125 && $i<144){
					echo "\"name\": \"Fons de maniobra\"";
				}else if ($i>143 && $i<162){
					echo "\"name\": \"Palanquejament financer\"";
				}else if ($i>161 && $i<180){
					echo "\"name\": \"Productivitat del capital\"";
				}else if ($i>179 && $i<198){
					echo "\"name\": \"Cost financer\"";
				}else if ($i>197 && $i<216){
					echo "\"name\": \"Productivitat del treball\"";
				}else if ($i>215 && $i<234){
					echo "\"name\": \"Costs laborals unitaris\"";
				}else if ($i>233 && $i<252){
					echo "\"name\": \"Taxa de renovació de l'immobilitzat\"";
				}else if ($i>251 && $i<270){
					echo "\"name\": \"Ràtio de caixa\"";
				}else if ($i>269 && $i<288){
					echo "\"name\": \"Cobertura d'interessos\"";
				}
				echo "
			}]
		});
	});";
		
		
		$cont++;
		
		if(($cont%18)==0){
			$cont = 0;
			
		}
	}
}elseif($sector==3){
	$cont=0;
	for($i=0;$i<$columnes;$i++){	  
				
	echo "$(function () {
		$('#container_".$i."').highcharts({
		   credits: {
				enabled: false
			  },
			title: {
				text: ' '
			},
			
			legend: {
				itemStyle: {
					fontWeight: 'lighter'
				}
			},

			xAxis: {
				type: 'category',
				dateTimeLabelFormats: { // don't display the dummy year
					
					year: '%b'
				},
				title: {
					text: ' '
				}
			},
			yAxis: {
				labels: {
					formatter: function () {";
					if($i<15 || ($i>49 && $i<55) || ($i>64 && $i<70)){
						echo "    return Highcharts.numberFormat(this.value,1, ',', '.')+ '%';";
					}else if($i>54 && $i<60){
						echo "    return addCommas(this.value).replace(',','.');";
					}else{
						echo "    return Highcharts.numberFormat(this.value,2, ',', '.');";
					}
					
					
					echo "}
				},
				title:{
					text:false
				}
			},
			tooltip: {
				headerFormat: '<b>{series.name}</b><br>',
				formatter: function() {";
					if($i<15 || ($i>49 && $i<55) || ($i>64 && $i<70)){
						echo "return Highcharts.numberFormat(this.y, 1, ',', '.') + '%';";
					}else if($i>54 && $i<60){
						echo "return Highcharts.numberFormat(this.y, 0, ',', '.') + ' euros';";
					}else{
						if(($i>44 && $i<50)){
							echo "return Highcharts.numberFormat(this.y, 2, ',', '.') + ' euros';";
						}else{
							echo "return Highcharts.numberFormat(this.y, 2, ',', '.') + '';";
						}
					}
					
					echo "}
			},
	
			plotOptions: {
				spline: {
					marker: {
						enabled: true
					},
					states: {
						hover: {
							lineWidth: 3
						}
					},
				}
			},
			
	
			series: [{
				\"data\": [";
						if($i<5){
						echo "[\"2016\",".$array_cat[$cont]['ROE_2016']."],
						[\"2017\",".$array_cat[$cont]['ROE_2017']."],
						[\"2018\",".$array_cat[$cont]['ROE_2018']."],
						[\"2019\",".$array_cat[$cont]['ROE_2019']."],
						[\"2020\",".$array_cat[$cont]['ROE_2020']."],
						[\"2021\",".$array_cat[$cont]['ROE_2021']."]";
						}else if ($i>4 && $i<10){
						echo "[\"2016\",".$array_cat[$cont]['ROA_2016']."],
						[\"2017\",".$array_cat[$cont]['ROA_2017']."],
						[\"2018\",".$array_cat[$cont]['ROA_2018']."],
						[\"2019\",".$array_cat[$cont]['ROA_2019']."],
						[\"2020\",".$array_cat[$cont]['ROA_2020']."],
						[\"2021\",".$array_cat[$cont]['ROA_2021']."]";
						}else if ($i>9 && $i<15){
						echo "[\"2016\",".$array_cat[$cont]['MARGE_2016']."],
						[\"2017\",".$array_cat[$cont]['MARGE_2017']."],
						[\"2018\",".$array_cat[$cont]['MARGE_2018']."],
						[\"2019\",".$array_cat[$cont]['MARGE_2019']."],
						[\"2020\",".$array_cat[$cont]['MARGE_2020']."],
						[\"2021\",".$array_cat[$cont]['MARGE_2021']."]";
						}else if ($i>14 && $i<20){
						echo "[\"2016\",".$array_cat[$cont]['ROTACIO_2016']."],
						[\"2017\",".$array_cat[$cont]['ROTACIO_2017']."],
						[\"2018\",".$array_cat[$cont]['ROTACIO_2018']."],
						[\"2019\",".$array_cat[$cont]['ROTACIO_2019']."],
						[\"2020\",".$array_cat[$cont]['ROTACIO_2020']."],
						[\"2021\",".$array_cat[$cont]['ROTACIO_2021']."]";
						}else if ($i>19 && $i<25){
						echo "[\"2016\",".$array_cat[$cont]['ENDEUTAMENT_2016']."],
						[\"2017\",".$array_cat[$cont]['ENDEUTAMENT_2017']."],
						[\"2018\",".$array_cat[$cont]['ENDEUTAMENT_2018']."],
						[\"2019\",".$array_cat[$cont]['ENDEUTAMENT_2019']."],
						[\"2020\",".$array_cat[$cont]['ENDEUTAMENT_2020']."],
						[\"2021\",".$array_cat[$cont]['ENDEUTAMENT_2021']."]";
						}else if ($i>24 && $i<30){
						echo "[\"2016\",".$array_cat[$cont]['LIQUIDITAT_2016']."],
						[\"2017\",".$array_cat[$cont]['LIQUIDITAT_2017']."],
						[\"2018\",".$array_cat[$cont]['LIQUIDITAT_2018']."],
						[\"2019\",".$array_cat[$cont]['LIQUIDITAT_2019']."],
						[\"2020\",".$array_cat[$cont]['LIQUIDITAT_2020']."],
						[\"2021\",".$array_cat[$cont]['LIQUIDITAT_2021']."]";
						}else if ($i>29 && $i<35){
						echo "[\"2016\",".$array_cat[$cont]['SOLVENCIA_2016']."],
						[\"2017\",".$array_cat[$cont]['SOLVENCIA_2017']."],
						[\"2018\",".$array_cat[$cont]['SOLVENCIA_2018']."],
						[\"2019\",".$array_cat[$cont]['SOLVENCIA_2019']."],
						[\"2020\",".$array_cat[$cont]['SOLVENCIA_2020']."],
						[\"2021\",".$array_cat[$cont]['SOLVENCIA_2021']."]";
						}else if ($i>34 && $i<40){
						echo "[\"2016\",".$array_cat[$cont]['MANIOBRA_2016']."],
						[\"2017\",".$array_cat[$cont]['MANIOBRA_2017']."],
						[\"2018\",".$array_cat[$cont]['MANIOBRA_2018']."],
						[\"2019\",".$array_cat[$cont]['MANIOBRA_2019']."],
						[\"2020\",".$array_cat[$cont]['MANIOBRA_2020']."],
						[\"2021\",".$array_cat[$cont]['MANIOBRA_2021']."]";
						}else if ($i>39 && $i<45){
						echo "[\"2016\",".$array_cat[$cont]['APALANCAMIENTO_2016']."],
						[\"2017\",".$array_cat[$cont]['APALANCAMIENTO_2017']."],
						[\"2018\",".$array_cat[$cont]['APALANCAMIENTO_2018']."],
						[\"2019\",".$array_cat[$cont]['APALANCAMIENTO_2019']."],
						[\"2020\",".$array_cat[$cont]['APALANCAMIENTO_2020']."],
						[\"2021\",".$array_cat[$cont]['APALANCAMIENTO_2021']."]";
						}else if ($i>44 && $i<50){
						echo "[\"2016\",".$array_cat[$cont]['PROD_CAP_2016']."],
						[\"2017\",".$array_cat[$cont]['PROD_CAP_2017']."],
						[\"2018\",".$array_cat[$cont]['PROD_CAP_2018']."],
						[\"2019\",".$array_cat[$cont]['PROD_CAP_2019']."],
						[\"2020\",".$array_cat[$cont]['PROD_CAP_2020']."],
						[\"2021\",".$array_cat[$cont]['PROD_CAP_2021']."]";
						}else if ($i>49 && $i<55){
						echo "[\"2016\",".$array_cat[$cont]['COST_2016']."],
						[\"2017\",".$array_cat[$cont]['COST_2017']."],
						[\"2018\",".$array_cat[$cont]['COST_2018']."],
						[\"2019\",".$array_cat[$cont]['COST_2019']."],
						[\"2020\",".$array_cat[$cont]['COST_2020']."],
						[\"2021\",".$array_cat[$cont]['COST_2021']."]";
						}else if ($i>54 && $i<60){
						echo "[\"2016\",".$array_cat[$cont]['PROD_TRAB_2016']."],
						[\"2017\",".$array_cat[$cont]['PROD_TRAB_2017']."],
						[\"2018\",".$array_cat[$cont]['PROD_TRAB_2018']."],
						[\"2019\",".$array_cat[$cont]['PROD_TRAB_2019']."],
						[\"2020\",".$array_cat[$cont]['PROD_TRAB_2020']."],
						[\"2021\",".$array_cat[$cont]['PROD_TRAB_2021']."]";
						}else if ($i>59 && $i<65){
						echo "[\"2016\",".$array_cat[$cont]['CLU_2016']."],
						[\"2017\",".$array_cat[$cont]['CLU_2017']."],
						[\"2018\",".$array_cat[$cont]['CLU_2018']."],
						[\"2019\",".$array_cat[$cont]['CLU_2019']."],
						[\"2020\",".$array_cat[$cont]['CLU_2020']."],
						[\"2021\",".$array_cat[$cont]['CLU_2021']."]";
						}else if ($i>64 && $i<70){
						echo "
						[\"2017\",".$array_cat[$cont]['INVERSIO_2017']."],
						[\"2018\",".$array_cat[$cont]['INVERSIO_2018']."],
						[\"2019\",".$array_cat[$cont]['INVERSIO_2019']."],
						[\"2020\",".$array_cat[$cont]['INVERSIO_2020']."],
						[\"2021\",".$array_cat[$cont]['INVERSIO_2021']."]";
						}else if ($i>69 && $i<75){
						echo "
						[\"2016\",".$array_cat[$cont]['CAIXA_2016']."],
						[\"2017\",".$array_cat[$cont]['CAIXA_2017']."],
						[\"2018\",".$array_cat[$cont]['CAIXA_2018']."],
						[\"2019\",".$array_cat[$cont]['CAIXA_2019']."],
						[\"2020\",".$array_cat[$cont]['CAIXA_2020']."],
						[\"2021\",".$array_cat[$cont]['CAIXA_2021']."]";
						}else if ($i>74 && $i<80){
						echo "
						[\"2016\",".$array_cat[$cont]['COB_INTER_2016']."],
						[\"2017\",".$array_cat[$cont]['COB_INTER_2017']."],
						[\"2018\",".$array_cat[$cont]['COB_INTER_2018']."],
						[\"2019\",".$array_cat[$cont]['COB_INTER_2019']."],
						[\"2020\",".$array_cat[$cont]['COB_INTER_2020']."],
						[\"2021\",".$array_cat[$cont]['COB_INTER_2021']."]";
						}
					
				echo "   ],";
				
					if(($i%5)==0){
						echo "color: '#000000',";
					}else if(($i%5)==1){
						echo "color: '#ffa101',";
					}else if(($i%5)==2){
						echo "color: '#ff690a',";
					}else if(($i%5)==3){
						echo "color: '#cccccc',";
					}else if(($i%5)==4){
						echo "color: '#444444',";
					}
			
				
				
				echo "dashStyle: 'dash',
				marker: {";
					if(($i%5)==0){
						echo "symbol: 'url(../../images/bolla_totes.png)',";
					}else if(($i%5)==1){
						echo "symbol: 'url(../../images/bolla_sobreq.png)',";
					}else if(($i%5)==2){
						echo "symbol: 'url(../../images/bolla_petita.png)',";
					}else if(($i%5)==3){
						echo "symbol: 'url(../../images/bolla_total.png)',";
					}else if(($i%5)==4){
						echo "symbol: 'url(../../images/bolla_infraq.png)',";
					}
				
				
				echo"    width: 16,
					height: 16
				},";
				if($i<5){
					echo "\"name\": \"Rendibilitat financera\"";
				}else if ($i>4 && $i<10){
					echo "\"name\": \"Rendibilitat econòmica\"";
				}else if ($i>9 && $i<15){
					echo "\"name\": \"Marge\"";
				}else if ($i>14 && $i<20){
					echo "\"name\": \"Rotació\"";
				}else if ($i>19 && $i<25){
					echo "\"name\": \"Endeutament\"";
				}else if ($i>24 && $i<30){
					echo "\"name\": \"Liquiditat\"";
				}else if ($i>29 && $i<35){
					echo "\"name\": \"Solvència\"";
				}else if ($i>34 && $i<40){
					echo "\"name\": \"Fons de maniobra\"";
				}else if ($i>39 && $i<45){
					echo "\"name\": \"Palanquejament financer\"";
				}else if ($i>44 && $i<50){
					echo "\"name\": \"Productivitat del capital\"";
				}else if ($i>49 && $i<55){
					echo "\"name\": \"Cost financer\"";
				}else if ($i>54 && $i<60){
					echo "\"name\": \"Productivitat del treball\"";
				}else if ($i>59 && $i<65){
					echo "\"name\": \"Costs laborals unitaris\"";
				}else if ($i>64 && $i<70){
					echo "\"name\": \"Taxa de renovació de l'immobilitzat\"";
				}else if ($i>69 && $i<75){
					echo "\"name\": \"Ràtio de caixa\"";
				}else if ($i>74 && $i<80){
					echo "\"name\": \"Cobertura d'interessos\"";
				}
				echo "
			}]
		});
	});";
		
		
		$cont++;
		
		if(($cont%5)==0){
			$cont = 0;
			
		}
	}

}
?>
</script>
<!--<script src="https://github.com/highcharts/highcharts/blob/master/js/modules/boost.src.js"></script>-->
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/heatmap.js"></script>
<script src="https://code.highcharts.com/modules/modules/treemap.js"></script>

    
    <style type="text/css">
.body{
	font-family: Inter,Arial,sans-serif;

}
#interactiveFooter {
  border-top: 1px solid #ddd;
  margin-top: 10px;
  padding-top: 12px;
}
.bolla{
cursor: pointer;
}

.storyHeader h1,
.storySummary {
  margin: auto;
  padding: 0;
  position: relative;
  width: 720px;
}

.storyHeader h1 {
  font-size: 28px;
  margin: 1em auto .3em auto;
}

</style>
<!--[if lte IE 8]>
  <img src="http://graphics8.nytimes.com/newsgraphics/2016/05/13/corporate-taxes/ee84b0191a75f5c652087293ab0efd4710e21f94/fallback.png" alt="chart" width="970">
<![endif]-->
<!--[if gt IE 8]><!-->
<style>

.g-content {
  position: relative;
  font-family: Inter,Arial,sans-serif;
  font-size:11px;
  width: 970px;
  height: 600px;

}

.g-annotations {
  font-size: 12px;
  line-height: 1.2em;
  position: absolute;
  top: 350px;
}

.g-annotation {
  color: #555;
  position: absolute;
  width: 140px;
}

.g-annotation .g-button {
  background: #004276;
  color: #fff;
  font-weight: bold;
  width: 140px;
}

.g-annotation .g-button:hover {
  background: #064d84;
}

.g-annotation .g-button:active {
  background: #002e5f;
}

.g-axis {
  pointer-events: none;
  width:400px;
  
}

.g-axis line {
  fill: none;
  stroke: #000;
  shape-rendering: crispEdges;
}

.g-axis path {
  display: none;
}

.g-y.g-axis text {
  font: bold 14px sans-serif;
}

.g-y.g-axis line {
  stroke: #fff;
  stroke-dasharray: 0,0;
  
}

.g-overall {
  pointer-events: none;
}

.g-overall line {
  stroke: #000;
  stroke-width: 2px;
}

.g-overall text {
  text-anchor: middle;
}

.g-sector circle {
  fill: #fff;

  padding:100px;
}

.g-sector circle.g-active {
  fill-opacity: .2;
  stroke-width: 3px;
}

.g-searching .g-sector .g-match {
  stroke-width: 3px;
}

.g-searching .g-sector circle:not(.g-match) {
  fill-opacity: .6;
}

.g-voronoi {
  fill: none;
  pointer-events: all;
}


/*BOTONS 1 */
.g-buttons {
  position:absolute;
  top:0px;
  left:10px;

}

.g-buttons .g-button {
  width: 10em;
  border: solid 1px #ddd;

}

.g-buttons .g-button:hover {
  border-color: #ccc;
  border-bottom-color: #bbb;
  color: #666;
}

.g-button {
  background: #fff;
  border: none;
  border-radius: 3px;
  border-bottom-color: #ccc;
  color: #888;
  cursor: pointer;
  font: inherit;
  font-size: 15px;
  line-height: 18px;
  margin: 0 -1px 0 0;
  padding: 8px 2px;
  white-space: nowrap;
}

.g-buttons .g-button.g-active,
.g-buttons .g-button:active {
  background: #f0f0f0;
  border-color: #ccc;
  border-top-color: #bbb;
  box-shadow: inset 0 1px 2px rgba(0,0,0,.1);
  color: #222;
 
}

.g-buttons .g-button:first-child {
  border-radius: 5px 0 0 5px;
  margin-right: -4px;
}

.g-buttons .g-button:last-child {
  border-radius: 0 5px 5px 0;
  margin-left: -5px;
}

.g-buttons .g-button:focus {
  z-index: 3;
}

/*BOTONS 2*/
.g-buttons2 {
  margin: 40px 0 20px 470px;
  
}

.g-buttons2 .g-button2 {
  width: 10em;
  border: solid 1px #ddd;

}

.g-buttons2 .g-button2:hover {
  border-color: #ccc;
  border-bottom-color: #bbb;
  color: #666;
}

.g-button2 {
  background: #fff;
  border: none;
  border-radius: 3px;
  border-bottom-color: #ccc;
  color: #888;
  cursor: pointer;
  font: inherit;
  font-size: 15px;
  line-height: 18px;
  margin: 0 -1px 0 0;
  padding: 8px 2px;
  white-space: nowrap;
}

.g-buttons2 .g-button2.g-active2,
.g-buttons2 .g-button2:active {
  background: #f0f0f0;
  border-color: #ccc;
  border-top-color: #bbb;
  box-shadow: inset 0 1px 2px rgba(0,0,0,.1);
  color: #222;
 
}

.g-buttons2 .g-button2:first-child {
  border-radius: 5px 0 0 5px;
  margin-right: -4px;
}

.g-buttons2 .g-button2:last-child {
  border-radius: 0 5px 5px 0;
  margin-left: -5px;
}

.g-buttons2 .g-button2:focus {
  z-index: 3;
}

.g-buttons2 .g-button2.g-active2 {
  z-index: 2;
}


.g-search {
  float: left;
  position: absolute;
  left: 925px;
  top:0px;
}

.g-search input {
  width: 150px;
  height: 26px;
  font-size: 15px;
  font-family: Inter,Arial,sans-serif;
  padding: 4px 7px;
  padding-left:8px;
  border: solid 1px #ccc;
  border-radius: 4px;
  box-shadow: inset 0 1px 2px rgba(0,0,0,0.08);
}

.g-search .g-search-clear {
  position: absolute;
  right: 5px;
  top: 10px;
  background: #bbb;
  border: none;
  border-radius: 9px;
  color: #fff;
  font-size: 15px;
  font-family: Inter,Arial,sans-serif;
  padding: 0;
  width: 18px;
  height: 18px;
}

.g-search .g-search-clear:hover {
  background: #aaa;
}

.g-key-color path {
  display: none;
}

.g-key-color line {
  stroke: #000;
  shape-rendering: crispEdges;
}

.g-arrows {
  position: absolute;
  pointer-events: none;
  top: 0;
  height: 0;
  width: 100%;
}

.g-arrow {
  position: absolute;
  bottom: 5px;
}

.g-arrow-vertical {
  width: 0;
  border-right: solid 1px #ccc;
}

.g-arrow-horizontal {
  height: 0;
  border-top: solid 1px #ccc;
}

.g-tip {
  position: absolute;
  width:300px;
  background-color:#FFFFFF;
}

.g-tip-shadow {
  position: absolute;

  width:300px;
 
  height: 100%;
}

.g-tip-content {
  position: absolute;
  margin:-30px;
  padding: 10px;
  -webkit-box-sizing: border-box;
  -moz-box-sizing: border-box;
  box-sizing: border-box;
  width:330px;
  background-color:#FFFFFF;
  <?php if($criteri==0){ ?>
  height: auto;
  <?php }else if($criteri==1 || $criteri==2){ ?>
  height: auto;
  <?php }else if($criteri==5){ ?>
  height: auto;
  <?php }else{ ?>
  height: auto;
  <?php } ?>
  border:1px solid #ccc;
  z-index:100;
  font-size:14px;
  box-shadow: 0px 0px 4px 4px #ccc;
}

.g-tip-box {
  position: absolute;
  fill: #fff;
  stroke-opacity: .2;
}

.g-tip-metric-value {
  font-weight: normal;
  float:right;
  padding-right:10px;
}

.g-tip-footer {

  padding:5px;
  color:#ffffff;
  text-align:center;
  background-color:#444;
  display:none;
	border-top: 0px !important;
}

.g-tip-title1 {

  padding:5px;
  color:#444;
  text-align:center;
  display:none;
  
}

.g-tip-title {

	padding:5px;
  color:#444;
  text-align:center;
  font-weight:bold;
  font-size:16px;
  margin:5px;
}

.g-tip-title {
  margin-bottom: 4px;
  text-overflow: ellipsis;
  overflow: hidden;
}

.g-tip-metric {
  clear: right;
  padding: 5px 0;
}

.g-tip-metric + .g-tip-metric {
  border-top: solid 1px #444;
}


.g-tip-metric-name {
  color: #ffa101;
  font-weight:normal;
}

.g-tip-metric-name2 {
  color: #777;
  margin-bottom:10px;
  font-style:italic;
}

.g-tip-metric-footer {
  color: #fff;
  margin-bottom:10px;
	border-top: 0px !important;
}

.g-tip-metric-footer2 {
  color: #fff;
  margin-bottom:10px;border-top: 0px !important
}

.g-sector-notes {
  color: #777;
  position: absolute;
  font-size: 15px;
  top: -60px;
  left: 10px;
  margin-top: 65px;
  width: 540px;
}

.g-sector-note {
  position: absolute;
}

.g-annotation b,
.g-sector-note b {
  color: #222;
  cursor: default;
}

#chart {
		  height: 650px;
}

#chart1 {
  height: 650px;
}

#chart2 {
  height: 650px;
}

#chart3 {
  height: 650px;
}

.node rect {
  cursor: move;
  fill-opacity: .9;
  shape-rendering: crispEdges;
}

.node text {
  pointer-events: none;
  
}
		
	  
.d3-tip {
  line-height: 1;
  font-family: Inter,Arial,sans-serif;
  padding: 5px;
  background: rgba(255, 255, 255, 1);
  color: #fff;
  border-radius: 2px;
}

/* Creates a small triangle extender for the tooltip */
/*.d3-tip:after {
  box-sizing: border-box;
  display: inline;
  font-size: 10px;
  width: 100%;
  line-height: 1;
  color: rgba(255, 255, 255, 1);
  content: "\25BC";
  position: absolute;
  text-align: center;
}*/

/* Style northward tooltips differently */
.d3-tip.n:after {
  margin: -1px 0 0 0;
  top: 100%;
  left: 0;
}

.info { 

padding: 10px;font-size: 14px;
font-weight: lighter;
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
    position: absolute;
	/*overflow:scroll;*/
    font-family: Inter,Arial,sans-serif;
    top: 0px;
    right: 0;
    bottom: 0;
	width:100%;
	height:2800px;
    background: rgba(255, 255, 255, 1);
    z-index: 99999;
    opacity:0;
    -webkit-transition: opacity 400ms ease-in;
    -moz-transition: opacity 400ms ease-in;
    transition: opacity 400ms ease-in;
    pointer-events: none;
}
.modalDialog:target {
    opacity:1;
    pointer-events: auto;
}
.modalDialog > div {
    width: 400px;
    position: relative;
    margin: 25% auto;
    padding: 5px 20px 13px 20px;
    border-radius: 0px;
    background: #fff;
	border:1px solid #444;
    background: -moz-linear-gradient(#fff, #fff);
    background: -webkit-linear-gradient(#fff, #fff);
    background: -o-linear-gradient(#fff, #fff);
}
.close {
    background: #fff;
    color: #EA5B0C;
    line-height: 25px;
	border:2px solid #EA5B0C;
    position: absolute;
    right: 10px;
    text-align: center;
    top: 10px;
    width: 24px;
    text-decoration: none;
    font-weight: bold;
    -webkit-border-radius: 12px;
    -moz-border-radius: 12px;
    border-radius: 25px;
	font-size:12px;
   
}
.close:hover {
    background: #ddd;
	text-decoration:none;
}
.chart-container .highcharts-grid {
   display: none;
}
.highcharts-container {
  position: inherit !important;
}
.highcharts-tooltip {
  z-index: 9998;
}
.highcharts-tooltip span {
    width:300px;
    overflow:auto;
	padding:10px;
	border:1px solid #ccc;
    white-space:normal !important;
}
a {
  color:#fff;
  text-decoration:none;
}
  
a:hover{
  text-decoration:underline;

}

.element	{ position:fixed; top:90px; left:17px; padding:10px; font-family: Inter,Arial,sans-serif; border:0px solid #dedede; border-radius: 4px; z-index:100; width:1060px}

.element2	{ position:fixed; top:90px; left:17px; padding:10px; font-family: Inter,Arial,sans-serif; border:0px solid #dedede; border-radius: 4px; z-index:100; width:1060px}

#load{
    width:100%;
    height:100%;
	margin-top:0px;
    position:fixed;
    z-index:9999;
	font-family: Inter,Arial,sans-serif;
	font-size:16px;
	color:#ccc;
	background:#fff;
}

</style>

</head>

<body id="interactiveABC" class="interactiveABC">
<center><div id="load"><img src="//i.imgur.com/QnRSWrr.gif"><br><div style="margin-top:-70px">Carregant dades...</div></div></center>
<?php



 if($sector==1){?>
<div class="element">
<span style="font-size:12px"><div style=" position:relative; left:0px"><b>Trams:&nbsp;&nbsp;&nbsp;&nbsp;</b><span style="background-color:#FFFFFF; border:1px dashed #999; height:8px; width:20px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span> Total empreses &nbsp;&nbsp;<span style="background-color:#ffa101; height:8px; width:20px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span> Microempresa &nbsp;&nbsp;<span style="background-color:#ff690a; height:8px; width:20px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span> Petita-empresa &nbsp;&nbsp;<span style="background-color:#cccccc; height:8px; width:20px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span> Mitjana-empresa &nbsp;&nbsp;<span style="background-color:#444444; height:8px; width:20px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span> Gran-empresa&nbsp;&nbsp;&nbsp;&nbsp; &bull; &nbsp;&nbsp;&nbsp;&nbsp; [Valors negatius sense emplenar]</span>
<?php }elseif ($sector==2){?>
<div class="element2">
<span style="font-size:12px">
<div style=" position:relative; left:0px"><b>Sectors:&nbsp;&nbsp;&nbsp;&nbsp;</b><span style="background-color:#FFFFFF; border:1px dashed #999; height:8px; width:20px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span> Total empreses &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span style="background-color:#ffa101; height:8px; width:20px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span> Serveis &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span style="background-color:#ff690a; height:8px; width:20px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span> Construcci&oacute; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span style="background-color:#444444; height:8px; width:20px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span> Ind&uacute;stria &nbsp;&nbsp;&nbsp;&nbsp; &bull; &nbsp;&nbsp;&nbsp;&nbsp; [Valors negatius sense emplenar]</span>
<?php }else{?>
<div class="element">
<span style="font-size:12px"><div style=" position:relative; left:0px"><b>Trams:&nbsp;&nbsp;&nbsp;&nbsp;</b><span style="background-color:#FFFFFF; border:1px dashed #999; height:8px; width:20px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span> Total empreses &nbsp;&nbsp;<span style="background-color:#ffa101; height:8px; width:20px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span> Mallorca &nbsp;&nbsp;<span style="background-color:#ff690a; height:8px; width:20px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span> Menorca &nbsp;&nbsp;<span style="background-color:#cccccc; height:8px; width:20px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span> Eivissa &nbsp;&nbsp;<span style="background-color:#444444; height:8px; width:20px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span> Formentera&nbsp;&nbsp;&nbsp;&nbsp; &bull; &nbsp;&nbsp;&nbsp;&nbsp; [Valors negatius sense emplenar]</span>
<?php } ?>
</div> 
</div>
<div id="shell">
<div id="capa_superior" style="background-color:#FFFFFF; width:100%; height:5000px; z-index:100;"></div>

<!--close editionToggle -->
<div id="page" class="tabContent active"><div id="main"><div id="interactiveShell"><div class="columnGroup firstColumnGroup">
  <div class="ledeStory">
  <!--end .module insetHFullWidth -->
<div id="interactiveFreeFormMain">

<div class="g-content">
<!--<div class="g-annotations">
<div class="g-annotations-overall">
<div class="g-annotation" style="left:100px;">
<div class="g-arrows">
<div class="g-arrow g-arrow-vertical" style="left:50%;height:90px;"></div>
<div class="g-arrow g-arrow-horizontal" style="left:10%;width:80%;bottom:95px;"></div>
</div>
About one of every seven companies had an effective tax rate lower than 10 percent, including <b>Amazon</b> at 6 percent and <b>Verizon</b> at 9 percent. Nine companies paid no taxes at all.
</div>
<div class="g-annotation" style="left:260px;">
<div class="g-arrows">
<div class="g-arrow g-arrow-vertical" style="left:17px;height:153px;"></div>
</div>
Each circle represents a company, sized by its market capitalization. The largest is <b>Apple</b>, at more than $400 billion, with an effective tax rate of 14 percent.
</div>
<div class="g-annotation" style="left:440px;">
Combining earnings and taxes for all S.&P.&#xa0;500 companies gives an effective tax rate of 29.1 percent. But rates vary widely by industry.
<button class="g-button" data-view="sector" style="margin-top:20px;">Show Industries</button>
</div>
<div class="g-annotation" style="left:600px;">
<div class="g-arrows">
<div class="g-arrow g-arrow-vertical" style="bottom:55px;left:-50px;height:20px;"></div>
<div class="g-arrow g-arrow-vertical" style="bottom:55px;left:-14px;height:23px;"></div>
<div class="g-arrow g-arrow-vertical" style="bottom:55px;left:215px;height:46px;"></div>
<div class="g-arrow g-arrow-horizontal" style="bottom:54px;left:-50px;width:266px;"></div>
<div class="g-arrow g-arrow-vertical" style="left:50%;height:49px;"></div>
</div>
Three big energy firms paid the most taxes in absolute terms: <b>Exxon</b> $146 billion; <b>Chevron</b> $85 billion; and <b>ConocoPhillips</b> $58 billion.
</div>
<div class="g-annotation" style="left:780px;">
<div class="g-arrows">
<div class="g-arrow g-arrow-vertical" style="left:92px;height:87px;"></div>
</div>
Effective tax rates cannot be computed for several dozen companies because they lost money over the six-year period. For example, <b>A.I.G.</b> lost $83 billion while paying $8 billion in taxes. These companies are still included in overall tax rate calculations.
</div>
</div>
</div>-->

<div class="g-graphic">
<?php if($sector==2){?>
<div class="g-search">
<input type="text" placeholder="Cercar per sector">
<button style="display:none;" class="g-search-clear">X</button>
</div>
<?php } ?>

<div class="g-buttons2">
<button class="g-button2 <?php if($sector==1){echo 'g-active2';}?>" onClick="javascript:document.location.href='gestio_ca_2023.php?sector=1&criteri=<?php echo $criteri;?>'">Mida</button>
<button class="g-button2 <?php if($sector==2){echo 'g-active2';}?>" onClick="javascript:document.location.href='gestio_ca_2023.php?sector=2&criteri=<?php echo $criteri;?>'">Sector</button>
<button class="g-button2 <?php if($sector==3){echo 'g-active2';}?>" onClick="javascript:document.location.href='gestio_ca_2023.php?sector=3&criteri=<?php echo $criteri;?>'">Territori</button>
</div>

<div class="g-buttons">
<button class="g-button <?php if($criteri==0 || $criteri==1 || $criteri==2){echo 'g-active';}?>" onClick="javascript:document.location.href='gestio_ca_2023.php?sector=<?php echo $sector;?>&criteri=0'">Rendibilitat</button>
<button class="g-button <?php if($criteri==5){echo 'g-active';}?>" onClick="javascript:document.location.href='gestio_ca_2023.php?sector=<?php echo $sector;?>&criteri=5'">Equilibri</button>
<button class="g-button <?php if($criteri==6){echo 'g-active';}?>" onClick="javascript:document.location.href='gestio_ca_2023.php?sector=<?php echo $sector;?>&criteri=6'" style="margin-left:-5px">Efici&egrave;ncia</button>
<button id="vista_tram" class="g-button" data-view="sector" style="display:none">Vista por tram</button>
</div>

</div>
<div class="g-sector-notes"></div>
<div class="g-tip" style="width:150px;height:80px;display:none;">
<div class="g-tip-shadow"></div>
<svg class="g-tip-box" width="150" height="87">
<path transform="translate(75,91)" d="M0.5,-6.5l5,-5H74.5v-79H-74.5v79H-5Z"></path>
</svg>
<div class="g-tip-content">

<?php 
//if($sector==1 || $sector==2){
echo '<div class="g-tip-title1"></div>
<div class="g-tip-title"></div>
<div class="g-tip-metric" data-name="taxes">
<span class="g-tip-metric-name">Variaci&oacute; neta</span>
<span class="g-tip-metric-value"></span>
<div class="g-tip-footer"></div>
</div>
<div class="g-tip-metric" data-name="rate">
<span class="g-tip-metric-name2">Taxa de variaci&oacute; neta</span>
</div>

<div class="g-tip-metric" data-name="rate" style=" background-color:#444; margin-top:0px; padding:5px; border-top:0px;">
<span class="g-tip-metric-footer">Taxa de variaci&oacute; neta</span>
</div>';

if($criteri==0 || $criteri==1 || $criteri==2){
echo '<div class="g-tip-metric" data-name="rate" style=" background-color:#444; margin-top:2px; padding:5px;">
<span class="g-tip-metric-footer2">Taxa de variaci&oacute; neta</span>
</div>';
}

/*}else if($sector==2){
echo '<div class="g-tip-title1"></div>
<div class="g-tip-title"></div>
<div class="g-tip-metric" data-name="taxes">
<span class="g-tip-metric-name">Natalidad</span>
<span class="g-tip-metric-value"></span>
</div>
<div class="g-tip-metric" data-name="rate">
<span class="g-tip-metric-name">Tasa de natalidad</span>
<span class="g-tip-metric-value"></span>
</div>';
}else{
echo '<div class="g-tip-title1"></div>
<div class="g-tip-title"></div>
<div class="g-tip-metric" data-name="taxes">
<span class="g-tip-metric-name">Mortalidad</span>
<span class="g-tip-metric-value"></span>
</div>
<div class="g-tip-metric" data-name="rate">
<span class="g-tip-metric-name">Tasa de mortalidad</span>
<span class="g-tip-metric-value"></span>
</div>';
}*/
?>

</div>
</div>
</div>
<script src="//graphics8.nytimes.com/newsgraphics/2013/05/13/corporate-taxes/ee84b0191a75f5c652087293ab0efd4710e21f94/lib.js"></script>
<script>
var adalt;

(function() {

var margin = {top: 60, right: 95, bottom: 30, left: 125},
    width = 970 - margin.left - margin.right,
    height,
    tickExtension = 20; // extend grid lines beyond scale range

var formatPercent = d3.format(".1%"),
    formatTenthPercent = d3.format(".1%"),
    formatNumber = d3.format(",.3s"),
    formatDollars = function(d) { return (d < 0 ? "-" : "") + "" + formatNumber(Math.abs(d)).replace(/G$/, ""); };

var nameAll = "";

var x = d3.scale.linear()
	<?php if($sector==1 || $sector==3){echo'.domain([-0.1, .1])';}else{echo '.domain([0, .2])';}?>
    
    .rangeRound([0, width - 60])
    .clamp(true)
    .nice();

var y = d3.scale.ordinal();

var y0 = d3.scale.ordinal()
    .domain([nameAll])
    .range([150]);

var r = d3.scale.sqrt()
    .domain([0, 1e9])
    .range([0, 1]);

var z = d3.scale.threshold()
    .domain([])
    .range([].reverse());

var xAxis = d3.svg.axis()
    .scale(x)
    .orient("top")
    .ticks(5)
    .tickFormat(formatPercent);

var yAxis = d3.svg.axis()
    .scale(y)
    .orient("left")
    .tickSize(-width + 60 - tickExtension * 2, 0)
    .tickPadding(6);

var quadtree = d3.geom.quadtree()
    .x(function(d) { return d.x; })
    .y(function(d) { return d.y; });

var svg = d3.select(".g-graphic").append("svg")
    .attr("height", 280 + margin.top + margin.bottom)
    .attr("width", width + margin.left + margin.right)
  .append("g")
    .attr("transform", "translate(" + margin.left + "," + margin.top + ")");

d3.select(".g-graphic").append("svg")
    .style("margin-top", "0px")
    .attr("height", 100)
    .attr("width", width + margin.left + margin.right)
  .append("g")
    .attr("transform", "translate(" + margin.left + "," + margin.top + ")")
    .call(renderChartKey);

var gx = svg.append("g")
    .attr("class", "g-x g-axis")
	.attr("style", "display:none")
    .call(xAxis);

var tickLast = gx.selectAll(".g-x .tick:last-of-type");

tickLast.select("text")
    .text(function() { return "\u2265 " + this.textContent; });
	
var tickFirst = gx.selectAll(".g-x .tick:first-of-type");

tickFirst.select("text")
	<?php if($sector==1){echo '.text(function() { return  this.textContent + "\u2264 "; });';}else{echo '.text(function() { return  this.textContent; });';}?>
    

/*tickLast.select(function() { return this.parentNode.appendChild(this.cloneNode(true)); })
    .attr("transform", "translate(" + width + ",0)")
  .select("text")
    .text("N.A.");*/

var titleX = gx.append("text")
    .attr("class", "g-title")
    .attr("y", -9)
    .style("text-anchor", "end");

titleX.append("tspan")
    .attr("x", -30)
    .style("font-weight", "bold")
    .text("Periodo 2013");

/*titleX.append("tspan")
    .attr("x", -30)
    .attr("dy", "1em")
    .text("2013");*/
<?php 
if($criteri==0){
	echo 'd3.csv("csv_gestio_2023/rentabilidad_'.$sector.'.csv", type, function(error, companies) {';
}else if($criteri==1){
	echo 'd3.csv("csv_gestio_2023/apalancamiento_'.$sector.'.csv", type, function(error, companies) {';
}else if($criteri==2){
	echo 'd3.csv("csv_gestio_2023/rentabilidad_economica_'.$sector.'.csv", type, function(error, companies) {';
}else if($criteri==5){
	echo 'd3.csv("csv_gestio_2023/equilibrio_financiero_'.$sector.'.csv", type, function(error, companies) {';
}else if($criteri==6){
	echo 'd3.csv("csv_gestio_2023/eficiencia_'.$sector.'.csv", type, function(error, companies) {';
} ?>

  var sectors = d3.nest()
      .key(function(d) { return d.sector_ca; })
      .entries(companies);

  // Compute the overall rate for all data.
  var overallRate = rate(d3.sum(companies, taxes), d3.sum(companies, earnings));

  // Compute the overall rate by sector.
  sectors.forEach(function(d) {
    d.rate = rate(d3.sum(d.values, taxes), d3.sum(d.values, earnings));
  });

  // Sort sectors by ascending overall rate.
  sectors.sort(function(a, b) {
    return b.sector - a.sector;
  });

  // Compute the rate for each company.
  companies.forEach(function(d) {
    d.rate = rate(d.taxes, d.earnings);
  });
<?php if($sector==1){
			echo 'height = 420 * sectors.length;';
		}else{
			echo 'height = 520 * sectors.length;';
		}
 ?>
  

  y
      .domain(sectors.map(function(d) {return d.key;}))
      .rangePoints([10, height], 1);

  svg.append("g")
      .attr("class", "g-y g-axis g-y-axis-sector")
      .attr("transform", "translate(-" + tickExtension + ",-130)")
      .call(yAxis.scale(y))
      //.call(yAxisWrap)
      .style("stroke-opacity", 0)
      .style("fill-opacity", 0)
    .selectAll(".tick text,.tick tspan")
		.data(companies)
	  .attr("fill", function(d, i) { if(i==2 || i==3){return '#444444';}else{return '#000000';} })
	  .attr("style", "font-size:15px")
      .attr("x", function(d, i) { return -95; });

  svg.append("g")
      .attr("class", "g-y g-axis g-y-axis-overall")
      .attr("transform", "translate(-" + tickExtension + ",0)")
      .call(yAxis.scale(y0))
      .call(yAxisWrap);

  var companyClip = svg.append("defs").selectAll("clipPath")
      .data(companies)
    .enter().append("clipPath")
      .attr("id", function(d, i) { return "g-clip-company-" + i; })
    .append("circle")
      .attr("cx", function(d) { return d.cx; })
      .attr("cy", function(d) { return d.cy - y0(nameAll); })
      .attr("r", function(d) { return r(d.capitalization) + 20; });
	  

  var gVoronoi = svg.append("g")
      .attr("class", "g-voronoi")

  gVoronoi.selectAll("path")
      .data(companies)
    .enter().append("path")
      .attr("clip-path", function(d, i) { return "url(#g-clip-company-" + i + ")"; });
      //.on("mouseover", mouseover);
      //.on("mouseout", mouseout);

  gVoronoi.call(updateVoronoi,
      function(d) { return d.cx; },
      function(d) { return d.cy + y0(nameAll); },
      280);

  var sector = svg.append("g")
      .attr("class", "g-sector")
    .selectAll("g")
      .data(sectors)
    .enter().append("g")
      .attr("transform", function(d) { return "translate(0," + y(d.key) + ")"; });

  var sectorNote = d3.select(".g-sector-notes")
      .style("opacity", 0)
      .style("display", "none")
    .selectAll("div")
      .data(sectors)
    .enter().append("div")
      .attr("class", "g-sector-note")
      .style("top", function(d) { return y(d.key) + "px"; })
      .html(function(d) { return sectorNoteByName[d.key]; });

  var sectorCompany = sector.append("g")
      .attr("class", "g-sector-company")
    .selectAll("circle")
      .data(function(d) { return d.values; })
    .enter().append("circle")
      .attr("cx", function(d) { return d.cx; })
      .attr("cy", function(d) { return d.cy - y(d.sector_ca) + y0(nameAll); })
      .attr("r", function(d) { return r(d.capitalization); })
	  .attr("class","bolla")
	  .attr("stroke",function(d) { return d.vorera; })
	  .attr("stroke-width",function(d) { if(d.name_ca == 'TOTAL EMPRESES'){ return "1px"; }else{ return "1px";} })
	   .attr("style",function(d) { if(d.name_ca == 'TOTAL EMPRESES'){ return "stroke-dasharray: 4,5"; }else{ return "";} })
	   //.attr("style","cursor:pointer")
	   
	   //Descomentar per poder moure les bolles
	   
	  /*.attr("onmousedown", "mouseDown(evt)")
	  .attr("onmousemove", "move(evt)")
	  .attr("onmouseup", "endMove(evt)")
	  .attr("onmouseout", "endMove(evt)")*/
	  .attr("transform", function(d) { return "translate(" + d.transformarX + "," + d.transformarY + ")"; })
      //.style("fill", function(d) { return isNaN(d.rate) ? null : z(d.rate); })
	  .style("fill", function(d) { return d.color; })
	  .on("mousedown", mouseover);
	  		
	   
      
      //.on("mouseout", mouseout);

  var sectorOverall = sector.append("g")
      .attr("class", "g-overall")
      .attr("transform", function(d) { return "translate(" + x(d.rate) + "," + (y0(nameAll) - y(d.key)) + ")"; })
      .style("stroke-opacity", 0)
      .style("fill-opacity", 0);

  sectorOverall.append("line")
      .attr("y1", -100)
	  .attr("style", "display:none")
      .attr("y2", +127);

  var sectorOverallText = sectorOverall.append("text")
      .attr("y", -106);

  sectorOverallText.append("tspan")
      .attr("x", 0)
	  .attr("style", "display:none")
      .text(function(d) { return formatPercent(d.rate); });

  sectorOverallText.filter(function(d, i) { return !i; }).append("tspan")
      .attr("x", 0)
	  .attr("style", "display:none")
      .attr("dy", "-11")
      .style("font-size", "8px")
      .text("MEDIA");

  var overall = svg.append("g")
      .attr("class", "g-overall g-overall-all")
	  .attr("style", "display:none")
      .attr("transform", "translate(" + x(overallRate) + "," + y0(nameAll) + ")");

  overall.append("line")
  .attr("style", "display:none")
      .attr("y1", -100)
      .attr("y2", +127);

  var overallText = overall.append("text")
  .attr("style", "display:none")
      .attr("y", -106)
      .style("font-weight", "bold");

  overallText.append("tspan")
      .attr("x", 0)
      .style("font-size", "13px")
      .text(formatTenthPercent(overallRate));

  overallText.append("tspan")
      .attr("x", 0)
      .attr("dy", "-14")
      .style("font-size", "8px")
      .text("MEDIA");

  var currentView = "overall";

  d3.selectAll(".g-content button[data-view]")
      .datum(function(d) { return this.getAttribute("data-view"); })
      .on("click", transitionView);

  var searchInput = d3.select(".g-search input")
      .on("keyup", keyuped);

  var searchClear = d3.select(".g-search .g-search-clear")
      .on("click", function() {
        searchInput.property("value", "").node().blur();
        search();
      });

  var tip = d3.select(".g-tip");

  var tipMetric = tip.selectAll(".g-tip-metric")
      .datum(function() { return this.getAttribute("data-name"); });

  d3.selectAll(".g-annotations b,.g-sector-notes b")
      .datum(function() { return new RegExp("\\b" + d3.requote(this.textContent), "i"); })
      .on("mouseover", mouseoverAnnotation)
      .on("mouseout", mouseout);

  function keyuped() {
    if (d3.event.keyCode === 27) {
      this.value = "";
      this.blur();
    }
    search(this.value.trim());
  }

  function search(value) {
    if (value) {
      var re = new RegExp("\\b" + d3.requote(value), "i");
      svg.classed("g-searching", true);
      sectorCompany.classed("g-match", function(d) { return re.test(d.name_ca) || re.test(d.sector_ca) || (d.symbol && re.test(d.symbol)) || (d.alias && re.test(d.alias)); });
      var matches = d3.selectAll(".g-match");
      if (matches[0].length === 1) mouseover(matches.datum());
      else mouseout();
      searchClear.style("display", null);
    } else {
      mouseout();
      svg.classed("g-searching", false);
      sectorCompany.classed("g-match", false);
      searchClear.style("display", "none");
    }
  }

  function transitionView(view) {
    if (currentView === view) view = view === "overall" ? "sector" : "overall";
    d3.selectAll(".g-buttons button[data-view]").classed("g-active", function(v) { return v === view; })
    switch (currentView = view) {
      case "overall": return void transitionOverall();
      case "sector": return void transitionSector();
    }
  }

  function transitionOverall() {
    gVoronoi.style("display", "none");

    var transition = d3.transition()
        .duration(750);

    transition.select("svg")
        .delay(720)
        .attr("height", 280 + margin.top + margin.bottom)
        .each("end", function() {
          gVoronoi.call(updateVoronoi,
            function(d) { return d.cx; },
            function(d) { return d.cy + y0(nameAll); },
            280);
        });

    transition.select(".g-annotations-overall")
        .each("start", function() { this.style.display = "block"; })
        .style("opacity", 1);

    transition.select(".g-sector-notes")
        .style("opacity", 0)
        .each("end", function() { this.style.display = "none"; });

    transition.selectAll(".g-y-axis-sector")
        .style("stroke-opacity", 0)
        .style("fill-opacity", 0);

    transition.selectAll(".g-y-axis-overall")
        .style("stroke-opacity", 1)
        .style("fill-opacity", 1);

    var transitionOverall = transition.select(".g-overall-all")
        .delay(x(overallRate))
        .style("stroke-opacity", 1)
        .style("fill-opacity", 1);

    transitionOverall.select("line")
        .attr("y2", +127);

    transitionOverall.select("text")
        .attr("y", -106);

    var transitionSectorOverall = transition.selectAll(".g-sector .g-overall")
        .delay(function(d) { return x(d.rate); })
        .attr("transform", function(d) { return "translate(" + x(d.rate) + "," + (y0(nameAll) - y(d.key)) + ")"; })
        .style("stroke-opacity", 0)
        .style("fill-opacity", 0);

    transitionSectorOverall.select("line")
        .attr("y1", -100)
        .attr("y2", +127);

    transitionSectorOverall.select("text")
        .attr("y", -106);

    transition.selectAll(".g-sector-company circle")
        .delay(function(d) { return d.cx; })
        .attr("cx", function(d) { return d.cx; })
        .attr("cy", function(d) { return d.cy - y(d.sector_ca) + y0(nameAll); });
  }

  function transitionSector() {
    gVoronoi.style("display", "none");

    var transition = d3.transition()
        .duration(1000);

    transition.select("svg")
        .attr("height", height + margin.top + margin.bottom)
      .transition()
        .delay(1000)
        .each("end", function() {
          gVoronoi.call(updateVoronoi,
            function(d) { return d.x; },
            function(d) { return y(d.sector_ca) + d.y; },
            height);
        });

    transition.select(".g-annotations-overall")
        .style("opacity", 0)
        .each("end", function() { this.style.display = "none"; });

    transition.select(".g-sector-notes")
        .delay(250)
        .each("start", function() { this.style.display = "block"; })
        .style("opacity", 1);

    transition.selectAll(".g-y-axis-sector,.g-sector-note")
        .delay(250)
        .style("stroke-opacity", 1)
        .style("fill-opacity", 1);

    transition.selectAll(".g-y-axis-overall")
        .style("stroke-opacity", 0)
        .style("fill-opacity", 0);

    var transitionOverall = transition.select(".g-overall-all")
        .delay(x(overallRate))
        .style("stroke-opacity", 0)
        .style("fill-opacity", 0);

    transitionOverall.select("line")
        .attr("y2", height - y0(nameAll));

    var transitionSectorOverall = transition.selectAll(".g-sector .g-overall")
        .delay(function(d) { return x(d.rate); })
        .attr("transform", function(d) { return "translate(" + x(d.rate) + ",0)"; })
        .style("stroke-opacity", 1)
        .style("fill-opacity", 1);

    transitionSectorOverall.select("line")
        .attr("y1", -25)
        .attr("y2", +25);

    transitionSectorOverall.select("text")
        .attr("y", -31);

    transition.selectAll(".g-sector-company circle")
        .delay(function(d) { return d.x; })
        .attr("cx", function(d) { return d.x; })
        .attr("cy", function(d) { return d.y; });
  }

  function updateVoronoi(gVoronoi, x, y, height) {
    companyClip
        .attr("cx", x)
        .attr("cy", y);

    gVoronoi
        .style("display", null)
      .selectAll("path")
        .data(d3.geom.voronoi().x(x).y(y)(companies))
        .attr("d", function(d) { return "M" + d.join("L") + "Z"; })
        .datum(function(d) { return d.point; });
  }

  function mouseoverAnnotation(re) {
    var matches = sectorCompany.filter(function(d) { return re.test(d.name_ca) || re.test(d.alias); }).classed("g-active", true);
    if (d3.sum(matches, function(d) { return d.length; }) === 1) mouseover(matches.datum());
    else tip.style("display", "none");
  }

  function mouseover(d) {
    $('circle').attr('class', 'bolla');
	  if(d.name_ca_ca != 'TOTAL EMPRESES'){
      	setTimeout(function() {sectorCompany.filter(function(c) { return c === d; }).classed("g-active", true);},100);
	  }

    var dx, dy;
    if (currentView === "overall") dx = d.cx, dy = d.cy + y0(nameAll);
    else dx = d.x, dy = d.y + y(d.sector_ca);
    dy -= 19, dx += 50; // margin fudge factors
	adalt = dy+100;
    tip.style("display", null)
		//.style("top", "230px")
        .style("left", "800px")
        .style("top", dy+100  + "px");
        /*.style("left", dx + "px");*/

    tip.select(".g-tip-title")
        .text(d.alias || ''+d.name_ca.replace('$$$',','));
	
	tip.select(".g-tip-title1")
        .text('Sector: '+d.sector_ca);

    tipMetric.select(".g-tip-metric-value").text(function(name) {
      switch (name) {
        case "rate": return d.valor.replace('.',',')+'%';
        case "taxes":  if(d.sector_ca =='Rendibilitat financera' || d.sector_ca =='Rendibilitat econòmica' || d.sector_ca =='Cost financer' ||  d.sector_ca =='Marge' ||  d.sector_ca =='Inversió'){return d.valor.replace('.',',')+'%'; }else{if(d.sector_ca =='Productivitat del treball'){return addCommas(d.valor).replace(',','.')+' euros';} else if(d.sector_ca =='Productivitat del capital'){return addCommas(d.valor).replace('.',',')+' euros';}else{return d.valor.replace('.',',');}};
        case "earnings": return d.valor+'%';
      }
    });
	tipMetric.select(".g-tip-metric-name").text(function(name) {
		console.log(d.sector_ca);
      switch (name) {
        case "rate": return d.sector_ca;
        case "taxes": if(d.sector_ca=='Inversió'){return 'Taxa de renovació de l\'immobilitzat';}else{return d.sector_ca;};
        case "earnings": return d.sector_ca;
      }
    });
	
	tipMetric.select(".g-tip-metric-name2").text(function(name) {
      switch (name) {
        case "rate": return d.definicio_ca;
        case "taxes": return d.definicio_ca;
        case "earnings": return d.definicio_ca;
      }
    });
	
	tipMetric.select(".g-tip-metric-footer").html(function(name) {
        return '<a href="#openModal_'+d.identificador+'">Voleu revisar l\'evoluci&oacute; temporal d\'aquest indicador?</a>';
    });
  
  	var criteri=<?php echo $criteri; ?>;
    tipMetric.select(".g-tip-metric-footer2").html(function(name) {
		if(d.sector_ca=='Rendibilitat financera'){
			return '<a href="gestio_ca_2023.php?sector=<?php echo $sector; ?>&criteri=1">Voleu con&egrave;ixer el comportament dels seus principals determinants?</a>';
		}else if(d.sector_ca=='Rendibilitat econòmica' && criteri==0){
		
			return '<a href="gestio_ca_2023.php?sector=<?php echo $sector; ?>&criteri=2">Voleu con&egrave;ixer el comportament dels seus principals determinants?</a>';
		}else {
			return '<a href="gestio_ca_2023.php?sector=<?php echo $sector; ?>&criteri=0">Tornar</a>';
		}
        
    });
  }

  function mouseout() {
    tip.style("display", "none");
    sectorCompany.filter(".g-active").classed("g-active", false);
  }
});

function renderChartKey(g) {
  var formatPercent = d3.format(".0%"),
      formatNumber = d3.format(".0f");

  // A position encoding for the key only.
  var x = d3.scale.linear()
      .domain([0, .6])
      .range([0, 240]);

  var xAxis = d3.svg.axis()
      .scale(x)
      .orient("bottom")
      .tickSize(13)
      .tickValues(z.domain())
      .tickFormat(function(d) { return d === .5 ? formatPercent(d) : formatNumber(100 * d); });

  g.append("text")
      .attr("x", -15)
	  .attr("y", -24)
      .style("text-anchor", "end")
      .style("font", "bold 11px 'Raleway'")
	  .attr("style", "display:none")
      .text("TRAMS:");

  var gColor = g.append("g")
      .attr("class", "g-key-color")
	  .attr("style", "display:none")
      .attr("transform", "translate(140,-7)");

  gColor.selectAll("rect")
      .data(z.range().map(function(d, i) {
        return {
          x0: i ? x(z.domain()[i - 1]) : x.range()[0],
          x1: i < 4 ? x(z.domain()[i]) : x.range()[1],
          z: d
        };
      }))

	  
    /*.enter().append("rect")
      .attr("height", 8)
      .attr("x", function(d) { return d.x0; })
      .attr("width", function(d) { return d.x1 - d.x0; })
      .style("fill", function(d) { return d.z; });*/

  gColor.call(xAxis);

  var gColorText = g.append("text")
  .attr("style", "display:none")
      .attr("x", 140 - 6)
	  .attr("y", -24)
      .style("text-anchor", "end");
	  
  var gColorText2 = g.append("text")
  .attr("style", "display:none")
      .attr("x", 220 - 6)
	  .attr("y", -24)
      .style("text-anchor", "end");

  var gColorText3 = g.append("rect")
  .attr("style", "display:none")
      .attr("height", 8)
      .attr("x", 30)
	  .attr("y", -32)
      .attr("width", 20)
      .style("fill", "#ffa101");
	  
  var gColorText4 = g.append("rect")
  .attr("style", "display:none")
      .attr("height", 8)
      .attr("x", 160)
	  .attr("y", -32)
      .attr("width", 20)
      .style("fill", "#444444");

  /*gColorText.append("tspan")
      .style("font-weight", "bold")
      .text("Color");*/

  gColorText.append("tspan")
      .style("fill", "#444")
	  .attr("style", "display:none")
      .text(" Microempresas ");
	  
  gColorText2.append("tspan")
      .style("fill", "#444")
	  .attr("style", "display:none")
      .text(" OTRA ");

  var gSize = g.append("g")
      .attr("class", "g-key-size")
      .attr("transform", "translate(400,-30)");

  var gSizeInstance = gSize.selectAll("g")
      .data([1e10, 10e10, 50e10, 100e10])
    .enter().append("g")
      .attr("class", "g-sector");

  gSizeInstance.append("circle")
  .attr("style", "display:none")
      .attr("r", r);

  gSizeInstance.append("text")
      .attr("x", function(d) { return r(d) + 4; })
      .attr("dy", ".35em")
	  .attr("style", "display:none")
      .text(function(d) { });

  var gSizeX = 0;

  gSizeInstance.attr("transform", function() {
    var t = "translate(" + gSizeX + ",3)";
    gSizeX += this.getBBox().width + 15;
    return t;
  });

  var gSizeText = g.append("text")
  .attr("style", "display:none")
      .attr("x", 400 - 10)
	  .attr("y", -24)
      .style("text-anchor", "end");

  gSizeText.append("tspan")
  .attr("style", "display:none")
      .style("font-weight", "bold")
      .text("ESCALA (empreses): ");

 /* gSizeText.append("tspan")
      .style("fill", "#777")
      .text(" estoc: ");*/
}

function yAxisWrap(g) {
  g.selectAll(".tick text")
    .filter(function(d) { return /[ ]/.test(d) && this.getComputedTextLength() > margin.left - tickExtension - 10; })
      .attr("dy", null)
      .each(function(d) {
        d3.select(this).text(null).selectAll("tspan")
            .data(d.split(" "))
          .enter().append("tspan")
            .attr("x", this.getAttribute("x"))
            .attr("dy", function(d, i) { return (i * 1.35 - .35) + "em"; })
            .text(function(d) { return d; });
      });
}

function taxes(d) {
  return d.taxes;
}

function earnings(d) {
  return d.earnings;
}

function rate(taxes, earnings) {
  return earnings <= 0 ? NaN : taxes / earnings;
}

function type(d) {
  d.x = +d.x;
  d.y = +d.y;
  d.cx = +d.cx;
  d.cy = +d.cy;
  d.taxes *= 1e6;
  d.earnings *= 1e6;
  d.capitalization *= 1e6;
  return d;
}

var sectorNoteByName = {
  "Rendibilitat financera": "Sobre el retorn de la inversi&oacute;",
  "Rendibilitat econòmica": "Sobre la capitalizaci&oacute; de l'activitat",
  "Marge": "Sobre la determinaci&oacute; dels resultats",
  "Rotació": "Sobre el grau d'utilitzaci&oacute; dels actius",
  "Endeutament": "Sobre el control de riscs",
  "Liquiditat": "Sobre la capacitat de resposta financera a curt termini",
  "Solvència": "Sobre la possibilitat d'invertir en nous projectes",
  "Fons de maniobra": "Sobre la capacitat operativa a curt termini",
  "Palanquejament financer": "Sobre els condicionants financiers",
  "Productivitat del capital": "Sobre la capacitat productiva de l'actiu",
  "Cost financer": "Sobre la remuneraci&oacute; del capital",
  "Productivitat del treball": "Sobre l'aprofitament del talent",
  "Costs laborals unitaris": "Sobre la remuneraci&oacute; del factor treball",
  "Inversió": "Sobre la millora de la base productiva",
  "Cobertura d’interessos": "Sobre el pagament de les despeses financeres",
  "Ràtio de caixa": "Sobre l’estat de la tresoreria"
};
})()


$(document).ready(function() {
    // add the fancy box click handler here
    setTimeout(function() {
		$('#capa_superior').fadeOut("fast");
		
        $("#vista_tram").trigger('click');
    },1000);
	
	setTimeout(function() {
		
		$('#economica').fadeIn("slow");
       
    },1200);
	
	$('.close').click(function(){
		window.parent.parent.scrollTo(0,parseInt(adalt)+500);
	});
});

document.onreadystatechange = function () {
  var state = document.readyState
  if (state == 'complete') {
      setTimeout(function(){
		 $("#load").fadeOut("slow");
		 <?php if ($criteri==5) { ?>
 		$("#gestioempresaframe", window.parent.document).height(3900);
		<?php }else if ($criteri==6) {?>
			$("#gestioempresaframe", window.parent.document).height(2400);
		<?php }else {?>
			$("#gestioempresaframe", window.parent.document).height(1400);
		<?php } ?>
      },2000);
  }
}

/*document.addEventListener('DOMContentLoaded', function() {

    
setTimeout(autoClick(), 1500); 
	
}, false);	*/


</script>
<!--updated 2 -->
<!--[endif]-->
<!--pipeline: ee84b0191a75f5c652087293ab0efd4710e21f94 -->    </div><!--close main free form -->

</div><!--close .ledeStory -->
</div><!--close .columnGroup -->
</div><!--close #interactiveShell -->
</div><!--close #main -->

</div><!--close #page -->
</div><!--close #shell -->

<?php
if($sector==1){
	for($i=0;$i<$columnes;$i++){
		echo '<div id="openModal_'.$i.'" class="modalDialog">';
	
			echo '<div style="width:670px; "><a href="#close" title="Close" class="close">X</a><center><p style="color:#444; background:#fff; font-weight:bold; padding:10px; margin-bottom:10px">';
		
			if(($i%5)==0){
				echo "TOTAL EMPRESES";
			}else if(($i%5)==1){
				echo "MICROEMPRESA";
			}else if(($i%5)==2){
				echo "PETITA-EMPRESA";
			}else if(($i%5)==3){
				echo "MITJANA-EMPRESA";
			}else if(($i%5)==4){
				echo "GRAN-EMPRESA";
			}
			
		
		
		echo '</p></center>';
		
			
			echo '<div id="container_'.$i.'"></div>';
		
		echo '</div></div>';
	}
}elseif ($sector==2){
	for($i=0;$i<$columnes;$i++){
		echo '<div id="openModal_'.$i.'" class="modalDialog">';
	
			echo '<div style="width:670px"><a href="#close" title="Cerrar" class="close">X</a><center><p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px">';
		
			if(($i%18)==0){
				echo "TOTAL EMPRESES";
			}else if(($i%18)==1){
				echo "IND&Uacute;STRIA EXTRACTIVA";
			}else if(($i%18)==2){
				echo "IND&Uacute;STRIA MANUFACTURERA";
			}else if(($i%18)==3){
				echo "SUBMINISTRAMENT ENERG&Egrave;TIC";
			}else if(($i%18)==4){
				echo "SUBMINISTRAMENT D'AIGUA, SANEJAMENT I RECICLATGE";
			}else if(($i%18)==5){
				echo "CONSTRUCCI&Oacute;";
			}else if(($i%18)==6){
				echo "COMER&Ccedil; I REPARACIONS";
			}else if(($i%18)==7){
				echo "TRANSPORT I EMMAGATZAMAMENT";
			}else if(($i%18)==8){
				echo "ALLOTJAMENT I RESTAURACI&Oacute;";
			}else if(($i%18)==9){
				echo "INFORMACI&Oacute; I COMUNICACIONS";
			}else if(($i%18)==10){
				echo "ACTIVITATS FINANCERES I ASSEGURANCES";
			}else if(($i%18)==11){
				echo "ACTIVITATS IMMOBILI&Agrave;RIES";
			}else if(($i%18)==12){
				echo "ACTIVITATS PROFESSIONALS, CIENT&Iacute;FIQUES I T&Egrave;CNIQUES";
			}else if(($i%18)==13){
				echo "ACTIVITATS ADMINISTRATIVES I AUXILIARS";
			}else if(($i%18)==14){
				echo "EDUCACI&Oacute;";
			}else if(($i%18)==15){
				echo "SANITAT I SERVEIS SOCIALS";
			}else if(($i%18)==16){
				echo "ACTIVITATS ART&Iacute;STIQUES, RECREATIVES I D'ENTRETENIMENT";
			}else if(($i%18)==17){
				echo "ALTRES SERVEIS";
			}
			
		
		
		echo '</p></center>';
		
			
			echo '<div id="container_'.$i.'"></div>';
		
		echo '</div></div>';
	}
}elseif($sector==3){
	for($i=0;$i<$columnes;$i++){
		echo '<div id="openModal_'.$i.'" class="modalDialog">';
	
			echo '<div style="width:670px"><a href="#close" title="Close" class="close">X</a><center><p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px">';
		
			if(($i%5)==0){
				echo "TOTAL EMPRESES";
			}else if(($i%5)==1){
				echo "MALLORCA";
			}else if(($i%5)==2){
				echo "MENORCA";
			}else if(($i%5)==3){
				echo "EIVISSA";
			}else if(($i%5)==4){
				echo "FORMENTERA";
			}
			
		
		
		echo '</p></center>';
		
			
			echo '<div id="container_'.$i.'"></div>';
		
		echo '</div></div>';
	}
}
?>


 <!--<div style="position:absolute; top:573px; left:140px; width:20px; height:8px; background-color:#ffa101"></div>
 <div style="position:absolute; top:573px; left:300px; width:20px; height:8px; background-color:#444444"></div> 
  <div style="position:absolute; top:571px; left:170px; width:100px; font-family:Arial, Helvetica, sans-serif; font-size:11px ">Microempresas</div>
  <div style="position:absolute; top:571px; left:330px; width:100px; font-family:Arial, Helvetica, sans-serif; font-size:11px ">Otras</div>-->


</body>
</html>