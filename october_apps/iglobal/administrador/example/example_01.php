<?php
session_start();

if(!$_SESSION['email'])
{

    header("Location: ../login/login.php");//redirect to login page to secure the welcome page without login access.
}

?>
<?php 

/*$hostname = 'localhost';
$username = 'dbo609816589';
$password = 'studiolum';
$databasename = 'db609816589';
	
$con=mysql_connect($hostname,$username,$password,$databasename);

$seleccio_usuari=mysql_query("SELECT * FROM impulsa_users WHERE id=52",$con);
echo '<br><br><br>---->'.$seleccio_usuari; 



$row = mysql_fetch_array($resultat_usuari);*/
 
require dirname(__FILE__) . '/source/mysqlicrud/MysqliCrud.php';
$mysqliCrud =  new MysqliCrud();

$mysqliCrud->table ( 'categories' );
$mysqliCrud->tableAlias('Canals');

$mysqliCrud->addNoCol(true);

$mysqliCrud->cols(array('category_name','category_description','nivell_vigilancia'));

$mysqliCrud->alias('category_name','Nom');
$mysqliCrud->alias('category_description', 'Descripció');
$mysqliCrud->alias('nivell_vigilancia', 'Nivell de vigilància');

$mysqliCrud->type('category_description','editor');

$mysqliCrud->validate('category_name','required');

$mysqliCrud->type ( 'nivell_vigilancia', 'selectbox', array (
		'' => '',
		'1' => 'NV1. Resultats de competitivitat global',
		'2' => 'NV2. Impulsors de competitivitat global'
), array (
		//'value' => '1', // default value
		//'multiple'=>'multiple' // set multiple select	
) );

$mysqliCrud->hide(array('print','csv','excel','add','delete','copy','view'));
//$mysqliCrud->search('all');

$html = $mysqliCrud->fetch();
?><!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<title>i|monitor - Fundaci&oacute; IMPULSA BALEARS</title>
<link href="source/media/bootstrap/css/bootstrap.css" rel="stylesheet">
<link href="source/media/bootstrap/css/bootstrap-responsive.css" rel="stylesheet">

<link href="source/media/datetimepicker/css/bootstrap-datetimepicker.min.css" rel="stylesheet">
<link href="source/media/css/style.css" rel="stylesheet">

<link href="source/media/tagmanager/bootstrap-tagmanager.css" rel="stylesheet">
<link href="source/media/select2/select2.css" rel="stylesheet">

<script src="source/media/js/jquery-1.8.2.min.js"></script>
<script src="source/media/bootstrap/js/bootstrap.js"></script>
<script src="source/media/ckeditor/ckeditor.js"></script>

<script src="source/media/datetimepicker/js/bootstrap-datetimepicker.min.js"></script>
<script src="source/media/tagmanager/bootstrap-tagmanager.js"></script>
<script src="source/media/select2/select2.js"></script>

<script type="text/javascript" src="source/media/fancybox/jquery.mousewheel-3.0.4.pack.js"></script>
<script type="text/javascript" src="source/media/fancybox/jquery.fancybox-1.3.4.pack.js"></script>
<link rel="stylesheet" type="text/css" href="source/media/fancybox/jquery.fancybox-1.3.4.css" media="screen" />

<style>
body {
	padding-top: 60px;
	padding-bottom: 60px;
}
button:focus {outline:0;}
.btn-default{
opacity: 0.2;
filter: alpha(opacity=20); /* For IE8 and earlier */
}
.btn-info {
background-color: #ffa101;
background-image: -webkit-linear-gradient(top,#ffa101,#ffa101);
}
.btn-info:hover {
background-color: #444;
background-image: -webkit-linear-gradient(top,#444,#444);
}
table{
border:0px;
}

.table-bordered>tbody>tr>td, .table-bordered>tfoot>tr>td, .table-bordered>thead>tr>td, .table-bordered>tbody>tr>th, .table-bordered>tfoot>tr>th, .table-bordered>thead>tr>th {
border-bottom:1px solid #efefef;
border-left:0px;
border-right:0px;
border-top:0px;
}

.table-striped tbody>tr>td{
vertical-align:middle;
}

.btn{
border:0px;
}
.pagination{
display:none;
}
hr{
display:none;
}

</style>
</head>
<body>
<div class="navbar navbar-inverse navbar-fixed-top">
	<div class="navbar-inner">
		<div class="container">
			<button type="button" class="btn btn-navbar" data-toggle="collapse"
				data-target=".nav-collapse">
				<span class="icon-bar"></span> <span class="icon-bar"></span> <span
					class="icon-bar"></span>
			</button>
			
			<div class="nav-collapse collapse">
				<ul class="nav">
					<li class="active"><a href="example_01.php">Canals</a></li>
					<!--<li><a href="example_02.php">Example 2</a></li>-->
					<li><a href="example_02_change_theme.php">Factors cr&iacute;tics</a></li>
                    <!--<li><a href="graella.php">Graella</a></li>-->
                    <li><a href="../login/logout.php">Sortir de l'aplicaci&oacute;</a> </li>
					<!--<li><a target="_blank" href="help/index.html">Help</a></li>-->
                    

				</ul>
			</div>
			<!--/.nav-collapse -->
		</div>
	</div>
    <div style="float:right; margin-right:10px; margin-top:-30px; color:#ffa101"><?php echo $_SESSION['email'];?></div>
</div>
	<?php echo  str_replace('Edit</a>','<i class="icon-edit icon-white"></i></a>',str_replace('<h2>Canals</h2>','',$html));?>
    
<script type="text/javascript">
$(document).ready(function(){
	$(".well").css('width','1100px');
	$(".well").css('height','1050px');
});
</script>
</body>
</html>