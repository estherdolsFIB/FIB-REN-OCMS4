<?php 

require_once('../../config_impulsa/config_recursos.php');
/*$conexion = mysql_connect(DB_HOST, DB_USER, DB_PASSWORD);
mysql_select_db(DB_DATABASE);*/

$envio = $_POST['valorCaja1']; 

$seleccio = $mysqli->query("SELECT ".$envio." FROM taula_escassetat_2022 ORDER BY id ASC");


$array_cat = array();

while($row_cat = mysqli_fetch_assoc($seleccio)){
  $array_cat[] = $row_cat;
  
}
$valor_0 = $array_cat[0][$envio];
$valor_1 = $array_cat[1][$envio];
$valor_2 = $array_cat[2][$envio];
$valor_3 = $array_cat[3][$envio];
$valor_4 = $array_cat[4][$envio];
$valor_5 = $array_cat[5][$envio];
echo $valor_0.'-'.$valor_1.'-'.$valor_2.'-'.$valor_3.'-'.$valor_4.'-'.$valor_5;


?>