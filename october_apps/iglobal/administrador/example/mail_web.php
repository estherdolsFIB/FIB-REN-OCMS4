<?php
require_once('../../../../config_impulsa/config_recursos.php');
$idDash = $_GET["idDash"];
$userID = $_GET["userID"];
$mysqli->query("SET NAMES utf8"); 
$sql = $mysqli->query("SELECT article_title, category_id, grup, DATE_FORMAT(data_modificacio_dades, '%d/%m/%Y') as data_act,descripcio_actualitzacio, equivalencia_idioma, periode_referencia, situacio, evolucio, posicio FROM articles WHERE id=".$idDash);


$row = mysqli_fetch_assoc($sql);


$nivell = "Resultados de competitividad global";
$canal ="Crecimiento y riqueza";
switch ($row["category_id"]) {
	case 1:
		$canal="Crecimiento y riqueza";
		$nivell = "Resultados de competitividad global";
      $PCanal = "crecimientoYRiqueza";
		break;
	case 2:
		$canal = "Presencia exterior";
		$nivell = "Resultados de competitividad global";
      $PCanal = "presenciaExterior";
		break;
	case 3:
		$canal = "Tejido productivo";
		$nivell = "Impulsores de competitividad global";
      $PCanal = "tejidoProductivo";
		break;
	case 4:
		$canal = "Palancas de competitividad";
		$nivell = "Impulsores de competitividad global";
      $PCanal = "palancasDeCompetitividad";
		break;
}
if ($row["situacio"]==3) {
	$situacio = "img/cercle_taronja_30.png";
	$situacio_desc = "Favorable";
}else if ($row["situacio"]==2) {
	$situacio = "img/cercle_clar_30.png";
	$situacio_desc = "Neutra";
}else if ($row["situacio"]==1) {
	$situacio = "img/cercle_osbcur_30.png";
	$situacio_desc = "Desfavorable";
}else {
	$situacio = "";
	$situacio_desc = "n.d.";
}

if ($row["evolucio"]==3) {
	$evolucio = "img/cercle_taronja_30.png";
	$evolucio_desc = "Favorable";
}else if ($row["evolucio"]==2) {
	$evolucio = "img/cercle_clar_30.png";
	$evolucio_desc = "Neutra";
}else if ($row["evolucio"]==1) {
	$evolucio = "img/cercle_osbcur_30.png";
	$evolucio_desc = "Desfavorable";
}else {
	$evolucio = "";
	$evolucio_desc = "n.d.";
}

if ($row["posicio"]==3) {
	$posicio = "img/cercle_taronja_30.png";
	$posicio_desc = "Favorable";
}else if ($row["posicio"]==2) {
	$posicio = "img/cercle_clar_30.png";
	$posicio_desc = "Neutra";
}else if ($row["posicio"]==1) {
	$posicio = "img/cercle_osbcur_30.png";
	$posicio_desc = "Desfavorable";
}else {
	$posicio = "";
	$posicio_desc = "n.d.";
}

$param = "?idDash=" . $idDash . "&anchor=" . $PCanal . "#" . $PCanal; //?canal=" . $row_articles["category_id"] . "&idDash=" . $idDash;
 $url = "https://impulsabalears.org/es/area-privada/aplicaciones/global".$param;

function acortar_enlace($enlace) {
    $usuario = "estherdols";
    $apikey = "R_07deed1547c44dce98b7e042f8a89292";
    $tempo = "http://api.bit.ly/v3/shorten?login=".$usuario."&apiKey=".$apikey."&uri=".$enlace."&format=txt";
    return file_get_contents($tempo);
}

?>
<div align="center" style="width:100%; background-color:#ffffff; padding-bottom:20px; color:#ccc;">
<?php include("mail_template_es.php"); ?>
</div>