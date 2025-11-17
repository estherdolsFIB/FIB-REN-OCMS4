<?php
include_once('../../config_impulsa/config_recursos_test.php');
//include('dades_form.php');
$query = mysqli_query($mysqli,"SELECT * FROM icirchot_hotels_usu WHERE id_usuari = " . $_GET["usu_joomla"]);
if (mysqli_num_rows($query)>0) {
	//hi ha hotels d'alta, comprovam que tenguin tots els camps plens
	$query2 = mysqli_query($mysqli,"SELECT * FROM icirchot_hotels_usu WHERE (establiment is null or establiment = '' or habitacions is null or pernoctacions is null) and id_usuari = " . $_GET["usu_joomla"]);
	
	//echo "SELECT * FROM icirchot_hotels_usu WHERE (establiment is null or establiment = '' or habitacions is null or pernoctacions is null) and id_usuari = " . $_GET["usu_joomla"];
	
	if (mysqli_num_rows($query2)==0) echo "ok";
	else echo "ko";
}else{
	//no hi ha cap hotel donat d'alta
	echo "ko";
}

?>