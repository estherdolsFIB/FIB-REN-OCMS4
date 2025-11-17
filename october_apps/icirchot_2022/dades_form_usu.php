<?php

include_once('../../config_impulsa/config_recursos_test.php');
//session_destroy();
error_reporting(0);
if(!isset($_SESSION)) session_start();
$mysqli->query("SET NAMES utf8");	
$usu_joomla = $_SESSION["usu_joomla"];


/***** 
	hem de fer les comprovacions 
		1--> Mirar si és un dels 13
			1.1 --> Te ja formulari començat?
					--> Si no en te, recuperam el formulari amb la informació de base
					--> Si ja en te, està tancat?
						--> Si està tancat opció de recuperar inicial o recuperar anterior
						--> Si no està tancat, recuperar informació
		2--> No és usu de base
			2.1 --> Si te formulari iniciat i no tancat --> Recuperam
			2.2 --> Si no te formulari o està tancat --> Comença de 0

*****/

/*** COMPROVAM QUE L'USUARI NO HAGI EXCEDIT EL LÍMIT D'ÚS COMERCIAL DE L'APLICACIÓ ***/
$sql_lic = mysqli_query($mysqli, "SELECT * FROM icirchot_license WHERE userID = " . $usu_joomla);
$limit_forms = false;

if (mysqli_num_rows($sql_lic)==0) { //no tenen llicència, per tant s'ha de comprovar que n osuperin el límit d'autodiagnòstics gratuits
	//echo "SELECT DISTINCT id_form FROM icirchot_form_usu WHERE formulari_tancat = 1 AND YEAR(date_form) = YEAR(CURRENT_DATE) AND id_usuari = " . $usu_joomla;
	$sql_nForms = mysqli_query($mysqli, "SELECT DISTINCT id_form FROM icirchot_form_usu WHERE formulari_tancat = 1 AND YEAR(date_form) = YEAR(CURRENT_DATE) AND id_usuari = " . $usu_joomla);

	if (mysqli_num_rows($sql_nForms)>=15) {
		$limit_forms = true;
		echo "<script type=\"text/javascript\">inici_pagina('limit');</script>";
		//echo "<script>$( document ).ready( function () { $('#modal_limit')[0].click(); });</script>";
	}
}


/*** FI COMPROVACIÓ LLICÈNCIA ***/

$form=array();
$query_usuari = mysqli_query($mysqli, "SELECT icirchot_usu_base.* FROM icirchot_usu_base 
										INNER JOIN icirchot_usus_joomla ON icirchot_usu_base.id_joomla = icirchot_usus_joomla.usu_base
										WHERE icirchot_usus_joomla.usu_secundari = ". $usu_joomla);


$info_usuari = mysqli_fetch_assoc($query_usuari);
$id_form = 0;
if (mysqli_num_rows($query_usuari)>0) {
	//és un dels 13
	$query_formularis = mysqli_query($mysqli,"SELECT * FROM icirchot_form_usu WHERE tipus = 1 AND id_usuari = " . $usu_joomla . " ORDER BY id_form DESC LIMIT 1");
	if (mysqli_num_rows($query_formularis)>0){ //te formulari
		$form = mysqli_fetch_assoc($query_formularis);
		if($form["formulari_tancat"]==1){
			if ($resultats==1){ //venim de resultats --> recuperam el darrrer formulari;
				echo "<script type='text/javascript'>$( document ).ready( function () { recupera_formulari(0," . $usu_joomla . ",".$terms."); });</script>";
			}else{ ///POPUP TRIAR FORMULARI (DARRER FET O INICIAL)
				if ($terms == 1 & !$limit_forms) echo "<script>$( document ).ready( function () { $('#modal_sense')[0].click(); });</script>";
				else echo "<script type=\"text/javascript\">inici_pagina('terms');</script>";
			}
		}else{
			$id_form = $form["id"];
		}
		//$id_usuari = 0;
	}else{
		//no te formulari, per tant carregam inicial
		if ($terms == 0) echo "<script type=\"text/javascript\">inici_pagina('terms');</script>";
		$query_formularis = mysqli_query($mysqli,"SELECT * FROM icirchot_form_base WHERE tipus = 1 AND id_usuari = " . $info_usuari["id"] . " ORDER BY id_form DESC LIMIT 1");
		$form = mysqli_fetch_assoc($query_formularis);
		
		$query_id = mysqli_query($mysqli, "SELECT MAX(id_form) as id FROM icirchot_form_usu");
		$result_id = mysqli_fetch_assoc($query_id);
		$id_form = $result_id["id"]+1;
		$query_insert_form = mysqli_query($mysqli,
										 "INSERT INTO icirchot_form_usu (id_form, id_usuari, nom_companyia, tipus, 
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
										 	bb2_p10_1, bb2_p10_2, bb2_p10_3, bb2_p10_4, bb2_p10_5,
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
											formulari_tancat,
											accept_terms, date_terms, date_form)
											SELECT ".$id_form.",".$usu_joomla.", '".$info_usuari["empresa"]."',1,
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
												bb2_p10_1, bb2_p10_2, bb2_p10_3, bb2_p10_4, bb2_p10_5,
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
												NULL, ".$terms.", NOW(), NOW() FROM icirchot_form_base WHERE tipus = 1 AND formulari_tancat = 1 AND id_usuari = ".$info_usuari["id"]);
		
		
		//$id_form = mysqli_insert_id($mysqli);
		$query_hotels = mysqli_query($mysqli, "INSERT INTO icirchot_hotels_usu (id_usuari, origen, id_form, establiment, habitacions, pernoctacions)
										SELECT ".$usu_joomla.", 2, ".$id_form.", establiment, habitacions, pernoctacions
										FROM icirchot_hotels WHERE id_usuari = ".$info_usuari["id"]);
		
		/** insert preguntes per establiment **/
		$query_insert_form2 = mysqli_query($mysqli,
										 "INSERT INTO icirchot_form_usu (id_form, id_usuari, nom_companyia, tipus, id_establiment,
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
										 	bb2_p10_1, bb2_p10_2, bb2_p10_3, bb2_p10_4, bb2_p10_5,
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
											formulari_tancat, date_form)
											SELECT ".$id_form.",".$usu_joomla.", '".$info_usuari["empresa"]."', 2, hu.id,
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
												bb2_p10_1, bb2_p10_2, bb2_p10_3, bb2_p10_4, bb2_p10_5,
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
												NULL, NOW()
												FROM icirchot_form_base f 
												INNER JOIN icirchot_hotels h
													ON h.id = f.id_establiment
													and origen = 1
												INNER JOIN icirchot_hotels_usu hu
													ON hu.establiment = h.establiment
													AND hu.habitacions = h.habitacions
													AND hu.pernoctacions = h.pernoctacions
													AND hu.id_form = ".$id_form."
												WHERE f.tipus = 2 and f.formulari_tancat = 1 AND f.id_usuari = ".$info_usuari["id"]);
		
	
		echo "<script>$( document ).ready( function () { document.location.reload(); });</script>";
	}
}else{
	
	$query_formularis = mysqli_query($mysqli,"SELECT * FROM icirchot_form_usu WHERE tipus = 1 AND (formulari_tancat is null or formulari_tancat = 0) AND id_usuari = " . $usu_joomla . " ORDER BY id_form DESC LIMIT 1");
	
	
	if (mysqli_num_rows($query_formularis)>0){ //te formulari
		$form = mysqli_fetch_assoc($query_formularis);
			$id_form = $form["id"];
			if ($terms == 0) echo "<script type=\"text/javascript\">inici_pagina('terms');</script>";
	}else {
		if ($terms == 0) echo "<script type=\"text/javascript\">inici_pagina('terms');</script>";
	}
	//no és un dels 13
	
}

$bb = (!empty($_GET["actiu"]) ? $_GET["actiu"] : "");
$pregunta = (!empty($_GET["p"]) ? $_GET["p"] : "");

$empresa = $form["nom_companyia"];
$id_form = "";
$bb1_p1_1 = ""; $bb1_p1_2 = ""; $bb1_p1_3 = "";
$bb1_p2_1 = ""; $bb1_p2_2 = ""; $bb1_p2_3 = "";
$bb1_p3_1 = ""; $bb1_p3_2 = ""; $bb1_p3_3 = ""; $bb1_p3_4 = ""; $bb1_p3_5 = "";
$bb1_p4_1 = ""; $bb1_p4_2 = ""; $bb1_p4_3 = ""; $bb1_p4_4 = ""; $bb1_p4_5 = "";
$bb1_p5_1 = "";
$bb1_p6_1 = ""; $bb1_p6_2 = ""; $bb1_p6_3 = ""; $bb1_p6_4 = ""; $bb1_p6_5 = ""; $bb1_p6_6 = ""; $bb1_p6_7 = "";
$bb1_p7_1 = "";
$bb1_p8_1 = ""; $bb1_p8_2 = ""; $bb1_p8_3 = ""; $bb1_p8_4 = ""; $bb1_p8_5 = ""; $bb1_p8_6 = "";
$bb1_p9_1 = "";
$bb1_p10_1 = ""; $bb1_p10_2 = "";

$bb2_p1_1 = ""; $bb2_p1_2 = ""; $bb2_p1_3 = ""; $bb2_p1_4 = ""; $bb2_p1_5 = ""; $bb2_p1_6 = ""; $bb2_p1_7 = ""; $bb2_p1_8 = "";
$bb2_p2_1 = "";
$bb2_p3_1 = "";
$bb2_p4_1 = "";
$bb2_p5_1 = ""; $bb2_p5_2 = ""; $bb2_p5_3 = ""; $bb2_p5_4 = ""; 
$bb2_p6_1 = ""; $bb2_p6_2 = ""; $bb2_p6_3 = ""; 
$bb2_p7_1 = ""; $bb2_p7_2 = ""; $bb2_p7_3 = ""; $bb2_p7_4 = ""; $bb2_p7_5 = ""; $bb2_p7_6 = "";
$bb2_p8_1 = ""; $bb2_p8_2 = ""; $bb2_p8_3 = ""; $bb2_p8_4 = ""; 
$bb2_p9_1 = ""; $bb2_p9_2 = ""; $bb2_p9_3 = ""; $bb2_p9_4 = ""; 
$bb2_p10_1 = ""; $bb2_p10_2 = ""; $bb2_p10_3 = ""; $bb2_p10_4 = ""; $bb2_p10_5 = ""; 
$bb2_p11_1 = ""; 
$bb2_p12_1_2022 = ""; $bb2_p12_2_2022 = "";

$bb3_p1_1 = ""; $bb3_p1_2 = ""; $bb3_p1_3 = ""; $bb3_p1_4 = ""; 
$bb3_p2_1 = ""; $bb3_p2_2 = ""; $bb3_p2_3 = ""; $bb3_p2_4 = ""; 
$bb3_p3_1 = ""; $bb3_p3_2 = ""; $bb3_p3_3 = ""; $bb3_p3_4 = ""; 
$bb3_p4_1 = ""; $bb3_p4_2 = ""; 
$bb3_p5_1 = ""; 
$bb3_p6_1 = ""; $bb3_p6_2 = ""; $bb3_p6_3 = ""; $bb3_p6_4 = ""; 
$bb3_p7_1 = ""; $bb3_p7_2 = ""; $bb3_p7_3 = ""; 
$bb3_p8_1 = ""; $bb3_p8_2 = ""; $bb3_p8_3 = ""; $bb3_p8_4 = ""; $bb3_p8_5 = "";
$bb3_p9_1 = ""; $bb3_p9_2 = ""; $bb3_p9_3 = ""; $bb3_p9_4 = ""; $bb3_p9_5 = ""; $bb3_p9_6 = ""; $bb3_p9_7 = ""; 
$bb3_p10_1 = ""; $bb3_p10_2 = ""; $bb3_p10_3 = ""; $bb3_p10_4 = ""; 
$bb3_p11_1 = ""; 

$bb1_p1_completa = false; $bb1_p2_completa = false; $bb1_p3_completa = false; $bb1_p4_completa = false; $bb1_p5_completa = false;
$bb1_p6_completa = false; $bb1_p7_completa = false; $bb1_p8_completa = false; $bb1_p9_completa = false; $bb1_p10_completa = false;
$bb2_p1_completa = false; $bb2_p2_completa = false; $bb2_p3_completa = false; $bb2_p4_completa = false; $bb2_p5_completa = false;
$bb2_p6_completa = false; $bb2_p7_completa = false; $bb2_p8_completa = false; $bb2_p9_completa = false; $bb2_p10_completa = false; $bb2_p11_completa = false; $bb2_p12_completa = false;
$bb3_p1_completa = false; $bb3_p2_completa = false; $bb3_p3_completa = false; $bb3_p4_completa = false; $bb3_p5_completa = false;
$bb3_p6_completa = false; $bb3_p7_completa = false; $bb3_p8_completa = false; $bb3_p9_completa = false; $bb3_p10_completa = false; $bb3_p11_completa = false;

$respostes_bb1 = 0; $respostes_bb2 = 0; $respostes_bb3 = 0;
$status = 0;
//if ($id_usuari==19) $status = 1;
//$query_form = mysqli_query($mysqli, "SELECT * FROM icirchot_form_base WHERE tipus = 1 AND id_usuari = ".$id_usuari); //formulari cadena
if (!empty($form)>0) {
	//$form = mysqli_fetch_assoc($query_form);
	$id_form = $form["id_form"];
	$query_hotels = mysqli_query($mysqli,"SELECT id, establiment, habitacions, pernoctacions FROM icirchot_hotels_usu WHERE origen = 2 AND id_form = " . $id_form ." ORDER BY establiment ASC");
	$array_hotels = array();
	if (mysqli_num_rows($query_hotels)>0) {
		while ($row_hotel = mysqli_fetch_assoc($query_hotels)) {
			$array_hotels[] = $row_hotel;
		}
	}
	if ($form["formulari_tancat"]==1 && !empty($form["formulari_tancat"])) $status=1;
	
	/*** DESAGREGACIÓ ESTABLIMENTS ***/
	$query_ests = mysqli_query($mysqli, "SELECT h.id as id_est, h.establiment, f.* FROM icirchot_hotels_usu h 
										INNER JOIN icirchot_form_usu f 
											ON h.id = f.id_establiment 
											AND h.id_usuari = f.id_usuari
											AND f.tipus = 2 
											AND f.id_form = ".$id_form."
										WHERE h.id_usuari = ".$usu_joomla."
										ORDER BY h.establiment ASC");
	if (mysqli_num_rows($query_ests)==0){
		$query_ests = mysqli_query($mysqli, "SELECT h.id as id_est, h.establiment, f.* FROM icirchot_hotels_usu h 
											LEFT JOIN icirchot_form_usu f 
												ON h.id = f.id_establiment 
												AND h.id_usuari = f.id_usuari
												AND f.tipus = 2 
												AND f.id_form = ".$id_form."
											WHERE h.id_usuari = ".$usu_joomla." and h.id is not null
											ORDER BY h.establiment ASC");
		
	}

	$array_est_preguntes = array();
	while ( $row_hotel = mysqli_fetch_assoc($query_ests)) {
		$array_est_preguntes[] = $row_hotel;
	}	
	
	$bb1_p1_1 = (!empty($form["bb1_p1_1"]) ? number_format($form["bb1_p1_1"],2,',','.') : "");
	$bb1_p1_2 = (!empty($form["bb1_p1_2"]) ? number_format($form["bb1_p1_2"],2,',','.') : "");
	$bb1_p1_3 = (!empty($form["bb1_p1_3"]) ? number_format($form["bb1_p1_3"],2,',','.') : "");
	

	if ($bb1_p1_1 != "" && $bb1_p1_2 != "" && $bb1_p1_3 != "") {
		$bb1_p1_completa = true;
		$respostes_bb1++;
	}
	
	
	$bb1_p2_1 = (!empty($form["bb1_p2_1"]) ? number_format($form["bb1_p2_1"],1,',','.') : "");
	$bb1_p2_2 = (!empty($form["bb1_p2_2"]) ? number_format($form["bb1_p2_2"],1,',','.') : "");
	$bb1_p2_3 = (!empty($form["bb1_p2_3"]) ? number_format($form["bb1_p2_3"],1,',','.') : "");
	
	
	if ($bb1_p2_1 != "" && $bb1_p2_2 != "" && $bb1_p2_3 != "") {
		$bb1_p2_completa = true;
		$respostes_bb1++;
	}
	
	$bb1_p3_1 = (!empty($form["bb1_p3_1"]) ? $form["bb1_p3_1"] : false);
	$bb1_p3_2 = (!empty($form["bb1_p3_2"]) ? $form["bb1_p3_2"] : false);
	$bb1_p3_3 = (!empty($form["bb1_p3_3"]) ? $form["bb1_p3_3"] : false);
	$bb1_p3_4 = (!empty($form["bb1_p3_4"]) ? $form["bb1_p3_4"] : false);
	$bb1_p3_5 = (!empty($form["bb1_p3_5"]) ? $form["bb1_p3_5"] : false);
	
	if ($bb1_p3_1!=0 || $bb1_p3_2!=0  || $bb1_p3_3!=0 || $bb1_p3_4!=0 || $bb1_p3_5!=0){
		$bb1_p3_completa = true;
		$respostes_bb1++;
	}
	
	
	$bb1_p4_1 = (!empty($form["bb1_p4_1"]) ? $form["bb1_p4_1"] : "");
	$bb1_p4_2 = (!empty($form["bb1_p4_2"]) ? $form["bb1_p4_2"] : "");
	$bb1_p4_3 = (!empty($form["bb1_p4_3"]) ? $form["bb1_p4_3"] : "");
	$bb1_p4_4 = (!empty($form["bb1_p4_4"]) ? $form["bb1_p4_4"] : "");
	$bb1_p4_5 = (!empty($form["bb1_p4_5"]) ? $form["bb1_p4_5"] : "");
	
	if ($bb1_p4_1!="" || $bb1_p4_2!=""|| $bb1_p4_3!="" || $bb1_p4_4!="" || $bb1_p4_5!=""){
		$bb1_p4_completa = true;
		$respostes_bb1++;
	}
	
	$bb1_p5_1 = (!empty($form["bb1_p5_1"]) ? number_format($form["bb1_p5_1"],1,',','.') : "");
	
	if ($bb1_p5_1!=""){
		$bb1_p5_completa = true;
		$respostes_bb1++;
	}
	
	
	$bb1_p6_1 = (!empty($form["bb1_p6_1"]) ? $form["bb1_p6_1"] : "");
	$bb1_p6_2 = (!empty($form["bb1_p6_2"]) ? $form["bb1_p6_2"] : "");
	$bb1_p6_3 = (!empty($form["bb1_p6_3"]) ? $form["bb1_p6_3"] : "");
	$bb1_p6_4 = (!empty($form["bb1_p6_4"]) ? $form["bb1_p6_4"] : "");
	$bb1_p6_5 = (!empty($form["bb1_p6_5"]) ? $form["bb1_p6_5"] : "");
	$bb1_p6_6 = (!empty($form["bb1_p6_6"]) ? $form["bb1_p6_6"] : "");
	$bb1_p6_7 = (!empty($form["bb1_p6_7"]) ? $form["bb1_p6_7"] : "");
	
	if ($bb1_p6_1!="" || $bb1_p6_2!=""|| $bb1_p6_3!="" || $bb1_p6_4!="" || $bb1_p6_5!="" || $bb1_p6_6!="" || $bb1_p6_7!=""){
		$bb1_p6_completa = true;
		$respostes_bb1++;
	}
	
	$bb1_p7_1 = (!empty($form["bb1_p7_1"]) ? number_format($form["bb1_p7_1"],1,',','.') : "");
	
	if ($bb1_p7_1!=""){
		$bb1_p7_completa = true;
		$respostes_bb1++;
	}
	
	
	$bb1_p8_1 = (!empty($form["bb1_p8_1"]) ? $form["bb1_p8_1"] : "");
	$bb1_p8_2 = (!empty($form["bb1_p8_2"]) ? $form["bb1_p8_2"] : "");
	$bb1_p8_3 = (!empty($form["bb1_p8_3"]) ? $form["bb1_p8_3"] : "");
	$bb1_p8_4 = (!empty($form["bb1_p8_4"]) ? $form["bb1_p8_4"] : "");
	$bb1_p8_5 = (!empty($form["bb1_p8_5"]) ? $form["bb1_p8_5"] : "");
	$bb1_p8_6 = (!empty($form["bb1_p8_6"]) ? $form["bb1_p8_6"] : "");
	
	if ($bb1_p8_1!="" || $bb1_p8_2!=""|| $bb1_p8_3!="" || $bb1_p8_4!="" || $bb1_p8_5!="" || $bb1_p8_6!=""){
		$bb1_p8_completa = true;
		$respostes_bb1++;
	}
	
	$bb1_p9_1 = (!empty($form["bb1_p9_1"]) ? number_format($form["bb1_p9_1"],1,',','.') : "");
	
	if ($bb1_p9_1!=""){
		$bb1_p9_completa = true;
		$respostes_bb1++;
	}
	
	$bb1_p10_1 = (!empty($form["bb1_p10_1"]) ? $form["bb1_p10_1"] : "");
	$bb1_p10_2 = (!empty($form["bb1_p10_2"]) ? $form["bb1_p10_2"] : "");
	
	if ($bb1_p10_1!="" || $bb1_p10_2){
		$bb1_p10_completa = true;
		$respostes_bb1++;
	}
	
	
	/*** BB2 ***/
	$cont_bb2_p1=0;
	for ($i=0; $i<count($array_est_preguntes); $i++){
		if ($array_est_preguntes[$i]["bb2_p1_1"]==1 || $array_est_preguntes[$i]["bb2_p1_2"]==1 || $array_est_preguntes[$i]["bb2_p1_3"]==1 || $array_est_preguntes[$i]["bb2_p1_4"]==1 || $array_est_preguntes[$i]["bb2_p1_5"]==1 || $array_est_preguntes[$i]["bb2_p1_6"]==1 || $array_est_preguntes[$i]["bb2_p1_7"]==1 || $array_est_preguntes[$i]["bb2_p1_8"]==1)	$cont_bb2_p1++;
	}
	if ($cont_bb2_p1 == count($array_est_preguntes) && $cont_bb2_p1>0) {
		$bb2_p1_completa = true;
		$respostes_bb2++;
	}
	
	
	$bb2_p2_1 = (!empty($form["bb2_p2_1"]) ? number_format($form["bb2_p2_1"],1,',','.') : "");
	
	if ($bb2_p2_1!=""){
		$bb2_p2_completa = true;
		$respostes_bb2++;
	}
	
	$cont_bb2_p3=0;
	for ($i=0; $i<count($array_est_preguntes); $i++){
		if ($array_est_preguntes[$i]["bb2_p3_2022"]>=0 && strlen($array_est_preguntes[$i]["bb2_p3_2022"])>0)	$cont_bb2_p3++;
	}
	if ($cont_bb2_p3 == count($array_est_preguntes) && $cont_bb2_p3>0) {
		$bb2_p3_completa = true;
		$respostes_bb2++;
	}
	
	$bb2_p4_1 = (!empty($form["bb2_p4_1"]) ? number_format($form["bb2_p4_1"],1,',','.') : "");
	
	if ($bb2_p4_1!=""){
		$bb2_p4_completa = true;
		$respostes_bb2++;
	}
	
	$bb2_p5_1 = (!empty($form["bb2_p5_1"]) ? number_format($form["bb2_p5_1"],1,',','.') : "");
	$bb2_p5_2 = (!empty($form["bb2_p5_2"]) ? number_format($form["bb2_p5_2"],1,',','.') : "");
	$bb2_p5_3 = (!empty($form["bb2_p5_3"]) ? number_format($form["bb2_p5_3"],1,',','.') : "");
	$bb2_p5_4 = (!empty($form["bb2_p5_4"]) ? number_format($form["bb2_p5_4"],1,',','.') : "");
	
	if ($bb2_p5_1!="" && $bb2_p5_2!="" && $bb2_p5_3!="" && $bb2_p5_4!=""){
		$bb2_p5_completa = true;
		$respostes_bb2++;
	}
	
	$cont_bb2_p6=0;
	for ($i=0; $i<count($array_est_preguntes); $i++){
		if (!empty($array_est_preguntes[$i]["bb2_p6_1"]) && !empty($array_est_preguntes[$i]["bb2_p6_2"]) && !empty($array_est_preguntes[$i]["bb2_p6_3"]))	$cont_bb2_p6++;
	}
	if ($cont_bb2_p6 == count($array_est_preguntes) && $cont_bb2_p6>0) {
		$bb2_p6_completa = true;
		$respostes_bb2++;
	}
	
	
	$bb2_p7_1 = (!empty($form["bb2_p7_1"]) ? $form["bb2_p7_1"] : "");
	$bb2_p7_2 = (!empty($form["bb2_p7_2"]) ? $form["bb2_p7_2"] : "");
	$bb2_p7_3 = (!empty($form["bb2_p7_3"]) ? $form["bb2_p7_3"] : "");
	$bb2_p7_4 = (!empty($form["bb2_p7_4"]) ? $form["bb2_p7_4"] : "");
	$bb2_p7_5 = (!empty($form["bb2_p7_5"]) ? $form["bb2_p7_5"] : "");
	$bb2_p7_6 = (!empty($form["bb2_p7_6"]) ? $form["bb2_p7_6"] : "");
	$bb2_p7_7 = (!empty($form["bb2_p7_7"]) ? $form["bb2_p7_7"] : "");
	
	if ($bb2_p7_1!="" && $bb2_p7_2!="" && $bb2_p7_3!="" && $bb2_p7_4!="" && $bb2_p7_5!="" && $bb2_p7_6!="" && $bb2_p7_7!=""){
		$bb2_p7_completa = true;
		$respostes_bb2++;
	}
	
	$bb2_p8_1 = (!empty($form["bb2_p8_1"]) ? number_format($form["bb2_p8_1"],1,',','.') : "");
	$bb2_p8_2 = (!empty($form["bb2_p8_2"]) ? number_format($form["bb2_p8_2"],1,',','.') : "");
	$bb2_p8_3 = (!empty($form["bb2_p8_3"]) ? number_format($form["bb2_p8_3"],1,',','.') : "");
	$bb2_p8_4 = (!empty($form["bb2_p8_4"]) ? number_format($form["bb2_p8_4"],1,',','.') : "");
	
	if ($bb2_p8_1!="" && $bb2_p8_2!="" && $bb2_p8_3!="" && $bb2_p8_4!=""){
		$bb2_p8_completa = true;
		$respostes_bb2++;
	}
	
	
	$bb2_p9_1 = (!empty($form["bb2_p9_1"]) ? $form["bb2_p9_1"] : "");
	$bb2_p9_2 = (!empty($form["bb2_p9_2"]) ? $form["bb2_p9_2"] : "");
	$bb2_p9_3 = (!empty($form["bb2_p9_3"]) ? $form["bb2_p9_3"] : "");
	$bb2_p9_4 = (!empty($form["bb2_p9_4"]) ? $form["bb2_p9_4"] : "");
	
	if ($bb2_p9_1!="" && $bb2_p9_2!="" && $bb2_p9_3!="" && $bb2_p9_4!=""){
		$bb2_p9_completa = true;
		$respostes_bb2++;
	}
	
	$cont_bb2_p10=0;
	for ($i=0; $i<count($array_est_preguntes); $i++){
		if (!empty($array_est_preguntes[$i]["bb2_p10_1"]) && !empty($array_est_preguntes[$i]["bb2_p10_2"]) && !empty($array_est_preguntes[$i]["bb2_p10_3"]) && !empty($array_est_preguntes[$i]["bb2_p10_4"]) && !empty($array_est_preguntes[$i]["bb2_p10_5"]))	$cont_bb2_p10++;
	}
	if ($cont_bb2_p10 == count($array_est_preguntes) && $cont_bb2_p10>0) {
		$bb2_p10_completa = true;
		$respostes_bb2++;
	}
	
	$cont_bb2_p11=0;
	for ($i=0; $i<count($array_est_preguntes); $i++){
		if ($array_est_preguntes[$i]["bb2_p11_1"]!="")	$cont_bb2_p11++;
	}
	if ($cont_bb2_p11 == count($array_est_preguntes) && $cont_bb2_p11>0) {
		$bb2_p11_completa = true;
		$respostes_bb2++;
	}
	
	$cont_bb2_p12=0;
	for ($i=0; $i<count($array_est_preguntes); $i++){
		if (!empty($array_est_preguntes[$i]["bb2_p12_1_2022"]) && !empty($array_est_preguntes[$i]["bb2_p12_2_2022"])) $cont_bb2_p12++;
	}
	
	if ($cont_bb2_p12 == count($array_est_preguntes) && $cont_bb2_p12>0) {
		$bb2_p12_completa = true;
		$respostes_bb2++;
	}
	
	
	/***** BB3 ******/
	$bb3_p1_1 = (!is_null($form["bb3_p1_1"]) && $form["bb3_p1_1"]>=0 ? $form["bb3_p1_1"] : "");
	$bb3_p1_2 = (!is_null($form["bb3_p1_2"]) && $form["bb3_p1_2"]>=0 ? $form["bb3_p1_2"] : "");
	$bb3_p1_3 = (!is_null($form["bb3_p1_3"]) && $form["bb3_p1_3"]>=0 ? $form["bb3_p1_3"] : "");
	$bb3_p1_4 = (!is_null($form["bb3_p1_4"]) && $form["bb3_p1_4"]>=0 ? $form["bb3_p1_4"] : "");
	
	if ($bb3_p1_1!="" && $bb3_p1_2!="" && $bb3_p1_3!="" && $bb3_p1_4!=""){
		$bb3_p1_completa = true;
		$respostes_bb3++;
	}
	
	$bb3_p2_1 = (!empty($form["bb3_p2_1"]) ? number_format($form["bb3_p2_1"],1,',','.') : "");
	$bb3_p2_2 = (!empty($form["bb3_p2_2"]) ? number_format($form["bb3_p2_2"],1,',','.') : "");
	$bb3_p2_3 = (!empty($form["bb3_p2_3"]) ? number_format($form["bb3_p2_3"],1,',','.') : "");
	$bb3_p2_4 = (!empty($form["bb3_p2_4"]) ? number_format($form["bb3_p2_4"],1,',','.') : "");
	
	if ($bb3_p2_1!="" && $bb3_p2_2!="" && $bb3_p2_3!="" && $bb3_p2_4!=""){
		$bb3_p2_completa = true;
		$respostes_bb3++;
	}
	
	$bb3_p3_1 = (!empty($form["bb3_p3_1"]) ? $form["bb3_p3_1"] : false);
	$bb3_p3_2 = (!empty($form["bb3_p3_2"]) ? $form["bb3_p3_2"] : false);
	$bb3_p3_3 = (!empty($form["bb3_p3_3"]) ? $form["bb3_p3_3"] : false);
	$bb3_p3_4 = (!empty($form["bb3_p3_4"]) ? $form["bb3_p3_4"] : false);
	
	if ($bb3_p3_1!=0 || $bb3_p3_2!=0  || $bb3_p3_3!=0 || $bb3_p3_4!=0){
		$bb3_p3_completa = true;
		$respostes_bb3++;
	}
	
	$bb3_p4_1 = (!is_null($form["bb3_p4_1"]) && $form["bb3_p4_1"]>=0 ? number_format($form["bb3_p4_1"],0,',','.') : "");
	$bb3_p4_2 = (!is_null($form["bb3_p4_2"]) && $form["bb3_p4_2"]>=0  ? number_format($form["bb3_p4_2"],0,',','.') : "");
	
	if ($bb3_p4_1!="" && $bb3_p4_2!=""){
		$bb3_p4_completa = true;
		$respostes_bb3++;
	}
	
	$bb3_p5_1 = (!empty($form["bb3_p5_1"]) ? number_format($form["bb3_p5_1"],1,',','.') : "");
	
	if ($bb3_p5_1!=""){
		$bb3_p5_completa = true;
		$respostes_bb3++;
	}
	
	$bb3_p6_1 = (!empty($form["bb3_p6_1"]) ? $form["bb3_p6_1"] : "");
	
	if ($bb3_p6_1!=""){
		$bb3_p6_completa = true;
		$respostes_bb3++;
	}
	
	$bb3_p7_1 = (!is_null($form["bb3_p7_1"]) && $form["bb3_p7_1"]>=0 ? $form["bb3_p7_1"] : "");
	$bb3_p7_2 = (!is_null($form["bb3_p7_2"]) && $form["bb3_p7_2"]>=0 ? $form["bb3_p7_2"] : "");
	$bb3_p7_3 = (!is_null($form["bb3_p7_3"]) && $form["bb3_p7_3"]>=0 ? $form["bb3_p7_3"] : "");
	
	if ($bb3_p7_1!="" && $bb3_p7_2!="" && $bb3_p7_3!=""){
		$bb3_p7_completa = true;
		$respostes_bb3++;
	}
	
	$bb3_p8_1 = (!is_null($form["bb3_p8_1"]) && $form["bb3_p8_1"]>=0 ? $form["bb3_p8_1"] : "");
	$bb3_p8_2 = (!is_null($form["bb3_p8_2"]) && $form["bb3_p8_2"]>=0 ? $form["bb3_p8_2"] : "");
	$bb3_p8_3 = (!is_null($form["bb3_p8_3"]) && $form["bb3_p8_3"]>=0 ? $form["bb3_p8_3"] : "");
	$bb3_p8_4 = (!is_null($form["bb3_p8_4"]) && $form["bb3_p8_4"]>=0 ? $form["bb3_p8_4"] : "");
	$bb3_p8_5 = (!is_null($form["bb3_p8_5"]) && $form["bb3_p8_5"]>=0 ? $form["bb3_p8_5"] : "");
	
	if ($bb3_p8_1!="" && $bb3_p8_2!="" && $bb3_p8_3!="" && $bb3_p8_4!="" && $bb3_p8_5!=""){
		$bb3_p8_completa = true;
		$respostes_bb3++;
	}
	
	$bb3_p9_1 = (!is_null($form["bb3_p9_1"]) && $form["bb3_p9_1"]>=0 ? $form["bb3_p9_1"] : "");
	$bb3_p9_2 = (!is_null($form["bb3_p9_2"]) && $form["bb3_p9_2"]>=0 ? $form["bb3_p9_2"] : "");
	$bb3_p9_3 = (!is_null($form["bb3_p9_3"]) && $form["bb3_p9_3"]>=0 ? $form["bb3_p9_3"] : "");
	$bb3_p9_4 = (!is_null($form["bb3_p9_4"]) && $form["bb3_p9_4"]>=0 ? $form["bb3_p9_4"] : "");
	$bb3_p9_5 = (!is_null($form["bb3_p9_5"]) && $form["bb3_p9_5"]>=0 ? $form["bb3_p9_5"] : "");
	$bb3_p9_6 = (!is_null($form["bb3_p9_6"]) && $form["bb3_p9_6"]>=0 ? $form["bb3_p9_6"] : "");
	$bb3_p9_7 = (!is_null($form["bb3_p9_7"]) && $form["bb3_p9_7"]>=0 ? $form["bb3_p9_7"] : "");
	
	if ($bb3_p9_1!="" && $bb3_p9_2!="" && $bb3_p9_3!="" && $bb3_p9_4!="" && $bb3_p9_5!="" && $bb3_p9_6!="" && $bb3_p9_7!=""){
		$bb3_p9_completa = true;
		$respostes_bb3++;
	}
	
	$bb3_p10_1 = (!empty($form["bb3_p10_1"]) ? $form["bb3_p10_1"] : false);
	$bb3_p10_2 = (!empty($form["bb3_p10_2"]) ? $form["bb3_p10_2"] : false);
	$bb3_p10_3 = (!empty($form["bb3_p10_3"]) ? $form["bb3_p10_3"] : false);
	$bb3_p10_4 = (!empty($form["bb3_p10_4"]) ? $form["bb3_p10_4"] : false);
	
	if ($bb3_p10_1!=0 || $bb3_p10_2!=0  || $bb3_p10_3!=0 || $bb3_p10_4!=0){
		$bb3_p10_completa = true;
		$respostes_bb3++;
	}
	
	$bb3_p11_1 = (!is_null($form["bb3_p11_1"]) && $form["bb3_p11_1"]>=0 ? number_format($form["bb3_p11_1"],0,',','.') : "");
	
	if ($bb3_p11_1!=""){
		$bb3_p11_completa = true;
		$respostes_bb3++;
	}
	
}else{
	/*** DESAGREGACIÓ ESTABLIMENTS ***/
	$query_ests = mysqli_query($mysqli, "SELECT h.id as id_est, h.establiment, f.* FROM icirchot_hotels h 
										LEFT JOIN icirchot_form_base f 
											ON h.id = f.id_establiment 
											AND h.id_usuari = f.id_usuari
											AND f.tipus = 2 
										WHERE h.id_usuari = ".$id_usuari. " and h.id is not null
										ORDER BY h.establiment ASC");

	$array_est_preguntes = array();
	while ( $row_hotel = mysqli_fetch_assoc($query_ests)) {
		$array_est_preguntes[] = $row_hotel;
	}
}



?>