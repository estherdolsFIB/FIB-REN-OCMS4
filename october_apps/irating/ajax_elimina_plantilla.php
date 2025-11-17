<?php 
include_once('../../config_impulsa/config_recursos.php');
$calc = $_POST["calc"];
$id_form = $_POST["id_form"];

$update = mysqli_query($mysqli, "UPDATE irating_calc".$calc."_form SET titol_plantilla='' WHERE id = " . $id_form);

if ($update) echo "ok";
else echo "ko";

?>