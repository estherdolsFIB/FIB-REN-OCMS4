<?php
include_once('../../config_impulsa/config_recursos.php');
//error_reporting(0);
$id_form = $_GET["id_form"];


$query_forms = mysqli_query($mysqli, "SELECT * FROM icirchot_form_usu WHERE id_form = ".$id_form." AND tipus = 1"); // 
$info_form = mysqli_fetch_assoc($query_forms);

//guardam l'exercici de cara a saber quants n'hi ha de la nova actualització
$query_update = mysqli_query($mysqli, "UPDATE icirchot_form_usu SET exercici = 2023 WHERE id_form = ".$id_form);

$query_limits = mysqli_query($mysqli,"SELECT * FROM icirchot_ind_base_limits WHERE exercici = 2023");
$info_limits = mysqli_fetch_assoc($query_limits);

//ELIMINAM CALCULS ANTERIORS
$query = mysqli_query($mysqli, "DELETE FROM icirchot_ind_usu WHERE id_form = ".$id_form);
	

${"bb2_p10_1_kg_f".$id_form}=0;
${"bb2_p10_2_kg_f".$id_form}=0;
${"bb2_p10_3_kg_f".$id_form}=0;
${"bb2_p10_4_kg_f".$id_form}=0;
${"bb2_p10_5_kg_f".$id_form}=0;
${"bb2_p10_6_kg_f".$id_form}=0;
${"bb2_p10_res_kg_f".$id_form}=0;
${"bb2_p10_res2_kg_f".$id_form}=0;

$query_hotels = mysqli_query($mysqli, "SELECT f.*, h.habitacions, h.pernoctacions FROM icirchot_form_usu f INNER JOIN icirchot_hotels_usu h on h.id = f.id_establiment WHERE f.tipus = 2 AND f.id_form = " . $id_form);
$info_hotels = array();
if (mysqli_num_rows($query_hotels)>0) {
	while ($row_hotel = mysqli_fetch_assoc($query_hotels)) {
		$info_hotels[] = $row_hotel;
	}
}

$query_companyia = mysqli_query($mysqli,"SELECT id_usuari, sum(habitacions) as habs, sum(pernoctacions) as perns FROM icirchot_hotels_usu WHERE id_form = " . $id_form . " group by id_usuari"); 


$info_companyia = mysqli_fetch_assoc($query_companyia);

${"bb1_p1_1_f".$id_form} = $info_form["bb1_p1_1"]; ${"bb1_p1_2_f".$id_form} = $info_form["bb1_p1_2"]; ${"bb1_p1_3_f".$id_form} = $info_form["bb1_p1_3"];
${"bb1_p2_1_f".$id_form} = $info_form["bb1_p2_1"]; ${"bb1_p2_2_f".$id_form} = $info_form["bb1_p2_2"]; ${"bb1_p2_3_f".$id_form} = $info_form["bb1_p2_3"]; 
${"bb1_p3_1_f".$id_form} = $info_form["bb1_p3_1"]; ${"bb1_p3_2_f".$id_form} = $info_form["bb1_p3_2"]; ${"bb1_p3_3_f".$id_form} = $info_form["bb1_p3_3"]; 
${"bb1_p3_4_f".$id_form} = $info_form["bb1_p3_4"]; ${"bb1_p3_5_f".$id_form} = $info_form["bb1_p3_5"];  
${"bb1_p4_1_f".$id_form} = $info_form["bb1_p4_1"]; ${"bb1_p4_2_f".$id_form} = $info_form["bb1_p4_2"]; ${"bb1_p4_3_f".$id_form} = $info_form["bb1_p4_3"]; 
${"bb1_p4_4_f".$id_form} = $info_form["bb1_p4_4"]; ${"bb1_p4_5_f".$id_form} = $info_form["bb1_p4_5"];
${"bb1_p5_1_f".$id_form} = $info_form["bb1_p5_1"];
${"bb1_p6_1_f".$id_form} = $info_form["bb1_p6_1"]; ${"bb1_p6_2_f".$id_form} = $info_form["bb1_p6_2"]; ${"bb1_p6_3_f".$id_form} = $info_form["bb1_p6_3"]; 
${"bb1_p6_4_f".$id_form} = $info_form["bb1_p6_4"]; ${"bb1_p6_5_f".$id_form} = $info_form["bb1_p6_5"]; ${"bb1_p6_6_f".$id_form} = $info_form["bb1_p6_6"]; 
${"bb1_p6_7_f".$id_form} = $info_form["bb1_p6_7"];
${"bb1_p7_1_f".$id_form} = $info_form["bb1_p7_1"];
${"bb1_p8_1_f".$id_form} = $info_form["bb1_p8_1"]; ${"bb1_p8_2_f".$id_form} = $info_form["bb1_p8_2"]; ${"bb1_p8_3_f".$id_form} = $info_form["bb1_p8_3"]; 	${"bb1_p8_4_f".$id_form} = $info_form["bb1_p8_4"]; ${"bb1_p8_5_f".$id_form} = $info_form["bb1_p8_5"]; ${"bb1_p8_6_f".$id_form} = $info_form["bb1_p8_6"];
${"bb1_p9_1_f".$id_form} = $info_form["bb1_p9_1"];
${"bb1_p10_1_f".$id_form} = ($info_form["bb1_p10_1"]=="" ? 120 : $info_form["bb1_p10_1"]); ${"bb1_p10_2_f".$id_form} = $info_form["bb1_p10_2"];


${"bb2_p1_1_f".$id_form} = $info_form["bb2_p1_1"]; ${"bb2_p1_2_f".$id_form} = $info_form["bb2_p1_2"]; ${"bb2_p1_3_f".$id_form} = $info_form["bb2_p1_3"]; 
${"bb2_p1_4_f".$id_form} = $info_form["bb2_p1_4"]; ${"bb2_p1_5_f".$id_form} = $info_form["bb2_p1_5"]; ${"bb2_p1_6_f".$id_form} = $info_form["bb2_p1_6"]; ${"bb2_p1_7_f".$id_form} = $info_form["bb2_p1_7"]; ${"bb2_p1_8_f".$id_form} = $info_form["bb2_p1_8"];
${"bb2_p2_1_f".$id_form} = $info_form["bb2_p2_1"];
${"bb2_p3_1_f".$id_form} = $info_form["bb2_p3_2022"];
${"bb2_p4_1_f".$id_form} = $info_form["bb2_p4_1"];
${"bb2_p5_1_f".$id_form} = $info_form["bb2_p5_1"] + $info_form["bb2_p5_3"];

${"bb2_p6_1_f".$id_form} = $info_form["bb2_p6_1"]; ${"bb2_p6_2_f".$id_form} = $info_form["bb2_p6_2"]; ${"bb2_p6_3_f".$id_form} = $info_form["bb2_p6_3"]; 

${"bb2_p7_1_f".$id_form} = $info_form["bb2_p7_1"]; ${"bb2_p7_2_f".$id_form} = $info_form["bb2_p7_2"]; ${"bb2_p7_3_f".$id_form} = $info_form["bb2_p7_3"]; 
${"bb2_p7_4_f".$id_form} = $info_form["bb2_p7_4"]; ${"bb2_p7_5_f".$id_form} = $info_form["bb2_p7_5"]; ${"bb2_p7_6_f".$id_form} = $info_form["bb2_p7_6"];

${"bb2_p8_1_f".$id_form} = $info_form["bb2_p8_1"]; ${"bb2_p8_2_f".$id_form} = $info_form["bb2_p8_2"]; ${"bb2_p8_3_f".$id_form} = $info_form["bb2_p8_3"]; 
${"bb2_p8_4_f".$id_form} = $info_form["bb2_p8_4"]; 

${"bb2_p9_1_f".$id_form} = $info_form["bb2_p9_1"]; ${"bb2_p9_2_f".$id_form} = $info_form["bb2_p9_2"]; ${"bb2_p9_3_f".$id_form} = $info_form["bb2_p9_3"]; 
${"bb2_p9_4_f".$id_form} = $info_form["bb2_p9_4"]; 

${"bb2_p10_1_f".$id_form} = $info_form["bb2_p10_1"]; ${"bb2_p10_2_f".$id_form} = $info_form["bb2_p10_2"]; ${"bb2_p10_3_f".$id_form} = $info_form["bb2_p10_3"]; ${"bb2_p10_4_f".$id_form} = $info_form["bb2_p10_4"]; ${"bb2_p10_5_f".$id_form} = $info_form["bb2_p10_5"]; ${"bb2_p10_6_f".$id_form} = $info_form["bb2_p10_6"]; 

${"bb2_p11_1_f".$id_form} = $info_form["bb2_p11_1"]; 

${"bb2_p12_1_f".$id_form} = $info_form["bb2_p12_1_2022"];

${"bb3_p1_1_f".$id_form} = $info_form["bb3_p1_1"]; ${"bb3_p1_2_f".$id_form} = $info_form["bb3_p1_2"]; ${"bb3_p1_3_f".$id_form} = $info_form["bb3_p1_3"]; 
${"bb3_p1_4_f".$id_form} = $info_form["bb3_p1_4"]; 

${"bb3_p2_1_f".$id_form} = $info_form["bb3_p2_1"]; ${"bb3_p2_2_f".$id_form} = $info_form["bb3_p2_2"]; ${"bb3_p2_3_f".$id_form} = $info_form["bb3_p2_3"]; 
${"bb3_p2_4_f".$id_form} = $info_form["bb3_p2_4"]; 

${"bb3_p3_1_f".$id_form} = $info_form["bb3_p3_1"]; ${"bb3_p3_2_f".$id_form} = $info_form["bb3_p3_2"]; ${"bb3_p3_3_f".$id_form} = $info_form["bb3_p3_3"]; 
${"bb3_p3_4_f".$id_form} = $info_form["bb3_p3_4"]; 


${"bb3_p4_1_f".$id_form} = $info_form["bb3_p4_1"]; ${"bb3_p4_2_f".$id_form} = $info_form["bb3_p4_2"]; 
${"bb3_p5_1_f".$id_form} = $info_form["bb3_p5_1"]; 

${"bb3_p6_1_f".$id_form} = $info_form["bb3_p6_1"];

${"bb3_p7_1_f".$id_form} = $info_form["bb3_p7_1"]; ${"bb3_p7_2_f".$id_form} = $info_form["bb3_p7_2"]; ${"bb3_p7_3_f".$id_form} = $info_form["bb3_p7_3"]; 

${"bb3_p8_1_f".$id_form} = $info_form["bb3_p8_1"]; ${"bb3_p8_2_f".$id_form} = $info_form["bb3_p8_2"]; ${"bb3_p8_3_f".$id_form} = $info_form["bb3_p8_3"]; 
${"bb3_p8_4_f".$id_form} = $info_form["bb3_p8_4"]; ${"bb3_p8_5_f".$id_form} = $info_form["bb3_p8_5"];


${"bb3_p9_1_f".$id_form} = $info_form["bb3_p9_1"]; ${"bb3_p9_2_f".$id_form} = $info_form["bb3_p9_2"]; ${"bb3_p9_3_f".$id_form} = $info_form["bb3_p9_3"]; 
${"bb3_p9_4_f".$id_form} = $info_form["bb3_p9_4"]; ${"bb3_p9_5_f".$id_form} = $info_form["bb3_p9_5"]; ${"bb3_p9_6_f".$id_form} = $info_form["bb3_p9_6"]; 
${"bb3_p9_7_f".$id_form} = $info_form["bb3_p9_7"]; 

${"bb3_p10_1_f".$id_form} = $info_form["bb3_p10_1"]; ${"bb3_p10_2_f".$id_form} = $info_form["bb3_p10_2"]; ${"bb3_p10_3_f".$id_form} = $info_form["bb3_p10_3"]; ${"bb3_p10_4_f".$id_form} = $info_form["bb3_p10_4"]; 

${"bb3_p11_1_f".$id_form} = $info_form["bb3_p11_1"]; 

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

	/*${"bb2_p10_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $info_hotels[$i]["bb2_p10_1"] + $info_hotels[$i]["bb2_p10_2"] + $info_hotels[$i]["bb2_p10_3"] + $info_hotels[$i]["bb2_p10_4"] + $info_hotels[$i]["bb2_p10_5"];
	${"bb2_p10_kg_f".$id_form} += ${"bb2_p10_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]};*/
	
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
	//${"bb2_p10_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb2_p10_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}+ ${"bb2_p10_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb2_p10_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb2_p10_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb2_p10_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb2_p10_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]})/$info_hotels[$i]["pernoctacions"];
	

	${"bb2_p10_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb2_p10_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb2_p10_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb2_p10_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb2_p10_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} +${"bb2_p10_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb2_p10_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
	${"bb2_p10_res2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb2_p10_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}== 0 ? 0 : ((${"bb2_p10_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb2_p10_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb2_p10_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb2_p10_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} +${"bb2_p10_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]})/${"bb2_p10_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));
	
	
	//echo "holaaa" . $info_hotels[$i]["id_establiment"] . "<br/>";
	//echo "Resultat: " .  ${"bb2_p10_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
	//echo "Resultat2: " .  ${"bb2_p10_res2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
	${"bb2_p10_1_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} += ${"bb2_p10_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
	${"bb2_p10_2_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} += ${"bb2_p10_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
	${"bb2_p10_3_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} += ${"bb2_p10_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
	${"bb2_p10_4_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} += ${"bb2_p10_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
	${"bb2_p10_5_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} += ${"bb2_p10_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
	${"bb2_p10_6_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} += ${"bb2_p10_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
		${"bb2_p10_res_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} += ${"bb2_p10_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
	

	${"bb2_p1_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = 0;
	if (${"bb2_p1_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) ${"bb2_p1_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}++;
	if (${"bb2_p1_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) ${"bb2_p1_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}++;
	if (${"bb2_p1_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) ${"bb2_p1_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}++;
	if (${"bb2_p1_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) ${"bb2_p1_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}++;
	if (${"bb2_p1_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) ${"bb2_p1_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}++;
	if (${"bb2_p1_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) ${"bb2_p1_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}++;
	if (${"bb2_p1_7_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) ${"bb2_p1_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}++;
	//if (${"bb2_p1_8_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) ${"bb2_p1_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}++;
	
	
	${"bb2_p12_1_f".$id_form} += ${"bb2_p12_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
	
	${"bb3_p9_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=null;
	
	if (strlen(${"bb3_p9_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]})>0 && strlen(${"bb3_p9_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]})>0 && strlen(${"bb3_p9_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]})>0 && strlen(${"bb3_p9_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]})>0 && strlen(${"bb3_p9_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]})>0 && strlen(${"bb3_p9_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]})>0 && strlen(${"bb3_p9_7_f".$id_form."_".$info_hotels[$i]["id_establiment"]})>0)
			${"bb3_p9_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"bb3_p9_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb3_p9_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb3_p9_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb3_p9_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb3_p9_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb3_p9_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"bb3_p9_7_f".$id_form."_".$info_hotels[$i]["id_establiment"]};

}



/************* PAS 2. DETECCIÓ D'OUTLIERS *************/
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


$bb1_p5_1_outlierInf = $info_limits["bb1_p5_1_oi"];
$bb1_p5_1_outlierSup = $info_limits["bb1_p5_1_os"];


$bb1_p7_1_outlierInf = $info_limits["bb1_p7_1_oi"];
$bb1_p7_1_outlierSup = $info_limits["bb1_p7_1_os"];


$bb1_p9_1_outlierInf = $info_limits["bb1_p9_1_oi"];
$bb1_p9_1_outlierSup = $info_limits["bb1_p9_1_os"];


$bb1_p10_1_outlierInf = $info_limits["bb1_p10_1_oi"];
$bb1_p10_1_outlierSup = $info_limits["bb1_p10_1_os"];


$bb2_p2_1_outlierInf = $info_limits["bb2_p2_1_oi"];
$bb2_p2_1_outlierSup = $info_limits["bb2_p2_1_os"];


$bb2_p4_1_outlierInf = $info_limits["bb2_p4_1_oi"];
$bb2_p4_1_outlierSup = $info_limits["bb2_p4_1_os"];


$bb2_p5_1_outlierInf = $info_limits["bb2_p5_1_oi"];
$bb2_p5_1_outlierSup = $info_limits["bb2_p5_1_os"];

/*$bb2_p5_2_outlierInf = $info_limits["bb2_p5_2_oi"];
$bb2_p5_2_outlierSup = $info_limits["bb2_p5_2_os"];

$bb2_p5_3_outlierInf = $info_limits["bb2_p5_3_oi"];
$bb2_p5_3_outlierSup = $info_limits["bb2_p5_3_os"];

$bb2_p5_4_outlierInf = $info_limits["bb2_p5_4_oi"];
$bb2_p5_4_outlierSup = $info_limits["bb2_p5_4_os"];*/


$bb2_p6_1_outlierInf = $info_limits["bb2_p6_1_oi"];
$bb2_p6_1_outlierSup = $info_limits["bb2_p6_1_os"];


$bb2_p8_1_outlierInf = $info_limits["bb2_p8_1_oi"];
$bb2_p8_1_outlierSup = $info_limits["bb2_p8_1_os"];

$bb2_p8_2_outlierInf = $info_limits["bb2_p8_2_oi"];
$bb2_p8_2_outlierSup = $info_limits["bb2_p8_2_os"];

$bb2_p8_3_outlierInf = $info_limits["bb2_p8_3_oi"];
$bb2_p8_3_outlierSup = $info_limits["bb2_p8_3_os"];

$bb2_p8_4_outlierInf = $info_limits["bb2_p8_4_oi"];
$bb2_p8_4_outlierSup = $info_limits["bb2_p8_4_os"];


$bb2_p10_1_outlierInf = $info_limits["bb2_p10_1_oi"];
$bb2_p10_1_outlierSup = $info_limits["bb2_p10_1_os"];
$bb2_p10_2_outlierInf = $info_limits["bb2_p10_2_oi"];
$bb2_p10_2_outlierSup = $info_limits["bb2_p10_2_os"];
$bb2_p10_3_outlierInf = $info_limits["bb2_p10_3_oi"];
$bb2_p10_3_outlierSup = $info_limits["bb2_p10_3_os"];
$bb2_p10_4_outlierInf = $info_limits["bb2_p10_4_oi"];
$bb2_p10_4_outlierSup = $info_limits["bb2_p10_4_os"];
$bb2_p10_5_outlierInf = $info_limits["bb2_p10_5_oi"];
$bb2_p10_5_outlierSup = $info_limits["bb2_p10_5_os"];
$bb2_p10_6_outlierInf = $info_limits["bb2_p10_6_oi"];
$bb2_p10_6_outlierSup = $info_limits["bb2_p10_6_os"];
$bb2_p10_res_outlierInf = $info_limits["bb2_p10_res_oi"];
$bb2_p10_res_outlierSup = $info_limits["bb2_p10_res_os"];
$bb2_p10_res2_outlierInf = $info_limits["bb2_p10_res2_oi"];
$bb2_p10_res2_outlierSup = $info_limits["bb2_p10_res2_os"];


$bb2_p11_1_outlierInf = $info_limits["bb2_p11_1_oi"];
$bb2_p11_1_outlierSup = $info_limits["bb2_p11_1_os"];


/*$bb2_p12_1_outlierInf = $info_limits["bb2_p12_1_2022_oi"];
$bb2_p12_1_outlierSup = $info_limits["bb2_p12_1_2022_os"];*/


$bb3_p1_1_outlierInf = $info_limits["bb3_p1_1_oi"];
$bb3_p1_1_outlierSup = $info_limits["bb3_p1_1_os"];


$bb3_p2_1_outlierInf = $info_limits["bb3_p2_1_oi"];
$bb3_p2_1_outlierSup = $info_limits["bb3_p2_1_os"];

$bb3_p2_2_outlierInf = $info_limits["bb3_p2_2_oi"];
$bb3_p2_2_outlierSup = $info_limits["bb3_p2_2_os"];

$bb3_p2_3_outlierInf = $info_limits["bb3_p2_3_oi"];
$bb3_p2_3_outlierSup = $info_limits["bb3_p2_3_os"];

$bb3_p2_4_outlierInf = $info_limits["bb3_p2_4_oi"];
$bb3_p2_4_outlierSup = $info_limits["bb3_p2_4_os"];


$bb3_p4_1_outlierInf = $info_limits["bb3_p4_1_oi"];
$bb3_p4_1_outlierSup = $info_limits["bb3_p4_1_os"];

$bb3_p4_2_outlierInf = $info_limits["bb3_p4_2_oi"];
$bb3_p4_2_outlierSup = $info_limits["bb3_p4_2_os"];


$bb3_p5_1_outlierInf = $info_limits["bb3_p5_1_oi"];
$bb3_p5_1_outlierSup = $info_limits["bb3_p5_1_os"];


$bb3_p7_1_outlierInf = $info_limits["bb3_p7_1_oi"];
$bb3_p7_1_outlierSup = $info_limits["bb3_p7_1_os"];


$bb3_p8_1_outlierInf = $info_limits["bb3_p8_1_oi"];
$bb3_p8_1_outlierSup = $info_limits["bb3_p8_1_os"];


$bb3_p9_1_outlierInf = $info_limits["bb3_p9_1_oi"];
$bb3_p9_1_outlierSup = $info_limits["bb3_p9_1_os"];


$bb3_p11_1_outlierInf = $info_limits["bb3_p11_1_oi"];
$bb3_p11_1_outlierSup = $info_limits["bb3_p11_1_os"];


//echo "RESULTATS DESPRÉS D'OUTLIERS: <br/><br/>";

//echo "<b>FORMULARI: " . $id_form . "</b><br/>";

if (${"bb1_p1_1_f".$id_form}<$bb1_p1_1_outlierInf) ${"bb1_p1_1_f".$id_form} = $bb1_p1_1_outlierInf;
elseif (${"bb1_p1_1_f".$id_form}>$bb1_p1_1_outlierSup) ${"bb1_p1_1_f".$id_form} = $bb1_p1_1_outlierSup;
if (${"bb1_p1_2_f".$id_form}<$bb1_p1_2_outlierInf) ${"bb1_p1_2_f".$id_form} = $bb1_p1_2_outlierInf;
elseif (${"bb1_p1_2_f".$id_form}>$bb1_p1_2_outlierSup) ${"bb1_p1_2_f".$id_form} = $bb1_p1_2_outlierSup;
if (${"bb1_p1_3_f".$id_form}<$bb1_p1_3_outlierInf) ${"bb1_p1_3_f".$id_form} = $bb1_p1_3_outlierInf;
elseif (${"bb1_p1_3_f".$id_form}>$bb1_p1_3_outlierSup) ${"bb1_p1_3_f".$id_form} = $bb1_p1_3_outlierSup;

//echo "BB1_P1: " . ${"bb1_p1_1_f".$id_form} . " // " . ${"bb1_p1_2_f".$id_form} . " // " . ${"bb1_p1_3_f".$id_form} . "<br/>";

if (${"bb1_p2_1_f".$id_form}<$bb1_p2_1_outlierInf) ${"bb1_p2_1_f".$id_form} = $bb1_p2_1_outlierInf;
elseif (${"bb1_p2_1_f".$id_form}>$bb1_p2_1_outlierSup) ${"bb1_p2_1_f".$id_form} = $bb1_p2_1_outlierSup;
if (${"bb1_p2_2_f".$id_form}<$bb1_p2_2_outlierInf) ${"bb1_p2_2_f".$id_form} = $bb1_p2_2_outlierInf;
elseif (${"bb1_p2_2_f".$id_form}>$bb1_p2_2_outlierSup) ${"bb1_p2_2_f".$id_form} = $bb1_p2_2_outlierSup;
if (${"bb1_p2_3_f".$id_form}<$bb1_p2_3_outlierInf) ${"bb1_p2_3_f".$id_form} = $bb1_p2_3_outlierInf;
elseif (${"bb1_p2_3_f".$id_form}>$bb1_p2_3_outlierSup) ${"bb1_p2_3_f".$id_form} = $bb1_p2_3_outlierSup;

//echo "BB1_P2: " . ${"bb1_p2_1_f".$id_form} . " // " . ${"bb1_p2_2_f".$id_form} . " // " . ${"bb1_p2_3_f".$id_form} . "<br/>";

if (${"bb1_p5_1_f".$id_form}<$bb1_p5_1_outlierInf) ${"bb1_p5_1_f".$id_form} = $bb1_p5_1_outlierInf;
elseif (${"bb1_p5_1_f".$id_form}>$bb1_p5_1_outlierSup) ${"bb1_p5_1_f".$id_form} = $bb1_p5_1_outlierSup;

//echo "BB1_P5: " . ${"bb1_p5_1_f".$id_form} . "<br/>";

if (${"bb1_p7_1_f".$id_form}<$bb1_p7_1_outlierInf) ${"bb1_p7_1_f".$id_form} = $bb1_p7_1_outlierInf;
elseif (${"bb1_p7_1_f".$id_form}>$bb1_p7_1_outlierSup) ${"bb1_p7_1_f".$id_form} = $bb1_p7_1_outlierSup;

//echo "BB1_P7: " . ${"bb1_p7_1_f".$id_form} . "<br/>";

if (${"bb1_p9_1_f".$id_form}<$bb1_p9_1_outlierInf) ${"bb1_p9_1_f".$id_form} = $bb1_p9_1_outlierInf;
elseif (${"bb1_p9_1_f".$id_form}>$bb1_p9_1_outlierSup) ${"bb1_p9_1_f".$id_form} = $bb1_p9_1_outlierSup;

//echo "BB1_P9: " . ${"bb1_p9_1_f".$id_form} . "<br/>";

if (${"bb1_p10_1_f".$id_form}<$bb1_p10_1_outlierInf) ${"bb1_p10_1_f".$id_form} = $bb1_p10_1_outlierInf;
elseif (${"bb1_p10_1_f".$id_form}>$bb1_p10_1_outlierSup) ${"bb1_p10_1_f".$id_form} = $bb1_p10_1_outlierSup;

//echo "BB1_P10: " . ${"bb1_p10_1_f".$id_form} . "<br/>";

/*if (${"bb2_p2_1_f".$id_form}<$bb2_p2_1_outlierInf) ${"bb2_p2_1_f".$id_form} = $bb2_p2_1_outlierInf;
elseif (${"bb2_p2_1_f".$id_form}>$bb2_p2_1_outlierSup) ${"bb2_p2_1_f".$id_form} = $bb2_p2_1_outlierSup;*/

//echo "BB2_P2: " . ${"bb2_p2_1_f".$id_form} . "<br/>";

if (${"bb2_p4_1_f".$id_form}<$bb2_p4_1_outlierInf) ${"bb2_p4_1_f".$id_form} = $bb2_p4_1_outlierInf;
elseif (${"bb2_p4_1_f".$id_form}>$bb2_p4_1_outlierSup) ${"bb2_p4_1_f".$id_form} = $bb2_p4_1_outlierSup;

//echo "BB2_P4: " . ${"bb2_p4_1_f".$id_form} . "<br/>";

if (${"bb2_p5_1_f".$id_form}<$bb2_p5_1_outlierInf) ${"bb2_p5_1_f".$id_form} = $bb2_p5_1_outlierInf;
elseif (${"bb2_p5_1_f".$id_form}>$bb2_p5_1_outlierSup) ${"bb2_p5_1_f".$id_form} = $bb2_p5_1_outlierSup;
/*if (${"bb2_p5_2_f".$id_form}<$bb2_p5_2_outlierInf) ${"bb2_p5_2_f".$id_form} = $bb2_p5_2_outlierInf;
elseif (${"bb2_p5_2_f".$id_form}>$bb2_p5_2_outlierSup) ${"bb2_p5_2_f".$id_form} = $bb2_p5_2_outlierSup;
if (${"bb2_p5_3_f".$id_form}<$bb2_p5_3_outlierInf) ${"bb2_p5_3_f".$id_form} = $bb2_p5_3_outlierInf;
elseif (${"bb2_p5_3_f".$id_form}>$bb2_p5_3_outlierSup) ${"bb2_p5_3_f".$id_form} = $bb2_p5_3_outlierSup;
if (${"bb2_p5_4_f".$id_form}<$bb2_p5_4_outlierInf) ${"bb2_p5_4_f".$id_form} = $bb2_p5_4_outlierInf;
elseif (${"bb2_p5_4_f".$id_form}>$bb2_p5_4_outlierSup) ${"bb2_p5_4_f".$id_form} = $bb2_p5_4_outlierSup;*/

//echo "BB2_P5: " . ${"bb2_p5_1_f".$id_form} . " // " . ${"bb2_p5_2_f".$id_form} . " // " . ${"bb2_p5_3_f".$id_form} . " // " . ${"bb2_p5_4_f".$id_form} . " // " . "<br/>";

if (${"bb2_p8_1_f".$id_form}<$bb2_p8_1_outlierInf) ${"bb2_p8_1_f".$id_form} = $bb2_p8_1_outlierInf;
elseif (${"bb2_p8_1_f".$id_form}>$bb2_p8_1_outlierSup) ${"bb2_p8_1_f".$id_form} = $bb2_p8_1_outlierSup;
if (${"bb2_p8_2_f".$id_form}<$bb2_p8_2_outlierInf) ${"bb2_p8_2_f".$id_form} = $bb2_p8_2_outlierInf;
elseif (${"bb2_p8_2_f".$id_form}>$bb2_p8_2_outlierSup) ${"bb2_p8_2_f".$id_form} = $bb2_p8_2_outlierSup;
if (${"bb2_p8_3_f".$id_form}<$bb2_p8_3_outlierInf) ${"bb2_p8_3_f".$id_form} = $bb2_p8_3_outlierInf;
elseif (${"bb2_p8_3_f".$id_form}>$bb2_p8_3_outlierSup) ${"bb2_p8_3_f".$id_form} = $bb2_p8_3_outlierSup;
if (${"bb2_p8_4_f".$id_form}<$bb2_p8_4_outlierInf) ${"bb2_p8_4_f".$id_form} = $bb2_p8_4_outlierInf;
elseif (${"bb2_p8_4_f".$id_form}>$bb2_p8_4_outlierSup) ${"bb2_p8_4_f".$id_form} = $bb2_p8_4_outlierSup;


//echo "BB2_P8: " . ${"bb2_p8_1_f".$id_form} . " // " . ${"bb2_p8_2_f".$id_form} . " // " . ${"bb2_p8_3_f".$id_form} . " // " . ${"bb2_p8_4_f".$id_form} . "<br/>";

if (${"bb3_p1_res_f".$id_form}<$bb3_p1_1_outlierInf) ${"bb3_p1_res_f".$id_form} = $bb3_p1_1_outlierInf;
elseif (${"bb3_p1_res_f".$id_form}>$bb3_p1_1_outlierSup) ${"bb3_p1_res_f".$id_form} = $bb3_p1_1_outlierSup;

//echo "BB3_P1: " . ${"bb3_p1_res_f".$id_form} . "<br/>";

if (${"bb3_p2_1_f".$id_form}<$bb3_p2_1_outlierInf) ${"bb3_p2_1_f".$id_form} = $bb3_p2_1_outlierInf;
elseif (${"bb3_p2_1_f".$id_form}>$bb3_p2_1_outlierSup) ${"bb3_p2_1_f".$id_form} = $bb3_p2_1_outlierSup;
if (${"bb3_p2_2_f".$id_form}<$bb3_p2_2_outlierInf) ${"bb3_p2_2_f".$id_form} = $bb3_p2_2_outlierInf;
elseif (${"bb3_p2_2_f".$id_form}>$bb3_p2_2_outlierSup) ${"bb3_p2_2_f".$id_form} = $bb3_p2_2_outlierSup;
if (${"bb3_p2_3_f".$id_form}<$bb3_p2_3_outlierInf) ${"bb3_p2_3_f".$id_form} = $bb3_p2_3_outlierInf;
elseif (${"bb3_p2_3_f".$id_form}>$bb3_p2_3_outlierSup) ${"bb3_p2_3_f".$id_form} = $bb3_p2_3_outlierSup;
if (${"bb3_p2_4_f".$id_form}<$bb3_p2_4_outlierInf) ${"bb3_p2_4_f".$id_form} = $bb3_p2_4_outlierInf;
elseif (${"bb3_p2_4_f".$id_form}>$bb3_p2_4_outlierSup) ${"bb3_p2_4_f".$id_form} = $bb3_p2_4_outlierSup;

//echo "BB3_P2: " . ${"bb3_p2_1_f".$id_form} . " // " . ${"bb3_p2_2_f".$id_form} . " // " . ${"bb3_p2_3_f".$id_form} . " // " . ${"bb3_p2_4_f".$id_form} . "<br/>";

if (${"bb3_p4_1_f".$id_form}<$bb3_p4_1_outlierInf) ${"bb3_p4_1_f".$id_form} = $bb3_p4_1_outlierInf;
elseif (${"bb3_p4_1_f".$id_form}>$bb3_p4_1_outlierSup) ${"bb3_p4_1_f".$id_form} = $bb3_p4_1_outlierSup;
if (${"bb3_p4_2_f".$id_form}<$bb3_p4_2_outlierInf) ${"bb3_p4_2_f".$id_form} = $bb3_p4_2_outlierInf;
elseif (${"bb3_p4_2_f".$id_form}>$bb3_p4_2_outlierSup) ${"bb3_p4_2_f".$id_form} = $bb3_p4_2_outlierSup;

//echo "BB3_P4: " . ${"bb3_p4_1_f".$id_form} . " // " . ${"bb3_p4_2_f".$id_form} . "<br/>";

if (${"bb3_p5_1_f".$id_form}<$bb3_p5_1_outlierInf) ${"bb3_p5_1_f".$id_form} = $bb3_p5_1_outlierInf;
elseif (${"bb3_p5_1_f".$id_form}>$bb3_p5_1_outlierSup) ${"bb3_p5_1_f".$id_form} = $bb3_p5_1_outlierSup;

//echo "BB3_P5: " . ${"bb3_p5_1_f".$id_form} . "<br/>";

if (${"bb3_p7_res_f".$id_form}<$bb3_p7_1_outlierInf) ${"bb3_p7_res_f".$id_form} = $bb3_p7_1_outlierInf;
elseif (${"bb3_p7_res_f".$id_form}>$bb3_p7_1_outlierSup) ${"bb3_p7_res_f".$id_form} = $bb3_p7_1_outlierSup;

//echo "BB3_P7: " . ${"bb3_p7_res_f".$id_form} . "<br/>";

if (${"bb3_p8_res_f".$id_form}<$bb3_p8_1_outlierInf) ${"bb3_p8_res_f".$id_form} = $bb3_p8_1_outlierInf;
elseif (${"bb3_p8_res_f".$id_form}>$bb3_p8_1_outlierSup) ${"bb3_p8_res_f".$id_form} = $bb3_p8_1_outlierSup;

//echo "BB3_P8: " . ${"bb3_p8_res_f".$id_form} . "<br/>";

if (${"bb3_p9_res_f".$id_form}<$bb3_p9_1_outlierInf) ${"bb3_p9_res_f".$id_form} = $bb3_p9_1_outlierInf;
elseif (${"bb3_p9_res_f".$id_form}>$bb3_p9_1_outlierSup) ${"bb3_p9_res_f".$id_form} = $bb3_p9_1_outlierSup;

//echo "BB3_P9: " . ${"bb3_p9_res_f".$id_form} . "<br/>";

if (${"bb3_p11_1_f".$id_form}<$bb3_p11_1_outlierInf) ${"bb3_p11_1_f".$id_form} = $bb3_p11_1_outlierInf;
elseif (${"bb3_p11_1_f".$id_form}>$bb3_p11_1_outlierSup) ${"bb3_p11_1_f".$id_form} = $bb3_p11_1_outlierSup;

//echo "BB3_P11: " . ${"bb3_p11_1_f".$id_form} . "<br/>";


for ($i=0; $i<count($info_hotels); $i++){		
	//echo "<b>           Establiment --> " . $info_hotels[$i]["id_establiment"] . "</b><br/>";

	if (!empty(${"bb1_p2_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) && ${"bb1_p2_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb1_p2_1_outlierInf) ${"bb1_p2_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb1_p2_1_outlierInf;
	elseif (!empty(${"bb1_p2_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) && ${"bb1_p2_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb1_p2_1_outlierSup) ${"bb1_p2_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb1_p2_1_outlierSup;
	if (!empty(${"bb1_p2_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) && ${"bb1_p2_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb1_p2_2_outlierInf) ${"bb1_p2_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb1_p2_2_outlierInf;
	elseif (!empty(${"bb1_p2_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) && ${"bb1_p2_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb1_p2_2_outlierSup) ${"bb1_p2_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb1_p2_2_outlierSup;
	if (!empty(${"bb1_p2_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) && ${"bb1_p2_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb1_p2_3_outlierInf) ${"bb1_p2_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb1_p2_3_outlierInf;
	elseif (!empty(${"bb1_p2_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) && ${"bb1_p2_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb1_p2_3_outlierSup) ${"bb1_p2_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb1_p2_3_outlierSup;

	//echo "BB1_P2: " . ${"bb1_p2_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"bb1_p2_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"bb1_p2_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	/*if (${"bb2_p6_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb2_p6_1_outlierInf) ${"bb2_p6_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb2_p6_1_outlierInf;
	elseif (${"bb2_p6_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb2_p6_1_outlierSup) ${"bb2_p6_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb2_p6_1_outlierSup;*/

	//echo "BB2_P6: " . ${"bb2_p6_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";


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
	if (${"bb2_p10_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb2_p10_6_outlierInf) ${"bb2_p10_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb2_p10_6_outlierInf;
	elseif (${"bb2_p10_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb2_p10_6_outlierSup) ${"bb2_p10_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb2_p10_6_outlierSup;
		
		if (${"bb2_p10_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb2_p10_res_outlierInf) ${"bb2_p10_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb2_p10_res_outlierInf;
		elseif (${"bb2_p10_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb2_p10_res_outlierSup) ${"bb2_p10_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb2_p10_res_outlierSup;
		
		if (${"bb2_p10_res2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb2_p10_res2_outlierInf) ${"bb2_p10_res2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb2_p10_res2_outlierInf;
		elseif (${"bb2_p10_res2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb2_p10_res2_outlierSup) ${"bb2_p10_res2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb2_p10_res2_outlierSup;

	//echo "BB2_P10: " . ${"bb2_p10_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " .  ${"bb2_p10_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"bb2_p10_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"bb2_p10_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"bb2_p10_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	if (${"bb2_p11_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb2_p11_1_outlierInf) ${"bb2_p11_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb2_p11_1_outlierInf;
	elseif (${"bb2_p11_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb2_p11_1_outlierSup) ${"bb2_p11_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb2_p11_1_outlierSup;

	//echo "BB2_P11: " . ${"bb2_p11_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	if (${"bb3_p2_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb3_p2_1_outlierInf) ${"bb3_p2_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb3_p2_1_outlierInf;
	elseif (${"bb3_p2_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb3_p2_1_outlierSup) ${"bb3_p2_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb3_p2_1_outlierSup;
	if (${"bb3_p2_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb3_p2_2_outlierInf) ${"bb3_p2_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb3_p2_2_outlierInf;
	elseif (${"bb3_p2_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb3_p2_2_outlierSup) ${"bb3_p2_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb3_p2_2_outlierSup;
	if (${"bb3_p2_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb3_p2_3_outlierInf) ${"bb3_p2_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb3_p2_3_outlierInf;
	elseif (${"bb3_p2_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb3_p2_3_outlierSup) ${"bb3_p2_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb3_p2_3_outlierSup;
	if (${"bb3_p2_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb3_p2_4_outlierInf) ${"bb3_p2_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb3_p2_4_outlierInf;
	elseif (${"bb3_p2_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb3_p2_4_outlierSup) ${"bb3_p2_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb3_p2_4_outlierSup;

	//echo "BB3_P2: " . ${"bb3_p2_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"bb3_p2_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"bb3_p2_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"bb3_p2_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	if (${"bb3_p9_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$bb3_p9_1_outlierInf && strlen(${"bb3_p9_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]})>0) ${"bb3_p9_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb3_p9_1_outlierInf;
		elseif (${"bb3_p9_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$bb3_p9_1_outlierSup && strlen(${"bb3_p9_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]})>0) ${"bb3_p9_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = $bb3_p9_1_outlierSup;
	
		//echo "BB3_P9: " . ${"bb3_p9_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
}
//echo "<br/><br/><br/>";





//echo "RESULTATS DESPRÉS D'ESTANDARITZAR: <br/><br/>";

/***variables per calcular agregats cadena **/
${"array_valors_i11_f" . $id_form}= array(); ${"array_valors_i13_f" . $id_form} = array(); ${"array_valors_i16_f" . $id_form} = array();  ${"array_valors_i18_f" . $id_form} = array(); 
${"array_kg_i21_a_f" . $id_form} = array(); ${"array_kg_i21_b_f" . $id_form} = array(); ${"array_kg_i21_c_f" . $id_form} = array(); ${"array_kg_i21_d_f" . $id_form} = array(); ${"array_kg_i21_e_f" . $id_form} = array();  ${"array_kg_i21_res_f" . $id_form} = array();   ${"array_kg_i21_res2_f" . $id_form} = array(); 
${"array_valors_i22_f" . $id_form} = array();

//echo "<b>FORMULARI: " . $id_form . "</b><br/>";

$query_hotels = mysqli_query($mysqli, "SELECT * FROM icirchot_form_usu WHERE tipus = 2 AND id_form = " . $id_form);
$info_hotels = array();
if (mysqli_num_rows($query_hotels)>0) {
	while ($row_hotel = mysqli_fetch_assoc($query_hotels)) {
		$info_hotels[] = $row_hotel;
	}
}

${"i1_a_f".$id_form} = (($info_limits["i1_a_max"] - $info_limits["i1_a_min"])==0 ? 100 : (${"bb1_p1_1_f".$id_form} - $info_limits["i1_a_min"]) / ($info_limits["i1_a_max"] - $info_limits["i1_a_min"])*100);
${"i1_b_f".$id_form} = (($info_limits["i1_b_max"] - $info_limits["i1_b_min"])==0 ? 100 : (${"bb1_p1_2_f".$id_form} - $info_limits["i1_b_min"]) / ($info_limits["i1_b_max"] - $info_limits["i1_b_min"])*100);
${"i1_c_f".$id_form} = (($info_limits["i1_c_max"] - $info_limits["i1_c_min"])==0 ? 100 : (${"bb1_p1_3_f".$id_form} - $info_limits["i1_c_min"]) / ($info_limits["i1_c_max"] - $info_limits["i1_c_min"])*100);


${"i1_a_f".$id_form} = (${"bb1_p1_1_f".$id_form}<$info_limits["i1_a_min"] ? 0 : ((${"bb1_p1_1_f".$id_form}>$info_limits["i1_a_max"]) ? 100 : ${"i1_a_f".$id_form}));
${"i1_b_f".$id_form} = (${"bb1_p1_2_f".$id_form}<$info_limits["i1_b_min"] ? 0 : ((${"bb1_p1_2_f".$id_form}>$info_limits["i1_b_max"]) ? 100 : ${"i1_b_f".$id_form}));
${"i1_c_f".$id_form} = (${"bb1_p1_3_f".$id_form}<$info_limits["i1_c_min"] ? 0 : ((${"bb1_p1_3_f".$id_form}>$info_limits["i1_c_max"]) ? 100 : ${"i1_c_f".$id_form}));
//echo "I1 · BB1_P1: " . ${"i1_a_f".$id_form} . " // " . ${"i1_b_f".$id_form} . " // " . ${"i1_c_f".$id_form} . "<br/>";

${"i2_a_f".$id_form} = (($info_limits["i2_a_max"] - $info_limits["i2_a_min"])==0 ? 100 : (${"bb1_p2_1_f".$id_form} - $info_limits["i2_a_min"]) / ($info_limits["i2_a_max"] - $info_limits["i2_a_min"])*100);
${"i2_b_f".$id_form} = (($info_limits["i2_b_max"] - $info_limits["i2_b_min"])==0 ? 100 : (${"bb1_p2_2_f".$id_form} - $info_limits["i2_b_min"]) / ($info_limits["i2_b_max"] - $info_limits["i2_b_min"])*100);
${"i2_c_f".$id_form} = (($info_limits["i2_c_max"] - $info_limits["i2_c_min"])==0 ? 100 : (${"bb1_p2_3_f".$id_form} - $info_limits["i2_c_min"]) / ($info_limits["i2_c_max"] - $info_limits["i2_c_min"])*100);

${"i2_a_f".$id_form} = (${"bb1_p2_1_f".$id_form}<$info_limits["i2_a_min"] ? 0 : ((${"bb1_p2_1_f".$id_form}>$info_limits["i2_a_max"]) ? 100 : ${"i2_a_f".$id_form}));
${"i2_b_f".$id_form} = (${"bb1_p2_2_f".$id_form}<$info_limits["i2_b_min"] ? 0 : ((${"bb1_p2_2_f".$id_form}>$info_limits["i2_b_max"]) ? 100 : ${"i2_b_f".$id_form}));
${"i2_c_f".$id_form} = (${"bb1_p2_3_f".$id_form}<$info_limits["i2_b_min"] ? 0 : ((${"bb1_p2_3_f".$id_form}>$info_limits["i2_c_max"]) ? 100 : ${"i2_c_f".$id_form}));

//echo "I2 · BB1_P2: " . ${"i2_a_f".$id_form} . " // " . ${"i2_b_f".$id_form} . " // " . ${"i2_c_f".$id_form} . "<br/>";

${"i3_f".$id_form} = (($info_limits["i3_max"] - $info_limits["i3_min"])==0 ? 100 : (${"bb1_p3_res_f".$id_form} - $info_limits["i3_min"]) / ($info_limits["i3_max"] - $info_limits["i3_min"])*100);

${"i3_f".$id_form} = (${"bb1_p3_res_f".$id_form} <$info_limits["i3_min"] ? 0 : ((${"bb1_p3_res_f".$id_form} >$info_limits["i3_max"]) ? 100 : ${"i3_f".$id_form}));

//echo "I3 · BB1_P3: " . ${"i3_f".$id_form} . "<br/>";

${"i4_d_f".$id_form} = (($info_limits["i4_d_max"] - $info_limits["i4_d_min"])==0 ? 100 : (${"bb1_p4_4_f".$id_form} - $info_limits["i4_d_min"]) / ($info_limits["i4_d_max"] - $info_limits["i4_d_min"])*100);

${"i4_d_f".$id_form} = (${"bb1_p4_4_f".$id_form} <$info_limits["i4_d_min"] ? 0 : ((${"bb1_p4_4_f".$id_form} >$info_limits["i4_d_max"]) ? 100 : ${"i4_d_f".$id_form}));

//echo "I4 · BB1_P4: " . ${"i4_d_f".$id_form} . "<br/>";

${"i5_f".$id_form} = (($info_limits["i5_max"] - $info_limits["i5_min"])==0 ? 100 : (${"bb1_p5_1_f".$id_form} - $info_limits["i5_min"]) / ($info_limits["i5_max"] - $info_limits["i5_min"])*100);

${"i5_f".$id_form} = (${"bb1_p5_1_f".$id_form}<$info_limits["i5_min"] ? 0 : ((${"bb1_p5_1_f".$id_form}>$info_limits["i5_max"]) ? 100 : ${"i5_f".$id_form}));


//echo "I5 · BB1_P5: " . ${"i5_f".$id_form} . "<br/>";


${"i6_a_f".$id_form} = (($info_limits["i6_a_max"] - $info_limits["i6_a_min"]) == 0 ? 100 : (${"bb1_p6_1_f".$id_form} - $info_limits["i6_a_min"]) / ($info_limits["i6_a_max"] - $info_limits["i6_a_min"])*100);
${"i6_b_f".$id_form} = (($info_limits["i6_b_max"] - $info_limits["i6_b_min"]) == 0 ? 100 : (${"bb1_p6_2_f".$id_form} - $info_limits["i6_b_min"]) / ($info_limits["i6_b_max"] - $info_limits["i6_b_min"])*100);
${"i6_c_f".$id_form} = (($info_limits["i6_c_max"] - $info_limits["i6_c_min"]) == 0 ? 100 : (${"bb1_p6_3_f".$id_form} - $info_limits["i6_c_min"]) / ($info_limits["i6_c_max"] - $info_limits["i6_c_min"])*100);
${"i6_d_f".$id_form} = (($info_limits["i6_d_max"] - $info_limits["i6_d_min"]) == 0 ? 100 : (${"bb1_p6_4_f".$id_form} - $info_limits["i6_d_min"]) / ($info_limits["i6_d_max"] - $info_limits["i6_d_min"])*100);
${"i6_e_f".$id_form} = (($info_limits["i6_e_max"] - $info_limits["i6_e_min"]) == 0 ? 100 : (${"bb1_p6_5_f".$id_form} - $info_limits["i6_e_min"]) / ($info_limits["i6_e_max"] - $info_limits["i6_e_min"])*100);
${"i6_f_f".$id_form} = (($info_limits["i6_f_max"] - $info_limits["i6_f_min"]) == 0 ? 100 : (${"bb1_p6_6_f".$id_form} - $info_limits["i6_f_min"]) / ($info_limits["i6_f_max"] - $info_limits["i6_f_min"])*100);
${"i6_g_f".$id_form} = (($info_limits["i6_g_max"] - $info_limits["i6_g_min"]) == 0 ? 100 : (${"bb1_p6_7_f".$id_form} - $info_limits["i6_g_min"]) / ($info_limits["i6_g_max"] - $info_limits["i6_g_min"])*100);

${"i6_a_f".$id_form} = (${"bb1_p6_1_f".$id_form}<$info_limits["i6_a_min"] ? 0 : ((${"bb1_p6_1_f".$id_form}>$info_limits["i6_a_max"]) ? 100 : ${"i6_a_f".$id_form}));
${"i6_b_f".$id_form} = (${"bb1_p6_2_f".$id_form}<$info_limits["i6_b_min"] ? 0 : ((${"bb1_p6_2_f".$id_form}>$info_limits["i6_b_max"]) ? 100 : ${"i6_b_f".$id_form}));
${"i6_c_f".$id_form} = (${"bb1_p6_3_f".$id_form}<$info_limits["i6_c_min"] ? 0 : ((${"bb1_p6_3_f".$id_form}>$info_limits["i6_c_max"]) ? 100 : ${"i6_c_f".$id_form}));
${"i6_d_f".$id_form} = (${"bb1_p6_4_f".$id_form}<$info_limits["i6_d_min"] ? 0 : ((${"bb1_p6_4_f".$id_form}>$info_limits["i6_d_max"]) ? 100 : ${"i6_d_f".$id_form}));
${"i6_e_f".$id_form} = (${"bb1_p6_5_f".$id_form}<$info_limits["i6_e_min"] ? 0 : ((${"bb1_p6_5_f".$id_form}>$info_limits["i6_e_max"]) ? 100 : ${"i6_e_f".$id_form}));
${"i6_f_f".$id_form} = (${"bb1_p6_6_f".$id_form}<$info_limits["i6_f_min"] ? 0 : ((${"bb1_p6_6_f".$id_form}>$info_limits["i6_f_max"]) ? 100 : ${"i6_f_f".$id_form}));
${"i6_g_f".$id_form} = (${"bb1_p6_7_f".$id_form}<$info_limits["i6_g_min"] ? 0 : ((${"bb1_p6_7_f".$id_form}>$info_limits["i6_g_max"]) ? 100 : ${"i6_g_f".$id_form}));

//echo "I6 · BB1_P6: " . ${"i6_a_f".$id_form} . " // " . ${"i6_b_f".$id_form} . " // " . ${"i6_c_f".$id_form} . " // " . ${"i6_d_f".$id_form} . " // " . ${"i6_e_f".$id_form} . " // " . ${"i6_f_f".$id_form} . " // " . ${"i6_g_f".$id_form} . "<br/>";

${"i7_f".$id_form} = (($info_limits["i7_max"] - $info_limits["i7_min"])==0 ? 100 : (${"bb1_p7_1_f".$id_form} - $info_limits["i7_min"]) / ($info_limits["i7_max"] - $info_limits["i7_min"])*100);

${"i7_f".$id_form} = (${"bb1_p7_1_f".$id_form}<$info_limits["i7_min"] ? 0 : ((${"bb1_p7_1_f".$id_form}>$info_limits["i7_max"]) ? 100 : ${"i7_f".$id_form}));

//echo "I7 · BB1_P7: " . ${"i7_f".$id_form} . "<br/>";

${"i8_a_f".$id_form} = (($info_limits["i8_a_max"] - $info_limits["i8_a_min"])==0 ? 100 : (${"bb1_p8_1_f".$id_form} - $info_limits["i8_a_min"]) / ($info_limits["i8_a_max"] - $info_limits["i8_a_min"])*100);
${"i8_f_f".$id_form} = (($info_limits["i8_f_max"] - $info_limits["i8_f_min"])==0 ? 100 : (${"bb1_p8_6_f".$id_form} - $info_limits["i8_f_min"]) / ($info_limits["i8_f_max"] - $info_limits["i8_f_min"])*100);

${"i8_a_f".$id_form} = (${"bb1_p8_1_f".$id_form}<$info_limits["i8_a_min"] ? 0 : ((${"bb1_p8_1_f".$id_form}>$info_limits["i8_a_max"]) ? 100 : ${"i8_a_f".$id_form}));
${"i8_f_f".$id_form} = (${"bb1_p8_6_f".$id_form}<$info_limits["i8_f_min"] ? 0 : ((${"bb1_p8_6_f".$id_form}>$info_limits["i8_f_max"]) ? 100 : ${"i8_f_f".$id_form}));

//echo "I8 · BB1_P8: " . ${"i8_a_f".$id_form} . " // " . ${"i8_f_f".$id_form} . "<br/>";

${"i9_f".$id_form} = (($info_limits["i9_max"] - $info_limits["i9_min"])==0 ? 100 : (${"bb1_p9_1_f".$id_form} - $info_limits["i9_min"]) / ($info_limits["i9_max"] - $info_limits["i9_min"])*100);

${"i9_f".$id_form} = (${"bb1_p9_1_f".$id_form}<$info_limits["i9_min"]? 0 : ((${"bb1_p9_1_f".$id_form}>$info_limits["i9_max"] ) ? 100 : ${"i9_f".$id_form}));

//echo "I9 · BB1_P9: " . ${"i9_f".$id_form} . "<br/>";

${"i10_f".$id_form} = (($info_limits["i10_max"] - $info_limits["i10_min"])==0 ? 100 : ($info_limits["i10_max"] - ${"bb1_p10_1_f".$id_form}) / ($info_limits["i10_max"] - $info_limits["i10_min"])*100);

${"i10_f".$id_form} = (${"bb1_p10_1_f".$id_form}<$info_limits["i10_min"] ? 100 : ((${"bb1_p10_1_f".$id_form}>$info_limits["i10_max"]) ? 0 : ${"i10_f".$id_form}));

//echo "I10 · BB1_P10: " . ${"i10_f".$id_form} . "<br/>";

//${"i12_f".$id_form} = (($info_limits["i12_max"] - $info_limits["i12_min"])==0 ? 100 : (${"bb2_p2_1_f".$id_form} - $info_limits["i12_min"]) / ($info_limits["i12_max"] - $info_limits["i12_min"])*100);
${"i12_f".$id_form} = ${"bb2_p2_1_f".$id_form};
${"i12_f".$id_form} = (${"bb2_p2_1_f".$id_form}<$info_limits["i12_min"] ? 0 : ((${"bb2_p2_1_f".$id_form}>$info_limits["i12_max"]) ? 100 : ${"i12_f".$id_form}));

//echo "I12 · BB2_P2: " . ${"i12_f".$id_form} . "<br/>";

${"i14_f".$id_form} = (($info_limits["i14_max"] - $info_limits["i14_min"])==0 ? 100 : (${"bb2_p4_1_f".$id_form} - $info_limits["i14_min"]) / ($info_limits["i14_max"] - $info_limits["i14_min"])*100);

${"i14_f".$id_form} = (${"bb2_p4_1_f".$id_form}<$info_limits["i14_min"] ? 0 : ((${"bb2_p4_1_f".$id_form}>$info_limits["i14_max"]) ? 100 : ${"i14_f".$id_form}));

//echo "I14 · BB2_P4: " . ${"i14_f".$id_form} . "<br/>";

${"i15_a_f".$id_form} = (($info_limits["i15_a_max"] - $info_limits["i15_a_min"])==0 ? 100 : (${"bb2_p5_1_f".$id_form} - $info_limits["i15_a_min"]) / ($info_limits["i15_a_max"] - $info_limits["i15_a_min"])*100);
//${"i15_c_f".$id_form} = (($info_limits["i15_c_max"] - $info_limits["i15_c_min"])==0 ? 100 : (${"bb2_p5_3_f".$id_form} - $info_limits["i15_c_min"]) / ($info_limits["i15_c_max"] - $info_limits["i15_c_min"])*100);

${"i15_a_f".$id_form} = (${"bb2_p5_1_f".$id_form}<$info_limits["i15_a_min"] ? 0 : ((${"bb2_p5_1_f".$id_form}>$info_limits["i15_a_max"]) ? 100 : ${"i15_a_f".$id_form}));
//${"i15_c_f".$id_form} = (${"bb2_p5_3_f".$id_form}<$info_limits["i15_c_min"] ? 0 : ((${"bb2_p5_3_f".$id_form}>$info_limits["i15_c_max"]) ? 100 : ${"i15_c_f".$id_form}));

//echo "I15 · BB2_P5: " . ${"i15_a_f".$id_form} . " // " . ${"i15_c_f".$id_form} . "<br/>";

${"i17_e_f".$id_form} = (($info_limits["i17_e_max"] - $info_limits["i17_e_min"])==0 ? 100 : (${"bb2_p7_5_f".$id_form} - $info_limits["i17_e_min"]) / ($info_limits["i17_e_max"] - $info_limits["i17_e_min"])*100);
${"i17_f_f".$id_form} = (($info_limits["i17_f_max"] - $info_limits["i17_f_min"])==0 ? 100 : (${"bb2_p7_6_f".$id_form} - $info_limits["i17_f_min"]) / ($info_limits["i17_f_max"] - $info_limits["i17_f_min"])*100);

${"i17_e_f".$id_form} = (${"bb2_p7_5_f".$id_form}<$info_limits["i17_e_min"] ? 0 : ((${"bb2_p7_5_f".$id_form}>$info_limits["i17_e_max"]) ? 100 : ${"i17_e_f".$id_form}));
${"i17_f_f".$id_form} = (${"bb2_p7_6_f".$id_form}<$info_limits["i17_f_min"] ? 0 : ((${"bb2_p7_6_f".$id_form}>$info_limits["i17_f_max"]) ? 100 : ${"i17_f_f".$id_form}));

//echo "I17 · BB2_P7: " . ${"i17_e_f".$id_form} . " // " . ${"i17_f_f".$id_form} . "<br/>";

${"i19_a_f".$id_form} = (($info_limits["i19_a_max"] - $info_limits["i19_a_min"]) == 0 ? 100 : (${"bb2_p8_1_f".$id_form} - $info_limits["i19_a_min"]) / ($info_limits["i19_a_max"] - $info_limits["i19_a_min"])*100);
${"i19_b_f".$id_form} = (($info_limits["i19_b_max"] - $info_limits["i19_b_min"]) == 0 ? 100 : (${"bb2_p8_2_f".$id_form} - $info_limits["i19_b_min"]) / ($info_limits["i19_b_max"] - $info_limits["i19_b_min"])*100);
${"i19_c_f".$id_form} = (($info_limits["i19_c_max"] - $info_limits["i19_c_min"]) == 0 ? 100 : (${"bb2_p8_3_f".$id_form} - $info_limits["i19_c_min"]) / ($info_limits["i19_c_max"] - $info_limits["i19_c_min"])*100);
${"i19_d_f".$id_form} = (($info_limits["i19_d_max"] - $info_limits["i19_d_min"]) == 0 ? 100 : (${"bb2_p8_4_f".$id_form} - $info_limits["i19_d_min"]) / ($info_limits["i19_d_max"] - $info_limits["i19_d_min"])*100);

${"i19_a_f".$id_form} = (${"bb2_p8_1_f".$id_form}<$info_limits["i19_a_min"] ? 0 : ((${"bb2_p8_1_f".$id_form}>$info_limits["i19_a_max"]) ? 100 : ${"i19_a_f".$id_form}));
${"i19_b_f".$id_form} = (${"bb2_p8_2_f".$id_form}<$info_limits["i19_b_min"] ? 0 : ((${"bb2_p8_2_f".$id_form}>$info_limits["i19_b_max"]) ? 100 : ${"i19_b_f".$id_form}));
${"i19_c_f".$id_form} = (${"bb2_p8_3_f".$id_form}<$info_limits["i19_c_min"] ? 0 : ((${"bb2_p8_3_f".$id_form}>$info_limits["i19_c_max"]) ? 100 : ${"i19_c_f".$id_form}));
${"i19_d_f".$id_form} = (${"bb2_p8_4_f".$id_form}<$info_limits["i19_d_min"] ? 0 : ((${"bb2_p8_4_f".$id_form}>$info_limits["i19_d_max"]) ? 100 : ${"i19_d_f".$id_form}));

//echo "I19 · BB2_P8: " . ${"i19_a_f".$id_form} . " // " . ${"i19_b_f".$id_form} . " // " . ${"i19_c_f".$id_form} . " // " . ${"i19_d_f".$id_form} . "<br/>";

${"i20_a_f".$id_form} = (($info_limits["i20_a_max"] - $info_limits["i20_a_min"]) == 0 ? 100 : (${"bb2_p9_1_f".$id_form} - $info_limits["i20_a_min"]) / ($info_limits["i20_a_max"] - $info_limits["i20_a_min"])*100);
${"i20_b_f".$id_form} = (($info_limits["i20_b_max"] - $info_limits["i20_b_min"]) == 0 ? 100 : (${"bb2_p9_2_f".$id_form} - $info_limits["i20_b_min"]) / ($info_limits["i20_b_max"] - $info_limits["i20_b_min"])*100);
${"i20_c_f".$id_form} = (($info_limits["i20_c_max"] - $info_limits["i20_c_min"]) == 0 ? 100 : (${"bb2_p9_3_f".$id_form} - $info_limits["i20_c_min"]) / ($info_limits["i20_c_max"] - $info_limits["i20_c_min"])*100);
${"i20_d_f".$id_form} = (($info_limits["i20_d_max"] - $info_limits["i20_d_min"]) == 0 ? 100 : (${"bb2_p9_4_f".$id_form} - $info_limits["i20_d_min"]) / ($info_limits["i20_d_max"] - $info_limits["i20_d_min"])*100);

${"i20_a_f".$id_form} = (${"bb2_p9_1_f".$id_form}<$info_limits["i20_a_min"] ? 0 : ((${"bb2_p9_1_f".$id_form}>$info_limits["i20_a_max"]) ? 100 : ${"i20_a_f".$id_form}));
${"i20_b_f".$id_form} = (${"bb2_p9_2_f".$id_form}<$info_limits["i20_b_min"] ? 0 : ((${"bb2_p9_2_f".$id_form}>$info_limits["i20_b_max"]) ? 100 : ${"i20_b_f".$id_form}));
${"i20_c_f".$id_form} = (${"bb2_p9_3_f".$id_form}<$info_limits["i20_c_min"] ? 0 : ((${"bb2_p9_3_f".$id_form}>$info_limits["i20_c_max"]) ? 100 : ${"i20_c_f".$id_form}));
${"i20_d_f".$id_form} = (${"bb2_p9_4_f".$id_form}<$info_limits["i20_d_min"] ? 0 : ((${"bb2_p9_4_f".$id_form}>$info_limits["i20_d_max"]) ? 100 : ${"i20_d_f".$id_form}));

//echo "I20 · BB2_P9: " . ${"i20_a_f".$id_form} . " // " . ${"i20_b_f".$id_form} . " // " . ${"i20_c_f".$id_form} . " // " . ${"i20_d_f".$id_form} . "<br/>";

${"i23_f".$id_form} = (($info_limits["i23_max"] - $info_limits["i23_min"])==0 ? 100 : (${"bb3_p1_res_f".$id_form} - $info_limits["i23_min"]) / ($info_limits["i23_max"] - $info_limits["i23_min"])*100);

${"i23_f".$id_form} = (${"bb3_p1_res_f".$id_form}<$info_limits["i23_min"] ? 0 : ((${"bb3_p1_res_f".$id_form}>$info_limits["i23_max"]) ? 100 : ${"i23_f".$id_form}));

//echo "I23 · BB3_P1: " . ${"i23_f".$id_form} . "<br/>";

${"i24_a_f".$id_form} = (($info_limits["i24_a_max"] - $info_limits["i24_a_min"]) == 0 ? 100 : (${"bb3_p2_1_f".$id_form} -$info_limits["i24_a_min"]) / ($info_limits["i24_a_max"] - $info_limits["i24_a_min"])*100);
${"i24_b_f".$id_form} = (($info_limits["i24_b_max"] - $info_limits["i24_b_min"]) == 0 ? 100 : (${"bb3_p2_2_f".$id_form} -$info_limits["i24_b_min"]) / ($info_limits["i24_b_max"] - $info_limits["i24_b_min"])*100);
${"i24_c_f".$id_form} = (($info_limits["i24_c_max"] - $info_limits["i24_c_min"]) == 0 ? 100 : (${"bb3_p2_3_f".$id_form} -$info_limits["i24_c_min"]) / ($info_limits["i24_c_max"] - $info_limits["i24_c_min"])*100);
${"i24_d_f".$id_form} = (($info_limits["i24_d_max"] - $info_limits["i24_d_min"]) == 0 ? 100 : (${"bb3_p2_4_f".$id_form} -$info_limits["i24_d_min"]) / ($info_limits["i24_d_max"] - $info_limits["i24_d_min"])*100);

${"i24_a_f".$id_form} = (${"bb3_p2_1_f".$id_form}<$info_limits["i24_a_min"] ? 0 : ((${"bb3_p2_1_f".$id_form}>$info_limits["i24_a_max"]) ? 100 : ${"i24_a_f".$id_form}));
${"i24_b_f".$id_form} = (${"bb3_p2_2_f".$id_form}<$info_limits["i24_b_min"] ? 0 : ((${"bb3_p2_2_f".$id_form}>$info_limits["i24_b_max"]) ? 100 : ${"i24_b_f".$id_form}));
${"i24_c_f".$id_form} = (${"bb3_p2_3_f".$id_form}<$info_limits["i24_c_min"] ? 0 : ((${"bb3_p2_3_f".$id_form}>$info_limits["i24_c_max"]) ? 100 : ${"i24_c_f".$id_form}));
${"i24_d_f".$id_form} = (${"bb3_p2_4_f".$id_form}<$info_limits["i24_d_min"] ? 0 : ((${"bb3_p2_4_f".$id_form}>$info_limits["i24_d_max"]) ? 100 : ${"i24_d_f".$id_form}));

//echo "I24 · BB3_P2: " . ${"i24_a_f".$id_form} . " // " . ${"i24_b_f".$id_form} . " // " . ${"i24_c_f".$id_form} . " // " . ${"i24_d_f".$id_form} . "<br/>";

${"i25_f".$id_form} = (($info_limits["i25_max"] - $info_limits["i25_min"]) == 0 ? 100 : (${"bb3_p3_res_f".$id_form} - $info_limits["i25_min"]) / ($info_limits["i25_max"] - $info_limits["i25_min"])*100);

${"i25_f".$id_form} = (${"bb3_p3_res_f".$id_form}<$info_limits["i25_min"] ? 0 : ((${"bb3_p3_res_f".$id_form}>$info_limits["i25_max"]) ? 100 : ${"i25_f".$id_form}));

//echo "I25 · BB3_P3: " . ${"i25_f".$id_form} . "<br/>";

${"i26_a_f".$id_form} = (($info_limits["i26_a_max"] - $info_limits["i26_a_min"]) == 0 ? 100 : (${"bb3_p4_1_f".$id_form} - $info_limits["i26_a_min"]) / ($info_limits["i26_a_max"] - $info_limits["i26_a_min"])*100);
${"i26_b_f".$id_form} = (($info_limits["i26_b_max"] - $info_limits["i26_b_min"]) == 0 ? 100 : (${"bb3_p4_2_f".$id_form} - $info_limits["i26_b_min"]) / ($info_limits["i26_b_max"] - $info_limits["i26_b_min"])*100);

${"i26_a_f".$id_form} = (${"bb3_p4_1_f".$id_form}<$info_limits["i26_a_min"] ? 0 : ((${"bb3_p4_1_f".$id_form}>$info_limits["i26_a_max"]) ? 100 : ${"i26_a_f".$id_form}));
${"i26_b_f".$id_form} = (${"bb3_p4_2_f".$id_form}<$info_limits["i26_b_min"] ? 0 : ((${"bb3_p4_2_f".$id_form}>$info_limits["i26_b_max"]) ? 100 : ${"i26_b_f".$id_form}));

//echo "I26 · BB3_P4: " . ${"i26_a_f".$id_form} . " // " . ${"i26_b_f".$id_form} . "<br/>";

${"i27_f".$id_form} = (($info_limits["i27_max"] - $info_limits["i27_min"])==0 ? 100 : (${"bb3_p5_1_f".$id_form} - $info_limits["i27_min"]) / ($info_limits["i27_max"] - $info_limits["i27_min"])*100);

${"i27_f".$id_form} = (${"bb3_p5_1_f".$id_form}<$info_limits["i27_min"] ? 0 : ((${"bb3_p5_1_f".$id_form}>$info_limits["i27_max"]) ? 100 : ${"i27_f".$id_form}));

//echo "I27 · BB3_P5: " . ${"i27_f".$id_form} . "<br/>";

${"i28_f".$id_form} = (($info_limits["i28_max"] - $info_limits["i28_min"])==0 ? 100 : (${"bb3_p6_1_f".$id_form} - $info_limits["i28_min"]) / ($info_limits["i28_max"] - $info_limits["i28_min"])*100);

${"i28_f".$id_form} = (${"bb3_p6_1_f".$id_form}<$info_limits["i28_min"] ? 0 : ((${"bb3_p6_1_f".$id_form}>$info_limits["i28_max"]) ? 100 : ${"i28_f".$id_form}));

//echo "I28 · BB3_P6: " . ${"i28_f".$id_form} . "<br/>";

${"i29_f".$id_form} = (($info_limits["i29_max"] - $info_limits["i29_min"])==0 ? 100 : (${"bb3_p7_res_f".$id_form} - $info_limits["i29_min"]) / ($info_limits["i29_max"] - $info_limits["i29_min"])*100);

${"i29_f".$id_form} = (${"bb3_p7_res_f".$id_form}<$info_limits["i29_min"] ? 0 : ((${"bb3_p7_res_f".$id_form}>$info_limits["i29_max"]) ? 100 : ${"i29_f".$id_form}));

//echo "I29 · BB3_P7: " . ${"i29_f".$id_form} . "<br/>";

${"i31_f".$id_form} = (($info_limits["i31_max"] - $info_limits["i31_min"])==0 ? 100 : (${"bb3_p8_res_f".$id_form} - $info_limits["i31_min"]) / ($info_limits["i31_max"] - $info_limits["i31_min"])*100);

${"i31_f".$id_form} = (${"bb3_p8_res_f".$id_form}<$info_limits["i31_min"] ? 0 : ((${"bb3_p8_res_f".$id_form}>$info_limits["i31_max"]) ? 100 : ${"i31_f".$id_form}));

//echo "I31 · BB3_P8: " . ${"i31_f".$id_form} . "<br/>";

${"i32_f".$id_form} = (($info_limits["i32_max"] - $info_limits["i32_min"])==0 ? 100 : (${"bb3_p9_res_f".$id_form} - $info_limits["i32_min"]) / ($info_limits["i32_max"] - $info_limits["i32_min"])*100);

${"i32_f".$id_form} = (${"bb3_p9_res_f".$id_form}<$info_limits["i32_min"] ? 0 : ((${"bb3_p9_res_f".$id_form}>$info_limits["i32_max"]) ? 100 : ${"i32_f".$id_form}));

//echo "I32 · BB3_P9: " . ${"i32_f".$id_form} . "<br/>";

${"i33_f".$id_form} = (($info_limits["i33_max"] - $info_limits["i33_min"]) == 0 ? 0 : (${"bb3_p10_res_f".$id_form} - $info_limits["i33_min"]) / ($info_limits["i33_max"] - $info_limits["i33_min"])*100);

${"i33_f".$id_form} = (${"bb3_p10_res_f".$id_form}<$info_limits["i33_min"] ? 0 : ((${"bb3_p10_res_f".$id_form}>$info_limits["i33_max"]) ? 100 : ${"i33_f".$id_form}));

//echo "I33 · BB3_P10: " . ${"i33_f".$id_form} . "<br/>";

${"i34_f".$id_form} = (($info_limits["i34_max"] - $info_limits["i34_min"])==0 ? 100 : (${"bb3_p11_1_f".$id_form} - $info_limits["i34_min"]) / ($info_limits["i34_max"] - $info_limits["i34_min"])*100);

${"i34_f".$id_form} = (${"bb3_p11_1_f".$id_form}<$info_limits["i34_min"] ? 0 : ((${"bb3_p11_1_f".$id_form}>$info_limits["i34_max"]) ? 100 : ${"i34_f".$id_form}));

//echo "I34 · BB3_P11: " . ${"i34_f".$id_form} . "<br/>";


for ($i=0; $i<count($info_hotels); $i++){		
	//echo "<b>           Establiment --> " . $info_hotels[$i]["id_establiment"] . "</b><br/>";
	${"i2_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (($info_limits["i2_a_max"] - $info_limits["i2_a_min"])==0 ? 100 : (${"bb1_p2_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - $info_limits["i2_a_min"]) / ($info_limits["i2_a_max"] - $info_limits["i2_a_min"])*100);
	${"i2_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (($info_limits["i2_b_max"] - $info_limits["i2_b_min"])==0 ? 100 : (${"bb1_p2_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - $info_limits["i2_b_min"]) / ($info_limits["i2_b_max"] - $info_limits["i2_b_min"])*100);
	${"i2_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (($info_limits["i2_c_max"] - $info_limits["i2_c_min"])==0 ? 100 : (${"bb1_p2_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - $info_limits["i2_c_min"]) / ($info_limits["i2_c_max"] - $info_limits["i2_c_min"])*100);

	${"i2_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i2_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<0 ? 0 : (${"i2_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>100 ? 100 : ${"i2_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));
	${"i2_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i2_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<0 ? 0 : (${"i2_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>100 ? 100 : ${"i2_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));
	${"i2_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i2_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<0 ? 0 : (${"i2_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>100 ? 100 : ${"i2_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));

	//echo "I2 · BB1_P2: " . ${"i2_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i2_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i2_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";



	${"i6_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (($info_limits["i6_a_max"] -  $info_limits["i6_a_min"])==0 ? 100 : (${"bb1_p6_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} -  $info_limits["i6_a_min"]) / ($info_limits["i6_a_max"] - $info_limits["i6_a_min"])*100);
	${"i6_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (($info_limits["i6_b_max"] -  $info_limits["i6_b_min"])==0 ? 100 : (${"bb1_p6_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} -  $info_limits["i6_b_min"]) / ($info_limits["i6_b_max"] - $info_limits["i6_b_min"])*100);
	${"i6_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (($info_limits["i6_c_max"] -  $info_limits["i6_c_min"])==0 ? 100 : (${"bb1_p6_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} -  $info_limits["i6_c_min"]) / ($info_limits["i6_c_max"] - $info_limits["i6_c_min"])*100);
	${"i6_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (($info_limits["i6_d_max"] -  $info_limits["i6_d_min"])==0 ? 100 : (${"bb1_p6_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} -  $info_limits["i6_d_min"]) / ($info_limits["i6_d_max"] - $info_limits["i6_d_min"])*100);
	${"i6_e_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (($info_limits["i6_e_max"] -  $info_limits["i6_e_min"])==0 ? 100 : (${"bb1_p6_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]} -  $info_limits["i6_e_min"]) / ($info_limits["i6_e_max"] - $info_limits["i6_e_min"])*100);
	${"i6_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (($info_limits["i6_f_max"] -  $info_limits["i6_f_min"])==0 ? 100 : (${"bb1_p6_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]} -  $info_limits["i6_f_min"]) / ($info_limits["i6_f_max"] - $info_limits["i6_f_min"])*100);
	${"i6_g_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (($info_limits["i6_g_max"] -  $info_limits["i6_g_min"])==0 ? 100 : (${"bb1_p6_7_f".$id_form."_".$info_hotels[$i]["id_establiment"]} -  $info_limits["i6_g_min"]) / ($info_limits["i6_g_max"] - $info_limits["i6_g_min"])*100);

	${"i6_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb1_p6_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$info_limits["i6_a_min"] ? 0 : (${"bb1_p6_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$info_limits["i6_a_max"] ? 100 : ${"i6_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));
	${"i6_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb1_p6_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$info_limits["i6_b_min"] ? 0 : (${"bb1_p6_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$info_limits["i6_b_max"] ? 100 : ${"i6_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));
	${"i6_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb1_p6_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$info_limits["i6_c_min"] ? 0 : (${"bb1_p6_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$info_limits["i6_c_max"] ? 100 : ${"i6_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));
	${"i6_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb1_p6_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$info_limits["i6_d_min"] ? 0 : (${"bb1_p6_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$info_limits["i6_d_max"] ? 100 : ${"i6_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));
	${"i6_e_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb1_p6_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$info_limits["i6_e_min"] ? 0 : (${"bb1_p6_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$info_limits["i6_e_max"] ? 100 : ${"i6_e_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));
	${"i6_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb1_p6_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$info_limits["i6_f_min"] ? 0 : (${"bb1_p6_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$info_limits["i6_f_max"] ? 100 : ${"i6_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));
	${"i6_g_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb1_p6_7_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$info_limits["i6_g_min"] ? 0 : (${"bb1_p6_7_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$info_limits["i6_g_max"] ? 100 : ${"i6_g_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));

	//echo "I6 · BB1_P6: " . ${"i6_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i6_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i6_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i6_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]}  . " // " . ${"i6_e_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i6_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i6_g_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";




	${"i11_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (($info_limits["i11_max"] - $info_limits["i11_min"])==0 ? 100 : (${"bb2_p1_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - $info_limits["i11_min"]) / ($info_limits["i11_max"] - $info_limits["i11_min"])*100);

	${"i11_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb2_p1_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$info_limits["i11_min"] ? 0 : ((${"bb2_p1_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$info_limits["i11_max"]) ? 100 : ${"i11_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));

	//echo "I11 · BB2_P1: " . ${"i11_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"i13_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (($info_limits["i13_max"] - $info_limits["i13_min"])==0 ? 100 : (${"bb2_p3_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - $info_limits["i13_min"]) / ($info_limits["i13_max"] - $info_limits["i13_min"])*100);

	${"i13_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb2_p3_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$info_limits["i13_min"] ? 0 : ((${"bb2_p3_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$info_limits["i13_max"]) ? 100 : ${"i13_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));

	//echo "I13 · BB2_P3: " . ${"i13_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"i16_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (($info_limits["i16_max"] - $info_limits["i16_min"])==0 ? 100 : (${"bb2_p6_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - $info_limits["i16_min"]) / ($info_limits["i16_max"] - $info_limits["i16_min"])*100);

	${"i16_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb2_p6_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$info_limits["i16_min"] ? 0 : (${"bb2_p6_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$info_limits["i16_max"] ? 100 : ${"i16_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));

	//echo "I16 · BB2_P6: " . ${"i16_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"i18_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (($info_limits["i18_max"] - $info_limits["i18_min"])==0 ? 100 : (${"bb2_p12_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - $info_limits["i18_min"]) / ($info_limits["i18_max"] - $info_limits["i18_min"])*100);
		
	${"i18_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i18_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<0 ? 0 : (${"i18_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>100 ? 100 : ${"i18_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));

	//echo "I18 · BB2_P12: " . ${"i18_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"i21_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (($info_limits["i21_a_max"] - $info_limits["i21_a_min"])==0 ? 100 : (${"bb2_p10_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - $info_limits["i21_a_min"]) / ($info_limits["i21_a_max"] - $info_limits["i21_a_min"])*100);
	
	${"i21_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (($info_limits["i21_b_max"] - $info_limits["i21_b_min"])==0 ? 100 : (${"bb2_p10_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - $info_limits["i21_b_min"]) / ($info_limits["i21_b_max"] - $info_limits["i21_b_min"])*100);
	 
	${"i21_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (($info_limits["i21_c_max"] - $info_limits["i21_c_min"])==0 ? 100 : (${"bb2_p10_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - $info_limits["i21_c_min"]) / ($info_limits["i21_c_max"] - $info_limits["i21_c_min"])*100);
	
	${"i21_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (($info_limits["i21_d_max"] - $info_limits["i21_d_min"])==0 ? 100 : (${"bb2_p10_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - $info_limits["i21_d_min"]) / ($info_limits["i21_d_max"] - $info_limits["i21_d_min"])*100);
	
	${"i21_e_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (($info_limits["i21_e_max"] - $info_limits["i21_e_min"])==0 ? 100 : (${"bb2_p10_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - $info_limits["i21_e_min"]) / ($info_limits["i21_e_max"] - $info_limits["i21_e_min"])*100);
	
	${"i21_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (($info_limits["i21_f_max"] - $info_limits["i21_f_min"])==0 ? 100 : (${"bb2_p10_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - $info_limits["i21_f_min"]) / ($info_limits["i21_f_max"] - $info_limits["i21_f_min"])*100);


	//echo "Antes: " .${"bb2_p10_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}. "<br/>";
	${"i21_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (($info_limits["i21_res_max"] - $info_limits["i21_res_min"])==0 ? 100 : ($info_limits["i21_res_max"] - ${"bb2_p10_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) / ($info_limits["i21_res_max"] - $info_limits["i21_res_min"])*100);


		
	//echo "Després: " . ${"i21_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]};

	${"i21_res2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (($info_limits["i21_res2_max"] - $info_limits["i21_res2_min"])==0 ? 100 : (${"bb2_p10_res2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - $info_limits["i21_res2_min"]) / ($info_limits["i21_res2_max"] - $info_limits["i21_res2_min"])*100);
	//echo "I21 · BB2_P10: " . ${"i21_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i21_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i21_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i21_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i21_e_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " .  "<br/>";
	//echo "I21 · BB2_P10: " .${"i21_res2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "///" . ${"i21_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
	

	${"i21_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb2_p10_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$info_limits["i21_a_min"] ? 0 : (${"bb2_p10_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$info_limits["i21_a_max"] ? 100 : ${"i21_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));
	
	${"i21_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb2_p10_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$info_limits["i21_b_min"] ? 0 : (${"bb2_p10_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$info_limits["i21_b_max"] ? 100 : ${"i21_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));
	
	${"i21_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb2_p10_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$info_limits["i21_c_min"] ? 0 : (${"bb2_p10_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$info_limits["i21_c_max"] ? 100 : ${"i21_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));
	
	${"i21_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb2_p10_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$info_limits["i21_d_min"] ? 0 : (${"bb2_p10_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$info_limits["i21_d_max"] ? 100 : ${"i21_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));
	
	${"i21_e_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb2_p10_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$info_limits["i21_e_min"] ? 0 : (${"bb2_p10_5_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$info_limits["i21_e_max"] ? 100 : ${"i21_e_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));
	
	${"i21_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb2_p10_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$info_limits["i21_f_min"] ? 0 : (${"bb2_p10_6_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$info_limits["i21_f_max"] ? 100 : ${"i21_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));
	
	

	${"i21_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb2_p10_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$info_limits["i21_res_min"] ? 100 : (${"bb2_p10_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$info_limits["i21_res_max"] ? 0 : ${"i21_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));

	${"i21_res2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb2_p10_res2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$info_limits["i21_res2_min"] ? 0 : (${"bb2_p10_res2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$info_limits["i21_res2_max"] ? 100 : ${"i21_res2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));
	
	
	${"i22_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (($info_limits["i22_max"] - $info_limits["i22_min"])==0 ? 100 : ($info_limits["i22_max"] - ${"bb2_p11_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) / ($info_limits["i22_max"] - $info_limits["i22_min"])*100);

	${"i22_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb2_p11_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$info_limits["i22_min"] ? 100 : (${"bb2_p11_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$info_limits["i22_max"] ? 0 : ${"i22_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));

	//echo "I22 · BB2_P11: " . ${"i22_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"i24_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = 
		(${"bb3_p2_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=="" ? "" : (($info_limits["i24_a_max"] - $info_limits["i24_a_min"]) == 0 ? 100 : (${"bb3_p2_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - $info_limits["i24_a_min"]) / ($info_limits["i24_a_max"] - $info_limits["i24_a_min"])*100));
	${"i24_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = 
		(${"bb3_p2_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=="" ? "" : (($info_limits["i24_b_max"] - $info_limits["i24_b_min"]) == 0 ? 100 : (${"bb3_p2_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - $info_limits["i24_b_min"]) / ($info_limits["i24_b_max"] - $info_limits["i24_b_min"])*100));
	${"i24_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = 
		(${"bb3_p2_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=="" ? "" : (($info_limits["i24_c_max"] - $info_limits["i24_c_min"]) == 0 ? 100 : (${"bb3_p2_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - $info_limits["i24_c_min"]) / ($info_limits["i24_c_max"] - $info_limits["i24_c_min"])*100));
	${"i24_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = 
		(${"bb3_p2_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=="" ? "" : (($info_limits["i24_d_max"] - $info_limits["i24_d_min"]) == 0 ? 100 : (${"bb3_p2_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - $info_limits["i24_d_min"]) / ($info_limits["i24_d_max"] - $info_limits["i24_d_min"])*100));

	${"i24_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb3_p2_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$info_limits["i24_a_min"] ? 0 : (${"bb3_p2_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$info_limits["i24_a_max"] ? 100 : ${"i24_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));
	${"i24_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb3_p2_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$info_limits["i24_b_min"] ? 0 : (${"bb3_p2_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$info_limits["i24_b_max"] ? 100 : ${"i24_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));
	${"i24_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb3_p2_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$info_limits["i24_c_min"] ? 0 : (${"bb3_p2_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$info_limits["i24_c_max"] ? 100 : ${"i24_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));
	${"i24_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb3_p2_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$info_limits["i24_d_min"] ? 0 : (${"bb3_p2_4_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$info_limits["i24_d_max"] ? 100 : ${"i24_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));

	//echo "I24 · BB3_P2: " . ${"i24_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i24_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i24_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i24_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"i32_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (($info_limits["i32_max"] - $info_limits["i32_min"])==0 ? 100 : (${"bb3_p9_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} - $info_limits["i32_min"]) / ($info_limits["i32_max"] - $info_limits["i32_min"])*100);

	${"i32_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb3_p9_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}<$info_limits["i32_min"] ? 0 : (${"bb3_p9_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}>$info_limits["i32_max"] ? 100 : ${"i32_f".$id_form."_".$info_hotels[$i]["id_establiment"]}));

	//echo "I32 · BB3_P9: " . ${"i32_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";


	/// agregats cadena ///
	array_push(${"array_valors_i11_f" . $id_form}, ${"i11_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
	array_push(${"array_valors_i13_f" . $id_form}, ${"i13_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
	array_push(${"array_valors_i16_f" . $id_form}, ${"i16_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
	array_push(${"array_valors_i18_f" . $id_form}, ${"i18_f".$id_form."_".$info_hotels[$i]["id_establiment"]});

	${"bb2_p10_1_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb2_p10_1_kg_f".$id_form}==0 ? 0 : ($info_hotels[$i]["bb2_p10_1"]/${"bb2_p10_1_kg_f".$id_form}));
	${"bb2_p10_2_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb2_p10_2_kg_f".$id_form}==0 ? 0 : ($info_hotels[$i]["bb2_p10_2"]/${"bb2_p10_2_kg_f".$id_form}));
	${"bb2_p10_3_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb2_p10_3_kg_f".$id_form}==0 ? 0 : ($info_hotels[$i]["bb2_p10_3"]/${"bb2_p10_3_kg_f".$id_form}));
	${"bb2_p10_4_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb2_p10_4_kg_f".$id_form}==0 ? 0 : ($info_hotels[$i]["bb2_p10_4"]/${"bb2_p10_4_kg_f".$id_form}));
	${"bb2_p10_5_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb2_p10_5_kg_f".$id_form}==0 ? 0 : ($info_hotels[$i]["bb2_p10_5"]/${"bb2_p10_5_kg_f".$id_form}));
	${"bb2_p10_6_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"bb2_p10_6_kg_f".$id_form}==0 ? 0 : ($info_hotels[$i]["bb2_p10_6"]/${"bb2_p10_6_kg_f".$id_form}));

	//echo "parcials_est:   " . ${"bb2_p10_1_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	//array_push(${"array_kg_i21_a_f" . $id_form}, ${"bb2_p10_1_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} * ${"i21_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
	//array_push(${"array_kg_i21_b_f" . $id_form}, ${"bb2_p10_2_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} * ${"i21_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
	//array_push(${"array_kg_i21_c_f" . $id_form}, ${"bb2_p10_3_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} * ${"i21_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
	//array_push(${"array_kg_i21_d_f" . $id_form}, ${"bb2_p10_4_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} * ${"i21_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
	//array_push(${"array_kg_i21_e_f" . $id_form}, ${"bb2_p10_5_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} * ${"i21_e_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
	//array_push(${"array_kg_i21_f_f" . $id_form}, ${"bb2_p10_6_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} * ${"i21_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]});

	$temp_kg_bb2_p10 = $info_hotels[$i]["bb2_p10_1"] + $info_hotels[$i]["bb2_p10_2"] + $info_hotels[$i]["bb2_p10_3"] + $info_hotels[$i]["bb2_p10_4"] + $info_hotels[$i]["bb2_p10_5"] + $info_hotels[$i]["bb2_p10_6"];

	array_push(${"array_kg_i21_res_f" . $id_form}, ((${"bb2_p10_res_kg_f".$id_form}==0 ? 0 : $temp_kg_bb2_p10/${"bb2_p10_res_kg_f".$id_form})) * ${"i21_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
	array_push(${"array_kg_i21_res2_f" . $id_form}, ((${"bb2_p10_res_kg_f".$id_form}==0 ? 0 : $temp_kg_bb2_p10/${"bb2_p10_res_kg_f".$id_form})) * ${"i21_res2_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
	//array_push(${"array_kg_i21_res_f" . $id_form}, ${"bb2_p10_6_kg_f".$id_form."_".$info_hotels[$i]["id_establiment"]} * ${"i21_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
	//array_push(${"array_valors_i22_f" . $id_form}, ${"i22_f".$id_form."_".$info_hotels[$i]["id_establiment"]});

	array_push(${"array_valors_i22_f".$id_form},${"pernoctacions_e".$info_hotels[$i]["id_establiment"]} * ${"i22_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
}
//echo "<br/><br/><br/>";
	



/**** CÀLCULS AGREGATS PER CADENES ***/
//echo "CÀLCULS AGREGATS PER CADENES: <br/><br/>";

	
//echo "<b>FORMULARI: " . $id_form . "</b><br/>";

${"i11_f".$id_form} = array_sum(${"array_valors_i11_f" . $id_form}) / count(${"array_valors_i11_f" . $id_form});
//echo "I11 · BB2_P1: " . ${"i11_f".$id_form} . "<br/>";

${"i13_f".$id_form} = array_sum(${"array_valors_i13_f" . $id_form}) / count(${"array_valors_i13_f" . $id_form});
//echo "I13 · BB2_P3: " . ${"i13_f".$id_form} . "<br/>";

${"i16_f".$id_form} = array_sum(${"array_valors_i16_f" . $id_form}) / count(${"array_valors_i16_f" . $id_form});
//echo "I16 · BB2_P6: " . ${"i16_f".$id_form} . "<br/>";

${"i18_f".$id_form} = array_sum(${"array_valors_i18_f" . $id_form}) / count(${"array_valors_i18_f" . $id_form});
//echo "I18 · BB2_P12: " . ${"i18_f".$id_form} . "<br/>";

${"i21_res_f".$id_form} = array_sum(${"array_kg_i21_res_f" . $id_form});
${"i21_res2_f".$id_form} = array_sum(${"array_kg_i21_res2_f" . $id_form});
	
${"i22_f".$id_form} = array_sum(${"array_valors_i22_f" . $id_form});
//echo "I22 · BB2_P11: " . ${"i22_f".$id_form} . "<br/>";
	

//echo "<br/><br/><br/>";

/**** DESAGREGACIÓ PER ESTABLIMENTS ****/
//echo "DESAGREGACIÓ PER ESTABLIMENTS: <br/><br/>";


//echo "<b>FORMULARI: " . $id_form . "</b><br/>";

$query_hotels = mysqli_query($mysqli, "SELECT * FROM icirchot_form_usu WHERE tipus = 2 AND id_form = " . $id_form);
$info_hotels = array();
if (mysqli_num_rows($query_hotels)>0) {
	while ($row_hotel = mysqli_fetch_assoc($query_hotels)) {
		$info_hotels[] = $row_hotel;
	}
}

for ($i=0; $i<count($info_hotels); $i++){	
	//echo "<b>Establiment: ".$info_hotels[$i]["id_establiment"]."</b><br/>";
		${"i1_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i1_a_f".$id_form};
		${"i1_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i1_b_f".$id_form};
		${"i1_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i1_c_f".$id_form};
		//echo "I1 · BB1_P1: " . ${"i1_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i1_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i1_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
	
		${"i2_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i2_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==0 
																	   && strlen($info_hotels[$i]["bb1_p2_1"])==0 ? ${"i2_a_f".$id_form} : ${"i2_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		${"i2_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i2_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==0 
																	   && strlen($info_hotels[$i]["bb1_p2_2"])==0 ? ${"i2_b_f".$id_form} : ${"i2_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		${"i2_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i2_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==0 
																	   && strlen($info_hotels[$i]["bb1_p2_3"])==0 ? ${"i2_c_f".$id_form} : ${"i2_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		//echo "I2 · BB1_P2: " .  ${"i2_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " .  ${"i2_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " .  ${"i2_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}  . "<br/>";
		
		${"i3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i3_f".$id_form};
		//echo "I3 · BB1_P3: " . ${"i3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i4_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i4_d_f".$id_form};
		//echo "I4 · BB1_P4: " . ${"i4_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i5_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i5_f".$id_form};
		//echo "I5 · BB1_P5: " . ${"i5_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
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
		//echo "I6 · BB1_P6: " . ${"i6_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i6_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i6_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i6_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i6_e_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i6_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i6_g_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . "<br/>";
		
		${"i7_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i7_f".$id_form};
		//echo "I7 · BB1_P7: " . ${"i7_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i8_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i8_a_f".$id_form};
		${"i8_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i8_f_f".$id_form};
		//echo "I8 · BB1_P8: " . ${"i8_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " .${"i8_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i9_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i9_f".$id_form};
		//echo "I9 · BB1_P9: " . ${"i9_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i10_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i10_f".$id_form};
		//echo "I10 · BB1_P10: " . ${"i10_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i12_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i12_f".$id_form};
		//echo "I12 · BB2_P2: " . ${"i12_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i14_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i14_f".$id_form};
		//echo "I14 · BB2_P14: " . ${"i14_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i15_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i15_a_f".$id_form};
		//${"i15_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i15_c_f".$id_form};
		//echo "I15 · BB2_P5: " . ${"i15_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " .${"i15_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i17_e_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i17_e_f".$id_form};
		${"i17_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i17_f_f".$id_form};
		//echo "I17 · BB2_P7: " . ${"i17_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " .${"i17_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i19_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i19_a_f".$id_form};
		${"i19_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i19_b_f".$id_form};
		${"i19_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i19_c_f".$id_form};
		${"i19_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i19_d_f".$id_form};
		//echo "I19 · BB2_P8: " . ${"i19_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " .${"i19_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " .${"i19_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}  . " // " .${"i19_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i20_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i20_a_f".$id_form};
		${"i20_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i20_b_f".$id_form};
		${"i20_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i20_c_f".$id_form};
		//echo "I20 · BB2_P9: " . ${"i20_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " .${"i20_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " .${"i20_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		

		if (${"bb2_p10_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==0) {
			${"i21_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i21_res_f".$id_form};
		}

		${"i23_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i23_f".$id_form};
		//echo "I23 · BB3_P1: " . ${"i23_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		
		${"i24_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i24_a_f".$id_form};
		${"i24_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=(${"i24_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==0 && strlen($info_hotels[$i]["bb3_p2_2"])==0 ? ${"i24_b_f".$id_form} : ${"i24_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		${"i24_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=(${"i24_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==0 && strlen($info_hotels[$i]["bb3_p2_3"])==0 ? ${"i24_c_f".$id_form} : ${"i24_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		${"i24_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=(${"i24_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==0 && strlen($info_hotels[$i]["bb3_p2_4"])==0 ? ${"i24_d_f".$id_form} : ${"i24_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
		
		//echo "I24 · BB3_P2: " . ${"i24_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i24_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i24_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"i24_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . "<br/>";
		
		${"i25_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i25_f".$id_form};
		//echo "I25 · BB3_P3: " . ${"i25_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i26_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i26_a_f".$id_form};
		//echo "I26 · BB3_P4: " . ${"i26_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i27_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i27_f".$id_form};
		//echo "I27 · BB3_P5: " . ${"i27_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i28_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i28_f".$id_form};
		//echo "I28 · BB3_P6: " . ${"i28_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i29_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i29_f".$id_form};
		//echo "I29 · BB3_P7: " . ${"i29_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i31_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i31_f".$id_form};
		//echo "I31 · BB3_P8: " . ${"i31_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i32_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=(${"bb3_p9_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]}==0 && strlen($info_hotels[$i]["bb3_p9_1"])==0 ? ${"i32_f".$id_form} : ${"i32_f".$id_form."_".$info_hotels[$i]["id_establiment"]});
	
		/*${"i32_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i32_f".$id_form};*/
		//echo "I32 · BB3_P9: " . ${"i32_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i33_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i33_f".$id_form};
		//echo "I33 · BB3_P10: " . ${"i33_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
		
		${"i34_f".$id_form."_".$info_hotels[$i]["id_establiment"]}=${"i34_f".$id_form};
		//echo "I34 · BB3_P11: " . ${"i34_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
	}
	//echo "<br/><br/><br/>";


/************* DESDOBLAMENT INDICADORS PARCIALS ****************/
//echo "DESDOBLAMENT INDICADORS PARCIALS: <br/><br/>";

//echo "<b>FORMULARI: " . $id_form . "</b><br/>";
$query_hotels = mysqli_query($mysqli, "SELECT * FROM icirchot_form_usu WHERE tipus = 2 AND id_form = " . $id_form);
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

//echo "I6 · Clients: " . ${"i6_1_f".$id_form} . "<br/>";
//echo "I6 · Proveïdors: " . ${"i6_2_f".$id_form} . "<br/>";
//echo "I6 · Processos: " . ${"i6_3_f".$id_form} . "<br/>";
for ($i=0; $i<count($info_hotels); $i++){	
	//echo "<b>Establiment: ".$info_hotels[$i]["id_establiment"]."</b><br/>";
	/**** indicadors parcials per establiment ****/
	${"i6_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i6_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i6_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]})/2;
	${"i6_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i6_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
	${"i6_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i6_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i6_e_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i6_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i6_g_f".$id_form."_".$info_hotels[$i]["id_establiment"]})/4;

	//echo "I6 · Clients: " . ${"i6_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
	//echo "I6 · Proveïdors: " . ${"i6_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
	//echo "I6 · Processos: " . ${"i6_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
}
//echo "<br/><br/><br/>";



/************* OBTENCIÓ INDICADORS PARCIALS *****************/
$contador_inserts=0;
//echo "OBTENCIÓ INDICADORS PARCIALS //  VECTORS // BBS: <br/><br/>";

//echo "<b>FORMULARI: " . $id_form . "</b><br/>";

$query_hotels = mysqli_query($mysqli, "SELECT * FROM icirchot_form_usu WHERE tipus = 2 AND id_form = " . $id_form);
$info_hotels = array();
if (mysqli_num_rows($query_hotels)>0) {
	while ($row_hotel = mysqli_fetch_assoc($query_hotels)) {
		$info_hotels[] = $row_hotel;
	}
}

/**** indicadors parcials per cadena ****/
${"IP1_f".$id_form} = (${"i1_a_f".$id_form} + ${"i1_b_f".$id_form} + ${"i1_c_f".$id_form})/3;
//echo "IP1: " . ${"IP1_f".$id_form} . "<br/>";

${"IP2_f".$id_form} = (${"i2_a_f".$id_form} + ${"i2_b_f".$id_form} + ${"i2_c_f".$id_form})/3;
//echo "IP2: " . ${"IP2_f".$id_form} . "<br/>";

${"IP3_f".$id_form} = ${"i3_f".$id_form};
//echo "IP3: " . ${"IP3_f".$id_form} . "<br/>";

${"IP4_f".$id_form} = ${"i4_d_f".$id_form};
//echo "IP4: " . ${"IP4_f".$id_form} . "<br/>";

${"IP5_f".$id_form} = ${"i5_f".$id_form};
//echo "IP5: " . ${"IP5_f".$id_form} . "<br/>";

${"IP6_a_f".$id_form} = ${"i6_1_f".$id_form};
${"IP6_b_f".$id_form} = ${"i6_2_f".$id_form};
${"IP6_c_f".$id_form} = ${"i6_3_f".$id_form};
//echo "IP6: " . ${"IP6_a_f".$id_form} . " // " . ${"IP6_b_f".$id_form} . " // " . ${"IP6_c_f".$id_form} . "<br/>";

${"IP7_f".$id_form} = ${"i7_f".$id_form};
//echo "IP7: " . ${"IP7_f".$id_form} . "<br/>";

${"IP8_f".$id_form} = (${"i8_a_f".$id_form} + ${"i8_f_f".$id_form})/2;
//echo "IP8: " . ${"IP8_f".$id_form} . "<br/>";

${"IP9_f".$id_form} = ${"i9_f".$id_form};
//echo "IP9: " . ${"IP9_f".$id_form} . "<br/>";

${"IP10_f".$id_form} = ${"i10_f".$id_form};
//echo "IP10: " . ${"IP10_f".$id_form} . "<br/>";

${"IP11_f".$id_form} = ${"i11_f".$id_form};
//echo "IP11: " . ${"IP11_f".$id_form} . "<br/>";

${"IP12_f".$id_form} = ${"i12_f".$id_form};
//echo "IP12: " . ${"IP12_f".$id_form} . "<br/>";

${"IP13_f".$id_form} = ${"i13_f".$id_form};
//echo "IP13: " . ${"IP13_f".$id_form} . "<br/>";

${"IP14_f".$id_form} = ${"i14_f".$id_form};
//echo "IP14: " . ${"IP14_f".$id_form} . "<br/>";

${"IP15_f".$id_form} = (${"i15_a_f".$id_form});
//echo "IP15: " . ${"IP15_f".$id_form} . "<br/>";

${"IP16_f".$id_form} = ${"i16_f".$id_form};
//echo "IP16: " . ${"IP16_f".$id_form} . "<br/>";

${"IP17_f".$id_form} = (${"i17_e_f".$id_form} + ${"i17_f_f".$id_form})/2;
//echo "IP17: " . ${"IP17_f".$id_form} . "<br/>";

${"IP18_f".$id_form} = ${"i18_f".$id_form};
//echo "IP18: " . ${"IP18_f".$id_form} . "<br/>";

${"IP19_f".$id_form} = (${"i19_a_f".$id_form} + ${"i19_b_f".$id_form} + ${"i19_c_f".$id_form} + ${"i19_d_f".$id_form})/4;
//echo "IP19: " . ${"IP19_f".$id_form} . "<br/>";

${"IP20_f".$id_form} = (${"i20_a_f".$id_form} + ${"i20_b_f".$id_form} + ${"i20_c_f".$id_form})/3;
//echo "IP20: " . ${"IP20_f".$id_form} . "<br/>";


$denominador = 6;//(${"i21_d_f".$id_form}==0 && ${"i21_e_f".$id_form}==0 && ${"i21_f_f".$id_form}==0 ? 3 : (${"i21_d_f".$id_form}==0 || ${"i21_e_f".$id_form} || ${"i21_f_f".$id_form}==0 ? 5 : 6));

//${"IP21_f".$id_form} = (${"i21_a_f".$id_form} + ${"i21_b_f".$id_form} + ${"i21_c_f".$id_form} + ${"i21_d_f".$id_form} + ${"i21_e_f".$id_form} + ${"i21_f_f".$id_form})/$denominador;
${"IP21_f".$id_form} = (${"i21_res2_f".$id_form} + ${"i21_res_f".$id_form})/2;
//echo "IP21 · 1: " . ${"i21_res2_f".$id_form} . "// IP21 · 2: " . ${"i21_res_f".$id_form};
//echo " --> Total IP21: " . ${"IP21_f".$id_form} . "<br/>";
	

${"IP22_f".$id_form} = ${"i22_f".$id_form};
//echo "IP22: " . ${"IP22_f".$id_form} . "<br/>";

${"IP23_f".$id_form} = ${"i23_f".$id_form};
//echo "IP23: " . ${"IP23_f".$id_form} . "<br/>";

${"IP24_f".$id_form} = (${"i24_a_f".$id_form} + ${"i24_b_f".$id_form} + ${"i24_c_f".$id_form} + ${"i24_d_f".$id_form})/4;
//echo "IP24: " . ${"IP24_f".$id_form} . "<br/>";

${"IP25_f".$id_form} = ${"i25_f".$id_form};
//echo "IP25: " . ${"IP25_f".$id_form} . "<br/>";

${"IP26_f".$id_form} = (${"i26_a_f".$id_form} + ${"i26_b_f".$id_form})/2;
//echo "IP26: " . ${"IP26_f".$id_form} . "<br/>";

${"IP27_f".$id_form} = ${"i27_f".$id_form};
//echo "IP27: " . ${"IP27_f".$id_form} . "<br/>";

${"IP28_f".$id_form} = ${"i28_f".$id_form};
//echo "IP28: " . ${"IP28_f".$id_form} . "<br/>";

${"IP29_f".$id_form} = ${"i29_f".$id_form};
//echo "IP29: " . ${"IP29_f".$id_form} . "<br/>";

${"IP31_f".$id_form} = ${"i31_f".$id_form};
//echo "IP31: " . ${"IP31_f".$id_form} . "<br/>";

${"IP32_f".$id_form} = ${"i32_f".$id_form};
//echo "IP32: " . ${"IP32_f".$id_form} . "<br/>";

${"IP33_f".$id_form} = ${"i33_f".$id_form};
//echo "IP33: " . ${"IP33_f".$id_form} . "<br/>";

${"IP34_f".$id_form} = ${"i34_f".$id_form};
//echo "IP34: " . ${"IP34_f".$id_form} . "<br/>";


//echo "<br/>";
${"V11_f".$id_form} = (${"IP1_f".$id_form} + ${"IP2_f".$id_form} + ${"IP3_f".$id_form} + ${"IP4_f".$id_form}) / 4;
//echo "V1.1: " . ${"V11_f".$id_form} . "<br/>";

${"V12_f".$id_form} = (${"IP5_f".$id_form} + ${"IP6_a_f".$id_form} + ${"IP6_b_f".$id_form} + ${"IP6_c_f".$id_form}) / 4;
//echo "V1.2: " . ${"V12_f".$id_form} . "<br/>";

${"V13_f".$id_form} = (${"IP7_f".$id_form} + ${"IP8_f".$id_form} + ${"IP9_f".$id_form} + ${"IP10_f".$id_form}) / 4;
//echo "V1.3: " . ${"V13_f".$id_form} . "<br/>";

${"V21_f".$id_form} = (${"IP11_f".$id_form} + ${"IP12_f".$id_form} + ${"IP13_f".$id_form}) / 3;
//echo "V2.1: " . ${"V21_f".$id_form} . "<br/>";

${"V22_f".$id_form} = (${"IP14_f".$id_form} + ${"IP15_f".$id_form} + ${"IP16_f".$id_form} + ${"IP17_f".$id_form} + ${"IP18_f".$id_form}) / 5;
//echo "V2.2: " . ${"V22_f".$id_form} . "<br/>";

${"V23_f".$id_form} = (${"IP19_f".$id_form} + ${"IP20_f".$id_form} + ${"IP21_f".$id_form} + ${"IP22_f".$id_form}) / 4;
//echo "V2.3: " . ${"V23_f".$id_form} . "<br/>";

${"V31_f".$id_form} = (${"IP23_f".$id_form} + ${"IP24_f".$id_form} + ${"IP25_f".$id_form} + ${"IP26_f".$id_form}) / 4;
//echo "V3.1: " . ${"V31_f".$id_form} . "<br/>";

${"V32_f".$id_form} = (${"IP27_f".$id_form} + ${"IP28_f".$id_form} + ${"IP29_f".$id_form}) / 3;
//echo "V3.2: " . ${"V32_f".$id_form} . "<br/>";

${"V33_f".$id_form} = (${"IP31_f".$id_form} + ${"IP32_f".$id_form} + ${"IP33_f".$id_form} + ${"IP34_f".$id_form}) / 4;
//echo "V3.3: " . ${"V33_f".$id_form} . "<br/>";


//echo "<br/>";
${"BB1_f".$id_form} = (${"V11_f".$id_form} + ${"V12_f".$id_form} + ${"V13_f".$id_form}) / 3;
//echo "BB1: " . ${"BB1_f".$id_form} . "<br/>";

${"BB2_f".$id_form} = (${"V21_f".$id_form} + ${"V22_f".$id_form} + ${"V23_f".$id_form}) / 3;
//echo "BB2: " . ${"BB2_f".$id_form} . "<br/>";

${"BB3_f".$id_form} = (${"V31_f".$id_form} + ${"V32_f".$id_form} + ${"V33_f".$id_form}) / 3;
//echo "BB3: " . ${"BB3_f".$id_form} . "<br/>";


//echo "<br/>";
${"CIRCHOT_f".$id_form} = (${"BB1_f".$id_form} + ${"BB2_f".$id_form} + ${"BB3_f".$id_form}) / 3;
//echo "i|CIRCHOT: " . ${"CIRCHOT_f".$id_form} . "<br/>";


//INSERT BBDD
$query = mysqli_query($mysqli, "INSERT INTO icirchot_ind_usu (id_form, id_usuari, id_establiment, tipus, 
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
																".$id_form.", ".$info_form["id_usuari"].",NULL, 1,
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
																".${"CIRCHOT_f".$id_form}.",2023);");

if ($query) $contador_inserts++;

for ($i=0; $i<count($info_hotels); $i++){	
	//echo "<b>Establiment: ".$info_hotels[$i]["id_establiment"]."</b><br/>";
	/**** indicadors parcials per establiment ****/
	${"IP1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i1_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i1_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i1_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]})/3;
	//echo "IP1: " . ${"IP1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"IP2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i2_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i2_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i2_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]})/3;
	//echo "IP2: " . ${"IP2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"IP3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i3_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
	//echo "IP3: " . ${"IP3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"IP4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i4_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
	//echo "IP4: " . ${"IP4_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"IP5_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i5_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
	//echo "IP5: " . ${"IP5_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"IP6_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i6_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
	${"IP6_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i6_2_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
	${"IP6_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i6_3_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
	//echo "IP6: " . ${"IP6_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"IP6_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . " // " . ${"IP6_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"IP7_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i7_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
	//echo "IP7: " . ${"IP7_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"IP8_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i8_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i8_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]})/2;
	//echo "IP8: " . ${"IP8_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"IP9_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i9_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
	//echo "IP9: " . ${"IP9_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"IP10_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i10_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
	//echo "IP10: " . ${"IP10_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"IP11_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i11_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
	//echo "IP11: " . ${"IP11_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"IP12_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i12_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
	//echo "IP12: " . ${"IP12_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"IP13_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i13_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
	//echo "IP13: " . ${"IP13_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"IP14_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i14_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
	//echo "IP14: " . ${"IP14_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"IP15_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i15_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} );
	//echo "IP15: " . ${"IP15_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"IP16_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i16_1_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
	//echo "IP16: " . ${"IP16_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"IP17_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i17_e_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i17_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]})/2;
	//echo "IP17: " . ${"IP17_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
	
	${"IP18_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i18_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
	//echo "IP18: " . ${"IP18_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"IP19_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i19_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i19_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i19_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i19_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]})/4;
	//echo "IP19: " . ${"IP19_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"IP20_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i20_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i20_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i20_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]})/3;
	//echo "IP20: " . ${"IP20_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";
 	
	//$denominador = ($info_hotels[$i]["bb2_p10_4"]==0 && $info_hotels[$i]["bb2_p10_5"]==0 ? 3 : ($info_hotels[$i]["bb2_p10_4"]==0 || $info_hotels[$i]["bb2_p10_5"]==0 ? 4 : 5));
	//${"IP21_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i21_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i21_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i21_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i21_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i21_e_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i21_f_f".$id_form."_".$info_hotels[$i]["id_establiment"]})/$denominador;
	
	${"IP21_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i21_res_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i21_res2_f".$id_form."_".$info_hotels[$i]["id_establiment"]})/2;
	//echo "IP21: " . ${"IP21_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"IP22_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i22_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
	//echo "IP22: " . ${"IP22_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"IP23_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i23_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
	//echo "IP23: " . ${"IP23_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"IP24_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"i24_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i24_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i24_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"i24_d_f".$id_form."_".$info_hotels[$i]["id_establiment"]})/4;
	//echo "IP24: " . ${"IP24_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"IP25_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i25_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
	//echo "IP25: " . ${"IP25_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"IP26_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"IP26_f".$id_form};
	//echo "IP26: " . ${"IP26_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"IP27_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i27_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
	//echo "IP27: " . ${"IP27_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"IP28_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i28_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
	//echo "IP28: " . ${"IP28_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"IP29_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i29_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
	//echo "IP29: " . ${"IP29_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"IP31_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i31_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
	//echo "IP31: " . ${"IP31_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"IP32_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i32_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
	//echo "IP32: " . ${"IP32_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"IP33_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i33_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
	//echo "IP33: " . ${"IP33_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"IP34_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = ${"i34_f".$id_form."_".$info_hotels[$i]["id_establiment"]};
	//echo "IP34: " . ${"IP34_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	//echo "<br/>";
	${"V11_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"IP1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP4_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) / 4;
	//echo "V1.1: " . ${"V11_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"V12_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"IP5_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP6_a_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP6_b_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP6_c_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) / 4;
	//echo "V1.2: " . ${"V12_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"V13_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"IP7_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP8_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP9_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP10_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) / 4;
	//echo "V1.3: " . ${"V13_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"V21_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"IP11_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP12_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP13_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) / 3;
	//echo "V2.1: " . ${"V21_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"V22_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"IP14_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP15_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP16_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP17_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP18_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) / 5;
	//echo "V2.2: " . ${"V22_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"V23_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"IP19_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP20_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP21_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP22_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) / 4;
	//echo "V2.3: " . ${"V23_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"V31_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"IP23_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP24_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP25_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP26_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) / 4;
	//echo "V3.1: " . ${"V31_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"V32_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"IP27_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP28_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP29_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) / 3;
	//echo "V3.2: " . ${"V32_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"V33_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"IP31_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP32_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP33_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"IP34_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) / 4;
	//echo "V3.3: " . ${"V33_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";


	//echo "<br/>";
	${"BB1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"V11_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"V12_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"V13_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) / 3;
	//echo "BB1: " . ${"BB1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"BB2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"V21_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"V22_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"V23_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) / 3;
	//echo "BB2: " . ${"BB2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

	${"BB3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"V31_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"V32_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"V33_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) / 3;
	//echo "BB3: " . ${"BB3_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";


	//echo "<br/>";
	${"CIRCHOT_f".$id_form."_".$info_hotels[$i]["id_establiment"]} = (${"BB1_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"BB2_f".$id_form."_".$info_hotels[$i]["id_establiment"]} + ${"BB3_f".$id_form."_".$info_hotels[$i]["id_establiment"]}) / 3;
	//echo "i|CIRCHOT: " . ${"CIRCHOT_f".$id_form."_".$info_hotels[$i]["id_establiment"]} . "<br/>";

		//INSERT BBDD
	$query = mysqli_query($mysqli, "INSERT INTO icirchot_ind_usu (id_form, id_usuari, id_establiment, tipus, 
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
																	".$id_form.", ".$info_form["id_usuari"].",".$info_hotels[$i]["id_establiment"].", 2,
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
//echo "<br/><br/><br/>";
echo "ok";
?>