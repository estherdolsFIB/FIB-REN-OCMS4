<?php 
	$tipus = 1;
	if (!empty($_GET['tipus']))
		$tipus = $_GET['tipus'];


/**********************************************/
/* 	0 --> Rendibilitat
	1 --> Eficiència
	2 --> Equilibri financer
/**********************************************/
?>
<!doctype html>
<html>
<head>
	<title>i|focus - Empresas de alto crecimiento</title>
	<meta http-equiv="Content-Type" content="text/html;charset=utf-8">
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<style type="text/css">
		body{
		  font-family:Inter,Arial,sans-serif;
		  font-weight:normal;
		  font-size:15px;
		}
		
		
		div.tooltip {
		  position: absolute;	
		  text-align: center;	
		  width: 220px;	
			
		  padding: 5px;	
		  font-family: Inter,Arial,sans-serif;
		  font-size:12px;
		  
		 /*  pointer-events: none;	This line needs to be removed */
			
		}
		.contingut_clusters{
			border:0px solid #ccc; 
			width:330px; 
			position:absolute; 
			top:25px; 
			left:780px;
			padding-left:10px;
			padding-right:10px;
			padding-bottom:10px;
			z-index:100;
		}
		#container {
			min-width: 300px;
			max-width: 1140px;
			height: 500px;
			margin: 1em auto;
		}
	
		.cercle {
			width: 500px;
			height: 500px;
			border: 1px solid #444;
			border-radius: 50%;
			background-color: #fff;
			padding: 10px;
		}
		
	
		.cercle2 {
			margin-top: -203px;
			width: 200px;
			height: 200px;
			border: 1px solid #ffa101;
			border-radius: 50%;
			background-color: #ffa101;
		}
		
		.cercle3 {
			margin-top: -83px;
			width: 80px;
			height: 80px;
			border: 1px solid #ffdea1;
			border-radius: 50%;
			background-color: #ffdea1;
		}
	
		.highcharts-title {
			color:#ffa101;
			font-size: 18px;
			text-align:middle;
		}
		.highcharts-tooltip>span {
			background: rgba(255,255,255,0.85);
			border: 1px solid silver;
			border-radius: 3px;
			/*box-shadow: 1px 1px 2px #888;*/
			padding: 5px;
			width: 250px;
		}
	
		.botons{
			width:150px; 
			margin:0 auto; 
			/*background:#eee; */
			position:relative;
			float: left;
			margin-right: 50px;
		}
		.numeric{
			height: 30px;
		  	width: 30px;
		  	display: table-cell;
		  	text-align: center;
		  	font-size:16px;
		  	vertical-align: middle;
			color:#ffa101;
		  	border-radius: 50%;
			border: 1px solid #444;
			display:inline-block;
			z-index: 1;
			background-color: #fff;
		}	

		.boto{
			width:150px; 
			height: 30px;
			display:inline-block; 
			vertical-align: middle;
			position:absolute; 
			font-size: 12px;
			border: 1px solid #444;
			margin-left: -12px;
			border-left: 0px;
			text-align: center;
			z-index: -100;
			vertical-align: middle !important;

		}	
	
	
		.g-buttons {
		  position:absolute;
		  top:630px;
		  left:250px;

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

		.g-buttons .g-button.g-active,
		.g-buttons .g-button:active {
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
		$(document).ready(function(){
			$(".cercle2").hide();
			$(".cercle3").hide();
			
			$(".cercle2").fadeIn(1500);
			
			
			//$(".cercle3").css({"transition-delay": "3s"});
			$(".cercle3").delay(1200).fadeIn(1500);
			
		})
		
		function canvia_grafic(tipus) {
			if (tipus >0)
			document.location.href="diferencials_gestio.php?tipus="+tipus;
		}
	</script>
<body>
	<!-- HOVERS -->
	<div id="hover_0" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px; ">
			<tr fo>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase; font-weight:bold; ">TEJIDO EMPRESARIAL REGIONAL</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;font-size:13px; font-style: italic; text-align: justify">Unidades con más de diez trabajadores</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Num. unidades</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">4.417</span></td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px;">* Periodo de referencia: 2018</td>
			</tr>
		</table>
	</div>
	<div id="hover_1" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px; ">
			<tr fo>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase; font-weight:bold; ">EMPRESAS DE ALTO CRECIMIENTO</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;font-size:13px; font-style: italic; text-align: justify">Unidades con más de diez trabajadores y un incremento anual medio de la facturación y/o empleo superior al 20% durante el último trienio</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Núm. unidades</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">467</span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Tejido regional</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; ">10,6%</span></td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px;">* Periodo de referencia: 2014-2017</td>
			</tr>
		</table>
	</div>
	<div id="hover_2" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px; ">
			<tr fo>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase; font-weight:bold; ">EMPRESAS GACELA</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;font-size:13px; font-style: italic; text-align: justify">Unidades de alto crecimiento con una antigüedad inferior a cinco años</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Núm. unidades</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;">46</span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Empresas de alto crecimiento</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;">1,0%</span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Tejido regional</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;">9,9%</span></td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px;">*  Periodo de referencia: 2017</td>
			</tr>
		</table>
	</div>
	<!-- FI HOVERS -->
	<div id="container" style="margin-top: 45px;">
		<center>
			<div class="cercle" onmouseover="javascript:document.getElementById('hover_0').style.display='block';" onmouseout="javascript:document.getElementById('hover_0').style.display='none';">
			</div>
			<div class="cercle2" onmouseover="javascript:document.getElementById('hover_1').style.display='block';" onmouseout="javascript:document.getElementById('hover_1').style.display='none';">			</div>
			<div class="cercle3" onmouseover="javascript:document.getElementById('hover_2').style.display='block';" onmouseout="javascript:document.getElementById('hover_2').style.display='none';"></div>
		</center>
	</div>
	
	<div id ="nytg-colorKey" style="margin-top: -365px;">
		<ul class="nytg-colorSwatches">
			<li class="change-increase4 " style="border-radius:50%; width: 16px; height: 16px; border: 1px solid #444"></li>
			<span style="font-size: 14px;">&nbsp;&nbsp;&nbsp;Tejido empresarial regional</span>
			<p style="font-size: 5px;"> </p>
			<span style="font-size: 14px; font-weight: bold; margin-left: 16px;">&nbsp;&nbsp;&nbsp;&nbsp;4.417 unidades</span>
		</ul>
		<br><br><br>
		<ul class="nytg-colorSwatches">
			<li class="change-decrease3 " style="border-radius:50%; width: 18px; height: 18px;"></li>
			<span style="font-size: 14px;">&nbsp;&nbsp;&nbsp;Empresas de alto crecimiento</span>
			<p style="font-size: 5px;"> </p>
			<span style="font-size: 14px; font-weight: bold; margin-left: 16px;">&nbsp;&nbsp;&nbsp;&nbsp;467 unidades</span>
		</ul>
		<br><br><br>
		<ul class="nytg-colorSwatches">
			<li class="change-increase1 " style="border-radius:50%; width: 18px; height: 18px;"></li>
			<span style="font-size: 14px;">&nbsp;&nbsp;&nbsp;Empresas gacela</span>
			<p style="font-size: 5px;"> </p>
			<span style="font-size: 14px; font-weight: bold; margin-left: 16px;">&nbsp;&nbsp;&nbsp;&nbsp;46 unidades</span>
		</ul>
		<br><br>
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
		<button style="width: 180px;height: 50px;font-size: 13px;border-top-left-radius: 75px;border-bottom-left-radius: 75px;vertical-align: middle;background-color: #fff;border: 1px solid #444;padding-left: 2px;margin-left: 30px; cursor: pointer;outline: none;" onClick="javascript:document.location.href='distribucio_es.php'">
			<div style="width: 45px;height: 45px;border-radius:50%;text-align:center;background-color:#ccc;color:#fff;display: table-cell;vertical-align: middle;margin-left: -5px;font-family: Inter,Arial,sans-serif;font-size: 14px;">1</div>
			<div style="margin-top: -30px;float:left;margin-left: 70px;font-family: Inter,Arial,sans-serif;font-size: 14px;">Distribución</div>
		</button>
		<button style="width: 180px;height: 50px;font-size: 13px;border-top-left-radius: 75px;border-bottom-left-radius: 75px;vertical-align: middle;background-color: #fff;border: 1px solid #444;padding-left: 2px;margin-left: 30px; cursor: pointer;outline: none;" onClick="javascript:document.location.href='incidencia_es.php'">
			<div style="width: 45px;height: 45px;border-radius:50%;text-align:center;background-color:#ccc;color:#fff;display: table-cell;vertical-align: middle;margin-left: -5px;font-family: Inter,Arial,sans-serif;font-size: 14px;">2</div>
			<div style="margin-top: -30px;float:left;margin-left: 70px;font-family: Inter,Arial,sans-serif;font-size: 14px;">Incidencia</div>
		</button>
		<button style="width: 180px;height: 50px;font-size: 13px;border-top-left-radius: 75px;border-bottom-left-radius: 75px;vertical-align: middle;background-color: #fff;border: 1px solid #444;padding-left: 2px;margin-left: 30px; cursor: pointer;outline: none;" onClick="javascript:document.location.href='diferencials_gestio_es.php'">
			<div style="width: 45px;height: 45px;border-radius:50%;text-align:center;background-color:#ccc;color:#fff;display: table-cell;vertical-align: middle;margin-left: -5px;font-family: Inter,Arial,sans-serif;font-size: 14px;">3</div>
			<div style="margin-top: -40px;float:left;margin-left: 70px;font-family: Inter,Arial,sans-serif;font-size: 14px;">Diferenciales <br>de gestión</div>
		</button>
		</div>
	</center>
	</br>

</body>
</html>