<?php 
include('dades_form_usu.php');
$id = $_POST["id"];
$tipus = $_POST["tipus"];
//$id_form = $_POST["id_form"];

if ($tipus=="edit") {
	$nom = str_replace("'","\'",$_POST["nom"]);
	$hab = ($_POST["hab"]=='' ? "NULL" : $_POST["hab"]);
	$per = ($_POST["per"]=='' ? "NULL" : $_POST["per"]);
	
	$query_establiment = mysqli_query($mysqli,"UPDATE icirchot_hotels_usu SET establiment = '".$nom."', habitacions = ".$hab.", pernoctacions = ".$per." WHERE id = ".$id);
	
	if ($query_establiment) echo "ok";
	else echo "ko";
	
}elseif($tipus=="delete") {
	$query_establiment = mysqli_query($mysqli,"DELETE FROM icirchot_hotels_usu WHERE id = ".$id);
	$query_establiment2 = mysqli_query($mysqli,"DELETE FROM icirchot_form_usu WHERE id_establiment = ".$id);
	if ($query_establiment) echo "ok";
	else echo "ko";

}elseif ($tipus=="add"){
	$nom = str_replace("'","\'",$_POST["nom"]);
	$hab = $_POST["hab"];
	$per = $_POST["per"];
	$query_establiment = mysqli_query($mysqli,"INSERT INTO icirchot_hotels_usu (origen, id_usuari,id_form, establiment, habitacions, pernoctacions) VALUES  (2,'".$usu_joomla."','".$id_form."', '".$nom."', '".$hab."', '".$per."')");
	
	//echo "INSERT INTO icirchot_hotels_usu (origen, id_usuari,id_form, establiment, habitacions, pernoctacions) VALUES  (2,'".$usu_joomla."','".$id_form."', '".$nom."', '".$hab."', '".$per."')";
	//echo "INSERT INTO icirchot_hotels_usu (origen, establiment, habitacions, pernoctacions) VALUES (1, '".$nom."', '".$hab."', '".$per."')";
	if ($query_establiment) {
		//si ja hi ha el formulari completat generar fila de dades de l'establiment perque no apareixi com a completat
		$query_est_form = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu(id_form, id_usuari, nom_companyia, id_establiment, tipus) VALUES (".$id_form.",".$usu_joomla.",'".$nom."',".mysqli_insert_id($mysqli).",2)");
		if ($query_est_form)
			echo "ok";
		else echo "ko";
	}else echo "ko";
}elseif($tipus=="micompania") {
	$nom = str_replace(",","\,",str_replace("'","\'",$_POST["nom"]));
	
	//$nom = str_replace("'","\'",$_POST["nom"]);
	$query_establiment = mysqli_query($mysqli,"UPDATE icirchot_form_usu SET nom_companyia = '".$nom."' WHERE id_form = ".$id_form);

	if ($query_establiment) {
		$ids = explode(',',$_POST["ids"]);
		$noms = explode(',',str_replace("'","\'",$_POST["denominacions"]));
		$habs = explode(',',$_POST["habs"]);
		$perns = explode(',',$_POST["perns"]);
		for ($i=0; $i<count($ids); $i++){
			//echo "UPDATE icirchot_hotels_usu SET establiment = '".$noms[$i]."', habitacions = ".$habs[$i].", pernoctacions = ".$perns[$i]." WHERE id = ".$ids[$i];
			$query = mysqli_query($mysqli,"UPDATE icirchot_hotels_usu SET establiment = '".str_replace("**.**",",",$noms[$i])."', habitacions = ".($habs[$i]=='' ? 'NULL' : $habs[$i]).", pernoctacions = ".($perns[$i]=='' ? 'NULL' : $perns[$i])." WHERE id = ".$ids[$i]);

			if (!$query) {
				echo "ko"; exit;
			}
		}
		echo "ok";
		
	}else{
		
		$query_id = mysqli_query($mysqli, "SELECT MAX(id_form) as id FROM icirchot_form_usu");
		$result_id = mysqli_fetch_assoc($query_id);
		$id_form = $result_id["id"]+1;
		$query_form = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu(id_form, id_usuari, nom_companyia, tipus, accept_terms, date_terms) VALUES
											(".$id_form.", ".$usu_joomla.",'".$nom."',1, 1, NOW())");

		if ($query_form) {
			$ids = explode(',',$_POST["ids"]);
			$noms = explode(',',str_replace("'","\'",$_POST["denominacions"]));
			$habs = explode(',',$_POST["habs"]);
			$perns = explode(',',$_POST["perns"]);
			if ($_POST["ids"]!=""){
				for ($i=0; $i<count($ids); $i++){
				//echo "UPDATE icirchot_hotels_usu SET establiment = '".$noms[$i]."', habitacions = ".$habs[$i].", pernoctacions = ".$perns[$i]." WHERE id = ".$ids[$i];
					$query = mysqli_query($mysqli,"UPDATE icirchot_hotels_usu SET establiment = '".str_replace("**.**",",",$noms[$i])."', habitacions = ".($habs[$i]=='' ? 'NULL' : $habs[$i]).", pernoctacions = ".($perns[$i]=='' ? 'NULL' : $perns[$i])." WHERE id = ".$ids[$i]);

					if (!$query) {
						echo "ko"; exit;
					}
				}
			}
		
		}
		echo "ok";
	} 
	
	
}elseif($tipus=="tancar_form"){
	$query_form = mysqli_query($mysqli,"UPDATE icirchot_form_usu SET formulari_tancat = 1 WHERE id_form = ".$id_form);
	echo "UPDATE icirchot_form_usu SET formulari_tancat = 1 WHERE id_form = ".$id_form;
	if ($query_form) echo "ok";
	else 	 echo "ko";
}

?>