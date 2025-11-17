<?php 
require dirname(__FILE__) . '/source/mysqlicrud/MysqliCrud.php';
$mysqliCrud =  new MysqliCrud();

$mysqliCrud->table ( 'articles' );
$mysqliCrud->tableAlias('Elements del contenidor');

$mysqliCrud->autoType(true);
$mysqliCrud->addNoCol(true);

$mysqliCrud->alias ( 'id', 'Id' )
		->alias('category_id','Category')
		->alias ( 'article_title', 'Títol' )
		->alias ( 'article_date', 'Data d\'actualització	' )
		->alias ( 'grup', 'Grup	' )
		->alias ( 'image', 'Valor' )
		->alias ( 'article_content', 'Content' );

$mysqliCrud->search(array('article_title','grup','article_date','category_id'));
$mysqliCrud->cols(array('image','article_title','article_date'));

$mysqliCrud->colWith('image', 30);
$mysqliCrud->colWith('article_title', 500);
$mysqliCrud->colWith('category_id', 80);
$mysqliCrud->colWith('article_date', 80);

$mysqliCrud->colAlign('image','center');
$mysqliCrud->colAlign('category_id','center');
$mysqliCrud->colAlign('article_date','center');

$mysqliCrud->type('article_title','text',array('class' => 'span6'));
$mysqliCrud->type('image', 'image', dirname ( __FILE__ ) . '/source/media/images', 'large', 500, 700 );
$mysqliCrud->type('article_summary','editor');
$mysqliCrud->type('article_content','editor',array('height' => '400'));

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

$mysqliCrud->hide(array('delete','edit','copy'));

$html = $mysqliCrud->fetch ();
?><!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<title>Mysqli CRUD - Data Management System</title>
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
			<a class="brand" href="#">Mysqli CRUD</a>
			<div class="nav-collapse collapse">
				<ul class="nav">
					<li><a href="example_01.php">Example 1</a></li>
					<li class="active"><a href="example_02.php">Example 2</a></li>
					<li><a href="example_02_change_theme.php">example 3</a></li>
<li><a target="_blank" href="help/index.html">Help</a></li>

				</ul>
			</div>
			<!--/.nav-collapse -->
		</div>
	</div>
</div>
	<?php 
	$array_text_antic = array('<a class="btn btn-mini" href="?action=view&amp;key[articles.id]=');
	$array_text_nou = array('<a class="btn btn-mini" target="_blank" href="http://www.impulsabalears.org/imonitor/example/dashboard.php?id='.$id_element.'');
	echo str_replace($array_text_antic, $array_text_nou, $html);?>
</body>
</html>