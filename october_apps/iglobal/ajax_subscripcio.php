<?php 
require("../../config_impulsa/config_recursos.php");

$userID = $_POST['userid'];				
$fc = array();
$fc = explode(",",$_POST["fc"]);
$idioma = $_POST["idioma"];
$sql_data = $mysqli->query("SELECT DISTINCT fecha_alta FROM monitor_subscripcions WHERE userID =".$userID);
$data = 0;
if (mysqli_num_rows($sql_data) > 0 )  $data = mysqli_fetch_assoc($sql_data);
$mysqli->query("DELETE FROM monitor_subscripcions WHERE userID=".$userID);

for ($i=0; $i<count($fc); $i++) {
	$equivalencia_idioma = $mysqli->query("SELECT equivalencia_idioma FROM articles WHERE id = ".$fc[$i]);
	$res = mysqli_fetch_assoc($equivalencia_idioma);
	if ($data != 0)	$mysqli->query("INSERT INTO monitor_subscripcions(userID, fc, fc_ca, idioma, fecha_alta) 
					VALUES(".$userID.",".$fc[$i].",".$res["equivalencia_idioma"].",".$idioma.",'".$data["fecha_alta"]."')");
	else $mysqli->query("INSERT INTO monitor_subscripcions(userID, fc, fc_ca, idioma, fecha_alta) 
					VALUES(".$userID.",".$fc[$i].",".$res["equivalencia_idioma"].",".$idioma.",now())");
}


?>