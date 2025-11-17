<?php
$id_dashboard=$_GET['id'];
$host_name  = "localhost:/tmp/mysql5.sock";
    $database   = "db609816589";
    $user_name  = "dbo609816589";
    $password   = "studiolum";

    $connect = mysql_connect($host_name, $user_name, $password);
    mysql_select_db($database);
	mysql_query("SET NAMES utf8"); 
	$sql = mysql_query("SELECT * FROM articles WHERE id=".$id_dashboard);
	$result = mysql_fetch_array($sql);
	$array_files = array("cercle_files" , "text_horitzontal_files" , "taula_1_files" , "taula_2_files" , "accelerador_files" , "accelerador_files_2" , "grafic_linia_files");
	$array_columnes = array("cercle_columnes" , "text_horitzontal_columnes" , "taula_1_columnes" , "taula_2_columnes" , "accelerador_columnes" , "accelerador_columnes_2" , "grafic_linia_columnes");
	$sql_files = mysql_query("SELECT cercle_files , text_horitzontal_files , taula_1_files , taula_2_files , accelerador_files , accelerador_files_2 , grafic_linia_files from articles WHERE id=".$id_dashboard);
	$sql_columnes = mysql_query("SELECT cercle_columnes , text_horitzontal_columnes , taula_1_columnes , taula_2_columnes , accelerador_columnes , accelerador_columnes_2 , grafic_linia_columnes from articles WHERE id=".$id_dashboard);
	$num_files = mysql_num_fields($sql_files);
	$num_columnes = mysql_num_fields($sql_columnes);
	//echo $num_files.' x '.$num_columnes;
	
	$index_fil = 0;
	while($row_files = mysql_fetch_assoc($sql_files)){ // loop to store the data in an associative array.
		 $array_files_2[$index_fil] = $row_files;
		 $index_fil++;
	}
	
	$index_col = 0;
	while($row_columnes = mysql_fetch_assoc($sql_columnes)){ // loop to store the data in an associative array.
		 $array_columnes_2[$index_col] = $row_columnes;
		 $index_col++;
	}
	//print_r($array_files_2);
	$suma_quadres = 0;
	for($i=0;$i<$num_files;$i++){
		if($array_files_2[0][$array_files[$i]]!=''){
		$suma_quadres = $suma_quadres +($array_files_2[0][$array_files[$i]]*$array_columnes_2[0][$array_columnes[$i]]);
		}
	}
	if($result["peu"]=='' && $suma_quadres==320){
		$resultat_graella = "Graella amb peu. Tot ok.";
	}else if(($result["peu"]!='' && $suma_quadres==240) || ($result["peu"]!='' && $suma_quadres==260)){
		$resultat_graella = "Graella amb peu. Tot ok.";
	}else{
		$resultat_graella = "Hi ha un error en la configuració de la graella.";
	}
	//echo $suma_quadres;
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<link href='//fonts.googleapis.com/css?family=Raleway:100normal,100italic,200normal,200italic,300normal,300italic,400normal,400italic,500normal,500italic,600normal,600italic,700normal,700italic,800normal,800italic,900normal,900italic|Open+Sans:400normal|Lato:400normal|Roboto:400normal|Oswald:400normal|Droid+Sans:400normal|Droid+Serif:400normal|Lobster:400normal|PT+Sans:400normal|Ubuntu:400normal|Playfair+Display:400normal&subset=all' rel='stylesheet' type='text/css'>
  <link rel="stylesheet" href="http://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.2/jquery.min.js"></script>
  <script src="http://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
<title>Dashboard - IMPULSA BALEARS</title>

<style type="text/css">
body{
font-family:"Raleway",Arial, Helvetica, sans-serif;
background:#FBFBFB;
}

        

.contingut{
position:absolute;
top:0px;
left:0px;
width:1115px;
height:895px;
border:1px dashed #ccc;
border-radius:5px;
background:#FBFBFB;
}

.capsalera{
position:absolute;
margin-left:10px;
margin-top:10px;
margin-right:10px;
height:105px;
width:1095px;
border:1px dashed #ffa101;
/*border:1px dashed #ffa101;*/
background:#fff;
padding:10px;
border-top-left-radius: 5px;
border-top-right-radius: 5px;
color:#fff;
}

.peu{
position:absolute;
margin-left:-10px;
top:830px;
margin-right:10px;
height:50px;
width:1095px;
/*border:1px dashed #ffa101;*/
background:#ededed;
padding:10px;
border-bottom-left-radius: 5px;
border-bottom-right-radius: 5px;
}

.peu_gros{
position:absolute;
margin-left:-10px;
top:775px;
margin-right:10px;
height:100px;
width:1095px;
/*border:1px dashed #ffa101;*/
background:#ededed;
padding:10px;
border-bottom-left-radius: 5px;
border-bottom-right-radius: 5px;
}

.cercle_valor{
position:absolute;
left:<?php echo (($result["cercle_x"]*50)+($result["cercle_x"]*5));?>px;
top:<?php  echo (($result["cercle_y"]*50)+($result["cercle_y"]*5));?>px;
width:<?php  echo ($result["cercle_columnes"]*50+(($result["cercle_columnes"]-1)*5));?>px;
height:<?php  echo ($result["cercle_files"]*50+(($result["cercle_files"]-1)*5));?>px;
border:1px dashed #ffa101;
<?php
if($result["cercle_color"]=='ffa101'){
	echo 'background-image: url("../../img/cercle_valor_taronja.png");';
}else if($result["cercle_color"]=='444444'){
	echo 'background-image: url("../../img/cercle_valor_gris_fort.png");';
}else if($result["cercle_color"]=='cccccc'){
	echo 'background-image: url("../../img/cercle_valor_gris_fluix.png");';
}

?>
background-repeat: no-repeat;
color:#fff;

}
table{
font-size:12px;
}

.taula_0{
position:absolute;
left:<?php echo (($result["text_horitzontal_x"]*50)+($result["text_horitzontal_x"]*5));?>px;
top:<?php  echo (($result["text_horitzontal_y"]*50)+($result["text_horitzontal_y"]*5));?>px;
width:<?php  echo ($result["text_horitzontal_columnes"]*50+(($result["text_horitzontal_columnes"]-1)*5));?>px;
height:<?php  echo ($result["text_horitzontal_files"]*50+(($result["text_horitzontal_files"]-1)*5));?>px;
border:1px dashed #ffa101;
overflow-y: visible;
}

.taula_0 table{
	width: 100%;
}

.taula_0 thead, tbody, tr, td { display: block; }


.taula_0 tr:after {
	content: ' ';
	display: block;
	visibility: hidden;
	clear: both;
}

.taula_0 thead th {
	height: 30px;
	/*text-align: left;*/
}

.taula_0 tbody {
	height: <?php  echo ($result["text_horitzontal_files"]*50+(($result["text_horitzontal_files"]-1)*5))-35;?>px;
	overflow-y: auto;
}


.taula_0 tbody td {
	
	float: left;
	color:#444;
}

.taula_1{
position:absolute;
left:<?php echo (($result["taula_1_x"]*50)+($result["taula_1_x"]*5)+10);?>px;
top:<?php  echo (($result["taula_1_y"]*50)+($result["taula_1_y"]*5)+10);?>px;
width:<?php  echo ($result["taula_1_columnes"]*50+(($result["taula_1_columnes"]-1)*5));?>px;
height:<?php  echo ($result["taula_1_files"]*50+(($result["taula_1_files"]-1)*5));?>px;
border:1px dashed #ffa101;
overflow-y: visible;
}

.taula_1 table{
	width: 100%;
}

.taula_1 thead, tbody, tr, td, th { display: block; }

.taula_1 tr:after {
	content: ' ';
	display: block;
	visibility: hidden;
	clear: both;
}

.taula_1 thead th {
	height: 30px;
	/*text-align: left;*/
}

.taula_1 tbody {
	height: <?php  echo ($result["taula_1_files"]*50+(($result["taula_1_files"]-1)*5))-35;?>px;
	overflow-y: auto;
}


.taula_1 tbody td, thead th {

	float: left;
}

.taula_2{
position:absolute;
left:<?php echo (($result["taula_2_x"]*50)+($result["taula_2_x"]*5)+10);?>px;
top:<?php  echo (($result["taula_2_y"]*50)+($result["taula_2_y"]*5)+10);?>px;
width:<?php  echo ($result["taula_2_columnes"]*50+(($result["taula_2_columnes"]-1)*5));?>px;
height:<?php  echo ($result["taula_2_files"]*50+(($result["taula_2_files"]-1)*5));?>px;
border:1px dashed #ffa101;
overflow-y: visible;
}

.taula_2 table{
	width: 100%;
}

.taula_2 thead, tbody, tr, td, th { display: block; }

.taula_2 tr:after {
	content: ' ';
	display: block;
	visibility: hidden;
	clear: both;
}

.taula_2 thead th {
	height: 30px;
	/*text-align: left;*/
}

.taula_2 tbody {
	height: <?php  echo ($result["taula_2_files"]*50+(($result["taula_2_files"]-1)*5))-35;?>px;
	overflow-y: auto;
}


.taula_2 tbody td, thead th {

	float: left;
}

.accelerador_1{
position:absolute;
left:<?php echo (($result["accelerador_x"]*50)+($result["accelerador_x"]*5));?>px;
top:<?php  echo (($result["accelerador_y"]*50)+($result["accelerador_y"]*5));?>px;
width:<?php  echo ($result["accelerador_columnes"]*50+(($result["accelerador_columnes"]-1)*5));?>px;
height:<?php  echo ($result["accelerador_files"]*50+(($result["accelerador_files"]-1)*5));?>px;
border:1px dashed #ffa101;
}

.barra_accelerador_1{
position:absolute;
left:<?php echo (($result["accelerador_x"]*50)+($result["accelerador_x"]*5));?>px;
top:<?php  echo (($result["accelerador_y"]*50)+($result["accelerador_y"]*5))+($result["accelerador_files"]*50+(($result["accelerador_files"]-1)*5)-40);?>px;
width:<?php  echo ($result["accelerador_columnes"]*50+(($result["accelerador_columnes"]-1)*5));?>px;
height:<?php  echo ($result["accelerador_files"]*50+(($result["accelerador_files"]-1)*5));?>px;


}


.accelerador_2{
position:absolute;
left:<?php echo (($result["accelerador_x_2"]*50)+($result["accelerador_x_2"]*5));?>px;
top:<?php  echo (($result["accelerador_y_2"]*50)+($result["accelerador_y_2"]*5));?>px;
width:<?php  echo ($result["accelerador_columnes_2"]*50+(($result["accelerador_columnes_2"]-1)*5));?>px;
height:<?php  echo ($result["accelerador_files_2"]*50+(($result["accelerador_files_2"]-1)*5));?>px;
border:1px dashed #ffa101;
}

.barra_accelerador_2{
position:absolute;
left:<?php echo (($result["accelerador_x_2"]*50)+($result["accelerador_x_2"]*5));?>px;
top:<?php  echo (($result["accelerador_y_2"]*50)+($result["accelerador_y_2"]*5))+($result["accelerador_files_2"]*50+(($result["accelerador_files_2"]-1)*5))-40;?>px;
width:<?php  echo ($result["accelerador_columnes_2"]*50+(($result["accelerador_columnes_2"]-1)*5));?>px;
height:<?php  echo ($result["accelerador_files_2"]*50+(($result["accelerador_files_2"]-1)*5));?>px;

}

.grafic_linies{
position:absolute;
left:<?php echo (($result["grafic_linia_posicio_x"]*50)+($result["grafic_linia_posicio_x"]*5));?>px;
top:<?php  echo (($result["grafic_linia_posicio_y"]*50)+($result["grafic_linia_posicio_y"]*5));?>px;
width:<?php  echo ($result["grafic_linia_columnes"]*50+(($result["grafic_linia_columnes"]-1)*5));?>px;
height:<?php  echo ($result["grafic_linia_files"]*50+(($result["grafic_linia_files"]-1)*5));?>px;
border:1px dashed #ffa101;
}


.llegenda_temps:before {
    <?php if($result["idioma"]=='2'){ echo "content: 'Periodicidad';";}else{echo "content: 'Periodicitat';";} ?>
	
}
.llegenda_temps{
position:absolute;
left:<?php echo (($result["grafic_linia_posicio_x"]*50)+($result["grafic_linia_posicio_x"]*5)+10)+10;?>px;
top:<?php  echo (($result["grafic_linia_posicio_y"]*50)+($result["grafic_linia_posicio_y"]*5)+10)+20;?>px;
width:50px;
height:30px;
color:#444;
}

.llegenda_selector_1:before {
    content: '<?php echo $result["selector_1_titol"]; ?>:';
	
}
.llegenda_selector_1{
position:absolute;
left:20%;
top:<?php  echo (($result["grafic_linia_posicio_y"]*50)+($result["grafic_linia_posicio_y"]*5)+10)+20;?>px;
width:200px;
height:30px;
color:#444;
}

.capa_selector_1{
position:absolute;
left:20%;
top:<?php  echo (($result["grafic_linia_posicio_y"]*50)+($result["grafic_linia_posicio_y"]*5)+10)+40;?>px;
width:200px;
height:30px;
color:#444;
}
.capa_selector_2{
position:absolute;
left:40%;
top:<?php  echo (($result["grafic_linia_posicio_y"]*50)+($result["grafic_linia_posicio_y"]*5)+10)+40;?>px;
width:200px;
height:30px;
color:#444;
}

.llegenda_selector_2:before {
    content: '<?php echo $result["selector_2_titol"]; ?>:';
	
}
.llegenda_selector_2{
position:absolute;
left:40%;
top:<?php  echo (($result["grafic_linia_posicio_y"]*50)+($result["grafic_linia_posicio_y"]*5)+10)+20;?>px;
width:200px;
height:30px;
color:#444;
}

.grafic_linies_boto_mes:before {
    content: 'Mes';
	
	}
.grafic_linies_boto_mes{
position:absolute;
left:<?php echo (($result["grafic_linia_posicio_x"]*50)+($result["grafic_linia_posicio_x"]*5)+10)+10;?>px;
top:<?php  echo (($result["grafic_linia_posicio_y"]*50)+($result["grafic_linia_posicio_y"]*5)+10)+40;?>px;
width:50px;
height:30px;
background:#ffa101;
color:#fff;
}

.grafic_linies_boto_trimestre:before {
    content: 'Trim';
	
	}
.grafic_linies_boto_trimestre{
position:absolute;
left:<?php if($result["grafic_linia_valors_mesos_linia_1"]!=''){echo (($result["grafic_linia_posicio_x"]*50)+($result["grafic_linia_posicio_x"]*5)+10)+60;}else{echo (($result["grafic_linia_posicio_x"]*50)+($result["grafic_linia_posicio_x"]*5)+10)+10;} ?>px;
top:<?php  echo (($result["grafic_linia_posicio_y"]*50)+($result["grafic_linia_posicio_y"]*5)+10)+40;?>px;
width:50px;
height:30px;
background:#dedede;
}

.grafic_linies_anys_trimestre{
position:absolute;
left:<?php echo (($result["grafic_linia_posicio_x"]*50)+($result["grafic_linia_posicio_x"]*5)+10);?>px;
top:<?php   echo (((($result["grafic_linia_posicio_y"]*50)+($result["grafic_linia_posicio_y"]*5))+($result["grafic_linia_files"]*50+(($result["grafic_linia_files"]-1)*5)))-23);?>px;
width:<?php  $mida_taula = ($result["grafic_linia_columnes"]*50+(($result["grafic_linia_columnes"]-1)*5)); echo ($mida_taula*0.94); ?>px;
height:20px;
z-index:1000;
color:#6e6e70;
font-size:11px;
text-align:center;
margin-left:25px;
margin-right:20px;
}

.grafic_linies_boto_any:before {
    <?php if($result["idioma"]=='2'){ echo "content: 'Año';";}else{echo "content: 'Any';";} ?>
	
	}
.grafic_linies_boto_any{
position:absolute;
left:<?php if($result["grafic_linia_valors_mesos_linia_1"]!=''){echo (($result["grafic_linia_posicio_x"]*50)+($result["grafic_linia_posicio_x"]*5)+10)+110;}else{echo (($result["grafic_linia_posicio_x"]*50)+($result["grafic_linia_posicio_x"]*5)+10)+60;}?>px;
top:<?php  echo (($result["grafic_linia_posicio_y"]*50)+($result["grafic_linia_posicio_y"]*5)+10)+40;?>px;
width:50px;
height:30px;
background:#dedede;

}

button:focus {outline:0;}

.modal {
}
.vertical-alignment-helper {
    display:table;
    height: 100%;
    width: 100%;
}
.vertical-align-center {
    /* To center vertically */
    display: table-cell;
    vertical-align: middle;
}
.modal-content {
    /* Bootstrap sets the size of the modal in the modal-dialog class, we need to inherit it */
    width:inherit;
    height:inherit;
    /* To center horizontally */
    margin: 0 auto;
}

.btn_ajuda_acc_1 {
  position:absolute;
  left:<?php echo (($result["accelerador_x"]*50)+($result["accelerador_x"]*5));?>px;
  top:<?php  echo (($result["accelerador_y"]*50)+($result["accelerador_y"]*5));?>px;
  -webkit-border-radius: 50%;
  -moz-border-radius: 50%;
  border-radius: 50%;
  -webkit-box-shadow: 0px 1px 3px #666666;
  -moz-box-shadow: 0px 1px 3px #666666;
  box-shadow: 0px 1px 3px #666666;
  font-family: Arial;
  color: #ffffff;
  font-size: 12px;
  background: #ffa101;
  padding: 2px 6px 1px 6px;
  text-decoration: none;
  float:left;
  margin:8px;
  z-index:1000;
  cursor:help;
}

.btn_ajuda_acc_1:hover {
  background: #ccc;
  text-decoration: none;
}

.btn_ajuda_acc_2 {
  position:absolute;
  left:<?php echo (($result["accelerador_x_2"]*50)+($result["accelerador_x_2"]*5));?>px;
  top:<?php  echo (($result["accelerador_y_2"]*50)+($result["accelerador_y_2"]*5));?>px;
  -webkit-border-radius: 50%;
  -moz-border-radius: 50%;
  border-radius: 50%;
  -webkit-box-shadow: 0px 1px 3px #666666;
  -moz-box-shadow: 0px 1px 3px #666666;
  box-shadow: 0px 1px 3px #666666;
  font-family: Arial;
  color: #ffffff;
  font-size: 12px;
  background: #ffa101;
  padding: 2px 6px 1px 6px;
  text-decoration: none;
  float:left;
  margin:8px;
  z-index:1000;
  cursor:help;
}

.btn_ajuda_acc_2:hover {
  background: #ccc;
  text-decoration: none;
}

.btn_ajuda_grafic_linies {
  position:absolute;
  left:<?php echo (($result["grafic_linia_posicio_x"]*50)+($result["grafic_linia_posicio_x"]*5));?>px;
  top:<?php  echo (($result["grafic_linia_posicio_y"]*50)+($result["grafic_linia_posicio_y"]*5));?>px;
  -webkit-border-radius: 50%;
  -moz-border-radius: 50%;
  border-radius: 50%;
  -webkit-box-shadow: 0px 1px 3px #666666;
  -moz-box-shadow: 0px 1px 3px #666666;
  box-shadow: 0px 1px 3px #666666;
  font-family: Arial;
  color: #ffffff;
  font-size: 12px;
  background: #ffa101;
  padding: 2px 6px 1px 6px;
  text-decoration: none;
  float:left;
  margin:8px;
  z-index:1000;
  cursor:help;
}

.btn_ajuda_grafic_linies:hover {
  background: #ccc;
  text-decoration: none;
}

a:focus {outline:0;}

.btn_ajuda span {
    display:none;
}
.btn_ajuda:hover span {
    display:block;
    position:fixed;
    overflow:hidden;
	background: #444;
	border: 0px solid #ffa101;
	padding:10px 10px 10px 10px;
	color:#fff;
	border-radius:5px;
	width:150px;
}

.highcharts-xaxis-title{
display:none;
}

#peu a{
color:#ffa101;
}

#peu_gros a{
color:#ffa101;
}
</style>
<script src="http://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
   <script src="http://code.highcharts.com/highcharts.js"></script>    
   <script src="https://rawgithub.com/highslide-software/draggable-legend/master/draggable-legend.js"></script>
   <script src="http://code.highcharts.com/highcharts-more.js"></script>
   <script src="http://code.highcharts.com/modules/solid-gauge.js"></script>
   <script src="../../js/jspdf.debug.js"></script>
   <script src="http://cdnjs.cloudflare.com/ajax/libs/jspdf/0.9.0rc1/jspdf.js"></script>

</head>

<body>

<script type="text/javascript">


/**
 * Dark theme for Highcharts JS
 * @author Torstein Honsi
 */

// Load the fonts


Highcharts.createElement('link', {
	href: 'https://fonts.googleapis.com/css?family=Raleway',
	rel: 'stylesheet',
	type: 'text/css'
}, null, document.getElementsByTagName('head')[0]);

// Add the background image to the container
Highcharts.wrap(Highcharts.Chart.prototype, 'getContainer', function (proceed) {
	proceed.call(this);
	this.container.style.background = 'url(http://www.highcharts.com/samples/graphics/sand.png)';
});


Highcharts.theme = {
	colors: ["#f45b5b", "#8085e9", "#8d4654", "#7798BF", "#aaeeee", "#ff0066", "#eeaaee",
		"#55BF3B", "#DF5353", "#7798BF", "#aaeeee"],
	chart: {
		backgroundColor: null,
		style: {
			fontFamily: "Signika, serif"
		}
	},
	title: {
		style: {
			color: 'black',
			fontSize: '16px',
			fontWeight: 'bold'
		}
	},
	subtitle: {
		style: {
			color: 'black'
		}
	},
	tooltip: {
		borderWidth: 0
	},
	legend: {
		itemStyle: {
			fontWeight: 'bold',
			fontSize: '13px'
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
			shadow: true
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
Highcharts.setOptions({
		lang: {
			decimalPoint: ',',
			thousandsSep: '.'
		}
	});
	
    $('#grafic_linies').highcharts({
		chart: {
			
			marginTop:100,
			style: {
            fontFamily: 'Raleway'
        }
		},
		credits: {
            text: 'impulsabalears.org',
            href: 'http://www.impulsabalears.org',
			enabled:false
        },
        title: {
            text: '<?php echo $result["grafic_linia_titol_grafic"];?>',
            x: -20 //center
        },
        subtitle: {
            text: '',
            x: -20
        },
        xAxis: {
            title: {
                text: '<?php echo $result['grafic_linia_llegenda_x']; ?>',
            },categories: [<?php if($result['grafic_linia_mesos_linia_1']!=''){echo '\''.str_replace(',','\',\'',$result["grafic_linia_mesos_linia_1"]).'\'';}else if($result['grafic_linia_trimestres_linia_1']!=''){echo '\''.str_replace(',','\',\'',$result["grafic_linia_trimestres_linia_1"]).'\'';}else if($result['grafic_linia_anys_linia_1']!=''){echo '\''.str_replace(',','\',\'',$result["grafic_linia_anys_linia_1"]).'\'';} ?>]
        },
        yAxis: {
            title: {
                text: '<?php echo $result['grafic_linia_llegenda_y']; ?>'
            },
            plotLines: [{
                value: 0,
                width: 1,
                color: '#808080'
            }]
        },
        tooltip: {
            valueSuffix: '%'
        },
        legend: {
            layout: 'vertical',
            backgroundColor: '#fafafa',
            align: 'right',
            verticalAlign: 'top',
            y: 10,
            x: -10,
            borderWidth: 1,
			borderColor:'#ffa101',
            borderRadius: 3,
            /*title: {
                text: 'Leyenda'
            },*/
            floating: true,
            draggable: true,
            zIndex: 20
        },
		plotOptions: {
            series: {
                marker: {
                    fillColor: '#FFFFFF',
                    lineWidth: 1,
                    lineColor: null // inherit from series
                },
				events: {
					legendItemClick: function () {
						return false; 
					}
        		}
            }
        },
		colors: ['#ffa101', '#444444', '#cccccc', '#ffdea1','#ff6c00'],
        series: [
			<?php  
			
				echo "{ name: '".$result['grafic_linia_nom_linia_1']."',";
			
			if($result['grafic_linia_valors_mesos_linia_1']!=''){
				echo "data: [".$result['grafic_linia_valors_mesos_linia_1']."]
					 } ";
			
			}else if($result['grafic_linia_valors_trimestres_linia_1']!=''){
				echo "data: [".$result['grafic_linia_valors_trimestres_linia_1']."]
					 } ";
			
			}else if($result['grafic_linia_valors_anys_linia_1']!=''){
				echo "data: [".$result['grafic_linia_valors_anys_linia_1']."]
					 } ";
			
			}
			
			
			/*//SELECTOR 1
			if($result['selector_1_linia_1_nom']!=''){
				echo ",{ name: '".$result['selector_1_linia_1_nom']."',
            			data: [".$result['selector_1_linia_1_valors_mesos']."],
						visible: false,
						showInLegend: false,
						id:'5_Meses'
        		 	 } ";
			}
			if($result['selector_1_linia_2_nom']!=''){
				echo ",{ name: '".$result['selector_1_linia_2_nom']."',
            			data: [".$result['selector_1_linia_2_valors_mesos']."],
						visible: false,
						showInLegend: false,
						id:'6_Meses'
        		 	 } ";
			}
			if($result['selector_1_linia_3_nom']!=''){
				echo ",{ name: '".$result['selector_1_linia_3_nom']."',
            			data: [".$result['selector_1_linia_3_valors_mesos']."],
						visible: false,
						showInLegend: false,
						id:'7_Meses'
        		 	 } ";
			}
			if($result['selector_1_linia_4_nom']!=''){
				echo ",{ name: '".$result['selector_1_linia_4_nom']."',
            			data: [".$result['selector_1_linia_4_valors_mesos']."],
						visible: false,
						showInLegend: false,
						id:'8_Meses'
        		 	 } ";
			}
			
			//SELECTOR 2
			if($result['selector_2_linia_1_nom']!=''){
				echo ",{ name: '".$result['selector_2_linia_1_nom']."',
            			data: [".$result['selector_2_linia_1_valors_mesos']."],
						visible: false,
						showInLegend: false,
						id:'1_Meses'
        		 	 } ";
			}
			if($result['selector_2_linia_2_nom']!=''){
				echo ",{ name: '".$result['selector_2_linia_2_nom']."',
            			data: [".$result['selector_2_linia_2_valors_mesos']."],
						visible: false,
						showInLegend: false,
						id:'2_Meses'
        		 	 } ";
			}
			if($result['selector_2_linia_3_nom']!=''){
				echo ",{ name: '".$result['selector_2_linia_3_nom']."',
            			data: [".$result['selector_2_linia_3_valors_mesos']."],
						visible: false,
						showInLegend: false,
						id:'3_Meses'
        		 	 } ";
			}
			if($result['selector_2_linia_4_nom']!=''){
				echo ",{ name: '".$result['selector_2_linia_4_nom']."',
            			data: [".$result['selector_2_linia_4_valors_mesos']."],
						visible: false,
						showInLegend: false,
						id:'4_Meses'
        		 	 } ";
			}
			
			if($result['selector_2_linia_1_nom']!=''){
				echo ",{ name: '".$result['selector_2_linia_1_nom']."',
            			data: [".$result['selector_2_linia_1_valors_trimestres']."],
						visible: false,
						showInLegend: false,
						id:'1_Trimestres'
        		 	 } ";
			}
			if($result['selector_2_linia_2_nom']!=''){
				echo ",{ name: '".$result['selector_2_linia_2_nom']."',
            			data: [".$result['selector_2_linia_2_valors_trimestres']."],
						visible: false,
						showInLegend: false,
						id:'2_Trimestres'
        		 	 } ";
			}
			if($result['selector_2_linia_3_nom']!=''){
				echo ",{ name: '".$result['selector_2_linia_3_nom']."',
            			data: [".$result['selector_2_linia_3_valors_trimestres']."],
						visible: false,
						showInLegend: false,
						id:'3_Trimestres'
        		 	 } ";
			}
			if($result['selector_2_linia_4_nom']!=''){
				echo ",{ name: '".$result['selector_2_linia_4_nom']."',
            			data: [".$result['selector_2_linia_4_valors_trimestres']."],
						visible: false,
						showInLegend: false,
						id:'4_Trimestres'
        		 	 } ";
			}
			
			if($result['selector_2_linia_1_nom']!=''){
				echo ",{ name: '".$result['selector_2_linia_1_nom']."',
            			data: [".$result['selector_2_linia_1_valors_anys']."],
						visible: false,
						showInLegend: false,
						id:'1_Años'
        		 	 } ";
			}
			if($result['selector_2_linia_2_nom']!=''){
				echo ",{ name: '".$result['selector_2_linia_2_nom']."',
            			data: [".$result['selector_2_linia_2_valors_anys']."],
						visible: false,
						showInLegend: false,
						id:'2_Años'
        		 	 } ";
			}
			if($result['selector_2_linia_3_nom']!=''){
				echo ",{ name: '".$result['selector_2_linia_3_nom']."',
            			data: [".$result['selector_2_linia_3_valors_anys']."],
						visible: false,
						showInLegend: false,
						id:'3_Años'
        		 	 } ";
			}
			if($result['selector_2_linia_4_nom']!=''){
				echo ",{ name: '".$result['selector_2_linia_4_nom']."',
            			data: [".$result['selector_2_linia_4_valors_anys']."],
						visible: false,
						showInLegend: false,
						id:'4_Años'
        		 	 } ";
			}*/
			?>
           ]
    });
	
	var chart = $('#grafic_linies').highcharts();
    
	<?php if($result['grafic_linia_valors_mesos_linia_1']!=''){?>
	//BOTÓ MES GRÀFIC
	$('#boto_mes').click(function () {
   
		<?php 
			for($i=1;$i<10;$i++){
				
				if($result['grafic_linia_valors_mesos_linia_'.($i+1).'']!=''){
					
					echo 'chart.series['.$i.'].setData(['.$result['selector_2_linia_'.($i+1).'_valors_mesos'].'] );';
				}
			}
			echo 'chart.series[0].setData(['.$result['grafic_linia_valors_mesos_linia_1'].'] );';
		 ?>
		Highcharts.charts[0].xAxis[0].update({categories:[<?php echo  '\''.str_replace(',','\',\'',$result["grafic_linia_mesos_linia_1"]).'\''; ?>]}, true);
		
		setTimeout(function() {chart.series[1].remove();}, 100);
		<?php 
		
		
		for($i=0;$i<10;$i++){
			echo 'chart.series['.$i.'].update({
                type: "line"
            });';
			
			
			echo 'chart.xAxis['.$i.'].update({
				title:{
					text:"Meses"
				}
			});';
		}
		 ?>
		 
		/*  setTimeout(function() {
      var chart = $("#grafic_linies").highcharts();
      chart.series[0].remove();
      setTimeout(function() {
        chart.addSeries({
          data: data
        });
      }, 2000);
    }, 1000);*/
		 
    });
	

   <?php } ?>
	<?php if($result['grafic_linia_valors_trimestres_linia_1']!=''){?>
	
	//BOTÓ TRIMESTRE GRÀFIC
    $('#boto_trimestre').click(function () {
    
        <?php 
			for($i=1;$i<10;$i++){
				if($result['grafic_linia_valors_trimestres_linia_'.($i+1).'']!=''){
					
					echo 'chart.series['.$i.'].setData(['.$result['selector_2_linia_'.($i+1).'_valors_trimestres'].'] );';
				}
			}
			echo 'chart.series[0].setData(['.$result['grafic_linia_valors_trimestres_linia_1'].'] );';
		 ?>
		Highcharts.charts[0].xAxis[0].update({categories:[<?php echo  '\''.str_replace(',','\',\'',$result["grafic_linia_trimestres_linia_1"]).'\''; ?>]}, true);
		
		setTimeout(function() {chart.series[1].remove();}, 100);
		<?php 
		
		
		for($i=0;$i<10;$i++){
			echo 'chart.series['.$i.'].update({
                type: "line"
            });';
			
			echo 'chart.xAxis['.$i.'].update({
				title:{
					text:"Trimestres"
				}
			});';
		}
		 ?>
		
		
	
    });
	
	<?php } ?>
	<?php if($result['grafic_linia_valors_anys_linia_1']!=''){?>
	//BOTÓ ANY GRÀFIC
	$('#boto_any').click(function () {
       
        <?php 
			for($i=1;$i<10;$i++){
				if($result['grafic_linia_valors_anys_linia_'.($i+1).'']!=''){
				
					echo 'chart.series['.$i.'].setData(['.$result['selector_2_linia_'.($i+1).'_valors_anys'].'] );';
				}
			}
			echo 'chart.series[0].setData(['.$result['grafic_linia_valors_anys_linia_1'].'] );';
		 ?>
		Highcharts.charts[0].xAxis[0].update({categories:[<?php echo  '\''.str_replace(',','\',\'',$result["grafic_linia_anys_linia_1"]).'\''; ?>]}, true);
		
		setTimeout(function() {chart.series[1].remove();}, 100);
		
		<?php 
		
		
		for($i=0;$i<10;$i++){
			
			echo 'chart.series['.$i.'].update({
                type: "column"
            });';
			
			echo 'chart.xAxis['.$i.'].update({
				title:{
					text:"Años"
				}
			});';
		}
		 ?>
		
    });
	
	
});

<?php } ?>

// add a "", to the array if you will have a 0th option of "please select"
var fieldValues = ["1", "2", "3", "4"]; // notice no comma on the last item


window.onload=function() {  
  document.getElementById("select1").onchange=function(){ 
    document.getElementById("field1").innerHTML=fieldValues[this.selectedIndex];
  }  
  document.getElementById("select1").onchange(); // now set it.
}  
    


		   

</script>

<div class="modal fade" id="modal_fonts" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="vertical-alignment-helper">
        <div class="modal-dialog vertical-align-center">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span>

                    </button>
                     <h4 class="modal-title" id="myModalLabel"><?php if($result["idioma"]=='2'){ echo "Fuentes consultadas";}else{echo "Fonts consultades";}?>: </h4>

                </div>
                <div class="modal-body"><?php echo $result["article_summary"];?></div>
                <!--<div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-dismiss="modal">[X]</button>
                    
                </div>-->
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_ajuda_acc_1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="vertical-alignment-helper">
        <div class="modal-dialog vertical-align-center">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span>

                    </button>
                     <h4 class="modal-title" id="myModalLabel">Informaci&oacute; important: </h4>

                </div>
                <div class="modal-body"><?php echo $result["accelerador_ajuda"];?></div>
                <!--<div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-dismiss="modal">[X]</button>
                    
                </div>-->
            </div>
        </div>
    </div>
</div>

    <div class="contingut" id="contingut_<?php echo $result["id"];?>" style="background:#FBFBFB;">
        <div id="capsalera" class="capsalera">
        <?php
		
		$html = '<div class="contingut" id="contingut_'.$result["id"].'" style="background:#FBFBFB;">
        <div id="capsalera" class="capsalera">';
		
		$valors_trimestres = substr_count($result['grafic_linia_valors_trimestres_linia_1'],',');
				$linies_anys = ($valors_trimestres+1)/4;
				$colocar=0;
				$any_grafic=substr($result['grafic_linia_anys_linia_1'],0,4);
				//echo '<div id="grafic_linies_anys_trimestre" class="grafic_linies_anys_trimestre">';
				$html .= '<div id="grafic_linies_anys_trimestre" class="grafic_linies_anys_trimestre">';;
				for($linia=0;$linia < $linies_anys; $linia++){
					if($linia==($linies_anys-1)){
						//echo '<div style="width:'.($mida_taula*0.94)/$linies_anys.'px; position:absolute; border-top:1px solid #999; left:'.($colocar*0.94).'px; bottom:0px;">'.($any_grafic+$linia).'</div>';
						$html .= '<div style="width:'.($mida_taula*0.94)/$linies_anys.'px; position:absolute; border-top:1px solid #999; left:'.($colocar*0.94).'px; bottom:0px;">'.($any_grafic+$linia).'</div>';
					}else{
						//echo '<div style="width:'.($mida_taula*0.91)/$linies_anys.'px; position:absolute; border-top:1px solid #999; left:'.($colocar*0.94).'px; bottom:0px;">'.($any_grafic+$linia).'</div>';
						$html .= '<div style="width:'.($mida_taula*0.91)/$linies_anys.'px; position:absolute; border-top:1px solid #999; left:'.($colocar*0.94).'px; bottom:0px;">'.($any_grafic+$linia).'</div>';
					}
					$colocar += $mida_taula/$linies_anys;
				}
				//echo '</div>';
				$html .= '</div>';
				
			$date = new DateTime($result["article_date"]);
			
			
           //echo '<div style=" float:left; width:750px; height:80px; padding-left:20px; color:#ffa101"><h1>'.$result["article_title"].'</h1></div>';
		   $html .= '<div style=" float:left; width:750px; height:80px; padding-left:20px; color:#ffa101"><h1>'.$result["article_title"].'</h1></div>';
		   //echo '<div style=" float:right; border-left: 1px dashed #444; width:315px; height:80px; padding-left:20px; text-align:right; color:#444"><p>';
		   $html .= '<div style=" float:right; border-left: 1px dashed #444; width:315px; height:80px; padding-left:20px; text-align:right; color:#444"><p>';
		    if($result["idioma"]=='2'){ //echo "Actualizado"; 
			$html .= "Actualizado";
			}else{
			//echo "Actualitzat"; 
			$html .= "Actualitzat";}
		   //echo ': '.$date->format('d/m/Y').'<br><a href="#modal_fonts" data-toggle="modal" data-target="#modal_fonts" style="color:#ffa101">';
		   $html .= ': '.$date->format('d/m/Y').'<br><a href="#modal_fonts" data-toggle="modal" data-target="#modal_fonts" style="color:#ffa101">';
		   if($result["idioma"]=='2'){ 
		   //echo "Fuentes"; 
		   $html .="Fuentes";
		   }else{
		   //echo "Fonts"; 
		   $html .="Fonts";}
		   //echo '</a></p></div>';
		   $html .= '</a></p></div>';
        ?>
        </div>
        <?php 
		if($result["cercle_files"]!=''){
			//echo '<div id="cercle_valor" class="cercle_valor"><center><br><br><br><br>';
			$html .= '<div id="cercle_valor" class="cercle_valor"><center><br><br><br><br>';
			//echo '<span style="font-size:36px">'.$result["cercle_valor"].'</span><br>';
			$html .= '<span style="font-size:36px">'.$result["cercle_valor"].'</span><br>';
			//echo $result["cercle_titol"].'<br>';
			//echo '<span style="font-size:12px">'.$result["cercle_periode"].'</span>';
			$html .= '<span style="font-size:12px">'.$result["cercle_periode"].'</span>';
			//echo '</center></div>';
			$html .= '</center></div>';
		}
		
        if($result["text_horitzontal_files"]!=''){
			//echo '<div id="taula_0" class="taula_0">'.str_replace('<th>','<th data-sortable="true">',str_replace('<td>','<td class="filterable-cell">',str_replace('<table>','<table class="table table-striped" id="taula0">',$result["text_horitzontal"]))).'</div>';
			$html .= '<div id="taula_0" class="taula_0">'.str_replace('<th>','<th data-sortable="true">',str_replace('<td>','<td class="filterable-cell">',str_replace('<table>','<table class="table table-striped" id="taula0">',$result["text_horitzontal"]))).'</div>';
		}
        if($result["taula_1_files"]!=''){
			//echo '<div id="taula_1" class="taula_1">'.str_replace('<th>','<th data-sortable="true">',str_replace('<td>','<td class="filterable-cell">',str_replace('<table>','<table class="table table-striped" id="taula1">',$result["taula_1"]))).'</div>';
			$html .= '<div id="taula_1" class="taula_1">'.str_replace('<th>','<th data-sortable="true">',str_replace('<td>','<td class="filterable-cell">',str_replace('<table>','<table class="table table-striped" id="taula1">',$result["taula_1"]))).'</div>';
		}
		
        if($result["taula_2_files"]!=''){
			//echo '<div id="taula_2" class="taula_2">'.str_replace('<th>','<th data-sortable="true">',str_replace('<td>','<td class="filterable-cell">',str_replace('<table>','<table class="table table-striped" id="taula2">',$result["taula_2"]))).'</div>';
			$html .= '<div id="taula_2" class="taula_2">'.str_replace('<th>','<th data-sortable="true">',str_replace('<td>','<td class="filterable-cell">',str_replace('<table>','<table class="table table-striped" id="taula2">',$result["taula_2"]))).'</div>';
		}
		
		if($result["peu"]!=''){
			$mida_peu = substr_count($result['peu'],'<p>');
			if($mida_peu > 1){
				//echo '<div id="peu_gros" class="peu_gros">'.$result["peu"].'</div>';
				$html .= '<div id="peu_gros" class="peu_gros">'.$result["peu"].'</div>';
			}else{
				//echo '<div id="peu" class="peu">'.$result["peu"].'</div>';
				$html .= '<div id="peu" class="peu">'.$result["peu"].'</div>';
			}
		}
		
		if($result["accelerador_files"]!=''){
			$valors_acc_1 = substr_count($result['accelerador_valors'],',');
			/*echo '<a href="#" class="btn_ajuda_acc_1 btn_ajuda">?<span>'.$result['accelerador_ajuda'].'</span></a>
				<div id="accelerador_1" class="accelerador_1"></div>
				<div id="barra_accelerador_1" class="barra_accelerador_1"><center>
				
				<div id="any_slide1" style="font-size:12px;color:#999;">'.$result['accelerador_maxim'].'</div>
					<input id="slide1" type="range" min="0" max="'.$valors_acc_1.'" step="1" value="'.$valors_acc_1.'" style="width:90%" onchange="updateSlider1(this.value)">
					
					<div id="valor_inicial_slide1" style=" margin-top:-30px;font-size:12px; float:left; margin-left:20px;">'.$result['accelerador_minim'].'</div>
					<div id="valor_final_slide1" style=" margin-top:-30px;font-size:12px; float:right; margin-right:20px;">'.$result['accelerador_maxim'].'</div>
 				</center></div>';*/
				$html .= '<a href="#" class="btn_ajuda_acc_1 btn_ajuda">?<span>'.$result['accelerador_ajuda'].'</span></a>
				<div id="accelerador_1" class="accelerador_1"></div>
				<div id="barra_accelerador_1" class="barra_accelerador_1"><center>
				
				<div id="any_slide1" style="font-size:12px;color:#999;">'.$result['accelerador_maxim'].'</div>
					<input id="slide1" type="range" min="0" max="'.$valors_acc_1.'" step="1" value="'.$valors_acc_1.'" style="width:90%" onchange="updateSlider1(this.value)">
					
					<div id="valor_inicial_slide1" style=" margin-top:-30px;font-size:12px; float:left; margin-left:20px;">'.$result['accelerador_minim'].'</div>
					<div id="valor_final_slide1" style=" margin-top:-30px;font-size:12px; float:right; margin-right:20px;">'.$result['accelerador_maxim'].'</div>
 				</center></div>';
		}
		
		if($result["accelerador_files_2"]!=''){
			$valors_acc_2 = substr_count($result['accelerador_valors'],',');
			/*echo '<a href="#" class="btn_ajuda_acc_2 btn_ajuda">?<span>'.$result['accelerador_ajuda_2'].'</span></a>
				<div id="accelerador_2" class="accelerador_2"></div>
				<div id="barra_accelerador_2" class="barra_accelerador_2"><center>
					<div id="any_slide2" style="font-size:12px;color:#999;">'.$result['accelerador_maxim_2'].'</div>
					<input id="slide2" type="range" min="0" max="'.$valors_acc_2.'" step="1" value="'.$valors_acc_2.'" style="width:90%" onchange="updateSlider2(this.value)">
					
					<div id="valor_inicial_slide2" style=" margin-top:-30px;font-size:12px; float:left; margin-left:20px;">'.$result['accelerador_minim_2'].'</div>
					<div id="valor_final_slide2" style=" margin-top:-30px;font-size:12px; float:right; margin-right:20px;">'.$result['accelerador_maxim_2'].'</div>
 				</center></div>';*/
				$html .= '<a href="#" class="btn_ajuda_acc_2 btn_ajuda">?<span>'.$result['accelerador_ajuda_2'].'</span></a>
				<div id="accelerador_2" class="accelerador_2"></div>
				<div id="barra_accelerador_2" class="barra_accelerador_2"><center>
					<div id="any_slide2" style="font-size:12px;color:#999;">'.$result['accelerador_maxim_2'].'</div>
					<input id="slide2" type="range" min="0" max="'.$valors_acc_2.'" step="1" value="'.$valors_acc_2.'" style="width:90%" onchange="updateSlider2(this.value)">
					
					<div id="valor_inicial_slide2" style=" margin-top:-30px;font-size:12px; float:left; margin-left:20px;">'.$result['accelerador_minim_2'].'</div>
					<div id="valor_final_slide2" style=" margin-top:-30px;font-size:12px; float:right; margin-right:20px;">'.$result['accelerador_maxim_2'].'</div>
 				</center></div>';
		}
		
		if($result["grafic_linia_files"]!=''){
			//echo '<a href="#" class="btn_ajuda_grafic_linies btn_ajuda">?<span>'.$result['grafic_linia_ajuda'].'</span></a>';
			$html .= '<a href="#" class="btn_ajuda_grafic_linies btn_ajuda">?<span>'.$result['grafic_linia_ajuda'].'</span></a>';
			if($result['grafic_linia_nom_linia_1']!=''){
				//echo '<div id="llegenda_temps" class="llegenda_temps" style=" z-index:200"></div>';
				$html .= '<div id="llegenda_temps" class="llegenda_temps" style=" z-index:200"></div>';
			}
			if($result['grafic_linia_valors_mesos_linia_1']!=''){
				//echo '<button id="boto_mes" class="grafic_linies_boto_mes" style=" z-index:200"></button>';
				$html .= '<button id="boto_mes" class="grafic_linies_boto_mes" style=" z-index:200"></button>';
			}
			if($result['grafic_linia_valors_trimestres_linia_1']!=''){
				
				//echo '<button id="boto_trimestre" class="grafic_linies_boto_trimestre" title="trimestres" style=" z-index:200"></button>';
				$html .= '<button id="boto_trimestre" class="grafic_linies_boto_trimestre" title="trimestres" style=" z-index:200"></button>';
				
			}
			 if($result['grafic_linia_valors_anys_linia_1']!=''){
				//echo '<button id="boto_any" class="grafic_linies_boto_any" style=" z-index:200"></button>';
				$html .= '<button id="boto_any" class="grafic_linies_boto_any" style=" z-index:200"></button>';
			}
			if($result['selector_1_titol']!=''){
				/*echo '<div id="llegenda_selector_1" class="llegenda_selector_1" style=" z-index:200"></div>
					  <div id="capa_selector_1" class="capa_selector_1" style=" z-index:200">
					  <form>
						  <select class="form-control" style=" width:150px;" id="select_1">
							<option value="0">';*/
				$html .= '<div id="llegenda_selector_1" class="llegenda_selector_1" style=" z-index:200"></div>
					  <div id="capa_selector_1" class="capa_selector_1" style=" z-index:200">
					  <form>
						  <select class="form-control" style=" width:150px;" id="select_1">
							<option value="0">';
							
							if($result["grafic_linia_nom_linia_1"]!=''){
								//echo $result["grafic_linia_nom_linia_1"];
								$html .= $result["grafic_linia_nom_linia_1"];
							}else if($result["grafic_linia_nom_linia_2"]!=''){
								//echo $result["grafic_linia_nom_linia_2"];
								$html .= $result["grafic_linia_nom_linia_2"];
							}else if($result["grafic_linia_nom_linia_3"]!=''){
								//echo $result["grafic_linia_nom_linia_3"];
								$html .= $result["grafic_linia_nom_linia_3"];
							}else if($result["grafic_linia_nom_linia_4"]!=''){
								//echo $result["grafic_linia_nom_linia_4"];
								$html .= $result["grafic_linia_nom_linia_4"];
							}
							//echo '</option>';
							$html .= '</option>';
							if($result["selector_1_linia_1_nom"]!=''){
								//echo '<option value="1'.$result["selector_1_linia_1_nom"].'">'.$result["selector_1_linia_1_nom"].'</option>';
								$html .= '<option value="1'.$result["selector_1_linia_1_nom"].'">'.$result["selector_1_linia_1_nom"].'</option>';
							}
								if($result["selector_1_linia_2_nom"]!=''){
							//echo '<option value="2'.$result["selector_1_linia_2_nom"].'">'.$result["selector_1_linia_2_nom"].'</option>';
							$html .= '<option value="2'.$result["selector_1_linia_2_nom"].'">'.$result["selector_1_linia_2_nom"].'</option>';
							}
								if($result["selector_1_linia_3_nom"]!=''){
							//echo '<option value="3'.$result["selector_1_linia_3_nom"].'">'.$result["selector_1_linia_3_nom"].'</option>';
							$html .= '<option value="3'.$result["selector_1_linia_3_nom"].'">'.$result["selector_1_linia_3_nom"].'</option>';
							}
							if($result["selector_1_linia_4_nom"]!=''){
								//echo '<option value=4"'.$result["selector_1_linia_4_nom"].'">'.$result["selector_1_linia_4_nom"].'</option>';
								$html .= '<option value=4"'.$result["selector_1_linia_4_nom"].'">'.$result["selector_1_linia_4_nom"].'</option>';
							}
						  //echo '</select></form></div>';
					  $html .= '</select></form></div>';
			}
			if($result['selector_2_titol']!=''){
				/*echo '<div id="llegenda_selector_2" class="llegenda_selector_2" style=" z-index:200"></div>
				<div id="capa_selector_2" class="capa_selector_2" style=" z-index:200">
					  <form>
						  <select class="form-control" style=" width:150px;"  id="select_2">
						    <option value="0">';*/
				$html .= '<div id="llegenda_selector_2" class="llegenda_selector_2" style=" z-index:200"></div>
				<div id="capa_selector_2" class="capa_selector_2" style=" z-index:200">
					  <form>
						  <select class="form-control" style=" width:150px;"  id="select_2">
						    <option value="0">';
							
							if($result["grafic_linia_nom_linia_1"]!=''){
								//echo $result["grafic_linia_nom_linia_1"];
								$html .= $result["grafic_linia_nom_linia_1"];
							}else if($result["grafic_linia_nom_linia_2"]!=''){
								//echo $result["grafic_linia_nom_linia_2"];
								$html .= $result["grafic_linia_nom_linia_2"];
							}else if($result["grafic_linia_nom_linia_3"]!=''){
								//echo $result["grafic_linia_nom_linia_3"];
								$html .= $result["grafic_linia_nom_linia_3"];
							}else if($result["grafic_linia_nom_linia_4"]!=''){
								//echo $result["grafic_linia_nom_linia_4"];
								$html .= $result["grafic_linia_nom_linia_4"];
							}
							//echo '</option>';
							$html .= '</option>';
							if($result["selector_2_linia_1_nom"]!=''){
								//echo '<option value="1'.$result["selector_2_linia_1_nom"].'">'.$result["selector_2_linia_1_nom"].'</option>';
								$html .= '<option value="1'.$result["selector_2_linia_1_nom"].'">'.$result["selector_2_linia_1_nom"].'</option>';
							}
								if($result["selector_2_linia_2_nom"]!=''){
							//echo '<option value="2'.$result["selector_2_linia_2_nom"].'">'.$result["selector_2_linia_2_nom"].'</option>';
							$html .= '<option value="2'.$result["selector_2_linia_2_nom"].'">'.$result["selector_2_linia_2_nom"].'</option>';
							}
								if($result["selector_2_linia_3_nom"]!=''){
							//echo '<option value="3'.$result["selector_2_linia_3_nom"].'">'.$result["selector_2_linia_3_nom"].'</option>';
							$html .= '<option value="3'.$result["selector_2_linia_3_nom"].'">'.$result["selector_2_linia_3_nom"].'</option>';
							}
							if($result["selector_2_linia_4_nom"]!=''){
								//echo '<option value="4'.$result["selector_2_linia_4_nom"].'">'.$result["selector_2_linia_4_nom"].'</option>';
								$html .= '<option value="4'.$result["selector_2_linia_4_nom"].'">'.$result["selector_2_linia_4_nom"].'</option>';
							}
						  //echo '</select></form></div>';
					  $html .= '</select></form></div>';
			}
			
			//echo '<div id="grafic_linies" class="grafic_linies"></div>';
			$html .= '<div id="grafic_linies" class="grafic_linies"></div>';
		}
		
			$html .= '</div>';
		?>
        
    </div>
    <?php echo $html;?>
<script language="JavaScript">


$(function () {

Highcharts.setOptions({
		lang: {
			decimalPoint: ',',
			thousandsSep: '.'
		}
	});
	
    var gaugeOptions = {

        chart: {
            type: 'solidgauge',
			style: {
            fontFamily: 'Raleway'
        }
        },
		credits: {
            text: 'impulsabalears.org',
            href: 'http://www.impulsabalears.org'
        },

        title: null,

        pane: {
            center: ['50%', '85%'],
            size: '140%',
            startAngle: -90,
            endAngle: 90,
            background: {
                backgroundColor:  '#444',
                innerRadius: '60%',
                outerRadius: '100%',
                shape: 'arc'
            }
        },

        tooltip: {
            enabled: false
        },

        // the value axis
        yAxis: {
            stops: [
                [0.1, '#ffa101'], // green
                [0.5, '#ffa101'], // yellow
                [0.9, '#ffa101'] // red
            ],
            lineWidth: 0,
            minorTickInterval: null,
            tickPixelInterval: 400,
            tickWidth: 0,
            title: {
                y: -70
            },
            labels: {
                y: 16
            }
        },

        plotOptions: {
            solidgauge: {
                dataLabels: {
                    y: 5,
                    borderWidth: 0,
                    useHTML: true
                }
            }
        }
    };

    // The speed gauge
    $('#accelerador_1').highcharts(Highcharts.merge(gaugeOptions, {
        yAxis: {
            min: 0,
            max: 100,
			labels: {
                enabled: false
            },
            title: {
				y: -80,
                text: '<?php echo $result["accelerador_concepte"];?>'
            }
        },

        credits: {
            enabled: false
        },

        series: [{
            name: '<?php echo $result["accelerador_concepte"];?>',
            data: [<?php echo $result["accelerador_valor"]; ?>],
            dataLabels: {
                /*format: '<div style="text-align:center"><span style="font-size:25px;color:' +
                    ((Highcharts.theme && Highcharts.theme.contrastTextColor) || 'black') + '">{y}</span><br/>' +
                       '<span style="font-size:12px;color:#999">km/h</span></div>'*/
			   format: '<div style="text-align:center"><span style="font-size:25px;color:#000">{point.y:,.1f}%</span><br/>' +
			   '</div>'
            },
            tooltip: {
                valueSuffix: '%'
            }
        }]

    }));

    // The RPM gauge
    $('#accelerador_2').highcharts(Highcharts.merge(gaugeOptions, {
        yAxis: {
            min: 0,
            max: 100,
			labels: {
                enabled: false
            },
            title: {
				y: -80,
                text: '<?php echo $result["accelerador_concepte_2"]; ?>'
            }
        },

        credits: {
            enabled: false
        },

        series: [{
            name: '<?php echo $result["accelerador_concepte_2"];?>',
            data: [<?php echo $result["accelerador_valor_2"]; ?>],
            dataLabels: {
                /*format: '<div style="text-align:center"><span style="font-size:25px;color:' +
                    ((Highcharts.theme && Highcharts.theme.contrastTextColor) || 'black') + '">{y:.1f}</span><br/>' +
                       '<span style="font-size:12px;color:#999">* 1000 / min</span></div>'*/
				format: '<div style="text-align:center"><span style="font-size:25px;color:#000">{point.y:,.1f}%</span><br/>' +
                       '</div>'
            },
            tooltip: {
                valueSuffix: '%'
            }
        }]

    }));



});

// Change the selector if needed
var $table = $('table.scroll'),
    $bodyCells = $table.find('tbody tr:first').children(),
    colWidth;

// Adjust the width of thead cells when window resizes
$(window).resize(function() {
    // Get the tbody columns width array
    colWidth = $bodyCells.map(function() {
        return $(this).width();
    }).get();
    
    // Set the width of thead columns
    $table.find('thead tr').children().each(function(i, v) {
        $(v).width(colWidth[i]);
    });    
}).resize(); // Trigger resize handler


</script>

<script type="text/javascript">
$(function() {
    var colCount = 0;
    $('.taula_0 tr:nth-child(1) td').each(function () {
        if ($(this).attr('colspan')) {
            colCount += +$(this).attr('colspan');
        } else {
            colCount++;
        }
    });
    //alert(colCount);
	$(".taula_0 tbody td").css("width", ""+(100/colCount)+"%");
	$('#taula0 th').css("width",""+(100/colCount)+"%");

});

$(function() {
    var colCount1 = 0;
    $('.taula_1 tr:nth-child(1) td').each(function () {
        if ($(this).attr('colspan')) {
            colCount1 += +$(this).attr('colspan');
        } else {
            colCount1++;
        }
    });
    //alert(colCount);
	$(".taula_1 tbody td").css("width", ""+(100/colCount1)+"%");
	$('#taula1 th').css("width",""+(100/colCount1)+"%");
});

$(function() {
    var colCount2 = 0;
    $('.taula_2 tr:nth-child(1) td').each(function () {
        if ($(this).attr('colspan')) {
            colCount2 += +$(this).attr('colspan');
        } else {
            colCount2++;
        }
    });
    //alert(colCount);
	$(".taula_2 tbody td").css("width", ""+(100/colCount2)+"%");
	$('#taula2 th').css("width",""+(100/colCount2)+"%");
});

$('th').css("background-color","#444444");
$('th').css("color","#fff");



</script>
<div style="float:right">
  <!-- Trigger the modal with a button -->
  <button type="button" class="btn btn-info btn-lg" data-toggle="modal" id="myModal_button" data-target="#myModal2" style="display:none">Open Small Modal</button>

  <!-- Modal -->
  <div class="modal fade" id="myModal2" role="dialog">
    <div class="modal-dialog modal-sm">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Error en la configuració del <i>dashboard</i>.</h4>
        </div>
        <div class="modal-body">
          <p><?php echo $resultat_graella; ?></p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
</div>
<script type="text/javascript">
window.onload = function(){
    var button = document.getElementById('myModal_button');
<?php
	if(($result["peu"]!='' && $suma_quadres==240) || ($result["peu"]!='' && $suma_quadres==260)){
	
	}else if($result["peu"]=='' && $suma_quadres==320){
		
	}else{
		echo 'button.click();';
	}
	
?>
 
};

$('#boto_trimestre').click(function() {
    $('#boto_trimestre').css({
        'background-color': '#ffa101',
		'color':'#fff'
    });	
	$('#boto_mes').css({
        'background-color': '#dedede',
		'color':'#444'
    });
	$('#boto_any').css({
        'background-color': '#dedede',
		'color':'#444'
    });
	$('#grafic_linies_anys_trimestre').css({
        'display': 'block'
    });

    document.getElementById('select_2').selectedIndex = 0;
	document.getElementById('select_1').selectedIndex = 0;
	document.getElementById("llegenda_selector_1").style.fontWeight = "normal";
	document.getElementById("llegenda_selector_2").style.fontWeight = "normal";

});

$('#boto_mes').click(function() {
    $('#boto_mes').css({
        'background-color': '#ffa101',
		'color':'#fff'
    });
	$('#boto_trimestre').css({
        'background-color': '#dedede',
		'color':'#444'
    });
	$('#boto_any').css({
        'background-color': '#dedede',
		'color':'#444'
    });
	$('#grafic_linies_anys_trimestre').css({
        'display': 'none'
    });
	
	document.getElementById('select_2').selectedIndex = 0;
	document.getElementById('select_1').selectedIndex = 0;
	document.getElementById("llegenda_selector_1").style.fontWeight = "normal";
	document.getElementById("llegenda_selector_2").style.fontWeight = "normal";
});

$('#boto_any').click(function() {

	
    $('#boto_any').css({
        'background-color': '#ffa101',
		'color':'#fff'
    });
	$('#boto_trimestre').css({
        'background-color': '#dedede',
		'color':'#444'
    });
	$('#boto_mes').css({
        'background-color': '#dedede',
		'color':'#444'
    });
	$('#grafic_linies_anys_trimestre').css({
        'display': 'none'
    });
	
	document.getElementById('select_2').selectedIndex = 0;
	document.getElementById('select_1').selectedIndex = 0;
	document.getElementById("llegenda_selector_1").style.fontWeight = "normal";
	document.getElementById("llegenda_selector_2").style.fontWeight = "normal";
});

//Selector 1 del gràfic de línies/barres
$( "#select_1" ).change(function() {
	var valor = this.value;
  	var chart = $('#grafic_linies').highcharts();
	var text_x = $(".highcharts-xaxis-title").text();
	var id_select = this.value+'_'+text_x;
	var numero = valor.substring(0, 1);
	
	series = chart.get(id_select);
	document.getElementById("llegenda_selector_1").style.fontWeight = "bold";
	document.getElementById("llegenda_selector_2").style.fontWeight = "normal";
	document.getElementById('select_2').selectedIndex = 0;

	if(text_x=="Meses" && valor !=''){
	
		if(numero==0){
			chart.series[1].remove();
		}else if(numero==1){
			chart.addSeries({
			type: 'line',
            name: valor.substring(1),
			color:'#444444',
            data: [<?php echo $result['selector_1_linia_1_valors_mesos'] ?>]
        	});
			
			
		}else if(numero==2){
			chart.addSeries({
			type: 'line',
            name: valor.substring(1),
			color:'#444444',
            data: [<?php echo $result['selector_1_linia_2_valors_mesos'] ?>]
        	});
		
		}else if(numero==3){
			chart.addSeries({
			type: 'line',
            name: valor.substring(1),
			color:'#444444',
            data: [<?php echo $result['selector_1_linia_3_valors_mesos'] ?>]
        	});
		
		}else if(numero==4){
			chart.addSeries({
			type: 'line',
            name: valor.substring(1),
			color:'#444444',
            data: [<?php echo $result['selector_1_linia_4_valors_mesos'] ?>]
        	});
		
		}
		
		//veure si hi ha dades a la sèrie 2
		var series_mesos = chart.series;
        for( var i = 0, length = series_mesos.length; i < length; i++ ) {
            console.log(series_mesos[i].data.length);
            
        }
		//alert(series_total[2].data.length);
		if(series_mesos[2].data.length>0){
			chart.series[1].remove();
		}

		chart.series[1].update({
			type: "line"
		});
		
		chart.series[2].update({
			type: "line"
		});
		
		if (id_select) {
			series.show();
			series.options.showInLegend = true;
			chart.legend.renderItem(series);
			chart.legend.render();
			
		} else {
			series.hide();
			series.options.showInLegend = false;
			series.legendItem = null;
			chart.legend.destroyItem(series);
			chart.legend.render();
		}
	}

	
	if(text_x=="Trimestres" && valor !=''){

		if(numero==0){
			chart.series[1].remove();	
		}else if(numero==1){
			chart.addSeries({
			type: 'line',
            name: valor.substring(1),
			color:'#444444',
            data: [<?php echo $result['selector_1_linia_1_valors_trimestres'] ?>]
        	});
		}else if(numero==2){
			chart.addSeries({
			type: 'line',
            name: valor.substring(1),
			color:'#444444',
            data: [<?php echo $result['selector_1_linia_2_valors_trimestres'] ?>]
        	});
		
		}else if(numero==3){
			chart.addSeries({
			type: 'line',
            name: valor.substring(1),
			color:'#444444',
            data: [<?php echo $result['selector_1_linia_3_valors_trimestres'] ?>]
        	});
		
		}else if(numero==4){
			chart.addSeries({
			type: 'line',
            name: valor.substring(1),
			color:'#444444',
            data: [<?php echo $result['selector_1_linia_4_valors_trimestres'] ?>]
        	});
		
		}
		
		//veure si hi ha dades a la sèrie 2
		var series_mesos = chart.series;
        for( var i = 0, length = series_mesos.length; i < length; i++ ) {
            console.log(series_mesos[i].data.length);
            
        }
		//alert(series_total[2].data.length);
		if(series_mesos[2].data.length>0){
			chart.series[1].remove();
		}
		
		chart.series[1].update({
			type: "line"
		});
		
		chart.series[2].update({
			type: "line"
		});
		
		if (id_select) {
			series.show();
			series.options.showInLegend = true;
			chart.legend.renderItem(series);
			chart.legend.render();
			
		} else {
			series.hide();
			series.options.showInLegend = false;
			series.legendItem = null;
			chart.legend.destroyItem(series);
			chart.legend.render();
		}
	}
	
	if(text_x=="Años" && valor !=''){

	
		if(numero==0){
			chart.series[1].remove();
		}else if(numero==1){
			chart.addSeries({
			type: 'line',
            name: valor.substring(1),
			color:'#444444',
            data: [<?php echo $result['selector_1_linia_1_valors_anys'] ?>]
        	});
		}else if(numero==2){
			chart.addSeries({
			type: 'line',
            name: valor.substring(1),
			color:'#444444',
            data: [<?php echo $result['selector_1_linia_2_valors_anys'] ?>]
        	});
		
		}else if(numero==3){
			chart.addSeries({
			type: 'line',
            name: valor.substring(1),
			color:'#444444',
            data: [<?php echo $result['selector_1_linia_3_valors_anys'] ?>]
        	});
		
		}else if(numero==4){
			chart.addSeries({
			type: 'line',
            name: valor.substring(1),
			color:'#444444',
            data: [<?php echo $result['selector_1_linia_4_valors_anys'] ?>]
        	});
		
		}
		
	
		chart.series[1].update({
			type: "column"
		});
		
		chart.series[2].update({
			type: "column"
		});
			
		 
		//veure si hi ha dades a la sèrie 2
		var series_mesos = chart.series;
        for( var i = 0, length = series_mesos.length; i < length; i++ ) {
            console.log(series_mesos[i].data.length);
            
        }
		//alert(series_total[2].data.length);
		if(series_mesos[2].data.length>0){
			chart.series[1].remove();
		}
		
		
		if (id_select) {
			series.show();
			series.options.showInLegend = true;
			chart.legend.renderItem(series);
			chart.legend.render();
			
		} else {
			series.hide();
			series.options.showInLegend = false;
			series.legendItem = null;
			chart.legend.destroyItem(series);
			chart.legend.render();
		}
	}
	
});

//Selector 2 del gràfic de línies/barres
$( "#select_2" ).change(function() {
	var valor = this.value;
  	var chart = $('#grafic_linies').highcharts();
	var text_x = $(".highcharts-xaxis-title").text();
	var id_select = this.value+'_'+text_x;
	var numero = valor.substring(0, 1);
	
	series = chart.get(id_select);
	document.getElementById("llegenda_selector_2").style.fontWeight = "bold";
	document.getElementById("llegenda_selector_1").style.fontWeight = "normal";
	document.getElementById('select_1').selectedIndex = 0;
		
	if(text_x=="Meses" && valor !=''){
	
		if(numero==0){
			chart.series[1].remove();
		}else if(numero==1){
			chart.addSeries({
			type: 'line',
            name: valor.substring(1),
			color:'#444444',
            data: [<?php echo $result['selector_2_linia_1_valors_mesos'] ?>]
        	});
			
			
		}else if(numero==2){
			chart.addSeries({
			type: 'line',
            name: valor.substring(1),
			color:'#444444',
            data: [<?php echo $result['selector_2_linia_2_valors_mesos'] ?>]
        	});
		
		}else if(numero==3){
			chart.addSeries({
			type: 'line',
            name: valor.substring(1),
			color:'#444444',
            data: [<?php echo $result['selector_2_linia_3_valors_mesos'] ?>]
        	});
		
		}else if(numero==4){
			chart.addSeries({
			type: 'line',
            name: valor.substring(1),
			color:'#444444',
            data: [<?php echo $result['selector_2_linia_4_valors_mesos'] ?>]
        	});
		
		}
		
		//veure si hi ha dades a la sèrie 2
		var series_mesos = chart.series;
        for( var i = 0, length = series_mesos.length; i < length; i++ ) {
            console.log(series_mesos[i].data.length);
            
        }
		//alert(series_total[2].data.length);
		if(series_mesos[2].data.length>0){
			chart.series[1].remove();
		}

		chart.series[1].update({
			type: "line"
		});
		
		chart.series[2].update({
			type: "line"
		});
		
		if (id_select) {
			series.show();
			series.options.showInLegend = true;
			chart.legend.renderItem(series);
			chart.legend.render();
			
		} else {
			series.hide();
			series.options.showInLegend = false;
			series.legendItem = null;
			chart.legend.destroyItem(series);
			chart.legend.render();
		}
	}
	
	if(text_x=="Trimestres" && valor !=''){

		if(numero==0){
			chart.series[1].remove();	
		}else if(numero==1){
			chart.addSeries({
			type: 'line',
            name: valor.substring(1),
			color:'#444444',
            data: [<?php echo $result['selector_2_linia_1_valors_trimestres'] ?>]
        	});
		}else if(numero==2){
			chart.addSeries({
			type: 'line',
            name: valor.substring(1),
			color:'#444444',
            data: [<?php echo $result['selector_2_linia_2_valors_trimestres'] ?>]
        	});
		
		}else if(numero==3){
			chart.addSeries({
			type: 'line',
            name: valor.substring(1),
			color:'#444444',
            data: [<?php echo $result['selector_2_linia_3_valors_trimestres'] ?>]
        	});
		
		}else if(numero==4){
			chart.addSeries({
			type: 'line',
            name: valor.substring(1),
			color:'#444444',
            data: [<?php echo $result['selector_2_linia_4_valors_trimestres'] ?>]
        	});
		
		}
		
		//veure si hi ha dades a la sèrie 2
		var series_mesos = chart.series;
        for( var i = 0, length = series_mesos.length; i < length; i++ ) {
            console.log(series_mesos[i].data.length);
            
        }
		//alert(series_total[2].data.length);
		if(series_mesos[2].data.length>0){
			chart.series[1].remove();
		}
		
		chart.series[1].update({
			type: "line"
		});
		
		chart.series[2].update({
			type: "line"
		});
		
		if (id_select) {
			series.show();
			series.options.showInLegend = true;
			chart.legend.renderItem(series);
			chart.legend.render();
			
		} else {
			series.hide();
			series.options.showInLegend = false;
			series.legendItem = null;
			chart.legend.destroyItem(series);
			chart.legend.render();
		}
	}
	
	if(text_x=="Años" && valor !=''){

	
		if(numero==0){
			chart.series[1].remove();
		}else if(numero==1){
			chart.addSeries({
			type: 'line',
            name: valor.substring(1),
			color:'#444444',
            data: [<?php echo $result['selector_2_linia_1_valors_anys'] ?>]
        	});
		}else if(numero==2){
			chart.addSeries({
			type: 'line',
            name: valor.substring(1),
			color:'#444444',
            data: [<?php echo $result['selector_2_linia_2_valors_anys'] ?>]
        	});
		
		}else if(numero==3){
			chart.addSeries({
			type: 'line',
            name: valor.substring(1),
			color:'#444444',
            data: [<?php echo $result['selector_2_linia_3_valors_anys'] ?>]
        	});
		
		}else if(numero==4){
			chart.addSeries({
			type: 'line',
            name: valor.substring(1),
			color:'#444444',
            data: [<?php echo $result['selector_2_linia_4_valors_anys'] ?>]
        	});
		
		}
		
	
		chart.series[1].update({
			type: "column"
		});
		
		chart.series[2].update({
			type: "column"
		});
			
		 
		//veure si hi ha dades a la sèrie 2
		var series_mesos = chart.series;
        for( var i = 0, length = series_mesos.length; i < length; i++ ) {
            console.log(series_mesos[i].data.length);
            
        }
		//alert(series_total[2].data.length);
		if(series_mesos[2].data.length>0){
			chart.series[1].remove();
		}
		
		
		if (id_select) {
			series.show();
			series.options.showInLegend = true;
			chart.legend.renderItem(series);
			chart.legend.render();
			
		} else {
			series.hide();
			series.options.showInLegend = false;
			series.legendItem = null;
			chart.legend.destroyItem(series);
			chart.legend.render();
		}
	}
	
});

	
	function updateSlider1(slideAmount) {
		//alert(slideAmount);
		var valors_slide_1 = [<?php echo $result["accelerador_valors"];?>];
		var anys_slide_1 = [<?php echo '\''.str_replace(',','\',\'',$result["accelerador_periodes"]).'\'';?>];
        var sliderDiv = document.getElementById("any_slide1");
        sliderDiv.innerHTML = anys_slide_1[slideAmount];
		var point = $('#accelerador_1').highcharts().series[0].points[0];
		point.update(parseFloat(valors_slide_1[slideAmount]));
    }
	
	function updateSlider2(slideAmount) {
		//alert(slideAmount);
		var valors_slide_2 = [<?php echo $result["accelerador_valors_2"];?>];
		var anys_slide_2 = [<?php echo '\''.str_replace(',','\',\'',$result["accelerador_periodes_2"]).'\'';?>];
        var sliderDiv = document.getElementById("any_slide2");
        sliderDiv.innerHTML = anys_slide_2[slideAmount];
		var point = $('#accelerador_2').highcharts().series[0].points[0];
		point.update(parseFloat(valors_slide_2[slideAmount]));
    }

<?php if(empty($result['grafic_linia_valors_mesos_linia_1'])){?>
$(document).ready(function(){
    $("#boto_trimestre").click(); 
});
<?php } ?>

function printData()
{
   window.print();
}

$('#imprimir').on('click',function(){
printData();
})


var tooltips = document.querySelectorAll('.btn_ajuda span');

window.onmousemove = function (e) {
    var x = (e.clientX + 40) + 'px',
        y = (e.clientY - 100) + 'px';
    for (var i = 0; i < tooltips.length; i++) {
        tooltips[i].style.top = y;
        tooltips[i].style.left = x;
    }
};

$("#peu_gros a").css("color", "#ffa101");
$("#peu a").css("color", "#ffa101");
 
</script>



</body>
</html>
