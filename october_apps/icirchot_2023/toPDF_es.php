<?php
//include_once('../../config_impulsa/config_recursos.php');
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
					<span style="color:#ffa101;">Fecha del informe: </span>'.date("d") . "-" . date("m")."-".date("Y").'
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

$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:25px; color:#444; font-weight: normal;">Mi progreso circular</span></div>');
$mpdf->WriteHTML('<div><p style=" font-size:13px; color:#444; text-align:justify">El índice de progreso circular permite seguir la <em>performance</em> circular de tu compañía y posicionarla respecto del comportamiento medio de las compañías de referencia del tejido balear (o <i>benchmark</i> de i|CIRCHOT).
</span><br/></div>');
$mpdf->WriteHTML('
				<table style="width:100%; font-size:13px; color:#444; text-align:center; padding:20px; ">
					<tr>
						<td colspan="4" style="background-color:#ffa101; color:#fff; text-align:center; padding:8px;">ÍNDICE DE PROGRESO CIRCULAR</td>
					</tr>
					<tr>
						<td style="width:35%;"></td>
						<td style="width:20%; text-align:center;"><span style="color:#ffa101;">Puntuación</span><br/>[0-100 puntos]</td>
						<td style="width:20%; text-align:center;"><span style="color:#ffa101;">Performance</span><br/>[+/- media]</td>
						<td style="width:25%; text-align:center;"><span style="color:#ffa101;">Distancia de la frontera</span><br/>[Compañía líder]</td>
					</tr>
					<tr>
						<td style="color:#ffa101; text-align:left;">TOTAL</td>
						<td style="text-align:right; padding-right:55px;">'. number_format($dades_gen["iCIRCHOT"],1,",",".") .'</td>
						<td style="font-size:18px;">'.($dades_gen["iCIRCHOT"]>$info_base["iCIRCHOT"] ? "<span style='color:#ffa101;'>+</span>" : ($dades_gen["iCIRCHOT"]==$info_base["iCIRCHOT"] ? "=" : "-")).'</td>
						<td style="text-align:right; padding-right:55px;">'.((($dades_gen["iCIRCHOT"]-$dades_millor_est["min_icirchot"])/($dades_millor_est["max_icirchot"]-$dades_millor_est["min_icirchot"]))*100>100 ? "100,0" : ((($dades_gen["iCIRCHOT"]-$dades_millor_est["min_icirchot"])/($dades_millor_est["max_icirchot"]-$dades_millor_est["min_icirchot"]))*100 < 0 ? "0,0" : number_format((($dades_gen["iCIRCHOT"]-$dades_millor_est["min_icirchot"])/($dades_millor_est["max_icirchot"]-$dades_millor_est["min_icirchot"]))*100,1,",","."))) . "%".'</td>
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
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 5px; font-size:15px;">•</span>&nbsp;&nbsp;&nbsp;V1.1 · Inversión</td>
						<td style="text-align:right; padding-right:55px;">'. number_format($dades_gen["V11"],1,",",".") .'</td>
						<td style="font-size:18px;">'.($dades_gen["V11"]>=$info_base["V11"] ? "<span style='color:#ffa101;'>+</span>" : "-").'</td>
						<td style="text-align:right; padding-right:55px;">'.$df_V11 . "%".'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 5px; font-size:15px;">•</span>&nbsp;&nbsp;&nbsp;V1.2 · Innovación</td>
						<td style="text-align:right; padding-right:55px;">'. number_format($dades_gen["V12"],1,",",".") .'</td>
						<td style="font-size:18px;">'.($dades_gen["V12"]>=$info_base["V12"] ? "<span style='color:#ffa101;'>+</span>" : "-").'</td>
						<td style="text-align:right; padding-right:55px;">'.$df_V12. "%".'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 5px; font-size:15px;">•</span>&nbsp;&nbsp;&nbsp;V1.3 · Gobernanza</td>
						<td style="text-align:right; padding-right:55px;">'. number_format($dades_gen["V13"],1,",",".") .'</td>
						<td style="font-size:18px;">'.($dades_gen["V13"]>=$info_base["V13"] ? "<span style='color:#ffa101;'>+</span>" : "-").'</td>
						<td style="text-align:right; padding-right:55px;">'.$df_V13 . "%".'</td>
					</tr>
					<tr>
						<td colspan="4" style="font-size:8px; color:#999;">
						________________________________________________________________________________________________________________________________________________________________________
					</tr>
					<tr>
						<td style="color:#ffa101; text-align:left;">BB2 · PROCESOS INTERNOS</td>
						<td style="text-align:right; padding-right:55px;">'. number_format($dades_gen["BB2"],1,",",".") .'</td>
						<td style="font-size:18px;">'.($dades_gen["BB2"]>=$info_base["BB2"] ? "<span style='color:#ffa101;'>+</span>" : "-").'</td>
						<td style="text-align:right; padding-right:55px;">'.$df_BB2 . "%".'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 5px; font-size:15px;">•</span>&nbsp;&nbsp;&nbsp;V2.1 · Dotación de activos</td>
						<td style="text-align:right; padding-right:55px;">'. number_format($dades_gen["V21"],1,",",".") .'</td>
						<td style="font-size:18px;">'.($dades_gen["V21"]>=$info_base["V21"] ? "<span style='color:#ffa101;'>+</span>" : "-").'</td>
						<td style="text-align:right; padding-right:55px;">'.$df_V21. "%".'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 5px; font-size:15px;">•</span>&nbsp;&nbsp;&nbsp;V2.2 · Aprovisionamientos</td>
						<td style="text-align:right; padding-right:55px;">'. number_format($dades_gen["V22"],1,",",".") .'</td>
						<td style="font-size:18px;">'.($dades_gen["V22"]>=$info_base["V22"] ? "<span style='color:#ffa101;'>+</span>" : "-").'</td>
						<td style="text-align:right; padding-right:55px;">'.$df_V22 . "%".'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 5px; font-size:15px;">•</span>&nbsp;&nbsp;&nbsp;V2.3 · Prestación de servicios</td>
						<td style="text-align:right; padding-right:55px;">'. number_format($dades_gen["V23"],1,",",".") .'</td>
						<td style="font-size:18px;">'.($dades_gen["V23"]>=$info_base["V23"] ? "<span style='color:#ffa101;'>+</span>" : "-").'</td>
						<td style="text-align:right; padding-right:55px;">'.$df_V23 . "%".'</td>
					</tr>
					<tr>
						<td colspan="4" style="font-size:8px; color:#999;">
						________________________________________________________________________________________________________________________________________________________________________
					</tr>
					<tr>
						<td style="color:#ffa101; text-align:left;">BB3 · PRINCIPALES <i>STAKEHOLDERS</i></td>
						<td style="text-align:right; padding-right:55px;">'. number_format($dades_gen["BB3"],1,",",".") .'</td>
						<td style="font-size:18px;">'.($dades_gen["BB3"]>=$info_base["BB3"] ? "<span style='color:#ffa101;'>+</span>" : "-").'</td>
						<td style="text-align:right; padding-right:55px;">'.$df_BB3 . "%".'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 5px; font-size:15px;">•</span>&nbsp;&nbsp;&nbsp;V3.1 · Trabajadores</td>
						<td style="text-align:right; padding-right:55px;">'. number_format($dades_gen["V31"],1,",",".") .'</td>
						<td style="font-size:18px;">'.($dades_gen["V31"]>=$info_base["V31"] ? "<span style='color:#ffa101;'>+</span>" : "-").'</td>
						<td style="text-align:right; padding-right:55px;">'. $df_V31 . "%".'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 5px; font-size:15px;">•</span>&nbsp;&nbsp;&nbsp;V3.2 · Proveedores</td>
						<td style="text-align:right; padding-right:55px;">'. number_format($dades_gen["V32"],1,",",".") .'</td>
						<td style="font-size:18px;">'.($dades_gen["V32"]>=$info_base["V32"] ? "<span style='color:#ffa101;'>+</span>" : "-").'</td>
						<td style="text-align:right; padding-right:55px;">'. $df_V32 . "%".'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 5px; font-size:15px;">•</span>&nbsp;&nbsp;&nbsp;V3.3 · Clientes</td>
						<td style="text-align:right; padding-right:55px;">'. number_format($dades_gen["V33"],1,",",".") .'</td>
						<td style="font-size:18px;">'.($dades_gen["V33"]>=$info_base["V33"] ? "<span style='color:#ffa101;'>+</span>" : "-").'</td>
						<td style="text-align:right; padding-right:55px;">'. $df_V33 . "%".'</td>
					</tr>
				</table>
');
$mpdf->WriteHTML('<div style="padding-top:205px; text-align:justify;"><span style="color:#ccc; font-size:8px;">____________________________________________</span><br/><br/><span style="font-familiy:Raleway; font-size:10px; color:#444; font-weight: normal;">Definiciones:<br/>
<span style="color:#ffa101;">BB1 · Recursos disponibles:</span> mide el progreso circular desde la capacidad que tu compañía dispone para reinvertir <span style="color:#ffa101;">(V1.1)</span>, reinventarse <span style="color:#ffa101;">(V1.2)</span> y reorganizarse <span style="color:#ffa101;">(V1.3)</span>.<br/>
<span style="color:#ffa101;">BB2 · Procesos internos:</span> mide el progreso circular desde la capacidad de tu compañía para configurar una cadena de valor que asegure operativamente la integración de la estrategia circular a la hora de dotar activos <span style="color:#ffa101;">(V2.1)</span>, aprovisionarse <span style="color:#ffa101;">(V2.2)</span> y prestar sus servicios <span style="color:#ffa101;">(V2.3)</span>.<br/>
<span style="color:#ffa101;">BB3 · Principales <i>stakeholders</i>:</span> mide el progreso circular desde la capacidad que atesora tu compañía para implicar a sus trabajadores <span style="color:#ffa101;">(V3.1)</span>, proveedores <span style="color:#ffa101;">(V3.2)</span> y clientes <span style="color:#ffa101;">(V3.3)</span> y asegurar, así, el impacto de su estrategia circular.
</span><br/></div>');



$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:25px; color:#444; font-weight: normal;">Mi progreso circular</span></div>');
$mpdf->WriteHTML('<div><p style=" font-size:13px; color:#444; text-align:justify">El índice de progreso circular para cada uno de los establecimientos del <i>portfolio</i> balear de tu compañía permite segmentar el alcance y resultados de la estrategia de circularidad. 
</span><br/></div>');

$mpdf->WriteHTML('
				<table style="width:100%; font-size:13px; color:#444; text-align:center; padding:20px; ">
					<tr>
						<td colspan="4" style="background-color:#ffa101; color:#fff; text-align:center; padding:8 0 8 0">ÍNDICE DE PROGRESO CIRCULAR</td>
					</tr>
					<tr>
						<td style="width:35%;"></td>
						<td style="width:20%; text-align:center;"><span style="color:#ffa101;">Puntuación</span><br/>[0-100 puntos]</td>
						<td style="width:20%; text-align:center;"><span style="color:#ffa101;">Performance</span><br/>[+/- media]</td>
						<td style="width:25%; text-align:center;"><span style="color:#ffa101;">Distancia de la frontera</span><br/>[Compañía líder]</td>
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
						<td style=" text-align:center;"><span style="color:#ffa101;">Puntuación</span><br/>[0-100 puntos]</td>
						<td style=" text-align:center;"><span style="color:#ffa101;">Performance</span><br/>[En tu compañía]</td>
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
						<td colspan="4" style="background-color:#ffa101; color:#fff; text-align:center; padding:8 0 8 0">ÍNDICE DE PROGRESO CIRCULAR</td>
					</tr>
					<tr>
						<td style="width:35%;"></td>
						<td style="width:20%; text-align:center;"></td>
						<td style="width:20%; text-align:center;"></td>
						<td style="width:25%; text-align:center;"></td>
					</tr>
					<tr>
						<td colspan="2"></td>
						<td style=" text-align:center;"><span style="color:#ffa101;">Puntuación</span><br/>[0-100 puntos]</td>
						<td style=" text-align:center;"><span style="color:#ffa101;">Performance</span><br/>[En tu compañía]</td>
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
$mpdf->WriteHTML('<div style="margin-botom:-10px;"><p style=" font-size:13px; color:#444; text-align:justify"><span style="color:#ffa101;">OBJETIVO:</span> asegurar el <span style="color:#ffa101;">POTENCIAL</span> de la estrategia circular. Se recomienda la incorporación en la habitual toma de decisiones de <span style="color:#ffa101;">PAUTAS DE PLANIFICACIÓN CIRCULAR</span>.
</span></div>');

$mpdf->WriteHTML('<span style="color:#ccc; font-size:8px;">_______________________________________________________________________________________________________________________________________________________________________________________________________________________________________________________</span>');

$mpdf->WriteHTML('
				<table style="width:100%; font-size:13px; color:#444; text-align:center; padding:20px; padding-top:2px; padding-bottom:0px; margin-bottom:-2px;">
					<tr>
						<td style="width:40px"></td>
						<td style="width:130px"></td>
						<td style="width:28px"></td>
						<td style="color:#ffa101; width:480px">INDICADORES CLAVE</td>
						<td style="color:#ffa101; width:120px">RESULTADOS</td>
						<td style="color:#ffa101; width:195px">PAUTAS RECOMENDADAS</td>
					</tr>
				</table>');
$mpdf->WriteHTML('<span style="color:#ccc; font-size:8px;">_______________________________________________________________________________________________________________________________________________________________________________________________________________________________________________________</span>');
$mpdf->WriteHTML('
				<table style="width:100%; font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:2px; padding-bottom:2px;">
					<tr>
						<td style="text-align:center; width:45px;"><img src="img/icones_pdf/V11.png" width="20"/></td>
						<td style="color:#ffa101; width:130px; text-align:left; padding-left:15px;">Vector 1.1 <br/>Inversión</td>
						<td style="color:#ffa101; width:28px;">I1</td>
						<td style="text-align:left; width:480px;">
							Inversión en ampliación o mejora de la dotación de recursos<br/>
							<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Capital físico<br/>
							<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Capital humano<br/>
							<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Capital tecnológico<br/>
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
							Fracción de la inversión vinculada a buenas prácticas circulares<br/>
							<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Infraestructuras y equipos<br/>
							<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Formación de trabajadores<br/>
							<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Integración tecnológica<br/>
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
							Calidad del inventario de mobiliario y equipamiento disponible
						</td>
						<td style="text-align:right;">
							 '.$bb1_p3.'
						</td>
						<td>
							 <img src="img/icones_pdf/'.($i3_color=='#ffa101' ? 'alto' : ($i3_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:5px;"/></td>
						<td style="text-align:left; padding-left: 18px;">CANALIZAR</td>
						<td>
							 <img src="img/icones_pdf/canalizar.png" width="20" style="margin-top:-10px;"/>
						</td>
					</tr>
					<tr>
						<td style="text-align:center;"></td>
						<td style="color:#ffa101;"></td>
						<td style="color:#ffa101;">I4</td>
						<td style="text-align:left;">
							Importancia de la circularidad en las decisiones de inversión
						</td>
						<td style="text-align:right;">
							 '.$bb1_p4.'
						</td>
						<td>
							 <img src="img/icones_pdf/'.($i4_color=='#ffa101' ? 'alto' : ($i4_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:5px;"/></td>
						<td style="text-align:left; padding-left: 18px;">EVALUAR</td>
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
						<td style="color:#ffa101; width:130px; text-align:left; padding-left:15px;">Vector 1.2 <br/>Innovación</td>
						<td style="color:#ffa101; width:28px;">I5</td>
						<td style="text-align:left; width:480px;">
							Plantilla de servicios centrales vinculada a la innovación de productos y servicios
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
							Integración digital de los procesos de gestión<br/>
							<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Relación con clientes<br/>
							<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Relación con proveedores<br/>
							<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Procesos de gestión interna<br/>
						</td>
						<td style="text-align:right;">
							<br/>
							 '.$bb1_p6_1.'<br>
							'.$bb1_p6_2.'<br/>
							'.$bb1_p6_3.'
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
						<td rowspan="4" style="color:#ffa101; width:130px; padding-bottom:0px; text-align:left; padding-left:15px;">Vector 1.3<br/>Gobernanza</td>
						<td style="color:#ffa101; width:28px;">I7</td>
						<td style="text-align:left; width:480px;">
							Objetivos corporativos vinculados a buenas prácticas circulares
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
							Optimización de la implementación de buenas prácticas circulares
						</td>
						<td style="text-align:right;">
							 '.$bb1_p8.'
						</td>
						<td>
							 <img src="img/icones_pdf/'.($i8_color=='#ffa101' ? 'alto' : ($i8_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:5px;"/></td>
						<td style="text-align:left; padding-left: 18px;">CANALIZAR</td>
						<td>
							 <img src="img/icones_pdf/canalizar.png" width="20" style="margin-top:-8px;"/>
						</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">I9</td>
						<td style="text-align:left;">
							Tareas estandarizables sujetas a protocolos formales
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
							Periodicidad de seguimiento del progreso circular
						</td>
						<td style="text-align:right;">
							 '.$bb1_p10. ($bb1_p10=="1" ? " mes" : ($bb1_p10=="-" ? "" : " meses")) .' 
						</td>
						<td>
							 <img src="img/icones_pdf/'.($i10_color=='#ffa101' ? 'alto' : ($i10_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:5px;"/></td>
						<td style="text-align:left; padding-left: 18px;">EVALUAR</td>
						<td>
							 <img src="img/icones_pdf/evaluar.png" width="20" style="margin-top:-6px;"/>
						</td>
					</tr>
				</table>');
$mpdf->WriteHTML('<span style="color:#ccc; font-size:8px;">_______________________________________________________________________________________________________________________________________________________________________________________________________________________________________________________</span>');
$mpdf->WriteHTML('<table style="width:55%; font-size:13px; color:#444; text-align:center; padding:20px; padding-top:5px; padding-bottom:0px; margin-left:50px;">
					<tr>
						<td style="color:#ffa101;">Contribución al potencial circular de tu compañía:</td>
						<td><img src="img/icones_pdf/alto.png" width="10"/>  Alta</td>
						<td><img src="img/icones_pdf/medio.png" width="10"/>  Media</td>
						<td><img src="img/icones_pdf/bajo.png" width="10" />  Baja</td>
					</tr>
				</table>');

$mpdf->WriteHTML('<div style="margin-top:20px; text-align:justify;"><span style="color:#ccc; font-size:8px;">____________________________________________</span><br/><br/><span style="font-familiy:Raleway; font-size:10px; color:#444; font-weight: normal;"><span style="color:#ffa101;">Pautas de planificación circular:</span><br/>
<span style="color:#ffa101;">Dotar:</span> asegurar los recursos necesarios para afrontar la implementación de buenas prácticas circulares.
<span style="color:#ffa101;">Alinear:</span> orientar los recursos disponibles a los objetivos y prioridades anuales de circularidad. 
<span style="color:#ffa101;">Canalizar:</span> determinar específicamente los recursos destinados a implementar las buenas prácticas circulares en tiempo y forma a través del <i>portfolio</i> de establecimientos.
<span style="color:#ffa101;">Evaluar:</span> estimar los resultados derivados de la aplicación concreta de recursos a los objetivos de circularidad establecidos a corto y medio plazo. 
</span></div>');


/************** SCORECARD BB2 *********************/
$mpdf->AddPage('L','','','','',10,13,18,0,5,3);
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:25px; color:#444; font-weight: normal;">BB2 · PROCESOS INTERNOS</span></div>');
$mpdf->WriteHTML('<div style="margin-botom:-10px;"><p style=" font-size:13px; color:#444; text-align:justify"><span style="color:#ffa101;">OBJETIVO:</span> asegurar la <span style="color:#ffa101;">INTEGRACIÓN</span> de la estrategia circular. Se recomienda la incorporación en la habitual toma de decisiones de <span style="color:#ffa101;">PAUTAS DE PRODUCCIÓN Y CONSUMO CIRCULAR</span>.
</span></div>');

$mpdf->WriteHTML('<span style="color:#ccc; font-size:8px;">_______________________________________________________________________________________________________________________________________________________________________________________________________________________________________________________</span>');

$mpdf->WriteHTML('
				<table style="width:100%; font-size:13px; color:#444; text-align:center; padding:20px; padding-top:2px; padding-bottom:0px; margin-bottom:-2px;">
					<tr>
						<td style="width:40px"></td>
						<td style="width:140px"></td>
						<td style="width:28px"></td>
						<td style="color:#ffa101; width:480px">INDICADORES CLAVE</td>
						<td style="color:#ffa101; width:120px">RESULTADOS</td>
						<td style="color:#ffa101; width:195px">PAUTAS RECOMENDADAS</td>
					</tr>
				</table>');
$mpdf->WriteHTML('<span style="color:#ccc; font-size:8px;">_______________________________________________________________________________________________________________________________________________________________________________________________________________________________________________________</span>');
$mpdf->WriteHTML('
				<table style="width:100%; font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:2px; padding-bottom:2px;">
					<tr>
						<td rowspan="3" style="text-align:center; width:45px;"><img src="img/icones_pdf/V21.png" width="20"/></td>
						<td rowspan="3" style="color:#ffa101; width:140px; text-align:left; padding-left:15px;">Vector 2.1 <br/>Dotación de activos</td>
						<td style="color:#ffa101; width:28px;">I1</td>
						<td style="text-align:left; width:480px;">
								Implantación de medidas a favor de la durabilidad de edificios e instalaciones
						</td>
						<td style="text-align:right; width:90px">
							 '.$bb2_p1.'
						</td>
						<td style="width:30px">
							 <img src="img/icones_pdf/'.($bb2_p1_color=='#ffa101' ? 'alto' : ($bb2_p1_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/>
						</td>
						<td style="width:140px; text-align:left; padding-left: 18px;">REDUCIR</td>
						<td style="width:55px;">
							 <img src="img/icones_pdf/reducir.png" width="20" style="padding-top:-5px;"/><br>
						</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">I2</td>
						<td style="text-align:left;">
								Reciclaje de residuos de obras y demoliciones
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
							Certificación energética media de los edificios
						</td>
						<td style="text-align:right;">
							 '.$bb2_p3.'
						</td>
						<td>
							 <img src="img/icones_pdf/'.($bb2_p3_color=='#ffa101' ? 'alto' : ($bb2_p3_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/></td>
						<td style="text-align:left; padding-left: 18px;">REDUCIR</td>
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
						<td rowspan="8" style="color:#ffa101; width:145px; text-align:left; padding-left:15px;">Vector 2.2 <br/>Aprovisionamientos</td>
						<td style="color:#ffa101; width:28px;">I4</td>
						<td style="text-align:left; width:470px;">
								Productos de kilómetro cero
						</td>
						<td style="text-align:right; width:110px">
							 '.$bb2_p4.'%
						</td>
						<td style="width:30px">
							 <img src="img/icones_pdf/'.($bb2_p4_color=='#ffa101' ? 'alto' : ($bb2_p4_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/>
						</td>
						<td style="width:140px; text-align:left; padding-left: 18px;">REDUCIR</td>
						<td style="width:55px;">
							 <img src="img/icones_pdf/reducir.png" width="20" style="padding-top:-5px;"/><br>
						</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">I5</td>
						<td style="text-align:left;">
								Cesta de la compra que minimiza el uso de envases
						</td>
						<td style="text-align:right;">
							 '.$bb2_p5.'%
						</td>
						<td>
							 <img src="img/icones_pdf/'.($bb2_p5_color=='#ffa101' ? 'alto' : ($bb2_p5_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/>
						</td>
						<td style="text-align:left; padding-left: 18px;">REDUCIR</td>
						<td>
							 <img src="img/icones_pdf/reducir.png" width="20" style="padding-top:-4px;"/><br>
						</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">I6</td>
						<td rowspan="2" style="text-align:left;">
							Capacidad de autoabastecimiento de agua
						</td>
						<td style="text-align:right;">
							 '.$bb2_p6.'%
						</td>
						<td>
							 <img src="img/icones_pdf/'.($bb2_p6_color=='#ffa101' ? 'alto' : ($bb2_p6_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/></td>
						<td style="text-align:left; padding-left: 18px;">REDUCIR</td>
						<td>
							 <img src="img/icones_pdf/reducir.png" width="20" style="margin-top:-3px;"/>
						</td>
					</tr>
					<tr>
						<td style="color:#ffa101;"></td>
						<td style="text-align:right;">
						</td>
						<td></td>
						<td style="text-align:left; padding-left: 18px;">REUTILIZAR</td>
						<td>
							 <img src="img/icones_pdf/reutilizar.png" width="20" style="margin-top:-1px;"/>
						</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">I7</td>
						<td style="text-align:left;">
							Capacidad de autoabastecimiento de energía
						</td>
						<td style="text-align:right;">
							 '.$bb2_p12.'%
						</td>
						<td>
							 <img src="img/icones_pdf/'.($bb2_p12_color=='#ffa101' ? 'alto' : ($bb2_p12_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/></td>
						<td style="text-align:left; padding-left: 18px;">REDUCIR</td>
						<td>
							 <img src="img/icones_pdf/reducir.png" width="20" style="margin-top:-3px;"/>
						</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">I8</td>
						<td rowspan="2" style="text-align:left;">
							Prioridad de compra de mobiliario y equipo universal y/o con posibilidades de desensamblaje
						</td>
						<td style="text-align:right;">
							 '.$bb2_p7.'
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
						<td rowspan="4" style="color:#ffa101; width:140px; text-align:left; padding-left:15px;">Vector 2.3 <br/>Prestación de servicios</td>
						<td style="color:#ffa101; width:28px;">I9</td>
						<td style="text-align:left; width:480px;">
								<i>Portfolio</i> con dispositivos automáticos a favor del consumo eficiente de agua y energía
						</td>
						<td style="text-align:right; width:90px">
							 '.$bb2_p8.'%
						</td>
						<td style="width:30px">
							 <img src="img/icones_pdf/'.($bb2_p8_color=='#ffa101' ? 'alto' : ($bb2_p8_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/>
						</td>
						<td style="width:140px; text-align:left; padding-left: 18px;">REDUCIR</td>
						<td style="width:55px;">
							 <img src="img/icones_pdf/reducir.png" width="20" style="padding-top:-5px;"/><br>
						</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">I10</td>
						<td style="text-align:left;">
								Grado de aprovechamiento de los excedentes alimentarios
						</td>
						<td style="text-align:right;">
							 '.$bb2_p9.'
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
							Recogida selectiva de residuos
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
							Volumen medio de ropa de cama y toallas
						</td>
						<td style="text-align:right;">
							 '.$bb2_p11.' kg/pern.
						</td>
						<td>
							 <img src="img/icones_pdf/'.($bb2_p11_color=='#ffa101' ? 'alto' : ($bb2_p11_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/></td>
						<td style="text-align:left; padding-left: 18px;">REUTILIZAR</td>
						<td>
							 <img src="img/icones_pdf/reutilizar.png" width="20" style="margin-top:-3px;"/>
						</td>
					</tr>
				</table>');

$mpdf->WriteHTML('<span style="color:#ccc; font-size:8px;">_______________________________________________________________________________________________________________________________________________________________________________________________________________________________________________________</span>');
$mpdf->WriteHTML('<table style="width:58%; font-size:13px; color:#444; text-align:center; padding:20px; padding-top:5px; padding-bottom:0px; margin-left:44px;">
					<tr>
						<td style="color:#ffa101;">Contribución a la integración circular de tu compañía:</td>
						<td><img src="img/icones_pdf/alto.png" width="10"/>  Alta</td>
						<td><img src="img/icones_pdf/medio.png" width="10"/>  Media</td>
						<td><img src="img/icones_pdf/bajo.png" width="10" />  Baja</td>
					</tr>
				</table>');

$mpdf->WriteHTML('<div style="margin-top: 40px; text-align:justify;"><span style="color:#ccc; font-size:8px;">____________________________________________</span><br/><br/><span style="font-familiy:Raleway; font-size:10px; color:#444; font-weight: normal;"><span style="color:#ffa101;">Pautas de producción y consumo circular:</span><br/>
<span style="color:#ffa101;">Reducir:</span> disminuir la intensidad de uso de los materiales y recursos preservando los estándares de calidad de los servicios prestados.
<span style="color:#ffa101;">Reciclar:</span> recuperar los materiales y recursos para reintroducirlos con un mismo o diferente propósito en los procesos de producción de tu compañía o del resto del sistema regional. 
<span style="color:#ffa101;">Reutilizar:</span> asegurar que los materiales y recursos, ya sea en su totalidad o por componentes, se puedan reintroducir con el mismo propósito y forma original en los procesos de producción de tu compañía o del resto del sistema regional después de un mínimo mantenimiento o limpieza.
<span style="color:#ffa101;">Restaurar:</span> devolver un material o recurso a su estado funcional óptimo para poder reintroducirlo en los procesos de producción de tu compañía o del resto del sistema regional después de reemplazar o reparar sus componentes o apariencia.
<span style="color:#ffa101;">Remanufacturar:</span> desmontar y recuperar los componentes de un material o recurso para crear uno nuevo que va a ser nuevamente introducido en los procesos de producción de tu compañía o del resto del sistema regional.
</span></div>');


/************** SCORECARD BB3 *********************/
$mpdf->AddPage('L','','','','',10,13,18,0,5,3);
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:25px; color:#444; font-weight: normal;">BB3 · PRINCIPALES <i>STAKEHOLDERS</i></span></div>');
$mpdf->WriteHTML('<div style="margin-botom:-10px;"><p style=" font-size:13px; color:#444; text-align:justify"><span style="color:#ffa101;">OBJETIVO:</span> asegurar el <span style="color:#ffa101;">IMPACTO</span> de la estrategia circular. Se recomienda la incorporación en la habitual toma de decisiones de <span style="color:#ffa101;">PAUTAS DE COMPROMISO CIRCULAR</span>.
</span></div>');

$mpdf->WriteHTML('<span style="color:#ccc; font-size:8px;">_______________________________________________________________________________________________________________________________________________________________________________________________________________________________________________________</span>');

$mpdf->WriteHTML('
				<table style="width:100%; font-size:13px; color:#444; text-align:center; padding:20px; padding-top:2px; padding-bottom:0px; margin-bottom:-2px;">
					<tr>
						<td style="width:40px"></td>
						<td style="width:130px"></td>
						<td style="width:28px"></td>
						<td style="color:#ffa101; width:460px">INDICADORES CLAVE</td>
						<td style="color:#ffa101; width:160px">RESULTADOS</td>
						<td style="color:#ffa101; width:195px">PAUTAS RECOMENDADAS</td>
					</tr>
				</table>');
$mpdf->WriteHTML('<span style="color:#ccc; font-size:8px;">_______________________________________________________________________________________________________________________________________________________________________________________________________________________________________________________</span>');
$mpdf->WriteHTML('
				<table style="width:100%; font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:2px; padding-bottom:2px;">
					<tr>
						<td rowspan="4" style="text-align:center; width:45px;"><img src="img/icones_pdf/V31.png" width="20"/></td>
						<td rowspan="4" style="color:#ffa101; width:130px; text-align:left; padding-left:15px;">Vector 3.1 <br/>Trabajadores</td>
						<td style="color:#ffa101; width:28px;">I1</td>
						<td style="text-align:left; width:460px;">
								Actividades de comunicación en torno a objetivos y prioridades circulares
						</td>
						<td style="text-align:right; width:130px">
							 '.$bb3_p1.'/año
						</td>
						<td style="width:30px">
							 <img src="img/icones_pdf/'.($bb3_p1_color=='#ffa101' ? 'alto' : ($bb3_p1_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/>
						</td>
						<td style="width:140px; text-align:left; padding-left: 18px;">SENSIBILIZAR</td>
						<td style="width:55px;">
							 <img src="img/icones_pdf/sensibilizar.png" width="20" style="padding-top:-5px;"/><br>
						</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">I2</td>
						<td style="text-align:left;">
								Plantilla que ha recibido formación en circularidad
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
							Fomento de la participación real y efectiva de la plantilla
						</td>
						<td style="text-align:right;">
							 '.$bb3_p3.'
						</td>
						<td>
							 <img src="img/icones_pdf/'.($bb3_p3_color=='#ffa101' ? 'alto' : ($bb3_p3_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/></td>
						<td style="text-align:left; padding-left: 18px;">MOVILIZAR</td>
						<td>
							 <img src="img/icones_pdf/movilizar.png" width="20" style="margin-top:-3px;"/>
						</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">I4</td>
						<td style="text-align:left;">
							Reuniones o sesiones de <i>team building</i> para valorar resultados circulares 
						</td>
						<td style="text-align:right;">
							 '.$bb3_p4.'/año
						</td>
						<td>
							 <img src="img/icones_pdf/'.($bb3_p4_color=='#ffa101' ? 'alto' : ($bb3_p4_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/></td>
						<td style="text-align:left; padding-left: 18px;">RECONOCER</td>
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
						<td rowspan="3" style="color:#ffa101; width:130px; text-align:left; padding-left:15px;">Vector 3.2 <br/>Proveedores</td>
						<td style="color:#ffa101; width:28px;">I5</td>
						<td style="text-align:left; width:460px;">
								Proveedores que operan bajo un código de conducta circular
						</td>
						<td style="text-align:right; width:130px">
							 '.$bb3_p5.'%
						</td>
						<td style="width:30px">
							 <img src="img/icones_pdf/'.($bb3_p5_color=='#ffa101' ? 'alto' : ($bb3_p5_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/>
						</td>
						<td style="width:140px; text-align:left; padding-left: 18px;">SENSIBILIZAR</td>
						<td style="width:55px;">
							 <img src="img/icones_pdf/sensibilizar.png" width="20" style="padding-top:-5px;"/><br>
						</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">I6</td>
						<td style="text-align:left;">
								Frecuencia de sesiones conjuntas para explorar mejoras circulares
						</td>
						<td style="text-align:right;">
							 '.$bb3_p6.'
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
							Propuestas planteadas a proveedores a favor de la implementación de buenas prácticas circulares
						</td>
						<td style="text-align:right;">
							 '.$bb3_p7.'/año
						</td>
						<td>
							 <img src="img/icones_pdf/'.($bb3_p7_color=='#ffa101' ? 'alto' : ($bb3_p7_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/></td>
						<td style="text-align:left; padding-left: 18px;">MOVILIZAR</td>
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
						<td rowspan="4" style="color:#ffa101; width:130px; text-align:left; padding-left:15px;">Vector 3.3 <br/>Clientes</td>
						<td style="color:#ffa101; width:28px;">I8</td>
						<td style="text-align:left; width:460px;">
								Soportes de comunicación en torno a objetivos y prioridades circulares
						</td>
						<td style="text-align:right; width:130px">
							 '.$bb3_p8.'
						</td>
						<td style="width:30px">
							 <img src="img/icones_pdf/'.($bb3_p8_color=='#ffa101' ? 'alto' : ($bb3_p8_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/>
						</td>
						<td style="width:140px; text-align:left; padding-left: 18px;">SENSIBILIZAR</td>
						<td style="width:55px;">
							 <img src="img/icones_pdf/sensibilizar.png" width="20" style="padding-top:-5px;"/><br>
						</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">I9</td>
						<td style="text-align:left;">
								Guías y recomendaciones de uso y consumo circular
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
							Fomento de la participación real y efectiva de los clientes
						</td>
						<td style="text-align:right;">
							 '.$bb3_p10.'
						</td>
						<td>
							 <img src="img/icones_pdf/'.($bb3_p10_color=='#ffa101' ? 'alto' : ($bb3_p10_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/></td>
						<td style="text-align:left; padding-left: 18px;">MOVILIZAR</td>
						<td>
							 <img src="img/icones_pdf/movilizar.png" width="20" style="margin-top:-3px;"/>
						</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">I11</td>
						<td style="text-align:left;">
							Sugerencias y propuestas de mejora recogidas en materia de circularidad
						</td>
						<td style="text-align:right;">
							 '.$bb3_p11.'/10.000 pern.
						</td>
						<td>
							 <img src="img/icones_pdf/'.($bb3_p11_color=='#ffa101' ? 'alto' : ($bb3_p11_color=='#bbb' ? 'medio' : 'bajo')).'.png" width="10" style="padding:3px;"/></td>
						<td style="text-align:left; padding-left: 18px;">RECONOCER</td>
						<td>
							 <img src="img/icones_pdf/reconocer.png" width="20" style="margin-top:-3px;"/>
						</td>
					</tr>
				</table>');

$mpdf->WriteHTML('<span style="color:#ccc; font-size:8px;">_______________________________________________________________________________________________________________________________________________________________________________________________________________________________________________________</span>');
$mpdf->WriteHTML('<table style="width:55%; font-size:13px; color:#444; text-align:center; padding:20px; padding-top:5px; padding-bottom:0px; margin-left:44px;">
					<tr>
						<td style="color:#ffa101;">Contribución al impacto circular de tu compañía:</td>
						<td><img src="img/icones_pdf/alto.png" width="10"/>  Alta</td>
						<td><img src="img/icones_pdf/medio.png" width="10"/>  Media</td>
						<td><img src="img/icones_pdf/bajo.png" width="10" />  Baja</td>
					</tr>
				</table>');

$mpdf->WriteHTML('<div style="margin-top: 100px; text-align:justify;"><span style="color:#ccc; font-size:8px;">____________________________________________</span><br/><br/><span style="font-familiy:Raleway; font-size:10px; color:#444; font-weight: normal;"><span style="color:#ffa101;">Pautas de compromiso circular:</span><br/>
<span style="color:#ffa101;">Sensibilizar:</span> estimular la concienciación de los trabajadores/proveedores/clientes desde la difusión de información sobre los objetivos y buenas prácticas circulares de tu compañía.
<span style="color:#ffa101;">Empoderar:</span> procurar a los trabajadores/proveedores/clientes la capacidad y los medios para que puedan actuar de acuerdo con las buenas prácticas circulares de tu compañía. 
<span style="color:#ffa101;">Movilizar:</span> promover la acción real y efectiva de los trabajadores/proveedores/clientes en la implementación de las buenas prácticas de tu compañía desde la motivación y la aplicación de incentivos.
<span style="color:#ffa101;">Reconocer:</span> hacer partícipes a los trabajadores/proveedores/clientes del avance en la implementación de las buenas prácticas circulares de tu compañía a través de una dinámica de retroalimentación continua. 
</span></div>');


$mpdf->AddPage('P','','','','','10','10','25','15','10','3');
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:25px; color:#444; font-weight: normal;">Anexo · Mi estrategia de circularidad</span></div><br/>');

$mpdf->WriteHTML('<div style="margin-top:0px; text-align:justify;"><span style="font-familiy:Raleway; font-size:9.8px; color:#444; font-weight: normal; text-align:justify;"><span style="color:#ffa101;">[</span>Los datos introducidos por el usuario no serán en ningún caso almacenados ni usados con ningún otro fin que ofrecer resultados en el momento de interactuar con esta i|aplicación. IMPULSA BALEARS no se responsabiliza del uso y/o las decisiones particulares que los usuarios lleven a cabo partir de dichos resultados.<span style="color:#ffa101;">]</span></span></div><br/>');
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:18px; color:#ffa101; font-weight: normal;">BB1 · Recursos disponibles</span></div><hr style="color:#ffa101"/>');

$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:18px; color:#ffa101; font-weight: normal;">Vector V1.1 · Inversión</span></div><br/>');
$mpdf->WriteHTML('<div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 1 · Capacidad de inversión </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">¿Cuál es el volumen de capital destinado durante los tres últimos ejercicios a ampliar o mejorar la dotación de recursos de tu compañía?</span></div><br/>');
$mpdf->WriteHTML('<div style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal; padding-left:30px;">
				<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Capital físico:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span style="color:#000;">'.number_format($form["bb1_p1_1"],2,",",".").'€</span><br/>
				<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Capital humano:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span style="color:#000;">'.number_format($form["bb1_p1_2"],2,",",".").'€</span><br/>
				<span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Capital tecnológico:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span style="color:#000;">'.number_format($form["bb1_p1_3"],2,",",".").'€</span><br/>
				</div>');

$valor_bb1_p2 = count($array_est_preguntes);
if ($valor_bb1_p2>=25) $valor_bb1_p2=25;
$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 2 · Orientación circular de la inversión </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">¿Qué porcentaje de la inversión realizada durante los tres últimos ejercicios en los capítulos que se proponen a continuación se puede vincular a la implementación de buenas prácticas circulares?</span></div>');
$mpdf->WriteHTML('<table style="width:100%; font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
					<tr>
						<td style="width:40%;"></td>
						<td style="width:20%;">Infraestructura y equipos</td>
						<td style="width:20%;">Planes de formación de trabajadores</td>
						<td style="width:20%;">Equipos e integración tecnológica</td>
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
						<td style="width:20%;">Infraestructura y equipos</td>
						<td style="width:20%;">Planes de formación de trabajadores</td>
						<td style="width:20%;">Equipos e integración tecnológica</td>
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

$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 3 · Gestión de instalaciones y equipos </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Si tu compañía dispone de un inventario sobre el mobiliario y equipamiento de cada uno de sus establecimientos y servicios centrales, ¿qué tipo de información incluye?</span></div>');
$bb1_p3 = '';
if ($form["bb1_p3_1"]==1) $bb1_p3 = "Certificación energética, ";
if ($form["bb1_p3_2"]==1) $bb1_p3 .= "Fecha de adquisición, ";
if ($form["bb1_p3_3"]==1) $bb1_p3 .= "Estado de amortización, ";
if ($form["bb1_p3_4"]==1) $bb1_p3 .= "Reparaciones efectuadas, ";
if ($form["bb1_p3_5"]==1) $bb1_p3 = "La compañía no dispone de este tipo de inventario. ";

$bb1_p3 = substr($bb1_p3,0,-2) . '.';
$mpdf->WriteHTML('<div style="font-familiy:Raleway; font-size:13px; color:#000; font-weight: normal; padding-left:30px; margin-top:8px;">
					<span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  '.$bb1_p3.'
				</div>');

if ($form["id_usuari"]==102) $mpdf->AddPage();
$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 4 · Ahorro de materiales y recursos </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">¿En qué grado valora tu compañía el impacto de sus nuevas inversiones sobre los aspectos que se señalan a continuación?</span></div>');

$mpdf->WriteHTML('<table style="width:48%; font-size:13px; color:#444; text-align:left; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
					<tr>
						<td><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Estructura de costes:</td>
						<td><span style="color:#000;">'.($form["bb1_p4_1"]==3 ? "Alto" : ($form["bb1_p4_1"]==2 ? "Medio" : "Bajo")).'</span></td>
					</tr>
					<tr>
						<td><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Volumen de ingresos:  </td>
						<td><span style="color:#000;">'.($form["bb1_p4_2"]==3 ? "Alto" : ($form["bb1_p4_2"]==2 ? "Medio" : "Bajo")).'</span></td>
					</tr>
					<tr>
						<td><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Recuperación de la inversión: </td>
						<td><span style="color:#000;">'.($form["bb1_p4_3"]==3 ? "Alto" : ($form["bb1_p4_3"]==2 ? "Medio" : "Bajo")).'</span></td>
					</tr>
					<tr>
						<td><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Consumo de materiales y recursos:</td>
						<td><span style="color:#000;">'.($form["bb1_p4_4"]==3 ? "Alto" : ($form["bb1_p4_4"]==2 ? "Medio" : "Bajo")).'</span></td>
					</tr>
					<tr>
						<td><span style="color:#ffa101; margin-left: 0px;">&#8226;</span>&nbsp;Calidad percibida:</td>
						<td><span style="color:#000;">'.($form["bb1_p4_5"]==3 ? "Alto" : ($form["bb1_p4_5"]==2 ? "Medio" : "Bajo")).'</span></td>
					</tr>
				</table>');

$mpdf->AddPage();

$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:18px; color:#ffa101; font-weight: normal;">Vector V1.2 · Innovación</span></div><br/>');
$mpdf->WriteHTML('<div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 5 · Innovación en productos y servicios </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">¿Qué porcentaje de la plantilla de trabajadores de los servicios centrales de tu compañía está vinculado al desarrollo de nuevos productos y servicios?</span></div>');
$mpdf->WriteHTML('<div style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal; padding-left:30px; margin-top:8px;">
					<span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Trabajadores de servicios centrales:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span style="color:#000;">'.number_format($form["bb1_p5_1"],1,",",".").'%</span>
				</div>');

$valor_bb1_p6 = count($array_est_preguntes);
if ($valor_bb1_p6>=27) $valor_bb1_p6=27;

$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 6 · Innovación en la gestión y comercialización </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">¿Dónde se sitúa, aproximadamente, el grado de integración digital en los procesos de gestión de tu compañía que se señalan a continuación?</span></div>');
$mpdf->WriteHTML('<table style="width:100%; font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
					<tr>
						<td style="width:20%;"></td>
						<td style="width:9%;">Reservas</td>
						<td style="width:11%;">Facturación a clientes</td>
						<td style="width:10%;">Inventarios</td>
						<td style="width:12%;">Pedidos a proveedores</td>
						<td style="width:10%;">Partes de incidencias</td>
						<td style="width:10%;">Relaciones laborales</td>
						<td style="width:10%;">Auditorías internas</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Total</td>
						<td style="color:#000;">'.($form["bb1_p6_1"]==3 ? "Alto" : ($form["bb1_p6_1"]==2 ? "Medio" : ($form["bb1_p6_1"]==1 ? "Bajo" : "-"))).'</td>
						<td style="color:#000;">'.($form["bb1_p6_2"]==3 ? "Alto" : ($form["bb1_p6_2"]==2 ? "Medio" : ($form["bb1_p6_2"]==1 ? "Bajo" : "-"))).'</td>
						<td style="color:#000;">'.($form["bb1_p6_3"]==3 ? "Alto" : ($form["bb1_p6_3"]==2 ? "Medio" : ($form["bb1_p6_3"]==1 ? "Bajo" : "-"))).'</td>
						<td style="color:#000;">'.($form["bb1_p6_4"]==3 ? "Alto" : ($form["bb1_p6_4"]==2 ? "Medio" : ($form["bb1_p6_4"]==1 ? "Bajo" : "-"))).'</td>
						<td style="color:#000;">'.($form["bb1_p6_5"]==3 ? "Alto" : ($form["bb1_p6_5"]==2 ? "Medio" : ($form["bb1_p6_5"]==1 ? "Bajo" : "-"))).'</td>
						<td style="color:#000;">'.($form["bb1_p6_6"]==3 ? "Alto" : ($form["bb1_p6_6"]==2 ? "Medio" : ($form["bb1_p6_6"]==1 ? "Bajo" : "-"))).'</td>
						<td style="color:#000;">'.($form["bb1_p6_7"]==3 ? "Alto" : ($form["bb1_p6_7"]==2 ? "Medio" : ($form["bb1_p6_7"]==1 ? "Bajo" : "-"))).'</td>
					</tr>
				');
for($i=0; $i<$valor_bb1_p6; $i++){
	$mpdf->WriteHTML('
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  '.$array_est_preguntes[$i]["establiment"].'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb1_p6_1"]==3 ? "Alto" : ($array_est_preguntes[$i]["bb1_p6_1"]==2 ? "Medio" : ($array_est_preguntes[$i]["bb1_p6_1"]==1 ? "Bajo" : "-"))).'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb1_p6_2"]==3 ? "Alto" : ($array_est_preguntes[$i]["bb1_p6_2"]==2 ? "Medio" : ($array_est_preguntes[$i]["bb1_p6_2"]==1 ? "Bajo" : "-"))).'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb1_p6_3"]==3 ? "Alto" : ($array_est_preguntes[$i]["bb1_p6_3"]==2 ? "Medio" : ($array_est_preguntes[$i]["bb1_p6_3"]==1 ? "Bajo" : "-"))).'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb1_p6_4"]==3 ? "Alto" : ($array_est_preguntes[$i]["bb1_p6_4"]==2 ? "Medio" : ($array_est_preguntes[$i]["bb1_p6_4"]==1 ? "Bajo" : "-"))).'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb1_p6_5"]==3 ? "Alto" : ($array_est_preguntes[$i]["bb1_p6_5"]==2 ? "Medio" : ($array_est_preguntes[$i]["bb1_p6_5"]==1 ? "Bajo" : "-"))).'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb1_p6_6"]==3 ? "Alto" : ($array_est_preguntes[$i]["bb1_p6_6"]==2 ? "Medio" : ($array_est_preguntes[$i]["bb1_p6_6"]==1 ? "Bajo" : "-"))).'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb1_p6_7"]==3 ? "Alto" : ($array_est_preguntes[$i]["bb1_p6_7"]==2 ? "Medio" : ($array_est_preguntes[$i]["bb1_p6_7"]==1 ? "Bajo" : "-"))).'</td>
					</tr>');
}
$mpdf->WriteHTML('</table>');
if (count($array_est_preguntes)>27){
	$mpdf->AddPage();
	
$mpdf->WriteHTML('<table style="width:100%; font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
					<tr>
						<td style="width:20%;"></td>
						<td style="width:9%;">Reservas</td>
						<td style="width:11%;">Facturación a clientes</td>
						<td style="width:10%;">Inventarios</td>
						<td style="width:12%;">Pedidos a proveedores</td>
						<td style="width:10%;">Partes de incidencias</td>
						<td style="width:10%;">Relaciones laborales</td>
						<td style="width:10%;">Auditorías internas</td>
					</tr>
				');
for($i=27; $i<count($array_est_preguntes); $i++){
	$mpdf->WriteHTML('
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  '.$array_est_preguntes[$i]["establiment"].'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb1_p6_1"]==3 ? "Alto" : ($array_est_preguntes[$i]["bb1_p6_1"]==2 ? "Medio" : ($array_est_preguntes[$i]["bb1_p6_1"]==1 ? "Bajo" : "-"))).'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb1_p6_2"]==3 ? "Alto" : ($array_est_preguntes[$i]["bb1_p6_2"]==2 ? "Medio" : ($array_est_preguntes[$i]["bb1_p6_2"]==1 ? "Bajo" : "-"))).'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb1_p6_3"]==3 ? "Alto" : ($array_est_preguntes[$i]["bb1_p6_3"]==2 ? "Medio" : ($array_est_preguntes[$i]["bb1_p6_3"]==1 ? "Bajo" : "-"))).'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb1_p6_4"]==3 ? "Alto" : ($array_est_preguntes[$i]["bb1_p6_4"]==2 ? "Medio" : ($array_est_preguntes[$i]["bb1_p6_4"]==1 ? "Bajo" : "-"))).'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb1_p6_5"]==3 ? "Alto" : ($array_est_preguntes[$i]["bb1_p6_5"]==2 ? "Medio" : ($array_est_preguntes[$i]["bb1_p6_5"]==1 ? "Bajo" : "-"))).'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb1_p6_6"]==3 ? "Alto" : ($array_est_preguntes[$i]["bb1_p6_6"]==2 ? "Medio" : ($array_est_preguntes[$i]["bb1_p6_6"]==1 ? "Bajo" : "-"))).'</td>
						<td style="color:#000;">'.($array_est_preguntes[$i]["bb1_p6_7"]==3 ? "Alto" : ($array_est_preguntes[$i]["bb1_p6_7"]==2 ? "Medio" : ($array_est_preguntes[$i]["bb1_p6_7"]==1 ? "Bajo" : "-"))).'</td
					</tr>');
}
$mpdf->WriteHTML('</table>');
}

$mpdf->AddPage();

$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:18px; color:#ffa101; font-weight: normal;">Vector V1.3 · Gobernanza</span></div><br/>');
$mpdf->WriteHTML('<div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 7 · Estrategia corporativa </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">¿Qué porcentaje de objetivos anuales corporativos están vinculados, actualmente, a la implementación de buenas prácticas circulares?</span></div>');
$mpdf->WriteHTML('<div style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal; padding-left:30px; margin-top:8px;">
					<span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Objetivos corporativos:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span style="color:#000;">'.number_format($form["bb1_p7_1"],1,",",".").'%</span>
				</div>');


$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 8 · Fijación de objetivos circulares </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">¿Qué características de los establecimientos guían o condicionan, en estos momentos, la implementación de buenas prácticas circulares de tu compañía en su <i>portfolio</i> balear? [Escala 1-5]</span></div>');
$mpdf->WriteHTML('<table style="width:50%; font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Tamaño</td>
						<td><span style="color:#000; margin-left: 30px;">'.$form["bb1_p8_1"].'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Categoría</td>
						<td><span style="color:#000; margin-left: 30px;">'.$form["bb1_p8_2"].'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Ubicación</td>
						<td><span style="color:#000; margin-left: 30px;">'.$form["bb1_p8_3"].'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Régimen de tenencia</td>
						<td><span style="color:#000; margin-left: 30px;">'.$form["bb1_p8_4"].'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Facturación</td>
						<td><span style="color:#000; margin-left: 30px;">'.$form["bb1_p8_5"].'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Consumo actual de materiales y recursos</td>
						<td><span style="color:#000; margin-left: 30px;">'.$form["bb1_p8_6"].'</td>
					</tr>
				</table>');


$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 9 · Implementación de procesos operativos </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">¿Qué porcentaje de tareas estandarizables, aproximadamente, están sujetas a protocolos formalizados conocidos y compartidos por el personal de tu compañía?</span></div>');
$mpdf->WriteHTML('<div style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal; padding-left:30px; margin-top:8px;">
					<span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Tareas:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span style="color:#000;">'.number_format($form["bb1_p9_1"],1,",",".").'%</span>
				</div>');


$bb1_p10_text = ($form["bb1_p10_2"] ? "La compañía no mantiene este hábito." : $form["bb1_p10_1"]. ($form["bb1_p10_1"]=="1" ? " mes" : ($form["bb1_p10_1"]=="-" ? "" : " meses")));
$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 10 · Prácticas de monitorización y <i>reporting</i> </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">¿Con qué periodicidad tu compañía genera información útil para seguir su progreso circular?</span></div>');
$mpdf->WriteHTML('<div style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal; padding-left:30px; margin-top:8px;">
					<span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Periodicidad:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span style="color:#000;">'.$bb1_p10_text.'</span>
				</div>');

/**** Formulari · BB2 **/
$mpdf->AddPage();
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:18px; color:#ffa101; font-weight: normal;">BB2 · Procesos internos</span></div><hr style="color:#ffa101"/>');

$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:18px; color:#ffa101; font-weight: normal;">Vector V2.1 · Dotación de activos</span></div><br/>');
$mpdf->WriteHTML('<div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 1 · Durabilidad de edificios e instalaciones </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">¿Qué medidas a favor de la protección de edificios y equipamientos están disponibles en los establecimientos e instalaciones que tu compañía dispone en Balears?</span></div>');

$mpdf->WriteHTML('<table style="width:100%; font-size:13px; color:#444; text-align:justify; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">');

for($i=0; $i<count($array_est_preguntes); $i++){
	$bb2_p1_text1 = "";
	$bb2_p1_text2 = "";
	if ($array_est_preguntes[$i]["bb2_p1_1"] || $array_est_preguntes[$i]["bb2_p1_2"]){
		$bb2_p1_text1= '<span style="color:#ffa101;">Contra daños en las partes vulnerables: </span>';
		if ($array_est_preguntes[$i]["bb2_p1_1"]) {
			$bb2_p1_text1.="Bolardos, barreras o bordillos en zonas transitadas por vehículos, ";
		}
		if ($array_est_preguntes[$i]["bb2_p1_2"]) {
			$bb2_p1_text1.="Protección frente a impactos de maletas y carros en las puertas. ";
		}
		$bb2_p1_text1 =substr($bb2_p1_text1,0,-2) . ".";
	}
	if ($array_est_preguntes[$i]["bb2_p1_3"] || $array_est_preguntes[$i]["bb2_p1_4"] || $array_est_preguntes[$i]["bb2_p1_5"] || $array_est_preguntes[$i]["bb2_p1_6"] || $array_est_preguntes[$i]["bb2_p1_7"]){
		$bb2_p1_text2= (strlen($bb2_p1_text1)>0 ? "<br/>" : "") . '<span style="color:#ffa101;">Contra la degradación de materiales por factores ambientales: </span>';
		if ($array_est_preguntes[$i]["bb2_p1_3"]) {
			$bb2_p1_text2.="Radiación solar, ";
		}
		if ($array_est_preguntes[$i]["bb2_p1_4"]) {
			$bb2_p1_text2.="Cambio de temperatura, ";
		}
		if ($array_est_preguntes[$i]["bb2_p1_5"]) {
			$bb2_p1_text2.="Viento, ";
		}
		if ($array_est_preguntes[$i]["bb2_p1_6"]) {
			$bb2_p1_text2.="Humedad, ";
		}
		if ($array_est_preguntes[$i]["bb2_p1_5"]) {
			$bb2_p1_text2.="Corrosión o cristalización de sal, ";
		}
		$bb2_p1_text2 =substr($bb2_p1_text2,0,-2) . ".";
	}
	if ($array_est_preguntes[$i]["bb2_p1_8"]) {
		$bb2_p1_text2 = "";
		$bb2_p1_text1 = "No dispone de ninguna de las medidas citadas.";
	}
	$mpdf->WriteHTML('
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  '.$array_est_preguntes[$i]["establiment"].'</td>
						<td style="color:#000;">'. $bb2_p1_text1 . $bb2_p1_text2 .'</td>
					</tr>');
}
$mpdf->WriteHTML('</table>');


$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 2 · Tratamiento de residuos de obras y demoliciones </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">¿Qué porcentaje de residuos de construcciones y demoliciones se han dirigido a plantas de reciclaje durante el último ejercicio?</span></div>');
$mpdf->WriteHTML('<div style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal; padding-left:30px; margin-top:8px;">
					<span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Reciclaje de residuos de obras y demoliciones:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span style="color:#000;">'.number_format($form["bb2_p2_1"],1,",",".").'%</span>
				</div>');


$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 3 · Eficiencia energética de los edificios </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">¿Cuál es la certificación de eficiencia energética de los establecimientos e instalaciones de tu compañía?</span></div>');

$mpdf->WriteHTML('<table style=" font-size:13px; color:#444; text-align:left; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">');

for($i=0; $i<count($array_est_preguntes); $i++){
	$bb2_p3_text = (
										 ($array_est_preguntes[$i]["bb2_p3_2022"]>=7 ? "A" :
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

$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:18px; color:#ffa101; font-weight: normal;">Vector V2.2 · Aprovisionamientos</span></div><br/>');


$mpdf->WriteHTML('<div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 4 · Productos de proximidad </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">¿Qué porcentaje de productos alimentarios adquiridos por tu compañía son de ‘kilómetro cero’?</span></div>');
$mpdf->WriteHTML('<div style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal; padding-left:30px; margin-top:8px;">
					<span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Productos kilómetro cero :&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span style="color:#000;">'.number_format($form["bb2_p4_1"],1,",",".").'%</span>
				</div>');


$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 5 · Envases y embalajes </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">¿Cómo se distribuyen los productos de la cesta de compras de tu compañía según el formato de adquisición y envasado?</span></div>');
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
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Envases reutilizables</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb2_p5_3"],1,",",".").'%</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Envases de un solo uso</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb2_p5_4"],1,",",".").'%</td>
					</tr>
				</table>');


$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 6 · Agua </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">¿Cómo se distribuye, aproximadamente, el volumen de agua consumida por tipo de fuente en los establecimientos e instalaciones de tu compañía?</span></div>');
$mpdf->WriteHTML('<table style=" font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
						<tr>
							<td></td>
							<td width="140">Autocaptación</td>
							<td width="140">Depuración</td>
							<td width="150">Suministro de terceros</td>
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
							<td width="140">Autocaptación</td>
							<td width="140">Depuración</td>
							<td width="150">Suministro de terceros</td>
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

$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 7 · Energía </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">¿Cómo se distribuye, aproximadamente, el volumen total de energía consumida por tipo de fuente en los establecimientos e instalaciones de tu compañía?</span></div>');
$mpdf->WriteHTML('<table style=" font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
						<tr>
							<td></td>
							<td width="150">Autogeneración<br/>de fuentes renovables</td>
							<td width="150">Suministro <br/>de terceros</td>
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
						<td width="150">Autogeneración<br/>de fuentes renovables</td>
						<td width="150">Suministro <br/>de terceros</td>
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

$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 8 · Mobiliario, componentes electrónicos y otros equipos </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">En el momento de adquirir y/o renovar mobiliario y equipos, ¿qué importancia otorga tu compañía a los factores que se detallan a continuación?</span></div>');
$mpdf->WriteHTML('<table style="width:60%;  font-size:13px; color:#444; text-align:left; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
					<tr>
						<td style="text-align:left; margin-right:30px;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Coste de la reposición</td>
						<td><span style="color:#000; margin-left: 30px;">'.($form["bb2_p7_1"]==3 ? "Alta" : ($form["bb2_p7_1"]==2 ? "Media" : "Baja")) .'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Vigencia de la garantía</td>
						<td><span style="color:#000; margin-left: 30px;">'.($form["bb2_p7_2"]==3 ? "Alta" : ($form["bb2_p7_2"]==2 ? "Media" : "Baja")) .'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Coste de mantenimiento</td>
						<td><span style="color:#000; margin-left: 30px;">'.($form["bb2_p7_3"]==3 ? "Alta" : ($form["bb2_p7_3"]==2 ? "Media" : "Baja")) .'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Condiciones del servicio postventa</td>
						<td><span style="color:#000; margin-left: 30px;">'.($form["bb2_p7_4"]==3 ? "Alta" : ($form["bb2_p7_4"]==2 ? "Media" : "Baja")) .'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Universalidad de sus componentes</td>
						<td><span style="color:#000; margin-left: 30px;">'.($form["bb2_p7_5"]==3 ? "Alta" : ($form["bb2_p7_5"]==2 ? "Media" : "Baja")) .'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Posibilidad de (des)ensamblaje</td>
						<td><span style="color:#000; margin-left: 30px;">'.($form["bb2_p7_6"]==3 ? "Alta" : ($form["bb2_p7_6"]==2 ? "Media" : "Baja")) .'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Reparaciones efectuadas al equipo anterior</td>
						<td><span style="color:#000; margin-left: 30px;">'.($form["bb2_p7_7"]==3 ? "Alta" : ($form["bb2_p7_7"]==2 ? "Media" : "Baja")) .'</td>
					</tr>
				</table>');

$mpdf->AddPage();
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:18px; color:#ffa101; font-weight: normal;">Vector V2.3 · Prestación de servicios</span></div><br/>');


$mpdf->WriteHTML('<div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 9 · Uso eficiente de agua y energía </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">¿Qué porcentaje de establecimientos de tu compañía disponen en las habitaciones de dispositivos que ajustan automáticamente las cuestiones que se detallan a continuación?</span></div>');
$mpdf->WriteHTML('<table style="width:70%; font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Temperatura</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb2_p8_1"],1,",",".").'%</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Intensidad de iluminación</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb2_p8_2"],1,",",".").'%</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Caudal de agua duchas y lavabos</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb2_p8_3"],1,",",".").'%</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Otras cuestiones relacionadas con el
ahorro de agua y energía</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb2_p8_4"],1,",",".").'%</td>
					</tr>
				</table>');


$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 10 · Destino de los excedentes alimentarios </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">¿Con qué frecuencia se apuesta en tu compañía por las siguientes vías de aprovechamiento de los excedentes alimentarios generados en sus establecimientos e instalaciones?</span></div>');
$mpdf->WriteHTML('<table style="width:50%; font-size:13px; color:#444; text-align:left; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Elaboración de compost</td>
						<td><span style="color:#000; margin-left: 30px;">'.($form["bb2_p9_1"]==3 ? "Alta" : ($form["bb2_p9_1"]==2 ? "Media" : "Baja")).'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Preparación posterior de comidas</td>
						<td><span style="color:#000; margin-left: 30px;">'.($form["bb2_p9_2"]==3 ? "Alta" : ($form["bb2_p9_2"]==2 ? "Media" : "Baja")).'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Donación a terceros</td>
						<td><span style="color:#000; margin-left: 30px;">'.($form["bb2_p9_3"]==3 ? "Alta" : ($form["bb2_p9_3"]==2 ? "Media" : "Baja")).'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Generación de residuos</td>
						<td><span style="color:#000; margin-left: 30px;">'.($form["bb2_p9_4"]==3 ? "Alta" : ($form["bb2_p9_4"]==2 ? "Media" : "Baja")).'</td>
					</tr>
				</table>');


$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 11 · Tratamiento de residuos </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">¿Cuál es el volumen de residuos que se recogen anualmente de manera selectiva en los establecimientos e instalaciones de tu compañía?</span></div>');

$mpdf->WriteHTML('<table style="width:100%; font-size:13px; color:#444; text-align:right; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
					<tr>
						<td></td>
						<td style="text-align:center; width:90px;">Papel-cartón</td>
						<td style="text-align:center; width:90px;">Vidrio</td>
						<td style="text-align:center; width:90px;">Plástico-Envases</td>
						<td style="text-align:center; width:90px;">Orgánico</td>
						<td style="text-align:center; width:90px;">Poda-Jardín</td>
						<td style="text-align:center; width:90px;">Residuos mezclados</td>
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
						<td style="color:000;">'.number_format($array_est_preguntes[$i]["bb2_p10_6"],2,",",".").' kg</td>
					</tr');
}
$mpdf->WriteHTML('</table>');
if (count($array_est_preguntes)>20){
	$mpdf->AddPage();
	$mpdf->WriteHTML('<table style="width:100%; font-size:13px; color:#444; text-align:right; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
						<tr>
							<td></td>
							<td style="text-align:center; width:90px;">Papel-cartón</td>
							<td style="text-align:center; width:90px;">Vidrio</td>
							<td style="text-align:center; width:90px;">Plástico-Envases</td>
							<td style="text-align:center; width:90px;">Orgánico</td>
							<td style="text-align:center; width:90px;">Poda-Jardín</td>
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

$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 12 · Reposición de productos fungibles (textil, cosmética y aseo) </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">¿Cuál es el volumen medio de ropa de cama y toallas en lavandería por pernoctación?</span></div>');

$mpdf->WriteHTML('<table style=" font-size:13px; color:#444; text-align:left; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">');

for($i=0; $i<count($array_est_preguntes); $i++){
	$mpdf->WriteHTML('
					<tr>
						<td style="text-align:left; padding-right:30px;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  '.$array_est_preguntes[$i]["establiment"].'</td>
						<td style="color:#000;">'. number_format($array_est_preguntes[$i]["bb2_p11_1"],2,",",".") .' kg/pernoctación</td>
					</tr>');
}
$mpdf->WriteHTML('</table>');

/**** Formulari · BB3 **/
$mpdf->AddPage();
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:18px; color:#ffa101; font-weight: normal;">BB3 · Principales <i>stakeholders</i></span></div><hr style="color:#ffa101"/>');

$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:18px; color:#ffa101; font-weight: normal;">Vector V3.1 · Trabajadores</span></div><br/>');
$mpdf->WriteHTML('<div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 1 · Comunicación con la plantilla </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">¿Cuántas actividades de comunicación realiza anualmente tu compañía para compartir los objetivos, prioridades y protocolos circulares con sus trabajadores?</span></div>');
$mpdf->WriteHTML('<table style="width:35%; font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Ponencias</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb3_p1_1"],0,",",".").'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Encuestas</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb3_p1_2"],0,",",".").'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Juegos y herramientas</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb3_p1_3"],0,",",".").'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Newsletters internas</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb3_p1_4"],0,",",".").'</td>
					</tr>
				</table>');


$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 2 · Formación continua </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">¿Qué porcentaje de trabajadores reciben anualmente algún tipo de formación específica en circularidad?</span></div>');
$mpdf->WriteHTML('<table style="width:100%; font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
					<tr>
						<td style="width:40%;"></td>
						<td style="width:15%;">Servicios centrales</td>
						<td style="width:15%;">Dirección</td>
						<td style="width:15%;">Jefaturas de departamento</td>
						<td style="width:15%;">Personal operativo</td>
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
						<td style="width:15%;">Servicios centrales</td>
						<td style="width:15%;">Dirección</td>
						<td style="width:15%;">Jefaturas de departamento</td>
						<td style="width:15%;">Personal operativo</td>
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


$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 3 · Participación real y efectiva de la plantilla </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">¿Qué mecanismos dispone tu compañía para fomentar una participación real y efectiva de la plantilla en el cumplimiento de sus objetivos circulares?</span></div>');
$bb3_p3_text = '';
if ($form["bb3_p3_1"]==1) $bb3_p3_text = "Definición de objetivos concretos por unidad o establecimiento, ";
if ($form["bb3_p3_2"]==1) $bb3_p3_text .= "Mecanismos de seguimiento de objetivos, ";
if ($form["bb3_p3_3"]==1) $bb3_p3_text .= "Sistemas de incentivos vinculados al cumplimiento de los objetivos, ";
if ($form["bb3_p3_4"]==1) $bb3_p3_text = "La compañía no dispone de este tipo de mecanismos. ";

$bb3_p3_text = substr($bb3_p3_text,0,-2) . '.';
$mpdf->WriteHTML('<div style="font-familiy:Raleway; font-size:13px; color:#000; font-weight: normal; padding-left:30px; text-align: justify; margin-top:8px;">
					<span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  '.$bb3_p3_text.'
				</div>');

$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 4 · Valoración de objetivos y resultados con la plantilla </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">¿Cuántas reuniones o sesiones de <i>team-building</i> realiza anualmente tu compañía para valorar objetivos y resultados de circularidad con sus trabajadores?</span></div>');
$mpdf->WriteHTML('<table style=" font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
					<tr>
						<td style="text-align:left; width:300px;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  En las áreas implicadas de servicios centrales</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb3_p4_1"],0,",",".").'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  En los distintos establecimientos</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb3_p4_2"],0,",",".").'</td>
					</tr>
				</table>');


$mpdf->AddPage();
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:18px; color:#ffa101; font-weight: normal;">Vector V3.2 · Proveedores</span></div><br/>');
$mpdf->WriteHTML('<div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 5 · Selección de proveedores </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">¿Qué porcentaje de la cartera de proveedores de tu compañía operan bajo un código de conducta que incluye aspectos relevantes de circularidad?</span></div>');
$mpdf->WriteHTML('<div style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal; padding-left:30px; margin-top:8px;">
					<span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Proveedores:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span style="color:#000;">'.number_format($form["bb3_p5_1"],1,",",".").'%</span>
				</div>');



$bb3_p6_text = ($form["bb3_p6_1"]==4 ? "Más de 10 al año." : ($form["bb3_p6_1"]==3 ? "Entre 5 y 10 al año." : ($form["bb3_p6_1"]==2 ? "Menos de 5 al año" : "No se organizan este tipo de sesiones.")));
$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 6 · Iniciativas de aprendizaje conjunto </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">¿Cuántas sesiones se organizan anualmente con proveedores para explorar nuevas soluciones afines a los objetivos circulares de tu compañía?</span></div>');
$mpdf->WriteHTML('<div style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal; padding-left:30px; margin-top:8px;">
					<span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  <span style="color:#000;">'.$bb3_p6_text.'</span>
				</div>');


$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 7 · Influencia sobre la cartera de proveedores </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">¿Cuántas propuestas ha cursado tu compañía a sus proveedores para introducir modificaciones y mejoras en favor de la implementación de buenas prácticas circulares?</span></div>');
$mpdf->WriteHTML('<table style="width:45%; font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Sobre los productos y servicios</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb3_p7_1"],0,",",".").'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Sobre la distribución y entrega</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb3_p7_2"],0,",",".").'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Sobre el servicio postventa</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb3_p7_3"],0,",",".").'</td>
					</tr>
				</table>');


$mpdf->AddPage();
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:18px; color:#ffa101; font-weight: normal;">Vector V3.3 · Clientes</span></div><br/>');


$mpdf->WriteHTML('<div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 8 · Comunicación con los clientes </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">¿Cuántos soportes distintos tiene activos tu compañía a disposición de los clientes para informarles sobre los objetivos y prioridades de circularidad?</span></div>');
$mpdf->WriteHTML('<table style="width:45%; font-size:13px; color:#444; text-align:left; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Folletos y carteles</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb3_p8_1"],0,",",".").'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Revistas internas</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb3_p8_2"],0,",",".").'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Recursos audiovisuales</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb3_p8_3"],0,",",".").'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Plataformas de información y reservas</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb3_p8_4"],0,",",".").'</td>
					</tr>
					<tr>
						<td style="text-align:left;"><span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Redes sociales</td>
						<td><span style="color:#000; margin-left: 30px;">'.number_format($form["bb3_p8_5"],0,",",".").'</td>
					</tr>
				</table>');


$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 9 · Instrucciones de uso y consumo de materiales y recursos para clientes </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">¿Cuántas guías y recomendaciones de uso tiene activas tu compañía a disposición de los clientes para implicarlos en la consecución de sus objetivos circulares?</span></div>');
$mpdf->WriteHTML('<table style="width:100%; font-size:13px; color:#444; text-align:center; vertical-align:top; padding:20px; padding-top:5px; padding-bottom:0px;">
					<tr>
						<td></td>
						<td>Ahorro de energía en sistemas de iluminación</td>
						<td>Ahorro de energía en sistemas de climatización</td>
						<td>Ahorro de agua en aseos y baños</td>
						<td>Recambio de toallas y ropa de cama</td>
						<td>Consumo de menaje y cubertería</td>
						<td>Servicio de bufés</td>
						<td>Separación de residuos y reciclaje</td>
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
						<td>Ahorro de energía en sistemas de iluminación</td>
						<td>Ahorro de energía en sistemas de climatización</td>
						<td>Ahorro de agua en aseos y baños</td>
						<td>Recambio de toallas y ropa de cama</td>
						<td>Consumo de menaje y cubertería</td>
						<td>Servicio de bufés</td>
						<td>Separación de residuos y reciclaje</td>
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

$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 10 · Esquema de recompensas e incentivos </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">¿Qué mecanismos dispone tu compañía para fomentar una participación real y efectiva de los clientes en el cumplimiento de sus objetivos circulares?</span></div>');
$bb3_p10_text = '';
if ($form["bb3_p10_1"]==1) $bb3_p10_text = "Obsequios, ";
if ($form["bb3_p10_2"]==1) $bb3_p10_text .= "Acceso a servicios e instalaciones no contratadas previamente, ";
if ($form["bb3_p10_3"]==1) $bb3_p10_text .= "Bonificaciones en próximas estancias, ";
if ($form["bb3_p10_4"]==1) $bb3_p10_text = "La compañía no dispone de este tipo de mecanismos. ";


$bb3_p10_text = substr($bb3_p10_text,0,-2) . '.';
$mpdf->WriteHTML('<div style="font-familiy:Raleway; font-size:13px; color:#000; font-weight: normal; padding-left:30px; text-align: justify; margin-top:8px;">
					<span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  '.$bb3_p10_text.'
				</div>');


$mpdf->WriteHTML('<br/><br/><div style=" text-align:justify;"><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Pregunta 11 · Incorporación del <i>feedback</i> de clientes </span><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">¿Cuál es, aproximadamente, el número de sugerencias o propuestas de mejora de clientes que tu compañía recoge anualmente en sus establecimientos relacionadas con la implementación de buenas prácticas circulares?</span></div>');
$mpdf->WriteHTML('<div style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal; padding-left:30px; margin-top:8px;">
					<span style="color:#ffa101; margin-left: 30px;">&#8226;</span>  Sugerencias y propuestas:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span style="color:#000;">'.number_format($form["bb3_p11_1"],0,",",".").'</span>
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
					<span style="font-size:15px; color:#000;">Contacto: <br/>
					<span style="font-size:15px; color:#444;">Tel: 971 439774</span><br/>
					<span style="font-size:15px; color:#444;">Correo electrónico:</span> <span style="color:#ffa101">info@impulsabalears.org</span><br/>
				</div><br/>
				<div style="background-color:#ffa101; width:100%; height:20px; margin-top:28px;"></div>');

$mpdf->Output('Resultados_iCIRCHOT.pdf', 'D');  
//$mpdf->Output();   
exit;
	
?>


