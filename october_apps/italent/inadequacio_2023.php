<!DOCTYPE html>
<?php
if(!isset($_GET["ambit"])){
			$ambit=10;
			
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
	
	

$atribut=$_GET["atribut"];



require_once('../../config_impulsa/config_recursos.php');
/*$conexion = mysql_connect(DB_HOST, DB_USER, DB_PASSWORD);
mysql_select_db(DB_DATABASE);*/

function eliminar_accents($string) { 
	return str_replace( array('á','à','é','è','í','ï','ó','ò','ú','ü'), array('a','a','e','e','i','i','o','o','u','u'), $string); 
}

function cambiar_accents($string) { 
	return str_replace( array('&aacute;','&eacute;','&iacute;','&oacute;','&uacute;','&agrave;','&egrave;','&igrave;','&ograve;','&ugrave;','&iuml;','&uuml;','&Aacute;','&Eacute;','&Iacute;','&Oacute;','&Uacute;','&Aacute;','&Egrave;','&Igrave;','&Ograve;','&Ugrave;','&Iuml;','&Uuml;','&Ccedil;','&ccedil;','&Ntilde;','&ntilde;'), array('á','é','í','ó','ú','à','è','ì','ò','ù','ï','ü','Á','É','Í','Ó','Ú','À','È','Ì','Ò','Ù','Ï','Ü','Ç','ç','Ñ','ñ'), $string); 
}

$seleccio = $mysqli->query("SELECT Nom_Oferta, Nom_demanda, OB_".$ambit.", OM_".$ambit.", OA_".$ambit.", TOTAL_D_".$ambit.", TOTAL_O_".$ambit.", B_".$ambit.", M_".$ambit.", A_".$ambit." FROM taula_inadequacio_2023 ORDER BY id");

$array_cat = array();

while($row_cat = mysqli_fetch_assoc($seleccio)){
  $array_cat[] = $row_cat;
  
}



//print_r($array_cat);
//$noms_ambits=array('Agricultura, ramaderia, silvicultura i pesca','Indústria de l’alimentació, el tèxtil, el cuiro, la fusta i el paper','Indústria extractiva, energètica, metal·lúrgica, química, fabricació de plàstics i cautxú, subministrament d’aigua i gestió de residus','Fabricació de maquinària, equipament elèctric i material de transport','Construcció','Comerç, reparacions i hoteleria','Transport, emmagatzematge, informació i comunicacions','Intermediació financera, assegurances, immobiliària, serveis professionals, científics, tècnics i administratius','Administració pública, educació i sanitat','Altres serveis','TOTAL SECTORES');
$noms_ambits=array('Agricultura, ganader&iacute;a, silvicultura y pesca','Industria de la alimentación, textil, cuero, madera y papel','Industria extractiva, energ&eacute;tica, metal&uacute;rgica, qu&iacute;mica, fabricaci&oacute;n de pl&aacute;sticos y caucho, suministro de agua y gesti&oacute;n de residuos','Fabricaci&oacute;n de maquinaria, equipo el&eacute;ctrico y material de transporte','Construcci&oacute;n','Comercio, reparaciones y hosteler&iacute;a','Transporte, almacenaje, informaci&oacute;n y comunicaciones','Intermediaci&oacute;n financiera, seguros, inmobiliaria, servicios profesionales, cient&iacute;ficos, t&eacute;cnicos y administrativos','Administraci&oacute;n p&uacute;blica, educaci&oacute;n y sanidad','Otros servicios','TOTAL &Aacute;MBITOS DE ACTIVIDAD');
?>
<html>
    <head>
        <title>i|talent</title>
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
    			return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			}
		
			function valueselect(sel) {
			  var value = sel.options[sel.selectedIndex].value;
			  window.location.href = "inadequacio_2023.php?ambit="+value+"&atribut=";
		   }

           function openChart(enllas) {
           // console.log(chart_talent);
            var hc = "#container_"+enllas;
            /*var chart = $(hc).highcharts().redraw();
            console.log(chart);
            chart.redraw();*/
            document.location.href="#openModal_"+enllas;
            if (enllas=="10_sector") document.location.reload();

           }

		</script>
        <script type="text/javascript" src="js/jquery-2.1.4.js"></script>
        <script src="//d3js.org/d3.v3.min.js"></script>
		<script src="js/d3.tip.v0.6.3.js"></script>
        <script src="js/sankey.js"></script>
        <style>
	
	  body{
	  font-family: Inter,Arial,sans-serif;
	  font-size:13px;
	  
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
		border:0px solid #ccc; 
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
      border: 1px solid #999;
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
    height:24px;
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
	border:1px solid #ccc;
    white-space:normal !important;
}

table{
    border-spacing:0px;
}

table tbody > tr:last-child > td {
  border-bottom: 0px solid #fff !important;
}

	  </style>
    </head>
<body>

<script src="../js/highcharts.js"></script>
<script src="../js/modules/heatmap.js"></script>
<script src="../js/modules/treemap.js"></script>
<div style=" position:absolute; top:47px; height:30px; width:1168px; border:0px solid #ccc; vertical-align:middle; padding-top:11px; margin-left:1px; background-color:#444; color:#fff; font-weight:bold; font-size:16px;"><center>Estructura de cualificaciones</center></div>
<!--<div style=" position:absolute; top:45px; height:<?php if(empty($atribut)){echo '720px';}else{echo '776px';} ?>; width:1173px; border:1px solid #ccc; vertical-align:middle; padding-top:11px; margin-left:-2px;"><center></center></div>-->
<?php
if(empty($atribut)){
	echo '<div style=" position:absolute; top:87px; height:20px; width:1168px; border-bottom:0px solid #ffa101; vertical-align:middle; padding-top:7px; margin-left:1px;"><center>Oferta de cualificaciones (seg&uacute;n nivel formativo)</center></div>
          <div style=" position:absolute; top:617px; height:20px; width:1168px; border-top:0px solid #ffa101; vertical-align:middle; padding-top:7px; margin-left:1px;"><center>Demanda de cualificaciones (seg&uacute;n categor&iacute;a profesional)</center></div>';
}else if($atribut=="sexe" || $atribut=="jornada"){
	echo '<div style=" position:absolute; top:117px; height:20px; width:580px; border-bottom:0px solid #444; vertical-align:middle; padding-top:7px; margin-left:1px;"><center>Oferta de cualificaciones (seg&uacute;n nivel formativo)</center></div>
	      <div style=" position:absolute; top:117px; height:20px; width:580px; left:597px; border-bottom:0px solid #444; vertical-align:middle; padding-top:7px; margin-left:1px;"><center>Oferta de cualificaciones (seg&uacute;n nivel formativo)</center></div>
          <div style=" position:absolute; top:647px; height:20px; width:580px; border-top:0px solid #ffa101; vertical-align:middle; padding-top:7px; margin-left:1px;"><center>Demanda de cualificaciones (seg&uacute;n categor&iacute;a profesional)</center></div>
		  <div style=" position:absolute; top:647px; height:20px; width:580px; left:597px; border-top:0px solid #ffa101; vertical-align:middle; padding-top:7px; margin-left:1px;"><center>Demanda de cualificaciones (seg&uacute;n categor&iacute;a profesional)</center></div>
		  ';
	 
}else if($atribut=="edat" || $atribut=="nacionalitat" || $atribut=="contracte" || $atribut=="temps"){
	echo '<div style=" position:absolute; top:117px; height:20px; width:378px; border-bottom:0px solid #444; vertical-align:middle; padding-top:7px; margin-left:1px;"><center>Oferta de cualificaciones (seg&uacute;n nivel formativo)</center></div>
	      <div style=" position:absolute; top:117px; height:20px; width:378px; left:405px; border-bottom:0px solid #444; vertical-align:middle; padding-top:7px; margin-left:1px;"><center>Oferta de cualificaciones (seg&uacute;n nivel formativo)</center></div>
		  <div style=" position:absolute; top:117px; height:20px; width:378px; left:800px; border-bottom:0px solid #444; vertical-align:middle; padding-top:7px; margin-left:1px;"><center>Oferta de cualificaciones (seg&uacute;n nivel formativo)</center></div>
          <div style=" position:absolute; top:647px; height:20px; width:378px; border-top:0px solid #ffa101; vertical-align:middle; padding-top:7px; margin-left:1px;"><center>Demanda de cualificaciones (seg&uacute;n categor&iacute;a profesional)</center></div>
		  <div style=" position:absolute; top:647px; height:20px; width:378px; left:405px; border-top:0px solid #ffa101; vertical-align:middle; padding-top:7px; margin-left:1px;"><center>Demanda de cualificaciones (seg&uacute;n categor&iacute;a profesional)</center></div>
		  <div style=" position:absolute; top:647px; height:20px; width:378px; left:800px; border-top:0px solid #ffa101; vertical-align:middle; padding-top:7px; margin-left:1px;"><center>Demanda de cualificaciones (seg&uacute;n categor&iacute;a profesional)</center></div>
		  ';
}
?>

       	<?php
		$array_cat=array('sexe','edat','nacionalitat','contracte','jornada','temps',' i ','anys','Homes','Dones','Espanya','Comunitaris','Extracomunitaris','Permanent','Discontinu');
		$array_esp=array('sexo','edad','nacionalidad','tipo de contrato','tipo de jornada','tiempo en la empresa',' y ','a&ntilde;os','Hombres','Mujeres','Espa&ntilde;a','Comunitarios','Extracomunitarios','Permanente','Discontinuo');
		if(empty($atribut)){
			echo '<div style="position:absolute; top:116px;" id="chart"></div>';
		}else if($atribut=="sexe" || $atribut=="jornada"){
			echo '<div style="position:absolute; top:146px;" id="chart1"></div>';
			echo '<div style="position:absolute; top:146px; left:613px" id="chart2"></div>';
		}else if($atribut=="edat" || $atribut=="nacionalitat" || $atribut=="contracte" || $atribut=="temps"){
			echo '<div style="position:absolute; top:146px;" id="chart1"></div>';
			echo '<div style="position:absolute; top:146px; left:405px" id="chart2"></div>';
			echo '<div style="position:absolute; top:146px; left:800px" id="chart3"></div>';
		}
		?>
        <?php
		if(empty($atribut)){
			$seleccio_ambit = $mysqli->query("SELECT * FROM taula_ambits_2023 WHERE codi_sector=".$ambit." ORDER BY id");
	
            
			$array_ambit = array();
			
			while($row_ambit = mysqli_fetch_assoc($seleccio_ambit)){
			  $array_ambit[] = $row_ambit;
			  
			}
		?>
        <table style="border:0px solid #ccc; position:absolute; top:647px; width:1170px; margin-left:1px">
          <tr>
          <td width="1170" colspan="3" style="background-color:#444; color:#fff; padding:10px;"><center>Indicador de desajuste en cualificaciones<span style="font-size:10px"></span></center></td></tr>
          <tr>
          <td style="width:100px; padding:5px; color:#ffa101"><center>Total</center></td>
          <td style="width:100px; padding:5px; color:#ffa101"><center>Sobrecualificaci&oacute;n</center></td>
          <td style="width:100px; padding:5px; color:#ffa101"><center>Infracualificaci&oacute;n</center></td>
          </tr>
          <tr>
          <td style="width:100px; padding:5px"><center><span style="font-size:20px"><?php echo str_replace('.',',',$array_ambit[0]['2022_TOTAL']); ?>%</span></center></td>
          <td style="width:100px; padding:5px"><center><span style="font-size:20px"><?php echo str_replace('.',',',$array_ambit[0]['2022_sobrequalificacio']); ?>%</span></center></td>
          <td style="width:100px; padding:5px"><center><span style="font-size:20px"><?php echo str_replace('.',',',$array_ambit[0]['2022_infraqualificacio']); ?>%</span></center></td>
          </tr>
          <tr>
            <td colspan="3" style="padding:10px; background-color:#444"><center><a class="popup_open">&iquest;Deseas revisar la evolución temporal del indicador de desajuste en cualificaciones?</a></center></td>
            <!--<td width="300" style="padding:5px; width:300px; background-color:#ffa101"><a href="#">&iquest;Deseas situar Balears en el &aacute;mbito nacional y europeo?</a></td>
            <td width="300" style="padding:5px; width:300px; background-color:#ffa101"><a href="#"></a></td>-->
          </tr>
          <?php //if($ambit==10){ ?>
          <!--<td colspan="3" style="padding:10px; background-color:#444"><center><a href="////impulsabalears.org/index.php/recursos/i-herramientas/i-talento/mapas-interactivos/index.php?tab=total" target="_parent">&iquest;Deseas situar Balears en el &aacute;mbito nacional y europeo?</a></center></td>
            <td width="300" style="padding:5px; width:300px; background-color:#ffa101"><a href="#">&iquest;Deseas situar Balears en el &aacute;mbito nacional y europeo?</a></td>
            <td width="300" style="padding:5px; width:300px; background-color:#ffa101"><a href="#"></a></td>-->
          </tr>
          <?php //}?>
    </table>
    <script type="text/javascript">
	
	$(function () {
    var chart_talent = $('#container_<?php echo $array_ambit[0]['codi_sector'].'_'.$array_ambit[0]['paraula_clau']; ?>').highcharts({
       
        title: {
            text: ' '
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
            min: 0,
            labels: {
                enabled: true,
				format: "{value}%"
            },
			title:{
				text:false
			}
        },
        tooltip: {
            headerFormat: '<b>{series.name}</b><br>',
            formatter: function() {
				return '<b>'+this.series.name+'</b><br>'+Highcharts.numberFormat(this.y, 1, ',', '.') + '%';
			  	}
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
            "data": [
                ["2019", <?php echo $array_ambit[0]['2019_sobrequalificacio']; ?>],
                ["2020", <?php echo $array_ambit[0]['2020_sobrequalificacio']; ?>],
                ["2021", <?php echo $array_ambit[0]['2021_sobrequalificacio']; ?>],
                ["2022", <?php echo $array_ambit[0]['2022_sobrequalificacio']; ?>]
            ],
			color: '#ffa101',
			dashStyle: 'solid',
			marker: {
                symbol: 'url(//impulsabalears.org/images/bolla_sobreq.png)',
                width: 16,
                height: 16
            },
            "name": "Sobrecualificación"
        }, {
            "data": [
                ["2019", <?php echo $array_ambit[0]['2019_infraqualificacio']; ?>],
                ["2020", <?php echo $array_ambit[0]['2020_infraqualificacio']; ?>],
                ["2021", <?php echo $array_ambit[0]['2021_infraqualificacio']; ?>],
                ["2022", <?php echo $array_ambit[0]['2022_infraqualificacio']; ?>]
            ],
			color: '#cccccc',
			dashStyle: 'solid',
			marker: {
                symbol: 'url(//impulsabalears.org/images/bolla_total.png)',
                width: 16,
                height: 16
            },
            "name": "Infracualificación"
        }, {
            "data": [
                ["2019", <?php echo $array_ambit[0]['2019_TOTAL']; ?>],
                ["2020", <?php echo $array_ambit[0]['2020_TOTAL']; ?>],
                ["2021", <?php echo $array_ambit[0]['2021_TOTAL']; ?>],
                ["2022", <?php echo $array_ambit[0]['2022_TOTAL']; ?>]
            ],
			color: '#444444',
			dashStyle: 'solid',
			
			marker: {
                symbol: 'url(//impulsabalears.org/images/bolla_infraq.png)',
                width: 16,
                height: 16
            },
            "name": "TOTAL"
        }]
    }, function(chart) {
        $('.popup_open').click(function() {
            chart.redraw();
            openChart('<?php echo $array_ambit[0]['codi_sector'].'_'.$array_ambit[0]['paraula_clau']; ?>');
         
       });
    });
});
</script>
    	<?php
		}else if($atribut=="sexe" || $atribut=="jornada"){
		
			$seleccio_ambit = $mysqli->query("SELECT * FROM taula_ambits_2023 WHERE codi_sector=".$ambit." AND paraula_clau='".$atribut."' ORDER BY id");
	
	
			$array_ambit = array();
			
			while($row_ambit = mysqli_fetch_assoc($seleccio_ambit)){
			  $array_ambit[] = $row_ambit;
			  
			}
			
		?>
        <table style="border:0px solid #ccc; position:absolute; top:677px; width:1170px; margin-left:1px">
          <tr>
          <td width="1170" colspan="6" style="background-color:#444; color:#fff; padding:10px;"><center>Indicador de desajuste en cualificaciones<span style="font-size:10px"></span></center></td>
          </tr>
          <tr>
          <td width="1170" colspan="6" ><table style="width:100%"><tr><td style="width:50%; background:#ffa101; color:#fff"><center><?php echo str_replace($array_cat,$array_esp,$array_ambit[0]['nom_sector']) ?></center></td><td style="width:50%; background:#ffa101; color:#fff"><center><?php echo str_replace($array_cat,$array_esp,$array_ambit[1]['nom_sector']) ?></center></td></tr></table></td>
          </tr>
          <tr>
              
              <td style="width:195px; padding:5px; color:#ffa101"><center>Total</center></td>
              <td style="width:195px; padding:5px; color:#ffa101"><center>Sobrecualificaci&oacute;n</center></td>
              <td style="width:195px; padding:5px; color:#ffa101"><center>Infracualificaci&oacute;n</center><div style="border-left:1px solid #ffa101; height:50px; position:absolute; top:60px; left:585px">&nbsp;</div></td>
              <td style="width:195px; padding:5px; color:#ffa101"><center>Total</center></td>
              <td style="width:195px; padding:5px; color:#ffa101"><center>Sobrecualificaci&oacute;n</center></td>
              <td style="width:195px; padding:5px; color:#ffa101"><center>Infracualificaci&oacute;n</center></td>
           </tr>
           <tr>
              <td style="width:195px; padding:5px"><center><span style="font-size:20px"><?php echo str_replace('.',',',$array_ambit[0]['2022_TOTAL']); ?>%</span></center></td>
              <td style="width:195px; padding:5px"><center><span style="font-size:20px"><?php echo str_replace('.',',',$array_ambit[0]['2022_sobrequalificacio']); ?>%</span></center></td>
              <td style="width:195px; padding:5px"><center><span style="font-size:20px"><?php echo str_replace('.',',',$array_ambit[0]['2022_infraqualificacio']); ?>%</span></center></td>
              <td style="width:195px; padding:5px"><center><span style="font-size:20px"><?php echo str_replace('.',',',$array_ambit[1]['2022_TOTAL']); ?>%</span></center></td>
              <td style="width:195px; padding:5px"><center><span style="font-size:20px"><?php echo str_replace('.',',',$array_ambit[1]['2022_sobrequalificacio']); ?>%</span></center></td>
              <td style="width:195px; padding:5px"><center><span style="font-size:20px"><?php echo str_replace('.',',',$array_ambit[1]['2022_infraqualificacio']); ?>%</span></center></td>
          </tr> 
          <tr>
            <td colspan="6" style="padding:10px; background-color:#444"><center><a class="popup_open" href="#openModal_<?php echo $array_ambit[0]['codi_sector'].'_'.$array_ambit[0]['paraula_clau']; ?>">&iquest;Deseas revisar la evolución temporal del indicador de desajuste en cualificaciones?</a></center></td>
            <!--<td colspan="2" width="300" style="padding:5px; width:300px; background-color:#ffa101"><a href="#">&iquest;Deseas situar Balears en el &aacute;mbito nacional y europeo?</a></td>
            <td colspan="2" width="300" style="padding:5px; width:300px; background-color:#ffa101"><a href="#"></a></td>-->
          </tr>
    </table>
    <div style="position:absolute; top:87px">
    <table style="width:1175px; margin-left:-3px">
          
          <tr>
          <td width="1170" colspan="9" ><table style="width:100%"><tr><td style="width:50%; background:#ffa101; color:#fff"><center><?php echo str_replace($array_cat,$array_esp,$array_ambit[0]['nom_sector']) ?></center></td><td style="width:50%; background:#ffa101; color:#fff"><center><?php echo str_replace($array_cat,$array_esp,$array_ambit[1]['nom_sector']) ?></center></td></tr></table></td>
          </tr>
          
    </table>
    </div>
        <script type="text/javascript">
	$(function () {
    $('#container_<?php echo $array_ambit[0]['codi_sector'].'_'.$array_ambit[0]['paraula_clau']; ?>_0').highcharts({
        
        title: {
            text: ' '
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
                enabled: true,
				format: "{value}%"
            },
			title:{
				text:false
			}
        },
        tooltip: {
            headerFormat: '<b>{series.name}</b><br>',
            formatter: function() {
				return '<b>'+this.series.name+'</b><br>'+Highcharts.numberFormat(this.y, 1, ',', '.') + '%';
			  	}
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
            "data": [
                ["2019", <?php echo $array_ambit[0]['2019_sobrequalificacio']; ?>],
                ["2020", <?php echo $array_ambit[0]['2020_sobrequalificacio']; ?>],
                ["2021", <?php echo $array_ambit[0]['2021_sobrequalificacio']; ?>],
                ["2022", <?php echo $array_ambit[0]['2022_sobrequalificacio']; ?>]
            ],
			color: '#ffa101',
			dashStyle: 'solid',
			marker: {
                symbol: 'url(//impulsabalears.org/images/bolla_sobreq.png)',
                width: 16,
                height: 16
            },
            "name": "Sobrecualificación"
        }, {
            "data": [
                ["2019", <?php echo $array_ambit[0]['2019_infraqualificacio']; ?>],
                ["2020", <?php echo $array_ambit[0]['2020_infraqualificacio']; ?>],
                ["2021", <?php echo $array_ambit[0]['2021_infraqualificacio']; ?>],
                ["2022", <?php echo $array_ambit[0]['2022_infraqualificacio']; ?>]
            ],
			color: '#cccccc',
			dashStyle: 'solid',
			marker: {
                symbol: 'url(//impulsabalears.org/images/bolla_total.png)',
                width: 16,
                height: 16
            },
            "name": "Infracualificación"
        }, {
            "data": [
                ["2019", <?php echo $array_ambit[0]['2019_TOTAL']; ?>],
                ["2020", <?php echo $array_ambit[0]['2020_TOTAL']; ?>],
                ["2021", <?php echo $array_ambit[0]['2021_TOTAL']; ?>],
                ["2022", <?php echo $array_ambit[0]['2022_TOTAL']; ?>]
            ],
			color: '#444444',
			dashStyle: 'solid',
			
			marker: {
                symbol: 'url(//impulsabalears.org/images/bolla_infraq.png)',
                width: 16,
                height: 16
            },
            "name": "TOTAL"
        }]
    });
});

	$(function () {
    $('#container_<?php echo $array_ambit[1]['codi_sector'].'_'.$array_ambit[1]['paraula_clau']; ?>_1').highcharts({
        
        title: {
            text: ' '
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
                enabled: true,
				format: "{value}%"
            },
			title:{
				text:false
			}
        },
        tooltip: {
            headerFormat: '<b>{series.name}</b><br>',
            formatter: function() {
				return '<b>'+this.series.name+'</b><br>'+Highcharts.numberFormat(this.y, 1, ',', '.') + '%';
			  	}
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
            "data": [
                ["2019", <?php echo $array_ambit[1]['2019_sobrequalificacio']; ?>],
                ["2020", <?php echo $array_ambit[1]['2020_sobrequalificacio']; ?>],
                ["2021", <?php echo $array_ambit[1]['2021_sobrequalificacio']; ?>],
                ["2022", <?php echo $array_ambit[1]['2022_sobrequalificacio']; ?>]
            ],
			color: '#ffa101',
			dashStyle: 'solid',
			marker: {
                symbol: 'url(//impulsabalears.org/images/bolla_sobreq.png)',
                width: 16,
                height: 16
            },
            "name": "Sobrecualificación"
        }, {
            "data": [
                ["2019", <?php echo $array_ambit[1]['2019_infraqualificacio']; ?>],
                ["2020", <?php echo $array_ambit[1]['2020_infraqualificacio']; ?>],
                ["2021", <?php echo $array_ambit[1]['2021_infraqualificacio']; ?>],
                ["2022", <?php echo $array_ambit[1]['2022_infraqualificacio']; ?>]
            ],
			color: '#cccccc',
			dashStyle: 'solid',
			marker: {
                symbol: 'url(//impulsabalears.org/images/bolla_total.png)',
                width: 16,
                height: 16
            },
            "name": "Infracualificación"
        }, {
            "data": [
                ["2019", <?php echo $array_ambit[1]['2019_TOTAL']; ?>],
                ["2020", <?php echo $array_ambit[1]['2020_TOTAL']; ?>],
                ["2021", <?php echo $array_ambit[1]['2021_TOTAL']; ?>],
                ["2022", <?php echo $array_ambit[1]['2022_TOTAL']; ?>]
            ],
			color: '#444444',
			dashStyle: 'solid',
			
			marker: {
                symbol: 'url(//impulsabalears.org/images/bolla_infraq.png)',
                width: 16,
                height: 16
            },
            "name": "TOTAL"
        }]
    });
});
</script>
        <?php
		}else if($atribut=="edat" || $atribut=="nacionalitat" || $atribut=="contracte" || $atribut=="temps"){
			$seleccio_ambit = $mysqli->query("SELECT * FROM taula_ambits_2023 WHERE codi_sector=".$ambit." AND paraula_clau='".$atribut."' ORDER BY id");
	
	
			$array_ambit = array();
			
			while($row_ambit = mysqli_fetch_assoc($seleccio_ambit)){
			  $array_ambit[] = $row_ambit;
			  
			}
		?>
        <table style="border:0px solid #ccc; position:absolute; top:677px; width:1170px; margin-left:1px">
          <tr>
          <td width="1170" colspan="9" style="background-color:#444; color:#fff; padding:10px;"><center>Indicador de desajuste en cualificaciones<span style="font-size:10px"></span></center></td>
          </tr>
          <tr>
			<!--<td colspan="3" style=" background:#ffa101; color:#fff;width:395px;"><center><?php echo str_replace($array_cat,$array_esp,$array_ambit[0]['nom_sector']) ?></center></td>
			<td colspan="3" style=" background:#ffa101; color:#fff;width:395px;"><center><?php echo str_replace($array_cat,$array_esp,$array_ambit[1]['nom_sector']) ?></center></td>
			<td colspan="3" style=" background:#ffa101; color:#fff;width:390px;"><center><?php echo str_replace($array_cat,$array_esp,$array_ambit[2]['nom_sector']) ?></center></td>-->
          	<td width="1170" colspan="9" >
				<table style="width:100%">
					<tr>
						<td style="width:389px; background:#ffa101; color:#fff; padding-left: 0px; padding-right: 0px;"><center><?php echo str_replace($array_cat,$array_esp,$array_ambit[0]['nom_sector']) ?></center></td>
						<td style="width:395px; background:#ffa101; color:#fff"><center><?php echo str_replace($array_cat,$array_esp,$array_ambit[1]['nom_sector']) ?></center></td>
						<td style="width:389px; background:#ffa101; color:#fff"><center><?php echo str_replace($array_cat,$array_esp,$array_ambit[2]['nom_sector']) ?></center></td>
					</tr>
				</table>
			  </td>
          </tr>
          <tr>
              
              <td style="width:95px; padding:5px; color:#ffa101; padding-left: 0px; padding-right: 0px;"><center>Total</center></td>
              <td style="width:147.5px; padding:5px; color:#ffa101; padding-left: 0px; padding-right: 0px;"><center>Sobrecualificaci&oacute;n</center></td>
              <td style="width:147.5px; padding:5px; color:#ffa101; padding-left: 0px; padding-right: 2px; border-right: 1px solid #ffa101;"><center>Infracualificaci&oacute;n</center><!--<div style="border-left:1px solid #ffa101; height:50px; position:absolute; top:60px; left:388px">&nbsp;</div>--></td>
              <td style="width:95px; padding:5px; color:#ffa101; padding-left: 0px; padding-right: 0px;"><center>Total</center></td>
              <td style="width:147.5px; padding:5px; color:#ffa101; padding-left: 0px; padding-right: 0px;"><center>Sobrecualificaci&oacute;n</center></td>
              <td style="width:147.5px; padding:5px; color:#ffa101; padding-left: 0px; padding-right: 0px; border-right: 1px solid #ffa101;"><center>Infracualificaci&oacute;n</center><!--<div style="border-left:1px solid #ffa101; height:50px; position:absolute; top:60px; left:780px">&nbsp;</div>--></td>
              <td style="width:95px; padding:5px; color:#ffa101; padding-left: 0px; padding-right: 0px;"><center>Total</center></td>
              <td style="width:147.5px; padding:5px; color:#ffa101; padding-left: 0px; padding-right: 0px;"><center>Sobrecualificaci&oacute;n</center></td>
              <td style="width:147.5px; padding:5px; color:#ffa101; padding-left: 0px; padding-right: 0px;"><center>Infracualificaci&oacute;n</center></td>
              
           </tr>
           <tr>
              <td style="width:95px; padding:5px; padding-left: 0px; padding-right: 0px;"><center><span style="font-size:20px"><?php echo str_replace('.',',',$array_ambit[0]['2022_TOTAL']); ?>%</span></center></td>
              <td style="width:147.5px; padding:5px; padding-left: 0px; padding-right: 0px;"><center><span style="font-size:20px"><?php echo str_replace('.',',',$array_ambit[0]['2022_sobrequalificacio']); ?>%</span></center></td>
              <td style="width:147.5px; padding:5px; padding-left: 0px; padding-right: 0px; border-right: 1px solid #ffa101;"><center><span style="font-size:20px"><?php echo str_replace('.',',',$array_ambit[0]['2022_infraqualificacio']); ?>%</span></center></td>
              <td style="width:95px; padding:5px; padding-left: 0px; padding-right: 0px;"><center><span style="font-size:20px"><?php echo str_replace('.',',',$array_ambit[1]['2022_TOTAL']); ?>%</span></center></td>
              <td style="width:147.5px; padding:5px; padding-left: 0px; padding-right: 0px;"><center><span style="font-size:20px"><?php echo str_replace('.',',',$array_ambit[1]['2022_sobrequalificacio']); ?>%</span></center></td>
              <td style="width:147.5px; padding:5px; padding-left: 0px; padding-right: 4px; border-right: 1px solid #ffa101;"><center><span style="font-size:20px"><?php echo str_replace('.',',',$array_ambit[1]['2022_infraqualificacio']); ?>%</span></center></td>
              <td style="width:95px; padding:5px; padding-left: 0px; padding-right: 0px;"><center><span style="font-size:20px"><?php echo str_replace('.',',',$array_ambit[2]['2022_TOTAL']); ?>%</span></center></td>
              <td style="width:147.5px; padding:5px; padding-left: 0px; padding-right: 0px;"><center><span style="font-size:20px"><?php echo str_replace('.',',',$array_ambit[2]['2022_sobrequalificacio']); ?>%</span></center></td>
              <td style="width:147.5px; padding:5px; padding-left: 0px; padding-right: 0px;"><center><span style="font-size:20px"><?php echo str_replace('.',',',$array_ambit[2]['2022_infraqualificacio']); ?>%</span></center></td>
          </tr>
		  <tr>
			  <td colspan="9"></td>
		  </tr>
          <tr>
            <td colspan="9" style="padding:10px; background-color:#444"><center><a href="#openModal_<?php echo $array_ambit[0]['codi_sector'].'_'.$array_ambit[0]['paraula_clau']; ?>">&iquest;Deseas revisar la evolución temporal del indicador de desajuste en cualificaciones?</a></center></td>
            <!--<td colspan="3" width="300" style="padding:5px; width:300px; background-color:#ffa101"><a href="#">&iquest;Deseas situar Balears en el &aacute;mbito nacional y europeo?</a></td>
            <td colspan="3" width="300" style="padding:5px; width:300px; background-color:#ffa101"><a href="#"></a></td>-->
          </tr>
    </table>
    <div style="position:absolute; top:87px">
    <table style="width:1175px; margin-left:-3px">
          
          <tr>
          <td width="1170" colspan="9" ><table style="width:100%"><tr><td style="width:395px; background:#ffa101; color:#fff"><center><?php echo str_replace($array_cat,$array_esp,$array_ambit[0]['nom_sector']) ?></center></td><td style="width:395px; background:#ffa101; color:#fff"><center><?php echo str_replace($array_cat,$array_esp,$array_ambit[1]['nom_sector']) ?></center></td><td style="width:390px; background:#ffa101; color:#fff"><center><?php echo str_replace($array_cat,$array_esp,$array_ambit[2]['nom_sector']) ?></center></td></tr></table></td>
          </tr>
          
    </table>
    </div>
            <script type="text/javascript">
	$(function () {
    $('#container_<?php echo $array_ambit[0]['codi_sector'].'_'.$array_ambit[0]['paraula_clau']; ?>_0').highcharts({
        
        title: {
            text: ' '
        },

    legend: {
        align: 'center',
        width: '100%'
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
                enabled: true,
				format: "{value}%"
            },
			title:{
				text:false
			}
        },
        tooltip: {
            headerFormat: '<b>{series.name}</b><br>',
            formatter: function() {
				return '<b>'+this.series.name+'</b><br>'+Highcharts.numberFormat(this.y, 1, ',', '.') + '%';
			  	}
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
            "data": [
                ["2019", <?php echo $array_ambit[0]['2019_sobrequalificacio']; ?>],
                ["2020", <?php echo $array_ambit[0]['2020_sobrequalificacio']; ?>],
                ["2021", <?php echo $array_ambit[0]['2021_sobrequalificacio']; ?>],
                ["2022", <?php echo $array_ambit[0]['2022_sobrequalificacio']; ?>]
            ],
			color: '#ffa101',
			dashStyle: 'solid',
			marker: {
                symbol: 'url(//impulsabalears.org/images/bolla_sobreq.png)',
                width: 16,
                height: 16
            },
            "name": "Sobrecualificación"
        }, {
            "data": [
                ["2019", <?php echo $array_ambit[0]['2019_infraqualificacio']; ?>],
                ["2020", <?php echo $array_ambit[0]['2020_infraqualificacio']; ?>],
                ["2021", <?php echo $array_ambit[0]['2021_infraqualificacio']; ?>],
                ["2022", <?php echo $array_ambit[0]['2022_infraqualificacio']; ?>]
            ],
			color: '#cccccc',
			dashStyle: 'solid',
			marker: {
                symbol: 'url(//impulsabalears.org/images/bolla_total.png)',
                width: 16,
                height: 16
            },
            "name": "Infracualificación"
        }, {
            "data": [
                ["2019", <?php echo $array_ambit[0]['2019_TOTAL']; ?>],
                ["2020", <?php echo $array_ambit[0]['2020_TOTAL']; ?>],
                ["2021", <?php echo $array_ambit[0]['2021_TOTAL']; ?>],
                ["2022", <?php echo $array_ambit[0]['2022_TOTAL']; ?>]
            ],
			color: '#444444',
			dashStyle: 'solid',
			
			marker: {
                symbol: 'url(//impulsabalears.org/images/bolla_infraq.png)',
                width: 16,
                height: 16
            },
            "name": "TOTAL"
        }]
    });
});

	$(function () {
    $('#container_<?php echo $array_ambit[1]['codi_sector'].'_'.$array_ambit[1]['paraula_clau']; ?>_1').highcharts({
        
        title: {
            text: ' '
        },

		legend: {
        align: 'center',
			width: '100%'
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
                enabled: true,
				format: "{value}%"
            },
			title:{
				text:false
			}
        },
        tooltip: {
            headerFormat: '<b>{series.name}</b><br>',
            formatter: function() {
				return '<b>'+this.series.name+'</b><br>'+Highcharts.numberFormat(this.y, 1, ',', '.') + '%';
			  	}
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
            "data": [
                ["2019", <?php echo $array_ambit[1]['2019_sobrequalificacio']; ?>],
                ["2020", <?php echo $array_ambit[1]['2020_sobrequalificacio']; ?>],
                ["2021", <?php echo $array_ambit[1]['2021_sobrequalificacio']; ?>],
                ["2022", <?php echo $array_ambit[1]['2022_sobrequalificacio']; ?>]
            ],
			color: '#ffa101',
			dashStyle: 'solid',
			marker: {
                symbol: 'url(//impulsabalears.org/images/bolla_sobreq.png)',
                width: 16,
                height: 16
            },
            "name": "Sobrecualificación"
        }, {
            "data": [
                ["2019", <?php echo $array_ambit[1]['2019_infraqualificacio']; ?>],
                ["2020", <?php echo $array_ambit[1]['2020_infraqualificacio']; ?>],
                ["2021", <?php echo $array_ambit[1]['2021_infraqualificacio']; ?>],
                ["2022", <?php echo $array_ambit[1]['2022_infraqualificacio']; ?>]
            ],
			color: '#cccccc',
			dashStyle: 'solid',
			marker: {
                symbol: 'url(//impulsabalears.org/images/bolla_total.png)',
                width: 16,
                height: 16
            },
            "name": "Infracualificación"
        }, {
            "data": [
                ["2019", <?php echo $array_ambit[1]['2019_TOTAL']; ?>],
                ["2020", <?php echo $array_ambit[1]['2020_TOTAL']; ?>],
                ["2021", <?php echo $array_ambit[1]['2021_TOTAL']; ?>],
                ["2022", <?php echo $array_ambit[1]['2022_TOTAL']; ?>]
            ],
			color: '#444444',
			dashStyle: 'solid',
			
			marker: {
                symbol: 'url(//impulsabalears.org/images/bolla_infraq.png)',
                width: 16,
                height: 16
            },
            "name": "TOTAL"
        }]
    });
});

$(function () {
    $('#container_<?php echo cambiar_accents($array_ambit[1]['codi_sector'].'_'.$array_ambit[1]['paraula_clau']); ?>_2').highcharts({
        
        title: {
            text: ' '
        },

		legend: {
        align: 'center',
			width: '100%'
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
                enabled: true,
				format: "{value}%"
            },
			title:{
				text:false
			}
        },
        tooltip: {
            headerFormat: '<b>{series.name}</b><br>',
            formatter: function() {
				return '<b>'+this.series.name+'</b><br>'+Highcharts.numberFormat(this.y, 1, ',', '.') + '%';
			  	}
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
            "data": [
                ["2019", <?php echo $array_ambit[2]['2019_sobrequalificacio']; ?>],
                ["2020", <?php echo $array_ambit[2]['2020_sobrequalificacio']; ?>],
                ["2021", <?php echo $array_ambit[2]['2021_sobrequalificacio']; ?>],
                ["2022", <?php echo $array_ambit[2]['2022_sobrequalificacio']; ?>]
            ],
			color: '#ffa101',
			dashStyle: 'solid',
			marker: {
                symbol: 'url(//impulsabalears.org/images/bolla_sobreq.png)',
                width: 16,
                height: 16
            },
            "name": "Sobrecualificación"
        }, {
            "data": [
                ["2019", <?php echo $array_ambit[2]['2019_infraqualificacio']; ?>],
                ["2020", <?php echo $array_ambit[2]['2020_infraqualificacio']; ?>],
                ["2021", <?php echo $array_ambit[2]['2021_infraqualificacio']; ?>],
                ["2022", <?php echo $array_ambit[2]['2022_infraqualificacio']; ?>]
            ],
			color: '#cccccc',
			dashStyle: 'solid',
			marker: {
                symbol: 'url(//impulsabalears.org/images/bolla_total.png)',
                width: 16,
                height: 16
            },
            "name": "Infracualificación"
        }, {
            "data": [
                ["2019", <?php echo $array_ambit[2]['2019_TOTAL']; ?>],
                ["2020", <?php echo $array_ambit[2]['2020_TOTAL']; ?>],
                ["2021", <?php echo $array_ambit[2]['2021_TOTAL']; ?>],
                ["2022", <?php echo $array_ambit[2]['2022_TOTAL']; ?>]
            ],
			color: '#444444',
			dashStyle: 'solid',
			
			marker: {
                symbol: 'url(//impulsabalears.org/images/bolla_infraq.png)',
                width: 16,
                height: 16
            },
            "name": "TOTAL"
        }]
    });
});
</script>
        <?php
		}
		?>
          
<?php
	if(empty($atribut)){
?>  
<script type="text/javascript">
		$(document).ready(function(){
      $(document).mousemove(function(e){
             var y = e.pageY-0;
            var x = e.pageX+20;
			var x2 = e.pageX-450;
			
			if(x>900){
				$('.d3-tip').css('top', y).css('left', x2);
			}else{
				$('.d3-tip').css('top', y).css('left', x);
			} 
			
      });
    });
		var index_color;
		
        var margin = {top: 0, right: 1, bottom: 6, left: 1},
            width = 1170, // was 960
            //height = 1500 - margin.top - margin.bottom; // was 500
            height = 500; // UBS Example
		var fill = d3.scale.ordinal()
            .domain(d3.range(<?php echo '3'; ?>))
            .range([<?php echo "'#ffa101','#999999','#ff690a','#ff690a'"; ?>]);
		
        var formatNumber = d3.format(",.1f"),
            format = function(d) { return formatNumber(d).replace(".",","); },
            color = d3.scale.category20();
			
		var formatNumber2 = d3.format(","),
            format2 = function(d) { return formatNumber2(d); },
            color2 = d3.scale.category20();
		
		var tip = d3.tip()
		    .attr('class', 'd3-tip')
		    .html(function(d) {
			return '<table style=" border:0px"><tr style=" background-color:#fff;"><td style=" color:#444; padding: 10px; font-weight:bold; font-size:14px; padding-top:0px;">Asignación</td><td style=" color:#444; padding: 10px; font-weight:bold; font-size:14px;"><center>'+ d.source.name.replace('Baixa','Categoría baja').replace('Mitjà','Nivel medio').replace('Alta','Categoría alta').replace('Baix','Nivel bajo').replace('Mitjana','Categoría media').replace('Alt','Nivel alto') + " → " + d.target.name.replace('Baixa','Categoría baja').replace('Mitjà','Nivel medio').replace('Alta','Categoría alta').replace('Baix','Nivel bajo').replace('Mitjana','Categoría media').replace('Alt','Nivel alto') +'</center></td></tr><tr><td style=" background-color:#fff; color:#444; padding: 10px; color:#ffa101; border-bottom:1px solid #444">Ocupados</td><td style=" background-color:#fff; color:#444; padding: 10px; border-bottom:1px solid #444; text-align:right">' + format2(Math.round(d.ocupats)).replace(',','.') + '</td></tr><tr><td style=" background-color:#fff; color:#444; padding: 10px;color:#ffa101; border-bottom:1px solid #444;">% Oferta  "'+d.source.name.replace('Baixa','Categoría baja').replace('Mitjà','Nivel medio').replace('Alta','Categoría alta').replace('Baix','Nivel bajo').replace('Mitjana','Categoría media').replace('Alt','Nivel alto')+'"</td><td style=" background-color:#fff; color:#444; padding: 10px; border-bottom:1px solid #444; text-align:right">' + format((d.ocupats/d.ocupats_total_nivell)*100) + '%</td></tr><tr><td style=" background-color:#fff; color:#444; padding: 10px;color:#ffa101; border-bottom:1px solid #444;">% Demanda  "'+d.target.name.replace('Baixa','Categoría baja').replace('Mitjà','Nivel medio').replace('Alta','Categoría alta').replace('Baix','Nivel bajo').replace('Mitjana','Categoría media').replace('Alt','Nivel alto')+'"</td><td style=" background-color:#fff; color:#444; padding: 10px; border-bottom:1px solid #444; text-align:right">' + format((d.ocupats/d.ocupats_total_categoria)*100) + '%</td></tr></table>';
 		 });
		 
		 var tip2 = d3.tip()
		    .attr('class', 'd3-tip')
		    .html(function(d) {
			var demanda_oferta;
			if(d.name=='Baix' || d.name=='Mitjà' || d.name=='Alt'){demanda_oferta='Oferta';}else{demanda_oferta='Demanda';};
			return '<table style=" border:0px"><tr><td style=" color:#444; padding: 10px; font-weight:bold; font-size:14px;">'+ demanda_oferta + '</td><td style=" color:#444; padding: 10px; font-weight:bold; font-size:14px;"><center>'+ d.name.replace('Alta','Categoría alta').replace('Baixa','Categoría baja').replace('Mitjà','Nivel medio').replace('Alta','Categoría alta').replace('Baix','Nivel bajo').replace('Mitjana','Categoría media').replace('Alt','Nivel alto') + '</center></td></tr><tr><td style=" background-color:#fff; color:#444; padding: 10px; color:#ffa101; border-bottom:1px solid #444">Ocupados</td><td style=" background-color:#fff; color:#444; padding: 10px; border-bottom:1px solid #444; text-align:right">' + format2(Math.round(d.ocupats_total)).replace(',','.') + '</td></tr><tr><td style=" background-color:#fff; color:#444; padding: 10px;color:#ffa101; border-bottom:1px solid #444">% '+demanda_oferta+' total</td><td style=" background-color:#fff; color:#444; padding: 10px; border-bottom:1px solid #444; text-align:right">' + format(d.percentatge).replace('.',',') + '%</td></tr></table>';
 		 });
	
        var svg = d3.select("#chart").append("svg")
            .attr("width", width + margin.left + margin.right)
            .attr("height", height + margin.top + margin.bottom)
            .append("g")
            .attr("transform", "translate(" + margin.left + "," + margin.top + ")");

        var sankey = d3.sankey()
            .nodeWidth(25) // was 15
            .nodePadding(20) // was 10
            .size([width, height]);

        var path = sankey.link();
		
		svg.call(tip);
		svg.call(tip2);
		
        d3.json("dades_2023/inadequacio_<?php echo $ambit; ?>.json", function(energy) {  

          sankey
              .nodes(energy.nodes)
              .links(energy.links)
              .layout(32); // what is this? iterations

          var link = svg.append("g").selectAll(".link")
              .data(energy.links)
              .enter().append("path")
              .attr("class", "link")
              .attr("d", path)
			  .on('mouseover', tip.show)
      		  .on('mouseout', tip.hide)
              .style("stroke-width", function(d) { if(d.value==0){ return 0}else{ return Math.max(1, d.dy)}; })
			  //condició en cas que cap tira tengui destinació
			  .style("display", function(d) { if(d.value<0.0001){ return "none"}; })
              .style("stroke", function(d) { if(d.source.name=='Baix'){index_color=0;}else if(d.source.name=='Mitjà'){index_color=1;}else{index_color=2;}; return d.source.color = fill(index_color); })
              .sort(function(a, b) { return b.dy - a.dy; });

          //link.append("title")
              //.html(function(d) { return '<table><tr><td style=" background-color:#444; color:#ffffff">'+ d.source.name + " → " + d.target.name +'</td></tr><tr><td>' + format(d.value) + '%</td></tr></table>'; });
              // title is an SVG standard way of providing tooltips, up to the browser how to render this, so changing the style is tricky
            
          var node = svg.append("g").selectAll(".node")
              .data(energy.nodes)
              .enter().append("g")
			  .on('mouseover', tip2.show)
      		  .on('mouseout', tip2.hide)
              .attr("class", "node")
              .attr("transform", function(d) { var posicio; if(d.x<0){d.x=0;}; return "translate(" + d.x + "," + d.y + ")"; 
              })
			  
              .call(d3.behavior.drag()
              .origin(function(d) { return d; })
              .on("dragstart", function() { this.parentNode.appendChild(this); })
              .on("drag", dragmove));

          node.append("rect")
              .attr("height", sankey.nodeWidth())
              .attr("width", function(d) { return d.dy; })
              .style("fill", function(d) { if(d.name=='Baix'||d.name=='Baixa'){index_color=0;}else if(d.name=='Mitjà'||d.name=='Mitjana'){index_color=1;}else{index_color=2;}; return d.color = fill(index_color); })
              //.style("stroke", function(d) { return d3.rgb(d.color).darker(2); });
                          
          node.append("text")
              .attr("text-anchor", "middle")
              .attr("x", function (d) { return d.dy / 2 })
              .attr("y", sankey.nodeWidth() / 2)
              .attr("dy", ".35em")
              .text(function(d) { return d.name.replace('Baixa','Baja').replace('Mitjà','Medio').replace('Alta','Alta').replace('Baix','Bajo').replace('Mitjana','Media').replace('Alt','Alto').replace('Altoa','Alta'); })
			  .style("display", function(d) { if(d.value<0.0001){ return "none"}; })
              .filter(function(d) { return d.x < width / 2; });
                        
          function dragmove(d) {
            //d3.select(this).attr("transform", "translate(" + d.x + "," + (d.y = Math.max(0, Math.min(height - d.dy, d3.event.y))) + ")");
            //d3.select(this).attr("transform", "translate(" + (d.x = Math.max(0, Math.min(width - d.dy, d3.event.x))) + "," + d.y + ")");
            sankey.relayout();
            link.attr("d", path);
          }
        });

        </script>
<?php
}else if($atribut=='sexe' || $atribut=='jornada'){
?>
<script type="text/javascript">
		$(document).ready(function(){
      $(document).mousemove(function(e){
             var y = e.pageY-0;
            var x = e.pageX+20;
			var x2 = e.pageX-480;
			
			if(x>900){
				$('.d3-tip').css('top', y).css('left', x2);
			}else{
				$('.d3-tip').css('top', y).css('left', x);
			} 
			
      });
    });
	
	//PRIMER GRÀFIC//
	
	var index_color;
		
        var margin = {top: 0, right: 1, bottom: 6, left: 1},
            width = 565, // was 960
            //height = 1500 - margin.top - margin.bottom; // was 500
            height = 500; // UBS Example
		var fill = d3.scale.ordinal()
            .domain(d3.range(<?php echo '3'; ?>))
            .range([<?php echo "'#ffa101','#999999','#ff690a'"; ?>]);
		
        var formatNumber = d3.format(",.1f"),
            format = function(d) { return formatNumber(d).replace(".",","); },
            color = d3.scale.category20();
			
		var formatNumber2 = d3.format(","),
            format2 = function(d) { return formatNumber2(d); },
            color2 = d3.scale.category20();
		
		var tip = d3.tip()
		    .attr('class', 'd3-tip')
		    .html(function(d) {
			return '<table class="hover_chart" style=" border:0px"><tr><td style=" color:#444; padding: 10px; font-weight:bold; font-size:14px; padding-top:0px;">Asignación</td><td style=" color:#444; padding: 10px; font-weight:bold; font-size:14px;"><center>'+ d.source.name.replace('Baixa','Categoría baja').replace('Mitjà','Nivel medio').replace('Alta','Categoría alta').replace('Baix','Nivel bajo').replace('Mitjana','Categoría media').replace('Alt','Nivel alto') + " → " + d.target.name.replace('Baixa','Categoría baja').replace('Mitjà','Nivel medio').replace('Alta','Categoría alta').replace('Baix','Nivel bajo').replace('Mitjana','Categoría media').replace('Alt','Nivel alto') +'</center></td></tr><tr><td style=" background-color:#fff; color:#444; padding: 10px; color:#ffa101; border-bottom:1px solid #444;">Ocupados</td><td style=" background-color:#fff; color:#444; padding: 10px; border-bottom:1px solid #444; text-align:right">' + format2(Math.round(d.ocupats)).replace(',','.') + '</td></tr><tr><td style=" background-color:#fff; color:#444; padding: 10px;color:#ffa101; border-bottom:1px solid #444;">% Oferta  "'+d.source.name.replace('Baixa','Categoría baja').replace('Mitjà','Nivel medio').replace('Alta','Categoría alta').replace('Baix','Nivel bajo').replace('Mitjana','Categoría media').replace('Alt','Nivel alto')+'"</td><td style=" background-color:#fff; color:#444; padding: 10px; border-bottom:1px solid #444; text-align:right">' + format((d.ocupats/d.ocupats_total_nivell)*100) + '%</td></tr><tr><td style=" background-color:#fff; color:#444; padding: 10px;color:#ffa101; border-bottom:1px solid #444;">% Demanda  "'+d.target.name.replace('Baixa','Categoría baja').replace('Mitjà','Nivel medio').replace('Alta','Categoría alta').replace('Baix','Nivel bajo').replace('Mitjana','Categoría media').replace('Alt','Nivel alto')+'"</td><td style=" background-color:#fff; color:#444; padding: 10px; border-bottom:1px solid #444; text-align:right">' + format((d.ocupats/d.ocupats_total_categoria)*100) + '%</td></tr></table>';
 		 });
		 
		 var tip2 = d3.tip()
		    .attr('class', 'd3-tip')
		    .html(function(d) {
			var demanda_oferta;
			if(d.name=='Baix' || d.name=='Mitjà' || d.name=='Alt'){demanda_oferta='Oferta';}else{demanda_oferta='Demanda';};
			return '<table class="hover_chart" style=" border:0px"><tr><td style="  color:#444; padding: 10px; font-weight:bold; font-size:14px;">'+ demanda_oferta + '</td><td style="  color:#444; padding: 10px; font-weight:bold; font-size:14px;"><center>'+ d.name.replace('Alta','Categoría alta').replace('Baixa','Categoría baja').replace('Mitjà','Nivel medio').replace('Alta','Categoría alta').replace('Baix','Nivel bajo').replace('Mitjana','Categoría media').replace('Alt','Nivel alto') + '</center></td></tr><tr><td style=" background-color:#fff; color:#444; padding: 10px; color:#ffa101; border-bottom:1px solid #444;">Ocupados</td><td style=" background-color:#fff; color:#444; padding: 10px; border-bottom:1px solid #444; text-align:right">' + format2(Math.round(d.ocupats_total)).replace(',','.') + '</td></tr><tr><td style=" background-color:#fff; color:#444; padding: 10px;color:#ffa101; border-bottom:1px solid #444;">% '+demanda_oferta+' total</td><td style=" background-color:#fff; color:#444; padding: 10px; border-bottom:1px solid #444; text-align:right">' + format(d.percentatge).replace('.',',') + '%</td></tr></table>';
 		 });
	
        var svg = d3.select("#chart1").append("svg")
            .attr("width", width + margin.left + margin.right)
            .attr("height", height + margin.top + margin.bottom)
            .append("g")
            .attr("transform", "translate(" + margin.left + "," + margin.top + ")");

        var sankey = d3.sankey()
            .nodeWidth(25) // was 15
            .nodePadding(5) // was 10
            .size([width, height]);

        var path = sankey.link();
		
		svg.call(tip);
		svg.call(tip2);
		
        d3.json("dades_2023/inadequacio_<?php echo $ambit.'_'.$atribut.'_0'; ?>.json", function(energy) {  

          sankey
              .nodes(energy.nodes)
              .links(energy.links)
              .layout(32); // what is this? iterations

          var link = svg.append("g").selectAll(".link")
              .data(energy.links)
              .enter().append("path")
              .attr("class", "link")
              .attr("d", path)
			  .on('mouseover', tip.show)
      		  .on('mouseout', tip.hide)
              .style("stroke-width", function(d) { if(d.value==0){ return 0}else{ return Math.max(1, d.dy)}; })
              .style("stroke", function(d) { if(d.source.name=='Baix'){index_color=0;}else if(d.source.name=='Mitjà'){index_color=1;}else{index_color=2;}; return d.source.color = fill(index_color); })
              .sort(function(a, b) { return b.dy - a.dy; });

          //link.append("title")
              //.html(function(d) { return '<table><tr><td style=" background-color:#444; color:#ffffff">'+ d.source.name + " → " + d.target.name +'</td></tr><tr><td>' + format(d.value) + '%</td></tr></table>'; });
              // title is an SVG standard way of providing tooltips, up to the browser how to render this, so changing the style is tricky
            
          var node = svg.append("g").selectAll(".node")
              .data(energy.nodes)
              .enter().append("g")
			  .on('mouseover', tip2.show)
      		  .on('mouseout', tip2.hide)
              .attr("class", "node")
              .attr("transform", function(d) { var posicio; if(d.x<0){d.x=0;}; return "translate(" + d.x + "," + d.y + ")"; 
              })
			  
              .call(d3.behavior.drag()
              .origin(function(d) { return d; })
              .on("dragstart", function() { this.parentNode.appendChild(this); })
              .on("drag", dragmove));

          node.append("rect")
              .attr("height", sankey.nodeWidth())
              .attr("width", function(d) { return d.dy; })
              .style("fill", function(d) { if(d.name=='Baix'||d.name=='Baixa'){index_color=0;}else if(d.name=='Mitjà'||d.name=='Mitjana'){index_color=1;}else{index_color=2;}; return d.color = fill(index_color); })
              //.style("stroke", function(d) { return d3.rgb(d.color).darker(2); });
                          
          node.append("text")
              .attr("text-anchor", "middle")
              .attr("x", function (d) { return d.dy / 2 })
              .attr("y", sankey.nodeWidth() / 2)
              .attr("dy", ".35em")
              .text(function(d) { return d.name.replace('Baixa','Baja').replace('Mitjà','Medio').replace('Alta','Alta').replace('Baix','Bajo').replace('Mitjana','Media').replace('Alt','Alto').replace('Altoa','Alta'); })
              .filter(function(d) { return d.x < width / 2; });
                        
          function dragmove(d) {
            //d3.select(this).attr("transform", "translate(" + d.x + "," + (d.y = Math.max(0, Math.min(height - d.dy, d3.event.y))) + ")");
            //d3.select(this).attr("transform", "translate(" + (d.x = Math.max(0, Math.min(width - d.dy, d3.event.x))) + "," + d.y + ")");
            sankey.relayout();
            link.attr("d", path);
          }
        });
		
		
		//SEGON GRÀFIC//
		
		var index_color_sexe;
		
        var margin_sexe = {top_sexe: 0, right_sexe: 1, bottom_sexe: 6, left_sexe: 1},
            width_sexe = 565, // was 960
            //height = 1500 - margin.top - margin.bottom; // was 500
            height_sexe = 500; // UBS Example
		var fill_sexe = d3.scale.ordinal()
            .domain(d3.range(<?php echo '3'; ?>))
            .range([<?php echo "'#ffa101','#999999','#ff690a'"; ?>]);
		
        var formatNumber_sexe = d3.format(",.1f"),
            format_sexe = function(d) { return formatNumber_sexe(d).replace(".",","); },
            color_sexe = d3.scale.category20();
			
		var formatNumber2_sexe = d3.format(","),
            format2_sexe = function(d) { return formatNumber2_sexe(d); },
            color2_sexe = d3.scale.category20();
		
		var tip_sexe = d3.tip()
		    .attr('class', 'd3-tip')
		    .html(function(d) {
			return '<table style=" border:0px"><tr>><td style=" color:#444; padding: 10px; font-weight:bold; font-size:14px; padding-top:0px;">Asignación</td><td style=" color:#444; padding: 10px; font-weight:bold; font-size:14px;"><center>'+ d.source.name.replace('Baixa','Categoría baja').replace('Mitjà','Nivel medio').replace('Alta','Categoría alta').replace('Baix','Nivel bajo').replace('Mitjana','Categoría media').replace('Alt','Nivel alto') + " → " + d.target.name.replace('Baixa','Categoría baja').replace('Mitjà','Nivel medio').replace('Alta','Categoría alta').replace('Baix','Nivel bajo').replace('Mitjana','Categoría media').replace('Alt','Nivel alto') +'</center></td></tr><tr><td style=" background-color:#fff; color:#444; padding: 10px; color:#ffa101; border-bottom:1px solid #444;">Ocupados</td><td style=" background-color:#fff; color:#444; padding: 10px; border-bottom:1px solid #444; text-align:right">' + format2_sexe(Math.round(d.ocupats)).replace(',','.') + '</td></tr><tr><td style=" background-color:#fff; color:#444; padding: 10px;color:#ffa101; border-bottom:1px solid #444;">% Oferta  "'+d.source.name.replace('Baixa','Categoría baja').replace('Mitjà','Nivel medio').replace('Alta','Categoría alta').replace('Baix','Nivel bajo').replace('Mitjana','Categoría media').replace('Alt','Nivel alto')+'"</td><td style=" background-color:#fff; color:#444; padding: 10px; border-bottom:1px solid #444; text-align:right">' + format_sexe((d.ocupats/d.ocupats_total_nivell)*100) + '%</td></tr><tr><td style=" background-color:#fff; color:#444; padding: 10px;color:#ffa101; border-bottom:1px solid #444;">% Demanda  "'+d.target.name.replace('Baixa','Categoría baja').replace('Mitjà','Nivel medio').replace('Alta','Categoría alta').replace('Baix','Nivel bajo').replace('Mitjana','Categoría media').replace('Alt','Nivel alto')+'"</td><td style=" background-color:#fff; color:#444; padding: 10px; border-bottom:1px solid #444; text-align:right">' + format_sexe((d.ocupats/d.ocupats_total_categoria)*100) + '%</td></tr></table>';
 		 });
		 
		 var tip2_sexe = d3.tip()
		    .attr('class', 'd3-tip')
		    .html(function(d) {
			var demanda_oferta_sexe;
			if(d.name=='Baix' || d.name=='Mitjà' || d.name=='Alt'){demanda_oferta_sexe='Oferta';}else{demanda_oferta_sexe='Demanda';};
			return '<table style=" border:0px"><tr><td style=" color:#444; padding: 10px; font-weight:bold; font-size:14px;">'+ demanda_oferta_sexe + '</td><td style=" color:#444; padding: 10px; font-weight:bold; font-size:14px;"><center>'+ d.name.replace('Alta','Categoría alta').replace('Baixa','Categoría baja').replace('Mitjà','Nivel medio').replace('Alta','Categoría alta').replace('Baix','Nivel bajo').replace('Mitjana','Categoría media').replace('Alt','Nivel alto') + '</center></td></tr><tr><td style=" background-color:#fff; color:#444; padding: 10px; color:#ffa101; border-bottom:1px solid #444;">Ocupados</td><td style=" background-color:#fff; color:#444; padding: 10px; border-bottom:1px solid #444; text-align:right">' + format2_sexe(Math.round(d.ocupats_total)).replace(',','.') + '</td></tr><tr><td style=" background-color:#fff; color:#444; padding: 10px;color:#ffa101; border-bottom:1px solid #444;">% '+demanda_oferta_sexe+' total</td><td style=" background-color:#fff; color:#444; padding: 10px; border-bottom:1px solid #444; text-align:right">' + format_sexe(d.percentatge).replace('.',',') + '%</td></tr></table>';
 		 });
	
        var svg_sexe = d3.select("#chart2").append("svg")
            .attr("width", width_sexe + margin_sexe.left_sexe + margin_sexe.right_sexe)
            .attr("height", height_sexe + margin_sexe.top_sexe + margin_sexe.bottom_sexe)
            .append("g")
            .attr("transform", "translate(" + margin_sexe.left_sexe + "," + margin_sexe.top_sexe + ")");

        var sankey_sexe = d3.sankey()
            .nodeWidth(25) // was 15
            .nodePadding(5) // was 10
            .size([width_sexe, height_sexe]);

        var path_sexe = sankey_sexe.link();
		
		svg_sexe.call(tip_sexe);
		svg_sexe.call(tip2_sexe);
		
        d3.json("dades_2023/inadequacio_<?php echo $ambit.'_'.$atribut.'_1'; ?>.json", function(energy) {  

          sankey_sexe
              .nodes(energy.nodes)
              .links(energy.links)
              .layout(32); // what is this? iterations

          var link = svg_sexe.append("g").selectAll(".link")
              .data(energy.links)
              .enter().append("path")
              .attr("class", "link")
              .attr("d", path)
			  .on('mouseover', tip_sexe.show)
      		  .on('mouseout', tip_sexe.hide)
              .style("stroke-width", function(d) { if(d.value==0){ return 0}else{ return Math.max(1, d.dy)}; })
              .style("stroke", function(d) { if(d.source.name=='Baix'){index_color_sexe=0;}else if(d.source.name=='Mitjà'){index_color_sexe=1;}else{index_color_sexe=2;}; return d.source.color = fill_sexe(index_color_sexe); })
              .sort(function(a, b) { return b.dy - a.dy; });

          //link.append("title")
              //.html(function(d) { return '<table><tr><td style=" background-color:#444; color:#ffffff">'+ d.source.name + " → " + d.target.name +'</td></tr><tr><td>' + format(d.value) + '%</td></tr></table>'; });
              // title is an SVG standard way of providing tooltips, up to the browser how to render this, so changing the style is tricky
            
          var node_sexe = svg_sexe.append("g").selectAll(".node")
              .data(energy.nodes)
              .enter().append("g")
			  .on('mouseover', tip2_sexe.show)
      		  .on('mouseout', tip2_sexe.hide)
              .attr("class", "node")
              .attr("transform", function(d) { var posicio_sexe; if(d.x<0){d.x=0;}; return "translate(" + d.x + "," + d.y + ")"; 
              })
			  
              .call(d3.behavior.drag()
              .origin(function(d) { return d; })
              .on("dragstart", function() { this.parentNode.appendChild(this); })
              .on("drag", dragmove_sexe));

          node_sexe.append("rect")
              .attr("height", sankey.nodeWidth())
              .attr("width", function(d) { return d.dy; })
              .style("fill", function(d) { if(d.name=='Baix'||d.name=='Baixa'){index_color_sexe=0;}else if(d.name=='Mitjà'||d.name=='Mitjana'){index_color_sexe=1;}else{index_color_sexe=2;}; return d.color = fill_sexe(index_color_sexe); })
              //.style("stroke", function(d) { return d3.rgb(d.color).darker(2); });
                          
          node_sexe.append("text")
              .attr("text-anchor", "middle")
              .attr("x", function (d) { return d.dy / 2 })
              .attr("y", sankey_sexe.nodeWidth() / 2)
              .attr("dy", ".35em")
              .text(function(d) { return d.name.replace('Baixa','Baja').replace('Mitjà','Medio').replace('Alta','Alta').replace('Baix','Bajo').replace('Mitjana','Media').replace('Alt','Alto').replace('Altoa','Alta'); })
              .filter(function(d) { return d.x < width / 2; });
                        
          function dragmove_sexe(d) {
            //d3.select(this).attr("transform", "translate(" + d.x + "," + (d.y = Math.max(0, Math.min(height - d.dy, d3.event.y))) + ")");
           //d3.select(this).attr("transform", "translate(" + (d.x = Math.max(0, Math.min(width_sexe - d.dy, d3.event.x))) + "," + d.y + ")");
            sankey_sexe.relayout();
            link.attr("d", path_sexe);
          }
        });
	
		

        </script>
        
<?php
}else if($atribut=='edat' || $atribut=='nacionalitat' || $atribut=='contracte' || $atribut=='temps'){
?>
<script type="text/javascript">
		$(document).ready(function(){
      $(document).mousemove(function(e){
             var y = e.pageY-0;
            var x = e.pageX+20;
			var x2 = e.pageX-480;
			
			if(x>900){
				$('.d3-tip').css('top', y).css('left', x2);
			}else{
				$('.d3-tip').css('top', y).css('left', x);
			} 
			
      });
    });
	
	//PRIMER GRÀFIC//
	
	var index_color;
		
        var margin = {top: 0, right: 1, bottom: 6, left: 1},
            width = 378, // was 960
            //height = 1500 - margin.top - margin.bottom; // was 500
            height = 500; // UBS Example
		var fill = d3.scale.ordinal()
            .domain(d3.range(<?php echo '3'; ?>))
            .range([<?php echo "'#ffa101','#999999','#ff690a'"; ?>]);
		
        var formatNumber = d3.format(",.1f"),
            format = function(d) { return formatNumber(d).replace(".",","); },
            color = d3.scale.category20();
			
		var formatNumber2 = d3.format(","),
            format2 = function(d) { return formatNumber2(d); },
            color2 = d3.scale.category20();
		
		var tip = d3.tip()
		    .attr('class', 'd3-tip')
		    .html(function(d) {
			return '<table style=" border:0px"><tr>><td style=" color:#444; padding: 10px; font-weight:bold; font-size:14px; padding-top:0px;">Asignación</td><td style=" color:#444; padding: 10px; font-weight:bold; font-size:14px;"><center>'+ d.source.name.replace('Baixa','Categoría baja').replace('Mitjà','Nivel medio').replace('Alta','Categoría alta').replace('Baix','Nivel bajo').replace('Mitjana','Categoría media').replace('Alt','Nivel alto') + " → " + d.target.name.replace('Baixa','Categoría baja').replace('Mitjà','Nivel medio').replace('Alta','Categoría alta').replace('Baix','Nivel bajo').replace('Mitjana','Categoría media').replace('Alt','Nivel alto') +'</center></td></tr><tr><td style=" background-color:#fff; color:#444; padding: 10px; color:#ffa101; border-bottom:1px solid #444;">Ocupados</td><td style=" background-color:#fff; color:#444; padding: 10px; border-bottom:1px solid #444; text-align:right">' + format2(Math.round(d.ocupats)).replace(',','.') + '</td></tr><tr><td style=" background-color:#fff; color:#444; padding: 10px;color:#ffa101; border-bottom:1px solid #444;">% Oferta  "'+d.source.name.replace('Baixa','Categoría baja').replace('Mitjà','Nivel medio').replace('Alta','Categoría alta').replace('Baix','Nivel bajo').replace('Mitjana','Categoría media').replace('Alt','Nivel alto')+'"</td><td style=" background-color:#fff; color:#444; padding: 10px; border-bottom:1px solid #444; text-align:right">' + format((d.ocupats/d.ocupats_total_nivell)*100) + '%</td></tr><tr><td style=" background-color:#fff; color:#444; padding: 10px;color:#ffa101; border-bottom:1px solid #444;">% Demanda  "'+d.target.name.replace('Baixa','Categoría baja').replace('Mitjà','Nivel medio').replace('Alta','Categoría alta').replace('Baix','Nivel bajo').replace('Mitjana','Categoría media').replace('Alt','Nivel alto')+'"</td><td style=" background-color:#fff; color:#444; padding: 10px; border-bottom:1px solid #444; text-align:right">' + format((d.ocupats/d.ocupats_total_categoria)*100) + '%</td></tr></table>';
				
 		 });
		 
		 var tip2 = d3.tip()
		    .attr('class', 'd3-tip')
		    .html(function(d) {
			var demanda_oferta;
			if(d.name=='Baix' || d.name=='Mitjà' || d.name=='Alt'){demanda_oferta='Oferta';}else{demanda_oferta='Demanda';};
			return '<table style=" border:0px"><tr><td style="  color:#444; padding: 10px; font-weight:bold; font-size:14px;">'+ demanda_oferta + '</td><td style=" color:#444; padding: 10px; font-weight:bold; font-size:14px;"><center>'+ d.name.replace('Alta','Categoría alta').replace('Baixa','Categoría baja').replace('Mitjà','Nivel medio').replace('Alta','Categoría alta').replace('Baix','Nivel bajo').replace('Mitjana','Categoría media').replace('Alt','Nivel alto') + '</center></td></tr><tr><td style=" background-color:#fff; color:#444; padding: 10px; color:#ffa101; border-bottom:1px solid #444;">Ocupados</td><td style=" background-color:#fff; color:#444; padding: 10px; border-bottom:1px solid #444; text-align:right">' + format2(Math.round(d.ocupats_total)).replace(',','.') + '</td></tr><tr><td style=" background-color:#fff; color:#444; padding: 10px;color:#ffa101; border-bottom:1px solid #444;">% '+demanda_oferta+' total</td><td style=" background-color:#fff; color:#444; padding: 10px; border-bottom:1px solid #444; text-align:right">' + format(d.percentatge).replace('.',',') + '%</td></tr></table>';
 		 });
	
        var svg = d3.select("#chart1").append("svg")
            .attr("width", width + margin.left + margin.right)
            .attr("height", height + margin.top + margin.bottom)
            .append("g")
            .attr("transform", "translate(" + margin.left + "," + margin.top + ")");

        var sankey = d3.sankey()
            .nodeWidth(25) // was 15
            .nodePadding(5) // was 10
            .size([width, height]);

        var path = sankey.link();
		
		svg.call(tip);
		svg.call(tip2);
		
        d3.json("dades_2023/inadequacio_<?php echo $ambit.'_'.$atribut.'_0'; ?>.json", function(energy) {  

          sankey
              .nodes(energy.nodes)
              .links(energy.links)
              .layout(32); // what is this? iterations

          var link = svg.append("g").selectAll(".link")
              .data(energy.links)
              .enter().append("path")
              .attr("class", "link")
              .attr("d", path)
			  .on('mouseover', tip.show)
      		  .on('mouseout', tip.hide)
              .style("stroke-width", function(d) { if(d.value==0){ return 0}else{ return Math.max(1, d.dy)}; })
              .style("stroke", function(d) { if(d.source.name=='Baix'){index_color=0;}else if(d.source.name=='Mitjà'){index_color=1;}else{index_color=2;}; return d.source.color = fill(index_color); })
              .sort(function(a, b) { return b.dy - a.dy; });

          //link.append("title")
              //.html(function(d) { return '<table><tr><td style=" background-color:#444; color:#ffffff">'+ d.source.name + " → " + d.target.name +'</td></tr><tr><td>' + format(d.value) + '%</td></tr></table>'; });
              // title is an SVG standard way of providing tooltips, up to the browser how to render this, so changing the style is tricky
            
          var node = svg.append("g").selectAll(".node")
              .data(energy.nodes)
              .enter().append("g")
			  .on('mouseover', tip2.show)
      		  .on('mouseout', tip2.hide)
              .attr("class", "node")
              .attr("transform", function(d) { var posicio; if(d.x<0){d.x=0;}; return "translate(" + d.x + "," + d.y + ")"; 
              })
			  
              .call(d3.behavior.drag()
              .origin(function(d) { return d; })
              .on("dragstart", function() { this.parentNode.appendChild(this); })
              .on("drag", dragmove));

          node.append("rect")
              .attr("height", sankey.nodeWidth())
              .attr("width", function(d) { return d.dy; })
              .style("fill", function(d) { if(d.name=='Baix'||d.name=='Baixa'){index_color=0;}else if(d.name=='Mitjà'||d.name=='Mitjana'){index_color=1;}else{index_color=2;}; return d.color = fill(index_color); })
              //.style("stroke", function(d) { return d3.rgb(d.color).darker(2); });
                          
          node.append("text")
              .attr("text-anchor", "middle")
              .attr("x", function (d) { return d.dy / 2 })
              .attr("y", sankey.nodeWidth() / 2)
              .attr("dy", ".35em")
              .text(function(d) { return d.name.replace('Baixa','Baja').replace('Mitjà','Medio').replace('Alta','Alta').replace('Baix','Bajo').replace('Mitjana','Media').replace('Alt','Alto').replace('Altoa','Alta'); })
              .filter(function(d) { return d.x < width / 2; });
                        
          function dragmove(d) {
            //d3.select(this).attr("transform", "translate(" + d.x + "," + (d.y = Math.max(0, Math.min(height - d.dy, d3.event.y))) + ")");
            //d3.select(this).attr("transform", "translate(" + (d.x = Math.max(0, Math.min(width - d.dy, d3.event.x))) + "," + d.y + ")");
            sankey.relayout();
            link.attr("d", path);
          }
        });
		
		
		//SEGON GRÀFIC//
		
		var index_color_edat;
		
        var margin_edat = {top_edat: 0, right_edat: 1, bottom_edat: 6, left_edat: 1},
            width_edat = 378, // was 960
            //height = 1500 - margin.top - margin.bottom; // was 500
            height_edat = 500; // UBS Example
		var fill_edat = d3.scale.ordinal()
            .domain(d3.range(<?php echo '3'; ?>))
            .range([<?php echo "'#ffa101','#999999','#ff690a'"; ?>]);
		
        var formatNumber_edat = d3.format(",.1f"),
            format_edat = function(d) { return formatNumber_edat(d).replace(".",","); },
            color_edat = d3.scale.category20();
			
		var formatNumber2_edat = d3.format(","),
            format2_edat = function(d) { return formatNumber2_edat(d); },
            color2_edat = d3.scale.category20();
		
		var tip_edat = d3.tip()
		    .attr('class', 'd3-tip')
		    .html(function(d) {
			return '<table style=" border:0px"><tr>><td style=" color:#444; padding: 10px; font-weight:bold; font-size:14px; padding-top:0px;">Asignación</td><td style=" color:#444; padding: 10px; font-weight:bold; font-size:14px;"><center>'+ d.source.name.replace('Baixa','Categoría baja').replace('Mitjà','Nivel medio').replace('Alta','Categoría alta').replace('Baix','Nivel bajo').replace('Mitjana','Categoría media').replace('Alt','Nivel alto') + " → " + d.target.name.replace('Baixa','Categoría baja').replace('Mitjà','Nivel medio').replace('Alta','Categoría alta').replace('Baix','Nivel bajo').replace('Mitjana','Categoría media').replace('Alt','Nivel alto') +'</center></td></tr><tr><td style=" background-color:#fff; color:#444; padding: 10px; color:#ffa101; border-bottom:1px solid #444;">Ocupados</td><td style=" background-color:#fff; color:#444; padding: 10px; border-bottom:1px solid #444; text-align:right">' + format2_edat(Math.round(d.ocupats)).replace(',','.') + '</td></tr><tr><td style=" background-color:#fff; color:#444; padding: 10px;color:#ffa101; border-bottom:1px solid #444;">% Oferta  "'+d.source.name.replace('Baixa','Categoría baja').replace('Mitjà','Nivel medio').replace('Alta','Categoría alta').replace('Baix','Nivel bajo').replace('Mitjana','Categoría media').replace('Alt','Nivel alto')+'"</td><td style=" background-color:#fff; color:#444; padding: 10px; border-bottom:1px solid #444; text-align:right">' + format_edat((d.ocupats/d.ocupats_total_nivell)*100) + '%</td></tr><tr><td style=" background-color:#fff; color:#444; padding: 10px;color:#ffa101; border-bottom:1px solid #444;">% Demanda  "'+d.target.name.replace('Baixa','Categoría baja').replace('Mitjà','Nivel medio').replace('Alta','Categoría alta').replace('Baix','Nivel bajo').replace('Mitjana','Categoría media').replace('Alt','Nivel alto')+'"</td><td style=" background-color:#fff; color:#444; padding: 10px; border-bottom:1px solid #444; text-align:right">' + format_edat((d.ocupats/d.ocupats_total_categoria)*100) + '%</td></tr></table>';

 		 });
		 
		 var tip2_edat = d3.tip()
		    .attr('class', 'd3-tip')
		    .html(function(d) {
			var demanda_oferta_edat;
			if(d.name=='Baix' || d.name=='Mitjà' || d.name=='Alt'){demanda_oferta_edat='Oferta';}else{demanda_oferta_edat='Demanda';};
			return '<table style=" border:0px"><tr><td style=" color:#444; padding: 10px; font-weight:bold; font-size:14px;">'+ demanda_oferta_edat + '</td><td style=" color:#444; padding: 10px; font-weight:bold; font-size:14px;"><center>'+ d.name.replace('Alta','Categoría alta').replace('Baixa','Categoría baja').replace('Mitjà','Nivel medio').replace('Alta','Categoría alta').replace('Baix','Nivel bajo').replace('Mitjana','Categoría media').replace('Alt','Nivel alto') + '</center></td></tr><tr><td style=" background-color:#fff; color:#444; padding: 10px; color:#ffa101; border-bottom:1px solid #444;">Ocupados</td><td style=" background-color:#fff; color:#444; padding: 10px; border-bottom:1px solid #444; text-align:right">' + format2_edat(Math.round(d.ocupats_total)).replace(',','.') + '</td></tr><tr><td style=" background-color:#fff; color:#444; padding: 10px;color:#ffa101; border-bottom:1px solid #444;">% '+demanda_oferta_edat+' total</td><td style=" background-color:#fff; color:#444; padding: 10px; border-bottom:1px solid #444; text-align:right">' + format_edat(d.percentatge).replace('.',',') + '%</td></tr></table>';
 		 });
	
        var svg_edat = d3.select("#chart2").append("svg")
            .attr("width", width_edat + margin_edat.left_edat + margin_edat.right_edat)
            .attr("height", height_edat + margin_edat.top_edat + margin_edat.bottom_edat)
            .append("g")
            .attr("transform", "translate(" + margin_edat.left_edat + "," + margin_edat.top_edat + ")");

        var sankey_edat = d3.sankey()
            .nodeWidth(25) // was 15
            .nodePadding(5) // was 10
            .size([width_edat, height_edat]);

        var path_edat = sankey_edat.link();
		
		svg_edat.call(tip_edat);
		svg_edat.call(tip2_edat);
		
        d3.json("dades_2023/inadequacio_<?php echo $ambit.'_'.$atribut.'_1'; ?>.json", function(energy) {  

          sankey_edat
              .nodes(energy.nodes)
              .links(energy.links)
              .layout(32); // what is this? iterations

          var link = svg_edat.append("g").selectAll(".link")
              .data(energy.links)
              .enter().append("path")
              .attr("class", "link")
              .attr("d", path)
			  .on('mouseover', tip_edat.show)
      		  .on('mouseout', tip_edat.hide)
              .style("stroke-width", function(d) { if(d.value==0){ return 0}else{ return Math.max(1, d.dy)}; })
              .style("stroke", function(d) { if(d.source.name=='Baix'){index_color_edat=0;}else if(d.source.name=='Mitjà'){index_color_edat=1;}else{index_color_edat=2;}; return d.source.color = fill_edat(index_color_edat); })
              .sort(function(a, b) { return b.dy - a.dy; });

          //link.append("title")
              //.html(function(d) { return '<table><tr><td style=" background-color:#444; color:#ffffff">'+ d.source.name + " → " + d.target.name +'</td></tr><tr><td>' + format(d.value) + '%</td></tr></table>'; });
              // title is an SVG standard way of providing tooltips, up to the browser how to render this, so changing the style is tricky
            
          var node_edat = svg_edat.append("g").selectAll(".node")
              .data(energy.nodes)
              .enter().append("g")
			  .on('mouseover', tip2_edat.show)
      		  .on('mouseout', tip2_edat.hide)
              .attr("class", "node")
              .attr("transform", function(d) { var posicio_edat; if(d.x<0){d.x=0;}; return "translate(" + d.x + "," + d.y + ")"; 
              })
			  
              .call(d3.behavior.drag()
              .origin(function(d) { return d; })
              .on("dragstart", function() { this.parentNode.appendChild(this); })
              .on("drag", dragmove_edat));

          node_edat.append("rect")
              .attr("height", sankey.nodeWidth())
              .attr("width", function(d) { return d.dy; })
              .style("fill", function(d) { if(d.name=='Baix'||d.name=='Baixa'){index_color_edat=0;}else if(d.name=='Mitjà'||d.name=='Mitjana'){index_color_edat=1;}else{index_color_edat=2;}; return d.color = fill_edat(index_color_edat); })
              //.style("stroke", function(d) { return d3.rgb(d.color).darker(2); });
                          
          node_edat.append("text")
              .attr("text-anchor", "middle")
              .attr("x", function (d) { return d.dy / 2 })
              .attr("y", sankey_edat.nodeWidth() / 2)
              .attr("dy", ".35em")
              .text(function(d) { return d.name.replace('Baixa','Baja').replace('Mitjà','Medio').replace('Alta','Alta').replace('Baix','Bajo').replace('Mitjana','Media').replace('Alt','Alto').replace('Altoa','Alta'); })
              .filter(function(d) { return d.x < width / 2; });
                        
          function dragmove_edat(d) {
            //d3.select(this).attr("transform", "translate(" + d.x + "," + (d.y = Math.max(0, Math.min(height - d.dy, d3.event.y))) + ")");
            //d3.select(this).attr("transform", "translate(" + (d.x = Math.max(0, Math.min(width_edat - d.dy, d3.event.x))) + "," + d.y + ")");
            sankey_edat.relayout();
            link.attr("d", path_edat);
          }
        });
		
		
		//TERCER GRÀFIC//
		
		var index_color_edat_1;
		
        var margin_edat_1 = {top_edat_1: 0, right_edat_1: 1, bottom_edat_1: 6, left_edat_1: 1},
            width_edat_1 = 378, // was 960
            //height = 1500 - margin.top - margin.bottom; // was 500
            height_edat_1 = 500; // UBS Example
		var fill_edat_1 = d3.scale.ordinal()
            .domain(d3.range(<?php echo '3'; ?>))
            .range([<?php echo "'#ffa101','#999999','#ff690a'"; ?>]);
		
        var formatNumber_edat_1 = d3.format(",.1f"),
            format_edat_1 = function(d) { return formatNumber_edat_1(d).replace(".",","); },
            color_edat_1 = d3.scale.category20();
			
		var formatNumber2_edat_1 = d3.format(","),
            format2_edat_1 = function(d) { return formatNumber2_edat_1(d); },
            color2_edat_1 = d3.scale.category20();
		
		var tip_edat_1 = d3.tip()
		    .attr('class', 'd3-tip')
		    .html(function(d) {
			return '<table style=" border:0px"><tr>><td style=" color:#444; padding: 10px; font-weight:bold; font-size:14px; padding-top:0px;">Asignación</td><td style=" color:#444; padding: 10px; font-weight:bold; font-size:14px;"><center>'+ d.source.name.replace('Baixa','Categoría baja').replace('Mitjà','Nivel medio').replace('Alta','Categoría alta').replace('Baix','Nivel bajo').replace('Mitjana','Categoría media').replace('Alt','Nivel alto') + " → " + d.target.name.replace('Baixa','Categoría baja').replace('Mitjà','Nivel medio').replace('Alta','Categoría alta').replace('Baix','Nivel bajo').replace('Mitjana','Categoría media').replace('Alt','Nivel alto') +'</center></td></tr><tr><td style=" background-color:#fff; color:#444; padding: 10px; color:#ffa101; border-bottom:1px solid #444;">Ocupados</td><td style=" background-color:#fff; color:#444; padding: 10px; border-bottom:1px solid #444; text-align:right">' + format2_edat_1(Math.round(d.ocupats)).replace(',','.') + '</td></tr><tr><td style=" background-color:#fff; color:#444; padding: 10px;color:#ffa101; border-bottom:1px solid #444;">% Oferta  "'+d.source.name.replace('Baixa','Categoría baja').replace('Mitjà','Nivel medio').replace('Alta','Categoría alta').replace('Baix','Nivel bajo').replace('Mitjana','Categoría media').replace('Alt','Nivel alto')+'"</td><td style=" background-color:#fff; color:#444; padding: 10px; border-bottom:1px solid #444; text-align:right">' + format_edat_1((d.ocupats/d.ocupats_total_nivell)*100) + '%</td></tr><tr><td style=" background-color:#fff; color:#444; padding: 10px;color:#ffa101; border-bottom:1px solid #444;">% Demanda  "'+d.target.name.replace('Baixa','Categoría baja').replace('Mitjà','Nivel medio').replace('Alta','Categoría alta').replace('Baix','Nivel bajo').replace('Mitjana','Categoría media').replace('Alt','Nivel alto')+'"</td><td style=" background-color:#fff; color:#444; padding: 10px; border-bottom:1px solid #444; text-align:right">' + format_edat_1((d.ocupats/d.ocupats_total_categoria)*100) + '%</td></tr></table>';
 		 });
		 
		 var tip2_edat_1 = d3.tip()
		    .attr('class', 'd3-tip')
		    .html(function(d) {
			var demanda_oferta_edat_1;
			if(d.name=='Baix' || d.name=='Mitjà' || d.name=='Alt'){demanda_oferta_edat_1='Oferta';}else{demanda_oferta_edat_1='Demanda';};
			return '<table style=" border:0px"><tr><td style=" color:#444; padding: 10px; font-weight:bold; font-size:14px;">'+ demanda_oferta_edat_1 + '</td><td style=" color:#444; padding: 10px; font-weight:bold; font-size:14px;"><center>'+ d.name.replace('Alta','Categoría alta').replace('Baixa','Categoría baja').replace('Mitjà','Nivel medio').replace('Alta','Categoría alta').replace('Baix','Nivel bajo').replace('Mitjana','Categoría media').replace('Alt','Nivel alto') + '</center></td></tr><tr><td style=" background-color:#fff; color:#444; padding: 10px; color:#ffa101; border-bottom:1px solid #444;">Ocupados</td><td style=" background-color:#fff; color:#444; padding: 10px; border-bottom:1px solid #444; text-align:right">' + format2_edat_1(Math.round(d.ocupats_total)).replace(',','.') + '</td></tr><tr><td style=" background-color:#fff; color:#444; padding: 10px;color:#ffa101; border-bottom:1px solid #444;">% '+demanda_oferta_edat_1+' total</td><td style=" background-color:#fff; color:#444; padding: 10px; border-bottom:1px solid #444; text-align:right">' + format_edat_1(d.percentatge).replace('.',',') + '%</td></tr></table>';
 		 });
	
        var svg_edat_1 = d3.select("#chart3").append("svg")
            .attr("width", width_edat_1 + margin_edat_1.left_edat_1 + margin_edat_1.right_edat_1)
            .attr("height", height_edat_1 + margin_edat_1.top_edat_1 + margin_edat_1.bottom_edat_1)
            .append("g")
            .attr("transform", "translate(" + margin_edat_1.left_edat_1 + "," + margin_edat_1.top_edat_1 + ")");

        var sankey_edat_1 = d3.sankey()
            .nodeWidth(25) // was 15
            .nodePadding(5) // was 10
            .size([width_edat_1, height_edat_1]);

        var path_edat_1 = sankey_edat_1.link();
		
		svg_edat_1.call(tip_edat_1);
		svg_edat_1.call(tip2_edat_1);
		
        d3.json("dades_2023/inadequacio_<?php echo $ambit.'_'.$atribut.'_2'; ?>.json", function(energy) {  

          sankey_edat_1
              .nodes(energy.nodes)
              .links(energy.links)
              .layout(32); // what is this? iterations

          var link = svg_edat_1.append("g").selectAll(".link")
              .data(energy.links)
              .enter().append("path")
              .attr("class", "link")
              .attr("d", path)
			  .on('mouseover', tip_edat_1.show)
      		  .on('mouseout', tip_edat_1.hide)
              .style("stroke-width", function(d) { if(d.value==0){ return 0}else{ return Math.max(1, d.dy)}; })
              .style("stroke", function(d) { if(d.source.name=='Baix'){index_color_edat_1=0;}else if(d.source.name=='Mitjà'){index_color_edat_1=1;}else{index_color_edat_1=2;}; return d.source.color = fill_edat_1(index_color_edat_1); })
              .sort(function(a, b) { return b.dy - a.dy; });

          //link.append("title")
              //.html(function(d) { return '<table><tr><td style=" background-color:#444; color:#ffffff">'+ d.source.name + " → " + d.target.name +'</td></tr><tr><td>' + format(d.value) + '%</td></tr></table>'; });
              // title is an SVG standard way of providing tooltips, up to the browser how to render this, so changing the style is tricky
            
          var node_edat_1 = svg_edat_1.append("g").selectAll(".node")
              .data(energy.nodes)
              .enter().append("g")
			  .on('mouseover', tip2_edat_1.show)
      		  .on('mouseout', tip2_edat_1.hide)
              .attr("class", "node")
              .attr("transform", function(d) { var posicio_edat_1; if(d.x<0){d.x=0;}; return "translate(" + d.x + "," + d.y + ")"; 
              })
			  
              .call(d3.behavior.drag()
              .origin(function(d) { return d; })
              .on("dragstart", function() { this.parentNode.appendChild(this); })
              .on("drag", dragmove_edat_1));

          node_edat_1.append("rect")
              .attr("height", sankey.nodeWidth())
              .attr("width", function(d) { return d.dy; })
              .style("fill", function(d) { if(d.name=='Baix'||d.name=='Baixa'){index_color_edat_1=0;}else if(d.name=='Mitjà'||d.name=='Mitjana'){index_color_edat_1=1;}else{index_color_edat_1=2;}; return d.color = fill_edat_1(index_color_edat_1); })
              //.style("stroke", function(d) { return d3.rgb(d.color).darker(2); });
                          
          node_edat_1.append("text")
              .attr("text-anchor", "middle")
              .attr("x", function (d) { return d.dy / 2 })
              .attr("y", sankey_edat_1.nodeWidth() / 2)
              .attr("dy", ".35em")
              .text(function(d) { return d.name.replace('Baixa','Baja').replace('Mitjà','Medio').replace('Alta','Alta').replace('Baix','Bajo').replace('Mitjana','Media').replace('Alt','Alto').replace('Altoa','Alta'); })
              .filter(function(d) { return d.x < width / 2; });
                        
          function dragmove_edat_1(d) {
            //d3.select(this).attr("transform", "translate(" + d.x + "," + (d.y = Math.max(0, Math.min(height - d.dy, d3.event.y))) + ")");
            //d3.select(this).attr("transform", "translate(" + (d.x = Math.max(0, Math.min(width_edat_1 - d.dy, d3.event.x))) + "," + d.y + ")");
            sankey_edat_1.relayout();
            link.attr("d", path_edat_1);
          }
        });
	
		

        </script>
   
<?php
}
?>    
<div class="selector"> 
<?php
 if($ambit==10){
 	echo '<table style="width:1170px; position:relative; top:-7px">';
 }else{
 	echo '<table style="width:490px; position:relative; top:-7px">';
 }
?>

	<tr>
        <td style="width:440px;">
            <form id="form1" name="form1" style="margin:10px;">&Aacute;mbito productivo:  
                <select id="enterprisebox" onChange="javascript:valueselect(this)" style="width:280px; font-family: Inter,Arial,sans-serif;" >
                    <option id="cap" disabled>Selecciona uno </option>
                    <?php
                        for($i=0;$i<count($noms_ambits);$i++){
                            echo "<option value='".$i."' "; if($i==$ambit){echo"selected";}; echo">".$noms_ambits[$i]."</option>";
                        }
                    ?>
                    
                </select>
            </form>
        </td>	
        
        <?php 
		if($ambit==10){
		echo '<td style="width:30px;"><center><a href="inadequacio_2023.php?ambit=10&atribut="><img src="//impulsabalears.org/images/talent_tornar.gif" style="width:20px; margin-top:3px; margin-left:-30px" title="Volver a total ámbitos" alt="Volver a total ámbitos"></a></center></td>';
		}else if($ambit<10){
		echo '<td style="width:30px;"><center><a href="inadequacio_2023.php?ambit=10&atribut="><img src="//impulsabalears.org/images/talent_tornar.gif" style="width:20px; margin-top:0px; margin-left:-37px; float:left" title="Volver a total ámbitos" alt="Volver a total ámbitos"></a></center></td>';
		}
		?>
        
        <?php
		
        if($ambit==10){
			echo '<td style="width:200px; text-align:right">Perfil sociodemogr&aacute;fico: </td><td style="width:50px"><a href="inadequacio_2023.php?atribut=sexe"><img src="//impulsabalears.org/images/talent_sexe.gif" style="width:30px; margin-top:3px;" title="Sexo" alt="Sexo"></a></td><td style="width:50px"><a href="inadequacio_2023.php?atribut=edat"><img src="//impulsabalears.org/images/talent_edat.gif" style="width:30px; margin-top:3px;" title="Edad" alt="Edad"></a></td><td style="width:50px"><a href="inadequacio_2023.php?atribut=nacionalitat"><img src="//impulsabalears.org/images/talent_nacionalitat.gif" style="width:30px; margin-top:3px;" title="Nacionalidad" alt="Macionalidad"></a></td><td style="width:200px; text-align:right">Condiciones laborales:</td><td style="width:50px"><a href="inadequacio_2023.php?atribut=contracte"><img src="//impulsabalears.org/images/talent_contracte.gif" style="width:30px; margin-top:3px;" title="Tipo de contrato" alt="Tipo de contrato"></a></td><td style="width:50px"><a href="inadequacio_2023.php?atribut=jornada"><img src="//impulsabalears.org/images/talent_jornada.gif" style="width:30px; margin-top:3px;" title="Tipo de jornada" alt="Tipo de jornada"></a></td><td style="width:50px"><a href="inadequacio_2023.php?atribut=temps"><img src="//impulsabalears.org/images/talent_temps.gif" style="width:30px; margin-top:3px;" title="Tiempo en la empresa" alt="Tiempo en la empresa"></a></td>';
		}
		
		?>
    </tr>
</table> 

<?php


	echo '<div id="openModal_'.$array_ambit[0]['codi_sector'].'_'.$array_ambit[0]['paraula_clau'].'" class="modalDialog">';
	
	if(empty($atribut)){
		echo '<div style="width:670px"><a href="#close" title="Close" class="close">X</a><center><p style="color:#ffffff#444; font-weight:bold; font-size:15px; padding:10px; margin-bottom:10px">';
	}else{
		echo '<div style="width:1130px; height:500px;"><a href="#close" title="Close" class="close">X</a><center><p style="color:#ffffff#444; font-weight:bold; font-size:15px; padding:10px; margin-bottom:10px">';
	}
	
	if(empty($atribut)){
		echo $array_ambit[0]['nom_sector'];
	}else if($atribut=='sexe' || $atribut=='jornada'){
		echo strtoupper(ucfirst(str_replace($array_cat,$array_esp,$array_ambit[0]['paraula_clau'])));
	}else{
		echo strtoupper(ucfirst(str_replace($array_cat,$array_esp,$array_ambit[0]['paraula_clau'])));
	}
	
	echo '</p></center>';
	if(empty($atribut)){
		
		echo '<div id="container_'.$array_ambit[0]['codi_sector'].'_'.$array_ambit[0]['paraula_clau'].'"></div>';
	}else if($atribut=='sexe' || $atribut=='jornada'){
	echo '<div>
    <table style="width:100%"><tr><td style="width:50%; background:#ffa101; color:#fff"><center>'.str_replace($array_cat,$array_esp,$array_ambit[0]['nom_sector']).'</center></td><td style="width:50%; background:#ffa101; color:#fff"><center>'.str_replace($array_cat,$array_esp,$array_ambit[1]['nom_sector']).'</center></td></tr></table></td></tr></table>
          
    </div>';
		echo '<div id="container_'.$array_ambit[0]['codi_sector'].'_'.$array_ambit[0]['paraula_clau'].'_0" style="width:50%; position:absolute; top:100px; left:0px"></div>';
		echo '<div id="container_'.$array_ambit[1]['codi_sector'].'_'.$array_ambit[1]['paraula_clau'].'_1" style="width:50%; position:absolute; top:100px; left:50%"></div>';
	
	}else{
	echo '<div>
    <table style="width:100%"><tr><td style="width:33%; background:#ffa101; color:#fff"><center>'.str_replace($array_cat,$array_esp,$array_ambit[0]['nom_sector']).'</center></td><td style="width:33%; background:#ffa101; color:#fff"><center>'.str_replace($array_cat,$array_esp,$array_ambit[1]['nom_sector']).'</center></td><td style="width:33%; background:#ffa101; color:#fff"><center>'.str_replace($array_cat,$array_esp,$array_ambit[2]['nom_sector']).'</center></td></tr></table></td></tr></table>
          
    </div>';
		echo '<div id="container_'.$array_ambit[0]['codi_sector'].'_'.$array_ambit[0]['paraula_clau'].'_0" style="width:33%; position:absolute; top:100px; left:0px"></div>';
		echo '<div id="container_'.$array_ambit[1]['codi_sector'].'_'.$array_ambit[1]['paraula_clau'].'_1" style="width:33%; position:absolute; top:100px; left:33%"></div>';
		echo '<div id="container_'.$array_ambit[2]['codi_sector'].'_'.$array_ambit[2]['paraula_clau'].'_2" style="width:33%; position:absolute; top:100px; left:66%"></div>';
	
	}
	
	echo '</div></div>';

?>
    
</div>
  </body>
</html>