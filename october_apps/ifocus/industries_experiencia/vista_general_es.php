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
<title>i|focus - Industrias experiencia</title>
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
	$(document).ready(function(){
			$('.imatge').hide();
			$('.imatge').fadeIn(1500);
	});
</script>

<body>
<!-- HOVERS -->
<div id="hover_1" class="modalpopup">
  <table style="border:0px;width:265px; font-size:14px;">
    <tr style="background-color:#fff;">
      <td colspan="2" style="color:#444; padding:10px; text-align:center; font-weight:bold;">CULTURA</td>
    </tr>
    <tr>
      <td colspan="2" style="color:#444;text-align:left;font-size:12px; font-style: italic; text-align: justify">Actividades vinculadas a la creación y la gestión de manifestaciones artísticas, espectáculos, museos y lugares históricos o naturales, así como a la venta de artículos relacionados.</td>
    </tr>
    <tr>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101;"><span style="color:#ffa101; font-weight:bold;">VAB</span></td>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">150,34 M€</span></td>
    </tr>
    <tr>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Empresas</span></td>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">332</span></td>
    </tr>
    <tr>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Trabajadores</span></td>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">3.289</span></td>
    </tr>
    <tr>
      <td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px;">* Periodo de referencia: 2019 (excepto VAB, 2017)</td>
    </tr>
  </table>
</div>
<div id="hover_2" class="modalpopup">
  <table style="border:0px;width:265px; font-size:14px;">
    <tr>
      <td colspan="2" style="color:#444; padding:10px; text-align:center; font-weight:bold;">ENTRETENIMIENTO</td>
    </tr>
    <tr>
      <td colspan="2" style="color:#444;text-align:left;font-size:12px; font-style: italic; text-align: justify">Actividades recreativas vinculadas a parques temáticos o de atracciones y juegos, incluidos los de azar, así como a la venta de artículos relacionados. </td>
    </tr>
    <tr>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">VAB</span></td>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">209,48 M€</span></td>
    </tr>
    <tr>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Empresas</span></td>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">424</span></td>
    </tr>
    <tr>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Trabajadores</span></td>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">4.589</span></td>
    </tr>
    <tr>
      <td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px;">* Periodo de referencia: 2019 (excepto VAB, 2017)</td>
    </tr>
  </table>
</div>
<div id="hover_3" class="modalpopup">
  <table style="border:0px;width:265px; font-size:14px;">
    <tr>
      <td colspan="2" style="color:#444; padding:10px; text-align:center; font-weight:bold;">DEPORTE</td>
    </tr>
    <tr>
      <td colspan="2" style="color:#444;text-align:left;font-size:12px; font-style: italic; text-align: justify">Actividades vinculadas a la gestión de clubes e instalaciones deportivas, la caza y el alquiler y venta de artículos relacionados.</td>
    </tr>
    <tr>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">VAB</span></td>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">316,89 M€</span></td>
    </tr>
    <tr>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Empresas</span></td>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">755</span></td>
    </tr>
    <tr>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Trabajadores</span></td>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">6.671</span></td>
    </tr>
    <tr>
      <td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px;">* Periodo de referencia: 2019 (excepto VAB, 2017)</td>
    </tr>
  </table>
</div>
<div id="hover_4" class="modalpopup">
  <table style="border:0px;width:265px; font-size:14px;">
    <tr >
      <td colspan="2" style="color:#444; padding:10px; text-align:center; font-weight:bold;">TECNOLOGÍA, <i>MARKETING</i> Y PUBLICIDAD</td>
    </tr>
    <tr>
      <td colspan="2" style="color:#444;text-align:left;font-size:12px; font-style: italic; text-align: justify">Actividades vinculadas a la programación y consultoría informática, desarrollo web, relaciones públicas y comunicación.</td>
    </tr>
    <tr>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">VAB</span></td>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">488,66 M€</span></td>
    </tr>
    <tr>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Empresas</span></td>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">760</span></td>
    </tr>
    <tr>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Trabajadores</span></td>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">7.995</span></td>
    </tr>
    <tr>
      <td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px;">* Periodo de referencia: 2019 (excepto VAB, 2017)</td>
    </tr>
  </table>
</div>
<div id="hover_5" class="modalpopup">
  <table style="border:0px;width:265px; font-size:14px;">
    <tr >
      <td colspan="2" style="color:#444; padding:10px; text-align:center; font-weight:bold;">EVENTOS E INTERMEDIACIÓN TURÍSTICA</td>
    </tr>
    <tr>
      <td colspan="2" style="color:#444;text-align:left;font-size:12px; font-style: italic; text-align: justify">Actividades vinculadas a la organización de ferias y convenciones, los servicios de reservas y los que prestan las agencias de viajes y otros operadores turísticos.</td>
    </tr>
    <tr>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">VAB</span></td>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">394,75 M€</span></td>
    </tr>
    <tr>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Empresas</span></td>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">400</span></td>
    </tr>
    <tr>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Trabajadores</span></td>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">7.392</span></td>
    </tr>
    <tr>
      <td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px;">* Periodo de referencia: 2019 (excepto VAB, 2017)</td>
    </tr>
  </table>
</div>
<div id="hover_6" class="modalpopup">
  <table style="border:0px;width:265px; font-size:14px;">
    <tr >
      <td colspan="2" style="color:#444; padding:10px; text-align:center; font-weight:bold;">DISTRIBUCIÓN Y LOGÍSTICA</td>
    </tr>
    <tr>
      <td colspan="2" style="color:#444;text-align:left;font-size:12px; font-style: italic; text-align: justify">Actividades vinculadas a la intermediación comercial y el <span style="font-style: normal">e-commerce</span>, así como al apoyo a los servicios de transporte aéreo, marítimo o terrestre de pasajeros y mercancías.</td>
    </tr>
    <tr>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">VAB</span></td>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">401,93 M€</span></td>
    </tr>
    <tr>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Empresas</span></td>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">366</span></td>
    </tr>
    <tr>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Trabajadores</span></td>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">8.111</span></td>
    </tr>
    <tr>
      <td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px;">* Periodo de referencia: 2019 (excepto VAB, 2017)</td>
    </tr>
  </table>
</div>
<div id="hover_7" class="modalpopup">
  <table style="border:0px;width:265px; font-size:14px;">
    <tr >
      <td colspan="2" style="color:#444; padding:10px; text-align:center; font-weight:bold;">ALOJAMIENTO</td>
    </tr>
    <tr>
      <td colspan="2" style="color:#444;text-align:left;font-size:12px; font-style: italic; text-align: justify">Actividades vinculadas con el alojamiento en hoteles, apartamentos, cámpings y otros establecimientos turísticos similares.</td>
    </tr>
    <tr>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">VAB</span></td>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">3.566,51 M€</span></td>
    </tr>
    <tr>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Empresas</span></td>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">2.035</span></td>
    </tr>
    <tr>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Trabajadores</span></td>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">52.498</span></td>
    </tr>
    <tr>
      <td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px;">* Periodo de referencia: 2019 (excepto VAB, 2017)</td>
    </tr>
  </table>
</div>
<div id="hover_8" class="modalpopup">
  <table style="border:0px;width:265px; font-size:14px;">
    <tr >
      <td colspan="2" style="color:#444; padding:10px; text-align:center; font-weight:bold;">RESTAURACIÓN</td>
    </tr>
    <tr>
      <td colspan="2" style="color:#444;text-align:left;font-size:12px; font-style: italic; text-align: justify">Actividades vinculadas al servicio de comidas y bebidas en restaurantes, bares, cafeterías y establecimientos similares, así como a la provisión de dichos servicios para eventos.</td>
    </tr>
    <tr>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">VAB</span></td>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">1.973,11 M€</span></td>
    </tr>
    <tr>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Empresas</span></td>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">6.414</span></td>
    </tr>
    <tr>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#ffa101; font-weight:bold;">Trabajadores</span></td>
      <td style="text-align:left;padding:5px;border-bottom:1px solid #ffa101"><span style="color:#444; font-weight:normal;text-align:right; float: right;  ">53.464</span></td>
    </tr>
    <tr>
      <td colspan="2" style="color:#444;text-align:left;padding-top:10px; font-size:10.5px;">* Periodo de referencia: 2019 (excepto VAB, 2017)</td>
    </tr>
  </table>
</div>
<!-- FI HOVERS -->
<div id="container" style="margin-top: 45px; text-align: center"> 
  
  <!-- font-size:20px;font-family:"Raleway",Helvetica,Arial, Helvetica, sans-serif; -->
  <div class="cercle">
    <svg id="Capa_1" data-name="Capa 1" xmlns="http://www.w3.org/2000/svg" viewBox="1 0 600 600">
      <defs>
        <style>
.cls-1{fill:none;stroke-width:2px;}.cls-1,.cls-2,.cls-3,.cls-4{stroke:#fff;stroke-miterlimit:10;}.cls-2{fill:#ffa101;}.cls-2,.cls-3,.cls-4{stroke-width:3px;}.cls-3{fill:#ccc;}.cls-4{fill:#444;}.cls-5{font-size:20px;fill:#fff;font-family: Inter,Arial,sans-serif;}.cls-6{letter-spacing:-0.09em;}.cls-7{letter-spacing:0em;}
</style>
      </defs>
      <line class="cls-1" x1="883.14" y1="1029.99" x2="883.14" y2="1380.99"/>
      <path class="cls-2" d="M896.53,18.55a300.83,300.83,0,0,0-182.73,182H896.53Z" transform="translate(-694.86 -0.01)"
			onmouseover="javascript:document.getElementById('hover_1').style.display='block';" 
			onmouseout="javascript:document.getElementById('hover_1').style.display='none';"/>
      <path class="cls-2" d="M1096.86,200.51V18.78a301,301,0,0,0-200.33-.23v182Z" transform="translate(-694.86 -0.01)"
			onmouseover="javascript:document.getElementById('hover_2').style.display='block';" 
			onmouseout="javascript:document.getElementById('hover_2').style.display='none';"/>
      <rect class="cls-3" x="201.67" y="199.5" width="200.33" height="201"
			onmouseover="javascript:document.getElementById('hover_5').style.display='block';" 
			onmouseout="javascript:document.getElementById('hover_5').style.display='none';"/>
      <path class="cls-2" d="M1278.91,200.51A300.84,300.84,0,0,0,1096.86,18.78V200.51Z" transform="translate(-694.86 -0.01)"
			onmouseover="javascript:document.getElementById('hover_3').style.display='block';" 
			onmouseout="javascript:document.getElementById('hover_3').style.display='none';"/>
      <path class="cls-3" d="M896.53,199.51H713.8a301.15,301.15,0,0,0-.35,201H896.53Z" transform="translate(-694.86 -0.01)"
			onmouseover="javascript:document.getElementById('hover_4').style.display='block';" 
			onmouseout="javascript:document.getElementById('hover_4').style.display='none';"/>
      <path class="cls-3" d="M1278.91,199.51H1096.86v201h182.4a301,301,0,0,0-.35-201Z" transform="translate(-694.86 -0.01)"
			onmouseover="javascript:document.getElementById('hover_6').style.display='block';" 
			onmouseout="javascript:document.getElementById('hover_6').style.display='none';"/>
      <path class="cls-4" d="M1096.61,399.68v-.5H995.86v200h.75v0c130.4-.22,241.27-83.63,282.41-200H1096.61Z" transform="translate(-694.86 -0.01)"
			onmouseover="javascript:document.getElementById('hover_8').style.display='block';" 
			onmouseout="javascript:document.getElementById('hover_8').style.display='none';"/>
      <path class="cls-4" d="M896.28,399.18v0H713.21c41.15,116.44,152.14,199.89,282.65,200v-200Z" transform="translate(-694.86 -0.01)"
			onmouseover="javascript:document.getElementById('hover_7').style.display='block';" 
			onmouseout="javascript:document.getElementById('hover_7').style.display='none';"/>
      <text class="cls-5" transform="translate(105.51 135.24)"
			onmouseover="javascript:document.getElementById('hover_1').style.display='block';" 
			onmouseout="javascript:document.getElementById('hover_1').style.display='none';">Cultura</text>
      <text class="cls-5" transform="translate(231.03 133.13)"
			onmouseover="javascript:document.getElementById('hover_2').style.display='block';" 
			onmouseout="javascript:document.getElementById('hover_2').style.display='none';">Entretenimiento</text>
      <text class="cls-5" transform="translate(429.72 133.13)"
			onmouseover="javascript:document.getElementById('hover_3').style.display='block';" 
			onmouseout="javascript:document.getElementById('hover_3').style.display='none';">Deporte</text>
      <text class="cls-5" transform="translate(49.61 280.51)"
			onmouseover="javascript:document.getElementById('hover_4').style.display='block';" 
			onmouseout="javascript:document.getElementById('hover_4').style.display='none';">
        <tspan class="cls-6">T
          <tspan class="cls-7" x="9.39" y="0">ecnología,</tspan>
        </tspan>
        <tspan x="-0.57" y="25"><tspan style="font-style: italic">marketing</tspan> y</tspan>
        <tspan x="4.87" y="50">publicidad</tspan>
      </text>
      <text class="cls-5" transform="translate(255.38 280.51)"
			onmouseover="javascript:document.getElementById('hover_5').style.display='block';" 
			onmouseout="javascript:document.getElementById('hover_5').style.display='none';">Eventos e
        <tspan x="-21" y="25">intermediación</tspan>
        <tspan x="10.62" y="50">turística</tspan>
      </text>
      <text class="cls-5" transform="translate(448.43 293.51)"
			onmouseover="javascript:document.getElementById('hover_6').style.display='block';" 
			onmouseout="javascript:document.getElementById('hover_6').style.display='none';">Distribución
        <tspan x="8.58" y="25">y logística</tspan>
      </text>
      <text class="cls-5" transform="translate(148.27 496.41)"
			onmouseover="javascript:document.getElementById('hover_7').style.display='block';" 
			onmouseout="javascript:document.getElementById('hover_7').style.display='none';">Alojamiento</text>
      <text class="cls-5" transform="translate(340.83 495.41)"
			onmouseover="javascript:document.getElementById('hover_8').style.display='block';" 
			onmouseout="javascript:document.getElementById('hover_8').style.display='none';">Restauración</text>
    </svg>
  </div>
  <!--<div class="cercle2" onmouseover="javascript:document.getElementById('hover_1').style.display='block';" onmouseout="javascript:document.getElementById('hover_1').style.display='none';">			</div>
			<div class="cercle3" onmouseover="javascript:document.getElementById('hover_2').style.display='block';" onmouseout="javascript:document.getElementById('hover_2').style.display='none';"></div>--> 
  
</div>
<div id="nytg-colorKey" style="margin-top: -365px;">
  <ul class="nytg-colorSwatches">
    <li class="change-increase4 " style="border-radius:50%; width: 16px; height: 16px; border: 1px solid #444"></li>
    <span style="font-size: 14px;">&nbsp;&nbsp;&nbsp;Industrias experiencia</span>
    <p style="font-size: 5px;"> </p>
    <span style="font-size: 14px; font-weight: bold; margin-left: 16px;">&nbsp;&nbsp;&nbsp;&nbsp;7.501,68 M€ VAB</span>
    <p style="font-size: 5px;"> </p>
    <span style="font-size: 14px; font-weight: bold; margin-left: 16px;">&nbsp;&nbsp;&nbsp;&nbsp;11.486 empresas</span>
    <p style="font-size: 5px;"> </p>
    <span style="font-size: 14px; font-weight: bold; margin-left: 16px;">&nbsp;&nbsp;&nbsp;&nbsp;144.008 trabajadores</span>
  </ul>
  <div style="margin-top: 406px;">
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
    <br>
    <br>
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
  <div class="g-buttons"> <br/>
    <br/>
    <br/>
    <button style="width: 180px;height: 50px;font-size: 13px;border-top-left-radius: 75px;border-bottom-left-radius: 75px;vertical-align: middle;background-color: #fff;border: 1px solid #444;padding-left: 2px;margin-left: 30px; cursor: pointer;outline: none;" onClick="javascript:document.location.href='presencia_es.php'">
    <div style="width: 45px;height: 45px;border-radius:50%;text-align:center;background-color:#ccc;color:#fff;display: table-cell;vertical-align: middle;margin-left: -5px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px;">1</div>
    <div style="margin-top: -30px;float:left;margin-left: 70px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px;">Presencia</div>
    </button>
    <button style="width: 180px;height: 50px;font-size: 13px;border-top-left-radius: 75px;border-bottom-left-radius: 75px;vertical-align: middle;background-color: #fff;border: 1px solid #444;padding-left: 2px;margin-left: 30px; cursor: pointer;outline: none;" onClick="javascript:document.location.href='huella_es.php'">
    <div style="width: 45px;height: 45px;border-radius:50%;text-align:center;background-color:#ccc;color:#fff;display: table-cell;vertical-align: middle;margin-left: -5px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px;">2</div>
    <div style="margin-top: -30px;float:left;margin-left: 55px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px; letter-spacing: -0.1">Huella territorial</div>
    </button>
    <button style="width: 180px;height: 50px;font-size: 13px;border-top-left-radius: 75px;border-bottom-left-radius: 75px;vertical-align: middle;background-color: #fff;border: 1px solid #444;padding-left: 2px;margin-left: 30px; cursor: pointer;outline: none;" onClick="javascript:document.location.href='performance_es.php'">
    <div style="width: 45px;height: 45px;border-radius:50%;text-align:center;background-color:#ccc;color:#fff;display: table-cell;vertical-align: middle;margin-left: -5px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px;">3</div>
    <div style="margin-top: -30px;float:left;margin-left: 70px;font-family: 'Raleway',Arial, Helvetica, sans-serif;font-size: 14px;">Performance</div>
    </button>
  </div>
</center>
</br>

<p>

</p>
</body>
</html>