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
	<title>i|focus - Economia blava</title>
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
	$( document ).ready( function () {
		$( '.imatge' ).hide();
		$( '.imatge' ).fadeIn( 1500 );
	} );
</script>

<body>
	<!-- HOVERS -->
	<div id="hover_0" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px; ">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase;  font-weight:bold;">RECURSOS MARINS VIUS</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;font-size:12px; font-style: italic; text-align: justify">Activitats relacionades amb la pesca, l’aqüi-cultura i el processament i la comercialització d’aliments basats en productes de la mar.</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">VAB</span>
				</td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">92,56 M€</span>
				</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Empreses</span>
				</td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">290</span>
				</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Treballadors</span>
				</td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">2.071</span>
				</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px;">* Període de referència: 2018 (excepte VAB, 2017)</td>
			</tr>
		</table>
	</div>
	<div id="hover_1" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px; ">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase;  font-weight:bold;">RECURSOS MINERALS I ENERGIA</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;font-size:12px; font-style: italic; text-align: justify">Activitats relacionades amb l’extracció de petroli, gas, arena i altres minerals del fons marí.</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">VAB</span>
				</td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">31,40 M€</span>
				</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Empreses</span>
				</td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">32</span>
				</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Treballadors</span>
				</td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">248</span>
				</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px;">* Període de referència: 2018 (excepte VAB, 2017)</td>
			</tr>
		</table>
	</div>
	<div id="hover_2" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px; ">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase;  font-weight:bold;">LABORS PORTUÀRIES</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;font-size:12px; font-style: italic; text-align: justify">Activitats relacionades amb els serveis annexos al transport marítim, la manipulació i l’emmagatzemament de mercaderies i la construcció d’obres hidràuliques.</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">VAB</span>
				</td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">84,38 M€</span>
				</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Empreses</span>
				</td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">70</span>
				</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Treballadors</span>
				</td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">964</span>
				</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px;">* Període de referència: 2018 (excepte VAB, 2017)</td>
			</tr>
		</table>
	</div>
	<div id="hover_3" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px; ">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase;  font-weight:bold;">CONSTRUCCIÓ I REPARACIÓ D'EMBARCACIONS</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;font-size:12px; font-style: italic; text-align: justify">Activitats relacionades amb la construcció, reparació i manteniment de naus i la manufactura d’equipament tèxtil, mecànic i esportiu. </td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">VAB</span>
				</td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">162,75 M€</span>
				</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Empreses</span>
				</td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">428</span>
				</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Treballadors</span>
				</td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">3.403</span>
				</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px;">* Període de referència: 2018 (excepte VAB, 2017)</td>
			</tr>
		</table>
	</div>
	<div id="hover_4" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px; ">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase;  font-weight:bold;">TRANSPORT MARÍTIM</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;font-size:12px; font-style: italic; text-align: justify">Activitats relacionades amb el transport de passatgers i mercaderies per via marítima, lloguer de mitjans de navegació i prestació de serveis auxiliars.</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">VAB</span>
				</td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">111,54 M€</span>
				</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Empreses</span>
				</td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">544</span>
				</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Treballadors</span>
				</td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">2.160</span>
				</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px;">* Període de referència: 2018 (excepte VAB, 2017)</td>
			</tr>
		</table>
	</div>
	<div id="hover_5" class="modalpopup">
		<table style="border:0px;width:265px; font-size:14px; ">
			<tr>
				<td colspan="2" style="color:#444; padding:10px; text-align:center;text-transform: uppercase;  font-weight:bold;">TURISME DE COSTA</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;font-size:12px; font-style: italic; text-align: justify">Activitats relacionades amb l’allotjament en establiments turístics, el transport de passatgers, la restauració i el comerç de béns culturals i d’entreteniment. </td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">VAB</span>
				</td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">4.673,23 M€</span>
				</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Empreses</span>
				</td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">5.301</span>
				</td>
			</tr>
			<tr>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Treballadors</span>
				</td>
				<td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">80.094</span>
				</td>
			</tr>
			<tr>
				<td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px;">* Període de referència: 2018 (excepte VAB, 2017)</td>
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
							font-size:20px;
							font-family:"Raleway",Helvetica,Arial, Helvetica, sans-serif;
						}
						
						.cls-6 {
							letter-spacing: -0.09em;
						}
					</style>
				</defs>
				<path class="cls-1" d="M767.5,165v-.5h-2v.5h-181a299.11,299.11,0,0,1,281-198V165Z" transform="translate(-566 34)" onmouseover="javascript:document.getElementById('hover_0').style.display='block';" onmouseout="javascript:document.getElementById('hover_0').style.display='none';"/>
				<path class="cls-2" d="M864.5-32V164h-98v0H585.94A298.11,298.11,0,0,1,864.5-32m1.5-2C735.38-34,624.28,49.49,583.09,166H766.5v0h100V-34Z" transform="translate(-566 34)"/>
				<path class="cls-1" d="M867.5,165V-33a299.13,299.13,0,0,1,280,198Z" transform="translate(-566 34)" onmouseover="javascript:document.getElementById('hover_1').style.display='block';" onmouseout="javascript:document.getElementById('hover_1').style.display='none';"/>
				<path class="cls-2" d="M868.5-32A295.68,295.68,0,0,1,1040,24.07a298.7,298.7,0,0,1,106,139.93H966.5v0h-98V-32m-2-2V166h100v0h182.41C1107.77,49.63,996.9-33.78,866.5-34Z" transform="translate(-566 34)"/>
				<polygon class="cls-3" points="201.5 399.5 201.5 201 300.5 201 300 200.5 301 200.5 300.5 201 399.5 201 399.5 399.5 201.5 399.5" onmouseover="javascript:document.getElementById('hover_3').style.display='block';" onmouseout="javascript:document.getElementById('hover_3').style.display='none';"/>
				<path class="cls-2" d="M964.5,168V364.5h-196V168h196m2-2h-100v0h-100V366.5h200V166Z" transform="translate(-566 34)"/>
				<path class="cls-4" d="M866,565A299.11,299.11,0,0,1,584.69,367.5h562.62A299.11,299.11,0,0,1,866,565Z" transform="translate(-566 34)" onmouseover="javascript:document.getElementById('hover_5').style.display='block';" onmouseout="javascript:document.getElementById('hover_5').style.display='none';"/>
				<path class="cls-2" d="M1145.88,368.5a298.14,298.14,0,0,1-559.76,0h559.76m2.85-2H583.27C624.6,482.75,735.57,566,866,566s241.4-83.25,282.73-199.5Z" transform="translate(-566 34)" onmouseover="javascript:document.getElementById('hover_5').style.display='block';" onmouseout="javascript:document.getElementById('hover_5').style.display='none';"/>
				<path class="cls-3" d="M967.5,365.5V167h180.7a300.06,300.06,0,0,1-.18,198.5Z" transform="translate(-566 34)" onmouseover="javascript:document.getElementById('hover_4').style.display='block';" onmouseout="javascript:document.getElementById('hover_4').style.display='none';"/>
				<path class="cls-2" d="M1147.49,168a299.06,299.06,0,0,1-.18,196.5H968.5V168h179m1.42-2H966.5V366.5h182.23a301.09,301.09,0,0,0,.18-200.5Z" transform="translate(-566 34)"/>
				<path class="cls-3" d="M584,365.5A300.06,300.06,0,0,1,583.8,167H765.5V365.5Z" transform="translate(-566 34)" onmouseover="javascript:document.getElementById('hover_2').style.display='block';" onmouseout="javascript:document.getElementById('hover_2').style.display='none';"/>
				<path class="cls-2" d="M764.5,168V364.5H584.69a299.06,299.06,0,0,1-.18-196.5h180m2-2H583.09a301.09,301.09,0,0,0,.18,200.5H766.5V166Z" transform="translate(-566 34)"/><text class="cls-5" transform="translate(142.48 115.15)" onmouseover="javascript:document.getElementById('hover_0').style.display='block';" onmouseout="javascript:document.getElementById('hover_0').style.display='none';">Recursos<tspan x="-7.35" y="25">marins vius</tspan></text><text class="cls-5" transform="translate(377.48 114.15)" onmouseover="javascript:document.getElementById('hover_1').style.display='block';" onmouseout="javascript:document.getElementById('hover_1').style.display='none';">Recursos<tspan x="-35.52" y="25">minerals i energia</tspan></text><text class="cls-5" transform="translate(69.71 294.15)" onmouseover="javascript:document.getElementById('hover_2').style.display='block';" onmouseout="javascript:document.getElementById('hover_2').style.display='none';">Labors<tspan x="-13.67" y="25">portuàries</tspan></text><text class="cls-5" transform="translate(246.64 283.15)" onmouseover="javascript:document.getElementById('hover_3').style.display='block';" onmouseout="javascript:document.getElementById('hover_3').style.display='none';">Construcció<tspan x="8.13" y="25">i reparació</tspan><tspan x="-17.73" y="50">d’embarcacions</tspan></text>
				<text class="cls-5" transform="translate(460.9 295.15)" onmouseover="javascript:document.getElementById('hover_4').style.display='block';" onmouseout="javascript:document.getElementById('hover_4').style.display='none';">
					<tspan class="cls-6">T</tspan>
					<tspan x="9.39" y="0">ransport</tspan>
					<tspan x="9.57" y="25">marítim</tspan>
				</text>
				<text class="cls-5" transform="translate(223.82 509.15)" onmouseover="javascript:document.getElementById('hover_5').style.display='block';" onmouseout="javascript:document.getElementById('hover_5').style.display='none';">
					<tspan class="cls-6">T</tspan>
					<tspan x="9.39" y="0">urisme de costa</tspan>
				</text>
			</svg>
		</div>
		<!--<div class="cercle2" onmouseover="javascript:document.getElementById('hover_1').style.display='block';" onmouseout="javascript:document.getElementById('hover_1').style.display='none';">			</div>
			<div class="cercle3" onmouseover="javascript:document.getElementById('hover_2').style.display='block';" onmouseout="javascript:document.getElementById('hover_2').style.display='none';"></div>-->

	</div>

	<div id="nytg-colorKey" style="margin-top: -365px;">
		<ul class="nytg-colorSwatches">
			<li class="change-increase4 " style="border-radius:50%; width: 16px; height: 16px; border: 1px solid #444"></li>
			<span style="font-size: 14px;">&nbsp;&nbsp;&nbsp;Economia blava</span>
			<p style="font-size: 5px;"> </p>
			<span style="font-size: 14px; font-weight: bold; margin-left: 16px;">&nbsp;&nbsp;&nbsp;&nbsp;5.124,35 M€ VAB</span>
			<p style="font-size: 5px;"> </p>
			<span style="font-size: 14px; font-weight: bold; margin-left: 16px;">&nbsp;&nbsp;&nbsp;&nbsp;6.511 empreses</span>
			<p style="font-size: 5px;"> </p>
			<span style="font-size: 14px; font-weight: bold; margin-left: 16px;">&nbsp;&nbsp;&nbsp;&nbsp;88.441 treballadors</span>
		</ul>
		<div style="margin-top: 406px;">
			<ul class="nytg-colorSwatches">
				<li class="change-decrease3 " style="border-radius:50%; width: 18px; height: 18px;"></li>
				<span style="font-size: 14px;">&nbsp;&nbsp;&nbsp;Recursos marins</span>
			</ul>
			<br>
			<ul class="nytg-colorSwatches">
				<li class="change-increase1 " style="border-radius:50%; width: 18px; height: 18px;"></li>
				<span style="font-size: 14px;">&nbsp;&nbsp;&nbsp;Navegació i transport</span>
			</ul>
			<br>
			<ul class="nytg-colorSwatches">
				<li class="change-increase2 " style="border-radius:50%; width: 18px; height: 18px;"></li>
				<span style="font-size: 14px;">&nbsp;&nbsp;&nbsp;Oci i turisme</span>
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
			<button style="width: 180px;height: 50px;font-size: 13px;border-top-left-radius: 75px;border-bottom-left-radius: 75px;vertical-align: middle;background-color: #fff;border: 1px solid #444;padding-left: 2px;margin-left: 30px; cursor: pointer;outline: none;" onClick="javascript:document.location.href='presencia_ca.php'">
				<div style="width: 45px;height: 45px;border-radius:50%;text-align:center;background-color:#ccc;color:#fff;display: table-cell;vertical-align: middle;margin-left: -5px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px;">1</div>
				<div style="margin-top: -30px;float:left;margin-left: 70px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px;">Presència</div>
			</button>
			<button style="width: 180px;height: 50px;font-size: 13px;border-top-left-radius: 75px;border-bottom-left-radius: 75px;vertical-align: middle;background-color: #fff;border: 1px solid #444;padding-left: 2px;margin-left: 30px; cursor: pointer;outline: none;" onClick="javascript:document.location.href='huella_ca.php'">
				<div style="width: 45px;height: 45px;border-radius:50%;text-align:center;background-color:#ccc;color:#fff;display: table-cell;vertical-align: middle;margin-left: -5px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px;">2</div>
				<div style="margin-top: -40px;float:left;margin-left: 50px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px; letter-spacing: -0.1">Empremta territorial</div>
			</button>
			<button style="width: 180px;height: 50px;font-size: 13px;border-top-left-radius: 75px;border-bottom-left-radius: 75px;vertical-align: middle;background-color: #fff;border: 1px solid #444;padding-left: 2px;margin-left: 30px; cursor: pointer;outline: none;" onClick="javascript:document.location.href='performance_ca.php'">
				<div style="width: 45px;height: 45px;border-radius:50%;text-align:center;background-color:#ccc;color:#fff;display: table-cell;vertical-align: middle;margin-left: -5px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px;">3</div>
				<div style="margin-top: -30px;float:left;margin-left: 70px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px;">Performance</div>
			</button>
		</div>
	</center>
	</br>

</body>
</html>