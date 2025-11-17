<?php
include_once('../../config_impulsa/config_recursos.php');
include('../mpdf60/mpdf.php');


$form = $_GET["formulari"];
$conjunt = $_GET["conjunt"];
$taula_form = "irating_calc1_form";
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
								FROM irating_calc1_resultat res
								INNER JOIN general_illes ill on ill.id = res.illa
								INNER JOIN general_mida mid on mid.id = res.mida
								INNER JOIN general_divisions_2018 divi on divi.id = res.sector
								WHERE form_conjunt=".$conjunt." AND id_form = ". $form);
$dades_resultat = mysqli_fetch_assoc($sql_resultat);

$sql_balears = $mysqli->query("SELECT * FROM irating_calc1_impulsa WHERE exercici = 2023 AND rati = 'ILLA' AND valor =1");
$dades_balears = mysqli_fetch_assoc($sql_balears);

$sql_illa = $mysqli->query("SELECT * FROM irating_calc1_impulsa WHERE exercici = 2023 AND rati = 'ILLA' AND valor =" .$dades_resultat["illa"]);
$dades_illa = mysqli_fetch_assoc($sql_illa);

$sql_mida = $mysqli->query("SELECT * FROM irating_calc1_impulsa WHERE exercici = 2023 AND rati = 'MIDA' AND valor =".$dades_resultat["mida"]);
$dades_mida = mysqli_fetch_assoc($sql_mida);

$sql_sector = $mysqli->query("SELECT * FROM irating_calc1_impulsa WHERE exercici = 2023 AND rati = 'SECTOR' AND valor =" .$dades_resultat["sector"]);
$dades_sector = mysqli_fetch_assoc($sql_sector);

//define('FPDF_FONTPATH','mpdf60/font/');
$mpdf=new mPDF('utf-8','A4','','','15','15','50','0');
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
				<table width="100%" style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:13px">
					<tr>
						<td width="33%"></td>
						<td width="33%" align="center"><img src="img/Logo_FIB.png" width="100"/></td>
						<td width="33%" style="text-align: right;">{PAGENO}</td>
					</tr>
				</table>');


$cap = ' <html><head><link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" /><style>
    body {font-family: "dejavusanscondensed";}
    </style></head>';
$mpdf->writeHTML($cap);
$mpdf->WriteHTML('<div><span style="font-family: Inter,Arial,sans-serif; font-size:25px; color:#444; font-weight: normal;">Posicionador de rentabilidad</span><br/><br/></div>');

$mpdf->WriteHTML('<h3 style="padding-top: 10px; padding-left: 60px; border: 0px; font-family: Georgia; color: #bdbdbd; margin: 0px 0px 0px 0px !important; text-align: left; background: url(\'//www.impulsabalears.org/images/imatges/dobles_comes.png\') 15px 0% no-repeat; background-position-x: 0%; background-size:100px"><span style="color: #bdbdbd; font-family: Georgia;"><i>Cómo se capitaliza la actividad</i></span></h3><br/>');


$mpdf->WriteHTML('<div><p style="font-family: Inter,Arial,sans-serif; font-size:13px; color:#444; text-align:justify">La capacidad empresarial de capitalizar la actividad por encima del coste que se asume para financiarla permite calibrar el potencial de reinversión en nuevos proyectos que favorezcan el posicionamiento de las unidades en el entorno competitivo. ¿Conseguimos un retorno de la inversión superior al de nuestros competidores? ¿En qué medida nuestro apalancamiento financiero apuntala los resultados mejor que a las empresas de nuestro mismo tamaño? ¿Dependemos de la fijación de márgenes tanto como el resto de nuestro sector? </span><br/><br/></div>');

/*Dades formulari*/
$mpdf->WriteHTML('<div style="background-color: #ffa101; border: none; padding:4px; color:#fff; text-align: left;margin-bottom: 0px;width: 1140px; font-family: Inter,Arial,sans-serif;">Datos básicos</div>');
$mpdf->WriteHTML('<table style="border:0; font-family: Inter,Arial,sans-serif; font-size:13px; color:#444; vertical-align:top; padding-top:5px;">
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

$mpdf->WriteHTML('<br/><div style="background-color: #ffa101; border: none; padding:4px; color:#fff; text-align: left;margin-bottom: 0px;width: 1140px;font-family: Inter,Arial,sans-serif;">Datos financieros</div><br/>');
//$mpdf->WriteHTML('<div><span style="font-family: Inter,Arial,sans-serif; font-size:13px; color:#ffa101; font-weight: normal; padding-top:15px;">Del balance</span><br/></div>');
$mpdf->WriteHTML('<table style="border:0; font-family: Inter,Arial,sans-serif; font-size:13px; color:#444; vertical-align:top;">
					<tr>
						<td  style="font-family: Inter,Arial,sans-serif; font-size:13px; color:#ffa101; font-weight: normal;">Del balance</td>
						<td width="100" style="color:#ffa101; text-align:center">2021</td>
						<td width="100" style="color:#ffa101; text-align:center">2020</td>
						<td width="100" style="color:#ffa101; text-align:center">2019</td>
						<td width="100" style="color:#ffa101; text-align:center">2018</td>
						<td width="100" style="color:#ffa101; text-align:center">2017</td>
					</tr>');
if ($conjunt==0) {
	$mpdf->WriteHTML('	<tr>
							<td width="160" style="padding-bottom:5px; padding-top:10px;">Activo total:    </td>
							<td style="padding-bottom:5px; padding-top:10px; text-align:center">'.(is_null($dades_form["actiu_total_1"]) ? '-' : number_format($dades_form["actiu_total_1"],2,",",".")).'</td>
							<td style="padding-bottom:5px; padding-top:10px; text-align:center">'.(is_null($dades_form["actiu_total_2"]) ? '-' : number_format($dades_form["actiu_total_2"],2,",",".")).'</td>
							<td style="padding-bottom:5px; padding-top:10px; text-align:center">'.(is_null($dades_form["actiu_total_3"]) ? '-' : number_format($dades_form["actiu_total_3"],2,",",".")).'</td>
							<td style="padding-bottom:5px; padding-top:10px; text-align:center">'.(is_null($dades_form["actiu_total_4"]) ? '-' : number_format($dades_form["actiu_total_4"],2,",",".")).'</td>
							<td style="padding-bottom:5px; padding-top:10px; text-align:center">'.(is_null($dades_form["actiu_total_5"]) ? '-' : number_format($dades_form["actiu_total_5"],2,",",".")).'</td>
						</tr>');
}else{
	$mpdf->WriteHTML('	<tr>
							<td width="160" style="padding-bottom:5px; padding-top:10px;">Activo corriente:    </td>
							<td style="padding-bottom:5px; padding-top:10px; text-align:center">'.(is_null($dades_form["actiu_corr_1"]) ? '-' : number_format($dades_form["actiu_corr_1"],2,",",".")).'</td>
							<td style="padding-bottom:5px; padding-top:10px; text-align:center">'.(is_null($dades_form["actiu_corr_2"]) ? '-' : number_format($dades_form["actiu_corr_2"],2,",",".")).'</td>
							<td style="padding-bottom:5px; padding-top:10px; text-align:center">'.(is_null($dades_form["actiu_corr_3"]) ? '-' : number_format($dades_form["actiu_corr_3"],2,",",".")).'</td>
							<td style="padding-bottom:5px; padding-top:10px; text-align:center">'.(is_null($dades_form["actiu_corr_4"]) ? '-' : number_format($dades_form["actiu_corr_4"],2,",",".")).'</td>
							<td style="padding-bottom:5px; padding-top:10px; text-align:center">'.(is_null($dades_form["actiu_corr_5"]) ? '-' : number_format($dades_form["actiu_corr_5"],2,",",".")).'</td>
						</tr>
						<tr>
							<td width="160" style="padding-bottom:5px;padding-top:5px;">Activo no corriente:    </td>
							<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["actiu_no_corr_1"]) ? '-' : number_format($dades_form["actiu_no_corr_1"],2,",",".")).'</td>
							<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["actiu_no_corr_2"]) ? '-' : number_format($dades_form["actiu_no_corr_2"],2,",",".")).'</td>
							<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["actiu_no_corr_3"]) ? '-' : number_format($dades_form["actiu_no_corr_3"],2,",",".")).'</td>
							<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["actiu_no_corr_4"]) ? '-' : number_format($dades_form["actiu_no_corr_4"],2,",",".")).'</td>
							<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["actiu_no_corr_5"]) ? '-' : number_format($dades_form["actiu_no_corr_5"],2,",",".")).'</td>
						</tr>');
}

$mpdf->WriteHTML('	<tr>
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
					<tr>
						<td style="padding-bottom:5px; padding-top:5px;">Patrimonio neto:    </td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["patrimoni_net_1"]) ? '-' : number_format($dades_form["patrimoni_net_1"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["patrimoni_net_2"]) ? '-' : number_format($dades_form["patrimoni_net_2"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["patrimoni_net_3"]) ? '-' : number_format($dades_form["patrimoni_net_3"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["patrimoni_net_4"]) ? '-' : number_format($dades_form["patrimoni_net_4"],2,",",".")).'</td>
						<td style="padding-bottom:5px; padding-top:5px; text-align:center">'.(is_null($dades_form["patrimoni_net_5"]) ? '-' : number_format($dades_form["patrimoni_net_5"],2,",",".")).'</td>
					</tr>
				</table>');
$mpdf->WriteHTML('<br/><div><span style="font-family: Inter,Arial,sans-serif; font-size:13px; color:#ffa101; font-weight: normal;">De la cuenta de pérdidas y ganancias</span><br/></div>');
$mpdf->WriteHTML('<table style="border:0; font-family: Inter,Arial,sans-serif; font-size:13px; color:#444; vertical-align:top">
					<tr>
						<td width="160" style="padding-top:10px;">Importe neto de la cifra de negocio:    </td>
						<td width="100" style="padding-top:10px; text-align:center">'.(is_null($dades_form["import_net_1"]) ? '-' : number_format($dades_form["import_net_1"],2,",",".")).'</td>
						<td width="100" style="padding-top:10px; text-align:center">'.(is_null($dades_form["import_net_2"]) ? '-' : number_format($dades_form["import_net_2"],2,",",".")).'</td>
						<td width="100" style="padding-top:10px; text-align:center">'.(is_null($dades_form["import_net_3"]) ? '-' : number_format($dades_form["import_net_3"],2,",",".")).'</td>
						<td width="100" style="padding-top:10px; text-align:center">'.(is_null($dades_form["import_net_4"]) ? '-' : number_format($dades_form["import_net_4"],2,",",".")).'</td>
						<td width="100" style="padding-top:10px; text-align:center">'.(is_null($dades_form["import_net_5"]) ? '-' : number_format($dades_form["import_net_5"],2,",",".")).'</td>
					</tr>
					<tr>
						<td>Otros ingresos de explotación:    </td>
						<td style="text-align:center">'.(is_null($dades_form["altres_ingresos_1"]) ? '-' : number_format($dades_form["altres_ingresos_1"],2,",",".")).'</td>
						<td style="text-align:center">'.(is_null($dades_form["altres_ingresos_2"]) ? '-' : number_format($dades_form["altres_ingresos_2"],2,",",".")).'</td>
						<td style="text-align:center">'.(is_null($dades_form["altres_ingresos_3"]) ? '-' : number_format($dades_form["altres_ingresos_3"],2,",",".")).'</td>
						<td style="text-align:center">'.(is_null($dades_form["altres_ingresos_4"]) ? '-' : number_format($dades_form["altres_ingresos_4"],2,",",".")).'</td>
						<td style="text-align:center">'.(is_null($dades_form["altres_ingresos_5"]) ? '-' : number_format($dades_form["altres_ingresos_5"],2,",",".")).'</td>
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
$mpdf->WriteHTML('<div><span style="font-family: Inter,Arial,sans-serif; font-size:15px;  color:#ffa101; font-weight: normal;">Datos básicos</span><br/></div>');
	
$mpdf->WriteHTML('<div style="padding-top:15px"><span style="font-family: Inter,Arial,sans-serif; font-size:13px; color:#444; font-weight: normal"><span style="color: #ffa101;">•&nbsp;</span>Sector de actividad: '.$dades_resultat["desc_divisio"].'</span> <br/>
<span style="font-family: Inter,Arial,sans-serif; font-size:13px; color:#444; font-weight: normal;"><span style="color: #ffa101;">•&nbsp;</span>Tamaño empresarial: '.$dades_resultat["desc_mida"].'</span><br/>
<span style="font-family: Inter,Arial,sans-serif; font-size:13px; color:#444; font-weight: normal;"><span style="color: #ffa101;">•&nbsp;</span>Territorio: '.$dades_resultat["desc_illa"].'</span><br/></div><br/><br/>');


/*Taula de resultats*/
$mpdf->WriteHTML('<div><span style="font-family: Inter,Arial,sans-serif; font-size:15px;  color:#ffa101; font-weight: normal;">Resultados</span><br/></div>');

$mpdf->WriteHTML('<p style="font-family: Inter,Arial,sans-serif; font-size:13px; color:#444; text-align:justify">Evalúa como usuario de <span style="color:#ffa101">i|rating</span> la capacidad de capitalizar la actividad de tu empresa comparándola con los valores medios correspondientes a tu ámbito de actuación más próximo.</p>');
$mpdf->WriteHTML('<div style="width:100%;padding-top:30px;">
					<div style="float: left;width:140px; padding-top:20px;"><img src="img/1_'.$form.'/taula_resultats_noms_defs.png" style="width:140px" /></div>
					<div style="float: right;width:530px; text-align:left; "><img src="img/1_'.$form.'/taula_resultats.png" style="width:530px;" /></div>
					<div style="clear: both; margin: 0pt; padding: 0pt; "></div>
				</div><br/>');

$mpdf->AddPage(); // margin footer);

/*Gràfic temporal */
if (!is_null($dades_resultat['roe_2']) || !is_null($dades_resultat['roe_3']) || !is_null($dades_resultat['roe_4']) || !is_null($dades_resultat['roe_5'])){
/*ROE*/
$mpdf->WriteHTML('<div><span style="font-family: Inter,Arial,sans-serif; font-size:13px; color:#444; font-weight: normal;">Rentabilidad financiera</span><br/></div>');
$mpdf->WriteHTML('<div style="width:700px;">
					<div style="float: left;width:330px; padding-top:20px;padding-right:20px;">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family: Inter,Arial,sans-serif; border:1px #solid #444;">
									 Comparación por sector de actividad
								</p>
							</center>
							<center><img src="img/1_'.$form.'/roe_sector.png" style="width:330px" /></center>
							
						  <table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roe_5"]) ? '-' : number_format($dades_resultat["roe_5"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roe_4"]) ? '-' : number_format($dades_resultat["roe_4"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roe_3"]) ? '-' : number_format($dades_resultat["roe_3"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roe_2"]) ? '-' : number_format($dades_resultat["roe_2"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roe_1"]) ? '-' : number_format($dades_resultat["roe_1"],1,',','.') . '%').'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_sector["roe_5"]) ? '-' : number_format($dades_sector["roe_5"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_sector["roe_4"]) ? '-' : number_format($dades_sector["roe_4"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_sector["roe_3"]) ? '-' : number_format($dades_sector["roe_3"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_sector["roe_2"]) ? '-' : number_format($dades_sector["roe_2"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_sector["roe_1"]) ? '-' : number_format($dades_sector["roe_1"],1,',','.') . '%').'</span>
								</td>
							</tr>
						  </table>
						</div>
					</div>
					<div style="float: right;width:330px; text-align:left; padding-top:20px; ">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family: Inter,Arial,sans-serif; border:1px #solid #444;">
									 Comparación por tamaño empresarial
								</p>
							</center>
							<center><img src="img/1_'.$form.'/roe_mida.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roe_5"]) ? '-' : number_format($dades_resultat["roe_5"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roe_4"]) ? '-' : number_format($dades_resultat["roe_4"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roe_3"]) ? '-' : number_format($dades_resultat["roe_3"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roe_2"]) ? '-' : number_format($dades_resultat["roe_2"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roe_1"]) ? '-' : number_format($dades_resultat["roe_1"],1,',','.') . '%').'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_mida["roe_5"]) ? '-' : number_format($dades_mida["roe_5"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_mida["roe_4"]) ? '-' : number_format($dades_mida["roe_4"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_mida["roe_3"]) ? '-' : number_format($dades_mida["roe_3"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_mida["roe_2"]) ? '-' : number_format($dades_mida["roe_2"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_mida["roe_1"]) ? '-' : number_format($dades_mida["roe_1"],1,',','.') . '%').'</span>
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
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family: Inter,Arial,sans-serif; border:1px #solid #444;">
									 Comparación por territorio
								</p>
							</center>
							<center><img src="img/1_'.$form.'/roe_illa.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roe_5"]) ? '-' : number_format($dades_resultat["roe_5"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roe_4"]) ? '-' : number_format($dades_resultat["roe_4"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roe_3"]) ? '-' : number_format($dades_resultat["roe_3"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roe_2"]) ? '-' : number_format($dades_resultat["roe_2"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roe_1"]) ? '-' : number_format($dades_resultat["roe_1"],1,',','.') . '%').'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_illa["roe_5"]) ? '-' : number_format($dades_illa["roe_5"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_illa["roe_4"]) ? '-' : number_format($dades_illa["roe_4"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_illa["roe_3"]) ? '-' : number_format($dades_illa["roe_3"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_illa["roe_2"]) ? '-' : number_format($dades_illa["roe_2"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_illa["roe_1"]) ? '-' : number_format($dades_illa["roe_1"],1,',','.') . '%').'</span>
								</td>
							</tr>
						  </table>
						  </div>
					</div>
					<div style="float: right;width:330px; text-align:left; padding-top:20px; ">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family: Inter,Arial,sans-serif; border:1px #solid #444;">
									 Comparación respecto Balears
								</p>
							</center>
							<center><img src="img/1_'.$form.'/roe_balears.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roe_5"]) ? '-' : number_format($dades_resultat["roe_5"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roe_4"]) ? '-' : number_format($dades_resultat["roe_4"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roe_3"]) ? '-' : number_format($dades_resultat["roe_3"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roe_2"]) ? '-' : number_format($dades_resultat["roe_2"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roe_1"]) ? '-' : number_format($dades_resultat["roe_1"],1,',','.') . '%').'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_balears["roe_5"]) ? '-' : number_format($dades_balears["roe_5"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_balears["roe_4"]) ? '-' : number_format($dades_balears["roe_4"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_balears["roe_3"]) ? '-' : number_format($dades_balears["roe_3"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_balears["roe_2"]) ? '-' : number_format($dades_balears["roe_2"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_balears["roe_1"]) ? '-' : number_format($dades_balears["roe_1"],1,',','.') . '%').'</span>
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
/*Apalancamiento financiero*/
$mpdf->WriteHTML('<div><span style="font-family: Inter,Arial,sans-serif; font-size:13px; color:#444; font-weight: normal;">Apalancamiento financiero</span><br/></div>');
$mpdf->WriteHTML('<div style="width:700px;">
					<div style="float: left;width:330px; padding-top:20px;padding-right:20px;">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family: Inter,Arial,sans-serif; border:1px #solid #444;">
									 Comparación por sector de actividad
								</p>
							</center>
							<center><img src="img/1_'.$form.'/palan_financer_sector.png" style="width:330px" /></center>
							
						  <table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["palan_financer_5"]) ? '-' : number_format($dades_resultat["palan_financer_5"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["palan_financer_4"]) ? '-' : number_format($dades_resultat["palan_financer_4"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["palan_financer_3"]) ? '-' : number_format($dades_resultat["palan_financer_3"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["palan_financer_2"]) ? '-' : number_format($dades_resultat["palan_financer_2"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["palan_financer_1"]) ? '-' : number_format($dades_resultat["palan_financer_1"],2,',','.')).'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_sector["palan_financer_5"]) ? '-' : number_format($dades_sector["palan_financer_5"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_sector["palan_financer_4"]) ? '-' : number_format($dades_sector["palan_financer_4"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_sector["palan_financer_3"]) ? '-' : number_format($dades_sector["palan_financer_3"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_sector["palan_financer_2"]) ? '-' : number_format($dades_sector["palan_financer_2"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_sector["palan_financer_1"]) ? '-' : number_format($dades_sector["palan_financer_1"],2,',','.')).'</span>
								</td>
							</tr>
						  </table>
						</div>
					</div>
					<div style="float: right;width:330px; text-align:left; padding-top:20px; ">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family: Inter,Arial,sans-serif; border:1px #solid #444;">
									 Comparación por tamaño empresarial
								</p>
							</center>
							<center><img src="img/1_'.$form.'/palan_financer_mida.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["palan_financer_5"]) ? '-' : number_format($dades_resultat["palan_financer_5"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["palan_financer_4"]) ? '-' : number_format($dades_resultat["palan_financer_4"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["palan_financer_3"]) ? '-' : number_format($dades_resultat["palan_financer_3"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["palan_financer_2"]) ? '-' : number_format($dades_resultat["palan_financer_2"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["palan_financer_1"]) ? '-' : number_format($dades_resultat["palan_financer_1"],2,',','.')).'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_mida["palan_financer_5"]) ? '-' : number_format($dades_mida["palan_financer_5"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_mida["palan_financer_4"]) ? '-' : number_format($dades_mida["palan_financer_4"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_mida["palan_financer_3"]) ? '-' : number_format($dades_mida["palan_financer_3"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_mida["palan_financer_2"]) ? '-' : number_format($dades_mida["palan_financer_2"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_mida["palan_financer_1"]) ? '-' : number_format($dades_mida["palan_financer_1"],2,',','.')).'</span>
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
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family: Inter,Arial,sans-serif; border:1px #solid #444;">
									 Comparación por territorio
								</p>
							</center>
							<center><img src="img/1_'.$form.'/palan_financer_illa.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["palan_financer_5"]) ? '-' : number_format($dades_resultat["palan_financer_5"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["palan_financer_4"]) ? '-' : number_format($dades_resultat["palan_financer_4"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["palan_financer_3"]) ? '-' : number_format($dades_resultat["palan_financer_3"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["palan_financer_2"]) ? '-' : number_format($dades_resultat["palan_financer_2"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["palan_financer_1"]) ? '-' : number_format($dades_resultat["palan_financer_1"],2,',','.')).'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_illa["palan_financer_5"]) ? '-' : number_format($dades_illa["palan_financer_5"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_illa["palan_financer_4"]) ? '-' : number_format($dades_illa["palan_financer_4"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_illa["palan_financer_3"]) ? '-' : number_format($dades_illa["palan_financer_3"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_illa["palan_financer_2"]) ? '-' : number_format($dades_illa["palan_financer_2"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_illa["palan_financer_1"]) ? '-' : number_format($dades_illa["palan_financer_1"],2,',','.')).'</span>
								</td>
							</tr>
						  </table>
						  </div>
					</div>
					<div style="float: right;width:330px; text-align:left; padding-top:20px; ">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family: Inter,Arial,sans-serif; border:1px #solid #444;">
									 Comparación respecto Balears
								</p>
							</center>
							<center><img src="img/1_'.$form.'/palan_financer_balears.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["palan_financer_5"]) ? '-' : number_format($dades_resultat["palan_financer_5"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["palan_financer_4"]) ? '-' : number_format($dades_resultat["palan_financer_4"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["palan_financer_3"]) ? '-' : number_format($dades_resultat["palan_financer_3"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px; text-align:center;">'.(is_null($dades_resultat["palan_financer_2"]) ? '-' : number_format($dades_resultat["palan_financer_2"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["palan_financer_1"]) ? '-' : number_format($dades_resultat["palan_financer_1"],2,',','.')).'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_balears["palan_financer_5"]) ? '-' : number_format($dades_balears["palan_financer_5"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_balears["palan_financer_4"]) ? '-' : number_format($dades_balears["palan_financer_4"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_balears["palan_financer_3"]) ? '-' : number_format($dades_balears["palan_financer_3"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_balears["palan_financer_2"]) ? '-' : number_format($dades_balears["palan_financer_2"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_balears["palan_financer_1"]) ? '-' : number_format($dades_balears["palan_financer_1"],2,',','.')).'</span>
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
/*ROA*/
$mpdf->WriteHTML('<div><span style="font-family: Inter,Arial,sans-serif; font-size:13px; color:#444; font-weight: normal;">Rentabilidad económica</span><br/></div>');
$mpdf->WriteHTML('<div style="width:700px;">
					<div style="float: left;width:330px; padding-top:20px;padding-right:20px;">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family: Inter,Arial,sans-serif; border:1px #solid #444;">
									 Comparación por sector de actividad
								</p>
							</center>
							<center><img src="img/1_'.$form.'/roa_sector.png" style="width:330px" /></center>
							
						  <table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roa_5"]) ? '-' : number_format($dades_resultat["roa_5"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roa_4"]) ? '-' : number_format($dades_resultat["roa_4"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roa_3"]) ? '-' : number_format($dades_resultat["roa_3"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roa_2"]) ? '-' : number_format($dades_resultat["roa_2"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roa_1"]) ? '-' : number_format($dades_resultat["roa_1"],1,',','.') . '%').'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_sector["roa_5"]) ? '-' : number_format($dades_sector["roa_5"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_sector["roa_4"]) ? '-' : number_format($dades_sector["roa_4"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_sector["roa_3"]) ? '-' : number_format($dades_sector["roa_3"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_sector["roa_2"]) ? '-' : number_format($dades_sector["roa_2"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_sector["roa_1"]) ? '-' : number_format($dades_sector["roa_1"],1,',','.') . '%').'</span>
								</td>
							</tr>
						  </table>
						</div>
					</div>
					<div style="float: right;width:330px; text-align:left; padding-top:20px; ">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family: Inter,Arial,sans-serif; border:1px #solid #444;">
									 Comparación por tamaño empresarial
								</p>
							</center>
							<center><img src="img/1_'.$form.'/roa_mida.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roa_5"]) ? '-' : number_format($dades_resultat["roa_5"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roa_4"]) ? '-' : number_format($dades_resultat["roa_4"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roa_3"]) ? '-' : number_format($dades_resultat["roa_3"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roa_2"]) ? '-' : number_format($dades_resultat["roa_2"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roa_1"]) ? '-' : number_format($dades_resultat["roa_1"],1,',','.') . '%').'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_mida["roa_5"]) ? '-' : number_format($dades_mida["roa_5"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_mida["roa_4"]) ? '-' : number_format($dades_mida["roa_4"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_mida["roa_3"]) ? '-' : number_format($dades_mida["roa_3"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_mida["roa_2"]) ? '-' : number_format($dades_mida["roa_2"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_mida["roa_1"]) ? '-' : number_format($dades_mida["roa_1"],1,',','.') . '%').'</span>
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
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family: Inter,Arial,sans-serif; border:1px #solid #444;">
									 Comparación por territorio
								</p>
							</center>
							<center><img src="img/1_'.$form.'/roa_illa.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roa_5"]) ? '-' : number_format($dades_resultat["roa_5"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roa_4"]) ? '-' : number_format($dades_resultat["roa_4"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roa_3"]) ? '-' : number_format($dades_resultat["roa_3"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roa_2"]) ? '-' : number_format($dades_resultat["roa_2"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roa_1"]) ? '-' : number_format($dades_resultat["roa_1"],1,',','.') . '%').'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_illa["roa_5"]) ? '-' : number_format($dades_illa["roa_5"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_illa["roa_4"]) ? '-' : number_format($dades_illa["roa_4"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_illa["roa_3"]) ? '-' : number_format($dades_illa["roa_3"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_illa["roa_2"]) ? '-' : number_format($dades_illa["roa_2"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_illa["roa_1"]) ? '-' : number_format($dades_illa["roa_1"],1,',','.') . '%').'</span>
								</td>
							</tr>
						  </table>
						  </div>
					</div>
					<div style="float: right;width:330px; text-align:left; padding-top:20px; ">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family: Inter,Arial,sans-serif; border:1px #solid #444;">
									 Comparación respecto Balears
								</p>
							</center>
							<center><img src="img/1_'.$form.'/roa_balears.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roa_5"]) ? '-' : number_format($dades_resultat["roa_5"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roa_4"]) ? '-' : number_format($dades_resultat["roa_4"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roa_3"]) ? '-' : number_format($dades_resultat["roa_3"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roa_2"]) ? '-' : number_format($dades_resultat["roa_2"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["roa_1"]) ? '-' : number_format($dades_resultat["roa_1"],1,',','.') . '%').'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_balears["roa_5"]) ? '-' : number_format($dades_balears["roa_5"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_balears["roa_4"]) ? '-' : number_format($dades_balears["roa_4"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_balears["roa_3"]) ? '-' : number_format($dades_balears["roa_3"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_balears["roa_2"]) ? '-' : number_format($dades_balears["roa_2"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_balears["roa_1"]) ? '-' : number_format($dades_balears["roa_1"],1,',','.') . '%').'</span>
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
/*Marge*/
$mpdf->WriteHTML('<div><span style="font-family: Inter,Arial,sans-serif; font-size:13px; color:#444; font-weight: normal;">Margen</span><br/></div>');
$mpdf->WriteHTML('<div style="width:700px;">
					<div style="float: left;width:330px; padding-top:20px;padding-right:20px;">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family: Inter,Arial,sans-serif; border:1px #solid #444;">
									 Comparación por sector de actividad
								</p>
							</center>
							<center><img src="img/1_'.$form.'/marge_sector.png" style="width:330px" /></center>
							
						  <table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["marge_5"]) ? '-' : number_format($dades_resultat["marge_5"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["marge_4"]) ? '-' : number_format($dades_resultat["marge_4"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["marge_3"]) ? '-' : number_format($dades_resultat["marge_3"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["marge_2"]) ? '-' : number_format($dades_resultat["marge_2"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["marge_1"]) ? '-' : number_format($dades_resultat["marge_1"],1,',','.') . '%').'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_sector["marge_5"]) ? '-' : number_format($dades_sector["marge_5"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_sector["marge_4"]) ? '-' : number_format($dades_sector["marge_4"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_sector["marge_3"]) ? '-' : number_format($dades_sector["marge_3"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_sector["marge_2"]) ? '-' : number_format($dades_sector["marge_2"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_sector["marge_1"]) ? '-' : number_format($dades_sector["marge_1"],1,',','.') . '%').'</span>
								</td>
							</tr>
						  </table>
						</div>
					</div>
					<div style="float: right;width:330px; text-align:left; padding-top:20px; ">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family: Inter,Arial,sans-serif; border:1px #solid #444;">
									 Comparación por tamaño empresarial
								</p>
							</center>
							<center><img src="img/1_'.$form.'/marge_mida.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["marge_5"]) ? '-' : number_format($dades_resultat["marge_5"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["marge_4"]) ? '-' : number_format($dades_resultat["marge_4"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["marge_3"]) ? '-' : number_format($dades_resultat["marge_3"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["marge_2"]) ? '-' : number_format($dades_resultat["marge_2"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["marge_1"]) ? '-' : number_format($dades_resultat["marge_1"],1,',','.') . '%').'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_mida["marge_5"]) ? '-' : number_format($dades_mida["marge_5"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_mida["marge_4"]) ? '-' : number_format($dades_mida["marge_4"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_mida["marge_3"]) ? '-' : number_format($dades_mida["marge_3"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_mida["marge_2"]) ? '-' : number_format($dades_mida["marge_2"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_mida["marge_1"]) ? '-' : number_format($dades_mida["marge_1"],1,',','.') . '%').'</span>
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
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family: Inter,Arial,sans-serif; border:1px #solid #444;">
									 Comparación por territorio
								</p>
							</center>
							<center><img src="img/1_'.$form.'/marge_illa.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["marge_5"]) ? '-' : number_format($dades_resultat["marge_5"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["marge_4"]) ? '-' : number_format($dades_resultat["marge_4"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["marge_3"]) ? '-' : number_format($dades_resultat["marge_3"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["marge_2"]) ? '-' : number_format($dades_resultat["marge_2"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["marge_1"]) ? '-' : number_format($dades_resultat["marge_1"],1,',','.') . '%').'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_illa["marge_5"]) ? '-' : number_format($dades_illa["marge_5"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_illa["marge_4"]) ? '-' : number_format($dades_illa["marge_4"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_illa["marge_3"]) ? '-' : number_format($dades_illa["marge_3"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_illa["marge_2"]) ? '-' : number_format($dades_illa["marge_2"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_illa["marge_1"]) ? '-' : number_format($dades_illa["marge_1"],1,',','.') . '%').'</span>
								</td>
							</tr>
						  </table>
						  </div>
					</div>
					<div style="float: right;width:330px; text-align:left; padding-top:20px; ">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family: Inter,Arial,sans-serif; border:1px #solid #444;">
									 Comparación respecto Balears
								</p>
							</center>
							<center><img src="img/1_'.$form.'/marge_balears.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["marge_5"]) ? '-' : number_format($dades_resultat["marge_5"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["marge_4"]) ? '-' : number_format($dades_resultat["marge_4"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["marge_3"]) ? '-' : number_format($dades_resultat["marge_3"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["marge_2"]) ? '-' : number_format($dades_resultat["marge_2"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["marge_1"]) ? '-' : number_format($dades_resultat["marge_1"],1,',','.') . '%').'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_balears["marge_5"]) ? '-' : number_format($dades_balears["marge_5"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_balears["marge_4"]) ? '-' : number_format($dades_balears["marge_4"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_balears["marge_3"]) ? '-' : number_format($dades_balears["marge_3"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_balears["marge_2"]) ? '-' : number_format($dades_balears["marge_2"],1,',','.') . '%').'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_balears["marge_1"]) ? '-' : number_format($dades_balears["marge_1"],1,',','.') . '%').'</span>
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
/*Rotació*/
$mpdf->WriteHTML('<div><span style="font-family: Inter,Arial,sans-serif; font-size:13px; color:#444; font-weight: normal;">Rotación</span><br/></div>');
$mpdf->WriteHTML('<div style="width:700px;">
					<div style="float: left;width:330px; padding-top:20px;padding-right:20px;">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family: Inter,Arial,sans-serif; border:1px #solid #444;">
									 Comparación por sector de actividad
								</p>
							</center>
							<center><img src="img/1_'.$form.'/rotacio_sector.png" style="width:330px" /></center>
							
						  <table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["rotacio_5"]) ? '-' : number_format($dades_resultat["rotacio_5"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["rotacio_4"]) ? '-' : number_format($dades_resultat["rotacio_4"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["rotacio_3"]) ? '-' : number_format($dades_resultat["rotacio_3"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["rotacio_2"]) ? '-' : number_format($dades_resultat["rotacio_2"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["rotacio_1"]) ? '-' : number_format($dades_resultat["rotacio_1"],2,',','.')).'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_sector["rotacio_5"]) ? '-' : number_format($dades_sector["rotacio_5"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_sector["rotacio_4"]) ? '-' : number_format($dades_sector["rotacio_4"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_sector["rotacio_3"]) ? '-' : number_format($dades_sector["rotacio_3"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_sector["rotacio_2"]) ? '-' : number_format($dades_sector["rotacio_2"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_sector["rotacio_1"]) ? '-' : number_format($dades_sector["rotacio_1"],2,',','.')).'</span>
								</td>
							</tr>
						  </table>
						</div>
					</div>
					<div style="float: right;width:330px; text-align:left; padding-top:20px; ">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family: Inter,Arial,sans-serif; border:1px #solid #444;">
									 Comparación por tamaño empresarial
								</p>
							</center>
							<center><img src="img/1_'.$form.'/rotacio_mida.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["rotacio_5"]) ? '-' : number_format($dades_resultat["rotacio_5"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["rotacio_4"]) ? '-' : number_format($dades_resultat["rotacio_4"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["rotacio_3"]) ? '-' : number_format($dades_resultat["rotacio_3"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["rotacio_2"]) ? '-' : number_format($dades_resultat["rotacio_2"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["rotacio_1"]) ? '-' : number_format($dades_resultat["rotacio_1"],2,',','.')).'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_mida["rotacio_5"]) ? '-' : number_format($dades_mida["rotacio_5"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_mida["rotacio_4"]) ? '-' : number_format($dades_mida["rotacio_4"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_mida["rotacio_3"]) ? '-' : number_format($dades_mida["rotacio_3"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_mida["rotacio_2"]) ? '-' : number_format($dades_mida["rotacio_2"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_mida["rotacio_1"]) ? '-' : number_format($dades_mida["rotacio_1"],2,',','.')).'</span>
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
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family: Inter,Arial,sans-serif; border:1px #solid #444;">
									 Comparación por territorio
								</p>
							</center>
							<center><img src="img/1_'.$form.'/rotacio_illa.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["rotacio_5"]) ? '-' : number_format($dades_resultat["rotacio_5"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["rotacio_4"]) ? '-' : number_format($dades_resultat["rotacio_4"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["rotacio_3"]) ? '-' : number_format($dades_resultat["rotacio_3"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["rotacio_2"]) ? '-' : number_format($dades_resultat["rotacio_2"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["rotacio_1"]) ? '-' : number_format($dades_resultat["rotacio_1"],2,',','.')).'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_illa["rotacio_5"]) ? '-' : number_format($dades_illa["rotacio_5"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_illa["rotacio_4"]) ? '-' : number_format($dades_illa["rotacio_4"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_illa["rotacio_3"]) ? '-' : number_format($dades_illa["rotacio_3"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_illa["rotacio_2"]) ? '-' : number_format($dades_illa["rotacio_2"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_illa["rotacio_1"]) ? '-' : number_format($dades_illa["rotacio_1"],2,',','.')).'</span>
								</td>
							</tr>
						  </table>
						  </div>
					</div>
					<div style="float: right;width:330px; text-align:left; padding-top:20px; ">
						<div style="width:330px; border: 1px solid #444; padding-top: -15px;">
							<center>
								<p style="color:#ffffff; background:#444; padding:10px; margin-bottom:10px; font-size: 13px; text-align:center; font-family: Inter,Arial,sans-serif; border:1px #solid #444;">
									 Comparación respecto Balears
								</p>
							</center>
							<center><img src="img/1_'.$form.'/rotacio_balears.png" style="width:330px" /></center>
							<table style="padding-bottom:10px;">
						  	<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_sobreq.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["rotacio_5"]) ? '-' : number_format($dades_resultat["rotacio_5"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["rotacio_4"]) ? '-' : number_format($dades_resultat["rotacio_4"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["rotacio_3"]) ? '-' : number_format($dades_resultat["rotacio_3"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["rotacio_2"]) ? '-' : number_format($dades_resultat["rotacio_2"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#ffa101; font-size:9px;">'.(is_null($dades_resultat["rotacio_1"]) ? '-' : number_format($dades_resultat["rotacio_1"],2,',','.')).'</span>
								</td>
							</tr>
							<tr>
								<td width="10px"><img src="//www.impulsabalears.org/images/bolla_totes.png" width="10" style="padding-right:10px; padding-left:10px"/></td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_balears["rotacio_5"]) ? '-' : number_format($dades_balears["rotacio_5"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_balears["rotacio_4"]) ? '-' : number_format($dades_balears["rotacio_4"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_balears["rotacio_3"]) ? '-' : number_format($dades_balears["rotacio_3"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_balears["rotacio_2"]) ? '-' : number_format($dades_balears["rotacio_2"],2,',','.')).'</span>
								</td>
								<td width="60" style="text-align:center">
									<span style="font-family: Inter,Arial,sans-serif; color:#444; font-size:9px;">'.(is_null($dades_balears["rotacio_1"]) ? '-' : number_format($dades_balears["rotacio_1"],2,',','.')).'</span>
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
$mpdf->WriteHTML('<div><span style="font-family: Inter,Arial,sans-serif; font-size:15px;  color:#ffa101; font-weight: normal;">Posición</span><br/></div>');
$mpdf->WriteHTML('<p style="font-family: Inter,Arial,sans-serif; font-size:13px; color:#444; text-align:justify">Descubre como usuario de <span style="color:#ffa101">i|rating</span> cómo te posicionas y sitúa tu empresa en la distribución de las unidades que operan en tu ámbito de actuación más próximo.</p>');
$mpdf->WriteHTML('<div><span style="font-family: Inter,Arial,sans-serif; font-size:13px; color:#444; font-weight: normal;">Por sector de actividad</span><br/></div>');
$mpdf->WriteHTML('<br/><div style="width:100%">
					<div style="float: left;width:140px; padding-top:20px;"><img src="img/1_'.$form.'/taula_resultats_noms_sector.png" style="width:140px" /></div>
					<div style="float: right;width:530px; text-align:left; "><img src="img/1_'.$form.'/taula_posicio.png" style="width:530px;" /></div>
					<div style="clear: both; margin: 0pt; padding: 0pt; "></div>
				</div>');

$mpdf->AddPage();
/*Taula posició per mida empresarial*/
$mpdf->WriteHTML('<div><span style="font-family: Inter,Arial,sans-serif; font-size:13px; color:#444; font-weight: normal;">Por tamaño empresarial</span><br/></div>');
$mpdf->WriteHTML('<br/><div style="width:100%">
					<div style="float: left;width:140px; padding-top:20px;"><img src="img/1_'.$form.'/taula_resultats_noms_mida.png" style="width:140px" /></div>
					<div style="float: right;width:530px; text-align:left; "><img src="img/1_'.$form.'/taula_posicio_mida.png" style="width:530px;" /></div>
					<div style="clear: both; margin: 0pt; padding: 0pt; "></div>
				</div>');

$mpdf->AddPage();
/*Taula posició per territori*/
$mpdf->WriteHTML('<div><span style="font-family: Inter,Arial,sans-serif; font-size:13px; color:#444; font-weight: normal;">Por territorio</span><br/></div>');
$mpdf->WriteHTML('<br/><div style="width:100%">
					<div style="float: left;width:140px; padding-top:20px;"><img src="img/1_'.$form.'/taula_resultats_noms_illa.png" style="width:140px" /></div>
					<div style="float: right;width:530px; text-align:left; "><img src="img/1_'.$form.'/taula_posicio_illa.png" style="width:530px;" /></div>
					<div style="clear: both; margin: 0pt; padding: 0pt; "></div>
				</div>');


/*Final informe*/
$mpdf->WriteHTML('<div style="padding-top:115px;"><span style="color:#ccc; font-size:8px;">____________________________________________</span><br/><br/><span style="font-family: Inter,Arial,sans-serif; font-size:10px; color:#444; font-weight: normal;">Los resultados generados a través de i|rating dependen de los datos introducidos por el usuario y son, por tanto, para su uso exclusivo. Dichos datos no serán almacenados ni usados con ningún otro fin por IMPULSA BALEARS.<br/><br/> <span style="color:#ffa101">Fecha del informe</span>:  '.$dades_form["fecha"].'</span><br/></div>');

/*

*/

/*Explicació posicio*/

$mpdf->Output('resultats_irating.pdf', 'D');  
//$mpdf->Output();   exit;

deleteDirectory('img/'.$form); exit;
 ?>