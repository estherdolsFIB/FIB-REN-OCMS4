<?php
include('../../config_impulsa/config_recursos_test.php');
error_reporting(0);
$unitats = $_POST["unitats"];
$desc_esc0 = $_POST["desc_esc0"];
$desc_esc1 = $_POST["desc_esc1"];
$desc_esc2 = $_POST["desc_esc2"];
$desc_esc3 = $_POST["desc_esc3"];

$actiu_total_esc0 = floatval($_POST["actiu_total_esc0"]);
$actiu_total_esc1 = ((empty($_POST["actiu_total_esc1"]) && $_POST["actiu_total_esc1"]!=0) || $_POST["actiu_total_esc1"]=='NaN' ? "NULL" : floatval($_POST["actiu_total_esc1"]));
$actiu_total_esc2 = ((empty($_POST["actiu_total_esc2"]) && $_POST["actiu_total_esc2"]!=0) || $_POST["actiu_total_esc2"]=='NaN' ? "NULL" : floatval($_POST["actiu_total_esc2"]));
$actiu_total_esc3 = ((empty($_POST["actiu_total_esc3"]) && $_POST["actiu_total_esc3"]!=0) || $_POST["actiu_total_esc3"]=='NaN' ? "NULL" : floatval($_POST["actiu_total_esc3"]));

$actiu_corr_esc0 = floatval($_POST["actiu_corr_esc0"]);
$actiu_corr_esc1 = ((empty($_POST["actiu_corr_esc1"]) && $_POST["actiu_corr_esc1"]!=0) || $_POST["actiu_corr_esc1"]=='NaN' ? "NULL" : floatval($_POST["actiu_corr_esc1"]));
$actiu_corr_esc2 = ((empty($_POST["actiu_corr_esc2"]) && $_POST["actiu_corr_esc2"]!=0) || $_POST["actiu_corr_esc2"]=='NaN' ? "NULL" : floatval($_POST["actiu_corr_esc2"]));
$actiu_corr_esc3 = ((empty($_POST["actiu_corr_esc3"]) && $_POST["actiu_corr_esc3"]!=0) || $_POST["actiu_corr_esc3"]=='NaN' ? "NULL" : floatval($_POST["actiu_corr_esc3"]));

$actiu_no_corr_esc0 = floatval($_POST["actiu_no_corr_esc0"]);
$actiu_no_corr_esc1 = ((empty($_POST["actiu_no_corr_esc1"]) && $_POST["actiu_no_corr_esc1"]!=0) || $_POST["actiu_no_corr_esc1"]=='NaN' ? "NULL" : floatval($_POST["actiu_no_corr_esc1"]));
$actiu_no_corr_esc2 = ((empty($_POST["actiu_no_corr_esc2"]) && $_POST["actiu_no_corr_esc2"]!=0) || $_POST["actiu_no_corr_esc2"]=='NaN' ? "NULL" : floatval($_POST["actiu_no_corr_esc2"]));
$actiu_no_corr_esc3 = ((empty($_POST["actiu_no_corr_esc3"]) && $_POST["actiu_no_corr_esc3"]!=0) || $_POST["actiu_no_corr_esc3"]=='NaN' ? "NULL" : floatval($_POST["actiu_no_corr_esc3"]));

$patrimoni_net_esc0 = floatval($_POST["patrimoni_net_esc0"]);
$patrimoni_net_esc1 = ((empty($_POST["patrimoni_net_esc1"]) && $_POST["patrimoni_net_esc1"]!=0) || $_POST["patrimoni_net_esc1"]=='NaN' ? "NULL" : floatval($_POST["patrimoni_net_esc1"]));
$patrimoni_net_esc2 = ((empty($_POST["patrimoni_net_esc2"]) && $_POST["patrimoni_net_esc2"]!=0) || $_POST["patrimoni_net_esc2"]=='NaN' ? "NULL" : floatval($_POST["patrimoni_net_esc2"]));
$patrimoni_net_esc3 = ((empty($_POST["patrimoni_net_esc3"]) && $_POST["patrimoni_net_esc3"]!=0) || $_POST["patrimoni_net_esc3"]=='NaN' ? "NULL" : floatval($_POST["patrimoni_net_esc3"]));

$passiu_no_corr_esc0 = floatval($_POST["passiu_no_corr_esc0"]);
$passiu_no_corr_esc1 = ((empty($_POST["passiu_no_corr_esc1"]) && $_POST["passiu_no_corr_esc1"]!=0) || $_POST["passiu_no_corr_esc1"]=='NaN' ? "NULL" : floatval($_POST["passiu_no_corr_esc1"]));
$passiu_no_corr_esc2 = ((empty($_POST["passiu_no_corr_esc2"]) && $_POST["passiu_no_corr_esc2"]!=0) || $_POST["passiu_no_corr_esc2"]=='NaN' ? "NULL" : floatval($_POST["passiu_no_corr_esc2"]));
$passiu_no_corr_esc3 = ((empty($_POST["passiu_no_corr_esc3"]) && $_POST["passiu_no_corr_esc3"]!=0) || $_POST["passiu_no_corr_esc3"]=='NaN' ? "NULL" : floatval($_POST["passiu_no_corr_esc3"]));

$passiu_corr_esc0 = floatval($_POST["passiu_corr_esc0"]);
$passiu_corr_esc1 = ((empty($_POST["passiu_corr_esc1"]) && $_POST["passiu_corr_esc1"]!=0) || $_POST["passiu_corr_esc1"]=='NaN' ? "NULL" : floatval($_POST["passiu_corr_esc1"]));
$passiu_corr_esc2 = ((empty($_POST["passiu_corr_esc2"]) && $_POST["passiu_corr_esc2"]!=0) || $_POST["passiu_corr_esc2"]=='NaN' ? "NULL" : floatval($_POST["passiu_corr_esc2"]));
$passiu_corr_esc3 = ((empty($_POST["passiu_corr_esc3"]) && $_POST["passiu_corr_esc3"]!=0) || $_POST["passiu_corr_esc3"]=='NaN' ? "NULL" : floatval($_POST["passiu_corr_esc3"]));

$efectiu_esc0 = floatval($_POST["efectiu_esc0"]);
$efectiu_esc1 = ((empty($_POST["efectiu_esc1"]) && $_POST["efectiu_esc1"]!=0) || $_POST["efectiu_esc1"]=='NaN' ? "NULL" : floatval($_POST["efectiu_esc1"]));
$efectiu_esc2 = ((empty($_POST["efectiu_esc2"]) && $_POST["efectiu_esc2"]!=0) || $_POST["efectiu_esc2"]=='NaN' ? "NULL" : floatval($_POST["efectiu_esc2"]));
$efectiu_esc3 = ((empty($_POST["efectiu_esc3"]) && $_POST["efectiu_esc3"]!=0) || $_POST["efectiu_esc3"]=='NaN' ? "NULL" : floatval($_POST["efectiu_esc3"]));

$existencies_esc0 = floatval($_POST["existencies_esc0"]);
$existencies_esc1 = ((empty($_POST["existencies_esc1"]) && $_POST["existencies_esc1"]!=0) || $_POST["existencies_esc1"]=='NaN' ? "NULL" : floatval($_POST["existencies_esc1"]));
$existencies_esc2 = ((empty($_POST["existencies_esc2"]) && $_POST["existencies_esc2"]!=0) || $_POST["existencies_esc2"]=='NaN' ? "NULL" : floatval($_POST["existencies_esc2"]));
$existencies_esc3 = ((empty($_POST["existencies_esc3"]) && $_POST["existencies_esc3"]!=0) || $_POST["existencies_esc3"]=='NaN' ? "NULL" : floatval($_POST["existencies_esc3"]));

$deutors_com_esc0 = floatval($_POST["deutors_com_esc0"]);
$deutors_com_esc1 = ((empty($_POST["deutors_com_esc1"]) && $_POST["deutors_com_esc1"]!=0) || $_POST["deutors_com_esc1"]=='NaN' ? "NULL" : floatval($_POST["deutors_com_esc1"]));
$deutors_com_esc2 = ((empty($_POST["deutors_com_esc2"]) && $_POST["deutors_com_esc2"]!=0) || $_POST["deutors_com_esc2"]=='NaN' ? "NULL" : floatval($_POST["deutors_com_esc2"]));
$deutors_com_esc3 = ((empty($_POST["deutors_com_esc3"]) && $_POST["deutors_com_esc3"]!=0) || $_POST["deutors_com_esc3"]=='NaN' ? "NULL" : floatval($_POST["deutors_com_esc3"]));

$deuta_ord_esc0 = floatval($_POST["deuta_ord_esc0"]);
$deuta_ord_esc1 = ((empty($_POST["deuta_ord_esc1"]) && $_POST["deuta_ord_esc1"]!=0) || $_POST["deuta_ord_esc1"]=='NaN' ? "NULL" : floatval($_POST["deuta_ord_esc1"]));
$deuta_ord_esc2 = ((empty($_POST["deuta_ord_esc2"]) && $_POST["deuta_ord_esc2"]!=0) || $_POST["deuta_ord_esc2"]=='NaN' ? "NULL" : floatval($_POST["deuta_ord_esc2"]));
$deuta_ord_esc3 = ((empty($_POST["deuta_ord_esc3"]) && $_POST["deuta_ord_esc3"]!=0) || $_POST["deuta_ord_esc3"]=='NaN' ? "NULL" : floatval($_POST["deuta_ord_esc3"]));

$res_abans_imp_esc0 = floatval($_POST["res_abans_imp_esc0"]);
$res_abans_imp_esc1 = ((empty($_POST["res_abans_imp_esc1"]) && $_POST["res_abans_imp_esc1"]!=0) || $_POST["res_abans_imp_esc1"]=='NaN' ? "NULL" : floatval($_POST["res_abans_imp_esc1"]));
$res_abans_imp_esc2 = ((empty($_POST["res_abans_imp_esc2"]) && $_POST["res_abans_imp_esc2"]!=0) || $_POST["res_abans_imp_esc2"]=='NaN' ? "NULL" : floatval($_POST["res_abans_imp_esc2"]));
$res_abans_imp_esc3 = ((empty($_POST["res_abans_imp_esc3"]) && $_POST["res_abans_imp_esc3"]!=0) || $_POST["res_abans_imp_esc3"]=='NaN' ? "NULL" : floatval($_POST["res_abans_imp_esc3"]));

$desp_finan_esc0 = floatval($_POST["desp_finan_esc0"]);
$desp_finan_esc1 = ((empty($_POST["desp_finan_esc1"]) && $_POST["desp_finan_esc1"]!=0) || $_POST["desp_finan_esc1"]=='NaN' ? "NULL" : floatval($_POST["desp_finan_esc1"]));
$desp_finan_esc2 = ((empty($_POST["desp_finan_esc2"]) && $_POST["desp_finan_esc2"]!=0) || $_POST["desp_finan_esc2"]=='NaN' ? "NULL" : floatval($_POST["desp_finan_esc2"]));
$desp_finan_esc3 = ((empty($_POST["desp_finan_esc3"]) && $_POST["desp_finan_esc3"]!=0) || $_POST["desp_finan_esc3"]=='NaN' ? "NULL" : floatval($_POST["desp_finan_esc3"]));

$ebit_esc0 = floatval($_POST["ebit_esc0"]);
$ebit_esc1 = ((empty($_POST["ebit_esc1"]) && $_POST["ebit_esc1"]!=0) || $_POST["ebit_esc1"]=='NaN' ? "NULL" : floatval($_POST["ebit_esc1"]));
$ebit_esc2 = ((empty($_POST["ebit_esc2"]) && $_POST["ebit_esc2"]!=0) || $_POST["ebit_esc2"]=='NaN' ? "NULL" : floatval($_POST["ebit_esc2"]));
$ebit_esc3 = ((empty($_POST["ebit_esc3"]) && $_POST["ebit_esc3"]!=0) || $_POST["ebit_esc3"]=='NaN' ? "NULL" : floatval($_POST["ebit_esc3"]));

$xifra_neg_esc0 = floatval($_POST["xifra_neg_esc0"]);
$xifra_neg_esc1 = ((empty($_POST["xifra_neg_esc1"]) && $_POST["xifra_neg_esc1"]!=0) || $_POST["xifra_neg_esc1"]=='NaN' ? "NULL" : floatval($_POST["xifra_neg_esc1"]));
$xifra_neg_esc2 = ((empty($_POST["xifra_neg_esc2"]) && $_POST["xifra_neg_esc2"]!=0) || $_POST["xifra_neg_esc2"]=='NaN' ? "NULL" : floatval($_POST["xifra_neg_esc2"]));
$xifra_neg_esc3 = ((empty($_POST["xifra_neg_esc3"]) && $_POST["xifra_neg_esc3"]!=0) || $_POST["xifra_neg_esc3"]=='NaN' ? "NULL" : floatval($_POST["xifra_neg_esc3"]));

$xifra_neg_var_esc0 = floatval($_POST["xifra_neg_var_esc0"]);
$xifra_neg_var_esc1 = ((empty($_POST["xifra_neg_var_esc1"]) && $_POST["xifra_neg_var_esc1"]!=0) || $_POST["xifra_neg_var_esc1"]=='NaN' ? "NULL" : floatval($_POST["xifra_neg_var_esc1"]));
$xifra_neg_var_esc2 = ((empty($_POST["xifra_neg_var_esc2"]) && $_POST["xifra_neg_var_esc2"]!=0) || $_POST["xifra_neg_var_esc2"]=='NaN' ? "NULL" : floatval($_POST["xifra_neg_var_esc2"]));
$xifra_neg_var_esc3 = ((empty($_POST["xifra_neg_var_esc3"]) && $_POST["xifra_neg_var_esc3"]!=0) || $_POST["xifra_neg_var_esc3"]=='NaN' ? "NULL" : floatval($_POST["xifra_neg_var_esc3"]));

$cashflow_esc0 = floatval($_POST["cashflow_esc0"]);
$cashflow_esc1 = ((empty($_POST["cashflow_esc1"]) && $_POST["cashflow_esc1"]!=0) || $_POST["cashflow_esc1"]=='NaN' ? "NULL" : floatval($_POST["cashflow_esc1"]));
$cashflow_esc2 = ((empty($_POST["cashflow_esc2"]) && $_POST["cashflow_esc2"]!=0) || $_POST["cashflow_esc2"]=='NaN' ? "NULL" : floatval($_POST["cashflow_esc2"]));
$cashflow_esc3 = ((empty($_POST["cashflow_esc3"]) && $_POST["cashflow_esc3"]!=0) || $_POST["cashflow_esc3"]=='NaN' ? "NULL" : floatval($_POST["cashflow_esc3"]));


$mysqli->query("SET NAMES utf8"); 
$sql = $mysqli->query("INSERT INTO ifinances_form (data_creacio, unitat, desc_esc0, desc_esc1, desc_esc2, desc_esc3,
actiu_total_esc0, actiu_total_esc1, actiu_total_esc2, actiu_total_esc3,
actiu_corr_esc0, actiu_corr_esc1, actiu_corr_esc2, actiu_corr_esc3,
actiu_no_corr_esc0, actiu_no_corr_esc1, actiu_no_corr_esc2, actiu_no_corr_esc3, 
patrimoni_net_esc0, patrimoni_net_esc1, patrimoni_net_esc2, patrimoni_net_esc3,
passiu_no_corr_esc0, passiu_no_corr_esc1, passiu_no_corr_esc2, passiu_no_corr_esc3,
passiu_corr_esc0, passiu_corr_esc1, passiu_corr_esc2, passiu_corr_esc3,
efectiu_esc0, efectiu_esc1, efectiu_esc2, efectiu_esc3, 
existencies_esc0, existencies_esc1, existencies_esc2, existencies_esc3, 
deutors_com_esc0, deutors_com_esc1, deutors_com_esc2, deutors_com_esc3, 
deuta_ord_esc0, deuta_ord_esc1, deuta_ord_esc2, deuta_ord_esc3, 
res_abans_imp_esc0, res_abans_imp_esc1, res_abans_imp_esc2, res_abans_imp_esc3,
desp_finan_esc0, desp_finan_esc1, desp_finan_esc2, desp_finan_esc3,
ebit_esc0, ebit_esc1, ebit_esc2, ebit_esc3,
xifra_neg_esc0, xifra_neg_esc1, xifra_neg_esc2, xifra_neg_esc3, 
xifra_neg_var_esc0, xifra_neg_var_esc1, xifra_neg_var_esc2, xifra_neg_var_esc3, 
cashflow_esc0, cashflow_esc1, cashflow_esc2, cashflow_esc3) VALUES (
CURDATE(),".$unitats.", '".$desc_esc0."',  '".$desc_esc1."',  '".$desc_esc2."',  '".$desc_esc3."', 
".$actiu_total_esc0.", ".$actiu_total_esc1.",".$actiu_total_esc2.",".$actiu_total_esc3.",   
".$actiu_corr_esc0.", ".$actiu_corr_esc1.", ".$actiu_corr_esc2.", ".$actiu_corr_esc3.",  
".$actiu_no_corr_esc0.", ".$actiu_no_corr_esc1.", ".$actiu_no_corr_esc2.", ".$actiu_no_corr_esc3.", 
".$patrimoni_net_esc0.", ".$patrimoni_net_esc1.", ".$patrimoni_net_esc2.", ".$patrimoni_net_esc3.", 
".$passiu_no_corr_esc0.", ".$passiu_no_corr_esc1.", ".$passiu_no_corr_esc2.", ".$passiu_no_corr_esc3.", 
".$passiu_corr_esc0.", ".$passiu_corr_esc1.", ".$passiu_corr_esc2.", ".$passiu_corr_esc3.", 
".$efectiu_esc0.", ".$efectiu_esc1.", ".$efectiu_esc2.", ".$efectiu_esc3.", 
".$existencies_esc0.", ".$existencies_esc1.", ".$existencies_esc2.", ".$existencies_esc3.", 
".$deutors_com_esc0.", ".$deutors_com_esc1.", ".$deutors_com_esc2.", ".$deutors_com_esc3.", 
".$deuta_ord_esc0.", ".$deuta_ord_esc1.", ".$deuta_ord_esc2.", ".$deuta_ord_esc3.", 
".$res_abans_imp_esc0.", ".$res_abans_imp_esc1.", ".$res_abans_imp_esc2.", ".$res_abans_imp_esc3.", 
".$desp_finan_esc0.", ".$desp_finan_esc1.", ".$desp_finan_esc2.", ".$desp_finan_esc3.", 
".$ebit_esc0.", ".$ebit_esc1.", ".$ebit_esc2.", ".$ebit_esc3.", 
".$xifra_neg_esc0.", ".$xifra_neg_esc1.", ".$xifra_neg_esc2.", ".$xifra_neg_esc3.", 
".$xifra_neg_var_esc0.", ".$xifra_neg_var_esc1.", ".$xifra_neg_var_esc2.", ".$xifra_neg_var_esc3.", 
".$cashflow_esc0.", ".$cashflow_esc1.", ".$cashflow_esc2.", ".$cashflow_esc3." 
)");


if($sql) $last_id = $mysqli->insert_id;
else $last_id= "NULL";

/** CÀLCULS **/

/**alternatives càlculs escenaris **/
$desp_finan_esc0 = abs($desp_finan_esc0);
$desp_finan_esc1 = ($desp_finan_esc1!="NULL" ? abs($desp_finan_esc1) : "NULL");
$desp_finan_esc2 = ($desp_finan_esc2!="NULL" ? abs($desp_finan_esc2) : "NULL");
$desp_finan_esc3 = ($desp_finan_esc3!="NULL" ? abs($desp_finan_esc3) : "NULL");

/**ACTIU TOTAL ***/
$actiu_total_esc1_alt = $actiu_total_esc1;
if ($actiu_total_esc1=="NULL" && $actiu_corr_esc1!=="NULL" && $actiu_no_corr_esc1!=="NULL")
	$actiu_total_esc1_alt = $actiu_corr_esc1 + $actiu_no_corr_esc1;
elseif ($actiu_total_esc1=="NULL" && $patrimoni_net_esc1!=="NULL" && $passiu_corr_esc1!=="NULL" && $passiu_no_corr_esc1!=="NULL")
	$actiu_total_esc1_alt = $patrimoni_net_esc1 + $passiu_corr_esc1 + $passiu_no_corr_esc1;

$actiu_total_esc2_alt = $actiu_total_esc2;
if ($actiu_total_esc2=="NULL" && $actiu_corr_esc2!=="NULL" && $actiu_no_corr_esc2!=="NULL")
	$actiu_total_esc2_alt = $actiu_corr_esc2 + $actiu_no_corr_esc2;
elseif ($actiu_total_esc2=="NULL" && $patrimoni_net_esc2!=="NULL" && $passiu_corr_esc2!=="NULL" && $passiu_no_corr_esc2!=="NULL")
	$actiu_total_esc2_alt = $patrimoni_net_esc2 + $passiu_corr_esc2 + $passiu_no_corr_esc2;

$actiu_total_esc3_alt = $actiu_total_esc3;
if ($actiu_total_esc3=="NULL" && $actiu_corr_esc3!=="NULL" && $actiu_no_corr_esc3!=="NULL")
	$actiu_total_esc3_alt = $actiu_corr_esc3 + $actiu_no_corr_esc3;
elseif ($actiu_total_esc3=="NULL" && $patrimoni_net_esc3!=="NULL" && $passiu_corr_esc3!=="NULL" && $passiu_no_corr_esc3!=="NULL")
	$actiu_total_esc3_alt = $patrimoni_net_esc3 + $passiu_corr_esc3 + $passiu_no_corr_esc3;

/** ACTIU CORRENT **/
$actiu_corr_esc1_alt = $actiu_corr_esc1;
if ($actiu_corr_esc1=="NULL" && $actiu_total_esc1!=="NULL" && $actiu_no_corr_esc1!=="NULL")
	$actiu_corr_esc1_alt = $actiu_total_esc1 - $actiu_no_corr_esc1;
elseif ($actiu_corr_esc1=="NULL" && $patrimoni_net_esc1!=="NULL" && $passiu_corr_esc1!=="NULL" && $passiu_no_corr_esc1!=="NULL" && $actiu_no_corr_esc1!=="NULL")
	$actiu_corr_esc1_alt = $patrimoni_net_esc1 + $passiu_corr_esc1 + $passiu_no_corr_esc1 - $actiu_no_corr_esc1;

$actiu_corr_esc2_alt = $actiu_corr_esc2;
if ($actiu_corr_esc2=="NULL" && $actiu_total_esc2!=="NULL" && $actiu_no_corr_esc2!=="NULL")
	$actiu_corr_esc2_alt = $actiu_total_esc2 - $actiu_no_corr_esc2;
elseif ($actiu_corr_esc2=="NULL" && $patrimoni_net_esc2!=="NULL" && $passiu_corr_esc2!=="NULL" && $passiu_no_corr_esc2!=="NULL" && $actiu_no_corr_esc2!=="NULL")
	$actiu_corr_esc2_alt = $patrimoni_net_esc2 + $passiu_corr_esc2 + $passiu_no_corr_esc2 - $actiu_no_corr_esc2;

$actiu_corr_esc3_alt = $actiu_corr_esc3;
if ($actiu_corr_esc3=="NULL" && $actiu_total_esc3!=="NULL" && $actiu_no_corr_esc3!=="NULL")
	$actiu_corr_esc3_alt = $actiu_total_esc3 - $actiu_no_corr_esc3;
elseif ($actiu_corr_esc3=="NULL" && $patrimoni_net_esc3!=="NULL" && $passiu_corr_esc3!=="NULL" && $passiu_no_corr_esc3!=="NULL" && $actiu_no_corr_esc3!=="NULL")
	$actiu_corr_esc3_alt = $patrimoni_net_esc3 + $passiu_corr_esc3 + $passiu_no_corr_esc3 - $actiu_no_corr_esc3;

/** ACTIU NO CORRENT **/
$actiu_no_corr_esc1_alt = $actiu_no_corr_esc1;
if ($actiu_no_corr_esc1=="NULL" && $actiu_total_esc1!=="NULL" && $actiu_corr_esc1!=="NULL")
	$actiu_no_corr_esc1_alt = $actiu_total_esc1 - $actiu_corr_esc1;
elseif ($actiu_no_corr_esc1=="NULL" && $patrimoni_net_esc1!=="NULL" && $passiu_corr_esc1!=="NULL" && $passiu_no_corr_esc1!=="NULL" && $actiu_corr_esc1!=="NULL")
	$actiu_no_corr_esc1_alt = $patrimoni_net_esc1 + $passiu_corr_esc1 + $passiu_no_corr_esc1 - $actiu_corr_esc1;

$actiu_no_corr_esc2_alt = $actiu_no_corr_esc2;
if ($actiu_no_corr_esc2=="NULL" && $actiu_total_esc2!=="NULL" && $actiu_corr_esc2!=="NULL")
	$actiu_no_corr_esc2_alt = $actiu_total_esc2 - $actiu_corr_esc2;
elseif ($actiu_no_corr_esc2=="NULL" && $patrimoni_net_esc2!=="NULL" && $passiu_corr_esc2!=="NULL" && $passiu_no_corr_esc2!=="NULL" && $actiu_corr_esc2!=="NULL")
	$actiu_no_corr_esc2_alt = $patrimoni_net_esc2 + $passiu_corr_esc2 + $passiu_no_corr_esc2 - $actiu_corr_esc2;

$actiu_no_corr_esc3_alt = $actiu_no_corr_esc3;
if ($actiu_no_corr_esc3=="NULL" && $actiu_total_esc3!=="NULL" && $actiu_corr_esc3!=="NULL")
	$actiu_no_corr_esc3_alt = $actiu_total_esc3 - $actiu_corr_esc3;
elseif ($actiu_no_corr_esc3=="NULL" && $patrimoni_net_esc3!=="NULL" && $passiu_corr_esc3!=="NULL" && $passiu_no_corr_esc3!=="NULL" && $actiu_corr_esc3!=="NULL")
	$actiu_no_corr_esc3_alt = $patrimoni_net_esc3 + $passiu_corr_esc3 + $passiu_no_corr_esc3 - $actiu_corr_esc3;

/** PATRIMONI NET **/
$patrimoni_net_esc1_alt = $patrimoni_net_esc1;
if ($patrimoni_net_esc1=="NULL" && $actiu_total_esc1!=="NULL" && $passiu_corr_esc1!=="NULL" && $passiu_no_corr_esc1!=="NULL")
	$patrimoni_net_esc1_alt = $actiu_total_esc1 - $passiu_corr_esc1 - $passiu_no_corr_esc1;
elseif ($patrimoni_net_esc1=="NULL" && $actiu_corr_esc1!=="NULL" && $passiu_corr_esc1!=="NULL" && $passiu_no_corr_esc1!=="NULL")
	$patrimoni_net_esc1_alt = $actiu_corr_esc1 + $actiu_no_corr_esc1 - $passiu_corr_esc1 - $passiu_no_corr_esc1;

$patrimoni_net_esc2_alt = $patrimoni_net_esc2;
if ($patrimoni_net_esc2=="NULL" && $actiu_total_esc2!=="NULL" && $passiu_corr_esc2!=="NULL" && $passiu_no_corr_esc2!=="NULL")
	$patrimoni_net_esc2_alt = $actiu_total_esc2 - $passiu_corr_esc2 - $passiu_no_corr_esc2;
elseif ($patrimoni_net_esc2=="NULL" && $actiu_corr_esc2!=="NULL" && $passiu_corr_esc2!=="NULL" && $passiu_no_corr_esc2!=="NULL")
	$patrimoni_net_esc2_alt = $actiu_corr_esc2 + $actiu_no_corr_esc2 - $passiu_corr_esc2 - $passiu_no_corr_esc2;

$patrimoni_net_esc3_alt = $patrimoni_net_esc3;
if ($patrimoni_net_esc3=="NULL" && $actiu_total_esc3!=="NULL" && $passiu_corr_esc3!=="NULL" && $passiu_no_corr_esc3!=="NULL")
	$patrimoni_net_esc3_alt = $actiu_total_esc3 - $passiu_corr_esc3 - $passiu_no_corr_esc3;
elseif ($patrimoni_net_esc3=="NULL" && $actiu_corr_esc3!=="NULL" && $passiu_corr_esc3!=="NULL" && $passiu_no_corr_esc3!=="NULL")
	$patrimoni_net_esc3_alt = $actiu_corr_esc3 + $actiu_no_corr_esc3 - $passiu_corr_esc3 - $passiu_no_corr_esc3;

/**PASSIU CORRENT **/
$passiu_corr_esc1_alt = $passiu_corr_esc1;
if ($passiu_corr_esc1=="NULL" && $actiu_total_esc1!=="NULL" && $patrimoni_net_esc1!=="NULL" && $passiu_no_corr_esc1!=="NULL")
	$passiu_corr_esc1_alt = $actiu_total_esc1 - $patrimoni_net_esc1 - $passiu_no_corr_esc1;
elseif ($passiu_corr_esc1=="NULL" && $actiu_corr_esc1!=="NULL" && $actiu_no_corr_esc1!=="NULL" && $patrimoni_net_esc1!=="NULL" && $passiu_no_corr_esc1!=="NULL")
	$passiu_corr_esc1_alt = $actiu_corr_esc1 + $actiu_no_corr_esc1 - $patrimoni_net_esc1 - $passiu_corr_esc1;

$passiu_corr_esc2_alt = $passiu_corr_esc2;
if ($passiu_corr_esc2=="NULL" && $actiu_total_esc2!=="NULL" && $patrimoni_net_esc2!=="NULL" && $passiu_no_corr_esc2!=="NULL")
	$passiu_corr_esc2_alt = $actiu_total_esc2 - $patrimoni_net_esc2 - $passiu_no_corr_esc2;
elseif ($passiu_corr_esc2=="NULL" && $actiu_corr_esc2!=="NULL" && $actiu_no_corr_esc2!=="NULL" && $patrimoni_net_esc2!=="NULL" && $passiu_no_corr_esc2!=="NULL")
	$passiu_corr_esc2_alt = $actiu_corr_esc2 + $actiu_no_corr_esc2 - $patrimoni_net_esc2 - $passiu_corr_esc2;

$passiu_corr_esc3_alt = $passiu_corr_esc3;
if ($passiu_corr_esc3=="NULL" && $actiu_total_esc3!=="NULL" && $patrimoni_net_esc3!=="NULL" && $passiu_no_corr_esc3!=="NULL")
	$passiu_corr_esc3_alt = $actiu_total_esc3 - $patrimoni_net_esc3 - $passiu_no_corr_esc3;
elseif ($passiu_corr_esc3=="NULL" && $actiu_corr_esc3!=="NULL" && $actiu_no_corr_esc3!=="NULL" && $patrimoni_net_esc3!=="NULL" && $passiu_no_corr_esc3!=="NULL")
	$passiu_corr_esc3_alt = $actiu_corr_esc3 + $actiu_no_corr_esc3 - $patrimoni_net_esc3 - $passiu_corr_esc3;

/**PASSIU NO CORR**/ 
$passiu_no_corr_esc1_alt = $passiu_no_corr_esc1;
if ($passiu_no_corr_esc1=="NULL" && $actiu_total_esc1!=="NULL" && $patrimoni_net_esc1!=="NULL" && $passiu_corr_esc1!=="NULL")
	$passiu_no_corr_esc1_alt = $actiu_total_esc1 - $patrimoni_net_esc1 - $passiu_corr_esc1;
elseif ($passiu_no_corr_esc1=="NULL" && $actiu_corr_esc1!=="NULL" && $actiu_no_corr_esc1!=="NULL" && $patrimoni_net_esc1!=="NULL" && $passiu_corr_esc1!=="NULL")
	$passiu_no_corr_esc1_alt = $actiu_corr_esc1 + $actiu_no_corr_esc1 - $patrimoni_net_esc1 - $passiu_corr_esc1;

$passiu_no_corr_esc2_alt = $passiu_no_corr_esc2;
if ($passiu_no_corr_esc2=="NULL" && $actiu_total_esc2!=="NULL" && $patrimoni_net_esc2!=="NULL" && $passiu_corr_esc2!=="NULL")
	$passiu_no_corr_esc2_alt = $actiu_total_esc2 - $patrimoni_net_esc2 - $passiu_corr_esc2;
elseif ($passiu_no_corr_esc2=="NULL" && $actiu_corr_esc2!=="NULL" && $actiu_no_corr_esc2!=="NULL" && $patrimoni_net_esc2!=="NULL" && $passiu_corr_esc2!=="NULL")
	$passiu_no_corr_esc2_alt = $actiu_corr_esc2 + $actiu_no_corr_esc2 - $patrimoni_net_esc2 - $passiu_corr_esc2;

$passiu_no_corr_esc3_alt = $passiu_no_corr_esc3;
if ($passiu_no_corr_esc3=="NULL" && $actiu_total_esc3!=="NULL" && $patrimoni_net_esc3!=="NULL" && $passiu_corr_esc3!=="NULL")
	$passiu_no_corr_esc3_alt = $actiu_total_esc3 - $patrimoni_net_esc3 - $passiu_corr_esc3;
elseif ($passiu_no_corr_esc3=="NULL" && $actiu_corr_esc3!=="NULL" && $actiu_no_corr_esc3!=="NULL" && $patrimoni_net_esc3!=="NULL" && $passiu_corr_esc3!=="NULL")
	$passiu_no_corr_esc3_alt = $actiu_corr_esc3 + $actiu_no_corr_esc3 - $patrimoni_net_esc3 - $passiu_corr_esc3;

/**fi alternatives**/


$palan_operatiu_esc0 = ($xifra_neg_var_esc0== 0 ? 0 : 
						$ebit_esc0 / $xifra_neg_var_esc0);
$palan_operatiu_esc1 = "NULL"; $palan_operatiu_esc2 = "NULL"; $palan_operatiu_esc3 = "NULL"; 
if (($xifra_neg_var_esc1!=="NULL" || $xifra_neg_var_esc1===0)){
	if ($xifra_neg_var_esc1!=0) $palan_operatiu_esc1 = $ebit_esc1 / $xifra_neg_var_esc1;
	elseif ($xifra_neg_var_esc1==0) $palan_operatiu_esc1=0;
}
if (($xifra_neg_var_esc2!=="NULL" || $xifra_neg_var_esc2===0)){
	if ($xifra_neg_var_esc2!=0) $palan_operatiu_esc2 = $ebit_esc2 / $xifra_neg_var_esc2;
	elseif ($xifra_neg_var_esc2==0 && $xifra_neg_var_esc2!=="NULL") $palan_operatiu_esc2=0;
}
if (($xifra_neg_var_esc3!=="NULL" || $xifra_neg_var_esc3===0)){
	if ($xifra_neg_var_esc3!=0) $palan_operatiu_esc3 = $ebit_esc3 / $xifra_neg_var_esc3;
	elseif ($xifra_neg_var_esc3==0 && $xifra_neg_var_esc3!=="NULL") $palan_operatiu_esc3=0;
}

$palan_finan_esc0 = (($res_abans_imp_esc0 + $desp_finan_esc0)===0 || $patrimoni_net_esc0===0 ? 0 : 
					 ($actiu_total_esc0/$patrimoni_net_esc0) * ($res_abans_imp_esc0 / ($res_abans_imp_esc0 + $desp_finan_esc0)));
$palan_finan_esc1 = "NULL"; $palan_finan_esc2 = "NULL"; $palan_finan_esc3 = "NULL"; 
if (($actiu_total_esc1_alt!=="NULL" || $actiu_total_esc1_alt==$actiu_corr_esc0) && ($patrimoni_net_esc1_alt!=="NULL" || $patrimoni_net_esc1_alt===0) 
	&& ($res_abans_imp_esc1!=="NULL" || $res_abans_imp_esc1===0) && ($desp_finan_esc1!=="NULL" || $desp_finan_esc1 ===0)){
	if ($patrimoni_net_esc1_alt!=0 && ($res_abans_imp_esc1 + $desp_finan_esc1)!=0) 
		$palan_finan_esc1 = ($actiu_total_esc1_alt/$patrimoni_net_esc1_alt) * ($res_abans_imp_esc1 / ($res_abans_imp_esc1 + $desp_finan_esc1));
	else $palan_finan_esc1 = 0;
}
if (($actiu_total_esc2_alt!=="NULL" || $actiu_total_esc2_alt==$actiu_corr_esc0) && ($patrimoni_net_esc2_alt!=="NULL" || $patrimoni_net_esc2_alt===0) 
	&& ($res_abans_imp_esc2!=="NULL" || $res_abans_imp_esc2===0) && ($desp_finan_esc2!=="NULL" || $desp_finan_esc2 ===0)){
	if ($patrimoni_net_esc2_alt!=0 && ($res_abans_imp_esc2 + $desp_finan_esc2)!=0) 
		$palan_finan_esc2 = ($actiu_total_esc2_alt/$patrimoni_net_esc2_alt) * ($res_abans_imp_esc2 / ($res_abans_imp_esc2 + $desp_finan_esc2));
	else $palan_finan_esc2 = 0;
}
if (($actiu_total_esc3_alt!=="NULL" || $actiu_total_esc3_alt==$actiu_corr_esc0) && ($patrimoni_net_esc3_alt!=="NULL" || $patrimoni_net_esc3_alt===0) 
	&& ($res_abans_imp_esc3!=="NULL" || $res_abans_imp_esc3===0) && ($desp_finan_esc3!=="NULL" || $desp_finan_esc3 ===0)){
	if ($patrimoni_net_esc3_alt!=0 && ($res_abans_imp_esc3 + $desp_finan_esc3)!=0) 
		$palan_finan_esc3 = ($actiu_total_esc3_alt/$patrimoni_net_esc3_alt) * ($res_abans_imp_esc3 / ($res_abans_imp_esc3 + $desp_finan_esc3));
	else $palan_finan_esc3 = 0;
}



$dif_rent_1 = ($actiu_total_esc0==0 ? 0 : ($res_abans_imp_esc0 + $desp_finan_esc0)/$actiu_total_esc0);
$dif_rent_2 = (($passiu_no_corr_esc0 + $passiu_corr_esc0)==0 ? 0 : $desp_finan_esc0 / ($passiu_no_corr_esc0 + $passiu_corr_esc0));

$dif_rent_esc0 = ($dif_rent_1 - $dif_rent_2)*100;


$dif_rent_esc1 = "NULL"; $dif_rent_esc2 = "NULL"; $dif_rent_esc3 = "NULL"; 
$dif_rent_esc1_1 = "NULL"; $dif_rent_esc1_2 = "NULL"; 
$dif_rent_esc2_1 = "NULL"; $dif_rent_esc2_2 = "NULL"; 
$dif_rent_esc3_1 = "NULL"; $dif_rent_esc3_2 = "NULL"; 
//echo $dif_rent_esc0 . "= " . $dif_rent_1 . "-" . $dif_rent_2 . "///";

if (($res_abans_imp_esc1!=="NULL" || $res_abans_imp_esc1===0) && ($desp_finan_esc1!=="NULL" || $desp_finan_esc1===0) && ($actiu_total_esc1_alt!=="NULL" || $actiu_total_esc1_alt===0) && ($passiu_no_corr_esc1_alt!=="NULL" || $passiu_no_corr_esc1_alt===0) && ($passiu_corr_esc1_alt!=="NULL" || $passiu_corr_esc1_alt===0) ){
	if ($actiu_total_esc1_alt!=="NULL" && $passiu_no_corr_esc1_alt !=="NULL" && $passiu_corr_esc1_alt != "NULL") {
		$dif_rent_esc1_1 = ($actiu_total_esc1_alt===0 && $actiu_total_esc1_alt!=="NULL" ? 0 : ($res_abans_imp_esc1 + $desp_finan_esc1)/$actiu_total_esc1_alt);
		$dif_rent_esc1_2 = (($passiu_no_corr_esc1_alt + $passiu_corr_esc1_alt)===0 && $passiu_no_corr_esc1_alt !=="NULL" && $passiu_corr_esc1_alt != "NULL" ? 0 
							: $desp_finan_esc1 / ($passiu_no_corr_esc1_alt + $passiu_corr_esc1_alt));
		$dif_rent_esc1 = ($dif_rent_esc1_1===0 && $dif_rent_esc1_1!=="NULL" && $dif_rent_esc1_2 == 0 && $dif_rent_esc1_2 != "NULL" ? "NULL" :  ($dif_rent_esc1_1 - $dif_rent_esc1_2)*100);
		
	}
}


if (($res_abans_imp_esc2!=="NULL" || $res_abans_imp_esc2===0) && ($desp_finan_esc2!=="NULL" || $desp_finan_esc2===0) && ($actiu_total_esc2_alt!=="NULL" || $actiu_total_esc2_alt===0) && ($passiu_no_corr_esc2_alt!=="NULL" || $passiu_no_corr_esc2_alt===0) && ($passiu_corr_esc2_alt!=="NULL" || $passiu_corr_esc2_alt===0) ){
	if ($actiu_total_esc2_alt!=="NULL" && $passiu_no_corr_esc2_alt !=="NULL" && $passiu_corr_esc2_alt != "NULL") {
		$dif_rent_esc2_1 = ($actiu_total_esc2_alt===0 && $actiu_total_esc2_alt!=="NULL" ? 0 : ($res_abans_imp_esc2 + $desp_finan_esc2)/$actiu_total_esc2_alt);
		$dif_rent_esc2_2 = (($passiu_no_corr_esc2_alt + $passiu_corr_esc2_alt)===0 && $passiu_no_corr_esc2_alt !=="NULL" && $passiu_corr_esc2_alt != "NULL" ? 0 
							: $desp_finan_esc2 / ($passiu_no_corr_esc2_alt + $passiu_corr_esc2_alt));
		$dif_rent_esc2 = ($dif_rent_esc2_1===0 && $dif_rent_esc2_1!=="NULL" && $dif_rent_esc2_2 == 0 && $dif_rent_esc2_2 != "NULL" ? "NULL" :  ($dif_rent_esc2_1 - $dif_rent_esc2_2)*100);
		
	}
}

if (($res_abans_imp_esc3!=="NULL" || $res_abans_imp_esc3===0) && ($desp_finan_esc3!=="NULL" || $desp_finan_esc3===0) && ($actiu_total_esc3_alt!=="NULL" || $actiu_total_esc3_alt===0) && ($passiu_no_corr_esc3_alt!=="NULL" || $passiu_no_corr_esc3_alt===0) && ($passiu_corr_esc3_alt!=="NULL" || $passiu_corr_esc3_alt===0) ){
	if ($actiu_total_esc3_alt!=="NULL" && $passiu_no_corr_esc3_alt !=="NULL" && $passiu_corr_esc3_alt != "NULL") {
		$dif_rent_esc3_1 = ($actiu_total_esc3_alt===0 && $actiu_total_esc3_alt!=="NULL" ? 0 : ($res_abans_imp_esc3 + $desp_finan_esc3)/$actiu_total_esc3_alt);
		$dif_rent_esc3_2 = (($passiu_no_corr_esc3_alt + $passiu_corr_esc3_alt)===0 && $passiu_no_corr_esc3_alt !=="NULL" && $passiu_corr_esc3_alt != "NULL" ? 0 
							: $desp_finan_esc3 / ($passiu_no_corr_esc3_alt + $passiu_corr_esc3_alt));
		$dif_rent_esc3 = ($dif_rent_esc3_1===0 && $dif_rent_esc3_1!=="NULL" && $dif_rent_esc3_2 == 0 && $dif_rent_esc3_2 != "NULL" ? "NULL" :  ($dif_rent_esc3_1 - $dif_rent_esc3_2)*100);
		
	}
}

//echo $dif_rent_esc1 . " // " . $dif_rent_esc2 . " // " . $dif_rent_esc3 . " // ";



$carga_finan_esc0 = (($res_abans_imp_esc0 + $desp_finan_esc0)===0 ? 0 :
					 $res_abans_imp_esc0 / ($res_abans_imp_esc0 + $desp_finan_esc0) * 100);
$carga_finan_esc1 = "NULL"; $carga_finan_esc2 = "NULL"; $carga_finan_esc3 = "NULL"; 
if (($res_abans_imp_esc1!=="NULL" || $res_abans_imp_esc1===0)  && ($desp_finan_esc1!=="NULL" || $desp_finan_esc1===0)){
	if ($res_abans_imp_esc1 + $desp_finan_esc1!=0) $carga_finan_esc1 = $res_abans_imp_esc1 / ($res_abans_imp_esc1 + $desp_finan_esc1) * 100;
	elseif ($res_abans_imp_esc1 + $desp_finan_esc1==0) $carga_finan_esc1 = 0;
}
if (($res_abans_imp_esc2!=="NULL" || $res_abans_imp_esc2===0)  && ($desp_finan_esc2!=="NULL" || $desp_finan_esc2===0)){
	if ($res_abans_imp_esc2 + $desp_finan_esc2!=0) $carga_finan_esc2 = $res_abans_imp_esc2 / ($res_abans_imp_esc2 + $desp_finan_esc2) * 100;
	elseif ($res_abans_imp_esc2 + $desp_finan_esc2==0) $carga_finan_esc2 = 0;
}
if (($res_abans_imp_esc3!=="NULL" || $res_abans_imp_esc3===0)  && ($desp_finan_esc3!=="NULL" || $desp_finan_esc3===0)){
	if ($res_abans_imp_esc3 + $desp_finan_esc3!=0) $carga_finan_esc3 = $res_abans_imp_esc3 / ($res_abans_imp_esc3 + $desp_finan_esc3) * 100;
	elseif ($res_abans_imp_esc3 + $desp_finan_esc3==0) $carga_finan_esc3 = 0;
}

$auto_finan_esc0 = ($actiu_total_esc0==0 ? 0 : 
					$patrimoni_net_esc0 / $actiu_total_esc0*100);
$auto_finan_esc1 = "NULL"; $auto_finan_esc2 = "NULL"; $auto_finan_esc3 = "NULL"; 
if(($patrimoni_net_esc1_alt!=="NULL" || $patrimoni_net_esc1_alt===0) && ($actiu_total_esc1_alt!=="NULL" || $actiu_total_esc1_alt===0)) {
	if ($actiu_total_esc1_alt != 0) $auto_finan_esc1 = $patrimoni_net_esc1_alt / $actiu_total_esc1_alt*100;
	elseif ($actiu_total_esc1_alt == 0 && $actiu_total_esc1_alt!=="NULL") $auto_finan_esc1 = 0;
}
if(($patrimoni_net_esc2_alt!=="NULL" || $patrimoni_net_esc2_alt===0) && ($actiu_total_esc2_alt!=="NULL" || $actiu_total_esc2_alt===0)) {
	if ($actiu_total_esc2_alt != 0) $auto_finan_esc2 = $patrimoni_net_esc2_alt / $actiu_total_esc2_alt*100;
	elseif ($actiu_total_esc2_alt == 0 && $actiu_total_esc2_alt!=="NULL") $auto_finan_esc2 = 0;
}
if(($patrimoni_net_esc3_alt!=="NULL" || $patrimoni_net_esc3_alt===0) && ($actiu_total_esc3_alt!=="NULL" || $actiu_total_esc3_alt===0)) {
	if ($actiu_total_esc3_alt != 0) $auto_finan_esc3 = $patrimoni_net_esc3_alt / $actiu_total_esc3_alt*100;
	elseif ($actiu_total_esc3_alt == 0 && $actiu_total_esc3_alt!=="NULL") $auto_finan_esc3 = 0;
}


$endeutament_esc0 = ($patrimoni_net_esc0==0 ? 0 : 
					 $actiu_total_esc0 / $patrimoni_net_esc0);
$endeutament_esc1 = "NULL"; $endeutament_esc2 = "NULL"; $endeutament_esc3 = "NULL"; 
if(($actiu_total_esc1_alt!=="NULL" || $actiu_total_esc1_alt===0) && ($patrimoni_net_esc1_alt!=="NULL" || $patrimoni_net_esc1_alt===0) ){
	if ($patrimoni_net_esc1_alt != 0) $endeutament_esc1 = $actiu_total_esc1_alt / $patrimoni_net_esc1_alt;
	elseif ($patrimoni_net_esc1_alt == 0 && $patrimoni_net_esc1_alt!=="NULL") $endeutament_esc1 = 0;
}
if(($actiu_total_esc2_alt!=="NULL" || $actiu_total_esc2_alt===0) && ($patrimoni_net_esc2_alt!=="NULL" || $patrimoni_net_esc2_alt===0) ){
	if ($patrimoni_net_esc2_alt != 0) $endeutament_esc2 = $actiu_total_esc2_alt / $patrimoni_net_esc2_alt;
	elseif ($patrimoni_net_esc2_alt == 0 && $patrimoni_net_esc2_alt!=="NULL") $endeutament_esc2 = 0;
}
if(($actiu_total_esc3_alt!=="NULL" || $actiu_total_esc3_alt===0) && ($patrimoni_net_esc3_alt!=="NULL" || $patrimoni_net_esc3_alt===0) ){
	if ($patrimoni_net_esc3_alt != 0) $endeutament_esc3 = $actiu_total_esc3_alt / $patrimoni_net_esc3_alt;
	elseif ($patrimoni_net_esc3_alt == 0 && $patrimoni_net_esc3_alt!=="NULL") $endeutament_esc3 = 0;
}


$obligacions_lp_esc0 = (($patrimoni_net_esc0 + $passiu_no_corr_esc0 + $passiu_corr_esc0)===0 ? 0 : 
						$passiu_no_corr_esc0 / ($patrimoni_net_esc0 + $passiu_no_corr_esc0 + $passiu_corr_esc0) * 100);
$obligacions_lp_esc1 = "NULL"; $obligacions_lp_esc2 = "NULL"; $obligacions_lp_esc3 = "NULL"; 
if (($passiu_no_corr_esc1_alt!=="NULL" || $passiu_no_corr_esc1_alt===0) && ($patrimoni_net_esc1_alt!=="NULL" || $patrimoni_net_esc1_alt===0) && ($passiu_corr_esc1_alt!=="NULL" || $passiu_corr_esc1_alt)){
	if (($patrimoni_net_esc1_alt + $passiu_no_corr_esc1_alt + $passiu_corr_esc1_alt)!=0) 
		$obligacions_lp_esc1 = $passiu_no_corr_esc1_alt / ($patrimoni_net_esc1_alt + $passiu_no_corr_esc1_alt + $passiu_corr_esc1_alt) * 100;
	elseif ($patrimoni_net_esc1_alt + $passiu_no_corr_esc1_alt + $passiu_corr_esc1_alt==0)  $obligacions_lp_esc1 = 0;
}
if (($passiu_no_corr_esc2_alt!=="NULL" || $passiu_no_corr_esc2_alt===0) && ($patrimoni_net_esc2_alt!=="NULL" || $patrimoni_net_esc2_alt===0) && ($passiu_corr_esc2_alt!=="NULL" || $passiu_corr_esc2_alt)){
	if (($patrimoni_net_esc2_alt + $passiu_no_corr_esc2_alt + $passiu_corr_esc2_alt)!=0) 
		$obligacions_lp_esc2 = $passiu_no_corr_esc2_alt / ($patrimoni_net_esc2_alt + $passiu_no_corr_esc2_alt + $passiu_corr_esc2_alt) * 100;
	elseif ($patrimoni_net_esc2_alt + $passiu_no_corr_esc2_alt + $passiu_corr_esc2_alt==0)  $obligacions_lp_esc2 = 0;
}
if (($passiu_no_corr_esc3_alt!=="NULL" || $passiu_no_corr_esc3_alt===0) && ($patrimoni_net_esc3_alt!=="NULL" || $patrimoni_net_esc3_alt===0) && ($passiu_corr_esc3_alt!=="NULL" || $passiu_corr_esc3_alt)){
	if (($patrimoni_net_esc3_alt + $passiu_no_corr_esc3_alt + $passiu_corr_esc3_alt)!=0) 
		$obligacions_lp_esc3 = $passiu_no_corr_esc3_alt / ($patrimoni_net_esc3_alt + $passiu_no_corr_esc3_alt + $passiu_corr_esc3_alt) * 100;
	elseif ($patrimoni_net_esc3_alt + $passiu_no_corr_esc3_alt + $passiu_corr_esc3_alt==0)  $obligacions_lp_esc3 = 0;
}

//echo "hola -->" . $passiu_no_corr_esc1_alt . "----";

$fons_maniobra_esc0 = ($actiu_no_corr_esc0==0 ? 0 :
					   ($patrimoni_net_esc0 + $passiu_no_corr_esc0) / $actiu_no_corr_esc0);
$fons_maniobra_esc1 = "NULL"; $fons_maniobra_esc2 = "NULL"; $fons_maniobra_esc3 = "NULL"; 
if(($patrimoni_net_esc1_alt!=="NULL" || $patrimoni_net_esc1_alt ===0) && ($passiu_no_corr_esc1_alt!=="NULL" || $passiu_no_corr_esc1_alt ===0) && ($actiu_no_corr_esc1_alt!=="NULL" || $actiu_no_corr_esc1_alt===0)){
	if ($actiu_no_corr_esc1_alt>0 || $actiu_no_corr_esc1_alt<0) $fons_maniobra_esc1 = ($patrimoni_net_esc1_alt + $passiu_no_corr_esc1_alt) / $actiu_no_corr_esc1_alt;
	elseif ($actiu_no_corr_esc1_alt==0) $fons_maniobra_esc1 = 0;
}
if(($patrimoni_net_esc2_alt!=="NULL" || $patrimoni_net_esc2_alt ===0) && ($passiu_no_corr_esc2_alt!=="NULL" || $passiu_no_corr_esc2_alt ===0) && ($actiu_no_corr_esc2_alt!=="NULL" || $actiu_no_corr_esc2_alt===0)){
	if ($actiu_no_corr_esc2_alt!=0) $fons_maniobra_esc2 = ($patrimoni_net_esc2_alt + $passiu_no_corr_esc2_alt) / $actiu_no_corr_esc2_alt;
	elseif ($actiu_no_corr_esc2_alt==0) $fons_maniobra_esc2 = 0;
}
if(($patrimoni_net_esc3_alt!=="NULL" || $patrimoni_net_esc3_alt ===0) && ($passiu_no_corr_esc3_alt!=="NULL" || $passiu_no_corr_esc3_alt ===0) && ($actiu_no_corr_esc3_alt!=="NULL" || $actiu_no_corr_esc3_alt===0)){
	if ($actiu_no_corr_esc3_alt!=0) $fons_maniobra_esc3 = ($patrimoni_net_esc3_alt + $passiu_no_corr_esc3_alt) / $actiu_no_corr_esc3_alt;
	elseif ($actiu_no_corr_esc3_alt==0) $fons_maniobra_esc3 = 0;
}


$ratio_caixa_esc0 = ($passiu_corr_esc0==0 ? 0 : 
					 $efectiu_esc0 / $passiu_corr_esc0);
$ratio_caixa_esc1 = "NULL"; $ratio_caixa_esc2 = "NULL"; $ratio_caixa_esc3 = "NULL"; 
if (($efectiu_esc1!=="NULL" || $efectiu_esc1===0) && ($passiu_corr_esc1_alt!=="NULL" || $passiu_corr_esc1_alt===0)){
	if ($passiu_corr_esc1_alt != 0) $ratio_caixa_esc1 = $efectiu_esc1 / $passiu_corr_esc1_alt;
	elseif ($passiu_corr_esc1_alt ==0) $ratio_caixa_esc1 = 0;
}
if (($efectiu_esc2!=="NULL" || $efectiu_esc2===0) && ($passiu_corr_esc2_alt!=="NULL" || $passiu_corr_esc2_alt===0)){
	if ($passiu_corr_esc2_alt!=0) $ratio_caixa_esc2 = $efectiu_esc2 / $passiu_corr_esc2_alt;
	elseif ($passiu_corr_esc2_alt ==0) $ratio_caixa_esc2 = 0;
}
if (($efectiu_esc3!=="NULL" || $efectiu_esc3===0) && ($passiu_corr_esc3_alt!=="NULL" || $passiu_corr_esc3_alt===0)){
	if ($passiu_corr_esc3_alt!=0) $ratio_caixa_esc3 = $efectiu_esc3 / $passiu_corr_esc3_alt;
	elseif ($passiu_corr_esc3_alt ==0) $ratio_caixa_esc3 = 0;
}


$test_acid_esc0 = ($passiu_corr_esc0==0 ? 0 : 
				   ($actiu_corr_esc0 - $existencies_esc0) / $passiu_corr_esc0);
$test_acid_esc1 = "NULL"; $test_acid_esc2 = "NULL"; $test_acid_esc3 = "NULL"; 

if (($actiu_corr_esc1_alt!=="NULL" || $actiu_corr_esc1_alt ===0 ) && ($existencies_esc1!=="NULL" || $existencies_esc1===0) && ($passiu_corr_esc1_alt!=="NULL" || $passiu_corr_esc1_alt===0)){
	if (($passiu_corr_esc1_alt != 0))	$test_acid_esc1 = ($actiu_corr_esc1_alt - $existencies_esc1) / $passiu_corr_esc1_alt;
	elseif ($passiu_corr_esc1_alt == 0 && $passiu_corr_esc1_alt!=="NULL") $test_acid_esc1 = 0;
}
if (($actiu_corr_esc2_alt!=="NULL" || $actiu_corr_esc2_alt ===0 ) && ($existencies_esc2!=="NULL" || $existencies_esc2===0) && ($passiu_corr_esc2_alt!=="NULL" || $passiu_corr_esc2_alt===0)){
	if (($passiu_corr_esc2_alt != 0))	$test_acid_esc2 = ($actiu_corr_esc2_alt - $existencies_esc2) / $passiu_corr_esc2_alt;
	elseif ($passiu_corr_esc2_alt == 0 && $passiu_corr_esc2_alt!=="NULL") $test_acid_esc2 = 0;
}
if (($actiu_corr_esc3_alt!=="NULL" || $actiu_corr_esc3_alt ===0 ) && ($existencies_esc3!=="NULL" || $existencies_esc3===0) && ($passiu_corr_esc3_alt!=="NULL" || $passiu_corr_esc3_alt===0)){
	if (($passiu_corr_esc3_alt != 0))	$test_acid_esc3 = ($actiu_corr_esc3_alt - $existencies_esc3) / $passiu_corr_esc3_alt;
	elseif ($passiu_corr_esc3_alt == 0 && $passiu_corr_esc3_alt!=="NULL") $test_acid_esc3 = 0;
}


$mitja_cobra_esc0 = ($xifra_neg_esc0==0 ? 0 : 
					 $deutors_com_esc0 / $xifra_neg_esc0 * 360);
$mitja_cobra_esc1 = "NULL"; $mitja_cobra_esc2 = "NULL"; $mitja_cobra_esc3 = "NULL"; 
if (($deutors_com_esc1!=="NULL" || $deutors_com_esc1===0) && ($xifra_neg_esc1!=="NULL" || $xifra_neg_esc1===0)) {
	if ($xifra_neg_esc1 != 0) $mitja_cobra_esc1 = $deutors_com_esc1 / $xifra_neg_esc1 * 360;
	elseif ($xifra_neg_esc1 == 0 && $xifra_neg_esc1!=="NULL") $mitja_cobra_esc1 = 0;
}
if (($deutors_com_esc2!=="NULL" || $deutors_com_esc2===0) && ($xifra_neg_esc2!=="NULL" || $xifra_neg_esc2===0)) {
	if ($xifra_neg_esc2 != 0) $mitja_cobra_esc2 = $deutors_com_esc2 / $xifra_neg_esc2 * 360;
	elseif ($xifra_neg_esc2 == 0 && $xifra_neg_esc2!=="NULL") $mitja_cobra_esc2 = 0;
}
if (($deutors_com_esc3!=="NULL" || $deutors_com_esc3===0) && ($xifra_neg_esc3!=="NULL" || $xifra_neg_esc3===0)) {
	if ($xifra_neg_esc3 != 0) $mitja_cobra_esc3 = $deutors_com_esc3 / $xifra_neg_esc3 * 360;
	elseif ($xifra_neg_esc3 == 0 && $xifra_neg_esc3!=="NULL") $mitja_cobra_esc3 = 0;
}


$liquiditat_esc0 = ($passiu_corr_esc0==0 ? 0 : 
					$actiu_corr_esc0 / $passiu_corr_esc0);
$liquiditat_esc1 = "NULL"; $liquiditat_esc2 = "NULL"; $liquiditat_esc3 = "NULL"; 
if(($actiu_corr_esc1_alt!=="NULL" || $actiu_corr_esc1_alt ===0) && ($passiu_corr_esc1_alt!=="NULL" || $passiu_corr_esc1_alt===0)){
	if ($passiu_corr_esc1_alt != 0) $liquiditat_esc1 = $actiu_corr_esc1_alt / $passiu_corr_esc1_alt;
	elseif ($passiu_corr_esc1_alt == 0 && $passiu_corr_esc1_alt!=="NULL") $liquiditat_esc1 = 0;
}
if(($actiu_corr_esc2_alt!=="NULL" || $actiu_corr_esc2_alt ===0) && ($passiu_corr_esc2_alt!=="NULL" || $passiu_corr_esc2_alt===0)){
	if ($passiu_corr_esc2_alt != 0) $liquiditat_esc2 = $actiu_corr_esc2_alt / $passiu_corr_esc2_alt;
	elseif ($passiu_corr_esc2_alt == 0 && $passiu_corr_esc2_alt!=="NULL") $liquiditat_esc2 = 0;
}
if(($actiu_corr_esc3_alt!=="NULL" || $actiu_corr_esc3_alt ===0) && ($passiu_corr_esc3_alt!=="NULL" || $passiu_corr_esc3_alt===0)){
	if ($passiu_corr_esc3_alt != 0) $liquiditat_esc3 = $actiu_corr_esc3_alt / $passiu_corr_esc3_alt;
	elseif ($passiu_corr_esc3_alt == 0 && $passiu_corr_esc3_alt!=="NULL") $liquiditat_esc3 = 0;
}


$rati_deute_esc0 = (($patrimoni_net_esc0 + $passiu_corr_esc0 + $passiu_no_corr_esc0)==0 ? 0 : 
					($passiu_corr_esc0 + $passiu_no_corr_esc0) / ($patrimoni_net_esc0 + $passiu_corr_esc0 + $passiu_no_corr_esc0) * 100);
$rati_deute_esc1 = "NULL"; $rati_deute_esc2 = "NULL"; $rati_deute_esc3 = "NULL"; 
if (($passiu_corr_esc1_alt!=="NULL" || $passiu_corr_esc1_alt===0) && ($passiu_no_corr_esc1_alt!=="NULL" || $passiu_no_corr_esc1_alt ===0) && ($patrimoni_net_esc1_alt!=="NULL" || $patrimoni_net_esc1_alt ===0)){
	if (($patrimoni_net_esc1_alt + $passiu_corr_esc1_alt + $passiu_no_corr_esc1_alt)!=0) 
		$rati_deute_esc1 = ($passiu_corr_esc1_alt + $passiu_no_corr_esc1_alt) / ($patrimoni_net_esc1_alt + $passiu_corr_esc1_alt + $passiu_no_corr_esc1_alt) * 100;
	elseif (($patrimoni_net_esc1_alt + $passiu_corr_esc1_alt + $passiu_no_corr_esc1_alt)===0 && 
		   $patrimoni_net_esc1_alt!= "NULL" && $passiu_corr_esc1_alt!=="NULL" && $passiu_no_corr_esc1_alt != "NULL") $rati_deute_esc1 = 0;
}
if (($passiu_corr_esc2_alt!=="NULL" || $passiu_corr_esc2_alt===0) && ($passiu_no_corr_esc2_alt!=="NULL" || $passiu_no_corr_esc2_alt ===0) && ($patrimoni_net_esc2_alt!=="NULL" || $patrimoni_net_esc2_alt ===0)){
	if (($patrimoni_net_esc2_alt + $passiu_corr_esc2_alt + $passiu_no_corr_esc2_alt)!=0) 
		$rati_deute_esc2 = ($passiu_corr_esc2_alt + $passiu_no_corr_esc2_alt) / ($patrimoni_net_esc2_alt + $passiu_corr_esc2_alt + $passiu_no_corr_esc2_alt) * 100;
	elseif (($patrimoni_net_esc2_alt + $passiu_corr_esc2_alt + $passiu_no_corr_esc2_alt)===0 && 
		   $patrimoni_net_esc2_alt!= "NULL" && $passiu_corr_esc2_alt!=="NULL" && $passiu_no_corr_esc2_alt != "NULL") $rati_deute_esc2 = 0;
}
if (($passiu_corr_esc3_alt!=="NULL" || $passiu_corr_esc3_alt===0) && ($passiu_no_corr_esc3_alt!=="NULL" || $passiu_no_corr_esc3_alt ===0) && ($patrimoni_net_esc3_alt!=="NULL" || $patrimoni_net_esc3_alt ===0)){
	if (($patrimoni_net_esc3_alt + $passiu_corr_esc3_alt + $passiu_no_corr_esc3_alt)!=0) 
		$rati_deute_esc3 = ($passiu_corr_esc3_alt + $passiu_no_corr_esc3_alt) / ($patrimoni_net_esc3_alt + $passiu_corr_esc3_alt + $passiu_no_corr_esc3_alt) * 100;
	elseif (($patrimoni_net_esc3_alt + $passiu_corr_esc3_alt + $passiu_no_corr_esc3_alt)===0 && 
		   $patrimoni_net_esc3_alt!= "NULL" && $passiu_corr_esc3_alt!=="NULL" && $passiu_no_corr_esc3_alt != "NULL") $rati_deute_esc3 = 0;
}


$cobertura_inter_esc0 = ($desp_finan_esc0==0 ? 0 :
						 ($res_abans_imp_esc0 + $desp_finan_esc0) / $desp_finan_esc0);
$cobertura_inter_esc1 = "NULL"; $cobertura_inter_esc2 = "NULL"; $cobertura_inter_esc3 = "NULL"; 
if(($res_abans_imp_esc1!=="NULL" || $res_abans_imp_esc1===0) && ($desp_finan_esc1!=="NULL" || $desp_finan_esc1 ===0)) {
	if ($desp_finan_esc1!=0) $cobertura_inter_esc1 = ($res_abans_imp_esc1 + $desp_finan_esc1) / $desp_finan_esc1;
	elseif ($desp_finan_esc1==0) $cobertura_inter_esc1 = 0;
}
if(($res_abans_imp_esc2!=="NULL" ||$res_abans_imp_esc2===0) && ($desp_finan_esc2!=="NULL" || $desp_finan_esc2 ===0)) {
	if ($desp_finan_esc2!=0) $cobertura_inter_esc2 = ($res_abans_imp_esc2 + $desp_finan_esc2) / $desp_finan_esc2;
	elseif ($desp_finan_esc2==0) $cobertura_inter_esc2 = 0;
}

if(($res_abans_imp_esc3!=="NULL" ||$res_abans_imp_esc3===0) && ($desp_finan_esc3!=="NULL" || $desp_finan_esc3 ===0)) {
	if ($desp_finan_esc3!=0) $cobertura_inter_esc3 = ($res_abans_imp_esc3 + $desp_finan_esc3) / $desp_finan_esc3;
	elseif ($desp_finan_esc3==0) $cobertura_inter_esc3 = 0;
}


$cobertura_deuta_esc0 = ($cashflow_esc0==0 ? 0 : 
						 $deuta_ord_esc0 / $cashflow_esc0);
$cobertura_deuta_esc1 = "NULL"; $cobertura_deuta_esc2 = "NULL"; $cobertura_deuta_esc3 = "NULL"; 
if (($deuta_ord_esc1!=="NULL" || $deuta_ord_esc1===0) && ($cashflow_esc1!=="NULL" || $cashflow_esc1==0)){
	if ($cashflow_esc1!=0) $cobertura_deuta_esc1 = $deuta_ord_esc1 / $cashflow_esc1;
	elseif ($cashflow_esc1==0) $cobertura_deuta_esc1 = 0;
}
if (($deuta_ord_esc2!=="NULL" || $deuta_ord_esc2===0) && ($cashflow_esc2!=="NULL" || $cashflow_esc2==0)){
	if ($cashflow_esc2!=0) $cobertura_deuta_esc2 = $deuta_ord_esc2 / $cashflow_esc2;
	elseif ($cashflow_esc2==0) $cobertura_deuta_esc2 = 0;
}
if (($deuta_ord_esc3!=="NULL" || $deuta_ord_esc3===0) && ($cashflow_esc3!=="NULL" || $cashflow_esc3==0)){
	if ($cashflow_esc3!=0) $cobertura_deuta_esc3 = $deuta_ord_esc3 / $cashflow_esc3;
	elseif ($cashflow_esc3==0) $cobertura_deuta_esc3 = 0;
}


$solvencia_esc0 = (($passiu_corr_esc0 + $passiu_no_corr_esc0)== 0 ? 0 : 
				   $actiu_total_esc0 / ($passiu_corr_esc0 + $passiu_no_corr_esc0));
$solvencia_esc1 = "NULL"; $solvencia_esc2 = "NULL"; $solvencia_esc3 = "NULL"; 
if (($actiu_total_esc1_alt!=="NULL" || $actiu_total_esc1_alt===0) && ($passiu_corr_esc1_alt!=="NULL" || $passiu_corr_esc1_alt ===0) && ($passiu_no_corr_esc1_alt!=="NULL" || $passiu_no_corr_esc1_alt===0)){
	if (($passiu_corr_esc1_alt + $passiu_no_corr_esc1_alt) != 0) $solvencia_esc1 = $actiu_total_esc1_alt / ($passiu_corr_esc1_alt + $passiu_no_corr_esc1_alt);
	elseif (($passiu_corr_esc1_alt + $passiu_no_corr_esc1_alt) == 0 && $passiu_corr_esc1_alt!=="NULL" && $passiu_no_corr_esc1_alt!=="NULL") $solvencia_esc1 = 0;
}
if (($actiu_total_esc2_alt!=="NULL" || $actiu_total_esc2_alt===0) && ($passiu_corr_esc2_alt!=="NULL" || $passiu_corr_esc2_alt ===0) && ($passiu_no_corr_esc2_alt!=="NULL" || $passiu_no_corr_esc2_alt===0)){
	if (($passiu_corr_esc2_alt + $passiu_no_corr_esc2_alt) != 0) $solvencia_esc2 = $actiu_total_esc2_alt / ($passiu_corr_esc2_alt + $passiu_no_corr_esc2_alt);
	elseif (($passiu_corr_esc2_alt + $passiu_no_corr_esc2_alt) == 0 && $passiu_corr_esc2_alt!=="NULL" && $passiu_no_corr_esc2_alt!=="NULL") $solvencia_esc2 = 0;
}
if (($actiu_total_esc3_alt!=="NULL" || $actiu_total_esc3_alt===0) && ($passiu_corr_esc3_alt!=="NULL" || $passiu_corr_esc3_alt ===0) && ($passiu_no_corr_esc3_alt!=="NULL" || $passiu_no_corr_esc3_alt===0)){
	if (($passiu_corr_esc3_alt + $passiu_no_corr_esc3_alt) != 0) $solvencia_esc3 = $actiu_total_esc3_alt / ($passiu_corr_esc3_alt + $passiu_no_corr_esc3_alt);
	elseif (($passiu_corr_esc3_alt + $passiu_no_corr_esc3_alt) == 0 && $passiu_corr_esc3_alt!=="NULL" && $passiu_no_corr_esc3_alt!=="NULL") $solvencia_esc3 = 0;
}

/*echo "ESCENARIO 0 --> " . $desc_esc0;
echo "<br/>Apalancamiento operativo: " .  $palan_operatiu_esc0 . 
	"<br/> Apalancamiento financiero: " . $palan_finan_esc0. 
	"<br/> Diferencial rentabilidad-coste financiero: " . $dif_rent_esc0 . 
	"<br/> Coeficiente de carga financiera: " . $carga_finan_esc0 .
	"<br/> Autonomía financiera: " . $auto_finan_esc0 .
	"<br/> Endeudamiento: " . $endeutament_esc0 .
	"<br/> Obligaciones a largo plazo: " . $obligacions_lp_esc0 .
	"<br/> Fondo de maniobra: " . $fons_maniobra_esc0 .
	"<br/> Ratio de caja: " . $ratio_caixa_esc0 .
	"<br/> Test ácido: " . $test_acid_esc0 .
	"<br/> Periodo medio de cobro: " . $mitja_cobra_esc0 .
	"<br/> Liquidez: " . $liquiditat_esc0 .
	"<br/> Ratio deuda/capital: " . $rati_deute_esc0 .
	"<br/> Cobertura de intereses: " . $cobertura_inter_esc0 .
	"<br/> Cobertura de la deuda: " . $cobertura_deuta_esc0 .
	"<br/> Solvencia: " . $solvencia_esc0;

echo "<br><br><br>ESCENARIO 1 --> " . $desc_esc1;
echo "<br/>Apalancamiento operativo: " .  $palan_operatiu_esc1 . 
	"<br/> Apalancamiento financiero: " . $palan_finan_esc1. 
	"<br/> Diferencial rentabilidad-coste financiero: " . $dif_rent_esc1 . 
	"<br/> Coeficiente de carga financiera: " . $carga_finan_esc1 .
	"<br/> Autonomía financiera: " . $auto_finan_esc1 .
	"<br/> Endeudamiento: " . $endeutament_esc1 .
	"<br/> Obligaciones a largo plazo: " . $obligacions_lp_esc1 .
	"<br/> Fondo de maniobra: " . $fons_maniobra_esc1 .
	"<br/> Ratio de caja: " . $ratio_caixa_esc1 .
	"<br/> Test ácido: " . $test_acid_esc1 .
	"<br/> Periodo medio de cobro: " . $mitja_cobra_esc1 .
	"<br/> Liquidez: " . $liquiditat_esc1 .
	"<br/> Ratio deuda/capital: " . $rati_deute_esc1 .
	"<br/> Cobertura de intereses: " . $cobertura_inter_esc1 .
	"<br/> Cobertura de la deuda: " . $cobertura_deuta_esc1 .
	"<br/> Solvencia: " . $solvencia_esc1;

echo "<br><br><br>ESCENARIO 2 --> " . $desc_esc2;
echo "<br/>Apalancamiento operativo: " .  $palan_operatiu_esc2 . 
	"<br/> Apalancamiento financiero: " . $palan_finan_esc2. 
	"<br/> Diferencial rentabilidad-coste financiero: " . $dif_rent_esc2 . 
	"<br/> Coeficiente de carga financiera: " . $carga_finan_esc2 .
	"<br/> Autonomía financiera: " . $auto_finan_esc2 .
	"<br/> Endeudamiento: " . $endeutament_esc2 .
	"<br/> Obligaciones a largo plazo: " . $obligacions_lp_esc2 .
	"<br/> Fondo de maniobra: " . $fons_maniobra_esc2 .
	"<br/> Ratio de caja: " . $ratio_caixa_esc2 .
	"<br/> Test ácido: " . $test_acid_esc2 .
	"<br/> Periodo medio de cobro: " . $mitja_cobra_esc2 .
	"<br/> Liquidez: " . $liquiditat_esc2 .
	"<br/> Ratio deuda/capital: " . $rati_deute_esc2 .
	"<br/> Cobertura de intereses: " . $cobertura_inter_esc2 .
	"<br/> Cobertura de la deuda: " . $cobertura_deuta_esc2 .
	"<br/> Solvencia: " . $solvencia_esc2;

echo "<br><br><br>ESCENARIO 3 --> " . $desc_esc3;
echo "<br/>Apalancamiento operativo: " .  $palan_operatiu_esc3 . 
	"<br/> Apalancamiento financiero: " . $palan_finan_esc3. 
	"<br/> Diferencial rentabilidad-coste financiero: " . $dif_rent_esc3 . 
	"<br/> Coeficiente de carga financiera: " . $carga_finan_esc3 .
	"<br/> Autonomía financiera: " . $auto_finan_esc3 .
	"<br/> Endeudamiento: " . $endeutament_esc3 .
	"<br/> Obligaciones a largo plazo: " . $obligacions_lp_esc3 .
	"<br/> Fondo de maniobra: " . $fons_maniobra_esc3 .
	"<br/> Ratio de caja: " . $ratio_caixa_esc3 .
	"<br/> Test ácido: " . $test_acid_esc3 .
	"<br/> Periodo medio de cobro: " . $mitja_cobra_esc3 .
	"<br/> Liquidez: " . $liquiditat_esc3 .
	"<br/> Ratio deuda/capital: " . $rati_deute_esc3 .
	"<br/> Cobertura de intereses: " . $cobertura_inter_esc3 .
	"<br/> Cobertura de la deuda: " . $cobertura_deuta_esc3 .
	"<br/> Solvencia: " . $solvencia_esc3;*/
	


if (!is_null($last_id)) {
	$sql_res = $mysqli->query("INSERT INTO ifinances_resultats (id_form,
							palan_operatiu_esc0, palan_operatiu_esc1, palan_operatiu_esc2, palan_operatiu_esc3, 
							palan_finan_esc0, palan_finan_esc1, palan_finan_esc2, palan_finan_esc3,
							dif_rent_esc0, dif_rent_esc1, dif_rent_esc2, dif_rent_esc3, 
							carga_finan_esc0, carga_finan_esc1, carga_finan_esc2, carga_finan_esc3,
							auto_finan_esc0, auto_finan_esc1, auto_finan_esc2, auto_finan_esc3,
							endeutament_esc0, endeutament_esc1, endeutament_esc2, endeutament_esc3,
							obligacions_lp_esc0, obligacions_lp_esc1, obligacions_lp_esc2, obligacions_lp_esc3,
							fons_maniobra_esc0, fons_maniobra_esc1, fons_maniobra_esc2, fons_maniobra_esc3,
							ratio_caixa_esc0, ratio_caixa_esc1, ratio_caixa_esc2, ratio_caixa_esc3,
							test_acid_esc0, test_acid_esc1, test_acid_esc2, test_acid_esc3,
							mitja_cobra_esc0, mitja_cobra_esc1, mitja_cobra_esc2, mitja_cobra_esc3,
							liquiditat_esc0, liquiditat_esc1, liquiditat_esc2, liquiditat_esc3,
							rati_deute_esc0, rati_deute_esc1, rati_deute_esc2, rati_deute_esc3,
							cobertura_inter_esc0, cobertura_inter_esc1, cobertura_inter_esc2, cobertura_inter_esc3,
							cobertura_deuta_esc0, cobertura_deuta_esc1, cobertura_deuta_esc2, cobertura_deuta_esc3,
							solvencia_esc0, solvencia_esc1, solvencia_esc2, solvencia_esc3) VALUES (
							".$last_id.",
							".$palan_operatiu_esc0.", ".$palan_operatiu_esc1.", ".$palan_operatiu_esc2.", ".$palan_operatiu_esc3.", 
							".$palan_finan_esc0.", ".$palan_finan_esc1.", ".$palan_finan_esc2.", ".$palan_finan_esc3.", 
							".$dif_rent_esc0.", ".$dif_rent_esc1.", ".$dif_rent_esc2.", ".$dif_rent_esc3.", 
							".$carga_finan_esc0.", ".$carga_finan_esc1.", ".$carga_finan_esc2.", ".$carga_finan_esc3.", 
							".$auto_finan_esc0.", ".$auto_finan_esc1.", ".$auto_finan_esc2.", ".$auto_finan_esc3.", 
							".$endeutament_esc0.", ".$endeutament_esc1.", ".$endeutament_esc2.", ".$endeutament_esc3.", 
							".$obligacions_lp_esc0.", ".$obligacions_lp_esc1.", ".$obligacions_lp_esc2.", ".$obligacions_lp_esc3.", 
							".$fons_maniobra_esc0.", ".$fons_maniobra_esc1.", ".$fons_maniobra_esc2.", ".$fons_maniobra_esc3.", 
							".$ratio_caixa_esc0.", ".$ratio_caixa_esc1.", ".$ratio_caixa_esc2.", ".$ratio_caixa_esc3.", 
							".$test_acid_esc0.", ".$test_acid_esc1.", ".$test_acid_esc2.", ".$test_acid_esc3.", 
							".$mitja_cobra_esc0.", ".$mitja_cobra_esc1.", ".$mitja_cobra_esc2.", ".$mitja_cobra_esc3.", 
							".$liquiditat_esc0.", ".$liquiditat_esc1.", ".$liquiditat_esc2.", ".$liquiditat_esc3.", 
							".$rati_deute_esc0.", ".$rati_deute_esc1.", ".$rati_deute_esc2.", ".$rati_deute_esc3.", 
							".$cobertura_inter_esc0.", ".$cobertura_inter_esc1.", ".$cobertura_inter_esc2.", ".$cobertura_inter_esc3.", 
							".$cobertura_deuta_esc0.", ".$cobertura_deuta_esc1.", ".$cobertura_deuta_esc2.", ".$cobertura_deuta_esc3.", 
							".$solvencia_esc0.", ".$solvencia_esc1.", ".$solvencia_esc2.", ".$solvencia_esc3."
							)");
	
	if ($sql_res) echo $last_id;
							
}


?>