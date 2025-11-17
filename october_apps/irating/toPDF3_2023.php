<?php
include_once('../../config_impulsa/config_recursos.php');
include('../mpdf60/mpdf.php');


$form = $_GET["formulari"];
$conjunt = $_GET["conjunt"];

$taula_form = "irating_calc3_form";
if ($conjunt==1) $taula_form = "irating_calc_total_form";

$sql_form = $mysqli->query("select ".$taula_form.".*, taula_cnae_4.NOM_CNAE_CAST, general_ud_mesura.desc_esp,DATE_FORMAT(CAST(NOW() AS DATE),'%d-%m-%Y') as fecha
							from ".$taula_form."
							inner join taula_cnae_4 
								on taula_cnae_4.CODI = ".$taula_form.".cnae 
							inner join general_ud_mesura 
								on general_ud_mesura.id = ".$taula_form.".ud_mesura
							WHERE ".$taula_form.".id = ".$form);
$dades_form = mysqli_fetch_assoc($sql_form);

$sql_resultat = $mysqli->query("SELECT res.*, ill.desc_esp as desc_illa, mid.desc_esp as desc_mida, divi.desc_esp as desc_divisio
								FROM irating_calc3_resultat res
								INNER JOIN general_illes ill on ill.id = res.illa
								INNER JOIN general_mida mid on mid.id = res.mida
								INNER JOIN general_divisions_2018 divi on divi.id = res.sector
								WHERE form_conjunt=".$conjunt." AND id_form = ". $form);
$dades_resultat = mysqli_fetch_assoc($sql_resultat);

$sql_balears = $mysqli->query("SELECT * FROM irating_calc3_impulsa WHERE exercici = 2023 AND rati = 'ILLA' AND valor =1");
$dades_balears = mysqli_fetch_assoc($sql_balears);

$sql_illa = $mysqli->query("SELECT * FROM irating_calc3_impulsa WHERE exercici = 2023 AND rati = 'ILLA' AND valor =" .$dades_resultat["illa"]);
$dades_illa = mysqli_fetch_assoc($sql_illa);

$sql_mida = $mysqli->query("SELECT * FROM irating_calc3_impulsa WHERE exercici = 2023 AND rati = 'MIDA' AND valor =".$dades_resultat["mida"]);
$dades_mida = mysqli_fetch_assoc($sql_mida);

$sql_sector = $mysqli->query("SELECT * FROM irating_calc3_impulsa WHERE exercici = 2023 AND rati = 'SECTOR' AND valor =" .$dades_resultat["sector"]);
$dades_sector = mysqli_fetch_assoc($sql_sector);

//define('FPDF_FONTPATH','mpdf60/font/');
$mpdf=new mPDF('utf-8','A4','','','15','15','45','0');
$mpdf->autoLangToFont=true;
// 15=margin-left, 15=margin-right, 35=margin-top, 18=margin-bottom
 //$mpdf->SetFont('Raleway');

$mpdf->SetHTMLHeader('
				 <table width="100%" style="padding-bottom:50px">
					<tr>
						<td width="100%">
							<img style="margin-bottom:-20px;" src="img/banner_pdf_new.jpg"/>
							<span style="color:#ccc; font-size:8px;margin-top:-20px; ">________________________________________________________________________________________________________________________________________________________________________________</span>
						</td>
					</tr>
				</table><p></p>');
$mpdf->SetHTMLFooter('
				<table width="100%" style="font-family:Raleway; color:#ffa101; font-size:13px">
					<tr>
						<td width="33%"></td>
						<td width="33%" align="center"><img src="img/Logo_FIB.png" width="80"/></td>
						<td width="33%" style="text-align: right;">{PAGENO}</td>
					</tr>
				</table>');


$cap = ' <html><head><link rel="stylesheet" type="text/css" href="//fonts.googleapis.com/css?family=Raleway" /><style>
    body {font-family: "dejavusanscondensed";}
    </style></head>';
$mpdf->writeHTML($cap);
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:25px; color:#444; font-weight: normal;">Marcador de equilibrio financiero</span><br/><br/></div>');

$mpdf->WriteHTML('<h3 style="padding-top: 10px; padding-left: 60px; border: 0px; font-family: Georgia; color: #bdbdbd; margin: 0px 0px 0px 0px !important; text-align: left; background: url(\'//www.impulsabalears.org/images/imatges/dobles_comes.png\') 15px 0% no-repeat; background-position-x: 0%; background-size:100px"><span style="color: #bdbdbd; font-family: Georgia;"><i>Cómo se financia la inversión</i></span></h3><br/>');


$mpdf->WriteHTML('<div><p style="font-family:Raleway; font-size:13px; color:#444; text-align:justify">La capacidad empresarial de planificar nuevas inversiones e incrementar, así, las oportunidades para competir desde el impulso de la eficiencia y la innovación está estrechamente ligada al control de riesgos que efectúan las unidades y depende fuertemente de su capacidad de respuesta financiera tanto a corto como a medio plazo. ¿Estamos más endeudados que el resto de empresas que operan en nuestro territorio? ¿Somos más solventes que las unidades de nuestro tamaño? ¿Hasta qué punto nuestra autonomía financiera supera la media de nuestro sector? </span><br/><br/></div>');

/*Dades formulari*/
$mpdf->WriteHTML('<div style="background-color: #ffa101; border: none; padding:4px; color:#fff; text-align: left;margin-bottom: 0px;width: 1140px; font-family:Raleway">Datos básicos</div>');
$mpdf->WriteHTML('<table style="border:0; font-family:Raleway; font-size:12px; color:#444; vertical-align:top; padding-top:5px;">
					<tr>
						<td width="180" style="color:#ffa101;">Código CNAE:    </td>
						<td>'.$dades_form["cnae"]." - ".$dades_form["NOM_CNAE_CAST"].'</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">Trabajadores en plantilla:    </td>
						<td>'.($conjunt==0 ? $dades_form["treballadors"] : $dades_form["treballadors_1"] ).'</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">Sede social:    </td>
						<td>'.$dades_resultat["desc_illa"].'</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">Unidad de medida:    </td>
						<td>'.$dades_form["desc_esp"].'</td>
					</tr>
				</table>');

$mpdf->WriteHTML('<br/><div style="background-color: #ffa101; border: none; padding:4px; color:#fff; text-align: left;margin-bottom: 0px;width: 1140px; font-family:Raleway">Datos financieros</div>');
//$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal; padding-top:15px;">Del balance</span><br/></div>');
$mpdf->WriteHTML('<table style="border:0; font-family:Raleway; font-size:12px; color:#444; vertical-align:top; padding-top:10px;">
					<tr>
						<td  style="font-familiy:Raleway; font-size:12px; color:#ffa101; font-weight: normal;">Del balance</td>
						<td width="100" style="color:#ffa101; text-align:center">2021</td>
						<td width="100" style="color:#ffa101; text-align:center">2020</td>
						<td width="100" style="color:#ffa101; text-align:center">2019</td>
						<td width="100" style="color:#ffa101; text-align:center">2018</td>
						<td width="100" style="color:#ffa101; text-align:center">2017</td>
					</tr>
					<tr>
						<td width="210" style="padding-bottom:5px; padding-top:10px;">Activo no corriente:    </td>
						<td style="padding-bottom:5px; padding-top:10px; text-align:center">'.(is_null($dades_form["actiu_no_corr_1"]) ? '-' : number_format($dades_form["actiu_no_corr_1"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:10px; text-align:center">'.(is_null($dades_form["actiu_no_corr_2"]) ? '-' : number_format($dades_form["actiu_no_corr_2"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:10px; text-align:center">'.(is_null($dades_form["actiu_no_corr_3"]) ? '-' : number_format($dades_form["actiu_no_corr_3"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:10px; text-align:center">'.(is_null($dades_form["actiu_no_corr_4"]) ? '-' : number_format($dades_form["actiu_no_corr_4"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:10px; text-align:center">'.(is_null($dades_form["actiu_no_corr_5"]) ? '-' : number_format($dades_form["actiu_no_corr_5"],2,",",".")).'</td>
					</tr>
					<tr>
						<td width="160" style="padding-bottom:5px; padding-top:5px;">Activo corriente:    </td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["actiu_corr_1"]) ? '-' : number_format($dades_form["actiu_corr_1"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["actiu_corr_2"]) ? '-' : number_format($dades_form["actiu_corr_2"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["actiu_corr_3"]) ? '-' : number_format($dades_form["actiu_corr_3"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["actiu_corr_4"]) ? '-' : number_format($dades_form["actiu_corr_4"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["actiu_corr_5"]) ? '-' : number_format($dades_form["actiu_corr_5"],2,",",".")).'</td>
					</tr>
					<tr>
						<td width="160" style="padding-bottom:5px; padding-top:5px;">Deudores y otras cuentas a cobrar:</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["deutors_com_1"]) ? '-' : number_format($dades_form["deutors_com_1"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["deutors_com_2"]) ? '-' : number_format($dades_form["deutors_com_2"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["deutors_com_3"]) ? '-' : number_format($dades_form["deutors_com_3"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["deutors_com_4"]) ? '-' : number_format($dades_form["deutors_com_4"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["deutors_com_5"]) ? '-' : number_format($dades_form["deutors_com_5"],2,",",".")).'</td>
					</tr>
					<tr>
						<td style="padding-bottom:5px; padding-top:5px;">Patrimonio neto:    </td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["patrimoni_net_1"]) ? '-' : number_format($dades_form["patrimoni_net_1"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["patrimoni_net_2"]) ? '-' : number_format($dades_form["patrimoni_net_2"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["patrimoni_net_3"]) ? '-' : number_format($dades_form["patrimoni_net_3"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["patrimoni_net_4"]) ? '-' : number_format($dades_form["patrimoni_net_4"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["patrimoni_net_5"]) ? '-' : number_format($dades_form["patrimoni_net_5"],2,",",".")).'</td>
					</tr>
					<tr>
						<td style="padding-bottom:5px; padding-top:5px;">Pasivo no corriente:    </td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["passiu_no_corr_1"]) ? '-' : number_format($dades_form["passiu_no_corr_1"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["passiu_no_corr_2"]) ? '-' : number_format($dades_form["passiu_no_corr_2"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["passiu_no_corr_3"]) ? '-' : number_format($dades_form["passiu_no_corr_3"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["passiu_no_corr_4"]) ? '-' : number_format($dades_form["passiu_no_corr_4"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["passiu_no_corr_5"]) ? '-' : number_format($dades_form["passiu_no_corr_5"],2,",",".")).'</td>
					</tr>
					<tr>
						<td style="padding-bottom:5px; padding-top:5px;">Deudas a largo plazo:    </td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["deutes_llarg_1"]) ? '-' : number_format($dades_form["deutes_llarg_1"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["deutes_llarg_2"]) ? '-' : number_format($dades_form["deutes_llarg_2"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["deutes_llarg_3"]) ? '-' : number_format($dades_form["deutes_llarg_3"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["deutes_llarg_4"]) ? '-' : number_format($dades_form["deutes_llarg_4"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["deutes_llarg_5"]) ? '-' : number_format($dades_form["deutes_llarg_5"],2,",",".")).'</td>
					</tr>
					<tr>
						<td style="padding-bottom:5px; padding-top:5px;">Deudas a l/p empresas del grupo:    </td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["deutes_llarg_emp_1"]) ? '-' : number_format($dades_form["deutes_llarg_emp_1"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["deutes_llarg_emp_2"]) ? '-' : number_format($dades_form["deutes_llarg_emp_2"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["deutes_llarg_emp_3"]) ? '-' : number_format($dades_form["deutes_llarg_emp_3"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["deutes_llarg_emp_4"]) ? '-' : number_format($dades_form["deutes_llarg_emp_4"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["deutes_llarg_emp_5"]) ? '-' : number_format($dades_form["deutes_llarg_emp_5"],2,",",".")).'</td>
					</tr>
					<tr>
						<td style="padding-bottom:5px; padding-top:5px;">Pasivo corriente:    </td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["passiu_corr_1"]) ? '-' : number_format($dades_form["passiu_corr_1"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["passiu_corr_2"]) ? '-' : number_format($dades_form["passiu_corr_2"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["passiu_corr_3"]) ? '-' : number_format($dades_form["passiu_corr_3"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["passiu_corr_4"]) ? '-' : number_format($dades_form["passiu_corr_4"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["passiu_corr_5"]) ? '-' : number_format($dades_form["passiu_corr_5"],2,",",".")).'</td>
					</tr>
					<tr>
						<td style="padding-bottom:5px; padding-top:5px;">Deudas a corto plazo:    </td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["deutes_curt_1"]) ? '-' : number_format($dades_form["deutes_curt_1"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["deutes_curt_2"]) ? '-' : number_format($dades_form["deutes_curt_2"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["deutes_curt_3"]) ? '-' : number_format($dades_form["deutes_curt_3"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["deutes_curt_4"]) ? '-' : number_format($dades_form["deutes_curt_4"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["deutes_curt_5"]) ? '-' : number_format($dades_form["deutes_curt_5"],2,",",".")).'</td>
					</tr>
					<tr>
						<td style="padding-bottom:10px; padding-top:5px;">Deudas a c/p empresas del grupo:    </td>
						<td style="padding-bottom:10px; padding-top:5px; text-align:center">'.(is_null($dades_form["deutes_curt_emp_1"]) ? '-' : number_format($dades_form["deutes_curt_emp_1"],2,",",".")).'</td>
						<td style="padding-bottom:10px; padding-top:5px; text-align:center">'.(is_null($dades_form["deutes_curt_emp_2"]) ? '-' : number_format($dades_form["deutes_curt_emp_2"],2,",",".")).'</td>
						<td style="padding-bottom:10px; padding-top:5px; text-align:center">'.(is_null($dades_form["deutes_curt_emp_3"]) ? '-' : number_format($dades_form["deutes_curt_emp_3"],2,",",".")).'</td>
						<td style="padding-bottom:10px; padding-top:5px; text-align:center">'.(is_null($dades_form["deutes_curt_emp_4"]) ? '-' : number_format($dades_form["deutes_curt_emp_4"],2,",",".")).'</td>
						<td style="padding-bottom:10px; padding-top:5px; text-align:center">'.(is_null($dades_form["deutes_curt_emp_5"]) ? '-' : number_format($dades_form["deutes_curt_emp_5"],2,",",".")).'</td>
					</tr>
				</table>');
//$mpdf->AddPage();
//$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:12px; color:#ffa101; font-weight: normal; margin-left:5px;">De la cuenta de pérdidas y ganancias</span><br/></div>');
$mpdf->WriteHTML('<table style="border:0; font-family:Raleway; font-size:12px; color:#444; vertical-align:top">
					<tr>
						<td  style="font-familiy:Raleway; font-size:12px; color:#ffa101; font-weight: normal;" colspan="6">De la cuenta de pérdidas y ganancias</td>
					</tr>
					<tr>
						<td width="210" style="padding-bottom:5px; padding-top:10px;">Importe neto de la cifra de negocios:    </td>
						<td width="100" style="padding-bottom:5px; padding-top:10px; text-align:center">'.(is_null($dades_form["import_net_1"]) ? '-' : number_format($dades_form["import_net_1"],2,",",".")).'</td>
						<td width="100" style="padding-bottom:5px; padding-top:10px; text-align:center">'.(is_null($dades_form["import_net_2"]) ? '-' : number_format($dades_form["import_net_2"],2,",",".")).'</td>
						<td width="100" style="padding-bottom:5px; padding-top:10px; text-align:center">'.(is_null($dades_form["import_net_3"]) ? '-' : number_format($dades_form["import_net_3"],2,",",".")).'</td>
						<td width="100" style="padding-bottom:5px; padding-top:10px; text-align:center">'.(is_null($dades_form["import_net_4"]) ? '-' : number_format($dades_form["import_net_4"],2,",",".")).'</td>
						<td width="100" style="padding-bottom:5px; padding-top:10px; text-align:center">'.(is_null($dades_form["import_net_5"]) ? '-' : number_format($dades_form["import_net_5"],2,",",".")).'</td>
					</tr>
					<tr>
						<td width="210" style="padding-bottom:5px; padding-top:5px;">Otros ingresos de explotación:    </td>
						<td width="100" style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["altres_ingresos_1"]) ? '-' : number_format($dades_form["altres_ingresos_1"],2,",",".")).'</td>
						<td width="100" style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["altres_ingresos_2"]) ? '-' : number_format($dades_form["altres_ingresos_2"],2,",",".")).'</td>
						<td width="100" style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["altres_ingresos_3"]) ? '-' : number_format($dades_form["altres_ingresos_3"],2,",",".")).'</td>
						<td width="100" style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["altres_ingresos_4"]) ? '-' : number_format($dades_form["altres_ingresos_4"],2,",",".")).'</td>
						<td width="100" style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["altres_ingresos_5"]) ? '-' : number_format($dades_form["altres_ingresos_5"],2,",",".")).'</td>
					</tr>
					<tr>
						<td style="padding-bottom:5px; padding-top:5px;">Amortizaciones de inmovilizado:    </td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["amort_immo_1"]) ? '-' : number_format($dades_form["amort_immo_1"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["amort_immo_2"]) ? '-' : number_format($dades_form["amort_immo_2"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["amort_immo_3"]) ? '-' : number_format($dades_form["amort_immo_3"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px;text-align:center">'.(is_null($dades_form["amort_immo_4"]) ? '-' : number_format($dades_form["amort_immo_4"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["amort_immo_5"]) ? '-' : number_format($dades_form["amort_immo_5"],2,",",".")).'</td>
					</tr>
					<tr>
						<td style="padding-bottom:5px; padding-top:5px;">Resultado del ejercicio:    </td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["resultat_exercici_1"]) ? '-' : number_format($dades_form["resultat_exercici_1"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["resultat_exercici_2"]) ? '-' : number_format($dades_form["resultat_exercici_2"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["resultat_exercici_3"]) ? '-' : number_format($dades_form["resultat_exercici_3"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["resultat_exercici_4"]) ? '-' : number_format($dades_form["resultat_exercici_4"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["resultat_exercici_5"]) ? '-' : number_format($dades_form["resultat_exercici_5"],2,",",".")).'</td>
					</tr>
				</table>');


//$mpdf->AddPage(); // margin footer);
/*Datos básicos*/
/*$mpdf->WriteHTML('<div style="margin-top:150px;"><span style="font-familiy:Raleway; font-size:15px;  color:#ffa101; font-weight: normal;">Datos básicos</span><br/></div>');

$mpdf->WriteHTML('<div style="padding-top:15px"><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal"><span style="color: #ffa101;">•&nbsp;</span>Sector de actividad: '.$dades_resultat["desc_divisio"].'</span> <br/>
<span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"><span style="color: #ffa101;">•&nbsp;</span>Tamaño empresarial: '.$dades_resultat["desc_mida"].'</span><br/>
<span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"><span style="color: #ffa101;">•&nbsp;</span>Territorio: '.$dades_resultat["desc_illa"].'</span><br/></div><br/><br/>');*/


$mpdf->AddPage(); // margin footer);

/*Taula de resultats*/
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:15px;  color:#ffa101; font-weight: normal;">Resultados</span><br/></div>');

$mpdf->WriteHTML('<p style="font-family:Raleway; font-size:13px; color:#444; text-align:justify">Evalúa como usuario de <span style="color:#ffa101">i|rating</span> la capacidad de planificar nuevas inversiones de tu empresa comparándola con los valores medios correspondientes a tu ámbito de actuación más próximo.</p>');
$mpdf->WriteHTML('<p style="font-family:Raleway; font-size:13px; color:#444; text-align:justify"><span style="color:#ffa101;">Sector de actividad:</span> '.$dades_resultat["desc_divisio"].'<br/><span style="color:#ffa101;">Tamaño empresarial:</span> '.$dades_resultat["desc_mida"].' · <span style="color:#ffa101;">Territorio:</span> '.$dades_resultat["desc_illa"].'</p>');
$mpdf->WriteHTML('<div style="width:100%;padding-top:0px;">
					<div style="float: left;width:140px; padding-top:20px;"><img src="img/3_'.$form.'/taula_resultats_noms_defs.png" style="width:137.35px" /></div>
					<div style="float: right;width:530px; text-align:left; "><img src="img/3_'.$form.'/taula_resultats.png" style="width:520px;" /></div>
					<div style="clear: both; margin: 0pt; padding: 0pt; "></div>
				</div><br/>');
$mpdf->AddPage(); 
/*Gràfic temporal */
if (!is_null($dades_resultat['endeutament_2']) || !is_null($dades_resultat['endeutament_3']) || !is_null($dades_resultat['endeutament_4']) || !is_null($dades_resultat['endeutament_5'])){
/*Endeutament*/
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Endeudamiento</span><br/></div>');
$mpdf->WriteHTML('<div style="width:700px;">
					<div style="float: left;width:330px; padding-top:20px;padding-right:20px;">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family:Raleway; border:1px #solid #444;">
									 Comparación por sector de actividad
								</p>
							</center>
							<center><img src="img/3_'.$form.'/endeutament_sector.png" style="width:330px" /></center>
							
						  <table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["endeutament_5"]) ? '-' : number_format($dades_resultat["endeutament_5"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["endeutament_4"]) ? '-' : number_format($dades_resultat["endeutament_4"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["endeutament_3"]) ? '-' : number_format($dades_resultat["endeutament_3"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["endeutament_2"]) ? '-' : number_format($dades_resultat["endeutament_2"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["endeutament_1"]) ? '-' : number_format($dades_resultat["endeutament_1"],2,',','.')) .'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_sector["endeutament_5"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_sector["endeutament_4"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_sector["endeutament_3"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_sector["endeutament_2"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_sector["endeutament_1"],2,',','.').'</span>
								</td>
							</tr>
						  </table>
						</div>
					</div>
					<div style="float: right;width:330px; text-align:left; padding-top:20px; ">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family:Raleway; border:1px #solid #444;">
									 Comparación por tamaño empresarial
								</p>
							</center>
							<center><img src="img/3_'.$form.'/endeutament_mida.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["endeutament_5"]) ? '-' : number_format($dades_resultat["endeutament_5"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["endeutament_4"]) ? '-' : number_format($dades_resultat["endeutament_4"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["endeutament_3"]) ? '-' : number_format($dades_resultat["endeutament_3"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["endeutament_2"]) ? '-' : number_format($dades_resultat["endeutament_2"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["endeutament_1"]) ? '-' : number_format($dades_resultat["endeutament_1"],2,',','.')) .'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'. (is_null($dades_mida["endeutament_5"]) ? '-' : number_format($dades_mida["endeutament_5"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'. (is_null($dades_mida["endeutament_4"]) ? '-' : number_format($dades_mida["endeutament_4"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'. (is_null($dades_mida["endeutament_3"]) ? '-' : number_format($dades_mida["endeutament_3"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'. (is_null($dades_mida["endeutament_2"]) ? '-' : number_format($dades_mida["endeutament_2"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'. (is_null($dades_mida["endeutament_1"]) ? '-' : number_format($dades_mida["endeutament_1"],2,',','.')) .'</span>
								</td>
							</tr>
						  </table>
						  </div>
						  
						</div>
					</div>
					<div style="clear: both; margin: 0pt; padding: 0pt; "></div>
					<p></p>
				</div>');
$mpdf->WriteHTML('<div style="width:700px;">
					<div style="float: left;width:330px; padding-top:20px;padding-right:20px;">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family:Raleway; border:1px #solid #444;">
									 Comparación por territorio
								</p>
							</center>
							<center><img src="img/3_'.$form.'/endeutament_illa.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["endeutament_5"]) ? '-' : number_format($dades_resultat["endeutament_5"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["endeutament_4"]) ? '-' : number_format($dades_resultat["endeutament_4"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["endeutament_3"]) ? '-' : number_format($dades_resultat["endeutament_3"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["endeutament_2"]) ? '-' : number_format($dades_resultat["endeutament_2"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["endeutament_1"]) ? '-' : number_format($dades_resultat["endeutament_1"],2,',','.')) .'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'. (is_null($dades_illa["endeutament_5"]) ? '-' : number_format($dades_illa["endeutament_5"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'. (is_null($dades_illa["endeutament_4"]) ? '-' : number_format($dades_illa["endeutament_4"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'. (is_null($dades_illa["endeutament_3"]) ? '-' : number_format($dades_illa["endeutament_3"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'. (is_null($dades_illa["endeutament_2"]) ? '-' : number_format($dades_illa["endeutament_2"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'. (is_null($dades_illa["endeutament_1"]) ? '-' : number_format($dades_illa["endeutament_1"],2,',','.')) .'</span>
								</td>
							</tr>
						  </table>
						  </div>
					</div>
					<div style="float: right;width:330px; text-align:left; padding-top:20px; ">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family:Raleway; border:1px #solid #444;">
									 Comparación respecto Balears
								</p>
							</center>
							<center><img src="img/3_'.$form.'/endeutament_balears.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["endeutament_5"]) ? '-' : number_format($dades_resultat["endeutament_5"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["endeutament_4"]) ? '-' : number_format($dades_resultat["endeutament_4"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["endeutament_3"]) ? '-' : number_format($dades_resultat["endeutament_3"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["endeutament_2"]) ? '-' : number_format($dades_resultat["endeutament_2"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["endeutament_1"]) ? '-' : number_format($dades_resultat["endeutament_1"],2,',','.')) .'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'. (is_null($dades_balears["endeutament_5"]) ? '-' : number_format($dades_balears["endeutament_5"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'. (is_null($dades_balears["endeutament_4"]) ? '-' : number_format($dades_balears["endeutament_4"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'. (is_null($dades_balears["endeutament_3"]) ? '-' : number_format($dades_balears["endeutament_3"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'. (is_null($dades_balears["endeutament_2"]) ? '-' : number_format($dades_balears["endeutament_2"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'. (is_null($dades_balears["endeutament_1"]) ? '-' : number_format($dades_balears["endeutament_1"],2,',','.')) .'</span>
								</td>
							</tr>
						  </table>
						  </div>
						</div>
					</div>
					<div style="clear: both; margin: 0pt; padding: 0pt; "></div>
					<p></p>
				</div>');
$mpdf->AddPage();
/*Solvència*/
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Solvencia</span><br/></div>');
$mpdf->WriteHTML('<div style="width:700px;">
					<div style="float: left;width:330px; padding-top:20px;padding-right:20px;">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family:Raleway; border:1px #solid #444;">
									 Comparación por sector de actividad
								</p>
							</center>
							<center><img src="img/3_'.$form.'/solvencia_sector.png" style="width:330px" /></center>
							
						  <table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["solvencia_5"]) ? '-' : number_format($dades_resultat["solvencia_5"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["solvencia_4"]) ? '-' : number_format($dades_resultat["solvencia_4"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["solvencia_3"]) ? '-' : number_format($dades_resultat["solvencia_3"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["solvencia_2"]) ? '-' : number_format($dades_resultat["solvencia_2"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["solvencia_1"]) ? '-' : number_format($dades_resultat["solvencia_1"],2,',','.')) .'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'. (is_null($dades_sector["solvencia_5"]) ? '-' : number_format($dades_sector["solvencia_5"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'. (is_null($dades_sector["solvencia_4"]) ? '-' : number_format($dades_sector["solvencia_4"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'. (is_null($dades_sector["solvencia_3"]) ? '-' : number_format($dades_sector["solvencia_3"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'. (is_null($dades_sector["solvencia_2"]) ? '-' : number_format($dades_sector["solvencia_2"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'. (is_null($dades_sector["solvencia_1"]) ? '-' : number_format($dades_sector["solvencia_1"],2,',','.')) .'</span>
								</td>
							</tr>
						  </table>
						</div>
					</div>
					<div style="float: right;width:330px; text-align:left; padding-top:20px; ">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family:Raleway; border:1px #solid #444;">
									 Comparación por tamaño empresarial
								</p>
							</center>
							<center><img src="img/3_'.$form.'/solvencia_mida.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["solvencia_5"]) ? '-' : number_format($dades_resultat["solvencia_5"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["solvencia_4"]) ? '-' : number_format($dades_resultat["solvencia_4"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["solvencia_3"]) ? '-' : number_format($dades_resultat["solvencia_3"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["solvencia_2"]) ? '-' : number_format($dades_resultat["solvencia_2"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["solvencia_1"]) ? '-' : number_format($dades_resultat["solvencia_1"],2,',','.')) .'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'. (is_null($dades_mida["solvencia_5"]) ? '-' : number_format($dades_mida["solvencia_5"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'. (is_null($dades_mida["solvencia_4"]) ? '-' : number_format($dades_mida["solvencia_4"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'. (is_null($dades_mida["solvencia_3"]) ? '-' : number_format($dades_mida["solvencia_3"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'. (is_null($dades_mida["solvencia_2"]) ? '-' : number_format($dades_mida["solvencia_2"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'. (is_null($dades_mida["solvencia_1"]) ? '-' : number_format($dades_mida["solvencia_1"],2,',','.')) .'</span>
								</td>
							</tr>
						  </table>
						  </div>
						  
						</div>
					</div>
					<div style="clear: both; margin: 0pt; padding: 0pt; "></div>
					<p></p>
				</div>');
$mpdf->WriteHTML('<div style="width:700px;">
					<div style="float: left;width:330px; padding-top:20px;padding-right:20px;">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family:Raleway; border:1px #solid #444;">
									 Comparación por territorio
								</p>
							</center>
							<center><img src="img/3_'.$form.'/solvencia_illa.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["solvencia_5"]) ? '-' : number_format($dades_resultat["solvencia_5"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["solvencia_4"]) ? '-' : number_format($dades_resultat["solvencia_4"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["solvencia_3"]) ? '-' : number_format($dades_resultat["solvencia_3"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["solvencia_2"]) ? '-' : number_format($dades_resultat["solvencia_2"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["solvencia_1"]) ? '-' : number_format($dades_resultat["solvencia_1"],2,',','.')) .'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'. (is_null($dades_illa["solvencia_5"]) ? '-' : number_format($dades_illa["solvencia_5"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_illa["solvencia_4"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'. (is_null($dades_illa["solvencia_3"]) ? '-' : number_format($dades_illa["solvencia_3"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'. (is_null($dades_illa["solvencia_2"]) ? '-' : number_format($dades_illa["solvencia_2"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'. (is_null($dades_illa["solvencia_1"]) ? '-' : number_format($dades_illa["solvencia_1"],2,',','.')) .'</span>
								</td>
							</tr>
						  </table>
						  </div>
					</div>
					<div style="float: right;width:330px; text-align:left; padding-top:20px; ">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family:Raleway; border:1px #solid #444;">
									 Comparación respecto Balears
								</p>
							</center>
							<center><img src="img/3_'.$form.'/solvencia_balears.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["solvencia_5"]) ? '-' : number_format($dades_resultat["solvencia_5"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["solvencia_4"]) ? '-' : number_format($dades_resultat["solvencia_4"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["solvencia_3"]) ? '-' : number_format($dades_resultat["solvencia_3"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px; text-align:center;">'. (is_null($dades_resultat["solvencia_2"]) ? '-' : number_format($dades_resultat["solvencia_2"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["solvencia_1"]) ? '-' : number_format($dades_resultat["solvencia_1"],2,',','.')) .'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'. (is_null($dades_balears["solvencia_5"]) ? '-' : number_format($dades_balears["solvencia_5"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'. (is_null($dades_balears["solvencia_4"]) ? '-' : number_format($dades_balears["solvencia_4"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'. (is_null($dades_balears["solvencia_3"]) ? '-' : number_format($dades_balears["solvencia_3"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'. (is_null($dades_balears["solvencia_2"]) ? '-' : number_format($dades_balears["solvencia_2"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'. (is_null($dades_balears["solvencia_1"]) ? '-' : number_format($dades_balears["solvencia_1"],2,',','.')) .'</span>
								</td>
							</tr>
						  </table>
						  </div>
						</div>
					</div>
					<div style="clear: both; margin: 0pt; padding: 0pt; "></div>
					<p></p>
				</div>');
$mpdf->AddPage();
/*Liquiditat*/
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Liquidez</span><br/></div>');
$mpdf->WriteHTML('<div style="width:700px;">
					<div style="float: left;width:330px; padding-top:20px;padding-right:20px;">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family:Raleway; border:1px #solid #444;">
									 Comparación por sector de actividad
								</p>
							</center>
							<center><img src="img/3_'.$form.'/liquiditat_sector.png" style="width:330px" /></center>
							
						  <table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["liquiditat_5"]) ? '-' : number_format($dades_resultat["liquiditat_5"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["liquiditat_4"]) ? '-' : number_format($dades_resultat["liquiditat_4"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["liquiditat_3"]) ? '-' : number_format($dades_resultat["liquiditat_3"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["liquiditat_2"]) ? '-' : number_format($dades_resultat["liquiditat_2"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["liquiditat_1"]) ? '-' : number_format($dades_resultat["liquiditat_1"],2,',','.')) .'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_sector["liquiditat_5"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_sector["liquiditat_4"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_sector["liquiditat_3"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_sector["liquiditat_2"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_sector["liquiditat_1"],2,',','.').'</span>
								</td>
							</tr>
						  </table>
						</div>
					</div>
					<div style="float: right;width:330px; text-align:left; padding-top:20px; ">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family:Raleway; border:1px #solid #444;">
									 Comparación por tamaño empresarial
								</p>
							</center>
							<center><img src="img/3_'.$form.'/liquiditat_mida.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["liquiditat_5"]) ? '-' : number_format($dades_resultat["liquiditat_5"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["liquiditat_4"]) ? '-' : number_format($dades_resultat["liquiditat_4"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["liquiditat_3"]) ? '-' : number_format($dades_resultat["liquiditat_3"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["liquiditat_2"]) ? '-' : number_format($dades_resultat["liquiditat_2"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["liquiditat_1"]) ? '-' : number_format($dades_resultat["liquiditat_1"],2,',','.')) .'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_mida["liquiditat_5"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_mida["liquiditat_4"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_mida["liquiditat_3"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_mida["liquiditat_2"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_mida["liquiditat_1"],2,',','.').'</span>
								</td>
							</tr>
						  </table>
						  </div>
						  
						</div>
					</div>
					<div style="clear: both; margin: 0pt; padding: 0pt; "></div>
					<p></p>
				</div>');
$mpdf->WriteHTML('<div style="width:700px;">
					<div style="float: left;width:330px; padding-top:20px;padding-right:20px;">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family:Raleway; border:1px #solid #444;">
									 Comparación por territorio
								</p>
							</center>
							<center><img src="img/3_'.$form.'/liquiditat_illa.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["liquiditat_5"]) ? '-' : number_format($dades_resultat["liquiditat_5"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["liquiditat_4"]) ? '-' : number_format($dades_resultat["liquiditat_4"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["liquiditat_3"]) ? '-' : number_format($dades_resultat["liquiditat_3"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["liquiditat_2"]) ? '-' : number_format($dades_resultat["liquiditat_2"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["liquiditat_1"]) ? '-' : number_format($dades_resultat["liquiditat_1"],2,',','.')) .'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_illa["liquiditat_5"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_illa["liquiditat_4"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_illa["liquiditat_3"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_illa["liquiditat_2"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_illa["liquiditat_1"],2,',','.').'</span>
								</td>
							</tr>
						  </table>
						  </div>
					</div>
					<div style="float: right;width:330px; text-align:left; padding-top:20px; ">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family:Raleway; border:1px #solid #444;">
									 Comparación respecto Balears
								</p>
							</center>
							<center><img src="img/3_'.$form.'/liquiditat_balears.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["liquiditat_5"]) ? '-' : number_format($dades_resultat["liquiditat_5"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["liquiditat_4"]) ? '-' : number_format($dades_resultat["liquiditat_4"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["liquiditat_3"]) ? '-' : number_format($dades_resultat["liquiditat_3"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["liquiditat_2"]) ? '-' : number_format($dades_resultat["liquiditat_2"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["liquiditat_1"]) ? '-' : number_format($dades_resultat["liquiditat_1"],2,',','.')) .'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_balears["liquiditat_5"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_balears["liquiditat_4"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_balears["liquiditat_3"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_balears["liquiditat_2"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_balears["liquiditat_1"],2,',','.').'</span>
								</td>
							</tr>
						  </table>
						  </div>
						</div>
					</div>
					<div style="clear: both; margin: 0pt; padding: 0pt; "></div>
					<p></p>
				</div>');
$mpdf->AddPage();
/*Fons de maniobra*/
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Fondo de maniobra</span><br/></div>');
$mpdf->WriteHTML('<div style="width:700px;">
					<div style="float: left;width:330px; padding-top:20px;padding-right:20px;">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family:Raleway; border:1px #solid #444;">
									 Comparación por sector de actividad
								</p>
							</center>
							<center><img src="img/3_'.$form.'/fons_maniobra_sector.png" style="width:330px" /></center>
							
						  <table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["fons_maniobra_5"]) ? '-' : number_format($dades_resultat["fons_maniobra_5"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["fons_maniobra_4"]) ? '-' : number_format($dades_resultat["fons_maniobra_4"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["fons_maniobra_3"]) ? '-' : number_format($dades_resultat["fons_maniobra_3"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["fons_maniobra_2"]) ? '-' : number_format($dades_resultat["fons_maniobra_2"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["fons_maniobra_1"]) ? '-' : number_format($dades_resultat["fons_maniobra_1"],2,',','.')) .'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_sector["fons_maniobra_5"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_sector["fons_maniobra_4"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_sector["fons_maniobra_3"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_sector["fons_maniobra_2"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_sector["fons_maniobra_1"],2,',','.').'</span>
								</td>
							</tr>
						  </table>
						</div>
					</div>
					<div style="float: right;width:330px; text-align:left; padding-top:20px; ">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family:Raleway; border:1px #solid #444;">
									 Comparación por tamaño empresarial
								</p>
							</center>
							<center><img src="img/3_'.$form.'/fons_maniobra_mida.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["fons_maniobra_5"]) ? '-' : number_format($dades_resultat["fons_maniobra_5"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["fons_maniobra_4"]) ? '-' : number_format($dades_resultat["fons_maniobra_4"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["fons_maniobra_3"]) ? '-' : number_format($dades_resultat["fons_maniobra_3"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["fons_maniobra_2"]) ? '-' : number_format($dades_resultat["fons_maniobra_2"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["fons_maniobra_1"]) ? '-' : number_format($dades_resultat["fons_maniobra_1"],2,',','.')) .'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_mida["fons_maniobra_5"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_mida["fons_maniobra_4"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_mida["fons_maniobra_3"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_mida["fons_maniobra_2"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_mida["fons_maniobra_1"],2,',','.').'</span>
								</td>
							</tr>
						  </table>
						  </div>
						  
						</div>
					</div>
					<div style="clear: both; margin: 0pt; padding: 0pt; "></div>
					<p></p>
				</div>');
$mpdf->WriteHTML('<div style="width:700px;">
					<div style="float: left;width:330px; padding-top:20px;padding-right:20px;">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family:Raleway; border:1px #solid #444;">
									 Comparación por territorio
								</p>
							</center>
							<center><img src="img/3_'.$form.'/fons_maniobra_illa.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["fons_maniobra_5"]) ? '-' : number_format($dades_resultat["fons_maniobra_5"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["fons_maniobra_4"]) ? '-' : number_format($dades_resultat["fons_maniobra_4"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["fons_maniobra_3"]) ? '-' : number_format($dades_resultat["fons_maniobra_3"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["fons_maniobra_2"]) ? '-' : number_format($dades_resultat["fons_maniobra_2"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["fons_maniobra_1"]) ? '-' : number_format($dades_resultat["fons_maniobra_1"],2,',','.')) .'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_illa["fons_maniobra_5"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_illa["fons_maniobra_4"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_illa["fons_maniobra_3"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_illa["fons_maniobra_2"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_illa["fons_maniobra_1"],2,',','.').'</span>
								</td>
							</tr>
						  </table>
						  </div>
					</div>
					<div style="float: right;width:330px; text-align:left; padding-top:20px; ">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family:Raleway; border:1px #solid #444;">
									 Comparación respecto Balears
								</p>
							</center>
							<center><img src="img/3_'.$form.'/fons_maniobra_balears.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["fons_maniobra_5"]) ? '-' : number_format($dades_resultat["fons_maniobra_5"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["fons_maniobra_4"]) ? '-' : number_format($dades_resultat["fons_maniobra_4"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["fons_maniobra_3"]) ? '-' : number_format($dades_resultat["fons_maniobra_3"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["fons_maniobra_2"]) ? '-' : number_format($dades_resultat["fons_maniobra_2"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["fons_maniobra_1"]) ? '-' : number_format($dades_resultat["fons_maniobra_1"],2,',','.')) .'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_balears["fons_maniobra_5"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_balears["fons_maniobra_4"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_balears["fons_maniobra_3"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_balears["fons_maniobra_2"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_balears["fons_maniobra_1"],2,',','.').'</span>
								</td>
							</tr>
						  </table>
						  </div>
						</div>
					</div>
					<div style="clear: both; margin: 0pt; padding: 0pt; "></div>
					<p></p>
				</div>');
$mpdf->AddPage();
/*Cobertura del deute*/
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Cobertura de la deuda</span><br/></div>');
$mpdf->WriteHTML('<div style="width:700px;">
					<div style="float: left;width:330px; padding-top:20px;padding-right:20px;">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family:Raleway; border:1px #solid #444;">
									 Comparación por sector de actividad
								</p>
							</center>
							<center><img src="img/3_'.$form.'/cobertura_deute_sector.png" style="width:330px" /></center>
							
						  <table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobertura_deute_5"]) ? '-' : number_format($dades_resultat["cobertura_deute_5"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobertura_deute_4"]) ? '-' : number_format($dades_resultat["cobertura_deute_4"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobertura_deute_3"]) ? '-' : number_format($dades_resultat["cobertura_deute_3"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobertura_deute_2"]) ? '-' : number_format($dades_resultat["cobertura_deute_2"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobertura_deute_1"]) ? '-' : number_format($dades_resultat["cobertura_deute_1"],2,',','.')) .'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_sector["cobertura_deute_5"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_sector["cobertura_deute_4"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_sector["cobertura_deute_3"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_sector["cobertura_deute_2"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_sector["cobertura_deute_1"],2,',','.').'</span>
								</td>
							</tr>
						  </table>
						</div>
					</div>
					<div style="float: right;width:330px; text-align:left; padding-top:20px; ">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family:Raleway; border:1px #solid #444;">
									 Comparación por tamaño empresarial
								</p>
							</center>
							<center><img src="img/3_'.$form.'/cobertura_deute_mida.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobertura_deute_5"]) ? '-' : number_format($dades_resultat["cobertura_deute_5"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobertura_deute_4"]) ? '-' : number_format($dades_resultat["cobertura_deute_4"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobertura_deute_3"]) ? '-' : number_format($dades_resultat["cobertura_deute_3"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobertura_deute_2"]) ? '-' : number_format($dades_resultat["cobertura_deute_2"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobertura_deute_1"]) ? '-' : number_format($dades_resultat["cobertura_deute_1"],2,',','.')) .'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_mida["cobertura_deute_5"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_mida["cobertura_deute_4"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_mida["cobertura_deute_3"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_mida["cobertura_deute_2"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_mida["cobertura_deute_1"],2,',','.').'</span>
								</td>
							</tr>
						  </table>
						  </div>
						  
						</div>
					</div>
					<div style="clear: both; margin: 0pt; padding: 0pt; "></div>
					<p></p>
				</div>');
$mpdf->WriteHTML('<div style="width:700px;">
					<div style="float: left;width:330px; padding-top:20px;padding-right:20px;">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family:Raleway; border:1px #solid #444;">
									 Comparación por territorio
								</p>
							</center>
							<center><img src="img/3_'.$form.'/cobertura_deute_illa.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobertura_deute_5"]) ? '-' : number_format($dades_resultat["cobertura_deute_5"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobertura_deute_4"]) ? '-' : number_format($dades_resultat["cobertura_deute_4"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobertura_deute_3"]) ? '-' : number_format($dades_resultat["cobertura_deute_3"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobertura_deute_2"]) ? '-' : number_format($dades_resultat["cobertura_deute_2"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobertura_deute_1"]) ? '-' : number_format($dades_resultat["cobertura_deute_1"],2,',','.')) .'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_illa["cobertura_deute_5"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_illa["cobertura_deute_4"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_illa["cobertura_deute_3"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_illa["cobertura_deute_2"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_illa["cobertura_deute_1"],2,',','.').'</span>
								</td>
							</tr>
						  </table>
						  </div>
					</div>
					<div style="float: right;width:330px; text-align:left; padding-top:20px; ">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family:Raleway; border:1px #solid #444;">
									 Comparación respecto Balears
								</p>
							</center>
							<center><img src="img/3_'.$form.'/cobertura_deute_balears.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobertura_deute_5"]) ? '-' : number_format($dades_resultat["cobertura_deute_5"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobertura_deute_4"]) ? '-' : number_format($dades_resultat["cobertura_deute_4"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobertura_deute_3"]) ? '-' : number_format($dades_resultat["cobertura_deute_3"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobertura_deute_2"]) ? '-' : number_format($dades_resultat["cobertura_deute_2"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobertura_deute_1"]) ? '-' : number_format($dades_resultat["cobertura_deute_1"],2,',','.')) .'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_balears["cobertura_deute_5"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_balears["cobertura_deute_4"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_balears["cobertura_deute_3"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_balears["cobertura_deute_2"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_balears["cobertura_deute_1"],2,',','.').'</span>
								</td>
							</tr>
						  </table>
						  </div>
						</div>
					</div>
					<div style="clear: both; margin: 0pt; padding: 0pt; "></div>
					<p></p>
				</div>');
$mpdf->AddPage();
/*Període mitjà de cobrament*/
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Periodo medio de cobro</span><br/></div>');
$mpdf->WriteHTML('<div style="width:700px;">
					<div style="float: left;width:330px; padding-top:20px;padding-right:20px;">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family:Raleway; border:1px #solid #444;">
									 Comparación por sector de actividad
								</p>
							</center>
							<center><img src="img/3_'.$form.'/cobrament_sector.png" style="width:330px" /></center>
							
						  <table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobrament_5"]) ? '-' : number_format($dades_resultat["cobrament_5"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobrament_4"]) ? '-' : number_format($dades_resultat["cobrament_4"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobrament_3"]) ? '-' : number_format($dades_resultat["cobrament_3"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobrament_2"]) ? '-' : number_format($dades_resultat["cobrament_2"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobrament_1"]) ? '-' : number_format($dades_resultat["cobrament_1"],2,',','.')) .'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_sector["cobrament_5"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_sector["cobrament_4"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_sector["cobrament_3"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_sector["cobrament_2"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_sector["cobrament_1"],2,',','.').'</span>
								</td>
							</tr>
						  </table>
						</div>
					</div>
					<div style="float: right;width:330px; text-align:left; padding-top:20px; ">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family:Raleway; border:1px #solid #444;">
									 Comparación por tamaño empresarial
								</p>
							</center>
							<center><img src="img/3_'.$form.'/cobrament_mida.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobrament_5"]) ? '-' : number_format($dades_resultat["cobrament_5"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobrament_4"]) ? '-' : number_format($dades_resultat["cobrament_4"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobrament_3"]) ? '-' : number_format($dades_resultat["cobrament_3"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobrament_2"]) ? '-' : number_format($dades_resultat["cobrament_2"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobrament_1"]) ? '-' : number_format($dades_resultat["cobrament_1"],2,',','.')) .'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_mida["cobrament_5"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_mida["cobrament_4"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_mida["cobrament_3"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_mida["cobrament_2"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_mida["cobrament_1"],2,',','.').'</span>
								</td>
							</tr>
						  </table>
						  </div>
						  
						</div>
					</div>
					<div style="clear: both; margin: 0pt; padding: 0pt; "></div>
					<p></p>
				</div>');
$mpdf->WriteHTML('<div style="width:700px;">
					<div style="float: left;width:330px; padding-top:20px;padding-right:20px;">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family:Raleway; border:1px #solid #444;">
									 Comparación por territorio
								</p>
							</center>
							<center><img src="img/3_'.$form.'/cobrament_illa.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobrament_5"]) ? '-' : number_format($dades_resultat["cobrament_5"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobrament_4"]) ? '-' : number_format($dades_resultat["cobrament_4"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobrament_3"]) ? '-' : number_format($dades_resultat["cobrament_3"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobrament_2"]) ? '-' : number_format($dades_resultat["cobrament_2"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobrament_1"]) ? '-' : number_format($dades_resultat["cobrament_1"],2,',','.')) .'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_illa["cobrament_5"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_illa["cobrament_4"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_illa["cobrament_3"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_illa["cobrament_2"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_illa["cobrament_1"],2,',','.').'</span>
								</td>
							</tr>
						  </table>
						  </div>
					</div>
					<div style="float: right;width:330px; text-align:left; padding-top:20px; ">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family:Raleway; border:1px #solid #444;">
									 Comparación respecto Balears
								</p>
							</center>
							<center><img src="img/3_'.$form.'/cobrament_balears.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobrament_5"]) ? '-' : number_format($dades_resultat["cobrament_5"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobrament_4"]) ? '-' : number_format($dades_resultat["cobrament_4"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobrament_3"]) ? '-' : number_format($dades_resultat["cobrament_3"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobrament_2"]) ? '-' : number_format($dades_resultat["cobrament_2"],2,',','.')) .'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["cobrament_1"]) ? '-' : number_format($dades_resultat["cobrament_1"],2,',','.')) .'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_balears["cobrament_5"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_balears["cobrament_4"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_balears["cobrament_3"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_balears["cobrament_2"],2,',','.').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_balears["cobrament_1"],2,',','.').'</span>
								</td>
							</tr>
						  </table>
						  </div>
						</div>
					</div>
					<div style="clear: both; margin: 0pt; padding: 0pt; "></div>
					<p></p>
				</div>');
$mpdf->AddPage();
/*Autonomia financera*/
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Autonomía financiera</span><br/></div>');
$mpdf->WriteHTML('<div style="width:700px;">
					<div style="float: left;width:330px; padding-top:20px;padding-right:20px;">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family:Raleway; border:1px #solid #444;">
									 Comparación por sector de actividad
								</p>
							</center>
							<center><img src="img/3_'.$form.'/autonomia_finan_sector.png" style="width:330px" /></center>
							
						  <table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["autonomia_finan_5"]) ? '-' : number_format($dades_resultat["autonomia_finan_5"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["autonomia_finan_4"]) ? '-' : number_format($dades_resultat["autonomia_finan_4"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["autonomia_finan_3"]) ? '-' : number_format($dades_resultat["autonomia_finan_3"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["autonomia_finan_2"]) ? '-' : number_format($dades_resultat["autonomia_finan_2"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["autonomia_finan_1"]) ? '-' : number_format($dades_resultat["autonomia_finan_1"],1,',','.') . '%').'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_sector["autonomia_finan_5"],1,',','.').'%</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_sector["autonomia_finan_4"],1,',','.').'%</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_sector["autonomia_finan_3"],1,',','.').'%</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_sector["autonomia_finan_2"],1,',','.').'%</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_sector["autonomia_finan_1"],1,',','.').'%</span>
								</td>
							</tr>
						  </table>
						</div>
					</div>
					<div style="float: right;width:330px; text-align:left; padding-top:20px; ">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family:Raleway; border:1px #solid #444;">
									 Comparación por tamaño empresarial
								</p>
							</center>
							<center><img src="img/3_'.$form.'/autonomia_finan_mida.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["autonomia_finan_5"]) ? '-' : number_format($dades_resultat["autonomia_finan_5"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["autonomia_finan_4"]) ? '-' : number_format($dades_resultat["autonomia_finan_4"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["autonomia_finan_3"]) ? '-' : number_format($dades_resultat["autonomia_finan_3"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["autonomia_finan_2"]) ? '-' : number_format($dades_resultat["autonomia_finan_2"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["autonomia_finan_1"]) ? '-' : number_format($dades_resultat["autonomia_finan_1"],1,',','.') . '%').'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_mida["autonomia_finan_5"],1,',','.').'%</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_mida["autonomia_finan_4"],1,',','.').'%</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_mida["autonomia_finan_3"],1,',','.').'%</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_mida["autonomia_finan_2"],1,',','.').'%</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_mida["autonomia_finan_1"],1,',','.').'%</span>
								</td>
							</tr>
						  </table>
						  </div>
						  
						</div>
					</div>
					<div style="clear: both; margin: 0pt; padding: 0pt; "></div>
					<p></p>
				</div>');
$mpdf->WriteHTML('<div style="width:700px;">
					<div style="float: left;width:330px; padding-top:20px;padding-right:20px;">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family:Raleway; border:1px #solid #444;">
									 Comparación por territorio
								</p>
							</center>
							<center><img src="img/3_'.$form.'/autonomia_finan_illa.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["autonomia_finan_5"]) ? '-' : number_format($dades_resultat["autonomia_finan_5"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["autonomia_finan_4"]) ? '-' : number_format($dades_resultat["autonomia_finan_4"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["autonomia_finan_3"]) ? '-' : number_format($dades_resultat["autonomia_finan_3"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["autonomia_finan_2"]) ? '-' : number_format($dades_resultat["autonomia_finan_2"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["autonomia_finan_1"]) ? '-' : number_format($dades_resultat["autonomia_finan_1"],1,',','.') . '%').'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_illa["autonomia_finan_5"],1,',','.').'%</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_illa["autonomia_finan_4"],1,',','.').'%</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_illa["autonomia_finan_3"],1,',','.').'%</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_illa["autonomia_finan_2"],1,',','.').'%</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_illa["autonomia_finan_1"],1,',','.').'%</span>
								</td>
							</tr>
						  </table>
						  </div>
					</div>
					<div style="float: right;width:330px; text-align:left; padding-top:20px; ">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family:Raleway; border:1px #solid #444;">
									 Comparación respecto Balears
								</p>
							</center>
							<center><img src="img/3_'.$form.'/autonomia_finan_balears.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["autonomia_finan_5"]) ? '-' : number_format($dades_resultat["autonomia_finan_5"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["autonomia_finan_4"]) ? '-' : number_format($dades_resultat["autonomia_finan_4"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["autonomia_finan_3"]) ? '-' : number_format($dades_resultat["autonomia_finan_3"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["autonomia_finan_2"]) ? '-' : number_format($dades_resultat["autonomia_finan_2"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'. (is_null($dades_resultat["autonomia_finan_1"]) ? '-' : number_format($dades_resultat["autonomia_finan_1"],1,',','.') . '%').'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_balears["autonomia_finan_5"],1,',','.').'%</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_balears["autonomia_finan_4"],1,',','.').'%</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_balears["autonomia_finan_3"],1,',','.').'%</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_balears["autonomia_finan_2"],1,',','.').'%</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.number_format($dades_balears["autonomia_finan_1"],1,',','.').'%</span>
								</td>
							</tr>
						  </table>
						  </div>
						</div>
					</div>
					<div style="clear: both; margin: 0pt; padding: 0pt; "></div>
					<p></p>
				</div>');
$mpdf->AddPage();
}
/*Taula posició per sector d'activitat*/
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:15px;  color:#ffa101; font-weight: normal;">Posición</span><br/></div>');
$mpdf->WriteHTML('<p style="font-family:Raleway; font-size:13px; color:#444; text-align:justify">Descubre como usuario de <span style="color:#ffa101">i|rating</span> cómo te posicionas y sitúa tu empresa en la distribución de las unidades que operan en tu ámbito de actuación más próximo.</p>');
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Por sector de actividad</span><br/></div>');
$mpdf->WriteHTML('<br/><div style="width:100%">
					<div style="float: left;width:140px; padding-top:20px; text-align:right;"><img src="img/3_'.$form.'/taula_resultats_noms_sector.png" style="width:134.716px" /></div>
					<div style="float: right;width:530px; text-align:left; "><img src="img/3_'.$form.'/taula_posicio.png" style="width:510px;" /></div>
					<div style="clear: both; margin: 0pt; padding: 0pt; "></div>
				</div>');

$mpdf->AddPage();
/*Taula posició per mida empresarial*/
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Por tamaño empresarial</span><br/></div>');
$mpdf->WriteHTML('<br/><div style="width:100%">
					<div style="float: left;width:140px; padding-top:20px;"><img src="img/3_'.$form.'/taula_resultats_noms_mida.png" style="width:140px" /></div>
					<div style="float: right;width:530px; text-align:left; "><img src="img/3_'.$form.'/taula_posicio_mida.png" style="width:530px;" /></div>
					<div style="clear: both; margin: 0pt; padding: 0pt; "></div>
				</div>');

$mpdf->AddPage();
/*Taula posició per territori*/
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Por territorio</span><br/></div>');
$mpdf->WriteHTML('<br/><div style="width:100%">
					<div style="float: left;width:140px; padding-top:20px;"><img src="img/3_'.$form.'/taula_resultats_noms_illa.png" style="width:134.716px" /></div>
					<div style="float: right;width:530px; text-align:left; "><img src="img/3_'.$form.'/taula_posicio_illa.png" style="width:510px;" /></div>
					<div style="clear: both; margin: 0pt; padding: 0pt; "></div>
				</div>');

/*Final informe*/
$mpdf->WriteHTML('<div style="padding-top:10px;"><span style="color:#ccc; font-size:8px;">____________________________________________</span><br/><br/><span style="font-familiy:Raleway; font-size:10px; color:#444; font-weight: normal;">Los resultados generados a través de i|rating dependen de los datos introducidos por el usuario y son, por tanto, para su uso exclusivo. Dichos datos no serán almacenados ni usados con ningún otro fin por IMPULSA BALEARS.<br/><br/> <span style="color:#ffa101">Fecha del informe</span>:  '.$dades_form["fecha"].'</span><br/></div>');

/*

*/

/*Explicació posicio*/

$mpdf->Output('resultats_irating.pdf', 'D');  
//$mpdf->Output();   
//exit;

deleteDirectory('img/'.$form); 
exit;
 ?>