<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Estructura - i|empresa</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<link rel="stylesheet" type="text/css" href="css/global.css">
<link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" />

<script type="text/javascript" src="js/common.js"></script>
<script type="text/javascript" src="js/DropDown.js"></script>
<script type="text/javascript" src="js/fileit.js"></script>
<script type="text/javascript" src="js/tooltip.js"></script>
<script type="text/javascript" src="lib/jquery.js"></script>
<script type="text/javascript" src="lib/d3.min.js"></script>
<script type="text/javascript" src="lib/d3.geom.min.js"></script>
<script type="text/javascript" src="lib/d3.layout.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/d3/3.5.6/d3.min.js" charset="utf-8"></script>
<script type="text/JavaScript">
		
		var variacio_url='no';

		function variacio(urlVariable){ 
    		variacio_url=urlVariable;
			 $("#nytg-nav-discretionary").load("estructura_2022.php?"+urlVariable);
		}

		function addCommas(n){
			var rx=  /(\d+)(\d{3})/;
			return String(n).replace(/^\d+/, function(w){
				while(rx.test(w)){
					w= w.replace(rx, '$1,$2');
				}
				return w;
			});
		}

<?php if(empty($_GET['ocupacio'])){

		$ocupacio = 'no';
		
	   }else{
	   
	   	$ocupacio = $_GET['ocupacio'];
		
	   };?>
<?php if(empty($_GET['bolla'])){

		$bolla = '';
		$id_bolla='';
		
	   }else{
	   
	   	$bolla = $_GET['bolla'];
		$id_bolla =$_GET['id_bolla'];
		
	   };?>
<?php if(empty($_GET['fitxa'])){

		$fitxa = '';
		
	   }else{
	   
	   	$fitxa = $_GET['fitxa'];
		
	   };?>
	
        var static_kw = "";
        var dynamic_kw = "";
        var nyt_google_contents = dynamic_kw + static_kw;
        var nyt_google_ad_channel = "us_politics";
    </script>
    <script type="text/javascript">
	function show(id) {
				document.getElementById(id).style.visibility = "visible";
			  }
	function hide(id) {
				document.getElementById(id).style.visibility = "hidden";
			  }
			  
	$(document).ready(function(){
      $(document).mousemove(function(e){
            var y = e.pageY-300;
            var x = e.pageX+50;
            $('.info').css('top', y).css('left', x);
			
      });
    });
		

</script>
    
    <style type="text/css">
	.d3-tip.n:after {
  margin: -1px 0 0 0;
  top: 100%;
  left: 0;
}

.info { 

padding: 10px;
	padding-bottom: 5px;
font-size: 13px;
font-weight: normal;
font-family: Inter,Arial,sans-serif;
font-style: normal;
text-decoration: inherit;
line-height: 1.6em;
visibility:hidden;  
position: absolute; 
left:670px;
background-color:#fff; 
z-index:999;
width:230px;
box-shadow: 0px 0px 4px 4px #ccc;


}
table{
  border-spacing:0px;
}


.modalDialog {
    position: fixed;
    font-family: Inter,Arial,sans-serif;
    top: 0px;
    right: 0;
    bottom: 0;
	width:100%;
	height:2500px;
    background: rgba(255, 255, 255, 1);
    z-index: 99999;
    opacity:0;
    -webkit-transition: opacity 400ms ease-in;
    -moz-transition: opacity 400ms ease-in;
    transition: opacity 400ms ease-in;
    pointer-events: none;
    box-shadow: 0px 0px 4px 4px #ccc;
}
.modalDialog:target {
    opacity:1;
    pointer-events: auto;
}
.modalDialog > div {
    width: 400px;
    position: relative;
    margin: 25% auto;
    padding: 5px 20px 13px 20px;
    border-radius: 0px;
    background: #fff;
	border:0px solid #ccc;
    background: -moz-linear-gradient(#fff, #fff);
    background: -webkit-linear-gradient(#fff, #fff);
    background: -o-linear-gradient(#fff, #fff);
}
.close {
    background: #fff;
    color: #444;
    line-height: 25px;
	border:1px solid #ccc;
    position: absolute;
    right: 10px;
    text-align: center;
    top: 0px;
    width: 24px;
    text-decoration: none;
    font-weight: bold;
    -webkit-border-radius: 12px;
    -moz-border-radius: 12px;
    border-radius: 12px;
	font-size:12px;
   
}
.close:hover {
    background: #ffa101;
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
a {
  color:#fff;
  text-decoration:none;
}
  
a:hover{
  text-decoration:underline;

}

.enllas{

  color:#fff;

}



/*CHART MULTILINE*/
.axis path, .axis line {
    fill: none;
    shape-rendering: crispedges;
    stroke: #fff;
}
.grid .tick {
    stroke: grey;
	stroke-width: 1px;
    opacity: 0.5 !important;
}
.bar rect {
        fill: #fff;
    }

    .bar text.value {
        fill: black;
    }
    circle {
    fill: white;
    stroke: #ed1e79; 
    stroke-width: 0;
}
.tooltip {
    
    border: 0px solid #444;
    border-radius: 2px;
    color: #444;
	font-size:12px;
	font-family: Inter,Arial,sans-serif;
    height: auto;
    padding: 5px;
    pointer-events: none;
    position: absolute;
    text-align: center;
    width: 60px;
	margin-top:-130px;
	margin-left:-80px;
	z-index:1100;
}
input:focus {
  outline: none;
}
#cap_fitxa{
			width: 1170px; 
			padding: 5px;
			font-size: 20px !important;
			/*font-weight: lighter;*/
			font-family: Inter,Arial,sans-serif;
			border-bottom: 1px solid #ccc;
			color:#ffa101;
			/*margin-bottom: 30px;*/
		}
		
		.mi_segmento{
			width: 10px;
			height: 10px;
			background: white;
			border: 3px solid red;
			border-radius: 50%;
			margin-left: 8px;
		}

	</style>
    


</head>
<body id="interactiveABC">
<div id="cap_fitxa" style="display: <?php if ($fitxa==1) echo "block"; else echo "none"; ?>">
	<table style="width: 100%; vertical-align: middle;">
		<tr>
			<td style="width: 40px;"><img src="//www.impulsabalears.org/images/icones_30_30/i_empresa.png"/></td>
			<td>i|empresa</td>
			<td style="text-align: left;align-self: "><span style="float:right; color:#444; font-size: 16px;">Accede al contenido completo <a href="//www.impulsabalears.org/index.php/recursos/i-herramientas/i-empresa/estructura" style="color: #ffa101; text-decoration: none;" target="_blank">aquí</a></span></td>
		</tr>
	</table>
</div>
<div class="info" id="bolla_fitxa" style="margin-top:250px; margin-left:200px">
	<table style=" width:100%">
		<tr>
			<td colspan="2" style="color:#444; font-weight:bold; text-align:center; font-size:14px; padding:4px;">Tramo: <span id="tram_fitxa"></span></td>
		</tr>
		<tr>
			<td colspan="2" style="color:#444; font-weight:bold; text-align:center; font-size:14px; padding:4px;">Sector: <span id="sector_fitxa"></span></td>
		</tr>
		<tr>
			<td style=" background:#fff;  color:#ffa101; padding:4px; text-align:left; border-bottom:1px solid #444;">Empresas:</td>
			<td style=" background:#fff; color:#444; padding:4px; text-align:right; border-bottom:1px solid #444;" id="empreses_fitxa"></td>
		</tr>
		<tr>
			<td style=" background:#fff;  color:#ffa101; padding:4px; text-align:left; border-bottom:1px solid #444;"><b>% Tejido total</b></td>
			<td style=" background:#fff; color:#444; padding:4px; text-align:right; border-bottom:1px solid #444;" id="teixit_fitxa"></td>
		</tr>
		<tr>
			<td style=" background:#fff;  color:#ffa101; padding:4px; text-align:left; border-bottom:1px solid #444;"><b>% Sector</b></td>
			<td style=" background:#fff; color:#444; padding:4px; text-align:right; border-bottom:1px solid #444;" id="psector_fitxa"></td>
		</tr>
		<tr>
			<td style=" background:#fff;  color:#ffa101; padding:4px; text-align:left;"><b>% Tramo</b></td>
			<td style=" background:#fff; color:#444; padding:4px; text-align:right;" id="ptram_fitxa"></td>
		</tr>
	</table>
</div>

<div class="info" id="GRAN-EMPRESA-TEJIDO" style="margin-top:300px; margin-left:200px">
	<?php echo '<table style=" width:100%"><tr><td colspan="2" style="color:#444; font-weight:bold; text-align:center; font-size:14px; padding:4px;">Tramo: GRAN-EMPRESA</td></tr>
     
     <tr><td style=" background:#fff;  color:#ffa101; padding:4px; text-align:left; border-bottom:1px solid #444;">Empresas:</td><td style=" background:#fff; color:#444; padding:4px; text-align:right; border-bottom:1px solid #444;">92</td></tr>
	 <tr><td style=" background:#fff;  color:#ffa101; padding:4px; text-align:left; ">% var. 20/11</td><td style=" background:#fff; color:#444; padding:4px; text-align:right;">67,3%</td></tr>';
	 
	 //echo '<tr><td style=" background:#fff;  color:#ffffff; background:#ffa101;  padding:4px; text-align:left; border-bottom:0px solid #ffa101;" colspan="2"><a href="#openModal0">Vols revisar l\'evoluci&oacute; temporal d\'aquest tram del teixit empresarial?</a></td></tr>';
	 
     echo'</table>'; 
	 ?>
 </div>
 
 <div class="info" id="MEDIANA-EMPRESA-TEJIDO" style="margin-top:300px; margin-left:200px">
	<?php echo '<table style=" width:100%"><tr><td colspan="2" style="color:#444; font-weight:bold; text-align:center; font-size:14px; padding:4px;">Tramo: MEDIANA-EMPRESA</td></tr>
     
     <tr><td style=" background:#fff;  color:#ffa101; padding:4px; text-align:left; border-bottom:1px solid #444;">Empresas:</td><td style=" background:#fff; color:#444; padding:4px; text-align:right; border-bottom:1px solid #444;">486</td></tr>
	 <tr><td style=" background:#fff;  color:#ffa101; padding:4px; text-align:left; ">% var. 20/11</td><td style=" background:#fff; color:#444; padding:4px; text-align:right; ">8,7%</td></tr>';
	 
	 //echo '<tr><td style=" background:#fff;  color:#ffffff; background:#ffa101;  padding:4px; tex<strong></strong>t-align:left; border-bottom:0px solid #ffa101;" colspan="2"><a href="#openModal1">Vols revisar l\'evoluci&oacute; temporal d\'aquest tram del teixit empresarial?</a></td></tr>';
	 
     echo '</table>'; 
	 ?>
 </div>
 
 <div class="info" id="PEQUENA-EMPRESA-TEJIDO" style="margin-top:300px; margin-left:200px">
	<?php echo '<table style=" width:100%"><tr><td colspan="2" style="color:#444; font-weight:bold; text-align:center; font-size:14px; padding:4px;">Tramo: PEQUEÑA-EMPRESA</td></tr>
     
     <tr><td style=" background:#fff;  color:#ffa101; padding:4px; text-align:left; border-bottom:1px solid #444;">Empresas:</td><td style=" background:#fff; color:#444; padding:4px; text-align:right; border-bottom:1px solid #444;">3.454</td></tr>
	 <tr><td style=" background:#fff;  color:#ffa101; padding:4px; text-align:left;">% var. 20/11</td><td style=" background:#fff; color:#444; padding:4px; text-align:right;">6,4%</td></tr>';
	 
	 //echo '<tr><td style=" background:#fff;  color:#ffffff; background:#ffa101;  padding:4px; text-align:left; border-bottom:0px solid #ffa101;" colspan="2"><a href="#openModal2">Vols revisar l\'evoluci&oacute; temporal d\'aquest tram del teixit empresarial?</a></td></tr>';
	 
     echo '</table>'; 
	 ?>
 </div>
 
 <div class="info" id="MICROEMPRESA-TEJIDO" style="margin-top:300px; margin-left:200px">
	<?php echo '<table style=" width:100%"><tr><td colspan="2" style="color:#444; font-weight:bold; text-align:center; font-size:14px; padding:4px;">Tramo: MICROEMPRESA</td></tr>
     
     <tr><td style=" background:#fff;  color:#ffa101; padding:4px; text-align:left; border-bottom:1px solid #444;">Empresas:</td><td style=" background:#fff; color:#444; padding:4px; text-align:right; border-bottom:1px solid #444;">94.088</td></tr>
	 <tr><td style=" background:#fff;  color:#ffa101; padding:4px; text-align:left;">% var. 20/11</td><td style=" background:#fff; color:#444; padding:4px; text-align:right;">12,4%</td></tr>';
	 
	// echo '<tr><td style=" background:#fff;  color:#ffffff; background:#ffa101;  padding:4px; text-align:left; border-bottom:0px solid #ffa101;" colspan="2"><a href="#openModal3">Vols revisar l\'evoluci&oacute; temporal d\'aquest tram del teixit empresarial?</a></td></tr>';
	 
     echo'</table>'; 
	 ?>
 </div>
 
 <!--EMPLEO-->  
 
 <div class="info" id="GRAN-EMPRESA-EMPLEO" style="margin-top:300px; margin-left:200px">
	<?php echo '<table style=" width:100%"><tr><td colspan="2" style="color:#444; font-weight:bold; text-align:center; font-size:14px; padding:4px;">Tramo: GRAN-EMPRESA</td></tr>
     
     <tr><td style=" background:#fff;  color:#ffa101; padding:4px; text-align:left; border-bottom:1px solid #444;">Ocupados</td><td style=" background:#fff; color:#444; padding:4px; text-align:right; border-bottom:1px solid #444;">86.261</td></tr>
	 <tr><td style=" background:#fff;  color:#ffa101; padding:4px; text-align:left;">% var. 20/11</td><td style=" background:#fff; color:#444; padding:4px; text-align:right;">21,3%</td></tr>';
	 
	 //echo '<tr><td style=" background:#fff;  color:#ffffff; background:#ffa101;  padding:4px; text-align:left; border-bottom:0px solid #ffa101;" colspan="2"><a href="#openModal4">&iquest;Deseas revisar la evolución temporal de este tramo del tejido empresarial?</a></td></tr>';
	 
     echo '</table>'; 
	 ?>
 </div>
 
 <div class="info" id="MEDIANA-EMPRESA-EMPLEO" style="margin-top:300px; margin-left:200px">
	<?php echo '<table style=" width:100%"><tr><td colspan="2" style="color:#444; font-weight:bold; text-align:center; font-size:14px; padding:4px;">Tramo: MEDIANA-EMPRESA</td></tr>
     
     <tr><td style=" background:#fff;  color:#ffa101; padding:4px; text-align:left; border-bottom:1px solid #444;">Ocupados</td><td style=" background:#fff; color:#444; padding:4px; text-align:right; border-bottom:1px solid #444;">84.588</td></tr>
	 <tr><td style=" background:#fff;  color:#ffa101; padding:4px; text-align:left;">% var. 20/11</td><td style=" background:#fff; color:#444; padding:4px; text-align:right;">19,9%</td></tr>';
	 
	 //echo '<tr><td style=" background:#fff;  color:#ffffff; background:#ffa101;  padding:4px; text-align:left; border-bottom:0px solid #ffa101;" colspan="2"><a href="#openModal5">&iquest;Deseas revisar la evolución temporal de este tramo del tejido empresarial?</a></td></tr>';
	 
     echo '</table>'; 
	 ?>
 </div>
 
 <div class="info" id="PEQUENA-EMPRESA-EMPLEO" style="margin-top:300px; margin-left:200px">
	<?php echo '<table style=" width:100%"><tr><td colspan="2" style="color:#444; font-weight:bold; text-align:center; font-size:14px; padding:4px;">Tramo: PEQUE&Ntilde;A-EMPRESA</td></tr>
     
     <tr><td style=" background:#fff;  color:#ffa101; padding:4px; text-align:left; border-bottom:1px solid #444;">Ocupados</td><td style=" background:#fff; color:#444; padding:4px; text-align:right; border-bottom:1px solid #444;">115.229</td></tr>
	 <tr><td style=" background:#fff;  color:#ffa101; padding:4px; text-align:left;">% var. 20/11</td><td style=" background:#fff; color:#444; padding:4px; text-align:right;">17,2%</td></tr>';
	 
	// echo '<tr><td style=" background:#fff;  color:#ffffff; background:#ffa101;  padding:4px; text-align:left; border-bottom:0px solid #ffa101;" colspan="2"><a href="#openModal6">&iquest;Deseas revisar la evolución temporal de este tramo del tejido empresarial?</a></td></tr>';
	 
     echo '</table>'; 
	 ?>
 </div>
 
 <div class="info" id="MICROEMPRESA-EMPLEO" style="margin-top:300px; margin-left:200px">
	<?php echo '<table style=" width:100%"><tr><td colspan="2" style="color:#444; font-weight:bold; text-align:center; font-size:14px; padding:4px;">Tramo: MICROEMPRESA</td></tr>
     
     <tr><td style=" background:#fff;  color:#ffa101; padding:4px; text-align:left; border-bottom:1px solid #444;">Ocupados</td><td style=" background:#fff; color:#444; padding:4px; text-align:right; border-bottom:1px solid #444;">135.506</td></tr>
	 <tr><td style=" background:#fff;  color:#ffa101; padding:4px; text-align:left;">% var. 20/11</td><td style=" background:#fff; color:#444; padding:4px; text-align:right;">3,5%</td></tr>';
	 
	 //echo '<tr><td style=" background:#fff;  color:#ffffff; background:#ffa101;  padding:4px; text-align:left; border-bottom:0px solid #ffa101;" colspan="2"><a href="#openModal7">&iquest;Deseas revisar la evolución temporal de este tramo del tejido empresarial?</a></td></tr>';
	 echo '
     </table>'; 
	 ?>
 </div>

<?php 

	echo '<div id="openModal0" class="modalDialog">';
	
	echo '<div style="width:765px; z-index:1000; position:relative;top:-130px;"><a href="#close" title="Close" class="close">X</a><center><p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; ">GRAN-EMPRESA</p></center></div>';
	
	
	echo '<div id="multiline0" style=" position:relative; left:-200px; top:-450px"></div>';
	
	echo '</div>';
	
	
	echo '<div id="openModal1" class="modalDialog">';
	
	echo '<div style="width:765px; z-index:1000; position:relative;top:-130px;"><a href="#close" title="Close" class="close">X</a><center><p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; ">MEDIANA-EMPRESA</p></center></div>';
	
	
	echo '<div id="multiline1" style=" position:relative; left:-200px; top:-450px"></div>';
	
	echo '</div>';
	
	echo '<div id="openModal2" class="modalDialog">';
	
	echo '<div style="width:765px; z-index:1000; position:relative;top:-130px;"><a href="#close" title="Close" class="close">X</a><center><p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; ">PEQUE&Ntilde;A-EMPRESA</p></center></div>';
	
	
	echo '<div id="multiline2" style=" position:relative; left:-200px; top:-450px"></div>';
	
	echo '</div>';
	
	echo '<div id="openModal3" class="modalDialog">';
	
	echo '<div style="width:765px; z-index:1000; position:relative;top:-130px;"><a href="#close" title="Close" class="close">X</a><center><p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; ">MICROEMPRESA</p></center></div>';
	
	
	echo '<div id="multiline3" style=" position:relative; left:-200px; top:-450px"></div>';
	
	echo '</div>';
		
		?>
<div id="interactiveFreeFormMain">
<link rel="stylesheet" type="text/css" href="css/base.css">
<link rel="stylesheet" type="text/css" href="css/overlays.css">
<link rel="stylesheet" type="text/css" href="css/color_key.css">
<div class="nytg">
<![if !IE]><div id="nytg-chartFrame"><![endif]>
<div id="nytg-chart">
<div class="nytg-navBar">
<div id="nytg-search" style="display:none;"></div>
<ul class="nytg-navigation clearfix" <?php if ($fitxa==1) echo 'style="display:none;"'; ?>>
<?php if($ocupacio=='no'){?>
<li id="nytg-nav-all" <?php if($ocupacio=='ok'){echo 'onClick="javascript:window.location.href=\'estructura_2022.php?ocupacio=no\'"';}else{ echo 'onClick="javascript:variacio(\'no\')"';}; ?>>Tejido</li>
<li id="nytg-nav-mandatory" onClick="javascript:variacio('no')">Composici&oacute;n</li>
<li id="nytg-nav-discretionary" onClick="javascript:variacio('ok')">Variaci&oacute;n</li>
<li id="nytg-nav-mandatory2" <?php if($ocupacio=='no'){echo 'onClick="javascript:window.location.href=\'estructura_2022.php?ocupacio=ok\'"';}; ?>>Empleo</li>
<?php }else{ ?>
<li id="nytg-nav-mandatory2" <?php if($ocupacio=='no'){echo 'onClick="javascript:window.location.href=\'estructura_2022.php?ocupacio=ok\'"';}else{ echo 'onClick="javascript:variacio(\'no\')"';}; ?>>Empleo</li>
<li id="nytg-nav-mandatory" onClick="javascript:variacio('no')">Composici&oacute;n</li>
<li id="nytg-nav-discretionary" onClick="javascript:variacio('ok')">Variaci&oacute;n</li>
<li id="nytg-nav-all" <?php if($ocupacio=='ok'){echo 'onClick="javascript:window.location.href=\'estructura_2022.php?ocupacio=no\'"';}; ?>>Tejido</li>

<?php } ?>

<!--<li id="nytg-nav-deparment">Altres</li>-->
<!--<li id="nytg-nav-comparison">Historical</li> -->
</ul>
</div>
<div id="nytg-tooltip">
<div id="nytg-tooltipContainer" style="background:#ffffff;">
<div class="nytg-department"></div>
<div class="nytg-rule"></div>
<div class="nytg-name"></div>
<div class="nytg-discretion"></div>
<div class="nytg-valuesContainer">
<span class="nytg-value"></span>
<span class="nytg-change"></span>
</div>
<div class="nytg-chart"></div>
<div class="nytg-tail"></div>
</div>
</div>
<div id="nytg-overlays">
<div class="nytg-overlay" id="nytg-totalOverlay" >
<div class="nytg-overview">
<h5>98.120 unidades empresariales</h5>
<p><b>236 segmentos</b><br> (por tama&ntilde;o y sector)</p>
<br>
<!--<svg id="nytg-deficitCircle"></svg>-->
</div>
<!--<div class="nytg-aside">
<p>Hay 227 sectores representados.</p>
</div>-->
<!--<div class="nytg-increasesLabel">
<span>Largest Increases</span>
</div>
<div class="nytg-decreasesLabel">
<span>Largest Cuts</span>
</div>-->
<div id="nytg-colorKey">
<p><b>Escala:</b></p>
<div id="nytg-sizeKey">
<div style="left:52px;top:10px;width:20px;" class="nytg-circleKeyLabel"><span style="left:25px;font-size: 13px; width: 120px;">1.000 empresas</span></div>
<div style="left:32px;top:42px;" class="nytg-circleKeyLabel"><span style="font-size: 13px; width: 120px;">100 empresas</span></div>
<div style="left:32px;top:57px;" class="nytg-circleKeyLabel" ><span style="font-size: 13px; width: 120px;">10 empresas</span></div>
<svg id="nytg-scaleKey"></svg>
</div>
<p><b>Tramos:</b></p>
<ul class="nytg-colorSwatches">
<li class="change-decrease3"></li><span style="font-size: 13px;">&nbsp;&nbsp;&nbsp;Microempresa</span>
</ul>
<br>
<ul class="nytg-colorSwatches">
<li class="change-decrease2"></li><span style="font-size: 13px;">&nbsp;&nbsp;&nbsp;Peque&ntilde;a-empresa</span>
</ul>
<br>
<ul class="nytg-colorSwatches">
<li class="change-decrease1"></li><span style="font-size: 13px;">&nbsp;&nbsp;&nbsp;Mediana-empresa</span>
</ul>
<br>
<ul class="nytg-colorSwatches">
<li class="change-increase3"></li><span style="font-size: 13px;">&nbsp;&nbsp;&nbsp;Gran-empresa</span>
</ul>
<?php if ($fitxa==1 && $id_bolla!=0) { ?>
<br>
<ul class="nytg-colorSwatches">
<li><div class="mi_segmento"></div></li><span style="font-size: 13px;">&nbsp;&nbsp;&nbsp;Segmento de referencia</span>
</ul>
<?php } ?>
</div>
</div>

<div class="nytg-overlay" id="nytg-totalOverlay2" >
<div class="nytg-overview">
<h5>421.584 ocupados</h5>
<p><b>231 segmentos</b><br> (por tama&ntilde;o y sector)</p>
<br>
<!--<svg id="nytg-deficitCircle"></svg>-->
</div>
<!--<div class="nytg-aside">
<p>Hay 227 sectores representados.</p>
</div>-->
<!--<div class="nytg-increasesLabel">
<span>Largest Increases</span>
</div>
<div class="nytg-decreasesLabel">
<span>Largest Cuts</span>
</div>-->
<div id="nytg-colorKey">
<p><b>Escala:</b></p>
<div id="nytg-sizeKey">
<div style="left:52px;top:10px;width:20px;" class="nytg-circleKeyLabel"><span style="left:25px;font-size: 13px; width: 120px;">5.000 ocupados</span></div>
<div style="left:32px;top:42px;" class="nytg-circleKeyLabel"><span style="font-size: 13px; width: 120px;">500 ocupados</span></div>
<div style="left:32px;top:57px;" class="nytg-circleKeyLabel"><span style="font-size: 13px; width: 120px;">50 ocupados</span></div>
<svg id="nytg-scaleKey2"></svg>
</div>
<p><b>Tramos:</b></p>
<ul class="nytg-colorSwatches">
<li class="change-decrease3"></li><span style="font-size: 13px;">&nbsp;&nbsp;&nbsp;Microempresa</span>
</ul>
<br>
<ul class="nytg-colorSwatches">
<li class="change-decrease2"></li><span style="font-size: 13px;">&nbsp;&nbsp;&nbsp;Peque&ntilde;a-empresa</span>
</ul>
<br>
<ul class="nytg-colorSwatches">
<li class="change-decrease1"></li><span style="font-size: 13px;">&nbsp;&nbsp;&nbsp;Mediana-empresa</span>
</ul>
<br>
<ul class="nytg-colorSwatches">
<li class="change-increase3"></li><span style="font-size: 13px;">&nbsp;&nbsp;&nbsp;Gran-empresa</span>
</ul>

</div>
</div>


<div class="nytg-overlay" id="nytg-mandatoryOverlay" >
<!--<div style="width:1000px; height:700px; background-color:@transparent"></div>-->
<div class="nytg-mandatoryExplainer">
</div>
<div class="nytg-mandatoryAside">

<?php if($ocupacio=='no'){ ?>
<h5>GRAN-EMPRESA</h5>
<p><strong style="font-size:16px;padding-bottom:4px;display:block;">92 unidades </strong></p>
<p style="font-size:14px">0,1% del tejido empresarial</p>
</div>

<div style="position:absolute; left:30px; top:400px; width:130px">
<h5>PEQUE&Ntilde;A-EMPRESA</h5>
<p><strong style="font-size:16px;padding-bottom:4px;display:block;">3.454 unidades</strong></p>
<p style="font-size:14px">3,5% del tejido empresarial</p>
</div>

<div style="position:absolute; left:850px; top:400px; width:130px">
<h5>MICROEMPRESA</h5>
<p><strong style="font-size:16px;padding-bottom:4px;display:block;">94.088 unidades </strong></p>
<p style="font-size:14px">95,9% del tejido empresarial</p>
</div>

<div class="nytg-discretionaryExplainer">
</div>
<div style="position:absolute; left:850px; top:120px; width:130px">
<h5>MEDIANA-EMPRESA</h5>
<p><strong style="font-size:16px;padding-bottom:4px;display:block;">486 unidades</strong></p>
<p style="font-size:14px">0,5% del tejido empresarial</p>
</div>
<?php }else{ ?>
<h5>GRAN-EMPRESA</h5>
<p><strong style="font-size:16px;padding-bottom:4px;display:block;">86.261 ocupados </strong></p>
<p style="font-size:14px">20,5% del empleo total</p>
</div>

<div style="position:absolute; left:30px; top:400px; width:130px">
<h5>PEQUE&Ntilde;A-EMPRESA</h5>
<p><strong style="font-size:16px;padding-bottom:4px;display:block;">115.229 ocupados</strong></p>
<p style="font-size:14px">27,3% del empleo total</p>
</div>

<div style="position:absolute; left:850px; top:400px; width:130px">
<h5>MICROEMPRESA</h5>
<p><strong style="font-size:16px;padding-bottom:4px;display:block;">135.506 ocupados </strong></p>
<p style="font-size:14px">32,1% del empleo total</p>
</div>

<div class="nytg-discretionaryExplainer">
</div>
<div style="position:absolute; left:850px; top:120px; width:130px">
<h5>MEDIANA-EMPRESA</h5>
<p><strong style="font-size:16px;padding-bottom:4px;display:block;">84.588 ocupados</strong></p>
	<p style="font-size:14px">20,1% del empleo total</p>
</div>

<?php } ?>

</div>
<div class="nytg-overlay" id="nytg-discretionaryOverlay" >
<div id="nytg-discretionaryIntro">
<h5>Variaci&oacute;n acumulada</h5>
<p><strong style="font-size:16px;padding-bottom:4px;display:block;">Periodo 2011-2020</strong>
<?php if($ocupacio=='no'){ ?>
<span style="font-size:13px">12,2% del tejido empresarial</span></p>
<?php }else{ ?>
<span style="font-size:13px">13,7% del empleo</span></p>
<?php } ?>
<p></p>



<?php if($ocupacio=='no'){ ?>
<div style="width:900px; position: absolute; left:130px; top:590px; padding:10px;"><strong style="font-size:12px;padding-bottom:4px;display:block;"><span onMouseOver="show('GRAN-EMPRESA-TEJIDO');" onMouseOut="javascript:hide('GRAN-EMPRESA-TEJIDO')"  style="cursor:pointer; font-weight: normal;">GRAN-EMPRESA</span> <span style="position:relative; left:45px; cursor:pointer; font-weight: normal;" onMouseOver="show('MEDIANA-EMPRESA-TEJIDO');" onMouseOut="javascript:hide('MEDIANA-EMPRESA-TEJIDO')">MEDIANA-EMPRESA</span> <span style="position:relative; left:75px; cursor:pointer; font-weight: normal;" onMouseOver="show('PEQUENA-EMPRESA-TEJIDO');" onMouseOut="javascript:hide('PEQUENA-EMPRESA-TEJIDO')">PEQUE&Ntilde;A-EMPRESA</span><span style="position:relative; left:175px; cursor:pointer; font-weight: normal;" onMouseOver="show('MICROEMPRESA-TEJIDO');" onMouseOut="javascript:hide('MICROEMPRESA-TEJIDO')">MICROEMPRESA</span></strong></div>

<?php }else{ ?>
<div style="width:900px; position: absolute; left:130px; top:590px; padding:10px;"><strong style="font-size:12px;padding-bottom:4px;display:block;"><span onMouseOver="show('GRAN-EMPRESA-EMPLEO');" onMouseOut="javascript:hide('GRAN-EMPRESA-EMPLEO')" style="cursor:pointer; font-weight: normal;">GRAN-EMPRESA</span> <span style="position:relative; left:45px; cursor:pointer; font-weight: normal;" onMouseOver="show('MEDIANA-EMPRESA-EMPLEO');" onMouseOut="javascript:hide('MEDIANA-EMPRESA-EMPLEO')">MEDIANA-EMPRESA</span> <span style="position:relative; left:75px; cursor:pointer; font-weight: normal;" onMouseOver="show('PEQUENA-EMPRESA-EMPLEO');" onMouseOut="javascript:hide('PEQUENA-EMPRESA-EMPLEO')">PEQUE&Ntilde;A-EMPRESA</span><span style="position:relative; left:175px; cursor:pointer; font-weight: normal;" onMouseOver="show('MICROEMPRESA-EMPLEO');" onMouseOut="javascript:hide('MICROEMPRESA-EMPLEO')">MICROEMPRESA</span></strong></div>
<?php } ?>
</div>
</div>
<div class="nytg-overlay" id="nytg-departmentOverlay" >
<p class="nytg-emptyCircleLabel">Empty circles show income.</p>
</div>
<div class="nytg-overlay" id="nytg-comparisonOverlay" >
<h5>Comparison Overlay</h5>
</div>
</div>
<div id="nytg-chartCanvas" style="top:30px;"></div>
</div>
</div>
</div>
<script type="text/javascript" charset="utf-8">
  var nytg = nytg || {};

//Dades de les bolles

/*El valor de 'change' pinta el color de la bolla. El valor de 'budget_2013' pinta el diámetre de la bolla. Tooltip >> Categoria > department > discretion > budget_2013 > change  */
  <?php if($ocupacio=='no'){ ?>
  nytg.budget_array_data = [{"name":"Antracita, hulla y lignito","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":5001,"budget_2012":0,"change":1,"budget_2013":100000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1,"tram":94088,"empreses":1,"variacio":-50.0},{"name":"Antracita, hulla y lignito","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":5002,"budget_2012":0,"change":2,"budget_2013":000000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":1,"tram":3454,"empreses":0,"variacio":0},{"name":"Antracita, hulla y lignito","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":5003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":1,"tram":486,"empreses":0,"variacio":0},{"name":"Antracita, hulla y lignito","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":5004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1,"tram":92,"empreses":0,"variacio":0},{"name":"Crudo de petróleo y gas natural","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":6001,"budget_2012":0,"change":1,"budget_2013":000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":0,"tram":94088,"empreses":0,"variacio":0},{"name":"Crudo de petróleo y gas natural","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":6002,"budget_2012":0,"change":2,"budget_2013":000000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":0,"tram":3454,"empreses":0,"variacio":0},{"name":"Crudo de petróleo y gas natural","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":6003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":0,"tram":486,"empreses":0,"variacio":0},{"name":"Crudo de petróleo y gas natural","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":6004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":0,"tram":92,"empreses":0,"variacio":0},{"name":"Minerales metálicos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":7001,"budget_2012":0,"change":1,"budget_2013":000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":0,"tram":94088,"empreses":0,"variacio":0},{"name":"Minerales metálicos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":7002,"budget_2012":0,"change":2,"budget_2013":000000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":0,"tram":3454,"empreses":0,"variacio":0},{"name":"Minerales metálicos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":7003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":0,"tram":486,"empreses":0,"variacio":0},{"name":"Minerales metálicos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":7004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":0,"tram":92,"empreses":0,"variacio":0},{"name":"Industrias extractivas diversas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":8001,"budget_2012":0,"change":1,"budget_2013":3200000,"department":"MICROEMPRESA","discretion":"PROVA","sector":49,"tram":94088,"empreses":32,"variacio":-22.0},{"name":"Industrias extractivas diversas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":8002,"budget_2012":0,"change":2,"budget_2013":1600000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":49,"tram":3454,"empreses":16,"variacio":23.1},{"name":"Industrias extractivas diversas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":8003,"budget_2012":0,"change":3,"budget_2013":100000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":49,"tram":486,"empreses":1,"variacio":0.0},{"name":"Industrias extractivas diversas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":8004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":49,"tram":92,"empreses":0,"variacio":0},{"name":"Auxiliares a las industrias extractivas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":9001,"budget_2012":0,"change":1,"budget_2013":100000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1,"tram":94088,"empreses":1,"variacio":0},{"name":"Auxiliares a las industrias extractivas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":9002,"budget_2012":0,"change":2,"budget_2013":000000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":1,"tram":3454,"empreses":0,"variacio":0},{"name":"Auxiliares a las industrias extractivas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":9003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":1,"tram":486,"empreses":0,"variacio":0},{"name":"Auxiliares a las industrias extractivas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":9004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1,"tram":92,"empreses":0,"variacio":0},{"name":"Alimentación","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":10001,"budget_2012":0,"change":1,"budget_2013":40500000,"department":"MICROEMPRESA","discretion":"PROVA","sector":487,"tram":94088,"empreses":405,"variacio":21.3},{"name":"Alimentación","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":10002,"budget_2012":0,"change":2,"budget_2013":7700000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":487,"tram":3454,"empreses":77,"variacio":4.1},{"name":"Alimentación","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":10003,"budget_2012":0,"change":3,"budget_2013":500000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":487,"tram":486,"empreses":5,"variacio":-28.6},{"name":"Alimentación","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":10004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":487,"tram":92,"empreses":0,"variacio":0},{"name":"Bebidas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":11001,"budget_2012":0,"change":1,"budget_2013":9900000,"department":"MICROEMPRESA","discretion":"PROVA","sector":119,"tram":94088,"empreses":99,"variacio":22.2},{"name":"Bebidas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":11002,"budget_2012":0,"change":2,"budget_2013":1900000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":119,"tram":3454,"empreses":19,"variacio":90.0},{"name":"Bebidas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":11003,"budget_2012":0,"change":3,"budget_2013":100000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":119,"tram":486,"empreses":1,"variacio":0.0},{"name":"Bebidas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":11004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":119,"tram":92,"empreses":0,"variacio":0},{"name":"Tabaco","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":12001,"budget_2012":0,"change":1,"budget_2013":000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":0,"tram":94088,"empreses":0,"variacio":-100.0},{"name":"Tabaco","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":12002,"budget_2012":0,"change":2,"budget_2013":000000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":0,"tram":3454,"empreses":0,"variacio":0},{"name":"Tabaco","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":12003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":0,"tram":486,"empreses":0,"variacio":0},{"name":"Tabaco","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":12004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":0,"tram":92,"empreses":0,"variacio":0},{"name":"Textil","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":13001,"budget_2012":0,"change":1,"budget_2013":14600000,"department":"MICROEMPRESA","discretion":"PROVA","sector":153,"tram":94088,"empreses":146,"variacio":9.8},{"name":"Textil","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":13002,"budget_2012":0,"change":2,"budget_2013":700000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":153,"tram":3454,"empreses":7,"variacio":75.0},{"name":"Textil","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":13003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":153,"tram":486,"empreses":0,"variacio":0},{"name":"Textil","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":13004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":153,"tram":92,"empreses":0,"variacio":0},{"name":"Confección","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":14001,"budget_2012":0,"change":1,"budget_2013":11800000,"department":"MICROEMPRESA","discretion":"PROVA","sector":119,"tram":94088,"empreses":118,"variacio":37.2},{"name":"Confección","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":14002,"budget_2012":0,"change":2,"budget_2013":100000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":119,"tram":3454,"empreses":1,"variacio":-80.0},{"name":"Confección","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":14003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":119,"tram":486,"empreses":0,"variacio":0},{"name":"Confección","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":14004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":119,"tram":92,"empreses":0,"variacio":0},{"name":"Cuero y calzado","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":15001,"budget_2012":0,"change":1,"budget_2013":8800000,"department":"MICROEMPRESA","discretion":"PROVA","sector":109,"tram":94088,"empreses":88,"variacio":-21.4},{"name":"Cuero y calzado","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":15002,"budget_2012":0,"change":2,"budget_2013":1800000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":109,"tram":3454,"empreses":18,"variacio":-55.0},{"name":"Cuero y calzado","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":15003,"budget_2012":0,"change":3,"budget_2013":300000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":109,"tram":486,"empreses":3,"variacio":0.0},{"name":"Cuero y calzado","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":15004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":109,"tram":92,"empreses":0,"variacio":0},{"name":"Madera y corcho","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":16001,"budget_2012":0,"change":1,"budget_2013":34600000,"department":"MICROEMPRESA","discretion":"PROVA","sector":368,"tram":94088,"empreses":346,"variacio":-29.2},{"name":"Madera y corcho","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":16002,"budget_2012":0,"change":2,"budget_2013":2200000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":368,"tram":3454,"empreses":22,"variacio":-26.7},{"name":"Madera y corcho","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":16003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":368,"tram":486,"empreses":0,"variacio":0},{"name":"Madera y corcho","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":16004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":368,"tram":92,"empreses":0,"variacio":0},{"name":"Papel","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":17001,"budget_2012":0,"change":1,"budget_2013":600000,"department":"MICROEMPRESA","discretion":"PROVA","sector":10,"tram":94088,"empreses":6,"variacio":-45.5},{"name":"Papel","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":17002,"budget_2012":0,"change":2,"budget_2013":300000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":10,"tram":3454,"empreses":3,"variacio":-25.0},{"name":"Papel","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":17003,"budget_2012":0,"change":3,"budget_2013":100000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":10,"tram":486,"empreses":1,"variacio":0},{"name":"Papel","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":17004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":10,"tram":92,"empreses":0,"variacio":0},{"name":"Artes gráficas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":18001,"budget_2012":0,"change":1,"budget_2013":30000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":316,"tram":94088,"empreses":300,"variacio":-0.3},{"name":"Artes gráficas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":18002,"budget_2012":0,"change":2,"budget_2013":1600000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":316,"tram":3454,"empreses":16,"variacio":-11.1},{"name":"Artes gráficas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":18003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":316,"tram":486,"empreses":0,"variacio":-100.0},{"name":"Artes gráficas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":18004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":316,"tram":92,"empreses":0,"variacio":0},{"name":"Coquerías y refino de petróleo","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":19001,"budget_2012":0,"change":1,"budget_2013":000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":0,"tram":94088,"empreses":0,"variacio":0},{"name":"Coquerías y refino de petróleo","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":19002,"budget_2012":0,"change":2,"budget_2013":000000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":0,"tram":3454,"empreses":0,"variacio":0},{"name":"Coquerías y refino de petróleo","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":19003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":0,"tram":486,"empreses":0,"variacio":0},{"name":"Coquerías y refino de petróleo","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":19004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":0,"tram":92,"empreses":0,"variacio":0},{"name":"Ind. química","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":20001,"budget_2012":0,"change":1,"budget_2013":3600000,"department":"MICROEMPRESA","discretion":"PROVA","sector":43,"tram":94088,"empreses":36,"variacio":12.5},{"name":"Ind. química","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":20002,"budget_2012":0,"change":2,"budget_2013":600000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":43,"tram":3454,"empreses":6,"variacio":-25.0},{"name":"Ind. química","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":20003,"budget_2012":0,"change":3,"budget_2013":100000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":43,"tram":486,"empreses":1,"variacio":0},{"name":"Ind. química","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":20004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":43,"tram":92,"empreses":0,"variacio":0},{"name":"Productos farmacéuticos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":21001,"budget_2012":0,"change":1,"budget_2013":200000,"department":"MICROEMPRESA","discretion":"PROVA","sector":4,"tram":94088,"empreses":2,"variacio":0},{"name":"Productos farmacéuticos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":21002,"budget_2012":0,"change":2,"budget_2013":200000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":4,"tram":3454,"empreses":2,"variacio":0.0},{"name":"Productos farmacéuticos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":21003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":4,"tram":486,"empreses":0,"variacio":0},{"name":"Productos farmacéuticos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":21004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":4,"tram":92,"empreses":0,"variacio":0},{"name":"Caucho y plástico","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":22001,"budget_2012":0,"change":1,"budget_2013":1600000,"department":"MICROEMPRESA","discretion":"PROVA","sector":20,"tram":94088,"empreses":16,"variacio":-23.8},{"name":"Caucho y plástico","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":22002,"budget_2012":0,"change":2,"budget_2013":400000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":20,"tram":3454,"empreses":4,"variacio":-20.0},{"name":"Caucho y plástico","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":22003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":20,"tram":486,"empreses":0,"variacio":0},{"name":"Caucho y plástico","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":22004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":20,"tram":92,"empreses":0,"variacio":0},{"name":"Minerales no metálicos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":23001,"budget_2012":0,"change":1,"budget_2013":15400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":191,"tram":94088,"empreses":154,"variacio":-29.7},{"name":"Minerales no metálicos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":23002,"budget_2012":0,"change":2,"budget_2013":3500000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":191,"tram":3454,"empreses":35,"variacio":-25.5},{"name":"Minerales no metálicos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":23003,"budget_2012":0,"change":3,"budget_2013":200000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":191,"tram":486,"empreses":2,"variacio":0.0},{"name":"Minerales no metálicos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":23004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":191,"tram":92,"empreses":0,"variacio":0},{"name":"Metalurgia","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":24001,"budget_2012":0,"change":1,"budget_2013":1600000,"department":"MICROEMPRESA","discretion":"PROVA","sector":17,"tram":94088,"empreses":16,"variacio":166.7},{"name":"Metalurgia","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":24002,"budget_2012":0,"change":2,"budget_2013":100000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":17,"tram":3454,"empreses":1,"variacio":0},{"name":"Metalurgia","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":24003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":17,"tram":486,"empreses":0,"variacio":0},{"name":"Metalurgia","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":24004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":17,"tram":92,"empreses":0,"variacio":0},{"name":"Productos metálicos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":25001,"budget_2012":0,"change":1,"budget_2013":67000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":733,"tram":94088,"empreses":670,"variacio":1.5},{"name":"Productos metálicos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":25002,"budget_2012":0,"change":2,"budget_2013":6300000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":733,"tram":3454,"empreses":63,"variacio":16.7},{"name":"Productos metálicos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":25003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":733,"tram":486,"empreses":0,"variacio":-100.0},{"name":"Productos metálicos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":25004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":733,"tram":92,"empreses":0,"variacio":0},{"name":"Productos informáticos, electrónicos y ópticos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":26001,"budget_2012":0,"change":1,"budget_2013":1700000,"department":"MICROEMPRESA","discretion":"PROVA","sector":18,"tram":94088,"empreses":17,"variacio":-22.7},{"name":"Productos informáticos, electrónicos y ópticos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":26002,"budget_2012":0,"change":2,"budget_2013":100000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":18,"tram":3454,"empreses":1,"variacio":0.0},{"name":"Productos informáticos, electrónicos y ópticos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":26003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":18,"tram":486,"empreses":0,"variacio":0},{"name":"Productos informáticos, electrónicos y ópticos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":26004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":18,"tram":92,"empreses":0,"variacio":0},{"name":"Material y equipo eléctrico","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":27001,"budget_2012":0,"change":1,"budget_2013":1100000,"department":"MICROEMPRESA","discretion":"PROVA","sector":11,"tram":94088,"empreses":11,"variacio":-35.3},{"name":"Material y equipo eléctrico","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":27002,"budget_2012":0,"change":2,"budget_2013":000000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":11,"tram":3454,"empreses":0,"variacio":-100.0},{"name":"Material y equipo eléctrico","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":27003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":11,"tram":486,"empreses":0,"variacio":0},{"name":"Material y equipo eléctrico","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":27004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":11,"tram":92,"empreses":0,"variacio":0},{"name":"Maquinarias y equipos diversos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":28001,"budget_2012":0,"change":1,"budget_2013":1800000,"department":"MICROEMPRESA","discretion":"PROVA","sector":24,"tram":94088,"empreses":18,"variacio":-40.0},{"name":"Maquinarias y equipos diversos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":28002,"budget_2012":0,"change":2,"budget_2013":600000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":24,"tram":3454,"empreses":6,"variacio":500.0},{"name":"Maquinarias y equipos diversos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":28003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":24,"tram":486,"empreses":0,"variacio":0},{"name":"Maquinarias y equipos diversos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":28004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":24,"tram":92,"empreses":0,"variacio":0},{"name":"Vehículos de motor y remolques","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":29001,"budget_2012":0,"change":1,"budget_2013":500000,"department":"MICROEMPRESA","discretion":"PROVA","sector":7,"tram":94088,"empreses":5,"variacio":0},{"name":"Vehículos de motor y remolques","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":29002,"budget_2012":0,"change":2,"budget_2013":200000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":7,"tram":3454,"empreses":2,"variacio":0},{"name":"Vehículos de motor y remolques","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":29003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":7,"tram":486,"empreses":0,"variacio":0},{"name":"Vehículos de motor y remolques","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":29004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":7,"tram":92,"empreses":0,"variacio":0},{"name":"Material diverso de transporte","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":30001,"budget_2012":0,"change":1,"budget_2013":6400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":72,"tram":94088,"empreses":64,"variacio":120.7},{"name":"Material diverso de transporte","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":30002,"budget_2012":0,"change":2,"budget_2013":800000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":72,"tram":3454,"empreses":8,"variacio":60.0},{"name":"Material diverso de transporte","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":30003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":72,"tram":486,"empreses":0,"variacio":-100.0},{"name":"Material diverso de transporte","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":30004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":72,"tram":92,"empreses":0,"variacio":0},{"name":"Muebles","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":31001,"budget_2012":0,"change":1,"budget_2013":27000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":289,"tram":94088,"empreses":270,"variacio":-28.0},{"name":"Muebles","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":31002,"budget_2012":0,"change":2,"budget_2013":1900000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":289,"tram":3454,"empreses":19,"variacio":58.3},{"name":"Muebles","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":31003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":289,"tram":486,"empreses":0,"variacio":0},{"name":"Muebles","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":31004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":289,"tram":92,"empreses":0,"variacio":0},{"name":"Manufacturas diversas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":32001,"budget_2012":0,"change":1,"budget_2013":22600000,"department":"MICROEMPRESA","discretion":"PROVA","sector":234,"tram":94088,"empreses":226,"variacio":-1.3},{"name":"Manufacturas diversas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":32002,"budget_2012":0,"change":2,"budget_2013":600000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":234,"tram":3454,"empreses":6,"variacio":-50.0},{"name":"Manufacturas diversas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":32003,"budget_2012":0,"change":3,"budget_2013":200000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":234,"tram":486,"empreses":2,"variacio":100.0},{"name":"Manufacturas diversas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":32004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":234,"tram":92,"empreses":0,"variacio":0},{"name":"Reparación e instalación de maquinaria","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":33001,"budget_2012":0,"change":1,"budget_2013":95000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1012,"tram":94088,"empreses":950,"variacio":45.0},{"name":"Reparación e instalación de maquinaria","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":33002,"budget_2012":0,"change":2,"budget_2013":5500000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":1012,"tram":3454,"empreses":55,"variacio":22.2},{"name":"Reparación e instalación de maquinaria","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":33003,"budget_2012":0,"change":3,"budget_2013":600000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":1012,"tram":486,"empreses":6,"variacio":100.0},{"name":"Reparación e instalación de maquinaria","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":33004,"budget_2012":0,"change":4,"budget_2013":100000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1012,"tram":92,"empreses":1,"variacio":0},{"name":"Suministro energético","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":35001,"budget_2012":0,"change":1,"budget_2013":11500000,"department":"MICROEMPRESA","discretion":"PROVA","sector":118,"tram":94088,"empreses":115,"variacio":-40.1},{"name":"Suministro energético","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":35002,"budget_2012":0,"change":2,"budget_2013":300000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":118,"tram":3454,"empreses":3,"variacio":200.0},{"name":"Suministro energético","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":35003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":118,"tram":486,"empreses":0,"variacio":0},{"name":"Suministro energético","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":35004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":118,"tram":92,"empreses":0,"variacio":-100.0},{"name":"Captación, depuración y distribución de agua","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":36001,"budget_2012":0,"change":1,"budget_2013":10300000,"department":"MICROEMPRESA","discretion":"PROVA","sector":110,"tram":94088,"empreses":103,"variacio":-28.5},{"name":"Captación, depuración y distribución de agua","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":36002,"budget_2012":0,"change":2,"budget_2013":500000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":110,"tram":3454,"empreses":5,"variacio":-28.6},{"name":"Captación, depuración y distribución de agua","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":36003,"budget_2012":0,"change":3,"budget_2013":100000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":110,"tram":486,"empreses":1,"variacio":0},{"name":"Captación, depuración y distribución de agua","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":36004,"budget_2012":0,"change":4,"budget_2013":100000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":110,"tram":92,"empreses":1,"variacio":0.0},{"name":"Recogida y tratamiento de aguas residuales","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":37001,"budget_2012":0,"change":1,"budget_2013":700000,"department":"MICROEMPRESA","discretion":"PROVA","sector":12,"tram":94088,"empreses":7,"variacio":-30.0},{"name":"Recogida y tratamiento de aguas residuales","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":37002,"budget_2012":0,"change":2,"budget_2013":500000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":12,"tram":3454,"empreses":5,"variacio":400.0},{"name":"Recogida y tratamiento de aguas residuales","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":37003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":12,"tram":486,"empreses":0,"variacio":0},{"name":"Recogida y tratamiento de aguas residuales","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":37004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":12,"tram":92,"empreses":0,"variacio":0},{"name":"Recogida y tratamiento de residuos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":38001,"budget_2012":0,"change":1,"budget_2013":6000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":78,"tram":94088,"empreses":60,"variacio":17.6},{"name":"Recogida y tratamiento de residuos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":38002,"budget_2012":0,"change":2,"budget_2013":1200000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":78,"tram":3454,"empreses":12,"variacio":-45.5},{"name":"Recogida y tratamiento de residuos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":38003,"budget_2012":0,"change":3,"budget_2013":500000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":78,"tram":486,"empreses":5,"variacio":0.0},{"name":"Recogida y tratamiento de residuos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":38004,"budget_2012":0,"change":4,"budget_2013":100000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":78,"tram":92,"empreses":1,"variacio":0.0},{"name":"Descontaminación","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":39001,"budget_2012":0,"change":1,"budget_2013":1000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":10,"tram":94088,"empreses":10,"variacio":400.0},{"name":"Descontaminación","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":39002,"budget_2012":0,"change":2,"budget_2013":000000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":10,"tram":3454,"empreses":0,"variacio":0},{"name":"Descontaminación","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":39003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":10,"tram":486,"empreses":0,"variacio":0},{"name":"Descontaminación","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":39004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":10,"tram":92,"empreses":0,"variacio":0},{"name":"Construcción de edificios","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":41001,"budget_2012":0,"change":1,"budget_2013":988400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":10421,"tram":94088,"empreses":9884,"variacio":-0.9},{"name":"Construcción de edificios","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":41002,"budget_2012":0,"change":2,"budget_2013":50600000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":10421,"tram":3454,"empreses":506,"variacio":21.3},{"name":"Construcción de edificios","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":41003,"budget_2012":0,"change":3,"budget_2013":2800000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":10421,"tram":486,"empreses":28,"variacio":7.7},{"name":"Construcción de edificios","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":41004,"budget_2012":0,"change":4,"budget_2013":300000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":10421,"tram":92,"empreses":3,"variacio":0},{"name":"Ingeniería civil","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":42001,"budget_2012":0,"change":1,"budget_2013":19100000,"department":"MICROEMPRESA","discretion":"PROVA","sector":220,"tram":94088,"empreses":191,"variacio":-49.9},{"name":"Ingeniería civil","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":42002,"budget_2012":0,"change":2,"budget_2013":2200000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":220,"tram":3454,"empreses":22,"variacio":15.8},{"name":"Ingeniería civil","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":42003,"budget_2012":0,"change":3,"budget_2013":700000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":220,"tram":486,"empreses":7,"variacio":0.0},{"name":"Ingeniería civil","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":42004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":220,"tram":92,"empreses":0,"variacio":-100.0},{"name":"Construcción especializada","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":43001,"budget_2012":0,"change":1,"budget_2013":588400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":6196,"tram":94088,"empreses":5884,"variacio":17.1},{"name":"Construcción especializada","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":43002,"budget_2012":0,"change":2,"budget_2013":29900000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":6196,"tram":3454,"empreses":299,"variacio":43.1},{"name":"Construcción especializada","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":43003,"budget_2012":0,"change":3,"budget_2013":1300000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":6196,"tram":486,"empreses":13,"variacio":-7.1},{"name":"Construcción especializada","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":43004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":6196,"tram":92,"empreses":0,"variacio":0},{"name":"Venta y reparación de vehículos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":45001,"budget_2012":0,"change":1,"budget_2013":150600000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1603,"tram":94088,"empreses":1506,"variacio":-0.1},{"name":"Venta y reparación de vehículos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":45002,"budget_2012":0,"change":2,"budget_2013":8600000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":1603,"tram":3454,"empreses":86,"variacio":-11.3},{"name":"Venta y reparación de vehículos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":45003,"budget_2012":0,"change":3,"budget_2013":1000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":1603,"tram":486,"empreses":10,"variacio":0.0},{"name":"Venta y reparación de vehículos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":45004,"budget_2012":0,"change":4,"budget_2013":100000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1603,"tram":92,"empreses":1,"variacio":0},{"name":"Comercio al por mayor","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":46001,"budget_2012":0,"change":1,"budget_2013":371300000,"department":"MICROEMPRESA","discretion":"PROVA","sector":3969,"tram":94088,"empreses":3713,"variacio":-8.2},{"name":"Comercio al por mayor","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":46002,"budget_2012":0,"change":2,"budget_2013":22100000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":3969,"tram":3454,"empreses":221,"variacio":-27.3},{"name":"Comercio al por mayor","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":46003,"budget_2012":0,"change":3,"budget_2013":3300000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":3969,"tram":486,"empreses":33,"variacio":94.1},{"name":"Comercio al por mayor","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":46004,"budget_2012":0,"change":4,"budget_2013":200000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":3969,"tram":92,"empreses":2,"variacio":0},{"name":"Comercio al por menor","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":47001,"budget_2012":0,"change":1,"budget_2013":969400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":9902,"tram":94088,"empreses":9694,"variacio":-15.1},{"name":"Comercio al por menor","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":47002,"budget_2012":0,"change":2,"budget_2013":19200000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":9902,"tram":3454,"empreses":192,"variacio":-8.1},{"name":"Comercio al por menor","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":47003,"budget_2012":0,"change":3,"budget_2013":1500000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":9902,"tram":486,"empreses":15,"variacio":-21.1},{"name":"Comercio al por menor","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":47004,"budget_2012":0,"change":4,"budget_2013":100000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":9902,"tram":92,"empreses":1,"variacio":-80.0},{"name":"Transporte terrestre","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":49001,"budget_2012":0,"change":1,"budget_2013":359600000,"department":"MICROEMPRESA","discretion":"PROVA","sector":3681,"tram":94088,"empreses":3596,"variacio":-3.4},{"name":"Transporte terrestre","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":49002,"budget_2012":0,"change":2,"budget_2013":7000000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":3681,"tram":3454,"empreses":70,"variacio":-1.4},{"name":"Transporte terrestre","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":49003,"budget_2012":0,"change":3,"budget_2013":1300000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":3681,"tram":486,"empreses":13,"variacio":8.3},{"name":"Transporte terrestre","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":49004,"budget_2012":0,"change":4,"budget_2013":200000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":3681,"tram":92,"empreses":2,"variacio":100.0},{"name":"Transporte marítimo","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":50001,"budget_2012":0,"change":1,"budget_2013":14100000,"department":"MICROEMPRESA","discretion":"PROVA","sector":150,"tram":94088,"empreses":141,"variacio":147.4},{"name":"Transporte marítimo","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":50002,"budget_2012":0,"change":2,"budget_2013":700000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":150,"tram":3454,"empreses":7,"variacio":0},{"name":"Transporte marítimo","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":50003,"budget_2012":0,"change":3,"budget_2013":200000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":150,"tram":486,"empreses":2,"variacio":100.0},{"name":"Transporte marítimo","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":50004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":150,"tram":92,"empreses":0,"variacio":0},{"name":"Transporte aéreo","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":51001,"budget_2012":0,"change":1,"budget_2013":600000,"department":"MICROEMPRESA","discretion":"PROVA","sector":15,"tram":94088,"empreses":6,"variacio":20.0},{"name":"Transporte aéreo","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":51002,"budget_2012":0,"change":2,"budget_2013":300000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":15,"tram":3454,"empreses":3,"variacio":-25.0},{"name":"Transporte aéreo","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":51003,"budget_2012":0,"change":3,"budget_2013":500000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":15,"tram":486,"empreses":5,"variacio":66.7},{"name":"Transporte aéreo","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":51004,"budget_2012":0,"change":4,"budget_2013":100000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":15,"tram":92,"empreses":1,"variacio":-50.0},{"name":"Almacenamiento y act. anexas al transporte","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":52001,"budget_2012":0,"change":1,"budget_2013":36300000,"department":"MICROEMPRESA","discretion":"PROVA","sector":413,"tram":94088,"empreses":363,"variacio":-10.4},{"name":"Almacenamiento y act. anexas al transporte","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":52002,"budget_2012":0,"change":2,"budget_2013":4000000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":413,"tram":3454,"empreses":40,"variacio":-9.1},{"name":"Almacenamiento y act. anexas al transporte","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":52003,"budget_2012":0,"change":3,"budget_2013":800000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":413,"tram":486,"empreses":8,"variacio":-11.1},{"name":"Almacenamiento y act. anexas al transporte","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":52004,"budget_2012":0,"change":4,"budget_2013":200000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":413,"tram":92,"empreses":2,"variacio":-33.3},{"name":"Act. postales y de correos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":53001,"budget_2012":0,"change":1,"budget_2013":44300000,"department":"MICROEMPRESA","discretion":"PROVA","sector":454,"tram":94088,"empreses":443,"variacio":295.5},{"name":"Act. postales y de correos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":53002,"budget_2012":0,"change":2,"budget_2013":800000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":454,"tram":3454,"empreses":8,"variacio":-27.3},{"name":"Act. postales y de correos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":53003,"budget_2012":0,"change":3,"budget_2013":300000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":454,"tram":486,"empreses":3,"variacio":50.0},{"name":"Act. postales y de correos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":53004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":454,"tram":92,"empreses":0,"variacio":0},{"name":"Alojamiento","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":55001,"budget_2012":0,"change":1,"budget_2013":203400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":2278,"tram":94088,"empreses":2034,"variacio":44.2},{"name":"Alojamiento","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":55002,"budget_2012":0,"change":2,"budget_2013":14200000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":2278,"tram":3454,"empreses":142,"variacio":-22.4},{"name":"Alojamiento","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":55003,"budget_2012":0,"change":3,"budget_2013":7400000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":2278,"tram":486,"empreses":74,"variacio":-16.9},{"name":"Alojamiento","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":55004,"budget_2012":0,"change":4,"budget_2013":2800000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":2278,"tram":92,"empreses":28,"variacio":250.0},{"name":"Restauración","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":56001,"budget_2012":0,"change":1,"budget_2013":760600000,"department":"MICROEMPRESA","discretion":"PROVA","sector":8125,"tram":94088,"empreses":7606,"variacio":-3.9},{"name":"Restauración","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":56002,"budget_2012":0,"change":2,"budget_2013":48100000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":8125,"tram":3454,"empreses":481,"variacio":41.9},{"name":"Restauración","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":56003,"budget_2012":0,"change":3,"budget_2013":3600000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":8125,"tram":486,"empreses":36,"variacio":125.0},{"name":"Restauración","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":56004,"budget_2012":0,"change":4,"budget_2013":200000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":8125,"tram":92,"empreses":2,"variacio":100.0},{"name":"Edición","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":58001,"budget_2012":0,"change":1,"budget_2013":19500000,"department":"MICROEMPRESA","discretion":"PROVA","sector":201,"tram":94088,"empreses":195,"variacio":-8.5},{"name":"Edición","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":58002,"budget_2012":0,"change":2,"budget_2013":400000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":201,"tram":3454,"empreses":4,"variacio":-33.3},{"name":"Edición","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":58003,"budget_2012":0,"change":3,"budget_2013":200000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":201,"tram":486,"empreses":2,"variacio":-50.0},{"name":"Edición","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":58004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":201,"tram":92,"empreses":0,"variacio":0},{"name":"Act. cinematográficas, televisión y sonido","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":59001,"budget_2012":0,"change":1,"budget_2013":15600000,"department":"MICROEMPRESA","discretion":"PROVA","sector":166,"tram":94088,"empreses":156,"variacio":23.8},{"name":"Act. cinematográficas, televisión y sonido","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":59002,"budget_2012":0,"change":2,"budget_2013":800000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":166,"tram":3454,"empreses":8,"variacio":-20.0},{"name":"Act. cinematográficas, televisión y sonido","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":59003,"budget_2012":0,"change":3,"budget_2013":100000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":166,"tram":486,"empreses":1,"variacio":-50.0},{"name":"Act. cinematográficas, televisión y sonido","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":59004,"budget_2012":0,"change":4,"budget_2013":100000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":166,"tram":92,"empreses":1,"variacio":0},{"name":"Programación y emisión de radio y televisión","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":60001,"budget_2012":0,"change":1,"budget_2013":2900000,"department":"MICROEMPRESA","discretion":"PROVA","sector":34,"tram":94088,"empreses":29,"variacio":-38.3},{"name":"Programación y emisión de radio y televisión","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":60002,"budget_2012":0,"change":2,"budget_2013":400000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":34,"tram":3454,"empreses":4,"variacio":-60.0},{"name":"Programación y emisión de radio y televisión","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":60003,"budget_2012":0,"change":3,"budget_2013":100000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":34,"tram":486,"empreses":1,"variacio":-66.7},{"name":"Programación y emisión de radio y televisión","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":60004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":34,"tram":92,"empreses":0,"variacio":0},{"name":"Telecomunicaciones","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":61001,"budget_2012":0,"change":1,"budget_2013":12600000,"department":"MICROEMPRESA","discretion":"PROVA","sector":139,"tram":94088,"empreses":126,"variacio":11.5},{"name":"Telecomunicaciones","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":61002,"budget_2012":0,"change":2,"budget_2013":800000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":139,"tram":3454,"empreses":8,"variacio":60.0},{"name":"Telecomunicaciones","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":61003,"budget_2012":0,"change":3,"budget_2013":300000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":139,"tram":486,"empreses":3,"variacio":50.0},{"name":"Telecomunicaciones","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":61004,"budget_2012":0,"change":4,"budget_2013":200000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":139,"tram":92,"empreses":2,"variacio":0},{"name":"Act. informáticas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":62001,"budget_2012":0,"change":1,"budget_2013":80900000,"department":"MICROEMPRESA","discretion":"PROVA","sector":857,"tram":94088,"empreses":809,"variacio":43.4},{"name":"Act. informáticas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":62002,"budget_2012":0,"change":2,"budget_2013":4000000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":857,"tram":3454,"empreses":40,"variacio":60.0},{"name":"Act. informáticas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":62003,"budget_2012":0,"change":3,"budget_2013":600000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":857,"tram":486,"empreses":6,"variacio":0.0},{"name":"Act. informáticas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":62004,"budget_2012":0,"change":4,"budget_2013":200000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":857,"tram":92,"empreses":2,"variacio":0},{"name":"Servicios de información","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":63001,"budget_2012":0,"change":1,"budget_2013":13200000,"department":"MICROEMPRESA","discretion":"PROVA","sector":138,"tram":94088,"empreses":132,"variacio":63.0},{"name":"Servicios de información","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":63002,"budget_2012":0,"change":2,"budget_2013":400000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":138,"tram":3454,"empreses":4,"variacio":0.0},{"name":"Servicios de información","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":63003,"budget_2012":0,"change":3,"budget_2013":200000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":138,"tram":486,"empreses":2,"variacio":0.0},{"name":"Servicios de información","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":63004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":138,"tram":92,"empreses":0,"variacio":0},{"name":"Servicios financieros","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":64001,"budget_2012":0,"change":1,"budget_2013":5500000,"department":"MICROEMPRESA","discretion":"PROVA","sector":58,"tram":94088,"empreses":55,"variacio":-41.5},{"name":"Servicios financieros","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":64002,"budget_2012":0,"change":2,"budget_2013":100000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":58,"tram":3454,"empreses":1,"variacio":-80.0},{"name":"Servicios financieros","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":64003,"budget_2012":0,"change":3,"budget_2013":100000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":58,"tram":486,"empreses":1,"variacio":-66.7},{"name":"Servicios financieros","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":64004,"budget_2012":0,"change":4,"budget_2013":100000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":58,"tram":92,"empreses":1,"variacio":-66.7},{"name":"Seguros y fondos de pensiones","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":65001,"budget_2012":0,"change":1,"budget_2013":1400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":17,"tram":94088,"empreses":14,"variacio":40.0},{"name":"Seguros y fondos de pensiones","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":65002,"budget_2012":0,"change":2,"budget_2013":200000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":17,"tram":3454,"empreses":2,"variacio":0.0},{"name":"Seguros y fondos de pensiones","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":65003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":17,"tram":486,"empreses":0,"variacio":-100.0},{"name":"Seguros y fondos de pensiones","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":65004,"budget_2012":0,"change":4,"budget_2013":100000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":17,"tram":92,"empreses":1,"variacio":0},{"name":"Act. financieras auxiliares","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":66001,"budget_2012":0,"change":1,"budget_2013":172000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1728,"tram":94088,"empreses":1720,"variacio":9.1},{"name":"Act. financieras auxiliares","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":66002,"budget_2012":0,"change":2,"budget_2013":700000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":1728,"tram":3454,"empreses":7,"variacio":0.0},{"name":"Act. financieras auxiliares","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":66003,"budget_2012":0,"change":3,"budget_2013":100000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":1728,"tram":486,"empreses":1,"variacio":0.0},{"name":"Act. financieras auxiliares","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":66004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1728,"tram":92,"empreses":0,"variacio":0},{"name":"Act. inmobiliarias","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":68001,"budget_2012":0,"change":1,"budget_2013":728800000,"department":"MICROEMPRESA","discretion":"PROVA","sector":7333,"tram":94088,"empreses":7288,"variacio":77.9},{"name":"Act. inmobiliarias","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":68002,"budget_2012":0,"change":2,"budget_2013":4400000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":7333,"tram":3454,"empreses":44,"variacio":29.4},{"name":"Act. inmobiliarias","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":68003,"budget_2012":0,"change":3,"budget_2013":100000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":7333,"tram":486,"empreses":1,"variacio":-66.7},{"name":"Act. inmobiliarias","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":68004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":7333,"tram":92,"empreses":0,"variacio":0},{"name":"Act. jurídicas y contabilidad","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":69001,"budget_2012":0,"change":1,"budget_2013":396900000,"department":"MICROEMPRESA","discretion":"PROVA","sector":4080,"tram":94088,"empreses":3969,"variacio":1.3},{"name":"Act. jurídicas y contabilidad","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":69002,"budget_2012":0,"change":2,"budget_2013":10800000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":4080,"tram":3454,"empreses":108,"variacio":45.9},{"name":"Act. jurídicas y contabilidad","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":69003,"budget_2012":0,"change":3,"budget_2013":200000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":4080,"tram":486,"empreses":2,"variacio":-33.3},{"name":"Act. jurídicas y contabilidad","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":69004,"budget_2012":0,"change":4,"budget_2013":100000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":4080,"tram":92,"empreses":1,"variacio":-50.0},{"name":"Consultoría y gestión empresarial","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":70001,"budget_2012":0,"change":1,"budget_2013":71000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":744,"tram":94088,"empreses":710,"variacio":46.1},{"name":"Consultoría y gestión empresarial","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":70002,"budget_2012":0,"change":2,"budget_2013":2300000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":744,"tram":3454,"empreses":23,"variacio":35.3},{"name":"Consultoría y gestión empresarial","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":70003,"budget_2012":0,"change":3,"budget_2013":900000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":744,"tram":486,"empreses":9,"variacio":350.0},{"name":"Consultoría y gestión empresarial","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":70004,"budget_2012":0,"change":4,"budget_2013":200000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":744,"tram":92,"empreses":2,"variacio":0},{"name":"Arquitectura, ingeniería y análisis técnicos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":71001,"budget_2012":0,"change":1,"budget_2013":295500000,"department":"MICROEMPRESA","discretion":"PROVA","sector":2986,"tram":94088,"empreses":2955,"variacio":-3.3},{"name":"Arquitectura, ingeniería y análisis técnicos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":71002,"budget_2012":0,"change":2,"budget_2013":3100000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":2986,"tram":3454,"empreses":31,"variacio":6.9},{"name":"Arquitectura, ingeniería y análisis técnicos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":71003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":2986,"tram":486,"empreses":0,"variacio":0},{"name":"Arquitectura, ingeniería y análisis técnicos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":71004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":2986,"tram":92,"empreses":0,"variacio":0},{"name":"Investigación y desarrollo","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":72001,"budget_2012":0,"change":1,"budget_2013":13700000,"department":"MICROEMPRESA","discretion":"PROVA","sector":143,"tram":94088,"empreses":137,"variacio":12.3},{"name":"Investigación y desarrollo","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":72002,"budget_2012":0,"change":2,"budget_2013":500000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":143,"tram":3454,"empreses":5,"variacio":400.0},{"name":"Investigación y desarrollo","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":72003,"budget_2012":0,"change":3,"budget_2013":100000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":143,"tram":486,"empreses":1,"variacio":-66.7},{"name":"Investigación y desarrollo","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":72004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":143,"tram":92,"empreses":0,"variacio":0},{"name":"Publicidad y estudios de mercado","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":73001,"budget_2012":0,"change":1,"budget_2013":117400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1191,"tram":94088,"empreses":1174,"variacio":42.5},{"name":"Publicidad y estudios de mercado","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":73002,"budget_2012":0,"change":2,"budget_2013":1600000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":1191,"tram":3454,"empreses":16,"variacio":-36.0},{"name":"Publicidad y estudios de mercado","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":73003,"budget_2012":0,"change":3,"budget_2013":100000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":1191,"tram":486,"empreses":1,"variacio":-66.7},{"name":"Publicidad y estudios de mercado","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":73004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1191,"tram":92,"empreses":0,"variacio":0},{"name":"Act. profesionales, científicas y técnicas diversas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":74001,"budget_2012":0,"change":1,"budget_2013":178800000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1808,"tram":94088,"empreses":1788,"variacio":94.8},{"name":"Act. profesionales, científicas y técnicas diversas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":74002,"budget_2012":0,"change":2,"budget_2013":1600000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":1808,"tram":3454,"empreses":16,"variacio":60.0},{"name":"Act. profesionales, científicas y técnicas diversas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":74003,"budget_2012":0,"change":3,"budget_2013":400000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":1808,"tram":486,"empreses":4,"variacio":100.0},{"name":"Act. profesionales, científicas y técnicas diversas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":74004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1808,"tram":92,"empreses":0,"variacio":0},{"name":"Act. veterinarias","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":75001,"budget_2012":0,"change":1,"budget_2013":28300000,"department":"MICROEMPRESA","discretion":"PROVA","sector":292,"tram":94088,"empreses":283,"variacio":29.8},{"name":"Act. veterinarias","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":75002,"budget_2012":0,"change":2,"budget_2013":800000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":292,"tram":3454,"empreses":8,"variacio":700.0},{"name":"Act. veterinarias","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":75003,"budget_2012":0,"change":3,"budget_2013":100000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":292,"tram":486,"empreses":1,"variacio":0},{"name":"Act. veterinarias","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":75004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":292,"tram":92,"empreses":0,"variacio":0},{"name":"Act. de alquiler","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":77001,"budget_2012":0,"change":1,"budget_2013":158500000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1625,"tram":94088,"empreses":1585,"variacio":13.4},{"name":"Act. de alquiler","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":77002,"budget_2012":0,"change":2,"budget_2013":3400000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":1625,"tram":3454,"empreses":34,"variacio":41.7},{"name":"Act. de alquiler","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":77003,"budget_2012":0,"change":3,"budget_2013":500000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":1625,"tram":486,"empreses":5,"variacio":25.0},{"name":"Act. de alquiler","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":77004,"budget_2012":0,"change":4,"budget_2013":100000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1625,"tram":92,"empreses":1,"variacio":0},{"name":"Act. relacionadas con el empleo","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":78001,"budget_2012":0,"change":1,"budget_2013":16600000,"department":"MICROEMPRESA","discretion":"PROVA","sector":174,"tram":94088,"empreses":166,"variacio":100.0},{"name":"Act. relacionadas con el empleo","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":78002,"budget_2012":0,"change":2,"budget_2013":500000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":174,"tram":3454,"empreses":5,"variacio":-44.4},{"name":"Act. relacionadas con el empleo","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":78003,"budget_2012":0,"change":3,"budget_2013":300000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":174,"tram":486,"empreses":3,"variacio":50.0},{"name":"Act. relacionadas con el empleo","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":78004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":174,"tram":92,"empreses":0,"variacio":0},{"name":"Agencies de viajes, operadores y servicios de reservas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":79001,"budget_2012":0,"change":1,"budget_2013":44900000,"department":"MICROEMPRESA","discretion":"PROVA","sector":488,"tram":94088,"empreses":449,"variacio":5.2},{"name":"Agencies de viajes, operadores y servicios de reservas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":79002,"budget_2012":0,"change":2,"budget_2013":2500000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":488,"tram":3454,"empreses":25,"variacio":-3.8},{"name":"Agencies de viajes, operadores y servicios de reservas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":79003,"budget_2012":0,"change":3,"budget_2013":700000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":488,"tram":486,"empreses":7,"variacio":-66.7},{"name":"Agencies de viajes, operadores y servicios de reservas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":79004,"budget_2012":0,"change":4,"budget_2013":700000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":488,"tram":92,"empreses":7,"variacio":133.3},{"name":"Seguridad e investigación","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":80001,"budget_2012":0,"change":1,"budget_2013":8100000,"department":"MICROEMPRESA","discretion":"PROVA","sector":97,"tram":94088,"empreses":81,"variacio":20.9},{"name":"Seguridad e investigación","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":80002,"budget_2012":0,"change":2,"budget_2013":1300000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":97,"tram":3454,"empreses":13,"variacio":44.4},{"name":"Seguridad e investigación","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":80003,"budget_2012":0,"change":3,"budget_2013":200000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":97,"tram":486,"empreses":2,"variacio":0.0},{"name":"Seguridad e investigación","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":80004,"budget_2012":0,"change":4,"budget_2013":100000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":97,"tram":92,"empreses":1,"variacio":0},{"name":"Servicios a edificios y jardinería","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":81001,"budget_2012":0,"change":1,"budget_2013":273900000,"department":"MICROEMPRESA","discretion":"PROVA","sector":2866,"tram":94088,"empreses":2739,"variacio":86.2},{"name":"Servicios a edificios y jardinería","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":81002,"budget_2012":0,"change":2,"budget_2013":10400000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":2866,"tram":3454,"empreses":104,"variacio":57.6},{"name":"Servicios a edificios y jardinería","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":81003,"budget_2012":0,"change":3,"budget_2013":1900000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":2866,"tram":486,"empreses":19,"variacio":46.2},{"name":"Servicios a edificios y jardinería","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":81004,"budget_2012":0,"change":4,"budget_2013":400000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":2866,"tram":92,"empreses":4,"variacio":33.3},{"name":"Servicios administrativos y auxiliares","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":82001,"budget_2012":0,"change":1,"budget_2013":311900000,"department":"MICROEMPRESA","discretion":"PROVA","sector":3177,"tram":94088,"empreses":3119,"variacio":28.1},{"name":"Servicios administrativos y auxiliares","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":82002,"budget_2012":0,"change":2,"budget_2013":4800000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":3177,"tram":3454,"empreses":48,"variacio":-4.0},{"name":"Servicios administrativos y auxiliares","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":82003,"budget_2012":0,"change":3,"budget_2013":900000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":3177,"tram":486,"empreses":9,"variacio":80.0},{"name":"Servicios administrativos y auxiliares","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":82004,"budget_2012":0,"change":4,"budget_2013":100000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":3177,"tram":92,"empreses":1,"variacio":0.0},{"name":"Educación","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":85001,"budget_2012":0,"change":1,"budget_2013":218800000,"department":"MICROEMPRESA","discretion":"PROVA","sector":2371,"tram":94088,"empreses":2188,"variacio":57.0},{"name":"Educación","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":85002,"budget_2012":0,"change":2,"budget_2013":12100000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":2371,"tram":3454,"empreses":121,"variacio":-19.9},{"name":"Educación","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":85003,"budget_2012":0,"change":3,"budget_2013":5700000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":2371,"tram":486,"empreses":57,"variacio":46.2},{"name":"Educación","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":85004,"budget_2012":0,"change":4,"budget_2013":500000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":2371,"tram":92,"empreses":5,"variacio":0.0},{"name":"Sanidad","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":86001,"budget_2012":0,"change":1,"budget_2013":418900000,"department":"MICROEMPRESA","discretion":"PROVA","sector":4253,"tram":94088,"empreses":4189,"variacio":16.6},{"name":"Sanidad","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":86002,"budget_2012":0,"change":2,"budget_2013":5700000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":4253,"tram":3454,"empreses":57,"variacio":3.6},{"name":"Sanidad","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":86003,"budget_2012":0,"change":3,"budget_2013":200000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":4253,"tram":486,"empreses":2,"variacio":-80.0},{"name":"Sanidad","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":86004,"budget_2012":0,"change":4,"budget_2013":500000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":4253,"tram":92,"empreses":5,"variacio":-50.0},{"name":"Servicios sociales con alojamiento","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":87001,"budget_2012":0,"change":1,"budget_2013":2500000,"department":"MICROEMPRESA","discretion":"PROVA","sector":59,"tram":94088,"empreses":25,"variacio":-3.8},{"name":"Servicios sociales con alojamiento","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":87002,"budget_2012":0,"change":2,"budget_2013":2000000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":59,"tram":3454,"empreses":20,"variacio":-9.1},{"name":"Servicios sociales con alojamiento","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":87003,"budget_2012":0,"change":3,"budget_2013":1100000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":59,"tram":486,"empreses":11,"variacio":0.0},{"name":"Servicios sociales con alojamiento","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":87004,"budget_2012":0,"change":4,"budget_2013":300000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":59,"tram":92,"empreses":3,"variacio":0},{"name":"Servicios sociales sin alojamiento","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":88001,"budget_2012":0,"change":1,"budget_2013":9600000,"department":"MICROEMPRESA","discretion":"PROVA","sector":121,"tram":94088,"empreses":96,"variacio":88.2},{"name":"Servicios sociales sin alojamiento","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":88002,"budget_2012":0,"change":2,"budget_2013":1300000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":121,"tram":3454,"empreses":13,"variacio":-35.0},{"name":"Servicios sociales sin alojamiento","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":88003,"budget_2012":0,"change":3,"budget_2013":1100000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":121,"tram":486,"empreses":11,"variacio":266.7},{"name":"Servicios sociales sin alojamiento","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":88004,"budget_2012":0,"change":4,"budget_2013":100000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":121,"tram":92,"empreses":1,"variacio":-50.0},{"name":"Arte y espectáculos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":90001,"budget_2012":0,"change":1,"budget_2013":133900000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1374,"tram":94088,"empreses":1339,"variacio":95.2},{"name":"Arte y espectáculos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":90002,"budget_2012":0,"change":2,"budget_2013":2300000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":1374,"tram":3454,"empreses":23,"variacio":76.9},{"name":"Arte y espectáculos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":90003,"budget_2012":0,"change":3,"budget_2013":1000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":1374,"tram":486,"empreses":10,"variacio":11.1},{"name":"Arte y espectáculos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":90004,"budget_2012":0,"change":4,"budget_2013":200000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1374,"tram":92,"empreses":2,"variacio":0},{"name":"Act. culturales","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":91001,"budget_2012":0,"change":1,"budget_2013":12200000,"department":"MICROEMPRESA","discretion":"PROVA","sector":131,"tram":94088,"empreses":122,"variacio":22.0},{"name":"Act. culturales","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":91002,"budget_2012":0,"change":2,"budget_2013":800000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":131,"tram":3454,"empreses":8,"variacio":-20.0},{"name":"Act. culturales","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":91003,"budget_2012":0,"change":3,"budget_2013":100000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":131,"tram":486,"empreses":1,"variacio":-80.0},{"name":"Act. culturales","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":91004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":131,"tram":92,"empreses":0,"variacio":0},{"name":"Juegos de azar y apuestas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":92001,"budget_2012":0,"change":1,"budget_2013":21900000,"department":"MICROEMPRESA","discretion":"PROVA","sector":235,"tram":94088,"empreses":219,"variacio":-26.5},{"name":"Juegos de azar y apuestas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":92002,"budget_2012":0,"change":2,"budget_2013":1300000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":235,"tram":3454,"empreses":13,"variacio":-45.8},{"name":"Juegos de azar y apuestas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":92003,"budget_2012":0,"change":3,"budget_2013":300000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":235,"tram":486,"empreses":3,"variacio":-25.0},{"name":"Juegos de azar y apuestas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":92004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":235,"tram":92,"empreses":0,"variacio":0},{"name":"Deporte y entretenimiento","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":93001,"budget_2012":0,"change":1,"budget_2013":145200000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1566,"tram":94088,"empreses":1452,"variacio":54.1},{"name":"Deporte y entretenimiento","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":93002,"budget_2012":0,"change":2,"budget_2013":8500000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":1566,"tram":3454,"empreses":85,"variacio":1.2},{"name":"Deporte y entretenimiento","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":93003,"budget_2012":0,"change":3,"budget_2013":2300000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":1566,"tram":486,"empreses":23,"variacio":53.3},{"name":"Deporte y entretenimiento","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":93004,"budget_2012":0,"change":4,"budget_2013":600000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1566,"tram":92,"empreses":6,"variacio":0},{"name":"Act. asociativas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":94001,"budget_2012":0,"change":1,"budget_2013":87400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":923,"tram":94088,"empreses":874,"variacio":35.9},{"name":"Act. asociativas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":94002,"budget_2012":0,"change":2,"budget_2013":3900000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":923,"tram":3454,"empreses":39,"variacio":-29.1},{"name":"Act. asociativas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":94003,"budget_2012":0,"change":3,"budget_2013":900000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":923,"tram":486,"empreses":9,"variacio":-10.0},{"name":"Act. asociativas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":94004,"budget_2012":0,"change":4,"budget_2013":100000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":923,"tram":92,"empreses":1,"variacio":0},{"name":"Servicios de reparaciones","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":95001,"budget_2012":0,"change":1,"budget_2013":82800000,"department":"MICROEMPRESA","discretion":"PROVA","sector":833,"tram":94088,"empreses":828,"variacio":17.9},{"name":"Servicios de reparaciones","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":95002,"budget_2012":0,"change":2,"budget_2013":500000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":833,"tram":3454,"empreses":5,"variacio":25.0},{"name":"Servicios de reparaciones","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":95003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":833,"tram":486,"empreses":0,"variacio":0},{"name":"Servicios de reparaciones","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":95004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":833,"tram":92,"empreses":0,"variacio":0},{"name":"Servicios personales diversos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":96001,"budget_2012":0,"change":1,"budget_2013":372400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":3750,"tram":94088,"empreses":3724,"variacio":38.9},{"name":"Servicios personales diversos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":96002,"budget_2012":0,"change":2,"budget_2013":2300000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":3750,"tram":3454,"empreses":23,"variacio":-4.2},{"name":"Servicios personales diversos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":96003,"budget_2012":0,"change":3,"budget_2013":300000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":3750,"tram":486,"empreses":3,"variacio":50.0},{"name":"Servicios personales diversos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":96004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":3750,"tram":92,"empreses":0,"variacio":0}];
  
//Llista de categories
nytg.category_list = ["PEQUEÑA-EMPRESA","MEDIANA-EMPRESA","GRAN-EMPRESA","MICROEMPRESA"];

//Dades relacionades amb cada categoria
  nytg.category_data = [{"label":"PEQUEÑA-EMPRESA","total":31608000,"num_children":72,"short_label":"PEQUEÑA-EMPRESA"},{"label":"MEDIANA-EMPRESA","total":519490000,"num_children":53,"short_label":"MEDIANA-EMPRESA"},{"label":"GRAN-EMPRESA","total":137381000,"num_children":26,"short_label":"GRAN-EMPRESA"},{"label":"MICROEMPRESA","total":74280000,"num_children":76,"short_label":"MICROEMPRESA"}];
	
	
  <?php }else{ ?>
  nytg.budget_array_data = [{"name":"Antracita, hulla y lignito","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":5001,"budget_2012":0,"change":1,"budget_2013":000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":0,"tram":135506,"empreses":0,"variacio":-100.0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Antracita, hulla y lignito","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":5002,"budget_2012":0,"change":2,"budget_2013":000000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":0,"tram":115229,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Antracita, hulla y lignito","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":5003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":0,"tram":84588,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Antracita, hulla y lignito","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":5004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":0,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Crudo de petróleo y gas natural","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":6001,"budget_2012":0,"change":1,"budget_2013":100000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1,"tram":135506,"empreses":1,"variacio":0,"percent_total":"< 0.01","percent_sector":"100.00","percent_tram":"< 0.01"},{"name":"Crudo de petróleo y gas natural","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":6002,"budget_2012":0,"change":2,"budget_2013":000000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":1,"tram":115229,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Crudo de petróleo y gas natural","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":6003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":1,"tram":84588,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Crudo de petróleo y gas natural","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":6004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Minerales metálicos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":7001,"budget_2012":0,"change":1,"budget_2013":000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":0,"tram":135506,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Minerales metálicos","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":7002,"budget_2012":0,"change":2,"budget_2013":000000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":0,"tram":115229,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Minerales metálicos","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":7003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":0,"tram":84588,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Minerales metálicos","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":7004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":0,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Industrias extractivas diversas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":8001,"budget_2012":0,"change":1,"budget_2013":14400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":393,"tram":135506,"empreses":144,"variacio":-33.5,"percent_total":"0.03","percent_sector":"36.76","percent_tram":"0.11"},{"name":"Industrias extractivas diversas","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":8002,"budget_2012":0,"change":2,"budget_2013":24900000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":393,"tram":115229,"empreses":249,"variacio":9.7,"percent_total":"0.06","percent_sector":"63.24","percent_tram":"0.22"},{"name":"Industrias extractivas diversas","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":8003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":393,"tram":84588,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Industrias extractivas diversas","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":8004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":393,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Auxiliares a las industrias extractivas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":9001,"budget_2012":0,"change":1,"budget_2013":300000,"department":"MICROEMPRESA","discretion":"PROVA","sector":3,"tram":135506,"empreses":3,"variacio":100.0,"percent_total":"< 0.01","percent_sector":"100.00","percent_tram":"< 0.01"},{"name":"Auxiliares a las industrias extractivas","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":9002,"budget_2012":0,"change":2,"budget_2013":000000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":3,"tram":115229,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Auxiliares a las industrias extractivas","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":9003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":3,"tram":84588,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Auxiliares a las industrias extractivas","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":9004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":3,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Alimentación","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":10001,"budget_2012":0,"change":1,"budget_2013":133700000,"department":"MICROEMPRESA","discretion":"PROVA","sector":4141,"tram":135506,"empreses":1337,"variacio":0.2,"percent_total":"0.32","percent_sector":"32.28","percent_tram":"0.99"},{"name":"Alimentación","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":10002,"budget_2012":0,"change":2,"budget_2013":197700000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":4141,"tram":115229,"empreses":1977,"variacio":9.0,"percent_total":"0.47","percent_sector":"47.73","percent_tram":"1.72"},{"name":"Alimentación","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":10003,"budget_2012":0,"change":3,"budget_2013":82800000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":4141,"tram":84588,"empreses":828,"variacio":-32.3,"percent_total":"0.20","percent_sector":"19.99","percent_tram":"0.98"},{"name":"Alimentación","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":10004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":4141,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Bebidas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":11001,"budget_2012":0,"change":1,"budget_2013":31600000,"department":"MICROEMPRESA","discretion":"PROVA","sector":847,"tram":135506,"empreses":316,"variacio":-0.2,"percent_total":"0.07","percent_sector":"37.34","percent_tram":"0.23"},{"name":"Bebidas","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":11002,"budget_2012":0,"change":2,"budget_2013":40700000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":847,"tram":115229,"empreses":407,"variacio":15.1,"percent_total":"0.10","percent_sector":"48.01","percent_tram":"0.35"},{"name":"Bebidas","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":11003,"budget_2012":0,"change":3,"budget_2013":12400000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":847,"tram":84588,"empreses":124,"variacio":-69.9,"percent_total":"0.03","percent_sector":"14.65","percent_tram":"0.15"},{"name":"Bebidas","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":11004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":847,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Tabaco","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":12001,"budget_2012":0,"change":1,"budget_2013":000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":0,"tram":135506,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Tabaco","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":12002,"budget_2012":0,"change":2,"budget_2013":000000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":0,"tram":115229,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Tabaco","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":12003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":0,"tram":84588,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Tabaco","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":12004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":0,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Textil","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":13001,"budget_2012":0,"change":1,"budget_2013":21600000,"department":"MICROEMPRESA","discretion":"PROVA","sector":372,"tram":135506,"empreses":216,"variacio":7.6,"percent_total":"0.05","percent_sector":"58.14","percent_tram":"0.16"},{"name":"Textil","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":13002,"budget_2012":0,"change":2,"budget_2013":15600000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":372,"tram":115229,"empreses":156,"variacio":98.4,"percent_total":"0.04","percent_sector":"41.86","percent_tram":"0.14"},{"name":"Textil","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":13003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":372,"tram":84588,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Textil","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":13004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":372,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Confección","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":14001,"budget_2012":0,"change":1,"budget_2013":26500000,"department":"MICROEMPRESA","discretion":"PROVA","sector":355,"tram":135506,"empreses":265,"variacio":12.8,"percent_total":"0.06","percent_sector":"74.65","percent_tram":"0.20"},{"name":"Confección","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":14002,"budget_2012":0,"change":2,"budget_2013":9000000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":355,"tram":115229,"empreses":90,"variacio":-38.8,"percent_total":"0.02","percent_sector":"25.35","percent_tram":"0.08"},{"name":"Confección","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":14003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":355,"tram":84588,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Confección","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":14004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":355,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Cuero y calzado","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":15001,"budget_2012":0,"change":1,"budget_2013":15300000,"department":"MICROEMPRESA","discretion":"PROVA","sector":932,"tram":135506,"empreses":153,"variacio":-51.4,"percent_total":"0.04","percent_sector":"16.37","percent_tram":"0.11"},{"name":"Cuero y calzado","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":15002,"budget_2012":0,"change":2,"budget_2013":38800000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":932,"tram":115229,"empreses":388,"variacio":-56.2,"percent_total":"0.09","percent_sector":"41.60","percent_tram":"0.34"},{"name":"Cuero y calzado","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":15003,"budget_2012":0,"change":3,"budget_2013":39200000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":932,"tram":84588,"empreses":392,"variacio":25.9,"percent_total":"0.09","percent_sector":"42.03","percent_tram":"0.46"},{"name":"Cuero y calzado","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":15004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":932,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Madera y corcho","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":16001,"budget_2012":0,"change":1,"budget_2013":78500000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1390,"tram":135506,"empreses":785,"variacio":-26.3,"percent_total":"0.19","percent_sector":"56.48","percent_tram":"0.58"},{"name":"Madera y corcho","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":16002,"budget_2012":0,"change":2,"budget_2013":60500000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":1390,"tram":115229,"empreses":605,"variacio":4.0,"percent_total":"0.14","percent_sector":"43.52","percent_tram":"0.52"},{"name":"Madera y corcho","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":16003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":1390,"tram":84588,"empreses":0,"variacio":-100.0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Madera y corcho","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":16004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1390,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Papel","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":17001,"budget_2012":0,"change":1,"budget_2013":2400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":114,"tram":135506,"empreses":24,"variacio":-63.2,"percent_total":"0.01","percent_sector":"21.35","percent_tram":"0.02"},{"name":"Papel","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":17002,"budget_2012":0,"change":2,"budget_2013":8900000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":114,"tram":115229,"empreses":89,"variacio":32.7,"percent_total":"0.02","percent_sector":"78.65","percent_tram":"0.08"},{"name":"Papel","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":17003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":114,"tram":84588,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Papel","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":17004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":114,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Artes gráficas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":18001,"budget_2012":0,"change":1,"budget_2013":61000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1106,"tram":135506,"empreses":610,"variacio":-13.5,"percent_total":"0.14","percent_sector":"55.18","percent_tram":"0.45"},{"name":"Artes gráficas","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":18002,"budget_2012":0,"change":2,"budget_2013":49600000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":1106,"tram":115229,"empreses":496,"variacio":18.0,"percent_total":"0.12","percent_sector":"44.82","percent_tram":"0.43"},{"name":"Artes gráficas","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":18003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":1106,"tram":84588,"empreses":0,"variacio":-100.0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Artes gráficas","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":18004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1106,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Coquerías y refino de petróleo","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":19001,"budget_2012":0,"change":1,"budget_2013":000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":0,"tram":135506,"empreses":0,"variacio":-100.0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Coquerías y refino de petróleo","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":19002,"budget_2012":0,"change":2,"budget_2013":000000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":0,"tram":115229,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Coquerías y refino de petróleo","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":19003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":0,"tram":84588,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Coquerías y refino de petróleo","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":19004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":0,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Ind. química","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":20001,"budget_2012":0,"change":1,"budget_2013":9100000,"department":"MICROEMPRESA","discretion":"PROVA","sector":239,"tram":135506,"empreses":91,"variacio":-48.5,"percent_total":"0.02","percent_sector":"38.24","percent_tram":"0.07"},{"name":"Ind. química","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":20002,"budget_2012":0,"change":2,"budget_2013":14800000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":239,"tram":115229,"empreses":148,"variacio":7.1,"percent_total":"0.04","percent_sector":"61.76","percent_tram":"0.13"},{"name":"Ind. química","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":20003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":239,"tram":84588,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Ind. química","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":20004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":239,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Productos farmacéuticos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":21001,"budget_2012":0,"change":1,"budget_2013":6700000,"department":"MICROEMPRESA","discretion":"PROVA","sector":140,"tram":135506,"empreses":67,"variacio":-22.3,"percent_total":"0.02","percent_sector":"47.74","percent_tram":"0.05"},{"name":"Productos farmacéuticos","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":21002,"budget_2012":0,"change":2,"budget_2013":7300000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":140,"tram":115229,"empreses":73,"variacio":73.2,"percent_total":"0.02","percent_sector":"52.26","percent_tram":"0.06"},{"name":"Productos farmacéuticos","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":21003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":140,"tram":84588,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Productos farmacéuticos","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":21004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":140,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Caucho y plástico","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":22001,"budget_2012":0,"change":1,"budget_2013":4800000,"department":"MICROEMPRESA","discretion":"PROVA","sector":76,"tram":135506,"empreses":48,"variacio":32.4,"percent_total":"0.01","percent_sector":"63.29","percent_tram":"0.04"},{"name":"Caucho y plástico","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":22002,"budget_2012":0,"change":2,"budget_2013":2800000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":76,"tram":115229,"empreses":28,"variacio":-39.6,"percent_total":"0.01","percent_sector":"36.71","percent_tram":"0.02"},{"name":"Caucho y plástico","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":22003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":76,"tram":84588,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Caucho y plástico","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":22004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":76,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Minerales no metálicos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":23001,"budget_2012":0,"change":1,"budget_2013":64600000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1322,"tram":135506,"empreses":646,"variacio":-13.8,"percent_total":"0.15","percent_sector":"48.86","percent_tram":"0.48"},{"name":"Minerales no metálicos","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":23002,"budget_2012":0,"change":2,"budget_2013":65900000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":1322,"tram":115229,"empreses":659,"variacio":-17.2,"percent_total":"0.16","percent_sector":"49.88","percent_tram":"0.57"},{"name":"Minerales no metálicos","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":23003,"budget_2012":0,"change":3,"budget_2013":1700000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":1322,"tram":84588,"empreses":17,"variacio":-94.4,"percent_total":"< 0.01","percent_sector":"1.26","percent_tram":"0.02"},{"name":"Minerales no metálicos","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":23004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1322,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Metalurgia","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":24001,"budget_2012":0,"change":1,"budget_2013":6100000,"department":"MICROEMPRESA","discretion":"PROVA","sector":259,"tram":135506,"empreses":61,"variacio":-59.4,"percent_total":"0.01","percent_sector":"23.71","percent_tram":"0.05"},{"name":"Metalurgia","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":24002,"budget_2012":0,"change":2,"budget_2013":19700000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":259,"tram":115229,"empreses":197,"variacio":15.3,"percent_total":"0.05","percent_sector":"76.29","percent_tram":"0.17"},{"name":"Metalurgia","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":24003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":259,"tram":84588,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Metalurgia","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":24004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":259,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Productos metálicos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":25001,"budget_2012":0,"change":1,"budget_2013":164800000,"department":"MICROEMPRESA","discretion":"PROVA","sector":2880,"tram":135506,"empreses":1648,"variacio":15.4,"percent_total":"0.39","percent_sector":"57.24","percent_tram":"1.22"},{"name":"Productos metálicos","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":25002,"budget_2012":0,"change":2,"budget_2013":114800000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":2880,"tram":115229,"empreses":1148,"variacio":35.5,"percent_total":"0.27","percent_sector":"39.85","percent_tram":"1.00"},{"name":"Productos metálicos","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":25003,"budget_2012":0,"change":3,"budget_2013":8400000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":2880,"tram":84588,"empreses":84,"variacio":-9.9,"percent_total":"0.02","percent_sector":"2.91","percent_tram":"0.10"},{"name":"Productos metálicos","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":25004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":2880,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Productos informáticos, electrónicos y ópticos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":26001,"budget_2012":0,"change":1,"budget_2013":2800000,"department":"MICROEMPRESA","discretion":"PROVA","sector":84,"tram":135506,"empreses":28,"variacio":75.6,"percent_total":"0.01","percent_sector":"33.35","percent_tram":"0.02"},{"name":"Productos informáticos, electrónicos y ópticos","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":26002,"budget_2012":0,"change":2,"budget_2013":5600000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":84,"tram":115229,"empreses":56,"variacio":192.4,"percent_total":"0.01","percent_sector":"66.65","percent_tram":"0.05"},{"name":"Productos informáticos, electrónicos y ópticos","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":26003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":84,"tram":84588,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Productos informáticos, electrónicos y ópticos","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":26004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":84,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Material y equipo eléctrico","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":27001,"budget_2012":0,"change":1,"budget_2013":5000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":50,"tram":135506,"empreses":50,"variacio":-13.2,"percent_total":"0.01","percent_sector":"100.00","percent_tram":"0.04"},{"name":"Material y equipo eléctrico","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":27002,"budget_2012":0,"change":2,"budget_2013":000000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":50,"tram":115229,"empreses":0,"variacio":-100.0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Material y equipo eléctrico","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":27003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":50,"tram":84588,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Material y equipo eléctrico","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":27004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":50,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Maquinarias y equipos diversos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":28001,"budget_2012":0,"change":1,"budget_2013":11500000,"department":"MICROEMPRESA","discretion":"PROVA","sector":424,"tram":135506,"empreses":115,"variacio":-44.9,"percent_total":"0.03","percent_sector":"27.19","percent_tram":"0.09"},{"name":"Maquinarias y equipos diversos","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":28002,"budget_2012":0,"change":2,"budget_2013":14500000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":424,"tram":115229,"empreses":145,"variacio":-43.7,"percent_total":"0.03","percent_sector":"34.31","percent_tram":"0.13"},{"name":"Maquinarias y equipos diversos","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":28003,"budget_2012":0,"change":3,"budget_2013":16300000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":424,"tram":84588,"empreses":163,"variacio":-20.5,"percent_total":"0.04","percent_sector":"38.50","percent_tram":"0.19"},{"name":"Maquinarias y equipos diversos","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":28004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":424,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Vehículos de motor y remolques","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":29001,"budget_2012":0,"change":1,"budget_2013":1100000,"department":"MICROEMPRESA","discretion":"PROVA","sector":11,"tram":135506,"empreses":11,"variacio":-27.6,"percent_total":"< 0.01","percent_sector":"100.00","percent_tram":"0.01"},{"name":"Vehículos de motor y remolques","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":29002,"budget_2012":0,"change":2,"budget_2013":000000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":11,"tram":115229,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Vehículos de motor y remolques","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":29003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":11,"tram":84588,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Vehículos de motor y remolques","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":29004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":11,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Material diverso de transporte","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":30001,"budget_2012":0,"change":1,"budget_2013":39900000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1255,"tram":135506,"empreses":399,"variacio":-45.9,"percent_total":"0.09","percent_sector":"31.81","percent_tram":"0.29"},{"name":"Material diverso de transporte","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":30002,"budget_2012":0,"change":2,"budget_2013":51800000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":1255,"tram":115229,"empreses":518,"variacio":2.6,"percent_total":"0.12","percent_sector":"41.30","percent_tram":"0.45"},{"name":"Material diverso de transporte","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":30003,"budget_2012":0,"change":3,"budget_2013":33800000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":1255,"tram":84588,"empreses":338,"variacio":214.1,"percent_total":"0.08","percent_sector":"26.89","percent_tram":"0.40"},{"name":"Material diverso de transporte","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":30004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1255,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Muebles","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":31001,"budget_2012":0,"change":1,"budget_2013":62200000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1161,"tram":135506,"empreses":622,"variacio":-20.2,"percent_total":"0.15","percent_sector":"53.56","percent_tram":"0.46"},{"name":"Muebles","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":31002,"budget_2012":0,"change":2,"budget_2013":47700000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":1161,"tram":115229,"empreses":477,"variacio":8.8,"percent_total":"0.11","percent_sector":"41.10","percent_tram":"0.41"},{"name":"Muebles","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":31003,"budget_2012":0,"change":3,"budget_2013":6200000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":1161,"tram":84588,"empreses":62,"variacio":0,"percent_total":"0.01","percent_sector":"5.34","percent_tram":"0.07"},{"name":"Muebles","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":31004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1161,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Manufacturas diversas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":32001,"budget_2012":0,"change":1,"budget_2013":20000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":749,"tram":135506,"empreses":200,"variacio":-24.4,"percent_total":"0.05","percent_sector":"26.75","percent_tram":"0.15"},{"name":"Manufacturas diversas","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":32002,"budget_2012":0,"change":2,"budget_2013":21200000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":749,"tram":115229,"empreses":212,"variacio":-23.4,"percent_total":"0.05","percent_sector":"28.32","percent_tram":"0.18"},{"name":"Manufacturas diversas","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":32003,"budget_2012":0,"change":3,"budget_2013":24900000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":749,"tram":84588,"empreses":249,"variacio":-0.4,"percent_total":"0.06","percent_sector":"33.22","percent_tram":"0.29"},{"name":"Manufacturas diversas","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":32004,"budget_2012":0,"change":4,"budget_2013":8800000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":749,"tram":86261,"empreses":88,"variacio":0,"percent_total":"0.02","percent_sector":"11.71","percent_tram":"0.10"},{"name":"Reparación e instalación de maquinaria","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":33001,"budget_2012":0,"change":1,"budget_2013":175600000,"department":"MICROEMPRESA","discretion":"PROVA","sector":3875,"tram":135506,"empreses":1756,"variacio":123.6,"percent_total":"0.42","percent_sector":"45.31","percent_tram":"1.30"},{"name":"Reparación e instalación de maquinaria","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":33002,"budget_2012":0,"change":2,"budget_2013":139200000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":3875,"tram":115229,"empreses":1392,"variacio":122.9,"percent_total":"0.33","percent_sector":"35.92","percent_tram":"1.21"},{"name":"Reparación e instalación de maquinaria","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":33003,"budget_2012":0,"change":3,"budget_2013":72700000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":3875,"tram":84588,"empreses":727,"variacio":37.7,"percent_total":"0.17","percent_sector":"18.77","percent_tram":"0.86"},{"name":"Reparación e instalación de maquinaria","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":33004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":3875,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Suministro energético","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":35001,"budget_2012":0,"change":1,"budget_2013":5000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":870,"tram":135506,"empreses":50,"variacio":-14.7,"percent_total":"0.01","percent_sector":"5.77","percent_tram":"0.04"},{"name":"Suministro energético","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":35002,"budget_2012":0,"change":2,"budget_2013":14300000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":870,"tram":115229,"empreses":143,"variacio":-40.1,"percent_total":"0.03","percent_sector":"16.38","percent_tram":"0.12"},{"name":"Suministro energético","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":35003,"budget_2012":0,"change":3,"budget_2013":32900000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":870,"tram":84588,"empreses":329,"variacio":0,"percent_total":"0.08","percent_sector":"37.84","percent_tram":"0.39"},{"name":"Suministro energético","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":35004,"budget_2012":0,"change":4,"budget_2013":34800000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":870,"tram":86261,"empreses":348,"variacio":-63.2,"percent_total":"0.08","percent_sector":"40.01","percent_tram":"0.40"},{"name":"Captación, depuración y distribución de agua","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":36001,"budget_2012":0,"change":1,"budget_2013":18100000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1477,"tram":135506,"empreses":181,"variacio":-4.3,"percent_total":"0.04","percent_sector":"12.27","percent_tram":"0.13"},{"name":"Captación, depuración y distribución de agua","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":36002,"budget_2012":0,"change":2,"budget_2013":27700000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":1477,"tram":115229,"empreses":277,"variacio":16.8,"percent_total":"0.07","percent_sector":"18.75","percent_tram":"0.24"},{"name":"Captación, depuración y distribución de agua","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":36003,"budget_2012":0,"change":3,"budget_2013":50000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":1477,"tram":84588,"empreses":500,"variacio":23.3,"percent_total":"0.12","percent_sector":"33.85","percent_tram":"0.59"},{"name":"Captación, depuración y distribución de agua","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":36004,"budget_2012":0,"change":4,"budget_2013":51900000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1477,"tram":86261,"empreses":519,"variacio":2.6,"percent_total":"0.12","percent_sector":"35.13","percent_tram":"0.60"},{"name":"Recogida y tratamiento de aguas residuales","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":37001,"budget_2012":0,"change":1,"budget_2013":3600000,"department":"MICROEMPRESA","discretion":"PROVA","sector":229,"tram":135506,"empreses":36,"variacio":-22.8,"percent_total":"0.01","percent_sector":"15.66","percent_tram":"0.03"},{"name":"Recogida y tratamiento de aguas residuales","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":37002,"budget_2012":0,"change":2,"budget_2013":19300000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":229,"tram":115229,"empreses":193,"variacio":79.0,"percent_total":"0.05","percent_sector":"84.34","percent_tram":"0.17"},{"name":"Recogida y tratamiento de aguas residuales","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":37003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":229,"tram":84588,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Recogida y tratamiento de aguas residuales","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":37004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":229,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Recogida y tratamiento de residuos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":38001,"budget_2012":0,"change":1,"budget_2013":11500000,"department":"MICROEMPRESA","discretion":"PROVA","sector":2866,"tram":135506,"empreses":115,"variacio":-1.6,"percent_total":"0.03","percent_sector":"4.01","percent_tram":"0.08"},{"name":"Recogida y tratamiento de residuos","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":38002,"budget_2012":0,"change":2,"budget_2013":55100000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":2866,"tram":115229,"empreses":551,"variacio":32.8,"percent_total":"0.13","percent_sector":"19.23","percent_tram":"0.48"},{"name":"Recogida y tratamiento de residuos","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":38003,"budget_2012":0,"change":3,"budget_2013":80600000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":2866,"tram":84588,"empreses":806,"variacio":12.6,"percent_total":"0.19","percent_sector":"28.12","percent_tram":"0.95"},{"name":"Recogida y tratamiento de residuos","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":38004,"budget_2012":0,"change":4,"budget_2013":139400000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":2866,"tram":86261,"empreses":1394,"variacio":-1.3,"percent_total":"0.33","percent_sector":"48.65","percent_tram":"1.62"},{"name":"Descontaminación","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":39001,"budget_2012":0,"change":1,"budget_2013":700000,"department":"MICROEMPRESA","discretion":"PROVA","sector":7,"tram":135506,"empreses":7,"variacio":16.0,"percent_total":"< 0.01","percent_sector":"100.00","percent_tram":"0.01"},{"name":"Descontaminación","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":39002,"budget_2012":0,"change":2,"budget_2013":000000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":7,"tram":115229,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Descontaminación","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":39003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":7,"tram":84588,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Descontaminación","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":39004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":7,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Construcción de edificios","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":41001,"budget_2012":0,"change":1,"budget_2013":1135700000,"department":"MICROEMPRESA","discretion":"PROVA","sector":26740,"tram":135506,"empreses":11357,"variacio":2.8,"percent_total":"2.69","percent_sector":"42.47","percent_tram":"8.38"},{"name":"Construcción de edificios","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":41002,"budget_2012":0,"change":2,"budget_2013":1164200000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":26740,"tram":115229,"empreses":11642,"variacio":36.8,"percent_total":"2.76","percent_sector":"43.54","percent_tram":"10.10"},{"name":"Construcción de edificios","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":41003,"budget_2012":0,"change":3,"budget_2013":374200000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":26740,"tram":84588,"empreses":3742,"variacio":18.6,"percent_total":"0.89","percent_sector":"13.99","percent_tram":"4.42"},{"name":"Construcción de edificios","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":41004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":26740,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Ingeniería civil","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":42001,"budget_2012":0,"change":1,"budget_2013":24000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1225,"tram":135506,"empreses":240,"variacio":-50.2,"percent_total":"0.06","percent_sector":"19.63","percent_tram":"0.18"},{"name":"Ingeniería civil","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":42002,"budget_2012":0,"change":2,"budget_2013":46900000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":1225,"tram":115229,"empreses":469,"variacio":23.3,"percent_total":"0.11","percent_sector":"38.26","percent_tram":"0.41"},{"name":"Ingeniería civil","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":42003,"budget_2012":0,"change":3,"budget_2013":10100000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":1225,"tram":84588,"empreses":101,"variacio":-47.3,"percent_total":"0.02","percent_sector":"8.23","percent_tram":"0.12"},{"name":"Ingeniería civil","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":42004,"budget_2012":0,"change":4,"budget_2013":41500000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1225,"tram":86261,"empreses":415,"variacio":-46.0,"percent_total":"0.10","percent_sector":"33.88","percent_tram":"0.48"},{"name":"Construcción especializada","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":43001,"budget_2012":0,"change":1,"budget_2013":1117100000,"department":"MICROEMPRESA","discretion":"PROVA","sector":24665,"tram":135506,"empreses":11171,"variacio":1.5,"percent_total":"2.65","percent_sector":"45.29","percent_tram":"8.24"},{"name":"Construcción especializada","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":43002,"budget_2012":0,"change":2,"budget_2013":973200000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":24665,"tram":115229,"empreses":9732,"variacio":31.9,"percent_total":"2.31","percent_sector":"39.46","percent_tram":"8.45"},{"name":"Construcción especializada","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":43003,"budget_2012":0,"change":3,"budget_2013":376100000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":24665,"tram":84588,"empreses":3761,"variacio":39.2,"percent_total":"0.89","percent_sector":"15.25","percent_tram":"4.45"},{"name":"Construcción especializada","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":43004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":24665,"tram":86261,"empreses":0,"variacio":-100.0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Venta y reparación de vehículos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":45001,"budget_2012":0,"change":1,"budget_2013":358100000,"department":"MICROEMPRESA","discretion":"PROVA","sector":8299,"tram":135506,"empreses":3581,"variacio":3.7,"percent_total":"0.85","percent_sector":"43.15","percent_tram":"2.64"},{"name":"Venta y reparación de vehículos","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":45002,"budget_2012":0,"change":2,"budget_2013":326900000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":8299,"tram":115229,"empreses":3269,"variacio":13.0,"percent_total":"0.78","percent_sector":"39.39","percent_tram":"2.84"},{"name":"Venta y reparación de vehículos","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":45003,"budget_2012":0,"change":3,"budget_2013":144900000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":8299,"tram":84588,"empreses":1449,"variacio":29.7,"percent_total":"0.34","percent_sector":"17.46","percent_tram":"1.71"},{"name":"Venta y reparación de vehículos","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":45004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":8299,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Comercio al por mayor","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":46001,"budget_2012":0,"change":1,"budget_2013":591000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":18115,"tram":135506,"empreses":5910,"variacio":-7.4,"percent_total":"1.40","percent_sector":"32.62","percent_tram":"4.36"},{"name":"Comercio al por mayor","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":46002,"budget_2012":0,"change":2,"budget_2013":794200000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":18115,"tram":115229,"empreses":7942,"variacio":7.9,"percent_total":"1.88","percent_sector":"43.84","percent_tram":"6.89"},{"name":"Comercio al por mayor","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":46003,"budget_2012":0,"change":3,"budget_2013":390400000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":18115,"tram":84588,"empreses":3904,"variacio":46.4,"percent_total":"0.93","percent_sector":"21.55","percent_tram":"4.61"},{"name":"Comercio al por mayor","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":46004,"budget_2012":0,"change":4,"budget_2013":36000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":18115,"tram":86261,"empreses":360,"variacio":0,"percent_total":"0.09","percent_sector":"1.99","percent_tram":"0.42"},{"name":"Comercio al por menor","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":47001,"budget_2012":0,"change":1,"budget_2013":1795500000,"department":"MICROEMPRESA","discretion":"PROVA","sector":49015,"tram":135506,"empreses":17955,"variacio":-15.4,"percent_total":"4.26","percent_sector":"36.63","percent_tram":"13.25"},{"name":"Comercio al por menor","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":47002,"budget_2012":0,"change":2,"budget_2013":1057800000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":49015,"tram":115229,"empreses":10578,"variacio":14.5,"percent_total":"2.51","percent_sector":"21.58","percent_tram":"9.18"},{"name":"Comercio al por menor","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":47003,"budget_2012":0,"change":3,"budget_2013":691600000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":49015,"tram":84588,"empreses":6916,"variacio":44.2,"percent_total":"1.64","percent_sector":"14.11","percent_tram":"8.18"},{"name":"Comercio al por menor","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":47004,"budget_2012":0,"change":4,"budget_2013":1356600000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":49015,"tram":86261,"empreses":13566,"variacio":15.6,"percent_total":"3.22","percent_sector":"27.68","percent_tram":"15.73"},{"name":"Transporte terrestre","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":49001,"budget_2012":0,"change":1,"budget_2013":477800000,"department":"MICROEMPRESA","discretion":"PROVA","sector":11798,"tram":135506,"empreses":4778,"variacio":4.1,"percent_total":"1.13","percent_sector":"40.50","percent_tram":"3.53"},{"name":"Transporte terrestre","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":49002,"budget_2012":0,"change":2,"budget_2013":303600000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":11798,"tram":115229,"empreses":3036,"variacio":-0.9,"percent_total":"0.72","percent_sector":"25.73","percent_tram":"2.63"},{"name":"Transporte terrestre","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":49003,"budget_2012":0,"change":3,"budget_2013":253400000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":11798,"tram":84588,"empreses":2534,"variacio":11.1,"percent_total":"0.60","percent_sector":"21.48","percent_tram":"3.00"},{"name":"Transporte terrestre","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":49004,"budget_2012":0,"change":4,"budget_2013":145000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":11798,"tram":86261,"empreses":1450,"variacio":-11.0,"percent_total":"0.34","percent_sector":"12.29","percent_tram":"1.68"},{"name":"Transporte marítimo","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":50001,"budget_2012":0,"change":1,"budget_2013":103800000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1038,"tram":135506,"empreses":1038,"variacio":48.5,"percent_total":"0.25","percent_sector":"100.00","percent_tram":"0.77"},{"name":"Transporte marítimo","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":50002,"budget_2012":0,"change":2,"budget_2013":000000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":1038,"tram":115229,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Transporte marítimo","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":50003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":1038,"tram":84588,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Transporte marítimo","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":50004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1038,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Transporte aéreo","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":51001,"budget_2012":0,"change":1,"budget_2013":2200000,"department":"MICROEMPRESA","discretion":"PROVA","sector":2472,"tram":135506,"empreses":22,"variacio":-49.7,"percent_total":"0.01","percent_sector":"0.89","percent_tram":"0.02"},{"name":"Transporte aéreo","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":51002,"budget_2012":0,"change":2,"budget_2013":22200000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":2472,"tram":115229,"empreses":222,"variacio":24.6,"percent_total":"0.05","percent_sector":"8.99","percent_tram":"0.19"},{"name":"Transporte aéreo","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":51003,"budget_2012":0,"change":3,"budget_2013":90700000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":2472,"tram":84588,"empreses":907,"variacio":92.6,"percent_total":"0.22","percent_sector":"36.68","percent_tram":"1.07"},{"name":"Transporte aéreo","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":51004,"budget_2012":0,"change":4,"budget_2013":132100000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":2472,"tram":86261,"empreses":1321,"variacio":-38.7,"percent_total":"0.31","percent_sector":"53.44","percent_tram":"1.53"},{"name":"Almacenamiento y act. anexas al transporte","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":52001,"budget_2012":0,"change":1,"budget_2013":58400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":5989,"tram":135506,"empreses":584,"variacio":8.8,"percent_total":"0.14","percent_sector":"9.75","percent_tram":"0.43"},{"name":"Almacenamiento y act. anexas al transporte","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":52002,"budget_2012":0,"change":2,"budget_2013":121100000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":5989,"tram":115229,"empreses":1211,"variacio":-0.2,"percent_total":"0.29","percent_sector":"20.22","percent_tram":"1.05"},{"name":"Almacenamiento y act. anexas al transporte","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":52003,"budget_2012":0,"change":3,"budget_2013":202500000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":5989,"tram":84588,"empreses":2025,"variacio":40.0,"percent_total":"0.48","percent_sector":"33.81","percent_tram":"2.39"},{"name":"Almacenamiento y act. anexas al transporte","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":52004,"budget_2012":0,"change":4,"budget_2013":217000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":5989,"tram":86261,"empreses":2170,"variacio":-14.5,"percent_total":"0.51","percent_sector":"36.22","percent_tram":"2.52"},{"name":"Act. postales y de correos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":53001,"budget_2012":0,"change":1,"budget_2013":8700000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1692,"tram":135506,"empreses":87,"variacio":-27.1,"percent_total":"0.02","percent_sector":"5.12","percent_tram":"0.06"},{"name":"Act. postales y de correos","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":53002,"budget_2012":0,"change":2,"budget_2013":22400000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":1692,"tram":115229,"empreses":224,"variacio":49.7,"percent_total":"0.05","percent_sector":"13.24","percent_tram":"0.19"},{"name":"Act. postales y de correos","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":53003,"budget_2012":0,"change":3,"budget_2013":8100000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":1692,"tram":84588,"empreses":81,"variacio":-43.8,"percent_total":"0.02","percent_sector":"4.79","percent_tram":"0.10"},{"name":"Act. postales y de correos","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":53004,"budget_2012":0,"change":4,"budget_2013":130000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1692,"tram":86261,"empreses":1300,"variacio":35.9,"percent_total":"0.31","percent_sector":"76.85","percent_tram":"1.51"},{"name":"Alojamiento","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":55001,"budget_2012":0,"change":1,"budget_2013":366100000,"department":"MICROEMPRESA","discretion":"PROVA","sector":37086,"tram":135506,"empreses":3661,"variacio":28.5,"percent_total":"0.87","percent_sector":"9.87","percent_tram":"2.70"},{"name":"Alojamiento","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":55002,"budget_2012":0,"change":2,"budget_2013":1020400000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":37086,"tram":115229,"empreses":10204,"variacio":6.3,"percent_total":"2.42","percent_sector":"27.51","percent_tram":"8.86"},{"name":"Alojamiento","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":55003,"budget_2012":0,"change":3,"budget_2013":1248600000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":37086,"tram":84588,"empreses":12486,"variacio":-12.5,"percent_total":"2.96","percent_sector":"33.67","percent_tram":"14.76"},{"name":"Alojamiento","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":55004,"budget_2012":0,"change":4,"budget_2013":1073500000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":37086,"tram":86261,"empreses":10735,"variacio":41.5,"percent_total":"2.55","percent_sector":"28.95","percent_tram":"12.45"},{"name":"Restauración","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":56001,"budget_2012":0,"change":1,"budget_2013":2186400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":40809,"tram":135506,"empreses":21864,"variacio":-0.4,"percent_total":"5.19","percent_sector":"53.58","percent_tram":"16.14"},{"name":"Restauración","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":56002,"budget_2012":0,"change":2,"budget_2013":1351900000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":40809,"tram":115229,"empreses":13519,"variacio":29.6,"percent_total":"3.21","percent_sector":"33.13","percent_tram":"11.73"},{"name":"Restauración","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":56003,"budget_2012":0,"change":3,"budget_2013":495400000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":40809,"tram":84588,"empreses":4954,"variacio":28.2,"percent_total":"1.18","percent_sector":"12.14","percent_tram":"5.86"},{"name":"Restauración","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":56004,"budget_2012":0,"change":4,"budget_2013":47100000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":40809,"tram":86261,"empreses":471,"variacio":-61.5,"percent_total":"0.11","percent_sector":"1.15","percent_tram":"0.55"},{"name":"Edición","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":58001,"budget_2012":0,"change":1,"budget_2013":17300000,"department":"MICROEMPRESA","discretion":"PROVA","sector":815,"tram":135506,"empreses":173,"variacio":-36.2,"percent_total":"0.04","percent_sector":"21.27","percent_tram":"0.13"},{"name":"Edición","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":58002,"budget_2012":0,"change":2,"budget_2013":29300000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":815,"tram":115229,"empreses":293,"variacio":15.5,"percent_total":"0.07","percent_sector":"36.01","percent_tram":"0.25"},{"name":"Edición","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":58003,"budget_2012":0,"change":3,"budget_2013":34800000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":815,"tram":84588,"empreses":348,"variacio":-43.0,"percent_total":"0.08","percent_sector":"42.71","percent_tram":"0.41"},{"name":"Edición","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":58004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":815,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Act. cinematográficas, televisión y sonido","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":59001,"budget_2012":0,"change":1,"budget_2013":15300000,"department":"MICROEMPRESA","discretion":"PROVA","sector":941,"tram":135506,"empreses":153,"variacio":-3.4,"percent_total":"0.04","percent_sector":"16.31","percent_tram":"0.11"},{"name":"Act. cinematográficas, televisión y sonido","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":59002,"budget_2012":0,"change":2,"budget_2013":22600000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":941,"tram":115229,"empreses":226,"variacio":-37.4,"percent_total":"0.05","percent_sector":"23.98","percent_tram":"0.20"},{"name":"Act. cinematográficas, televisión y sonido","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":59003,"budget_2012":0,"change":3,"budget_2013":56200000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":941,"tram":84588,"empreses":562,"variacio":50.4,"percent_total":"0.13","percent_sector":"59.72","percent_tram":"0.66"},{"name":"Act. cinematográficas, televisión y sonido","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":59004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":941,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Programación y emisión de radio y televisión","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":60001,"budget_2012":0,"change":1,"budget_2013":6300000,"department":"MICROEMPRESA","discretion":"PROVA","sector":343,"tram":135506,"empreses":63,"variacio":-25.9,"percent_total":"0.01","percent_sector":"18.45","percent_tram":"0.05"},{"name":"Programación y emisión de radio y televisión","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":60002,"budget_2012":0,"change":2,"budget_2013":9300000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":343,"tram":115229,"empreses":93,"variacio":-53.9,"percent_total":"0.02","percent_sector":"27.08","percent_tram":"0.08"},{"name":"Programación y emisión de radio y televisión","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":60003,"budget_2012":0,"change":3,"budget_2013":18700000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":343,"tram":84588,"empreses":187,"variacio":-41.7,"percent_total":"0.04","percent_sector":"54.47","percent_tram":"0.22"},{"name":"Programación y emisión de radio y televisión","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":60004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":343,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Telecomunicaciones","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":61001,"budget_2012":0,"change":1,"budget_2013":22700000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1561,"tram":135506,"empreses":227,"variacio":-12.2,"percent_total":"0.05","percent_sector":"14.55","percent_tram":"0.17"},{"name":"Telecomunicaciones","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":61002,"budget_2012":0,"change":2,"budget_2013":26400000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":1561,"tram":115229,"empreses":264,"variacio":-17.0,"percent_total":"0.06","percent_sector":"16.91","percent_tram":"0.23"},{"name":"Telecomunicaciones","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":61003,"budget_2012":0,"change":3,"budget_2013":52500000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":1561,"tram":84588,"empreses":525,"variacio":32.7,"percent_total":"0.12","percent_sector":"33.65","percent_tram":"0.62"},{"name":"Telecomunicaciones","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":61004,"budget_2012":0,"change":4,"budget_2013":54500000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1561,"tram":86261,"empreses":545,"variacio":-0.7,"percent_total":"0.13","percent_sector":"34.89","percent_tram":"0.63"},{"name":"Act. informáticas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":62001,"budget_2012":0,"change":1,"budget_2013":76000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":3605,"tram":135506,"empreses":760,"variacio":58.9,"percent_total":"0.18","percent_sector":"21.07","percent_tram":"0.56"},{"name":"Act. informáticas","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":62002,"budget_2012":0,"change":2,"budget_2013":120500000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":3605,"tram":115229,"empreses":1205,"variacio":116.1,"percent_total":"0.29","percent_sector":"33.43","percent_tram":"1.05"},{"name":"Act. informáticas","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":62003,"budget_2012":0,"change":3,"budget_2013":120600000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":3605,"tram":84588,"empreses":1206,"variacio":126.8,"percent_total":"0.29","percent_sector":"33.45","percent_tram":"1.43"},{"name":"Act. informáticas","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":62004,"budget_2012":0,"change":4,"budget_2013":43400000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":3605,"tram":86261,"empreses":434,"variacio":0,"percent_total":"0.10","percent_sector":"12.05","percent_tram":"0.50"},{"name":"Servicios de información","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":63001,"budget_2012":0,"change":1,"budget_2013":30400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1087,"tram":135506,"empreses":304,"variacio":32.7,"percent_total":"0.07","percent_sector":"28.00","percent_tram":"0.22"},{"name":"Servicios de información","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":63002,"budget_2012":0,"change":2,"budget_2013":24700000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":1087,"tram":115229,"empreses":247,"variacio":79.4,"percent_total":"0.06","percent_sector":"22.75","percent_tram":"0.21"},{"name":"Servicios de información","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":63003,"budget_2012":0,"change":3,"budget_2013":53600000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":1087,"tram":84588,"empreses":536,"variacio":75.8,"percent_total":"0.13","percent_sector":"49.25","percent_tram":"0.63"},{"name":"Servicios de información","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":63004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1087,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Servicios financieros","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":64001,"budget_2012":0,"change":1,"budget_2013":22800000,"department":"MICROEMPRESA","discretion":"PROVA","sector":4384,"tram":135506,"empreses":228,"variacio":88.6,"percent_total":"0.05","percent_sector":"5.20","percent_tram":"0.17"},{"name":"Servicios financieros","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":64002,"budget_2012":0,"change":2,"budget_2013":16100000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":4384,"tram":115229,"empreses":161,"variacio":-23.1,"percent_total":"0.04","percent_sector":"3.66","percent_tram":"0.14"},{"name":"Servicios financieros","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":64003,"budget_2012":0,"change":3,"budget_2013":46200000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":4384,"tram":84588,"empreses":462,"variacio":-54.6,"percent_total":"0.11","percent_sector":"10.55","percent_tram":"0.55"},{"name":"Servicios financieros","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":64004,"budget_2012":0,"change":4,"budget_2013":353300000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":4384,"tram":86261,"empreses":3533,"variacio":-25.6,"percent_total":"0.84","percent_sector":"80.59","percent_tram":"4.10"},{"name":"Seguros y fondos de pensiones","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":65001,"budget_2012":0,"change":1,"budget_2013":19800000,"department":"MICROEMPRESA","discretion":"PROVA","sector":560,"tram":135506,"empreses":198,"variacio":-17.6,"percent_total":"0.05","percent_sector":"35.26","percent_tram":"0.15"},{"name":"Seguros y fondos de pensiones","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":65002,"budget_2012":0,"change":2,"budget_2013":24100000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":560,"tram":115229,"empreses":241,"variacio":4.7,"percent_total":"0.06","percent_sector":"42.99","percent_tram":"0.21"},{"name":"Seguros y fondos de pensiones","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":65003,"budget_2012":0,"change":3,"budget_2013":12200000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":560,"tram":84588,"empreses":122,"variacio":-6.5,"percent_total":"0.03","percent_sector":"21.75","percent_tram":"0.14"},{"name":"Seguros y fondos de pensiones","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":65004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":560,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Act. financieras auxiliares","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":66001,"budget_2012":0,"change":1,"budget_2013":155400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1894,"tram":135506,"empreses":1554,"variacio":15.0,"percent_total":"0.37","percent_sector":"82.08","percent_tram":"1.15"},{"name":"Act. financieras auxiliares","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":66002,"budget_2012":0,"change":2,"budget_2013":33900000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":1894,"tram":115229,"empreses":339,"variacio":-35.7,"percent_total":"0.08","percent_sector":"17.92","percent_tram":"0.29"},{"name":"Act. financieras auxiliares","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":66003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":1894,"tram":84588,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Act. financieras auxiliares","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":66004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1894,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Act. inmobiliarias","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":68001,"budget_2012":0,"change":1,"budget_2013":463800000,"department":"MICROEMPRESA","discretion":"PROVA","sector":5399,"tram":135506,"empreses":4638,"variacio":115.8,"percent_total":"1.10","percent_sector":"85.90","percent_tram":"3.42"},{"name":"Act. inmobiliarias","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":68002,"budget_2012":0,"change":2,"budget_2013":64300000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":5399,"tram":115229,"empreses":643,"variacio":78.3,"percent_total":"0.15","percent_sector":"11.91","percent_tram":"0.56"},{"name":"Act. inmobiliarias","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":68003,"budget_2012":0,"change":3,"budget_2013":11800000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":5399,"tram":84588,"empreses":118,"variacio":25.0,"percent_total":"0.03","percent_sector":"2.19","percent_tram":"0.14"},{"name":"Act. inmobiliarias","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":68004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":5399,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Act. jurídicas y contabilidad","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":69001,"budget_2012":0,"change":1,"budget_2013":501900000,"department":"MICROEMPRESA","discretion":"PROVA","sector":8266,"tram":135506,"empreses":5019,"variacio":10.7,"percent_total":"1.19","percent_sector":"60.72","percent_tram":"3.70"},{"name":"Act. jurídicas y contabilidad","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":69002,"budget_2012":0,"change":2,"budget_2013":215300000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":8266,"tram":115229,"empreses":2153,"variacio":22.5,"percent_total":"0.51","percent_sector":"26.05","percent_tram":"1.87"},{"name":"Act. jurídicas y contabilidad","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":69003,"budget_2012":0,"change":3,"budget_2013":71200000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":8266,"tram":84588,"empreses":712,"variacio":250.1,"percent_total":"0.17","percent_sector":"8.62","percent_tram":"0.84"},{"name":"Act. jurídicas y contabilidad","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":69004,"budget_2012":0,"change":4,"budget_2013":38200000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":8266,"tram":86261,"empreses":382,"variacio":-9.3,"percent_total":"0.09","percent_sector":"4.62","percent_tram":"0.44"},{"name":"Consultoría y gestión empresarial","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":70001,"budget_2012":0,"change":1,"budget_2013":91500000,"department":"MICROEMPRESA","discretion":"PROVA","sector":2375,"tram":135506,"empreses":915,"variacio":80.9,"percent_total":"0.22","percent_sector":"38.53","percent_tram":"0.68"},{"name":"Consultoría y gestión empresarial","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":70002,"budget_2012":0,"change":2,"budget_2013":47500000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":2375,"tram":115229,"empreses":475,"variacio":96.9,"percent_total":"0.11","percent_sector":"20.01","percent_tram":"0.41"},{"name":"Consultoría y gestión empresarial","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":70003,"budget_2012":0,"change":3,"budget_2013":61100000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":2375,"tram":84588,"empreses":611,"variacio":9.1,"percent_total":"0.14","percent_sector":"25.72","percent_tram":"0.72"},{"name":"Consultoría y gestión empresarial","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":70004,"budget_2012":0,"change":4,"budget_2013":37400000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":2375,"tram":86261,"empreses":374,"variacio":0,"percent_total":"0.09","percent_sector":"15.73","percent_tram":"0.43"},{"name":"Arquitectura, ingeniería y análisis técnicos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":71001,"budget_2012":0,"change":1,"budget_2013":209300000,"department":"MICROEMPRESA","discretion":"PROVA","sector":4015,"tram":135506,"empreses":2093,"variacio":19.9,"percent_total":"0.50","percent_sector":"52.13","percent_tram":"1.54"},{"name":"Arquitectura, ingeniería y análisis técnicos","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":71002,"budget_2012":0,"change":2,"budget_2013":103300000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":4015,"tram":115229,"empreses":1033,"variacio":59.3,"percent_total":"0.24","percent_sector":"25.73","percent_tram":"0.90"},{"name":"Arquitectura, ingeniería y análisis técnicos","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":71003,"budget_2012":0,"change":3,"budget_2013":88900000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":4015,"tram":84588,"empreses":889,"variacio":146.0,"percent_total":"0.21","percent_sector":"22.15","percent_tram":"1.05"},{"name":"Arquitectura, ingeniería y análisis técnicos","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":71004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":4015,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Investigación y desarrollo","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":72001,"budget_2012":0,"change":1,"budget_2013":11200000,"department":"MICROEMPRESA","discretion":"PROVA","sector":728,"tram":135506,"empreses":112,"variacio":-3.6,"percent_total":"0.03","percent_sector":"15.45","percent_tram":"0.08"},{"name":"Investigación y desarrollo","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":72002,"budget_2012":0,"change":2,"budget_2013":35600000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":728,"tram":115229,"empreses":356,"variacio":24.8,"percent_total":"0.08","percent_sector":"48.89","percent_tram":"0.31"},{"name":"Investigación y desarrollo","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":72003,"budget_2012":0,"change":3,"budget_2013":26000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":728,"tram":84588,"empreses":260,"variacio":123.4,"percent_total":"0.06","percent_sector":"35.65","percent_tram":"0.31"},{"name":"Investigación y desarrollo","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":72004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":728,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Publicidad y estudios de mercado","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":73001,"budget_2012":0,"change":1,"budget_2013":75700000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1827,"tram":135506,"empreses":757,"variacio":-8.3,"percent_total":"0.18","percent_sector":"41.42","percent_tram":"0.56"},{"name":"Publicidad y estudios de mercado","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":73002,"budget_2012":0,"change":2,"budget_2013":78500000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":1827,"tram":115229,"empreses":785,"variacio":12.4,"percent_total":"0.19","percent_sector":"43.00","percent_tram":"0.68"},{"name":"Publicidad y estudios de mercado","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":73003,"budget_2012":0,"change":3,"budget_2013":28500000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":1827,"tram":84588,"empreses":285,"variacio":6.0,"percent_total":"0.07","percent_sector":"15.58","percent_tram":"0.34"},{"name":"Publicidad y estudios de mercado","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":73004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1827,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Act. profesionales, científicas y técnicas diversas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":74001,"budget_2012":0,"change":1,"budget_2013":81400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":3089,"tram":135506,"empreses":814,"variacio":50.6,"percent_total":"0.19","percent_sector":"26.36","percent_tram":"0.60"},{"name":"Act. profesionales, científicas y técnicas diversas","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":74002,"budget_2012":0,"change":2,"budget_2013":56900000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":3089,"tram":115229,"empreses":569,"variacio":-8.0,"percent_total":"0.14","percent_sector":"18.44","percent_tram":"0.49"},{"name":"Act. profesionales, científicas y técnicas diversas","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":74003,"budget_2012":0,"change":3,"budget_2013":170500000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":3089,"tram":84588,"empreses":1705,"variacio":119.2,"percent_total":"0.40","percent_sector":"55.20","percent_tram":"2.02"},{"name":"Act. profesionales, científicas y técnicas diversas","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":74004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":3089,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Act. veterinarias","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":75001,"budget_2012":0,"change":1,"budget_2013":56000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":763,"tram":135506,"empreses":560,"variacio":20.6,"percent_total":"0.13","percent_sector":"73.33","percent_tram":"0.41"},{"name":"Act. veterinarias","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":75002,"budget_2012":0,"change":2,"budget_2013":20400000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":763,"tram":115229,"empreses":204,"variacio":464.7,"percent_total":"0.05","percent_sector":"26.67","percent_tram":"0.18"},{"name":"Act. veterinarias","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":75003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":763,"tram":84588,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Act. veterinarias","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":75004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":763,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Act. de alquiler","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":77001,"budget_2012":0,"change":1,"budget_2013":185800000,"department":"MICROEMPRESA","discretion":"PROVA","sector":5150,"tram":135506,"empreses":1858,"variacio":-25.7,"percent_total":"0.44","percent_sector":"36.08","percent_tram":"1.37"},{"name":"Act. de alquiler","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":77002,"budget_2012":0,"change":2,"budget_2013":143100000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":5150,"tram":115229,"empreses":1431,"variacio":-25.2,"percent_total":"0.34","percent_sector":"27.79","percent_tram":"1.24"},{"name":"Act. de alquiler","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":77003,"budget_2012":0,"change":3,"budget_2013":186100000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":5150,"tram":84588,"empreses":1861,"variacio":14.7,"percent_total":"0.44","percent_sector":"36.14","percent_tram":"2.20"},{"name":"Act. de alquiler","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":77004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":5150,"tram":86261,"empreses":0,"variacio":-100.0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Act. relacionadas con el empleo","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":78001,"budget_2012":0,"change":1,"budget_2013":8600000,"department":"MICROEMPRESA","discretion":"PROVA","sector":650,"tram":135506,"empreses":86,"variacio":-20.8,"percent_total":"0.02","percent_sector":"13.18","percent_tram":"0.06"},{"name":"Act. relacionadas con el empleo","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":78002,"budget_2012":0,"change":2,"budget_2013":15500000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":650,"tram":115229,"empreses":155,"variacio":-34.2,"percent_total":"0.04","percent_sector":"23.82","percent_tram":"0.13"},{"name":"Act. relacionadas con el empleo","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":78003,"budget_2012":0,"change":3,"budget_2013":40900000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":650,"tram":84588,"empreses":409,"variacio":-6.9,"percent_total":"0.10","percent_sector":"63.00","percent_tram":"0.48"},{"name":"Act. relacionadas con el empleo","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":78004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":650,"tram":86261,"empreses":0,"variacio":-100.0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Agencies de viajes, operadores y servicios de reservas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":79001,"budget_2012":0,"change":1,"budget_2013":68300000,"department":"MICROEMPRESA","discretion":"PROVA","sector":5520,"tram":135506,"empreses":683,"variacio":-13.3,"percent_total":"0.16","percent_sector":"12.38","percent_tram":"0.50"},{"name":"Agencies de viajes, operadores y servicios de reservas","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":79002,"budget_2012":0,"change":2,"budget_2013":99400000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":5520,"tram":115229,"empreses":994,"variacio":-1.2,"percent_total":"0.24","percent_sector":"18.01","percent_tram":"0.86"},{"name":"Agencies de viajes, operadores y servicios de reservas","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":79003,"budget_2012":0,"change":3,"budget_2013":179400000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":5520,"tram":84588,"empreses":1794,"variacio":12.8,"percent_total":"0.43","percent_sector":"32.50","percent_tram":"2.12"},{"name":"Agencies de viajes, operadores y servicios de reservas","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":79004,"budget_2012":0,"change":4,"budget_2013":204900000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":5520,"tram":86261,"empreses":2049,"variacio":86.8,"percent_total":"0.49","percent_sector":"37.12","percent_tram":"2.38"},{"name":"Seguridad e investigación","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":80001,"budget_2012":0,"change":1,"budget_2013":14500000,"department":"MICROEMPRESA","discretion":"PROVA","sector":3286,"tram":135506,"empreses":145,"variacio":36.2,"percent_total":"0.03","percent_sector":"4.41","percent_tram":"0.11"},{"name":"Seguridad e investigación","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":80002,"budget_2012":0,"change":2,"budget_2013":58800000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":3286,"tram":115229,"empreses":588,"variacio":36.2,"percent_total":"0.14","percent_sector":"17.88","percent_tram":"0.51"},{"name":"Seguridad e investigación","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":80003,"budget_2012":0,"change":3,"budget_2013":109100000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":3286,"tram":84588,"empreses":1091,"variacio":527.7,"percent_total":"0.26","percent_sector":"33.19","percent_tram":"1.29"},{"name":"Seguridad e investigación","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":80004,"budget_2012":0,"change":4,"budget_2013":146300000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":3286,"tram":86261,"empreses":1463,"variacio":-19.9,"percent_total":"0.35","percent_sector":"44.51","percent_tram":"1.70"},{"name":"Servicios a edificios y jardinería","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":81001,"budget_2012":0,"change":1,"budget_2013":342000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":15081,"tram":135506,"empreses":3420,"variacio":82.5,"percent_total":"0.81","percent_sector":"22.68","percent_tram":"2.52"},{"name":"Servicios a edificios y jardinería","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":81002,"budget_2012":0,"change":2,"budget_2013":308200000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":15081,"tram":115229,"empreses":3082,"variacio":39.1,"percent_total":"0.73","percent_sector":"20.44","percent_tram":"2.67"},{"name":"Servicios a edificios y jardinería","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":81003,"budget_2012":0,"change":3,"budget_2013":482100000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":15081,"tram":84588,"empreses":4821,"variacio":29.9,"percent_total":"1.14","percent_sector":"31.97","percent_tram":"5.70"},{"name":"Servicios a edificios y jardinería","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":81004,"budget_2012":0,"change":4,"budget_2013":375800000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":15081,"tram":86261,"empreses":3758,"variacio":0.1,"percent_total":"0.89","percent_sector":"24.92","percent_tram":"4.36"},{"name":"Servicios administrativos y auxiliares","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":82001,"budget_2012":0,"change":1,"budget_2013":93400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":5220,"tram":135506,"empreses":934,"variacio":67.8,"percent_total":"0.22","percent_sector":"17.89","percent_tram":"0.69"},{"name":"Servicios administrativos y auxiliares","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":82002,"budget_2012":0,"change":2,"budget_2013":127900000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":5220,"tram":115229,"empreses":1279,"variacio":62.9,"percent_total":"0.30","percent_sector":"24.49","percent_tram":"1.11"},{"name":"Servicios administrativos y auxiliares","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":82003,"budget_2012":0,"change":3,"budget_2013":153200000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":5220,"tram":84588,"empreses":1532,"variacio":26.2,"percent_total":"0.36","percent_sector":"29.34","percent_tram":"1.81"},{"name":"Servicios administrativos y auxiliares","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":82004,"budget_2012":0,"change":4,"budget_2013":147600000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":5220,"tram":86261,"empreses":1476,"variacio":249.6,"percent_total":"0.35","percent_sector":"28.28","percent_tram":"1.71"},{"name":"Educación","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":85001,"budget_2012":0,"change":1,"budget_2013":270600000,"department":"MICROEMPRESA","discretion":"PROVA","sector":24427,"tram":135506,"empreses":2706,"variacio":14.5,"percent_total":"0.64","percent_sector":"11.08","percent_tram":"2.00"},{"name":"Educación","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":85002,"budget_2012":0,"change":2,"budget_2013":522900000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":24427,"tram":115229,"empreses":5229,"variacio":0.0,"percent_total":"1.24","percent_sector":"21.41","percent_tram":"4.54"},{"name":"Educación","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":85003,"budget_2012":0,"change":3,"budget_2013":585400000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":24427,"tram":84588,"empreses":5854,"variacio":46.7,"percent_total":"1.39","percent_sector":"23.96","percent_tram":"6.92"},{"name":"Educación","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":85004,"budget_2012":0,"change":4,"budget_2013":1063800000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":24427,"tram":86261,"empreses":10638,"variacio":113.4,"percent_total":"2.52","percent_sector":"43.55","percent_tram":"12.33"},{"name":"Sanidad","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":86001,"budget_2012":0,"change":1,"budget_2013":248500000,"department":"MICROEMPRESA","discretion":"PROVA","sector":31232,"tram":135506,"empreses":2485,"variacio":18.6,"percent_total":"0.59","percent_sector":"7.96","percent_tram":"1.83"},{"name":"Sanidad","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":86002,"budget_2012":0,"change":2,"budget_2013":154200000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":31232,"tram":115229,"empreses":1542,"variacio":26.3,"percent_total":"0.37","percent_sector":"4.94","percent_tram":"1.34"},{"name":"Sanidad","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":86003,"budget_2012":0,"change":3,"budget_2013":364400000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":31232,"tram":84588,"empreses":3644,"variacio":31.3,"percent_total":"0.86","percent_sector":"11.67","percent_tram":"4.31"},{"name":"Sanidad","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":86004,"budget_2012":0,"change":4,"budget_2013":2356100000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":31232,"tram":86261,"empreses":23561,"variacio":27.9,"percent_total":"5.59","percent_sector":"75.44","percent_tram":"27.31"},{"name":"Servicios sociales con alojamiento","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":87001,"budget_2012":0,"change":1,"budget_2013":10200000,"department":"MICROEMPRESA","discretion":"PROVA","sector":3751,"tram":135506,"empreses":102,"variacio":37.8,"percent_total":"0.02","percent_sector":"2.72","percent_tram":"0.08"},{"name":"Servicios sociales con alojamiento","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":87002,"budget_2012":0,"change":2,"budget_2013":78800000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":3751,"tram":115229,"empreses":788,"variacio":-8.7,"percent_total":"0.19","percent_sector":"21.01","percent_tram":"0.68"},{"name":"Servicios sociales con alojamiento","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":87003,"budget_2012":0,"change":3,"budget_2013":182500000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":3751,"tram":84588,"empreses":1825,"variacio":24.0,"percent_total":"0.43","percent_sector":"48.65","percent_tram":"2.16"},{"name":"Servicios sociales con alojamiento","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":87004,"budget_2012":0,"change":4,"budget_2013":103600000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":3751,"tram":86261,"empreses":1036,"variacio":1528.5,"percent_total":"0.25","percent_sector":"27.61","percent_tram":"1.20"},{"name":"Servicios sociales sin alojamiento","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":88001,"budget_2012":0,"change":1,"budget_2013":41500000,"department":"MICROEMPRESA","discretion":"PROVA","sector":5223,"tram":135506,"empreses":415,"variacio":-3.5,"percent_total":"0.10","percent_sector":"7.94","percent_tram":"0.31"},{"name":"Servicios sociales sin alojamiento","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":88002,"budget_2012":0,"change":2,"budget_2013":76500000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":5223,"tram":115229,"empreses":765,"variacio":55.2,"percent_total":"0.18","percent_sector":"14.64","percent_tram":"0.66"},{"name":"Servicios sociales sin alojamiento","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":88003,"budget_2012":0,"change":3,"budget_2013":134700000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":5223,"tram":84588,"empreses":1347,"variacio":47.3,"percent_total":"0.32","percent_sector":"25.80","percent_tram":"1.59"},{"name":"Servicios sociales sin alojamiento","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":88004,"budget_2012":0,"change":4,"budget_2013":269600000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":5223,"tram":86261,"empreses":2696,"variacio":38.0,"percent_total":"0.64","percent_sector":"51.62","percent_tram":"3.13"},{"name":"Arte y espectáculos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":90001,"budget_2012":0,"change":1,"budget_2013":59700000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1618,"tram":135506,"empreses":597,"variacio":13.3,"percent_total":"0.14","percent_sector":"36.89","percent_tram":"0.44"},{"name":"Arte y espectáculos","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":90002,"budget_2012":0,"change":2,"budget_2013":59600000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":1618,"tram":115229,"empreses":596,"variacio":15.1,"percent_total":"0.14","percent_sector":"36.87","percent_tram":"0.52"},{"name":"Arte y espectáculos","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":90003,"budget_2012":0,"change":3,"budget_2013":42400000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":1618,"tram":84588,"empreses":424,"variacio":7.6,"percent_total":"0.10","percent_sector":"26.24","percent_tram":"0.50"},{"name":"Arte y espectáculos","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":90004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1618,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Act. culturales","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":91001,"budget_2012":0,"change":1,"budget_2013":19000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":356,"tram":135506,"empreses":190,"variacio":-21.8,"percent_total":"0.05","percent_sector":"53.44","percent_tram":"0.14"},{"name":"Act. culturales","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":91002,"budget_2012":0,"change":2,"budget_2013":14900000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":356,"tram":115229,"empreses":149,"variacio":70.0,"percent_total":"0.04","percent_sector":"41.83","percent_tram":"0.13"},{"name":"Act. culturales","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":91003,"budget_2012":0,"change":3,"budget_2013":1700000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":356,"tram":84588,"empreses":17,"variacio":-91.9,"percent_total":"< 0.01","percent_sector":"4.73","percent_tram":"0.02"},{"name":"Act. culturales","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":91004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":356,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Juegos de azar y apuestas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":92001,"budget_2012":0,"change":1,"budget_2013":30300000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1062,"tram":135506,"empreses":303,"variacio":2.1,"percent_total":"0.07","percent_sector":"28.55","percent_tram":"0.22"},{"name":"Juegos de azar y apuestas","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":92002,"budget_2012":0,"change":2,"budget_2013":39700000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":1062,"tram":115229,"empreses":397,"variacio":5.3,"percent_total":"0.09","percent_sector":"37.36","percent_tram":"0.34"},{"name":"Juegos de azar y apuestas","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":92003,"budget_2012":0,"change":3,"budget_2013":36200000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":1062,"tram":84588,"empreses":362,"variacio":-12.8,"percent_total":"0.09","percent_sector":"34.09","percent_tram":"0.43"},{"name":"Juegos de azar y apuestas","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":92004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1062,"tram":86261,"empreses":0,"variacio":-100.0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Deporte y entretenimiento","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":93001,"budget_2012":0,"change":1,"budget_2013":215100000,"department":"MICROEMPRESA","discretion":"PROVA","sector":6931,"tram":135506,"empreses":2151,"variacio":44.1,"percent_total":"0.51","percent_sector":"31.03","percent_tram":"1.59"},{"name":"Deporte y entretenimiento","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":93002,"budget_2012":0,"change":2,"budget_2013":287000000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":6931,"tram":115229,"empreses":2870,"variacio":37.6,"percent_total":"0.68","percent_sector":"41.41","percent_tram":"2.49"},{"name":"Deporte y entretenimiento","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":93003,"budget_2012":0,"change":3,"budget_2013":173100000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":6931,"tram":84588,"empreses":1731,"variacio":-7.0,"percent_total":"0.41","percent_sector":"24.97","percent_tram":"2.05"},{"name":"Deporte y entretenimiento","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":93004,"budget_2012":0,"change":4,"budget_2013":17900000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":6931,"tram":86261,"empreses":179,"variacio":0,"percent_total":"0.04","percent_sector":"2.59","percent_tram":"0.21"},{"name":"Act. asociativas","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":94001,"budget_2012":0,"change":1,"budget_2013":157200000,"department":"MICROEMPRESA","discretion":"PROVA","sector":3172,"tram":135506,"empreses":1572,"variacio":-13.0,"percent_total":"0.37","percent_sector":"49.56","percent_tram":"1.16"},{"name":"Act. asociativas","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":94002,"budget_2012":0,"change":2,"budget_2013":110900000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":3172,"tram":115229,"empreses":1109,"variacio":-9.9,"percent_total":"0.26","percent_sector":"34.95","percent_tram":"0.96"},{"name":"Act. asociativas","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":94003,"budget_2012":0,"change":3,"budget_2013":49100000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":3172,"tram":84588,"empreses":491,"variacio":-40.5,"percent_total":"0.12","percent_sector":"15.49","percent_tram":"0.58"},{"name":"Act. asociativas","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":94004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":3172,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Servicios de reparaciones","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":95001,"budget_2012":0,"change":1,"budget_2013":139100000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1919,"tram":135506,"empreses":1391,"variacio":-39.4,"percent_total":"0.33","percent_sector":"72.49","percent_tram":"1.03"},{"name":"Servicios de reparaciones","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":95002,"budget_2012":0,"change":2,"budget_2013":52800000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":1919,"tram":115229,"empreses":528,"variacio":-9.5,"percent_total":"0.13","percent_sector":"27.51","percent_tram":"0.46"},{"name":"Servicios de reparaciones","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":95003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":1919,"tram":84588,"empreses":0,"variacio":-100.0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Servicios de reparaciones","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":95004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1919,"tram":86261,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Servicios personales diversos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":96001,"budget_2012":0,"change":1,"budget_2013":566800000,"department":"MICROEMPRESA","discretion":"PROVA","sector":8770,"tram":135506,"empreses":5668,"variacio":24.7,"percent_total":"1.34","percent_sector":"64.63","percent_tram":"4.18"},{"name":"Servicios personales diversos","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":96002,"budget_2012":0,"change":2,"budget_2013":172200000,"department":"PEQUEÑA-EMPRESA","discretion":"PROVA2","sector":8770,"tram":115229,"empreses":1722,"variacio":20.9,"percent_total":"0.41","percent_sector":"19.64","percent_tram":"1.49"},{"name":"Servicios personales diversos","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":96003,"budget_2012":0,"change":3,"budget_2013":138000000,"department":"MEDIANA-EMPRESA","discretion":"Mandatory","sector":8770,"tram":84588,"empreses":1380,"variacio":80.7,"percent_total":"0.33","percent_sector":"15.73","percent_tram":"1.63"},{"name":"Servicios personales diversos","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":96004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":8770,"tram":86261,"empreses":0,"variacio":-100.0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"}];
  
//Llista de categories
nytg.category_list = ["PEQUEÑA-EMPRESA","MEDIANA-EMPRESA","GRAN-EMPRESA","MICROEMPRESA"];

//Dades relacionades amb cada categoria
  nytg.category_data = [{"label":"PEQUEÑA-EMPRESA","total":116589000,"num_children":72,"short_label":"PEQUEÑA-EMPRESA"},{"label":"MEDIANA-EMPRESA","total":89374000,"num_children":53,"short_label":"MEDIANA-EMPRESA"},{"label":"GRAN-EMPRESA","total":86624000,"num_children":26,"short_label":"GRAN-EMPRESA"},{"label":"MICROEMPRESA","total":153770000,"num_children":76,"short_label":"MICROEMPRESA"}];
  <?php }?>
  
</script>
<script type='text/javascript'>

/********************************
 ** FILE: Javascript templates
 ********************************/
var nytg = nytg || {};
</script>

<script type="text/javascript">

<?php


echo ' 
var data = [
  {
"label": "TOTAL EMPRESAS",
"values": [
{ "day": "2011", "value": -2.4, "color": "#ffdea1"},
{ "day": "2012", "value": -0.4, "color": "#ffdea1"},
{ "day": "2013", "value": -0.9, "color": "#ffdea1"},
{ "day": "2014", "value": 3.4, "color": "#ffdea1"},
{ "day": "2015", "value": 2.6, "color": "#ffdea1"},
{ "day": "2016", "value": 4.2, "color": "#ffdea1"}
]
},
{
"label": "GRAN-EMPRESA",
"values": [
{ "day": "2011", "value": 10.9, "color": "#444444"},
{ "day": "2012", "value": 4.9, "color": "#444444"},
{ "day": "2013", "value": -7.8, "color": "#444444"},
{ "day": "2014", "value": 1.7, "color": "#444444"},
{ "day": "2015", "value": 10.0, "color": "#444444"},
{ "day": "2016", "value": 36.4, "color": "#444444"}
]
}
]


var margin = {
    top: 20,
    right: 80,
    bottom: 60,
    left: 40
},
width = 865 - margin.left - margin.right,
    height = 375 - margin.top - margin.bottom;

var x = d3.scale.ordinal();

var y = d3.scale.linear()
    .range([height, 0]);

var color = d3.scale.category20();

var xAxis = d3.svg.axis()
    .scale(x)
    .orient("bottom");

var formatter = d3.format(".0f");

var yAxis = d3.svg.axis()
    .scale(y)
    .orient("left")
	.tickFormat(function(d) { return d + "%"; });

var line = d3.svg.line()
    .x(function (d) { return x(d.day);})
    .y(function (d) {return y(d.value);})
    .interpolate("linear");

formatter = d3.format(".0%");

   // Define \'div\' for tooltips
var div = d3.select(\'#multiline0\').append("div") // declare the properties for the div used for the tooltips
  .attr("class", "tooltip")       // apply the \'tooltip\' class
  .style("opacity", 0);         //

var svg = d3.select(\'#multiline0\').append("svg")
    .attr("width", width + margin.left + margin.right)
    .attr("height", height + margin.top + margin.bottom)
    .append("g")
    .attr("transform", "translate(" + margin.left + "," + margin.top + ")");
	

color.domain(data.map(function (d) { return d.label; }));

data.forEach(function (kv) {
    var labelName = kv.label;
    kv.values.forEach(function (d) {
        d.value = +d.value; 
        d.label = labelName;
    });
});

function make_y_axis() {    // function for the y grid lines
  return d3.svg.axis()
      .scale(y)
      .orient("left")
      .ticks(6)
} 

var minY = d3.min(data, function (kv) { return d3.min(kv.values, function (d) { return d.value; }) });
var maxY = d3.max(data, function (kv) { return d3.max(kv.values, function (d) { return d.value; }) });

var padding = width/(data[0].values.length + 1)/2;
x.domain(data[0].values.map(function (d) { return d.day; }))
.rangePoints([padding, width-padding]);
y.domain([-12, 1.8*(maxY)]);

svg.append("svg:rect")  // Grid lines Bakcground
            .attr("x", 0)
            .attr("y", 0)
            .attr("height", height)
            .attr("width", width)
            .attr("fill", "#ffffff")
            .style("opacity", "0.3");

svg.append("g")
    .attr("class", "x axis")
    .attr("transform", "translate(0," + height + ")")
    .call(xAxis);

svg.append("g")
    .attr("class", "y axis")
    .call(yAxis)
    .append("text")
    .attr("transform", "rotate(-90)")
    .attr("y", 6)
    .attr("dy", ".71em")
	.style("font-size", "13px")
    .style("text-anchor", "end");

svg.append("g")     // Draw the y Grid lines
    .attr("class", "grid")
    .call(make_y_axis()
	.tickSize(-width, 0, 0)
      .tickFormat("")
    );

var city = svg.selectAll(".branch")
    .data(data)
    .enter().append("g")
    .attr("class", "branch");

city.append("path")
    .attr("class", "line")
    .attr("d", function (d) {
    return line(d.values);
})
    .style("stroke", function (d) {if(d.label=="TOTAL EMPRESAS"){return "#ffdea1";}else if(d.label=="GRAN-EMPRESA"){return "#444444";}else if(d.label=="MEDIANA-EMPRESA"){return "#cccccc";}else if(d.label=="PEQUEÑA-EMPRESA"){return "#ff690a";}else if(d.label=="MICROEMPRESA"){return "#ffa101";}else{return "#ffa101";}})
    .style("fill", "none")
	.style("stroke-dasharray", ("5, 3")) 
    .style("stroke-width", 2);

var legend = svg.selectAll()
    .data(data)
    .enter().append(\'g\')
    .attr(\'class\', \'legend\');

legend.append(\'circle\')
	.attr("r", 5)
    .attr(\'cx\', function(d, i){ return (i *  150)+255;})
    .attr(\'cy\', 342)
    .style("fill", function (d) {if(d.label=="TOTAL EMPRESAS"){return "#ffdea1";}else if(d.label=="GRAN-EMPRESA"){return "#444444";}else if(d.label=="MEDIANA-EMPRESA"){return "#cccccc";}else if(d.label=="PEQUEÑA-EMPRESA"){return "#ff690a";}else if(d.label=="MICROEMPRESA"){return "#ffa101";}else{return "#ffa101";}});

legend.append(\'text\')
    .attr(\'x\', function(d, i){ return (i *  150) + 265;})
    .attr(\'y\', 345)
    .text(function(d){ return d.label; });

svg.selectAll("g.dot")
        .data(data)
        .enter().append("g")
        .attr("class", "dot")
        .selectAll("circle")
        .data(function(d) { return d.values; })
        .enter().append("circle")
		.style(\'fill\', function(d) {return d.color})
		.style(\'troke\', function(d) {return d.color})
        .attr("r", 7)
        .attr("cx", function(d,i) {  return x(d.day); })
        .attr("cy", function(d,i) { return y(d.value); })  


// Tooltip stuff after this
      .on("mouseover", function(d) {              // when the mouse goes over a circle, do the following
      div.transition()                  // declare the transition properties to bring fade-in div
        .duration(200)                  // it shall take 200ms
        .style("opacity", .9);              // and go all the way to an opacity of .9
      div .html("<center><div style=\'width:40px; background:#fff; border:1px solid "+d.color+"; padding:5px\'>"  + d.value +"%</div></center>")  // add the text of the tooltip as html 
        .style("left", (d3.event.pageX - 105) + "px")     // move it in the x direction 
        .style("top", (d3.event.pageY - 100) + "px");  // move it in the y direction
      })                          // 
    .on("mouseout", function(d) {             // when the mouse leaves a circle, do the following
      div.transition()                  // declare the transition properties to fade-out the div
        .duration(500)                  // it shall take 500ms
        .style("opacity", 0);             // and go all the way to an opacity of nil
    }';
	
	
	


?>);  

<?php

for($i=1;$i<2;$i++){
echo ' 
var data'.$i.' = [
  {
"label": "TOTAL EMPRESAS",
"values": [
{ "day": "2011", "value": -2.4, "color": "#ffdea1"},
{ "day": "2012", "value": -0.4, "color": "#ffdea1"},
{ "day": "2013", "value": -0.9, "color": "#ffdea1"},
{ "day": "2014", "value": 3.4, "color": "#ffdea1"},
{ "day": "2015", "value": 2.6, "color": "#ffdea1"},
{ "day": "2016", "value": 4.2, "color": "#ffdea1"}
]
},
{
"label": "MEDIANA-EMPRESA",
"values": [
{ "day": "2011", "value": -3.6, "color": "#cccccc"},
{ "day": "2012", "value": -3.0, "color": "#cccccc"},
{ "day": "2013", "value": 5.0, "color": "#cccccc"},
{ "day": "2014", "value": 8.2, "color": "#cccccc"},
{ "day": "2015", "value": 1.3, "color": "#cccccc"},
{ "day": "2016", "value": 8.9, "color": "#cccccc"}
]
}
]


var margin'.$i.' = {
    top'.$i.': 20,
    right'.$i.': 80,
    bottom'.$i.': 60,
    left'.$i.': 40
},
width'.$i.' = 865 - margin'.$i.'.left'.$i.' - margin'.$i.'.right'.$i.',
    height'.$i.' = 375 - margin'.$i.'.top'.$i.' - margin'.$i.'.bottom'.$i.';

var x'.$i.' = d3.scale.ordinal();

var y'.$i.' = d3.scale.linear()
    .range([height, 0]);

var color'.$i.' = d3.scale.category20();

var xAxis'.$i.' = d3.svg.axis()
    .scale(x)
    .orient("bottom");

var formatter'.$i.' = d3.format(".0f");

var yAxis'.$i.' = d3.svg.axis()
    .scale(y)
    .orient("left")
	.tickFormat(function(d) { return d + "%"; });

var line'.$i.' = d3.svg.line()
    .x(function (d) { return x(d.day);})
    .y(function (d) {return y(d.value);})
    .interpolate("linear");



   // Define \'div\' for tooltips
var div'.$i.' = d3.select(\'#multiline'.$i.'\').append("div") // declare the properties for the div used for the tooltips
  .attr("class", "tooltip")       // apply the \'tooltip\' class
  .style("opacity", 0);         //

var svg'.$i.' = d3.select(\'#multiline'.$i.'\').append("svg")
    .attr("width", width'.$i.' + margin'.$i.'.left'.$i.' + margin'.$i.'.right'.$i.')
    .attr("height", height'.$i.' + margin'.$i.'.top'.$i.' + margin'.$i.'.bottom'.$i.')
    .append("g")
    .attr("transform", "translate(" + margin'.$i.'.left'.$i.' + "," + margin'.$i.'.top'.$i.' + ")");
	

color'.$i.'.domain(data'.$i.'.map(function (d) { return d.label; }));

data'.$i.'.forEach(function (kv) {
    var labelName'.$i.' = kv.label;
    kv.values.forEach(function (d) {
        d.value = +d.value; 
        d.label = labelName'.$i.';
    });
});

function make_y_axis'.$i.'() {    // function for the y grid lines
  return d3.svg.axis()
      .scale(y)
      .orient("left")
      .ticks(6)
} 

var minY'.$i.' = d3.min(data'.$i.', function (kv) { return d3.min(kv.values, function (d) { return d.value; }) });
var maxY'.$i.' = d3.max(data'.$i.', function (kv) { return d3.max(kv.values, function (d) { return d.value; }) });

var padding'.$i.' = width'.$i.'/(data'.$i.'[0].values.length + 1)/2;
x'.$i.'.domain(data'.$i.'[0].values.map(function (d) { return d.day; }))
.rangePoints([padding'.$i.', width'.$i.'-padding'.$i.']);
y'.$i.'.domain([-12, 1.8*(maxY'.$i.')]);

svg'.$i.'.append("svg:rect")  // Grid lines Bakcground
            .attr("x", 0)
            .attr("y", 0)
            .attr("height", height'.$i.')
            .attr("width", width'.$i.')
            .attr("fill", "#ffffff")
            .style("opacity", "0.3");

svg'.$i.'.append("g")
    .attr("class", "x axis")
    .attr("transform", "translate(0," + height'.$i.' + ")")
    .call(xAxis'.$i.');

svg'.$i.'.append("g")
    .attr("class", "y axis")
    .call(yAxis'.$i.')
    .append("text")
    .attr("transform", "rotate(-90)")
    .attr("y", 6)
    .attr("dy", ".71em")
	.style("font-size", "13px")
    .style("text-anchor", "end");

svg'.$i.'.append("g")     // Draw the y Grid lines
    .attr("class", "grid")
    .call(make_y_axis'.$i.'()
	.tickSize(-width'.$i.', 0, 0)
      .tickFormat("")
    );

var city'.$i.' = svg'.$i.'.selectAll(".branch")
    .data(data'.$i.')
    .enter().append("g")
    .attr("class", "branch");

city'.$i.'.append("path")
    .attr("class", "line")
    .attr("d", function (d) {
    return line(d.values);
})
    .style("stroke", function (d) {if(d.label=="TOTAL EMPRESAS"){return "#ffdea1";}else if(d.label=="GRAN-EMPRESA"){return "#444444";}else if(d.label=="MEDIANA-EMPRESA"){return "#cccccc";}else if(d.label=="PEQUEÑA-EMPRESA"){return "#ff690a";}else if(d.label=="MICROEMPRESA"){return "#ffa101";}else{return "#ffa101";}})
    .style("fill", "none")
	.style("stroke-dasharray", ("5, 3")) 
    .style("stroke-width", 2);

var legend'.$i.' = svg'.$i.'.selectAll()
    .data(data'.$i.')
    .enter().append(\'g\')
    .attr(\'class\', \'legend\');

legend'.$i.'.append(\'circle\')
	.attr("r", 5)
    .attr(\'cx\', function(d, i){ return (i *  150)+255;})
    .attr(\'cy\', 342)
    .style("fill", function (d) {if(d.label=="TOTAL EMPRESAS"){return "#ffdea1";}else if(d.label=="GRAN-EMPRESA"){return "#444444";}else if(d.label=="MEDIANA-EMPRESA"){return "#cccccc";}else if(d.label=="PEQUEÑA-EMPRESA"){return "#ff690a";}else if(d.label=="MICROEMPRESA"){return "#ffa101";}else{return "#ffa101";}});

legend'.$i.'.append(\'text\')
    .attr(\'x\', function(d, i){ return (i *  150) + 265;})
    .attr(\'y\', 345)
    .text(function(d){ return d.label; });

svg'.$i.'.selectAll("g.dot")
        .data(data'.$i.')
        .enter().append("g")
        .attr("class", "dot")
        .selectAll("circle")
        .data(function(d) { return d.values; })
        .enter().append("circle")
		.style(\'fill\', function(d) {return d.color})
		.style(\'troke\', function(d) {return d.color})
        .attr("r", 7)
        .attr("cx", function(d,i) {  return x(d.day); })
        .attr("cy", function(d,i) { return y(d.value); })  


// Tooltip stuff after this
      .on("mouseover", function(d) {              // when the mouse goes over a circle, do the following
      div'.$i.'.transition()                  // declare the transition properties to bring fade-in div
        .duration(200)                  // it shall take 200ms
        .style("opacity", .9);              // and go all the way to an opacity of .9
      div'.$i.'.html("<center><div style=\'width:40px; background:#fff; border:1px solid "+d.color+"; padding:5px\'>"  + d.value +"%</div></center>")  // add the text of the tooltip as html 
        .style("left", (d3.event.pageX - 105) + "px")     // move it in the x direction 
        .style("top", (d3.event.pageY - 100) + "px");  // move it in the y direction
      })                          // 
    .on("mouseout", function(d) {             // when the mouse leaves a circle, do the following
      div'.$i.'.transition()                  // declare the transition properties to fade-out the div
        .duration(500)                  // it shall take 500ms
        .style("opacity", 0);             // and go all the way to an opacity of nil
    }';
		
}

?>);

<?php

for($i=2;$i<3;$i++){
echo ' 
var data'.$i.' = [
  {
"label": "TOTAL EMPRESAS",
"values": [
{ "day": "2011", "value": -2.4, "color": "#ffdea1"},
{ "day": "2012", "value": -0.4, "color": "#ffdea1"},
{ "day": "2013", "value": -0.9, "color": "#ffdea1"},
{ "day": "2014", "value": 3.4, "color": "#ffdea1"},
{ "day": "2015", "value": 2.6, "color": "#ffdea1"},
{ "day": "2016", "value": 4.2, "color": "#ffdea1"}
]
},
{
"label": "PEQUEÑA-EMPRESA",
"values": [
{ "day": "2011", "value": -10.4, "color": "#ff690a"},
{ "day": "2012", "value": -3.8, "color": "#ff690a"},
{ "day": "2013", "value": -2.3, "color": "#ff690a"},
{ "day": "2014", "value": 4.5, "color": "#ff690a"},
{ "day": "2015", "value": 9.1, "color": "#ff690a"},
{ "day": "2016", "value": 10.4, "color": "#ff690a"}
]
}
]


var margin'.$i.' = {
    top'.$i.': 20,
    right'.$i.': 80,
    bottom'.$i.': 60,
    left'.$i.': 40
},
width'.$i.' = 865 - margin'.$i.'.left'.$i.' - margin'.$i.'.right'.$i.',
    height'.$i.' = 375 - margin'.$i.'.top'.$i.' - margin'.$i.'.bottom'.$i.';

var x'.$i.' = d3.scale.ordinal();

var y'.$i.' = d3.scale.linear()
    .range([height, 0]);

var color'.$i.' = d3.scale.category20();

var xAxis'.$i.' = d3.svg.axis()
    .scale(x)
    .orient("bottom");

var formatter'.$i.' = d3.format(".0f");

var yAxis'.$i.' = d3.svg.axis()
    .scale(y)
    .orient("left")
	.tickFormat(function(d) { return d + "%"; });

var line'.$i.' = d3.svg.line()
    .x(function (d) { return x(d.day);})
    .y(function (d) {return y(d.value);})
    .interpolate("linear");



   // Define \'div\' for tooltips
var div'.$i.' = d3.select(\'#multiline'.$i.'\').append("div") // declare the properties for the div used for the tooltips
  .attr("class", "tooltip")       // apply the \'tooltip\' class
  .style("opacity", 0);         //

var svg'.$i.' = d3.select(\'#multiline'.$i.'\').append("svg")
    .attr("width", width'.$i.' + margin'.$i.'.left'.$i.' + margin'.$i.'.right'.$i.')
    .attr("height", height'.$i.' + margin'.$i.'.top'.$i.' + margin'.$i.'.bottom'.$i.')
    .append("g")
    .attr("transform", "translate(" + margin'.$i.'.left'.$i.' + "," + margin'.$i.'.top'.$i.' + ")");
	

color'.$i.'.domain(data'.$i.'.map(function (d) { return d.label; }));

data'.$i.'.forEach(function (kv) {
    var labelName'.$i.' = kv.label;
    kv.values.forEach(function (d) {
        d.value = +d.value; 
        d.label = labelName'.$i.';
    });
});

function make_y_axis'.$i.'() {    // function for the y grid lines
  return d3.svg.axis()
      .scale(y)
      .orient("left")
      .ticks(6)
} 

var minY'.$i.' = d3.min(data'.$i.', function (kv) { return d3.min(kv.values, function (d) { return d.value; }) });
var maxY'.$i.' = d3.max(data'.$i.', function (kv) { return d3.max(kv.values, function (d) { return d.value; }) });

var padding'.$i.' = width'.$i.'/(data'.$i.'[0].values.length + 1)/2;
x'.$i.'.domain(data'.$i.'[0].values.map(function (d) { return d.day; }))
.rangePoints([padding'.$i.', width'.$i.'-padding'.$i.']);
y'.$i.'.domain([-12, 1.8*(maxY'.$i.')]);

svg'.$i.'.append("svg:rect")  // Grid lines Bakcground
            .attr("x", 0)
            .attr("y", 0)
            .attr("height", height'.$i.')
            .attr("width", width'.$i.')
            .attr("fill", "#ffffff")
            .style("opacity", "0.3");

svg'.$i.'.append("g")
    .attr("class", "x axis")
    .attr("transform", "translate(0," + height'.$i.' + ")")
    .call(xAxis'.$i.');

svg'.$i.'.append("g")
    .attr("class", "y axis")
    .call(yAxis'.$i.')
    .append("text")
    .attr("transform", "rotate(-90)")
    .attr("y", 6)
    .attr("dy", ".71em")
	.style("font-size", "13px")
    .style("text-anchor", "end");

svg'.$i.'.append("g")     // Draw the y Grid lines
    .attr("class", "grid")
    .call(make_y_axis'.$i.'()
	.tickSize(-width'.$i.', 0, 0)
      .tickFormat("")
    );

var city'.$i.' = svg'.$i.'.selectAll(".branch")
    .data(data'.$i.')
    .enter().append("g")
    .attr("class", "branch");

city'.$i.'.append("path")
    .attr("class", "line")
    .attr("d", function (d) {
    return line(d.values);
})
    .style("stroke", function (d) {if(d.label=="TOTAL EMPRESAS"){return "#ffdea1";}else if(d.label=="GRAN-EMPRESA"){return "#444444";}else if(d.label=="MEDIANA-EMPRESA"){return "#cccccc";}else if(d.label=="PEQUEÑA-EMPRESA"){return "#ff690a";}else if(d.label=="MICROEMPRESA"){return "#ffa101";}else{return "#ffa101";}})
    .style("fill", "none")
	.style("stroke-dasharray", ("5, 3")) 
    .style("stroke-width", 2);

var legend'.$i.' = svg'.$i.'.selectAll()
    .data(data'.$i.')
    .enter().append(\'g\')
    .attr(\'class\', \'legend\');

legend'.$i.'.append(\'circle\')
	.attr("r", 5)
    .attr(\'cx\', function(d, i){ return (i *  150)+255;})
    .attr(\'cy\', 342)
    .style("fill", function (d) {if(d.label=="TOTAL EMPRESAS"){return "#ffdea1";}else if(d.label=="GRAN-EMPRESA"){return "#444444";}else if(d.label=="MEDIANA-EMPRESA"){return "#cccccc";}else if(d.label=="PEQUEÑA-EMPRESA"){return "#ff690a";}else if(d.label=="MICROEMPRESA"){return "#ffa101";}else{return "#ffa101";}});

legend'.$i.'.append(\'text\')
    .attr(\'x\', function(d, i){ return (i *  150) + 265;})
    .attr(\'y\', 345)
    .text(function(d){ return d.label; });

svg'.$i.'.selectAll("g.dot")
        .data(data'.$i.')
        .enter().append("g")
        .attr("class", "dot")
        .selectAll("circle")
        .data(function(d) { return d.values; })
        .enter().append("circle")
		.style(\'fill\', function(d) {return d.color})
		.style(\'troke\', function(d) {return d.color})
        .attr("r", 7)
        .attr("cx", function(d,i) {  return x(d.day); })
        .attr("cy", function(d,i) { return y(d.value); })  


// Tooltip stuff after this
      .on("mouseover", function(d) {              // when the mouse goes over a circle, do the following
      div'.$i.'.transition()                  // declare the transition properties to bring fade-in div
        .duration(200)                  // it shall take 200ms
        .style("opacity", .9);              // and go all the way to an opacity of .9
      div'.$i.'.html("<center><div style=\'width:40px; background:#fff; border:1px solid "+d.color+"; padding:5px\'>"  + d.value +"%</div></center>")  // add the text of the tooltip as html 
        .style("left", (d3.event.pageX - 105) + "px")     // move it in the x direction 
        .style("top", (d3.event.pageY - 100) + "px");  // move it in the y direction
      })                          // 
    .on("mouseout", function(d) {             // when the mouse leaves a circle, do the following
      div'.$i.'.transition()                  // declare the transition properties to fade-out the div
        .duration(500)                  // it shall take 500ms
        .style("opacity", 0);             // and go all the way to an opacity of nil
    }';
		
}

?>);

<?php

for($i=3;$i<4;$i++){
echo ' 
var data'.$i.' = [
  {
"label": "TOTAL EMPRESAS",
"values": [
{ "day": "2011", "value": -2.4, "color": "#ffdea1"},
{ "day": "2012", "value": -0.4, "color": "#ffdea1"},
{ "day": "2013", "value": -0.9, "color": "#ffdea1"},
{ "day": "2014", "value": 3.4, "color": "#ffdea1"},
{ "day": "2015", "value": 2.6, "color": "#ffdea1"},
{ "day": "2016", "value": 4.2, "color": "#ffdea1"}
]
},
{
"label": "MICROEMPRESA",
"values": [
{ "day": "2011", "value": -2.1, "color": "#ffa101"},
{ "day": "2012", "value": -0.3, "color": "#ffa101"},
{ "day": "2013", "value": -0.9, "color": "#ffa101"},
{ "day": "2014", "value": 3.3, "color": "#ffa101"},
{ "day": "2015", "value": 2.3, "color": "#ffa101"},
{ "day": "2016", "value": 3.9, "color": "#ffa101"}
]
}
]


var margin'.$i.' = {
    top'.$i.': 20,
    right'.$i.': 80,
    bottom'.$i.': 60,
    left'.$i.': 40
},
width'.$i.' = 865 - margin'.$i.'.left'.$i.' - margin'.$i.'.right'.$i.',
    height'.$i.' = 375 - margin'.$i.'.top'.$i.' - margin'.$i.'.bottom'.$i.';

var x'.$i.' = d3.scale.ordinal();

var y'.$i.' = d3.scale.linear()
    .range([height, 0]);

var color'.$i.' = d3.scale.category20();

var xAxis'.$i.' = d3.svg.axis()
    .scale(x)
    .orient("bottom");

var formatter'.$i.' = d3.format(".0f");

var yAxis'.$i.' = d3.svg.axis()
    .scale(y)
    .orient("left")
	.tickFormat(function(d) { return d + "%"; });

var line'.$i.' = d3.svg.line()
    .x(function (d) { return x(d.day);})
    .y(function (d) {return y(d.value);})
    .interpolate("linear");



   // Define \'div\' for tooltips
var div'.$i.' = d3.select(\'#multiline'.$i.'\').append("div") // declare the properties for the div used for the tooltips
  .attr("class", "tooltip")       // apply the \'tooltip\' class
  .style("opacity", 0);         //

var svg'.$i.' = d3.select(\'#multiline'.$i.'\').append("svg")
    .attr("width", width'.$i.' + margin'.$i.'.left'.$i.' + margin'.$i.'.right'.$i.')
    .attr("height", height'.$i.' + margin'.$i.'.top'.$i.' + margin'.$i.'.bottom'.$i.')
    .append("g")
    .attr("transform", "translate(" + margin'.$i.'.left'.$i.' + "," + margin'.$i.'.top'.$i.' + ")");
	

color'.$i.'.domain(data'.$i.'.map(function (d) { return d.label; }));

data'.$i.'.forEach(function (kv) {
    var labelName'.$i.' = kv.label;
    kv.values.forEach(function (d) {
        d.value = +d.value; 
        d.label = labelName'.$i.';
    });
});

function make_y_axis'.$i.'() {    // function for the y grid lines
  return d3.svg.axis()
      .scale(y)
      .orient("left")
      .ticks(6)
} 

var minY'.$i.' = d3.min(data'.$i.', function (kv) { return d3.min(kv.values, function (d) { return d.value; }) });
var maxY'.$i.' = d3.max(data'.$i.', function (kv) { return d3.max(kv.values, function (d) { return d.value; }) });

var padding'.$i.' = width'.$i.'/(data'.$i.'[0].values.length + 1)/2;
x'.$i.'.domain(data'.$i.'[0].values.map(function (d) { return d.day; }))
.rangePoints([padding'.$i.', width'.$i.'-padding'.$i.']);
y'.$i.'.domain([-12, 1.8*(maxY'.$i.')]);

svg'.$i.'.append("svg:rect")  // Grid lines Bakcground
            .attr("x", 0)
            .attr("y", 0)
            .attr("height", height'.$i.')
            .attr("width", width'.$i.')
            .attr("fill", "#ffffff")
            .style("opacity", "0.3");

svg'.$i.'.append("g")
    .attr("class", "x axis")
    .attr("transform", "translate(0," + height'.$i.' + ")")
    .call(xAxis'.$i.');

svg'.$i.'.append("g")
    .attr("class", "y axis")
    .call(yAxis'.$i.')
    .append("text")
    .attr("transform", "rotate(-90)")
    .attr("y", 6)
    .attr("dy", ".71em")
	.style("font-size", "13px")
    .style("text-anchor", "end");

svg'.$i.'.append("g")     // Draw the y Grid lines
    .attr("class", "grid")
    .call(make_y_axis'.$i.'()
	.tickSize(-width'.$i.', 0, 0)
      .tickFormat("")
    );

var city'.$i.' = svg'.$i.'.selectAll(".branch")
    .data(data'.$i.')
    .enter().append("g")
    .attr("class", "branch");

city'.$i.'.append("path")
    .attr("class", "line")
    .attr("d", function (d) {
    return line(d.values);
})
    .style("stroke", function (d) {if(d.label=="TOTAL EMPRESAS"){return "#ffdea1";}else if(d.label=="GRAN-EMPRESA"){return "#444444";}else if(d.label=="MEDIANA-EMPRESA"){return "#cccccc";}else if(d.label=="PEQUEÑA-EMPRESA"){return "#ff690a";}else if(d.label=="MICROEMPRESA"){return "#ffa101";}else{return "#ffa101";}})
    .style("fill", "none")
	.style("stroke-dasharray", ("5, 3")) 
    .style("stroke-width", 2);

var legend'.$i.' = svg'.$i.'.selectAll()
    .data(data'.$i.')
    .enter().append(\'g\')
    .attr(\'class\', \'legend\');

legend'.$i.'.append(\'circle\')
	.attr("r", 5)
    .attr(\'cx\', function(d, i){ return (i *  150)+255;})
    .attr(\'cy\', 342)
    .style("fill", function (d) {if(d.label=="TOTAL EMPRESAS"){return "#ffdea1";}else if(d.label=="GRAN-EMPRESA"){return "#444444";}else if(d.label=="MEDIANA-EMPRESA"){return "#cccccc";}else if(d.label=="PEQUEÑA-EMPRESA"){return "#ff690a";}else if(d.label=="MICROEMPRESA"){return "#ffa101";}else{return "#ffa101";}});

legend'.$i.'.append(\'text\')
    .attr(\'x\', function(d, i){ return (i *  150) + 265;})
    .attr(\'y\', 345)
    .text(function(d){ return d.label; });

svg'.$i.'.selectAll("g.dot")
        .data(data'.$i.')
        .enter().append("g")
        .attr("class", "dot")
        .selectAll("circle")
        .data(function(d) { return d.values; })
        .enter().append("circle")
		.style(\'fill\', function(d) {return d.color})
		.style(\'troke\', function(d) {return d.color})
        .attr("r", 7)
        .attr("cx", function(d,i) {  return x(d.day); })
        .attr("cy", function(d,i) { return y(d.value); })  


// Tooltip stuff after this
      .on("mouseover", function(d) {              // when the mouse goes over a circle, do the following
      div'.$i.'.transition()                  // declare the transition properties to bring fade-in div
        .duration(200)                  // it shall take 200ms
        .style("opacity", .9);              // and go all the way to an opacity of .9
      div'.$i.'.html("<center><div style=\'width:40px; background:#fff; border:1px solid "+d.color+"; padding:5px\'>"  + d.value +"%</div></center>")  // add the text of the tooltip as html 
        .style("left", (d3.event.pageX - 105) + "px")     // move it in the x direction 
        .style("top", (d3.event.pageY - 100) + "px");  // move it in the y direction
      })                          // 
    .on("mouseout", function(d) {             // when the mouse leaves a circle, do the following
      div'.$i.'.transition()                  // declare the transition properties to fade-out the div
        .duration(500)                  // it shall take 500ms
        .style("opacity", 0);             // and go all the way to an opacity of nil
    }';
		
}

?>);
</script>

<script type='text/javascript'>

/********************************
 ** FILE: lib/nytg.js
 ********************************/

var nytg = nytg || {};

nytg.formatNumber = function(n,decimals) {
    var s, remainder, num, negativePrefix, negativeSuffix, prefix, suffix;
    suffix = ""
    negativePrefix = ""
    negativeSuffix = ""
    if (n < 0) {
      negativePrefix = "";
      negativeSuffix = " in income"
      n = -n
    };
    <?php if($ocupacio=='no'){ ?>
    if (n >= 1000000000000) {
        suffix = " empresas"
        n = n / 100000000
        decimals = 0
    } else if (n >= 1000000000) {
        suffix = " empresas"
        n = n / 100000000
        decimals = 0
    } else if (n >= 1000000) {
        suffix = " empresas"
        n = n / 100000000
        decimals = 0
    } 
    <?php }else{ ?>
	if (n >= 1000000000000) {
        suffix = " ocupados"
        n = n / 100000000
        decimals = 0
    } else if (n >= 1000000000) {
        suffix = " ocupados"
        n = n / 100000000
        decimals = 0
    } else if (n >= 1000000) {
        suffix = " ocupados"
        n = n / 100000000
        decimals = 0
    }
	
	<?php } ?>
    
    prefix = ""
    if (decimals > 0) {
        if (n<1) {prefix = "0"};
        s = String(Math.round(n * (Math.pow(10,decimals))));
        if (s < 10) {
            remainder = "0" + s.substr(s.length-(decimals),decimals);
            num = "";
        } else{
            remainder = s.substr(s.length-(decimals),decimals);
            num = s.substr(0,s.length - decimals);
        }
        
        
        return  negativePrefix + prefix + num.replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "1,") + "," + remainder + suffix + negativeSuffix;
    } else {
        s = String(Math.round(n));
        s = s.replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "1,");
        return  negativePrefix + s + suffix + negativeSuffix;
    }
};



/********************************
 ** FILE: Chart.js
 ********************************/

var nytg = nytg || {};
nytg.Chart = function(){
  return {
    $j : jQuery,
    //defaults
    width           : 970,
    height          : 750,
    groupPadding    : 10,
	<?php if($ocupacio=='no'){echo 'totalValue      : 9812000000,deficitValue    : 901000000,';}else{echo 'totalValue      : 42158400000,deficitValue    : 901000000,';} ?>
    
    
    // CONST
    MANDATORY       : "Mandatory",
    DISCRETIONARY   : "Discretionary",
	PROVA   		: "PROVA",
	PROVA2   		: "PROVA2",
    NET_INTEREST    : "Net interest",
    
    //will be calculated later
    boundingRadius  : null,
    maxRadius       : null,
    centerX         : null,
    centerY         : null,
    scatterPlotY    : null,
        
    //d3 settings
    defaultGravity  : 0.1,
    defaultCharge   : function(d){
                        if (d.value < 0) {
                          return 0
                        } else {
                          return -Math.pow(d.radius,2.0)/9 
                        };
                      },
    links           : [],
    nodes           : [],
    positiveNodes   : [],
    force           : {},
    svg             : {},
    circle          : {},
    gravity         : null,
    charge          : null,
    changeTickValues: [1, 2, 3, 4],
    categorizeChange: function(c){
                        if (isNaN(c)) { return 1;
                        } else if ( c ==1) { return -3;
                        } else if ( c ==2){ return -2;
                        } else if ( c ==3){ return -1;
                        } else if ( c ==4){ return 0;
                       
                        }
                      },
    fillColor       : d3.scale.ordinal().domain([-3,-2,-1,0,1]).range(["#ffa101", "#ff690a","#cccccc","#444444"]),
    strokeColor     : d3.scale.ordinal().domain([-3,-2,-1,0,1]).range(["#dddddd", "#dddddd","#dddddd","#dddddd"]),
    getFillColor    : null,
    getStrokeColor  : null,
    pFormat         : d3.format("+.1%"),
    pctFormat       : function(){return false},
    tickChangeFormat: d3.format("+%"),
    simpleFormat    : d3.format(","),
    simpleDecimal   : d3.format(",.2f"),

    bigFormat       : function(n){return nytg.formatNumber(n*1000)},
    nameFormat      : function(n){return n},
    discretionFormat: function(d){
                        if (d == 'Discretionary' || d == 'Mandatory') {
                          return d + " spending"
                        } else {return d}
                      },  
    
    rScale          : <?php if($ocupacio=='no'){ echo 'd3.scale.pow().exponent(0.5).domain([0,1000000000]).range([1,90]),';}else{ echo 'd3.scale.pow().exponent(0.5).domain([0,4500000000]).range([1,90]),';} ?>
    radiusScale     : null,
    changeScale     : d3.scale.linear().domain([-50,50]).range([620,180]).clamp(true),
    sizeScale       : d3.scale.linear().domain([0,110]).range([0,1]),
    groupScale      : {},
    
    //data settings
    currentYearDataColumn   : 'budget_2013',
    previousYearDataColumn  : 'change',
    data                    : nytg.budget_array_data,
    categoryPositionLookup  : {},
    categoriesList          : [],
    
    // 
    // 
    // 
    init: function() {
      var that = this;
      
      this.scatterPlotY = this.changeScale(0);
      
      this.pctFormat = function(p){
        if (p === Infinity ||p === -Infinity) {
          return "N.A."
        } else {
          return that.pFormat(p)
        }
        
      }
      
      this.radiusScale = function(n){ return that.rScale(Math.abs(n)); };
      this.getStrokeColor = function(d){
        // if (d.isNegative) {
        //   return "#333"
        // }
        return that.strokeColor(d.changeCategory);
      };
      this.getFillColor = function(d){
        if (d.isNegative) {
          return "#fff"
        }
        return that.fillColor(d.changeCategory);
      };
      
      this.boundingRadius = this.radiusScale(this.totalValue);
      this.centerX = this.width / 2;
      this.centerY = 300;
      
      nytg.category_data.sort(function(a, b){  
        return b['total'] - a['total'];  
      });
      
      //calculates positions of the category clumps
      //it is probably overly complicated
      var columns = [4, 7, 9, 9]
          rowPadding = [150, 100, 90, 80, 70],
          rowPosition = [220, 450, 600, 720, 817],
          rowOffsets = [130, 80, 60, 45, 48]
          currentX = 0,
          currentY = 0;
      for (var i=0; i < nytg.category_data.length; i++) {
        var t = 0, 
            w,
            numInRow = -1,
            positionInRow = -1,
            currentRow = -1,
            cat = nytg.category_data[i]['label'];
        // calc num in this row
        for (var j=0; j < columns.length; j++) {
          if (i < (t + columns[j])) {
            numInRow = columns[j];
            positionInRow = i - t;
            currentRow = j;
            break;
          };
          t += columns[j];
        };
        if (numInRow === -1) {
          numInRow = nytg.category_data.length - d3.sum(columns);
          currentRow = columns.length;
          positionInRow = i  - d3.sum(columns)
        };
        nytg.category_data[i].row = currentRow;
        nytg.category_data[i].column = positionInRow;
        w = (this.width - 2*rowPadding[currentRow]) / (numInRow-1)
        currentX = w * positionInRow + rowPadding[currentRow];
        currentY = rowPosition[currentRow];
        this.categoriesList.push(cat);
        this.categoryPositionLookup[cat] = {
          x:currentX, 
          y:currentY,
          w: w*0.9,
          offsetY: rowOffsets[currentRow],
          numInRow:numInRow,
          positionInRow:positionInRow
        }        
      };
      
      //
      this.groupScale = d3.scale.ordinal().domain(this.categoriesList).rangePoints([0,1]);
      
      // Builds the nodes data array from the original data
      for (var i=0; i < this.data.length; i++) {
        var n = this.data[i];
        var out = {
          sid: n['id'],
          radius: this.radiusScale(n[this.currentYearDataColumn]),
          group: n['department'],
          change: n['variacio'],
		  variacio: n['variacio'],
		  sector: n['sector'],
          tram: n['tram'],
		  empreses: n['empreses'],
		  <?php if($ocupacio=='ok'){ ?>
			percent_total: n['percent_total'],
			percent_sector: n['percent_sector'],
			percent_tram: n['percent_tram'],
		  <?php } ?>
          changeCategory: this.categorizeChange(n['change']),
          value: n[this.currentYearDataColumn],
          name: n['name'],
          discretion: n['discretion'],
          isNegative: (n[this.currentYearDataColumn] < 0),
          positions: n.positions,
          x:Math.random() * 1000,
          y:Math.random() * 1000
        }
        if (n.positions.total) {
          out.x = n.positions.total.x + (n.positions.total.x - (that.width / 2)) * 0.5;
          out.y = n.positions.total.y + (n.positions.total.y - (150)) * 0.5;
        };
        if ((n[this.currentYearDataColumn] > 0)!==(n[this.previousYearDataColumn] > 0)) {
          out.change = "N.A.";
          out.changeCategory = 0;
        };
        this.nodes.push(out)
      };
      
      this.nodes.sort(function(a, b){  
        return Math.abs(b.value) - Math.abs(a.value);  
      });
      
      for (var i=0; i < this.nodes.length; i++) {
        if(!this.nodes[i].isNegative ){
          this.positiveNodes.push(this.nodes[i])
        }
      };
      
       this.svg = d3.select("#nytg-chartCanvas").append("svg:svg")
        .attr("width", this.width);
      
        //for (var i=0; i < this.changeTickValues.length; i++) {
			
         d3.select("#nytg-discretionaryOverlay").append("div")
           .html("<p  style=\"font-size:12px;\">25%</p>")
		   //Moure manualment línies de divisió
           .style("top",'320px')
		   .style("width","800px")
           .classed('nytg-discretionaryTick', true)
           //.classed('nytg-discretionaryZeroTick', (this.changeTickValues[i] === 0) )
			
		 d3.select("#nytg-discretionaryOverlay").append("div")
		  .html("<p  style=\"font-size:12px;\">-25%</p>")
		  //Moure manualment línies de divisió
		  .style("top",'540px')
		   .style("width","800px")
		  .classed('nytg-discretionaryTick', true)
		  //.classed('nytg-discretionaryZeroTick', (this.changeTickValues[i] === 0) )
       // };
        d3.select("#nytg-discretionaryOverlay").append("div")
          .html("<p  style=\"font-size:12px;\">0%</p>")
		  //Moure manualment línies de divisió
          .style("top", '430px')
		   .style("width","800px")
          .classed('nytg-discretionaryTick', true)
          //.classed('nytg-discretionaryZeroTick', true)
		
        d3.select("#nytg-discretionaryOverlay").append("div")
          .html("<p style=\"font-size:12px;\">+50% o superior</p>")
		  //Moure manualment línies de divisió
          .style("top", '210px')
		   .style("width","800px")
		  .classed('nytg-discretionaryTick', true)
          .classed('nytg-discretionaryTickLabel', true)
        d3.select("#nytg-discretionaryOverlay").append("div")
          .html("<p  style=\"font-size:12px;\">&minus;50% o inferior</p>")
		  //Moure manualment línies de divisió
          .style("top", '650px')
		   .style("width","800px")
		  .classed('nytg-discretionaryTick', true)
          .classed('nytg-discretionaryTickLabel', true)
        
          
      
      // total circle
      // this.svg.append("circle")
      //   .attr('r', this.radiusScale(this.totalValue))
      //   .style("stroke-width",1)
      //   .style('stroke',"#AAA")
      //   .style('fill','none')
      //   .attr('cx', this.width/2)
      //   .attr('cy', this.height/2);
        
      // deficit circle
      d3.select("#nytg-deficitCircle").append("circle")
        .attr('r', this.radiusScale(this.deficitValue))
        .attr('class',"nytg-deficitCircle")
        .attr('cx', 125)
        .attr('cy', 125);
        
        
      d3.select("#nytg-scaleKey").append("circle")
        .attr('r', this.radiusScale(100000000))
        .attr('class',"nytg-scaleKeyCircle")
        .attr('cx', 30)
        .attr('cy', 30);
      d3.select("#nytg-scaleKey").append("circle")
        .attr('r', this.radiusScale(10000000))
        .attr('class',"nytg-scaleKeyCircle")
        .attr('cx', 30)
        .attr('cy', 50);
      d3.select("#nytg-scaleKey").append("circle")
        .attr('r', this.radiusScale(1000000))
        .attr('class',"nytg-scaleKeyCircle")
        .attr('cx', 30)
        .attr('cy', 55);
		
		d3.select("#nytg-scaleKey2").append("circle")
        .attr('r', this.radiusScale(420000000))
        .attr('class',"nytg-scaleKeyCircle")
        .attr('cx', 30)
        .attr('cy', 30);
      d3.select("#nytg-scaleKey2").append("circle")
        .attr('r', this.radiusScale(42000000))
        .attr('class',"nytg-scaleKeyCircle")
        .attr('cx', 30)
        .attr('cy', 50);
      d3.select("#nytg-scaleKey2").append("circle")
        .attr('r', this.radiusScale(4200000))
        .attr('class',"nytg-scaleKeyCircle")
        .attr('cx', 30)
        .attr('cy', 55);
      
        
      var departmentOverlay = $j("#nytg-departmentOverlay")
      
      for (var i=0; i < nytg.category_data.length; i++) {
        var cat = nytg.category_data[i]['label']
        var catLabel = nytg.category_data[i]['short_label']
        var catTot = this.bigFormat(nytg.category_data[i]['total'])
        var catWidth = this.categoryPositionLookup[cat].w
        var catYOffset = this.categoryPositionLookup[cat].offsetY;
        var catNode;
        if (catLabel === "Other") {
          catNode = $j("<div class='nytg-departmentAnnotation nytg-row"+nytg.category_data[i]['row']+"'><p class='department'>"+catLabel+"</p></div>")
          
        } else {
          catNode = $j("<div class='nytg-departmentAnnotation nytg-row"+nytg.category_data[i]['row']+"'><p class='total'>"+catTot+"</p><p class='department'>"+catLabel+"</p></div>")
          
        }
          catNode.css({'left':this.categoryPositionLookup[cat].x-catWidth/2,'top': this.categoryPositionLookup[cat].y - catYOffset, 'width':catWidth})
        departmentOverlay.append(catNode)
          
      };
	  
	  
      
      // This is the every circle
      this.circle = this.svg.selectAll("circle")
          .data(this.nodes, function(d) { return d.sid; });
	
      this.circle.enter().append("svg:circle")
        .attr("r", function(d) { return 0; } )
        .style("fill", function(d) { return that.getFillColor(d); } )
        .style("stroke-width", 1)
        .attr('id',function(d){ return /*d.sid;*/d.name.toLowerCase().replace(/ /g,"_").split(".").join("").split("'").join("").split(",").join("")+'_'+d.group; })
		.style("display", function(d){ if (d.change == "N.A.") {return "none"}else{ return "block"};})
        .style("stroke", function(d){ return that.getStrokeColor(d); })
		//.on("mousedown", function(d,i){ d3.select(this).moveToBack();})
        .on("mouseover",function(d,i) { 
          var el = d3.select(this)
          /*var xpos = Number(el.attr('cx'))
          var ypos = (el.attr('cy') - d.radius - 10)*/
		  var xpos = 1000
          var ypos = 450
          el.style("stroke","#444").style("stroke-width",3);
		  var percent_teixit,percent_tram,percent_sector, total;
		  if(((Number(d.empreses)/98120)*100) < 0.005){
			  percent_teixit = '< 0,01';
		  }else{
			  percent_teixit = ((Number(d.empreses)/98120)*100).toFixed(2).replace('.',',');
		  }
		  <?php if($ocupacio=='ok') { ?>
			  percent_sector = d.percent_sector.replace('.',',');
		 <?php }else{ ?>
			  if(((Number(d.empreses)/d.sector)*100) < 0.005){
				  percent_sector = '< 0,01';
			  }else{
				  percent_sector = ((Number(d.empreses)/d.sector)*100).toFixed(2).replace('.',',');
			  } 
		 <?php } ?>
		  
		  <?php if($ocupacio=='ok') { ?>
			  percent_tram = d.percent_tram.replace('.',',');
		 <?php }else{ ?>
			  if(((Number(d.empreses)/d.tram)*100) < 0.005){
				  percent_tram = '< 0,01';
			  }else{
				  percent_tram = ((Number(d.empreses)/d.tram)*100).toFixed(2).replace('.',',');
			  }
		  <?php } ?>
		  
		  <?php if($ocupacio=='ok') { ?>
		  		total = d.percent_total.replace('.',',');
		  <?php } ?>
		  /*if(((Number(d.empreses)/471586)*100) < 0.005){
			  total = '< 0,01';
		  }else{
			  total = ((Number(d.empreses)/471586)*100).toFixed(2).replace('.',',');
		  }*/
		  var variacio_final = 0;
		  if (d.variacio == 999) variacio_final= "n.d.";
		  else variacio_final = d.variacio.toFixed(1).toString().replace('.',',') + "%";
			//d3.select(this).moveToFront();
          <?php if ($fitxa!=1 || ($fitxa==1 && $id_bolla==0)) { ?> d3.select("#nytg-tooltip").style('top',ypos+"px").style('left',xpos+"px").style('display','block') <?php } ?>
           /* .classed('nytg-plus', (d.changeCategory > 0))
            .classed('nytg-minus', (d.changeCategory < 0));*/
			<?php if($ocupacio=='no'){ ?>
			if(variacio_url=='ok'){
          d3.select("#nytg-tooltip .nytg-name").html('<div style="color:#444; padding:5px; font-weight:bold; text-align:center;">Sector: '+that.nameFormat(d.name)+'</div>')

          //d3.select("#nytg-tooltip .nytg-discretion").text(that.discretionFormat(d.discretion))
          d3.select("#nytg-tooltip .nytg-department").html('<div style="color:#444; padding:5px; font-weight:bold; text-align:center; font-size:14px;">Tramo: '+d.group+'</div>')
		  
          d3.select("#nytg-tooltip .nytg-value").html("<table style='width:100%'><tr><td style='border-bottom:1px solid #444; padding:5px; text-align:left; color:#ffa101; font-size:13px; font-weight:bold'>Empresas</td><td style='border-bottom:1px solid #444; padding:5px; text-align:right; font-size:13px; '>"+addCommas(d.empreses).replace(',','.')+"</td></tr><tr><td style='padding:5px; text-align:left; color:#ffa101; font-size:13px;'>% var. 20/11</td><td style='padding:5px; text-align:right; font-size:13px; '> "+variacio_final/*d.variacio.toFixed(1).toString().replace('.',',')*/+"</td></tr></table>")
		  }else{
		  d3.select("#nytg-tooltip .nytg-name").html('<div style="color:#444; padding:5px; font-weight:bold; text-align:center;">Sector: '+that.nameFormat(d.name)+'</div>')

          //d3.select("#nytg-tooltip .nytg-discretion").text(that.discretionFormat(d.discretion))
          d3.select("#nytg-tooltip .nytg-department").html('<div style="color:#444; padding:5px; font-weight:bold; text-align:center; font-size:14px;">Tramo: '+d.group+'</div>')
		  
			  d3.select("#nytg-tooltip .nytg-value").html("<table style='width:100%'><tr><td style='border-bottom:1px solid #444; padding:5px; text-align:left; color:#ffa101; font-size:13px; font-weight:bold'>Empresas</td><td style='border-bottom:1px solid #444; padding:5px; text-align:right; font-size:13px; '>"+addCommas(d.empreses).replace(',','.')+"</td></tr><tr><td style='border-bottom:1px solid #444; padding:5px; text-align:left; color:#ffa101; font-size:13px; font-weight:bold'>% Tejido total</td><td style='border-bottom:1px solid #444; padding:5px; text-align:right; font-size:13px; '> "+percent_teixit+"%</td></tr><tr><td style='border-bottom:1px solid #444; padding:5px; text-align:left; color:#ffa101; font-size:13px; font-weight:bold'>% Sector</td> <td style='border-bottom:1px solid #444; padding:5px; text-align:right; font-size:13px; '>"+percent_sector+"%</td></tr><tr><td style='padding:5px; text-align:left; color:#ffa101; font-size:13px; font-weight:bold'>% Tramo </td><td style='padding:5px; text-align:right; font-size:13px; '>"+percent_tram+"%</td></tr></table>")
		  
		  }
          <?php }else{ ?>
		  if(variacio_url=='ok'){
		   d3.select("#nytg-tooltip .nytg-name").html('<div style="color:#444; padding:5px; font-weight:bold; text-align:center;">Sector: '+that.nameFormat(d.name)+'</div>')

          //d3.select("#nytg-tooltip .nytg-discretion").text(that.discretionFormat(d.discretion))
          d3.select("#nytg-tooltip .nytg-department").html('<div style="color:#444; padding:5px; font-weight:bold; text-align:center;font-size:14px;">Tramo: '+d.group+'</div>')
          d3.select("#nytg-tooltip .nytg-value").html("<table style='width:100%'><tr><td style='border-bottom:1px solid #444; padding:5px; text-align:left; color:#ffa101; font-size:13px;'>Ocupados</td><td style='border-bottom:1px solid #444; padding:5px; text-align:right; font-size:13px; '>"+addCommas(d.empreses).replace(',','.')+"</td></tr><tr><td style='padding:5px; text-align:left; color:#ffa101; font-size:13px; '>% var. 20/11</td><td style='padding:5px; text-align:right; font-size:13px; '> "+variacio_final+"</td></tr></table>")
		  }else{
		  d3.select("#nytg-tooltip .nytg-name").html('<div style="color:#444; padding:5px; font-weight:bold; text-align:center;">Sector: '+that.nameFormat(d.name)+'</div>')

          //d3.select("#nytg-tooltip .nytg-discretion").text(that.discretionFormat(d.discretion))
          d3.select("#nytg-tooltip .nytg-department").html('<div style="color:#444; padding:5px; font-weight:bold; text-align:center;font-size:14px;">Tramo: '+d.group+'</div>')
          d3.select("#nytg-tooltip .nytg-value").html("<table style='width:100%'><tr><td style='border-bottom:1px solid #444; padding:5px; text-align:left; color:#ffa101; font-size:13px;'>Ocupados</td><td style='border-bottom:1px solid #444; padding:5px; text-align:right; font-size:13px; '>"+addCommas(d.empreses).replace(',','.')+"</td></tr><tr><td style='border-bottom:1px solid #444; padding:5px; text-align:left; color:#ffa101; font-size:13px; '>% Empleo total</td><td style='border-bottom:1px solid #444; padding:5px; text-align:right; font-size:13px; '> "+total+"%</td></tr><tr><td style='border-bottom:1px solid #444; padding:5px; text-align:left; color:#ffa101; font-size:13px;'>% Sector</td> <td style='border-bottom:1px solid #444; padding:5px; text-align:right; font-size:13px; '>"+percent_sector+"%</td></tr><tr><td style='padding:5px; text-align:left; color:#ffa101; font-size:13px;'>% Tramo </td><td style='padding:5px; text-align:right; font-size:13px; '>"+percent_tram+"%</td></tr></table>")
		  }
		  <?php } ?>
          var pctchngout = that.pctFormat(d.change)
          if (d.change == "N.A.") {
            pctchngout = "N.A."
          };
		  d3.select("#nytg-tooltip .nytg-change").html() })
          //d3.select("#nytg-tooltip .nytg-change").html('<br>'+pctchngout) })
		  //d3.select("#nytg-tooltip .nytg-change").html('<tr><td style="border-bottom:1px solid #444; padding:10px; text-align:left">% Tejido total</td><td style="border-bottom:1px solid #444; padding:10px; text-align:right"> '+((Number(d.empreses)/84270)*100).toFixed(1).replace('.',',')+'%</td></tr><tr><td style="border-bottom:1px solid #444; padding:10px; text-align:left">% Sector</td> <tr><td style="border-bottom:1px solid #444; padding:10px; text-align:right">'+((Number(d.empreses)/d.sector)*100).toFixed(1).replace('.',',')+'%</td></tr><tr><td style="border-bottom:1px solid #444; padding:10px; text-align:left">% Tramo </td><tr><td style="border-bottom:1px solid #444; padding:10px; text-align:right">'+((Number(d.empreses)/d.tram)*100).toFixed(1).replace('.',',')+'%</td></tr></table>') })
        .on("mouseout",function(d,i) { 
		//d3.select(this).moveToBack();
          d3.select(this)
          .style("stroke-width",1)
          .style("stroke", function(d){ return that.getStrokeColor(d); })
          d3.select("#nytg-tooltip").style('display','none')});
      
            
      this.circle.transition().duration(4000).attr("r", function(d){return d.radius})
      
    },
    
    
    
    
    // 
    // 
    // 
    getCirclePositions: function(){
      var that = this
      var circlePositions = {};
      this.circle.each(function(d){
        
        circlePositions[d.sid] = {
          x:Math.round(d.x),
          y:Math.round(d.y)
        }
        
        
      })
      return JSON.stringify(circlePositions)
    },
    
    
    
    // 
    // 
    // 
    start: function() {
      var that = this;

      this.force = d3.layout.force()
        .nodes(this.nodes)
        .size([this.width, this.height])
        
      // this.circle.call(this.force.drag)
      
    },
    
    

    
    // 
    // 
    // 
    totalLayout: function() {
      var that = this;
      this.force
        .gravity(-0.01)
        .charge(that.defaultCharge)
        .friction(0.9)
        .on("tick", function(e){
          that.circle
            .each(that.totalSort(e.alpha))
            .each(that.buoyancy(e.alpha))
            .attr("cx", function(d) { return d.x; })
            .attr("cy", function(d) { return d.y; });
        })
        .start();
      
    },
	
	totalLayout2: function() {
      var that = this;
      this.force
        .gravity(-0.01)
        .charge(that.defaultCharge)
        .friction(0.9)
        .on("tick", function(e){
          that.circle
            .each(that.totalSort(e.alpha))
            .each(that.buoyancy(e.alpha))
            .attr("cx", function(d) { return d.x; })
            .attr("cy", function(d) { return d.y; });
        })
        .start();
      
    },
    
    // 
    // 
    // 
    mandatoryLayout: function() {
      var that = this;
      this.force
        .gravity(0)
        .friction(0.9)
        .charge(that.defaultCharge)
        .on("tick", function(e){
          that.circle
            .each(that.mandatorySort(e.alpha))
            .each(that.buoyancy(e.alpha))
            .attr("cx", function(d) { return d.x; })
            .attr("cy", function(d) { return d.y; });
        })
        .start();
      
    },
    
    // 
    // 
    // 
    discretionaryLayout: function() {
      var that = this;
      this.force
        .gravity(0)
        .charge(0)
        .friction(0.2)
        .on("tick", function(e){
          that.circle
            .each(that.discretionarySort(e.alpha))
            .attr("cx", function(d) { return d.x; })
            .attr("cy", function(d) { return d.y; });
        })
        .start();
    },
	
	
    
    
    // 
    // 
    // 
    departmentLayout: function() {
      var that = this;
      this.force
        .gravity(0)
        .charge(1)
        .friction(0)
        .on("tick", function(e){
          that.circle
            // .each(that.departmentSort(e.alpha))
            // .each(that.collide(0.5))
            .each(that.staticDepartment(e.alpha))
            .attr("cx", function(d) { return d.x; })
            .attr("cy", function(d) { return d.y; });
        })
        .start();
    },
    
    
    // 
    // 
    // 
    comparisonLayout: function() {
      var that = this;
      this.force
        .gravity(0)
        .charge(that.defaultCharge)
        .friction(0.9)
        .on("tick", function(e){
          that.circle
            .each(that.comparisonSort(e.alpha))
            .attr("cx", function(d) { return d.x; })
            .attr("cy", function(d) { return d.y; });
        })
        .start();
      
    },
    
    
    // ----------------------------------------------------------------------------------------
    // FORCES
    // ----------------------------------------------------------------------------------------
    
    
    // 
    // 
    // 
    totalSort: function(alpha) {
      var that = this;
      return function(d){
        var targetY = that.centerY;
        var targetX = that.width / 2;
        
        
        if (d.isNegative) {
          if (d.changeCategory > 0) {
            d.x = - 200
          } else {
            d.x =  1100
          }
        }
        
        // if (d.positions.total) {
        //   targetX = d.positions.total.x
        //   targetY = d.positions.total.y
        // };
        
        
        
        // 
        d.y = d.y + (targetY - d.y) * (that.defaultGravity + 0.02) * alpha
        d.x = d.x + (targetX - d.x) * (that.defaultGravity + 0.02) * alpha
        
      };
    },
    
    // 
    // 
    // 
    buoyancy: function(alpha) {
      var that = this;
      return function(d){
          // d.y -= 1000 * alpha * alpha * alpha * d.changeCategory
          
          // if (d.changeCategory >= 0) {
          //   d.y -= 1000 * alpha * alpha * alpha
          // } else {
          //   d.y += 1000 * alpha * alpha * alpha
          // }
          
          
          var targetY = that.centerY - (d.changeCategory / 3) * that.boundingRadius
          d.y = d.y + (targetY - d.y) * (that.defaultGravity) * alpha * alpha * alpha * 100
          
          
          
      };
    },
    
    
    
    // 
    // 
    // 
    mandatorySort: function(alpha) {
      var that = this;
      return function(d){
        var targetY = that.centerY;
        var targetX = 0;
        
        if (d.isNegative) {
          if (d.changeCategory > 0) {
            d.x = - 200
          } else {
            d.x =  1100
          }
          return;
        }
        
        <?php if($ocupacio=='no'){?>
        if (d.discretion === that.DISCRETIONARY) {
          targetX = 380
		  targetY = 250;
        } else if ((d.discretion === that.MANDATORY)||(d.discretion === that.NET_INTEREST)) {
          targetX = 650
		  targetY = 270;
       
	   	//Microempresa
	    } else if ((d.discretion === that.PROVA)) {
          targetX = 550;
		  targetY = 370;
		  
		//Petita empresa
        } else if ((d.discretion === that.PROVA2)) {
          targetX = 380;
		  targetY = 450;
        } /*else {
          targetX = 900
        }*/;
        <?php }else{ ?>
		
		if (d.discretion === that.DISCRETIONARY) {
          targetX = 380
        } else if ((d.discretion === that.MANDATORY)||(d.discretion === that.NET_INTEREST)) {
          targetX = 600
		  targetY = 270;
       
	   	//Microempresa
	    } else if ((d.discretion === that.PROVA)) {
          targetX = 580;
		  targetY = 410;
		  
		//Petita empresa
        } else if ((d.discretion === that.PROVA2)) {
          targetX = 400;
		  targetY = 430;
        } /*else {
          targetX = 900
        }*/;
		
		<?php } ?>
        
        
        
        d.y = d.y + (targetY - d.y) * (that.defaultGravity) * alpha * 1.1
        d.x = d.x + (targetX - d.x) * (that.defaultGravity) * alpha * 1.1
      };
    },
    
    
    // 
    // 
    // 
    discretionarySort: function(alpha) {
      var that = this;
      return function(d){
        var targetY = that.height / 2;
        var targetX = 0;
        
        if (d.isNegative) {
          if (d.changeCategory > 0) {
            d.x = - 200
          } else {
            d.x =  1100
          }
          return;
        }
        
        
        if (d.discretion === "Discretionary") {
		  targetX = 200 ;
          //targetY = d.y;
		  targetY = that.changeScale(d.change);
          /*targetY = that.changeScale(d.change);
          targetX = 100 + that.groupScale(d.group)*(that.width - 120);
          if (isNaN(targetY)) {targetY = that.centerY};
          if (targetY > (that.height-80)) {targetY = that.height-80};
          if (targetY < 80) {targetY = 80};*/
          
        } else if (d.discretion === "Mandatory") {
          targetX = 350 ;
          //targetY = d.y;
		  targetY = that.changeScale(d.change);
        } else if (d.discretion === "PROVA") {
          targetX = 700;
          //targetY = d.y;
		  targetY = that.changeScale(d.change);
        } else if (d.discretion === "PROVA2") {
          targetX = 500 ;
          //targetY = d.y;
		  targetY = that.changeScale(d.change);
        } /*else {
          targetX = 0
        }*/;
        
        d.y = d.y + (targetY - d.y) * Math.sin(Math.PI * (1 - alpha*10)) * 0.2
        d.x = d.x + (targetX - d.x) * Math.sin(Math.PI * (1 - alpha*10)) * 0.1
      };
    },
    
    
    // 
    // 
    // 
    departmentSort: function(alpha){
      var that = this;
      return function(d){
        var targetY = 0,
            targetX = 0;
        
        if (that.categoryPositionLookup[d.group]) {
          targetY = that.categoryPositionLookup[d.group].y;
          targetX = that.categoryPositionLookup[d.group].x;
        } else {
        };
        
        
        var r =  Math.max(5, d.radius)
        d.y = d.y + (targetY - d.y) * (that.defaultGravity) * alpha * 0.5 * r
        d.x = d.x + (targetX - d.x) * (that.defaultGravity) * alpha * 0.5 * r
        
      };
    },
    
    
    
    
    // 
    // 
    // 
    staticDepartment: function(alpha) {
      var that = this;
      return function(d){
        var targetY = 0;
        var targetX = 0;
        
        if (d.positions.department) {
          targetX = d.positions.department.x;
          targetY = d.positions.department.y;
        };
        
        d.y += (targetY - d.y) * Math.sin(Math.PI * (1 - alpha*10)) * 0.6
        d.x += (targetX - d.x) * Math.sin(Math.PI * (1 - alpha*10)) * 0.4
      };
    },
    
    // 
    // 
    // 
    comparisonSort: function(alpha) {
      var that = this;
      return function(d){
        var targetY = that.height / 2;
        var targetX = 650;
        
        
        d.y = d.y + (targetY - d.y) * (that.defaultGravity) * alpha
        d.x = d.x + (targetX - d.x) * (that.defaultGravity) * alpha
      };
    },
    
    
    
    // 
    // 
    // 
    collide: function(alpha){
      var that = this;
      var padding = 6;
      var quadtree = d3.geom.quadtree(this.nodes);
      return function(d) {
        var r = d.radius + that.maxRadius + padding,
            nx1 = d.x - r,
            nx2 = d.x + r,
            ny1 = d.y - r,
            ny2 = d.y + r;
        quadtree.visit(function(quad, x1, y1, x2, y2) {
          if (quad.point && (quad.point !== d) && (d.group === quad.point.group)) {
            var x = d.x - quad.point.x,
                y = d.y - quad.point.y,
                l = Math.sqrt(x * x + y * y),
                r = d.radius + quad.point.radius;
            if (l < r) {
              l = (l - r) / l * alpha;
              d.x -= x *= l;
              d.y -= y *= l;
              quad.point.x += x;
              quad.point.y += y;
            }
          }
          return x1 > nx2
              || x2 < nx1
              || y1 > ny2
              || y2 < ny1;
        });
      };
        
    }
    
  }
};

  
  




/********************************
 ** FILE: ChooseList.js
 ********************************/

var nytg = nytg || {};
var $j = jQuery;

nytg.ChooseList = function(node, changeCallback) {
  this.container = $j(node);
  this.selectedNode = null;
  this.currentIndex = null;
  this.onChange = changeCallback;
  this.elements = this.container.find('li');
  this.container.find('li').on('click',$j.proxy(this.onClickHandler, this));
  <?php 
  if($ocupacio=='ok'){
  	echo 'this.selectByIndex(0);';
  }else{
  	echo 'this.selectByIndex(0);';
  }
  ?>
  
};

nytg.ChooseList.prototype.onClickHandler = function(evt) {
  evt.preventDefault();
  this.selectByElement(evt.currentTarget);
};


nytg.ChooseList.prototype.selectByIndex = function(i) {
  this.selectByElement(this.elements[i])
};


nytg.ChooseList.prototype.selectByElement = function(el) {
  if (this.selectedNode) {
    $j(this.selectedNode).removeClass("selected");
  };
  $j(el).addClass("selected");
  for (var i=0; i < this.elements.length; i++) {
    if (this.elements[i] === el) {
      this.currentIndex = i;
    }
  };
  this.selectedNode = el;
  this.onChange(this);
};



/********************************
 ** FILE: base.js
 ********************************/

var $j = jQuery;

nytg.filename = function(index){
  var tabs = [
  "total",
  "mandatory",
  "discretionary",
  "department"];
  return tabs[index];
}
$j("#save").click(function(){
  $j.ajax({ 
    type: "POST", 
    url: "/save", 
    data: {
      'filename':nytg.filename(nytg.mainNav.currentIndex),
      'contents':nytg.c.getCirclePositions()
    }
  });
  
})


  
nytg.ready = function() {
  var that = this;
  nytg.c = new nytg.Chart();
  nytg.c.init();
  nytg.c.start();
  
  this.highlightedItems = [];
  
   /*nytg.s = new nytg.SearchBox("nytg-search", nytg.budget_array_data, "name", "department", "budget_2012", "id");
   nytg.s.findCallback = function(evt){
     var foundId = evt.id;    
     
     for (var i=0; i < that.highlightedItems.length; i++) {
       $j("#nytg-circle"+that.highlightedItems[i]).css({'stroke-width':1});
     };
   
     that.highlightedItems = [evt.id];
     for (var i=0; i < that.highlightedItems.length; i++) {
       $j("#nytg-circle"+that.highlightedItems[i]).css({'stroke-width':20});
     };
     
   }*/

  
  

  var currentOverlay = undefined;
  nytg.mainNav = new nytg.ChooseList($j(".nytg-navigation"), onMainChange);
  function onMainChange(evt) {
    var tabIndex = evt.currentIndex
    if (this.currentOverlay !== undefined) {
      this.currentOverlay.hide();
    };
    if (tabIndex === 0) {
      nytg.c.totalLayout();
	  <?php if($ocupacio=='no'){
	  			echo 'this.currentOverlay = $j("#nytg-totalOverlay");';
			 }else{
			 	echo 'this.currentOverlay = $j("#nytg-totalOverlay2");';
			 } ?>
      
      this.currentOverlay.delay(300).fadeIn(500);
      $j("#nytg-chartFrame").css({'height':650});
    } else if (tabIndex === 1){
      nytg.c.mandatoryLayout();
      this.currentOverlay = $j("#nytg-mandatoryOverlay");
      this.currentOverlay.delay(300).fadeIn(500);
      $j("#nytg-chartFrame").css({'height':650});
    } else if (tabIndex === 2){
      nytg.c.discretionaryLayout();
      this.currentOverlay = $j("#nytg-discretionaryOverlay");
      this.currentOverlay.delay(300).fadeIn(500);
      $j("#nytg-chartFrame").css({'height':650});
    } else if (tabIndex === 4){
      nytg.c.comparisonLayout();
      this.currentOverlay = $j("#nytg-departmentOverlay");
      this.currentOverlay.delay(300).fadeIn(500);
      $j("#nytg-chartFrame").css({'height':750});
    } /*else if (tabIndex === 5){
      nytg.c.departmentLayout();
      this.currentOverlay = $j("#nytg-comparisonOverlay");
      this.currentOverlay.delay(300).fadeIn(500);
      $j("#nytg-chartFrame").css({'height':950});
    }*/
    
  }
  





}

if (!!document.createElementNS && !!document.createElementNS('http://www.w3.org/2000/svg', "svg").createSVGRect){
  $j(document).ready($j.proxy(nytg.ready, this));
} else {
  $j("#nytg-chartFrame").hide();
  // $j("#nytg-error").show();
}


</script>
<!--END Stencil generated cercador. -->    </div><!--close main free form -->
<div style="position:absolute; top:28px; left:410px; z-index:1000; <?php if ($fitxa==1) echo "display:none;"; ?>">
	<input id="neteja" name="neteja" type="button" onclick="neteja()" value="x" style="position: absolute;  top: 13px;  left: 160px;  border: 0px;  border-radius: 50%;  color: #fff;  background: #dedede; cursor:pointer;padding: 0px 4px 2px 4px;"/>
	<input id="cercador" name="cercador" type="text" onKeyPress="cercador(event,this.value)" onBlur="neteja2()" placeholder="Buscar..." style=" font-family: Inter,Arial,sans-serif; color: #999; font-size: 14px; cursor: pointer; float: left; padding: 10px 18px; border: solid 1px #CCC; background: #ffffff; margin: 0 0; border-radius:5px;" />
</div>
<script type="text/javascript">
function jsUcfirst(string){
    return string.charAt(0).toUpperCase() + string.slice(1);
}

function neteja(){
	
	var valor1 = $j("#cercador").val();
	var valor = valor1.split(".").join("").split("'").join("").split(",").join("").split(" ").join("_");
		var userInput = document.querySelector('[id*='+valor.toLowerCase()+']').id.replace('_MICROEMPRESA','').replace('_PEQUEÑA-EMPRESA','').replace('_MEDIANA-EMPRESA','').replace('_GRAN-EMPRESA','');
		var theNode1 = d3.select("#"+userInput+'_MICROEMPRESA');
		var theNode2 = d3.select("#"+userInput+'_PEQUEÑA-EMPRESA');
		var theNode3 = d3.select("#"+userInput+'_MEDIANA-EMPRESA');
		var theNode4 = d3.select("#"+userInput+'_GRAN-EMPRESA');
		theNode1.moveToBack();
		theNode2.moveToBack();
		theNode3.moveToBack();
		theNode4.moveToBack();
	//alert(userInput);
	$j("circle").css('opacity','1');
	$j("#cercador").val('');		
}

function neteja2(){
	if($j("#cercador").val() == ''){
		$j("circle").css('opacity','1');
	}
}

function cercador(e,valor) {
	if(valor ==''){
		$j("circle").css('opacity','1');	
	}
	if(e.keyCode === 13){
		e.preventDefault();
		//var userInput = document.getElementById("cercador");
		valor = valor.split(".").join("").split("'").join("").split(",").join("").split(" ").join("_");
		var userInput = document.querySelector('[id*='+valor.toLowerCase()+']').id.replace('_MICROEMPRESA','').replace('_PEQUEÑA-EMPRESA','').replace('_MEDIANA-EMPRESA','').replace('_GRAN-EMPRESA','');
		var theNode1 = d3.select("#"+userInput+'_MICROEMPRESA');
		var theNode2 = d3.select("#"+userInput+'_PEQUEÑA-EMPRESA');
		var theNode3 = d3.select("#"+userInput+'_MEDIANA-EMPRESA');
		var theNode4 = d3.select("#"+userInput+'_GRAN-EMPRESA');
		$j("circle").css('opacity','.1');	
		theNode1.style("opacity", "1");
		theNode2.style("opacity", "1");
		theNode3.style("opacity", "1");
		theNode4.style("opacity", "1");
		//alert(userInput);
		//alert($j("svg *").filter(function() {return(this.id == userInput);}).length);
		
	}
}

$j("#cercador").keyup(function() {
	
    var valor = this.value.split(".").join("").split("'").join("").split(",").join("").split(" ").join("_");
	var userInput = document.querySelector('[id*='+valor.toLowerCase()+']').id.replace('_MICROEMPRESA','').replace('_PEQUEÑA-EMPRESA','').replace('_MEDIANA-EMPRESA','').replace('_GRAN-EMPRESA','');
		var theNode1 = d3.select("#"+userInput+'_MICROEMPRESA');
		var theNode2 = d3.select("#"+userInput+'_PEQUEÑA-EMPRESA');
		var theNode3 = d3.select("#"+userInput+'_MEDIANA-EMPRESA');
		var theNode4 = d3.select("#"+userInput+'_GRAN-EMPRESA');

		if(valor != '' && valor.length > 2){
			//alert(userInput);
			$j("circle").css('opacity','.1');	
			$j(".nytg-scaleKeyCircle").css('opacity','1');	
			theNode1.style("opacity", "1").moveToFront();
			theNode2.style("opacity", "1").moveToFront();
			theNode3.style("opacity", "1").moveToFront();
			theNode4.style("opacity", "1").moveToFront();
			//alert($j("svg *").filter(function() {return(this.id == userInput);}).length);
		}else{
			$j("circle").css('opacity','1');
			//alert(nom_bolla);
		}
});

$j( "li" ).click(function() {
  $j(".info").css("display","none");
});
$j( "span" ).mouseover(function() {
  $j(".info").css("display","block");
});

d3.selection.prototype.moveToFront = function() {  
	  return this.each(function(){
		this.parentNode.appendChild(this);
	  });
	};
d3.selection.prototype.moveToBack = function() {  
	return this.each(function() { 
		var firstChild = this.parentNode.firstChild; 
		if (firstChild) { 
			this.parentNode.insertBefore(this, firstChild); 
		} 
	});
};
	
	//marcam la bolla que ens arriba de paràmetre desde la fitxa de patró
<?php if ($bolla!=""){ ?>
	window.onload = function(){
			// Code. . .
		document.getElementById("<?php echo $bolla; ?>").style.stroke = "#F00";
		document.getElementById("<?php echo $bolla; ?>").style.strokeWidth = "3px";
		var info_bolla = nytg.budget_array_data.find(function(element){
			return element.id == "<?php echo $id_bolla; ?>";
		});
		var percent_teixit, percent_sector, percent_tram;
		if(((Number(info_bolla.empreses)/98120)*100) < 0.005){
			  percent_teixit = '< 0,01';
		  }else{
			  percent_teixit = ((Number(info_bolla.empreses)/98120)*100).toFixed(2).replace('.',',');
		  }
		  if(((Number(info_bolla.empreses)/info_bolla.sector)*100) < 0.005){
			  percent_sector = '< 0,01';
		  }else{
			  percent_sector = ((Number(info_bolla.empreses)/info_bolla.sector)*100).toFixed(2).replace('.',',');
		  }
		  if(((Number(info_bolla.empreses)/info_bolla.tram)*100) < 0.005){
			  percent_tram = '< 0,01';
		  }else{
			  percent_tram = ((Number(info_bolla.empreses)/info_bolla.tram)*100).toFixed(2).replace('.',',');
		  }
		document.getElementById("tram_fitxa").innerHTML = info_bolla.department;
		document.getElementById("sector_fitxa").innerHTML = info_bolla.name;
		document.getElementById("empreses_fitxa").innerHTML = addCommas(info_bolla.empreses).replace(',','.');
		document.getElementById("teixit_fitxa").innerHTML = percent_teixit + '%';
		document.getElementById("psector_fitxa").innerHTML = percent_sector + '%';
		document.getElementById("ptram_fitxa").innerHTML = percent_tram + '%';
		document.getElementById("bolla_fitxa").style.visibility="visible";
		
	}
<?php } ?>
</script>
</body>
</html>