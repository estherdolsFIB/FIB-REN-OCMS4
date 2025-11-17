<?php
require_once('../../../../config_impulsa/config_recursos.php');
$idDash = $_GET["idDash"];
$userID = $_GET["userID"];
$mysqli->query("SET NAMES utf8"); 
$sql = $mysqli->query("SELECT article_title, category_id, grup, DATE_FORMAT(data_modificacio_dades, '%d/%m/%Y') as data_act,descripcio_actualitzacio, periode_referencia, situacio, evolucio, posicio FROM articles WHERE id=".$idDash);
$row = mysqli_fetch_assoc($sql);


$nivell = "Resultats de competitivitat global";
$canal ="Creixement i riquesa";
switch ($row["category_id"]) {
	case 1:
		$canal="Creixement i riquesa";
		$nivell = "Resultats de competitivitat global";
      $PCanal = "crecimientoYRiqueza";
		break;
	case 2:
		$canal = "Pres&egrave;ncia exterior";
		$nivell = "Resultats de competitivitat global";
      $PCanal = "presenciaExterior";
		break;
	case 3:
		$canal = "Teixit productiu";
		$nivell = "Impulsors de competitivitat global";
      $PCanal = "tejidoProductivo";
		break;
	case 4:
		$canal = "Palanques de competitivitat";
		$nivell = "Impulsors de competitivitat global";
      $PCanal = "palancasDeCompetitividad";
		break;
}

if ($row["situacio"]==3) {
	$situacio = "img/cercle_taronja_30.png";
	$situacio_desc = "Favorable";
}else if ($row["situacio"]==2) {
	$situacio = "img/cercle_clar_30.png";
	$situacio_desc = "Neutre";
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
	$evolucio_desc = "Neutre";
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
	$posicio_desc = "Neutre";
}else if ($row["posicio"]==1) {
	$posicio = "img/cercle_osbcur_30.png";
	$posicio_desc = "Desfavorable";
}else {
	$posicio = "";
	$posicio_desc = "n.d.";
}

$param = "?idDash=" . $idDash . "&anchor=" . $PCanal . "#" . $PCanal;
$url = "https://impulsabalears.org/ca/area-privada/aplicacions/global".$param;
?>

<div align="center" style="width:100%; background-color:#ffffff; padding-bottom:20px; color:#ccc;">
<?php include("mail_template_ca.php") ?>
</div>