<?php
$tipus = 1;
if ( !empty( $_GET[ 'tipus' ] ) )
	$tipus = $_GET[ 'tipus' ];


/**********************************************/
/* 	0 --> Rendibilitat
	1 --> Eficiència
	2 --> Equilibri financer
/**********************************************/
?>
<!doctype html>
<html>
<head>
	<title>i|focus - Economía azul</title>
	<meta http-equiv="Content-Type" content="text/html;charset=utf-8">
	<link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap"/>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<style type="text/css">
	body {
    font-family: Inter,Arial,sans-serif;
    font-weight: normal;
    font-size: 16px;
}
div.tooltip {
    position: absolute;
    text-align: center;
    width: 220px;
    padding: 5px;
    font-family: Inter,Arial,sans-serif;
    font-size: 12px;/*  pointer-events: none;	This line needs to be removed */
}
.contingut_clusters {
    border: 0px solid #ccc;
    width: 330px;
    position: absolute;
    top: 25px;
    left: 780px;
    padding-left: 10px;
    padding-right: 10px;
    padding-bottom: 10px;
    z-index: 100;
}
#container {
    min-width: 300px;
    max-width: 1140px;
    height: 500px;
    margin: 1em auto;
    text-align: center;
    align-content: center !important;
}
.cercle {
    width: 516px;
    height: 516px;
    border: 1px solid #444;
    border-radius: 50%;
    background-color: #fff;
    padding: 2px;
    margin-left: 300.5px;
}
.highcharts-title {
    color: #ffa101;
    font-size: 18px;
    text-align: middle;
}
.highcharts-tooltip>span {
    background: rgba(255, 255, 255, 0.85);
    border: 1px solid silver;
    border-radius: 3px;
    /*box-shadow: 1px 1px 2px #888;*/
    padding: 5px;
    width: 250px;
}
.botons {
    width: 150px;
    margin: 0 auto;
    /*background:#eee; */
    position: relative;
    float: left;
    margin-right: 50px;
}
.numeric {
    height: 30px;
    width: 30px;
    display: table-cell;
    text-align: center;
    font-size: 16px;
    vertical-align: middle;
    color: #ffa101;
    border-radius: 50%;
    border: 1px solid #444;
    display: inline-block;
    z-index: 1;
    background-color: #fff;
}
.boto {
    width: 150px;
    height: 30px;
    display: inline-block;
    vertical-align: middle;
    position: absolute;
    font-size: 12px;
    border: 1px solid #444;
    margin-left: -12px;
    border-left: 0px;
    text-align: center;
    z-index: -100;
    vertical-align: middle !important;
}
.g-buttons {
    position: absolute;
    top: 630px;
    left: 250px;
}
.g-buttons .g-button {
    width: 15em;
    border: solid 1px #ffa101;
}
.g-buttons .g-button:hover {
    border-color: #ccc;
    border-bottom-color: #bbb;
    color: #444;
}
.g-button {
    background: #fff;
    border: none;
    border-radius: 3px;
    border-bottom-color: #ccc;
    color: #ffa101;
    cursor: pointer;
    font: inherit;
    font-size: 15px;
    line-height: 18px;
    margin: 0 -1px 0 0;
    padding: 8px 2px;
    white-space: nowrap;
}
.g-buttons .g-button.g-active, .g-buttons .g-button:active {
    background: #ffa101;
    border-color: #ffa101;
    border-top-color: #ffa101;
    color: #fff;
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

.modalpopup{
  display: none; 
  position:absolute;
  margin-top: 190px; 
  margin-left: 850px; 
  z-index: 100; 
  box-shadow: 0px 0px 4px 4px #ccc;
  padding:15px;

}

table{
  border-spacing:0px;
}

</style>
<link rel="stylesheet" type="text/css" href="css/base.css">
<link rel="stylesheet" type="text/css" href="css/overlays.css">
<link rel="stylesheet" type="text/css" href="css/color_key.css">
<script src="https://code.jquery.com/jquery-2.1.3.min.js"></script>
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/variable-pie.js"></script>
<script type="text/javascript">
	function canvia_grafic( tipus ) {
		if ( tipus > 0 )
			document.location.href = "diferencials_gestio.php?tipus=" + tipus;
	}
	$(document).ready(function(){
			$('.imatge').hide();
			$('.imatge').fadeIn(1500);
	});
</script>

<body>
	<!-- HOVERS -->
	<div id="hover_0" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px;">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center; font-weight:bold;">RECURSOS MARINOS VIVOS</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;font-size:12px; font-style: italic; text-align: justify">Actividades relacionadas con la pesca, la acuicultura y el procesado y comercialización de alimentos basados en productos del mar.</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">VAB</span>
				</td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">92,56 M€</span>
				</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Empresas</span>
				</td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">290</span>
				</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Trabajadores</span>
				</td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">2.071</span>
				</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px;">* Periodo de referencia: 2018 (excepto VAB, 2017)</td>
			</tr>
		</table>
	</div>
	<div id="hover_1" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px;">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center; font-weight:bold;">RECURSOS MINERALES Y ENERGÍA</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;font-size:12px; font-style: italic; text-align: justify">Actividades relacionadas con la extracción de petróleo, gas, arena y otros minerales del fondo marino.</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">VAB</span>
				</td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">31,40 M€</span>
				</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Empresas</span>
				</td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">32</span>
				</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Trabajadores</span>
				</td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">248</span>
				</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px;">* Periodo de referencia: 2018 (excepto VAB, 2017)</td>
			</tr>
		</table>
	</div>
	<div id="hover_2" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px;">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center; font-weight:bold;">LABORES PORTUARIAS</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;font-size:12px; font-style: italic; text-align: justify">Actividades relacionadas con los servicios anexos al transporte marítimo, la manipulación y el almacenamiento de mercancías y la construcción de obras hidráulicas.</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">VAB</span>
				</td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">84,38 M€</span>
				</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Empresas</span>
				</td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">70</span>
				</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Trabajadores</span>
				</td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">964</span>
				</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px;">* Periodo de referencia: 2018 (excepto VAB, 2017)</td>
			</tr>
		</table>
	</div>
	<div id="hover_3" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px;">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center; font-weight:bold;">CONSTRUCCIÓN Y REPARACIÓN DE EMBARCACIONES</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;font-size:12px; font-style: italic; text-align: justify">Actividades relacionadas con la construcción, reparación y mantenimiento de naves y la manufactura de equipo textil, mecánico y deportivo.</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">VAB</span>
				</td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">162,75 M€</span>
				</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Empresas</span>
				</td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">428</span>
				</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Trabajadores</span>
				</td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">3.403</span>
				</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px;">* Periodo de referencia: 2018 (excepto VAB, 2017)</td>
			</tr>
		</table>
	</div>
	<div id="hover_4" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px;">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center; font-weight:bold;">TRANSPORTE MARÍTIMO</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;font-size:12px; font-style: italic; text-align: justify">Actividades relacionadas con el transporte de pasajeros y mercancías por vía marítima, alquiler de medios de navegación y prestación de servicios auxiliares.</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">VAB</span>
				</td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">111,54 M€</span>
				</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Empresas</span>
				</td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">544</span>
				</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Trabajadores</span>
				</td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">2.160</span>
				</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px;">* Periodo de referencia: 2018 (excepto VAB, 2017)</td>
			</tr>
		</table>
	</div>
	<div id="hover_5" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px;">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center; font-weight:bold;">TURISMO DE COSTA</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;font-size:12px; font-style: italic; text-align: justify">Actividades relacionadas con el alojamiento en establecimientos turísticos, el transporte de pasajeros, la restauración y el comercio de bienes culturales y de entretenimiento.</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">VAB</span>
				</td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">4.673,23 M€</span>
				</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Empresas</span>
				</td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">5.301</span>
				</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Trabajadores</span>
				</td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">80.094</span>
				</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px;">* Periodo de referencia: 2018 (excepto VAB, 2017)</td>
			</tr>
		</table>
	</div>
	<!-- FI HOVERS -->
	<div id="container" style="margin-top: 45px; text-align: center">
		
			<!-- font-size:20px;font-family:"Raleway",Helvetica,Arial, Helvetica, sans-serif; -->
			<div class="cercle">
				<svg id="Capa_1" class="imatge" data-name="Capa 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 600 600">
					<defs>
						<style>
							.cls-1 {
								fill: #ffa101;
							}
							
							.cls-2,
							.cls-5 {
								fill: #fff;
							}
							
							.cls-3 {
								fill: #ccc;
							}
							
							.cls-4 {
								fill: #444;
							}
							
							.cls-5 {
								font-size: 20px;
								font-family: "Raleway", Helvetica, Arial, Helvetica, sans-serif;
							}
							
							.cls-6 {
								letter-spacing: -0.092em;
							}
						</style>
					</defs>
					<path class="cls-1" d="M896.5,208v-.5h-2v.5H713.513A299.109,299.109,0,0,1,994.5,10V208Z" transform="translate(-695 -9)" onmouseover="javascript:document.getElementById('hover_0').style.display='block';" onmouseout="javascript:document.getElementById('hover_0').style.display='none';"/>
					<path class="cls-2" d="M993.5,11V207h-98v0H714.937A298.109,298.109,0,0,1,993.5,11M995,9C864.382,9,753.281,92.486,712.094,209H895.5v0h100V9.006c-.167,0-.333-.006-.5-.006Z" transform="translate(-695 -9)"/>
					<path class="cls-1" d="M996.5,208V10.01A299.1,299.1,0,0,1,1276.487,208Z" transform="translate(-695 -9)" onmouseover="javascript:document.getElementById('hover_1').style.display='block';" onmouseout="javascript:document.getElementById('hover_1').style.display='none';"/>
					<path class="cls-2" d="M997.5,11.016a295.788,295.788,0,0,1,171.509,56.053A298.826,298.826,0,0,1,1275.063,207H1095.5v0h-98V11.016m-2-2.01V209h100v0h182.406C1236.772,92.635,1125.9,9.22,995.5,9.006Z" transform="translate(-695 -9)"/>
					<polygon class="cls-3" points="201.5 399.5 201.5 201 300.5 201 300 200.5 301 200.5 300.5 201 399.5 201 399.5 399.5 201.5 399.5" onmouseover="javascript:document.getElementById('hover_3').style.display='block';" onmouseout="javascript:document.getElementById('hover_3').style.display='none';"/>
					<path class="cls-2" d="M1093.5,211V407.5h-196V211h196m2-2h-100v0h-100V409.5h200V209Z" transform="translate(-695 -9)"/>
					<path class="cls-4" d="M995,608A299.115,299.115,0,0,1,713.69,410.5h562.62A299.115,299.115,0,0,1,995,608Z" transform="translate(-695 -9)" onmouseover="javascript:document.getElementById('hover_5').style.display='block';" onmouseout="javascript:document.getElementById('hover_5').style.display='none';"/>
					<path class="cls-2" d="M1274.881,411.5a298.14,298.14,0,0,1-559.762,0h559.762m2.848-2H712.271C753.6,525.753,864.568,609,995,609s241.4-83.247,282.729-199.5Z" transform="translate(-695 -9)"/>
					<path class="cls-3" d="M1096.5,408.5V210h180.7a300.048,300.048,0,0,1-.175,198.5Z" transform="translate(-695 -9)" onmouseover="javascript:document.getElementById('hover_4').style.display='block';" onmouseout="javascript:document.getElementById('hover_4').style.display='none';"/>
					<path class="cls-2" d="M1276.488,211a299.074,299.074,0,0,1-.174,196.5H1097.5V211h178.988m1.418-2H1095.5V409.5h182.229a301.044,301.044,0,0,0,.177-200.5Z" transform="translate(-695 -9)"/>
					<path class="cls-3" d="M712.978,408.5A300.048,300.048,0,0,1,712.8,210H894.5V408.5Z" transform="translate(-695 -9)" onmouseover="javascript:document.getElementById('hover_2').style.display='block';" onmouseout="javascript:document.getElementById('hover_2').style.display='none';"/>
					<path class="cls-2" d="M893.5,211V407.5H713.686a299.074,299.074,0,0,1-.174-196.5H893.5m2-2H712.094a301.044,301.044,0,0,0,.177,200.5H895.5V209Z" transform="translate(-695 -9)"/><text class="cls-5" transform="translate(142.48 115.147)" onmouseover="javascript:document.getElementById('hover_0').style.display='block';" onmouseout="javascript:document.getElementById('hover_0').style.display='none';">Recursos<tspan x="-20.185" y="25">marinos vivos</tspan></text><text class="cls-5" transform="translate(377.48 114.147)" onmouseover="javascript:document.getElementById('hover_1').style.display='block';" onmouseout="javascript:document.getElementById('hover_1').style.display='none';">Recursos<tspan x="-44.264" y="25">minerales y energía</tspan></text><text class="cls-5" transform="translate(64.003 294.147)" onmouseover="javascript:document.getElementById('hover_2').style.display='block';" onmouseout="javascript:document.getElementById('hover_2').style.display='none';">Labores<tspan x="-7.755" y="25">portuarias</tspan></text><text class="cls-5" transform="translate(230 283.147)" onmouseover="javascript:document.getElementById('hover_3').style.display='block';" onmouseout="javascript:document.getElementById('hover_3').style.display='none';">Construcción y<tspan x="6.093" y="25">reparación de</tspan><tspan x="-1.431" y="50">embarcaciones</tspan></text>
					<text class="cls-5" transform="translate(450.19 295.147)" onmouseover="javascript:document.getElementById('hover_4').style.display='block';" onmouseout="javascript:document.getElementById('hover_4').style.display='none';">
						<tspan class="cls-6">T</tspan>
						<tspan x="9.394" y="0">ransporte</tspan>
						<tspan x="9.372" y="25">marítimo</tspan>
					</text>
					<text class="cls-5" transform="translate(223.622 509.147)" onmouseover="javascript:document.getElementById('hover_5').style.display='block';" onmouseout="javascript:document.getElementById('hover_5').style.display='none';">
						<tspan class="cls-6">T</tspan>
						<tspan x="9.394" y="0">urismo de costa</tspan>
					</text>
				</svg>
			</div>
			<!--<div class="cercle2" onmouseover="javascript:document.getElementById('hover_1').style.display='block';" onmouseout="javascript:document.getElementById('hover_1').style.display='none';">			</div>
			<div class="cercle3" onmouseover="javascript:document.getElementById('hover_2').style.display='block';" onmouseout="javascript:document.getElementById('hover_2').style.display='none';"></div>-->
	
	</div>
	
	<div id="nytg-colorKey" style="margin-top: -365px;">
		<ul class="nytg-colorSwatches">
			<li class="change-increase4 " style="border-radius:50%; width: 16px; height: 16px; border: 1px solid #444"></li>
			<span style="font-size: 14px;">&nbsp;&nbsp;&nbsp;Economía azul</span>
			<p style="font-size: 5px;"> </p>
			<span style="font-size: 14px; font-weight: bold; margin-left: 16px;">&nbsp;&nbsp;&nbsp;&nbsp;5.124,35 M€ VAB</span>
			<p style="font-size: 5px;"> </p>
			<span style="font-size: 14px; font-weight: bold; margin-left: 16px;">&nbsp;&nbsp;&nbsp;&nbsp;6.511 empresas</span>
			<p style="font-size: 5px;"> </p>
			<span style="font-size: 14px; font-weight: bold; margin-left: 16px;">&nbsp;&nbsp;&nbsp;&nbsp;88.441 trabajadores</span>
		</ul>
		<div style="margin-top: 406px;">
		<ul class="nytg-colorSwatches">
			<li class="change-decrease3 " style="border-radius:50%; width: 18px; height: 18px;"></li>
			<span style="font-size: 14px;">&nbsp;&nbsp;&nbsp;Recursos marinos</span>
		</ul>
		<br>
		<ul class="nytg-colorSwatches">
			<li class="change-increase1 " style="border-radius:50%; width: 18px; height: 18px;"></li>
			<span style="font-size: 14px;">&nbsp;&nbsp;&nbsp;Navegación y transporte</span>
		</ul>
		<br>
		<ul class="nytg-colorSwatches">
			<li class="change-increase2 " style="border-radius:50%; width: 18px; height: 18px;"></li>
			<span style="font-size: 14px;">&nbsp;&nbsp;&nbsp;Ocio y turismo</span>
		</ul>
		<br><br>
			</div>
	</div>
	<!--<center>
		<div class="g-buttons">
			<button class="g-button" onClick="javascript:document.location.href='distribucio.php'">1. Distribució</button>
			<button class="g-button" style="border-left:0px;" onClick="javascript:document.location.href='incidencia.php'">2. Incidència</button>
			<button id="vista_tram" class="g-button" data-view="sector" onClick="javascript:document.location.href='diferencials_gestio.php'">3. Diferencials de gestió</button>
		</div>
	</center>-->

	<center>
		<div class="g-buttons">
			<br/><br/><br/>
			<button style="width: 180px;height: 50px;font-size: 13px;border-top-left-radius: 75px;border-bottom-left-radius: 75px;vertical-align: middle;background-color: #fff;border: 1px solid #444;padding-left: 2px;margin-left: 30px; cursor: pointer;outline: none;" onClick="javascript:document.location.href='presencia_es.php'">
				<div style="width: 45px;height: 45px;border-radius:50%;text-align:center;background-color:#ccc;color:#fff;display: table-cell;vertical-align: middle;margin-left: -5px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px;">1</div>
				<div style="margin-top: -30px;float:left;margin-left: 70px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px;">Presencia</div>
			</button>
			<button style="width: 180px;height: 50px;font-size: 13px;border-top-left-radius: 75px;border-bottom-left-radius: 75px;vertical-align: middle;background-color: #fff;border: 1px solid #444;padding-left: 2px;margin-left: 30px; cursor: pointer;outline: none;" onClick="javascript:document.location.href='huella_es.php'">
				<div style="width: 45px;height: 45px;border-radius:50%;text-align:center;background-color:#ccc;color:#fff;display: table-cell;vertical-align: middle;margin-left: -5px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px;">2</div>
				<div style="margin-top: -30px;float:left;margin-left: 55px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px; letter-spacing: -0.1">Huella territorial</div>
			</button>
			<button style="width: 180px;height: 50px;font-size: 13px;border-top-left-radius: 75px;border-bottom-left-radius: 75px;vertical-align: middle;background-color: #fff;border: 1px solid #444;padding-left: 2px;margin-left: 30px; cursor: pointer;outline: none;" onClick="javascript:document.location.href='performance_es.php'">
				<div style="width: 45px;height: 45px;border-radius:50%;text-align:center;background-color:#ccc;color:#fff;display: table-cell;vertical-align: middle;margin-left: -5px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px;">3</div>
				<div style="margin-top: -30px;float:left;margin-left: 70px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px;">Performance</div>
			</button>
		</div>
	</center>
	</br>

</body>
</html>