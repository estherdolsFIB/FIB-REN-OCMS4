<?php 
include_once('../../config_impulsa/config_recursos.php');
//session_destroy();
error_reporting(0);
session_start();
$mysqli->query("SET NAMES utf8");

$query_ind = mysqli_query($mysqli, "SELECT * FROM icirchot_ind_usu WHERE tipus = 1 AND id_form = " . $id_form);
$query_form = mysqli_query($mysqli, "SELECT * FROM icirchot_form_usu WHERE tipus = 1 AND id_form = " . $id_form);

$dades_ind = mysqli_fetch_assoc($query_ind);
$form = mysqli_fetch_assoc($query_form);

$query_companyia = mysqli_query($mysqli,"SELECT id_usuari, sum(habitacions) as habs, sum(pernoctacions) as perns FROM icirchot_hotels_usu WHERE id_form = " . $id_form . " group by id_usuari"); 
$info_companyia = mysqli_fetch_assoc($query_companyia);

$habs = $info_companyia["habs"];
$perns = $info_companyia["perns"];

$nom_companyia = $form["nom_companyia"];

$query_limits = mysqli_query($mysqli,"SELECT * FROM icirchot_ind_base_limits WHERE exercici = 2023");
$info_limits = mysqli_fetch_assoc($query_limits);


$bb1_p1_1_outlierInf = $info_limits["bb1_p1_1_oi"];
$bb1_p1_1_outlierSup = $info_limits["bb1_p1_1_os"];

$bb1_p1_2_outlierInf = $info_limits["bb1_p1_2_oi"];
$bb1_p1_2_outlierSup = $info_limits["bb1_p1_2_os"];

$bb1_p1_3_outlierInf = $info_limits["bb1_p1_3_oi"];
$bb1_p1_3_outlierSup = $info_limits["bb1_p1_3_os"];


$bb1_p2_1_outlierInf = $info_limits["bb1_p2_1_oi"];
$bb1_p2_1_outlierSup = $info_limits["bb1_p2_1_os"];

$bb1_p2_2_outlierInf = $info_limits["bb1_p2_2_oi"];
$bb1_p2_2_outlierSup = $info_limits["bb1_p2_2_os"];

$bb1_p2_3_outlierInf = $info_limits["bb1_p2_3_oi"];
$bb1_p2_3_outlierSup = $info_limits["bb1_p2_3_os"];



$bb1_p1_1 = (!empty($form["bb1_p1_1"]) ? number_format($form["bb1_p1_1"]/$habs,0,',','.') : "");
$bb1_p1_2 = (!empty($form["bb1_p1_2"]) ? number_format($form["bb1_p1_2"]/$habs,0,',','.') : "");
$bb1_p1_3 = (!empty($form["bb1_p1_3"]) ? number_format($form["bb1_p1_3"]/$habs,0,',','.') : "");

$bb1_p1_1_aux = $form["bb1_p1_1"]/$habs; $bb1_p1_2_aux = $form["bb1_p1_2"]/$habs; $bb1_p1_3_aux = $form["bb1_p1_3"]/$habs;

if ($bb1_p1_1<$bb1_p1_1_outlierInf) $bb1_p1_1_aux = $bb1_p1_1_outlierInf;
elseif ($bb1_p1_1>$bb1_p1_1_outlierSup) $bb1_p1_1_aux = $bb1_p1_1_outlierSup;
if ($bb1_p1_2<$bb1_p1_2_outlierInf) $bb1_p1_2_aux = $bb1_p1_2_outlierInf;
elseif ($bb1_p1_2>$bb1_p1_2_outlierSup) $bb1_p1_2_aux = $bb1_p1_2_outlierSup;
if ($bb1_p1_3<$bb1_p1_3_outlierInf) $bb1_p1_3_aux = $bb1_p1_3_outlierInf;
elseif ($bb1_p1_3>$bb1_p1_3_outlierSup) $bb1_p1_3_aux = $bb1_p1_3_outlierSup;

$i1_1 = (($info_limits["i1_a_max"] - $info_limits["i1_a_min"])==0 ? 100 : ($bb1_p1_1_aux - $info_limits["i1_a_min"]) / ($info_limits["i1_a_max"] - $info_limits["i1_a_min"])*100);
$i1_2 = (($info_limits["i1_b_max"] - $info_limits["i1_b_min"])==0 ? 100 : ($bb1_p1_2_aux - $info_limits["i1_b_min"]) / ($info_limits["i1_b_max"] - $info_limits["i1_b_min"])*100);
$i1_3 = (($info_limits["i1_c_max"] - $info_limits["i1_c_min"])==0 ? 100 : ($bb1_p1_3_aux - $info_limits["i1_c_min"]) / ($info_limits["i1_c_max"] - $info_limits["i1_c_min"])*100);

$i1_1 = ($bb1_p1_1_aux<$info_limits["i1_a_min"] ? 0 : (($bb1_p1_1_aux>$info_limits["i1_a_max"]) ? 100 : $i1_1));
$i1_2 = ($bb1_p1_2_aux<$info_limits["i1_b_min"] ? 0 : (($bb1_p1_2_aux>$info_limits["i1_b_max"]) ? 100 : $i1_2));
$i1_3 = ($bb1_p1_3_aux<$info_limits["i1_c_min"] ? 0 : (($bb1_p1_3_aux>$info_limits["i1_c_max"]) ? 100 : $i1_3));


$i1_1_color = ($i1_1 > $dades_ind["BB1"]+5 ? "#ffa101" : ($i1_1 < $dades_ind["BB1"]-5 ? "#444" : "#bbb"));
$i1_2_color = ($i1_2 > $dades_ind["BB1"]+5 ? "#ffa101" : ($i1_2 < $dades_ind["BB1"]-5 ? "#444" : "#bbb"));
$i1_3_color = ($i1_3 > $dades_ind["BB1"]+5 ? "#ffa101" : ($i1_3 < $dades_ind["BB1"]-5 ? "#444" : "#bbb"));



$bb1_p2_1 = (!empty($form["bb1_p2_1"]) ? number_format($form["bb1_p2_1"],1,',','.') : "");
$bb1_p2_2 = (!empty($form["bb1_p2_2"]) ? number_format($form["bb1_p2_2"],1,',','.') : "");
$bb1_p2_3 = (!empty($form["bb1_p2_3"]) ? number_format($form["bb1_p2_3"],1,',','.') : "");

$i2_1 = (($info_limits["i2_a_max"] - $info_limits["i2_a_min"])==0 ? 100 : ($form["bb1_p2_1"] - $info_limits["i2_a_min"]) / ($info_limits["i2_a_max"] - $info_limits["i2_a_min"])*100);
$i2_2 = (($info_limits["i2_b_max"] - $info_limits["i2_b_min"])==0 ? 100 : ($form["bb1_p2_2"] - $info_limits["i2_b_min"]) / ($info_limits["i2_b_max"] - $info_limits["i2_b_min"])*100);
$i2_3 = (($info_limits["i2_c_max"] - $info_limits["i2_c_min"])==0 ? 100 : ($form["bb1_p2_3"]- $info_limits["i2_c_min"]) / ($info_limits["i2_c_max"] - $info_limits["i2_c_min"])*100);

$i2_1 = ($form["bb1_p2_1"] < $info_limits["i2_a_min"] ? 0 : (($form["bb1_p2_1"] > $info_limits["i2_a_max"]) ? 100 : $i2_1));
$i2_2 = ($form["bb1_p2_2"] < $info_limits["i2_b_min"] ? 0 : (($form["bb1_p2_2"] > $info_limits["i2_b_max"]) ? 100 : $i2_2));
$i2_3 = ($form["bb1_p2_3"] < $info_limits["i2_c_min"] ? 0 : (($form["bb1_p2_3"] > $info_limits["i2_c_max"]) ? 100 : $i2_3));


$i2_1_color = ($i2_1 > $dades_ind["BB1"]+5 ? "#ffa101" : ($i2_1 < $dades_ind["BB1"]-5 ? "#444" : "#bbb"));
$i2_2_color = ($i2_2 > $dades_ind["BB1"]+5 ? "#ffa101" : ($i2_2 < $dades_ind["BB1"]-5 ? "#444" : "#bbb"));
$i2_3_color = ($i2_3 > $dades_ind["BB1"]+5 ? "#ffa101" : ($i2_3 < $dades_ind["BB1"]-5 ? "#444" : "#bbb"));


$bb1_p3_1 = (!empty($form["bb1_p3_1"]) ? $form["bb1_p3_1"] : false);
$bb1_p3_2 = (!empty($form["bb1_p3_2"]) ? $form["bb1_p3_2"] : false);
$bb1_p3_3 = (!empty($form["bb1_p3_3"]) ? $form["bb1_p3_3"] : false);
$bb1_p3_4 = (!empty($form["bb1_p3_4"]) ? $form["bb1_p3_4"] : false);
$bb1_p3_5 = (!empty($form["bb1_p3_5"]) ? $form["bb1_p3_5"] : false);

$bb1_p3_res = 0;
if ($form["bb1_p3_1"]==1) $bb1_p3_res++;
if ($form["bb1_p3_2"]==1) $bb1_p3_res++;
if ($form["bb1_p3_3"]==1) $bb1_p3_res++;
if ($form["bb1_p3_4"]==1) $bb1_p3_res++;
$bb1_p3 = ($bb1_p3_res==0 ? "Muy baja" : ($bb1_p3_res==1 ? "Baja" : ($bb1_p3_res==2 ? "Media" : ($bb1_p3_res==3 ? "Alta" : ($bb1_p3_res==4 ? "Muy alta" : "")))));
if ($idioma=="ca")
	$bb1_p3 = ($bb1_p3_res==0 ? "Molt baixa" : ($bb1_p3_res==1 ? "Baixa" : ($bb1_p3_res==2 ? "Mitjana" : ($bb1_p3_res==3 ? "Alta" : ($bb1_p3_res==4 ? "Molt alta" : "")))));

$i3_color = ($dades_ind["IP3"] > $dades_ind["BB1"]+5 ? "#ffa101" : ($dades_ind["IP3"] < $dades_ind["BB1"]-5 ? "#444" : "#bbb"));


$bb1_p4 = ($form["bb1_p4_4"]==3 ? "Alta" : ($form["bb1_p4_4"]==2 ? "Media" : ($form["bb1_p4_4"]==1 ? "Baja" : "")));
if ($idioma=="ca")
	$bb1_p4 = ($form["bb1_p4_4"]==3 ? "Alta" : ($form["bb1_p4_4"]==2 ? "Mitjana" : ($form["bb1_p4_4"]==1 ? "Baixa" : "")));

$i4_color = ($dades_ind["IP4"] > $dades_ind["BB1"]+5 ? "#ffa101" : ($dades_ind["IP4"] < $dades_ind["BB1"]-5 ? "#444" : "#bbb"));


$bb1_p5 = number_format($form["bb1_p5_1"],1,',','.');
$i5_color = ($dades_ind["IP5"] > $dades_ind["BB1"]+5 ? "#ffa101" : ($dades_ind["IP5"] < $dades_ind["BB1"]-5 ? "#444" : "#bbb"));

$bb1_p6_1_aux = ($form["bb1_p6_1"]+$form["bb1_p6_2"])/2;
$bb1_p6_3_aux = ($form["bb1_p6_3"]+$form["bb1_p6_5"]+$form["bb1_p6_6"]+$form["bb1_p6_7"])/4;
$bb1_p6_1 = ($bb1_p6_1_aux>=2.5 ? "Alta" : ($bb1_p6_1_aux>=1.5 && $bb1_p6_1_aux<2.5 ? "Media" : "Baja"));
$bb1_p6_2 = ($form["bb1_p6_4"]>=2.5 ? "Alta" : ($form["bb1_p6_4"]>=1.5 && $form["bb1_p6_4"]<2.5 ? "Media" : "Baja"));
$bb1_p6_3 = ($bb1_p6_3_aux>=2.5 ? "Alta" : ($bb1_p6_3_aux>=1.5 && $bb1_p6_3_aux<2.5 ? "Media" : "Baja"));
if ($idioma=="ca"){
	$bb1_p6_1 = ($bb1_p6_1_aux>=2.5 ? "Alta" : ($bb1_p6_1_aux>=1.5 && $bb1_p6_1_aux<2.5 ? "Mitjana" : "Baixa"));
	$bb1_p6_2 = ($form["bb1_p6_4"]>=2.5 ? "Alta" : ($form["bb1_p6_4"]>=1.5 && $form["bb1_p6_4"]<2.5 ? "Mitjana" : "Baixa"));
	$bb1_p6_3 = ($bb1_p6_3_aux>=2.5 ? "Alta" : ($bb1_p6_3_aux>=1.5 && $bb1_p6_3_aux<2.5 ? "Mitjana" : "Baixa"));
}
$bb1_p6_1_aux2 = ($bb1_p6_1_aux>=2.5 ? 3 : ($bb1_p6_1_aux>=1.5 && $bb1_p6_1_aux<2.5 ? 2 : 1));
$bb1_p6_2_aux2 = ($form["bb1_p6_4"]>=2.5 ? 3 : ($form["bb1_p6_4"]>=1.5 && $form["bb1_p6_4"]<2.5 ? 2 : 1));
$bb1_p6_3_aux2 = ($bb1_p6_3_aux>=2.5 ? 3 : ($bb1_p6_3_aux>=1.5 && $bb1_p6_3_aux<2.5 ? 2 : 1));

$i6_1_color = ($dades_ind["IP6a"] > $dades_ind["BB1"]+5 ? "#ffa101" : ($dades_ind["IP6a"] < $dades_ind["BB1"]-5 ? "#444" : "#bbb"));
$i6_2_color = ($dades_ind["IP6b"] > $dades_ind["BB1"]+5 ? "#ffa101" : ($dades_ind["IP6b"] < $dades_ind["BB1"]-5 ? "#444" : "#bbb"));
$i6_3_color = ($dades_ind["IP6c"] > $dades_ind["BB1"]+5 ? "#ffa101" : ($dades_ind["IP6c"] < $dades_ind["BB1"]-5 ? "#444" : "#bbb"));


$bb1_p7 = number_format($form["bb1_p7_1"],1,',','.');
$i7_color = ($dades_ind["IP7"] > $dades_ind["BB1"]+5 ? "#ffa101" : ($dades_ind["IP7"] < $dades_ind["BB1"]-5 ? "#444" : "#bbb"));


$bb1_p8_aux = ($form["bb1_p8_1"]+$form["bb1_p8_6"])/2;


$bb1_p8_num = ($bb1_p6_1_aux<1.5 ? 1 : 
		   ($bb1_p8_aux>=1.5 && $bb1_p8_aux<2.5 ? 2 : 
			($bb1_p8_aux>=2.5 && $bb1_p8_aux<3.5 ? 3 : 
			 ($bb1_p8_aux>=3.5 && $bb1_p8_aux<4.5 ? 4 : 5))));

$bb1_p8 = ($bb1_p6_1_aux<1.5 ? "Muy baja" : 
		   ($bb1_p8_aux>=1.5 && $bb1_p8_aux<2.5 ? "Baja" : 
			($bb1_p8_aux>=2.5 && $bb1_p8_aux<3.5 ? "Media" : 
			 ($bb1_p8_aux>=3.5 && $bb1_p8_aux<4.5 ? "Alta" : "Muy alta"))));
if ($idioma=="ca"){
	$bb1_p8 = ($bb1_p6_1_aux<1.5 ? "Molt baixa" : 
		   ($bb1_p8_aux>=1.5 && $bb1_p8_aux<2.5 ? "Baixa" : 
			($bb1_p8_aux>=2.5 && $bb1_p8_aux<3.5 ? "Mitjana" : 
			 ($bb1_p8_aux>=3.5 && $bb1_p8_aux<4.5 ? "Alta" : "Molt alta"))));
}

$i8_color = ($dades_ind["IP8"] > $dades_ind["BB1"]+5 ? "#ffa101" : ($dades_ind["IP8"] < $dades_ind["BB1"]-5 ? "#444" : "#bbb"));


$bb1_p9 = number_format($form["bb1_p9_1"],1,',','.');
$i9_color = ($dades_ind["IP9"] > $dades_ind["BB1"]+5 ? "#ffa101" : ($dades_ind["IP9"] < $dades_ind["BB1"]-5 ? "#444" : "#bbb"));


$bb1_p10 = ($form["bb1_p10_1"]=="" ? "-" : $form["bb1_p10_1"]);
$i10_color = ($dades_ind["IP10"] > $dades_ind["BB1"]+5 ? "#ffa101" : ($dades_ind["IP10"] < $dades_ind["BB1"]-5 ? "#444" : "#bbb"));

/*** DESAGREGACIÓ ESTABLIMENTS ***/
$query_ests = mysqli_query($mysqli, "SELECT h.id as id_est, h.establiment, h.pernoctacions, f.* 
									FROM icirchot_hotels_usu h 
									INNER JOIN icirchot_form_usu f 
										ON h.id = f.id_establiment 
										AND h.id_usuari = f.id_usuari
										AND f.tipus = 2
										AND f.formulari_tancat=1
										AND f.id_form = ".$id_form."
									WHERE h.id_form = ".$id_form. "
									ORDER BY h.establiment ASC");



$array_est_preguntes = array();
	while ( $row_hotel = mysqli_fetch_assoc($query_ests)) {
		$array_est_preguntes[] = $row_hotel;
	}
$cont_bb1_i2=0;
$cont_bb1_p6=0;

$cont_bb3_p2=0;
$cont_bb3_p9=0;


$bb2_p1_aux = 0;
$bb2_p3_aux = 0;
$bb2_p3_nsnc = 0;
$bb2_p6_aux = 0;
$bb2_p10_aux = 0;
$bb2_p11_aux = 0;
$bb2_p12_aux = 0;
for ($i=0; $i<count($array_est_preguntes); $i++) {
	
$bb2_p1_aux2 = 0;
	${"bb1_p2_1_".$array_est_preguntes[$i]["id_est"]} = (!empty($array_est_preguntes[$i]["bb1_p2_1"]) ? number_format($array_est_preguntes[$i]["bb1_p2_1"],1,',','.') : "");
	${"bb1_p2_2_".$array_est_preguntes[$i]["id_est"]} = (!empty($array_est_preguntes[$i]["bb1_p2_2"]) ? number_format($array_est_preguntes[$i]["bb1_p2_2"],1,',','.') : "");
	${"bb1_p2_3_".$array_est_preguntes[$i]["id_est"]} = (!empty($array_est_preguntes[$i]["bb1_p2_3"]) ? number_format($array_est_preguntes[$i]["bb1_p2_3"],1,',','.') : "");

	$bb1_p2_1_aux = $array_est_preguntes[$i]["bb1_p2_1"]; $bb1_p2_2_aux = $array_est_preguntes[$i]["bb1_p2_2"]; $bb1_p2_3_aux = $array_est_preguntes[$i]["bb1_p2_3"];

	if (${"bb1_p2_1_".$array_est_preguntes[$i]["id_est"]}<$bb1_p2_1_outlierInf) $bb1_p2_1_aux = $bb1_p2_1_outlierInf;
	elseif (${"bb1_p2_1_".$array_est_preguntes[$i]["id_est"]}>$bb1_p2_1_outlierSup) $bb1_p2_1_aux = $bb1_p2_1_outlierSup;
	if (${"bb1_p2_2_".$array_est_preguntes[$i]["id_est"]}<$bb1_p2_2_outlierInf) $bb1_p2_2_aux = $bb1_p2_2_outlierInf;
	elseif (${"bb1_p2_2_".$array_est_preguntes[$i]["id_est"]}>$bb1_p2_2_outlierSup) $bb1_p2_2_aux = $bb1_p2_2_outlierSup;
	if (${"bb1_p2_3_".$array_est_preguntes[$i]["id_est"]}<$bb1_p2_3_outlierInf) $bb1_p2_3_aux = $bb1_p2_3_outlierInf;
	elseif (${"bb1_p2_3_".$array_est_preguntes[$i]["id_est"]}>$bb1_p2_3_outlierSup) $bb1_p2_3_aux = $bb1_p2_3_outlierSup;

	${"i2_1_".$array_est_preguntes[$i]["id_est"]} = (($info_limits["i2_a_max"] - $info_limits["i2_a_min"])==0 ? 100 : ($bb1_p2_1_aux - $info_limits["i2_a_min"]) / ($info_limits["i2_a_max"] - $info_limits["i2_a_min"])*100);
	${"i2_2_".$array_est_preguntes[$i]["id_est"]} = (($info_limits["i2_b_max"] - $info_limits["i2_b_min"])==0 ? 100 : ($bb1_p2_2_aux - $info_limits["i2_b_min"]) / ($info_limits["i2_b_max"] - $info_limits["i2_b_min"])*100);
	${"i2_3_".$array_est_preguntes[$i]["id_est"]} = (($info_limits["i2_c_max"] - $info_limits["i2_c_min"])==0 ? 100 : ($bb1_p2_3_aux - $info_limits["i2_c_min"]) / ($info_limits["i2_c_max"] - $info_limits["i2_c_min"])*100);

	${"i2_1_".$array_est_preguntes[$i]["id_est"]} = ($bb1_p2_1_aux<$info_limits["i2_a_min"] ? 0 : (($bb1_p2_1_aux>$info_limits["i2_a_max"]) ? 100 : ${"i2_1_".$array_est_preguntes[$i]["id_est"]}));
	${"i2_2_".$array_est_preguntes[$i]["id_est"]} = ($bb1_p2_2_aux<$info_limits["i2_b_min"] ? 0 : (($bb1_p2_2_aux>$info_limits["i2_b_max"]) ? 100 : ${"i2_2_".$array_est_preguntes[$i]["id_est"]}));
	${"i2_3_".$array_est_preguntes[$i]["id_est"]} = ($bb1_p2_3_aux<$info_limits["i2_c_min"] ? 0 : (($bb1_p2_3_aux>$info_limits["i2_c_max"]) ? 100 : ${"i2_3_".$array_est_preguntes[$i]["id_est"]}));
	
	if (!empty($array_est_preguntes[$i]["bb1_p2_1"]) && !empty($array_est_preguntes[$i]["bb1_p2_2"]) && !empty($array_est_preguntes[$i]["bb1_p2_3"]))
		$cont_bb1_i2++;
	
	
	${"bb1_p6_1_aux_".$array_est_preguntes[$i]["id_est"]} = ($array_est_preguntes[$i]["bb1_p6_1"]+$array_est_preguntes[$i]["bb1_p6_2"])/2;
	${"bb1_p6_3_aux_".$array_est_preguntes[$i]["id_est"]} = ($array_est_preguntes[$i]["bb1_p6_3"]+$array_est_preguntes[$i]["bb1_p6_5"]+$array_est_preguntes[$i]["bb1_p6_6"]+$array_est_preguntes[$i]["bb1_p6_7"])/4;
	${"bb1_p6_1_".$array_est_preguntes[$i]["id_est"]} = (${"bb1_p6_1_aux_".$array_est_preguntes[$i]["id_est"]}>=2.5 ? "Alta" : (${"bb1_p6_1_aux_".$array_est_preguntes[$i]["id_est"]}>=1.5 && ${"bb1_p6_1_aux_".$array_est_preguntes[$i]["id_est"]}<2.5 ? "Media" : "Baja"));
	${"bb1_p6_2_".$array_est_preguntes[$i]["id_est"]} = ($array_est_preguntes[$i]["bb1_p6_4"]>=2.5 ? "Alta" : ($array_est_preguntes[$i]["bb1_p6_4"]>=1.5 && $array_est_preguntes[$i]["bb1_p6_4"]<2.5 ? "Media" : "Baja"));
	${"bb1_p6_3_".$array_est_preguntes[$i]["id_est"]} = (${"bb1_p6_3_aux_".$array_est_preguntes[$i]["id_est"]}>=2.5 ? "Alta" : (${"bb1_p6_3_aux_".$array_est_preguntes[$i]["id_est"]}>=1.5 && ${"bb1_p6_3_aux_".$array_est_preguntes[$i]["id_est"]}<2.5 ? "Media" : "Baja"));
	if ($idioma=="ca"){
		${"bb1_p6_1_".$array_est_preguntes[$i]["id_est"]} = (${"bb1_p6_1_aux_".$array_est_preguntes[$i]["id_est"]}>=2.5 ? "Alta" : (${"bb1_p6_1_aux_".$array_est_preguntes[$i]["id_est"]}>=1.5 && ${"bb1_p6_1_aux_".$array_est_preguntes[$i]["id_est"]}<2.5 ? "Mitjana" : "Baixa"));
		${"bb1_p6_2_".$array_est_preguntes[$i]["id_est"]} = ($array_est_preguntes[$i]["bb1_p6_4"]>=2.5 ? "Alta" : ($array_est_preguntes[$i]["bb1_p6_4"]>=1.5 && $array_est_preguntes[$i]["bb1_p6_4"]<2.5 ? "Mitjana" : "Baixa"));
		${"bb1_p6_3_".$array_est_preguntes[$i]["id_est"]} = (${"bb1_p6_3_aux_".$array_est_preguntes[$i]["id_est"]}>=2.5 ? "Alta" : (${"bb1_p6_3_aux_".$array_est_preguntes[$i]["id_est"]}>=1.5 && ${"bb1_p6_3_aux_".$array_est_preguntes[$i]["id_est"]}<2.5 ? "Mitjana" : "Baixa"));
	}
	
	${"bb1_p6_1_aux2_".$array_est_preguntes[$i]["id_est"]} = (${"bb1_p6_1_aux_".$array_est_preguntes[$i]["id_est"]}>=2.5 ? 3 : (${"bb1_p6_1_aux_".$array_est_preguntes[$i]["id_est"]}>=1.5 && ${"bb1_p6_1_aux_".$array_est_preguntes[$i]["id_est"]}<2.5 ? 2 : 1));
	${"bb1_p6_2_aux2_".$array_est_preguntes[$i]["id_est"]} = ($array_est_preguntes[$i]["bb1_p6_4"]>=2.5 ? 3 : ($array_est_preguntes[$i]["bb1_p6_4"]>=1.5 && $array_est_preguntes[$i]["bb1_p6_4"]<2.5 ? 2 : 1));
	${"bb1_p6_3_aux2_".$array_est_preguntes[$i]["id_est"]} = (${"bb1_p6_3_aux_".$array_est_preguntes[$i]["id_est"]}>=2.5 ? 3 : (${"bb1_p6_3_aux_".$array_est_preguntes[$i]["id_est"]}>=1.5 && ${"bb1_p6_3_aux_".$array_est_preguntes[$i]["id_est"]}<2.5 ? 2 : 1));
	if (!empty($array_est_preguntes[$i]["bb1_p6_1"]) && !empty($array_est_preguntes[$i]["bb1_p6_2"]) && !empty($array_est_preguntes[$i]["bb1_p6_3"]) && !empty($array_est_preguntes[$i]["bb1_p6_4"]) && !empty($array_est_preguntes[$i]["bb1_p6_5"]) && !empty($array_est_preguntes[$i]["bb1_p6_6"]) && !empty($array_est_preguntes[$i]["bb1_p6_7"]))
		$cont_bb1_p6++;
	
	
	/******* BB2 *******/
	if ($array_est_preguntes[$i]["bb2_p1_1"]) $bb2_p1_aux++; 
	if ($array_est_preguntes[$i]["bb2_p1_2"]) $bb2_p1_aux++;
	if ($array_est_preguntes[$i]["bb2_p1_3"]) $bb2_p1_aux++;
	if ($array_est_preguntes[$i]["bb2_p1_4"]) $bb2_p1_aux++;
	if ($array_est_preguntes[$i]["bb2_p1_5"]) $bb2_p1_aux++;
	if ($array_est_preguntes[$i]["bb2_p1_6"]) $bb2_p1_aux++;
	if ($array_est_preguntes[$i]["bb2_p1_7"]) $bb2_p1_aux++;
	
	
	if ($array_est_preguntes[$i]["bb2_p1_1"]) $bb2_p1_aux2++; 
	if ($array_est_preguntes[$i]["bb2_p1_2"]) $bb2_p1_aux2++;
	if ($array_est_preguntes[$i]["bb2_p1_3"]) $bb2_p1_aux2++;
	if ($array_est_preguntes[$i]["bb2_p1_4"]) $bb2_p1_aux2++;
	if ($array_est_preguntes[$i]["bb2_p1_5"]) $bb2_p1_aux2++;
	if ($array_est_preguntes[$i]["bb2_p1_6"]) $bb2_p1_aux2++;
	if ($array_est_preguntes[$i]["bb2_p1_7"]) $bb2_p1_aux2++;
	//if ($array_est_preguntes[$i]["bb2_p1_8"]) $bb2_p1_aux++;
	
	${"bb2_p1_" . $array_est_preguntes[$i]["id_est"]} = ($bb2_p1_aux2<1 ? "Muy baja" : ($bb2_p1_aux2>=1 && $bb2_p1_aux2<2 ? "Baja" : ($bb2_p1_aux2>=2 && $bb2_p1_aux2<4 ? "Media" : ($bb2_p1_aux2>=4 && $bb2_p1_aux2<5 ? "Alta" : "Muy alta"))));
	if ($idioma=="ca") {
		${"bb2_p1_" . $array_est_preguntes[$i]["id_est"]} = ($bb2_p1_aux2<1 ? "Molt baixa" : ($bb2_p1_aux2>=1 && $bb2_p1_aux2<2 ? "Baixa" : ($bb2_p1_aux2>=2 && $bb2_p1_aux2<4 ? "Mitjana" : ($bb2_p1_aux2>=4 && $bb2_p1_aux2<5 ? "Alta" : "Molt alta"))));
	}
	
	${"bb2_p1_aux2_" . $array_est_preguntes[$i]["id_est"]} = ($bb2_p1_aux2<1 ? 1 : ($bb2_p1_aux2>=1 && $bb2_p1_aux2<2 ? 2 : ($bb2_p1_aux2>=2 && $bb2_p1_aux2<4 ? 3 : ($bb2_p1_aux2>=4 && $bb2_p1_aux2<5 ? 4 : 5))));
	
	$bb2_p3_aux+=$array_est_preguntes[$i]["bb2_p3_2022"];
	${"bb2_p3_" . $array_est_preguntes[$i]["id_est"]} = ($array_est_preguntes[$i]["bb2_p3_2022"]==7 ? "A" :
														 ($array_est_preguntes[$i]["bb2_p3_2022"]==6 ? "B" :
														 ($array_est_preguntes[$i]["bb2_p3_2022"]==5 ? "C" :
														  ($array_est_preguntes[$i]["bb2_p3_2022"]==4  ? "D" : 
														  ($array_est_preguntes[$i]["bb2_p3_2022"]==3  ? "E" :
														  ($array_est_preguntes[$i]["bb2_p3_2022"]==2 ? "F" : 
														   ($array_est_preguntes[$i]["bb2_p3_2022"]==1 ? "G" : "NS/NC")))))));
	if ($array_est_preguntes[$i]["bb2_p3_2022"]==0) $bb2_p3_nsnc++;
	${"bb2_p3_aux2_" . $array_est_preguntes[$i]["id_est"]} = $array_est_preguntes[$i]["bb2_p3_2022"];
	${"bb2_p3_aux3_" . $array_est_preguntes[$i]["id_est"]} = $array_est_preguntes[$i]["bb2_p3_2022"]-1;
	
	$bb2_p6_aux += $array_est_preguntes[$i]["bb2_p6_1"]+$array_est_preguntes[$i]["bb2_p6_2"];
	${"bb2_p6_" . $array_est_preguntes[$i]["id_est"]} = number_format($array_est_preguntes[$i]["bb2_p6_1"]+$array_est_preguntes[$i]["bb2_p6_2"],1,',','.');
	
	//${"bb2_p10_".$array_est_preguntes[$i]["id_est"]} = ($array_est_preguntes[$i]["bb2_p10_1"] + $array_est_preguntes[$i]["bb2_p10_2"] + $array_est_preguntes[$i]["bb2_p10_3"]);	
	${"bb2_p10_aux1_".$array_est_preguntes[$i]["id_est"]} = ($array_est_preguntes[$i]["bb2_p10_1"] + $array_est_preguntes[$i]["bb2_p10_2"] + $array_est_preguntes[$i]["bb2_p10_3"] + $array_est_preguntes[$i]["bb2_p10_4"] + $array_est_preguntes[$i]["bb2_p10_5"] + $array_est_preguntes[$i]["bb2_p10_6"]);
	${"bb2_p10_aux2_".$array_est_preguntes[$i]["id_est"]} = ($array_est_preguntes[$i]["bb2_p10_1"] + $array_est_preguntes[$i]["bb2_p10_2"] + $array_est_preguntes[$i]["bb2_p10_3"] + $array_est_preguntes[$i]["bb2_p10_4"] + $array_est_preguntes[$i]["bb2_p10_5"])/${"bb2_p10_aux1_".$array_est_preguntes[$i]["id_est"]};
	//${"bb2_p10_".$array_est_preguntes[$i]["id_est"]} = (${"bb2_p10_aux1_".$array_est_preguntes[$i]["id_est"]} + ${"bb2_p10_aux2_".$array_est_preguntes[$i]["id_est"]})/2;

	${"bb2_p10_".$array_est_preguntes[$i]["id_est"]} = ${"bb2_p10_aux2_".$array_est_preguntes[$i]["id_est"]};
	//echo ${"bb2_p10_".$array_est_preguntes[$i]["id_est"]} . " / " . $array_est_preguntes[$i]["pernoctacions"] . "<br/>";
	if ($array_est_preguntes[$i]["bb2_p10_1"] == 0 && $array_est_preguntes[$i]["bb2_p10_2"] == 0 && $array_est_preguntes[$i]["bb2_p10_3"] == 0 && $array_est_preguntes[$i]["bb2_p10_4"] == 0 && $array_est_preguntes[$i]["bb2_p10_5"] == 0) {
		${"bb2_p10_".$array_est_preguntes[$i]["id_est"]} = 0;
	}
	$bb2_p10_aux1 += ($array_est_preguntes[$i]["bb2_p10_1"] + $array_est_preguntes[$i]["bb2_p10_2"] + $array_est_preguntes[$i]["bb2_p10_3"] + $array_est_preguntes[$i]["bb2_p10_4"] + $array_est_preguntes[$i]["bb2_p10_5"]);
	$bb2_p10_aux2 += ($array_est_preguntes[$i]["bb2_p10_1"] + $array_est_preguntes[$i]["bb2_p10_2"] + $array_est_preguntes[$i]["bb2_p10_3"] + $array_est_preguntes[$i]["bb2_p10_4"] + $array_est_preguntes[$i]["bb2_p10_5"] + $array_est_preguntes[$i]["bb2_p10_6"]);

	$bb2_p10_aux += ${"bb2_p10_".$array_est_preguntes[$i]["id_est"]};
	//${"bb2_p10_" . $array_est_preguntes[$i]["id_est"]} = ($array_est_preguntes[$i]["pernoctacions"]==0 ? 0 : number_format(${"bb2_p10_".$array_est_preguntes[$i]["id_est"]}/$array_est_preguntes[$i]["pernoctacions"],1,',','.'));
	//echo ${"bb2_p10_".$array_est_preguntes[$i]["id_est"]} . " / " . $array_est_preguntes[$i]["pernoctacions"] . "<br/>";
	$bb2_p11_aux += $array_est_preguntes[$i]["bb2_p11_1"]*$array_est_preguntes[$i]["pernoctacions"];
	${"bb2_p11_" . $array_est_preguntes[$i]["id_est"]} = number_format($array_est_preguntes[$i]["bb2_p11_1"],1,',','.');

	$bb2_p12_aux += $array_est_preguntes[$i]["bb2_p12_1_2022"];
	${"bb2_p12_" . $array_est_preguntes[$i]["id_est"]} = number_format($array_est_preguntes[$i]["bb2_p12_1_2022"],1,',','.');
	
	/******* BB3 *********/
	
	${"bb3_p2_" . $array_est_preguntes[$i]["id_est"]} = number_format(($form["bb3_p2_1"]+$array_est_preguntes[$i]["bb3_p2_2"] + $array_est_preguntes[$i]["bb3_p2_3"] + $array_est_preguntes[$i]["bb3_p2_4"])/4,1,",",".");
	
	if(strlen($array_est_preguntes[$i]["bb3_p2_2"])>0 && strlen($array_est_preguntes[$i]["bb3_p2_3"])>0 && strlen($array_est_preguntes[$i]["bb3_p2_4"])>0) $cont_bb3_p2++;
	
	
	${"bb3_p9_" . $array_est_preguntes[$i]["id_est"]} = ($array_est_preguntes[$i]["bb3_p9_1"] + $array_est_preguntes[$i]["bb3_p9_2"] + $array_est_preguntes[$i]["bb3_p9_3"] + $array_est_preguntes[$i]["bb3_p9_4"] + $array_est_preguntes[$i]["bb3_p9_5"] + $array_est_preguntes[$i]["bb3_p9_6"] + $array_est_preguntes[$i]["bb3_p9_7"]);
	
	if(strlen($array_est_preguntes[$i]["bb3_p9_1"])>0 && strlen($array_est_preguntes[$i]["bb3_p9_2"])>0 && strlen($array_est_preguntes[$i]["bb3_p9_3"])>0 && strlen($array_est_preguntes[$i]["bb3_p9_4"])>0 && strlen($array_est_preguntes[$i]["bb3_p9_5"])>0 && strlen($array_est_preguntes[$i]["bb3_p9_6"])>0 && strlen($array_est_preguntes[$i]["bb3_p9_7"])>0) $cont_bb3_p9++;
	
}


/******* BB2 ***************/
$bb2_p1_aux = $bb2_p1_aux/count($array_est_preguntes);
$bb2_p1_num = ($bb2_p1_aux<1 ? 1 : ($bb2_p1_aux>=1 && $bb2_p1_aux<2 ? 2 : ($bb2_p1_aux>=2 && $bb2_p1_aux<4 ? 3 : ($bb2_p1_aux>=4 && $bb2_p1_aux<5 ? 4 : 5))));
$bb2_p1 = ($bb2_p1_aux<1 ? "Muy baja" : ($bb2_p1_aux>=1 && $bb2_p1_aux<2 ? "Baja" : ($bb2_p1_aux>=2 && $bb2_p1_aux<4 ? "Media" : ($bb2_p1_aux>=4 && $bb2_p1_aux<5 ? "Alta" : "Muy alta"))));
if ($idioma=="ca")
	$bb2_p1 = ($bb2_p1_aux<1 ? "Molt baixa" : ($bb2_p1_aux>=1 && $bb2_p1_aux<2 ? "Baixa" : ($bb2_p1_aux>=2 && $bb2_p1_aux<4 ? "Mitjana" : ($bb2_p1_aux>=4 && $bb2_p1_aux<5 ? "Alta" : "Molt alta"))));

$bb2_p1_aux2 = ($bb2_p1_aux<1 ? 1 : ($bb2_p1_aux>=1 && $bb2_p1_aux<2 ? 2 : ($bb2_p1_aux>=2 && $bb2_p1_aux<4 ? 3 : ($bb2_p1_aux>=4 && $bb2_p1_aux<5 ? 4 : 5))));
$bb2_p1_color = ($dades_ind["IP11"] > $dades_ind["BB2"]+5 ? "#ffa101" : ($dades_ind["IP11"] < $dades_ind["BB2"]-5 ? "#444" : "#bbb"));

$bb2_p2 = number_format($form["bb2_p2_1"],1,',','.');
$bb2_p2_color = ($dades_ind["IP12"] > $dades_ind["BB2"]+5 ? "#ffa101" : ($dades_ind["IP12"] < $dades_ind["BB2"]-5 ? "#444" : "#bbb"));


$bb2_p3_aux = $bb2_p3_aux/count($array_est_preguntes);

$bb2_p3 = ($bb2_p3_aux>=6.5 ? "A" : ($bb2_p3_aux<6.5 && $bb2_p3_aux>=5.5 ? "B" :
										 ($bb2_p3_aux<5.5 && $bb2_p3_aux>=4.5 ? "C" :
										  ($bb2_p3_aux<4.5 && $bb2_p3_aux>=3.5 ? "D" : 
										  ($bb2_p3_aux<3.5 && $bb2_p3_aux>=2.5 ? "E" :
										  ($bb2_p3_aux<2.5 && $bb2_p3_aux>=1.5 ? "F" : 
										   ($bb2_p3_aux<1.5 && $bb2_p3_aux>=1 ? "G" : "NS/NC")))))));

$bb2_p3_aux2 = ($bb2_p3_aux>=6.5 ? 7 : ($bb2_p3_aux<6.5 && $bb2_p3_aux>=5.5 ? 6 :
										 ($bb2_p3_aux<5.5 && $bb2_p3_aux>=4.5 ? 5 :
										  ($bb2_p3_aux<4.5 && $bb2_p3_aux>=3.5 ? 4 : 
										  ($bb2_p3_aux<3.5 && $bb2_p3_aux>=2.5 ? 3 :
										  ($bb2_p3_aux<2.5 && $bb2_p3_aux>=1.5 ? 2 : 
										   ($bb2_p3_aux<1.5 && $bb2_p3_aux>=1 ? 1 : 0)))))));
if ($bb2_p3_nsnc/count($array_est_preguntes)>=0.75) { 
	$bb2_p3 = "NS/NC";
	$bb2_p3_aux2 = 0;
}

$bb2_p3_color = ($dades_ind["IP13_2022"] > $dades_ind["BB2"]+5 ? "#ffa101" : ($dades_ind["IP13_2022"] < $dades_ind["BB2"]-5 ? "#444" : "#bbb"));

$bb2_p4 = number_format($form["bb2_p4_1"],1,',','.');
$bb2_p4_color = ($dades_ind["IP14"] > $dades_ind["BB2"]+5 ? "#ffa101" : ($dades_ind["IP14"] < $dades_ind["BB2"]-5 ? "#444" : "#bbb"));

$bb2_p5 = number_format($form["bb2_p5_1"]+$form["bb2_p5_3"],1,',','.');
$bb2_p5_color = ($dades_ind["IP15"] > $dades_ind["BB2"]+5 ? "#ffa101" : ($dades_ind["IP15"] < $dades_ind["BB2"]-5 ? "#444" : "#bbb"));

$bb2_p6 = number_format($bb2_p6_aux/count($array_est_preguntes),1,',','.');
$bb2_p6_color = ($dades_ind["IP16"] > $dades_ind["BB2"]+5 ? "#ffa101" : ($dades_ind["IP16"] < $dades_ind["BB2"]-5 ? "#444" : "#bbb"));

$bb2_p7_aux = ($form["bb2_p7_5"]+$form["bb2_p7_6"])/2;
$bb2_p7_num = ($bb2_p7_aux>=2.5 ? 3 : 
		   ($bb2_p7_aux<2.5 && $bb2_p7_aux>=1.5 ? 2 : 1));
$bb2_p7 = ($bb2_p7_aux>=2.5 ? "Alta" : 
		   ($bb2_p7_aux<2.5 && $bb2_p7_aux>=1.5 ? "Media" : "Baja"));
if ($idioma=="ca")
	$bb2_p7 = ($bb2_p7_aux>=2.5 ? "Alta" : 
		   ($bb2_p7_aux<2.5 && $bb2_p7_aux>=1.5 ? "Mitjana" : "Baixa"));

$bb2_p7_color = ($dades_ind["IP17"] > $dades_ind["BB2"]+5 ? "#ffa101" : ($dades_ind["IP17"] < $dades_ind["BB2"]-5 ? "#444" : "#bbb"));

$bb2_p8 = number_format(($form["bb2_p8_1"] + $form["bb2_p8_2"] + $form["bb2_p8_3"] + $form["bb2_p8_4"])/4,1,',','.');
$bb2_p8_color = ($dades_ind["IP19"] > $dades_ind["BB2"]+5 ? "#ffa101" : ($dades_ind["IP19"] < $dades_ind["BB2"]-5 ? "#444" : "#bbb"));

$bb2_p9_aux = ($form["bb2_p9_1"] + $form["bb2_p9_2"] + $form["bb2_p9_3"])/3;
$bb2_p9_num = ($bb2_p9_aux>=2.5 ? 3 : 
		   ($bb2_p9_aux<2.5 && $bb2_p9_aux>=1.5 ? 2 : 1));
$bb2_p9 = ($bb2_p9_aux>=2.5 ? "Alto" : 
		   ($bb2_p9_aux<2.5 && $bb2_p9_aux>=1.5 ? "Medio" : "Bajo"));
if ($idioma=="ca")
	$bb2_p9 = ($bb2_p9_aux>=2.5 ? "Alt" : 
		   ($bb2_p9_aux<2.5 && $bb2_p9_aux>=1.5 ? "Mitjà" : "Baix"));

$bb2_p9_color = ($dades_ind["IP20"] > $dades_ind["BB2"]+5 ? "#ffa101" : ($dades_ind["IP20"] < $dades_ind["BB2"]-5 ? "#444" : "#bbb"));


//echo $dades_ind["IP21"] . "///" . $dades_ind["BB2"];
$bb2_p10 = number_format($bb2_p10_aux1/$bb2_p10_aux2 * 100,1,',','.');
//echo $bb2_p10 . "////" . $dades_ind["IP21"]	 . "/////" . $dades_ind["BB2"];
$bb2_p10_color = ($dades_ind["IP21"] > $dades_ind["BB2"]+5 ? "#ffa101" : ($dades_ind["IP21"] < $dades_ind["BB2"]-5 ? "#444" : "#bbb"));

//echo $bb2_p11_aux . "//" . $perns;
$bb2_p11 = number_format($bb2_p11_aux/$perns,1,',','.');


$bb2_p11_color = ($dades_ind["IP22"] > $dades_ind["BB2"]+5 ? "#ffa101" : ($dades_ind["IP22"] < $dades_ind["BB2"]-5 ? "#444" : "#bbb"));

$bb2_p12 = number_format($bb2_p12_aux/count($array_est_preguntes),1,',','.');
$bb2_p12_color = ($dades_ind["IP18_2022"] > $dades_ind["BB2"]+5 ? "#ffa101" : ($dades_ind["IP18_2022"] < $dades_ind["BB2"]-5 ? "#444" : "#bbb"));


/******* BB3 ***************/
$bb3_p1 = ($form["bb3_p1_1"] + $form["bb3_p1_2"] + $form["bb3_p1_3"] + $form["bb3_p1_4"]);
$bb3_p1_color = ($dades_ind["IP23"] > $dades_ind["BB3"]+5 ? "#ffa101" : ($dades_ind["IP23"] < $dades_ind["BB3"]-5 ? "#444" : "#bbb"));

$bb3_p2 = number_format(($form["bb3_p2_1"] + $form["bb3_p2_2"] + $form["bb3_p2_3"] + $form["bb3_p2_4"])/4,1,",",".");
$bb3_p2_color = ($dades_ind["IP24"] > $dades_ind["BB3"]+5 ? "#ffa101" : ($dades_ind["IP24"] < $dades_ind["BB3"]-5 ? "#444" : "#bbb"));

$bb3_p3_num = ($form["bb3_p3_3"] ? 3 : ($form["bb3_p3_1"] || $form["bb3_p3_2"] ? 2 : 1));
$bb3_p3 = ($form["bb3_p3_3"] ? "Alto" : ($form["bb3_p3_1"] || $form["bb3_p3_2"] ? "Medio" : "Bajo"));
if ($idioma=="ca")
	$bb3_p3 = ($form["bb3_p3_3"] ? "Alt" : ($form["bb3_p3_1"] || $form["bb3_p3_2"] ? "Mitjà" : "Baix"));

$bb3_p3_color = ($dades_ind["IP25"] > $dades_ind["BB3"]+5 ? "#ffa101" : ($dades_ind["IP25"] < $dades_ind["BB3"]-5 ? "#444" : "#bbb"));

$bb3_p4 = ($form["bb3_p4_1"] + $form["bb3_p4_2"]);
$bb3_p4_color = ($dades_ind["IP26"] > $dades_ind["BB3"]+5 ? "#ffa101" : ($dades_ind["IP26"] < $dades_ind["BB3"]-5 ? "#444" : "#bbb"));

$bb3_p5 = number_format($form["bb3_p5_1"],1,",",".");
$bb3_p5_color = ($dades_ind["IP27"] > $dades_ind["BB3"]+5 ? "#ffa101" : ($dades_ind["IP27"] < $dades_ind["BB3"]-5 ? "#444" : "#bbb"));

$bb3_p6_num = ($form["bb3_p6_1"]==4 ? 3 : ($form["bb3_p6_1"]==3 ? 2: 1));
$bb3_p6 = ($form["bb3_p6_1"]==4 ? "Alta" : ($form["bb3_p6_1"]==3 ? "Media" : "Baja"));
if ($idioma=="ca")
	$bb3_p6 = ($form["bb3_p6_1"]==4 ? "Alt" : ($form["bb3_p6_1"]==3 ? "Mitjà" : "Baix"));
$bb3_p6_color = ($dades_ind["IP28"] > $dades_ind["BB3"]+5 ? "#ffa101" : ($dades_ind["IP28"] < $dades_ind["BB3"]-5 ? "#444" : "#bbb"));

$bb3_p7 = ($form["bb3_p7_1"] + $form["bb3_p7_2"] + $form["bb3_p7_3"]);
$bb3_p7_color = ($dades_ind["IP29"] > $dades_ind["BB3"]+5 ? "#ffa101" : ($dades_ind["IP29"] < $dades_ind["BB3"]-5 ? "#444" : "#bbb"));

$bb3_p8 = ($form["bb3_p8_1"] + $form["bb3_p8_2"] + $form["bb3_p8_3"] + $form["bb3_p8_4"] + $form["bb3_p8_5"]);
$bb3_p8_color = ($dades_ind["IP31"] > $dades_ind["BB3"]+5 ? "#ffa101" : ($dades_ind["IP31"] < $dades_ind["BB3"]-5 ? "#444" : "#bbb"));

$bb3_p9 = ($form["bb3_p9_1"] + $form["bb3_p9_2"] + $form["bb3_p9_3"] + $form["bb3_p9_4"] + $form["bb3_p9_5"] + $form["bb3_p9_6"] + $form["bb3_p9_7"]);
$bb3_p9_color = ($dades_ind["IP32"] > $dades_ind["BB3"]+5 ? "#ffa101" : ($dades_ind["IP32"] < $dades_ind["BB3"]-5 ? "#444" : "#bbb"));

$bb3_p10_aux = $form["bb3_p10_1"] + $form["bb3_p10_2"] + $form["bb3_p10_3"];
$bb3_p10_num = ($bb3_p10_aux>=2 ? 3 : ($bb3_p10_aux==1 ? 2 : 1));
$bb3_p10 = ($bb3_p10_aux>=2 ? "Alto" : ($bb3_p10_aux==1 ? "Medio" : "Bajo"));
if ($idioma=="ca")
	$bb3_p10 = ($bb3_p10_aux>=2 ? "Alt" : ($bb3_p10_aux==1 ? "Mitjà" : "Baix"));

$bb3_p10_color = ($dades_ind["IP33"] > $dades_ind["BB3"]+5 ? "#ffa101" : ($dades_ind["IP33"] < $dades_ind["BB3"]-5 ? "#444" : "#bbb"));

$bb3_p11 = number_format(($form["bb3_p11_1"]/$perns)*10000,1,",",".");
$bb3_p11_color = ($dades_ind["IP34"] > $dades_ind["BB3"]+5 ? "#ffa101" : ($dades_ind["IP34"] < $dades_ind["BB3"]-5 ? "#444" : "#bbb"));


/****** RECUPERAM LES DADES DE LA PLANTILLA A COMPARAR ******/


if ($template>0){

	$fletxa_pos = 'fletxa_pos.svg';
	$fletxa_pos2 = 'fletxa_pos2.svg';
	$fletxa_neg = 'fletxa_neg.svg';
	$fletxa_neg2 = 'fletxa_neg2.svg';
	$fletxa_igual = 'fletxa_igual.svg';
	$query_template = mysqli_query($mysqli, "SELECT * FROM icirchot_form_template WHERE tipus = 1 AND id_form = " . $template);
	$query_ind_template = mysqli_query($mysqli, "SELECT * FROM icirchot_ind_template WHERE tipus = 1 AND id_form = " . $template);
	
	$dades_ind_template = mysqli_fetch_assoc($query_ind_template);
	$form_template = mysqli_fetch_assoc($query_template);

	$query_companyia_template = mysqli_query($mysqli,"SELECT id_usuari, sum(habitacions) as habs, sum(pernoctacions) as perns FROM icirchot_hotels_template WHERE id_form = " . $template . " group by id_usuari");

		$info_companyia_template = mysqli_fetch_assoc($query_companyia_template);

		$habs_template = $info_companyia_template["habs"];
		$perns_template = $info_companyia_template["perns"];

	$temp_bb1_p1_1 = (!empty($form_template["bb1_p1_1"]) ? number_format($form_template["bb1_p1_1"]/$habs_template,0,',','.') : "");
	$temp_bb1_p1_2 = (!empty($form_template["bb1_p1_2"]) ? number_format($form_template["bb1_p1_2"]/$habs_template,0,',','.') : "");
	$temp_bb1_p1_3 = (!empty($form_template["bb1_p1_3"]) ? number_format($form_template["bb1_p1_3"]/$habs_template,0,',','.') : "");

	$temp_bb1_p1_1_aux = $form_template["bb1_p1_1"]/$habs_template; $temp_bb1_p1_2_aux = $form_template["bb1_p1_2"]/$habs_template; $temp_bb1_p1_3_aux = $form_template["bb1_p1_3"]/$habs_template;

	if ($temp_bb1_p1_1<$bb1_p1_1_outlierInf) $temp_bb1_p1_1_aux = $bb1_p1_1_outlierInf;
	elseif ($temp_bb1_p1_1>$bb1_p1_1_outlierSup) $temp_bb1_p1_1_aux = $bb1_p1_1_outlierSup;
	if ($temp_bb1_p1_2<$bb1_p1_2_outlierInf) $temp_bb1_p1_2_aux = $bb1_p1_2_outlierInf;
	elseif ($temp_bb1_p1_2>$bb1_p1_2_outlierSup) $temp_bb1_p1_2_aux = $bb1_p1_2_outlierSup;
	if ($temp_bb1_p1_3<$bb1_p1_3_outlierInf) $temp_bb1_p1_3_aux = $temp_bb1_p1_3_outlierInf;
	elseif ($temp_bb1_p1_3>$bb1_p1_3_outlierSup) $temp_bb1_p1_3_aux = $bb1_p1_3_outlierSup;

	$temp_i1_1 = (($info_limits["i1_a_max"] - $info_limits["i1_a_min"])==0 ? 100 : ($temp_bb1_p1_1_aux - $info_limits["i1_a_min"]) / ($info_limits["i1_a_max"] - $info_limits["i1_a_min"])*100);
	$temp_i1_2 = (($info_limits["i1_b_max"] - $info_limits["i1_b_min"])==0 ? 100 : ($temp_bb1_p1_2_aux - $info_limits["i1_b_min"]) / ($info_limits["i1_b_max"] - $info_limits["i1_b_min"])*100);
	$temp_i1_3 = (($info_limits["i1_c_max"] - $info_limits["i1_c_min"])==0 ? 100 : ($temp_bb1_p1_3_aux - $info_limits["i1_c_min"]) / ($info_limits["i1_c_max"] - $info_limits["i1_c_min"])*100);

	$temp_i1_1 = ($temp_bb1_p1_1_aux<$info_limits["i1_a_min"] ? 0 : (($temp_bb1_p1_1_aux>$info_limits["i1_a_max"]) ? 100 : $temp_i1_1));
	$temp_i1_2 = ($temp_bb1_p1_2_aux<$info_limits["i1_b_min"] ? 0 : (($temp_bb1_p1_2_aux>$info_limits["i1_b_max"]) ? 100 : $temp_i1_2));
	$temp_i1_3 = ($temp_bb1_p1_3_aux<$info_limits["i1_c_min"] ? 0 : (($temp_bb1_p1_3_aux>$info_limits["i1_c_max"]) ? 100 : $temp_i1_3));

	
	$temp_i1_1_flexa = (floatval(str_replace(",",".",str_replace(".","",$bb1_p1_1))) > floatval(str_replace(",",".",str_replace(".","",$temp_bb1_p1_1))) ? $fletxa_pos : ($bb1_p1_1 < $temp_bb1_p1_1 ? $fletxa_neg : $fletxa_igual));
	$temp_i1_2_flexa = (floatval(str_replace(",",".",str_replace(".","",$bb1_p1_2))) > floatval(str_replace(",",".",str_replace(".","",$temp_bb1_p1_2))) ? $fletxa_pos : ($bb1_p1_2 < $temp_bb1_p1_2 ? $fletxa_neg : $fletxa_igual));
	$temp_i1_3_flexa = (floatval(str_replace(",",".",str_replace(".","",$bb1_p1_3)))> floatval(str_replace(",",".",str_replace(".","",$temp_bb1_p1_3))) ? $fletxa_pos : ($bb1_p1_3 < $temp_bb1_p1_3 ? $fletxa_neg : $fletxa_igual));


	$temp_bb1_p2_1 = (!empty($form_template["bb1_p2_1"]) ? number_format($form_template["bb1_p2_1"],1,',','.') : "");
	$temp_bb1_p2_2 = (!empty($form_template["bb1_p2_2"]) ? number_format($form_template["bb1_p2_2"],1,',','.') : "");
	$temp_bb1_p2_3 = (!empty($form_template["bb1_p2_3"]) ? number_format($form_template["bb1_p2_3"],1,',','.') : "");

	$temp_i2_1 = (($info_limits["i2_a_max"] - $info_limits["i2_a_min"])==0 ? 100 : ($form_template["bb1_p2_1"] - $info_limits["i2_a_min"]) / ($info_limits["i2_a_max"] - $info_limits["i2_a_min"])*100);
	$temp_i2_2 = (($info_limits["i2_b_max"] - $info_limits["i2_b_min"])==0 ? 100 : ($form_template["bb1_p2_2"] - $info_limits["i2_b_min"]) / ($info_limits["i2_b_max"] - $info_limits["i2_b_min"])*100);
	$temp_i2_3 = (($info_limits["i2_c_max"] - $info_limits["i2_c_min"])==0 ? 100 : ($form_template["bb1_p2_3"]- $info_limits["i2_c_min"]) / ($info_limits["i2_c_max"] - $info_limits["i2_c_min"])*100);

	$temp_i2_1 = ($form_template["bb1_p2_1"] < $info_limits["i2_a_min"] ? 0 : (($form_template["bb1_p2_1"] > $info_limits["i2_a_max"]) ? 100 : $temp_i2_1));
	$temp_i2_2 = ($form_template["bb1_p2_2"] < $info_limits["i2_b_min"] ? 0 : (($form_template["bb1_p2_2"] > $info_limits["i2_b_max"]) ? 100 : $temp_i2_2));
	$temp_i2_3 = ($form_template["bb1_p2_3"] < $info_limits["i2_c_min"] ? 0 : (($form_template["bb1_p2_3"] > $info_limits["i2_c_max"]) ? 100 : $temp_i2_3));


	$temp_i2_1_flexa = ($i2_1 > $temp_i2_1 ? $fletxa_pos : ($i2_1 < $temp_i2_1 ? $fletxa_neg : $fletxa_igual));
	$temp_i2_2_flexa = ($i2_2 > $temp_i2_2 ? $fletxa_pos : ($i2_2 < $temp_i2_2 ? $fletxa_neg : $fletxa_igual));
	$temp_i2_3_flexa = ($i2_3 > $temp_i2_3 ? $fletxa_pos : ($i2_3 < $temp_i2_3 ? $fletxa_neg : $fletxa_igual));


	$temp_bb1_p3_1 = (!empty($form_template["bb1_p3_1"]) ? $form_template["bb1_p3_1"] : false);
	$temp_bb1_p3_2 = (!empty($form_template["bb1_p3_2"]) ? $form_template["bb1_p3_2"] : false);
	$temp_bb1_p3_3 = (!empty($form_template["bb1_p3_3"]) ? $form_template["bb1_p3_3"] : false);
	$temp_bb1_p3_4 = (!empty($form_template["bb1_p3_4"]) ? $form_template["bb1_p3_4"] : false);
	$temp_bb1_p3_5 = (!empty($form_template["bb1_p3_5"]) ? $form_template["bb1_p3_5"] : false);

	$temp_bb1_p3_res = 0;
	if ($form_template["bb1_p3_1"]==1) $temp_bb1_p3_res++;
	if ($form_template["bb1_p3_2"]==1) $temp_bb1_p3_res++;
	if ($form_template["bb1_p3_3"]==1) $temp_bb1_p3_res++;
	if ($form_template["bb1_p3_4"]==1) $temp_bb1_p3_res++;
	$temp_bb1_p3 = ($temp_bb1_p3_res==0 ? "Muy baja" : ($temp_bb1_p3_res==1 ? "Baja" : ($temp_bb1_p3_res==2 ? "Media" : ($temp_bb1_p3_res==3 ? "Alta" : ($temp_bb1_p3_res==4 ? "Muy alta" : "")))));
	if ($idioma=="ca")
		$temp_bb1_p3 = ($temp_bb1_p3_res==0 ? "Molt baixa" : ($temp_bb1_p3_res==1 ? "Baixa" : ($temp_bb1_p3_res==2 ? "Mitjana" : ($temp_bb1_p3_res==3 ? "Alta" : ($temp_bb1_p3_res==4 ? "Molt alta" : "")))));

	$temp_i3_flexa = ($dades_ind["IP3"] > $dades_ind_template["IP3"] ? $fletxa_pos : ($dades_ind["IP3"] < $dades_ind_template["IP3"] ? $fletxa_neg : $fletxa_igual));


	$temp_bb1_p4 = ($form_template["bb1_p4_4"]==3 ? "Alta" : ($form_template["bb1_p4_4"]==2 ? "Media" : ($form_template["bb1_p4_4"]==1 ? "Baja" : "")));
	if ($idioma=="ca")
		$temp_bb1_p4 = ($form_template["bb1_p4_4"]==3 ? "Alta" : ($form_template["bb1_p4_4"]==2 ? "Mitjana" : ($form_template["bb1_p4_4"]==1 ? "Baixa" : "")));

	$temp_i4_flexa = ($dades_ind["IP4"] > $dades_ind_template["IP4"] ? $fletxa_pos : ($dades_ind["IP4"] < $dades_ind_template["IP4"] ? $fletxa_neg : $fletxa_igual));


	$temp_bb1_p5 = number_format($form_template["bb1_p5_1"],1,',','.');
	$temp_i5_flexa = ($dades_ind["IP5"] > $dades_ind_template["IP5"] ? $fletxa_pos : ($dades_ind["IP5"] < $dades_ind_template["IP5"] ? $fletxa_neg : $fletxa_igual));

	$temp_bb1_p6_1_aux = ($form_template["bb1_p6_1"]+$form_template["bb1_p6_2"])/2;
	$temp_bb1_p6_3_aux = ($form_template["bb1_p6_3"]+$form_template["bb1_p6_5"]+$form_template["bb1_p6_6"]+$form_template["bb1_p6_7"])/4;
	$temp_bb1_p6_1 = ($temp_bb1_p6_1_aux>=2.5 ? "Alta" : ($temp_bb1_p6_1_aux>=1.5 && $temp_bb1_p6_1_aux<2.5 ? "Media" : "Baja"));
	$temp_bb1_p6_2 = ($form_template["bb1_p6_4"]>=2.5 ? "Alta" : ($form_template["bb1_p6_4"]>=1.5 && $form_template["bb1_p6_4"]<2.5 ? "Media" : "Baja"));
	$temp_bb1_p6_3 = ($temp_bb1_p6_3_aux>=2.5 ? "Alta" : ($temp_bb1_p6_3_aux>=1.5 && $temp_bb1_p6_3_aux<2.5 ? "Media" : "Baja"));
	if ($idioma=="ca"){
		$temp_bb1_p6_1 = ($temp_bb1_p6_1_aux>=2.5 ? "Alta" : ($temp_bb1_p6_1_aux>=1.5 && $temp_bb1_p6_1_aux<2.5 ? "Mitjana" : "Baixa"));
		$temp_bb1_p6_2 = ($form_template["bb1_p6_4"]>=2.5 ? "Alta" : ($form_template["bb1_p6_4"]>=1.5 && $form_template["bb1_p6_4"]<2.5 ? "Mitjana" : "Baixa"));
		$temp_bb1_p6_3 = ($temp_bb1_p6_3_aux>=2.5 ? "Alta" : ($temp_bb1_p6_3_aux>=1.5 && $temp_bb1_p6_3_aux<2.5 ? "Mitjana" : "Baixa"));
	}
	$temp_bb1_p6_1_aux2 = ($temp_bb1_p6_1_aux>=2.5 ? 3 : ($temp_bb1_p6_1_aux>=1.5 && $temp_bb1_p6_1_aux<2.5 ? 2 : 1));
	$temp_bb1_p6_2_aux2 = ($form_template["bb1_p6_4"]>=2.5 ? 3 : ($form_template["bb1_p6_4"]>=1.5 && $form_template["bb1_p6_4"]<2.5 ? 2 : 1));
	$temp_bb1_p6_3_aux2 = ($temp_bb1_p6_3_aux>=2.5 ? 3 : ($temp_bb1_p6_3_aux>=1.5 && $temp_bb1_p6_3_aux<2.5 ? 2 : 1));

	$temp_i6_1_flexa = ($dades_ind["IP6a"] > $dades_ind_template["IP6a"] ? $fletxa_pos : ($dades_ind["IP6a"] < $dades_ind_template["IP6a"] ? $fletxa_neg : $fletxa_igual));
	$temp_i6_2_flexa = ($dades_ind["IP6b"] > $dades_ind_template["IP6b"] ? $fletxa_pos : ($dades_ind["IP6b"] < $dades_ind_template["IP6b"] ? $fletxa_neg : $fletxa_igual));
	$temp_i6_3_flexa = ($dades_ind["IP6c"] > $dades_ind_template["IP6c"] ? $fletxa_pos : ($dades_ind["IP6c"] < $dades_ind_template["IP6c"] ? $fletxa_neg : $fletxa_igual));


	$temp_bb1_p7 = number_format($form_template["bb1_p7_1"],1,',','.');
	$temp_i7_flexa = ($dades_ind["IP7"] > $dades_ind_template["IP7"] ? $fletxa_pos : ($dades_ind["IP7"] < $dades_ind_template["IP7"] ? $fletxa_neg : $fletxa_igual));


	$temp_bb1_p8_aux = ($form_template["bb1_p8_1"]+$form_template["bb1_p8_6"])/2;

	$temp_bb1_p8_num = ($temp_bb1_p6_1_aux<1.5 ? 1 : 
	($temp_bb1_p8_aux>=1.5 && $temp_bb1_p8_aux<2.5 ? 2 : 
		($temp_bb1_p8_aux>=2.5 && $temp_bb1_p8_aux<3.5 ? 3 : 
		($temp_bb1_p8_aux>=3.5 && $temp_bb1_p8_aux<4.5 ? 4 : 5))));

	$temp_bb1_p8 = ($temp_bb1_p6_1_aux<1.5 ? "Muy baja" : 
			($temp_bb1_p8_aux>=1.5 && $temp_bb1_p8_aux<2.5 ? "Baja" : 
				($temp_bb1_p8_aux>=2.5 && $temp_bb1_p8_aux<3.5 ? "Media" : 
				($temp_bb1_p8_aux>=3.5 && $temp_bb1_p8_aux<4.5 ? "Alta" : "Muy alta"))));
	if ($idioma=="ca"){
		$temp_bb1_p8 = ($temp_bb1_p6_1_aux<1.5 ? "Molt baixa" : 
			($temp_bb1_p8_aux>=1.5 && $temp_bb1_p8_aux<2.5 ? "Baixa" : 
				($temp_bb1_p8_aux>=2.5 && $temp_bb1_p8_aux<3.5 ? "Mitjana" : 
				($temp_bb1_p8_aux>=3.5 && $temp_bb1_p8_aux<4.5 ? "Alta" : "Molt alta"))));
	}

	$temp_i8_flexa = ($bb1_p8_num > $temp_bb1_p8_num ? $fletxa_pos : ($bb1_p8_num < $temp_bb1_p8_num ? $fletxa_neg : $fletxa_igual));


	$temp_bb1_p9 = number_format($form_template["bb1_p9_1"],1,',','.');
	$temp_i9_flexa = ($dades_ind["IP9"] > $dades_ind_template["IP9"] ? $fletxa_pos : ($dades_ind["IP9"] < $dades_ind_template["IP9"] ? $fletxa_neg : $fletxa_igual));


	$temp_bb1_p10 = ($form_template["bb1_p10_1"]=="" ? "-" : $form_template["bb1_p10_1"]);
	$temp_i10_flexa = ($dades_ind["IP10"] < $dades_ind_template["IP10"] ? $fletxa_pos2 : ($dades_ind["IP10"] > $dades_ind_template["IP10"] ? $fletxa_neg2 : $fletxa_igual));


	/******* BB2 ***************/
	
	/*** DESAGREGACIÓ ESTABLIMENTS ***/
	$query_ests_temp = mysqli_query($mysqli, "SELECT h.id as id_est, h.establiment, h.pernoctacions, f.* 
	FROM icirchot_hotels_template h 
	INNER JOIN icirchot_form_template f 
		ON h.id = f.id_establiment 
		AND h.id_usuari = f.id_usuari
		AND f.tipus = 2
		AND f.id_form = ".$template."
	WHERE h.id_form = ".$template. "
	ORDER BY h.establiment ASC");


	$array_est_preguntes_temp = array();
	while ( $row_hotel = mysqli_fetch_assoc($query_ests_temp)) {
		$array_est_preguntes_temp[] = $row_hotel;
	}

	$temp_bb2_p1_aux = 0;
	$temp_bb2_p3_aux = 0;
	$temp_bb2_p3_nsnc = 0;
	$temp_bb2_p6_aux = 0;
	$temp_bb2_p10_aux = 0;
	$temp_bb2_p11_aux = 0;
	$temp_bb2_p12_aux = 0;
	for ($i=0; $i<count($array_est_preguntes_temp); $i++) {
		
		$temp_bb2_p1_aux2 = 0;
		${"bb1_p2_1_".$array_est_preguntes_temp[$i]["id_est"]} = (!empty($array_est_preguntes_temp[$i]["bb1_p2_1"]) ? number_format($array_est_preguntes_temp[$i]["bb1_p2_1"],1,',','.') : "");
		${"bb1_p2_2_".$array_est_preguntes_temp[$i]["id_est"]} = (!empty($array_est_preguntes_temp[$i]["bb1_p2_2"]) ? number_format($array_est_preguntes_temp[$i]["bb1_p2_2"],1,',','.') : "");
		${"bb1_p2_3_".$array_est_preguntes_temp[$i]["id_est"]} = (!empty($array_est_preguntes_temp[$i]["bb1_p2_3"]) ? number_format($array_est_preguntes_temp[$i]["bb1_p2_3"],1,',','.') : "");

		$bb1_p2_1_aux = $array_est_preguntes_temp[$i]["bb1_p2_1"]; $bb1_p2_2_aux = $array_est_preguntes_temp[$i]["bb1_p2_2"]; $bb1_p2_3_aux = $array_est_preguntes_temp[$i]["bb1_p2_3"];

		if (${"bb1_p2_1_".$array_est_preguntes_temp[$i]["id_est"]}<$bb1_p2_1_outlierInf) $bb1_p2_1_aux = $bb1_p2_1_outlierInf;
		elseif (${"bb1_p2_1_".$array_est_preguntes_temp[$i]["id_est"]}>$bb1_p2_1_outlierSup) $bb1_p2_1_aux = $bb1_p2_1_outlierSup;
		if (${"bb1_p2_2_".$array_est_preguntes_temp[$i]["id_est"]}<$bb1_p2_2_outlierInf) $bb1_p2_2_aux = $bb1_p2_2_outlierInf;
		elseif (${"bb1_p2_2_".$array_est_preguntes_temp[$i]["id_est"]}>$bb1_p2_2_outlierSup) $bb1_p2_2_aux = $bb1_p2_2_outlierSup;
		if (${"bb1_p2_3_".$array_est_preguntes_temp[$i]["id_est"]}<$bb1_p2_3_outlierInf) $bb1_p2_3_aux = $bb1_p2_3_outlierInf;
		elseif (${"bb1_p2_3_".$array_est_preguntes_temp[$i]["id_est"]}>$bb1_p2_3_outlierSup) $bb1_p2_3_aux = $bb1_p2_3_outlierSup;

		${"i2_1_".$array_est_preguntes_temp[$i]["id_est"]} = (($info_limits["i2_a_max"] - $info_limits["i2_a_min"])==0 ? 100 : ($bb1_p2_1_aux - $info_limits["i2_a_min"]) / ($info_limits["i2_a_max"] - $info_limits["i2_a_min"])*100);
		${"i2_2_".$array_est_preguntes_temp[$i]["id_est"]} = (($info_limits["i2_b_max"] - $info_limits["i2_b_min"])==0 ? 100 : ($bb1_p2_2_aux - $info_limits["i2_b_min"]) / ($info_limits["i2_b_max"] - $info_limits["i2_b_min"])*100);
		${"i2_3_".$array_est_preguntes_temp[$i]["id_est"]} = (($info_limits["i2_c_max"] - $info_limits["i2_c_min"])==0 ? 100 : ($bb1_p2_3_aux - $info_limits["i2_c_min"]) / ($info_limits["i2_c_max"] - $info_limits["i2_c_min"])*100);

		${"i2_1_".$array_est_preguntes_temp[$i]["id_est"]} = ($bb1_p2_1_aux<$info_limits["i2_a_min"] ? 0 : (($bb1_p2_1_aux>$info_limits["i2_a_max"]) ? 100 : ${"i2_1_".$array_est_preguntes_temp[$i]["id_est"]}));
		${"i2_2_".$array_est_preguntes_temp[$i]["id_est"]} = ($bb1_p2_2_aux<$info_limits["i2_b_min"] ? 0 : (($bb1_p2_2_aux>$info_limits["i2_b_max"]) ? 100 : ${"i2_2_".$array_est_preguntes_temp[$i]["id_est"]}));
		${"i2_3_".$array_est_preguntes_temp[$i]["id_est"]} = ($bb1_p2_3_aux<$info_limits["i2_c_min"] ? 0 : (($bb1_p2_3_aux>$info_limits["i2_c_max"]) ? 100 : ${"i2_3_".$array_est_preguntes_temp[$i]["id_est"]}));
		
		if (!empty($array_est_preguntes_temp[$i]["bb1_p2_1"]) && !empty($array_est_preguntes_temp[$i]["bb1_p2_2"]) && !empty($array_est_preguntes_temp[$i]["bb1_p2_3"]))
			$cont_bb1_i2++;
		
		
		${"bb1_p6_1_aux_".$array_est_preguntes_temp[$i]["id_est"]} = ($array_est_preguntes_temp[$i]["bb1_p6_1"]+$array_est_preguntes_temp[$i]["bb1_p6_2"])/2;
		${"bb1_p6_3_aux_".$array_est_preguntes_temp[$i]["id_est"]} = ($array_est_preguntes_temp[$i]["bb1_p6_3"]+$array_est_preguntes_temp[$i]["bb1_p6_5"]+$array_est_preguntes_temp[$i]["bb1_p6_6"]+$array_est_preguntes_temp[$i]["bb1_p6_7"])/4;
		${"bb1_p6_1_".$array_est_preguntes_temp[$i]["id_est"]} = (${"bb1_p6_1_aux_".$array_est_preguntes_temp[$i]["id_est"]}>=2.5 ? "Alta" : (${"bb1_p6_1_aux_".$array_est_preguntes_temp[$i]["id_est"]}>=1.5 && ${"bb1_p6_1_aux_".$array_est_preguntes_temp[$i]["id_est"]}<2.5 ? "Media" : "Baja"));
		${"bb1_p6_2_".$array_est_preguntes_temp[$i]["id_est"]} = ($array_est_preguntes_temp[$i]["bb1_p6_4"]>=2.5 ? "Alta" : ($array_est_preguntes_temp[$i]["bb1_p6_4"]>=1.5 && $array_est_preguntes_temp[$i]["bb1_p6_4"]<2.5 ? "Media" : "Baja"));
		${"bb1_p6_3_".$array_est_preguntes_temp[$i]["id_est"]} = (${"bb1_p6_3_aux_".$array_est_preguntes_temp[$i]["id_est"]}>=2.5 ? "Alta" : (${"bb1_p6_3_aux_".$array_est_preguntes_temp[$i]["id_est"]}>=1.5 && ${"bb1_p6_3_aux_".$array_est_preguntes_temp[$i]["id_est"]}<2.5 ? "Media" : "Baja"));
		if ($idioma=="ca"){
			${"bb1_p6_1_".$array_est_preguntes_temp[$i]["id_est"]} = (${"bb1_p6_1_aux_".$array_est_preguntes_temp[$i]["id_est"]}>=2.5 ? "Alta" : (${"bb1_p6_1_aux_".$array_est_preguntes_temp[$i]["id_est"]}>=1.5 && ${"bb1_p6_1_aux_".$array_est_preguntes_temp[$i]["id_est"]}<2.5 ? "Mitjana" : "Baixa"));
			${"bb1_p6_2_".$array_est_preguntes_temp[$i]["id_est"]} = ($array_est_preguntes_temp[$i]["bb1_p6_4"]>=2.5 ? "Alta" : ($array_est_preguntes_temp[$i]["bb1_p6_4"]>=1.5 && $array_est_preguntes_temp[$i]["bb1_p6_4"]<2.5 ? "Mitjana" : "Baixa"));
			${"bb1_p6_3_".$array_est_preguntes_temp[$i]["id_est"]} = (${"bb1_p6_3_aux_".$array_est_preguntes_temp[$i]["id_est"]}>=2.5 ? "Alta" : (${"bb1_p6_3_aux_".$array_est_preguntes_temp[$i]["id_est"]}>=1.5 && ${"bb1_p6_3_aux_".$array_est_preguntes_temp[$i]["id_est"]}<2.5 ? "Mitjana" : "Baixa"));
		}
		
		${"bb1_p6_1_aux2_".$array_est_preguntes_temp[$i]["id_est"]} = (${"bb1_p6_1_aux_".$array_est_preguntes_temp[$i]["id_est"]}>=2.5 ? 3 : (${"bb1_p6_1_aux_".$array_est_preguntes_temp[$i]["id_est"]}>=1.5 && ${"bb1_p6_1_aux_".$array_est_preguntes_temp[$i]["id_est"]}<2.5 ? 2 : 1));
		${"bb1_p6_2_aux2_".$array_est_preguntes_temp[$i]["id_est"]} = ($array_est_preguntes_temp[$i]["bb1_p6_4"]>=2.5 ? 3 : ($array_est_preguntes_temp[$i]["bb1_p6_4"]>=1.5 && $array_est_preguntes_temp[$i]["bb1_p6_4"]<2.5 ? 2 : 1));
		${"bb1_p6_3_aux2_".$array_est_preguntes_temp[$i]["id_est"]} = (${"bb1_p6_3_aux_".$array_est_preguntes_temp[$i]["id_est"]}>=2.5 ? 3 : (${"bb1_p6_3_aux_".$array_est_preguntes_temp[$i]["id_est"]}>=1.5 && ${"bb1_p6_3_aux_".$array_est_preguntes_temp[$i]["id_est"]}<2.5 ? 2 : 1));
		if (!empty($array_est_preguntes_temp[$i]["bb1_p6_1"]) && !empty($array_est_preguntes_temp[$i]["bb1_p6_2"]) && !empty($array_est_preguntes_temp[$i]["bb1_p6_3"]) && !empty($array_est_preguntes_temp[$i]["bb1_p6_4"]) && !empty($array_est_preguntes_temp[$i]["bb1_p6_5"]) && !empty($array_est_preguntes_temp[$i]["bb1_p6_6"]) && !empty($array_est_preguntes_temp[$i]["bb1_p6_7"]))
			$cont_bb1_p6++;
		
		
		/******* BB2 *******/
		if ($array_est_preguntes_temp[$i]["bb2_p1_1"]) $temp_bb2_p1_aux++; 
		if ($array_est_preguntes_temp[$i]["bb2_p1_2"]) $temp_bb2_p1_aux++;
		if ($array_est_preguntes_temp[$i]["bb2_p1_3"]) $temp_bb2_p1_aux++;
		if ($array_est_preguntes_temp[$i]["bb2_p1_4"]) $temp_bb2_p1_aux++;
		if ($array_est_preguntes_temp[$i]["bb2_p1_5"]) $temp_bb2_p1_aux++;
		if ($array_est_preguntes_temp[$i]["bb2_p1_6"]) $temp_bb2_p1_aux++;
		if ($array_est_preguntes_temp[$i]["bb2_p1_7"]) $temp_bb2_p1_aux++;
		
		
		if ($array_est_preguntes_temp[$i]["bb2_p1_1"]) $temp_bb2_p1_aux2++; 
		if ($array_est_preguntes_temp[$i]["bb2_p1_2"]) $temp_bb2_p1_aux2++;
		if ($array_est_preguntes_temp[$i]["bb2_p1_3"]) $temp_bb2_p1_aux2++;
		if ($array_est_preguntes_temp[$i]["bb2_p1_4"]) $temp_bb2_p1_aux2++;
		if ($array_est_preguntes_temp[$i]["bb2_p1_5"]) $temp_bb2_p1_aux2++;
		if ($array_est_preguntes_temp[$i]["bb2_p1_6"]) $temp_bb2_p1_aux2++;
		if ($array_est_preguntes_temp[$i]["bb2_p1_7"]) $temp_bb2_p1_aux2++;
		//if ($array_est_preguntes_temp[$i]["bb2_p1_8"]) $temp_bb2_p1_aux++;
		
		${"bb2_p1_" . $array_est_preguntes_temp[$i]["id_est"]} = ($temp_bb2_p1_aux2<1 ? "Muy baja" : ($temp_bb2_p1_aux2>=1 && $temp_bb2_p1_aux2<2 ? "Baja" : ($temp_bb2_p1_aux2>=2 && $temp_bb2_p1_aux2<4 ? "Media" : ($temp_bb2_p1_aux2>=4 && $temp_bb2_p1_aux2<5 ? "Alta" : "Muy alta"))));
		if ($idioma=="ca") {
			${"bb2_p1_" . $array_est_preguntes_temp[$i]["id_est"]} = ($temp_bb2_p1_aux2<1 ? "Molt baixa" : ($temp_bb2_p1_aux2>=1 && $temp_bb2_p1_aux2<2 ? "Baixa" : ($temp_bb2_p1_aux2>=2 && $temp_bb2_p1_aux2<4 ? "Mitjana" : ($temp_bb2_p1_aux2>=4 && $temp_bb2_p1_aux2<5 ? "Alta" : "Molt alta"))));
		}
		
		${"bb2_p1_aux2_" . $array_est_preguntes_temp[$i]["id_est"]} = ($temp_bb2_p1_aux2<1 ? 1 : ($temp_bb2_p1_aux2>=1 && $temp_bb2_p1_aux2<2 ? 2 : ($temp_bb2_p1_aux2>=2 && $temp_bb2_p1_aux2<4 ? 3 : ($temp_bb2_p1_aux2>=4 && $temp_bb2_p1_aux2<5 ? 4 : 5))));
		
		$temp_bb2_p3_aux+=$array_est_preguntes_temp[$i]["bb2_p3_2022"];
		${"bb2_p3_" . $array_est_preguntes_temp[$i]["id_est"]} = ($array_est_preguntes_temp[$i]["bb2_p3_2022"]==7 ? "A" :
															($array_est_preguntes_temp[$i]["bb2_p3_2022"]==6 ? "B" :
															($array_est_preguntes_temp[$i]["bb2_p3_2022"]==5 ? "C" :
															($array_est_preguntes_temp[$i]["bb2_p3_2022"]==4  ? "D" : 
															($array_est_preguntes_temp[$i]["bb2_p3_2022"]==3  ? "E" :
															($array_est_preguntes_temp[$i]["bb2_p3_2022"]==2 ? "F" : 
															($array_est_preguntes_temp[$i]["bb2_p3_2022"]==1 ? "G" : "NS/NC")))))));
		if ($array_est_preguntes_temp[$i]["bb2_p3_2022"]==0) $temp_bb2_p3_nsnc++;
		${"bb2_p3_aux2_" . $array_est_preguntes_temp[$i]["id_est"]} = $array_est_preguntes_temp[$i]["bb2_p3_2022"];
		${"bb2_p3_aux3_" . $array_est_preguntes_temp[$i]["id_est"]} = $array_est_preguntes_temp[$i]["bb2_p3_2022"]-1;
		
		$temp_bb2_p6_aux += $array_est_preguntes_temp[$i]["bb2_p6_1"]+$array_est_preguntes_temp[$i]["bb2_p6_2"];
		${"bb2_p6_" . $array_est_preguntes_temp[$i]["id_est"]} = number_format($array_est_preguntes_temp[$i]["bb2_p6_1"]+$array_est_preguntes_temp[$i]["bb2_p6_2"],1,',','.');
		
		//${"bb2_p10_".$array_est_preguntes_temp[$i]["id_est"]} = ($array_est_preguntes_temp[$i]["bb2_p10_1"] + $array_est_preguntes_temp[$i]["bb2_p10_2"] + $array_est_preguntes_temp[$i]["bb2_p10_3"]);	
		${"bb2_p10_aux1_".$array_est_preguntes_temp[$i]["id_est"]} = ($array_est_preguntes_temp[$i]["bb2_p10_1"] + $array_est_preguntes_temp[$i]["bb2_p10_2"] + $array_est_preguntes_temp[$i]["bb2_p10_3"] + $array_est_preguntes_temp[$i]["bb2_p10_4"] + $array_est_preguntes_temp[$i]["bb2_p10_5"] + $array_est_preguntes_temp[$i]["bb2_p10_6"]);
		${"bb2_p10_aux2_".$array_est_preguntes_temp[$i]["id_est"]} = ($array_est_preguntes_temp[$i]["bb2_p10_1"] + $array_est_preguntes_temp[$i]["bb2_p10_2"] + $array_est_preguntes_temp[$i]["bb2_p10_3"] + $array_est_preguntes_temp[$i]["bb2_p10_4"] + $array_est_preguntes_temp[$i]["bb2_p10_5"])/${"bb2_p10_aux1_".$array_est_preguntes_temp[$i]["id_est"]};
		$temp_bb2_p10_aux1 += ($array_est_preguntes_temp[$i]["bb2_p10_1"] + $array_est_preguntes_temp[$i]["bb2_p10_2"] + $array_est_preguntes_temp[$i]["bb2_p10_3"] + $array_est_preguntes_temp[$i]["bb2_p10_4"] + $array_est_preguntes_temp[$i]["bb2_p10_5"]);
		$temp_bb2_p10_aux2 += ($array_est_preguntes_temp[$i]["bb2_p10_1"] + $array_est_preguntes_temp[$i]["bb2_p10_2"] + $array_est_preguntes_temp[$i]["bb2_p10_3"] + $array_est_preguntes_temp[$i]["bb2_p10_4"] + $array_est_preguntes_temp[$i]["bb2_p10_5"] + $array_est_preguntes_temp[$i]["bb2_p10_6"]);
		
		//${"bb2_p10_".$array_est_preguntes_temp[$i]["id_est"]} = (${"bb2_p10_aux1_".$array_est_preguntes_temp[$i]["id_est"]} + ${"bb2_p10_aux2_".$array_est_preguntes_temp[$i]["id_est"]})/2;
		${"bb2_p10_".$array_est_preguntes_temp[$i]["id_est"]} = ${"bb2_p10_aux2_".$array_est_preguntes_temp[$i]["id_est"]};
		if ($array_est_preguntes_temp[$i]["bb2_p10_1"] == 0 && $array_est_preguntes_temp[$i]["bb2_p10_2"] == 0 && $array_est_preguntes_temp[$i]["bb2_p10_3"] == 0 && $array_est_preguntes_temp[$i]["bb2_p10_4"] == 0 && $array_est_preguntes_temp[$i]["bb2_p10_5"] == 0) {
			${"bb2_p10_".$array_est_preguntes_temp[$i]["id_est"]} = 0;
		}
		//echo ${"bb2_p10_".$array_est_preguntes_temp[$i]["id_est"]} . " / " . $array_est_preguntes_temp[$i]["pernoctacions"] . "<br/>";
		$temp_bb2_p10_aux += ${"bb2_p10_".$array_est_preguntes_temp[$i]["id_est"]};
		//${"bb2_p10_" . $array_est_preguntes_temp[$i]["id_est"]} = ($array_est_preguntes_temp[$i]["pernoctacions"]==0 ? 0 : number_format(${"bb2_p10_".$array_est_preguntes_temp[$i]["id_est"]}/$array_est_preguntes_temp[$i]["pernoctacions"],1,',','.'));
		//echo ${"bb2_p10_".$array_est_preguntes_temp[$i]["id_est"]} . " / " . $array_est_preguntes_temp[$i]["pernoctacions"] . "<br/>";
		$temp_bb2_p11_aux += $array_est_preguntes_temp[$i]["bb2_p11_1"]*$array_est_preguntes_temp[$i]["pernoctacions"];
		${"bb2_p11_" . $array_est_preguntes_temp[$i]["id_est"]} = number_format($array_est_preguntes_temp[$i]["bb2_p11_1"],1,',','.');

		$temp_bb2_p12_aux += $array_est_preguntes_temp[$i]["bb2_p12_1_2022"];
		${"bb2_p12_" . $array_est_preguntes_temp[$i]["id_est"]} = number_format($array_est_preguntes_temp[$i]["bb2_p12_1_2022"],1,',','.');
		
		/******* BB3 *********/
		
		${"bb3_p2_" . $array_est_preguntes_temp[$i]["id_est"]} = number_format(($form_template["bb3_p2_1"]+$array_est_preguntes_temp[$i]["bb3_p2_2"] + $array_est_preguntes_temp[$i]["bb3_p2_3"] + $array_est_preguntes_temp[$i]["bb3_p2_4"])/4,1,",",".");
		
		if(strlen($array_est_preguntes_temp[$i]["bb3_p2_2"])>0 && strlen($array_est_preguntes_temp[$i]["bb3_p2_3"])>0 && strlen($array_est_preguntes_temp[$i]["bb3_p2_4"])>0) $cont_bb3_p2++;
		
		
		${"bb3_p9_" . $array_est_preguntes_temp[$i]["id_est"]} = ($array_est_preguntes_temp[$i]["bb3_p9_1"] + $array_est_preguntes_temp[$i]["bb3_p9_2"] + $array_est_preguntes_temp[$i]["bb3_p9_3"] + $array_est_preguntes_temp[$i]["bb3_p9_4"] + $array_est_preguntes_temp[$i]["bb3_p9_5"] + $array_est_preguntes_temp[$i]["bb3_p9_6"] + $array_est_preguntes_temp[$i]["bb3_p9_7"]);
		
		if(strlen($array_est_preguntes_temp[$i]["bb3_p9_1"])>0 && strlen($array_est_preguntes_temp[$i]["bb3_p9_2"])>0 && strlen($array_est_preguntes_temp[$i]["bb3_p9_3"])>0 && strlen($array_est_preguntes_temp[$i]["bb3_p9_4"])>0 && strlen($array_est_preguntes_temp[$i]["bb3_p9_5"])>0 && strlen($array_est_preguntes_temp[$i]["bb3_p9_6"])>0 && strlen($array_est_preguntes_temp[$i]["bb3_p9_7"])>0) $cont_bb3_p9++;
		
	}

	$temp_bb2_p1_aux = $temp_bb2_p1_aux/count($array_est_preguntes_temp);
	$temp_bb2_p1_num = ($temp_bb2_p1_aux<1 ? 1 : ($temp_bb2_p1_aux>=1 && $temp_bb2_p1_aux<2 ? 2 : ($temp_bb2_p1_aux>=2 && $temp_bb2_p1_aux<4 ? 3 : ($temp_bb2_p1_aux>=4 && $temp_bb2_p1_aux<5 ? 4 : 5))));
	$temp_bb2_p1 = ($temp_bb2_p1_aux<1 ? "Muy baja" : ($temp_bb2_p1_aux>=1 && $temp_bb2_p1_aux<2 ? "Baja" : ($temp_bb2_p1_aux>=2 && $temp_bb2_p1_aux<4 ? "Media" : ($temp_bb2_p1_aux>=4 && $temp_bb2_p1_aux<5 ? "Alta" : "Muy alta"))));
	if ($idioma=="ca")
		$temp_bb2_p1 = ($temp_bb2_p1_aux<1 ? "Molt baixa" : ($temp_bb2_p1_aux>=1 && $temp_bb2_p1_aux<2 ? "Baixa" : ($temp_bb2_p1_aux>=2 && $temp_bb2_p1_aux<4 ? "Mitjana" : ($temp_bb2_p1_aux>=4 && $temp_bb2_p1_aux<5 ? "Alta" : "Molt alta"))));

	$temp_bb2_p1_aux2 = ($temp_bb2_p1_aux<1 ? 1 : ($temp_bb2_p1_aux>=1 && $temp_bb2_p1_aux<2 ? 2 : ($temp_bb2_p1_aux>=2 && $temp_bb2_p1_aux<4 ? 3 : ($temp_bb2_p1_aux>=4 && $temp_bb2_p1_aux<5 ? 4 : 5))));
	$temp_bb2_p1_fletxa = ($bb2_p1_num > $temp_bb2_p1_num ? $fletxa_pos : ($bb2_p1_num < $temp_bb2_p1_num ? $fletxa_neg : $fletxa_igual));

	$temp_bb2_p2 = number_format($form_template["bb2_p2_1"],1,',','.');
	$temp_bb2_p2_fletxa = ($dades_ind["IP12"] > $dades_ind_template["IP12"] ? $fletxa_pos : ($dades_ind["IP12"] < $dades_ind_template["IP12"] ? $fletxa_neg : $fletxa_igual));


	$temp_bb2_p3_aux = $temp_bb2_p3_aux/count($array_est_preguntes_temp);

	$temp_bb2_p3 = ($temp_bb2_p3_aux>=6.5 ? "A" : ($temp_bb2_p3_aux<6.5 && $temp_bb2_p3_aux>=5.5 ? "B" :
											($temp_bb2_p3_aux<5.5 && $temp_bb2_p3_aux>=4.5 ? "C" :
											($temp_bb2_p3_aux<4.5 && $temp_bb2_p3_aux>=3.5 ? "D" : 
											($temp_bb2_p3_aux<3.5 && $temp_bb2_p3_aux>=2.5 ? "E" :
											($temp_bb2_p3_aux<2.5 && $temp_bb2_p3_aux>=1.5 ? "F" : 
											($temp_bb2_p3_aux<1.5 && $temp_bb2_p3_aux>=1 ? "G" : "NS/NC")))))));

	$temp_bb2_p3_aux2 = ($temp_bb2_p3_aux>=6.5 ? 7 : ($temp_bb2_p3_aux<6.5 && $temp_bb2_p3_aux>=5.5 ? 6 :
											($temp_bb2_p3_aux<5.5 && $temp_bb2_p3_aux>=4.5 ? 5 :
											($temp_bb2_p3_aux<4.5 && $temp_bb2_p3_aux>=3.5 ? 4 : 
											($temp_bb2_p3_aux<3.5 && $temp_bb2_p3_aux>=2.5 ? 3 :
											($temp_bb2_p3_aux<2.5 && $temp_bb2_p3_aux>=1.5 ? 2 : 
											($temp_bb2_p3_aux<1.5 && $temp_bb2_p3_aux>=1 ? 1 : 0)))))));
	if ($temp_bb2_p3_nsnc/count($array_est_preguntes_temp)>=0.75) { 
		$temp_bb2_p3 = "NS/NC";
		$temp_bb2_p3_aux2 = 0;
	}

	$temp_bb2_p3_fletxa = ($bb2_p3_aux2 > $temp_bb2_p3_aux2 ? $fletxa_pos : ($bb2_p3_aux2 < $temp_bb2_p3_aux2 ? $fletxa_neg : $fletxa_igual));

	$temp_bb2_p4 = number_format($form_template["bb2_p4_1"],1,',','.');
	$temp_bb2_p4_fletxa = ($dades_ind["IP14"] > $dades_ind_template["IP14"] ? $fletxa_pos : ($dades_ind["IP14"] < $dades_ind_template["IP14"] ? $fletxa_neg : $fletxa_igual));

	$temp_bb2_p5 = number_format($form_template["bb2_p5_1"]+$form_template["bb2_p5_3"],1,',','.');
	$temp_bb2_p5_fletxa = ($dades_ind["IP15"] > $dades_ind_template["IP15"] ? $fletxa_pos : ($dades_ind["IP15"] < $dades_ind_template["IP15"] ? $fletxa_neg : $fletxa_igual));

	$temp_bb2_p6 = number_format($temp_bb2_p6_aux/count($array_est_preguntes),1,',','.');
	$temp_bb2_p6_fletxa = ($dades_ind["IP16"] > $dades_ind_template["IP16"] ? $fletxa_pos : ($dades_ind["IP16"] < $dades_ind_template["IP16"] ? $fletxa_neg : $fletxa_igual));

	$temp_bb2_p7_aux = ($form_template["bb2_p7_5"]+$form_template["bb2_p7_6"])/2;
	$temp_bb2_p7_num = ($temp_bb2_p7_aux>=2.5 ? 3 : 
	($temp_bb2_p7_aux<2.5 && $temp_bb2_p7_aux>=1.5 ? 2 : 1));

	$temp_bb2_p7 = ($temp_bb2_p7_aux>=2.5 ? "Alta" : 
			($temp_bb2_p7_aux<2.5 && $temp_bb2_p7_aux>=1.5 ? "Media" : "Baja"));
	if ($idioma=="ca")
		$temp_bb2_p7 = ($temp_bb2_p7_aux>=2.5 ? "Alta" : 
			($temp_bb2_p7_aux<2.5 && $temp_bb2_p7_aux>=1.5 ? "Mitjana" : "Baixa"));

	$temp_bb2_p7_fletxa = ($bb2_p7_num > $temp_bb2_p7_num ? $fletxa_pos : ($bb2_p7_num < $temp_bb2_p7_num ? $fletxa_neg : $fletxa_igual));

	$temp_bb2_p8 = number_format(($form_template["bb2_p8_1"] + $form_template["bb2_p8_2"] + $form_template["bb2_p8_3"] + $form_template["bb2_p8_4"])/4,1,',','.');
	$temp_bb2_p8_fletxa = ($dades_ind["IP19"] > $dades_ind_template["IP19"] ? $fletxa_pos : ($dades_ind["IP19"] < $dades_ind_template["IP19"] ? $fletxa_neg : $fletxa_igual));

	$temp_bb2_p9_aux = ($form_template["bb2_p9_1"] + $form_template["bb2_p9_2"] + $form_template["bb2_p9_3"])/3;
	$temp_bb2_p9_num = ($temp_bb2_p9_aux>=2.5 ? 3 : 
			($temp_bb2_p9_aux<2.5 && $temp_bb2_p9_aux>=1.5 ? 2 : 1));
	$temp_bb2_p9 = ($temp_bb2_p9_aux>=2.5 ? "Alto" : 
			($temp_bb2_p9_aux<2.5 && $temp_bb2_p9_aux>=1.5 ? "Medio" : "Bajo"));
	if ($idioma=="ca")
		$temp_bb2_p9 = ($temp_bb2_p9_aux>=2.5 ? "Alt" : 
			($temp_bb2_p9_aux<2.5 && $temp_bb2_p9_aux>=1.5 ? "Mitjà" : "Baix"));

	$temp_bb2_p9_fletxa = ($bb2_p9_num > $temp_bb2_p9_num ? $fletxa_pos : ($bb2_p9_num < $temp_bb2_p9_num ? $fletxa_neg : $fletxa_igual));

	$temp_bb2_p10 = number_format($temp_bb2_p10_aux1/$temp_bb2_p10_aux2*100,1,',','.');
	$temp_bb2_p10_fletxa = (floatval($bb2_p10) > floatval($temp_bb2_p10) ? $fletxa_pos : (floatval($bb2_p10) < floatval($temp_bb2_p10) ? $fletxa_neg : $fletxa_igual));

	//echo $temp_bb2_p11_aux . "//" . $perns;
	$temp_bb2_p11 = number_format($temp_bb2_p11_aux/$perns_template,1,',','.');
	$temp_bb2_p11_fletxa = ($dades_ind["IP22"] < $dades_ind_template["IP22"] ? $fletxa_pos2 : ($dades_ind["IP22"] > $dades_ind_template["IP22"] ? $fletxa_neg2 : $fletxa_igual));

	$temp_bb2_p12 = number_format($temp_bb2_p12_aux/count($array_est_preguntes),1,',','.');
	$temp_bb2_p12_fletxa = ($dades_ind["IP18_2022"] > $dades_ind_template["IP18_2022"] ? $fletxa_pos : ($dades_ind["IP18_2022"] < $dades_ind_template["IP18_2022"] ? $fletxa_neg : $fletxa_igual));


	/******* BB3 ***************/
	$temp_bb3_p1 = ($form_template["bb3_p1_1"] + $form_template["bb3_p1_2"] + $form_template["bb3_p1_3"] + $form_template["bb3_p1_4"]);
	$temp_bb3_p1_fletxa = ($dades_ind["IP23"] > $dades_ind_template["IP23"] ? $fletxa_pos : ($dades_ind["IP23"] < $dades_ind_template["IP23"] ? $fletxa_neg : $fletxa_igual));

	$temp_bb3_p2 = number_format(($form_template["bb3_p2_1"] + $form_template["bb3_p2_2"] + $form_template["bb3_p2_3"] + $form_template["bb3_p2_4"])/4,1,",",".");
	$temp_bb3_p2_fletxa = ($dades_ind["IP24"] > $dades_ind_template["IP24"] ? $fletxa_pos : ($dades_ind["IP24"] < $dades_ind_template["IP24"] ? $fletxa_neg : $fletxa_igual));

	$temp_bb3_p3_num = ($form_template["bb3_p3_3"] ? 3 : ($form_template["bb3_p3_1"] || $form_template["bb3_p3_2"] ? 2 : 1));
	$temp_bb3_p3 = ($form_template["bb3_p3_3"] ? "Alto" : ($form_template["bb3_p3_1"] || $form_template["bb3_p3_2"] ? "Medio" : "Bajo"));
	if ($idioma=="ca")
		$temp_bb3_p3 = ($form_template["bb3_p3_3"] ? "Alt" : ($form_template["bb3_p3_1"] || $form_template["bb3_p3_2"] ? "Mitjà" : "Baix"));

	$temp_bb3_p3_fletxa = ($bb3_p3_num > $temp_bb3_p3_num ? $fletxa_pos : ($bb3_p3_num < $temp_bb3_p3_num ? $fletxa_neg : $fletxa_igual));

	$temp_bb3_p4 = ($form_template["bb3_p4_1"] + $form_template["bb3_p4_2"]);
	$temp_bb3_p4_fletxa = ($dades_ind["IP26"] > $dades_ind_template["IP26"] ? $fletxa_pos : ($dades_ind["IP26"] < $dades_ind_template["IP26"] ? $fletxa_neg : $fletxa_igual));

	$temp_bb3_p5 = number_format($form_template["bb3_p5_1"],1,",",".");
	$temp_bb3_p5_fletxa = ($dades_ind["IP27"] > $dades_ind_template["IP27"] ? $fletxa_pos : ($dades_ind["IP27"] < $dades_ind_template["IP27"] ? $fletxa_neg : $fletxa_igual));

	$temp_bb3_p6_num = ($form_template["bb3_p6_1"]==4 ? 3 : ($form_template["bb3_p6_1"]==3 ? 2 : 1));
	$temp_bb3_p6 = ($form_template["bb3_p6_1"]==4 ? "Alta" : ($form_template["bb3_p6_1"]==3 ? "Media" : "Baja"));
	if ($idioma=="ca")
		$temp_bb3_p6 = ($form_template["bb3_p6_1"]==4 ? "Alt" : ($form_template["bb3_p6_1"]==3 ? "Mitjà" : "Baix"));
	$temp_bb3_p6_fletxa = ($bb3_p6_num > $temp_bb3_p6_num ? $fletxa_pos : ($bb3_p6_num < $temp_bb3_p6_num ? $fletxa_neg : $fletxa_igual));

	$temp_bb3_p7 = ($form_template["bb3_p7_1"] + $form_template["bb3_p7_2"] + $form_template["bb3_p7_3"]);
	$temp_bb3_p7_fletxa = ($dades_ind["IP29"] > $dades_ind_template["IP29"] ? $fletxa_pos : ($dades_ind["IP29"] < $dades_ind_template["IP29"] ? $fletxa_neg : $fletxa_igual));

	$temp_bb3_p8 = ($form_template["bb3_p8_1"] + $form_template["bb3_p8_2"] + $form_template["bb3_p8_3"] + $form_template["bb3_p8_4"] + $form_template["bb3_p8_5"]);
	$temp_bb3_p8_fletxa = ($dades_ind["IP31"] > $dades_ind_template["IP31"] ? $fletxa_pos : ($dades_ind["IP31"] < $dades_ind_template["IP31"] ? $fletxa_neg : $fletxa_igual));

	$temp_bb3_p9 = ($form_template["bb3_p9_1"] + $form_template["bb3_p9_2"] + $form_template["bb3_p9_3"] + $form_template["bb3_p9_4"] + $form_template["bb3_p9_5"] + $form_template["bb3_p9_6"] + $form_template["bb3_p9_7"]);
	$temp_bb3_p9_fletxa = ($dades_ind["IP32"] > $dades_ind_template["IP32"] ? $fletxa_pos : ($dades_ind["IP32"] < $dades_ind_template["IP32"] ? $fletxa_neg : $fletxa_igual));

	$temp_bb3_p10_aux = $form_template["bb3_p10_1"] + $form_template["bb3_p10_2"] + $form_template["bb3_p10_3"];
	
	$temp_bb3_p10_num = ($temp_bb3_p10_aux>=2 ? 3 : ($temp_bb3_p10_aux==1 ? 2 : 1));
	$temp_bb3_p10 = ($temp_bb3_p10_aux>=2 ? "Alto" : ($temp_bb3_p10_aux==1 ? "Medio" : "Bajo"));
	if ($idioma=="ca")
		$temp_bb3_p10 = ($temp_bb3_p10_aux>=2 ? "Alt" : ($temp_bb3_p10_aux==1 ? "Mitjà" : "Baix"));

	$temp_bb3_p10_fletxa = ($bb3_p10_num > $temp_bb3_p10_num ? $fletxa_pos : ($bb3_p10_num < $temp_bb3_p10_num ? $fletxa_neg : $fletxa_igual));

	$temp_bb3_p11 = number_format(($form_template["bb3_p11_1"]/$perns_template)*10000,1,",",".");
	$temp_bb3_p11_fletxa = ($dades_ind["IP34"] > $dades_ind_template["IP34"] ? $fletxa_pos : ($dades_ind["IP34"] < $dades_ind_template["IP34"] ? $fletxa_neg : $fletxa_igual));
}

/************/


/*** LLISTAT DE PLANTILLES ***/

$query_usuari = mysqli_query($mysqli, "SELECT icirchot_usu_base.* FROM icirchot_usu_base 
										INNER JOIN icirchot_usus_joomla ON icirchot_usu_base.id_joomla = icirchot_usus_joomla.usu_base
										WHERE icirchot_usus_joomla.usu_secundari = ". $usu_joomla);



$query_plantilles = mysqli_query($mysqli, "SELECT id_form, template_title, is_base FROM icirchot_form_template WHERE tipus=1 AND template_title<>'' AND (is_base = '' OR is_base is null) AND template_title IS NOT NULL AND id_usuari =" . $usu_joomla);
$array_plantilles = array();
while ( $plantilla = mysqli_fetch_assoc($query_plantilles)) {
	$array_plantilles[] = $plantilla;
}


if (mysqli_num_rows($query_usuari)){
	$info_usuari = mysqli_fetch_assoc($query_usuari);

	$query_plantilla = mysqli_query($mysqli, "SELECT id_form, '<i>Benchmark</i> 2019' as template_title, is_base FROM icirchot_form_template WHERE tipus=1 AND template_title<>'' AND is_base = 2019  AND template_title IS NOT NULL AND id_usuari =" . $info_usuari["id_joomla"]);

	if (mysqli_num_rows($query_plantilla)>0) {
		$plantilla2019 = mysqli_fetch_assoc($query_plantilla);
		array_push($array_plantilles,$plantilla2019);
	}

	$query_plantilla2 = mysqli_query($mysqli, "SELECT id_form, '<i>Benchmark</i> 2022' as template_title, is_base FROM icirchot_form_template WHERE tipus=1 AND template_title<>'' AND is_base = 2022  AND template_title IS NOT NULL AND id_usuari =" . $info_usuari["id_joomla"]);

	if (mysqli_num_rows($query_plantilla2)>0) {
		$plantilla2022 = mysqli_fetch_assoc($query_plantilla2);
		array_push($array_plantilles,$plantilla2022);
	}
}

?>