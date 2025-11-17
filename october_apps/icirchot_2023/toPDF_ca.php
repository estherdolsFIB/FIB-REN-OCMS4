<?php
include('../mpdf60/mpdf.php');
//error_reporting(0);
$id_form = $_GET["id_form"];
//include('../../irating/mpdf60/mpdf.php');
include('dades_sc.php');

/*** dades resultats ***/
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
											sum(CASE WHEN bb2_p3_2022 is null THEN 1 ELSE 0 END) as sum_bb2_p3,
											sum(case when bb2_p6_1 is null or bb2_p6_2 is null or bb2_p6_3 is null then 1 else 0 end) as sum_bb2_p6,
											sum(case when bb2_p10_1 is null or bb2_p10_2 is null or bb2_p10_3 is null or bb2_p10_4 is null or bb2_p10_5 is null THEN 1 else 0 END) as sum_bb2_p10,
											sum(case when bb2_p11_1 is null THEN 1 ELSE 0 END) as sum_bb2_p11,
											sum(case when bb2_p12_1_2022 is null or bb2_p12_2_2022 is null then 1 else 0 end) as sum_bb2_p12,
											sum(case when bb3_p2_2 is null or bb3_p2_3 is null or bb3_p2_4 is null THEN 1 ELSE 0 END) as sum_bb3_p2,
											sum(case when bb3_p9_1 is null or bb3_p9_2 is null or bb3_p9_3 is null or bb3_p9_4 is null or bb3_p9_5 is null or bb3_p9_6 is null or bb3_p9_7 is null THEN 1 ELSE 0 END) as sum_bb3_p9
										FROM `icirchot_form_usu` WHERE tipus = 2 AND id_form = " . $id_form);

$dades_desagregacio_est = mysqli_fetch_assoc($query_form_est);
$te_desagregacio = true;

if ($dades_desagregacio_est["sum_bb1_p2"] + $dades_desagregacio_est["sum_bb2_p1"] + $dades_desagregacio_est["sum_bb2_p3"] + $dades_desagregacio_est["sum_bb2_p6"] + $dades_desagregacio_est["sum_bb2_p10"] + $dades_desagregacio_est["sum_bb2_p11"] + $dades_desagregacio_est["sum_bb2_p12"] + $dades_desagregacio_est["sum_bb3_p2"] + $dades_desagregacio_est["sum_bb3_p9"]>0)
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

$mpdf=new mPDF('utf-8','A4','','0','0','0','0','0');

$mpdf->autoLangToFont=true;
//Portada
$cap = ' <html><head><style>
    body {font-family: dejavusanscondensed; font-size:13px;}
    </style></head>';
$mpdf->writeHTML($cap);
$mpdf->WriteHTML('
				<br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/>
				<div style="text-align:right; padding-right:50px;">
					<img style="margin-top:340px;" src="img/portada_pdf_new.jpg"/><br/>
					<span style="font-size:15px; color:#000; font-weight: normal;">'.$nom_companyia.'</span><br/>
					<span style="color:#ffa101;">Data de l\'informe: </span>'.date("d") . "-" . date("m")."-".date("Y").'
				</div><br/>
				<div style="background-color:#ffa101; width:100%; height:25px; margin-top:10px;"></div>');
//$mpdf=new mPDF('utf-8','A4','','','15','15','50','0');

$mpdf->SetHTMLHeader('
				 <table width="100%" style=" font-size:15px; border-bottom:1px solid #ffa101; text-align:center; color:#ffa101;">
					<tr>
						<td width="100%">
							i|CIRCHOT
						</td>
					</tr>
				</table><p></p>');
$mpdf->AddPage('P','','','','','10','10','25','15','10','3');
$mpdf->SetHTMLFooter('
				<table width="100%" style=" color:#ffa101; font-size:13px">
					<tr>
						<td width="33%"></td>
						<td width="33%" align="center"><img src="//www.impulsabalears.org/images/newsletter/logo.jpg" width="100"/></td>
						<td width="33%" style="text-align: right;">{PAGENO}</td>
					</tr>
				</table>');

$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:25px; color:#444; font-weight: normal;">El meu progrés circular</span></div>');
$mpdf->WriteHTML('<div><p style=" font-size:13px; color:#444; text-align:justify">L\'índex de progrés circular permet seguir la <em>performance</em> circular de la teva companyia i posicionar-la respecte del comportament mitjà de les companyies de referència del teixit balear (o <i>benchmark</i> d\'i|CIRCHOT).
</span><br/></div>');
$mpdf->WriteHTML('
				<table style="width:100%; font-size:13px; color:#444; text-align:center; padding:20px; ">
					<tr>
						<td colspan="4" style="background-color:#ffa101; color:#fff; text-align:center; padding:8px;">ÍNDEX DE PROGRÉS CIRCULAR</td>
					</tr>
					<tr>
						<td style="width:35%;"></td>
						<td style="width:20%; text-align:center;"><span style="color:#ffa101;">Puntuació</span><br/>[0-100 punts]</td>
						<td style="width:20%; text-align:center;"><span style="color:#ffa101;">Performance</span><br/>[+/- mitjana]</td>
						<td style="width:25%; text-align:center;"><span style="color:#ffa101;">Distància de la frontera</span><br/>[Companyia líder]</td>
					</tr>
					<tr>
						<td style="color:#ffa101; text-align:left;">TOTAL</td>
						<td style="text-align:right; padding-right:55px;">'. number_format($dades_gen["iCIRCHOT"],1,",",".") .'</td>
						<td style="font-size:18px;">'.($dades_gen["iCIRCHOT"]>$info_base["iCIRCHOT"] ? "<span style='color:#ffa101;'>+</span>" : ($dades_gen["iCIRCHOT"]==$info_base["iCIRCHOT"] ? "=" : "-")).'</td>
						<td style="text-align:right; padding-right:55px;">'.number_format((($dades_gen["iCIRCHOT"]-$dades_millor_est["min_icirchot"])/($dades_millor_est["max_icirchot"]-$dades_millor_est["min_icirchot"]))*100,1,",",".") . "%".'</td>
					</tr>
					<tr>
						<td colspan="4" style="font-size:8px; color:#999;">
						________________________________________________________________________________________________________________________________________________________________________
					</tr>
					<tr>
						<td style="color:#ffa101; text-align:left;">BB1 · RECURSOS DISPONIBLES</td>
						<td style="text-align:right; padding-right:55px;">'. number_format($dades_gen["BB1"],1,",",".") .'</td>
						<td style="font-size:18px;">'.($dades_gen["BB1"]>=$info_base["BB1"] ? "<span style='color:#ffa101;'>+</span>" : "-").'</td>
						<td style="text-align:right; padding-right:55px;">'.$df_BB1 . "%".'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 5px; font-size:15px;">•</span>&nbsp;&nbsp;&nbsp;V1.1 · Inversió</td>
						<td style="text-align:right; padding-right:55px;">'. number_format($dades_gen["V11"],1,",",".") .'</td>
						<td style="font-size:18px;">'.($dades_gen["V11"]>=$info_base["V11"] ? "<span style='color:#ffa101;'>+</span>" : "-").'</td>
						<td style="text-align:right; padding-right:55px;">'.$df_V11 . "%".'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 5px; font-size:15px;">•</span>&nbsp;&nbsp;&nbsp;V1.2 · Innovació</td>
						<td style="text-align:right; padding-right:55px;">'. number_format($dades_gen["V12"],1,",",".") .'</td>
						<td style="font-size:18px;">'.($dades_gen["V12"]>=$info_base["V12"] ? "<span style='color:#ffa101;'>+</span>" : "-").'</td>
						<td style="text-align:right; padding-right:55px;">'.$df_V12 . "%".'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 5px; font-size:15px;">•</span>&nbsp;&nbsp;&nbsp;V1.3 · Governança</td>
						<td style="text-align:right; padding-right:55px;">'. number_format($dades_gen["V13"],1,",",".") .'</td>
						<td style="font-size:18px;">'.($dades_gen["V13"]>=$info_base["V13"] ? "<span style='color:#ffa101;'>+</span>" : "-").'</td>
						<td style="text-align:right; padding-right:55px;">'.$df_V13 . "%".'</td>
					</tr>
					<tr>
						<td colspan="4" style="font-size:8px; color:#999;">
						________________________________________________________________________________________________________________________________________________________________________
					</tr>
					<tr>
						<td style="color:#ffa101; text-align:left;">BB2 · PROCESSOS INTERNS</td>
						<td style="text-align:right; padding-right:55px;">'. number_format($dades_gen["BB2"],1,",",".") .'</td>
						<td style="font-size:18px;">'.($dades_gen["BB2"]>=$info_base["BB2"] ? "<span style='color:#ffa101;'>+</span>" : "-").'</td>
						<td style="text-align:right; padding-right:55px;">'.$df_BB2 . "%".'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 5px; font-size:15px;">•</span>&nbsp;&nbsp;&nbsp;V2.1 · Dotació d\'actius</td>
						<td style="text-align:right; padding-right:55px;">'. number_format($dades_gen["V21"],1,",",".") .'</td>
						<td style="font-size:18px;">'.($dades_gen["V21"]>=$info_base["V21"] ? "<span style='color:#ffa101;'>+</span>" : "-").'</td>
						<td style="text-align:right; padding-right:55px;">'.$df_V21. "%".'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 5px; font-size:15px;">•</span>&nbsp;&nbsp;&nbsp;V2.2 · Aprovisionaments</td>
						<td style="text-align:right; padding-right:55px;">'. number_format($dades_gen["V22"],1,",",".") .'</td>
						<td style="font-size:18px;">'.($dades_gen["V22"]>=$info_base["V22"] ? "<span style='color:#ffa101;'>+</span>" : "-").'</td>
						<td style="text-align:right; padding-right:55px;">'.$df_V22 . "%".'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 5px; font-size:15px;">•</span>&nbsp;&nbsp;&nbsp;V2.3 · Prestació de serveis</td>
						<td style="text-align:right; padding-right:55px;">'. number_format($dades_gen["V23"],1,",",".") .'</td>
						<td style="font-size:18px;">'.($dades_gen["V23"]>=$info_base["V23"] ? "<span style='color:#ffa101;'>+</span>" : "-").'</td>
						<td style="text-align:right; padding-right:55px;">'.$df_V23 . "%".'</td>
					</tr>
					<tr>
						<td colspan="4" style="font-size:8px; color:#999;">
						________________________________________________________________________________________________________________________________________________________________________
					</tr>
					<tr>
						<td style="color:#ffa101; text-align:left;">BB3 · PRINCIPALS <i>STAKEHOLDERS</i></td>
						<td style="text-align:right; padding-right:55px;">'. number_format($dades_gen["BB3"],1,",",".") .'</td>
						<td style="font-size:18px;">'.($dades_gen["BB3"]>=$info_base["BB3"] ? "<span style='color:#ffa101;'>+</span>" : "-").'</td>
						<td style="text-align:right; padding-right:55px;">'.$df_BB3 . "%".'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 5px; font-size:15px;">•</span>&nbsp;&nbsp;&nbsp;V3.1 · Treballadors</td>
						<td style="text-align:right; padding-right:55px;">'. number_format($dades_gen["V31"],1,",",".") .'</td>
						<td style="font-size:18px;">'.($dades_gen["V31"]>=$info_base["V31"] ? "<span style='color:#ffa101;'>+</span>" : "-").'</td>
						<td style="text-align:right; padding-right:55px;">'.$df_V31 . "%".'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 5px; font-size:15px;">•</span>&nbsp;&nbsp;&nbsp;V3.2 · Proveïdors</td>
						<td style="text-align:right; padding-right:55px;">'. number_format($dades_gen["V32"],1,",",".") .'</td>
						<td style="font-size:18px;">'.($dades_gen["V32"]>=$info_base["V32"] ? "<span style='color:#ffa101;'>+</span>" : "-").'</td>
						<td style="text-align:right; padding-right:55px;">'.$df_V32 . "%".'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 5px; font-size:15px;">•</span>&nbsp;&nbsp;&nbsp;V3.3 · Clients</td>
						<td style="text-align:right; padding-right:55px;">'. number_format($dades_gen["V33"],1,",",".") .'</td>
						<td style="font-size:18px;">'.($dades_gen["V33"]>=$info_base["V33"] ? "<span style='color:#ffa101;'>+</span>" : "-").'</td>
						<td style="text-align:right; padding-right:55px;">'.$df_V33. "%".'</td>
					</tr>
				</table>
');
$mpdf->WriteHTML('<div style="padding-top:205px; text-align:justify;"><span style="color:#ccc; font-size:8px;">____________________________________________</span><br/><br/><span style="font-familiy:Raleway; font-size:10px; color:#444; font-weight: normal;">Definicions:<br/>
<span style="color:#ffa101;">BB1 · Recursos disponibles:</span> mesura el progrés circular des de la capacitat de les companyies per reinvertir <span style="color:#ffa101;">(V1.1)</span>, reinventar-se <span style="color:#ffa101;">(V1.2)</span> i reorganitzar-se <span style="color:#ffa101;">(V1.3)</span>.<br/>
<span style="color:#ffa101;">BB2 · Processos interns:</span> mesura el progrés circular des de la capacitat de la teva companyia per configurar una cadena de valor que asseguri operativament la integració de l\'estratègia circular a l\'hora de dotar actius <span style="color:#ffa101;">(V2.1)</span>, aprovisionar-se <span style="color:#ffa101;">(V2.2)</span> i prestar els seus serveis <span style="color:#ffa101;">(V2.3)</span>.<br/>
<span style="color:#ffa101;">BB3 · Principals <i>stakeholders</i>:</span> mesura el progrés circular des de la capacitat que atresora la teva companyia per a implicar els seus treballadors <span style="color:#ffa101;">(V3.1)</span>, proveïdors <span style="color:#ffa101;">(V3.2)</span> i clients <span style="color:#ffa101;">(V3.3)</span> i assegurar, així, l\'impacte de la seva estratègia circular.
</span><br/></div>');



$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:25px; color:#444; font-weight: normal;">El meu progrés circular</span></div>');
$mpdf->WriteHTML('<div><p style=" font-size:13px; color:#444; text-align:justify">L\'índex de progrés circular per a cadascun dels establiments del <i>portfolio</i> balear de la teva companyia permet segmentar l\'abast i resultats de l\'estratègia de circularitat.
</span><br/></div>');

$mpdf->WriteHTML('
				<table style="width:100%; font-size:13px; color:#444; text-align:center; padding:20px; ">
					<tr>
						<td colspan="4" style="background-color:#ffa101; color:#fff; text-align:center; padding:8 0 8 0">ÍNDEX DE PROGRÉS CIRCULAR</td>
					</tr>
					<tr>
						<td style="width:35%;"></td>
						<td style="width:20%; text-align:center;"><span style="color:#ffa101;">Puntuació</span><br/>[0-100 punts]</td>
						<td style="width:20%; text-align:center;"><span style="color:#ffa101;">Performance</span><br/>[+/- mitjana]</td>
						<td style="width:25%; text-align:center;"><span style="color:#ffa101;">Distància de la frontera</span><br/>[Companyia líder]</td>
					</tr>
					<tr>
						<td style="color:#ffa101; text-align:left;">TOTAL</td>
						<td style="text-align:right; padding-right:55px;">'. number_format($dades_gen["iCIRCHOT"],1,",",".") .'</td>
						<td style="font-size:18px;">'.($dades_gen["iCIRCHOT"]>$info_base["iCIRCHOT"] ? "<span style='color:#ffa101;'>+</span>" : ($dades_gen["iCIRCHOT"]==$info_base["iCIRCHOT"] ? "=" : "-")).'</td>
						<td style="text-align:right; padding-right:55px;">'.number_format((($dades_gen["iCIRCHOT"]-$dades_millor_est["min_icirchot"])/($dades_millor_est["max_icirchot"]-$dades_millor_est["min_icirchot"]))*100,1,",",".") . "%".'</td>
					</tr>
					<tr>
						<td colspan="4" style="font-size:8px; color:#999;">
						________________________________________________________________________________________________________________________________________________________________________
					</tr>
					<tr>
						<td colspan="2"></td>
						<td style=" text-align:center;"><span style="color:#ffa101;">Puntuació</span><br/>[0-100 punts]</td>
						<td style=" text-align:center;"><span style="color:#ffa101;">Performance</span><br/>[En la teva companyia]</td>
					</tr>
					');
$valor = count($dades_est);
if ($valor>=24) $valor = 24;
for($i=0; $i<$valor; $i++){
	$mpdf->WriteHTML('					
					<tr>
						<td colspan="2" style="text-align:left;"><span style="color:#ffa101; margin-left: 5px; font-size:15px;">•</span>&nbsp;&nbsp;&nbsp;'.$dades_est[$i]["establiment"].'</td>
						<td style="text-align:right; padding-right:55px;">'.number_format($dades_est[$i]["iCIRCHOT"],1,",",".").'</td>
						<td style="text-align:center; font-size:18px;">'.($dades_gen["iCIRCHOT"] < $dades_est[$i]["iCIRCHOT"] ? "<span style='color:#ffa101;'>+</span>" : ($dades_gen["iCIRCHOT"] > $dades_est[$i]["iCIRCHOT"] ? "-" : "=")).'</td>
					</tr>');

}
$mpdf->WriteHTML('</table>');

if (count($dades_est)>24){
	$mpdf->AddPage();

$mpdf->WriteHTML('
				<table style="width:100%; font-size:13px; color:#444; text-align:center; padding:20px; ">
					<tr>
						<td colspan="4" style="background-color:#ffa101; color:#fff; text-align:center; padding:8 0 8 0">ÍNDEX DE PROGRÉS CIRCULAR</td>
					</tr>
					<tr>
						<td style="width:35%;"></td>
						<td style="width:20%; text-align:center;"></td>
						<td style="width:20%; text-align:center;"></td>
						<td style="width:25%; text-align:center;"></td>
					</tr>
					<tr>
						<td colspan="2"></td>
						<td style=" text-align:center;"><span style="color:#ffa101;">Puntuació</span><br/>[0-100 punts]</td>
						<td style=" text-align:center;"><span style="color:#ffa101;">Performance</span><br/>[En la teva companyia]</td>
					</tr>
					');

for($i=24; $i<count($dades_est); $i++){
	$mpdf->WriteHTML('					
					<tr>
						<td colspan="2" style="text-align:left;"><span style="color:#ffa101; margin-left: 5px; font-size:15px;">•</span>&nbsp;&nbsp;&nbsp;'.$dades_est[$i]["establiment"].'</td>
						<td style="text-align:right; padding-right:55px;">'.number_format($dades_est[$i]["iCIRCHOT"],1,",",".").'</td>
						<td style="text-align:center; font-size:18px;">'.($dades_gen["iCIRCHOT"] < $dades_est[$i]["iCIRCHOT"] ? "<span style='color:#ffa101;'>+</span>" : ($dades_gen["iCIRCHOT"] > $dades_est[$i]["iCIRCHOT"] ? "-" : "=")).'</td>
					</tr>');

}
$mpdf->WriteHTML('</table>');
}

$mpdf->AddPage('L','','','','',10,13,18,0,5,3);

$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:25px; color:#444; font-weight: normal;">BB1 · RECURSOS DISPONIBLES</span></div>');
$mpdf->WriteHTML('<div style="margin-botom:-10px;"><p style=" font-size:13px; color:#444; text-align:justify"><span style="color:#ffa101;">OBJECTIU:</span> assegurar el <span style="color:#ffa101;">POTENCIAL</span> de l\'estratègia circular. Es recomana la incorporació en l\'habitual presa de decisions de <span style="color:#ffa101;">PAUTES DE PLANIFICACIÓ CIRCULAR</span>.
</span></div>');

$mpdf->WriteHTML('<span style="color:#ccc; font-size:8px;">_______________________________________________________________________________________________________________________________________________________________________________________________________________________________________________________</span>');

$mpdf->WriteHTML('
				<table style="width:100%; font-size:13px; color:#444; text-align:center; padding:20px; padding-top:2px; padding-bottom:0px; margin-bottom:-2px;">
					<tr>
						<td style="width:40px"></td>
						<td style="width:130px"></td>
						<td style="width:28px"></td>
						<td style="color:#ffa101; width:480px">INDICADORS CLAU</td>
						<td style="color:#ffa101; width:120px">RESULTATS</td>
						<td style="color:#ffa101; width:195px">PAUTES RECOMANADES</td>
					</tr>
				</table>');
$mpdf->WriteHTML('<span style="color:#ccc; font-size:8px;">_______________________________________________________________________________________________________________________________________________________________________________________________________________________________________________________</span>');
$mpdf->WriteHTML('
				<table style="width:100%; font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:2px; padding-bottom:2px;">
					<tr>
						<td style="text-align:center; width:45px;"><img src="img/icones_pdf/V11.png" width="20"/></td>
						<td style="color:#ffa101; width:130px; text-align:left; padding-left:15px;">Vector 1.1 <br/>Inversió</td>
						<td style="color:#ffa101; width:28px;">I1</td>
						<td style="text-align:left; width:480px;">
							Inversió en l\'ampliació o millora de la dotació de recursos<br/>
							<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Capital físic<br/>
							<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Capital humà<br/>
							<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Capital tecnològic<br/>
						</td>
						<td style="text-align:right; width:130px">
							<br/>
							 '.$bb1_p1_1.' &nbsp;€/hab.<br>
							'.$bb1_p1_2.' &nbsp;€/hab.<br/>
							'.$bb1_p1_3.' &nbsp;€/hab.
						</td>
						<td style="width:30px">
							<br/>
							 <img src="img/icones_pdf/'.($i1_1_color=='#ffa101' ? 'alto' : ($i1_1_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:5px;"/><br>
							<img src="img/icones_pdf/'.($i1_2_color=='#ffa101' ? 'alto' : ($i1_2_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding-bottom:5px;"/><br/>
							<img src="img/icones_pdf/'.($i1_3_color=='#ffa101' ? 'alto' : ($i1_3_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10"/></td>
						<td style="width:140px; text-align:left; padding-left: 18px;"><br/>DOTAR</td>
						<td style="width:55px;">
							 <img src="img/icones_pdf/dotar.png" width="20" style="padding-top:10px;"/><br>
						</td>
					</tr>
					<tr>
						<td style="text-align:center;"></td>
						<td style="color:#ffa101;"></td>
						<td style="color:#ffa101;">I2</td>
						<td style="text-align:left;">
							Fracció de la inversió vinculada a les bones pràctiques circulars<br/>
							<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Infraestructures i equipaments<br/>
							<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Formació de treballadors<br/>
							<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Integració tecnològica<br/>
						</td>
						<td style="text-align:right;">
							<br/>
							 '.$bb1_p2_1.'%<br>
							'.$bb1_p2_2.'%<br/>
							'.$bb1_p2_3.'%
						</td>
						<td>
							<br/>
							 <img src="img/icones_pdf/'.($i2_1_color=='#ffa101' ? 'alto' : ($i2_1_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:5px;"/><br>
							<img src="img/icones_pdf/'.($i2_2_color=='#ffa101' ? 'alto' : ($i2_2_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding-bottom:5px;"/><br/>
							<img src="img/icones_pdf/'.($i2_3_color=='#ffa101' ? 'alto' : ($i2_3_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10"/></td>
						<td style="text-align:left; padding-left: 18px;"><br/>ALINEAR</td>
						<td>
							 <img src="img/icones_pdf/alinear.png" width="20" style="padding-top:10px;"/><br>
						</td>
					</tr>
					<tr>
						<td style="text-align:center;"></td>
						<td style="color:#ffa101;"></td>
						<td style="color:#ffa101;">I3</td>
						<td style="text-align:left;">
							Qualitat de l\'inventari de mobiliari i equipament disponible
						</td>
						<td style="text-align:right;">
							 '.($bb1_p3=="Media" ? "Mitjana" : ($bb1_p3=="Baja" ? "Baixa" : ($bb1_p3 =="Muy alta" ? "Molt alta" : ($bb1_p3=="Muy baja" ? "Molt baixa" : $bb1_p3)))).'
						</td>
						<td>
							 <img src="img/icones_pdf/'.($i3_color=='#ffa101' ? 'alto' : ($i3_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:5px;"/></td>
						<td style="text-align:left; padding-left: 18px;">CANALITZAR</td>
						<td>
							 <img src="img/icones_pdf/canalizar.png" width="20" style="margin-top:-10px;"/>
						</td>
					</tr>
					<tr>
						<td style="text-align:center;"></td>
						<td style="color:#ffa101;"></td>
						<td style="color:#ffa101;">I4</td>
						<td style="text-align:left;">
							Importància de la circularitat en les decisions d\'inversió
						</td>
						<td style="text-align:right;">
							 '.($bb1_p4=="Media" ? "Mitjana" : ($bb1_p4=="Baja" ? "Baixa" : $bb1_p4)).'
						</td>
						<td>
							 <img src="img/icones_pdf/'.($i4_color=='#ffa101' ? 'alto' : ($i4_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:5px;"/></td>
						<td style="text-align:left; padding-left: 18px;">AVALUAR</td>
						<td>
							 <img src="img/icones_pdf/evaluar.png" width="20" style="margin-top:-10px;"/>
						</td>
					</tr>
				</table>');

$mpdf->WriteHTML('<span style="color:#ccc; font-size:8px;">_______________________________________________________________________________________________________________________________________________________________________________________________________________________________________________________</span>');
$mpdf->WriteHTML('
				<table style="width:100%; font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:10px; padding-bottom:5px;">
					<tr>
						<td style="text-align:center; width:45px;"><img src="img/icones_pdf/V12.png" width="20"/></td>
						<td style="color:#ffa101; width:130px; text-align:left; padding-left:15px;">Vector 1.2 <br/>Innovació</td>
						<td style="color:#ffa101; width:28px;">I5</td>
						<td style="text-align:left; width:480px;">
							Plantilla de serveis centrals vinculada a la innovació de productes i serveis
						</td>
						<td style="text-align:right; width:90px">
							 '.$bb1_p5.'%
						</td>
						<td style="width:30px">
							 <img src="img/icones_pdf/'.($i5_color=='#ffa101' ? 'alto' : ($i5_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:0px;"/>
						</td>
						<td style="width:140px; text-align:left; padding-left: 18px;">DOTAR</td>
						<td style="width:55px;">
							 <img src="img/icones_pdf/dotar.png" width="20" style="padding-top:-10px;"/>
						</td>
					</tr>
					<tr>
						<td style="text-align:center;"></td>
						<td style="color:#ffa101;"></td>
						<td style="color:#ffa101;">I6</td>
						<td style="text-align:left;">
							Integració digital dels processos de gestió<br/>
							<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Relació amb clients<br/>
							<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Relació amb proveïdors<br/>
							<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Processos de gestió interna<br/>
						</td>
						<td style="text-align:right;">
							<br/>
							 '.($bb1_p6_1=="Media" ? "Mitjana" : ($bb1_p6_1=="Baja" ? "Baixa" : $bb1_p6_1)).'<br>
							'.($bb1_p6_2=="Media" ? "Mitjana" : ($bb1_p6_2=="Baja" ? "Baixa" : $bb1_p6_2)).'<br/>
							'.($bb1_p6_3=="Media" ? "Mitjana" : ($bb1_p6_3=="Baja" ? "Baixa" : $bb1_p6_3)).'
						</td>
						<td>
							<br/>
							 <img src="img/icones_pdf/'.($i6_1_color=='#ffa101' ? 'alto' : ($i6_1_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:5px;"/><br>
							<img src="img/icones_pdf/'.($i6_2_color=='#ffa101' ? 'alto' : ($i6_2_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding-bottom:5px;"/><br/>
							<img src="img/icones_pdf/'.($i6_3_color=='#ffa101' ? 'alto' : ($i6_3_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10"/></td>
						<td style="text-align:left; padding-left: 18px;"><br/>ALINEAR</td>
						<td>
							 <img src="img/icones_pdf/alinear.png" width="20" style="padding-top:10px;"/><br>
						</td>
					</tr>
				</table>');
$mpdf->WriteHTML('<span style="color:#ccc; font-size:8px;">_______________________________________________________________________________________________________________________________________________________________________________________________________________________________________________________</span>');
$mpdf->WriteHTML('
				<table style="width:100%; font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:10px; padding-bottom:0px;">
					<tr>
						<td rowspan="4" style="text-align:center; width:45px;"><img src="img/icones_pdf/V13.png" width="20"/></td>
						<td rowspan="4" style="color:#ffa101; width:130px; padding-bottom:0px; text-align:left; padding-left:15px;">Vector 1.3<br/>Governança</td>
						<td style="color:#ffa101; width:28px;">I7</td>
						<td style="text-align:left; width:480px;">
							Objectius corporatius vinculats a les bones pràctiques circulars
						</td>
						<td style="text-align:right; width:90px">
							 '.$bb1_p7.'%<br/>
						</td>
						<td style="width:30px">
							 <img src="img/icones_pdf/'.($i7_color=='#ffa101' ? 'alto' : ($i7_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:5px;"/>
						</td>
						<td style="width:140px; text-align:left; padding-left: 18px;">ALINEAR</td>
						<td style="width:55px;">
							 <img src="img/icones_pdf/alinear.png" width="20" style="padding-top:-8px;"/><br>
						</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">I8</td>
						<td style="text-align:left;">
							Optimització de la implementació de bones pràctiques circulars
						</td>
						<td style="text-align:right;">
							 '.($bb1_p8=="Media" ? "Mitjana" : ($bb1_p8=="Baja" ? "Baixa" : ($bb1_p8=="Muy alta" ? "Molt alta" : ($bb1_p8=="Muy baja" ? "Molt baixa" : $bb1_p8)))).'
						</td>
						<td>
							 <img src="img/icones_pdf/'.($i8_color=='#ffa101' ? 'alto' : ($i8_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:5px;"/></td>
						<td style="text-align:left; padding-left: 18px;">CANALITZAR</td>
						<td>
							 <img src="img/icones_pdf/canalizar.png" width="20" style="margin-top:-8px;"/>
						</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">I9</td>
						<td style="text-align:left;">
							Tasques estandarditzables subjectes a protocols formals
						</td>
						<td style="text-align:right;">
							 '.$bb1_p9.'%
						</td>
						<td>
							 <img src="img/icones_pdf/'.($i9_color=='#ffa101' ? 'alto' : ($i9_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:5px;"/></td>
						<td style="text-align:left; padding-left: 18px;">DOTAR</td>
						<td>
							 <img src="img/icones_pdf/dotar.png" width="20" style="margin-top:-7px;"/>
						</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">I10</td>
						<td style="text-align:left;">
							Periodicitat de seguiment del progrés circular
						</td>
						<td style="text-align:right;">
							 '.$bb1_p10. ($bb1_p10=="1" ? " mes" : ($bb1_p10=="-" ? "" : " meses")) .' 
						</td>
						<td>
							 <img src="img/icones_pdf/'.($i10_color=='#ffa101' ? 'alto' : ($i10_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:5px;"/></td>
						<td style="text-align:left; padding-left: 18px;">AVALUAR</td>
						<td>
							 <img src="img/icones_pdf/evaluar.png" width="20" style="margin-top:-6px;"/>
						</td>
					</tr>
				</table>');
$mpdf->WriteHTML('<span style="color:#ccc; font-size:8px;">_______________________________________________________________________________________________________________________________________________________________________________________________________________________________________________________</span>');
$mpdf->WriteHTML('<table style="width:58%; font-size:13px; color:#444; text-align:center; padding:20px; padding-top:5px; padding-bottom:0px; margin-left:50px;">
					<tr>
						<td style="color:#ffa101;">Contribució al potencial circular de la teva companyia:</td>
						<td><img src="img/icones_pdf/alto.png" width="10"/>  Alta</td>
						<td><img src="img/icones_pdf/medio.png" width="10"/>  Mitjana</td>
						<td><img src="img/icones_pdf/bajo.png" width="10" />  Baixa</td>
					</tr>
				</table>');

$mpdf->WriteHTML('<div style=" text-align:justify;"><span style="color:#ccc; font-size:8px;">____________________________________________</span><br/><br/><span style="font-familiy:Raleway; font-size:10px; color:#444; font-weight: normal;"><span style="color:#ffa101;">Pautes de planificació circular:</span><br/>
<span style="color:#ffa101;">Dotar:</span> assegurar els recursos necessaris per afrontar la implementació de bones pràctiques circulars.
<span style="color:#ffa101;">Alinear:</span> orientar els recursos disponibles als objectius i prioritats anuals de circularitat.
<span style="color:#ffa101;">Canalitzar:</span> determinar específicament els recursos destinats a implementar les bones pràctiques circulars dins del termini i en la forma escaient a través del <i>portfolio</i> d\'establiments.
<span style="color:#ffa101;">Avaluar:</span> estimar els resultats derivats de l\'aplicació concreta de recursos als objectius de circularitat establerts a curt i a mitjà termini.
</span></div>');


/************** SCORECARD BB2 *********************/
$mpdf->AddPage('L','','','','',10,13,18,0,5,3);
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:25px; color:#444; font-weight: normal;">BB2 · PROCESSOS INTERNS</span></div>');
$mpdf->WriteHTML('<div style="margin-botom:-10px;"><p style=" font-size:13px; color:#444; text-align:justify"><span style="color:#ffa101;">OBJECTIU:</span> assegurar la <span style="color:#ffa101;">INTEGRACIÓ</span> de l\'estratègia circular. Es recomana la incorporació en l\'habitual presa de decisions de <span style="color:#ffa101;">PAUTES DE PRODUCCIÓ I CONSUM CIRCULAR</span>.
</span></div>');

$mpdf->WriteHTML('<span style="color:#ccc; font-size:8px;">_______________________________________________________________________________________________________________________________________________________________________________________________________________________________________________________</span>');

$mpdf->WriteHTML('
				<table style="width:100%; font-size:13px; color:#444; text-align:center; padding:20px; padding-top:2px; padding-bottom:0px; margin-bottom:-2px;">
					<tr>
						<td style="width:40px"></td>
						<td style="width:140px"></td>
						<td style="width:28px"></td>
						<td style="color:#ffa101; width:480px">INDICADORS CLAU</td>
						<td style="color:#ffa101; width:120px">RESULTATS</td>
						<td style="color:#ffa101; width:195px">PAUTES RECOMANADES</td>
					</tr>
				</table>');
$mpdf->WriteHTML('<span style="color:#ccc; font-size:8px;">_______________________________________________________________________________________________________________________________________________________________________________________________________________________________________________________</span>');
$mpdf->WriteHTML('
				<table style="width:100%; font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:2px; padding-bottom:2px;">
					<tr>
						<td rowspan="3" style="text-align:center; width:45px;"><img src="img/icones_pdf/V21.png" width="20"/></td>
						<td rowspan="3" style="color:#ffa101; width:140px; text-align:left; padding-left:15px;">Vector 2.1 <br/>Dotació d\'actius</td>
						<td style="color:#ffa101; width:28px;">I1</td>
						<td style="text-align:left; width:480px;">
								Implantació de mesures a favor de la durabilitat d\'edificis i instal·lacions
						</td>
						<td style="text-align:right; width:90px">
							 '.($bb2_p1=="Media" ? "Mitjana" : ($bb2_p1=="Baja" ? "Baixa" : ($bb2_p1=="Muy alta" ? "Molt alta" : ($bb2_p1 == "Muy baja" ? "Molt baixa" : $bb2_p1)))).'
						</td>
						<td style="width:30px">
							 <img src="img/icones_pdf/'.($bb2_p1_color=='#ffa101' ? 'alto' : ($bb2_p1_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/>
						</td>
						<td style="width:140px; text-align:left; padding-left: 18px;">REDUIR</td>
						<td style="width:55px;">
							 <img src="img/icones_pdf/reducir.png" width="20" style="padding-top:-5px;"/><br>
						</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">I2</td>
						<td style="text-align:left;">
								Reciclatge de residus d\'obres i demolicions
						</td>
						<td style="text-align:right;">
							 '.$bb2_p2.'%
						</td>
						<td>
							 <img src="img/icones_pdf/'.($bb2_p2_color=='#ffa101' ? 'alto' : ($bb2_p2_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/>
						</td>
						<td style="text-align:left; padding-left: 18px;">RECICLAR</td>
						<td>
							 <img src="img/icones_pdf/reciclar.png" width="20" style="padding-top:-4px;"/><br>
						</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">I3</td>
						<td style="text-align:left;">
							Certificació energètica mitjana dels edificis
						</td>
						<td style="text-align:right;">
							 '.$bb2_p3.'
						</td>
						<td>
							 <img src="img/icones_pdf/'.($bb2_p3_color=='#ffa101' ? 'alto' : ($bb2_p3_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/></td>
						<td style="text-align:left; padding-left: 18px;">REDUIR</td>
						<td>
							 <img src="img/icones_pdf/reducir.png" width="20" style="margin-top:-3px;"/>
						</td>
					</tr>
				</table>');

$mpdf->WriteHTML('<span style="color:#ccc; font-size:8px;">_______________________________________________________________________________________________________________________________________________________________________________________________________________________________________________________</span>');
$mpdf->WriteHTML('
				<table style="width:100%; font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:2px; padding-bottom:2px;">
					<tr>
						<td rowspan="8" style="text-align:center; width:45px;"><img src="img/icones_pdf/V22.png" width="20"/></td>
						<td rowspan="8" style="color:#ffa101; width:145px; text-align:left; padding-left:15px;">Vector 2.2 <br/>Aprovisionaments</td>
						<td style="color:#ffa101; width:28px;">I4</td>
						<td style="text-align:left; width:470px;">
								Productes de quilòmetre zero
						</td>
						<td style="text-align:right; width:110px">
							 '.$bb2_p4.'%
						</td>
						<td style="width:30px">
							 <img src="img/icones_pdf/'.($bb2_p4_color=='#ffa101' ? 'alto' : ($bb2_p4_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/>
						</td>
						<td style="width:140px; text-align:left; padding-left: 18px;">REDUIR</td>
						<td style="width:55px;">
							 <img src="img/icones_pdf/reducir.png" width="20" style="padding-top:-5px;"/><br>
						</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">I5</td>
						<td style="text-align:left;">
								Cistella de la compra que minimitza l\'ús d\'envasos

						</td>
						<td style="text-align:right;">
							 '.$bb2_p5.'%
						</td>
						<td>
							 <img src="img/icones_pdf/'.($bb2_p5_color=='#ffa101' ? 'alto' : ($bb2_p5_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/>
						</td>
						<td style="text-align:left; padding-left: 18px;">REDUIR</td>
						<td>
							 <img src="img/icones_pdf/reducir.png" width="20" style="padding-top:-4px;"/><br>
						</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">I6</td>
						<td rowspan="2" style="text-align:left;">
							Capacitat d\'autoproveïment d\'aigua
						</td>
						<td style="text-align:right;">
							 '.$bb2_p6.'%
						</td>
						<td>
							 <img src="img/icones_pdf/'.($bb2_p6_color=='#ffa101' ? 'alto' : ($bb2_p6_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/></td>
						<td style="text-align:left; padding-left: 18px;">REDUIR</td>
						<td>
							 <img src="img/icones_pdf/reducir.png" width="20" style="margin-top:-3px;"/>
						</td>
					</tr>
					<tr>
						<td style="color:#ffa101;"></td>
						<td style="text-align:right;">
						</td>
						<td></td>
						<td style="text-align:left; padding-left: 18px;">REUTILITZAR</td>
						<td>
							 <img src="img/icones_pdf/reutilizar.png" width="20" style="margin-top:-1px;"/>
						</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">I7</td>
						<td style="text-align:left;">
							Capacitat d\'autoproveïment d\'energia
						</td>
						<td style="text-align:right;">
							 '.$bb2_p12.'%
						</td>
						<td>
							 <img src="img/icones_pdf/'.($bb2_p12_color=='#ffa101' ? 'alto' : ($bb2_p12_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/></td>
						<td style="text-align:left; padding-left: 18px;">REDUIR</td>
						<td>
							 <img src="img/icones_pdf/reducir.png" width="20" style="margin-top:-3px;"/>
						</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">I8</td>
						<td rowspan="2" style="text-align:left;">
							Prioritat de compra de mobiliari i equip universal i/o amb possibilitats de desmuntatge
						</td>
						<td style="text-align:right;">
							 '.($bb2_p7=="Media" ? "Mitjana" : ($bb2_p7=="Baja" ? "Baixa" : $bb2_p7)).'
						</td>
						<td>
							 <img src="img/icones_pdf/'.($bb2_p7_color=='#ffa101' ? 'alto' : ($bb2_p7_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/></td>
						<td style="text-align:left; padding-left: 18px;">RESTAURAR</td>
						<td>
							 <img src="img/icones_pdf/remanufacturar.png" width="20" style="margin-top:-1px;"/>
						</td>
					</tr>
					<tr>
						<td style="color:#ffa101;"></td>
						<td style="text-align:right;">
						</td>
						<td></td>
						<td style="text-align:left; padding-left: 18px;">REMANUFACTURAR</td>
						<td>
							 <img src="img/icones_pdf/remanufacturar.png" width="20" style="margin-top:-1px;"/>
						</td>
					</tr>
				</table>');

$mpdf->WriteHTML('<span style="color:#ccc; font-size:8px;">_______________________________________________________________________________________________________________________________________________________________________________________________________________________________________________________</span>');
$mpdf->WriteHTML('
				<table style="width:100%; font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:2px; padding-bottom:2px;">
					<tr>
						<td rowspan="4" style="text-align:center; width:45px;"><img src="img/icones_pdf/V23.png" width="20"/></td>
						<td rowspan="4" style="color:#ffa101; width:140px; text-align:left; padding-left:15px;">Vector 2.3 <br/>Prestació de serveis</td>
						<td style="color:#ffa101; width:28px;">I9</td>
						<td style="text-align:left; width:480px;">
								<i>Portfolio</i> amb dispositius automàtics a favor del consum eficient d\'aigua i energia
						</td>
						<td style="text-align:right; width:90px">
							 '.$bb2_p8.'%
						</td>
						<td style="width:30px">
							 <img src="img/icones_pdf/'.($bb2_p8_color=='#ffa101' ? 'alto' : ($bb2_p8_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/>
						</td>
						<td style="width:140px; text-align:left; padding-left: 18px;">REDUIR</td>
						<td style="width:55px;">
							 <img src="img/icones_pdf/reducir.png" width="20" style="padding-top:-5px;"/><br>
						</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">I10</td>
						<td style="text-align:left;">
								Grau d\'aprofitament dels excedents alimentaris
						</td>
						<td style="text-align:right;">
							 '.($bb2_p9=="Medio" ? "Mitjà" : ($bb2_p9=="Bajo" ? "Baix" : "Alt")).'
						</td>
						<td>
							 <img src="img/icones_pdf/'.($bb2_p9_color=='#ffa101' ? 'alto' : ($bb2_p9_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/>
						</td>
						<td style="text-align:left; padding-left: 18px;">RECICLAR</td>
						<td>
							 <img src="img/icones_pdf/reciclar.png" width="20" style="padding-top:-4px;"/><br>
						</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">I11</td>
						<td style="text-align:left;">
							Recollida selectiva de residus
						</td>
						<td style="text-align:right;">
							 '.$bb2_p10.'%
						</td>
						<td>
							 <img src="img/icones_pdf/'.($bb2_p10_color=='#ffa101' ? 'alto' : ($bb2_p10_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/></td>
						<td style="text-align:left; padding-left: 18px;">RECICLAR</td>
						<td>
							 <img src="img/icones_pdf/reciclar.png" width="20" style="margin-top:-3px;"/>
						</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">I12</td>
						<td style="text-align:left;">
							Volum mitjà de roba de llit i tovalloles
						</td>
						<td style="text-align:right;">
							 '.$bb2_p11.' kg/pern.
						</td>
						<td>
							 <img src="img/icones_pdf/'.($bb2_p11_color=='#ffa101' ? 'alto' : ($bb2_p11_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/></td>
						<td style="text-align:left; padding-left: 18px;">REUTILITZAR</td>
						<td>
							 <img src="img/icones_pdf/reutilizar.png" width="20" style="margin-top:-3px;"/>
						</td>
					</tr>
				</table>');

$mpdf->WriteHTML('<span style="color:#ccc; font-size:8px;">_______________________________________________________________________________________________________________________________________________________________________________________________________________________________________________________</span>');
$mpdf->WriteHTML('<table style="width:60%; font-size:13px; color:#444; text-align:center; padding:20px; padding-top:5px; padding-bottom:0px; margin-left:44px;">
					<tr>
						<td style="color:#ffa101;">Contribució a la integració circular de la teva companyia:</td>
						<td><img src="img/icones_pdf/alto.png" width="10"/>  Alta</td>
						<td><img src="img/icones_pdf/medio.png" width="10"/>  Mitjana</td>
						<td><img src="img/icones_pdf/bajo.png" width="10" />  Baixa</td>
					</tr>
				</table>');

$mpdf->WriteHTML('<div style="margin-top: 60px; text-align:justify;"><span style="color:#ccc; font-size:8px;">____________________________________________</span><br/><br/><span style="font-familiy:Raleway; font-size:10px; color:#444; font-weight: normal;"><span style="color:#ffa101;">Pautes de producció i consum circular:</span><br/>
<span style="color:#ffa101;">Reduir:</span> disminuir la intensitat d\'ús dels materials i recursos preservant els estàndards de qualitat dels serveis prestats.
<span style="color:#ffa101;">Reciclar:</span> recuperar els materials i recursos per reintroduir-los amb un mateix o diferent propòsit en els processos de producció de la teva companyia o de la resta del sistema regional.
<span style="color:#ffa101;">Reutilitzar:</span> assegurar que els materials i recursos, ja sigui íntegrament o per components, es puguin reintroduir amb el mateix propòsit i forma original en els processos de producció de la teva companyia o de la resta del sistema regional després d\'un mínim manteniment o neteja.
<span style="color:#ffa101;">Restaurar:</span> retornar un material o recurs al seu estat funcional òptim per poder <br/>reintroduir-lo en els processos de producció de la teva companyia o de la resta del sistema regional després de reemplaçar o reparar els seus components o aparença.
<span style="color:#ffa101;">Remanufacturar:</span> desmuntar i recuperar els components d\'un material o recurs per crear-ne un de nou que serà novament introduït en els processos de producció de la teva companyia o de la resta del sistema regional.
</span></div>');


/************** SCORECARD BB3 *********************/
$mpdf->AddPage('L','','','','',10,13,18,0,5,3);
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:25px; color:#444; font-weight: normal;">BB3 · PRINCIPALS <i>STAKEHOLDERS</i></span></div>');
$mpdf->WriteHTML('<div style="margin-botom:-10px;"><p style=" font-size:13px; color:#444; text-align:justify"><span style="color:#ffa101;">OBJECTIU:</span> assegurar l\'<span style="color:#ffa101;">IMPACTE</span> de l\'estratègia circular. Es recomana la incorporació en l\'habitual presa de decisions de <span style="color:#ffa101;">PAUTES DE COMPROMÍS CIRCULAR</span>.
</span></div>');

$mpdf->WriteHTML('<span style="color:#ccc; font-size:8px;">_______________________________________________________________________________________________________________________________________________________________________________________________________________________________________________________</span>');

$mpdf->WriteHTML('
				<table style="width:100%; font-size:13px; color:#444; text-align:center; padding:20px; padding-top:2px; padding-bottom:0px; margin-bottom:-2px;">
					<tr>
						<td style="width:40px"></td>
						<td style="width:130px"></td>
						<td style="width:28px"></td>
						<td style="color:#ffa101; width:460px">INDICADORS CLAU</td>
						<td style="color:#ffa101; width:160px">RESULTATS</td>
						<td style="color:#ffa101; width:195px">PAUTES RECOMANADES</td>
					</tr>
				</table>');
$mpdf->WriteHTML('<span style="color:#ccc; font-size:8px;">_______________________________________________________________________________________________________________________________________________________________________________________________________________________________________________________</span>');
$mpdf->WriteHTML('
				<table style="width:100%; font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:2px; padding-bottom:2px;">
					<tr>
						<td rowspan="4" style="text-align:center; width:45px;"><img src="img/icones_pdf/V31.png" width="20"/></td>
						<td rowspan="4" style="color:#ffa101; width:130px; text-align:left; padding-left:15px;">Vector 3.1 <br/>Treballadors</td>
						<td style="color:#ffa101; width:28px;">I1</td>
						<td style="text-align:left; width:460px;">
								Activitats de comunicació al voltant d\'objectius i prioritats circulars
						</td>
						<td style="text-align:right; width:130px">
							 '.$bb3_p1.'/any
						</td>
						<td style="width:30px">
							 <img src="img/icones_pdf/'.($bb3_p1_color=='#ffa101' ? 'alto' : ($bb3_p1_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/>
						</td>
						<td style="width:140px; text-align:left; padding-left: 18px;">SENSIBILITZAR</td>
						<td style="width:55px;">
							 <img src="img/icones_pdf/sensibilizar.png" width="20" style="padding-top:-5px;"/><br>
						</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">I2</td>
						<td style="text-align:left;">
								Plantilla que ha rebut formació en circularitat
						</td>
						<td style="text-align:right;">
							 '.$bb3_p2.'%
						</td>
						<td>
							 <img src="img/icones_pdf/'.($bb3_p2_color=='#ffa101' ? 'alto' : ($bb3_p2_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/>
						</td>
						<td style="text-align:left; padding-left: 18px;">EMPODERAR</td>
						<td>
							 <img src="img/icones_pdf/empoderar.png" width="20" style="padding-top:-4px;"/><br>
						</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">I3</td>
						<td style="text-align:left;">
							Foment de la participació real i efectiva de la plantilla
						</td>
						<td style="text-align:right;">
							 '.($bb3_p3=="Medio" ? "Mitjà" : ($bb3_p3=="Bajo" ? "Baix" : "Alt")).'
						</td>
						<td>
							 <img src="img/icones_pdf/'.($bb3_p3_color=='#ffa101' ? 'alto' : ($bb3_p3_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/></td>
						<td style="text-align:left; padding-left: 18px;">MOBILITZAR</td>
						<td>
							 <img src="img/icones_pdf/movilizar.png" width="20" style="margin-top:-3px;"/>
						</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">I4</td>
						<td style="text-align:left;">
							Reunions o sessions de <i>team building</i> per valorar resultats circulars
						</td>
						<td style="text-align:right;">
							 '.$bb3_p4.'/any
						</td>
						<td>
							 <img src="img/icones_pdf/'.($bb3_p4_color=='#ffa101' ? 'alto' : ($bb3_p4_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/></td>
						<td style="text-align:left; padding-left: 18px;">RECONÈIXER</td>
						<td>
							 <img src="img/icones_pdf/reconocer.png" width="20" style="margin-top:-3px;"/>
						</td>
					</tr>
				</table>');
$mpdf->WriteHTML('<span style="color:#ccc; font-size:8px;">_______________________________________________________________________________________________________________________________________________________________________________________________________________________________________________________</span>');
$mpdf->WriteHTML('
				<table style="width:100%; font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:2px; padding-bottom:2px;">
					<tr>
						<td rowspan="3" style="text-align:center; width:45px;"><img src="img/icones_pdf/V32.png" width="20"/></td>
						<td rowspan="3" style="color:#ffa101; width:130px; text-align:left; padding-left:15px;">Vector 3.2 <br/>Proveïdors</td>
						<td style="color:#ffa101; width:28px;">I5</td>
						<td style="text-align:left; width:460px;">
							Proveïdors que operen sota un codi de conducta circular
						</td>
						<td style="text-align:right; width:130px">
							 '.$bb3_p5.'%
						</td>
						<td style="width:30px">
							 <img src="img/icones_pdf/'.($bb3_p5_color=='#ffa101' ? 'alto' : ($bb3_p5_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/>
						</td>
						<td style="width:140px; text-align:left; padding-left: 18px;">SENSIBILITZAR</td>
						<td style="width:55px;">
							 <img src="img/icones_pdf/sensibilizar.png" width="20" style="padding-top:-5px;"/><br>
						</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">I6</td>
						<td style="text-align:left;">
								Freqüència de sessions conjuntes per explorar millores circulars
						</td>
						<td style="text-align:right;">
							 '.($bb3_p6=="Media" ? "Mitjana" : ($bb3_p6=="Baja" ? "Baixa" : $bb3_p6)).'
						</td>
						<td>
							 <img src="img/icones_pdf/'.($bb3_p6_color=='#ffa101' ? 'alto' : ($bb3_p6_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/>
						</td>
						<td style="text-align:left; padding-left: 18px;">EMPODERAR</td>
						<td>
							 <img src="img/icones_pdf/empoderar.png" width="20" style="padding-top:-4px;"/><br>
						</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">I7</td>
						<td style="text-align:left;">
							Propostes plantejades a proveïdors a favor de la implementació de bones pràctiques circulars
						</td>
						<td style="text-align:right;">
							 '.$bb3_p7.'/any
						</td>
						<td>
							 <img src="img/icones_pdf/'.($bb3_p7_color=='#ffa101' ? 'alto' : ($bb3_p7_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/></td>
						<td style="text-align:left; padding-left: 18px;">MOBILITZAR</td>
						<td>
							 <img src="img/icones_pdf/movilizar.png" width="20" style="margin-top:-3px;"/>
						</td>
					</tr>
				</table>');
$mpdf->WriteHTML('<span style="color:#ccc; font-size:8px;">_______________________________________________________________________________________________________________________________________________________________________________________________________________________________________________________</span>');
$mpdf->WriteHTML('
				<table style="width:100%; font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:2px; padding-bottom:2px;">
					<tr>
						<td rowspan="4" style="text-align:center; width:45px;"><img src="img/icones_pdf/V33.png" width="20"/></td>
						<td rowspan="4" style="color:#ffa101; width:130px; text-align:left; padding-left:15px;">Vector 3.3 <br/>Clients</td>
						<td style="color:#ffa101; width:28px;">I8</td>
						<td style="text-align:left; width:460px;">
							Suports de comunicació al voltant d\'objectius i prioritats circulars
						</td>
						<td style="text-align:right; width:130px">
							 '.$bb3_p8.'
						</td>
						<td style="width:30px">
							 <img src="img/icones_pdf/'.($bb3_p8_color=='#ffa101' ? 'alto' : ($bb3_p8_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/>
						</td>
						<td style="width:140px; text-align:left; padding-left: 18px;">SENSIBILITZAR</td>
						<td style="width:55px;">
							 <img src="img/icones_pdf/sensibilizar.png" width="20" style="padding-top:-5px;"/><br>
						</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">I9</td>
						<td style="text-align:left;">
								Guies i recomanacions d\'ús i consum circular
						</td>
						<td style="text-align:right;">
							 '.$bb3_p9.'
						</td>
						<td>
							 <img src="img/icones_pdf/'.($bb3_p9_color=='#ffa101' ? 'alto' : ($bb3_p9_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/>
						</td>
						<td style="text-align:left; padding-left: 18px;">EMPODERAR</td>
						<td>
							 <img src="img/icones_pdf/empoderar.png" width="20" style="padding-top:-4px;"/><br>
						</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">I10</td>
						<td style="text-align:left;">
							Foment de la participació real i efectiva dels clients
						</td>
						<td style="text-align:right;">
							 '.($bb3_p10=="Medio" ? "Mitjà" : ($bb3_p10=="Bajo" ? "Baix" : "Alt")).'
						</td>
						<td>
							 <img src="img/icones_pdf/'.($bb3_p10_color=='#ffa101' ? 'alto' : ($bb3_p10_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/></td>
						<td style="text-align:left; padding-left: 18px;">MOBILITZAR</td>
						<td>
							 <img src="img/icones_pdf/movilizar.png" width="20" style="margin-top:-3px;"/>
						</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">I11</td>
						<td style="text-align:left;">
							Suggeriments i propostes de millora recollides en matèria de circularitat
						</td>
						<td style="text-align:right;">
							 '.$bb3_p11.'/10.000 pern.
						</td>
						<td>
							 <img src="img/icones_pdf/'.($bb3_p11_color=='#ffa101' ? 'alto' : ($bb3_p11_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/></td>
						<td style="text-align:left; padding-left: 18px;">RECONÈIXER</td>
						<td>
							 <img src="img/icones_pdf/reconocer.png" width="20" style="margin-top:-3px;"/>
						</td>
					</tr>
				</table>');

$mpdf->WriteHTML('<span style="color:#ccc; font-size:8px;">_______________________________________________________________________________________________________________________________________________________________________________________________________________________________________________________</span>');
$mpdf->WriteHTML('<table style="width:56%; font-size:13px; color:#444; text-align:center; padding:20px; padding-top:5px; padding-bottom:0px; margin-left:44px;">
					<tr>
						<td style="color:#ffa101;">Contribució a l\'impacte circular de la teva companyia:</td>
						<td><img src="img/icones_pdf/alto.png" width="10"/>  Alta</td>
						<td><img src="img/icones_pdf/medio.png" width="10"/>  Mitjana</td>
						<td><img src="img/icones_pdf/bajo.png" width="10" />  Baixa</td>
					</tr>
				</table>');

$mpdf->WriteHTML('<div style="margin-top: 150px; text-align:justify;"><span style="color:#ccc; font-size:8px;">____________________________________________</span><br/><br/><span style="font-familiy:Raleway; font-size:10px; color:#444; font-weight: normal;"><span style="color:#ffa101;">Pautes de compromís circular:</span><br/>
<span style="color:#ffa101;">Sensibilitzar:</span> estimular la conscienciació dels treballadors/proveïdors/clients des de la difusió d\'informació sobre els objectius i bones pràctiques circulars de la teva companyia.
<span style="color:#ffa101;">Empoderar:</span> procurar als treballadors/proveïdors/clients la capacitat i els mitjans perquè puguin actuar d\'acord amb les bones pràctiques circulars de la teva companyia. 
<span style="color:#ffa101;">Mobilitzar:</span> promoure l\'acció real i efectiva dels treballadors/proveïdors/clients en la implementació de les bones pràctiques de la teva companyia des de la motivació i l\'aplicació d\'incentius.
<span style="color:#ffa101;">Reconèixer:</span> fer partícips als treballadors/proveïdors/clients de l\'avanç en la implementació de les bones pràctiques circulars de la teva companyia a través d\'una dinàmica de retroalimentació contínua.
</span></div>');


$mpdf->AddPage('P','','','','','10','10','25','15','10','3');
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:25px; color:#444; font-weight: normal;">Annex · La meva estratègia de circularitat</span></div><br/>');

$mpdf->WriteHTML('<div style="margin-top:0px; text-align:justify;"><span style="font-familiy:Raleway; font-size:9.8px; color:#444; font-weight: normal; text-align:justify;"><span style="color:#ffa101;">[</span>Les dades introduïdes per l\'usuari no seran, en cap cas, emmagatzemades ni usades amb cap altra finalitat que oferir resultats en el moment d\'interactuar amb <br/> aquesta i|aplicació. IMPULSA BALEARS no es responsabilitza de l\'ús i/o les decisions particulars que els usuaris duguin a terme partir d\'aquests resultats.<span style="color:#ffa101;">]</span></span></div><br/>');
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:18px; color:#ffa101; font-weight: normal;">BB1 · Recursos disponibles</span></div><hr style="color:#ffa101"/>');

$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:18px; color:#ffa101; font-weight: normal;">Vector V1.1 · Inversió</span></div><br/>');
$mpdf->WriteHTML('<div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 1 · Capacitat d\'inversió </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Quin és el volum de capital destinat durant els tres darrers exercicis a ampliar o millorar la dotació de recursos de la teva companyia?</span></div><br/>');
$mpdf->WriteHTML('<div style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal; padding-left:30px;">
				<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Capital físic:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span style="color:#000;">'.number_format($form["bb1_p1_1"],2,",",".").'€</span><br/>
				<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Capital humà:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span style="color:#000;">'.number_format($form["bb1_p1_2"],2,",",".").'€</span><br/>
				<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Capital tecnològic:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span style="color:#000;">'.number_format($form["bb1_p1_3"],2,",",".").'€</span><br/>
				</div>');

$valor_bb1_p2 = count($array_est_preguntes);
if ($valor_bb1_p2>=25) $valor_bb1_p2=25;
$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 2 · Orientació circular de la inversió </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Quin percentatge de la inversió realitzada durant els tres darrers exercicis en els capítols que es proposen a continuació es pot vincular a la implementació de bones pràctiques circulars?</span></div>');
$mpdf->WriteHTML('<table style="width:100%; font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
					<tr>
						<td style="width:40%;"></td>
						<td style="width:20%;">Infraestructures i equipaments</td>
						<td style="width:20%;">Plans de formació de treballadors</td>
						<td style="width:20%;">Equips i integració tecnològica</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Total</td>
						<td style="color:#000;">'.number_format($form["bb1_p2_1"],1,",",".").'%</td>
						<td style="color:#000;">'.number_format($form["bb1_p2_2"],1,",",".").'%</td>
						<td style="color:#000;">'.number_format($form["bb1_p2_3"],1,",",".").'%</td>
					</tr>
				');
for($i=0; $i<$valor_bb1_p2; $i++){
	$mpdf->WriteHTML('
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  '.$array_est_preguntes[$i]["establiment"].'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb1_p2_1"]=="" ? '-' : number_format($array_est_preguntes[$i]["bb1_p2_1"],1,",",".").'%').'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb1_p2_2"]=="" ? '-' : number_format($array_est_preguntes[$i]["bb1_p2_2"],1,",",".").'%').'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb1_p2_3"]=="" ? '-' : number_format($array_est_preguntes[$i]["bb1_p2_3"],1,",",".").'%').'</td>
					</tr>');
}
$mpdf->WriteHTML('</table>');

if (count($array_est_preguntes)>25){
	$mpdf->AddPage();
	$mpdf->WriteHTML('<table style="width:100%; font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
					<tr>
						<td style="width:40%;"></td>
						<td style="width:20%;">Infraestructures i equipaments</td>
						<td style="width:20%;">Plans de formació a treballadors</td>
						<td style="width:20%;">Equips i integració tecnològica</td>
					</tr>
				');
	for($i=26; $i<count($array_est_preguntes); $i++){
		$mpdf->WriteHTML('
						<tr>
							<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  '.$array_est_preguntes[$i]["establiment"].'</td>
							<td style="color:#000;">'.($array_est_preguntes[$i]["bb1_p2_1"]=="" ? '-' : number_format($array_est_preguntes[$i]["bb1_p2_1"],1,",",".").'%').'</td>
							<td style="color:#000;">'.($array_est_preguntes[$i]["bb1_p2_2"]=="" ? '-' : number_format($array_est_preguntes[$i]["bb1_p2_2"],1,",",".").'%').'</td>
							<td style="color:#000;">'.($array_est_preguntes[$i]["bb1_p2_3"]=="" ? '-' : number_format($array_est_preguntes[$i]["bb1_p2_3"],1,",",".").'%').'</td>
						</tr>');
	}
	$mpdf->WriteHTML('</table>');
}

$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 3 · Gestió d’instal·lacions i equipaments</span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"> Si la teva companyia disposa d\'un inventari sobre el mobiliari i equipament de cadascun dels establiments i serveis centrals, quin tipus d\'informació inclou?</span></div>');
$bb1_p3 = '';
if ($form["bb1_p3_1"]==1) $bb1_p3 = "Certificació energètica, ";
if ($form["bb1_p3_2"]==1) $bb1_p3 .= "Data d'adquisició, ";
if ($form["bb1_p3_3"]==1) $bb1_p3 .= "Estat d'amortització, ";
if ($form["bb1_p3_4"]==1) $bb1_p3 .= "Reparacions efectuadess, ";
if ($form["bb1_p3_5"]==1) $bb1_p3 = "La companyia no disposa d'aquest tipus d'inventari. ";

$bb1_p3 = substr($bb1_p3,0,-2) . '.';
$mpdf->WriteHTML('<div style="font-familiy:Raleway; font-size:13px; color:#000; font-weight: normal; padding-left:30px; margin-top:8px;">
					<span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  '.$bb1_p3.'
				</div>');

if ($form["id_usuari"]==102) $mpdf->AddPage();
$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 4 · Estalvi de materials i recursos </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">En quin grau es valora a la teva companyia l\'impacte de les noves inversions sobre els aspectes que s\'assenyalen a continuació?</span></div>');

$mpdf->WriteHTML('<table style="width:48%; font-size:13px; color:#444; text-align:left; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
					<tr>
						<td><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Estructura de costos:</td>
						<td><span style="color:#000;">'.($form["bb1_p4_1"]==3 ? "Alt" : ($form["bb1_p4_1"]==2 ? "Mitjà" : "Baix")).'</span></td>
					</tr>
					<tr>
						<td><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Volum d\'ingressos:  </td>
						<td><span style="color:#000;">'.($form["bb1_p4_2"]==3 ? "Alt" : ($form["bb1_p4_2"]==2 ? "Mitjà" : "Baix")).'</span></td>
					</tr>
					<tr>
						<td><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Recuperació de la inversió: </td>
						<td><span style="color:#000;">'.($form["bb1_p4_3"]==3 ? "Alt" : ($form["bb1_p4_3"]==2 ? "Mitjà" : "Baix")).'</span></td>
					</tr>
					<tr>
						<td><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Consum de materials i recursos:</td>
						<td><span style="color:#000;">'.($form["bb1_p4_4"]==3 ? "Alt" : ($form["bb1_p4_4"]==2 ? "Mitjà" : "Baix")).'</span></td>
					</tr>
					<tr>
						<td><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Qualitat percebuda:</td>
						<td><span style="color:#000;">'.($form["bb1_p4_5"]==3 ? "Alt" : ($form["bb1_p4_5"]==2 ? "Mitjà" : "Baix")).'</span></td>
					</tr>
				</table>');

$mpdf->AddPage();

$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:18px; color:#ffa101; font-weight: normal;">Vector V1.2 · Innovació</span></div><br/>');
$mpdf->WriteHTML('<div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 5 · Innovació en productes i serveis </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Quin percentatge de la plantilla de treballadors dels serveis centrals de la teva companyia està vinculat al desenvolupament de nous productes i serveis?</span></div>');
$mpdf->WriteHTML('<div style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal; padding-left:30px; margin-top:8px;">
					<span style="color:#ffa101; margin-left: 30px;">&#8226;</span> Treballadors dels serveis centrals:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span style="color:#000;">'.number_format($form["bb1_p5_1"],1,",",".").'%</span>
				</div>');

$valor_bb1_p6 = count($array_est_preguntes);
if ($valor_bb1_p6>=27) $valor_bb1_p6=27;

$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 6 · Innovació en la gestió i comercialització </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">On es situa, aproximadament, el grau d\'integració digital de la teva companyia en els processos de gestió que s\'assenyalen a continuació?</span></div>');
$mpdf->WriteHTML('<table style="width:100%; font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
					<tr>
						<td style="width:18%;"></td>
						<td style="width:9%;">Reserves</td>
						<td style="width:11%;">Facturació a clients</td>
						<td style="width:10%;">Inventaris</td>
						<td style="width:12%;">Comandes a proveïdors</td>
						<td style="width:12%;">Comunicats<br/>d\'incidències</td>
						<td style="width:10%;">Relacions laborals</td>
						<td style="width:10%;">Auditories internes</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Total</td>
						<td style="color:#000;">'.($form["bb1_p6_1"]==3 ? "Alt" : ($form["bb1_p6_1"]==2 ? "Mitjà" : ($form["bb1_p6_1"]==1 ? "Baix" : "-"))).'</td>
						<td style="color:#000;">'.($form["bb1_p6_2"]==3 ? "Alt" : ($form["bb1_p6_2"]==2 ? "Mitjà" : ($form["bb1_p6_2"]==1 ? "Baix" : "-"))).'</td>
						<td style="color:#000;">'.($form["bb1_p6_3"]==3 ? "Alt" : ($form["bb1_p6_3"]==2 ? "Mitjà" : ($form["bb1_p6_3"]==1 ? "Baix" : "-"))).'</td>
						<td style="color:#000;">'.($form["bb1_p6_4"]==3 ? "Alt" : ($form["bb1_p6_4"]==2 ? "Mitjà" : ($form["bb1_p6_4"]==1 ? "Baix" : "-"))).'</td>
						<td style="color:#000;">'.($form["bb1_p6_5"]==3 ? "Alt" : ($form["bb1_p6_5"]==2 ? "Mitjà" : ($form["bb1_p6_5"]==1 ? "Baix" : "-"))).'</td>
						<td style="color:#000;">'.($form["bb1_p6_6"]==3 ? "Alt" : ($form["bb1_p6_6"]==2 ? "Mitjà" : ($form["bb1_p6_6"]==1 ? "Baix" : "-"))).'</td>
						<td style="color:#000;">'.($form["bb1_p6_7"]==3 ? "Alt" : ($form["bb1_p6_7"]==2 ? "Mitjà" : ($form["bb1_p6_7"]==1 ? "Baix" : "-"))).'</td>
					</tr>
				');
for($i=0; $i<$valor_bb1_p6; $i++){
	$mpdf->WriteHTML('
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  '.$array_est_preguntes[$i]["establiment"].'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb1_p6_1"]==3 ? "Alt" : ($array_est_preguntes[$i]["bb1_p6_1"]==2 ? "Mitjà" : ($array_est_preguntes[$i]["bb1_p6_1"]==1 ? "Baix" : "-"))).'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb1_p6_2"]==3 ? "Alt" : ($array_est_preguntes[$i]["bb1_p6_2"]==2 ? "Mitjà" : ($array_est_preguntes[$i]["bb1_p6_2"]==1 ? "Baix" : "-"))).'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb1_p6_3"]==3 ? "Alt" : ($array_est_preguntes[$i]["bb1_p6_3"]==2 ? "Mitjà" : ($array_est_preguntes[$i]["bb1_p6_3"]==1 ? "Baix" : "-"))).'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb1_p6_4"]==3 ? "Alt" : ($array_est_preguntes[$i]["bb1_p6_4"]==2 ? "Mitjà" : ($array_est_preguntes[$i]["bb1_p6_4"]==1 ? "Baix" : "-"))).'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb1_p6_5"]==3 ? "Alt" : ($array_est_preguntes[$i]["bb1_p6_5"]==2 ? "Mitjà" : ($array_est_preguntes[$i]["bb1_p6_5"]==1 ? "Baix" : "-"))).'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb1_p6_6"]==3 ? "Alt" : ($array_est_preguntes[$i]["bb1_p6_6"]==2 ? "Mitjà" : ($array_est_preguntes[$i]["bb1_p6_6"]==1 ? "Baix" : "-"))).'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb1_p6_7"]==3 ? "Alt" : ($array_est_preguntes[$i]["bb1_p6_7"]==2 ? "Mitjà" : ($array_est_preguntes[$i]["bb1_p6_7"]==1 ? "Baix" : "-"))).'</td>
					</tr>');
}
$mpdf->WriteHTML('</table>');
if (count($array_est_preguntes)>27){
	$mpdf->AddPage();
	
$mpdf->WriteHTML('<table style="width:100%; font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
					<tr>
						<td style="width:20%;"></td>
						<td style="width:9%;">Reserves</td>
						<td style="width:11%;">Facturació a clients</td>
						<td style="width:10%;">Inventaris</td>
						<td style="width:12%;">Comandes a proveïdors</td>
						<td style="width:10%;">Comunicats d\'incidències</td>
						<td style="width:10%;">Relacions laborals</td>
						<td style="width:10%;">Auditories internes</td>
					</tr>
				');
for($i=27; $i<count($array_est_preguntes); $i++){
	$mpdf->WriteHTML('
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  '.$array_est_preguntes[$i]["establiment"].'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb1_p6_1"]==3 ? "Alt" : ($array_est_preguntes[$i]["bb1_p6_1"]==2 ? "Mitjà" : ($array_est_preguntes[$i]["bb1_p6_1"]==1 ? "Baix" : "-"))).'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb1_p6_2"]==3 ? "Alt" : ($array_est_preguntes[$i]["bb1_p6_2"]==2 ? "Mitjà" : ($array_est_preguntes[$i]["bb1_p6_2"]==1 ? "Baix" : "-"))).'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb1_p6_3"]==3 ? "Alt" : ($array_est_preguntes[$i]["bb1_p6_3"]==2 ? "Mitjà" : ($array_est_preguntes[$i]["bb1_p6_3"]==1 ? "Baix" : "-"))).'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb1_p6_4"]==3 ? "Alt" : ($array_est_preguntes[$i]["bb1_p6_4"]==2 ? "Mitjà" : ($array_est_preguntes[$i]["bb1_p6_4"]==1 ? "Baix" : "-"))).'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb1_p6_5"]==3 ? "Alt" : ($array_est_preguntes[$i]["bb1_p6_5"]==2 ? "Mitjà" : ($array_est_preguntes[$i]["bb1_p6_5"]==1 ? "Baix" : "-"))).'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb1_p6_6"]==3 ? "Alt" : ($array_est_preguntes[$i]["bb1_p6_6"]==2 ? "Mitjà" : ($array_est_preguntes[$i]["bb1_p6_6"]==1 ? "Baix" : "-"))).'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb1_p6_7"]==3 ? "Alt" : ($array_est_preguntes[$i]["bb1_p6_7"]==2 ? "Mitjà" : ($array_est_preguntes[$i]["bb1_p6_7"]==1 ? "Baix" : "-"))).'</td
					</tr>');
}
$mpdf->WriteHTML('</table>');
}

$mpdf->AddPage();

$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:18px; color:#ffa101; font-weight: normal;">Vector V1.3 · Governança</span></div><br/>');
$mpdf->WriteHTML('<div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 7 · Estratègia corporativa </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Quin percentatge d\'objectius anuals corporatius estan vinculats, actualment, a la implementació de bones pràctiques circulars?</span></div>');
$mpdf->WriteHTML('<div style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal; padding-left:30px; margin-top:8px;">
					<span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Objectius corporatius:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span style="color:#000;">'.number_format($form["bb1_p7_1"],1,",",".").'%</span>
				</div>');


$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 8 · Fixació d’objectius circulars </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Quines característiques dels establiments guien o condicionen, en aquests moments, la implementació de bones pràctiques circulars de la teva companyia en el seu <i>portfolio</i> balear de la teva companyia? [Escala 1-5]</span></div>');
$mpdf->WriteHTML('<table style="width:50%; font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Mida</td>
						<td><span style="color:#000; margin-left: 30px;">'.$form["bb1_p8_1"].'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Categoria</td>
						<td><span style="color:#000; margin-left: 30px;">'.$form["bb1_p8_2"].'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Ubicació</td>
						<td><span style="color:#000; margin-left: 30px;">'.$form["bb1_p8_3"].'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Règim de tinença</td>
						<td><span style="color:#000; margin-left: 30px;">'.$form["bb1_p8_4"].'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Facturació</td>
						<td><span style="color:#000; margin-left: 30px;">'.$form["bb1_p8_5"].'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Consum actual de materials i recursos</td>
						<td><span style="color:#000; margin-left: 30px;">'.$form["bb1_p8_6"].'</td>
					</tr>
				</table>');


$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 9 · Implementació de processos operatius </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Quin percentatge de tasques estandarditzables, aproximadament, estan subjectes a protocols formalitzats coneguts i compartits pel personal de la teva companyia?</span></div>');
$mpdf->WriteHTML('<div style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal; padding-left:30px; margin-top:8px;">
					<span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Tasques:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span style="color:#000;">'.number_format($form["bb1_p9_1"],1,",",".").'%</span>
				</div>');


$bb1_p10_text = ($form["bb1_p10_2"] ? "La companyia no manté aquest hàbit." : $form["bb1_p10_1"]. ($form["bb1_p10_1"]=="1" ? " mes" : ($form["bb1_p10_1"]=="-" ? "" : " mesos")));
$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 10 · Pràctiques de monitorització i <i>reporting</i> </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Amb quina periodicitat la teva companyia genera informació útil per a seguir el seu progrés circular?</span></div>');
$mpdf->WriteHTML('<div style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal; padding-left:30px; margin-top:8px;">
					<span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Periodicitat:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span style="color:#000;">'.$bb1_p10_text.'</span>
				</div>');

/**** Formulari · BB2 **/
$mpdf->AddPage();
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:18px; color:#ffa101; font-weight: normal;">BB2 · Processos interns</span></div><hr style="color:#ffa101"/>');

$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:18px; color:#ffa101; font-weight: normal;">Vector V2.1 · Dotació d\'actius</span></div><br/>');
$mpdf->WriteHTML('<div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 1 · Durabilitat d\'edificis i instal·lacions </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Quines mesures a favor de la protecció d\'edificis i equipaments estan disponibles als establiments i instal·lacions que la teva companyia disposa a les Balears?</span></div>');

$mpdf->WriteHTML('<table style="width:100%; font-size:13px; color:#444; text-align:justify; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">');

for($i=0; $i<count($array_est_preguntes); $i++){
	$bb2_p1_text1 = "";
	$bb2_p1_text2 = "";
	if ($array_est_preguntes[$i]["bb2_p1_1"] || $array_est_preguntes[$i]["bb2_p1_2"]){
		$bb2_p1_text1= '<span style="color:#ffa101;">Contra danys en les parts vulnerables: </span>';
		if ($array_est_preguntes[$i]["bb2_p1_1"]) {
			$bb2_p1_text1.="Pilons, barreres o vorades en zones transitades per vehicles, ";
		}
		if ($array_est_preguntes[$i]["bb2_p1_2"]) {
			$bb2_p1_text1.="Protecció enfront d'impactes de maletes i carretons a les portes. ";
		}
		$bb2_p1_text1 =substr($bb2_p1_text1,0,-2) . ".";
	}
	if ($array_est_preguntes[$i]["bb2_p1_3"] || $array_est_preguntes[$i]["bb2_p1_4"] || $array_est_preguntes[$i]["bb2_p1_5"] || $array_est_preguntes[$i]["bb2_p1_6"] || $array_est_preguntes[$i]["bb2_p1_7"]){
		$bb2_p1_text2= (strlen($bb2_p1_text1)>0 ? "<br/>" : "") . '<span style="color:#ffa101;">Contra la degradació dels materials per factors ambientals: </span>';
		if ($array_est_preguntes[$i]["bb2_p1_3"]) {
			$bb2_p1_text2.="Radiació solar, ";
		}
		if ($array_est_preguntes[$i]["bb2_p1_4"]) {
			$bb2_p1_text2.="Canvi de temperatura, ";
		}
		if ($array_est_preguntes[$i]["bb2_p1_5"]) {
			$bb2_p1_text2.="Vent, ";
		}
		if ($array_est_preguntes[$i]["bb2_p1_6"]) {
			$bb2_p1_text2.="Humitat, ";
		}
		if ($array_est_preguntes[$i]["bb2_p1_5"]) {
			$bb2_p1_text2.="Corrosió o cristalització de sal, ";
		}
		$bb2_p1_text2 =substr($bb2_p1_text2,0,-2) . ".";
	}
	if ($array_est_preguntes[$i]["bb2_p1_8"]) {
		$bb2_p1_text2 = "";
		$bb2_p1_text1 = "No disposa de cap de les mesures citades.";
	}
	$mpdf->WriteHTML('
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  '.$array_est_preguntes[$i]["establiment"].'</td>
						<td style="color:#000;">'. $bb2_p1_text1 . $bb2_p1_text2 .'</td>
					</tr>');
}
$mpdf->WriteHTML('</table>');


$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 2 · Tractament dels residus d\'obres i demolicions </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Quin percentatge de residus de construccions i demolicions s\'han dirigit a plantes de reciclatge durant l\'últim exercici?</span></div>');
$mpdf->WriteHTML('<div style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal; padding-left:30px; margin-top:8px;">
					<span style="color:#ffa101; margin-left: 30px;">&#8226;</span> Reciclatge de residus d\'obra i demolicions:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span style="color:#000;">'.number_format($form["bb2_p2_1"],1,",",".").'%</span>
				</div>');


$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 3 · Eficiència energètica dels edificis </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Quina és la certificació d\'eficiència energètica dels establiments i instal·lacions de la teva companyia?</span></div>');

$mpdf->WriteHTML('<table style=" font-size:13px; color:#444; text-align:left; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">');

for($i=0; $i<count($array_est_preguntes); $i++){
	$bb2_p3_text = (($array_est_preguntes[$i]["bb2_p3_2022"]>=7 ? "A" :
										 ($array_est_preguntes[$i]["bb2_p3_2022"]==6 ? "B" :
										 ($array_est_preguntes[$i]["bb2_p3_2022"]==5 ? "C" :
										  ($array_est_preguntes[$i]["bb2_p3_2022"]==4 ? "D" : 
										  ($array_est_preguntes[$i]["bb2_p3_2022"]==3 ? "E" :
										  ($array_est_preguntes[$i]["bb2_p3_2022"]==2 ? "F" : 
										   ($array_est_preguntes[$i]["bb2_p3_2022"]==1 ? "G" : "NS/NC"))))))));
	$mpdf->WriteHTML('
					<tr>
						<td style="text-align:left; padding-right:30px;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  '.$array_est_preguntes[$i]["establiment"].'</td>
						<td style="color:#000;">'. $bb2_p3_text .'</td>
					</tr>');
}
$mpdf->WriteHTML('</table>');

$mpdf->AddPage();

$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:18px; color:#ffa101; font-weight: normal;">Vector V2.2 · Aprovisionaments</span></div><br/>');


$mpdf->WriteHTML('<div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 4 · Productes de proximitat </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Quin percentatge de productes alimentaris adquirits per lacompanyia són de \'quilòmetre zero\'?</span></div>');
$mpdf->WriteHTML('<div style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal; padding-left:30px; margin-top:8px;">
					<span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Productes quilòmetre zero :&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span style="color:#000;">'.number_format($form["bb2_p4_1"],1,",",".").'%</span>
				</div>');


$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 5 · Envasos i embalatges </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Com es distribuieixen els productes de la cistella de compres de la teva companyia segons el format d\'aquisició i envasament?</span></div>');
$mpdf->WriteHTML('<table style="width:40%; font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Granel</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb2_p5_1"],1,",",".").'%</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Monodosis</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb2_p5_2"],1,",",".").'%</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Envasos reutilitzables</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb2_p5_3"],1,",",".").'%</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Envasos d\'un sol ús</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb2_p5_4"],1,",",".").'%</td>
					</tr>
				</table>');


$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 6 · Aigua </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Com es distribueix, aproximadament, el volum d\'aigua consumida per tipus de font en els establiments i instal·lacions de la teva companyia?</span></div>');
$mpdf->WriteHTML('<table style=" font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
						<tr>
							<td></td>
							<td width="140">Autocaptació</td>
							<td width="140">Depuració</td>
							<td width="150">Subministrament de tercers</td>
						</tr>');
$valor_bb2_p6 = count($array_est_preguntes);
if ($valor_bb2_p6>=26) $valor_bb2_p6=26;
for($i=0; $i<$valor_bb2_p6; $i++){
	$mpdf->WriteHTML('
					<tr>
						<td style="text-align:left; padding-right:30px;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  '.$array_est_preguntes[$i]["establiment"].'</td>
						<td style="color:000;">'.number_format($array_est_preguntes[$i]["bb2_p6_1"],1,",",".").'%</td>
						<td style="color:000;">'.number_format($array_est_preguntes[$i]["bb2_p6_2"],1,",",".").'%</td>
						<td style="color:000;">'.number_format($array_est_preguntes[$i]["bb2_p6_3"],1,",",".").'%</td>
					</tr>');
}
$mpdf->WriteHTML('</table>');
if (count($array_est_preguntes)>26){
	$mpdf->AddPage();
	$mpdf->WriteHTML('<table style=" font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
						<tr>
							<td></td>
							<td width="140">Autocaptació</td>
							<td width="140">Depuració</td>
							<td width="150">Subministrament de tercers</td>
						</tr>');
	for($i=27; $i<count($array_est_preguntes); $i++){
		$mpdf->WriteHTML('
					<tr>
						<td style="text-align:left; padding-right:30px;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  '.$array_est_preguntes[$i]["establiment"].'</td>
						<td style="color:000;">'.number_format($array_est_preguntes[$i]["bb2_p6_1"],1,",",".").'%</td>
						<td style="color:000;">'.number_format($array_est_preguntes[$i]["bb2_p6_2"],1,",",".").'%</td>
						<td style="color:000;">'.number_format($array_est_preguntes[$i]["bb2_p6_3"],1,",",".").'%</td>
					</tr>');
	}
	$mpdf->WriteHTML('</table>');
}


$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 7 · Energia </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Com es distribueix, aproximadament, el volum total d\'energia consumida per tipus de font en els establiments i instal·lacions de la teva companyia?</span></div>');
$mpdf->WriteHTML('<table style=" font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
						<tr>
							<td></td>
							<td width="150">Autogeneració <br/>de fonts renovables</td>
							<td width="150">Subministrament <br/>de tercers</td>
						</tr>');
$valor_bb2_p6 = count($array_est_preguntes);
if ($valor_bb2_p6>=26) $valor_bb2_p6=26;
for($i=0; $i<$valor_bb2_p6; $i++){
	$mpdf->WriteHTML('
					<tr>
						<td style="text-align:left; padding-right:30px;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  '.$array_est_preguntes[$i]["establiment"].'</td>
						<td style="color:000;">'.number_format($array_est_preguntes[$i]["bb2_p12_1_2022"],1,",",".").'%</td>
						<td style="color:000;">'.number_format($array_est_preguntes[$i]["bb2_p12_2_2022"],1,",",".").'%</td>
					</tr>');
}
$mpdf->WriteHTML('</table>');
if (count($array_est_preguntes)>26){
	$mpdf->AddPage();
	$mpdf->WriteHTML('<table style=" font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
						<tr>
							<td></td>
							<td width="150">Autogeneració <br/>de fonts renovables</td>
							<td width="150">Subministrament <br/>de tercers</td>
						</tr>');
	for($i=27; $i<count($array_est_preguntes); $i++){
		$mpdf->WriteHTML('
					<tr>
						<td style="text-align:left; padding-right:30px;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  '.$array_est_preguntes[$i]["establiment"].'</td>
						<td style="color:000;">'.number_format($array_est_preguntes[$i]["bb2_p12_1_2022"],1,",",".").'%</td>
						<td style="color:000;">'.number_format($array_est_preguntes[$i]["bb2_p12_2_2022"],1,",",".").'%</td>
					</tr>');
	}
	$mpdf->WriteHTML('</table>');
}

$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 8 · Mobiliari, components electrònics i altres equips </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">En el moment d\'adquirir i/o renovar mobiliari i equips, quina importància atorga la teva companyia als factors que es detallen a continuació?</span></div>');
$mpdf->WriteHTML('<table style="width:60%;  font-size:13px; color:#444; text-align:left; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
					<tr>
						<td style="text-align:left; margin-right:30px;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Cost de la reposició</td>
						<td><span style="color:#000; margin-left: 30px;">'.($form["bb2_p7_1"]==3 ? "Alta" : ($form["bb2_p7_1"]==2 ? "Mitjana" : "Baixa")) .'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Vigència de la garantia</td>
						<td><span style="color:#000; margin-left: 30px;">'.($form["bb2_p7_2"]==3 ? "Alta" : ($form["bb2_p7_2"]==2 ? "Mitjana" : "Baixa")) .'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Cost de manteniment</td>
						<td><span style="color:#000; margin-left: 30px;">'.($form["bb2_p7_3"]==3 ? "Alta" : ($form["bb2_p7_3"]==2 ? "Mitjana" : "Baixa")) .'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Condicions del servei postvenda</td>
						<td><span style="color:#000; margin-left: 30px;">'.($form["bb2_p7_4"]==3 ? "Alta" : ($form["bb2_p7_4"]==2 ? "Mitjana" : "Baixa")) .'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Universalitat dels seus components</td>
						<td><span style="color:#000; margin-left: 30px;">'.($form["bb2_p7_5"]==3 ? "Alta" : ($form["bb2_p7_5"]==2 ? "Mitjana" : "Baixa")) .'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Possibilitat de (des)muntatge</td>
						<td><span style="color:#000; margin-left: 30px;">'.($form["bb2_p7_6"]==3 ? "Alta" : ($form["bb2_p7_6"]==2 ? "Mitjana" : "Baixa")) .'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Reparacions efectuades a l\'equip anterior</td>
						<td><span style="color:#000; margin-left: 30px;">'.($form["bb2_p7_7"]==3 ? "Alta" : ($form["bb2_p7_7"]==2 ? "Mitjana" : "Baixa")) .'</td>
					</tr>
				</table>');

$mpdf->AddPage();
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:18px; color:#ffa101; font-weight: normal;">Vector V2.3 · Prestació de serveis</span></div><br/>');


$mpdf->WriteHTML('<div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 9 · Ús eficient de l\'aigua i l\'energia </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Quin percentatge d\'establiments de la teva companyia disposen a les habitacions de dispositius que ajusten automàticament les qüestions que es detallen a continuació?</span></div>');
$mpdf->WriteHTML('<table style="width:70%; font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Temperatura</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb2_p8_1"],1,",",".").'%</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Intensitat d\'il·luminació</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb2_p8_2"],1,",",".").'%</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Cabal d\'aigua de dutxes i lavabos</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb2_p8_3"],1,",",".").'%</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Altres qüestions relacionades amb l\'estalvi d\'aigua i energia</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb2_p8_4"],1,",",".").'%</td>
					</tr>
				</table>');


$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 10 · Destí dels excedents alimentaris </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Amb quina freqüència la teva companyia aposta per les següents vies d\'aprofitament dels excedents alimentaris generats en els seus establiments i instal·lacions?</span></div>');
$mpdf->WriteHTML('<table style="width:50%; font-size:13px; color:#444; text-align:left; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span> Elaboració de compost</td>
						<td><span style="color:#000; margin-left: 30px;">'.($form["bb2_p9_1"]==3 ? "Alta" : ($form["bb2_p9_1"]==2 ? "Mitjana" : "Baixa")).'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Preparació posterior de menjars</td>
						<td><span style="color:#000; margin-left: 30px;">'.($form["bb2_p9_2"]==3 ? "Alta" : ($form["bb2_p9_2"]==2 ? "Mitjana" : "Baixa")).'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Donació a tercers</td>
						<td><span style="color:#000; margin-left: 30px;">'.($form["bb2_p9_3"]==3 ? "Alta" : ($form["bb2_p9_3"]==2 ? "Mitjana" : "Baixa")).'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Generació de residus</td>
						<td><span style="color:#000; margin-left: 30px;">'.($form["bb2_p9_4"]==3 ? "Alta" : ($form["bb2_p9_4"]==2 ? "Mitjana" : "Baixa")).'</td>
					</tr>
				</table>');


$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 11 · Tractament dels residus </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Quin és el volum de residus que es recullen anualment de manera selectiva en els establiments i instal·lacions de la teva companyia?</span></div>');

$mpdf->WriteHTML('<table style="width:100%; font-size:13px; color:#444; text-align:right; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
					<tr>
						<td></td>
						<td style="text-align:center; width:90px;">Paper-cartó</td>
						<td style="text-align:center; width:90px;">Vidre</td>
						<td style="text-align:center; width:90px;">Plàstic-Envasos</td>
						<td style="text-align:center; width:90px;">Orgànic</td>
						<td style="text-align:center; width:90px;">Poda-Jardí</td>
					</tr>');
$valor_bb2_p10 = count($array_est_preguntes);
if ($valor_bb2_p10>=20) $valor_bb2_p10=20;
for($i=0; $i<$valor_bb2_p10; $i++){
	$mpdf->WriteHTML('
					<tr>
						<td style="text-align:left; padding-right:30px;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  '.$array_est_preguntes[$i]["establiment"].'</td>
						<td style="color:000;">'.number_format($array_est_preguntes[$i]["bb2_p10_1"],2,",",".").' kg</td>
						<td style="color:000;">'.number_format($array_est_preguntes[$i]["bb2_p10_2"],2,",",".").' kg</td>
						<td style="color:000;">'.number_format($array_est_preguntes[$i]["bb2_p10_3"],2,",",".").' kg</td>
						<td style="color:000;">'.number_format($array_est_preguntes[$i]["bb2_p10_4"],2,",",".").' kg</td>
						<td style="color:000;">'.number_format($array_est_preguntes[$i]["bb2_p10_5"],2,",",".").' kg</td>
					</tr');
}
$mpdf->WriteHTML('</table>');
if (count($array_est_preguntes)>20){
	$mpdf->AddPage();
	$mpdf->WriteHTML('<table style="width:100%; font-size:13px; color:#444; text-align:right; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
						<tr>
							<td></td>
							<td style="text-align:center; width:90px;">Paper-cartó</td>
							<td style="text-align:center; width:90px;">Vidre</td>
							<td style="text-align:center; width:90px;">Plàstic-Envasos</td>
							<td style="text-align:center; width:90px;">Orgànic</td>
							<td style="text-align:center; width:90px;">Poda-Jardí</td>
						</tr>');
	for($i=21; $i<count($array_est_preguntes); $i++){
		$mpdf->WriteHTML('
					<tr>
						<td style="text-align:left; padding-right:20px;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  '.$array_est_preguntes[$i]["establiment"].'</td>
						<td style="color:000;">'.number_format($array_est_preguntes[$i]["bb2_p10_1"],2,",",".").' kg</td>
						<td style="color:000;">'.number_format($array_est_preguntes[$i]["bb2_p10_2"],2,",",".").' kg</td>
						<td style="color:000;">'.number_format($array_est_preguntes[$i]["bb2_p10_3"],2,",",".").' kg</td>
						<td style="color:000;">'.number_format($array_est_preguntes[$i]["bb2_p10_4"],2,",",".").' kg</td>
						<td style="color:000;">'.number_format($array_est_preguntes[$i]["bb2_p10_5"],2,",",".").' kg</td>
					</tr>');
	}
	$mpdf->WriteHTML('</table>');
}

$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 12 · Reposició de productes fungibles (tèxtil, cosmètica i higiene) </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Quin és el volum mitjà de roba de llit i tovalloles a la bugaderia per pernoctació?</span></div>');

$mpdf->WriteHTML('<table style=" font-size:13px; color:#444; text-align:left; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">');

for($i=0; $i<count($array_est_preguntes); $i++){
	$mpdf->WriteHTML('
					<tr>
						<td style="text-align:left; padding-right:30px;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  '.$array_est_preguntes[$i]["establiment"].'</td>
						<td style="color:#000;">'. number_format($array_est_preguntes[$i]["bb2_p11_1"],2,",",".") .' kg/pernoctació</td>
					</tr>');
}
$mpdf->WriteHTML('</table>');

/**** Formulari · BB3 **/
$mpdf->AddPage();
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:18px; color:#ffa101; font-weight: normal;">BB3 · Principals <i>stakeholders</i></span></div><hr style="color:#ffa101"/>');

$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:18px; color:#ffa101; font-weight: normal;">Vector V3.1 · Treballadors</span></div><br/>');
$mpdf->WriteHTML('<div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 1 · Comunicació amb la plantilla </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Quantes activitats de comunicació realitza anualment la teva companyia per compartir els objectius, prioritats i protocols circulars amb els seus treballadors?</span></div>');
$mpdf->WriteHTML('<table style="width:35%; font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span> Ponències</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb3_p1_1"],0,",",".").'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span> Enquestes</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb3_p1_2"],0,",",".").'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span> Jocs i eines</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb3_p1_3"],0,",",".").'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span> Newsletters internes</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb3_p1_4"],0,",",".").'</td>
					</tr>
				</table>');


$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 2 · Formació continua </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Quin percentatge de treballadors reben anualment algun tipus de formació específica en circularitat?</span></div>');
$mpdf->WriteHTML('<table style="width:100%; font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
					<tr>
						<td style="width:40%;"></td>
						<td style="width:15%;">Serveis centrals</td>
						<td style="width:15%;">Direcció</td>
						<td style="width:15%;">Caps de departament</td>
						<td style="width:15%;">Personal operatiu</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Total</td>
						<td style="color:#000;">'.number_format($form["bb3_p2_1"],1,",",".").'%</td>
						<td style="color:#000;">'.number_format($form["bb3_p2_2"],1,",",".").'%</td>
						<td style="color:#000;">'.number_format($form["bb3_p2_3"],1,",",".").'%</td>
						<td style="color:#000;">'.number_format($form["bb3_p2_4"],1,",",".").'%</td>
					</tr>
				');
$valor_bb3_p2 = count($array_est_preguntes);
if ($valor_bb3_p2>=27) $valor_bb3_p2=27;
for($i=0; $i<$valor_bb3_p2; $i++){
	$mpdf->WriteHTML('
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  '.$array_est_preguntes[$i]["establiment"].'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb3_p2_1"]=="" ? '' : number_format($array_est_preguntes[$i]["bb3_p2_1"],1,",",".").'%').'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb3_p2_2"]=="" ? '-' : number_format($array_est_preguntes[$i]["bb3_p2_2"],1,",",".").'%').'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb3_p2_3"]=="" ? '-' : number_format($array_est_preguntes[$i]["bb3_p2_3"],1,",",".").'%').'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb3_p2_4"]=="" ? '-' : number_format($array_est_preguntes[$i]["bb3_p2_3"],1,",",".").'%').'</td>
					</tr>');
}
$mpdf->WriteHTML('</table>');

if (count($array_est_preguntes)>27) {
	$mpdf->AddPage();
	$mpdf->WriteHTML('<table style="width:100%; font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
					<tr>
						<td style="width:40%;"></td>
						<td style="width:15%;">Serveis centrals</td>
						<td style="width:15%;">Direcció</td>
						<td style="width:15%;">Caps de departament</td>
						<td style="width:15%;">Personal operatiu</td>
					</tr>');
	for($i=28; $i<count($array_est_preguntes); $i++){
		$mpdf->WriteHTML('
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  '.$array_est_preguntes[$i]["establiment"].'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb3_p2_1"]=="" ? '-' : number_format($array_est_preguntes[$i]["bb3_p2_1"],1,",",".").'%').'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb3_p2_2"]=="" ? '-' : number_format($array_est_preguntes[$i]["bb3_p2_2"],1,",",".").'%').'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb3_p2_3"]=="" ? '-' : number_format($array_est_preguntes[$i]["bb3_p2_3"],1,",",".").'%').'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb3_p2_4"]=="" ? '-' : number_format($array_est_preguntes[$i]["bb3_p2_3"],1,",",".").'%').'</td>
					</tr>');
	}
	$mpdf->WriteHTML('</table>');
}


$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 3 · Participació real i efectiva de la plantilla </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Quins mecanismes disposa la teva companyia per fomentar una participació real i efectiva de la plantilla en el compliment dels objectius circulars?</span></div>');
$bb3_p3_text = '';
if ($form["bb3_p3_1"]==1) $bb3_p3_text = "Definició d'objectius concrets per unitat o establiment, ";
if ($form["bb3_p3_2"]==1) $bb3_p3_text .= "Mecanismes de seguiment d'objectius, ";
if ($form["bb3_p3_3"]==1) $bb3_p3_text .= "Sistemes d'incentius vinculats al compliment dels objectius, ";
if ($form["bb3_p3_4"]==1) $bb3_p3_text = "La companyia no disposa d'aquest tipus de mecanismes. ";

$bb3_p3_text = substr($bb3_p3_text,0,-2) . '.';
$mpdf->WriteHTML('<div style="font-familiy:Raleway; font-size:13px; color:#000; font-weight: normal; padding-left:30px; text-align: justify; margin-top:8px;">
					<span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  '.$bb3_p3_text.'
				</div>');

$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 4 · Valoració d’objectius i resultats amb la plantilla </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Quantes reunions o sessions de <i>team-building</i> realitza anualment la teva companyia per valorar objectius i resultats de circularitat amb els seus treballadors?</span></div>');
$mpdf->WriteHTML('<table style=" font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
					<tr>
						<td style="text-align:left; width:300px;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span> En les àrees de serveis centrals implicades</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb3_p4_1"],0,",",".").'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  En els diferents establiments</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb3_p4_2"],0,",",".").'</td>
					</tr>
				</table>');


$mpdf->AddPage();
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:18px; color:#ffa101; font-weight: normal;">Vector V3.2 · Proveïdors</span></div><br/>');
$mpdf->WriteHTML('<div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 5 · Selecció de proveïdors </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Quin percentatge de la cartera de proveïdors de la teva companyia operen sota un codi de conducta que inclou aspectes rellevants de circularitat?</span></div>');
$mpdf->WriteHTML('<div style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal; padding-left:30px; margin-top:8px;">
					<span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Proveïdors:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span style="color:#000;">'.number_format($form["bb3_p5_1"],1,",",".").'%</span>
				</div>');



$bb3_p6_text = ($form["bb3_p6_1"]==4 ? "Més de 10 a l'any." : ($form["bb3_p6_1"]==3 ? "Entre 5 i 10 a l'any." : ($form["bb3_p6_1"]==2 ? "Menys de 5 a l'any" : "No s'organitzen aquest tipus de sessions.")));
$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 6 · Iniciatives d’aprenentatge conjunt </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Quantes sessions s\'organitzen anualment amb proveïdors per explorar noves solucions afins als objectius de la teva companyia?</span></div>');
$mpdf->WriteHTML('<div style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal; padding-left:30px; margin-top:8px;">
					<span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  <span style="color:#000;">'.$bb3_p6_text.'</span>
				</div>');


$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 7 · Influència sobre la cartera de proveïdors </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Quantes propostes ha cursat la teva companyia als seus proveïdors per introduir modificacions i millores a favor de la implementació de bones pràctiques circulars?</span></div>');
$mpdf->WriteHTML('<table style="width:45%; font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Sobre els productes i serveis</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb3_p7_1"],0,",",".").'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Sobre la distribució i lliurament</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb3_p7_2"],0,",",".").'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Sobre el servei postvenda</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb3_p7_3"],0,",",".").'</td>
					</tr>
				</table>');


$mpdf->AddPage();
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:18px; color:#ffa101; font-weight: normal;">Vector V3.3 · Clients</span></div><br/>');


$mpdf->WriteHTML('<div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 8 · Comunicació amb els clients </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Quants de suports diferents té actius la teva companyia a disposició dels clients per informar-los sobre els objectius i prioritats de circularitat?</span></div>');
$mpdf->WriteHTML('<table style="width:45%; font-size:13px; color:#444; text-align:left; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Fulletons i cartells</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb3_p8_1"],0,",",".").'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span> Revistes internes</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb3_p8_2"],0,",",".").'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Recursos audiovisuals</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb3_p8_3"],0,",",".").'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Plataformes d\'informació i reserves</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb3_p8_4"],0,",",".").'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Xarxes socials</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb3_p8_5"],0,",",".").'</td>
					</tr>
				</table>');


$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 9 · Instruccions d’ús i consum de materials i recursos per a clients </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Quantes guies i recomanacions d\'ús té actives la teva companyia a disposició dels clients per implicar-los en la consecució dels objectius circulars?</span></div>');
$mpdf->WriteHTML('<table style="width:100%; font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
					<tr>
						<td></td>
						<td>Estalvi d\'energia en sistemes d\'il·luminació</td>
						<td>Estalvi d\'energia en sistemes de climatització</td>
						<td>Estalvi d\'aigua en lavabos i banys</td>
						<td>Recanvi de tovalloles i roba de llit</td>
						<td>Consum de parament de casa i coberteria</td>
						<td>Servei de bufets</td>
						<td> Separació de residus i reciclatge</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Total</td>
						<td style="color:#000;">'.number_format($form["bb3_p9_1"],0,",",".").'</td>
						<td style="color:#000;">'.number_format($form["bb3_p9_2"],0,",",".").'</td>
						<td style="color:#000;">'.number_format($form["bb3_p9_3"],0,",",".").'</td>
						<td style="color:#000;">'.number_format($form["bb3_p9_4"],0,",",".").'</td>
						<td style="color:#000;">'.number_format($form["bb3_p9_5"],0,",",".").'</td>
						<td style="color:#000;">'.number_format($form["bb3_p9_6"],0,",",".").'</td>
						<td style="color:#000;">'.number_format($form["bb3_p9_7"],0,",",".").'</td>
					</tr>
				');
$valor_bb3_p9 = count($array_est_preguntes);
if ($valor_bb3_p9>=15) $valor_bb3_p9=15;
for($i=0; $i<$valor_bb3_p9; $i++){
	$mpdf->WriteHTML('
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  '.$array_est_preguntes[$i]["establiment"].'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb3_p9_1"]=="" ? '-' : number_format($array_est_preguntes[$i]["bb3_p9_1"],0,",",".")).'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb3_p9_2"]=="" ? '-' : number_format($array_est_preguntes[$i]["bb3_p9_2"],0,",",".")).'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb3_p9_3"]=="" ? '-' : number_format($array_est_preguntes[$i]["bb3_p9_3"],0,",",".")).'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb3_p9_4"]=="" ? '-' : number_format($array_est_preguntes[$i]["bb3_p9_4"],0,",",".")).'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb3_p9_5"]=="" ? '-' : number_format($array_est_preguntes[$i]["bb3_p9_5"],0,",",".")).'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb3_p9_6"]=="" ? '-' : number_format($array_est_preguntes[$i]["bb3_p9_6"],0,",",".")).'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb3_p9_7"]=="" ? '-' : number_format($array_est_preguntes[$i]["bb3_p9_7"],0,",",".")).'</td>
					</tr>');
}
$mpdf->WriteHTML('</table>');

if (count($array_est_preguntes)>15) {
	$mpdf->AddPage();
	$mpdf->WriteHTML('<table style="width:100%; font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
					<tr>
						<<tr>
						<td></td>
						<td>Estalvi d\'energia en sistemes d\'il·luminació</td>
						<td>Estalvi d\'energia en sistemes de climatització</td>
						<td>Estalvi d\'aigua en lavabos i banys</td>
						<td>Recanvi de tovalloles i roba de llit</td>
						<td>Consum de parament de casa i coberteria</td>
						<td>Servei de bufets</td>
						<td>Separació de residus i reciclatge</td>
					</tr>
					</tr>');
	for($i=15; $i<count($array_est_preguntes); $i++){
		$mpdf->WriteHTML('
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  '.$array_est_preguntes[$i]["establiment"].'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb3_p9_1"]=="" ? '-' : number_format($array_est_preguntes[$i]["bb3_p9_1"],0,",",".")).'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb3_p9_2"]=="" ? '-' : number_format($array_est_preguntes[$i]["bb3_p9_2"],0,",",".")).'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb3_p9_3"]=="" ? '-' : number_format($array_est_preguntes[$i]["bb3_p9_3"],0,",",".")).'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb3_p9_4"]=="" ? '-' : number_format($array_est_preguntes[$i]["bb3_p9_4"],0,",",".")).'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb3_p9_5"]=="" ? '-' : number_format($array_est_preguntes[$i]["bb3_p9_5"],0,",",".")).'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb3_p9_6"]=="" ? '-' : number_format($array_est_preguntes[$i]["bb3_p9_6"],0,",",".")).'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb3_p9_7"]=="" ? '-' : number_format($array_est_preguntes[$i]["bb3_p9_7"],0,",",".")).'</td>
					</tr>');
	}
	$mpdf->WriteHTML('</table>');
}

$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 10 · Esquema de recompenses i incentius </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Quins mecanismes disposa la teva companyia per a fomentar una participació real i efectiva dels clients en el compliment dels seus objectius circulars?</span></div>');
$bb3_p10_text = '';
if ($form["bb3_p10_1"]==1) $bb3_p10_text = "Obsequis, ";
if ($form["bb3_p10_2"]==1) $bb3_p10_text .= "Accés a serveis i instal·lacions no contractades prèviament, ";
if ($form["bb3_p10_3"]==1) $bb3_p10_text .= "Bonificacions en pròximes estades, ";
if ($form["bb3_p10_4"]==1) $bb3_p10_text = "La companyia no disposa d'aquest tipus de mecanismes. ";


$bb3_p10_text = substr($bb3_p10_text,0,-2) . '.';
$mpdf->WriteHTML('<div style="font-familiy:Raleway; font-size:13px; color:#000; font-weight: normal; padding-left:30px; text-align: justify; margin-top:8px;">
					<span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  '.$bb3_p10_text.'
				</div>');


$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 11 · Incorporació del <i>feedback</i> de clients </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Quin és, aproximadament, el nombre de suggeriments o propostes de millora de clients que la teva companyia recull anualment en els seus establiments relacionats amb la implementació de bones pràctiques circulars?</span></div>');
$mpdf->WriteHTML('<div style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal; padding-left:30px; margin-top:8px;">
					<span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Suggeriments i propostes:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span style="color:#000;">'.number_format($form["bb3_p11_1"],0,",",".").'</span>
				</div>');

$mpdf->SetHeader('');
$mpdf->AddPage('P','','','','','0','0','0','0','0','0');
$mpdf->SetFooter('');
$cap = ' <html><head><style>
    body {font-family: dejavusanscondensed; font-size:13px;}
    </style></head>';
$mpdf->WriteHTML('
				<br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/>
				<div style="text-align:center;"><img src="img/logo_FIB.jpg" width="250"/></div><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/>
				<span style="color:#ccc; font-size:8px;">__________________________________________________________________________________________________________________________________________________________________________________________________</span>
				<div style="text-align:left; padding-left:50px;">
					<br/>
					<span style="font-size:15px; color:#000;">Contacte: <br/>
					<span style="font-size:15px; color:#444;">Tel: 971 439774</span><br/>
					<span style="font-size:15px; color:#444;">Correu electrònic:</span> <span style="color:#ffa101">info@impulsabalears.org</span><br/>
				</div><br/>
				<div style="background-color:#ffa101; width:100%; height:20px; margin-top:28px;"></div>');

$mpdf->Output('Resultats_iCIRCHOT.pdf', 'D');  
//$mpdf->Output();   
exit;
	
?>


