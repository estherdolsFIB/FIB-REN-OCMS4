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
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap"" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<style type="text/css">
		body{
		  font-family: Inter,Arial,sans-serif;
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
			padding: 10px;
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
	
		.bolla_taronja{
			width: 30px;
			height: 30px;
			display: block;
			border-radius: 100%;
			border: 1px solid #FFA101;
			-webkit-1ox-sizing: border-box;
			-moz-box-sizing: border-box;
			box-sizing: border-box;
			background-color:#ffa101;
			/*margin-left:650px;*/
			-webkit-transition: -webkit-transform 2s ease-in-out;
		}
	
		.bolla_grisa{
			width: 30px;
			height: 30px;
			display: block;
			border-radius: 100%;
			border: 1px solid #444444;
			-webkit-1ox-sizing: border-box;
			-moz-box-sizing: border-box;
			box-sizing: border-box;
			background-color:#444;
			/*margin-left:650px;*/
			-webkit-transition: -webkit-transform 2s ease-in-out;
		}

		.anim{
			-webkit-transform:translate(115.5px,0);
		}

		table{
			border-spacing:0px;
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

			
    </style>
	<link rel="stylesheet" type="text/css" href="css/base.css">
	<link rel="stylesheet" type="text/css" href="css/overlays.css">
	<link rel="stylesheet" type="text/css" href="css/color_key.css">
	<script src="https://code.jquery.com/jquery-2.1.3.min.js"></script>
	<script src="https://code.highcharts.com/highcharts.js"></script>
	<script src="https://code.highcharts.com/modules/variable-pie.js"></script>
	<script type="text/javascript">
		
		$(document).ready(function(){
			$('.bolla_grisa').hide();
			$('.bolla_taronja').hide();
			$('.bolla_grisa').fadeIn(1500);
			
			$('.bolla_taronja').css({"margin-left":"0px"});
			$('.bolla_taronja').fadeIn(0);
			$('#taronja_0').css({"-webkit-transform":"translate(191.02px,0px)"});
			$('#taronja_0').css({"transition-delay": "0s"});
			$('#taronja_1').css({"-webkit-transform":"translate(156.93px,0px)"});
			$('#taronja_1').css({"transition-delay": "0s"});
			$('#taronja_2').css({"-webkit-transform":"translate(139.67px,0px)"});
			$('#taronja_2').css({"transition-delay": "0s"});
			$('#taronja_3').css({"-webkit-transform":"translate(163.29px,0px)"});
			$('#taronja_3').css({"transition-delay": "0s"});
			$('#taronja_4').css({"-webkit-transform":"translate(196.35px,0px)"});
			$('#taronja_4').css({"transition-delay": "0s"});
			$('#taronja_5').css({"-webkit-transform":"translate(105.84px,0px)"});
			$('#taronja_5').css({"transition-delay": "0s"});
			$('#taronja_6').css({"-webkit-transform":"translate(117.18px,0px)"});
			$('#taronja_6').css({"transition-delay": "0s"});
			$('#taronja_7').css({"-webkit-transform":"translate(145.63px,0px)"});
			$('#taronja_7').css({"transition-delay": "0s"});
			$('#taronja_8').css({"-webkit-transform":"translate(86.63px,0px)"});
			$('#taronja_8').css({"transition-delay": "0s"});
			$('#taronja_9').css({"-webkit-transform":"translate(155.35px,0px)"});
			$('#taronja_9').css({"transition-delay": "0s"});
			$('#taronja_10').css({"-webkit-transform":"translate(98.49px,0px)"});
			$('#taronja_10').css({"transition-delay": "0s"});
			$('#taronja_11').css({"-webkit-transform":"translate(91.82px,0px)"});
			$('#taronja_11').css({"transition-delay": "0s"});
			$('#taronja_12').css({"-webkit-transform":"translate(85.87px,0px)"});
			$('#taronja_12').css({"transition-delay": "0s"});
		});
		
		function canvia_grafic(tipus) {
			if (tipus >0)
			document.location.href="diferencials_gestio_es.php?tipus="+tipus;
		}
	</script>
<body>
	<div class="selector">
		<select id="selector" style="width: 300px; color:#444; font-size: 15px;" onChange="canvia_grafic(this.value);">
			<option id="0" disabled style="font-size: 13px; color:#999; line-height: 0.5;">[Selecciona una dimensión de gestión y mide los diferenciales</option>
			<option disabled style="font-size: 13px; color:#999; line-height: 0.5;">de las unidades de alto crecimiento respecto del tejido regional}</option>

			<option value="1" <?php if($tipus==1) echo "selected"; ?>>Rentabilidad</option>
			<option value="2" <?php if($tipus==2) echo "selected"; ?>>Eficiencia</option>
			<option value="3" <?php if($tipus==3) echo "selected"; ?>>Equilibrio financiero</option>
		</select>
	</div>
	<!-- HOVERS -->
	<div id="hover_0" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px; ">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase; font-weight:bold; ">Rentabilidad financiera</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;font-size:13px; font-style: italic; text-align: justify">Resultado ordinario después de intereses y antes de impuestos sobre el patrimonio neto</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Empresas alto crecimiento</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">25,8%</span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Tejido regional</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; ">15,6%</span></td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px;">* Periodo de referencia: 2017</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:0px; font-size:10.5px;">** El tejido regional integra las unidades con más de diez trabajadores</td>
			</tr>
		</table>
	</div>
	<div id="hover_1" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px; ">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase; font-weight:bold; ">Apalancamiento financiero</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;font-size:13px; font-style: italic; text-align: justify">Efecto de la carga financiera sobre la rentabilidad</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Empresas alta crecimiento</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">2,50</span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Tejido regional</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; ">1,84</span></td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px;">* Periodo de referencia: 2017</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:0px; font-size:10.5px;">** El tejido regional integra las unidades con más de diez trabajadores</td>
			</tr>
		</table>
	</div>
	<div id="hover_2" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px; ">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase; font-weight:bold; ">Rentabilidad económica</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;font-size:13px; font-style: italic; text-align: justify">Resultado ordinario antes de intereses e impuestos sobre el activo total</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Empresas alto crecimiento</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">10,4%</span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Tejido regional</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; ">8,6%</span></td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px;">* Periodo de referencia: 2017</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:0px; font-size:10.5px;">** El tejido regional integra las unidades con más de diez trabajadores</td>
			</tr>
		</table>
	</div>
	<div id="hover_3" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px; ">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase; font-weight:bold; ">Margen</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;font-size:13px; font-style: italic; text-align: justify">Resultado antes de intereses e impuestos sobre los ingresos de explotación</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Empresas alto crecimiento</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">12,3%</span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Tejido regional</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; ">8,7%</span></td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px;">* Periodo de referencia: 2017</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:0px; font-size:10.5px;">** El tejido regional integra las unidades con más de diez trabajadores</td>
			</tr>
		</table>
	</div>
	<div id="hover_4" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px; ">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase; font-weight:bold; ">Rotación</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;font-size:13px; font-style: italic; text-align: justify">Ingresos de explotación obtenidos por unidad de activo</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Empresas alto crecimiento</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">1,19</span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Tejido regional</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; ">0,70</span></td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px;">* Periodo de referencia: 2017</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:0px; font-size:10.5px;">** El tejido regional integra las unidades con más de diez trabajadores</td>
			</tr>
		</table>
	</div>
	<div id="hover_5" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px; ">
			<tr>
				<td colspan="2" style="color:#fff; padding:10px; text-align:center;text-transform: uppercase;">Productividad del trabajo</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;font-size:13px; font-style: italic; text-align: justify">Unidades de valor añadido bruto generadas por trabajador</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Empresas alto crecimiento</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">58.224</span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Tejido regional</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; ">63.536</span></td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px;">* Periodo de referencia: 2017</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:0px; font-size:10.5px;">** El tejido regional integra las unidades con más de diez trabajadores</td>
			</tr>
		</table>
	</div>
	<div id="hover_6" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px; ">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase; font-weight:bold; ">Costes laborales unitarios</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;font-size:13px; font-style: italic; text-align: justify">Peso de los gastos de personal sobre el valor añadido bruto</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Empresas alto crecimiento</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">54,6%</span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Tejido regional</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; ">53,8%</span></td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px;">* Periodo de referencia: 2017</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:0px; font-size:10.5px;">** El tejido regional integra las unidades con más de diez trabajadores</td>
			</tr>
		</table>
	</div>
	<div id="hover_7" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px; ">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase; font-weight:bold; ">Productividad del capital</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;font-size:13px; font-style: italic; text-align: justify">Unidades de valor añadido bruto generadas por unidad de activo</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Empresas alto crecimiento</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">0,29</span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Tejido regional</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; ">0,23</span></td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px;">* Periodo de referencia: 2017</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:0px; font-size:10.5px;">** El tejido regional integra las unidades con más de diez trabajadores</td>
			</tr>
		</table>
	</div>
	<div id="hover_8" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px; ">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase; font-weight:bold; ">Coste financiero</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;font-size:13px; font-style: italic; text-align: justify">Gastos financieros sobre el pasivo (corriente y no corriente)</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Empresas alto crecimiento</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">1,2%</span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Tejido regional</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; ">1,6%</span></td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px;">* Periodo de referencia: 2017</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:0px; font-size:10.5px;">** El tejido regional integra las unidades con más de diez trabajadores</td>
			</tr>
		</table>
	</div>
	<div id="hover_9" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px; ">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase; font-weight:bold; ">Endeudamiento</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;font-size:13px; font-style: italic; text-align: justify">Unidades de pasivo total por unidad de patrimonio neto</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Empresas alto crecimiento</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">2,69</span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Tejido regional</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; ">2,00</span></td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px;">* Periodo de referencia: 2017</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:0px; font-size:10.5px;">** El tejido regional integra las unidades con más de diez trabajadores</td>
			</tr>
		</table>
	</div>
	<div id="hover_10" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px; ">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase; font-weight:bold; ">Liquidez</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;font-size:13px; font-style: italic; text-align: justify">Unidades de activo circulante por unidad de pasivo corriente</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Empresas alto crecimiento</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">1,10</span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Tejido regional</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; ">1,29</span></td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px;">* Periodo de referencia: 2017</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:0px; font-size:10.5px;">** El tejido regional integra las unidades con más de diez trabajadores</td>
			</tr>
		</table>
	</div>
	<div id="hover_11" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px; ">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase; font-weight:bold; ">Solvencia</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;font-size:13px; font-style: italic; text-align: justify">Unidades de activo total por unidad de pasivo</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Empresas alto crecimiento</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">1,59</span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Tejido regional</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; ">2,00</span></td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px;">* Periodo de referencia: 2017</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:0px; font-size:10.5px;">** El tejido regional integra las unidades con más de diez trabajadores</td>
			</tr>
		</table>
	</div>
	<div id="hover_12" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px; ">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase; font-weight:bold; ">Autonomía financiera</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;font-size:13px; font-style: italic; text-align: justify">Porcentaje que representa el patrimonio neto sobre la estructura del pasivo</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Empresas alto crecimiento</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">37,1%</span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Tejido regional</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; ">49,9%</span></td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px;">* Periodo de referencia: 2017</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:0px; font-size:10.5px;">** El tejido regional integra las unidades con más de diez trabajadores</td>
			</tr>
		</table>
	</div>
	<!-- FI HOVERS -->
	<div id="container">
		<center>
			<?php if($tipus==1) { ?>
			<div class="cercle">
				<table style="width: 400px; border: 1px;margin-top:15px; margin-bottom: 10px; font-size: 15px; table-layout: fixed !important">
					<tr style="height: 54px;">
						<td width="137" style="padding-left: 0px; border-right: 1px solid #444; margin-top: 10px;"></td>
						<td width="261"></td>
					</tr>
					<tr style="height: 71px;">
						<td style=" border-right: 1px solid #444; text-align: right; padding-right: 10px;">Rentabilidad financiera</td>
						<td style="background: url('img/bordejat.png') top repeat; padding-right: 15px;" >
							<div class="bolla_grisa" style="position:absolute; margin-left: 115.5px;" onmouseover="javascript:document.getElementById('hover_0').style.display='block';" onmouseout="javascript:document.getElementById('hover_0').style.display='none';"></div>
							<div id="taronja_0" class="bolla_taronja" style="position:relative; margin-left: 171.16px;" onmouseover="javascript:document.getElementById('hover_0').style.display='block';" onmouseout="javascript:document.getElementById('hover_0').style.display='none';"></div>
						</td>
					</tr>
					<tr style="height: 71px;">
						<td style="border-right: 1px solid #444; text-align: right; padding-right: 10px;">Apalancamiento financiero</td>
						<td style="background: url('img/bordejat.png') top repeat;" >
							<div class="bolla_grisa" style="position:absolute; margin-left: 115.5px;" onmouseover="javascript:document.getElementById('hover_1').style.display='block';" onmouseout="javascript:document.getElementById('hover_1').style.display='none';"></div>
							<div id="taronja_1" class="bolla_taronja" style="position:relative; margin-left: 130.22px;" onmouseover="javascript:document.getElementById('hover_1').style.display='block';" onmouseout="javascript:document.getElementById('hover_1').style.display='none';"></div>							
						</td>
					</tr>
					<tr style="height: 71px;">
						<td style="border-right: 1px solid #444; text-align: right; padding-right: 10px;">Rentabilidad económica</td>
						<td style="background: url('img/bordejat.png') top repeat; " >
							<div class="bolla_grisa" style="position:absolute; margin-left: 115.5px;" onmouseover="javascript:document.getElementById('hover_2').style.display='block';" onmouseout="javascript:document.getElementById('hover_2').style.display='none';"></div>
							<div id="taronja_2" class="bolla_taronja" style="position:relative; margin-left: 148.12px;" onmouseover="javascript:document.getElementById('hover_2').style.display='block';" onmouseout="javascript:document.getElementById('hover_2').style.display='none';"></div>
						</td>
					</tr>
					<tr style="height: 71px;">
						<td style="border-right: 1px solid #444; text-align: right; padding-right: 10px;">Margen</td>
						<td style="background: url('img/bordejat.png') top repeat; " >
							<div class="bolla_grisa" style="position:absolute; margin-left: 115.5px;" onmouseover="javascript:document.getElementById('hover_3').style.display='block';" onmouseout="javascript:document.getElementById('hover_3').style.display='none';"></div>
							<div id="taronja_3" class="bolla_taronja" style="position:relative; margin-left: 128.20px;" onmouseover="javascript:document.getElementById('hover_3').style.display='block';" onmouseout="javascript:document.getElementById('hover_3').style.display='none';"></div>
						</td>
					</tr>
					<tr style="height: 71px;">
						<td style="border-right: 1px solid #444; text-align: right; padding-right: 10px;">Rotación</td>
						<td style="background: url('img/bordejat.png') top repeat; " >
							<div class="bolla_grisa" style="position:absolute; margin-left: 115.5px;" onmouseover="javascript:document.getElementById('hover_4').style.display='block';" onmouseout="javascript:document.getElementById('hover_4').style.display='none';"></div>
							<div id="taronja_4" class="bolla_taronja" style="position:relative; margin-left: 133.60px;" onmouseover="javascript:document.getElementById('hover_4').style.display='block';" onmouseout="javascript:document.getElementById('hover_4').style.display='none';"></div>
						</td>
					</tr>
					<tr style="height: 48px;">
						<td style="width: 20%; border-right: 1px solid #444"></td>
						<td ></td>
					</tr>
				</table>
			</div>
			<?php }else if($tipus==2) { ?>
			<div class="cercle">
				<table style="width: 400px; border: 1px;margin-top:15px; margin-bottom: 10px; font-size: 15px; table-layout: fixed !important">
					<tr style="height: 54px;">
						<td width="137" style="padding-left: 0px; border-right: 1px solid #444; margin-top: 10px;"></td>
						<td width="261"></td>
					</tr>
					<tr style="height: 88.75px;">
						<td style="min-width: 139px; border-right: 1px solid #444; text-align: right; padding-right: 10px;">Productividad <br/>del trabajo</td>
						<td style="background: url('img/bordejat.png') center repeat;" >
							<div class="bolla_grisa" style="position:absolute; margin-left: 115.5px;" onmouseover="javascript:document.getElementById('hover_5').style.display='block';" onmouseout="javascript:document.getElementById('hover_5').style.display='none';"></div>
							<div id="taronja_5" class="bolla_taronja" style="position:relative; margin-left: 109.35px;" onmouseover="javascript:document.getElementById('hover_5').style.display='block';" onmouseout="javascript:document.getElementById('hover_5').style.display='none';"></div>
						</td>
					</tr>
					<tr style="height: 88.75px;">
						<td style="min-width: 139px; border-right: 1px solid #444; text-align: right; padding-right: 10px;">Costes laborales unitarios</td>
						<td style="background: url('img/bordejat.png') center repeat;" >
							<div class="bolla_grisa" style="position:absolute; margin-left: 115.5px;" onmouseover="javascript:document.getElementById('hover_6').style.display='block';" onmouseout="javascript:document.getElementById('hover_6').style.display='none';"></div>
							<div id="taronja_6" class="bolla_taronja" style="position:relative; margin-left: 109.83px;" onmouseover="javascript:document.getElementById('hover_6').style.display='block';" onmouseout="javascript:document.getElementById('hover_6').style.display='none';"></div>							
						</td>
					</tr>
					<tr style="height: 88.75px;">
						<td style="min-width: 139px; border-right: 1px solid #444; text-align: right; padding-right: 10px;">Productividad <br/>del capital</td>
						<td style="background: url('img/bordejat.png') center repeat;" >
							<div class="bolla_grisa" style="position:absolute; margin-left: 115.5px;" onmouseover="javascript:document.getElementById('hover_7').style.display='block';" onmouseout="javascript:document.getElementById('hover_7').style.display='none';"></div>
							<div id="taronja_7" class="bolla_taronja" style="position:relative; margin-left: 134.21px;" onmouseover="javascript:document.getElementById('hover_7').style.display='block';" onmouseout="javascript:document.getElementById('hover_7').style.display='none';"></div>
						</td>
					</tr>
					<tr style="height: 88.75px;">
						<td style="min-width: 139px; border-right: 1px solid #444; text-align: right; padding-right: 10px;">Coste financiero</td>
						<td style="background: url('img/bordejat.png') center repeat;" >
							<div class="bolla_grisa" style="position:absolute; margin-left: 115.5px;" onmouseover="javascript:document.getElementById('hover_8').style.display='block';" onmouseout="javascript:document.getElementById('hover_8').style.display='none';"></div>
							<div id="taronja_8" class="bolla_taronja" style="position:relative; margin-left: 87.35px;" onmouseover="javascript:document.getElementById('hover_8').style.display='block';" onmouseout="javascript:document.getElementById('hover_8').style.display='none';"></div>
						</td>
					</tr>
					<tr style="height: 46px;">
						<td style="width: 20%; border-right: 1px solid #444"></td>
						<td ></td>
					</tr>
				</table>
			</div>
			<?php }else if($tipus==3) { ?>
			<div class="cercle">
				<table style="width: 400px; border: 1px;margin-top:15px; margin-bottom: 10px; font-size: 15px; table-layout: fixed !important">
					<tr style="height: 54px;">
						<td width="137" style="padding-left: 0px; border-right: 1px solid #444; margin-top: 10px;"></td>
						<td width="261"></td>
					</tr>
					<tr style="height: 88.75px;">
						<td style="min-width: 139px; border-right: 1px solid #444; text-align: right; padding-right: 10px;">Endeudamiento</td>
						<td style="background: url('img/bordejat.png') center repeat;" >
							<div class="bolla_grisa" style="position:absolute; margin-left: 115.5px;" onmouseover="javascript:document.getElementById('hover_9').style.display='block';" onmouseout="javascript:document.getElementById('hover_9').style.display='none';"></div>
							<div id="taronja_9" class="bolla_taronja" style="position:relative; margin-left: 124.73px;" onmouseover="javascript:document.getElementById('hover_9').style.display='block';" onmouseout="javascript:document.getElementById('hover_9').style.display='none';"></div>
						</td>
					</tr>
					<tr style="height: 88.75px;">
						<td style="min-width: 139px; border-right: 1px solid #444; text-align: right; padding-right: 10px;">Liquidez</td>
						<td style="background: url('img/bordejat.png') center repeat;" >
							<div class="bolla_grisa" style="position:absolute; margin-left: 115.5px;" onmouseover="javascript:document.getElementById('hover_10').style.display='block';" onmouseout="javascript:document.getElementById('hover_10').style.display='none';"></div>
							<div id="taronja_10" class="bolla_taronja" style="position:relative; margin-left:111.07px;" onmouseover="javascript:document.getElementById('hover_10').style.display='block';" onmouseout="javascript:document.getElementById('hover_10').style.display='none';"></div>							
						</td>
					</tr>
					<tr style="height: 88.75px;">
						<td style="min-width: 139px; border-right: 1px solid #444; text-align: right; padding-right: 10px;">Solvencia</td>
						<td style="background: url('img/bordejat.png') center repeat;" >
							<div class="bolla_grisa" style="position:absolute; margin-left: 115.5px;" onmouseover="javascript:document.getElementById('hover_11').style.display='block';" onmouseout="javascript:document.getElementById('hover_11').style.display='none';"></div>
							<div id="taronja_11" class="bolla_taronja" style="position:relative; margin-left: 109.20px;" onmouseover="javascript:document.getElementById('hover_11').style.display='block';" onmouseout="javascript:document.getElementById('hover_11').style.display='none';"></div>
						</td>
					</tr>
					<tr style="height: 88.75px;">
						<td style="min-width: 139px; border-right: 1px solid #444; text-align: right; padding-right: 10px;">Autonomía financiera</td>
						<td style="background: url('img/bordejat.png') center repeat;" >
							<div class="bolla_grisa" style="position:absolute; margin-left: 115.5px;" onmouseover="javascript:document.getElementById('hover_12').style.display='block';" onmouseout="javascript:document.getElementById('hover_12').style.display='none';"></div>
							<div id="taronja_12" class="bolla_taronja" style="position:relative; margin-left: 106.96px;" onmouseover="javascript:document.getElementById('hover_12').style.display='block';" onmouseout="javascript:document.getElementById('hover_12').style.display='none';"></div>
						</td>
					</tr>
					<tr style="height: 46px;">
						<td style="min-width: 139px; border-right: 1px solid #444"></td>
						<td ></td>
					</tr>
				</table>
			</div>
			<?php } ?>
		</center>
	</div>

	<div id ="nytg-colorKey"  style="margin-top:101px;">
		<ul class="nytg-colorSwatches">
			<li class="change-decrease3" style="border-radius:50%; width: 18px; height: 18px;"></li><span style="font-size: 14px;">&nbsp;&nbsp;&nbsp;Empresas de alto crecimiento</span>
		</ul>
		<br>
		<ul class="nytg-colorSwatches">
			<li class="change-increase3" style="border-radius:50%; width: 18px; height: 18px;"></li><span style="font-size: 14px;">&nbsp;&nbsp;&nbsp;Tejido regional</span>
		</ul>
		<br>
	</div>
	
	<!--<center>
		<div class="g-buttons">
			<button class="g-button" onClick="javascript:document.location.href='distribucio.php'">1. Distribució</button>
			<button class="g-button "  onClick="javascript:document.location.href='incidencia.php'" style="border-left: 0px;">2. Incidència</button>
			<button class="g-button g-active" style="margin-left:-5px">3. Diferencials de gestió</button>
			<button class="g-button" data-view="sector" style="border-left: 0px;"onClick="javascript:document.location.href='vista_general.php'" >&laquo; Vista general</button>
		</div>
	</center>-->
	<center>	
		<div class="g-buttons">
			<br/><br/><br/>
			<button style="width: 180px;height: 50px;font-size: 13px;border-top-left-radius: 75px;border-bottom-left-radius: 75px;vertical-align: middle;background-color: #fff;border: 1px solid #444;padding-left: 2px;margin-left: 30px; cursor: pointer;outline: none;" onClick="javascript:document.location.href='distribucio.php?tipus=<?php echo $tipus; ?>'">
				<div style="width: 45px;height: 45px;border-radius:50%;text-align:center;background-color:#ccc;color:#fff;display: table-cell;vertical-align: middle;margin-left: -5px;font-family: Inter,Arial,sans-serif;font-size: 14px;">1</div>
				<div style="margin-top: -30px;float:left;margin-left: 70px;font-family: Inter,Arial,sans-serif;font-size: 14px; color: #444;">Distribución</div>
			</button>
			<button style="width: 180px;height: 50px;font-size: 13px;border-top-left-radius: 75px;border-bottom-left-radius: 75px;vertical-align: middle;background-color: #fff;border: 1px solid #444;padding-left: 2px;margin-left: 30px; cursor: pointer;outline: none;"  onClick="javascript:document.location.href='incidencia.php?tipus=<?php echo $tipus; ?>'" >
				<div style="width: 45px;height: 45px;border-radius:50%;text-align:center;background-color:#ccc;color:#fff;display: table-cell;vertical-align: middle;margin-left: -5px;font-family: Inter,Arial,sans-serif;font-size: 14px;">2</div>
				<div style="margin-top: -30px;float:left;margin-left: 70px;font-family: Inter,Arial,sans-serif;font-size: 14px;">Incidencia</div>
			</button>
			<button style="width: 180px;height: 50px;font-size: 13px;border-top-left-radius: 75px;border-bottom-left-radius: 75px;vertical-align: middle;background-color: #fff;border: 1px solid #ffa101;padding-left: 2px;margin-left: 30px; cursor: pointer;outline: none;" onclick="javascript:document.location.href='diferencials_gestio.php'">
				<div style="width: 45px;height: 45px;border-radius:50%;text-align:center;background-color:#ffa101;color:#fff;display: table-cell;vertical-align: middle;margin-left: -5px;font-family: Inter,Arial,sans-serif;font-size: 14px;">3</div>
				<div style="margin-top: -40px;float:left;margin-left: 70px;font-family: Inter,Arial,sans-serif;font-size: 14px;">Diferenciales <br>de gestión</div>
			</button>
			<button style="width: 45px;height: 45px;font-size: 13px;border-radius: 50%;vertical-align: middle;background-color: #FFA101;border: 0px solid #444;padding-left: 2px;margin-left: 30px; color:#fff;font-size: 20px; cursor: pointer;outline: none;" onclick="javascript:document.location.href='vista_general_es.php'">
				<!--<div style="width: 45px;height: 45px;border-radius:50%;text-align:center;background-color:#ffa101;color:#fff;display: table-cell;vertical-align: middle;margin-left: -5px;font-family: Inter,Arial,sans-serif;font-size: 20px;">&laquo;</div>
				<div style="margin-top: -50px;float:left;margin-left: 70px;font-family: Inter,Arial,sans-serif;font-size: 14px;"></div>-->
				<img src="img/ifocus.png" style="width: 25px; margin-top:6px; margin-left: 4px;">
			</button>
		</div>
	</center>

</body>
</html>