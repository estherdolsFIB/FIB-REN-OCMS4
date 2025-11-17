<?php 

if (!isset($subseccio1) && !isset($subseccio2) && !isset($subseccio3) && !isset($subseccio4)) {
	$subseccio1 ="none";
	$subseccio2 ="none";
	$subseccio3 ="none";
	$subseccio4 ="none";
}

if (!empty($_GET["subseccio"]) && $_GET["subseccio"]==1) $subseccio1 ="block";
elseif (!empty($_GET["subseccio"]) && $_GET["subseccio"]==2) $subseccio2 ="block";
elseif (!empty($_GET["subseccio"]) && $_GET["subseccio"]==3) $subseccio3 ="block";
elseif (!empty($_GET["subseccio"]) && $_GET["subseccio"]==4) $subseccio4 ="block";

$rati1_img = '';
$rati1_estat_es = '';
$rati1_estat_ca = '';
$rati1_esc = '';
$rati1_esc2 = '';
$rati1_esc3 = '';
$rati1_array_esc = array();
$rati1_escenari_es = '';
$rati1_escenari_ca = '';
$rati2_img = '';
$rati2_estat_es = '';
$rati2_estat_ca = '';
$rati2_esc = '';
$rati2_esc2 = '';
$rati2_esc3 = '';
$rati2_array_esc = array();
$rati2_escenari_es = '';
$rati2_escenari_ca = '';
$rati3_img = '';
$rati3_estat_es = '';
$rati3_estat_ca = '';
$rati3_esc = '';
$rati3_esc2 = '';
$rati3_esc3 = '';
$rati3_array_esc = array();
$rati3_escenari_es = '';
$rati3_escenari_ca = '';
$rati4_img = '';
$rati4_estat_es = '';
$rati4_estat_ca = '';
$rati4_esc = '';
$rati4_esc2 = '';
$rati4_esc3 = '';
$rati4_array_esc = array();
$rati4_escenari_es = '';
$rati4_escenari_ca = '';


$rati5_img = '';
$rati5_estat_es = '';
$rati5_estat_ca = '';
$rati5_esc = '';
$rati5_esc2 = '';
$rati5_esc3 = '';
$rati5_array_esc = array();
$rati5_escenari_es = '';
$rati5_escenari_ca = '';
$rati6_img = '';
$rati6_estat_es = '';
$rati6_estat_ca = '';
$rati6_esc = '';
$rati6_esc2 = '';
$rati6_esc3 = '';
$rati6_array_esc = array();
$rati6_escenari_es = '';
$rati6_escenari_ca = '';
$rati7_img = '';
$rati7_estat_es = '';
$rati7_estat_ca = '';
$rati7_esc = '';
$rati7_esc2 = '';
$rati7_esc3 = '';
$rati7_array_esc = array();
$rati7_escenari_es = '';
$rati7_escenari_ca = '';
$rati8_img = '';
$rati8_estat_es = '';
$rati8_estat_ca = '';
$rati8_esc = '';
$rati8_esc2 = '';
$rati8_esc3 = '';
$rati8_array_esc = array();
$rati8_escenari_es = '';
$rati8_escenari_ca = '';
$rati9_img = '';
$rati9_estat_es = '';
$rati9_estat_ca = '';
$rati9_esc = '';
$rati9_esc2 = '';
$rati9_esc3 = '';
$rati9_array_esc = array();
$rati9_escenari_es = '';
$rati9_escenari_ca = '';
$rati10_img = '';
$rati10_estat_es = '';
$rati10_estat_ca = '';
$rati10_esc = '';
$rati10_esc2 = '';
$rati10_esc3 = '';
$rati10_array_esc = array();
$rati10_escenari_es = '';
$rati10_escenari_ca = '';
$rati11_img = '';
$rati11_estat_es = '';
$rati11_estat_ca = '';
$rati11_esc = '';
$rati11_esc2 = '';
$rati11_esc3 = '';
$rati11_array_esc = array();
$rati11_escenari_es = '';
$rati11_escenari_ca = '';
$rati12_img = '';
$rati12_estat_es = '';
$rati12_estat_ca = '';
$rati12_esc = '';
$rati12_esc2 = '';
$rati12_esc3 = '';
$rati12_array_esc = array();
$rati12_escenari_es = '';
$rati12_escenari_ca = '';
$rati13_img = '';
$rati13_estat_es = '';
$rati13_estat_ca = '';
$rati13_esc = '';
$rati13_esc2 = '';
$rati13_esc3 = '';
$rati13_array_esc = array();
$rati13_escenari_es = '';
$rati13_escenari_ca = '';
$rati14_img = '';
$rati14_estat_es = '';
$rati14_estat_ca = '';
$rati14_esc = '';
$rati14_esc2 = '';
$rati14_esc3 = '';
$rati14_array_esc = array();
$rati14_escenari_es = '';
$rati14_escenari_ca = '';
$rati15_img = '';
$rati15_estat_es = '';
$rati15_estat_ca = '';
$rati15_esc = '';
$rati15_esc2 = '';
$rati15_esc3 = '';
$rati15_array_esc = array();
$rati15_escenari_es = '';
$rati15_escenari_ca = '';
$rati16_img = '';
$rati16_estat_es = '';
$rati16_estat_ca = '';
$rati16_esc = '';
$rati16_esc2 = '';
$rati16_esc3 = '';
$rati16_array_esc = array();
$rati16_escenari_es = '';
$rati16_escenari_ca = '';

/***************** SUBSECCIÓ 1 *****************/


if ($row["palan_operatiu_esc0"]>1.05 || $palan_operatiu_esc0_excepcio){
	$rati1_img = 'img/icona1.png';
	$rati1_estat_es = 'Los resultados varían más que proporcionalmente a las ventas';
	$rati1_estat_ca = 'Els resultats varien de manera més que proporcional a les vendes';
}elseif ($row["palan_operatiu_esc0"] <= 1.05 && $row["palan_operatiu_esc0"]>=0.95){
	$rati1_img = 'img/icona2.png';
	$rati1_estat_es = 'Los resultados varían de forma proporcional a las ventas';
	$rati1_estat_ca = 'Els resultats varien de manera proporcional a les vendes';
}elseif ($row["palan_operatiu_esc0"] < 0.95){
	$rati1_img = 'img/icona3.png';
	$rati1_estat_es = 'Los resultados varían menos que proporcionalmente a las ventas';
	$rati1_estat_ca = 'Els resultats varien de manera menys que proporcional a les vendes';
}
$array_rati1 = array();
$array_rati1_ex = array();
if (!empty($palan_operatiu_esc1)) $array_rati1+=["1" => $row["palan_operatiu_esc1"]];
if (!empty($palan_operatiu_esc2)) $array_rati1+=["2" => $row["palan_operatiu_esc2"]];
if (!empty($palan_operatiu_esc3)) $array_rati1+=["3" => $row["palan_operatiu_esc3"]];


if (count($array_rati1)>1) {
	if ($palan_operatiu_esc1_excepcio || $palan_operatiu_esc2_excepcio || $palan_operatiu_esc3_excepcio) {
		if ($palan_operatiu_esc1_excepcio) $max_valor = 1;
		elseif ($palan_operatiu_esc2_excepcio) $max_valor = 2;
		elseif ($palan_operatiu_esc3_excepcio) $max_valor = 3;
		
	}else 
		$max_valor = array_search(max($array_rati1), $array_rati1);
	
	if ($max_valor == 1 && $row["palan_operatiu_esc1"] == $row["palan_operatiu_esc2"])
		array_push($rati1_array_esc,"bolla_grisa_llegenda");
	if ($max_valor == 1 && $row["palan_operatiu_esc1"] == $row["palan_operatiu_esc3"])
		array_push($rati1_array_esc,"bolla_taronja2_llegenda");

	if ($max_valor == 2 && $row["palan_operatiu_esc2"] == $row["palan_operatiu_esc1"])
		array_push($rati1_array_esc,"bolla_negre_llegenda");
	if ($max_valor == 2 && $row["palan_operatiu_esc2"] == $row["palan_operatiu_esc3"])
		array_push($rati1_array_esc,"bolla_taronja2_llegenda");

	if ($max_valor == 3 && $row["palan_operatiu_esc3"] == $row["palan_operatiu_esc1"])
		array_push($rati1_array_esc,"bolla_negre_llegenda");
	if ($max_valor == 3 && $row["palan_operatiu_esc3"] == $row["palan_operatiu_esc2"])
		array_push($rati1_array_esc,"bolla_grisa_llegenda");
	
	$rati1_esc = ($max_valor==1 ? "bolla_negre_llegenda" : ($max_valor==2 ? "bolla_grisa_llegenda" : "bolla_taronja2_llegenda"));
	$rati1_escenari_es = 'Mejor escenario';
	$rati1_escenari_ca = 'Millor escenari';
}elseif (count($array_rati1)==1){
	$escenari = array_search(max($array_rati1), $array_rati1);	
	$rati1_esc = ($escenari==1 ? "bolla_negre_llegenda" : ($escenari==2 ? "bolla_grisa_llegenda" : "bolla_taronja2_llegenda"));
	if ($row["palan_operatiu_esc".$escenari]>$row["palan_operatiu_esc0"] || ${"palan_operatiu_esc".$escenari."_excepcio"}) {
		$rati1_escenari_es = 'Mejora el resultado'; $rati1_escenari_ca = 'Millora el resultat';
	}else {
		$rati1_escenari_es = 'No mejora el resultado'; $rati1_escenari_ca = 'No millora el resultat';
	}
}
	



/*if (($palan_finan_esc0  > 1 && $dif_rent_esc0>0) || ($palan_finan_esc0  < 1 && $dif_rent_esc0<0)){
	$rati2_img = 'img/icona1.png';
	$rati2_estat_es = 'El endeudamiento tiene un efecto positivo sobre el retorno de la inversión.';
	$rati2_estat_ca = 'L\'endeutament té un efecte positiu sobre el retorn de la inversió.';
}elseif (($palan_finan_esc0  >= 1 && $dif_rent_esc0<=0) || ($palan_finan_esc0  <= 1 && $dif_rent_esc0>=0)){
	$rati2_img = 'img/icona3.png';
	$rati2_estat_es = 'El endeudamiento tiene un efecto negativo sobre el retorno de la inversión.';
	$rati2_estat_ca = 'L\'endeutament té un efecte negatiu sobre el retorn de la inversió.';
}*/
$array_rati2 = array();
if (!empty($palan_finan_esc1)) $array_rati2+=["1" => $row["palan_finan_esc1"]];
if (!empty($palan_finan_esc2)) $array_rati2+=["2" => $row["palan_finan_esc2"]];
if (!empty($palan_finan_esc3)) $array_rati2+=["3" => $row["palan_finan_esc3"]];


$array_rati3 = array();
if (!empty($dif_rent_esc1)) $array_rati3+=["1" => $row["dif_rent_esc1"]];
if (!empty($dif_rent_esc2)) $array_rati3+=["2" => $row["dif_rent_esc2"]];
if (!empty($dif_rent_esc3)) $array_rati3+=["3" => $row["dif_rent_esc3"]];


if (count($array_rati2)>1) {
	$max_valor = array_search(max($array_rati2), $array_rati2);
	$max_rati3 = array_search(max($array_rati3), $array_rati3);	
	//miram el diferencial del major valor de palancajament
	if ($max_rati3<0) {
		$max_valor = array_search(min($array_rati2), $array_rati2);
	}elseif(${"dif_rent_esc".$max_valor}>0) {
		$max_valor = $max_valor;
	}else{
		if (count($array_rati2)>1) {
			unset($array_rati2[$max_valor]);
			$max_valor = array_search(max($array_rati2), $array_rati2);
			if(${"dif_rent_esc".$max_valor}>0) {
				$max_valor=$max_valor;
			}else{
				unset($array_rati2[$max_valor]);
				$max_valor = $array_rati2[0];
			}
		}else { //només 1 element
			$max_valor = $array_rati2[0];
		}
	}
	
	if ($palan_finan_esc1_excepcio || $palan_finan_esc2_excepcio || $palan_finan_esc3_excepcio) {
		if ($palan_finan_esc1_excepcio && ($row["patrimoni_net_esc1"]==0 && $row["dif_rent_esc1"]>=0)) $max_valor = 1;
		elseif ($palan_finan_esc2_excepcio && ($row["patrimoni_net_esc2"]==0 && $row["dif_rent_esc2"]>=0)) $max_valor = 2;
		elseif ($palan_finan_esc3_excepcio && ($row["patrimoni_net_esc3"]==0 && $row["dif_rent_esc3"]>=0)) $max_valor = 3;	
	}
	
	
	if ($max_valor == 1 && $row["palan_finan_esc1"] == $row["palan_finan_esc2"])
		array_push($rati2_array_esc,"bolla_grisa_llegenda");
	if ($max_valor == 1 && $row["palan_finan_esc1"] == $row["palan_finan_esc3"])
		array_push($rati2_array_esc,"bolla_taronja2_llegenda");
	
	if ($max_valor == 2 && $row["palan_finan_esc2"] == $row["palan_finan_esc1"])
		array_push($rati2_array_esc,"bolla_negre_llegenda");
	if ($max_valor == 2 && $row["palan_finan_esc2"] == $row["palan_finan_esc3"])
		array_push($rati2_array_esc,"bolla_taronja2_llegenda");
	
	if ($max_valor == 3 && $row["palan_finan_esc3"] == $row["palan_finan_esc1"])
		array_push($rati2_array_esc,"bolla_negre_llegenda");
	if ($max_valor == 3 && $row["palan_finan_esc3"] == $row["palan_finan_esc2"])
		array_push($rati2_array_esc,"bolla_grisa_llegenda");

	$rati2_esc = ($max_valor==1 ? "bolla_negre_llegenda" : ($max_valor==2 ? "bolla_grisa_llegenda" : "bolla_taronja2_llegenda"));
	$rati2_escenari_es = 'Mejor escenario';
	$rati2_escenari_ca = 'Millor escenari';
	
}elseif (count($array_rati2)==1){
	$escenari = array_search(max($array_rati2), $array_rati2);	
	$rati2_esc = ($escenari==1 ? "bolla_negre_llegenda" : ($escenari==2 ? "bolla_grisa_llegenda" : "bolla_taronja2_llegenda"));
	if (($row["dif_rent_esc".$escenari] > 0 &&  $row["palan_finan_esc".$escenari] > $row["palan_finan_esc0"]) || 
	   ($row["dif_rent_esc".$escenari] < 0 &&  $row["palan_finan_esc".$escenari] < $row["palan_finan_esc0"])) {
		$rati2_escenari_es = 'Mejora el resultado'; $rati2_escenari_ca = 'Millora el resultat';
	}else {
		$rati2_escenari_es = 'No mejora el resultado'; $rati2_escenari_ca = 'No millora el resultat';
	}
}
if ((!$palan_finan_esc0_excepcio && (($row["palan_finan_esc0"] > 1.05 && $row["dif_rent_esc0"]>0) || ($row["palan_finan_esc0"] < 0.95 && $row["dif_rent_esc0"]<0))) || 
	($palan_finan_esc0_excepcio && ($row["patrimoni_net_esc0"]==0 && $row["dif_rent_esc0"]>=0)) ){ //R6/DIV0
	$rati2_img = 'img/icona1.png';
	$rati2_estat_es = 'El endeudamiento tiene un efecto positivo sobre el retorno de la inversión';
	$rati2_estat_ca = 'L\'endeutament té un efecte positiu sobre el retorn de la inversió';
}elseif ((!$palan_finan_esc0_excepcio && (($row["palan_finan_esc0"] < 0.95 && $row["dif_rent_esc0"]>0) || ($row["palan_finan_esc0"] > 1.05 && $row["dif_rent_esc0"]<0))) || 
		($palan_finan_esc0_excepcio && ($row["res_abans_imp_esc0"]<0 || ($row["res_abans_imp_esc0"]+$row["desp_finan_esc0"]) == 0) || //R4/DIV0
		($row["patrimoni_net_esc0"]==0 && $row["dif_rent_esc0"]<0))){
	$rati2_img = 'img/icona3.png';
	$rati2_estat_es = 'El endeudamiento tiene un efecto negativo sobre el retorno de la inversión';
	$rati2_estat_ca = 'L\'endeutament té un efecte negatiu sobre el retorn de la inversió';
}elseif (((($row["palan_finan_esc0"] <= 1.05 && $row["palan_finan_esc0"] >= 0.95) && ($row["dif_rent_esc0"]>0 || $row["dif_rent_esc0"]<0)) || $row["dif_rent_esc0"]==0)){
	$rati2_img = 'img/icona2.png';
	$rati2_estat_es = 'El endeudamiento tiene un efecto neutro sobre el retorno de la inversión';
	$rati2_estat_ca = 'L\'endeutament té un efecte neutre sobre el retorn de la inversió';
}






if ($row["dif_rent_esc0"]>0){
	$rati3_img = 'img/icona1.png';
	$rati3_estat_es = 'El activo se rentabiliza por encima del coste asumido para financiarlo';
	$rati3_estat_ca = 'L’actiu es rendibilitza part damunt del cost assumit per finançar-lo';
}elseif ($row["dif_rent_esc0"]<=0){
	$rati3_img = 'img/icona3.png';
	$rati3_estat_es = 'El activo se rentabiliza por debajo del coste asumido para financiarlo';
	$rati3_estat_ca = 'L’actiu es rendibilitza per sota del cost assumit per finançar-lo';
} 

if (count($array_rati3)>1) {
	$max_valor = array_search(max($array_rati3), $array_rati3);
	
	if ($max_valor == 1 && $row["dif_rent_esc1"] == $row["dif_rent_esc2"])
		array_push($rati3_array_esc,"bolla_grisa_llegenda");
	if ($max_valor == 1 && $row["dif_rent_esc1"] == $row["dif_rent_esc3"])
		array_push($rati3_array_esc,"bolla_taronja2_llegenda");
	
	if ($max_valor == 2 && $row["dif_rent_esc2"] == $row["dif_rent_esc1"])
		array_push($rati3_array_esc,"bolla_negre_llegenda");
	if ($max_valor == 2 && $row["dif_rent_esc2"] == $row["dif_rent_esc3"])
		array_push($rati3_array_esc,"bolla_taronja2_llegenda");
	
	if ($max_valor == 3 && $row["dif_rent_esc3"] == $row["dif_rent_esc1"])
		array_push($rati3_array_esc,"bolla_negre_llegenda");
	if ($max_valor == 3 && $row["dif_rent_esc3"] == $row["dif_rent_esc2"])
		array_push($rati3_array_esc,"bolla_grisa_llegenda");
	
	$rati3_esc = ($max_valor==1 ? "bolla_negre_llegenda" : ($max_valor==2 ? "bolla_grisa_llegenda" : "bolla_taronja2_llegenda"));
	$rati3_escenari_es = 'Mejor escenario';
	$rati3_escenari_ca = 'Millor escenari';
}elseif (count($array_rati3)==1){
	$escenari = array_search(max($array_rati3), $array_rati3);	
	$rati3_esc = ($escenari==1 ? "bolla_negre_llegenda" : ($escenari==2 ? "bolla_grisa_llegenda" : "bolla_taronja2_llegenda"));
	if ($row["dif_rent_esc".$escenari]>$row["dif_rent_esc0"]) {
		$rati3_escenari_es = 'Mejora el resultado'; $rati3_escenari_ca = 'Millora el resultat';
	}else {
		$rati3_escenari_es = 'No mejora el resultado'; $rati3_escenari_ca = 'No millora el resultat';
	}
}



if ($carga_finan_esc0_excepcio){
	$rati4_img = 'img/icona3.png';
	$rati4_estat_es = 'Los gastos financieros agravan una situación de pérdida';
	$rati4_estat_ca = 'Les despeses financeres agreugen una situació de pèrdua';
}elseif ($row["carga_finan_esc0"] > 70){
	$rati4_img = 'img/icona1.png';
	$rati4_estat_es = 'Los gastos financieros consumen menos de un tercio de los beneficios';
	$rati4_estat_ca = 'Les despeses financeres consumeixen menos d’un terç dels beneficis';
}elseif ($row["carga_finan_esc0"] <= 70 && $row["carga_finan_esc0"]>=60){
	$rati4_img = 'img/icona2.png';
	$rati4_estat_es = 'Los gastos financieros consumen alrededor de un tercio de los beneficios';
	$rati4_estat_ca = 'Les despeses financeres consumeixen al voltant d’un terç dels beneficis';
}elseif ($row["carga_finan_esc0"] < 60){
	$rati4_img = 'img/icona3.png';
	$rati4_estat_es = 'Los gastos financieros consumen más de un tercio de los beneficios';
	$rati4_estat_ca = 'Les despeses financeres consumeixen més d’un terç dels beneficis';
}
$array_rati4 = array();
if (!empty($carga_finan_esc1)) $array_rati4+=["1" => $row["carga_finan_esc1"]];
if (!empty($carga_finan_esc2)) $array_rati4+=["2" => $row["carga_finan_esc2"]];
if (!empty($carga_finan_esc3)) $array_rati4+=["3" => $row["carga_finan_esc3"]];

if (count($array_rati4)>1) {
	$max_valor = array_search(max($array_rati4), $array_rati4);
	if (${"carga_finan_esc".$max_valor."_excepcio"}) {
		unset($array_rati4[$max_valor]);
		$max_valor = array_search(max($array_rati4), $array_rati4);	
	} 
	//miram si hi ha mes d'1 millor escenari
	if ($max_valor == 1 && $row["carga_finan_esc1"] == $row["carga_finan_esc2"])
		array_push($rati4_array_esc,"bolla_grisa_llegenda");
	if ($max_valor == 1 && $row["carga_finan_esc1"] == $row["carga_finan_esc3"])
		array_push($rati4_array_esc,"bolla_taronja2_llegenda");
	
	if ($max_valor == 2 && $row["carga_finan_esc2"] == $row["carga_finan_esc1"])
		array_push($rati4_array_esc,"bolla_negre_llegenda");
	if ($max_valor == 2 && $row["carga_finan_esc2"] == $row["carga_finan_esc3"])
		array_push($rati4_array_esc,"bolla_taronja2_llegenda");
	
	if ($max_valor == 3 && $row["carga_finan_esc3"] == $row["carga_finan_esc1"])
		array_push($rati4_array_esc,"bolla_negre_llegenda");
	if ($max_valor == 3 && $row["carga_finan_esc3"] == $row["carga_finan_esc2"])
		array_push($rati4_array_esc,"bolla_grisa_llegenda");
	
	
	$rati4_esc = ($max_valor==1 ? "bolla_negre_llegenda" : ($max_valor==2 ? "bolla_grisa_llegenda" : "bolla_taronja2_llegenda"));
	$rati4_escenari_es = 'Mejor escenario';
	$rati4_escenari_ca = 'Millor escenari';
}elseif (count($array_rati4)==1){
	$escenari = array_search(max($array_rati4), $array_rati4);	
	$rati4_esc = ($escenari==1 ? "bolla_negre_llegenda" : ($escenari==2 ? "bolla_grisa_llegenda" : "bolla_taronja2_llegenda"));
	if ($row["carga_finan_esc".$escenari]>$row["carga_finan_esc0"]) {
		$rati4_escenari_es = 'Mejora el resultado'; $rati4_escenari_ca = 'Millora el resultat';
	}else {
		$rati4_escenari_es = 'No mejora el resultado'; $rati4_escenari_ca = 'No millora el resultat';
	}
}


/***SUBSECCIÓ 2***/
if ($row["auto_finan_esc0"] > 50){
	$rati5_img = 'img/icona1.png';
	$rati5_estat_es = 'Los fondos propios equivalen a más de la mitad de todas las obligaciones contraídas';
	$rati5_estat_ca = 'Els fons propis equivalen a més de la meitat de totes les obligacions contretes';
}elseif ($row["auto_finan_esc0"] <= 50){
	$rati5_img = 'img/icona3.png';
	$rati5_estat_es = 'Los fondos propios equivalen a menos de la mitad de todas las obligaciones contraídas';
	$rati5_estat_ca = 'Els fons propis equivalen a menys de la meitat de totes les obligacions contretes';
}
$array_rati5 = array();
if (!empty($auto_finan_esc1)) $array_rati5+=["1" => $row["auto_finan_esc1"]];
if (!empty($auto_finan_esc2)) $array_rati5+=["2" => $row["auto_finan_esc2"]];
if (!empty($auto_finan_esc3)) $array_rati5+=["3" => $row["auto_finan_esc3"]];

if (count($array_rati5)>1) {
	$max_valor = array_search(max($array_rati5), $array_rati5);
	
	//miram si hi ha mes d'1 millor escenari
	if ($max_valor == 1 && $row["auto_finan_esc1"] == $row["auto_finan_esc2"])
		array_push($rati5_array_esc,"bolla_grisa_llegenda");
	if ($max_valor == 1 && $row["auto_finan_esc1"] == $row["auto_finan_esc3"])
		array_push($rati5_array_esc,"bolla_taronja2_llegenda");
	
	if ($max_valor == 2 && $row["auto_finan_esc2"] == $row["auto_finan_esc1"])
		array_push($rati5_array_esc,"bolla_negre_llegenda");
	if ($max_valor == 2 && $row["auto_finan_esc2"] == $row["auto_finan_esc3"])
		array_push($rati5_array_esc,"bolla_taronja2_llegenda");
	
	if ($max_valor == 3 && $row["auto_finan_esc3"] == $row["auto_finan_esc1"])
		array_push($rati5_array_esc,"bolla_negre_llegenda");
	if ($max_valor == 3 && $row["auto_finan_esc3"] == $row["auto_finan_esc2"])
		array_push($rati5_array_esc,"bolla_grisa_llegenda");
	
	$rati5_esc = ($max_valor==1 ? "bolla_negre_llegenda" : ($max_valor==2 ? "bolla_grisa_llegenda" : "bolla_taronja2_llegenda"));
	$rati5_escenari_es = 'Mejor escenario';
	$rati5_escenari_ca = 'Millor escenari';
}elseif (count($array_rati5)==1){
	$escenari = array_search(max($array_rati5), $array_rati5);
	$rati5_esc = ($escenari==1 ? "bolla_negre_llegenda" : ($escenari==2 ? "bolla_grisa_llegenda" : "bolla_taronja2_llegenda"));
	if ($row["auto_finan_esc".$escenari]>$row["auto_finan_esc0"]) {
		$rati5_escenari_es = 'Mejora el resultado'; $rati5_escenari_ca = 'Millora el resultat';
	}else {
		$rati5_escenari_es = 'No mejora el resultado'; $rati5_escenari_ca = 'No millora el resultat';
	}
}



if ($row["endeutament_esc0"] >3 || $endeutament_esc0_excepcio){
	$rati6_img = 'img/icona3.png';
	$rati6_estat_es = 'Las obligaciones frente a terceros duplican con creces los los fondos propios';
	$rati6_estat_ca = 'Les obligacions enfront de tercers dupliquen amb escreix els fons propis';
}elseif ($row["endeutament_esc0"]  >= 2 && $row["endeutament_esc0"] <=3){
	$rati6_img = 'img/icona2.png';
	$rati6_estat_es = 'Las obligaciones frente a terceros superan los fondos propios.';
	$rati6_estat_ca = 'Les obligacions enfront de tercers superen els fons propis';
}elseif ($row["endeutament_esc0"]  <2){
	$rati6_img = 'img/icona1.png';
	$rati6_estat_es = 'Las obligaciones frente a terceros son inferiores a los fondos propios';
	$rati6_estat_ca = 'Les obligacions enfront de tercers són inferiors als fons propis';
}
$array_rati6 = array();
if (!empty($endeutament_esc1)) $array_rati6+=["1" => ($endeutament_esc1_excepcio ? 1000000 : $row["endeutament_esc1"])];
if (!empty($endeutament_esc2)) $array_rati6+=["2" => ($endeutament_esc2_excepcio ? 1000000 : $row["endeutament_esc2"])];
if (!empty($endeutament_esc3)) $array_rati6+=["3" => ($endeutament_esc3_excepcio ? 1000000 : $row["endeutament_esc3"])];

if (count($array_rati6)>1) {
	$max_valor = array_search(min($array_rati6), $array_rati6);
	
	//miram si hi mes d'1 millor escenari
	if ($max_valor == 1 && $row["endeutament_esc1"] == $row["endeutament_esc2"])
		array_push($rati6_array_esc,"bolla_grisa_llegenda");
	if ($max_valor == 1 && $row["endeutament_esc1"] == $row["endeutament_esc3"])
		array_push($rati6_array_esc,"bolla_taronja2_llegenda");
	
	if ($max_valor == 2 && $row["endeutament_esc2"] == $row["endeutament_esc1"])
		array_push($rati6_array_esc,"bolla_negre_llegenda");
	if ($max_valor == 2 && $row["endeutament_esc2"] == $row["endeutament_esc3"])
		array_push($rati6_array_esc,"bolla_taronja2_llegenda");
	
	if ($max_valor == 3 && $row["endeutament_esc3"] == $row["endeutament_esc1"])
		array_push($rati6_array_esc,"bolla_negre_llegenda");
	if ($max_valor == 3 && $row["endeutament_esc3"] == $row["endeutament_esc2"])
		array_push($rati6_array_esc,"bolla_grisa_llegenda");
	
	
	$rati6_esc = ($max_valor==1 ? "bolla_negre_llegenda" : ($max_valor==2 ? "bolla_grisa_llegenda" : "bolla_taronja2_llegenda"));
	$rati6_escenari_es = 'Mejor escenario';
	$rati6_escenari_ca = 'Millor escenari';
}elseif (count($array_rati6)==1){
	$escenari = array_search(min($array_rati6), $array_rati6);	
	$rati6_esc = ($escenari==1 ? "bolla_negre_llegenda" : ($escenari==2 ? "bolla_grisa_llegenda" : "bolla_taronja2_llegenda"));
	if ($row["endeutament_esc".$escenari]<$row["endeutament_esc0"] && !${"endeutament_esc".$escenari."_excepcio"}) {
		$rati6_escenari_es = 'Mejora el resultado'; $rati6_escenari_ca = 'Millora el resultat';
	}else {
		$rati6_escenari_es = 'No mejora el resultado'; $rati6_escenari_ca = 'No millora el resultat';
	}
}



if ($row["obligacions_lp_esc0"]>27.5){
	$rati7_img = 'img/icona1.png';
	$rati7_estat_es = 'Más de un cuarto de las obligaciones frente a terceros tienen impacto en más de un ejercicio';
	$rati7_estat_ca = 'Més d’un quart de les obligacions enfront de tercers tenen impacte en més d’un exercici';
}elseif ($row["obligacions_lp_esc0"]  >= 22.5 && $row["obligacions_lp_esc0"] <=27.5){
	$rati7_img = 'img/icona2.png';
	$rati7_estat_es = 'Alrededor de un cuarto de las obligaciones frente a terceros tienen impacto en más de un ejercicio';
	$rati7_estat_ca = 'Al voltant d’un quart de les obligacions enfront de tercers tenen impacte en més d’un exercici';
}elseif ($row["obligacions_lp_esc0"]  < 27.5){
	$rati7_img = 'img/icona3.png';
	$rati7_estat_es = 'Menos de un cuarto de las obligaciones frente a terceros tienen impacto en más de un ejercicio';
	$rati7_estat_ca = 'Menys d’un quart de les obligacions enfront de tercers tenen impacte en més d’un exercici';
}
$array_rati7 = array();
if (!empty($obligacions_lp_esc1)) $array_rati7+=["1" => $row["obligacions_lp_esc1"]];
if (!empty($obligacions_lp_esc2)) $array_rati7+=["2" => $row["obligacions_lp_esc2"]];
if (!empty($obligacions_lp_esc3)) $array_rati7+=["3" => $row["obligacions_lp_esc3"]];

if (count($array_rati7)>1) {
	$max_valor = array_search(max($array_rati7), $array_rati7);
	
	//miram si hi mes d'1 millor escenari
	if ($max_valor == 1 && $row["obligacions_lp_esc1"] == $row["obligacions_lp_esc2"])
		array_push($rati7_array_esc,"bolla_grisa_llegenda");
	if ($max_valor == 1 && $row["obligacions_lp_esc1"] == $row["obligacions_lp_esc3"])
		array_push($rati7_array_esc,"bolla_taronja2_llegenda");
	
	if ($max_valor == 2 && $row["obligacions_lp_esc2"] == $row["obligacions_lp_esc1"])
		array_push($rati7_array_esc,"bolla_negre_llegenda");
	if ($max_valor == 2 && $row["obligacions_lp_esc2"] == $row["obligacions_lp_esc3"])
		array_push($rati7_array_esc,"bolla_taronja2_llegenda");
	
	if ($max_valor == 3 && $row["obligacions_lp_esc3"] == $row["obligacions_lp_esc1"])
		array_push($rati7_array_esc,"bolla_negre_llegenda");
	if ($max_valor == 3 && $row["obligacions_lp_esc3"] == $row["obligacions_lp_esc2"])
		array_push($rati7_array_esc,"bolla_grisa_llegenda");
	
	
	$rati7_esc = ($max_valor==1 ? "bolla_negre_llegenda" : ($max_valor==2 ? "bolla_grisa_llegenda" : "bolla_taronja2_llegenda"));
	$rati7_escenari_es = 'Mejor escenario';
	$rati7_escenari_ca = 'Millor escenari';
}elseif (count($array_rati7)==1){
	$escenari = array_search(max($array_rati7), $array_rati7);	
	$rati7_esc = ($escenari==1 ? "bolla_negre_llegenda" : ($escenari==2 ? "bolla_grisa_llegenda" : "bolla_taronja2_llegenda"));
	if ($row["obligacions_lp_esc".$escenari]>$row["obligacions_lp_esc0"]) {
		$rati7_escenari_es = 'Mejora el resultado'; $rati7_escenari_ca = 'Millora el resultat';
	}else {
		$rati7_escenari_es = 'No mejora el resultado'; $rati7_escenari_ca = 'No millora el resultat';
	}
}



if ($row["fons_maniobra_esc0"] > 1 || $fons_maniobra_esc0_excepcio){
	$rati8_img = 'img/icona1.png';
	$rati8_estat_es = 'Existe capital circulante para financiar nuevas inversiones en el corto plazo';
	$rati8_estat_ca = 'Existeix capital circulant per finançar noves inversions a curt termini';
}elseif ($row["fons_maniobra_esc0"] <= 1){
	$rati8_img = 'img/icona3.png';
	$rati8_estat_es = 'No existe capital circulante para financiar nuevas inversiones en el corto plazo';
	$rati8_estat_ca = 'No existeix capital circulant per finançar noves inversions a curt termini';
}
$array_rati8 = array();
if (!empty($fons_maniobra_esc1)) $array_rati8+=["1" => $row["fons_maniobra_esc1"]];
if (!empty($fons_maniobra_esc2)) $array_rati8+=["2" => $row["fons_maniobra_esc2"]];
if (!empty($fons_maniobra_esc3)) $array_rati8+=["3" => $row["fons_maniobra_esc3"]];

if (count($array_rati8)>1) {
	if ($fons_maniobra_esc1_excepcio || $fons_maniobra_esc2_excepcio || $fons_maniobra_esc3_excepcio) {
		if ($fons_maniobra_esc1_excepcio) $max_valor = 1;
		elseif ($fons_maniobra_esc2_excepcio) $max_valor = 2;
		elseif ($fons_maniobra_esc3_excepcio) $max_valor = 3;
		
	}else 
		$max_valor = array_search(max($array_rati8), $array_rati8);
	
	//miram si hi mes d'1 millor escenari
	if ($max_valor == 1 && $row["fons_maniobra_esc1"] == $row["fons_maniobra_esc2"])
		array_push($rati8_array_esc,"bolla_grisa_llegenda");
	if ($max_valor == 1 && $row["fons_maniobra_esc1"] == $row["fons_maniobra_esc3"])
		array_push($rati8_array_esc,"bolla_taronja2_llegenda");
	
	if ($max_valor == 2 && $row["fons_maniobra_esc2"] == $row["fons_maniobra_esc1"])
		array_push($rati8_array_esc,"bolla_negre_llegenda");
	if ($max_valor == 2 && $row["fons_maniobra_esc2"] == $row["fons_maniobra_esc3"])
		array_push($rati8_array_esc,"bolla_taronja2_llegenda");
	
	if ($max_valor == 3 && $row["fons_maniobra_esc3"] == $row["fons_maniobra_esc1"])
		array_push($rati8_array_esc,"bolla_negre_llegenda");
	if ($max_valor == 3 && $row["fons_maniobra_esc3"] == $row["fons_maniobra_esc2"])
		array_push($rati8_array_esc,"bolla_grisa_llegenda");
	
	
	$rati8_esc = ($max_valor==1 ? "bolla_negre_llegenda" : ($max_valor==2 ? "bolla_grisa_llegenda" : "bolla_taronja2_llegenda"));
	$rati8_escenari_es = 'Mejor escenario';
	$rati8_escenari_ca = 'Millor escenari';
}elseif (count($array_rati8)==1){
	$escenari = array_search(max($array_rati8), $array_rati8);	
	$rati8_esc = ($escenari==1 ? "bolla_negre_llegenda" : ($escenari==2 ? "bolla_grisa_llegenda" : "bolla_taronja2_llegenda"));
	if ($row["fons_maniobra_esc".$escenari]>$row["fons_maniobra_esc0"] || ${"fons_maniobra_esc".$escenari."_excepcio"}) {
		$rati8_escenari_es = 'Mejora el resultado'; $rati8_escenari_ca = 'Millora el resultat';
	}else {
		$rati8_escenari_es = 'No mejora el resultado'; $rati8_escenari_ca = 'No millora el resultat';
	}
}


/***SUBSECCIÓ 3***/
if ($row["ratio_caixa_esc0"] > 0.4 || $ratio_caixa_esc0_excepcio){
	$rati9_img = 'img/icona1.png';
	$rati9_estat_es = 'No existen tensiones de tesorería';
	$rati9_estat_ca = 'No existeixen tensions de tresoreria';
}elseif ($row["ratio_caixa_esc0"] <= 0.4){
	$rati9_img = 'img/icona3.png';
	$rati9_estat_es = 'Existen tensiones de tesorería';
	$rati9_estat_ca = 'Existeixen tensions de tresoreria';
}
$array_rati9 = array();
if (!empty($ratio_caixa_esc1)) $array_rati9+=["1" => $row["ratio_caixa_esc1"]];
if (!empty($ratio_caixa_esc2)) $array_rati9+=["2" => $row["ratio_caixa_esc2"]];
if (!empty($ratio_caixa_esc3)) $array_rati9+=["3" => $row["ratio_caixa_esc3"]];

if (count($array_rati9)>1) {
	if ($ratio_caixa_esc1_excepcio || $ratio_caixa_esc2_excepcio || $ratio_caixa_esc3_excepcio) {
		if ($ratio_caixa_esc1_excepcio) $max_valor = 1;
		elseif ($ratio_caixa_esc2_excepcio) $max_valor = 2;
		elseif ($ratio_caixa_esc3_excepcio) $max_valor = 3;
		
	}else 
		$max_valor = array_search(max($array_rati9), $array_rati9);
	
	//miram si hi mes d'1 millor escenari
	if ($max_valor == 1 && $row["ratio_caixa_esc1"] == $row["ratio_caixa_esc2"])
		array_push($rati9_array_esc,"bolla_grisa_llegenda");
	if ($max_valor == 1 && $row["ratio_caixa_esc1"] == $row["ratio_caixa_esc3"])
		array_push($rati9_array_esc,"bolla_taronja2_llegenda");
	
	if ($max_valor == 2 && $row["ratio_caixa_esc2"] == $row["ratio_caixa_esc1"])
		array_push($rati9_array_esc,"bolla_negre_llegenda");
	if ($max_valor == 2 && $row["ratio_caixa_esc2"] == $row["ratio_caixa_esc3"])
		array_push($rati9_array_esc,"bolla_taronja2_llegenda");
	
	if ($max_valor == 3 && $row["ratio_caixa_esc3"] == $row["ratio_caixa_esc1"])
		array_push($rati9_array_esc,"bolla_negre_llegenda");
	if ($max_valor == 3 && $row["ratio_caixa_esc3"] == $row["ratio_caixa_esc2"])
		array_push($rati9_array_esc,"bolla_grisa_llegenda");
	
	
	$rati9_esc = ($max_valor==1 ? "bolla_negre_llegenda" : ($max_valor==2 ? "bolla_grisa_llegenda" : "bolla_taronja2_llegenda"));
	$rati9_escenari_es = 'Mejor escenario';
	$rati9_escenari_ca = 'Millor escenari';
}elseif (count($array_rati9)==1){
	$escenari = array_search(max($array_rati9), $array_rati9);	
	$rati9_esc = ($escenari==1 ? "bolla_negre_llegenda" : ($escenari==2 ? "bolla_grisa_llegenda" : "bolla_taronja2_llegenda"));
	if ($row["ratio_caixa_esc".$escenari]>$row["ratio_caixa_esc0"] || ${"ratio_caixa_esc".$escenari."_excepcio"}) {
		$rati9_escenari_es = 'Mejora el resultado'; $rati9_escenari_ca = 'Millora el resultat';
	}else {
		$rati9_escenari_es = 'No mejora el resultado'; $rati9_escenari_ca = 'No millora el resultat';
	}
}



if ($row["test_acid_esc0"] > 1 || $test_acid_esc0_excepcio){
	$rati10_img = 'img/icona1.png';
	$rati10_estat_es = 'No es necesario deshacerse de <i>stocks</i> para hacer frente a las obligaciones financieras a corto plazo sin complicaciones';
	$rati10_estat_ca = 'No és necessari desfer-se d’estocs per fer front a les obligacions financeres a curt termini sense complicacions';
}elseif ($row["test_acid_esc0"] <= 1){
	$rati10_img = 'img/icona3.png';
	$rati10_estat_es = 'Es necesario deshacerse de <i>stocks</i> para hacer frente a las obligaciones financieras a corto plazo sin complicaciones';
	$rati10_estat_ca = 'És necessari desfer-se d’estocs per fer front a les obligacions financeres a curt termini sense complicacions';
}
$array_rati10 = array();
if (!empty($test_acid_esc1)) $array_rati10+=["1" => $row["test_acid_esc1"]];
if (!empty($test_acid_esc2)) $array_rati10+=["2" => $row["test_acid_esc2"]];
if (!empty($test_acid_esc3)) $array_rati10+=["3" => $row["test_acid_esc3"]];

if (count($array_rati10)>1) {
	if ($test_acid_esc1_excepcio || $test_acid_esc2_excepcio || $test_acid_esc3_excepcio) {
		if ($test_acid_esc1_excepcio) $max_valor = 1;
		elseif ($test_acid_esc2_excepcio ) $max_valor = 2;
		elseif ($test_acid_esc3_excepcio) $max_valor = 3;
		
	}else 
		$max_valor = array_search(max($array_rati10), $array_rati10);
	
		//miram si hi mes d'1 millor escenari
	if ($max_valor == 1 && $row["test_acid_esc1"] == $row["test_acid_esc2"])
		array_push($rati10_array_esc,"bolla_grisa_llegenda");
	if ($max_valor == 1 && $row["test_acid_esc1"] == $row["test_acid_esc3"])
		array_push($rati10_array_esc,"bolla_taronja2_llegenda");
	
	if ($max_valor == 2 && $row["test_acid_esc2"] == $row["test_acid_esc1"])
		array_push($rati10_array_esc,"bolla_negre_llegenda");
	if ($max_valor == 2 && $row["test_acid_esc2"] == $row["test_acid_esc3"])
		array_push($rati10_array_esc,"bolla_taronja2_llegenda");
	
	if ($max_valor == 3 && $row["test_acid_esc3"] == $row["test_acid_esc1"])
		array_push($rati10_array_esc,"bolla_negre_llegenda");
	if ($max_valor == 3 && $row["test_acid_esc3"] == $row["test_acid_esc2"])
		array_push($rati10_array_esc,"bolla_grisa_llegenda");
	
	
	$rati10_esc = ($max_valor==1 ? "bolla_negre_llegenda" : ($max_valor==2 ? "bolla_grisa_llegenda" : "bolla_taronja2_llegenda"));
	$rati10_escenari_es = 'Mejor escenario';
	$rati10_escenari_ca = 'Millor escenari';
}elseif (count($array_rati10)==1){
	$escenari = array_search(max($array_rati10), $array_rati10);	
	$rati10_esc = ($escenari==1 ? "bolla_negre_llegenda" : ($escenari==2 ? "bolla_grisa_llegenda" : "bolla_taronja2_llegenda"));
	if ($row["test_acid_esc".$escenari]>$row["test_acid_esc0"] || ${"test_acid_esc".$escenari."_excepcio"}) {
		$rati10_escenari_es = 'Mejora el resultado'; $rati10_escenari_ca = 'Millora el resultat';
	}else {
		$rati10_escenari_es = 'No mejora el resultado'; $rati10_escenari_ca = 'No millora el resultat';
	}
}



if ($row["mitja_cobra_esc0"] >= 45){
	$rati11_img = 'img/icona3.png';
	$rati11_estat_es = 'Financiar a clientes y deudores supone más de 45 días de facturación';
	$rati11_estat_ca = 'Finançar als clients i deutors suposa més de 45 dies de facturació';
}elseif ($row["mitja_cobra_esc0"] < 45){
	$rati11_img = 'img/icona1.png';
	$rati11_estat_es = 'Financiar a clientes y deudores supone menos de 45 días de facturación';
	$rati11_estat_ca = 'Finançar als clients i deutors suposa menys de 45 dies de facturació';
}
$array_rati11 = array();
if (!empty($mitja_cobra_esc1)) $array_rati11+=["1" => $row["mitja_cobra_esc1"]];
if (!empty($mitja_cobra_esc2)) $array_rati11+=["2" => $row["mitja_cobra_esc2"]];
if (!empty($mitja_cobra_esc3)) $array_rati11+=["3" => $row["mitja_cobra_esc3"]];

if (count($array_rati11)>1) {
	
	$max_valor = array_search(min($array_rati11), $array_rati11);
	
	//miram si hi mes d'1 millor escenari
	if ($max_valor == 1 && $row["mitja_cobra_esc1"] == $row["mitja_cobra_esc2"])
		array_push($rati11_array_esc,"bolla_grisa_llegenda");
	if ($max_valor == 1 && $row["mitja_cobra_esc1"] == $row["mitja_cobra_esc3"])
		array_push($rati11_array_esc,"bolla_taronja2_llegenda");
	
	if ($max_valor == 2 && $row["mitja_cobra_esc2"] == $row["mitja_cobra_esc1"])
		array_push($rati11_array_esc,"bolla_negre_llegenda");
	if ($max_valor == 2 && $row["mitja_cobra_esc2"] == $row["mitja_cobra_esc3"])
		array_push($rati11_array_esc,"bolla_taronja2_llegenda");
	
	if ($max_valor == 3 && $row["mitja_cobra_esc3"] == $row["mitja_cobra_esc1"])
		array_push($rati11_array_esc,"bolla_negre_llegenda");
	if ($max_valor == 3 && $row["mitja_cobra_esc3"] == $row["mitja_cobra_esc2"])
		array_push($rati11_array_esc,"bolla_grisa_llegenda");
	
	
	$rati11_esc = ($max_valor==1 ? "bolla_negre_llegenda" : ($max_valor==2 ? "bolla_grisa_llegenda" : "bolla_taronja2_llegenda"));
	$rati11_escenari_es = 'Mejor escenario';
	$rati11_escenari_ca = 'Millor escenari';
}elseif (count($array_rati11)==1){
	$escenari = array_search(max($array_rati11), $array_rati11);	
	$rati11_esc = ($escenari==1 ? "bolla_negre_llegenda" : ($escenari==2 ? "bolla_grisa_llegenda" : "bolla_taronja2_llegenda"));
	if ($row["mitja_cobra_esc".$escenari]<$row["mitja_cobra_esc0"]) {
		$rati11_escenari_es = 'Mejora el resultado'; $rati11_escenari_ca = 'Millora el resultat';
	}else {
		$rati11_escenari_es = 'No mejora el resultado'; $rati11_escenari_ca = 'No millora el resultat';
	}
}



if ($row["liquiditat_esc0"] > 1 || $liquiditat_esc0_excepcio){
	$rati12_img = 'img/icona1.png';
	$rati12_estat_es = 'No existen problemas de liquidez';
	$rati12_estat_ca = 'No existeixen problemes de liquiditat';
}elseif ($row["liquiditat_esc0"] <= 1){
	$rati12_img = 'img/icona3.png';
	$rati12_estat_es = 'Existen problemas de liquidez';
	$rati12_estat_ca = 'Existeixen problemes de liquiditat';
}
$array_rati12 = array();
if (!empty($liquiditat_esc1)) $array_rati12+=["1" => $row["liquiditat_esc1"]];
if (!empty($liquiditat_esc2)) $array_rati12+=["2" => $row["liquiditat_esc2"]];
if (!empty($liquiditat_esc3)) $array_rati12+=["3" => $row["liquiditat_esc3"]];

if (count($array_rati12)>1) {
	if ($liquiditat_esc1_excepcio || $liquiditat_esc2_excepcio || $liquiditat_esc3_excepcio) {
		if ($liquiditat_esc1_excepcio) $max_valor = 1;
		elseif ($liquiditat_esc2_excepcio) $max_valor = 2;
		elseif ($liquiditat_esc3_excepcio) $max_valor = 3;
		
	}else 
		$max_valor = array_search(max($array_rati12), $array_rati12);
	
	//miram si hi mes d'1 millor escenari
	if ($max_valor == 1 && $row["liquiditat_esc1"] == $row["liquiditat_esc2"])
		array_push($rati12_array_esc,"bolla_grisa_llegenda");
	if ($max_valor == 1 && $row["liquiditat_esc1"] == $row["liquiditat_esc3"])
		array_push($rati12_array_esc,"bolla_taronja2_llegenda");
	
	if ($max_valor == 2 && $row["liquiditat_esc2"] == $row["liquiditat_esc1"])
		array_push($rati12_array_esc,"bolla_negre_llegenda");
	if ($max_valor == 2 && $row["liquiditat_esc2"] == $row["liquiditat_esc3"])
		array_push($rati12_array_esc,"bolla_taronja2_llegenda");
	
	if ($max_valor == 3 && $row["liquiditat_esc3"] == $row["liquiditat_esc1"])
		array_push($rati12_array_esc,"bolla_negre_llegenda");
	if ($max_valor == 3 && $row["liquiditat_esc3"] == $row["liquiditat_esc2"])
		array_push($rati12_array_esc,"bolla_grisa_llegenda");
	
	
	$rati12_esc = ($max_valor==1 ? "bolla_negre_llegenda" : ($max_valor==2 ? "bolla_grisa_llegenda" : "bolla_taronja2_llegenda"));
	$rati12_escenari_es = 'Mejor escenario';
	$rati12_escenari_ca = 'Millor escenari';
}elseif (count($array_rati12)==1){
	$escenari = array_search(max($array_rati12), $array_rati12);	
	$rati12_esc = ($escenari==1 ? "bolla_negre_llegenda" : ($escenari==2 ? "bolla_grisa_llegenda" : "bolla_taronja2_llegenda"));
	if ($row["liquiditat_esc".$escenari]>$row["liquiditat_esc0"] || ${"liquiditat_esc".$escenari."_excepcio"}) {
		$rati12_escenari_es = 'Mejora el resultado'; $rati12_escenari_ca = 'Millora el resultat';
	}else {
		$rati12_escenari_es = 'No mejora el resultado'; $rati12_escenari_ca = 'No millora el resultat';
	}
}


/***SUBSECCIÓ 4***/
if ($row["rati_deute_esc0"] < 50){
	$rati13_img = 'img/icona1.png';
	$rati13_estat_es = 'Se mantiene menos de un euro comprometido frente a terceros por cada euro propio';
	$rati13_estat_ca = 'Es manté menys d’un euro compromès enfront de tercers per cada euro propi';
}elseif ($row["rati_deute_esc0"] <= 66 && $row["rati_deute_esc0"] >= 50){
	$rati13_img = 'img/icona2.png';
	$rati13_estat_es = 'Se mantiene más de un euro comprometido frente a terceros por cada euro propio';
	$rati13_estat_ca = 'Es manté més d’un euro compromès enfront de tercers per cada euro propi';
}elseif ($row["rati_deute_esc0"] > 66){
	$rati13_img = 'img/icona3.png';
	$rati13_estat_es = 'Se mantienen más de dos euros comprometidos frente a terceros por cada euro propio';
	$rati13_estat_ca = 'Es mantenen més de dos euros compromesos enfront de tercers per cada euro propi';
}
$array_rati13 = array();
if (!empty($rati_deute_esc1)) $array_rati13+=["1" => $row["rati_deute_esc1"]];
if (!empty($rati_deute_esc2)) $array_rati13+=["2" => $row["rati_deute_esc2"]];
if (!empty($rati_deute_esc3)) $array_rati13+=["3" => $row["rati_deute_esc3"]];

if (count($array_rati13)>1) {
	$max_valor = array_search(min($array_rati13), $array_rati13);
	
	//miram si hi mes d'1 millor escenari
	if ($max_valor == 1 && $row["rati_deute_esc1"] == $row["rati_deute_esc2"])
		array_push($rati13_array_esc,"bolla_grisa_llegenda");
	if ($max_valor == 1 && $row["rati_deute_esc1"] == $row["rati_deute_esc3"])
		array_push($rati13_array_esc,"bolla_taronja2_llegenda");
	
	if ($max_valor == 2 && $row["rati_deute_esc2"] == $row["rati_deute_esc1"])
		array_push($rati13_array_esc,"bolla_negre_llegenda");
	if ($max_valor == 2 && $row["rati_deute_esc2"] == $row["rati_deute_esc3"])
		array_push($rati13_array_esc,"bolla_taronja2_llegenda");
	
	if ($max_valor == 3 && $row["rati_deute_esc3"] == $row["rati_deute_esc1"])
		array_push($rati13_array_esc,"bolla_negre_llegenda");
	if ($max_valor == 3 && $row["rati_deute_esc3"] == $row["rati_deute_esc2"])
		array_push($rati13_array_esc,"bolla_grisa_llegenda");
	
	
	$rati13_esc = ($max_valor==1 ? "bolla_negre_llegenda" : ($max_valor==2 ? "bolla_grisa_llegenda" : "bolla_taronja2_llegenda"));
	$rati13_escenari_es = 'Mejor escenario';
	$rati13_escenari_ca = 'Millor escenari';
}elseif (count($array_rati13)==1){
	$escenari = array_search(min($array_rati13), $array_rati13);	
	$rati13_esc = ($escenari==1 ? "bolla_negre_llegenda" : ($escenari==2 ? "bolla_grisa_llegenda" : "bolla_taronja2_llegenda"));
	if ($row["rati_deute_esc".$escenari]<$row["rati_deute_esc0"]) {
		$rati13_escenari_es = 'Mejora el resultado'; $rati13_escenari_ca = 'Millora el resultat';
	}else {
		$rati13_escenari_es = 'No mejora el resultado'; $rati13_escenari_ca = 'No millora el resultat';
	}
}



if ($row["cobertura_inter_esc0"] > 2 || $cobertura_inter_esc0_excepcio){
	$rati14_img = 'img/icona1.png';
	$rati14_estat_es = 'Los resultados obtenidos son suficientes en exceso para satisfacer los gastos financieros anuales';
	$rati14_estat_ca = 'Els resultats obtinguts són suficients amb escreix per satisfer les despeses financeres anuals';
}elseif ($row["cobertura_inter_esc0"] <=2 && $row["cobertura_inter_esc0"] >=1 ){
	$rati14_img = 'img/icona2.png';
	$rati14_estat_es = 'Los resultados obtenidos son suficientes para satisfacer los gastos financieros anuales';
	$rati14_estat_ca = 'Els resultats obtinguts són suficients per satisfer les despeses financeres anuals';
}elseif ($row["cobertura_inter_esc0"] < 1){
	$rati14_img = 'img/icona3.png';
	$rati14_estat_es = 'Los resultados obtenidos son insuficientes para satisfacer los gastos financieros anuales';
	$rati14_estat_ca = 'Els resultats obtinguts són insuficients per satisfer les despeses financeres anuals';
}
$array_rati14 = array();
if (!empty($cobertura_inter_esc1)) $array_rati14+=["1" => $row["cobertura_inter_esc1"]];
if (!empty($cobertura_inter_esc2)) $array_rati14+=["2" => $row["cobertura_inter_esc2"]];
if (!empty($cobertura_inter_esc3)) $array_rati14+=["3" => $row["cobertura_inter_esc3"]];

if (count($array_rati14)>1) {
	if ($cobertura_inter_esc1_excepcio || $cobertura_inter_esc2_excepcio || $cobertura_inter_esc3_excepcio) {
		if ($cobertura_inter_esc1_excepcio) $max_valor = 1;
		elseif ($cobertura_inter_esc2_excepcio) $max_valor = 2;
		elseif ($cobertura_inter_esc3_excepcio) $max_valor = 3;
		
	}else 
		$max_valor = array_search(max($array_rati14), $array_rati14);
	
	//miram si hi mes d'1 millor escenari
	if ($max_valor == 1 && $row["cobertura_inter_esc1"] == $row["cobertura_inter_esc2"])
		array_push($rati14_array_esc,"bolla_grisa_llegenda");
	if ($max_valor == 1 && $row["cobertura_inter_esc1"] == $row["cobertura_inter_esc3"])
		array_push($rati14_array_esc,"bolla_taronja2_llegenda");
	
	if ($max_valor == 2 && $row["cobertura_inter_esc2"] == $row["cobertura_inter_esc1"])
		array_push($rati14_array_esc,"bolla_negre_llegenda");
	if ($max_valor == 2 && $row["cobertura_inter_esc2"] == $row["cobertura_inter_esc3"])
		array_push($rati14_array_esc,"bolla_taronja2_llegenda");
	
	if ($max_valor == 3 && $row["cobertura_inter_esc3"] == $row["cobertura_inter_esc1"])
		array_push($rati14_array_esc,"bolla_negre_llegenda");
	if ($max_valor == 3 && $row["cobertura_inter_esc3"] == $row["cobertura_inter_esc2"])
		array_push($rati14_array_esc,"bolla_grisa_llegenda");
	
	$rati14_esc = ($max_valor==1 ? "bolla_negre_llegenda" : ($max_valor==2 ? "bolla_grisa_llegenda" : "bolla_taronja2_llegenda"));
	$rati14_escenari_es = 'Mejor escenario';
	$rati14_escenari_ca = 'Millor escenari';
}elseif (count($array_rati14)==1){
	$escenari = array_search(max($array_rati14), $array_rati14);	
	$rati14_esc = ($escenari==1 ? "bolla_negre_llegenda" : ($escenari==2 ? "bolla_grisa_llegenda" : "bolla_taronja2_llegenda"));
	if ($row["cobertura_inter_esc".$escenari]>$row["cobertura_inter_esc0"] || ${"cobertura_inter_esc".$escenari."_excepcio"}) {
		$rati14_escenari_es = 'Mejora el resultado'; $rati14_escenari_ca = 'Millora el resultat';
	}else {
		$rati14_escenari_es = 'No mejora el resultado'; $rati14_escenari_ca = 'No millora el resultat';
	}
}



if ($row["cobertura_deuta_esc0"] > 5 || $cobertura_deuta_esc0_excepcio){
	$rati15_img = 'img/icona3.png';
	$rati15_estat_es = 'Se requieren los recursos líquidos de más de cinco años para retornar la deuda contraída';
	$rati15_estat_ca = 'Es requereixen els recursos líquids de més de cinc anys per retornar el deute contret';
}elseif ($row["cobertura_deuta_esc0"] <= 5){
	$rati15_img = 'img/icona1.png';
	$rati15_estat_es = 'Se requieren los recursos líquidos de menos de cinco años para retornar la deuda contraída';
	$rati15_estat_ca = 'Es requereixen els recursos líquids de menys de cinc anys per retornar el deute contret';
}
$array_rati15 = array();
if (!empty($cobertura_deuta_esc1)) $array_rati15+=["1" => ($cobertura_deuta_esc1_excepcio ? 10000000 : $row["cobertura_deuta_esc1"])];
if (!empty($cobertura_deuta_esc2)) $array_rati15+=["2" => ($cobertura_deuta_esc2_excepcio ? 10000000 : $row["cobertura_deuta_esc2"])];
if (!empty($cobertura_deuta_esc3)) $array_rati15+=["3" => ($cobertura_deuta_esc3_excepcio ? 10000000 : $row["cobertura_deuta_esc3"])];

if (count($array_rati15)>1) {
	/*if ($cobertura_deuta_esc1_excepcio || $cobertura_deuta_esc2_excepcio || $cobertura_deuta_esc3_excepcio) {
		if ($cobertura_deuta_esc1_excepcio) $max_valor = 1;
		elseif ($cobertura_deuta_esc2_excepcio) $max_valor = 2;
		elseif ($cobertura_deuta_esc3_excepcio) $max_valor = 3;
		
	}else */
		$max_valor = array_search(min($array_rati15), $array_rati15);
	//miram si hi mes d'1 millor escenari
	if ($max_valor == 1 && $row["cobertura_deuta_esc1"] == $row["cobertura_deuta_esc2"])
		array_push($rati15_array_esc,"bolla_grisa_llegenda");
	if ($max_valor == 1 && $row["cobertura_deuta_esc1"] == $row["cobertura_deuta_esc3"])
		array_push($rati15_array_esc,"bolla_taronja2_llegenda");
	
	if ($max_valor == 2 && $row["cobertura_deuta_esc2"] == $row["cobertura_deuta_esc1"])
		array_push($rati15_array_esc,"bolla_negre_llegenda");
	if ($max_valor == 2 && $row["cobertura_deuta_esc2"] == $row["cobertura_deuta_esc3"])
		array_push($rati15_array_esc,"bolla_taronja2_llegenda");
	
	if ($max_valor == 3 && $row["cobertura_deuta_esc3"] == $row["cobertura_deuta_esc1"])
		array_push($rati15_array_esc,"bolla_negre_llegenda");
	if ($max_valor == 3 && $row["cobertura_deuta_esc3"] == $row["cobertura_deuta_esc2"])
		array_push($rati15_array_esc,"bolla_grisa_llegenda");
	
	$rati15_esc = ($max_valor==1 ? "bolla_negre_llegenda" : ($max_valor==2 ? "bolla_grisa_llegenda" : "bolla_taronja2_llegenda"));
	$rati15_escenari_es = 'Mejor escenario';
	$rati15_escenari_ca = 'Millor escenari';
}elseif (count($array_rati15)==1){
	$escenari = array_search(max($array_rati15), $array_rati15);	
	$rati15_esc = ($escenari==1 ? "bolla_negre_llegenda" : ($escenari==2 ? "bolla_grisa_llegenda" : "bolla_taronja2_llegenda"));
	if ($row["cobertura_deuta_esc".$escenari]<$row["cobertura_deuta_esc0"] && !${"cobertura_deuta_esc".$escenari."_excepcio"}) {
		$rati15_escenari_es = 'Mejora el resultado'; $rati15_escenari_ca = 'Millora el resultat';
	}else {
		$rati15_escenari_es = 'No mejora el resultado'; $rati15_escenari_ca = 'No millora el resultat';
	}
}



if ($row["solvencia_esc0"] > 1 || $solvencia_esc0_excepcio){
	$rati16_img = 'img/icona1.png';
	$rati16_estat_es = 'No existen problemas de solvencia';
	$rati16_estat_ca = 'No existeixen problemes de solvència';
}elseif ($row["solvencia_esc0"] <= 1){
	$rati16_img = 'img/icona3.png';
	$rati16_estat_es = 'Existen problemas de solvencia';
	$rati16_estat_ca = 'Existeixen problemes de solvència';
}
$array_rati16 = array();
if (!empty($solvencia_esc1)) $array_rati16+=["1" => $row["solvencia_esc1"]];
if (!empty($solvencia_esc2)) $array_rati16+=["2" => $row["solvencia_esc2"]];
if (!empty($solvencia_esc3)) $array_rati16+=["3" => $row["solvencia_esc3"]];

if (count($array_rati16)>1) {
	if ($solvencia_esc1_excepcio || $solvencia_esc2_excepcio || $solvencia_esc3_excepcio) {
		if ($solvencia_esc1_excepcio) $max_valor = 1;
		elseif ($solvencia_esc2_excepcio) $max_valor = 2;
		elseif ($solvencia_esc3_excepcio) $max_valor = 3;
		
	}else 
		$max_valor = array_search(max($array_rati16), $array_rati16);
	
	//miram si hi mes d'1 millor escenari
	if ($max_valor == 1 && $row["solvencia_esc1"] == $row["solvencia_esc2"])
		array_push($rati16_array_esc,"bolla_grisa_llegenda");
	if ($max_valor == 1 && $row["solvencia_esc1"] == $row["solvencia_esc3"])
		array_push($rati16_array_esc,"bolla_taronja2_llegenda");
	
	if ($max_valor == 2 && $row["solvencia_esc2"] == $row["solvencia_esc1"])
		array_push($rati16_array_esc,"bolla_negre_llegenda");
	if ($max_valor == 2 && $row["solvencia_esc2"] == $row["solvencia_esc3"])
		array_push($rati16_array_esc,"bolla_taronja2_llegenda");
	
	if ($max_valor == 3 && $row["solvencia_esc3"] == $row["solvencia_esc1"])
		array_push($rati16_array_esc,"bolla_negre_llegenda");
	if ($max_valor == 3 && $row["solvencia_esc3"] == $row["solvencia_esc2"])
		array_push($rati16_array_esc,"bolla_grisa_llegenda");
	
	
	$rati16_esc = ($max_valor==1 ? "bolla_negre_llegenda" : ($max_valor==2 ? "bolla_grisa_llegenda" : "bolla_taronja2_llegenda"));
	$rati16_escenari_es = 'Mejor escenario';
	$rati16_escenari_ca = 'Millor escenari';
}elseif (count($array_rati16)==1){
	$escenari = array_search(max($array_rati16), $array_rati16);	
	$rati16_esc = ($escenari==1 ? "bolla_negre_llegenda" : ($escenari==2 ? "bolla_grisa_llegenda" : "bolla_taronja2_llegenda"));
	if ($row["solvencia_esc".$escenari]>$row["solvencia_esc0"] || ${"solvencia_esc".$escenari."_excepcio"}) {
		$rati16_escenari_es = 'Mejora el resultado'; $rati16_escenari_ca = 'Millora el resultat';
	}else {
		$rati16_escenari_es = 'No mejora el resultado'; $rati16_escenari_ca = 'No millora el resultat';
	}
}






?>