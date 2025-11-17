	<?php
	//Treim les dades necesàries
	include_once('../../config_impulsa/config_recursos.php');

	//$formulari = $_GET['id_form'];
	$visible = $_GET['visible'];
	$conjunt = $_GET['conjunt'];
	$usu_joomla = $_GET["usjml"];

	if(is_null($visible)) {
		$visible="r";
	}
	if (is_null($conjunt) || empty($_GET['conjunt'])) $conjunt=0;
	$histograma = "dades_sector";
	$text_histograma = " de tu sector";
	if ($visible == "p"){   //posició per sector d'activitat
		$histograma = "dades_sector"; 
		$text_histograma = " de tu sector";
	}elseif ($visible == "p2"){  //posició per mida empresarial
		$histograma =  "dades_mida";
		$text_histograma = " de tu tramo empresarial";
	}elseif ($visible == "p3"){  // posició per territori
		$histograma ="dades_illa";
		$text_histograma = " de tu territorio";
	}
	
	$mysqli->query("SET NAMES utf8"); 


	/*ARRAYS GENERALS PER FER BUCLES */
	$array_parametres = ["illa","sector","mida","balears","usuari"];
	$array_ratis = ["endeutament","solvencia","liquiditat","fons_maniobra","cobertura_deute", "cobrament","autonomia_finan"]; //
	$array_tratis = ["Endeudamiento","Solvencia","Liquidez", "Fondo de maniobra", "Cobertura de la deuda", "Periodo medio de cobro", "Autonomía financiera"];
	$array_tparametres = ["Territorio", "Sector", "Tamaño", "Baleares","Usuario"];

	$sql_resultat = $mysqli->query("SELECT res.*, ill.desc_esp as desc_illa, mid.desc_esp as desc_mida, divi.desc_esp as desc_divisio
									FROM irating_calc3_resultat res
									INNER JOIN general_illes ill on ill.id = res.illa
									INNER JOIN general_mida mid on mid.id = res.mida
									INNER JOIN general_divisions_2018 divi on divi.id = res.sector
									WHERE res.form_conjunt = ".$conjunt." AND usu_joomla = " . $usu_joomla . "
									ORDER BY id_form DESC LIMIT 1"); //AND id_form = ". $formulari
	$dades_resultat = mysqli_fetch_assoc($sql_resultat);	
	$formulari = $dades_resultat["id_form"];

	$sql_balears = $mysqli->query("SELECT * FROM irating_calc3_impulsa WHERE exercici = 2023 AND rati = 'ILLA' AND valor =1");
	$dades_balears = mysqli_fetch_assoc($sql_balears);

	$sql_illa = $mysqli->query("SELECT * FROM irating_calc3_impulsa WHERE exercici = 2023 AND rati = 'ILLA' AND valor =" .$dades_resultat["illa"]);
	$dades_illa = mysqli_fetch_assoc($sql_illa);

	$sql_mida = $mysqli->query("SELECT * FROM irating_calc3_impulsa WHERE exercici = 2023 AND rati = 'MIDA' AND valor =".$dades_resultat["mida"]);
	$dades_mida = mysqli_fetch_assoc($sql_mida);

	$sql_sector = $mysqli->query("SELECT * FROM irating_calc3_impulsa WHERE exercici = 2023 AND rati = 'SECTOR' AND valor =" .$dades_resultat["sector"]);
	$dades_sector = mysqli_fetch_assoc($sql_sector);

	$decimals_endeutament = 2; $decimals_solvencia = 2; $decimals_liquiditat = 2; $decimals_fons_maniobra = 2; $decimals_autonomia_finan = 1; $decimals_cobertura_deute = 2; $decimals_cobrament = 2;
	$percent_endeutament = ''; $percent_solvencia = ''; $percent_liquiditat = ''; $percent_fons_maniobra = ''; $percent_autonomia_finan = '%'; $percent_cobertura_deute = ''; $percent_cobrament = '';

	$definicio_endeutament = "Relaci&oacute;n entre pasivo total y patrimonio neto.";
	$definicio_solvencia = "Relaci&oacute;n entre el activo total y el pasivo total.";
	$definicio_liquiditat = "Relaci&oacute;n entre el activo corriente y el pasivo corriente.";
	$definicio_fons_maniobra = "Activo corriente financiado con pasivo no corriente.";
	$definicio_autonomia_finan = "Porcentaje que representa el patrimonio neto sobre la estructura del pasivo (patrimonio neto + pasivo total).";
	$definicio_cobertura_deute =  "Relaci&oacute;n entre las deudas a corto y largo plazo y los recursos l&iacute;quidos generados.";
	$definicio_cobrament = "D&iacute;as de facturaci&oacute;n necesarios para financiar la deuda comercial y otras cuentas a cobrar.";
  
	/*generam totes les variables de forma dinàmica*/
	for ($i = 0; $i<count($array_ratis); $i++){
		${$array_ratis[$i]."_balears"} = 90;
		$area_balears= (45*45) * pi();
		${$array_ratis[$i]."_bollaMida"} = "bolla_grisa";
		${$array_ratis[$i]."_bollaSector"} = "bolla_grisa";
		${$array_ratis[$i]."_bollaUsuari"} = "bolla_taronja";
		${$array_ratis[$i]."_bollaIlla"} = "bolla_grisa";
		${$array_ratis[$i]."_tooltipMida"} = "tooltip_positiu";
		${$array_ratis[$i]."_tooltipSector"} = "tooltip_positiu";
		${$array_ratis[$i]."_tooltipUsuari"} = "tooltip_positiu";
		${$array_ratis[$i]."_tooltipIlla"} = "tooltip_positiu";


		${$array_ratis[$i]."_bollaBalears"} = "bolla_grisa";
		${$array_ratis[$i]."_tooltipBalears"} = "tooltip_positiu";
	
		if ($dades_balears[$array_ratis[$i]."_1"]<0) {
			${$array_ratis[$i]."_bollaBalears"} = "bolla_ngrisa";
			${$array_ratis[$i]."_tooltipBalears"} = "tooltip_negatiu";
		}
		
		${$array_ratis[$i]."_illa"} = (abs($dades_balears[$array_ratis[$i]."_1"])>0 ? 
										  sqrt(abs(($dades_illa[$array_ratis[$i]."_1"]/$dades_balears[$array_ratis[$i]."_1"]*$area_balears)/pi()))*2 : 0);																			//${$array_ratis[$i]."_balears"}/$dades_balears[$array_ratis[$i]."_1"]): 0);
		if (${$array_ratis[$i]."_illa"}>150) {${$array_ratis[$i]."_illa"}=150;}elseif(${$array_ratis[$i]."_illa"}<40){${$array_ratis[$i]."_illa"}=40;}
		if ($dades_illa[$array_ratis[$i]."_1"]<0){${$array_ratis[$i]."_bollaIlla"}="bolla_ngrisa";${$array_ratis[$i]."_tooltipIlla"} = "tooltip_negatiu";}
		${$array_ratis[$i]."_mida"} = (abs($dades_balears[$array_ratis[$i]."_1"])>0 ? 
										   sqrt(abs(($dades_mida[$array_ratis[$i]."_1"]/$dades_balears[$array_ratis[$i]."_1"]*$area_balears)/pi()))*2 : 0);
		if (${$array_ratis[$i]."_mida"}>150) {${$array_ratis[$i]."_mida"}=150;}elseif(${$array_ratis[$i]."_mida"}<40){${$array_ratis[$i]."_mida"}=40;}
		if ($dades_mida[$array_ratis[$i]."_1"]<0 ){${$array_ratis[$i]."_bollaMida"}="bolla_ngrisa";${$array_ratis[$i]."_tooltipMida"} = "tooltip_negatiu";}
		${$array_ratis[$i]."_usuari"} = (abs($dades_balears[$array_ratis[$i]."_1"])>0 ? 
											 sqrt(abs(($dades_resultat[$array_ratis[$i]."_1"]/$dades_balears[$array_ratis[$i]."_1"]*$area_balears)/pi()))*2 : 0);
		if (${$array_ratis[$i]."_usuari"}>150) {${$array_ratis[$i]."_usuari"}=150;}elseif(${$array_ratis[$i]."_usuari"}<40){${$array_ratis[$i]."_usuari"}=40;}
		if ($dades_resultat[$array_ratis[$i]."_1"]<0 ){${$array_ratis[$i]."_bollaUsuari"}="bolla_ntaronja";${$array_ratis[$i]."_tooltipUsuari"} = "tooltip_negatiu";}
		${$array_ratis[$i]."_sector"} = (abs($dades_balears[$array_ratis[$i]."_1"])>0 ? 
											 sqrt(abs(($dades_sector[$array_ratis[$i]."_1"]/$dades_balears[$array_ratis[$i]."_1"]*$area_balears)/pi()))*2 : 0);
		if (${$array_ratis[$i]."_sector"}>150) {${$array_ratis[$i]."_sector"}=150;}elseif(${$array_ratis[$i]."_sector"}<40){${$array_ratis[$i]."_sector"}=40;}
		if ($dades_sector[$array_ratis[$i]."_1"]<0 ){${$array_ratis[$i]."_bollaSector"}="bolla_ngrisa";${$array_ratis[$i]."_tooltipSector"} = "tooltip_negatiu";}
	}

	function eliminar_accents($string) { 
		return str_replace( array('á','à','é','è','í','ï','ó','ò','ú','ü'), array('a','a','e','e','i','i','o','o','u','u'), $string); 
	}

	function cambiar_accents($string) { 
		return str_replace( array('&aacute;','&eacute;','&iacute;','&oacute;','&uacute;','&agrave;','&egrave;','&igrave;','&ograve;','&ugrave;','&iuml;','&uuml;','&Aacute;','&Eacute;','&Iacute;','&Oacute;','&Uacute;','&Aacute;','&Egrave;','&Igrave;','&Ograve;','&Ugrave;','&Iuml;','&Uuml;','&Ccedil;','&ccedil;','&Ntilde;','&ntilde;'), array('á','é','í','ó','ú','à','è','ì','ò','ù','ï','ü','Á','É','Í','Ó','Ú','À','È','Ì','Ò','Ù','Ï','Ü','Ç','ç','Ñ','ñ'), $string); 
	}

	?>


	<!DOCTYPE html>
	<html>
	<head>
		<title>i|rating-RESULTADOS</title>
		<meta http-equiv="content-type" content="text/html; charset=UTF-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<link rel="stylesheet" href="css/kube.css" />
		<link rel="stylesheet" href="css/style.css" />
		<link rel="stylesheet" href="css/print.css" media="print" />
		<link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" />
		
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
		<script src="//code.jquery.com/ui/1.11.0/jquery-ui.js"></script>

		<script type="text/javascript" src="js/rgbcolor.js"></script>
		<script type="text/javascript" src="js/StackBlur.js"></script>
		<script type="text/javascript" src="js/canvg.js"></script>

		<script src="//code.highcharts.com/highcharts.js"></script>
		<script src="//code.highcharts.com/highcharts-more.js"></script>
		
		
		<!--<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.5.0-beta4/html2canvas.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.5.0-beta4/html2canvas.svg.js"></script>-->
		<script src="js/html2canvas.js"></script>
		<script src="js/html2canvas.svg.js"></script>
		<!--<script src="//sibeeshpassion.com/content/scripts/drilldown.js"></script>-->
		
		<style type="text/css">
			.contingut_bolla{
				background:#fff; 
				border:1px solid #ccc; 
				width:375px; 
				display: none;
				position:absolute; 
				top:1px; 
				float:left;
				left:3px;
				padding-left:10px;
				padding-right:10px;
				padding-bottom:10px;
			}

			.info{
				width: 250px; 
   				 box-shadow: -8px 6px 12px 6px #ccc;
				padding-bottom: 5px;
				font-size: 13px !important;
				font-family: Inter,Arial,sans-serif;
				font-style: normal;
				text-decoration: inherit;
				line-height: 1.8em !important;
				visibility:hidden;  
				position: absolute; 
				background-color:#fff; 
				z-index:999;
				/*filter: alpha(opacity=90);
				opacity: 0.8;*/
			}
			/*.pregunta{
				width: 300px; 
				border: 1px #888888 solid;
				padding: 5px;
				font-size: 15px !important;
				font-weight: lighter;
				font-family: "Raleway","Helvetica Neue",Helvetica, Arial sans-serif;
				font-style: normal;
				text-decoration: inherit;
				line-height: 1.8em !important;
				visibility:hidden;  
				position: absolute; 
				background-color:#fff; 
				z-index:999;
				filter: alpha(opacity=80);
				opacity: 0.8;
			}*/
			
			.modalDialog {
				position: absolute;
				/*overflow:scroll;*/
				font-family: Inter,Arial,sans-serif;
				top: 0px;
				right: 0;
				bottom: 0;
				width:100%;
				height:1400px;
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
				margin: 35% auto;
				padding: 5px 20px 13px 20px;
				border-radius: 0px;
				border: 1px solid #444;
				background: #fff;
				border:0px solid #ccc;
				opacity: 1 !important;
				background: -moz-linear-gradient(#fff, #fff);
				background: -webkit-linear-gradient(#fff, #fff);
				background: -o-linear-gradient(#fff, #fff);
			}
			
			.modalDialog2 {
				position: absolute;
				/*overflow:scroll;*/
				font-family:Inter,Arial,sans-serif;
				font-size: 15px;
				top: 0px;
				right: 0;
				bottom: 0;
				width:100%;
				border: 0px solid #444;
				height:2300px;
				background: rgba(255, 255, 255, 1);
				z-index: 99999;
				opacity:0;
				/*-webkit-transition: opacity 400ms ease-in;
				-moz-transition: opacity 400ms ease-in;
				transition: opacity 400ms ease-in;*/
				pointer-events: none;
			}
			.modalDialog2:target {
				opacity:1;
				pointer-events: auto;
			}
			.modalDialog2 > div {
				width: 250px;
				position: relative;
				margin: 25% auto;
				padding: 0px 0px 13px 0px;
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
				right: 8px;
				text-align: center;
				top: 8px;
				width: 28px;
				height: 28px;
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
			
			.close2 {
				background: #fff;
				color: #444;
				line-height: 25px;
				border:1px solid #ccc;
				position: absolute;
				right: -10px;
				text-align: center;
				top: -8px;
				width: 24px;
				text-decoration: none;
				font-weight: bold;
				-webkit-border-radius: 12px;
				-moz-border-radius: 12px;
				border-radius: 12px;
				font-size:12px;

			}
			.close2:hover {
				background: #ffa101;
				text-decoration:none;
			}

			/*estils bolles infografies*/
			.bolla_taronja{
				display: block;
				border-radius: 100%;
				border: 1px solid #FFA101;
				-webkit-1ox-sizing: border-box;
				-moz-box-sizing: border-box;
				box-sizing: border-box;
				background-color:#ffa101;
				/*margin-left:650px;*/
				-webkit-transition: -webkit-transform 1s ease-in-out;
			}
			.bolla_taronja2{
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
				display: block;
				border-radius: 100%;
				border: 1px solid #444;
				-webkit-1ox-sizing: border-box;
				-moz-box-sizing: border-box;
				box-sizing: border-box;
				background-color:#444;
				/*margin-left:650px;*/
				-webkit-transition: -webkit-transform 2s ease-in-out;
			}
			
			.bolla_ngrisa{
				display: block;
				border-radius: 100%;
				border: 1px solid #444;
				-webkit-1ox-sizing: border-box;
				-moz-box-sizing: border-box;
				box-sizing: border-box;
				background-color:#fff;
				/*margin-left:650px;*/
				-webkit-transition: -webkit-transform 2s ease-in-out;
			}
			
			.bolla_ntaronja{
				display: block;
				border-radius: 100%;
				border: 1px solid #FFA101;
				-webkit-1ox-sizing: border-box;
				-moz-box-sizing: border-box;
				box-sizing: border-box;
				background-color:#fff;
				-webkit-transition: -webkit-transform 1s ease-in-out;
			}
			.bolla_ntaronja2{
				display: block;
				border-radius: 100%;
				border: 1px solid #FFA101;
				-webkit-1ox-sizing: border-box;
				-moz-box-sizing: border-box;
				box-sizing: border-box;
				background-color:#fff;
				/*margin-left:650px;*/
				-webkit-transition: -webkit-transform 2s ease-in-out;
			}

			.tooltip_positiu{
				position:relative; 
				/*top:43%;*/
				width: 100%;
				height: 100%;
				display: flex;
				position: relative;
				font-size: 12px;
				color:#fff;
				justify-content: center;
				align-items: center;

			}
			.tooltip_negatiu{
				/*position:relative; */
				/*top:43%;*/
				width: 100%;
				height: 100%;
				display: flex;
				position: relative;
				font-size: 12px;
				color:#000;
				justify-content: center;
				align-items: center;

			}
			
			.capa_flotant{
				position: relative;
				z-index:999 !important;
				background-color: #fff;
			}
			.capa_flotant2{
				position: relative;
				z-index:998 !important;
			}
			.capa_flotant3{
				position: relative;
				z-index:997 !important;
			}
			.capa_flotant4{
				position: relative;
				z-index:996 !important;
			}
			.capa_flotant5{
				position: relative;
				z-index:995 !important;
			}
			.capa_flotant6{
				position: relative;
				z-index:994 !important;
			}
			
			/*BOTONS 1 */
			.g-buttons {
			  position:absolute;
			  top:150px;
			  left:10px;
			  width: 1140px !important;
			  border-bottom: 1px solid #ccc

			}

			.g-buttons .g-button {
			  width: 10em;
			  /*border-bottom: solid 1px #ddd;*/

			}

			.g-buttons .g-button:hover {
			  /*border-color: #ccc;
			  border-bottom-color: #bbb;*/
			  color: #666;
			}

			.g-button {
			  background: #fff;
			  border: none;
			  /*border-radius: 3px;*/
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
			  background: #444;
			  border-color: #ccc;
			  border-top-color: #bbb;
			  box-shadow: inset 0 1px 2px rgba(0,0,0,.1);
			  color: #fff;

			}

			.g-buttons .g-button:first-child {
			  /*border-radius: 5px 0 0 5px;*/
			  margin-right: -4px;
			}

			.g-buttons .g-button:last-child {
			  /*border-radius: 0 5px 5px 0;*/
			  margin-left: -5px;
			}

			.g-buttons .g-button:focus {
			  z-index: 3;
			}
			
			.html2canvas-container { 
				width: 3000px !important; 
				height: 3000px !important; 
			}
			
			
		#load{
			width:100%;
			height:100%;
			margin-top:0px;
			position:fixed;
			z-index:9999;
			font-family:Inter,Arial,sans-serif;
			font-size:16px;
			color:#ccc;
			background:#fff;
		}
			
		.x2{
		transform: scale(1,1);
	}
			
			.boto_taronja{
				display: block;
				border-radius: 100%;
				width: 50px;
				height: 50px;
				border: 1px solid #FFA101;
				-webkit-1ox-sizing: border-box;
				-moz-box-sizing: border-box;
				box-sizing: border-box;
				background-color:#ffa101;
				float: left;
				margin-right: 50px;
			}
			.boto_taronja:hover{
				background-color: #444;
				border: 1px solid #444;
			}
			.icona1{
				position:relative; 
				background-image: url("img/icona_irating1.png");
				background-repeat: no-repeat;
				background-position-x: center;
				background-position-y: center;

			}
			.icona2{
				position:relative; 
				background-image: url("img/icona_irating2.png");
				background-repeat: no-repeat;
				background-position-x: center;
				background-position-y: center;

			}
			.icona3{
				position:relative; 
				background-image: url("img/icona_irating3.png");
				background-repeat: no-repeat;
				background-position-x: center;
				background-position-y: center;

			}
			
		</style>
		<script type="text/javascript" src="html2canvas.js"></script>
		<script type="text/javascript">

			
				
			function doCapture(tipo, id_form, div) {
				window.scrollTo(0, 0);
				div_str = "container2_"+div;
				html2canvas2(document.getElementById(div_str).children[0]).then(function (canvas) {
					var ajax = new XMLHttpRequest();
					ajax.open("POST", "save-charts.php", true);
					ajax.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
					ajax.send("image=" + canvas.toDataURL("image/jpeg", 0.9)+"&tipo="+tipo+"&id_form="+id_form+"&div="+div);

					ajax.onreadystatechange = function () {
						if (this.readyState == 4 && this.status == 200) {
							console.log(this.responseText);
						}
					};
				});
				return true; 
			}
			function histograma(id){
				if (id == 1) //sector de actividad
					document.location.href='resultats3_2023.php?usjml=<?php echo $usu_joomla;?>&visible=p&conjunt=<?php echo $conjunt; ?>';
				else if (id == 2)
					document.location.href='resultats3_2023.php?usjml=<?php echo $usu_joomla;?>&visible=p2&conjunt=<?php echo $conjunt; ?>';
				else if (id == 3)
					document.location.href='resultats3_2023.php?usjml=<?php echo $usu_joomla;?>&visible=p3&conjunt=<?php echo $conjunt; ?>';
			}
			
			function obri_temporal(rati,parametre){
				<?php if(is_null($dades_resultat['endeutament_2']) && is_null($dades_resultat['endeutament_3']) && is_null($dades_resultat['endeutament_4']) && is_null($dades_resultat['endeutament_5'])){
					?>
					$('#modal_sense')[0].click();
				<?php }else{ ?>
					$('#modal_'+rati+'_'+parametre)[0].click();
				<?php }?>
			}

			function show(id) {
				document.getElementById(id).style.visibility = "visible";
			}
			function hide(id) {
				document.getElementById(id).style.visibility = "hidden";
			}

			/*per col·locar el popup devora el ratolí*/
			$(document).ready(function(){
			  $(document).mousemove(function(e){
					var y = e.pageY-30;
					var x = e.pageX+50;
				  	if (x>800){
						x=e.pageX-300;
					}
				  	if (y>1300){
						y = e.pagey-300;
					}
					$('.info').css('top', y).css('left', x);

			  });
			
				<?php if ($visible == "r") { ?>
						$('#taula_resultats').show();
						$('#text_resultats').show();
				<?php }elseif ($visible=="p"){ ?>
						$('#taula_posicio').show();
						$('#text_posicio').show();
						$('#selector_posicio').show();
				<?php }elseif ($visible=="p2"){ ?>
						$('#taula_posicio_mida').show();
						$('#text_posicio').show();
						$('#selector_posicio').show();
				<?php }elseif ($visible=="p3"){ ?>
						$('#taula_posicio_illa').show();
						$('#text_posicio').show();
						$('#selector_posicio').show();
				<?php }else{ ?>
						$('#info_basica').show();
						$('#taula_resultats_noms').hide();
				<?php } ?>
				
				
				$('.pbox').hide(0);
				$('.pbox').show(0);

				$('.bolla_ngrisa').addClass('animate');
				$('.bolla_grisa').addClass('animate');

				
				$('#div_endeutament_usuari').css({"margin-left":"-340px"});
				$('#div_endeutament_usuari').css({"-webkit-transform":"translate(170px,0px)"});
				$('#div_endeutament_usuari').css({"transition-delay": "0s"});
				$('#div_solvencia_usuari').css({"margin-left":"-340px"});
				$('#div_solvencia_usuari').css({"transition-delay": "0s"});
				$('#div_solvencia_usuari').css({"-webkit-transform":"translate(170px,0px)"});
				$('#div_liquiditat_usuari').css({"margin-left":"-340px"});
				$('#div_liquiditat_usuari').css({"-webkit-transform":"translate(170px,0px)"});
				$('#div_liquiditat_usuari').css({"transition-delay": "0s"});
				$('#div_fons_maniobra_usuari').css({"margin-left":"-340px"});
				$('#div_fons_maniobra_usuari').css({"-webkit-transform":"translate(170px,0px)"});
				$('#div_fons_maniobra_usuari').css({"transition-delay": "0s"});
				$('#div_autonomia_finan_usuari').css({"margin-left":"-340px"});
				$('#div_autonomia_finan_usuari').css({"-webkit-transform":"translate(170px,0px)"});
				$('#div_autonomia_finan_usuari').css({"transition-delay": "0s"});
				$('#div_cobertura_deute_usuari').css({"margin-left":"-340px"});
				$('#div_cobertura_deute_usuari').css({"-webkit-transform":"translate(170px,0px)"});
				$('#div_cobertura_deute_usuari').css({"transition-delay": "0s"});
				$('#div_cobrament_usuari').css({"margin-left":"-340px"});
				$('#div_cobrament_usuari').css({"-webkit-transform":"translate(170px,0px)"});
				$('#div_cobrament_usuari').css({"transition-delay": "0s"});
				
				$('#div_endeutament_sector').css({"margin-left":"-680px"});
				$('#div_endeutament_sector').css({"-webkit-transform":"translate(340px,0px)"});
				$('#div_endeutament_sector').css({"transition-delay": "0.5s"});
				$('#div_solvencia_sector').css({"margin-left":"-680px"});
				$('#div_solvencia_sector').css({"transition-delay": "0.5s"});
				$('#div_solvencia_sector').css({"-webkit-transform":"translate(340px,0px)"});
				$('#div_liquiditat_sector').css({"margin-left":"-680px"});
				$('#div_liquiditat_sector').css({"-webkit-transform":"translate(340px,0px)"});
				$('#div_liquiditat_sector').css({"transition-delay": "0.5s"});
				$('#div_fons_maniobra_sector').css({"margin-left":"-680px"});
				$('#div_fons_maniobra_sector').css({"-webkit-transform":"translate(340px,0px)"});
				$('#div_fons_maniobra_sector').css({"transition-delay": "0.5s"});
				$('#div_autonomia_finan_sector').css({"margin-left":"-680px"});
				$('#div_autonomia_finan_sector').css({"-webkit-transform":"translate(340px,0px)"});
				$('#div_autonomia_finan_sector').css({"transition-delay": "0.5s"});
				$('#div_cobertura_deute_sector').css({"margin-left":"-680px"});
				$('#div_cobertura_deute_sector').css({"-webkit-transform":"translate(340px,0px)"});
				$('#div_cobertura_deute_sector').css({"transition-delay": "0.5s"});
				$('#div_cobrament_sector').css({"margin-left":"-680px"});
				$('#div_cobrament_sector').css({"-webkit-transform":"translate(340px,0px)"});
				$('#div_cobrament_sector').css({"transition-delay": "0.5s"});
				
				$('#div_endeutament_mida').css({"margin-left":"-1020px"});
				$('#div_endeutament_mida').css({"-webkit-transform":"translate(510px,0px)"});
				$('#div_endeutament_mida').css({"transition-delay": "0.5s"});
				$('#div_solvencia_mida').css({"margin-left":"-1020px"});
				$('#div_solvencia_mida').css({"transition-delay": "0.5s"});
				$('#div_solvencia_mida').css({"-webkit-transform":"translate(510px,0px)"});
				$('#div_liquiditat_mida').css({"margin-left":"-1020px"});
				$('#div_liquiditat_mida').css({"-webkit-transform":"translate(510px,0px)"});
				$('#div_liquiditat_mida').css({"transition-delay": "0.5s"});
				$('#div_fons_maniobra_mida').css({"margin-left":"-1020px"});
				$('#div_fons_maniobra_mida').css({"-webkit-transform":"translate(510px,0px)"});
				$('#div_fons_maniobra_mida').css({"transition-delay": "0.5s"});
				$('#div_autonomia_finan_mida').css({"margin-left":"-1020px"});
				$('#div_autonomia_finan_mida').css({"-webkit-transform":"translate(510px,0px)"});
				$('#div_autonomia_finan_mida').css({"transition-delay": "0.5s"});
				$('#div_cobertura_deute_mida').css({"margin-left":"-1020px"});
				$('#div_cobertura_deute_mida').css({"-webkit-transform":"translate(510px,0px)"});
				$('#div_cobertura_deute_mida').css({"transition-delay": "0.5s"});
				$('#div_cobrament_mida').css({"margin-left":"-1020px"});
				$('#div_cobrament_mida').css({"-webkit-transform":"translate(510px,0px)"});
				$('#div_cobrament_mida').css({"transition-delay": "0.5s"});

				$('#div_endeutament_illa').css({"margin-left":"-1360px"});
				$('#div_endeutament_illa').css({"-webkit-transform":"translate(680px,0px)"});
				$('#div_endeutament_illa').css({"transition-delay": "0.5s"});
				$('#div_solvencia_illa').css({"margin-left":"-1360px"});
				$('#div_solvencia_illa').css({"transition-delay": "0.5s"});
				$('#div_solvencia_illa').css({"-webkit-transform":"translate(680px,0px)"});
				$('#div_liquiditat_illa').css({"margin-left":"-1360px"});
				$('#div_liquiditat_illa').css({"-webkit-transform":"translate(680px,0px)"});
				$('#div_liquiditat_illa').css({"transition-delay": "0.5s"});
				$('#div_fons_maniobra_illa').css({"margin-left":"-1360px"});
				$('#div_fons_maniobra_illa').css({"-webkit-transform":"translate(680px,0px)"});
				$('#div_fons_maniobra_illa').css({"transition-delay": "0.5s"});
				$('#div_autonomia_finan_illa').css({"margin-left":"-1360px"});
				$('#div_autonomia_finan_illa').css({"-webkit-transform":"translate(680px,0px)"});
				$('#div_autonomia_finan_illa').css({"transition-delay": "0.5s"});
				$('#div_cobertura_deute_illa').css({"margin-left":"-1360px"});
				$('#div_cobertura_deute_illa').css({"-webkit-transform":"translate(680px,0px)"});
				$('#div_cobertura_deute_illa').css({"transition-delay": "0.5s"});
				$('#div_cobrament_illa').css({"margin-left":"-1360px"});
				$('#div_cobrament_illa').css({"-webkit-transform":"translate(680px,0px)"});
				$('#div_cobrament_illa').css({"transition-delay": "0.5s"});
				
				$('#div_endeutament_balears').css({"margin-left":"-1700px"});
				$('#div_endeutament_balears').css({"-webkit-transform":"translate(850px,0px)"});
				$('#div_endeutament_balears').css({"transition-delay": "0.5s"});
				$('#div_solvencia_balears').css({"margin-left":"-1700px"});
				$('#div_solvencia_balears').css({"transition-delay": "0.5s"});
				$('#div_solvencia_balears').css({"-webkit-transform":"translate(850px,0px)"});
				$('#div_liquiditat_balears').css({"margin-left":"-1700px"});
				$('#div_liquiditat_balears').css({"-webkit-transform":"translate(850px,0px)"});
				$('#div_liquiditat_balears').css({"transition-delay": "0.5s"});
				$('#div_fons_maniobra_balears').css({"margin-left":"-1700px"});
				$('#div_fons_maniobra_balears').css({"-webkit-transform":"translate(850px,0px)"});
				$('#div_fons_maniobra_balears').css({"transition-delay": "0.5s"});
				$('#div_autonomia_finan_balears').css({"margin-left":"-1700px"});
				$('#div_autonomia_finan_balears').css({"-webkit-transform":"translate(850px,0px)"});
				$('#div_autonomia_finan_balears').css({"transition-delay": "0.5s"});
				$('#div_cobertura_deute_balears').css({"margin-left":"-1700px"});
				$('#div_cobertura_deute_balears').css({"-webkit-transform":"translate(850px,0px)"});
				$('#div_cobertura_deute_balears').css({"transition-delay": "0.5s"});
				$('#div_cobrament_balears').css({"margin-left":"-1700px"});
				$('#div_cobrament_balears').css({"-webkit-transform":"translate(850px,0px)"});
				$('#div_cobrament_balears').css({"transition-delay": "0.5s"});
				
				/*QUARTILS*/
				<?php if ($visible=="p"){ ?>
					var marge_endeutament = parseFloat($('#div_quartil_endeutament').css('margin-left'))+212.5;
					$('#div_quartil_endeutament').css({"margin-left":"-212.5px"});
					$('#div_quartil_endeutament').css({"-webkit-transform":"translate("+marge_endeutament+"px,0px)"});
					var marge_solvencia = parseFloat($('#div_quartil_solvencia').css('margin-left'))+212.5;
					$('#div_quartil_solvencia').css({"margin-left":"-212.5px"});
					$('#div_quartil_solvencia').css({"-webkit-transform":"translate("+marge_solvencia+"px,0px)"});
					var marge_liquiditat = parseFloat($('#div_quartil_liquiditat').css('margin-left'))+212.5;
					$('#div_quartil_liquiditat').css({"margin-left":"-212.5px"});
					$('#div_quartil_liquiditat').css({"-webkit-transform":"translate("+marge_liquiditat+"px,0px)"});
					var marge_fons_maniobra = parseFloat($('#div_quartil_fons_maniobra').css('margin-left'))+212.5;
					$('#div_quartil_fons_maniobra').css({"margin-left":"-212.5px"});
					$('#div_quartil_fons_maniobra').css({"-webkit-transform":"translate("+marge_fons_maniobra+"px,0px)"});
					var marge_autonomia_finan = parseFloat($('#div_quartil_autonomia_finan').css('margin-left'))+212.5;
					$('#div_quartil_autonomia_finan').css({"margin-left":"-212.5px"});
					$('#div_quartil_autonomia_finan').css({"-webkit-transform":"translate("+marge_autonomia_finan+"px,0px)"});
					var marge_cobertura_deute = parseFloat($('#div_quartil_cobertura_deute').css('margin-left'))+212.5;
					$('#div_quartil_cobertura_deute').css({"margin-left":"-212.5px"});
					$('#div_quartil_cobertura_deute').css({"-webkit-transform":"translate("+marge_cobertura_deute+"px,0px)"});
					var marge_cobrament = parseFloat($('#div_quartil_cobrament').css('margin-left'))+212.5;
					$('#div_quartil_cobrament').css({"margin-left":"-212.5px"});
					$('#div_quartil_cobrament').css({"-webkit-transform":"translate("+marge_cobrament+"px,0px)"});
				<?php }elseif ($visible=="p2"){ ?>
					var marge_endeutament = parseFloat($('#div_quartil_endeutament_mida').css('margin-left'))+212.5;
					$('#div_quartil_endeutament_mida').css({"margin-left":"-212.5px"});
					$('#div_quartil_endeutament_mida').css({"-webkit-transform":"translate("+marge_endeutament+"px,0px)"});
					var marge_solvencia = parseFloat($('#div_quartil_solvencia_mida').css('margin-left'))+212.5;
					$('#div_quartil_solvencia_mida').css({"margin-left":"-212.5px"});
					$('#div_quartil_solvencia_mida').css({"-webkit-transform":"translate("+marge_solvencia+"px,0px)"});
					var marge_liquiditat = parseFloat($('#div_quartil_liquiditat_mida').css('margin-left'))+212.5;
					$('#div_quartil_liquiditat_mida').css({"margin-left":"-212.5px"});
					$('#div_quartil_liquiditat_mida').css({"-webkit-transform":"translate("+marge_liquiditat+"px,0px)"});
					var marge_fons_maniobra = parseFloat($('#div_quartil_fons_maniobra_mida').css('margin-left'))+212.5;
					$('#div_quartil_fons_maniobra_mida').css({"margin-left":"-212.5px"});
					$('#div_quartil_fons_maniobra_mida').css({"-webkit-transform":"translate("+marge_fons_maniobra+"px,0px)"});
					var marge_autonomia_finan = parseFloat($('#div_quartil_autonomia_finan_mida').css('margin-left'))+212.5;
					$('#div_quartil_autonomia_finan_mida').css({"margin-left":"-212.5px"});
					$('#div_quartil_autonomia_finan_mida').css({"-webkit-transform":"translate("+marge_autonomia_finan+"px,0px)"});
					var marge_cobertura_deute = parseFloat($('#div_quartil_cobertura_deute_mida').css('margin-left'))+212.5;
					$('#div_quartil_cobertura_deute_mida').css({"margin-left":"-212.5px"});
					$('#div_quartil_cobertura_deute_mida').css({"-webkit-transform":"translate("+marge_cobertura_deute+"px,0px)"});
					var marge_cobrament = parseFloat($('#div_quartil_cobrament_mida').css('margin-left'))+212.5;
					$('#div_quartil_cobrament_mida').css({"margin-left":"-212.5px"});
					$('#div_quartil_cobrament_mida').css({"-webkit-transform":"translate("+marge_cobrament+"px,0px)"});
				<?php }elseif ($visible=="p3"){ ?>
					var marge_endeutament = parseFloat($('#div_quartil_endeutament_illa').css('margin-left'))+212.5;
					$('#div_quartil_endeutament_illa').css({"margin-left":"-212.5px"});
					$('#div_quartil_endeutament_illa').css({"-webkit-transform":"translate("+marge_endeutament+"px,0px)"});
					var marge_solvencia = parseFloat($('#div_quartil_solvencia_illa').css('margin-left'))+212.5;
					$('#div_quartil_solvencia_illa').css({"margin-left":"-212.5px"});
					$('#div_quartil_solvencia_illa').css({"-webkit-transform":"translate("+marge_solvencia+"px,0px)"});
					var marge_liquiditat = parseFloat($('#div_quartil_liquiditat_illa').css('margin-left'))+212.5;
					$('#div_quartil_liquiditat_illa').css({"margin-left":"-212.5px"});
					$('#div_quartil_liquiditat_illa').css({"-webkit-transform":"translate("+marge_liquiditat+"px,0px)"});
					var marge_fons_maniobra = parseFloat($('#div_quartil_fons_maniobra_illa').css('margin-left'))+212.5;
					$('#div_quartil_fons_maniobra_illa').css({"margin-left":"-212.5px"});
					$('#div_quartil_fons_maniobra_illa').css({"-webkit-transform":"translate("+marge_fons_maniobra+"px,0px)"});
					var marge_autonomia_finan = parseFloat($('#div_quartil_autonomia_finan_illa').css('margin-left'))+212.5;
					$('#div_quartil_autonomia_finan_illa').css({"margin-left":"-212.5px"});
					$('#div_quartil_autonomia_finan_illa').css({"-webkit-transform":"translate("+marge_autonomia_finan+"px,0px)"});
					var marge_cobertura_deute = parseFloat($('#div_quartil_cobertura_deute_illa').css('margin-left'))+212.5;
					$('#div_quartil_cobertura_deute_illa').css({"margin-left":"-212.5px"});
					$('#div_quartil_cobertura_deute_illa').css({"-webkit-transform":"translate("+marge_cobertura_deute+"px,0px)"});
					var marge_cobrament = parseFloat($('#div_quartil_cobrament_illa').css('margin-left'))+212.5;
					$('#div_quartil_cobrament_illa').css({"margin-left":"-212.5px"});
					$('#div_quartil_cobrament_illa').css({"-webkit-transform":"translate("+marge_cobrament+"px,0px)"});
				<?php } ?>

				
				$('.close').click(function(){
					window.parent.parent.scrollTo(0,1020);
					});
				});


			$(function () {
				<?php for($i = 0; $i<count($array_ratis); $i++){ ?>
			
				/*gràfic temporal ROE balears*/
				<?php for ($j=0; $j<count($array_parametres); $j++) { 
						$llegenda = 'Balears';
						if ($j==0){
							$llegenda = $dades_resultat['desc_illa'];
						}elseif ($j==1){
							$llegenda = $dades_resultat['desc_divisio'];
						}elseif ($j==2){
							$llegenda = $dades_resultat['desc_mida'];
						}
					?>
					$('#container_<?php echo $array_ratis[$i]; ?>_<?php echo $array_parametres[$j]?>').highcharts({
							credits: {
								enabled: false
							},
							title:{
								text:""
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
								formatter: function () {
									<?php if ($i == 6) { ?>
										return Highcharts.numberFormat(this.value,1, ',', '.') + '%';
									<?php }else {?>
										return Highcharts.numberFormat(this.value,2, ',', '.');
									<?php } ?>
									
								}
							},
							title:{
								text:false
							}
						},
						tooltip: {
							headerFormat: '<b>{series.name}</b><br>',
							formatter: function() {
								<?php if ($i == 6) { ?>
										return Highcharts.numberFormat(this.y,1, ',', '.') + '%';
									<?php }else {?>
										return Highcharts.numberFormat(this.y,2, ',', '.');
									<?php } ?>
							}
						},

						plotOptions: {
							spline: {
								marker: {
									enabled: true,
								},
								states: {
									hover: {
										lineWidth: 3
									}
								},
							}
						},
						series: [{
									name: "Usuario",
									color: '#ffa101',
									marker: {
											enabled: true,
											symbol: 'circle',
											radius:8
											},
									data: [
											[2017,<?php echo (is_null($dades_resultat[$array_ratis[$i].'_5']) ? 'null' : $dades_resultat[$array_ratis[$i].'_5']); ?>],
											[2018,<?php echo (is_null($dades_resultat[$array_ratis[$i].'_4']) ? 'null' : $dades_resultat[$array_ratis[$i].'_4']); ?>],
											[2019,<?php echo (is_null($dades_resultat[$array_ratis[$i].'_3']) ? 'null' : $dades_resultat[$array_ratis[$i].'_3']); ?>],
											[2020,<?php echo (is_null($dades_resultat[$array_ratis[$i].'_2']) ? 'null' : $dades_resultat[$array_ratis[$i].'_2']); ?>],
											[2021,<?php echo (is_null($dades_resultat[$array_ratis[$i].'_1']) ? 'null' : $dades_resultat[$array_ratis[$i].'_1']); ?>]
										],
									color: '#ffa101',
									dashStyle: 'solid',
							},
							<?php if ($j !=4) { ?>
							{
								name: '<?php echo cambiar_accents($llegenda) ; ?>',
								color: '#444',
								marker: {
											enabled: true,
											symbol: 'circle',
											radius:8
										},
								data: [
										[2017,<?php echo (is_null(${"dades_".$array_parametres[$j]}[$array_ratis[$i].'_5']) ? 'null' : ${"dades_".$array_parametres[$j]}[$array_ratis[$i].'_5']); ?>],
										[2018,<?php echo (is_null(${"dades_".$array_parametres[$j]}[$array_ratis[$i].'_4']) ? 'null' : ${"dades_".$array_parametres[$j]}[$array_ratis[$i].'_4']); ?>],
										[2019,<?php echo (is_null(${"dades_".$array_parametres[$j]}[$array_ratis[$i].'_3']) ? 'null' : ${"dades_".$array_parametres[$j]}[$array_ratis[$i].'_3']); ?>],
										[2020,<?php echo (is_null(${"dades_".$array_parametres[$j]}[$array_ratis[$i].'_2']) ? 'null' : ${"dades_".$array_parametres[$j]}[$array_ratis[$i].'_2']); ?>],
										[2021,<?php echo (is_null(${"dades_".$array_parametres[$j]}[$array_ratis[$i].'_1']) ? 'null' : ${"dades_".$array_parametres[$j]}[$array_ratis[$i].'_1']); ?>]
									],
									color: '#000000',
									dashStyle: 'solid',

						}
								 <?php } ?>
					],
					});


					$('#container2_<?php echo $array_ratis[$i]; ?>_<?php echo $array_parametres[$j]?>').highcharts({
							credits: {
								enabled: false
							},
							title:{
								text:""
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
								formatter: function () {
									<?php if ($i == 6) { ?>
										return Highcharts.numberFormat(this.value,1, ',', '.') + '%';
									<?php }else {?>
										return Highcharts.numberFormat(this.value,2, ',', '.');
									<?php } ?>
									
								}
							},
							title:{
								text:false
							}
						},
						tooltip: {
							headerFormat: '<b>{series.name}</b><br>',
							formatter: function() {
								<?php if ($i == 6) { ?>
										return Highcharts.numberFormat(this.y,1, ',', '.') + '%';
									<?php }else {?>
										return Highcharts.numberFormat(this.y,2, ',', '.');
									<?php } ?>
							}
						},

						plotOptions: {
							spline: {
								marker: {
									enabled: true,
								},
								states: {
									hover: {
										lineWidth: 3
									}
								},
							}
						},
						series: [{
									name: "Usuario",
									color: '#ffa101',
									marker: {
											enabled: true,
											symbol: 'circle',
											radius:8
											},
									data: [
											[2017,<?php echo (is_null($dades_resultat[$array_ratis[$i].'_5']) ? 'null' : $dades_resultat[$array_ratis[$i].'_5']); ?>],
											[2018,<?php echo (is_null($dades_resultat[$array_ratis[$i].'_4']) ? 'null' : $dades_resultat[$array_ratis[$i].'_4']); ?>],
											[2019,<?php echo (is_null($dades_resultat[$array_ratis[$i].'_3']) ? 'null' : $dades_resultat[$array_ratis[$i].'_3']); ?>],
											[2020,<?php echo (is_null($dades_resultat[$array_ratis[$i].'_2']) ? 'null' : $dades_resultat[$array_ratis[$i].'_2']); ?>],
											[2021,<?php echo (is_null($dades_resultat[$array_ratis[$i].'_1']) ? 'null' : $dades_resultat[$array_ratis[$i].'_1']); ?>]
										],
									color: '#ffa101',
									dashStyle: 'solid',
							},
							<?php if ($j !=4) { ?>
							{
								name: '<?php echo cambiar_accents($llegenda) ; ?>',
								color: '#444',
								marker: {
											enabled: true,
											symbol: 'circle',
											radius:8
										},
								data: [
										[2017,<?php echo (is_null(${"dades_".$array_parametres[$j]}[$array_ratis[$i].'_5']) ? 'null' : ${"dades_".$array_parametres[$j]}[$array_ratis[$i].'_5']); ?>],
										[2018,<?php echo (is_null(${"dades_".$array_parametres[$j]}[$array_ratis[$i].'_4']) ? 'null' : ${"dades_".$array_parametres[$j]}[$array_ratis[$i].'_4']); ?>],
										[2019,<?php echo (is_null(${"dades_".$array_parametres[$j]}[$array_ratis[$i].'_3']) ? 'null' : ${"dades_".$array_parametres[$j]}[$array_ratis[$i].'_3']); ?>],
										[2020,<?php echo (is_null(${"dades_".$array_parametres[$j]}[$array_ratis[$i].'_2']) ? 'null' : ${"dades_".$array_parametres[$j]}[$array_ratis[$i].'_2']); ?>],
										[2021,<?php echo (is_null(${"dades_".$array_parametres[$j]}[$array_ratis[$i].'_1']) ? 'null' : ${"dades_".$array_parametres[$j]}[$array_ratis[$i].'_1']); ?>]
									],
									color: '#000000',
									dashStyle: 'solid',

						}
								 <?php } ?>
					],
					});

				<?php 
					}
				}?>
				
				
				$("#save_img").click(function(){
					$("#load").show();
					<?php for($i = 0; $i<count($array_ratis); $i++){ 
							for ($j=0; $j<count($array_parametres); $j++) { ?>
								doCapture(3,"<?php echo $formulari; ?>", "<?php echo $array_ratis[$i].'_'.$array_parametres[$j]; ?>");
								/*var svg = document.getElementById('container_<?php echo $array_ratis[$i].'_'.$array_parametres[$j]; ?>').children[0].innerHTML;
								canvg(document.getElementById('canvas'),svg);
								var img = canvas.toDataURL("image/png",1.0); //img is data:image/png;base64
								img = img.replace('data:image/png;base64,', '');
								var data = "tipo=3&id_form="+<?php echo $formulari; ?>+"&div=<?php echo $array_ratis[$i].'_'.$array_parametres[$j]; ?>&bin_data=" + img;
								$.ajax({
									type: "POST",
									url: '//impulsabalears.org/october_apps/irating/savecharts.php',
									data: data,
									success: function(data){
										//alert(data);
									}
								});*/
					<?php }
						} ?>

					html2canvas($('#taula_resultats'), {
						onrendered: function (canvas) {
							var imagedata = canvas.toDataURL('image/png',1.0);
							var imgdata = imagedata.replace(/^data:image\/(png|jpg);base64,/, "");
							//ajax call to save image inside folder
							$.ajax({
								url: 'save.php',
								data: {
									   imgdata:imgdata,
										div: 'taula_resultats',
										tipo:'2',
										id_form:'<?php echo $formulari; ?>'
									   },
								type: 'post',
								success: function (response) {   
								   		ok2 = true;
										if (ok1 && ok2 && ok3 && ok4 && ok5 && ok6 && ok7 && ok8 && ok9 && ok10) {
											//document.location.href = document.location.href;
											//window.open('toPDF2.php?formulari=<?php echo $formulari; ?>', '_blank');
											descarrega_pdf();
										}
								  // $('#image_id img').attr('src', response);
								}
							});
						}				
					})
					
					if( $('#taula_resultats').css('display') == 'none') {
						$('#taula_resultats').show();$('#taula_resultats').fadeIn(1);$('#taula_resultats').fadeOut(1);
					 }					
					html2canvas($('#taula_resultats'), {
						onrendered: function (canvas) {
							var imagedata = canvas.toDataURL("image/png",1.0);
							var imgdata = imagedata.replace(/^data:image\/(png|jpg);base64,/, "");
							//ajax call to save image inside folder
							$.ajax({
								url: 'save.php',
								data: {
									   imgdata:imgdata,
										div: 'taula_resultats',
										tipo:'3',
										id_form:'<?php echo $formulari; ?>'
									   },
								type: 'post',
								success: function (response) {   
								  // console.log(response);
								   ajax_2();
								}
							});
						}				
					});
					
					
					
					return false;
			})
				});	
			
			
			
			function ajax_8() {
				//if( $('#taula_posicio_illa').css('display') == 'none') {
					$('#taula_posicio_illa').show();//$('#taula_posicio_illa').fadeIn(1);$('#taula_posicio_illa').fadeOut(1);
					html2canvas($('#taula_posicio_illa'), {
					onrendered: function (canvas) {

						//$('#taula_posicio').show();
						var imagedata = canvas.toDataURL("image/png",1.0);
						var imgdata = imagedata.replace(/^data:image\/(png|jpg);base64,/, "");
						//ajax call to save image inside folder
						$.ajax({
							url: 'save.php',
							data: {
								   imgdata:imgdata,
									div: 'taula_posicio_illa',
									tipo:'3',
									id_form:'<?php echo $formulari; ?>'
								   },
							type: 'post',
							success: function (response) {   
							  // console.log(response);
								$('#taula_posicio_illa').hide();
									descarrega_pdf();
							}
						});
					}				
				})
					//$("#load").hide();
				 //}
				
			}
			
			
			function ajax_7() {
				//if( $('#taula_posicio_mida').css('display') == 'none') {
					$('#taula_posicio_mida').show();//$('#taula_posicio_mida').fadeIn(1);$('#taula_posicio_mida').fadeOut(1);

					html2canvas($('#taula_posicio_mida'), {
						onrendered: function (canvas) {

							//$('#taula_posicio').show();
							var imagedata = canvas.toDataURL("image/png",1.0);
							var imgdata = imagedata.replace(/^data:image\/(png|jpg);base64,/, "");
							//ajax call to save image inside folder
							$.ajax({
								url: 'save.php',
								data: {
									   imgdata:imgdata,
										div: 'taula_posicio_mida',
										tipo:'3',
										id_form:'<?php echo $formulari; ?>'
									   },
								type: 'post',
								success: function (response) {   
									$('#taula_posicio_mida').hide();
								   //console.log(response);
									ajax_8();
								}
							});
						}				
					})
				 //}
				
			}
			
			
			function ajax_6(){
				//if( $('#taula_posicio').css('display') == 'none') {
				$('#taula_posicio').show()//;$('#taula_posicio').fadeIn(1);$('#taula_posicio').fadeOut(1);


				html2canvas($('#taula_posicio'), {
					onrendered: function (canvas) {

						//$('#taula_posicio').show();
						var imagedata = canvas.toDataURL("image/png",1.0);
						var imgdata = imagedata.replace(/^data:image\/(png|jpg);base64,/, "");
						//ajax call to save image inside folder
						$.ajax({
							url: 'save.php',
							data: {
								   imgdata:imgdata,
									div: 'taula_posicio',
									tipo:'3',
									id_form:'<?php echo $formulari; ?>'
								   },
							type: 'post',
							success: function (response) {   
							   console.log(response);
								$('#taula_posicio').hide();
								ajax_7();
							}
						});
					}				
				})
				// }
				
			}
			
			
			
			function ajax_5() {
				hide('def_endeutament_mida');
				hide('def_solvencia_mida');
				hide('def_liquiditat_mida');
				hide('def_fons_maniobra_mida');
				hide('def_autonomia_finan_mida');
				hide('def_cobertura_deute_mida');
				hide('def_cobrament_mida');
				show('def_endeutament_illa');
				show('def_solvencia_illa');
				show('def_liquiditat_illa');
				show('def_fons_maniobra_illa');
				show('def_autonomia_finan_illa');
				show('def_cobertura_deute_illa');
				show('def_cobrament_illa');
				html2canvas($('#taula_resultats_noms'), {
					onrendered: function (canvas) {
						var imagedata = canvas.toDataURL("image/png",1.0);

						var imgdata = imagedata.replace(/^data:image\/(png|jpg);base64,/, "");
						//ajax call to save image inside folder
						$.ajax({
							url: 'save.php',
							data: {
								   imgdata:imgdata,
									div: 'taula_resultats_noms_illa',
									tipo:'3',
									id_form:'<?php echo $formulari; ?>'
								   },
							type: 'post',
							success: function (response) {   
							   //console.log(response);
								hide('def_endeutament_illa');
								hide('def_solvencia_illa');
								hide('def_liquiditat_illa');
								hide('def_fons_maniobra_illa');
								hide('def_autonomia_finan_illa');
								hide('def_cobertura_deute_illa');
								hide('def_cobrament_illa');
							    ajax_6();
							}
						});
					}				
				})
			}
			
			
			function ajax_4(){
				hide('def_endeutament_sector');
				hide('def_solvencia_sector');
				hide('def_liquiditat_sector');
				hide('def_fons_maniobra_sector');
				hide('def_autonomia_finan_sector');
				hide('def_cobertura_deute_sector');
				hide('def_cobrament_sector');
				show('def_endeutament_mida');
				show('def_solvencia_mida');
				show('def_liquiditat_mida');
				show('def_fons_maniobra_mida');
				show('def_autonomia_finan_mida');
				show('def_cobertura_deute_mida');
				show('def_cobrament_mida');
				html2canvas($('#taula_resultats_noms'), {
					onrendered: function (canvas) {
						var imagedata = canvas.toDataURL("image/png",1.0);
						var imgdata = imagedata.replace(/^data:image\/(png|jpg);base64,/, "");
						//ajax call to save image inside folder
						$.ajax({
							url: 'save.php',
							data: {
								   imgdata:imgdata,
									div: 'taula_resultats_noms_mida',
									tipo:'3',
									id_form:'<?php echo $formulari; ?>'
								   },
							type: 'post',
							success: function (response) { 
								//console.log(response);
							   ajax_5();
							}
						});
					}				
				})
			}
			
			
			function ajax_3() {
				hide('def_endeutament');
				hide('def_solvencia');
				hide('def_liquiditat');
				hide('def_fons_maniobra');
				hide('def_autonomia_finan');
				hide('def_cobertura_deute');
				hide('def_cobrament');
				show('def_endeutament_sector');
				show('def_solvencia_sector');
				show('def_liquiditat_sector');
				show('def_fons_maniobra_sector');
				show('def_autonomia_finan_sector');
				show('def_cobertura_deute_sector');
				show('def_cobrament_sector');
				html2canvas($('#taula_resultats_noms'), {
					onrendered: function (canvas) {
						var imagedata = canvas.toDataURL("image/png",1.0);
						var imgdata = imagedata.replace(/^data:image\/(png|jpg);base64,/, "");
						//ajax call to save image inside folder
						$.ajax({
							url: 'save.php',
							data: {
								   imgdata:imgdata,
									div: 'taula_resultats_noms_sector',
									tipo:'3',
									id_form:'<?php echo $formulari; ?>'
								   },
							type: 'post',
							success: function (response) {   
							  // console.log(response);
									 ajax_4();
							}
						});
					}				
				})
			}			
			
			function ajax_2() {
				show('def_endeutament');
				show('def_solvencia');
				show('def_liquiditat');
				show('def_fons_maniobra');
				show('def_autonomia_finan');
				show('def_cobertura_deute');
				show('def_cobrament');
				html2canvas($('#taula_resultats_noms'), {
					onrendered: function (canvas) {
						var imagedata = canvas.toDataURL("image/png",0.1);
						var imgdata = imagedata.replace(/^data:image\/(png|jpg);base64,/, "");
						//ajax call to save image inside folder
						$.ajax({
							url: 'save.php',
							data: {
								   imgdata:imgdata,
									div: 'taula_resultats_noms_defs',
									tipo:'3',
									id_form:'<?php echo $formulari; ?>'
								   },
							type: 'post',
							success: function (response) {   
							   //console.log(response);
								hide('def_endeutament');
								hide('def_solvencia');
								hide('def_liquiditat');
								hide('def_fons_maniobra');
								hide('def_autonomia_finan');
								hide('def_cobertura_deute');
								hide('def_cobrament');
							  	ajax_3();
							}
						});
					}				
				})
			}
			
			function descarrega_pdf() {
				//alert("arrib");
				 //document.location.reload();
				 //window.open('toPDF3.php?formulari=<?php echo $formulari; ?>', '_blank');
				<?php if ($visible == "r") { ?>
						$('#taula_resultats').show();
						$('#text_resultats').show();
				<?php }elseif ($visible=="p"){ ?>
						$('#taula_posicio').show();
						$('#text_posicio').show();
						$('#selector_posicio').show();
				<?php }elseif ($visible=="p2"){ ?>
						$('#taula_posicio_mida').show();
						$('#text_posicio').show();
						$('#selector_posicio').show();
				<?php }elseif ($visible=="p3"){ ?>
						$('#taula_posicio_illa').show();
						$('#text_posicio').show();
						$('#selector_posicio').show();
				<?php }else{ ?>
						$('#info_basica').show();
						$('#taula_resultats_noms').hide();
				<?php } ?>
				$("#load").hide();
				document.location.href="toPDF3_2023.php?formulari=<?php echo $formulari; ?>&conjunt=<?php echo $conjunt; ?>";
				
			}
			

		</script>
	</head>
	<body>
		<center><div id="load" style="display:none; padding-top:800px;"><img src="//i.imgur.com/QnRSWrr.gif"><br><div style="margin-top:-70px">Generando informe...</div></div></center>
		<form method="POST" enctype="multipart/form-data" action="save.php" id="myForm">
			<input type="hidden" name="img_val" id="img_val" value="" />
		</form>
		<div>
			 <section style="padding:10px; padding-top:0px;">		
			 <div class="g-buttons">
					<button class="g-button <?php if($visible=='r'){echo 'g-active';}?>" onClick="document.location.href='resultats3_2023.php?usjml=<?php echo $usu_joomla;?>&visible=r&conjunt=<?php echo $conjunt; ?>'">Resultados</button>
					<button class="g-button <?php if($visible=='p' || $visible=="p2" || $visible == "p3"){echo 'g-active';}?>" onClick="document.location.href='resultats3_2023.php?usjml=<?php echo $usu_joomla;?>&visible=p&conjunt=<?php echo $conjunt; ?>'">Posición</button>
				</div>

					<ul id="info_basica" style="font-family: Inter,Arial,sans-serif; font-size:15px; padding-left: 0px;">
						<li style="color:#ffa101; font-size: 16px;">Datos básicos</li>
					   <li><span>Sector de actividad:</span> <?php echo $dades_resultat["desc_divisio"] ?></li>
					   <li><span>Tamaño empresarial: </span><?php echo $dades_resultat["desc_mida"] ?></li>
					   <li><span>Territorio:</span> <?php echo $dades_resultat["desc_illa"] ?> </li>
					   <!--<li><span>Fecha del autodiagnóstico:</span> <?php echo getdate() ?></li>-->
					</ul> 
			   <!-- mostra de resultat i comprovació càlculs AMB IMATGES-->
			   <br/>
			   <br/>
			   <p style="font-size: 15px; font-family: Inter,Arial,sans-serif; text-align: left; display: none;" id="text_resultats">Eval&uacute;a como usuario de <span style="color:#ffa101">i|rating</span> la capacidad de planificar nuevas inversiones de tu empresa compar&aacute;ndola con los valores medios correspondientes a tu &aacute;mbito de actuaci&oacute;n m&aacute;s pr&oacute;ximo.</p>
			   <p style="font-size: 15px; font-family: Inter,Arial,sans-serif; text-align: left; display: none;" id="text_posicio">Selecciona como usuario de <span style="color:#ffa101">i|rating</span> desde que dimensi&oacute;n quieres posicionarte y sit&uacute;a tu empresa en la distribuci&oacute;n de las unidades que operan en tu &aacute;mbito de actuaci&oacute;n más pr&oacute;ximo.</p>
			   
			    <div style="width: 100%; font-size: 15px; font-family: Inter,Arial,sans-serif; padding-left:685px;  margin-bottom:-20px; display: none;" id="selector_posicio">
					<span class="width-10">Posici&oacute;nate seg&uacute;n &nbsp;</span>
					  <select name="format-dades" id="format-dades" class="width-15" tabindex="4" style="color:#444;font-size: 15px; font-family: 'Raleway',Helvetica Neue,Helvetica, Arial sans-serif; width: 250px;" onChange="histograma(this.value);">
							<option value="" style="color:#999;">Elegir una opción</option> 
							<option value="1" <?php if($visible=="p" || $visible=="" || is_null($visible)) echo "selected" ?> style="color:#444;">Sector de actividad</option> 
							<option value="2" <?php if($visible=="p2") echo "selected" ?> style="color:#444;">Tamaño empresarial</option> 
							<option value="3" <?php if($visible=="p3") echo "selected" ?> style="color:#444;">Territorio</option> 
					  </select>
                 </div>
			   <div style="width: 100%"></div>
			   <div id="div_taula_noms">
				   <table style="width: 225px; vertical-align: middle; table-layout:fixed;border-collapse: separate; float:left; padding-right: 10px; padding-left: 10px;margin-top:35px; background-color: #fff" id="taula_resultats_noms" class="capa_flotant">
						<?php for ($i = 0; $i<count($array_ratis); $i++) { ?>
						<tr id="tr_<?php echo $array_ratis[$i];?>" class="pbox" style="display:none;">

							<td style="height: 170px; text-align: right; color:#FFA101; font-size: 14px; padding-right: 0px;padding-left:0px; vertical-align: middle; " >
								<span onMouseOver="javascript:show('def_<?php echo $array_ratis[$i];?>');" onMouseOut="javascript:hide('def_<?php echo $array_ratis[$i];?>');" style="position:relative; z-index: 2;font-weight:bold; cursor: help"><?php echo $array_tratis[$i]; ?>
								</span>
								<span id="def_<?php echo $array_ratis[$i]; ?>" class="definicions" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-left: -175px;margin-top:20px; width:185px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal;">
									<i><?php echo ${"definicio_".$array_ratis[$i]}; ?></i>
								</span>
								<!--Explicació quartils per sector d'activitat -->
								<span id="def_<?php echo $array_ratis[$i]; ?>_sector" class="definicions" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-left: -175px;margin-top:20px; width:185px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal;">
									<i><?php 
											if ($dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q11']) {
												$marge = 0;
												${"valor_" . $array_ratis[$i]} = 5;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_sector[$array_ratis[$i].'_q11']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q12']) {
												$marge = 42.5-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 5;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_sector[$array_ratis[$i].'_q12']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q13']) {
												$marge = 85-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 10;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_sector[$array_ratis[$i].'_q13'] 
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q14']) {
												$marge = 127.5-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 15;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_sector[$array_ratis[$i].'_q14'] 
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q2']) {
												$marge = 170-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 20;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_sector[$array_ratis[$i].'_q2'] 
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q21']) {
												$marge = 212.5-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 25;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_sector[$array_ratis[$i].'_q21']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q22']) {
												$marge = 255-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 30;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_sector[$array_ratis[$i].'_q22']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q23']) {
												$marge = 297.5-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 35;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_sector[$array_ratis[$i].'_q23']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q24']) {
												$marge = 340-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 40;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_sector[$array_ratis[$i].'_q24']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q3']){ 
												$marge = 382.5-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 45;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_sector[$array_ratis[$i].'_q3']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q31']) {
												$marge = 425-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 50;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_sector[$array_ratis[$i].'_q31']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q32']) {
												$marge = 467.5-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 55;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_sector[$array_ratis[$i].'_q32']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q33']) {
												$marge = 510-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 60;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_sector[$array_ratis[$i].'_q33']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q34']) {
												$marge = 552.5-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 65;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_sector[$array_ratis[$i].'_q34']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q4']) {
												$marge = 595-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 70;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_sector[$array_ratis[$i].'_q4'] 
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q41']) {
												$marge = 637.5-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 75;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_sector[$array_ratis[$i].'_q41']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q42']) {
												$marge = 680-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 80;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_sector[$array_ratis[$i].'_q42']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q43']) {
												$marge = 722.5-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 85;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_sector[$array_ratis[$i].'_q43']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q44']) {
												$marge = 765-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 90;
											}else {
												$marge = 845-(${$array_ratis[$i]."_usuari"});
												${"valor_" . $array_ratis[$i]} = 95;
											}							  
											echo "Anotas un valor "; 
											if ($dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i]."_q11"]) echo "inferior al "; else echo "superior al "; 
											echo number_format( ${"valor_" . $array_ratis[$i]},0,',','.');
											echo "% de las unidades de tu sector"; ?>
									</i>
								</span>
								<!--Explicació quartils per mida empresarial -->
								<span id="def_<?php echo $array_ratis[$i]; ?>_mida" class="definicions" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-left: -175px;margin-top:20px; width:185px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal;">
									<i><?php 
											if (/*$dades_resultat[$array_ratis[$i]."_1"]>$dades_sector[$array_ratis[$i].'_q1'] 
												&& */$dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q11']) {
												$marge = 0;
												${"valor_" . $array_ratis[$i]} = 5;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_mida[$array_ratis[$i].'_q11']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q12']) {
												$marge = 42.5-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 5;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_mida[$array_ratis[$i].'_q12']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q13']) {
												$marge = 85-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 10;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_mida[$array_ratis[$i].'_q13'] 
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q14']) {
												$marge = 127.5-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 15;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_mida[$array_ratis[$i].'_q14'] 
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q2']) {
												$marge = 170-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 20;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_mida[$array_ratis[$i].'_q2'] 
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q21']) {
												$marge = 212.5-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 25;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_mida[$array_ratis[$i].'_q21']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q22']) {
												$marge = 255-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 30;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_mida[$array_ratis[$i].'_q22']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q23']) {
												$marge = 297.5-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 35;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_mida[$array_ratis[$i].'_q23']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q24']) {
												$marge = 340-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 40;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_mida[$array_ratis[$i].'_q24']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q3']){ 
												$marge = 382.5-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 45;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_mida[$array_ratis[$i].'_q3']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q31']) {
												$marge = 425-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 50;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_mida[$array_ratis[$i].'_q31']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q32']) {
												$marge = 467.5-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 55;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_mida[$array_ratis[$i].'_q32']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q33']) {
												$marge = 510-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 60;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_mida[$array_ratis[$i].'_q33']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q34']) {
												$marge = 552.5-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 65;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_mida[$array_ratis[$i].'_q34']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q4']) {
												$marge = 595-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 70;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_mida[$array_ratis[$i].'_q4'] 
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q41']) {
												$marge = 637.5-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 75;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_mida[$array_ratis[$i].'_q41']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q42']) {
												$marge = 680-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 80;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_mida[$array_ratis[$i].'_q42']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q43']) {
												$marge = 722.5-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 85;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_mida[$array_ratis[$i].'_q43']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q44']) {
												$marge = 765-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 90;
											}else {
												$marge = 845-(${$array_ratis[$i]."_usuari"});
												${"valor_" . $array_ratis[$i]} = 95;
											}
											//echo "Ea Ea Ea -->".$array_ratis[$i]."///".$dades_resultat[$array_ratis[$i]."_1"] . "///////" .$dades_mida[$array_ratis[$i].'_q3'] . "///////" .$dades_mida[$array_ratis[$i].'_q31'];
											echo "Anotas un valor "; 
											if ($dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i]."_q11"]) echo "inferior al "; else echo "superior al "; 
											echo number_format( ${"valor_" . $array_ratis[$i]},0,',','.');
											echo "% de las unidades de tu tramo empresarial"; ?>
									</i>
								</span>
								<!--Explicació quartils per territori -->
								<span id="def_<?php echo $array_ratis[$i]; ?>_illa" class="definicions" style="font-size: 13px; color:#444; position: absolute;z-index:0;margin-left: -175px;margin-top:20px; width:185px; visibility: hidden; text-align:justify;line-height: 15px;font-weight:normal;">
									<i><?php 
											if (/*$dades_resultat[$array_ratis[$i]."_1"]>$dades_sector[$array_ratis[$i].'_q1'] 
												&& */$dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q11']) {
												$marge = 0;
												${"valor_" . $array_ratis[$i]} = 5;
												$marge = 0;
												${"valor_" . $array_ratis[$i]} = 5;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_illa[$array_ratis[$i].'_q11']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q12']) {
												$marge = 42.5-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 5;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_illa[$array_ratis[$i].'_q12']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q13']) {
												$marge = 85-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 10;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_illa[$array_ratis[$i].'_q13'] 
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q14']) {
												$marge = 127.5-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 15;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_illa[$array_ratis[$i].'_q14'] 
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q2']) {
												$marge = 170-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 20;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_illa[$array_ratis[$i].'_q2'] 
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q21']) {
												$marge = 212.5-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 25;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_illa[$array_ratis[$i].'_q21']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q22']) {
												$marge = 255-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 30;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_illa[$array_ratis[$i].'_q22']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q23']) {
												$marge = 297.5-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 35;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_illa[$array_ratis[$i].'_q23']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q24']) {
												$marge = 340-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 40;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_illa[$array_ratis[$i].'_q24']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q3']){ 
												$marge = 382.5-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 45;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_illa[$array_ratis[$i].'_q3']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q31']) {
												$marge = 425-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 50;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_illa[$array_ratis[$i].'_q31']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q32']) {
												$marge = 467.5-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 55;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_illa[$array_ratis[$i].'_q32']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q33']) {
												$marge = 510-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 60;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_illa[$array_ratis[$i].'_q33']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q34']) {
												$marge = 552.5-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 65;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_illa[$array_ratis[$i].'_q34']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q4']) {
												$marge = 595-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 70;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_illa[$array_ratis[$i].'_q4'] 
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q41']) {
												$marge = 637.5-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 75;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_illa[$array_ratis[$i].'_q41']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q42']) {
												$marge = 680-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 80;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_illa[$array_ratis[$i].'_q42']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q43']) {
												$marge = 722.5-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 85;
											}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_illa[$array_ratis[$i].'_q43']
												&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q44']) {
												$marge = 765-(${$array_ratis[$i]."_usuari"}/2);
												${"valor_" . $array_ratis[$i]} = 90;
											}else {
												$marge = 845-(${$array_ratis[$i]."_usuari"});
												${"valor_" . $array_ratis[$i]} = 95;
											}
											echo "Anotas un valor "; 
											if ($dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i]."_q11"]) echo "inferior al "; else echo "superior al "; 
											echo number_format( ${"valor_" . $array_ratis[$i]},0,',','.');
											echo "% de las unidades de tu territorio"; ?>
									</i>
								</span>
							</td>
							<td onMouseOver="javascript:show('def_<?php echo $array_ratis[$i];?>');" onMouseOut="javascript:hide('def_<?php echo $array_ratis[$i];?>');" width="15px" style="background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 15px; background-position: 50% 45%; cursor: help; top:-5px; "></td>
						</tr>
						<?php } ?>
					</table>
				 </div>
			   <div id="div_taula_resultats">
				<table style="width:825px; vertical-align: middle; table-layout:fixed;border-collapse: separate; color:#ffa101;border: 1px solid #444; display: none;" id="taula_resultats">
					<tr >
						<td width="170px" style="text-align:center; font-size:16px; border-bottom:1px solid #444;">Usuario</td>
						<td width="170px" style="text-align:center; font-size:16px;color:#444;border-bottom:1px solid #444;">Sector</td>
						<td width="170px" style="text-align:center; font-size:16px;color:#444;border-bottom:1px solid #444;">Tamaño</td>
						<td width="170px" style="text-align:center; font-size:16px;color:#444;border-bottom:1px solid #444;">Territorio</td>
						<td width="170px;" style="text-align:center; font-size:16px;color:#444;border-bottom:1px solid #444;">Balears</td>
						<!--<td width="310px" style="text-align:center; font-size:14px; color:#ffa101; font-size: 18px;	"></td>-->
					</tr>
					<?php for ($i = 0; $i<count($array_ratis); $i++) { ?>
					<tr id="tr_<?php echo $array_ratis[$i];?>" class="pbox" style="display:none;  border-color: #fff !important;">
						<td style="height: 170px; background: url('img/fons_bolles.png') top repeat;  border-color: #fff" id="<?php echo $array_ratis[$i];?>_usuari">
							<center>
							<div id="div_<?php echo $array_ratis[$i];?>_usuari"  class="<?php echo ${$array_ratis[$i]."_bollaUsuari"} ?> capa_flotant2" style="z-index:999; position-relative; width: <?php echo ${$array_ratis[$i]."_usuari"}; ?>px; height: <?php echo ${$array_ratis[$i]."_usuari"}; ?>px; padding-0px; cursor:pointer;" onClick="obri_temporal(<?php echo $i; ?>,4)" href='javascript:void(0)'>
								<div class="<?php echo ${$array_ratis[$i]."_tooltipUsuari"} ?>" ><?php echo number_format($dades_resultat[$array_ratis[$i]."_1"],${"decimals_".$array_ratis[$i]},",",".") . ${"percent_".$array_ratis[$i]}; ?></div>
							</div></center>
						</td>
						<td style="background: url('img/fons_bolles.png') top repeat" id="<?php echo $array_ratis[$i];?>_sector" >
							<center>
								<div id="div_<?php echo $array_ratis[$i];?>_sector" class="<?php echo ${$array_ratis[$i]."_bollaSector"} ?> capa_flotant3" style="z-index:1;position-relative; width: <?php echo ${$array_ratis[$i]."_sector"}; ?>px; height: <?php echo ${$array_ratis[$i]."_sector"}; ?>px; cursor:pointer; " onClick="obri_temporal(<?php echo $i; ?>,1)"><div class="<?php echo ${$array_ratis[$i]."_tooltipSector"} ?>"><?php echo number_format($dades_sector[$array_ratis[$i]."_1"],${"decimals_".$array_ratis[$i]},",",".") . ${"percent_".$array_ratis[$i]}; ?></div></div>
							</center>
						</td>
						<td style="background: url('img/fons_bolles.png') top repeat;  border-color: #fff" id="<?php echo $array_ratis[$i];?>_mida">
							<center>
								<div id="div_<?php echo $array_ratis[$i];?>_mida" class="<?php echo ${$array_ratis[$i]."_bollaMida"} ?> capa_flotant4" style="z-index:1;position-relative; width: <?php echo ${$array_ratis[$i]."_mida"}; ?>px; height: <?php echo ${$array_ratis[$i]."_mida"}; ?>px; cursor:pointer;" onClick="obri_temporal(<?php echo $i; ?>,2)"><div class="<?php echo ${$array_ratis[$i]."_tooltipMida"} ?>"><?php echo number_format($dades_mida[$array_ratis[$i]."_1"],${"decimals_".$array_ratis[$i]},",",".") . ${"percent_".$array_ratis[$i]}; ?></div></div>
							</center>
						</td>
						<td style="background: url('img/fons_bolles.png') top repeat;  border-color: #fff" id="<?php echo $array_ratis[$i];?>_illa">
							<center>
								<div id="div_<?php echo $array_ratis[$i];?>_illa" class="<?php echo ${$array_ratis[$i]."_bollaIlla"} ?> capa_flotant5" style="z-index:1;position-relative; width: <?php echo ${$array_ratis[$i]."_illa"}; ?>px; height: <?php echo ${$array_ratis[$i]."_illa"}; ?>px;cursor:pointer; " onClick="obri_temporal(<?php echo $i; ?>,0)"><div class="<?php echo ${$array_ratis[$i]."_tooltipIlla"} ?>"><?php echo number_format($dades_illa[$array_ratis[$i]."_1"],${"decimals_".$array_ratis[$i]},",",".") . ${"percent_".$array_ratis[$i]}; ?></div></div>
							</center>
						</td>
						<td style="background: url('img/fons_bolles.png') top repeat; border-color: #fff" id="<?php echo $array_ratis[$i];?>_balears">
							<center>
							<div id="div_<?php echo $array_ratis[$i];?>_balears" class="<?php echo ${$array_ratis[$i]."_bollaBalears"} ?> capa_flotant6" style="z-index:1; width: <?php echo ${$array_ratis[$i]."_balears"}; ?>px; height: <?php echo ${$array_ratis[$i]."_balears"}; ?>px; cursor:pointer;" onClick="obri_temporal(<?php echo $i; ?>,3)"><div class="<?php echo ${$array_ratis[$i]."_tooltipBalears"} ?>"><?php echo number_format($dades_balears[$array_ratis[$i]."_1"],${"decimals_".$array_ratis[$i]},",",".") . ${"percent_".$array_ratis[$i]}; ?></div></div>
							</center>
						</td>
					</tr>
					<?php } ?>
				</table>
				 </div>
				<div id="div_taula_posicio">
				<table style="width: 850px; vertical-align: middle; table-layout:fixed;display: none; border: 1px solid #444;border-collapse: separate;" id="taula_posicio">
					<tr>
						<td width="212.5px" style="text-align:center; font-size:16px; color:#444; border-bottom: 1px solid #444;">Cuartil 1</td>
						<td width="212.5px" style="text-align:center; font-size:16px; color:#444; border-bottom: 1px solid #444;">Cuartil 2</td>
						<td width="212.5px" style="text-align:center; font-size:16px; color:#444; border-bottom: 1px solid #444;">Cuartil 3</td>
						<td width="212.5px" style="text-align:center; font-size:16px; color:#444; border-bottom: 1px solid #444;">Cuartil 4</td> <!--background: url('img/fons_cap_dreta.png') top no-repeat;-->
						<!--<td width="310px" style="text-align:center; font-size:14px; color:#ffa101; font-size: 18px;	"></td>-->
					</tr>
					<?php for ($i = 0; $i<count($array_ratis); $i++) { 
						$marge = 0 + (${$array_ratis[$i]."_usuari"}/2);
						//echo $dades_resultat[$array_ratis[$i]."_1"]."...".$dades_sector[$array_ratis[$i].'_q22'] . "..." . $dades_sector[$array_ratis[$i].'_q23'] . "<br>" ;
						if (/*$dades_resultat[$array_ratis[$i]."_1"]>$dades_sector[$array_ratis[$i].'_q1'] 
							&& */$dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q11']) {
							$marge = 0;
							${"valor_" . $array_ratis[$i] . "_dades_sector"} = 5;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_sector[$array_ratis[$i].'_q11']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q12']) {
							$marge = 42.5-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_sector"} = 5;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_sector[$array_ratis[$i].'_q12']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q13']) {
							$marge = 85-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_sector"} = 10;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_sector[$array_ratis[$i].'_q13'] 
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q14']) {
							$marge = 127.5-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_sector"} = 15;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_sector[$array_ratis[$i].'_q14'] 
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q2']) {
							$marge = 170-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_sector"} = 20;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_sector[$array_ratis[$i].'_q2'] 
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q21']) {
							$marge = 212.5-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_sector"} = 25;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_sector[$array_ratis[$i].'_q21']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q22']) {
							$marge = 255-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_sector"} = 30;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_sector[$array_ratis[$i].'_q22']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q23']) {
							$marge = 297.5-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_sector"} = 35;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_sector[$array_ratis[$i].'_q23']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q24']) {
							$marge = 340-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_sector"} = 40;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_sector[$array_ratis[$i].'_q24']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q3']){ 
							$marge = 382.5-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_sector"} = 45;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_sector[$array_ratis[$i].'_q3']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q31']) {
							$marge = 425-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_sector"} = 50;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_sector[$array_ratis[$i].'_q31']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q32']) {
							$marge = 467.5-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_sector"} = 55;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_sector[$array_ratis[$i].'_q32']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q33']) {
							$marge = 510-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_sector"} = 60;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_sector[$array_ratis[$i].'_q33']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q34']) {
							$marge = 552.5-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_sector"} = 65;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_sector[$array_ratis[$i].'_q34']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q4']) {
							$marge = 595-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_sector"} = 70;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_sector[$array_ratis[$i].'_q4'] 
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q41']) {
							$marge = 637.5-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_sector"} = 75;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_sector[$array_ratis[$i].'_q41']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q42']) {
							$marge = 680-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_sector"} = 80;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_sector[$array_ratis[$i].'_q42']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q43']) {
							$marge = 722.5-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_sector"} = 85;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_sector[$array_ratis[$i].'_q43']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_sector[$array_ratis[$i].'_q44']) {
							$marge = 765-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_sector"} = 90;
						}else {
							$marge = 845-(${$array_ratis[$i]."_usuari"});
							${"valor_" . $array_ratis[$i] . "_dades_sector"} = 95;
						}
						
						if ($marge +(${$array_ratis[$i]."_usuari"}) >=850) $marge = 845-(${$array_ratis[$i]."_usuari"});
						elseif ($marge +(${$array_ratis[$i]."_usuari"}) <= (${$array_ratis[$i]."_usuari"})) $marge = 0;
	
						$fons = "fons_inferior.png";
						if ($i==count($array_ratis)-1) $fons="fons_inferior2.png";
	
	
					?>
					<tr id="tr_<?php echo $array_ratis[$i];?>" class="pbox" style="display:none; height: 170px;background: url('img/fons_inferior.png') top repeat; background-position: 0% 0%">
					<!-- onclick="$('#modalHisto_<?php echo $array_ratis[$i];?>')[0].click()"-->
						<td style="padding-left:0px; padding-right:0px; text-align: left;">
							<div id="div_quartil_<?php echo $array_ratis[$i]; ?>" class="<?php echo ${$array_ratis[$i]."_bollaUsuari"}; ?>2 capa_flotant2" style="margin-left:<?php echo $marge ?>px; display:inline-flex; z-index:1; width: <?php echo ${$array_ratis[$i]."_usuari"}; ?>px; height: <?php echo ${$array_ratis[$i]."_usuari"}; ?>px; cursor:pointer;" onMouseOut="hide('openHisto_<?php echo $array_ratis[$i];?>')" onMouseOver="show('openHisto_<?php echo $array_ratis[$i];?>')"><div class="<?php echo ${$array_ratis[$i]."_tooltipUsuari"} ?>" style="width: 100%; text-align: center;"><?php echo number_format($dades_resultat[$array_ratis[$i]."_1"],${"decimals_".$array_ratis[$i]},",",".") . ${"percent_".$array_ratis[$i]}; ?></div></div>
						</td>
						<td style="padding-left:0px; padding-right:0px">
						</td>
						<td style="padding-left:0px; padding-right:0px">
						</td>
						<td style="padding-left:0px; padding-right:0px;background: url('img/fons_inferior2.png') 0% 0% repeat;">
						</td>
					</tr>
					<?php } ?>
					<tr style="background-color:#fff">
						<td style="text-align: left;font-size:16px;border:0px !important">M&iacute;nimos</td>
						<td colspan=2 style="text-align: center; color:#ffa101;font-size:16px; border:0px !important">Distribuci&oacute;n valores</td>
						<td style="text-align: right;font-size:16px; border:0px !important">M&aacute;ximos</td>
					</tr>
				</table>
				</div>
				 
				<div id="div_taula_posicio_mida">
				<table style="width: 850px; vertical-align: middle; table-layout:fixed;display: none; border: 1px solid #444;border-collapse: separate;" id="taula_posicio_mida">
					<tr>
					<td width="212.5px" style="text-align:center; font-size:16px; color:#444; border-bottom: 1px solid #444;">Cuartil 1</td>
						<td width="212.5px" style="text-align:center; font-size:16px; color:#444; border-bottom: 1px solid #444;">Cuartil 2</td>
						<td width="212.5px" style="text-align:center; font-size:16px; color:#444; border-bottom: 1px solid #444;">Cuartil 3</td>
						<td width="212.5px" style="text-align:center; font-size:16px; color:#444; border-bottom: 1px solid #444;">Cuartil 4</td> <!--background: url('img/fons_cap_dreta.png') top no-repeat;-->
						<!--<td width="310px" style="text-align:center; font-size:14px; color:#ffa101; font-size: 18px;	"></td>-->
					</tr>
					<?php for ($i = 0; $i<count($array_ratis); $i++) { 
						$marge = 0 + (${$array_ratis[$i]."_usuari"}/2);
						//echo $dades_resultat[$array_ratis[$i]."_1"]."...".$dades_sector[$array_ratis[$i].'_q22'] . "..." . $dades_sector[$array_ratis[$i].'_q23'] . "<br>" ;
						if (/*$dades_resultat[$array_ratis[$i]."_1"]>$dades_sector[$array_ratis[$i].'_q1'] 
							&& */$dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q11']) {
							$marge = 0;
							${"valor_" . $array_ratis[$i] . "_dades_mida"} = 5;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_mida[$array_ratis[$i].'_q11']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q12']) {
							$marge = 42.5-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_mida"} = 5;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_mida[$array_ratis[$i].'_q12']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q13']) {
							$marge = 85-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_mida"} = 10;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_mida[$array_ratis[$i].'_q13'] 
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q14']) {
							$marge = 127.5-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_mida"} = 15;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_mida[$array_ratis[$i].'_q14'] 
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q2']) {
							$marge = 170-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_mida"} = 20;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_mida[$array_ratis[$i].'_q2'] 
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q21']) {
							$marge = 212.5-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_mida"} = 25;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_mida[$array_ratis[$i].'_q21']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q22']) {
							$marge = 255-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_mida"} = 30;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_mida[$array_ratis[$i].'_q22']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q23']) {
							$marge = 297.5-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_mida"} = 35;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_mida[$array_ratis[$i].'_q23']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q24']) {
							$marge = 340-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_mida"} = 40;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_mida[$array_ratis[$i].'_q24']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q3']){ 
							$marge = 382.5-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_mida"} = 45;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_mida[$array_ratis[$i].'_q3']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q31']) {
							$marge = 425-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_mida"} = 50;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_mida[$array_ratis[$i].'_q31']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q32']) {
							$marge = 467.5-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_mida"} = 55;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_mida[$array_ratis[$i].'_q32']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q33']) {
							$marge = 510-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_mida"} = 60;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_mida[$array_ratis[$i].'_q33']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q34']) {
							$marge = 552.5-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_mida"} = 65;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_mida[$array_ratis[$i].'_q34']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q4']) {
							$marge = 595-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_mida"} = 70;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_mida[$array_ratis[$i].'_q4'] 
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q41']) {
							$marge = 637.5-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_mida"} = 75;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_mida[$array_ratis[$i].'_q41']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q42']) {
							$marge = 680-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_mida"} = 80;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_mida[$array_ratis[$i].'_q42']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q43']) {
							$marge = 722.5-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_mida"} = 85;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_mida[$array_ratis[$i].'_q43']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_mida[$array_ratis[$i].'_q44']) {
							$marge = 765-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_mida"} = 90;
						}else {
							$marge = 845-(${$array_ratis[$i]."_usuari"});
							${"valor_" . $array_ratis[$i] . "_dades_mida"} = 95;
						}
						
						if ($marge +(${$array_ratis[$i]."_usuari"}) >=850) $marge = 845-(${$array_ratis[$i]."_usuari"});
						elseif ($marge +(${$array_ratis[$i]."_usuari"}) <= (${$array_ratis[$i]."_usuari"})) $marge = 0;
	
						$fons = "fons_inferior.png";
						if ($i==count($array_ratis)-1) $fons="fons_inferior2.png";
	
	
					?>
					<tr id="tr_<?php echo $array_ratis[$i];?>_mida" class="pbox" style="display:none; height: 170px;background: url('img/fons_inferior.png') top repeat; background-position: 0% 0%">
					<!-- onclick="$('#modalHisto_<?php echo $array_ratis[$i];?>')[0].click()"-->
						<td style="padding-left:0px; padding-right:0px; text-align: left;">
							<div id="div_quartil_<?php echo $array_ratis[$i]; ?>_mida" class="<?php echo ${$array_ratis[$i]."_bollaUsuari"}; ?>2 capa_flotant2" style="margin-left:<?php echo $marge ?>px; display:inline-flex; z-index:1; width: <?php echo ${$array_ratis[$i]."_usuari"}; ?>px; height: <?php echo ${$array_ratis[$i]."_usuari"}; ?>px; cursor:pointer;" onMouseOut="hide('openHisto_<?php echo $array_ratis[$i];?>')" onMouseOver="show('openHisto_<?php echo $array_ratis[$i];?>')"><div class="<?php echo ${$array_ratis[$i]."_tooltipUsuari"} ?>" style="width: 100%; text-align: center;"><?php echo number_format($dades_resultat[$array_ratis[$i]."_1"],${"decimals_".$array_ratis[$i]},",",".") . ${"percent_".$array_ratis[$i]}; ?></div></div>
						</td>
						<td style="padding-left:0px; padding-right:0px">
						</td>
						<td style="padding-left:0px; padding-right:0px">
						</td>
						<td style="padding-left:0px; padding-right:0px;background: url('img/fons_inferior2.png') 0% 0% repeat;">
						</td>
					</tr>
					<?php } ?>
					<tr style="background-color:#fff">
						<td style="text-align: left;font-size:16px;border:0px !important">M&iacute;nimos</td>
						<td colspan=2 style="text-align: center; color:#ffa101;font-size:16px; border:0px !important">Distribuci&oacute;n valores</td>
						<td style="text-align: right;font-size:16px; border:0px !important">M&aacute;ximos</td>
					</tr>
				</table>
				</div>
				 
				<div id="div_taula_posicio_illa">
				<table style="width: 850px; vertical-align: middle; table-layout:fixed;display: none; border: 1px solid #444;border-collapse: separate;" id="taula_posicio_illa">
					<tr>
					<td width="212.5px" style="text-align:center; font-size:16px; color:#444; border-bottom: 1px solid #444;">Cuartil 1</td>
						<td width="212.5px" style="text-align:center; font-size:16px; color:#444; border-bottom: 1px solid #444;">Cuartil 2</td>
						<td width="212.5px" style="text-align:center; font-size:16px; color:#444; border-bottom: 1px solid #444;">Cuartil 3</td>
						<td width="212.5px" style="text-align:center; font-size:16px; color:#444; border-bottom: 1px solid #444;">Cuartil 4</td> <!--background: url('img/fons_cap_dreta.png') top no-repeat;-->
						<!--<td width="310px" style="text-align:center; font-size:14px; color:#ffa101; font-size: 18px;	"></td>-->
					</tr>
					<?php for ($i = 0; $i<count($array_ratis); $i++) { 
						$marge = 0 + (${$array_ratis[$i]."_usuari"}/2);
						//echo $dades_resultat[$array_ratis[$i]."_1"]."...".$dades_sector[$array_ratis[$i].'_q22'] . "..." . $dades_sector[$array_ratis[$i].'_q23'] . "<br>" ;
						if (/*$dades_resultat[$array_ratis[$i]."_1"]>$dades_sector[$array_ratis[$i].'_q1'] 
							&& */$dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q11']) {
							$marge = 0;
							${"valor_" . $array_ratis[$i]} = 5;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_illa[$array_ratis[$i].'_q11']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q12']) {
							$marge = 42.5-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_illa"} = 5;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_illa[$array_ratis[$i].'_q12']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q13']) {
							$marge = 85-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_illa"} = 10;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_illa[$array_ratis[$i].'_q13'] 
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q14']) {
							$marge = 127.5-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_illa"} = 15;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_illa[$array_ratis[$i].'_q14'] 
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q2']) {
							$marge = 170-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_illa"} = 20;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_illa[$array_ratis[$i].'_q2'] 
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q21']) {
							$marge = 212.5-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_illa"} = 25;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_illa[$array_ratis[$i].'_q21']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q22']) {
							$marge = 255-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_illa"} = 30;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_illa[$array_ratis[$i].'_q22']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q23']) {
							$marge = 297.5-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_illa"} = 35;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_illa[$array_ratis[$i].'_q23']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q24']) {
							$marge = 340-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_illa"} = 40;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_illa[$array_ratis[$i].'_q24']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q3']){ 
							$marge = 382.5-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_illa"} = 45;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_illa[$array_ratis[$i].'_q3']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q31']) {
							$marge = 425-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_illa"} = 50;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_illa[$array_ratis[$i].'_q31']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q32']) {
							$marge = 467.5-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_illa"} = 55;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_illa[$array_ratis[$i].'_q32']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q33']) {
							$marge = 510-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_illa"} = 60;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_illa[$array_ratis[$i].'_q33']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q34']) {
							$marge = 552.5-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_illa"} = 65;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_illa[$array_ratis[$i].'_q34']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q4']) {
							$marge = 595-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_illa"} = 70;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_illa[$array_ratis[$i].'_q4'] 
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q41']) {
							$marge = 637.5-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_illa"} = 75;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_illa[$array_ratis[$i].'_q41']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q42']) {
							$marge = 680-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_illa"} = 80;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_illa[$array_ratis[$i].'_q42']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q43']) {
							$marge = 722.5-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_illa"} = 85;
						}elseif ($dades_resultat[$array_ratis[$i]."_1"]>=$dades_illa[$array_ratis[$i].'_q43']
							&& $dades_resultat[$array_ratis[$i]."_1"]<$dades_illa[$array_ratis[$i].'_q44']) {
							$marge = 765-(${$array_ratis[$i]."_usuari"}/2);
							${"valor_" . $array_ratis[$i] . "_dades_illa"} = 90;
						}else {
							$marge = 845-(${$array_ratis[$i]."_usuari"});
							${"valor_" . $array_ratis[$i] . "_dades_illa"} = 95;
						}
						
						if ($marge +(${$array_ratis[$i]."_usuari"}) >=850) $marge = 845-(${$array_ratis[$i]."_usuari"});
						elseif ($marge +(${$array_ratis[$i]."_usuari"}) <= (${$array_ratis[$i]."_usuari"})) $marge = 0;
	
						$fons = "fons_inferior.png";
						if ($i==count($array_ratis)-1) $fons="fons_inferior2.png";
	
	
					?>
					<tr id="tr_<?php echo $array_ratis[$i];?>_illa" class="pbox" style="display:none; height: 170px;background: url('img/fons_inferior.png') top repeat; background-position: 0% 0%">
					<!-- onclick="$('#modalHisto_<?php echo $array_ratis[$i];?>')[0].click()"-->
						<td style="padding-left:0px; padding-right:0px; text-align: left;">
							<div id="div_quartil_<?php echo $array_ratis[$i]; ?>_illa" class="<?php echo ${$array_ratis[$i]."_bollaUsuari"}; ?>2 capa_flotant2" style="margin-left:<?php echo $marge ?>px; display:inline-flex; z-index:1; width: <?php echo ${$array_ratis[$i]."_usuari"}; ?>px; height: <?php echo ${$array_ratis[$i]."_usuari"}; ?>px; cursor:pointer;" onMouseOut="hide('openHisto_<?php echo $array_ratis[$i];?>')" onMouseOver="show('openHisto_<?php echo $array_ratis[$i];?>')"><div class="<?php echo ${$array_ratis[$i]."_tooltipUsuari"} ?>" style="width: 100%; text-align: center;"><?php echo number_format($dades_resultat[$array_ratis[$i]."_1"],${"decimals_".$array_ratis[$i]},",",".") . ${"percent_".$array_ratis[$i]}; ?></div></div>
						</td>
						<td style="padding-left:0px; padding-right:0px">
						</td>
						<td style="padding-left:0px; padding-right:0px">
						</td>
						<td style="padding-left:0px; padding-right:0px;background: url('img/fons_inferior2.png') 0% 0% repeat;">
						</td>
					</tr>
					<?php } ?>
					<tr style="background-color:#fff">
						<td style="text-align: left;font-size:16px;border:0px !important">M&iacute;nimos</td>
						<td colspan=2 style="text-align: center; color:#ffa101;font-size:16px; border:0px !important">Distribuci&oacute;n valores</td>
						<td style="text-align: right;font-size:16px; border:0px !important">M&aacute;ximos</td>
					</tr>
				</table>
				</div>
				 
				<div style="width: 100%; margin-top: -50px; text-align: right;">
				<?php if ($conjunt==0) { ?>
						<a href="#" style="text-decoration:none; text-transform:inherit;" onClick="document.location.href='formulari3_2023.php?r=1&usjml=<?php echo $usu_joomla; ?>&conjunt=<?php echo $conjunt; ?>';" id="tornar_enrera" class="btn">Recuperar el formulario</a>
					<?php }else{ ?>
						<a href="#" style="text-decoration:none; text-transform:inherit;" onClick="document.location.href='formulari_conjunt_2023.php?r=1&usjml=<?php echo $usu_joomla; ?>';" id="tornar_enrera" class="btn">Recuperar el formulario</a>
					<?php } ?>
					<a href="#" id="save_img" style="text-decoration:none; text-transform:inherit;" class="btn">Descargar PDF</a>
					<canvas id="canvas" style="display:none;"></canvas>
				</div>
				 
				 <?php if ($conjunt==1) { ?>
					 <hr style="margin-left: 225px;margin-bottom: 10px;width: 860px; margin-top: 30px;">
				 	<span style="margin-left: 225px;font-size: 14px;">Accede a los resultados:</span>
						<table style="text-align: center; color:#ffa101; width: 60%; margin-left: 325px; margin-top: 10px;">
							<tr>
								<td style="text-align: center; width: 33%;">
									<a href="#" id="boto_calc1" class="boto_taronja icona1" style="width: 45px; height: 45px; margin-left: 40%;" onclick="document.location.href = 'resultats_2023.php?id_form=<?php echo $formulari; ?>&conjunt=<?php echo $conjunt; ?>&usjml=<?php echo $usu_joomla; ?>'"></a>
								</td>
								<td style="text-align: center; width: 33%;">
									<a href="#" id="boto_calc2" class="boto_taronja icona2" style="width: 45px; height: 45px; margin-left: 40%;" onclick="document.location.href='resultats2_2023.php?id_form=<?php echo $formulari; ?>&conjunt=<?php echo $conjunt; ?>&usjml=<?php echo $usu_joomla; ?>'"></a>
								</td>
								<td style="text-align: center; width: 33%;">
									<a href="#" id="boto_calc3" class="boto_taronja icona3" style="width: 45px; height: 45px; margin-left: 40%;" onClick="document.location.href='resultats3_2023.php?id_form=<?php echo $formulari; ?>&conjunt=<?php echo $conjunt; ?>&usjml=<?php echo $usu_joomla; ?>'"></a>
								</td>
							</tr>
							<tr>
								<td>POSICIONADOR <br/>DE RENTABILIDAD</td>
								<td>CALCULADORA <br/>DE PRODUCTIVIDAD</td>
								<td>MARCADOR DE <br/>EQUILIBRIO FINANCIERO</td>
							</tr>
						</table>
				 <?php } ?>

	
	  <!--<button id="convert">Convert</button>-->
			</section>
			<?php for ($i = 0; $i < count($array_ratis); $i++) { 
					for ($j = 0; $j < count($array_parametres); $j++){
			?>
			<div id="container2_<?php echo $array_ratis[$i]; ?>_<?php echo $array_parametres[$j]; ?>" style="background-color:#fff; display: block;position: absolute; opacity: 0.0;"></div>
			<!-- modalPopups gràfics temporals -->
			<a href="#openModal_<?php echo $i; ?>_<?php echo $j; ?>" id="modal_<?php echo $i; ?>_<?php echo $j; ?>" style="display:none;"><?php echo $array_ratis[$i]?></a> 
			<div id="openModal_<?php echo $i; ?>_<?php echo $j; ?>" class="modalDialog">
				<div style="width:670px; background-color:#fff; border: 1px solid #444;"><a href="#close" title="Close" class="close">X</a>
					<center>
						<p style="color:#ffa101; font-weight:bold; padding:5px; margin-bottom:10px; font-size: 16px;">
							 <br/><?php echo $array_tratis[$i]; ?>
						</p>
					</center>
					<div id="container_<?php echo $array_ratis[$i]; ?>_<?php echo $array_parametres[$j]; ?>" style="background-color:#fff;"></div>
				</div>
			</div>
			<?php	
					} 
			?>
			
			<!-- modalPopUps amb explicació posició histograma-->
			<!--<a href="#openHisto_<?php echo $array_ratis[$i]; ?>" id="modalHisto_<?php echo $array_ratis[$i]; ?>" style="display:none;"><?php echo $array_ratis[$i]?></a> -->
			
			<div id="openHisto_<?php echo $array_ratis[$i]; ?>" class="info">
				<!--<div style="width:400px"><a href="#close" title="Close" class="close2">X</a>-->
					<center>
						<p style="color:#ffa101; padding:5px; margin-bottom:10px; font-size: 16px; font-weight:bold;">
							 <br/><?php echo $array_tratis[$i]; ?>
						</p>
					</center>
					<p style="width: 100%; /*border-bottom:1px solid #444;*/ margin-bottom:10px; padding:10px;padding-bottom:10px; padding-top:5px;">Anotas un valor <?php if ($dades_resultat[$array_ratis[$i]."_1"]<${$histograma}[$array_ratis[$i]."_q11"]) echo "inferior "; else echo "superior "; ?> al <?php echo (${"valor_" . $array_ratis[$i]."_".$histograma}<5 ? ${"valor_" . $array_ratis[$i]."_".$histograma}=5 : number_format(${"valor_" . $array_ratis[$i]."_".$histograma},0,',','.')); ?>% de las unidades <?php echo $text_histograma; ?></p>
					<!--<div style=" padding-left:10px; margin-top:0px;">
						<span style="color:#ffa101">Valores de referencia:</span>
							<p style="padding-left: 0px; margin-bottom:3px;">
								<span style="color:#ffa101">• </span><span style="color:<?php if ($dades_resultat[$array_ratis[$i]."_1"]<${$histograma}[$array_ratis[$i]."_q2"]) echo "#ffa101"; else echo "#444"; ?>">Cuartil 1:
								<?php echo " < " . number_format(${$histograma}[$array_ratis[$i]."_q2"],${"decimals_".$array_ratis[$i]},',','.') . ${"percent_".$array_ratis[$i]};  ?>
								</span>
							</p>
							<p style="padding-left: 0px; margin-bottom:3px;">
								<span style="color:#ffa101">• </span><span style="color:<?php if ($dades_resultat[$array_ratis[$i]."_1"]>=${$histograma}[$array_ratis[$i]."_q2"] && $dades_resultat[$array_ratis[$i]."_1"]<${$histograma}[$array_ratis[$i]."_q3"]) echo "#ffa101"; else echo "#444"; ?>">Cuartil 2:
								<?php echo " ".number_format(${$histograma}[$array_ratis[$i]."_q2"],${"decimals_".$array_ratis[$i]},',','.').${"percent_".$array_ratis[$i]}. " - " .number_format(${$histograma}[$array_ratis[$i]."_q3"],${"decimals_".$array_ratis[$i]},',','.') . ${"percent_".$array_ratis[$i]};  ?>
								</span>
							</p>
							<p style="padding-left: 0px; margin-bottom:3px;">
								<span style="color:#ffa101">• </span><span style="color:<?php if ($dades_resultat[$array_ratis[$i]."_1"]>=${$histograma}[$array_ratis[$i]."_q3"] && $dades_resultat[$array_ratis[$i]."_1"]<${$histograma}[$array_ratis[$i]."_q4"]) echo "#ffa101"; else echo "#444"; ?>">Cuartil 3:
								<?php echo " ". number_format(${$histograma}[$array_ratis[$i]."_q3"],${"decimals_".$array_ratis[$i]},',','.').${"percent_".$array_ratis[$i]} . " - ".number_format(${$histograma}[$array_ratis[$i]."_q4"],${"decimals_".$array_ratis[$i]},',','.') . ${"percent_".$array_ratis[$i]};  ?>
								</span>
							</p>
							<p style="padding-left: 0px; margin-bottom:3px;">
								<span style="color:#ffa101">• </span><span style="color:<?php if ($dades_resultat[$array_ratis[$i]."_1"]>=${$histograma}[$array_ratis[$i]."_q4"]) echo "#ffa101"; else echo "#444"; ?>">Cuartil 4:
								<?php echo " > " . number_format(${$histograma}[$array_ratis[$i]."_q4"],${"decimals_".$array_ratis[$i]},',','.') . ${"percent_".$array_ratis[$i]};  ?>
								</span>
							</p>
					</div>-->
				</div>

			<?php	} ?>
			
			<a href="#openModal_sense" id="modal_sense" style="display:none;">sense</a> 
			<div id="openModal_sense" class="modalDialog2">
				<div style="width:400px;"><a href="#close" title="Close" class="close">X</a>
					<center>
						<p style="color:#ffa101; font-weight:bold; background:#fff; padding:5px; margin-bottom:10px; font-size: 16px;">
							 <br/>Evolución temporal
						</p>
					</center>
					<div style="padding:10px; font-size: 13px;">Para visualizar la evolución temporal de los resultados es necesario introducir a trav&eacute;s del formulario informaci&oacute;n relativa a m&aacute;s de un ejercicio contable.</div>
				</div>
			</div>   
		</body>
		
	</html>