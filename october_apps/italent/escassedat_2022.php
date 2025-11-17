<!DOCTYPE html>
<?php
if(!isset($_GET["ambit"])){
			$ambit='T';
			
		}else{
			$ambit = $_GET["ambit"];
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

require_once('../../config_impulsa/config_recursos_test.php');
/*$conexion = mysql_connect(DB_HOST, DB_USER, DB_PASSWORD);
mysql_select_db(DB_DATABASE);*/

function eliminar_accents($string) { 
	return str_replace( array('á','à','é','è','í','ï','ó','ò','ú','ü'), array('a','a','e','e','i','i','o','o','u','u'), $string); 
}

function cambiar_accents($string) { 
	return str_replace( array('&aacute;','&eacute;','&iacute;','&oacute;','&uacute;','&agrave;','&egrave;','&igrave;','&ograve;','&ugrave;','&iuml;','&uuml;','&Aacute;','&Eacute;','&Iacute;','&Oacute;','&Uacute;','&Aacute;','&Egrave;','&Igrave;','&Ograve;','&Ugrave;','&Iuml;','&Uuml;','&Ccedil;','&ccedil;','&Ntilde;','&ntilde;'), array('á','é','í','ó','ú','à','è','ì','ò','ù','ï','ü','Á','É','Í','Ó','Ú','À','È','Ì','Ò','Ù','Ï','Ü','Ç','ç','Ñ','ñ'), $string); 
}

$query = "SELECT Indicador,".$ambit."_2017,".$ambit."_2018,".$ambit."_2019,".$ambit."_2020,".$ambit."_2021 FROM taula_escassetat_2022";
$seleccio = $mysqli->query("SELECT Indicador,".$ambit."_2017,".$ambit."_2018,".$ambit."_2019,".$ambit."_2020,".$ambit."_2021 FROM taula_escassetat_2022");


$array_cat = array();

while($row_cat = mysqli_fetch_assoc($seleccio)){
  $array_cat[] = $row_cat;
  
}
$array_valors = array();
$array_valors[0] = $array_cat[0][$ambit.'_2017'];
$array_valors[1] = $array_cat[0][$ambit.'_2018'];
$array_valors[2] = $array_cat[0][$ambit.'_2019'];
$array_valors[3] = $array_cat[0][$ambit.'_2020'];
$array_valors[4] = $array_cat[0][$ambit.'_2021'];
$array_valors[5] = $array_cat[3][$ambit.'_2017'];
$array_valors[6] = $array_cat[3][$ambit.'_2018'];
$array_valors[7] = $array_cat[3][$ambit.'_2019'];
$array_valors[8] = $array_cat[3][$ambit.'_2020'];
$array_valors[9] = $array_cat[3][$ambit.'_2021'];

sort($array_valors);
//print_r($array_valors);




//$noms_ambits=array('Agricultura, ramaderia, silvicultura i pesca','Indústria de l’alimentació, el tèxtil, el cuiro, la fusta i el paper','Indústria extractiva, energètica, metal·lúrgica, química, fabricació de plàstics i cautxú, subministrament d’aigua i gestió de residus','Fabricació de maquinària, equipament elèctric i material de transport','Construcció','Comerç, reparacions i hoteleria','Transport, emmagatzematge, informació i comunicacions','Intermediació financera, assegurances, immobiliària, serveis professionals, científics, tècnics i administratius','Administració pública, educació i sanitat','Altres serveis','TOTAL SECTORES');
//$noms_ambits=array('Agricultura, ganader&iacute;a, silvicultura y pesca','Industria de la alimentación, textil, cuero, madera y papel','Industria extractiva, energ&eacute;tica, metal&uacute;rgica, qu&iacute;mica, fabricaci&oacute;n de pl&aacute;sticos y caucho, suministro de agua y gesti&oacute;n de residuos','Fabricaci&oacute;n de maquinaria, equipo el&eacute;ctrico y material de transporte','Construcci&oacute;n','Comercio, reparaciones y hosteler&iacute;a','Transporte, almacenaje, informaci&oacute;n y comunicaciones','Intermediaci&oacute;n financiera, seguros, inmobiliaria, servicios profesionales, cient&iacute;ficos, t&eacute;cnicos y administrativos','Administraci&oacute;n p&uacute;blica, educaci&oacute;n y sanidad','Otros servicios','TOTAL &Aacute;MBITOS');
?>
<html>
    <head>
        <title>Escassedat</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" />
        <script type="text/javascript">
			function show(id) {
				document.getElementById(id).style.visibility = "visible";
			  }
			function hide(id) {
				document.getElementById(id).style.visibility = "hidden";
			  }
			  
			function numberWithCommas(x) {
    			return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
			}
		
			function valueselect(sel) {
			  var value = sel.options[sel.selectedIndex].value;
			  window.location.href = "escassedat_2022.php?ambit="+value;
		   }
		</script>
        <script type="text/javascript" src="js/jquery-2.1.4.js"></script>
        <script src="//d3js.org/d3.v3.min.js"></script>
		<script src="js/d3.tip.v0.6.3.js"></script>
       
        <style>
	
	  body{
        font-family: Inter,Arial,sans-serif;
	  font-size:15px;
	  
	  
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
		  cursor: default;
		  fill-opacity: .9;
		  shape-rendering: crispEdges;
		}
		
		.node text {
		  pointer-events: none;
		  
		}
		
		.link {
		  fill: none;
		  'stroke: #000;
		  stroke-opacity: .5;
		}
		
		.link:hover {
		  stroke-opacity: .8;
		}
		  
	  a {
	  color:#fff;
	  text-decoration:none;
	  }
	  
	  a:hover{
	  text-decoration:underline;
	  
	  }
	
	  .selector {
		position:absolute;
		left:9px; 
		
		margin-top:0px; 
		border:0px dashed #ccc; 
		margin-right:10px; 
		width:1168px; 
		height:25px;
		top:7px;
		z-index:1000;
		padding-bottom:10px;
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
    top: 0px;
    right: 0;
    bottom: 0;
	width:100%;
	height:1040px;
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
    margin: 15% auto;
    padding: 5px 20px 13px 20px;
    border-radius: 0px;
    background: #fff;
	border:1px solid #999;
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
    background: #ccc;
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
	border:1px dashed #ccc;
    white-space:normal !important;
}

.highcharts-grid {
   display: none;
}

.highcharts-axis path{
display:none;
}

		#holder{
			overflow:hidden;
		}
		.concentric{
			
			border: 0px solid black;
		}

		.concentricchart path {
			stroke: #fff;
			fill:#fff;
			
			stroke-width: 1px;
			opacity:1;
		}

		.concentricchart text{
			font-size:12px;    
		}

		.legend_group circle{
			stroke: #cccccc;
			stroke-width: 1px;
			opacity:0.8;
		}
		.progress-radial {
		  position: relative;
		  display: block;
		  margin: auto;
		  
		
		}
		.progress-radial-track {
		  fill: none;
		}
		.progress-radial-bar {
		  fill: none;
		}
		.value{
		display:none
		}
		
		#navcontainer ul{
		position:absolute;
		left:940px;
		top:20px;
		margin: 0;
		padding: 0;
		list-style-type: none;
		text-align: center;
		}

		#navcontainer ul li { display: inline; }
		
		#navcontainer ul li a{
		text-decoration: none;
		padding: .2em 1em;
		color: #fff;
		background-color: #036;
		}
		
		#navcontainer ul li a:hover{
		color: #fff;
		background-color: #369;
		}
	.informacio_detall{
        width: 380px;
        top:100px;
        position: absolute;
        left: 745px;
        padding: 15px;
        box-shadow: 0px 0px 4px 4px #ccc;
        top 100px;
    }
	  </style>
<script type="text/javascript">



function comptador(valor){
	////////////BARRA PROGRÉS
                                                             
		  var drawProgress = function(percent){

			  if(isNaN(percent)) {
			
				return;
			
			  }
			
			  percent = parseFloat(percent);
			
			  // Alot of the code below is inspired by a project I came across
			
			  // online. I've saddly lost a reference to it. Do you know where
			
			  // this might have come from?
			
			  var bar = document.getElementsByClassName ('progress-radial-bar')[0]
			
			  , α = percent * 360
			
			  , π = Math.PI
			
			  , t = 90
			
			  , w = 153;
			
			  if(α >= 360) {
			
				α = 359.999;
			
			  }
			
			  var r = ( α * π / 180 )
			
			  , x = Math.sin( r ) * w
			
			  , y = Math.cos( r ) * - w
			
			  , mid = ( α > 180 ) ? 1 : 0 
			
			  , animBar = 'M 0 0 v -%@ A %@ %@ 1 '.replace(/%@/gi, w)
			
			  + mid + ' 1 '
			
			  + x + ' '
			
			  + y + ' z';
			
			  bar.setAttribute( 'd', animBar );
			
			  };
			
			
			
			  var max = 1.0;
			
			  var progress = 0.0;
			
			  drawProgress(progress);
			
			
			
			  var interval = window.setInterval(function () {
			
			  progress = progress + 0.01;
			
			  if(progress >= max) {
			
				window.clearInterval(interval);
			
			  }
			
			  drawProgress(progress);
			
			  // Set Progress Percentage
			
			
			
			  document.getElementById("mytext").textContent = parseFloat(progress * valor).toFixed(1).replace('.',',') + "%";
		
		  }, 30);
 
 
 ////////////FI BARRA PROGRÉS
}
	var valor_punt;
$(function () {
    $('#container').highcharts({
        chart: {
            zoomType: 'xy',
			style: {
				fontFamily: "Inter,Arial,sans-serif;"
			}
        },
		 credits: {
			enabled: false
		},
        colors: ['#cccccc', '#ffa101', '#444444'],
        
        title: {
            text: '  '
        },
        subtitle: {
            text: ' '
        },
        xAxis: [{
            categories: ['<?php echo round(($array_cat[0][$ambit.'_2017']/$array_cat[3][$ambit.'_2017'])*100)?>','<?php echo round(($array_cat[0][$ambit.'_2018']/$array_cat[3][$ambit.'_2018'])*100)?>','<?php echo round(($array_cat[0][$ambit.'_2019']/$array_cat[3][$ambit.'_2019'])*100)?>','<?php echo round(($array_cat[0][$ambit.'_2020']/$array_cat[3][$ambit.'_2020'])*100)?>', '<?php echo round(($array_cat[0][$ambit.'_2021']/$array_cat[3][$ambit.'_2021'])*100)?>'],
			labels: {
				enabled:false,
                format: '<span style="font-size:13px;">{value}</span>',
                style: {
                    color: Highcharts.getOptions().colors[1],
					cursor:'pointer'
					
                }
            },
        }],
        yAxis: [{ // Primary yAxis
            labels: {
                format: '{value}',
				enabled:false,
                style: {
                    color: Highcharts.getOptions().colors[1]
                }
            },
            min: <?php echo ($array_valors[0]-10000)?>,
            max: <?php echo $array_valors[9];?>,
            title: {
                text: 'Percent',
				enabled:false,
                style: {
                    color: Highcharts.getOptions().colors[1]
                }
            }
        }, { // Secondary yAxis
            title: {
                text: '',
                style: {
                    color: Highcharts.getOptions().colors[0]
                }
            },
            min: <?php echo ($array_valors[0]-10000)?>,
            max: <?php echo $array_valors[9];?>,
            labels: {
                format: '{value} %',
                style: {
                    color: Highcharts.getOptions().colors[0],
                    display:'none'
                }
            },
            opposite: true
        }],
        tooltip: {
            shared: true,
			enabled:false
        },
        legend: {
            align: 'left',
            layout: 'horizontal',
			verticalAlign:'top',
			itemStyle:{'font-weight':'lighter','font-size':'13px'},
            x: 10,
            y: 10
        },
        plotOptions: {
            column: {
                stacking: 'normal'
            }
        },
        series: [
            {
            name: 'Diferencial',
            type: 'column',
			categories: ['2017','2018','2019','2020', '2021'],
			point: {
                    events: {
                        click: function () {
							categories_array = ['2017','2018','2019','2020', '2021'];
							valors_array = ['<?php echo number_format(($array_cat[0][$ambit.'_2017']/$array_cat[3][$ambit.'_2017'])*100,1)?>',
											'<?php echo number_format(($array_cat[0][$ambit.'_2018']/$array_cat[3][$ambit.'_2018'])*100,1)?>',
											'<?php echo number_format(($array_cat[0][$ambit.'_2019']/$array_cat[3][$ambit.'_2019'])*100,1)?>',
											'<?php echo number_format(($array_cat[0][$ambit.'_2020']/$array_cat[3][$ambit.'_2020'])*100,1)?>', 
											'<?php echo number_format(($array_cat[0][$ambit.'_2021']/$array_cat[3][$ambit.'_2021'])*100,1)?>'];																							 
							$( "#any" ).html(categories_array[this.index]);
                            valor_punt=this.category;
                            $("#informacio").show("slow");
							//comptador(valor_punt);
							comptador(valors_array[this.index]);
							realizaProceso("<?php echo $ambit; ?>"+"_"+(categories_array[this.index]));
							$("#"+valor_punt).click();
                                                     
                        }
                    }
                },
            pointPadding: 0.41,
			showInLegend: false,
			cursor:'pointer',
            yAxis: 1,
            data: [<?php echo abs($array_cat[0][$ambit.'_2017']-$array_cat[3][$ambit.'_2017']).', '.abs($array_cat[0][$ambit.'_2018']-$array_cat[3][$ambit.'_2018']).', '.abs($array_cat[0][$ambit.'_2019']-$array_cat[3][$ambit.'_2019']).', '.abs($array_cat[0][$ambit.'_2020']-$array_cat[3][$ambit.'_2020']).', '.abs($array_cat[0][$ambit.'_2021']-$array_cat[3][$ambit.'_2021']); ?>],
            tooltip: {
                valueSuffix: ' %'
            }

        }, 
          {
            name: 'Barra blanca',
            type: 'column',
            pointPadding: 0.41,
			animation: false,
			showInLegend: false,
            yAxis: 1,
           tooltip: {
                valueSuffix: ' %'
            },
            data: [<?php
			if($array_cat[0][$ambit.'_2017']>$array_cat[3][$ambit.'_2017']){
			 	echo $array_cat[3][$ambit.'_2017'].', ';
			 }else{
			 		echo $array_cat[0][$ambit.'_2017'].', ';
			 }
			 if($array_cat[0][$ambit.'_2018']>$array_cat[3][$ambit.'_2018']){
			 	echo $array_cat[3][$ambit.'_2018'].', ';
			 }else{
			 		echo $array_cat[0][$ambit.'_2018'].', ';
			 }
			 if($array_cat[0][$ambit.'_2019']>$array_cat[3][$ambit.'_2019']){
			 	echo $array_cat[3][$ambit.'_2019'].', ';
			 }else{
			 		echo $array_cat[0][$ambit.'_2019'].', ';
			 }
			 if($array_cat[0][$ambit.'_2020']>$array_cat[3][$ambit.'_2020']){
			 	echo $array_cat[3][$ambit.'_2020'].', ';
			 }else{
			 		echo $array_cat[0][$ambit.'_2020'].', ';
			 }
			 if($array_cat[0][$ambit.'_2021']>$array_cat[3][$ambit.'_2021']){
			 	echo $array_cat[3][$ambit.'_2021'];
			 }else{
			 		echo $array_cat[0][$ambit.'_2021'];
			 }
			 ?>],
			color:'#ffffff'
        },
          {
            name: 'Oferta laboral',
            type: 'line',
			cursor:'pointer',
			animation: false,
            data: [<?php echo $array_cat[0][$ambit.'_2017'].', '.$array_cat[0][$ambit.'_2018'].', '.$array_cat[0][$ambit.'_2019'].', '.$array_cat[0][$ambit.'_2020'].', '.$array_cat[0][$ambit.'_2021']; ?>],
			categories: ['2017','2018','2019','2020', '2021'],
			point: {
                    events: {
                        click: function () {
							valor_punt=this.category;
                            //alert(valor_punt);
							$("#informacio").show("slow");
							comptador(valor_punt);
							categories_array = ['2017','2018','2019','2020', '2021'];
							$( "#any" ).html(categories_array[this.index]);
							realizaProceso("<?php echo $ambit; ?>"+"_"+(categories_array[this.index]));
							$("#"+valor_punt).click();
						
                        }
                    }
                },
			marker: {
                    symbol: 'url(//www.impulsabalears.org/images/bolla_taronja.png)',
					enabled:true
                },
            tooltip: {
                valueSuffix: '%'
            }
        },
          {
            name: 'Demanda laboral',
            type: 'line',
			cursor:'pointer',
			animation: false,
			categories: ['2017','2018','2019','2020', '2021'],
			point: {
                    events: {
                        click: function () {
							valor_punt=this.category;
                            $("#informacio").show("slow");
							comptador(valor_punt);
							categories_array = ['2017','2018','2019','2020', '2021'];
							$( "#any" ).html(categories_array[this.index]);
							
							realizaProceso("<?php echo $ambit; ?>"+"_"+(categories_array[this.index]));
		
							$("#"+valor_punt).click();
							
                        }
                    }
                },
            data: [<?php echo $array_cat[3][$ambit.'_2017'].', '.$array_cat[3][$ambit.'_2018'].', '.$array_cat[3][$ambit.'_2019'].', '.$array_cat[3][$ambit.'_2020'].', '.$array_cat[3][$ambit.'_2021']; ?>],
			marker: {
                    symbol: 'url(//www.impulsabalears.org/images/bolla_grisa.png)',
					enabled:true
                },
            tooltip: {
                valueSuffix: '%'
            }
        }]
    });

});

function realizaProceso(valorCaja1){
        var parametros = {
                "valorCaja1" : valorCaja1
        };
        $.ajax({
                data:  parametros,
                url:   'escassedat_ajax_2022.php',
                type:  'post',
                success:  function (response) {
					var parts=response.split('-')
			
                        $("#resultat0").html(numberWithCommas(parts[0]));
						$("#resultat1").html(numberWithCommas(parts[1]));
						$("#resultat2").html(numberWithCommas(parts[2]));
						$("#resultat3").html(numberWithCommas(parts[3]));
						$("#resultat4").html(numberWithCommas(parts[4]));
						$("#resultat5").html(numberWithCommas(parts[5]));
                }
        });
}

</script>



</head>
<body>
<!--<script src="../js/highcharts.js"></script>-->
<script src="//code.highcharts.com/highcharts.js"></script>
<script src="//code.highcharts.com/highcharts-more.js"></script>



  
<div style=" position:absolute; top:47px; height:30px; width:95.5%; vertical-align:middle; padding-top:11px; margin-left:1px; color:#fff; background-color:#444; font-weight:bold; font-size:16px;"><center>Oferta y demanda laboral</center></div>



        <table style="border:0px dashed #ccc;width:1140px; position:absolute; top:100px; font-family: Inter,Arial,sans-serif;">
          <tr>
          <td style="width:800px;">
          <div style="width: 720px; height:1px; position:absolute; left:10px; top:490px; background-color:#999; z-index:10 "></div>
          <div style="width: 720px; height:20px; position:absolute; left:20px; top:500px; background-color:transparent; z-index:10 ">
          <table style="width:100%; font-weight:bold; color:#999; font-family: Inter,Arial,sans-serif;">
          <tr>
          <td style="width:20%"><center>2017</center></td><td style="width:20%"><center>2018</center></td><td style="width:20%"><center>2019</center></td><td style="width:20%"><center>2020</center></td><td style="width:20%"><center>2021</center></td>
          </tr>
          </table>
          </div>
          <div id="container" style="width: 750px; height: 500px; position:absolute; left:10px; top:5px;"></div>
          </td>
          <td style="width:370">
              
          </td>
          </tr>
          
    	</table>
        <div style="display:none;" id="informacio" class="informacio_detall">
              		<div style=" padding:10px; color:#444; font-weight:bold; font-size:16px;">
                    	<center>Indicador de desajuste laboral &middot; <span id="any"></span></center>
                    </div>
                    <div id="grafic" style="width:100%; height:320px">
                    			<div id="holder">
                                            <!--<div style="position:absolute; top:24px; left:789px; z-index:-1; display:none" id="arc"></div>-->
                                            <div id="arc" class="concentric" data-width=320 data-height=320 data-thickness=20 style=" margin-top:-30px; margin-left:-17.5px"></div>
                                            <?php
												if($ambit=='M'){
													echo '<div id="cercle" class="concentric" data-role="concentric" data-width=320 data-height=320 data-thickness=20 style="margin-top:-308px"></div>';
												}else{
													echo '<div id="cercle" class="concentric" data-role="concentric" data-width=320 data-height=320 data-thickness=20 style="margin-top:0px"></div>';
												}
											?>
                                            
                                          
                                            <!--<div class="concentric" data-role="concentric" data-width=320 data-height=320 data-thickness=17></div>
                                            <div class="concentric" data-role="concentric" data-width=220 data-height=220 data-thickness=15></div>
                                            <div class="concentric" data-role="concentric" data-width=220 data-height=220 data-thickness=8></div>-->
                                        </div>
                                        <div id="navcontainer">	
                                        <ul class="botons" style="display:none">
                                            <li><a href="0" id="<?php echo round(($array_cat[0][$ambit.'_2017']/$array_cat[3][$ambit.'_2017'])*100)?>" title="0" name="<?php echo round(($array_cat[0][$ambit.'_2017']/$array_cat[3][$ambit.'_2017'])*100)?>">0</a></li>
                                            <li><a href="1" id="<?php echo round(($array_cat[0][$ambit.'_2018']/$array_cat[3][$ambit.'_2018'])*100)?>" title="1" name="<?php echo round(($array_cat[0][$ambit.'_2018']/$array_cat[3][$ambit.'_2018'])*100)?>">1</a></li>
                                            <li><a href="2" id="<?php echo round(($array_cat[0][$ambit.'_2019']/$array_cat[3][$ambit.'_2019'])*100)?>" title="2" name="<?php echo round(($array_cat[0][$ambit.'_2019']/$array_cat[3][$ambit.'_2019'])*100)?>">2</a></li>
                                            <li><a href="3" id="<?php echo round(($array_cat[0][$ambit.'_2020']/$array_cat[3][$ambit.'_2020'])*100)?>" title="3" name="<?php echo round(($array_cat[0][$ambit.'_2020']/$array_cat[3][$ambit.'_2020'])*100)?>">3</a></li>
                                            <li><a href="4" id="<?php echo round(($array_cat[0][$ambit.'_2021']/$array_cat[3][$ambit.'_2021'])*100)?>" title="4" name="<?php echo round(($array_cat[0][$ambit.'_2021']/$array_cat[3][$ambit.'_2021'])*100)?>">4</a></li>
                                            
                                        </ul>
                                        </div>
                                        
                                        <div style="position:absolute; left:40px; top:60px; z-index:-1;" id="comptador">
                                        <svg width="250px" height="200px">
                                        
                                        
                                          <g mask="url(#circle_mask)">
                                        
                                            <circle class="progress-radial-track" cx="150" cy="150" r="150" stroke-width="0" opacity="1"/>
                                        
                                            <path class="progress-radial-bar" transform="translate(150, 150)" 
                                        
                                                  d="M 0 0">
                                        
                                            </path>
                                        
                                          </g>
                                        
                                          <g style="font-family: Inter,Arial,sans-serif;font-size:40px; fill:black;"> 
                                        
                                            <text text-anchor="middle" title="32" id="mytext" x="150" y="165" style=" font-size:20px"> 10% </text> 
                                        
                                          </g>  
                                        
                                        </svg>   
                                        </div>
                                        
                                        <script type="text/javascript">
                                        
                                        
                                                $(document).ready(function() {
                                                            
													var svg = d3.select("#arc")
														.append("svg")
														.attr("width", 320)
														.attr("height", 320)
														.attr("fill", "#444")
														.style("padding-left","20px")
														.style("padding-top","10px")
														.append("g")
														.attr("transform", "translate(175,175)");
													
													var arc = d3.svg.arc()
														.innerRadius(108)
														.outerRadius(126)
														.startAngle(0)
														.endAngle(2 * Math.PI);
													
													svg.append("path")
														.attr("class", "arc")
														.attr("d", arc);
														
														///ARCS MODAL/////
														
														<?php
														
														for($i=0;$i<5;$i++){
															echo '
																var svg = d3.select("#arc'.$i.'")
																	.append("svg")
																	.attr("width", 320)
																	.attr("height", 320)
																	.attr("fill", "#444")
																	.style("padding-left","20px")
																	.style("padding-top","10px")
																	.append("g")
																	.attr("transform", "translate(175,175)");
																
																var arc = d3.svg.arc()
																	.innerRadius(91)
																	.outerRadius(109)
																	.startAngle(0)
																	.endAngle(2 * Math.PI);
																
																svg.append("path")
																	.attr("class", "arc'.$i.'")
																	.attr("d", arc);
															';
														}
														?>
														
														
														
														////////
													
                                            
                                                            
                                        
                                                    (function( $ ){
                                                        var methods = {
                                                            el: "",
                                                            init : function(options) {
                                                                var clone = jQuery.extend(true, {}, options["data"]);
                                                                var preparedData = methods.setData(clone);
                                                                
                                                                methods.el = this;			
                                                                methods.setup(preparedData, options["width"], options["height"]);
                                                            },
                                                            setup: function(data, w, h){
                                                                
                                                                var selector = methods.el["selector"];
                                                                
                                                                var padding = 70;
                                        
                                                                
                                                                var chart = d3.select(selector).append("svg:svg")
                                                                    .attr("class", "chart")
																	<?php
																	if($ambit=='M'){
																	
																	}else{
																		//echo '.style("margin-top", "310px")';
																	}
																	?>
																	
                                                                    .attr("width", w)
                                                                    .attr("height", h)
                                                                .append("svg:g")
                                                                    .attr("class", "concentricchart")
                                                                    .attr("transform", "translate("+((w/3)+padding)+","+h/4+")");
                                                                
                                                                methods.radius = Math.min(w, h) / 2;
                                                                    
                                                                var label_group = chart.append("svg:g")
                                                                    .attr("class", "label_group")
                                                                    .attr("transform", "translate("+((w/3)-15)+","+(-h/4)+")");
                                        
                                                                var legend_group = chart.append("svg:g")
                                                                    .attr("class", "legend_group")
                                                                    .attr("transform", "translate("+((w/3)-130)+","+((-h/4)-5)+")");
                                                                    
                                                                var value_group = chart.append("svg:g")
                                                                    .attr("class", "value_group")
                                                                    .attr("transform", "translate(0,"+(h/4)+")");
                                        						
                                                                var path_group = chart.append("svg:g")
                                                                    .attr("class", "path_group")
                                                                    .attr("transform", "translate(0,"+(h/4)+")");				
                                        
                                                                
                                                                this.generateArcs(selector, data);		
                                                            },
                                                            update: function(data){
                                                                var clone = jQuery.extend(true, {}, data);
                                        
                                                                var preparedData = methods.setData(clone);
                                                                
                                                                methods.el = this;
                                                                methods.animate(preparedData);			
                                                                methods.oldData = preparedData;
                                                            },
                                                            animate: function(data){
                                                                var that = this;
                                                                
                                                                var selector = methods.el["selector"];
                                                                
                                                                that.generateArcs(selector, data);
                                                            },	
                                                            setData: function(data){
                                                                    var diameter = 2 * Math.PI * this.radius;			
                                                                    var localData = new Array();
                                        
                                                                    var segmentValueSum = 0;
                                                                    $.each(data[0].segments, function( ri, va) {
                                                                        segmentValueSum+= va.value;
                                                                    });
                                                                    suma_segments = segmentValueSum;
                                                                    //alert(suma_segments);
                                                                    segmentValueSum = 200;//consistent total accross different data sets
                                        
                                                                    $.each(data[0].segments, function(ri, value) {
                                                                        var segmentValue = value.value;
                                        
                                                                        var fraction = segmentValue/segmentValueSum;
                                        
                                                                        var arcBatchLength = fraction*4*Math.PI;
                                                                        var arcPartition = arcBatchLength;		
                                        
                                                                        var startAngle = Math.PI/2;			
                                                                        var endAngle = startAngle + arcPartition; 
                                        
                                                                        data[0].segments[ri]["startAngle"] = startAngle;
                                                                        data[0].segments[ri]["endAngle"] = endAngle;
                                                                        data[0].segments[ri]["index"] = ri;
                                                                    });
                                        
                                                                    localData.push(data[0].segments);
                                        
                                                                    return localData[0];		
                                                            },
                                                            textOffset: 10,
                                                            generateArcs: function(selector, data){
                                                                var that = this;
                                                                
                                                                var chart = d3.select(selector);
                                        
                                                                //append previous value to it.			
                                                                $.each(data, function(index, value) {
                                                                    /*if(that.oldData[index] != undefined){
                                                                        data[index]["previousEndAngle"] = that.oldData[index].endAngle;
                                                                    }
                                                                    else{
                                                                        data[index]["previousEndAngle"] = 0;
                                                                    }*/
																	data[index]["previousEndAngle"] = 0;
                                                                });		
                                                                
                                                                var thickness = $(selector).data("thickness");
                                                                var ir = ($(selector).data("width")/3);
                                                                
                                                                
                                                                var path_group = d3.select(selector+ ' .path_group');
                                        
                                                                var arcpaths = path_group.selectAll("path")
                                                                    .data(data);
                                                                    
                                                                arcpaths.enter().append("svg:path")
                                                                    .attr("class", function(d, i){
                                                                        return d.machineType;
                                                                    })	
                                                                    
                                                                    /*.style("fill", function(d, i){
                                                                        return d.color;
                                                                    })*/
                                                                    .transition()
                                                                    .ease("linear")
                                                                    .duration(3000)
                                                                    .attrTween("d", function(d){
                                                                         return that.arcTween(d, thickness, ir);
                                                                    });		 
                                        
                                                                arcpaths.transition()
                                                                    .ease("linear")
                                                                    .style("fill", function(d, i){
                                                                        if(d.value<100){
                                                                            return "#ffa101";
                                                                        }else{
                                                                            return "#ffa101";
                                                                        }
                                                                    })
                                                                    /*.style("fill", function(d, i){
                                                                        return d.color;
                                                                    })*/
                                                                    .duration(3000)
                                                                    .attrTween("d", function(d){
                                                                         return that.arcTween(d, thickness, ir);
                                                                    });		 
                                        
                                                                arcpaths.exit().transition()
                                                                    .ease("linear")
                                                                    .duration(0)
                                                                    .attrTween("d", function(d){
                                                                         return that.arcTween(d, thickness, ir);
                                                                    })	 
                                                                    .remove();
                                        
                                                                //draw labels		
                                                                that.drawLabels(chart, data, ir, thickness);
                                                                that.buildLegend(chart, data);
                                                            },
                                                            arcTween: function(b, thickness, ir){
                                                                var that = methods;
                                                                
                                                                var prev = JSON.parse(JSON.stringify(b));
                                                                prev.endAngle = b.previousEndAngle;
                                                                var i = d3.interpolate(prev, b);
                                        
                                                                return function(t) {
                                                                    return that.getArc(thickness, ir)(i(t));
                                                                };
                                                            },
                                                            drawLabels: function(chart, data, ir, thickness){
                                                                $(methods.el["selector"]+' .value_group').empty();
                                                                
                                                                var that = this;
                                                                
                                                                var reversedata = data.reverse();
                                                                var counts = data.length;
                                                                
                                                                var value_group = d3.select(methods.el["selector"]+ ' .value_group');
                                                            
                                                                valueLabels = value_group.selectAll("text.value").data(reversedata)
                                                                valueLabels.enter().append("svg:text")
                                                                    .attr("class", "value")
                                                                    .attr("transform", function(d) {       
                                                                        return "translate("+(that.getRadiusRing(ir, counts-1))+", 0)";
                                                                    })
                                                                    .attr("dx", function(d, i){
                                                                        return 20*i;            })
                                                                    .attr("dy", function(d, i){
                                                                        return -5;
                                                                    })
                                                                    .attr("text-anchor", function(d){
                                                                        return "start";
                                                                    }).text(function(d){
                                                                        return d.value;
                                                                    });
                                        
                                                                valueLabels
                                                                    .transition()
                                                                    .duration(300)
                                                                    .attrTween("d", function(d){
                                                                        return that.arcTween(d, thickness, ir);
                                                                    })
                                                                
                                                                valueLabels
                                                                    .exit()
                                                                    .remove();		
                                                            },
                                                            buildLegend: function(chart, data){
                                                                console.log("build legend");
                                                                $(methods.el["selector"]+' .label_group').empty();
                                                                $(methods.el["selector"]+' .legend_group').empty();
                                        
                                        
                                                                var label_group = d3.select(methods.el["selector"]+ ' .label_group');
                                                                        
                                                                //draw labels						
                                                                labels = label_group.selectAll("text.labels")
                                                                    .data(data.reverse());            
                                        
                                                                labels.enter().append("svg:text")
                                                                    .attr("class", "labels")
                                                                    .attr("dy", function(d, i){
                                                                        return 19*i
                                                                    })
                                                                    .attr("text-anchor", function(d){
                                                                        return "start";
                                                                    })
                                                                    .style("display","none")
                                                                    .text(function(d){
                                                                        return d.label;
                                                                    });
                                        
                                                                labels.exit().remove();
                                        
                                                                var legend_group = d3.select(methods.el["selector"]+ ' .legend_group');
                                                                
                                                                legend = legend_group.selectAll("circle").data(data);
                                        
                                                                legend.enter().append("svg:circle")
                                                                    .attr("cx", 100)
                                                                    .attr("cy", function(d, i){
                                                                        return 19*i
                                                                    })
                                                                    .attr("r", 7)   
                                                                    .attr("width", 18)
                                                                    .attr("height", 18)
                                                                    .style("display","none")
                                                                    .style("fill", function(d){
                                                                        return d.color;
                                                                    });
                                                                
                                                                legend.exit().remove();
                                                            },
                                                            getRadiusRing: function(ir, i){
                                                                return ir-(i*20);				
                                                            },
                                                            getArc: function(thickness, ir){
                                                                var that = this;
                                        
                                                                var arc = d3.svg.arc()
                                                                    .innerRadius(function(d){
                                                                        return that.getRadiusRing(ir, d.index);						
                                                                    })
                                                                    .outerRadius(function(d){
                                                                        return that.getRadiusRing(ir+thickness, d.index);	
                                                                    })
                                                                    .startAngle(function(d, i){
                                                                        return d.startAngle;
                                                                    })
                                                                    .endAngle(function(d, i){
                                                                        return d.endAngle;
                                                                    });
                                                                return arc;
                                                            },
                                                            radius: 100,
                                                            oldData: ""
                                                        };
                                        
                                                        $.fn.concentric = function(methodOrOptions) {
                                                            if ( methods[methodOrOptions] ) {
                                                                return methods[ methodOrOptions ].apply( this, Array.prototype.slice.call( arguments, 1 ));
                                                            } else if ( typeof methodOrOptions === 'object' || ! methodOrOptions ) {
                                                                // Default to "init"
                                                                return methods.init.apply( this, arguments );
                                                            } else {
                                                                $.error( 'Method ' +  methodOrOptions + ' does not exist' );
                                                            }    
                                                        };
                                        
                                                    })(jQuery);
                                                
                                                
                                                
                                                
                                                    var dataCharts = [
                                                        {
                                                            "data": [
                                                                {
                                                                    <?php $total_2017 = round(($array_cat[0][$ambit.'_2017']/$array_cat[3][$ambit.'_2017'])*100); 
																			$resta_2017 = bcmod(round(($array_cat[0][$ambit.'_2017']/$array_cat[3][$ambit.'_2017'])*100),100); 
																			$quocient_2017 = ($total_2017-$resta_2017)/100; 
																			
																	?>												
																	"segments": [
                                                                        /*{
                                                                            "label": "Turkey",
                                                                            "value": 100,
                                                                            "color": "red"
                                                                        }*/		
																		<?php 
																			for($i=0;$i<$quocient_2017;$i++){
																				echo '{
																						"label": "Turkey",
																						"value": 100,
																						"color": "red"
																					  },';
																			}
																				echo '{
																						"label": "Turkey",
																						"value": '.$resta_2017.',
																						"color": "red"
																					  }';
																		?>
																							
                                                                    ]
                                                                }
                                                            ]
                                                        },
                                                        {
                                                            "data": [
                                                                {
                                                                    <?php $total_2018 = round(($array_cat[0][$ambit.'_2018']/$array_cat[3][$ambit.'_2018'])*100); 
																			$resta_2018 = bcmod(round(($array_cat[0][$ambit.'_2018']/$array_cat[3][$ambit.'_2018'])*100),100); 
																			$quocient_2018 = ($total_2018-$resta_2018)/100; 
																			
																	?>												
																	"segments": [
                                                                        /*{
                                                                            "label": "Turkey",
                                                                            "value": 100,
                                                                            "color": "red"
                                                                        }*/		
																		<?php 
																			for($i=0;$i<$quocient_2018;$i++){
																				echo '{
																						"label": "Turkey",
																						"value": 100,
																						"color": "red"
																					  },';
																			}
																				echo '{
																						"label": "Turkey",
																						"value": '.$resta_2018.',
																						"color": "red"
																					  }';
																		?>
																							
                                                                    ]
                                                                }
                                                            ]
                                                        },
                                                        {
                                                            "data": [
                                                                 {
                                                                    <?php $total_2019 = round(($array_cat[0][$ambit.'_2019']/$array_cat[3][$ambit.'_2019'])*100); 
																			$resta_2019 = bcmod(round(($array_cat[0][$ambit.'_2019']/$array_cat[3][$ambit.'_2019'])*100),100); 
																			$quocient_2019 = ($total_2019-$resta_2019)/100; 
																			
																	?>												
																	"segments": [
                                                                        /*{
                                                                            "label": "Turkey",
                                                                            "value": 100,
                                                                            "color": "red"
                                                                        }*/		
																		<?php 
																			for($i=0;$i<$quocient_2019;$i++){
																				echo '{
																						"label": "Turkey",
																						"value": 100,
																						"color": "red"
																					  },';
																			}
																				echo '{
																						"label": "Turkey",
																						"value": '.$resta_2019.',
																						"color": "red"
																					  }';
																		?>
																							
                                                                    ]
                                                                }
                                                            ]
                                                        },
														{
                                                            "data": [
                                                                {
                                                                    <?php $total_2020 = round(($array_cat[0][$ambit.'_2020']/$array_cat[3][$ambit.'_2020'])*100); 
																			$resta_2020 = bcmod(round(($array_cat[0][$ambit.'_2020']/$array_cat[3][$ambit.'_2020'])*100),100); 
																			$quocient_2020 = ($total_2020-$resta_2020)/100; 
																			
																	?>												
																	"segments": [
                                                                        /*{
                                                                            "label": "Turkey",
                                                                            "value": 100,
                                                                            "color": "red"
                                                                        }*/		
																		<?php 
																			for($i=0;$i<$quocient_2020;$i++){
																				echo '{
																						"label": "Turkey",
																						"value": 100,
																						"color": "red"
																					  },';
																			}
																				echo '{
																						"label": "Turkey",
																						"value": '.$resta_2020.',
																						"color": "red"
																					  }';
																		?>
																							
                                                                    ]
                                                                }
                                                            ]
                                                        },
														{
                                                            "data": [
                                                                {
                                                                    <?php $total_2021 = round(($array_cat[0][$ambit.'_2021']/$array_cat[3][$ambit.'_2021'])*100); 
																			$resta_2021 = bcmod(round(($array_cat[0][$ambit.'_2021']/$array_cat[3][$ambit.'_2021'])*100),100); 
																			$quocient_2021 = ($total_2021-$resta_2021)/100; 
																			
																	?>												
																	"segments": [
                                                                        /*{
                                                                            "label": "Turkey",
                                                                            "value": 100,
                                                                            "color": "red"
                                                                        }*/		
																		<?php 
																			for($i=0;$i<$quocient_2021;$i++){
																				echo '{
																						"label": "Turkey",
																						"value": 100,
																						"color": "red"
																					  },';
																			}
																				echo '{
																						"label": "Turkey",
																						"value": '.$resta_2021.',
																						"color": "red"
																					  }';
																		?>
																							
                                                                    ]
                                                                }
                                                            ]
                                                        }         
                                                    ];
                                                    
                                                    var clone = jQuery.extend(true, {}, dataCharts);
                                        
                                                        //__invoke concentric
                                                        $('[data-role="concentric"]').each(function(index) {
                                                            var selector = "concetric"+index;
                                                            
                                                            $(this).attr("id", selector);
                                                            
                                                            var options = {
                                                                data: clone[0].data,
                                                                width: $(this).data("width"),
                                                                height: $(this).data("height")
                                                            }
                                                     
                                                            $("#"+selector).concentric(options);
                                                        });
														
														
														
													
                                                    
                                                    
                                                    $(".botons a").on( "click", function(e) {
                                                        e.preventDefault();
                                        				
                                                        var clone = jQuery.extend(true, {}, dataCharts);
                                        
                                                        var min = 0;
                                                        var max = 5;
                                                        
                                                        var src = $(this).attr("href");
                                                        
                                                    
                                                        //__invoke concentric
                                                        $('[data-role="concentric"]').each(function(index) {
                                                            pos = Math.floor(Math.random() * (max - min + 1)) + min;
                                                            console.log("id", $(this).attr("id"));
                                                            $("#"+$(this).attr("id")).concentric('update', clone[src].data);
                                                            $('#holder').css('display','block');
                                                            $('#comptador').css('display','block');
                                                            if(suma_segments >100){
                                                                $('#arc').css('display','none');
                                                            }else{
                                                                $('#arc').css('display','block');
                                                            }
                                                             
                                                             ////////////BARRA PROGRÉS
                                                             	//comptador(src);
                                                             ////////////FI BARRA PROGRÉS
                                                        });
                                        
                                                    });	
													
													$('[data-role="concentric2"]').each(function(index) {
                                                            var selector = "concentric"+index;
                                                            
                                                            $(this).attr("id", selector);
                                                            
                                                            var options = {
                                                                data: clone[index].data,
                                                                width: $(this).data("width")+2,
                                                                height: $(this).data("height")
                                                            }
                                                  
                                                            $("#"+selector).concentric(options);
															
                                                        });
													
                                        
                                        });
								            </script>
                    </div>
                    
                    <div style=" padding:15px; color:#444; font-weight:bold; text-align:center;">
                    	<center>Oferta laboral</center>
                    </div>
                    
                    <div style="width:96%; background-color:#fff; padding:5px; border-bottom:1px solid #444; float:left;">
                    	<span style="float:left; color:#ffa101">Total</span>
                  		<span style="float:right;" id="resultat0">
                    	
                        </span>
                    </div>
                    <div style="width:96%; background-color:#fff; padding:5px; border-bottom:1px solid #444; float:left;">
                    	<span style="float:left; color:#ffa101">&bull; Ocupados</span>
                  		<span style="float:right;" id="resultat1">
                    	
                        </span>
                    </div>
                    <div style="width:96%; background-color:#fff; padding:5px; float:left; margin-bottom:20px;">
                    	<span style="float:left; color:#ffa101">&bull; Parados</span>
                  		<span style="float:right;" id="resultat2">
                    	
                        </span>
                    </div>
                    
                    <div style=" padding:15px; margin-top:10px; color:#444; font-weight:bold; text-align:center;">
                    	<span style=" text-align:center; color:#444"><center>Demanda laboral</center></span>
                  		
                    </div>
                    
                    
                    
                    <div style="width:96%; background-color:#fff; padding:5px; border-bottom:1px solid #444; float:left;">
                    	<span style="float:left; color:#ffa101">Total</span>
                  		<span style="float:right;" id="resultat3">
                    	
                        </span>
                    </div>
                    <div style="width:96%; background-color:#fff; padding:5px; border-bottom:1px solid #444; float:left;">
                    	<span style="float:left; color:#ffa101">&bull; Ocupados</span>
                  		<span style="float:right;" id="resultat4">
                    	
                        </span>
                    </div>
                    <div style="width:96%; background-color:#fff; padding:5px; float:left;">
                    	<span style="float:left; color:#ffa101">&bull; Vacantes</span>
                  		<span style="float:right;" id="resultat5">
                    	
                        </span>
                    </div>
                    <div style=" background-color:#444; padding:10px; float:left;">
                    	<span style="float:left; color:#fff"><a href="#openModal">&iquest;Quieres revisar la evoluci&oacute;n temporal del indicador de desajuste laboral para este segmento profesional?</a></span>
                  		
                    </div>
                    
                    <!--<div style=" background-color:#444; padding:10px; float:left; margin-top:2px">
                    	<span style="float:left; color:#fff"><a href="//impulsabalears.org/index.php/recursos/i-herramientas/i-talento/mapas-interactivos" target="_parent">&iquest;Quieres situar Balears en el &aacute;mbito nacional y europeo?</a></span>
                  		
                    </div>-->
                   
              </div>

           
<div class="selector"> 
<?php //echo $query;?> 
            <form id="form1" name="form1" style="margin:10px;">Segmentos profesionales:  
                <select id="enterprisebox" onChange="javascript:valueselect(this)" style="width:280px; font-family: Inter,Arial,sans-serif;" >
                    <option id="cap" disabled>Selecciona uno </option>
                    <?php
                        
                            echo "<option value='T' "; if($ambit=='T'){echo"selected";}; echo">TOTAL SEGMENTOS</option>";
							echo "<option value='B' "; if($ambit=='B'){echo"selected";}; echo">Bajo</option>";
							echo "<option value='M' "; if($ambit=='M'){echo"selected";}; echo">Medio</option>";
							echo "<option value='A' "; if($ambit=='A'){echo"selected";}; echo">Alto</option>";
                        
                    ?>
                    
                </select>
            </form>
</div>


    



<?php


	echo '<div id="openModal" class="modalDialog">';
	
	
		echo '<div style="width:1150px; height:400px; margin-left:0px"><a href="#close" title="Close" class="close">X</a><center><p style="color:#444; padding:10px; margin-bottom:10px; width:1120px; font-family: Inter,Arial,sans-serif; font-weight:bold; text-align:center;    ">';
	
	
	
		if($ambit=='T'){
			echo "TOTAL SEGMENTOS PROFESIONALES";
		}else if($ambit=='B'){
			echo "Segmento profesional bajo";
		}else if($ambit=='M'){
			echo "Segmento profesional medio";
		}else if($ambit=='A'){
			echo "Segmento profesional alto";
		}
	
	
	echo '</p></center>';
		
		echo '<div id="holder" style=" position:relative; left: -10px; top:30px">';
		if(round(($array_cat[0][$ambit.'_2017']/$array_cat[3][$ambit.'_2017'])*100)<100){
		echo '<div style="position: absolute; top:0px; left:-60px; margin-top:-63px" id="arc0"></div>';
		}
		if(round(($array_cat[0][$ambit.'_2018']/$array_cat[3][$ambit.'_2018'])*100)<100){
		echo '<div style="position: absolute; top:0px; left:166px; margin-top:-62px" id="arc1"></div>';
		}
		if(round(($array_cat[0][$ambit.'_2019']/$array_cat[3][$ambit.'_2019'])*100)<100){
		echo '<div style="position: absolute; top:0px; left:393px; margin-top:-61px" id="arc2"></div>';
		}
		if(round(($array_cat[0][$ambit.'_2020']/$array_cat[3][$ambit.'_2020'])*100)<100){
		echo '<div style="position: absolute; top:0px; left:620px; margin-top:-60px" id="arc3"></div>';
		}
		if(round(($array_cat[0][$ambit.'_2021']/$array_cat[3][$ambit.'_2021'])*100)<100){
		echo '<div style="position: absolute; top:0px; left:845px; margin-top:-57px" id="arc4"></div>';
		}
		
		echo '<div class="concentric2" data-role="concentric2" data-width=270 data-height=240 data-thickness=20 style="position: relative; top:2px; left:-85px"><span id="cercle0" style=" position:relative; top:-120px; left:195px; font-size:20px; font-family: Inter,Arial,sans-serif;">'.number_format(($array_cat[0][$ambit.'_2017']/$array_cat[3][$ambit.'_2017'])*100,1,',','.').'%</span></div>
		<div class="concentric2" data-role="concentric2" data-width=270 data-height=240 data-thickness=20 style="position: relative; top:-241px; left:142px"><span id="cercle1" style=" position:relative; top:-120px; left:195px; font-size:20px; font-family: Inter,Arial,sans-serif;">'.number_format(($array_cat[0][$ambit.'_2018']/$array_cat[3][$ambit.'_2018'])*100,1,',','.').'%</span></div>
		<div class="concentric2" data-role="concentric2" data-width=270 data-height=240 data-thickness=20 style="position: relative; top:-486px; left:372px"><span id="cercle2" style=" position:relative; top:-120px; left:185px; font-size:20px; font-family: Inter,Arial,sans-serif;">'.number_format(($array_cat[0][$ambit.'_2019']/$array_cat[3][$ambit.'_2019'])*100,1,',','.').'%</span></div>
		<div class="concentric2" data-role="concentric2" data-width=270 data-height=240 data-thickness=20 style="position: relative; top:-730px; left:595px"><span id="cercle3" style=" position:relative; top:-120px; left:195px; font-size:20px; font-family: Inter,Arial,sans-serif;">'.number_format(($array_cat[0][$ambit.'_2020']/$array_cat[3][$ambit.'_2020'])*100,1,',','.').'%</span></div>
		<div class="concentric2" data-role="concentric2" data-width=270 data-height=240 data-thickness=20 style="position: relative; top:-972px; left:820px"><span id="cercle4" style=" position:relative; top:-120px; left:195px; font-size:20px; font-family: Inter,Arial,sans-serif;">'.number_format(($array_cat[0][$ambit.'_2021']/$array_cat[3][$ambit.'_2021'])*100,1,',','.').'%</span></div>
		
	<center><div style="height:1px; background:#999; width:1140px; position:relative; top:-970px; left:0px; z-index:100"></div></center>
	
	<center><div style="height:0px; background:#444; width:1140px; position:relative; top:-950px; left:0px; z-index:100"><table style="width:100%;font-weight:bold; color:#999; font-family: Inter,Arial,sans-serif;">
          <tr>
          <td style="width:20%"><center>2017</center></td><td style="width:20%"><center>2018</center></td><td style="width:20%"><center>2019</center></td><td style="width:20%"><center>2020</center></td><td style="width:20%"><center>2021</center></td>
          </tr>
          </table></div></center>
									
      </div>
	  
	 
	  
	  ';
	
	
	echo '</div>
	
	 
	 
	 </div>';


?>

  </body>
</html>