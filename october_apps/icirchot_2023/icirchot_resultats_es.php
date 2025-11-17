<?php 
include_once('../../config_impulsa/config_recursos.php');
$id_form = $_GET["id_form"];
$bb = $_GET["bb"];
$usu_joomla = $_GET["usu_joomla"];
if(!isset($_SESSION)) session_start();
 if ($id_form=="") {
	 $darrer_form = mysqli_query($mysqli, "SELECT id_form FROM icirchot_form_usu WHERE id_usuari = " . $usu_joomla . " and formulari_tancat=1 ORDER  BY id_form DESC LIMIT 1");
	 $darrer_form2 = mysqli_fetch_assoc($darrer_form);
	 $id_form = $darrer_form2["id_form"];
 }
$mysqli->query("SET NAMES utf8");	


$query_general = mysqli_query($mysqli,"SELECT * FROM icirchot_res_base WHERE exercici = 2022");
$info_base = mysqli_fetch_assoc($query_general);

$query_millor_est = mysqli_query($mysqli,"SELECT max(iCIRCHOT) as max_icirchot, min(iCIRCHOT) as min_icirchot,
												max(BB1) as max_bb1, min(BB1) as min_bb1,
												max(BB2) as max_bb2, min(BB2) as min_bb2,
												max(BB3) as max_bb3, min(BB3) as min_bb3,
												max(V11) as max_v11, min(V11) as min_v11,
												max(V12) as max_v12, min(V12) as min_v12,
												max(V13) as max_v13, min(V13) as min_v13,
												max(V21) as max_v21, min(V21) as min_v21,
												max(V22) as max_v22, min(V22) as min_v22,
												max(V23) as max_v23, min(V23) as min_v23,
												max(V31) as max_v31, min(V31) as min_v31,
												max(V32) as max_v32, min(V32) as min_v32,
												max(V33) as max_v33, min(V33) as min_v33
										  FROM icirchot_ind_base WHERE exercici = 2022 AND tipus = 1 ORDER BY iCIRCHOT DESC");
$dades_millor_est = mysqli_fetch_assoc($query_millor_est);

$query_res = mysqli_query($mysqli,"SELECT ind.*, form.nom_companyia
								   FROM icirchot_ind_usu ind 
								   INNER JOIN icirchot_form_usu form
								   		ON ind.tipus = form.tipus
										AND ind.id_form = form.id_form
								   WHERE ind.tipus = 1 AND ind.id_form = " . $id_form);
$dades_gen = mysqli_fetch_assoc($query_res);

$query_est = mysqli_query($mysqli,"SELECT ind.*, hot.establiment
								   FROM icirchot_ind_usu ind 
								   INNER JOIN icirchot_hotels_usu hot 
								   		ON hot.id = ind.id_establiment
								   WHERE ind.tipus = 2 AND ind.id_form = " . $id_form . " ORDER BY iCIRCHOT desc");
$dades_est = array();
if (mysqli_num_rows($query_est)>0) {
	while ($row_hotel = mysqli_fetch_assoc($query_est)) {
		$dades_est[] = $row_hotel;
	}
}

$query_form_est = mysqli_query($mysqli,"SELECT id_form, sum(CASE WHEN bb1_p2_1 is null or bb1_p2_2 is null or bb1_p2_3 is null THEN 1 ELSE 0 END) as sum_bb1_p2,
											sum(case when bb2_p1_1 is null or bb2_p1_2 is null or bb2_p1_3 is null or bb2_p1_4 is null or bb2_p1_5 is null or bb2_p1_6 is null or bb2_p1_7 is null or bb2_p1_8 is null THEN 1 ELSE 0 END) as sum_bb2_p1,
											sum(CASE WHEN bb2_p3_1 is null THEN 1 ELSE 0 END) as sum_bb2_p3,
											sum(case when bb2_p6_1 is null or bb2_p6_2 is null or bb2_p6_3 is null then 1 else 0 end) as sum_bb2_p6,
											sum(case when bb2_p10_1 is null or bb2_p10_2 is null or bb2_p10_3 is null or bb2_p10_4 is null or bb2_p10_5 is null THEN 1 else 0 END) as sum_bb2_p10,
											sum(case when bb2_p11_1 is null THEN 1 ELSE 0 END) as sum_bb2_p11,
											sum(case when bb3_p2_2 is null or bb3_p2_3 is null or bb3_p2_4 is null THEN 1 ELSE 0 END) as sum_bb3_p2,
											sum(case when bb3_p9_1 is null or bb3_p9_2 is null or bb3_p9_3 is null or bb3_p9_4 is null or bb3_p9_5 is null or bb3_p9_6 is null or bb3_p9_7 is null THEN 1 ELSE 0 END) as sum_bb3_p9
										FROM `icirchot_form_usu` WHERE tipus = 2 AND id_form = " . $id_form);

$dades_desagregacio_est = mysqli_fetch_assoc($query_form_est);
$te_desagregacio = true;

if ($dades_desagregacio_est["sum_bb1_p2"] + $dades_desagregacio_est["sum_bb2_p1"] + $dades_desagregacio_est["sum_bb2_p3"] + $dades_desagregacio_est["sum_bb2_p6"] + $dades_desagregacio_est["sum_bb2_p10"] + $dades_desagregacio_est["sum_bb2_p11"] + $dades_desagregacio_est["sum_bb3_p2"] + $dades_desagregacio_est["sum_bb3_p9"]>0)
	$te_desagregacio = false;


/********** CONTROLS DISTÀNCIA A LA FRONTERA ***********/

$df_BB1 = ($dades_gen["BB1"]-$dades_millor_est["min_bb1"])/($dades_millor_est["max_bb1"]-$dades_millor_est["min_bb1"])*100;
$df_BB1 = number_format(($df_BB1>100 ? "100,0" : ($df_BB1<0 ? "0,0" : $df_BB1)),1,",",".");

$df_BB2 = ($dades_gen["BB2"]-$dades_millor_est["min_bb2"])/($dades_millor_est["max_bb2"]-$dades_millor_est["min_bb2"])*100;
$df_BB2 = number_format(($df_BB2>100 ? "100,0" : ($df_BB2<0 ? "0,0" : $df_BB2)),1,",",".");

$df_BB3 = ($dades_gen["BB3"]-$dades_millor_est["min_bb3"])/($dades_millor_est["max_bb3"]-$dades_millor_est["min_bb3"])*100;
$df_BB3 = number_format(($df_BB3>100 ? "100,0" : ($df_BB3<0 ? "0,0" : $df_BB3)),1,",",".");

$df_V11 = ($dades_gen["V11"]-$dades_millor_est["min_v11"])/($dades_millor_est["max_v11"]-$dades_millor_est["min_v11"])*100;
$df_V11 = number_format(($df_V11>100 ? "100,0" : ($df_V11<0 ? "0,0" : $df_V11)),1,",",".");

$df_V12 = ($dades_gen["V12"]-$dades_millor_est["min_v12"])/($dades_millor_est["max_v12"]-$dades_millor_est["min_v12"])*100;
$df_V12 = number_format(($df_V12>100 ? "100,0" : ($df_V12<0 ? "0,0" : $df_V12)),1,",",".");

$df_V13 = ($dades_gen["V13"]-$dades_millor_est["min_v13"])/($dades_millor_est["max_v13"]-$dades_millor_est["min_v13"])*100;
$df_V13 = number_format(($df_V13>100 ? "100,0" : ($df_V13<0 ? "0,0" : $df_V13)),1,",",".");

$df_V21 = ($dades_gen["V21"]-$dades_millor_est["min_v21"])/($dades_millor_est["max_v21"]-$dades_millor_est["min_v21"])*100;
$df_V21 = number_format(($df_V21>100 ? "100,0" : ($df_V21<0 ? "0,0" : $df_V21)),1,",",".");

$df_V22 = ($dades_gen["V22"]-$dades_millor_est["min_v22"])/($dades_millor_est["max_v22"]-$dades_millor_est["min_v22"])*100;
$df_V22 = number_format(($df_V22>100 ? "100,0" : ($df_V22<0 ? "0,0" : $df_V22)),1,",",".");

$df_V23 = ($dades_gen["V23"]-$dades_millor_est["min_v23"])/($dades_millor_est["max_v23"]-$dades_millor_est["min_v23"])*100;
$df_V23 = number_format(($df_V23>100 ? "100,0" : ($df_V23<0 ? "0,0" : $df_V23)),1,",",".");

$df_V31 = ($dades_gen["V31"]-$dades_millor_est["min_v31"])/($dades_millor_est["max_v31"]-$dades_millor_est["min_v31"])*100;
$df_V31 = number_format(($df_V31>100 ? "100,0" : ($df_V31<0 ? "0,0" : $df_V31)),1,",",".");

$df_V32 = ($dades_gen["V32"]-$dades_millor_est["min_v32"])/($dades_millor_est["max_v32"]-$dades_millor_est["min_v32"])*100;
$df_V32 = number_format(($df_V32>100 ? "100,0" : ($df_V32<0 ? "0,0" : $df_V32)),1,",",".");

$df_V33 = ($dades_gen["V33"]-$dades_millor_est["min_v33"])/($dades_millor_est["max_v33"]-$dades_millor_est["min_v33"])*100;
$df_V33 = number_format(($df_V33>100 ? "100,0" : ($df_V33<0 ? "0,0" : $df_V33)),1,",",".");
?>


<!doctype html>
<html><head>
<meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<link rel="stylesheet" href="css/kube.css<?php echo '?'.mt_rand(); ?>" />
	<link rel="stylesheet" href="css/style.css<?php echo '?'.mt_rand(); ?>" />
	<link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" />
	
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css">
	   
    <link rel='stylesheet prefetch' href='//cdnjs.cloudflare.com/ajax/libs/font-awesome/4.6.3/css/font-awesome.min.css'>
    <script src="//ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="//code.jquery.com/ui/1.11.0/jquery-ui.js"></script>
	<script type="text/javascript" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
	<script type="text/javascript" src="https://cdn.datatables.net/1.10.19/js/dataTables.bootstrap.min.js"></script>
    <link rel="stylesheet" href="//ajax.googleapis.com/ajax/libs/jqueryui/1.8.16/themes/base/jquery-ui.css">
	<link rel="stylesheet" href="css/buttons.css?<?php echo '?'.mt_rand(); ?>" />
	<link rel="stylesheet" href="css/resultats.css?<?php echo '?'.mt_rand(); ?>" />
	<script src="js/basics.js?<?php echo '?'.mt_rand(); ?>"></script>
	<script src="js/pagination.js?<?php echo '?'.mt_rand(); ?>"></script>
	
	<title>i|CIRCHOT · Resultados</title>
	<script type="text/javascript">
		$(document).ready(function(){		
			<?php if ($dades_gen["V11"]==0) { ?>
			$("#V11_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V11_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V11_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V11_3").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V11_2").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V11_11").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V11_12").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V11_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V11"]<10) { ?>
			$("#V11_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V11_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V11_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V11_3").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V11_2").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V11_12").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V11_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V11"]<20) { ?>
			$("#V11_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V11_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V11_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V11_3").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V11_2").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V11_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V11"]<40) { ?>
			$("#V11_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V11_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V11_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V11_3").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V11_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V11"]<60) { ?>
			$("#V11_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V11_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V11_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V11_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V11"]<80) { ?>
			$("#V11_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V11_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V11_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V11"]<100) { ?>
			$("#V11_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V11_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php } ?>
			
			
			

			<?php if ($dades_gen["V12"]==0) { ?>
			$("#V12_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V12_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V12_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V12_3").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V12_2").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V12_11").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V12_12").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V12_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V12"]<10) { ?>
			$("#V12_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V12_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V12_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V12_3").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V12_2").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V12_12").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V12_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V12"]<20) { ?>
			$("#V12_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V12_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V12_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V12_3").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V12_2").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V12_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V12"]<40) { ?>
			$("#V12_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V12_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V12_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V12_3").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V12_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V12"]<60) { ?>
			$("#V12_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V12_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V12_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V12_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V12"]<80) { ?>
			$("#V12_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V12_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V12_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V12"]<100) { ?>
			$("#V12_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V12_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php } ?>

			<?php if ($dades_gen["V13"]==0) { ?>
			$("#V13_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V13_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V13_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V13_3").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V13_2").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V13_11").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V13_12").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V13_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V13"]<10) { ?>
			$("#V13_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V13_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V13_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V13_3").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V13_2").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V13_12").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V13_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V13"]<20) { ?>
			$("#V13_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V13_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V13_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V13_3").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V13_2").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V13_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V13"]<40) { ?>
			$("#V13_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V13_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V13_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V13_3").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V13_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V13"]<60) { ?>
			$("#V13_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V13_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V13_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V13_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V13"]<80) { ?>
			$("#V13_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V13_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V13_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V13"]<100) { ?>
			$("#V13_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V13_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php } ?>
			


			<?php if ($dades_gen["V21"]==0) { ?>
			$("#V21_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V21_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V21_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V21_3").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V21_2").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V21_11").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V21_12").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V21_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V21"]<10) { ?>
			$("#V21_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V21_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V21_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V21_3").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V21_2").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V21_12").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V21_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V21"]<20) { ?>
			$("#V21_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V21_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V21_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V21_3").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V21_2").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V21_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V21"]<40) { ?>
			$("#V21_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V21_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V21_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V21_3").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V21_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V21"]<60) { ?>
			$("#V21_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V21_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V21_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V21_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V21"]<80) { ?>
			$("#V21_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V21_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V21_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V21"]<100) { ?>
			$("#V21_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V21_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php } ?>
			
			
			

			<?php if ($dades_gen["V22"]==0) { ?>
			$("#V22_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V22_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V22_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V22_3").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V22_2").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V22_11").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V22_12").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V22_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V22"]<10) { ?>
			$("#V22_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V22_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V22_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V22_3").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V22_2").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V22_12").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V22_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V22"]<20) { ?>
			$("#V22_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V22_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V22_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V22_3").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V22_2").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V22_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V22"]<40) { ?>
			$("#V22_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V22_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V22_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V22_3").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V22_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V22"]<60) { ?>
			$("#V22_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V22_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V22_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V22_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V22"]<80) { ?>
			$("#V22_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V22_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V22_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V22"]<100) { ?>
			$("#V22_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V22_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php } ?>

			<?php if ($dades_gen["V23"]==0) { ?>
			$("#V23_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V23_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V23_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V23_3").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V23_2").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V23_11").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V23_12").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V23_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V23"]<10) { ?>
			$("#V23_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V23_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V23_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V23_3").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V23_2").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V23_12").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V23_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V23"]<20) { ?>
			$("#V23_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V23_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V23_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V23_3").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V23_2").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V23_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V23"]<40) { ?>
			$("#V23_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V23_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V23_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V23_3").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V23_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V23"]<60) { ?>
			$("#V23_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V23_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V23_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V23_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V23"]<80) { ?>
			$("#V23_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V23_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V23_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V23"]<100) { ?>
			$("#V23_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V23_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php } ?>
			


			<?php if ($dades_gen["V31"]==0) { ?>
			$("#V31_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V31_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V31_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V31_3").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V31_2").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V31_11").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V31_12").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V31_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V31"]<10) { ?>
			$("#V31_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V31_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V31_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V31_3").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V31_2").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V31_12").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V31_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V31"]<20) { ?>
			$("#V31_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V31_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V31_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V31_3").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V31_2").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V31_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V31"]<40) { ?>
			$("#V31_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V31_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V31_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V31_3").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V31_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V31"]<60) { ?>
			$("#V31_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V31_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V31_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V31_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V31"]<80) { ?>
			$("#V31_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V31_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V31_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V31"]<100) { ?>
			$("#V31_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V31_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php } ?>
			
			
			

			<?php if ($dades_gen["V32"]==0) { ?>
			$("#V32_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V32_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V32_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V32_3").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V32_2").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V32_11").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V32_12").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V32_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V32"]<10) { ?>
			$("#V32_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V32_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V32_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V32_3").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V32_2").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V32_12").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V32_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V32"]<20) { ?>
			$("#V32_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V32_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V32_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V32_3").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V32_2").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V32_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V32"]<40) { ?>
			$("#V32_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V32_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V32_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V32_3").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V32_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V32"]<60) { ?>
			$("#V32_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V32_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V32_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V32_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V32"]<80) { ?>
			$("#V32_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V32_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V32_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V32"]<100) { ?>
			$("#V32_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V32_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php } ?>

			<?php if ($dades_gen["V33"]==0) { ?>
			$("#V33_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V33_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V33_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V33_3").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V33_2").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V33_11").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V33_12").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V33_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V33"]<10) { ?>
			$("#V33_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V33_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V33_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V33_3").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V33_2").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V33_12").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V33_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V33"]<20) { ?>
			$("#V33_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V33_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V33_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V33_3").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V33_2").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V33_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V33"]<40) { ?>
			$("#V33_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V33_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V33_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V33_3").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V33_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V33"]<60) { ?>
			$("#V33_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V33_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V33_4").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V33_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V33"]<80) { ?>
			$("#V33_51").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V33_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V33_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php }elseif ($dades_gen["V33"]<100) { ?>
			$("#V33_52").removeClass('cls-3').addClass('cls-3_apagat');
			$("#V33_fi").removeClass('cls-15').addClass('cls-15_apagat');
			<?php } ?>
			
			
			<?php if ($dades_gen["BB1"]==0) { ?>
			$("#BB1_51").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB1_52").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB1_4").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB1_3").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB1_2").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB1_11").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB1_12").removeClass('cls-16').addClass('cls-16_apagat');
			<?php }elseif ($dades_gen["BB1"]<10) { ?>
			$("#BB1_51").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB1_52").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB1_4").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB1_3").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB1_2").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB1_12").removeClass('cls-16').addClass('cls-16_apagat');
			<?php }elseif ($dades_gen["BB1"]<20) { ?>
			$("#BB1_51").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB1_52").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB1_4").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB1_3").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB1_2").removeClass('cls-16').addClass('cls-16_apagat');
			<?php }elseif ($dades_gen["BB1"]<40) { ?>
			$("#BB1_51").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB1_52").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB1_4").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB1_3").removeClass('cls-16').addClass('cls-16_apagat');
			<?php }elseif ($dades_gen["BB1"]<60) { ?>
			$("#BB1_51").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB1_52").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB1_4").removeClass('cls-16').addClass('cls-16_apagat');
			<?php }elseif ($dades_gen["BB1"]<80) { ?>
			$("#BB1_51").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB1_52").removeClass('cls-16').addClass('cls-16_apagat');
			<?php }elseif ($dades_gen["BB1"]<100) { ?>
			$("#BB1_52").removeClass('cls-16').addClass('cls-16_apagat');
			<?php } ?>
			<?php if ($dades_gen["BB2"]==0) { ?>
			$("#BB2_51").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB2_52").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB2_4").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB2_3").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB2_2").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB2_11").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB2_12").removeClass('cls-16').addClass('cls-16_apagat');
			<?php }elseif ($dades_gen["BB2"]<10) { ?>
			$("#BB2_51").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB2_52").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB2_4").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB2_3").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB2_2").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB2_12").removeClass('cls-16').addClass('cls-16_apagat');
			<?php }elseif ($dades_gen["BB2"]<20) { ?>
			$("#BB2_51").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB2_52").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB2_4").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB2_3").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB2_2").removeClass('cls-16').addClass('cls-16_apagat');
			<?php }elseif ($dades_gen["BB2"]<40) { ?>
			$("#BB2_51").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB2_52").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB2_4").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB2_3").removeClass('cls-16').addClass('cls-16_apagat');
			<?php }elseif ($dades_gen["BB2"]<60) { ?>
			$("#BB2_51").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB2_52").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB2_4").removeClass('cls-16').addClass('cls-16_apagat');
			<?php }elseif ($dades_gen["BB2"]<80) { ?>
			$("#BB2_51").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB2_52").removeClass('cls-16').addClass('cls-16_apagat');
			<?php }elseif ($dades_gen["BB2"]<100) { ?>
			$("#BB2_52").removeClass('cls-16').addClass('cls-16_apagat');
			<?php } ?>
			<?php if ($dades_gen["BB3"]==0) { ?>
			$("#BB3_51").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB3_52").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB3_4").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB3_3").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB3_2").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB3_11").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB3_12").removeClass('cls-16').addClass('cls-16_apagat');
			<?php }elseif ($dades_gen["BB3"]<10) { ?>
			$("#BB3_51").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB3_52").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB3_4").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB3_3").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB3_2").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB3_12").removeClass('cls-16').addClass('cls-16_apagat');
			<?php }elseif ($dades_gen["BB3"]<20) { ?>
			$("#BB3_51").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB3_52").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB3_4").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB3_3").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB3_2").removeClass('cls-16').addClass('cls-16_apagat');
			<?php }elseif ($dades_gen["BB3"]<40) { ?>
			$("#BB3_51").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB3_52").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB3_4").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB3_3").removeClass('cls-16').addClass('cls-16_apagat');
			<?php }elseif ($dades_gen["BB3"]<60) { ?>
			$("#BB3_51").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB3_52").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB3_4").removeClass('cls-16').addClass('cls-16_apagat');
			<?php }elseif ($dades_gen["BB3"]<80) { ?>
			$("#BB3_51").removeClass('cls-16').addClass('cls-16_apagat');
			$("#BB3_52").removeClass('cls-16').addClass('cls-16_apagat');
			<?php }elseif ($dades_gen["BB3"]<100) { ?>
			$("#BB3_52").removeClass('cls-16').addClass('cls-16_apagat');
			<?php } ?>
			
				<?php if ($bb==1){ ?>
				 // Holds the product ID of the clicked element
				  $('#desagregacio_est_gen').hide();
				  $('#boto_est_gen').css('background-color',"#ffa101");
				  $('#boto_est_gen').prop('title','Abrir detalle por establecimiento');
				  $("#div_bb1").show();
				  $("#div_bb2").hide();
				  $("#div_bb3").hide();
				  $(".BB1").each(function(index) {
						$(this).removeClass('gris_fort_apagat').removeClass('gris_fluix_apagat').removeClass('taronja_fort_apagat').removeClass('taronja_fluix_apagat').removeClass('gris_fort_apagat_fi').removeClass('gris_fluix_apagat_fi');
					});
				  $(".BB2").each(function(index) {

						if ($(this).hasClass('cls-3')) {
							$(this).addClass('gris_fort_apagat');
						}

						if ($(this).hasClass('cls-3_apagat')) {
							$(this).addClass('gris_fluix_apagat');
						}

						if ($(this).hasClass('cls-15')) {
							$(this).addClass('gris_fort_apagat_fi');
						}

						if ($(this).hasClass('cls-15_apagat')) {
							$(this).addClass('gris_fluix_apagat_fi');
						}

						if ($(this).hasClass('cls-14') || $(this).hasClass('cls-16')) {
							$(this).addClass('taronja_fort_apagat');
						}

						if ($(this).hasClass('cls-16_apagat')) {
							$(this).addClass('taronja_fluix_apagat');
						}
					});
				  $(".BB3").each(function(index) {

						if ($(this).hasClass('cls-3')) {
							$(this).addClass('gris_fort_apagat');
						}

						if ($(this).hasClass('cls-3_apagat')) {
							$(this).addClass('gris_fluix_apagat');
						}

						if ($(this).hasClass('cls-15')) {
							$(this).addClass('gris_fort_apagat_fi');
						}

						if ($(this).hasClass('cls-15_apagat')) {
							$(this).addClass('gris_fluix_apagat_fi');
						}

						if ($(this).hasClass('cls-14') || $(this).hasClass('cls-16')) {
							$(this).addClass('taronja_fort_apagat');
						}

						if ($(this).hasClass('cls-16_apagat')) {
							$(this).addClass('taronja_fluix_apagat');
						}
					});
				<?php }elseif ($bb==2){ ?>
				 $('#desagregacio_est_gen').hide();
				  $('#boto_est_gen').css('background-color',"#ffa101");
				  $('#boto_est_gen').prop('title','Abrir detalle por establecimiento');
				  $("#div_bb1").hide();
				  $("#div_bb2").show();
				  $("#div_bb3").hide();
				  $(".BB2").each(function(index) {
						$(this).removeClass('gris_fort_apagat').removeClass('gris_fluix_apagat').removeClass('taronja_fort_apagat').removeClass('taronja_fluix_apagat').removeClass('gris_fort_apagat_fi').removeClass('gris_fluix_apagat_fi');
					});
				  $(".BB1").each(function(index) {

						if ($(this).hasClass('cls-3')) {
							$(this).addClass('gris_fort_apagat');
						}

						if ($(this).hasClass('cls-3_apagat')) {
							$(this).addClass('gris_fluix_apagat');
						}

						if ($(this).hasClass('cls-15')) {
							$(this).addClass('gris_fort_apagat_fi');
						}

						if ($(this).hasClass('cls-15_apagat')) {
							$(this).addClass('gris_fluix_apagat_fi');
						}

						if ($(this).hasClass('cls-14') || $(this).hasClass('cls-16')) {
							$(this).addClass('taronja_fort_apagat');
						}

						if ($(this).hasClass('cls-16_apagat')) {
							$(this).addClass('taronja_fluix_apagat');
						}
					});
				  $(".BB3").each(function(index) {

						if ($(this).hasClass('cls-3')) {
							$(this).addClass('gris_fort_apagat');
						}

						if ($(this).hasClass('cls-3_apagat')) {
							$(this).addClass('gris_fluix_apagat');
						}

						if ($(this).hasClass('cls-15')) {
							$(this).addClass('gris_fort_apagat_fi');
						}

						if ($(this).hasClass('cls-15_apagat')) {
							$(this).addClass('gris_fluix_apagat_fi');
						}

						if ($(this).hasClass('cls-14') || $(this).hasClass('cls-16')) {
							$(this).addClass('taronja_fort_apagat');
						}

						if ($(this).hasClass('cls-16_apagat')) {
							$(this).addClass('taronja_fluix_apagat');
						}
					});
				<?php  }elseif($bb==3){ ?>
					 // Holds the product ID of the clicked element
					  $('#desagregacio_est_gen').hide();
					  $('#boto_est_gen').css('background-color',"#ffa101");
					  $('#boto_est_gen').prop('title','Abrir detalle por establecimiento');
					  $("#div_bb1").hide();
					  $("#div_bb2").hide();
					  $("#div_bb3").show();
					  $(".BB3").each(function(index) {
							$(this).removeClass('gris_fort_apagat').removeClass('gris_fluix_apagat').removeClass('taronja_fort_apagat').removeClass('taronja_fluix_apagat').removeClass('gris_fort_apagat_fi').removeClass('gris_fluix_apagat_fi');
						});
					  $(".BB2").each(function(index) {

							if ($(this).hasClass('cls-3')) {
								$(this).addClass('gris_fort_apagat');
							}

							if ($(this).hasClass('cls-3_apagat')) {
								$(this).addClass('gris_fluix_apagat');
							}

							if ($(this).hasClass('cls-15')) {
								$(this).addClass('gris_fort_apagat_fi');
							}

							if ($(this).hasClass('cls-15_apagat')) {
								$(this).addClass('gris_fluix_apagat_fi');
							}

							if ($(this).hasClass('cls-14') || $(this).hasClass('cls-16')) {
								$(this).addClass('taronja_fort_apagat');
							}

							if ($(this).hasClass('cls-16_apagat')) {
								$(this).addClass('taronja_fluix_apagat');
							}
						});
					  $(".BB1").each(function(index) {

							if ($(this).hasClass('cls-3')) {
								$(this).addClass('gris_fort_apagat');
							}

							if ($(this).hasClass('cls-3_apagat')) {
								$(this).addClass('gris_fluix_apagat');
							}

							if ($(this).hasClass('cls-15')) {
								$(this).addClass('gris_fort_apagat_fi');
							}

							if ($(this).hasClass('cls-15_apagat')) {
								$(this).addClass('gris_fluix_apagat_fi');
							}

							if ($(this).hasClass('cls-14') || $(this).hasClass('cls-16')) {
								$(this).addClass('taronja_fort_apagat');
							}

							if ($(this).hasClass('cls-16_apagat')) {
								$(this).addClass('taronja_fluix_apagat');
							}
						});
				<?php } ?>
			
			$(".BB1").click(function(){
			  // Holds the product ID of the clicked element
			  $('#desagregacio_est_gen').hide();
			  $('#boto_est_gen').css('background-color',"#ffa101");
			  $('#boto_est_gen').prop('title','Abrir detalle por establecimiento');
			  $("#div_bb1").show();
			  $("#div_bb2").hide();
			  $("#div_bb3").hide();
			  $(".BB1").each(function(index) {
					$(this).removeClass('gris_fort_apagat').removeClass('gris_fluix_apagat').removeClass('taronja_fort_apagat').removeClass('taronja_fluix_apagat').removeClass('gris_fort_apagat_fi').removeClass('gris_fluix_apagat_fi');
				});
			  $(".BB2").each(function(index) {
					
					if ($(this).hasClass('cls-3')) {
						$(this).addClass('gris_fort_apagat');
					}
					
					if ($(this).hasClass('cls-3_apagat')) {
						$(this).addClass('gris_fluix_apagat');
					}
				  
					if ($(this).hasClass('cls-15')) {
						$(this).addClass('gris_fort_apagat_fi');
					}
				  
					if ($(this).hasClass('cls-15_apagat')) {
						$(this).addClass('gris_fluix_apagat_fi');
					}
				  
					if ($(this).hasClass('cls-14') || $(this).hasClass('cls-16')) {
						$(this).addClass('taronja_fort_apagat');
					}
					
					if ($(this).hasClass('cls-16_apagat')) {
						$(this).addClass('taronja_fluix_apagat');
					}
				});
			  $(".BB3").each(function(index) {
					
					if ($(this).hasClass('cls-3')) {
						$(this).addClass('gris_fort_apagat');
					}
					
					if ($(this).hasClass('cls-3_apagat')) {
						$(this).addClass('gris_fluix_apagat');
					}
				  
					if ($(this).hasClass('cls-15')) {
						$(this).addClass('gris_fort_apagat_fi');
					}
				  
					if ($(this).hasClass('cls-15_apagat')) {
						$(this).addClass('gris_fluix_apagat_fi');
					}
				  
					if ($(this).hasClass('cls-14') || $(this).hasClass('cls-16')) {
						$(this).addClass('taronja_fort_apagat');
					}
					
					if ($(this).hasClass('cls-16_apagat')) {
						$(this).addClass('taronja_fluix_apagat');
					}
				});
			});
			
			$(".BB2").click(function(){
			  // Holds the product ID of the clicked element
			  $('#desagregacio_est_gen').hide();
			  $('#boto_est_gen').css('background-color',"#ffa101");
			  $('#boto_est_gen').prop('title','Abrir detalle por establecimiento');
			  $("#div_bb1").hide();
			  $("#div_bb2").show();
			  $("#div_bb3").hide();
			  $(".BB2").each(function(index) {
					$(this).removeClass('gris_fort_apagat').removeClass('gris_fluix_apagat').removeClass('taronja_fort_apagat').removeClass('taronja_fluix_apagat').removeClass('gris_fort_apagat_fi').removeClass('gris_fluix_apagat_fi');
				});
			  $(".BB1").each(function(index) {
					
					if ($(this).hasClass('cls-3')) {
						$(this).addClass('gris_fort_apagat');
					}
					
					if ($(this).hasClass('cls-3_apagat')) {
						$(this).addClass('gris_fluix_apagat');
					}
				  
					if ($(this).hasClass('cls-15')) {
						$(this).addClass('gris_fort_apagat_fi');
					}
				  
					if ($(this).hasClass('cls-15_apagat')) {
						$(this).addClass('gris_fluix_apagat_fi');
					}
				  
					if ($(this).hasClass('cls-14') || $(this).hasClass('cls-16')) {
						$(this).addClass('taronja_fort_apagat');
					}
					
					if ($(this).hasClass('cls-16_apagat')) {
						$(this).addClass('taronja_fluix_apagat');
					}
				});
			  $(".BB3").each(function(index) {
					
					if ($(this).hasClass('cls-3')) {
						$(this).addClass('gris_fort_apagat');
					}
					
					if ($(this).hasClass('cls-3_apagat')) {
						$(this).addClass('gris_fluix_apagat');
					}
				  
					if ($(this).hasClass('cls-15')) {
						$(this).addClass('gris_fort_apagat_fi');
					}
				  
					if ($(this).hasClass('cls-15_apagat')) {
						$(this).addClass('gris_fluix_apagat_fi');
					}
				  
					if ($(this).hasClass('cls-14') || $(this).hasClass('cls-16')) {
						$(this).addClass('taronja_fort_apagat');
					}
					
					if ($(this).hasClass('cls-16_apagat')) {
						$(this).addClass('taronja_fluix_apagat');
					}
				});
			});
			
			$(".BB3").click(function(){
			  // Holds the product ID of the clicked element
			  $('#desagregacio_est_gen').hide();
			  $('#boto_est_gen').css('background-color',"#ffa101");
			  $('#boto_est_gen').prop('title','Abrir detalle por establecimiento');
			  $("#div_bb1").hide();
			  $("#div_bb2").hide();
			  $("#div_bb3").show();
			  $(".BB3").each(function(index) {
					$(this).removeClass('gris_fort_apagat').removeClass('gris_fluix_apagat').removeClass('taronja_fort_apagat').removeClass('taronja_fluix_apagat').removeClass('gris_fort_apagat_fi').removeClass('gris_fluix_apagat_fi');
				});
			  $(".BB2").each(function(index) {
					
					if ($(this).hasClass('cls-3')) {
						$(this).addClass('gris_fort_apagat');
					}
					
					if ($(this).hasClass('cls-3_apagat')) {
						$(this).addClass('gris_fluix_apagat');
					}
				  
					if ($(this).hasClass('cls-15')) {
						$(this).addClass('gris_fort_apagat_fi');
					}
				  
					if ($(this).hasClass('cls-15_apagat')) {
						$(this).addClass('gris_fluix_apagat_fi');
					}
				  
					if ($(this).hasClass('cls-14') || $(this).hasClass('cls-16')) {
						$(this).addClass('taronja_fort_apagat');
					}
					
					if ($(this).hasClass('cls-16_apagat')) {
						$(this).addClass('taronja_fluix_apagat');
					}
				});
			  $(".BB1").each(function(index) {
					
					if ($(this).hasClass('cls-3')) {
						$(this).addClass('gris_fort_apagat');
					}
					
					if ($(this).hasClass('cls-3_apagat')) {
						$(this).addClass('gris_fluix_apagat');
					}
				  
					if ($(this).hasClass('cls-15')) {
						$(this).addClass('gris_fort_apagat_fi');
					}
				  
					if ($(this).hasClass('cls-15_apagat')) {
						$(this).addClass('gris_fluix_apagat_fi');
					}
				  
					if ($(this).hasClass('cls-14') || $(this).hasClass('cls-16')) {
						$(this).addClass('taronja_fort_apagat');
					}
					
					if ($(this).hasClass('cls-16_apagat')) {
						$(this).addClass('taronja_fluix_apagat');
					}
				});
			});
			
			$(".icona_central").click(function(){
				$('#desagregacio_est_gen').hide();
				$('#boto_est_gen').css('background-color',"#ffa101");
				$('#boto_est_gen').prop('title','Abrir detalle por establecimiento');
				$("#div_bb1").hide();
				$("#div_bb2").hide();
				$("#div_bb3").hide();
				$(".BB1").each(function(index) {		
					$(this).removeClass('gris_fort_apagat').removeClass('gris_fluix_apagat').removeClass('taronja_fort_apagat').removeClass('taronja_fluix_apagat').removeClass('gris_fort_apagat_fi').removeClass('gris_fluix_apagat_fi');
				});
				$(".BB2").each(function(index) {		
					$(this).removeClass('gris_fort_apagat').removeClass('gris_fluix_apagat').removeClass('taronja_fort_apagat').removeClass('taronja_fluix_apagat').removeClass('gris_fort_apagat_fi').removeClass('gris_fluix_apagat_fi');
				});
				$(".BB3").each(function(index) {		
					$(this).removeClass('gris_fort_apagat').removeClass('gris_fluix_apagat').removeClass('taronja_fort_apagat').removeClass('taronja_fluix_apagat').removeClass('gris_fort_apagat_fi').removeClass('gris_fluix_apagat_fi');
				});
			});
		});
		
		function canvia_visibilitat(id_boto, id_div) {
			if ($('#'+id_div).is(':visible')) {
				$('#'+id_div).hide();
				$('#'+id_boto).css('background-color',"#ffa101");
			    $('#'+id_boto).prop('title','Abrir detalle por establecimiento');
				$("#div_bb1").hide();
				$("#div_bb2").hide();
				$("#div_bb3").hide();
				
			}else{
				$('#'+id_div).show();
				$('#'+id_boto).css('background-color',"#444");
			    $('#'+id_boto).prop('title','Cerrar detalle por establecimiento');
			  	$("#div_bb1").hide();
			  	$("#div_bb2").hide();
			  	$("#div_bb3").hide();
				$(".BB1").each(function(index) {		
					$(this).removeClass('gris_fort_apagat').removeClass('gris_fluix_apagat').removeClass('taronja_fort_apagat').removeClass('taronja_fluix_apagat').removeClass('gris_fort_apagat_fi').removeClass('gris_fluix_apagat_fi');
				});
				$(".BB2").each(function(index) {		
					$(this).removeClass('gris_fort_apagat').removeClass('gris_fluix_apagat').removeClass('taronja_fort_apagat').removeClass('taronja_fluix_apagat').removeClass('gris_fort_apagat_fi').removeClass('gris_fluix_apagat_fi');
				});
				$(".BB3").each(function(index) {		
					$(this).removeClass('gris_fort_apagat').removeClass('gris_fluix_apagat').removeClass('taronja_fort_apagat').removeClass('taronja_fluix_apagat').removeClass('gris_fort_apagat_fi').removeClass('gris_fluix_apagat_fi');
				});
			}
		}
		
		$(document).ready(function(){
			$("#tdesagregacio_est_gen").paginationTdA({
				elemPerPage: 3
			});
			
			$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
		});
	</script>
</head>

<body style="max-width: 1140px;">
<h1 style="font-weight:bold;">Mi progreso circular</h1>
		<p>A través de esta sección, la compañía obtiene los resultados de su <i>performance</i> de acuerdo con los pilares (o <i>building blocks</i>, BBs) y vectores que determinan su progreso circular. Concretamente, el autodiagnóstico permite acceder a:</p>
		<p><span style="color:#ffa101">•</span> 	Las puntuaciones del índice de progreso circular de la compañía, así como de cada uno de los establecimientos de su <i>portfolio</i> en las islas, y situarlas respecto del <i>benchmark</i> de circularidad que aportan las ‘compañías referente’ del tejido balear.</p>
		<p><span style="color:#ffa101">•</span> 	El estado de los indicadores clave (o <i>key performance indicators</i>, KPIs) de la compañía, a través de una <i>balanced scorecard</i> que incluye recomendaciones sobre las pautas circulares a aplicar en la habitual toma de decisiones. </p>
		<p><b>Nuevo en esta versión:</b> la compañía puede evaluar el progreso de cada uno de los indicadores clave respecto de sus anteriores ejercicios de autodiagnóstico. </p>
		<p>Así mismo, es posible volver, en todo momento a la sección ‘Mi estrategia circular’ para modificar la información introducida y renovar los resultados del autodiagnóstico.</p>

	<div style="float: left;" id="infografia">
		
	<?php include("infografia_es.html"); ?>
		<!-- llegenda -->
		<p style="color:#ffa101; margin-bottom: 0.8em; margin-top: 3em; font-size: 14px;"><i>Performance</i> y progreso circular</p>
		<div style="vertical-align: middle; margin-bottom: 5px; font-size: 14px;"><svg height="22" width="30" style="vertical-align: middle;"><circle cx="11" cy="11" r="9" stroke="#ffa101" stroke-width="1" fill="#ffa101" style=" margin-top:10px;"/></svg><i>Building blocks</i><br/></div>
		<div style=" font-size: 14px;"><svg height="22" width="30" style="vertical-align: middle;"><circle cx="11" cy="11" r="9" stroke="#bbb" stroke-width="1" fill="#bbb" style=" margin-top:10px;"/></svg>Vectores</div>
	</div>
	<div class="contingut_res" style="width: 550px; height: 550px;">
		<table>
			<tr>
				<td>
					<div style="border: 1px solid #ccc; padding: 10px; box-shadow: 0px 0px 4px 4px #ccc;">
						<table>
							<thead>
								<th colspan="3"><?php echo $dades_gen["nom_companyia"]; ?></th>
							</thead>
							<tr>
								<td colspan="3" style="color: #ffa101; font-weight:bold;">ÍNDICE DE PROCESO CIRCULAR</td>
							</tr>
							<tr>
								<td style="color: #ffa101; width: 33.3%">Puntuación<br/><span style="color:#444; font-size: 13px;">[0-100 puntos]</span></td>
								<td style="color: #ffa101; width: 33.3%">Performance<br/><span style="color:#444; font-size: 13px;">[Respecto de la media]</span></td>
								<td style="color: #ffa101; width: 33.3%">Distancia de la frontera<br/><span style="color:#444; font-size: 13px;">[Compañía líder]</span></td>
							</tr>
							<tr>
								<td style="font-size: 18px;" ><?php echo number_format($dades_gen["iCIRCHOT"],1,",",".") ?></td>
								<td style="font-size: 30px;" ><?php echo ($dades_gen["iCIRCHOT"]>$info_base["iCIRCHOT"] ? "<span style='color:#ffa101;'>+</span>" : ($dades_gen["iCIRCHOT"]==$info_base["iCIRCHOT"] ? "=" : "-")); ?></td>
								<td style="font-size: 18px;" ><?php echo ((($dades_gen["iCIRCHOT"]-$dades_millor_est["min_icirchot"])/($dades_millor_est["max_icirchot"]-$dades_millor_est["min_icirchot"]))*100>100 ? "100,0" : ((($dades_gen["iCIRCHOT"]-$dades_millor_est["min_icirchot"])/($dades_millor_est["max_icirchot"]-$dades_millor_est["min_icirchot"]))*100 < 0 ? "0,0" : number_format((($dades_gen["iCIRCHOT"]-$dades_millor_est["min_icirchot"])/($dades_millor_est["max_icirchot"]-$dades_millor_est["min_icirchot"]))*100,1,",","."))) . "%" ?></td>
							</tr>
						</table>
					
					<!--DESAGREGACIÓ PER ESTABLIMENT INFO GENERAL -->
					<?php //if ($te_desagregacio) { ?>
					<div id="desagregacio_est_gen" style="padding: 10px; margin-top: 5px; display: none;">
						<table id="tdesagregacio_est_gen" style="border-top:1px solid #444">
							<thead>
								<td style="color: #ffa101; width: 33.3%"></td>
								<td style="color: #ffa101; width: 33.3%">Puntuación<br/><span style="color:#444; font-size: 13px;">[0-100 puntos]</span></td>
								<td style="color: #ffa101; width: 33.3%">Performance<br/><span style="color:#444; font-size: 13px;">[En la compañía]</span></td>
							</thead>
							<tbody>
							<?php for($i=0; $i<count($dades_est); $i++){ ?>
							<tr>
								<td style="text-align: left;"><span style="color:#ffa101; margin-left: 5px;">•</span>&nbsp;&nbsp;<?php echo $dades_est[$i]["establiment"]; ?></td>
								<td ><?php echo number_format($dades_est[$i]["iCIRCHOT"],1,",",".") ?></td>
								<td style="font-size: 20px;" ><?php echo ($dades_gen["iCIRCHOT"] < $dades_est[$i]["iCIRCHOT"] ? "<span style='color:#ffa101;'>+</span>" : ($dades_gen["iCIRCHOT"] > $dades_est[$i]["iCIRCHOT"] ? "-" : "=")); ?></td>
							</tr>
							<?php } ?>
						</tbody>
						</table>
					</div>
					<?php //} ?>
		<!-- INFO BB1 -->
		<div id="div_bb1" style="display: none; ">
			<table style="border-top:0.5px solid #444; margin-top:10px;">
				<tr>
					<td colspan="5" style="color: #ffa101; font-weight:bold;"></td>
				</tr>
				<tr>
					<td colspan="5" style="color: #ffa101; font-weight:bold;">BB1 · RECURSOS DISPONIBLES</td>
				</tr>
				<tr>
					<td style="color: #ffa101; width: 47%"></td>
					<td style="color: #ffa101; width: 23%; vertical-align: top; padding-bottom: 0px;" colspan="2">Puntuación</td>
					<td style="color: #ffa101; width: 30%; vertical-align: top; padding-bottom: 0px;" colspan="2">Distancia de la frontera</td>
				</tr>
				<tr>
					<td style="color: #ffa101; width: 47%"></td>
					<td style="color: #ffa101; width: 23%; vertical-align: top; padding-top: 0px;" colspan="2"><span style="color:#444; font-size: 13px;">[0-100 puntos]<br/>[+/- media]</span></td>
					<td style="color: #ffa101; width: 30%; vertical-align: top; padding-top: 0px;" colspan="2"><span style="color:#444; font-size: 13px;">[Compañía líder]</span></td>
				</tr>
				<tr>
					<td style="text-align: left; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 15px; background-position: 28% 15%; cursor: help; " onMouseOver="javascript:show('tooltip_bb1_total');" onMouseOut="javascript:hide('tooltip_bb1_total');"><span><span style="color:#ffa101; margin-left: 5px;">•</span>&nbsp;&nbsp;Total&nbsp;&nbsp;&nbsp;&nbsp;</span></td>
					<td style="width: 15%; text-align: right;"><?php echo number_format($dades_gen["BB1"],1,",","."); ?></td>
					<td style="width: 15%; text-align: left;">&nbsp;&nbsp;<span style="font-size: 15px"><?php echo ($dades_gen["BB1"]>=$info_base["BB1"] ? "<span style='color:#ffa101;'>[+]</span>" : "[-]"); ?></span></td>
					<td style="width: 15%; text-align: right;"><?php echo (($dades_gen["BB1"]-$dades_millor_est["min_bb1"])/($dades_millor_est["max_bb1"]-$dades_millor_est["min_bb1"])*100>100 ? "100,0" : (($dades_gen["BB1"]-$dades_millor_est["min_bb1"])/($dades_millor_est["max_bb1"]-$dades_millor_est["min_bb1"])*100<0 ? "0,0" : number_format((($dades_gen["BB1"]-$dades_millor_est["min_bb1"])/($dades_millor_est["max_bb1"]-$dades_millor_est["min_bb1"]))*100,1,",","."))) ?></td>
					<td style="width: 15%; text-align: left;">%</td>
				</tr>
				<tr>
					<td style="text-align: left;background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 15px; background-position: 58% 15%; cursor: help; " onMouseOver="javascript:show('tooltip_v11_total');" onMouseOut="javascript:hide('tooltip_v11_total');"><span><span style="color:#ffa101; margin-left: 5px;">•</span>&nbsp;&nbsp;V1.1 · Inversión</span></td>
					<td style="width: 15%; text-align: right;"><?php echo number_format($dades_gen["V11"],1,",","."); ?></td>
					<td style="width: 15%; text-align: left;">&nbsp;&nbsp;<span style="font-size: 15px"><?php echo ($dades_gen["V11"]>=$info_base["V11"] ? "<span style='color:#ffa101;'>[+]</span>" : "[-]"); ?></span></td>
					<td style="width: 15%; text-align: right;"><?php echo $df_V11; ?></td>
					<td style="width: 15%; text-align: left;">%</td>
				</tr>
				<tr>
					<td style="text-align: left;background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 15px; background-position: 63% 15%; cursor: help; " onMouseOver="javascript:show('tooltip_v12_total');" onMouseOut="javascript:hide('tooltip_v12_total');"><span><span style="color:#ffa101; margin-left: 5px;">•</span>&nbsp;&nbsp;V1.2 · Innovación</span></td>
					<td style="width: 15%; text-align: right;"><?php echo number_format($dades_gen["V12"],1,",","."); ?></td>
					<td style="width: 15%; text-align: left;">&nbsp;&nbsp;<span style="font-size: 15px"><?php echo ($dades_gen["V12"]>=$info_base["V12"] ? "<span style='color:#ffa101;'>[+]</span>" : "[-]"); ?></span></td>
					<td style="width: 15%; text-align: right;"><?php echo $df_V12; ?></td>
					<td style="width: 15%; text-align: left;">%</td>
				</tr>
				<tr>
					<td style="text-align: left;background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 15px; background-position: 68% 15%; cursor: help; " onMouseOver="javascript:show('tooltip_v13_total');" onMouseOut="javascript:hide('tooltip_v13_total');"><span><span style="color:#ffa101; margin-left: 5px;">•</span>&nbsp;&nbsp;V1.3 · Gobernanza</span></td>
					<td style="width: 15%; text-align: right;"><?php echo number_format($dades_gen["V13"],1,",","."); ?></td>
					<td style="width: 15%; text-align: left;">&nbsp;&nbsp;<span style="font-size: 15px"><?php echo ($dades_gen["V13"]>=$info_base["V13"] ? "<span style='color:#ffa101;'>[+]</span>" : "[-]"); ?></span></td>
					<td style="width: 15%; text-align: right;"><?php echo $df_V13; ?></td>
					<td style="width: 15%; text-align: left;">%</td>
				</tr>
			</table>
			<br>
			<div class="btn_scorecard" onClick="document.location.href='icirchot_scorecard_es.php?bb=1&id_form=<?php echo $id_form; ?>&usu_joomla=<?php echo $usu_joomla; ?>'"><img style="width: 25px; vertical-align: middle;" src="img/scorecard.svg"/> Revisar mi scorecard</div>
		</div>			
		<!-- INFO BB2 -->
		<div id="div_bb2" style="display:none;">
			<table style="border-top:0.5px solid #444; margin-top:10px;">
				<tr>
					<td colspan="5" style="color: #ffa101; font-weight:bold;"></td>
				</tr>
				<tr>
					<td colspan="5" style="color: #ffa101; font-weight:bold;">BB2 · PROCESOS INTERNOS</td>
				</tr>
				<tr>
					<td style="color: #ffa101; width: 47%"></td>
					<td style="color: #ffa101; width: 23%; vertical-align: top; padding-bottom: 0px;" colspan="2">Puntuación</td>
					<td style="color: #ffa101; width: 30%; vertical-align: top; padding-bottom: 0px;" colspan="2">Distancia de la frontera</td>
				</tr>
				<tr>
					<td style="color: #ffa101; width: 47%"></td>
					<td style="color: #ffa101; width: 23%; vertical-align: top; padding-top: 0px;" colspan="2"><span style="color:#444; font-size: 13px;">[0-100 puntos]<br/>[+/- media]</span></td>
					<td style="color: #ffa101; width: 30%; vertical-align: top; padding-top: 0px;" colspan="2"><span style="color:#444; font-size: 13px;">[Compañía líder]</span></td>
				</tr>
				<tr>
					<td style="text-align: left; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 15px; background-position: 28% 15%; cursor: help; " onMouseOver="javascript:show('tooltip_bb2_total');" onMouseOut="javascript:hide('tooltip_bb2_total');"<span><span style="color:#ffa101; margin-left: 5px;">•</span>&nbsp;&nbsp;Total&nbsp;&nbsp;&nbsp;&nbsp;</span></td>
					<td style="width: 15%; text-align: right;"><?php echo number_format($dades_gen["BB2"],1,",","."); ?></td>
					<td style="width: 15%; text-align: left;">&nbsp;&nbsp;<span style="font-size: 15px"><?php echo ($dades_gen["BB2"]>=$info_base["BB2"] ? "<span style='color:#ffa101;'>[+]</span>" : "[-]"); ?></span></td>
					<td style="width: 15%; text-align: right;"><?php echo (($dades_gen["BB2"]-$dades_millor_est["min_bb2"])/($dades_millor_est["max_bb2"]-$dades_millor_est["min_bb2"])*100>100 ? "100,0" : (($dades_gen["BB2"]-$dades_millor_est["min_bb2"])/($dades_millor_est["max_bb2"]-$dades_millor_est["min_bb2"])*100<0 ? "0,0" : number_format((($dades_gen["BB2"]-$dades_millor_est["min_bb2"])/($dades_millor_est["max_bb2"]-$dades_millor_est["min_bb2"]))*100,1,",","."))) ?></td>
					<td style="width: 15%; text-align: left;">%</td>
				</tr>
				<tr>
					<td style="text-align: left;background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 15px; background-position: 92% 15%; cursor: help; " onMouseOver="javascript:show('tooltip_v21_total');" onMouseOut="javascript:hide('tooltip_v21_total');"><span><span style="color:#ffa101; margin-left: 5px;">•</span>&nbsp;&nbsp;V2.1 · Dotación de activos</span></td>
					<td style="width: 15%; text-align: right;"><?php echo number_format($dades_gen["V21"],1,",","."); ?></td>
					<td style="width: 15%; text-align: left;">&nbsp;&nbsp;<span style="font-size: 15px"><?php echo ($dades_gen["V21"]>=$info_base["V21"] ? "<span style='color:#ffa101;'>[+]</span>" : "[-]"); ?></span></td>
					<td style="width: 15%; text-align: right;"><?php  echo $df_V21;  ?></td>
					<td style="width: 15%; text-align: left;">%</td>
				</tr>
				<tr>
					<td style="text-align: left;background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 15px; background-position: 92% 15%; cursor: help; " onMouseOver="javascript:show('tooltip_v22_total');" onMouseOut="javascript:hide('tooltip_v22_total');"><span><span style="color:#ffa101; margin-left: 5px;">•</span>&nbsp;&nbsp;V2.2 · Aprovisionamientos</span></td>
					<td style="width: 15%; text-align: right;"><?php echo number_format($dades_gen["V22"],1,",","."); ?></td>
					<td style="width: 15%; text-align: left;">&nbsp;&nbsp;<span style="font-size: 15px"><?php echo ($dades_gen["V22"]>=$info_base["V22"] ? "<span style='color:#ffa101;'>[+]</span>" : "[-]"); ?></span></td>
					<td style="width: 15%; text-align: right;"><?php  echo $df_V22;  ?></td>
					<td style="width: 15%; text-align: left;">%</td>
				</tr>
				<tr>
					<td style="text-align: left;background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 15px; background-position: 100% 15%; cursor: help; " onMouseOver="javascript:show('tooltip_v23_total');" onMouseOut="javascript:hide('tooltip_v23_total');"><span style="letter-spacing:-0.4;"><span style="color:#ffa101; margin-left: 5px;">•</span>&nbsp;&nbsp;V2.3 · Prestación de servicios</span></td>
					<td style="width: 15%; text-align: right;"><?php echo number_format($dades_gen["V23"],1,",","."); ?></td>
					<td style="width: 15%; text-align: left;">&nbsp;&nbsp;<span style="font-size: 15px"><?php echo ($dades_gen["V23"]>=$info_base["V23"] ? "<span style='color:#ffa101;'>[+]</span>" : "[-]"); ?></span></td>
					<td style="width: 15%; text-align: right;"><?php  echo $df_V23;  ?></td>
					<td style="width: 15%; text-align: left;">%</td>
				</tr>
			</table>
			<br>
			<div class="btn_scorecard" onClick="document.location.href='icirchot_scorecard_es.php?bb=2&id_form=<?php echo $id_form; ?>&usu_joomla=<?php echo $usu_joomla; ?>&usu_joomla=<?php echo $usu_joomla; ?>'"><img style="width: 25px; vertical-align: middle;" src="img/scorecard.svg"/> Revisar mi scorecard</div>
		</div>	
		<!-- INFO BB3 -->
		<div id="div_bb3" style="display:none;">
			<table style="border-top:0.5px solid #444; margin-top:10px;">
				<tr>
					<td colspan="5" style="color: #ffa101; font-weight:bold;"></td>
				</tr>
				<tr>
					<td colspan="5" style="color: #ffa101; font-weight:bold">BB3 · PRINCIPALES <i>STAKEHOLDERS</i></td>
				</tr>
				<tr>
					<td style="color: #ffa101; width: 47%"></td>
					<td style="color: #ffa101; width: 23%; vertical-align: top; padding-bottom: 0px;" colspan="2">Puntuación</td>
					<td style="color: #ffa101; width: 30%; vertical-align: top; padding-bottom: 0px;" colspan="2">Distancia de la frontera</td>
				</tr>
				<tr>
					<td style="color: #ffa101; width: 47%"></td>
					<td style="color: #ffa101; width: 23%; vertical-align: top; padding-top: 0px;" colspan="2"><span style="color:#444; font-size: 13px;">[0-100 puntos]<br/>[+/- media]</span></td>
					<td style="color: #ffa101; width: 30%; vertical-align: top; padding-top: 0px;" colspan="2"><span style="color:#444; font-size: 13px;">[Compañía líder]</span></td>
				</tr>
				<tr>
					<td style="text-align: left; background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 15px; background-position: 28% 15%; cursor: help; " onMouseOver="javascript:show('tooltip_bb3_total');" onMouseOut="javascript:hide('tooltip_bb3_total');"<span><span style="color:#ffa101; margin-left: 5px;">•</span>&nbsp;&nbsp;Total&nbsp;&nbsp;&nbsp;&nbsp;</span></td>
					<td style="width: 15%; text-align: right;"><?php echo number_format($dades_gen["BB3"],1,",","."); ?></td>
					<td style="width: 15%; text-align: left;">&nbsp;&nbsp;<span style="font-size: 15px"><?php echo ($dades_gen["BB3"]>=$info_base["BB3"] ? "<span style='color:#ffa101;'>[+]</span>" : "[-]"); ?></span></td>
					<td style="width: 15%; text-align: right;"><?php echo (($dades_gen["BB3"]-$dades_millor_est["min_bb3"])/($dades_millor_est["max_bb3"]-$dades_millor_est["min_bb3"])*100>100 ? "100,0" : 
						(($dades_gen["BB3"]-$dades_millor_est["min_bb3"])/($dades_millor_est["max_bb3"]-$dades_millor_est["min_bb3"])*100<0 ? "0,0" : number_format((($dades_gen["BB3"]-$dades_millor_est["min_bb3"])/($dades_millor_est["max_bb3"]-$dades_millor_est["min_bb3"]))*100,1,",","."))) ?></td>
					<td style="width: 15%; text-align: left;">%</td>
				</tr>
				<tr>
					<td style="text-align: left;background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 15px; background-position: 71% 15%; cursor: help; " onMouseOver="javascript:show('tooltip_v31_total');" onMouseOut="javascript:hide('tooltip_v31_total');"><span><span style="color:#ffa101; margin-left: 5px;">•</span>&nbsp;&nbsp;V3.1 · Trabajadores</span></td>
					<td style="width: 15%; text-align: right;"><?php echo number_format($dades_gen["V31"],1,",","."); ?></td>
					<td style="width: 15%; text-align: left;">&nbsp;&nbsp;<span style="font-size: 15px"><?php echo ($dades_gen["V31"]>=$info_base["V31"] ? "<span style='color:#ffa101;'>[+]</span>" : "[-]"); ?></span></td>
					<td style="width: 15%; text-align: right;"><?php  echo $df_V31;  ?></td>
					<td style="width: 15%; text-align: left;">%</td>
				</tr>
				<tr>
					<td style="text-align: left;background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 15px; background-position: 71% 15%; cursor: help; " onMouseOver="javascript:show('tooltip_v32_total');" onMouseOut="javascript:hide('tooltip_v32_total');"><span><span style="color:#ffa101; margin-left: 5px;">•</span>&nbsp;&nbsp;V3.2 · Proveedores</span></td>
					<td style="width: 15%; text-align: right;"><?php echo number_format($dades_gen["V32"],1,",","."); ?></td>
					<td style="width: 15%; text-align: left;">&nbsp;&nbsp;<span style="font-size: 15px"><?php echo ($dades_gen["V32"]>=$info_base["V32"] ? "<span style='color:#ffa101;'>[+]</span>" : "[-]"); ?></span></td>
					<td style="width: 15%; text-align: right;"><?php  echo $df_V32;  ?></td>
					<td style="width: 15%; text-align: left;">%</td>
				</tr>
				<tr>
					<td style="text-align: left;background-image: url('../img/chatbox.svg'); background-repeat: no-repeat; background-size: 15px; background-position: 57% 15%; cursor: help; " onMouseOver="javascript:show('tooltip_v33_total');" onMouseOut="javascript:hide('tooltip_v33_total');"><span><span style="color:#ffa101; margin-left: 5px;">•</span>&nbsp;&nbsp;V3.3 · Clientes</span></td>
					<td style="width: 15%; text-align: right;"><?php echo number_format($dades_gen["V33"],1,",","."); ?></td>
					<td style="width: 15%; text-align: left;">&nbsp;&nbsp;<span style="font-size: 15px"><?php echo ($dades_gen["V33"]>=$info_base["V33"] ? "<span style='color:#ffa101;'>[+]</span>" : "[-]"); ?></span></td>
					<td style="width: 15%; text-align: right;"><?php  echo $df_V33;  ?></td>
					<td style="width: 15%; text-align: left;">%</td>
				</tr>
			</table>
			<br>
			<div class="btn_scorecard" onClick="document.location.href='icirchot_scorecard_es.php?bb=3&id_form=<?php echo $id_form; ?>&usu_joomla=<?php echo $usu_joomla; ?>'"><img style="width: 25px; vertical-align: middle;" src="img/scorecard.svg"/> Revisar mi scorecard</div>
		</div>
					</div>
				</td>
				<td style="vertical-align: top;">
					<div class="boto_hotel" id="boto_est_gen" title="Abrir detalle por establecimiento" style="vertical-align: middle; padding: 8px; padding-left: 4px; cursor: pointer;" onClick="canvia_visibilitat(this.id,'desagregacio_est_gen');">
						<img src="img/hotel_detail2.svg" style="width: 16px;"/>
					</div>
				</td>
			</tr>
		</table>
	</div>
	<div id="botons_footer" style="border-top: 1px solid #444; position: absolute; top: 1180px; width: 1130px; text-align: right; padding-right: 49px; padding-top: 15px;">
		<input type="button" id="volver" class="btn2 width-10" style="width: 244px;" onclick="document.location.href='icirchot_form_usu_es.php?usu_joomla=<?php echo $usu_joomla; ?>&id_form=<?php echo $id_form; ?>&resultats=1&es_patrono=<?php echo $_SESSION["es_patrono"]; ?>'" value="Volver a mi estrategia circular"/>
		<input type="button" id="pdf" class="btn2 width-10" style="width: 244px;" onclick="document.location.href='toPDF_es.php?id_form=<?php echo $id_form; ?>'" value="Descargar PDF"/>
	</div>

<!-- tooltips -->
 <div class="caselles"  id="tooltip_bb1_total" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 250px;">
 	Mide el progreso circular desde la capacidad que las compañías hoteleras disponen para reinvertir, reinventarse y reorganizarse.
</div>
	
 <div class="caselles"  id="tooltip_v11_total" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 250px;">
	Proyectos orientados a ampliar o mejorar el capital físico, el capital humano o el capital tecnológico de la compañía.
</div>
	
 <div class="caselles"  id="tooltip_v12_total" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 250px;">
	Creación o modernización de la propuesta de productos y servicios, los procesos de gestión y los canales de promoción y comercialización.
</div>
	
 <div class="caselles"  id="tooltip_v13_total" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 250px;">
	Fijación de objetivos corporativos, estructura jerárquica y definición de funciones, elaboración de protocolos y guías de actuación.
</div>


 <div class="caselles"  id="tooltip_bb2_total" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 250px;">
 	Mide el progreso circular desde la capacidad de las compañías para configurar una cadena de valor que asegure operativamente la integración de su estrategia circular en sus principales procesos internos.
</div>
	
 <div class="caselles"  id="tooltip_v21_total" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 250px;">
	En atención a los materiales y recursos que se utilizan en las construcciones, instalaciones técnicas y red de aguas.
</div>
	
 <div class="caselles"  id="tooltip_v22_total" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 250px;">
	En atención a los materiales y recursos de los productos que determinan la configuración de la carta de compras en los capítulos de suministros, alimentación, confección, cosmética e higiene, productos químicos, papelería y comunicación, mobiliario y equipos y vehículos.
</div>
	
 <div class="caselles"  id="tooltip_v23_total" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 250px;">
	En atención a los materiales y recursos que sustentan la prestación de servicios de alojamiento, restauración, ocio y comercio en los establecimientos de la compañía.
</div>


 <div class="caselles"  id="tooltip_bb3_total" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 250px;">
 	Mide el progreso circular desde la capacidad que atesoran las compañías para implicar a sus principales grupos de interés y asegurar, así, el impacto de su estrategia circular.
</div>
	
 <div class="caselles"  id="tooltip_v31_total" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 250px;">
	De acuerdo con los roles y funciones que desempeñan desde los servicios centrales y cada uno de los establecimientos de la compañía.
</div>
	
 <div class="caselles"  id="tooltip_v32_total" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 250px;">
	De acuerdo con los roles y funciones que desempeñan desde su condición de productores o de distribuidores, mayoristas e intermediarios.
</div>
	
 <div class="caselles"  id="tooltip_v33_total" style="font-size: 13px; color:#444; position: absolute;z-index:30;visibility: hidden; width: 250px;">
	De acuerdo con los roles y funciones que desempeñan ya sea como huéspedes o clientes B2B.
</div>
</body>
</html>
<script type="text/javascript">
$(document).ready(function(){
	
	setTimeout(() => {
		$("#circhotframe", window.parent.document).height(document.body.scrollHeight + 250);
	}, 1000);
});
</script>