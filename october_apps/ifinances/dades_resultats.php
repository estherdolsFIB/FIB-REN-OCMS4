<?php
include_once('../../config_impulsa/config_recursos_test.php');

$id_form = "";
if (!empty($_GET['id_form'])) {
	
	
	$array_ratis = ["palan_operatiu","palan_finan","dif_rent","carga_finan",
					"auto_finan", "endeutament", "obligacions_lp", "fons_maniobra",
				    "ratio_caixa", "test_acid", "mitja_cobra", "liquiditat",
					"rati_deute", "cobertura_inter", "cobertura_deuta", "solvencia"]; 
	$array_unitats = ["","","pp","%",
					 "%","","%","",
					 "","","","",
					 "%","","",""];
	
	$array_decimals = [2,2,1,1,
					  1,2,1,2,
					  2,2,1,2,
					  1,2,2,2];
	
	$array_minims = [0.5,0.2,1,2.5,
					5,0.2,2.5,0.1,
					0.2,0.2,5,0.2,
					5,0.5,0.2,0.2];
	$array_maxims = [10,2,10,50,
					25,1,25,1,
					1,1,50,1,
					30,100,5,1];
	
	$mysqli->query("SET NAMES utf8"); 
	$sql_form = $mysqli->query("SELECT res.*, form.desc_esc0, form.desc_esc1, form.desc_esc2, form.desc_esc3, 
									form.*
								FROM ifinances_resultats res  
								INNER JOIN ifinances_form form
									on form.id_form = res.id_form
								WHERE res.id_form = " . $_GET["id_form"]);
	$row = mysqli_fetch_assoc($sql_form);
	
	/**alternatives fórmules**/
	/**ACTIU TOTAL ***/
	$actiu_total_esc1_alt = $row["actiu_total_esc1"];
	if (is_null($row["actiu_total_esc1"]) && !is_null($row["actiu_corr_esc1"]) && !is_null($row["actiu_no_corr_esc1"]))
		$actiu_total_esc1_alt = $row["actiu_corr_esc1"] + $row["actiu_no_corr_esc1"];
	elseif (!is_null($row["actiu_total_esc1"]) && !is_null($row["patrimoni_net_esc1"]) && !is_null($row["passiu_corr_esc1"]) && !is_null($row["passiu_no_corr_esc1"]))
		$actiu_total_esc1_alt = $row["patrimoni_net_esc1"] + $row["passiu_corr_esc1"] + $row["passiu_no_corr_esc1"];

	$actiu_total_esc2_alt = $row["actiu_total_esc2"];
	if (is_null($row["actiu_total_esc2"]) && !is_null($row["actiu_corr_esc2"]) && !is_null($row["actiu_no_corr_esc2"]))
		$actiu_total_esc2_alt = $row["actiu_corr_esc2"] + $row["actiu_no_corr_esc2"];
	elseif (!is_null($row["actiu_total_esc2"]) && !is_null($row["patrimoni_net_esc2"]) && !is_null($row["passiu_corr_esc2"]) && !is_null($row["passiu_no_corr_esc2"]))
		$actiu_total_esc2_alt = $row["patrimoni_net_esc2"] + $row["passiu_corr_esc2"] + $row["passiu_no_corr_esc2"];

	$actiu_total_esc3_alt = $row["actiu_total_esc3"];
	if (is_null($row["actiu_total_esc3"]) && !is_null($row["actiu_corr_esc3"]) && !is_null($row["actiu_no_corr_esc3"]))
		$actiu_total_esc3_alt = $row["actiu_corr_esc3"] + $row["actiu_no_corr_esc3"];
	elseif (!is_null($row["actiu_total_esc3"]) && !is_null($row["patrimoni_net_esc3"]) && !is_null($row["passiu_corr_esc3"]) && !is_null($row["passiu_no_corr_esc3"]))
		$actiu_total_esc3_alt = $row["patrimoni_net_esc3"] + $row["passiu_corr_esc3"] + $row["passiu_no_corr_esc3"];

	/** ACTIU CORRENT **/
	$actiu_corr_esc1_alt = $row["actiu_corr_esc1"];
	if (is_null($row["actiu_corr_esc1"]) && !is_null($row["actiu_total_esc1"]) && !is_null($row["actiu_no_corr_esc1"]))
		$actiu_corr_esc1_alt = $row["actiu_total_esc1"] - $row["actiu_no_corr_esc1"];
	elseif (is_null($row["actiu_corr_esc1"]) && !is_null($row["patrimoni_net_esc1"]) && !is_null($row["passiu_corr_esc1"]) && !is_null($row["passiu_no_corr_esc1"]) && !is_null($row["actiu_no_corr_esc1"]))
		$actiu_corr_esc1_alt = $row["patrimoni_net_esc1"] + $row["passiu_corr_esc1"] + $row["passiu_no_corr_esc1"] - $row["actiu_no_corr_esc1"];

	$actiu_corr_esc2_alt = $row["actiu_corr_esc2"];
	if (is_null($row["actiu_corr_esc2"]) && !is_null($row["actiu_total_esc2"]) && !is_null($row["actiu_no_corr_esc2"]))
		$actiu_corr_esc2_alt = $row["actiu_total_esc2"] - $row["actiu_no_corr_esc2"];
	elseif (is_null($row["actiu_corr_esc2"]) && !is_null($row["patrimoni_net_esc2"]) && !is_null($row["passiu_corr_esc2"]) && !is_null($row["passiu_no_corr_esc2"]) && !is_null($row["actiu_no_corr_esc2"]))
		$actiu_corr_esc2_alt = $row["patrimoni_net_esc2"] + $row["passiu_corr_esc2"] + $row["passiu_no_corr_esc2"] - $row["actiu_no_corr_esc2"];

	$actiu_corr_esc3_alt = $row["actiu_corr_esc3"];
	if (is_null($row["actiu_corr_esc3"]) && !is_null($row["actiu_total_esc3"]) && !is_null($row["actiu_no_corr_esc3"]))
		$actiu_corr_esc3_alt = $row["actiu_total_esc3"] - $row["actiu_no_corr_esc3"];
	elseif (is_null($row["actiu_corr_esc3"]) && !is_null($row["patrimoni_net_esc3"]) && !is_null($row["passiu_corr_esc3"]) && !is_null($row["passiu_no_corr_esc3"]) && !is_null($row["actiu_no_corr_esc3"]))
		$actiu_corr_esc3_alt = $row["patrimoni_net_esc3"] + $row["passiu_corr_esc3"] + $row["passiu_no_corr_esc3"] - $row["actiu_no_corr_esc3"];

	/** ACTIU NO CORRENT **/
	$actiu_no_corr_esc1_alt = $row["actiu_no_corr_esc1"];
	if (is_null($row["actiu_no_corr_esc1"]) && !is_null($row["actiu_total_esc1"]) && !is_null($row["actiu_corr_esc1"]))
		$actiu_no_corr_esc1_alt = $row["actiu_total_esc1"] - $row["actiu_corr_esc1"];
	elseif (is_null($row["actiu_no_corr_esc1"]) && !is_null($row["patrimoni_net_esc1"]) && !is_null($row["passiu_corr_esc1"]) && !is_null($row["passiu_no_corr_esc1"]) && !is_null($row["actiu_corr_esc1"]))
		$actiu_no_corr_esc1_alt = $row["patrimoni_net_esc1"] + $row["passiu_corr_esc1"] + $row["passiu_no_corr_esc1"] - $row["actiu_corr_esc1"];

	$actiu_no_corr_esc2_alt = $row["actiu_no_corr_esc2"];
	if (is_null($row["actiu_no_corr_esc2"]) && !is_null($row["actiu_total_esc2"]) && !is_null($row["actiu_corr_esc2"]))
		$actiu_no_corr_esc2_alt = $row["actiu_total_esc2"] - $row["actiu_corr_esc2"];
	elseif (is_null($row["actiu_no_corr_esc2"]) && !is_null($row["patrimoni_net_esc2"]) && !is_null($row["passiu_corr_esc2"]) && !is_null($row["passiu_no_corr_esc2"]) && !is_null($row["actiu_corr_esc2"]))
		$actiu_no_corr_esc2_alt = $row["patrimoni_net_esc2"] + $row["passiu_corr_esc2"] + $row["passiu_no_corr_esc2"] - $row["actiu_corr_esc2"];

	$actiu_no_corr_esc3_alt = $row["actiu_no_corr_esc3"];
	if (is_null($row["actiu_no_corr_esc3"]) && !is_null($row["actiu_total_esc3"]) && !is_null($row["actiu_corr_esc3"]))
		$actiu_no_corr_esc3_alt = $row["actiu_total_esc3"] - $row["actiu_corr_esc3"];
	elseif (is_null($row["actiu_no_corr_esc3"]) && !is_null($row["patrimoni_net_esc3"]) && !is_null($row["passiu_corr_esc3"]) && !is_null($row["passiu_no_corr_esc3"]) && !is_null($row["actiu_corr_esc3"]))
		$actiu_no_corr_esc3_alt = $row["patrimoni_net_esc3"] + $row["passiu_corr_esc3"] + $row["passiu_no_corr_esc3"] - $row["actiu_corr_esc3"];

	/** PATRIMONI NET **/
	$patrimoni_net_esc1_alt = $row["patrimoni_net_esc1"];
	if (is_null($row["patrimoni_net_esc1"]) && !is_null($row["actiu_total_esc1"]) && !is_null($row["passiu_corr_esc1"]) && !is_null($row["passiu_no_corr_esc1"]))
		$patrimoni_net_esc1_alt = $row["actiu_total_esc1"] - $row["passiu_corr_esc1"] - $row["passiu_no_corr_esc1"];
	elseif (is_null($row["patrimoni_net_esc1"]) && !is_null($row["actiu_corr_esc1"]) && !is_null($row["actiu_no_corr_esc1"]) && !is_null($row["passiu_corr_esc1"]) && !is_null($row["passiu_no_corr_esc1"]))
		$patrimoni_net_esc1_alt = $row["actiu_corr_esc1"] + $row["actiu_no_corr_esc1"] - $row["passiu_corr_esc1"] - $row["passiu_no_corr_esc1"];

	$patrimoni_net_esc2_alt = $row["patrimoni_net_esc2"];
	if (is_null($row["patrimoni_net_esc2"]) && !is_null($row["actiu_total_esc2"]) && !is_null($row["passiu_corr_esc2"]) && !is_null($row["passiu_no_corr_esc2"]))
		$patrimoni_net_esc2_alt = $row["actiu_total_esc2"] - $row["passiu_corr_esc2"] - $row["passiu_no_corr_esc2"];
	elseif (is_null($row["patrimoni_net_esc2"]) && !is_null($row["actiu_corr_esc2"]) && !is_null($row["actiu_no_corr_esc2"]) && !is_null($row["passiu_corr_esc2"]) && !is_null($row["passiu_no_corr_esc2"]))
		$patrimoni_net_esc2_alt = $row["actiu_corr_esc2"] + $row["actiu_no_corr_esc2"] - $row["passiu_corr_esc2"] - $row["passiu_no_corr_esc2"];

	$patrimoni_net_esc3_alt = $row["patrimoni_net_esc3"];
	if (is_null($row["patrimoni_net_esc3"]) && !is_null($row["actiu_total_esc3"]) && !is_null($row["passiu_corr_esc3"]) && !is_null($row["passiu_no_corr_esc3"]))
		$patrimoni_net_esc3_alt = $row["actiu_total_esc3"] - $row["passiu_corr_esc3"] - $row["passiu_no_corr_esc3"];
	elseif (is_null($row["patrimoni_net_esc3"]) && !is_null($row["actiu_corr_esc3"]) && !is_null($row["actiu_no_corr_esc3"]) && !is_null($row["passiu_corr_esc3"]) && !is_null($row["passiu_no_corr_esc3"]))
		$patrimoni_net_esc3_alt = $row["actiu_corr_esc3"] + $row["actiu_no_corr_esc3"] - $row["passiu_corr_esc3"] - $row["passiu_no_corr_esc3"];

	/**PASSIU CORRENT **/
	$passiu_corr_esc1_alt = $row["passiu_corr_esc1"];
	if (is_null($row["passiu_corr_esc1"]) && !is_null($row["actiu_total_esc1"]) && !is_null($row["patrimoni_net_esc1"]) && !is_null($row["passiu_no_corr_esc1"]))
		$passiu_corr_esc1_alt = $row["actiu_total_esc1"] - $row["patrimoni_net_esc1"] - $row["passiu_no_corr_esc1"];
	elseif (is_null($row["passiu_corr_esc1"]) && !is_null($row["actiu_corr_esc1"]) && !is_null($row["actiu_no_corr_esc1"]) && !is_null($row["patrimoni_net_esc1"]) && !is_null($row["passiu_corr_esc1"]))
		$passiu_corr_esc1_alt = $row["actiu_corr_esc1"] + $row["actiu_no_corr_esc1"] - $row["patrimoni_net_esc1"] - $row["passiu_corr_esc1"];

	$passiu_corr_esc2_alt = $row["passiu_corr_esc2"];
	if (is_null($row["passiu_corr_esc2"]) && !is_null($row["actiu_total_esc2"]) && !is_null($row["patrimoni_net_esc2"]) && !is_null($row["passiu_no_corr_esc2"]))
		$passiu_corr_esc2_alt = $row["actiu_total_esc2"] - $row["patrimoni_net_esc2"] - $row["passiu_no_corr_esc2"];
	elseif (is_null($row["passiu_corr_esc2"]) && !is_null($row["actiu_corr_esc2"]) && !is_null($row["actiu_no_corr_esc2"]) && !is_null($row["patrimoni_net_esc2"]) && !is_null($row["passiu_corr_esc2"]))
		$passiu_corr_esc2_alt = $row["actiu_corr_esc2"] + $row["actiu_no_corr_esc2"] - $row["patrimoni_net_esc2"] - $row["passiu_corr_esc2"];

	$passiu_corr_esc3_alt = $row["passiu_corr_esc3"];
	if (is_null($row["passiu_corr_esc3"]) && !is_null($row["actiu_total_esc3"]) && !is_null($row["patrimoni_net_esc3"]) && !is_null($row["passiu_no_corr_esc3"]))
		$passiu_corr_esc3_alt = $row["actiu_total_esc3"] - $row["patrimoni_net_esc3"] - $row["passiu_no_corr_esc3"];
	elseif (is_null($row["passiu_corr_esc3"]) && !is_null($row["actiu_corr_esc3"]) && !is_null($row["actiu_no_corr_esc3"]) && !is_null($row["patrimoni_net_esc3"]) && !is_null($row["passiu_corr_esc3"]))
		$passiu_corr_esc3_alt = $row["actiu_corr_esc3"] + $row["actiu_no_corr_esc3"] - $row["patrimoni_net_esc3"] - $row["passiu_corr_esc3"];

	/**PASSIU NO CORR**/ 
	$passiu_no_corr_esc1_alt = $row["passiu_no_corr_esc1"];
	if (is_null($row["passiu_no_corr_esc1"]) && !is_null($row["actiu_total_esc1"]) && !is_null($row["patrimoni_net_esc1"]) && !is_null($row["passiu_corr_esc1"]))
		$passiu_no_corr_esc1_alt = $row["actiu_total_esc1"] - $row["patrimoni_net_esc1"] - $row["passiu_corr_esc1"];
	elseif (is_null($row["passiu_no_corr_esc1"]) && !is_null($row["actiu_corr_esc1"]) && !is_null($row["actiu_no_corr_esc1"]) && !is_null($row["patrimoni_net_esc1"]) && !is_null($row["passiu_corr_esc1"]))
		$passiu_no_corr_esc1_alt = $row["actiu_corr_esc1"] + $row["actiu_no_corr_esc1"] - $row["patrimoni_net_esc1"] - $row["passiu_corr_esc1"];

	$passiu_no_corr_esc2_alt = $row["passiu_no_corr_esc2"];
	if (is_null($row["passiu_no_corr_esc2"]) && !is_null($row["actiu_total_esc2"]) && !is_null($row["patrimoni_net_esc2"]) && !is_null($row["passiu_corr_esc2"]))
		$passiu_no_corr_esc2_alt = $row["actiu_total_esc2"] - $row["patrimoni_net_esc2"] - $row["passiu_corr_esc2"];
	elseif (is_null($row["passiu_no_corr_esc2"]) && !is_null($row["actiu_corr_esc2"]) && !is_null($row["actiu_no_corr_esc2"]) && !is_null($row["patrimoni_net_esc2"]) && !is_null($row["passiu_corr_esc2"]))
		$passiu_no_corr_esc2_alt = $row["actiu_corr_esc2"] + $row["actiu_no_corr_esc2"] - $row["patrimoni_net_esc2"] - $row["passiu_corr_esc2"];

	$passiu_no_corr_esc3_alt = $row["passiu_no_corr_esc3"];
	if (is_null($row["passiu_no_corr_esc3"]) && !is_null($row["actiu_total_esc3"]) && !is_null($row["patrimoni_net_esc3"]) && !is_null($row["passiu_corr_esc3"]))
		$passiu_no_corr_esc3_alt = $row["actiu_total_esc3"] - $row["patrimoni_net_esc3"] - $row["passiu_corr_esc3"];
	elseif (is_null($row["passiu_no_corr_esc3"]) && !is_null($row["actiu_corr_esc3"]) && !is_null($row["actiu_no_corr_esc3"]) && !is_null($row["patrimoni_net_esc3"]) && !is_null($row["passiu_corr_esc3"]))
		$passiu_no_corr_esc3_alt = $row["actiu_corr_esc3"] + $row["actiu_no_corr_esc3"] - $row["patrimoni_net_esc3"] - $row["passiu_corr_esc3"];

	/**fi alternatives**/
	
	
	$id_form = $row['id_form'];
	$desc_esc0 = $row['desc_esc0']; $desc_esc1 = $row['desc_esc1']; $desc_esc2 = $row['desc_esc2'];  $desc_esc3 = $row['desc_esc3'];
	$extra_minim = 0;
	$extra_minim_d = 5;
	$extra_maxim = 0;
	$total_marge =340;
	$tipus_esc1 = ""; $tipus_esc2 = ""; $tipus_esc3 = "";
	
	for ($i=0; $i<count($array_ratis); $i++){
		if (($i>=0 && $i<=3) || ($i>=8 && $i<=11)) {
			$total_marge = 315;
		}
		/*if (($i>=4 && $i<=7) || ($i>=12 && $i<=15)) {
			$extra_maxim = 0; $total_marge =335; 
		}*/
		${$array_ratis[$i]."_esc0"} = number_format($row[$array_ratis[$i]."_esc0"],$array_decimals[$i],",",".") . $array_unitats[$i];
		${$array_ratis[$i]."_esc1"} = (is_null($row[$array_ratis[$i]."_esc1"]) ? "" : number_format($row[$array_ratis[$i]."_esc1"],$array_decimals[$i],",",".") . $array_unitats[$i]);
		${$array_ratis[$i]."_esc2"} = (is_null($row[$array_ratis[$i]."_esc2"]) ? "" : number_format($row[$array_ratis[$i]."_esc2"],$array_decimals[$i],",",".") . $array_unitats[$i]);
		${$array_ratis[$i]."_esc3"} = (is_null($row[$array_ratis[$i]."_esc3"]) ? "" : number_format($row[$array_ratis[$i]."_esc3"],$array_decimals[$i],",",".") . $array_unitats[$i]);
		/**** CASOS EXCEPCIONALS, DIVISIONS PER 0 ****/
		${$array_ratis[$i]."_esc0_excepcio"} = false;
		${$array_ratis[$i]."_esc1_excepcio"} = false;
		${$array_ratis[$i]."_esc2_excepcio"} = false;
		${$array_ratis[$i]."_esc3_excepcio"} = false;
		switch ($i){
			case 0: //Palancajament operatiu
				if ($row["xifra_neg_var_esc0"]==0 ) {
					${$array_ratis[$i]."_esc0"}= 1;	
					${$array_ratis[$i]."_esc0_excepcio"} = true;
				} 
				if (!empty(${$array_ratis[$i]."_esc1"}) && !is_null(${$array_ratis[$i]."_esc1"})) {
					if ($row["xifra_neg_var_esc1"]==0) {
						${$array_ratis[$i]."_esc1_excepcio"} = true;
					}
				} 
				if (!empty(${$array_ratis[$i]."_esc2"}) && !is_null(${$array_ratis[$i]."_esc2"})) {
					if ($row["xifra_neg_var_esc2"]==0) {
						${$array_ratis[$i]."_esc2_excepcio"} = true;
					}
				}
				if (!empty(${$array_ratis[$i]."_esc3"}) && !is_null(${$array_ratis[$i]."_esc3"})) {
					if ($row["xifra_neg_var_esc3"]==0) {
						${$array_ratis[$i]."_esc3_excepcio"} = true;
					}
				}
				break;
			case 1: //Palancajament financer
				//cas Quoficient de càrrega financera
				if (($row["res_abans_imp_esc0"]<0 || ($row["res_abans_imp_esc0"]+$row["desp_finan_esc0"]) == 0) ||($row["patrimoni_net_esc0"]==0) ){
					${$array_ratis[$i]."_esc0"}= 1;
					${$array_ratis[$i]."_esc0_excepcio"} = true;
				}
				
				if (!empty(${$array_ratis[$i]."_esc1"}) && 
					($row["res_abans_imp_esc1"]<0 || ($row["res_abans_imp_esc1"]+$row["desp_finan_esc1"]) == 0) || //R4/DIV0
					(($patrimoni_net_esc1_alt==0 && $row["dif_rent_esc1"]<0)) ){ //R6/DIV0 && R3<0
						${$array_ratis[$i]."_esc1_excepcio"} = true;
						$tipus_esc1 = "esquerra";
				}elseif (!empty(${$array_ratis[$i]."_esc1"}) &&($patrimoni_net_esc1_alt==0 && $row["dif_rent_esc1"]>=0)){
					${$array_ratis[$i]."_esc1_excepcio"} = true;
						$tipus_esc1 = "dreta";
				}
				
				
				if (!empty(${$array_ratis[$i]."_esc2"}) && 
					($row["res_abans_imp_esc2"]<0 || ($row["res_abans_imp_esc2"]+$row["desp_finan_esc2"]) == 0) || //R4/DIV0
					(($patrimoni_net_esc2_alt==0 && $row["dif_rent_esc2"]<0)) ){ //R6/DIV0 && R3<0
						${$array_ratis[$i]."_esc2_excepcio"} = true;
						$tipus_esc2 = "esquerra";
				}elseif (!empty(${$array_ratis[$i]."_esc2"}) &&($patrimoni_net_esc2_alt==0 && $row["dif_rent_esc2"]>=0)){
					${$array_ratis[$i]."_esc2_excepcio"} = true;
						$tipus_esc2 = "dreta";
				}
				
				
				if (!empty(${$array_ratis[$i]."_esc3"}) && 
					($row["res_abans_imp_esc3"]<0 || ($row["res_abans_imp_esc3"]+$row["desp_finan_esc3"]) == 0) || //R4/DIV0
					(($patrimoni_net_esc3_alt==0 && $row["dif_rent_esc3"]<0)) ){ //R6/DIV0 && R3<0
						${$array_ratis[$i]."_esc3_excepcio"} = true;
						$tipus_esc3 = "esquerra";
						
				}elseif (!empty(${$array_ratis[$i]."_esc3"}) && ($patrimoni_net_esc3_alt==0 && $row["dif_rent_esc3"]>=0)){
					${$array_ratis[$i]."_esc3_excepcio"} = true;
						$tipus_esc3 = "dreta";
				}
				
				
				break;
			case 3: // Quocient de càrrega financera 
				if ($row["res_abans_imp_esc0"]<0 || ($row["res_abans_imp_esc0"]+$row["desp_finan_esc0"]) == 0){ 
					${$array_ratis[$i]."_esc0"} = 66;
					${$array_ratis[$i]."_esc0_excepcio"} = true;
				} 
				if (!is_null(${$array_ratis[$i]."_esc1"}) && !empty(${$array_ratis[$i]."_esc1"})) {
					if ($row["res_abans_imp_esc1"]<0 || ($row["res_abans_imp_esc1"]+$row["desp_finan_esc1"]) == 0) {
						${$array_ratis[$i]."_esc1_excepcio"} = true;
					}
				} 
				if (!is_null(${$array_ratis[$i]."_esc2"}) && !empty(${$array_ratis[$i]."_esc2"})) {
					if ($row["res_abans_imp_esc2"]<0 || ($row["res_abans_imp_esc2"]+$row["desp_finan_esc2"]) == 0) {
						${$array_ratis[$i]."_esc2_excepcio"} = true;
					}
				} 
				if (!is_null(${$array_ratis[$i]."_esc3"}) && !empty(${$array_ratis[$i]."_esc3"})) {
					if ($row["res_abans_imp_esc3"]<0 || ($row["res_abans_imp_esc3"]+$row["desp_finan_esc3"]) == 0) {	
						${$array_ratis[$i]."_esc3_excepcio"} = true;
					}
				}
				break;
			case 5: //Endeutament
				if ($row["patrimoni_net_esc0"]==0) {
					${$array_ratis[$i]."_esc0"}=2.5;	
					${$array_ratis[$i]."_esc0_excepcio"} = true;
				} 
				if (!is_null(${$array_ratis[$i]."_esc1"}) && !empty(${$array_ratis[$i]."_esc1"})) {
					if ($patrimoni_net_esc1_alt==0) {
						${$array_ratis[$i]."_esc1_excepcio"} = true;
					}
				} 
				if (!is_null(${$array_ratis[$i]."_esc2"}) && !empty(${$array_ratis[$i]."_esc2"})) {
					if ($patrimoni_net_esc2_alt==0) {
						${$array_ratis[$i]."_esc2_excepcio"} = true;
					}
				}
				if (!is_null(${$array_ratis[$i]."_esc3"}) && !empty(${$array_ratis[$i]."_esc3"})) {
					if ($patrimoni_net_esc3_alt==0) {
						${$array_ratis[$i]."_esc3_excepcio"} = true;
					}
				}  
				break;
			case 7: //Fons maniobra
				if ($row["actiu_no_corr_esc0"]==0) {
					${$array_ratis[$i]."_esc0"}= 1;	
					${$array_ratis[$i]."_esc0_excepcio"} = true;
				} 
				if (!is_null(${$array_ratis[$i]."_esc1"}) && !empty(${$array_ratis[$i]."_esc1"})) {
					if ($actiu_no_corr_esc1_alt==0) {
						${$array_ratis[$i]."_esc1_excepcio"} = true;
					}
				} 
				if (!is_null(${$array_ratis[$i]."_esc2"}) && !empty(${$array_ratis[$i]."_esc2"})) {
					if ($actiu_no_corr_esc2_alt==0) {
						${$array_ratis[$i]."_esc2_excepcio"} = true;
					}
				} 
				if (!is_null(${$array_ratis[$i]."_esc3"}) && !empty(${$array_ratis[$i]."_esc3"})) {
					if ($actiu_no_corr_esc3_alt==0) {
						${$array_ratis[$i]."_esc3_excepcio"} = true;
					}
				} 
				break;
			case 8: //Ràtio caixa
				if ($row["passiu_corr_esc0"]==0) {
					${$array_ratis[$i]."_esc0"}= 0.4;	
					${$array_ratis[$i]."_esc0_excepcio"} = true;
				} 
				if (!is_null(${$array_ratis[$i]."_esc1"}) && !empty(${$array_ratis[$i]."_esc1"})) {
					if ($passiu_corr_esc1_alt==0) {
						${$array_ratis[$i]."_esc1_excepcio"} = true;
					}
				} 
				if (!is_null(${$array_ratis[$i]."_esc2"}) && !empty(${$array_ratis[$i]."_esc2"})) {
					if ($passiu_corr_esc2_alt==0) {
						${$array_ratis[$i]."_esc2_excepcio"} = true;
					}
				} 
				if (!is_null(${$array_ratis[$i]."_esc3"}) && !empty(${$array_ratis[$i]."_esc3"})) {
					if ($passiu_corr_esc3_alt==0) {
						${$array_ratis[$i]."_esc3_excepcio"} = true;
					}
				} 
				break;
			case 9: //Test àcid
				if ($row["passiu_corr_esc0"]==0) {
					${$array_ratis[$i]."_esc0"}= 1;	
					${$array_ratis[$i]."_esc0_excepcio"} = true;
				} 
				if (!is_null(${$array_ratis[$i]."_esc1"}) && !empty(${$array_ratis[$i]."_esc1"})) {
					if ($passiu_corr_esc1_alt==0) {
						${$array_ratis[$i]."_esc1_excepcio"} = true;
					}
				} 
				if (!is_null(${$array_ratis[$i]."_esc2"}) && !empty(${$array_ratis[$i]."_esc2"})) {
					if ($passiu_corr_esc2_alt==0) {
						${$array_ratis[$i]."_esc2_excepcio"} = true;
					}
				} 
				if (!is_null(${$array_ratis[$i]."_esc3"}) && !empty(${$array_ratis[$i]."_esc3"})) {
					if ($passiu_corr_esc3_alt==0) {
						${$array_ratis[$i]."_esc3_excepcio"} = true;
					}
				} 
				break;
			case 11: // Liquiditat
				if ($row["passiu_corr_esc0"]==0) {
					${$array_ratis[$i]."_esc0"}= 1;	
					${$array_ratis[$i]."_esc0_excepcio"} = true;
				} 
				if (!is_null(${$array_ratis[$i]."_esc1"}) && !empty(${$array_ratis[$i]."_esc1"})) {
					if ($passiu_corr_esc1_alt==0) {
						${$array_ratis[$i]."_esc1_excepcio"} = true;
					}
				} 
				if (!is_null(${$array_ratis[$i]."_esc2"}) && !empty(${$array_ratis[$i]."_esc2"})) {
					if ($passiu_corr_esc2_alt==0) {
						${$array_ratis[$i]."_esc2_excepcio"} = true;
					}
				} 
				if (!is_null(${$array_ratis[$i]."_esc3"}) && !empty(${$array_ratis[$i]."_esc3"})) {
					if ($passiu_corr_esc3_alt==0) {
						${$array_ratis[$i]."_esc3_excepcio"} = true;
					}
				} 
				break;
			case 13: //Cobertura d'interessos
				if ($row["desp_finan_esc0"]==0) {
					${$array_ratis[$i]."_esc0"}= 1.5;	
					${$array_ratis[$i]."_esc0_excepcio"} = true;
				} 
				if (!is_null(${$array_ratis[$i]."_esc1"}) && !empty(${$array_ratis[$i]."_esc1"})) {
					if ($row["desp_finan_esc1"]==0) {
						${$array_ratis[$i]."_esc1_excepcio"} = true;
					}
				} 
				if (!is_null(${$array_ratis[$i]."_esc2"}) && !empty(${$array_ratis[$i]."_esc2"})) {
					if ($row["desp_finan_esc2"]==0) {
						${$array_ratis[$i]."_esc2_excepcio"} = true;
					}
				} 
				if (!is_null(${$array_ratis[$i]."_esc3"}) && !empty(${$array_ratis[$i]."_esc3"})) {
					if ($row["desp_finan_esc3"]==0) {
						${$array_ratis[$i]."_esc3_excepcio"} = true;
					}
				} 
				break;
			case 14: //Cobertura del deute
				if ($row["cashflow_esc0"]==0) {
					${$array_ratis[$i]."_esc0"}= 5;	
					${$array_ratis[$i]."_esc0_excepcio"} = true;
				} 
				
				if (!is_null(${$array_ratis[$i]."_esc1"}) && !empty(${$array_ratis[$i]."_esc1"})) {
					if ($row["cashflow_esc1"]==0) {
						${$array_ratis[$i]."_esc1_excepcio"} = true;
					}
				} 
				if (!is_null(${$array_ratis[$i]."_esc2"}) && !empty(${$array_ratis[$i]."_esc2"})) {
					if ($row["cashflow_esc2"]==0) {
						${$array_ratis[$i]."_esc2_excepcio"} = true;
					}
				}  
				if (!is_null(${$array_ratis[$i]."_esc3"}) && !empty(${$array_ratis[$i]."_esc3"})) {
					if ($row["cashflow_esc3"]==0) {
						${$array_ratis[$i]."_esc3_excepcio"} = true;
					}
				}
				break;
			case 15: //Solvència
				if ($row["passiu_corr_esc0"]+$row["passiu_no_corr_esc0"]==0) {
					${$array_ratis[$i]."_esc0"}= 1;	
					${$array_ratis[$i]."_esc0_excepcio"} = true;
				}  
				if (!is_null(${$array_ratis[$i]."_esc1"}) && !empty(${$array_ratis[$i]."_esc1"})) {
					if ($passiu_corr_esc1_alt+$passiu_no_corr_esc1_alt==0) {
						${$array_ratis[$i]."_esc1_excepcio"} = true;
					}
				}  
				if (!is_null(${$array_ratis[$i]."_esc2"}) && !empty(${$array_ratis[$i]."_esc2"})) {
					if ($passiu_corr_esc2_alt+$passiu_no_corr_esc2_alt==0) {
						${$array_ratis[$i]."_esc2_excepcio"} = true;
					}
				}  
				if (!is_null(${$array_ratis[$i]."_esc3"}) && !empty(${$array_ratis[$i]."_esc3"})) {
					if ($passiu_corr_esc3_alt+$passiu_no_corr_esc3_alt==0) {
						${$array_ratis[$i]."_esc3_excepcio"} = true;
					}
				}
				break;
		}
		
		

		$valor_esc0 = (${$array_ratis[$i]."_esc0_excepcio"} ? ${$array_ratis[$i]."_esc0"} : $row[$array_ratis[$i]."_esc0"]);
		
		${"array_".$array_ratis[$i]} = array();
		if (!empty(${$array_ratis[$i]."_esc1"})) array_push(${"array_".$array_ratis[$i]},abs($row[$array_ratis[$i]."_esc1"]-$valor_esc0));
		if (!empty(${$array_ratis[$i]."_esc2"})) array_push(${"array_".$array_ratis[$i]},abs($row[$array_ratis[$i]."_esc2"]-$valor_esc0));
		if (!empty(${$array_ratis[$i]."_esc3"})) array_push(${"array_".$array_ratis[$i]},abs($row[$array_ratis[$i]."_esc3"]-$valor_esc0));
		if (count(${"array_".$array_ratis[$i]})>0){
			${"limit_".$array_ratis[$i]} = max(${"array_".$array_ratis[$i]});

			${$array_ratis[$i]."_min"} = 0; ${$array_ratis[$i]."_max"} = 0;

			if (${"limit_".$array_ratis[$i]} <= $array_minims[$i]) {
				${"limit_".$array_ratis[$i]} =  $array_minims[$i];
			}elseif (${"limit_".$array_ratis[$i]} >= $array_maxims[$i]) {
				${"limit_".$array_ratis[$i]} = $array_maxims[$i];
			}

			
			${$array_ratis[$i]."_min"} = $valor_esc0 - ${"limit_".$array_ratis[$i]};
			${$array_ratis[$i]."_max"} = $valor_esc0 + ${"limit_".$array_ratis[$i]};
			
			//if ($i==3) echo ${$array_ratis[$i]."_min"} . "//" . $valor_esc0 . "//" . ${$array_ratis[$i]."_max"};
			/*if ($i==0) {
				echo $array_ratis[$i] . ": Min: " . ${$array_ratis[$i]."_min"} . "<--> Max:" . ${$array_ratis[$i]."_max"} ."</br>";
				echo "Límit: " . ${"limit_".$array_ratis[$i]} ."</br>";
				echo "Fórmula esc1: " . $row[$array_ratis[$i]."_esc1"] . " * " . $total_marge . '/' . ${$array_ratis[$i]."_min"} . "=" . (($row[$array_ratis[$i]."_esc1"])*$total_marge)/${$array_ratis[$i]."_max"} ."</br>";
				//echo "Fórmula esc2: " . $row[$array_ratis[$i]."_esc2"] . " * 5 / " .${$array_ratis[$i]."_min"} . "=" . ($row[$array_ratis[$i]."_esc2"]*5)/${$array_ratis[$i]."_min"};
			} */

			/***escenari 1 ***/
			${"marge_".$array_ratis[$i]."_esc1"} = ($row[$array_ratis[$i]."_esc1"]-${$array_ratis[$i]."_min"})/(${$array_ratis[$i]."_max"}-${$array_ratis[$i]."_min"})*$total_marge;
			if (($row[$array_ratis[$i]."_esc1"]<$valor_esc0) && $row[$array_ratis[$i]."_esc1"]>=${$array_ratis[$i]."_min"})
				${"marge_".$array_ratis[$i]."_esc1"} +=10;
			else
				${"marge_".$array_ratis[$i]."_esc1"} +=20;
			/***escenari2***/
			${"marge_".$array_ratis[$i]."_esc2"} = ($row[$array_ratis[$i]."_esc2"]-${$array_ratis[$i]."_min"})/(${$array_ratis[$i]."_max"}-${$array_ratis[$i]."_min"})*$total_marge;
			if (($row[$array_ratis[$i]."_esc2"]<$valor_esc0) && $row[$array_ratis[$i]."_esc2"]>=${$array_ratis[$i]."_min"})
				${"marge_".$array_ratis[$i]."_esc2"} +=10;
			else
				${"marge_".$array_ratis[$i]."_esc2"} +=20;
			/***escenari3***/
			${"marge_".$array_ratis[$i]."_esc3"} = ($row[$array_ratis[$i]."_esc3"]-${$array_ratis[$i]."_min"})/(${$array_ratis[$i]."_max"}-${$array_ratis[$i]."_min"})*$total_marge;
			if (($row[$array_ratis[$i]."_esc3"]<$valor_esc0) && $row[$array_ratis[$i]."_esc3"]>=${$array_ratis[$i]."_min"})
				${"marge_".$array_ratis[$i]."_esc3"} +=10;
			else
				${"marge_".$array_ratis[$i]."_esc3"} +=20;


			if (($i>=4 && $i<=7) || ($i>=12 && $i<=15)) {
				${"marge_".$array_ratis[$i]."_esc1"} = (${"marge_".$array_ratis[$i]."_esc1"}<5 ? $extra_minim_d : (${"marge_".$array_ratis[$i]."_esc1"}>=340 ? 340 : ${"marge_".$array_ratis[$i]."_esc1"}));
				${"marge_".$array_ratis[$i]."_esc2"} = (${"marge_".$array_ratis[$i]."_esc2"}<5 ? $extra_minim_d : (${"marge_".$array_ratis[$i]."_esc2"}>=340 ? 340 : ${"marge_".$array_ratis[$i]."_esc2"}));
				${"marge_".$array_ratis[$i]."_esc3"} = (${"marge_".$array_ratis[$i]."_esc3"}<5 ? $extra_minim_d : (${"marge_".$array_ratis[$i]."_esc3"}>=340 ? 340 : ${"marge_".$array_ratis[$i]."_esc3"}));
				
				/*** excepcions ***/
				if (${$array_ratis[$i]."_esc1_excepcio"} && $i!=3 && $i!=1) ${"marge_".$array_ratis[$i]."_esc1"}  = 340; 
				elseif (${$array_ratis[$i]."_esc1_excepcio"} && $i==1 && $tipus_esc1=="dreta") ${"marge_".$array_ratis[$i]."_esc1"}  = 335; 
				elseif (${$array_ratis[$i]."_esc1_excepcio"} && ($i==3 || ($i==1 && $tipus_esc1=="esquerra"))) ${"marge_".$array_ratis[$i]."_esc1"} = $extra_minim_d;
				
				if (${$array_ratis[$i]."_esc2_excepcio"} && $i!=3 && $i!=1) ${"marge_".$array_ratis[$i]."_esc2"}  = 340; 
				elseif (${$array_ratis[$i]."_esc2_excepcio"} && $i==1 && $tipus_esc2=="dreta") ${"marge_".$array_ratis[$i]."_esc2"}  = 335; 
				elseif (${$array_ratis[$i]."_esc2_excepcio"} && ($i==3 || ($i==1 && $tipus_esc2=="esquerra"))) ${"marge_".$array_ratis[$i]."_esc2"} = $extra_minim_d;
				
				if (${$array_ratis[$i]."_esc3_excepcio"} && $i!=3 && $i!=1) ${"marge_".$array_ratis[$i]."_esc3"}  = 340; 
				elseif (${$array_ratis[$i]."_esc3_excepcio"} && $i==1 && $tipus_esc3=="dreta") ${"marge_".$array_ratis[$i]."_esc3"}  = 335; 
				elseif (${$array_ratis[$i]."_esc3_excepcio"} && ($i==3 || ($i==1 && $tipus_esc3=="esquerra"))) ${"marge_".$array_ratis[$i]."_esc3"} = $extra_minim_d;
				
				if ($row[$array_ratis[$i]."_esc1"]==$row[$array_ratis[$i]."_esc0"]) ${"marge_".$array_ratis[$i]."_esc1"} =170;
				if ($row[$array_ratis[$i]."_esc2"]==$row[$array_ratis[$i]."_esc0"]) ${"marge_".$array_ratis[$i]."_esc2"} =170;
				if ($row[$array_ratis[$i]."_esc3"]==$row[$array_ratis[$i]."_esc0"]) ${"marge_".$array_ratis[$i]."_esc3"} =170;
				
				/*if (${$array_ratis[$i]."_esc2_excepcio"} && $i!=3 && ($i!=2 || ($i==2 && $tipus_esc1=="dreta"))) {
					echo "holaaaa" . $i;
				}*/

			}else {
				${"marge_".$array_ratis[$i]."_esc1"} = (${"marge_".$array_ratis[$i]."_esc1"}<5 ? $extra_minim : (${"marge_".$array_ratis[$i]."_esc1"}>350 ? 335 : ${"marge_".$array_ratis[$i]."_esc1"}));
				${"marge_".$array_ratis[$i]."_esc2"} = (${"marge_".$array_ratis[$i]."_esc2"}<5 ? $extra_minim : (${"marge_".$array_ratis[$i]."_esc2"}>350 ? 335 : ${"marge_".$array_ratis[$i]."_esc2"}));
				${"marge_".$array_ratis[$i]."_esc3"} = (${"marge_".$array_ratis[$i]."_esc3"}<5 ? $extra_minim : (${"marge_".$array_ratis[$i]."_esc3"}>350 ? 335 : ${"marge_".$array_ratis[$i]."_esc3"}));
				
				if ($row[$array_ratis[$i]."_esc1"]==$row[$array_ratis[$i]."_esc0"]) ${"marge_".$array_ratis[$i]."_esc1"} =170;
				if ($row[$array_ratis[$i]."_esc2"]==$row[$array_ratis[$i]."_esc0"]) ${"marge_".$array_ratis[$i]."_esc2"} =170;
				if ($row[$array_ratis[$i]."_esc3"]==$row[$array_ratis[$i]."_esc0"]) ${"marge_".$array_ratis[$i]."_esc3"} =170;
				
				/*** excepcions ***/
				if (${$array_ratis[$i]."_esc1_excepcio"} && $i!=3 && $i!=1) ${"marge_".$array_ratis[$i]."_esc1"}  = 335; 
				elseif (${$array_ratis[$i]."_esc1_excepcio"} && $i==1 && $tipus_esc1=="dreta") ${"marge_".$array_ratis[$i]."_esc1"}  = 335; 
				elseif (${$array_ratis[$i]."_esc1_excepcio"} && ($i==3 || ($i==1 && $tipus_esc1=="esquerra"))) ${"marge_".$array_ratis[$i]."_esc1"} = $extra_minim;
				
				if (${$array_ratis[$i]."_esc2_excepcio"} && $i!=3 && $i!=1) ${"marge_".$array_ratis[$i]."_esc2"}  = 335; 
				elseif (${$array_ratis[$i]."_esc2_excepcio"} && $i==1 && $tipus_esc2=="dreta") ${"marge_".$array_ratis[$i]."_esc2"}  = 335; 
				elseif (${$array_ratis[$i]."_esc2_excepcio"} && ($i==3 || ($i==1 && $tipus_esc2=="esquerra"))) ${"marge_".$array_ratis[$i]."_esc2"} = $extra_minim;
				
				if (${$array_ratis[$i]."_esc3_excepcio"} && $i!=3 && $i!=1) ${"marge_".$array_ratis[$i]."_esc3"}  = 335; 
				elseif (${$array_ratis[$i]."_esc3_excepcio"} && $i==1 && $tipus_esc3=="dreta") ${"marge_".$array_ratis[$i]."_esc3"}  = 335; 
				elseif (${$array_ratis[$i]."_esc3_excepcio"} && ($i==3 || ($i==1 && $tipus_esc3=="esquerra"))) ${"marge_".$array_ratis[$i]."_esc3"} = $extra_minim;
				
			}
		}
	}
	
	
	/***comprovam si hi ha alguna de les variables per pintar els escenaris a la llegenda ***/
	$llegenda_esc1 = "hidden";
	if (!empty($row['palan_operatiu_esc1']) || !empty($row['palan_finan_esc1']) || !empty($row['dif_rent_esc1']) || !empty($row['carga_finan_esc1']) || 
	   !empty($row['auto_finan_esc1']) || !empty($row['endeutament_esc1']) || !empty($row['obligacions_lp_esc1']) || !empty($row['fons_maniobra_esc1']) || 
	   !empty($row['ratio_caixa_esc1']) || !empty($row['test_acid_esc1']) || !empty($row['mitja_cobra_esc1']) || !empty($row['liquiditat_esc1']) || 
	   !empty($row['rati_deute_esc1']) || !empty($row['cobertura_inter_esc1']) || !empty($row['cobertura_deuta_esc1']) || !empty($row['solvencia_esc1']) ) {
		$llegenda_esc1 = "visible";
	}
	$llegenda_esc2 = "hidden";
	if (!empty($row['palan_operatiu_esc2']) || !empty($row['palan_finan_esc2']) || !empty($row['dif_rent_esc2']) || !empty($row['carga_finan_esc2']) || 
	   !empty($row['auto_finan_esc2']) || !empty($row['endeutament_esc2']) || !empty($row['obligacions_lp_esc2']) || !empty($row['fons_maniobra_esc2']) || 
	   !empty($row['ratio_caixa_esc2']) || !empty($row['test_acid_esc2']) || !empty($row['mitja_cobra_esc2']) || !empty($row['liquiditat_esc2']) || 
	   !empty($row['rati_deute_esc2']) || !empty($row['cobertura_inter_esc2']) || !empty($row['cobertura_deuta_esc2']) || !empty($row['solvencia_esc2']) ) {
		$llegenda_esc2 = "visible";
	}
	$llegenda_esc3 = "hidden";
	if (!empty($row['palan_operatiu_esc3']) || !empty($row['palan_finan_esc3']) || !empty($row['dif_rent_esc3']) || !empty($row['carga_finan_esc3']) || 
	   !empty($row['auto_finan_esc3']) || !empty($row['endeutament_esc3']) || !empty($row['obligacions_lp_esc3']) || !empty($row['fons_maniobra_esc3']) || 
	   !empty($row['ratio_caixa_esc3']) || !empty($row['test_acid_esc3']) || !empty($row['mitja_cobra_esc3']) || !empty($row['liquiditat_esc3']) || 
	   !empty($row['rati_deute_esc3']) || !empty($row['cobertura_inter_esc3']) || !empty($row['cobertura_deuta_esc3']) || !empty($row['solvencia_esc3']) ) {
		$llegenda_esc3 = "visible";
	}
	
}
?>