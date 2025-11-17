<?php
include_once('../../config_impulsa/config_recursos_test.php');

$id_form = ""; $unitats = ""; 
$desc_esc0 = "Situaci&oacute;n de partida"; $desc_esc1 = "Escenario 1"; $desc_esc2 = "Escenario 2"; $desc_esc3 = "Escenario 3";
if ($idioma == 'ca') {
	$desc_esc0 = "Situaci&oacute; de partida"; $desc_esc1 = "Escenari 1"; $desc_esc2 = "Escenari 2"; $desc_esc3 = "Escenari 3";
}
$actiu_total_esc0 = ""; $actiu_total_esc1 = ""; $actiu_total_esc2 = ""; $actiu_total_esc3 = ""; 
$actiu_corr_esc0 = ""; $actiu_corr_esc1 = ""; $actiu_corr_esc2 = ""; $actiu_corr_esc3 = ""; 
$actiu_no_corr_esc0 = ""; $actiu_no_corr_esc1 = ""; $actiu_no_corr_esc2 = ""; $actiu_no_corr_esc3 = ""; 
$patrimoni_net_esc0 = ""; $patrimoni_net_esc1 = ""; $patrimoni_net_esc2 = ""; $patrimoni_net_esc3 = ""; 
$passiu_no_corr_esc0 = ""; $passiu_no_corr_esc1 = ""; $passiu_no_corr_esc2 = ""; $passiu_no_corr_esc3 = ""; 
$passiu_corr_esc0 = ""; $passiu_corr_esc1 = ""; $passiu_corr_esc2 = ""; $passiu_corr_esc3 = ""; 
$efectiu_esc0 = ""; $efectiu_esc1 = ""; $efectiu_esc2 = ""; $efectiu_esc3 = ""; 
$existencies_esc0 = ""; $existencies_esc1 = ""; $existencies_esc2 = ""; $existencies_esc3 = ""; 
$deutors_com_esc0 = ""; $deutors_com_esc1 = ""; $deutors_com_esc2 = ""; $deutors_com_esc3 = ""; 
$deuta_ord_esc0 = ""; $deuta_ord_esc1 = ""; $deuta_ord_esc2 = ""; $deuta_ord_esc3 = ""; 
$res_abans_imp_esc0 = ""; $res_abans_imp_esc1 = ""; $res_abans_imp_esc2 = ""; $res_abans_imp_esc3 = ""; 
$desp_finan_esc0 = ""; $desp_finan_esc1 = ""; $desp_finan_esc2 = ""; $desp_finan_esc3 = ""; 
$ebit_esc0 = ""; $ebit_esc1 = ""; $ebit_esc2 = ""; $ebit_esc3 = ""; 
$xifra_neg_esc0 = ""; $xifra_neg_esc1 = ""; $xifra_neg_esc2 = ""; $xifra_neg_esc3 = ""; 
$xifra_neg_var_esc0 = ""; $xifra_neg_var_esc1 = ""; $xifra_neg_var_esc2 = ""; $xifra_neg_var_esc3 = ""; 
$cashflow_esc0 = ""; $cashflow_esc1 = ""; $cashflow_esc2 = ""; $cashflow_esc3 = ""; 

$var_actiu_total_esc1 = ""; $var_actiu_total_esc2 = ""; $var_actiu_total_esc3 = ""; 
$var_actiu_corr_esc1 = ""; $var_actiu_corr_esc2 = ""; $var_actiu_corr_esc3 = ""; 
$var_actiu_no_corr_esc1 = ""; $var_actiu_no_corr_esc2 = ""; $var_actiu_no_corr_esc3 = ""; 
$var_patrimoni_net_esc1 = ""; $var_patrimoni_net_esc2 = ""; $var_patrimoni_net_esc3 = ""; 
$var_passiu_no_corr_esc1 = ""; $var_passiu_no_corr_esc2 = ""; $var_passiu_no_corr_esc3 = ""; 
$var_passiu_corr_esc1 = ""; $var_passiu_corr_esc2 = ""; $var_passiu_corr_esc3 = ""; 
$var_efectiu_esc1 = ""; $var_efectiu_esc2 = ""; $var_efectiu_esc3 = ""; 
$var_existencies_esc1 = ""; $var_existencies_esc2 = ""; $var_existencies_esc3 = ""; 
$var_deutors_com_esc1 = ""; $var_deutors_com_esc2 = ""; $var_deutors_com_esc3 = ""; 
$var_deuta_ord_esc1 = ""; $var_deuta_ord_esc2 = ""; $var_deuta_ord_esc3 = ""; 
$var_res_abans_imp_esc1 = ""; $var_res_abans_imp_esc2 = ""; $var_res_abans_imp_esc3 = ""; 
$var_desp_finan_esc1 = ""; $var_desp_finan_esc2 = ""; $var_desp_finan_esc3 = ""; 
$var_ebit_esc1 = ""; $var_ebit_esc2 = ""; $var_ebit_esc3 = ""; 
$var_xifra_neg_esc1 = ""; $var_xifra_neg_esc2 = ""; $var_xifra_neg_esc3 = ""; 
$var_xifra_neg_var_esc1 = ""; $var_xifra_neg_var_esc2 = ""; $var_xifra_neg_var_esc3 = ""; 
$var_cashflow_esc1 = ""; $var_cashflow_esc2 = ""; $var_cashflow_esc3 = ""; 

$text_unitats = "";

if (!empty($_GET['id_form'])) {
	
	$mysqli->query("SET NAMES utf8"); 
	$sql_form = $mysqli->query("SELECT *,DATE_FORMAT(CAST(NOW() AS DATE),'%d-%m-%Y') as fecha FROM ifinances_form WHERE id_form = " . $_GET["id_form"]);
	$row = mysqli_fetch_assoc($sql_form);
	$fecha_informe = $row["fecha"];
	$id_form = $row['id_form']; $unitats = $row['unitat']; 
	$text_unitats = ($unitats==1 ? 'Euros' : ($unitats==2 ? 'Miles de euros' : ($unitats==3 ? 'Millones de euros' : '')));
	if ($idioma == 'ca') {
		$text_unitats = ($unitats==1 ? 'Euros' : ($unitats==2 ? 'Milers d\'euros' : ($unitats==3 ? 'Milions d\'euros' : '')));
	}
	$desc_esc0 = $row['desc_esc0']; $desc_esc1 = $row['desc_esc1']; $desc_esc2 = $row['desc_esc2'];  $desc_esc3 = $row['desc_esc3'];
	$actiu_total_esc0 = number_format($row["actiu_total_esc0"],2,",",".");
	$actiu_total_esc1 = (is_null($row['actiu_total_esc1']) ? '' : number_format($row["actiu_total_esc1"],2,",","."));
	$actiu_total_esc2 = (is_null($row['actiu_total_esc2']) ? '' : number_format($row["actiu_total_esc2"],2,",","."));
	$actiu_total_esc3 = (is_null($row['actiu_total_esc3']) ? '' : number_format($row["actiu_total_esc3"],2,",","."));
	$actiu_corr_esc0 = number_format($row["actiu_corr_esc0"],2,",",".");
	$actiu_corr_esc1 = (is_null($row['actiu_corr_esc1']) ? '' : number_format($row["actiu_corr_esc1"],2,",","."));
	$actiu_corr_esc2 = (is_null($row['actiu_corr_esc2']) ? '' : number_format($row["actiu_corr_esc2"],2,",","."));
	$actiu_corr_esc3 = (is_null($row['actiu_corr_esc3']) ? '' : number_format($row["actiu_corr_esc3"],2,",","."));
	$actiu_no_corr_esc0 = number_format($row["actiu_no_corr_esc0"],2,",",".");
	$actiu_no_corr_esc1 = (is_null($row['actiu_no_corr_esc1']) ? '' : number_format($row["actiu_no_corr_esc1"],2,",","."));
	$actiu_no_corr_esc2 = (is_null($row['actiu_no_corr_esc2']) ? '' : number_format($row["actiu_no_corr_esc2"],2,",","."));
	$actiu_no_corr_esc3 = (is_null($row['actiu_no_corr_esc3']) ? '' : number_format($row["actiu_no_corr_esc3"],2,",","."));
	$patrimoni_net_esc0 = number_format($row["patrimoni_net_esc0"],2,",",".");
	$patrimoni_net_esc1 = (is_null($row['patrimoni_net_esc1']) ? '' : number_format($row["patrimoni_net_esc1"],2,",","."));
	$patrimoni_net_esc2 = (is_null($row['patrimoni_net_esc2']) ? '' : number_format($row["patrimoni_net_esc2"],2,",","."));
	$patrimoni_net_esc3 = (is_null($row['patrimoni_net_esc3']) ? '' : number_format($row["patrimoni_net_esc3"],2,",","."));
	$passiu_no_corr_esc0 = number_format($row["passiu_no_corr_esc0"],2,",",".");
	$passiu_no_corr_esc1 = (is_null($row['passiu_no_corr_esc1']) ? '' : number_format($row["passiu_no_corr_esc1"],2,",","."));
	$passiu_no_corr_esc2 = (is_null($row['passiu_no_corr_esc2']) ? '' : number_format($row["passiu_no_corr_esc2"],2,",","."));
	$passiu_no_corr_esc3 = (is_null($row['passiu_no_corr_esc3']) ? '' : number_format($row["passiu_no_corr_esc3"],2,",","."));
	$passiu_corr_esc0 = number_format($row["passiu_corr_esc0"],2,",",".");
	$passiu_corr_esc1 = (is_null($row['passiu_corr_esc1']) ? '' : number_format($row["passiu_corr_esc1"],2,",","."));
	$passiu_corr_esc2 = (is_null($row['passiu_corr_esc2']) ? '' : number_format($row["passiu_corr_esc2"],2,",","."));
	$passiu_corr_esc3 = (is_null($row['passiu_corr_esc3']) ? '' : number_format($row["passiu_corr_esc3"],2,",","."));
	$efectiu_esc0 = number_format($row["efectiu_esc0"],2,",",".");
	$efectiu_esc1 = (is_null($row['efectiu_esc1']) ? '' : number_format($row["efectiu_esc1"],2,",","."));
	$efectiu_esc2 = (is_null($row['efectiu_esc2']) ? '' : number_format($row["efectiu_esc2"],2,",","."));
	$efectiu_esc3 = (is_null($row['efectiu_esc3']) ? '' : number_format($row["efectiu_esc3"],2,",","."));
	$existencies_esc0 = number_format($row["existencies_esc0"],2,",",".");
	$existencies_esc1 = (is_null($row['existencies_esc1']) ? '' : number_format($row["existencies_esc1"],2,",","."));
	$existencies_esc2 = (is_null($row['existencies_esc2']) ? '' : number_format($row["existencies_esc2"],2,",","."));
	$existencies_esc3 = (is_null($row['existencies_esc3']) ? '' : number_format($row["existencies_esc3"],2,",","."));
	$deutors_com_esc0 = number_format($row["deutors_com_esc0"],2,",",".");
	$deutors_com_esc1 = (is_null($row['deutors_com_esc1']) ? '' : number_format($row["deutors_com_esc1"],2,",","."));
	$deutors_com_esc2 = (is_null($row['deutors_com_esc2']) ? '' : number_format($row["deutors_com_esc2"],2,",","."));
	$deutors_com_esc3 = (is_null($row['deutors_com_esc3']) ? '' : number_format($row["deutors_com_esc3"],2,",","."));
	$deuta_ord_esc0 = number_format($row["deuta_ord_esc0"],2,",",".");
	$deuta_ord_esc1 = (is_null($row['deuta_ord_esc1']) ? '' : number_format($row["deuta_ord_esc1"],2,",","."));
	$deuta_ord_esc2 = (is_null($row['deuta_ord_esc2']) ? '' : number_format($row["deuta_ord_esc2"],2,",","."));
	$deuta_ord_esc3 = (is_null($row['deuta_ord_esc3']) ? '' : number_format($row["deuta_ord_esc3"],2,",","."));
	$res_abans_imp_esc0 = number_format($row["res_abans_imp_esc0"],2,",",".");
	$res_abans_imp_esc1 = (is_null($row['res_abans_imp_esc1']) ? '' : number_format($row["res_abans_imp_esc1"],2,",","."));
	$res_abans_imp_esc2 = (is_null($row['res_abans_imp_esc2']) ? '' : number_format($row["res_abans_imp_esc2"],2,",","."));
	$res_abans_imp_esc3 = (is_null($row['res_abans_imp_esc3']) ? '' : number_format($row["res_abans_imp_esc3"],2,",","."));
	$desp_finan_esc0 = number_format($row["desp_finan_esc0"],2,",",".");
	$desp_finan_esc1 = (is_null($row['desp_finan_esc1']) ? '' : number_format($row["desp_finan_esc1"],2,",","."));
	$desp_finan_esc2 = (is_null($row['desp_finan_esc2']) ? '' : number_format($row["desp_finan_esc2"],2,",","."));
	$desp_finan_esc3 = (is_null($row['desp_finan_esc3']) ? '' : number_format($row["desp_finan_esc3"],2,",","."));
	$ebit_esc0 = number_format($row["ebit_esc0"],2,",",".");
	$ebit_esc1 = (is_null($row['ebit_esc1']) ? '' : number_format($row["ebit_esc1"],2,",","."));
	$ebit_esc2 = (is_null($row['ebit_esc2']) ? '' : number_format($row["ebit_esc2"],2,",","."));
	$ebit_esc3 = (is_null($row['ebit_esc3']) ? '' : number_format($row["ebit_esc3"],2,",","."));
	$xifra_neg_esc0 = number_format($row["xifra_neg_esc0"],2,",",".");
	$xifra_neg_esc1 = (is_null($row['xifra_neg_esc1']) ? '' : number_format($row["xifra_neg_esc1"],2,",","."));
	$xifra_neg_esc2 = (is_null($row['xifra_neg_esc2']) ? '' : number_format($row["xifra_neg_esc2"],2,",","."));
	$xifra_neg_esc3 = (is_null($row['xifra_neg_esc3']) ? '' : number_format($row["xifra_neg_esc3"],2,",","."));
	$xifra_neg_var_esc0 = number_format($row["xifra_neg_var_esc0"],2,",",".");
	$xifra_neg_var_esc1 = (is_null($row['xifra_neg_var_esc1']) ? '' : number_format($row["xifra_neg_var_esc1"],2,",","."));
	$xifra_neg_var_esc2 = (is_null($row['xifra_neg_var_esc2']) ? '' : number_format($row["xifra_neg_var_esc2"],2,",","."));
	$xifra_neg_var_esc3 = (is_null($row['xifra_neg_var_esc3']) ? '' : number_format($row["xifra_neg_var_esc3"],2,",","."));
	$cashflow_esc0 = number_format($row["cashflow_esc0"],2,",",".");
	$cashflow_esc1 = (is_null($row['cashflow_esc1']) ? '' : number_format($row["cashflow_esc1"],2,",","."));
	$cashflow_esc2 = (is_null($row['cashflow_esc2']) ? '' : number_format($row["cashflow_esc2"],2,",","."));
	$cashflow_esc3 = (is_null($row['cashflow_esc3']) ? '' : number_format($row["cashflow_esc3"],2,",","."));
	

	$var_actiu_total_esc1 = ($actiu_total_esc0 != '' && $actiu_total_esc1 != '' && $row['actiu_total_esc0']!=0 ? (number_format((($row['actiu_total_esc1']/$row['actiu_total_esc0'])-1)*100,2,",",".") . '%') : '');
	$var_actiu_total_esc2 = ($actiu_total_esc0 != '' && $actiu_total_esc2 != '' && $row['actiu_total_esc0']!=0 ? (number_format((($row['actiu_total_esc2']/$row['actiu_total_esc0'])-1)*100,2,",",".") . '%') : '');
	$var_actiu_total_esc3 = ($actiu_total_esc0 != '' && $actiu_total_esc3 != '' && $row['actiu_total_esc0']!=0 ? (number_format((($row['actiu_total_esc3']/$row['actiu_total_esc0'])-1)*100,2,",",".") . '%') : '');
	if ($actiu_total_esc0 == 0 && $actiu_total_esc1 != 0) $var_actiu_total_esc1 = '-';
	if ($actiu_total_esc0 == 0 && $actiu_total_esc2 != 0) $var_actiu_total_esc2 = '-';
	if ($actiu_total_esc0 == 0 && $actiu_total_esc3 != 0) $var_actiu_total_esc3 = '-';
	
	
	$var_actiu_no_corr_esc1 = ($actiu_no_corr_esc0 != '' && $actiu_no_corr_esc1 != '' && $row['actiu_no_corr_esc0']!=0 ?  (number_format((($row['actiu_no_corr_esc1']/$row['actiu_no_corr_esc0'])-1)*100,2,",",".") . '%') : '');
	$var_actiu_no_corr_esc2 = ($actiu_no_corr_esc0 != '' && $actiu_no_corr_esc2 != '' && $row['actiu_no_corr_esc0']!=0 ? (number_format((($row['actiu_no_corr_esc2']/$row['actiu_no_corr_esc0'])-1)*100,2,",",".") . '%') : '');
	$var_actiu_no_corr_esc3 = ($actiu_no_corr_esc0 != '' && $actiu_no_corr_esc3 != '' && $row['actiu_no_corr_esc0']!=0 ? (number_format((($row['actiu_no_corr_esc3']/$row['actiu_no_corr_esc0'])-1)*100,2,",",".") . '%') : '');
	if ($actiu_no_corr_esc0 == 0 && $actiu_no_corr_esc1 != 0) $var_actiu_no_corr_esc1 = '-';
	if ($actiu_no_corr_esc0 == 0 && $actiu_no_corr_esc2 != 0) $var_actiu_no_corr_esc2 = '-';
	if ($actiu_no_corr_esc0 == 0 && $actiu_no_corr_esc3 != 0) $var_actiu_no_corr_esc3 = '-';
	
	
	$var_actiu_corr_esc1 = ($actiu_corr_esc0 != '' && $actiu_corr_esc1 != '' && $row['actiu_corr_esc0']!=0 ? (number_format((($row['actiu_corr_esc1']/$row['actiu_corr_esc0'])-1)*100,2,",",".") . '%') : '');
	$var_actiu_corr_esc2 = ($actiu_corr_esc0 != '' && $actiu_corr_esc2 != '' && $row['actiu_corr_esc0']!=0 ? (number_format((($row['actiu_corr_esc2']/$row['actiu_corr_esc0'])-1)*100,2,",",".") . '%') : '');
	$var_actiu_corr_esc3 = ($actiu_corr_esc0 != '' && $actiu_corr_esc3 != '' && $row['actiu_corr_esc0']!=0 ? (number_format((($row['actiu_corr_esc3']/$row['actiu_corr_esc0'])-1)*100,2,",",".") . '%') : '');
	if ($actiu_corr_esc0 == 0 && $actiu_corr_esc1 != 0) $var_actiu_corr_esc1 = '-';
	if ($actiu_corr_esc0 == 0 && $actiu_corr_esc2 != 0) $var_actiu_corr_esc2 = '-';
	if ($actiu_corr_esc0 == 0 && $actiu_corr_esc3 != 0) $var_actiu_corr_esc3 = '-';
	
	
	$var_patrimoni_net_esc1 = ($patrimoni_net_esc0 != '' && $patrimoni_net_esc1 != '' && $row['patrimoni_net_esc0']!=0 ? (number_format((($row['patrimoni_net_esc1']/$row['patrimoni_net_esc0'])-1)*100,2,",",".") . '%') : '');
	$var_patrimoni_net_esc2 = ($patrimoni_net_esc0 != '' && $patrimoni_net_esc2 != '' && $row['patrimoni_net_esc0']!=0 ? (number_format((($row['patrimoni_net_esc2']/$row['patrimoni_net_esc0'])-1)*100,2,",",".") . '%') : '');
	$var_patrimoni_net_esc3 = ($patrimoni_net_esc0 != '' && $patrimoni_net_esc3 != '' && $row['patrimoni_net_esc0']!=0 ? (number_format((($row['patrimoni_net_esc3']/$row['patrimoni_net_esc0'])-1)*100,2,",",".") . '%') : '');
	if ($patrimoni_net_esc0 == 0 && $patrimoni_net_esc1 != 0) $var_patrimoni_net_esc1 = '-';
	if ($patrimoni_net_esc0 == 0 && $patrimoni_net_esc2 != 0) $var_patrimoni_net_esc2 = '-';
	if ($patrimoni_net_esc0 == 0 && $patrimoni_net_esc3 != 0) $var_patrimoni_net_esc3 = '-';
	
	
	$var_passiu_no_corr_esc1 = ($passiu_no_corr_esc0 != '' && $passiu_no_corr_esc1 != '' && $row['passiu_no_corr_esc0']!=0 ? (number_format((($row['passiu_no_corr_esc1']/$row['passiu_no_corr_esc0'])-1)*100,2,",",".") . '%') : '');
	$var_passiu_no_corr_esc2 = ($passiu_no_corr_esc0 != '' && $passiu_no_corr_esc2 != '' && $row['passiu_no_corr_esc0']!=0 ? (number_format((($row['passiu_no_corr_esc2']/$row['passiu_no_corr_esc0'])-1)*100,2,",",".") . '%') : '');
	$var_passiu_no_corr_esc3 = ($passiu_no_corr_esc0 != '' && $passiu_no_corr_esc3 != '' && $row['passiu_no_corr_esc0']!=0 ? (number_format((($row['passiu_no_corr_esc3']/$row['passiu_no_corr_esc0'])-1)*100,2,",",".") . '%') : '');
	if ($passiu_no_corr_esc0 == 0 && $passiu_no_corr_esc1 != 0) $var_passiu_no_corr_esc1 = '-';
	if ($passiu_no_corr_esc0 == 0 && $passiu_no_corr_esc2 != 0) $var_passiu_no_corr_esc2 = '-';
	if ($passiu_no_corr_esc0 == 0 && $passiu_no_corr_esc3 != 0) $var_passiu_no_corr_esc3 = '-';
	
	
	$var_passiu_corr_esc1 = ($passiu_corr_esc0 != '' && $passiu_corr_esc1 != '' && $row['passiu_corr_esc0']!=0 ? (number_format((($row['passiu_corr_esc1']/$row['passiu_corr_esc0'])-1)*100,2,",",".") . '%') : '');
	$var_passiu_corr_esc2 = ($passiu_corr_esc0 != '' && $passiu_corr_esc2 != '' && $row['passiu_corr_esc0']!=0 ? (number_format((($row['passiu_corr_esc2']/$row['passiu_corr_esc0'])-1)*100,2,",",".") . '%') : '');
	$var_passiu_corr_esc3 = ($passiu_corr_esc0 != '' && $passiu_corr_esc3 != '' && $row['passiu_corr_esc0']!=0 ? (number_format((($row['passiu_corr_esc3']/$row['passiu_corr_esc0'])-1)*100,2,",",".") . '%') : '');
	if ($passiu_corr_esc0 == 0 && $passiu_corr_esc1 != 0) $var_passiu_corr_esc1 = '-';
	if ($passiu_corr_esc0 == 0 && $passiu_corr_esc2 != 0) $var_passiu_corr_esc2 = '-';
	if ($passiu_corr_esc0 == 0 && $passiu_corr_esc3 != 0) $var_passiu_corr_esc3 = '-';
	
	
	$var_efectiu_esc1 = ($efectiu_esc0 != '' && $efectiu_esc1 != '' && $row['efectiu_esc0']!=0 ? (number_format((($row['efectiu_esc1']/$row['efectiu_esc0'])-1)*100,2,",",".") . '%') : '');
	$var_efectiu_esc2 = ($efectiu_esc0 != '' && $efectiu_esc2 != '' && $row['efectiu_esc0']!=0 ? (number_format((($row['efectiu_esc2']/$row['efectiu_esc0'])-1)*100,2,",",".") . '%') : '');
	$var_efectiu_esc3 = ($efectiu_esc0 != '' && $efectiu_esc3 != '' && $row['efectiu_esc0']!=0 ? (number_format((($row['efectiu_esc3']/$row['efectiu_esc0'])-1)*100,2,",",".") . '%') : '');
	if ($efectiu_esc0 == 0 && $efectiu_esc1 != 0) $var_efectiu_esc1 = '-';
	if ($efectiu_esc0 == 0 && $efectiu_esc2 != 0) $var_efectiu_esc2 = '-';
	if ($efectiu_esc0 == 0 && $efectiu_esc3 != 0) $var_efectiu_esc3 = '-';
	
	
	$var_existencies_esc1 = ($existencies_esc0 != '' && $existencies_esc1 != '' && $row['existencies_esc0']!=0 ? (number_format((($row['existencies_esc1']/$row['existencies_esc0'])-1)*100,2,",",".") . '%') : '');
	$var_existencies_esc2 = ($existencies_esc0 != '' && $existencies_esc2 != '' && $row['existencies_esc0']!=0 ? (number_format((($row['existencies_esc2']/$row['existencies_esc0'])-1)*100,2,",",".") . '%') : '');
	$var_existencies_esc3 = ($existencies_esc0 != '' && $existencies_esc3 != '' && $row['existencies_esc0']!=0 ? (number_format((($row['existencies_esc3']/$row['existencies_esc0'])-1)*100,2,",",".") . '%') : '');
	if ($existencies_esc0 == 0 && $existencies_esc1 != 0) $var_existencies_esc1 = '-';
	if ($existencies_esc0 == 0 && $existencies_esc2 != 0) $var_existencies_esc2 = '-';
	if ($existencies_esc0 == 0 && $existencies_esc3 != 0) $var_existencies_esc3 = '-';
	
	
	$var_deutors_com_esc1 = ($deutors_com_esc0 != '' && $deutors_com_esc1 != '' && $row['deutors_com_esc0']!=0 ? (number_format((($row['deutors_com_esc1']/$row['deutors_com_esc0'])-1)*100,2,",",".") . '%') : '');
	$var_deutors_com_esc2 = ($deutors_com_esc0 != '' && $deutors_com_esc2 != '' && $row['deutors_com_esc0']!=0 ? (number_format((($row['deutors_com_esc2']/$row['deutors_com_esc0'])-1)*100,2,",",".") . '%') : '');
	$var_deutors_com_esc3 = ($deutors_com_esc0 != '' && $deutors_com_esc3 != '' && $row['deutors_com_esc0']!=0 ? (number_format((($row['deutors_com_esc3']/$row['deutors_com_esc0'])-1)*100,2,",",".") . '%') : '');
	if ($deutors_com_esc0 == 0 && $deutors_com_esc1 != 0) $var_deutors_com_esc1 = '-';
	if ($deutors_com_esc0 == 0 && $deutors_com_esc2 != 0) $var_deutors_com_esc2 = '-';
	if ($deutors_com_esc0 == 0 && $deutors_com_esc3 != 0) $var_deutors_com_esc3 = '-';
	
	
	$var_deuta_ord_esc1 = ($deuta_ord_esc0 != '' && $deuta_ord_esc1 != '' && $row['deuta_ord_esc0']!=0 ? (number_format((($row['deuta_ord_esc1']/$row['deuta_ord_esc0'])-1)*100,2,",",".") . '%') : '');
	$var_deuta_ord_esc2 = ($deuta_ord_esc0 != '' && $deuta_ord_esc2 != '' && $row['deuta_ord_esc0']!=0 ? (number_format((($row['deuta_ord_esc2']/$row['deuta_ord_esc0'])-1)*100,2,",",".") . '%') : '');
	$var_deuta_ord_esc3 = ($deuta_ord_esc0 != '' && $deuta_ord_esc3 != '' && $row['deuta_ord_esc0']!=0 ? (number_format((($row['deuta_ord_esc3']/$row['deuta_ord_esc0'])-1)*100,2,",",".") . '%') : '');
	if ($deuta_ord_esc0 == 0 && $deuta_ord_esc1 != 0) $var_deuta_ord_esc1 = '-';
	if ($deuta_ord_esc0 == 0 && $deuta_ord_esc2 != 0) $var_deuta_ord_esc2 = '-';
	if ($deuta_ord_esc0 == 0 && $deuta_ord_esc3 != 0) $var_deuta_ord_esc3 = '-';
	
	
	$var_res_abans_imp_esc1 = ($res_abans_imp_esc0 != '' && $res_abans_imp_esc1 != '' && $row['res_abans_imp_esc0']!=0 ? (number_format((($row['res_abans_imp_esc1']/$row['res_abans_imp_esc0'])-1)*100,2,",",".") . '%') : '');
	$var_res_abans_imp_esc2 = ($res_abans_imp_esc0 != '' && $res_abans_imp_esc2 != '' && $row['res_abans_imp_esc0']!=0 ? (number_format((($row['res_abans_imp_esc2']/$row['res_abans_imp_esc0'])-1)*100,2,",",".") . '%') : '');
	$var_res_abans_imp_esc3 = ($res_abans_imp_esc0 != '' && $res_abans_imp_esc3 != '' && $row['res_abans_imp_esc0']!=0 ? (number_format((($row['res_abans_imp_esc3']/$row['res_abans_imp_esc0'])-1)*100,2,",",".") . '%') : '');
	if ($res_abans_imp_esc0 == 0 && $res_abans_imp_esc1 != 0) $var_res_abans_imp_esc1 = '-';
	if ($res_abans_imp_esc0 == 0 && $res_abans_imp_esc2 != 0) $var_res_abans_imp_esc2 = '-';
	if ($res_abans_imp_esc0 == 0 && $res_abans_imp_esc3 != 0) $var_res_abans_imp_esc3 = '-';
	
	
	$var_desp_finan_esc1 = ($desp_finan_esc0 != '' && $desp_finan_esc1 != '' && $row['desp_finan_esc0']!=0 ? (number_format((($row['desp_finan_esc1']/$row['desp_finan_esc0'])-1)*100,2,",",".") . '%') : '');
	$var_desp_finan_esc2 = ($desp_finan_esc0 != '' && $desp_finan_esc2 != '' && $row['desp_finan_esc0']!=0 ? (number_format((($row['desp_finan_esc2']/$row['desp_finan_esc0'])-1)*100,2,",",".") . '%') : '');
	$var_desp_finan_esc3 = ($desp_finan_esc0 != '' && $desp_finan_esc3 != '' && $row['desp_finan_esc0']!=0 ? (number_format((($row['desp_finan_esc3']/$row['desp_finan_esc0'])-1)*100,2,",",".") . '%') : '');
	if ($desp_finan_esc0 == 0 && $desp_finan_esc1 != 0) $var_desp_finan_esc1 = '-';
	if ($desp_finan_esc0 == 0 && $desp_finan_esc2 != 0) $var_desp_finan_esc2 = '-';
	if ($desp_finan_esc0 == 0 && $desp_finan_esc3 != 0) $var_desp_finan_esc3 = '-';
	
	
	$var_ebit_esc1 = ($ebit_esc0 != '' && $ebit_esc1 != '' ? (number_format($row['ebit_esc1']-$row['ebit_esc0'],2,",",".") . ' pp') : '');
	$var_ebit_esc2 = ($ebit_esc0 != '' && $ebit_esc2 != '' ? (number_format($row['ebit_esc2']-$row['ebit_esc0'],2,",",".") . ' pp') : '');
	$var_ebit_esc3 = ($ebit_esc0 != '' && $ebit_esc3 != '' ? (number_format($row['ebit_esc3']/$row['ebit_esc0'],2,",",".") . ' pp') : '');
	if ($ebit_esc0 == 0 && $ebit_esc1 != 0) $var_ebit_esc1 = '-';
	if ($ebit_esc0 == 0 && $ebit_esc2 != 0) $var_ebit_esc2 = '-';
	if ($ebit_esc0 == 0 && $ebit_esc3 != 0) $var_ebit_esc3 = '-';
	
	$var_xifra_neg_esc1 = ($xifra_neg_esc0 != '' && $xifra_neg_esc1 != '' && $row['xifra_neg_esc0']!=0 ? (number_format((($row['xifra_neg_esc1']/$row['xifra_neg_esc0'])-1)*100,2,",",".") . '%') : '');
	$var_xifra_neg_esc2 = ($xifra_neg_esc0 != '' && $xifra_neg_esc2 != '' && $row['xifra_neg_esc0']!=0 ? (number_format((($row['xifra_neg_esc2']/$row['xifra_neg_esc0'])-1)*100,2,",",".") . '%') : '');
	$var_xifra_neg_esc3 = ($xifra_neg_esc0 != '' && $xifra_neg_esc3 != '' && $row['xifra_neg_esc0']!=0 ? (number_format((($row['xifra_neg_esc3']/$row['xifra_neg_esc0'])-1)*100,2,",",".") . '%') : '');
	if ($xifra_neg_esc0 == 0 && $xifra_neg_esc1 != 0) $var_xifra_neg_esc1 = '-';
	if ($xifra_neg_esc0 == 0 && $xifra_neg_esc2 != 0) $var_xifra_neg_esc2 = '-';
	if ($xifra_neg_esc0 == 0 && $xifra_neg_esc3 != 0) $var_xifra_neg_esc3 = '-';
	
	
	$var_xifra_neg_var_esc1 = ($xifra_neg_var_esc0 != '' && $xifra_neg_var_esc1 != '' ? (number_format($row['xifra_neg_var_esc1']-$row['xifra_neg_var_esc0'],2,",",".") . ' pp') : '');
	$var_xifra_neg_var_esc2 = ($xifra_neg_var_esc0 != '' && $xifra_neg_var_esc2 != '' ? (number_format($row['xifra_neg_var_esc2']-$row['xifra_neg_var_esc0'],2,",",".") . ' pp') : '');
	$var_xifra_neg_var_esc3 = ($xifra_neg_var_esc0 != '' && $xifra_neg_var_esc3 != '' ? (number_format($row['xifra_neg_var_esc3']-$row['xifra_neg_var_esc0'],2,",",".") . ' pp') : '');
	if ($xifra_neg_var_esc0 == 0 && $xifra_neg_var_esc1 != 0) $var_xifra_neg_var_esc1 = '-';
	if ($xifra_neg_var_esc0 == 0 && $xifra_neg_var_esc2 != 0) $var_xifra_neg_var_esc2 = '-';
	if ($xifra_neg_var_esc0 == 0 && $xifra_neg_var_esc3 != 0) $var_xifra_neg_var_esc3 = '-';
	
	
	$var_cashflow_esc1 = ($cashflow_esc0 != '' && $cashflow_esc1 != '' && $row['cashflow_esc0']!=0 ? (number_format((($row['cashflow_esc1']/$row['cashflow_esc0'])-1)*100,2,",",".") . '%') : '');
	$var_cashflow_esc2 = ($cashflow_esc0 != '' && $cashflow_esc2 != '' && $row['cashflow_esc0']!=0 ? (number_format((($row['cashflow_esc2']/$row['cashflow_esc0'])-1)*100,2,",",".") . '%') : '');
	$var_cashflow_esc3 = ($cashflow_esc0 != '' && $cashflow_esc3 != '' && $row['cashflow_esc0']!=0 ? (number_format((($row['cashflow_esc3']/$row['cashflow_esc0'])-1)*100,2,",",".") . '%') : '');
	if ($cashflow_esc0 == 0 && $cashflow_esc1 != 0) $var_cashflow_esc1 = '-';
	if ($cashflow_esc0 == 0 && $cashflow_esc2 != 0) $var_cashflow_esc2 = '-';
	if ($cashflow_esc0 == 0 && $cashflow_esc3 != 0) $var_cashflow_esc3 = '-';
}
?>