<?php
$id_form = $_POST['id_form'];
$nom_img = $_POST['div'];
$formulari = $_POST['tipo'];
$ruta = 'img/'.$formulari.'_'.$id_form.'/';
$fileName = $ruta . $nom_img.'.png';
if(!file_exists($ruta)) mkdir ($ruta);

$imagedata = base64_decode($_POST['imgdata']);
//path where you want to upload image
//$imageurl  = 'http://www.impulsabalears.org/iautodiagnostic/'.$fileName;
file_put_contents($fileName,$imagedata);
//echo $imageurl;
?>