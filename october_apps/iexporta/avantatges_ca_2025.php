<!DOCTYPE html>
<?php
if(!isset($_GET["categoria"])){
	$categoria=1;	
}else{
	$categoria = $_GET["categoria"];
}
		
$any;
if(empty($_GET['any'])){
	$any='2023';
}else{
	$any=$_GET['any'];
}

function contiene($haystack, $needle){
		$pos = strpos($haystack, $needle);
		if($pos === false) {
			return false;
		}else{
			return true;
		}
	}

require_once('../../config_impulsa/config_recursos.php');
/*$conexion = mysql_connect(DB_HOST, DB_USER, DB_PASSWORD);
mysql_select_db(DB_DATABASE);*/

function eliminar_accents($string) { 
	return str_replace( array('á','à','é','è','í','ï','ó','ò','ú','ü'), array('a','a','e','e','i','i','o','o','u','u'), $string); 
}

function cambiar_accents($string) { 
	return str_replace( array('&aacute;','&eacute;','&iacute;','&oacute;','&uacute;','&agrave;','&egrave;','&igrave;','&ograve;','&ugrave;','&iuml;','&uuml;','&Aacute;','&Eacute;','&Iacute;','&Oacute;','&Uacute;','&Agrave;','&Egrave;','&Igrave;','&Ograve;','&Ugrave;','&Iuml;','&Uuml;','&Ccedil;','&ccedil;','&Ntilde;','&ntilde;'), array('á','é','í','ó','ú','à','è','ì','ò','ù','ï','ü','Á','É','Í','Ó','Ú','À','È','Ì','Ò','Ù','Ï','Ü','Ç','ç','Ñ','ñ'), $string); 
}

function accentsHTML($string) { 
	return str_replace( 
	array('á','é','í','ó','ú','à','è','ì','ò','ù','ï','ü','Á','É','Í','Ó','Ú','À','È','Ì','Ò','Ù','Ï','Ü','Ç','ç','Ñ','ñ'),
	array('&aacute;','&eacute;','&iacute;','&oacute;','&uacute;','&agrave;','&egrave;','&igrave;','&ograve;','&ugrave;','&iuml;','&uuml;','&Aacute;','&Eacute;','&Iacute;','&Oacute;','&Uacute;','&Agrave;','&Egrave;','&Igrave;','&Ograve;','&Ugrave;','&Iuml;','&Uuml;','&Ccedil;','&ccedil;','&Ntilde;','&ntilde;'), $string); 
}

$colors=array('#000000','#ff5200','#ff8a45','#e66000','#eb6300','#d45500','#ffa61a','#ffa101','#f2c279','#222222','#ff690a','#e37b00','#cccccc','#666666','#444444','#ffcf66','#fc7c00','#ffba3d','#a63a00','#ff8500','#ffd6a1');
if($any=='2013'){
$total_exportacions= '605106.361';
$total_cat=array('5597,99907','37506,4349','387,02437','19594,1104','9099,49581','45334,544','4881,91686','13565,8967','542,92372','4089,29102','7707,00198','116284,892','3667,74564','11083,8478','10654,8259','59002,6498','243852,803','5019,34503','6039,21214','1194,40104');
}else if($any=='2014'){
$total_exportacions= '698643.414';
$total_cat=array('7471,6451','35640,4398','424,0707','21532,7750','85563,2502','71396,9597','117078,6450','8610,7156','2196,1336','4297,3456','6164,2753','95516,6636','4913,5922','7965,4978','8490,5272','65056,3127','140148,6232','6773,6456','8087,5273','1314,7689');
}else if($any=='2015'){
$total_exportacions= '918091.989';
$total_cat=array('10009,2279','52131,9144','541,2399','21873,2106','127234,3756','73688,5011','179724,6370','5939,777','709,3399','3793,3854','11028,0219','93945,7293','10394,0154','9174,2281','9349,2205','96609,3736','196406,3938','6861,5237','7704,6419','973,2325');
}else if($any=='2016'){
$total_exportacions= '952953.2845';
$total_cat=array('11218,4042','41223,5069','1047,5013','25521,5044','55048,0427','43761,4049','126232,9796','5579,9618','4043,1546','5035,6943','10846,8788','85636,1842','14737,4207','9171,4641','16446,6537','67432,9733','391973,4400','9178,9399','25671,4234','3145,7517');
}else if($any=='2017'){
$total_exportacions= '1612950.925';
$total_cat=array('11498,8428','45268,7786','811,9815','30576,2871','174998,6108','148544,2039','457059,0668','5505,6466','4029,0295','3682,0080','11522,8838','90496,7620','11568,0286','8096,3814','12681,5238','49862,6089','512114,4166','8111,2713','24163,7164','2358,8766');
}else if($any=='2018'){
$total_exportacions= '1591712.0301';
$total_cat=array('10347,0902','52331,9349','958,4411','30282,9869','181960,6412','241869,7131','533750,2788','5252,5576','1174,4107','4761,0707','14147,8266','87267,9316','17154,6198','7400,3557','15527,8088','67869,8509','283152,8877','7004,5967','27801,4677','1695,5592');
}else if($any=='2019'){
$total_exportacions= '1597202.9844';
$total_cat=array('10415,5428','68243,0063','1194,6137','30810,5328','139945,1773','217232,9709','530772,7921','4533,3455','2519,3671','4113,1057','12593,1997','84613,9611','14435,4760','8956,8212','17337,6451','88354,0012','325032,4186','7863,4550','25706,8820','2528,6704');
}else if($any=='2020'){
	$total_exportacions= '1433795.2548';
	$total_cat=array('4795,5266', '57818,7842', '785,5370','17197,0152','22830,3693','162465,9085','425644,4393','4230,7366','7179,0695','2263,6388','9593,5419','73488,8746','6786,9571','5293,8726','12733,7621','54850,8973','545409,6068','4916,2503','14099,6589','1410,8083','1433795,2548');
}else if($any=='2021'){
	$total_exportacions= '1747759.0677';
	$total_cat=array('7278,69','68595,73','3335,18','27229,51','238170,47','213231,54','648126,82','3881,29','1854,30','3506,09','11911,77','73176,97','7159,65','6237,81','11724,25','54291,65','339871,42','8939,70','14776,39','4459,86');
}else if($any=='2022'){
	$total_exportacions= '2230634.8549';
	$total_cat=array('27607,81','101407,85','2016,49','49955,88','352532,11','327516,94','753900,50','4862,00','4171,45','2974,42','19972,10','79558,95','14948,51','8646,31'
	,'19374,16','89331,05','327355,91','9728,50','21942,64','12831,28');
}else if($any=='2023'){
	$total_exportacions= '2269772.6492';
	$total_cat=array('19689,29','54520,67','1451,63','68684,65','769821,44','349977,97','550490,59','14983,55','2332,67','2646,04','39260,65','82685,15','17629,16','7412,64','24610,02','110208,74','85257,93','9453,38','24330,20','34326,28');
}else if($any=='2024'){
	$total_exportacions= '2518516.1389';
	$total_cat=array('23581,53','48488,61','1235,30','71805,47','665032,67','267107,25','517143,14','18782,01','4809,89','5105,20','38941,05','80974,54','23747,40','6869,70','29191,24','156894,09','509007,00','8283,96','36357,07','5159,04');
}


$seleccio2 = $mysqli->query("SELECT * FROM taula_productes1_ca ORDER BY Id_cat");


$array_categoria = array();

while($row_prod = mysqli_fetch_assoc($seleccio2)){
  $array_categoria[] = $row_prod;
  
}


$array_part = array();
if($any=='2013') $query_part = $mysqli->query("SELECT *,CAST(replace(Valor_rca,',','.') as decimal(18,2)) as rca_dec FROM taula_avantatges ORDER BY Id_cat");
elseif($any=='2015' || $any == '2017' || $any == '2018' || $any== '2019' || $any== '2020' || $any== '2021' || $any== '2022' || $any== '2023') $query_part = $mysqli->query("SELECT *,CAST(replace(Valor_rca,',','.') as decimal(18,2)) as rca_dec FROM taula_avantatges_".$any."_def ORDER BY Id_cat");
else $query_part = $mysqli->query("SELECT *,CAST(replace(Valor_rca,',','.') as decimal(18,2)) as rca_dec FROM taula_avantatges_".$any." ORDER BY Id_cat");



while($row_part = mysqli_fetch_assoc($query_part)){
  $array_part[] = $row_part;
  
}

$string_array="";
$string_index="";
$string_text="";
for($x=0;$x<count($array_part);$x++){
	if($x<(count($array_part)-1)){
		$string_array .= $array_part[$x]["rca_dec"].',';
		$string_index .= '"'.str_replace(',','.',str_replace('.','',$array_part[$x]["Exportacions"])).'",';
		$string_text .= '"'.$array_part[$x]["Nom_part_ca"].'",';
	}else{
		$string_array .= $array_part[$x]["rca_dec"].'';
		$string_index .= '"'.str_replace(',','.',str_replace('.','',$array_part[$x]["Exportacions"])).'"';
		$string_text .= '"'.$array_part[$x]["Nom_part_ca"].'"';
	}
}
//echo $string_index;
//print_r($array_cat);
?>

	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
		<title>Avantatges comparatius</title>
        <script type="text/javascript">
function valueselect(sel) {
      var value = sel.options[sel.selectedIndex].value;
      window.location.href = "avantatges_ca_2024.php?categoria="+value+"&any=<?php echo $any; ?>";
   }
   
function afegir_punts(nStr) {
    nStr += '';
    x = nStr.split('.');
    x1 = x[0];
    x2 = x.length > 1 ? '.' + x[1] : '';
    var rgx = /(\d+)(\d{3})/;
    while (rgx.test(x1)) {
            x1 = x1.replace(rgx, '$1' + '.' + '$2');
    }
    return x1 + x2;
}
			
function amaga_chart(){
	var elements = document.getElementsByClassName("highcharts-tooltip");
	for (var i = 0; i< elements.length; i++) {
		//if (elements[i].style.top==20) {
			//alert("arib");
			elements[i].style.top="-9999px";
			elements[i].style.left="0px";
		//}
	}
}
</script>

		<script type="text/javascript" src="//ajax.googleapis.com/ajax/libs/jquery/1.8.2/jquery.min.js"></script>
		<style type="text/css">
${demo.css}

body{
	font-family: Inter,Arial,sans-serif;
}

<?php
for($i=1;$i<21;$i++){
	echo "#container".$i." {
	width:600px;
	height:300px;
	min-width: 300px;
	max-width: 100%;
	margin: 0 auto;
}";
}
?>


tspan {
  text-shadow: none;
  font-family: Inter,Arial,sans-serif;
  font-size:14px;
  text-align:center;
}

.selector {
	position:absolute;
	padding-top:4px;
	right:10px; 
	float:right; 
	margin-top:0px; 
	border:1px solid #ccc; 
	margin-right:10px; 
	width:300px; 
	top:0px;
	height:46px;
	z-index:1000
}

.selector_any {
	position:absolute;
	right:0px; 
	float:right; 
	margin-top:0px; 
	border:1px solid #999; 
	border-radius:10px;
	margin-right:10px; 
	width:280px; 
	top:0px;
	height:30px;
	z-index:1000;
	padding:10px;
}

a {
	color:#fff;
	text-decoration:none;
}

a:hover {
	text-decoration:underline;
}

.info{ 
	
	padding: 10px;font-size: 14px;
	font-weight: normal;
	font-family: Inter,Arial,sans-serif;
	font-style: normal;
	text-decoration: inherit;
	line-height: 1.6em;
	visibility:hidden;  
	position: absolute; 
	background-color:#fff; 
	z-index:999;
	width:800px;
}


.info:after, .arrow_box:before {
	top: 100%;
	left: 50%;
	border: solid transparent;
	content: " ";
	height: 0;
	width: 0;
	position: absolute;
	pointer-events: none;
}
			
.info:after {
	border-color: rgba(255, 255, 255, 0);
	border-top-color: #ffffff;
	border-width: 15px;
	margin-left: -15px;
}
.info:before {
	border-color: rgba(204, 204, 204, 0);
	border-top-color: #cccccc;
	border-width: 18px;
	margin-left: -18px;
}

.info2 { 
	
	padding: 10px;font-size: 14px;
	font-weight: normal;
	font-family: Inter,Arial,sans-serif;
	font-style: normal;
	text-decoration: inherit;
	line-height: 1.6em;
	visibility:hidden;  
	position: absolute; 
	background-color:#fff; 
	z-index:999;
	width:350px;
	opacity: .9;
	
	

}
			
.info2:after, .arrow_box:before {
	top: 100%;
	left: 50%;
	border: solid transparent;
	content: " ";
	height: 0;
	width: 0;
	position: absolute;
	pointer-events: none;
}

.info2:after {
	border-color: rgba(255, 255, 255, 0);
	border-top-color: #ffffff;
	border-width: 15px;
	margin-left: -15px;
}
.info2:before {
	border-color: rgba(204, 204, 204, 0);
	border-top-color: #cccccc;
	border-width: 18px;
	margin-left: -18px;
}

.modalDialog {
    position: fixed;
    font-family: Arial, Helvetica, sans-serif;
    top: 0px;
    right: 0;
    bottom: 0;
    left: -300px;
	height:1040px;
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
    margin: 15% auto;
    padding: 5px 20px 13px 20px;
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
    right: -12px;
    text-align: center;
    top: -15px;
    width: 24px;
	height:24px;
    text-decoration: none;
    font-weight: bold;
    -webkit-border-radius: 12px;
    -moz-border-radius: 12px;
    border-radius: 25px;
	font-size:14px;

}
.close:hover {
	background: #ccc;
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
    width:350px;
    overflow:auto;
	padding:10px;
	box-shadow: 0px 0px 4px 4px #ccc;
    white-space:normal !important;
	font-family: Arial, Helvetica, sans-serif;
}
	
			

/***ESTILS SELECTOR D'ANYS ***/

input[type=range] {
  width: 100%;
  margin: 3.3px 0;
  background-color: transparent;
  -webkit-appearance: none;
}
input[type=range]:focus {
  outline: none;
}
input[type=range]::-webkit-slider-runnable-track {
  background: #ccc;
  border: 0.2px solid #ccc;
  border-radius: 25px;
  width: 100%;
  height: 8.4px;
  cursor: pointer;
}
input[type=range]::-webkit-slider-thumb {
  margin-top: -3.5px;
  width: 16px;
  height: 15px;
  background: #ffa101;
  border: 1px solid #ffa101;
  border-radius: 25px;
  cursor: pointer;
  -webkit-appearance: none;
}
input[type=range]:focus::-webkit-slider-runnable-track {
  background: #ff750f;
}
input[type=range]::-moz-range-track {
  background: #ccc;
  border: 0.2px solid #ccc;
  border-radius: 25px;
  width: 100%;
  height: 8.4px;
  cursor: pointer;
}
input[type=range]::-moz-range-thumb {
  width: 16px;
  height: 15px;
  background: #ffa101;
  border: 1px solid #ffa101;
  border-radius: 25px;
  cursor: pointer;
}
input[type=range]::-ms-track {
  background: transparent;
  border-color: transparent;
  border-width: 3.3px 0;
  color: transparent;
  width: 100%;
  height: 8.4px;
  cursor: pointer;
}
input[type=range]::-ms-fill-lower {
  background: #f06600;
  border: 0.2px solid #ccc;
  border-radius: 2.6px;
}
input[type=range]::-ms-fill-upper {
  background: #ccc;
  border: 0.2px solid #ccc;
  border-radius: 2.6px;
}
input[type=range]::-ms-thumb {
  width: 16px;
  height: 15px;
  background: #ffa101;
  border: 1px solid #ffa101;
  border-radius: 25px;
  cursor: pointer;
  margin-top: 0px;
  /*Needed to keep the Edge thumb centred*/
}
input[type=range]:focus::-ms-fill-lower {
  background: #ccc;
}
input[type=range]:focus::-ms-fill-upper {
  background: #ccc;
}

table{
	border-spacing:0px;
}
/*TODO: Use one of the selectors from https://stackoverflow.com/a/20541859/7077589 and figure out
how to remove the virtical space around the range input in IE*/
@supports (-ms-ime-align:auto) {
  /* Pre-Chromium Edge only styles, selector taken from hhttps://stackoverflow.com/a/32202953/7077589 */
  input[type=range] {
    margin: 0;
    /*Edge starts the margin from the thumb, not the track as other browsers do*/
  }
}
			
			
/*** FI ESTILS SELECTOR D'ANYS ***/
}
		</style>
        	<link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" />
		<script type="text/javascript">

		<?php
		for($i=1;$i<21;$i++){
			$array_cat = array();
				
				
				
			unset($array_cat);
			$array_cat = array();
			if($any=='2013') $query_cat = $mysqli->query("SELECT *,CAST(replace(Valor_rca,',','.') as decimal(18,2)) as rca_dec FROM taula_avantatges WHERE Id_cat=".$i." ORDER BY Id_cat ASC,CAST(replace(Valor_rca,',','.') as decimal(18,10)) DESC");
			elseif ($any=='2015' || $any=='2017' || $any == '2018' || $any == '2019' || $any== '2020' || $any == '2021' || $any == '2022' || $any== '2023') $query_cat = $mysqli->query("SELECT *,CAST(replace(Valor_rca,',','.') as decimal(18,2)) as rca_dec FROM taula_avantatges_".$any."_def WHERE Id_cat=".$i." ORDER BY Id_cat ASC,CAST(replace(Valor_rca,',','.') as decimal(18,10)) DESC");
			else $query_cat = $mysqli->query("SELECT *,CAST(replace(Valor_rca,',','.') as decimal(18,2)) as rca_dec FROM taula_avantatges_".$any." WHERE Id_cat=".$i." ORDER BY Id_cat ASC,CAST(replace(Valor_rca,',','.') as decimal(18,10)) DESC");
					
					
					
					while($row_cat = mysqli_fetch_assoc($query_cat)){
					  $array_cat[] = $row_cat;
					  
					}
			
			echo "$(function () {
			
			(function (H) {
    H.wrap(H.Tooltip.prototype, 'hide', function (defaultCallback) {
       
    });
}(Highcharts));
    var chart = new Highcharts.Chart({

        chart: {
            defaultSeriesType: 'line',
            renderTo: 'container".$i."'
        },



        plotOptions: {
            line: {
                marker: {
                    enabled: false,					
                    lineWidth: 0
					
                }
            }
        },


        xAxis: {
			tickLength: 0,
            categories: [";
			
			
				for($i0=0;$i0<count($array_cat);$i0++){
					if($i0<(count($array_cat)-1)){
						echo "'".str_replace("'","\'",cambiar_accents($array_cat[$i0]["Nom_part_ca"]))."'".",' ',";
					}else{
						echo "'".str_replace("'","\'",cambiar_accents($array_cat[$i0]["Nom_part_ca"]))."'";
					}
				}
			echo "],
			
			plotLines: [";
			
				
				for($i2=0;$i2<count($array_cat);$i2++){
					if($i2<(count($array_cat)-1)){
					echo " {color: '".$colors[$i]."',
							width: 1,
							dashStyle: 'dash',
							value: ".($i2*2).",
							height:2},";
					}else{
					echo " {color: '".$colors[$i]."',
							width: 1,
							dashStyle: 'dash',
							value: ".($i2*2).",
							height:2}";
					}
					
				}
			echo "
                ],
        
			gridLineWidth: 0,
  			minorGridLineWidth: 0,
			labels:{
                    enabled: false
                   },
			title: {
                    text: ' '
               	   },
				   legend: {
            enabled:false
        }
        },
		yAxis:{ 
		  	gridLineWidth: 0,
		  	minorGridLineWidth: 0,
			labels:{
                    enabled: false
                   },
			title: {
                    text: ' '
                   },
				   legend: {
            enabled:false
        }
		},
		
		title: {
            text: false
        },

        series: [{
            data: [";
			
				for($i3=0;$i3<count($array_cat);$i3++){
					if($i3<(count($array_cat)-1)){
						echo '{y: '.str_replace(',','.',$array_cat[$i3]["rca_dec"]).', marker: {enabled: true}}, null,';
					}else{
						echo '{y: '.str_replace(',','.',$array_cat[$i3]["rca_dec"]).', marker: {enabled: true}}';
					}
				}
			echo "
			],
			showInLegend: false,
			marker: {
                //symbol: 'url(icones/1.png)',
				fillColor: '".$colors[$i]."',
				radius: 12,
                width: 16,
                height: 16
            }
        }],
		tooltip: {
			shared: true,
            useHTML: true,
            backgroundColor: '#ffffff',
			positioner: function (labelWidth, labelHeight, point) {
			var tooltipX=652; var tooltipY=20;
			
			return {
				x: tooltipX,
				y: tooltipY
			};
		},
			formatter: function() {
				var index;
				var array_valors = [".$string_array."];
				var array_indexs = [".$string_index."];
				var array_text = [".cambiar_accents($string_text)."];
				for (i = 0; i < array_valors.length; i++) { 
					if(this.x==array_text[i]){
						index=i;
					}
				}
				/*console.log(valor);
				console.log(array_valors);
				console.log(array_indexs);
				console.log(array_text);*/
				//alert(array_valors.length);
				//alert(".$total_exportacions.");
				var total_exportacions = (((array_indexs[index]/".$total_exportacions.")*100).toFixed(2)==0.00 ? '<0,01' : ((array_indexs[index]/".$total_exportacions.")*100).toFixed(2).replace('.',','));
				var total_categoria = (((array_indexs[index]/".str_replace(',','.',$total_cat[($i-1)]).")*100).toFixed(2)==0.00 ? '<0,01' : ((array_indexs[index]/".str_replace(',','.',$total_cat[($i-1)]).")*100).toFixed(2).replace('.',','));
				
				var text_tooltip='<table style=\"width:350px; font-size:14px;\"><tr><td style=\"width:40px;\"></td><td style=\"width:100px;\"><td style=\"width:160px;\"></td></tr><tr><td style=\"padding:5px\"><img src=\"icones/".($i-1).".png\"  style=\" width:30px\"></td><td colspan=\"2\" style=\"background-color:#fff; color:#444; font-weight:bold; padding:5px\">'+this.x+'</td></tr><tr><td colspan=\"2\" style=\"padding:5px; color:#ffa101; border-bottom:1px solid #444;font-weight:bold;\">VCR</td><td style=\"color:#444; padding:5px; text-align:right; border-bottom:1px solid #444\">'+this.y.toFixed(2).toString().replace('.',',')+'</td></tr><tr><td colspan=\"2\" style=\"padding:5px; color:#ffa101; border-bottom:1px solid #444;font-weight:bold;\">Exportacions</td><td style=\"color:#444; padding:5px; text-align:right; border-bottom:1px solid #444\">'+afegir_punts(parseFloat(array_indexs[index]).toFixed(2).toString().replace('.',','))+' milers d\'€</td><tr><td colspan=\"2\" style=\"padding:5px; color:#ffa101; border-bottom:1px solid #444;font-weight:bold;\">% Total exportacions</td><td style=\"color:#444; padding:5px; text-align:right; border-bottom:1px solid #444\">'+total_exportacions+'%</td></tr><tr><td colspan=\"2\" style=\"padding:5px; color:#ffa101; font-weight:bold;\">% Total categoria</td><td style=\"color:#444; padding:5px; text-align:right;\">'+total_categoria+'%</td></tr><!--<tr><td colspan=\"3\" style=\"padding:5px; color:#fff; background-color:#444444\"><a href=\"//impulsabalears.org/index.php/ca/recursos/i-eines/i-exporta-2022/productes?any=".$any."\" target=\"_parent\">Vols con&egrave;ixer els productes que s\'exporten sota aquesta mateixa categoria?</a></td></tr><tr><td colspan=\"3\" style=\"padding:5px; color:#fff; background-color:#444444\"><a href=\"//impulsabalears.org/index.php/ca/recursos/i-eines/i-exporta-2022/mercats?sector=".$i."&any=".$any."\" target=\"_parent\">Vols con&egrave;ixer quins s&oacute;n els principals mercats de destinaci&oacute; dels b&eacute;ns que pertanyen a aquesta categoria?</a></td></tr>--></table>';
				return text_tooltip;
			}
		}

    });

});";
		
		}
		?>
		
		
function numberWithCommas(x) {
	return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}
		


function show(id) {
	document.getElementById(id).style.visibility = "visible";
}
function hide(id) {
	document.getElementById(id).style.visibility = "hidden";
  }
			  
	$(document).ready(function(){
      $(document).mousemove(function(e){
            var y = e.pageY-65;
            var x = e.pageX-60;
			$('.info').css('top', y).css('left', x);
			var y2 = e.pageY;
            //var x2 = e.pageX-60;
			$('.info2').css('top', y2).css('left', x);
            
			
      });
    });
			
		</script>
        
        
	</head>
	<body>
    
<div style=" height::50px; background-color:#fff; float:right; right:0px; position:absolute; top:0px; z-index:20; width:20px">&nbsp;</div>
<script src="../js/highcharts.js"></script>
<script src="../js/modules/heatmap.js"></script>
<script src="../js/modules/treemap.js"></script>

<br>

<center>
<br><br><table style="width:100%">
<tr><td colspan="2" style="color:#444; padding:10px; border-bottom: 1px solid #444; font-weight:bold;"><center>B&eacute;ns amb Avantatges Comparatius Revelats (ACR) per categoria</center></td></tr>
<?php
for($i=1;$i<21;$i++){
	$array_bolles = array();
	unset($array_bolles);
	$array_bolles = array();
	if($any=='2013') $query_bolles = $mysqli->query("SELECT * FROM taula_avantatges WHERE Id_cat = ".$i." ORDER BY Id_cat ASC,CAST(replace(Valor_rca,',','.') as decimal(18,10)) DESC");
	elseif($any=='2015' || $any == '2017' || $any == '2018' || $any == '2019' || $any== '2020' || $any == '2021' || $any == '2022' || $any== '2023') $query_bolles = $mysqli->query("SELECT * FROM taula_avantatges_".$any."_def WHERE Id_cat = ".$i."  ORDER BY Id_cat ASC,CAST(replace(Valor_rca,',','.') as decimal(18,10)) DESC");
	else $query_bolles = $mysqli->query("SELECT * FROM taula_avantatges_".$any." WHERE Id_cat = ".$i."  ORDER BY Id_cat ASC,CAST(replace(Valor_rca,',','.') as decimal(18,10)) DESC");



	while($row_bolles = mysqli_fetch_assoc($query_bolles)){
	  $array_bolles[] = $row_bolles;

	}
	/*print_r($array_bolles);
	echo "<br/>";*/
	$query_bolles2 = $mysqli->query("SELECT * FROM taula_productes1_ca ORDER BY Id_cat");


	while($row_bolles2 = mysqli_fetch_assoc($query_bolles2)){
	  $array_bolles2[] = $row_bolles2;

	}

	/*if($i!=3){*/
	if (mysqli_num_rows($query_bolles)>0) {
		echo '<tr><td style="width:10%; border-bottom:1px solid #ffa101; border-right:1px solid #ffa101"><center><a href="#openModal'.($i-1).'"><img src="icones/'.($i-1).'.png"  style=" width:30px"  onMouseOver="javascript:show(\'info_cat_'.$i.'\');" onMouseOut="javascript:hide(\'info_cat_'.$i.'\');"></a></center></td>';
		echo '<div id="info" class="info"><div id="info_cat_'.$i.'" style="visibility:hidden; position:absolute; background-color:#fff; border:1px solid #ccc; z-index:999; padding:10px;">'.$array_bolles2[($i-1)]['Nom_cat'].'</div></div>';

		echo '<td style="width:90%; border-bottom:1px solid #ffa101"><table><tr>';
		/*}*/

		/*if($i!=3){*/
		for($b=0;$b<count($array_bolles);$b++){
			//if($array_bolles[$b]['Id_cat']==$i){
				echo "<td><a href=\"#openModal".(($i)-1)."\"><div style=\" width:20px; height:20px; background-color:".$colors[$i]."; border-radius:50%\" onMouseOver=\"javascript:show('info_".$i."_".$b."');\" onMouseOut=\"javascript:hide('info_".$i."_".$b."');\"></div></a></td>";
				//echo '<div id="info" class="info"><div id="info_'.$i.'_'.$b.'" style="visibility:hidden; position:absolute; background-color:#fff; border:1px dashed #ccc; z-index:999; padding:10px;">'.$array_bolles[$b]['Nom_part_ca'].'</div></div>';
				echo '
				<div id="info2" class="info2">
					<div id="info_'.$i.'_'.$b.'" style="visibility:hidden; position:absolute; background-color:#fff; border:1px solid #ccc; z-index:998; padding:10px; padding-top:0px; padding-bottom:0px;">
						<div style="display:inline; height:100%; margin-top:0px; vertical-align:middle;">
							<div style="float:left; vertical-align:middle;">
							<img src="icones/'.($i-1).'.png"  style=" width:30px; vertical-align:middle; padding-top:17px; padding-right:10px;"></div>
							<p style="color:#ffffff; background:'.$colors[$i].'; padding:10px; margin-bottom:5px; float:right; width:250px; line-height:17px;">'.$array_bolles[$b]['Nom_part_ca'].'</p>
						</div>
						<p style="text-align:left; margin-bottom:0px; clear:both; margin-top:-3px;padding-lef:0px;">
							<span style="color:#ffa101; font-weight:bold;">VCR:&nbsp;&nbsp;&nbsp;&nbsp;</span><span style="color:#444; float:right;">'.number_format(str_replace(",",".",$array_bolles[$b]["Valor_rca"]),2,",",".").'&nbsp;</span>
							<div style="width:100%; border-bottom:1px solid #ffa101;margin-top:3px; margin-bottom:3px;"></div>
							<span style="color:#ffa101; font-weight:bold;">Exportacions:&nbsp;&nbsp;&nbsp;&nbsp;</span><span style="color:#444; float:right;">'.number_format(str_replace(",",".",$array_bolles[$b]["Exportacions"]),2,",",".").' milers d\'€&nbsp;</span>
						</p>							
					</div>		
				</div>';
			//}
		}
		echo '</tr></table></td></tr>';
	/*}*/
	}
}

?>
</table>
</center>
<center>
<?php

//echo '<tr><td style=" padding:5px; background-color:#ffa101"><span style="color:#ffffff">¿Deseas saber quiénes son los principales mercados <br>de destino de este tipo de bienes? </span><br><a href="#" style=" float:right">Ver infografía</a></td></tr><tr><td style=" padding:5px; background-color:#ffffff; height:0px"></td></tr><tr><td style=" padding:5px; background-color:#ffa101"><span style="color:#ffffff">¿Deseas conocer qué productos de esta categoría revelan <br>la existencia de una ventaja competitiva <br>a favor de las islas? </span><br><a href="#" style=" float:right">Ver infografía</a></td></tr></table>';
$x=1;
for($i=0;$i<count($array_categoria);$i++){
	
	echo '<div id="openModal'.$i.'" class="modalDialog"><div style="width:600px"><a href="#close" title="Close" class="close"  onclick="javascript:amaga_chart();">X</a><p style="color:'.$colors[($i+1)].'; padding:10px; margin-bottom:10px; font-weight:bold;">'.$array_categoria[$i]['Nom_cat'].'</p>';
	
	if(($i==2 && $any<2016) || (($i==2 || $i==7) && $any==2018) || (($i==2 || $i==7) && $any==2019) || (($i==2 || $i==19 ) && $any==2020) || (($i==2) && $any==2021)){
		echo '<div id="container'.$x.'" style="display:none"></div>';
		echo '<div><p style="font-family: Inter,Arial,sans-serif;  padding:80px">No existeixen béns amb avantatges comparatius relevats en aquesta categoria per a l\'any seleccionat</p></div>';
	}else{
		echo '<div id="container'.$x.'"></div>';
	}
		
	echo '</div></div><a href="#close" title="Close" class="close">X</a>';
	
	
	
	//echo '<td style="width:5%"><center><a href="#openModal'.$i.'"><img src="icones/'.$i.'.png"  style=" width:30px"></center></td>';

	
	$x++;
}
?>
 </center>
<div class="selector_any"> 
<span style="position:relative; top:4px; font-size:14px;">Any:</span>
<span style="position:relative; float:right; top:4px; padding-right:20px"><center><input type=range min=2013 max=2024 value=<?php echo $any; ?> id=fader step=1 oninput="outputUpdate(value)" style="width: 180px; margin-right: 10px;">
<div style="margin-bottom:15px; float:right; font-size:14px;"><output for=fader id=volume><?php echo $any; ?></output></div></center></span>
<script>
function outputUpdate(vol) {
document.querySelector('#volume').value = vol;
window.location.href = "avantatges_ca_2025.php?categoria=<?php echo $categoria; ?>&any="+vol;
}
</script>
</div>


	</body>
</html>
