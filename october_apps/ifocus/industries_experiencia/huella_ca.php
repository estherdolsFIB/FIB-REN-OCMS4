<?php 
	$tipus = 1;
	if (!empty($_GET['tipus']))
		$tipus = $_GET['tipus'];


if ($tipus==1) {
	$VAB_mallorca = 3;
	$TE_mallorca = 3.51;
	$cVAB_mallorca = 0;
	$cTE_mallorca = 0;
	$IE_VAB_mallorca = 0.962;
	$TI_VAB_mallorca = 25.3;
	$AR_VAB_mallorca = 77.1;
	$IE_TE_mallorca = 0.953;
	$TI_TE_mallorca = 18.8;
	$AR_TE_mallorca = 72.5;
	
	$VAB_menorca = 7.56;
	$TE_menorca = 3.45;
	$cVAB_menorca = 0;
	$cTE_menorca = 1;
	$IE_VAB_menorca = 0.9;
	$TI_VAB_menorca = 23.7;
	$AR_VAB_menorca = 5.4;
	$IE_TE_menorca = 1.046;
	$TI_TE_menorca = 20.6;
	$AR_TE_menorca = 8.5;
	
	$VAB_eivissa = 18.82;
	$TE_eivissa = 11.97;
	$cVAB_eivissa = 1;
	$cTE_eivissa = 1;
	$IE_VAB_eivissa = 1.250;
	$TI_VAB_eivissa = 32.9;
	$AR_VAB_eivissa = 16.2;
	$IE_TE_eivissa = 1.159;
	$TI_TE_eivissa = 22.8;
	$AR_TE_eivissa = 17.0;
	
	$VAB_formentera = 32.42;
	$TE_formentera = 54.96;
	$cVAB_formentera = 1;
	$cTE_formentera = 1;
	$IE_VAB_formentera = 1.43;
	$TI_VAB_formentera = 37.7;
	$AR_VAB_formentera = 1.2;
	$IE_TE_formentera = 1.73;
	$TI_TE_formentera = 34.1;
	$AR_TE_formentera = 2.0;
	
}elseif ($tipus==2) {
	$VAB_mallorca = 3.07;
	$TE_mallorca = 3.83;
	$cVAB_mallorca = 0;
	$cTE_mallorca = 0;
	$IE_VAB_mallorca = 0.959;
	$TI_VAB_mallorca = 0.5;
	$AR_VAB_mallorca = 76.8;
	$IE_TE_mallorca = 0.949;
	$TI_TE_mallorca = 0.5;
	$AR_TE_mallorca = 72.2;
	
	$VAB_menorca = 35.74;
	$TE_menorca = 54.65;
	$cVAB_menorca = 1;
	$cTE_menorca = 1;
	$IE_VAB_menorca = 1.474;
	$TI_VAB_menorca = 0.8;
	$AR_VAB_menorca = 8.9;
	$IE_TE_menorca = 1.726;
	$TI_TE_menorca = 1;
	$AR_TE_menorca = 14.0;
	
	$VAB_eivissa = 5.63;
	$TE_eivissa = 9.8;
	$cVAB_eivissa = 1;
	$cTE_eivissa = 0;
	$IE_VAB_eivissa = 1.075;
	$TI_VAB_eivissa = 0.6;
	$AR_VAB_eivissa = 14.0;
	$IE_TE_eivissa = 0.87;
	$TI_TE_eivissa = 0.5;
	$AR_TE_eivissa = 12.8;
	
	$VAB_formentera = 49.92;
	$TE_formentera = 6.57;
	$cVAB_formentera = 0;
	$cTE_formentera = 0;
	$IE_VAB_formentera = 0.337;
	$TI_VAB_formentera = 0.2;
	$AR_VAB_formentera = 0.3;
	$IE_TE_formentera = 0.913;
	$TI_TE_formentera = 0.5;
	$AR_TE_formentera = 1.1;
	
}elseif ($tipus==3) {
	$VAB_mallorca = 9.19;
	$TE_mallorca =6.47;
	$cVAB_mallorca = 0;
	$cTE_mallorca = 0;
	$IE_VAB_mallorca = 0.878;
	$TI_VAB_mallorca = 0.6;
	$AR_VAB_mallorca = 70.3;
	$IE_TE_mallorca = 0.941;
	$TI_TE_mallorca = 0.7;
	$AR_TE_mallorca = 71.5;
	
	$VAB_menorca = 20.45;
	$TE_menorca = 3;
	$cVAB_menorca = 0;
	$cTE_menorca = 0;
	$IE_VAB_menorca = 0.729;
	$TI_VAB_menorca = 0.5;
	$AR_VAB_menorca = 4.4;
	$IE_TE_menorca = 0.974;
	$TI_TE_menorca = 0.7;
	$AR_TE_menorca = 7.9;
	
	$VAB_eivissa = 68.31;
	$TE_eivissa = 22.83;
	$cVAB_eivissa = 1;
	$cTE_eivissa = 1;
	$IE_VAB_eivissa = 1.907;
	$TI_VAB_eivissa = 1.4;
	$AR_VAB_eivissa = 24.8;
	$IE_TE_eivissa = 1.303;
	$TI_TE_eivissa = 0.9;
	$AR_TE_eivissa = 19.2;
	
	$VAB_formentera = 32.80;
	$TE_formentera = 17.04;
	$cVAB_formentera =0;
	$cTE_formentera = 1;
	$IE_VAB_formentera = 0.564;
	$TI_VAB_formentera = 0.4;
	$AR_VAB_formentera = 0.5;
	$IE_TE_formentera = 1.226;
	$TI_TE_formentera = 0.9;
	$AR_TE_formentera = 1.4;
	
}elseif ($tipus==4) {
	$VAB_mallorca = 1;
	$TE_mallorca = 3;
	$cVAB_mallorca = 1;
	$cTE_mallorca = 0;
	$IE_VAB_mallorca = 1.008;
	$TI_VAB_mallorca = 1.1;
	$AR_VAB_mallorca = 80.7;
	$IE_TE_mallorca = 0.96;
	$TI_TE_mallorca = 1.2;
	$AR_TE_mallorca = 73.0;
	
	$VAB_menorca = 16.49;
	$TE_menorca = 23.38;
	$cVAB_menorca = 1;
	$cTE_menorca = 1;
	$IE_VAB_menorca = 1.219;
	$TI_VAB_menorca = 1.4;
	$AR_VAB_menorca = 7.4;
	$IE_TE_menorca = 1.31;
	$TI_TE_menorca = 1.7;
	$AR_TE_menorca = 10.6;
	
	$VAB_eivissa =11.79;
	$TE_eivissa = 3;
	$cVAB_eivissa = 0;
	$cTE_eivissa = 0;
	$IE_VAB_eivissa = 0.843;
	$TI_VAB_eivissa = 0.9;
	$AR_VAB_eivissa = 11.0;
	$IE_TE_eivissa = 0.982;
	$TI_TE_eivissa = 1.3;
	$AR_TE_eivissa = 14.4;
	
	$VAB_formentera = 9.56;
	$TE_formentera = 50.02;
	$cVAB_formentera = 1;
	$cTE_formentera = 1;
	$IE_VAB_formentera = 1.127;
	$TI_VAB_formentera = 1.3;
	$AR_VAB_formentera = 1;
	$IE_TE_formentera = 1.664;
	$TI_TE_formentera = 2.2;
	$AR_TE_formentera = 1.9;
	
}elseif ($tipus==5) {
	$VAB_mallorca = 6.52;
	$TE_mallorca = 8.75;
	$cVAB_mallorca = 1;
	$cTE_mallorca = 1;
	$IE_VAB_mallorca = 1.087;
	$TI_VAB_mallorca = 1.9;
	$AR_VAB_mallorca = 87;
	$IE_TE_mallorca = 1.116;
	$TI_TE_mallorca = 1.5;
	$AR_TE_mallorca = 84.9;
	
	$VAB_menorca = 27.32;
	$TE_menorca = 30.4;
	$cVAB_menorca = 0;
	$cTE_menorca = 0;
	$IE_VAB_menorca = 0.637;
	$TI_VAB_menorca = 1.1;
	$AR_VAB_menorca = 3.8;
	$IE_TE_menorca = 0.596;
	$TI_TE_menorca = 0.8;
	$AR_TE_menorca = 4.8;
	
	$VAB_eivissa = 23.78;
	$TE_eivissa = 25.1;
	$cVAB_eivissa = 0;
	$cTE_eivissa = 0;
	$IE_VAB_eivissa = 0.684;
	$TI_VAB_eivissa = 1.2;
	$AR_VAB_eivissa = 8.9;
	$IE_TE_eivissa = 0.667;
	$TI_TE_eivissa = 0.9;
	$AR_TE_eivissa = 9.8;
	
	$VAB_formentera = 56.52;
	$TE_formentera = 43.11;
	$cVAB_formentera = 0;
	$cTE_formentera = 0;
	$IE_VAB_formentera = 0.250;
	$TI_VAB_formentera = 0.4;
	$AR_VAB_formentera = 0.2;
	$IE_TE_formentera = 0.428;
	$TI_TE_formentera = 0.6;
	$AR_TE_formentera = 0.5;
	
}elseif ($tipus==6) {
	$VAB_mallorca = 11.28;
	$TE_mallorca = 3.81;
	$cVAB_mallorca = 1;
	$cTE_mallorca = 1;
	$IE_VAB_mallorca = 1.15;
	$TI_VAB_mallorca = 1.6;
	$AR_VAB_mallorca = 92.1;
	$IE_TE_mallorca = 1.051;
	$TI_TE_mallorca = 0.7;
	$AR_TE_mallorca = 79.9;
	
	$VAB_menorca = 49.85;
	$TE_menorca = 41.1;
	$cVAB_menorca = 0;
	$cTE_menorca = 0;
	$IE_VAB_menorca = 0.338;
	$TI_VAB_menorca = 0.5;
	$AR_VAB_menorca = 2;
	$IE_TE_menorca = 0.455;
	$TI_TE_menorca = 0.3;
	$AR_TE_menorca = 3.7;
	
	$VAB_eivissa = 43.01;
	$TE_eivissa = 4.71;
	$cVAB_eivissa = 0;
	$cTE_eivissa = 1;
	$IE_VAB_eivissa = 0.429;
	$TI_VAB_eivissa = 0.6;
	$AR_VAB_eivissa = 5.6;
	$IE_TE_eivissa = 1.063;
	$TI_TE_eivissa = 0.7;
	$AR_TE_eivissa = 15.6;
	
	$VAB_formentera = 51.18;
	$TE_formentera = 22.29;
	$cVAB_formentera = 0;
	$cTE_formentera = 0;
	$IE_VAB_formentera = 0.321;
	$TI_VAB_formentera = 0.4;
	$AR_VAB_formentera = 0.3;
	$IE_TE_formentera = 0.704;
	$TI_TE_formentera = 0.5;
	$AR_TE_formentera = 0.8;
	
}elseif ($tipus==7) {
	$VAB_mallorca = 3;
	$TE_mallorca = 3.3;
	$cVAB_mallorca = 0;
	$cTE_mallorca = 0;
	$IE_VAB_mallorca = 0.979;
	$TI_VAB_mallorca = 1.4;
	$AR_VAB_mallorca = 78.4;
	$IE_TE_mallorca = 0.956;
	$TI_TE_mallorca = 0.6;
	$AR_TE_mallorca = 72.7;
	
	$VAB_menorca = 11.27;
	$TE_menorca = 41.95;
	$cVAB_menorca = 1;
	$cTE_menorca = 1;
	$IE_VAB_menorca = 1.150;
	$TI_VAB_menorca = 1.6;
	$AR_VAB_menorca = 6.9;
	$IE_TE_menorca = 1.557;
	$TI_TE_menorca = 1;
	$AR_TE_menorca = 12.6;
	
	$VAB_eivissa = 7.98;
	$TE_eivissa = 3.65;
	$cVAB_eivissa = 1;
	$cTE_eivissa = 0;
	$IE_VAB_eivissa = 1.106;
	$TI_VAB_eivissa = 1.6;
	$AR_VAB_eivissa = 14.4;
	$IE_TE_eivissa = 0.952;
	$TI_TE_eivissa = 0.6;
	$AR_TE_eivissa = 14;
	
	$VAB_formentera = 51.91;
	$TE_formentera = 30.77;
	$cVAB_formentera = 0;
	$cTE_formentera = 0;
	$IE_VAB_formentera = 0.311;
	$TI_VAB_formentera = 0.4;
	$AR_VAB_formentera = 0.3;
	$IE_TE_formentera = 0.591;
	$TI_TE_formentera = 0.4;
	$AR_TE_formentera = 0.7;
	
}elseif ($tipus==8) {
	$VAB_mallorca = 4;
	$TE_mallorca = 10.24;
	$cVAB_mallorca = 0;
	$cTE_mallorca = 0;
	$IE_VAB_mallorca = 0.961;
	$TI_VAB_mallorca = 12;
	$AR_VAB_mallorca = 77;
	$IE_TE_mallorca = 0.864;
	$TI_TE_mallorca = 3;
	$AR_TE_mallorca = 65.7;
	
	$VAB_menorca = 14.92;
	$TE_menorca = 16.87;
	$cVAB_menorca = 0;
	$cTE_menorca = 1;
	$IE_VAB_menorca = 0.802;
	$TI_VAB_menorca = 10;
	$AR_VAB_menorca = 4.8;
	$IE_TE_menorca = 1.224;
	$TI_TE_menorca = 4.3;
	$AR_TE_menorca = 9.9;
	
	$VAB_eivissa = 22.95;
	$TE_eivissa = 30.28;
	$cVAB_eivissa = 1;
	$cTE_eivissa = 1;
	$IE_VAB_eivissa = 1.305;
	$TI_VAB_eivissa = 16.3;
	$AR_VAB_eivissa = 17;
	$IE_TE_eivissa = 1.402;
	$TI_TE_eivissa = 4.9;
	$AR_TE_eivissa = 20.6;
	
	$VAB_formentera = 30.57;
	$TE_formentera = 170;
	$cVAB_formentera = 1;
	$cTE_formentera = 1;
	$IE_VAB_formentera = 1.406;
	$TI_VAB_formentera = 17.6;
	$AR_VAB_formentera = 1.2;
	$IE_TE_formentera = 3.258;
	$TI_TE_formentera = 11.4;
	$AR_TE_formentera = 3.8;
}elseif ($tipus==9) {
	$VAB_mallorca = 77.88;
	$TE_mallorca = 3.29;
	$cVAB_mallorca = 0;
	$cTE_mallorca = 0;
	$IE_VAB_mallorca = 0.895;
	$TI_VAB_mallorca = 6.2;
	$AR_VAB_mallorca = 71.7;
	$IE_TE_mallorca = 0.956;
	$TI_TE_mallorca = 10.5;
	$AR_TE_mallorca = 72.7;
	
	$VAB_menorca = 9.44;
	$TE_menorca = 4;
	$cVAB_menorca = 1;
	$cTE_menorca = 0;
	$IE_VAB_menorca = 1.125;
	$TI_VAB_menorca = 7.8;
	$AR_VAB_menorca = 6.8;
	$IE_TE_menorca = 0.989;
	$TI_TE_menorca = 10.9;
	$AR_TE_menorca = 8;
	
	$VAB_eivissa = 37.11;
	$TE_eivissa = 13.87;
	$cVAB_eivissa = 1;
	$cTE_eivissa = 1;
	$IE_VAB_eivissa = 1.493;
	$TI_VAB_eivissa = 10.3;
	$AR_VAB_eivissa = 19.4;
	$IE_TE_eivissa = 1.184;
	$TI_TE_eivissa = 13;
	$AR_TE_eivissa = 17.4;
	
	$VAB_formentera = 108.52;
	$TE_formentera = 46.04;
	$cVAB_formentera = 1;
	$cTE_formentera = 1;
	$IE_VAB_formentera = 2.441;
	$TI_VAB_formentera = 16.9;
	$AR_VAB_formentera = 2.1;
	$IE_TE_formentera = 1.611;
	$TI_TE_formentera = 17.7;
	$AR_TE_formentera = 1.9;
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
			document.location.href="huella_ca.php?tipus="+tipus;
		}
	</script>
<body>
	<div class="selector">
		<select id="selector" style="width: 300px; color:#444; font-size: 15px;" onChange="canvia_grafic(this.value);">
			<option id="0" disabled style="font-size: 13px; color:#999; line-height: 0.5,">[Selecciona un segment i calibra la incidència de</option>
			<option disabled style="font-size: 13px; color:#999; line-height: 0.5,">les indústries experiència en els diferents territoris]</option>

			<option value="1" <?php if($tipus==1) echo "selected"; ?>>Indústries experiència · Total segments</option>
			<option value="2" <?php if($tipus==2) echo "selected"; ?>>Cultura</option>
			<option value="3" <?php if($tipus==3) echo "selected"; ?>>Entreteniment</option>
			<option value="4" <?php if($tipus==4) echo "selected"; ?>>Esport</option>
			<option value="5" <?php if($tipus==5) echo "selected"; ?>>Tecnologia, màrqueting i publicitat</option>
			<option value="6" <?php if($tipus==6) echo "selected"; ?>>Events i intermediació turística</option>
			<option value="7" <?php if($tipus==7) echo "selected"; ?>>Distribució i logística</option>
			<option value="8" <?php if($tipus==8) echo "selected"; ?>>Allotjament</option>
			<option value="9" <?php if($tipus==9) echo "selected"; ?>>Restauració</option>
		</select>
	</div>
	<!-- HOVERS -->
	<div id="hover_VABmallorca" class="modalpopup">
		<table style="border:0px;width:265px; font-size:13px;font-family: Inter,Arial,sans-serif;">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase;  font-weight:bold;">VAB · Mallorca</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Índex d'especialització<sup>a</sup></span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($IE_VAB_mallorca,3,',','.'); ?></span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Teixit insular</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($TI_VAB_mallorca,1,',','.'); ?>%</span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">%Aportació regional</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($AR_VAB_mallorca,1,',','.'); ?>%</span></td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px;"><sup>a</sup> Un valor superior (inferior) a la unitat indica que la concentració insular de les indústries experiència és superior (inferior) a la del conjunt de l'arxipèlag.</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px; padding-top: 0px;">* Període de referència: 2017</td>
			</tr>
		</table>
	</div>
	<div id="hover_TEmallorca" class="modalpopup">
		<table style="border:0px;width:265px; font-size:13px;font-family: Inter,Arial,sans-serif;">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase;  font-weight:bold;">Teixit empresarial · Mallorca</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Índex d'especialització<sup>a</sup></span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($IE_TE_mallorca,3,',','.'); ?></span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Teixit insular</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($TI_TE_mallorca,1,',','.'); ?>%</span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Aportació regional</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($AR_TE_mallorca,1,',','.'); ?>%</span></td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px;"><sup>a</sup> Un valor superior (inferior) a la unitat indica que la concentració insular de les indústries experiència és superior (inferior) a la del conjunt de l'arxipèlag.</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px; padding-top: 0px;">* Període de referència: 2019</td>
			</tr>
		</table>
	</div>
	<div id="hover_VABmenorca" class="modalpopup">
		<table style="border:0px;width:265px; font-size:13px;font-family: Inter,Arial,sans-serif;">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase;  font-weight:bold;">VAB · Menorca</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Índice de especialización<sup>a</sup></span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($IE_VAB_menorca,3,',','.'); ?></span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Teixit insular</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($TI_VAB_menorca,1,',','.'); ?>%</span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Aportació regional</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($AR_VAB_menorca,1,',','.'); ?>%</span></td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px;"><sup>a</sup> Un valor superior (inferior) a la unitat indica que la concentració insular de les indústries experiència és superior (inferior) a la del conjunt de l'arxipèlag.</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px; padding-top: 0px;">* Període de referència: 2017</td>
			</tr>
		</table>
	</div>
	<div id="hover_TEmenorca" class="modalpopup">
		<table style="border:0px;width:265px; font-size:13px;font-family: Inter,Arial,sans-serif;">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase;  font-weight:bold;">Teixit empresarial · Menorca</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Índice de especialización<sup>a</sup></span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($IE_TE_menorca,3,',','.'); ?></span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Teixit insular</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($TI_TE_menorca,1,',','.'); ?>%</span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Aportació regional</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($AR_TE_menorca,1,',','.'); ?>%</span></td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px;"><sup>a</sup> Un valor superior (inferior) a la unidad indica que la concentración insular de las industrias experiencia es superior (inferior) a la del conjunto del archipiélago.</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px; padding-top: 0px;">* Període de referència: 2019</td>
			</tr>
		</table>
	</div>
	<div id="hover_VABeivissa" class="modalpopup">
		<table style="border:0px;width:265px; font-size:13px;font-family: Inter,Arial,sans-serif;">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase;  font-weight:bold;">VAB · Eivissa</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Índice de especialización<sup>a</sup></span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($IE_VAB_eivissa,3,',','.'); ?></span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Teixit insular</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($TI_VAB_eivissa,1,',','.'); ?>%</span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Aportació regional</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($AR_VAB_eivissa,1,',','.'); ?>%</span></td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px;"><sup>a</sup> Un valor superior (inferior) a la unidad indica que la concentración insular de las industrias experiencia es superior (inferior) a la del conjunto del archipiélago.</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px; padding-top: 0px;">* Període de referència: 2017</td>
			</tr>
		</table>
	</div>
	<div id="hover_TEeivissa" class="modalpopup">
		<table style="border:0px;width:265px; font-size:13px;font-family: Inter,Arial,sans-serif;">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase;  font-weight:bold;">Teixit empresarial · Eivissa</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Índice de especialización<sup>a</sup></span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($IE_TE_eivissa,3,',','.'); ?></span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Teixit insular</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($TI_TE_eivissa,1,',','.'); ?>%</span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Aportació regional</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($AR_TE_eivissa,1,',','.'); ?>%</span></td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px;"><sup>a</sup> Un valor superior (inferior) a la unidad indica que la concentración insular de las industrias experiencia es superior (inferior) a la del conjunto del archipiélago.</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px; padding-top: 0px;">* Període de referència: 2019</td>
			</tr>
		</table>
	</div>
	<div id="hover_VABformentera" class="modalpopup">
		<table style="border:0px;width:265px; font-size:13px;font-family: Inter,Arial,sans-serif;">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase;  font-weight:bold;">VAB · Formentera</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Índice de especialización<sup>a</sup></span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($IE_VAB_formentera,3,',','.'); ?></span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Teixit insular</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($TI_VAB_formentera,1,',','.'); ?>%</span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Aportació regional</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($AR_VAB_formentera,1,',','.'); ?>%</span></td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px;"><sup>a</sup> Un valor superior (inferior) a la unidad indica que la concentración insular de las industrias experiencia es superior (inferior) a la del conjunto del archipiélago.</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px; padding-top: 0px;">* Període de referència: 2017</td>
			</tr>
		</table>
	</div>
	<div id="hover_TEformentera" class="modalpopup">
		<table style="border:0px;width:265px; font-size:13px;font-family: Inter,Arial,sans-serif;">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase;  font-weight:bold;">Teixit empresarial · Formentera</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Índice de especialización<sup>a</sup></span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($IE_TE_formentera,3,',','.'); ?></span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Teixit insular</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($TI_TE_formentera,1,',','.'); ?>%</span></td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">% Aportació regional</span></td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right; "><?php echo number_format($AR_TE_formentera,1,',','.'); ?>%</span></td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px;"><sup>a</sup> Un valor superior (inferior) a la unidad indica que la concentración insular de las industrias experiencia es superior (inferior) a la del conjunto del archipiélago.</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px; padding-left: 5px; padding-top: 0px;">* Període de referència: 2019</td>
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
				<span>TEIXIT<br/>EMPRESARIAL</span>
			</div>
		</center>
	</div>

	<div id ="nytg-colorKey"  style="margin-top:101px; width: 320px;">
		<ul class="nytg-colorSwatches">
			<li class="change-decrease3" style="border-radius:50%; width: 18px; height: 18px;"></li><span style="font-size: 14px;">&nbsp;&nbsp;&nbsp;Especialització superior a la mitjana regional</span>
		</ul>
		<br>
		<ul class="nytg-colorSwatches">
			<li class="change-increase3" style="border-radius:50%; width: 18px; height: 18px;"></li><span style="font-size: 14px;">&nbsp;&nbsp;&nbsp;Especialització inferior a la mitjana regional</span>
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
			<button style="width: 180px;height: 50px;font-size: 13px;border-top-left-radius: 75px;border-bottom-left-radius: 75px;vertical-align: middle;background-color: #fff;border: 1px solid #444;padding-left: 2px;margin-left: 30px; cursor: pointer;outline: none;" onClick="javascript:document.location.href='presencia_ca.php?tipus=0'">
				<div style="width: 45px;height: 45px;border-radius:50%;text-align:center;background-color:#ccc;color:#fff;display: table-cell;vertical-align: middle;margin-left: -5px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px;">1</div>
				<div style="margin-top: -30px;float:left;margin-left: 70px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px; color: #444;">Presència</div>
			</button>
			<button style="width: 180px;height: 50px;font-size: 13px;border-top-left-radius: 75px;border-bottom-left-radius: 75px;vertical-align: middle;background-color: #fff;border: 1px solid #ffa101;padding-left: 2px;margin-left: 30px; cursor: pointer;outline: none;" onclick="javascript:document.location.href='huella_ca.php'">
				<div style="width: 45px;height: 45px;border-radius:50%;text-align:center;background-color:#ffa101;color:#fff;display: table-cell;vertical-align: middle;margin-left: -5px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px;">2</div>
				<div style="margin-top: -40px;float:left;margin-left: 50px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px;">Empremta territorial</div>
			</button>
			<button style="width: 180px;height: 50px;font-size: 13px;border-top-left-radius: 75px;border-bottom-left-radius: 75px;vertical-align: middle;background-color: #fff;border: 1px solid #444;padding-left: 2px;margin-left: 30px; cursor: pointer;outline: none;" onclick="javascript:document.location.href='performance_ca.php'">
				<div style="width: 45px;height: 45px;border-radius:50%;text-align:center;background-color:#ccc;color:#fff;display: table-cell;vertical-align: middle;margin-left: -5px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px;">3</div>
				<div style="margin-top: -30px;float:left;margin-left: 70px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px;">Performance</div>
			</button>
			<button style="width: 45px;height: 45px;font-size: 13px;border-radius: 50%;vertical-align: middle;background-color: #FFA101;border: 0px solid #444;padding-left: 2px;margin-left: 30px; color:#fff;font-size: 20px; cursor: pointer;outline: none;" onclick="javascript:document.location.href='vista_general_ca.php'">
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