<?php
include_once('../../config_impulsa/config_recursos.php');
$quin_form = $_POST["quin_form"];
$usu_joomla = $_POST["usu_joomla"];
$terms = $_POST["terms"];
$query_usuari = mysqli_query($mysqli, "SELECT icirchot_usu_base.* FROM icirchot_usu_base 
										INNER JOIN icirchot_usus_joomla ON icirchot_usu_base.id_joomla = icirchot_usus_joomla.usu_base
										WHERE icirchot_usus_joomla.usu_secundari = ". $usu_joomla);
$info_usuari = mysqli_fetch_assoc($query_usuari);

$query_id = mysqli_query($mysqli, "SELECT MAX(id_form) as id FROM icirchot_form_usu");
$result_id = mysqli_fetch_assoc($query_id);
$id_form = $result_id["id"]+1;



if ($quin_form==0) { //duplicam darrer formulari acabat.
	$query_formularis = mysqli_query($mysqli,"SELECT * FROM icirchot_form_usu WHERE tipus = 1 AND formulari_tancat = 1 AND id_usuari = " . $usu_joomla . " ORDER BY id_form DESC LIMIT 1");
$form = mysqli_fetch_assoc($query_formularis);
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
										formulari_tancat, accept_terms, date_terms, date_form)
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
											NULL, ".$terms.", NOW(), NOW()
										FROM icirchot_form_usu WHERE tipus = 1 AND formulari_tancat = 1 AND id_form = " . $form["id_form"]);
										
	
	
	$query_hotels = mysqli_query($mysqli, "INSERT INTO icirchot_hotels_usu (id_usuari, origen, id_form, establiment, habitacions, pernoctacions)
									SELECT ".$usu_joomla.", 2, ".$id_form.", establiment, habitacions, pernoctacions
									FROM icirchot_hotels_usu WHERE id_form = " . $form["id_form"]);
	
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
											FROM icirchot_form_usu f 
                                            INNER JOIN icirchot_hotels_usu h
                                            	ON f.id_establiment = h.id
											INNER JOIN icirchot_hotels_usu hu
												ON hu.establiment = h.establiment
												AND hu.habitacions = h.habitacions
												AND hu.pernoctacions = h.pernoctacions											
											WHERE f.tipus = 2 AND f.formulari_tancat = 1 AND hu.id_form=".$id_form." AND f.id_form=" . $form["id_form"]);


	
}else{ //duplicam formulari de base
	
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
										formulari_tancat, accept_terms, date_terms, date_form)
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
											NULL, ".$terms.", NOW(), NOW()
										FROM icirchot_form_base_2023 WHERE tipus = 1 AND formulari_tancat = 1 AND id_usuari = ".$info_usuari["id"]);

	
	$query_hotels = mysqli_query($mysqli, "INSERT INTO icirchot_hotels_usu (id_usuari, origen, id_form, establiment, habitacions, pernoctacions)
									SELECT ".$usu_joomla.", 2, ".$id_form.", establiment, habitacions, pernoctacions
									FROM icirchot_hotels_2023 WHERE id_usuari = ".$info_usuari["id"]);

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
											FROM icirchot_form_base_2023 f 
											INNER JOIN icirchot_hotels_2023 h
												ON h.id = f.id_establiment
												and origen = 1
											INNER JOIN icirchot_hotels_usu hu
												ON hu.establiment = h.establiment
												AND hu.habitacions = h.habitacions
												AND hu.pernoctacions = h.pernoctacions
											WHERE f.tipus = 2 AND hu.id_form = ". $id_form." AND f.formulari_tancat = 1 AND f.id_usuari = ".$info_usuari["id"]);
	

}

if ($query_insert_form && $query_hotels && $query_insert_form2) echo "ok";
	else echo "ko";
?>