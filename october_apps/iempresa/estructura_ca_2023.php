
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
		
		variacio_url='no';

		function variacio(urlVariable){ 
    		variacio_url=urlVariable;
			 $("#nytg-nav-discretionary").load("estructura_ca_2023.php?"+urlVariable);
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
            var y = e.pageY-30;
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

<div class="info" id="GRAN-EMPRESA-TEJIDO" style="margin-top:300px; margin-left:200px">
	<?php echo '<table style=" width:100%"><tr><td colspan="2" style="color:#444; font-weight:bold; text-align:center; font-size:14px; padding:4px;">Tram: GRAN-EMPRESA</td></tr>
     
     <tr><td style=" background:#fff;  color:#ffa101; padding:4px; text-align:left; border-bottom:1px solid #444;"><b>Empreses</b></td><td style=" background:#fff; color:#444; padding:4px; text-align:right; border-bottom:1px solid #444;">72</td></tr>
	 <tr><td style=" background:#fff; font-weight:lighter; color:#ffa101; padding:4px; text-align:left; "><b>% var. 21/10</b></td><td style=" background:#fff; color:#444; padding:4px; text-align:right;">30,9%</td></tr>';
	 
	 //echo '<tr><td style=" background:#fff; font-weight:lighter; color:#ffffff; background:#ffa101;  padding:4px; text-align:left; border-bottom:0px solid #444;" colspan="2"><a href="#openModal0">Vols revisar l\'evoluci&oacute; temporal d\'aquest tram del teixit empresarial?</a></td></tr>';
	 
     echo'</table>'; 
	 ?>
 </div>
 
 <div class="info" id="MEDIANA-EMPRESA-TEJIDO" style="margin-top:300px; margin-left:200px">
	<?php echo '<table style=" width:100%"><tr><td colspan="2" style="color:#444; font-weight:bold; text-align:center; font-size:14px; padding:4px;">Tram: MITJANA-EMPRESA</td></tr>
     
     <tr><td style=" background:#fff;  color:#ffa101; padding:4px; text-align:left; border-bottom:1px solid #444;"><b>Empreses</b></td><td style=" background:#fff; color:#444; padding:4px; text-align:right; border-bottom:1px solid #444;">446</td></tr>
	 <tr><td style=" background:#fff; font-weight:lighter; color:#ffa101; padding:4px; text-align:left; "><b>% var. 21/10</b></td><td style=" background:#fff; color:#444; padding:4px; text-align:right; ">-0,2%</td></tr>';
	 
	 //echo '<tr><td style=" background:#fff; font-weight:lighter; color:#ffffff; background:#ffa101;  padding:4px; text-align:left; border-bottom:0px solid #444;" colspan="2"><a href="#openModal1">Vols revisar l\'evoluci&oacute; temporal d\'aquest tram del teixit empresarial?</a></td></tr>';
	 
     echo '</table>'; 
	 ?>
 </div>
 
 <div class="info" id="PEQUENA-EMPRESA-TEJIDO" style="margin-top:300px; margin-left:200px">
	<?php echo '<table style=" width:100%"><tr><td colspan="2" style="color:#444; font-weight:bold; text-align:center; font-size:14px; padding:4px;">Tram: PETITA-EMPRESA</td></tr>
     
     <tr><td style=" background:#fff;  color:#ffa101; padding:4px; text-align:left; border-bottom:1px solid #444;"><b>Empreses</b></td><td style=" background:#fff; color:#444; padding:4px; text-align:right; border-bottom:1px solid #444;">3.470</td></tr>
	 <tr><td style=" background:#fff; font-weight:lighter; color:#ffa101; padding:4px; text-align:left;"><b>% var. 21/10</b></td><td style=" background:#fff; color:#444; padding:4px; text-align:right;">6,9%</td></tr>';
	 
	 //echo '<tr><td style=" background:#fff; font-weight:lighter; color:#ffffff; background:#ffa101;  padding:4px; text-align:left; border-bottom:0px solid #444;" colspan="2"><a href="#openModal2">Vols revisar l\'evoluci&oacute; temporal d\'aquest tram del teixit empresarial?</a></td></tr>';
	 
     echo '</table>'; 
	 ?>
 </div>
 
 <div class="info" id="MICROEMPRESA-TEJIDO" style="margin-top:300px; margin-left:200px">
	<?php echo '<table style=" width:100%"><tr><td colspan="2" style="color:#444; font-weight:bold; text-align:center; font-size:14px; padding:4px;">Tram: MICROEMPRESA</td></tr>
     
     <tr><td style=" background:#fff;  color:#ffa101; padding:4px; text-align:left; border-bottom:1px solid #444;"><b>Empreses</b></td><td style=" background:#fff; color:#444; padding:4px; text-align:right; border-bottom:1px solid #444;">97.248</td></tr>
	 <tr><td style=" background:#fff; font-weight:lighter; color:#ffa101; padding:4px; text-align:left;"><b>% var. 21/10</b></td><td style=" background:#fff; color:#444; padding:4px; text-align:right;">16,2%</td></tr>';
	 
	// echo '<tr><td style=" background:#fff; font-weight:lighter; color:#ffffff; background:#ffa101;  padding:4px; text-align:left; border-bottom:0px solid #444;" colspan="2"><a href="#openModal3">Vols revisar l\'evoluci&oacute; temporal d\'aquest tram del teixit empresarial?</a></td></tr>';
	 
     echo'</table>'; 
	 ?>
 </div>
 
 <!--EMPLEO-->
 
 <div class="info" id="GRAN-EMPRESA-EMPLEO" style="margin-top:300px; margin-left:200px">
	<?php echo '<table style=" width:100%"><tr><td colspan="2" style="color:#444; font-weight:bold; text-align:center; font-size:14px; padding:4px;">Tram: GRAN-EMPRESA</td></tr>
     
     <tr><td style=" background:#fff;  color:#ffa101; padding:4px; text-align:left; border-bottom:1px solid #444;"><b>Ocupats</b></td><td style=" background:#fff; color:#444; padding:4px; text-align:right; border-bottom:1px solid #444;">90.077</td></tr>
	 <tr><td style=" background:#fff; font-weight:lighter; color:#ffa101; padding:4px; text-align:left;"><b>% var. 21/10</b></td><td style=" background:#fff; color:#444; padding:4px; text-align:right;">26,6%</td></tr>';
	 
	 //echo '<tr><td style=" background:#fff; font-weight:lighter; color:#ffffff; background:#ffa101;  padding:4px; text-align:left; border-bottom:0px solid #444;" colspan="2"><a href="#openModal4">Vols revisar l\'evoluci&oacute; temporal d\'aquest tram del teixit empresarial?</a></td></tr>';
	 
     echo '</table>'; 
	 ?>
 </div>
 
 <div class="info" id="MEDIANA-EMPRESA-EMPLEO" style="margin-top:300px; margin-left:200px">
	<?php echo '<table style=" width:100%"><tr><td colspan="2" style="color:#444; font-weight:bold; text-align:center; font-size:14px; padding:4px;">Tram: MITJANA-EMPRESA</td></tr>
     
     <tr><td style=" background:#fff;  color:#ffa101; padding:4px; text-align:left; border-bottom:1px solid #444;"><b>Ocupats</b></td><td style=" background:#fff; color:#444; padding:4px; text-align:right; border-bottom:1px solid #444;">90.294</td></tr>
	 <tr><td style=" background:#fff; font-weight:lighter; color:#ffa101; padding:4px; text-align:left;"><b>% var. 21/10</b></td><td style=" background:#fff; color:#444; padding:4px; text-align:right;">28,0%</td></tr>';
	 
	 //echo '<tr><td style=" background:#fff; font-weight:lighter; color:#ffffff; background:#ffa101;  padding:4px; text-align:left; border-bottom:0px solid #444;" colspan="2"><a href="#openModal5">Vols revisar l\'evoluci&oacute; temporal d\'aquest tram del teixit empresarial?</a></td></tr>';
	 
     echo '</table>'; 
	 ?>
 </div>
 
 <div class="info" id="PEQUENA-EMPRESA-EMPLEO" style="margin-top:300px; margin-left:200px">
	<?php echo '<table style=" width:100%"><tr><td colspan="2" style="color:#444; font-weight:bold; text-align:center; font-size:14px; padding:4px;">Tram: PETITA-EMPRESA</td></tr>
     
     <tr><td style=" background:#fff;  color:#ffa101; padding:4px; text-align:left; border-bottom:1px solid #444;"><b>Ocupats</b></td><td style=" background:#fff; color:#444; padding:4px; text-align:right; border-bottom:1px solid #444;">120.134</td></tr>
	 <tr><td style=" background:#fff; font-weight:lighter; color:#ffa101; padding:4px; text-align:left;"><b>% var. 21/10</b></td><td style=" background:#fff; color:#444; padding:4px; text-align:right;">22,2%</td></tr>';
	 
	// echo '<tr><td style=" background:#fff; font-weight:lighter; color:#ffffff; background:#ffa101;  padding:4px; text-align:left; border-bottom:0px solid #444;" colspan="2"><a href="#openModal6">Vols revisar l\'evoluci&oacute; temporal d\'aquest tram del teixit empresarial?</a></td></tr>';
	 
     echo '</table>'; 
	 ?>
 </div>
 
 <div class="info" id="MICROEMPRESA-EMPLEO" style="margin-top:300px; margin-left:200px">
	<?php echo '<table style=" width:100%"><tr><td colspan="2" style="color:#444; font-weight:bold; text-align:center; font-size:14px; padding:4px;">Tram: MICROEMPRESA</td></tr>
     
     <tr><td style=" background:#fff;  color:#ffa101; padding:4px; text-align:left; border-bottom:1px solid #444;"><b>Ocupats</b></td><td style=" background:#fff; color:#444; padding:4px; text-align:right; border-bottom:1px solid #444;">137.488</td></tr>
	 <tr><td style=" background:#fff; font-weight:lighter; color:#ffa101; padding:4px; text-align:left; "><b>% var. 21/10</b></td><td style=" background:#fff; color:#444; padding:4px; text-align:right; ">5,0%</td></tr>';
	 
	 //echo '<tr><td style=" background:#fff; font-weight:lighter; color:#ffffff; background:#ffa101;  padding:4px; text-align:left; border-bottom:0px solid #444;" colspan="2"><a href="#openModal7">Vols revisar l\'evoluci&oacute; temporal d\'aquest tram del teixit empresarial?</a></td></tr>';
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
	
	echo '<div style="width:765px; z-index:1000; position:relative;top:-130px;"><a href="#close" title="Close" class="close">X</a><center><p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; ">MITJANA-EMPRESA</p></center></div>';
	
	
	echo '<div id="multiline1" style=" position:relative; left:-200px; top:-450px"></div>';
	
	echo '</div>';
	
	echo '<div id="openModal2" class="modalDialog">';
	
	echo '<div style="width:765px; z-index:1000; position:relative;top:-130px;"><a href="#close" title="Close" class="close">X</a><center><p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; ">PETITA-EMPRESA</p></center></div>';
	
	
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
<li id="nytg-nav-all" <?php if($ocupacio=='ok'){echo 'onClick="javascript:window.location.href=\'estructura_ca_2023.php?ocupacio=no\'"';}else{ echo 'onClick="javascript:variacio(\'no\')"';}; ?>>Teixit</li>
<li id="nytg-nav-mandatory" onClick="javascript:variacio('no')">Composici&oacute;</li>
<li id="nytg-nav-discretionary" onClick="javascript:variacio('ok')">Variaci&oacute;</li>
<li id="nytg-nav-mandatory2" <?php if($ocupacio=='no'){echo 'onClick="javascript:window.location.href=\'estructura_ca_2023.php?ocupacio=ok\'"';}; ?>>Ocupaci&oacute;</li>
<?php }else{ ?>
<li id="nytg-nav-mandatory2" <?php if($ocupacio=='no'){echo 'onClick="javascript:window.location.href=\'/estructura_ca_2023.php?ocupacio=ok\'"';}else{ echo 'onClick="javascript:variacio(\'no\')"';}; ?>>Ocupaci&oacute;</li>
<li id="nytg-nav-mandatory" onClick="javascript:variacio('no')">Composici&oacute;</li>
<li id="nytg-nav-discretionary" onClick="javascript:variacio('ok')">Variaci&oacute;</li>
<li id="nytg-nav-all" <?php if($ocupacio=='ok'){echo 'onClick="javascript:window.location.href=\'estructura_ca_2023.php?ocupacio=no\'"';}; ?>>Teixit</li>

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
<h5>101.236 unitats empresarials</h5>
<p><b>233 segments</b><br> (per mida i sector)</p>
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
<div style="left:52px;top:10px;width:20px;" class="nytg-circleKeyLabel"><span style="left:25px;font-size: 13px; width: 120px;">1.000 empreses</span></div>
<div style="left:32px;top:42px;" class="nytg-circleKeyLabel"><span style="font-size: 13px; width: 120px;">100 empreses</span></div>
<div style="left:32px;top:57px;" class="nytg-circleKeyLabel" ><span style="font-size: 13px; width: 120px;">10 empreses</span></div>
<svg id="nytg-scaleKey"></svg>
</div>
<p><b>Trams:</b></p>
<ul class="nytg-colorSwatches">
<li class="change-decrease3"></li><span style="font-size: 13px;">&nbsp;&nbsp;&nbsp;Microempresa</span>
</ul>
<br>
<ul class="nytg-colorSwatches">
<li class="change-decrease2"></li><span style="font-size: 13px;">&nbsp;&nbsp;&nbsp;Petita-empresa</span>
</ul>
<br>
<ul class="nytg-colorSwatches">
<li class="change-decrease1"></li><span style="font-size: 13px;">&nbsp;&nbsp;&nbsp;Mitjana-empresa</span>
</ul>
<br>
<ul class="nytg-colorSwatches">
<li class="change-increase3"></li><span style="font-size: 13px;">&nbsp;&nbsp;&nbsp;Gran-empresa</span>
</ul>
<?php if ($fitxa==1 && $id_bolla!=0) { ?>
<br>
<ul class="nytg-colorSwatches">
<li><div class="mi_segmento"></div></li><span style="font-size: 13px;">&nbsp;&nbsp;&nbsp;Segment de referència</span>
</ul>
<?php } ?>

</div>
</div>

<div class="nytg-overlay" id="nytg-totalOverlay2" >
<div class="nytg-overview">
<h5>437.993 ocupats</h5>
<p><b>232 segments</b><br> (per mida i sector)</p>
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
<div style="left:52px;top:10px;width:20px;" class="nytg-circleKeyLabel"><span style="left:25px;font-size: 13px; width: 120px;">5.000 ocupats</span></div>
<div style="left:32px;top:42px;" class="nytg-circleKeyLabel"><span style="font-size: 13px; width: 120px;">500 ocupats</span></div>
<div style="left:32px;top:57px;" class="nytg-circleKeyLabel"><span style="font-size: 13px; width: 120px;">50 ocupats</span></div>
<svg id="nytg-scaleKey2"></svg>
</div>
<p><b>Tramos:</b></p>
<ul class="nytg-colorSwatches">
<li class="change-decrease3"></li><span style="font-size: 13px;">&nbsp;&nbsp;&nbsp;Microempresa</span>
</ul>
<br>
<ul class="nytg-colorSwatches">
<li class="change-decrease2"></li><span style="font-size: 13px;">&nbsp;&nbsp;&nbsp;Petita-empresa</span>
</ul>
<br>
<ul class="nytg-colorSwatches">
<li class="change-decrease1"></li><span style="font-size: 13px;">&nbsp;&nbsp;&nbsp;Mitjana-empresa</span>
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
<p><strong style="font-size:16px;padding-bottom:4px;display:block;">72 unitats </strong></p>
<p style="font-size:14px">0,1% del teixit empresarial</p>
</div>

<div style="position:absolute; left:30px; top:400px; width:130px">
<h5>PETITA-EMPRESA</h5>
<p><strong style="font-size:16px;padding-bottom:4px;display:block;">3.470 unitats</strong></p>
<p style="font-size:14px">3,4% del teixit empresarial</p>
</div>

<div style="position:absolute; left:850px; top:400px; width:130px">
<h5>MICROEMPRESA</h5>
<p><strong style="font-size:16px;padding-bottom:4px;display:block;">97.248 unitats </strong></p>
<p style="font-size:14px">96,1% del teixit empresarial</p>
</div>

<div class="nytg-discretionaryExplainer">
</div>
<div style="position:absolute; left:850px; top:120px; width:130px">
<h5>MITJANA-EMPRESA</h5>
<p><strong style="font-size:16px;padding-bottom:4px;display:block;">446 unitats</strong></p>
<p style="font-size:14px">0,4% del teixit empresarial</p>
</div>
<?php }else{ ?>
<h5>GRAN-EMPRESA</h5>
<p><strong style="font-size:16px;padding-bottom:4px;display:block;">90.077 ocupats </strong></p>
<p style="font-size:14px">20,6% de l'ocupaci&oacute; total</p>
</div>

<div style="position:absolute; left:30px; top:400px; width:130px">
<h5>PETITA-EMPRESA</h5>
<p><strong style="font-size:16px;padding-bottom:4px;display:block;">120.134 ocupats</strong></p>
<p style="font-size:14px">27,4% de l'ocupaci&oacute; total</p>
</div>

<div style="position:absolute; left:850px; top:400px; width:130px">
<h5>MICROEMPRESA</h5>
<p><strong style="font-size:16px;padding-bottom:4px;display:block;">137.488 ocupats </strong></p>
<p style="font-size:14px">31,4% de l'ocupaci&oacute; total</p>
</div>

<div class="nytg-discretionaryExplainer">
</div>
<div style="position:absolute; left:850px; top:120px; width:130px">
<h5>MITJANA-EMPRESA</h5>
<p><strong style="font-size:16px;padding-bottom:4px;display:block;">90.294 ocupats</strong></p>
<p style="font-size:14px">20,6% de l'ocupaci&oacute; total</p>
</div>

<?php } ?>

</div>
<div class="nytg-overlay" id="nytg-discretionaryOverlay" >
<div id="nytg-discretionaryIntro">
<h5>Variaci&oacute; acumulada</h5>
<p><strong style="font-size:16px;padding-bottom:4px;display:block;">Per&iacute;ode 2010-2021</strong>
<?php if($ocupacio=='no'){ ?>
<span style="font-size:13px">15,7% del teixit empresarial</span></p>
<?php }else{ ?>
<span style="font-size:13px">18,1% de l'ocupaci&oacute;</span></p>
<?php } ?>
<p></p>

<?php if($ocupacio=='no'){ ?>
<div style="width:900px; position: absolute; left:130px; top:590px; padding:10px;"><strong style="font-size:12px;padding-bottom:4px;display:block;"><span onMouseOver="show('GRAN-EMPRESA-TEJIDO');" onMouseOut="javascript:hide('GRAN-EMPRESA-TEJIDO')"  style="cursor:pointer; font-weight: normal;">GRAN-EMPRESA</span> <span style="position:relative; left:45px; cursor:pointer; font-weight: normal;" onMouseOver="show('MEDIANA-EMPRESA-TEJIDO');" onMouseOut="javascript:hide('MEDIANA-EMPRESA-TEJIDO')">MITJANA-EMPRESA</span> <span style="position:relative; left:90px; cursor:pointer; font-weight: normal;" onMouseOver="show('PEQUENA-EMPRESA-TEJIDO');" onMouseOut="javascript:hide('PEQUENA-EMPRESA-TEJIDO')">PETITA-EMPRESA</span><span style="position:relative; left:190px; cursor:pointer; font-weight: normal;" onMouseOver="show('MICROEMPRESA-TEJIDO');" onMouseOut="javascript:hide('MICROEMPRESA-TEJIDO')">MICROEMPRESA</span></strong></div>

<?php }else{ ?>
<div style="width:900px; position: absolute; left:130px; top:590px; padding:10px;"><strong style="font-size:12px;padding-bottom:4px;display:block;"><span onMouseOver="show('GRAN-EMPRESA-EMPLEO');" onMouseOut="javascript:hide('GRAN-EMPRESA-EMPLEO')" style="cursor:pointer; font-weight: normal;">GRAN-EMPRESA</span> <span style="position:relative; left:45px; cursor:pointer; font-weight: normal;" onMouseOver="show('MEDIANA-EMPRESA-EMPLEO');" onMouseOut="javascript:hide('MEDIANA-EMPRESA-EMPLEO')">MITJANA-EMPRESA</span> <span style="position:relative; left:90px; cursor:pointer; font-weight: normal;" onMouseOver="show('PEQUENA-EMPRESA-EMPLEO');" onMouseOut="javascript:hide('PEQUENA-EMPRESA-EMPLEO')">PETITA-EMPRESA</span><span style="position:relative; left:190px; cursor:pointer; font-weight: normal;" onMouseOver="show('MICROEMPRESA-EMPLEO');" onMouseOut="javascript:hide('MICROEMPRESA-EMPLEO')">MICROEMPRESA</span></strong></div>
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
  nytg.budget_array_data = [{"name":"Antracita, hulla i lignit","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":5001,"budget_2012":0,"change":1,"budget_2013":100000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1,"tram":97248,"empreses":1,"variacio":-50.0},{"name":"Antracita, hulla i lignit","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":5002,"budget_2012":0,"change":2,"budget_2013":000000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":1,"tram":3470,"empreses":0,"variacio":0},{"name":"Antracita, hulla i lignit","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":5003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":1,"tram":446,"empreses":0,"variacio":0},{"name":"Antracita, hulla i lignit","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":5004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1,"tram":72,"empreses":0,"variacio":0},{"name":"Petroli brut i gas natural","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":6001,"budget_2012":0,"change":1,"budget_2013":000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":0,"tram":97248,"empreses":0,"variacio":0},{"name":"Petroli brut i gas natural","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":6002,"budget_2012":0,"change":2,"budget_2013":000000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":0,"tram":3470,"empreses":0,"variacio":0},{"name":"Petroli brut i gas natural","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":6003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":0,"tram":446,"empreses":0,"variacio":0},{"name":"Petroli brut i gas natural","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":6004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":0,"tram":72,"empreses":0,"variacio":0},{"name":"Minerals metàl·lics","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":7001,"budget_2012":0,"change":1,"budget_2013":000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":0,"tram":97248,"empreses":0,"variacio":0},{"name":"Minerals metàl·lics","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":7002,"budget_2012":0,"change":2,"budget_2013":000000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":0,"tram":3470,"empreses":0,"variacio":0},{"name":"Minerals metàl·lics","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":7003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":0,"tram":446,"empreses":0,"variacio":0},{"name":"Minerals metàl·lics","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":7004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":0,"tram":72,"empreses":0,"variacio":0},{"name":"Indústries extractives diverses","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":8001,"budget_2012":0,"change":1,"budget_2013":2800000,"department":"MICROEMPRESA","discretion":"PROVA","sector":46,"tram":97248,"empreses":28,"variacio":-31.7},{"name":"Indústries extractives diverses","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":8002,"budget_2012":0,"change":2,"budget_2013":1700000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":46,"tram":3470,"empreses":17,"variacio":30.8},{"name":"Indústries extractives diverses","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":8003,"budget_2012":0,"change":3,"budget_2013":100000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":46,"tram":446,"empreses":1,"variacio":0.0},{"name":"Indústries extractives diverses","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":8004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":46,"tram":72,"empreses":0,"variacio":0},{"name":"Auxiliars a les indústries extractives","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":9001,"budget_2012":0,"change":1,"budget_2013":100000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1,"tram":97248,"empreses":1,"variacio":0},{"name":"Auxiliars a les indústries extractives","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":9002,"budget_2012":0,"change":2,"budget_2013":000000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":1,"tram":3470,"empreses":0,"variacio":0},{"name":"Auxiliars a les indústries extractives","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":9003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":1,"tram":446,"empreses":0,"variacio":0},{"name":"Auxiliars a les indústries extractives","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":9004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1,"tram":72,"empreses":0,"variacio":0},{"name":"Alimentació","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":10001,"budget_2012":0,"change":1,"budget_2013":38100000,"department":"MICROEMPRESA","discretion":"PROVA","sector":478,"tram":97248,"empreses":381,"variacio":14.1},{"name":"Alimentació","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":10002,"budget_2012":0,"change":2,"budget_2013":9000000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":478,"tram":3470,"empreses":90,"variacio":21.6},{"name":"Alimentació","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":10003,"budget_2012":0,"change":3,"budget_2013":700000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":478,"tram":446,"empreses":7,"variacio":0.0},{"name":"Alimentació","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":10004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":478,"tram":72,"empreses":0,"variacio":0},{"name":"Begudes","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":11001,"budget_2012":0,"change":1,"budget_2013":10900000,"department":"MICROEMPRESA","discretion":"PROVA","sector":128,"tram":97248,"empreses":109,"variacio":34.6},{"name":"Begudes","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":11002,"budget_2012":0,"change":2,"budget_2013":1800000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":128,"tram":3470,"empreses":18,"variacio":80.0},{"name":"Begudes","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":11003,"budget_2012":0,"change":3,"budget_2013":100000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":128,"tram":446,"empreses":1,"variacio":0.0},{"name":"Begudes","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":11004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":128,"tram":72,"empreses":0,"variacio":0},{"name":"Tabac","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":12001,"budget_2012":0,"change":1,"budget_2013":000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":0,"tram":97248,"empreses":0,"variacio":-100.0},{"name":"Tabac","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":12002,"budget_2012":0,"change":2,"budget_2013":000000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":0,"tram":3470,"empreses":0,"variacio":0},{"name":"Tabac","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":12003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":0,"tram":446,"empreses":0,"variacio":0},{"name":"Tabac","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":12004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":0,"tram":72,"empreses":0,"variacio":0},{"name":"Tèxtil","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":13001,"budget_2012":0,"change":1,"budget_2013":15600000,"department":"MICROEMPRESA","discretion":"PROVA","sector":165,"tram":97248,"empreses":156,"variacio":17.3},{"name":"Tèxtil","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":13002,"budget_2012":0,"change":2,"budget_2013":900000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":165,"tram":3470,"empreses":9,"variacio":125.0},{"name":"Tèxtil","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":13003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":165,"tram":446,"empreses":0,"variacio":0},{"name":"Tèxtil","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":13004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":165,"tram":72,"empreses":0,"variacio":0},{"name":"Confecció","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":14001,"budget_2012":0,"change":1,"budget_2013":12800000,"department":"MICROEMPRESA","discretion":"PROVA","sector":129,"tram":97248,"empreses":128,"variacio":48.8},{"name":"Confecció","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":14002,"budget_2012":0,"change":2,"budget_2013":100000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":129,"tram":3470,"empreses":1,"variacio":-80.0},{"name":"Confecció","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":14003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":129,"tram":446,"empreses":0,"variacio":0},{"name":"Confecció","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":14004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":129,"tram":72,"empreses":0,"variacio":0},{"name":"Cuir i calçat","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":15001,"budget_2012":0,"change":1,"budget_2013":8500000,"department":"MICROEMPRESA","discretion":"PROVA","sector":106,"tram":97248,"empreses":85,"variacio":-24.1},{"name":"Cuir i calçat","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":15002,"budget_2012":0,"change":2,"budget_2013":1800000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":106,"tram":3470,"empreses":18,"variacio":-55.0},{"name":"Cuir i calçat","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":15003,"budget_2012":0,"change":3,"budget_2013":300000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":106,"tram":446,"empreses":3,"variacio":0.0},{"name":"Cuir i calçat","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":15004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":106,"tram":72,"empreses":0,"variacio":0},{"name":"Fusta i suro","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":16001,"budget_2012":0,"change":1,"budget_2013":33400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":354,"tram":97248,"empreses":334,"variacio":-31.7},{"name":"Fusta i suro","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":16002,"budget_2012":0,"change":2,"budget_2013":2000000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":354,"tram":3470,"empreses":20,"variacio":-33.3},{"name":"Fusta i suro","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":16003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":354,"tram":446,"empreses":0,"variacio":0},{"name":"Fusta i suro","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":16004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":354,"tram":72,"empreses":0,"variacio":0},{"name":"Paper","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":17001,"budget_2012":0,"change":1,"budget_2013":600000,"department":"MICROEMPRESA","discretion":"PROVA","sector":10,"tram":97248,"empreses":6,"variacio":-45.5},{"name":"Paper","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":17002,"budget_2012":0,"change":2,"budget_2013":300000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":10,"tram":3470,"empreses":3,"variacio":-25.0},{"name":"Paper","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":17003,"budget_2012":0,"change":3,"budget_2013":100000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":10,"tram":446,"empreses":1,"variacio":0},{"name":"Paper","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":17004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":10,"tram":72,"empreses":0,"variacio":0},{"name":"Arts gràfiques","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":18001,"budget_2012":0,"change":1,"budget_2013":31900000,"department":"MICROEMPRESA","discretion":"PROVA","sector":340,"tram":97248,"empreses":319,"variacio":6.0},{"name":"Arts gràfiques","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":18002,"budget_2012":0,"change":2,"budget_2013":2100000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":340,"tram":3470,"empreses":21,"variacio":16.7},{"name":"Arts gràfiques","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":18003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":340,"tram":446,"empreses":0,"variacio":-100.0},{"name":"Arts gràfiques","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":18004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":340,"tram":72,"empreses":0,"variacio":0},{"name":"Coqueries i refinació de petroli","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":19001,"budget_2012":0,"change":1,"budget_2013":000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":0,"tram":97248,"empreses":0,"variacio":0},{"name":"Coqueries i refinació de petroli","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":19002,"budget_2012":0,"change":2,"budget_2013":000000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":0,"tram":3470,"empreses":0,"variacio":0},{"name":"Coqueries i refinació de petroli","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":19003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":0,"tram":446,"empreses":0,"variacio":0},{"name":"Coqueries i refinació de petroli","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":19004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":0,"tram":72,"empreses":0,"variacio":0},{"name":"Ind. química","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":20001,"budget_2012":0,"change":1,"budget_2013":3300000,"department":"MICROEMPRESA","discretion":"PROVA","sector":37,"tram":97248,"empreses":33,"variacio":3.1},{"name":"Ind. química","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":20002,"budget_2012":0,"change":2,"budget_2013":400000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":37,"tram":3470,"empreses":4,"variacio":-50.0},{"name":"Ind. química","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":20003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":37,"tram":446,"empreses":0,"variacio":0},{"name":"Ind. química","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":20004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":37,"tram":72,"empreses":0,"variacio":0},{"name":"Productes farmacèutics","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":21001,"budget_2012":0,"change":1,"budget_2013":300000,"department":"MICROEMPRESA","discretion":"PROVA","sector":5,"tram":97248,"empreses":3,"variacio":0},{"name":"Productes farmacèutics","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":21002,"budget_2012":0,"change":2,"budget_2013":200000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":5,"tram":3470,"empreses":2,"variacio":0.0},{"name":"Productes farmacèutics","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":21003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":5,"tram":446,"empreses":0,"variacio":0},{"name":"Productes farmacèutics","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":21004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":5,"tram":72,"empreses":0,"variacio":0},{"name":"Cautxú i plàstics","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":22001,"budget_2012":0,"change":1,"budget_2013":1500000,"department":"MICROEMPRESA","discretion":"PROVA","sector":20,"tram":97248,"empreses":15,"variacio":-28.6},{"name":"Cautxú i plàstics","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":22002,"budget_2012":0,"change":2,"budget_2013":500000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":20,"tram":3470,"empreses":5,"variacio":0.0},{"name":"Cautxú i plàstics","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":22003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":20,"tram":446,"empreses":0,"variacio":0},{"name":"Cautxú i plàstics","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":22004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":20,"tram":72,"empreses":0,"variacio":0},{"name":"Minerals no metàl·lics","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":23001,"budget_2012":0,"change":1,"budget_2013":15900000,"department":"MICROEMPRESA","discretion":"PROVA","sector":200,"tram":97248,"empreses":159,"variacio":-27.4},{"name":"Minerals no metàl·lics","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":23002,"budget_2012":0,"change":2,"budget_2013":4000000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":200,"tram":3470,"empreses":40,"variacio":-14.9},{"name":"Minerals no metàl·lics","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":23003,"budget_2012":0,"change":3,"budget_2013":100000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":200,"tram":446,"empreses":1,"variacio":-50.0},{"name":"Minerals no metàl·lics","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":23004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":200,"tram":72,"empreses":0,"variacio":0},{"name":"Metal·lúrgia","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":24001,"budget_2012":0,"change":1,"budget_2013":1400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":15,"tram":97248,"empreses":14,"variacio":133.3},{"name":"Metal·lúrgia","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":24002,"budget_2012":0,"change":2,"budget_2013":100000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":15,"tram":3470,"empreses":1,"variacio":0},{"name":"Metal·lúrgia","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":24003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":15,"tram":446,"empreses":0,"variacio":0},{"name":"Metal·lúrgia","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":24004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":15,"tram":72,"empreses":0,"variacio":0},{"name":"Productes metàl·lics","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":25001,"budget_2012":0,"change":1,"budget_2013":68200000,"department":"MICROEMPRESA","discretion":"PROVA","sector":744,"tram":97248,"empreses":682,"variacio":3.3},{"name":"Productes metàl·lics","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":25002,"budget_2012":0,"change":2,"budget_2013":6200000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":744,"tram":3470,"empreses":62,"variacio":14.8},{"name":"Productes metàl·lics","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":25003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":744,"tram":446,"empreses":0,"variacio":-100.0},{"name":"Productes metàl·lics","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":25004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":744,"tram":72,"empreses":0,"variacio":0},{"name":"Productes informàtics, electrònics i òptics","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":26001,"budget_2012":0,"change":1,"budget_2013":1900000,"department":"MICROEMPRESA","discretion":"PROVA","sector":20,"tram":97248,"empreses":19,"variacio":-13.6},{"name":"Productes informàtics, electrònics i òptics","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":26002,"budget_2012":0,"change":2,"budget_2013":100000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":20,"tram":3470,"empreses":1,"variacio":0.0},{"name":"Productes informàtics, electrònics i òptics","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":26003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":20,"tram":446,"empreses":0,"variacio":0},{"name":"Productes informàtics, electrònics i òptics","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":26004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":20,"tram":72,"empreses":0,"variacio":0},{"name":"Material i equip elèctric","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":27001,"budget_2012":0,"change":1,"budget_2013":800000,"department":"MICROEMPRESA","discretion":"PROVA","sector":8,"tram":97248,"empreses":8,"variacio":-52.9},{"name":"Material i equip elèctric","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":27002,"budget_2012":0,"change":2,"budget_2013":000000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":8,"tram":3470,"empreses":0,"variacio":-100.0},{"name":"Material i equip elèctric","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":27003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":8,"tram":446,"empreses":0,"variacio":0},{"name":"Material i equip elèctric","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":27004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":8,"tram":72,"empreses":0,"variacio":0},{"name":"Maquinàries i equips diversos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":28001,"budget_2012":0,"change":1,"budget_2013":1700000,"department":"MICROEMPRESA","discretion":"PROVA","sector":22,"tram":97248,"empreses":17,"variacio":-43.3},{"name":"Maquinàries i equips diversos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":28002,"budget_2012":0,"change":2,"budget_2013":500000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":22,"tram":3470,"empreses":5,"variacio":400.0},{"name":"Maquinàries i equips diversos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":28003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":22,"tram":446,"empreses":0,"variacio":0},{"name":"Maquinàries i equips diversos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":28004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":22,"tram":72,"empreses":0,"variacio":0},{"name":"Vehicles de motor i remolcs","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":29001,"budget_2012":0,"change":1,"budget_2013":400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":6,"tram":97248,"empreses":4,"variacio":0},{"name":"Vehicles de motor i remolcs","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":29002,"budget_2012":0,"change":2,"budget_2013":200000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":6,"tram":3470,"empreses":2,"variacio":0},{"name":"Vehicles de motor i remolcs","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":29003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":6,"tram":446,"empreses":0,"variacio":0},{"name":"Vehicles de motor i remolcs","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":29004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":6,"tram":72,"empreses":0,"variacio":0},{"name":"Material de transport divers","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":30001,"budget_2012":0,"change":1,"budget_2013":6300000,"department":"MICROEMPRESA","discretion":"PROVA","sector":71,"tram":97248,"empreses":63,"variacio":117.2},{"name":"Material de transport divers","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":30002,"budget_2012":0,"change":2,"budget_2013":700000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":71,"tram":3470,"empreses":7,"variacio":40.0},{"name":"Material de transport divers","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":30003,"budget_2012":0,"change":3,"budget_2013":100000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":71,"tram":446,"empreses":1,"variacio":0.0},{"name":"Material de transport divers","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":30004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":71,"tram":72,"empreses":0,"variacio":0},{"name":"Mobles","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":31001,"budget_2012":0,"change":1,"budget_2013":24600000,"department":"MICROEMPRESA","discretion":"PROVA","sector":269,"tram":97248,"empreses":246,"variacio":-34.4},{"name":"Mobles","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":31002,"budget_2012":0,"change":2,"budget_2013":2300000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":269,"tram":3470,"empreses":23,"variacio":91.7},{"name":"Mobles","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":31003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":269,"tram":446,"empreses":0,"variacio":0},{"name":"Mobles","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":31004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":269,"tram":72,"empreses":0,"variacio":0},{"name":"Manufactures diverses","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":32001,"budget_2012":0,"change":1,"budget_2013":23300000,"department":"MICROEMPRESA","discretion":"PROVA","sector":242,"tram":97248,"empreses":233,"variacio":1.7},{"name":"Manufactures diverses","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":32002,"budget_2012":0,"change":2,"budget_2013":600000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":242,"tram":3470,"empreses":6,"variacio":-50.0},{"name":"Manufactures diverses","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":32003,"budget_2012":0,"change":3,"budget_2013":300000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":242,"tram":446,"empreses":3,"variacio":200.0},{"name":"Manufactures diverses","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":32004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":242,"tram":72,"empreses":0,"variacio":0},{"name":"Reparació i instal·lació de maquinària","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":33001,"budget_2012":0,"change":1,"budget_2013":93500000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1004,"tram":97248,"empreses":935,"variacio":42.7},{"name":"Reparació i instal·lació de maquinària","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":33002,"budget_2012":0,"change":2,"budget_2013":6200000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":1004,"tram":3470,"empreses":62,"variacio":37.8},{"name":"Reparació i instal·lació de maquinària","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":33003,"budget_2012":0,"change":3,"budget_2013":600000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":1004,"tram":446,"empreses":6,"variacio":100.0},{"name":"Reparació i instal·lació de maquinària","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":33004,"budget_2012":0,"change":4,"budget_2013":100000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1004,"tram":72,"empreses":1,"variacio":0},{"name":"Subministrament energètic","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":35001,"budget_2012":0,"change":1,"budget_2013":11400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":118,"tram":97248,"empreses":114,"variacio":-40.6},{"name":"Subministrament energètic","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":35002,"budget_2012":0,"change":2,"budget_2013":400000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":118,"tram":3470,"empreses":4,"variacio":300.0},{"name":"Subministrament energètic","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":35003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":118,"tram":446,"empreses":0,"variacio":0},{"name":"Subministrament energètic","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":35004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":118,"tram":72,"empreses":0,"variacio":-100.0},{"name":"Captació, depuració i distribució d'aigua","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":36001,"budget_2012":0,"change":1,"budget_2013":10400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":110,"tram":97248,"empreses":104,"variacio":-27.8},{"name":"Captació, depuració i distribució d'aigua","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":36002,"budget_2012":0,"change":2,"budget_2013":400000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":110,"tram":3470,"empreses":4,"variacio":-42.9},{"name":"Captació, depuració i distribució d'aigua","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":36003,"budget_2012":0,"change":3,"budget_2013":100000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":110,"tram":446,"empreses":1,"variacio":0},{"name":"Captació, depuració i distribució d'aigua","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":36004,"budget_2012":0,"change":4,"budget_2013":100000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":110,"tram":72,"empreses":1,"variacio":0.0},{"name":"Recollida i tractament d'aigües residuals","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":37001,"budget_2012":0,"change":1,"budget_2013":900000,"department":"MICROEMPRESA","discretion":"PROVA","sector":13,"tram":97248,"empreses":9,"variacio":-10.0},{"name":"Recollida i tractament d'aigües residuals","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":37002,"budget_2012":0,"change":2,"budget_2013":300000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":13,"tram":3470,"empreses":3,"variacio":200.0},{"name":"Recollida i tractament d'aigües residuals","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":37003,"budget_2012":0,"change":3,"budget_2013":100000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":13,"tram":446,"empreses":1,"variacio":0},{"name":"Recollida i tractament d'aigües residuals","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":37004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":13,"tram":72,"empreses":0,"variacio":0},{"name":"Recollida i tractament de residus","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":38001,"budget_2012":0,"change":1,"budget_2013":6500000,"department":"MICROEMPRESA","discretion":"PROVA","sector":83,"tram":97248,"empreses":65,"variacio":27.5},{"name":"Recollida i tractament de residus","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":38002,"budget_2012":0,"change":2,"budget_2013":1200000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":83,"tram":3470,"empreses":12,"variacio":-45.5},{"name":"Recollida i tractament de residus","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":38003,"budget_2012":0,"change":3,"budget_2013":500000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":83,"tram":446,"empreses":5,"variacio":0.0},{"name":"Recollida i tractament de residus","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":38004,"budget_2012":0,"change":4,"budget_2013":100000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":83,"tram":72,"empreses":1,"variacio":0.0},{"name":"Descontaminació","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":39001,"budget_2012":0,"change":1,"budget_2013":1400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":14,"tram":97248,"empreses":14,"variacio":600.0},{"name":"Descontaminació","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":39002,"budget_2012":0,"change":2,"budget_2013":000000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":14,"tram":3470,"empreses":0,"variacio":0},{"name":"Descontaminació","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":39003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":14,"tram":446,"empreses":0,"variacio":0},{"name":"Descontaminació","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":39004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":14,"tram":72,"empreses":0,"variacio":0},{"name":"Construcció d'edificis","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":41001,"budget_2012":0,"change":1,"budget_2013":1015800000,"department":"MICROEMPRESA","discretion":"PROVA","sector":10709,"tram":97248,"empreses":10158,"variacio":1.9},{"name":"Construcció d'edificis","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":41002,"budget_2012":0,"change":2,"budget_2013":51700000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":10709,"tram":3470,"empreses":517,"variacio":24.0},{"name":"Construcció d'edificis","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":41003,"budget_2012":0,"change":3,"budget_2013":3400000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":10709,"tram":446,"empreses":34,"variacio":30.8},{"name":"Construcció d'edificis","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":41004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":10709,"tram":72,"empreses":0,"variacio":0},{"name":"Enginyeria civil","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":42001,"budget_2012":0,"change":1,"budget_2013":19300000,"department":"MICROEMPRESA","discretion":"PROVA","sector":217,"tram":97248,"empreses":193,"variacio":-49.3},{"name":"Enginyeria civil","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":42002,"budget_2012":0,"change":2,"budget_2013":1700000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":217,"tram":3470,"empreses":17,"variacio":-10.5},{"name":"Enginyeria civil","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":42003,"budget_2012":0,"change":3,"budget_2013":600000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":217,"tram":446,"empreses":6,"variacio":-14.3},{"name":"Enginyeria civil","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":42004,"budget_2012":0,"change":4,"budget_2013":100000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":217,"tram":72,"empreses":1,"variacio":-66.7},{"name":"Construcció especialitzada","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":43001,"budget_2012":0,"change":1,"budget_2013":605200000,"department":"MICROEMPRESA","discretion":"PROVA","sector":6400,"tram":97248,"empreses":6052,"variacio":20.4},{"name":"Construcció especialitzada","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":43002,"budget_2012":0,"change":2,"budget_2013":33400000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":6400,"tram":3470,"empreses":334,"variacio":59.8},{"name":"Construcció especialitzada","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":43003,"budget_2012":0,"change":3,"budget_2013":1300000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":6400,"tram":446,"empreses":13,"variacio":-7.1},{"name":"Construcció especialitzada","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":43004,"budget_2012":0,"change":4,"budget_2013":100000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":6400,"tram":72,"empreses":1,"variacio":0},{"name":"Venda i reparació de vehicles","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":45001,"budget_2012":0,"change":1,"budget_2013":153200000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1628,"tram":97248,"empreses":1532,"variacio":1.6},{"name":"Venda i reparació de vehicles","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":45002,"budget_2012":0,"change":2,"budget_2013":8800000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":1628,"tram":3470,"empreses":88,"variacio":-9.3},{"name":"Venda i reparació de vehicles","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":45003,"budget_2012":0,"change":3,"budget_2013":800000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":1628,"tram":446,"empreses":8,"variacio":-20.0},{"name":"Venda i reparació de vehicles","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":45004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1628,"tram":72,"empreses":0,"variacio":0},{"name":"Comerç a l'engròs","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":46001,"budget_2012":0,"change":1,"budget_2013":369900000,"department":"MICROEMPRESA","discretion":"PROVA","sector":3970,"tram":97248,"empreses":3699,"variacio":-8.5},{"name":"Comerç a l'engròs","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":46002,"budget_2012":0,"change":2,"budget_2013":23500000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":3970,"tram":3470,"empreses":235,"variacio":-22.7},{"name":"Comerç a l'engròs","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":46003,"budget_2012":0,"change":3,"budget_2013":3400000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":3970,"tram":446,"empreses":34,"variacio":100.0},{"name":"Comerç a l'engròs","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":46004,"budget_2012":0,"change":4,"budget_2013":200000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":3970,"tram":72,"empreses":2,"variacio":0},{"name":"Comerç al detall","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":47001,"budget_2012":0,"change":1,"budget_2013":979400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":10012,"tram":97248,"empreses":9794,"variacio":-14.2},{"name":"Comerç al detall","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":47002,"budget_2012":0,"change":2,"budget_2013":20100000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":10012,"tram":3470,"empreses":201,"variacio":-3.8},{"name":"Comerç al detall","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":47003,"budget_2012":0,"change":3,"budget_2013":1500000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":10012,"tram":446,"empreses":15,"variacio":-21.1},{"name":"Comerç al detall","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":47004,"budget_2012":0,"change":4,"budget_2013":200000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":10012,"tram":72,"empreses":2,"variacio":-60.0},{"name":"Transport terrestre","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":49001,"budget_2012":0,"change":1,"budget_2013":363900000,"department":"MICROEMPRESA","discretion":"PROVA","sector":3730,"tram":97248,"empreses":3639,"variacio":-2.3},{"name":"Transport terrestre","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":49002,"budget_2012":0,"change":2,"budget_2013":7600000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":3730,"tram":3470,"empreses":76,"variacio":7.0},{"name":"Transport terrestre","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":49003,"budget_2012":0,"change":3,"budget_2013":1300000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":3730,"tram":446,"empreses":13,"variacio":8.3},{"name":"Transport terrestre","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":49004,"budget_2012":0,"change":4,"budget_2013":200000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":3730,"tram":72,"empreses":2,"variacio":100.0},{"name":"Transport marítim","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":50001,"budget_2012":0,"change":1,"budget_2013":15400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":162,"tram":97248,"empreses":154,"variacio":170.2},{"name":"Transport marítim","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":50002,"budget_2012":0,"change":2,"budget_2013":700000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":162,"tram":3470,"empreses":7,"variacio":0},{"name":"Transport marítim","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":50003,"budget_2012":0,"change":3,"budget_2013":100000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":162,"tram":446,"empreses":1,"variacio":0.0},{"name":"Transport marítim","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":50004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":162,"tram":72,"empreses":0,"variacio":0},{"name":"Transport aeri","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":51001,"budget_2012":0,"change":1,"budget_2013":1100000,"department":"MICROEMPRESA","discretion":"PROVA","sector":20,"tram":97248,"empreses":11,"variacio":120.0},{"name":"Transport aeri","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":51002,"budget_2012":0,"change":2,"budget_2013":200000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":20,"tram":3470,"empreses":2,"variacio":-50.0},{"name":"Transport aeri","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":51003,"budget_2012":0,"change":3,"budget_2013":500000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":20,"tram":446,"empreses":5,"variacio":66.7},{"name":"Transport aeri","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":51004,"budget_2012":0,"change":4,"budget_2013":200000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":20,"tram":72,"empreses":2,"variacio":0.0},{"name":"Emmagatzematge i act. annexes al transport","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":52001,"budget_2012":0,"change":1,"budget_2013":34400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":389,"tram":97248,"empreses":344,"variacio":-15.1},{"name":"Emmagatzematge i act. annexes al transport","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":52002,"budget_2012":0,"change":2,"budget_2013":3700000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":389,"tram":3470,"empreses":37,"variacio":-15.9},{"name":"Emmagatzematge i act. annexes al transport","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":52003,"budget_2012":0,"change":3,"budget_2013":600000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":389,"tram":446,"empreses":6,"variacio":-33.3},{"name":"Emmagatzematge i act. annexes al transport","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":52004,"budget_2012":0,"change":4,"budget_2013":200000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":389,"tram":72,"empreses":2,"variacio":-33.3},{"name":"Act. postals i de correus","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":53001,"budget_2012":0,"change":1,"budget_2013":57900000,"department":"MICROEMPRESA","discretion":"PROVA","sector":590,"tram":97248,"empreses":579,"variacio":417.0},{"name":"Act. postals i de correus","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":53002,"budget_2012":0,"change":2,"budget_2013":700000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":590,"tram":3470,"empreses":7,"variacio":-36.4},{"name":"Act. postals i de correus","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":53003,"budget_2012":0,"change":3,"budget_2013":400000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":590,"tram":446,"empreses":4,"variacio":100.0},{"name":"Act. postals i de correus","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":53004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":590,"tram":72,"empreses":0,"variacio":0},{"name":"Allotjament","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":55001,"budget_2012":0,"change":1,"budget_2013":215200000,"department":"MICROEMPRESA","discretion":"PROVA","sector":2387,"tram":97248,"empreses":2152,"variacio":52.5},{"name":"Allotjament","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":55002,"budget_2012":0,"change":2,"budget_2013":16000000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":2387,"tram":3470,"empreses":160,"variacio":-12.6},{"name":"Allotjament","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":55003,"budget_2012":0,"change":3,"budget_2013":6000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":2387,"tram":446,"empreses":60,"variacio":-32.6},{"name":"Allotjament","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":55004,"budget_2012":0,"change":4,"budget_2013":1500000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":2387,"tram":72,"empreses":15,"variacio":87.5},{"name":"Restauració","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":56001,"budget_2012":0,"change":1,"budget_2013":798700000,"department":"MICROEMPRESA","discretion":"PROVA","sector":8389,"tram":97248,"empreses":7987,"variacio":0.9},{"name":"Restauració","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":56002,"budget_2012":0,"change":2,"budget_2013":38300000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":8389,"tram":3470,"empreses":383,"variacio":13.0},{"name":"Restauració","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":56003,"budget_2012":0,"change":3,"budget_2013":1900000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":8389,"tram":446,"empreses":19,"variacio":18.8},{"name":"Restauració","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":56004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":8389,"tram":72,"empreses":0,"variacio":-100.0},{"name":"Edició","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":58001,"budget_2012":0,"change":1,"budget_2013":19600000,"department":"MICROEMPRESA","discretion":"PROVA","sector":202,"tram":97248,"empreses":196,"variacio":-8.0},{"name":"Edició","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":58002,"budget_2012":0,"change":2,"budget_2013":400000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":202,"tram":3470,"empreses":4,"variacio":-33.3},{"name":"Edició","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":58003,"budget_2012":0,"change":3,"budget_2013":200000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":202,"tram":446,"empreses":2,"variacio":-50.0},{"name":"Edició","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":58004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":202,"tram":72,"empreses":0,"variacio":0},{"name":"Act. cinematogràfiques, televisió i so","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":59001,"budget_2012":0,"change":1,"budget_2013":18400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":200,"tram":97248,"empreses":184,"variacio":46.0},{"name":"Act. cinematogràfiques, televisió i so","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":59002,"budget_2012":0,"change":2,"budget_2013":1300000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":200,"tram":3470,"empreses":13,"variacio":30.0},{"name":"Act. cinematogràfiques, televisió i so","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":59003,"budget_2012":0,"change":3,"budget_2013":200000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":200,"tram":446,"empreses":2,"variacio":0.0},{"name":"Act. cinematogràfiques, televisió i so","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":59004,"budget_2012":0,"change":4,"budget_2013":100000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":200,"tram":72,"empreses":1,"variacio":0},{"name":"Programació i emissió de ràdio i televisió","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":60001,"budget_2012":0,"change":1,"budget_2013":3300000,"department":"MICROEMPRESA","discretion":"PROVA","sector":38,"tram":97248,"empreses":33,"variacio":-29.8},{"name":"Programació i emissió de ràdio i televisió","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":60002,"budget_2012":0,"change":2,"budget_2013":400000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":38,"tram":3470,"empreses":4,"variacio":-60.0},{"name":"Programació i emissió de ràdio i televisió","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":60003,"budget_2012":0,"change":3,"budget_2013":100000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":38,"tram":446,"empreses":1,"variacio":-66.7},{"name":"Programació i emissió de ràdio i televisió","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":60004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":38,"tram":72,"empreses":0,"variacio":0},{"name":"Telecomunicacions","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":61001,"budget_2012":0,"change":1,"budget_2013":11800000,"department":"MICROEMPRESA","discretion":"PROVA","sector":129,"tram":97248,"empreses":118,"variacio":4.4},{"name":"Telecomunicacions","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":61002,"budget_2012":0,"change":2,"budget_2013":700000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":129,"tram":3470,"empreses":7,"variacio":40.0},{"name":"Telecomunicacions","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":61003,"budget_2012":0,"change":3,"budget_2013":200000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":129,"tram":446,"empreses":2,"variacio":0.0},{"name":"Telecomunicacions","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":61004,"budget_2012":0,"change":4,"budget_2013":200000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":129,"tram":72,"empreses":2,"variacio":0},{"name":"Act. informàtiques","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":62001,"budget_2012":0,"change":1,"budget_2013":84000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":897,"tram":97248,"empreses":840,"variacio":48.9},{"name":"Act. informàtiques","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":62002,"budget_2012":0,"change":2,"budget_2013":4600000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":897,"tram":3470,"empreses":46,"variacio":84.0},{"name":"Act. informàtiques","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":62003,"budget_2012":0,"change":3,"budget_2013":1000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":897,"tram":446,"empreses":10,"variacio":66.7},{"name":"Act. informàtiques","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":62004,"budget_2012":0,"change":4,"budget_2013":100000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":897,"tram":72,"empreses":1,"variacio":0},{"name":"Serveis d'informació","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":63001,"budget_2012":0,"change":1,"budget_2013":14800000,"department":"MICROEMPRESA","discretion":"PROVA","sector":154,"tram":97248,"empreses":148,"variacio":82.7},{"name":"Serveis d'informació","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":63002,"budget_2012":0,"change":2,"budget_2013":400000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":154,"tram":3470,"empreses":4,"variacio":0.0},{"name":"Serveis d'informació","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":63003,"budget_2012":0,"change":3,"budget_2013":200000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":154,"tram":446,"empreses":2,"variacio":0.0},{"name":"Serveis d'informació","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":63004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":154,"tram":72,"empreses":0,"variacio":0},{"name":"Serveis financers","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":64001,"budget_2012":0,"change":1,"budget_2013":7000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":73,"tram":97248,"empreses":70,"variacio":-25.5},{"name":"Serveis financers","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":64002,"budget_2012":0,"change":2,"budget_2013":100000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":73,"tram":3470,"empreses":1,"variacio":-80.0},{"name":"Serveis financers","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":64003,"budget_2012":0,"change":3,"budget_2013":100000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":73,"tram":446,"empreses":1,"variacio":-66.7},{"name":"Serveis financers","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":64004,"budget_2012":0,"change":4,"budget_2013":100000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":73,"tram":72,"empreses":1,"variacio":-66.7},{"name":"Assegurances i fons de pensions","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":65001,"budget_2012":0,"change":1,"budget_2013":1500000,"department":"MICROEMPRESA","discretion":"PROVA","sector":20,"tram":97248,"empreses":15,"variacio":50.0},{"name":"Assegurances i fons de pensions","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":65002,"budget_2012":0,"change":2,"budget_2013":400000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":20,"tram":3470,"empreses":4,"variacio":100.0},{"name":"Assegurances i fons de pensions","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":65003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":20,"tram":446,"empreses":0,"variacio":-100.0},{"name":"Assegurances i fons de pensions","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":65004,"budget_2012":0,"change":4,"budget_2013":100000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":20,"tram":72,"empreses":1,"variacio":0},{"name":"Act. financeres auxiliars","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":66001,"budget_2012":0,"change":1,"budget_2013":178900000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1798,"tram":97248,"empreses":1789,"variacio":13.5},{"name":"Act. financeres auxiliars","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":66002,"budget_2012":0,"change":2,"budget_2013":900000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":1798,"tram":3470,"empreses":9,"variacio":28.6},{"name":"Act. financeres auxiliars","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":66003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":1798,"tram":446,"empreses":0,"variacio":-100.0},{"name":"Act. financeres auxiliars","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":66004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1798,"tram":72,"empreses":0,"variacio":0},{"name":"Act. immobiliàries","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":68001,"budget_2012":0,"change":1,"budget_2013":769500000,"department":"MICROEMPRESA","discretion":"PROVA","sector":7732,"tram":97248,"empreses":7695,"variacio":87.8},{"name":"Act. immobiliàries","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":68002,"budget_2012":0,"change":2,"budget_2013":3600000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":7732,"tram":3470,"empreses":36,"variacio":5.9},{"name":"Act. immobiliàries","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":68003,"budget_2012":0,"change":3,"budget_2013":100000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":7732,"tram":446,"empreses":1,"variacio":-66.7},{"name":"Act. immobiliàries","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":68004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":7732,"tram":72,"empreses":0,"variacio":0},{"name":"Act. jurídiques i comptabilitat","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":69001,"budget_2012":0,"change":1,"budget_2013":394800000,"department":"MICROEMPRESA","discretion":"PROVA","sector":4057,"tram":97248,"empreses":3948,"variacio":0.8},{"name":"Act. jurídiques i comptabilitat","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":69002,"budget_2012":0,"change":2,"budget_2013":10400000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":4057,"tram":3470,"empreses":104,"variacio":40.5},{"name":"Act. jurídiques i comptabilitat","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":69003,"budget_2012":0,"change":3,"budget_2013":500000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":4057,"tram":446,"empreses":5,"variacio":66.7},{"name":"Act. jurídiques i comptabilitat","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":69004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":4057,"tram":72,"empreses":0,"variacio":-100.0},{"name":"Consultoria i gestió empresarial","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":70001,"budget_2012":0,"change":1,"budget_2013":76000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":797,"tram":97248,"empreses":760,"variacio":56.4},{"name":"Consultoria i gestió empresarial","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":70002,"budget_2012":0,"change":2,"budget_2013":2800000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":797,"tram":3470,"empreses":28,"variacio":64.7},{"name":"Consultoria i gestió empresarial","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":70003,"budget_2012":0,"change":3,"budget_2013":800000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":797,"tram":446,"empreses":8,"variacio":300.0},{"name":"Consultoria i gestió empresarial","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":70004,"budget_2012":0,"change":4,"budget_2013":100000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":797,"tram":72,"empreses":1,"variacio":0},{"name":"Arquitectura, enginyeria i anàlisis tècniques","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":71001,"budget_2012":0,"change":1,"budget_2013":302800000,"department":"MICROEMPRESA","discretion":"PROVA","sector":3054,"tram":97248,"empreses":3028,"variacio":-0.9},{"name":"Arquitectura, enginyeria i anàlisis tècniques","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":71002,"budget_2012":0,"change":2,"budget_2013":2600000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":3054,"tram":3470,"empreses":26,"variacio":-10.3},{"name":"Arquitectura, enginyeria i anàlisis tècniques","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":71003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":3054,"tram":446,"empreses":0,"variacio":0},{"name":"Arquitectura, enginyeria i anàlisis tècniques","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":71004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":3054,"tram":72,"empreses":0,"variacio":0},{"name":"Recerca i desenvolupament","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":72001,"budget_2012":0,"change":1,"budget_2013":14300000,"department":"MICROEMPRESA","discretion":"PROVA","sector":151,"tram":97248,"empreses":143,"variacio":17.2},{"name":"Recerca i desenvolupament","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":72002,"budget_2012":0,"change":2,"budget_2013":700000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":151,"tram":3470,"empreses":7,"variacio":600.0},{"name":"Recerca i desenvolupament","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":72003,"budget_2012":0,"change":3,"budget_2013":100000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":151,"tram":446,"empreses":1,"variacio":-66.7},{"name":"Recerca i desenvolupament","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":72004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":151,"tram":72,"empreses":0,"variacio":0},{"name":"Publicitat i estudis de mercat","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":73001,"budget_2012":0,"change":1,"budget_2013":129200000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1305,"tram":97248,"empreses":1292,"variacio":56.8},{"name":"Publicitat i estudis de mercat","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":73002,"budget_2012":0,"change":2,"budget_2013":1200000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":1305,"tram":3470,"empreses":12,"variacio":-52.0},{"name":"Publicitat i estudis de mercat","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":73003,"budget_2012":0,"change":3,"budget_2013":100000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":1305,"tram":446,"empreses":1,"variacio":-66.7},{"name":"Publicitat i estudis de mercat","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":73004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1305,"tram":72,"empreses":0,"variacio":0},{"name":"Act. professionals, científiques i tècniques diverses","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":74001,"budget_2012":0,"change":1,"budget_2013":185900000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1877,"tram":97248,"empreses":1859,"variacio":102.5},{"name":"Act. professionals, científiques i tècniques diverses","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":74002,"budget_2012":0,"change":2,"budget_2013":1400000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":1877,"tram":3470,"empreses":14,"variacio":40.0},{"name":"Act. professionals, científiques i tècniques diverses","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":74003,"budget_2012":0,"change":3,"budget_2013":400000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":1877,"tram":446,"empreses":4,"variacio":100.0},{"name":"Act. professionals, científiques i tècniques diverses","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":74004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1877,"tram":72,"empreses":0,"variacio":0},{"name":"Act. veterinàries","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":75001,"budget_2012":0,"change":1,"budget_2013":29300000,"department":"MICROEMPRESA","discretion":"PROVA","sector":300,"tram":97248,"empreses":293,"variacio":34.4},{"name":"Act. veterinàries","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":75002,"budget_2012":0,"change":2,"budget_2013":600000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":300,"tram":3470,"empreses":6,"variacio":500.0},{"name":"Act. veterinàries","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":75003,"budget_2012":0,"change":3,"budget_2013":100000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":300,"tram":446,"empreses":1,"variacio":0},{"name":"Act. veterinàries","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":75004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":300,"tram":72,"empreses":0,"variacio":0},{"name":"Act. de lloguer","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":77001,"budget_2012":0,"change":1,"budget_2013":167900000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1710,"tram":97248,"empreses":1679,"variacio":20.1},{"name":"Act. de lloguer","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":77002,"budget_2012":0,"change":2,"budget_2013":2500000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":1710,"tram":3470,"empreses":25,"variacio":4.2},{"name":"Act. de lloguer","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":77003,"budget_2012":0,"change":3,"budget_2013":400000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":1710,"tram":446,"empreses":4,"variacio":0.0},{"name":"Act. de lloguer","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":77004,"budget_2012":0,"change":4,"budget_2013":200000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1710,"tram":72,"empreses":2,"variacio":0},{"name":"Act. relacionades amb l'ocupació","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":78001,"budget_2012":0,"change":1,"budget_2013":21000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":219,"tram":97248,"empreses":210,"variacio":153.0},{"name":"Act. relacionades amb l'ocupació","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":78002,"budget_2012":0,"change":2,"budget_2013":600000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":219,"tram":3470,"empreses":6,"variacio":-33.3},{"name":"Act. relacionades amb l'ocupació","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":78003,"budget_2012":0,"change":3,"budget_2013":300000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":219,"tram":446,"empreses":3,"variacio":50.0},{"name":"Act. relacionades amb l'ocupació","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":78004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":219,"tram":72,"empreses":0,"variacio":0},{"name":"Agències de viatges, operadors i serveis de reserves","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":79001,"budget_2012":0,"change":1,"budget_2013":45300000,"department":"MICROEMPRESA","discretion":"PROVA","sector":488,"tram":97248,"empreses":453,"variacio":6.1},{"name":"Agències de viatges, operadors i serveis de reserves","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":79002,"budget_2012":0,"change":2,"budget_2013":2500000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":488,"tram":3470,"empreses":25,"variacio":-3.8},{"name":"Agències de viatges, operadors i serveis de reserves","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":79003,"budget_2012":0,"change":3,"budget_2013":500000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":488,"tram":446,"empreses":5,"variacio":-76.2},{"name":"Agències de viatges, operadors i serveis de reserves","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":79004,"budget_2012":0,"change":4,"budget_2013":500000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":488,"tram":72,"empreses":5,"variacio":66.7},{"name":"Seguretat i investigació","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":80001,"budget_2012":0,"change":1,"budget_2013":7700000,"department":"MICROEMPRESA","discretion":"PROVA","sector":91,"tram":97248,"empreses":77,"variacio":14.9},{"name":"Seguretat i investigació","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":80002,"budget_2012":0,"change":2,"budget_2013":1100000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":91,"tram":3470,"empreses":11,"variacio":22.2},{"name":"Seguretat i investigació","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":80003,"budget_2012":0,"change":3,"budget_2013":200000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":91,"tram":446,"empreses":2,"variacio":0.0},{"name":"Seguretat i investigació","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":80004,"budget_2012":0,"change":4,"budget_2013":100000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":91,"tram":72,"empreses":1,"variacio":0},{"name":"Serveis a edificis i jardineria","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":81001,"budget_2012":0,"change":1,"budget_2013":280400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":2935,"tram":97248,"empreses":2804,"variacio":90.6},{"name":"Serveis a edificis i jardineria","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":81002,"budget_2012":0,"change":2,"budget_2013":10900000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":2935,"tram":3470,"empreses":109,"variacio":65.2},{"name":"Serveis a edificis i jardineria","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":81003,"budget_2012":0,"change":3,"budget_2013":1800000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":2935,"tram":446,"empreses":18,"variacio":38.5},{"name":"Serveis a edificis i jardineria","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":81004,"budget_2012":0,"change":4,"budget_2013":400000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":2935,"tram":72,"empreses":4,"variacio":33.3},{"name":"Serveis administratius i auxiliars","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":82001,"budget_2012":0,"change":1,"budget_2013":332300000,"department":"MICROEMPRESA","discretion":"PROVA","sector":3378,"tram":97248,"empreses":3323,"variacio":36.5},{"name":"Serveis administratius i auxiliars","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":82002,"budget_2012":0,"change":2,"budget_2013":4600000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":3378,"tram":3470,"empreses":46,"variacio":-8.0},{"name":"Serveis administratius i auxiliars","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":82003,"budget_2012":0,"change":3,"budget_2013":800000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":3378,"tram":446,"empreses":8,"variacio":60.0},{"name":"Serveis administratius i auxiliars","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":82004,"budget_2012":0,"change":4,"budget_2013":100000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":3378,"tram":72,"empreses":1,"variacio":0.0},{"name":"Educació","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":85001,"budget_2012":0,"change":1,"budget_2013":233600000,"department":"MICROEMPRESA","discretion":"PROVA","sector":2520,"tram":97248,"empreses":2336,"variacio":67.6},{"name":"Educació","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":85002,"budget_2012":0,"change":2,"budget_2013":11800000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":2520,"tram":3470,"empreses":118,"variacio":-21.9},{"name":"Educació","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":85003,"budget_2012":0,"change":3,"budget_2013":6000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":2520,"tram":446,"empreses":60,"variacio":53.8},{"name":"Educació","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":85004,"budget_2012":0,"change":4,"budget_2013":600000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":2520,"tram":72,"empreses":6,"variacio":20.0},{"name":"Sanitat","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":86001,"budget_2012":0,"change":1,"budget_2013":432900000,"department":"MICROEMPRESA","discretion":"PROVA","sector":4400,"tram":97248,"empreses":4329,"variacio":20.5},{"name":"Sanitat","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":86002,"budget_2012":0,"change":2,"budget_2013":6400000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":4400,"tram":3470,"empreses":64,"variacio":16.4},{"name":"Sanitat","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":86003,"budget_2012":0,"change":3,"budget_2013":200000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":4400,"tram":446,"empreses":2,"variacio":-80.0},{"name":"Sanitat","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":86004,"budget_2012":0,"change":4,"budget_2013":500000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":4400,"tram":72,"empreses":5,"variacio":-50.0},{"name":"Serveis socials amb allotjament","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":87001,"budget_2012":0,"change":1,"budget_2013":2000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":55,"tram":97248,"empreses":20,"variacio":-23.1},{"name":"Serveis socials amb allotjament","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":87002,"budget_2012":0,"change":2,"budget_2013":2000000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":55,"tram":3470,"empreses":20,"variacio":-9.1},{"name":"Serveis socials amb allotjament","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":87003,"budget_2012":0,"change":3,"budget_2013":1200000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":55,"tram":446,"empreses":12,"variacio":9.1},{"name":"Serveis socials amb allotjament","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":87004,"budget_2012":0,"change":4,"budget_2013":300000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":55,"tram":72,"empreses":3,"variacio":0},{"name":"Serveis socials sense allotjament","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":88001,"budget_2012":0,"change":1,"budget_2013":9500000,"department":"MICROEMPRESA","discretion":"PROVA","sector":129,"tram":97248,"empreses":95,"variacio":86.3},{"name":"Serveis socials sense allotjament","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":88002,"budget_2012":0,"change":2,"budget_2013":1800000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":129,"tram":3470,"empreses":18,"variacio":-10.0},{"name":"Serveis socials sense allotjament","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":88003,"budget_2012":0,"change":3,"budget_2013":1300000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":129,"tram":446,"empreses":13,"variacio":333.3},{"name":"Serveis socials sense allotjament","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":88004,"budget_2012":0,"change":4,"budget_2013":300000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":129,"tram":72,"empreses":3,"variacio":50.0},{"name":"Art i espectacles","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":90001,"budget_2012":0,"change":1,"budget_2013":145700000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1485,"tram":97248,"empreses":1457,"variacio":112.4},{"name":"Art i espectacles","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":90002,"budget_2012":0,"change":2,"budget_2013":2400000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":1485,"tram":3470,"empreses":24,"variacio":84.6},{"name":"Art i espectacles","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":90003,"budget_2012":0,"change":3,"budget_2013":400000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":1485,"tram":446,"empreses":4,"variacio":-55.6},{"name":"Art i espectacles","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":90004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1485,"tram":72,"empreses":0,"variacio":0},{"name":"Act. culturals","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":91001,"budget_2012":0,"change":1,"budget_2013":14300000,"department":"MICROEMPRESA","discretion":"PROVA","sector":151,"tram":97248,"empreses":143,"variacio":43.0},{"name":"Act. culturals","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":91002,"budget_2012":0,"change":2,"budget_2013":700000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":151,"tram":3470,"empreses":7,"variacio":-30.0},{"name":"Act. culturals","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":91003,"budget_2012":0,"change":3,"budget_2013":100000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":151,"tram":446,"empreses":1,"variacio":-80.0},{"name":"Act. culturals","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":91004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":151,"tram":72,"empreses":0,"variacio":0},{"name":"Jocs d'atzar i apostes","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":92001,"budget_2012":0,"change":1,"budget_2013":22000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":234,"tram":97248,"empreses":220,"variacio":-26.2},{"name":"Jocs d'atzar i apostes","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":92002,"budget_2012":0,"change":2,"budget_2013":1200000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":234,"tram":3470,"empreses":12,"variacio":-50.0},{"name":"Jocs d'atzar i apostes","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":92003,"budget_2012":0,"change":3,"budget_2013":200000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":234,"tram":446,"empreses":2,"variacio":-50.0},{"name":"Jocs d'atzar i apostes","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":92004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":234,"tram":72,"empreses":0,"variacio":0},{"name":"Esport i entreteniment","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":93001,"budget_2012":0,"change":1,"budget_2013":156400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1676,"tram":97248,"empreses":1564,"variacio":66.0},{"name":"Esport i entreteniment","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":93002,"budget_2012":0,"change":2,"budget_2013":9400000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":1676,"tram":3470,"empreses":94,"variacio":11.9},{"name":"Esport i entreteniment","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":93003,"budget_2012":0,"change":3,"budget_2013":1600000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":1676,"tram":446,"empreses":16,"variacio":6.7},{"name":"Esport i entreteniment","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":93004,"budget_2012":0,"change":4,"budget_2013":200000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1676,"tram":72,"empreses":2,"variacio":0},{"name":"Act. associatives","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":94001,"budget_2012":0,"change":1,"budget_2013":90400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":954,"tram":97248,"empreses":904,"variacio":40.6},{"name":"Act. associatives","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":94002,"budget_2012":0,"change":2,"budget_2013":4400000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":954,"tram":3470,"empreses":44,"variacio":-20.0},{"name":"Act. associatives","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":94003,"budget_2012":0,"change":3,"budget_2013":300000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":954,"tram":446,"empreses":3,"variacio":-70.0},{"name":"Act. associatives","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":94004,"budget_2012":0,"change":4,"budget_2013":300000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":954,"tram":72,"empreses":3,"variacio":0},{"name":"Serveis de reparacions","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":95001,"budget_2012":0,"change":1,"budget_2013":84200000,"department":"MICROEMPRESA","discretion":"PROVA","sector":845,"tram":97248,"empreses":842,"variacio":19.9},{"name":"Serveis de reparacions","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":95002,"budget_2012":0,"change":2,"budget_2013":300000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":845,"tram":3470,"empreses":3,"variacio":-25.0},{"name":"Serveis de reparacions","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":95003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":845,"tram":446,"empreses":0,"variacio":0},{"name":"Serveis de reparacions","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":95004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":845,"tram":72,"empreses":0,"variacio":0},{"name":"Serveis personals diversos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":96001,"budget_2012":0,"change":1,"budget_2013":380200000,"department":"MICROEMPRESA","discretion":"PROVA","sector":3820,"tram":97248,"empreses":3802,"variacio":41.8},{"name":"Serveis personals diversos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":96002,"budget_2012":0,"change":2,"budget_2013":1500000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":3820,"tram":3470,"empreses":15,"variacio":-37.5},{"name":"Serveis personals diversos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":96003,"budget_2012":0,"change":3,"budget_2013":300000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":3820,"tram":446,"empreses":3,"variacio":50.0},{"name":"Serveis personals diversos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":96004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":3820,"tram":72,"empreses":0,"variacio":0}];
  
//Llista de categories
nytg.category_list = ["PEQUEÑA-EMPRESA","MEDIANA-EMPRESA","GRAN-EMPRESA","MICROEMPRESA"];

//Dades relacionades amb cada categoria
nytg.category_data = [{"label":"PEQUEÑA-EMPRESA","total":3470000,"num_children":72,"short_label":"PEQUEÑA-EMPRESA"},{"label":"MEDIANA-EMPRESA","total":446000,"num_children":53,"short_label":"MEDIANA-EMPRESA"},{"label":"GRAN-EMPRESA","total":72000,"num_children":26,"short_label":"GRAN-EMPRESA"},{"label":"MICROEMPRESA","total":97248000,"num_children":76,"short_label":"MICROEMPRESA"}];
	
	
  <?php }else{ ?>
  nytg.budget_array_data = [{"name":"Antracita, hulla i lignit","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":5001,"budget_2012":0,"change":1,"budget_2013":000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":0,"tram":137488,"empreses":0,"variacio":-93.8,"percent_total":"< 0.01","percent_sector":"100.00","percent_tram":"< 0.01"},{"name":"Antracita, hulla i lignit","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":5002,"budget_2012":0,"change":2,"budget_2013":000000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":0,"tram":120134,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Antracita, hulla i lignit","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":5003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":0,"tram":90294,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Antracita, hulla i lignit","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":5004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":0,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Petroli brut i gas natural","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":6001,"budget_2012":0,"change":1,"budget_2013":100000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1,"tram":137488,"empreses":1,"variacio":0,"percent_total":"< 0.01","percent_sector":"100.00","percent_tram":"< 0.01"},{"name":"Petroli brut i gas natural","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":6002,"budget_2012":0,"change":2,"budget_2013":000000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":1,"tram":120134,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Petroli brut i gas natural","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":6003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":1,"tram":90294,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Petroli brut i gas natural","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":6004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Minerals metàl·lics","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":7001,"budget_2012":0,"change":1,"budget_2013":000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":0,"tram":137488,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Minerals metàl·lics","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":7002,"budget_2012":0,"change":2,"budget_2013":000000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":0,"tram":120134,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Minerals metàl·lics","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":7003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":0,"tram":90294,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Minerals metàl·lics","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":7004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":0,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Indústries extractives diverses","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":8001,"budget_2012":0,"change":1,"budget_2013":13500000,"department":"MICROEMPRESA","discretion":"PROVA","sector":399,"tram":137488,"empreses":135,"variacio":-37.7,"percent_total":"0.03","percent_sector":"33.91","percent_tram":"0.10"},{"name":"Indústries extractives diverses","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":8002,"budget_2012":0,"change":2,"budget_2013":26400000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":399,"tram":120134,"empreses":264,"variacio":16.4,"percent_total":"0.06","percent_sector":"66.09","percent_tram":"0.22"},{"name":"Indústries extractives diverses","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":8003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":399,"tram":90294,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Indústries extractives diverses","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":8004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":399,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Auxiliars a les indústries extractives","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":9001,"budget_2012":0,"change":1,"budget_2013":400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":4,"tram":137488,"empreses":4,"variacio":133.3,"percent_total":"< 0.01","percent_sector":"100.00","percent_tram":"< 0.01"},{"name":"Auxiliars a les indústries extractives","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":9002,"budget_2012":0,"change":2,"budget_2013":000000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":4,"tram":120134,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Auxiliars a les indústries extractives","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":9003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":4,"tram":90294,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Auxiliars a les indústries extractives","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":9004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":4,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Alimentació","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":10001,"budget_2012":0,"change":1,"budget_2013":133300000,"department":"MICROEMPRESA","discretion":"PROVA","sector":4164,"tram":137488,"empreses":1333,"variacio":-0.1,"percent_total":"0.30","percent_sector":"32.02","percent_tram":"0.97"},{"name":"Alimentació","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":10002,"budget_2012":0,"change":2,"budget_2013":194600000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":4164,"tram":120134,"empreses":1946,"variacio":7.3,"percent_total":"0.44","percent_sector":"46.73","percent_tram":"1.62"},{"name":"Alimentació","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":10003,"budget_2012":0,"change":3,"budget_2013":88500000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":4164,"tram":90294,"empreses":885,"variacio":-27.6,"percent_total":"0.20","percent_sector":"21.25","percent_tram":"0.98"},{"name":"Alimentació","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":10004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":4164,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Begudes","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":11001,"budget_2012":0,"change":1,"budget_2013":31500000,"department":"MICROEMPRESA","discretion":"PROVA","sector":835,"tram":137488,"empreses":315,"variacio":-0.6,"percent_total":"0.07","percent_sector":"37.70","percent_tram":"0.23"},{"name":"Begudes","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":11002,"budget_2012":0,"change":2,"budget_2013":39300000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":835,"tram":120134,"empreses":393,"variacio":11.3,"percent_total":"0.09","percent_sector":"47.05","percent_tram":"0.33"},{"name":"Begudes","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":11003,"budget_2012":0,"change":3,"budget_2013":12700000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":835,"tram":90294,"empreses":127,"variacio":-69.1,"percent_total":"0.03","percent_sector":"15.25","percent_tram":"0.14"},{"name":"Begudes","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":11004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":835,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Tabac","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":12001,"budget_2012":0,"change":1,"budget_2013":000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":0,"tram":137488,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Tabac","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":12002,"budget_2012":0,"change":2,"budget_2013":000000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":0,"tram":120134,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Tabac","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":12003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":0,"tram":90294,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Tabac","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":12004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":0,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Tèxtil","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":13001,"budget_2012":0,"change":1,"budget_2013":22400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":347,"tram":137488,"empreses":224,"variacio":11.6,"percent_total":"0.05","percent_sector":"64.67","percent_tram":"0.16"},{"name":"Tèxtil","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":13002,"budget_2012":0,"change":2,"budget_2013":12300000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":347,"tram":120134,"empreses":123,"variacio":56.2,"percent_total":"0.03","percent_sector":"35.33","percent_tram":"0.10"},{"name":"Tèxtil","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":13003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":347,"tram":90294,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Tèxtil","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":13004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":347,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Confecció","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":14001,"budget_2012":0,"change":1,"budget_2013":30700000,"department":"MICROEMPRESA","discretion":"PROVA","sector":368,"tram":137488,"empreses":307,"variacio":30.6,"percent_total":"0.07","percent_sector":"83.40","percent_tram":"0.22"},{"name":"Confecció","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":14002,"budget_2012":0,"change":2,"budget_2013":6100000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":368,"tram":120134,"empreses":61,"variacio":-58.5,"percent_total":"0.01","percent_sector":"16.60","percent_tram":"0.05"},{"name":"Confecció","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":14003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":368,"tram":90294,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Confecció","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":14004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":368,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Cuir i calçat","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":15001,"budget_2012":0,"change":1,"budget_2013":15200000,"department":"MICROEMPRESA","discretion":"PROVA","sector":977,"tram":137488,"empreses":152,"variacio":-51.5,"percent_total":"0.03","percent_sector":"15.60","percent_tram":"0.11"},{"name":"Cuir i calçat","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":15002,"budget_2012":0,"change":2,"budget_2013":41700000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":977,"tram":120134,"empreses":417,"variacio":-52.9,"percent_total":"0.10","percent_sector":"42.71","percent_tram":"0.35"},{"name":"Cuir i calçat","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":15003,"budget_2012":0,"change":3,"budget_2013":40700000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":977,"tram":90294,"empreses":407,"variacio":30.8,"percent_total":"0.09","percent_sector":"41.69","percent_tram":"0.45"},{"name":"Cuir i calçat","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":15004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":977,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Fusta i suro","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":16001,"budget_2012":0,"change":1,"budget_2013":76600000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1380,"tram":137488,"empreses":766,"variacio":-28.1,"percent_total":"0.17","percent_sector":"55.49","percent_tram":"0.56"},{"name":"Fusta i suro","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":16002,"budget_2012":0,"change":2,"budget_2013":61400000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":1380,"tram":120134,"empreses":614,"variacio":5.6,"percent_total":"0.14","percent_sector":"44.51","percent_tram":"0.51"},{"name":"Fusta i suro","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":16003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":1380,"tram":90294,"empreses":0,"variacio":-100.0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Fusta i suro","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":16004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1380,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Paper","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":17001,"budget_2012":0,"change":1,"budget_2013":2000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":85,"tram":137488,"empreses":20,"variacio":-70.3,"percent_total":"< 0.01","percent_sector":"23.15","percent_tram":"0.01"},{"name":"Paper","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":17002,"budget_2012":0,"change":2,"budget_2013":6500000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":85,"tram":120134,"empreses":65,"variacio":-3.4,"percent_total":"0.01","percent_sector":"76.85","percent_tram":"0.05"},{"name":"Paper","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":17003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":85,"tram":90294,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Paper","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":17004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":85,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Arts gràfiques","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":18001,"budget_2012":0,"change":1,"budget_2013":60400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1125,"tram":137488,"empreses":604,"variacio":-14.4,"percent_total":"0.14","percent_sector":"53.70","percent_tram":"0.44"},{"name":"Arts gràfiques","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":18002,"budget_2012":0,"change":2,"budget_2013":52100000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":1125,"tram":120134,"empreses":521,"variacio":24.1,"percent_total":"0.12","percent_sector":"46.30","percent_tram":"0.43"},{"name":"Arts gràfiques","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":18003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":1125,"tram":90294,"empreses":0,"variacio":-100.0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Arts gràfiques","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":18004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1125,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Coqueries i refinació de petroli","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":19001,"budget_2012":0,"change":1,"budget_2013":000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":0,"tram":137488,"empreses":0,"variacio":-100.0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Coqueries i refinació de petroli","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":19002,"budget_2012":0,"change":2,"budget_2013":000000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":0,"tram":120134,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Coqueries i refinació de petroli","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":19003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":0,"tram":90294,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Coqueries i refinació de petroli","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":19004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":0,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Ind. química","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":20001,"budget_2012":0,"change":1,"budget_2013":9900000,"department":"MICROEMPRESA","discretion":"PROVA","sector":236,"tram":137488,"empreses":99,"variacio":-44.0,"percent_total":"0.02","percent_sector":"42.24","percent_tram":"0.07"},{"name":"Ind. química","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":20002,"budget_2012":0,"change":2,"budget_2013":13600000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":236,"tram":120134,"empreses":136,"variacio":-1.4,"percent_total":"0.03","percent_sector":"57.76","percent_tram":"0.11"},{"name":"Ind. química","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":20003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":236,"tram":90294,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Ind. química","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":20004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":236,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Productes farmacèutics","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":21001,"budget_2012":0,"change":1,"budget_2013":6000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":141,"tram":137488,"empreses":60,"variacio":-30.0,"percent_total":"0.01","percent_sector":"42.81","percent_tram":"0.04"},{"name":"Productes farmacèutics","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":21002,"budget_2012":0,"change":2,"budget_2013":8100000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":141,"tram":120134,"empreses":81,"variacio":90.5,"percent_total":"0.02","percent_sector":"57.19","percent_tram":"0.07"},{"name":"Productes farmacèutics","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":21003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":141,"tram":90294,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Productes farmacèutics","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":21004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":141,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Cautxú i plàstics","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":22001,"budget_2012":0,"change":1,"budget_2013":4600000,"department":"MICROEMPRESA","discretion":"PROVA","sector":97,"tram":137488,"empreses":46,"variacio":27.5,"percent_total":"0.01","percent_sector":"47.47","percent_tram":"0.03"},{"name":"Cautxú i plàstics","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":22002,"budget_2012":0,"change":2,"budget_2013":5100000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":97,"tram":120134,"empreses":51,"variacio":10.9,"percent_total":"0.01","percent_sector":"52.53","percent_tram":"0.04"},{"name":"Cautxú i plàstics","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":22003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":97,"tram":90294,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Cautxú i plàstics","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":22004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":97,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Minerals no metàl·lics","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":23001,"budget_2012":0,"change":1,"budget_2013":65800000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1350,"tram":137488,"empreses":658,"variacio":-12.1,"percent_total":"0.15","percent_sector":"48.75","percent_tram":"0.48"},{"name":"Minerals no metàl·lics","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":23002,"budget_2012":0,"change":2,"budget_2013":63800000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":1350,"tram":120134,"empreses":638,"variacio":-19.8,"percent_total":"0.15","percent_sector":"47.26","percent_tram":"0.53"},{"name":"Minerals no metàl·lics","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":23003,"budget_2012":0,"change":3,"budget_2013":5400000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":1350,"tram":90294,"empreses":54,"variacio":-81.9,"percent_total":"0.01","percent_sector":"3.99","percent_tram":"0.06"},{"name":"Minerals no metàl·lics","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":23004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1350,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Metal·lúrgia","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":24001,"budget_2012":0,"change":1,"budget_2013":7200000,"department":"MICROEMPRESA","discretion":"PROVA","sector":264,"tram":137488,"empreses":72,"variacio":-52.5,"percent_total":"0.02","percent_sector":"27.12","percent_tram":"0.05"},{"name":"Metal·lúrgia","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":24002,"budget_2012":0,"change":2,"budget_2013":19300000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":264,"tram":120134,"empreses":193,"variacio":12.6,"percent_total":"0.04","percent_sector":"72.88","percent_tram":"0.16"},{"name":"Metal·lúrgia","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":24003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":264,"tram":90294,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Metal·lúrgia","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":24004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":264,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Productes metàl·lics","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":25001,"budget_2012":0,"change":1,"budget_2013":169300000,"department":"MICROEMPRESA","discretion":"PROVA","sector":2851,"tram":137488,"empreses":1693,"variacio":18.5,"percent_total":"0.39","percent_sector":"59.38","percent_tram":"1.23"},{"name":"Productes metàl·lics","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":25002,"budget_2012":0,"change":2,"budget_2013":107100000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":2851,"tram":120134,"empreses":1071,"variacio":26.4,"percent_total":"0.24","percent_sector":"37.56","percent_tram":"0.89"},{"name":"Productes metàl·lics","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":25003,"budget_2012":0,"change":3,"budget_2013":8700000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":2851,"tram":90294,"empreses":87,"variacio":-5.9,"percent_total":"0.02","percent_sector":"3.07","percent_tram":"0.10"},{"name":"Productes metàl·lics","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":25004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":2851,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Productes informàtics, electrònics i òptics","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":26001,"budget_2012":0,"change":1,"budget_2013":3800000,"department":"MICROEMPRESA","discretion":"PROVA","sector":82,"tram":137488,"empreses":38,"variacio":136.2,"percent_total":"0.01","percent_sector":"45.68","percent_tram":"0.03"},{"name":"Productes informàtics, electrònics i òptics","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":26002,"budget_2012":0,"change":2,"budget_2013":4500000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":82,"tram":120134,"empreses":45,"variacio":134.0,"percent_total":"0.01","percent_sector":"54.32","percent_tram":"0.04"},{"name":"Productes informàtics, electrònics i òptics","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":26003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":82,"tram":90294,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Productes informàtics, electrònics i òptics","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":26004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":82,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Material i equip elèctric","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":27001,"budget_2012":0,"change":1,"budget_2013":5100000,"department":"MICROEMPRESA","discretion":"PROVA","sector":51,"tram":137488,"empreses":51,"variacio":-12.3,"percent_total":"0.01","percent_sector":"100.00","percent_tram":"0.04"},{"name":"Material i equip elèctric","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":27002,"budget_2012":0,"change":2,"budget_2013":000000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":51,"tram":120134,"empreses":0,"variacio":-100.0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Material i equip elèctric","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":27003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":51,"tram":90294,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Material i equip elèctric","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":27004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":51,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Maquinàries i equips diversos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":28001,"budget_2012":0,"change":1,"budget_2013":11200000,"department":"MICROEMPRESA","discretion":"PROVA","sector":427,"tram":137488,"empreses":112,"variacio":-46.4,"percent_total":"0.03","percent_sector":"26.28","percent_tram":"0.08"},{"name":"Maquinàries i equips diversos","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":28002,"budget_2012":0,"change":2,"budget_2013":14200000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":427,"tram":120134,"empreses":142,"variacio":-44.9,"percent_total":"0.03","percent_sector":"33.39","percent_tram":"0.12"},{"name":"Maquinàries i equips diversos","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":28003,"budget_2012":0,"change":3,"budget_2013":17200000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":427,"tram":90294,"empreses":172,"variacio":-16.2,"percent_total":"0.04","percent_sector":"40.33","percent_tram":"0.19"},{"name":"Maquinàries i equips diversos","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":28004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":427,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Vehicles de motor i remolcs","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":29001,"budget_2012":0,"change":1,"budget_2013":1100000,"department":"MICROEMPRESA","discretion":"PROVA","sector":11,"tram":137488,"empreses":11,"variacio":-24.1,"percent_total":"< 0.01","percent_sector":"100.00","percent_tram":"0.01"},{"name":"Vehicles de motor i remolcs","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":29002,"budget_2012":0,"change":2,"budget_2013":000000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":11,"tram":120134,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Vehicles de motor i remolcs","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":29003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":11,"tram":90294,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Vehicles de motor i remolcs","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":29004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":11,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Material de transport divers","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":30001,"budget_2012":0,"change":1,"budget_2013":38500000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1120,"tram":137488,"empreses":385,"variacio":-47.9,"percent_total":"0.09","percent_sector":"34.38","percent_tram":"0.28"},{"name":"Material de transport divers","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":30002,"budget_2012":0,"change":2,"budget_2013":41600000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":1120,"tram":120134,"empreses":416,"variacio":-17.6,"percent_total":"0.09","percent_sector":"37.16","percent_tram":"0.35"},{"name":"Material de transport divers","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":30003,"budget_2012":0,"change":3,"budget_2013":31900000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":1120,"tram":90294,"empreses":319,"variacio":196.6,"percent_total":"0.07","percent_sector":"28.47","percent_tram":"0.35"},{"name":"Material de transport divers","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":30004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1120,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Mobles","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":31001,"budget_2012":0,"change":1,"budget_2013":58800000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1160,"tram":137488,"empreses":588,"variacio":-24.6,"percent_total":"0.13","percent_sector":"50.65","percent_tram":"0.43"},{"name":"Mobles","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":31002,"budget_2012":0,"change":2,"budget_2013":51600000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":1160,"tram":120134,"empreses":516,"variacio":17.7,"percent_total":"0.12","percent_sector":"44.51","percent_tram":"0.43"},{"name":"Mobles","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":31003,"budget_2012":0,"change":3,"budget_2013":5600000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":1160,"tram":90294,"empreses":56,"variacio":0,"percent_total":"0.01","percent_sector":"4.83","percent_tram":"0.06"},{"name":"Mobles","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":31004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1160,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Manufactures diverses","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":32001,"budget_2012":0,"change":1,"budget_2013":21200000,"department":"MICROEMPRESA","discretion":"PROVA","sector":706,"tram":137488,"empreses":212,"variacio":-19.8,"percent_total":"0.05","percent_sector":"30.06","percent_tram":"0.15"},{"name":"Manufactures diverses","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":32002,"budget_2012":0,"change":2,"budget_2013":21800000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":706,"tram":120134,"empreses":218,"variacio":-21.4,"percent_total":"0.05","percent_sector":"30.82","percent_tram":"0.18"},{"name":"Manufactures diverses","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":32003,"budget_2012":0,"change":3,"budget_2013":27600000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":706,"tram":90294,"empreses":276,"variacio":10.7,"percent_total":"0.06","percent_sector":"39.12","percent_tram":"0.31"},{"name":"Manufactures diverses","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":32004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":706,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Reparació i instal·lació de maquinària","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":33001,"budget_2012":0,"change":1,"budget_2013":176900000,"department":"MICROEMPRESA","discretion":"PROVA","sector":4081,"tram":137488,"empreses":1769,"variacio":125.3,"percent_total":"0.40","percent_sector":"43.35","percent_tram":"1.29"},{"name":"Reparació i instal·lació de maquinària","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":33002,"budget_2012":0,"change":2,"budget_2013":158600000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":4081,"tram":120134,"empreses":1586,"variacio":154.0,"percent_total":"0.36","percent_sector":"38.86","percent_tram":"1.32"},{"name":"Reparació i instal·lació de maquinària","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":33003,"budget_2012":0,"change":3,"budget_2013":72600000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":4081,"tram":90294,"empreses":726,"variacio":37.5,"percent_total":"0.17","percent_sector":"17.79","percent_tram":"0.80"},{"name":"Reparació i instal·lació de maquinària","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":33004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":4081,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Subministrament energètic","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":35001,"budget_2012":0,"change":1,"budget_2013":5800000,"department":"MICROEMPRESA","discretion":"PROVA","sector":834,"tram":137488,"empreses":58,"variacio":-1.3,"percent_total":"0.01","percent_sector":"6.98","percent_tram":"0.04"},{"name":"Subministrament energètic","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":35002,"budget_2012":0,"change":2,"budget_2013":12700000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":834,"tram":120134,"empreses":127,"variacio":-46.6,"percent_total":"0.03","percent_sector":"15.26","percent_tram":"0.11"},{"name":"Subministrament energètic","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":35003,"budget_2012":0,"change":3,"budget_2013":33100000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":834,"tram":90294,"empreses":331,"variacio":0,"percent_total":"0.08","percent_sector":"39.72","percent_tram":"0.37"},{"name":"Subministrament energètic","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":35004,"budget_2012":0,"change":4,"budget_2013":31700000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":834,"tram":90077,"empreses":317,"variacio":-66.5,"percent_total":"0.07","percent_sector":"38.05","percent_tram":"0.35"},{"name":"Captació, depuració i distribució d'aigua","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":36001,"budget_2012":0,"change":1,"budget_2013":17800000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1477,"tram":137488,"empreses":178,"variacio":-5.9,"percent_total":"0.04","percent_sector":"12.06","percent_tram":"0.13"},{"name":"Captació, depuració i distribució d'aigua","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":36002,"budget_2012":0,"change":2,"budget_2013":29600000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":1477,"tram":120134,"empreses":296,"variacio":25.0,"percent_total":"0.07","percent_sector":"20.06","percent_tram":"0.25"},{"name":"Captació, depuració i distribució d'aigua","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":36003,"budget_2012":0,"change":3,"budget_2013":46800000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":1477,"tram":90294,"empreses":468,"variacio":15.4,"percent_total":"0.11","percent_sector":"31.68","percent_tram":"0.52"},{"name":"Captació, depuració i distribució d'aigua","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":36004,"budget_2012":0,"change":4,"budget_2013":53500000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1477,"tram":90077,"empreses":535,"variacio":5.8,"percent_total":"0.12","percent_sector":"36.20","percent_tram":"0.59"},{"name":"Recollida i tractament d'aigües residuals","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":37001,"budget_2012":0,"change":1,"budget_2013":3700000,"department":"MICROEMPRESA","discretion":"PROVA","sector":212,"tram":137488,"empreses":37,"variacio":-20.0,"percent_total":"0.01","percent_sector":"17.51","percent_tram":"0.03"},{"name":"Recollida i tractament d'aigües residuals","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":37002,"budget_2012":0,"change":2,"budget_2013":17500000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":212,"tram":120134,"empreses":175,"variacio":62.1,"percent_total":"0.04","percent_sector":"82.49","percent_tram":"0.15"},{"name":"Recollida i tractament d'aigües residuals","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":37003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":212,"tram":90294,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Recollida i tractament d'aigües residuals","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":37004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":212,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Recollida i tractament de residus","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":38001,"budget_2012":0,"change":1,"budget_2013":11800000,"department":"MICROEMPRESA","discretion":"PROVA","sector":2968,"tram":137488,"empreses":118,"variacio":0.7,"percent_total":"0.03","percent_sector":"3.96","percent_tram":"0.09"},{"name":"Recollida i tractament de residus","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":38002,"budget_2012":0,"change":2,"budget_2013":56600000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":2968,"tram":120134,"empreses":566,"variacio":36.4,"percent_total":"0.13","percent_sector":"19.08","percent_tram":"0.47"},{"name":"Recollida i tractament de residus","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":38003,"budget_2012":0,"change":3,"budget_2013":90300000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":2968,"tram":90294,"empreses":903,"variacio":26.2,"percent_total":"0.21","percent_sector":"30.42","percent_tram":"1.00"},{"name":"Recollida i tractament de residus","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":38004,"budget_2012":0,"change":4,"budget_2013":138100000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":2968,"tram":90077,"empreses":1381,"variacio":-2.3,"percent_total":"0.32","percent_sector":"46.54","percent_tram":"1.53"},{"name":"Descontaminació","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":39001,"budget_2012":0,"change":1,"budget_2013":600000,"department":"MICROEMPRESA","discretion":"PROVA","sector":6,"tram":137488,"empreses":6,"variacio":0.0,"percent_total":"< 0.01","percent_sector":"100.00","percent_tram":"< 0.01"},{"name":"Descontaminació","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":39002,"budget_2012":0,"change":2,"budget_2013":000000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":6,"tram":120134,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Descontaminació","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":39003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":6,"tram":90294,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Descontaminació","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":39004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":6,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Construcció d'edificis","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":41001,"budget_2012":0,"change":1,"budget_2013":1158200000,"department":"MICROEMPRESA","discretion":"PROVA","sector":28138,"tram":137488,"empreses":11582,"variacio":4.8,"percent_total":"2.64","percent_sector":"41.16","percent_tram":"8.42"},{"name":"Construcció d'edificis","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":41002,"budget_2012":0,"change":2,"budget_2013":1215900000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":28138,"tram":120134,"empreses":12159,"variacio":42.9,"percent_total":"2.78","percent_sector":"43.21","percent_tram":"10.12"},{"name":"Construcció d'edificis","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":41003,"budget_2012":0,"change":3,"budget_2013":420900000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":28138,"tram":90294,"empreses":4209,"variacio":33.4,"percent_total":"0.96","percent_sector":"14.96","percent_tram":"4.66"},{"name":"Construcció d'edificis","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":41004,"budget_2012":0,"change":4,"budget_2013":18800000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":28138,"tram":90077,"empreses":188,"variacio":0,"percent_total":"0.04","percent_sector":"0.67","percent_tram":"0.21"},{"name":"Enginyeria civil","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":42001,"budget_2012":0,"change":1,"budget_2013":28400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1217,"tram":137488,"empreses":284,"variacio":-41.2,"percent_total":"0.06","percent_sector":"23.30","percent_tram":"0.21"},{"name":"Enginyeria civil","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":42002,"budget_2012":0,"change":2,"budget_2013":45700000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":1217,"tram":120134,"empreses":457,"variacio":20.3,"percent_total":"0.10","percent_sector":"37.58","percent_tram":"0.38"},{"name":"Enginyeria civil","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":42003,"budget_2012":0,"change":3,"budget_2013":8300000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":1217,"tram":90294,"empreses":83,"variacio":-56.4,"percent_total":"0.02","percent_sector":"6.86","percent_tram":"0.09"},{"name":"Enginyeria civil","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":42004,"budget_2012":0,"change":4,"budget_2013":39300000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1217,"tram":90077,"empreses":393,"variacio":-48.8,"percent_total":"0.09","percent_sector":"32.26","percent_tram":"0.44"},{"name":"Construcció especialitzada","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":43001,"budget_2012":0,"change":1,"budget_2013":1123400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":25274,"tram":137488,"empreses":11234,"variacio":2.1,"percent_total":"2.56","percent_sector":"44.45","percent_tram":"8.17"},{"name":"Construcció especialitzada","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":43002,"budget_2012":0,"change":2,"budget_2013":1012000000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":25274,"tram":120134,"empreses":10120,"variacio":37.2,"percent_total":"2.31","percent_sector":"40.04","percent_tram":"8.42"},{"name":"Construcció especialitzada","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":43003,"budget_2012":0,"change":3,"budget_2013":391900000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":25274,"tram":90294,"empreses":3919,"variacio":45.0,"percent_total":"0.89","percent_sector":"15.51","percent_tram":"4.34"},{"name":"Construcció especialitzada","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":43004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":25274,"tram":90077,"empreses":0,"variacio":-100.0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Venda i reparació de vehicles","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":45001,"budget_2012":0,"change":1,"budget_2013":348300000,"department":"MICROEMPRESA","discretion":"PROVA","sector":8206,"tram":137488,"empreses":3483,"variacio":0.8,"percent_total":"0.80","percent_sector":"42.45","percent_tram":"2.53"},{"name":"Venda i reparació de vehicles","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":45002,"budget_2012":0,"change":2,"budget_2013":331200000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":8206,"tram":120134,"empreses":3312,"variacio":14.5,"percent_total":"0.76","percent_sector":"40.37","percent_tram":"2.76"},{"name":"Venda i reparació de vehicles","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":45003,"budget_2012":0,"change":3,"budget_2013":141000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":8206,"tram":90294,"empreses":1410,"variacio":26.2,"percent_total":"0.32","percent_sector":"17.19","percent_tram":"1.56"},{"name":"Venda i reparació de vehicles","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":45004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":8206,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Comerç a l'engròs","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":46001,"budget_2012":0,"change":1,"budget_2013":596700000,"department":"MICROEMPRESA","discretion":"PROVA","sector":18227,"tram":137488,"empreses":5967,"variacio":-6.5,"percent_total":"1.36","percent_sector":"32.74","percent_tram":"4.34"},{"name":"Comerç a l'engròs","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":46002,"budget_2012":0,"change":2,"budget_2013":795500000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":18227,"tram":120134,"empreses":7955,"variacio":8.1,"percent_total":"1.82","percent_sector":"43.64","percent_tram":"6.62"},{"name":"Comerç a l'engròs","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":46003,"budget_2012":0,"change":3,"budget_2013":395300000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":18227,"tram":90294,"empreses":3953,"variacio":48.2,"percent_total":"0.90","percent_sector":"21.69","percent_tram":"4.38"},{"name":"Comerç a l'engròs","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":46004,"budget_2012":0,"change":4,"budget_2013":35200000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":18227,"tram":90077,"empreses":352,"variacio":0,"percent_total":"0.08","percent_sector":"1.93","percent_tram":"0.39"},{"name":"Comerç al detall","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":47001,"budget_2012":0,"change":1,"budget_2013":1831600000,"department":"MICROEMPRESA","discretion":"PROVA","sector":50144,"tram":137488,"empreses":18316,"variacio":-13.7,"percent_total":"4.18","percent_sector":"36.53","percent_tram":"13.32"},{"name":"Comerç al detall","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":47002,"budget_2012":0,"change":2,"budget_2013":1060600000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":50144,"tram":120134,"empreses":10606,"variacio":14.8,"percent_total":"2.42","percent_sector":"21.15","percent_tram":"8.83"},{"name":"Comerç al detall","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":47003,"budget_2012":0,"change":3,"budget_2013":701900000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":50144,"tram":90294,"empreses":7019,"variacio":46.4,"percent_total":"1.60","percent_sector":"14.00","percent_tram":"7.77"},{"name":"Comerç al detall","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":47004,"budget_2012":0,"change":4,"budget_2013":1420200000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":50144,"tram":90077,"empreses":14202,"variacio":21.0,"percent_total":"3.24","percent_sector":"28.32","percent_tram":"15.77"},{"name":"Transport terrestre","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":49001,"budget_2012":0,"change":1,"budget_2013":495900000,"department":"MICROEMPRESA","discretion":"PROVA","sector":12085,"tram":137488,"empreses":4959,"variacio":8.0,"percent_total":"1.13","percent_sector":"41.04","percent_tram":"3.61"},{"name":"Transport terrestre","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":49002,"budget_2012":0,"change":2,"budget_2013":317700000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":12085,"tram":120134,"empreses":3177,"variacio":3.8,"percent_total":"0.73","percent_sector":"26.29","percent_tram":"2.64"},{"name":"Transport terrestre","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":49003,"budget_2012":0,"change":3,"budget_2013":255400000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":12085,"tram":90294,"empreses":2554,"variacio":11.9,"percent_total":"0.58","percent_sector":"21.13","percent_tram":"2.83"},{"name":"Transport terrestre","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":49004,"budget_2012":0,"change":4,"budget_2013":139500000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":12085,"tram":90077,"empreses":1395,"variacio":-14.4,"percent_total":"0.32","percent_sector":"11.54","percent_tram":"1.55"},{"name":"Transport marítim","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":50001,"budget_2012":0,"change":1,"budget_2013":103800000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1192,"tram":137488,"empreses":1038,"variacio":48.7,"percent_total":"0.24","percent_sector":"87.15","percent_tram":"0.76"},{"name":"Transport marítim","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":50002,"budget_2012":0,"change":2,"budget_2013":15300000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":1192,"tram":120134,"empreses":153,"variacio":0,"percent_total":"0.03","percent_sector":"12.85","percent_tram":"0.13"},{"name":"Transport marítim","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":50003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":1192,"tram":90294,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Transport marítim","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":50004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1192,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Transport aeri","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":51001,"budget_2012":0,"change":1,"budget_2013":4000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":2469,"tram":137488,"empreses":40,"variacio":-9.4,"percent_total":"0.01","percent_sector":"1.61","percent_tram":"0.03"},{"name":"Transport aeri","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":51002,"budget_2012":0,"change":2,"budget_2013":25000000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":2469,"tram":120134,"empreses":250,"variacio":40.0,"percent_total":"0.06","percent_sector":"10.11","percent_tram":"0.21"},{"name":"Transport aeri","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":51003,"budget_2012":0,"change":3,"budget_2013":84700000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":2469,"tram":90294,"empreses":847,"variacio":79.8,"percent_total":"0.19","percent_sector":"34.30","percent_tram":"0.94"},{"name":"Transport aeri","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":51004,"budget_2012":0,"change":4,"budget_2013":133300000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":2469,"tram":90077,"empreses":1333,"variacio":-38.2,"percent_total":"0.30","percent_sector":"53.98","percent_tram":"1.48"},{"name":"Emmagatzematge i act. annexes al transport","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":52001,"budget_2012":0,"change":1,"budget_2013":59700000,"department":"MICROEMPRESA","discretion":"PROVA","sector":6403,"tram":137488,"empreses":597,"variacio":11.2,"percent_total":"0.14","percent_sector":"9.32","percent_tram":"0.43"},{"name":"Emmagatzematge i act. annexes al transport","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":52002,"budget_2012":0,"change":2,"budget_2013":129800000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":6403,"tram":120134,"empreses":1298,"variacio":7.0,"percent_total":"0.30","percent_sector":"20.28","percent_tram":"1.08"},{"name":"Emmagatzematge i act. annexes al transport","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":52003,"budget_2012":0,"change":3,"budget_2013":250400000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":6403,"tram":90294,"empreses":2504,"variacio":73.1,"percent_total":"0.57","percent_sector":"39.11","percent_tram":"2.77"},{"name":"Emmagatzematge i act. annexes al transport","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":52004,"budget_2012":0,"change":4,"budget_2013":200400000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":6403,"tram":90077,"empreses":2004,"variacio":-21.1,"percent_total":"0.46","percent_sector":"31.30","percent_tram":"2.22"},{"name":"Act. postals i de correus","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":53001,"budget_2012":0,"change":1,"budget_2013":8100000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1781,"tram":137488,"empreses":81,"variacio":-32.1,"percent_total":"0.02","percent_sector":"4.53","percent_tram":"0.06"},{"name":"Act. postals i de correus","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":53002,"budget_2012":0,"change":2,"budget_2013":29600000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":1781,"tram":120134,"empreses":296,"variacio":97.7,"percent_total":"0.07","percent_sector":"16.61","percent_tram":"0.25"},{"name":"Act. postals i de correus","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":53003,"budget_2012":0,"change":3,"budget_2013":13800000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":1781,"tram":90294,"empreses":138,"variacio":-4.6,"percent_total":"0.03","percent_sector":"7.74","percent_tram":"0.15"},{"name":"Act. postals i de correus","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":53004,"budget_2012":0,"change":4,"budget_2013":126700000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1781,"tram":90077,"empreses":1267,"variacio":32.4,"percent_total":"0.29","percent_sector":"71.13","percent_tram":"1.41"},{"name":"Allotjament","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":55001,"budget_2012":0,"change":1,"budget_2013":365300000,"department":"MICROEMPRESA","discretion":"PROVA","sector":38891,"tram":137488,"empreses":3653,"variacio":28.2,"percent_total":"0.83","percent_sector":"9.39","percent_tram":"2.66"},{"name":"Allotjament","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":55002,"budget_2012":0,"change":2,"budget_2013":975900000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":38891,"tram":120134,"empreses":9759,"variacio":1.7,"percent_total":"2.23","percent_sector":"25.09","percent_tram":"8.12"},{"name":"Allotjament","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":55003,"budget_2012":0,"change":3,"budget_2013":1395200000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":38891,"tram":90294,"empreses":13952,"variacio":-2.2,"percent_total":"3.19","percent_sector":"35.87","percent_tram":"15.45"},{"name":"Allotjament","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":55004,"budget_2012":0,"change":4,"budget_2013":1152700000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":38891,"tram":90077,"empreses":11527,"variacio":51.9,"percent_total":"2.63","percent_sector":"29.64","percent_tram":"12.80"},{"name":"Restauració","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":56001,"budget_2012":0,"change":1,"budget_2013":2193800000,"department":"MICROEMPRESA","discretion":"PROVA","sector":44237,"tram":137488,"empreses":21938,"variacio":-0.1,"percent_total":"5.01","percent_sector":"49.59","percent_tram":"15.96"},{"name":"Restauració","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":56002,"budget_2012":0,"change":2,"budget_2013":1599700000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":44237,"tram":120134,"empreses":15997,"variacio":53.4,"percent_total":"3.65","percent_sector":"36.16","percent_tram":"13.32"},{"name":"Restauració","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":56003,"budget_2012":0,"change":3,"budget_2013":567100000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":44237,"tram":90294,"empreses":5671,"variacio":46.7,"percent_total":"1.29","percent_sector":"12.82","percent_tram":"6.28"},{"name":"Restauració","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":56004,"budget_2012":0,"change":4,"budget_2013":63200000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":44237,"tram":90077,"empreses":632,"variacio":-48.4,"percent_total":"0.14","percent_sector":"1.43","percent_tram":"0.70"},{"name":"Edició","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":58001,"budget_2012":0,"change":1,"budget_2013":17700000,"department":"MICROEMPRESA","discretion":"PROVA","sector":771,"tram":137488,"empreses":177,"variacio":-34.8,"percent_total":"0.04","percent_sector":"22.95","percent_tram":"0.13"},{"name":"Edició","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":58002,"budget_2012":0,"change":2,"budget_2013":29300000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":771,"tram":120134,"empreses":293,"variacio":15.2,"percent_total":"0.07","percent_sector":"37.96","percent_tram":"0.24"},{"name":"Edició","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":58003,"budget_2012":0,"change":3,"budget_2013":30100000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":771,"tram":90294,"empreses":301,"variacio":-50.6,"percent_total":"0.07","percent_sector":"39.09","percent_tram":"0.33"},{"name":"Edició","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":58004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":771,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Act. cinematogràfiques, televisió i so","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":59001,"budget_2012":0,"change":1,"budget_2013":16400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1049,"tram":137488,"empreses":164,"variacio":3.6,"percent_total":"0.04","percent_sector":"15.68","percent_tram":"0.12"},{"name":"Act. cinematogràfiques, televisió i so","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":59002,"budget_2012":0,"change":2,"budget_2013":31300000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":1049,"tram":120134,"empreses":313,"variacio":-13.2,"percent_total":"0.07","percent_sector":"29.83","percent_tram":"0.26"},{"name":"Act. cinematogràfiques, televisió i so","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":59003,"budget_2012":0,"change":3,"budget_2013":57200000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":1049,"tram":90294,"empreses":572,"variacio":53.1,"percent_total":"0.13","percent_sector":"54.49","percent_tram":"0.63"},{"name":"Act. cinematogràfiques, televisió i so","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":59004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1049,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Programació i emissió de ràdio i televisió","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":60001,"budget_2012":0,"change":1,"budget_2013":4700000,"department":"MICROEMPRESA","discretion":"PROVA","sector":318,"tram":137488,"empreses":47,"variacio":-44.6,"percent_total":"0.01","percent_sector":"14.87","percent_tram":"0.03"},{"name":"Programació i emissió de ràdio i televisió","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":60002,"budget_2012":0,"change":2,"budget_2013":9600000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":318,"tram":120134,"empreses":96,"variacio":-52.4,"percent_total":"0.02","percent_sector":"30.18","percent_tram":"0.08"},{"name":"Programació i emissió de ràdio i televisió","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":60003,"budget_2012":0,"change":3,"budget_2013":17500000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":318,"tram":90294,"empreses":175,"variacio":-45.4,"percent_total":"0.04","percent_sector":"54.95","percent_tram":"0.19"},{"name":"Programació i emissió de ràdio i televisió","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":60004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":318,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Telecomunicacions","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":61001,"budget_2012":0,"change":1,"budget_2013":22600000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1584,"tram":137488,"empreses":226,"variacio":-12.8,"percent_total":"0.05","percent_sector":"14.25","percent_tram":"0.16"},{"name":"Telecomunicacions","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":61002,"budget_2012":0,"change":2,"budget_2013":29800000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":1584,"tram":120134,"empreses":298,"variacio":-6.2,"percent_total":"0.07","percent_sector":"18.83","percent_tram":"0.25"},{"name":"Telecomunicacions","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":61003,"budget_2012":0,"change":3,"budget_2013":75400000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":1584,"tram":90294,"empreses":754,"variacio":90.5,"percent_total":"0.17","percent_sector":"47.62","percent_tram":"0.84"},{"name":"Telecomunicacions","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":61004,"budget_2012":0,"change":4,"budget_2013":30600000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1584,"tram":90077,"empreses":306,"variacio":-44.2,"percent_total":"0.07","percent_sector":"19.30","percent_tram":"0.34"},{"name":"Act. informàtiques","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":62001,"budget_2012":0,"change":1,"budget_2013":79500000,"department":"MICROEMPRESA","discretion":"PROVA","sector":3698,"tram":137488,"empreses":795,"variacio":66.4,"percent_total":"0.18","percent_sector":"21.51","percent_tram":"0.58"},{"name":"Act. informàtiques","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":62002,"budget_2012":0,"change":2,"budget_2013":142400000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":3698,"tram":120134,"empreses":1424,"variacio":155.4,"percent_total":"0.33","percent_sector":"38.52","percent_tram":"1.19"},{"name":"Act. informàtiques","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":62003,"budget_2012":0,"change":3,"budget_2013":128400000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":3698,"tram":90294,"empreses":1284,"variacio":141.5,"percent_total":"0.29","percent_sector":"34.73","percent_tram":"1.42"},{"name":"Act. informàtiques","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":62004,"budget_2012":0,"change":4,"budget_2013":19400000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":3698,"tram":90077,"empreses":194,"variacio":0,"percent_total":"0.04","percent_sector":"5.24","percent_tram":"0.22"},{"name":"Serveis d'informació","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":63001,"budget_2012":0,"change":1,"budget_2013":32000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":935,"tram":137488,"empreses":320,"variacio":39.4,"percent_total":"0.07","percent_sector":"34.23","percent_tram":"0.23"},{"name":"Serveis d'informació","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":63002,"budget_2012":0,"change":2,"budget_2013":33400000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":935,"tram":120134,"empreses":334,"variacio":141.9,"percent_total":"0.08","percent_sector":"35.68","percent_tram":"0.28"},{"name":"Serveis d'informació","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":63003,"budget_2012":0,"change":3,"budget_2013":28100000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":935,"tram":90294,"empreses":281,"variacio":-7.7,"percent_total":"0.06","percent_sector":"30.09","percent_tram":"0.31"},{"name":"Serveis d'informació","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":63004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":935,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Serveis financers","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":64001,"budget_2012":0,"change":1,"budget_2013":25800000,"department":"MICROEMPRESA","discretion":"PROVA","sector":4025,"tram":137488,"empreses":258,"variacio":113.5,"percent_total":"0.06","percent_sector":"6.41","percent_tram":"0.19"},{"name":"Serveis financers","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":64002,"budget_2012":0,"change":2,"budget_2013":17600000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":4025,"tram":120134,"empreses":176,"variacio":-15.8,"percent_total":"0.04","percent_sector":"4.37","percent_tram":"0.15"},{"name":"Serveis financers","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":64003,"budget_2012":0,"change":3,"budget_2013":55600000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":4025,"tram":90294,"empreses":556,"variacio":-45.3,"percent_total":"0.13","percent_sector":"13.82","percent_tram":"0.62"},{"name":"Serveis financers","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":64004,"budget_2012":0,"change":4,"budget_2013":303400000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":4025,"tram":90077,"empreses":3034,"variacio":-36.1,"percent_total":"0.69","percent_sector":"75.39","percent_tram":"3.37"},{"name":"Assegurances i fons de pensions","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":65001,"budget_2012":0,"change":1,"budget_2013":19800000,"department":"MICROEMPRESA","discretion":"PROVA","sector":544,"tram":137488,"empreses":198,"variacio":-17.3,"percent_total":"0.05","percent_sector":"36.47","percent_tram":"0.14"},{"name":"Assegurances i fons de pensions","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":65002,"budget_2012":0,"change":2,"budget_2013":22300000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":544,"tram":120134,"empreses":223,"variacio":-3.0,"percent_total":"0.05","percent_sector":"41.01","percent_tram":"0.19"},{"name":"Assegurances i fons de pensions","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":65003,"budget_2012":0,"change":3,"budget_2013":12200000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":544,"tram":90294,"empreses":122,"variacio":-6.0,"percent_total":"0.03","percent_sector":"22.52","percent_tram":"0.14"},{"name":"Assegurances i fons de pensions","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":65004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":544,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Act. financeres auxiliars","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":66001,"budget_2012":0,"change":1,"budget_2013":159900000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1949,"tram":137488,"empreses":1599,"variacio":18.3,"percent_total":"0.37","percent_sector":"82.03","percent_tram":"1.16"},{"name":"Act. financeres auxiliars","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":66002,"budget_2012":0,"change":2,"budget_2013":35000000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":1949,"tram":120134,"empreses":350,"variacio":-33.6,"percent_total":"0.08","percent_sector":"17.97","percent_tram":"0.29"},{"name":"Act. financeres auxiliars","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":66003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":1949,"tram":90294,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Act. financeres auxiliars","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":66004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1949,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Act. immobiliàries","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":68001,"budget_2012":0,"change":1,"budget_2013":481600000,"department":"MICROEMPRESA","discretion":"PROVA","sector":5654,"tram":137488,"empreses":4816,"variacio":124.1,"percent_total":"1.10","percent_sector":"85.18","percent_tram":"3.50"},{"name":"Act. immobiliàries","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":68002,"budget_2012":0,"change":2,"budget_2013":64700000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":5654,"tram":120134,"empreses":647,"variacio":79.5,"percent_total":"0.15","percent_sector":"11.45","percent_tram":"0.54"},{"name":"Act. immobiliàries","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":68003,"budget_2012":0,"change":3,"budget_2013":19000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":5654,"tram":90294,"empreses":190,"variacio":101.5,"percent_total":"0.04","percent_sector":"3.37","percent_tram":"0.21"},{"name":"Act. immobiliàries","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":68004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":5654,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Act. jurídiques i comptabilitat","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":69001,"budget_2012":0,"change":1,"budget_2013":507000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":8241,"tram":137488,"empreses":5070,"variacio":11.8,"percent_total":"1.16","percent_sector":"61.53","percent_tram":"3.69"},{"name":"Act. jurídiques i comptabilitat","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":69002,"budget_2012":0,"change":2,"budget_2013":224300000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":8241,"tram":120134,"empreses":2243,"variacio":27.6,"percent_total":"0.51","percent_sector":"27.22","percent_tram":"1.87"},{"name":"Act. jurídiques i comptabilitat","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":69003,"budget_2012":0,"change":3,"budget_2013":83500000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":8241,"tram":90294,"empreses":835,"variacio":310.2,"percent_total":"0.19","percent_sector":"10.13","percent_tram":"0.92"},{"name":"Act. jurídiques i comptabilitat","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":69004,"budget_2012":0,"change":4,"budget_2013":9300000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":8241,"tram":90077,"empreses":93,"variacio":-78.0,"percent_total":"0.02","percent_sector":"1.13","percent_tram":"0.10"},{"name":"Consultoria i gestió empresarial","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":70001,"budget_2012":0,"change":1,"budget_2013":96100000,"department":"MICROEMPRESA","discretion":"PROVA","sector":2445,"tram":137488,"empreses":961,"variacio":90.1,"percent_total":"0.22","percent_sector":"39.32","percent_tram":"0.70"},{"name":"Consultoria i gestió empresarial","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":70002,"budget_2012":0,"change":2,"budget_2013":47200000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":2445,"tram":120134,"empreses":472,"variacio":95.4,"percent_total":"0.11","percent_sector":"19.29","percent_tram":"0.39"},{"name":"Consultoria i gestió empresarial","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":70003,"budget_2012":0,"change":3,"budget_2013":101200000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":2445,"tram":90294,"empreses":1012,"variacio":80.7,"percent_total":"0.23","percent_sector":"41.39","percent_tram":"1.12"},{"name":"Consultoria i gestió empresarial","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":70004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":2445,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Arquitectura, enginyeria i anàlisis tècniques","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":71001,"budget_2012":0,"change":1,"budget_2013":216500000,"department":"MICROEMPRESA","discretion":"PROVA","sector":4158,"tram":137488,"empreses":2165,"variacio":24.0,"percent_total":"0.49","percent_sector":"52.07","percent_tram":"1.57"},{"name":"Arquitectura, enginyeria i anàlisis tècniques","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":71002,"budget_2012":0,"change":2,"budget_2013":106700000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":4158,"tram":120134,"empreses":1067,"variacio":64.6,"percent_total":"0.24","percent_sector":"25.66","percent_tram":"0.89"},{"name":"Arquitectura, enginyeria i anàlisis tècniques","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":71003,"budget_2012":0,"change":3,"budget_2013":92600000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":4158,"tram":90294,"empreses":926,"variacio":156.1,"percent_total":"0.21","percent_sector":"22.26","percent_tram":"1.03"},{"name":"Arquitectura, enginyeria i anàlisis tècniques","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":71004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":4158,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Recerca i desenvolupament","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":72001,"budget_2012":0,"change":1,"budget_2013":10800000,"department":"MICROEMPRESA","discretion":"PROVA","sector":794,"tram":137488,"empreses":108,"variacio":-7.3,"percent_total":"0.02","percent_sector":"13.64","percent_tram":"0.08"},{"name":"Recerca i desenvolupament","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":72002,"budget_2012":0,"change":2,"budget_2013":36300000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":794,"tram":120134,"empreses":363,"variacio":27.1,"percent_total":"0.08","percent_sector":"45.66","percent_tram":"0.30"},{"name":"Recerca i desenvolupament","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":72003,"budget_2012":0,"change":3,"budget_2013":32300000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":794,"tram":90294,"empreses":323,"variacio":178.2,"percent_total":"0.07","percent_sector":"40.71","percent_tram":"0.36"},{"name":"Recerca i desenvolupament","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":72004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":794,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Publicitat i estudis de mercat","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":73001,"budget_2012":0,"change":1,"budget_2013":74700000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1986,"tram":137488,"empreses":747,"variacio":-9.5,"percent_total":"0.17","percent_sector":"37.61","percent_tram":"0.54"},{"name":"Publicitat i estudis de mercat","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":73002,"budget_2012":0,"change":2,"budget_2013":86800000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":1986,"tram":120134,"empreses":868,"variacio":24.3,"percent_total":"0.20","percent_sector":"43.73","percent_tram":"0.72"},{"name":"Publicitat i estudis de mercat","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":73003,"budget_2012":0,"change":3,"budget_2013":37100000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":1986,"tram":90294,"empreses":371,"variacio":38.0,"percent_total":"0.08","percent_sector":"18.66","percent_tram":"0.41"},{"name":"Publicitat i estudis de mercat","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":73004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1986,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Act. professionals, científiques i tècniques diverses","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":74001,"budget_2012":0,"change":1,"budget_2013":80100000,"department":"MICROEMPRESA","discretion":"PROVA","sector":3506,"tram":137488,"empreses":801,"variacio":48.2,"percent_total":"0.18","percent_sector":"22.85","percent_tram":"0.58"},{"name":"Act. professionals, científiques i tècniques diverses","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":74002,"budget_2012":0,"change":2,"budget_2013":65900000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":3506,"tram":120134,"empreses":659,"variacio":6.5,"percent_total":"0.15","percent_sector":"18.80","percent_tram":"0.55"},{"name":"Act. professionals, científiques i tècniques diverses","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":74003,"budget_2012":0,"change":3,"budget_2013":190400000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":3506,"tram":90294,"empreses":1904,"variacio":144.8,"percent_total":"0.43","percent_sector":"54.31","percent_tram":"2.11"},{"name":"Act. professionals, científiques i tècniques diverses","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":74004,"budget_2012":0,"change":4,"budget_2013":14100000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":3506,"tram":90077,"empreses":141,"variacio":0,"percent_total":"0.03","percent_sector":"4.03","percent_tram":"0.16"},{"name":"Act. veterinàries","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":75001,"budget_2012":0,"change":1,"budget_2013":56100000,"department":"MICROEMPRESA","discretion":"PROVA","sector":794,"tram":137488,"empreses":561,"variacio":20.9,"percent_total":"0.13","percent_sector":"70.66","percent_tram":"0.41"},{"name":"Act. veterinàries","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":75002,"budget_2012":0,"change":2,"budget_2013":23300000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":794,"tram":120134,"empreses":233,"variacio":546.3,"percent_total":"0.05","percent_sector":"29.34","percent_tram":"0.19"},{"name":"Act. veterinàries","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":75003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":794,"tram":90294,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Act. veterinàries","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":75004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":794,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Act. de lloguer","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":77001,"budget_2012":0,"change":1,"budget_2013":201200000,"department":"MICROEMPRESA","discretion":"PROVA","sector":5341,"tram":137488,"empreses":2012,"variacio":-19.5,"percent_total":"0.46","percent_sector":"37.67","percent_tram":"1.46"},{"name":"Act. de lloguer","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":77002,"budget_2012":0,"change":2,"budget_2013":142200000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":5341,"tram":120134,"empreses":1422,"variacio":-25.7,"percent_total":"0.32","percent_sector":"26.63","percent_tram":"1.18"},{"name":"Act. de lloguer","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":77003,"budget_2012":0,"change":3,"budget_2013":190700000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":5341,"tram":90294,"empreses":1907,"variacio":17.5,"percent_total":"0.44","percent_sector":"35.71","percent_tram":"2.11"},{"name":"Act. de lloguer","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":77004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":5341,"tram":90077,"empreses":0,"variacio":-100.0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Act. relacionades amb l'ocupació","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":78001,"budget_2012":0,"change":1,"budget_2013":9500000,"department":"MICROEMPRESA","discretion":"PROVA","sector":984,"tram":137488,"empreses":95,"variacio":-11.9,"percent_total":"0.02","percent_sector":"9.69","percent_tram":"0.07"},{"name":"Act. relacionades amb l'ocupació","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":78002,"budget_2012":0,"change":2,"budget_2013":15500000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":984,"tram":120134,"empreses":155,"variacio":-33.8,"percent_total":"0.04","percent_sector":"15.81","percent_tram":"0.13"},{"name":"Act. relacionades amb l'ocupació","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":78003,"budget_2012":0,"change":3,"budget_2013":73300000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":984,"tram":90294,"empreses":733,"variacio":66.8,"percent_total":"0.17","percent_sector":"74.51","percent_tram":"0.81"},{"name":"Act. relacionades amb l'ocupació","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":78004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":984,"tram":90077,"empreses":0,"variacio":-100.0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Agències de viatges, operadors i serveis de reserves","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":79001,"budget_2012":0,"change":1,"budget_2013":66700000,"department":"MICROEMPRESA","discretion":"PROVA","sector":5244,"tram":137488,"empreses":667,"variacio":-15.4,"percent_total":"0.15","percent_sector":"12.71","percent_tram":"0.48"},{"name":"Agències de viatges, operadors i serveis de reserves","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":79002,"budget_2012":0,"change":2,"budget_2013":98500000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":5244,"tram":120134,"empreses":985,"variacio":-2.1,"percent_total":"0.22","percent_sector":"18.79","percent_tram":"0.82"},{"name":"Agències de viatges, operadors i serveis de reserves","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":79003,"budget_2012":0,"change":3,"budget_2013":183700000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":5244,"tram":90294,"empreses":1837,"variacio":15.5,"percent_total":"0.42","percent_sector":"35.03","percent_tram":"2.03"},{"name":"Agències de viatges, operadors i serveis de reserves","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":79004,"budget_2012":0,"change":4,"budget_2013":175500000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":5244,"tram":90077,"empreses":1755,"variacio":60.0,"percent_total":"0.40","percent_sector":"33.47","percent_tram":"1.95"},{"name":"Seguretat i investigació","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":80001,"budget_2012":0,"change":1,"budget_2013":17200000,"department":"MICROEMPRESA","discretion":"PROVA","sector":3457,"tram":137488,"empreses":172,"variacio":61.2,"percent_total":"0.04","percent_sector":"4.97","percent_tram":"0.12"},{"name":"Seguretat i investigació","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":80002,"budget_2012":0,"change":2,"budget_2013":56300000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":3457,"tram":120134,"empreses":563,"variacio":30.5,"percent_total":"0.13","percent_sector":"16.29","percent_tram":"0.47"},{"name":"Seguretat i investigació","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":80003,"budget_2012":0,"change":3,"budget_2013":121800000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":3457,"tram":90294,"empreses":1218,"variacio":601.2,"percent_total":"0.28","percent_sector":"35.25","percent_tram":"1.35"},{"name":"Seguretat i investigació","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":80004,"budget_2012":0,"change":4,"budget_2013":150300000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":3457,"tram":90077,"empreses":1503,"variacio":-17.7,"percent_total":"0.34","percent_sector":"43.50","percent_tram":"1.67"},{"name":"Serveis a edificis i jardineria","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":81001,"budget_2012":0,"change":1,"budget_2013":353700000,"department":"MICROEMPRESA","discretion":"PROVA","sector":15807,"tram":137488,"empreses":3537,"variacio":88.7,"percent_total":"0.81","percent_sector":"22.37","percent_tram":"2.57"},{"name":"Serveis a edificis i jardineria","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":81002,"budget_2012":0,"change":2,"budget_2013":300300000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":15807,"tram":120134,"empreses":3003,"variacio":35.5,"percent_total":"0.69","percent_sector":"19.00","percent_tram":"2.50"},{"name":"Serveis a edificis i jardineria","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":81003,"budget_2012":0,"change":3,"budget_2013":494200000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":15807,"tram":90294,"empreses":4942,"variacio":33.2,"percent_total":"1.13","percent_sector":"31.27","percent_tram":"5.47"},{"name":"Serveis a edificis i jardineria","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":81004,"budget_2012":0,"change":4,"budget_2013":432400000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":15807,"tram":90077,"empreses":4324,"variacio":15.2,"percent_total":"0.99","percent_sector":"27.36","percent_tram":"4.80"},{"name":"Serveis administratius i auxiliars","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":82001,"budget_2012":0,"change":1,"budget_2013":104600000,"department":"MICROEMPRESA","discretion":"PROVA","sector":5744,"tram":137488,"empreses":1046,"variacio":88.0,"percent_total":"0.24","percent_sector":"18.22","percent_tram":"0.76"},{"name":"Serveis administratius i auxiliars","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":82002,"budget_2012":0,"change":2,"budget_2013":126700000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":5744,"tram":120134,"empreses":1267,"variacio":61.4,"percent_total":"0.29","percent_sector":"22.06","percent_tram":"1.05"},{"name":"Serveis administratius i auxiliars","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":82003,"budget_2012":0,"change":3,"budget_2013":168200000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":5744,"tram":90294,"empreses":1682,"variacio":38.6,"percent_total":"0.38","percent_sector":"29.28","percent_tram":"1.86"},{"name":"Serveis administratius i auxiliars","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":82004,"budget_2012":0,"change":4,"budget_2013":174800000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":5744,"tram":90077,"empreses":1748,"variacio":314.1,"percent_total":"0.40","percent_sector":"30.44","percent_tram":"1.94"},{"name":"Educació","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":85001,"budget_2012":0,"change":1,"budget_2013":269100000,"department":"MICROEMPRESA","discretion":"PROVA","sector":25861,"tram":137488,"empreses":2691,"variacio":13.9,"percent_total":"0.61","percent_sector":"10.41","percent_tram":"1.96"},{"name":"Educació","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":85002,"budget_2012":0,"change":2,"budget_2013":534600000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":25861,"tram":120134,"empreses":5346,"variacio":2.3,"percent_total":"1.22","percent_sector":"20.67","percent_tram":"4.45"},{"name":"Educació","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":85003,"budget_2012":0,"change":3,"budget_2013":596400000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":25861,"tram":90294,"empreses":5964,"variacio":49.4,"percent_total":"1.36","percent_sector":"23.06","percent_tram":"6.61"},{"name":"Educació","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":85004,"budget_2012":0,"change":4,"budget_2013":1186000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":25861,"tram":90077,"empreses":11860,"variacio":137.9,"percent_total":"2.71","percent_sector":"45.86","percent_tram":"13.17"},{"name":"Sanitat","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":86001,"budget_2012":0,"change":1,"budget_2013":260900000,"department":"MICROEMPRESA","discretion":"PROVA","sector":33569,"tram":137488,"empreses":2609,"variacio":24.5,"percent_total":"0.60","percent_sector":"7.77","percent_tram":"1.90"},{"name":"Sanitat","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":86002,"budget_2012":0,"change":2,"budget_2013":179700000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":33569,"tram":120134,"empreses":1797,"variacio":47.2,"percent_total":"0.41","percent_sector":"5.35","percent_tram":"1.50"},{"name":"Sanitat","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":86003,"budget_2012":0,"change":3,"budget_2013":361500000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":33569,"tram":90294,"empreses":3615,"variacio":30.3,"percent_total":"0.83","percent_sector":"10.77","percent_tram":"4.00"},{"name":"Sanitat","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":86004,"budget_2012":0,"change":4,"budget_2013":2554800000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":33569,"tram":90077,"empreses":25548,"variacio":38.7,"percent_total":"5.83","percent_sector":"76.10","percent_tram":"28.36"},{"name":"Serveis socials amb allotjament","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":87001,"budget_2012":0,"change":1,"budget_2013":9300000,"department":"MICROEMPRESA","discretion":"PROVA","sector":3772,"tram":137488,"empreses":93,"variacio":25.3,"percent_total":"0.02","percent_sector":"2.46","percent_tram":"0.07"},{"name":"Serveis socials amb allotjament","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":87002,"budget_2012":0,"change":2,"budget_2013":79700000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":3772,"tram":120134,"empreses":797,"variacio":-7.7,"percent_total":"0.18","percent_sector":"21.12","percent_tram":"0.66"},{"name":"Serveis socials amb allotjament","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":87003,"budget_2012":0,"change":3,"budget_2013":190200000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":3772,"tram":90294,"empreses":1902,"variacio":29.3,"percent_total":"0.43","percent_sector":"50.43","percent_tram":"2.11"},{"name":"Serveis socials amb allotjament","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":87004,"budget_2012":0,"change":4,"budget_2013":98000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":3772,"tram":90077,"empreses":980,"variacio":1441.0,"percent_total":"0.22","percent_sector":"25.99","percent_tram":"1.09"},{"name":"Serveis socials sense allotjament","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":88001,"budget_2012":0,"change":1,"budget_2013":38400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":5375,"tram":137488,"empreses":384,"variacio":-10.5,"percent_total":"0.09","percent_sector":"7.15","percent_tram":"0.28"},{"name":"Serveis socials sense allotjament","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":88002,"budget_2012":0,"change":2,"budget_2013":81200000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":5375,"tram":120134,"empreses":812,"variacio":64.8,"percent_total":"0.19","percent_sector":"15.11","percent_tram":"0.68"},{"name":"Serveis socials sense allotjament","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":88003,"budget_2012":0,"change":3,"budget_2013":139400000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":5375,"tram":90294,"empreses":1394,"variacio":52.4,"percent_total":"0.32","percent_sector":"25.94","percent_tram":"1.54"},{"name":"Serveis socials sense allotjament","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":88004,"budget_2012":0,"change":4,"budget_2013":278400000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":5375,"tram":90077,"empreses":2784,"variacio":42.5,"percent_total":"0.64","percent_sector":"51.80","percent_tram":"3.09"},{"name":"Art i espectacles","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":90001,"budget_2012":0,"change":1,"budget_2013":67000000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1763,"tram":137488,"empreses":670,"variacio":27.1,"percent_total":"0.15","percent_sector":"37.99","percent_tram":"0.49"},{"name":"Art i espectacles","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":90002,"budget_2012":0,"change":2,"budget_2013":75200000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":1763,"tram":120134,"empreses":752,"variacio":45.1,"percent_total":"0.17","percent_sector":"42.67","percent_tram":"0.63"},{"name":"Art i espectacles","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":90003,"budget_2012":0,"change":3,"budget_2013":34100000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":1763,"tram":90294,"empreses":341,"variacio":-13.6,"percent_total":"0.08","percent_sector":"19.34","percent_tram":"0.38"},{"name":"Art i espectacles","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":90004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1763,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Act. culturals","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":91001,"budget_2012":0,"change":1,"budget_2013":19100000,"department":"MICROEMPRESA","discretion":"PROVA","sector":327,"tram":137488,"empreses":191,"variacio":-21.3,"percent_total":"0.04","percent_sector":"58.53","percent_tram":"0.14"},{"name":"Act. culturals","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":91002,"budget_2012":0,"change":2,"budget_2013":13500000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":327,"tram":120134,"empreses":135,"variacio":54.8,"percent_total":"0.03","percent_sector":"41.47","percent_tram":"0.11"},{"name":"Act. culturals","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":91003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":327,"tram":90294,"empreses":0,"variacio":-100.0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Act. culturals","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":91004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":327,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Jocs d'atzar i apostes","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":92001,"budget_2012":0,"change":1,"budget_2013":30100000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1007,"tram":137488,"empreses":301,"variacio":1.4,"percent_total":"0.07","percent_sector":"29.90","percent_tram":"0.22"},{"name":"Jocs d'atzar i apostes","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":92002,"budget_2012":0,"change":2,"budget_2013":33900000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":1007,"tram":120134,"empreses":339,"variacio":-10.1,"percent_total":"0.08","percent_sector":"33.61","percent_tram":"0.28"},{"name":"Jocs d'atzar i apostes","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":92003,"budget_2012":0,"change":3,"budget_2013":36800000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":1007,"tram":90294,"empreses":368,"variacio":-11.5,"percent_total":"0.08","percent_sector":"36.49","percent_tram":"0.41"},{"name":"Jocs d'atzar i apostes","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":92004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1007,"tram":90077,"empreses":0,"variacio":-100.0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Esport i entreteniment","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":93001,"budget_2012":0,"change":1,"budget_2013":224900000,"department":"MICROEMPRESA","discretion":"PROVA","sector":7273,"tram":137488,"empreses":2249,"variacio":50.7,"percent_total":"0.51","percent_sector":"30.93","percent_tram":"1.64"},{"name":"Esport i entreteniment","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":93002,"budget_2012":0,"change":2,"budget_2013":288800000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":7273,"tram":120134,"empreses":2888,"variacio":38.4,"percent_total":"0.66","percent_sector":"39.71","percent_tram":"2.40"},{"name":"Esport i entreteniment","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":93003,"budget_2012":0,"change":3,"budget_2013":185300000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":7273,"tram":90294,"empreses":1853,"variacio":-0.4,"percent_total":"0.42","percent_sector":"25.48","percent_tram":"2.05"},{"name":"Esport i entreteniment","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":93004,"budget_2012":0,"change":4,"budget_2013":28300000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":7273,"tram":90077,"empreses":283,"variacio":0,"percent_total":"0.06","percent_sector":"3.88","percent_tram":"0.31"},{"name":"Act. associatives","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":94001,"budget_2012":0,"change":1,"budget_2013":154400000,"department":"MICROEMPRESA","discretion":"PROVA","sector":3160,"tram":137488,"empreses":1544,"variacio":-14.6,"percent_total":"0.35","percent_sector":"48.87","percent_tram":"1.12"},{"name":"Act. associatives","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":94002,"budget_2012":0,"change":2,"budget_2013":105300000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":3160,"tram":120134,"empreses":1053,"variacio":-14.5,"percent_total":"0.24","percent_sector":"33.32","percent_tram":"0.88"},{"name":"Act. associatives","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":94003,"budget_2012":0,"change":3,"budget_2013":56300000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":3160,"tram":90294,"empreses":563,"variacio":-31.9,"percent_total":"0.13","percent_sector":"17.82","percent_tram":"0.62"},{"name":"Act. associatives","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":94004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":3160,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Serveis de reparacions","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":95001,"budget_2012":0,"change":1,"budget_2013":126500000,"department":"MICROEMPRESA","discretion":"PROVA","sector":1835,"tram":137488,"empreses":1265,"variacio":-44.8,"percent_total":"0.29","percent_sector":"68.96","percent_tram":"0.92"},{"name":"Serveis de reparacions","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":95002,"budget_2012":0,"change":2,"budget_2013":57000000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":1835,"tram":120134,"empreses":570,"variacio":-2.3,"percent_total":"0.13","percent_sector":"31.04","percent_tram":"0.47"},{"name":"Serveis de reparacions","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":95003,"budget_2012":0,"change":3,"budget_2013":000000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":1835,"tram":90294,"empreses":0,"variacio":-100.0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Serveis de reparacions","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":95004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":1835,"tram":90077,"empreses":0,"variacio":0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"},{"name":"Serveis personals diversos","positions":{"total":{"x":0,"y":0},"department":{"x":0,"y":0}},"id":96001,"budget_2012":0,"change":1,"budget_2013":572100000,"department":"MICROEMPRESA","discretion":"PROVA","sector":9009,"tram":137488,"empreses":5721,"variacio":25.9,"percent_total":"1.31","percent_sector":"63.51","percent_tram":"4.16"},{"name":"Serveis personals diversos","positions":{"total":{"x":10,"y":10},"department":{"x":0,"y":0}},"id":96002,"budget_2012":0,"change":2,"budget_2013":199000000,"department":"PETITA-EMPRESA","discretion":"PROVA2","sector":9009,"tram":120134,"empreses":1990,"variacio":39.6,"percent_total":"0.45","percent_sector":"22.08","percent_tram":"1.66"},{"name":"Serveis personals diversos","positions":{"total":{"x":20,"y":20},"department":{"x":0,"y":0}},"id":96003,"budget_2012":0,"change":3,"budget_2013":129800000,"department":"MITJANA-EMPRESA","discretion":"Mandatory","sector":9009,"tram":90294,"empreses":1298,"variacio":70.0,"percent_total":"0.30","percent_sector":"14.41","percent_tram":"1.44"},{"name":"Serveis personals diversos","positions":{"total":{"x":30,"y":30},"department":{"x":0,"y":0}},"id":96004,"budget_2012":0,"change":4,"budget_2013":000000,"department":"GRAN-EMPRESA","discretion":"Discretionary","sector":9009,"tram":90077,"empreses":0,"variacio":-100.0,"percent_total":"0.00","percent_sector":"0.00","percent_tram":"0.00"}];
  
//Llista de categories
nytg.category_list = ["PETITA-EMPRESA","MITJANA-EMPRESA","GRAN-EMPRESA","MICROEMPRESA"];

//Dades relacionades amb cada categoria
nytg.category_data = [{"label":"PEQUEÑA-EMPRESA","total":120134000,"num_children":72,"short_label":"PEQUEÑA-EMPRESA"},{"label":"MEDIANA-EMPRESA","total":90294000,"num_children":53,"short_label":"MEDIANA-EMPRESA"},{"label":"GRAN-EMPRESA","total":90077000,"num_children":26,"short_label":"GRAN-EMPRESA"},{"label":"MICROEMPRESA","total":137488000,"num_children":76,"short_label":"MICROEMPRESA"}];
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
"label": "TOTAL EMPRESES",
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
    .style("stroke", function (d) {if(d.label=="TOTAL EMPRESES"){return "#ffdea1";}else if(d.label=="GRAN-EMPRESA"){return "#444444";}else if(d.label=="MITJANA-EMPRESA"){return "#cccccc";}else if(d.label=="PETITA-EMPRESA"){return "#ff690a";}else if(d.label=="MICROEMPRESA"){return "#ffa101";}else{return "#ffa101";}})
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
    .style("fill", function (d) {if(d.label=="TOTAL EMPRESES"){return "#ffdea1";}else if(d.label=="GRAN-EMPRESA"){return "#444444";}else if(d.label=="MITJANA-EMPRESA"){return "#cccccc";}else if(d.label=="PETITA-EMPRESA"){return "#ff690a";}else if(d.label=="MICROEMPRESA"){return "#ffa101";}else{return "#ffa101";}});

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
"label": "TOTAL EMPRESES",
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
"label": "MITJANA-EMPRESA",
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
    .style("stroke", function (d) {if(d.label=="TOTAL EMPRESES"){return "#ffdea1";}else if(d.label=="GRAN-EMPRESA"){return "#444444";}else if(d.label=="MITJANA-EMPRESA"){return "#cccccc";}else if(d.label=="PETITA-EMPRESA"){return "#ff690a";}else if(d.label=="MICROEMPRESA"){return "#ffa101";}else{return "#ffa101";}})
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
    .style("fill", function (d) {if(d.label=="TOTAL EMPRESES"){return "#ffdea1";}else if(d.label=="GRAN-EMPRESA"){return "#444444";}else if(d.label=="MITJANA-EMPRESA"){return "#cccccc";}else if(d.label=="PETITA-EMPRESA"){return "#ff690a";}else if(d.label=="MICROEMPRESA"){return "#ffa101";}else{return "#ffa101";}});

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
"label": "TOTAL EMPRESES",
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
"label": "PETITA-EMPRESA",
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
    .style("stroke", function (d) {if(d.label=="TOTAL EMPRESES"){return "#ffdea1";}else if(d.label=="GRAN-EMPRESA"){return "#444444";}else if(d.label=="MITJANA-EMPRESA"){return "#cccccc";}else if(d.label=="PETITA-EMPRESA"){return "#ff690a";}else if(d.label=="MICROEMPRESA"){return "#ffa101";}else{return "#ffa101";}})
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
    .style("fill", function (d) {if(d.label=="TOTAL EMPRESES"){return "#ffdea1";}else if(d.label=="GRAN-EMPRESA"){return "#444444";}else if(d.label=="MITJANA-EMPRESA"){return "#cccccc";}else if(d.label=="PETITA-EMPRESA"){return "#ff690a";}else if(d.label=="MICROEMPRESA"){return "#ffa101";}else{return "#ffa101";}});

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
"label": "TOTAL EMPRESES",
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
    .style("stroke", function (d) {if(d.label=="TOTAL EMPRESES"){return "#ffdea1";}else if(d.label=="GRAN-EMPRESA"){return "#444444";}else if(d.label=="MITJANA-EMPRESA"){return "#cccccc";}else if(d.label=="PETITA-EMPRESA"){return "#ff690a";}else if(d.label=="MICROEMPRESA"){return "#ffa101";}else{return "#ffa101";}})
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
    .style("fill", function (d) {if(d.label=="TOTAL EMPRESES"){return "#ffdea1";}else if(d.label=="GRAN-EMPRESA"){return "#444444";}else if(d.label=="MITJANA-EMPRESA"){return "#cccccc";}else if(d.label=="PETITA-EMPRESA"){return "#ff690a";}else if(d.label=="MICROEMPRESA"){return "#ffa101";}else{return "#ffa101";}});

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
	<?php if($ocupacio=='no'){echo 'totalValue      : 10123600000,deficitValue    : 901000000,';}else{echo 'totalValue      : 43799300000,deficitValue    : 901000000,';} ?>
    
    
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
          .html("<p style=\"font-size:12px;\">0%</p>")
		  //Moure manualment línies de divisió
          .style("top", '430px')
		   .style("width","800px")
		  //.style("margin-left","50px")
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
      
      // This is the every circle
      this.circle = this.svg.selectAll("circle")
          .data(this.nodes, function(d) { return d.sid; });
      
	
      this.circle.enter().append("svg:circle")
        .attr("r", function(d) { return 0; } )
        .style("fill", function(d) { return that.getFillColor(d); } )
        .style("stroke-width", 1)
        .attr('id',function(d){ return d.name.toLowerCase().replace(/ /g,"_").split(".").join("").split("'").join("").split(",").join("")+'_'+d.group; })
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
		  if(((Number(d.empreses)/101236)*100) < 0.005){
			  percent_teixit = '< 0,01';
		  }else{
			  percent_teixit = ((Number(d.empreses)/101236)*100).toFixed(2).replace('.',',');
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
		  /*if(((Number(d.empreses)/465141)*100) < 0.005){
			  total = '< 0,01';
		  }else{
			  total = ((Number(d.empreses)/465141)*100).toFixed(2).replace('.',',');
		  }*/
		  //d3.select(this).moveToFront();
		  var variacio_final = 0;
		  if (d.variacio == 999) variacio_final = "n.d.";
		  else variacio_final = d.variacio.toFixed(1).toString().replace('.',',')+"%";
         <?php if ($fitxa!=1 || ($fitxa==1 && $id_bolla==0)) { ?> d3.select("#nytg-tooltip").style('top',ypos+"px").style('left',xpos+"px").style('display','block') <?php } ?>
           /* .classed('nytg-plus', (d.changeCategory > 0))
            .classed('nytg-minus', (d.changeCategory < 0));*/
			<?php if($ocupacio=='no'){ ?>
			if(variacio_url=='ok'){
          d3.select("#nytg-tooltip .nytg-name").html('<div style="color:#444; padding:5px; font-weight:bold; text-align:center; font-size:14px;">Sector: '+that.nameFormat(d.name)+'</div>')

          //d3.select("#nytg-tooltip .nytg-discretion").text(that.discretionFormat(d.discretion))
          d3.select("#nytg-tooltip .nytg-department").html('<div style="color:#444; padding:5px; font-weight:bold; text-align:center; font-size:14px;">Tram: '+d.group+'</div>')
		  
          d3.select("#nytg-tooltip .nytg-value").html("<table style='width:100%'><tr><td style='border-bottom:1px solid #444; padding:5px; text-align:left; color:#ffa101; font-size:13px; font-weight:bold'>Empreses</td><td style='border-bottom:1px solid #444; padding:5px; text-align:right; font-size:13px; '>"+addCommas(d.empreses).replace(',','.')+"</td></tr><tr><td style='padding:5px; text-align:left; color:#ffa101; font-size:13px;'>% var. 21/10</td><td style='padding:5px; text-align:right; font-size:13px; '> "+variacio_final/*d.variacio.toFixed(1).toString().replace('.',',')*/+"</td></tr></table>")
		  }else{
		  d3.select("#nytg-tooltip .nytg-name").html('<div style="color:#444; padding:5px; font-weight:bold; text-align:center; font-size:14px;">Sector: '+that.nameFormat(d.name)+'</div>')

          //d3.select("#nytg-tooltip .nytg-discretion").text(that.discretionFormat(d.discretion))
          d3.select("#nytg-tooltip .nytg-department").html('<div style="color:#444; padding:5px; font-weight:bold; text-align:center; font-size:14px;">Tram: '+d.group+'</div>')
		  
          d3.select("#nytg-tooltip .nytg-value").html("<table style='width:100%'><tr><td style='border-bottom:1px solid #444; padding:5px; text-align:left; color:#ffa101; font-size:13px; font-weight:bold'>Empreses</td><td style='border-bottom:1px solid #444; padding:5px; text-align:right; font-size:13px; '>"+addCommas(d.empreses).replace(',','.')+"</td></tr><tr><td style='border-bottom:1px solid #444; padding:5px; text-align:left; color:#ffa101; font-size:13px; font-weight:bold'>% Teixit total</td><td style='border-bottom:1px solid #444; padding:5px; text-align:right; font-size:13px; '> "+percent_teixit+"%</td></tr><tr><td style='border-bottom:1px solid #444; padding:5px; text-align:left; color:#ffa101; font-size:13px; font-weight:bold'>% Sector</td> <td style='border-bottom:1px solid #444; padding:5px; text-align:right; font-size:13px; '>"+percent_sector+"%</td></tr><tr><td style='padding:5px; text-align:left; color:#ffa101; font-size:13px; font-weight:bold'>% Tram </td><td style='padding:5px; text-align:right; font-size:13px; '>"+percent_tram+"%</td></tr></table>")
		  }
          <?php }else{ ?>
		  if(variacio_url=='ok'){
		   d3.select("#nytg-tooltip .nytg-name").html('<div style="color:#444; padding:5px; font-weight:bold; text-align:center; font-size:14px;">Sector: '+that.nameFormat(d.name)+'</div>')

          //d3.select("#nytg-tooltip .nytg-discretion").text(that.discretionFormat(d.discretion))
          d3.select("#nytg-tooltip .nytg-department").html('<div style="color:#444; padding:5px; font-weight:bold; text-align:center;font-size:14px;">Tramo: '+d.group+'</div>')
          d3.select("#nytg-tooltip .nytg-value").html("<table style='width:100%'><tr><td style='border-bottom:1px solid #444; padding:5px; text-align:left; color:#ffa101; font-size:13px;'>Ocupats</td><td style='border-bottom:1px solid #444; padding:5px; text-align:right; font-size:13px; '>"+addCommas(d.empreses).replace(',','.')+"</td></tr><tr><td style='padding:5px; text-align:left; color:#ffa101; font-size:13px; '>% var. 21/10</td><td style='padding:5px; text-align:right; font-size:13px; '> "+variacio_final+"</td></tr></table>")
		  }else{
		  d3.select("#nytg-tooltip .nytg-name").html('<div style="color:#444; padding:5px; font-weight:bold; text-align:center; font-size:14px;">Sector: '+that.nameFormat(d.name)+'</div>')

          //d3.select("#nytg-tooltip .nytg-discretion").text(that.discretionFormat(d.discretion))
          d3.select("#nytg-tooltip .nytg-department").html('<div style="color:#444; padding:5px; font-weight:bold; text-align:center;font-size:14px;">Tram: '+d.group+'</div>')
          d3.select("#nytg-tooltip .nytg-value").html("<table style='width:100%'><tr><td style='border-bottom:1px solid #444; padding:5px; text-align:left; color:#ffa101; font-size:13px;'>Ocupats</td><td style='border-bottom:1px solid #444; padding:5px; text-align:right; font-size:13px; '>"+addCommas(d.empreses).replace(',','.')+"</td></tr><tr><td style='border-bottom:1px solid #444; padding:5px; text-align:left; color:#ffa101; font-size:13px; '>% Ocupació total</td><td style='border-bottom:1px solid #444; padding:5px; text-align:right; font-size:13px; '> "+total+"%</td></tr><tr><td style='border-bottom:1px solid #444; padding:5px; text-align:left; color:#ffa101; font-size:13px;'>% Sector</td> <td style='border-bottom:1px solid #444; padding:5px; text-align:right; font-size:13px; '>"+percent_sector+"%</td></tr><tr><td style='padding:5px; text-align:left; color:#ffa101; font-size:13px;'>% Tram </td><td style='padding:5px; text-align:right; font-size:13px; '>"+percent_tram+"%</td></tr></table>")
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
  
  // nytg.s = new nytg.SearchBox("nytg-search", nytg.budget_array_data, "name", "department", "budget_2012", "id");
  // nytg.s.findCallback = function(evt){
  //   var foundId = evt.id;    
  //   
  //   for (var i=0; i < that.highlightedItems.length; i++) {
  //     $j("#nytg-circle"+that.highlightedItems[i]).css({'stroke-width':1});
  //   };
  // 
  //   that.highlightedItems = [evt.id];
  //   for (var i=0; i < that.highlightedItems.length; i++) {
  //     $j("#nytg-circle"+that.highlightedItems[i]).css({'stroke-width':20});
  //   };
  //   
  // }

  
  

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
<!--END Stencil generated content. -->    </div><!--close main free form -->
<script type="text/javascript">
	function neteja(){
	
	var valor1 = $j("#cercador").val();
	var valor = valor1.split(".").join("").split("'").join("").split(",").join("").split(" ").join("_");
		var userInput = document.querySelector('[id*='+valor.toLowerCase()+']').id.replace('_MICROEMPRESA','').replace('_PETITA-EMPRESA','').replace('_MITJANA-EMPRESA','').replace('_GRAN-EMPRESA','');
		var theNode1 = d3.select("#"+userInput+'_MICROEMPRESA');
		var theNode2 = d3.select("#"+userInput+'_PETITA-EMPRESA');
		var theNode3 = d3.select("#"+userInput+'_MITJANA-EMPRESA');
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
		var userInput = document.querySelector('[id*='+valor.toLowerCase()+']').id.replace('_MICROEMPRESA','').replace('_PETITA-EMPRESA','').replace('_MITJANA-EMPRESA','').replace('_GRAN-EMPRESA','');
		var theNode1 = d3.select("#"+userInput+'_MICROEMPRESA');
		var theNode2 = d3.select("#"+userInput+'_PETITA-EMPRESA');
		var theNode3 = d3.select("#"+userInput+'_MITJANA-EMPRESA');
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
</script>
<div style="position:absolute; top:28px; left:410px; z-index:1000; <?php if ($fitxa==1) echo "display:none;"; ?>">
	<input id="neteja" name="neteja" type="button" onclick="neteja()" value="x" style="position: absolute;  top: 13px;  left: 160px;  border: 0px;  border-radius: 50%;  color: #fff;  background: #dedede; cursor:pointer;padding: 0px 4px 2px 4px;"/>
	<input id="cercador" name="cercador" type="text" onKeyPress="cercador(event,this.value)" onBlur="neteja2()" placeholder="Cercar..." style="font-family: Inter,Arial,sans-serif; color: #999; font-size: 14px; cursor: pointer; float: left; padding: 10px 18px; border: dashed 1px #CCC; background: #ffffff; margin: 0 0; border-radius:5px;" />
</div>
<script type="text/javascript">
function jsUcfirst(string){
    return string.charAt(0).toUpperCase() + string.slice(1);
}



$j("#cercador").keyup(function() {
	
    var valor = this.value.split(".").join("").split("'").join("").split(",").join("").split(" ").join("_");
	var userInput = document.querySelector('[id*='+valor.toLowerCase()+']').id.replace('_MICROEMPRESA','').replace('_PETITA-EMPRESA','').replace('_MITJANA-EMPRESA','').replace('_GRAN-EMPRESA','');
		var theNode1 = d3.select("#"+userInput+'_MICROEMPRESA');
		var theNode2 = d3.select("#"+userInput+'_PETITA-EMPRESA');
		var theNode3 = d3.select("#"+userInput+'_MITJANA-EMPRESA');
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
		if(((Number(info_bolla.empreses)/100022)*100) < 0.005){
			  percent_teixit = '< 0,01';
		  }else{
			  percent_teixit = ((Number(info_bolla.empreses)/100022)*100).toFixed(2).replace('.',',');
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
</script>
<?php } ?>
</body>
</html>