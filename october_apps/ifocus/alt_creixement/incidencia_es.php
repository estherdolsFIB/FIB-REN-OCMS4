<?php 
	$tipus = 1;
	if (!empty($_GET['tipus']))
		$tipus = $_GET['tipus'];

	if ($tipus==0) $tipus=1;
/**********************************************/
/*	1 --> Mida
	2 --> Sector
	3 --> Territori
/**********************************************/
?>
<!doctype html>
<html>
<head>
	<title>i|focus - Empreses de alto crecimiento</title>
	<meta http-equiv="Content-Type" content="text/html;charset=utf-8">
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" />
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

		.highcharts-title {
			color:#ffa101;
			font-size: 18px;
			text-align:middle;
		}
		.highcharts-tooltip>span {
			background: rgba(255,255,255,0.85);
			box-shadow: 0px 0px 4px 4px #ccc;
			/*box-shadow: 1px 1px 2px #888;*/
			padding: 15px;
			width: 265px;
			white-space: normal !important;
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
	
		.cercle {
			position: absolute;
			width: 500px;
			height: 500px;
			border: 1px solid #444;
			border-radius: 50%;
			background-color: transparent;
			top: 45px;
			left: 309px;
			padding: 10px;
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
		$(function() {
			$(document).ready(function () {
				var chart;
				chart = new Highcharts.Chart({
					chart: {
						type: 'variablepie',
						renderTo:'container',
						backgroundColor:'rgba(255, 255, 255, 0.0)',
						events: {
							load: addTitle,
							redraw: addTitle,
						},
					},
					credits: {
						enabled: false
					},
					title: {
						text: "",
						margin: 0,
						y: 0,
						x: 0,
						align: 'center',
						verticalAlign: 'middle',
					},
					tooltip: {
						positioner: function() {
						  return {
							x: 830,
							y: 150
						  };
						},
						headerFormat: '',
						backgroundColor: null,
						borderWidth: 0,
						shadow: false,
						useHTML: true,
						style: {
							padding: 0
						},
						pointFormat: '<table style="border:0px;width:265px; font-size:14px; font-family:Inter,Arial,sans-serif;">'+
										'<tr>'+
											'<td colspan="2" style="color:#444; padding:10px; text-align:center; text-transform: uppercase; height:auto; font-weight:bold;">{point.name}</td>'+
										'</tr>'+
										'<tr>'+
											'<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Tejido regional</span></td>'+
											'<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">{point.percentatge}</span></td>'+
										'</tr>'+
										'<tr>'+
											'<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Núm. unidades</span></td>'+
											'<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">{point.unitats}</span></td>'+
										'</tr>'+
										'<tr>'+
											'<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px;">* Periodo de referencia: 2014-2017</td>'+
										'</tr>'+
									'</table>'
					},
					 plotOptions: {
						variablepie: {
							allowPointSelect: true,
							cursor: 'pointer',
							dataLabels: {
								enabled: false,
							}
						}
					},
					series: [{
						minPointSize: 10,
						innerSize: '40%',
						zMin: 0,
						name: 'countries',
						<?php if ($tipus == 1) { ?>
						data: [{
							name: '<20 trabajadores',
							y: 100,
							z: 4.5,
							color:'#ffa101',
							percentatge:'4,5%',
							unitats: '111'
						}, {
							name: '20-49 trabajadores',
							y: 100,
							z: 19.9,
							color:'#ffa101',
							percentatge:'19,9%',
							unitats: '256'
						}, {
							name: '50-99 trabajadores',
							y: 100,
							z: 16.6,
							color:'#ccc',
							percentatge:'16,6%',
							unitats: '57'
						}, {
							name: '100-199 trabajadores',
							y: 100,
							z: 13.4,
							color:'#ccc',
							percentatge:'13,4%',
							unitats: '27'
						}, {
							name: '200-249 trabajadores',
							y: 100,
							z: 4.1,
							color:'#ccc',
							percentatge:'4,1%',
							unitats: '1'
						}, {
							name: '250 trabajadores y más',
							y: 100,
							z: 14.2,
							color:'#444',
							percentatge:'14,2%',
							unitats: '15'
						}]
					<?php } else if ($tipus == 2) { ?>
						data: [{
							name: 'Comercio',
							y: 100,
							z: 12.7,
							color:'#ffa101',
							percentatge:'12,7%',
							unitats: '86'
						}, {
							name: 'Transporte',
							y: 100,
							z: 11.0,
							color:'#ffa101',
							percentatge:'11,0%',
							unitats: '20'
						}, {
							name: 'Hostelería',
							y: 100,
							z: 9.6,
							color:'#ffa101',
							percentatge:'9,6%',
							unitats: '87'
						}, {
							name: 'Información y comunicaciones',
							y: 100,
							z: 16.7,
							color:'#ffa101',
							percentatge:'16,7%',
							unitats: '14'
						}, {
							name: 'Intermediación financiera <br/>y seguros',
							y: 100,
							z: 15.0,
							color:'#ffa101',
							percentatge:'15,0%',
							unitats: '3'
						}, {
							name: 'Servicios inmobiliarios',
							y: 100,
							z: 12.5,
							color:'#ffa101',
							percentatge:'12,5%',
							unitats: '6'
						}, {
							name: 'Servicios profesionales, científicos y técnicos',
							y: 100,
							z: 4.2,
							color:'#ffa101',
							percentatge:'4,2%',
							unitats: '9'
						}, {
							name: 'Actividades administrativas',
							y: 100,
							z: 12.0,
							color:'#ffa101',
							percentatge:'12,0%',
							unitats: '36'
						}, {
							name: 'Educación',
							y: 100,
							z: 1.0,
							color:'#ffa101',
							percentatge:'1,0%',
							unitats: '2'
						}, {
							name: 'Sanidad y servicios sociales',
							y: 100,
							z: 3.9,
							color:'#ffa101',
							percentatge:'3,9%',
							unitats: '6'
						}, {
							name: 'Servicios artísticos <br/>y recreativos',
							y: 100,
							z: 5.5,
							color:'#ffa101',
							percentatge:'5,5%',
							unitats: '12'
						}, {
							name: 'Otros servicios',
							y: 100,
							z: 7.3,
							color:'#ffa101',
							percentatge:'7,3%',
							unitats: '8'
						},{
							name: 'Industrias extractivas',
							y: 100,
							z: 7.7,
							color:'#ccc',
							percentatge:'7,7%',
							unitats: '1'
						},{
							name: 'Industria manufacturera',
							y: 100,
							z: 9.6,
							color:'#ccc',
							percentatge:'9,6%',
							unitats: '39'
						}, {
							name: 'Suministro de agua <br/>y gestión de residuos',
							y: 100,
							z: 8.3,
							color:'#ccc',
							percentatge:'8,3%',
							unitats: '3'
						}, {
							name: 'Construcción',
							y: 100,
							z: 16.2,
							color:'#444',
							percentatge:'16,2%',
							unitats: '135'
						}]
					<?php } else if ($tipus == 3) { ?>
						data: [{
							name: 'Mallorca',
							y: 100,
							z: 10.7,
							color:'#ffa101',
							percentatge:'10,7%',
							unitats: '374'
						}, {
							name: 'Menorca',
							y: 100,
							z: 7.8,
							color:'#ffa101',
							percentatge:'7,8%',
							unitats: '26'
						}, {
							name: 'Eivissa-Formentera',
							y: 100,
							z: 11.3,
							color:'#ffa101',
							percentatge:'11,3%',
							unitats: '67'
						}]
					<?php } ?>
					}]
				});	
			});
			function addTitle() {

				if (this.title) {
					this.title.destroy();
				}
				var r = this.renderer,
					x = this.series[0].center[0] + this.plotLeft,
					y = this.series[0].center[1] + this.plotTop;
				this.title.className="a";
				
				this.title = r.text('<span style="left:50px;">Incidencia</span> <br/>ALTO CRECIMIENTO <br/><span style="font-weight:bold; font-size: 20px;">10,6%</span>', 0, 0)
					.css({
					fontFamily:'Inter,Arial,sans-serif',
					color: '#444',
					fontSize: '17px',
					align:'middle',
					
				}).on('mouseover', function (e) {
                            //show custom tooltip here
							console.log(document.getElementById("hover_titol"));
                            document.getElementById("hover_titol").style.display="block";
                        }).on('mouseout', function (e) {
                            //show custom tooltip here
							console.log(document.getElementById("hover_titol"));
                            document.getElementById("hover_titol").style.display="none";
                        }).hide()
					.add();
				var bbox = this.title.getBBox();
				this.title.attr({
					x: x ,
					y: y,
					align: 'center',
				}).show();
				
				console.log(this.title);
				
			}
			
			
		});
		
		function canvia_grafic(tipus) {
			if (tipus >0)
			document.location.href="incidencia_es.php?tipus="+tipus;
		}
	</script>
<body>
	
	<div id="hover_titol" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px; ">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase; font-weight:bold; "EMPRESAS DE ALTO CRECIMIENTO</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;font-size:13px; font-style: italic; text-align: justify">Peso de las unidades con más de diez trabajadores y un incremento anual medio de la facturación y/o empleo superior al 20% durante el último trienio sobre el tejido regional</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Tejido regional</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">10,6%</span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Núm. unidades</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; ">467</span></td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px;">* Periodo de referencia: 2014-2017</td>
			</tr>
		</table>
	</div>
	<div class="selector">
		<select id="selector" style="width: 300px; color:#444; font-family: Inter,Arial,sans-serif; font-size: 15px;" onChange="canvia_grafic(this.value);">
			<option id="0" disabled style="font-size: 13px; color:#999; line-height: 0.5;">[Selecciona una dimensión y calibra el peso de las unidades </option>
			<option id="0" disabled style="font-size: 13px; color:#999; line-height: 0.5;">de alto crecimiento sobre el tejido regional]</option>
			<option value="1" <?php if($tipus==1) echo "selected"; ?>>Por tamaño</option>
			<option value="2" <?php if($tipus==2) echo "selected"; ?>>Por sector</option>
			<option value="3" <?php if($tipus==3) echo "selected"; ?>>Por territorio<o/option>
		</select>
	</div>
	<div id="cercle" class="cercle"></div>
	<div id="container"></div>
	<!--<div style="width:1100px; text-align: center;">
		<div class="botons" style="margin-left: 200px">
			<div class="numeric"><span style="display: table-cell; vertical-align: middle; height: 30px; padding-left: 10px;">1</span></div>
			<div class="boto"><span style="display: table-cell; vertical-align: middle; height: 30px; padding-left: 40px;">Distibució</span></div>
		</div>
		<div class="botons">
			<div class="numeric"><span style="display: table-cell; vertical-align: middle; height: 30px; padding-left: 10px;">2</span></div>
			<div class="boto"><span style="display: table-cell; vertical-align: middle; height: 30px; padding-left: 40px;">Incidència</span></div>
		</div>
		<div class="botons">
			<div class="numeric"><span style="display: table-cell; vertical-align: middle; height: 30px; padding-left: 10px;">3</span></div>
			<div class="boto"><span style="display: table-cell; vertical-align: middle; height: 30px; padding-left: 40px;">Diferencials de gestió</span></div>
		</div>
	</div>-->
	<!--<center>	
		<button style="width: 150px; height: 40px; font-size: 12px; border-top-left-radius: 75px; border-bottom-left-radius: 75px; vertical-align: middle; background-color: #ffa101; border: 1px solid #ffa101; padding-left: 2px;">
			<div style="width:35px; height:35px; border-radius:50%; text-align:center; background-color:#fff; color:#ffa1401; display: table-cell; vertical-align: middle;margin-left: -5px; ">1</div>
			<div style="margin-top:-25px; float:left; margin-left: 60px; color:#fff; font-weight: 400; font-family: 'Raleway',Arial, Helvetica, sans-serif">Distribució</div>
		</button>
		<button style="width: 150px; height: 40px; font-size: 12px; border-top-left-radius: 75px; border-bottom-left-radius: 75px; vertical-align: middle; background-color: #fff; border: 1px solid #ffa101; padding-left: 2px; margin-left: 30px;">
			<div style="width:35px; height:35px; border-radius:50%; text-align:center; background-color:#ffa101; color:#fff; display: table-cell; vertical-align: middle;margin-left: -5px; ">2</div>
			<div style="margin-top:-25px; float:left; margin-left: 60px;">Incidència</div>
		</button>
		<button style="width: 150px; height: 40px; font-size: 12px; border-top-left-radius: 75px; border-bottom-left-radius: 75px; vertical-align: middle; background-color: #fff; border: 1px solid #ffa101; padding-left: 2px; margin-left: 30px;">
			<div style="width:35px; height:35px; border-radius:50%; text-align:center; background-color:#ffa101; color:#fff; display: table-cell; vertical-align: middle;margin-left: -5px; ">3</div>
			<div style="margin-top:-30px; float:left; margin-left: 40px;">Diferencials de gestió</div>
		</button>
	</center>-->
	<?php if ($tipus==1) { ?>
	<br/><br/><br/><br/>
	<div id ="nytg-colorKey" style="margin-top:61px;">
		<ul class="nytg-colorSwatches">
			<li class="change-decrease3" style="width: 18px; height: 18px;"></li><span style="font-size: 14px;">&nbsp;&nbsp;&nbsp;Pequeña-empresa</span>
		</ul>
		<br>
		<ul class="nytg-colorSwatches">
			<li class="change-decrease1" style="width: 18px; height: 18px;"></li><span style="font-size: 14px;">&nbsp;&nbsp;&nbsp;Mediana-empresa</span>
		</ul>
		<br>
		<ul class="nytg-colorSwatches">
			<li class="change-increase3" style="width: 18px; height: 18px;"></li><span style="font-size: 14px;">&nbsp;&nbsp;&nbsp;Gran-empresa</span>
		</ul>
		<br>
	</div>
	<?php }else if ($tipus ==2) { ?>
	<div id ="nytg-colorKey" style="margin-top:61px;">
		<ul class="nytg-colorSwatches">
			<li class="change-decrease3" style="width: 18px; height: 18px;"></li><span style="font-size: 14px;">&nbsp;&nbsp;&nbsp;Servicios</span>
		</ul>
		<br>
		<ul class="nytg-colorSwatches">
			<li class="change-decrease1" style="width: 18px; height: 18px;"></li><span style="font-size: 14px;">&nbsp;&nbsp;&nbsp;Industria</span>
		</ul>
		<br>
		<ul class="nytg-colorSwatches">
			<li class="change-increase3" style="width: 18px; height: 18px;"></li><span style="font-size: 14px;">&nbsp;&nbsp;&nbsp;Construcción</span>
		</ul>
		<br>
	</div>
	<?php } ?>
	<!--<center>
		<div class="g-buttons">
			<button class="g-button" onClick="javascript:document.location.href='distribucio.php'" style="border-right: 0px;">1. Distribució</button>
			<button class="g-button g-active" style="border-left: 0px;" style="margin-left:-5px;">2. Incidència</button>
			<button class="g-button" onclick="javascript:document.location.href='diferencials_gestio.php'" style="margin-left:-5px;border-left: 0px;">3. Diferencials de gestió</button>
			<button class="g-button" data-view="sector" onClick="javascript:document.location.href='vista_general.php'" >&laquo; Vista general</button>
		</div>
	</center>-->
	
	<center>	
		<div class="g-buttons">
			<br/><br/><br/>
			<button style="width: 180px;height: 50px;font-size: 13px;border-top-left-radius: 75px;border-bottom-left-radius: 75px;vertical-align: middle;background-color: #fff;border: 1px solid #444;padding-left: 2px;margin-left: 30px; cursor: pointer;outline: none;" onClick="javascript:document.location.href='distribucio_es.php?tipus=<?php echo $tipus; ?>'">
				<div style="width: 45px;height: 45px;border-radius:50%;text-align:center;background-color:#ccc;color:#fff;display: table-cell;vertical-align: middle;margin-left: -5px;font-family: Inter,Arial,sans-serif;font-size: 14px;">1</div>
				<div style="margin-top: -30px;float:left;margin-left: 70px;font-family: Inter,Arial,sans-serif;font-size: 14px; color: #444;">Distribución</div>
			</button>
			<button style="width: 180px;height: 50px;font-size: 13px;border-top-left-radius: 75px;border-bottom-left-radius: 75px;vertical-align: middle;background-color: #fff;border: 1px solid #ffa101;padding-left: 2px;margin-left: 30px; cursor: pointer;outline: none;" onClick="javascript:document.location.href='incidencia_es.php?tipus=<?php echo $tipus; ?>'" >
				<div style="width: 45px;height: 45px;border-radius:50%;text-align:center;background-color:#ffa101;color:#fff;display: table-cell;vertical-align: middle;margin-left: -5px;font-family: Inter,Arial,sans-serif;font-size: 14px;">2</div>
				<div style="margin-top: -30px;float:left;margin-left: 70px;font-family: Inter,Arial,sans-serif;font-size: 14px;">Incidencia</div>
			</button>
			<button style="width: 180px;height: 50px;font-size: 13px;border-top-left-radius: 75px;border-bottom-left-radius: 75px;vertical-align: middle;background-color: #fff;border: 1px solid #444;padding-left: 2px;margin-left: 30px; cursor: pointer" onclick="javascript:document.location.href='diferencials_gestio_es.php'">
				<div style="width: 45px;height: 45px;border-radius:50%;text-align:center;background-color:#ccc;color:#fff;display: table-cell;vertical-align: middle;margin-left: -5px;font-family: Inter,Arial,sans-serif;font-size: 14px;">3</div>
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