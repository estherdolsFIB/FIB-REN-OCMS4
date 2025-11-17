<?php 
include('dades_form.php');
$id = $_POST["id"];
$tipus = $_POST["tipus"];

if ($tipus=="edit") {
	$nom = str_replace("'","\'",$_POST["nom"]);
	$hab = ($_POST["hab"]=='' ? "NULL" : $_POST["hab"]);
	$per = ($_POST["per"]=='' ? "NULL" : $_POST["per"]);
	
	

	$query_establiment = mysqli_query($mysqli,"UPDATE icirchot_hotels_2023 SET establiment = '".$nom."', habitacions = ".$hab.", pernoctacions = ".$per." WHERE id = ".$id);
	
	if ($query_establiment) echo "ok";
	else echo "ko";
	
}elseif($tipus=="delete") {
	$query_establiment = mysqli_query($mysqli,"DELETE FROM icirchot_hotels_2023 WHERE id = ".$id);
	$query_establiment2 = mysqli_query($mysqli,"DELETE FROM icirchot_form_base_2023 WHERE id_establiment = ".$id);
	if ($query_establiment) echo "ok";
	else echo "ko";

}elseif ($tipus=="add"){
	$nom = str_replace("'","\'",$_POST["nom"]);
	$hab = $_POST["hab"];
	$per = $_POST["per"];
	$query_establiment = mysqli_query($mysqli,"INSERT INTO icirchot_hotels_2023 (origen, id_usuari, establiment, habitacions, pernoctacions) VALUES  (1,'".$id_usuari."', '".$nom."', '".$hab."', '".$per."')");
	
	//echo "INSERT INTO icirchot_hotels_2023 (origen, establiment, habitacions, pernoctacions) VALUES (1, '".$nom."', '".$hab."', '".$per."')";
	if ($query_establiment) echo "ok";
	else echo "ko";
}elseif ($tipus=="nom"){
	$nom = str_replace("'","\'",$_POST["nom"]);
	$query_establiment = mysqli_query($mysqli,"UPDATE icirchot_usu_base SET empresa = '".$nom."' WHERE id = ".$id_usuari);
	if ($query_establiment) echo "ok";
	else echo "ko";
}elseif($tipus=="micompania") {
	$nom = str_replace(",","\,",str_replace("'","\'",$_POST["nom"]));
	
	//$nom = str_replace("'","\'",$_POST["nom"]);
	$query_establiment = mysqli_query($mysqli,"UPDATE icirchot_usu_base SET empresa = '".$nom."' WHERE id = ".$id_usuari);
	if ($query_establiment) {
		$ids = explode(',',$_POST["ids"]);
		$noms = explode(',',str_replace("'","\'",$_POST["denominacions"]));
		$habs = explode(',',$_POST["habs"]);
		$perns = explode(',',$_POST["perns"]);
		for ($i=0; $i<count($ids); $i++){
			//echo "UPDATE icirchot_hotels_2023 SET establiment = '".$noms[$i]."', habitacions = ".$habs[$i].", pernoctacions = ".$perns[$i]." WHERE id = ".$ids[$i];
			if ($habs[$i]<0 || $perns[$i]<0){
				echo "Negatius"; exit;
			}

			if ($habs[$i]=="" || $perns[$i]==""){
				echo "Buits"; exit;
			}

			$query = mysqli_query($mysqli,"UPDATE icirchot_hotels_2023 SET establiment = '".str_replace("**.**",",",$noms[$i])."', habitacions = ".($habs[$i]=='' ? 'NULL' : $habs[$i]).", pernoctacions = ".($perns[$i]=='' ? 'NULL' : $perns[$i])." WHERE id = ".$ids[$i]);

			if (!$query) {
				echo "ko"; exit;
			}
		}
		echo "ok";
		
	}else echo "ko";
	
	
}elseif($tipus=="tancar_form"){
	$query_form = mysqli_query($mysqli,"UPDATE icirchot_form_base_2023 SET formulari_tancat = 1 WHERE id_form = ".$id_form);
	if ($query_form) echo "ok";
	else 	 echo "ko";
}

?>