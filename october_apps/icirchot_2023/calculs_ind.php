<?php
include_once('../../config_impulsa/config_recursos.php');

error_reporting(0);
function getPercentile($array, $percentile)
{
    $percentile = min(100, max(0, $percentile));
    $array = array_values($array);
    sort($array);
    $index = ($percentile / 100) * (count($array) - 1);
    $fractionPart = $index - floor($index);
    $intPart = floor($index);

    $percentile = $array[$intPart];
    $percentile += ($fractionPart > 0) ? $fractionPart * ($array[$intPart + 1] - $array[$intPart]) : 0;

    return $percentile;
}

$query_forms = mysqli_query($mysqli, "SELECT * FROM icirchot_form_base_2023 WHERE formulari_tancat = 1 AND tipus = 1"); // 
$info_cadenes = array();
if (mysqli_num_rows($query_forms)>0) {
	while ($row_cadena = mysqli_fetch_assoc($query_forms)) {
		$info_cadenes[] = $row_cadena;
	}
}

/**** VARIABLES OUTLIERS ****/
$array_bb1_p1_1 = array();
$array_bb1_p1_2 = array();
$array_bb1_p1_3 = array();
$bb1_p1_1_q1; $bb1_p1_1_q3; 
$bb1_p1_2_q1; $bb1_p1_2_q3; 
$bb1_p1_3_q1; $bb1_p1_3_q3; 


$array_bb1_p2_1 = array();
$array_bb1_p2_2 = array();
$array_bb1_p2_3 = array();
$bb1_p2_1_q1; $bb1_p2_1_q3; 
$bb1_p2_2_q1; $bb1_p2_2_q3; 
$bb1_p2_3_q1; $bb1_p2_3_q3; 


$array_bb1_p5_1 = array();
$bb1_p5_1_q1; $bb1_p5_1_q3; 


$array_bb1_p7_1 = array();
$bb1_p7_1_q1; $bb1_p7_1_q3; 


$array_bb1_p9_1 = array();
$bb1_p9_1_q1; $bb1_p9_1_q3; 


$array_bb1_p10_1 = array();
$bb1_p10_1_q1; $bb1_p10_1_q3; 


$array_bb2_p2_1 = array();
$bb2_p2_1_q1; $bb2_p2_1_q3;  


$array_bb2_p4_1 = array();
$bb2_p4_1_q1; $bb2_p4_1_q3; 


$array_bb2_p5_1 = array();
$array_bb2_p5_2 = array();
$array_bb2_p5_3 = array();
$array_bb2_p5_4 = array();
$bb2_p5_1_q1; $bb2_p5_1_q3; 
$bb2_p5_2_q1; $bb2_p5_2_q3; 
$bb2_p5_3_q1; $bb2_p5_3_q3; 
$bb2_p5_4_q1; $bb2_p5_4_q3; 


$array_bb2_p6_1 = array();
$bb2_p6_1_q1; $bb2_p6_1_q3; 

$array_bb2_p10_1 = array();
$array_bb2_p10_2 = array();
$array_bb2_p10_3 = array();
$array_bb2_p10_4 = array();
$array_bb2_p10_5 = array();
$array_bb2_p10_6 = array();
$array_bb2_p10_res = array();
$array_bb2_p10_res2 = array();
$bb2_p10_1_q1; $bb2_p10_1_q3;
$bb2_p10_2_q1; $bb2_p10_2_q3;
$bb2_p10_3_q1; $bb2_p10_3_q3;
$bb2_p10_4_q1; $bb2_p10_4_q3;
$bb2_p10_5_q1; $bb2_p10_5_q3;
$bb2_p10_6_q1; $bb2_p10_6_q3;
$bb2_p10_res_q1; $bb2_p10_res_q3;
$bb2_p10_res2_q1; $bb2_p10_res2_q3;


$array_bb2_p8_1 = array();
$array_bb2_p8_2 = array();
$array_bb2_p8_3 = array();
$array_bb2_p8_4 = array();
$bb2_p8_1_q1; $bb2_p8_1_q3; 
$bb2_p8_2_q1; $bb2_p8_2_q3; 
$bb2_p8_3_q1; $bb2_p8_3_q3; 
$bb2_p8_4_q1; $bb2_p8_4_q3; 


$array_bb2_p10_1 = array();
$bb2_p10_1_q1; $bb2_p10_1_q3;  


$array_bb2_p11_1 = array();
$bb2_p11_1_q1; $bb2_p11_1_q3;  


$array_bb3_p1_1 = array();
$bb3_p1_1_q1; $bb3_p1_1_q3;  


$array_bb3_p2_1 = array();
$array_bb3_p2_2 = array();
$array_bb3_p2_3 = array();
$array_bb3_p2_4 = array();
$bb3_p2_1_q1; $bb3_p2_1_q3; 
$bb3_p2_2_q1; $bb3_p2_2_q3; 
$bb3_p2_3_q1; $bb3_p2_3_q3; 
$bb3_p2_4_q1; $bb3_p2_4_q3; 


$array_bb3_p4_1 = array();
$array_bb3_p4_2 = array();
$bb3_p4_1_q1; $bb3_p4_1_q3; 
$bb3_p4_2_q1; $bb3_p4_2_q3; 


$array_bb3_p5_1 = array();
$bb3_p5_1_q1; $bb3_p5_1_q3;  


$array_bb3_p7_1 = array();
$bb3_p7_1_q1; $bb3_p7_1_q3;  


$array_bb3_p8_1 = array();
$bb3_p8_1_q1; $bb3_p8_1_q3;  


$array_bb3_p9_1 = array();
$bb3_p9_1_q1; $bb3_p9_1_q3;  


$array_bb3_p11_1 = array();
$bb3_p11_1_q1; $bb3_p11_1_q3;  



$query = mysqli_query($mysqli, "DELETE FROM icirchot_res_base WHERE exercici = 2023");
$query2 = mysqli_query($mysqli, "DELETE FROM icirchot_ind_base_limits WHERE exercici = 2023");
for ($k=0; $k<count($info_cadenes); $k++) {
	$id_form = $info_cadenes[$k]["id_form"];
	
	//ELIMINAM SI HI HA CÀLCULS FETS ANTERIORS
	$query = mysqli_query($mysqli, "DELETE FROM icirchot_ind_base WHERE exercici=2023 AND id_form = " . $id_form);
	
	${"bb2_p10_1_kg_f".$id_form}=0;
	${"bb2_p10_2_kg_f".$id_form}=0;
	${"bb2_p10_3_kg_f".$id_form}=0;
	${"bb2_p10_4_kg_f".$id_form}=0;
	${"bb2_p10_5_kg_f".$id_form}=0;
	${"bb2_p10_6_kg_f".$id_form}=0;
	${"bb2_p10_res_kg_f".$id_form}=0;
	${"bb2_p10_res2_kg_f".$id_form}=0;

	$query_hotels = mysqli_query($mysqli, "SELECT f.*, h.habitacions, h.pernoctacions FROM icirchot_form_base_2023 f INNER JOIN icirchot_hotels_2023 h on h.id = f.id_establiment WHERE f.tipus = 2 AND f.id_form = " . $id_form);
	$info_hotels = array();
	if (mysqli_num_rows($query_hotels)>0) {
		while ($row_hotel = mysqli_fetch_assoc($query_hotels)) {
			$info_hotels[] = $row_hotel;
		}
	}

	$query_companyia = mysqli_query($mysqli,"SELECT id_usuari, sum(habitacions) as habs, sum(pernoctacions) as perns FROM icirchot_hotels_2023 WHERE id_usuari = " . $info_cadenes[$k]["id_usuari"]); 
	
	
	
	$info_companyia = mysqli_fetch_assoc($query_companyia);

	${"bb1_p1_1_f".$id_form} = $info_cadenes[$k]["bb1_p1_1"]; ${"bb1_p1_2_f".$id_form} = $info_cadenes[$k]["bb1_p1_2"]; ${"bb1_p1_3_f".$id_form} = $info_cadenes[$k]["bb1_p1_3"];
	${"bb1_p2_1_f".$id_form} = $info_cadenes[$k]["bb1_p2_1"]; ${"bb1_p2_2_f".$id_form} = $info_cadenes[$k]["bb1_p2_2"]; ${"bb1_p2_3_f".$id_form} = $info_cadenes[$k]["bb1_p2_3"]; 
	${"bb1_p3_1_f".$id_form} = $info_cadenes[$k]["bb1_p3_1"]; ${"bb1_p3_2_f".$id_form} = $info_cadenes[$k]["bb1_p3_2"]; ${"bb1_p3_3_f".$id_form} = $info_cadenes[$k]["bb1_p3_3"]; 
	${"bb1_p3_4_f".$id_form} = $info_cadenes[$k]["bb1_p3_4"]; ${"bb1_p3_5_f".$id_form} = $info_cadenes[$k]["bb1_p3_5"];  
	${"bb1_p4_1_f".$id_form} = $info_cadenes[$k]["bb1_p4_1"]; ${"bb1_p4_2_f".$id_form} = $info_cadenes[$k]["bb1_p4_2"]; ${"bb1_p4_3_f".$id_form} = $info_cadenes[$k]["bb1_p4_3"]; 
	${"bb1_p4_4_f".$id_form} = $info_cadenes[$k]["bb1_p4_4"]; ${"bb1_p4_5_f".$id_form} = $info_cadenes[$k]["bb1_p4_5"];
	${"bb1_p5_1_f".$id_form} = $info_cadenes[$k]["bb1_p5_1"];
	${"bb1_p6_1_f".$id_form} = $info_cadenes[$k]["bb1_p6_1"]; ${"bb1_p6_2_f".$id_form} = $info_cadenes[$k]["bb1_p6_2"]; ${"bb1_p6_3_f".$id_form} = $info_cadenes[$k]["bb1_p6_3"]; 
	${"bb1_p6_4_f".$id_form} = $info_cadenes[$k]["bb1_p6_4"]; ${"bb1_p6_5_f".$id_form} = $info_cadenes[$k]["bb1_p6_5"]; ${"bb1_p6_6_f".$id_form} = $info_cadenes[$k]["bb1_p6_6"]; 
	${"bb1_p6_7_f".$id_form} = $info_cadenes[$k]["bb1_p6_7"];
	${"bb1_p7_1_f".$id_form} = $info_cadenes[$k]["bb1_p7_1"];
	${"bb1_p8_1_f".$id_form} = $info_cadenes[$k]["bb1_p8_1"]; ${"bb1_p8_2_f".$id_form} = $info_cadenes[$k]["bb1_p8_2"]; ${"bb1_p8_3_f".$id_form} = $info_cadenes[$k]["bb1_p8_3"]; 	${"bb1_p8_4_f".$id_form} = $info_cadenes[$k]["bb1_p8_4"]; ${"bb1_p8_5_f".$id_form} = $info_cadenes[$k]["bb1_p8_5"]; ${"bb1_p8_6_f".$id_form} = $info_cadenes[$k]["bb1_p8_6"];
	${"bb1_p9_1_f".$id_form} = $info_cadenes[$k]["bb1_p9_1"];
	${"bb1_p10_1_f".$id_form} = ($info_cadenes[$k]["bb1_p10_1"]=="" ? 120 : $info_cadenes[$k]["bb1_p10_1"]); ${"bb1_p10_2_f".$id_form} = $info_cadenes[$k]["bb1_p10_2"];

	
	${"bb2_p1_1_f".$id_form} = $info_cadenes[$k]["bb2_p1_1"]; ${"bb2_p1_2_f".$id_form} = $info_cadenes[$k]["bb2_p1_2"]; ${"bb2_p1_3_f".$id_form} = $info_cadenes[$k]["bb2_p1_3"]; 
	${"bb2_p1_4_f".$id_form} = $info_cadenes[$k]["bb2_p1_4"]; ${"bb2_p1_5_f".$id_form} = $info_cadenes[$k]["bb2_p1_5"]; ${"bb2_p1_6_f".$id_form} = $info_cadenes[$k]["bb2_p1_6"]; ${"bb2_p1_7_f".$id_form} = $info_cadenes[$k]["bb2_p1_7"]; $bb2_p1_8 = $info_cadenes[$k]["bb2_p1_8"];
	${"bb2_p2_1_f".$id_form} = $info_cadenes[$k]["bb2_p2_1"];
	${"bb2_p3_1_f".$id_form} = $info_cadenes[$k]["bb2_p3_2022"];
	${"bb2_p4_1_f".$id_form} = $info_cadenes[$k]["bb2_p4_1"];
	${"bb2_p5_1_f".$id_form} = $info_cadenes[$k]["bb2_p5_1"] + $info_cadenes[$k]["bb2_p5_3"]; //${"bb2_p5_2_f".$id_form} = $info_cadenes[$k]["bb2_p5_2"]; ${"bb2_p5_3_f".$id_form} = $info_cadenes[$k]["bb2_p5_3"]; ${"bb2_p5_4_f".$id_form} = $info_cadenes[$k]["bb2_p5_4"];
	
	${"bb2_p6_1_f".$id_form} = $info_cadenes[$k]["bb2_p6_1"]; ${"bb2_p6_2_f".$id_form} = $info_cadenes[$k]["bb2_p6_2"]; ${"bb2_p6_3_f".$id_form} = $info_cadenes[$k]["bb2_p6_3"]; 
	
	${"bb2_p7_1_f".$id_form} = $info_cadenes[$k]["bb2_p7_1"]; ${"bb2_p7_2_f".$id_form} = $info_cadenes[$k]["bb2_p7_2"]; ${"bb2_p7_3_f".$id_form} = $info_cadenes[$k]["bb2_p7_3"]; 
	${"bb2_p7_4_f".$id_form} = $info_cadenes[$k]["bb2_p7_4"]; ${"bb2_p7_5_f".$id_form} = $info_cadenes[$k]["bb2_p7_5"]; ${"bb2_p7_6_f".$id_form} = $info_cadenes[$k]["bb2_p7_6"];
	
	${"bb2_p8_1_f".$id_form} = $info_cadenes[$k]["bb2_p8_1"]; ${"bb2_p8_2_f".$id_form} = $info_cadenes[$k]["bb2_p8_2"]; ${"bb2_p8_3_f".$id_form} = $info_cadenes[$k]["bb2_p8_3"]; 
	${"bb2_p8_4_f".$id_form} = $info_cadenes[$k]["bb2_p8_4"]; 
	
	${"bb2_p9_1_f".$id_form} = $info_cadenes[$k]["bb2_p9_1"]; ${"bb2_p9_2_f".$id_form} = $info_cadenes[$k]["bb2_p9_2"]; ${"bb2_p9_3_f".$id_form} = $info_cadenes[$k]["bb2_p9_3"]; 
	${"bb2_p9_4_f".$id_form} = $info_cadenes[$k]["bb2_p9_4"]; 
	
	${"bb2_p10_1_f".$id_form} = $info_cadenes[$k]["bb2_p10_1"]; ${"bb2_p10_2_f".$id_form} = $info_cadenes[$k]["bb2_p10_2"]; ${"bb2_p10_3_f".$id_form} = $info_cadenes[$k]["bb2_p10_3"]; ${"bb2_p10_4_f".$id_form} = $info_cadenes[$k]["bb2_p10_4"]; ${"bb2_p10_5_f".$id_form} = $info_cadenes[$k]["bb2_p10_5"]; ${"bb2_p10_6_f".$id_form} = $info_cadenes[$k]["bb2_p10_6"]; 
	
	${"bb2_p11_1_f".$id_form} = $info_cadenes[$k]["bb2_p11_1"]; 

	${"bb2_p12_1_f".$id_form} = $info_cadenes[$k]["bb2_p12_1_2022"];

	${"bb3_p1_1_f".$id_form} = $info_cadenes[$k]["bb3_p1_1"]; ${"bb3_p1_2_f".$id_form} = $info_cadenes[$k]["bb3_p1_2"]; ${"bb3_p1_3_f".$id_form} = $info_cadenes[$k]["bb3_p1_3"]; 
	${"bb3_p1_4_f".$id_form} = $info_cadenes[$k]["bb3_p1_4"]; 
	
	${"bb3_p2_1_f".$id_form} = $info_cadenes[$k]["bb3_p2_1"]; ${"bb3_p2_2_f".$id_form} = $info_cadenes[$k]["bb3_p2_2"]; ${"bb3_p2_3_f".$id_form} = $info_cadenes[$k]["bb3_p2_3"]; 
	${"bb3_p2_4_f".$id_form} = $info_cadenes[$k]["bb3_p2_4"]; 
	
	${"bb3_p3_1_f".$id_form} = $info_cadenes[$k]["bb3_p3_1"]; ${"bb3_p3_2_f".$id_form} = $info_cadenes[$k]["bb3_p3_2"]; ${"bb3_p3_3_f".$id_form} = $info_cadenes[$k]["bb3_p3_3"]; 
	${"bb3_p3_4_f".$id_form} = $info_cadenes[$k]["bb3_p3_4"]; 
	
	
	${"bb3_p4_1_f".$id_form} = $info_cadenes[$k]["bb3_p4_1"]; ${"bb3_p4_2_f".$id_form} = $info_cadenes[$k]["bb3_p4_2"]; 
	${"bb3_p5_1_f".$id_form} = $info_cadenes[$k]["bb3_p5_1"]; 
	
	${"bb3_p6_1_f".$id_form} = $info_cadenes[$k]["bb3_p6_1"];
	
	${"bb3_p7_1_f".$id_form} = $info_cadenes[$k]["bb3_p7_1"]; ${"bb3_p7_2_f".$id_form} = $info_cadenes[$k]["bb3_p7_2"]; ${"bb3_p7_3_f".$id_form} = $info_cadenes[$k]["bb3_p7_3"]; 
	
	${"bb3_p8_1_f".$id_form} = $info_cadenes[$k]["bb3_p8_1"]; ${"bb3_p8_2_f".$id_form} = $info_cadenes[$k]["bb3_p8_2"]; ${"bb3_p8_3_f".$id_form} = $info_cadenes[$k]["bb3_p8_3"]; 
	${"bb3_p8_4_f".$id_form} = $info_cadenes[$k]["bb3_p8_4"]; ${"bb3_p8_5_f".$id_form} = $info_cadenes[$k]["bb3_p8_5"];
	
	
	${"bb3_p9_1_f".$id_form} = $info_cadenes[$k]["bb3_p9_1"]; ${"bb3_p9_2_f".$id_form} = $info_cadenes[$k]["bb3_p9_2"]; ${"bb3_p9_3_f".$id_form} = $info_cadenes[$k]["bb3_p9_3"]; 
	${"bb3_p9_4_f".$id_form} = $info_cadenes[$k]["bb3_p9_4"]; ${"bb3_p9_5_f".$id_form} = $info_cadenes[$k]["bb3_p9_5"]; ${"bb3_p9_6_f".$id_form} = $info_cadenes[$k]["bb3_p9_6"]; 
	${"bb3_p9_7_f".$id_form} = $info_cadenes[$k]["bb3_p9_7"]; 
	
	${"bb3_p10_1_f".$id_form} = $info_cadenes[$k]["bb3_p10_1"]; ${"bb3_p10_2_f".$id_form} = $info_cadenes[$k]["bb3_p10_2"]; ${"bb3_p10_3_f".$id_form} = $info_cadenes[$k]["bb3_p10_3"]; ${"bb3_p10_4_f".$id_form} = $info_cadenes[$k]["bb3_p10_4"]; 
	
	${"bb3_p11_1_f".$id_form} = $info_cadenes[$k]["bb3_p11_1"]; 

	/*** variables per establiment ***/
	for ($i=0; $i<count($info_hotels); $i++){
		${"pernoctacions".$id_form."_".$info_hotels[$i]["id_establiment"]}=$info_hotels[$i]["pernoctacions"];
		${"bb1_p2_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=$info_hotels[$i]["bb1_p2_1"];
		${"bb1_p2_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=$info_hotels[$i]["bb1_p2_2"];
		${"bb1_p2_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=$info_hotels[$i]["bb1_p2_3"];
		
		${"bb1_p6_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $info_hotels[$i]["bb1_p6_1"]; 
		${"bb1_p6_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $info_hotels[$i]["bb1_p6_2"]; 
		${"bb1_p6_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $info_hotels[$i]["bb1_p6_3"]; 
		${"bb1_p6_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $info_hotels[$i]["bb1_p6_4"]; 
		${"bb1_p6_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $info_hotels[$i]["bb1_p6_5"]; 
		${"bb1_p6_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $info_hotels[$i]["bb1_p6_6"]; 
		${"bb1_p6_7_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $info_hotels[$i]["bb1_p6_7"];
		
		${"bb2_p6_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=$info_hotels[$i]["bb2_p6_1"];
		${"bb2_p6_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=$info_hotels[$i]["bb2_p6_2"];
		${"bb2_p6_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=$info_hotels[$i]["bb2_p6_3"];
		${"bb2_p6_12_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=0;
		${"bb2_p6_22_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=0;

		${"bb2_p10_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=$info_hotels[$i]["bb2_p10_1"];
		${"bb2_p10_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=$info_hotels[$i]["bb2_p10_2"];
		${"bb2_p10_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=$info_hotels[$i]["bb2_p10_3"];
		${"bb2_p10_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=$info_hotels[$i]["bb2_p10_4"];
		${"bb2_p10_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=$info_hotels[$i]["bb2_p10_5"];
		${"bb2_p10_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=$info_hotels[$i]["bb2_p10_6"];
		${"bb2_p10_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=$info_hotels[$i]["bb2_p10_1"] + $info_hotels[$i]["bb2_p10_2"] + $info_hotels[$i]["bb2_p10_3"] + $info_hotels[$i]["bb2_p10_4"] + $info_hotels[$i]["bb2_p10_5"] + $info_hotels[$i]["bb2_p10_6"];
		${"bb2_p10_res2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=(${"bb2_p10_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==0 ? 0 : ($info_hotels[$i]["bb2_p10_1"] + $info_hotels[$i]["bb2_p10_2"] + $info_hotels[$i]["bb2_p10_3"] + $info_hotels[$i]["bb2_p10_4"] + $info_hotels[$i]["bb2_p10_5"])/${"bb2_p10_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]});

		//echo "holaa_ " . $info_hotels[$i]["id_establiment"]. "   ". ${"bb2_p10_res2_f".$id_form."_".$info_hotels[$i]["id_establiment"]};

		${"bb2_p1_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=$info_hotels[$i]["bb2_p1_1"];	
		${"bb2_p1_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=$info_hotels[$i]["bb2_p1_2"];	
		${"bb2_p1_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=$info_hotels[$i]["bb2_p1_3"];	
		${"bb2_p1_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=$info_hotels[$i]["bb2_p1_4"];	
		${"bb2_p1_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=$info_hotels[$i]["bb2_p1_5"];	
		${"bb2_p1_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=$info_hotels[$i]["bb2_p1_6"];	
		${"bb2_p1_7_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=$info_hotels[$i]["bb2_p1_7"];	
		${"bb2_p1_8_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=$info_hotels[$i]["bb2_p1_8"];

		${"bb2_p3_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=$info_hotels[$i]["bb2_p3_2022"];	
		
		${"bb2_p11_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=$info_hotels[$i]["bb2_p11_1"];

		${"bb2_p12_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=$info_hotels[$i]["bb2_p12_1_2022"];
		
		${"bb3_p2_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $info_hotels[$i]["bb3_p2_1"]; 
		${"bb3_p2_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $info_hotels[$i]["bb3_p2_2"]; 
		${"bb3_p2_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $info_hotels[$i]["bb3_p2_3"]; 
		${"bb3_p2_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $info_hotels[$i]["bb3_p2_4"]; 

		${"bb3_p9_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=$info_hotels[$i]["bb3_p9_1"];
		${"bb3_p9_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=$info_hotels[$i]["bb3_p9_2"];
		${"bb3_p9_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=$info_hotels[$i]["bb3_p9_3"];
		${"bb3_p9_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=$info_hotels[$i]["bb3_p9_4"];
		${"bb3_p9_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=$info_hotels[$i]["bb3_p9_5"];
		${"bb3_p9_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=$info_hotels[$i]["bb3_p9_6"];
		${"bb3_p9_7_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=$info_hotels[$i]["bb3_p9_7"];
		
		/*${"bb2_p10_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $info_hotels[$i]["bb2_p10_1"] + $info_hotels[$i]["bb2_p10_2"] + $info_hotels[$i]["bb2_p10_3"] + $info_hotels[$i]["bb2_p10_4"] + $info_hotels[$i]["bb2_p10_5"];*/
		${"bb2_p10_1_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = 0;
		${"bb2_p10_2_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = 0;
		${"bb2_p10_3_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = 0;
		${"bb2_p10_4_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = 0;
		${"bb2_p10_5_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = 0;
		${"bb2_p10_6_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = 0;
		${"bb2_p10_res_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = 0;
		
		//PONDERACIÓ PERNOCTACIONS ESTABLIMENT/COMPANYIA
		${"pernoctacions_e".$info_hotels[$i]["id_establiment"]} = $info_hotels[$i]["pernoctacions"]/$info_companyia["perns"];
	}


	/************* PAS 1. TRANSFORMACIÓ D'INDICADORS *************/

	${"bb1_p1_1_f".$id_form} = ${"bb1_p1_1_f".$id_form}/$info_companyia["habs"];
	${"bb1_p1_2_f".$id_form} = ${"bb1_p1_2_f".$id_form}/$info_companyia["habs"];
	${"bb1_p1_3_f".$id_form} = ${"bb1_p1_3_f".$id_form}/$info_companyia["habs"];

	${"bb3_p11_1_f".$id_form} = ${"bb3_p11_1_f".$id_form}/$info_companyia["perns"];

	${"bb1_p3_res_f".$id_form} = 0;
	if (${"bb1_p3_1_f".$id_form}) ${"bb1_p3_res_f".$id_form}++;
	if (${"bb1_p3_2_f".$id_form}) ${"bb1_p3_res_f".$id_form}++;
	if (${"bb1_p3_3_f".$id_form}) ${"bb1_p3_res_f".$id_form}++;
	if (${"bb1_p3_4_f".$id_form}) ${"bb1_p3_res_f".$id_form}++;

	${"bb3_p3_res_f".$id_form} = 0;
	if (${"bb3_p3_3_f".$id_form}) ${"bb3_p3_res_f".$id_form}=3;
	elseif (${"bb3_p3_2_f".$id_form}) ${"bb3_p3_res_f".$id_form}=2;
	elseif (${"bb3_p3_1_f".$id_form}) ${"bb3_p3_res_f".$id_form}=1;

	${"bb3_p7_res_f".$id_form} = ${"bb3_p7_1_f".$id_form} + ${"bb3_p7_2_f".$id_form} + ${"bb3_p7_3_f".$id_form};

	${"bb3_p8_res_f".$id_form} = ${"bb3_p8_1_f".$id_form} + ${"bb3_p8_2_f".$id_form} + ${"bb3_p8_3_f".$id_form} + ${"bb3_p8_4_f".$id_form} + ${"bb3_p8_5_f".$id_form};

	${"bb3_p9_res_f".$id_form} = ${"bb3_p9_1_f".$id_form} + ${"bb3_p9_2_f".$id_form} + ${"bb3_p9_3_f".$id_form} + ${"bb3_p9_4_f".$id_form} + ${"bb3_p9_5_f".$id_form} + 
								 ${"bb3_p9_6_f".$id_form} + ${"bb3_p9_7_f".$id_form};

	${"bb3_p10_res_f".$id_form} = 0;
	if (${"bb3_p10_1_f".$id_form}) ${"bb3_p10_res_f".$id_form}++;
	if (${"bb3_p10_2_f".$id_form}) ${"bb3_p10_res_f".$id_form}++;
	if (${"bb3_p10_3_f".$id_form}) ${"bb3_p10_res_f".$id_form}++;

	${"bb1_p4_1_f".$id_form} = (${"bb1_p4_1_f".$id_form}==3 ? 100 : (${"bb1_p4_1_f".$id_form}==2 ? 50 : 0));
	${"bb1_p4_2_f".$id_form} = (${"bb1_p4_2_f".$id_form}==3 ? 100 : (${"bb1_p4_2_f".$id_form}==2 ? 50 : 0));
	${"bb1_p4_3_f".$id_form} = (${"bb1_p4_3_f".$id_form}==3 ? 100 : (${"bb1_p4_3_f".$id_form}==2 ? 50 : 0));
	${"bb1_p4_4_f".$id_form} = (${"bb1_p4_4_f".$id_form}==3 ? 100 : (${"bb1_p4_4_f".$id_form}==2 ? 50 : 0));
	${"bb1_p4_5_f".$id_form} = (${"bb1_p4_5_f".$id_form}==3 ? 100 : (${"bb1_p4_5_f".$id_form}==2 ? 50 : 0));


	${"bb1_p6_1_f".$id_form} = (${"bb1_p6_1_f".$id_form}==3 ? 85 : (${"bb1_p6_1_f".$id_form}==2 ? 55 : 20));
	${"bb1_p6_2_f".$id_form} = (${"bb1_p6_2_f".$id_form}==3 ? 85 : (${"bb1_p6_2_f".$id_form}==2 ? 55 : 20));
	${"bb1_p6_3_f".$id_form} = (${"bb1_p6_3_f".$id_form}==3 ? 85 : (${"bb1_p6_3_f".$id_form}==2 ? 55 : 20));
	${"bb1_p6_4_f".$id_form} = (${"bb1_p6_4_f".$id_form}==3 ? 85 : (${"bb1_p6_4_f".$id_form}==2 ? 55 : 20));
	${"bb1_p6_5_f".$id_form} = (${"bb1_p6_5_f".$id_form}==3 ? 85 : (${"bb1_p6_5_f".$id_form}==2 ? 55 : 20));
	${"bb1_p6_6_f".$id_form} = (${"bb1_p6_6_f".$id_form}==3 ? 85 : (${"bb1_p6_6_f".$id_form}==2 ? 55 : 20));
	${"bb1_p6_7_f".$id_form} = (${"bb1_p6_7_f".$id_form}==3 ? 85 : (${"bb1_p6_7_f".$id_form}==2 ? 55 : 20));


	${"bb2_p7_1_f".$id_form} = (${"bb2_p7_1_f".$id_form}==3 ? 100 : (${"bb2_p7_1_f".$id_form}==2 ? 66 : 33));
	${"bb2_p7_2_f".$id_form} = (${"bb2_p7_2_f".$id_form}==3 ? 100 : (${"bb2_p7_2_f".$id_form}==2 ? 66 : 33));
	${"bb2_p7_3_f".$id_form} = (${"bb2_p7_3_f".$id_form}==3 ? 100 : (${"bb2_p7_3_f".$id_form}==2 ? 66 : 33));
	${"bb2_p7_4_f".$id_form} = (${"bb2_p7_4_f".$id_form}==3 ? 100 : (${"bb2_p7_4_f".$id_form}==2 ? 66 : 33));
	${"bb2_p7_5_f".$id_form} = (${"bb2_p7_5_f".$id_form}==3 ? 100 : (${"bb2_p7_5_f".$id_form}==2 ? 66 : 33));
	${"bb2_p7_6_f".$id_form} = (${"bb2_p7_6_f".$id_form}==3 ? 100 : (${"bb2_p7_6_f".$id_form}==2 ? 66 : 33));


	${"bb2_p9_1_f".$id_form} = (${"bb2_p9_1_f".$id_form}==3 ? 100 : (${"bb2_p9_1_f".$id_form}==2 ? 66 : 33));
	${"bb2_p9_2_f".$id_form} = (${"bb2_p9_2_f".$id_form}==3 ? 100 : (${"bb2_p9_2_f".$id_form}==2 ? 66 : 33));
	${"bb2_p9_3_f".$id_form} = (${"bb2_p9_3_f".$id_form}==3 ? 100 : (${"bb2_p9_3_f".$id_form}==2 ? 66 : 33));
	${"bb2_p9_4_f".$id_form} = (${"bb2_p9_4_f".$id_form}==3 ? 100 : (${"bb2_p9_4_f".$id_form}==2 ? 66 : 33));

	${"bb3_p1_res_f".$id_form} = (${"bb3_p1_1_f".$id_form} * 3) + (${"bb3_p1_2_f".$id_form} * 4) + (${"bb3_p1_3_f".$id_form} * 4) + (${"bb3_p1_4_f".$id_form} * 2);
	
	${"bb3_p6_1_f".$id_form} = (${"bb3_p6_1_f".$id_form}==4 ? 12 : (${"bb3_p6_1_f".$id_form}==3 ? 7.5 : (${"bb3_p6_1_f".$id_form}==2 ? 2.5 : 0)));

	${"bb3_p8_items_f".$id_form} = 0;
	if (${"bb3_p8_1_f".$id_form}>0) ${"bb3_p8_items_f".$id_form}++;
	if (${"bb3_p8_2_f".$id_form}>0) ${"bb3_p8_items_f".$id_form}++;
	if (${"bb3_p8_3_f".$id_form}>0) ${"bb3_p8_items_f".$id_form}++;
	if (${"bb3_p8_4_f".$id_form}>0) ${"bb3_p8_items_f".$id_form}++;
	if (${"bb3_p8_5_f".$id_form}>0) ${"bb3_p8_items_f".$id_form}++;
	${"bb3_p8_res_f".$id_form} = ${"bb3_p8_1_f".$id_form} + ${"bb3_p8_2_f".$id_form} + ${"bb3_p8_3_f".$id_form} + ${"bb3_p8_4_f".$id_form} + ${"bb3_p8_5_f".$id_form} + (2*${"bb3_p8_items_f".$id_form});

	//Per establiments
	for ($i=0; $i<count($info_hotels); $i++){
		
		${"bb1_p6_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb1_p6_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==3 ? 85 : (${"bb1_p6_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==2 ? 55 : 20));
		${"bb1_p6_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb1_p6_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==3 ? 85 : (${"bb1_p6_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==2 ? 55 : 20));
		${"bb1_p6_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb1_p6_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==3 ? 85 : (${"bb1_p6_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==2 ? 55 : 20));
		${"bb1_p6_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb1_p6_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==3 ? 85 : (${"bb1_p6_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==2 ? 55 : 20));
		${"bb1_p6_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb1_p6_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==3 ? 85 : (${"bb1_p6_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==2 ? 55 : 20));
		${"bb1_p6_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb1_p6_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==3 ? 85 : (${"bb1_p6_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==2 ? 55 : 20));
		${"bb1_p6_7_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb1_p6_7_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==3 ? 85 : (${"bb1_p6_7_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==2 ? 55 : 20));
		
		${"bb2_p6_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb2_p6_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + 
																			 ${"bb2_p6_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]});

		/*${"bb2_p10_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb2_p10_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb2_p10_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb2_p10_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) / (${"bb2_p10_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb2_p10_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb2_p10_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb2_p10_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb2_p10_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]});*/


		${"bb2_p1_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = 0;
		if (${"bb2_p1_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) ${"bb2_p1_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}++;
		if (${"bb2_p1_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) ${"bb2_p1_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}++;
		if (${"bb2_p1_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) ${"bb2_p1_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}++;
		if (${"bb2_p1_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) ${"bb2_p1_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}++;
		if (${"bb2_p1_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) ${"bb2_p1_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}++;
		if (${"bb2_p1_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) ${"bb2_p1_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}++;
		if (${"bb2_p1_7_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) ${"bb2_p1_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}++;
		//if (${"bb2_p1_8_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) ${"bb2_p1_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}++;
		
		
		${"bb2_p10_1_kg_f".$id_form} += ${"bb2_p10_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		${"bb2_p10_2_kg_f".$id_form} += ${"bb2_p10_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		${"bb2_p10_3_kg_f".$id_form} += ${"bb2_p10_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		${"bb2_p10_4_kg_f".$id_form} += ${"bb2_p10_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		${"bb2_p10_5_kg_f".$id_form} += ${"bb2_p10_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		${"bb2_p10_6_kg_f".$id_form} += ${"bb2_p10_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		${"bb2_p10_res_kg_f".$id_form} += (${"bb2_p10_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb2_p10_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb2_p10_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb2_p10_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb2_p10_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb2_p10_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]});

		
		${"bb2_p10_4_aux_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"bb2_p10_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		${"bb2_p10_5_aux_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"bb2_p10_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		${"bb2_p10_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"bb2_p10_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}/$info_hotels[$i]["pernoctacions"];
		${"bb2_p10_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"bb2_p10_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}/$info_hotels[$i]["pernoctacions"];
		${"bb2_p10_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"bb2_p10_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}/$info_hotels[$i]["pernoctacions"];
		${"bb2_p10_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"bb2_p10_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]}/$info_hotels[$i]["pernoctacions"];
		${"bb2_p10_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"bb2_p10_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]}/$info_hotels[$i]["pernoctacions"];
		${"bb2_p10_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"bb2_p10_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]}/$info_hotels[$i]["pernoctacions"];
			
		
		${"bb2_p10_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb2_p10_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb2_p10_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb2_p10_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb2_p10_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} +${"bb2_p10_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb2_p10_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		${"bb2_p10_res2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb2_p10_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}== 0 ? 0 : ((${"bb2_p10_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb2_p10_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb2_p10_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb2_p10_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} +${"bb2_p10_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]})/${"bb2_p10_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));
		
		
		//echo "holaaa" . $info_hotels[$i]["id_establiment"] . "<br/>";
		//echo "Resultat: " .  ${"bb2_p10_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"bb2_p10_1_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} += ${"bb2_p10_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		${"bb2_p10_2_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} += ${"bb2_p10_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		${"bb2_p10_3_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} += ${"bb2_p10_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		${"bb2_p10_4_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} += ${"bb2_p10_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		${"bb2_p10_5_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} += ${"bb2_p10_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		${"bb2_p10_6_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} += ${"bb2_p10_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		${"bb2_p10_res_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} += ${"bb2_p10_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		
		
		${"bb2_p12_1_f".$id_form} += ${"bb2_p12_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		

		${"bb3_p9_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=null;
		
		if (strlen(${"bb3_p9_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]})>0 && strlen(${"bb3_p9_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]})>0 && strlen(${"bb3_p9_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]})>0 && strlen(${"bb3_p9_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]})>0 && strlen(${"bb3_p9_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]})>0 && strlen(${"bb3_p9_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]})>0 && strlen(${"bb3_p9_7_f".$id_form."_".$info_hotels[$i]["id_establiment"]})>0)
			${"bb3_p9_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"bb3_p9_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb3_p9_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb3_p9_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb3_p9_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb3_p9_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb3_p9_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb3_p9_7_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		
	
		/*** arrays  per outlayers preguntes per establiment ***/
		array_push($array_bb2_p6_1,${"bb2_p6_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		
		array_push($array_bb2_p10_1,${"bb2_p10_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		array_push($array_bb2_p10_2,${"bb2_p10_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		array_push($array_bb2_p10_3,${"bb2_p10_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		if (${"bb2_p10_4_aux_f".$id_form."_".$info_hotels[$i]["id_establiment"]}!=0) array_push($array_bb2_p10_4,${"bb2_p10_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		if (${"bb2_p10_5_aux_f".$id_form."_".$info_hotels[$i]["id_establiment"]}!=0) array_push($array_bb2_p10_5,${"bb2_p10_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		
		if ((${"bb2_p10_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} > 0 || ${"bb2_p10_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}> 0 || ${"bb2_p10_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>0 || ${"bb2_p10_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} > 0 || ${"bb2_p10_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]} > 0 || ${"bb2_p10_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>0)){
			array_push($array_bb2_p10_res,${"bb2_p10_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]});	
			array_push($array_bb2_p10_res2,${"bb2_p10_res2_f".$id_form."_".$info_hotels[$i]["id_establiment"]});	
		}
		
		array_push($array_bb2_p11_1,${"bb2_p11_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
	}


	/*** arrays  per outlayers per cadena ***/
	array_push($array_bb1_p1_1,${"bb1_p1_1_f".$id_form});
	array_push($array_bb1_p1_2,${"bb1_p1_2_f".$id_form});
	array_push($array_bb1_p1_3,${"bb1_p1_3_f".$id_form});
	array_push($array_bb1_p2_1,${"bb1_p2_1_f".$id_form});
	array_push($array_bb1_p2_2,${"bb1_p2_2_f".$id_form});
	array_push($array_bb1_p2_3,${"bb1_p2_3_f".$id_form});
	array_push($array_bb1_p5_1,${"bb1_p5_1_f".$id_form});
	array_push($array_bb1_p7_1,${"bb1_p7_1_f".$id_form});
	array_push($array_bb1_p9_1,${"bb1_p9_1_f".$id_form});
	array_push($array_bb1_p10_1,${"bb1_p10_1_f".$id_form});
	array_push($array_bb2_p2_1,${"bb2_p2_1_f".$id_form});
	array_push($array_bb2_p4_1,${"bb2_p4_1_f".$id_form});
	array_push($array_bb2_p5_1,${"bb2_p5_1_f".$id_form});


	//array_push($array_bb2_p5_2,${"bb2_p5_2_f".$id_form});
	//array_push($array_bb2_p5_3,${"bb2_p5_3_f".$id_form});
	//array_push($array_bb2_p5_4,${"bb2_p5_4_f".$id_form});
	array_push($array_bb2_p8_1,${"bb2_p8_1_f".$id_form});
	array_push($array_bb2_p8_2,${"bb2_p8_2_f".$id_form});
	array_push($array_bb2_p8_3,${"bb2_p8_3_f".$id_form});
	array_push($array_bb2_p8_4,${"bb2_p8_4_f".$id_form});
	array_push($array_bb3_p1_1,${"bb3_p1_res_f".$id_form});
	array_push($array_bb3_p2_1,${"bb3_p2_1_f".$id_form});
	array_push($array_bb3_p2_2,${"bb3_p2_2_f".$id_form});
	array_push($array_bb3_p2_3,${"bb3_p2_3_f".$id_form});
	array_push($array_bb3_p2_4,${"bb3_p2_4_f".$id_form});
	array_push($array_bb3_p4_1,${"bb3_p4_1_f".$id_form});
	array_push($array_bb3_p4_2,${"bb3_p4_2_f".$id_form});
	array_push($array_bb3_p5_1,${"bb3_p5_1_f".$id_form});
	array_push($array_bb3_p7_1,${"bb3_p7_res_f".$id_form});
	array_push($array_bb3_p8_1,${"bb3_p8_res_f".$id_form});
	array_push($array_bb3_p9_1,${"bb3_p9_res_f".$id_form});
	array_push($array_bb3_p11_1,${"bb3_p11_1_f".$id_form});
}

/************* PAS 2. DETECCIÓ D'OUTLIERS *************/
$bb1_p1_1_q1 = getPercentile($array_bb1_p1_1, 25);
$bb1_p1_1_q3 = getPercentile($array_bb1_p1_1, 75);
$bb1_p1_1_iqr = $bb1_p1_1_q3 - $bb1_p1_1_q1;
$bb1_p1_1_outlierInf = $bb1_p1_1_q1 - (1.5 * $bb1_p1_1_iqr);
$bb1_p1_1_outlierSup = $bb1_p1_1_q3 + (1.5 * $bb1_p1_1_iqr);

$bb1_p1_2_q1 = getPercentile($array_bb1_p1_2, 25);
$bb1_p1_2_q3 = getPercentile($array_bb1_p1_2, 75);
$bb1_p1_2_iqr = $bb1_p1_2_q3 - $bb1_p1_2_q1;
$bb1_p1_2_outlierInf = $bb1_p1_2_q1 - (1.5 * $bb1_p1_2_iqr);
$bb1_p1_2_outlierSup = $bb1_p1_2_q3 + (1.5 * $bb1_p1_2_iqr);


$bb1_p1_3_q1 = getPercentile($array_bb1_p1_3, 25);
$bb1_p1_3_q3 = getPercentile($array_bb1_p1_3, 75);
$bb1_p1_3_iqr = $bb1_p1_3_q3 - $bb1_p1_3_q1;
$bb1_p1_3_outlierInf = $bb1_p1_3_q1 - (1.5 * $bb1_p1_3_iqr);
$bb1_p1_3_outlierSup = $bb1_p1_3_q3 + (1.5 * $bb1_p1_3_iqr);


$bb1_p2_1_q1 = getPercentile($array_bb1_p2_1, 25);
$bb1_p2_1_q3 = getPercentile($array_bb1_p2_1, 75);
$bb1_p2_1_iqr = $bb1_p2_1_q3 - $bb1_p2_1_q1;
$bb1_p2_1_outlierInf = $bb1_p2_1_q1 - (1.5 * $bb1_p2_1_iqr);
$bb1_p2_1_outlierSup = $bb1_p2_1_q3 + (1.5 * $bb1_p2_1_iqr);

$bb1_p2_2_q1 = getPercentile($array_bb1_p2_2, 25);
$bb1_p2_2_q3 = getPercentile($array_bb1_p2_2, 75);
$bb1_p2_2_iqr = $bb1_p2_2_q3 - $bb1_p2_2_q1;
$bb1_p2_2_outlierInf = $bb1_p2_2_q1 - (1.5 * $bb1_p2_2_iqr);
$bb1_p2_2_outlierSup = $bb1_p2_2_q3 + (1.5 * $bb1_p2_2_iqr);

$bb1_p2_3_q1 = getPercentile($array_bb1_p2_3, 25);
$bb1_p2_3_q3 = getPercentile($array_bb1_p2_3, 75);
$bb1_p2_3_iqr = $bb1_p2_3_q3 - $bb1_p2_3_q1;
$bb1_p2_3_outlierInf = $bb1_p2_3_q1 - (1.5 * $bb1_p2_3_iqr);
$bb1_p2_3_outlierSup = $bb1_p2_3_q3 + (1.5 * $bb1_p2_3_iqr);


$bb1_p5_1_q1 = getPercentile($array_bb1_p5_1, 25);
$bb1_p5_1_q3 = getPercentile($array_bb1_p5_1, 75);
$bb1_p5_1_iqr = $bb1_p5_1_q3 - $bb1_p5_1_q1;
$bb1_p5_1_outlierInf = $bb1_p5_1_q1 - (1.5 * $bb1_p5_1_iqr);
$bb1_p5_1_outlierSup = $bb1_p5_1_q3 + (1.5 * $bb1_p5_1_iqr);

$bb1_p7_1_q1 = getPercentile($array_bb1_p7_1, 25);
$bb1_p7_1_q3 = getPercentile($array_bb1_p7_1, 75);
$bb1_p7_1_iqr = $bb1_p7_1_q3 - $bb1_p7_1_q1;
$bb1_p7_1_outlierInf = $bb1_p7_1_q1 - (1.5 * $bb1_p7_1_iqr);
$bb1_p7_1_outlierSup = $bb1_p7_1_q3 + (1.5 * $bb1_p7_1_iqr);

$bb1_p9_1_q1 = getPercentile($array_bb1_p9_1, 25);
$bb1_p9_1_q3 = getPercentile($array_bb1_p9_1, 75);
$bb1_p9_1_iqr = $bb1_p9_1_q3 - $bb1_p9_1_q1;
$bb1_p9_1_outlierInf = $bb1_p9_1_q1 - (1.5 * $bb1_p9_1_iqr);
$bb1_p9_1_outlierSup = $bb1_p9_1_q3 + (1.5 * $bb1_p9_1_iqr);

$bb1_p10_1_q1 = getPercentile($array_bb1_p10_1, 25);
$bb1_p10_1_q3 = getPercentile($array_bb1_p10_1, 75);
$bb1_p10_1_iqr = $bb1_p10_1_q3 - $bb1_p10_1_q1;
$bb1_p10_1_outlierInf = $bb1_p10_1_q1 - (1.5 * $bb1_p10_1_iqr);
$bb1_p10_1_outlierSup = $bb1_p10_1_q3 + (1.5 * $bb1_p10_1_iqr);

$bb2_p2_1_q1 = getPercentile($array_bb2_p2_1, 25);
$bb2_p2_1_q3 = getPercentile($array_bb2_p2_1, 75);
$bb2_p2_1_iqr = $bb2_p2_1_q3 - $bb2_p2_1_q1;
$bb2_p2_1_outlierInf = $bb2_p2_1_q1 - (1.5 * $bb2_p2_1_iqr);
$bb2_p2_1_outlierSup = $bb2_p2_1_q3 + (1.5 * $bb2_p2_1_iqr);

$bb2_p4_1_q1 = getPercentile($array_bb2_p4_1, 25);
$bb2_p4_1_q3 = getPercentile($array_bb2_p4_1, 75);
$bb2_p4_1_iqr = $bb2_p4_1_q3 - $bb2_p4_1_q1;
$bb2_p4_1_outlierInf = $bb2_p4_1_q1 - (1.5 * $bb2_p4_1_iqr);
$bb2_p4_1_outlierSup = $bb2_p4_1_q3 + (1.5 * $bb2_p4_1_iqr);

$bb2_p5_1_q1 = getPercentile($array_bb2_p5_1, 25);
$bb2_p5_1_q3 = getPercentile($array_bb2_p5_1, 75);
$bb2_p5_1_iqr = $bb2_p5_1_q3 - $bb2_p5_1_q1;
$bb2_p5_1_outlierInf = $bb2_p5_1_q1 - (1.5 * $bb2_p5_1_iqr);
$bb2_p5_1_outlierSup = $bb2_p5_1_q3 + (1.5 * $bb2_p5_1_iqr);

/*$bb2_p5_2_q1 = getPercentile($array_bb2_p5_2, 25);
$bb2_p5_2_q3 = getPercentile($array_bb2_p5_2, 75);
$bb2_p5_2_iqr = $bb2_p5_2_q3 - $bb2_p5_2_q1;
$bb2_p5_2_outlierInf = $bb2_p5_2_q1 - (1.5 * $bb2_p5_2_iqr);
$bb2_p5_2_outlierSup = $bb2_p5_2_q3 + (1.5 * $bb2_p5_2_iqr);

$bb2_p5_3_q1 = getPercentile($array_bb2_p5_3, 25);
$bb2_p5_3_q3 = getPercentile($array_bb2_p5_3, 75);
$bb2_p5_3_iqr = $bb2_p5_3_q3 - $bb2_p5_3_q1;
$bb2_p5_3_outlierInf = $bb2_p5_3_q1 - (1.5 * $bb2_p5_3_iqr);
$bb2_p5_3_outlierSup = $bb2_p5_3_q3 + (1.5 * $bb2_p5_3_iqr);

$bb2_p5_4_q1 = getPercentile($array_bb2_p5_4, 25);
$bb2_p5_4_q3 = getPercentile($array_bb2_p5_4, 75);
$bb2_p5_4_iqr = $bb2_p5_4_q3 - $bb2_p5_4_q1;
$bb2_p5_4_outlierInf = $bb2_p5_4_q1 - (1.5 * $bb2_p5_4_iqr);
$bb2_p5_4_outlierSup = $bb2_p5_4_q3 + (1.5 * $bb2_p5_4_iqr);*/

$bb2_p6_1_q1 = getPercentile($array_bb2_p6_1, 25);
$bb2_p6_1_q3 = getPercentile($array_bb2_p6_1, 75);
$bb2_p6_1_iqr = $bb2_p6_1_q3 - $bb2_p6_1_q1;
$bb2_p6_1_outlierInf = $bb2_p6_1_q1 - (1.5 * $bb2_p6_1_iqr);
$bb2_p6_1_outlierSup = $bb2_p6_1_q3 + (1.5 * $bb2_p6_1_iqr);

$bb2_p8_1_q1 = getPercentile($array_bb2_p8_1, 25);
$bb2_p8_1_q3 = getPercentile($array_bb2_p8_1, 75);
$bb2_p8_1_iqr = $bb2_p8_1_q3 - $bb2_p8_1_q1;
$bb2_p8_1_outlierInf = $bb2_p8_1_q1 - (1.5 * $bb2_p8_1_iqr);
$bb2_p8_1_outlierSup = $bb2_p8_1_q3 + (1.5 * $bb2_p8_1_iqr);

if ( $bb2_p8_1_outlierInf == $bb2_p8_1_outlierSup) $bb2_p8_1_outlierInf = $bb2_p8_1_outlierInf-1; 


$bb2_p8_2_q1 = getPercentile($array_bb2_p8_2, 25);
$bb2_p8_2_q3 = getPercentile($array_bb2_p8_2, 75);
$bb2_p8_2_iqr = $bb2_p8_2_q3 - $bb2_p8_2_q1;
$bb2_p8_2_outlierInf = $bb2_p8_2_q1 - (1.5 * $bb2_p8_2_iqr);
$bb2_p8_2_outlierSup = $bb2_p8_2_q3 + (1.5 * $bb2_p8_2_iqr);

if ( $bb2_p8_2_outlierInf == $bb2_p8_2_outlierSup) $bb2_p8_2_outlierInf = $bb2_p8_2_outlierInf-1; 

$bb2_p8_3_q1 = getPercentile($array_bb2_p8_3, 25);
$bb2_p8_3_q3 = getPercentile($array_bb2_p8_3, 75);
$bb2_p8_3_iqr = $bb2_p8_3_q3 - $bb2_p8_3_q1;
$bb2_p8_3_outlierInf = $bb2_p8_3_q1 - (1.5 * $bb2_p8_3_iqr);
$bb2_p8_3_outlierSup = $bb2_p8_3_q3 + (1.5 * $bb2_p8_3_iqr);

if ( $bb2_p8_3_outlierInf == $bb2_p8_3_outlierSup) $bb2_p8_3_outlierInf = $bb2_p8_3_outlierInf-1; 

$bb2_p8_4_q1 = getPercentile($array_bb2_p8_4, 25);
$bb2_p8_4_q3 = getPercentile($array_bb2_p8_4, 75);
$bb2_p8_4_iqr = $bb2_p8_4_q3 - $bb2_p8_4_q1;
$bb2_p8_4_outlierInf = $bb2_p8_4_q1 - (1.5 * $bb2_p8_4_iqr);
$bb2_p8_4_outlierSup = $bb2_p8_4_q3 + (1.5 * $bb2_p8_4_iqr);

if ( $bb2_p8_4_outlierInf == $bb2_p8_4_outlierSup) $bb2_p8_4_outlierInf = $bb2_p8_4_outlierInf-1; 

$bb2_p10_1_q1 = getPercentile($array_bb2_p10_1, 25);
$bb2_p10_1_q3 = getPercentile($array_bb2_p10_1, 75);
$bb2_p10_1_iqr = $bb2_p10_1_q3 - $bb2_p10_1_q1;
$bb2_p10_1_outlierInf = $bb2_p10_1_q1 - (1.5 * $bb2_p10_1_iqr);
$bb2_p10_1_outlierSup = $bb2_p10_1_q3 + (1.5 * $bb2_p10_1_iqr);

$bb2_p10_1_q1 = getPercentile($array_bb2_p10_1, 25);
$bb2_p10_1_q3 = getPercentile($array_bb2_p10_1, 75);
$bb2_p10_1_iqr = $bb2_p10_1_q3 - $bb2_p10_1_q1;
$bb2_p10_1_outlierInf = $bb2_p10_1_q1 - (1.5 * $bb2_p10_1_iqr);
$bb2_p10_1_outlierSup = $bb2_p10_1_q3 + (1.5 * $bb2_p10_1_iqr);

$bb2_p10_2_q1 = getPercentile($array_bb2_p10_2, 25);
$bb2_p10_2_q3 = getPercentile($array_bb2_p10_2, 75);
$bb2_p10_2_iqr = $bb2_p10_2_q3 - $bb2_p10_2_q1;
$bb2_p10_2_outlierInf = $bb2_p10_2_q1 - (1.5 * $bb2_p10_2_iqr);
$bb2_p10_2_outlierSup = $bb2_p10_2_q3 + (1.5 * $bb2_p10_2_iqr);

$bb2_p10_1_q1 = getPercentile($array_bb2_p10_1, 25);
$bb2_p10_1_q3 = getPercentile($array_bb2_p10_1, 75);
$bb2_p10_1_iqr = $bb2_p10_1_q3 - $bb2_p10_1_q1;
$bb2_p10_1_outlierInf = $bb2_p10_1_q1 - (1.5 * $bb2_p10_1_iqr);
$bb2_p10_1_outlierSup = $bb2_p10_1_q3 + (1.5 * $bb2_p10_1_iqr);

$bb2_p10_3_q1 = getPercentile($array_bb2_p10_3, 25);
$bb2_p10_3_q3 = getPercentile($array_bb2_p10_3, 75);
$bb2_p10_3_iqr = $bb2_p10_3_q3 - $bb2_p10_3_q1;
$bb2_p10_3_outlierInf = $bb2_p10_3_q1 - (1.5 * $bb2_p10_3_iqr);
$bb2_p10_3_outlierSup = $bb2_p10_3_q3 + (1.5 * $bb2_p10_3_iqr);

$bb2_p10_4_q1 = getPercentile($array_bb2_p10_4, 25);
$bb2_p10_4_q3 = getPercentile($array_bb2_p10_4, 75);
$bb2_p10_4_iqr = $bb2_p10_4_q3 - $bb2_p10_4_q1;
$bb2_p10_4_outlierInf = $bb2_p10_4_q1 - (1.5 * $bb2_p10_4_iqr);
$bb2_p10_4_outlierSup = $bb2_p10_4_q3 + (1.5 * $bb2_p10_4_iqr);

//echo "Q1 : " . $bb2_p10_4_q1 . " // Q3: " . $bb2_p10_4_q3 . " // OI: "  .$bb2_p10_4_outlierInf . " // OS: " . $bb2_p10_4_outlierSup . "<br/>";

$bb2_p10_5_q1 = getPercentile($array_bb2_p10_5, 25);
$bb2_p10_5_q3 = getPercentile($array_bb2_p10_5, 75);
$bb2_p10_5_iqr = $bb2_p10_5_q3 - $bb2_p10_5_q1;
$bb2_p10_5_outlierInf = $bb2_p10_5_q1 - (1.5 * $bb2_p10_5_iqr);
$bb2_p10_5_outlierSup = $bb2_p10_5_q3 + (1.5 * $bb2_p10_5_iqr);


$bb2_p10_6_q1 = getPercentile($array_bb2_p10_6, 25);
$bb2_p10_6_q3 = getPercentile($array_bb2_p10_6, 75);
$bb2_p10_6_iqr = $bb2_p10_6_q3 - $bb2_p10_6_q1;
$bb2_p10_6_outlierInf = $bb2_p10_6_q1 - (1.5 * $bb2_p10_6_iqr);
$bb2_p10_6_outlierSup = $bb2_p10_6_q3 + (1.5 * $bb2_p10_6_iqr);


$bb2_p10_res_q1 = getPercentile($array_bb2_p10_res, 25);
$bb2_p10_res_q3 = getPercentile($array_bb2_p10_res, 75);
$bb2_p10_res_iqr = $bb2_p10_res_q3 - $bb2_p10_res_q1;
$bb2_p10_res_outlierInf = $bb2_p10_res_q1 - (1.5 * $bb2_p10_res_iqr);
$bb2_p10_res_outlierSup = $bb2_p10_res_q3 + (1.5 * $bb2_p10_res_iqr);


$bb2_p10_res2_q1 = getPercentile($array_bb2_p10_res2, 25);
$bb2_p10_res2_q3 = getPercentile($array_bb2_p10_res2, 75);
$bb2_p10_res2_iqr = $bb2_p10_res2_q3 - $bb2_p10_res2_q1;
$bb2_p10_res2_outlierInf = $bb2_p10_res2_q1 - (1.5 * $bb2_p10_res2_iqr);
$bb2_p10_res2_outlierSup = $bb2_p10_res2_q3 + (1.5 * $bb2_p10_res2_iqr);

//echo "Q1 : " . $bb2_p10_5_q1 . " // Q3: " . $bb2_p10_5_q3 . " // OI: "  .$bb2_p10_5_outlierInf . " // OS: " . $bb2_p10_5_outlierSup . "<br/>";

$bb2_p11_1_q1 = getPercentile($array_bb2_p11_1, 25);
$bb2_p11_1_q3 = getPercentile($array_bb2_p11_1, 75);
$bb2_p11_1_iqr = $bb2_p11_1_q3 - $bb2_p11_1_q1;
$bb2_p11_1_outlierInf = $bb2_p11_1_q1 - (1.5 * $bb2_p11_1_iqr);
$bb2_p11_1_outlierSup = $bb2_p11_1_q3 + (1.5 * $bb2_p11_1_iqr);

$bb3_p1_1_q1 = getPercentile($array_bb3_p1_1, 25);
$bb3_p1_1_q3 = getPercentile($array_bb3_p1_1, 75);
$bb3_p1_1_iqr = $bb3_p1_1_q3 - $bb3_p1_1_q1;
$bb3_p1_1_outlierInf = $bb3_p1_1_q1 - (1.5 * $bb3_p1_1_iqr);
$bb3_p1_1_outlierSup = $bb3_p1_1_q3 + (1.5 * $bb3_p1_1_iqr);

$bb3_p2_1_q1 = getPercentile($array_bb3_p2_1, 25);
$bb3_p2_1_q3 = getPercentile($array_bb3_p2_1, 75);
$bb3_p2_1_iqr = $bb3_p2_1_q3 - $bb3_p2_1_q1;
$bb3_p2_1_outlierInf = $bb3_p2_1_q1 - (1.5 * $bb3_p2_1_iqr);
$bb3_p2_1_outlierSup = $bb3_p2_1_q3 + (1.5 * $bb3_p2_1_iqr);

$bb3_p2_2_q1 = getPercentile($array_bb3_p2_2, 25);
$bb3_p2_2_q3 = getPercentile($array_bb3_p2_2, 75);
$bb3_p2_2_iqr = $bb3_p2_2_q3 - $bb3_p2_2_q1;
$bb3_p2_2_outlierInf = $bb3_p2_2_q1 - (1.5 * $bb3_p2_2_iqr);
$bb3_p2_2_outlierSup = $bb3_p2_2_q3 + (1.5 * $bb3_p2_2_iqr);

$bb3_p2_3_q1 = getPercentile($array_bb3_p2_3, 25);
$bb3_p2_3_q3 = getPercentile($array_bb3_p2_3, 75);
$bb3_p2_3_iqr = $bb3_p2_3_q3 - $bb3_p2_3_q1;
$bb3_p2_3_outlierInf = $bb3_p2_3_q1 - (1.5 * $bb3_p2_3_iqr);
$bb3_p2_3_outlierSup = $bb3_p2_3_q3 + (1.5 * $bb3_p2_3_iqr);

$bb3_p2_4_q1 = getPercentile($array_bb3_p2_4, 25);
$bb3_p2_4_q3 = getPercentile($array_bb3_p2_4, 75);
$bb3_p2_4_iqr = $bb3_p2_4_q3 - $bb3_p2_4_q1;
$bb3_p2_4_outlierInf = $bb3_p2_4_q1 - (1.5 * $bb3_p2_4_iqr);
$bb3_p2_4_outlierSup = $bb3_p2_4_q3 + (1.5 * $bb3_p2_4_iqr);

$bb3_p4_1_q1 = getPercentile($array_bb3_p4_1, 25);
$bb3_p4_1_q3 = getPercentile($array_bb3_p4_1, 75);
$bb3_p4_1_iqr = $bb3_p4_1_q3 - $bb3_p4_1_q1;
$bb3_p4_1_outlierInf = $bb3_p4_1_q1 - (1.5 * $bb3_p4_1_iqr);
$bb3_p4_1_outlierSup = $bb3_p4_1_q3 + (1.5 * $bb3_p4_1_iqr);

$bb3_p4_2_q1 = getPercentile($array_bb3_p4_2, 25);
$bb3_p4_2_q3 = getPercentile($array_bb3_p4_2, 75);
$bb3_p4_2_iqr = $bb3_p4_2_q3 - $bb3_p4_2_q1;
$bb3_p4_2_outlierInf = $bb3_p4_2_q1 - (1.5 * $bb3_p4_2_iqr);
$bb3_p4_2_outlierSup = $bb3_p4_2_q3 + (1.5 * $bb3_p4_2_iqr);

$bb3_p5_1_q1 = getPercentile($array_bb3_p5_1, 25);
$bb3_p5_1_q3 = getPercentile($array_bb3_p5_1, 75);
$bb3_p5_1_iqr = $bb3_p5_1_q3 - $bb3_p5_1_q1;
$bb3_p5_1_outlierInf = $bb3_p5_1_q1 - (1.5 * $bb3_p5_1_iqr);
$bb3_p5_1_outlierSup = $bb3_p5_1_q3 + (1.5 * $bb3_p5_1_iqr);

$bb3_p7_1_q1 = getPercentile($array_bb3_p7_1, 25);
$bb3_p7_1_q3 = getPercentile($array_bb3_p7_1, 75);
$bb3_p7_1_iqr = $bb3_p7_1_q3 - $bb3_p7_1_q1;
$bb3_p7_1_outlierInf = $bb3_p7_1_q1 - (1.5 * $bb3_p7_1_iqr);
$bb3_p7_1_outlierSup = $bb3_p7_1_q3 + (1.5 * $bb3_p7_1_iqr);

$bb3_p8_1_q1 = getPercentile($array_bb3_p8_1, 25);
$bb3_p8_1_q3 = getPercentile($array_bb3_p8_1, 75);
$bb3_p8_1_iqr = $bb3_p8_1_q3 - $bb3_p8_1_q1;
$bb3_p8_1_outlierInf = $bb3_p8_1_q1 - (1.5 * $bb3_p8_1_iqr);
$bb3_p8_1_outlierSup = $bb3_p8_1_q3 + (1.5 * $bb3_p8_1_iqr);


$bb3_p9_1_q1 = getPercentile($array_bb3_p9_1, 25);
$bb3_p9_1_q3 = getPercentile($array_bb3_p9_1, 75);
$bb3_p9_1_iqr = $bb3_p9_1_q3 - $bb3_p9_1_q1;
$bb3_p9_1_outlierInf = $bb3_p9_1_q1 - (1.5 * $bb3_p9_1_iqr);
$bb3_p9_1_outlierSup = $bb3_p9_1_q3 + (1.5 * $bb3_p9_1_iqr);

$bb3_p11_1_q1 = getPercentile($array_bb3_p11_1, 25);
$bb3_p11_1_q3 = getPercentile($array_bb3_p11_1, 75);
$bb3_p11_1_iqr = $bb3_p11_1_q3 - $bb3_p11_1_q1;
$bb3_p11_1_outlierInf = $bb3_p11_1_q1 - (1.5 * $bb3_p11_1_iqr);
$bb3_p11_1_outlierSup = $bb3_p11_1_q3 + (1.5 * $bb3_p11_1_iqr);

//un cop calculats els límits d'outlier procedim a modificar les variables afectades
$array_i1_a = array(); $array_i1_b = array(); $array_i1_c = array(); 
$array_i2_a = array(); $array_i2_b = array(); $array_i2_c = array(); 
$array_i3 = array();
$array_i4_d = array();
$array_i5 = array();
$array_i6_a = array(); $array_i6_b = array(); $array_i6_c = array();  $array_i6_d = array(); $array_i6_e = array(); $array_i6_f = array(); $array_i6_g = array(); 
$array_i7 = array();
$array_i8_a = array(); $array_i8_f = array(); 
$array_i9 = array(); 
$array_i10 = array(); 
$array_i11 = array(); 
$array_i12 = array(); 
$array_i13 = array(); 
$array_i14 = array(); 
$array_i15_a = array(); 
$array_i15_c = array(); 
$array_i16_1 = array(); 
$array_i16_2 = array(); 
$array_i17_e = array(); 
$array_i17_f = array(); 

$array_i18 = array(); //Pregunta bb2_p12_1 [Energía]

$array_i19_a = array();  
$array_i19_b = array();  
$array_i19_c = array();  
$array_i19_d = array();  
$array_i20_a = array();  
$array_i20_b = array();  
$array_i20_c = array();  
$array_i20_d = array();  
$array_i21_a = array(); $array_i21_b = array(); $array_i21_c = array(); $array_i21_d = array(); $array_i21_e = array(); $array_i21_f = array();   $array_i21_res = array(); $array_i21_res2 = array();  $array_i21_final = array(); $array_i21_final2 = array();
$array_i22 = array();  
$array_i23 = array();  
$array_i24_a = array(); $array_i24_b = array(); $array_i24_c = array(); $array_i24_d = array(); 
$array_i25 = array();
$array_i26_a = array(); $array_i26_b = array();
$array_i27 = array();  
$array_i28 = array();  
$array_i29 = array();  
$array_i31 = array();  
$array_i32 = array();  
$array_i33 = array();
$array_i34 = array();  


echo "RESULTATS DESPRÉS D'OUTLIERS: <br/><br/>";
for ($k=0; $k<count($info_cadenes); $k++) {
	$id_form = $info_cadenes[$k]["id_form"];
	
	echo "<b>FORMULARI: " . $id_form . "</b><br/>";

	$query_hotels = mysqli_query($mysqli, "SELECT * FROM icirchot_form_base_2023 WHERE tipus = 2 AND id_form = " . $id_form);
	$info_hotels = array();
	if (mysqli_num_rows($query_hotels)>0) {
		while ($row_hotel = mysqli_fetch_assoc($query_hotels)) {
			$info_hotels[] = $row_hotel;
		}
	}
	if (${"bb1_p1_1_f".$id_form}<$bb1_p1_1_outlierInf) ${"bb1_p1_1_f".$id_form} = $bb1_p1_1_outlierInf;
	elseif (${"bb1_p1_1_f".$id_form}>$bb1_p1_1_outlierSup) ${"bb1_p1_1_f".$id_form} = $bb1_p1_1_outlierSup;
	if (${"bb1_p1_2_f".$id_form}<$bb1_p1_2_outlierInf) ${"bb1_p1_2_f".$id_form} = $bb1_p1_2_outlierInf;
	elseif (${"bb1_p1_2_f".$id_form}>$bb1_p1_2_outlierSup) ${"bb1_p1_2_f".$id_form} = $bb1_p1_2_outlierSup;
	if (${"bb1_p1_3_f".$id_form}<$bb1_p1_3_outlierInf) ${"bb1_p1_3_f".$id_form} = $bb1_p1_3_outlierInf;
	elseif (${"bb1_p1_3_f".$id_form}>$bb1_p1_3_outlierSup) ${"bb1_p1_3_f".$id_form} = $bb1_p1_3_outlierSup;
	
	echo "BB1_P1: " . ${"bb1_p1_1_f".$id_form} . " // " . ${"bb1_p1_2_f".$id_form} . " // " . ${"bb1_p1_3_f".$id_form} . "<br/>";
	
	if (${"bb1_p2_1_f".$id_form}<$bb1_p2_1_outlierInf) ${"bb1_p2_1_f".$id_form} = $bb1_p2_1_outlierInf;
	elseif (${"bb1_p2_1_f".$id_form}>$bb1_p2_1_outlierSup) ${"bb1_p2_1_f".$id_form} = $bb1_p2_1_outlierSup;
	if (${"bb1_p2_2_f".$id_form}<$bb1_p2_2_outlierInf) ${"bb1_p2_2_f".$id_form} = $bb1_p2_2_outlierInf;
	elseif (${"bb1_p2_2_f".$id_form}>$bb1_p2_2_outlierSup) ${"bb1_p2_2_f".$id_form} = $bb1_p2_2_outlierSup;
	if (${"bb1_p2_3_f".$id_form}<$bb1_p2_3_outlierInf) ${"bb1_p2_3_f".$id_form} = $bb1_p2_3_outlierInf;
	elseif (${"bb1_p2_3_f".$id_form}>$bb1_p2_3_outlierSup) ${"bb1_p2_3_f".$id_form} = $bb1_p2_3_outlierSup;
	
	echo "BB1_P2: " . ${"bb1_p2_1_f".$id_form} . " // " . ${"bb1_p2_2_f".$id_form} . " // " . ${"bb1_p2_3_f".$id_form} . "<br/>";
	
	if (${"bb1_p5_1_f".$id_form}<$bb1_p5_1_outlierInf) ${"bb1_p5_1_f".$id_form} = $bb1_p5_1_outlierInf;
	elseif (${"bb1_p5_1_f".$id_form}>$bb1_p5_1_outlierSup) ${"bb1_p5_1_f".$id_form} = $bb1_p5_1_outlierSup;
	
	echo "BB1_P5: " . ${"bb1_p5_1_f".$id_form} . "<br/>";
	
	if (${"bb1_p7_1_f".$id_form}<$bb1_p7_1_outlierInf) ${"bb1_p7_1_f".$id_form} = $bb1_p7_1_outlierInf;
	elseif (${"bb1_p7_1_f".$id_form}>$bb1_p7_1_outlierSup) ${"bb1_p7_1_f".$id_form} = $bb1_p7_1_outlierSup;
	
	echo "BB1_P7: " . ${"bb1_p7_1_f".$id_form} . "<br/>";
	
	if (${"bb1_p9_1_f".$id_form}<$bb1_p9_1_outlierInf) ${"bb1_p9_1_f".$id_form} = $bb1_p9_1_outlierInf;
	elseif (${"bb1_p9_1_f".$id_form}>$bb1_p9_1_outlierSup) ${"bb1_p9_1_f".$id_form} = $bb1_p9_1_outlierSup;
	
	echo "BB1_P9: " . ${"bb1_p9_1_f".$id_form} . "<br/>";
	
	if (${"bb1_p10_1_f".$id_form}<$bb1_p10_1_outlierInf) ${"bb1_p10_1_f".$id_form} = $bb1_p10_1_outlierInf;
	elseif (${"bb1_p10_1_f".$id_form}>$bb1_p10_1_outlierSup) ${"bb1_p10_1_f".$id_form} = $bb1_p10_1_outlierSup;
	
	echo "BB1_P10: " . ${"bb1_p10_1_f".$id_form} . "<br/>";
	
	/*if (${"bb2_p2_1_f".$id_form}<$bb2_p2_1_outlierInf) ${"bb2_p2_1_f".$id_form} = $bb2_p2_1_outlierInf;
	elseif (${"bb2_p2_1_f".$id_form}>$bb2_p2_1_outlierSup) ${"bb2_p2_1_f".$id_form} = $bb2_p2_1_outlierSup;*/
	
	echo "BB2_P2: " . ${"bb2_p2_1_f".$id_form} . "<br/>";
	
	if (${"bb2_p4_1_f".$id_form}<$bb2_p4_1_outlierInf) ${"bb2_p4_1_f".$id_form} = $bb2_p4_1_outlierInf;
	elseif (${"bb2_p4_1_f".$id_form}>$bb2_p4_1_outlierSup) ${"bb2_p4_1_f".$id_form} = $bb2_p4_1_outlierSup;
	
	echo "BB2_P4: " . ${"bb2_p4_1_f".$id_form} . "<br/>";
	
	if (${"bb2_p5_1_f".$id_form}<$bb2_p5_1_outlierInf) ${"bb2_p5_1_f".$id_form} = $bb2_p5_1_outlierInf;
	elseif (${"bb2_p5_1_f".$id_form}>$bb2_p5_1_outlierSup) ${"bb2_p5_1_f".$id_form} = $bb2_p5_1_outlierSup;
	/*if (${"bb2_p5_2_f".$id_form}<$bb2_p5_2_outlierInf) ${"bb2_p5_2_f".$id_form} = $bb2_p5_2_outlierInf;
	elseif (${"bb2_p5_2_f".$id_form}>$bb2_p5_2_outlierSup) ${"bb2_p5_2_f".$id_form} = $bb2_p5_2_outlierSup;
	if (${"bb2_p5_3_f".$id_form}<$bb2_p5_3_outlierInf) ${"bb2_p5_3_f".$id_form} = $bb2_p5_3_outlierInf;
	elseif (${"bb2_p5_3_f".$id_form}>$bb2_p5_3_outlierSup) ${"bb2_p5_3_f".$id_form} = $bb2_p5_3_outlierSup;
	if (${"bb2_p5_4_f".$id_form}<$bb2_p5_4_outlierInf) ${"bb2_p5_4_f".$id_form} = $bb2_p5_4_outlierInf;
	elseif (${"bb2_p5_4_f".$id_form}>$bb2_p5_4_outlierSup) ${"bb2_p5_4_f".$id_form} = $bb2_p5_4_outlierSup;*/
	
	echo "BB2_P5: " . ${"bb2_p5_1_f".$id_form} . "<br/>";

	if (${"bb2_p8_1_f".$id_form}<$bb2_p8_1_outlierInf) ${"bb2_p8_1_f".$id_form} = $bb2_p8_1_outlierInf;
	elseif (${"bb2_p8_1_f".$id_form}>$bb2_p8_1_outlierSup) ${"bb2_p8_1_f".$id_form} = $bb2_p8_1_outlierSup;
	if (${"bb2_p8_2_f".$id_form}<$bb2_p8_2_outlierInf) ${"bb2_p8_2_f".$id_form} = $bb2_p8_2_outlierInf;
	elseif (${"bb2_p8_2_f".$id_form}>$bb2_p8_2_outlierSup) ${"bb2_p8_2_f".$id_form} = $bb2_p8_2_outlierSup;
	if (${"bb2_p8_3_f".$id_form}<$bb2_p8_3_outlierInf) ${"bb2_p8_3_f".$id_form} = $bb2_p8_3_outlierInf;
	elseif (${"bb2_p8_3_f".$id_form}>$bb2_p8_3_outlierSup) ${"bb2_p8_3_f".$id_form} = $bb2_p8_3_outlierSup;
	if (${"bb2_p8_4_f".$id_form}<$bb2_p8_4_outlierInf) ${"bb2_p8_4_f".$id_form} = $bb2_p8_4_outlierInf;
	elseif (${"bb2_p8_4_f".$id_form}>$bb2_p8_4_outlierSup) ${"bb2_p8_4_f".$id_form} = $bb2_p8_4_outlierSup;
	
	echo "BB2_P8: " . ${"bb2_p8_1_f".$id_form} . " // " . ${"bb2_p8_2_f".$id_form} . " // " . ${"bb2_p8_3_f".$id_form} . " // " . ${"bb2_p8_4_f".$id_form} . "<br/>";
	
	if (${"bb3_p1_res_f".$id_form}<$bb3_p1_1_outlierInf) ${"bb3_p1_res_f".$id_form} = $bb3_p1_1_outlierInf;
	elseif (${"bb3_p1_res_f".$id_form}>$bb3_p1_1_outlierSup) ${"bb3_p1_res_f".$id_form} = $bb3_p1_1_outlierSup;
	
	echo "BB3_P1: " . ${"bb3_p1_res_f".$id_form} . "<br/>";
	
	if (${"bb3_p2_1_f".$id_form}<$bb3_p2_1_outlierInf) ${"bb3_p2_1_f".$id_form} = $bb3_p2_1_outlierInf;
	elseif (${"bb3_p2_1_f".$id_form}>$bb3_p2_1_outlierSup) ${"bb3_p2_1_f".$id_form} = $bb3_p2_1_outlierSup;
	if (${"bb3_p2_2_f".$id_form}<$bb3_p2_2_outlierInf) ${"bb3_p2_2_f".$id_form} = $bb3_p2_2_outlierInf;
	elseif (${"bb3_p2_2_f".$id_form}>$bb3_p2_2_outlierSup) ${"bb3_p2_2_f".$id_form} = $bb3_p2_2_outlierSup;
	if (${"bb3_p2_3_f".$id_form}<$bb3_p2_3_outlierInf) ${"bb3_p2_3_f".$id_form} = $bb3_p2_3_outlierInf;
	elseif (${"bb3_p2_3_f".$id_form}>$bb3_p2_3_outlierSup) ${"bb3_p2_3_f".$id_form} = $bb3_p2_3_outlierSup;
	if (${"bb3_p2_4_f".$id_form}<$bb3_p2_4_outlierInf) ${"bb3_p2_4_f".$id_form} = $bb3_p2_4_outlierInf;
	elseif (${"bb3_p2_4_f".$id_form}>$bb3_p2_4_outlierSup) ${"bb3_p2_4_f".$id_form} = $bb3_p2_4_outlierSup;
	
	echo "BB3_P2: " . ${"bb3_p2_1_f".$id_form} . " // " . ${"bb3_p2_2_f".$id_form} . " // " . ${"bb3_p2_3_f".$id_form} . " // " . ${"bb3_p2_4_f".$id_form} . "<br/>";
	
	if (${"bb3_p4_1_f".$id_form}<$bb3_p4_1_outlierInf) ${"bb3_p4_1_f".$id_form} = $bb3_p4_1_outlierInf;
	elseif (${"bb3_p4_1_f".$id_form}>$bb3_p4_1_outlierSup) ${"bb3_p4_1_f".$id_form} = $bb3_p4_1_outlierSup;
	if (${"bb3_p4_2_f".$id_form}<$bb3_p4_2_outlierInf) ${"bb3_p4_2_f".$id_form} = $bb3_p4_2_outlierInf;
	elseif (${"bb3_p4_2_f".$id_form}>$bb3_p4_2_outlierSup) ${"bb3_p4_2_f".$id_form} = $bb3_p4_2_outlierSup;
	
	echo "BB3_P4: " . ${"bb3_p4_1_f".$id_form} . " // " . ${"bb3_p4_2_f".$id_form} . "<br/>";
	
	if (${"bb3_p5_1_f".$id_form}<$bb3_p5_1_outlierInf) ${"bb3_p5_1_f".$id_form} = $bb3_p5_1_outlierInf;
	elseif (${"bb3_p5_1_f".$id_form}>$bb3_p5_1_outlierSup) ${"bb3_p5_1_f".$id_form} = $bb3_p5_1_outlierSup;
	
	echo "BB3_P5: " . ${"bb3_p5_1_f".$id_form} . "<br/>";
	
	if (${"bb3_p7_res_f".$id_form}<$bb3_p7_1_outlierInf) ${"bb3_p7_res_f".$id_form} = $bb3_p7_1_outlierInf;
	elseif (${"bb3_p7_res_f".$id_form}>$bb3_p7_1_outlierSup) ${"bb3_p7_res_f".$id_form} = $bb3_p7_1_outlierSup;
	
	echo "BB3_P7: " . ${"bb3_p7_res_f".$id_form} . "<br/>";
	
	if (${"bb3_p8_res_f".$id_form}<$bb3_p8_1_outlierInf) ${"bb3_p8_res_f".$id_form} = $bb3_p8_1_outlierInf;
	elseif (${"bb3_p8_res_f".$id_form}>$bb3_p8_1_outlierSup) ${"bb3_p8_res_f".$id_form} = $bb3_p8_1_outlierSup;
	
	echo "BB3_P8: " . ${"bb3_p8_res_f".$id_form} . "<br/>";
	
	if (${"bb3_p9_res_f".$id_form}<$bb3_p9_1_outlierInf) ${"bb3_p9_res_f".$id_form} = $bb3_p9_1_outlierInf;
	elseif (${"bb3_p9_res_f".$id_form}>$bb3_p9_1_outlierSup) ${"bb3_p9_res_f".$id_form} = $bb3_p9_1_outlierSup;
	
	echo "BB3_P9: " . ${"bb3_p9_res_f".$id_form} . "<br/>";
	
	if (${"bb3_p11_1_f".$id_form}<$bb3_p11_1_outlierInf) ${"bb3_p11_1_f".$id_form} = $bb3_p11_1_outlierInf;
	elseif (${"bb3_p11_1_f".$id_form}>$bb3_p11_1_outlierSup) ${"bb3_p11_1_f".$id_form} = $bb3_p11_1_outlierSup;
	
	echo "BB3_P11: " . ${"bb3_p11_1_f".$id_form} . "<br/>";
	
	
	/*** FICAM VARIABLES A ARRAY PER DESPRÉS APLICAR ESTANDARITZACIÓ ***/
	array_push($array_i1_a,${"bb1_p1_1_f".$id_form});
	array_push($array_i1_b,${"bb1_p1_2_f".$id_form});
	array_push($array_i1_c,${"bb1_p1_3_f".$id_form});
	
	array_push($array_i2_a,${"bb1_p2_1_f".$id_form});
	array_push($array_i2_b,${"bb1_p2_2_f".$id_form});
	array_push($array_i2_c,${"bb1_p2_3_f".$id_form});
	
	array_push($array_i3,${"bb1_p3_res_f".$id_form});
	
	array_push($array_i4_d,${"bb1_p4_4_f".$id_form});
	
	array_push($array_i5,${"bb1_p5_1_f".$id_form});
	
	array_push($array_i6_a,${"bb1_p6_1_f".$id_form});
	array_push($array_i6_b,${"bb1_p6_2_f".$id_form});
	array_push($array_i6_c,${"bb1_p6_3_f".$id_form});
	array_push($array_i6_d,${"bb1_p6_4_f".$id_form});
	array_push($array_i6_e,${"bb1_p6_5_f".$id_form});
	array_push($array_i6_f,${"bb1_p6_6_f".$id_form});
	array_push($array_i6_g,${"bb1_p6_7_f".$id_form});
	
	array_push($array_i7,${"bb1_p7_1_f".$id_form});
	
	array_push($array_i8_a,${"bb1_p8_1_f".$id_form});
	array_push($array_i8_f,${"bb1_p8_6_f".$id_form});
	
	array_push($array_i9,${"bb1_p9_1_f".$id_form});
	
	array_push($array_i10,${"bb1_p10_1_f".$id_form});
	
	array_push($array_i12,${"bb2_p2_1_f".$id_form});
	
	array_push($array_i14,${"bb2_p4_1_f".$id_form});
	
	array_push($array_i15_a,${"bb2_p5_1_f".$id_form});
	//array_push($array_i15_c,${"bb2_p5_3_f".$id_form});
	
	array_push($array_i17_e,${"bb2_p7_5_f".$id_form});
	array_push($array_i17_f,${"bb2_p7_6_f".$id_form});

	//array_push($array_i18_f,${"bb2_p12_1_f".$id_form});


	array_push($array_i19_a,${"bb2_p8_1_f".$id_form});
	array_push($array_i19_b,${"bb2_p8_2_f".$id_form});
	array_push($array_i19_c,${"bb2_p8_3_f".$id_form});
	array_push($array_i19_d,${"bb2_p8_4_f".$id_form});
	
	array_push($array_i20_a,${"bb2_p9_1_f".$id_form});
	array_push($array_i20_b,${"bb2_p9_2_f".$id_form});
	array_push($array_i20_c,${"bb2_p9_3_f".$id_form});
	array_push($array_i20_d,${"bb2_p9_4_f".$id_form});
	
	array_push($array_i23,${"bb3_p1_res_f".$id_form});
	
	array_push($array_i24_a,${"bb3_p2_1_f".$id_form});
	array_push($array_i24_b,${"bb3_p2_2_f".$id_form});
	array_push($array_i24_c,${"bb3_p2_3_f".$id_form});
	array_push($array_i24_d,${"bb3_p2_4_f".$id_form});
	
	array_push($array_i25,${"bb3_p3_res_f".$id_form});
	
	array_push($array_i26_a,${"bb3_p4_1_f".$id_form});
	array_push($array_i26_b,${"bb3_p4_2_f".$id_form});
	
	array_push($array_i27,${"bb3_p5_1_f".$id_form});
	
	array_push($array_i28,${"bb3_p6_1_f".$id_form});
	
	array_push($array_i29,${"bb3_p7_res_f".$id_form});
	
	array_push($array_i31,${"bb3_p8_res_f".$id_form});
	
	array_push($array_i32,${"bb3_p9_res_f".$id_form});
	
	array_push($array_i33,${"bb3_p10_res_f".$id_form});
	
	array_push($array_i34,${"bb3_p11_1_f".$id_form});
	
	
	for ($i=0; $i<count($info_hotels); $i++){		
		echo "<b>           Establiment --> " . $info_hotels[$i]["id_establiment"] . "</b><br/>";
		
		if (!empty(${"bb1_p2_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) && ${"bb1_p2_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb1_p2_1_outlierInf) ${"bb1_p2_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb1_p2_1_outlierInf;
		elseif (!empty(${"bb1_p2_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) && ${"bb1_p2_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb1_p2_1_outlierSup) ${"bb1_p2_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb1_p2_1_outlierSup;
		if (!empty(${"bb1_p2_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) && ${"bb1_p2_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb1_p2_2_outlierInf) ${"bb1_p2_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb1_p2_2_outlierInf;
		elseif (!empty(${"bb1_p2_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) && ${"bb1_p2_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb1_p2_2_outlierSup) ${"bb1_p2_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb1_p2_2_outlierSup;
		if (!empty(${"bb1_p2_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) && ${"bb1_p2_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb1_p2_3_outlierInf) ${"bb1_p2_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb1_p2_3_outlierInf;
		elseif (!empty(${"bb1_p2_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) && ${"bb1_p2_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb1_p2_3_outlierSup) ${"bb1_p2_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb1_p2_3_outlierSup;
		
		echo "BB1_P2: " . ${"bb1_p2_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"bb1_p2_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"bb1_p2_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		/*if (!empty(${"bb1_p6_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) && ${"bb1_p6_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb1_p6_1_outlierInf) ${"bb1_p6_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb1_p6_1_outlierInf;
		elseif (!empty(${"bb1_p6_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) && ${"bb1_p6_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb1_p6_1_outlierSup) ${"bb1_p6_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb1_p6_1_outlierSup;
		if (!empty(${"bb1_p6_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) && ${"bb1_p6_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb1_p6_2_outlierInf) ${"bb1_p6_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb1_p6_2_outlierInf;
		elseif (!empty(${"bb1_p6_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) && ${"bb1_p6_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb1_p6_2_outlierSup) ${"bb1_p6_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb1_p6_2_outlierSup;
		if (!empty(${"bb1_p6_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) && ${"bb1_p6_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb1_p6_3_outlierInf) ${"bb1_p6_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb1_p6_3_outlierInf;
		elseif (!empty(${"bb1_p6_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) && ${"bb1_p6_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb1_p6_3_outlierSup) ${"bb1_p6_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb1_p6_3_outlierSup;
		if (!empty(${"bb1_p6_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) && ${"bb1_p6_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb1_p6_4_outlierInf) ${"bb1_p6_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb1_p6_4_outlierInf;
		elseif (!empty(${"bb1_p6_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) && ${"bb1_p6_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb1_p6_4_outlierSup) ${"bb1_p6_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb1_p6_4_outlierSup;
		if (!empty(${"bb1_p6_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) && ${"bb1_p6_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb1_p6_5_outlierInf) ${"bb1_p6_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb1_p6_5_outlierInf;
		elseif (!empty(${"bb1_p6_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) && ${"bb1_p6_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb1_p6_5_outlierSup) ${"bb1_p6_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb1_p6_5_outlierSup;
		if (!empty(${"bb1_p6_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) && ${"bb1_p6_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb1_p6_6_outlierInf) ${"bb1_p6_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb1_p6_6_outlierInf;
		elseif (!empty(${"bb1_p6_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) && ${"bb1_p6_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb1_p6_6_outlierSup) ${"bb1_p6_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb1_p6_6_outlierSup;
		if (!empty(${"bb1_p6_7_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) && ${"bb1_p6_7_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb1_p6_7_outlierInf) ${"bb1_p6_7_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb1_p6_7_outlierInf;
		elseif (!empty(${"bb1_p6_7_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) && ${"bb1_p6_7_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb1_p6_7_outlierSup) ${"bb1_p6_7_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb1_p6_7_outlierSup;
		
		echo "BB1_P6: " . ${"bb1_p6_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"bb1_p6_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"bb1_p6_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"bb1_p6_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"bb1_p6_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"bb1_p6_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"bb1_p6_7_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";*/
		
		/*if (${"bb2_p6_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb2_p6_1_outlierInf) ${"bb2_p6_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb2_p6_1_outlierInf;
		elseif (${"bb2_p6_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb2_p6_1_outlierSup) ${"bb2_p6_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb2_p6_1_outlierSup;*/
		
		echo "BB2_P6: " . ${"bb2_p6_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		
		if (${"bb2_p10_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb2_p10_1_outlierInf) ${"bb2_p10_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb2_p10_1_outlierInf;
		elseif (${"bb2_p10_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb2_p10_1_outlierSup) ${"bb2_p10_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb2_p10_1_outlierSup;
		if (${"bb2_p10_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb2_p10_2_outlierInf) ${"bb2_p10_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb2_p10_2_outlierInf;
		elseif (${"bb2_p10_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb2_p10_2_outlierSup) ${"bb2_p10_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb2_p10_2_outlierSup;
		if (${"bb2_p10_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb2_p10_3_outlierInf) ${"bb2_p10_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb2_p10_3_outlierInf;
		elseif (${"bb2_p10_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb2_p10_3_outlierSup) ${"bb2_p10_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb2_p10_3_outlierSup;
		if (${"bb2_p10_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb2_p10_4_outlierInf) ${"bb2_p10_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb2_p10_4_outlierInf;
		elseif (${"bb2_p10_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb2_p10_4_outlierSup) ${"bb2_p10_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb2_p10_4_outlierSup;
		if (${"bb2_p10_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb2_p10_5_outlierInf) ${"bb2_p10_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb2_p10_5_outlierInf;
		elseif (${"bb2_p10_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb2_p10_5_outlierSup) ${"bb2_p10_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb2_p10_5_outlierSup;
		
		if (${"bb2_p10_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb2_p10_res_outlierInf) ${"bb2_p10_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb2_p10_res_outlierInf;
		elseif (${"bb2_p10_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb2_p10_res_outlierSup) ${"bb2_p10_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb2_p10_res_outlierSup;
		
		
		if (${"bb2_p10_res2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb2_p10_res2_outlierInf) ${"bb2_p10_res2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb2_p10_res2_outlierInf;
		elseif (${"bb2_p10_res2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb2_p10_res2_outlierSup) ${"bb2_p10_res2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb2_p10_res2_outlierSup;
	
		//echo "BB2_P10: " . ${"bb2_p10_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " .  ${"bb2_p10_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"bb2_p10_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"bb2_p10_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"bb2_p10_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		echo "BB2_P10: " . ${"bb2_p10_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		echo "BB2_P10 · 2: " . ${"bb2_p10_res2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		
		
		if (${"bb2_p11_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb2_p11_1_outlierInf) ${"bb2_p11_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb2_p11_1_outlierInf;
		elseif (${"bb2_p11_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb2_p11_1_outlierSup) ${"bb2_p11_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb2_p11_1_outlierSup;
	
		echo "BB2_P11: " . ${"bb2_p11_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

		echo "BB2_P12: " . ${"bb2_p12_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
	
		if (strlen(${"bb3_p2_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]})>0 && ${"bb3_p2_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb3_p2_1_outlierInf) ${"bb3_p2_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb3_p2_1_outlierInf;
		elseif (strlen(${"bb3_p2_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]})>0 && ${"bb3_p2_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb3_p2_1_outlierSup) ${"bb3_p2_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb3_p2_1_outlierSup;
		if (strlen(${"bb3_p2_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]})>0 && ${"bb3_p2_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb3_p2_2_outlierInf) ${"bb3_p2_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb3_p2_2_outlierInf;
		elseif (strlen(${"bb3_p2_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]})>0 && ${"bb3_p2_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb3_p2_2_outlierSup) ${"bb3_p2_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb3_p2_2_outlierSup;
		if (strlen(${"bb3_p2_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]})>0 && ${"bb3_p2_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb3_p2_3_outlierInf) ${"bb3_p2_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb3_p2_3_outlierInf;
		elseif (strlen(${"bb3_p2_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]})>0 && ${"bb3_p2_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb3_p2_3_outlierSup) ${"bb3_p2_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb3_p2_3_outlierSup;
		if (strlen(${"bb3_p2_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]})>0 && ${"bb3_p2_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb3_p2_4_outlierInf) ${"bb3_p2_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb3_p2_4_outlierInf;
		elseif (strlen(${"bb3_p2_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]})>0 && ${"bb3_p2_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb3_p2_4_outlierSup) ${"bb3_p2_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb3_p2_4_outlierSup;
		

		echo "BB3_P2: " . ${"bb3_p2_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"bb3_p2_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"bb3_p2_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"bb3_p2_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		if (${"bb3_p9_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb3_p9_1_outlierInf && strlen(${"bb3_p9_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]})>0) ${"bb3_p9_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb3_p9_1_outlierInf;
		elseif (${"bb3_p9_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb3_p9_1_outlierSup && strlen(${"bb3_p9_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]})>0) ${"bb3_p9_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb3_p9_1_outlierSup;
	
		echo "BB3_P9: " . ${"bb3_p9_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		
	
		//arrays per aplicar estandarització per el criteri MIN-MAX
		array_push($array_i11,${"bb2_p1_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		array_push($array_i13,${"bb2_p3_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
	
		array_push($array_i21_a,${"bb2_p10_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		array_push($array_i21_b,${"bb2_p10_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		array_push($array_i21_c,${"bb2_p10_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		if (${"bb2_p10_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]}!=0) array_push($array_i21_d,${"bb2_p10_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		if (${"bb2_p10_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]}!=0) array_push($array_i21_e,${"bb2_p10_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		array_push($array_i21_f,${"bb2_p10_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]});

		
		array_push($array_i21_res,${"bb2_p10_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		
		array_push($array_i21_res2,${"bb2_p10_res2_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
	
		array_push($array_i16_1,${"bb2_p6_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]});

		array_push($array_i18,${"bb2_p12_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
	
		array_push($array_i22,${"bb2_p11_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
	}
	echo "<br/><br/><br/>";

	
}



echo "RESULTATS DESPRÉS D'ESTANDARITZAR: <br/><br/>";
for ($k=0; $k<count($info_cadenes); $k++) {
	$id_form = $info_cadenes[$k]["id_form"];
	
	/***variables per calcular agregats cadena **/
	${"array_valors_i11_f" . $id_form}= array(); ${"array_valors_i13_f" . $id_form} = array(); ${"array_valors_i16_f" . $id_form} = array(); 
	${"array_valors_i18_f" . $id_form} = array(); 
	${"array_kg_i21_a_f" . $id_form} = array(); ${"array_kg_i21_b_f" . $id_form} = array(); ${"array_kg_i21_c_f" . $id_form} = array(); ${"array_kg_i21_d_f" . $id_form} = array(); ${"array_kg_i21_e_f" . $id_form} = array();  ${"array_kg_i21_res_f" . $id_form} = array();   ${"array_kg_i21_res2_f" . $id_form} = array(); 
	${"array_valors_i22_f" . $id_form} = array();
	
	echo "<b>FORMULARI: " . $id_form . "</b><br/>";

	$query_hotels = mysqli_query($mysqli, "SELECT * FROM icirchot_form_base_2023 WHERE tipus = 2 AND id_form = " . $id_form);
	$info_hotels = array();
	if (mysqli_num_rows($query_hotels)>0) {
		while ($row_hotel = mysqli_fetch_assoc($query_hotels)) {
			$info_hotels[] = $row_hotel;
		}
	}
	
	${"i1_a_f".$id_form} = ((max($array_i1_a) - min($array_i1_a))==0 ? 100 : (${"bb1_p1_1_f".$id_form} - min($array_i1_a)) / (max($array_i1_a) - min($array_i1_a))*100);
	${"i1_b_f".$id_form} = ((max($array_i1_b) - min($array_i1_b))==0 ? 100 : (${"bb1_p1_2_f".$id_form} - min($array_i1_b)) / (max($array_i1_b) - min($array_i1_b))*100);
	${"i1_c_f".$id_form} = ((max($array_i1_c) - min($array_i1_c))==0 ? 100 : (${"bb1_p1_3_f".$id_form} - min($array_i1_c)) / (max($array_i1_c) - min($array_i1_c))*100);
	
	${"i1_a_f".$id_form} = (${"i1_a_f".$id_form}<0 ? 0 : ((${"i1_a_f".$id_form}>100) ? 100 : ${"i1_a_f".$id_form}));
	${"i1_b_f".$id_form} = (${"i1_b_f".$id_form}<0 ? 0 : ((${"i1_b_f".$id_form}>100) ? 100 : ${"i1_b_f".$id_form}));
	${"i1_c_f".$id_form} = (${"i1_a_f".$id_form}<0 ? 0 : ((${"i1_c_f".$id_form}>100) ? 100 : ${"i1_c_f".$id_form}));
	
	echo "I1 · BB1_P1: " . ${"i1_a_f".$id_form} . " // " . ${"i1_b_f".$id_form} . " // " . ${"i1_c_f".$id_form} . "<br/>";
	
	${"i2_a_f".$id_form} = ((max($array_i2_a) - min($array_i2_a))==0 ? 100 : (${"bb1_p2_1_f".$id_form} - min($array_i2_a)) / (max($array_i2_a) - min($array_i2_a))*100);
	${"i2_b_f".$id_form} = ((max($array_i2_b) - min($array_i2_b))==0 ? 100 : (${"bb1_p2_2_f".$id_form} - min($array_i2_b)) / (max($array_i2_b) - min($array_i2_b))*100);
	${"i2_c_f".$id_form} = ((max($array_i2_c) - min($array_i2_c))==0 ? 100 : (${"bb1_p2_3_f".$id_form} - min($array_i2_c)) / (max($array_i2_c) - min($array_i2_c))*100);
	
	${"i2_a_f".$id_form} = (${"i2_a_f".$id_form}<0 ? 0 : ((${"i2_a_f".$id_form}>100) ? 100 : ${"i2_a_f".$id_form}));
	${"i2_b_f".$id_form} = (${"i2_b_f".$id_form}<0 ? 0 : ((${"i2_b_f".$id_form}>100) ? 100 : ${"i2_b_f".$id_form}));
	${"i2_c_f".$id_form} = (${"i2_a_f".$id_form}<0 ? 0 : ((${"i2_c_f".$id_form}>100) ? 100 : ${"i2_c_f".$id_form}));
	
	echo "I2 · BB1_P2: " . ${"i2_a_f".$id_form} . " // " . ${"i2_b_f".$id_form} . " // " . ${"i2_c_f".$id_form} . "<br/>";
	
	${"i3_f".$id_form} = ((max($array_i3) - min($array_i3))==0 ? 100 : (${"bb1_p3_res_f".$id_form} - min($array_i3)) / (max($array_i3) - min($array_i3))*100);
	
	${"i3_f".$id_form} = (${"i3_f".$id_form}<0 ? 0 : ((${"i3_f".$id_form}>100) ? 100 : ${"i3_f".$id_form}));
	
	echo "I3 · BB1_P3: " . ${"i3_f".$id_form} . "<br/>";
	
	${"i4_d_f".$id_form} = ((max($array_i4_d) - min($array_i4_d))==0 ? 100 : (${"bb1_p4_4_f".$id_form} - min($array_i4_d)) / (max($array_i4_d) - min($array_i4_d))*100);
	
	${"i4_d_f".$id_form} = (${"i4_d_f".$id_form}<0 ? 0 : ((${"i4_d_f".$id_form}>100) ? 100 : ${"i4_d_f".$id_form}));
	
	echo "I4 · BB1_P4: " . ${"i4_d_f".$id_form} . "<br/>";
	
	${"i5_f".$id_form} = ((max($array_i5) - min($array_i5))==0 ? 100 : (${"bb1_p5_1_f".$id_form} - min($array_i5)) / (max($array_i5) - min($array_i5))*100);
	
	${"i5_f".$id_form} = (${"i5_f".$id_form}<0 ? 0 : ((${"i5_f".$id_form}>100) ? 100 : ${"i5_f".$id_form}));
	
	
	echo "I5 · BB1_P5: " . ${"i5_f".$id_form} . "<br/>";

	
	${"i6_a_f".$id_form} = ((max($array_i6_a) - min($array_i6_a)) == 0 ? 100 : (${"bb1_p6_1_f".$id_form} - min($array_i6_a)) / (max($array_i6_a) - min($array_i6_a))*100);
	${"i6_b_f".$id_form} = ((max($array_i6_b) - min($array_i6_b)) == 0 ? 100 : (${"bb1_p6_2_f".$id_form} - min($array_i6_b)) / (max($array_i6_b) - min($array_i6_b))*100);
	${"i6_c_f".$id_form} = ((max($array_i6_c) - min($array_i6_c)) == 0 ? 100 : (${"bb1_p6_3_f".$id_form} - min($array_i6_c)) / (max($array_i6_c) - min($array_i6_c))*100);
	${"i6_d_f".$id_form} = ((max($array_i6_d) - min($array_i6_d)) == 0 ? 100 : (${"bb1_p6_4_f".$id_form} - min($array_i6_d)) / (max($array_i6_d) - min($array_i6_d))*100);
	${"i6_e_f".$id_form} = ((max($array_i6_e) - min($array_i6_e)) == 0 ? 100 : (${"bb1_p6_5_f".$id_form} - min($array_i6_e)) / (max($array_i6_e) - min($array_i6_e))*100);
	${"i6_f_f".$id_form} = ((max($array_i6_f) - min($array_i6_f)) == 0 ? 100 : (${"bb1_p6_6_f".$id_form} - min($array_i6_f)) / (max($array_i6_f) - min($array_i6_f))*100);
	${"i6_g_f".$id_form} = ((max($array_i6_g) - min($array_i6_g)) == 0 ? 100 : (${"bb1_p6_7_f".$id_form} - min($array_i6_g)) / (max($array_i6_g) - min($array_i6_g))*100);
	
	${"i6_a_f".$id_form} = (${"i6_a_f".$id_form}<0 ? 0 : ((${"i6_a_f".$id_form}>100) ? 100 : ${"i6_a_f".$id_form}));
	${"i6_b_f".$id_form} = (${"i6_b_f".$id_form}<0 ? 0 : ((${"i6_b_f".$id_form}>100) ? 100 : ${"i6_b_f".$id_form}));
	${"i6_c_f".$id_form} = (${"i6_c_f".$id_form}<0 ? 0 : ((${"i6_c_f".$id_form}>100) ? 100 : ${"i6_c_f".$id_form}));
	${"i6_d_f".$id_form} = (${"i6_d_f".$id_form}<0 ? 0 : ((${"i6_d_f".$id_form}>100) ? 100 : ${"i6_d_f".$id_form}));
	${"i6_e_f".$id_form} = (${"i6_e_f".$id_form}<0 ? 0 : ((${"i6_e_f".$id_form}>100) ? 100 : ${"i6_e_f".$id_form}));
	${"i6_f_f".$id_form} = (${"i6_f_f".$id_form}<0 ? 0 : ((${"i6_f_f".$id_form}>100) ? 100 : ${"i6_f_f".$id_form}));
	${"i6_g_f".$id_form} = (${"i6_g_f".$id_form}<0 ? 0 : ((${"i6_g_f".$id_form}>100) ? 100 : ${"i6_g_f".$id_form}));
	
	echo "I6 · BB1_P6: " . ${"i6_a_f".$id_form} . " // " . ${"i6_b_f".$id_form} . " // " . ${"i6_c_f".$id_form} . " // " . ${"i6_d_f".$id_form} . " // " . ${"i6_e_f".$id_form} . " // " . ${"i6_f_f".$id_form} . " // " . ${"i6_g_f".$id_form} . "<br/>";
	
	${"i7_f".$id_form} = ((max($array_i7) - min($array_i7))==0 ? 100 : (${"bb1_p7_1_f".$id_form} - min($array_i7)) / (max($array_i7) - min($array_i7))*100);
	
	${"i7_f".$id_form} = (${"i7_f".$id_form}<0 ? 0 : ((${"i7_f".$id_form}>100) ? 100 : ${"i7_f".$id_form}));
	
	echo "I7 · BB1_P7: " . ${"i7_f".$id_form} . "<br/>";

	${"i8_a_f".$id_form} = ((max($array_i8_a) - min($array_i8_a))==0 ? 100 : (${"bb1_p8_1_f".$id_form} - min($array_i8_a)) / (max($array_i8_a) - min($array_i8_a))*100);
	${"i8_f_f".$id_form} = ((max($array_i8_f) - min($array_i8_f))==0 ? 100 : (${"bb1_p8_6_f".$id_form} - min($array_i8_f)) / (max($array_i8_f) - min($array_i8_f))*100);
	
	${"i8_a_f".$id_form} = (${"i8_a_f".$id_form}<0 ? 0 : ((${"i8_a_f".$id_form}>100) ? 100 : ${"i8_a_f".$id_form}));
	${"i8_f_f".$id_form} = (${"i8_f_f".$id_form}<0 ? 0 : ((${"i8_f_f".$id_form}>100) ? 100 : ${"i8_f_f".$id_form}));
	
	echo "I8 · BB1_P8: " . ${"i8_a_f".$id_form} . " // " . ${"i8_f_f".$id_form} . "<br/>";
	
	${"i9_f".$id_form} = ((max($array_i9) - min($array_i9))==0 ? 100 : (${"bb1_p9_1_f".$id_form} - min($array_i9)) / (max($array_i9) - min($array_i9))*100);
	
	${"i9_f".$id_form} = (${"i9_f".$id_form}<0 ? 0 : ((${"i9_f".$id_form}>100) ? 100 : ${"i9_f".$id_form}));
	
	echo "I9 · BB1_P9: " . ${"i9_f".$id_form} . "<br/>";
	
	${"i10_f".$id_form} = ((max($array_i10) - min($array_i10))==0 ? 100 : (max($array_i10) - ${"bb1_p10_1_f".$id_form}) / (max($array_i10) - min($array_i10))*100);
	
	${"i10_f".$id_form} = (${"i10_f".$id_form}<0 ? 0 : ((${"i10_f".$id_form}>100) ? 100 : ${"i10_f".$id_form}));
	
	echo "I10 · BB1_P10: " . ${"i10_f".$id_form} . "<br/>";
	
	//${"i12_f".$id_form} = ((max($array_i12) - min($array_i12))==0 ? 100 : (${"bb2_p2_1_f".$id_form} - min($array_i12)) / (max($array_i12) - min($array_i12))*100);

	${"i12_f".$id_form} = ${"bb2_p2_1_f".$id_form};
	
	//${"i12_f".$id_form} = (${"i12_f".$id_form}<0 ? 0 : ((${"i12_f".$id_form}>100) ? 100 : ${"i12_f".$id_form}));
	
	echo "I12 · BB2_P2: " . ${"i12_f".$id_form} . "<br/>";

	${"i14_f".$id_form} = ((max($array_i14) - min($array_i14))==0 ? 100 : (${"bb2_p4_1_f".$id_form} - min($array_i14)) / (max($array_i14) - min($array_i14))*100);
	
	${"i14_f".$id_form} = (${"i14_f".$id_form}<0 ? 0 : ((${"i14_f".$id_form}>100) ? 100 : ${"i14_f".$id_form}));
	
	echo "I14 · BB2_P4: " . ${"i14_f".$id_form} . "<br/>";
	
	${"i15_a_f".$id_form} = ((max($array_i15_a) - min($array_i15_a))==0 ? 100 : (${"bb2_p5_1_f".$id_form} - min($array_i15_a)) / (max($array_i15_a) - min($array_i15_a))*100);
	//${"i15_c_f".$id_form} = ((max($array_i15_c) - min($array_i15_c))==0 ? 100 : (${"bb2_p5_3_f".$id_form} - min($array_i15_c)) / (max($array_i15_c) - min($array_i15_c))*100);
	
	${"i15_a_f".$id_form} = (${"i15_a_f".$id_form}<0 ? 0 : ((${"i15_a_f".$id_form}>100) ? 100 : ${"i15_a_f".$id_form}));
	//${"i15_c_f".$id_form} = (${"i15_c_f".$id_form}<0 ? 0 : ((${"i15_c_f".$id_form}>100) ? 100 : ${"i15_c_f".$id_form}));
	
	echo "I15 · BB2_P5: " . ${"i15_a_f".$id_form} . "<br/>";
	
	${"i17_e_f".$id_form} = ((max($array_i17_e) - min($array_i17_e))==0 ? 100 : (${"bb2_p7_5_f".$id_form} - min($array_i17_e)) / (max($array_i17_e) - min($array_i17_e))*100);
	${"i17_f_f".$id_form} = ((max($array_i17_f) - min($array_i17_f))==0 ? 100 : (${"bb2_p7_6_f".$id_form} - min($array_i17_f)) / (max($array_i17_f) - min($array_i17_f))*100);
	
	${"i17_e_f".$id_form} = (${"i17_e_f".$id_form}<0 ? 0 : ((${"i17_e_f".$id_form}>100) ? 100 : ${"i17_e_f".$id_form}));
	${"i17_f_f".$id_form} = (${"i17_f_f".$id_form}<0 ? 0 : ((${"i17_f_f".$id_form}>100) ? 100 : ${"i17_f_f".$id_form}));
	
	echo "I17 · BB2_P7: " . ${"i17_e_f".$id_form} . " // " . ${"i17_f_f".$id_form} . "<br/>";
	
	${"i19_a_f".$id_form} = ((max($array_i19_a) - min($array_i19_a)) == 0 ? 100 : (${"bb2_p8_1_f".$id_form} - min($array_i19_a)) / (max($array_i19_a) - min($array_i19_a))*100);
	${"i19_b_f".$id_form} = ((max($array_i19_b) - min($array_i19_b)) == 0 ? 100 : (${"bb2_p8_2_f".$id_form} - min($array_i19_b)) / (max($array_i19_b) - min($array_i19_b))*100);
	${"i19_c_f".$id_form} = ((max($array_i19_c) - min($array_i19_c)) == 0 ? 100 : (${"bb2_p8_3_f".$id_form} - min($array_i19_c)) / (max($array_i19_c) - min($array_i19_c))*100);
	${"i19_d_f".$id_form} = ((max($array_i19_d) - min($array_i19_d)) == 0 ? 100 : (${"bb2_p8_4_f".$id_form} - min($array_i19_d)) / (max($array_i19_d) - min($array_i19_d))*100);
	

	${"i19_a_f".$id_form} = (${"i19_a_f".$id_form}<0 ? 0 : ((${"i19_a_f".$id_form}>100) ? 100 : ${"i19_a_f".$id_form}));
	${"i19_b_f".$id_form} = (${"i19_b_f".$id_form}<0 ? 0 : ((${"i19_b_f".$id_form}>100) ? 100 : ${"i19_b_f".$id_form}));
	${"i19_c_f".$id_form} = (${"i19_c_f".$id_form}<0 ? 0 : ((${"i19_c_f".$id_form}>100) ? 100 : ${"i19_c_f".$id_form}));
	${"i19_d_f".$id_form} = (${"i19_d_f".$id_form}<0 ? 0 : ((${"i19_d_f".$id_form}>100) ? 100 : ${"i19_d_f".$id_form}));
	
	echo "I19 · BB2_P8: " . ${"i19_a_f".$id_form} . " // " . ${"i19_b_f".$id_form} . " // " . ${"i19_c_f".$id_form} . " // " . ${"i19_d_f".$id_form} . "<br/>";
	
	${"i20_a_f".$id_form} = ((max($array_i20_a) - min($array_i20_a)) == 0 ? 100 : (${"bb2_p9_1_f".$id_form} - min($array_i20_a)) / (max($array_i20_a) - min($array_i20_a))*100);
	${"i20_b_f".$id_form} = ((max($array_i20_b) - min($array_i20_b)) == 0 ? 100 : (${"bb2_p9_2_f".$id_form} - min($array_i20_b)) / (max($array_i20_b) - min($array_i20_b))*100);
	${"i20_c_f".$id_form} = ((max($array_i20_c) - min($array_i20_c)) == 0 ? 100 : (${"bb2_p9_3_f".$id_form} - min($array_i20_c)) / (max($array_i20_c) - min($array_i20_c))*100);
	${"i20_d_f".$id_form} = ((max($array_i20_d) - min($array_i20_d)) == 0 ? 100 : (${"bb2_p9_4_f".$id_form} - min($array_i20_d)) / (max($array_i20_d) - min($array_i20_d))*100);
	
	${"i20_a_f".$id_form} = (${"i20_a_f".$id_form}<0 ? 0 : ((${"i20_a_f".$id_form}>100) ? 100 : ${"i20_a_f".$id_form}));
	${"i20_b_f".$id_form} = (${"i20_b_f".$id_form}<0 ? 0 : ((${"i20_b_f".$id_form}>100) ? 100 : ${"i20_b_f".$id_form}));
	${"i20_c_f".$id_form} = (${"i20_c_f".$id_form}<0 ? 0 : ((${"i20_c_f".$id_form}>100) ? 100 : ${"i20_c_f".$id_form}));
	${"i20_d_f".$id_form} = (${"i20_d_f".$id_form}<0 ? 0 : ((${"i20_d_f".$id_form}>100) ? 100 : ${"i20_d_f".$id_form}));
	
	echo "I20 · BB2_P9: " . ${"i20_a_f".$id_form} . " // " . ${"i20_b_f".$id_form} . " // " . ${"i20_c_f".$id_form} . " // " . ${"i20_d_f".$id_form} . "<br/>";
	
	${"i23_f".$id_form} = ((max($array_i23) - min($array_i23))==0 ? 100 : (${"bb3_p1_res_f".$id_form} - min($array_i23)) / (max($array_i23) - min($array_i23))*100);
	
	${"i23_f".$id_form} = (${"i23_f".$id_form}<0 ? 0 : ((${"i23_f".$id_form}>100) ? 100 : ${"i23_f".$id_form}));
	
	echo "I23 · BB3_P1: " . ${"i23_f".$id_form} . "<br/>";
	
	${"i24_a_f".$id_form} = ((max($array_i24_a) - min($array_i24_a)) == 0 ? 100 : (${"bb3_p2_1_f".$id_form} - min($array_i24_a)) / (max($array_i24_a) - min($array_i24_a))*100);
	${"i24_b_f".$id_form} = ((max($array_i24_b) - min($array_i24_b)) == 0 ? 100 : (${"bb3_p2_2_f".$id_form} - min($array_i24_b)) / (max($array_i24_b) - min($array_i24_b))*100);
	${"i24_c_f".$id_form} = ((max($array_i24_c) - min($array_i24_c)) == 0 ? 100 : (${"bb3_p2_3_f".$id_form} - min($array_i24_c)) / (max($array_i24_c) - min($array_i24_c))*100);
	${"i24_d_f".$id_form} = ((max($array_i24_d) - min($array_i24_d)) == 0 ? 100 : (${"bb3_p2_4_f".$id_form} - min($array_i24_d)) / (max($array_i24_d) - min($array_i24_d))*100);
	
	${"i24_a_f".$id_form} = (${"i24_a_f".$id_form}<0 ? 0 : ((${"i24_a_f".$id_form}>100) ? 100 : ${"i24_a_f".$id_form}));
	${"i24_b_f".$id_form} = (${"i24_b_f".$id_form}<0 ? 0 : ((${"i24_b_f".$id_form}>100) ? 100 : ${"i24_b_f".$id_form}));
	${"i24_c_f".$id_form} = (${"i24_c_f".$id_form}<0 ? 0 : ((${"i24_c_f".$id_form}>100) ? 100 : ${"i24_c_f".$id_form}));
	${"i24_d_f".$id_form} = (${"i24_d_f".$id_form}<0 ? 0 : ((${"i24_d_f".$id_form}>100) ? 100 : ${"i24_d_f".$id_form}));
	
	echo "I24 · BB3_P2: " . ${"i24_a_f".$id_form} . " // " . ${"i24_b_f".$id_form} . " // " . ${"i24_c_f".$id_form} . " // " . ${"i24_d_f".$id_form} . "<br/>";
	
	${"i25_f".$id_form} = ((max($array_i25) - min($array_i25)) == 0 ? 100 : (${"bb3_p3_res_f".$id_form} - min($array_i25)) / (max($array_i25) - min($array_i25))*100);
	
	${"i25_f".$id_form} = (${"i25_f".$id_form}<0 ? 0 : ((${"i25_f".$id_form}>100) ? 100 : ${"i25_f".$id_form}));
	
	echo "I25 · BB3_P3: " . ${"i25_f".$id_form} . "<br/>";
	
	${"i26_a_f".$id_form} = ((max($array_i26_a) - min($array_i26_a)) == 0 ? 100 : (${"bb3_p4_1_f".$id_form} - min($array_i26_a)) / (max($array_i26_a) - min($array_i26_a))*100);
	${"i26_b_f".$id_form} = ((max($array_i26_b) - min($array_i26_b)) == 0 ? 100 : (${"bb3_p4_2_f".$id_form} - min($array_i26_b)) / (max($array_i26_b) - min($array_i26_b))*100);
	
	${"i26_a_f".$id_form} = (${"i26_a_f".$id_form}<0 ? 0 : ((${"i26_a_f".$id_form}>100) ? 100 : ${"i26_a_f".$id_form}));
	${"i26_b_f".$id_form} = (${"i26_b_f".$id_form}<0 ? 0 : ((${"i26_b_f".$id_form}>100) ? 100 : ${"i26_b_f".$id_form}));
	
	echo "I26 · BB3_P4: " . ${"i26_a_f".$id_form} . " // " . ${"i26_b_f".$id_form} . "<br/>";
	
	${"i27_f".$id_form} = ((max($array_i27) - min($array_i27))==0 ? 100 : (${"bb3_p5_1_f".$id_form} - min($array_i27)) / (max($array_i27) - min($array_i27))*100);
	
	${"i27_f".$id_form} = (${"i27_f".$id_form}<0 ? 0 : ((${"i27_f".$id_form}>100) ? 100 : ${"i27_f".$id_form}));
	
	echo "I27 · BB3_P5: " . ${"i27_f".$id_form} . "<br/>";
	
	${"i28_f".$id_form} = ((max($array_i28) - min($array_i28))==0 ? 100 : (${"bb3_p6_1_f".$id_form} - min($array_i28)) / (max($array_i28) - min($array_i28))*100);
	
	echo "Max: " . max($array_i28) ." // Min: ". min($array_i28) . " // Val: " . ${"bb3_p6_1_f".$id_form} . "<br/>";
	${"i28_f".$id_form} = (${"i28_f".$id_form}<0 ? 0 : ((${"i28_f".$id_form}>100) ? 100 : ${"i28_f".$id_form}));
	
	echo "I28 · BB3_P6: " . ${"i28_f".$id_form} . "<br/>";
	
	${"i29_f".$id_form} = ((max($array_i29) - min($array_i29))==0 ? 100 : (${"bb3_p7_res_f".$id_form} - min($array_i29)) / (max($array_i29) - min($array_i29))*100);
	
	${"i29_f".$id_form} = (${"i29_f".$id_form}<0 ? 0 : ((${"i29_f".$id_form}>100) ? 100 : ${"i29_f".$id_form}));
	
	echo "I29 · BB3_P7: " . ${"i29_f".$id_form} . "<br/>";
	
	${"i31_f".$id_form} = ((max($array_i31) - min($array_i31))==0 ? 100 : (${"bb3_p8_res_f".$id_form} - min($array_i31)) / (max($array_i31) - min($array_i31))*100);
	
	${"i31_f".$id_form} = (${"i31_f".$id_form}<0 ? 0 : ((${"i31_f".$id_form}>100) ? 100 : ${"i31_f".$id_form}));
	
	echo "I31 · BB3_P8: " . ${"i31_f".$id_form} . "<br/>";
	
	${"i32_f".$id_form} = ((max($array_i32) - min($array_i32))==0 ? 100 : (${"bb3_p9_res_f".$id_form} - min($array_i32)) / (max($array_i32) - min($array_i32))*100);
	
	${"i32_f".$id_form} = (${"i32_f".$id_form}<0 ? 0 : ((${"i32_f".$id_form}>100) ? 100 : ${"i32_f".$id_form}));
	
	echo "I32 · BB3_P9: " . ${"i32_f".$id_form} . "<br/>";
	
	${"i33_f".$id_form} = ((max($array_i33) - min($array_i33)) == 0 ? 0 : (${"bb3_p10_res_f".$id_form} - min($array_i33)) / (max($array_i33) - min($array_i33))*100);
	
	${"i33_f".$id_form} = (${"i33_f".$id_form}<0 ? 0 : ((${"i33_f".$id_form}>100) ? 100 : ${"i33_f".$id_form}));
	
	
	echo "I33 · BB3_P10: " . ${"i33_f".$id_form} . "<br/>";
	
	${"i34_f".$id_form} = ((max($array_i34) - min($array_i34))==0 ? 100 : (${"bb3_p11_1_f".$id_form} - min($array_i34)) / (max($array_i34) - min($array_i34))*100);
	
	${"i34_f".$id_form} = (${"i34_f".$id_form}<0 ? 0 : ((${"i34_f".$id_form}>100) ? 100 : ${"i34_f".$id_form}));
	
	echo "I34 · BB3_P11: " . ${"i34_f".$id_form} . "<br/>";
	
	
	for ($i =0; $i<count($array_i21_res); $i++){
		if ($array_i21_res[$i]>0) 
			array_push($array_i21_final,$array_i21_res[$i]);
	}

	for ($i =0; $i<count($array_i21_res2); $i++){
		if ($array_i21_res[$i]>0) 
			array_push($array_i21_final2,$array_i21_res2[$i]);
	}

	for ($i=0; $i<count($info_hotels); $i++){	
				
		echo "<b>           Establiment --> " . $info_hotels[$i]["id_establiment"] . "</b><br/>";
		${"i2_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ((max($array_i2_a) - min($array_i2_a))==0 ? 100 : (${"bb1_p2_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - min($array_i2_a)) / (max($array_i2_a) - min($array_i2_a))*100);
		${"i2_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ((max($array_i2_b) - min($array_i2_b))==0 ? 100 : (${"bb1_p2_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - min($array_i2_b)) / (max($array_i2_b) - min($array_i2_b))*100);
		${"i2_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ((max($array_i2_c) - min($array_i2_c))==0 ? 100 : (${"bb1_p2_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - min($array_i2_c)) / (max($array_i2_c) - min($array_i2_c))*100);
		
		${"i2_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i2_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<0 ? 0 : (${"i2_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>100 ? 100 : ${"i2_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));
		${"i2_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i2_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<0 ? 0 : (${"i2_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>100 ? 100 : ${"i2_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));
		${"i2_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i2_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<0 ? 0 : (${"i2_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>100 ? 100 : ${"i2_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));

		echo "I2 · BB1_P2: " . ${"i2_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i2_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i2_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		
		
		${"i6_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ((max($array_i6_a) - min($array_i6_a))==0 ? 100 : (${"bb1_p6_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - min($array_i6_a)) / (max($array_i6_a) - min($array_i6_a))*100);
		${"i6_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ((max($array_i6_b) - min($array_i6_b))==0 ? 100 : (${"bb1_p6_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - min($array_i6_b)) / (max($array_i6_b) - min($array_i6_b))*100);
		${"i6_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ((max($array_i6_c) - min($array_i6_c))==0 ? 100 : (${"bb1_p6_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - min($array_i6_c)) / (max($array_i6_c) - min($array_i6_c))*100);
		${"i6_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ((max($array_i6_d) - min($array_i6_d))==0 ? 100 : (${"bb1_p6_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - min($array_i6_d)) / (max($array_i6_d) - min($array_i6_d))*100);
		${"i6_e_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ((max($array_i6_e) - min($array_i6_e))==0 ? 100 : (${"bb1_p6_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - min($array_i6_e)) / (max($array_i6_e) - min($array_i6_e))*100);
		${"i6_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ((max($array_i6_f) - min($array_i6_f))==0 ? 100 : (${"bb1_p6_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - min($array_i6_f)) / (max($array_i6_f) - min($array_i6_f))*100);
		${"i6_g_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ((max($array_i6_g) - min($array_i6_g))==0 ? 100 : (${"bb1_p6_7_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - min($array_i6_g)) / (max($array_i6_g) - min($array_i6_g))*100);
		
		${"i6_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i6_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<0 ? 0 : (${"i6_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>100 ? 100 : ${"i6_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));
		${"i6_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i6_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<0 ? 0 : (${"i6_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>100 ? 100 : ${"i6_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));
		${"i6_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i6_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<0 ? 0 : (${"i6_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>100 ? 100 : ${"i6_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));
		${"i6_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i6_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<0 ? 0 : (${"i6_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>100 ? 100 : ${"i6_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));
		${"i6_e_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i6_e_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<0 ? 0 : (${"i6_e_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>100 ? 100 : ${"i6_e_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));
		${"i6_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i6_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<0 ? 0 : (${"i6_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>100 ? 100 : ${"i6_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));
		${"i6_g_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i6_g_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<0 ? 0 : (${"i6_g_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>100 ? 100 : ${"i6_g_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));

		echo "I6 · BB1_P6: " . ${"i6_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i6_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i6_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i6_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]}  . " // " . ${"i6_e_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i6_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i6_g_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		
	
		
		${"i11_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ((max($array_i11) - min($array_i11))==0 ? 100 : (${"bb2_p1_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - min($array_i11)) / (max($array_i11) - min($array_i11))*100);

		${"i11_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i11_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<0 ? 0 : (${"i11_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>100 ? 100 : ${"i11_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));

		//echo "holaa -->" . "Max: " . max($array_i11) . " Min: " . min($array_i11) . " // Parcial: ". ${"bb2_p1_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]};

		echo "I11 · BB2_P1: " . ${"i11_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
	
		${"i13_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ((max($array_i13) - min($array_i13))==0 ? 100 : (${"bb2_p3_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - min($array_i13)) / (max($array_i13) - min($array_i13))*100);

		${"i13_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i13_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<0 ? 0 : (${"i13_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>100 ? 100 : ${"i13_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));

		echo "I13 · BB2_P3: " . ${"i13_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
	
		${"i16_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ((max($array_i16_1) - min($array_i16_1))==0 ? 100 : (${"bb2_p6_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - min($array_i16_1)) / (max($array_i16_1) - min($array_i16_1))*100);
		
		${"i16_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i16_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<0 ? 0 : (${"i16_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>100 ? 100 : ${"i16_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));

		echo "I16 · BB2_P6: " . ${"i16_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

		${"i18_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ((max($array_i18) - min($array_i18))==0 ? 100 : (${"bb2_p12_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - min($array_i18)) / (max($array_i18) - min($array_i18))*100);



		${"i18_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i18_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<0 ? 0 : (${"i18_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>100 ? 100 : ${"i18_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));

		echo "I18 · BB2_P12: " . ${"i18_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

		${"i21_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ((max($array_i21_a) - min($array_i21_a))==0 ? 100 : (${"bb2_p10_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - min($array_i21_a)) / (max($array_i21_a) - min($array_i21_a))*100);
		${"i21_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ((max($array_i21_b) - min($array_i21_b))==0 ? 100 : (${"bb2_p10_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - min($array_i21_b)) / (max($array_i21_b) - min($array_i21_b))*100);
		${"i21_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ((max($array_i21_c) - min($array_i21_c))==0 ? 100 : (${"bb2_p10_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - min($array_i21_c)) / (max($array_i21_c) - min($array_i21_c))*100);
		${"i21_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ((max($array_i21_d) - min($array_i21_d))==0 ? 100 : (${"bb2_p10_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - min($array_i21_d)) / (max($array_i21_d) - min($array_i21_d))*100);
		${"i21_e_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ((max($array_i21_e) - min($array_i21_e))==0 ? 100 : (${"bb2_p10_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - min($array_i21_e)) / (max($array_i21_e) - min($array_i21_e))*100);


		${"i21_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ((max($array_i21_final) - min($array_i21_final))==0 ? 100 : (max($array_i21_final) - ${"bb2_p10_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) / (max($array_i21_final) - min($array_i21_final))*100);

		${"i21_res2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ((max($array_i21_final2) - min($array_i21_final2))==0 ? 100 : (${"bb2_p10_res2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}- min($array_i21_final2)) / (max($array_i21_final2) - min($array_i21_final2))*100);

		/*echo "holaa:<br/>";
		echo "Max: " . max($array_i21_final2) . " // Min: " . min($array_i21_final2) . " // VAlor: " . ${"bb2_p10_res2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		echo "Max: " . max($array_i21_b) . " // Min: " . min($array_i21_b) . " // VAlor: " . ${"bb2_p10_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		echo "Max: " . max($array_i21_c) . " // Min: " . min($array_i21_c) . " // VAlor: " . ${"bb2_p10_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		echo "Max: " . max($array_i21_d) . " // Min: " . min($array_i21_d) . " // VAlor: " . ${"bb2_p10_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		echo "Max: " . max($array_i21_e) . " // Min: " . min($array_i21_e) . " // VAlor: " . ${"bb2_p10_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";*/
		
		${"i21_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i21_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<0 ? 0 : (${"i21_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>100 ? 100 : ${"i21_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));
		${"i21_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i21_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<0 ? 0 : (${"i21_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>100 ? 100 : ${"i21_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));
		${"i21_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i21_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<0 ? 0 : (${"i21_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>100 ? 100 : ${"i21_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));
		${"i21_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i21_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<0 ? 0 : (${"i21_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>100 ? 100 : ${"i21_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));
		${"i21_e_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i21_e_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<0 ? 0 : (${"i21_e_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>100 ? 100 : ${"i21_e_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));

		
		${"i21_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i21_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<0 ? 100 : (${"i21_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>100 ? 0 : ${"i21_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));

		//echo "I21 · BB2_P10: " . ${"i21_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i21_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i21_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i21_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i21_e_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " .  "<br/>";
		
		echo "I21 · BB2_P10: " . ${"i21_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		echo "I21 · BB2_P10 · 2: " . ${"i21_res2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
	
		${"i22_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ((max($array_i22) - min($array_i22))==0 ? 100 : (max($array_i22) - ${"bb2_p11_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) / (max($array_i22) - min($array_i22))*100);
		
		${"i22_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i22_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<0 ? 0 : (${"i22_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>100 ? 100 : ${"i22_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));

		echo "I22 · BB2_P11: " . ${"i22_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
	
		${"i24_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = 
			(${"bb3_p2_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=="" ? "" : ((max($array_i24_a) - min($array_i24_a)) == 0 ? 100 : (${"bb3_p2_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - min($array_i24_a)) / (max($array_i24_a) - min($array_i24_a))*100));
		
		${"i24_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = 
			(${"bb3_p2_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=="" ? "" : ((max($array_i24_b) - min($array_i24_b)) == 0 ? 100 : (${"bb3_p2_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - min($array_i24_b)) / (max($array_i24_b) - min($array_i24_b))*100));
		
		${"i24_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = 
			(${"bb3_p2_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=="" ? "" : ((max($array_i24_c) - min($array_i24_c)) == 0 ? 100 : (${"bb3_p2_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - min($array_i24_c)) / (max($array_i24_c) - min($array_i24_c))*100));
		
		${"i24_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = 
			(${"bb3_p2_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=="" ? "" : ((max($array_i24_d) - min($array_i24_d)) == 0 ? 100 : (${"bb3_p2_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - min($array_i24_d)) / (max($array_i24_d) - min($array_i24_d))*100));

		${"i24_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i24_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<0 ? 0 : (${"i24_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>100 ? 100 : ${"i24_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));
		${"i24_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i24_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<0 ? 0 : (${"i24_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>100 ? 100 : ${"i24_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));
		${"i24_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i24_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<0 ? 0 : (${"i24_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>100 ? 100 : ${"i24_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));
		${"i24_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i24_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<0 ? 0 : (${"i24_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>100 ? 100 : ${"i24_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));

		echo "I24 · BB3_P2: " . ${"i24_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i24_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i24_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i24_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
	
		${"i32_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ((max($array_i32) - min($array_i32))==0 ? 100 : (${"bb3_p9_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - min($array_i32)) / (max($array_i32) - min($array_i32))*100);

		${"i32_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i32_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<0 ? 0 : (${"i32_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>100 ? 100 : ${"i32_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));

		echo "I32 · BB3_P9: " . ${"i32_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		
		/// agregats cadena ///
		array_push(${"array_valors_i11_f" . $id_form}, ${"i11_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		array_push(${"array_valors_i13_f" . $id_form}, ${"i13_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		array_push(${"array_valors_i16_f" . $id_form}, ${"i16_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		array_push(${"array_valors_i18_f" . $id_form}, ${"i18_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		
		${"bb2_p10_1_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb2_p10_1_kg_f".$id_form}==0 ? 0 : $info_hotels[$i]["bb2_p10_1"]/${"bb2_p10_1_kg_f".$id_form});
		${"bb2_p10_2_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb2_p10_2_kg_f".$id_form}==0 ? 0 : $info_hotels[$i]["bb2_p10_2"]/${"bb2_p10_2_kg_f".$id_form});
		${"bb2_p10_3_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb2_p10_3_kg_f".$id_form}==0 ? 0 : $info_hotels[$i]["bb2_p10_3"]/${"bb2_p10_3_kg_f".$id_form});
		${"bb2_p10_4_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb2_p10_4_kg_f".$id_form}==0 ? 0 : $info_hotels[$i]["bb2_p10_4"]/${"bb2_p10_4_kg_f".$id_form});
		${"bb2_p10_5_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb2_p10_5_kg_f".$id_form}==0 ? 0 : $info_hotels[$i]["bb2_p10_5"]/${"bb2_p10_5_kg_f".$id_form});
		
		
		array_push(${"array_kg_i21_a_f" . $id_form}, ${"bb2_p10_1_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} * ${"i21_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		array_push(${"array_kg_i21_b_f" . $id_form}, ${"bb2_p10_2_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} * ${"i21_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		array_push(${"array_kg_i21_c_f" . $id_form}, ${"bb2_p10_3_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} * ${"i21_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		array_push(${"array_kg_i21_d_f" . $id_form}, ${"bb2_p10_4_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} * ${"i21_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		array_push(${"array_kg_i21_e_f" . $id_form}, ${"bb2_p10_5_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} * ${"i21_e_f".$id_form."_".$info_hotels[$i]["id_establiment"]});

		$temp_kg_bb2_p10 = $info_hotels[$i]["bb2_p10_1"] + $info_hotels[$i]["bb2_p10_2"] + $info_hotels[$i]["bb2_p10_3"] + $info_hotels[$i]["bb2_p10_4"] + $info_hotels[$i]["bb2_p10_5"] + $info_hotels[$i]["bb2_p10_6"];

		echo "Form: " . $id_form . " // Establiment: " .  $info_hotels[$i]["id_establiment"];
		//echo "KGs Establiment: " . $temp_kg_bb2_p10 . " // KG Cadena: " . ${"bb2_p10_res_kg_f".$id_form} . " // Valor estand: " . ${"i21_res2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

		array_push(${"array_kg_i21_res_f" . $id_form}, ((${"bb2_p10_res_kg_f".$id_form}==0 ? 0 : $temp_kg_bb2_p10/${"bb2_p10_res_kg_f".$id_form})) * ${"i21_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		array_push(${"array_kg_i21_res2_f" . $id_form}, ((${"bb2_p10_res_kg_f".$id_form}==0 ? 0 : $temp_kg_bb2_p10/${"bb2_p10_res_kg_f".$id_form})) * ${"i21_res2_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		//array_push(${"array_valors_i22_f" . $id_form}, ${"i22_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		echo "<br/>Pernoctacions: " . ${"pernoctacions_e".$info_hotels[$i]["id_establiment"]} . "<br/>";
		array_push(${"array_valors_i22_f".$id_form},${"pernoctacions_e".$info_hotels[$i]["id_establiment"]} * ${"i22_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
	}
	echo "<br/><br/><br/>";
	
}


/**** CÀLCULS AGREGATS PER CADENES ***/
echo "CÀLCULS AGREGATS PER CADENES: <br/><br/>";
for ($k=0; $k<count($info_cadenes); $k++) {
	$id_form = $info_cadenes[$k]["id_form"];
	
	echo "<b>FORMULARI: " . $id_form . "</b><br/>";
	
	${"i11_f".$id_form} = array_sum(${"array_valors_i11_f" . $id_form}) / count(${"array_valors_i11_f" . $id_form});
	echo "I11 · BB2_P1: " . ${"i11_f".$id_form} . "<br/>";
	
	${"i13_f".$id_form} = array_sum(${"array_valors_i13_f" . $id_form}) / count(${"array_valors_i13_f" . $id_form});
	echo "I13 · BB2_P3: " . ${"i13_f".$id_form} . "<br/>";
	
	${"i16_f".$id_form} = array_sum(${"array_valors_i16_f" . $id_form}) / count(${"array_valors_i16_f" . $id_form});
	echo "I16 · BB2_P6: " . ${"i16_f".$id_form} . "<br/>";

	${"i18_f".$id_form} = array_sum(${"array_valors_i18_f" . $id_form}) / count(${"array_valors_i18_f" . $id_form});
	echo "I18 · BB2_P12: " . ${"i18_f".$id_form} . "<br/>";
	
	${"i21_a_f".$id_form} = array_sum(${"array_kg_i21_a_f" . $id_form});
	${"i21_b_f".$id_form} = array_sum(${"array_kg_i21_b_f" . $id_form});
	${"i21_c_f".$id_form} = array_sum(${"array_kg_i21_c_f" . $id_form});
	${"i21_d_f".$id_form} = array_sum(${"array_kg_i21_d_f" . $id_form});
	${"i21_e_f".$id_form} = array_sum(${"array_kg_i21_e_f" . $id_form});

	
	${"i21_res_f".$id_form} = array_sum(${"array_kg_i21_res_f" . $id_form});
	${"i21_res2_f".$id_form} = array_sum(${"array_kg_i21_res2_f" . $id_form});
	//echo "I21 · BB2_P10: " . ${"i21_a_f".$id_form} . " // " . ${"i21_b_f".$id_form} . " // " . ${"i21_c_f".$id_form} . " // " . ${"i21_d_f".$id_form} . " // " . ${"i21_e_f".$id_form} . "<br/>";
	echo "I21 · BB2_P10: " . ${"i21_res_f".$id_form} . "<br/>";
	echo "I21 · BB2_P10 · 2: " . ${"i21_res2_f".$id_form} . "<br/>";


	${"i22_f".$id_form} = array_sum(${"array_valors_i22_f" . $id_form});
	echo "I22 · BB2_P11: " . ${"i22_f".$id_form} . "<br/>";
	
}
echo "<br/><br/><br/>";

/**** DESAGREGACIÓ PER ESTABLIMENTS ****/
echo "DESAGREGACIÓ PER ESTABLIMENTS: <br/><br/>";
for ($k=0; $k<count($info_cadenes); $k++) {
	$id_form = $info_cadenes[$k]["id_form"];
	
	echo "<b>FORMULARI: " . $id_form . "</b><br/>";

	$query_hotels = mysqli_query($mysqli, "SELECT * FROM icirchot_form_base_2023 WHERE tipus = 2 AND id_form = " . $id_form);
	$info_hotels = array();
	if (mysqli_num_rows($query_hotels)>0) {
		while ($row_hotel = mysqli_fetch_assoc($query_hotels)) {
			$info_hotels[] = $row_hotel;
		}
	}
	
	for ($i=0; $i<count($info_hotels); $i++){	
		echo "<b>Establiment: ".$info_hotels[$i]["id_establiment"]."</b><br/>";
		${"i1_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i1_a_f".$id_form};
		${"i1_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i1_b_f".$id_form};
		${"i1_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i1_c_f".$id_form};
		echo "I1 · BB1_P1: " . ${"i1_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i1_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i1_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
	
		${"i2_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i2_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==0 
																	   && strlen($info_hotels[$i]["bb1_p2_1"])==0 ? ${"i2_a_f".$id_form} : ${"i2_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		${"i2_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i2_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==0 
																	   && strlen($info_hotels[$i]["bb1_p2_2"])==0 ? ${"i2_b_f".$id_form} : ${"i2_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		${"i2_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i2_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==0 
																	   && strlen($info_hotels[$i]["bb1_p2_3"])==0 ? ${"i2_c_f".$id_form} : ${"i2_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		echo "I2 · BB1_P2: " .  ${"i2_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " .  ${"i2_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " .  ${"i2_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}  . "<br/>";
		
		${"i3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i3_f".$id_form};
		echo "I3 · BB1_P3: " . ${"i3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i4_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i4_d_f".$id_form};
		echo "I4 · BB1_P4: " . ${"i4_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i5_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i5_f".$id_form};
		echo "I5 · BB1_P5: " . ${"i5_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i6_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=(${"i6_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==0 
																	 && strlen($info_hotels[$i]["bb1_p6_1"])==0 ? ${"i6_a_f".$id_form} : ${"i6_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		${"i6_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=(${"i6_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==0 
																	 && strlen($info_hotels[$i]["bb1_p6_2"])==0 ? ${"i6_b_f".$id_form} : ${"i6_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		${"i6_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=(${"i6_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==0 
																	 && strlen($info_hotels[$i]["bb1_p6_3"])==0 ? ${"i6_c_f".$id_form} : ${"i6_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		${"i6_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=(${"i6_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==0 
																	 && strlen($info_hotels[$i]["bb1_p6_4"])==0 ? ${"i6_d_f".$id_form} : ${"i6_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		${"i6_e_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=(${"i6_e_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==0 
																	 && strlen($info_hotels[$i]["bb1_p6_5"])==0 ? ${"i6_e_f".$id_form} : ${"i6_e_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		${"i6_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=(${"i6_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==0 
																	 && strlen($info_hotels[$i]["bb1_p6_6"])==0 ? ${"i6_f_f".$id_form} : ${"i6_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		${"i6_g_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=(${"i6_g_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==0 
																	 && strlen($info_hotels[$i]["bb1_p6_7"])==0 ? ${"i6_g_f".$id_form} : ${"i6_g_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		echo "I6 · BB1_P6: " . ${"i6_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i6_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i6_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i6_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i6_e_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i6_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i6_g_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . "<br/>";
		
		${"i7_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i7_f".$id_form};
		echo "I7 · BB1_P7: " . ${"i7_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i8_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i8_a_f".$id_form};
		${"i8_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i8_f_f".$id_form};
		echo "I8 · BB1_P8: " . ${"i8_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " .${"i8_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i9_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i9_f".$id_form};
		echo "I9 · BB1_P9: " . ${"i9_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i10_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i10_f".$id_form};
		echo "I10 · BB1_P10: " . ${"i10_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i12_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i12_f".$id_form};
		echo "I12 · BB2_P2: " . ${"i12_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i14_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i14_f".$id_form};
		echo "I14 · BB2_P14: " . ${"i14_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i15_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i15_a_f".$id_form};
		//${"i15_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i15_c_f".$id_form};
		echo "I15 · BB2_P5: " . ${"i15_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i17_e_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i17_e_f".$id_form};
		${"i17_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i17_f_f".$id_form};
		echo "I17 · BB2_P7: " . ${"i17_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " .${"i17_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i19_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i19_a_f".$id_form};
		${"i19_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i19_b_f".$id_form};
		${"i19_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i19_c_f".$id_form};
		${"i19_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i19_d_f".$id_form};
		echo "I19 · BB2_P8: " . ${"i19_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " .${"i19_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " .${"i19_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}  . " // " .${"i19_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i20_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i20_a_f".$id_form};
		${"i20_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i20_b_f".$id_form};
		${"i20_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i20_c_f".$id_form};
		echo "I20 · BB2_P9: " . ${"i20_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " .${"i20_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " .${"i20_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		if (${"bb2_p10_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==0) {
			${"i21_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i21_res_f".$id_form};
		}
		echo "I21 · BB2_P10: " . ${"i21_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

		
		if (${"bb2_p10_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==0) {
			${"i21_res2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i21_res2_f".$id_form};
		}
		echo "I21 · BB2_P10 · 2: " . ${"i21_res2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

		
		echo "I22 · BB2_P11: " . ${"i22_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";


		${"i23_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i23_f".$id_form};
		echo "I23 · BB3_P1: " . ${"i23_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		
		${"i24_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i24_a_f".$id_form};
		${"i24_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=(${"i24_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==0 && strlen($info_hotels[$i]["bb3_p2_2"])==0 ? ${"i24_b_f".$id_form} : ${"i24_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		${"i24_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=(${"i24_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==0 && strlen($info_hotels[$i]["bb3_p2_3"])==0 ? ${"i24_c_f".$id_form} : ${"i24_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		${"i24_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=(${"i24_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==0 && strlen($info_hotels[$i]["bb3_p2_4"])==0 ? ${"i24_d_f".$id_form} : ${"i24_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		
		echo "I24 · BB3_P2: " . ${"i24_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i24_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i24_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i24_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . "<br/>";
		
		${"i25_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i25_f".$id_form};
		echo "I25 · BB3_P3: " . ${"i25_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i26_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i26_a_f".$id_form};
		echo "I26 · BB3_P4: " . ${"i26_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i27_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i27_f".$id_form};
		echo "I27 · BB3_P5: " . ${"i27_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i28_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i28_f".$id_form};
		echo "I28 · BB3_P6: " . ${"i28_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i29_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i29_f".$id_form};
		echo "I29 · BB3_P7: " . ${"i29_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i31_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i31_f".$id_form};
		echo "I31 · BB3_P8: " . ${"i31_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		
		${"i32_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=(${"bb3_p9_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==0 && strlen($info_hotels[$i]["bb3_p9_1"])==0 ? ${"i32_f".$id_form} : ${"i32_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		
		/*${"i32_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i32_f".$id_form};*/
		echo "I32 · BB3_P9: " . ${"i32_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i33_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i33_f".$id_form};
		echo "I33 · BB3_P10: " . ${"i33_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i34_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i34_f".$id_form};
		echo "I34 · BB3_P11: " . ${"i34_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
	}
	echo "<br/><br/><br/>";
}

/************* DESDOBLAMENT INDICADORS PARCIALS ****************/
echo "DESDOBLAMENT INDICADORS PARCIALS: <br/><br/>";
for ($k=0; $k<count($info_cadenes); $k++) {
	$id_form = $info_cadenes[$k]["id_form"];
	
	echo "<b>FORMULARI: " . $id_form . "</b><br/>";
	$query_hotels = mysqli_query($mysqli, "SELECT * FROM icirchot_form_base_2023 WHERE tipus = 2 AND id_form = " . $id_form);
	$info_hotels = array();
	if (mysqli_num_rows($query_hotels)>0) {
		while ($row_hotel = mysqli_fetch_assoc($query_hotels)) {
			$info_hotels[] = $row_hotel;
		}
	}
	
	/**** indicadors parcials per cadena ****/
	${"i6_1_f".$id_form} = (${"i6_a_f".$id_form} + ${"i6_b_f".$id_form})/2;
	${"i6_2_f".$id_form} = ${"i6_d_f".$id_form};
	${"i6_3_f".$id_form} = (${"i6_c_f".$id_form} + ${"i6_e_f".$id_form} + ${"i6_f_f".$id_form} + ${"i6_g_f".$id_form})/4;
	
	echo "I6 · Clients: " . ${"i6_1_f".$id_form} . "<br/>";
	echo "I6 · Proveïdors: " . ${"i6_2_f".$id_form} . "<br/>";
	echo "I6 · Processos: " . ${"i6_3_f".$id_form} . "<br/>";
	for ($i=0; $i<count($info_hotels); $i++){	
		echo "<b>Establiment: ".$info_hotels[$i]["id_establiment"]."</b><br/>";
		/**** indicadors parcials per establiment ****/
		${"i6_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i6_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i6_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]})/2;
		${"i6_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i6_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		${"i6_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i6_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i6_e_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i6_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i6_g_f".$id_form."_".$info_hotels[$i]["id_establiment"]})/4;

		echo "I6 · Clients: " . ${"i6_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		echo "I6 · Proveïdors: " . ${"i6_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		echo "I6 · Processos: " . ${"i6_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
	}
	echo "<br/><br/><br/>";
}


/************* OBTENCIÓ INDICADORS PARCIALS *****************/
$contador_inserts=0;
echo "OBTENCIÓ INDICADORS PARCIALS //  VECTORS // BBS: <br/><br/>";
for ($k=0; $k<count($info_cadenes); $k++) {
	$id_form = $info_cadenes[$k]["id_form"];
	
	echo "<b>FORMULARI: " . $id_form . "</b><br/>";

	$query_hotels = mysqli_query($mysqli, "SELECT * FROM icirchot_form_base_2023 WHERE tipus = 2 AND id_form = " . $id_form);
	$info_hotels = array();
	if (mysqli_num_rows($query_hotels)>0) {
		while ($row_hotel = mysqli_fetch_assoc($query_hotels)) {
			$info_hotels[] = $row_hotel;
		}
	}
	
	/**** indicadors parcials per cadena ****/
	${"IP1_f".$id_form} = (${"i1_a_f".$id_form} + ${"i1_b_f".$id_form} + ${"i1_c_f".$id_form})/3;
	echo "IP1: " . ${"IP1_f".$id_form} . "<br/>";
	
	${"IP2_f".$id_form} = (${"i2_a_f".$id_form} + ${"i2_b_f".$id_form} + ${"i2_c_f".$id_form})/3;
	echo "IP2: " . ${"IP2_f".$id_form} . "<br/>";
	
	${"IP3_f".$id_form} = ${"i3_f".$id_form};
	echo "IP3: " . ${"IP3_f".$id_form} . "<br/>";
	
	${"IP4_f".$id_form} = ${"i4_d_f".$id_form};
	echo "IP4: " . ${"IP4_f".$id_form} . "<br/>";
	
	${"IP5_f".$id_form} = ${"i5_f".$id_form};
	echo "IP5: " . ${"IP5_f".$id_form} . "<br/>";
	
	${"IP6_a_f".$id_form} = ${"i6_1_f".$id_form};
	${"IP6_b_f".$id_form} = ${"i6_2_f".$id_form};
	${"IP6_c_f".$id_form} = ${"i6_3_f".$id_form};
	echo "IP6: " . ${"IP6_a_f".$id_form} . " // " . ${"IP6_b_f".$id_form} . " // " . ${"IP6_c_f".$id_form} . "<br/>";
	
	${"IP7_f".$id_form} = ${"i7_f".$id_form};
	echo "IP7: " . ${"IP7_f".$id_form} . "<br/>";
	
	${"IP8_f".$id_form} = (${"i8_a_f".$id_form} + ${"i8_f_f".$id_form})/2;
	echo "IP8: " . ${"IP8_f".$id_form} . "<br/>";
	
	${"IP9_f".$id_form} = ${"i9_f".$id_form};
	echo "IP9: " . ${"IP9_f".$id_form} . "<br/>";
	
	${"IP10_f".$id_form} = ${"i10_f".$id_form};
	echo "IP10: " . ${"IP10_f".$id_form} . "<br/>";
	
	${"IP11_f".$id_form} = ${"i11_f".$id_form};
	echo "IP11: " . ${"IP11_f".$id_form} . "<br/>";
	
	${"IP12_f".$id_form} = ${"i12_f".$id_form};
	echo "IP12: " . ${"IP12_f".$id_form} . "<br/>";
	
	${"IP13_f".$id_form} = ${"i13_f".$id_form};
	echo "IP13: " . ${"IP13_f".$id_form} . "<br/>";
	
	${"IP14_f".$id_form} = ${"i14_f".$id_form};
	echo "IP14: " . ${"IP14_f".$id_form} . "<br/>";
	
	${"IP15_f".$id_form} = (${"i15_a_f".$id_form});
	echo "IP15: " . ${"IP15_f".$id_form} . "<br/>";
	
	${"IP16_f".$id_form} = ${"i16_f".$id_form};
	echo "IP16: " . ${"IP16_f".$id_form} . "<br/>";
	
	${"IP17_f".$id_form} = (${"i17_e_f".$id_form} + ${"i17_f_f".$id_form})/2;
	echo "IP17: " . ${"IP17_f".$id_form} . "<br/>";

	${"IP18_f".$id_form} = ${"i18_f".$id_form};
	echo "IP18: " . ${"IP18_f".$id_form} . "<br/>";
	
	${"IP19_f".$id_form} = (${"i19_a_f".$id_form} + ${"i19_b_f".$id_form} + ${"i19_c_f".$id_form} + ${"i19_d_f".$id_form})/4;
	echo "IP19: " . ${"IP19_f".$id_form} . "<br/>";
	
	${"IP20_f".$id_form} = (${"i20_a_f".$id_form} + ${"i20_b_f".$id_form} + ${"i20_c_f".$id_form})/3;
	echo "IP20: " . ${"IP20_f".$id_form} . "<br/>";
	
	/*$denominador = (${"i21_d_f".$id_form}==0 && ${"i21_e_f".$id_form}==0 ? 3 : (${"i21_d_f".$id_form}==0 || ${"i21_e_f".$id_form}==0 ? 4 : 5));
	
	${"IP21_f".$id_form} = (${"i21_a_f".$id_form} + ${"i21_b_f".$id_form} + ${"i21_c_f".$id_form} + ${"i21_d_f".$id_form} + ${"i21_e_f".$id_form})/$denominador;
	echo "IP21: " . ${"IP21_f".$id_form} . "<br/>";*/

	${"IP21_f".$id_form} = (${"i21_res_f".$id_form} + ${"i21_res2_f".$id_form})/2;
	echo "IP21: " . ${"IP21_f".$id_form} . "<br/>";


	${"IP22_f".$id_form} = ${"i22_f".$id_form};
	echo "IP22: " . ${"IP22_f".$id_form} . "<br/>";
	
	${"IP23_f".$id_form} = ${"i23_f".$id_form};
	echo "IP23: " . ${"IP23_f".$id_form} . "<br/>";
	
	${"IP24_f".$id_form} = (${"i24_a_f".$id_form} + ${"i24_b_f".$id_form} + ${"i24_c_f".$id_form} + ${"i24_d_f".$id_form})/4;
	echo "IP24: " . ${"IP24_f".$id_form} . "<br/>";
	
	${"IP25_f".$id_form} = ${"i25_f".$id_form};
	echo "IP25: " . ${"IP25_f".$id_form} . "<br/>";
	
	${"IP26_f".$id_form} = (${"i26_a_f".$id_form} + ${"i26_b_f".$id_form})/2;
	echo "IP26: " . ${"IP26_f".$id_form} . "<br/>";
	
	${"IP27_f".$id_form} = ${"i27_f".$id_form};
	echo "IP27: " . ${"IP27_f".$id_form} . "<br/>";
	
	${"IP28_f".$id_form} = ${"i28_f".$id_form};
	echo "IP28: " . ${"IP28_f".$id_form} . "<br/>";
	
	${"IP29_f".$id_form} = ${"i29_f".$id_form};
	echo "IP29: " . ${"IP29_f".$id_form} . "<br/>";
	
	${"IP31_f".$id_form} = ${"i31_f".$id_form};
	echo "IP31: " . ${"IP31_f".$id_form} . "<br/>";
	
	${"IP32_f".$id_form} = ${"i32_f".$id_form};
	echo "IP32: " . ${"IP32_f".$id_form} . "<br/>";
	
	${"IP33_f".$id_form} = ${"i33_f".$id_form};
	echo "IP33: " . ${"IP33_f".$id_form} . "<br/>";
	
	${"IP34_f".$id_form} = ${"i34_f".$id_form};
	echo "IP34: " . ${"IP34_f".$id_form} . "<br/>";
	
	
	echo "<br/>";
	${"V11_f".$id_form} = (${"IP1_f".$id_form} + ${"IP2_f".$id_form} + ${"IP3_f".$id_form} + ${"IP4_f".$id_form}) / 4;
	echo "V1.1: " . ${"V11_f".$id_form} . "<br/>";
	
	${"V12_f".$id_form} = (${"IP5_f".$id_form} + ${"IP6_a_f".$id_form} + ${"IP6_b_f".$id_form} + ${"IP6_c_f".$id_form}) / 4;
	echo "V1.2: " . ${"V12_f".$id_form} . "<br/>";
	
	${"V13_f".$id_form} = (${"IP7_f".$id_form} + ${"IP8_f".$id_form} + ${"IP9_f".$id_form} + ${"IP10_f".$id_form}) / 4;
	echo "V1.3: " . ${"V13_f".$id_form} . "<br/>";
	
	${"V21_f".$id_form} = (${"IP11_f".$id_form} + ${"IP12_f".$id_form} + ${"IP13_f".$id_form}) / 3;
	echo "V2.1: " . ${"V21_f".$id_form} . "<br/>";
	
	${"V22_f".$id_form} = (${"IP14_f".$id_form} + ${"IP15_f".$id_form} + ${"IP16_f".$id_form} + ${"IP17_f".$id_form} + ${"IP18_f".$id_form}) / 5;
	echo "V2.2: " . ${"V22_f".$id_form} . "<br/>";
	
	
	${"V23_f".$id_form} = (${"IP19_f".$id_form} + ${"IP20_f".$id_form} + ${"IP21_f".$id_form} + ${"IP22_f".$id_form}) / 4;
	echo "V2.3: " . ${"V23_f".$id_form} . "<br/>";
	
	${"V31_f".$id_form} = (${"IP23_f".$id_form} + ${"IP24_f".$id_form} + ${"IP25_f".$id_form} + ${"IP26_f".$id_form}) / 4;
	echo "V3.1: " . ${"V31_f".$id_form} . "<br/>";
	
	${"V32_f".$id_form} = (${"IP27_f".$id_form} + ${"IP28_f".$id_form} + ${"IP29_f".$id_form}) / 3;
	echo "V3.2: " . ${"V32_f".$id_form} . "<br/>";
	
	${"V33_f".$id_form} = (${"IP31_f".$id_form} + ${"IP32_f".$id_form} + ${"IP33_f".$id_form} + ${"IP34_f".$id_form}) / 4;
	echo "V3.3: " . ${"V33_f".$id_form} . "<br/>";
	
	
	echo "<br/>";
	${"BB1_f".$id_form} = (${"V11_f".$id_form} + ${"V12_f".$id_form} + ${"V13_f".$id_form}) / 3;
	echo "BB1: " . ${"BB1_f".$id_form} . "<br/>";
	
	${"BB2_f".$id_form} = (${"V21_f".$id_form} + ${"V22_f".$id_form} + ${"V23_f".$id_form}) / 3;
	echo "BB2: " . ${"BB2_f".$id_form} . "<br/>";
	
	${"BB3_f".$id_form} = (${"V31_f".$id_form} + ${"V32_f".$id_form} + ${"V33_f".$id_form}) / 3;
	echo "BB3: " . ${"BB3_f".$id_form} . "<br/>";
	
	
	echo "<br/>";
	${"CIRCHOT_f".$id_form} = (${"BB1_f".$id_form} + ${"BB2_f".$id_form} + ${"BB3_f".$id_form}) / 3;
	echo "i|CIRCHOT: " . ${"CIRCHOT_f".$id_form} . "<br/>";
	
	
	//INSERT BBDD
	$query = mysqli_query($mysqli, "INSERT INTO icirchot_ind_base (id_form, id_usuari, id_establiment, tipus, 
																	IP1, IP2, IP3, IP4, IP5,
																	IP6a, IP6b, IP6c, IP7, IP8,
																	IP9, IP10, IP11, IP12, IP13_2022,
																	IP14, IP15, IP16, IP17, IP18_2022, IP19,
																	IP20, IP21, IP22, IP23, IP24,
																	IP25, IP26, IP27, IP28, IP29,
																	IP31, IP32, IP33, IP34,
																	V11, V12, V13,
																	V21, V22, V23,
																	V31, V32, V33,
																	BB1, BB2, BB3,
																	iCIRCHOT, exercici) VALUES(
																	".$id_form.", ".$info_cadenes[$k]["id_usuari"].",NULL, 1,
																	".${"IP1_f".$id_form}.", ".${"IP2_f".$id_form}.", ".${"IP3_f".$id_form}.", ".${"IP4_f".$id_form}.", ".${"IP5_f".$id_form}.",
																	".${"IP6_a_f".$id_form}.", ".${"IP6_b_f".$id_form}.", ".${"IP6_c_f".$id_form}.", ".${"IP7_f".$id_form}.", ".${"IP8_f".$id_form}.", 
																	".${"IP9_f".$id_form}.", ".${"IP10_f".$id_form}.", ".${"IP11_f".$id_form}.", ".${"IP12_f".$id_form}.", ".${"IP13_f".$id_form}.", 
																	".${"IP14_f".$id_form}.", ".${"IP15_f".$id_form}.", ".${"IP16_f".$id_form}.", ".${"IP17_f".$id_form}.", ".${"IP18_f".$id_form}.", ".${"IP19_f".$id_form}.", 
																	".${"IP20_f".$id_form}.", ".${"IP21_f".$id_form}.", ".${"IP22_f".$id_form}.", ".${"IP23_f".$id_form}.", ".${"IP24_f".$id_form}.", 
																	".${"IP25_f".$id_form}.", ".${"IP26_f".$id_form}.", ".${"IP27_f".$id_form}.", ".${"IP28_f".$id_form}.", ".${"IP29_f".$id_form}.", 
																	".${"IP31_f".$id_form}.", ".${"IP32_f".$id_form}.", ".${"IP33_f".$id_form}.", ".${"IP34_f".$id_form}.", 
																	".${"V11_f".$id_form}.", ".${"V12_f".$id_form}.", ".${"V13_f".$id_form}.", 
																	".${"V21_f".$id_form}.", ".${"V22_f".$id_form}.", ".${"V23_f".$id_form}.", 
																	".${"V31_f".$id_form}.", ".${"V32_f".$id_form}.", ".${"V33_f".$id_form}.", 
																	".${"BB1_f".$id_form}.", ".${"BB2_f".$id_form}.", ".${"BB3_f".$id_form}.", 
																	".${"CIRCHOT_f".$id_form}.",2023)");
	
	if ($query) $contador_inserts++;
	
	for ($i=0; $i<count($info_hotels); $i++){	
		echo "<b>Establiment: ".$info_hotels[$i]["id_establiment"]."</b><br/>";
		/**** indicadors parcials per establiment ****/
		${"IP1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i1_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i1_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i1_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]})/3;
		echo "IP1: " . ${"IP1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"IP2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i2_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i2_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i2_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]})/3;
		echo "IP2: " . ${"IP2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"IP3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i3_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		echo "IP3: " . ${"IP3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"IP4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i4_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		echo "IP4: " . ${"IP4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"IP5_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i5_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		echo "IP5: " . ${"IP5_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"IP6_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i6_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		${"IP6_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i6_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		${"IP6_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i6_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		echo "IP6: " . ${"IP6_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"IP6_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"IP6_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"IP7_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i7_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		echo "IP7: " . ${"IP7_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"IP8_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i8_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i8_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]})/2;
		echo "IP8: " . ${"IP8_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"IP9_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i9_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		echo "IP9: " . ${"IP9_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"IP10_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i10_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		echo "IP10: " . ${"IP10_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"IP11_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i11_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		echo "IP11: " . ${"IP11_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"IP12_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i12_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		echo "IP12: " . ${"IP12_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"IP13_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i13_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		echo "IP13: " . ${"IP13_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"IP14_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i14_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		echo "IP14: " . ${"IP14_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"IP15_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i15_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		echo "IP15: " . ${"IP15_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"IP16_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i16_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		echo "IP16: " . ${"IP16_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"IP17_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i17_e_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i17_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]})/2;
		echo "IP17: " . ${"IP17_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

		${"IP18_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i18_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		echo "IP18: " . ${"IP18_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		
		${"IP19_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i19_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i19_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i19_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i19_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]})/4;
		echo "IP19: " . ${"IP19_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"IP20_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i20_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i20_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i20_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]})/3;
		echo "IP20: " . ${"IP20_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		
		/*$denominador = ($info_hotels[$i]["bb2_p10_4"]==0 && $info_hotels[$i]["bb2_p10_5"]==0 ? 3 : ($info_hotels[$i]["bb2_p10_4"]==0 || $info_hotels[$i]["bb2_p10_5"]==0 ? 4 : 5));
		${"IP21_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i21_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i21_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i21_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i21_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i21_e_f".$id_form."_".$info_hotels[$i]["id_establiment"]})/$denominador;
		echo "IP21: " . ${"IP21_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";*/
		${"IP21_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i21_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i21_res2_f".$id_form."_".$info_hotels[$i]["id_establiment"]})/2;
		echo "IP21: " . ${"IP21_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

		${"IP22_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i22_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		echo "IP22: " . ${"IP22_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"IP23_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i23_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		echo "IP23: " . ${"IP23_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		
		${"IP24_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i24_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i24_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i24_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i24_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]})/4;
		echo "IP24: " . ${"IP24_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"IP25_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i25_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		echo "IP25: " . ${"IP25_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"IP26_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"IP26_f".$id_form};
		echo "IP26: " . ${"IP26_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"IP27_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i27_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		echo "IP27: " . ${"IP27_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"IP28_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i28_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		echo "IP28: " . ${"IP28_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"IP29_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i29_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		echo "IP29: " . ${"IP29_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"IP31_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i31_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		echo "IP31: " . ${"IP31_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"IP32_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i32_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		echo "IP32: " . ${"IP32_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"IP33_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i33_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		echo "IP33: " . ${"IP33_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"IP34_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i34_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		echo "IP34: " . ${"IP34_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		echo "<br/>";
		${"V11_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"IP1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP4_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) / 4;
		echo "V1.1: " . ${"V11_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"V12_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"IP5_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP6_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP6_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP6_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) / 4;
		echo "V1.2: " . ${"V12_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"V13_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"IP7_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP8_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP9_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP10_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) / 4;
		echo "V1.3: " . ${"V13_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"V21_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"IP11_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP12_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP13_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) / 3;
		echo "V2.1: " . ${"V21_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"V22_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"IP14_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP15_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP16_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP17_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP18_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) / 5;
		echo "V2.2: " . ${"V22_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";		
		
		${"V23_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"IP19_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP20_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP21_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP22_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) / 4;
		echo "V2.3: " . ${"V23_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"V31_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"IP23_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP24_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP25_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP26_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) / 4;
		echo "V3.1: " . ${"V31_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"V32_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"IP27_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP28_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP29_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) / 3;
		echo "V3.2: " . ${"V32_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"V33_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"IP31_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP32_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP33_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP34_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) / 4;
		echo "V3.3: " . ${"V33_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		
		echo "<br/>";
		${"BB1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"V11_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"V12_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"V13_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) / 3;
		echo "BB1: " . ${"BB1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"BB2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"V21_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"V22_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"V23_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) / 3;
		echo "BB2: " . ${"BB2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"BB3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"V31_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"V32_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"V33_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) / 3;
		echo "BB3: " . ${"BB3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		
		echo "<br/>";
		${"CIRCHOT_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"BB1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"BB2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"BB3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) / 3;
		echo "i|CIRCHOT: " . ${"CIRCHOT_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
			//INSERT BBDD
		$query = mysqli_query($mysqli, "INSERT INTO icirchot_ind_base (id_form, id_usuari, id_establiment, tipus, 
																		IP1, IP2, IP3, IP4, IP5,
																		IP6a, IP6b, IP6c, IP7, IP8,
																		IP9, IP10, IP11, IP12, IP13_2022,
																		IP14, IP15, IP16, IP17, IP18_2022, IP19,
																		IP20, IP21, IP22, IP23, IP24,
																		IP25, IP26, IP27, IP28, IP29,
																		IP31, IP32, IP33, IP34,
																		V11, V12, V13,
																		V21, V22, V23,
																		V31, V32, V33,
																		BB1, BB2, BB3,
																		iCIRCHOT,exercici) VALUES(
																		".$id_form.", ".$info_cadenes[$k]["id_usuari"].",".$info_hotels[$i]["id_establiment"].", 2,
																		".${"IP1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", ".${"IP2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", ".${"IP3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", ".${"IP4_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", ".${"IP5_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.",
																		".${"IP6_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", ".${"IP6_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", ".${"IP6_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", ".${"IP7_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", ".${"IP8_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", 
																		".${"IP9_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", ".${"IP10_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", ".${"IP11_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", ".${"IP12_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", ".${"IP13_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", 
																		".${"IP14_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", ".${"IP15_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", ".${"IP16_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", ".${"IP17_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", ".${"IP18_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", ".${"IP19_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", 
																		".${"IP20_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", ".${"IP21_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", ".${"IP22_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", ".${"IP23_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", ".${"IP24_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", 
																		".${"IP25_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", ".${"IP26_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", ".${"IP27_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", ".${"IP28_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", ".${"IP29_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", 
																		".${"IP31_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", ".${"IP32_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", ".${"IP33_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", ".${"IP34_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", 
																		".${"V11_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", ".${"V12_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", ".${"V13_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", 
																		".${"V21_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", ".${"V22_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", ".${"V23_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", 
																		".${"V31_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", ".${"V32_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", ".${"V33_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", 
																		".${"BB1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", ".${"BB2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", ".${"BB3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.", 
																		".${"CIRCHOT_f".$id_form."_".$info_hotels[$i]["id_establiment"]}.",2023)");
		if ($query) $contador_inserts++;
	}
	echo "<br/><br/><br/>";
}



//GUARDAM ELS RESULTATS D'OUTLIERS I MIN-MAX DE CADA UN PER ELS RESULTATS PER USUARI
$query_limits = mysqli_query($mysqli,"INSERT INTO icirchot_ind_base_limits (
										exercici,
										bb1_p1_1_oi, bb1_p1_1_os, bb1_p1_2_oi, bb1_p1_2_os, bb1_p1_3_oi, bb1_p1_3_os, 
										bb1_p2_1_oi, bb1_p2_1_os, bb1_p2_2_oi, bb1_p2_2_os, bb1_p2_3_oi, bb1_p2_3_os, 
										bb1_p5_1_oi, bb1_p5_1_os, 
										bb1_p7_1_oi, bb1_p7_1_os, 
										bb1_p9_1_oi, bb1_p9_1_os,  
										bb1_p10_1_oi, bb1_p10_1_os, 
										bb2_p2_1_oi, bb2_p2_1_os, 
										bb2_p4_1_oi, bb2_p4_1_os, 
										bb2_p5_1_oi, bb2_p5_1_os,
										bb2_p6_1_oi, bb2_p6_1_os,
										bb2_p8_1_oi, bb2_p8_1_os, bb2_p8_2_oi, bb2_p8_2_os, bb2_p8_3_oi, bb2_p8_3_os, bb2_p8_4_oi, bb2_p8_4_os,
										bb2_p10_1_oi, bb2_p10_1_os, bb2_p10_2_oi, bb2_p10_2_os, bb2_p10_3_oi, bb2_p10_3_os, bb2_p10_4_oi, bb2_p10_4_os, bb2_p10_5_oi, bb2_p10_5_os, bb2_p10_6_oi, bb2_p10_6_os,  bb2_p10_res_oi, bb2_p10_res_os, bb2_p10_res2_oi, bb2_p10_res2_os,
										bb2_p11_1_oi, bb2_p11_1_os,
										bb3_p1_1_oi, bb3_p1_1_os, 
										bb3_p2_1_oi, bb3_p2_1_os, bb3_p2_2_oi, bb3_p2_2_os, bb3_p2_3_oi, bb3_p2_3_os, bb3_p2_4_oi, bb3_p2_4_os,
										bb3_p4_1_oi, bb3_p4_1_os, bb3_p4_2_oi, bb3_p4_2_os,
										bb3_p5_1_oi, bb3_p5_1_os,
										bb3_p7_1_oi, bb3_p7_1_os,
										bb3_p8_1_oi, bb3_p8_1_os,
										bb3_p9_1_oi, bb3_p9_1_os,
										bb3_p11_1_oi, bb3_p11_1_os, 
										i1_a_min, i1_a_max, i1_b_min, i1_b_max, i1_c_min, i1_c_max,
										i2_a_min, i2_a_max, i2_b_min, i2_b_max, i2_c_min, i2_c_max, 
										i3_min, i3_max, 
										i4_d_min, i4_d_max,
										i5_min, i5_max,
										i6_a_min, i6_a_max, i6_b_min, i6_b_max, i6_c_min, i6_c_max, i6_d_min, i6_d_max, i6_e_min, i6_e_max, i6_f_min, i6_f_max, i6_g_min, i6_g_max,
										i7_min, i7_max,
										i8_a_min, i8_a_max, i8_f_min, i8_f_max,
										i9_min, i9_max,
										i10_min, i10_max,
										i11_min, i11_max,
										i12_min, i12_max,
										i13_min, i13_max,
										i14_min, i14_max,
										i15_a_min, i15_a_max,
										i16_min, i16_max, 
										i17_e_min, i17_e_max, i17_f_min, i17_f_max,
										i18_min, i18_max,
										i19_a_min, i19_a_max, i19_b_min, i19_b_max, i19_c_min, i19_c_max, i19_d_min, i19_d_max,
										i20_a_min, i20_a_max, i20_b_min, i20_b_max, i20_c_min, i20_c_max, i20_d_min, i20_d_max,
										i21_a_min, i21_a_max, i21_b_min, i21_b_max, i21_c_min, i21_c_max, i21_d_min, i21_d_max, i21_e_min, i21_e_max, i21_f_min, i21_f_max,  i21_res_min, i21_res_max, i21_res2_min, i21_res2_max,
										i22_min, i22_max,
										i23_min, i23_max,
										i24_a_min, i24_a_max, i24_b_min, i24_b_max, i24_c_min, i24_c_max, i24_d_min, i24_d_max, 
										i25_min, i25_max,
										i26_a_min, i26_a_max, i26_b_min, i26_b_max,
										i27_min, i27_max,
										i28_min, i28_max,
										i29_min, i29_max,
										i31_min, i31_max,
										i32_min, i32_max,
										i33_min, i33_max,
										i34_min, i34_max) VALUES (
										2023,
										".$bb1_p1_1_outlierInf.", ".$bb1_p1_1_outlierSup.", ".$bb1_p1_2_outlierInf.", ".$bb1_p1_2_outlierSup.", ".$bb1_p1_3_outlierInf.", ".$bb1_p1_3_outlierSup.", 
										".$bb1_p2_1_outlierInf.", ".$bb1_p2_1_outlierSup.", ".$bb1_p2_2_outlierInf.", ".$bb1_p2_2_outlierSup.", ".$bb1_p2_3_outlierInf.", ".$bb1_p2_3_outlierSup.",
										".$bb1_p5_1_outlierInf.", ".$bb1_p5_1_outlierSup.",
										".$bb1_p7_1_outlierInf.", ".$bb1_p7_1_outlierSup.",
										".$bb1_p9_1_outlierInf.", ".$bb1_p9_1_outlierSup.",
										".$bb1_p10_1_outlierInf.", ".$bb1_p10_1_outlierSup.",
										".$bb2_p2_1_outlierInf.", ".$bb2_p2_1_outlierSup.",
										".$bb2_p4_1_outlierInf.", ".$bb2_p4_1_outlierSup.",
										".$bb2_p5_1_outlierInf.", ".$bb2_p5_1_outlierSup.",
										".$bb2_p6_1_outlierInf.", ".$bb2_p6_1_outlierSup.",
										".$bb2_p8_1_outlierInf.", ".$bb2_p8_1_outlierSup.", ".$bb2_p8_2_outlierInf.", ".$bb2_p8_2_outlierSup.", ".$bb2_p8_3_outlierInf.", ".$bb2_p8_3_outlierSup.", ".$bb2_p8_4_outlierInf.", ".$bb2_p8_4_outlierSup.",
										".$bb2_p10_1_outlierInf.", ".$bb2_p10_1_outlierSup.", ".$bb2_p10_2_outlierInf.", ".$bb2_p10_2_outlierSup.", ".$bb2_p10_3_outlierInf.", ".$bb2_p10_3_outlierSup.", ".$bb2_p10_4_outlierInf.", ".$bb2_p10_4_outlierSup.", ".$bb2_p10_5_outlierInf.", ".$bb2_p10_5_outlierSup.", ".$bb2_p10_6_outlierInf.", ".$bb2_p10_6_outlierSup.", ".$bb2_p10_res_outlierInf.", ".$bb2_p10_res_outlierSup.",".$bb2_p10_res2_outlierInf.", ".$bb2_p10_res2_outlierSup.",  
										".$bb2_p11_1_outlierInf.", ".$bb2_p11_1_outlierSup.",
										".$bb3_p1_1_outlierInf.", ".$bb3_p1_1_outlierSup.",
										".$bb3_p2_1_outlierInf.", ".$bb3_p2_1_outlierSup.", ".$bb3_p2_2_outlierInf.", ".$bb3_p2_2_outlierSup.", ".$bb3_p2_3_outlierInf.", ".$bb3_p2_3_outlierSup.", ".$bb3_p2_4_outlierInf.", ".$bb3_p2_4_outlierSup.",
										".$bb3_p4_1_outlierInf.", ".$bb3_p4_1_outlierSup.", ".$bb3_p4_2_outlierInf.", ".$bb3_p4_2_outlierSup.",
										".$bb3_p5_1_outlierInf.", ".$bb3_p5_1_outlierSup.",
										".$bb3_p7_1_outlierInf.", ".$bb3_p7_1_outlierSup.",
										".$bb3_p8_1_outlierInf.", ".$bb3_p8_1_outlierSup.", 
										".$bb3_p9_1_outlierInf.", ".$bb3_p9_1_outlierSup.", 
										".$bb3_p11_1_outlierInf.", ".$bb3_p11_1_outlierSup.",
										".min($array_i1_a).", ".max($array_i1_a).", ".min($array_i1_b).", ".max($array_i1_b).", ".min($array_i1_c).", ".max($array_i1_c).", 
										".min($array_i2_a).", ".max($array_i2_a).", ".min($array_i2_b).", ".max($array_i2_b).", ".min($array_i2_c).", ".max($array_i2_c).", 
										".min($array_i3).", ".max($array_i3).", 
										".min($array_i4_d).", ".max($array_i4_d).", 
										".min($array_i5).", ".max($array_i5).",
										".min($array_i6_a).", ".max($array_i6_a).", ".min($array_i6_b).", ".max($array_i6_b).", ".min($array_i6_c).", ".max($array_i6_c).", ".min($array_i6_d).", ".max($array_i6_d).", ".min($array_i6_e).", ".max($array_i6_e).", ".min($array_i6_f).", ".max($array_i6_f).", ".min($array_i6_g).", ".max($array_i6_g).", 
										".min($array_i7).", ".max($array_i7).",
										".min($array_i8_a).", ".max($array_i8_a).", ".min($array_i8_f).", ".max($array_i8_f).", 
										".min($array_i9).", ".max($array_i9).",
										".min($array_i10).", ".max($array_i10).",
										".min($array_i11).", ".max($array_i11).",
										".min($array_i12).", ".max($array_i12).",
										".min($array_i13).", ".max($array_i13).",
										".min($array_i14).", ".max($array_i14).",
										".min($array_i15_a).", ".max($array_i15_a).",
										".min($array_i16_1).", ".max($array_i16_1).",
										".min($array_i17_e).", ".max($array_i17_e).", ".min($array_i17_f).", ".max($array_i17_f).",
										".min($array_i18).", ".max($array_i18).",
										".(min($array_i19_a)==max($array_i19_a) ? (min($array_i19_a)-1) : min($array_i19_a)).", ".max($array_i19_a).", ".min($array_i19_b).", ".max($array_i19_b).", ".min($array_i19_c).", ".max($array_i19_c).", ".min($array_i19_d).", ".max($array_i19_d).",
										".min($array_i20_a).", ".max($array_i20_a).", ".min($array_i20_b).", ".max($array_i20_b).", ".min($array_i20_c).", ".max($array_i20_c).", ".min($array_i20_d).", ".max($array_i20_d).",
										".min($array_i21_a).", ".max($array_i21_a).", ".min($array_i21_b).", ".max($array_i21_b).", ".min($array_i21_c).", ".max($array_i21_c).", ".min($array_i21_d).", ".max($array_i21_d).", ".min($array_i21_e).", ".max($array_i21_e).", ".min($array_i21_f).", ".max($array_i21_f).", ".min($array_i21_final).", ".max($array_i21_final).", ".min($array_i21_final2).", ".max($array_i21_final2).", 
										".min($array_i22).", ".max($array_i22).",
										".min($array_i23).", ".max($array_i23).",
										".min($array_i24_a).", ".max($array_i24_a).", ".min($array_i24_b).", ".max($array_i24_b).", ".min($array_i24_c).", ".max($array_i24_c).", ".min($array_i24_d).", ".max($array_i24_d).",
										".min($array_i25).", ".max($array_i25).",
										".min($array_i26_a).", ".max($array_i26_a).", ".min($array_i26_b).", ".max($array_i26_b).",
										".min($array_i27).", ".max($array_i27).",
										".min($array_i28).", ".max($array_i28).",
										".min($array_i29).", ".max($array_i29).",
										".min($array_i31).", ".max($array_i31).",
										".min($array_i32).", ".max($array_i32).",
										".min($array_i33).", ".max($array_i33).",
										".min($array_i34).", ".max($array_i34).")");


										


//RESULTATS GLOBALS
$query_finals_total = mysqli_query($mysqli,"SELECT sum(IP1) as IP1, sum(IP2) as IP2, sum(IP3) as IP3, sum(IP4) as IP4, sum(IP5) as IP5,
											 sum(IP6a) as IP6a, sum(IP6b) as IP6b, sum(IP6c) as IP6c, sum(IP7) as IP7, sum(IP8) as IP8,
											 sum(IP9) as IP9, sum(IP10) as IP10, sum(IP11) as IP11, sum(IP12) as IP12, sum(IP13_2022) as IP13_2022,
											 sum(IP14) as IP14, sum(IP15) as IP15, sum(IP16) as IP16, sum(IP17) as IP17, sum(IP18_2022) as IP18_2022, sum(IP19) as IP19, 
											 sum(IP20) as IP20, sum(IP21) as IP21, sum(IP22) as IP22, sum(IP23) as IP23, sum(IP24) as IP24, 
											 sum(IP25) as IP25, sum(IP26) as IP26, sum(IP27) as IP27, sum(IP28) as IP28, sum(IP29) as IP29, 
											 sum(IP31) as IP31, sum(IP32) as IP32, sum(IP33) as IP33, sum(IP34) as IP34,
											 sum(V11) as V11, sum(V12) as V12, sum(V13) as V13, 
											 sum(V21) as V21, sum(V22) as V22, sum(V23) as V23, 
											 sum(V31) as V31, sum(V32) as V32, sum(V33) as V33, 
											 sum(BB1) as BB1, sum(BB2) as BB2, sum(BB3) as BB3, 
											 sum(iCIRCHOT) as iCIRCHOT, count(distinct id_form) as cadenes
										 FROM icirchot_ind_base WHERE tipus = 1 AND exercici = 2023");
$resultats_mitjana = mysqli_fetch_assoc($query_finals_total);

echo "<b>MITJANA ARTIMÈTICA DE LES X CADENES: <br/></b>";
$IP1_cadena =$resultats_mitjana["IP1"] / $resultats_mitjana["cadenes"];
$IP2_cadena =$resultats_mitjana["IP2"] / $resultats_mitjana["cadenes"];
$IP3_cadena =$resultats_mitjana["IP3"] / $resultats_mitjana["cadenes"];
$IP4_cadena =$resultats_mitjana["IP4"] / $resultats_mitjana["cadenes"];
$IP5_cadena =$resultats_mitjana["IP5"] / $resultats_mitjana["cadenes"];
$IP6a_cadena =$resultats_mitjana["IP6a"] / $resultats_mitjana["cadenes"];
$IP6b_cadena =$resultats_mitjana["IP6b"] / $resultats_mitjana["cadenes"];
$IP6c_cadena =$resultats_mitjana["IP6c"] / $resultats_mitjana["cadenes"];
$IP7_cadena =$resultats_mitjana["IP7"] / $resultats_mitjana["cadenes"];
$IP8_cadena =$resultats_mitjana["IP8"] / $resultats_mitjana["cadenes"];
$IP9_cadena =$resultats_mitjana["IP9"] / $resultats_mitjana["cadenes"];
$IP10_cadena =$resultats_mitjana["IP10"] / $resultats_mitjana["cadenes"];
$IP11_cadena =$resultats_mitjana["IP11"] / $resultats_mitjana["cadenes"];
$IP12_cadena =$resultats_mitjana["IP12"] / $resultats_mitjana["cadenes"];
$IP13_cadena =$resultats_mitjana["IP13_2022"] / $resultats_mitjana["cadenes"];
$IP14_cadena =$resultats_mitjana["IP14"] / $resultats_mitjana["cadenes"];
$IP15_cadena =$resultats_mitjana["IP15"] / $resultats_mitjana["cadenes"];
$IP16_cadena =$resultats_mitjana["IP16"] / $resultats_mitjana["cadenes"];
$IP18_cadena =$resultats_mitjana["IP18_2022"] / $resultats_mitjana["cadenes"];
$IP17_cadena =$resultats_mitjana["IP17"] / $resultats_mitjana["cadenes"];
$IP19_cadena =$resultats_mitjana["IP19"] / $resultats_mitjana["cadenes"];
$IP20_cadena =$resultats_mitjana["IP20"] / $resultats_mitjana["cadenes"];
$IP21_cadena =$resultats_mitjana["IP21"] / $resultats_mitjana["cadenes"];
$IP22_cadena =$resultats_mitjana["IP22"] / $resultats_mitjana["cadenes"];
$IP23_cadena =$resultats_mitjana["IP23"] / $resultats_mitjana["cadenes"];
$IP24_cadena =$resultats_mitjana["IP24"] / $resultats_mitjana["cadenes"];
$IP25_cadena =$resultats_mitjana["IP25"] / $resultats_mitjana["cadenes"];
$IP26_cadena =$resultats_mitjana["IP26"] / $resultats_mitjana["cadenes"];
$IP27_cadena =$resultats_mitjana["IP27"] / $resultats_mitjana["cadenes"];
$IP28_cadena =$resultats_mitjana["IP28"] / $resultats_mitjana["cadenes"];
$IP29_cadena =$resultats_mitjana["IP29"] / $resultats_mitjana["cadenes"];
$IP31_cadena =$resultats_mitjana["IP31"] / $resultats_mitjana["cadenes"];
$IP32_cadena =$resultats_mitjana["IP32"] / $resultats_mitjana["cadenes"];
$IP33_cadena =$resultats_mitjana["IP33"] / $resultats_mitjana["cadenes"];
$IP34_cadena =$resultats_mitjana["IP34"] / $resultats_mitjana["cadenes"];
$V11_cadena =$resultats_mitjana["V11"] / $resultats_mitjana["cadenes"];
$V12_cadena =$resultats_mitjana["V12"] / $resultats_mitjana["cadenes"];
$V13_cadena =$resultats_mitjana["V13"] / $resultats_mitjana["cadenes"];
$V21_cadena =$resultats_mitjana["V21"] / $resultats_mitjana["cadenes"];
$V22_cadena =$resultats_mitjana["V22"] / $resultats_mitjana["cadenes"];
$V23_cadena =$resultats_mitjana["V23"] / $resultats_mitjana["cadenes"];
$V31_cadena =$resultats_mitjana["V31"] / $resultats_mitjana["cadenes"];
$V32_cadena =$resultats_mitjana["V32"] / $resultats_mitjana["cadenes"];
$V33_cadena =$resultats_mitjana["V33"] / $resultats_mitjana["cadenes"];
$BB1_cadena =$resultats_mitjana["BB1"] / $resultats_mitjana["cadenes"];
$BB2_cadena =$resultats_mitjana["BB2"] / $resultats_mitjana["cadenes"];
$BB3_cadena =$resultats_mitjana["BB3"] / $resultats_mitjana["cadenes"];
$iCIRCHOT_cadena =$resultats_mitjana["iCIRCHOT"] / $resultats_mitjana["cadenes"];

echo "IP1: " . $IP1_cadena . "<br/>";
echo "IP2: " . $IP2_cadena . "<br/>";
echo "IP3: " . $IP3_cadena . "<br/>";
echo "IP4: " . $IP4_cadena . "<br/>";
echo "IP5: " . $IP5_cadena . "<br/>";
echo "IP6a: " . $IP6a_cadena . "<br/>";
echo "IP6b: " . $IP6b_cadena . "<br/>";
echo "IP6c: " . $IP6c_cadena . "<br/>";
echo "IP7: " . $IP7_cadena . "<br/>";
echo "IP8: " . $IP8_cadena . "<br/>";
echo "IP9: " . $IP9_cadena . "<br/>";
echo "IP10: " . $IP10_cadena . "<br/>";
echo "IP11: " . $IP11_cadena . "<br/>";
echo "IP12: " . $IP12_cadena . "<br/>";
echo "IP13: " . $IP13_cadena . "<br/>";
echo "IP14: " . $IP14_cadena . "<br/>";
echo "IP15: " . $IP15_cadena . "<br/>";
echo "IP16: " . $IP16_cadena . "<br/>";
echo "IP17: " . $IP17_cadena . "<br/>";
echo "IP18: " . $IP18_cadena . "<br/>";
echo "IP19: " . $IP19_cadena . "<br/>";
echo "IP20: " . $IP20_cadena . "<br/>";
echo "IP21: " . $IP21_cadena . "<br/>";
echo "IP22: " . $IP22_cadena . "<br/>";
echo "IP23: " . $IP23_cadena . "<br/>";
echo "IP24: " . $IP24_cadena . "<br/>";
echo "IP25: " . $IP25_cadena . "<br/>";
echo "IP26: " . $IP26_cadena . "<br/>";
echo "IP27: " . $IP27_cadena . "<br/>";
echo "IP28: " . $IP28_cadena . "<br/>";
echo "IP29: " . $IP29_cadena . "<br/>";
echo "IP31: " . $IP31_cadena . "<br/>";
echo "IP32: " . $IP32_cadena . "<br/>";
echo "IP33: " . $IP33_cadena . "<br/>";
echo "IP34: " . $IP34_cadena . "<br/>";
echo "V11: " . $V11_cadena . "<br/>";
echo "V12: " . $V12_cadena . "<br/>";
echo "V13: " . $V13_cadena . "<br/>";
echo "V21: " . $V21_cadena . "<br/>";
echo "V22: " . $V22_cadena . "<br/>";
echo "V23: " . $V23_cadena . "<br/>";
echo "V31: " . $V31_cadena . "<br/>";
echo "V32: " . $V32_cadena . "<br/>";
echo "V33: " . $V33_cadena . "<br/>";
echo "BB1: " . $BB1_cadena . "<br/>";
echo "BB2: " . $BB2_cadena . "<br/>";
echo "BB3: " . $BB3_cadena . "<br/>";
echo "iCIRCHOT: " . $iCIRCHOT_cadena . "<br/><br/><br/><br/>";

$query_final = mysqli_query($mysqli, "INSERT INTO icirchot_res_base (exercici, 
																	IP1, IP2, IP3, IP4, IP5,
																	IP6a, IP6b, IP6c, IP7, IP8,
																	IP9, IP10, IP11, IP12, IP13_2022,
																	IP14, IP15, IP16, IP17, IP18_2022, IP19,
																	IP20, IP21, IP22, IP23, IP24,
																	IP25, IP26, IP27, IP28, IP29,
																	IP31, IP32, IP33, IP34,
																	V11, V12, V13,
																	V21, V22, V23,
																	V31, V32, V33,
																	BB1, BB2, BB3,
																	iCIRCHOT) VALUES(
																	2023,
																	".$IP1_cadena.", ".$IP2_cadena.", ".$IP3_cadena.", ".$IP4_cadena.", ".$IP5_cadena.", 
																	".$IP6a_cadena.", ".$IP6b_cadena.", ".$IP6c_cadena.", ".$IP7_cadena.", ".$IP8_cadena.", 
																	".$IP9_cadena.", ".$IP10_cadena.", ".$IP11_cadena.", ".$IP12_cadena.", ".$IP13_cadena.",
																	".$IP14_cadena.", ".$IP15_cadena.", ".$IP16_cadena.", ".$IP17_cadena.", ".$IP18_cadena.", ".$IP19_cadena.", 
																	".$IP20_cadena.", ".$IP21_cadena.", ".$IP22_cadena.", ".$IP23_cadena.", ".$IP24_cadena.", 
																	".$IP25_cadena.", ".$IP26_cadena.", ".$IP27_cadena.", ".$IP28_cadena.", ".$IP29_cadena.",
																	".$IP31_cadena.",".$IP32_cadena.", ".$IP33_cadena.", ".$IP34_cadena.",
																	".$V11_cadena.", ".$V12_cadena.", ".$V13_cadena.", 
																	".$V21_cadena.", ".$V22_cadena.", ".$V23_cadena.", 
																	".$V31_cadena.", ".$V32_cadena.", ".$V33_cadena.", 
																	".$BB1_cadena.", ".$BB2_cadena.", ".$BB3_cadena.", 
																	".$iCIRCHOT_cadena.")");

?>