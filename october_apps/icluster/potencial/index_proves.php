<?php
require_once('../../../config_impulsa/config_recursos.php');
error_reporting(0);
		$factor=null;
		$ord_cluster=(empty($_GET['ord_cluster']) ? null : $_GET['ord_cluster']);
		$id_cluster=null;
		$any = '2021';
		if(empty($_GET['factor'])){
			$factor=0;
		}else{
			$factor=$_GET['factor'];
		}
		
		if(empty($_GET['id_cluster'])){
			$id_cluster=0;
		}else{
			$id_cluster=$_GET['id_cluster'];
		}
		
		//echo $id_cluster;
		
		
		if($factor==1){
			$nom_factor = 'Masa cr&iacute;tica y capacidad de resiliencia';
			$text_explicacio = 'relacionado con la aglomeraci&oacute;n de actividad econ&oacute;mica, empleo y tejido empresarial y con la resistencia mostrada en las fases bajistas del ciclo.';
		}else if($factor==2){
			$nom_factor = 'Estructura y ciclo de vida';
			$text_explicacio = 'relacionado con el tamaño medio y la demograf&iacute;a del tejido empresarial, el emprendimiento y las fuentes de capital (local/extranjero).';
		}else if($factor==3){
			$nom_factor = 'Fundamentos productivos';
			$text_explicacio = 'relacionado con el grado de capitalizaci&oacute;n e intensidad en trabajo, el uso de factores productivos avanzados (tecnolog&iacute;a, capital humano cualificado), la productividad y los costes asociados (laborales y financieros).';
		}else if($factor==4){
			$nom_factor = 'Estrategia empresarial';
			$text_explicacio = 'relacionado con los fundamentos de la rentabilidad econ&oacute;mica, los determinantes del equilibrio financiero y la capacidad de reinversi&oacute;n.';
		}else if($factor==5){
			$nom_factor = 'Orientaci&oacute;n exterior';
			$text_explicacio = 'relacionado con la intensidad de la demanda externa, la inversión en el extranjero y la participaci&oacute;n en los flujos de intercambio comerciales internacionales.';
		}
		
		$cluster=(empty($_GET['cluster']) ? 0 : $_GET['cluster']);	
		
		if(empty($ord_cluster)){
			$ord_cluster=0;
		}else if($ord_cluster==1){
			$valor_ord_cluster='rank_men';
		}else if($ord_cluster==2){
			$valor_ord_cluster ='rank_men_rell';
		}else if($ord_cluster==3){
			$valor_ord_cluster ='rank_men_din';
		}
	
    /*$conexion = mysql_connect(DB_HOST, DB_USER, DB_PASSWORD);
    mysql_select_db(DB_DATABASE);*/
	
	function eliminar_accents($string) { 
	return str_replace( array('á','à','é','è','í','ï','ó','ò','ú','ü'), array('a','a','e','e','i','i','o','o','u','u'), $string); 
	}
	
	function cambiar_accents($string) { 
		return str_replace( array('&aacute;','&eacute;','&iacute;','&oacute;','&uacute;','&agrave;','&egrave;','&igrave;','&ograve;','&ugrave;','&iuml;','&uuml;','&Aacute;','&Eacute;','&Iacute;','&Oacute;','&Uacute;','&Aacute;','&Egrave;','&Igrave;','&Ograve;','&Ugrave;','&Iuml;','&Uuml;','&Ccedil;','&ccedil;','&Ntilde;','&ntilde;'), array('á','é','í','ó','ú','à','è','ì','ò','ù','ï','ü','Á','É','Í','Ó','Ú','À','È','Ì','Ò','Ù','Ï','Ü','Ç','ç','Ñ','ñ'), $string); 
	}
	
if($ord_cluster ==0){
$seleccio_clusters = $mysqli->query('SELECT * FROM taula_potencial_clusters_'.$any.' WHERE present=1 ORDER BY rank DESC, nom_cast DESC');

}else{

	$seleccio_clusters = $mysqli->query('SELECT * FROM taula_potencial_clusters_'.$any.' WHERE present=1 ORDER BY '.$valor_ord_cluster.' DESC, nom_cast DESC');
}
//$seleccio_clusters = $mysqli->query('SELECT DISTINCT(c.id_cluster) as id_cluster, c.nom_cast as nom_cast FROM taula_potencial_clusters_activitats_'.$any.' ca, taula_potencial_clusters_'.$any.' c, taula_potencial_activitats_'.$any.' a WHERE ca.id_cluster=c.id_cluster AND ca.id_activitat=a.id_activitat ORDER BY c.rank DESC ,ca.rellevant ASC, c.nom_cast DESC');

$array_clusters = array();

while($row_clusters = mysqli_fetch_assoc($seleccio_clusters)){
  $array_clusters[] = $row_clusters;
  
}

$seleccio_ativitats = $mysqli->query('SELECT * FROM taula_potencial_activitats_'.$any.' WHERE present=1');

$array_activitats = array();

while($row_activitats = mysqli_fetch_assoc($seleccio_ativitats)){
  $array_activitats[] = $row_activitats;
  
}

//$seleccio_ativitats_cluster = $mysqli->query('SELECT * FROM taula_potencial_clusters_activitats_'.$any.' tca INNER JOIN taula_potencial_activitats_'.$any.' ta ON tca.id_activitat = ta.id_activitat INNER JOIN taula_potencial_clusters_'.$any.' tc ON tc.id_cluster = tca.id_cluster');
$seleccio_ativitats_cluster = $mysqli->query('SELECT * FROM taula_potencial_clusters_activitats_'.$any.'');


$array_activitats_cluster = array();

while($row_activitats_cluster = mysqli_fetch_assoc($seleccio_ativitats_cluster)){
  $array_activitats_cluster[] = $row_activitats_cluster;
  
}

/*print_r($array_clusters);
print_r($array_activitats);*/

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "//www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="//www.w3.org/1999/xhtml">
<head>
<meta https-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
<!--<meta https-equiv="Content-Type" content="text/html; charset=UTF-8" />-->
<title>i|cl&uacute;sters - Potencial impulsor</title>
<link href='//fonts.googleapis.com/css?family=Raleway:100normal,100italic,200normal,200italic,300normal,300italic,400normal,400italic,500normal,500italic,600normal,600italic,700normal,700italic,800normal,800italic,900normal,900italic|Open+Sans:400normal|Lato:400normal|Roboto:400normal|Oswald:400normal|Droid+Sans:400normal|Droid+Serif:400normal|Lobster:400normal|PT+Sans:400normal|Ubuntu:400normal|Playfair+Display:400normal&subset=all' rel='stylesheet' type='text/css'>
<script src="//code.jquery.com/jquery-1.10.2.js"></script>
<script src="//code.jquery.com/ui/1.11.2/jquery-ui.js"></script>
<script src="//maxcdn.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>
<script src="//code.highcharts.com/highcharts.js"></script>
<script src="//code.highcharts.com/modules/heatmap.js"></script>
<script src="js/highslide-full.min.js"></script>
<!--<script src="//www.highcharts.com/samples/static/highslide.config.js" charset="utf-8"></script>-->
	<script src="js/highslide.config.js" charset="utf-8"></script>
<link rel="stylesheet" type="text/css" href="js/highslide.css" />
<script type="text/javascript">
    hs.showCredits = false;
</script>
<!-- Additional files for the Highslide popup effect -->
<!--<script src="js/highslide-full.min.js"></script>
<script src="js/highslide.config.js" charset="utf-8"></script>
<link rel="stylesheet" type="text/css" href="js/highslide.css" />-->
<style type="text/css">
body {
  font-size: 13px;
  font-family:"Raleway",Helvetica,Arial, Helvetica, sans-serif;
}
	a{
		text-decoration: none;
	}
	a:hover{
		text-decoration-line: underline;
	}
		
.frame {
  height: 20px;
  line-height: 12px;
  overflow: hidden;
  z-index:100;
}

.frame ul {
  list-style: none;
  margin: 0;
  padding: 0;
  height: 100%;
}

.frame ul li {
  float: left;
  width: 50px;
  height: 15px;
  margin: 0 2px 0 0;
  padding-top: 10px;
  background: #333;
  color: #ddd;
  text-align: center;
  cursor: pointer;
}

.frame_2 {
  height: 20px;
  line-height: 12px;
  overflow: hidden;
  z-index:100;
  font-size:14px;
}

.frame_2 ul {
  list-style: none;
  margin: 0;
  padding: 0;
  height: 100%;
}

.frame_2 ul li {
  float: left;
  width: 50px;
  height: 15px;
  margin: 0 2px 0 0;
  padding-top: 5px;
  color: #6e6e70;
  text-align: center;
  cursor: pointer;
}
.highslide-header{
	display:none;
}
.highslide-container div {
    font-family: 'Raleway',Arial, Helvetica, sans-serif;
    font-size: 13px;
}
.highslide-footer .highslide-resize {
display:none;
}
.highcharts-tooltip-box {
  fill: white;
  stroke: #cccccc;
  stroke-width: 1;
  stroke-dasharray: 4;
  font-size: 13px;
}

rect{ rx:5; ry:5;  }
.highslide-container table{
display:none;
}

.wrap{
    overflow:hidden;
    width:100%;
    display: table;
    border-collapse: collapse;
}

.row {
    display: table-row;
}
.left{
    width: 55%;
    display: table-cell;
	color:#ffa101;
	padding:5px;
}


.right{
    width: 15%;
    display: table-cell;
	text-align:center;
	padding:5px;     
}
.highslide-html{
border:1px dashed #cccccc;
padding-left:5px;
padding-right:5px;
height:490px;
}
#highslide-wrapper-0{
height:490px;
}
.highslide-footer{
display:none;
}
.highcharts-legend-title {
font-weight:lighter
}
select #enterprisebox {
    font-family: 'Raleway',Arial, Helvetica, sans-serif;
}
b {
    font-weight: 600;
}
<?php
for($i=0;$i<6;$i++){
	if($i==$factor){
		echo '#factor_'.$i.'{

		  }';
	}else{
	echo '#factor_'.$i.'{
			display:none;
		  }';
	}
}
?>

</style>

</head>

<body>
<div style="position:absolute; left:10px; top:9px; color:#ffa101; z-index:1;"> Visualizaci&oacute;n: </div>
<div style="position:absolute; left:90px; color:#ffffff; z-index:1">

<form>
<input type="radio" name="radio" id="global" value="0" <?php if($factor=="0" || empty($factor)){echo "checked";}?>><div style="position:absolute; left: 20px; top:2px">Global</div>
<input type="radio" name="radio" id="factors" style="margin-left:85px;" value="factors" <?php if($factor!="0"){echo "checked";}?>><div style="position:absolute; left: 125px; top:2px; width:200px">Por factor impulsor</div>
</form>
</div>
<div style="position:absolute; left:335px; color:#ffffff; z-index:1">
<form id="form1" name="form1" style="margin:0px; width:300px; <?php if($factor=="0"){echo "display:none;";}?> font-family:'Raleway',Arial, Helvetica, sans-serif;">
    <select id="enterprisebox" onChange="javascript:valueselect(this)" style="width:295px; font-family:''Raleway',Arial, Helvetica, sans-serif;">
        <option id="0" disabled selected="selected">Selecciona uno</option>
        <option id="1" value="1" <?php if($factor=="1"){echo "selected";} ?>>Masa cr&iacute;tica y capacidad de resiliencia</option>
        <option id="2" value="2" <?php if($factor=="2"){echo "selected";} ?>>Estructura y ciclo de vida</option>
        <option id="3" value="3" <?php if($factor=="3"){echo "selected";} ?>>Fundamentos productivos</option>
        <option id="4" value="4" <?php if($factor=="4"){echo "selected";} ?>>Estrategia empresarial</option>
        <option id="5" value="5" <?php if($factor=="5"){echo "selected";} ?>>Orientaci&oacute;n exterior</option>
	</select>
</form>
</div>
<div id="llegenda_form_2" style="position:absolute; left:660px; top:10px; color:#ffa101; z-index:1; <?php if($factor!="0"){echo "display:none";}?>"> Ordenaci&oacute;n de los cl&uacute;steres: </div>
<div style="position:absolute; left:835px; color:#ffffff; z-index:1"> 
<form id="form2" name="form2" style="margin:0px; width:300px; <?php if($factor!="0"){echo "display:none;";}?> font-family:'Raleway',Arial, Helvetica, sans-serif;">
    <select id="enterprisebox" onChange="javascript:valueselect_cluster(this)" style="width:295px; font-family:'Raleway',Arial, Helvetica, sans-serif;">
        <option id="0" value="0" <?php if($ord_cluster=="0"){echo "selected";} ?>>Por n&uacute;mero de actividades relacionadas</option>
        <option id="1" value="1" <?php if($ord_cluster=="1"){echo "selected";} ?>>Por n&uacute;mero de menciones totales</option>
        <option id="2" value="2" <?php if($ord_cluster=="2"){echo "selected";} ?>>Por car&aacute;cter relevante</option>
		<option id="3" value="3" <?php if($ord_cluster=="3"){echo "selected";} ?>>Por car&aacute;cter din&aacute;mico</option>
       
	</select>
</form>
</div>

<div style="height:35px; width:1140px; background-color:#444444; position:absolute; top:0px; left:0px"></div>
<div style="height:35px; width:1140px;"></div>

<?php
$clusters = count($array_clusters);
$activitats = count($array_activitats);
$sectors = array();
$llarg_a =0; $llarg_i =0; $llarg_s =0; $total =0; $sect=0;

$valor_quadre =13.60;
for($j=0;$j<$activitats;$j++){
	if($array_activitats[$j]['sector'] =='a'){
		$llarg_a++;
		$total++;
	}else if($array_activitats[$j]['sector'] =='i'){
		$llarg_i++;
		$total++;
	}else if($array_activitats[$j]['sector'] =='s'){
		$llarg_s++;
		$total++;
	}
	if($j==0) { $sectors[$sect] = "a"; $sect++; }
	if( $j>0 && ($array_activitats[$j]['sector'] != $array_activitats[$j-1]['sector'])){
		$sectors[$sect] = $array_activitats[$j]['sector'];
		$sect++;
	}
	
	
}

?>
<div style=" position:absolute; top:43px; padding-bottom:5px; left:5px; text-align:center; font-size:12px; width:277px;"><b>Cartera<br />de cl&uacute;steres</b></div>
<div style=" position:absolute; top:74px; left:5px; text-align:center; font-size:12px; width:277px; border-top:1px solid #ccc; border-left:1px solid #ccc; border-right:1px solid #ccc; height:5px"></div>
<div style=" position:absolute; top:43px; left:287px; text-align:center; font-size:12px">Actividades<br />primarias</div>
<div style="width:1140px; height:850px">
<table style="width:<?php echo ($total*$valor_quadre).'px';?>; margin-left:289px; font-size:12px" cellpadding="0" cellspacing="0">
    <tr>
    	<?php
		for($j=0;$j<count($sectors);$j++){
			echo '<td style="width:'.$llarg_a*$valor_quadre.'px; text-align:center; padding-bottom:5px">';
			if($sectors[$j]=='a'){
				//echo '<span id="titol_agricultura">Act.<br />Agric.</span>';
			}else if($sectors[$j]=='i'){
				echo '<span id="titol_industria">Actividades <br />de la industria y la construcci&oacute;n</span>';
			}else if($sectors[$j]=='s'){
				echo '<span id="titol_servicios">Actividades <br />de los servicios</span>';
			}
			echo '</td>';
		}
		?> 
    </tr>
    <tr>
    	<?php
		for($j=0;$j<count($sectors);$j++){
			if($sectors[$j]=='a'){
				echo '<td style="width:'.$llarg_a*$valor_quadre.'px; height:5px; border:1px solid #ccc; border-bottom:0px; text-align:center;"></td>';
			}else if($sectors[$j]=='i'){
				echo '<td style="width:'.$llarg_i*$valor_quadre.'px; height:5px; border:1px solid #ccc; border-bottom:0px; text-align:center;"></td>';
			}else if($sectors[$j]=='s'){
				echo '<td style="width:'.$llarg_s*$valor_quadre.'px; height:5px; border:1px solid #ccc; border-bottom:0px; text-align:center;"></td>';
			}
			
		}
		?>
    </tr>
</table>
<div id="grafic_cluster" style="width:100%; height:800px; margin-top:-35px"></div>

<?php if($factor!=0){ ?>
<div id="explicacio" style="width:540px; height:800px; margin-top:-35px; position:absolute; left:600px; top:796px; font-size:12px; line-height:14px; display:none"><?php echo '<b>'.str_replace('&bull; ','',$nom_factor).'</b>:<div style=" height:7px"></div><span style=" color:#444444">'.$text_explicacio.'</span>'; ?></div>
<?php } ?>
<script type="text/javascript">
<?php


?>

Highcharts.setOptions({
    lang: {
        decimalPoint: ',',
        thousandsSep: '.',
		numericSymbols: null, //otherwise by default ['k', 'M', 'G', 'T', 'P', 'E'],
		resetZoom: "Mostrar original",
		resetZoomTitle: "Mostrar zoom escala 1:1"

    }
});

Highcharts.createElement('link', {
	href: 'https://fonts.googleapis.com/css?family=Raleway',
	rel: 'stylesheet',
	type: 'text/css'
}, null, document.getElementsByTagName('head')[0]);

Highcharts.theme = {

	colors: ["#f45b5b", "#8085e9", "#8d4654", "#7798BF", "#aaeeee", "#ff0066", "#eeaaee",
		"#55BF3B", "#DF5353", "#7798BF", "#aaeeee"],
	chart: {
		backgroundColor: null,
		style: {
			fontFamily: "Raleway"
		}
	},
	title: {
		style: {
			color: '#444',
			fontSize: '14px',
            fontFamily: 'Raleway',
			fontWeight: 'bold'
		}
	},
	subtitle: {
		style: {
			color: 'black'
		}
	},
	tooltip: {
		borderWidth: 0,
		shadow: false,
		fontFamily: 'Raleway',
		backgroundColor: '#ededed'
	},
	legend: {
		itemStyle: {
			fontWeight: 'normal',
			layout:'vertical',
			fontSize: '12px',
			marginTop:160,
			floating: true,
            draggable: true,
            zIndex: 20,
            
		}
	},
	navigation: {
		buttonOptions: {
			theme: {
				'stroke-width': 0,
				fill: '#fff',
				r: 5,
				states: {
					hover: {
						fill: '#ffa101'
					},
					select: {
						fill: '#ffa101'
					}
				}
			}
		}
	},
	exporting: {
            buttons: {
                contextButton: {
                    zIndex:1000,
                    align: 'right'
                }
            }
        },
	xAxis: {
		labels: {
			style: {
				color: '#6e6e70'
			}
		}
	},
	yAxis: {
		labels: {
			style: {
				color: '#6e6e70'
			}
		}
	},
	plotOptions: {
		series: {
			shadow: false
			
		},
		candlestick: {
			lineColor: '#404048'
		},
		map: {
			shadow: false
		}
	},

	// Highstock specific
	navigator: {
		xAxis: {
			gridLineColor: '#D0D0D8'
		}
	},
	rangeSelector: {
		buttonTheme: {
			fill: 'white',
			stroke: '#C0C0C8',
			'stroke-width': 1,
			states: {
				select: {
					fill: '#D0D0D8'
				}
			}
		}
	},
	scrollbar: {
		trackBorderColor: '#C0C0C8'
	},

	// General
	background2: '#E0E0E8'

};

// Apply the theme
Highcharts.setOptions(Highcharts.theme);


$(function () {
	
	var colors_mapa = ['#444444','#cccccc','#ffdea1','#ffa101','#ff6c00'];

    var chart_cluster = new Highcharts.Chart({
            chart: {
			renderTo: 'grafic_cluster',
            type: 'heatmap',
            marginTop: 40,
            marginBottom: 100,
            plotBorderWidth: 0
        },
		credits: {
            text: 'impulsabalears.org',
            href: '//www.impulsabalears.org',
			enabled:false
        },

        title: {
            text: ''
        },

        xAxis: {
            //categories: [<?php $activitats_clu ='';for($i=0;$i<$activitats;$i++){ $activitats_clu .= "'".cambiar_accents($array_activitats[$i]['nom_cast']).'-'.$array_activitats[$i]['id_activitat']."',"; } echo  substr($activitats_clu,0,-1);?>],
			categories: [<?php $activitats_clu ='';for($i=0;$i<$activitats;$i++){ $activitats_clu .= "'".($i+1)."',"; } echo  substr($activitats_clu,0,-1);?>],
			gridLineWidth: 0,
            minorGridLineWidth: 0,
			tickLength: 0,
            lineColor: 'transparent',
			title: null,
			labels:{
			    rotation:0,
				align: 'top',
			    y:-770,
				x:-5
			},
        },

        yAxis: {
			gridLineColor: 'transparent',
			gridLineWidth: 0,
			labels: {
                style: {
                    fontSize:'10.5px'
                },
				formatter: function() {
					var str = this.value;
					if(str.includes(" (<?php echo $id_cluster?>)")){
						return '<span style="fill:#ffa101; font-weight:bold">' + str.replace(/\((.+?)\)/g, "") + '</span>';
					}else{
						return str.replace(/\((.+?)\)/g, "");
					}
					
				}
            },
			fontSize:'12px',
            minorGridLineWidth: 0,
            lineColor: 'transparent',
            categories: [<?php $categories_clu ='';for($j=0;$j<$clusters;$j++){ $categories_clu .= "'".cambiar_accents($array_clusters[$j]['nom_cast'].' ('.$array_clusters[$j]['id_cluster'].')')."',"; } echo substr($categories_clu,0,-1); ?>],
			//categories: [<?php $categories_clu ='';for($j=0;$j<$clusters;$j++){ $categories_clu .= "'C".($j+1)."',"; } echo substr($categories_clu,0,-1); ?>],
			title: null,
        },
		<?php if($factor==0){?>
        colors : ['#444444','#cccccc','#ffdea1','#ffa101','#ff6c00'],
			colorAxis : {
				dataClassColor : 'category',
				dataClasses : [{
						to : 1,
						name: 'Ninguna'
								}, {
									from : 1,
									to : 2,
						name: 'Una'
								}, {
									from : 2,
									to : 3,
						name: 'Dos'
								}, {
									from : 3,
									to : 4,
						name: 'Tres'
								}, {
									from : 4,
						name: 'Más de tres'
								}
					]	
			},
		<?php }else{ ?>
		colors : ['#444444','#ffdea1','#ffa101'],
			colorAxis : {
				dataClassColor : 'category',
				dataClasses : [{
						to : 1,
            name: 'Ninguna'
					}, {
						from : 1,
						to : 2,
			name: 'Una'
					}, {
						from : 2,
						to : 3,
            name: 'Dos'
					}
				]
			},
		<?php } ?>
		 plotOptions: {
                series: {
                    cursor: 'pointer',
                    point: {
                        events: {
                            click: function (e) {
								if(!e.point.noTooltip) {
								var color_text;
								var activitat_economica = e.point.activ_econ.toFixed(1).toString().replace('.',',');
								var nombre_cluster_final = '';
								//alert(e.point.nombre_cluster);
								if(e.point.nombre_cluster == '0.0'){
									nombre_cluster_final = '< 0,1';
								}else{
									nombre_cluster_final = e.point.nombre_cluster.toFixed(1).toString().replace('.',',');
								}
								
								var nombre_segments = e.point.nombre_segment.toString().replace('.',',');
									var fac1_rell=e.point.fac1_rell; var fac2_rell=e.point.fac2_rell; var fac3_rell=e.point.fac3_rell; var fac4_rell=e.point.fac4_rell; var fac5_rell=e.point.fac5_rell; var fac1_din=e.point.fac1_din; var fac2_din=e.point.fac2_din; var fac3_din=e.point.fac3_din; var fac4_din=e.point.fac4_din; var fac5_din=e.point.fac5_din;
									var fac1_total =fac1_rell+fac1_din; var fac2_total =fac2_rell+fac2_din; var fac3_total =fac3_rell+fac3_din; var fac4_total =fac4_rell+fac4_din; var fac5_total =fac5_rell+fac5_din;
									var total_factors=fac1_total+fac2_total+fac3_total+fac4_total+fac5_total;
									if(fac1_rell!=0){
										fac1_rell = '<img src="/infografies/clusters_2021/potencial/img/i_impulsa.png" style="width:20px;">';
									}else{
										fac1_rell = '<img src="/infografies/clusters_2021/potencial/img/guio_gris.png" style="width:20px;">';
									}
									if(fac2_rell!=0){
										fac2_rell = '<img src="/infografies/clusters_2021/potencial/img/i_impulsa.png" style="width:20px;">';
									}else{
										fac2_rell = '<img src="/infografies/clusters_2021/potencial/img/guio_gris.png" style="width:20px;">';
									}
									if(fac3_rell!=0){
										fac3_rell = '<img src="/infografies/clusters_2021/potencial/img/i_impulsa.png" style="width:20px;">';
									}else{
										fac3_rell = '<img src="/infografies/clusters_2021/potencial/img/guio_gris.png" style="width:20px;">';
									}
									if(fac4_rell!=0){
										fac4_rell = '<img src="/infografies/clusters_2021/potencial/img/i_impulsa.png" style="width:20px;">';
									}else{
										fac4_rell = '<img src="/infografies/clusters_2021/potencial/img/guio_gris.png" style="width:20px;">';
									}
									if(fac5_rell!=0){
										fac5_rell = '<img src="/infografies/clusters_2021/potencial/img/i_impulsa.png" style="width:20px;">';
									}else{
										fac5_rell = '<img src="/infografies/clusters_2021/potencial/img/guio_gris.png" style="width:20px;">';
									}
									if(fac1_din!=0){
										fac1_din = '<img src="/infografies/clusters_2021/potencial/img/i_impulsa.png" style="width:20px;">';
									}else{
										fac1_din = '<img src="/infografies/clusters_2021/potencial/img/guio_gris.png" style="width:20px;">';
									}
									if(fac2_din!=0){
										fac2_din = '<img src="/infografies/clusters_2021/potencial/img/i_impulsa.png" style="width:20px;">';
									}else{
										fac2_din = '<img src="/infografies/clusters_2021/potencial/img/guio_gris.png" style="width:20px;">';
									}
									if(fac3_din!=0){
										fac3_din = '<img src="/infografies/clusters_2021/potencial/img/i_impulsa.png" style="width:20px;">';
									}else{
										fac3_din = '<img src="/infografies/clusters_2021/potencial/img/guio_gris.png" style="width:20px;">';
									}
									if(fac4_din!=0){
										fac4_din = '<img src="/infografies/clusters_2021/potencial/img/i_impulsa.png" style="width:20px;">';
									}else{
										fac4_din = '<img src="/infografies/clusters_2021/potencial/img/guio_gris.png" style="width:20px;">';
									}
									if(fac5_din!=0){
										fac5_din = '<img src="/infografies/clusters_2021/potencial/img/i_impulsa.png" style="width:20px;">';
									}else{
										fac5_din = '<img src="/infografies/clusters_2021/potencial/img/guio_gris.png" style="width:20px;">';
									}
									var total_1='';
									for (i = 0; i < fac1_total; i++) { 
										total_1 += '<img src="/infografies/clusters_2021/potencial/img/i_impulsa.png" style="width:20px;">';
									}
									if(total_1==0){
										total_1 = '<img src="/infografies/clusters_2021/potencial/img/guio_gris.png" style="width:20px;">';
									}
									var total_2='';
									for (i = 0; i < fac2_total; i++) { 
										total_2 += '<img src="/infografies/clusters_2021/potencial/img/i_impulsa.png" style="width:20px;">';
									}
									if(total_2==0){
										total_2 = '<img src="/infografies/clusters_2021/potencial/img/guio_gris.png" style="width:20px;">';
									}
									var total_3='';
									for (i = 0; i < fac3_total; i++) { 
										total_3 += '<img src="/infografies/clusters_2021/potencial/img/i_impulsa.png" style="width:20px;">';
									}
									if(total_3==0){
										total_3 = '<img src="/infografies/clusters_2021/potencial/img/guio_gris.png" style="width:20px;">';
									}
									var total_4='';
									for (i = 0; i < fac4_total; i++) { 
										total_4 += '<img src="/infografies/clusters_2021/potencial/img/i_impulsa.png" style="width:20px;">';
									}
									if(total_4==0){
										total_4 = '<img src="/infografies/clusters_2021/potencial/img/guio_gris.png" style="width:20px;">';
									}
									var total_5='';
									for (i = 0; i < fac5_total; i++) { 
										total_5 += '<img src="/infografies/clusters_2021/potencial/img/i_impulsa.png" style="width:20px;">';
									}
									if(total_5==0){
										total_5 = '<img src="/infografies/clusters_2021/potencial/img/guio_gris.png" style="width:20px;">';
									}
									if(e.point.color == '#ffdea1'){color_text = '#444444';}else{color_text = '#ffffff';}
									//var left = Math.round(screen.width/2);
    								//var top = Math.round(screen.height/3);
									<?php if($factor==0){ ?>
									if(e.point.ie==0){
										var contingut = '<span onclick="return hs.close(this)" style=" cursor:pointer; float:right; color:#ffffff; margin:2px;margin-top: 4px; margin-right: 8px;"><b>X</b></span><div style=" background:#444444; color:#ffffff; padding:5px; with:100%">Clúster: <b>' + e.point.nom_cluster + '</b></div><div style=" background:'+e.point.color+'; color:'+color_text+'; padding:5px;margin-top:1px; with:100%">Actividad económica: <b>' + e.point.activitat_economica + '</b></div><div style=" background:#ffffff; color:#ffa101; padding:5px; with:100%"><b>Segmentos productivos relacionados</b></div><div style=" background:#ffffff; color:#ffa101; padding:5px; with:100%">Número<span style="float:right; color:#444444">' + nombre_segments + '</span></div><div style=" background:#ffffff; color:#ffa101; padding:5px; with:100%">% Actividad económica<span style="float:right; color:#444444">' + activitat_economica + '%</span></div><div style=" background:#ffffff; color:#ffa101; padding:5px; with:100%">% Clúster:<span style="float:right; color:#444444">' + nombre_cluster_final + '%</span></div><div style=" background:#ffa101; color:#ffffff; padding:5px; with:100%">Potencial impulsor (menciones especiales obtenidas)</div><div style=" background:#ffffff; color:#ffa101; padding:5px; with:100%"><div class="wrap"><div class="row"><div class="left"></div><div class="right">Carácter relevante</div><div class="right">Carácter dinámico</div><div class="right">Total menciones</div></div></div></div><div class="wrap"><div class="row" style="border-top:1px dashed #ffa101;"><div class="left">Masa crítica y capacidad de resiliencia</div><div class="right">'+fac1_rell+'</div><div class="right">'+fac1_din+'</div><div class="right">'+total_1+'</div></div></div></div><div class="wrap"><div class="row"><div class="left">Estructura y ciclo de vida</div><div class="right">'+fac2_rell+'</div><div class="right">'+fac2_din+'</div><div class="right">'+total_2+'</div></div></div></div><div class="wrap"><div class="row"><div class="left">Fundamentos productivos</div><div class="right">'+fac3_rell+'</div><div class="right">'+fac3_din+'</div><div class="right">'+total_3+'</div></div></div></div><div class="wrap"><div class="row"><div class="left">Estrategia empresarial</div><div class="right">'+fac4_rell+'</div><div class="right">'+fac4_din+'</div><div class="right">'+total_4+'</div></div></div></div><div class="wrap"><div class="row"><div class="left">Orientación exterior</div><div class="right">'+fac5_rell+'</div><div class="right">'+fac5_din+'</div><div class="right">'+total_5+'</div></div></div></div><div class="wrap"><div class="row" style="border-top:1px dashed #ffa101;"><div class="left"></div><div class="right"></div><div class="right"></div><div class="right" style="background:'+e.point.color+'; color:'+color_text+';">'+total_factors+'</div></div></div></div><div style=" background:#444444; color:#ffffff; padding:5px; with:100%;"><a href="//impulsabalears.org/index.php/recursos/i-herramientas/i-cl%C3%BAster-2021/cluster-mapping/index.php?cluster='+e.point.id_cluster+'" target="_parent" style="color:#ffffff">&iquest;Deseas revisar la posición de este clúster en la cartera de clústeres de Balears?</a></div><div style=" background:#ffffff; color:#ffffff; padding:1px; with:100%;"></div><div style=" background:#444444; color:#ffffff; padding:5px; with:100%; margin-bottom:5px">Este clúster no está relacionado con ninguna industria emergente.</div>';
									}else{
										var contingut = '<span onclick="return hs.close(this)" style=" cursor:pointer; float:right; color:#ffffff; margin:2px;margin-top: 4px; margin-right: 8px;"><b>X</b></span><div style=" background:#444444; color:#ffffff; padding:5px; with:100%">Clúster: <b>' + e.point.nom_cluster + '</b></div><div style=" background:'+e.point.color+'; color:'+color_text+'; padding:5px;margin-top:1px; with:100%">Actividad económica: <b>' + e.point.activitat_economica + '</b></div><div style=" background:#ffffff; color:#ffa101; padding:5px; with:100%"><b>Segmentos productivos relacionados</b></div><div style=" background:#ffffff; color:#ffa101; padding:5px; with:100%">Número<span style="float:right; color:#444444">' + nombre_segments + '</span></div><div style=" background:#ffffff; color:#ffa101; padding:5px; with:100%">% Actividad económica<span style="float:right; color:#444444">' + activitat_economica + '%</span></div><div style=" background:#ffffff; color:#ffa101; padding:5px; with:100%">% Clúster:<span style="float:right; color:#444444">' + nombre_cluster_final + '%</span></div><div style=" background:#ffa101; color:#ffffff; padding:5px; with:100%">Potencial impulsor (menciones especiales obtenidas)</div><div style=" background:#ffffff; color:#ffa101; padding:5px; with:100%"><div class="wrap"><div class="row"><div class="left"></div><div class="right">Carácter relevante</div><div class="right">Carácter dinámico</div><div class="right">Total menciones</div></div></div></div><div class="wrap"><div class="row" style="border-top:1px dashed #ffa101;"><div class="left">Masa crítica y capacidad de resiliencia</div><div class="right">'+fac1_rell+'</div><div class="right">'+fac1_din+'</div><div class="right">'+total_1+'</div></div></div></div><div class="wrap"><div class="row"><div class="left">Estructura y ciclo de vida</div><div class="right">'+fac2_rell+'</div><div class="right">'+fac2_din+'</div><div class="right">'+total_2+'</div></div></div></div><div class="wrap"><div class="row"><div class="left">Fundamentos productivos</div><div class="right">'+fac3_rell+'</div><div class="right">'+fac3_din+'</div><div class="right">'+total_3+'</div></div></div></div><div class="wrap"><div class="row"><div class="left">Estrategia empresarial</div><div class="right">'+fac4_rell+'</div><div class="right">'+fac4_din+'</div><div class="right">'+total_4+'</div></div></div></div><div class="wrap"><div class="row"><div class="left">Orientación exterior</div><div class="right">'+fac5_rell+'</div><div class="right">'+fac5_din+'</div><div class="right">'+total_5+'</div></div></div></div><div class="wrap"><div class="row" style="border-top:1px dashed #ffa101;"><div class="left"></div><div class="right"></div><div class="right"></div><div class="right" style="background:'+e.point.color+'; color:'+color_text+';">'+total_factors+'</div></div></div></div><div style=" background:#444444; color:#ffffff; padding:5px; with:100%;"><a href="//impulsabalears.org/index.php/recursos/i-herramientas/i-cl%C3%BAster-2021/cluster-mapping/index.php?cluster='+e.point.id_cluster+'" target="_parent" style="color:#ffffff">&iquest;Deseas revisar la posición de este clúster en la cartera de clústeres de Balears?</a></div><div style=" background:#ffffff; color:#ffffff; padding:1px; with:100%;"></div><div style=" background:#444444; color:#ffffff; padding:5px; with:100%; margin-bottom:5px"><a href="//impulsabalears.org/index.php/recursos/i-herramientas/i-cl%C3%BAster-2021/industrias-emergentes/index.php?valor=cluster&cluster='+e.point.id_cluster+'" target="_parent" style="color:#ffffff">&iquest;Deseas explorar con qué industrias emergentes se relaciona?</a></div>';
									}
									<?php }else{ ?>
									if(e.point.ie==0){
										var contingut = '<span onclick="return hs.close(this)" style=" cursor:pointer; float:right; color:#ffffff; margin:2px;margin-top: 4px; margin-right: 8px;"><b>X</b></span><div style=" background:#444444; color:#ffffff; padding:5px; with:100%">Clúster: <b>' + e.point.nom_cluster + '</b></div><div style=" background:'+e.point.color+'; color:'+color_text+'; padding:5px;margin-top:1px; with:100%">Actividad económica: <b>' + e.point.activitat_economica + '</b></div><div style=" background:#ffffff; color:#ffa101; padding:5px; with:100%"><b>Segmentos productivos relacionados</b></div><div style=" background:#ffffff; color:#ffa101; padding:5px; with:100%">Número<span style="float:right; color:#444444">' + nombre_segments + '</span></div><div style=" background:#ffffff; color:#ffa101; padding:5px; with:100%">% Actividad económica<span style="float:right; color:#444444">' + activitat_economica + '%</span></div><div style=" background:#ffffff; color:#ffa101; padding:5px; with:100%">% Clúster:<span style="float:right; color:#444444">' + e.point.nombre_cluster.toString().replace('.',',') + '%</span></div><div style=" background:#ffa101; color:#ffffff; padding:5px; with:100%">Potencial impulsor (menciones especiales obtenidas)</div><div style=" background:#ffffff; color:#ffa101; padding:5px; with:100%"><div class="wrap"><div class="row"><div class="left"></div><div class="right">Carácter relevante</div><div class="right">Carácter dinámico</div><div class="right">Total menciones</div></div></div></div><div id="factor_1" class="wrap"><div class="row" style="border-top:1px dashed #ffa101;"><div class="left">Masa crítica y capacidad de resiliencia</div><div class="right">'+fac1_rell+'</div><div class="right">'+fac1_din+'</div><div class="right">'+total_1+'</div></div></div></div><div  id="factor_2" class="wrap"><div class="row"><div class="left">Estructura y ciclo de vida</div><div class="right">'+fac2_rell+'</div><div class="right">'+fac2_din+'</div><div class="right">'+total_2+'</div></div></div></div><div  id="factor_3" class="wrap"><div class="row"><div class="left">Fundamentos productivos</div><div class="right">'+fac3_rell+'</div><div class="right">'+fac3_din+'</div><div class="right">'+total_3+'</div></div></div></div><div  id="factor_4" class="wrap"><div class="row"><div class="left">Estrategia empresarial</div><div class="right">'+fac4_rell+'</div><div class="right">'+fac4_din+'</div><div class="right">'+total_4+'</div></div></div></div><div  id="factor_5" class="wrap"><div class="row"><div class="left">Orientación exterior</div><div class="right">'+fac5_rell+'</div><div class="right">'+fac5_din+'</div><div class="right">'+total_5+'</div></div></div></div><div class="wrap"><div class="row" style="border-top:1px dashed #ffa101;"><div class="left">Global (total factores impulsores)</div><div class="right"></div><div class="right"></div><div class="right" style="background:#ffa101; color:'+color_text+';">'+total_factors+'</div></div></div></div><div style=" background:#444444; color:#ffffff; padding:5px; with:100%;"><a href="//impulsabalears.org/index.php/recursos/i-herramientas/i-cl%C3%BAster-2021/cluster-mapping/index.php?cluster='+e.point.id_cluster+'" target="_parent" style="color:#ffffff">&iquest;Deseas revisar la posición de este clúster en la cartera de clústeres de Balears?</a></div><div style=" background:#ffffff; color:#ffffff; padding:1px; with:100%;"></div><div style=" background:#444444; color:#ffffff; padding:5px; with:100%; margin-bottom:5px">Este clúster no está relacionado con ninguna industria emergente.</div>';
									}else{
										var contingut = '<span onclick="return hs.close(this)" style=" cursor:pointer; float:right; color:#ffffff; margin:2px;margin-top: 4px; margin-right: 8px;"><b>X</b></span><div style=" background:#444444; color:#ffffff; padding:5px; with:100%">Clúster: <b>' + e.point.nom_cluster + '</b></div><div style=" background:'+e.point.color+'; color:'+color_text+'; padding:5px;margin-top:1px; with:100%">Actividad económica: <b>' + e.point.activitat_economica + '</b></div><div style=" background:#ffffff; color:#ffa101; padding:5px; with:100%"><b>Segmentos productivos relacionados</b></div><div style=" background:#ffffff; color:#ffa101; padding:5px; with:100%">Número<span style="float:right; color:#444444">' + nombre_segments + '</span></div><div style=" background:#ffffff; color:#ffa101; padding:5px; with:100%">% Actividad económica<span style="float:right; color:#444444">' + activitat_economica + '%</span></div><div style=" background:#ffffff; color:#ffa101; padding:5px; with:100%">% Clúster:<span style="float:right; color:#444444">' + e.point.nombre_cluster.toString().replace('.',',') + '%</span></div><div style=" background:#ffa101; color:#ffffff; padding:5px; with:100%">Potencial impulsor (menciones especiales obtenidas)</div><div style=" background:#ffffff; color:#ffa101; padding:5px; with:100%"><div class="wrap"><div class="row"><div class="left"></div><div class="right">Carácter relevante</div><div class="right">Carácter dinámico</div><div class="right">Total menciones</div></div></div></div><div id="factor_1" class="wrap"><div class="row" style="border-top:1px dashed #ffa101;"><div class="left">Masa crítica y capacidad de resiliencia</div><div class="right">'+fac1_rell+'</div><div class="right">'+fac1_din+'</div><div class="right">'+total_1+'</div></div></div></div><div  id="factor_2" class="wrap"><div class="row"><div class="left">Estructura y ciclo de vida</div><div class="right">'+fac2_rell+'</div><div class="right">'+fac2_din+'</div><div class="right">'+total_2+'</div></div></div></div><div  id="factor_3" class="wrap"><div class="row"><div class="left">Fundamentos productivos</div><div class="right">'+fac3_rell+'</div><div class="right">'+fac3_din+'</div><div class="right">'+total_3+'</div></div></div></div><div  id="factor_4" class="wrap"><div class="row"><div class="left">Estrategia empresarial</div><div class="right">'+fac4_rell+'</div><div class="right">'+fac4_din+'</div><div class="right">'+total_4+'</div></div></div></div><div  id="factor_5" class="wrap"><div class="row"><div class="left">Orientación exterior</div><div class="right">'+fac5_rell+'</div><div class="right">'+fac5_din+'</div><div class="right">'+total_5+'</div></div></div></div><div class="wrap"><div class="row" style="border-top:1px dashed #ffa101;"><div class="left">Global (total factores impulsores)</div><div class="right"></div><div class="right"></div><div class="right" style="background:#ffa101; color:'+color_text+';">'+total_factors+'</div></div></div></div><div style=" background:#444444; color:#ffffff; padding:5px; with:100%;"><a href="//impulsabalears.org/index.php/recursos/i-herramientas/i-cl%C3%BAster-2021/cluster-mapping/index.php?cluster='+e.point.id_cluster+'" target="_parent" style="color:#ffffff">&iquest;Deseas revisar la posición de este clúster en la cartera de clústeres de Balears?</a></div><div style=" background:#ffffff; color:#ffffff; padding:1px; with:100%;"></div><div style=" background:#444444; color:#ffffff; padding:5px; with:100%; margin-bottom:5px"><a href="//impulsabalears.org/index.php/recursos/i-herramientas/i-cl%C3%BAster-2021/industrias-emergentes/index.php?valor=cluster&cluster='+e.point.id_cluster+'" style="color:#ffffff">&iquest;Deseas explorar con qué industrias emergentes se relaciona?</a></div>';
									}
									<?php } ?>
									hs.htmlExpand(null, {
										pageOrigin: {
											//x: e.pageX || e.clientX,
											//y: e.pageY || e.clientY
											x:720,
											y:400
										},
										//headingText: '<div style=" background:'+e.point.color+'; color:#ffffff; padding:5px; with:100%">Clúster/Ci: <b>' + e.point.nom_cluster + '</b></div>',
										<?php if($factor==0){ ?>
										maincontentText: contingut,
										<?php }else{ ?>
										maincontentText: contingut,
										<?php } ?>
										
										width: 550
									});
								}
                            }
                        }
                    },
                    marker: {
                        lineWidth: 1
                    }
                }
            },
		/*plotOptions: {
            series: {
                states: {
                    hover: {
                        color: "#000000"   
                    }
                }
            }
        },*/
		legend: {
		 	useHTML:false,
			title: {
                text: 'Potencial impulsor (número de menciones):',
				style:{
					color: '#444444',
					fontWeight: 'bold',
				} 
            },
			layout: 'horizontal',
			itemMarginTop: 5,
			symbolHeight: 15,
			symbolWidth:15,
			borderRadius:0,
			itemStyle: {
				lineHeight:"12px",
				color: '#444444',
				fontSize: '12px',
				display:'inline-block',
				verticalalign:'top'
			},
			align: 'left',
			verticalAlign: 'bottom',
			floating: false,
			x: 270,
			y: -30
		},
        tooltip: {
			backgroundColor: '#ffffff',
            borderWidth: 1,
            shadow: false,
    		dashStyle: 'dash',
            useHTML: true,
            formatter: function () {
                //return 'Clúster/Ci: <b>' + this.series.yAxis.categories[this.point.y] + '</b> <br>Actividad económica/Ai: <b>' + this.series.xAxis.categories[this.point.x] + '</b>';
				if(!this.point.noTooltip) {
				var color_text;
				var global = '';
				var rellevant = '';
				var dinamic = '';
				for (var i = 0; i < this.point.global; i++) { 
					global += '<img src="/infografies/clusters_2021/potencial/img/i_impulsa.png" style="width:20px;"/>';
				}
				for (var i = 0; i < this.point.caracter_rellevant; i++) { 
					rellevant += '<img src="/infografies/clusters_2021/potencial/img/i_impulsa.png" style="width:20px;"/>';
				}
				for (var i = 0; i < this.point.caracter_dinamic; i++) { 
					dinamic += '<img src="/infografies/clusters_2021/potencial/img/i_impulsa.png" style="width:20px;"/>';
				}
				if(this.point.global == 0){ dinamic = '<img src="/infografies/clusters_2021/potencial/img/guio_gris.png" style="width:20px;"/>'; rellevant = '<img src="/infografies/clusters_2021/potencial/img/guio_gris.png" style="width:20px;"/>'; global = '<img src="/infografies/clusters_2021/potencial/img/guio_gris.png" style="width:20px;"/>';}
				if(this.point.caracter_rellevant == 0){ rellevant = '<img src="/infografies/clusters_2021/potencial/img/guio_gris.png" style="width:20px;"/>';}
				if(this.point.caracter_dinamic == 0){dinamic = '<img src="/infografies/clusters_2021/potencial/img/guio_gris.png" style="width:20px;"/>';}
				if(this.point.color == '#ffdea1'){color_text = '#444444';}else{color_text = '#ffffff';}
				<?php if($factor==0){ ?>
					var codi_html = '<div style=" background:#444444; color:#ffffff; padding:5px; with:100%; font-size: 13px;">Clúster: <b>' + this.point.nom_cluster + '</b></div><div style=" background:'+this.point.color+'; color:'+color_text+'; padding:5px;margin-top:1px; with:100%; font-size: 13px;">Actividad económica: <b>' + this.point.activitat_economica + '</b></div><div style=" background:#ffffff; color:#ffa101; padding:5px; with:100%; font-size: 13px;"><b>Potencial impulsor (menciones especiales obtenidas)</b></div><div style=" background:#ffffff; color:#ffa101; padding:5px; with:100%; font-size: 13px;">Global: <span style="float:right;">'+global+'</span></div><div style=" background:#ffffff; color:#ffa101; padding:5px; with:100%; font-size: 13px;">&bull; Carácter relevante: <span style="float:right;">'+rellevant+'</span></div><div style=" background:#ffffff; color:#ffa101; padding:5px; with:100%; font-size: 13px;">&bull; Carácter dinámico: <span style="float:right;">'+dinamic+'</span></div>';
					
					return codi_html;
				<?php }else{ ?>
				var fac<?php echo $factor; ?>_rell=this.point.fac<?php echo $factor; ?>_rell;
				var fac<?php echo $factor; ?>_din=this.point.fac<?php echo $factor; ?>_din;
				var fac<?php echo $factor; ?>_total =fac<?php echo $factor; ?>_rell+fac<?php echo $factor; ?>_din;
				if(fac<?php echo $factor; ?>_rell == 1){
					fac<?php echo $factor; ?>_rell = '<img src="/infografies/clusters_2021/potencial/img/i_impulsa.png" style="width:20px;"/>';
				}else{
					fac<?php echo $factor; ?>_rell = '<img src="/infografies/clusters_2021/potencial/img/guio_gris.png" style="width:20px;"/>';
				}
				if(fac<?php echo $factor; ?>_din == 1){
					fac<?php echo $factor; ?>_din = '<img src="/infografies/clusters_2021/potencial/img/i_impulsa.png" style="width:20px;"/>';
				}else{
					fac<?php echo $factor; ?>_din = '<img src="/infografies/clusters_2021/potencial/img/guio_gris.png" style="width:20px;"/>';
				}
				if(fac<?php echo $factor; ?>_total == 0){
					fac<?php echo $factor; ?>_total = '<img src="/infografies/clusters_2021/potencial/img/guio_gris.png" style="width:20px;"/>';
				}else if(fac<?php echo $factor; ?>_total == 1){
					fac<?php echo $factor; ?>_total = '<img src="/infografies/clusters_2021/potencial/img/i_impulsa.png" style="width:20px;"/>';
				}else if(fac<?php echo $factor; ?>_total == 2){
					fac<?php echo $factor; ?>_total = '<img src="/infografies/clusters_2021/potencial/img/i_impulsa.png" style="width:20px;"/><img src="/infografies/clusters_2021/potencial/img/i_impulsa.png" style="width:20px;"/>';
				}
				return '<div style=" background:#444444; color:#ffffff; padding:5px; with:100%; font-size: 13px;">Clúster: <b>' + this.point.nom_cluster + '</b></div><div style=" background:'+this.point.color+'; color:'+color_text+'; padding:5px;margin-top:1px; with:100%; font-size: 13px;">Actividad económica: <b>' + this.point.activitat_economica + '</b></div><div style=" background:#ffffff; color:#ffa101; padding:5px; with:100%; font-size: 13px;"><b>Potencial impulsor (menciones especiales obtenidas)</b></div><div style=" background:#ffffff; color:#ffa101; padding:5px; with:100%; font-size: 13px;"><?php echo $nom_factor; ?>: <span style="float:right;">'+fac<?php echo $factor; ?>_total+'</span></div><div style=" background:#ffffff; color:#ffa101; padding:5px; with:100%; font-size: 13px;">&bull; Carácter relevante: <span style="float:right;">'+fac<?php echo $factor; ?>_rell+'</span></div><div style=" background:#ffffff; color:#ffa101; padding:5px; with:100%; font-size: 13px;">&bull; Carácter dinámico: <span style="float:right;">'+fac<?php echo $factor; ?>_din+'</span></div>';
				<?php } ?>
				}
				return false;
            }
        },

        series: [{
            name: 'Dades clústers',
            borderWidth: 1,
            borderRadius: 6,
			turboThreshold: 0,
			data:[<?php 
			
						if($factor==0){
							$color_0 = '#444444'; $color_1 = '#cccccc';  $color_2 = '#ffdea1';  $color_3 = '#ffa101';  $color_4 = '#ff6c00'; $color_blanc = '#ffffff'; $cont_clus = 0;
						}else{
							$color_0 = '#444444'; $color_1 = '#ffdea1';  $color_2 = '#ffa101';  $color_3 = '#ff0000';  $color_4 = '#00ff00'; $color_blanc = '#ffffff'; $cont_clus = 0;
						}
								$contingut_heat = '';
						
						 for($i=0;$i<$clusters;$i++){
								$cont_i = $i+1;
								$ie = $array_clusters[$i]['ie'];
							for($j=0;$j<$activitats;$j++){
								//i=0 i j=0
								$valor=12;
								$caracter_rellevant=0;
								$caracter_dinamic=0;
								$nombre_segment = 0;
								$activ_econ = 0;
								$nombre_cluster = 0;
								$fac1_rell = 0;
								$fac2_rell = 0;
								$fac3_rell = 0;
								$fac4_rell = 0;
								$fac5_rell = 0;
								$fac1_din = 0;
								$fac2_din = 0;
								$fac3_din = 0;
								$fac4_din = 0;
								$fac5_din = 0;
								
								/*if($array_clusters[$i]['id_cluster'] == 1 && $array_activitats[$j]['id_activitat'] == 30){
									$valor = 4;
								}
								if($array_clusters[$i]['id_cluster'] == 2 && $array_activitats[$j]['id_activitat'] == 1){
									$valor = 2;
								}
								if($array_clusters[$i]['id_cluster'] == 3 && $array_activitats[$j]['id_activitat'] == 14){
									$valor = 3;
								}*/
								
								$cont_j = $j+1;
								$x=0;
								for($x=0;$x<count($array_activitats_cluster);$x++){
								
									if($array_activitats_cluster[$x]['id_cluster'] == $array_clusters[$i]['id_cluster'] && $array_activitats_cluster[$x]['id_activitat'] == $array_activitats[$j]['id_activitat']){
										$valor = $array_activitats_cluster[$x]['global'];
										$caracter_rellevant = $array_activitats_cluster[$x]['rellevant'];
										$caracter_dinamic = $array_activitats_cluster[$x]['dinamic'];
										$nombre_segment = $array_activitats_cluster[$x]['nombre'];
										$activ_econ = $array_activitats_cluster[$x]['percent_activitat'];
										$nombre_cluster = $array_activitats_cluster[$x]['percent_cluster'];
										$fac1_rell = $array_activitats_cluster[$x]['fac1_rell'];
										$fac2_rell = $array_activitats_cluster[$x]['fac2_rell'];
										$fac3_rell = $array_activitats_cluster[$x]['fac3_rell'];
										$fac4_rell = $array_activitats_cluster[$x]['fac4_rell'];
										$fac5_rell = $array_activitats_cluster[$x]['fac5_rell'];
										$fac1_din = $array_activitats_cluster[$x]['fac1_din'];
										$fac2_din = $array_activitats_cluster[$x]['fac2_din'];
										$fac3_din = $array_activitats_cluster[$x]['fac3_din'];
										$fac4_din = $array_activitats_cluster[$x]['fac4_din'];
										$fac5_din = $array_activitats_cluster[$x]['fac5_din'];
										
										
										if($factor==1){	
											$valor = $fac1_rell+$fac1_din;				
											
										}else if($factor==2){	
											$valor = $fac2_rell+$fac2_din;				
										
										}else if($factor==3){	
											$valor = $fac3_rell+$fac3_din;				
										
										}else if($factor==4){	
											$valor = $fac4_rell+$fac4_din;				
											
										}else if($factor==5){	
											$valor = $fac5_rell+$fac5_din;				
											
										}
																				
									}
								}
								
								$contingut_heat .= '{ie: '.$ie.',fac1_rell: '.$fac1_rell.',fac2_rell: '.$fac2_rell.',fac3_rell: '.$fac3_rell.',fac4_rell: '.$fac4_rell.',fac5_rell: '.$fac5_rell.',fac1_din: '.$fac1_din.',fac2_din: '.$fac2_din.',fac3_din: '.$fac3_din.',fac4_din: '.$fac4_din.',fac5_din: '.$fac5_din.',nombre_cluster: '.$nombre_cluster.',activ_econ: '.$activ_econ.',nombre_segment: '.$nombre_segment.',caracter_rellevant: '.$caracter_rellevant.',caracter_dinamic: '.$caracter_dinamic.',';
								
												
									$contingut_heat .=  'global:'.$valor;
								
								
								
								$contingut_heat .= ',id_cluster: '.$array_clusters[$i]['id_cluster'].', id_activitat: '.$array_activitats[$j]['id_activitat'].', nom_cluster: "'.$array_clusters[$i]['nom_cast'].'",activitat_economica: "'.$array_activitats[$j]['nom_cast'].'",x:'.$j.',y:'.$i.',';
								
								if($array_activitats[$j]['sector']=='a'){
									$contingut_heat .= 'borderWidth: 0.3, borderColor: "#cccccc",';
								}else if($array_activitats[$j]['sector']=='i'){
									$contingut_heat .= 'borderWidth: 0.3, borderColor: "#444444",';
								}else if($array_activitats[$j]['sector']=='s'){
									$contingut_heat .= 'borderWidth: 0.3, borderColor: "#ffa101",';
								}else{
									$contingut_heat .= 'borderWidth: 0.3, borderColor: "#f5f5f5",';
								}
													
												
									$contingut_heat .=  'valor:'.$valor.',';
								
								
								if($valor==12){
									if($array_clusters[$i]['id_cluster'] == $id_cluster){
										$contingut_heat .= 'color:"#ffffff",noTooltip: true},';
									}else{
										$contingut_heat .= 'color:"'.$color_blanc.'",noTooltip: true},';
									}
									
								}else if($valor==0){
									$contingut_heat .= 'color:"'.$color_0.'"},';
								}else if($valor==1){
									$contingut_heat .= 'color:"'.$color_1.'"},';
								}else if($valor==2){
									$contingut_heat .= 'color:"'.$color_2.'"},';
								}else if($valor==3){
									$contingut_heat .= 'color:"'.$color_3.'"},';
								}else{
									$contingut_heat .= 'color:"'.$color_4.'"},';
								}
								//echo 'color:"'.$color.'"},';
								
								$cont_clus++;
							}
						}
						echo  substr($contingut_heat,0,-1);
				?>
			],
            tooltip: {
				positioner: function (labelWidth, labelHeight, point) {
					var tooltipX, tooltipY;
					if (point.plotX + labelWidth > chart.plotWidth) {
						tooltipX = point.plotX + chart.plotLeft - labelWidth - 100;
					} else {
						tooltipX = point.plotX + chart.plotLeft + 100;
					}
					tooltipY = point.plotY + chart.plotTop - 0;
					return {
						x: tooltipX,
						y: tooltipY
					};
				}
			},
            dataLabels: {
                enabled: true,
                color: '#000000'
            }
        }]
 

    });
	

});

function valueselect(sel) {
  var value = sel.options[sel.selectedIndex].value;
  window.location.href = "index.php?factor="+value;
}

function valueselect_cluster(sel) {
  var value = sel.options[sel.selectedIndex].value;
  window.location.href = "index.php?factor=0&ord_cluster="+value;
}

$('input[name=radio]').click(function () {
    if (this.id == "factors") {
        $("#form1").show();
		$("#form2").hide();
		$("#llegenda_form_2").hide();
    } else {
       window.location.href = "index.php?factor=0"; 
    }
});
	 
/*$('#factors').click(function() {
	$('#form1').show();   
});
$('#global').click(function() {
	$('#form1').hide();  
	window.location.href = "index.php?factor=0"; 
});*/

<?php if($factor!=0){ ?>
setTimeout(function(){$("#explicacio").show();}, 300);
<?php } ?>
</script>


</div>

</body>
</html>
