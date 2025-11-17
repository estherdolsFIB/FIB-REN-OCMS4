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
	
	if ($query_establiment) {
		//si ja hi ha el formulari completat generar fila de dades de l'establiment perque no apareixi com a completat
		$query_est_form = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu(id_form, id_usuari, nom_companyia, id_establiment, tipus) VALUES (".$id_form.",".$usu_joomla.",'".$nom."',".mysqli_insert_id($mysqli).",2)");
		if ($query_est_form)
			echo "ok";
		else echo "ko";
	}else echo "ko";
}elseif($tipus=="llicencia") {
	
	$query_add_lic = mysqli_query($mysqli, "INSERT INTO icirchot_date_license(id_usuari, date_first_start,date_start, date_end) VALUES (" . $usu_joomla . ",DATE(NOW()) ,DATE(NOW()), DATE(DATE_ADD(NOW(), INTERVAL 1 YEAR)))");
	if ($query_add_lic) echo "ok"; else echo "ko";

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
			
			if ($habs[$i]<0 || $perns[$i]<0){
				echo "Negatius"; exit;
			}

			if ($habs[$i]=="" || $perns[$i]==""){
				echo "Buits"; exit;
			}
			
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
		$query_form = mysqli_query($mysqli, "INSERT INTO icirchot_form_usu(id_form, id_usuari, nom_companyia, tipus, accept_terms, date_terms, date_form) VALUES
											(".$id_form.", ".$usu_joomla.",'".$nom."',1, 1, NOW(), NOW())"); 
		/* LLICÈNCIA D'ÚS */
		//ES DONA D'ALTA EL FORMULARI, PER TANT, REVISAM LLICÈNCIA
		/***
		 * 
		 * Si l'usuari ja te registre a la taula de llicències icirchot_date_license --> Comprovam si s'ha d'actualizar la llicència un any més 
		 * Si l'usuari no te registre de llicència i l'ha acceptada cream el registre
		 * 
		 ***/

		 $query_lic = mysqli_query($mysqli, "SELECT *, DATE(NOW()) as date_actual FROM icirchot_date_license WHERE id_usuari =" . $usu_joomla . " ORDER BY id DESC LIMIT 1");

		 if (mysqli_num_rows($query_lic)>0) {
			//te llicència, comprovam data
			$lic = mysqli_fetch_assoc($query_lic);
			if ($lic["date_end"]<=$lic["date_actual"]) {
				//ha expirat l'any de llicència, per tant s'ha d'actualitzar la data
				$query_update_lic = mysqli_query($mysqli,"UPDATE icirchot_date_license SET date_start = date_end, date_end = DATE(DATE_ADD(date_end, INTERVAL 1 YEAR)) WHERE id_usuari =" . $usu_joomla);
				echo "UPDATE icirchot_date_license SET date_start = date_end, date_end = DATE(DATE_ADD(date_end, INTERVAL 1 YEAR)) WHERE id_usuari =" . $usu_joomla;
			}
		 }else{
			//cream registre
			$query_add_lic = mysqli_query($mysqli, "INSERT INTO icirchot_date_license(id_usuari, date_first_start,date_start, date_end) VALUES (" . $usu_joomla . ",DATE(NOW()) ,DATE(NOW()), DATE(DATE_ADD(NOW(), INTERVAL 1 YEAR)))");
		 }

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
	$titol_plantilla = $nom = str_replace("'","\'",$_POST["plantilla"]);
	if (!empty($titol_plantilla) && $titol_plantilla!="") {
		/** guardam plantilla usuari **/
		$query_id = mysqli_query($mysqli, "SELECT MAX(id_form) as id FROM icirchot_form_template");
		$result_id = mysqli_fetch_assoc($query_id);
		$id_form_template = $result_id["id"]+1;
			$query_insert_form = mysqli_query($mysqli,
										"INSERT INTO icirchot_form_template (id_form, id_usuari, nom_companyia, tipus, 
										bb1_p1_1, bb1_p1_2, bb1_p1_3,
										bb1_p2_1, bb1_p2_2, bb1_p2_3,
										bb1_p3_1, bb1_p3_2, bb1_p3_3, bb1_p3_4, bb1_p3_5,
										bb1_p4_1, bb1_p4_2, bb1_p4_3, bb1_p4_4, bb1_p4_5,
										bb1_p5_1,
										bb1_p6_1, bb1_p6_2, bb1_p6_3, bb1_p6_4, bb1_p6_5, bb1_p6_6, bb1_p6_7,
										bb1_p7_1,
										bb1_p8_1, bb1_p8_2, bb1_p8_3, bb1_p8_4, bb1_p8_5, bb1_p8_6,
										bb1_p9_1,
										bb1_p10_1, bb1_p10_2,
										bb2_p1_1, bb2_p1_2, bb2_p1_3, bb2_p1_4, bb2_p1_5, bb2_p1_6, bb2_p1_7, bb2_p1_8,
										bb2_p2_1,
										bb2_p3_1,
										bb2_p3_2022,
										bb2_p4_1,
										bb2_p5_1, bb2_p5_2, bb2_p5_3, bb2_p5_4,
										bb2_p6_1, bb2_p6_2, bb2_p6_3,
										bb2_p7_1, bb2_p7_2, bb2_p7_3, bb2_p7_4, bb2_p7_5, bb2_p7_6, bb2_p7_7,
										bb2_p8_1, bb2_p8_2, bb2_p8_3, bb2_p8_4,
										bb2_p9_1, bb2_p9_2, bb2_p9_3, bb2_p9_4,
										bb2_p10_1, bb2_p10_2, bb2_p10_3, bb2_p10_4, bb2_p10_5, bb2_p10_6,
										bb2_p11_1,
										bb2_p12_1_2022, bb2_p12_2_2022,
										bb3_p1_1, bb3_p1_2, bb3_p1_3, bb3_p1_4,
										bb3_p2_1, bb3_p2_2, bb3_p2_3, bb3_p2_4,
										bb3_p3_1, bb3_p3_2, bb3_p3_3, bb3_p3_4,
										bb3_p4_1, bb3_p4_2,
										bb3_p5_1,
										bb3_p6_1,
										bb3_p7_1, bb3_p7_2, bb3_p7_3,
										bb3_p8_1, bb3_p8_2, bb3_p8_3, bb3_p8_4, bb3_p8_5,
										bb3_p9_1, bb3_p9_2, bb3_p9_3, bb3_p9_4, bb3_p9_5, bb3_p9_6, bb3_p9_7,
										bb3_p10_1, bb3_p10_2, bb3_p10_3, bb3_p10_4,
										bb3_p11_1, template_title)
										SELECT ".$id_form_template.",".$usu_joomla.", nom_companyia, 1,
											bb1_p1_1, bb1_p1_2, bb1_p1_3,
											bb1_p2_1, bb1_p2_2, bb1_p2_3,
											bb1_p3_1, bb1_p3_2, bb1_p3_3, bb1_p3_4, bb1_p3_5,
											bb1_p4_1, bb1_p4_2, bb1_p4_3, bb1_p4_4, bb1_p4_5,
											bb1_p5_1,
											bb1_p6_1, bb1_p6_2, bb1_p6_3, bb1_p6_4, bb1_p6_5, bb1_p6_6, bb1_p6_7,
											bb1_p7_1,
											bb1_p8_1, bb1_p8_2, bb1_p8_3, bb1_p8_4, bb1_p8_5, bb1_p8_6,
											bb1_p9_1,
											bb1_p10_1, bb1_p10_2,
											bb2_p1_1, bb2_p1_2, bb2_p1_3, bb2_p1_4, bb2_p1_5, bb2_p1_6, bb2_p1_7, bb2_p1_8,
											bb2_p2_1,
											bb2_p3_1,
											bb2_p3_2022,
											bb2_p4_1,
											bb2_p5_1, bb2_p5_2, bb2_p5_3, bb2_p5_4,
											bb2_p6_1, bb2_p6_2, bb2_p6_3,
											bb2_p7_1, bb2_p7_2, bb2_p7_3, bb2_p7_4, bb2_p7_5, bb2_p7_6, bb2_p7_7,
											bb2_p8_1, bb2_p8_2, bb2_p8_3, bb2_p8_4,
											bb2_p9_1, bb2_p9_2, bb2_p9_3, bb2_p9_4,
											bb2_p10_1, bb2_p10_2, bb2_p10_3, bb2_p10_4, bb2_p10_5, bb2_p10_6,
											bb2_p11_1,
											bb2_p12_1_2022, bb2_p12_2_2022,
											bb3_p1_1, bb3_p1_2, bb3_p1_3, bb3_p1_4,
											bb3_p2_1, bb3_p2_2, bb3_p2_3, bb3_p2_4,
											bb3_p3_1, bb3_p3_2, bb3_p3_3, bb3_p3_4,
											bb3_p4_1, bb3_p4_2,
											bb3_p5_1,
											bb3_p6_1,
											bb3_p7_1, bb3_p7_2, bb3_p7_3,
											bb3_p8_1, bb3_p8_2, bb3_p8_3, bb3_p8_4, bb3_p8_5,
											bb3_p9_1, bb3_p9_2, bb3_p9_3, bb3_p9_4, bb3_p9_5, bb3_p9_6, bb3_p9_7,
											bb3_p10_1, bb3_p10_2, bb3_p10_3, bb3_p10_4,
											bb3_p11_1, '". $titol_plantilla ."'
										FROM icirchot_form_usu WHERE tipus = 1 AND id_form = " . $id_form);

		$query_hotels = mysqli_query($mysqli, "INSERT INTO icirchot_hotels_template (id_usuari, origen, id_form, establiment, habitacions, pernoctacions)
										SELECT ".$usu_joomla.", 2, ".$id_form_template.", establiment, habitacions, pernoctacions
										FROM icirchot_hotels_usu WHERE id_form = " . $id_form);

		$query_insert_form2 = mysqli_query($mysqli,
									"INSERT INTO icirchot_form_template (id_form, id_usuari, nom_companyia, tipus, id_establiment,
									bb1_p1_1, bb1_p1_2, bb1_p1_3,
									bb1_p2_1, bb1_p2_2, bb1_p2_3,
									bb1_p3_1, bb1_p3_2, bb1_p3_3, bb1_p3_4, bb1_p3_5,
									bb1_p4_1, bb1_p4_2, bb1_p4_3, bb1_p4_4, bb1_p4_5,
									bb1_p5_1,
									bb1_p6_1, bb1_p6_2, bb1_p6_3, bb1_p6_4, bb1_p6_5, bb1_p6_6, bb1_p6_7,
									bb1_p7_1,
									bb1_p8_1, bb1_p8_2, bb1_p8_3, bb1_p8_4, bb1_p8_5, bb1_p8_6,
									bb1_p9_1,
									bb1_p10_1, bb1_p10_2,
									bb2_p1_1, bb2_p1_2, bb2_p1_3, bb2_p1_4, bb2_p1_5, bb2_p1_6, bb2_p1_7, bb2_p1_8,
									bb2_p2_1,
									bb2_p3_1,
									bb2_p3_2022,
									bb2_p4_1,
									bb2_p5_1, bb2_p5_2, bb2_p5_3, bb2_p5_4,
									bb2_p6_1, bb2_p6_2, bb2_p6_3,
									bb2_p7_1, bb2_p7_2, bb2_p7_3, bb2_p7_4, bb2_p7_5, bb2_p7_6, bb2_p7_7,
									bb2_p8_1, bb2_p8_2, bb2_p8_3, bb2_p8_4,
									bb2_p9_1, bb2_p9_2, bb2_p9_3, bb2_p9_4,
									bb2_p10_1, bb2_p10_2, bb2_p10_3, bb2_p10_4, bb2_p10_5, bb2_p10_6,
									bb2_p11_1,
									bb2_p12_1_2022, bb2_p12_2_2022,
									bb3_p1_1, bb3_p1_2, bb3_p1_3, bb3_p1_4,
									bb3_p2_1, bb3_p2_2, bb3_p2_3, bb3_p2_4,
									bb3_p3_1, bb3_p3_2, bb3_p3_3, bb3_p3_4,
									bb3_p4_1, bb3_p4_2,
									bb3_p5_1,
									bb3_p6_1,
									bb3_p7_1, bb3_p7_2, bb3_p7_3,
									bb3_p8_1, bb3_p8_2, bb3_p8_3, bb3_p8_4, bb3_p8_5,
									bb3_p9_1, bb3_p9_2, bb3_p9_3, bb3_p9_4, bb3_p9_5, bb3_p9_6, bb3_p9_7,
									bb3_p10_1, bb3_p10_2, bb3_p10_3, bb3_p10_4,
									bb3_p11_1,
									formulari_tancat)
									SELECT ".$id_form_template.",".$usu_joomla.", nom_companyia, 2, h.id,
										bb1_p1_1, bb1_p1_2, bb1_p1_3,
										bb1_p2_1, bb1_p2_2, bb1_p2_3,
										bb1_p3_1, bb1_p3_2, bb1_p3_3, bb1_p3_4, bb1_p3_5,
										bb1_p4_1, bb1_p4_2, bb1_p4_3, bb1_p4_4, bb1_p4_5,
										bb1_p5_1,
										bb1_p6_1, bb1_p6_2, bb1_p6_3, bb1_p6_4, bb1_p6_5, bb1_p6_6, bb1_p6_7,
										bb1_p7_1,
										bb1_p8_1, bb1_p8_2, bb1_p8_3, bb1_p8_4, bb1_p8_5, bb1_p8_6,
										bb1_p9_1,
										bb1_p10_1, bb1_p10_2,
										bb2_p1_1, bb2_p1_2, bb2_p1_3, bb2_p1_4, bb2_p1_5, bb2_p1_6, bb2_p1_7, bb2_p1_8,
										bb2_p2_1,
										bb2_p3_1,
										bb2_p3_2022,
										bb2_p4_1,
										bb2_p5_1, bb2_p5_2, bb2_p5_3, bb2_p5_4,
										bb2_p6_1, bb2_p6_2, bb2_p6_3,
										bb2_p7_1, bb2_p7_2, bb2_p7_3, bb2_p7_4, bb2_p7_5, bb2_p7_6, bb2_p7_7,
										bb2_p8_1, bb2_p8_2, bb2_p8_3, bb2_p8_4,
										bb2_p9_1, bb2_p9_2, bb2_p9_3, bb2_p9_4,
										bb2_p10_1, bb2_p10_2, bb2_p10_3, bb2_p10_4, bb2_p10_5, bb2_p10_6,
										bb2_p11_1,
										bb2_p12_1_2022, bb2_p12_2_2022,
										bb3_p1_1, bb3_p1_2, bb3_p1_3, bb3_p1_4,
										bb3_p2_1, bb3_p2_2, bb3_p2_3, bb3_p2_4,
										bb3_p3_1, bb3_p3_2, bb3_p3_3, bb3_p3_4,
										bb3_p4_1, bb3_p4_2,
										bb3_p5_1,
										bb3_p6_1,
										bb3_p7_1, bb3_p7_2, bb3_p7_3,
										bb3_p8_1, bb3_p8_2, bb3_p8_3, bb3_p8_4, bb3_p8_5,
										bb3_p9_1, bb3_p9_2, bb3_p9_3, bb3_p9_4, bb3_p9_5, bb3_p9_6, bb3_p9_7,
										bb3_p10_1, bb3_p10_2, bb3_p10_3, bb3_p10_4,
										bb3_p11_1,
										NULL
										FROM icirchot_form_usu fu 
										INNER JOIN icirchot_hotels_usu hu
											ON fu.id_establiment = hu.id
										INNER JOIN icirchot_hotels_template h
											ON hu.establiment = h.establiment
											AND hu.habitacions = h.habitacions
											AND hu.pernoctacions = h.pernoctacions											
										WHERE fu.tipus = 2 AND h.id_form=".$id_form_template." AND fu.id_form=" . $id_form);
		
		if ($query_form && $query_insert_form && $query_hotels && $query_insert_form2) echo "ok" . "///".$id_form_template;
		else 	 echo "ko";

	}else{
		if ($query_form) echo "ok";
		else 	 echo "ko";
	}
}elseif($tipus=="eliminar_template"){
	$id_form_template = $_POST["template_id"];
	$query_form = mysqli_query($mysqli,"DELETE FROM icirchot_form_template WHERE id_form = ".$id_form_template);
	$query_form2 = mysqli_query($mysqli,"DELETE FROM icirchot_hotels_template WHERE id_form = ".$id_form_template);

	if ($query_form && $query_form2) echo "ok"; else echo "ko";
}


?>