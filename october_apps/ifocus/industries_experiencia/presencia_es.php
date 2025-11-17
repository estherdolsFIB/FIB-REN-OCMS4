<?php 
	$tipus = 0;
	if (!empty($_GET['tipus']))
		$tipus = $_GET['tipus'];


/**********************************************/
/* 	0 --> VAB
	1 --> Teixit empresarial
	2 --> Ocupació
/**********************************************/
?>
<!doctype html>
<html>
<head>
	<title>i|focus - Industrias experiencia</title>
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
											'<td colspan="2" style="color:#444;text-align:left;font-size:12px; font-style: italic; text-align: justify">{point.definicio}</td>'+
										'</tr>'+
										'<tr>'+
											'<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">{point.variable}</span></td>'+
											'<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">{point.val_etiqueta}</span></td>'+
										'</tr>'+
										'<tr>'+
											'<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold; letter-spacing:-0.2">% Ind. experiencia</span></td>'+
											'<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">{point.percentatge_experiencia}</span></td>'+
										'</tr>'+
										'<tr>'+
											'<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Tejido regional</span></td>'+
											'<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">{point.percentatge_total}</span></td>'+
										'</tr>'+
										'<tr>'+
											'<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px;">* Periodo de referencia: {point.periode}</td>'+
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
						<?php if ($tipus==0) { ?>
						data: [{
							name: 'Cultura',
							y: 100,
							z: 150.34,
							color:'#ffa101',
							percentatge_experiencia:'2,0%',
							percentatge_total : '0,5%',
							val_etiqueta:'150,34 M€',
							variable: 'VAB',
							periode: '2017',
							definicio: 'Actividades vinculadas a la creación y la gestión de manifestaciones artísticas, espectáculos, museos y lugares históricos o naturales, así como a la venta de artículos relacionados.'
						}, {
							name: 'Entretenimiento',
							y: 100,
							z: 209.48,
							color:'#ffa101',
							percentatge_experiencia:'2,8%',
							percentatge_total : '0,7%',
							val_etiqueta:'209,48 M€',
							variable: 'VAB',
							periode: '2017',
							definicio: 'Actividades recreativas vinculadas a parques temáticos o de atracciones y juegos, incluidos los de azar, así como a la venta de artículos relacionados.'
						}, {
							name: 'Deporte',
							y: 100,
							z: 316.89,
							color:'#ffa101',
							percentatge_experiencia:'4,2%',
							percentatge_total : '1,1%',
							val_etiqueta:'316,89 M€',
							variable: 'VAB',
							periode: '2017',
							definicio: 'Actividades vinculadas a la gestión de clubes e instalaciones deportivas, la caza y el alquiler y venta de artículos relacionados.'
						}, {
							name: 'Tecnología, <i>marketing</i> y publicidad',
							y: 100,
							z: 488.66,
							color:'#cccccc',
							percentatge_experiencia:'6,5%',
							percentatge_total : '1,7%',
							val_etiqueta:'488,66 M€',
							variable: 'VAB',
							periode: '2017',
							definicio: 'Actividades vinculadas a la programación y consultoría informática, desarrollo web, relaciones públicas y comunicación.'
						}, {
							name: 'Eventos e intermediación turística',
							y: 100,
							z: 394.75,
							color:'#cccccc',
							percentatge_experiencia:'5,3%',
							percentatge_total : '1,4%',
							val_etiqueta:'394,75 M€',
							variable: 'VAB',
							periode: '2017',
							definicio: 'Actividades vinculadas a la organización de ferias y convenciones, los servicios de reservas y los que prestan las agencias de viajes y otros operadores turísticos.'
						}, {
							name: 'Distribución y logística',
							y: 100,
							z: 401.93,
							color:'#cccccc',
							percentatge_experiencia:'5,4%',
							percentatge_total : '1,4%',
							val_etiqueta:'401,93 M€',
							variable: 'VAB',
							periode: '2017',
							definicio: 'Actividades vinculadas a la intermediación comercial y el <span style="font-style:normal">e-commerce</span>, así como al apoyo a los servicios de transporte aéreo, marítimo o terrestre de pasajeros y mercancías.'
						}, {
							name: 'Alojamiento',
							y: 100,
							z: 3566.51,
							color:'#444444',
							percentatge_experiencia:'47,5%',
							percentatge_total : '12,5%',
							val_etiqueta:'3.566,51 M€',
							variable: 'VAB',
							periode: '2017',
							definicio:'Actividades vinculadas con el alojamiento en hoteles, apartamentos, cámpings y otros establecimientos turísticos similares.'
						}, {
							name: 'Restauración',
							y: 100,
							z: 1973.11,
							color:'#444444',
							percentatge_experiencia:'26,3%',
							percentatge_total : '6,9%',
							val_etiqueta:'1.973,11 M€',
							variable: 'VAB',
							periode: '2017',
							definicio: 'Actividades vinculadas al servicio de comidas y bebidas en restaurantes, bares, cafeterías y establecimientos similares, así como a la provisión de dichos servicios para eventos.'
						}]
					<?php }elseif ($tipus==1) { ?>
						data: [{
							name: 'Cultura',
							y: 100,
							z: 332,
							color:'#ffa101',
							percentatge_experiencia:'2,9%',
							percentatge_total : '0,6%',
							val_etiqueta:'332 empresas',
							variable: 'Tejido empresarial',
							periode: '2019',
							definicio: 'Actividades vinculadas a la creación y la gestión de manifestaciones artísticas, espectáculos, museos y lugares históricos o naturales, así como a la venta de artículos relacionados.'
						}, {
							name: 'Entretenimiento',
							y: 100,
							z: 424,
							color:'#ffa101',
							percentatge_experiencia:'3,7%',
							percentatge_total : '0,7%',
							val_etiqueta:'424 empresas',
							variable: 'Tejido empresarial',
							periode: '2019',
							definicio: 'Actividades recreativas vinculadas a parques temáticos o de atracciones y juegos, incluidos los de azar, así como a la venta de artículos relacionados.'
						}, {
							name: 'Deporte',
							y: 100,
							z: 755,
							color:'#ffa101',
							percentatge_experiencia:'6,6%',
							percentatge_total : '1,3%',
							val_etiqueta:'755 empresas',
							variable: 'Tejido empresarial',
							periode: '2019',
							definicio: 'Actividades vinculadas a la gestión de clubes e instalaciones deportivas, la caza y el alquiler y venta de artículos relacionados.'
						}, {
							name: 'Tecnología, <i>marketing</i> y publicidad',
							y: 100,
							z: 760,
							color:'#cccccc',
							percentatge_experiencia:'6,6%',
							percentatge_total : '1,3%',
							val_etiqueta:'760 empresas',
							variable: 'Tejido empresarial',
							periode: '2019',
							definicio: 'Actividades vinculadas a la programación y consultoría informática, desarrollo web, relaciones públicas y comunicación.'
						}, {
							name: 'Eventos e intermediación turística',
							y: 100,
							z: 400,
							color:'#cccccc',
							percentatge_experiencia:'3,5%',
							percentatge_total : '0,7%',
							val_etiqueta:'400 empresas',
							variable: 'Tejido empresarial',
							periode: '2019',
							definicio: 'Actividades vinculadas a la organización de ferias y convenciones, los servicios de reservas y los que prestan las agencias de viajes y otros operadores turísticos.'
						}, {
							name: 'Distribución y logística',
							y: 100,
							z: 366,
							color:'#cccccc',
							percentatge_experiencia:'3,2%',
							percentatge_total : '0,6%',
							val_etiqueta:'366 empresas',
							variable: 'Tejido empresarial',
							periode: '2019',
							definicio: 'Actividades vinculadas a la intermediación comercial y el <span style="font-style:normal">e-commerce</span>, así como al apoyo a los servicios de transporte aéreo, marítimo o terrestre de pasajeros y mercancías.'
						}, {
							name: 'Alojamiento',
							y: 100,
							z: 2035,
							color:'#444444',
							percentatge_experiencia:'17,7%',
							percentatge_total : '3,5%',
							val_etiqueta:'2.035 empresas',
							variable: 'Tejido empresarial',
							periode: '2019',
							definicio:'Actividades vinculadas con el alojamiento en hoteles, apartamentos, cámpings y otros establecimientos turísticos similares.'
						}, {
							name: 'Restauración',
							y: 100,
							z: 6414,
							color:'#444444',
							percentatge_experiencia:'55,8%',
							percentatge_total : '11,0%',
							val_etiqueta:'6.414 empresas',
							variable: 'Tejido empresarial',
							periode: '2019',
							definicio: 'Actividades vinculadas al servicio de comidas y bebidas en restaurantes, bares, cafeterías y establecimientos similares, así como a la provisión de dichos servicios para eventos.'
						}]
					<?php }elseif ($tipus==2) { ?>
						data: [{
							name: 'Cultura',
							y: 100,
							z: 3289,
							color:'#ffa101',
							percentatge_experiencia:'2,3%',
							percentatge_total : '0,6%',
							val_etiqueta:'3.289 trabajadores',
							variable: 'Empleo',
							periode: '2019',
							definicio: 'Actividades vinculadas a la creación y la gestión de manifestaciones artísticas, espectáculos, museos y lugares históricos o naturales, así como a la venta de artículos relacionados.'
						}, {
							name: 'Entretenimiento',
							y: 100,
							z: 4589,
							color:'#ffa101',
							percentatge_experiencia:'3,2%',
							percentatge_total : '0,9%',
							val_etiqueta:'4.589 trabajadores',
							variable: 'Empleo',
							periode: '2019',
							definicio: 'Actividades recreativas vinculadas a parques temáticos o de atracciones y juegos, incluidos los de azar, así como a la venta de artículos relacionados.'
						}, {
							name: 'Deporte',
							y: 100,
							z: 6671,
							color:'#ffa101',
							percentatge_experiencia:'4,6%',
							percentatge_total : '1,3%',
							val_etiqueta:'6.671 trabajadores',
							variable: 'Empleo',
							periode: '2019',
							definicio: 'Actividades vinculadas a la gestión de clubes e instalaciones deportivas, la caza y el alquiler y venta de artículos relacionados.'
						}, {
							name: 'Tecnología, <i>marketing</i> y publicidad',
							y: 100,
							z: 7995,
							color:'#cccccc',
							percentatge_experiencia:'5,6%',
							percentatge_total : '1,6%',
							val_etiqueta:'7.995 trabajadores',
							variable: 'Empleo',
							periode: '2019',
							definicio: 'Actividades vinculadas a la programación y consultoría informática, desarrollo web, relaciones públicas y comunicación.'
						}, {
							name: 'Eventos e intermediación turística',
							y: 100,
							z: 7392,
							color:'#cccccc',
							percentatge_experiencia:'5,1%',
							percentatge_total : '1,4%',
							val_etiqueta:'7.392 trabajadores',
							variable: 'Empleo',
							periode: '2019',
							definicio: 'Actividades vinculadas a la organización de ferias y convenciones, los servicios de reservas y los que prestan las agencias de viajes y otros operadores turísticos.'
						}, {
							name: 'Distribución y logística',
							y: 100,
							z: 8111,
							color:'#cccccc',
							percentatge_experiencia:'5,6%',
							percentatge_total : '1,6%',
							val_etiqueta:'8.111 trabajadores',
							variable: 'Empleo',
							periode: '2019',
							definicio: 'Actividades vinculadas a la intermediación comercial y el <span style="font-style:normal">e-commerce</span>, así como al apoyo a los servicios de transporte aéreo, marítimo o terrestre de pasajeros y mercancías.'
						}, {
							name: 'Alojamiento',
							y: 100,
							z: 52498,
							color:'#444444',
							percentatge_experiencia:'36,5%',
							percentatge_total : '10,3%',
							val_etiqueta:'52.498 trabajadores',
							variable: 'Empleo',
							periode: '2019',
							definicio:'Actividades vinculadas con el alojamiento en hoteles, apartamentos, cámpings y otros establecimientos turísticos similares.'
						}, {
							name: 'Restauración',
							y: 100,
							z: 53464,
							color:'#444444',
							percentatge_experiencia:'37,1%',
							percentatge_total : '10,5%',
							val_etiqueta:'53.464 trabajadores',
							variable: 'Empleo',
							periode: '2019',
							definicio: 'Actividades vinculadas al servicio de comidas y bebidas en restaurantes, bares, cafeterías y establecimientos similares, así como a la provisión de dichos servicios para eventos.'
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
				var valor = "<?php if ($tipus==0) echo "7.501,68 M€"; elseif($tipus==1) echo "11.486 empresas"; elseif ($tipus==2) echo "144.008 trabajadores"; else echo ""; ?>";
				this.title = r.text('<span style="left:50px;">INDUSTRIAS</span> <br/>EXPERIENCIA <br/><span style="font-weight:bold; font-size: 15px;">'+valor+'</span>', 0, 0)
					.css({
					fontFamily: 'Inter,Arial,sans-serif',
					color: '#444',
					fontSize: '17px',
					align:'middle'					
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
			
			function showHover() {
				alert("olé");
			}
			
		});
		
		function canvia_grafic(tipus) {
			if (tipus >=0)
			document.location.href="presencia_es.php?tipus="+tipus;
		}
	</script>
<body>
	<?php if ($tipus == 0) { ?>
	<div id="hover_titol" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px; font-family: Inter,Arial,sans-serif;">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center; font-weight:bold;">INDUSTRIAS EXPERIENCIA</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">VAB</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">7.501,68 M€</span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Tejido regional</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; ">26,3%</span></td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px;">* Periodo de referencia: 2017</td>
			</tr>
		</table>
	</div>
	<?php }elseif ($tipus == 1) { ?>
	<div id="hover_titol" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px; font-family: Inter,Arial,sans-serif;">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center; font-weight:bold;">INDUSTRIAS EXPERIENCIA</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Tejido empresarial</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">11.486 empresas</span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Tejido regional</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; ">19,7%</span></td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:11px;">* Periodo de referencia: 2019</td>
			</tr>
		</table>
	</div>
	<?php }elseif ($tipus == 2) { ?>
	<div id="hover_titol" class="modalpopup">
		<table style="border:0px;width:265px; font-size:13px; font-family: Inter,Arial,sans-serif;">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center; font-weight:bold;">INDUSTRIAS EXPERIENCIA</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Empleo</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; padding-left: 0px;">144.008 trabajadores</span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101; padding-right: 0px;"><span style="color:#ffa101; font-weight:bold;">% Tejido regional</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; ">28,2%</span></td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:11px;">* Periodo de referencia: 2019</td>
			</tr>
		</table>
	</div>
	<?php } ?>
	<div class="selector">
		<select id="selector" style="width: 300px; color:#444; font-family: Inter,Arial,sans-serif; font-size: 15px;" onChange="canvia_grafic(this.value);">
			<option id="0" disabled style="font-size: 13px; color:#999; line-height: 0.5,">[Selecciona una variable y descubre la actual composición</option>
			<option id="0" disabled style="font-size: 13px; color:#999; line-height: 0.5,">sectorial de las industrias experiencia en Balears]</option>
			<option value="0" <?php if($tipus==0) echo "selected"; ?>>Valor añadido bruto</option>
			<option value="1" <?php if($tipus==1) echo "selected"; ?>>Tejido empresarial</option>
			<option value="2" <?php if($tipus==2) echo "selected"; ?>>Empleo</option>
		</select>
	</div>
	<div id="cercle" class="cercle"></div>
	<div id="container">
	</div>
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

	<br/><br/><br/><br/>
	<div id ="nytg-colorKey" style="margin-top:61px;">
		<ul class="nytg-colorSwatches">
			<li class="change-decrease3 " style="border-radius:50%; width: 18px; height: 18px;"></li>
			<span style="font-size: 14px;">&nbsp;&nbsp;&nbsp;Ocio, cultura y deporte</span>
		</ul>
		<br>
		<ul class="nytg-colorSwatches">
			<li class="change-increase1 " style="border-radius:50%; width: 18px; height: 18px;"></li>
			<span style="font-size: 14px;">&nbsp;&nbsp;&nbsp;Servicios especializados</span>
		</ul>
		<br>
		<ul class="nytg-colorSwatches">
			<li class="change-increase2 " style="border-radius:50%; width: 18px; height: 18px;"></li>
			<span style="font-size: 14px;">&nbsp;&nbsp;&nbsp;Hostelería</span>
		</ul>
	</div>
	<!--<center>
		<div class="g-buttons">
			<button class="g-button g-active" style="border-right: 0px;">1. Distribució</button>
			<button class="g-button" style="border-left: 0px;" onClick="javascript:document.location.href='incidencia.php'" >2. Incidència</button>
			<button class="g-button" onclick="javascript:document.location.href='diferencials_gestio.php'" style="margin-left:-5px;">3. Diferencials de gestió</button>
			<button class="g-button" data-view="sector" onClick="javascript:document.location.href='vista_general.php'" >&laquo; Vista general</button>
		</div>
	</center>-->
	<center>	
		<div class="g-buttons">
			<br/><br/><br/>
			<button style="width: 180px;height: 50px;font-size: 13px;border-top-left-radius: 75px;border-bottom-left-radius: 75px;vertical-align: middle;background-color: #fff;border: 1px solid #ffa101;padding-left: 2px;margin-left: 30px; cursor: pointer;outline: none;">
				<div style="width: 45px;height: 45px;border-radius:50%;text-align:center;background-color:#ffa101;color:#fff;display: table-cell;vertical-align: middle;margin-left: -5px;font-family: Inter,Arial,sans-serif;font-size: 14px;">1</div>
				<div style="margin-top: -30px;float:left;margin-left: 70px;font-family: Inter,Arial,sans-serif;font-size: 14px; color: #444;">Presencia</div>
			</button>
			<button style="width: 180px;height: 50px;font-size: 13px;border-top-left-radius: 75px;border-bottom-left-radius: 75px;vertical-align: middle;background-color: #fff;border: 1px solid #444;padding-left: 2px;margin-left: 30px; cursor: pointer;outline: none;" onClick="javascript:document.location.href='huella_es.php'" >
				<div style="width: 45px;height: 45px;border-radius:50%;text-align:center;background-color:#ccc;color:#fff;display: table-cell;vertical-align: middle;margin-left: -5px;font-family: Inter,Arial,sans-serif;font-size: 14px;">2</div>
				<div style="margin-top: -30px;float:left;margin-left: 55px;font-family: Inter,Arial,sans-serif;font-size: 14px;">Huella territorial</div>
			</button>
			<button style="width: 180px;height: 50px;font-size: 13px;border-top-left-radius: 75px;border-bottom-left-radius: 75px;vertical-align: middle;background-color: #fff;border: 1px solid #444;padding-left: 2px;margin-left: 30px; cursor: pointer;outline: none;" onclick="javascript:document.location.href='performance_es.php'">
				<div style="width: 45px;height: 45px;border-radius:50%;text-align:center;background-color:#ccc;color:#fff;display: table-cell;vertical-align: middle;margin-left: -5px;font-family: Inter,Arial,sans-serif;font-size: 14px;">3</div>
				<div style="margin-top: -30px;float:left;margin-left: 70px;font-family: Inter,Arial,sans-serif;font-size: 14px;">Performance</div>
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