
<?php
$formulari = $_POST['tipo']; 
$id_form = $_POST['id_form'];
$nom_img = $_POST['div'];
$ruta = 'img/'.$formulari.'_'.$id_form.'/';
$fileName = $ruta . $nom_img.'.png';
if(!file_exists($ruta)) mkdir ($ruta);

$image = $_POST["image"];

$image = explode(";", $image)[1];
$image = explode(",", $image)[1];
$image = str_replace(" ", "+", $image);

$image = base64_decode($image);
file_put_contents($fileName, $image);
/*$img = str_replace(' ', '+', $_POST['bin_data']);
$img = base64_decode($img);
$im = imagecreatefromstring($img);

if ($im !== false) {
// Save image in the specified location
imagepng($im, $fileName);
imagedestroy($im);*/
echo "Saved successfully";
/*}
else {
echo 'An error occurred.';
}*/

?>