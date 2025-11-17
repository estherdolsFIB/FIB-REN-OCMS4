<?php
include_once('../../config_impulsa/config_recursos_test.php');
error_reporting(0);
$calc = $_POST["calc"];
$sector = substr($_POST["sector"],0,4);
$illa = $_POST["illa"];
$formatdades = $_POST["formatdades"];
$num_ocupats = intval($_POST["num_ocupats"]);
$unitat = 1;
if ($formatdades == 2) $unitat = 1000;
if ($formatdades == 3) $unitat = 1000000;

/*** variables plantilles ***/
$usu_joomla = $_POST["usu_joomla"];
$titol_plantilla = $_POST["titol_plantilla"];

if ($calc==1) {
	
	$total_actiu = floatval($_POST["total_actiu"]);
	$total_actiu_1 = (empty($_POST["total_actiu_1"]) ? "NULL" : floatval($_POST["total_actiu_1"]));
	$total_actiu_2 = (empty($_POST["total_actiu_2"]) ? "NULL" : floatval($_POST["total_actiu_2"]));
	$total_actiu_3 = (empty($_POST["total_actiu_3"]) ? "NULL" : floatval($_POST["total_actiu_3"]));
	$total_actiu_4 = (empty($_POST["total_actiu_4"]) ? "NULL" : floatval($_POST["total_actiu_4"]));
	$patrimoni_net = floatval($_POST["patrimoni_net"]);
	$patrimoni_net_1 = (empty($_POST["patrimoni_net_1"]) ? "NULL" : floatval($_POST["patrimoni_net_1"]));
	$patrimoni_net_2 = (empty($_POST["patrimoni_net_2"]) ? "NULL" : floatval($_POST["patrimoni_net_2"]));
	$patrimoni_net_3 = (empty($_POST["patrimoni_net_3"]) ? "NULL" : floatval($_POST["patrimoni_net_3"]));
	$patrimoni_net_4 = (empty($_POST["patrimoni_net_4"]) ? "NULL" : floatval($_POST["patrimoni_net_4"]));
	$passiu_no_corrent = floatval($_POST["passiu_no_corrent"]);
	$passiu_no_corrent_1 = (empty($_POST["passiu_no_corrent_1"]) ? "NULL" : floatval($_POST["passiu_no_corrent_1"]));
	$passiu_no_corrent_2 = (empty($_POST["passiu_no_corrent_2"]) ? "NULL" : floatval($_POST["passiu_no_corrent_2"]));
	$passiu_no_corrent_3 = (empty($_POST["passiu_no_corrent_3"]) ? "NULL" : floatval($_POST["passiu_no_corrent_3"]));
	$passiu_no_corrent_4 = (empty($_POST["passiu_no_corrent_4"]) ? "NULL" : floatval($_POST["passiu_no_corrent_4"]));
	$passiu_corrent = floatval($_POST["passiu_corrent"]);
	$passiu_corrent_1 = (empty($_POST["passiu_corrent_1"]) ? "NULL" : floatval($_POST["passiu_corrent_1"]));
	$passiu_corrent_2 = (empty($_POST["passiu_corrent_2"]) ? "NULL" : floatval($_POST["passiu_corrent_2"]));
	$passiu_corrent_3 = (empty($_POST["passiu_corrent_3"]) ? "NULL" : floatval($_POST["passiu_corrent_3"]));
	$passiu_corrent_4 = (empty($_POST["passiu_corrent_4"]) ? "NULL" : floatval($_POST["passiu_corrent_4"]));
	$xifra_negocis = floatval($_POST["xifra_negocis"]);
	$xifra_negocis_1 = (empty($_POST["xifra_negocis_1"]) ? "NULL" : floatval($_POST["xifra_negocis_1"]));
	$xifra_negocis_2 = (empty($_POST["xifra_negocis_2"]) ? "NULL" : floatval($_POST["xifra_negocis_2"]));
	$xifra_negocis_3 = (empty($_POST["xifra_negocis_3"]) ? "NULL" : floatval($_POST["xifra_negocis_3"]));
	$xifra_negocis_4 = (empty($_POST["xifra_negocis_4"]) ? "NULL" : floatval($_POST["xifra_negocis_4"]));
	$altres_ingressos = floatval($_POST["altres_ingressos"]);
	$altres_ingressos_1 = (empty($_POST["altres_ingressos_1"]) ? "NULL" : floatval($_POST["altres_ingressos_1"]));
	$altres_ingressos_2 = (empty($_POST["altres_ingressos_2"]) ? "NULL" : floatval($_POST["altres_ingressos_2"]));
	$altres_ingressos_3 = (empty($_POST["altres_ingressos_3"]) ? "NULL" : floatval($_POST["altres_ingressos_3"]));
	$altres_ingressos_4 = (empty($_POST["altres_ingressos_4"]) ? "NULL" : floatval($_POST["altres_ingressos_4"]));
	$despeses_financeres = floatval($_POST["despeses_financeres"]);
	$despeses_financeres_1 = (empty($_POST["despeses_financeres_1"]) ? "NULL" : floatval($_POST["despeses_financeres_1"]));
	$despeses_financeres_2 = (empty($_POST["despeses_financeres_2"]) ? "NULL" : floatval($_POST["despeses_financeres_2"]));
	$despeses_financeres_3 = (empty($_POST["despeses_financeres_3"]) ? "NULL" : floatval($_POST["despeses_financeres_3"]));
	$despeses_financeres_4 = (empty($_POST["despeses_financeres_4"]) ? "NULL" : floatval($_POST["despeses_financeres_4"]));
	$resultat_abans_impostos = floatval($_POST["resultat_abans_impostos"]);
	$resultat_abans_impostos_1 = (empty($_POST["resultat_abans_impostos_1"]) ? "NULL" : floatval($_POST["resultat_abans_impostos_1"]));
	$resultat_abans_impostos_2 = (empty($_POST["resultat_abans_impostos_2"]) ? "NULL" : floatval($_POST["resultat_abans_impostos_2"]));
	$resultat_abans_impostos_3 = (empty($_POST["resultat_abans_impostos_3"]) ? "NULL" : floatval($_POST["resultat_abans_impostos_3"]));
	$resultat_abans_impostos_4 = (empty($_POST["resultat_abans_impostos_4"]) ? "NULL" : floatval($_POST["resultat_abans_impostos_4"]));


	$mysqli->query("SET NAMES utf8"); 
	
	$sql = $mysqli->query("INSERT INTO irating_calc1_form(cnae,treballadors,illa,ud_mesura, 
	actiu_total_1,actiu_total_2,actiu_total_3,actiu_total_4,actiu_total_5, 
	passiu_corr_1,passiu_corr_2,passiu_corr_3,passiu_corr_4,passiu_corr_5,
	passiu_no_corr_1,passiu_no_corr_2,passiu_no_corr_3,passiu_no_corr_4,passiu_no_corr_5,
	patrimoni_net_1,patrimoni_net_2,patrimoni_net_3,patrimoni_net_4,patrimoni_net_5,
	import_net_1,import_net_2,import_net_3,import_net_4,import_net_5,
	altres_ingresos_1,altres_ingresos_2,altres_ingresos_3,altres_ingresos_4,altres_ingresos_5,
	despeses_finan_1,despeses_finan_2,despeses_finan_3,despeses_finan_4,despeses_finan_5,
	res_abans_imp_1,res_abans_imp_2,res_abans_imp_3,res_abans_imp_4,res_abans_imp_5,exercici, usu_joomla, titol_plantilla) VALUES (
	'".$sector."',".$num_ocupats.",".$illa.",".$formatdades.","
	.$total_actiu.",".$total_actiu_1.",".$total_actiu_2.",".$total_actiu_3.",".$total_actiu_4.","
	.$passiu_corrent.",".$passiu_corrent_1.",".$passiu_corrent_2.",".$passiu_corrent_3.",".$passiu_corrent_4.","
	.$passiu_no_corrent.",".$passiu_no_corrent_1.",".$passiu_no_corrent_2.",".$passiu_no_corrent_3.",".$passiu_no_corrent_4.","
	.$patrimoni_net.",".$patrimoni_net_1.",".$patrimoni_net_2.",".$patrimoni_net_3.",".$patrimoni_net_4.","
	.$xifra_negocis.",".$xifra_negocis_1.",".$xifra_negocis_2.",".$xifra_negocis_3.",".$xifra_negocis_4.","
	.$altres_ingressos.",".$altres_ingressos_1.",".$altres_ingressos_2.",".$altres_ingressos_3.",".$altres_ingressos_4.","
	.$despeses_financeres.",".$despeses_financeres_1.",".$despeses_financeres_2.",".$despeses_financeres_3.",".$despeses_financeres_4.","
	.$resultat_abans_impostos.",".$resultat_abans_impostos_1.",".$resultat_abans_impostos_2.",".$resultat_abans_impostos_3.",".$resultat_abans_impostos_4.","
	."2022,".$usu_joomla.",'".$titol_plantilla."')");
	

	$lastID = mysqli_insert_id($mysqli); //identificador únic del formulari
	
	$ROE = ($resultat_abans_impostos/$patrimoni_net)*100;
	
	$ROE_1 = "NULL"; $ROE_2 = "NULL";$ROE_3 = "NULL";$ROE_4 = "NULL";
	if(!is_null($resultat_abans_impostos_1) && $patrimoni_net_1!=0){
		$ROE_1 = ($resultat_abans_impostos_1/$patrimoni_net_1)*100;
	}
	if(!is_null($resultat_abans_impostos_2) && $patrimoni_net_2!=0){
		$ROE_2 = ($resultat_abans_impostos_2/$patrimoni_net_2)*100;
	}
	if(!is_null($resultat_abans_impostos_3) && $patrimoni_net_3!=0){
		$ROE_3 = ($resultat_abans_impostos_3/$patrimoni_net_3)*100;
	}
	if(!is_null($resultat_abans_impostos_4) && $patrimoni_net_4!=0){
		$ROE_4 = ($resultat_abans_impostos_4/$patrimoni_net_4)*100;
	}
	$ROA = (($resultat_abans_impostos - $despeses_financeres)/$total_actiu)*100;
	//echo $ROA.'/////';
	$ROA_1 = "NULL"; $ROA_2 = "NULL";$ROA_3 = "NULL";$ROA_4 = "NULL";
	if(!is_null($resultat_abans_impostos_1) && !is_null($despeses_financeres_1) && $total_actiu_1!=0){
		$ROA_1 = (($resultat_abans_impostos_1 - $despeses_financeres_1)/$total_actiu_1)*100;
	}
	if(!is_null($resultat_abans_impostos_2) && !is_null($despeses_financeres_2) && $total_actiu_2!=0){
		$ROA_2 = (($resultat_abans_impostos_2 - $despeses_financeres_2)/$total_actiu_2)*100;
	}
	if(!is_null($resultat_abans_impostos_3) && !is_null($despeses_financeres_3) && $total_actiu_3!=0){
		$ROA_3 = (($resultat_abans_impostos_3 - $despeses_financeres_3)/$total_actiu_3)*100;
	}
	if(!is_null($resultat_abans_impostos_4) && !is_null($despeses_financeres_4) && $total_actiu_4!=0){
		$ROA_4 = (($resultat_abans_impostos_4 - $despeses_financeres_4)/$total_actiu_4)*100;
	}
	
	
	$palan_financer = ((($passiu_corrent+$passiu_no_corrent+$patrimoni_net)/$patrimoni_net)*($resultat_abans_impostos/($resultat_abans_impostos-$despeses_financeres)));
	
	$palan_financer_1 = "NULL"; $palan_financer_2 = "NULL"; $palan_financer_3 = "NULL"; $palan_financer_4 = "NULL";
	if(!is_null($passiu_corrent_1) && !is_null($patrimoni_net_1) && $patrimoni_net_1 !=0 && !is_null($resultat_abans_impostos_1) && !is_null($despeses_financeres_1) && ($resultat_abans_impostos_1-$despeses_financeres_1)!= 0){
		$palan_financer_1 = ((($passiu_corrent_1+$passiu_no_corrent_1+$patrimoni_net_1)/$patrimoni_net_1)*($resultat_abans_impostos_1/($resultat_abans_impostos_1-$despeses_financeres_1)));
	}
	if(!is_null($passiu_corrent_2) && !is_null($patrimoni_net_2) && $patrimoni_net_2 !=0 && !is_null($resultat_abans_impostos_2) && !is_null($despeses_financeres_2) && ($resultat_abans_impostos_2-$despeses_financeres_2)!= 0){
		$palan_financer_2 = ((($passiu_corrent_2+$passiu_no_corrent_2+$patrimoni_net_2)/$patrimoni_net_2)*($resultat_abans_impostos_2/($resultat_abans_impostos_2-$despeses_financeres_2)));
	}
	if(!is_null($passiu_corrent_3) && !is_null($patrimoni_net_3) && $patrimoni_net_3 !=0 && !is_null($resultat_abans_impostos_3) && !is_null($despeses_financeres_3) && ($resultat_abans_impostos_3-$despeses_financeres_3)!= 0){
		$palan_financer_3 = ((($passiu_corrent_3+$passiu_no_corrent_3+$patrimoni_net_3)/$patrimoni_net_3)*($resultat_abans_impostos_3/($resultat_abans_impostos_3-$despeses_financeres_3)));
	}
	if(!is_null($passiu_corrent_4) && !is_null($patrimoni_net_4) && $patrimoni_net_4 !=0 && !is_null($resultat_abans_impostos_4) && !is_null($despeses_financeres_4) && ($resultat_abans_impostos_4-$despeses_financeres_4)!= 0){
		$palan_financer_4 = ((($passiu_corrent_4+$passiu_no_corrent_4+$patrimoni_net_4)/$patrimoni_net_4)*($resultat_abans_impostos_4/($resultat_abans_impostos_4-$despeses_financeres_4)));
	}
	
	
	
	$marge = (($resultat_abans_impostos-$despeses_financeres)/($xifra_negocis+$altres_ingressos))*100;
	//echo $marge.'/////';
	$marge_1 = "NULL"; $marge_2 = "NULL"; $marge_3 = "NULL"; $marge_4 = "NULL"; 
	
	
	if(!is_null($resultat_abans_impostos_1) && !is_null($despeses_financeres_1) && !is_null($xifra_negocis_1) && !is_null($altres_ingressos_1) && 		($xifra_negocis_1+$altres_ingressos_1)!=0){
		$marge_1 = (($resultat_abans_impostos_1-$despeses_financeres_1)/($xifra_negocis_1+$altres_ingressos_1))*100;
	}

	if(!is_null($resultat_abans_impostos_2) && !is_null($despeses_financeres_2) && !is_null($xifra_negocis_2) && !is_null($altres_ingressos_2) && 
		($xifra_negocis_2+$altres_ingressos_2)!=0){
		$marge_2 = (($resultat_abans_impostos_2-$despeses_financeres_2)/($xifra_negocis_2+$altres_ingressos_2))*100;
	}
	if(!is_null($resultat_abans_impostos_3) && !is_null($despeses_financeres_3) && !is_null($xifra_negocis_3) && !is_null($altres_ingressos_3) && 
		($xifra_negocis_3+$altres_ingressos_3)!=0){
		$marge_3 = (($resultat_abans_impostos_3-$despeses_financeres_3)/($xifra_negocis_3+$altres_ingressos_3))*100;
	}
	if(!is_null($resultat_abans_impostos_4) && !is_null($despeses_financeres_4) && !is_null($xifra_negocis_4) && !is_null($altres_ingressos_4) && 
		($xifra_negocis_4+$altres_ingressos_4)!=0){
		$marge_4 =(($resultat_abans_impostos_4-$despeses_financeres_4)/($xifra_negocis_4+$altres_ingressos_4))*100;
	}
	$rotacio = (($xifra_negocis+$altres_ingressos)/$total_actiu);
	$rotacio_1 = "NULL"; $rotacio_2 = "NULL"; $rotacio_3 = "NULL"; $rotacio_4 = "NULL"; 
	if(!is_null($xifra_negocis_1) && !is_null($altres_ingressos_1) && !is_null($total_actiu_1) && $total_actiu_1 != 0){
		$rotacio_1 = (($xifra_negocis_1+$altres_ingressos_1)/$total_actiu_1);
	}
	if(!is_null($xifra_negocis_2) && !is_null($altres_ingressos_2) && !is_null($total_actiu_2) && $total_actiu_2 != 0){
		$rotacio_2 = (($xifra_negocis_2+$altres_ingressos_2)/$total_actiu_2);
	}
	if(!is_null($xifra_negocis_3) && !is_null($altres_ingressos_3) && !is_null($total_actiu_3) && $total_actiu_3 != 0){
		$rotacio_3 = (($xifra_negocis_3+$altres_ingressos_3)/$total_actiu_3);
	}
	if(!is_null($xifra_negocis_4) && !is_null($altres_ingressos_4) && !is_null($total_actiu_4) && $total_actiu_4 != 0){
		$rotacio_4 = (($xifra_negocis_4+$altres_ingressos_4)/$total_actiu_4);
	}

	//id,id_form,illa,mida,sector,roe_1,roe_2,roe_3,roe_4,roe_5,roa_1,roa_2,roa_3,roa_4,palan_financer_1,palan_financer_2,palan_financer_3,palan_financer_4,palan_financer_5,marge_1,marge_2,marge_3,marge_4,marge_5,rotacio_1,rotacio_2,rotacio_3,rotacio_4,rotacio_5,exercici,
	$id_mida = 0;
	if ($num_ocupats>9999999) {
		$id_mida = 4;
	}else{
		$sql = $mysqli->query("SELECT id FROM general_mida WHERE min_treb<=".$num_ocupats." AND max_treb>=".$num_ocupats) or trigger_error($mysqli->error);;
		//echo "SELECT id FROM general_mida WHERE min_treb<=".$num_ocupats." AND max_treb>=".$num_ocupats;
		//$resultado=$mysqli->query("SELECT * FROM general_mida WHERE min_treb<=".$num_ocupats." AND max_treb>=".$num_ocupats) 
		$index = 0;
		while($row = mysqli_fetch_assoc($sql)){ // bucle per emmagatzemar les dades en una matriu associativa.
			 $id_mida = $row["id"];
		}
		$sql_sector = $mysqli->query("SELECT id_divisio_2018 FROM taula_cnae_4 WHERE cnae = '".$sector."'");
		$res = mysqli_fetch_assoc($sql_sector);
		/*$row[] = dbGetAll($sql);
		$id_mida = $row[0]["id"];*/
	}
	
	$sql2 = $mysqli->query("insert into irating_calc1_resultat(
	id_form,illa,mida,sector,
	roe_1,roe_2,roe_3,roe_4,roe_5, 
	roa_1,roa_2,roa_3,roa_4, roa_5,
	palan_financer_1,palan_financer_2,palan_financer_3,palan_financer_4,palan_financer_5,
	marge_1,marge_2,marge_3,marge_4,marge_5,
	rotacio_1,rotacio_2,rotacio_3,rotacio_4,rotacio_5,exercici, form_conjunt, usu_joomla) VALUES(
	".$lastID.",".$illa.",".$id_mida.",'".$res["id_divisio_2018"]."',"
	.$ROE.",".$ROE_1.",".$ROE_2.",".$ROE_3.",".$ROE_4.","
	.$ROA.",".$ROA_1.",".$ROA_2.",".$ROA_3.",".$ROA_4.","
	.$palan_financer.",".$palan_financer_1.",".$palan_financer_2.",".$palan_financer_3.",".$palan_financer_4.","
	.$marge.",".$marge_1.",".$marge_2.",".$marge_3.",".$marge_4.","
	.$rotacio.",".$rotacio_1.",".$rotacio_2.",".$rotacio_3.",".$rotacio_4.
	",2022,0,".$usu_joomla.")");

	echo $lastID;


}elseif ($calc==2) {
	//calculadora 2 
	$num_ocupats_1 = (empty($_POST["num_ocupats_1"]) ? "NULL" : floatval($_POST["num_ocupats_1"]));
	$num_ocupats_2 = (empty($_POST["num_ocupats_2"]) ? "NULL" : floatval($_POST["num_ocupats_2"]));
	$num_ocupats_3 = (empty($_POST["num_ocupats_3"]) ? "NULL" : floatval($_POST["num_ocupats_3"]));
	$num_ocupats_4 = (empty($_POST["num_ocupats_4"]) ? "NULL" : floatval($_POST["num_ocupats_4"]));
	$total_actiu = floatval($_POST["total_actiu"]);
	$total_actiu_1 = (empty($_POST["total_actiu_1"]) ? "NULL" : floatval($_POST["total_actiu_1"]));
	$total_actiu_2 = (empty($_POST["total_actiu_2"]) ? "NULL" : floatval($_POST["total_actiu_2"]));
	$total_actiu_3 = (empty($_POST["total_actiu_3"]) ? "NULL" : floatval($_POST["total_actiu_3"]));
	$total_actiu_4 = (empty($_POST["total_actiu_4"]) ? "NULL" : floatval($_POST["total_actiu_4"]));
	$passiu_corrent = floatval($_POST["passiu_corrent"]);
	$passiu_corrent_1 = (empty($_POST["passiu_corrent_1"]) ? "NULL" : floatval($_POST["passiu_corrent_1"]));
	$passiu_corrent_2 = (empty($_POST["passiu_corrent_2"]) ? "NULL" : floatval($_POST["passiu_corrent_2"]));
	$passiu_corrent_3 = (empty($_POST["passiu_corrent_3"]) ? "NULL" : floatval($_POST["passiu_corrent_3"]));
	$passiu_corrent_4 = (empty($_POST["passiu_corrent_4"]) ? "NULL" : floatval($_POST["passiu_corrent_4"]));
	$passiu_no_corrent = floatval($_POST["passiu_no_corrent"]);
	$passiu_no_corrent_1 = (empty($_POST["passiu_no_corrent_1"]) ? "NULL" : floatval($_POST["passiu_no_corrent_1"]));
	$passiu_no_corrent_2 = (empty($_POST["passiu_no_corrent_2"]) ? "NULL" : floatval($_POST["passiu_no_corrent_2"]));
	$passiu_no_corrent_3 = (empty($_POST["passiu_no_corrent_3"]) ? "NULL" : floatval($_POST["passiu_no_corrent_3"]));
	$passiu_no_corrent_4 = (empty($_POST["passiu_no_corrent_4"]) ? "NULL" : floatval($_POST["passiu_no_corrent_4"]));
	$despeses_personal = floatval($_POST["despeses_personal"]);
	$despeses_personal_1 = (empty($_POST["despeses_personal_1"]) ? "NULL" : floatval($_POST["despeses_personal_1"]));
	$despeses_personal_2 = (empty($_POST["despeses_personal_2"]) ? "NULL" : floatval($_POST["despeses_personal_2"]));
	$despeses_personal_3 = (empty($_POST["despeses_personal_3"]) ? "NULL" : floatval($_POST["despeses_personal_3"]));
	$despeses_personal_4 = (empty($_POST["despeses_personal_4"]) ? "NULL" : floatval($_POST["despeses_personal_4"]));
	$despeses_financeres = floatval($_POST["despeses_financeres"]);
	$despeses_financeres_1 = (empty($_POST["despeses_financeres_1"]) ? "NULL" : floatval($_POST["despeses_financeres_1"]));
	$despeses_financeres_2 = (empty($_POST["despeses_financeres_2"]) ? "NULL" : floatval($_POST["despeses_financeres_2"]));
	$despeses_financeres_3 = (empty($_POST["despeses_financeres_3"]) ? "NULL" : floatval($_POST["despeses_financeres_3"]));
	$despeses_financeres_4 = (empty($_POST["despeses_financeres_4"]) ? "NULL" : floatval($_POST["despeses_financeres_4"]));
	$amortitzacio_immobilitzat = floatval($_POST["amortitzacio_immobilitzat"]);
	$amortitzacio_immobilitzat_1 = (empty($_POST["amortitzacio_immobilitzat_1"]) ? "NULL" : floatval($_POST["amortitzacio_immobilitzat_1"]));
	$amortitzacio_immobilitzat_2 = (empty($_POST["amortitzacio_immobilitzat_2"]) ? "NULL" : floatval($_POST["amortitzacio_immobilitzat_2"]));
	$amortitzacio_immobilitzat_3 = (empty($_POST["amortitzacio_immobilitzat_3"]) ? "NULL" : floatval($_POST["amortitzacio_immobilitzat_3"]));
	$amortitzacio_immobilitzat_4 = (empty($_POST["amortitzacio_immobilitzat_4"]) ? "NULL" : floatval($_POST["amortitzacio_immobilitzat_4"]));
	$resultat_abans_impostos = floatval($_POST["resultat_abans_impostos"]);
	$resultat_abans_impostos_1 = (empty($_POST["resultat_abans_impostos_1"]) ? "NULL" : floatval($_POST["resultat_abans_impostos_1"]));
	$resultat_abans_impostos_2 = (empty($_POST["resultat_abans_impostos_2"]) ? "NULL" : floatval($_POST["resultat_abans_impostos_2"]));
	$resultat_abans_impostos_3 = (empty($_POST["resultat_abans_impostos_3"]) ? "NULL" : floatval($_POST["resultat_abans_impostos_3"]));
	$resultat_abans_impostos_4 = (empty($_POST["resultat_abans_impostos_4"]) ? "NULL" : floatval($_POST["resultat_abans_impostos_4"]));
	
	//id,cnae,treballadors,illa,ud_mesura,actiu_total_1,actiu_total_2,actiu_total_3,actiu_total_4,actiu_total_5,passiu_corr_1,passiu_corr_2,passiu_corr_3,passiu_corr_4,passiu_corr_5,passiu_no_corr_1,passiu_no_corr_2,passiu_no_corr_3,passiu_no_corr_4,passiu_no_corr_5,despeses_personal_1,despeses_personal_2,despeses_personal_3,despeses_personal_4,despeses_personal_5,despeses_finan_1,despeses_finan_2,despeses_finan_3,despeses_finan_4,despeses_finan_5,amort_immo_1,amort_immo_2,amort_immo_3,amort_immo_4,amort_immo_5,res_abans_imp_1,res_abans_imp_2,res_abans_imp_3,res_abans_imp_4,res_abans_imp_5,exercici
	
	$mysqli->query("SET NAMES utf8"); 
	
	$sql = $mysqli->query("INSERT INTO irating_calc2_form(cnae,treballadors_1,treballadors_2,treballadors_3,treballadors_4,treballadors_5,illa,ud_mesura,actiu_total_1,actiu_total_2,actiu_total_3,actiu_total_4,actiu_total_5,passiu_corr_1,passiu_corr_2,passiu_corr_3,passiu_corr_4,passiu_corr_5,passiu_no_corr_1,passiu_no_corr_2,passiu_no_corr_3,passiu_no_corr_4,passiu_no_corr_5,despeses_personal_1,despeses_personal_2,despeses_personal_3,despeses_personal_4,despeses_personal_5,despeses_finan_1,despeses_finan_2,despeses_finan_3,despeses_finan_4,despeses_finan_5,amort_immo_1,amort_immo_2,amort_immo_3,amort_immo_4,amort_immo_5,res_abans_imp_1,res_abans_imp_2,res_abans_imp_3,res_abans_imp_4,res_abans_imp_5,exercici, usu_joomla, titol_plantilla) VALUES (
	'".$sector."',".$num_ocupats.",".$num_ocupats_1.",".$num_ocupats_2.",".$num_ocupats_3.",".$num_ocupats_4.",".$illa.",".$formatdades.","
	.$total_actiu.",".$total_actiu_1.",".$total_actiu_2.",".$total_actiu_3.",".$total_actiu_4.","
	.$passiu_corrent.",".$passiu_corrent_1.",".$passiu_corrent_2.",".$passiu_corrent_3.",".$passiu_corrent_4.","
	.$passiu_no_corrent.",".$passiu_no_corrent_1.",".$passiu_no_corrent_2.",".$passiu_no_corrent_3.",".$passiu_no_corrent_4.","
	.$despeses_personal.",".$despeses_personal_1.",".$despeses_personal_2.",".$despeses_personal_3.",".$despeses_personal_4.","
	.$despeses_financeres.",".$despeses_financeres_1.",".$despeses_financeres_2.",".$despeses_financeres_3.",".$despeses_financeres_4.","
	.$amortitzacio_immobilitzat.",".$amortitzacio_immobilitzat_1.",".$amortitzacio_immobilitzat_2.",".$amortitzacio_immobilitzat_3.",".$amortitzacio_immobilitzat_4.","
	.$resultat_abans_impostos.",".$resultat_abans_impostos_1.",".$resultat_abans_impostos_2.",".$resultat_abans_impostos_3.",".$resultat_abans_impostos_4.","
	."2022,".$usu_joomla.",'".$titol_plantilla."')");

	$lastID = mysqli_insert_id($mysqli); //identificador únic del formulari
	
	
	$productivitat_capital = ($resultat_abans_impostos-$despeses_personal-$despeses_financeres-$amortitzacio_immobilitzat)/$total_actiu;
	$productivitat_capital_1 = "NULL"; $productivitat_capital_2 = "NULL";$productivitat_capital_3 = "NULL";$productivitat_capital_4 = "NULL";
	if(!is_null($total_actiu_1) && $total_actiu_1!=0){
		$productivitat_capital_1 = ($resultat_abans_impostos_1-$despeses_personal_1-$despeses_financeres_1-$amortitzacio_immobilitzat_1)/$total_actiu_1;
	}
	if(!is_null($total_actiu_2) && $total_actiu_2!=0){
		$productivitat_capital_2 = ($resultat_abans_impostos_2-$despeses_personal_2-$despeses_financeres_2-$amortitzacio_immobilitzat_2)/$total_actiu_2;
	}
	if(!is_null($total_actiu_3) && $total_actiu_3!=0){
		$productivitat_capital_3 = ($resultat_abans_impostos_3-$despeses_personal_3-$despeses_financeres_3-$amortitzacio_immobilitzat_3)/$total_actiu_3;
	}
	if(!is_null($total_actiu_4) && $total_actiu_4!=0){
		$productivitat_capital_4 = ($resultat_abans_impostos_4-$despeses_personal_4-$despeses_financeres_4-$amortitzacio_immobilitzat_4)/$total_actiu_4;
	}
	
	$cost_financer_mitja = $despeses_financeres/($passiu_corrent+$passiu_no_corrent)*-100;
	$cost_financer_mitja_1 = "NULL"; $cost_financer_mitja_2 = "NULL"; $cost_financer_mitja_3 = "NULL"; $cost_financer_mitja_4 = "NULL";
	if($passiu_corrent_1+$passiu_no_corrent_1>0){
		$cost_financer_mitja_1 = $despeses_financeres_1/($passiu_corrent_1+$passiu_no_corrent_1)*-100;
	}
	if($passiu_corrent_2+$passiu_no_corrent_2>0){
		$cost_financer_mitja_2 = $despeses_financeres_2/($passiu_corrent_2+$passiu_no_corrent_2)*-100;
	}
	if($passiu_corrent_3+$passiu_no_corrent_3>0){
		$cost_financer_mitja_3 = $despeses_financeres_3/($passiu_corrent_3+$passiu_no_corrent_3)*-100;
	}
	if($passiu_corrent_4+$passiu_no_corrent_4>0){
		$cost_financer_mitja_4 = $despeses_financeres_4/($passiu_corrent_4+$passiu_no_corrent_4)*-100;
	}
	
	$productivitat_treball = ($resultat_abans_impostos-$despeses_personal-$despeses_financeres-$amortitzacio_immobilitzat)*$unitat/$num_ocupats;
	$productivitat_treball_1 = "NULL"; $productivitat_treball_2 = "NULL"; $productivitat_treball_3 = "NULL"; $productivitat_treball_4 = "NULL"; 
	if ($num_ocupats_1>0) {
		$productivitat_treball_1 = ($resultat_abans_impostos_1-$despeses_personal_1-$despeses_financeres_1-$amortitzacio_immobilitzat_1)*$unitat/$num_ocupats_1;
	}
	if ($num_ocupats_2>0) {
		$productivitat_treball_2 = ($resultat_abans_impostos_2-$despeses_personal_2-$despeses_financeres_2-$amortitzacio_immobilitzat_2)*$unitat/$num_ocupats_2;
	}
	if ($num_ocupats_3>0) {
		$productivitat_treball_3 = ($resultat_abans_impostos_3-$despeses_personal_3-$despeses_financeres_3-$amortitzacio_immobilitzat_3)*$unitat/$num_ocupats_3;
	}
	if ($num_ocupats_4>0) {
		$productivitat_treball_4 = ($resultat_abans_impostos_4-$despeses_personal_4-$despeses_financeres_4-$amortitzacio_immobilitzat_4)*$unitat/$num_ocupats_4;
	}
	
	$costos_laborals = (($despeses_personal*$unitat)/$num_ocupats)/($productivitat_treball)*(-1);
	$costos_laborals_1 = "NULL"; $costos_laborals_2 = "NULL"; $costos_laborals_3 = "NULL"; $costos_laborals_4 = "NULL"; 
	if ($num_ocupats_1 > 0){
		$costos_laborals_1 = (($despeses_personal_1*$unitat)/$num_ocupats_1)/($productivitat_treball_1)*(-1);
	}
	if ($num_ocupats_2 > 0){
		$costos_laborals_2 = (($despeses_personal_2*$unitat)/$num_ocupats_2)/($productivitat_treball_2)*(-1);
	}
	if ($num_ocupats_3 > 0){
		$costos_laborals_3 = (($despeses_personal_3*$unitat)/$num_ocupats_3)/($productivitat_treball_3)*(-1);
	}
	if ($num_ocupats_4 > 0){
		$costos_laborals_4 = (($despeses_personal_4*$unitat)/$num_ocupats_4)/($productivitat_treball_4)*(-1);
	}
	
	$despeses_personal_treballador = $despeses_personal*$unitat/$num_ocupats*(-1);
	$despeses_personal_treballador_1 = "NULL"; $despeses_personal_treballador_2 = "NULL"; $despeses_personal_treballador_3 = "NULL"; $despeses_personal_treballador_4 = "NULL"; 
	if ($num_ocupats_1>0) {
		$despeses_personal_treballador_1 = $despeses_personal_1*$unitat/$num_ocupats_1*(-1);
	}
	if ($num_ocupats_2>0) {
		$despeses_personal_treballador_2 = $despeses_personal_2*$unitat/$num_ocupats_2*(-1);
	}
	if ($num_ocupats_3>0) {
		$despeses_personal_treballador_3 = $despeses_personal_3*$unitat/$num_ocupats_3*(-1);
	}
	if ($num_ocupats_4>0) {
		$despeses_personal_treballador_4 = $despeses_personal_4*$unitat/$num_ocupats_4*(-1);
	}
	
	$id_mida = 0;
	if ($num_ocupats>9999999) {
		$id_mida = 4;
	}else{
		$sql = $mysqli->query("SELECT id FROM general_mida WHERE min_treb<=".$num_ocupats." AND max_treb>=".$num_ocupats) or trigger_error($mysqli->error);;
		//echo "SELECT id FROM general_mida WHERE min_treb<=".$num_ocupats." AND max_treb>=".$num_ocupats;
		//$resultado=$mysqli->query("SELECT * FROM general_mida WHERE min_treb<=".$num_ocupats." AND max_treb>=".$num_ocupats) 
		$index = 0;
		while($row = mysqli_fetch_assoc($sql)){ // bucle per emmagatzemar les dades en una matriu associativa.
			 $id_mida = $row["id"];
		}
		$sql_sector = $mysqli->query("SELECT id_divisio_2018 FROM taula_cnae_4 WHERE cnae = '".$sector."'");
		$res = mysqli_fetch_assoc($sql_sector);
		/*$row[] = dbGetAll($sql);
		$id_mida = $row[0]["id"];*/
	}
	//id,id_form,illa,mida,sector,prod_capital_1,prod_capital_2,prod_capital_3,prod_capital_4,prod_capital_5,cost_finan_1,cost_finan_2,cost_finan_3,cost_finan_4,cost_finan_5,prod_treball_1,prod_treball_2,prod_treball_3,prod_treball_4,prod_treball_5,cost_laboral_1,cost_laboral_2,cost_laboral_3,cost_laboral_4,cost_laboral_5,despeses_pers_1,despeses_pers_2,despeses_pers_3,despeses_pers_4,despeses_pers_5,exercici
	$sql = $mysqli->query("INSERT INTO irating_calc2_resultat(id_form,illa,mida,sector,prod_capital_1,prod_capital_2,prod_capital_3,prod_capital_4,prod_capital_5,cost_finan_1,cost_finan_2,cost_finan_3,cost_finan_4,cost_finan_5,prod_treball_1,prod_treball_2,prod_treball_3,prod_treball_4,prod_treball_5,cost_laboral_1,cost_laboral_2,cost_laboral_3,cost_laboral_4,cost_laboral_5,despeses_pers_1,despeses_pers_2,despeses_pers_3,despeses_pers_4,despeses_pers_5,exercici, form_conjunt, usu_joomla) VALUES (
	".$lastID.",".$illa.",".$id_mida.",'".$res["id_divisio_2018"]."'," .$productivitat_capital.",".$productivitat_capital_1.",".$productivitat_capital_2.",".$productivitat_capital_3.",".$productivitat_capital_4.","
	.$cost_financer_mitja.",".$cost_financer_mitja_1.",".$cost_financer_mitja_2.",".$cost_financer_mitja_3.",".$cost_financer_mitja_4.","
	.$productivitat_treball.",".$productivitat_treball_1.",".$productivitat_treball_2.",".$productivitat_treball_3.",".$productivitat_treball_4.","
	.$costos_laborals.",".$costos_laborals_1.",".$costos_laborals_2.",".$costos_laborals_3.",".$costos_laborals_4."," .$despeses_personal_treballador.",".$despeses_personal_treballador_1.",".$despeses_personal_treballador_2.",".$despeses_personal_treballador_3.",".$despeses_personal_treballador_4.",2022,0,".$usu_joomla.")");
	
	echo $lastID;
	






}elseif ($calc==3) {
	$actiu_corrent = floatval($_POST["actiu_corrent"]);
	$actiu_corrent_1 = (empty($_POST["actiu_corrent_1"]) ? "NULL" : floatval($_POST["actiu_corrent_1"]));
	$actiu_corrent_2 = (empty($_POST["actiu_corrent_2"]) ? "NULL" : floatval($_POST["actiu_corrent_2"]));
	$actiu_corrent_3 = (empty($_POST["actiu_corrent_3"]) ? "NULL" : floatval($_POST["actiu_corrent_3"]));
	$actiu_corrent_4 = (empty($_POST["actiu_corrent_4"]) ? "NULL" : floatval($_POST["actiu_corrent_4"]));
	$actiu_no_corrent = floatval($_POST["actiu_no_corrent"]);
	$actiu_no_corrent_1 = (empty($_POST["actiu_no_corrent_1"]) ? "NULL" : floatval($_POST["actiu_no_corrent_1"]));
	$actiu_no_corrent_2 = (empty($_POST["actiu_no_corrent_2"]) ? "NULL" : floatval($_POST["actiu_no_corrent_2"]));
	$actiu_no_corrent_3 = (empty($_POST["actiu_no_corrent_3"]) ? "NULL" : floatval($_POST["actiu_no_corrent_3"]));
	$actiu_no_corrent_4 = (empty($_POST["actiu_no_corrent_4"]) ? "NULL" : floatval($_POST["actiu_no_corrent_4"]));
	$passiu_no_corrent = floatval($_POST["passiu_no_corrent"]);
	$passiu_no_corrent_1 = (empty($_POST["passiu_no_corrent_1"]) ? "NULL" : floatval($_POST["passiu_no_corrent_1"]));
	$passiu_no_corrent_2 = (empty($_POST["passiu_no_corrent_2"]) ? "NULL" : floatval($_POST["passiu_no_corrent_2"]));
	$passiu_no_corrent_3 = (empty($_POST["passiu_no_corrent_3"]) ? "NULL" : floatval($_POST["passiu_no_corrent_3"]));
	$passiu_no_corrent_4 = (empty($_POST["passiu_no_corrent_4"]) ? "NULL" : floatval($_POST["passiu_no_corrent_4"]));
	$passiu_corrent = floatval($_POST["passiu_corrent"]);
	$passiu_corrent_1 = (empty($_POST["passiu_corrent_1"]) ? "NULL" : floatval($_POST["passiu_corrent_1"]));
	$passiu_corrent_2 = (empty($_POST["passiu_corrent_2"]) ? "NULL" : floatval($_POST["passiu_corrent_2"]));
	$passiu_corrent_3 = (empty($_POST["passiu_corrent_3"]) ? "NULL" : floatval($_POST["passiu_corrent_3"]));
	$passiu_corrent_4 = (empty($_POST["passiu_corrent_4"]) ? "NULL" : floatval($_POST["passiu_corrent_4"]));
	$patrimoni_net = floatval($_POST["patrimoni_net"]);
	$patrimoni_net_1 = (empty($_POST["patrimoni_net_1"]) ? "NULL" : floatval($_POST["patrimoni_net_1"]));
	$patrimoni_net_2 = (empty($_POST["patrimoni_net_2"]) ? "NULL" : floatval($_POST["patrimoni_net_2"]));
	$patrimoni_net_3 = (empty($_POST["patrimoni_net_3"]) ? "NULL" : floatval($_POST["patrimoni_net_3"]));
	$patrimoni_net_4 = (empty($_POST["patrimoni_net_4"]) ? "NULL" : floatval($_POST["patrimoni_net_4"]));
	$deutors_com = floatval($_POST["deutors_com"]);
	$deutors_com_1 = (empty($_POST["deutors_com_1"]) ? "NULL" : floatval($_POST["deutors_com_1"]));
	$deutors_com_2 = (empty($_POST["deutors_com_2"]) ? "NULL" : floatval($_POST["deutors_com_2"]));
	$deutors_com_3 = (empty($_POST["deutors_com_3"]) ? "NULL" : floatval($_POST["deutors_com_3"]));
	$deutors_com_4 = (empty($_POST["deutors_com_4"]) ? "NULL" : floatval($_POST["deutors_com_4"]));
	$deutes_llarg = floatval($_POST["deutes_llarg"]);
	$deutes_llarg_1 = (empty($_POST["deutes_llarg_1"]) ? "NULL" : floatval($_POST["deutes_llarg_1"]));
	$deutes_llarg_2 = (empty($_POST["deutes_llarg_2"]) ? "NULL" : floatval($_POST["deutes_llarg_2"]));
	$deutes_llarg_3 = (empty($_POST["deutes_llarg_3"]) ? "NULL" : floatval($_POST["deutes_llarg_3"]));
	$deutes_llarg_4 = (empty($_POST["deutes_llarg_4"]) ? "NULL" : floatval($_POST["deutes_llarg_4"]));
	$deutes_llarg_emp = floatval($_POST["deutes_llarg_emp"]);
	$deutes_llarg_emp_1 = (empty($_POST["deutes_llarg_emp_1"]) ? "NULL" : floatval($_POST["deutes_llarg_emp_1"]));
	$deutes_llarg_emp_2 = (empty($_POST["deutes_llarg_emp_2"]) ? "NULL" : floatval($_POST["deutes_llarg_emp_2"]));
	$deutes_llarg_emp_3 = (empty($_POST["deutes_llarg_emp_3"]) ? "NULL" : floatval($_POST["deutes_llarg_emp_3"]));
	$deutes_llarg_emp_4 = (empty($_POST["deutes_llarg_emp_4"]) ? "NULL" : floatval($_POST["deutes_llarg_emp_4"]));
	$deutes_curt = floatval($_POST["deutes_curt"]);
	$deutes_curt_1 = (empty($_POST["deutes_curt_1"]) ? "NULL" : floatval($_POST["deutes_curt_1"]));
	$deutes_curt_2 = (empty($_POST["deutes_curt_2"]) ? "NULL" : floatval($_POST["deutes_curt_2"]));
	$deutes_curt_3 = (empty($_POST["deutes_curt_3"]) ? "NULL" : floatval($_POST["deutes_curt_3"]));
	$deutes_curt_4 = (empty($_POST["deutes_curt_4"]) ? "NULL" : floatval($_POST["deutes_curt_4"]));
	$deutes_curt_emp = floatval($_POST["deutes_curt_emp"]);
	$deutes_curt_emp_1 = (empty($_POST["deutes_curt_emp_1"]) ? "NULL" : floatval($_POST["deutes_curt_emp_1"]));
	$deutes_curt_emp_2 = (empty($_POST["deutes_curt_emp_2"]) ? "NULL" : floatval($_POST["deutes_curt_emp_2"]));
	$deutes_curt_emp_3 = (empty($_POST["deutes_curt_emp_3"]) ? "NULL" : floatval($_POST["deutes_curt_emp_3"]));
	$deutes_curt_emp_4 = (empty($_POST["deutes_curt_emp_4"]) ? "NULL" : floatval($_POST["deutes_curt_emp_4"]));
	$xifra_negocis = floatval($_POST["xifra_negocis"]);
	$xifra_negocis_1 = (empty($_POST["xifra_negocis_1"]) ? "NULL" : floatval($_POST["xifra_negocis_1"]));
	$xifra_negocis_2 = (empty($_POST["xifra_negocis_2"]) ? "NULL" : floatval($_POST["xifra_negocis_2"]));
	$xifra_negocis_3 = (empty($_POST["xifra_negocis_3"]) ? "NULL" : floatval($_POST["xifra_negocis_3"]));
	$xifra_negocis_4 = (empty($_POST["xifra_negocis_4"]) ? "NULL" : floatval($_POST["xifra_negocis_4"]));
	$altres_ingressos = floatval($_POST["altres_ingressos"]);
	$altres_ingressos_1 = (empty($_POST["altres_ingressos_1"]) ? "NULL" : floatval($_POST["altres_ingressos_1"]));
	$altres_ingressos_2 = (empty($_POST["altres_ingressos_2"]) ? "NULL" : floatval($_POST["altres_ingressos_2"]));
	$altres_ingressos_3 = (empty($_POST["altres_ingressos_3"]) ? "NULL" : floatval($_POST["altres_ingressos_3"]));
	$altres_ingressos_4 = (empty($_POST["altres_ingressos_4"]) ? "NULL" : floatval($_POST["altres_ingressos_4"]));
	$amortitzacio_immobilitzat = floatval($_POST["amortitzacio_immobilitzat"]);
	$amortitzacio_immobilitzat_1 = (empty($_POST["amortitzacio_immobilitzat_1"]) ? "NULL" : floatval($_POST["amortitzacio_immobilitzat_1"]));
	$amortitzacio_immobilitzat_2 = (empty($_POST["amortitzacio_immobilitzat_2"]) ? "NULL" : floatval($_POST["amortitzacio_immobilitzat_2"]));
	$amortitzacio_immobilitzat_3 = (empty($_POST["amortitzacio_immobilitzat_3"]) ? "NULL" : floatval($_POST["amortitzacio_immobilitzat_3"]));
	$amortitzacio_immobilitzat_4 = (empty($_POST["amortitzacio_immobilitzat_4"]) ? "NULL" : floatval($_POST["amortitzacio_immobilitzat_4"]));
	$resultat_exercici = floatval($_POST["resultat_exercici"]);
	$resultat_exercici_1 = (empty($_POST["resultat_exercici_1"]) ? "NULL" : floatval($_POST["resultat_exercici_1"]));
	$resultat_exercici_2 = (empty($_POST["resultat_exercici_2"]) ? "NULL" : floatval($_POST["resultat_exercici_2"]));
	$resultat_exercici_3 = (empty($_POST["resultat_exercici_3"]) ? "NULL" : floatval($_POST["resultat_exercici_3"]));
	$resultat_exercici_4 = (empty($_POST["resultat_exercici_4"]) ? "NULL" : floatval($_POST["resultat_exercici_4"]));
	
	$mysqli->query("SET NAMES utf8"); 
	//id,cnae,treballadors,illa,ud_mesura,actiu_corr_1,actiu_corr_2,actiu_corr_3,actiu_corr_4,actiu_corr_5,actiu_no_corr_1,actiu_no_corr_2,actiu_no_corr_3,actiu_no_corr_4,actiu_no_corr_5,passiu_corr_1,passiu_corr_2,passiu_corr_3,passiu_corr_4,passiu_corr_5,passiu_no_corr_1,passiu_no_corr_2,passiu_no_corr_3,passiu_no_corr_4,passiu_no_corr_5,patrimoni_net_1,patrimoni_net_2,patrimoni_net_3,patrimoni_net_4,patrimoni_net_5,exercici
	
	
	$sql_form = $mysqli->query("INSERT INTO irating_calc3_form(cnae,treballadors,illa,ud_mesura,
	actiu_corr_1,actiu_corr_2,actiu_corr_3,actiu_corr_4,actiu_corr_5,
	actiu_no_corr_1,actiu_no_corr_2,actiu_no_corr_3,actiu_no_corr_4,actiu_no_corr_5,
	passiu_corr_1,passiu_corr_2,passiu_corr_3,passiu_corr_4,passiu_corr_5,
	passiu_no_corr_1,passiu_no_corr_2,passiu_no_corr_3,passiu_no_corr_4,passiu_no_corr_5,
	patrimoni_net_1,patrimoni_net_2,patrimoni_net_3,patrimoni_net_4,patrimoni_net_5,
	deutors_com_1, deutors_com_2, deutors_com_3, deutors_com_4, deutors_com_5,
	deutes_llarg_1, deutes_llarg_2, deutes_llarg_3, deutes_llarg_4, deutes_llarg_5,
	deutes_llarg_emp_1, deutes_llarg_emp_2, deutes_llarg_emp_3, deutes_llarg_emp_4, deutes_llarg_emp_5,
	deutes_curt_1, deutes_curt_2, deutes_curt_3, deutes_curt_4, deutes_curt_5,
	deutes_curt_emp_1, deutes_curt_emp_2, deutes_curt_emp_3, deutes_curt_emp_4, deutes_curt_emp_5,
	import_net_1, import_net_2, import_net_3, import_net_4, import_net_5,
	altres_ingresos_1, altres_ingresos_2, altres_ingresos_3, altres_ingresos_4, altres_ingresos_5,
	amort_immo_1, amort_immo_2, amort_immo_3, amort_immo_4, amort_immo_5,
	resultat_exercici_1, resultat_exercici_2, resultat_exercici_3, resultat_exercici_4, resultat_exercici_5,
	exercici, usu_joomla, titol_plantilla) VALUES (
	'".$sector."',".$num_ocupats.",".$illa.",".$formatdades.","
	.$actiu_corrent.",".$actiu_corrent_1.",".$actiu_corrent_2.",".$actiu_corrent_3.",".$actiu_corrent_4.","
	.$actiu_no_corrent.",".$actiu_no_corrent_1.",".$actiu_no_corrent_2.",".$actiu_no_corrent_3.",".$actiu_no_corrent_4.","
	.$passiu_corrent.",".$passiu_corrent_1.",".$passiu_corrent_2.",".$passiu_corrent_3.",".$passiu_corrent_4.","
	.$passiu_no_corrent.",".$passiu_no_corrent_1.",".$passiu_no_corrent_2.",".$passiu_no_corrent_3.",".$passiu_no_corrent_4.","
	.$patrimoni_net.",".$patrimoni_net_1.",".$patrimoni_net_2.",".$patrimoni_net_3.",".$patrimoni_net_4.","
	.$deutors_com.",".$deutors_com_1.",".$deutors_com_2.",".$deutors_com_3.",".$deutors_com_4.","
	.$deutes_llarg.",".$deutes_llarg_1.",".$deutes_llarg_2.",".$deutes_llarg_3.",".$deutes_llarg_4.","
	.$deutes_llarg_emp.",".$deutes_llarg_emp_1.",".$deutes_llarg_emp_2.",".$deutes_llarg_emp_3.",".$deutes_llarg_emp_4.","
	.$deutes_curt.",".$deutes_curt_1.",".$deutes_curt_2.",".$deutes_curt_3.",".$deutes_curt_4.","
	.$deutes_curt_emp.",".$deutes_curt_emp_1.",".$deutes_curt_emp_2.",".$deutes_curt_emp_3.",".$deutes_curt_emp_4.","
	.$xifra_negocis.",".$xifra_negocis_1.",".$xifra_negocis_2.",".$xifra_negocis_3.",".$xifra_negocis_4.","
	.$altres_ingressos.",".$altres_ingressos_1.",".$altres_ingressos_2.",".$altres_ingressos_3.",".$altres_ingressos_4.","
	.$amortitzacio_immobilitzat.",".$amortitzacio_immobilitzat_1.",".$amortitzacio_immobilitzat_2.",".$amortitzacio_immobilitzat_3.",".$amortitzacio_immobilitzat_4.","
	.$resultat_exercici.",".$resultat_exercici_1.",".$resultat_exercici_2.",".$resultat_exercici_3.",".$resultat_exercici_4.","
	."2022,".$usu_joomla.",'".$titol_plantilla."')");

	$lastID = mysqli_insert_id($mysqli); //identificador únic del formulari
	
	$endeutament = ($passiu_no_corrent+$passiu_corrent+$patrimoni_net)/$patrimoni_net;
	$endeutament_1 = "NULL"; $endeutament_2 = "NULL"; $endeutament_3 = "NULL"; $endeutament_4 = "NULL";
	if(!is_null($patrimoni_net_1) && $patrimoni_net_1!=0){
		$endeutament_1 = ($passiu_no_corrent_1+$passiu_corrent_1+$patrimoni_net_1)/$patrimoni_net_1;
	}
	if(!is_null($patrimoni_net_2) && $patrimoni_net_2!=0){
		$endeutament_2 = ($passiu_no_corrent_2+$passiu_corrent_2+$patrimoni_net_2)/$patrimoni_net_2;
	}
	if(!is_null($patrimoni_net_3) && $patrimoni_net_3!=0){
		$endeutament_3 = ($passiu_no_corrent_3+$passiu_corrent_3+$patrimoni_net_3)/$patrimoni_net_3;
	}
	if(!is_null($patrimoni_net_4) && $patrimoni_net_4!=0){
		$endeutament_4 = ($passiu_no_corrent_4+$passiu_corrent_4+$patrimoni_net_4)/$patrimoni_net_4;
	}
	
	$solvencia = ($actiu_no_corrent+$actiu_corrent)/($passiu_no_corrent+$passiu_corrent);
	$solvencia_1 = "NULL"; $solvencia_2 = "NULL"; $solvencia_3 = "NULL"; $solvencia_4 = "NULL";
	if (!is_null($passiu_no_corrent_1) && !is_null($passiu_corrent_1) && ($passiu_corrent_1 + $passiu_no_corrent_1)!=0) {
		$solvencia_1 = ($actiu_no_corrent_1+$actiu_corrent_1)/($passiu_no_corrent_1+$passiu_corrent_1); 
	}
	if (!is_null($passiu_no_corrent_2) && !is_null($passiu_corrent_2) && ($passiu_corrent_2 + $passiu_no_corrent_2)!=0) {
		$solvencia_2 = ($actiu_no_corrent_2+$actiu_corrent_2)/($passiu_no_corrent_2+$passiu_corrent_2); 
	}
	if (!is_null($passiu_no_corrent_3) && !is_null($passiu_corrent_3) && ($passiu_corrent_3 + $passiu_no_corrent_3)!=0) {
		$solvencia_3 = ($actiu_no_corrent_3+$actiu_corrent_3)/($passiu_no_corrent_3+$passiu_corrent_3); 
	}
	if (!is_null($passiu_no_corrent_4) && !is_null($passiu_corrent_4) && ($passiu_corrent_4 + $passiu_no_corrent_4)!=0) {
		$solvencia_4 = ($actiu_no_corrent_4+$actiu_corrent_4)/($passiu_no_corrent_4+$passiu_corrent_4); 
	}
	
	$liquiditat = $actiu_corrent / $passiu_corrent;
	$liquiditat_1 = "NULL"; $liquiditat_2 = "NULL"; $liquiditat_3 = "NULL"; $liquiditat_4 ="NULL";
	if (!is_null($passiu_corrent_1) && $passiu_corrent_1 != 0) {
		$liquiditat_1 = $actiu_corrent_1 / $passiu_corrent_1;
	}
	if (!is_null($passiu_corrent_2) && $passiu_corrent_2 != 0) {
		$liquiditat_2 = $actiu_corrent_2 / $passiu_corrent_2;
	}
	if (!is_null($passiu_corrent_3) && $passiu_corrent_3 != 0) {
		$liquiditat_3 = $actiu_corrent_3 / $passiu_corrent_3;
	}
	if (!is_null($passiu_corrent_4) && $passiu_corrent_4 != 0) {
		$liquiditat_4 = $actiu_corrent_4 / $passiu_corrent_4;
	}
	
	$fons_maniobra = ($patrimoni_net+$passiu_no_corrent)/$actiu_no_corrent;
	$fons_maniobra_1 = "NULL"; $fons_maniobra_2 = "NULL"; $fons_maniobra_3 = "NULL"; $fons_maniobra_4 = "NULL"; 
	if(!is_null($actiu_no_corrent_1) && $actiu_no_corrent_1 != 0) {
		$fons_maniobra_1 = ($patrimoni_net_1+$passiu_no_corrent_1)/$actiu_no_corrent_1;
	}
	if(!is_null($actiu_no_corrent_2) && $actiu_no_corrent_2 != 0) {
		$fons_maniobra_2 = ($patrimoni_net_2+$passiu_no_corrent_2)/$actiu_no_corrent_2;
	}
	if(!is_null($actiu_no_corrent_3) && $actiu_no_corrent_3 != 0) {
		$fons_maniobra_3 = ($patrimoni_net_3+$passiu_no_corrent_3)/$actiu_no_corrent_3;
	}
	if(!is_null($actiu_no_corrent_4) && $actiu_no_corrent_4 != 0) {
		$fons_maniobra_4 = ($patrimoni_net_4+$passiu_no_corrent_4)/$actiu_no_corrent_4;
	}
	
	$autonomia_financera = $patrimoni_net/($patrimoni_net+$passiu_corrent+$passiu_no_corrent)*100;
	$autonomia_financera_1 = "NULL"; $autonomia_financera_2 = "NULL"; $autonomia_financera_3 = "NULL"; $autonomia_financera_4 = "NULL"; 
	if(!is_null($patrimoni_net_1) && !is_null($passiu_corrent_1) && !is_null($passiu_no_corrent_1) && ($patrimoni_net_1 + $passiu_corrent_1 + $passiu_no_corrent_1)!=0) {
		$autonomia_financera_1 = $patrimoni_net_1/($patrimoni_net_1+$passiu_corrent_1+$passiu_no_corrent_1)*100;
	}
	if(!is_null($patrimoni_net_2) && !is_null($passiu_corrent_2) && !is_null($passiu_no_corrent_2) && ($patrimoni_net_2 + $passiu_corrent_2 + $passiu_no_corrent_2)!=0) {
		$autonomia_financera_2 = $patrimoni_net_2/($patrimoni_net_2+$passiu_corrent_2+$passiu_no_corrent_2)*100;
	}
	if(!is_null($patrimoni_net_3) && !is_null($passiu_corrent_3) && !is_null($passiu_no_corrent_3) && ($patrimoni_net_3 + $passiu_corrent_3 + $passiu_no_corrent_3)!=0) {
		$autonomia_financera_3 = $patrimoni_net_3/($patrimoni_net_3+$passiu_corrent_3+$passiu_no_corrent_3)*100;
	}
	if(!is_null($patrimoni_net_4) && !is_null($passiu_corrent_4) && !is_null($passiu_no_corrent_4) && ($patrimoni_net_4 + $passiu_corrent_4 + $passiu_no_corrent_4)!=0) {
		$autonomia_financera_4 = $patrimoni_net_4/($patrimoni_net_4+$passiu_corrent_4+$passiu_no_corrent_4)*100;
	}
	
	$cobertura_deute = ($deutes_llarg + $deutes_curt + $deutes_llarg_emp + $deutes_curt_emp)/($resultat_exercici - $amortitzacio_immobilitzat);
	$cobertura_deute_1 = "NULL"; $cobertura_deute_2 = "NULL"; $cobertura_deute_3 = "NULL"; $cobertura_deute_4 = "NULL";
	if (!is_null($deutes_llarg_1) && !is_null($deutes_curt_1) && !is_null($deutes_llarg_emp_1) && !is_null($deutes_curt_emp_1) && !is_null($resultat_exercici_1) && !is_null($amortitzacio_immobilitzat_1) && ($resultat_exercici_1 - $amortitzacio_immobilitzat_1)!=0) {
		$cobertura_deute_1 = ($deutes_llarg_1 + $deutes_curt_1 + $deutes_llarg_emp_1 + $deutes_curt_emp_1)/($resultat_exercici_1 - $amortitzacio_immobilitzat_1);
	}
	if (!is_null($deutes_llarg_2) && !is_null($deutes_curt_2) && !is_null($deutes_llarg_emp_2) && !is_null($deutes_curt_emp_2) && !is_null($resultat_exercici_2) && !is_null($amortitzacio_immobilitzat_2) && ($resultat_exercici_2 - $amortitzacio_immobilitzat_2)!=0) {
		$cobertura_deute_2 = ($deutes_llarg_2 + $deutes_curt_2 + $deutes_llarg_emp_2 + $deutes_curt_emp_2)/($resultat_exercici_2 - $amortitzacio_immobilitzat_2); 
	}
	if (!is_null($deutes_llarg_3) && !is_null($deutes_curt_3) && !is_null($deutes_llarg_emp_3) && !is_null($deutes_curt_emp_3) && !is_null($resultat_exercici_3) && !is_null($amortitzacio_immobilitzat_3) && ($resultat_exercici_3 - $amortitzacio_immobilitzat_3)!=0) {
		$cobertura_deute_3 = ($deutes_llarg_3 + $deutes_curt_3 + $deutes_llarg_emp_3 + $deutes_curt_emp_3)/($resultat_exercici_3 - $amortitzacio_immobilitzat_3);
	}
	if (!is_null($deutes_llarg_4) && !is_null($deutes_curt_4) && !is_null($deutes_llarg_emp_4) && !is_null($deutes_curt_emp_4) && !is_null($resultat_exercici_4) && !is_null($amortitzacio_immobilitzat_4) && ($resultat_exercici_4 - $amortitzacio_immobilitzat_4)!=0) {
		$cobertura_deute_4 = ($deutes_llarg_4 + $deutes_curt_4 + $deutes_llarg_emp_4 + $deutes_curt_emp_4)/($resultat_exercici_4 - $amortitzacio_immobilitzat_4);
	}
	
	$cobrament = ($deutors_com/($xifra_negocis+$altres_ingressos))*360;
	$cobrament_1 = "NULL"; $cobrament_2 = "NULL"; $cobrament_3 = "NULL"; $cobrament_4 = "NULL";
	if (!is_null($deutors_com_1) && !is_null($xifra_negocis_1) && !is_null($altres_ingressos_1) && ($xifra_negocis_1 + $altres_ingressos_1)!=0){
		$cobrament_1 = ($deutors_com_1/($xifra_negocis_1 + $altres_ingressos_1))*360;
	}
	if (!is_null($deutors_com_2) && !is_null($xifra_negocis_2) && !is_null($altres_ingressos_2) && ($xifra_negocis_2 + $altres_ingressos_2)!=0){
		$cobrament_2 = ($deutors_com_2/($xifra_negocis_2 + $altres_ingressos_2))*360;
	}
	if (!is_null($deutors_com_3) && !is_null($xifra_negocis_3) && !is_null($altres_ingressos_3) && ($xifra_negocis_3 + $altres_ingressos_3)!=0){
		$cobrament_3 = ($deutors_com_3/($xifra_negocis_3 + $altres_ingressos_3))*360;
	}
	if (!is_null($deutors_com_4) && !is_null($xifra_negocis_4) && !is_null($altres_ingressos_4) && ($xifra_negocis_4 + $altres_ingressos_4)!=0){
		$cobrament_4 = ($deutors_com_4/($xifra_negocis_4 + $altres_ingressos_4))*360;
	}
	
	$id_mida = 0;
	if ($num_ocupats>9999999) {
		$id_mida = 4;
	}else{
		$sql = $mysqli->query("SELECT id FROM general_mida WHERE min_treb<=".$num_ocupats." AND max_treb>=".$num_ocupats) or trigger_error($mysqli->error);;
		//echo "SELECT id FROM general_mida WHERE min_treb<=".$num_ocupats." AND max_treb>=".$num_ocupats;
		//$resultado=$mysqli->query("SELECT * FROM general_mida WHERE min_treb<=".$num_ocupats." AND max_treb>=".$num_ocupats) 
		$index = 0;
		while($row = mysqli_fetch_assoc($sql)){ // bucle per emmagatzemar les dades en una matriu associativa.
			 $id_mida = $row["id"];
		}
		$sql_sector = $mysqli->query("SELECT id_divisio_2018 FROM taula_cnae_4 WHERE cnae = '".$sector."'");
		$res = mysqli_fetch_assoc($sql_sector);
		/*$row[] = dbGetAll($sql);
		$id_mida = $row[0]["id"];*/
	}
	
	//id_form, illa, mida, sector, endeutament_1, endeutament_2, endeutament_3, endeutament_4, endeutament_5, solvencia_1, solvencia_2, solvencia_3, solvencia_4, solvencia_5, liquiditat_1, liquiditat_2, liquiditat_3, liquiditat_4, liquiditat_5, fons_maniobra_1, fons_maniobra_2, fons_maniobra_3, fons_maniobra_4, fons_maniobra_5, autonomia_finan_1, autonomia_finan_2, autonomia_finan_3, autonomia_finan_4, autonomia_finan_5, exercici

	$sql_resultats = $mysqli->query("INSERT INTO irating_calc3_resultat(id_form, illa, mida, sector, 
	endeutament_1, endeutament_2, endeutament_3, endeutament_4, endeutament_5, 
	solvencia_1, solvencia_2, solvencia_3, solvencia_4, solvencia_5, 
	liquiditat_1, liquiditat_2, liquiditat_3, liquiditat_4, liquiditat_5, 
	fons_maniobra_1, fons_maniobra_2, fons_maniobra_3, fons_maniobra_4, fons_maniobra_5, 
	autonomia_finan_1, autonomia_finan_2, autonomia_finan_3, autonomia_finan_4, autonomia_finan_5, 
	cobertura_deute_1, cobertura_deute_2, cobertura_deute_3, cobertura_deute_4, cobertura_deute_5,
	cobrament_1, cobrament_2, cobrament_3, cobrament_4, cobrament_5,
	exercici, form_conjunt, usu_joomla) VALUES(
	".$lastID.",".$illa.",".$id_mida.",'".$res["id_divisio_2018"]."',
	".$endeutament.",".$endeutament_1.",".$endeutament_2.",".$endeutament_3.",".$endeutament_4.",
	".$solvencia.",".$solvencia_1.",".$solvencia_2.",".$solvencia_3.",".$solvencia_4.",
	".$liquiditat.",".$liquiditat_1.",".$liquiditat_2.",".$liquiditat_3.",".$liquiditat_4.",
	".$fons_maniobra.",".$fons_maniobra_1.",".$fons_maniobra_2.",".$fons_maniobra_3.",".$fons_maniobra_4.",
	".$autonomia_financera.",".$autonomia_financera_1.",".$autonomia_financera_2.",".$autonomia_financera_3.",".$autonomia_financera_4.",
	".$cobertura_deute.",".$cobertura_deute_1.",".$cobertura_deute_2.",".$cobertura_deute_3.",".$cobertura_deute_4.",
	".$cobrament.",".$cobrament_1.",".$cobrament_2.",".$cobrament_3.",".$cobrament_4."
	,2022,0,".$usu_joomla.")");
	
	if ($sql_form && $sql_resultats) echo $lastID;
	
	
}elseif ($calc == 4){
	//CALCULADORA CONJUNTA
	/*taula formulari --> irating_calc_total_form
		resultats-->generam les 3 taules
	*/
	$num_ocupats_1 = (empty($_POST["num_ocupats_1"]) ? "NULL" : floatval($_POST["num_ocupats_1"]));
	$num_ocupats_2 = (empty($_POST["num_ocupats_2"]) ? "NULL" : floatval($_POST["num_ocupats_2"]));
	$num_ocupats_3 = (empty($_POST["num_ocupats_3"]) ? "NULL" : floatval($_POST["num_ocupats_3"]));
	$num_ocupats_4 = (empty($_POST["num_ocupats_4"]) ? "NULL" : floatval($_POST["num_ocupats_4"]));
	$actiu_corrent = floatval($_POST["actiu_corrent"]);
	$actiu_corrent_1 = (empty($_POST["actiu_corrent_1"]) ? "NULL" : floatval($_POST["actiu_corrent_1"]));
	$actiu_corrent_2 = (empty($_POST["actiu_corrent_2"]) ? "NULL" : floatval($_POST["actiu_corrent_2"]));
	$actiu_corrent_3 = (empty($_POST["actiu_corrent_3"]) ? "NULL" : floatval($_POST["actiu_corrent_3"]));
	$actiu_corrent_4 = (empty($_POST["actiu_corrent_4"]) ? "NULL" : floatval($_POST["actiu_corrent_4"]));
	$actiu_no_corrent = floatval($_POST["actiu_no_corrent"]);
	$actiu_no_corrent_1 = (empty($_POST["actiu_no_corrent_1"]) ? "NULL" : floatval($_POST["actiu_no_corrent_1"]));
	$actiu_no_corrent_2 = (empty($_POST["actiu_no_corrent_2"]) ? "NULL" : floatval($_POST["actiu_no_corrent_2"]));
	$actiu_no_corrent_3 = (empty($_POST["actiu_no_corrent_3"]) ? "NULL" : floatval($_POST["actiu_no_corrent_3"]));
	$actiu_no_corrent_4 = (empty($_POST["actiu_no_corrent_4"]) ? "NULL" : floatval($_POST["actiu_no_corrent_4"]));
	$patrimoni_net = number_format($_POST["patrimoni_net"],2,'.','');
	
	//echo "ROE -->" . $patrimoni_net;
	$patrimoni_net_1 = (empty($_POST["patrimoni_net_1"]) ? "NULL" : floatval($_POST["patrimoni_net_1"]));
	$patrimoni_net_2 = (empty($_POST["patrimoni_net_2"]) ? "NULL" : floatval($_POST["patrimoni_net_2"]));
	$patrimoni_net_3 = (empty($_POST["patrimoni_net_3"]) ? "NULL" : floatval($_POST["patrimoni_net_3"]));
	$patrimoni_net_4 = (empty($_POST["patrimoni_net_4"]) ? "NULL" : floatval($_POST["patrimoni_net_4"]));
	$passiu_no_corrent = floatval($_POST["passiu_no_corrent"]);
	$passiu_no_corrent_1 = (empty($_POST["passiu_no_corrent_1"]) ? "NULL" : floatval($_POST["passiu_no_corrent_1"]));
	$passiu_no_corrent_2 = (empty($_POST["passiu_no_corrent_2"]) ? "NULL" : floatval($_POST["passiu_no_corrent_2"]));
	$passiu_no_corrent_3 = (empty($_POST["passiu_no_corrent_3"]) ? "NULL" : floatval($_POST["passiu_no_corrent_3"]));
	$passiu_no_corrent_4 = (empty($_POST["passiu_no_corrent_4"]) ? "NULL" : floatval($_POST["passiu_no_corrent_4"]));
	$passiu_corrent = floatval($_POST["passiu_corrent"]);
	$passiu_corrent_1 = (empty($_POST["passiu_corrent_1"]) ? "NULL" : floatval($_POST["passiu_corrent_1"]));
	$passiu_corrent_2 = (empty($_POST["passiu_corrent_2"]) ? "NULL" : floatval($_POST["passiu_corrent_2"]));
	$passiu_corrent_3 = (empty($_POST["passiu_corrent_3"]) ? "NULL" : floatval($_POST["passiu_corrent_3"]));
	$passiu_corrent_4 = (empty($_POST["passiu_corrent_4"]) ? "NULL" : floatval($_POST["passiu_corrent_4"]));
	$xifra_negocis = floatval($_POST["xifra_negocis"]);
	$xifra_negocis_1 = (empty($_POST["xifra_negocis_1"]) ? "NULL" : floatval($_POST["xifra_negocis_1"]));
	$xifra_negocis_2 = (empty($_POST["xifra_negocis_2"]) ? "NULL" : floatval($_POST["xifra_negocis_2"]));
	$xifra_negocis_3 = (empty($_POST["xifra_negocis_3"]) ? "NULL" : floatval($_POST["xifra_negocis_3"]));
	$xifra_negocis_4 = (empty($_POST["xifra_negocis_4"]) ? "NULL" : floatval($_POST["xifra_negocis_4"]));
	$altres_ingressos = floatval($_POST["altres_ingressos"]);
	$altres_ingressos_1 = (empty($_POST["altres_ingressos_1"]) ? "NULL" : floatval($_POST["altres_ingressos_1"]));
	$altres_ingressos_2 = (empty($_POST["altres_ingressos_2"]) ? "NULL" : floatval($_POST["altres_ingressos_2"]));
	$altres_ingressos_3 = (empty($_POST["altres_ingressos_3"]) ? "NULL" : floatval($_POST["altres_ingressos_3"]));
	$altres_ingressos_4 = (empty($_POST["altres_ingressos_4"]) ? "NULL" : floatval($_POST["altres_ingressos_4"]));
	$despeses_personal = floatval($_POST["despeses_personal"]);
	$despeses_personal_1 = (empty($_POST["despeses_personal_1"]) ? "NULL" : floatval($_POST["despeses_personal_1"]));
	$despeses_personal_2 = (empty($_POST["despeses_personal_2"]) ? "NULL" : floatval($_POST["despeses_personal_2"]));
	$despeses_personal_3 = (empty($_POST["despeses_personal_3"]) ? "NULL" : floatval($_POST["despeses_personal_3"]));
	$despeses_personal_4 = (empty($_POST["despeses_personal_4"]) ? "NULL" : floatval($_POST["despeses_personal_4"]));
	$despeses_financeres = floatval($_POST["despeses_financeres"]);
	$despeses_financeres_1 = (empty($_POST["despeses_financeres_1"]) ? "NULL" : floatval($_POST["despeses_financeres_1"]));
	$despeses_financeres_2 = (empty($_POST["despeses_financeres_2"]) ? "NULL" : floatval($_POST["despeses_financeres_2"]));
	$despeses_financeres_3 = (empty($_POST["despeses_financeres_3"]) ? "NULL" : floatval($_POST["despeses_financeres_3"]));
	$despeses_financeres_4 = (empty($_POST["despeses_financeres_4"]) ? "NULL" : floatval($_POST["despeses_financeres_4"]));
	$amortitzacio_immobilitzat = floatval($_POST["amortitzacio_immobilitzat"]);
	$amortitzacio_immobilitzat_1 = (empty($_POST["amortitzacio_immobilitzat_1"]) ? "NULL" : floatval($_POST["amortitzacio_immobilitzat_1"]));
	$amortitzacio_immobilitzat_2 = (empty($_POST["amortitzacio_immobilitzat_2"]) ? "NULL" : floatval($_POST["amortitzacio_immobilitzat_2"]));
	$amortitzacio_immobilitzat_3 = (empty($_POST["amortitzacio_immobilitzat_3"]) ? "NULL" : floatval($_POST["amortitzacio_immobilitzat_3"]));
	$amortitzacio_immobilitzat_4 = (empty($_POST["amortitzacio_immobilitzat_4"]) ? "NULL" : floatval($_POST["amortitzacio_immobilitzat_4"]));
	$resultat_abans_impostos = floatval($_POST["resultat_abans_impostos"]);
	$resultat_abans_impostos_1 = (empty($_POST["resultat_abans_impostos_1"]) ? "NULL" : floatval($_POST["resultat_abans_impostos_1"]));
	$resultat_abans_impostos_2 = (empty($_POST["resultat_abans_impostos_2"]) ? "NULL" : floatval($_POST["resultat_abans_impostos_2"]));
	$resultat_abans_impostos_3 = (empty($_POST["resultat_abans_impostos_3"]) ? "NULL" : floatval($_POST["resultat_abans_impostos_3"]));
	$resultat_abans_impostos_4 = (empty($_POST["resultat_abans_impostos_4"]) ? "NULL" : floatval($_POST["resultat_abans_impostos_4"]));
	$deutors_com = floatval($_POST["deutors_com"]);
	$deutors_com_1 = (empty($_POST["deutors_com_1"]) ? "NULL" : floatval($_POST["deutors_com_1"]));
	$deutors_com_2 = (empty($_POST["deutors_com_2"]) ? "NULL" : floatval($_POST["deutors_com_2"]));
	$deutors_com_3 = (empty($_POST["deutors_com_3"]) ? "NULL" : floatval($_POST["deutors_com_3"]));
	$deutors_com_4 = (empty($_POST["deutors_com_4"]) ? "NULL" : floatval($_POST["deutors_com_4"]));
	$deutes_llarg = floatval($_POST["deutes_llarg"]);
	$deutes_llarg_1 = (empty($_POST["deutes_llarg_1"]) ? "NULL" : floatval($_POST["deutes_llarg_1"]));
	$deutes_llarg_2 = (empty($_POST["deutes_llarg_2"]) ? "NULL" : floatval($_POST["deutes_llarg_2"]));
	$deutes_llarg_3 = (empty($_POST["deutes_llarg_3"]) ? "NULL" : floatval($_POST["deutes_llarg_3"]));
	$deutes_llarg_4 = (empty($_POST["deutes_llarg_4"]) ? "NULL" : floatval($_POST["deutes_llarg_4"]));
	$deutes_llarg_emp = floatval($_POST["deutes_llarg_emp"]);
	$deutes_llarg_emp_1 = (empty($_POST["deutes_llarg_emp_1"]) ? "NULL" : floatval($_POST["deutes_llarg_emp_1"]));
	$deutes_llarg_emp_2 = (empty($_POST["deutes_llarg_emp_2"]) ? "NULL" : floatval($_POST["deutes_llarg_emp_2"]));
	$deutes_llarg_emp_3 = (empty($_POST["deutes_llarg_emp_3"]) ? "NULL" : floatval($_POST["deutes_llarg_emp_3"]));
	$deutes_llarg_emp_4 = (empty($_POST["deutes_llarg_emp_4"]) ? "NULL" : floatval($_POST["deutes_llarg_emp_4"]));
	$deutes_curt = floatval($_POST["deutes_curt"]);
	$deutes_curt_1 = (empty($_POST["deutes_curt_1"]) ? "NULL" : floatval($_POST["deutes_curt_1"]));
	$deutes_curt_2 = (empty($_POST["deutes_curt_2"]) ? "NULL" : floatval($_POST["deutes_curt_2"]));
	$deutes_curt_3 = (empty($_POST["deutes_curt_3"]) ? "NULL" : floatval($_POST["deutes_curt_3"]));
	$deutes_curt_4 = (empty($_POST["deutes_curt_4"]) ? "NULL" : floatval($_POST["deutes_curt_4"]));
	$deutes_curt_emp = floatval($_POST["deutes_curt_emp"]);
	$deutes_curt_emp_1 = (empty($_POST["deutes_curt_emp_1"]) ? "NULL" : floatval($_POST["deutes_curt_emp_1"]));
	$deutes_curt_emp_2 = (empty($_POST["deutes_curt_emp_2"]) ? "NULL" : floatval($_POST["deutes_curt_emp_2"]));
	$deutes_curt_emp_3 = (empty($_POST["deutes_curt_emp_3"]) ? "NULL" : floatval($_POST["deutes_curt_emp_3"]));
	$deutes_curt_emp_4 = (empty($_POST["deutes_curt_emp_4"]) ? "NULL" : floatval($_POST["deutes_curt_emp_4"]));
	$resultat_exercici = floatval($_POST["resultat_exercici"]);
	$resultat_exercici_1 = (empty($_POST["resultat_exercici_1"]) ? "NULL" : floatval($_POST["resultat_exercici_1"]));
	$resultat_exercici_2 = (empty($_POST["resultat_exercici_2"]) ? "NULL" : floatval($_POST["resultat_exercici_2"]));
	$resultat_exercici_3 = (empty($_POST["resultat_exercici_3"]) ? "NULL" : floatval($_POST["resultat_exercici_3"]));
	$resultat_exercici_4 = (empty($_POST["resultat_exercici_4"]) ? "NULL" : floatval($_POST["resultat_exercici_4"]));
		
	$total_actiu = $actiu_corrent + $actiu_no_corrent;
	$total_actiu_1 = $actiu_corrent_1 + $actiu_no_corrent_1;
	$total_actiu_2 = $actiu_corrent_2 + $actiu_no_corrent_2;
	$total_actiu_3 = $actiu_corrent_3 + $actiu_no_corrent_3;
	$total_actiu_4 = $actiu_corrent_4 + $actiu_no_corrent_4;
	
	
	$mysqli->query("SET NAMES utf8"); 
	
	$sql_form = $mysqli->query("INSERT INTO irating_calc_total_form(cnae, illa, ud_mesura, 
											treballadors_1, treballadors_2, treballadors_3, treballadors_4, treballadors_5,
											actiu_corr_1, actiu_corr_2, actiu_corr_3, actiu_corr_4, actiu_corr_5,
											actiu_no_corr_1, actiu_no_corr_2, actiu_no_corr_3, actiu_no_corr_4, actiu_no_corr_5,
											passiu_corr_1, passiu_corr_2, passiu_corr_3, passiu_corr_4, passiu_corr_5,
											passiu_no_corr_1, passiu_no_corr_2, passiu_no_corr_3, passiu_no_corr_4, passiu_no_corr_5,
											patrimoni_net_1, patrimoni_net_2, patrimoni_net_3, patrimoni_net_4, patrimoni_net_5,
											import_net_1, import_net_2, import_net_3, import_net_4, import_net_5,
											altres_ingresos_1, altres_ingresos_2, altres_ingresos_3, altres_ingresos_4, altres_ingresos_5,
											despeses_personal_1, despeses_personal_2, despeses_personal_3, despeses_personal_4, despeses_personal_5,
											despeses_finan_1, despeses_finan_2, despeses_finan_3, despeses_finan_4, despeses_finan_5,
											amort_immo_1, amort_immo_2, amort_immo_3, amort_immo_4, amort_immo_5,
											res_abans_imp_1, res_abans_imp_2, res_abans_imp_3, res_abans_imp_4, res_abans_imp_5,
											deutors_com_1, deutors_com_2, deutors_com_3, deutors_com_4, deutors_com_5,
											deutes_llarg_1, deutes_llarg_2, deutes_llarg_3, deutes_llarg_4, deutes_llarg_5, 
											deutes_llarg_emp_1, deutes_llarg_emp_2, deutes_llarg_emp_3, deutes_llarg_emp_4, deutes_llarg_emp_5, 
											deutes_curt_1, deutes_curt_2, deutes_curt_3, deutes_curt_4, deutes_curt_5, 
											deutes_curt_emp_1, deutes_curt_emp_2, deutes_curt_emp_3, deutes_curt_emp_4, deutes_curt_emp_5, 
											resultat_exercici_1, resultat_exercici_2, resultat_exercici_3, resultat_exercici_4,  resultat_exercici_5, 
											exercici, usu_joomla, titol_plantilla
											) VALUES (
											'".$sector."',".$illa.",".$formatdades.","
											.$num_ocupats.",".$num_ocupats_1.",".$num_ocupats_2.",".$num_ocupats_3.",".$num_ocupats_4.","
											.$actiu_corrent.",".$actiu_corrent_1.",".$actiu_corrent_2.",".$actiu_corrent_3.",".$actiu_corrent_4.","
											.$actiu_no_corrent.",".$actiu_no_corrent_1.",".$actiu_no_corrent_2.",".$actiu_no_corrent_3.",".$actiu_no_corrent_4.","
											.$passiu_corrent.",".$passiu_corrent_1.",".$passiu_corrent_2.",".$passiu_corrent_3.",".$passiu_corrent_4.","
											.$passiu_no_corrent.",".$passiu_no_corrent_1.",".$passiu_no_corrent_2.",".$passiu_no_corrent_3.",".$passiu_no_corrent_4.","
											.$patrimoni_net.",".$patrimoni_net_1.",".$patrimoni_net_2.",".$patrimoni_net_3.",".$patrimoni_net_4.","
											.$xifra_negocis.",".$xifra_negocis_1.",".$xifra_negocis_2.",".$xifra_negocis_3.",".$xifra_negocis_4.","
											.$altres_ingressos.",".$altres_ingressos_1.",".$altres_ingressos_2.",".$altres_ingressos_3.",".$altres_ingressos_4.","
											.$despeses_personal.",".$despeses_personal_1.",".$despeses_personal_2.",".$despeses_personal_3.",".$despeses_personal_4.","
											.$despeses_financeres.",".$despeses_financeres_1.",".$despeses_financeres_2.",".$despeses_financeres_3.",".$despeses_financeres_4.","
											.$amortitzacio_immobilitzat.",".$amortitzacio_immobilitzat_1.",".$amortitzacio_immobilitzat_2.",".$amortitzacio_immobilitzat_3.",".$amortitzacio_immobilitzat_4.","
											.$resultat_abans_impostos.",".$resultat_abans_impostos_1.",".$resultat_abans_impostos_2.",".$resultat_abans_impostos_3.",".$resultat_abans_impostos_4.","
											.$deutors_com.",".$deutors_com_1.",".$deutors_com_2.",".$deutors_com_3.",".$deutors_com_4.","
											.$deutes_llarg.",".$deutes_llarg_1.",".$deutes_llarg_2.",".$deutes_llarg_3.",".$deutes_llarg_4.","
											.$deutes_llarg_emp.",".$deutes_llarg_emp_1.",".$deutes_llarg_emp_2.",".$deutes_llarg_emp_3.",".$deutes_llarg_emp_4.","
											.$deutes_curt.",".$deutes_curt_1.",".$deutes_curt_2.",".$deutes_curt_3.",".$deutes_curt_4.","
											.$deutes_curt_emp.",".$deutes_curt_emp_1.",".$deutes_curt_emp_2.",".$deutes_curt_emp_3.",".$deutes_curt_emp_4.","
											.$resultat_exercici.",".$resultat_exercici_1.",".$resultat_exercici_2.",".$resultat_exercici_3.",".$resultat_exercici_4.","
											."2022,".$usu_joomla.",'".$titol_plantilla."')");
	$lastID = mysqli_insert_id($mysqli); //identificador únic del formulari

	//RESULTATS CALCULADORA 1
	$ROE = ($resultat_abans_impostos/$patrimoni_net)*100;
	
	$ROE_1 = "NULL"; $ROE_2 = "NULL";$ROE_3 = "NULL";$ROE_4 = "NULL";
	if(!is_null($resultat_abans_impostos_1) && $patrimoni_net_1!=0){
		$ROE_1 = ($resultat_abans_impostos_1/$patrimoni_net_1)*100;
	}
	if(!is_null($resultat_abans_impostos_2) && $patrimoni_net_2!=0){
		$ROE_2 = ($resultat_abans_impostos_2/$patrimoni_net_2)*100;
	}
	if(!is_null($resultat_abans_impostos_3) && $patrimoni_net_3!=0){
		$ROE_3 = ($resultat_abans_impostos_3/$patrimoni_net_3)*100;
	}
	if(!is_null($resultat_abans_impostos_4) && $patrimoni_net_4!=0){
		$ROE_4 = ($resultat_abans_impostos_4/$patrimoni_net_4)*100;
	}
	$ROA = (($resultat_abans_impostos - $despeses_financeres)/$total_actiu)*100;
	//echo $ROA.'/////';
	$ROA_1 = "NULL"; $ROA_2 = "NULL";$ROA_3 = "NULL";$ROA_4 = "NULL";
	if(!is_null($resultat_abans_impostos_1) && !is_null($despeses_financeres_1) && $total_actiu_1!=0){
		$ROA_1 = (($resultat_abans_impostos_1 - $despeses_financeres_1)/$total_actiu_1)*100;
	}
	if(!is_null($resultat_abans_impostos_2) && !is_null($despeses_financeres_2) && $total_actiu_2!=0){
		$ROA_2 = (($resultat_abans_impostos_2 - $despeses_financeres_2)/$total_actiu_2)*100;
	}
	if(!is_null($resultat_abans_impostos_3) && !is_null($despeses_financeres_3) && $total_actiu_3!=0){
		$ROA_3 = (($resultat_abans_impostos_3 - $despeses_financeres_3)/$total_actiu_3)*100;
	}
	if(!is_null($resultat_abans_impostos_4) && !is_null($despeses_financeres_4) && $total_actiu_4!=0){
		$ROA_4 = (($resultat_abans_impostos_4 - $despeses_financeres_4)/$total_actiu_4)*100;
	}
	
	
	$palan_financer = ((($passiu_corrent+$passiu_no_corrent+$patrimoni_net)/$patrimoni_net)*($resultat_abans_impostos/($resultat_abans_impostos-$despeses_financeres)));
	
	$palan_financer_1 = "NULL"; $palan_financer_2 = "NULL"; $palan_financer_3 = "NULL"; $palan_financer_4 = "NULL";
	if(!is_null($passiu_corrent_1) && !is_null($patrimoni_net_1) && $patrimoni_net_1 !=0 && !is_null($resultat_abans_impostos_1) && !is_null($despeses_financeres_1) && ($resultat_abans_impostos_1-$despeses_financeres_1)!= 0){
		$palan_financer_1 = ((($passiu_corrent_1+$passiu_no_corrent_1+$patrimoni_net_1)/$patrimoni_net_1)*($resultat_abans_impostos_1/($resultat_abans_impostos_1-$despeses_financeres_1)));
	}
	if(!is_null($passiu_corrent_2) && !is_null($patrimoni_net_2) && $patrimoni_net_2 !=0 && !is_null($resultat_abans_impostos_2) && !is_null($despeses_financeres_2) && ($resultat_abans_impostos_2-$despeses_financeres_2)!= 0){
		$palan_financer_2 = ((($passiu_corrent_2+$passiu_no_corrent_2+$patrimoni_net_2)/$patrimoni_net_2)*($resultat_abans_impostos_2/($resultat_abans_impostos_2-$despeses_financeres_2)));
	}
	if(!is_null($passiu_corrent_3) && !is_null($patrimoni_net_3) && $patrimoni_net_3 !=0 && !is_null($resultat_abans_impostos_3) && !is_null($despeses_financeres_3) && ($resultat_abans_impostos_3-$despeses_financeres_3)!= 0){
		$palan_financer_3 = ((($passiu_corrent_3+$passiu_no_corrent_3+$patrimoni_net_3)/$patrimoni_net_3)*($resultat_abans_impostos_3/($resultat_abans_impostos_3-$despeses_financeres_3)));
	}
	if(!is_null($passiu_corrent_4) && !is_null($patrimoni_net_4) && $patrimoni_net_4 !=0 && !is_null($resultat_abans_impostos_4) && !is_null($despeses_financeres_4) && ($resultat_abans_impostos_4-$despeses_financeres_4)!= 0){
		$palan_financer_4 = ((($passiu_corrent_4+$passiu_no_corrent_4+$patrimoni_net_4)/$patrimoni_net_4)*($resultat_abans_impostos_4/($resultat_abans_impostos_4-$despeses_financeres_4)));
	}
	
	
	
	$marge = (($resultat_abans_impostos-$despeses_financeres)/($xifra_negocis+$altres_ingressos))*100;
	//echo $marge.'/////';
	$marge_1 = "NULL"; $marge_2 = "NULL"; $marge_3 = "NULL"; $marge_4 = "NULL"; 
	
	
	if(!is_null($resultat_abans_impostos_1) && !is_null($despeses_financeres_1) && !is_null($xifra_negocis_1) && !is_null($altres_ingressos_1) && 		($xifra_negocis_1+$altres_ingressos_1)!=0){
		$marge_1 = (($resultat_abans_impostos_1-$despeses_financeres_1)/($xifra_negocis_1+$altres_ingressos_1))*100;
	}

	if(!is_null($resultat_abans_impostos_2) && !is_null($despeses_financeres_2) && !is_null($xifra_negocis_2) && !is_null($altres_ingressos_2) && 
		($xifra_negocis_2+$altres_ingressos_2)!=0){
		$marge_2 = (($resultat_abans_impostos_2-$despeses_financeres_2)/($xifra_negocis_2+$altres_ingressos_2))*100;
	}
	if(!is_null($resultat_abans_impostos_3) && !is_null($despeses_financeres_3) && !is_null($xifra_negocis_3) && !is_null($altres_ingressos_3) && 
		($xifra_negocis_3+$altres_ingressos_3)!=0){
		$marge_3 = (($resultat_abans_impostos_3-$despeses_financeres_3)/($xifra_negocis_3+$altres_ingressos_3))*100;
	}
	if(!is_null($resultat_abans_impostos_4) && !is_null($despeses_financeres_4) && !is_null($xifra_negocis_4) && !is_null($altres_ingressos_4) && 
		($xifra_negocis_4+$altres_ingressos_4)!=0){
		$marge_4 =(($resultat_abans_impostos_4-$despeses_financeres_4)/($xifra_negocis_4+$altres_ingressos_4))*100;
	}
	$rotacio = (($xifra_negocis+$altres_ingressos)/$total_actiu);
	$rotacio_1 = "NULL"; $rotacio_2 = "NULL"; $rotacio_3 = "NULL"; $rotacio_4 = "NULL"; 
	if(!is_null($xifra_negocis_1) && !is_null($altres_ingressos_1) && !is_null($total_actiu_1) && $total_actiu_1 != 0){
		$rotacio_1 = (($xifra_negocis_1+$altres_ingressos_1)/$total_actiu_1);
	}
	if(!is_null($xifra_negocis_2) && !is_null($altres_ingressos_2) && !is_null($total_actiu_2) && $total_actiu_2 != 0){
		$rotacio_2 = (($xifra_negocis_2+$altres_ingressos_2)/$total_actiu_2);
	}
	if(!is_null($xifra_negocis_3) && !is_null($altres_ingressos_3) && !is_null($total_actiu_3) && $total_actiu_3 != 0){
		$rotacio_3 = (($xifra_negocis_3+$altres_ingressos_3)/$total_actiu_3);
	}
	if(!is_null($xifra_negocis_4) && !is_null($altres_ingressos_4) && !is_null($total_actiu_4) && $total_actiu_4 != 0){
		$rotacio_4 = (($xifra_negocis_4+$altres_ingressos_4)/$total_actiu_4);
	}

	$id_mida = 0;
	if ($num_ocupats>9999999) {
		$id_mida = 4;
	}else{
		$sql = $mysqli->query("SELECT id FROM general_mida WHERE min_treb<=".$num_ocupats." AND max_treb>=".$num_ocupats) or trigger_error($mysqli->error);;
		//echo "SELECT id FROM general_mida WHERE min_treb<=".$num_ocupats." AND max_treb>=".$num_ocupats;
		//$resultado=$mysqli->query("SELECT * FROM general_mida WHERE min_treb<=".$num_ocupats." AND max_treb>=".$num_ocupats) 
		$index = 0;
		while($row = mysqli_fetch_assoc($sql)){ // bucle per emmagatzemar les dades en una matriu associativa.
			 $id_mida = $row["id"];
		}
		$sql_sector = $mysqli->query("SELECT id_divisio_2018 FROM taula_cnae_4 WHERE cnae = '".$sector."'");
		$res = mysqli_fetch_assoc($sql_sector);
	}
	
	$sql_calc1 = $mysqli->query("insert into irating_calc1_resultat(
	id_form,illa,mida,sector,
	roe_1,roe_2,roe_3,roe_4,roe_5, 
	roa_1,roa_2,roa_3,roa_4, roa_5,
	palan_financer_1,palan_financer_2,palan_financer_3,palan_financer_4,palan_financer_5,
	marge_1,marge_2,marge_3,marge_4,marge_5,
	rotacio_1,rotacio_2,rotacio_3,rotacio_4,rotacio_5,exercici, form_conjunt, usu_joomla) VALUES(
	".$lastID.",".$illa.",".$id_mida.",'".$res["id_divisio_2018"]."',"
	.$ROE.",".$ROE_1.",".$ROE_2.",".$ROE_3.",".$ROE_4.","
	.$ROA.",".$ROA_1.",".$ROA_2.",".$ROA_3.",".$ROA_4.","
	.$palan_financer.",".$palan_financer_1.",".$palan_financer_2.",".$palan_financer_3.",".$palan_financer_4.","
	.$marge.",".$marge_1.",".$marge_2.",".$marge_3.",".$marge_4.","
	.$rotacio.",".$rotacio_1.",".$rotacio_2.",".$rotacio_3.",".$rotacio_4.
	",2022,1,".$usu_joomla.")");
	
	//RESULTATS CALCULADORA 2 
	$productivitat_capital = ($resultat_abans_impostos-$despeses_personal-$despeses_financeres-$amortitzacio_immobilitzat)/$total_actiu;
	$productivitat_capital_1 = "NULL"; $productivitat_capital_2 = "NULL";$productivitat_capital_3 = "NULL";$productivitat_capital_4 = "NULL";
	if(!is_null($total_actiu_1) && $total_actiu_1!=0){
		$productivitat_capital_1 = ($resultat_abans_impostos_1-$despeses_personal_1-$despeses_financeres_1-$amortitzacio_immobilitzat_1)/$total_actiu_1;
	}
	if(!is_null($total_actiu_2) && $total_actiu_2!=0){
		$productivitat_capital_2 = ($resultat_abans_impostos_2-$despeses_personal_2-$despeses_financeres_2-$amortitzacio_immobilitzat_2)/$total_actiu_2;
	}
	if(!is_null($total_actiu_3) && $total_actiu_3!=0){
		$productivitat_capital_3 = ($resultat_abans_impostos_3-$despeses_personal_3-$despeses_financeres_3-$amortitzacio_immobilitzat_3)/$total_actiu_3;
	}
	if(!is_null($total_actiu_4) && $total_actiu_4!=0){
		$productivitat_capital_4 = ($resultat_abans_impostos_4-$despeses_personal_4-$despeses_financeres_4-$amortitzacio_immobilitzat_4)/$total_actiu_4;
	}
	
	$cost_financer_mitja = $despeses_financeres/($passiu_corrent+$passiu_no_corrent)*-100;
	$cost_financer_mitja_1 = "NULL"; $cost_financer_mitja_2 = "NULL"; $cost_financer_mitja_3 = "NULL"; $cost_financer_mitja_4 = "NULL";
	if($passiu_corrent_1+$passiu_no_corrent_1>0){
		$cost_financer_mitja_1 = $despeses_financeres_1/($passiu_corrent_1+$passiu_no_corrent_1)*-100;
	}
	if($passiu_corrent_2+$passiu_no_corrent_2>0){
		$cost_financer_mitja_2 = $despeses_financeres_2/($passiu_corrent_2+$passiu_no_corrent_2)*-100;
	}
	if($passiu_corrent_3+$passiu_no_corrent_3>0){
		$cost_financer_mitja_3 = $despeses_financeres_3/($passiu_corrent_3+$passiu_no_corrent_3)*-100;
	}
	if($passiu_corrent_4+$passiu_no_corrent_4>0){
		$cost_financer_mitja_4 = $despeses_financeres_4/($passiu_corrent_4+$passiu_no_corrent_4)*-100;
	}
	
	$productivitat_treball = ($resultat_abans_impostos-$despeses_personal-$despeses_financeres-$amortitzacio_immobilitzat)*$unitat/$num_ocupats;
	$productivitat_treball_1 = "NULL"; $productivitat_treball_2 = "NULL"; $productivitat_treball_3 = "NULL"; $productivitat_treball_4 = "NULL"; 
	if ($num_ocupats_1>0) {
		$productivitat_treball_1 = ($resultat_abans_impostos_1-$despeses_personal_1-$despeses_financeres_1-$amortitzacio_immobilitzat_1)*$unitat/$num_ocupats_1;
	}
	if ($num_ocupats_2>0) {
		$productivitat_treball_2 = ($resultat_abans_impostos_2-$despeses_personal_2-$despeses_financeres_2-$amortitzacio_immobilitzat_2)*$unitat/$num_ocupats_2;
	}
	if ($num_ocupats_3>0) {
		$productivitat_treball_3 = ($resultat_abans_impostos_3-$despeses_personal_3-$despeses_financeres_3-$amortitzacio_immobilitzat_3)*$unitat/$num_ocupats_3;
	}
	if ($num_ocupats_4>0) {
		$productivitat_treball_4 = ($resultat_abans_impostos_4-$despeses_personal_4-$despeses_financeres_4-$amortitzacio_immobilitzat_4)*$unitat/$num_ocupats_4;
	}
	
	$costos_laborals = (($despeses_personal*$unitat)/$num_ocupats)/($productivitat_treball)*(-1);
	$costos_laborals_1 = "NULL"; $costos_laborals_2 = "NULL"; $costos_laborals_3 = "NULL"; $costos_laborals_4 = "NULL"; 
	if ($num_ocupats_1 > 0){
		$costos_laborals_1 = (($despeses_personal_1*$unitat)/$num_ocupats_1)/($productivitat_treball_1)*(-1);
	}
	if ($num_ocupats_2 > 0){
		$costos_laborals_2 = (($despeses_personal_2*$unitat)/$num_ocupats_2)/($productivitat_treball_2)*(-1);
	}
	if ($num_ocupats_3 > 0){
		$costos_laborals_3 = (($despeses_personal_3*$unitat)/$num_ocupats_3)/($productivitat_treball_3)*(-1);
	}
	if ($num_ocupats_4 > 0){
		$costos_laborals_4 = (($despeses_personal_4*$unitat)/$num_ocupats_4)/($productivitat_treball_4)*(-1);
	}
	
	$despeses_personal_treballador = $despeses_personal*$unitat/$num_ocupats*(-1);
	$despeses_personal_treballador_1 = "NULL"; $despeses_personal_treballador_2 = "NULL"; $despeses_personal_treballador_3 = "NULL"; $despeses_personal_treballador_4 = "NULL"; 
	if ($num_ocupats_1>0) {
		$despeses_personal_treballador_1 = $despeses_personal_1*$unitat/$num_ocupats_1*(-1);
	}
	if ($num_ocupats_2>0) {
		$despeses_personal_treballador_2 = $despeses_personal_2*$unitat/$num_ocupats_2*(-1);
	}
	if ($num_ocupats_3>0) {
		$despeses_personal_treballador_3 = $despeses_personal_3*$unitat/$num_ocupats_3*(-1);
	}
	if ($num_ocupats_4>0) {
		$despeses_personal_treballador_4 = $despeses_personal_4*$unitat/$num_ocupats_4*(-1);
	}
	
	$id_mida = 0;
	if ($num_ocupats>9999999) {
		$id_mida = 4;
	}else{
		$sql = $mysqli->query("SELECT id FROM general_mida WHERE min_treb<=".$num_ocupats." AND max_treb>=".$num_ocupats) or trigger_error($mysqli->error);
		//echo "SELECT id FROM general_mida WHERE min_treb<=".$num_ocupats." AND max_treb>=".$num_ocupats;
		//$resultado=$mysqli->query("SELECT * FROM general_mida WHERE min_treb<=".$num_ocupats." AND max_treb>=".$num_ocupats) 
		$index = 0;
		while($row = mysqli_fetch_assoc($sql)){ // bucle per emmagatzemar les dades en una matriu associativa.
			 $id_mida = $row["id"];
		}
		$sql_sector = $mysqli->query("SELECT id_divisio_2018 FROM taula_cnae_4 WHERE cnae = '".$sector."'");
		$res = mysqli_fetch_assoc($sql_sector);
		/*$row[] = dbGetAll($sql);
		$id_mida = $row[0]["id"];*/
	}

	$sql_calc2 = $mysqli->query("INSERT INTO irating_calc2_resultat(id_form,illa,mida,sector,prod_capital_1,prod_capital_2,prod_capital_3,prod_capital_4,prod_capital_5,cost_finan_1,cost_finan_2,cost_finan_3,cost_finan_4,cost_finan_5,prod_treball_1,prod_treball_2,prod_treball_3,prod_treball_4,prod_treball_5,cost_laboral_1,cost_laboral_2,cost_laboral_3,cost_laboral_4,cost_laboral_5,despeses_pers_1,despeses_pers_2,despeses_pers_3,despeses_pers_4,despeses_pers_5,exercici, form_conjunt, usu_joomla) VALUES (
	".$lastID.",".$illa.",".$id_mida.",'".$res["id_divisio_2018"]."'," .$productivitat_capital.",".$productivitat_capital_1.",".$productivitat_capital_2.",".$productivitat_capital_3.",".$productivitat_capital_4.","
	.$cost_financer_mitja.",".$cost_financer_mitja_1.",".$cost_financer_mitja_2.",".$cost_financer_mitja_3.",".$cost_financer_mitja_4.","
	.$productivitat_treball.",".$productivitat_treball_1.",".$productivitat_treball_2.",".$productivitat_treball_3.",".$productivitat_treball_4.","
	.$costos_laborals.",".$costos_laborals_1.",".$costos_laborals_2.",".$costos_laborals_3.",".$costos_laborals_4."," .$despeses_personal_treballador.",".$despeses_personal_treballador_1.",".$despeses_personal_treballador_2.",".$despeses_personal_treballador_3.",".$despeses_personal_treballador_4.",2022,1,".$usu_joomla.")");
	
	
	//RESULTATS CALCULADORA 3
	$endeutament = ($passiu_no_corrent+$passiu_corrent+$patrimoni_net)/$patrimoni_net;
	$endeutament_1 = "NULL"; $endeutament_2 = "NULL"; $endeutament_3 = "NULL"; $endeutament_4 = "NULL";
	if(!is_null($patrimoni_net_1) && $patrimoni_net_1!=0){
		$endeutament_1 = ($passiu_no_corrent_1+$passiu_corrent_1+$patrimoni_net_1)/$patrimoni_net_1;
	}
	if(!is_null($patrimoni_net_2) && $patrimoni_net_2!=0){
		$endeutament_2 = ($passiu_no_corrent_2+$passiu_corrent_2+$patrimoni_net_2)/$patrimoni_net_2;
	}
	if(!is_null($patrimoni_net_3) && $patrimoni_net_3!=0){
		$endeutament_3 = ($passiu_no_corrent_3+$passiu_corrent_3+$patrimoni_net_3)/$patrimoni_net_3;
	}
	if(!is_null($patrimoni_net_4) && $patrimoni_net_4!=0){
		$endeutament_4 = ($passiu_no_corrent_4+$passiu_corrent_4+$patrimoni_net_4)/$patrimoni_net_4;
	}
	
	$solvencia = ($actiu_no_corrent+$actiu_corrent)/($passiu_no_corrent+$passiu_corrent);
	$solvencia_1 = "NULL"; $solvencia_2 = "NULL"; $solvencia_3 = "NULL"; $solvencia_4 = "NULL";
	if (!is_null($passiu_no_corrent_1) && !is_null($passiu_corrent_1) && ($passiu_corrent_1 + $passiu_no_corrent_1)!=0) {
		$solvencia_1 = ($actiu_no_corrent_1+$actiu_corrent_1)/($passiu_no_corrent_1+$passiu_corrent_1); 
	}
	if (!is_null($passiu_no_corrent_2) && !is_null($passiu_corrent_2) && ($passiu_corrent_2 + $passiu_no_corrent_2)!=0) {
		$solvencia_2 = ($actiu_no_corrent_2+$actiu_corrent_2)/($passiu_no_corrent_2+$passiu_corrent_2); 
	}
	if (!is_null($passiu_no_corrent_3) && !is_null($passiu_corrent_3) && ($passiu_corrent_3 + $passiu_no_corrent_3)!=0) {
		$solvencia_3 = ($actiu_no_corrent_3+$actiu_corrent_3)/($passiu_no_corrent_3+$passiu_corrent_3); 
	}
	if (!is_null($passiu_no_corrent_4) && !is_null($passiu_corrent_4) && ($passiu_corrent_4 + $passiu_no_corrent_4)!=0) {
		$solvencia_4 = ($actiu_no_corrent_4+$actiu_corrent_4)/($passiu_no_corrent_4+$passiu_corrent_4); 
	}
	
	$liquiditat = $actiu_corrent / $passiu_corrent;
	$liquiditat_1 = "NULL"; $liquiditat_2 = "NULL"; $liquiditat_3 = "NULL"; $liquiditat_4 ="NULL";
	if (!is_null($passiu_corrent_1) && $passiu_corrent_1 != 0) {
		$liquiditat_1 = $actiu_corrent_1 / $passiu_corrent_1;
	}
	if (!is_null($passiu_corrent_2) && $passiu_corrent_2 != 0) {
		$liquiditat_2 = $actiu_corrent_2 / $passiu_corrent_2;
	}
	if (!is_null($passiu_corrent_3) && $passiu_corrent_3 != 0) {
		$liquiditat_3 = $actiu_corrent_3 / $passiu_corrent_3;
	}
	if (!is_null($passiu_corrent_4) && $passiu_corrent_4 != 0) {
		$liquiditat_4 = $actiu_corrent_4 / $passiu_corrent_4;
	}
	
	$fons_maniobra = ($patrimoni_net+$passiu_no_corrent)/$actiu_no_corrent;
	$fons_maniobra_1 = "NULL"; $fons_maniobra_2 = "NULL"; $fons_maniobra_3 = "NULL"; $fons_maniobra_4 = "NULL"; 
	if(!is_null($actiu_no_corrent_1) && $actiu_no_corrent_1 != 0) {
		$fons_maniobra_1 = ($patrimoni_net_1+$passiu_no_corrent_1)/$actiu_no_corrent_1;
	}
	if(!is_null($actiu_no_corrent_2) && $actiu_no_corrent_2 != 0) {
		$fons_maniobra_2 = ($patrimoni_net_2+$passiu_no_corrent_2)/$actiu_no_corrent_2;
	}
	if(!is_null($actiu_no_corrent_3) && $actiu_no_corrent_3 != 0) {
		$fons_maniobra_3 = ($patrimoni_net_3+$passiu_no_corrent_3)/$actiu_no_corrent_3;
	}
	if(!is_null($actiu_no_corrent_4) && $actiu_no_corrent_4 != 0) {
		$fons_maniobra_4 = ($patrimoni_net_4+$passiu_no_corrent_4)/$actiu_no_corrent_4;
	}
	
	$autonomia_financera = $patrimoni_net/($patrimoni_net+$passiu_corrent+$passiu_no_corrent)*100;
	$autonomia_financera_1 = "NULL"; $autonomia_financera_2 = "NULL"; $autonomia_financera_3 = "NULL"; $autonomia_financera_4 = "NULL"; 
	if(!is_null($patrimoni_net_1) && !is_null($passiu_corrent_1) && !is_null($passiu_no_corrent_1) && ($patrimoni_net_1 + $passiu_corrent_1 + $passiu_no_corrent_1)!=0) {
		$autonomia_financera_1 = $patrimoni_net_1/($patrimoni_net_1+$passiu_corrent_1+$passiu_no_corrent_1)*100;
	}
	if(!is_null($patrimoni_net_2) && !is_null($passiu_corrent_2) && !is_null($passiu_no_corrent_2) && ($patrimoni_net_2 + $passiu_corrent_2 + $passiu_no_corrent_2)!=0) {
		$autonomia_financera_2 = $patrimoni_net_2/($patrimoni_net_2+$passiu_corrent_2+$passiu_no_corrent_2)*100;
	}
	if(!is_null($patrimoni_net_3) && !is_null($passiu_corrent_3) && !is_null($passiu_no_corrent_3) && ($patrimoni_net_3 + $passiu_corrent_3 + $passiu_no_corrent_3)!=0) {
		$autonomia_financera_3 = $patrimoni_net_3/($patrimoni_net_3+$passiu_corrent_3+$passiu_no_corrent_3)*100;
	}
	if(!is_null($patrimoni_net_4) && !is_null($passiu_corrent_4) && !is_null($passiu_no_corrent_4) && ($patrimoni_net_4 + $passiu_corrent_4 + $passiu_no_corrent_4)!=0) {
		$autonomia_financera_4 = $patrimoni_net_4/($patrimoni_net_4+$passiu_corrent_4+$passiu_no_corrent_4)*100;
	}
	
	$cobertura_deute = ($deutes_llarg + $deutes_curt + $deutes_llarg_emp + $deutes_curt_emp)/($resultat_exercici - $amortitzacio_immobilitzat);
	$cobertura_deute_1 = "NULL"; $cobertura_deute_2 = "NULL"; $cobertura_deute_3 = "NULL"; $cobertura_deute_4 = "NULL";
	if (!is_null($deutes_llarg_1) && !is_null($deutes_curt_1) && !is_null($deutes_llarg_emp_1) && !is_null($deutes_curt_emp_1) && !is_null($resultat_exercici_1) && !is_null($amortitzacio_immobilitzat_1) && ($resultat_exercici_1 - $amortitzacio_immobilitzat_1)!=0) {
		$cobertura_deute_1 = ($deutes_llarg_1 + $deutes_curt_1 + $deutes_llarg_emp_1 + $deutes_curt_emp_1)/($resultat_exercici_1 - $amortitzacio_immobilitzat_1);
	}
	if (!is_null($deutes_llarg_2) && !is_null($deutes_curt_2) && !is_null($deutes_llarg_emp_2) && !is_null($deutes_curt_emp_2) && !is_null($resultat_exercici_2) && !is_null($amortitzacio_immobilitzat_2) && ($resultat_exercici_2 - $amortitzacio_immobilitzat_2)!=0) {
		$cobertura_deute_2 = ($deutes_llarg_2 + $deutes_curt_2 + $deutes_llarg_emp_2 + $deutes_curt_emp_2)/($resultat_exercici_2 - $amortitzacio_immobilitzat_2); 
	}
	if (!is_null($deutes_llarg_3) && !is_null($deutes_curt_3) && !is_null($deutes_llarg_emp_3) && !is_null($deutes_curt_emp_3) && !is_null($resultat_exercici_3) && !is_null($amortitzacio_immobilitzat_3) && ($resultat_exercici_3 - $amortitzacio_immobilitzat_3)!=0) {
		$cobertura_deute_3 = ($deutes_llarg_3 + $deutes_curt_3 + $deutes_llarg_emp_3 + $deutes_curt_emp_3)/($resultat_exercici_3 - $amortitzacio_immobilitzat_3);
	}
	if (!is_null($deutes_llarg_4) && !is_null($deutes_curt_4) && !is_null($deutes_llarg_emp_4) && !is_null($deutes_curt_emp_4) && !is_null($resultat_exercici_4) && !is_null($amortitzacio_immobilitzat_4) && ($resultat_exercici_4 - $amortitzacio_immobilitzat_4)!=0) {
		$cobertura_deute_4 = ($deutes_llarg_4 + $deutes_curt_4 + $deutes_llarg_emp_4 + $deutes_curt_emp_4)/($resultat_exercici_4 - $amortitzacio_immobilitzat_4);
	}
	
	$cobrament = ($deutors_com/($xifra_negocis+$altres_ingressos))*360;
	$cobrament_1 = "NULL"; $cobrament_2 = "NULL"; $cobrament_3 = "NULL"; $cobrament_4 = "NULL";
	if (!is_null($deutors_com_1) && !is_null($xifra_negocis_1) && !is_null($altres_ingressos_1) && ($xifra_negocis_1 + $altres_ingressos_1)!=0){
		$cobrament_1 = ($deutors_com_1/($xifra_negocis_1 + $altres_ingressos_1))*360;
	}
	if (!is_null($deutors_com_2) && !is_null($xifra_negocis_2) && !is_null($altres_ingressos_2) && ($xifra_negocis_2 + $altres_ingressos_2)!=0){
		$cobrament_2 = ($deutors_com_2/($xifra_negocis_2 + $altres_ingressos_2))*360;
	}
	if (!is_null($deutors_com_3) && !is_null($xifra_negocis_3) && !is_null($altres_ingressos_3) && ($xifra_negocis_3 + $altres_ingressos_3)!=0){
		$cobrament_3 = ($deutors_com_3/($xifra_negocis_3 + $altres_ingressos_3))*360;
	}
	if (!is_null($deutors_com_4) && !is_null($xifra_negocis_4) && !is_null($altres_ingressos_4) && ($xifra_negocis_4 + $altres_ingressos_4)!=0){
		$cobrament_4 = ($deutors_com_4/($xifra_negocis_4 + $altres_ingressos_4))*360;
	}
	
	$id_mida = 0;
	if ($num_ocupats>9999999) {
		$id_mida = 4;
	}else{
		$sql = $mysqli->query("SELECT id FROM general_mida WHERE min_treb<=".$num_ocupats." AND max_treb>=".$num_ocupats) or trigger_error($mysqli->error);;
		//echo "SELECT id FROM general_mida WHERE min_treb<=".$num_ocupats." AND max_treb>=".$num_ocupats;
		//$resultado=$mysqli->query("SELECT * FROM general_mida WHERE min_treb<=".$num_ocupats." AND max_treb>=".$num_ocupats) 
		$index = 0;
		while($row = mysqli_fetch_assoc($sql)){ // bucle per emmagatzemar les dades en una matriu associativa.
			 $id_mida = $row["id"];
		}
		$sql_sector = $mysqli->query("SELECT id_divisio_2018 FROM taula_cnae_4 WHERE cnae = '".$sector."'");
		$res = mysqli_fetch_assoc($sql_sector);
		/*$row[] = dbGetAll($sql);
		$id_mida = $row[0]["id"];*/
	}
	
	//id_form, illa, mida, sector, endeutament_1, endeutament_2, endeutament_3, endeutament_4, endeutament_5, solvencia_1, solvencia_2, solvencia_3, solvencia_4, solvencia_5, liquiditat_1, liquiditat_2, liquiditat_3, liquiditat_4, liquiditat_5, fons_maniobra_1, fons_maniobra_2, fons_maniobra_3, fons_maniobra_4, fons_maniobra_5, autonomia_finan_1, autonomia_finan_2, autonomia_finan_3, autonomia_finan_4, autonomia_finan_5, exercici

	$sql_calc3 = $mysqli->query("INSERT INTO irating_calc3_resultat(id_form, illa, mida, sector, 
	endeutament_1, endeutament_2, endeutament_3, endeutament_4, endeutament_5, 
	solvencia_1, solvencia_2, solvencia_3, solvencia_4, solvencia_5, 
	liquiditat_1, liquiditat_2, liquiditat_3, liquiditat_4, liquiditat_5, 
	fons_maniobra_1, fons_maniobra_2, fons_maniobra_3, fons_maniobra_4, fons_maniobra_5, 
	autonomia_finan_1, autonomia_finan_2, autonomia_finan_3, autonomia_finan_4, autonomia_finan_5,  
	cobertura_deute_1, cobertura_deute_2, cobertura_deute_3, cobertura_deute_4, cobertura_deute_5,
	cobrament_1, cobrament_2, cobrament_3, cobrament_4, cobrament_5,
	exercici, form_conjunt, usu_joomla) VALUES(
	".$lastID.",".$illa.",".$id_mida.",'".$res["id_divisio_2018"]."',
	".$endeutament.",".$endeutament_1.",".$endeutament_2.",".$endeutament_3.",".$endeutament_4.",
	".$solvencia.",".$solvencia_1.",".$solvencia_2.",".$solvencia_3.",".$solvencia_4.",
	".$liquiditat.",".$liquiditat_1.",".$liquiditat_2.",".$liquiditat_3.",".$liquiditat_4.",
	".$fons_maniobra.",".$fons_maniobra_1.",".$fons_maniobra_2.",".$fons_maniobra_3.",".$fons_maniobra_4.",
	".$autonomia_financera.",".$autonomia_financera_1.",".$autonomia_financera_2.",".$autonomia_financera_3.",".$autonomia_financera_4.",
	".$cobertura_deute.",".$cobertura_deute_1.",".$cobertura_deute_2.",".$cobertura_deute_3.",".$cobertura_deute_4.",
	".$cobrament.",".$cobrament_1.",".$cobrament_2.",".$cobrament_3.",".$cobrament_4."
	,2022,1,".$usu_joomla.")");
	
	if ($sql_form && $sql_calc1 && $sql_calc2 && $sql_calc3) echo $lastID;
}
