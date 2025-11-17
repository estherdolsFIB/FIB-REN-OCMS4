<?php 
error_reporting(0);
$id_var = $_GET['id'];

if(empty($id_var)){
$id_var=0;
}

if (isset($_GET['inici']))
    $inici = $_GET['inici'];
else
    $inici = '';
require dirname(__FILE__) . '/source/mysqlicrud/MysqliCrud.php';



$mysqliCrud =  new MysqliCrud();

$mysqliCrud->table ( 'articles' );
$mysqliCrud->where('(articles.category_id = ? AND articles.idioma = ? AND articles.activat = ?)',$id_var,2,1);
$mysqliCrud->order ( 'grup', 'ASC' );
$mysqliCrud->order ( 'ordre_element', 'ASC' );

$mysqliCrud->tableAlias('Factores críticos');
$mysqliCrud->theme('bootstrap01');
$mysqliCrud->autoType(true);
$mysqliCrud->addNoCol(true);



$mysqliCrud->alias ( 'id', 'Id' )
		->alias('category_id','Categoría')
		->alias ( 'article_title', 'td_llegenda' )
		->alias ( 'situacio', 'Situación' )
		->alias ( 'evolucio', 'Evolución' )
		->alias ( 'posicio', 'Posición' )
		->alias ( 'periode_referencia', 'Periodo' )
		->alias ( 'grup', 'Grupo' )
		->alias ( 'image', 'Valor' )
		->alias ( 'article_content', 'Content' );

$mysqliCrud->search(array('article_title','grup','category_id'));
$mysqliCrud->cols(array('article_title','grup','situacio','evolucio','posicio','periode_referencia'));

$mysqliCrud->colWith('article_title', 440);
$mysqliCrud->colWith('situacio', 140);
$mysqliCrud->colWith('evolucio', 140);
$mysqliCrud->colWith('posicio', 140);
$mysqliCrud->colWith('grup', 100);
$mysqliCrud->colWith('periode_referencia', 140);

$mysqliCrud->colAlign('id','left');
$mysqliCrud->colAlign('article_title','left');
$mysqliCrud->colAlign('situacio','left');
$mysqliCrud->colAlign('evolucio','left');
$mysqliCrud->colAlign('posicio','left');
$mysqliCrud->colAlign('image','center');
$mysqliCrud->colAlign('grup','center');
$mysqliCrud->colAlign('periode_referencia','center');

$mysqliCrud->type('article_title','text',array('class' => 'span6'));
$mysqliCrud->type('image', 'image', dirname ( __FILE__ ) . '/source/media/images', 'large', 500, 700 );
$mysqliCrud->type('article_summary','editor');
$mysqliCrud->type('article_content','editor',array('height' => '400'));
/*$mysqliCrud->type ( 'periode_referencia', 'date', array (
		'data-format' => 'dd-MM-yyyy' // default value
) );*/

$mysqliCrud->type ( 'grup', 'selectbox', array (
		'' => '',
		'1' => 'Ciclo económico',
		'2' => 'Eficiencia',
		'3' => 'Flujo de renta',
		'4' => 'Posición competitiva',
		'5' => 'Posición exportadora',
		'6' => 'Posición inversora',
		'7' => 'Masa crítica y capacidad de resiliencia',
		'8' => 'Estructura y ciclo de vida',
		'9' => 'Fundamentos productivos',
		'10' => 'Estrategia empresarial',
		'11' => 'Requerimientos básicos',
		'12' => 'Impulsores de la eficiencia',
		'13' => 'Impulsores de la innovación',
		'14' => 'Determinantes de sostenibilidad ambiental',
		'15' => 'Determinantes de sostenibilidad social'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$options = getCategories($mysqliCrud->getMysqli());
$mysqliCrud->type('category_id','selectbox',$options);

$mysqliCrud->validate('article_title','required');

function getCategories(&$mysqli){
	$result  = $mysqli->query ( 'select id,category_name from categories' );
	//$categories = $result->fetch_all ( MYSQLI_ASSOC );
	$options = array();
	$options[''] = '';
	while ($v = $result->fetch_assoc()) {
		$options[$v['id']] = $v['category_name'];
	}

	return $options;
}

$id_element = $_GET['key']['articles.id'];



$mysqliCrud->hide(array('delete','edit','copy','add','print','csv','excel','search'));
$mysqliCrud->limit (1000);

$html = $mysqliCrud->fetch ();

$idDash="";
if (!empty($_GET['idDash'])){
    $idDash = $_GET['idDash'];
    require("../../config_impulsa/config_recursos_test.php");
    $query = $mysqli->query('select category_id from articles where id =' . $idDash);
    $grup_dash = mysqli_fetch_array($query);
    if ($grup_dash['category_id'] != $id_var) 
        $idDash='';
}



?>
<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<title>i|monitor - Fundaci&oacute; IMPULSA BALEARS</title>
<link href="source/media/bootstrap/css/bootstrap.css" rel="stylesheet">
<!--<link href="source/media/bootstrap/css/bootstrap-responsive.css" rel="stylesheet">
<link href="source/media/datetimepicker/css/bootstrap-datetimepicker.min.css" rel="stylesheet">
<link href="source/media/css/style.css" rel="stylesheet">
<link href="source/media/tagmanager/bootstrap-tagmanager.css" rel="stylesheet">-->
<link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" />
<link rel="stylesheet" href="//maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">
<script src="//ajax.googleapis.com/ajax/libs/jquery/1.12.2/jquery.min.js"></script>
<script src="//maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
<script src="//ajax.googleapis.com/ajax/libs/jquery/1.12.2/jquery.min.js"></script>
<link href="//gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">
<script src="//gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>

<style type="text/css">

body{
  font-family: Inter,Arial,sans-serif;
}

::-webkit-scrollbar {
    width: 10px;
	height:0px;
	background-color:#FFFFFF;
}

::-webkit-scrollbar-track {
    -webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.3);
    border-radius: 10px;
	background-color:#FFFFFF;
}

::-webkit-scrollbar-thumb {
    border-radius: 10px;
    -webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.5);
	background-color:#FFFFFF;
}

.boto0 {
  width:49.7%;
  height:30px;
  display:inline-block;
  font-size:16px;
  color:#444;
  text-decoration:none;
  text-transform:uppercase;
  text-align:center;
  padding-top:6px;
  margin-left:auto;
  margin-right:auto;
  left:0px;
  position:relative;
  cursor:pointer;
  border: none;
  background: #cccccc;
  border-radius:3px;
   -webkit-border-radius: 10px;
/*    
   -webkit-box-shadow: 
        0px 1px rgba(128,128,128,1),
        0px 1px rgba(118,118,118,1),
        0px 2px rgba(108,108,108,1),
        0px 3px rgba(98,98,98,1),
        0px 4px rgba(88,88,88,1),
        0px 5px rgba(78,78,78,1),
        0px 7px 3px 0px rgba(128,128,128,1); 
    
    -webkit-transition: -webkit-box-shadow .1s ease-in-out;*/

}

.boto0:hover{
 background: #ccc;
 color:#fff;
}



.boto1 {
  width:24.7%;
  height:30px;
  display:inline-block;
  font-size:14px;
  /*border-bottom: 2px solid #eee;
  background-image: -webkit-linear-gradient(top, #999, #d0d0d0 80% );
  background-image: -moz-linear-gradient(top, #999, #d0d0d0 80% );
  background-image: -ms-linear-gradient(top, #999, #d0d0d0 80% );
  background-image: -o-linear-gradient(top, #999, #d0d0d0 80% );
  background-image: linear-gradient(top, #999, #d0d0d0 80% );
  background: #cccccc;*/
  color:#fff;
  text-decoration:none;
  text-transform:uppercase;
  text-align:center;
  padding-top:6px;
  margin-left:auto;
  margin-right:auto;
  left:0px;
  position:relative;
  cursor:pointer;
  border: none;
  background: #cccccc;

    
}
table{
 -webkit-border-radius: 0px;

}

.btn{
 -webkit-border-radius: 10px;
     box-shadow: inset 0 0px 0 rgba(255,255,255,0.2),0 0px 0px rgba(0,0,0,0.05);

}
.boto1:hover{
 background-color: #ccc;

}

.boto1:active{
 background-color: #ffa101;

}

button:focus {outline:0;}


hr{display:none}
th{
height:20px;
vertical-align:middle;
border-radius:0px;
-webkit-border-radius: 0px;
cursor:default;
background-color:#fff;
background:#fff;
border:0px;
font-weight:normal;
color:#ffa101;
}

.table-bordered>thead>tr>td, .table-bordered>thead>tr>th{
padding-bottom:0px ;
padding-top:0px;
font-family: Inter,Arial,sans-serif;
font-weight:normal;
color:#444;
background:#444;
background-color:#444;
border-radius:0px;
-webkit-border-radius: 0px;
text-transform:uppercase;
cursor:default;
border:0px;
border-top-right-radius: 0px;
font-size: 16px;
}
.fixedHeader{
padding-bottom:0px;
padding-top:0px;
font-family: Inter,Arial,sans-serif;
font-weight:300;
color:#444;
background:#444;
background-color:#444;
border-radius:0px;
-webkit-border-radius: 0px;

cursor:default;
border:0px;
border-top-right-radius: 0px;
}

.table-bordered>tbody>tr>td, .table-bordered>tfoot>tr>td, .table-bordered>thead>tr>td {
background:#ffffff;
background-color:#ffffff;
border-bottom:1px solid #444;
border-left:0px;
border-right:0px;
border-top:0px;
padding-bottom: 0px !important;
font-size: 16px;
}

.table-bordered>tbody>tr>td, .table-bordered>tbody>tr>th, .table-bordered>tfoot>tr>td, .table-bordered>tfoot>tr>th, .table-bordered>thead>tr>td, .table-bordered>thead>tr>th{border-radius:0px;-webkit-border-radius: 0px;cursor:default;}

img{border-radius:50%}

.well{
	background-color:#ffffff;
	margin-bottom: 0px;
	/*margin-top: 5px;
	padding-top: 5px;
    padding-bottom: 15px;*/
    -webkit-border-radius: 0px;
    border:none;
    box-shadow: inset 0 0px 0px rgba(0,0,0,.05);
	margin-left:0px;
   /*-webkit-box-shadow: 
        0px 1px rgba(128,128,128,1), 
        0px 1px rgba(118,118,118,1),
        0px 2px rgba(108,108,108,1),
        0px 3px rgba(98,98,98,1),
        0px 4px rgba(88,88,88,1),
        0px 5px rgba(78,78,78,1),
        0px 7px 3px 0px rgba(128,128,128,1); 
    
    -webkit-transition: -webkit-box-shadow .1s ease-in-out;*/
	}
	
.pagination {display: none;}
.form-search input, .form-inline input, .form-horizontal input, .form-search textarea, .form-inline textarea, .form-horizontal textarea, .form-search select, .form-inline select, .form-horizontal select, .form-search .help-inline, .form-inline .help-inline, .form-horizontal .help-inline, .form-search .uneditable-input, .form-inline .uneditable-input, .form-horizontal .uneditable-input, .form-search .input-prepend, .form-inline .input-prepend, .form-horizontal .input-prepend, .form-search .input-append, .form-inline .input-append, .form-horizontal .input-append{padding:15px;}

.voltar_dash {
    -webkit-transform: rotateY( 360deg );
    -moz-transform: rotateY( 360deg );
    -o-transform: rotateY( 360deg );
    transform: rotateY( 360deg );
	-webkit-transition: -webkit-transform 3s;
    -moz-transition: -moz-transform 3s;
    -o-transition: -o-transform 3s;
    transition: transform 3s;
    -webkit-transform-style: preserve-3d;
    -moz-transform-style: preserve-3d;
    -o-transform-style: preserve-3d;
    transform-style: preserve-3d;

}

#btn_ajuda_factores{
z-index:3000;
}
.btn_ajuda {
  position:relative;
  font-family: Constantia, "Lucida Bright", "DejaVu Serif", Georgia, "serif";
  color: #ffa101;
  font-size: 10px;
  background: #fff;
  padding: 1px 14px 4px 12px;
  text-decoration: none;
   top:-5px;
  z-index:1000;
  cursor:help;
  background-image: url(../img/chatbox.svg);
    background-repeat: no-repeat;
    background-size: 15px;
    background-position: 50% 45%;
}

/*.btn_ajuda:hover {
  background: #ccc;
  text-decoration: none;
  border:1px solid #ccc;
}*/

.btn_ajuda span {
    display:none;
	text-align:left;
	z-index:2000;
}
.btn_ajuda:hover span {
    display:block;
    position:fixed;
    overflow:hidden;
	background: #fff;
	border: 1px solid #ffa101;
	padding:10px 10px 10px 10px;
	color:#444;
	font-family: Inter,Arial,sans-serif;
	font-size: 12px;
	z-index:2500;
	border-radius:5px;
	width:250px;
}

.btn_ajuda_sit {
    position:relative;
  font-family: Constantia, "Lucida Bright", "DejaVu Serif", Georgia, "serif";
  color: #ffa101;
  font-size: 10px;
  background: #fff;
  padding: 1px 14px 4px 12px;
  text-decoration: none;
   top:-5px;
  z-index:1000;
  cursor:help;
  background-image: url(../img/chatbox.svg);
    background-repeat: no-repeat;
    background-size: 15px;
    background-position: 50% 45%;

}

/*.btn_ajuda_sit:hover {
  background: #ccc;
  text-decoration: none;
}*/

.btn_ajuda_sit span {
    display:none;
	text-align:left;
	z-index:2000;
}
.btn_ajuda_sit:hover span {
    display:block;
    position:fixed;
    overflow:hidden;
	background: #fff;
	border: 1px solid #ffa101;
	padding:10px 10px 10px 10px;
	color:#444;
	font-size: 12px;
	z-index:2500;
	border-radius:5px;
	width:250px;
	font-family: Inter,Arial,sans-serif;
    font-weight:normal;
    margin-top:10px;
}


.btn_ajuda_cap {
  position:relative;
 
  -webkit-border-radius: 50%;
  -moz-border-radius: 50%;
  border-radius: 50%;
  -webkit-box-shadow: 0px 0px 0px #666666;
  -moz-box-shadow: 0px 0px 0px #666666;
  box-shadow: 0px 0px 0px #666666;
  font-family: Inter,Arial,sans-serif;
  color: #ffa101;
  font-size: 10px;
  background: transparent;
  padding: 0px 4px 0px 4px;
  text-decoration: none;
   top:-5px;
	width: 15px;
	height: 15px;
  z-index:1000;
  cursor:help;
  margin-left:3px;
  border:1px solid #ffa101;
}

.btn_ajuda_cap:hover {
  background: #ccc;
  text-decoration: none;
  border:1px solid #ccc;
}

.btn_ajuda_cap span {
    display:none;
}
.btn_ajuda_cap:hover span {
    display:block;
    position:fixed;
    overflow:hidden;
	background: #ffa101;
	border: 0px solid #ffa101;
	font-family: Inter,Arial,sans-serif;
	padding:10px 10px 10px 10px;
	font-size: 12px;
	color:#fff;
	border-radius:5px;
	width:250px;
	text-align:left;
}

.btn-mini{
    background-color:#fff;
}


.btn-mini:hover{
    background-color:#fff;
}


.toggle.ios, .toggle-on.ios, .toggle-off.ios { border-radius: 5px; }
  .toggle.ios .toggle-handle { border-radius: 5px; }
  
.btn-primary {

    background-color: #ffa101;
    border-color: #ccc;
}

.btn-primary:hover {

    background-color: #444;
    border-color: #ccc;
}


@import url('normalize.css');
@import url('demo.css');

/* GLOBALS */

*,
*:after,
*:before {
  -webkit-box-sizing: border-box;
  -moz-box-sizing: border-box;
  box-sizing: border-box;
  padding: 0;
  margin: 0;
}

.switch {

  position: relative;
}

.switch label {
  width: 100%;
  height: 100%;
  position: relative;
  display: block;
}

.switch input {
  top: 0; 
  right: 0; 
  bottom: 0; 
  left: 0;
  -ms-filter:"progid:DXImageTransform.Microsoft.Alpha(Opacity=0)";
  filter: alpha(opacity=0);
  -moz-opacity: 0;
  opacity: 0;
  z-index: 100;
  position: absolute;
  width: 100%;
  height: 100%;
  cursor: pointer;
}

/* DEMO 3 */

.switch.demo3 {
  width: 100px;
  height:35px;
}

.switch.demo3 label {
  display: block;
  width: 100%;
  height: 100%;
  background: #a5a39d;
  border-radius: 40px;

}

.switch.demo3 label:after {
  content: "";
  position: absolute;
  z-index: -1;
  /*top: -8px; right: -8px; bottom: -8px; left: -8px;*/
  border-radius: inherit;
 /* background: #ababab;
  background: -moz-linear-gradient(#f2f2f2, #ababab);
  background: -ms-linear-gradient(#f2f2f2, #ababab);
  background: -o-linear-gradient(#f2f2f2, #ababab);
  background: -webkit-gradient(linear, 0 0, 0 100%, from(#f2f2f2), to(#ababab));
  background: -webkit-linear-gradient(#f2f2f2, #ababab);
  background: linear-gradient(#f2f2f2, #ababab);*/

}

.switch.demo3 label:before {
  content: "";
  position: absolute;
  z-index: -1;
  /*top: -18px; right: -18px; bottom: -18px; left: -18px;*/
  border-radius: inherit;
  background: #eee;
 /* background: -moz-linear-gradient(#e5e7e6, #eee);
  background: -ms-linear-gradient(#e5e7e6, #eee);
  background: -o-linear-gradient(#e5e7e6, #eee);
  background: -webkit-gradient(linear, 0 0, 0 100%, from(#e5e7e6), to(#eee));
  background: -webkit-linear-gradient(#e5e7e6, #eee);
  background: linear-gradient(#e5e7e6, #eee);*/

  -webkit-filter: blur(1px);
  -moz-filter: blur(1px);
  -ms-filter: blur(1px);
  -o-filter: blur(1px);
  filter: blur(1px);
}

.switch.demo3 label i {
  display: block;
  height: 30px;
  width: 30px;
  border-radius: 50%;

  background: #444;
  position: absolute;
  z-index: 2;
  right: 65.5px;
  top: 2.5px;
  /*background: #b2ac9e;
  background: -moz-linear-gradient(#f7f2f6, #b2ac9e);
  background: -ms-linear-gradient(#f7f2f6, #b2ac9e);
  background: -o-linear-gradient(#f7f2f6, #b2ac9e);
  background: -webkit-gradient(linear, 0 0, 0 100%, from(#f7f2f6), to(#b2ac9e));
  background: -webkit-linear-gradient(#f7f2f6, #b2ac9e);
  background: linear-gradient(#f7f2f6, #b2ac9e);*/

}

.switch.demo3 label i:after {
  content: "";
  position: absolute;
  left: 5px;
  top: 25%;
  width: 70%;
  height: 50%;
  /*background: #d2cbc3;
  background: -moz-linear-gradient(#cbc7bc, #d2cbc3);
  background: -ms-linear-gradient(#cbc7bc, #d2cbc3);
  background: -o-linear-gradient(#cbc7bc, #d2cbc3);
  background: -webkit-gradient(linear, 0 0, 0 100%, from(#cbc7bc), to(#d2cbc3));
  background: -webkit-linear-gradient(#cbc7bc, #d2cbc3);
  background: linear-gradient(#cbc7bc, #d2cbc3);
  border-radius: inherit;*/
}

.switch.demo3 label i:before {
  content: "";
  text-transform: uppercase;
  font-style: normal;
  /*font-weight: bold;*/
  color: rgba(0,0,0,0.4);
  font-family: Helvetica, Arial, sans-serif;
  font-size: 14px;
  position: absolute;
  top: 50%;
  margin-top: -10px;
  right: 35px;
}

.switch.demo3 input:checked ~ label {
  background: #ffa101;
	
}

.switch.demo3 input:checked ~ label i {
  right: 2.5px;
}

.switch.demo3 input:checked ~ label i:before {
  content: "";
  right: 60px;
  color: #fff;

}



#contenidor1:hover{
background-color:#ffa101;
}

#contenidor2:hover{
background-color:#ffa101;
}

#contenidor3:hover{
background-color:#ffa101;
}

#contenidor4:hover{
background-color:#ffa101;
}

veure_:hover{
background:#fff;
}

veure_{
background:#ccc;
}

.tooltip{
    cursor:pointer;
}
.tooltip:hover{
    text-decoration:underline;
}
.tooltip-content{
    position:absolute;
    width:auto;
    border-radius: 4px;
    background-color:white;
	padding-left:5px;
	padding-right:5px;
	padding-top:5px;
    border:1px solid #444;
    display:none;
}

.scrollTable{
 height: 755px;
 overflow-y: auto;
 overflow-x: hidden;
}
th{
padding: 4px;
padding-bottom:16px;
padding-top:16px;

}
h3{
font-size:18px;
}

</style>
<script type="text/javascript">
$('#contenidor').css('display','block');
$('#contenidor_dasboard').css('display','block');

$(document).ready(function(){
		
		setTimeout(function(){$('#capes').css('display','block');}, 600);
		setTimeout(function(){$('#capes_2').css('display','block');}, 600);
		
        $("#nivell1").on("change", function(){
            var checked = $(this).prop("checked");
			$('#div2_2').css('display','none');
			$('#div3_3').css('display','none');
            if(checked){
				//$('#div2').css('display','block');
				$('#div3').css('display','none');
				$('#contenidor_botons').css('display','block');
			}else{
				$('#div2').css('display','none');
				$('#div3').css('display','none');
				$('#contenidor_botons').css('display','none');
			}
        });
		
		$("#nivell2").on("change", function(){
            var checked = $(this).prop("checked");
			$('#div2_2').css('display','none');
			$('#div3_3').css('display','none');
            if(checked){
				$('#div2').css('display','none');
				//$('#div3').css('display','block');
				$('#contenidor_botons').css('display','block');
			}else{
				$('#div2').css('display','none');
				$('#div3').css('display','none');
				$('#contenidor_botons').css('display','none');
			}
        });
    });
	//treure paràmetre de url (jRealTime Analyitics)
	function getParameterByName(url, name) {
		name = name.replace(/[\[]/, "\\[").replace(/[\]]/, "\\]");
		var regex = new RegExp("[\\?&]" + name + "=([^&#]*)"),
		results = regex.exec(url);
		return results === null ? "" : decodeURIComponent(results[1].replace(/\+/g, " "));
	}
	
	function ActIframeRealtime(url,name){
		var id = getParameterByName(url, name);
		document.getElementById('trackdownload').src="https://www.impulsabalears.org/index.php?option=com_jrealtimeanalytics&track=iglobal_"+id;
	}
	//fins aquí

    function loadIframe(iframeName, url) {
	var $iframe = $('#' + iframeName);
	if ( $iframe.length ) {
		$iframe.attr('src',url);   
		return false;
	}
	return true;
}
</script>

</head>
<body>
<div class="modal fade" id="modal_dash" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="width:1140px; height:0px; display:none">
  <div class="modal-dialog" style="width:1132px; height:900px; background:#fff;">
    <div class="modal-content" style="background:#fff;">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true" style="margin-right: 4px;margin-top: 0px;">&times;</button>
      <div class="modal-body" style="height:900px; background:#fff; overflow:hidden">
          <iframe id="contingut_dash" name="contingut_dash" src="" width="1098" height="880" frameborder="0" allowtransparency="true" style="background:#fff" scrolling="no" style="overflow-x:hidden;  overflow-Y:hidden;" seamless="seamless"></iframe>  
      </div>
    </div>
  </div>
</div>

<iframe id="trackdownload" style="display: none;" src=""></iframe>
<!--<div id="div1" class="container well" style="background:#444; height:150px">
<div style="height:0px; font-size:16px;  padding-top:10px; color:#ffa101"><center>Niveles de vigilancia<a href="#" id="btn_ajuda_vigilancia" class="btn_ajuda_cap"><i></i><span style="font-family: Inter,Arial,sans-serif; font-size:13px;">Grandes áreas de información que permiten monitorizar el diseño, implantación y evaluación de directrices estratégicas de competitividad global. <b>¡Actívalos!</b></span></a></center></div>

<!--<button  id="nivell1_1" class="boto0"><span id="n1"></span>Resultados de competitividad global</button>
<button id="nivell2_1" class="boto0"><span id="n2"></span>Impulsores de competitividad global</button>
<div style="width:45%; float:left; margin-top:10px">
	<center>
	<div id="console-event1" style="padding:5px; color:#fff"><b><h3>Resultados de competitividad global</h3></b></div>
    <div class="switch demo3">
	<input id="nivell1" type="radio" name="nivells" <?php if($id_var==1 || $id_var==2){echo 'checked';}/* if($id_var==3 || $id_var==4){echo 'disabled';}*/ ?>>
    <label><i></i></label>
    </div>
    </center>
</div>
<div style="width:45%; float:right;  margin-top:10px">
<center>
	<div id="console-event2" style="padding:5px; color:#fff"><b><h3>Impulsores de competitividad global</h3></b></div>
    <div class="switch demo3">
	<input id="nivell2" type="radio" name="nivells" <?php if($id_var==3 || $id_var==4){echo 'checked';}/* if($id_var==1 || $id_var==2){echo 'disabled';}*/ ?>>
    <label><i></i></label>
    </div>
</center>
</div>
</div>-->
<div class="container well" id="contenidor_botons" style=" height:925px; display:none">
<br>
<div id="div2" style="display:none; width:50%; float:left">
<center><span id="canales_1" style="font-size:16px; color:#ffa101">Canales disponibles<a href="#" id="btn_ajuda_vigilancia" class="btn_ajuda_cap" style="margin-left:5px"><span style="font-family: Inter,Arial,sans-serif; font-size:13px;">Contenedores de información que permiten valorar el estado y/o impacto de los impulsores de la competitividad global a través del cuadro de mandos asociado. <b>¡Conéctalos!</b></span></a></span></center><br>
<p><button id="contenidor1" class="boto1" style="width:95%; height:150px; margin-bottom:20px; font-size:20px; border-top-left-radius: 75px; border-bottom-left-radius: 75px; vertical-align:middle"><img src="img/creixement_riquesa.png" style="width:100px; margin-top:-7px; margin-right:60px; float:left; margin-left:20px;"><div style="margin-top:30px; float:left;">Crecimiento y riqueza</div></button></p>
<p><button id="contenidor2" class="boto1" style="width:95%; height:150px; margin-bottom:20px; font-size:20px; border-top-left-radius: 75px; border-bottom-left-radius: 75px;"><img src="img/presencia_exterior.png" style="width:100px; margin-top:-7px; margin-right:60px; float:left; margin-left:20px;"><div style="margin-top:30px; float:left">Presencia exterior</div></button></p>
</div>
<div id="div3"  style="display:none; width:50%; float:right">
<center><span id="canales_2" style="font-size:16px; color:#ffa101">Canales disponibles<a href="#" id="btn_ajuda_vigilancia" class="btn_ajuda_cap"><span style="font-family: Inter,Arial,sans-serif; font-size:13px;">Contenedores de información que permiten valorar el estado y/o impacto de los impulsores de la competitividad global a través del cuadro de mandos asociado. <b>¡Conéctalos!</b></span></a></span></center><br>
<p><button id="contenidor3" class="boto1" style="width:95%; height:150px; margin-bottom:20px; font-size:20px; border-top-right-radius: 75px; border-bottom-right-radius: 75px; vertical-align:middle"><img src="img/teixit_productiu.png" style="width:100px; margin-top:-7px; margin-left:60px; float:right; margin-right:20px"><div style="margin-top:30px; float:left; margin-left:10px">Tejido productivo</div></button></p>
<p><button id="contenidor4" class="boto1"  onClick="<?php echo 'window.location.href=\'example_es.php?id=4\''; ?>" style="width:95%; height:150px; margin-bottom:20px; font-size:20px; border-top-right-radius: 75px; border-bottom-right-radius: 75px;"><img src="img/palanques.png" style="width:100px; margin-top:-7px; margin-left:60px; float:right; margin-right:20px"><div style="margin-top:30px; float:left; margin-left:10px">Palancas de competitividad</div></button></p>
</div>
</div>

<!--<div id="div2_2" style=" z-index:-1; width:600px; position:absolute; float:left; margin-top:50px; left:20%; display:none">
<p><button id="bot1" class="boto1" style="width:95%; height:150px; margin-bottom:20px; font-size:20px; border-top-left-radius: 75px; border-bottom-left-radius: 75px; vertical-align:middle; <?php if($id_var==1){echo 'background-color:#ffa101'; }else if($id_var==2){echo 'background-color:#cccccc'; }?>"><img src="img/creixement_riquesa.png" style="width:100px; margin-top:-7px; margin-right:60px; float:left; margin-left:20px;"><div style="margin-top:30px; float:left">Crecimiento y riqueza</div></button></p>
<p><button id="bot2" class="boto1" style="width:95%; height:150px; margin-bottom:20px; font-size:20px; border-top-left-radius: 75px; border-bottom-left-radius: 75px; <?php if($id_var==2){echo 'background-color:#ffa101'; }else if($id_var==1){echo 'background-color:#cccccc'; }?>"><img src="img/presencia_exterior.png" style="width:100px; margin-top:-7px; margin-right:60px; float:left; margin-left:20px;"><div style="margin-top:30px; float:left">Presencia exterior</div></button></p>
</div>

<div id="div3_3" style=" z-index:-100; width:600px; position:absolute; float:right; margin-top:50px; right:40%; display:none">
<p><button id="bot3" class="boto1" style="width:95%; height:150px; margin-bottom:20px; font-size:20px; border-top-right-radius: 75px; border-bottom-right-radius: 75px; vertical-align:middle; <?php if($id_var==3){echo 'background-color:#ffa101'; }else if($id_var==4){echo 'background-color:#cccccc'; }?>"><img src="img/teixit_productiu.png" style="width:100px; margin-top:-7px; margin-left:60px; float:right; margin-right:20px"><div style="margin-top:30px; float:left; margin-left:10px">Tejido productivo</div></button></p>
<p><button id="bot4" class="boto1" style="width:95%; height:150px; margin-bottom:20px; font-size:20px; border-top-right-radius: 75px; border-bottom-right-radius: 75px; <?php if($id_var==4){echo 'background-color:#ffa101'; }else if($id_var==3){echo 'background-color:#cccccc'; }?>"><img src="img/palanques.png" style="width:100px; margin-top:-7px; margin-left:60px; float:right; margin-right:20px"><div style="margin-top:30px; float:left; margin-left:10px">Palancas de competitividad</div></button></p>
</div>-->

<div id="capes" style="z-index:100; width:130px; position:absolute; float:left; margin-top:50px; left:20%; display:none">
<p><div id="capa_1" style="width:95%; height:150px; margin-bottom:20px; font-size:20px; border-top-left-radius: 75px; border-bottom-left-radius: 75px; vertical-align:middle; cursor:pointer" title="Crecimiento y riqueza"></div></p>
<p><div id="capa_2" style="width:95%; height:150px; margin-bottom:20px; font-size:20px; border-top-left-radius: 75px; border-bottom-left-radius: 75px; cursor:pointer;" title="Presencia exterior"> </div></p>
</div>

<div id="capes_2" style="z-index:100; width:130px; position:absolute; float:right; margin-top:50px; right:40%; display:none">
<p><div id="capa_3" style="width:95%; height:150px; margin-bottom:20px; font-size:20px; border-top-left-radius: 75px; border-bottom-left-radius: 75px; vertical-align:middle; cursor:pointer" title="Tejido productivo"></div></p>
<p><div id="capa_4" style="width:95%; height:150px; margin-bottom:20px; font-size:20px; border-top-left-radius: 75px; border-bottom-left-radius: 75px; cursor:pointer;" title="Palancas de competitividad"> </div></p>
</div>



<div id="contenidor_dasboard" style="display:none; height:1050px" class="container well"></div>
<div id="contenidor_inicial" style="height:1050px" class="container well"></div>
<div id="contenidor" style="display:none; height:925px">
	<?php 
	$titol_factor;
	if($id_var==1){
		$titol_factor='Crecimiento y riqueza';
	}else if($id_var==2){
		$titol_factor='Presencia exterior';
	}else if($id_var==3){
		$titol_factor='Tejido productivo';
	}else if($id_var==4){
		$titol_factor='Palancas de competitividad';
	}
	
	$array_text_antic = array('<a class="btn btn-mini" href="?id='.$id_var.'&amp;action=view&amp;key[articles.id]=','<a class="btn btn-mini" href="?id='.$id_var.'&amp;idDash='.$idDash.'&amp;action=view&amp;key[articles.id]=','>View<','<div style="text-align:right;">','<td style="text-align:center;">','<td style="text-align:center">','<td style="">','No data to display.','<a class="btn" href="?">','text-align:left;">1</td>','text-align:left;">2</td>','text-align:left;">3</td>','text-align:left;">4</td>','<div class="container well">','<h2>Factores críticos</h2>','href="javascript: baixar();"','GradientType=0 );','<div style="text-align:right;">','style="background:#f9f9f9;','<td style="text-align:left;">','class="table table-bordered list table-condensed table-striped"','>Flujo de renta','>Eficiencia</td>','>Ciclo económico</td>','>Posición competitiva','>Posición exportadora</td>','>Posición inversora</td>','>Masa crítica y capacidad de resiliencia','>Estructura y ciclo de vida</td>','>Fundamentos productivos</td>','>Estrategia empresarial','>Orientación exterior</td>','>Relaciones intersectoriales</td>','>Requerimientos básicos</td>','>Impulsores de la eficiencia','>Impulsores de la innovación</td>','>Determinantes de sostenibilidad ambiental</td>','>Determinantes de sostenibilidad social</td>','<div style="overflow: auto;">','<tbody>','<thead>','table-striped" id="taula_elements"','>Situación</th>','>Evolución</th>','>Posición</th>','Periodo','>td_llegenda</th>');
	$array_text_nou = array('<a id="veure_'.$id_element.'" class="" style="border-radius:50%; width:30px; color:#ffa101; height:30px;" href="dashboard.php?id='.$id_element.'','<a id="veure_'.$id_element.'" class="" style="border-radius:50%; width:30px; color:#ffa101; height:30px;" href="dashboard.php?id='.$id_element.'',' title="Abrir"><img src="../img/go_in.svg" style="width:35px;height: 55px;margin-top: -35px !important;margin-bottom: -30px !important;"/><','<div style="text-align:right;">','<td style="text-align:center; vertical-align:middle;">','<td style="text-align:center; vertical-align:middle;">','<td style="text-align:center; vertical-align:middle;">','<center><img src="//jd48p16uwhl2mry6ox17qsj.wpengine.netdna-cdn.com/wp-content/themes/vrootman/images/Loading-animation.gif"></center>','<a class="btn" href="javascript: baixar();">','text-align:center; vertical-align:middle;"><img src="img/cercle_obscur_30.png"></td>','text-align:center; vertical-align:middle;"><img src="img/cercle_clar_30.png"></td>','text-align:center; vertical-align:middle;"><img src="img/cercle_taronja_30.png"></td>','text-align:center; vertical-align:middle;">n.d.</td>','<div class="container well" style="height:925px" id="elements">','<div style=" font-size:16px; margin-top:10px; color:#444; text-transform: uppercase;"><center>Factores críticos <a href="#" id="btn_ajuda_factores" class="btn_ajuda"><!--<img src="../img/chatbox.svg" style="width:20px;"/>--><span style="font-family: Inter,Arial,sans-serif;; font-size:13px;text-transform: none;">Elementos que permiten seguir la situación, evolución y posición del archipiélago respecto de objetivos y prioridades de competitividad global a través del <i>dashboard</i> interactivo asociado. <b>¡Monitorízalos!</b></span></a></center></div>','href="javascript: baixar();" style=" background-color:#ffa101"','GradientType=0 ); background: #fff;','<div style="text-align:right; height:0px">','style="background:#fff; border:0px dashed #444','<td style="text-align:left; vertical-align:middle; padding-left:50px; height:55px; padding-top:0px; padding-bottom:0px;">','class="table table-bordered list table-condensed table-striped" id="taula_elements"',' id="flujo_renta">Flujo de renta',' id="eficiencia">Eficiencia</td>',' id="ciclo_economico">Ciclo económico</td>',' id="posicion_competitiva">Posición competitiva',' id="posicion_exportadora">Posición exportadora</td>',' id="posicion_inversora">Posición inversora</td>',' id="masa_critica">Masa crítica y capacidad de resiliencia',' id="estructura_ciclo_vida">Estructura y ciclo de vida</td>',' id="fundamentos_productivos">Fundamentos productivos</td>',' id="estrategia_empresarial">Estrategia empresarial',' id="orientacion_exterior">Orientación exterior</td>',' id="relaciones_intersectoriales">Relaciones intersectoriales</td>',' id="requerimientos_basicos">Requerimientos básicos',' id="impulsores_eficiencia">Impulsores de la eficiencia</td>',' id="impulsores_innovacion">Impulsores de la innovación</td>',' id="determinantes_sostenibilidad_ambiental">Determinantes de sostenibilidad ambiental</td>',' id="determinantes_sostenibilidad_social">Determinantes de sostenibilidad social</td>','<div style="overflow: hidden; margin-top:-12px; margin-left:0px; margin-right:18px; height:878px; width:100%">
  <!--<div style="width:100%;background:#ffa101;color:#fff; height:50px; text-align:left;padding:12px; text-transform:uppercase"><span style="font-size:20px;">'.$titol_factor.'</span></div>-->','<tbody class="scrollContent">','<thead class="fixedHeader">','table-striped scrollTable" id="taula_elements"','><div style="width:132px !important"><span style="text-transform:uppercase; width:132px !important;">Situación</span><a href="#" id="btn_ajuda_situacion" class="btn_ajuda_sit"><span style="font-family: Inter,Arial,sans-serif;; font-size:13px;">Comportamiento del factor cr&iacute;tico en el periodo de referencia.</span></a></div></th>',' ><div style="width:132px !important"><span style="text-transform:uppercase">Evolución</span><a href="#" id="btn_ajuda_evolucion" class="btn_ajuda_sit"><span style="font-family: Inter,Arial,sans-serif;; font-size:13px;">Comportamiento temporal del factor cr&iacute;tico.</span></a></div></th>','><div style="width:132px !important"><span style="text-transform:uppercase" width="140">Posición</span><a href="#" id="btn_ajuda_posicion" class="btn_ajuda_sit"><span style="font-family: Inter,Arial,sans-serif;; font-size:13px;">Comportamiento del factor cr&iacute;tico respecto a otros territorios del entorno competitivo.</span></a></div></th>','<div style="width:162px !important"><span style="text-transform:uppercase">Periodo</span></div>','><div id="llegenda" style="padding-left: 60px;text-align:left;">
    <div style="position:absolute;font-size: 11px;/* top: -5px; */padding-top: -10px;/* margin-top: -4px; */padding-left: 0px;padding-right:  10px;margin-left: -60px;margin-top: -3.5px;/* display: none; */ color:#444 !important;">Valoración:</div>
    <div style="border-radius:50%; background-color:#ffa101;width:10px; height:10px; float:left; margin-left:15px;"></div>
    <div style="border-radius:50%; background-color:#dedede;width:10px; height:10px; float:left; margin-left:15px;"></div>
    <div style="border-radius:50%; background-color:#444;width:10px; height:10px; float:left; margin-left:15px;"></div>
    <div style="padding-left:15px;position:absolute;/* padding-top:5px; */margin-top: -7px;margin-left: -12px;color: #ffa101;">+</div>
    <div style="padding-left:15px;position:absolute;/* padding-top:5px; */margin-top: -10px;margin-left: 65px;font-size: 20px;font-weight:  100;">-
    </div>
</div></th>');
  
	echo str_replace($array_text_antic, $array_text_nou, $html);?>
   
</div>
<script type="text/javascript">
$('#nivell1').change(function(){
	$('#elements').css('display','none');
	$('#contenidor_inicial').css('display','none');
	$('#contenidor1').css('background-color','#cccccc');
	$('#contenidor2').css('background-color','#cccccc');
	$('#contenidor3').css('background-color','#cccccc');
	$('#contenidor4').css('background-color','#cccccc');
	$('#contenidor_dasboard').css('display','none');
	$('#contenidor').css('display','none');
	setTimeout(function(){$("#div2").slideDown('slow');}, 100);
});
$('#nivell2').change(function(){
	$('#elements').css('display','none');
	$('#contenidor_inicial').css('display','none');
	$('#contenidor1').css('background-color','#cccccc');
	$('#contenidor2').css('background-color','#cccccc');
	$('#contenidor3').css('background-color','#cccccc');
	$('#contenidor4').css('background-color','#cccccc');
	$('#contenidor_dasboard').css('display','none');
	$('#contenidor').css('display','none');
	setTimeout(function(){$("#div3").slideDown('slow');}, 100);
});

$('#contenidor1').click(function(){
    $(this).css('background-color','#ffa101');
	$('#contenidor').css('display','block');
	$('#contenidor2').css('background-color','#cccccc');
	$('#contenidor3').css('background-color','#cccccc');
	$('#contenidor4').css('background-color','#cccccc');
	$('#nivell2_1').css('background-color','#cccccc');
	$('#nivell1_1').css('background-color','#cccccc');
	$('#contenidor_dasboard').css('display','none');
	$('#canales_1').css('display','none');
	$('#contenidor').css('display','none');
	$("#nivell1").attr('checked', 'checked');
	$('#contenidor_inicial').css('display','none');
	$('#contenidor').css('display','block');
	$('#elements').css('display','none');
	setTimeout(function(){window.location.href='example_es.php?id=1';}, 600);
	$('#contenidor_botons').css('border','0px');
	$('#contenidor_botons').animate({ marginLeft: "35px"} , 600);
});
$('#contenidor2').click(function(){
    $(this).css('background-color','#ffa101');
	$('#contenidor').css('display','block');
	$('#contenidor1').css('background-color','#cccccc');
	$('#contenidor3').css('background-color','#cccccc');
	$('#contenidor4').css('background-color','#cccccc');
	$('#nivell2_1').css('background-color','#cccccc');
	$('#nivell1_1').css('background-color','#cccccc');
	$('#contenidor_dasboard').css('display','none');
	$('#canales_1').css('display','none');
	$('#contenidor').css('display','none');
	$("#nivell1").attr('checked', 'checked');
	$('#contenidor_inicial').css('display','none');
	$('#elements').css('display','none');
	setTimeout(function(){window.location.href='example_es.php?id=2';}, 600);
	$('#contenidor_botons').css('border','0px');
	$('#contenidor_botons').animate({ marginLeft: "35px"} , 600);
});
$('#contenidor3').click(function(){
    $(this).css('background-color','#ffa101');
	$('#contenidor').css('display','block');
	$('#contenidor2').css('background-color','#cccccc');
	$('#contenidor1').css('background-color','#cccccc');
	$('#contenidor4').css('background-color','#cccccc');
	$('#nivell1_1').css('background-color','#cccccc');
	$('#nivell2_1').css('background-color','#ffa101');
	$('#contenidor_dasboard').css('display','none');
	$('#canales_2').css('display','none');
	$('#contenidor').css('display','none');
	$('#contenidor_inicial').css('display','none');
	$('#elements').css('display','none');
	setTimeout(function(){window.location.href='example_es.php?id=3';}, 600);
	$('#contenidor_botons').css('border','0px');
	$('#contenidor_botons').animate({ marginLeft: "390px"} , 600);
	
});
$('#contenidor4').click(function(){
    $(this).css('background-color','#ffa101');
	$('#contenidor').css('display','block');
	$('#contenidor2').css('background-color','#cccccc');
	$('#contenidor3').css('background-color','#cccccc');
	$('#contenidor1').css('background-color','#cccccc');
	$('#nivell1_1').css('background-color','#cccccc');
	$('#nivell2_1').css('background-color','#ffa101');
	$('#contenidor_dasboard').css('display','none');
	$('#canales_2').css('display','none');
	$('#contenidor').css('display','none');
	$('#contenidor_inicial').css('display','none');
	$('#elements').css('display','none');
	setTimeout(function(){window.location.href='example_es.php?id=4';}, 600);
	$('#contenidor_botons').css('border','0px');
	$('#contenidor_botons').animate({ marginLeft: "390px"} , 600);
});

$('#veure_').click(function(){

	$('#contenidor_dasboard').css('display','none');
	$('#contenidor').css('display','none');
	

});
<?php 
if($id_var!=''){
echo "$('#contenidor').slideDown(1000);";
}
if($id_var!=''){
	echo "function baixar (){
	$('#contenidor_botons').slideDown('slow');
	$('#contenidor').css('display','none');
	$('#div2_2').css('display','none');
	$('#div3_3').css('display','none');
	$('#div_2').slideDown('slow');
	$('#div_3').slideDown('slow');
	
	}";
	
}
?>

<?php if($id_var==1 || $id_var==2){ ?>
	$('#div3').css('display','none');
	$('#capa_3').css('display','none');
	$('#capa_4').css('display','none');
	setTimeout(function(){$('#div2_2').css('display','block');}, 0);
	setTimeout(function(){$('#div2_2').animate({ marginLeft: "-330px"} , 0);}, 0);
	setTimeout(function(){$('#capes').animate({ marginLeft: "-330px"} , 0);}, 0);

<?php } ?>

<?php if($id_var==3 || $id_var==4){ ?>
	$('#div2').css('display','none');
	$('#capa_1').css('display','none');
	$('#capa_2').css('display','none');
	setTimeout(function(){$('#div3_3').css('display','block');}, 0);
	
	setTimeout(function(){$('#div3_3').animate({ marginRight: "-360px"} , 0);}, 0);
	setTimeout(function(){$('#capes_2').animate({ marginRight: "-360px"} , 0);}, 0);
<?php } ?>

	$(document).ready(function() {
		$('a.btn-default').on('click', function (e,rows) {
			e.preventDefault();
			var url = $(this).attr('href');
			setTimeout(function(){$("#contenidor_dasboard").html('<iframe width="100%" height="1150px" frameborder="0" style="background:#ffffff; margin-top:15px" scrolling="no" allowtransparency="false" src="' + url + '"></iframe>')}, 1000);
			//setTimeout(function(){$("#contenidor_dasboard").toggleClass('voltar_dash');}, 500);
			//$('#contenidor_dasboard').css('display','block');
			$('#contenidor').css('display','none');
			$("#contenidor_dasboard").slideDown('slow');
	
			//$("#contenidor_dasboard").slideDown("slow"); 
			//$(".modal-body").html('<iframe width="100%" height="100%" frameborder="0" scrolling="no" allowtransparency="true" src="' + url + '"></iframe>');
		});
		//si tenim id de dashboard, l'obrim directament
		<?php if (!empty($_GET['idDash'])) { ?>
		
			var url = "dashboard.php?id=<?php echo $idDash; ?>";
			setTimeout(function(){$("#contenidor_dasboard").html('<iframe width="100%" height="1150px" frameborder="0" style="background:#ffffff; margin-top:15px" scrolling="no" allowtransparency="false" src="' + url + '"></iframe>')}, 1000);
			//setTimeout(function(){$("#contenidor_dasboard").toggleClass('voltar_dash');}, 500);
			//$('#contenidor_dasboard').css('display','block');
			$('#contenidor').css('display','none');
			$("#contenidor_dasboard").slideDown('slow');
		<?php } ?>
	});
	
<?php
if($inici=='si'){
	echo "$('#contenidor').css('display','none');
	 	  $('#div2').css('display','none');
		  $('#div3').css('display','none');
		  $('#contenidor_botons').css('display','none');
		  $('#div2_2').css('display','none');
		  $('#div3_3').css('display','none');";
		  
}else{
	if($id_var==1 && $inici!='si'){
		echo "$('#contenidor').css('display','block');
			  $('#div2').css('display','block');
			  $('#contenidor_botons').css('display','none');
			  $('#contenidor1').css('background-color','#ffa101');
	
			  $('#nivell2_1').css('background-color','#cccccc');
			  $('#nivell1_1').css('background-color','#ffa101');
			  $('#contenidor_dasboard').css('display','none');
			  $('#contenidor').css('display','block');
			  $('#contenidor_inicial').css('display','none');";
	}else if($id_var==2 && $inici!='si'){
		echo "$('#contenidor').css('display','block');
			  $('#div2').css('display','block');
			  $('#contenidor_botons').css('display','none');
			  $('#contenidor2').css('background-color','#ffa101');
			
			  $('#nivell2_1').css('background-color','#cccccc');
			  $('#nivell1_1').css('background-color','#ffa101');
			  $('#contenidor_dasboard').css('display','none');
			  $('#contenidor').css('display','block');
			  $('#contenidor_inicial').css('display','none');";
	}else if($id_var==3 && $inici!='si'){
		echo "$('#contenidor').css('display','block');
			  $('#contenidor_botons').css('display','none');
			  $('#div3').css('display','block');
			  $('#contenidor3').css('background-color','#ffa101');
			
			  $('#nivell2_1').css('background-color','#ffa101');
			  $('#nivell1_1').css('background-color','#cccccc');
			  $('#contenidor_dasboard').css('display','none');
			  $('#contenidor').css('display','block');
			  $('#contenidor_inicial').css('display','none');";
	}else if($id_var==4 && $inici!='si'){
		echo "$('#contenidor').css('display','block');
			  $('#contenidor_botons').css('display','none');
			  $('#div3').css('display','block');
			  $('#contenidor4').css('background-color','#ffa101');
			
			  $('#nivell2_1').css('background-color','#ffa101');
			  $('#nivell1_1').css('background-color','#cccccc');
			  $('#contenidor_dasboard').css('display','none');
			  $('#contenidor').css('display','block');
			  $('#contenidor_inicial').css('display','none');";
	}else{
	echo "$('#contenidor').css('display','none');
	 	  $('#div2').css('display','none');
		  $('#div3').css('display','none');
		  ";
	}

}
?>
	$('table td:nth-child(1)').hide();
	$('table th:nth-child(2)').css("width", "410px");
	$('table th:nth-child(3)').css("width", "140px");
	$('table th:nth-child(4)').css("width", "140px");
	$('table th:nth-child(5)').css("width", "140px");
	$('table th:nth-child(6)').css("width", "140px");
	$('table th:nth-child(1)').hide();
	$('table td:nth-child(3)').hide();
	$('table th:nth-child(3)').hide();
	$('table th:nth-child(7)').css("padding-left", "0px");
	
	var tooltips = document.querySelectorAll('.btn_ajuda span');
	var tooltips_cap = document.querySelectorAll('.btn_ajuda_cap span');


window.onmousemove = function (e) {
    var x = (e.clientX + 20) + 'px',
        y = (e.clientY + 0) + 'px';

    for (var i = 0; i < tooltips.length; i++) {
        tooltips[i].style.top = y;
        tooltips[i].style.left = x;
    }
	
	for (var i = 0; i < tooltips_cap.length; i++) {
        tooltips_cap[i].style.top = y;
        tooltips_cap[i].style.left = x;
    }
	
	
};
	
$("#contenidor1").hover(function(){
    $(this).css("background-color", "#ffa101");
    }, function(){
    $(this).css("background-color", "#ccc");
});

$("#contenidor2").hover(function(){
    $(this).css("background-color", "#ffa101");
    }, function(){
    $(this).css("background-color", "#ccc");
});

$("#contenidor3").hover(function(){
    $(this).css("background-color", "#ffa101");
    }, function(){
    $(this).css("background-color", "#ccc");
});

$("#contenidor4").hover(function(){
    $(this).css("background-color", "#ffa101");
    }, function(){
    $(this).css("background-color", "#ccc");
});


$("#capa_1").hover(function(){
    setTimeout(function(){$('#div2_2 #bot1').animate({ marginLeft: "-30px"} , 100);}, 100);
    }, function(){
    setTimeout(function(){$('#div2_2 #bot1').animate({ marginLeft: "0px"} , 100);}, 100);
});

$("#capa_2").hover(function(){
    setTimeout(function(){$('#div2_2 #bot2').animate({ marginLeft: "-30px"} , 100);}, 100);
    }, function(){
    setTimeout(function(){$('#div2_2 #bot2').animate({ marginLeft: "0px"} , 100);}, 100);
});

$("#capa_3").hover(function(){
    setTimeout(function(){$('#div3_3 #bot3').animate({ marginLeft: "30px"} , 100);}, 100);
    }, function(){
    setTimeout(function(){$('#div3_3 #bot3').animate({ marginLeft: "0px"} , 100);}, 100);
});

$("#capa_4").hover(function(){
    setTimeout(function(){$('#div3_3 #bot4').animate({ marginLeft: "30px"} , 100);}, 100);
    }, function(){
    setTimeout(function(){$('#div3_3 #bot4').animate({ marginLeft: "0px"} , 100);}, 100);
});


<?php
for($i=1;$i<5;$i++){
	if($id_var==$i){
		echo '$("#capa_'.$i.'").click(function(){
			$("#contenidor").css("display","block");
			$("#contenidor_dasboard").slideUp("slow");
		});';
	}else{
		echo '$("#capa_'.$i.'").click(function(){';
		echo 'window.location.href=\'example_es.php?id='.$i.'\'';
		echo '});';
	}
}

if($id_var==1){
		echo "$('#bot1').css('background-color','#ffa101');";
	}else if($id_var==2){
		echo "$('#bot2').css('background-color','#ffa101');";
	}else if($id_var==3){
		echo "$('#bot3').css('background-color','#ffa101');";
	}else if($id_var==4){
		echo "$('#bot4').css('background-color','#ffa101');";
	}
?>

<?php if($id_var==1){?>
var ciclo_economico = $('td[id^=ciclo_economico]').length;
var eficiencia = $('td[id^=eficiencia]').length;
var num_renda = $('td[id^=flujo_renta]').length;

//$('.table-striped').append('<tr style=" background:#ffa101; color:#fff"><td><b>Ciclo económico</b></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>');
var files_taula = document.getElementById("taula_elements").getElementsByTagName("tr").length-1;
$(".table-striped > tbody:last tr:eq(0)").last().before('<tr style=" height:60px; background:#ffffff; color:#444"><td style=" background:#ffffff; color:#ffa101; font-family: Inter,Arial,sans-serif; border-top:1px solid #444; font-weight:bold; vertical-align:middle; width:410px; padding-bottom:5px;">Ciclo económico</td><td style="background:#ffffff;border-top:1px solid #444; width:140px;"></td><td style="background:#ffffff;border-top:1px solid #444;width:140px;"></td><td style="background:#ffffff;border-top:1px solid #444;width:140px;"></td><td style="background:#ffffff;border-top:1px solid #444;width:170px;"></td><td style="background:#ffffff;border-top:1px solid #444" style="background:#ffffff;border-top:1px solid #444;width:100px;"></td></tr>');
$(".table-striped > tbody:last tr:eq("+ciclo_economico+")").last().after('<tr style="height:60px; background:#ffffff; color:#444"><td style=" background:#ffffff; color:#ffa101; font-family: Inter,Arial,sans-serif; font-weight:bold; vertical-align:middle;">Eficiencia</td><td style="background:#ffffff;"></td><td style="background:#ffffff;"></td><td style="background:#ffffff;"></td><td style="background:#ffffff;"></td><td style="background:#ffffff;" style="background:#ffffff;"></td></tr>');
$(".table-striped > tbody:last tr:eq("+(ciclo_economico+eficiencia+1)+")").last().after('<tr style="height:60px; background:#ffffff; color:#444"><td style=" background:#ffffff; color:#ffa101; font-family: Inter,Arial,sans-serif; font-weight:bold; vertical-align:middle;">Flujo de renta</td><td style="background:#ffffff;"></td><td style="background:#ffffff;"></td><td style="background:#ffffff;"></td><td style="background:#ffffff;"></td><td style="background:#ffffff;" style="background:#ffffff;"></td></tr>');

$("th").removeAttr("onclick");
<?php } ?>

<?php if($id_var==2){?>
var posicion_competitiva = $('td[id^=posicion_competitiva]').length;
var posicion_exportadora = $('td[id^=posicion_exportadora]').length;
var posicion_inversora = $('td[id^=posicion_inversora]').length;

//$('.table-striped').append('<tr style=" background:#ffa101; color:#fff"><td><b>Ciclo económico</b></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>');
var files_taula = document.getElementById("taula_elements").getElementsByTagName("tr").length-1;
$(".table-striped > tbody:last tr:eq(0)").last().before('<tr style="height:43px; background:#ffffff; padding:0px; color:#444"><td style=" background:#ffffff; color:#ffa101; font-family: Inter,Arial,sans-serif; border-top:1px solid #444; font-weight:bold; vertical-align:middle; width:410px; padding:0px;">Posición competitiva</td><td style="background:#ffffff;border-top:1px solid #444; width:140px;"></td><td style="background:#ffffff;border-top:1px solid #444;width:140px;"></td><td style="background:#ffffff;border-top:1px solid #444;width:140px;"></td><td style="background:#ffffff;border-top:1px solid #444;width:170px;"></td><td style="background:#ffffff;border-top:1px solid #444" style="background:#ffffff;border-top:1px solid #444;width:100px;"></td></tr>');
$(".table-striped > tbody:last tr:eq("+posicion_competitiva+")").last().after('<tr style="height:43px; background:#ffffff; color:#444"><td style=" background:#ffffff; color:#ffa101; font-family: Inter,Arial,sans-serif; font-weight:bold; vertical-align:middle;">Posición exportadora</td><td style="background:#ffffff;"></td><td style="background:#ffffff;"></td><td style="background:#ffffff;"></td><td style="background:#ffffff;"></td><td style="background:#ffffff;" style="background:#ffffff;"></td></tr>');
$(".table-striped > tbody:last tr:eq("+(posicion_competitiva+posicion_exportadora+1)+")").last().after('<tr style="height:43px; background:#ffffff; color:#444"><td style=" background:#ffffff; color:#ffa101; font-family: Inter,Arial,sans-serif; font-weight:bold; vertical-align:middle;">Posición inversora</td><td style="background:#ffffff;"></td><td style="background:#ffffff;"></td><td style="background:#ffffff;"></td><td style="background:#ffffff;"></td><td style="background:#ffffff;" style="background:#ffffff;"></td></tr>');

$("th").removeAttr("onclick");
<?php } ?>

<?php if($id_var==3){?>

var masa_critica = $('td[id^=masa_critica]').length;
var estructura_ciclo_vida = $('td[id^=estructura_ciclo_vida]').length;
var fundamentos_productivos = $('td[id^=fundamentos_productivos]').length;

var estrategia_empresarial = $('td[id^=estrategia_empresarial]').length;
var orientacion_exterior = $('td[id^=orientacion_exterior]').length;
var relaciones_intersectoriales = $('td[id^=relaciones_intersectoriales]').length;


//$('.table-striped').append('<tr style=" background:#ffa101; color:#fff"><td><b>Ciclo económico</b></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>');
var files_taula = document.getElementById("taula_elements").getElementsByTagName("tr").length-1;
$(".table-striped > tbody:last tr:eq(0)").last().before('<tr style="height:60px; background:#ffffff; color:#444"><td style=" background:#ffffff; color:#ffa101; font-family: Inter,Arial,sans-serif; border-top:1px solid #444; font-weight:bold; vertical-align:middle; width:410px;">Masa crítica y capacidad de resiliencia</td><td style="background:#ffffff;border-top:1px solid #444; width:140px;"></td><td style="background:#ffffff;border-top:1px solid #444;width:140px;"></td><td style="background:#ffffff;border-top:1px solid #444;width:140px;"></td><td style="background:#ffffff;border-top:1px solid #444;width:170px;"></td><td style="background:#ffffff;border-top:1px solid #444" style="background:#ffffff;border-top:1px solid #444;width:100px;"></td></tr>');
$(".table-striped > tbody:last tr:eq("+masa_critica+")").last().after('<tr style="height:60px; background:#ffffff; color:#444"><td style=" background:#ffffff; color:#ffa101; font-family: Inter,Arial,sans-serif; font-weight:bold; vertical-align:middle;">Estructura y ciclo de vida</td><td style="background:#ffffff;"></td><td style="background:#ffffff;"></td><td style="background:#ffffff;"></td><td style="background:#ffffff;"></td><td style="background:#ffffff;" style="background:#ffffff;"></td></tr>');
$(".table-striped > tbody:last tr:eq("+(masa_critica+estructura_ciclo_vida+1)+")").last().after('<tr style="height:60px; background:#ffffff; color:#444"><td style=" background:#ffffff; color:#ffa101; font-family: Inter,Arial,sans-serif; font-weight:bold; vertical-align:middle;">Fundamentos productivos</td><td style="background:#ffffff;"></td><td style="background:#ffffff;"></td><td style="background:#ffffff;"></td><td style="background:#ffffff;"></td><td style="background:#ffffff;" style="background:#ffffff;"></td></tr>');
$(".table-striped > tbody:last tr:eq("+(masa_critica+estructura_ciclo_vida+fundamentos_productivos+2)+")").last().after('<tr style="height:60px; background:#ffffff; color:#444"><td style=" background:#ffffff; color:#ffa101; font-family: Inter,Arial,sans-serif; font-weight:bold; vertical-align:middle;">Estrategia empresarial</td><td style="background:#ffffff;"></td><td style="background:#ffffff;"></td><td style="background:#ffffff;"></td><td style="background:#ffffff;"></td><td style="background:#ffffff;" style="background:#ffffff;"></td></tr>');


$("th").removeAttr("onclick");
<?php } ?>

<?php if($id_var==4){?>
var requerimientos_basicos = $('td[id^=requerimientos_basicos]').length;
var impulsores_eficiencia = $('td[id^=impulsores_eficiencia]').length;
var impulsores_innovacion = $('td[id^=impulsores_innovacion]').length;
var determinantes_sostenibilidad_ambiental = $('td[id^=determinantes_sostenibilidad_ambiental]').length;
var determinantes_sostenibilidad_social = $('td[id^=determinantes_sostenibilidad_social]').length;

//$('.table-striped').append('<tr style=" background:#ffa101; color:#fff"><td><b>Ciclo económico</b></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>');
var files_taula = document.getElementById("taula_elements").getElementsByTagName("tr").length-1;
$(".table-striped > tbody:last tr:eq(0)").last().before('<tr style="height:60px; background:#ffffff; color:#444"><td style=" background:#ffffff; color:#ffa101; font-family: Inter,Arial,sans-serif; border-top:1px solid #444; font-weight:bold; vertical-align:middle; width:410px;">Requerimientos básicos</td><td style="background:#ffffff;border-top:1px solid #444; width:140px;"></td><td style="background:#ffffff;border-top:1px solid #444;width:140px;"></td><td style="background:#ffffff;border-top:1px solid #444;width:140px;"></td><td style="background:#ffffff;border-top:1px solid #444;width:170px;"></td><td style="background:#ffffff;border-top:1px solid #444" style="background:#ffffff;border-top:1px solid #444;width:100px;"></td></tr>');
$(".table-striped > tbody:last tr:eq("+requerimientos_basicos+")").last().after('<tr style="height:60px; background:#ffffff; color:#444"><td style=" background:#ffffff; color:#ffa101; font-family: Inter,Arial,sans-serif; font-weight:bold; vertical-align:middle;">Impulsores de la eficiencia</td><td style="background:#ffffff;"></td><td style="background:#ffffff;"></td><td style="background:#ffffff;"></td><td style="background:#ffffff;"></td><td style="background:#ffffff;" style="background:#ffffff;"></td></tr>');
$(".table-striped > tbody:last tr:eq("+(requerimientos_basicos+impulsores_eficiencia+1)+")").last().after('<tr style="height:60px; background:#ffffff; color:#444"><td style=" background:#ffffff; color:#ffa101; font-family: Inter,Arial,sans-serif; font-weight:bold; vertical-align:middle;">Impulsores de la innovación</td><td style="background:#ffffff;"></td><td style="background:#ffffff;"></td><td style="background:#ffffff;"></td><td style="background:#ffffff;"></td><td style="background:#ffffff;" style="background:#ffffff;"></td></tr>');
$(".table-striped > tbody:last tr:eq("+(requerimientos_basicos+impulsores_eficiencia+impulsores_innovacion+2)+")").last().after('<tr style="height:60px; background:#ffffff; color:#444"><td style=" background:#ffffff; color:#ffa101; font-family: Inter,Arial,sans-serif; font-weight:bold; vertical-align:middle;">Determinantes de sostenibilidad ambiental</td><td style="background:#ffffff;"></td><td style="background:#ffffff;"></td><td style="background:#ffffff;"></td><td style="background:#ffffff;"></td><td style="background:#ffffff;" style="background:#ffffff;"></td></tr>');
$(".table-striped > tbody:last tr:eq("+(requerimientos_basicos+impulsores_eficiencia+impulsores_innovacion+determinantes_sostenibilidad_ambiental+3)+")").last().after('<tr style="height:60px; background:#ffffff; color:#444"><td style=" background:#ffffff; color:#ffa101; font-family: Inter,Arial,sans-serif; font-weight:bold; vertical-align:middle;">Determinantes de sostenibilidad social</td><td style="background:#ffffff;"></td><td style="background:#ffffff;"></td><td style="background:#ffffff;"></td><td style="background:#ffffff;"></td><td style="background:#ffffff;" style="background:#ffffff;"></td></tr>');

$("th").removeAttr("onclick");
<?php } ?>



window.setTimeout(function(){
  
if ( $('table.scrollTable').length ) {
    var $table_body_scroll=$('table.scrollTable'),
        header_table=$( '<table aria-hidden="true" class="header_table"><thead><tr><td></td></tr></thead></table>' ),
        scroll_div='<div class="scrollTable"></div>';
		
    $table_body_scroll.before( header_table ).before( scroll_div );
    
    $table_body_scroll.each(function (index) {
        var $targetDataTable=$(this);
        var $targetHeaderTable=$("table.header_table").eq(index);

        $('div.scrollTable').eq(index).prepend( $targetDataTable ).width('100%');
		// hide original caption, header, and footer from sighted users
        $($targetDataTable).children('caption, thead, tfoot').hide();
        
        // insert header data into static table
        $($targetHeaderTable).find('thead').replaceWith( $( $targetDataTable ).children('thead').clone().show() );
        
       

    });
}
}, 100);




//setTimeout(function(){alert(files_taula);}, 2000);

/*$('body').delegate('.tooltip', 'mouseover mouseout', function(event) {
    //cache the event and title content
    var $target = $(event.target),
        tipTitle = $target.attr('title');
    
    //if the title is not empty, fill the data with the title's content 
    if (tipTitle != '') {
        $target.data('tipTitleData', tipTitle);
    }
    
    //empty title attribute so browser tooltip doesn't appear
    $target.attr('title', '');

    //build and show the tooltip on mouseover
    if (event.type == 'mouseover') {
        
        //stuff the tooltip html into a variable
        var tipHtml = '<div class="tooltip-content"><p>' + $target.data('tipTitleData') + '</p></div>';
        
        //append the tooltip html to body and position
        $(tipHtml).appendTo('body').css({ left: event.pageX + 'px', top: (event.pageY + 12) + 'px' }).show();
    }
    
    if (event.type == 'mouseout') {
        
        //remove the tooltip on mouseout
        $('.tooltip-content').remove();
        
        //refill the original tooltip
        $target.attr('title', tipTitle);
    }
    
});
*/
</script>
</body>
</html>