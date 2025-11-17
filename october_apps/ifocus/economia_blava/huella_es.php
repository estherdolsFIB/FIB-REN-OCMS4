<?php 
	$tipus = 1;
	if (!empty($_GET['tipus']))
		$tipus = $_GET['tipus'];


if ($tipus==1) {
	$VAB_mallorca = 1.93;
	$TE_mallorca = 3.99;
	$cVAB_mallorca = 0;
	$cTE_mallorca = 0;
	$IE_VAB_mallorca = 0.951;
	$TI_VAB_mallorca = 17.7;
	$AR_VAB_mallorca = 76.3;
	$IE_TE_mallorca = 0.9;
	$TI_TE_mallorca = 9.9;
	$AR_TE_mallorca = 68.5;
	
	$VAB_menorca = 4.60;
	$TE_menorca = 6.82;
	$cVAB_menorca = 0;
	$cTE_menorca = 1;
	$IE_VAB_menorca = 0.884;
	$TI_VAB_menorca = 16.4;
	$AR_VAB_menorca = 5.3;
	$IE_TE_menorca = 1.171;
	$TI_TE_menorca = 12.9;
	$AR_TE_menorca = 9.5;
	
	$VAB_eivissa = 12.69;
	$TE_eivissa = 12.59;
	$cVAB_eivissa = 1;
	$cTE_eivissa = 1;
	$IE_VAB_eivissa = 1.319;
	$TI_VAB_eivissa = 24.5;
	$AR_VAB_eivissa = 17;
	$IE_TE_eivissa = 1.316;
	$TI_TE_eivissa = 14.5;
	$AR_TE_eivissa = 19.3;
	
	$VAB_formentera = 22.64;
	$TE_formentera = 55.15;
	$cVAB_formentera = 1;
	$cTE_formentera = 1;
	$IE_VAB_formentera = 1.568;
	$TI_VAB_formentera = 29.1;
	$AR_VAB_formentera = 1.3;
	$IE_TE_formentera = 2.385;
	$TI_TE_formentera = 26.3;
	$AR_TE_formentera = 2.8;
	
}elseif ($tipus==2) {
	$VAB_mallorca =8.11;
	$TE_mallorca = 7.79;
	$cVAB_mallorca = 0;
	$cTE_mallorca = 0;
	$IE_VAB_mallorca = 0.796;
	$TI_VAB_mallorca = 0.3;
	$AR_VAB_mallorca = 63.9;
	$IE_TE_mallorca = 0.804;
	$TI_TE_mallorca = 0.4;
	$AR_TE_mallorca = 61.2;
	
	$VAB_menorca = 31.24;
	$TE_menorca = 40.98;
	$cVAB_menorca = 1;
	$cTE_menorca = 1;
	$IE_VAB_menorca = 1.784;
	$TI_VAB_menorca = 0.6;
	$AR_VAB_menorca = 10.7;
	$IE_TE_menorca = 2.029;
	$TI_TE_menorca = 1;
	$AR_TE_menorca = 16.4;
	
	$VAB_eivissa = 29.36;
	$TE_eivissa = 9;
	$cVAB_eivissa = 1;
	$cTE_eivissa = 1;
	$IE_VAB_eivissa = 1.737;
	$TI_VAB_eivissa = 0.6;
	$AR_VAB_eivissa = 22.4;
	$IE_TE_eivissa = 1.226;
	$TI_TE_eivissa = 0.6;
	$AR_TE_eivissa = 17.9;
	
	$VAB_formentera = 99.73;
	$TE_formentera = 110.68;
	$cVAB_formentera = 1;
	$cTE_formentera = 1;
	$IE_VAB_formentera = 3.504;
	$TI_VAB_formentera = 1.2;
	$AR_VAB_formentera = 3;
	$IE_TE_formentera = 3.779;
	$TI_TE_formentera = 1.9;
	$AR_TE_formentera = 4.4;
	
}elseif ($tipus==3) {
	$VAB_mallorca =2;
	$TE_mallorca = 1;
	$cVAB_mallorca = 1;
	$cTE_mallorca = 1;
	$IE_VAB_mallorca = 1.04;
	$TI_VAB_mallorca = 0.1;
	$AR_VAB_mallorca = 83.4;
	$IE_TE_mallorca = 1.025;
	$TI_TE_mallorca = 5.5;
	$AR_TE_mallorca = 78;
	
	$VAB_menorca = 17.57;
	$TE_menorca = 1;
	$cVAB_menorca = 0;
	$cTE_menorca = 0;
	$IE_VAB_menorca = 0.559;
	$TI_VAB_menorca = 0.1;
	$AR_VAB_menorca = 3.4;
	$IE_TE_menorca = 1.165;
	$TI_TE_menorca = 6.3;
	$AR_TE_menorca = 9.4;
	
	$VAB_eivissa = 1;
	$TE_eivissa = 6.59;
	$cVAB_eivissa = 1;
	$cTE_eivissa = 1;
	$IE_VAB_eivissa = 1.024;
	$TI_VAB_eivissa = 0.1;
	$AR_VAB_eivissa = 13.2;
	$IE_TE_eivissa = 0.861;
	$TI_TE_eivissa = 4.6;
	$AR_TE_eivissa = 12.6;
	
	$VAB_formentera = 1;
	$TE_formentera = 1;
	$cVAB_formentera = 1;
	$cTE_formentera = 1;
	$IE_VAB_formentera = 0;
	$TI_VAB_formentera = 0;
	$AR_VAB_formentera = 0;
	$IE_TE_formentera = 0;
	$TI_TE_formentera = 0;
	$AR_TE_formentera = 0;
	
}elseif ($tipus==4) {
	$VAB_mallorca = 1;
	$TE_mallorca = 8.03;
	$cVAB_mallorca = 1;
	$cTE_mallorca = 1;
	$IE_VAB_mallorca = 1.019;
	$TI_VAB_mallorca = 0.3;
	$AR_VAB_mallorca = 81.7;
	$IE_TE_mallorca = 0.798;
	$TI_TE_mallorca = 0.1;
	$AR_TE_mallorca = 60.8;
	
	$VAB_menorca = 23.95;
	$TE_menorca = 12.99;
	$cVAB_menorca = 0;
	$cTE_menorca = 1;
	$IE_VAB_menorca = 0.399;
	$TI_VAB_menorca = 0.1;
	$AR_VAB_menorca = 2.4;
	$IE_TE_menorca = 1.326;
	$TI_TE_menorca = 0.2;
	$AR_TE_menorca = 10.8;
	
	$VAB_eivissa = 9.16;
	$TE_eivissa = 33.8;
	$cVAB_eivissa = 1;
	$cTE_eivissa = 1;
	$IE_VAB_eivissa = 1.23;
	$TI_VAB_eivissa = 0.4;
	$AR_VAB_eivissa = 15.9;
	$IE_TE_eivissa = 1.848;
	$TI_TE_eivissa = 0.2;
	$AR_TE_eivissa = 27.1;
	
	$VAB_formentera = 1;
	$TE_formentera = 9.21;
	$cVAB_formentera = 1;
	$cTE_formentera = 1;
	$IE_VAB_formentera = 0;
	$TI_VAB_formentera = 0;
	$AR_VAB_formentera = 0;
	$IE_TE_formentera = 1.231;
	$TI_TE_formentera = 0.1;
	$AR_TE_formentera = 1.4;
	
}elseif ($tipus==5) {
	$VAB_mallorca = 1;
	$TE_mallorca = 0;
	$cVAB_mallorca = 1;
	$cTE_mallorca = 1;
	$IE_VAB_mallorca = 1.008;
	$TI_VAB_mallorca = 0.6;
	$AR_VAB_mallorca = 80.8;
	$IE_TE_mallorca = 1;
	$TI_TE_mallorca = 0.7;
	$AR_TE_mallorca = 76.1;
	
	$VAB_menorca = 8.19;
	$TE_menorca = 1.87;
	$cVAB_menorca = 1;
	$cTE_menorca = 1;
	$IE_VAB_menorca = 1.206;
	$TI_VAB_menorca = 0.7;
	$AR_VAB_menorca = 7.3;
	$IE_TE_menorca = 1.047;
	$TI_TE_menorca = 0.8;
	$AR_TE_menorca = 8.5;
	
	$VAB_eivissa = 4.5;
	$TE_eivissa = 1;
	$cVAB_eivissa = 0;
	$cTE_eivissa = 0;
	$IE_VAB_eivissa = 0.887;
	$TI_VAB_eivissa = 0.5;
	$AR_VAB_eivissa = 11.4;
	$IE_TE_eivissa = 0.994;
	$TI_TE_eivissa = 0.7;
	$AR_TE_eivissa = 14.5;
	
	$VAB_formentera = 18.17;
	$TE_formentera = 9.87;
	$cVAB_formentera = 0;
	$cTE_formentera = 0;
	$IE_VAB_formentera = 0.554;
	$TI_VAB_formentera = 0.3;
	$AR_VAB_formentera = 0.5;
	$IE_TE_formentera = 0.752;
	$TI_TE_formentera = 0.5;
	$AR_TE_formentera = 0.9;
	
}elseif ($tipus==6) {
	$VAB_mallorca = 13.14;
	$TE_mallorca = 10.67;
	$cVAB_mallorca = 0;
	$cTE_mallorca = 0;
	$IE_VAB_mallorca = 0.67;
	$TI_VAB_mallorca = 0.3;
	$AR_VAB_mallorca = 53.8;
	$IE_TE_mallorca = 0.732;
	$TI_TE_mallorca = 0.7;
	$AR_TE_mallorca = 55.7;
	
	$VAB_menorca = 22.54;
	$TE_menorca = 11.27;
	$cVAB_menorca = 1;
	$cTE_menorca = 1;
	$IE_VAB_menorca = 1.566;
	$TI_VAB_menorca = 0.6;
	$AR_VAB_menorca = 9.4;
	$IE_TE_menorca = 1.283;
	$TI_TE_menorca = 1.2;
	$AR_TE_menorca = 10.4;
	
	$VAB_eivissa = 60.04;
	$TE_eivissa = 39.64;
	$cVAB_eivissa = 1;
	$cTE_eivissa = 1;
	$IE_VAB_eivissa = 2.507;
	$TI_VAB_eivissa = 1;
	$AR_VAB_eivissa = 32.3;
	$IE_TE_eivissa = 1.995;
	$TI_TE_eivissa = 1.8;
	$AR_TE_eivissa = 29.2;
	
	$VAB_formentera = 170;
	$TE_formentera = 120.40;
	$cVAB_formentera = 1;
	$cTE_formentera = 1;
	$IE_VAB_formentera = 5.268;
	$TI_VAB_formentera = 2.1;
	$AR_VAB_formentera = 4.5;
	$IE_TE_formentera = 4.022;
	$TI_TE_formentera = 3.7;
	$AR_TE_formentera = 4.7;
	
}elseif ($tipus==7) {
	$VAB_mallorca = 2;
	$TE_mallorca = 5.5;
	$cVAB_mallorca = 0;
	$cTE_mallorca = 0;
	$IE_VAB_mallorca = 0.96;
	$TI_VAB_mallorca = 12.4;
	$AR_VAB_mallorca = 77;
	$IE_TE_mallorca = 0.862;
	$TI_TE_mallorca = 2.9;
	$AR_TE_mallorca = 65.6;
	
	$VAB_menorca = 7.79;
	$TE_menorca = 8.18;
	$cVAB_menorca = 0;
	$cTE_menorca = 1;
	$IE_VAB_menorca = 0.804;
	$TI_VAB_menorca = 10.4;
	$AR_VAB_menorca = 4.8;
	$IE_TE_menorca = 1.205;
	$TI_TE_menorca = 4.1;
	$AR_TE_menorca = 9.8;
	
	$VAB_eivissa = 12.52;
	$TE_eivissa = 16.98;
	$cVAB_eivissa = 1;
	$cTE_eivissa = 1;
	$IE_VAB_eivissa = 1.314;
	$TI_VAB_eivissa = 16.9;
	$AR_VAB_eivissa = 17;
	$IE_TE_eivissa = 1.426;
	$TI_TE_eivissa = 4.9;
	$AR_TE_eivissa = 20.9;
	
	$VAB_formentera = 16.6;
	$TE_formentera = 90.05;
	$cVAB_formentera = 1;
	$cTE_formentera = 1;
	$IE_VAB_formentera = 1.417;
	$TI_VAB_formentera = 18.3;
	$AR_VAB_formentera = 1.2;
	$IE_TE_formentera = 3.261;
	$TI_TE_formentera = 11.1;
	$AR_TE_formentera = 3.8;
	
}elseif ($tipus==8) {
	$VAB_mallorca = 2.49;
	$TE_mallorca = 2.65;
	$cVAB_mallorca = 0;
	$cTE_mallorca = 0;
	$IE_VAB_mallorca = 0.937;
	$TI_VAB_mallorca = 3.8;
	$AR_VAB_mallorca = 75.2;
	$IE_TE_mallorca = 0.933;
	$TI_TE_mallorca = 5.2;
	$AR_TE_mallorca = 71;
	
	$VAB_menorca = 1;
	$TE_menorca = 2.73;
	$cVAB_menorca = 1;
	$cTE_menorca = 1;
	$IE_VAB_menorca = 1.018;
	$TI_VAB_menorca = 4.1;
	$AR_VAB_menorca = 6.1;
	$IE_TE_menorca = 1.069;
	$TI_TE_menorca = 6;
	$AR_TE_menorca = 8.7;
	
	$VAB_eivissa = 12.45;
	$TE_eivissa = 9.45;
	$cVAB_eivissa = 1;
	$cTE_eivissa = 1;
	$IE_VAB_eivissa = 1.313;
	$TI_VAB_eivissa = 5.3;
	$AR_VAB_eivissa = 16.9;
	$IE_TE_eivissa = 1.237;
	$TI_TE_eivissa = 6.9;
	$AR_TE_eivissa = 18.1;
	
	$VAB_formentera = 41.19;
	$TE_formentera = 35.28;
	$cVAB_formentera = 1;
	$cTE_formentera = 1;
	$IE_VAB_formentera = 2.034;
	$TI_VAB_formentera = 8.2;
	$AR_VAB_formentera = 1.7;
	$IE_TE_formentera = 1.886;
	$TI_TE_formentera = 10.5;
	$AR_TE_formentera = 2.2;
}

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
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<script src="js/animateprogress.js"></script>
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
		
		function canvia_grafic(tipus) {
			if (tipus >0)
			document.location.href="huella_es.php?tipus="+tipus;
		}
	</script>
<body>
	<div class="selector">
		<select id="selector" style="width: 300px; color:#444; font-family: 'Raleway',Arial, Helvetica, sans-serif; font-size: 15px;" onChange="canvia_grafic(this.value);">
			<option id="0" disabled style="font-size: 13px; color:#999; line-height: 0.5;">[Selecciona un segmento y calibra la incidencia de la </option>
			<option disabled style="font-size: 13px; color:#999; line-height: 0.5;">economía azul en los distintos territorios insulares]</option>

			<option value="1" <?php if($tipus==1) echo "selected"; ?>>Economía azul · Total segmentos</option>
			<option value="2" <?php if($tipus==2) echo "selected"; ?>>Recursos marinos vivos</option>
			<option value="3" <?php if($tipus==3) echo "selected"; ?>>Recursos minerales y energéticos</option>
			<option value="4" <?php if($tipus==4) echo "selected"; ?>>Labores portuarias</option>
			<option value="5" <?php if($tipus==5) echo "selected"; ?>>Construcción y mantenimiento de embarcaciones</option>
			<option value="6" <?php if($tipus==6) echo "selected"; ?>>Transporte marítimo</option>
			<option value="7" <?php if($tipus==7) echo "selected"; ?>>Turismo de costa · Alojamiento</option>
			<option value="8" <?php if($tipus==8) echo "selected"; ?>>Turismo de costa · Resto de actividades</option>
		</select>
	</div>
	<!-- HOVERS -->
	<div id="hover_VABmallorca" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px;">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase;  font-weight:bold;">VAB · Mallorca</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Índice de especialización<sup>a</sup></span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($IE_VAB_mallorca,3,',','.'); ?></span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Tejido insular</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($TI_VAB_mallorca,1,',','.'); ?>%</span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Aportación regional</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($AR_VAB_mallorca,1,',','.'); ?>%</span></td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px;"><sup>a</sup> Un valor superior (inferior) a la unidad indica que la concentración insular de la economia azul es superior (inferior) a la del conjunto del archipiélago.</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px; padding-top: 0px;">* Periodo de referencia: 2017</td>
			</tr>
		</table>
	</div>
	<div id="hover_TEmallorca" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px;">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase;  font-weight:bold;">Tejido empresarial · Mallorca</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Índice de especialización<sup>a</sup></span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($IE_TE_mallorca,3,',','.'); ?></span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Tejido insular</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($TI_TE_mallorca,1,',','.'); ?>%</span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Aportación regional</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($AR_TE_mallorca,1,',','.'); ?>%</span></td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px;"><sup>a</sup> Un valor superior (inferior) a la unidad indica que la concentración insular de la economia azul es superior (inferior) a la del conjunto del archipiélago.</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px; padding-top: 0px;">* Periodo de referencia: 2018</td>
			</tr>
		</table>
	</div>
	<div id="hover_VABmenorca" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px;">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase;  font-weight:bold;">VAB · Menorca</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Índice de especialización<sup>a</sup></span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($IE_VAB_menorca,3,',','.'); ?></span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Tejido insular</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($TI_VAB_menorca,1,',','.'); ?>%</span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Aportación regional</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($AR_VAB_menorca,1,',','.'); ?>%</span></td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px;"><sup>a</sup> Un valor superior (inferior) a la unidad indica que la concentración insular de la economia azul es superior (inferior) a la del conjunto del archipiélago.</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px; padding-top: 0px;">* Periodo de referencia: 2017</td>
			</tr>
		</table>
	</div>
	<div id="hover_TEmenorca" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px;">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase;  font-weight:bold;">Tejido empresarial · Menorca</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Índice de especialización<sup>a</sup></span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($IE_TE_menorca,3,',','.'); ?></span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Tejido insular</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($TI_TE_menorca,1,',','.'); ?>%</span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Aportación regional</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($AR_TE_menorca,1,',','.'); ?>%</span></td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px;"><sup>a</sup> Un valor superior (inferior) a la unidad indica que la concentración insular de la economia azul es superior (inferior) a la del conjunto del archipiélago.</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px; padding-top: 0px;">* Periodo de referencia: 2018</td>
			</tr>
		</table>
	</div>
	<div id="hover_VABeivissa" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px;">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase;  font-weight:bold;">VAB · Eivissa</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Índice de especialización<sup>a</sup></span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($IE_VAB_eivissa,3,',','.'); ?></span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Tejido insular</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($TI_VAB_eivissa,1,',','.'); ?>%</span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Aportación regional</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($AR_VAB_eivissa,1,',','.'); ?>%</span></td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px;"><sup>a</sup> Un valor superior (inferior) a la unidad indica que la concentración insular de la economia azul es superior (inferior) a la del conjunto del archipiélago.</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px; padding-top: 0px;">* Periodo de referencia: 2017</td>
			</tr>
		</table>
	</div>
	<div id="hover_TEeivissa" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px;">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase;  font-weight:bold;">Tejido empresarial · Eivissa</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Índice de especialización<sup>a</sup></span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($IE_TE_eivissa,3,',','.'); ?></span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Tejido insular</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($TI_TE_eivissa,1,',','.'); ?>%</span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Aportación regional</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($AR_TE_eivissa,1,',','.'); ?>%</span></td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px;"><sup>a</sup> Un valor superior (inferior) a la unidad indica que la concentración insular de la economia azul es superior (inferior) a la del conjunto del archipiélago.</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px; padding-top: 0px;">* Periodo de referencia: 2018</td>
			</tr>
		</table>
	</div>
	<div id="hover_VABformentera" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px;">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase;  font-weight:bold;">VAB · Formentera</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Índice de especialización<sup>a</sup></span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($IE_VAB_formentera,3,',','.'); ?></span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Tejido insular</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($TI_VAB_formentera,1,',','.'); ?>%</span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Aportación regional</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($AR_VAB_formentera,1,',','.'); ?>%</span></td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px;"><sup>a</sup> Un valor superior (inferior) a la unidad indica que la concentración insular de la economia azul es superior (inferior) a la del conjunto del archipiélago.</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px; padding-top: 0px;">* Periodo de referencia: 2017</td>
			</tr>
		</table>
	</div>
	<div id="hover_TEformentera" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px;">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase;  font-weight:bold;">Tejido empresarial · Formentera</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Índice de especialización<sup>a</sup></span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($IE_TE_formentera,3,',','.'); ?></span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Tejido insular</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($TI_TE_formentera,1,',','.'); ?>%</span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Aportación regional</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($AR_TE_formentera,1,',','.'); ?>%</span></td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px;"><sup>a</sup> Un valor superior (inferior) a la unidad indica que la concentración insular de la economia azul es superior (inferior) a la del conjunto del archipiélago.</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px; padding-top: 0px;">* Periodo de referencia: 2018</td>
			</tr>
		</table>
	</div>
	<!-- FI
	<!-- FI HOVERS -->
	<div id="container">
		<center>
			<div class="cercle">
				<span>VAB</span>
				<table style="width: 380px; border: 1px;margin-top:35px; margin-bottom: 20px; margin-left: 30px; table-layout: fixed !important; height: 390px; font-size: 13px; border-collapse: collapse; border-spacing: 0px;" cellpadding="0" cellspacing="0">
					
					<tr>
						<td style="width: 80px;" onmouseover="javascript:document.getElementById('hover_VABmallorca').style.display='block';" onmouseout="javascript:document.getElementById('hover_VABmallorca').style.display='none';">Mallorca</td>
						<td style="width: 95px;">
							<?php if ($IE_VAB_mallorca<1) { ?>
							<progress id="VAB_mallorca" class="barra_negativa" max="170" value="<?php echo $VAB_mallorca; ?>" onmouseover="javascript:document.getElementById('hover_VABmallorca').style.display='block';" onmouseout="javascript:document.getElementById('hover_VABmallorca').style.display='none';"></progress>
							<?php } ?>
						</td>
						<td style="width: 205px; border-left: 1px solid #444;">
							<?php if ($IE_VAB_mallorca>=1) { ?>
							<progress id="VAB_mallorca" max="170" value="<?php echo $VAB_mallorca; ?>" onmouseover="javascript:document.getElementById('hover_VABmallorca').style.display='block';" onmouseout="javascript:document.getElementById('hover_VABmallorca').style.display='none';"></progress>
							<?php } ?>
						</td>
					</tr>
					<tr>
						<td style="width: 80px;" onmouseover="javascript:document.getElementById('hover_VABmenorca').style.display='block';" onmouseout="javascript:document.getElementById('hover_VABmenorca').style.display='none';">Menorca</td>
						<td style="width: 95px;">
							<?php if ($IE_VAB_menorca<1) { ?>
							<progress id="VAB_menorca" class="barra_negativa" max="170" value="<?php echo $VAB_menorca; ?>" onmouseover="javascript:document.getElementById('hover_VABmenorca').style.display='block';" onmouseout="javascript:document.getElementById('hover_VABmenorca').style.display='none';"></progress>
							<?php } ?>
						</td>
						<td style="width: 205px; border-left: 1px solid #444;">
							<?php if ($IE_VAB_menorca>=1) { ?>
							<progress id="VAB_menorca" max="170" value="<?php echo $VAB_menorca; ?>" onmouseover="javascript:document.getElementById('hover_VABmenorca').style.display='block';" onmouseout="javascript:document.getElementById('hover_VABmenorca').style.display='none';"></progress>
							<?php } ?>
						</td>
					</tr>
					<tr>
						<td style="width: 80px;" onmouseover="javascript:document.getElementById('hover_VABeivissa').style.display='block';" onmouseout="javascript:document.getElementById('hover_VABeivissa').style.display='none';">Eivissa</td>
						<td style="width: 95px;">
							<?php if ($IE_VAB_eivissa<1) { ?>
							<progress id="VAB_eivissa" class="barra_negativa" max="170" value="<?php echo $VAB_eivissa; ?>" onmouseover="javascript:document.getElementById('hover_VABeivissa').style.display='block';" onmouseout="javascript:document.getElementById('hover_VABeivissa').style.display='none';"></progress>
							<?php } ?>
						</td>
						<td style="width: 205px; border-left: 1px solid #444;">
							<?php if ($IE_VAB_eivissa>=1) { ?>
							<progress id="VAB_eivissa" max="170" value="<?php echo $VAB_eivissa; ?>" onmouseover="javascript:document.getElementById('hover_VABeivissa').style.display='block';" onmouseout="javascript:document.getElementById('hover_VABeivissa').style.display='none';"></progress>
							<?php } ?>
						</td>
					</tr>
					<tr>
						<td style="width: 80px;" onmouseover="javascript:document.getElementById('hover_VABformentera').style.display='block';" onmouseout="javascript:document.getElementById('hover_VABformentera').style.display='none';">Formentera</td>
						<td style="width: 95px;">
							<?php if ($IE_VAB_formentera<1) { ?>
							<progress id="VAB_formentera" class="barra_negativa" max="170" value="<?php echo $VAB_formentera; ?>" onmouseover="javascript:document.getElementById('hover_VABformentera').style.display='block';" onmouseout="javascript:document.getElementById('hover_VABformentera').style.display='none';"></progress>
							<?php } ?>
						</td>
						<td style="width: 205px; border-left: 1px solid #444;">
							<?php if ($IE_VAB_formentera>=1) { ?>
							<progress id="VAB_formentera" max="170" value="<?php echo $VAB_formentera; ?>" onmouseover="javascript:document.getElementById('hover_VABformentera').style.display='block';" onmouseout="javascript:document.getElementById('hover_VABformentera').style.display='none';"></progress>
							<?php } ?>
						</td>
					</tr>
					
					<tr>
						<td style="width: 100px;"></td>
						<td style="width: 100px;"></td>
						<td style="width: 100px; border-left: 1px solid #444;"></td>
						<td></td>
					</tr>
					<tr style="height: 35px;">
						<td colspan="4" style="text-align: center; display: block;">
							<div class="cercle" style="width: 35px; height: 35px; margin-left: 147px; text-align: center; vertical-align: center;">
								<img src="img/balears.png" style="position: relative; left: -8px; top: 3px;" />
							</div>
						</td>
					</tr>
					<tr>
						<td style="width: 100px;"></td>
						<td style="width: 100px;"></td>
						<td style="width: 100px; border-left: 1px solid #444;"></td>
						<td></td>
					</tr>
					<tr>
						<td style="width: 80px;" onmouseover="javascript:document.getElementById('hover_TEmallorca').style.display='block';" onmouseout="javascript:document.getElementById('hover_TEmallorca').style.display='none';">Mallorca</td>
						<td style="width: 95px;">
							<?php if ($IE_TE_mallorca<1) { ?>
							<progress id="TE_mallorca" class="barra_negativa" max="170" value="<?php echo $TE_mallorca; ?>" onmouseover="javascript:document.getElementById('hover_TEmallorca').style.display='block';" onmouseout="javascript:document.getElementById('hover_TEmallorca').style.display='none';"></progress>
							<?php } ?>
						</td>
						<td style="width: 205px; border-left: 1px solid #444;">
							<?php if ($IE_TE_mallorca>=1) { ?>
							<progress id="TE_mallorca" max="170" value="<?php echo $TE_mallorca; ?>" onmouseover="javascript:document.getElementById('hover_TEmallorca').style.display='block';" onmouseout="javascript:document.getElementById('hover_TEmallorca').style.display='none';"></progress>
							<?php } ?>
						</td>
					</tr>
					<tr>
						<td style="width: 80px;" onmouseover="javascript:document.getElementById('hover_TEmenorca').style.display='block';" onmouseout="javascript:document.getElementById('hover_TEmenorca').style.display='none';">Menorca</td>
						<td style="width: 95px;">
							<?php if ($IE_TE_menorca<1) { ?>
							<progress id="TE_menorca" class="barra_negativa" max="170" value="<?php echo $TE_menorca; ?>" onmouseover="javascript:document.getElementById('hover_TEmenorca').style.display='block';" onmouseout="javascript:document.getElementById('hover_TEmenorca').style.display='none';"></progress>
							<?php } ?>
						</td>
						<td style="width: 205px; border-left: 1px solid #444;">
							<?php if ($IE_TE_menorca>=1) { ?>
							<progress id="TE_menorca" max="170" value="<?php echo $TE_menorca; ?>" onmouseover="javascript:document.getElementById('hover_TEmenorca').style.display='block';" onmouseout="javascript:document.getElementById('hover_TEmenorca').style.display='none';"></progress>
							<?php } ?>
						</td>
					</tr>
					<tr>
						<td style="width: 80px;" onmouseover="javascript:document.getElementById('hover_TEeivissa').style.display='block';" onmouseout="javascript:document.getElementById('hover_TEeivissa').style.display='none';">Eivissa</td>
						<td style="width: 95px;">
							<?php if ($IE_TE_eivissa<1) { ?>
							<progress id="TE_eivissa" class="barra_negativa" max="170" value="<?php echo $TE_eivissa; ?>" onmouseover="javascript:document.getElementById('hover_TEeivissa').style.display='block';" onmouseout="javascript:document.getElementById('hover_TEeivissa').style.display='none';"></progress>
							<?php } ?>
						</td>
						<td style="width: 205px; border-left: 1px solid #444;">
							<?php if ($IE_TE_eivissa>=1) { ?>
							<progress id="TE_eivissa" max="170" value="<?php echo $TE_eivissa; ?>" onmouseover="javascript:document.getElementById('hover_TEeivissa').style.display='block';" onmouseout="javascript:document.getElementById('hover_TEeivissa').style.display='none';"></progress>
							<?php } ?>
						</td>
					</tr>
					<tr>
						<td style="width: 80px;" onmouseover="javascript:document.getElementById('hover_TEformentera').style.display='block';" onmouseout="javascript:document.getElementById('hover_TEformentera').style.display='none';">Formentera</td>
						<td style="width: 95px;">
							<?php if ($IE_TE_formentera<1) { ?>
							<progress id="TE_formentera" class="barra_negativa" max="170" value="<?php echo $TE_formentera; ?>" onmouseover="javascript:document.getElementById('hover_TEformentera').style.display='block';" onmouseout="javascript:document.getElementById('hover_TEformentera').style.display='none';"></progress>
							<?php } ?>
						</td>
						<td style="width: 205px; border-left: 1px solid #444;">
							<?php if ($IE_TE_formentera>=1) { ?>
							<progress id="TE_formentera" max="170" value="<?php echo $TE_formentera; ?>" onmouseover="javascript:document.getElementById('hover_TEformentera').style.display='block';" onmouseout="javascript:document.getElementById('hover_TEformentera').style.display='none';"></progress>
							<?php } ?>
						</td>
					</tr>
				</table>
				<span>TEJIDO<br/>EMPRESARIAL</span>
			</div>
		</center>
	</div>

	<div id ="nytg-colorKey"  style="margin-top:101px; width: 320px;">
		<ul class="nytg-colorSwatches">
			<li class="change-decrease3" style="border-radius:50%; width: 18px; height: 18px;"></li><span style="font-size: 14px;">&nbsp;&nbsp;&nbsp;Especialización superior a la media regional</span>
		</ul>
		<br>
		<ul class="nytg-colorSwatches">
			<li class="change-increase3" style="border-radius:50%; width: 18px; height: 18px;"></li><span style="font-size: 14px;">&nbsp;&nbsp;&nbsp;Especialización inferior a la media regional</span>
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
			<button style="width: 180px;height: 50px;font-size: 13px;border-top-left-radius: 75px;border-bottom-left-radius: 75px;vertical-align: middle;background-color: #fff;border: 1px solid #444;padding-left: 2px;margin-left: 30px; cursor: pointer;outline: none;" onClick="javascript:document.location.href='presencia_es.php?tipus=0'">
				<div style="width: 45px;height: 45px;border-radius:50%;text-align:center;background-color:#ccc;color:#fff;display: table-cell;vertical-align: middle;margin-left: -5px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px;">1</div>
				<div style="margin-top: -30px;float:left;margin-left: 70px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px; color: #444;">Presencia</div>
			</button>
			<button style="width: 180px;height: 50px;font-size: 13px;border-top-left-radius: 75px;border-bottom-left-radius: 75px;vertical-align: middle;background-color: #fff;border: 1px solid #ffa101;padding-left: 2px;margin-left: 30px; cursor: pointer;outline: none;" onclick="javascript:document.location.href='huella_es.php'">
				<div style="width: 45px;height: 45px;border-radius:50%;text-align:center;background-color:#ffa101;color:#fff;display: table-cell;vertical-align: middle;margin-left: -5px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px;">2</div>
				<div style="margin-top: -30px;float:left;margin-left: 55px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px;">Huella territorial</div>
			</button>
			<button style="width: 180px;height: 50px;font-size: 13px;border-top-left-radius: 75px;border-bottom-left-radius: 75px;vertical-align: middle;background-color: #fff;border: 1px solid #444;padding-left: 2px;margin-left: 30px; cursor: pointer;outline: none;" onclick="javascript:document.location.href='performance_es.php'">
				<div style="width: 45px;height: 45px;border-radius:50%;text-align:center;background-color:#ccc;color:#fff;display: table-cell;vertical-align: middle;margin-left: -5px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px;">3</div>
				<div style="margin-top: -30px;float:left;margin-left: 70px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px;">Performance</div>
			</button>
			<button style="width: 45px;height: 45px;font-size: 13px;border-radius: 50%;vertical-align: middle;background-color: #FFA101;border: 0px solid #444;padding-left: 2px;margin-left: 30px; color:#fff;font-size: 20px; cursor: pointer;outline: none;" onclick="javascript:document.location.href='vista_general_es.php'">
				<!--<div style="width: 45px;height: 45px;border-radius:50%;text-align:center;background-color:#ffa101;color:#fff;display: table-cell;vertical-align: middle;margin-left: -5px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 20px;">&laquo;</div>
				<div style="margin-top: -50px;float:left;margin-left: 70px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px;"></div>-->
				<img src="img/ifocus.png" style="width: 25px; margin-top:6px; margin-left: 4px;">
			</button>
		</div>
	</center>

<script type="text/javascript"> 

	window.onload = function() { 
		
		animateprogress("#VAB_mallorca",<?php echo $VAB_mallorca; ?>);
		animateprogress("#VAB_menorca",<?php echo $VAB_menorca; ?>);
		animateprogress("#VAB_eivissa",<?php echo $VAB_eivissa; ?>);
		animateprogress("#VAB_formentera",<?php echo $VAB_formentera; ?>);
		animateprogress("#TE_mallorca",<?php echo $TE_mallorca; ?>);
		animateprogress("#TE_menorca",<?php echo $TE_menorca; ?>);
		animateprogress("#TE_eivissa",<?php echo $TE_eivissa; ?>);
		animateprogress("#TE_formentera",<?php echo $TE_formentera; ?>);
		
	} 


</script>
</body>
</html>