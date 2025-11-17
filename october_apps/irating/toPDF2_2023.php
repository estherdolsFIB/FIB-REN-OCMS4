<?php
include_once('../../config_impulsa/config_recursos.php');
include('../mpdf60/mpdf.php');


$form = $_GET["formulari"];
$conjunt = $_GET["conjunt"];

$taula_form = "irating_calc2_form";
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
								FROM irating_calc2_resultat res
								INNER JOIN general_illes ill on ill.id = res.illa
								INNER JOIN general_mida mid on mid.id = res.mida
								INNER JOIN general_divisions_2018 divi on divi.id = res.sector
								WHERE form_conjunt=".$conjunt." AND id_form = ". $form);
$dades_resultat = mysqli_fetch_assoc($sql_resultat);

$sql_balears = $mysqli->query("SELECT * FROM irating_calc2_impulsa WHERE exercici = 2023 AND rati = 'ILLA' AND valor =1");
$dades_balears = mysqli_fetch_assoc($sql_balears);

$sql_illa = $mysqli->query("SELECT * FROM irating_calc2_impulsa WHERE exercici = 2023 AND rati = 'ILLA' AND valor =" .$dades_resultat["illa"]);
$dades_illa = mysqli_fetch_assoc($sql_illa);

$sql_mida = $mysqli->query("SELECT * FROM irating_calc2_impulsa WHERE exercici = 2023 AND rati = 'MIDA' AND valor =".$dades_resultat["mida"]);
$dades_mida = mysqli_fetch_assoc($sql_mida);

$sql_sector = $mysqli->query("SELECT * FROM irating_calc2_impulsa WHERE exercici = 2023 AND rati = 'SECTOR' AND valor =" .$dades_resultat["sector"]);
$dades_sector = mysqli_fetch_assoc($sql_sector);

//$cnae = $dades_form["cnae"];
//define('FPDF_FONTPATH','mpdf60/font/');
$mpdf=new mPDF('utf-8','A4','','','15','15','50','0');
$mpdf->autoLangToFont=true;
//$mpdf->showStats = true;

// 15=margin-left, 15=margin-right, 35=margin-top, 18=margin-bottom
 //$mpdf->SetFont('Raleway');
$mpdf->SetHTMLHeader('
				 <table width="100%" style="padding-bottom:50px">
					<tr>
						<td width="100%" style="height:10px;">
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
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:25px; color:#444; font-weight: normal;">Calculadora de productividad</span><br/><br/></div>');

$mpdf->WriteHTML('<h3 style="padding-top: 10px; padding-left: 60px; border: 0px; font-family: Georgia; color: #bdbdbd; margin: 0px 0px 0px 0px !important; text-align: left; background: url(\'//www.impulsabalears.org/images/imatges/dobles_comes.png\') 15px 0% no-repeat; background-position-x: 0%; background-size:100px"><span style="color: #bdbdbd; font-family: Georgia;"><i>Cómo se aprovechan los recursos</i></span></h3><br/>');


$mpdf->WriteHTML('<div><p style="font-family:Raleway; font-size:13px; color:#444; text-align:justify">La capacidad empresarial de aprovechar la base productiva disponible para generar valor añadido y remunerar, especialmente, los factores capital y trabajo permite asegurar el retorno de la inversión y abrir nuevas oportunidades de competir por la vía de la eficiencia. ¿Obtenemos de nuestro inmovilizado un rendimiento similar al de nuestros competidores directos? ¿Generamos un valor añadido por trabajador superior al de las empresas que operan en nuestro sector? ¿Asumimos remuneraciones más elevadas que las unidades de nuestro mismo tamaño?</span><br/><br/></div>');

/*Dades formulari*/
$mpdf->WriteHTML('<div style="background-color: #ffa101; border: none; padding:4px; color:#fff; text-align: left;margin-bottom: 0px;width: 1140px; font-family:Raleway">Datos básicos</div>');
$mpdf->WriteHTML('<table style="border:0; font-family:Raleway; font-size:13px; color:#444; vertical-align:top; padding-top:5px;">
					<tr>
						<td width="160" style="color:#ffa101;">Código CNAE:    </td>
						<td colspan="5">'. $dades_form["cnae"]." - ".$dades_form["NOM_CNAE_CAST"].'</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">Sede social:    </td>
						<td colspan="5">'.$dades_resultat["desc_illa"].'</td>
					</tr>
					<tr>
						<td style="color:#ffa101;">Unidad de medida:    </td>
						<td colspan="5">'.$dades_form["desc_esp"].'</td>
					</tr>
					<tr>
						<td colspan="6" style="height:40px;"></td>
					</tr>
					<tr >
						<td style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal; vertical-align:bottom; border:1px;"></td>
						<td width="100" style="color:#ffa101; text-align:center; vertical-align:bottom; height:10px;">2021</td>
						<td width="100" style="color:#ffa101; text-align:center; vertical-align:bottom;">2020</td>
						<td width="100" style="color:#ffa101; text-align:center; vertical-align:bottom;">2019</td>
						<td width="100" style="color:#ffa101; text-align:center; vertical-align:bottom;">2018</td>
						<td width="100" style="color:#ffa101; text-align:center; vertical-align:bottom;">2017</td>
					</tr>
					<tr height="0">
						<td></td>
						<td colspan=5><span style="color:#ffa101; font-size:8px;margin-top:-20px; ">_________________________________________________________________________________________________________________________</span></td>
					</tr>
					<tr>
						<td style="color:#ffa101;">Trabajadores en plantilla:    </td>
						<td style="padding-bottom:5px; text-align:center">'.$dades_form["treballadors_1"].'</td>
						<td style="padding-bottom:5px; text-align:center">'.(is_null($dades_form["treballadors_2"]) ? '-' : number_format($dades_form["treballadors_2"],0,",",".")).'</td>
						<td style="padding-bottom:5px; text-align:center">'.(is_null($dades_form["treballadors_3"]) ? '-' : number_format($dades_form["treballadors_3"],0,",",".")).'</td>
						<td style="padding-bottom:5px; text-align:center">'.(is_null($dades_form["treballadors_4"]) ? '-' : number_format($dades_form["treballadors_4"],0,",",".")).'</td>
						<td style="padding-bottom:5px; text-align:center">'.(is_null($dades_form["treballadors_5"]) ? '-' : number_format($dades_form["treballadors_5"],0,",",".")).'</td>
					</tr>
				</table>');

$mpdf->WriteHTML('<br/><div style="background-color: #ffa101; border: none; padding:4px; color:#fff; text-align: left;margin-bottom: 0px;width: 1140px; font-family:Raleway">Datos financieros</div><br/>');
//$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal; padding-top:15px;">Del balance</span><br/></div>');
$mpdf->WriteHTML('<table style="border:0; font-family:Raleway; font-size:13px; color:#444; vertical-align:top;">
					<tr>
						<td style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">Del balance</td>
						<td width="100" style="color:#ffa101; text-align:center">2021</td>
						<td width="100" style="color:#ffa101; text-align:center">2020</td>
						<td width="100" style="color:#ffa101; text-align:center">2019</td>
						<td width="100" style="color:#ffa101; text-align:center">2018</td>
						<td width="100" style="color:#ffa101; text-align:center">2017</td>
					</tr>');
if ($conjunt==0) {
	$mpdf->WriteHTML(	'<tr>
							<td width="160" style="padding-bottom:5px; padding-top:10px;">Activo total:    </td>
							<td style="padding-bottom:5px; padding-top:10px; text-align:center">'.(is_null($dades_form["actiu_total_1"]) ? '-' : number_format($dades_form["actiu_total_1"],2,",",".")).'</td>
							<td style="padding-bottom:5px; padding-top:10px; text-align:center">'.(is_null($dades_form["actiu_total_2"]) ? '-' : number_format($dades_form["actiu_total_2"],2,",",".")).'</td>
							<td style="padding-bottom:5px; padding-top:10px; text-align:center">'.(is_null($dades_form["actiu_total_3"]) ? '-' : number_format($dades_form["actiu_total_3"],2,",",".")).'</td>
							<td style="padding-bottom:5px; padding-top:10px; text-align:center">'.(is_null($dades_form["actiu_total_4"]) ? '-' : number_format($dades_form["actiu_total_4"],2,",",".")).'</td>
							<td style="padding-bottom:5px; padding-top:10px; text-align:center">'.(is_null($dades_form["actiu_total_5"]) ? '-' : number_format($dades_form["actiu_total_5"],2,",",".")).'</td>
						</tr>');
}else{
	$mpdf->WriteHTML(	'<tr>
							<td width="160" style="padding-bottom:5px; padding-top:10px;">Activo corriente:    </td>
							<td style="padding-bottom:5px; padding-top:10px; text-align:center">'.(is_null($dades_form["actiu_corr_1"]) ? '-' : number_format($dades_form["actiu_corr_1"],2,",",".")).'</td>
							<td style="padding-bottom:5px; padding-top:10px; text-align:center">'.(is_null($dades_form["actiu_corr_2"]) ? '-' : number_format($dades_form["actiu_corr_2"],2,",",".")).'</td>
							<td style="padding-bottom:5px; padding-top:10px; text-align:center">'.(is_null($dades_form["actiu_corr_3"]) ? '-' : number_format($dades_form["actiu_corr_3"],2,",",".")).'</td>
							<td style="padding-bottom:5px; padding-top:10px; text-align:center">'.(is_null($dades_form["actiu_corr_4"]) ? '-' : number_format($dades_form["actiu_corr_4"],2,",",".")).'</td>
							<td style="padding-bottom:5px; padding-top:10px; text-align:center">'.(is_null($dades_form["actiu_corr_5"]) ? '-' : number_format($dades_form["actiu_corr_5"],2,",",".")).'</td>
						</tr>
						<tr>
							<td width="160" style="padding-bottom:5px; padding-top:5px;">Activo corriente:    </td>
							<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["actiu_no_corr_1"]) ? '-' : number_format($dades_form["actiu_no_corr_1"],2,",",".")).'</td>
							<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["actiu_no_corr_2"]) ? '-' : number_format($dades_form["actiu_no_corr_2"],2,",",".")).'</td>
							<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["actiu_no_corr_3"]) ? '-' : number_format($dades_form["actiu_no_corr_3"],2,",",".")).'</td>
							<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["actiu_no_corr_4"]) ? '-' : number_format($dades_form["actiu_no_corr_4"],2,",",".")).'</td>
							<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["actiu_no_corr_5"]) ? '-' : number_format($dades_form["actiu_no_corr_5"],2,",",".")).'</td>
						</tr>');
}
$mpdf->WriteHTML(	'<tr>
						<td style="padding-bottom:5px; padding-top:5px;">Pasivo corriente:    </td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["passiu_corr_1"]) ? '-' : number_format($dades_form["passiu_corr_1"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["passiu_corr_2"]) ? '-' : number_format($dades_form["passiu_corr_2"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["passiu_corr_3"]) ? '-' : number_format($dades_form["passiu_corr_3"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["passiu_corr_4"]) ? '-' : number_format($dades_form["passiu_corr_4"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["passiu_corr_5"]) ? '-' : number_format($dades_form["passiu_corr_5"],2,",",".")).'</td>
					</tr>
					<tr>
						<td style="padding-bottom:5px; padding-top:5px;">Pasivo no corriente:    </td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["passiu_no_corr_1"]) ? '-' : number_format($dades_form["passiu_no_corr_1"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["passiu_no_corr_2"]) ? '-' : number_format($dades_form["passiu_no_corr_2"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["passiu_no_corr_3"]) ? '-' : number_format($dades_form["passiu_no_corr_3"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["passiu_no_corr_4"]) ? '-' : number_format($dades_form["passiu_no_corr_4"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["passiu_no_corr_5"]) ? '-' : number_format($dades_form["passiu_no_corr_5"],2,",",".")).'</td>
					</tr>
				</table>');
$mpdf->WriteHTML('<br/><div><span style="font-familiy:Raleway; font-size:13px; color:#ffa101; font-weight: normal;">De la cuenta de pérdidas y ganancias</span><br/></div>');
$mpdf->WriteHTML('<table style="border:0; font-family:Raleway; font-size:13px; color:#444; vertical-align:top">
					<tr>
						<td width="160" style="padding-bottom:5px; padding-top:5px;">Gastos de personal:    </td>
						<td width="100" style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["despeses_personal_1"]) ? '-' : number_format($dades_form["despeses_personal_1"],2,",",".")).'</td>
						<td width="100" style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["despeses_personal_2"]) ? '-' : number_format($dades_form["despeses_personal_2"],2,",",".")).'</td>
						<td width="100" style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["despeses_personal_3"]) ? '-' : number_format($dades_form["despeses_personal_3"],2,",",".")).'</td>
						<td width="100" style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["despeses_personal_4"]) ? '-' : number_format($dades_form["despeses_personal_4"],2,",",".")).'</td>
						<td width="100" style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["despeses_personal_5"]) ? '-' : number_format($dades_form["despeses_personal_5"],2,",",".")).'</td>
					</tr>
					<tr>
						<td style="padding-bottom:5px; padding-top:0px;">Gastos financieros:    </td>
						<td style="padding-bottom:5px; padding-top:0px; text-align:center">'.(is_null($dades_form["despeses_finan_1"]) ? '-' : number_format($dades_form["despeses_finan_1"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:0px; text-align:center">'.(is_null($dades_form["despeses_finan_2"]) ? '-' : number_format($dades_form["despeses_finan_2"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:0px; text-align:center">'.(is_null($dades_form["despeses_finan_3"]) ? '-' : number_format($dades_form["despeses_finan_3"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:0px; text-align:center">'.(is_null($dades_form["despeses_finan_4"]) ? '-' : number_format($dades_form["despeses_finan_4"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:0px; text-align:center">'.(is_null($dades_form["despeses_finan_5"]) ? '-' : number_format($dades_form["despeses_finan_5"],2,",",".")).'</td>
					</tr>
					<tr>
						<td style="padding-bottom:5px; padding-top:5px;">Amortizaciones de inmovilizado:    </td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["amort_immo_1"]) ? '-' : number_format($dades_form["amort_immo_1"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["amort_immo_2"]) ? '-' : number_format($dades_form["amort_immo_2"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["amort_immo_3"]) ? '-' : number_format($dades_form["amort_immo_3"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["amort_immo_4"]) ? '-' : number_format($dades_form["amort_immo_4"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["amort_immo_5"]) ? '-' : number_format($dades_form["amort_immo_5"],2,",",".")).'</td>
					</tr>
					<tr>
						<td style="padding-bottom:5px; padding-top:5px;">Resultado antes de impuestos:    </td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["res_abans_imp_1"]) ? '-' : number_format($dades_form["res_abans_imp_1"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["res_abans_imp_2"]) ? '-' : number_format($dades_form["res_abans_imp_2"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["res_abans_imp_3"]) ? '-' : number_format($dades_form["res_abans_imp_3"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px;text-align:center">'.(is_null($dades_form["res_abans_imp_4"]) ? '-' : number_format($dades_form["res_abans_imp_4"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["res_abans_imp_5"]) ? '-' : number_format($dades_form["res_abans_imp_5"],2,",",".")).'</td>
					</tr>
				</table>');

$mpdf->AddPage(); // margin footer);
/*Datos básicos*/
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:15px;  color:#ffa101; font-weight: normal;">Datos básicos</span><br/></div>');

$mpdf->WriteHTML('<div style="padding-top:15px"><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal"><span style="color: #ffa101;">•&nbsp;</span>Sector de actividad: '.$dades_resultat["desc_divisio"].'</span> <br/>
<span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"><span style="color: #ffa101;">•&nbsp;</span>Tamaño empresarial: '.$dades_resultat["desc_mida"].'</span><br/>
<span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;"><span style="color: #ffa101;">•&nbsp;</span>Territorio: '.$dades_resultat["desc_illa"].'</span><br/></div><br/><br/>');


/*Taula de resultats*/
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:15px;  color:#ffa101; font-weight: normal;">Resultados</span><br/></div>');

$mpdf->WriteHTML('<p style="font-family:Raleway; font-size:13px; color:#444; text-align:justify">Evalúa como usuario de <span style="color:#ffa101">i|rating</span> la capacidad de aprovechar la base productiva de tu empresa comparándola con los valores medios correspondientes a tu ámbito de actuación más próximo.</p>');
$mpdf->WriteHTML('<div style="width:100%;padding-top:30px;">
					<div style="float: left;width:140px; padding-top:20px;"><img src="img/2_'.$form.'/taula_resultats_noms_defs.png" style="width:140px" /></div>
					<div style="float: right;width:530px; text-align:left; "><img src="img/2_'.$form.'/taula_resultats.png" style="width:530px;" /></div>
					<div style="clear: both; margin: 0pt; padding: 0pt; "></div>
				</div><br/>');

$mpdf->AddPage(); // margin footer);

/*Gràfic temporal */
if (!is_null($dades_resultat['prod_capital_2']) || !is_null($dades_resultat['prod_capital_3']) || !is_null($dades_resultat['prod_capital_4']) || !is_null($dades_resultat['prod_capital_5'])){
/*Productivitat del capital*/
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Productividad del capital</span><br/></div>');
$mpdf->WriteHTML('<div style="width:700px;">
					<div style="float: left;width:330px; padding-top:20px;padding-right:20px;">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family:Raleway; border:1px #solid #444;">
									 Comparación por sector de actividad
								</p>
							</center>
							<center><img src="img/2_'.$form.'/prod_capital_sector.png" style="width:330px" /></center>
							
						  <table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_capital_5"]) ? '-' : number_format($dades_resultat["prod_capital_5"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_capital_4"]) ? '-' : number_format($dades_resultat["prod_capital_4"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_capital_3"]) ? '-' : number_format($dades_resultat["prod_capital_3"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_capital_2"]) ? '-' : number_format($dades_resultat["prod_capital_2"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_capital_1"]) ? '-' : number_format($dades_resultat["prod_capital_1"],2,',','.')).'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_sector["prod_capital_5"]) ? '-' : number_format($dades_sector["prod_capital_5"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_sector["prod_capital_4"]) ? '-' : number_format($dades_sector["prod_capital_4"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_sector["prod_capital_3"]) ? '-' : number_format($dades_sector["prod_capital_3"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_sector["prod_capital_2"]) ? '-' : number_format($dades_sector["prod_capital_2"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_sector["prod_capital_1"]) ? '-' : number_format($dades_sector["prod_capital_1"],2,',','.')).'</span>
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
							<center><img src="img/2_'.$form.'/prod_capital_mida.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_capital_5"]) ? '-' : number_format($dades_resultat["prod_capital_5"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_capital_4"]) ? '-' : number_format($dades_resultat["prod_capital_4"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_capital_3"]) ? '-' : number_format($dades_resultat["prod_capital_3"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_capital_2"]) ? '-' : number_format($dades_resultat["prod_capital_2"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_capital_1"]) ? '-' : number_format($dades_resultat["prod_capital_1"],2,',','.')).'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_mida["prod_capital_5"]) ? '-' : number_format($dades_mida["prod_capital_5"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_mida["prod_capital_4"]) ? '-' : number_format($dades_mida["prod_capital_4"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_mida["prod_capital_3"]) ? '-' : number_format($dades_mida["prod_capital_3"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_mida["prod_capital_2"]) ? '-' : number_format($dades_mida["prod_capital_2"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_mida["prod_capital_1"]) ? '-' : number_format($dades_mida["prod_capital_1"],2,',','.')).'</span>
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
							<center><img src="img/2_'.$form.'/prod_capital_illa.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_capital_5"]) ? '-' : number_format($dades_resultat["prod_capital_5"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_capital_4"]) ? '-' : number_format($dades_resultat["prod_capital_4"],2,',','.')).'
									</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_capital_3"]) ? '-' : number_format($dades_resultat["prod_capital_3"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_capital_2"]) ? '-' : number_format($dades_resultat["prod_capital_2"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_capital_1"]) ? '-' : number_format($dades_resultat["prod_capital_1"],2,',','.')).'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_illa["prod_capital_5"]) ? '-' : number_format($dades_illa["prod_capital_5"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_illa["prod_capital_4"]) ? '-' : number_format($dades_illa["prod_capital_4"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_illa["prod_capital_3"]) ? '-' : number_format($dades_illa["prod_capital_3"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_illa["prod_capital_2"]) ? '-' : number_format($dades_illa["prod_capital_2"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_illa["prod_capital_1"]) ? '-' : number_format($dades_illa["prod_capital_1"],2,',','.')).'</span>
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
							<center><img src="img/2_'.$form.'/prod_capital_balears.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_capital_5"]) ? '-' : number_format($dades_resultat["prod_capital_5"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_capital_4"]) ? '-' : number_format($dades_resultat["prod_capital_4"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_capital_3"]) ? '-' : number_format($dades_resultat["prod_capital_3"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_capital_2"]) ? '-' : number_format($dades_resultat["prod_capital_2"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_capital_1"]) ? '-' : number_format($dades_resultat["prod_capital_1"],2,',','.')).'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_balears["prod_capital_5"]) ? '-' : number_format($dades_balears["prod_capital_5"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_balears["prod_capital_4"]) ? '-' : number_format($dades_balears["prod_capital_4"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_balears["prod_capital_3"]) ? '-' : number_format($dades_balears["prod_capital_3"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_balears["prod_capital_2"]) ? '-' : number_format($dades_balears["prod_capital_2"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_balears["prod_capital_1"]) ? '-' : number_format($dades_balears["prod_capital_1"],2,',','.')).'</span>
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
/*Coste financiero medio*/
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Coste financiero medio</span><br/></div>');
$mpdf->WriteHTML('<div style="width:700px;">
					<div style="float: left;width:330px; padding-top:20px;padding-right:20px;">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family:Raleway; border:1px #solid #444;">
									 Comparación por sector de actividad
								</p>
							</center>
							<center><img src="img/2_'.$form.'/cost_finan_sector.png" style="width:330px" /></center>
							
						  <table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_finan_5"]) ? '-' : number_format($dades_resultat["cost_finan_5"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_finan_4"]) ? '-' : number_format($dades_resultat["cost_finan_4"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_finan_3"]) ? '-' : number_format($dades_resultat["cost_finan_3"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_finan_2"]) ? '-' : number_format($dades_resultat["cost_finan_2"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_finan_1"]) ? '-' : number_format($dades_resultat["cost_finan_1"],1,',','.') . '%').'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_sector["cost_finan_5"]) ? '-' : number_format($dades_sector["cost_finan_5"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_sector["cost_finan_4"]) ? '-' : number_format($dades_sector["cost_finan_4"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_sector["cost_finan_3"]) ? '-' : number_format($dades_sector["cost_finan_3"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_sector["cost_finan_2"]) ? '-' : number_format($dades_sector["cost_finan_2"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_sector["cost_finan_1"]) ? '-' : number_format($dades_sector["cost_finan_1"],1,',','.') . '%').'</span>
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
							<center><img src="img/2_'.$form.'/cost_finan_mida.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_finan_5"]) ? '-' : number_format($dades_resultat["cost_finan_5"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_finan_4"]) ? '-' : number_format($dades_resultat["cost_finan_4"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_finan_3"]) ? '-' : number_format($dades_resultat["cost_finan_3"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_finan_2"]) ? '-' : number_format($dades_resultat["cost_finan_2"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_finan_1"]) ? '-' : number_format($dades_resultat["cost_finan_1"],1,',','.') . '%').'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_mida["cost_finan_5"]) ? '-' : number_format($dades_mida["cost_finan_5"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_mida["cost_finan_4"]) ? '-' : number_format($dades_mida["cost_finan_4"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_mida["cost_finan_3"]) ? '-' : number_format($dades_mida["cost_finan_3"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_mida["cost_finan_2"]) ? '-' : number_format($dades_mida["cost_finan_2"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_mida["cost_finan_1"]) ? '-' : number_format($dades_mida["cost_finan_1"],1,',','.') . '%').'</span>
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
							<center><img src="img/2_'.$form.'/cost_finan_illa.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_finan_5"]) ? '-' : number_format($dades_resultat["cost_finan_5"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_finan_4"]) ? '-' : number_format($dades_resultat["cost_finan_4"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_finan_3"]) ? '-' : number_format($dades_resultat["cost_finan_3"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_finan_2"]) ? '-' : number_format($dades_resultat["cost_finan_2"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_finan_1"]) ? '-' : number_format($dades_resultat["cost_finan_1"],1,',','.') . '%').'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_illa["cost_finan_5"]) ? '-' : number_format($dades_illa["cost_finan_5"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_illa["cost_finan_4"]) ? '-' : number_format($dades_illa["cost_finan_4"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_illa["cost_finan_3"]) ? '-' : number_format($dades_illa["cost_finan_3"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_illa["cost_finan_2"]) ? '-' : number_format($dades_illa["cost_finan_2"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_illa["cost_finan_1"]) ? '-' : number_format($dades_illa["cost_finan_1"],1,',','.') . '%').'</span>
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
							<center><img src="img/2_'.$form.'/cost_finan_balears.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_finan_5"]) ? '-' : number_format($dades_resultat["cost_finan_5"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_finan_4"]) ? '-' : number_format($dades_resultat["cost_finan_4"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_finan_3"]) ? '-' : number_format($dades_resultat["cost_finan_3"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px; text-align:center;">'.(is_null($dades_resultat["cost_finan_2"]) ? '-' : number_format($dades_resultat["cost_finan_2"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_finan_1"]) ? '-' : number_format($dades_resultat["cost_finan_1"],1,',','.') . '%').'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_balears["cost_finan_5"]) ? '-' : number_format($dades_balears["cost_finan_5"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_balears["cost_finan_4"]) ? '-' : number_format($dades_balears["cost_finan_4"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_balears["cost_finan_3"]) ? '-' : number_format($dades_balears["cost_finan_3"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_balears["cost_finan_2"]) ? '-' : number_format($dades_balears["cost_finan_2"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_balears["cost_finan_1"]) ? '-' : number_format($dades_balears["cost_finan_1"],1,',','.') . '%').'</span>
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
/*Productivitat del treball*/
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Productividad del trabajo</span><br/></div>');
$mpdf->WriteHTML('<div style="width:700px;">
					<div style="float: left;width:330px; padding-top:20px;padding-right:20px;">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family:Raleway; border:1px #solid #444;">
									 Comparación por sector de actividad
								</p>
							</center>
							<center><img src="img/2_'.$form.'/prod_treball_sector.png" style="width:330px" /></center>
							
						  <table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_treball_5"]) ? '-' : number_format($dades_resultat["prod_treball_5"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_treball_4"]) ? '-' : number_format($dades_resultat["prod_treball_4"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_treball_3"]) ? '-' : number_format($dades_resultat["prod_treball_3"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_treball_2"]) ? '-' : number_format($dades_resultat["prod_treball_2"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_treball_1"]) ? '-' : number_format($dades_resultat["prod_treball_1"],0,',','.')).'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_sector["prod_treball_5"]) ? '-' : number_format($dades_sector["prod_treball_5"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_sector["prod_treball_4"]) ? '-' : number_format($dades_sector["prod_treball_4"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_sector["prod_treball_3"]) ? '-' : number_format($dades_sector["prod_treball_3"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_sector["prod_treball_2"]) ? '-' : number_format($dades_sector["prod_treball_2"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_sector["prod_treball_1"]) ? '-' : number_format($dades_sector["prod_treball_1"],0,',','.')).'</span>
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
							<center><img src="img/2_'.$form.'/prod_treball_mida.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_treball_5"]) ? '-' : number_format($dades_resultat["prod_treball_5"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_treball_4"]) ? '-' : number_format($dades_resultat["prod_treball_4"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_treball_3"]) ? '-' : number_format($dades_resultat["prod_treball_3"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_treball_2"]) ? '-' : number_format($dades_resultat["prod_treball_2"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_treball_1"]) ? '-' : number_format($dades_resultat["prod_treball_1"],0,',','.')).'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_mida["prod_treball_5"]) ? '-' : number_format($dades_mida["prod_treball_5"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_mida["prod_treball_4"]) ? '-' : number_format($dades_mida["prod_treball_4"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_mida["prod_treball_3"]) ? '-' : number_format($dades_mida["prod_treball_3"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_mida["prod_treball_2"]) ? '-' : number_format($dades_mida["prod_treball_2"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_mida["prod_treball_1"]) ? '-' : number_format($dades_mida["prod_treball_1"],0,',','.')).'</span>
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
							<center><img src="img/2_'.$form.'/prod_treball_illa.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_treball_5"]) ? '-' : number_format($dades_resultat["prod_treball_5"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_treball_4"]) ? '-' : number_format($dades_resultat["prod_treball_4"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_treball_3"]) ? '-' : number_format($dades_resultat["prod_treball_3"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_treball_2"]) ? '-' : number_format($dades_resultat["prod_treball_2"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_treball_1"]) ? '-' : number_format($dades_resultat["prod_treball_1"],0,',','.')).'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_illa["prod_treball_5"]) ? '-' : number_format($dades_illa["prod_treball_5"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_illa["prod_treball_4"]) ? '-' : number_format($dades_illa["prod_treball_4"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_illa["prod_treball_3"]) ? '-' : number_format($dades_illa["prod_treball_3"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_illa["prod_treball_2"]) ? '-' : number_format($dades_illa["prod_treball_2"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_illa["prod_treball_1"]) ? '-' : number_format($dades_illa["prod_treball_1"],0,',','.')).'</span>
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
							<center><img src="img/2_'.$form.'/prod_treball_balears.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_treball_5"]) ? '-' : number_format($dades_resultat["prod_treball_5"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_treball_4"]) ? '-' : number_format($dades_resultat["prod_treball_4"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_treball_3"]) ? '-' : number_format($dades_resultat["prod_treball_3"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_treball_2"]) ? '-' : number_format($dades_resultat["prod_treball_2"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["prod_treball_1"]) ? '-' : number_format($dades_resultat["prod_treball_1"],0,',','.')).'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_balears["prod_treball_5"]) ? '-' : number_format($dades_balears["prod_treball_5"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_balears["prod_treball_4"]) ? '-' : number_format($dades_balears["prod_treball_4"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_balears["prod_treball_3"]) ? '-' : number_format($dades_balears["prod_treball_3"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_balears["prod_treball_2"]) ? '-' : number_format($dades_balears["prod_treball_2"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_balears["prod_treball_1"]) ? '-' : number_format($dades_balears["prod_treball_1"],0,',','.')).'</span>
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
/*Costos laborals unitaris*/
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Costes laborales unitarios</span><br/></div>');
$mpdf->WriteHTML('<div style="width:700px;">
					<div style="float: left;width:330px; padding-top:20px;padding-right:20px;">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family:Raleway; border:1px #solid #444;">
									 Comparación por sector de actividad
								</p>
							</center>
							<center><img src="img/2_'.$form.'/cost_laboral_sector.png" style="width:330px" /></center>
							
						  <table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_laboral_5"]) ? '-' : number_format($dades_resultat["cost_laboral_5"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_laboral_4"]) ? '-' : number_format($dades_resultat["cost_laboral_4"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_laboral_3"]) ? '-' : number_format($dades_resultat["cost_laboral_3"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_laboral_2"]) ? '-' : number_format($dades_resultat["cost_laboral_2"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_laboral_1"]) ? '-' : number_format($dades_resultat["cost_laboral_1"],2,',','.')).'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_sector["cost_laboral_5"]) ? '-' : number_format($dades_sector["cost_laboral_5"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_sector["cost_laboral_4"]) ? '-' : number_format($dades_sector["cost_laboral_4"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_sector["cost_laboral_3"]) ? '-' : number_format($dades_sector["cost_laboral_3"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_sector["cost_laboral_2"]) ? '-' : number_format($dades_sector["cost_laboral_2"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_sector["cost_laboral_1"]) ? '-' : number_format($dades_sector["cost_laboral_1"],2,',','.')).'</span>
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
							<center><img src="img/2_'.$form.'/cost_laboral_mida.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_laboral_5"]) ? '-' : number_format($dades_resultat["cost_laboral_5"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_laboral_4"]) ? '-' : number_format($dades_resultat["cost_laboral_4"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_laboral_3"]) ? '-' : number_format($dades_resultat["cost_laboral_3"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_laboral_2"]) ? '-' : number_format($dades_resultat["cost_laboral_2"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_laboral_1"]) ? '-' : number_format($dades_resultat["cost_laboral_1"],2,',','.')).'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_mida["cost_laboral_5"]) ? '-' : number_format($dades_mida["cost_laboral_5"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_mida["cost_laboral_4"]) ? '-' : number_format($dades_mida["cost_laboral_4"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_mida["cost_laboral_3"]) ? '-' : number_format($dades_mida["cost_laboral_3"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_mida["cost_laboral_2"]) ? '-' : number_format($dades_mida["cost_laboral_2"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_mida["cost_laboral_1"]) ? '-' : number_format($dades_mida["cost_laboral_1"],2,',','.')).'</span>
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
							<center><img src="img/2_'.$form.'/cost_laboral_illa.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_laboral_5"]) ? '-' : number_format($dades_resultat["cost_laboral_5"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_laboral_4"]) ? '-' : number_format($dades_resultat["cost_laboral_4"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_laboral_3"]) ? '-' : number_format($dades_resultat["cost_laboral_3"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_laboral_2"]) ? '-' : number_format($dades_resultat["cost_laboral_2"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_laboral_1"]) ? '-' : number_format($dades_resultat["cost_laboral_1"],2,',','.')).'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_illa["cost_laboral_5"]) ? '-' : number_format($dades_illa["cost_laboral_5"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_illa["cost_laboral_4"]) ? '-' : number_format($dades_illa["cost_laboral_4"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_illa["cost_laboral_3"]) ? '-' : number_format($dades_illa["cost_laboral_3"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_illa["cost_laboral_2"]) ? '-' : number_format($dades_illa["cost_laboral_2"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_illa["cost_laboral_1"]) ? '-' : number_format($dades_illa["cost_laboral_1"],2,',','.')).'</span>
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
							<center><img src="img/2_'.$form.'/cost_laboral_balears.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_laboral_5"]) ? '-' : number_format($dades_resultat["cost_laboral_5"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_laboral_4"]) ? '-' : number_format($dades_resultat["cost_laboral_4"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_laboral_3"]) ? '-' : number_format($dades_resultat["cost_laboral_3"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_laboral_2"]) ? '-' : number_format($dades_resultat["cost_laboral_2"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["cost_laboral_1"]) ? '-' : number_format($dades_resultat["cost_laboral_1"],2,',','.')).'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_balears["cost_laboral_5"]) ? '-' : number_format($dades_balears["cost_laboral_5"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_balears["cost_laboral_4"]) ? '-' : number_format($dades_balears["cost_laboral_4"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_balears["cost_laboral_3"]) ? '-' : number_format($dades_balears["cost_laboral_3"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_balears["cost_laboral_2"]) ? '-' : number_format($dades_balears["cost_laboral_2"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_balears["cost_laboral_1"]) ? '-' : number_format($dades_balears["cost_laboral_1"],2,',','.')).'</span>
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
/*Despeses de personal per treballador*/
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Gastos de personal por trabajador</span><br/></div>');
$mpdf->WriteHTML('<div style="width:700px;">
					<div style="float: left;width:330px; padding-top:20px;padding-right:20px;">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family:Raleway; border:1px #solid #444;">
									 Comparación por sector de actividad
								</p>
							</center>
							<center><img src="img/2_'.$form.'/despeses_pers_sector.png" style="width:330px" /></center>
							
						  <table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["despeses_pers_5"]) ? '-' : number_format($dades_resultat["despeses_pers_5"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["despeses_pers_4"]) ? '-' : number_format($dades_resultat["despeses_pers_4"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["despeses_pers_3"]) ? '-' : number_format($dades_resultat["despeses_pers_3"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["despeses_pers_2"]) ? '-' : number_format($dades_resultat["despeses_pers_2"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["despeses_pers_1"]) ? '-' : number_format($dades_resultat["despeses_pers_1"],0,',','.')).'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_sector["despeses_pers_5"]) ? '-' : number_format($dades_sector["despeses_pers_5"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_sector["despeses_pers_4"]) ? '-' : number_format($dades_sector["despeses_pers_4"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_sector["despeses_pers_3"]) ? '-' : number_format($dades_sector["despeses_pers_3"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_sector["despeses_pers_2"]) ? '-' : number_format($dades_sector["despeses_pers_2"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_sector["despeses_pers_1"]) ? '-' : number_format($dades_sector["despeses_pers_1"],0,',','.')).'</span>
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
							<center><img src="img/2_'.$form.'/despeses_pers_mida.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["despeses_pers_5"]) ? '-' : number_format($dades_resultat["despeses_pers_5"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["despeses_pers_4"]) ? '-' : number_format($dades_resultat["despeses_pers_4"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["despeses_pers_3"]) ? '-' : number_format($dades_resultat["despeses_pers_3"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["despeses_pers_2"]) ? '-' : number_format($dades_resultat["despeses_pers_2"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["despeses_pers_1"]) ? '-' : number_format($dades_resultat["despeses_pers_1"],0,',','.')).'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_mida["despeses_pers_5"]) ? '-' : number_format($dades_mida["despeses_pers_5"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_mida["despeses_pers_4"]) ? '-' : number_format($dades_mida["despeses_pers_4"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_mida["despeses_pers_3"]) ? '-' : number_format($dades_mida["despeses_pers_3"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_mida["despeses_pers_2"]) ? '-' : number_format($dades_mida["despeses_pers_2"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_mida["despeses_pers_1"]) ? '-' : number_format($dades_mida["despeses_pers_1"],0,',','.')).'</span>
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
							<center><img src="img/2_'.$form.'/despeses_pers_illa.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["despeses_pers_5"]) ? '-' : number_format($dades_resultat["despeses_pers_5"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["despeses_pers_4"]) ? '-' : number_format($dades_resultat["despeses_pers_4"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["despeses_pers_3"]) ? '-' : number_format($dades_resultat["despeses_pers_3"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["despeses_pers_2"]) ? '-' : number_format($dades_resultat["despeses_pers_2"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["despeses_pers_1"]) ? '-' : number_format($dades_resultat["despeses_pers_1"],0,',','.')).'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_illa["despeses_pers_5"]) ? '-' : number_format($dades_illa["despeses_pers_5"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_illa["despeses_pers_4"]) ? '-' : number_format($dades_illa["despeses_pers_4"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_illa["despeses_pers_3"]) ? '-' : number_format($dades_illa["despeses_pers_3"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_illa["despeses_pers_2"]) ? '-' : number_format($dades_illa["despeses_pers_2"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_illa["despeses_pers_1"]) ? '-' : number_format($dades_illa["despeses_pers_1"],0,',','.')).'</span>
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
							<center><img src="img/2_'.$form.'/despeses_pers_balears.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["despeses_pers_5"]) ? '-' : number_format($dades_resultat["despeses_pers_5"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["despeses_pers_4"]) ? '-' : number_format($dades_resultat["despeses_pers_4"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["despeses_pers_3"]) ? '-' : number_format($dades_resultat["despeses_pers_3"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["despeses_pers_2"]) ? '-' : number_format($dades_resultat["despeses_pers_2"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["despeses_pers_1"]) ? '-' : number_format($dades_resultat["despeses_pers_1"],0,',','.')).'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_balears["despeses_pers_5"]) ? '-' : number_format($dades_balears["despeses_pers_5"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_balears["despeses_pers_4"]) ? '-' : number_format($dades_balears["despeses_pers_4"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_balears["despeses_pers_3"]) ? '-' : number_format($dades_balears["despeses_pers_3"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_balears["despeses_pers_2"]) ? '-' : number_format($dades_balears["despeses_pers_2"],0,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family:Raleway; color:#444; font-size:9px;">'.(is_null($dades_balears["despeses_pers_1"]) ? '-' : number_format($dades_balears["despeses_pers_1"],0,',','.')).'</span>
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
					<div style="float: left;width:140px; padding-top:20px;"><img src="img/2_'.$form.'/taula_resultats_noms_sector.png" style="width:140px" /></div>
					<div style="float: right;width:530px; text-align:left; "><img src="img/2_'.$form.'/taula_posicio.png" style="width:530px;" /></div>
					<div style="clear: both; margin: 0pt; padding: 0pt; "></div>
				</div>');

$mpdf->AddPage();
/*Taula posició per mida empresarial*/
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Por tamaño empresarial</span><br/></div>');
$mpdf->WriteHTML('<br/><div style="width:100%">
					<div style="float: left;width:140px; padding-top:20px;"><img src="img/2_'.$form.'/taula_resultats_noms_mida.png" style="width:140px" /></div>
					<div style="float: right;width:530px; text-align:left; "><img src="img/2_'.$form.'/taula_posicio_mida.png" style="width:530px;" /></div>
					<div style="clear: both; margin: 0pt; padding: 0pt; "></div>
				</div>');

$mpdf->AddPage();
/*Taula posició per territori*/
$mpdf->WriteHTML('<div><span style="font-familiy:Raleway; font-size:13px; color:#444; font-weight: normal;">Por territorio</span><br/></div>');
$mpdf->WriteHTML('<br/><div style="width:100%">
					<div style="float: left;width:140px; padding-top:20px;"><img src="img/2_'.$form.'/taula_resultats_noms_illa.png" style="width:140px" /></div>
					<div style="float: right;width:530px; text-align:left; "><img src="img/2_'.$form.'/taula_posicio_illa.png" style="width:530px;" /></div>
					<div style="clear: both; margin: 0pt; padding: 0pt; "></div>
				</div>');


/*Final informe*/
$mpdf->WriteHTML('<div style="padding-top:115px;"><span style="color:#ccc; font-size:8px;">____________________________________________</span><br/><br/><span style="font-familiy:Raleway; font-size:10px; color:#444; font-weight: normal;">Los resultados generados a través de i|rating dependen de los datos introducidos por el usuario y son, por tanto, para su uso exclusivo. Dichos datos no serán almacenados ni usados con ningún otro fin por IMPULSA BALEARS.<br/><br/> <span style="color:#ffa101">Fecha del informe</span>:  '.$dades_form["fecha"].'</span><br/></div>');


$mpdf->Output('resultats_irating.pdf', 'D');  
//$mpdf->Output();

deleteDirectory('img/2_'.$form); 

exit;
//echo "done";
 ?>
